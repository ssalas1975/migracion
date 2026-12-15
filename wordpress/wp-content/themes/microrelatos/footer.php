            
        </div>
    </div>
<div id="body_right">
  <div id="body_right_content">
    <center>
                   	<div>                	  
                   	  
           	  </div>
    </center>
            	<p>
			<div class="clear"></div>	
            		
			            
    <div id="sidebars">
                <?php get_sidebar(); ?>
            </div>
            
        </div>
  </div>

</div>
</div>

<!--<div id="footer">
	<!--<div id="footer_text">
    	<a href="http://www.askgraphics.com/">Website Design</a> by AskGraphics.com | <a href="http://www.businesshostingsearch.com/">Business Web Hosting</a> | <a href="http://www.bestwebsitehosting.com/">Best website Hosting</a> | <a href="http://www.worldbeerdirectory.com/">beer</a>	
		
    </div>-->
<!--	<div id="footer_ask">
    	&copy; Todos los derechos reservados. | El Comercio Digital <a href="<?php echo get_option('home'); ?>/"><?php bloginfo('name'); ?></a>	
    </div>-->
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
<iframe src="http://proyectos.elcomercio.es/cabecera-pie/rediseno-pie.html" frameborder="0" marginheight="0" align="center" marginwidth="0" scrolling="no" height="350" width="100%"></iframe>
</html>
