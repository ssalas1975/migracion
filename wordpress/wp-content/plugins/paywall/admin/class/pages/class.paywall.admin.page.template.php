<?php


class PayWallAdminPageTemplate extends PayWallAdminPageAbstract  implements iPayWallAdminPage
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
		$values['original_template'] = $_POST["original_template"];
		return $values;
	}

	private function saveOptions($values)
	{
		$options = PayWallOptionsManager::getOptions();
		$options['original_template'] = $values["original_template"];
		$this->getStorageManager()->saveOptions($options);
	}

	public function render()
	{
		include(VOCENTO_PAYWALL__PLUGIN_DIR . "admin/views/pages/view-template.php");
	}
}
