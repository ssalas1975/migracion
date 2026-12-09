<?php
/**
 * Created by PhpStorm.
 * User: chevi
 * Date: 16/05/18
 * Time: 8:56
 */

/**
 * @param $cadena
 * @param $limite
 * @param string $corte
 * @param string $cadfin
 * @param string $encoding
 * @return string
 */
function acortarFrase($cadena, $limite, $corte = ' ', $cadfin = '...', $encoding = 'utf-8')
{
    $val = \html_entity_decode($cadena, ENT_COMPAT, $encoding);
    $len = \mb_strlen($val, $encoding);
    if ($len > $limite) {
        $val = \mb_substr($val, 0, $limite, $encoding);
        $new_len = \mb_strrpos($val, $corte, 0, $encoding);
        if (false !== $new_len) {
            $val = \mb_substr($val, 0, $new_len, $encoding);
        }
        $rst = $val.$cadfin;
    } else {
        $rst = $cadena;
    }

    return $rst;
}