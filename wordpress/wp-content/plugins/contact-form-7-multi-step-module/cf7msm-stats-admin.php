<?php
/**
 * Multi-Step Stats: report page (Contact › Multi-Step Stats), the Multi-Step
 * Forms widget on the CF7 dashboard, Health checks and the flow configuration
 * graph they share. Loaded in every build.
 *
 * Plan: plans/flow-stats/README.md (phase 1: counts and Health).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* ------------------------------------------------------------------------
 * Helpers
 * --------------------------------------------------------------------- */

/**
 * Report page URL.
 *
 * @param array  $args     Extra query args.
 * @param string $fragment Section id, without "#".
 */
function cf7msm_stats_url( $args = array(), $fragment = '' ) {
    $url = add_query_arg( array_merge( array( 'page' => 'cf7msm-stats' ), $args ), admin_url( 'admin.php' ) );
    return $url . ( '' !== $fragment ? '#' . $fragment : '' );
}

/**
 * Whether this is the Pro build (sessionStorage, no cookie limit).
 */
function cf7msm_stats_is_pro() {
    return (bool) cf7msm_fs()->is__premium_only();
}

/**
 * Report ranges in days. Pro offers longer views of the recorded history.
 */
function cf7msm_stats_ranges() {
    return cf7msm_stats_is_pro() ? array( 30, 60, 90, 180 ) : array( 30 );
}

/**
 * The selected range: the `range` query arg when offered, otherwise 30 days.
 */
function cf7msm_stats_current_range() {
    $ranges = cf7msm_stats_ranges();
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only view option.
    $requested = isset( $_GET['range'] ) ? absint( $_GET['range'] ) : 30;
    if ( in_array( $requested, $ranges, true ) ) {
        return $requested;
    }
    return in_array( 30, $ranges, true ) ? 30 : $ranges[0];
}

/**
 * Contact form editor URL.
 */
function cf7msm_stats_edit_url( $form_id ) {
    return admin_url( 'admin.php?page=wpcf7&post=' . absint( $form_id ) . '&action=edit' );
}

/**
 * A form's title, read without changing CF7's current form.
 */
function cf7msm_stats_form_title( $form_id ) {
    $post = get_post( $form_id );
    if ( $post && 'wpcf7_contact_form' === $post->post_type ) {
        return '' !== $post->post_title ? $post->post_title : sprintf(
            /* translators: %d: contact form id. */
            __( 'Form #%d', 'contact-form-7-multi-step-module' ),
            $form_id
        );
    }
    /* translators: %d: contact form id. */
    return sprintf( __( '(deleted form #%d)', 'contact-form-7-multi-step-module' ), $form_id );
}

/**
 * A link to a form's editor, or its plain title when it was deleted.
 */
function cf7msm_stats_form_link( $form_id ) {
    $post = get_post( $form_id );
    if ( !$post || 'wpcf7_contact_form' !== $post->post_type ) {
        return esc_html( cf7msm_stats_form_title( $form_id ) );
    }
    return '<a href="' . esc_url( cf7msm_stats_edit_url( $form_id ) ) . '">' . esc_html( cf7msm_stats_form_title( $form_id ) ) . '</a>';
}

/**
 * Timestamp at noon of a Y-m-d day in the site timezone, for wp_date().
 */
function cf7msm_stats_day_timestamp( $day ) {
    try {
        $date = new DateTimeImmutable( $day . ' 12:00:00', wp_timezone() );
        return $date->getTimestamp();
    } catch ( \Exception $error ) {
        return time();
    }
}

/**
 * Short date label ("Nov 17").
 */
function cf7msm_stats_short_date( $day ) {
    return wp_date( _x( 'M j', 'short date in stats charts', 'contact-form-7-multi-step-module' ), cf7msm_stats_day_timestamp( $day ) );
}

/* ------------------------------------------------------------------------
 * Flow configuration
 * --------------------------------------------------------------------- */

/**
 * Multi-step settings saved on a form, or null when it is not a step form.
 *
 * @return array|null {
 *     id, title, first, last, mail (sends email), next (next URLs of non-last
 *     configurations), unverified_next (a non-last configuration has no
 *     saved next URL), format (new, legacy or mixed).
 * }
 */
function cf7msm_stats_form_config( $contact_form ) {
    $tags = $contact_form->scan_form_tags( array( 'type' => array( 'multistep' ) ) );
    $config = array(
        'id'              => (int) $contact_form->id(),
        'title'           => (string) $contact_form->title(),
        'first'           => false,
        'last'            => false,
        'mail'            => false,
        'next'            => array(),
        'unverified_next' => false,
        'format'          => '',
    );
    $has_new = false;
    foreach ( (array) $tags as $tag ) {
        if ( empty( $tag->name ) ) {
            continue;
        }
        $has_new = true;
        $options = cf7msm_get_multistep_tag_options( $tag );
        $config['first'] = $config['first'] || !empty( $options['first_step'] );
        $config['last'] = $config['last'] || !empty( $options['last_step'] );
        $config['mail'] = $config['mail'] || !empty( $options['send_email'] ) || !empty( $options['last_step'] );
        // A last step's URL is a thank-you page, not another step.
        if ( empty( $options['last_step'] ) ) {
            if ( empty( $options['next_url'] ) ) {
                $config['unverified_next'] = true;
            }
            else {
                $config['next'][] = $options['next_url'];
            }
        }
    }

    $legacy = cf7msm_get_saved_legacy_step( $contact_form );
    if ( !$has_new && '' === $legacy ) {
        return null;
    }
    if ( $has_new ) {
        $config['format'] = '' !== $legacy ? 'mixed' : 'new';
    }
    else {
        $config['format'] = 'legacy';
        list( $current, $total ) = array_map( 'intval', explode( '-', $legacy ) );
        $config['first'] = 1 === $current;
        $config['last'] = $current > 0 && $current === $total;
        $config['mail'] = $config['last'];
        if ( !$config['last'] && preg_match( '/\[multistep\s+"\d+-\d+-([^"]+)"/', $contact_form->prop( 'form' ), $matches ) ) {
            $config['next'][] = $matches[1];
        }
        $config['unverified_next'] = !$config['last'] && !$config['next'];
    }
    $config['next'] = array_values( array_unique( $config['next'] ) );
    return $config;
}

/**
 * Find a contact form by shortcode id (a CF7 hash or a post id) or title,
 * without loading it as CF7's current form.
 *
 * @return int Form id, or 0.
 */
function cf7msm_stats_lookup_form( $id, $title = '' ) {
    $id = trim( (string) $id );
    if ( preg_match( '/^[0-9a-f]{7,}$/', $id ) ) {
        $found = get_posts( array(
            'post_type'        => 'wpcf7_contact_form',
            'post_status'      => 'any',
            'numberposts'      => 1,
            'fields'           => 'ids',
            'suppress_filters' => true,
            // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Same lookup as wpcf7_get_contact_form_by_hash(); cached for 12 hours.
            'meta_query'       => array( array(
                'key'     => '_hash',
                'compare' => 'REGEXP',
                'value'   => '^' . $id,
            ) ),
        ) );
        if ( $found ) {
            return (int) $found[0];
        }
    }
    if ( ctype_digit( $id ) && 'wpcf7_contact_form' === get_post_type( (int) $id ) ) {
        return (int) $id;
    }
    $title = trim( (string) $title );
    if ( '' !== $title ) {
        $found = get_posts( array(
            'post_type'        => 'wpcf7_contact_form',
            'post_status'      => 'any',
            'title'            => $title,
            'numberposts'      => 1,
            'fields'           => 'ids',
            'suppress_filters' => true,
        ) );
        if ( $found ) {
            return (int) $found[0];
        }
    }
    return 0;
}

/**
 * Contact form ids placed in post content by shortcode or block, including
 * synced patterns (reusable blocks) one level deep.
 *
 * @return int[]
 */
function cf7msm_stats_forms_in_content( $content, $depth = 0 ) {
    $content = (string) $content;
    $ids = array();
    if ( false !== strpos( $content, '[contact-form-7' ) ) {
        preg_match_all( '/' . get_shortcode_regex( array( 'contact-form-7' ) ) . '/', $content, $matches, PREG_SET_ORDER );
        foreach ( $matches as $match ) {
            $atts = shortcode_parse_atts( $match[3] );
            $atts = is_array( $atts ) ? $atts : array();
            $ids[] = cf7msm_stats_lookup_form( isset( $atts['id'] ) ? $atts['id'] : '', isset( $atts['title'] ) ? $atts['title'] : '' );
        }
    }
    if ( false !== strpos( $content, '<!-- wp:' ) && function_exists( 'parse_blocks' ) ) {
        $walk = function( $blocks ) use ( &$walk, &$ids, $depth ) {
            foreach ( $blocks as $block ) {
                $name = isset( $block['blockName'] ) ? $block['blockName'] : '';
                $attrs = isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array();
                if ( 'contact-form-7/contact-form-selector' === $name ) {
                    $form = 0;
                    if ( !empty( $attrs['hash'] ) ) {
                        $form = cf7msm_stats_lookup_form( $attrs['hash'] );
                    }
                    if ( !$form && !empty( $attrs['id'] ) ) {
                        $form = cf7msm_stats_lookup_form( $attrs['id'] );
                    }
                    $ids[] = $form;
                }
                else if ( 'core/block' === $name && !empty( $attrs['ref'] ) && $depth < 1 ) {
                    $ref = get_post( absint( $attrs['ref'] ) );
                    if ( $ref ) {
                        $ids = array_merge( $ids, cf7msm_stats_forms_in_content( $ref->post_content, $depth + 1 ) );
                    }
                }
                if ( !empty( $block['innerBlocks'] ) ) {
                    $walk( $block['innerBlocks'] );
                }
            }
        };
        $walk( parse_blocks( $content ) );
    }
    return array_values( array_unique( array_filter( array_map( 'intval', $ids ) ) ) );
}

/**
 * Whether a page without a CF7 shortcode or block could still show a form
 * this check cannot see: a page builder, another plugin's block or
 * shortcode, a pattern, or no content at all (the form is in the template).
 */
function cf7msm_stats_content_unverifiable( $post ) {
    $content = (string) $post->post_content;
    if ( '' === trim( $content ) ) {
        return true;
    }
    $meta_keys = apply_filters( 'cf7msm_stats_page_builder_meta_keys', array(
        '_elementor_edit_mode',
        '_et_pb_use_builder',
        '_fl_builder_enabled',
        '_wpb_vc_js_status',
        'tcb_editor_enabled',
        '_bricks_page_content_2',
        'ct_builder_shortcodes',
        '_cornerstone_data',
        'brizy',
    ) );
    foreach ( (array) $meta_keys as $meta_key ) {
        if ( get_post_meta( $post->ID, $meta_key, true ) ) {
            return true;
        }
    }
    // Another plugin's block, a synced pattern or a template part.
    if ( preg_match( '/<!--\s*wp:(?:block|pattern|template-part|shortcode|[a-z0-9-]+\/[a-z0-9-]+)[\s>\/]/', $content ) ) {
        return true;
    }
    // Any shortcode could print a form.
    return (bool) preg_match( '/\[[A-Za-z][\w-]*[\s\]\/]/', $content );
}

/**
 * Where a step's next URL leads.
 *
 * @return array {
 *     @type string $status ok, external (another host), scheme (http vs
 *                          https), port (different Pro origin), no_form,
 *                          builder or unresolved.
 *     @type int[]  $forms  Forms on the page (ok).
 *     @type int    $post   Resolved post id, when publicly accessible.
 * }
 */
function cf7msm_stats_resolve_next_url( $url ) {
    $url = trim( (string) $url );
    $home = wp_parse_url( home_url( '/' ) );
    $parts = wp_parse_url( $url );
    $result = array( 'status' => 'unresolved', 'forms' => array(), 'post' => 0, 'url' => $url );
    if ( '' === $url || false === $parts || empty( $home['host'] ) ) {
        return $result;
    }
    $home_scheme = isset( $home['scheme'] ) ? strtolower( $home['scheme'] ) : 'http';
    $absolute = '';
    if ( !empty( $parts['host'] ) ) {
        if ( strtolower( $parts['host'] ) !== strtolower( $home['host'] ) ) {
            $result['status'] = 'external';
            return $result;
        }
        $scheme = isset( $parts['scheme'] ) ? strtolower( $parts['scheme'] ) : $home_scheme;
        if ( $scheme !== $home_scheme ) {
            $result['status'] = 'scheme';
            return $result;
        }
        $default_port = 'https' === $home_scheme ? 443 : 80;
        $home_port = isset( $home['port'] ) ? $home['port'] : $default_port;
        $port = isset( $parts['port'] ) ? $parts['port'] : $default_port;
        if ( $port !== $home_port ) {
            if ( cf7msm_stats_is_pro() ) {
                $result['status'] = 'port';
                return $result;
            }
            $absolute = $url;
        }
    }
    else if ( isset( $parts['scheme'] ) ) {
        return $result;
    }

    if ( '' === $absolute ) {
        // Use the site's authority for equivalent origins so url_to_postid()
        // can match permalinks. For relative paths, assume the site root.
        $path = isset( $parts['path'] ) ? $parts['path'] : '';
        $absolute = $home_scheme . '://' . $home['host'] . ( isset( $home['port'] ) ? ':' . $home['port'] : '' ) . '/' . ltrim( $path, '/' );
        if ( isset( $parts['query'] ) ) {
            $absolute .= '?' . $parts['query'];
        }
    }

    $post_id = url_to_postid( $absolute );
    $post = $post_id ? get_post( $post_id ) : null;
    if ( !$post || !is_post_publicly_viewable( $post ) || !empty( $post->post_password ) ) {
        return $result;
    }
    $result['post'] = (int) $post_id;
    $result['forms'] = cf7msm_stats_forms_in_content( $post->post_content );
    if ( $result['forms'] ) {
        $result['status'] = 'ok';
    }
    else {
        $result['status'] = cf7msm_stats_content_unverifiable( $post ) ? 'builder' : 'no_form';
    }
    return $result;
}

/**
 * Build the flows from the saved form configuration: each first_step form,
 * then the forms its next URLs lead to. Positions are the shortest number of
 * steps from the first one.
 *
 * @return array {
 *     time, forms (id => config + links), flows (first id => { id, steps
 *     (form id => position), has_last, unverified, branches, routes (each
 *     ordered list of form ids from the first step to a last step, in the
 *     order the next URLs are listed), signature (see cf7msm_stats_flow_routes()) }),
 *     other (step form ids in no flow), shared (form ids in more than one flow).
 * }
 */
function cf7msm_stats_build_flows() {
    $forms = array();
    if ( class_exists( 'WPCF7_ContactForm' ) ) {
        // Outside wp-admin (WP-CLI, cron), cf7msm_step_2() would replace a
        // later step's form with the "previous page" message.
        $priority = has_action( 'wpcf7_contact_form', 'cf7msm_step_2' );
        if ( false !== $priority ) {
            remove_action( 'wpcf7_contact_form', 'cf7msm_step_2', $priority );
        }
        try {
            // find() builds instances without changing CF7's current form.
            foreach ( WPCF7_ContactForm::find( array( 'posts_per_page' => -1 ) ) as $contact_form ) {
                $config = cf7msm_stats_form_config( $contact_form );
                if ( $config ) {
                    $forms[$config['id']] = $config;
                }
            }
        } finally {
            if ( false !== $priority ) {
                add_action( 'wpcf7_contact_form', 'cf7msm_step_2', $priority );
            }
        }
    }

    $resolved = array();
    foreach ( $forms as $id => $form ) {
        $forms[$id]['links'] = array();
        foreach ( $form['next'] as $url ) {
            if ( !isset( $resolved[$url] ) ) {
                $resolved[$url] = cf7msm_stats_resolve_next_url( $url );
            }
            $forms[$id]['links'][] = $resolved[$url];
        }
    }

    $flows = array();
    $placed = array();
    foreach ( $forms as $first_id => $first ) {
        if ( !$first['first'] ) {
            continue;
        }
        $steps = array( $first_id => 1 );
        $queue = array( $first_id );
        $has_last = false;
        $unverified = false;
        while ( $queue ) {
            $id = array_shift( $queue );
            $form = $forms[$id];
            if ( $form['last'] ) {
                $has_last = true;
            }
            if ( $form['unverified_next'] ) {
                // A continuation can come from a script or filter.
                $unverified = true;
            }
            foreach ( $form['links'] as $link ) {
                if ( in_array( $link['status'], array( 'unresolved', 'builder' ), true ) ) {
                    $unverified = true;
                }
                foreach ( $link['forms'] as $target ) {
                    if ( isset( $forms[$target] ) && !isset( $steps[$target] ) ) {
                        $steps[$target] = $steps[$id] + 1;
                        $queue[] = $target;
                    }
                }
            }
        }
        $positions = array_count_values( $steps );
        $routes = $has_last && !$unverified ? cf7msm_stats_flow_routes( $forms, $first_id ) : null;
        $flows[$first_id] = array(
            'id'         => $first_id,
            'steps'      => $steps,
            'has_last'   => $has_last,
            'unverified' => $unverified,
            'branches'   => max( $positions ) > 1,
            'routes'     => $routes ? $routes : array(),
            // Starts are tagged with it, so a changed configuration starts new counts.
            'signature'  => $routes ? hash( 'sha256', wp_json_encode( $routes ) ) : '',
        );
        foreach ( array_keys( $steps ) as $step_id ) {
            $placed[$step_id][] = $first_id;
        }
    }

    $other = array_values( array_diff( array_keys( $forms ), array_keys( $placed ) ) );
    $shared = array();
    foreach ( $placed as $id => $flow_ids ) {
        if ( count( $flow_ids ) > 1 ) {
            $shared[] = $id;
        }
    }

    return array(
        'time'   => time(),
        'forms'  => $forms,
        'flows'  => $flows,
        'placed' => $placed,
        'other'  => $other,
        'shared' => $shared,
    );
}

/**
 * Every route through a flow: each ordered list of step forms a visitor can
 * submit from the first step to a last step, following the next URLs in the
 * order they are listed.
 *
 * @return array|null Routes, or null when they cannot be verified: a step
 *     leads back to an earlier step or to another first step, a non-final
 *     step leads nowhere, a last step also leads to another step, or there
 *     are more than CF7MSM_STATS_MAX_ROUTES routes.
 */
function cf7msm_stats_flow_routes( $forms, $first_id ) {
    $routes = array();
    $stack = array( array( $first_id ) );
    while ( $stack ) {
        $route = array_pop( $stack );
        $form = $forms[end( $route )];
        $targets = array();
        foreach ( $form['links'] as $link ) {
            if ( 'ok' !== $link['status'] ) {
                return null;
            }
            foreach ( $link['forms'] as $target ) {
                if ( isset( $forms[$target] ) ) {
                    $targets[] = $target;
                }
            }
        }
        $targets = array_values( array_unique( $targets ) );
        if ( $form['last'] ) {
            if ( $targets ) {
                return null;
            }
            $routes[] = $route;
            if ( count( $routes ) > CF7MSM_STATS_MAX_ROUTES ) {
                return null;
            }
            continue;
        }
        if ( !$targets ) {
            return null;
        }
        // Push in reverse so routes come out in the order the URLs are listed.
        foreach ( array_reverse( $targets ) as $target ) {
            if ( in_array( $target, $route, true ) || $forms[$target]['first'] ) {
                return null;
            }
            $stack[] = array_merge( $route, array( $target ) );
        }
    }
    return $routes;
}

/**
 * The cached flows, or null when they need a rebuild.
 */
function cf7msm_stats_cached_flows() {
    $cached = get_transient( 'cf7msm_stats_flows' );
    if ( is_array( $cached ) && isset( $cached['flows'], $cached['version'], $cached['pro'] )
        && CF7MSM_STATS_FLOWS_VERSION === $cached['version'] && cf7msm_stats_is_pro() === $cached['pro'] ) {
        return $cached;
    }
    return null;
}

/**
 * Rebuild the flows in cron, soon after they are cleared or found missing.
 */
function cf7msm_stats_schedule_flows_rebuild() {
    if ( cf7msm_stats_enabled() && !wp_next_scheduled( 'cf7msm_stats_rebuild_flows' ) ) {
        wp_schedule_single_event( time(), 'cf7msm_stats_rebuild_flows' );
    }
}

/**
 * Cron callback for cf7msm_stats_schedule_flows_rebuild().
 */
function cf7msm_stats_rebuild_flows() {
    cf7msm_stats_flows( false );
}
add_action( 'cf7msm_stats_rebuild_flows', 'cf7msm_stats_rebuild_flows' );

/**
 * Flows and configuration checks, cached for 12 hours and cleared when a
 * form or page is saved, or by Check again. Only admin views build the
 * localized checks.
 */
function cf7msm_stats_flows( $include_checks = true ) {
    $cached = cf7msm_stats_cached_flows();
    if ( $cached ) {
        if ( !$include_checks || isset( $cached['checks'] ) ) {
            return $cached;
        }
        $data = $cached;
    }
    else {
        $data = cf7msm_stats_build_flows();
        $data['version'] = CF7MSM_STATS_FLOWS_VERSION;
        $data['pro'] = cf7msm_stats_is_pro();
    }
    if ( $include_checks ) {
        $data['checks'] = cf7msm_stats_config_checks( $data );
    }
    set_transient( 'cf7msm_stats_flows', $data, 12 * HOUR_IN_SECONDS );
    return $data;
}

/**
 * The signature of a flow's verified routes. An empty value means its routes
 * cannot be established, so its starts get no route counts.
 */
function cf7msm_stats_flow_signature( $flows, $flow_id ) {
    return $flows['flows'][$flow_id]['signature'] ?? '';
}

/**
 * Forget the cached configuration checks.
 */
function cf7msm_stats_clear_config_cache() {
    delete_transient( 'cf7msm_stats_flows' );
    cf7msm_stats_schedule_flows_rebuild();
}
add_action( 'wpcf7_save_contact_form', 'cf7msm_stats_clear_config_cache' );

/**
 * Forget the cached flows when a contact form or a viewable post (a step
 * page) is saved, trashed or deleted. Revisions, autosaves and posts that
 * are not viewable (Flamingo messages, menu items) cannot change a flow, and
 * clearing on them would leave new starts without routes until the rebuild.
 */
function cf7msm_stats_clear_config_cache_for_post( $post_id, $post = null ) {
    $post = $post ? $post : get_post( $post_id );
    if ( !$post || ( 'wpcf7_contact_form' !== $post->post_type && !is_post_type_viewable( $post->post_type ) ) ) {
        return;
    }
    cf7msm_stats_clear_config_cache();
}
add_action( 'save_post', 'cf7msm_stats_clear_config_cache_for_post', 10, 2 );
add_action( 'deleted_post', 'cf7msm_stats_clear_config_cache_for_post', 10, 2 );

/**
 * The flows a step form belongs to, as "Flow" or "step 2 of Flow" text.
 */
function cf7msm_stats_form_context( $flows, $form_id, $with_position = false ) {
    if ( empty( $flows['placed'][$form_id] ) ) {
        return '';
    }
    $first_id = $flows['placed'][$form_id][0];
    $title = cf7msm_stats_form_title( $first_id );
    if ( $with_position && $first_id !== $form_id ) {
        /* translators: 1: step position, 2: flow name. */
        return sprintf( __( 'step %1$d of %2$s', 'contact-form-7-multi-step-module' ), $flows['flows'][$first_id]['steps'][$form_id], $title );
    }
    return $title;
}

/**
 * Health on the report, showing a flow the form belongs to so the form's
 * counts are included (without a flow the report opens the busiest one).
 */
function cf7msm_stats_form_health_url( $flows, $form_id ) {
    $flow_id = $flows['placed'][$form_id][0] ?? 0;
    return cf7msm_stats_url( $flow_id ? array( 'flow' => $flow_id ) : array(), 'health' );
}

/* ------------------------------------------------------------------------
 * Health
 * --------------------------------------------------------------------- */

/**
 * A Health check result.
 *
 * @param string $level       warning or info.
 * @param string $id          Check id.
 * @param string $title       Plain text.
 * @param string $text        HTML, already escaped.
 * @param string $link        Fix link.
 * @param string $link_text   Fix link text.
 * @param string $widget_link Where the dashboard widget links; defaults to $link.
 */
function cf7msm_stats_check( $level, $id, $title, $text, $link = '', $link_text = '', $widget_link = '' ) {
    return array(
        'level'       => $level,
        'id'          => $id,
        'title'       => $title,
        'text'        => $text,
        'link'        => $link,
        'link_text'   => $link_text,
        'widget_link' => '' !== $widget_link ? $widget_link : ( '' !== $link ? $link : cf7msm_stats_url( array(), 'health' ) ),
    );
}

/**
 * Checks that read the form setup only.
 */
function cf7msm_stats_config_checks( $data ) {
    $warnings = array();
    $info = array();
    $passed = array();
    $forms = $data['forms'];

    $context = function( $form_id ) use ( $data ) {
        $flow = cf7msm_stats_form_context( $data, $form_id );
        /* translators: %s: flow name. */
        return '' !== $flow && cf7msm_stats_form_title( $form_id ) !== $flow ? ' ' . esc_html( sprintf( __( '(%s)', 'contact-form-7-multi-step-module' ), $flow ) ) : '';
    };

    // Two tag formats on one form.
    $mixed = array_keys( array_filter( $forms, function( $form ) {
        return 'mixed' === $form['format'];
    } ) );
    foreach ( $mixed as $id ) {
        $warnings[] = cf7msm_stats_check( 'warning', 'mixed-format',
            __( 'A form mixes two multistep tag formats', 'contact-form-7-multi-step-module' ),
            /* translators: %s: linked form name. */
            sprintf( esc_html__( '%s uses both [multistep "1-3"] and a named [multistep] tag, so visitors see an error instead of the form. Keep one format.', 'contact-form-7-multi-step-module' ), cf7msm_stats_form_link( $id ) ),
            cf7msm_stats_edit_url( $id ),
            __( 'Edit form', 'contact-form-7-multi-step-module' )
        );
    }
    if ( !$mixed && $forms ) {
        $passed[] = __( 'Every step form uses one multistep tag format', 'contact-form-7-multi-step-module' );
    }

    // Next URLs.
    $address_issue = false;
    $unverified_urls = array();
    foreach ( $forms as $id => $form ) {
        foreach ( $form['links'] as $link ) {
            switch ( $link['status'] ) {
                case 'external':
                case 'port':
                    $url_html = '<code>' . esc_html( $link['url'] ) . '</code>';
                    $address_issue = true;
                    $port_mismatch = 'port' === $link['status'];
                    $title = $port_mismatch
                        ? __( 'A step sends visitors to a different port', 'contact-form-7-multi-step-module' )
                        : __( 'A step sends visitors to another site', 'contact-form-7-multi-step-module' );
                    $warnings[] = cf7msm_stats_check( 'warning', $port_mismatch ? 'port-url' : 'external-url',
                        $title,
                        /* translators: 1: linked form name, 2: flow name in parentheses, 3: URL. */
                        sprintf( esc_html__( '%1$s%2$s goes to %3$s. Saved progress belongs to this site\'s address, so the next step cannot read it.', 'contact-form-7-multi-step-module' ), cf7msm_stats_form_link( $id ), $context( $id ), $url_html ),
                        cf7msm_stats_edit_url( $id ),
                        __( 'Edit form', 'contact-form-7-multi-step-module' )
                    );
                    break;
                case 'scheme':
                    $address_issue = true;
                    $url_html = '<code>' . esc_html( $link['url'] ) . '</code>';
                    $scheme = wp_parse_url( $link['url'], PHP_URL_SCHEME );
                    $warnings[] = cf7msm_stats_check( 'warning', 'scheme-url',
                        /* translators: %s: URL scheme, such as http. */
                        sprintf( __( 'A step sends visitors to %s://', 'contact-form-7-multi-step-module' ), $scheme ),
                        /* translators: 1: linked form name, 2: flow name in parentheses, 3: URL, 4: this site's scheme (http or https). */
                        sprintf( esc_html__( '%1$s%2$s redirects to %3$s, but this site uses %4$s. Saved progress is lost between them.', 'contact-form-7-multi-step-module' ), cf7msm_stats_form_link( $id ), $context( $id ), $url_html, esc_html( wp_parse_url( home_url(), PHP_URL_SCHEME ) ) ),
                        cf7msm_stats_edit_url( $id ),
                        __( 'Edit form', 'contact-form-7-multi-step-module' )
                    );
                    break;
                case 'no_form':
                    $warnings[] = cf7msm_stats_check( 'warning', 'no-form',
                        __( 'A step\'s next page has no form', 'contact-form-7-multi-step-module' ),
                        /* translators: 1: linked form name, 2: flow name in parentheses, 3: linked page title. */
                        sprintf( esc_html__( '%1$s%2$s goes to %3$s, which has no Contact Form 7 form.', 'contact-form-7-multi-step-module' ),
                            cf7msm_stats_form_link( $id ), $context( $id ),
                            '<a href="' . esc_url( (string) get_edit_post_link( $link['post'], 'raw' ) ) . '">' . esc_html( get_the_title( $link['post'] ) ) . '</a>'
                        ),
                        cf7msm_stats_edit_url( $id ),
                        __( 'Edit form', 'contact-form-7-multi-step-module' )
                    );
                    break;
                case 'unresolved':
                case 'builder':
                    $unverified_urls[$link['url']] = true;
                    break;
            }
        }
    }
    if ( !$address_issue && $forms ) {
        $passed[] = __( 'Next pages use this site\'s address', 'contact-form-7-multi-step-module' );
    }

    // Flows without a last step.
    $any_unverified = !empty( $unverified_urls );
    $no_last = 0;
    foreach ( $data['flows'] as $first_id => $flow ) {
        $any_unverified = $any_unverified || $flow['unverified'];
        if ( $flow['has_last'] || $flow['unverified'] ) {
            continue;
        }
        $no_last++;
        $warnings[] = cf7msm_stats_check( 'warning', 'no-last-step',
            __( 'A flow has no last step', 'contact-form-7-multi-step-module' ),
            /* translators: %s: linked flow name. */
            sprintf( esc_html__( 'No step after %s has the last_step option, so the flow never completes and saved progress is never cleared.', 'contact-form-7-multi-step-module' ), cf7msm_stats_form_link( $first_id ) ),
            cf7msm_stats_edit_url( $first_id ),
            __( 'Edit form', 'contact-form-7-multi-step-module' )
        );
    }
    if ( !$no_last && $data['flows'] && !$any_unverified ) {
        $passed[] = __( 'Every flow has a last step', 'contact-form-7-multi-step-module' );
    }

    // Step forms no first step leads to.
    if ( $data['other'] ) {
        $links = implode( ', ', array_map( 'cf7msm_stats_form_link', array_slice( $data['other'], 0, 5 ) ) );
        if ( count( $data['other'] ) > 5 ) {
            /* translators: %d: number of other items. */
            $links .= ' ' . esc_html( sprintf( __( 'and %d more', 'contact-form-7-multi-step-module' ), count( $data['other'] ) - 5 ) );
        }
        if ( $any_unverified ) {
            $info[] = cf7msm_stats_check( 'info', 'unplaced',
                __( 'Some step forms could not be placed in a flow', 'contact-form-7-multi-step-module' ),
                /* translators: %s: linked form names. */
                sprintf( esc_html__( '%s: check their pages and confirm that each form belongs to a flow.', 'contact-form-7-multi-step-module' ), $links )
            );
        }
        else {
            $warnings[] = cf7msm_stats_check( 'warning', 'unreachable',
                _n( 'A step form is not reachable from a first step', 'Step forms are not reachable from a first step', count( $data['other'] ), 'contact-form-7-multi-step-module' ),
                /* translators: %s: linked form names. */
                sprintf( esc_html__( '%s: no form with first_step leads here, so visitors see "Please fill out the form on the previous page." Check the first step\'s options and next page.', 'contact-form-7-multi-step-module' ), $links ),
                cf7msm_stats_edit_url( $data['other'][0] ),
                __( 'Edit form', 'contact-form-7-multi-step-module' )
            );
        }
    }
    else if ( $forms ) {
        $passed[] = __( 'Every step form is reachable from a first step', 'contact-form-7-multi-step-module' );
    }

    if ( $unverified_urls ) {
        $urls = array_keys( $unverified_urls );
        $list = implode( ', ', array_map( function( $url ) {
            return '<code>' . esc_html( $url ) . '</code>';
        }, array_slice( $urls, 0, 3 ) ) );
        $info[] = cf7msm_stats_check( 'info', 'unverified',
            /* translators: %d: number of pages. */
            sprintf( _n( 'Could not verify %d next page', 'Could not verify %d next pages', count( $urls ), 'contact-form-7-multi-step-module' ), count( $urls ) ),
            /* translators: %s: URLs. */
            sprintf( esc_html__( 'The form on %s is placed by a page builder, another plugin or the theme, or the address does not resolve to a public page on this site. Open the page to check that the next step is there.', 'contact-form-7-multi-step-module' ), $list )
        );
    }

    return array(
        'warnings' => $warnings,
        'info'     => $info,
        'passed'   => $passed,
    );
}

/**
 * Active page-cache plugin names, filterable as basename => name.
 */
function cf7msm_stats_active_cache_plugins() {
    $plugins = apply_filters( 'cf7msm_stats_cache_plugins', array(
        'wp-rocket/wp-rocket.php'                  => 'WP Rocket',
        'w3-total-cache/w3-total-cache.php'        => 'W3 Total Cache',
        'litespeed-cache/litespeed-cache.php'      => 'LiteSpeed Cache',
        'wp-super-cache/wp-cache.php'              => 'WP Super Cache',
        'wp-fastest-cache/wpFastestCache.php'      => 'WP Fastest Cache',
        'sg-cachepress/sg-cachepress.php'          => 'SiteGround Optimizer',
        'hummingbird-performance/wp-hummingbird.php' => 'Hummingbird',
    ) );
    $active = array();
    foreach ( (array) $plugins as $basename => $name ) {
        if ( cf7msm_is_plugin_active( $basename ) ) {
            $active[] = $name;
        }
    }
    return $active;
}

/**
 * Whether Contact Form 7's REST API answers a loopback request (Pro needs
 * it). Cached for 12 hours.
 *
 * @param bool $run Run the request when nothing is cached.
 * @return array|null { status: ok, error or unknown, code } or null.
 */
function cf7msm_stats_rest_status( $run = true ) {
    $cached = get_transient( 'cf7msm_stats_rest' );
    if ( is_array( $cached ) && isset( $cached['status'] ) ) {
        return $cached;
    }
    if ( !$run ) {
        return null;
    }
    $response = wp_remote_get( rest_url( 'contact-form-7/v1' ), array(
        'timeout'   => 10,
        // phpcs:ignore WordPress.WP.CapitalPHPConstants -- Core filter name.
        'sslverify' => apply_filters( 'https_local_ssl_verify', false ),
    ) );
    if ( is_wp_error( $response ) ) {
        // The server could not reach itself, which says nothing about visitors.
        $status = array( 'status' => 'unknown', 'code' => 0 );
    }
    else {
        $code = (int) wp_remote_retrieve_response_code( $response );
        $body = json_decode( wp_remote_retrieve_body( $response ), true );
        $status = array(
            'status' => 200 === $code && is_array( $body ) && isset( $body['namespace'] ) ? 'ok' : 'error',
            'code'   => $code,
        );
    }
    set_transient( 'cf7msm_stats_rest', $status, 12 * HOUR_IN_SECONDS );
    return $status;
}

/**
 * All Health checks: configuration (cached) plus counts from the stats.
 *
 * @param array $collected cf7msm_stats_collect() result for 30 days.
 * @param bool  $run_rest  Run the REST check when it is not cached.
 * @return array { warnings, info, passed, time }
 */
function cf7msm_stats_health( $collected, $run_rest = true, $form_ids = null, $cookie_log = null ) {
    $flows = cf7msm_stats_flows();
    $checks = $flows['checks'];
    $warnings = $checks['warnings'];
    $info = $checks['info'];
    $passed = $checks['passed'];
    $pro = cf7msm_stats_is_pro();
    $enabled = cf7msm_stats_enabled();

    if ( $enabled ) {
        // Recreate a dropped table; the stored version alone would not.
        if ( !cf7msm_stats_table_exists() && ( get_transient( 'cf7msm_stats_install_failed' ) || !cf7msm_stats_install() ) ) {
            array_unshift( $warnings, cf7msm_stats_check( 'warning', 'table',
                __( 'Stats table is missing', 'contact-form-7-multi-step-module' ),
                esc_html__( 'The plugin could not create its database table, so nothing is being counted. Check that the database user can create tables, then load this page again.', 'contact-form-7-multi-step-module' )
            ) );
        }
        else if ( !$collected['ok'] ) {
            array_unshift( $warnings, cf7msm_stats_check( 'warning', 'table-read',
                __( 'Submission counts are unavailable', 'contact-form-7-multi-step-module' ),
                esc_html__( 'The plugin could not read its database table. Use Check again to retry.', 'contact-form-7-multi-step-module' )
            ) );
        }
        else {
            $passed[] = __( 'Stats table is ready', 'contact-form-7-multi-step-module' );
        }
    }

    if ( $enabled && $collected['ok'] ) {
        // Count-based checks over the last 7 days.
        $recent = function( $metric ) use ( $collected, $form_ids ) {
            $by_form = array();
            foreach ( $collected['cur'] as $form_id => $metrics ) {
                if ( ( null === $form_ids || in_array( $form_id, $form_ids, true ) ) && !empty( $metrics[$metric] ) ) {
                    $count = array_sum( array_slice( $metrics[$metric], -7, 7, true ) );
                    if ( $count ) {
                        $by_form[$form_id] = $count;
                    }
                }
            }
            arsort( $by_form );
            return $by_form;
        };

        $missing = $recent( 'missing_progress' );
        if ( $missing ) {
            $total = array_sum( $missing );
            $parts = array();
            foreach ( array_slice( $missing, 0, 3, true ) as $form_id => $count ) {
                $where = cf7msm_stats_form_context( $flows, $form_id, true );
                $parts[] = cf7msm_stats_form_link( $form_id ) . ( '' !== $where ? ' ' . esc_html( '(' . $where . ')' ) : '' ) . ': ' . esc_html( number_format_i18n( $count ) );
            }
            $warnings[] = cf7msm_stats_check( 'warning', 'missing-progress',
                /* translators: %s: number of submissions. */
                sprintf( _n( '%s submission rejected for missing progress', '%s submissions rejected for missing progress', $total, 'contact-form-7-multi-step-module' ), number_format_i18n( $total ) ),
                /* translators: %s: step forms with counts. */
                sprintf( esc_html__( 'In the last 7 days, a later step arrived without the earlier steps\' saved data: %s. Usually a caching plugin, blocked cookies, a mix of http and https, or a first step without first_step.', 'contact-form-7-multi-step-module' ), implode( '; ', $parts ) ),
                'https://wordpress.org/plugins/contact-form-7-multi-step-module/#faq',
                __( 'How to fix', 'contact-form-7-multi-step-module' ),
                cf7msm_stats_form_health_url( $flows, key( $missing ) )
            );
        }
        else {
            $passed[] = __( 'No submissions rejected for missing progress in 7 days', 'contact-form-7-multi-step-module' );
        }

        $mail = $recent( 'mail_failed' );
        if ( $mail ) {
            $total = array_sum( $mail );
            $form_id = key( $mail );
            $last_day = '';
            foreach ( $collected['dates'] as $index => $day ) {
                if ( !empty( $collected['cur'][$form_id]['mail_failed'][$index] ) ) {
                    $last_day = $day;
                }
            }
            $where = cf7msm_stats_form_context( $flows, $form_id );
            $warnings[] = cf7msm_stats_check( 'warning', 'mail-failed',
                /* translators: %s: number of emails. */
                sprintf( _n( '%s email failed to send', '%s emails failed to send', $total, 'contact-form-7-multi-step-module' ), number_format_i18n( $total ) ),
                /* translators: 1: linked form name, 2: flow name in parentheses, 3: date. */
                sprintf( esc_html__( 'WordPress could not send mail for %1$s%2$s, most recently on %3$s. Check your SMTP or mail plugin.', 'contact-form-7-multi-step-module' ),
                    cf7msm_stats_form_link( $form_id ),
                    '' !== $where && cf7msm_stats_form_title( $form_id ) !== $where ? ' ' . esc_html( '(' . $where . ')' ) : '',
                    esc_html( cf7msm_stats_short_date( $last_day ) )
                ),
                'https://contactform7.com/why-isnt-my-mail-being-delivered/',
                __( 'Mail troubleshooting', 'contact-form-7-multi-step-module' ),
                cf7msm_stats_form_health_url( $flows, $form_id )
            );
        }
        else {
            $passed[] = __( 'No mail failures in 7 days', 'contact-form-7-multi-step-module' );
        }

        if ( $pro ) {
            $aborted = $recent( 'aborted' );
            if ( $aborted ) {
                $total = array_sum( $aborted );
                $warnings[] = cf7msm_stats_check( 'warning', 'aborted',
                    /* translators: %s: number of submissions. */
                    sprintf( _n( '%s submission was aborted', '%s submissions were aborted', $total, 'contact-form-7-multi-step-module' ), number_format_i18n( $total ) ),
                    /* translators: %s: linked form name. */
                    sprintf( esc_html__( 'In the last 7 days, sending was aborted on %s, usually because a retained upload could not be attached. Check the server\'s upload folder and the mail size limit.', 'contact-form-7-multi-step-module' ), cf7msm_stats_form_link( key( $aborted ) ) ),
                    cf7msm_stats_edit_url( key( $aborted ) ),
                    __( 'Edit form', 'contact-form-7-multi-step-module' ),
                    cf7msm_stats_form_health_url( $flows, key( $aborted ) )
                );
            }
            else {
                $passed[] = __( 'No aborted submissions in 7 days', 'contact-form-7-multi-step-module' );
            }
        }
    }

    if ( !$pro ) {
        $largest = null;
        foreach ( $cookie_log ?? cf7msm_cookie_usage_log() as $form_id => $entries ) {
            foreach ( $entries as $entry ) {
                if ( !$largest || intval( $entry['size'] ) > $largest['size'] ) {
                    $largest = array( 'size' => intval( $entry['size'] ), 'form' => $form_id, 'flow' => cf7msm_cookie_entry_flow( $flows, $form_id, $entry ) );
                }
            }
        }
        if ( $largest && $largest['size'] >= CF7MSM_COOKIE_SIZE_THRESHOLD ) {
            $over = $largest['size'] > CF7MSM_COOKIE_SIZE_LIMIT;
            /* translators: %s: cookie size in kilobytes. */
            $size = sprintf( __( '%s KB', 'contact-form-7-multi-step-module' ), number_format_i18n( $largest['size'] / 1024, 1 ) );
            $warnings[] = cf7msm_stats_check( 'warning', 'cookie-size',
                $over ? __( 'Saved progress over the 4 KB cookie limit', 'contact-form-7-multi-step-module' ) : __( 'Saved progress near the 4 KB cookie limit', 'contact-form-7-multi-step-module' ),
                $over
                    /* translators: 1: linked form name, 2: size. */
                    ? sprintf( esc_html__( 'A %1$s submission reached %2$s. The browser drops a cookie that large, so earlier answers were likely lost.', 'contact-form-7-multi-step-module' ), cf7msm_stats_form_link( $largest['form'] ), esc_html( $size ) )
                    /* translators: 1: linked form name, 2: size. */
                    : sprintf( esc_html__( 'A %1$s submission reached %2$s. A little more and the browser drops the cookie, losing earlier answers.', 'contact-form-7-multi-step-module' ), cf7msm_stats_form_link( $largest['form'] ), esc_html( $size ) ),
                ( isset( $flows['flows'][$largest['flow']] ) ? cf7msm_stats_url( array( 'flow' => $largest['flow'] ), 'cookie-size' ) : cf7msm_stats_edit_url( $largest['form'] ) ),
                __( 'See cookie sizes', 'contact-form-7-multi-step-module' )
            );
        }
        else {
            $passed[] = __( 'Saved progress fits the 4 KB cookie', 'contact-form-7-multi-step-module' );
        }
    }

    if ( $pro ) {
        $rest = cf7msm_stats_rest_status( $run_rest );
        if ( $rest && 'error' === $rest['status'] ) {
            $warnings[] = cf7msm_stats_check( 'warning', 'rest-api',
                __( 'Could not check the REST API', 'contact-form-7-multi-step-module' ),
                /* translators: %d: HTTP status code. */
                sprintf( esc_html__( 'The server received an unexpected response (HTTP %d) when checking Contact Form 7\'s REST API. Possible causes include a security plugin restricting REST access, a firewall blocking the server\'s request, or a redirect to a protected URL. Try submitting your form from the first step to the last to confirm it works.', 'contact-form-7-multi-step-module' ), $rest['code'] )
            );
        }
        else if ( $rest && 'unknown' === $rest['status'] ) {
            $info[] = cf7msm_stats_check( 'info', 'rest-api',
                __( 'Could not check the REST API', 'contact-form-7-multi-step-module' ),
                esc_html__( 'This server could not connect to its own address. Visitors may still reach the REST API; submit a step to confirm.', 'contact-form-7-multi-step-module' )
            );
        }
        else if ( $rest ) {
            $passed[] = __( 'REST API is reachable', 'contact-form-7-multi-step-module' );
        }
    }

    $cache_plugins = cf7msm_stats_active_cache_plugins();
    if ( $cache_plugins ) {
        $info[] = cf7msm_stats_check( 'info', 'cache',
            /* translators: %s: plugin names. */
            sprintf( __( 'Caching plugin: %s', 'contact-form-7-multi-step-module' ), implode( ', ', $cache_plugins ) ),
            esc_html__( 'Exclude cookies starting with cf7msm and your step pages from the page cache.', 'contact-form-7-multi-step-module' )
        );
    }

    if ( $pro ) {
        $info[] = cf7msm_stats_check( 'info', 'storage',
            __( 'Storage: sessionStorage', 'contact-form-7-multi-step-module' ),
            esc_html__( 'Up to 5 MB per flow. Each tab keeps its own progress.', 'contact-form-7-multi-step-module' )
        );
    }
    else if ( apply_filters( 'cf7msm_force_session', false ) ) {
        $info[] = cf7msm_stats_check( 'info', 'storage',
            __( 'Storage: PHP session', 'contact-form-7-multi-step-module' ),
            esc_html__( 'Saved progress is kept on the server for the visitor\'s session, shared by all tabs.', 'contact-form-7-multi-step-module' )
        );
    }
    else {
        $info[] = cf7msm_stats_check( 'info', 'storage',
            __( 'Storage: browser cookie', 'contact-form-7-multi-step-module' ),
            esc_html__( 'Up to 4 KB per flow, shared by all tabs.', 'contact-form-7-multi-step-module' )
        );
    }

    return array(
        'warnings' => $warnings,
        'info'     => $info,
        'passed'   => $passed,
        'time'     => $flows['time'],
    );
}

/* ------------------------------------------------------------------------
 * Counts
 * --------------------------------------------------------------------- */

/**
 * Daily submission counts for the selected period and cohort counts for both periods.
 *
 * @return array {
 *     ok, dates (Y-m-d, oldest first), cur (form id => metric => [count per
 *     day]), funnel (flow id => daily starts and completions, step counts
 *     by position, form and recorded prefix, whether starts have untagged step rows, and, by
 *     flow signature, daily starts and completions and step counts by route
 *     key), prev_funnel (flow id =>
 *     daily starts and completions, including those by signature), and
 *     prev_complete (whether both periods were continuously recorded and retained).
 * }
 */
function cf7msm_stats_collect( $days ) {
    $query = cf7msm_stats_query( $days );
    $dates = array();
    for ( $i = $days - 1; $i >= 0; $i-- ) {
        $dates[] = cf7msm_stats_day( $i );
    }
    $index = array_flip( $dates );
    $start = $dates[0];
    $prev_start = cf7msm_stats_day( 2 * $days - 1 );
    $cur = array();
    $funnel = array();
    $prev_funnel = array();
    foreach ( $query['rows'] as $row ) {
        $flow_id = $row['flow_form'];
        $form_id = $row['form_id'];
        $metric = $row['metric'];
        $day = $row['day'];
        if ( $flow_id ) {
            $current = isset( $index[$day] );
            $path = $row['detail'] ?? '';
            if ( $current && 'step' === $metric ) {
                $position = $row['bucket'];
                $funnel[$flow_id]['steps'][$position][$form_id] = ( $funnel[$flow_id]['steps'][$position][$form_id] ?? 0 ) + $row['count'];
                if ( false !== strpos( $path, ':' ) ) {
                    list( $signature, $prefix ) = explode( ':', $path, 2 );
                    $funnel[$flow_id]['paths'][$signature]['routes'][$path] = ( $funnel[$flow_id]['paths'][$signature]['routes'][$path] ?? 0 ) + $row['count'];
                    $prefixes = &$funnel[$flow_id]['step_prefixes'][$position][$form_id];
                    $prefixes[$prefix] = ( $prefixes[$prefix] ?? 0 ) + $row['count'];
                    unset( $prefixes );
                }
                elseif ( '' === $path && 1 === $position && $flow_id === $form_id && $row['count'] > 0 ) {
                    $funnel[$flow_id]['unsigned_steps'] = true;
                }
            }
            elseif ( ( 'started' === $metric || 'completed' === $metric ) && ( $current || ( $day >= $prev_start && $day < $start ) ) ) {
                if ( $current ) {
                    $period = &$funnel;
                }
                else {
                    $period = &$prev_funnel;
                }
                $period[$flow_id][$metric][$day] = ( $period[$flow_id][$metric][$day] ?? 0 ) + $row['count'];
                if ( '' !== $path ) {
                    $counts = &$period[$flow_id]['paths'][$path];
                    $counts[$metric][$day] = ( $counts[$metric][$day] ?? 0 ) + $row['count'];
                    unset( $counts );
                }
                unset( $period );
            }
            continue;
        }
        if ( isset( $index[$row['day']] ) ) {
            if ( !isset( $cur[$form_id][$metric] ) ) {
                $cur[$form_id][$metric] = array_fill( 0, $days, 0 );
            }
            $cur[$form_id][$metric][$index[$row['day']]] += $row['count'];
        }
    }
    $since = (string) get_option( 'cf7msm_stats_since', '' );
    $prev_complete = $query['ok'] && cf7msm_stats_enabled() && '' !== $since
        && $since <= $prev_start && 2 * $days <= cf7msm_stats_retention_days();
    if ( $prev_complete ) {
        $retained_since = cf7msm_stats_retained_since();
        $prev_complete = null !== $retained_since && $retained_since <= $prev_start;
    }
    return array(
        'ok'            => $query['ok'],
        'days'          => $days,
        'dates'         => $dates,
        'cur'           => $cur,
        'funnel'        => $funnel,
        'prev_funnel'   => $prev_funnel,
        'prev_complete' => $prev_complete,
    );
}

/**
 * Funnel totals and steps for the selected start cohorts, busiest first.
 *
 * When the flow's starts were recorded on its current, verified routes, the
 * totals count those starts and each route gets its own funnel, including
 * steps nobody has submitted yet; `steps` is the first route's funnel plus
 * forms seen at positions no current route has. Otherwise `steps` lists every
 * form seen at each position, and `routes` is empty. This includes ranges with
 * untagged starts, which have recorded positions but no route prefixes.
 */
function cf7msm_stats_funnel_groups( $flows, $collected, $flow_id = 0 ) {
    $groups = array();
    foreach ( $collected['funnel'] as $id => $data ) {
        if ( ( $flow_id && $id !== $flow_id ) || empty( $data['started'] ) ) {
            continue;
        }
        $total_started = array_sum( $data['started'] );
        if ( !$total_started ) {
            continue;
        }
        $signature = cf7msm_stats_flow_signature( $flows, $id );
        $cohort = '' !== $signature ? $data['paths'][$signature] ?? array() : array();
        $routes = empty( $data['unsigned_steps'] ) && !empty( $cohort['started'] ) && array_sum( $cohort['started'] )
            ? cf7msm_stats_route_funnels( $flows['flows'][$id], $cohort ) : null;
        $positions = $data['steps'] ?? array();
        ksort( $positions );
        $no_change = array( 'historical' => false, 'stopped' => 0, 'loss' => 0, 'conversion' => null, 'last' => false, 'shared' => 0, 'from' => 0 );

        $steps = array();
        $biggest = null;
        if ( $routes ) {
            $steps = $routes[0]['steps'];
            $current = array();
            foreach ( $routes as $route ) {
                foreach ( $route['steps'] as $step ) {
                    $current[$step['position']][$step['id']] = true;
                    if ( array_sum( $cohort['started'] ) >= 20 && $step['loss'] > ( $biggest['loss'] ?? 0 ) ) {
                        $biggest = $step;
                    }
                }
            }
            // Forms an earlier configuration had at other positions.
            foreach ( $positions as $position => $forms ) {
                foreach ( $forms as $step_id => $submitted ) {
                    if ( !isset( $current[$position][$step_id] ) ) {
                        $steps[] = array( 'id' => $step_id, 'position' => $position, 'submitted' => $submitted, 'historical' => true ) + $no_change;
                    }
                }
            }
        }
        else {
            $cohort = $data;
            foreach ( $positions as $position => $forms ) {
                foreach ( $forms as $step_id => $submitted ) {
                    $steps[] = array( 'id' => $step_id, 'position' => $position, 'submitted' => $submitted ) + $no_change;
                }
            }
        }
        $completed = cf7msm_stats_cohort_completions( $cohort );
        $groups[] = array(
            'id'              => $id,
            'title'           => cf7msm_stats_form_title( $id ),
            'started'         => array_sum( $cohort['started'] ),
            'completed'       => array_sum( $completed ),
            'daily_started'   => $cohort['started'],
            'daily_completed' => $completed,
            'steps'           => $steps,
            'step_prefixes'   => $routes ? array() : ( $data['step_prefixes'] ?? array() ),
            'routes'          => $routes ? $routes : array(),
            'path'            => $routes ? $signature : '',
            'unsigned_steps'  => !empty( $data['unsigned_steps'] ),
            'total_started'   => $total_started,
            'biggest'         => $biggest,
        );
    }
    usort( $groups, function( $a, $b ) {
        return ( $b['total_started'] <=> $a['total_started'] ) ?: strcasecmp( $a['title'], $b['title'] );
    } );
    return $groups;
}

/**
 * One funnel per configured route, from the step counts recorded with the
 * flow's current signature. The route with the most completions comes
 * first, then the longest, then the first in the configuration.
 *
 * Step conversion and drop-off are shown only where every route through the
 * previous step continues to the same form: after a branch, flows that took
 * another route are not a loss.
 *
 * @return array|null Routes ({ index, completed, steps }), or null when a
 *     recorded step is on no current route (for example a visitor who opened
 *     a step's page directly) or the counts are inconsistent.
 */
function cf7msm_stats_route_funnels( $flow, $cohort ) {
    $counts = $cohort['routes'] ?? array();
    $prefixes = array();
    foreach ( $flow['routes'] as $route ) {
        foreach ( $route as $i => $step_id ) {
            $key = cf7msm_stats_route_key( $flow['signature'], array_slice( $route, 0, $i + 1 ) );
            $prefixes[$key]['routes'] = ( $prefixes[$key]['routes'] ?? 0 ) + 1;
            $prefixes[$key]['next'][$route[$i + 1] ?? 0] = true;
        }
    }
    if ( !$prefixes || array_diff_key( $counts, $prefixes ) ) {
        return null;
    }

    $routes = array();
    foreach ( $flow['routes'] as $index => $route ) {
        $steps = array();
        $previous = 0;
        $previous_key = '';
        foreach ( $route as $i => $step_id ) {
            $key = cf7msm_stats_route_key( $flow['signature'], array_slice( $route, 0, $i + 1 ) );
            $submitted = $counts[$key] ?? 0;
            if ( $i && $submitted > $previous ) {
                return null;
            }
            $continues = $i && 1 === count( $prefixes[$previous_key]['next'] );
            $stopped = $continues ? $previous - $submitted : 0;
            $steps[] = array(
                'id'         => $step_id,
                'from'       => $i ? $route[$i - 1] : 0,
                'position'   => $i + 1,
                'submitted'  => $submitted,
                'historical' => false,
                'stopped'    => $stopped,
                'loss'       => $continues && $previous ? $stopped / $previous : 0,
                'conversion' => $continues && $previous ? $submitted / $previous : null,
                'last'       => !isset( $route[$i + 1] ),
                // Routes that share the forms up to and including this step.
                'shared'     => $prefixes[$key]['routes'],
            );
            $previous = $submitted;
            $previous_key = $key;
        }
        $routes[] = array( 'index' => $index, 'completed' => $previous, 'steps' => $steps );
    }
    usort( $routes, function( $a, $b ) {
        return ( $b['completed'] <=> $a['completed'] ) ?: ( count( $b['steps'] ) <=> count( $a['steps'] ) ) ?: ( $a['index'] <=> $b['index'] );
    } );
    return $routes;
}

/**
 * A route's forms as "First → Second → Third".
 *
 * @param int[] $form_ids
 */
function cf7msm_stats_route_label( $form_ids ) {
    $label = '';
    foreach ( $form_ids as $form_id ) {
        $title = cf7msm_stats_form_title( $form_id );
        /* translators: 1: preceding step label, 2: next step label. */
        $label = '' === $label ? $title : sprintf( _x( '%1$s → %2$s', 'funnel step transition', 'contact-form-7-multi-step-module' ), $label, $title );
    }
    return $label;
}

/**
 * A chart card for a form.
 */
function cf7msm_stats_chart_node( $key, $form_id, $extra = array() ) {
    $post = get_post( $form_id );
    $exists = $post && 'wpcf7_contact_form' === $post->post_type;
    return array_merge( array(
        'key'   => $key,
        'form'  => (int) $form_id,
        'title' => cf7msm_stats_form_title( $form_id ),
        'url'   => $exists ? esc_url_raw( cf7msm_stats_edit_url( $form_id ) ) : '',
        'first' => false,
        'last'  => false,
        'count' => '',
        'rate'  => '',
    ), $extra );
}

/**
 * Cards for steps recorded by position, keyed by position and form so a form
 * seen at two positions gets two cards.
 */
function cf7msm_stats_chart_position_nodes( $steps ) {
    $nodes = array();
    usort( $steps, function( $a, $b ) {
        return $a['position'] <=> $b['position'];
    } );
    foreach ( $steps as $step ) {
        $nodes[] = cf7msm_stats_chart_node( 'p' . $step['position'] . '-' . $step['id'], $step['id'], array(
            'position' => (int) $step['position'],
            'count'    => cf7msm_stats_step_count_text( $step ),
        ) );
    }
    return $nodes;
}

/**
 * Saved next-step links between cards at consecutive recorded positions.
 */
function cf7msm_stats_chart_position_edges( $nodes, $forms, $flow_steps ) {
    $recorded = array_column( $nodes, null, 'key' );
    $edges = array();
    foreach ( $nodes as $node ) {
        $form_id = $node['form'];
        if ( !isset( $flow_steps[$form_id] ) ) {
            continue;
        }
        foreach ( $forms[$form_id]['links'] as $link ) {
            if ( 'ok' !== $link['status'] ) {
                continue;
            }
            foreach ( $link['forms'] as $target ) {
                $to = 'p' . ( $node['position'] + 1 ) . '-' . $target;
                if ( isset( $recorded[$to], $flow_steps[$target] ) && empty( $forms[$target]['first'] ) ) {
                    $edges[$node['key'] . '>' . $to] = array( $node['key'], $to );
                }
            }
        }
    }
    return array_values( $edges );
}

/**
 * Match recorded prefixes to the saved routes. The prefix hash identifies
 * the submitted sequence even if the configuration signature has changed.
 * Untagged submissions (recorded without a prefix) have only a position. It
 * identifies the sequence for the first two steps, and later where one saved
 * route alone has that form at that position (unless that would count more
 * submissions than the previous step had there).
 */
function cf7msm_stats_chart_observed_steps( $routes, $steps, $step_prefixes ) {
    if ( !$routes ) {
        return null;
    }
    $positions = array();
    $previous = array();
    foreach ( $routes as $route ) {
        foreach ( $route as $i => $form_id ) {
            $prefix = cf7msm_stats_route_prefix_hash( array_slice( $route, 0, $i + 1 ) );
            $positions[$i + 1][$form_id][$prefix] = $i ? 'f' . $route[$i - 1] . '>f' . $form_id : '';
            $previous[$prefix] = $i ? $route[$i - 1] : 0;
        }
    }
    $counts = array();
    $recorded = array();
    foreach ( $steps as $step ) {
        $form_id = $step['id'];
        $position = $step['position'];
        if ( !isset( $positions[$position][$form_id] ) ) {
            return null;
        }
        $counts[$form_id] = ( $counts[$form_id] ?? 0 ) + $step['submitted'];
        $recorded[$position][$form_id] = $step['submitted'];
    }

    $prefix_counts = array();
    $edge_counts = array();
    $unknown_predecessors = array();
    $later_edges = array();
    foreach ( $positions as $position => $forms ) {
        foreach ( $forms as $form_id => $prefixes ) {
            $submitted = $recorded[$position][$form_id] ?? 0;
            if ( $position <= 2 ) {
                $prefix_counts += array_fill_keys( array_keys( $prefixes ), $submitted );
                if ( 2 === $position ) {
                    $edge = reset( $prefixes );
                    $edge_counts[$edge] = $submitted;
                }
                continue;
            }
            $known = $step_prefixes[$position][$form_id] ?? array();
            $untagged = $submitted - array_sum( $known );
            if ( $untagged > 0 && 1 === count( $prefixes ) ) {
                $prefix = key( $prefixes );
                $count = ( $known[$prefix] ?? 0 ) + $untagged;
                if ( $count <= ( $recorded[$position - 1][$previous[$prefix]] ?? 0 ) ) {
                    $known[$prefix] = $count;
                }
            }
            $unsigned = $submitted > array_sum( $known );
            if ( $submitted > array_sum( array_intersect_key( $known, $prefixes ) ) ) {
                $unknown_predecessors[$form_id] = true;
            }
            foreach ( $prefixes as $prefix => $edge ) {
                $count = $known[$prefix] ?? 0;
                if ( !$unsigned ) {
                    $prefix_counts[$prefix] = $count;
                }
                $edge_counts[$edge] = ( $edge_counts[$edge] ?? 0 ) + $count;
                $later_edges[$form_id][$edge] = true;
            }
        }
    }
    foreach ( array_keys( $unknown_predecessors ) as $form_id ) {
        $edge_counts = array_diff_key( $edge_counts, $later_edges[$form_id] );
    }
    return array(
        'counts'        => $counts,
        'positions'     => $recorded,
        'prefix_counts' => $prefix_counts,
        'edge_counts'   => $edge_counts,
    );
}

function cf7msm_stats_chart_edge_badge( $count ) {
    return array(
        'label'       => number_format_i18n( $count ),
        'description' => cf7msm_stats_step_count_text( array( 'submitted' => $count, 'last' => false ) ),
    );
}

/**
 * The first form is the predecessor for every submission at position two.
 * Later positions alone do not identify a predecessor.
 */
function cf7msm_stats_chart_start_edge_counts( $edges, $steps, $flow_id ) {
    $start = 'p1-' . $flow_id;
    $second = array();
    foreach ( $steps as $step ) {
        if ( 2 === $step['position'] ) {
            $key = 'p2-' . $step['id'];
            $second[$key] = $step['submitted'];
        }
    }
    $counts = array();
    foreach ( $edges as list( $from, $to ) ) {
        if ( $start === $from && isset( $second[$to] ) ) {
            $counts[$from . '>' . $to] = cf7msm_stats_chart_edge_badge( $second[$to] );
        }
    }
    return $counts;
}

/**
 * The flow chart for the selected flow, laid out in the browser by Dagre.
 *
 * On the flow's current verified routes ("verified"), each form is one card
 * and each configured transition one connector, in configured order, so
 * traffic never moves the cards. Without recorded starts the chart shows the
 * configured shape only. When the counts cannot be matched to the current
 * routes ("observed"), use the same layout when the configured routes cover
 * the recorded positions. Otherwise, cards follow those positions and use
 * saved next-step links where available. Forms an earlier configuration had
 * at other positions are listed separately ("previous").
 *
 * @param array      $flows cf7msm_stats_flows().
 * @param int        $flow_id
 * @param array|null $group cf7msm_stats_funnel_groups() entry, or null without starts.
 * @return array|null
 */
function cf7msm_stats_flow_chart( $flows, $flow_id, $group ) {
    $config = $flows['flows'][$flow_id] ?? null;
    $configured_routes = $config['routes'] ?? array();
    $observed = $group && '' === $group['path'];
    if ( !$observed && !$configured_routes ) {
        return null;
    }
    $chart = array(
        'flow'        => (int) $flow_id,
        'mode'        => $observed ? 'observed' : 'verified',
        'nodes'       => array(),
        'edges'       => array(),
        'edge_counts' => array(),
        'routes'      => array(),
        'previous'    => array(),
        'pill'        => $group ? cf7msm_stats_chart_pill( $group, null ) : null,
    );
    $recorded_steps = $observed ? cf7msm_stats_chart_observed_steps( $configured_routes, $group['steps'], $group['step_prefixes'] ) : null;
    if ( $observed && null === $recorded_steps ) {
        $nodes = cf7msm_stats_chart_position_nodes( $group['steps'] );
        $chart['nodes'] = $nodes;
        $chart['edges'] = cf7msm_stats_chart_position_edges( $nodes, $flows['forms'], $config['steps'] ?? array() );
        $chart['edge_counts'] = cf7msm_stats_chart_start_edge_counts( $chart['edges'], $group['steps'], $flow_id );
        return $chart;
    }
    $selectable_observed_routes = $observed && !empty( $group['unsigned_steps'] ) && count( $configured_routes ) > 1;

    // Cards and connectors in configured order.
    $nodes = array();
    $edges = array();
    $prefixes = array();
    foreach ( $configured_routes as $route ) {
        foreach ( $route as $i => $form_id ) {
            if ( $observed && !$selectable_observed_routes && !isset( $recorded_steps['counts'][$form_id] ) ) {
                continue;
            }
            $key = 'f' . $form_id;
            if ( !isset( $nodes[$key] ) ) {
                $form = $flows['forms'][$form_id] ?? array();
                $nodes[$key] = cf7msm_stats_chart_node( $key, $form_id, array(
                    'first' => !empty( $form['first'] ),
                    'last'  => !empty( $form['last'] ),
                ) );
            }
            $prefixes[$key][implode( ',', array_slice( $route, 0, $i + 1 ) )] = true;
            if ( $i ) {
                $from = $route[$i - 1];
                if ( !$observed || $selectable_observed_routes || isset( $recorded_steps['positions'][$i][$from], $recorded_steps['positions'][$i + 1][$form_id] ) ) {
                    $edges['f' . $from . '>' . $key] = array( 'f' . $from, $key );
                }
            }
        }
    }
    $chart['edges'] = array_values( $edges );
    if ( $observed ) {
        foreach ( $nodes as $key => $node ) {
            $nodes[$key]['count'] = cf7msm_stats_step_count_text( array(
                'submitted' => $recorded_steps['counts'][$node['form']] ?? 0,
                'last'      => false,
            ) );
        }
        $chart['edge_counts'] = array_map( 'cf7msm_stats_chart_edge_badge', array_intersect_key( $recorded_steps['edge_counts'], $edges ) );
        if ( !$selectable_observed_routes ) {
            $chart['nodes'] = array_values( $nodes );
            return $chart;
        }
    }

    // Recorded steps by route prefix: shared prefixes count the same flows.
    $recorded = array();
    $edge_submissions = array();
    $routes = array();
    $by_index = array();
    foreach ( $group['routes'] ?? array() as $counted ) {
        $by_index[$counted['index']] = $counted;
    }
    $order = $by_index ? array_keys( $by_index ) : array_keys( $configured_routes );
    foreach ( $order as $index ) {
        $route = $configured_routes[$index];
        $counted = $by_index[$index] ?? null;
        $steps = array();
        $route_edges = array();
        $route_edge_counts = array();
        foreach ( $route as $i => $form_id ) {
            $key = 'f' . $form_id;
            $prefix = implode( ',', array_slice( $route, 0, $i + 1 ) );
            $step = $counted['steps'][$i] ?? null;
            if ( $selectable_observed_routes ) {
                $hash = cf7msm_stats_route_prefix_hash( array_slice( $route, 0, $i + 1 ) );
                if ( isset( $recorded_steps['prefix_counts'][$hash] ) ) {
                    $step = array(
                        'submitted'  => $recorded_steps['prefix_counts'][$hash],
                        'last'       => false,
                        'conversion' => null,
                    );
                }
            }
            $steps[$key] = array(
                'position' => $i + 1,
                'count'    => $step ? cf7msm_stats_step_count_text( $step ) : '',
                'rate'     => $step ? cf7msm_stats_conversion_text( $step ) : '',
            );
            $recorded[$prefix] = $steps[$key];
            if ( $i ) {
                $from = 'f' . $route[$i - 1];
                $edge_key = $from . '>' . $key;
                $route_edges[] = array( $from, $key );
                if ( $step ) {
                    if ( !$observed ) {
                        $edge_submissions[$edge_key][$prefix] = $step['submitted'];
                    }
                    $route_edge_counts[$edge_key] = cf7msm_stats_chart_edge_badge( $step['submitted'] );
                }
            }
        }
        $label = cf7msm_stats_route_label( $route );
        $routes[] = array(
            'label'       => $label,
            'steps'       => $steps,
            'edges'       => $route_edges,
            'edge_counts' => $route_edge_counts,
            'pill'        => $counted ? cf7msm_stats_chart_pill( $group, $counted ) : $chart['pill'],
            'status'      => $counted
                /* translators: 1: route, as its forms joined by arrows, 2: flows that completed on the route, 3: flows started, 4: percentage. */
                ? sprintf( __( 'Highlighted route: %1$s. %2$s of %3$s flow starts completed on this route (%4$s).', 'contact-form-7-multi-step-module' ),
                    $label, number_format_i18n( $counted['completed'] ), number_format_i18n( $group['started'] ), cf7msm_stats_percent( $counted['completed'] / $group['started'] ) )
                /* translators: %s: route, as its forms joined by arrows. */
                : sprintf( __( 'Highlighted route: %s.', 'contact-form-7-multi-step-module' ), $label ),
        );
    }

    // All routes: a card shows its count when one route prefix reaches it.
    foreach ( $nodes as $key => $node ) {
        if ( !$by_index ) {
            continue;
        }
        if ( 1 === count( $prefixes[$key] ) ) {
            $step = $recorded[key( $prefixes[$key] )];
            $nodes[$key]['count'] = $step['count'];
            $nodes[$key]['rate'] = $step['rate'];
        }
        else {
            $nodes[$key]['prompt'] = true;
        }
    }

    if ( $group ) {
        $chart['previous'] = cf7msm_stats_chart_position_nodes( array_values( array_filter( $group['steps'], function( $step ) {
            return !empty( $step['historical'] );
        } ) ) );
    }
    $chart['nodes'] = array_values( $nodes );
    $chart['routes'] = $routes;
    foreach ( $edge_submissions as $edge_key => $submissions ) {
        $chart['edge_counts'][$edge_key] = cf7msm_stats_chart_edge_badge( array_sum( $submissions ) );
    }
    return $chart;
}

/**
 * The completion rate, or with a route selected, the share of the flow's
 * starts that completed on that route.
 */
function cf7msm_stats_chart_pill( $group, $route ) {
    return array(
        'label' => $route ? __( 'Completed on this route', 'contact-form-7-multi-step-module' ) : __( 'Completion rate', 'contact-form-7-multi-step-module' ),
        'value' => cf7msm_stats_percent( ( $route ? $route['completed'] : $group['completed'] ) / $group['started'] ),
    );
}

/**
 * "50.0% conversion", or '' where conversion is not shown.
 */
function cf7msm_stats_conversion_text( $step ) {
    if ( null === $step['conversion'] ) {
        return '';
    }
    /* translators: %s: percentage of flows that successfully submitted this step after submitting the previous one. */
    return sprintf( __( '%s conversion', 'contact-form-7-multi-step-module' ), cf7msm_stats_percent( $step['conversion'] ) );
}

/**
 * Cap each day's completions at its number of starts.
 */
function cf7msm_stats_cohort_completions( $data ) {
    $completed = array();
    foreach ( $data['started'] as $day => $count ) {
        $completed[$day] = min( $count, $data['completed'][$day] ?? 0 );
    }
    return $completed;
}

/**
 * Localized percentage, used for completion and drop-off rates.
 */
function cf7msm_stats_percent( $fraction ) {
    /* translators: %s: a number between 0 and 100. */
    return sprintf( __( '%s%%', 'contact-form-7-multi-step-module' ), number_format_i18n( $fraction * 100, 1 ) );
}

/**
 * Daily series of a metric summed over forms (all forms when null).
 */
function cf7msm_stats_series( $collected, $metric, $form_ids = null ) {
    $series = array_fill( 0, count( $collected['dates'] ), 0 );
    foreach ( $collected['cur'] as $form_id => $metrics ) {
        if ( ( null !== $form_ids && !in_array( $form_id, $form_ids, true ) ) || empty( $metrics[$metric] ) ) {
            continue;
        }
        foreach ( $metrics[$metric] as $i => $count ) {
            $series[$i] += $count;
        }
    }
    return $series;
}

/**
 * Range total of a metric for one form.
 */
function cf7msm_stats_form_total( $collected, $form_id, $metric ) {
    return empty( $collected['cur'][$form_id][$metric] ) ? 0 : array_sum( $collected['cur'][$form_id][$metric] );
}

/* ------------------------------------------------------------------------
 * Charts (inline SVG on the report page; no JavaScript)
 * --------------------------------------------------------------------- */

/**
 * Sparkline: an area for busy series, columns for sparse ones.
 */
function cf7msm_stats_spark( $values, $color, $width = 160, $height = 40, $scale = null ) {
    $max = $scale ?? max( 1, max( $values ) );
    $count = count( $values );
    $svg = '<svg class="cf7msm-st-spark" viewBox="0 0 ' . intval( $width ) . ' ' . intval( $height ) . '" preserveAspectRatio="none" aria-hidden="true" focusable="false">';
    if ( ( null === $scale && $max <= 4 ) || $count < 2 ) {
        $slot = $width / max( 1, $count );
        foreach ( $values as $i => $value ) {
            $bar = $value ? max( 4, $value / $max * ( $height - 2 ) ) : 1;
            $svg .= sprintf( '<rect x="%.2F" y="%.2F" width="%.2F" height="%.2F" rx="1" fill="%s"/>', $i * $slot + 0.5, $height - $bar, max( 1, $slot - 1.5 ), $bar, esc_attr( $value ? $color : '#dcdcde' ) );
        }
        return $svg . '</svg>';
    }
    $points = array();
    foreach ( $values as $i => $value ) {
        $points[] = sprintf( '%.2F,%.2F', $i / ( $count - 1 ) * $width, $height - 2 - $value / $max * ( $height - 6 ) );
    }
    $line = implode( ' ', $points );
    $svg .= '<polygon points="0,' . intval( $height ) . ' ' . $line . ' ' . intval( $width ) . ',' . intval( $height ) . '" fill="' . esc_attr( $color ) . '" fill-opacity="0.12"/>';
    $svg .= '<polyline points="' . $line . '" fill="none" stroke="' . esc_attr( $color ) . '" stroke-width="2" vector-effect="non-scaling-stroke" stroke-linejoin="round"/>';
    return $svg . '</svg>';
}

/**
 * Dashicon for a check level.
 */
function cf7msm_stats_icon( $level ) {
    $icons = array(
        'warning' => 'dashicons-warning',
        'info'    => 'dashicons-info-outline',
        'ok'      => 'dashicons-yes-alt',
        'lock'    => 'dashicons-lock',
    );
    return '<span class="dashicons ' . esc_attr( $icons[$level] ) . ' cf7msm-st-ico-' . esc_attr( $level ) . '" aria-hidden="true"></span>';
}

/**
 * A count, a muted 0, or "—" when the outcome cannot happen on this step.
 */
function cf7msm_stats_num( $value ) {
    if ( null === $value ) {
        return '<span class="cf7msm-st-na" title="' . esc_attr__( 'Cannot happen on this step', 'contact-form-7-multi-step-module' ) . '">—</span>';
    }
    if ( 0 === $value ) {
        return '<span class="cf7msm-st-zero">0</span>';
    }
    return esc_html( number_format_i18n( $value ) );
}

/* ------------------------------------------------------------------------
 * Menu, assets and actions
 * --------------------------------------------------------------------- */

/**
 * Add Contact › Multi-Step Stats after CF7 adds its menu.
 */
function cf7msm_stats_admin_menu() {
    global $admin_page_hooks;
    if ( !defined( 'WPCF7_VERSION' ) ) {
        return;
    }
    // CF7 6.2+ uses a dashboard as its top-level page.
    $parent = isset( $admin_page_hooks['wpcf7-dashboard'] ) ? 'wpcf7-dashboard' : 'wpcf7';
    $hook = add_submenu_page(
        $parent,
        __( 'Multi-Step Stats', 'contact-form-7-multi-step-module' ),
        __( 'Multi-Step Stats', 'contact-form-7-multi-step-module' ),
        'wpcf7_read_contact_forms',
        'cf7msm-stats',
        'cf7msm_stats_render_page'
    );
    if ( $hook ) {
        $GLOBALS['cf7msm_stats_page_hook'] = $hook;
    }
}
add_action( 'admin_menu', 'cf7msm_stats_admin_menu', 20 );

/**
 * Whether the current admin screen is the report page.
 */
function cf7msm_stats_is_report_screen( $hook_suffix = '' ) {
    return !empty( $GLOBALS['cf7msm_stats_page_hook'] ) && $GLOBALS['cf7msm_stats_page_hook'] === $hook_suffix;
}

/**
 * Styles for the report page and the dashboard widget.
 */
function cf7msm_stats_enqueue( $hook_suffix ) {
    $is_report = cf7msm_stats_is_report_screen( $hook_suffix );
    if ( $is_report || 'toplevel_page_wpcf7-dashboard' === $hook_suffix ) {
        cf7msm_enqueue_admin_panel_style();
    }
}
add_action( 'admin_enqueue_scripts', 'cf7msm_stats_enqueue' );

/**
 * Send the user back to the report after an admin-post action.
 */
function cf7msm_stats_redirect( $message, $fragment = '' ) {
    $view = array();
    parse_str( (string) wp_parse_url( (string) wp_get_referer(), PHP_URL_QUERY ), $view );
    $args = array_filter( array(
        'flow'  => absint( $view['flow'] ?? 0 ),
        'range' => absint( $view['range'] ?? 0 ),
    ) );
    wp_safe_redirect( cf7msm_stats_url( $args + array( 'cf7msm_message' => $message ), $fragment ) );
    exit;
}

/**
 * Save the Record stats setting.
 */
function cf7msm_stats_save_settings() {
    if ( !current_user_can( 'wpcf7_edit_contact_forms' ) ) {
        wp_die( esc_html__( 'Sorry, you are not allowed to change these settings.', 'contact-form-7-multi-step-module' ), 403 );
    }
    check_admin_referer( 'cf7msm-stats-settings' );
    update_option( 'cf7msm_stats_enabled', empty( $_POST['cf7msm_stats_enabled'] ) ? '0' : '1' );
    cf7msm_stats_redirect( 'saved', 'settings' );
}
add_action( 'admin_post_cf7msm_stats_settings', 'cf7msm_stats_save_settings' );

/**
 * Delete every count, after the confirmation step.
 */
function cf7msm_stats_handle_reset() {
    if ( !current_user_can( 'wpcf7_edit_contact_forms' ) ) {
        wp_die( esc_html__( 'Sorry, you are not allowed to reset stats.', 'contact-form-7-multi-step-module' ), 403 );
    }
    check_admin_referer( 'cf7msm-stats-reset' );
    cf7msm_stats_redirect( cf7msm_stats_reset() ? 'reset' : 'reset_failed' );
}
add_action( 'admin_post_cf7msm_stats_reset', 'cf7msm_stats_handle_reset' );

/**
 * Run the Health checks again.
 */
function cf7msm_stats_check_again() {
    if ( !current_user_can( 'wpcf7_read_contact_forms' ) ) {
        wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'contact-form-7-multi-step-module' ), 403 );
    }
    check_admin_referer( 'cf7msm-stats-check' );
    cf7msm_stats_clear_config_cache();
    delete_transient( 'cf7msm_stats_rest' );
    cf7msm_stats_redirect( 'checked', 'health' );
}
add_action( 'admin_post_cf7msm_stats_check', 'cf7msm_stats_check_again' );

/* ------------------------------------------------------------------------
 * Report page
 * --------------------------------------------------------------------- */

/**
 * Print Contact › Multi-Step Stats.
 */
function cf7msm_stats_render_page() {
    if ( !current_user_can( 'wpcf7_read_contact_forms' ) ) {
        return;
    }
    $days = cf7msm_stats_current_range();
    $enabled = cf7msm_stats_enabled();
    $pro = cf7msm_stats_is_pro();
    $flows = cf7msm_stats_flows();
    $collected = cf7msm_stats_collect( $days );

    // phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only view options.
    $flow_id = isset( $_GET['flow'] ) ? absint( $_GET['flow'] ) : 0;
    $message = isset( $_GET['cf7msm_message'] ) ? sanitize_key( $_GET['cf7msm_message'] ) : '';
    $confirm_reset = isset( $_GET['cf7msm_confirm'] ) && 'reset' === $_GET['cf7msm_confirm'];
    // phpcs:enable WordPress.Security.NonceVerification.Recommended
    $options = array();
    foreach ( $flows['flows'] as $id => $config ) {
        $options[$id] = cf7msm_stats_form_title( $id );
    }
    if ( $enabled && $collected['ok'] ) {
        foreach ( $collected['funnel'] + $collected['prev_funnel'] as $id => $data ) {
            $options[$id] = $options[$id] ?? cf7msm_stats_form_title( $id );
        }
    }
    uasort( $options, 'strnatcasecmp' );
    if ( !isset( $options[$flow_id] ) ) {
        // Show the busiest flow first, or favor a configured flow with submissions
        // when funnel recording has yet to capture a start.
        $best = array( -1, -1, false );
        foreach ( $options as $id => $title ) {
            $config = $flows['flows'][$id] ?? null;
            $submissions = 0;
            foreach ( array_diff( array_keys( $config['steps'] ?? array() ), $flows['shared'] ) as $step_id ) {
                $submissions += array_sum( array_map( 'array_sum', $collected['cur'][$step_id] ?? array() ) );
            }
            $score = array(
                array_sum( $collected['funnel'][$id]['started'] ?? array() ),
                $submissions,
                null !== $config,
            );
            if ( $score > $best ) {
                $best = $score;
                $flow_id = $id;
            }
        }
    }

    $steps = $flows['flows'][$flow_id]['steps'] ?? array();
    asort( $steps );
    $view_args = array_filter( array( 'flow' => $flow_id, 'range' => $days ) );
    $form_ids = array_values( array_diff( array_keys( $steps ), $flows['shared'] ) );
    $totals = array();
    foreach ( array( 'accepted', 'validation_failed', 'mail_failed', 'missing_progress', 'unverified' ) as $metric ) {
        $totals[$metric] = array_sum( cf7msm_stats_series( $collected, $metric, $form_ids ) );
    }
    $funnel = $flow_id && $enabled && $collected['ok'] ? ( cf7msm_stats_funnel_groups( $flows, $collected, $flow_id )[0] ?? null ) : null;
    $trend = $funnel ? cf7msm_stats_completion_trend( $collected, $funnel ) : null;
    $routes = $flows['flows'][$flow_id]['routes'] ?? array();
    $show_funnel = $enabled && $collected['ok'] && 1 === count( $routes );
    $chart = !$show_funnel && $flow_id && $enabled && $collected['ok'] ? cf7msm_stats_flow_chart( $flows, $flow_id, $funnel ) : null;
    $show_diagram = $show_funnel || $chart;
    $show_submissions = $enabled && $collected['ok'] && $steps && ( array_sum( $totals ) > 0 || $funnel );
    $cookie_log = array();
    if ( !$pro && $flow_id ) {
        foreach ( cf7msm_cookie_usage_log() as $id => $entries ) {
            foreach ( $entries as $entry ) {
                if ( $flow_id === cf7msm_cookie_entry_flow( $flows, $id, $entry ) ) {
                    $cookie_log[$id][] = $entry;
                }
            }
        }
    }
    // Health counts every step of the flow, shared ones included; without a
    // flow's steps (or a flow), every form and cookie log, as the widget does.
    $health = cf7msm_stats_health( 30 === $days ? $collected : cf7msm_stats_collect( 30 ), true,
        $steps ? array_keys( $steps ) : null, $flow_id ? $cookie_log : null );
    ?>
    <div class="wrap cf7msm-stats">
        <?php cf7msm_stats_render_header(); ?>
        <hr class="wp-header-end">
        <?php cf7msm_stats_render_messages( $message ); ?>
        <?php if ( !$enabled ) : ?>
        <div class="cf7msm-st-notice is-off">
            <?php echo cf7msm_stats_icon( 'info' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped markup. ?>
            <p><strong><?php esc_html_e( 'Stats are off.', 'contact-form-7-multi-step-module' ); ?></strong> <?php esc_html_e( 'Nothing is being counted. Health checks that read your form setup keep working.', 'contact-form-7-multi-step-module' ); ?></p>
        </div>
        <?php endif; ?>

        <?php cf7msm_stats_render_controls( $options, $flow_id, $days ); ?>

        <?php if ( !$pro ) : ?>
        <div class="cf7msm-st-grid">
            <div class="cf7msm-st-card cf7msm-st-span-8" id="cookie-size">
                <div class="cf7msm-st-card-h"><h2><span class="dashicons dashicons-database" aria-hidden="true"></span><?php esc_html_e( 'Latest Submission Sizes', 'contact-form-7-multi-step-module' ); ?></h2></div>
                <?php cf7msm_cookie_usage_render( 0, $cookie_log ); ?>
            </div>
            <?php cf7msm_stats_render_upgrade(); ?>
        </div>
        <?php endif; ?>

        <?php if ( $funnel ) : ?>
        <div class="cf7msm-st-grid cf7msm-st-kpis">
            <?php
            cf7msm_stats_render_kpi( 'completions', 'dashicons-yes-alt', __( 'Completions', 'contact-form-7-multi-step-module' ), $funnel['completed'],
                __( 'Flows that successfully submitted the final step', 'contact-form-7-multi-step-module' ) );
            cf7msm_stats_render_kpi( 'flow_starts', 'dashicons-controls-play', __( 'Flow starts', 'contact-form-7-multi-step-module' ), $funnel['started'],
                __( 'Flows that successfully submitted the first step', 'contact-form-7-multi-step-module' ) );
            cf7msm_stats_render_kpi( 'completion_rate', 'cf7msm-st-bullseye', __( 'Completion rate', 'contact-form-7-multi-step-module' ),
                cf7msm_stats_percent( $funnel['completed'] / $funnel['started'] ),
                cf7msm_stats_completed_text( $funnel ) );
            ?>
        </div>
        <?php endif; ?>
        <?php if ( $show_diagram ) : ?>
        <section id="funnels" aria-labelledby="<?php echo $show_funnel ? 'cf7msm-funnels-title' : 'cf7msm-flow-chart-title'; ?>">
            <div class="cf7msm-st-grid">
                <?php if ( $show_funnel ) {
                    cf7msm_stats_render_funnel( $flow_id, $routes[0], $funnel, $days );
                }
                else {
                    cf7msm_stats_render_flow_chart( $chart, $funnel, $days );
                } ?>
            </div>
            <?php if ( $funnel && ( $funnel['biggest'] || $trend ) ) :
                $span = $funnel['biggest'] && $trend ? 'cf7msm-st-span-6' : 'cf7msm-st-span-12'; ?>
            <div class="cf7msm-st-grid">
                <?php if ( $funnel['biggest'] ) {
                    cf7msm_stats_render_dropoff( $funnel['biggest'], count( $funnel['routes'] ) > 1, $span );
                }
                if ( $trend ) {
                    cf7msm_stats_render_trend( $trend, $days, $span );
                } ?>
            </div>
            <?php endif; ?>
        </section>
        <?php endif; ?>

        <?php if ( $show_submissions ) : ?>
        <div class="cf7msm-st-grid">
            <?php if ( !$funnel && !$show_diagram ) : ?>
            <p class="cf7msm-st-card-d cf7msm-st-span-12"><?php esc_html_e( 'Funnel counts appear after a visitor completes the first step with funnel recording active.', 'contact-form-7-multi-step-module' ); ?></p>
            <?php endif; ?>
            <?php cf7msm_stats_render_table( $flows, $collected, $flow_id, $steps ); ?>
        </div>
        <?php elseif ( $enabled && ( !$show_diagram || $funnel ) ) : // The diagram shows the no-starts message. ?>
        <div class="cf7msm-st-grid">
            <div class="cf7msm-st-card cf7msm-st-span-12 cf7msm-st-empty">
                <span class="dashicons dashicons-chart-bar" aria-hidden="true"></span>
                <?php if ( !$collected['ok'] ) : ?>
                <h2><?php esc_html_e( 'Submission counts are unavailable', 'contact-form-7-multi-step-module' ); ?></h2>
                <?php elseif ( $flow_id && !$steps ) : ?>
                <h2><?php esc_html_e( 'The submission breakdown requires a current flow configuration.', 'contact-form-7-multi-step-module' ); ?></h2>
                <?php elseif ( !$flow_id ) : ?>
                <h2><?php esc_html_e( 'No multi-step flows found.', 'contact-form-7-multi-step-module' ); ?></h2>
                <?php else : ?>
                <h2><?php
                    /* translators: %d: number of days. */
                    echo esc_html( sprintf( _n( 'No multi-step submissions in the last %d day.', 'No multi-step submissions in the last %d days.', $days, 'contact-form-7-multi-step-module' ), $days ) );
                ?></h2>
                <p><?php esc_html_e( 'Counts appear here once visitors submit a step. Health checks your setup in the meantime.', 'contact-form-7-multi-step-module' ); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="cf7msm-st-grid">
            <?php cf7msm_stats_render_glossary( $show_submissions, $funnel, $totals['unverified'], $chart ); ?>
            <?php cf7msm_stats_render_health( $health ); ?>
            <?php cf7msm_stats_render_settings( $enabled, $confirm_reset, $view_args ); ?>
            <section class="cf7msm-st-card cf7msm-st-span-12" aria-labelledby="cf7msm-about-title">
                <div class="cf7msm-st-card-h">
                    <h2 id="cf7msm-about-title">
                        <img src="<?php echo esc_url( cf7msm_url( '/resources/plugin-icon.png' ) ); ?>" width="32" height="32" alt="">
                        <?php esc_html_e( 'About this plugin', 'contact-form-7-multi-step-module' ); ?>
                    </h2>
                </div>
                <p><?php esc_html_e( 'I’ve been building and maintaining this plugin since 2013. I’d love to hear what you built and why you chose to split your form into steps. A sentence or two about your experience could help others decide whether a multi-step form is right for their site.', 'contact-form-7-multi-step-module' ); ?></p>
                <a href="https://wordpress.org/support/plugin/contact-form-7-multi-step-module/reviews/"><?php esc_html_e( 'Leave a review on WordPress.org', 'contact-form-7-multi-step-module' ); ?></a>
            </section>
        </div>
    </div>
    <?php
}

/**
 * Report heading.
 */
function cf7msm_stats_render_header() {
    ?>
    <div class="cf7msm-st-head">
        <span class="cf7msm-st-head-icon dashicons dashicons-chart-bar" aria-hidden="true"></span>
        <div>
            <h1><?php esc_html_e( 'Multi-Step Form Analytics', 'contact-form-7-multi-step-module' ); ?></h1>
            <p class="cf7msm-st-sub"><?php esc_html_e( 'Flow chart, conversion and performance for your multi-step forms.', 'contact-form-7-multi-step-module' ); ?></p>
        </div>
    </div>
    <?php
}

/**
 * Flow and date range controls.
 */
function cf7msm_stats_render_controls( $options, $flow_id, $days ) {
    if ( !$options ) {
        return;
    }
    ?>
    <form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>" class="cf7msm-st-controls">
        <input type="hidden" name="page" value="cf7msm-stats">
        <label class="screen-reader-text" for="cf7msm-st-flow"><?php esc_html_e( 'Flow', 'contact-form-7-multi-step-module' ); ?></label>
        <select id="cf7msm-st-flow" name="flow" onchange="this.form.submit()">
            <?php foreach ( $options as $id => $title ) : ?>
            <option value="<?php echo esc_attr( $id ); ?>" <?php selected( $flow_id, $id ); ?>><?php echo esc_html( $title ); ?></option>
            <?php endforeach; ?>
        </select>
        <div class="cf7msm-st-range">
            <span class="dashicons dashicons-calendar-alt" aria-hidden="true"></span>
            <label class="screen-reader-text" for="cf7msm-st-range"><?php esc_html_e( 'Date range', 'contact-form-7-multi-step-module' ); ?></label>
            <select id="cf7msm-st-range" name="range" onchange="this.form.submit()">
                <?php foreach ( cf7msm_stats_ranges() as $range ) : ?>
                <option value="<?php echo esc_attr( $range ); ?>" <?php selected( $days, $range ); ?>><?php
                    /* translators: %d: number of days. */
                    echo esc_html( sprintf( _n( 'Last %d day', 'Last %d days', $range, 'contact-form-7-multi-step-module' ), $range ) );
                ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>
    <?php
}

/**
 * Notices after an admin-post action.
 */
function cf7msm_stats_render_messages( $message ) {
    $messages = array(
        'saved'        => __( 'Settings saved.', 'contact-form-7-multi-step-module' ),
        'reset'        => __( 'Stats reset. Counting starts again from today.', 'contact-form-7-multi-step-module' ),
        'reset_failed' => __( 'Stats could not be reset. Try again.', 'contact-form-7-multi-step-module' ),
        'checked'      => __( 'Health checked again.', 'contact-form-7-multi-step-module' ),
    );
    if ( isset( $messages[$message] ) ) {
        $type = 'reset_failed' === $message ? 'error' : 'success';
        echo '<div class="notice notice-' . esc_attr( $type ) . ' is-dismissible"><p>' . esc_html( $messages[$message] ) . '</p></div>';
    }
}

/**
 * A headline metric for the selected flow.
 */
function cf7msm_stats_render_kpi( $id, $icon, $label, $value, $sub ) {
    ?>
    <div class="cf7msm-st-card cf7msm-st-kpi" data-kpi="<?php echo esc_attr( $id ); ?>">
        <h2 class="cf7msm-st-kpi-label"><span class="dashicons <?php echo esc_attr( $icon ); ?>" aria-hidden="true"></span><?php echo esc_html( $label ); ?></h2>
        <div class="cf7msm-st-kpi-value"><?php echo esc_html( is_string( $value ) ? $value : number_format_i18n( $value ) ); ?></div>
        <p class="cf7msm-st-card-d"><?php echo esc_html( $sub ); ?></p>
    </div>
    <?php
}

function cf7msm_stats_step_label( $position ) {
    /* translators: %s: step number. */
    return sprintf( __( 'Step %s', 'contact-form-7-multi-step-module' ), number_format_i18n( $position ) );
}

function cf7msm_stats_step_count_text( $step ) {
    $count = number_format_i18n( $step['submitted'] );
    if ( $step['last'] ) {
        /* translators: %s: number of flows that completed the last step. */
        return sprintf( __( '%s completed', 'contact-form-7-multi-step-module' ), $count );
    }
    /* translators: %s: number of flows that successfully submitted the step. */
    return sprintf( __( '%s submitted', 'contact-form-7-multi-step-module' ), $count );
}

function cf7msm_stats_completed_text( $group ) {
    /* translators: 1: completed flows, 2: started flows. */
    return sprintf( __( '%1$s of %2$s flows completed', 'contact-form-7-multi-step-module' ),
        number_format_i18n( $group['completed'] ), number_format_i18n( $group['started'] ) );
}

/**
 * Explain what the selected date range can show.
 */
function cf7msm_stats_render_diagram_note( $group, $days, $chart = null ) {
    ?>
    <?php if ( !$group ) : ?>
    <p class="cf7msm-st-card-d cf7msm-st-flow-note"><?php
        /* translators: %d: number of days. */
        echo esc_html( sprintf( _n( 'No flows started in the last %d day. Counts appear after a visitor completes the first step.', 'No flows started in the last %d days. Counts appear after a visitor completes the first step.', $days, 'contact-form-7-multi-step-module' ), $days ) );
    ?></p>
    <?php elseif ( 'observed' === ( $chart['mode'] ?? '' ) && count( $chart['routes'] ) > 1 ) : ?>
    <p class="cf7msm-st-card-d cf7msm-st-flow-note"><?php esc_html_e( 'All routes shows all recorded submissions. Counts for a selected route appear where recorded submissions can be attributed to that route.', 'contact-form-7-multi-step-module' ); ?></p>
    <?php elseif ( 'observed' === ( $chart['mode'] ?? '' ) ) : ?>
    <p class="cf7msm-st-card-d cf7msm-st-flow-note"><?php
        esc_html_e( 'Route counts and step conversion are available for flows recorded on a verified route. The chart shows the forms submitted at each step.', 'contact-form-7-multi-step-module' );
        if ( $chart['edges'] ) {
            echo ' ' . esc_html__( 'Arrows show where the current form settings lead.', 'contact-form-7-multi-step-module' );
        }
    ?></p>
    <?php elseif ( !$chart && '' === $group['path'] ) : ?>
    <p class="cf7msm-st-card-d cf7msm-st-flow-note"><?php esc_html_e( 'Step conversion is available for flows recorded on a verified route.', 'contact-form-7-multi-step-module' ); ?></p>
    <?php elseif ( $group['started'] < $group['total_started'] ) : ?>
    <p class="cf7msm-st-card-d cf7msm-st-flow-note"><?php
        /* translators: %s: number of flows that started with the current step configuration. */
        echo esc_html( sprintf( _n( 'The completion rate and current steps count the %s flow recorded with the current step configuration.', 'The completion rate and current steps count the %s flows recorded with the current step configuration.', $group['started'], 'contact-form-7-multi-step-module' ), number_format_i18n( $group['started'] ) ) );
    ?></p>
    <?php endif; ?>
    <?php
}

/**
 * The tapered funnel for a flow with one configured route.
 */
function cf7msm_stats_render_funnel( $flow_id, $route, $group, $days ) {
    $steps = $group['steps'] ?? array();
    if ( !$group ) {
        foreach ( $route as $index => $form_id ) {
            $steps[] = array(
                'id'         => $form_id,
                'position'   => $index + 1,
                'last'       => $index === count( $route ) - 1,
                'historical' => false,
            );
        }
    }
    $show_arrows = !$group || '' !== $group['path'];
    ?>
    <div class="cf7msm-st-card cf7msm-st-span-12 cf7msm-st-funnel" id="cf7msm-funnel-<?php echo esc_attr( $flow_id ); ?>">
        <div class="cf7msm-st-card-h">
            <div>
                <h2 id="cf7msm-funnels-title"><span class="dashicons dashicons-filter" aria-hidden="true"></span><?php
                    /* translators: %s: flow name. */
                    echo esc_html( sprintf( __( 'Funnel: %s', 'contact-form-7-multi-step-module' ), cf7msm_stats_form_title( $flow_id ) ) );
                ?></h2>
                <p class="cf7msm-st-card-d"><?php esc_html_e( 'Completions are credited to the day each flow started.', 'contact-form-7-multi-step-module' ); ?></p>
            </div>
            <?php if ( $group ) : ?>
            <span class="cf7msm-st-pill"><span class="dashicons cf7msm-st-bullseye" aria-hidden="true"></span><?php esc_html_e( 'Completion rate', 'contact-form-7-multi-step-module' ); ?> <strong><?php echo esc_html( cf7msm_stats_percent( $group['completed'] / $group['started'] ) ); ?></strong></span>
            <?php endif; ?>
        </div>
        <?php cf7msm_stats_render_diagram_note( $group, $days ); ?>
        <ol class="cf7msm-st-funnel-steps">
            <?php foreach ( $steps as $step ) : ?>
            <li data-step="<?php echo esc_attr( $step['id'] ); ?>" data-position="<?php echo esc_attr( $step['position'] ); ?>"<?php echo $step['historical'] ? ' class="is-historical"' : ''; ?>>
                <div class="cf7msm-st-funnel-shape" style="--step-position:<?php echo esc_attr( $step['position'] ); ?>">
                    <div class="cf7msm-st-funnel-label">
                        <span class="cf7msm-st-pos" aria-hidden="true"><?php echo esc_html( number_format_i18n( $step['position'] ) ); ?></span>
                        <span>
                            <strong><?php echo esc_html( cf7msm_stats_step_label( $step['position'] ) ); ?></strong><br>
                            <?php echo cf7msm_stats_form_link( $step['id'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped markup. ?>
                            <?php if ( $step['historical'] ) : ?><br><small><?php esc_html_e( 'Previous step configuration', 'contact-form-7-multi-step-module' ); ?></small><?php endif; ?>
                        </span>
                    </div>
                    <?php if ( $show_arrows && !$step['last'] && !$step['historical'] ) : ?>
                    <span class="cf7msm-st-funnel-arrow dashicons dashicons-arrow-down-alt" aria-hidden="true"></span>
                    <?php endif; ?>
                </div>
                <?php if ( $group ) :
                    $conversion = cf7msm_stats_conversion_text( $step ); ?>
                <div class="cf7msm-st-funnel-result">
                    <strong><span class="dashicons dashicons-<?php echo $step['last'] ? 'yes-alt' : 'groups'; ?>" aria-hidden="true"></span><?php echo esc_html( cf7msm_stats_step_count_text( $step ) ); ?></strong>
                    <?php if ( '' !== $conversion ) : ?>
                    <span class="cf7msm-st-pill"><?php echo esc_html( $conversion ); ?></span>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
    <?php
}

/**
 * The flow chart card. The browser lays out the chart with Dagre
 * (resources/cf7msm-stats-flow.min.js); the text summary stays when the
 * script cannot run.
 */
function cf7msm_stats_render_flow_chart( $chart, $group, $days ) {
    $asset = 'resources/cf7msm-stats-flow.min.js';
    wp_enqueue_script( 'cf7msm-stats-flow', cf7msm_url( $asset ), array(), cf7msm_admin_asset_version( $asset ), true );

    $route_count = count( $chart['routes'] );
    $i18n = array(
        'region'     => __( 'Flow chart', 'contact-form-7-multi-step-module' ),
        'route'      => __( 'Route', 'contact-form-7-multi-step-module' ),
        'allRoutes'  => __( 'All routes', 'contact-form-7-multi-step-module' ),
        'allStatus'  => __( 'Showing all routes. Select a route to highlight its steps and see its counts.', 'contact-form-7-multi-step-module' ),
        'start'      => __( 'Start', 'contact-form-7-multi-step-module' ),
        'final'      => __( 'Final step', 'contact-form-7-multi-step-module' ),
        'notOnRoute' => __( 'Not on this route', 'contact-form-7-multi-step-module' ),
        'prompt'     => __( 'Select a route to see the count', 'contact-form-7-multi-step-module' ),
        'previous'   => __( 'Previous step configuration', 'contact-form-7-multi-step-module' ),
    );
    ?>
    <div class="cf7msm-st-card cf7msm-st-span-12 cf7msm-st-flow" id="cf7msm-flow-<?php echo esc_attr( $chart['flow'] ); ?>" data-mode="<?php echo esc_attr( $chart['mode'] ); ?>">
        <div class="cf7msm-st-card-h">
            <div>
                <h2 id="cf7msm-flow-chart-title"><span class="dashicons dashicons-networking" aria-hidden="true"></span><?php
                    /* translators: %s: flow name. */
                    echo esc_html( sprintf( __( 'Flow: %s', 'contact-form-7-multi-step-module' ), cf7msm_stats_form_title( $chart['flow'] ) ) );
                ?></h2>
                <p class="cf7msm-st-card-d"><?php esc_html_e( 'Completions are credited to the day each flow started.', 'contact-form-7-multi-step-module' ); ?></p>
            </div>
            <?php if ( $chart['pill'] ) : ?>
            <span class="cf7msm-st-pill cf7msm-st-flow-pill"><span class="dashicons cf7msm-st-bullseye" aria-hidden="true"></span><span class="cf7msm-st-pill-label"><?php echo esc_html( $chart['pill']['label'] ); ?></span> <strong><?php echo esc_html( $chart['pill']['value'] ); ?></strong></span>
            <?php endif; ?>
        </div>
        <?php cf7msm_stats_render_diagram_note( $group, $days, $chart ); ?>
        <div class="cf7msm-st-flow-chart" data-cf7msm-flow-chart>
            <script type="application/json"><?php echo wp_json_encode( $chart + array( 'i18n' => $i18n ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?></script>
        </div>
        <div class="cf7msm-st-flow-summary">
            <?php if ( 'observed' === $chart['mode'] ) : ?>
            <?php cf7msm_stats_render_chart_summary( $chart['nodes'] ); ?>
            <?php elseif ( $route_count > 1 ) : ?>
            <p class="cf7msm-st-card-d"><?php
                /* translators: %s: number of routes through the flow. */
                echo esc_html( sprintf( _n( 'This flow has %s route.', 'This flow has %s routes.', $route_count, 'contact-form-7-multi-step-module' ), number_format_i18n( $route_count ) ) );
                if ( $group ) {
                    echo ' ' . esc_html__( 'The route with the most completions is listed first.', 'contact-form-7-multi-step-module' );
                }
            ?></p>
            <?php foreach ( $chart['routes'] as $i => $route ) : ?>
            <section class="cf7msm-st-summary-route" data-route="<?php echo esc_attr( $i + 1 ); ?>">
                <h3><?php
                    /* translators: 1: route number, 2: number of routes through the flow. */
                    echo esc_html( sprintf( __( 'Route %1$s of %2$s', 'contact-form-7-multi-step-module' ), number_format_i18n( $i + 1 ), number_format_i18n( $route_count ) ) );
                    if ( $route['pill'] ) {
                        echo ' · ' . esc_html( $route['pill']['label'] . ' ' . $route['pill']['value'] );
                    }
                ?></h3>
                <?php cf7msm_stats_render_chart_summary( cf7msm_stats_chart_route_nodes( $chart, $route ) ); ?>
            </section>
            <?php endforeach; ?>
            <?php else : ?>
            <?php cf7msm_stats_render_chart_summary( cf7msm_stats_chart_route_nodes( $chart, $chart['routes'][0] ) ); ?>
            <?php endif; ?>
            <?php if ( $chart['previous'] ) : ?>
            <section class="cf7msm-st-summary-previous">
                <h3><?php echo esc_html( $i18n['previous'] ); ?></h3>
                <?php cf7msm_stats_render_chart_summary( $chart['previous'] ); ?>
            </section>
            <?php endif; ?>
        </div>
    </div>
    <?php
}

/**
 * A route's cards with its submission counts and conversion rates.
 */
function cf7msm_stats_chart_route_nodes( $chart, $route ) {
    $nodes = array();
    foreach ( $chart['nodes'] as $node ) {
        if ( isset( $route['steps'][$node['key']] ) ) {
            $nodes[$node['key']] = array_merge( $node, $route['steps'][$node['key']] );
        }
    }
    // Route order, not chart order.
    return array_values( array_replace( array_intersect_key( $route['steps'], $nodes ), $nodes ) );
}

/**
 * Text summary of chart cards: linked form, count and conversion.
 */
function cf7msm_stats_render_chart_summary( $nodes ) {
    ?>
    <ol class="cf7msm-st-summary-steps">
        <?php foreach ( $nodes as $node ) : ?>
        <li data-form="<?php echo esc_attr( $node['form'] ); ?>"<?php echo isset( $node['position'] ) ? ' data-position="' . esc_attr( $node['position'] ) . '"' : ''; ?>>
            <?php echo cf7msm_stats_form_link( $node['form'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped markup. ?>
            <?php if ( '' !== $node['count'] ) : ?>
            <span class="cf7msm-st-summary-count"><?php echo esc_html( $node['count'] ); ?></span>
            <?php endif; ?>
            <?php if ( '' !== $node['rate'] ) : ?>
            <span class="cf7msm-st-summary-rate"><?php echo esc_html( $node['rate'] ); ?></span>
            <?php endif; ?>
        </li>
        <?php endforeach; ?>
    </ol>
    <?php
}

/**
 * The largest loss between two verified steps.
 */
function cf7msm_stats_render_dropoff( $step, $several_routes = false, $span = 'cf7msm-st-span-12' ) {
    ?>
    <section class="cf7msm-st-card <?php echo esc_attr( $span ); ?>" id="cf7msm-dropoff">
        <div class="cf7msm-st-card-h"><h2><span class="dashicons dashicons-chart-line" aria-hidden="true"></span><?php esc_html_e( 'Biggest drop-off', 'contact-form-7-multi-step-module' ); ?></h2></div>
        <div class="cf7msm-st-dropoff">
            <strong><?php
                /* translators: 1: preceding step label, 2: next step label. */
                echo esc_html( sprintf( _x( '%1$s → %2$s', 'funnel step transition', 'contact-form-7-multi-step-module' ), cf7msm_stats_step_label( $step['position'] - 1 ), cf7msm_stats_step_label( $step['position'] ) ) );
            ?></strong>
            <?php if ( $several_routes ) : ?>
            <p class="cf7msm-st-dropoff-forms"><?php
                // Step numbers alone are ambiguous when routes differ.
                /* translators: 1: preceding step label, 2: next step label. */
                echo esc_html( sprintf( _x( '%1$s → %2$s', 'funnel step transition', 'contact-form-7-multi-step-module' ), cf7msm_stats_form_title( $step['from'] ), cf7msm_stats_form_title( $step['id'] ) ) );
            ?></p>
            <?php endif; ?>
            <p class="cf7msm-st-card-d"><?php
                /* translators: 1: number of flows, 2: percentage of flows that successfully submitted the previous step. */
                echo esc_html( sprintf( _n( '%1$s flow (%2$s) didn\'t successfully submit the next step.', '%1$s flows (%2$s) didn\'t successfully submit the next step.', $step['stopped'], 'contact-form-7-multi-step-module' ), number_format_i18n( $step['stopped'] ), cf7msm_stats_percent( $step['loss'] ) ) );
            ?></p>
        </div>
    </section>
    <?php
}

/**
 * Compare completion rates only when both periods have recorded starts.
 */
function cf7msm_stats_completion_trend( $collected, $group ) {
    $previous = $collected['prev_funnel'][$group['id']] ?? array();
    if ( '' !== $group['path'] ) {
        $previous = $previous['paths'][$group['path']] ?? array();
    }
    if ( !$collected['prev_complete'] || empty( $previous['started'] ) ) {
        return null;
    }
    $previous_rate = array_sum( cf7msm_stats_cohort_completions( $previous ) ) / array_sum( $previous['started'] );
    $points = array( 100 * $previous_rate );
    $started = 0;
    $completed = 0;
    foreach ( array_chunk( $collected['dates'], 7 ) as $week ) {
        foreach ( $week as $day ) {
            $started += $group['daily_started'][$day] ?? 0;
            $completed += $group['daily_completed'][$day] ?? 0;
        }
        if ( $started ) {
            $points[] = 100 * $completed / $started;
        }
    }
    return array(
        'previous' => $previous_rate,
        'current'  => $group['completed'] / $group['started'],
        'points'   => $points,
    );
}

function cf7msm_stats_render_trend( $trend, $days, $span = 'cf7msm-st-span-12' ) {
    $change = round( 100 * ( $trend['current'] - $trend['previous'] ), 1 );
    ?>
    <section class="cf7msm-st-card <?php echo esc_attr( $span ); ?>" id="cf7msm-trend">
        <div class="cf7msm-st-card-h">
            <h2><span class="dashicons dashicons-chart-area" aria-hidden="true"></span><?php esc_html_e( 'Trend', 'contact-form-7-multi-step-module' ); ?></h2>
            <?php if ( $change ) : ?>
            <span class="cf7msm-st-delta <?php echo $change > 0 ? 'is-good' : 'is-bad'; ?>"><?php
                /* translators: %s: signed change in completion rate. */
                echo esc_html( sprintf( __( '%s percentage points', 'contact-form-7-multi-step-module' ), ( $change > 0 ? '+' : '−' ) . number_format_i18n( abs( $change ), 1 ) ) );
            ?></span>
            <?php endif; ?>
        </div>
        <p class="cf7msm-st-card-d"><?php esc_html_e( 'See how your completion rate changes over time.', 'contact-form-7-multi-step-module' ); ?></p>
        <div class="cf7msm-st-trend-chart"><?php echo cf7msm_stats_spark( $trend['points'], '#087af5', 320, 80, 100 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from numbers. ?></div>
        <dl class="cf7msm-st-trend-rates">
            <div><dt><?php
                /* translators: %d: number of days. */
                echo esc_html( sprintf( _n( 'Previous %d day', 'Previous %d days', $days, 'contact-form-7-multi-step-module' ), $days ) );
            ?></dt><dd><?php echo esc_html( cf7msm_stats_percent( $trend['previous'] ) ); ?></dd></div>
            <div><dt><?php
                /* translators: %d: number of days. */
                echo esc_html( sprintf( _n( 'Last %d day', 'Last %d days', $days, 'contact-form-7-multi-step-module' ), $days ) );
            ?></dt><dd><?php echo esc_html( cf7msm_stats_percent( $trend['current'] ) ); ?></dd></div>
        </dl>
    </section>
    <?php
}

/**
 * Health card: warnings, then info, then the passed checks.
 */
function cf7msm_stats_render_health( $health ) {
    $warnings = count( $health['warnings'] );
    $minutes = max( 0, (int) floor( ( time() - $health['time'] ) / MINUTE_IN_SECONDS ) );
    ?>
    <div class="cf7msm-st-card cf7msm-st-span-4 cf7msm-st-health" id="health">
        <div class="cf7msm-st-card-h">
            <h2><span class="dashicons dashicons-heart" aria-hidden="true"></span><?php esc_html_e( 'Health', 'contact-form-7-multi-step-module' ); ?></h2>
            <span class="cf7msm-st-card-m"><?php
                echo esc_html( $minutes < 1
                    ? __( 'Checked just now', 'contact-form-7-multi-step-module' )
                    /* translators: %s: time since the check, such as "5 mins". */
                    : sprintf( __( 'Checked %s ago', 'contact-form-7-multi-step-module' ), human_time_diff( $health['time'] ) ) );
            ?> · <a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=cf7msm_stats_check' ), 'cf7msm-stats-check' ) ); ?>"><?php esc_html_e( 'Check again', 'contact-form-7-multi-step-module' ); ?></a></span>
        </div>
        <?php if ( $warnings ) : ?>
        <details class="cf7msm-st-health-details">
            <summary><?php echo cf7msm_stats_icon( 'warning' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped markup. ?><?php
                /* translators: %s: number of checks. */
                echo esc_html( sprintf( _n( '%s check needs attention', '%s checks need attention', $warnings, 'contact-form-7-multi-step-module' ), number_format_i18n( $warnings ) ) );
            ?></summary>
            <?php cf7msm_stats_render_health_checks( $health['warnings'] ); ?>
        </details>
        <?php endif; ?>
        <?php cf7msm_stats_render_health_checks( $health['info'] ); ?>
        <?php if ( $health['passed'] ) : ?>
        <details class="cf7msm-st-health-details">
            <summary><?php echo cf7msm_stats_icon( 'ok' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped markup. ?><?php
                /* translators: %d: number of checks. */
                echo esc_html( sprintf( _n( '%d check passed', '%d checks passed', count( $health['passed'] ), 'contact-form-7-multi-step-module' ), count( $health['passed'] ) ) );
            ?></summary>
            <ul class="cf7msm-st-passed">
                <?php foreach ( $health['passed'] as $passed ) : ?>
                <li><?php echo esc_html( $passed ); ?></li>
                <?php endforeach; ?>
            </ul>
        </details>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Show the details and action links for warnings and notes.
 */
function cf7msm_stats_render_health_checks( $checks ) {
    if ( !$checks ) {
        return;
    }
    ?>
    <ul class="cf7msm-st-checks">
        <?php foreach ( $checks as $check ) : ?>
        <li class="is-<?php echo esc_attr( $check['level'] ); ?>" data-check="<?php echo esc_attr( $check['id'] ); ?>">
            <?php echo cf7msm_stats_icon( $check['level'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped markup. ?>
            <div>
                <strong><?php echo esc_html( $check['title'] ); ?></strong>
                <p><?php echo wp_kses_post( $check['text'] ); ?><?php if ( '' !== $check['link'] ) : ?> <a href="<?php echo esc_url( $check['link'] ); ?>" class="cf7msm-st-more"<?php echo 0 === strpos( $check['link'], admin_url() ) ? '' : ' target="_blank" rel="noopener noreferrer"'; ?>><?php echo esc_html( $check['link_text'] ); ?> →</a><?php endif; ?></p>
            </div>
        </li>
        <?php endforeach; ?>
    </ul>
    <?php
}

/**
 * Submission outcomes for the configured steps of the selected flow.
 */
function cf7msm_stats_render_table( $flows, $collected, $flow_id, $steps ) {
    $max = 1;
    foreach ( array_diff( array_keys( $steps ), $flows['shared'] ) as $form_id ) {
        $max = max( $max, cf7msm_stats_form_total( $collected, $form_id, 'accepted' ) );
    }
    ?>
    <div class="cf7msm-st-card cf7msm-st-span-12 cf7msm-st-flush" id="step-forms">
        <div class="cf7msm-st-card-h cf7msm-st-pad">
            <div>
                <h2><span class="dashicons dashicons-list-view" aria-hidden="true"></span><?php esc_html_e( 'Submissions by step form', 'contact-form-7-multi-step-module' ); ?></h2>
                <p class="cf7msm-st-card-d"><?php esc_html_e( 'Each row counts recorded submissions for a step form.', 'contact-form-7-multi-step-module' ); ?></p>
            </div>
        </div>
        <div class="cf7msm-st-table-wrap">
        <table class="cf7msm-st-table">
            <thead>
                <tr>
                    <th scope="col" class="is-l"><?php esc_html_e( 'Step form', 'contact-form-7-multi-step-module' ); ?></th>
                    <th scope="col" class="cf7msm-st-wbar"><?php esc_html_e( 'Accepted', 'contact-form-7-multi-step-module' ); ?></th>
                    <th scope="col"><?php esc_html_e( 'Failed validation', 'contact-form-7-multi-step-module' ); ?></th>
                    <th scope="col"><?php esc_html_e( 'Mail failed', 'contact-form-7-multi-step-module' ); ?></th>
                    <th scope="col"><?php esc_html_e( 'No saved progress', 'contact-form-7-multi-step-module' ); ?></th>
                    <th scope="col" class="is-l cf7msm-st-trend"><?php esc_html_e( 'Accepted per day', 'contact-form-7-multi-step-module' ); ?></th>
                </tr>
            </thead>
            <tbody data-flow="<?php echo esc_attr( $flow_id ); ?>">
                <?php foreach ( $steps as $form_id => $position ) :
                    $shared = in_array( $form_id, $flows['shared'], true );
                    $config = isset( $flows['forms'][$form_id] ) ? $flows['forms'][$form_id] : null;
                    $accepted = cf7msm_stats_form_total( $collected, $form_id, 'accepted' );
                    $invalid = cf7msm_stats_form_total( $collected, $form_id, 'validation_failed' );
                    $mail = cf7msm_stats_form_total( $collected, $form_id, 'mail_failed' );
                    $missing = cf7msm_stats_form_total( $collected, $form_id, 'missing_progress' );
                    // "—" where an outcome cannot happen.
                    if ( $config && !$config['mail'] && !$mail ) {
                        $mail = null;
                    }
                    if ( $config && $config['first'] && !$missing ) {
                        $missing = null;
                    }
                    $daily = isset( $collected['cur'][$form_id]['accepted'] ) ? $collected['cur'][$form_id]['accepted'] : array_fill( 0, count( $collected['dates'] ), 0 );
                    ?>
                <tr data-form="<?php echo esc_attr( $form_id ); ?>">
                    <th scope="row" class="is-l cf7msm-st-stepcell">
                        <span class="cf7msm-st-pos"><?php echo esc_html( number_format_i18n( $position ) ); ?></span>
                        <?php echo cf7msm_stats_form_link( $form_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped markup. ?>
                        <?php if ( $shared ) : ?>
                        <span class="cf7msm-st-tag" title="<?php esc_attr_e( 'This form is used by multiple flows. Its submission counts are recorded together.', 'contact-form-7-multi-step-module' ); ?>"><?php esc_html_e( 'shared', 'contact-form-7-multi-step-module' ); ?></span>
                        <?php endif; ?>
                    </th>
                    <?php if ( $shared ) : ?>
                    <td colspan="5" class="is-l cf7msm-st-muted"><?php esc_html_e( 'Submission counts are shared across flows.', 'contact-form-7-multi-step-module' ); ?></td>
                    <?php else : ?>
                    <td class="cf7msm-st-wbar"><span class="cf7msm-st-inbar"><span class="cf7msm-st-track" aria-hidden="true"><i style="width:<?php echo esc_attr( round( $accepted / $max * 100, 1 ) ); ?>%"></i></span><?php echo esc_html( number_format_i18n( $accepted ) ); ?></span></td>
                    <td><?php echo cf7msm_stats_num( $invalid ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped markup. ?><?php if ( $invalid ) : ?> <span class="cf7msm-st-muted cf7msm-st-pct"><?php echo esc_html( number_format_i18n( round( $invalid / ( $invalid + $accepted ) * 100 ) ) ); ?>%</span><?php endif; ?></td>
                    <td><?php echo $mail ? '<span class="cf7msm-st-flag is-crit">' . cf7msm_stats_icon( 'warning' ) . esc_html( number_format_i18n( $mail ) ) . '</span>' : cf7msm_stats_num( $mail ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped markup. ?></td>
                    <td><?php echo $missing ? '<span class="cf7msm-st-flag is-warn">' . cf7msm_stats_icon( 'warning' ) . esc_html( number_format_i18n( $missing ) ) . '</span>' : cf7msm_stats_num( $missing ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped markup. ?></td>
                    <td class="is-l cf7msm-st-trend"><?php echo cf7msm_stats_spark( $daily, '#2a78d6', 160, 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from numbers. ?></td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
    <?php
}

/**
 * Privacy summary, Record stats and Reset.
 */
function cf7msm_stats_render_settings( $enabled, $confirm_reset, $view_args ) {
    $can_edit = current_user_can( 'wpcf7_edit_contact_forms' );
    $forced = ( '0' !== (string) get_option( 'cf7msm_stats_enabled', '1' ) ) !== $enabled;
    ?>
    <div class="cf7msm-st-card cf7msm-st-span-8 cf7msm-st-settings" id="settings">
        <div class="cf7msm-st-card-h"><h2><span class="dashicons dashicons-privacy" aria-hidden="true"></span><?php esc_html_e( 'Privacy & settings', 'contact-form-7-multi-step-module' ); ?></h2></div>
        <ul class="cf7msm-st-privacy">
            <li><?php echo cf7msm_stats_icon( 'ok' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped markup. ?><?php esc_html_e( 'Stores daily totals for submissions and flow progress.', 'contact-form-7-multi-step-module' ); ?></li>
            <li><?php echo cf7msm_stats_icon( 'ok' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped markup. ?><?php esc_html_e( 'Uses browser session storage, a session cookie, or the PHP session to remember which steps are already counted until the flow finishes.', 'contact-form-7-multi-step-module' ); ?></li>
            <li><?php echo cf7msm_stats_icon( 'ok' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped markup. ?><?php esc_html_e( 'Never stores answers, email addresses, IP addresses, referrers or browser details.', 'contact-form-7-multi-step-module' ); ?></li>
            <li><?php echo cf7msm_stats_icon( 'ok' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped markup. ?><?php esc_html_e( 'Sends nothing to Freemius or any other service.', 'contact-form-7-multi-step-module' ); ?></li>
            <li><?php echo cf7msm_stats_icon( 'ok' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped markup. ?><?php
                /* translators: %d: number of days. */
                echo esc_html( sprintf( __( 'Deletes totals older than %d days.', 'contact-form-7-multi-step-module' ), cf7msm_stats_retention_days() ) );
            ?></li>
        </ul>
        <?php if ( $confirm_reset && $can_edit ) : ?>
        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="cf7msm-st-confirm">
            <input type="hidden" name="action" value="cf7msm_stats_reset">
            <?php wp_nonce_field( 'cf7msm-stats-reset' ); ?>
            <p><strong><?php esc_html_e( 'Delete all counts?', 'contact-form-7-multi-step-module' ); ?></strong> <?php esc_html_e( 'This cannot be undone. Health checks and cookie sizes are not affected.', 'contact-form-7-multi-step-module' ); ?></p>
            <button type="submit" class="button button-primary cf7msm-st-danger"><?php esc_html_e( 'Reset stats', 'contact-form-7-multi-step-module' ); ?></button>
            <a href="<?php echo esc_url( cf7msm_stats_url( $view_args, 'settings' ) ); ?>" class="button"><?php esc_html_e( 'Cancel', 'contact-form-7-multi-step-module' ); ?></a>
        </form>
        <?php elseif ( $can_edit ) : ?>
        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
            <input type="hidden" name="action" value="cf7msm_stats_settings">
            <?php wp_nonce_field( 'cf7msm-stats-settings' ); ?>
            <label class="cf7msm-st-toggle">
                <input type="checkbox" name="cf7msm_stats_enabled" value="1" class="cf7msm-st-switch" <?php checked( $enabled ); ?> <?php disabled( $forced ); ?>>
                <span><strong><?php esc_html_e( 'Record stats', 'contact-form-7-multi-step-module' ); ?></strong>
                <span class="cf7msm-st-toggle-d"><?php
                    echo esc_html( $forced
                        ? __( 'Set by the cf7msm_stats_enabled filter on this site.', 'contact-form-7-multi-step-module' )
                        : __( 'Turn off to stop counting. Health checks that read your form setup keep working.', 'contact-form-7-multi-step-module' ) );
                ?></span></span>
            </label>
            <div class="cf7msm-st-settings-f">
                <button type="submit" class="button button-primary" <?php disabled( $forced ); ?>><?php esc_html_e( 'Save', 'contact-form-7-multi-step-module' ); ?></button>
                <a href="<?php echo esc_url( cf7msm_stats_url( $view_args + array( 'cf7msm_confirm' => 'reset' ), 'settings' ) ); ?>" class="cf7msm-st-reset"><?php esc_html_e( 'Reset stats…', 'contact-form-7-multi-step-module' ); ?></a>
            </div>
        </form>
        <?php else : ?>
        <p class="cf7msm-st-toggle-d"><?php echo esc_html( $enabled ? __( 'Stats are on.', 'contact-form-7-multi-step-module' ) : __( 'Stats are off.', 'contact-form-7-multi-step-module' ) ); ?></p>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Explain the counts in the selected report.
 */
function cf7msm_stats_render_glossary( $show_submissions, $funnel, $unverified, $chart = null ) {
    if ( !$show_submissions && !$funnel ) {
        return;
    }

    $terms = array();
    if ( $show_submissions ) {
        $terms = array(
            array( __( 'Accepted', 'contact-form-7-multi-step-module' ), __( 'Each successful step submission counts, including resubmissions. The chart shows these counts by day.', 'contact-form-7-multi-step-module' ) ),
            array( __( 'Failed validation', 'contact-form-7-multi-step-module' ), __( 'Contact Form 7 rejected the step during validation or because required acceptance was missing. The percentage uses accepted submissions plus validation failures as its total.', 'contact-form-7-multi-step-module' ) ),
            array( __( 'Mail failed', 'contact-form-7-multi-step-module' ), __( 'Contact Form 7 tried to send email for the step and sending failed.', 'contact-form-7-multi-step-module' ) ),
            array( __( 'No saved progress', 'contact-form-7-multi-step-module' ), __( 'A later step was rejected because progress from earlier steps could not be verified.', 'contact-form-7-multi-step-module' ) ),
        );
    }
    if ( $funnel ) {
        $terms[] = array( __( 'Flow starts', 'contact-form-7-multi-step-module' ), __( 'The first successful submission of the first step counts once per active flow.', 'contact-form-7-multi-step-module' ) );
        $terms[] = array( __( 'Completions', 'contact-form-7-multi-step-module' ), __( 'A successful final step counts toward the day the flow started.', 'contact-form-7-multi-step-module' ) );
        $terms[] = array( __( 'Completion rate', 'contact-form-7-multi-step-module' ), __( 'The percentage of started flows that successfully submitted the final step.', 'contact-form-7-multi-step-module' ) );
        $terms[] = array( __( 'Submitted', 'contact-form-7-multi-step-module' ), $chart
            ? __( 'In the flow chart, each step counts once per flow after Contact Form 7 accepts the submission.', 'contact-form-7-multi-step-module' )
            : __( 'In the funnel, each step counts once per flow after Contact Form 7 accepts the submission.', 'contact-form-7-multi-step-module' ) );
        if ( '' !== $funnel['path'] ) {
            $terms[] = array( __( 'Conversion', 'contact-form-7-multi-step-module' ), __( 'The percentage of flows that submitted the previous step and then this one. It appears only where the previous step leads to one next step, because flows that take another branch are not a loss.', 'contact-form-7-multi-step-module' ) );
        }
        if ( 'verified' === ( $chart['mode'] ?? '' ) && count( $chart['routes'] ?? array() ) > 1 ) {
            $terms[] = array( __( 'Route', 'contact-form-7-multi-step-module' ), __( 'One way through the flow, following the next-step URLs from the first step to a final step. Select a route to highlight it in the chart and see its counts. A form reached by more than one route shows its count once a route is selected, because one flow can go back and submit both branches.', 'contact-form-7-multi-step-module' ) );
        }
    }
    ?>
    <div class="cf7msm-st-card cf7msm-st-span-12" id="glossary">
        <div class="cf7msm-st-card-h"><h2><span class="dashicons dashicons-info-outline" aria-hidden="true"></span><?php esc_html_e( 'What these counts mean', 'contact-form-7-multi-step-module' ); ?></h2></div>
        <dl class="cf7msm-st-glossary">
            <?php foreach ( $terms as $term ) : ?>
            <div><dt><?php echo esc_html( $term[0] ); ?></dt><dd><?php echo esc_html( $term[1] ); ?></dd></div>
            <?php endforeach; ?>
        </dl>
        <?php if ( $show_submissions && $unverified ) : ?>
            <p class="cf7msm-st-foot"><?php
                /* translators: %s: number of submissions. */
                echo esc_html( sprintf( _n( '%s rejected submission was excluded because the report could not confirm that the form script ran.', '%s rejected submissions were excluded because the report could not confirm that the form script ran.', $unverified, 'contact-form-7-multi-step-module' ), number_format_i18n( $unverified ) ) );
            ?></p>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Pro upgrade card beside Latest Submission Sizes on the free build.
 */
function cf7msm_stats_render_upgrade() {
    $warning = cf7msm_maybe_display_notice_big_cookie();
    ?>
    <div class="cf7msm-st-card cf7msm-st-span-4 cf7msm-st-pro<?php echo esc_attr( $warning ? ' is-warning' : '' ); ?>" id="pro-upgrade">
        <div class="cf7msm-st-card-h">
            <h2><span class="dashicons <?php echo esc_attr( $warning ? 'dashicons-warning' : 'dashicons-star-filled' ); ?>" aria-hidden="true"></span><?php
                echo esc_html( $warning
                    ? __( 'Potential data loss detected', 'contact-form-7-multi-step-module' )
                    : __( 'Upgrade to Pro', 'contact-form-7-multi-step-module' ) );
            ?></h2>
        </div>
        <?php if ( $warning ) : ?>
        <p><?php esc_html_e( 'Some submissions came close to or exceeded the 4 KB cookie limit. You may not have all the data sent by your visitors.', 'contact-form-7-multi-step-module' ); ?></p>
        <div class="cf7msm-st-pro-callout">
            <span class="cf7msm-st-pro-bolt" aria-hidden="true"></span>
            <p><?php echo wp_kses( __( '<strong>Upgrade to Pro</strong> to save up to 5 MB of form progress (≈ 1,280× more storage).', 'contact-form-7-multi-step-module' ), array( 'strong' => array() ) ); ?></p>
        </div>
        <?php else : ?>
        <ul class="cf7msm-st-pro-benefits">
            <li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e( 'Save up to 5 MB of form progress', 'contact-form-7-multi-step-module' ); ?></li>
            <li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e( 'Accept file uploads on any step', 'contact-form-7-multi-step-module' ); ?></li>
            <li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e( 'Skip steps with the Conditional Fields plugin', 'contact-form-7-multi-step-module' ); ?></li>
            <li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e( 'View up to 180 days of stats', 'contact-form-7-multi-step-module' ); ?></li>
        </ul>
        <?php endif; ?>
        <div class="cf7msm-st-pro-actions">
            <a href="<?php echo esc_url( cf7msm_fs()->get_upgrade_url() ); ?>" class="button button-primary">
                <?php if ( $warning ) : ?><span class="cf7msm-st-pro-crown" aria-hidden="true"></span><?php endif; ?>
                <?php esc_html_e( 'Upgrade to Pro', 'contact-form-7-multi-step-module' ); ?>
            </a>
            <?php if ( $warning ) : ?>
            <a href="<?php echo esc_url( CF7MSM_LEARN_MORE_URL ); ?>">
                <?php esc_html_e( 'Learn more', 'contact-form-7-multi-step-module' ); ?>
                <span class="dashicons dashicons-arrow-right-alt2" aria-hidden="true"></span>
            </a>
            <?php endif; ?>
        </div>
    </div>
    <?php
}

/* ------------------------------------------------------------------------
 * Dashboard widget
 * --------------------------------------------------------------------- */

/**
 * Add the Multi-Step Forms widget to the CF7 dashboard (CF7 6.2+). CF7 moves
 * third-party widgets after its own, so it starts below At a Glance.
 */
function cf7msm_stats_dashboard_setup() {
    wp_add_dashboard_widget(
        'cf7msm_overview',
        __( 'Multi-Step Forms', 'contact-form-7-multi-step-module' ),
        'cf7msm_stats_render_widget',
        null,
        null,
        'normal'
    );
}
add_action( 'wpcf7_dashboard_setup', 'cf7msm_stats_dashboard_setup' );

/**
 * Warnings and one line per flow. No charts: CF7 filters dashboard HTML and
 * strips inline SVG.
 */
function cf7msm_stats_render_widget() {
    $enabled = cf7msm_stats_enabled();
    $flows = cf7msm_stats_flows();
    $collected = cf7msm_stats_collect( 30 );
    // Do not slow the dashboard with a loopback request; use a cached result.
    $health = cf7msm_stats_health( $collected, false );
    $warnings = $health['warnings'];
    $groups = $enabled && $collected['ok'] ? cf7msm_stats_funnel_groups( $flows, $collected ) : array();
    $has_counts = false;
    $form_ids = array_values( array_diff( array_keys( $flows['placed'] ), $flows['shared'] ) );
    foreach ( array( 'accepted', 'missing_progress', 'mail_failed', 'validation_failed' ) as $metric ) {
        $has_counts = $has_counts || array_sum( cf7msm_stats_series( $collected, $metric, $form_ids ) ) > 0;
    }
    ?>
    <div class="cf7msm-ov">
        <?php if ( $warnings ) : ?>
        <ul class="cf7msm-ov-warn">
            <?php foreach ( array_slice( $warnings, 0, 3 ) as $check ) : ?>
            <li data-check="<?php echo esc_attr( $check['id'] ); ?>"><span class="dashicons dashicons-warning" aria-hidden="true"></span><span class="cf7msm-ov-warn-t"><?php echo esc_html( $check['title'] ); ?></span><a href="<?php echo esc_url( $check['widget_link'] ); ?>"><?php
                echo esc_html( '' !== $check['link_text'] ? $check['link_text'] : __( 'Details', 'contact-form-7-multi-step-module' ) );
            ?> →</a></li>
            <?php endforeach; ?>
            <?php if ( count( $warnings ) > 3 ) : ?>
            <li class="is-more"><a href="<?php echo esc_url( cf7msm_stats_url( array(), 'health' ) ); ?>"><?php
                /* translators: %d: number of other items. */
                echo esc_html( sprintf( __( 'and %d more', 'contact-form-7-multi-step-module' ), count( $warnings ) - 3 ) );
            ?></a></li>
            <?php endif; ?>
        </ul>
        <?php endif; ?>

        <?php if ( !$enabled ) : ?>
        <p class="cf7msm-ov-empty"><?php esc_html_e( 'Stats are off.', 'contact-form-7-multi-step-module' ); ?></p>
        <?php elseif ( $collected['ok'] && !$groups ) : ?>
            <?php if ( $has_counts ) : ?>
        <p class="cf7msm-ov-empty"><a href="<?php echo esc_url( cf7msm_stats_url( array(), 'step-forms' ) ); ?>"><?php esc_html_e( 'Submissions by step form', 'contact-form-7-multi-step-module' ); ?></a></p>
            <?php else : ?>
        <p class="cf7msm-ov-empty"><?php esc_html_e( 'No multi-step submissions in the last 30 days.', 'contact-form-7-multi-step-module' ); ?></p>
            <?php endif; ?>
        <?php elseif ( $groups ) : ?>
        <table class="cf7msm-ov-table">
            <thead><tr>
                <th scope="col"><?php esc_html_e( 'Flow', 'contact-form-7-multi-step-module' ); ?></th>
                <th scope="col" class="num"><?php esc_html_e( 'Started', 'contact-form-7-multi-step-module' ); ?></th>
                <th scope="col" class="num"><?php esc_html_e( 'Completed', 'contact-form-7-multi-step-module' ); ?></th>
                <th scope="col"><?php esc_html_e( 'Biggest drop-off', 'contact-form-7-multi-step-module' ); ?></th>
            </tr></thead>
            <tbody>
                <?php foreach ( array_slice( $groups, 0, 5 ) as $group ) : ?>
                <tr>
                    <th scope="row"><a href="<?php echo esc_url( cf7msm_stats_url( array( 'flow' => $group['id'] ) ) ); ?>"><?php echo esc_html( $group['title'] ); ?></a> <span class="cf7msm-ov-muted"><?php
                        // The longest configured route, or the configured step forms when
                        // the routes are unknown; positions seen for a flow no longer configured.
                        $config = $flows['flows'][$group['id']] ?? null;
                        if ( !empty( $config['routes'] ) ) {
                            $step_count = max( array_map( 'count', $config['routes'] ) );
                        }
                        else {
                            $step_count = $config ? count( $config['steps'] ) : count( array_unique( array_column( $group['steps'], 'position' ) ) );
                        }
                        /* translators: %d: number of steps. */
                        echo esc_html( sprintf( _n( '%d step', '%d steps', $step_count, 'contact-form-7-multi-step-module' ), $step_count ) );
                    ?></span></th>
                    <td class="num" data-label="<?php esc_attr_e( 'Started', 'contact-form-7-multi-step-module' ); ?>"><?php echo esc_html( number_format_i18n( $group['started'] ) ); ?></td>
                    <td class="num" data-label="<?php esc_attr_e( 'Completed', 'contact-form-7-multi-step-module' ); ?>"><?php
                        /* translators: 1: number of completed flows, 2: completion rate. */
                        echo esc_html( sprintf( __( '%1$s (%2$s)', 'contact-form-7-multi-step-module' ), number_format_i18n( $group['completed'] ), cf7msm_stats_percent( $group['completed'] / $group['started'] ) ) );
                    ?></td>
                    <td data-label="<?php esc_attr_e( 'Biggest drop-off', 'contact-form-7-multi-step-module' ); ?>"><?php
                        $drop = $group['biggest'];
                        if ( $drop ) {
                            /* translators: 1: percentage of flows that stopped, 2: title of the step they did not reach. */
                            echo esc_html( sprintf( __( '%1$s before %2$s', 'contact-form-7-multi-step-module' ), cf7msm_stats_percent( $drop['loss'] ), cf7msm_stats_form_title( $drop['id'] ) ) );
                        }
                        else {
                            echo '—';
                        }
                    ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if ( count( $groups ) > 5 ) : ?>
                <tr class="is-more"><td colspan="4"><a href="<?php echo esc_url( cf7msm_stats_url() ); ?>"><?php
                    /* translators: %d: number of other flows. */
                    echo esc_html( sprintf( _n( 'and %d more flow', 'and %d more flows', count( $groups ) - 5, 'contact-form-7-multi-step-module' ), count( $groups ) - 5 ) );
                ?></a></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php endif; ?>
        <div class="cf7msm-ov-foot">
            <span><?php esc_html_e( 'Last 30 days · grouped by start date', 'contact-form-7-multi-step-module' ); ?></span>
            <a href="<?php echo esc_url( cf7msm_stats_url() ); ?>" class="cf7msm-ov-report"><?php esc_html_e( 'Full report', 'contact-form-7-multi-step-module' ); ?> →</a>
        </div>
    </div>
    <?php
}
