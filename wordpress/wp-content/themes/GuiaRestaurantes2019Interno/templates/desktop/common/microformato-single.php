
<?php
global $post;
$metas=guiarestaurantes_get_meta_head();
$subtitle=get_post_meta($post->ID, 'post_subtitle', true);
if (!$subtitle) {
    $subtitle="";
}

$contenido = str_replace("\"", "", $post->post_content);
$re = '/href(.*)(.["]+)/m';
$contenido = preg_replace($re, '', $contenido);
// $contenido = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $contenido);
$contenido = utf8_decode(mb_convert_encoding(strip_tags($contenido), 'UTF-8', 'HTML-ENTITIES'));
$reScriptTags = '/<script[\s\S]*?>[\s\S]*?<\/script>/i';
$contenido = preg_replace($reScriptTags, '', $contenido);

$contenido = esc_attr($metas['content']);
$dato = 0;
switch (get_option('paywalloptions')["closeBlogUsertype"]) {
    case '0':
        if (get_post_meta($post->ID, 'registerUser', true) == 'Yes') {
            $dato = 1;
            $contenido = apply_filters('paywall_content', $contenido);
        //registrado
        } elseif (get_post_meta($post->ID, "extra", true) == 'Yes') {
            $dato = 2;
            $contenido = apply_filters('paywall_content', $contenido);
            //suscriptor
        }
        break;
    case '1':
        if (get_post_meta($post->ID, 'extra', true) != 'No') {
            $dato = 3;
            $contenido = apply_filters('paywall_content', $contenido);
            //suscriptor
        }
        break;
    case '2':
        if (get_post_meta($post->ID, 'registerUser', true) != 'No') {
            $dato = 4;
            $contenido = apply_filters('paywall_content', $contenido);
            //registrado
        }
        break;
}
echo '<!-- ';
var_dump(get_option('paywalloptions')["closeBlogUsertype"]);
echo ' VALOR DATO ' .$dato;
var_dump($contenido);
echo ' -->';
$contenido = str_replace('"', '', str_replace('\\', "", strip_tags($contenido)));

/**
 * Limitar el número de palabras para el microformato
 */
$isAccessibleForFree = "False";
if (get_option('paywalloptions')["closeBlogUsertype"] == '0') {
    $isAccessibleForFree = 'True';
}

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
  "alternativeHeadline": "<?php echo esc_attr($subtitle); ?>",
  "articleBody" : "<?php echo $contenido; ?>",
  "description": "<?php echo esc_attr($metas['description']); ?>",
  "image": {
  "@type": "ImageObject",
    "url": "<?php echo $metas['image']?>"
          <?php if ($metas['image_height']) {?>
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
  },
  <?php
    if (get_option('paywalloptions')["closeBlogUsertype"] == '0') {
        echo '</script>';
    } else {
        echo '"isAccessibleForFree":"'.$isAccessibleForFree.'",
            "hasPart":{
                "@type":"WebPageElement",
                "isAccessibleForFree":"'.$isAccessibleForFree.'",
                "cssSelector":".paywall"
            }
        }
        </script>
        ';
    }
  ?>
