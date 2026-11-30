<?php
class DVA_config_admin {

	public $data;
	
	function __construct() {
		//cargamos opciones
		$this->data = get_option('DVA_config_data');
		if (!isset($this->data) 
			|| !is_array($this->data) 
			|| !isset($this->data['head']) 
			|| !isset($this->data['body']) 
			) {
			DVA_config::init();
			$this->data = get_option('DVA_config_data');
		}		
		//aviso en escritorio , sin configurar
		if ( 
			$_SERVER['REQUEST_METHOD']=='GET' && ( 
													!isset($this->data) 
													|| !is_array($this->data) 			
													|| !isset($this->data['head']) 
													|| !isset($this->data['body']) 
													|| empty($this->data['head']) 																								
													|| empty($this->data['body']) 
													)
			) {
			add_action('admin_notices', array(&$this, 'error_sin_config'));
		}
		// Añadimos el menú de ajustes	
		add_action('admin_menu',array(&$this,'add_backend_menu'));
	}
	
	//añadimos página al menú ajustes
	function add_backend_menu() {
		 add_options_page(
			'DVA configuración',
			'DVA configuración',
			'manage_options',
			'DVA_config_menu_page',
			array( 'DVA_config_admin', 'opciones' )
			);
	}
	
	//verifica que los valores de las nuevas opciones son correctos
	function verificar_opciones ($opciones) {
		$errores=array();		
		//if (empty($opciones['head'])) $errores[]='ERROR, el head no puede quedarse vacio';
		return $errores;
	}
	
	//procesamos las opciones de la página de ajustes
	function opciones() {
		if ( !current_user_can( 'manage_options' ) )  {
			wp_die( __( 'You do not have sufficient permissions to access this page.' ) );
		}
		$mensaje_operacion='';
		if ($_SERVER['REQUEST_METHOD']=='POST') {
			$opciones= $_POST['DVA_config'];
			foreach ($opciones as $key=>$value) {
				$opciones[$key]=stripslashes($value);
			}
			//verificar nuevas opciones
			$errores=DVA_config_admin::verificar_opciones($opciones);
			if (count((array)$errores)==0) {	
				//guardamos			
				update_option('DVA_config_data', $opciones);
				$mensaje_operacion='<div class="updated"><p><strong>Cambios guardados.</strong></p></div>';
			} 
		} 
		$DVA_config_data = get_option('DVA_config_data');
		?>
        <div class="wrap DVA_config-plugin">
            <h1>Configuración head / body</h1>
            <?php
			foreach ((array)$errores as $error) {
				echo ('<div class="error notice notice-error"><p><strong style="color:red">'.htmlspecialchars($error,ENT_COMPAT ,'UTF-8').'</strong></p></div>');
				
			}
			echo($mensaje_operacion);
			?>
            
            <div id="poststuff" class="metabox-holder has-right-sidebar">
                <div id="side-info-column" class="inner-sidebar">

                
                <div id="categorydiv" class="postbox ">
						<div class="handlediv" title="Click to toggle"></div>
						<h3 class="hndle" style="color:green;">Ayuda</h3>
						<div class="inside">
							<p>Configura los snipets de código para el head y body. En el body se reemplazará la cadena "{window.location.href}" por la url de la página actual, para la llamada noscript de vocento analytics B</p>
						</div>
					</div>


                </div>
                <div id="post-body">
                    <div id="post-body-content">
                        <form method="post" action="<?php echo str_replace( '%7E', '~', $_SERVER['REQUEST_URI']); ?>">
                        <table class="form-table">           
                            <tr valign="top">
                                <th>
                                    <label>HTML head</label>
                                </th>
                                <td>
                                    <textarea required  name="DVA_config[head]" class='large-text' style="width:100%; height:250px;"><?php echo(htmlspecialchars($DVA_config_data['head']))?></textarea>                                    
                                </td>
                            </tr>
                            <tr valign="top">
                                <th>
                                    <label>HTML body (footer)</label>
                                </th>
                                <td>
                                    <textarea required  name="DVA_config[body]" class='large-text' style="width:100%; height:250px;"><?php echo(htmlspecialchars($DVA_config_data['body']))?></textarea>                                    
                                </td>
							</tr>
                        </table>
                            <div>
                                <p class="submit">
                                    <input type="submit" class="button-primary" value="<?php _e('Save Changes') ?>" />
                                </p>
                            </div>		
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
	}
	
	//mostamos aviso sin configuracion
	function error_sin_config() {
    		?>
    		<div class="error notice notice-error">
                <p>
                   <strong>Falta configurar head/body</strong>. Revisa la configuración en Ajustes -> <a href="<?=admin_url('options-general.php?page=DVA_config_menu_page')?>">DVA configuración</a>
                </p>
            </div>
    		<?php
	}

}

function DVA_config_admin_init(){
	global $DVA_config_admin; 
	if (!isset($DVA_config_admin)) $DVA_config_admin = new DVA_config_admin();
}

// Start this plugin once all other plugins are fully loaded
add_action( 'init', 'DVA_config_admin_init' );