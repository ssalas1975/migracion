<?php

class PayWallOptionsNetworkManager
{
    public static function getOptions()
    {
        return PayWallOptionsStorage::getOptions();
    }

    public static function getOption($key)
    {
        return PayWallOptionsStorage::getOption($key);
    }

    public static function saveOptions($options)
    {
        return PayWallOptionsStorage::saveOptions($options);
    }

    public static function updateOption($key, $value)
    {
        return PayWallOptionsStorage::updateOption($key, $value);
    }

    public static function removeOption($key)
    {
        return PayWallOptionsStorage::removeOption($key);
    }

    public static function clearAll()
    {
        return PayWallOptionsStorage::clearAll();
    }
}
