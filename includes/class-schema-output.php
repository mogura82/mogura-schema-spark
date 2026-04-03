<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Mogura_Schema_Spark_Output {

    public function init() {
        add_action( 'wp_head', [ $this, 'output_schema' ] );
    }

    public function output_schema() {
        if ( ! is_singular() ) return;

        $post_id   = get_the_ID();
        $post_type = get_post_type( $post_id );
        $data      = Mogura_Schema_Spark_Manager::get( $post_id );
        $type      = isset( $data['type'] ) ? $data['type'] : 'default';

        // 'default' または未設定 → 投稿タイプのデフォルトを使用
        if ( $type === 'default' || $type === '' ) {
            $type = Mogura_Schema_Spark_Manager::get_default_type( $post_type );
        }

        if ( $type === 'none' || empty( $type ) ) return;

        // タイプに関わらずグローバル設定をマージ（個別設定が空の項目のみ）
        $data = $this->merge_global_data( $type, $data );

        $schema = $this->build_schema( $type, $data, $post_id );
        if ( empty( $schema ) ) return;

        echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
    }

    /**
     * グローバル設定をデータにマージ（投稿ごとの設定を優先）
     */
    private function merge_global_data( $type, $data ) {
        $settings = Mogura_Schema_Spark_Manager::get_settings();

        // Organization 情報をマージ
        if ( in_array( $type, [ 'Organization', 'LocalBusiness' ], true ) && ! empty( $settings['org'] ) ) {
            foreach ( $settings['org'] as $k => $v ) {
                if ( empty( $data[ $k ] ) ) $data[ $k ] = $v;
            }
        }

        // WebSite 情報をマージ
        if ( $type === 'WebSite' && ! empty( $settings['site'] ) ) {
            foreach ( $settings['site'] as $k => $v ) {
                if ( empty( $data[ $k ] ) ) $data[ $k ] = $v;
            }
        }

        // Article の publisher にグローバル組織情報をセット
        if ( in_array( $type, [ 'Article', 'WebPage' ], true ) && ! empty( $settings['org'] ) ) {
            if ( empty( $data['publisher_name'] ) && ! empty( $settings['org']['org_name'] ) ) {
                $data['publisher_name'] = $settings['org']['org_name'];
            }
            if ( empty( $data['publisher_logo_id'] ) && ! empty( $settings['org']['org_logo_id'] ) ) {
                $data['publisher_logo_id'] = $settings['org']['org_logo_id'];
            }
        }

        return $data;
    }

    private function build_schema( $type, $data, $post_id ) {
        switch ( $type ) {
            case 'Article':
                return Mogura_Schema_Spark_Article::build( $data, $post_id );
            case 'WebPage':
                return Mogura_Schema_Spark_WebPage::build( $data, $post_id );
            case 'FAQPage':
                return Mogura_Schema_Spark_FAQPage::build( $data, $post_id );
            case 'LocalBusiness':
                return Mogura_Schema_Spark_LocalBusiness::build( $data, $post_id );
            case 'Organization':
                return Mogura_Schema_Spark_Organization::build( $data, $post_id );
            case 'BreadcrumbList':
                return Mogura_Schema_Spark_Breadcrumb::build( $data, $post_id );
            case 'WebSite':
                return Mogura_Schema_Spark_WebSite::build( $data, $post_id );
            default:
                return [];
        }
    }
}
