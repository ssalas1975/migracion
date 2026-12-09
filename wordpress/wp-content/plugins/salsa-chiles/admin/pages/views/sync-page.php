<div class="vcsc-page">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

    <form action="<?php echo admin_url('admin-post.php?page=vcsc-admin-sync-page'); ?>" method="POST">

        <div id="universal-message-container">
            <h2>Descargar datos</h2>
            <p>
                Se descargarán los datos de participantes de la fuente externa (Gestor de Concursos y Encuestas)<br />
                Los participantes que ya existan no serán modificados.
            </p>
            <input type="hidden" name="synced" value="synced">
            <input type="hidden" name="action" value="vcsc_sync">


            <?php
            if (isset($_GET["synced"])) {
            ?>
                <div class="synced-success">Importacón completada</div>

            <?php } ?>


            <?php
            wp_nonce_field('vcsc-admin-sync-save', 'vcsc-admin-sync');
            submit_button();
            ?>

    </form>
</div>