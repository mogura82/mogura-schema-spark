<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Mogura_Schema_Spark_WebPage {

    public static function build( $data, $post_id ) {
        $schema = [
            '@context'  => 'https://schema.org',
            '@type'     => isset( $data['webpage_type'] ) && $data['webpage_type'] !== ''
                            ? sanitize_text_field( $data['webpage_type'] )
                            : 'WebPage',
            'name'      => isset( $data['headline'] ) && $data['headline'] !== ''
                            ? sanitize_text_field( $data['headline'] )
                            : get_the_title( $post_id ),
            'url'       => get_permalink( $post_id ),
            'datePublished' => get_the_date( 'c', $post_id ),
            'dateModified'  => get_the_modified_date( 'c', $post_id ),
        ];

        if ( ! empty( $data['description'] ) ) {
            $schema['description'] = sanitize_text_field( $data['description'] );
        }

        $thumbnail_id = get_post_thumbnail_id( $post_id );
        if ( $thumbnail_id ) {
            $img = wp_get_attachment_image_src( $thumbnail_id, 'full' );
            if ( $img ) {
                $schema['image'] = $img[0];
            }
        }

        return $schema;
    }
}
