<?php
/**
 * AI app tools
 *
 * @package Eventin
 */

namespace Eventin\Mcp;

use WP_Error;
use WP_REST_Request;

defined( 'ABSPATH' ) || exit;

/**
 * Registers each tool as a WordPress ability, and runs it with its checks.
 */
class Abilities {

    /**
     * Most characters of JSON a tool answer may have, so one call cannot fill the AI's context.
     */
    const MAX_RESULT = 50000;

    /**
     * Register the Eventin ability category.
     *
     * @return void
     */
    public static function register_category() {
        // Hooks only runs this on WordPress 6.9+. Plugin Check needs the guard in this file.
        if ( ! function_exists( 'wp_register_ability_category' ) ) {
            return;
        }

        wp_register_ability_category(
            'eventin',
            array(
                'label'       => __( 'Eventin', 'wp-event-solution' ),
                'description' => __( 'Events, tickets, attendees, bookings, speakers and schedules.', 'wp-event-solution' ),
            )
        );
    }

    /**
     * Register every tool. Not shown in the REST abilities list: only the MCP URL,
     * with its sign-in, opens them.
     *
     * @return void
     */
    public static function register_abilities() {
        if ( ! function_exists( 'wp_register_ability' ) ) {
            return;
        }

        foreach ( self::tools() as $name => $tool ) {
            wp_register_ability(
                $name,
                array(
                    'label'               => $tool['label'],
                    'description'         => $tool['description'],
                    'category'            => 'eventin',
                    'input_schema'        => self::input_schema( $tool ),
                    'permission_callback' => function () {
                        return McpAccess::can_use_tools();
                    },
                    'execute_callback'    => function ( $input = array() ) use ( $name ) {
                        return self::execute( $name, (array) $input );
                    },
                    'meta'                => array(
                        'show_in_rest' => false,
                        'annotations'  => array(
                            'readonly'    => ! empty( $tool['readonly'] ),
                            'destructive' => ! empty( $tool['destructive'] ),
                            // A retry with the same confirm token returns the first result.
                            'idempotent'  => true,
                        ),
                    ),
                )
            );
        }
    }

    /**
     * Tool names, which are also ability names.
     *
     * @return string[]
     */
    public static function names(): array {
        return array_keys( self::tools() );
    }

    /**
     * Every tool. Eventin Pro adds its own through the filter.
     *
     * @return array Name => label, description, readonly, destructive, input, can, run, and
     *               for a change `current` and `effects` (what else happens, such as emails). `can` says whether the current user's role opens
     *               the tool; `run` and `current` get the input and return data or a WP_Error.
     */
    public static function tools(): array {
        return apply_filters( 'eventin_mcp_abilities', ReadTools::tools() + WriteTools::tools() );
    }

    /**
     * A tool's input schema. A change also takes the confirm token from its preview.
     *
     * @param array $tool Tool record.
     * @return array
     */
    public static function input_schema( array $tool ): array {
        $schema = $tool['input'];
        if ( empty( $tool['readonly'] ) ) {
            $schema['properties']['confirm_token'] = array(
                'type'        => 'string',
                'description' => __( 'Leave out to get a preview. After the user agrees, send the same input again with the confirm_token the preview gave.', 'wp-event-solution' ),
            );
        }

        return $schema;
    }

    /**
     * Run one tool for the current user, with every check.
     *
     * @param string $name  Tool name.
     * @param array  $input Tool input.
     * @return mixed Data, or a WP_Error whose message starts with its code.
     */
    public static function execute( string $name, array $input ) {
        $tool = self::tools()[ $name ] ?? null;
        $user = get_current_user_id();

        if ( ! $tool || ! McpAccess::can_use_tools( $user ) || ! call_user_func( $tool['can'] ) ) {
            return new WP_Error( 'forbidden', 'forbidden: ' . __( 'Your Eventin role does not open this.', 'wp-event-solution' ) );
        }

        if ( empty( $tool['readonly'] ) && ! McpAccess::can_change( $user ) ) {
            return new WP_Error( 'access_denied', 'access_denied: ' . __( 'This connection may only view. Nothing was changed. To make changes, connect the app again and keep "Make changes" ticked.', 'wp-event-solution' ) );
        }

        if ( empty( $tool['readonly'] ) ) {
            return Confirmation::gate( $name, $tool, $input, $user );
        }

        return self::run( $tool['run'], $input );
    }

    /**
     * An object input schema; extra fields are refused.
     *
     * @param array    $properties Field schemas.
     * @param string[] $required   Required fields.
     * @return array
     */
    public static function schema( array $properties, array $required = array() ): array {
        $schema = array(
            'type'                 => 'object',
            'additionalProperties' => false,
        );
        // An empty PHP array would reach the app as a JSON list, not an object.
        if ( $properties ) {
            $schema['properties'] = $properties;
        }

        return $required ? $schema + array( 'required' => $required ) : $schema;
    }

    /**
     * Run a dashboard route inside this request, with its own permission check, input
     * checks and code, exactly as the dashboard does.
     *
     * @param string $method HTTP method.
     * @param string $route  Route after the namespace, such as /events/12.
     * @param array  $params    Query params for GET, JSON body otherwise.
     * @param string $namespace REST namespace.
     * @return array|WP_Error The route's data.
     */
    public static function route( string $method, string $route, array $params = array(), string $namespace = Oauth\OauthHost::REST_NAMESPACE ) {
        $response = self::dispatch( $method, $route, $params, $namespace );

        return is_wp_error( $response ) ? $response : $response['body'];
    }

    /**
     * One page of a list route, with the total its X-WP-Total header gives.
     *
     * @param string $route  List route, such as /events.
     * @param array  $params Query params; page and per_page are passed on.
     * @return array|WP_Error items, total, page, per_page.
     */
    public static function page( string $route, array $params ) {
        $response = self::dispatch( 'GET', $route, $params, Oauth\OauthHost::REST_NAMESPACE );
        if ( is_wp_error( $response ) ) {
            return $response;
        }

        $body  = $response['body'];
        $items = isset( $body['items'] ) && is_array( $body['items'] ) ? $body['items'] : $body;
        // Routes give the total in the body (total_items or total) or in X-WP-Total.
        $total = $body['total_items'] ?? $body['total'] ?? $response['headers']['X-WP-Total'] ?? count( (array) $items );

        return array(
            'items'    => array_values( (array) $items ),
            'total'    => (int) $total,
            'page'     => (int) ( $params['page'] ?? 1 ),
            'per_page' => (int) ( $params['per_page'] ?? 20 ),
        );
    }

    /**
     * Send a request to a route as the signed-in user.
     *
     * No X-WP-Nonce on purpose: Eventin routes read the nonce as the guest door
     * (`current_user_can(...) || wp_verify_nonce(...)`), so without it a user gets
     * in only through the capability path, as their dashboard role allows.
     *
     * @param string $method    HTTP method.
     * @param string $route     Route after the namespace.
     * @param array  $params    Query params for GET, JSON body otherwise.
     * @param string $namespace REST namespace.
     * @return array|WP_Error body and headers.
     */
    private static function dispatch( string $method, string $route, array $params, string $namespace ) {
        $request = new WP_REST_Request( $method, '/' . $namespace . $route );

        if ( 'GET' === $method ) {
            $request->set_query_params( $params );
        } else {
            $request->set_header( 'Content-Type', 'application/json' );
            $request->set_body( (string) wp_json_encode( (object) $params ) );
        }

        try {
            $response = rest_do_request( $request );
        } catch ( \Throwable $e ) {
            // Some models throw for an id of another type, instead of answering 404. Logged,
            // so a real crash in a route is not hidden behind "not found".
            // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Site owners need the reason.
            error_log( 'Eventin MCP route ' . $route . ' failed: ' . $e->getMessage() );

            return new WP_Error( 'not_found', __( 'Nothing was found with that id.', 'wp-event-solution' ) );
        }

        // Routes may hold resource objects; the AI gets plain data.
        $body   = json_decode( (string) wp_json_encode( $response->get_data() ), true );
        $status = (int) $response->get_status();
        $failed = $response->is_error() || $status >= 400 || ( is_array( $body ) && isset( $body['success'] ) && ! $body['success'] );

        if ( $failed ) {
            $message = is_array( $body ) && ! empty( $body['message'] ) ? (string) $body['message'] : __( 'The request failed.', 'wp-event-solution' );
            $code    = array(
                400 => 'invalid_input',
                401 => 'forbidden',
                403 => 'forbidden',
                404 => 'not_found',
                409 => 'conflict',
                422 => 'invalid_input',
                429 => 'rate_limited',
            );

            return new WP_Error( $code[ $status ] ?? 'failed', wp_strip_all_tags( $message ) );
        }

        return array(
            'body'    => is_array( $body ) && array_key_exists( 'success', $body ) && array_key_exists( 'data', $body ) ? (array) $body['data'] : (array) $body,
            'headers' => $response->get_headers(),
        );
    }

    /**
     * Run a tool. The adapter sends the AI only an error's message, so the code goes
     * in the message. An exception's text stays in the log, away from the AI.
     *
     * @param callable $run   The tool's callback.
     * @param array    $input Tool input.
     * @return mixed
     */
    public static function run( callable $run, array $input ) {
        try {
            $result = $run( $input );
        } catch ( \Throwable $e ) {
            // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Site owners need the reason.
            error_log( 'Eventin MCP tool failed: ' . $e->getMessage() );

            return new WP_Error( 'internal_error', 'internal_error: ' . __( 'The tool could not finish.', 'wp-event-solution' ) );
        }

        if ( is_wp_error( $result ) ) {
            return new WP_Error( $result->get_error_code(), $result->get_error_code() . ': ' . $result->get_error_message() );
        }

        return is_array( $result ) ? self::fit( $result ) : $result;
    }

    /**
     * Keep a result under the size limit and say what was left out. A row limit alone
     * cannot promise this, because one long value can fill a result.
     *
     * @param array $result Tool result.
     * @return array
     */
    public static function fit( array $result ): array {
        if ( self::size( $result ) <= self::MAX_RESULT ) {
            return $result;
        }

        if ( isset( $result['items'] ) && is_array( $result['items'] ) ) {
            // Room for the notice added below.
            while ( $result['items'] && self::size( $result ) > self::MAX_RESULT - 200 ) {
                array_pop( $result['items'] );
            }

            $result['notice'] = sprintf(
                /* translators: %d: rows shown */
                __( 'Only the first %d rows of this page fit. Ask again with a smaller per_page.', 'wp-event-solution' ),
                count( $result['items'] )
            );

            return $result;
        }

        $result['notice'] = __( 'This answer was too long, so its longest text was shortened. The dashboard has the full text.', 'wp-event-solution' );
        while ( self::size( $result ) > self::MAX_RESULT && self::halve_longest_text( $result ) ) {
            continue;
        }

        return $result;
    }

    /**
     * A result's size in characters of JSON.
     *
     * @param array $result Tool result.
     * @return int
     */
    private static function size( array $result ): int {
        return strlen( (string) wp_json_encode( $result ) );
    }

    /**
     * Cut the longest text in a result in half.
     *
     * @param array $result Tool result, changed in place.
     * @return bool False when no text is left to cut.
     */
    private static function keep_whole( $key ): bool {
        // A cut email, id or token is worse than none: it looks right and points elsewhere.
        return in_array( $key, array( 'notice', 'confirm_token', 'email', 'id', 'slug' ), true ) || ( is_string( $key ) && '_id' === substr( $key, -3 ) );
    }

    /**
     * Halve the longest text in a result.
     *
     * @param array $result Tool result.
     * @return bool Whether anything was cut.
     */
    private static function halve_longest_text( array &$result ): bool {
        $longest = 0;

        array_walk_recursive(
            $result,
            function ( $value, $key ) use ( &$longest ) {
                if ( is_string( $value ) && ! self::keep_whole( $key ) ) {
                    $longest = max( $longest, mb_strlen( $value ) );
                }
            }
        );

        if ( $longest < 2 ) {
            return false;
        }

        array_walk_recursive(
            $result,
            function ( &$value, $key ) use ( $longest ) {
                if ( is_string( $value ) && ! self::keep_whole( $key ) && mb_strlen( $value ) === $longest ) {
                    $value = mb_substr( $value, 0, (int) ( $longest / 2 ) );
                }
            }
        );

        return true;
    }
}
