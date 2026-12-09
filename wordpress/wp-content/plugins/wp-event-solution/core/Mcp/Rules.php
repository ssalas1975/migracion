<?php
/**
 * Which tools a role opens
 *
 * @package Eventin
 */

namespace Eventin\Mcp;

use Etn\Utils\Helper;
use Eventin\AccessControl\Ownership;

defined( 'ABSPATH' ) || exit;

/**
 * Each rule is the capability the tool's own route checks, so the AI is offered only
 * what the person's dashboard role can already do. The route still decides per item.
 */
class Rules {

    /**
     * Site admins.
     *
     * @return bool
     */
    public static function admin(): bool {
        return current_user_can( 'manage_options' );
    }

    /**
     * Events, tickets, categories and tags (EventController).
     *
     * @return bool
     */
    public static function events(): bool {
        return current_user_can( 'etn_manage_event' );
    }

    /**
     * Categories and tags can be changed (EventCategoryController, EventTagController).
     *
     * @return bool
     */
    public static function terms(): bool {
        return self::events() && current_user_can( 'manage_categories' ) && ! Helper::is_vendor_terms_locked();
    }

    /**
     * Attendees (AttendeeController).
     *
     * @return bool
     */
    public static function attendees(): bool {
        return current_user_can( 'etn_manage_attendee' );
    }

    /**
     * Bookings (OrderController).
     *
     * @return bool
     */
    public static function orders(): bool {
        return current_user_can( 'etn_manage_order' );
    }

    /**
     * Speakers and organizers (SpeakerController).
     *
     * @return bool
     */
    public static function speakers(): bool {
        return current_user_can( 'etn_manage_organizer' ) || current_user_can( 'etn_manage_event' );
    }

    /**
     * Speakers and organizers can be added or changed. Vendors may only view them.
     *
     * @return bool
     */
    public static function manage_speakers(): bool {
        return self::speakers() && ! Helper::is_vendor_user( get_current_user_id() );
    }

    /**
     * A new speaker or organizer is a WordPress login, so this is the speaker route's own
     * account rule (SpeakerController::check_user_creation_permission(), with a role sent):
     * roles that grant nothing the caller lacks, or create_users and promote_users. Authors
     * and contributors would always be refused, so they are not offered the tool.
     *
     * @return bool
     */
    public static function create_speakers(): bool {
        if ( ! self::manage_speakers() ) {
            return false;
        }

        return Ownership::can_grant_roles( array( 'etn-speaker', 'etn-organizer' ) )
            || ( current_user_can( 'create_users' ) && current_user_can( 'promote_users' ) );
    }

    /**
     * Schedules (ScheduleController).
     *
     * @return bool
     */
    public static function schedules(): bool {
        return current_user_can( 'etn_manage_schedule' );
    }
}
