<?php
/**
 * Canonical List Class
 *
 * @package Kashiwazaki_SEO_Canonical
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Canonical List Class
 */
class Kashiwazaki_SEO_Canonical_List {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_submenu' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
    }

    /**
     * Add submenu
     */
    public function add_submenu() {
        add_submenu_page(
            'kashiwazaki-seo-canonical',
            __( 'Canonical URL 一覧', 'kashiwazaki-seo-canonical' ),
            __( 'Canonical URL 一覧', 'kashiwazaki-seo-canonical' ),
            'manage_options',
            'kashiwazaki-seo-canonical-list',
            array( $this, 'render_list_page' )
        );
    }

    /**
     * Enqueue scripts
     *
     * @param string $hook Current admin page hook.
     */
    public function enqueue_scripts( $hook ) {
        if ( 'kashiwazaki-seo-canonical_page_kashiwazaki-seo-canonical-list' !== $hook ) {
            return;
        }

        wp_add_inline_style( 'common', '
            .kashiwazaki-seo-canonical-list-wrap {
                max-width: 1200px;
            }
            .kashiwazaki-seo-canonical-list-wrap .tablenav {
                margin: 15px 0;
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
            .canonical-url-column {
                max-width: 400px;
                word-break: break-all;
            }
            .canonical-type-custom {
                color: #0073aa;
                font-weight: bold;
            }
            .canonical-type-auto {
                color: #666;
            }
            .column-canonical_url {
                width: 35%;
            }
            .column-post_type {
                width: 10%;
            }
            .column-canonical_type {
                width: 10%;
            }
            .widefat td {
                vertical-align: middle;
            }
            .filter-section {
                background: #fff;
                border: 1px solid #ccd0d4;
                padding: 15px;
                margin-bottom: 20px;
            }
            .filter-section select,
            .filter-section input[type="text"] {
                margin-right: 10px;
            }
        ' );
    }

    /**
     * Render list page
     */
    public function render_list_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        // Get filter values
        $post_type_filter = isset( $_GET['post_type_filter'] ) ? sanitize_text_field( $_GET['post_type_filter'] ) : '';
        $canonical_filter = isset( $_GET['canonical_filter'] ) ? sanitize_text_field( $_GET['canonical_filter'] ) : '';
        $search_query = isset( $_GET['s'] ) ? sanitize_text_field( $_GET['s'] ) : '';

        // Pagination
        $per_page = 20;
        $current_page = isset( $_GET['paged'] ) ? max( 1, intval( $_GET['paged'] ) ) : 1;

        // Get posts
        $result = $this->get_posts_with_canonical( $post_type_filter, $canonical_filter, $search_query, $current_page, $per_page );
        $posts = $result['posts'];
        $total_posts = $result['total'];
        $total_pages = ceil( $total_posts / $per_page );

        // Get post types for filter
        $post_types = $this->get_public_post_types();
        ?>
        <div class="wrap kashiwazaki-seo-canonical-list-wrap">
            <div class="kashiwazaki-seo-canonical-header">
                <h1><?php esc_html_e( 'Canonical URL 一覧', 'kashiwazaki-seo-canonical' ); ?></h1>
                <p><?php esc_html_e( 'canonical URLが設定されているページの一覧を表示します。', 'kashiwazaki-seo-canonical' ); ?></p>
            </div>

            <div class="filter-section">
                <form method="get">
                    <input type="hidden" name="page" value="kashiwazaki-seo-canonical-list">

                    <label for="post_type_filter"><?php esc_html_e( '投稿タイプ:', 'kashiwazaki-seo-canonical' ); ?></label>
                    <select name="post_type_filter" id="post_type_filter">
                        <option value=""><?php esc_html_e( 'すべて', 'kashiwazaki-seo-canonical' ); ?></option>
                        <?php foreach ( $post_types as $pt_name => $pt_label ) : ?>
                            <option value="<?php echo esc_attr( $pt_name ); ?>" <?php selected( $post_type_filter, $pt_name ); ?>>
                                <?php echo esc_html( $pt_label ); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="canonical_filter"><?php esc_html_e( 'Canonical設定:', 'kashiwazaki-seo-canonical' ); ?></label>
                    <select name="canonical_filter" id="canonical_filter">
                        <option value=""><?php esc_html_e( 'すべて', 'kashiwazaki-seo-canonical' ); ?></option>
                        <option value="custom" <?php selected( $canonical_filter, 'custom' ); ?>>
                            <?php esc_html_e( 'カスタム設定あり', 'kashiwazaki-seo-canonical' ); ?>
                        </option>
                        <option value="auto" <?php selected( $canonical_filter, 'auto' ); ?>>
                            <?php esc_html_e( '自動（未設定）', 'kashiwazaki-seo-canonical' ); ?>
                        </option>
                    </select>

                    <input type="text" name="s" value="<?php echo esc_attr( $search_query ); ?>" placeholder="<?php esc_attr_e( 'タイトル検索...', 'kashiwazaki-seo-canonical' ); ?>">

                    <?php submit_button( __( '絞り込み', 'kashiwazaki-seo-canonical' ), 'secondary', 'filter_submit', false ); ?>
                </form>
            </div>

            <div class="tablenav top">
                <div class="tablenav-pages">
                    <span class="displaying-num">
                        <?php
                        printf(
                            /* translators: %s: Number of items */
                            esc_html( _n( '%s件', '%s件', $total_posts, 'kashiwazaki-seo-canonical' ) ),
                            number_format_i18n( $total_posts )
                        );
                        ?>
                    </span>
                    <?php if ( $total_pages > 1 ) : ?>
                        <?php echo $this->render_pagination( $current_page, $total_pages, $post_type_filter, $canonical_filter, $search_query ); ?>
                    <?php endif; ?>
                </div>
            </div>

            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th scope="col" class="column-title"><?php esc_html_e( 'タイトル', 'kashiwazaki-seo-canonical' ); ?></th>
                        <th scope="col" class="column-post_type"><?php esc_html_e( '投稿タイプ', 'kashiwazaki-seo-canonical' ); ?></th>
                        <th scope="col" class="column-canonical_url"><?php esc_html_e( 'Canonical URL', 'kashiwazaki-seo-canonical' ); ?></th>
                        <th scope="col" class="column-canonical_type"><?php esc_html_e( '設定タイプ', 'kashiwazaki-seo-canonical' ); ?></th>
                        <th scope="col" class="column-actions"><?php esc_html_e( '操作', 'kashiwazaki-seo-canonical' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( empty( $posts ) ) : ?>
                        <tr>
                            <td colspan="5"><?php esc_html_e( '該当するページがありません。', 'kashiwazaki-seo-canonical' ); ?></td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ( $posts as $post ) : ?>
                            <?php
                            $custom_canonical = Kashiwazaki_SEO_Canonical_Meta_Box::get_canonical_url( $post->ID );
                            $display_canonical = ! empty( $custom_canonical ) ? $custom_canonical : get_permalink( $post->ID );
                            $is_custom = ! empty( $custom_canonical );
                            $post_type_obj = get_post_type_object( $post->post_type );
                            ?>
                            <tr>
                                <td class="column-title">
                                    <strong>
                                        <a href="<?php echo esc_url( get_edit_post_link( $post->ID ) ); ?>">
                                            <?php echo esc_html( $post->post_title ); ?>
                                        </a>
                                    </strong>
                                    <div class="row-actions">
                                        <span class="view">
                                            <a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>" target="_blank">
                                                <?php esc_html_e( '表示', 'kashiwazaki-seo-canonical' ); ?>
                                            </a>
                                        </span>
                                    </div>
                                </td>
                                <td class="column-post_type">
                                    <?php echo esc_html( $post_type_obj ? $post_type_obj->labels->singular_name : $post->post_type ); ?>
                                </td>
                                <td class="column-canonical_url canonical-url-column">
                                    <code><?php echo esc_html( $display_canonical ); ?></code>
                                </td>
                                <td class="column-canonical_type">
                                    <?php if ( $is_custom ) : ?>
                                        <span class="canonical-type-custom"><?php esc_html_e( 'カスタム', 'kashiwazaki-seo-canonical' ); ?></span>
                                    <?php else : ?>
                                        <span class="canonical-type-auto"><?php esc_html_e( '自動', 'kashiwazaki-seo-canonical' ); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="column-actions">
                                    <a href="<?php echo esc_url( get_edit_post_link( $post->ID ) ); ?>" class="button button-small">
                                        <?php esc_html_e( '編集', 'kashiwazaki-seo-canonical' ); ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th scope="col" class="column-title"><?php esc_html_e( 'タイトル', 'kashiwazaki-seo-canonical' ); ?></th>
                        <th scope="col" class="column-post_type"><?php esc_html_e( '投稿タイプ', 'kashiwazaki-seo-canonical' ); ?></th>
                        <th scope="col" class="column-canonical_url"><?php esc_html_e( 'Canonical URL', 'kashiwazaki-seo-canonical' ); ?></th>
                        <th scope="col" class="column-canonical_type"><?php esc_html_e( '設定タイプ', 'kashiwazaki-seo-canonical' ); ?></th>
                        <th scope="col" class="column-actions"><?php esc_html_e( '操作', 'kashiwazaki-seo-canonical' ); ?></th>
                    </tr>
                </tfoot>
            </table>

            <?php if ( $total_pages > 1 ) : ?>
                <div class="tablenav bottom">
                    <div class="tablenav-pages">
                        <?php echo $this->render_pagination( $current_page, $total_pages, $post_type_filter, $canonical_filter, $search_query ); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * Get posts with canonical
     *
     * @param string $post_type_filter Post type filter.
     * @param string $canonical_filter Canonical filter.
     * @param string $search_query     Search query.
     * @param int    $page             Current page.
     * @param int    $per_page         Posts per page.
     * @return array
     */
    private function get_posts_with_canonical( $post_type_filter, $canonical_filter, $search_query, $page, $per_page ) {
        $args = array(
            'post_type'      => ! empty( $post_type_filter ) ? $post_type_filter : array_keys( $this->get_public_post_types() ),
            'post_status'    => 'publish',
            'posts_per_page' => $per_page,
            'paged'          => $page,
            'orderby'        => 'modified',
            'order'          => 'DESC',
        );

        // Search filter
        if ( ! empty( $search_query ) ) {
            $args['s'] = $search_query;
        }

        // Canonical filter
        if ( 'custom' === $canonical_filter ) {
            $args['meta_query'] = array(
                array(
                    'key'     => Kashiwazaki_SEO_Canonical_Meta_Box::META_KEY,
                    'value'   => '',
                    'compare' => '!=',
                ),
            );
        } elseif ( 'auto' === $canonical_filter ) {
            $args['meta_query'] = array(
                'relation' => 'OR',
                array(
                    'key'     => Kashiwazaki_SEO_Canonical_Meta_Box::META_KEY,
                    'compare' => 'NOT EXISTS',
                ),
                array(
                    'key'     => Kashiwazaki_SEO_Canonical_Meta_Box::META_KEY,
                    'value'   => '',
                    'compare' => '=',
                ),
            );
        }

        $query = new WP_Query( $args );

        return array(
            'posts' => $query->posts,
            'total' => $query->found_posts,
        );
    }

    /**
     * Get public post types
     *
     * @return array
     */
    private function get_public_post_types() {
        $post_types = get_post_types( array( 'public' => true ), 'objects' );
        $result = array();

        foreach ( $post_types as $post_type ) {
            if ( 'attachment' === $post_type->name ) {
                continue;
            }
            $result[ $post_type->name ] = $post_type->labels->singular_name;
        }

        return $result;
    }

    /**
     * Render pagination
     *
     * @param int    $current_page     Current page.
     * @param int    $total_pages      Total pages.
     * @param string $post_type_filter Post type filter.
     * @param string $canonical_filter Canonical filter.
     * @param string $search_query     Search query.
     * @return string
     */
    private function render_pagination( $current_page, $total_pages, $post_type_filter, $canonical_filter, $search_query ) {
        $base_url = admin_url( 'admin.php?page=kashiwazaki-seo-canonical-list' );

        if ( ! empty( $post_type_filter ) ) {
            $base_url = add_query_arg( 'post_type_filter', $post_type_filter, $base_url );
        }
        if ( ! empty( $canonical_filter ) ) {
            $base_url = add_query_arg( 'canonical_filter', $canonical_filter, $base_url );
        }
        if ( ! empty( $search_query ) ) {
            $base_url = add_query_arg( 's', $search_query, $base_url );
        }

        $output = '<span class="pagination-links">';

        // First page
        if ( $current_page > 1 ) {
            $output .= '<a class="first-page button" href="' . esc_url( add_query_arg( 'paged', 1, $base_url ) ) . '">«</a> ';
            $output .= '<a class="prev-page button" href="' . esc_url( add_query_arg( 'paged', $current_page - 1, $base_url ) ) . '">‹</a> ';
        } else {
            $output .= '<span class="tablenav-pages-navspan button disabled">«</span> ';
            $output .= '<span class="tablenav-pages-navspan button disabled">‹</span> ';
        }

        $output .= '<span class="paging-input">';
        $output .= '<span class="tablenav-paging-text">' . $current_page . ' / ' . $total_pages . '</span>';
        $output .= '</span>';

        // Last page
        if ( $current_page < $total_pages ) {
            $output .= ' <a class="next-page button" href="' . esc_url( add_query_arg( 'paged', $current_page + 1, $base_url ) ) . '">›</a>';
            $output .= ' <a class="last-page button" href="' . esc_url( add_query_arg( 'paged', $total_pages, $base_url ) ) . '">»</a>';
        } else {
            $output .= ' <span class="tablenav-pages-navspan button disabled">›</span>';
            $output .= ' <span class="tablenav-pages-navspan button disabled">»</span>';
        }

        $output .= '</span>';

        return $output;
    }
}
