<main class="main estructura-portada">

    <?php

    $wpquery=guiarestaurantes_get_home_query_posts();

    set_query_var('query', $wpquery);

    guiarestaurantes_get_template_part("home/row", "top");

    ?>
    <?php guiarestaurantes_get_sidebar('gr-home-row-1-desktop') ?>

    <section class="caja-portada">
        <span class="fila">
            <span class="col8">
                <?php guiarestaurantes_get_sidebar('gr-home-grid-1-desktop') ?>
            </span>
            <span class="col4 sidebar">
                <?php guiarestaurantes_get_sidebar('gr-home-grid-sidebar-1-desktop') ?>
            </span>
            </span>

    </section>

    <?php

    guiarestaurantes_get_sidebar('gr-home-row-2-desktop')

    ?>

    <section class="caja-portada">
        <span class="fila">
            <span class="col8">
                <?php guiarestaurantes_get_sidebar('gr-home-grid-2-desktop') ?>
            </span>

            <span class="col4 sidebar">
                <?php guiarestaurantes_get_sidebar('gr-home-grid-sidebar-2-desktop') ?>
            </span>
        </span>

    </section>

    <?php

    guiarestaurantes_get_sidebar('gr-home-row-3-desktop')

    ?>

    <section class="caja-portada">
        <span class="fila">
            <span class="col8">
                <?php guiarestaurantes_get_sidebar('gr-home-grid-3-desktop') ?>
            </span>
            <span class="col4 sidebar">
                <?php guiarestaurantes_get_sidebar('gr-home-grid-sidebar-3-desktop') ?>
            </span>
        </span>

    </section>


    <?php

    guiarestaurantes_get_sidebar('gr-home-row-4-desktop')

    ?>

    <section class="caja-portada">
        <span class="fila">
            <span class="col8">
                <?php guiarestaurantes_get_sidebar('gr-home-grid-4-desktop') ?>
            </span>

            <span class="col4 sidebar">
                <?php guiarestaurantes_get_sidebar('gr-home-grid-sidebar-4-desktop') ?>
            </span>
        </span>

    </section>
   
    <?php

    guiarestaurantes_get_sidebar('gr-home-row-5-desktop')

    ?>

    <section class="caja-portada">
        <span class="fila">
            <span class="col8">
                <?php guiarestaurantes_get_sidebar('gr-home-grid-5-desktop') ?>
            </span>

            <span class="col4 sidebar">
                <?php guiarestaurantes_get_sidebar('gr-home-grid-sidebar-5-desktop') ?>
            </span>
        </span>

    </section>

</main>