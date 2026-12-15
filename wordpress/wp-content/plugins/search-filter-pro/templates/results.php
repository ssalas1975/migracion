<?php
/**
 * Search & Filter Pro 
 *
 * Sample Results Template
 * 
 * @package   Search_Filter
 * @author    Ross Morsali
 * @link      http://www.designsandcode.com/
 * @copyright 2015 Designs & Code
 * 
 * Note: these templates are not full page templates, rather 
 * just an encaspulation of the your results loop which should
 * be inserted in to other pages by using a shortcode - think 
 * of it as a template part
 * 
 * This template is an absolute base example showing you what
 * you can do, for more customisation see the WordPress docs 
 * and using template tags - 
 * 
 * http://codex.wordpress.org/Template_Tags
 *
 */

if(get_current_blog_id() == 11)
{
 
if ( $query->have_posts() )
{
	?>
	
	Encontradas <?php echo $query->found_posts; ?> Carreras<br />
	Página <?php echo $query->query['paged']; ?> de <?php echo $query->max_num_pages; ?><br />
	
	<div class="pagination">
		
		<div class="nav-previous"><?php previous_posts_link( ' Anterior &laquo;' ); ?>&nbsp;&nbsp;&nbsp;&nbsp;<?php next_posts_link( '&raquo; Siguiente', $query->max_num_pages ); ?> </div>
		

		<?php
			/* example code for using the wp_pagenavi plugin */
			if (function_exists('wp_pagenavi'))
			{
				echo "<br />";
				wp_pagenavi( array( 'query' => $query ) );
			}
		?>
	</div>
	
	<?php
	while ($query->have_posts())
	{
		$query->the_post();

		?>
		<div class="td_module_5 td_module_wrap td-animation-stack">
			
			
			
			
		
			
			<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			
			<?php 
			$d = get_field( 'fecha_carrera', $post->ID );
			$ms = array(
           '-enero-',
           '-febrero-',
           '-marzo-',
           '-abril-',
           '-mayo-',
           '-junio-',
           '-julio-',
           '-agosto-',
           '-septiembre-',
           '-octubre-',
           '-noviembre-',
           '-diciembre-'
    );
	   $the_fecha = '';
	   $the_day = abs(substr($d,6,2));
    if ($the_day != 0){
        $the_fecha .= ' '.$the_day;
    }

    $the_month = abs(substr($d,4,2));
    if ($the_month != 0) {
        $the_fecha .= $ms[$the_month-1];
    }

    $the_year = substr($d,0,4);
    if ($the_year != 0){
        
        $the_fecha .= $the_year;
    }

   ?><?php echo $the_fecha; ?><br>

		<?php $categories = get_the_category();
$separator = ' ';
$output = '';
if ( ! empty( $categories ) ) {
    foreach( $categories as $category ) {
        $output .= '<a href="' . esc_url( get_category_link( $category->term_id ) ) . '" alt="' . esc_attr( sprintf( __( 'View all posts in %s', 'textdomain' ), $category->name ) ) . '">' . esc_html( $category->name ) . '</a>' . $separator;
    }
    echo trim( $output, $separator );
} ?> | <?php echo get_field( 'lugar_carrera', $post->ID ); ?> | 
			<strong>Distancia:</strong> <?php echo number_format(get_field( 'distancia_carrera', $post->ID )/1000, 3, ',', '.'); ?> Km<br><br>

			<div class="td-module-image td-module-image-float">
                <a href="<?php the_permalink(); ?>"><?php 
				if ( has_post_thumbnail() ) {
					
					the_post_thumbnail("small");
					
				}
			?></a>     </div>    <?php the_excerpt(); ?>  
			
		<div class="clearfix"></div></div>
		
	
		<?php
	}
	?>
	Página <?php echo $query->query['paged']; ?> de <?php echo $query->max_num_pages; ?><br />
	
	<div class="pagination">
		
<div class="nav-previous"><?php previous_posts_link( ' Anterior &laquo;' ); ?>&nbsp;&nbsp;&nbsp;&nbsp;<?php next_posts_link( '&raquo; Siguiente', $query->max_num_pages ); ?> </div>
		<?php
			/* example code for using the wp_pagenavi plugin */
			if (function_exists('wp_pagenavi'))
			{
				echo "<br />";
				wp_pagenavi( array( 'query' => $query ) );
			}
		?>
	</div>
	<?php
}
else
{
	echo "No se han encontrado resultados para esta búsqueda";
}
?><br><br><br>
<?
}
if(get_current_blog_id() == 13)
{
 if ( $query->have_posts() )
{
	?>
	
	Encontradas <?php echo $query->found_posts; ?> Rutas<br />
	Página <?php echo $query->query['paged']; ?> de <?php echo $query->max_num_pages; ?><br />
	
	<div class="pagination">
		
		<div class="nav-previous"><?php previous_posts_link( ' Anterior &laquo;' ); ?>&nbsp;&nbsp;&nbsp;&nbsp;<?php next_posts_link( '&raquo; Siguiente', $query->max_num_pages ); ?> </div>
		

		<?php
			/* example code for using the wp_pagenavi plugin */
			if (function_exists('wp_pagenavi'))
			{
				echo "<br />";
				wp_pagenavi( array( 'query' => $query ) );
			}
		?>
	</div>
	
	<?php
	while ($query->have_posts())
	{
		$query->the_post();

		?>
		<div class="td_module_5 td_module_wrap td-animation-stack">
			
			

			
<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			
<?php $categories = get_the_category();
$separator = ' ';
$output = '';
if ( ! empty( $categories ) ) {
    foreach( $categories as $category ) {
        $output .= '<a href="' . esc_url( get_category_link( $category->term_id ) ) . '" alt="' . esc_attr( sprintf( __( 'View all posts in %s', 'textdomain' ), $category->name ) ) . '">' . esc_html( $category->name ) . '</a>' . $separator;
    }
    echo trim( $output, $separator );
} ?> | <?php the_field('lugar_ruta'); ?> | <?php echo get_field( 'zona_ruta', $post->ID ); ?>
<br>
<strong>Distancia:</strong> <?php echo number_format(get_field( 'distancia_ruta', $post->ID )/1000, 3, ',', '.'); ?> Km - <strong>Duración:</strong> <?php echo get_field( 'duracion_ruta', $post->ID ); ?> h - <strong>Dificultad:</strong> <?php echo get_field( 'dificultad_ruta', $post->ID ); ?> - <strong>Tipo:</strong> <?php echo get_field( 'tipo_ruta', $post->ID ); ?><br><br>

                <a href="<?php the_permalink(); ?>"><?php 
				if ( has_post_thumbnail() ) {
					
					the_post_thumbnail("small");
					
				}
			?></a>        <?php the_excerpt(); ?>  
			
		<div class="clearfix"></div></div>
		
	
		<?php
	}
	?>
	Página <?php echo $query->query['paged']; ?> de <?php echo $query->max_num_pages; ?><br />
	
	<div class="pagination">
		
<div class="nav-previous"><?php previous_posts_link( ' Anterior &laquo;' ); ?>&nbsp;&nbsp;&nbsp;&nbsp;<?php next_posts_link( '&raquo; Siguiente', $query->max_num_pages ); ?> </div>
		<?php
			/* example code for using the wp_pagenavi plugin */
			if (function_exists('wp_pagenavi'))
			{
				echo "<br />";
				wp_pagenavi( array( 'query' => $query ) );
			}
		?>
	</div>
	<?php
}
else
{
	echo "No se han encontrado resultados para esta búsqueda";
}
?><br><br><br>	
	
	
<?php } ?>