
<div class="vocento-paywall--page">
    <div class="vocento-paywall-page--title">
        <span>Vocento Paywall:</span>Listas
    </div>
    <div class="vocento-paywall-page--content">
        <div class="vocento-paywall--info">
            Seleccione los listados que desea que carguen los templates de la carpeta "paywall" de su theme.
            <br />
            <b style="color:red">ATENCIÓN: Si marca un listado que no tenga template en la carpeta "paywall" de su theme se devolverá un error 500.</b>
        </div>

        <form class="vocento-paywall-page-content--form" method="post">

            <?php
            $lists = PayWallOptionsManager::getOption("lists");
            ?>

            <div class="lists-div">
                <input type="checkbox" name="lists[]" id="home" value="<?php echo PayWallListType::HOME ?>" <?php echo (in_array(PayWallListType::HOME,  $lists)) ? "checked" : "" ?> />
                <label for="home">
                    Home
                </label>
                <br />
            </div>

            <div class="lists-div">
                <input type="checkbox" name="lists[]" id="category" value="<?php echo PayWallListType::CATEGORY ?>" <?php echo (in_array(PayWallListType::CATEGORY,  $lists)) ? "checked" : "" ?> />
                <label for="category">
                    Categorias
                </label>
                <br />
            </div>
            <div class="lists-div">
                <input type="checkbox" name="lists[]" id="taxonomy" value="<?php echo PayWallListType::TAXONOMY ?>" <?php echo (in_array(PayWallListType::TAXONOMY,  $lists)) ? "checked" : "" ?> />
                <label for="taxonomy">
                    Taxonomias
                </label>
                <br />
            </div>
            <div class="lists-div">
                <input type="checkbox" name="lists[]" id="tag" value="<?php echo PayWallListType::TAG ?>" <?php echo (in_array(PayWallListType::TAG,  $lists)) ? "checked" : "" ?> />
                <label for="tag">
                    Tags
                 </label>
                <br />
            </div>
            <div class="lists-div">
                <input type="checkbox" name="lists[]" id="author" value="<?php echo PayWallListType::AUTHOR ?>" <?php echo (in_array(PayWallListType::AUTHOR,  $lists)) ? "checked" : "" ?> />
                <label for="author">
                    Autor
                 </label>
                <br />
            </div>
            <div class="lists-div">
                <input type="checkbox" name="lists[]" id="search" value="<?php echo PayWallListType::SEARCH ?>" <?php echo (in_array(PayWallListType::SEARCH,  $lists)) ? "checked" : "" ?> />
                <label for="search">
                    Búsquedas
                </label>
                <br />
            </div>
            <div class="lists-div">
                <input type="checkbox" name="lists[]" id="archive" value="<?php echo PayWallListType::ARCHIVE ?>" <?php echo (in_array(PayWallListType::ARCHIVE,  $lists)) ? "checked" : "" ?> />
                <label for="archive">
                    Archivo
                 </label>
                <br />
            </div>

            <?php submit_button(); ?>

        </form>
    </div>
</div>