<?php
/**
 * Meta Box Class
 *
 * @package Kashiwazaki_SEO_Canonical
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Meta Box Class
 */
class Kashiwazaki_SEO_Canonical_Meta_Box {

    /**
     * Meta key for canonical URL
     *
     * @var string
     */
    const META_KEY = '_kashiwazaki_seo_canonical_url';

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
        add_action( 'save_post', array( $this, 'save_meta_box' ), 10, 2 );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
    }

    /**
     * Add meta box
     */
    public function add_meta_box() {
        $post_types = $this->get_supported_post_types();

        foreach ( $post_types as $post_type ) {
            add_meta_box(
                'kashiwazaki_seo_canonical_meta_box',
                __( 'Kashiwazaki SEO Canonical', 'kashiwazaki-seo-canonical' ),
                array( $this, 'render_meta_box' ),
                $post_type,
                'normal',
                'high'
            );
        }
    }

    /**
     * Get supported post types
     *
     * @return array
     */
    private function get_supported_post_types() {
        $post_types = get_post_types( array( 'public' => true ), 'names' );
        $excluded = array( 'attachment' );
        return array_diff( $post_types, $excluded );
    }

    /**
     * Render meta box
     *
     * @param WP_Post $post Post object.
     */
    public function render_meta_box( $post ) {
        wp_nonce_field( 'kashiwazaki_seo_canonical_save', 'kashiwazaki_seo_canonical_nonce' );

        $canonical_url = get_post_meta( $post->ID, self::META_KEY, true );
        $current_url = get_permalink( $post->ID );
        ?>
        <div class="kashiwazaki-seo-canonical-meta-box">
            <p>
                <label for="kashiwazaki_seo_canonical_url">
                    <strong><?php esc_html_e( 'Canonical URL', 'kashiwazaki-seo-canonical' ); ?></strong>
                </label>
            </p>
            <p>
                <input
                    type="url"
                    id="kashiwazaki_seo_canonical_url"
                    name="kashiwazaki_seo_canonical_url"
                    value="<?php echo esc_attr( $canonical_url ); ?>"
                    class="large-text"
                    placeholder="<?php echo esc_attr( $current_url ); ?>"
                >
            </p>
            <p class="description">
                <?php esc_html_e( '空欄の場合、現在のページURLが自動的にcanonical URLとして使用されます（設定で無効化可能）。', 'kashiwazaki-seo-canonical' ); ?>
                <br>
                <?php esc_html_e( '外部URLを入力することも可能です。', 'kashiwazaki-seo-canonical' ); ?>
            </p>
            <p class="description">
                <strong><?php esc_html_e( '現在のページURL:', 'kashiwazaki-seo-canonical' ); ?></strong>
                <code><?php echo esc_html( $current_url ); ?></code>
            </p>
        </div>
        <style>
            .kashiwazaki-seo-canonical-meta-box {
                padding: 10px 0;
            }
            .kashiwazaki-seo-canonical-meta-box input[type="url"] {
                width: 100%;
            }
            .kashiwazaki-seo-canonical-meta-box .description {
                margin-top: 8px;
            }
        </style>
        <?php
    }

    /**
     * Save meta box
     *
     * @param int     $post_id Post ID.
     * @param WP_Post $post    Post object.
     */
    public function save_meta_box( $post_id, $post ) {
        // Check nonce
        if ( ! isset( $_POST['kashiwazaki_seo_canonical_nonce'] ) ||
             ! wp_verify_nonce( $_POST['kashiwazaki_seo_canonical_nonce'], 'kashiwazaki_seo_canonical_save' ) ) {
            return;
        }

        // Check autosave
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        // Check permissions
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        // Check post type
        $post_types = $this->get_supported_post_types();
        if ( ! in_array( $post->post_type, $post_types, true ) ) {
            return;
        }

        // Save or delete meta
        if ( isset( $_POST['kashiwazaki_seo_canonical_url'] ) ) {
            $canonical_url = sanitize_url( wp_unslash( $_POST['kashiwazaki_seo_canonical_url'] ) );

            if ( ! empty( $canonical_url ) ) {
                update_post_meta( $post_id, self::META_KEY, $canonical_url );
            } else {
                delete_post_meta( $post_id, self::META_KEY );
            }
        }
    }

    /**
     * Enqueue scripts
     *
     * @param string $hook Current admin page hook.
     */
    public function enqueue_scripts( $hook ) {
        if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
            return;
        }

        $screen = get_current_screen();
        $post_types = $this->get_supported_post_types();

        if ( ! in_array( $screen->post_type, $post_types, true ) ) {
            return;
        }

        wp_add_inline_style( 'common', '
            #kashiwazaki_seo_canonical_meta_box .inside {
                padding: 0 12px 12px;
            }
        ' );
    }

    /**
     * Get canonical URL for a post
     *
     * @param int $post_id Post ID.
     * @return string
     */
    public static function get_canonical_url( $post_id ) {
        return get_post_meta( $post_id, self::META_KEY, true );
    }
}
