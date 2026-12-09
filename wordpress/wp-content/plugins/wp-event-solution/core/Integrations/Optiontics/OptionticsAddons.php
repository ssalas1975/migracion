<?php
/**
 * Single trust boundary between Eventin and the Optiontics option engine.
 *
 * Every reference to an `Optiontics\*` symbol lives in this class. If Optiontics
 * refactors, only this file changes; the rest of Eventin talks to plain arrays.
 *
 * @package Eventin\Integrations\Optiontics
 */

namespace Eventin\Integrations\Optiontics;

defined( 'ABSPATH' ) || exit;

/**
 * Adapter for reading Optiontics Option Blocks and re-pricing selections.
 */
class OptionticsAddons {

    /**
     * Field types priced per stored choice; the shopper picks one of the choice values.
     * Mirrors Optiontics' own Selection_Authority type sets.
     */
    const CHOICE_TYPES = [ 'checkbox', 'radio', 'select', 'toggle', 'switch', 'button-group', 'button_group', 'font-picker', 'color_swatch', 'image_swatch' ];

    /**
     * Numeric inputs priced from the first choice: once, or × the entered number when per_unit.
     */
    const FLAT_TYPES = [ 'number', 'range' ];

    /**
     * Free-text inputs: the entered value is kept, the price is always zero.
     */
    const TEXT_TYPES = [ 'textfield', 'text', 'textarea', 'email', 'telephone', 'tel' ];

    /**
     * Display-only types: shown on the form, never priced, never hold a value.
     */
    const LAYOUT_TYPES = [ 'heading' ];

    /**
     * Optional test seam: fn(int $block_id): array<field>.
     *
     * @var callable|null
     */
    private $fields_provider = null;

    /**
     * True only when Optiontics is active AND speaks the contract we built against.
     *
     * @return bool
     */
    public function is_available(): bool {
        return defined( 'OPTIONTICS_INTEGRATION_API_VERSION' )
            && 2 === (int) constant( 'OPTIONTICS_INTEGRATION_API_VERSION' )
            && class_exists( \Optiontics\Models\Block_Model::class )
            && class_exists( \Optiontics\Core\FieldUnits\Pricing\Pricing_Engine::class )
            && class_exists( \Optiontics\Core\FieldUnits\DTO\Field_Definition::class );
    }

    /**
     * Whether the site owner has enabled the Optiontics integration on the
     * Extensions page. This is the global kill-switch, independent of the
     * per-event master switch ({@see addons_enabled()}) and plugin availability.
     *
     * Mirrors the admin extensions store rule (`status !== 'off'`): an explicit
     * choice wins; when the user has never toggled, default to enabled if the
     * plugin is active — consistent with how other integrations auto-enable on
     * active dependencies.
     *
     * @return bool
     */
    public function integration_enabled(): bool {
        $settings = get_option( 'etn_addons_options', [] );

        if ( isset( $settings['optiontics'] ) ) {
            return 'on' === $settings['optiontics'];
        }

        // Never toggled: follow the auto-enable default — on when the plugin is active.
        return $this->is_available();
    }

    /**
     * All Optiontics blocks whose product_type targets Eventin (regardless of
     * specific event assignment). Used in the admin ticket modal so only
     * Eventin-relevant blocks appear in the add-ons dropdown.
     *
     * @return array<int, array{id: int, title: string}>
     */
    public function get_eventin_blocks(): array {
        if ( ! $this->is_available() ) {
            return [];
        }

        $blocks = get_posts(
            [
                'post_type'      => 'optiontics-block',
                'post_status'    => 'publish',
                'posts_per_page' => -1,
                'fields'         => 'ids',
                'no_found_rows'  => true,
            ]
        );

        $eventin_blocks = [];

        foreach ( $blocks as $block_id ) {
            try {
                $block = new \Optiontics\Models\Block_Model( (int) $block_id );
            } catch ( \Throwable $e ) {
                continue;
            }

            $type = (string) $block->product_type;

            if ( in_array( $type, [ 'all_eventin_events', 'specific_eventin_events' ], true ) ) {
                $eventin_blocks[] = [
                    'id'    => (int) $block_id,
                    'title' => get_the_title( $block_id ),
                ];
            }
        }

        return $eventin_blocks;
    }

    /**
     * Eventin blocks actually assigned to a given event, with titles, for the
     * Advanced-tab per-ticket selector.
     *
     * Unlike {@see get_eventin_blocks()} this honours each block's include/exclude
     * targeting: only blocks that resolve to this event are returned. When
     * $event_id is 0 (a not-yet-saved event) only blanket `all_eventin_events`
     * blocks can apply, so those are returned.
     *
     * @param int $event_id Eventin event post ID (0 for an unsaved event).
     * @return array<int, array{id: int, title: string}>
     */
    public function blocks_for_event( int $event_id = 0 ): array {
        if ( ! $this->is_available() ) {
            return [];
        }

        $ids = $event_id > 0 ? $this->event_block_ids( $event_id ) : $this->all_event_block_ids();

        $out = [];

        foreach ( $ids as $id ) {
            $out[] = [
                'id'    => (int) $id,
                'title' => get_the_title( (int) $id ),
            ];
        }

        return $out;
    }

    /**
     * IDs of every published block targeting `all_eventin_events`. These apply to
     * any event, including one that has not been saved yet (no exclude list can
     * reference it), so they seed the Advanced-tab selector on the create screen.
     *
     * @return int[]
     */
    private function all_event_block_ids(): array {
        $blocks = get_posts(
            [
                'post_type'      => 'optiontics-block',
                'post_status'    => 'publish',
                'posts_per_page' => -1,
                'fields'         => 'ids',
                'no_found_rows'  => true,
            ]
        );

        $ids = [];

        foreach ( $blocks as $block_id ) {
            try {
                $block = new \Optiontics\Models\Block_Model( (int) $block_id );
            } catch ( \Throwable $e ) {
                continue;
            }

            if ( 'all_eventin_events' === (string) $block->product_type ) {
                $ids[] = (int) $block_id;
            }
        }

        return $ids;
    }

    /**
     * Inject a fake fields provider so unit tests need no live Optiontics install.
     *
     * @param callable $provider fn(int $block_id): array<field>.
     * @return void
     */
    public function set_fields_provider( callable $provider ): void {
        $this->fields_provider = $provider;
    }

    /**
     * Whether the Optiontics add-ons master switch is enabled for this event.
     *
     * Mirrors the Advanced-tab toggle, stored as the `optiontics_addons` event meta.
     * When off (the default), the purchase page shows no option fields for the event,
     * even if its tickets have blocks assigned. Defaults off for existing events.
     *
     * @param int $event_id Eventin event post ID.
     * @return bool
     */
    public function addons_enabled( int $event_id ): bool {
        return $event_id > 0 && (bool) get_post_meta( $event_id, 'optiontics_addons', true );
    }

    /**
     * Optiontics Option Block IDs that target the given Eventin event.
     *
     * Resolves event-level assignments authored on the Optiontics side via a block's
     * `product_type` + include/exclude meta:
     *  - 'all_eventin_events'      → applies unless the event is in exclude_products.
     *  - 'specific_eventin_events' → applies when the event is in include_products.
     *
     * @param int $event_id Eventin event post ID.
     * @return int[]
     */
    public function event_block_ids( int $event_id ): array {
        if ( ! $event_id || ! $this->is_available() ) {
            return [];
        }

        $blocks = get_posts(
            [
                'post_type'      => 'optiontics-block',
                'post_status'    => 'publish',
                'posts_per_page' => -1,
                'fields'         => 'ids',
                'no_found_rows'  => true,
            ]
        );

        $ids = [];

        foreach ( $blocks as $block_id ) {
            try {
                $block = new \Optiontics\Models\Block_Model( (int) $block_id );
            } catch ( \Throwable $e ) {
                continue;
            }

            $type = (string) $block->product_type;

            if ( 'all_eventin_events' === $type ) {
                $exclude = array_map( 'absint', (array) $block->exclude_products );
                if ( ! in_array( $event_id, $exclude, true ) ) {
                    $ids[] = (int) $block_id;
                }
            } elseif ( 'specific_eventin_events' === $type ) {
                $include = array_map( 'absint', (array) $block->include_products );
                if ( in_array( $event_id, $include, true ) ) {
                    $ids[] = (int) $block_id;
                }
            }
        }

        return $ids;
    }

    /**
     * Return normalized field definitions for a block (for rendering in React).
     *
     * Each field: { node_id, title, field_type, is_required, choices: [ { value, price, price_type } ] }.
     *
     * @param int $block_id Optiontics Option Block post ID.
     * @return array<int, array<string, mixed>>
     */
    public function get_block_fields( int $block_id ): array {
        if ( $this->fields_provider ) {
            return ( $this->fields_provider )( $block_id );
        }

        if ( ! $this->is_available() ) {
            return [];
        }

        try {
            $block = new \Optiontics\Models\Block_Model( $block_id );
            $raw   = $block->fields;
        } catch ( \Throwable $e ) {
            return [];
        }

        $raw = is_string( $raw ) ? json_decode( $raw, true ) : $raw;

        if ( ! is_array( $raw ) ) {
            return [];
        }

        $out = [];

        foreach ( $raw as $field ) {
            try {
                $def = \Optiontics\Core\FieldUnits\DTO\Field_Definition::from_array( $field );
            } catch ( \Throwable $e ) {
                continue;
            }

            if ( in_array( $def->field_type, self::LAYOUT_TYPES, true ) ) {
                if ( '' === $def->title ) {
                    continue;
                }

                $tag = strtolower( (string) $def->get( 'tag', 'h1' ) );

                $out[] = [
                    'node_id'     => $def->node_id,
                    'title'       => $def->title,
                    'field_type'  => $def->field_type,
                    'tag'         => in_array( $tag, [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ], true ) ? $tag : 'h3',
                    'is_required' => false,
                    'choices'     => [],
                ];
                continue;
            }

            // Other unsupported types (divider, date picker, upload…)
            // would otherwise render as an empty checkbox group.
            if ( ! $this->is_supported_type( $def->field_type ) ) {
                continue;
            }

            $show_sale = (bool) $def->get( 'showsaleprice', false );

            $out[] = [
                'node_id'     => $def->node_id,
                'title'       => $def->title,
                'field_type'  => $def->field_type,
                'is_required' => $def->is_required,
                'placeholder' => (string) $def->get( 'placeholder', '' ),
                'min'         => $def->get( 'min', '' ),
                'max'         => $def->get( 'max', '' ),
                'multiple'    => (bool) $def->get( 'allowMultiple', false ) || 'multiple' === $def->get( 'selection', '' ),
                'choices'     => array_map(
                    function ( $choice ) use ( $show_sale ) {
                        $regular = (float) ( $choice['regular'] ?? 0 );
                        // "Show sales price" off = sale disabled: charge the regular price.
                        $sale    = $show_sale ? (float) ( $choice['sale'] ?? 0 ) : 0.0;
                        $price   = $this->effective_price( $regular, $sale );

                        return [
                            'value'      => $choice['value'] ?? '',
                            'price'      => $price,
                            'regular'    => $regular,
                            'sale'       => $sale,
                            'on_sale'    => $price < $regular,
                            'price_type' => $choice['type'] ?? 'no_cost',
                            'image'      => (string) ( $choice['image'] ?? '' ),
                            'color'      => (string) ( $choice['color'] ?? '' ),
                        ];
                    },
                    $def->choices
                ),
            ];
        }

        return $out;
    }

    /**
     * Authoritatively reprice client-submitted selections for ONE ticket type.
     *
     * The client-sent price is ignored entirely; the price is re-resolved from the
     * stored block definition. Selections whose block / field / choice cannot be
     * matched against the stored definition are dropped.
     *
     * @param array  $selections  Each: { block_id, node_id, choice_value, qty }.
     * @param float  $base        Ticket price (base for percentage-priced choices).
     * @param string $ticket_slug Ticket type slug the selections belong to.
     * @return array<int, array<string, mixed>> Stored rows.
     */
    public function reprice( array $selections, float $base, string $ticket_slug ): array {
        $engine = null;

        if ( ! $this->fields_provider && $this->is_available() ) {
            $engine = new \Optiontics\Core\FieldUnits\Pricing\Pricing_Engine();
        }

        $rows = [];

        foreach ( $selections as $selection ) {
            $block_id = (int) ( $selection['block_id'] ?? 0 );
            $node_id  = (string) ( $selection['node_id'] ?? '' );
            $value    = (string) ( $selection['choice_value'] ?? '' );
            $qty      = max( 1, (int) ( $selection['qty'] ?? 1 ) );

            if ( ! $block_id || '' === $node_id || '' === $value ) {
                continue;
            }

            $field = null;
            foreach ( $this->get_block_fields( $block_id ) as $candidate ) {
                if ( $candidate['node_id'] === $node_id ) {
                    $field = $candidate;
                    break;
                }
            }

            $type = (string) ( $field['field_type'] ?? '' );

            // Headings carry no value; a posted one is tampered input.
            if ( ! $field || in_array( $type, self::LAYOUT_TYPES, true ) ) {
                continue;
            }

            if ( in_array( $type, self::FLAT_TYPES, true ) ) {
                $value  = $this->clean_number( $value, $field );
                $choice = $field['choices'][0] ?? [ 'value' => '', 'price' => 0.0, 'price_type' => 'no_cost' ];
            } elseif ( in_array( $type, self::TEXT_TYPES, true ) ) {
                $value  = $this->clean_text( $value, $type );
                $choice = [ 'value' => '', 'price' => 0.0, 'price_type' => 'no_cost' ];
            } else {
                $choice = null;
                foreach ( $field['choices'] as $candidate ) {
                    if ( $candidate['value'] === $value ) {
                        $choice = $candidate;
                        break;
                    }
                }
            }

            if ( null === $choice || '' === $value ) {
                // Tampered / unknown choice or invalid typed value → drop.
                continue;
            }

            $unit = $this->resolve_unit_price( $choice, $base, $qty, $engine );

            // per_unit number/range: price × entered number, as Optiontics charges it.
            // shortcut: Optiontics volume tiers (priceTiers) not applied; add if a block uses them.
            if ( 'per_unit' === ( $choice['price_type'] ?? '' ) && in_array( $type, self::FLAT_TYPES, true ) ) {
                $unit = round( $unit * (float) $value, 2 );
            }

            $rows[] = [
                'ticket_slug'  => $ticket_slug,
                'block_id'     => $block_id,
                'node_id'      => $node_id,
                'field_label'  => $field['title'],
                'choice_value' => $value,
                'unit_price'   => $unit,
                'qty'          => $qty,
                'line_total'   => round( $unit * $qty, 2 ),
            ];
        }

        return $rows;
    }

    /**
     * Price actually charged for a choice. As in Optiontics' Pricing_Result, a
     * sale only applies when it is below the regular price.
     *
     * @param float $regular Regular price (or percentage).
     * @param float $sale    Sale price (or percentage), 0 when unset.
     * @return float
     */
    private function effective_price( float $regular, float $sale ): float {
        return ( $sale > 0 && $sale < $regular ) ? $sale : $regular;
    }

    /**
     * Whether Eventin can render and price a given Optiontics field type.
     *
     * @param string $type Optiontics field type slug.
     * @return bool
     */
    private function is_supported_type( string $type ): bool {
        return in_array( $type, array_merge( self::CHOICE_TYPES, self::FLAT_TYPES, self::TEXT_TYPES ), true );
    }

    /**
     * Normalize a typed number; '' when not numeric, not positive, or outside min/max.
     *
     * @param string $value Submitted value.
     * @param array  $field Normalized field def.
     * @return string
     */
    private function clean_number( string $value, array $field ): string {
        if ( ! is_numeric( $value ) || (float) $value <= 0 ) {
            return '';
        }

        $number = (float) $value;
        $min    = $field['min'] ?? '';
        $max    = $field['max'] ?? '';

        if ( ( is_numeric( $min ) && $number < (float) $min ) || ( is_numeric( $max ) && $number > (float) $max ) ) {
            return '';
        }

        return (string) ( $number + 0 );
    }

    /**
     * Sanitize typed text (tags stripped, capped at 500 chars); '' for an invalid email.
     *
     * @param string $value Submitted value.
     * @param string $type  Field type slug.
     * @return string
     */
    private function clean_text( string $value, string $type ): string {
        $value = 'textarea' === $type ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
        $value = trim( mb_substr( $value, 0, 500 ) );

        if ( 'email' === $type && ! is_email( $value ) ) {
            return '';
        }

        return $value;
    }

    /**
     * Sum of line totals.
     *
     * @param array $rows Repriced rows from reprice().
     * @return float
     */
    public function options_total( array $rows ): float {
        return round( array_sum( array_column( $rows, 'line_total' ) ), 2 );
    }

    /**
     * Resolve the authoritative unit price for a normalized choice.
     *
     * Uses Optiontics' Pricing_Engine when available; otherwise (test path /
     * Optiontics absent) computes from the normalized stored price directly.
     *
     * @param array      $choice Normalized choice { value, price, regular, sale, price_type }.
     * @param float      $base   Base price for percentage pricing.
     * @param int        $qty    Quantity.
     * @param mixed|null $engine Optiontics Pricing_Engine instance or null.
     * @return float
     */
    private function resolve_unit_price( array $choice, float $base, int $qty, $engine ): float {
        if ( $engine ) {
            // Raw regular + sale, so the engine applies its own sale rule.
            $result = $engine->resolve_for_choice(
                [
                    'type'    => $choice['price_type'],
                    'regular' => $choice['regular'] ?? $choice['price'],
                    'sale'    => $choice['sale'] ?? 0.0,
                    'value'   => $choice['value'] ?? '',
                ],
                $base,
                $qty
            );

            return max( 0.0, (float) $result->effective_price );
        }

        if ( 'percentage' === $choice['price_type'] ) {
            return round( $base * ( (float) $choice['price'] / 100 ), 2 );
        }

        return (float) $choice['price'];
    }
}
