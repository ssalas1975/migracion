<?php
/**
 * Sign-in clients
 *
 * @package Eventin
 */

namespace Eventin\Mcp\Oauth;

use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * Apps that may ask to connect: a published identity (an https client id that
 * points at the app's own description) or an app that registered itself here.
 */
class OauthClients {

    const PREFIX    = OauthHost::PREFIX . 'client_';
    const CACHE     = OauthHost::PREFIX . 'cimd_';
    const MAX_BYTES = 10240;

    // Registration is open to anyone, as the protocol needs, so each address gets an
    // hourly budget and a registration stays small.
    const BUDGET        = 20;
    const MAX_REDIRECTS = 10; // Gemini registers 6.
    const MAX_URI       = 500;
    const MAX_NAME      = 100;
    const UNUSED_DAYS   = 7;

    /**
     * Register an app that has no published identity.
     *
     * @param   array $meta  client_name, redirect_uris.
     *
     * @return  array|WP_Error  The saved client, or invalid_redirect_uri.
     */
    public static function register( array $meta ) {
        if ( ! self::within_budget( 'register' ) ) {
            return new WP_Error( 'temporarily_unavailable', __( 'Too many apps were registered from this address. Try again in an hour.', 'wp-event-solution' ) );
        }

        $redirects = array_values( array_filter( (array) ( $meta['redirect_uris'] ?? array() ), 'is_string' ) );
        if ( ! $redirects || count( $redirects ) > self::MAX_REDIRECTS ) {
            /* translators: %d: most redirect URIs allowed */
            return new WP_Error( 'invalid_redirect_uri', sprintf( __( 'Send 1 to %d redirect URIs.', 'wp-event-solution' ), self::MAX_REDIRECTS ) );
        }

        foreach ( $redirects as $uri ) {
            if ( strlen( $uri ) > self::MAX_URI || ! self::safe_redirect( $uri ) ) {
                return new WP_Error( 'invalid_redirect_uri', __( 'A redirect URI must use https, an app\'s own scheme, or http on this computer.', 'wp-event-solution' ) );
            }
        }

        $client = array(
            'client_id'     => bin2hex( random_bytes( 16 ) ),
            'client_name'   => mb_substr( sanitize_text_field( (string) ( $meta['client_name'] ?? '' ) ), 0, self::MAX_NAME ),
            'redirect_uris' => $redirects,
            'created'       => time(),
        );
        add_option( self::PREFIX . $client['client_id'], wp_json_encode( $client ), '', false );

        return $client;
    }

    /**
     * Remove registrations older than a week that no connection uses. Runs after the
     * daily token cleanup, so ended connections are gone first.
     *
     * @return  void
     */
    public static function cleanup() {
        global $wpdb;

        $used = OauthTokens::client_ids();
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Lists this module's own rows, which no API indexes.
        $rows = $wpdb->get_results( $wpdb->prepare( "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( self::PREFIX ) . '%' ) );

        foreach ( $rows as $row ) {
            $client = json_decode( $row->option_value, true );
            if ( is_array( $client ) && ( $client['created'] ?? 0 ) < time() - self::UNUSED_DAYS * DAY_IN_SECONDS && ! in_array( $client['client_id'] ?? '', $used, true ) ) {
                delete_option( $row->option_name );
            }
        }
    }

    /**
     * Find an app by its client id.
     *
     * @param   string $id  Client id.
     *
     * @return  array|WP_Error  client_id, client_name, redirect_uris.
     */
    public static function find( string $id ) {
        if ( 0 === strpos( $id, 'https://' ) ) {
            return self::published( $id );
        }

        $client = json_decode( (string) get_option( self::PREFIX . sanitize_key( $id ), '' ), true );

        return is_array( $client ) ? $client : new WP_Error( 'invalid_client', __( 'This app is not known to the site.', 'wp-event-solution' ) );
    }

    /**
     * Read a published identity, kept a day so sign-in does not wait on the network.
     *
     * @param   string $url  Client id, which is the document's URL.
     *
     * @return  array|WP_Error
     */
    private static function published( string $url ) {
        $key    = self::CACHE . md5( $url );
        $cached = get_transient( $key );
        if ( is_array( $cached ) ) {
            return $cached;
        }
        if ( ! self::within_budget( 'fetch' ) ) {
            return new WP_Error( 'invalid_client', __( 'Too many app identities were read from this address. Try again in an hour.', 'wp-event-solution' ) );
        }

        $response = wp_safe_remote_get(
            $url,
            array(
                'timeout'             => 5,
                'redirection'         => 0,
                'limit_response_size' => self::MAX_BYTES,
            )
        );
        $doc      = json_decode( (string) wp_remote_retrieve_body( $response ), true );

        if ( 200 !== (int) wp_remote_retrieve_response_code( $response ) || ! is_array( $doc ) || ( $doc['client_id'] ?? '' ) !== $url || empty( $doc['redirect_uris'] ) || count( (array) $doc['redirect_uris'] ) > self::MAX_REDIRECTS ) {
            return new WP_Error( 'invalid_client', __( 'The app\'s published identity could not be read.', 'wp-event-solution' ) );
        }

        // Anyone can publish a document, so it gets the rules register() applies.
        $client = array(
            'client_id'     => $url,
            'client_name'   => mb_substr( sanitize_text_field( (string) ( $doc['client_name'] ?? wp_parse_url( $url, PHP_URL_HOST ) ) ), 0, self::MAX_NAME ),
            'redirect_uris' => array_values(
                array_filter(
                    (array) $doc['redirect_uris'],
                    function ( $uri ) {
                        return is_string( $uri ) && strlen( $uri ) <= self::MAX_URI && self::safe_redirect( $uri );
                    }
                )
            ),
        );
        set_transient( $key, $client, DAY_IN_SECONDS );

        return $client;
    }

    /**
     * Count one more request from this address, and say whether it is within the hourly
     * budget. Two requests at the same moment may both pass, which is enough to stop a flood.
     *
     * @param   string $kind  What is counted.
     *
     * @return  bool
     */
    private static function within_budget( string $kind ): bool {
        $address = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) );
        // One IPv6 home or server gets a whole /64, so count the /64, not each address.
        $packed = filter_var( $address, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6 ) ? inet_pton( $address ) : false;
        if ( false !== $packed ) {
            $address = bin2hex( substr( $packed, 0, 8 ) );
        }

        // Each address has its own budget, and the whole site has a larger one, so many
        // addresses cannot fill the database with app records either.
        $keys = array(
            OauthHost::PREFIX . 'budget_' . md5( $kind . '|' . $address ) => self::BUDGET,
            OauthHost::PREFIX . 'budget_' . md5( $kind . '|site' )        => self::BUDGET * 10,
        );
        foreach ( $keys as $key => $limit ) {
            if ( (int) get_transient( $key ) >= $limit ) {
                return false;
            }
        }
        foreach ( array_keys( $keys ) as $key ) {
            set_transient( $key, (int) get_transient( $key ) + 1, HOUR_IN_SECONDS );
        }

        return true;
    }

    /**
     * Whether a redirect is safe to send a code to. Desktop apps may use their own scheme,
     * such as cursor://, as RFC 8252 allows: PKCE keeps a stolen code useless.
     *
     * @param   string $uri  Redirect URI.
     *
     * @return  bool
     */
    public static function safe_redirect( string $uri ): bool {
        $parts = wp_parse_url( $uri );
        if ( empty( $parts['scheme'] ) || empty( $parts['host'] ) || ! empty( $parts['fragment'] ) ) {
            return false;
        }

        $scheme = strtolower( $parts['scheme'] );
        if ( 'http' === $scheme ) {
            return in_array( $parts['host'], array( 'localhost', '127.0.0.1', '[::1]' ), true );
        }

        return ! in_array( $scheme, array( 'javascript', 'data', 'file', 'vbscript', 'blob', 'about', 'ftp', 'ws' ), true );
    }

    /**
     * Whether a redirect is one the app registered. On this computer's http address the
     * port may differ, as RFC 8252 7.3 allows: a desktop app (Codex) registers no port
     * and picks a free one at sign-in. PKCE keeps a code caught on another port useless.
     *
     * @param   array  $client  From find().
     * @param   string $uri     Redirect URI asked for.
     *
     * @return  bool
     */
    public static function redirect_matches( array $client, string $uri ): bool {
        if ( in_array( $uri, $client['redirect_uris'], true ) ) {
            return true;
        }

        $asked = wp_parse_url( $uri );
        if ( ! is_array( $asked ) || 'http' !== strtolower( $asked['scheme'] ?? '' ) || ! in_array( $asked['host'] ?? '', array( 'localhost', '127.0.0.1', '[::1]' ), true ) ) {
            return false;
        }

        foreach ( $client['redirect_uris'] as $registered ) {
            $parts = wp_parse_url( $registered );
            if ( is_array( $parts ) && self::without_port( $parts ) === self::without_port( $asked ) ) {
                return true;
            }
        }

        return false;
    }

    /**
     * A parsed URI written back without its port.
     *
     * @param   array $parts  From wp_parse_url().
     *
     * @return  string
     */
    private static function without_port( array $parts ): string {
        $query = isset( $parts['query'] ) ? '?' . $parts['query'] : '';

        return strtolower( $parts['scheme'] ?? '' ) . '://' . ( $parts['host'] ?? '' ) . ( $parts['path'] ?? '' ) . $query;
    }
}
