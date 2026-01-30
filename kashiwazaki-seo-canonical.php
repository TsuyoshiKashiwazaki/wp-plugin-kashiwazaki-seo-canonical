<?php
/**
 * Plugin Name: Kashiwazaki SEO Canonical
 * Plugin URI: https://www.tsuyoshikashiwazaki.jp
 * Description: 投稿・固定ページ・カスタム投稿のcanonical URLを柔軟に設定できるSEOプラグイン。ページネーション対応、HTTPS正規化、www統一機能を搭載。
 * Version: 1.0.0
 * Author: 柏崎剛 (Tsuyoshi Kashiwazaki)
 * Author URI: https://www.tsuyoshikashiwazaki.jp/profile/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: kashiwazaki-seo-canonical
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'KASHIWAZAKI_SEO_CANONICAL_VERSION', '1.0.0' );
define( 'KASHIWAZAKI_SEO_CANONICAL_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'KASHIWAZAKI_SEO_CANONICAL_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'KASHIWAZAKI_SEO_CANONICAL_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Main plugin class
 */
class Kashiwazaki_SEO_Canonical {

    /**
     * Instance
     *
     * @var Kashiwazaki_SEO_Canonical
     */
    private static $instance = null;

    /**
     * Get instance
     *
     * @return Kashiwazaki_SEO_Canonical
     */
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }

    /**
     * Load dependencies
     */
    private function load_dependencies() {
        require_once KASHIWAZAKI_SEO_CANONICAL_PLUGIN_DIR . 'includes/class-admin-settings.php';
        require_once KASHIWAZAKI_SEO_CANONICAL_PLUGIN_DIR . 'includes/class-meta-box.php';
        require_once KASHIWAZAKI_SEO_CANONICAL_PLUGIN_DIR . 'includes/class-canonical-output.php';
        require_once KASHIWAZAKI_SEO_CANONICAL_PLUGIN_DIR . 'includes/class-canonical-list.php';
    }

    /**
     * Initialize hooks
     */
    private function init_hooks() {
        add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );
        add_filter( 'plugin_action_links_' . KASHIWAZAKI_SEO_CANONICAL_PLUGIN_BASENAME, array( $this, 'add_settings_link' ) );

        // Initialize components
        new Kashiwazaki_SEO_Canonical_Admin_Settings();
        new Kashiwazaki_SEO_Canonical_Meta_Box();
        new Kashiwazaki_SEO_Canonical_Output();
        new Kashiwazaki_SEO_Canonical_List();
    }

    /**
     * Load text domain
     */
    public function load_textdomain() {
        load_plugin_textdomain(
            'kashiwazaki-seo-canonical',
            false,
            dirname( KASHIWAZAKI_SEO_CANONICAL_PLUGIN_BASENAME ) . '/languages'
        );
    }

    /**
     * Add settings link to plugin list
     *
     * @param array $links Plugin action links.
     * @return array
     */
    public function add_settings_link( $links ) {
        $settings_link = '<a href="' . admin_url( 'admin.php?page=kashiwazaki-seo-canonical' ) . '">' . __( '設定', 'kashiwazaki-seo-canonical' ) . '</a>';
        array_unshift( $links, $settings_link );
        return $links;
    }

    /**
     * Get plugin options
     *
     * @return array
     */
    public static function get_options() {
        $defaults = array(
            'auto_canonical_enabled'       => true,
            'pagination_canonical_enabled' => true,
            'https_normalize_enabled'      => false,
            'www_option'                   => 'none', // 'none', 'with_www', 'without_www'
            'remove_other_canonicals'      => true,
        );
        $options = get_option( 'kashiwazaki_seo_canonical_options', array() );
        return wp_parse_args( $options, $defaults );
    }
}

/**
 * Activation hook
 */
function kashiwazaki_seo_canonical_activate() {
    $default_options = array(
        'auto_canonical_enabled'       => true,
        'pagination_canonical_enabled' => true,
        'https_normalize_enabled'      => false,
        'www_option'                   => 'none',
        'remove_other_canonicals'      => true,
    );
    if ( ! get_option( 'kashiwazaki_seo_canonical_options' ) ) {
        add_option( 'kashiwazaki_seo_canonical_options', $default_options );
    }
}
register_activation_hook( __FILE__, 'kashiwazaki_seo_canonical_activate' );

/**
 * Deactivation hook
 */
function kashiwazaki_seo_canonical_deactivate() {
    // Clean up if needed
}
register_deactivation_hook( __FILE__, 'kashiwazaki_seo_canonical_deactivate' );

// Initialize plugin
Kashiwazaki_SEO_Canonical::get_instance();
