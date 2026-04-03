<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Mogura_Schema_Spark_Settings {

    public function init() {
        add_action( 'admin_menu',  [ $this, 'add_settings_page' ] );
        add_action( 'admin_init',  [ $this, 'register_settings' ] );
        add_action( 'wp_ajax_mogura_schema_spark_quick_save', [ $this, 'ajax_quick_save' ] );
    }

    public function ajax_quick_save() {
        check_ajax_referer( 'mogura_schema_spark_quick_save', 'nonce' );

        if ( ! current_user_can( 'edit_posts' ) ) {
            wp_send_json_error( [ 'message' => '権限がありません' ] );
        }

        $post_id = intval( $_POST['post_id'] ?? 0 );
        $type    = sanitize_text_field( wp_unslash( $_POST['schema_type'] ?? 'default' ) );

        if ( ! $post_id || ! get_post( $post_id ) ) {
            wp_send_json_error( [ 'message' => '投稿が見つかりません' ] );
        }

        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            wp_send_json_error( [ 'message' => '権限がありません' ] );
        }

        $allowed = array_keys( Mogura_Schema_Spark_Manager::post_type_schema_options() );
        $allowed[] = 'default';
        if ( ! in_array( $type, $allowed, true ) ) {
            wp_send_json_error( [ 'message' => '不正なSchemaタイプです' ] );
        }

        $data         = Mogura_Schema_Spark_Manager::get( $post_id );
        $data['type'] = $type;
        Mogura_Schema_Spark_Manager::save( $post_id, $data );

        wp_send_json_success( [ 'message' => '保存しました' ] );
    }

    public function add_settings_page() {
        $hook = add_options_page(
            'Mogura Schema Spark 設定',
            '⭐ Mogura Schema Spark',
            'manage_options',
            'mogura-schema-spark',
            [ $this, 'render_settings_page' ]
        );
        add_action( 'admin_print_styles-' . $hook,  [ $this, 'enqueue_assets' ] );
        add_action( 'admin_print_scripts-' . $hook, [ $this, 'enqueue_assets' ] );
    }

    public function enqueue_assets() {
        wp_enqueue_style(
            'mogura-schema-spark-admin',
            MOGURA_SCHEMA_SPARK_URL . 'assets/css/admin.css',
            [],
            MOGURA_SCHEMA_SPARK_VERSION
        );
        wp_enqueue_script(
            'mogura-schema-spark-admin',
            MOGURA_SCHEMA_SPARK_URL . 'assets/js/schema-editor.js',
            [ 'jquery' ],
            MOGURA_SCHEMA_SPARK_VERSION,
            true
        );
    }

    public function register_settings() {
        register_setting(
            'mogura_schema_spark_settings_group',
            Mogura_Schema_Spark_Manager::OPTION_KEY,
            [ $this, 'sanitize_settings' ]
        );
    }

    public function sanitize_settings( $raw ) {
        if ( ! is_array( $raw ) ) return [];

        $data = [];

        // 投稿タイプ別デフォルト
        $data['post_type_defaults'] = [];
        if ( isset( $raw['post_type_defaults'] ) && is_array( $raw['post_type_defaults'] ) ) {
            $allowed_types = array_keys( Mogura_Schema_Spark_Manager::post_type_schema_options() );
            foreach ( $raw['post_type_defaults'] as $pt => $type ) {
                $pt   = sanitize_key( $pt );
                $type = in_array( $type, $allowed_types, true ) ? $type : 'none';
                $data['post_type_defaults'][ $pt ] = $type;
            }
        }

        // Organization グローバル設定
        $org_text_fields = [
            'org_name', 'org_url', 'org_description', 'org_telephone', 'org_email',
            'sns_twitter', 'sns_facebook', 'sns_instagram', 'sns_youtube', 'sns_linkedin',
        ];
        $data['org'] = [];
        foreach ( $org_text_fields as $field ) {
            if ( isset( $raw['org'][ $field ] ) && $raw['org'][ $field ] !== '' ) {
                $data['org'][ $field ] = sanitize_text_field( $raw['org'][ $field ] );
            }
        }
        if ( isset( $raw['org']['org_logo_id'] ) ) {
            $data['org']['org_logo_id'] = intval( $raw['org']['org_logo_id'] );
        }

        // WebSite グローバル設定
        $data['site'] = [];
        foreach ( [ 'site_name', 'site_description' ] as $field ) {
            if ( isset( $raw['site'][ $field ] ) && $raw['site'][ $field ] !== '' ) {
                $data['site'][ $field ] = sanitize_text_field( $raw['site'][ $field ] );
            }
        }
        $data['site']['enable_searchaction'] = ! empty( $raw['site']['enable_searchaction'] ) ? 1 : 0;

        return $data;
    }

    public function render_settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) return;
        $settings = Mogura_Schema_Spark_Manager::get_settings();
        require_once MOGURA_SCHEMA_SPARK_DIR . 'admin/views/settings-page.php';
    }
}
