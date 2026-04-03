<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Mogura_Schema_Spark_WebSite {

    public static function build( $data, $post_id ) {
        $schema = [
            '@context' => 'https://schema.org',
            '@type'    => 'WebSite',
            'name'     => isset( $data['site_name'] ) && $data['site_name'] !== ''
                            ? sanitize_text_field( $data['site_name'] )
                            : get_bloginfo( 'name' ),
            'url'      => home_url( '/' ),
        ];

        if ( ! empty( $data['site_description'] ) ) {
            $schema['description'] = sanitize_text_field( $data['site_description'] );
        }

        // サイト内検索（SearchAction）
        if ( ! empty( $data['enable_searchaction'] ) ) {
            $schema['potentialAction'] = [
                '@type'       => 'SearchAction',
                'target'      => [
                    '@type'       => 'EntryPoint',
                    'urlTemplate' => home_url( '/?s={search_term_string}' ),
                ],
                'query-input' => 'required name=search_term_string',
            ];
        }

        return $schema;
    }
}
