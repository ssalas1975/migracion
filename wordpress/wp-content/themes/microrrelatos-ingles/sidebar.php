<style type="text/css">
<!--
.Estilo1 {
	color: #FF6600;
	font-weight: bold;
}
-->
</style>

<p>
<div id="sidebar" class="sidebars">
		<ul>
		<?php if ( function_exists('dynamic_sidebar') && dynamic_sidebar(1) ){
			?>
			<?
			} else { ?>	

			<li class="widget_categories">
                <h2>Categor&iacute;a</h2>
                <ul>
                    <?php wp_list_categories('sort_column=name&optioncount=1'); ?>
                </ul>
            </li>

			<li class="widget_archives"><h2>Archivos</h2>

				<ul>
				<?php wp_get_archives('type=monthly'); ?>
				</ul>
			</li><br />

            
			<?php wp_list_bookmarks(); ?>
            
		<?php } ?>
		
        </ul>
</div>



