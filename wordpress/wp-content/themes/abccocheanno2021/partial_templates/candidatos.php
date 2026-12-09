<div class="sidebar-detalle-coche home-detalle-firts">
    <?php require( dirname( __FILE__ )."/candidatos-widget.php"); ?>
	<?php dynamic_sidebar( 'sidebar-after-gallery-home' ); ?>
</div>
<div class="sidebar-detalle-coche home-detalle">
	<div class="inner">
        <?php
        $device = "desktop";
        if (mejorcoche_get_device() === "mobile"){
            $device="mobile";
        }
        ?>
        <?php if($device === 'mobile'){ ?>
            <div class="robapaginas_uno">
                <?php dynamic_sidebar( 'sidebar-robapaginas-post' ); ?>
            </div>
        <?php } else { ?>
            <div class="megabanner_dos">
                <?php dynamic_sidebar( 'sidebar-megabanner-segundo-post' ); ?>
            </div>
        <?php }  ?>
        <div class="title-ranking">Ranking</div>
        <div id="widget-container-ranking" style="float: none;margin: 0px auto 40px;">
            <?php dynamic_sidebar( 'sidebar-table-post' ); ?>
        </div>
        <?php if($device === 'mobile'){ ?>
            <div class="robapaginas_dos">
                <?php dynamic_sidebar( 'sidebar-robapaginas-segundo-post' ); ?>
            </div>
        <?php } else { ?>
            <div class="megabanner_tres">
                <?php dynamic_sidebar( 'sidebar-megabanner-tercero-post' ); ?>
            </div>
        <?php } ?>
	</div>
</div>