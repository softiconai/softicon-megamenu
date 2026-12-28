<?php
namespace ALMM_Mega_Menu;
if ( !defined('ABSPATH') ) { exit;}

class block {

    // template parts being rendered right now, so a panel that holds its own menu item can't loop
    private static $rendering = array();

    public function __construct()
    {
        add_action('init', array( $this, 'register' ));
        add_filter('default_wp_template_part_areas', array( $this, 'area' ));
        add_filter('rest_post_dispatch', array( $this, 'preview_styles' ), 10, 3);
    }

    // the editor's panel preview gets only HTML from the block renderer; layout, gap, grid and link styles go to the
    // page's <style> instead, so they are added to the preview's HTML here
    public function preview_styles( $response, $server, $request ) {
        if ( '/wp/v2/block-renderer/core/template-part' !== $request->get_route() || ! $request->get_param( 'almm_preview' ) || ! $response instanceof \WP_REST_Response || $response->is_error() ) {
            return $response;
        }
        $data = $response->get_data();
        $css  = wp_style_engine_get_stylesheet_from_context( 'block-supports', array( 'prettify' => false ) );
        if ( isset( $data['rendered'] ) && $css ) {
            $data['rendered'] .= '<style>' . wp_strip_all_tags( $css ) . '</style>';
            $response->set_data( $data );
        }
        return $response;
    }

    public function register() {
        register_block_type( ALMM_PLUGIN_PATH . 'build' );
    }

    // a "Mega Menu" area in the Site Editor for the panels; the same "menu" area other mega menu plugins use is kept, not added twice
    public function area( $areas ) {
        foreach ( (array) $areas as $area ) {
            if ( isset( $area['area'] ) && 'menu' === $area['area'] ) {
                return $areas;
            }
        }

        $areas[] = array(
            'area'        => 'menu',
            'area_tag'    => 'div',
            'label'       => __( 'Mega Menu', 'softicon-mega-menu' ),
            'description' => __( 'Panels that open from a Mega Menu item in the Navigation block.', 'softicon-mega-menu' ),
            'icon'        => 'layout',
        );
        return $areas;
    }

    // the template part's blocks, or '' when it is missing or already being rendered
    public static function panel( $slug ) {
        $slug = sanitize_title( $slug );
        if ( ! $slug || isset( self::$rendering[ $slug ] ) ) {
            return '';
        }

        self::$rendering[ $slug ] = true;
        ob_start();
        block_template_part( $slug );
        $html = ob_get_clean();
        unset( self::$rendering[ $slug ] );

        return trim( $html );
    }

    // hex, rgb(a), hsl(a) or a preset var(), anything else is dropped
    public static function color( $value ) {
        $value = is_string( $value ) ? trim( $value ) : '';
        if ( preg_match( '/^(#[0-9a-f]{3,8}|(rgb|hsl)a?\([0-9.,%\s\/]+\)|var\(--[a-z0-9-]+\))$/i', $value ) ) {
            return $value;
        }
        return '';
    }

    private static function choice( $attributes, $key, $choices ) {
        return isset( $attributes[ $key ] ) && in_array( $attributes[ $key ], $choices, true ) ? $attributes[ $key ] : $choices[0];
    }

    // settings read by view.js
    public static function config( $attributes ) {
        $url = ! empty( $attributes['url'] );

        $config = array(
            'openOn' => self::choice( $attributes, 'openOn', array( 'hover', 'click' ) ),
            'width'  => self::choice( $attributes, 'width', array( 'wide', 'content', 'full', 'custom' ) ),
            'align'  => self::choice( $attributes, 'panelAlign', array( 'center', 'left', 'right' ) ),
            // "go to the link" on phones needs a link
            'mobile' => $url ? self::choice( $attributes, 'mobile', array( 'accordion', 'link' ) ) : 'accordion',
        );

        // wait before a hover opens the panel, so a passing mouse does not; 0 (opens at once) is left out
        $delay = min( 500, absint( $attributes['openDelay'] ?? 0 ) );
        if ( $delay && 'hover' === $config['openOn'] ) {
            $config['delay'] = $delay;
        }

        return apply_filters( 'almm_config', $config, $attributes );
    }

    // how the panel opens; "fade-up" was the only one before 1.4.0 and needs no class
    public static function animation( $attributes ) {
        return self::choice( $attributes, 'animation', array( 'fade-up', 'none', 'fade', 'slide-down' ) );
    }

    // the icons a menu item can show, key => path of a 24×24 line drawing; the editor builds the same file in (utils/icons.js)
    public static function icons() {
        static $icons = null;
        if ( null === $icons ) {
            $icons = wp_json_file_decode( ALMM_PLUGIN_PATH . 'includes/icons.json', array( 'associative' => true ) );
            $icons = is_array( $icons ) ? $icons : array();
        }
        return $icons;
    }

    // the label with the item's icon and badge; without them it is only the label, as before 1.4.0.
    // The icon is looked up by its key, markup from the block is never printed.
    public static function label( $attributes, $label ) {
        $html  = '<span class="wp-block-navigation-item__label">' . $label . '</span>';
        $icons = self::icons();
        $key   = $attributes['icon'] ?? '';

        if ( is_string( $key ) && isset( $icons[ $key ] ) ) {
            $icon = '<span class="almm_icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="' . esc_attr( $icons[ $key ] ) . '"></path></svg></span>';
            $html = 'after' === ( $attributes['iconPosition'] ?? 'before' ) ? $html . $icon : $icon . $html;
        }

        // a short tag like "New", plain text only
        $badge = is_string( $attributes['badge'] ?? null ) ? trim( wp_strip_all_tags( $attributes['badge'] ) ) : '';
        if ( '' !== $badge ) {
            $style = '';
            foreach ( array( '--almm-badge-color' => 'badgeColor', '--almm-badge-bg' => 'badgeBg' ) as $name => $attr ) {
                $value = self::color( $attributes[ $attr ] ?? '' );
                if ( '' !== $value ) {
                    $style .= $name . ':' . $value . ';';
                }
            }
            $html .= '<span class="almm_badge"' . ( $style ? ' style="' . esc_attr( $style ) . '"' : '' ) . '>' . esc_html( mb_substr( $badge, 0, 12 ) ) . '</span>';
        }

        return $html;
    }

    // host, path and query of a link, or null when it is not a page of this site (#top, mailto:, another site)
    private static function url_parts( $url ) {
        $url = is_string( $url ) ? trim( $url ) : '';
        if ( '' === $url || '#' === $url[0] ) {
            return null;
        }

        $home  = wp_parse_url( home_url() );
        $parts = wp_parse_url( $url );
        // only full, protocol-relative and root-relative links (/shop/) can be compared
        if ( ! $parts || ! isset( $home['host'] ) || ( ! isset( $parts['host'] ) && 0 !== strpos( $url, '/' ) ) ) {
            return null;
        }
        if ( isset( $parts['scheme'] ) && ! in_array( strtolower( $parts['scheme'] ), array( 'http', 'https' ), true ) ) {
            return null;
        }
        if ( strtolower( $parts['host'] ?? $home['host'] ) !== strtolower( $home['host'] ) ) {
            return null;
        }

        $query = array();
        wp_parse_str( $parts['query'] ?? '', $query );

        return array(
            'path'  => untrailingslashit( rawurldecode( $parts['path'] ?? '' ) ),
            'query' => $query,
        );
    }

    // true when the link opens the page being viewed; the link's own query (?page_id=2) has to match too.
    // Only the URL of the request is used, so a cached page always shows the right item.
    public static function is_current( $url ) {
        static $here = false;
        if ( false === $here ) {
            $uri  = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
            $here = self::url_parts( '/' . ltrim( $uri, '/' ) );
        }

        $link = self::url_parts( $url );
        if ( ! $here || ! $link || $link['path'] !== $here['path'] ) {
            return false;
        }
        foreach ( $link['query'] as $key => $value ) {
            if ( ! isset( $here['query'][ $key ] ) || $here['query'][ $key ] !== $value ) {
                return false;
            }
        }
        return true;
    }

    // marks the panel's links to the page being viewed with aria-current; true when the panel has one,
    // or a core menu link in it is already the current item
    public static function mark_current( &$html ) {
        $found     = false !== strpos( $html, 'current-menu-item' );
        $processor = new \WP_HTML_Tag_Processor( $html );
        $changed   = false;

        while ( $processor->next_tag( 'a' ) ) {
            $href = $processor->get_attribute( 'href' );
            if ( is_string( $href ) && self::is_current( $href ) ) {
                $found = true;
                if ( null === $processor->get_attribute( 'aria-current' ) ) {
                    $processor->set_attribute( 'aria-current', 'page' );
                    $changed = true;
                }
            }
        }

        if ( $changed ) {
            $html = $processor->get_updated_html();
        }
        return $found;
    }

    // the panel's size and colors as css variables on the menu item
    public static function style( $attributes, $config ) {
        $widths = array(
            'content' => 'var(--wp--style--global--content-size, 800px)',
            'wide'    => 'var(--wp--style--global--wide-size, 1200px)',
            'full'    => '100vw',
            'custom'  => min( 2400, max( 200, absint( $attributes['customWidth'] ?? 800 ) ) ) . 'px',
        );

        $vars = array(
            '--almm-width'  => $widths[ $config['width'] ],
            '--almm-gap'    => min( 100, absint( $attributes['gap'] ?? 0 ) ) . 'px',
            '--almm-pad'    => min( 100, absint( $attributes['padding'] ?? 24 ) ) . 'px',
            '--almm-radius' => 'full' === $config['width'] ? '0px' : min( 60, absint( $attributes['radius'] ?? 8 ) ) . 'px',
            '--almm-bg'     => self::color( $attributes['panelBg'] ?? '' ),
            '--almm-color'  => self::color( $attributes['panelColor'] ?? '' ),
        );

        $style = '';
        foreach ( $vars as $name => $value ) {
            if ( '' !== $value ) {
                $style .= $name . ':' . $value . ';';
            }
        }
        return $style;
    }
}
