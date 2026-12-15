            
        </div>
    </div>
    <!--style type="text/css">
<!--
.Estilo2 {	font-size: 15px;
	font-weight: bold;
}
-->
    </style-->
    
   
    <div id="body_right">
    	<div id="body_right_content">
        	
            
			<div class="clear"></div>	
            		
			            
            <div id="sidebars">
                <?php get_sidebar(); ?>
            </div>
            
        </div>
    </div>

</div>
</div>

<div id="footer">
	<!--<div id="footer_text">
    	<a href="http://www.askgraphics.com/">Website Design</a> by AskGraphics.com | <a href="http://www.businesshostingsearch.com/">Business Web Hosting</a> | <a href="http://www.bestwebsitehosting.com/">Best website Hosting</a> | <a href="http://www.worldbeerdirectory.com/">beer</a>	
		
    </div>-->
	<div id="footer_ask">
    	&copy; Todos los derechos reservados. | El Comercio Digital <a href="<?php echo get_option('home'); ?>/"><?php bloginfo('name'); ?></a>	
    </div>
    <div class="clear"></div>
      
</div>



		<?php wp_footer(); ?>
<script>
	Voonto.ready.then(function(app) {
		window.googletag.pubads().setRequestNonPersonalizedAds(1);
		app.when('consent:advertising').then(function(result) {
			window.googletag.pubads().setRequestNonPersonalizedAds(result ? 0 : 1);
		});
		app.on('consent:updated:advertising', function(event, result) {
			window.googletag.pubads().setRequestNonPersonalizedAds(result ? 0 : 1);
		});
	});
</script>

</div>
</body>
</html>
