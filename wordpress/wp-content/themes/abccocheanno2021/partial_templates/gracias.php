<!-- Template name: partial-template-Gracias -->
<div class="sidebar-detalle-coche home-detalle-firts gracias">
    <?php
    if( isset($_POST['cId']) &&  isset($_POST['catId']) &&  isset($_POST['voteId']) &&  isset($_POST['userId']) ){
        echo '<input id="input-hidden-contest-id" name="input-hidden-contest-id" type="hidden" value="'.$_POST['cId'].'">';
        echo '<input id="input-hidden-candidate-id" name="input-hidden-candidate-id" type="hidden" value="'.$_POST['catId'].'">';
        echo '<input id="input-hidden-vote-id" name="input-hidden-vote-id" type="hidden" value="'.$_POST['voteId'].'">';
        echo '<input id="input-hidden-user-id" name="input-hidden-user-id" type="hidden" value="'.$_POST['userId'].'">';
    }else{
        $newURL = '/';
        header('Location: '.$newURL);
    }
    ?>
    <?php the_content(); ?>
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