<?php

namespace Eventin\Admin;

defined( 'ABSPATH' ) || exit;

use Eventin\Interfaces\HookableInterface;

/**
 * Quick links for Eventin.
 *
 * 1. Plugins page: Dashboard / Ask AI / Docs / Get Eventin Pro on the Eventin row,
 *    and Dashboard / Ask AI / Docs on the Eventin Pro row.
 * 2. Admin bar: an "Eventin" menu with Settings, Events, Attendees, Bookings.
 *
 * @package Eventin/Admin
 */
class QuickLinks implements HookableInterface {
    const DOCS_URL    = 'https://themewinter.com/docs/plugins/docs-category/eventin/';
    const PRICING_URL = 'https://themewinter.com/eventin/pricing/';

    /**
     * Register hooks
     *
     * @return void
     */
    public function register_hooks(): void {
        add_filter( 'plugin_action_links_' . plugin_basename( \Wpeventin::plugin_file() ), [ $this, 'free_plugin_links' ] );
        add_action( 'admin_bar_menu', [ $this, 'admin_bar_menu' ], 80 );

        if ( class_exists( 'Wpeventin_Pro' ) && method_exists( 'Wpeventin_Pro', 'plugin_file' ) ) {
            add_filter( 'plugin_action_links_' . plugin_basename( \Wpeventin_Pro::plugin_file() ), [ $this, 'pro_plugin_links' ] );
        }
    }

    /**
     * Links on the Eventin row of the Plugins page.
     *
     * @param array $links
     *
     * @return array
     */
    public function free_plugin_links( $links ) {
        $links = array_merge( $this->common_links(), (array) $links );

        if ( ! class_exists( 'Wpeventin_Pro' ) ) {
            $links['etn_go_pro'] = sprintf(
                '<a href="%s" target="_blank" rel="noopener noreferrer" style="color: #d63638; font-weight: 600;">%s</a>',
                esc_url( self::PRICING_URL ),
                esc_html__( 'Get Eventin Pro', 'wp-event-solution' )
            );
        }

        return $links;
    }

    /**
     * Links on the Eventin Pro row of the Plugins page.
     *
     * @param array $links
     *
     * @return array
     */
    public function pro_plugin_links( $links ) {
        return array_merge( $this->common_links(), (array) $links );
    }

    /**
     * Dashboard + Ask AI + Docs links.
     *
     * Shown before WordPress's own links, so the row reads:
     * Dashboard | Ask AI | Docs | Deactivate | Get Eventin Pro
     *
     * @return array
     */
    private function common_links() {
        $links = [];

        // Same capability as the Dashboard and Ask AI menu items (core/Admin/Menu.php).
        if ( current_user_can( 'etn_manage_dashboard' ) ) {
            $links['etn_dashboard'] = sprintf(
                '<a href="%s">%s</a>',
                esc_url( admin_url( 'admin.php?page=eventin#/dashboard' ) ),
                esc_html__( 'Dashboard', 'wp-event-solution' )
            );

            $links['etn_ask_ai'] = sprintf(
                '<a href="%s">%s</a>',
                esc_url( admin_url( 'admin.php?page=eventin#/ask-ai' ) ),
                esc_html__( 'Ask AI', 'wp-event-solution' )
            );
        }

        $links['etn_docs'] = sprintf(
            '<a href="%s" target="_blank" rel="noopener noreferrer">%s</a>',
            esc_url( self::DOCS_URL ),
            esc_html__( 'Docs', 'wp-event-solution' )
        );

        return $links;
    }

    /**
     * Add the Eventin menu to the admin bar.
     *
     * @param \WP_Admin_Bar $admin_bar
     *
     * @return void
     */
    public function admin_bar_menu( $admin_bar ) {
        if ( ! is_user_logged_in() || ! is_admin_bar_showing() ) {
            return;
        }

        $items = [
            'settings'  => [ __( 'Settings', 'wp-event-solution' ), 'etn_manage_setting', '#/settings' ],
            'events'    => [ __( 'Events', 'wp-event-solution' ), 'etn_manage_event', '#/events' ],
            'attendees' => [ __( 'Attendees', 'wp-event-solution' ), 'etn_manage_attendee', '#/attendees' ],
            'bookings'  => [ __( 'Bookings', 'wp-event-solution' ), 'etn_manage_order', '#/bookings' ],
        ];

        $items = array_filter( $items, function ( $item ) {
            return current_user_can( $item[1] );
        } );

        if ( empty( $items ) ) {
            return;
        }

        // Same white logo as the left admin menu. Inline style because the
        // dashboard's CSS reset makes every <img> display:block.
        $icon = sprintf(
            '<img src="%s" alt="" style="display:inline-block;width:14px;height:18px;margin:0 6px 0 0;vertical-align:middle;position:relative;top:-2px;">',
            esc_attr( Menu::get_eventin_menu_icon() )
        );

        $admin_bar->add_node( [
            'id'    => 'eventin',
            'title' => $icon . esc_html__( 'Eventin', 'wp-event-solution' ),
            'href'  => esc_url( admin_url( 'admin.php?page=eventin' . reset( $items )[2] ) ),
        ] );

        foreach ( $items as $key => $item ) {
            $admin_bar->add_node( [
                'parent' => 'eventin',
                'id'     => 'eventin-' . $key,
                'title'  => esc_html( $item[0] ),
                'href'   => esc_url( admin_url( 'admin.php?page=eventin' . $item[2] ) ),
            ] );
        }
    }
}
