<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Mogura_Schema_Spark_FAQPage {

    public static function build( $data, $post_id ) {
        $items = isset( $data['faq_items'] ) && is_array( $data['faq_items'] )
            ? $data['faq_items']
            : [];

        $entities = [];
        foreach ( $items as $item ) {
            $q = isset( $item['q'] ) ? sanitize_text_field( $item['q'] ) : '';
            $a = isset( $item['a'] ) ? wp_kses_post( $item['a'] ) : '';
            if ( $q === '' || $a === '' ) continue;

            $entities[] = [
                '@type'          => 'Question',
                'name'           => $q,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text'  => $a,
                ],
            ];
        }

        if ( empty( $entities ) ) return [];

        return [
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            'mainEntity' => $entities,
        ];
    }
}
