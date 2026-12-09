<?php

namespace Imagely\NGG\WPCLI;

use Imagely\NGG\Migrations\AddPicturesUniqueKey;

/**
 * WP-CLI database schema commands for NextGEN Gallery.
 */
class Schema {

	/**
	 * Shows whether the images table has the duplicate-image guard.
	 *
	 * ## EXAMPLES
	 *
	 *     wp ngg schema guard-status
	 *
	 * @subcommand guard-status
	 *
	 * @param array $args       Command arguments.
	 * @param array $assoc_args Associative arguments.
	 */
	public function guard_status( $args, $assoc_args ) {
		$key_exists = AddPicturesUniqueKey::key_exists();

		if ( null === $key_exists ) {
			\WP_CLI::error( 'Could not read the images table.' );
		}

		$state = AddPicturesUniqueKey::get_state();

		\WP_CLI::log( 'Guard present: ' . ( $key_exists ? 'yes' : 'no' ) );
		$status = AddPicturesUniqueKey::get_status();

		\WP_CLI::log( 'Migration status: ' . ( '' !== $status ? $status : 'not needed' ) );

		if ( '' !== $state['error'] ) {
			\WP_CLI::log( 'Last error: ' . $state['error'] );
		}

		\WP_CLI::success( $key_exists ? 'The images table has the duplicate-image guard.' : 'The images table has no duplicate-image guard.' );
	}

	/**
	 * Adds the duplicate-image guard to the images table.
	 *
	 * The guard is the UNIQUE KEY on (galleryid, filename) that stops the same file being added to
	 * a gallery twice. NextGEN adds it automatically in the background, except to a table too
	 * large to change without slowing the site down; this adds it regardless of size. On InnoDB
	 * the site keeps working while it builds. On MyISAM, uploads and edits wait until it finishes,
	 * which on a large table can take a minute or more.
	 *
	 * No image is ever deleted. If some images in the same gallery have names the guard treats as
	 * the same, the command stops and says so.
	 *
	 * ## EXAMPLES
	 *
	 *     wp ngg schema add-guard
	 *
	 * @subcommand add-guard
	 *
	 * @param array $args       Command arguments.
	 * @param array $assoc_args Associative arguments.
	 */
	public function add_guard( $args, $assoc_args ) {
		$status = AddPicturesUniqueKey::run_locked( true );

		if ( null === $status ) {
			\WP_CLI::error( 'Another request is adding the guard right now. Try again in a few minutes.' );
		}

		if ( in_array( $status, [ AddPicturesUniqueKey::STATUS_DONE, AddPicturesUniqueKey::STATUS_PRESENT ], true ) ) {
			\WP_CLI::success( AddPicturesUniqueKey::describe() );
			return;
		}

		$state   = AddPicturesUniqueKey::get_state();
		$message = AddPicturesUniqueKey::describe( $state );

		if ( '' !== $state['error'] ) {
			$message .= ' ' . $state['error'];
		}

		\WP_CLI::error( '' !== $message ? $message : 'The duplicate-image guard could not be added.' );
	}
}
