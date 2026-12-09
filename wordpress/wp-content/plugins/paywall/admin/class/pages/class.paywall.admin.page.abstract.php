<?php


abstract class  PayWallAdminPageAbstract implements iPayWallAdminPage
{

    private  $_storageManager;


    public function __construct( $storageManager ){
        $this->_storageManager=$storageManager;
    }


	public  function isSubmit()
	{
		return $_POST["submit"];
	}

	public abstract function handleRequest();

	public abstract function render();

    public function getStorageManager(){

        return   $this->_storageManager;
    }

}
