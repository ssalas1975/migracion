<?php

class PayWallOptionsManager implements IPayWallOptionsManager
{
    private static  $_optionsStorage=null;

    /**
     * Devuelve el storageManager actual o lo crea
     * @return IPayWallOptionsStorage
     */
    private static function getStorageManager(){

        if(PayWallOptionsManager::$_optionsStorage==null)
            PayWallOptionsManager::$_optionsStorage= PayWallOptionsFactory::instanceCurrentOptionManager();

        return PayWallOptionsManager::$_optionsStorage;
    }


    /**
     * Devuelve todas las opciones
     * @return mixed
     */
    public static function getOptions()
    {
        return PayWallOptionsManager::getStorageManager()->getOptions();
    }

    /**
     * Devuelve una opcion
     * @param mixed $key
     * @return mixed
     */
    public static function getOption($key)
    {
        return PayWallOptionsManager::getStorageManager()->getOption($key);
    }

    /**
     * Guarda todas las opciones con las enviadas
     * @param mixed $options
     * @return mixed
     */
    public static function saveOptions($options)
    {
        return PayWallOptionsManager::getStorageManager()->saveOptions($options);
    }

    /**
     * Actualiza una opción
     * @param mixed $key
     * @param mixed $value
     * @return mixed
     */
    public static function updateOption($key, $value)
    {
        return PayWallOptionsManager::getStorageManager()->updateOption($key, $value);
    }

    /**
     * Elimina una opción
     * @param mixed $key
     * @return mixed
     */
    public static function removeOption($key)
    {
        return PayWallOptionsManager::getStorageManager()->removeOption($key);
    }

    /**
     * Elimina todas las opciones
     * @return mixed
     */
    public static function clearAll()
    {
        return PayWallOptionsManager::getStorageManager()->clearAll();
    }
}
