<?php
class VCHeaderAPISettingsPage
{

    //Opciones contenedor
    protected $options;

    //Variables generales
	public  $messages=array();
	public  $title="";
	public  $form_url="";


    /**
     * Start up
     */
    public function __construct($title)
    {


		//Titulo de página
        $this->title=$title;

        $this->loadSettings();

        if(isset($_POST["submit-header-api-settings"]))
            $this->save();


    }


    function loadSettings(){
		
        //Set options
		$this->options = json_decode(get_option( 'vocento_headerapi_settings'),true);

        if(!is_array($this->options))
        {
            $this->options=array();
        }

    }


	function addErrorMessage($error)
	{
		array_push($this->messages,array('class'=>'notice-error', 'msg'=>$error));
	}



	function addMessage($mesage)
	{
		array_push($this->messages,array('class'=>'notice-success', 'msg'=>$mesage));
	}



	function displayMessages()
	{
		foreach($this->messages as $msg){
			echo "<div class='notice  ".$msg['class']."'>".$msg['msg']."</div>";
		}
	}

    public function render_page($render_links=true)
    {
?>

<div class="voc_header_api_page">

    <br />

    <h2>
        Vocento Header API:
        <span>
            <?php echo $this->title ?>
        </span>
    </h2>
    <br />
    <?php $this->displayMessages($this);?>
    <form method="post" class="voc_header_api_form">

      

        <label> URL API:</label>
        <input type="text" name="voc_header_api_url" placeholder="URL del servicio de cabecera" value="<?php echo (($this->options['api_url'])?$this->options['api_url']:"")?>" />
        <br />
        <br />
        <div class="vcbc_info">
            Particulas:

            <ul>
                <li>
                    <b>%%_device_%%</b> ==> Dispositivo
                </li>
                <li>
                    <b>%%_section_%%</b> ==>  Section
                </li>
                <li>
                    <b>%%_type_%%</b> ==>  Tipo
                </li>

            </ul>

            <br />
            Ejemplo:
            <br />
            <b>https://www.abc.es/api/headers/skeleton.html?section=%%_section_%%&type=%%_type_%%&device=%%_device_%%</b>

        </div>


        <?php

        submit_button('Guardar','button button-primary','submit-header-api-settings');

        ?>

    </form>
</div>
<?php




    }





	public function save( )
    {

        $this->options['api_url']=$_POST["voc_header_api_url"];

        $this->options =  json_encode($this->options);

        update_option('vocento_headerapi_settings',$this->options,true);
        $this->addMessage("Ajustes guardados correctamente");
        

        $this->loadSettings();
    }




}