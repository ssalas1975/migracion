<?php

class VocentoHeaderAPI
{
    /**
     * Cargamos los ajustes definidos. $name es el nombre de la key de settings
     * @param mixed $name
     * @return mixed
     */
    private static function load_setting($name)
    {
        $options = json_decode(get_option('vocento_headerapi_settings'), true);
        if (!is_array($options)) {
            $options=array();
        }

        return $options[$name];
    }

    /**
     * Carga HTML externos del servicio de cabecera
     */
    public static function LOAD_HTML($device)
    {
        if (!$device) {
            $device='desktop';
        }

        $url=VocentoHeaderAPI::load_setting('api_url');

        //Identificamos tipo. Si es tablet o mobile, el type es mobile
        switch ($device) {
             case 'tablet':
             case 'mobile':
                $type="mobile";
                $url=$url.'&drawmiabcmobile=true';
                 break;

             case 'amp': $type="amp";
                 break;

             default:   $type="desktop";
         }


        //Generamos URLS
        $url=str_replace("%%_device_%%", $device, $url);
        $url=str_replace("%%_type_%%", $type, $url);

        //Cargamos template
        // $html=file_get_contents($url);
        // return $html;

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_AUTOREFERER, true);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_FRESH_CONNECT, TRUE);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

        $data = curl_exec($ch);
        curl_close($ch);


        return $data;
    }

    /**
     * Devuelve array con claves head y footer
     */
    public static function LOAD_ALL($device)
    {
        //Cargamos template

        if (!$device) {
            $device='desktop';
        }

        $html=VocentoHeaderAPI::LOAD_HTML($device);

        //Obtenemos header y footer separado
        $content=array();
        $content['header']=VocentoHeaderAPI::LOAD_HEADER($html);
        $content['footer']=VocentoHeaderAPI::LOAD_FOOTER($html);
        $content['vocento']=VocentoHeaderAPI::LOAD_VOCENTO_SCRIPTS($html);

        //Filtro despues de cargar
        $content=apply_filters('vcheadapi_after_load_all_'.$device, $content);

        return $content;
    }

    /**
     * Devuelve el HTML del header
     * @param mixed $html
     * @return mixed
     */
    public static function LOAD_HEADER($device, $html=false, $block_name)
    {
      if (!$device) {
          $device='desktop';
      }
      //No es lo m�s elegante, pero partimos el string por el block content
      if (!$html) {
          $html=VocentoHeaderAPI::LOAD_HTML($device);
      }
      // $re = '/<'.$block_name.'(.*?)<\\/'.$block_name.'>/ms';
      $re = '/<!-- endblock headerMiAbc -->(.*?)<!-- block header -->/ms';
      preg_match_all($re, $html, $matches);
      // $html='<header '.$matches[1][0].'</header>';
      $html=$matches[1][0];
      $html=apply_filters('vcheadapi_after_load_block_'.$block_name, $html);
      return $html;
    }

    /**
     * Devuelve el SCRIPTS DE VOCENTO
     * @param mixed $html
     * @return mixed
     */
    public static function LOAD_FOOTER($device, $html=false)
    {

        //No es lo m�s elegante, pero partimos el string por el block content
        if (!$device) {
            $device='desktop';
        }

        if (!$html) {
            $html=VocentoHeaderAPI::LOAD_HTML($device);
        }

        $html= VocentoHeaderAPI::LOAD_BLOCK($html, 'footer');

        $html=VocentoHeaderAPI::check_plugin_state($html);

        //Filtro despues de cargar
        $html=apply_filters('vcheadapi_after_load_footer_'.$device, $html);

        return  $html;
    }


    public static function check_plugin_state($html)
    {
        include_once(ABSPATH . 'wp-admin/includes/plugin.php');
        if (!is_plugin_active('paywall/paywall.php')) {
            $htmlEliminar = '<div amp-access="true" amp-access-hide><template amp-access-template type="amp-mustache">';
            $htmlEliminar2 = '</template></div>';
            $html = str_replace($htmlEliminar, '', $html);
            $html = str_replace($htmlEliminar2, '', $html);
            return $html;
        }
        return $html;
    }



    /**
     * Devuelve el HTML del footer
     * @param mixed $html
     * @return mixed
     */
    public static function LOAD_VOCENTO_SCRIPTS($device, $html=false)
    {

        //No es lo m�s elegante, pero partimos el string por el block content
        if (!$device) {
            $device='desktop';
        }

        if (!$html) {
            $html=VocentoHeaderAPI::LOAD_HTML($device);
        }

        return VocentoHeaderAPI::LOAD_BLOCK($html, 'vocento config');
    }



    /**
     * Devuelve el bloque
     * @param mixed $html
     * @return mixed
     */
    public static function LOAD_BLOCK($html, $block_name)
    {
        $re = '/<!-- (init|block) '.$block_name.' -->(.+)<!-- (end|endblock) '.$block_name.' -->/s';
        preg_match_all($re, $html, $matches);
        $html=$matches[0][0];
        $html=apply_filters('vcheadapi_after_load_block_'.$block_name, $html);
        return $html;
    }

    /**
     * Devuelve el bloque
     * @param mixed $html
     * @return mixed
     */
    public static function LOAD_BLOCK_HTML($device, $html=false, $block_name)
    {
        if (!$device) {
            $device='desktop';
        }
        //No es lo m�s elegante, pero partimos el string por el block content
        if (!$html) {
            $html=VocentoHeaderAPI::LOAD_HTML($device);
        }
        $re = '/<'.$block_name.'>(.*?)<\\/'.$block_name.'>/ms';
        preg_match_all($re, $html, $matches);
        $html=$matches[1][0];
        $html=apply_filters('vcheadapi_after_load_block_'.$block_name, $html);
        return $html;
    }

    public static function LOAD_LOGING_BUTTON($device, $html=false)
    {
      if (!$device) {
          $device='desktop';
      }
      //No es lo m�s elegante, pero partimos el string por el block content
      if (!$html) {
          $html=VocentoHeaderAPI::LOAD_HTML($device);
      }
      $re = '/<div class="v-h__w v-h__w--3"(.*?)<\\/div>/ms';
      preg_match_all($re, $html, $matches);
      $html=$matches[0][0];
      $html=apply_filters('vcheadapi_after_load_block_'.$block_name, $html);
      return $html;
    }

    public static function LOAD_SCRIPT_FOOTER($device, $html=false)
    {
      if (!$device) {
          $device='desktop';
      }
      //No es lo m�s elegante, pero partimos el string por el block content
      if (!$html) {
          $html=VocentoHeaderAPI::LOAD_HTML($device);
      }
      $re = '/<\\/footer>(.*?)<!-- block jsFooter -->/ms';
      preg_match_all($re, $html, $matches, PREG_SET_ORDER, 0);
      $html=$matches[0][0];
      $html=apply_filters('vcheadapi_after_load_block_'.$block_name, $html);
      return $html;
    }


    /**
     * Devuelve el bloque
     * @param mixed $html
     * @return mixed
     */
    public static function LOAD_CUSTOM_BLOCK_HTML($device, $html=false, $initial_block_name, $end_block_name)
    {
        if (!$device) {
            $device='desktop';
        }

        //No es lo m�s elegante, pero partimos el string por el block content
        if (!$html) {
            $html=VocentoHeaderAPI::LOAD_HTML($device);
        }


        // $re = '/<'.$block_name.'>(.*?)<\\/'.$block_name.'>/ms';
        $re = '/<\\/'.$initial_block_name.'>(.*?)'.$end_block_name.'/ms';

        preg_match_all($re, $html, $matches);
        $html=$matches[1][0];

        $html=apply_filters('vcheadapi_after_load_block_'.$block_name, $html);
        return $html;
    }


    /**
     * Devuelve el bloque
     * @param mixed $html
     * @return mixed
     */
    public static function LOAD_CUSTOM_BLOCK($device, $html=false, $block_name)
    {
        if (!$device) {
            $device='desktop';
        }

        //No es lo m�s elegante, pero partimos el string por el block content
        if (!$html) {
            $html=VocentoHeaderAPI::LOAD_HTML($device);
        }

        $html= VocentoHeaderAPI::LOAD_BLOCK($html, $block_name);

        //Filtro despues de cargar
        $html=apply_filters('vcheadapi_after_load_'.$block_name.'_'.$device, $html);

        return  $html;
    }
}
