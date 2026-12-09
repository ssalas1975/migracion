<?php $metas=guiarestaurantes_get_meta_head(); ?>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
<title><?php echo $metas['title']?></title>
<?php if ($metas['url']) {?>
<link rel="canonical" href="<?php echo $metas['url']?>" />
<?php } ?>
<?php if ($metas['organization']) {?>
<meta name="organization" content="<?php echo $metas['organization']?>" />
<?php } ?>
<meta name="organization" content="Diario ABC, S.L." />
<meta name="description" content="<?php echo $metas['description']?>" />

<meta name="robots" content="<?php echo $metas['robots']?>" />
<?php
echo '<!-- 000000000000000000 -->';
?>
<?php if (!is_home()) {?>
<meta name="DC.date.issued" content="<?php echo $metas['publish_date']?>" />
<meta property="article:published_time" content="<?php echo $metas['publish_date']?>" />
<?php } ?>
<meta name="date" content="<?php echo $metas['publish_date']?>" />
<meta property="article:modified_time" content="<?php echo $metas['modified_date']?>" />

<?php if ($metas['tag']) {?>
<meta name="article:tag" content="<?php echo $metas['tag']?>" />
<?php } ?>
<?php if ($metas['section']) {?>
<meta property="article:section" content="<?php echo $metas['section']?>" />
<?php } ?>
<meta property="article:publisher" content="https://www.facebook.com/ABCes/" />
<?php  if (!guiarestaurantes_is_amp_endpoint() && $metas['amp_url']) {?>
<link rel="amphtml" href="<?php echo $metas['amp_url']?>" />
<?php } ?>
<?php  if ($metas['next']) {?>
<link rel="next" href="<?php echo $metas['next']?>" />
<?php } ?>
<?php  if ($metas['prev']) {?>
<link rel="prev" href="<?php echo $metas['prev']?>" />
<?php } ?>
<meta http-equiv="refresh" content="900" />
<link rel="alternate" type="application/rss+xml" title="Últimas noticias ABC" href="https://www.abc.es/rss/feeds/abc_ultima.xml" />
<link rel="alternate" type="application/rss+xml" title="Portada ABC" href="https://www.abc.es/rss/feeds/abcPortada.xml" />
<!--link rel="stylesheet" type="text/css" href="/wp-content/themes/GuiaRestaurantes2019/assets/css/custom.css" /-->
<meta property="fb:pages" content="7377874895" />
<meta property="fb:app_id" content="119888618039094" />
<meta property="og:title" content="<?php echo $metas['ogtitle']?>" />
<meta property="og:updated_time" content="<?php echo $metas['publish_date']?>" />
<meta property="og:url" content="<?php echo $metas['url']?>" />
<meta property="og:description" content="<?php echo $metas['ogdesc']?>" />
<meta property="og:type" content="article" />
<meta property="og:locale" content="es_ES" />
<meta property="og:site_name" content="abc" />
<meta property="og:image" content="<?php echo GR_replace_domain_img_synd($metas['image'])?>" />
<meta property="og:image:width" content="1248" />
<meta property="og:image:height" content="698" />
<meta name="twitter:title" content="<?php echo $metas['ogtitle']?>" />
<meta name="twitter:url" content="<?php echo $metas['url']?>" />
<meta name="twitter:description" content="<?php echo $metas['ogdesc']?>" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:site" content="@ABCespana" />
<meta name="twitter:image" content="<?php echo GR_replace_domain_img_synd($metas['image'])?>" />
<meta name="twitter:image:width" content="1248" />
<meta name="twitter:image:height" content="698" />
<meta name="twitter:widgets:csp" content="on" />
<link rel="publisher" href="https://plus.google.com/+AbcEs1903" />