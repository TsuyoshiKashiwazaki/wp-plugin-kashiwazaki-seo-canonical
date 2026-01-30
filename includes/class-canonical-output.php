<?php
/**
 * Canonical Output Class
 *
 * @package Kashiwazaki_SEO_Canonical
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Canonical Output Class
 */
class Kashiwazaki_SEO_Canonical_Output {

    /**
     * Constructor
     */
    public function __construct() {
        // Remove WordPress default canonical at template_redirect (runs before wp_head)
        add_action( 'template_redirect', array( $this, 'remove_default_canonical' ) );

        // Add custom canonical at priority 1
        add_action( 'wp_head', array( $this, 'output_canonical' ), 1 );
    }

    /**
     * Remove WordPress default canonical and other plugins' canonical output
     */
    public function remove_default_canonical() {
        // Remove WordPress default canonical
        remove_action( 'wp_head', 'rel_canonical' );

        // Remove canonical output from other plugins (if enabled)
        $options = Kashiwazaki_SEO_Canonical::get_options();
        if ( ! $options['remove_other_canonicals'] ) {
            return;
        }

        global $wp_filter;
        if ( isset( $wp_filter['wp_head'] ) ) {
            foreach ( $wp_filter['wp_head']->callbacks as $priority => $callbacks ) {
                foreach ( $callbacks as $key => $callback ) {
                    // Skip our own callback
                    if ( is_array( $callback['function'] ) &&
                         is_object( $callback['function'][0] ) &&
                         $callback['function'][0] instanceof self ) {
                        continue;
                    }

                    $method_name = '';

                    // Get method name from array callback [object, 'method'] or [class, 'method']
                    if ( is_array( $callback['function'] ) && isset( $callback['function'][1] ) ) {
                        $method_name = $callback['function'][1];
                    }
                    // Get function name from string callback
                    elseif ( is_string( $callback['function'] ) ) {
                        $method_name = $callback['function'];
                    }

                    // Remove any callback with 'canonical' in the name
                    if ( ! empty( $method_name ) && stripos( $method_name, 'canonical' ) !== false ) {
                        remove_action( 'wp_head', $callback['function'], $priority );
                    }
                }
            }
        }
    }

    /**
     * Output canonical URL
     */
    public function output_canonical() {
        $canonical_url = $this->get_canonical_url();

        if ( empty( $canonical_url ) ) {
            return;
        }

        // Apply normalizations
        $canonical_url = $this->normalize_url( $canonical_url );

        echo '<!-- Kashiwazaki SEO Canonical -->' . "\n";
        echo '<link rel="canonical" href="' . esc_url( $canonical_url ) . '" />' . "\n";
        echo '<!-- /Kashiwazaki SEO Canonical -->' . "\n";
    }

    /**
     * Get canonical URL based on current context
     *
     * @return string
     */
    private function get_canonical_url() {
        $options = Kashiwazaki_SEO_Canonical::get_options();

        // Single post/page/custom post type
        if ( is_singular() ) {
            return $this->get_singular_canonical();
        }

        // Archive pages with pagination
        if ( is_archive() || is_home() || is_search() ) {
            return $this->get_archive_canonical();
        }

        // Front page
        if ( is_front_page() ) {
            return $this->get_front_page_canonical();
        }

        // Default: return empty if auto canonical is disabled
        if ( ! $options['auto_canonical_enabled'] ) {
            return '';
        }

        return $this->get_current_url();
    }

    /**
     * Get canonical URL for singular posts
     *
     * @return string
     */
    private function get_singular_canonical() {
        $options = Kashiwazaki_SEO_Canonical::get_options();
        $post_id = get_queried_object_id();

        // Check for custom canonical URL
        $custom_canonical = Kashiwazaki_SEO_Canonical_Meta_Box::get_canonical_url( $post_id );

        if ( ! empty( $custom_canonical ) ) {
            return $custom_canonical;
        }

        // Return empty if auto canonical is disabled
        if ( ! $options['auto_canonical_enabled'] ) {
            return '';
        }

        // Handle paginated posts
        $page = get_query_var( 'page', 0 );
        if ( $page > 1 && $options['pagination_canonical_enabled'] ) {
            return get_permalink( $post_id );
        }

        return get_permalink( $post_id );
    }

    /**
     * Get canonical URL for archive pages
     *
     * @return string
     */
    private function get_archive_canonical() {
        $options = Kashiwazaki_SEO_Canonical::get_options();

        // Return empty if auto canonical is disabled
        if ( ! $options['auto_canonical_enabled'] ) {
            return '';
        }

        $paged = get_query_var( 'paged', 0 );

        // Handle pagination
        if ( $paged > 1 && $options['pagination_canonical_enabled'] ) {
            return $this->get_first_page_url();
        }

        return $this->get_current_archive_url();
    }

    /**
     * Get canonical URL for front page
     *
     * @return string
     */
    private function get_front_page_canonical() {
        $options = Kashiwazaki_SEO_Canonical::get_options();

        // If front page is a static page, check for custom canonical
        if ( 'page' === get_option( 'show_on_front' ) ) {
            $page_id = get_option( 'page_on_front' );
            $custom_canonical = Kashiwazaki_SEO_Canonical_Meta_Box::get_canonical_url( $page_id );

            if ( ! empty( $custom_canonical ) ) {
                return $custom_canonical;
            }
        }

        // Return empty if auto canonical is disabled
        if ( ! $options['auto_canonical_enabled'] ) {
            return '';
        }

        // Handle pagination on front page
        $paged = get_query_var( 'paged', 0 );
        if ( $paged > 1 && $options['pagination_canonical_enabled'] ) {
            return home_url( '/' );
        }

        return home_url( '/' );
    }

    /**
     * Get first page URL (remove pagination)
     *
     * @return string
     */
    private function get_first_page_url() {
        if ( is_home() ) {
            if ( 'page' === get_option( 'show_on_front' ) ) {
                $posts_page_id = get_option( 'page_for_posts' );
                if ( $posts_page_id ) {
                    return get_permalink( $posts_page_id );
                }
            }
            return home_url( '/' );
        }

        if ( is_category() ) {
            return get_category_link( get_queried_object_id() );
        }

        if ( is_tag() ) {
            return get_tag_link( get_queried_object_id() );
        }

        if ( is_tax() ) {
            $term = get_queried_object();
            return get_term_link( $term );
        }

        if ( is_author() ) {
            return get_author_posts_url( get_queried_object_id() );
        }

        if ( is_year() ) {
            return get_year_link( get_query_var( 'year' ) );
        }

        if ( is_month() ) {
            return get_month_link( get_query_var( 'year' ), get_query_var( 'monthnum' ) );
        }

        if ( is_day() ) {
            return get_day_link( get_query_var( 'year' ), get_query_var( 'monthnum' ), get_query_var( 'day' ) );
        }

        if ( is_post_type_archive() ) {
            return get_post_type_archive_link( get_queried_object()->name );
        }

        if ( is_search() ) {
            return get_search_link( get_search_query( false ) );
        }

        return home_url( '/' );
    }

    /**
     * Get current archive URL
     *
     * @return string
     */
    private function get_current_archive_url() {
        global $wp;
        return home_url( $wp->request );
    }

    /**
     * Get current URL
     *
     * @return string
     */
    private function get_current_url() {
        global $wp;
        return home_url( add_query_arg( array(), $wp->request ) );
    }

    /**
     * Normalize URL based on settings
     *
     * @param string $url URL to normalize.
     * @return string
     */
    private function normalize_url( $url ) {
        $options = Kashiwazaki_SEO_Canonical::get_options();

        // HTTPS normalization
        if ( $options['https_normalize_enabled'] ) {
            $url = preg_replace( '/^http:\/\//i', 'https://', $url );
        }

        // WWW normalization
        if ( 'with_www' === $options['www_option'] ) {
            $url = $this->add_www( $url );
        } elseif ( 'without_www' === $options['www_option'] ) {
            $url = $this->remove_www( $url );
        }

        // Ensure trailing slash consistency (match WordPress settings)
        $url = $this->normalize_trailing_slash( $url );

        return $url;
    }

    /**
     * Add www to URL
     *
     * @param string $url URL.
     * @return string
     */
    private function add_www( $url ) {
        $parsed = wp_parse_url( $url );

        if ( empty( $parsed['host'] ) ) {
            return $url;
        }

        // Skip if already has www or is localhost/IP
        if ( strpos( $parsed['host'], 'www.' ) === 0 ||
             $parsed['host'] === 'localhost' ||
             filter_var( $parsed['host'], FILTER_VALIDATE_IP ) ) {
            return $url;
        }

        $new_host = 'www.' . $parsed['host'];
        return str_replace( $parsed['host'], $new_host, $url );
    }

    /**
     * Remove www from URL
     *
     * @param string $url URL.
     * @return string
     */
    private function remove_www( $url ) {
        $parsed = wp_parse_url( $url );

        if ( empty( $parsed['host'] ) ) {
            return $url;
        }

        if ( strpos( $parsed['host'], 'www.' ) === 0 ) {
            $new_host = substr( $parsed['host'], 4 );
            return str_replace( $parsed['host'], $new_host, $url );
        }

        return $url;
    }

    /**
     * Normalize trailing slash
     *
     * @param string $url URL.
     * @return string
     */
    private function normalize_trailing_slash( $url ) {
        // Get WordPress permalink structure
        $permalink_structure = get_option( 'permalink_structure' );

        // If permalink structure ends with /, add trailing slash
        if ( ! empty( $permalink_structure ) && substr( $permalink_structure, -1 ) === '/' ) {
            $parsed = wp_parse_url( $url );

            // Don't add trailing slash to URLs with file extensions
            if ( ! empty( $parsed['path'] ) && ! preg_match( '/\.[a-zA-Z0-9]+$/', $parsed['path'] ) ) {
                $url = trailingslashit( $url );
            }
        }

        return $url;
    }
}
