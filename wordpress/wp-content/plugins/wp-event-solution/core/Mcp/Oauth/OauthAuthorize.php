<?php
/**
 * Sign-in Allow page
 *
 * @package Eventin
 */

namespace Eventin\Mcp\Oauth;

use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * The page where a logged-in admin or staff member lets an AI app connect.
 *
 * Uses the site's own WordPress login, and lives on a front-end URL so a renamed
 * or hidden wp-admin does not break it.
 */
class OauthAuthorize {

    const QUERY_VAR = OauthHost::SERVER_ID . '-mcp-authorize';
    const NONCE     = OauthHost::PREFIX . 'authorize';
    const FIELDS    = array( 'response_type', 'client_id', 'redirect_uri', 'code_challenge', 'code_challenge_method', 'state', 'scope', 'resource' );

    /**
     * Answer the page: send a visitor to log in, show Allow, or act on the answer.
     *
     * @return  void
     */
    public static function handle() {
        nocache_headers();
        send_frame_options_header();

        // The OAuth request itself is checked by check(); the answer form carries a nonce.
        $posted = isset( $_SERVER['REQUEST_METHOD'] ) && 'POST' === $_SERVER['REQUEST_METHOD'];
        $query  = self::pick( $posted ? wp_unslash( $_POST ) : wp_unslash( $_GET ) ); // phpcs:ignore WordPress.Security.NonceVerification

        if ( ! is_user_logged_in() ) {
            // add_query_arg() does not encode values, so a state or redirect_uri with & or + would arrive broken.
            wp_safe_redirect( wp_login_url( add_query_arg( rawurlencode_deep( array_merge( array( self::QUERY_VAR => 1 ), $query ) ), home_url( '/' ) ) ) );
            exit;
        }

        $user    = get_current_user_id();
        $checked = self::check( $query, $user );
        if ( is_wp_error( $checked ) ) {
            self::page( $checked->get_error_message() );
        }

        if ( $posted ) {
            check_admin_referer( self::NONCE );
            $allow  = 'allow' === sanitize_key( wp_unslash( $_POST['decision'] ?? '' ) );
            $change = ! empty( $_POST['allow_changes'] );

            $back = self::decide( $query, $user, $allow, $change );
            if ( is_wp_error( $back ) ) {
                self::page( $back->get_error_message() );
            }

            // The URI was matched against the app's own list, so leaving the site is safe here.
            wp_redirect( $back ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect
            exit;
        }

        self::page( '', $checked, $query );
    }

    /**
     * Where the browser goes after Allow, as the user should check it. An https app shows
     * its origin; any other scheme shows in full, so x-app://claude.ai/ cannot pass as claude.ai.
     *
     * @param   string $uri  Redirect URI.
     *
     * @return  string
     */
    public static function return_label( string $uri ): string {
        $parts = wp_parse_url( $uri );
        if ( 'https' !== ( $parts['scheme'] ?? '' ) ) {
            return $uri;
        }

        return 'https://' . ( $parts['host'] ?? '' ) . ( isset( $parts['port'] ) ? ':' . $parts['port'] : '' );
    }

    /**
     * Check a sign-in request before showing Allow.
     *
     * @param   array $query  The OAuth request.
     * @param   int   $user   Who is logged in.
     *
     * @return  array|WP_Error  client_name, redirect_uri, scopes; or why it cannot go on.
     */
    public static function check( array $query, int $user ) {
        // First, so a user who may not connect cannot make the site fetch an app's details.
        if ( ! OauthHost::can_connect( $user ) ) {
            /* translators: %s: plugin name */
            return new WP_Error( 'access_denied', sprintf( __( 'Only site admins and event managers can connect AI apps to %s.', 'wp-event-solution' ), OauthHost::name() ) );
        }

        $client = OauthClients::find( (string) ( $query['client_id'] ?? '' ) );
        if ( is_wp_error( $client ) ) {
            return $client;
        }

        // Checked here too, so every kind of client meets the same rules, whatever its list says.
        $redirect = (string) ( $query['redirect_uri'] ?? '' );
        if ( ! OauthClients::redirect_matches( $client, $redirect ) || ! OauthClients::safe_redirect( $redirect ) ) {
            return new WP_Error( 'invalid_redirect_uri', __( 'This app asked to return to an address it did not register.', 'wp-event-solution' ) );
        }

        if ( 'code' !== ( $query['response_type'] ?? '' ) || 'S256' !== ( $query['code_challenge_method'] ?? '' ) || ! preg_match( '/^[A-Za-z0-9_-]{43,128}$/', (string) ( $query['code_challenge'] ?? '' ) ) ) {
            return new WP_Error( 'invalid_request', __( 'This sign-in request is not complete. Try connecting again.', 'wp-event-solution' ) );
        }

        if ( ! empty( $query['resource'] ) && OauthServer::mcp_url() !== $query['resource'] ) {
            /* translators: %s: plugin name */
            return new WP_Error( 'invalid_target', sprintf( __( 'This app asked for an address that is not this site\'s %s MCP URL.', 'wp-event-solution' ), OauthHost::name() ) );
        }

        return array(
            'client_name'  => $client['client_name'] ? $client['client_name'] : wp_parse_url( $query['redirect_uri'], PHP_URL_HOST ),
            'redirect_uri' => $query['redirect_uri'],
            'scopes'       => self::scopes( (string) ( $query['scope'] ?? '' ) ),
        );
    }

    /**
     * Turn the user's answer into the address to send the browser back to.
     *
     * @param   array $query   The OAuth request.
     * @param   int   $user    Who answered.
     * @param   bool  $allow   Whether they allowed.
     * @param   bool  $change  Whether they allowed changes too.
     *
     * @return  string|WP_Error
     */
    public static function decide( array $query, int $user, bool $allow, bool $change ) {
        $checked = self::check( $query, $user );
        if ( is_wp_error( $checked ) ) {
            return $checked;
        }

        $back = array( 'state' => (string) ( $query['state'] ?? '' ) );
        if ( ! $allow ) {
            return add_query_arg( rawurlencode_deep( $back + array( 'error' => 'access_denied' ) ), $checked['redirect_uri'] );
        }

        $scopes = $change ? $checked['scopes'] : array_values( array_diff( $checked['scopes'], array( OauthTokens::WRITE ) ) );
        $code   = OauthTokens::issue_code(
            array(
                'client_id'    => (string) $query['client_id'],
                'client_name'  => $checked['client_name'],
                'user'         => $user,
                'scope'        => implode( ' ', $scopes ),
                'redirect_uri' => $checked['redirect_uri'],
                'challenge'    => (string) $query['code_challenge'],
                'resource'     => OauthServer::mcp_url(),
            )
        );

        return add_query_arg( rawurlencode_deep( $back + array( 'code' => $code ) ), $checked['redirect_uri'] );
    }

    /**
     * Permissions offered. Viewing is always part of a connection; changes only when
     * the user allowing has a tool that makes one.
     *
     * @param   string $asked  Space separated scopes the app asked for. Empty means both.
     *
     * @return  string[]
     */
    private static function scopes( string $asked ): array {
        $asked = array_filter( explode( ' ', $asked ) );

        return ( ( ! $asked || in_array( OauthTokens::WRITE, $asked, true ) ) && '' !== OauthHost::changes_text() )
            ? array( OauthTokens::READ, OauthTokens::WRITE )
            : array( OauthTokens::READ );
    }

    /**
     * Keep only the OAuth fields of a request.
     *
     * @param   array $input  Raw request.
     *
     * @return  array
     */
    public static function pick( array $input ): array {
        // Some apps (Grok) add "?" to our address, which already has a query, so the
        // first field arrives inside ours: "1?response_type=code".
        $ours = (string) ( $input[ self::QUERY_VAR ] ?? '' );
        if ( false !== strpos( $ours, '?' ) ) {
            parse_str( substr( $ours, strpos( $ours, '?' ) + 1 ), $first );
            $input += $first;
        }

        $query = array();
        foreach ( self::FIELDS as $name ) {
            if ( isset( $input[ $name ] ) && is_string( $input[ $name ] ) ) {
                $query[ $name ] = $input[ $name ];
            }
        }

        return $query;
    }

    /**
     * Print the Allow page, or an error, and stop.
     *
     * @param   string $error    Error to show instead of the form.
     * @param   array  $checked  From check().
     * @param   array  $query    The OAuth request, sent back with the answer.
     *
     * @return  void
     */
    private static function page( string $error, array $checked = array(), array $query = array() ) {
        status_header( $error ? 400 : 200 );
        header( 'Content-Type: text/html; charset=utf-8' );
        $user = wp_get_current_user();
        $site = get_bloginfo( 'name' );
        ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?php echo esc_html( $error ? __( 'Cannot connect', 'wp-event-solution' ) : __( 'Connect an AI app', 'wp-event-solution' ) ); ?></title>
<style>
:root{--bg:#f6f7f9;--card:#fff;--text:#1d2327;--muted:#646970;--line:#dcdcde;--accent:#f45925;--accent-text:#fff}
@media (prefers-color-scheme:dark){:root{--bg:#16181d;--card:#20242b;--text:#f0f0f1;--muted:#a7aaad;--line:#3c434a;--accent:#f45925;--accent-text:#fff}}
body{margin:0;background:var(--bg);color:var(--text);font:15px/1.5 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif}
main{max-width:440px;margin:48px auto;padding:0 16px}
.card{background:var(--card);border:1px solid var(--line);border-radius:10px;padding:24px}
h1{font-size:20px;margin:0 0 8px}
p{margin:0 0 12px;color:var(--muted)}
label{display:flex;gap:10px;align-items:flex-start;padding:12px 0;border-top:1px solid var(--line)}
label span small{display:block;color:var(--muted)}
.return strong{word-break:break-all}
.return small{display:block;color:var(--muted);margin-top:4px}
.actions{display:flex;gap:12px;margin-top:20px}
button{flex:1;padding:10px 14px;border-radius:6px;font:inherit;cursor:pointer;border:1px solid var(--line);background:transparent;color:var(--text)}
button.primary{background:var(--accent);border-color:var(--accent);color:var(--accent-text)}
</style>
</head>
<body>
<main>
<div class="card">
        <?php if ( $error ) : ?>
<h1><?php esc_html_e( 'This app cannot connect', 'wp-event-solution' ); ?></h1>
<p><?php echo esc_html( $error ); ?></p>
        <?php else : ?>
<h1>
            <?php
            /* translators: 1: AI app name, 2: site name */
            echo esc_html( sprintf( __( '%1$s wants to connect to %2$s', 'wp-event-solution' ), $checked['client_name'], $site ) );
            ?>
</h1>
<p>
            <?php
            /* translators: 1: user display name, 2: plugin name */
            echo esc_html( sprintf( __( 'It will work as %1$s, with the same access to %2$s.', 'wp-event-solution' ), $user->display_name, OauthHost::name() ) );
            ?>
</p>
<p class="return">
            <?php
            /* translators: %s: address the browser returns to, such as https://claude.ai */
            printf( esc_html__( 'Sign-in goes back to %s', 'wp-event-solution' ), '<strong>' . esc_html( self::return_label( $checked['redirect_uri'] ) ) . '</strong>' );
            ?>
<small><?php esc_html_e( 'The app chose its own name. Allow it only if you started this connection and this address belongs to that app.', 'wp-event-solution' ); ?></small>
</p>
<form method="post">
            <?php wp_nonce_field( self::NONCE ); ?>
            <?php foreach ( $query as $name => $value ) : ?>
<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>">
            <?php endforeach; ?>
<label><input type="checkbox" checked disabled><span><?php echo esc_html( OauthHost::reads_text() ); ?></span></label>
            <?php if ( in_array( OauthTokens::WRITE, $checked['scopes'], true ) ) : ?>
<label><input type="checkbox" name="allow_changes" value="1" checked><span><?php esc_html_e( 'Make changes', 'wp-event-solution' ); ?><small><?php echo esc_html( OauthHost::changes_text() ); ?></small></span></label>
            <?php endif; ?>
<p>
            <?php
            /* translators: %s: plugin name */
            echo esc_html( sprintf( __( 'This connection ends when you change your password, or when it is ended in %s, MCP Server.', 'wp-event-solution' ), OauthHost::name() ) );
            ?>
</p>
<div class="actions">
<button type="submit" name="decision" value="deny"><?php esc_html_e( 'Cancel', 'wp-event-solution' ); ?></button>
<button type="submit" name="decision" value="allow" class="primary"><?php esc_html_e( 'Allow', 'wp-event-solution' ); ?></button>
</div>
</form>
        <?php endif; ?>
</div>
</main>
</body>
</html>
        <?php
        exit;
    }
}
