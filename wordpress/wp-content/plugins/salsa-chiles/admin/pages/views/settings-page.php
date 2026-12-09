<div class="vcsc-page">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

    <form action="<?php echo admin_url('admin-post.php?page=vcsc-admin-settings-page'); ?>" method="POST">

        <div id="universal-message-container">
            <h2>Ajustes Concurso Salsa de Chiles</h2>

            <div class="options">

                <?php
                if (isset($_GET["saved"])) {
                ?>
                    <div class="synced-success">Los datos fueron guardados</div>

                <?php } ?>


                <p>
                    <label>URL API Gestor Concursos y Encuestas</label>
                    <br />
                    <input type="text" name="vcsc_url_api_gce" placeholder="URL API Gestor Concursos y Encuestas" value="<?php echo get_option('vcsc_url_api_gce') ?>" />
                </p>

                <p>
                    <label>URL Gigya login</label>
                    <br />
                    <input type="text" name="vcsc_url_login" placeholder="URL Login Gigya" value="<?php echo get_option('vcsc_url_login') ?>" />
                </p>

                <p>
                    <label>Google Maps Key</label>
                    <br />
                    <input type="text" name="vcsc_gmaps_key" placeholder="Google Maps Key" value="<?php echo get_option('vcsc_gmaps_key') ?>" />
                </p>

                <p>
                    <label>URL Base pública</label>
                    <br />
                    <input type="text" name="vcsc_domain" placeholder="URL Base pública" value="<?php echo get_option('vcsc_domain') ?>" />
                </p>

                <p>
                    <label>Estado concurso</label>
                    <br />
                    <select name ="vcsc_contest_state">
                        <option value="no_started" <?php echo (get_option('vcsc_contest_state') == "no_started")? "selected" :"" ; ?> >No iniciado</option>
                        <option value="voting" <?php echo (get_option('vcsc_contest_state') == "voting")? "selected" :"" ; ?>>Votaciones abiertas</option>
                        <option value="voting_closed" <?php echo (get_option('vcsc_contest_state') == "voting_closed")? "selected" :"" ; ?> >Selección de ganador</option>
                        <option value="closed" <?php echo (get_option('vcsc_contest_state') == "no_started")? "closed" :"" ; ?>>Cerrado</option>
                    </select>
                  
                </p>


            </div>

            <input type="hidden" name="action" value="vcsc_settings">

            <?php
            wp_nonce_field('vcsc_admin-settings-save', 'vcsc_admin-settings-save-nonce');
            submit_button();
            ?>

    </form>
</div>