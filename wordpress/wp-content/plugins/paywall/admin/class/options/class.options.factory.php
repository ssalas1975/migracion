<?php

class PayWallOptionsFactory
{
    /**
     * Devuelve un manager que implementa IPayWallOptionsStorage en funcion de si es red o single
     * @return \IPayWallOptionsStorage
     */
    public static function instanceCurrentOptionManager()
    {
        if((is_network_admin() ||   (!is_network_admin() && false === PayWallOptionsFactory::overrideNetworkConfig()) && PayWallUtils::paywall_is_plugin_active_for_network())  ){
            return new PayWallNetworkOptionsStorage();
        }

        return new PayWallOptionsStorage();

    }


    /**
     * Devuelve si se debe devolver la config de la red o local
     * @return bool
     */
    private static function overrideNetworkConfig()
    {
        return (new PayWallOptionsStorage())->getOption("override_network_config");
    }


    /**
     * Devuelve un manager de Network implementa IPayWallOptionsStorage
     * @return \IPayWallOptionsStorage
     */
    public static function instanceSingleOptionManager()
    {
        return new PayWallOptionsStorage();
    }

    /**
     * Devuelve un manager de Network implementa IPayWallOptionsStorage
     * @return \IPayWallOptionsStorage
     */
    public static function instanceNetworkOptionManager()
    {
        return new PayWallNetworkOptionsStorage();
    }




}
