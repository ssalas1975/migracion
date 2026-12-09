
<div class="vocento-paywall--page">
    <div class="vocento-paywall-page--title">
        <span>Vocento Paywall:</span>Ajustes template
    </div>
    <div class="vocento-paywall-page--content">



        <form class="vocento-paywall-page-content--form" method="post">


            <h3>Modo de carga de templates</h3>
            <hr />



            <div class="vocento-paywall-settings-row">
                <div class="vocento-paywall-settings-checkboxes">
                    <div>
                        <input type="radio" name="original_template" id="original" value="true" <?php echo (PayWallOptionsManager::getOption("original_template")) ? "checked" : "" ?> />
                        <label for="original">Original</label>
                    </div>
                    <br />
                    <div class="vocento-paywall--info">
                        En el modo original se buscará el mismo template original del theme, pero en la carpeta "/paywall" del theme.
                        <br />
                        <br />
                        <b>Ejemplo:</b>
                        <br />
                        <br />Si el theme para cargar una post utiliza el fichero "my-custom-single.php" , esta opción buscará un fichero llamado "my-custom-single.php" dentro de la carpeta "/paywall"

                    </div>

                    <div>
                        <input type="radio" name="original_template" id="overwrite" value="" <?php echo (PayWallOptionsManager::getOption("original_template")=="") ? "checked" : "" ?> />
                        <label for="overwrite">Sobreescrito</label>
                    </div>
                    <br />
                    <div class="vocento-paywall--info">
                        En el modo sobreescrito se buscarán una serie de ficheros predefinidos dentro de la carpeta "/paywall" del theme en función del tipo de contenido.
                        <br />
                        Los ficheros son los siguientes:
                        <ul>
                            <li>
                                Home
                                <span class="small">(*Buscará "home.php" en /[theme]/paywall)</span>
                            </li>
                            <li>
                                Categorias
                                <span class="small">(*Buscará "category.php" en /[theme]/paywall)</span>
                            </li>
                            <li>
                                Taxonomias
                                <span class="small">(*Buscará "taxonomy.php" en /[theme]/paywall)</span>
                            </li>
                            <li>
                                Tags
                                <span class="small">(*Buscará "tag.php" en /[theme]/paywall)</span>
                            </li>
                            <li>
                                Autor
                                <span class="small">(*Buscará "author.php" en /[theme]/paywall)</span>
                            </li>
                            <li>
                                Búsquedas
                                <span class="small">(*Buscará "search.php" en /[theme]/paywall)</span>
                            </li>
                            <li>
                                Archivo
                                <span class="small">(*Buscará "archive.php" en /[theme]/paywall)</span>
                            </li>
                            <li>
                                Single
                                <span class="small">(*Buscará "single.php" en /[theme]/paywall)</span>
                            </li>
                        </ul>
                        <br />
                        <br />
                        <b>Ejemplo:</b>
                        <br />
                        <br />Si se solicita esta url http://www.mysite.com/category/mi-category, se buscará el fichero llamado "category.php" dentro de la carpeta "/paywall".

                    </div>


                </div>
            </div>

            <?php submit_button(); ?>

        </form>
    </div>
</div>