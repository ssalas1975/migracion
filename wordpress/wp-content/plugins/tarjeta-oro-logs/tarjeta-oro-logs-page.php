<?php
class TarjetaORO_Logs_Page
{
    /**
     * Start up
     */
    public function __construct()
    {	
 
    }

    public function render_page()
    {
		?>
			<h1>Logs Tarjeta ORO</h1>
			<div  class="to-logs-ta">
				<textarea id="to_logs_textarea" style="width:100%; min-height:500px"><?php echo print_abctolog();?></textarea>
				</div>
			</div>
		
		<?php

			
    }

}