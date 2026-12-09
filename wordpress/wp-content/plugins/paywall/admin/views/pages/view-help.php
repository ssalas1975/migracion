<div class="vocento-paywall--page">
    <div class="vocento-paywall-page--title">
        <span>Vocento Paywall:</span>Post types
    </div>
    <div class="vocento-paywall-page--content">
        <div class="vocento-paywall--info">
            A continuacion se listan los filtros y funciones que el plugin facilita:
        </div>

        <h1>Filtros</h1>
        <hr />
        <div class="hook">
            <h3>Paywall ESI Template</h3>
            <p>Permite modificar el XML/ESI que se quiere entergar a Akamai cuando no hay parametros</p>
            <pre>
        add_filter("paywall_esi_template",function($template){
                       
        });
        </pre>
        </div>


        <div class="hook">
            <h3>Article ID</h3>
            <p>Permite modificar el ArticleID que se enviara como valor en el documento ESI/XML</p>
            <pre>
        add_filter("paywall_article_id",function($post){
                       
        });
        </pre>
        </div>

        <div class="hook">
            <h3>Return ESI</h3>
            <p>Permite cancelar la devolución del código ESI</p>
            <pre>
        add_filter("paywall_must_return_esi",function($post){
                       
        });
        </pre>
        </div>

        <div class="hook">
            <h3>Paywall template</h3>
            <p>Permite modificar el la ruta del template que el plugin ha determinado que debe pintarse</p>
            <pre>
        add_filter("paywall_template",function($template_file_path){
                       
        });
        </pre>
        </div>

        <div class="hook">
            <h3>Valores válidos para parametros </h3>
            <p>Permite indicar qué valores han de considerarse válidos para las variables 'x-vocento-hide-content' y 'x-vocento-user-type'</p>
            <pre>
        add_filter("paywall_valid_x-vocento-hide-content_values",function($valid_values){
                       
        });

        add_filter("paywall_valid_x-vocento-user-type_values",function($valid_values){
                       
        });
        </pre>
        </div>


        <div class="hook">
            <h3>Contenido single premium</h3>
            <p>Permite modificar el valor de si un contenido single es premium o no</p>
            <pre>
        add_filter("paywall_is_premium_single",function($boolean){
                       
        });
        </pre>
        </div>

        <div class="hook">
            <h3>Contenido listado premium</h3>
            <p>Permite modificar el valor de si un tipo de listado es premium o no</p>
            <pre>
        add_filter("paywall_is_premium_list",function($boolean){
                       
        });
        </pre>
        </div>


        <div class="hook">
            <h3>Contenido post type premium</h3>
            <p>Permite modificar el valor de si un post type es premium o no</p>
            <pre>
        add_filter("paywall_is_premium_post_type",function($boolean){
                       
        });
        </pre>
        </div>


        <div class="hook">
            <h3>Contenido deshabilitar premium</h3>
            <p>Permite modificar el valor que indica si ha de deshabilitarse premium en un contenido o no</p>
            <pre>
        add_filter("paywall_is_premium_disabled",function($boolean){
                       
        });
        </pre>
        </div>

        <div class="hook">
            <h3>Filtro para generar script AMP</h3>
            <p>Genera el script de configuración Paywall AMP, como parámetro recibe el objeto global POST. </p>
            <pre>
                global $post;
                apply_filters('paywall_script_amp', $post);
            </pre>
        </div>

        <div class="hook">
            <h3>Filtro contenido</h3>
            <p>Corta el contenido al número de parrafos configurados en los ajustes del plugin</p>
            <pre>
            apply_filters('paywall_content', $content);
            </pre>
        </div>
        <br />
        <br />

        <div class="hook">
            <h3>Filtro contenido</h3>
            <p>Devuelve el contenido fuera del limite establecido por el número de palabras o párrafos entre un span con la clase paywall</p>
            <pre>
            add_filter('paywall_spanPaywall_content', $content);
            </pre>
        </div>
        <br />
        <br />
        
        <div class="hook">
            <h3>Filtro contenido</h3>
            <p>Devuelve el contenido fuera del limite establecido por el número de palabras o párrafos entre un span con la clase paywall en un div amp-access="result='ALLOW_ACCESS'" amp-access-hide </p>
            <pre>
            add_filter('paywall_spanPaywall_contnet_amp', $content);
            </pre>
        </div>
        <br />
        <br />
        

        <h1>Funciones</h1>
        <hr />

        <div class="hook">
            <h3>Template part</h3>
            <p>Encapsula la funcion get_template_part para buscar dentro de la carpeta de /paywall del theme.</p>
            <pre>
                paywall__get_template_part($template, $part) 
            </pre>
        </div>

        <div class="hook">
            <h3>Post premium</h3>
            <p>Indica si un post es premium o no (return bool)</p>
            <pre>
                paywall__is_premium_post($post) 
            </pre>
        </div>

        <div class="hook">
            <h3>Limite párrafos</h3>
            <p>Limita el número de párrafos con el número configurado en el plugin</p>
            <pre>
                paywall__filter_content($content) 
            </pre>
        </div>





    </div>
</div>