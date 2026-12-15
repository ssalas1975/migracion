export const STORE_NAME = 'ithemes-security/user-groups';

/**
 * Checks that a value is a user group id in the form the REST API accepts.
 *
 * @since 9.0.13
 *
 * @param {*} id The value to check.
 * @return {boolean} True if the value is a user group id.
 */
export function isGroupId( id ) {
	return typeof id === 'string' && /^[\w:-]+$/.test( id );
}

/**
 * Builds the REST path for a user group.
 *
 * The id is checked rather than encoded: ids may hold ":", which batch requests must receive as is.
 *
 * @since 9.0.13
 *
 * @param {string} base The collection path.
 * @param {string} id   The user group id.
 * @return {string} The path.
 */
export function groupPath( base, id ) {
	if ( ! isGroupId( id ) ) {
		throw new Error( 'Invalid user group id.' );
	}

	return `${ base }/${ id }`;
}
