
<aside class="modulo blogs">
    <h3 class="titulo-modulo"><?php echo $widget_title?></h3>
    <?php
    foreach($links as $link){
    ?>
    <article class="blog">
        <?php if($link['image']){ ?>
        <span class="avatar s ">
            <amp-img src="<?php echo wp_get_attachment_image_src($link['image'],"icon")[0] ?>" alt="<?php echo $link['title']?>" width="30" height="30"></amp-img>
        </span>
        <?php } ?>
        <span class="textos">
            <h4 class="titular">
                <a target="_blank" href="<?php echo $link['url'] ?>" title="<?php echo $link['title'] ?>">
                    <?php echo $link['title'] ?>
                </a>
            </h4>
        </span>
    </article>
    <?php
    }
    ?>

</aside>