<?php
/*
** Single Candidate
*/

$class = '';
if( function_exists('fw_ext_page_builder_is_builder_post') && !fw_ext_page_builder_is_builder_post( get_queried_object_id() ) ) {
	$class = ' page-default-content';
}


echo "
<style>
:root {
    --primary-color: #112244; /* Azul marino oscuro corporativo */
    --accent-yellow: #FFD25A; /* Amarillo característico del botón y subtítulo */
    --text-color: #333333;
    --text-muted: #555555;
    --bg-light: #FFFFFF;
    --max-width: 800px;
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Inter', sans-serif;
    color: var(--text-color);
    background-color: #f9f9f9;
    line-height: 1.6;
    padding: 20px;
}

.vehicle-detail-container {
    max-width: var(--max-width);
    margin: 0 auto;
    background-color: var(--bg-light);
    padding: 40px 30px;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

/* Cabecera */
.vehicle-header {
    text-align: center;
    margin-bottom: 30px;
}

.vehicle-title {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--primary-color);
    letter-spacing: 0.5px;
    margin-bottom: 8px;
}

.vehicle-subtitle {
    font-size: 1rem;
    font-weight: 700;
    color: var(--primary-color);
    letter-spacing: 1px;
}

/* Slideshow Styles */
.slideshow-container {
    position: relative;
    max-width: 100%;
    margin-bottom: 35px;
    border-radius: 6px;
    overflow: hidden;
    background: #eef2f7;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.slide {
    display: none;
}

.slide img {
    width: 100%;
    height: auto;
    max-height: 420px;
    object-fit: cover;
    display: block;
}

/* Botones Anterior / Siguiente en Slideshow */
.prev, .next {
    cursor: pointer;
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    padding: 12px;
    color: white;
    font-weight: bold;
    font-size: 16px;
    transition: 0.3s ease;
    background-color: rgba(0,0,0,0.3);
    border: none;
    border-radius: 0 3px 3px 0;
    user-select: none;
}

.next {
    right: 0;
    border-radius: 3px 0 0 3px;
}

.prev:hover, .next:hover {
    background-color: rgba(0,0,0,0.7);
}

/* Puntos indicadores (Dots) */
.dots-container {
    position: absolute;
    bottom: 15px;
    width: 100%;
    text-align: center;
}

.dot {
    cursor: pointer;
    height: 8px;
    width: 8px;
    margin: 0 4px;
    background-color: rgba(255, 255, 255, 0.6);
    border-radius: 50%;
    display: inline-block;
    transition: background-color 0.3s ease;
}

.dot.active, .dot:hover {
    background-color: var(--primary-color);
}

/* Secciones de Contenido */
.section-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 15px;
    letter-spacing: 0.5px;
}

.vehicle-description {
    margin-bottom: 30px;
}

.vehicle-description p {
    font-size: 0.92rem;
    color: var(--text-muted);
    margin-bottom: 12px;
    text-align: justify;
}

/* Botón Votar */
.action-container {
    text-align: center;
    margin-bottom: 40px;
}

.btn-vote {
    background-color: var(--accent-yellow);
    color: var(--primary-color);
    font-weight: 700;
    font-size: 0.95rem;
    padding: 12px 55px;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    transition: transform 0.2s ease, background-color 0.2s ease;
    letter-spacing: 1px;
}

.btn-vote:hover {
    background-color: #ffc735;
    transform: translateY(-2px);
}

/* Ficha Técnica */
.technical-sheet {
    border-top: 1px solid #eaeaea;
    padding-top: 25px;
}

.sheet-subtitle {
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--accent-yellow);
    margin-bottom: 15px;
    letter-spacing: 0.5px;
}

.sheet-list {
    list-style-type: disc;
    padding-left: 20px;
}

.sheet-list li {
    font-size: 0.9rem;
    color: var(--text-muted);
    margin-bottom: 8px;
}

.sheet-list li strong {
    color: var(--primary-color);
}

/* Responsive design para móviles */
@media (max-width: 600px) {
    .vehicle-detail-container {
        padding: 20px 15px;
    }

    .vehicle-title {
        font-size: 1.5rem;
    }
}

</style>
<!-- Google Fonts para una tipografía limpia y profesional -->
<link href='https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap' rel='stylesheet'>
";

get_header();
$is_profesional_sala = gec_is_profesional_sala(get_the_ID());
?>

<div
  id="content"
  class="single-candidate page-content <?php if( isset($layout_sidebar) && $layout_sidebar ) : ?>content-with-<?php echo esc_attr( $layout_sidebar ); endif; ?><?php echo esc_attr( $class ); ?>"
>
  <?php
			while ( have_posts() ) : the_post();?>

			<main class="vehicle-detail-container">

        <!-- Cabecera de Títulos -->
        <header class="vehicle-header">
            <h1 class="vehicle-title"><?php echo get_post_meta(get_the_ID(),'nombre_candidato',true); ?></h1>
            <p class="vehicle-subtitle"><?php echo get_post_meta(get_the_ID(),'subtitulo_candidato',true); ?></p>
        </header>

        <!-- Slideshow / Galería de Imágenes Dinámica y Responsiva -->
        <section class="slideshow-container" aria-label="Galería de imágenes del vehículo">
          <?php
              // Obtener las IDs guardadas en el post actual
              $gallery_ids_string = get_post_meta(get_the_ID(), '_vehicle_gallery_ids', true);

              if (!empty($gallery_ids_string)) {
                  $image_ids = explode(',', $gallery_ids_string);

                  foreach ($image_ids as $index => $attachment_id) {
                      // Obtenemos la URL de tamaño completo o grande para el slide
                      $image_url = wp_get_attachment_image_url($attachment_id, 'large');
                      $image_alt = get_post_meta($attachment_id, '_wp_attachment_image_alt', true);

                      if ($image_url) {
                          ?>
                          <div class="slide">
                              <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt ? $image_alt : 'Imagen del vehículo'); ?>">
                          </div>
                          <?php
                      }
                  }
              } else {
                  // Fallback por si no hay imágenes seleccionadas
                  echo '<div class="slide"><p style="text-align:center; padding: 40px;">No hay imágenes disponibles para este vehículo.</p></div>';
              }
              ?>
            <!--<div class="slide fade">
                <img src="https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=1200&q=80" alt="BYD Dolphin G vista lateral color naranja">
            </div>
            <div class="slide fade">
                <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1200&q=80" alt="BYD Dolphin G vista frontal">
            </div>
            <div class="slide fade">
                <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=80" alt="BYD Dolphin G detalle interior">
            </div>-->

            <!-- Botones de navegación lateral -->
            <button class="prev" onclick="plusSlides(-1)" aria-label="Imagen anterior">&#10094;</button>
            <button class="next" onclick="plusSlides(1)" aria-label="Imagen siguiente">&#10095;</button>

            <!-- Puntos indicadores -->
            <!-- Puntos indicadores generados dinámicamente según la cantidad de imágenes -->
            <div class="dots-container" role="tablist">
                <?php
                if (!empty($image_ids)) {
                    foreach ($image_ids as $index => $id) {
                        $active_class = ($index === 0) ? ' active' : '';
                        $slide_num = $index + 1;
                        echo '<span class="dot' . $active_class . '" onclick="currentSlide(' . $slide_num . ')" role="tab" aria-label="Slide ' . $slide_num . '"></span>';
                    }
                }
                ?>
            </div>
        </section>

        <!-- Sección de Descripción del Vehículo -->
        <section class="vehicle-description">
            <h2 class="section-title">DESCRIPCIÓN DEL VEHÍCULO</h2>
            <?php echo get_post_meta(get_the_ID(),'descripcion_del_vehiculo',true); ?>
        </section>

        <!-- Botón de Acción (Votar) -->
        <div class="action-container">
            <!--<button class="btn-vote" type="button">VOTAR</button>-->
            <?php if(vcsc_contest_is_open()) {?>
            <a href="#" target="_self" data-contest="<?php echo get_gec_contest_id(get_the_ID())?>" data-candidate="<?php echo get_post_meta(get_the_ID(), 'id_gce', true)?>" class="vote-button sh-button sh-button-medium loading btn-vote">
              <span class="sh-button-text vote-button-text"></span>
            </a>
            <?php } ?>
        </div>

        <!-- Ficha Técnica -->
        <!--<section class="technical-sheet">
            <h2 class="section-title">FICHA TÉCNICA</h2>
            <h3 class="sheet-subtitle"><?php echo get_post_meta(get_the_ID(),'nombre_candidato',true); ?></h3>
            <ul class="sheet-list">
                <li><strong>Silueta y proporciones:</strong> <?php echo get_post_meta(get_the_ID(),'silueta_proporciones',true); ?></li>
                <li><strong>Identidad y detalles:</strong> <?php echo get_post_meta(get_the_ID(),'identidad_detalles',true); ?></li>
                <li><strong>Colores y acabados:</strong> <?php echo get_post_meta(get_the_ID(),'colores_acabados',true); ?></li>
                <li><strong>Diseño interior:</strong> <?php echo get_post_meta(get_the_ID(),'disenio_interior',true); ?></li>
                <li><strong>Precio:</strong> <?php echo get_post_meta(get_the_ID(),'precio',true); ?></li>
            </ul>
        </section>-->

        <section class="technical-sheet">
            <h2 class="section-title">FICHA TÉCNICA</h2>
            <h3 class="sheet-subtitle"><?php echo get_post_meta(get_the_ID(),'nombre_candidato',true); ?></h3>
            <ul class="sheet-list">
                <li><strong>Motores: </strong> <?php echo get_post_meta(get_the_ID(),'motores',true); ?></li>
                <li><strong>Consumo: </strong> <?php echo get_post_meta(get_the_ID(),'consumo',true); ?></li>
                <li><strong>Dimensiones largo/ancho/alto (en metros): </strong> <?php echo get_post_meta(get_the_ID(),'dimensiones_largoanchoalto',true); ?></li>
                <li><strong>Maletero: </strong> <?php echo get_post_meta(get_the_ID(),'maletero',true); ?></li>
                <li><strong>Precio:</strong> <?php echo get_post_meta(get_the_ID(),'precio',true); ?></li>
            </ul>
        </section>

    </main>


  <?php
			endwhile;
		?>

    <?php echo get_template_part("template-parts/salsa","chiles-footer");?>


  <?php /* Clear unclosed floats */ ?>
  <div class="sh-clear"></div>
</div>


    <script
      src="https://maps.googleapis.com/maps/api/js?key=<?php echo vcsc_acf_google_map_api(array())['key'] ?>&callback=initMap&v=weekly"
      defer
    ></script>

    <!-- Script sencillo para el funcionamiento del Slideshow -->
    <script>
    let slideIndex = 1;
    let slideInterval;

    showSlides(slideIndex);
    startAutoSlide();

    function plusSlides(n) {
        clearInterval(slideInterval);
        showSlides(slideIndex += n);
        startAutoSlide();
    }

    function currentSlide(n) {
        clearInterval(slideInterval);
        showSlides(slideIndex = n);
        startAutoSlide();
    }

    function showSlides(n) {
        let i;
        let slides = document.getElementsByClassName("slide");
        let dots = document.getElementsByClassName("dot");

        if (n > slides.length) { slideIndex = 1; }
        if (n < 1) { slideIndex = slides.length; }

        for (i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }
        for (i = 0; i < dots.length; i++) {
            dots[i].className = dots[i].className.replace(" active", "");
        }

        slides[slideIndex - 1].style.display = "block";
        dots[slideIndex - 1].className += " active";
    }

    function startAutoSlide() {
        // slideInterval = setInterval(function() {
        //     slideIndex++;
        //     showSlides(slideIndex);
        // }, 4000);
    }

    const slideshowContainer = document.querySelector('.slideshow-container');

    // Pausar en escritorio con mouse
    slideshowContainer.addEventListener('mouseenter', () => clearInterval(slideInterval));
    slideshowContainer.addEventListener('mouseleave', () => startAutoSlide());

    // Soporte táctil básico (Swipe para móviles)
    let touchStartX = 0;
    let touchEndX = 0;

    slideshowContainer.addEventListener('touchstart', e => {
        touchStartX = e.changedTouches[0].screenX;
        clearInterval(slideInterval);
    }, {passive: true});

    slideshowContainer.addEventListener('touchend', e => {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
        startAutoSlide();
    }, {passive: true});

    function handleSwipe() {
        if (touchEndX < touchStartX - 50) {
            plusSlides(1); // Deslizar izquierda -> Siguiente
        }
        if (touchEndX > touchStartX + 50) {
            plusSlides(-1); // Deslizar derecha -> Anterior
        }
    }
    </script>

<?php get_footer(); ?>
