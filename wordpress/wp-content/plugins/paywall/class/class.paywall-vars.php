<?php
class PayWallVars
{

    /**
     * Return paywall vars
     */
    public static function getVariables()
    {
        return [PayWallVars::getHideContentVar(), PayWallVars::getUserTypeVar()];
    }


    public static function getHideContentVar()
    {
        return  'x-vocento-hide-content';
    }

    public static function getUserTypeVar()
    {
        return  'x-vocento-user-type';
    }

    public static function getUserAccessType()
    {
        return 'x-vocento-access-type';
    }
}
