<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Mogura_Schema_Spark_Breadcrumb {

    public static function build( $data, $post_id ) {
        // 手動設定がある場合はそちらを優先
        if ( ! empty( $data['breadcrumb_items'] ) && is_array( $data['breadcrumb_items'] ) ) {
            return self::build_from_data( $data['breadcrumb_items'] );
        }

        // なければWordPressの構造から自動生成
        return self::build_auto( $post_id );
    }

    private static function build_from_data( $items ) {
        $list = [];
        $position = 1;
        foreach ( $items as $item ) {
            $name = isset( $item['name'] ) ? sanitize_text_field( $item['name'] ) : '';
            $url  = isset( $item['url'] )  ? esc_url( $item['url'] )             : '';
            if ( $name === '' ) continue;
            $entry = [
                '@type'    => 'ListItem',
                'position' => $position,
                'name'     => $name,
            ];
            if ( $url ) $entry['item'] = $url;
            $list[] = $entry;
            $position++;
        }

        if ( empty( $list ) ) return [];

        return [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => $list,
        ];
    }

    private static function build_auto( $post_id ) {
        $list = [];

        // トップ
        $list[] = [
            '@type'    => 'ListItem',
            'position' => 1,
            'name'     => get_bloginfo( 'name' ),
            'item'     => home_url( '/' ),
        ];

        // カテゴリー（投稿の場合）
        $post = get_post( $post_id );
        if ( $post && $post->post_type === 'post' ) {
            $cats = get_the_category( $post_id );
            if ( $cats ) {
                $cat = $cats[0];
                $list[] = [
                    '@type'    => 'ListItem',
                    'position' => 2,
                    'name'     => $cat->name,
                    'item'     => get_category_link( $cat->term_id ),
                ];
                $list[] = [
                    '@type'    => 'ListItem',
                    'position' => 3,
                    'name'     => get_the_title( $post_id ),
                    'item'     => get_permalink( $post_id ),
                ];
            } else {
                $list[] = [
                    '@type'    => 'ListItem',
                    'position' => 2,
                    'name'     => get_the_title( $post_id ),
                    'item'     => get_permalink( $post_id ),
                ];
            }
        } else {
            $list[] = [
                '@type'    => 'ListItem',
                'position' => 2,
                'name'     => get_the_title( $post_id ),
                'item'     => get_permalink( $post_id ),
            ];
        }

        return [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => $list,
        ];
    }
}
