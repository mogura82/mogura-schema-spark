<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Mogura_Schema_Spark_Organization {

    public static function build( $data, $post_id ) {
        $schema = [
            '@context' => 'https://schema.org',
            '@type'    => 'Organization',
            'name'     => isset( $data['org_name'] ) && $data['org_name'] !== ''
                            ? sanitize_text_field( $data['org_name'] )
                            : get_bloginfo( 'name' ),
            'url'      => isset( $data['org_url'] ) && $data['org_url'] !== ''
                            ? esc_url( $data['org_url'] )
                            : home_url( '/' ),
        ];

        if ( ! empty( $data['org_description'] ) ) {
            $schema['description'] = sanitize_text_field( $data['org_description'] );
        }

        if ( ! empty( $data['org_telephone'] ) ) {
            $schema['telephone'] = sanitize_text_field( $data['org_telephone'] );
        }

        if ( ! empty( $data['org_email'] ) ) {
            $schema['email'] = sanitize_email( $data['org_email'] );
        }

        // ロゴ
        $logo_id = ! empty( $data['org_logo_id'] ) ? intval( $data['org_logo_id'] ) : 0;
        if ( $logo_id ) {
            $logo = wp_get_attachment_image_src( $logo_id, 'full' );
            if ( $logo ) {
                $schema['logo'] = [
                    '@type'  => 'ImageObject',
                    'url'    => $logo[0],
                    'width'  => $logo[1],
                    'height' => $logo[2],
                ];
            }
        }

        // SNSリンク
        $sameAs = [];
        $sns_keys = [ 'sns_twitter', 'sns_facebook', 'sns_instagram', 'sns_youtube', 'sns_linkedin' ];
        foreach ( $sns_keys as $key ) {
            if ( ! empty( $data[ $key ] ) ) {
                $sameAs[] = esc_url( $data[ $key ] );
            }
        }
        if ( $sameAs ) {
            $schema['sameAs'] = $sameAs;
        }

        return $schema;
    }
}
