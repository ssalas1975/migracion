<?php


class PayWallAdminPageHelp extends PayWallAdminPageAbstract  implements iPayWallAdminPage
{


	function __construct( $storageManager=null)
	{
        parent::__construct($storageManager);
	}


	/**
     * Maneja la peticion request
     */
	public function handleRequest()
	{

	}

	public function render()
	{
		include(VOCENTO_PAYWALL__PLUGIN_DIR . "admin/views/pages/view-help.php");
	}
}