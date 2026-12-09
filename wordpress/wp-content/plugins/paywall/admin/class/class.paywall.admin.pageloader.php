<?php


class PayWallAdminPageLoader
{


	public static function loadPage(\IPayWallOptionsStorage $storageManager)
	{
		switch ($_GET["page"]) {
			case "vocento-evolock-wp-settings":
				return new PayWallAdminPageSettings($storageManager);
				break;
			case "vocento-evolock-wp-post-types":
				return new PayWallAdminPagePostType($storageManager);
				break;
			case "vocento-evolock-wp-archives":
				return new PayWallAdminPageArchive($storageManager);
				break;
			case "vocento-evolock-wp-lists":
				return new PayWallAdminPageLists($storageManager);
				break;
            case "vocento-evolock-wp-template":
				return new PayWallAdminPageTemplate($storageManager);
				break;
            case "vocento-evolock-wp-help":
				return new PayWallAdminPageHelp($storageManager);
				break;
		}
	}
}
