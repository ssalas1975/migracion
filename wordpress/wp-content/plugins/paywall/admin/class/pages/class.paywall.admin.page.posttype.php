<?php


class PayWallAdminPagePostType extends PayWallAdminPageAbstract  implements iPayWallAdminPage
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
		$values['posttypes'] = $_POST["posttypes"];

		if (!$values['posttypes'])
			$values['posttypes'] = [];



		return $values;
	}

	private function saveOptions($values)
	{
		$options = PayWallOptionsManager::getOptions();
		$options['posttypes'] = $values["posttypes"];
		$this->getStorageManager()->saveOptions($options);
	}

	public function render()
	{
		include(VOCENTO_PAYWALL__PLUGIN_DIR . "admin/views/pages/view-posttypes.php");
	}
}
