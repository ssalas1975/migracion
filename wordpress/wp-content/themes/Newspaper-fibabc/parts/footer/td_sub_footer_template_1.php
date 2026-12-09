<?php if (td_util::get_option('tds_sub_footer') != 'no') { ?>
    <div class="td-sub-footer-container td-container-wrap <?php echo td_util::get_option('td_full_footer'); ?>">
        <div class="td-container">
            <div class="td-pb-row">
                <?php
                $markup = fibabc_get_analytic_markup();
                $vso = $markup['voc_tcnew'] . '.' . $markup['voc_se'];
                $analiticaMark_link1 = '#vca=link-footer&vmc=fibabc.abc.es&vso='.$vso.'&vli=aviso-legal';
                $analiticaMark_link2 = '#vca=link-footer&vmc=fibabc.abc.es&vso='.$vso.'&vli=politica-privacidad';
                //$analiticaMark_link3= '#vca=link-footer&vmc=fibabc.abc.es&vso='.$vso.'&vli=anunciese';
                $analiticaMark_link4= '#vca=link-footer&vmc=fibabc.abc.es&vso='.$vso.'&vli=politica-cookies';
                $analiticaMark_link5= '#vca=link-footer&vmc=fibabc.abc.es&vso='.$vso.'&vli=condiciones-uso';
                ?>
                <div class="td-pb-span td-sub-footer-menu">
                    <div class="menu-footer-menu-container">
                        <ul id="menu-footer-menu" class="td-subfooter-menu">
                            <li id="menu-item-286"
                                class="marcado-analitica-footer menu-item menu-item-type-custom menu-item-object-custom menu-item-first td-menu-item td-normal-menu menu-item-286">
                                <a target="_blank" title="Aviso Legal" href="https://www.abc.es/contacto/aviso-legal.html<?php echo $analiticaMark_link1; ?>">Aviso Legal</a>
                            </li>
                            <li id="menu-item-1009"
                                class="menu-item menu-item-type-custom menu-item-object-custom td-menu-item td-normal-menu menu-item-1009">
                                <a target="_blank" title="Política de Privacidad" href="https://www.vocento.com/politica-privacidad<?php echo $analiticaMark_link2; ?>">Política de Privacidad</a>
                            </li>
                            <li id="menu-item-1009"
                                class="menu-item menu-item-type-custom menu-item-object-custom td-menu-item td-normal-menu menu-item-1009">
                                <a target="_blank" title="Política de de Cookies"  href="https://www.vocento.com/politica-cookies<?php echo $analiticaMark_link4; ?>">Política de de Cookies</a>
                            </li>
                            <li id="menu-item-1009"
                                class="menu-item menu-item-type-custom menu-item-object-custom td-menu-item td-normal-menu menu-item-1009">
                                <a target="_blank" title="Condiciones de uso"  href="https://www.abc.es/contacto/condiciones.html<?php echo $analiticaMark_link5; ?>">Condiciones de uso</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="td-pb-span td-sub-footer-copy">
                    <?php
                    $tds_footer_copyright = stripslashes(td_util::get_option('tds_footer_copyright'));
                    $tds_footer_copy_symbol = td_util::get_option('tds_footer_copy_symbol');

                    //show copyright symbol
                    if ($tds_footer_copy_symbol == '') {
                        echo '&copy; ';
                    }

                    echo $tds_footer_copyright;
                    ?>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
