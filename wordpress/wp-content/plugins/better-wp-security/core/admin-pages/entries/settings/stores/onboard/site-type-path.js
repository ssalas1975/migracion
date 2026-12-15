/**
 * Builds the REST path for a site type.
 *
 * @since 9.0.13
 *
 * @param {*} id The site type id.
 * @return {string} The path.
 */
export function siteTypePath( id ) {
	if ( typeof id !== 'string' || ! /^[\w-]+$/.test( id ) ) {
		throw new Error( 'Invalid site type.' );
	}

	return `/ithemes-security/v1/site-types/${ encodeURIComponent( id ) }`;
}
