<?php

class PayWallAdminPage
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
	}

	/**
	 * Handle the admin_menu hook
	 */
	public static function display()
	{
		$iAdminPage= PayWallAdminPageLoader::loadPage(PayWallOptionsFactory::instanceCurrentOptionManager());
		$iAdminPage->render();
	}
}
