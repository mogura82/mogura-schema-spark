<?php
/**
 * Plugin Name: Mogura Schema Spark
 * Plugin URI:  https://github.com/mogura82/mogura-schema-spark
 * Description: 構造化データ（JSON-LD）をかんたんに設定できる日本語対応WordPressプラグイン。AIO（AI Overview）対策にも対応。
 * Version:     0.1.0
 * Author:      mogura82
 * License:     GPL-2.0+
 * Text Domain: mogura-schema-spark
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'MOGURA_SCHEMA_SPARK_VERSION', '0.1.0' );
define( 'MOGURA_SCHEMA_SPARK_DIR', plugin_dir_path( __FILE__ ) );
define( 'MOGURA_SCHEMA_SPARK_URL', plugin_dir_url( __FILE__ ) );

require_once MOGURA_SCHEMA_SPARK_DIR . 'includes/class-schema-manager.php';
require_once MOGURA_SCHEMA_SPARK_DIR . 'includes/class-schema-output.php';
require_once MOGURA_SCHEMA_SPARK_DIR . 'includes/schemas/class-schema-article.php';
require_once MOGURA_SCHEMA_SPARK_DIR . 'includes/schemas/class-schema-faqpage.php';
require_once MOGURA_SCHEMA_SPARK_DIR . 'includes/schemas/class-schema-localbusiness.php';
require_once MOGURA_SCHEMA_SPARK_DIR . 'includes/schemas/class-schema-organization.php';
require_once MOGURA_SCHEMA_SPARK_DIR . 'includes/schemas/class-schema-breadcrumb.php';
require_once MOGURA_SCHEMA_SPARK_DIR . 'includes/schemas/class-schema-website.php';
require_once MOGURA_SCHEMA_SPARK_DIR . 'includes/schemas/class-schema-webpage.php';
require_once MOGURA_SCHEMA_SPARK_DIR . 'admin/class-admin.php';
require_once MOGURA_SCHEMA_SPARK_DIR . 'admin/class-settings.php';

function mogura_schema_spark_init() {
    $output = new Mogura_Schema_Spark_Output();
    $output->init();

    $admin = new Mogura_Schema_Spark_Admin();
    $admin->init();

    $settings = new Mogura_Schema_Spark_Settings();
    $settings->init();
}
add_action( 'plugins_loaded', 'mogura_schema_spark_init' );
