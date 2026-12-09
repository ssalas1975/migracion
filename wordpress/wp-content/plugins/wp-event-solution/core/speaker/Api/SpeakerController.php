<?php

/**
 * Speaker Api Class
 *
 * @package Eventin\Speaker
 */
namespace Eventin\Speaker\Api;

defined( 'ABSPATH' ) || exit;

use Eventin\AccessControl\Ownership;
use Eventin\Speaker\SpeakerExporter;
use Eventin\Speaker\SpeakerImporter;
use Etn\Core\Speaker\User_Model;
use Etn\Utils\Helper;
use WP_Error;
use WP_User_Query;
use WP_REST_Controller;
use WP_REST_Server;
use WP_User;

/**
 * Speaker Controller Class
 */
class SpeakerController extends WP_REST_Controller {
    
    /**
     * Meta Prefix key
     *
     * @var string
     */
    public $meta_prefix  = 'etn_speaker_';
    
    /**
     * Constructor for SpeakerController
     *
     * @return void
     */
    public function __construct() {
        $this->namespace = 'eventin/v2';
        $this->rest_base = 'speakers';
    }

    /**
     * Check if a given request has access to get items.
     *
     * @param WP_REST_Request $request Full data about the request.
     * @return WP_Error|boolean
     */
    public function register_routes() {
        register_rest_route( $this->namespace, $this->rest_base, [
            [
                'methods'             => WP_REST_Server::READABLE,
                'callback'            => [$this, 'get_items'],
                'permission_callback' => [$this, 'get_item_permissions_check'],
            ],
            [
                'methods'             => WP_REST_Server::CREATABLE,
                'callback'            => [$this, 'create_item'],
                'permission_callback' => [$this, 'create_item_permissions_check'],
            ],
            [
                'methods'             => WP_REST_Server::DELETABLE,
                'callback'            => [$this, 'delete_items'],
                'permission_callback' => [$this, 'delete_item_permissions_check'],
            ],
        ] );

        register_rest_route(
            $this->namespace,
            '/' . $this->rest_base . '/(?P<id>[\d]+)',
            array(
                'args' => array(
                    'id' => array(
                        'description' => __( 'Unique identifier for the post.', 'wp-event-solution' ),
                        'type'        => 'integer',
                    ),
                ),
                array(
                    'methods'             => WP_REST_Server::READABLE,
                    'callback'            => array( $this, 'get_item' ),
                    'permission_callback' => array( $this, 'get_item_permissions_check' ),
                    'args'                => $this->get_collection_params(),
                ),
                array(
                    'methods'             => WP_REST_Server::EDITABLE,
                    'callback'            => array( $this, 'update_item' ),
                    'permission_callback' => array( $this, 'update_item_permissions_check' ),
                    'args'                => $this->get_collection_params(),
                ),
                array(
                    'methods'             => WP_REST_Server::DELETABLE,
                    'callback'            => array( $this, 'delete_item' ),
                    'permission_callback' => array( $this, 'delete_item_permissions_check' ),
                    'args'                => $this->get_collection_params(),
                ),
            ),
        );

        register_rest_route(
            $this->namespace,
            '/' . $this->rest_base . '/(?P<id>[\d]+)' . '/clone',
            array(
                'args' => array(
                    'id' => array(
                        'description' => __( 'Unique identifier for the post.', 'wp-event-solution' ),
                        'type'        => 'integer',
                    ),
                ),
                array(
                    'methods'             => WP_REST_Server::READABLE,
                    'callback'            => array( $this, 'clone_item' ),
                    'permission_callback' => array( $this, 'get_item_permissions_check' ),
                    'args'                => $this->get_collection_params(),
                ),

                // 'allow_batch' => $this->allow_batch,
                'schema' => array( $this, 'get_item_schema' ),
            ),
        );

        register_rest_route( $this->namespace, $this->rest_base . '/export', [
            [
                'methods'             => WP_REST_Server::CREATABLE,
                'callback'            => [$this, 'export_items'],
                'permission_callback' => [$this, 'export_item_permissions_check'],
            ]
        ] );

        register_rest_route( $this->namespace, $this->rest_base . '/import', [
            [
                'methods'             => WP_REST_Server::CREATABLE,
                'callback'            => [$this, 'import_items'],
                'permission_callback' => [$this, 'import_item_permissions_check'],
            ]
        ] );

        register_rest_route( $this->namespace, 'organizers/export', [
            [
                'methods'             => WP_REST_Server::CREATABLE,
                'callback'            => [$this, 'export_organizers'],
                'permission_callback' => [$this, 'export_item_permissions_check'],
            ]
        ] );

        register_rest_route( $this->namespace, 'organizers/import', [
            [
                'methods'             => WP_REST_Server::CREATABLE,
                'callback'            => [$this, 'import_organizers'],
                'permission_callback' => [$this, 'import_item_permissions_check'],
            ]
        ] );
    }

    /**
     * Check if a given request has access to get items.
     *
     * @param WP_REST_Request $request Full data about the request.
     * @return WP_Error|boolean
     */
    public function get_item_permissions_check( $request ) {
        if ( ! current_user_can( 'etn_manage_organizer' ) && ! current_user_can( 'etn_manage_event' ) ) {
            return false;
        }

        $speaker_id = Ownership::route_subject_id( $request );

        // No id in the path means the collection route — which this callback
        // also serves for POST (create). get_items() applies its own `author`
        // meta scoping, and create_item() has no existing record to own, so
        // both stay on the capability alone exactly as before.
        if ( ! $speaker_id ) {
            return true;
        }

        // A speaker IS a WordPress user, and the record carries their email.
        // get_items() already hides other people's speakers behind an `author`
        // meta_query, but `/speakers/{id}` was on the capability alone — and
        // Contributor holds etn_manage_organizer by default
        // (core/AccessControl/Permission.php:299), so ids could be walked to
        // read every organizer's speaker contacts.
        //
        // `/speakers/{id}/clone` is worse than a read: it creates a NEW user
        // account carrying the victim's details, so it needs the same gate.
        // This ownership test is no longer the whole story for the clone: it
        // used to rest on "cloning a speaker you created is no more privilege
        // than the create route already grants", which stopped being true once
        // creating an account started requiring `create_users`. clone_item()
        // now applies that gate itself.
        //
        // can_read_user(), not can_manage_user(): the latter requires
        // `edit_user`, which a Contributor lacks even for speakers they created
        // themselves — using it here would hide their own records from them
        // while the list still showed them.
        return Ownership::can_read_user( $speaker_id );
    }

    /**
     * Get a collection of items.
     *
     * @param WP_REST_Request $request Full data about the request.
     * @return WP_Error|WP_REST_Response
     */
    public function get_items( $request ) {

        $per_page = ! empty( $request['per_page'] ) ? intval( $request['per_page'] ) : -1;
        $paged    = ! empty( $request['paged'] ) ? intval( $request['paged'] ) : 1;
        $type     = ! empty( $request['category'] ) ?  $request['category']  : [];
        $group    = ! empty( $request['speaker_group'] ) ? $request['speaker_group'] : '';
        $search   = ! empty( $request['search'] ) ?   $request['search'] : 0;

        $user_ids = self::get_etn_user_role( $type );

        if ( $group ) {
            $group_user_ids = $this->get_user_ids_by_group($group);
            $user_ids       = ! empty( $group_user_ids ) ? $group_user_ids : [-1];
        }

        if ( $type ) {
            $role_name = 'etn-' . strtolower( $type );
            $user_ids = $this->get_user_ids_by_role( $role_name );
        }
        
        $offset = ( $paged - 1 ) * $per_page;
        $exclude_ids = [];


        // Get the admin user ID to potentially exclude
        $admin_user = get_user_by( 'login', 'admin' );
        if ( $admin_user ) {
            // Check if the admin has the 'etn_speaker_category' meta_key
            $admin_meta_value = get_user_meta( $admin_user->ID, 'etn_speaker_category', true );
            if ( empty( $admin_meta_value ) ) {
                $exclude_ids[] = $admin_user->ID;
            }
        }

        $args = [
            'role__in' => [ 'etn-speaker', 'etn-organizer' ],
            'number'        => $per_page,
            'offset'        => $offset,
            'exclude'       => $exclude_ids, // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
        ];
        
        if ( ! empty( $user_ids ) ) {
            $args['include'] = $user_ids;
        }

        if ( ! current_user_can( 'manage_options' ) ) {
            $args['meta_query'] = [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
                [
                    'key'   => 'author',
                    'value' => get_current_user_id(),
                    'compare' => '='
                ]
            ];
        }

        // Search query across multiple fields
        if ( $search ) {
            $args['meta_query'][] = [
                'relation' => 'OR',
                [
                    'key'     => 'etn_company_name',
                    'value'   => $search,
                    'compare' => 'LIKE'
                ],
                [
                    'key'     => 'etn_speaker_summery',
                    'value'   => $search,
                    'compare' => 'LIKE'
                ],
                [
                    'key'     => 'etn_speaker_title',
                    'value'   => $search,
                    'compare' => 'LIKE'
                ],
                [
                    'key'     => 'etn_speaker_designation',
                    'value'   => $search,
                    'compare' => 'LIKE'
                ], 
                [
                    'key'     => 'etn_speaker_website_email',
                    'value'   => $search,
                    'compare' => 'LIKE'
                ]
            ];

            if ( ! current_user_can( 'manage_options' ) ) {
                $args['meta_query'][] = [
                    'key'   => 'author',
                    'value' => get_current_user_id(),
                    'compare' => '='
                ]; 
            }
        }
        
        // Hide the preview-placeholder speaker/organizer users from the list.
        $placeholder_user_ids = \Eventin\PreviewPlaceholder\PreviewPlaceholder::user_ids();
        if ( $placeholder_user_ids && \Eventin\PreviewPlaceholder\PreviewPlaceholder::event_exists() ) {
            $args['exclude'] = array_merge(
                isset( $args['exclude'] ) ? (array) $args['exclude'] : [],
                $placeholder_user_ids
            );
            // The Speakers/Organizers tabs filter by category, which populates
            // `include` with every user of that role (placeholders included). WP_User_Query
            // honours `include` over `exclude`, so on those tabbed views the exclude above
            // is a no-op unless the placeholder users are also removed from `include`.
            if ( ! empty( $args['include'] ) ) {
                $args['include'] = array_values( array_diff( (array) $args['include'], $placeholder_user_ids ) );
                // Empty include is treated as "no filter" (returns everyone); force
                // zero results when the placeholders were the only users included.
                if ( empty( $args['include'] ) ) {
                    $args['include'] = [ -1 ];
                }
            }
        }

        $events = [];

        $item_query   = new WP_User_Query( $args );
        $query_result = $item_query->get_results();
        $total_posts  = $item_query->get_total();

        foreach ( $query_result as $user ) {
            $speaker   = new User_Model( $user->ID );
            $post_data = $speaker->get_data( $user->ID );

            $speaker_groups = [];
            $group_ids = is_array( $post_data['speaker_group'] )
                ? $post_data['speaker_group']
                : ( ! empty( $post_data['speaker_group'] ) ? [ intval( $post_data['speaker_group'] ) ] : [] );

            foreach ( $group_ids as $group_id ) {
                $category = get_term_by( 'term_id', $group_id, 'etn_speaker_category' );
                if ( isset( $category->name ) && ! empty( $category->name ) ) {
                    $speaker_groups[] = $category->name;
                }
            }

            // Keep speaker_group as IDs for form usage, add names for display
            $post_data['speaker_group']        = $group_ids;
            $post_data['speaker_group_names']  = $speaker_groups;

            $events[] = $this->prepare_response_for_collection( $post_data );
        }

        $args        = apply_filters( 'eventin_speaker_query_args', $args, $events );
        $total_pages = $per_page > 0 ? ceil( $total_posts / $per_page ) : 1;

        $data = [
            'total_items' => $total_posts,
            'total_pages' => $total_pages,
            'items'       => $events,
        ];

        $response = rest_ensure_response( $data );
        $response->header( 'X-WP-Total', $total_posts );
        $response->header( 'X-WP-TotalPages', $total_pages );

        return $response;
    }

    /**
     * Get users by rol name
     *
     * @param   array  $roles  User roles that need search
     *
     * @return  []              User ids for searching results
     */
    private function get_user_ids_by_role( $roles = [] ) {
        if ( empty( $roles ) ) {
            return [];
        }
    
        $args = [
            'role__in' => (array) $roles,
            'fields'   => 'ID', // Only fetch user IDs
        ];
    
        $user_query = new WP_User_Query($args);
        return $user_query->get_results();
    }

    /**
     * Get one item from the collection.
     *
     * @param WP_REST_Request $request Full data about the request.
     * @return WP_Error|WP_REST_Response
     */
    public function get_item( $request ) {
        // The id the permission check authorised — never $request['id'],
        // which a `?id=` or body `id` can override (CVE-2026-109994).
        $id   = Ownership::route_subject_id( $request );
        $user = new User_Model( $id );

        $item = $user->get_data( $id );

        $response = rest_ensure_response( $item );

        return $response;
    }    
    
    /**
     * Get one item from the collection.
     *
     * @param WP_REST_Request $request Full data about the request.
     * @return WP_Error|WP_REST_Response
     */
    public function clone_item( $request ) {
        // Same as get_item(): act on the id the permission check authorised.
        $id   = Ownership::route_subject_id( $request );
        $user = new User_Model( $id );

        //get data for clone
        $clone = $user->clone_data( $id );

        // A clone is a NEW WordPress account carrying the speaker role, so it needs the
        // same gate as the create route (CVE-2026-84905). The ownership check on this
        // route used to be enough only because /speakers itself was open to Contributor —
        // now that creating an account requires `create_users`, cloning must too.
        $creation_error = $this->check_user_creation_permission( $clone );

        if ( is_wp_error( $creation_error ) ) {
            return $creation_error;
        }

        $created = $user->create( $clone );

        if ( ! $created ) {
            return new WP_Error( 'create_error', __( 'Speaker can not create from clone id. Please try again', 'wp-event-solution' ), ['status' => 409] );
        }

        $item = User_Model::instance()->get_data( $created );

        $response = rest_ensure_response( $item );

        return $response;
    }

    /**
     * Create one item from the collection.
     *
     * @param WP_REST_Request $request Full data about the request.
     * @return WP_Error|WP_REST_Response
     */
    public function create_item( $request ) {
        $data = $this->prepare_item_for_database( $request );
		
        if ( is_wp_error( $data ) ) {
            return $data;
        }

        $assign_role = $this->assign_role_for_existing_user( $data );

        if ( is_wp_error( $assign_role ) ) {
            return $assign_role;
        }

        if ( $assign_role ) {
            $user = get_user_by( 'email', $data['etn_speaker_website_email'] );
            if ( $user ) {
                $user_id = $user->ID;
            }

            $item = User_Model::instance()->get_data( $user_id );

            $response = rest_ensure_response( $item );
            $response->set_status( 201 );

            return $response;
        }

        // Past this point there is no existing account to attach to, so User_Model::create()
        // runs wp_insert_user() and a brand new WordPress user comes into being, holding the
        // etn-speaker / etn-organizer role. That role carries publish_posts, publish_pages,
        // edit_pages, edit_published_pages, upload_files and delete_published_posts.
        //
        // The route itself is gated on etn_manage_organizer / etn_manage_event, which Eventin
        // grants to Contributor and Author by default. So a Contributor could name an email
        // they control, receive a working login, and hold capabilities they were never given
        // (CVE-2026-84905). The sibling branch — attaching an EXISTING account — was closed
        // earlier with edit_user + promote_user; this one never was.
        //
        // Making an account is `create_users` in WordPress, and handing it a role is
        // `promote_users`. Apply both, exactly as core's own user-new screen does.
        $creation_error = $this->check_user_creation_permission( $data );

        if ( is_wp_error( $creation_error ) ) {
            return $creation_error;
        }

        $speaker = new User_Model();

        // Per-request choice from the form; absent means the send_user_notification setting decides.
        $send_email = null === $request->get_param( 'send_email' ) ? null : rest_sanitize_boolean( $request->get_param( 'send_email' ) );

        $created = $speaker->create( $data, $send_email );

        if ( is_wp_error( $created ) ) {
            return new WP_Error( 'create_error', $created->get_error_message(), ['status' => 409] );
        }

        update_user_meta( $created, 'author', get_current_user_id() );

        $item = User_Model::instance()->get_data( $created );

        do_action( 'eventin_speaker_created', new User_Model( $created ), $request );

        $response = rest_ensure_response( $item );
        $response->set_status( 201 );

        return $response;
    }

    /**
     * May the current user bring a new WordPress account into existence here?
     *
     * Speakers and organizers are stored as WordPress users, so "add a speaker" for an
     * unknown email is "add a user account". WordPress reserves that to `create_users`,
     * and giving that account a role to `promote_users` — on a single site, an
     * administrator. Anything looser lets a lower role mint a login carrying capabilities
     * it does not hold itself.
     *
     * @param array $data Prepared speaker data.
     * @return null|WP_Error Null when the account may be created.
     */
    private function check_user_creation_permission( $data, $assigns_role = null ) {
        // No escalation when the speaker/organizer roles grant nothing the caller lacks:
        // Editor passes, Author/Contributor (no publish_pages / edit_pages) still fail.
        if ( Ownership::can_grant_roles( [ 'etn-speaker', 'etn-organizer' ] ) ) {
            return null;
        }

        if ( ! current_user_can( 'create_users' ) ) {
            return new WP_Error(
                'rest_forbidden',
                __( 'Sorry, you are not allowed to create user accounts.', 'wp-event-solution' ),
                [ 'status' => 403 ]
            );
        }

        if ( null === $assigns_role ) {
            $assigns_role = ! empty( $data['etn_speaker_category'] ) || ! empty( $data['category'] );
        }

        if ( $assigns_role && ! current_user_can( 'promote_users' ) ) {
            return new WP_Error(
                'rest_forbidden',
                __( 'Sorry, you are not allowed to assign roles to users.', 'wp-event-solution' ),
                [ 'status' => 403 ]
            );
        }

        return null;
    }

    /**
     * Check if a given request has access to create items.
     *
     * @param WP_REST_Request $request Full data about the request.
     * @return WP_Error|boolean
     */
    public function create_item_permissions_check( $request ) {
        // Vendors may only view speakers and organizers.
        if ( Helper::is_vendor_user( get_current_user_id() ) ) {
            return false;
        }

        return current_user_can( 'etn_manage_organizer' )
                    || current_user_can( 'etn_manage_event' );
    }

    /**
     * Update one item from the collection.
     *
     * @param WP_REST_Request $request Full data about the request.
     * @return WP_Error|WP_REST_Response
     */
    public function update_item($request){
        $target_user_id = Ownership::route_subject_id( $request );
        $current_user = wp_get_current_user();
        $target_user = get_userdata($target_user_id);
        
        // Validate target user exists
        if ( ! $target_user ) {
            return new WP_Error('user_not_found', __( 'User does not exist', 'wp-event-solution' ), array('status' => 404));
        }
        
        // WP's edit_user, or Ownership's no-escalation path for managers without edit_users (Editor).
        if ( ! current_user_can( 'edit_user', $target_user_id ) && ! Ownership::can_manage_user( $target_user_id ) ) {
            return new WP_Error('forbidden', __( 'Forbidden', 'wp-event-solution' ), array('status' => 403));
        }
        
        // only allow to edit `speaker` or `organizer`
        if (
            ! in_array('etn-speaker', (array)$target_user->roles, true) &&
            ! in_array('etn-organizer', (array)$target_user->roles, true)
        ) {
            return new WP_Error('forbidden', __( 'Forbidden', 'wp-event-solution' ), array('status' => 403));
        }
        
        
        $data = $this->prepare_item_for_database($request);
        
        if (is_wp_error($data)) {
            return $data;
        }
        
        $speaker = new User_Model( $target_user_id );
        
        $user = get_user_by('email', $data['etn_speaker_website_email']);
        
        if ($user && !empty($speaker->get_speaker_website_email()) && $speaker->get_speaker_website_email() != $data['etn_speaker_website_email']) {
            
            $assign_role = $this->assign_role_for_existing_user($data,true);
            
            if (is_wp_error($assign_role)) {
                return $assign_role;
            }
            
            if ($assign_role) {
                $response = [
                    'message' => __('The email you provided is exist and assign speaker or organizer role', 'wp-event-solution')
                ];
                
                return rest_ensure_response($response);
            }
        }
        
        $updated = $speaker->update($data);
        
        if (!$updated) {
            return new WP_Error('update_error', __('Speaker can not updated. Please try again', 'wp-event-solution'), ['status' => 409]);
        }
        
        $item = User_Model::instance()->get_data($updated);
        
        do_action('eventin_speaker_update', $speaker, $request);
        
        $response = rest_ensure_response($item);
        
        return $response;
    }

    /**
     * Check if a given request has access to create items.
     *
     * @param WP_REST_Request $request Full data about the request.
     * @return WP_Error|boolean
     */
    public function update_item_permissions_check( $request ) {
        // Vendors may only view speakers and organizers.
        if ( Helper::is_vendor_user( get_current_user_id() ) ) {
            return false;
        }

        return current_user_can( 'etn_manage_organizer' )
                    || current_user_can( 'etn_manage_event' );
    }

    /**
     * Delete one item from the collection.
     *
     * @param WP_REST_Request $request Full data about the request.
     * @return WP_Error|WP_REST_Response
     */
    public function delete_item( $request ) {
        // Same source the permission check used — the id in the path.
        $id = Ownership::route_subject_id( $request );

        // Same guard the bulk route applies: this deletes a WordPress user
        // account, so the id has to belong to an actual speaker or organizer.
        if ( ! $id || ! $this->is_speaker_or_organizer( $id ) ) {
            return new WP_Error(
                'rest_speaker_invalid',
                __( 'Invalid speaker id.', 'wp-event-solution' ),
                array( 'status' => 404 )
            );
        }

        $speaker = new User_Model( $id );

        do_action( 'eventin_speaker_before_delete', $speaker );

        $deleted  = $speaker->delete();
        $response = new \WP_REST_Response();
        $response->set_data(
            array(
                'deleted'  => true,
            )
        );

        if ( ! $deleted ) {
            return new WP_Error(
                'rest_cannot_delete',
                __( 'The speaker cannot be deleted.', 'wp-event-solution' ),
                array( 'status' => 500 )
            );
        }

        do_action( 'eventin_speaker_deleted', $id );

        return $response;
    }

    /**
     * Delete multiple items from the collection.
     *
     * @param WP_REST_Request $request Full data about the request.
     * @return WP_Error|WP_REST_Response
     */
    public function delete_items( $request ) {
        $ids = ! empty( $request['ids'] ) ? (array) $request['ids'] : [];
        $ids = array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );

        if ( ! $ids ) {
            return new WP_Error(
                'rest_cannot_delete',
                __( 'Speaker ids can not be empty.', 'wp-event-solution' ),
                array( 'status' => 400 )
            );
        }

        $count = 0;

        foreach ( $ids as $id ) {
            // The endpoint deletes WordPress USER accounts, so it must only ever
            // touch accounts that are actually speakers or organizers. The role is
            // the authority — it is what get_items() lists on (`role__in`) — and
            // NOT the `etn_speaker_category` user meta this used to read: the
            // importer writes the CSV's speaker-category taxonomy term ids into
            // that same key (SpeakerImporter::import()), so every imported speaker
            // failed the old check and took the whole batch down with a 500.
            if ( ! $this->is_speaker_or_organizer( $id ) ) {
                continue;
            }

            $speaker = new User_Model( $id );

            do_action( 'eventin_speaker_before_delete', $speaker );

            // User_Model::delete() already decides between deleting the account
            // and merely stripping the Eventin roles from someone who is also a
            // real site user. Reimplementing that here compared prefixed roles
            // (`etn-speaker`) against unprefixed names (`speaker`), so the test
            // never matched and bulk delete only ever demoted — the account
            // survived, role-less, and just fell out of the role-scoped list.
            $deleted = $speaker->delete();

            if ( is_wp_error( $deleted ) || ! $deleted ) {
                continue;
            }

            do_action( 'eventin_speaker_deleted', $id );

            $count++;
        }

        if ( 0 === $count ) {
            return new WP_Error(
                'rest_cannot_delete',
                __( 'Speaker cannot be deleted.', 'wp-event-solution' ),
                array( 'status' => 500 )
            );
        }

        // translators: %1$d is the number of speakers deleted, %2$d is the total number of speakers selected.
        $message = sprintf( __( '%1$d speakers are deleted of %2$d', 'wp-event-solution' ), $count, count( $ids ) );

        return rest_ensure_response( $message );
    }

    /**
     * Is this user id actually a speaker or an organizer?
     *
     * Guards the delete routes: they remove WordPress user accounts, so the
     * speakers endpoint must not become a way to delete arbitrary users. Tested
     * on the role rather than on `etn_speaker_category` — see delete_items().
     *
     * @param int $id User id.
     * @return bool
     */
    private function is_speaker_or_organizer( $id ) {
        $user = get_userdata( absint( $id ) );

        if ( ! $user ) {
            return false;
        }

        return (bool) array_intersect( [ 'etn-speaker', 'etn-organizer' ], (array) $user->roles );
    }

    /**
     * Delete one item from the collection.
     *
     * @param WP_REST_Request $request Full data about the request.
     * @return WP_Error|WP_REST_Response
     */
    /**
     * Check if a given request has access to delete speakers.
     *
     * Deleting a speaker deletes the underlying WordPress user, so the
     * collection-level capability is not enough — a Contributor holding
     * `etn_manage_organizer` could otherwise remove speaker and organizer
     * accounts created by other people. Serves both the per-id route and the
     * bulk route (`ids` in the body).
     *
     * Which branch runs is decided by the ROUTE, not by which parameters happen
     * to be present. Preferring `ids` let a caller pass their OWN user id —
     * which Ownership::can_manage_user() always allows — while the path pointed
     * at somebody else's speaker account, and `delete_item()` deleted the
     * account in the path. See Ownership::route_subject_id().
     *
     * @param WP_REST_Request $request Full data about the request.
     * @return WP_Error|boolean
     */
    public function delete_item_permissions_check( $request ) {
        if ( Helper::is_vendor_user( get_current_user_id() ) ) {
            return false;
        }

        if ( ! current_user_can( 'etn_manage_organizer' ) && ! current_user_can( 'etn_manage_event' ) ) {
            return false;
        }

        $subject_id = Ownership::route_subject_id( $request );

        // Per-id route: authorise exactly the id in the path. Bulk route: the
        // whole batch, all-or-nothing.
        $ids = $subject_id ? [ $subject_id ] : (array) ( $request['ids'] ?? [] );

        $ids = array_filter( array_map( 'absint', $ids ) );

        if ( ! $ids ) {
            return false;
        }

        foreach ( $ids as $id ) {
            if ( ! Ownership::can_manage_user( $id ) ) {
                return false;
            }
        }

        return true;
    }

    /**
     * Prepare the item for create or update operation.
     *
     * @param WP_REST_Request $request Request object.
     * @return WP_Error|array $prepared_item
     */
    protected function prepare_item_for_database( $request ) {
        $prepared_data = [];
        $input_data    = json_decode( $request->get_body(), true );

        if ( ! empty( $input_data['id'] ) ) {
            $prepared_data['id'] = intval( $input_data['id'] );
        }

        if ( ! empty( $input_data['name'] ) ) {
            $prepared_data['etn_speaker_title'] = sanitize_text_field( $input_data['name'] );
            $prepared_data['display_name']      = sanitize_text_field( $input_data['name'] );
        }
        

        if ( ! empty( $input_data['email'] ) ) {
            $prepared_data['etn_speaker_website_email'] = sanitize_text_field( $input_data['email'] );
            $prepared_data['user_login']                = sanitize_email( $input_data['email'] );
        }


        if ( ! empty( $input_data['social'] ) ) {
            $prepared_data['etn_speaker_social'] = $input_data['social'] ;
        }
        
        if ( ! empty( $input_data['organizer_bio'] ) ) {
            $prepared_data['organizer_bio'] = wp_kses_post($input_data['organizer_bio']);
        }
        
        if ( ! empty( $input_data['phone'] ) ) {
            $prepared_data['phone'] = sanitize_text_field($input_data['phone']);
        }


        if ( ! empty( $input_data['category'] ) && is_array( $input_data['category'] ) ) {
            $allowed_categories = ['speaker', 'organizer'];
            $filtered_categories = array_intersect( $input_data['category'], $allowed_categories );
        
            if ( ! empty( $filtered_categories ) ) {
                $prepared_data['etn_speaker_category'] = $filtered_categories;
            } else {
                unset( $prepared_data['etn_speaker_category'] ); // Or you can leave it out entirely
            }
        }       
        
        if ( isset( $input_data['speaker_group'] ) ) {
            $prepared_data['etn_speaker_group'] = ! empty( $input_data['speaker_group'] )
                ? json_encode( $input_data['speaker_group'] )
                : json_encode( [] );
        }        
        
            
        //non mandatory field
        $prepared_data['date']                      = ! empty( $input_data['date'] ) ? $input_data['date'] : gmdate("Y-m-d H:i:s");
        $prepared_data['etn_speaker_designation']   = ! empty( $input_data['designation'] ) ? sanitize_text_field( $input_data['designation'] ) : '';
        $prepared_data['etn_company_name']          = ! empty( $input_data['company_name'] ) ? sanitize_text_field( $input_data['company_name'] ) : '';
        $prepared_data['etn_speaker_url']           = ! empty( $input_data['company_url'] ) ? sanitize_url( $input_data['company_url'] ) : '';
        $prepared_data['etn_speaker_summery']       = ! empty( $input_data['summary'] ) ? wp_kses_post( $input_data['summary'] ) : '';
        $prepared_data['image']                     = ! empty( $input_data['image'] ) ? sanitize_url( $input_data['image'] ) : '';
        $prepared_data['image_id']                  = ! empty( $input_data['image_id'] ) ? intval( $input_data['image_id'] ) : ( ! empty( $input_data['image'] ) ? attachment_url_to_postid( $input_data['image'] ) : 0 );
        $prepared_data['etn_speaker_company_logo']  = ! empty( $input_data['company_logo'] ) ? sanitize_url( $input_data['company_logo'] ) : '';
        $prepared_data['etn_company_logo_id']       = ! empty( $input_data['company_logo_id'] ) ? intval( $input_data['company_logo_id'] ) : ( ! empty( $input_data['company_logo'] ) ? attachment_url_to_postid( $input_data['company_logo'] ) : 0 );


        if ( isset( $input_data['hide_user'] ) ) {
            $prepared_data['hide_user'] = rest_sanitize_boolean( $input_data['hide_user'] );
        }

        /**
         * Filters the speaker/organizer fields about to be saved.
         *
         * Every key in the returned array is written with update_user_meta()
         * (and handed to wp_insert_user() on create), so callbacks must
         * sanitize what they add. New keys must start with `etn_` or be
         * allowed through `eventin_speaker_meta_keys`; anything else, and any
         * key that grants roles, sets a password or touches sessions, is
         * dropped after the filter.
         *
         * @since 4.1.26
         *
         * @param array           $prepared_data Sanitized fields keyed by meta key.
         * @param array           $input_data    Raw decoded request body.
         * @param WP_REST_Request $request       Full request.
         */
        $core_keys     = array_keys( $prepared_data );
        $prepared_data = apply_filters( 'eventin_speaker_prepared_data', $prepared_data, (array) $input_data, $request );

        return $this->restrict_addon_keys( (array) $prepared_data, $core_keys );
    }

    /**
     * Keep core keys plus addon keys that are `etn_`-prefixed or allowlisted,
     * then drop protected user keys whatever their source.
     *
     * @param array    $data      Filtered data.
     * @param string[] $core_keys Keys core prepared before the filter.
     *
     * @return array
     */
    protected function restrict_addon_keys( array $data, array $core_keys ) {
        /**
         * Filters extra user meta keys addons may save on speakers/organizers
         * beyond the `etn_` prefix.
         *
         * @since 4.1.26
         *
         * @param string[] $keys Allowed meta keys.
         */
        $allowed = (array) apply_filters( 'eventin_speaker_meta_keys', [] );

        foreach ( array_keys( $data ) as $key ) {
            $is_core  = in_array( $key, $core_keys, true );
            $is_addon = is_string( $key ) && ( 0 === strpos( $key, 'etn_' ) || in_array( $key, $allowed, true ) );

            if ( ! $is_core && ! $is_addon ) {
                unset( $data[ $key ] );
            }
        }

        return array_diff_key( $data, array_flip( $this->protected_user_keys() ) );
    }

    /**
     * User keys no request may set. A filter callback that passes request
     * fields through would otherwise let an organizer manager grant roles,
     * change passwords or hijack sessions.
     *
     * @return string[]
     */
    protected function protected_user_keys() {
        global $wpdb;

        $keys = [
            'ID',
            'role',
            'user_pass',
            'user_activation_key',
            'meta_input',
            'session_tokens',
            \WP_Application_Passwords::USERMETA_KEY_APPLICATION_PASSWORDS,
        ];

        foreach ( array_unique( [ $wpdb->base_prefix, $wpdb->get_blog_prefix() ] ) as $prefix ) {
            $keys[] = $prefix . 'capabilities';
            $keys[] = $prefix . 'user_level';
        }

        return $keys;
    }

    public static function get_etn_user_role( $category = null ) {
        $user_ids = [];
        
        $users = get_users( array( // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude
            'meta_key' => 'etn_speaker_category', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
            'meta_compare' => 'EXISTS'
        ));


        //taxonomy details
        $prepared_args = array(
            'taxonomy'   => 'etn_speaker_category',
            'hide_empty' => false,
        );

        $term_name = [];

        $taxonomy = get_terms( $prepared_args );
        if ( ! empty( $taxonomy ) ) {
            foreach ( $taxonomy as $term ) {
                $term_name[] = strtolower( $term->name );
            }
        }

        foreach ( $users as $user ) {
            $meta_value = get_user_meta( $user->ID, 'etn_speaker_category', true );
            $meta_value = empty($meta_value)?[]:$meta_value;
            $meta_value = !is_array($meta_value)?[$meta_value]:$meta_value;
            
            if ( $category ) {
                // Check if any of the categories are in the serialized meta value
                if ( in_array( $category, etn_safe_decode( $meta_value ) ) ) {
                    $user_ids[] = $user->ID;
                }
            }
            
        }
        return $user_ids;
    }

    public function get_user_ids_by_group( $group ) {
        if ( ! $group ) {
            return [];
        }
    
        // Initialize an array to store matching user IDs.
        $matching_user_ids = [];
    
        // Step 1: Get all users with either 'etn_speaker_group' or 'etn_speaker_speaker_group' meta key.
        $user_query = new WP_User_Query([
            'meta_query' => [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
                'relation' => 'OR',
                [
                    'key'     => 'etn_speaker_group',
                    'compare' => 'EXISTS',
                ],
                [
                    'key'     => 'etn_speaker_speaker_group',
                    'compare' => 'EXISTS',
                ],
            ],
            'fields' => ['ID'],
        ]);
    
        if ( ! empty( $user_query->get_results() ) ) {
            foreach ( $user_query->get_results() as $user ) {
                $user_id = $user->ID;
    
                // Step 2: Fetch the serialized meta values
                $speaker_group = json_decode(get_user_meta($user_id, 'etn_speaker_group', true));
                $speaker_speaker_group = get_user_meta($user_id, 'etn_speaker_speaker_group', true);
    
                // Step 3: Check if the provided $group exists in either of the serialized arrays
                if ( (is_array( $speaker_group ) && in_array( $group, $speaker_group ) ) ||
                    (is_array( $speaker_speaker_group ) && in_array( $group, $speaker_speaker_group ) ) ) {
                    $matching_user_ids[] = $user_id;
                }
            }
        }
    
        return $matching_user_ids;
    }
    
    /**
     * Export items
     *
     * @param   WP_Rest_Request  $request  [$request description]
     *
     * @return  json
     */
    public function export_items( $request ) {
        $format = ! empty( $request['format'] ) ? sanitize_text_field( $request['format'] ) : '';
        $ids    = ! empty( $request['ids'] ) ? $request['ids'] : '';

        if ( ! $format ) {
            return new WP_Error( 'format_error', __( 'Invalid data format', 'wp-event-solution' ) );
        }

        if ( ! $ids ) {
            $ids = User_Model::get_ids( ['role__in' => ['etn-speaker']] );
        }

        // Keep the demo event's speakers out of the file — see EventController.
        $ids = \Eventin\PreviewPlaceholder\PreviewPlaceholder::strip_user_ids( (array) $ids );

        // A supplied `ids` list was taken on trust: `etn_manage_organizer` is
        // granted to Contributors, so any of them could name someone else's ids
        // and pull back names and email addresses. Filter every id through the
        // per-user read check. All-or-nothing, matching
        // AttendeeController::export_items() — a batch mixing owned and foreign
        // ids is refused rather than silently trimmed.
        foreach ( $ids as $id ) {
            if ( ! Ownership::can_read_user( $id ) ) {
                return new WP_Error(
                    'rest_forbidden',
                    __( 'Sorry, you are not allowed to export these records.', 'wp-event-solution' ),
                    [ 'status' => 403 ]
                );
            }
        }

        $exporter = new SpeakerExporter();
        $response = $exporter->export( $ids, $format );

        if ( is_wp_error( $response ) ) {
            return $response;
        }
    }

    /**
     * Check the permissions for export items
     *
     * @param   WP_Rest_Request  $request
     *
     * @return  bool
     */
    public function export_item_permissions_check( $request ) {
        return current_user_can( 'etn_manage_organizer' )
                    || current_user_can( 'etn_manage_event' );
    }

    public function import_items( $request ) {
        // Every imported row becomes a WordPress account with the speaker role, and the
        // account's email comes straight from the uploaded file. That is the create route's
        // escalation in bulk (CVE-2026-84905), so it takes the same gate.
        $creation_error = $this->check_user_creation_permission( [], true );

        if ( is_wp_error( $creation_error ) ) {
            return $creation_error;
        }

        $data = $request->get_file_params();
        $file = ! empty( $data['speaker_import'] ) ? $data['speaker_import'] : '';

        if ( ! $file ) {
            return new WP_Error( 'empty_file', __( 'You must provide a valid file.', 'wp-event-solution' ), ['status' => 409] );
        }

        $importer = new SpeakerImporter();
        $result   = $importer->import( $file, 'etn-speaker' );

        if ( is_wp_error( $result ) ) {
            return $result;
        }

        return rest_ensure_response( ['message' => __( 'Successfully imported speakers', 'wp-event-solution' )] );
    }

    /**
     * Check permission for the import speakers
     *
     * @param   WP_Rest_Request  $request  [$request description]
     *
     * @return  bool
     */
    public function import_item_permissions_check( $request ) {
	    if ( Helper::is_vendor_user( get_current_user_id() ) ) {
	        return false;
	    }

	    return current_user_can( 'etn_manage_organizer' ) || current_user_can( 'etn_manage_event' );
    }

    /**
     * Export only organizers (etn-organizer role)
     *
     * @param   WP_REST_Request  $request
     * @return  void
     */
    public function export_organizers( $request ) {
        $format = ! empty( $request['format'] ) ? sanitize_text_field( $request['format'] ) : '';
        $ids    = ! empty( $request['ids'] ) ? $request['ids'] : '';

        if ( ! $format ) {
            return new WP_Error( 'format_error', __( 'Invalid data format', 'wp-event-solution' ) );
        }

        if ( ! $ids ) {
            $ids = User_Model::get_ids( ['role__in' => ['etn-organizer']] );
        }

        // Keep the demo event's organizers out of the file — see EventController.
        $ids = \Eventin\PreviewPlaceholder\PreviewPlaceholder::strip_user_ids( (array) $ids );

        // A supplied `ids` list was taken on trust: `etn_manage_organizer` is
        // granted to Contributors, so any of them could name someone else's ids
        // and pull back names and email addresses. Filter every id through the
        // per-user read check. All-or-nothing, matching
        // AttendeeController::export_items() — a batch mixing owned and foreign
        // ids is refused rather than silently trimmed.
        foreach ( $ids as $id ) {
            if ( ! Ownership::can_read_user( $id ) ) {
                return new WP_Error(
                    'rest_forbidden',
                    __( 'Sorry, you are not allowed to export these records.', 'wp-event-solution' ),
                    [ 'status' => 403 ]
                );
            }
        }

        $exporter = new SpeakerExporter();
        $exporter->set_file_name( 'organizer-data' );
        $response = $exporter->export( $ids, $format );

        if ( is_wp_error( $response ) ) {
            return $response;
        }
    }

    /**
     * Import and force all rows as organizers (etn-organizer role)
     *
     * @param   WP_REST_Request  $request
     * @return  WP_REST_Response|WP_Error
     */
    public function import_organizers( $request ) {
        // Same reasoning as import_items(): each row creates a WordPress account, with the
        // organizer role and an email taken from the uploaded file (CVE-2026-84905).
        $creation_error = $this->check_user_creation_permission( [], true );

        if ( is_wp_error( $creation_error ) ) {
            return $creation_error;
        }

        $data = $request->get_file_params();
        $file = ! empty( $data['organizer_import'] ) ? $data['organizer_import'] : '';

        if ( ! $file ) {
            return new WP_Error( 'empty_file', __( 'You must provide a valid file.', 'wp-event-solution' ), ['status' => 409] );
        }

        $importer = new SpeakerImporter();
        $result   = $importer->import( $file, 'etn-organizer' );

        if ( is_wp_error( $result ) ) {
            return $result;
        }

        return rest_ensure_response( ['message' => __( 'Successfully imported organizers', 'wp-event-solution' )] );
    }

    /**
     * Assign role for existing user
     *
     * @param   string  $email  [$email description]
     * @param   array  $roles  [$roles description]
     *
     * @return  array          [return description]
     */
    private function assign_role_for_existing_user( $data, $is_for_update=false ) {
        $email  = $data['etn_speaker_website_email'];
        $roles  = $data['etn_speaker_category'];

        $user = get_user_by( 'email', $email );

        if ( ! $user ) {
            return false;
        }

        // Creating a "speaker" for an email that already belongs to a WordPress
        // user does not create anything — it adds plugin roles to that existing
        // account and overwrites its user meta. That is an edit of someone
        // else's account, so it needs the same `edit_user` gate the update path
        // already applies. Without this, a Contributor could name an
        // administrator's email and rewrite their profile.
        //
        // This method is reached from BOTH create_item() and update_item(), so
        // guarding here covers the create path that was missed and the
        // email-change branch of the update path.
        if ( ! current_user_can( 'edit_user', $user->ID ) ) {
            return new WP_Error(
                'rest_forbidden',
                __( 'Sorry, you are not allowed to modify this user.', 'wp-event-solution' ),
                [ 'status' => 403 ]
            );
        }

        $updated_roles = [];

        if ( is_array( $roles ) ) {
            foreach ( $roles as $role ) {
                $role_name = 'etn-' . strtolower( $role );
                
                $updated_roles[] = $role_name;
            }
        }

        $exists_with_role = empty( array_diff( $updated_roles, $user->roles ) );

        if ( $exists_with_role && !$is_for_update ) {
            return new WP_Error( 'organizer_speaker_exists', __( 'Speaker or Organizer already exists', 'wp-event-solution' ), ['status' => 422] );
        }

        // Adding a plugin role to an account that already exists is a PROMOTION,
        // and WordPress gates promotions on `promote_users` — a capability only
        // an administrator holds by default.
        //
        // The `edit_user` check above is not sufficient on its own. WordPress
        // maps `edit_user` down to `read` when the target is the caller's OWN
        // account, so every user passes it for themselves. That left the whole
        // guard open to the simplest possible bypass: instead of naming the
        // administrator's email, the attacker names their own.
        //
        // `etn-speaker` and `etn-organizer` (core/speaker/speaker-role.php) carry
        // `publish_posts`, `publish_pages`, `edit_pages`, `edit_published_pages`,
        // `upload_files` and `delete_published_posts` — none of which a stock
        // Contributor has. So one POST to /speakers naming your own address took
        // you from "can draft, cannot publish, cannot upload" to all three.
        //
        // Checking the role DIFF rather than the role list means an update that
        // touches an account's meta without changing its roles is unaffected.
        if ( array_diff( $updated_roles, $user->roles ) && ! current_user_can( 'promote_user', $user->ID ) ) {
            return new WP_Error(
                'rest_forbidden',
                __( 'Sorry, you are not allowed to assign roles to this user.', 'wp-event-solution' ),
                [ 'status' => 403 ]
            );
        }

        foreach ( $updated_roles as $role ) {
            if ( ! in_array( $role, $user->roles ) ) {
                $user->add_role( $role );
            }
        }

        foreach ( $data as $key => $value ) {
            if ( 'etn_speaker_category' === $key ) {
                // Derive existing categories from saved meta and from current WP roles.
                $existing = get_user_meta( $user->ID, 'etn_speaker_category', true );
                $existing = is_array( $existing ) ? $existing : [];

                $role_to_category = [ 'etn-organizer' => 'organizer', 'etn-speaker' => 'speaker' ];
                foreach ( $user->roles as $role ) {
                    if ( isset( $role_to_category[ $role ] ) ) {
                        $existing[] = $role_to_category[ $role ];
                    }
                }

                $value = array_values( array_unique( array_merge( $existing, (array) $value ) ) );
            }
            update_user_meta( $user->ID, $key, $value );
        }

        update_user_meta( $user->ID, 'author', get_current_user_id() );

        return true;
    }
}
