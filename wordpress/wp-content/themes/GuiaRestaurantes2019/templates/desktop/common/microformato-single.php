
<?php
global $post;
$metas=guiarestaurantes_get_meta_head();
$subtitle=get_post_meta($post->ID,'post_subtitle',true);
if(!$subtitle)
    $subtitle="";
?>

<script type="application/ld+json">
{
  "@context": "http://schema.org",
  "@type": "NewsArticle",
  "mainEntityOfPage":{
    "@type":"WebPage",
    "@id":"<?php echo $metas['url']?>"
  },
  "headline": "<?php echo esc_attr($metas['post_title'])?>",
  "alternativeHeadline": "<?php echo esc_attr($subtitle) ?>",
  "articleBody" : "<?php echo esc_attr($metas['content'])?>",
  "description": "<?php echo esc_attr($metas['description'])?>",
  "image": {
  "@type": "ImageObject",
    "url": "<?php echo $metas['image']?>"
          <?php if($metas['image_height']) {?>
        ,"height":<?php  echo $metas['image_height']?>,
    "width":<?php  echo $metas['image_width']?>
    <?php } ?>
  },
  "articleSection": "<?php echo $metas['section']?>",
  "dateline": "Spain",
  "datePublished" : "<?php echo $metas['publish_date']?>",
  "dateModified" : "<?php echo $metas['modified_date']?>",
  "author": {
    "@type": "Person",
    "name": "Carlos Maribona"
  },
   "publisher": {
    "@type": "Organization",
    "name": "ABC.es",
    "logo": {
      "@type": "ImageObject",
     "url" : "<?php echo home_url()?>wp-content/themes/GuiaRestaurantes2019/assets/img/icons/default-mf.png",
     "width":60,
     "height":60
    }
  }
}
</script>
