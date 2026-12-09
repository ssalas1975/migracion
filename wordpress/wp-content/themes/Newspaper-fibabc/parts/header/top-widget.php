<?php
/**
 * Created by PhpStorm.
 * User: ra
 * Date: 4/22/14
 * Time: 10:07 AM
 */

//check to see if we show the socials from our theme or from wordpress
if (td_util::get_option('td_social_networks_show') == 'show') { ?>
    <div class="td-header-sp-top-widget">
        <?php

        //get the socials that are set by user
        $td_get_social_network = td_options::get_array('td_social_networks');

        if (!empty($td_get_social_network)) {
            foreach ($td_get_social_network as $social_id => $social_link) {
                if (!empty($social_link)) {
                    echo td_social_icons::get_icon($social_link, $social_id, true);
                }
            }
        }
        // Begin gigya
        ?>
        <!-- Current template: <?php //get_current_template( true ); ?> -->
        <span class="acceso">
            <span class="user-logged-in gigya-logged-in" style="display: none;">
                <div class="gigya-account-links">
                    <a class="gigya-profile-link-fake" href="//www.abc.es/personalizacion">Mi perfil</a> |
                    <a class="gigya-logout-link">Cerrar sesión</a>
                </div>
                <span class="log-usuario">
                    <span class="icono">
                        <div class="gigya-welcome">
                          <img class="gigya-user-thumbnail"/>
                        </div>
                    </span>
                </span>
            </span>
            <span class="user-logged-out gigya-logged-out">
                 <a href="javascript:void(0);" class="btn_gigya_login_link">Acceso</a>/<a href="javascript:void(0);" class="btn_gigya_registration_link">Registro</a>
            </span>
        </span>
    </div>
    <?php
}