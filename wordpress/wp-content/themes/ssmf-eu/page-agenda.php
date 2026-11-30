<?php
/* Template Name: Página agenda*/
get_header();
?>
<main>
<div class="ssmf agenda">

    <!-- BOTON SUPLEMENTO -->
    <?php get_template_part('includes/bloque', 'boton-suplemento'); ?>
    <!-- FIN BOTON SUPLEMENTO -->

    <!-- MIGAS -->
    <div class="breadcrumb">
        <p><a href="<?php echo home_url(); ?>">SSMF</a> - AGENDA</p>
    </div>
    <!-- FIN MIGAS -->

<?php
// Temporada activa
$temporada_activa = get_option('ssmf_temporada_activa', 'primavera');

// Filtros
$dia_seleccionado       = isset($_GET['dia']) ? sanitize_text_field($_GET['dia']) : '';
$actividad_seleccionada = isset($_GET['actividad']) ? sanitize_text_field($_GET['actividad']) : '';
$primera_carga          = empty($_GET);

// Obtener días
$desfiles = get_posts([
    'post_type'      => ['desfile','foro','beautyday'],
    'posts_per_page' => -1,
    'tax_query'      => [[
        'taxonomy' => 'temporada',
        'field'    => 'slug',
        'terms'    => $temporada_activa,
    ]],
]);

$dias = [];
foreach ($desfiles as $post) {
    $fecha = get_field('fecha', $post->ID);
    if ($fecha) $dias[] = $fecha;
}
$dias = array_unique($dias);
sort($dias);
?>

    <div class="listado">
        <header>
            <h1>Agenda</h1>
            <form method="get" class="filtro-agenda agenda-filtros" id="filtro-agenda">

                <select name="dia" id="dia">
                    <option value="" hidden <?php selected($dia_seleccionado, ''); ?>>Eguna</option>
                    <option value="" <?php echo !$primera_carga && $dia_seleccionado === '' ? 'selected' : ''; ?>>Egun guztiak</option>
                    <?php foreach ($dias as $dia): ?>
                        <option value="<?php echo esc_attr($dia); ?>" <?php selected($dia_seleccionado, $dia); ?>>
                            <?php echo esc_html(date_i18n('m/d', strtotime($dia))); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="actividad" id="actividad">
                    <option value="" hidden <?php selected($actividad_seleccionada, ''); ?>>Jarduera</option>
                    <option value="" <?php echo !$primera_carga && $actividad_seleccionada === '' ? 'selected' : ''; ?>>Jarduera guztiak</option>
                    <option value="desfile" <?php selected($actividad_seleccionada, 'desfile'); ?>>Desfileak</option>
                    <option value="foro" <?php selected($actividad_seleccionada, 'foro'); ?>>Foroak</option>
                    <option value="beautyday" <?php selected($actividad_seleccionada, 'beautyday'); ?>>Beauty Days</option>
                </select>

            </form>
        </header>

<?php
$args = [
    'post_type'      => ['desfile', 'foro', 'beautyday'],
    'posts_per_page' => -1,
    'tax_query'      => [[
        'taxonomy' => 'temporada',
        'field'    => 'slug',
        'terms'    => $temporada_activa,
    ]],
    'orderby' => 'meta_value',
    'order'   => 'ASC',
];

if ($dia_seleccionado !== '') {
    $args['meta_query'][] = [
        'key'     => 'fecha',
        'value'   => $dia_seleccionado,
        'compare' => '=',
        'type'    => 'DATE',
    ];
}

if ($actividad_seleccionada !== '') {
    $args['post_type'] = $actividad_seleccionada;
}

$desfiles = get_posts($args);

// Items
$items = [];
foreach ($desfiles as $desfile) {
    foreach (['participantes' => 'personas', 'ponencias' => 'ponentes'] as $campo => $campo_personas) {
        $bloques = get_field($campo, $desfile->ID);
        if (!$bloques) continue;

        foreach ($bloques as $firma) {
            $foto = get_field('foto', $firma->ID) ?: get_the_post_thumbnail_url($firma->ID, 'full');

            $items[] = [
                'desfile'     => $desfile,
                'firma'       => $firma,
                'hora_inicio' => get_field('hora_inicio', $firma->ID),
                'hora_fin'    => get_field('hora_fin', $firma->ID),
                'logo'        => get_field('logo_colaborador', $firma->ID),
                'titulo'      => get_field('titulo', $firma->ID),
                'foto'        => $foto,
                'personas'    => get_field($campo_personas, $firma->ID),
            ];
        }
    }
}

usort($items, fn($a, $b) => strcmp($a['hora_inicio'], $b['hora_inicio']));
?>

<?php if ($items): ?>

    <?php if ($dia_seleccionado): ?>

        <div class="agenda dia ponencias">
            <h2>
                <?php echo esc_html(date_i18n('Y', strtotime($dia_seleccionado))); ?>eko
                <?php echo esc_html(date_i18n('F', strtotime($dia_seleccionado))); ?>ren
                <?php echo esc_html(date_i18n('j', strtotime($dia_seleccionado))); ?>
            </h2>
            <?php foreach ($items as $item): ?>
                <?php include locate_template('includes/agenda-item.php'); ?>
            <?php endforeach; ?>
        </div>

    <?php else: ?>

<?php
$agenda_por_fecha = [];
foreach ($items as $item) {
    $fecha = get_field('fecha', $item['desfile']->ID);
    if (!$fecha) continue;
    $agenda_por_fecha[$fecha][] = $item;
}

ksort($agenda_por_fecha);

foreach ($agenda_por_fecha as &$grupo) {
    usort($grupo, fn($a, $b) => strcmp($a['hora_inicio'], $b['hora_inicio']));
}
?>

        <div class="agenda dia ponencias">
            <?php foreach ($agenda_por_fecha as $fecha => $items_dia): ?>
                <h2>
                    <?php echo esc_html(date_i18n('Y', strtotime($fecha))); ?>eko
                    <?php echo esc_html(date_i18n('F', strtotime($fecha))); ?>ren
                    <?php echo esc_html(date_i18n('j', strtotime($fecha))); ?>
                </h2>
                <?php foreach ($items_dia as $item): ?>
                    <?php include locate_template('includes/agenda-item.php'); ?>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>

<?php else: ?>
    <p>Ez dago parte-hartzailerik egun honetarako.</p>
<?php endif; ?>

    </div>
</div>
<main>
<script>
	/*--AGENDA--*/

document.addEventListener('DOMContentLoaded', function() {
    const filtros = document.querySelectorAll('#filtro-agenda select');
    filtros.forEach(select => {
        select.addEventListener('change', function() {
            this.form.submit();
        });
    });
});
	
	(() => {
  const eventos = document.querySelectorAll('article');

  const OPACITY_MS   = 100; 
  const HEIGHT_MS    = 100; 
  const SCROLL_OFFSET = 12; 

  let abierto = null;
  let ro = null;           
  let onWinResize = null;  

  const medir = dev => dev.offsetHeight;
  const setH  = (el, px) => el.style.height = px + 'px';

  function doScrollTo(el) {
    const rect = el.getBoundingClientRect();
    const y = rect.top + window.scrollY - SCROLL_OFFSET;
    window.scrollTo({ top: Math.max(0, y), behavior: 'smooth' });
  }

  function abrir(ev) {
    const desarrollo = ev.querySelector('.datos');
    const ajuste     = ev.querySelector('.ajuste');

    // Reinicia opacidad para que no se herede la del fadeOut anterior
    desarrollo.style.opacity = '0';
    ev.classList.add('abierto');

    // Pequeño delay para que el cambio a opacity 1 se anime
    requestAnimationFrame(() => {
      desarrollo.style.opacity = '1';
    });

    const desde = ajuste.offsetHeight;
    const hasta = medir(desarrollo);
    setH(ajuste, desde);
    ajuste.getBoundingClientRect();
    setH(ajuste, hasta);

    const onEnd = (e) => {
      if (e.propertyName !== 'height') return;
      ajuste.removeEventListener('transitionend', onEnd);
      if (abierto === ev) doScrollTo(ev);
    };
    ajuste.addEventListener('transitionend', onEnd, { once: true });

    activarObservers(ev);
    abierto = ev;
  }

  function cerrar(ev) {
    const ajuste = ev.querySelector('.ajuste');

    const desde = ajuste.offsetHeight;
    setH(ajuste, desde);
    ajuste.getBoundingClientRect();
    setH(ajuste, 0);

    const end = (e) => {
      if (e.propertyName !== 'height') return;
      ajuste.removeEventListener('transitionend', end);
      ev.classList.remove('abierto');
    };
    ajuste.addEventListener('transitionend', end, { once: true });

    setTimeout(() => ev.classList.remove('abierto'), HEIGHT_MS + 60);

    if (abierto === ev) {
      desactivarObservers();
      abierto = null;
    }
  }

  function fadeOutYcerrar(ev, done) {
    if (!ev) return done();
    const desarrollo = ev.querySelector('.datos');
    desarrollo.style.opacity = '0';
    setTimeout(() => { cerrar(ev); done(); }, OPACITY_MS);
  }

  function toggle(ev) {
    const ya = ev === abierto;
    if (ya) {
      fadeOutYcerrar(abierto, () => {});
    } else {
      fadeOutYcerrar(abierto, () => abrir(ev));
    }
  }

  function realinear() {
    if (!abierto) return;
    const dev = abierto.querySelector('.datos');
    const aj  = abierto.querySelector('.ajuste');
    setH(aj, medir(dev));
  }

  function activarObservers(ev) {
    desactivarObservers();
    const dev = ev.querySelector('.datos');

    ro = new ResizeObserver(realinear);
    ro.observe(dev);

    onWinResize = () => realinear();
    window.addEventListener('resize', onWinResize);

    dev.querySelectorAll('img').forEach(img => {
      if (!img.complete) img.addEventListener('load', realinear, { once: true });
    });
  }

  function desactivarObservers() {
    ro?.disconnect(); ro = null;
    if (onWinResize) {
      window.removeEventListener('resize', onWinResize);
      onWinResize = null;
    }
  }

  eventos.forEach(ev => ev.addEventListener('click', () => toggle(ev)));

  document.addEventListener('click', (e) => {
    if (!abierto) return;
    if (!abierto.contains(e.target)) {
      fadeOutYcerrar(abierto, () => {});
    }
  });
})();

		
</script>    
<?php get_footer(); ?>
