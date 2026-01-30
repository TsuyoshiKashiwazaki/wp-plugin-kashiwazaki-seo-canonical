<?php
/**
 * Admin Settings Class
 *
 * @package Kashiwazaki_SEO_Canonical
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Admin Settings Class
 */
class Kashiwazaki_SEO_Canonical_Admin_Settings {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_styles' ) );
    }

    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_menu_page(
            __( 'Kashiwazaki SEO Canonical', 'kashiwazaki-seo-canonical' ),
            __( 'Kashiwazaki SEO Canonical', 'kashiwazaki-seo-canonical' ),
            'manage_options',
            'kashiwazaki-seo-canonical',
            array( $this, 'render_settings_page' ),
            'dashicons-admin-links',
            81
        );

        add_submenu_page(
            'kashiwazaki-seo-canonical',
            __( '設定', 'kashiwazaki-seo-canonical' ),
            __( '設定', 'kashiwazaki-seo-canonical' ),
            'manage_options',
            'kashiwazaki-seo-canonical',
            array( $this, 'render_settings_page' )
        );
    }

    /**
     * Register settings
     */
    public function register_settings() {
        register_setting(
            'kashiwazaki_seo_canonical_settings',
            'kashiwazaki_seo_canonical_options',
            array( $this, 'sanitize_options' )
        );

        add_settings_section(
            'kashiwazaki_seo_canonical_general',
            __( '一般設定', 'kashiwazaki-seo-canonical' ),
            array( $this, 'render_section_description' ),
            'kashiwazaki-seo-canonical'
        );

        add_settings_field(
            'auto_canonical_enabled',
            __( '自動canonical出力', 'kashiwazaki-seo-canonical' ),
            array( $this, 'render_auto_canonical_field' ),
            'kashiwazaki-seo-canonical',
            'kashiwazaki_seo_canonical_general'
        );

        add_settings_field(
            'pagination_canonical_enabled',
            __( 'ページネーション正規化', 'kashiwazaki-seo-canonical' ),
            array( $this, 'render_pagination_canonical_field' ),
            'kashiwazaki-seo-canonical',
            'kashiwazaki_seo_canonical_general'
        );

        add_settings_field(
            'https_normalize_enabled',
            __( 'HTTPS正規化', 'kashiwazaki-seo-canonical' ),
            array( $this, 'render_https_normalize_field' ),
            'kashiwazaki-seo-canonical',
            'kashiwazaki_seo_canonical_general'
        );

        add_settings_field(
            'www_option',
            __( 'www統一オプション', 'kashiwazaki-seo-canonical' ),
            array( $this, 'render_www_option_field' ),
            'kashiwazaki-seo-canonical',
            'kashiwazaki_seo_canonical_general'
        );

        add_settings_field(
            'remove_other_canonicals',
            __( '他プラグインのcanonical除去', 'kashiwazaki-seo-canonical' ),
            array( $this, 'render_remove_other_canonicals_field' ),
            'kashiwazaki-seo-canonical',
            'kashiwazaki_seo_canonical_general'
        );
    }

    /**
     * Sanitize options
     *
     * @param array $input Input options.
     * @return array
     */
    public function sanitize_options( $input ) {
        $sanitized = array();

        $sanitized['auto_canonical_enabled'] = isset( $input['auto_canonical_enabled'] ) ? (bool) $input['auto_canonical_enabled'] : false;
        $sanitized['pagination_canonical_enabled'] = isset( $input['pagination_canonical_enabled'] ) ? (bool) $input['pagination_canonical_enabled'] : false;
        $sanitized['https_normalize_enabled'] = isset( $input['https_normalize_enabled'] ) ? (bool) $input['https_normalize_enabled'] : false;

        $valid_www_options = array( 'none', 'with_www', 'without_www' );
        $sanitized['www_option'] = isset( $input['www_option'] ) && in_array( $input['www_option'], $valid_www_options, true )
            ? $input['www_option']
            : 'none';

        $sanitized['remove_other_canonicals'] = isset( $input['remove_other_canonicals'] ) ? (bool) $input['remove_other_canonicals'] : false;

        return $sanitized;
    }

    /**
     * Render section description
     */
    public function render_section_description() {
        echo '<p>' . esc_html__( 'canonical URLの出力に関する設定を行います。', 'kashiwazaki-seo-canonical' ) . '</p>';
    }

    /**
     * Render auto canonical field
     */
    public function render_auto_canonical_field() {
        $options = Kashiwazaki_SEO_Canonical::get_options();
        ?>
        <label>
            <input type="checkbox" name="kashiwazaki_seo_canonical_options[auto_canonical_enabled]" value="1" <?php checked( $options['auto_canonical_enabled'], true ); ?>>
            <?php esc_html_e( 'canonical URLが未設定の場合、現在のページURLを自動で出力する', 'kashiwazaki-seo-canonical' ); ?>
        </label>
        <p class="description">
            <?php esc_html_e( '投稿・固定ページでcanonical URLを個別に設定していない場合、自動的に現在のURLをcanonicalとして出力します。', 'kashiwazaki-seo-canonical' ); ?>
        </p>
        <?php
    }

    /**
     * Render pagination canonical field
     */
    public function render_pagination_canonical_field() {
        $options = Kashiwazaki_SEO_Canonical::get_options();
        ?>
        <label>
            <input type="checkbox" name="kashiwazaki_seo_canonical_options[pagination_canonical_enabled]" value="1" <?php checked( $options['pagination_canonical_enabled'], true ); ?>>
            <?php esc_html_e( 'ページネーション（/page/2/など）で1ページ目のURLをcanonicalに設定する', 'kashiwazaki-seo-canonical' ); ?>
        </label>
        <p class="description">
            <?php esc_html_e( 'アーカイブページなどの2ページ目以降で、1ページ目のURLをcanonicalとして出力します。', 'kashiwazaki-seo-canonical' ); ?>
        </p>
        <?php
    }

    /**
     * Render HTTPS normalize field
     */
    public function render_https_normalize_field() {
        $options = Kashiwazaki_SEO_Canonical::get_options();
        ?>
        <label>
            <input type="checkbox" name="kashiwazaki_seo_canonical_options[https_normalize_enabled]" value="1" <?php checked( $options['https_normalize_enabled'], true ); ?>>
            <?php esc_html_e( 'canonical URLを常にHTTPSで出力する', 'kashiwazaki-seo-canonical' ); ?>
        </label>
        <p class="description">
            <?php esc_html_e( 'HTTPでアクセスされた場合でも、canonical URLはHTTPSスキームで出力します。', 'kashiwazaki-seo-canonical' ); ?>
        </p>
        <?php
    }

    /**
     * Render www option field
     */
    public function render_www_option_field() {
        $options = Kashiwazaki_SEO_Canonical::get_options();
        ?>
        <fieldset>
            <label>
                <input type="radio" name="kashiwazaki_seo_canonical_options[www_option]" value="none" <?php checked( $options['www_option'], 'none' ); ?>>
                <?php esc_html_e( '変更しない（サイト設定に従う）', 'kashiwazaki-seo-canonical' ); ?>
            </label>
            <br>
            <label>
                <input type="radio" name="kashiwazaki_seo_canonical_options[www_option]" value="with_www" <?php checked( $options['www_option'], 'with_www' ); ?>>
                <?php esc_html_e( 'wwwありに統一する', 'kashiwazaki-seo-canonical' ); ?>
            </label>
            <br>
            <label>
                <input type="radio" name="kashiwazaki_seo_canonical_options[www_option]" value="without_www" <?php checked( $options['www_option'], 'without_www' ); ?>>
                <?php esc_html_e( 'wwwなしに統一する', 'kashiwazaki-seo-canonical' ); ?>
            </label>
        </fieldset>
        <p class="description">
            <?php esc_html_e( 'canonical URLのwwwの有無を統一します。', 'kashiwazaki-seo-canonical' ); ?>
        </p>
        <?php
    }

    /**
     * Render remove other canonicals field
     */
    public function render_remove_other_canonicals_field() {
        $options = Kashiwazaki_SEO_Canonical::get_options();
        ?>
        <label>
            <input type="checkbox" name="kashiwazaki_seo_canonical_options[remove_other_canonicals]" value="1" <?php checked( $options['remove_other_canonicals'], true ); ?>>
            <?php esc_html_e( '他のプラグインやテーマが出力するcanonicalタグを除去する', 'kashiwazaki-seo-canonical' ); ?>
        </label>
        <p class="description">
            <?php esc_html_e( 'WordPress標準のcanonical出力に加えて、他のプラグインやテーマが出力するcanonicalタグも除去し、このプラグインのみがcanonicalを出力するようにします。', 'kashiwazaki-seo-canonical' ); ?>
        </p>
        <?php
    }

    /**
     * Enqueue admin styles
     *
     * @param string $hook Current admin page hook.
     */
    public function enqueue_admin_styles( $hook ) {
        if ( strpos( $hook, 'kashiwazaki-seo-canonical' ) === false ) {
            return;
        }

        wp_add_inline_style( 'common', '
            .kashiwazaki-seo-canonical-wrap {
                max-width: 800px;
            }
            .kashiwazaki-seo-canonical-wrap .form-table th {
                width: 200px;
            }
            .kashiwazaki-seo-canonical-header {
                background: #fff;
                border: 1px solid #ccd0d4;
                padding: 20px;
                margin: 20px 0;
            }
            .kashiwazaki-seo-canonical-header h1 {
                margin: 0 0 10px 0;
                padding: 0;
            }
        ' );
    }

    /**
     * Render settings page
     */
    public function render_settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        if ( isset( $_GET['settings-updated'] ) ) {
            add_settings_error(
                'kashiwazaki_seo_canonical_messages',
                'kashiwazaki_seo_canonical_message',
                __( '設定を保存しました。', 'kashiwazaki-seo-canonical' ),
                'updated'
            );
        }

        settings_errors( 'kashiwazaki_seo_canonical_messages' );
        ?>
        <div class="wrap kashiwazaki-seo-canonical-wrap">
            <div class="kashiwazaki-seo-canonical-header">
                <h1><?php esc_html_e( 'Kashiwazaki SEO Canonical 設定', 'kashiwazaki-seo-canonical' ); ?></h1>
                <p><?php esc_html_e( 'canonical URLの出力方法を設定します。', 'kashiwazaki-seo-canonical' ); ?></p>
            </div>

            <form method="post" action="options.php">
                <?php
                settings_fields( 'kashiwazaki_seo_canonical_settings' );
                do_settings_sections( 'kashiwazaki-seo-canonical' );
                submit_button( __( '設定を保存', 'kashiwazaki-seo-canonical' ) );
                ?>
            </form>
        </div>
        <?php
    }
}
