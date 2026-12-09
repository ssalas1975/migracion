<?php

class PayWallOptionsManagerFactory
{


    /**
     * Devuelve un IPayWallOptionsManager si estamos en admin o front
     * @return FrontPayWallOptionsManager|PayWallOptionsManager
     */
    public static function getManager(){

        if(is_admin()){
            return new PayWallOptionsManager();
        }

        return new FrontPayWallOptionsManager();
    }




}
