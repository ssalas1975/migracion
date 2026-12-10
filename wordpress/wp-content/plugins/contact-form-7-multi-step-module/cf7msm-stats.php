<?php
/**
 * Multi-Step Stats: table, settings, recording, queries, pruning, uninstall.
 *
 * Loaded in every build. Stats record daily submission and funnel totals:
 * no submitted values, IP addresses, referrers, user agents
 * or flow ids, and nothing is sent to Freemius or any other service.
 *
 * The core connects to this module through the `cf7msm_missing_progress`
 * action (fired by cf7msm_set_step()); everything else uses CF7's own hooks.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'CF7MSM_STATS_DB_VERSION', '1' );
// Bump when the shape of the cached flows (cf7msm_stats_build_flows()) changes.
define( 'CF7MSM_STATS_FLOWS_VERSION', 4 );
// A flow with more routes than this gets no route counts.
define( 'CF7MSM_STATS_MAX_ROUTES', 20 );

/**
 * Stats table name.
 */
function cf7msm_stats_table() {
    global $wpdb;
    return $wpdb->prefix . 'cf7msm_stats';
}

/**
 * Whether stats are recorded. The Record stats setting defaults to on; the
 * `cf7msm_stats_enabled` filter can force it either way.
 */
function cf7msm_stats_enabled() {
    $enabled = '0' !== (string) get_option( 'cf7msm_stats_enabled', '1' );
    return (bool) apply_filters( 'cf7msm_stats_enabled', $enabled );
}

/**
 * Days of rows to keep.
 */
function cf7msm_stats_retention_days() {
    $days = (int) apply_filters( 'cf7msm_stats_retention_days', 180 );
    return $days > 0 ? $days : 180;
}

/**
 * Today's date in the site timezone.
 *
 * @param int $days_ago Days before today.
 * @return string Y-m-d
 */
function cf7msm_stats_day( $days_ago = 0 ) {
    $date = new DateTimeImmutable( 'now', wp_timezone() );
    if ( $days_ago > 0 ) {
        $date = $date->modify( '-' . intval( $days_ago ) . ' days' );
    }
    return $date->format( 'Y-m-d' );
}

/**
 * Earliest day that can still be compared. An empty date means no history has
 * been pruned, and null means coverage could not be checked.
 */
function cf7msm_stats_retained_since() {
    $since = get_option( 'cf7msm_stats_retained_since' );
    if ( false !== $since ) {
        return $since;
    }

    // Older versions did not track pruning. A surviving submission or start
    // establishes coverage from that day. Later steps can backfill older dates.
    global $wpdb;
    $table = cf7msm_stats_table();
    $suppress = $wpdb->suppress_errors( true );
    try {
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Plugin table.
        $day = $wpdb->get_var( "SELECT day FROM {$table} WHERE flow_form = 0 OR metric = 'started' ORDER BY day LIMIT 1" );
        return '' === $wpdb->last_error ? ( $day ?? cf7msm_stats_day() ) : null;
    } catch ( \Throwable $error ) {
        return null;
    } finally {
        $wpdb->suppress_errors( $suppress );
    }
}

/**
 * Start the next fully recorded period tomorrow. Today may be incomplete
 * even if recording was paused and resumed on the same day.
 */
function cf7msm_stats_restart_coverage() {
    $tomorrow = new DateTimeImmutable( 'tomorrow', wp_timezone() );
    update_option( 'cf7msm_stats_since', $tomorrow->format( 'Y-m-d' ), false );
    update_option( 'cf7msm_stats_funnel_generation', wp_generate_uuid4(), false );
}

/**
 * Track when the stored Record stats setting is turned back on.
 */
function cf7msm_stats_recording_option_updated( $old_value, $new_value ) {
    if ( '0' === (string) $old_value && '0' !== (string) $new_value ) {
        cf7msm_stats_restart_coverage();
    }
}
add_action( 'update_option_cf7msm_stats_enabled', 'cf7msm_stats_recording_option_updated', 10, 2 );

/**
 * Removing an off setting also restores the default (on).
 */
function cf7msm_stats_recording_option_deleting( $option ) {
    if ( 'cf7msm_stats_enabled' === $option && '0' === (string) get_option( $option ) ) {
        cf7msm_stats_restart_coverage();
    }
}
add_action( 'delete_option', 'cf7msm_stats_recording_option_deleting' );

/**
 * Whether the stats table exists.
 */
function cf7msm_stats_table_exists() {
    global $wpdb;
    $table = cf7msm_stats_table();
    $suppress = $wpdb->suppress_errors( true );
    try {
        $found = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) );
    } catch ( \Throwable $error ) {
        $found = null;
    }
    $wpdb->suppress_errors( $suppress );
    return $found === $table;
}

/**
 * Create or upgrade the table when the stored version is behind. Activation
 * hooks do not run on plugin updates, so this runs on admin_init and before
 * the first write of a request.
 *
 * @return bool Whether the table is ready.
 */
function cf7msm_stats_maybe_install() {
    // Per table, so a request that switches sites checks each one.
    static $ready = array();
    $table = cf7msm_stats_table();
    if ( isset( $ready[$table] ) ) {
        return $ready[$table];
    }
    if ( CF7MSM_STATS_DB_VERSION === get_option( 'cf7msm_stats_db_version' ) ) {
        $ready[$table] = true;
        return true;
    }
    // Without CREATE privileges, retry at most once an hour.
    if ( get_transient( 'cf7msm_stats_install_failed' ) ) {
        $ready[$table] = false;
        return false;
    }
    $ready[$table] = cf7msm_stats_install();
    return $ready[$table];
}

/**
 * Create the table with dbDelta().
 *
 * @return bool Whether the table exists afterwards.
 */
function cf7msm_stats_install() {
    global $wpdb;
    $table = cf7msm_stats_table();
    $charset_collate = $wpdb->get_charset_collate();

    $existing_table = cf7msm_stats_table_exists();
    if ( !$existing_table ) {
        // Invalidate progress from the lost table before a new one can accept writes.
        update_option( 'cf7msm_stats_funnel_generation', wp_generate_uuid4(), false );
    }

    // dbDelta() needs two spaces after PRIMARY KEY and one field per line.
    $sql = "CREATE TABLE {$table} (
  day date NOT NULL,
  flow_form bigint(20) unsigned NOT NULL DEFAULT 0,
  form_id bigint(20) unsigned NOT NULL,
  metric varchar(32) NOT NULL,
  bucket smallint(6) NOT NULL DEFAULT 0,
  detail varchar(100) NOT NULL DEFAULT '',
  count int(10) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY  (day,flow_form,form_id,metric,bucket,detail),
  KEY flow_day (flow_form,day)
) {$charset_collate};";

    $suppress = $wpdb->suppress_errors( true );
    try {
        if ( !function_exists( 'dbDelta' ) ) {
            require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        }
        dbDelta( $sql );
    } catch ( \Throwable $error ) {
        // Reported by the Health check below.
    }
    $wpdb->suppress_errors( $suppress );

    if ( !cf7msm_stats_table_exists() ) {
        set_transient( 'cf7msm_stats_install_failed', 1, HOUR_IN_SECONDS );
        return false;
    }

    delete_transient( 'cf7msm_stats_install_failed' );
    update_option( 'cf7msm_stats_db_version', CF7MSM_STATS_DB_VERSION );
    $since = get_option( 'cf7msm_stats_since', '' );
    if ( !$existing_table || !$since ) {
        update_option( 'cf7msm_stats_since', max( $since, cf7msm_stats_day() ), false );
    }
    if ( !$existing_table ) {
        update_option( 'cf7msm_stats_retained_since', '', false );
    }

    // The Cookie Size dashboard widget was replaced; forget where it rendered.
    delete_metadata( 'user', 0, $wpdb->get_blog_prefix() . 'cf7msm_dashboard_widget_available', '', true );
    delete_metadata( 'user', 0, 'cf7msm_dashboard_widget_available', '', true );

    return true;
}

/**
 * Check the table on admin requests and keep the daily prune scheduled.
 */
function cf7msm_stats_admin_init() {
    cf7msm_stats_maybe_install();
    cf7msm_stats_schedule_prune();
}
add_action( 'admin_init', 'cf7msm_stats_admin_init' );

/**
 * Add one to a daily count. A stats failure never affects a submission:
 * database errors are suppressed (so nothing is printed into CF7's JSON
 * response) and any exception is caught.
 *
 * @param int    $form_id   Step form id.
 * @param string $metric    Metric name.
 * @param int    $bucket    Metric-specific bucket.
 * @param string $detail    Metric-specific detail, such as a field name.
 * @param int    $flow_form First-step form id for funnel metrics; 0 otherwise.
 * @return bool Whether the count was written.
 */
function cf7msm_stats_record( $form_id, $metric, $bucket = 0, $detail = '', $flow_form = 0 ) {
    $form_id = absint( $form_id );
    if ( !$form_id || '' === (string) $metric ) {
        return false;
    }

    return cf7msm_stats_increment( cf7msm_stats_day(), absint( $flow_form ), $form_id, array(
        array( substr( sanitize_key( $metric ), 0, 32 ), intval( $bucket ), substr( (string) $detail, 0, 100 ) ),
    ) );
}

/**
 * Increment related metrics together so a failed write cannot leave a partial step.
 */
function cf7msm_stats_increment( $day, $flow_form, $form_id, $metrics ) {
    global $wpdb;
    $written = false;
    $suppress = $wpdb->suppress_errors( true );
    try {
        if ( cf7msm_stats_enabled() && cf7msm_stats_maybe_install() ) {
            $table = cf7msm_stats_table();
            $values = array();
            $args = array();
            foreach ( $metrics as list( $metric, $bucket, $detail ) ) {
                $values[] = '(%s, %d, %d, %s, %d, %s, 1)';
                array_push( $args, $day, $flow_form, $form_id, $metric, $bucket, $detail );
            }
            $placeholders = implode( ', ', $values );
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Atomic increment on the plugin's own table.
            $written = false !== $wpdb->query( $wpdb->prepare(
                "INSERT INTO {$table} (day, flow_form, form_id, metric, bucket, detail, count) VALUES {$placeholders} ON DUPLICATE KEY UPDATE count = count + 1",
                $args
            ) );
        }
    } catch ( \Throwable $error ) {
        $written = false;
    }
    $wpdb->suppress_errors( $suppress );
    return $written;
}

/**
 * Whether a contact form is a step of a multi-step flow (either tag format).
 */
function cf7msm_stats_is_step_form( $contact_form ) {
    if ( !is_object( $contact_form ) || !method_exists( $contact_form, 'scan_form_tags' ) ) {
        return false;
    }
    $tags = $contact_form->scan_form_tags( array( 'type' => array( 'multistep' ) ) );
    if ( !empty( $tags ) ) {
        return true;
    }
    return '' !== cf7msm_get_saved_legacy_step( $contact_form );
}

/**
 * Whether the submission carries the browser marker that cf7msm.js adds to
 * every CF7 form. CF7 ignores posted keys starting with "_", so it never
 * reaches mail or saved data.
 */
function cf7msm_stats_has_browser_marker() {
    // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Only reads a constant marker; CF7 verifies the submission.
    return isset( $_POST['_cf7msm_js'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['_cf7msm_js'] ) );
}

/**
 * Remember, for this request, that the submission was rejected for missing
 * progress, so it is counted as that instead of as failed validation.
 *
 * @param bool|null $set True to set the flag; omit to read it.
 */
function cf7msm_stats_missing_progress_flag( $set = null ) {
    static $flag = false;
    if ( null !== $set ) {
        $flag = (bool) $set;
    }
    return $flag;
}

/**
 * Fired by cf7msm_set_step() when a later step arrives without saved progress.
 */
function cf7msm_stats_on_missing_progress() {
    cf7msm_stats_missing_progress_flag( true );
}
add_action( 'cf7msm_missing_progress', 'cf7msm_stats_on_missing_progress' );

/**
 * Sign the browser's progress without storing any per-attempt data on the site.
 * Rotating the site generation invalidates progress across a reset, pause,
 * or table recreation.
 */
function cf7msm_stats_funnel_signature( $state ) {
    $generation = get_option( 'cf7msm_stats_funnel_generation', '' );
    return hash_hmac( 'sha256', wp_json_encode( array( get_current_blog_id(), $generation, $state ) ), wp_salt( 'auth' ) );
}

/**
 * The `detail` of a step row: the flow's signature at the start and the
 * forms submitted so far, so each route through a branching flow can be
 * counted on its own.
 *
 * @param string $signature Signature of the flow's routes (cf7msm_stats_flow_signature()).
 * @param int[]  $form_ids  Forms submitted so far, in order.
 */
function cf7msm_stats_route_key( $signature, $form_ids ) {
    return $signature . ':' . cf7msm_stats_route_prefix_hash( $form_ids );
}

function cf7msm_stats_route_prefix_hash( $form_ids ) {
    return substr( hash( 'sha256', implode( ',', $form_ids ) ), 0, 32 );
}

/**
 * Whether the forms submitted so far start a route the visitor left by
 * going back, whose steps were counted already.
 *
 * @param int[][] $left     Routes left by going back (`v` in the progress).
 * @param int[]   $form_ids Forms submitted so far, in order.
 */
function cf7msm_stats_left_route( $left, $form_ids ) {
    foreach ( $left as $route ) {
        if ( array_slice( $route, 0, count( $form_ids ) ) === $form_ids ) {
            return true;
        }
    }
    return false;
}

/**
 * Record the first acceptance of each step against the flow's start day.
 * Only accepted browser submissions can start or advance a funnel.
 */
function cf7msm_stats_record_funnel( $form_id ) {
    // Pro's AJAX submissions must use the same tab-local storage as its answers.
    $tab_local = cf7msm_fs()->is__premium_only() && defined( 'REST_REQUEST' ) && REST_REQUEST;
    if ( !cf7msm_stats_enabled() ) {
        if ( !$tab_local ) {
            cf7msm_remove( 'cf7msm_flow_stats' );
        }
        return;
    }
    if ( !cf7msm_stats_has_browser_marker() ) {
        return;
    }

    $posted_data = WPCF7_Submission::get_instance()->get_posted_data();
    $options = cf7msm_normalize_multistep_options( $posted_data['cf7msm_options'] ?? null );
    $first = !empty( $options['first_step'] );
    $last = !empty( $options['last_step'] );
    if ( null === $options && preg_match( '/^(\d+)-(\d+)$/', $posted_data['cf7msm-step'] ?? '', $matches ) ) {
        $first = 1 === (int) $matches[1];
        $last = (int) $matches[1] === (int) $matches[2];
    }

    $today = cf7msm_stats_day();
    if ( $tab_local ) {
        // phpcs:ignore WordPress.Security.NonceVerification.Missing -- CF7 handles the submission; only signed progress is accepted.
        $token = $_POST['_cf7msm_flow_stats'] ?? '';
        $state = is_string( $token ) ? json_decode( sanitize_text_field( wp_unslash( $token ) ), true ) : null;
    }
    else {
        $state = cf7msm_get( 'cf7msm_flow_stats', array() );
    }
    $signature = $state['h'] ?? '';
    if ( is_array( $state ) ) {
        unset( $state['h'] );
    }
    $has_state = is_string( $signature ) && '' !== $signature
        && hash_equals( cf7msm_stats_funnel_signature( $state ), $signature )
        && $state['d'] >= cf7msm_stats_day( cf7msm_stats_retention_days() );
    $started = $first && ( !$has_state || $state['f'] !== $form_id );
    if ( $started ) {
        $flows = cf7msm_stats_flows( false );
        // Keep the original site date even if the timezone changes mid-flow.
        $state = array(
            'f' => $form_id,
            'd' => $today,
            's' => array(),
            'p' => cf7msm_stats_flow_signature( $flows, $form_id ),
        );
    }
    elseif ( !$has_state ) {
        // Includes flows started before funnel tracking was introduced.
        return;
    }

    if ( !$first && !$tab_local ) {
        // Another tab may have replaced the shared progress with a different
        // flow, whose funnel must not get this step. When a save cleared the
        // flows, build them here rather than stop tracking flows in progress
        // until cron rebuilds them (skipping only this step would shift the
        // positions of the later ones).
        $flows = cf7msm_stats_flows( false );
        if ( !isset( $flows['flows'][$state['f']]['steps'][$form_id] ) ) {
            return;
        }
    }

    $path = $state['p'] ?? '';
    $metrics = array();
    if ( $started ) {
        $metrics[] = array( 'started', 0, $path );
    }
    // `s` is the route so far. Each route prefix counts once per flow, so
    // going back and forth does not count again, and a visitor who goes
    // back and takes another branch is counted on that route from there.
    $left = $state['v'] ?? array();
    $position = array_search( $form_id, $state['s'], true );
    $moved = false;
    if ( false === $position ) {
        $state['s'][] = $form_id;
        $moved = true;
        if ( !cf7msm_stats_left_route( $left, $state['s'] ) ) {
            $metrics[] = array( 'step', count( $state['s'] ), '' !== $path ? cf7msm_stats_route_key( $path, $state['s'] ) : '' );
        }
    }
    elseif ( $position < count( $state['s'] ) - 1 ) {
        // Back to an earlier step: the next steps follow from here.
        if ( !cf7msm_stats_left_route( $left, $state['s'] ) ) {
            $state['v'][] = $state['s'];
        }
        $state['s'] = array_slice( $state['s'], 0, $position + 1 );
        $moved = true;
    }
    if ( $last ) {
        $metrics[] = array( 'completed', 0, $path );
    }
    if ( ( $metrics && !cf7msm_stats_increment( $state['d'], $state['f'], $form_id, $metrics ) ) || $last ) {
        return;
    }

    $state['h'] = cf7msm_stats_funnel_signature( $state );
    if ( $tab_local ) {
        add_filter( 'wpcf7_feedback_response', static function( $response ) use ( $state ) {
            $response['cf7msm_flow_stats'] = wp_json_encode( $state );
            return $response;
        } );
    }
    elseif ( $metrics || $moved ) {
        cf7msm_set( 'cf7msm_flow_stats', $state );
    }
}

/**
 * Count an accepted step. Runs before cf7msm_mail_sent() (priority 10), which
 * removes the flow state and, without AJAX, redirects and exits before
 * wpcf7_submit fires. CF7 fires wpcf7_mail_sent on steps that skip mail too.
 */
function cf7msm_stats_mail_sent( $contact_form ) {
    try {
        if ( cf7msm_stats_is_step_form( $contact_form ) ) {
            $form_id = (int) $contact_form->id();
            cf7msm_stats_record( $form_id, 'accepted' );
            cf7msm_stats_record_funnel( $form_id );
        }
    } catch ( \Throwable $error ) {
        // Never affect the submission.
    }
}
add_action( 'wpcf7_mail_sent', 'cf7msm_stats_mail_sent', 5 );

/**
 * Count the other outcomes of a step submission.
 *
 * Rejections count only submissions sent by a browser that ran cf7msm.js;
 * the rest are kept apart as `unverified` (bucket 1: failed validation,
 * 2: missing progress), so bots posting to a step form do not raise warnings.
 */
function cf7msm_stats_submit( $contact_form, $result ) {
    try {
        $status = is_array( $result ) && isset( $result['status'] ) ? $result['status'] : '';
        if ( !in_array( $status, array( 'validation_failed', 'acceptance_missing', 'mail_failed', 'aborted', 'spam' ), true ) ) {
            return;
        }
        if ( !cf7msm_stats_is_step_form( $contact_form ) ) {
            return;
        }
        $form_id = $contact_form->id();
        switch ( $status ) {
            case 'validation_failed':
            case 'acceptance_missing':
                $missing = cf7msm_stats_missing_progress_flag();
                if ( cf7msm_stats_has_browser_marker() ) {
                    cf7msm_stats_record( $form_id, $missing ? 'missing_progress' : 'validation_failed' );
                }
                else {
                    cf7msm_stats_record( $form_id, 'unverified', $missing ? 2 : 1 );
                }
                break;
            default:
                cf7msm_stats_record( $form_id, $status );
                break;
        }
    } catch ( \Throwable $error ) {
        // Never affect the submission.
    }
}
add_action( 'wpcf7_submit', 'cf7msm_stats_submit', 5, 2 );

/**
 * Daily rows for the range and the period before it, including the flow
 * signature and route key in funnel rows. Each page queries once per range.
 *
 * @param int $days Range in days.
 * @return array {
 *     @type bool  $ok   Whether the query succeeded.
 *     @type array $rows List of { day, flow_form, form_id, metric, bucket, detail, count }.
 * }
 */
function cf7msm_stats_query( $days ) {
    $days = max( 1, absint( $days ) );

    /**
     * Short-circuit the query, for example with fixed demo data.
     *
     * @param array|null $data Null to run the query, or { ok, rows } as returned below.
     * @param int        $days Range in days.
     */
    $pre = apply_filters( 'cf7msm_stats_pre_query', null, $days );
    if ( is_array( $pre ) && isset( $pre['rows'] ) ) {
        return $pre;
    }

    global $wpdb;
    $table = cf7msm_stats_table();
    $since = cf7msm_stats_day( 2 * $days - 1 );
    $data = array( 'ok' => false, 'rows' => array() );
    $suppress = $wpdb->suppress_errors( true );
    try {
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Plugin table.
        $rows = $wpdb->get_results( $wpdb->prepare(
            "SELECT day, flow_form, form_id, metric, bucket, detail, count FROM {$table} WHERE day >= %s",
            $since
        ), ARRAY_A );
        if ( '' === $wpdb->last_error && is_array( $rows ) ) {
            $data['ok'] = true;
            foreach ( $rows as $row ) {
                $data['rows'][] = array(
                    'day'       => (string) $row['day'],
                    'flow_form' => (int) $row['flow_form'],
                    'form_id'   => (int) $row['form_id'],
                    'metric'    => (string) $row['metric'],
                    'bucket'    => (int) $row['bucket'],
                    'detail'    => (string) $row['detail'],
                    'count'     => (int) $row['count'],
                );
            }
        }
    } catch ( \Throwable $error ) {
        $data['ok'] = false;
    }
    $wpdb->suppress_errors( $suppress );

    return $data;
}

/**
 * Delete every row and start counting again from today.
 *
 * @return bool Whether the rows were deleted.
 */
function cf7msm_stats_reset() {
    global $wpdb;
    $table = cf7msm_stats_table();
    $deleted = false;
    $suppress = $wpdb->suppress_errors( true );
    try {
        if ( cf7msm_stats_table_exists() ) {
            // DELETE rather than TRUNCATE, which needs the DROP privilege.
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Plugin table.
            $deleted = false !== $wpdb->query( "DELETE FROM {$table}" );
        }
    } catch ( \Throwable $error ) {
        $deleted = false;
    }
    $wpdb->suppress_errors( $suppress );
    if ( $deleted ) {
        update_option( 'cf7msm_stats_since', cf7msm_stats_day(), false );
        update_option( 'cf7msm_stats_retained_since', '', false );
        update_option( 'cf7msm_stats_funnel_generation', wp_generate_uuid4(), false );
    }
    return $deleted;
}

/**
 * Delete rows older than the retention period.
 */
function cf7msm_stats_prune() {
    global $wpdb;
    $table = cf7msm_stats_table();
    $suppress = $wpdb->suppress_errors( true );
    try {
        if ( !cf7msm_stats_table_exists() ) {
            return;
        }
        $retained_since = cf7msm_stats_retained_since();
        if ( null === $retained_since ) {
            return;
        }

        $cutoff = cf7msm_stats_day( cf7msm_stats_retention_days() );
        // Save the cutoff before deleting rows. Concurrent prunes can only move it forward.
        $option = 'cf7msm_stats_retained_since';
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Atomically advance the cutoff.
        $saved = $wpdb->query( $wpdb->prepare(
            "INSERT INTO {$wpdb->options} (option_name, option_value, autoload) VALUES (%s, %s, 'no')
             ON DUPLICATE KEY UPDATE option_value = GREATEST(option_value, VALUES(option_value))",
            $option,
            max( $cutoff, $retained_since )
        ) );
        if ( false === $saved ) {
            return;
        }
        wp_cache_delete( $option, 'options' );
        wp_cache_delete( 'notoptions', 'options' );

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Plugin table.
        $wpdb->query( $wpdb->prepare( "DELETE FROM {$table} WHERE day < %s", $cutoff ) );
    } catch ( \Throwable $error ) {
        // Tried again tomorrow.
    } finally {
        $wpdb->suppress_errors( $suppress );
    }
}
add_action( 'cf7msm_prune_stats', 'cf7msm_stats_prune' );

/**
 * Schedule the daily prune.
 */
function cf7msm_stats_schedule_prune() {
    if ( !wp_next_scheduled( 'cf7msm_prune_stats' ) ) {
        wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'cf7msm_prune_stats' );
    }
}

/**
 * Unschedule the daily prune and any pending flows rebuild.
 */
function cf7msm_stats_unschedule_prune() {
    wp_clear_scheduled_hook( 'cf7msm_prune_stats' );
    wp_clear_scheduled_hook( 'cf7msm_stats_rebuild_flows' );
}

/**
 * Remove the table, settings, caches and notice state on uninstall. Runs in
 * every build, like cf7msm_uploads_uninstall().
 */
function cf7msm_stats_uninstall() {
    if ( is_multisite() ) {
        $site_ids = get_sites( array( 'fields' => 'ids', 'number' => 0 ) );
        foreach ( $site_ids as $site_id ) {
            switch_to_blog( $site_id );
            try {
                cf7msm_stats_uninstall_site();
            } finally {
                restore_current_blog();
            }
        }
    } else {
        cf7msm_stats_uninstall_site();
    }

    delete_metadata( 'user', 0, 'cf7msm_stats_notice_dismissed', '', true );
    delete_metadata( 'user', 0, 'cf7msm_dashboard_widget_available', '', true );
}

/**
 * Remove the stats data for the current site.
 */
function cf7msm_stats_uninstall_site() {
    global $wpdb;
    $table = cf7msm_stats_table();
    $suppress = $wpdb->suppress_errors( true );
    try {
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.DirectDatabaseQuery.SchemaChange,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Removing the plugin's own table.
        $wpdb->query( "DROP TABLE IF EXISTS {$table}" );
    } catch ( \Throwable $error ) {
        // Nothing else to do.
    }
    $wpdb->suppress_errors( $suppress );

    cf7msm_stats_unschedule_prune();
    foreach ( array( 'cf7msm_stats_db_version', 'cf7msm_stats_enabled', 'cf7msm_stats_since', 'cf7msm_stats_retained_since', 'cf7msm_stats_funnel_generation' ) as $option ) {
        delete_option( $option );
    }
    foreach ( array( 'cf7msm_stats_install_failed', 'cf7msm_stats_flows', 'cf7msm_stats_rest' ) as $transient ) {
        delete_transient( $transient );
    }
    delete_metadata( 'user', 0, $wpdb->get_blog_prefix() . 'cf7msm_dashboard_widget_available', '', true );
}

/**
 * Suggested text for the site's privacy policy (Settings › Privacy › guide).
 */
function cf7msm_stats_privacy_policy_content() {
    if ( !function_exists( 'wp_add_privacy_policy_content' ) ) {
        return;
    }
    $content = '<p class="privacy-policy-tutorial">'
        . esc_html__( 'Multi-Step Stats counts form submissions and flow progress on this site. The database stores daily totals. The plugin sends nothing to the plugin author or any other service. Recording can be turned off under Contact › Multi-Step Stats › Privacy & settings.', 'contact-form-7-multi-step-module' )
        . '</p>'
        . '<p>'
        . esc_html__( 'While you fill out a multi-step form, we remember the start date and the steps you already submitted, so resubmitting a step does not count twice in the funnel. This progress is kept in browser session storage, a session cookie, or the PHP session, and is cleared when you finish. Stats contain no submitted answers, visitor identifiers, IP addresses, referrers or browser details.', 'contact-form-7-multi-step-module' )
        . '</p>';
    wp_add_privacy_policy_content(
        __( 'Webheadcoder Multi-Step Forms for Contact Form 7', 'contact-form-7-multi-step-module' ),
        wp_kses_post( $content )
    );
}
add_action( 'admin_init', 'cf7msm_stats_privacy_policy_content' );
