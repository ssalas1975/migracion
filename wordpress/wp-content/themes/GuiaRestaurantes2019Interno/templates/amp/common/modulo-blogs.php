<?php
$latests_posts=ServiceResultWrapper::createFromKrammer(KrammerHelper::getLatest(10,"tipo:blog&orfilter=id_blog:".$blogs_ids),$single_blogs,$ipp);
?>
<aside class="modulo blogs">
    <h3 class="titulo-modulo">Blogs</h3>
    <?php
    foreach($latests_posts as $post_blog){
    ?>
    <article class="blog">
        <span class="avatar s ">
            <amp-img src="<?php echo $post_blog->author_avatar?>" alt="<?php echo $post_blog->author_name?>" layout="fixed" width="30" height="30"></amp-img> 
        </span>
        <span class="textos">
            <h4 class="titular">
                <a href="<?php echo $post_blog->url?>" title="<?php echo $post_blog->title?>">
                    <?php echo $post_blog->title?>
                </a>
            </h4>
            <footer>
                <a class="enlace-blog" href="<?php echo $post_blog->blog_url ?>" title="<?php echo $post_blog->blog_name?>">
                    <?php echo $post_blog->blog_name?>
                </a>
                <span class="autor">por <?php echo $post_blog->author_name?></span>
            </footer>
        </span>
    </article>
    <?php
    }
    ?>

</aside>