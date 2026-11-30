		<!--FOOTER-->
		<footer>
			<div class="footer1">
				<div>
					<p>Antolatzailea</p>
					<img src="<?php echo get_template_directory_uri(); ?>/img/logos/el-diario-vasco.svg" alt="El Diario Vasco" title="El Diario Vasco">
				</div>
				
				<ul class="redes">
					<li><a href="https://www.instagram.com/sansebastianmodafestival/?hl=es" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/img/iconos/ic-instagram.svg" alt="Instagram" title="Instagram"></a></li>
					<li><a href="https://www.tiktok.com/@sansebastianmodafestival" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/img/iconos/ic-tiktok.svg" alt="TikTok" title="TikTok"></a></li>
					<li><a href="https://www.youtube.com/@Sansebastianmodafestival" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/img/iconos/ic-youtube.svg" alt="Youtube" title="Youtube"></a></li>
					<li><a href="https://x.com/GipuzkoadeModa" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/img/iconos/ic-x.svg" alt="X" title="X"></a></li>
					<li><a href="https://www.facebook.com/gipuzkoamoda/?locale=es_ES" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/img/iconos/ic-facebook.svg" alt="Facebook" title="Facebook"></a></li>
				</ul>
				
			</div>
			
            <?php if ( !is_front_page() ) : ?>
			<div class="footer2">
				<div>
						<?php
						// impulsores
						$impulsores = get_posts([
							'post_type' => 'entidad',
							'posts_per_page' => -1,
							'meta_key'       => 'orden',
							'orderby'        => 'meta_value_num', // importante si es número
							'order'          => 'ASC',
							'tax_query' => [[
								'taxonomy' => 'tipo_entidad',
								'field'    => 'slug',
								'terms'    => 'impulsor',
							]]
						]);

						if ($impulsores): ?>
								<p>Bultzatzaileak</p>
								<div class="logos">
								<?php foreach ($impulsores as $p): 
									$logo = get_field('logo', $p->ID);
									$url  = get_field('url', $p->ID); 
									if ($url): ?>
									<a href="<?php echo esc_url($url); ?>" target="_blank">
									<?php endif; ?>	
										<img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr($p->post_title); ?>" >
									</a>
								<?php endforeach; ?>
								</div>
							</div>
						<?php endif; ?>

				</div>
				<div>
						<?php
						// Colaboradores
						$colaboradores = get_posts([
							'post_type' => 'entidad',
							'posts_per_page' => -1,
							'meta_key'       => 'orden',
							'orderby'        => 'meta_value_num', // importante si es número
							'order'          => 'ASC',
							'tax_query' => [[
								'taxonomy' => 'tipo_entidad',
								'field'    => 'slug',
								'terms'    => 'colaborador',
							]]
						]);

						if ($colaboradores): ?>
							<div class="colaboradores">
								<p>Kolaboratzaileak</p>
								<?php foreach ($colaboradores as $c): 
									$logo = get_field('logo', $c->ID);
									$url  = get_field('url', $c->ID); 
									if ($url): ?>
									<a href="<?php echo esc_url($url); ?>" target="_blank">
									<?php endif; ?>		
										<img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr($c->post_title); ?>" >
									</a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

					
				</div>
				
			</div>
            <?php endif; ?>
			
			<ul>
				<li><a href="https://www.diariovasco.com/aviso-legal.html" target="_blank">ABISU LEGALA</a></li>
				<li><a href="https://www.diariovasco.com/reglamento-emfa.html" target="_blank">EBko 2024/1083 ARAUDIA</a></li>
				<li><a href="https://www.diariovasco.com/condiciones-uso.html" target="_blank">ERABILERA BALDINTZAK</a></li>
				<li><a href="https://www.vocento.com/politica-privacidad/" target="_blank">PRIBATASUN POLITICA</a></li>
				<li><a href="https://www.vocento.com/politica-cookies/" target="_blank">COOKIEN POLITICA</a></li>
			</ul>
			
		</footer>
		<!--FIN FOOTER-->

<?php wp_footer(); ?>
</body>
</html>