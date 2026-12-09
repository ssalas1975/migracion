<?php
/**
 * Tools that make changes
 *
 * @package Eventin
 */

namespace Eventin\Mcp;

use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * Each tool runs the dashboard route that makes the same change, after a preview
 * (Confirmation). `current` reads the record the preview shows and the token guards.
 * Left out on purpose: deletes (the routes delete for good), refunds and order status
 * (money), settings, extensions and new bookings.
 */
class WriteTools {

    /**
     * The change tools.
     *
     * @return array See Abilities::tools().
     */
    public static function tools(): array {
        $f    = ReadTools::fields();
        $text = function ( int $max ) {
            return array(
                'type'      => 'string',
                'maxLength' => $max,
            );
        };

        $event_fields = array(
            'title'                 => $text( 200 ) + array( 'minLength' => 1 ),
            'description'           => $text( 20000 ) + array( 'description' => __( 'HTML, as get-event shows it. To change part of it, send the whole HTML back with only that part changed, so links, images and headings stay.', 'wp-event-solution' ) ),
            'excerpt'               => $text( 1000 ),
            'start_date'            => $f['date'],
            'end_date'              => $f['date'],
            'start_time'            => $f['time'],
            'end_time'              => $f['time'],
            'timezone'              => $text( 64 ) + array( 'description' => __( 'Like Asia/Dhaka. The site timezone when left out.', 'wp-event-solution' ) ),
            'location'              => $text( 300 ) + array( 'description' => __( 'Venue address, as one line. An online join link stays as it is.', 'wp-event-solution' ) ),
            'categories'            => array(
                'type'        => 'array',
                'items'       => $f['id'],
                'description' => __( 'Category ids from list-categories. This replaces the event\'s whole list, so include the ones to keep.', 'wp-event-solution' ),
            ),
            'tags'                  => array(
                'type'        => 'array',
                'items'       => $f['id'],
                'description' => __( 'Tag ids from list-tags. This replaces the event\'s whole list, so include the ones to keep.', 'wp-event-solution' ),
            ),
            'registration_deadline' => $f['date'],
        );

        $ticket = Abilities::schema(
            array(
                'name'     => $text( 100 ) + array( 'minLength' => 1 ),
                'price'    => array(
                    'type'    => 'number',
                    'minimum' => 0,
                ),
                'quantity' => array(
                    'type'    => 'integer',
                    'minimum' => 1,
                ),
            ),
            array( 'name', 'price', 'quantity' )
        );

        $slot = Abilities::schema(
            array(
                'start_time' => $f['time'],
                'end_time'   => $f['time'],
                'topic'      => $text( 200 ),
                'room'       => $text( 100 ),
                'objective'  => $text( 2000 ),
                'speakers'   => array(
                    'type'  => 'array',
                    'items' => $f['id'],
                ),
            ),
            array( 'start_time', 'end_time', 'topic' )
        );

        // The preview's state leaves out what moves on its own (sales, revenue, upcoming or
        // ongoing), so a ticket sold while the user reads it does not void the yes.
        $event    = function ( $input ) {
            $event = self::current_event( (int) ( $input['id'] ?? $input['event_id'] ?? 0 ) );
            if ( is_wp_error( $event ) ) {
                return $event;
            }

            unset( $event['revenue'], $event['status'] );
            foreach ( $event['ticket_types'] as &$ticket ) {
                unset( $ticket['sold'] );
            }

            return $event;
        };
        $attendee = function ( $input ) {
            $row = Abilities::route( 'GET', '/attendees/' . (int) $input['id'] );

            return is_wp_error( $row ) ? $row : ReadTools::attendee_row( $row );
        };

        return array(
            'eventin/create-event'         => array(
                'label'       => __( 'Create an event', 'wp-event-solution' ),
                'description' => __( 'Add an in-person event. Saved as a draft unless publish is true. Dates and times are on the event\'s timezone.', 'wp-event-solution' ),
                'input'       => Abilities::schema(
                    $event_fields + array(
                        'publish' => array( 'type' => 'boolean' ),
                        'tickets' => array(
                            'type'     => 'array',
                            'items'    => $ticket,
                            'maxItems' => 20,
                        ),
                    ),
                    array( 'title', 'start_date', 'end_date', 'start_time', 'end_time' )
                ),
                'can'         => array( Rules::class, 'events' ),
                'run'         => function ( $input ) {
                    $body = self::event_body( $input ) + array(
                        'visibility_status' => empty( $input['publish'] ) ? 'draft' : 'publish',
                        'event_type'        => 'offline',
                        'location_type'     => 'venue',
                        'timezone'          => wp_timezone_string(),
                    );
                    if ( ! empty( $input['tickets'] ) ) {
                        $body['ticket_variations'] = array_map( array( self::class, 'new_ticket' ), (array) $input['tickets'] );
                    }

                    $created = Abilities::route( 'POST', '/events', $body );

                    return is_wp_error( $created ) ? $created : ReadTools::event( $created );
                },
            ),
            'eventin/update-event'         => array(
                'label'       => __( 'Update an event', 'wp-event-solution' ),
                'description' => __( 'Change an event\'s title, text, dates, times, timezone, location, categories, tags or registration deadline. Send only what changes. To change tickets use save-ticket.', 'wp-event-solution' ),
                'destructive' => true,
                'input'       => Abilities::schema(
                    array(
                        'id'      => $f['id'],
                        'changes' => Abilities::schema( $event_fields ),
                    ),
                    array( 'id', 'changes' )
                ),
                'can'         => array( Rules::class, 'events' ),
                'current'     => $event,
                'run'         => function ( $input ) {
                    $refused = self::refuse_series( (int) $input['id'] );
                    if ( $refused ) {
                        return $refused;
                    }

                    $id   = (int) $input['id'];
                    $body = self::event_body( (array) $input['changes'] );
                    if ( isset( $body['location'] ) ) {
                        $body['location'] = self::moved_location( $id, (string) $body['location']['address'] );
                    }

                    $saved = self::save_event( $id, $body );

                    return is_wp_error( $saved ) ? $saved : self::with_notice( ReadTools::event( $saved ), $saved );
                },
            ),
            'eventin/set-event-status'     => array(
                'label'       => __( 'Publish or unpublish an event', 'wp-event-solution' ),
                'description' => __( 'publish shows the event on the site; draft hides it. Nothing is deleted. The site\'s "can publish events" setting for the person\'s role applies: when it is off, the event stays a draft. Answer with post_status from the result.', 'wp-event-solution' ),
                'destructive' => true,
                'input'       => Abilities::schema(
                    array(
                        'id'     => $f['id'],
                        'status' => array(
                            'type' => 'string',
                            'enum' => array( 'publish', 'draft' ),
                        ),
                    ),
                    array( 'id', 'status' )
                ),
                'can'         => array( Rules::class, 'events' ),
                'current'     => $event,
                'run'         => function ( $input ) {
                    $id      = (int) $input['id'];
                    $refused = self::refuse_series( $id );
                    if ( $refused ) {
                        return $refused;
                    }

                    // The event update route, not /events/update-status: only the update
                    // route applies the "Authors / Editors can publish events" and Dokan
                    // auto-publish settings (EventController::maybe_restrict_publish()).
                    $saved = self::save_event( $id, array( 'visibility_status' => (string) $input['status'] ) );
                    if ( is_wp_error( $saved ) ) {
                        return $saved;
                    }

                    $event = self::current_event( $id );
                    if ( ! is_wp_error( $event ) && 'publish' === $input['status'] && 'publish' !== $event['post_status'] ) {
                        $event['notice'] = __( 'Your role may not publish events on this site, so it stays a draft. A site admin can publish it.', 'wp-event-solution' );
                    }

                    return $event;
                },
            ),
            'eventin/copy-event'           => array(
                'label'       => __( 'Copy an event', 'wp-event-solution' ),
                'description' => __( 'Make a copy of an event, with its tickets and details, as a new event.', 'wp-event-solution' ),
                'input'       => Abilities::schema( array( 'id' => $f['id'] ), array( 'id' ) ),
                'can'         => array( Rules::class, 'events' ),
                'current'     => $event,
                'run'         => function ( $input ) {
                    $copy = Abilities::route( 'GET', '/events/' . (int) $input['id'] . '/clone' );

                    return is_wp_error( $copy ) ? $copy : ReadTools::event( $copy );
                },
            ),
            'eventin/save-ticket'          => array(
                'label'       => __( 'Add or change a ticket type', 'wp-event-solution' ),
                'description' => __( 'Change a ticket type\'s name, price, quantity or how many one order may buy, or add a new one when slug is left out. Quantity cannot go below what is already sold. Sold counts stay as they are.', 'wp-event-solution' ),
                'destructive' => true,
                'input'       => Abilities::schema(
                    array(
                        'event_id' => $f['id'],
                        'slug'     => $text( 200 ) + array( 'description' => __( 'The ticket type to change, from get-event. Leave out to add a new one.', 'wp-event-solution' ) ),
                        'name'     => $text( 100 ) + array( 'minLength' => 1 ),
                        'price'    => array(
                            'type'    => 'number',
                            'minimum' => 0,
                        ),
                        'quantity' => array(
                            'type'    => 'integer',
                            'minimum' => 1,
                        ),
                        'min_per_order' => array(
                            'type'    => 'integer',
                            'minimum' => 1,
                        ),
                        'max_per_order' => array(
                            'type'    => 'integer',
                            'minimum' => 1,
                        ),
                    ),
                    array( 'event_id' )
                ),
                'can'         => array( Rules::class, 'events' ),
                'current'     => function ( $input ) use ( $event ) {
                    return self::ticket_limits_error( $input ) ?? $event( $input );
                },
                'run'         => array( self::class, 'save_ticket' ),
            ),
            'eventin/update-attendee'      => array(
                'label'       => __( 'Update an attendee', 'wp-event-solution' ),
                'description' => __( 'Change an attendee\'s name, email or phone, or mark their ticket used (checked in) or unused. Payment status is not changed here.', 'wp-event-solution' ),
                'destructive' => true,
                'input'       => Abilities::schema(
                    array(
                        'id'      => $f['id'],
                        'changes' => Abilities::schema(
                            array(
                                'name'          => $text( 100 ) + array( 'minLength' => 1 ),
                                'email'         => array(
                                    'type'   => 'string',
                                    'format' => 'email',
                                ),
                                'phone'         => $text( 40 ),
                                'ticket_status' => array(
                                    'type' => 'string',
                                    'enum' => array( 'used', 'unused' ),
                                ),
                            )
                        ),
                    ),
                    array( 'id', 'changes' )
                ),
                'can'         => array( Rules::class, 'attendees' ),
                'current'     => $attendee,
                'run'         => function ( $input ) {
                    $current = Abilities::route( 'GET', '/attendees/' . (int) $input['id'] );
                    if ( is_wp_error( $current ) ) {
                        return $current;
                    }

                    $map  = array(
                        'name'          => 'etn_name',
                        'email'         => 'etn_email',
                        'phone'         => 'etn_phone',
                        'ticket_status' => 'etn_attendeee_ticket_status',
                    );
                    $body = array( 'etn_status' => (string) ( $current['etn_status'] ?? '' ) );
                    foreach ( (array) $input['changes'] as $key => $value ) {
                        if ( isset( $map[ $key ] ) ) {
                            $body[ $map[ $key ] ] = $value;
                        }
                    }

                    $saved = Abilities::route( 'PUT', '/attendees/' . (int) $input['id'], $body );

                    return is_wp_error( $saved ) ? $saved : ReadTools::attendee_row( $saved );
                },
            ),
            'eventin/resend-ticket'        => array(
                'label'       => __( 'Email an attendee their ticket again', 'wp-event-solution' ),
                'description' => __( 'Send the attendee\'s ticket email again.', 'wp-event-solution' ),
                'effects'     => __( 'Eventin emails the ticket to the attendee.', 'wp-event-solution' ),
                'input'       => Abilities::schema( array( 'id' => $f['id'] ), array( 'id' ) ),
                'can'         => array( Rules::class, 'attendees' ),
                'current'     => $attendee,
                'run'         => function ( $input ) {
                    $sent = Abilities::route( 'GET', '/attendees/' . (int) $input['id'] . '/resend-ticket' );

                    return is_wp_error( $sent ) ? $sent : array( 'sent' => true );
                },
            ),
            'eventin/resend-order-tickets' => array(
                'label'       => __( 'Email a booking\'s tickets again', 'wp-event-solution' ),
                'description' => __( 'Send every ticket of a booking again.', 'wp-event-solution' ),
                'effects'     => __( 'Eventin emails the tickets to the buyer and attendees.', 'wp-event-solution' ),
                'input'       => Abilities::schema( array( 'id' => $f['id'] ), array( 'id' ) ),
                'can'         => array( Rules::class, 'orders' ),
                'current'     => function ( $input ) {
                    $row = Abilities::route( 'GET', '/orders/' . (int) $input['id'] );

                    return is_wp_error( $row ) ? $row : ReadTools::order_row( $row );
                },
                'run'         => function ( $input ) {
                    $sent = Abilities::route( 'GET', '/orders/' . (int) $input['id'] . '/resend-ticket' );

                    return is_wp_error( $sent ) ? $sent : array( 'sent' => true );
                },
            ),
            'eventin/create-schedule'      => array(
                'label'       => __( 'Create a schedule', 'wp-event-solution' ),
                'description' => __( 'Add a day agenda with time slots. Attach it to an event in the event\'s settings.', 'wp-event-solution' ),
                'input'       => Abilities::schema(
                    array(
                        'title'    => $text( 200 ) + array( 'minLength' => 1 ),
                        'date'     => $f['date'],
                        'day_name' => $text( 50 ),
                        'slots'    => array(
                            'type'     => 'array',
                            'items'    => $slot,
                            'maxItems' => 50,
                        ),
                    ),
                    array( 'title', 'date' )
                ),
                'can'         => array( Rules::class, 'schedules' ),
                'run'         => function ( $input ) {
                    $saved = Abilities::route(
                        'POST',
                        '/schedules',
                        array(
                            'program_title' => (string) $input['title'],
                            'date'          => (string) $input['date'],
                            'day_name'      => (string) ( $input['day_name'] ?? '' ),
                            'schedule_slot' => array_map( array( self::class, 'slot' ), (array) ( $input['slots'] ?? array() ) ),
                            'post_status'   => 'publish',
                        )
                    );

                    return is_wp_error( $saved ) ? $saved : ReadTools::schedule( $saved );
                },
            ),
            'eventin/update-schedule'      => array(
                'label'       => __( 'Update a schedule', 'wp-event-solution' ),
                'description' => __( 'Change a schedule\'s title, date or day name, or replace its time slots. Send only what changes; slots, when sent, replace all slots.', 'wp-event-solution' ),
                'destructive' => true,
                'input'       => Abilities::schema(
                    array(
                        'id'      => $f['id'],
                        'changes' => Abilities::schema(
                            array(
                                'title'    => $text( 200 ) + array( 'minLength' => 1 ),
                                'date'     => $f['date'],
                                'day_name' => $text( 50 ),
                                'slots'    => array(
                                    'type'     => 'array',
                                    'items'    => $slot,
                                    'maxItems' => 50,
                                ),
                            )
                        ),
                    ),
                    array( 'id', 'changes' )
                ),
                'can'         => array( Rules::class, 'schedules' ),
                'current'     => function ( $input ) {
                    $row = Abilities::route( 'GET', '/schedules/' . (int) $input['id'] );

                    return is_wp_error( $row ) ? $row : ReadTools::schedule( $row );
                },
                'run'         => array( self::class, 'update_schedule' ),
            ),
            'eventin/create-category'      => array(
                'label'       => __( 'Create an event category', 'wp-event-solution' ),
                'description' => __( 'Add an event category.', 'wp-event-solution' ),
                'input'       => Abilities::schema(
                    array(
                        'name'        => $text( 100 ) + array( 'minLength' => 1 ),
                        'description' => $text( 1000 ),
                        'parent'      => $f['id'],
                    ),
                    array( 'name' )
                ),
                'can'         => array( Rules::class, 'terms' ),
                'run'         => function ( $input ) {
                    $saved = Abilities::route( 'POST', '/event/categories', $input );

                    return is_wp_error( $saved ) ? $saved : ReadTools::term_row( $saved );
                },
            ),
            'eventin/update-category'      => array(
                'label'       => __( 'Rename an event category', 'wp-event-solution' ),
                'description' => __( 'Change an event category\'s name or description.', 'wp-event-solution' ),
                'destructive' => true,
                'input'       => Abilities::schema(
                    array(
                        'id'          => $f['id'],
                        'name'        => $text( 100 ) + array( 'minLength' => 1 ),
                        'description' => $text( 1000 ),
                    ),
                    array( 'id', 'name' )
                ),
                'can'         => array( Rules::class, 'terms' ),
                'current'     => function ( $input ) {
                    $row = Abilities::route( 'GET', '/event/categories/' . (int) $input['id'] );

                    return is_wp_error( $row ) ? $row : ReadTools::term_row( $row ) + array( 'description' => (string) ( $row['description'] ?? '' ) );
                },
                'run'         => function ( $input ) {
                    $saved = Abilities::route( 'PUT', '/event/categories/' . (int) $input['id'], array_diff_key( $input, array( 'id' => true ) ) );

                    return is_wp_error( $saved ) ? $saved : ReadTools::term_row( $saved );
                },
            ),
            'eventin/create-tag'           => array(
                'label'       => __( 'Create an event tag', 'wp-event-solution' ),
                'description' => __( 'Add an event tag.', 'wp-event-solution' ),
                'input'       => Abilities::schema( array( 'name' => $text( 100 ) + array( 'minLength' => 1 ) ), array( 'name' ) ),
                'can'         => array( Rules::class, 'terms' ),
                'run'         => function ( $input ) {
                    $saved = Abilities::route( 'POST', '/event/tags', $input );

                    return is_wp_error( $saved ) ? $saved : ReadTools::term_row( $saved );
                },
            ),
            'eventin/create-speaker'       => array(
                'label'       => __( 'Add a speaker or organizer', 'wp-event-solution' ),
                'description' => __( 'Add a speaker or organizer. Each one is a WordPress login. If the email already has an account, that account gets the role and its profile is replaced.', 'wp-event-solution' ),
                'effects'     => __( 'A new email gets a WordPress login with the Eventin Speaker or Organizer role. That role can publish posts and pages and upload files. No email is sent unless the site sends new-user emails. An email that already has an account gets the role added and its name and bio replaced. An admin account is refused.', 'wp-event-solution' ),
                'input'       => Abilities::schema(
                    array(
                        'name'        => $text( 100 ) + array( 'minLength' => 1 ),
                        'email'       => array(
                            'type'   => 'string',
                            'format' => 'email',
                        ),
                        'role'        => array(
                            'type' => 'string',
                            'enum' => array( 'speaker', 'organizer' ),
                        ),
                        'designation' => $text( 100 ),
                        'company'     => $text( 100 ),
                        'bio'         => $text( 5000 ),
                        'phone'       => $text( 40 ),
                    ),
                    array( 'name', 'email', 'role' )
                ),
                'can'         => array( Rules::class, 'create_speakers' ),
                'current'     => function ( $input ) {
                    return self::account_of( (string) $input['email'] );
                },
                'run'         => function ( $input ) {
                    // Read again here: the account may have changed since the preview.
                    $account = self::account_of( (string) $input['email'] );
                    if ( is_wp_error( $account ) ) {
                        return $account;
                    }

                    $saved = Abilities::route( 'POST', '/speakers', self::speaker_body( $input ) + array( 'category' => array( (string) $input['role'] ) ) );

                    return is_wp_error( $saved ) ? $saved : ReadTools::speaker_row( $saved );
                },
            ),
            'eventin/update-speaker'       => array(
                'label'       => __( 'Update a speaker or organizer', 'wp-event-solution' ),
                'description' => __( 'Change a speaker\'s or organizer\'s name, designation, company, bio or phone. Their email and role are changed in the dashboard.', 'wp-event-solution' ),
                'destructive' => true,
                'input'       => Abilities::schema(
                    array(
                        'id'      => $f['id'],
                        'changes' => Abilities::schema(
                            array(
                                'name'        => $text( 100 ) + array( 'minLength' => 1 ),
                                'designation' => $text( 100 ),
                                'company'     => $text( 100 ),
                                'bio'         => $text( 5000 ),
                                'phone'       => $text( 40 ),
                            )
                        ),
                    ),
                    array( 'id', 'changes' )
                ),
                'can'         => array( Rules::class, 'manage_speakers' ),
                'current'     => function ( $input ) {
                    $row = Abilities::route( 'GET', '/speakers/' . (int) $input['id'] );

                    return is_wp_error( $row ) ? $row : ReadTools::speaker_row( $row );
                },
                'run'         => function ( $input ) {
                    $current = Abilities::route( 'GET', '/speakers/' . (int) $input['id'] );
                    if ( is_wp_error( $current ) ) {
                        return $current;
                    }

                    // The route writes these on every save and blanks the ones left out,
                    // so the photo, logo and bio go back as they are.
                    $keep  = array_intersect_key( $current, array_flip( array( 'email', 'date', 'designation', 'company_name', 'company_url', 'summary', 'image', 'image_id', 'company_logo', 'company_logo_id' ) ) );
                    $saved = Abilities::route( 'PUT', '/speakers/' . (int) $input['id'], self::speaker_body( (array) $input['changes'] ) + $keep );

                    return is_wp_error( $saved ) ? $saved : ReadTools::speaker_row( $saved );
                },
            ),
        );
    }

    /**
     * An event as the preview shows it, read through the route.
     *
     * @param int $id Event id.
     * @return array|WP_Error
     */
    public static function current_event( int $id ) {
        $event = Abilities::route( 'GET', '/events/' . $id );

        return is_wp_error( $event ) ? $event : ReadTools::event( $event );
    }

    /**
     * Save changes to an event. The route requires the title, timezone, dates and times
     * on every save, and deletes the featured image when no banner is sent, so those go
     * back as they are unless they change.
     *
     * @param int   $id   Event id.
     * @param array $body Route fields to change.
     * @return array|WP_Error The route's event.
     */
    public static function save_event( int $id, array $body ) {
        $current = Abilities::route( 'GET', '/events/' . $id );
        if ( is_wp_error( $current ) ) {
            return $current;
        }

        $required = array_intersect_key( $current, array_flip( array( 'title', 'timezone', 'start_date', 'end_date', 'start_time', 'end_time', 'event_banner' ) ) );
        // The thumbnail first: an image changed in the WordPress editor leaves old banner meta behind.
        $required['event_banner_id'] = (int) get_post_thumbnail_id( $id ) ?: (int) ( $current['event_banner_id'] ?? 0 );

        $was   = get_post_status( $id );
        $saved = Abilities::route( 'PUT', '/events/' . $id, $body + $required );
        // The route turns a published event back to draft on any save by a role that may
        // not publish. Say so, instead of letting the event go offline without a word.
        if ( ! is_wp_error( $saved ) && 'publish' === $was && 'publish' !== get_post_status( $id ) ) {
            $saved['mcp_unpublished'] = true;
        }

        return $saved;
    }

    /**
     * A tool result with a notice when the save took a published event offline.
     *
     * @param array $result Tool result.
     * @param array $saved  What save_event() returned.
     * @return array
     */
    public static function with_notice( array $result, array $saved ): array {
        if ( ! empty( $saved['mcp_unpublished'] ) ) {
            $result['notice'] = __( 'Saved, but the event is now a draft: your role may not publish events on this site. A site admin can publish it again.', 'wp-event-solution' );
        }

        return $result;
    }

    /**
     * A new address laid over the stored location. The route stores location whole, so the
     * online join link of a hybrid event stays; the map pin goes, since it was for the old address.
     *
     * @param int    $id      Event id.
     * @param string $address New address.
     * @return array
     */
    public static function moved_location( int $id, string $address ): array {
        $stored = get_post_meta( $id, 'etn_event_location', true );
        $stored = is_array( $stored ) ? $stored : array();
        if ( (string) ( $stored['address'] ?? '' ) === $address ) {
            return $stored;
        }

        return array( 'address' => $address ) + array_diff_key( $stored, array_flip( array( 'address', 'place_id', 'latitude', 'longitude' ) ) );
    }

    /**
     * Refuse a recurring event or one of its dates: a change there moves the whole series.
     *
     * @param int $id Event id.
     * @return WP_Error|null
     */
    public static function refuse_series( int $id ) {
        $recurring = get_post_meta( $id, 'recurring_enabled', true );
        if ( wp_get_post_parent_id( $id ) || ( $recurring && 'no' !== $recurring ) ) {
            return new WP_Error( 'use_dashboard', __( 'This event repeats, and a change here can move every date of the series. Make it in the Eventin dashboard.', 'wp-event-solution' ) );
        }

        return null;
    }

    /**
     * The event route body from tool fields.
     *
     * @param array $input Tool fields.
     * @return array
     */
    public static function event_body( array $input ): array {
        $body = array_intersect_key( $input, array_flip( array( 'title', 'description', 'excerpt', 'start_date', 'end_date', 'start_time', 'end_time', 'timezone', 'categories', 'tags', 'registration_deadline' ) ) );
        if ( isset( $input['location'] ) ) {
            $body['location'] = array( 'address' => (string) $input['location'] );
        }

        return $body;
    }

    /**
     * A stored ticket row for a new ticket type.
     *
     * @param array $ticket name, price, quantity.
     * @return array
     */
    public static function new_ticket( array $ticket ): array {
        $quantity = (int) $ticket['quantity'];

        return array(
            'etn_ticket_name'        => (string) $ticket['name'],
            'etn_ticket_slug'        => sanitize_title( $ticket['name'] ) . '-' . strtolower( wp_generate_password( 6, false ) ),
            'etn_ticket_price'       => (float) $ticket['price'],
            'etn_avaiilable_tickets' => $quantity,
            'etn_sold_tickets'       => 0,
            'etn_min_ticket'         => (int) ( $ticket['min_per_order'] ?? 1 ),
            'etn_max_ticket'         => (int) ( $ticket['max_per_order'] ?? $quantity ),
        );
    }

    /**
     * Whether the per-order limits a save would leave make sense. Checked only when a
     * limit is sent, so an old row with odd limits can still be renamed. Shared stock
     * and unlimited tickets have no quantity of their own to compare with.
     *
     * @param array $input Tool input.
     * @return WP_Error|null
     */
    public static function ticket_limits_error( array $input ) {
        if ( ! isset( $input['min_per_order'] ) && ! isset( $input['max_per_order'] ) ) {
            return null;
        }

        $row  = array();
        $slug = (string) ( $input['slug'] ?? '' );
        foreach ( (array) get_post_meta( (int) $input['event_id'], 'etn_ticket_variations', true ) as $stored ) {
            if ( is_array( $stored ) && '' !== $slug && ( $stored['etn_ticket_slug'] ?? '' ) === $slug ) {
                $row = $stored;
            }
        }
        if ( '' !== $slug && ! $row ) {
            return null; // save_ticket() answers not_found.
        }

        $quantity = (int) ( $input['quantity'] ?? $row['etn_avaiilable_tickets'] ?? 0 );
        $min      = (int) ( $input['min_per_order'] ?? $row['etn_min_ticket'] ?? 1 );
        // As save_ticket() does: a new quantity lowers the saved maximum to fit.
        $saved    = (int) ( $row['etn_max_ticket'] ?? $quantity );
        $max      = (int) ( $input['max_per_order'] ?? ( isset( $input['quantity'] ) ? min( $saved, $quantity ) : $saved ) );
        $own_cap  = $quantity > 0 && empty( $row['etn_unlimited_tickets'] ) && ! rest_sanitize_boolean( get_post_meta( (int) $input['event_id'], 'etn_enable_global_stock', true ) );

        if ( $min > $max || ( $own_cap && $max > $quantity ) ) {
            return new WP_Error( 'invalid_input', __( 'Per order, the minimum must not be above the maximum, and the maximum must not be above the quantity.', 'wp-event-solution' ) );
        }

        return null;
    }

    /**
     * Change one ticket type or add one. The stored rows go back whole, so sold counts
     * and fields this tool does not know stay as they are.
     *
     * @param array $input Tool input.
     * @return array|WP_Error
     */
    public static function save_ticket( array $input ) {
        $id      = (int) $input['event_id'];
        $current = self::current_event( $id );
        if ( is_wp_error( $current ) ) {
            return $current;
        }

        $refused = self::refuse_series( $id );
        if ( $refused ) {
            return $refused;
        }

        $rows = get_post_meta( $id, 'etn_ticket_variations', true );
        $rows = is_array( $rows ) ? array_values( $rows ) : array();
        $slug = (string) ( $input['slug'] ?? '' );

        if ( '' === $slug ) {
            if ( ! isset( $input['name'], $input['price'], $input['quantity'] ) ) {
                return new WP_Error( 'invalid_input', __( 'A new ticket type needs name, price and quantity.', 'wp-event-solution' ) );
            }
            $rows[] = self::new_ticket( $input );
        } else {
            $found     = false;
            $real_sold = (array) \Etn\Utils\Helper::etn_get_sold_tickets_by_event( $id );
            foreach ( $rows as &$row ) {
                if ( is_array( $row ) && ( $row['etn_ticket_slug'] ?? '' ) === $slug ) {
                    $found = true;
                    // The save recounts sold tickets from bookings (EventController), so check that count too.
                    $sold = max( (int) ( $row['etn_sold_tickets'] ?? 0 ), (int) ( $real_sold[ $slug ] ?? 0 ) );
                    if ( isset( $input['quantity'] ) && (int) $input['quantity'] < $sold ) {
                        /* translators: %d: tickets already sold */
                        return new WP_Error( 'below_sold', sprintf( __( '%d of these tickets are already sold, so the quantity cannot go lower.', 'wp-event-solution' ), $sold ) );
                    }
                    if ( isset( $input['name'] ) ) {
                        $row['etn_ticket_name'] = (string) $input['name'];
                    }
                    if ( isset( $input['price'] ) ) {
                        $row['etn_ticket_price'] = (float) $input['price'];
                    }
                    if ( isset( $input['quantity'] ) ) {
                        $row['etn_avaiilable_tickets'] = (int) $input['quantity'];
                        $row['etn_max_ticket']         = min( (int) ( $row['etn_max_ticket'] ?? $input['quantity'] ), (int) $input['quantity'] );
                    }
                    if ( isset( $input['min_per_order'] ) ) {
                        $row['etn_min_ticket'] = (int) $input['min_per_order'];
                    }
                    if ( isset( $input['max_per_order'] ) ) {
                        $row['etn_max_ticket'] = (int) $input['max_per_order'];
                    }
                }
            }
            unset( $row );

            if ( ! $found ) {
                return new WP_Error( 'not_found', __( 'This event has no ticket type with that slug. Read it with get-event.', 'wp-event-solution' ) );
            }
        }

        $limits = self::ticket_limits_error( $input );
        if ( $limits ) {
            return $limits;
        }

        $saved = self::save_event( $id, array( 'ticket_variations' => $rows ) );

        return is_wp_error( $saved ) ? $saved : self::with_notice( array( 'ticket_types' => ReadTools::event( $saved )['ticket_types'] ), $saved );
    }

    /**
     * A schedule slot as the route stores it.
     *
     * @param array $slot Tool slot.
     * @return array
     */
    public static function slot( array $slot ): array {
        return array(
            'etn_shedule_start_time' => (string) $slot['start_time'],
            'etn_shedule_end_time'   => (string) $slot['end_time'],
            'etn_schedule_topic'     => (string) $slot['topic'],
            'etn_shedule_room'       => (string) ( $slot['room'] ?? '' ),
            'etn_shedule_objective'  => (string) ( $slot['objective'] ?? '' ),
            'speakers'               => array_map( 'intval', (array) ( $slot['speakers'] ?? array() ) ),
        );
    }

    /**
     * Update a schedule. The route empties the slots and publishes the post when a field
     * is left out, so every field goes back with the changes laid over it.
     *
     * @param array $input Tool input.
     * @return array|WP_Error
     */
    public static function update_schedule( array $input ) {
        $id      = (int) $input['id'];
        $current = Abilities::route( 'GET', '/schedules/' . $id );
        if ( is_wp_error( $current ) ) {
            return $current;
        }

        $changes = (array) $input['changes'];
        $body    = array(
            'program_title'           => (string) ( $changes['title'] ?? $current['program_title'] ?? '' ),
            'date'                    => (string) ( $changes['date'] ?? $current['date'] ?? '' ),
            'day_name'                => (string) ( $changes['day_name'] ?? $current['day_name'] ?? '' ),
            'schedule_slot'           => isset( $changes['slots'] ) ? array_map( array( self::class, 'slot' ), (array) $changes['slots'] ) : (array) ( $current['schedule_slot'] ?? array() ),
            'hide_date_on_event_page' => $current['hide_date_on_event_page'] ?? false,
            'post_status'             => (string) get_post_status( $id ),
        );

        $saved = Abilities::route( 'PUT', '/schedules/' . $id, $body );

        return is_wp_error( $saved ) ? $saved : ReadTools::schedule( $saved );
    }

    /**
     * What an email's account is today, for the speaker preview. An admin account is
     * refused: a line hidden in an attendee's answer could otherwise rename the owner.
     *
     * @param string $email Email.
     * @return array|WP_Error
     */
    public static function account_of( string $email ) {
        $user = get_user_by( 'email', $email );
        if ( ! $user ) {
            return array( 'account' => 'new' );
        }

        if ( user_can( $user, 'manage_options' ) ) {
            return new WP_Error( 'use_dashboard', __( 'This email belongs to a site admin. Add them as a speaker in the Eventin dashboard.', 'wp-event-solution' ) );
        }

        return array(
            'account' => 'existing',
            'roles'   => array_values( (array) $user->roles ),
        );
    }

    /**
     * The speaker route body from tool fields.
     *
     * @param array $input Tool fields.
     * @return array
     */
    public static function speaker_body( array $input ): array {
        $map  = array(
            'name'        => 'name',
            'email'       => 'email',
            'designation' => 'designation',
            'company'     => 'company_name',
            'bio'         => 'summary',
            'phone'       => 'phone',
        );
        $body = array();
        foreach ( $map as $from => $to ) {
            if ( isset( $input[ $from ] ) ) {
                $body[ $to ] = $input[ $from ];
            }
        }

        return $body;
    }
}
