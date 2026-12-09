<?php

interface IPayWallOptionsManager{

    /**
     * Devuelve todas las opciones
     * @return mixed
     */
    public static function getOptions();

    /**
     * Devuelve una opcion
     * @param mixed $key
     * @return mixed
     */
    public static function getOption($key);

    /**
     * Guarda todas las opciones con las enviadas
     * @param mixed $options
     * @return mixed
     */
    public static function saveOptions($options);

    /**
     * Actualiza una opción
     * @param mixed $key
     * @param mixed $value
     * @return mixed
     */
    public static function updateOption($key, $value);

    /**
     * Elimina una opción
     * @param mixed $key
     * @return mixed
     */
    public static function removeOption($key);

    /**
     * Elimina todas las opciones
     * @return mixed
     */
    public static function clearAll();
}