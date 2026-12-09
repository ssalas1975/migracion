<?php

class PayWallAdmin
{

	private static $initiated = false;

	public static function init()
	{
		if (!self::$initiated) {
			self::init_hooks();
		}
	}

	/**
	 * Initializes WordPress hooks
	 */
	private static function init_hooks()
	{
		self::$initiated = true;

		add_action('admin_init', array('PayWallAdmin', 'admin_init'));
	}

	/**
	 * Handle admin init hook
	 */
	public static function admin_init()
	{
	}
}
