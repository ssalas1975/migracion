<?php
//http://fibabc9.abc.es/wp-content/themes/Newspaper-fibabc/fibabac_includes/widgets/listar-videos.php
//http://des-fibabc.abc.es/wp-content/themes/Newspaper-fibabc/fibabac_includes/widgets/listar-videos.php
//require_once( explode( "wp-content" , __FILE__ )[0] . "wp-load.php" );
//listarVideos();
//phpinfo();

/*
$uploads_tmp_dir = '/NFS/misc/ms/abc/tmp_upload/';


$tags = array(
    '505_Cultura_cultura/main',
    'X:No_Publicar',
    'PROY:FIBABC_NOVENA_EDICION',
    'SECCION:'.$type
);

$metaData = array(
    'name' => utf8_encode($data['ctitulo']),
    'long_description' => $data['sinopsis'],
    'tags' => bc_tags($tags),
    'state' => 'INACTIVE'
);


$url = get_bloginfo('wpurl').'/wp-content/uploads/videosfibabc_temp/';



$showEnv = get_option( 'show_environment', '');
if($showEnv == 'PRO'){
    $bc = new BrightCoveHelper($tags, $url, 'prod');
    $filenameVideo = '60seg-test-prod.mp4';
}else{
    $bc = new BrightCoveHelper($tags, $url, 'dts');
    $filenameVideo = 'testeo-60s-sin-fechaestreno.mp4';
}

echo '-BCOBJECT:';
var_dump($bc);


$bc->setHost( get_bloginfo('wpurl') );
$uploadedfileURL = get_bloginfo('wpurl').'/wp-content/uploads/videosfibabc_temp/'.$filenameVideo;
$idVideo = $bc->createVideo($uploadedfileURL, $metaData);


var_dump($showEnv);
echo '-get_bloginfourl:';
var_dump(get_bloginfo('wpurl'));
echo '-uploadedfileURL:';
var_dump($uploadedfileURL);
echo '-IDVIDEO:';
var_dump($idVideo);

exit;
*/