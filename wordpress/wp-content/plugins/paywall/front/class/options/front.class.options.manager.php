<?php

class FrontPayWallOptionsManager implements IPayWallOptionsManager
{
    /**
     * Manager Network Storage
     * @var mixed
     */
    private static  $_optionsNetworkStorage=null;

    /**
     * Manager Single Storage
     * @var mixed
     */
    private static $_optionsLocalStorage=null;




    /**
     * Devuelve el storageManager actual o lo crea
     * @return IPayWallOptionsStorage
     */
    private static function getLocalStorageManager(){

        if(FrontPayWallOptionsManager::$_optionsLocalStorage==null){
            FrontPayWallOptionsManager::$_optionsLocalStorage=PayWallOptionsFactory::instanceSingleOptionManager();
        }
        return FrontPayWallOptionsManager::$_optionsLocalStorage;
    }


    /**
     * Devuelve el storageManager actual o lo crea
     * @return IPayWallOptionsStorage
     */
    private static function getNetworkStorageManager(){

        if(FrontPayWallOptionsManager::$_optionsNetworkStorage==null){
            FrontPayWallOptionsManager::$_optionsNetworkStorage=PayWallOptionsFactory::instanceNetworkOptionManager();
        }

        return FrontPayWallOptionsManager::$_optionsNetworkStorage;
    }

    /**
     * Devuelve todas las opciones
     * @return mixed
     */
    public static function getOptions()
    {

        //Si es multisite y no queremos sobreescribir la red
        if(is_multisite() && false == FrontPayWallOptionsManager::overrideNetworkConfig())
            return FrontPayWallOptionsManager::getNetworkStorageManager()->getOptions();

        //Si es single o se quiere sobreescribir la red en MS
        return FrontPayWallOptionsManager::getLocalStorageManager()->getOptions();
    }

    /**
     * Devuelve una opcion
     * @param mixed $key
     * @return mixed
     */
    public static function getOption($key)
    {
        //Si es multisite y no queremos sobreescribir la red
        if(is_multisite() && false == FrontPayWallOptionsManager::overrideNetworkConfig())
            return FrontPayWallOptionsManager::getNetworkStorageManager()->getOption($key);

        //Si es single o se quiere sobreescribir la red en MS
        return FrontPayWallOptionsManager::getLocalStorageManager()->getOption($key);
    }


    /**
     * Devuelve si se debe devolver la config de la red o local
     * @return bool
     */
    private static function overrideNetworkConfig()
    {
        return FrontPayWallOptionsManager::getLocalStorageManager()->getOption("override_network_config");
    }


    /**
     * Guarda todas las opciones con las enviadas
     * @param mixed $options
     * @return mixed
     */
    public static function saveOptions($options){}

    /**
     * Actualiza una opción
     * @param mixed $key
     * @param mixed $value
     * @return mixed
     */
    public static function updateOption($key, $value){}

    /**
     * Elimina una opción
     * @param mixed $key
     * @return mixed
     */
    public static function removeOption($key){}

    /**
     * Elimina todas las opciones
     * @return mixed
     */
    public static function clearAll(){}

}
