<?php
//http://fibabc9.abc.es/wp-content/themes/Newspaper-fibabc/fibabac_includes/widgets/listar-videos.php
//http://des-fibabc.abc.es/wp-content/themes/Newspaper-fibabc-2020/fibabac_includes/widgets/listar-videos.php
//http://fibabc2020.abc.es/wp-content/themes/Newspaper-fibabc-2020/fibabac_includes/widgets/listar-videos.php
/*
 * PRUEBAS SCRIPT BC:
 * ?prueba-1=prueba-1
 * ?prueba-2=prueba-2&bc-host=http://fibabc2020.abc.es&bc-url=http://fibabc2020.abc.es&bc-number=4 - OK
 */


//require_once( explode( "wp-content" , __FILE__ )[0] . "wp-load.php" );
//
//listarVideos();
//
//if (isset($_GET['prueba-1']) && 'prueba-1' == $_GET['prueba-1']) {
//
//    $uploads_tmp_dir = '/NFS/misc/ms/abc/tmp_upload/';
//
//    $tags = array(
//        '505_Cultura_cultura/main',
//        'X:No_Publicar',
//        'PROY:FIBABC_DECIMA_EDICION',
//        'SECCION:'.'i-cortos'
//    );
//
//    $metaData = array(
//        'name' => utf8_encode('titulo pruebas pro 2020- 1'),
//        'long_description' => 'titulo pruebas pro 2020- 1',
//        'tags' => bc_tags($tags),
//        'state' => 'INACTIVE'
//    );
//
//    $url = get_bloginfo('wpurl').'/wp-content/uploads/videosfibabc_temp/';
//
//    $showEnv = get_option( 'show_environment', '');
//    if($showEnv == 'PRO'){
//        $bc = new BrightCoveHelper($tags, $url, 'prod');
//        $filenameVideo = 'test-pro-icorto-1600266620.mp4';
//    }else{
//        $bc = new BrightCoveHelper($tags, $url, 'dts');
//        $filenameVideo = 'test-pro-icorto-1600266620.mp4';
//    }
//
//    $bc->setHost( get_bloginfo('wpurl') );
//    $uploadedfileURL = get_bloginfo('url').'/wp-content/uploads/videosfibabc_temp/'.$filenameVideo;
//    $idVideo = $bc->createVideo($uploadedfileURL, $metaData);
//
//    echo '-BCOBJECT:';
//    var_dump($bc);
//    var_dump($showEnv);
//    echo '-get_bloginfowpurl:';
//    var_dump(get_bloginfo('wpurl'));
//    echo '-get_bloginfourl:';
//    var_dump(get_bloginfo('url'));
//    echo '-uploadedfileURL:';
//    var_dump($uploadedfileURL);
//    echo '-IDVIDEO:';
//    var_dump($idVideo);
//    exit;
//}
//
//if (isset($_GET['prueba-2']) && 'prueba-2' == $_GET['prueba-2'] && isset($_GET['bc-host']) && isset($_GET['bc-url']) && isset($_GET['bc-number'])) {
//
//    $uploads_tmp_dir = '/NFS/misc/ms/abc/tmp_upload/';
//
//    $tags = array(
//        '505_Cultura_cultura/main',
//        'X:No_Publicar',
//        'PROY:FIBABC_DECIMA_EDICION',
//        'SECCION:'.'i-cortos'
//    );
//
//    $metaData = array(
//        'name' => utf8_encode('titulo pruebas pro 2020- ' . $_GET['bc-number']),
//        'long_description' => 'titulo pruebas pro 2020- ' . $_GET['bc-number'],
//        'tags' => bc_tags($tags),
//        'state' => 'INACTIVE'
//    );
//
//    $url = $_GET['bc-host'].'/wp-content/uploads/videosfibabc_temp/';
//
//    $showEnv = get_option( 'show_environment', '');
//    if($showEnv == 'PRO'){
//        $bc = new BrightCoveHelper($tags, $url, 'prod');
//        $filenameVideo = 'test-pro-icorto-1600266620.mp4';
//    }else{
//        $bc = new BrightCoveHelper($tags, $url, 'dts');
//        $filenameVideo = 'test-pro-icorto-1600266620.mp4';
//    }
//
//    $bc->setHost( $_GET['bc-host'] );
//    $uploadedfileURL = $_GET['bc-url'].'/wp-content/uploads/videosfibabc_temp/'.$filenameVideo;
//    $idVideo = $bc->createVideo($uploadedfileURL, $metaData);
//
//    echo '-BCOBJECT:';
//    var_dump($bc);
//    var_dump($showEnv);
//    echo '-get_bloginfowpurl:';
//    var_dump(get_bloginfo('wpurl'));
//    echo '-get_bloginfourl:';
//    var_dump(get_bloginfo('url'));
//    echo '-uploadedfileURL:';
//    var_dump($uploadedfileURL);
//    echo '-IDVIDEO:';
//    var_dump($idVideo);
//    exit;
//}