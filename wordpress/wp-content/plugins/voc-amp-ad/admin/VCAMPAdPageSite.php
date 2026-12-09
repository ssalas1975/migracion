<?php
class VCAMPAdPageSite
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

        if(isset($_POST["submit-amp-ad-settings"]))
            $this->save();

        if(isset($_POST["submit-amp-ad-category-settings"]))
            $this->save_category();

        if(isset($_POST["submit-amp-ad-paragraphs-settings"]))
            $this->save_paragraphs();
        

    }


    function loadSettings(){
        //Set options
       
		$this->options = json_decode(get_option( 'vocento_amp_ads_positions'),true);
        $this->options_category = json_decode(get_option( 'vocento_amp_ads_positions_category'),true);
		


        if(!is_array($this->options))
        {
            $this->options=array();
        }

        if(!is_array($this->options_category))
        {
            $this->options_category=array();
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
        Vocento Amp/Mobile positions:
        <span>
            <?php echo $this->title ?>
        </span>
    </h2>
    <br />
    <?php $this->displayMessages($this);?>
    <form method="post" class="voc_header_api_form">

        <label> Posiciones AMP:</label>

        <ul class="amp-ad-row head">
            <li>
                <label>Position</label>
            </li>

            <li>
                <label>Width</label>
            </li>
            <li>
                <label>Height</label>
            </li>
            <li>
                <label>Multi size</label>
             </li>
            <li>
                <label>Layout</label>
            </li>
            <li>
                <label>Time</label>
            </li>
        </ul>

        <?php
        foreach($this->options as $position){

            echo $this->pos_layout($position);
        }

        echo $this->pos_layout([]);

        ?>

        <br />
        <br />



        <?php

        submit_button('Guardar','button button-primary','submit-amp-ad-settings');

        ?>

    </form>


    <form method="post" class="voc_header_api_form" style="margin-top: 30px;">

        <label> Posiciones Categoria:</label>

        <ul class="amp-ad-row head">
            <li>
                <label>Position</label>
            </li>

            <li>
                <label>Nº entrada</label>
            </li>
        </ul>

        <?php
        foreach($this->options_category as $position=>$value){

            echo $this->pos_layout_cat(['position'=>$position,'number'=>$value]);
        }

        echo $this->pos_layout_cat([]);

        ?>

        <br />
        <br />



        <?php

        submit_button('Guardar','button button-primary','submit-amp-ad-category-settings');

        ?>

    </form>


     <form method="post" class="voc_header_api_form" style="margin-top: 30px;">

        <label> Párrafos virtuales:</label>

       

         <ul class="amp-ad-row paragraph">
                <li>
                     <label>Parrafos con publicidad</label>
                   <input required placeholder="Índice de parrafos con publi. Ej: 1,3,5,7,9"  type="text" name="amp_ads_paragraphs_index" value="<?php echo get_option('amp_ads_paragraphs_index') ?>" />
                </li>

                <li>
                     <label>Longitud párrafo</label>
                    <input required placeholder="Caracteres de un párrafo virtual"  type="number" name="amp_ads_paragraph_length" value="<?php echo get_option('amp_ads_paragraph_length') ?>" />
                </li>
         </ul>

        <?php
       

        ?>

        <br />
        <br />



        <?php

        submit_button('Guardar','button button-primary','submit-amp-ad-paragraphs-settings');

        ?>

    </form>


</div>
<?php




    }


    public function pos_layout($position){?>

<ul class="amp-ad-row">
    <li>
       <input  type="text" name="position[]" value="<?php echo (($position['position'])?  $position['position']:'') ?>" />
    </li>

    <li>
        <input  type="text" name="width[]" value="<?php echo (($position['width'])?  $position['width']:'') ?>" />
    </li>
    <li>
        <input  type="text" name="height[]" value="<?php echo (($position['height'])?  $position['height']:'') ?>" />
    </li>
    <li>
        <input  type="text" name="multi_size[]" value="<?php echo (($position['multi_size'])?  $position['multi_size']:'') ?>"></inputrequired>
    </li>
    <li>
        <input type="text" name="layout[]" value="<?php echo (($position['layout'])?  $position['layout']:'') ?>" />
    </li>
    <li>
        <input type="text" name="time[]" value="<?php echo (($position['time'])?  $position['time']:'') ?>" />
    </li>
</ul>
        

    <?php
    }


    public function pos_layout_cat($position){?>

<ul class="amp-ad-row">
    <li>
       <input  type="text" name="position[]" value="<?php echo (($position['position'])?  $position['position']:'') ?>" />
    </li>

    <li>
        <input  type="text" name="number[]" value="<?php echo (($position['number'])?  $position['number']:'') ?>" />
    </li>
   
</ul>
        

    <?php
    }
	public function save( )
    {

       $array_positions=[];
       for($i=0;$i<count($_POST['position']);$i++)
       {
           if(!$_POST['position'][$i])
               continue;

           $array_position=[];
           $array_position['position']=$_POST['position'][$i];
           $array_position['width']=$_POST['width'][$i];
           $array_position['height']=$_POST['height'][$i];
           $array_position['multi_size']=$_POST['multi_size'][$i];
           $array_position['layout']=$_POST['layout'][$i];
           $array_position['time']=$_POST['time'][$i];
           $array_positions[$_POST['position'][$i]]=$array_position;
          
       }

        $jsonArray=json_encode($array_positions);
        if(!$jsonArray)
		{
            $this->addErrorMessage("Revise sus datos. No se puede generar un JSON");
            return;
        }

       
        update_option('vocento_amp_ads_positions',$jsonArray);
        $this->addMessage("Ajustes guardados correctamente");

		

        $this->loadSettings();
    }


    public function save_category( )
    {

        $array_positions=[];
        for($i=0;$i<count($_POST['position']);$i++)
        {
            if(!$_POST['position'][$i])
                continue;

         
            $array_positions[$_POST['position'][$i]]=$_POST['number'][$i];

         
            
        }

        $jsonArray=json_encode($array_positions);
        if(!$jsonArray)
		{
            $this->addErrorMessage("Revise sus datos. No se puede generar un JSON");
            return;
        }

       
        update_option('vocento_amp_ads_positions_category',$jsonArray);
        $this->addMessage("Ajustes guardados correctamente");

		

        $this->loadSettings();
    }

    public function save_paragraphs( )
    {

       
     
        
            update_option('amp_ads_paragraph_length',$_POST['amp_ads_paragraph_length']);
            update_option('amp_ads_paragraphs_index',$_POST['amp_ads_paragraphs_index']);
            
            $this->addMessage("Ajustes guardados correctamente");

		

        $this->loadSettings();
    }




}