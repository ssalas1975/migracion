<?php


class PayWallAdminPageLists extends PayWallAdminPageAbstract  implements iPayWallAdminPage
{



	function __construct( $storageManager)
	{
        parent::__construct($storageManager);

		if ($this->isSubmit())
			$this->handleRequest();
	}


	public function handleRequest()
	{
		$this->saveOptions($this->extractRequestValues());
	}


	private function extractRequestValues()
	{
		$values = [];
		$values['lists'] = $_POST["lists"];

		if (!$values['lists'])
			$values['lists'] = [];

		return $values;
	}

	private function saveOptions($values)
	{
		$options = PayWallOptionsManager::getOptions();
		$options['lists'] = $values["lists"];
		$this->getStorageManager()->saveOptions($options);
	}

	public function render()
	{
		include(VOCENTO_PAYWALL__PLUGIN_DIR . "admin/views/pages/view-lists.php");
	}
}
