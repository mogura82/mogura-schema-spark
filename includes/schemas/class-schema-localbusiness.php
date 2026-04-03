<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Mogura_Schema_Spark_LocalBusiness {

    public static function build( $data, $post_id ) {
        $schema = [
            '@context' => 'https://schema.org',
            '@type'    => isset( $data['business_type'] ) && $data['business_type'] !== ''
                            ? sanitize_text_field( $data['business_type'] )
                            : 'LocalBusiness',
            'name'     => isset( $data['business_name'] ) && $data['business_name'] !== ''
                            ? sanitize_text_field( $data['business_name'] )
                            : get_bloginfo( 'name' ),
        ];

        $fields = [
            'telephone'   => 'telephone',
            'url'         => 'url',
            'description' => 'description',
            'price_range' => 'priceRange',
        ];

        foreach ( $fields as $key => $prop ) {
            if ( ! empty( $data[ $key ] ) ) {
                $schema[ $prop ] = sanitize_text_field( $data[ $key ] );
            }
        }

        // 住所
        $address_fields = [
            'postal_code'   => 'postalCode',
            'address_region'=> 'addressRegion',
            'address_city'  => 'addressLocality',
            'street_address'=> 'streetAddress',
        ];
        $address = [ '@type' => 'PostalAddress', 'addressCountry' => 'JP' ];
        $has_address = false;
        foreach ( $address_fields as $key => $prop ) {
            if ( ! empty( $data[ $key ] ) ) {
                $address[ $prop ] = sanitize_text_field( $data[ $key ] );
                $has_address = true;
            }
        }
        if ( $has_address ) {
            $schema['address'] = $address;
        }

        // 営業時間
        if ( ! empty( $data['opening_hours'] ) && is_array( $data['opening_hours'] ) ) {
            $hours = array_filter( array_map( 'sanitize_text_field', $data['opening_hours'] ) );
            if ( $hours ) {
                $schema['openingHours'] = array_values( $hours );
            }
        }

        // 座標
        if ( ! empty( $data['latitude'] ) && ! empty( $data['longitude'] ) ) {
            $schema['geo'] = [
                '@type'     => 'GeoCoordinates',
                'latitude'  => floatval( $data['latitude'] ),
                'longitude' => floatval( $data['longitude'] ),
            ];
        }

        return $schema;
    }
}
