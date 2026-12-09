<?php


class PayWallAdminPageArchive extends PayWallAdminPageAbstract  implements iPayWallAdminPage
{



	function __construct( $storageManager)
	{
       parent::__construct($storageManager);

		if ($this->isSubmit())
			$this->handleRequest();
	}




	/**
	 * Maneja la peticion request
	 */
	public function handleRequest()
	{
		$this->saveOptions($this->extractRequestValues());
	}



	/**
	 * Extrae los valores de la request
	 * @return array
	 */
	private function extractRequestValues()
	{
		$values = [];
		$values['archives'] = $_POST["archives"];

		if (!$values['archives'])
			$values['archives'] = [];

		return $values;
	}



	private function saveOptions($values)
	{
		$options = PayWallOptionsManager::getOptions();
		$options['archives'] = $values["archives"];
		$this->getStorageManager()->saveOptions($options);
	}

	public function render()
	{
		include(VOCENTO_PAYWALL__PLUGIN_DIR . "admin/views/pages/view-archives.php");
	}
}
