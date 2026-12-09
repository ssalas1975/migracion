<?php

class PayWallOptionsStorage extends PayWallAbstractOptionsStorage implements IPayWallOptionsStorage
{

    public function __construct(){
        parent::__construct();
    }

    public  function getOptions()
    {
        $options = get_option($this::$_OPTIONS_NAME);
        if (!$options)
            $options = [];

        return $options;
    }


    public  function saveOptions($options)
    {
        return update_option($this::$_OPTIONS_NAME, $options);
    }


}
