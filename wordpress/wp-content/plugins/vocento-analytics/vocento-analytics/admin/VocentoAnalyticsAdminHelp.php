<?php
class VocentoAnalyticsAdminHelp
{
    

    /**
     * Start up
     */
    public function __construct()
    {	
		
        

    }

    public function render_page($render_links = true)
    {
        // Set class property
        
?>
<div class="wrap theme-vcanly">

    <div class="vcanly-fields form-wrapper">

        <div class="vcanly-fields localdata">
            <h3>Ayuda para configurar e instalar el plugin</h3>


            <div class="vcanly_info">
                Para el correcto funcionamiento del plugin en <b>necesario</b> incluir las siguientes lineas a su theme:
            </div>
            <br />

            <p>
                <b>1.- Justo despues de la apertura de la etiqueta body pegue la siguiente linea:</b><br />
                <pre> do_action('vocento_analytics_after_body_start');</pre>
                <br />
                <br />

                De manera que quede:<br />
                <br />

                <pre>
                    &lt;body&gt;
                     &lt;?php  do_action('vocento_analytics_after_body_start');?&gt;
                </pre>
                <br />
                <br />

                <b>2.- Justo antes del cierre de la etiqueta body pegue la siguiente linea:</b><br />
                <pre>do_action('vocento_analytics_before_body_end');</pre>
                <br />
                <br />

                De manera que quede:<br />
                <br />
                <pre>
                &lt;?php  do_action('vocento_analytics_before_body_end');?&gt;
                &lt;/body&gt;
                </pre>

            </p>
            <br />

            <h3>Pageview candidate / páginas virtuales</h3>
             <div class="vcanly_info">
               No todos los themes/desarrollos permiten el uso de Pageview candidate por lo que está información  <b>no es requerida para el funcionamiento del plugin</b> y <b>solo ha de incluirse en desarrollos que cumplan los requisitos de Pageview candidadate</b>.
            </div>
            <p>
                Si desea utilizar Pageview candidate debe realizar una llamada a la siguiente funcion javascript enviando los nuevos valores:
            </p>
            <br />
             <pre>
              VocentoWP_Analytics.utils.dynamic.refreshTracking(voc_se,voc_tn,voc_name,name,voc_ho,voc_tc,voc_au,voc_fep,ns_http_status,document_location);
             </pre>
            <br />
            <br />
            <p>  Esta función realizará las peticiones <b>únicamente</b> a las redes de medición que tenga activadas en su configuración.</p><br /><br />
             <div class="vcanly_info">
            
                 (*) Las redes que enviarán las peticiones (en caso de estar activadas) son:<br />
                 <ul>
                     <li><b>Comscore</b></li>
                     <li><b>Chartbeat</b></li>
                     <li><b>Google Analytics</b></li>
                     <li><b>Google Tag Manager</b></li>
                 </ul>
              
            </div>
            <br />

             <p>Tambien puede realizar las peticiones de manera individual para cada red de medición:</p><br /><br />
              <ul>
                   <li><b>Comscore:</b> <br />
                         <pre>VocentoWP_Analytics.utils.dynamic.comscore.refresh(voc_se, voc_tn, voc_name, name, voc_ho, voc_tc, voc_au, voc_fep, ns_http_status);</pre>
                       <br />
                   </li>

                   <li><b>Chartbeat:</b> <br />
                         <pre>VocentoWP_Analytics.utils.dynamic.chartbeat.refresh(voc_se, voc_au, voc_tn,document_location);</pre>
                        <br />
                   </li>

                   <li><b>Google Analytics:</b> <br />
                         <pre>VocentoWP_Analytics.utils.dynamic.ga.refresh(document_location);</pre>
                        <br />
                   </li>

                   <li>
                       <b>Google Tag Manager:</b> <br />
                       <pre>VocentoWP_Analytics.utils.dynamic.gtm.refresh(voc_se, voc_tc, voc_ho);</pre>
                       <br />
                     </li>
                 </ul>


        </div>
    </div>

</div>
<?php
    }


}