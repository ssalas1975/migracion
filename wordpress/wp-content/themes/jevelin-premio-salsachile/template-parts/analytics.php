
<?php $analytics = jevelin_vcsc_get_analytics(); ?>

<script>
        TagManager.ready.then(function() {
        TagManager.set({
                reportSuite:'vocabces,voces',
                site:'abc',
                sitioRegistro: 'abc',
                seccion: 'gastronomia',
                subseccion1: 'premio-gastronomico',
                subseccion2: '<?php echo $analytics['subseccion2']; ?>',
                subseccion3: '<?php echo $analytics['subseccion3']; ?>',
                tipoDominio: 1,
                tipoContenido: '<?php echo $analytics['tipoContenido']; ?>',
                tipoContenidoA : '<?php echo $analytics['tipoContenidoA']; ?>',
                titular: '<?php echo $analytics['titular']; ?>',
                idioma: 'es',
                plataformaContenido: 'm-responsive',
                contenidopremium: 'no',
                domain: 'www.abc.es',
                edicion:'nacional',
                url: document.location.href,
                sistemapublicacion: 'wordpress',
                tipologialogin: '1'
            }).track();
        }
        );
</script>    