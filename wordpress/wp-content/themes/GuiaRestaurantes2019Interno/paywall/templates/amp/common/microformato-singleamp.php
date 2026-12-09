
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

switch (get_option('paywalloptions')["closeBlogUsertype"]) {
    case '0':
        switch (PAYWALL_USER_TYPE) {
            case 'anonimo':
                if (get_post_meta($post->ID, 'registerUser', true) == 'Yes') {
                    // $contenido = apply_filters('paywall_content', $contenido);
                    $isAccessibleForFree = ',
                    "isAccessibleForFree":"False",
                        "hasPart":{
                            "@type":"WebPageElement",
                            "isAccessibleForFree":"False",
                            "cssSelector":".paywall"
                        }
                    }
                    </script>
                    ';
                } elseif (get_post_meta($post->ID, "extra", true) == 'Yes') {
                    // $contenido = apply_filters('paywall_content', $contenido);
                    $isAccessibleForFree = ',
                    "isAccessibleForFree":"False",
                        "hasPart":{
                            "@type":"WebPageElement",
                            "isAccessibleForFree":"False",
                            "cssSelector":".paywall"
                        }
                    }
                    </script>';
                } else {
                    $isAccessibleForFree = '}</script>';
                }
                break;
            case 'registrado':
                if (get_post_meta($post->ID, "extra", true) == 'Yes') {
                    // $contenido = apply_filters('paywall_content', $contenido);
                    $isAccessibleForFree = ',
                    "isAccessibleForFree":"False",
                        "hasPart":{
                            "@type":"WebPageElement",
                            "isAccessibleForFree":"False",
                            "cssSelector":".paywall"
                        }
                    }
                    </script>';
                } elseif (get_post_meta($post->ID, "registerUser", true) == 'Yes') {
                    $isAccessibleForFree = ',
                    "isAccessibleForFree":"False",
                        "hasPart":{
                            "@type":"WebPageElement",
                            "isAccessibleForFree":"False",
                            "cssSelector":".paywall"
                        }
                    }
                    </script>';
                } else {
                    $isAccessibleForFree = '}</script>';
                }
                break;
            case 'suscriptor':
                if (get_post_meta($post->ID, "extra", true) == 'Yes' || get_post_meta($post->ID, "registerUser", true) == 'Yes') {
                    $isAccessibleForFree = ',
                    "isAccessibleForFree":"False",
                        "hasPart":{
                            "@type":"WebPageElement",
                            "isAccessibleForFree":"False",
                            "cssSelector":".paywall"
                        }
                    }
                    </script>';
                } else {
                    $isAccessibleForFree = '}</script>';
                }
                break;
        }
        
        break;
    case '1':
        switch (PAYWALL_USER_TYPE) {
            case 'anonimo':
                if (get_post_meta($post->ID, "extra", true) == 'No' || get_post_meta($post->ID, "registerUser", true) == 'No') {
                    $isAccessibleForFree = '}</script>';
                } else {
                    // $contenido = apply_filters('paywall_content', $contenido);
                    $isAccessibleForFree = ',
                        "isAccessibleForFree":"False",
                            "hasPart":{
                                "@type":"WebPageElement",
                                "isAccessibleForFree":"False",
                                "cssSelector":".paywall"
                            }
                        }
                        </script>';
                }
            break;
            case 'registrado':
                if (get_post_meta($post->ID, "extra", true) == 'No' || get_post_meta($post->ID, "registerUser", true) == 'No') {
                    $isAccessibleForFree = '}</script>';
                } else {
                    // $contenido = apply_filters('paywall_content', $contenido);
                    $isAccessibleForFree = ',
                    "isAccessibleForFree":"False",
                        "hasPart":{
                            "@type":"WebPageElement",
                            "isAccessibleForFree":"False",
                            "cssSelector":".paywall"
                        }
                    }
                    </script>';
                }
            break;
            case 'suscriptor':
                if (get_post_meta($post->ID, "extra", true) == 'No' || get_post_meta($post->ID, "registerUser", true) == 'No') {
                    $isAccessibleForFree = '}</script>';
                } else {
                    $isAccessibleForFree = ',
                    "isAccessibleForFree":"False",
                        "hasPart":{
                            "@type":"WebPageElement",
                            "isAccessibleForFree":"False",
                            "cssSelector":".paywall"
                        }
                    }
                    </script>';
                }
            break;
        }
        break;
    case '2':
        switch (PAYWALL_USER_TYPE) {
            case 'anonimo':
                if (get_post_meta($post->ID, "extra", true) == 'No' || get_post_meta($post->ID, "registerUser", true) == 'No') {
                    $isAccessibleForFree = '}</script>';
                } else {
                    // $contenido = apply_filters('paywall_content', $contenido);
                    $isAccessibleForFree = ',
                        "isAccessibleForFree":"False",
                            "hasPart":{
                                "@type":"WebPageElement",
                                "isAccessibleForFree":"False",
                                "cssSelector":".paywall"
                            }
                        }
                        </script>';
                }
            break;
            case 'registrado':
                if (get_post_meta($post->ID, "extra", true) == 'No' || get_post_meta($post->ID, "registerUser", true) == 'No') {
                    $isAccessibleForFree = '}</script>';
                } else {
                    $isAccessibleForFree = ',
                    "isAccessibleForFree":"False",
                        "hasPart":{
                            "@type":"WebPageElement",
                            "isAccessibleForFree":"False",
                            "cssSelector":".paywall"
                        }
                    }
                    </script>';
                }
            break;
            case 'suscriptor':
                if (get_post_meta($post->ID, "extra", true) == 'No' || get_post_meta($post->ID, "registerUser", true) == 'No') {
                    $isAccessibleForFree = '}</script>';
                } else {
                    $isAccessibleForFree = ',
                    "isAccessibleForFree":"False",
                        "hasPart":{
                            "@type":"WebPageElement",
                            "isAccessibleForFree":"False",
                            "cssSelector":".paywall"
                        }
                    }
                    </script>';
                }
            break;
        }
        break;
    default:
        $isAccessibleForFree = '}</script>';
        break;

}
echo '<!-- ';
echo ' MICROFORMATO AMP PAYWALL ';
var_dump($metas['description']);
echo ' -->';
$contenido = str_replace('"', '', str_replace('\\', "", strip_tags($contenido)));
$contenido = html_entity_decode($contenido);
$contenido = str_replace('<strong>', '', $contenido);
$contenido = str_replace('</strong>', '', $contenido);

$metaDescription = mb_convert_encoding($metas['description'], 'UTF-8', 'HTML-ENTITIES');
$metaDescription = str_replace("\"", "", $metaDescription);
$metaDescription = html_entity_decode($metaDescription);
$metaDescription = str_replace('<strong>', '', $metaDescription);
$metaDescription = str_replace('</strong>', '', $metaDescription);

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
  "description": "<?php echo $metaDescription; ?>",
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
  }
  <?php
    echo $isAccessibleForFree;
  ?>
