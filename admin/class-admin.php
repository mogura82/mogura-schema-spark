<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Mogura_Schema_Spark_Admin {

    public function init() {
        add_action( 'add_meta_boxes', [ $this, 'add_meta_box' ] );
        add_action( 'save_post',      [ $this, 'save_meta_box' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
        add_filter( 'plugin_action_links_mogura-schema-spark/mogura-schema-spark.php', [ $this, 'add_settings_link' ] );
    }

    public function add_settings_link( $links ) {
        $link = '<a href="' . admin_url( 'options-general.php?page=mogura-schema-spark' ) . '">設定</a>';
        array_unshift( $links, $link );
        return $links;
    }

    public function add_meta_box() {
        $screens = [ 'post', 'page' ];
        foreach ( $screens as $screen ) {
            add_meta_box(
                'mogura_schema_spark_meta_box',
                '⭐ Mogura Schema Spark — 構造化データ設定',
                [ $this, 'render_meta_box' ],
                $screen,
                'normal',
                'high'
            );
        }
    }

    public function enqueue_assets( $hook ) {
        if ( ! in_array( $hook, [ 'post.php', 'post-new.php' ], true ) ) return;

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

        wp_localize_script( 'mogura-schema-spark-admin', 'schemaStar', [
            'nonce' => wp_create_nonce( 'mogura_schema_spark_nonce' ),
        ] );
    }

    public function render_meta_box( $post ) {
        wp_nonce_field( 'mogura_schema_spark_save', 'mogura_schema_spark_nonce' );
        $data = Mogura_Schema_Spark_Manager::get( $post->ID );
        $type = isset( $data['type'] ) && $data['type'] !== '' ? $data['type'] : 'default';
        $types = Mogura_Schema_Spark_Manager::schema_types();
        require_once MOGURA_SCHEMA_SPARK_DIR . 'admin/views/meta-box.php';
    }

    public function save_meta_box( $post_id ) {
        if ( ! isset( $_POST['mogura_schema_spark_nonce'] ) ) return;
        if ( ! wp_verify_nonce( wp_unslash( $_POST['mogura_schema_spark_nonce'] ), 'mogura_schema_spark_save' ) ) return;
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
        if ( ! current_user_can( 'edit_post', $post_id ) ) return;

        $raw = isset( $_POST['mogura_schema_spark'] ) ? wp_unslash( $_POST['mogura_schema_spark'] ) : [];
        $data = $this->sanitize_data( $raw );
        Mogura_Schema_Spark_Manager::save( $post_id, $data );
    }

    private function sanitize_data( $raw ) {
        if ( ! is_array( $raw ) ) return [];

        $data = [];
        $data['type'] = isset( $raw['type'] ) ? sanitize_text_field( $raw['type'] ) : 'none';

        // Article
        $text_fields = [
            'article_type', 'headline', 'description', 'author_name',
            'business_name', 'business_type', 'telephone', 'url', 'price_range',
            'postal_code', 'address_region', 'address_city', 'street_address',
            'latitude', 'longitude',
            'org_name', 'org_url', 'org_description', 'org_telephone', 'org_email',
            'sns_twitter', 'sns_facebook', 'sns_instagram', 'sns_youtube', 'sns_linkedin',
            'site_name', 'site_description',
        ];
        foreach ( $text_fields as $field ) {
            if ( isset( $raw[ $field ] ) ) {
                $data[ $field ] = sanitize_text_field( $raw[ $field ] );
            }
        }

        $data['enable_searchaction'] = ! empty( $raw['enable_searchaction'] ) ? 1 : 0;

        // 画像ID
        foreach ( [ 'publisher_logo_id', 'org_logo_id' ] as $field ) {
            if ( isset( $raw[ $field ] ) ) {
                $data[ $field ] = intval( $raw[ $field ] );
            }
        }

        // FAQ items
        if ( isset( $raw['faq_items'] ) && is_array( $raw['faq_items'] ) ) {
            $data['faq_items'] = [];
            foreach ( $raw['faq_items'] as $item ) {
                $data['faq_items'][] = [
                    'q' => sanitize_text_field( $item['q'] ?? '' ),
                    'a' => wp_kses_post( $item['a'] ?? '' ),
                ];
            }
        }

        // パンくず items
        if ( isset( $raw['breadcrumb_items'] ) && is_array( $raw['breadcrumb_items'] ) ) {
            $data['breadcrumb_items'] = [];
            foreach ( $raw['breadcrumb_items'] as $item ) {
                $data['breadcrumb_items'][] = [
                    'name' => sanitize_text_field( $item['name'] ?? '' ),
                    'url'  => esc_url_raw( $item['url'] ?? '' ),
                ];
            }
        }

        // 営業時間
        if ( isset( $raw['opening_hours'] ) && is_array( $raw['opening_hours'] ) ) {
            $data['opening_hours'] = array_map( 'sanitize_text_field', $raw['opening_hours'] );
        }

        return $data;
    }
}
