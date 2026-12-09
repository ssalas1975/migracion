<?php

namespace Eventin\Blocks;

defined( 'ABSPATH' ) || exit;

use Eventin\Interfaces\HookableInterface;

/**
 * Hides empty sections of a builder template on the public event page.
 *
 * Example: an event with no FAQ used to show a "Frequently Asked Questions"
 * heading with nothing under it, and an event with no organizer showed
 * "Our Organizer" + "No organizer found".
 *
 * How it works (render_block runs inner blocks first):
 *   1. An empty data block (FAQ, organizer, speakers, ...) is replaced by an
 *      invisible marker.
 *   2. An Eventin container that holds nothing but headings and that marker
 *      is replaced by the marker too, so its heading disappears with it and
 *      the parent container can be checked the same way.
 *
 * Only on the public single event page; the editor and template previews keep
 * every section so designers can see them.
 */
class EmptySectionPruner implements HookableInterface {
    const MARKER = '<!-- etn-empty-section -->';

    /**
     * Data blocks that can be empty for an event.
     *
     * @var string[]
     */
    const DATA_BLOCKS = [
        'eventin-pro/event-faq',
        'eventin-pro/event-organizer',
        'eventin-pro/event-speaker',
        'eventin-pro/event-schedule',
        'eventin-pro/event-rsvp',
        'eventin-pro/event-attendee',
        'eventin-pro/related-events',
    ];

    /**
     * Register hooks
     *
     * @return void
     */
    public function register_hooks(): void {
        add_filter( 'render_block', [ $this, 'prune' ], 10, 2 );
    }

    /**
     * Replace empty data blocks and the sections around them with the marker.
     *
     * @param string $content Rendered block HTML.
     * @param array  $block   Parsed block.
     *
     * @return string
     */
    public function prune( $content, $block ) {
        if ( is_admin() || ! is_singular( 'etn' ) ) {
            return $content;
        }

        $name = $block['blockName'] ?? '';

        if ( in_array( $name, self::DATA_BLOCKS, true ) ) {
            return $this->is_empty_data_block( $content ) ? self::MARKER : $content;
        }

        if ( 'eventin-pro/container' !== $name || false === strpos( $content, self::MARKER ) ) {
            return $content;
        }

        // A heading right before an empty block is that block's title
        // ("Schedule" above an empty schedule), so it goes too.
        $content = preg_replace(
            // The heading body may not contain another <h..> or </h..> tag, so
            // a match can never stretch from an earlier heading over real content.
            '#<h[1-6]\b[^>]*>(?:(?!</?h[1-6]\b).)*</h[1-6]>\s*((?:<style\b[^>]*>(?:(?!</style>).)*</style>\s*)*)' . preg_quote( self::MARKER, '#' ) . '#is',
            '$1' . self::MARKER,
            $content
        );

        if ( '' === $this->visible_text( $content, true ) && ! $this->has_media( $content ) ) {
            return self::MARKER;
        }

        return $content;
    }

    /**
     * Drop list items whose same-page link points at nothing.
     *
     * Template tab bars are plain lists of "#speaker", "#faq" ... links. Once an
     * empty section is hidden (or a design never had the anchor) the tab would
     * jump nowhere, so it is removed. Runs on the whole rendered template.
     *
     * @param string $html Rendered template HTML.
     *
     * @return string
     */
    public static function remove_dead_anchor_items( $html ) {
        return preg_replace_callback(
            '#<li\b[^>]*>\s*<a\b[^>]*\bhref=["\']\#([\w-]+)["\'][^>]*>(?:(?!</?li\b).)*</li>#is',
            function ( $match ) use ( $html ) {
                $has_target = preg_match( '#\bid=["\']' . preg_quote( $match[1], '#' ) . '["\']#', $html );

                return $has_target ? $match[0] : '';
            },
            $html
        );
    }

    /**
     * Whether a data block printed nothing, or only its "No ... found" message.
     *
     * @param string $content Rendered block HTML.
     *
     * @return bool
     */
    private function is_empty_data_block( $content ) {
        if ( $this->has_media( $content ) ) {
            return false;
        }

        $text = $this->visible_text( $content, false );

        $empty_messages = [
            '',
            __( 'No FAQ found!', 'wp-event-solution' ),
            __( 'No organizer found', 'wp-event-solution' ),
            __( 'No speakers found', 'wp-event-solution' ),
            __( 'No attendee found', 'wp-event-solution' ),
            __( 'No events found', 'wp-event-solution' ),
        ];

        return in_array( $text, $empty_messages, true );
    }

    /**
     * Text a visitor would read, without <style>/<script> and, optionally,
     * without headings.
     *
     * @param string $html          HTML.
     * @param bool   $skip_headings Drop h1-h6 elements first.
     *
     * @return string
     */
    private function visible_text( $html, $skip_headings ) {
        $html = preg_replace( '#<(style|script)\b[^>]*>.*?</\1>#is', '', $html );

        if ( $skip_headings ) {
            $html = preg_replace( '#<h[1-6]\b[^>]*>.*?</h[1-6]>#is', '', $html );
        }

        return trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( $html ) ) ) );
    }

    /**
     * Whether the HTML shows something without text (image, form, embed).
     *
     * @param string $html HTML.
     *
     * @return bool
     */
    private function has_media( $html ) {
        return (bool) preg_match( '#<(img|iframe|video|form|input|select|textarea|canvas)\b#i', $html );
    }
}
