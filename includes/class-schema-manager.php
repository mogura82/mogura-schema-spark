<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Mogura_Schema_Spark_Manager {

    const META_KEY      = '_mogura_schema_spark_data';
    const OPTION_KEY    = 'mogura_schema_spark_settings';

    public static function get( $post_id ) {
        $data = get_post_meta( $post_id, self::META_KEY, true );
        return is_array( $data ) ? $data : [];
    }

    public static function save( $post_id, array $data ) {
        update_post_meta( $post_id, self::META_KEY, $data );
    }

    /**
     * サイト全体設定を取得
     */
    public static function get_settings() {
        $defaults = [
            'post_type_defaults' => [
                'post' => 'Article',
                'page' => 'WebPage',
            ],
            'org'  => [],
            'site' => [],
        ];
        $saved = get_option( self::OPTION_KEY, [] );
        return array_replace_recursive( $defaults, is_array( $saved ) ? $saved : [] );
    }

    /**
     * 投稿タイプのデフォルトSchemaタイプを取得
     */
    public static function get_default_type( $post_type ) {
        $settings = self::get_settings();
        return isset( $settings['post_type_defaults'][ $post_type ] )
            ? $settings['post_type_defaults'][ $post_type ]
            : 'none';
    }

    /**
     * 登録済みのSchemaタイプ一覧（メタボックス用）
     */
    public static function schema_types() {
        return [
            'default'       => '（投稿タイプのデフォルトを使用）',
            'none'          => '（このページには設定しない）',
            'Article'       => '記事 / ブログ投稿',
            'WebPage'       => 'Webページ',
            'FAQPage'       => 'よくある質問（FAQ）',
            'LocalBusiness' => 'ローカルビジネス',
            'Organization'  => '組織・企業',
            'BreadcrumbList'=> 'パンくずリスト',
            'WebSite'       => 'Webサイト',
        ];
    }

    /**
     * 設定ページ用のSchemaタイプ一覧（投稿タイプデフォルト選択用）
     */
    public static function post_type_schema_options() {
        return [
            'none'          => '（設定しない）',
            'Article'       => '記事 / ブログ投稿',
            'WebPage'       => 'Webページ',
            'FAQPage'       => 'よくある質問（FAQ）',
            'LocalBusiness' => 'ローカルビジネス',
            'Organization'  => '組織・企業',
        ];
    }
}
