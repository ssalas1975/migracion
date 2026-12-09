<?php

abstract class PayWallAbstractOptionsStorage implements IPayWallOptionsStorage
{
    protected  static $_OPTIONS_NAME = "paywalloptions";


    public function __construct(){

    }


    /**
     * Abstract. Devuelve todas las opciones
     */
    abstract function getOptions();

    /**
     * Abstract. Guarda las opciones
     * @param mixed $options
     */
    abstract function saveOptions($options);



    /**
     * Devuelve una opcion concreta
     * @param mixed $key
     * @return mixed
     */
    public function getOption($key)
    {
        $options = $this->getOptions();
        return $options[$key];
    }


    /**
     * Actualiza o crea una option
     * @param mixed $key
     * @param mixed $value
     * @return mixed
     */
    public  function updateOption($key, $value)
    {
        $options =$this->getOptions();
        $options[$key] = $value;
        return $this->saveOptions($options);
    }

    /**
     * Elimina una option
     * @param mixed $key
     * @return mixed
     */
    public  function removeOption($key)
    {
        $options = $this->getOptions();
        unset($options[$key]);
        return $this->saveOptions($options);
    }

    /**
     * Elimina todas las opciones
     * @return mixed
     */
    public  function clearAll()
    {
        return $this->saveOptions([]);
    }
}
