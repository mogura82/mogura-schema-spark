<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Mogura_Schema_Spark_Article {

    public static function build( $data, $post_id ) {
        $post        = get_post( $post_id );
        $author_id   = $post->post_author;
        $author_name = isset( $data['author_name'] ) && $data['author_name'] !== ''
            ? sanitize_text_field( $data['author_name'] )
            : get_the_author_meta( 'display_name', $author_id );

        $schema = [
            '@context'         => 'https://schema.org',
            '@type'            => isset( $data['article_type'] ) ? sanitize_text_field( $data['article_type'] ) : 'Article',
            'headline'         => isset( $data['headline'] ) && $data['headline'] !== ''
                                    ? sanitize_text_field( $data['headline'] )
                                    : get_the_title( $post_id ),
            'datePublished'    => get_the_date( 'c', $post_id ),
            'dateModified'     => get_the_modified_date( 'c', $post_id ),
            'author'           => [
                '@type' => 'Person',
                'name'  => $author_name,
            ],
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

        $publisher_name = ! empty( $data['publisher_name'] )
            ? sanitize_text_field( $data['publisher_name'] )
            : get_bloginfo( 'name' );
        $schema['publisher'] = [
            '@type' => 'Organization',
            'name'  => $publisher_name,
        ];

        $logo_id = isset( $data['publisher_logo_id'] ) ? intval( $data['publisher_logo_id'] ) : 0;
        if ( $logo_id ) {
            $logo = wp_get_attachment_image_src( $logo_id, 'full' );
            if ( $logo ) {
                $schema['publisher']['logo'] = [
                    '@type'  => 'ImageObject',
                    'url'    => $logo[0],
                    'width'  => $logo[1],
                    'height' => $logo[2],
                ];
            }
        }

        return $schema;
    }
}
