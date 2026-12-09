<?php
/**
 * Created by PhpStorm.
 * User: angel
 * Date: 5/07/18
 * Time: 11:34
 */

/**
 * Modified by
 * User: Alejandro Fernández
 * Date: 26/07/19
 * Time: 13:49
 */

/**
 * @return PostQueryBuilder
 */
function create_query_from_request() {

    if(!empty(parse_query_arg('tipo'))){
        $tipoParam = parse_query_arg('tipo');
    }else{
        $tipoParam = 'todos';
    }

    $arrayPostTypes = array(
        'todos'             => array('cortometrajes', 'i-cortos', '-60seg'),
        'cortometrajes'     => array('cortometrajes'),
        'icortos'           => array('i-cortos'),
        '60seg'             => array('-60seg'),
    );

    $tipo = $arrayPostTypes[$tipoParam];

    $texto = parse_query_arg('texto');

    $genero = parse_query_arg('genero');
    if(!empty($genero)){
        $arrGeneros = explode(',', $genero);

        $strGenero = "";
        foreach($arrGeneros as $gen){
            $strGenero .= "'" . $gen . "'";
            $strGenero .= "," ;
        }
        $strGenero = substr($strGenero, 0, -1);


    }else{
        $arrGeneros = '';
    }

    $pais = parse_query_arg('pais');
    if(!empty($pais)){
        $arrPaises = explode(',', $pais);

        $strPaises = "";
        foreach($arrPaises as $ps){
            $strPaises .= "'" . $ps . "'";
            $strPaises .= "," ;
        }
        $strPaises = substr($strPaises, 0, -1);


    }else{
        $arrPaises = '';
    }



    $categoria = parse_query_arg('categoria');

    $orden = parse_query_arg('orden');

    $corto_america_latina = parse_query_arg('corto_america_latina');
    $corto_america_latina = ($corto_america_latina == '1') ? true : false;

    $estrenado_en_espana = parse_query_arg('estrenado_en_espana');
    $estrenado_en_espana = ($estrenado_en_espana == '1') ? true : false;

    $corto_espanol_ficcion = parse_query_arg('corto_espanol_ficcion');
    $corto_espanol_ficcion = ($corto_espanol_ficcion == '1') ? true : false;

    $corto_animacion = parse_query_arg('corto_animacion');
    $corto_animacion = ($corto_animacion == '1') ? true : false;

//    $editado_con_kinemaster = parse_query_arg('editado_con_kinemaster');
//    $editado_con_kinemaster = ($editado_con_kinemaster == '1') ? true : false;

    $qb = new PostQueryBuilder();

    if ( get_query_var('paged') ) {
        $paged = get_query_var('paged');
    } elseif ( get_query_var('page') ) {
        $paged = get_query_var('page');
    } else {
        $paged = 1;
    }

    $qb->setPage($paged);

    if(!empty($texto)){
        $qb->setKeyWord($texto);
    }

    global $wpdb;

    $numberOfPosts = $qb->getNumberOfPosts();
    $offset = ($paged - 1) * $numberOfPosts;

    if(empty($orden)) {
        $orden = 'title';
    }

    switch ($orden){

        case 'title':

            if($tipoParam == 'todos'){
                $jsonHcResponse = getAllMasVotados();
            }else{
                $tipo = $arrayPostTypes[$tipoParam];
                $jsonHcResponse = getMasVotados($tipo[0]);
            }

            return $qb->filter()->searchOrderByTitle(
                'ASC',
                $offset,
                $numberOfPosts,
                $wpdb,
                $tipo,
                $texto,
                $strGenero,
                $strPaises,
                $categoria,
                $corto_america_latina,
                $estrenado_en_espana,
                $corto_espanol_ficcion,
                $corto_animacion,
//                $editado_con_kinemaster,
                $jsonHcResponse
            );
            break;

        case 'title_desc':

            if($tipoParam == 'todos'){
                $jsonHcResponse = getAllMasVotados();
            }else{
                $tipo = $arrayPostTypes[$tipoParam];
                $jsonHcResponse = getMasVotados($tipo[0]);
            }

            return $qb->filter()->searchOrderByTitle(
                'DESC',
                $offset,
                $numberOfPosts,
                $wpdb,
                $tipo,
                $texto,
                $strGenero,
                $strPaises,
                $categoria,
                $corto_america_latina,
                $estrenado_en_espana,
                $corto_espanol_ficcion,
                $corto_animacion,
//                $editado_con_kinemaster,
                $jsonHcResponse
            );
            break;

        case 'fecha':

            if($tipoParam == 'todos'){
                $jsonHcResponse = getAllMasVotados();
            }else{
                $tipo = $arrayPostTypes[$tipoParam];
                $jsonHcResponse = getMasVotados($tipo[0]);
            }

            return $qb->filter()->searchOrderByFecha(
                $offset,
                $numberOfPosts,
                $wpdb,
                $tipo,
                $texto,
                $strGenero,
                $strPaises,
                $categoria,
                $corto_america_latina,
                $estrenado_en_espana,
                $corto_espanol_ficcion,
                $corto_animacion,
//                $editado_con_kinemaster,
                $jsonHcResponse
            );
            break;

        case 'mas_vistos':

            if($tipoParam == 'todos'){
                $jsonHcResponse = getAllMasVotados();
            }else{
                $tipo = $arrayPostTypes[$tipoParam];
                $jsonHcResponse = getMasVotados($tipo[0]);
            }

             return $qb->filter()->searchOrderByMasVistos(
                $offset,
                $numberOfPosts,
                $wpdb,
                $tipo,
                $texto,
                $strGenero,
                $strPaises,
                $categoria,
                $corto_america_latina,
                $estrenado_en_espana,
                $corto_espanol_ficcion,
                $corto_animacion,
//                $editado_con_kinemaster,
                $jsonHcResponse
            );
            break;

        case 'mas_votados':

            if($tipoParam == 'todos'){
                $jsonHcResponse = getAllMasVotados();
            }else{
                $tipo = $arrayPostTypes[$tipoParam];
                $jsonHcResponse = getMasVotados($tipo[0]);
            }

            return $qb->filter()->searchOrderByMasVotados(
                $offset,
                $numberOfPosts,
                $wpdb,
                $tipo,
                $texto,
                $strGenero,
                $strPaises,
                $categoria,
                $corto_america_latina,
                $estrenado_en_espana,
                $corto_espanol_ficcion,
                $corto_animacion,
//                $editado_con_kinemaster,
                $jsonHcResponse
            );
            break;

        case '30_mas_vistos':

            if($tipoParam == 'todos'){
                $jsonHcResponse = getAllMasVotados();
            }else{
                $tipo = $arrayPostTypes[$tipoParam];
                $jsonHcResponse = getMasVotados($tipo[0]);
            }

             $qb->setShowNumbers(true);

            $show30RankCongelado = get_option('show_30_rank_congelado', '');
            if( (isset($show30RankCongelado)) && (!empty($show30RankCongelado)) && ($show30RankCongelado !== '') && ($show30RankCongelado == 'true') ){
                return $qb->filter()->searchOrderByMasVistos30RankCongelado(
                    $offset,
                    $numberOfPosts,
                    $wpdb,
                    $tipo,
                    $texto,
                    $strGenero,
                    $strPaises,
                    $categoria,
                    $corto_america_latina,
                    $estrenado_en_espana,
                    $corto_espanol_ficcion,
                    $corto_animacion,
//                    $editado_con_kinemaster,
                    $jsonHcResponse
                );
            }else{
                return $qb->filter()->searchOrderByMasVistos(
                    $offset,
                    $numberOfPosts,
                    $wpdb,
                    $tipo,
                    $texto,
                    $strGenero,
                    $strPaises,
                    $categoria,
                    $corto_america_latina,
                    $estrenado_en_espana,
                    $corto_espanol_ficcion,
                    $corto_animacion,
//                    $editado_con_kinemaster,
                    $jsonHcResponse
                );
            }
            break;

        case 'mejor_valorados':

            if($tipoParam == 'todos'){
                $jsonHcResponse = getAllMasValorados();
            }else{
                $tipo = $arrayPostTypes[$tipoParam];
                $jsonHcResponse = getMasValorados($tipo[0]);
            }

            return $qb->filter()->searchOrderByMasValorados(
                $offset,
                $numberOfPosts,
                $wpdb,
                $tipo,
                $texto,
                $strGenero,
                $strPaises,
                $categoria,
                $corto_america_latina,
                $estrenado_en_espana,
                $corto_espanol_ficcion,
                $corto_animacion,
//                $editado_con_kinemaster,
                $jsonHcResponse
            );
            break;
    }
}

class PostQueryBuilder
{
    protected $numberOfPosts;
    protected $paged;
    protected $resultsToIterate;
    protected $showNumbers;
    protected $postsCount;
    protected $keyWord;

    public function __construct() {
        $this->numberOfPosts = 10;
        $this->resultsToIterate = [];
        $this->showNumbers = false;
        $this->paged = 1;
        $this->postsCount= 0;
        $this->keyWord = '';
    }

    public function getNumberOfPosts() {
        return $this->numberOfPosts;
    }

    public function getResults() {
        return $this->resultsToIterate;
    }

    public function getShowNumbers() {
        return $this->showNumbers;
    }

    public function getPostsCount(){
        return $this->postsCount;
    }

    public function setShowNumbers($showNumbers = false) {
        return $this->showNumbers = $showNumbers;
    }

    public function getPage() {
        return $this->paged;
    }

    public function getKeyWord() {
        if(!empty($this->keyWord)){
            $this->keyWord = sanitize_title($this->keyWord);
        }
        return $this->keyWord;
    }

    public function setPage($paged = 1) {
        return $this->paged = $paged;
    }

    public function setKeyWord($keyWord) {
        return $this->keyWord = $keyWord;
    }

    public function filter() {
        $this->resultsToIterate = [];
        return $this;
    }

    //public function searchOrderByTitle($sortType, $offset,$numberOfPosts,$wpdb, $tipo, $texto, $strGenero, $pais, $categoria, $corto_america_latina, $estrenado_en_espana, $corto_espanol_ficcion, $corto_animacion, $editado_con_kinemaster, $jsonHcResponse){
    public function searchOrderByTitle($sortType, $offset,$numberOfPosts,$wpdb, $tipo, $texto, $strGenero, $pais, $categoria, $corto_america_latina, $estrenado_en_espana, $corto_espanol_ficcion, $corto_animacion, $jsonHcResponse){
        $dataToShowStr = '';
        foreach($tipo as $data){
            $dataToShowStr .= "'" . $data . "'";
            $dataToShowStr .= "," ;
        }
        $dataToShowStr = substr($dataToShowStr, 0, -1);

        $query_string = "";
        $query_table = "";
        $query_from_array = array();

        $query_from_array[] = "$wpdb->postmeta AS pm_1";

        if(!empty($texto)){

            $query_from = "$wpdb->postmeta AS pm_2";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_2.post_id";
            $query_string .= "
                AND (
                
                    (pm_2.meta_key = 'director' AND pm_2.meta_value LIKE '%$texto%')
                    OR 
                    ($wpdb->posts.post_title LIKE '%$texto%')
                    
                )";
        }

        if(!empty($strGenero)){
            $query_from = "$wpdb->postmeta AS pm_3";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_3.post_id";
            $query_string .= " AND (pm_3.meta_key = 'genero' AND pm_3.meta_value IN ($strGenero) )";
        }

        if(!empty($pais)){
            $query_from = "$wpdb->postmeta AS pm_4";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_4.post_id";
            $query_string .= " AND (pm_4.meta_key = 'pais' AND pm_4.meta_value IN ($pais) )";
        }

        if(!empty($categoria)){
            $query_from = "$wpdb->postmeta AS pm_5";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_5.post_id";
            $query_string .= " AND (pm_5.meta_key = 'categoria' AND pm_5.meta_value = '$categoria')";
        }

        if(!empty($corto_america_latina)){
            $query_from = "$wpdb->postmeta AS pm_6";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_6.post_id";
            $query_string .= " AND (pm_6.meta_key = 'corto_america_latina' AND pm_6.meta_value = $corto_america_latina )";
        }

        if(!empty($estrenado_en_espana)){
            $query_from = "$wpdb->postmeta AS pm_7";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_7.post_id";
            $query_string .= " AND (pm_7.meta_key = 'estrenado_en_espana' AND pm_7.meta_value = $estrenado_en_espana )";
        }

        if(!empty($corto_espanol_ficcion)){
            $query_from = "$wpdb->postmeta AS pm_8";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_8.post_id";
            $query_string .= " AND (pm_8.meta_key = 'corto_espanol_ficcion' AND pm_8.meta_value = $corto_espanol_ficcion )";
        }

        if(!empty($corto_animacion)){
            $query_from = "$wpdb->postmeta AS pm_9";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_9.post_id";
            $query_string .= " AND (pm_9.meta_key = 'corto_animacion' AND pm_9.meta_value = $corto_animacion )";
        }


//        if(!empty($editado_con_kinemaster)){
//            $query_from = "$wpdb->postmeta AS pm_10";
//            $query_from_array[] = $query_from;
//
//            $query_table .= " AND $wpdb->posts.ID = pm_10.post_id";
//            $query_string .= " AND (pm_10.meta_key = 'editado_con_kinemaster' AND pm_10.meta_value = $editado_con_kinemaster )";
//        }

        $query_from_string = implode(',', $query_from_array);

//        echo '<!-- la string de query es:';
//        var_dump($query_from_array);
//        var_dump($query_from_string);
//        echo ' -->';

        $query_string_to_execute = "
            SELECT $wpdb->posts.*
            FROM 
            $wpdb->posts, 
            $query_from_string
                  
            WHERE        
            $wpdb->posts.ID = pm_1.post_id          
            $query_table
                 
            AND $wpdb->posts.post_type IN ($dataToShowStr)
            AND $wpdb->posts.post_status = 'publish'
            
            $query_string
        ";

        $query_string_to_execute .= "
        GROUP BY $wpdb->posts.ID
        ORDER BY $wpdb->posts.post_title ". $sortType;

        $resultsCount = $wpdb->get_results($query_string_to_execute, ARRAY_A);
        $resultsCount = count($resultsCount);
        $this->postsCount = $resultsCount;

//        echo '<!-- postcount-query-de-count-title:';
//        echo 'damos valor a postCount:' . $this->postsCount;
//        echo ' -->';

        $query_string_to_execute .= " LIMIT $offset, $numberOfPosts";

//        echo '<!-- QUERY_STRING_BY_TITLE:';
//        var_dump($query_string_to_execute);
//        echo ' -->';

        $results = $wpdb->get_results($query_string_to_execute, ARRAY_A);

        $apiHcData = $jsonHcResponse[0]['options'];

        $resultsToIterate = array();
        foreach($results as $resultPost){
            $postId = $resultPost['ID'];
            $brightcove_views = get_post_meta($postId, 'brightcove_views', true);
            $candidatoId = get_post_meta($postId, 'candidato_id', true);
            $key = array_search($candidatoId, array_column($apiHcData, 'id'));
            if(isset($apiHcData[$key])){
                $merged = array_merge(
                    $resultPost,
                    array(
                        'brightcove_views' => $brightcove_views,
                        'rank_summatory' => $apiHcData[$key]['rank_summatory'],
                        'media_votes' => $apiHcData[$key]['media_votes']
                    )
                );
            }else{
                $merged = array_merge($resultPost, array('brightcove_views'=>$brightcove_views));
            }
            $resultsToIterate[] = $merged;
        }

        if(count($resultsToIterate) == 0 ){
            $resultsToIterate = false;
        }

//        echo '<!-- QUERY_RESULTS:';
//        var_dump($resultsToIterate);
//        echo ' -->';

        $this->resultsToIterate = $resultsToIterate;
        return $this;
    }

//    public function searchOrderByFecha($offset,$numberOfPosts,$wpdb, $tipo, $texto, $strGenero, $pais, $categoria, $corto_america_latina, $estrenado_en_espana, $corto_espanol_ficcion, $corto_animacion, $editado_con_kinemaster, $jsonHcResponse){
    public function searchOrderByFecha($offset,$numberOfPosts,$wpdb, $tipo, $texto, $strGenero, $pais, $categoria, $corto_america_latina, $estrenado_en_espana, $corto_espanol_ficcion, $corto_animacion, $jsonHcResponse){

        $dataToShowStr = '';
        foreach($tipo as $data){
            $dataToShowStr .= "'" . $data . "'";
            $dataToShowStr .= "," ;
        }
        $dataToShowStr = substr($dataToShowStr, 0, -1);

        $query_string = "";
        $query_table = "";
        $query_from_array = array();

        $query_from_array[] = "$wpdb->postmeta AS pm_1";

        if(!empty($texto)){

            $query_from = "$wpdb->postmeta AS pm_2";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_2.post_id";
            $query_string .= "
                AND (
                
                    (pm_2.meta_key = 'director' AND pm_2.meta_value LIKE '%$texto%')
                    OR 
                    ($wpdb->posts.post_title LIKE '%$texto%')
                    
                )";
        }

        if(!empty($strGenero)){
            $query_from = "$wpdb->postmeta AS pm_3";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_3.post_id";
            $query_string .= " AND (pm_3.meta_key = 'genero' AND pm_3.meta_value IN ($strGenero) )";
        }

        if(!empty($pais)){
            $query_from = "$wpdb->postmeta AS pm_4";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_4.post_id";
            $query_string .= " AND (pm_4.meta_key = 'pais' AND pm_4.meta_value IN ($pais) )";
        }

        if(!empty($categoria)){
            $query_from = "$wpdb->postmeta AS pm_5";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_5.post_id";
            $query_string .= " AND (pm_5.meta_key = 'categoria' AND pm_5.meta_value = '$categoria')";
        }

        if(!empty($corto_america_latina)){
            $query_from = "$wpdb->postmeta AS pm_6";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_6.post_id";
            $query_string .= " AND (pm_6.meta_key = 'corto_america_latina' AND pm_6.meta_value = $corto_america_latina )";
        }

        if(!empty($estrenado_en_espana)){
            $query_from = "$wpdb->postmeta AS pm_7";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_7.post_id";
            $query_string .= " AND (pm_7.meta_key = 'estrenado_en_espana' AND pm_7.meta_value = $estrenado_en_espana )";
        }

        if(!empty($corto_espanol_ficcion)){
            $query_from = "$wpdb->postmeta AS pm_8";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_8.post_id";
            $query_string .= " AND (pm_8.meta_key = 'corto_espanol_ficcion' AND pm_8.meta_value = $corto_espanol_ficcion )";
        }

        if(!empty($corto_animacion)){
            $query_from = "$wpdb->postmeta AS pm_9";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_9.post_id";
            $query_string .= " AND (pm_9.meta_key = 'corto_animacion' AND pm_9.meta_value = $corto_animacion )";
        }

//        if(!empty($editado_con_kinemaster)){
//            $query_from = "$wpdb->postmeta AS pm_10";
//            $query_from_array[] = $query_from;
//
//            $query_table .= " AND $wpdb->posts.ID = pm_10.post_id";
//            $query_string .= " AND (pm_10.meta_key = 'editado_con_kinemaster' AND pm_10.meta_value = $editado_con_kinemaster )";
//        }

        $query_from_string = implode(',', $query_from_array);

        $query_string_to_execute = "
            SELECT $wpdb->posts.*
            FROM 
            $wpdb->posts, 
            $query_from_string
                  
            WHERE         
            $wpdb->posts.ID = pm_1.post_id          
            $query_table
                 
            AND $wpdb->posts.post_type IN ($dataToShowStr)
            AND $wpdb->posts.post_status = 'publish'
            
            $query_string
        ";

        $query_string_to_execute .= "
        GROUP BY $wpdb->posts.ID
        ORDER BY $wpdb->posts.post_date DESC";

        $resultsCount = $wpdb->get_results($query_string_to_execute, ARRAY_A);
        $resultsCount = count($resultsCount);
        $this->postsCount = $resultsCount;

//        echo '<!-- postcount-query-de-count-title:';
//        echo 'damos valor a postCount:' . $this->postsCount;
//        echo ' -->';

        $query_string_to_execute .= " LIMIT $offset, $numberOfPosts";

//        echo '<!-- QUERY_STRING_BY_FECHA:';
//        var_dump($query_string_to_execute);
//        echo ' -->';

        $results = $wpdb->get_results($query_string_to_execute, ARRAY_A);

        $apiHcData = $jsonHcResponse[0]['options'];

        $resultsToIterate = array();
        foreach($results as $resultPost){
            $postId = $resultPost['ID'];
            $brightcove_views = get_post_meta($postId, 'brightcove_views', true);
            $candidatoId = get_post_meta($postId, 'candidato_id', true);
            $key = array_search($candidatoId, array_column($apiHcData, 'id'));
            if(isset($apiHcData[$key])){
                $merged = array_merge(
                    $resultPost,
                    array(
                        'brightcove_views' => $brightcove_views,
                        'rank_summatory' => $apiHcData[$key]['rank_summatory'],
                        'media_votes' => $apiHcData[$key]['media_votes']
                    )
                );
            }else{
                $merged = array_merge($resultPost, array('brightcove_views'=>$brightcove_views));
            }
            $resultsToIterate[] = $merged;
        }

        if(count($resultsToIterate) == 0 ){
            $resultsToIterate = false;
        }

//        echo '<!-- QUERY_RESULTS:';
//        var_dump($resultsToIterate);
//        echo ' -->';

        $this->resultsToIterate = $resultsToIterate;
        return $this;
    }

//    public function searchOrderByMasVistos30RankCongelado($offset,$numberOfPosts,$wpdb, $tipo, $texto, $strGenero, $pais, $categoria, $corto_america_latina, $estrenado_en_espana, $corto_espanol_ficcion, $corto_animacion, $editado_con_kinemaster, $jsonHcResponse){
    public function searchOrderByMasVistos30RankCongelado($offset,$numberOfPosts,$wpdb, $tipo, $texto, $strGenero, $pais, $categoria, $corto_america_latina, $estrenado_en_espana, $corto_espanol_ficcion, $corto_animacion, $jsonHcResponse){

        $dataToShowStr = '';
        foreach($tipo as $data){
            $dataToShowStr .= "'" . $data . "'";
            $dataToShowStr .= "," ;
        }
        $dataToShowStr = substr($dataToShowStr, 0, -1);

        $query_string = "";
        $query_table = "";
        $query_from_array = array();

        $query_from_array[] = "$wpdb->postmeta AS pm_1";

        if(!empty($texto)){

            $query_from = "$wpdb->postmeta AS pm_2";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_2.post_id";
            $query_string .= "
                AND (
                
                    (pm_2.meta_key = 'director' AND pm_2.meta_value LIKE '%$texto%')
                    OR 
                    ($wpdb->posts.post_title LIKE '%$texto%')
                    
                )";
        }

        if(!empty($strGenero)){
            $query_from = "$wpdb->postmeta AS pm_3";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_3.post_id";
            $query_string .= " AND (pm_3.meta_key = 'genero' AND pm_3.meta_value IN ($strGenero) )";
        }

        if(!empty($pais)){
            $query_from = "$wpdb->postmeta AS pm_4";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_4.post_id";
            $query_string .= " AND (pm_4.meta_key = 'pais' AND pm_4.meta_value IN ($pais) )";
        }

        if(!empty($categoria)){
            $query_from = "$wpdb->postmeta AS pm_5";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_5.post_id";
            $query_string .= " AND (pm_5.meta_key = 'categoria' AND pm_5.meta_value = '$categoria')";
        }

        if(!empty($corto_america_latina)){
            $query_from = "$wpdb->postmeta AS pm_6";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_6.post_id";
            $query_string .= " AND (pm_6.meta_key = 'corto_america_latina' AND pm_6.meta_value = $corto_america_latina )";
        }

        if(!empty($estrenado_en_espana)){
            $query_from = "$wpdb->postmeta AS pm_7";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_7.post_id";
            $query_string .= " AND (pm_7.meta_key = 'estrenado_en_espana' AND pm_7.meta_value = $estrenado_en_espana )";
        }

        if(!empty($corto_espanol_ficcion)){
            $query_from = "$wpdb->postmeta AS pm_8";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_8.post_id";
            $query_string .= " AND (pm_8.meta_key = 'corto_espanol_ficcion' AND pm_8.meta_value = $corto_espanol_ficcion )";
        }

        if(!empty($corto_animacion)){
            $query_from = "$wpdb->postmeta AS pm_9";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_9.post_id";
            $query_string .= " AND (pm_9.meta_key = 'corto_animacion' AND pm_9.meta_value = $corto_animacion )";
        }

//        if(!empty($editado_con_kinemaster)){
//            $query_from = "$wpdb->postmeta AS pm_10";
//            $query_from_array[] = $query_from;
//
//            $query_table .= " AND $wpdb->posts.ID = pm_10.post_id";
//            $query_string .= " AND (pm_10.meta_key = 'editado_con_kinemaster' AND pm_10.meta_value = $editado_con_kinemaster )";
//        }

        $query_from_string = implode(',', $query_from_array);

        $query_string_to_execute = "
            SELECT $wpdb->posts.*
            FROM 
            $wpdb->posts, 
            $query_from_string
                  
            WHERE 
            $wpdb->posts.ID = pm_1.post_id          
            $query_table
                 
            AND $wpdb->posts.post_type IN ($dataToShowStr)
            AND $wpdb->posts.post_status = 'publish'
            
            $query_string
            
            AND (pm_1.meta_key = 'brightcove_views_ranking_30' AND pm_1.meta_value != '')
        ";

        $query_string_to_execute .= "
        GROUP BY $wpdb->posts.ID
        ORDER BY CAST(pm_1.meta_value as unsigned) DESC";


        $resultsCount = $wpdb->get_results($query_string_to_execute, ARRAY_A);
        $resultsCount = count($resultsCount);
        $this->postsCount = $resultsCount;

//        echo '<!-- postcount-query-de-count:';
//        echo 'damos valor a postCount:' . $this->postsCount;
//        echo ' -->';

        $query_string_to_execute .= " LIMIT $offset, $numberOfPosts";

//        echo '<!-- QUERY_STRING_MAS_VISTOS_30_congelado:';
//        var_dump($query_string_to_execute);
//        echo ' -->';

        $results = $wpdb->get_results($query_string_to_execute, ARRAY_A);

        $apiHcData = $jsonHcResponse[0]['options'];

        $resultsToIterate = array();
        foreach($results as $resultPost){
            $postId = $resultPost['ID'];
            $brightcove_views = get_post_meta($postId, 'brightcove_views', true);
            $brightcove_views_rank_30 = CFS()->get( 'brightcove_views_ranking_30', $postId );
            $candidatoId = get_post_meta($postId, 'candidato_id', true);
            $key = array_search($candidatoId, array_column($apiHcData, 'id'));
            if(isset($apiHcData[$key])){
                $merged = array_merge(
                    $resultPost,
                    array(
                        'brightcove_views' => $brightcove_views,
                        'brightcove_views_ranking_30' => $brightcove_views_rank_30,
                        'rank_summatory' => $apiHcData[$key]['rank_summatory'],
                        'media_votes' => $apiHcData[$key]['media_votes']
                    )
                );
            }else{
                $merged = array_merge($resultPost, array('brightcove_views'=>$brightcove_views, 'brightcove_views_ranking_30'=>$brightcove_views_rank_30));
            }
            $resultsToIterate[] = $merged;
        }

        if(count($resultsToIterate) > 0 ){
            array_sort_by_column($resultsToIterate, 'brightcove_views_ranking_30');
        }else{
            $resultsToIterate = false;
        }

//        echo '<!-- QUERY_RESULTS:';
//        var_dump($resultsToIterate);
//        echo ' -->';

        $this->resultsToIterate = $resultsToIterate;
        return $this;
    }

//    public function searchOrderByMasVistos($offset,$numberOfPosts,$wpdb, $tipo, $texto, $strGenero, $pais, $categoria, $corto_america_latina, $estrenado_en_espana, $corto_espanol_ficcion, $corto_animacion, $editado_con_kinemaster, $jsonHcResponse){
    public function searchOrderByMasVistos($offset,$numberOfPosts,$wpdb, $tipo, $texto, $strGenero, $pais, $categoria, $corto_america_latina, $estrenado_en_espana, $corto_espanol_ficcion, $corto_animacion, $jsonHcResponse){

        $dataToShowStr = '';
        foreach($tipo as $data){
            $dataToShowStr .= "'" . $data . "'";
            $dataToShowStr .= "," ;
        }
        $dataToShowStr = substr($dataToShowStr, 0, -1);

        $query_string = "";
        $query_table = "";
        $query_from_array = array();

        $query_from_array[] = "$wpdb->postmeta AS pm_1";

        if(!empty($texto)){

            $query_from = "$wpdb->postmeta AS pm_2";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_2.post_id";
            $query_string .= "
                AND (
                
                    (pm_2.meta_key = 'director' AND pm_2.meta_value LIKE '%$texto%')
                    OR 
                    ($wpdb->posts.post_title LIKE '%$texto%')
                    
                )";
        }

        if(!empty($strGenero)){
            $query_from = "$wpdb->postmeta AS pm_3";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_3.post_id";
            $query_string .= " AND (pm_3.meta_key = 'genero' AND pm_3.meta_value IN ($strGenero) )";
        }

        if(!empty($pais)){
            $query_from = "$wpdb->postmeta AS pm_4";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_4.post_id";
            $query_string .= " AND (pm_4.meta_key = 'pais' AND pm_4.meta_value IN ($pais) )";
        }

        if(!empty($categoria)){
            $query_from = "$wpdb->postmeta AS pm_5";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_5.post_id";
            $query_string .= " AND (pm_5.meta_key = 'categoria' AND pm_5.meta_value = '$categoria')";
        }

        if(!empty($corto_america_latina)){
            $query_from = "$wpdb->postmeta AS pm_6";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_6.post_id";
            $query_string .= " AND (pm_6.meta_key = 'corto_america_latina' AND pm_6.meta_value = $corto_america_latina )";
        }

        if(!empty($estrenado_en_espana)){
            $query_from = "$wpdb->postmeta AS pm_7";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_7.post_id";
            $query_string .= " AND (pm_7.meta_key = 'estrenado_en_espana' AND pm_7.meta_value = $estrenado_en_espana )";
        }

        if(!empty($corto_espanol_ficcion)){
            $query_from = "$wpdb->postmeta AS pm_8";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_8.post_id";
            $query_string .= " AND (pm_8.meta_key = 'corto_espanol_ficcion' AND pm_8.meta_value = $corto_espanol_ficcion )";
        }

        if(!empty($corto_animacion)){
            $query_from = "$wpdb->postmeta AS pm_9";
            $query_from_array[] = $query_from;

            $query_table .= " AND $wpdb->posts.ID = pm_9.post_id";
            $query_string .= " AND (pm_9.meta_key = 'corto_animacion' AND pm_9.meta_value = $corto_animacion )";
        }

//        if(!empty($editado_con_kinemaster)){
//            $query_from = "$wpdb->postmeta AS pm_10";
//            $query_from_array[] = $query_from;
//
//            $query_table .= " AND $wpdb->posts.ID = pm_10.post_id";
//            $query_string .= " AND (pm_10.meta_key = 'editado_con_kinemaster' AND pm_10.meta_value = $editado_con_kinemaster )";
//        }

        $query_from_string = implode(',', $query_from_array);

        $query_string_to_execute = "
            SELECT $wpdb->posts.*
            FROM 
            $wpdb->posts, 
            $query_from_string
                  
            WHERE 
            $wpdb->posts.ID = pm_1.post_id          
            $query_table
                 
            AND $wpdb->posts.post_type IN ($dataToShowStr)
            AND $wpdb->posts.post_status = 'publish'
            
            $query_string
            
            AND (pm_1.meta_key = 'brightcove_views' AND pm_1.meta_value != '')
        ";

        $query_string_to_execute .= "
        GROUP BY $wpdb->posts.ID
        ORDER BY CAST(pm_1.meta_value as unsigned) DESC";


        $resultsCount = $wpdb->get_results($query_string_to_execute, ARRAY_A);
        $resultsCount = count($resultsCount);
        $this->postsCount = $resultsCount;

//        echo '<!-- postcount-query-de-count:';
//        echo 'damos valor a postCount:' . $this->postsCount;
//        echo ' -->';

        $query_string_to_execute .= " LIMIT $offset, $numberOfPosts";

//        echo '<!-- QUERY_STRING_MAS_VISTOS:';
//        var_dump($query_string_to_execute);
//        echo ' -->';

        $results = $wpdb->get_results($query_string_to_execute, ARRAY_A);

        $apiHcData = $jsonHcResponse[0]['options'];

        $resultsToIterate = array();
        foreach($results as $resultPost){
            $postId = $resultPost['ID'];
            $brightcove_views = get_post_meta($postId, 'brightcove_views', true);
            $candidatoId = get_post_meta($postId, 'candidato_id', true);
            $key = array_search($candidatoId, array_column($apiHcData, 'id'));
            if(isset($apiHcData[$key])){
                $merged = array_merge(
                    $resultPost,
                    array(
                        'brightcove_views' => $brightcove_views,
                        'rank_summatory' => $apiHcData[$key]['rank_summatory'],
                        'media_votes' => $apiHcData[$key]['media_votes']
                    )
                );
            }else{
                $merged = array_merge($resultPost, array('brightcove_views'=>$brightcove_views));
            }
            $resultsToIterate[] = $merged;
        }

        if(count($resultsToIterate) > 0 ){
            array_sort_by_column($resultsToIterate, 'brightcove_views');
        }else{
            $resultsToIterate = false;
        }

//        echo '<!-- QUERY_RESULTS:';
//        var_dump($resultsToIterate);
//        echo ' -->';

        $this->resultsToIterate = $resultsToIterate;
        return $this;
    }


//    public function searchOrderByMasVotados($offset,$numberOfPosts,$wpdb, $tipo, $texto, $strGenero, $pais, $categoria, $corto_america_latina, $estrenado_en_espana, $corto_espanol_ficcion, $corto_animacion, $editado_con_kinemaster, $jsonHcResponse){
    public function searchOrderByMasVotados($offset,$numberOfPosts,$wpdb, $tipo, $texto, $strGenero, $pais, $categoria, $corto_america_latina, $estrenado_en_espana, $corto_espanol_ficcion, $corto_animacion, $jsonHcResponse){

            $resultsToIterate = false;
        if($jsonHcResponse) {

            $dataToShowStr = '';
            foreach($tipo as $data){
                $dataToShowStr .= "'" . $data . "'";
                $dataToShowStr .= "," ;
            }
            $dataToShowStr = substr($dataToShowStr, 0, -1);

            $query_string = "";
            $query_table = "";
            $query_from_array = array();

            $query_from_array[] = "$wpdb->postmeta AS pm_1";

            if(!empty($texto)){

                $query_from = "$wpdb->postmeta AS pm_2";
                $query_from_array[] = $query_from;

                $query_table .= " AND $wpdb->posts.ID = pm_2.post_id";
                $query_string .= "
                AND (                
                    (pm_2.meta_key = 'director' AND pm_2.meta_value LIKE '%$texto%')
                    OR 
                    ($wpdb->posts.post_title LIKE '%$texto%')                   
                )";
            }

            if(!empty($strGenero)){
                $query_from = "$wpdb->postmeta AS pm_3";
                $query_from_array[] = $query_from;

                $query_table .= " AND $wpdb->posts.ID = pm_3.post_id";
                $query_string .= " AND (pm_3.meta_key = 'genero' AND pm_3.meta_value IN ($strGenero) )";
            }

            if(!empty($pais)){
                $query_from = "$wpdb->postmeta AS pm_4";
                $query_from_array[] = $query_from;

                $query_table .= " AND $wpdb->posts.ID = pm_4.post_id";
                $query_string .= " AND (pm_4.meta_key = 'pais' AND pm_4.meta_value IN ($pais) )";
            }

            if(!empty($categoria)){
                $query_from = "$wpdb->postmeta AS pm_5";
                $query_from_array[] = $query_from;

                $query_table .= " AND $wpdb->posts.ID = pm_5.post_id";
                $query_string .= " AND (pm_5.meta_key = 'categoria' AND pm_5.meta_value = '$categoria')";
            }

            if(!empty($corto_america_latina)){
                $query_from = "$wpdb->postmeta AS pm_6";
                $query_from_array[] = $query_from;

                $query_table .= " AND $wpdb->posts.ID = pm_6.post_id";
                $query_string .= " AND (pm_6.meta_key = 'corto_america_latina' AND pm_6.meta_value = $corto_america_latina )";
            }

            if(!empty($estrenado_en_espana)){
                $query_from = "$wpdb->postmeta AS pm_7";
                $query_from_array[] = $query_from;

                $query_table .= " AND $wpdb->posts.ID = pm_7.post_id";
                $query_string .= " AND (pm_7.meta_key = 'estrenado_en_espana' AND pm_7.meta_value = $estrenado_en_espana )";
            }

            if(!empty($corto_espanol_ficcion)){
                $query_from = "$wpdb->postmeta AS pm_8";
                $query_from_array[] = $query_from;

                $query_table .= " AND $wpdb->posts.ID = pm_8.post_id";
                $query_string .= " AND (pm_8.meta_key = 'corto_espanol_ficcion' AND pm_8.meta_value = $corto_espanol_ficcion )";
            }

            if(!empty($corto_animacion)){
                $query_from = "$wpdb->postmeta AS pm_9";
                $query_from_array[] = $query_from;

                $query_table .= " AND $wpdb->posts.ID = pm_9.post_id";
                $query_string .= " AND (pm_9.meta_key = 'corto_animacion' AND pm_9.meta_value = $corto_animacion )";
            }

//            if(!empty($editado_con_kinemaster)){
//                $query_from = "$wpdb->postmeta AS pm_10";
//                $query_from_array[] = $query_from;
//
//                $query_table .= " AND $wpdb->posts.ID = pm_10.post_id";
//                $query_string .= " AND (pm_10.meta_key = 'editado_con_kinemaster' AND pm_10.meta_value = $editado_con_kinemaster )";
//            }

            $query_from_string = implode(',', $query_from_array);

            $arrayElementos = array();
            $arrayInfoElementos = array();
            $arrayInfoElementosMediaVotes = array();

            $apiHcData = $jsonHcResponse[0]['options'];

            $resultsCount = count($apiHcData);
            $this->postsCount = $resultsCount;

//            echo '<!-- postcount-query-de-count-mas-votados:';
//            echo 'damos valor a postCount:' . $this->postsCount;
//            echo ' -->';

            $apiHcData = array_slice($apiHcData, $offset, $numberOfPosts);

            foreach ($apiHcData as $video) {
                array_push($arrayElementos, $video['id']);
                $arrayInfoElementos[$video['id']] = $video['rank_summatory'];
                $arrayInfoElementosMediaVotes[$video['id']] = $video['media_votes'];
            }

            $strElementos = implode(",", $arrayElementos);

            $query_string_to_execute = "
                SELECT $wpdb->posts.*
                FROM 
                $wpdb->posts, 
                $query_from_string
                      
                WHERE 
                $wpdb->posts.ID = pm_1.post_id          
                $query_table
                     
                AND $wpdb->posts.post_type IN ($dataToShowStr)
                AND $wpdb->posts.post_status = 'publish'
                
                $query_string
                
                AND (pm_1.meta_key = 'candidato_id' AND pm_1.meta_value IN ($strElementos) )
            ";

            $query_string_to_execute .= "
            GROUP BY $wpdb->posts.ID";

//            echo '<!-- QUERY_STRING-MAS-VOTADOS:';
//            var_dump($query_string_to_execute);
//            echo ' -->';

            $results = $wpdb->get_results($query_string_to_execute, ARRAY_A);

            $resultsToIterate = array();
            foreach ($results as $resultPost) {
                $candidatoId = get_post_meta($resultPost['ID'], 'candidato_id', true);
                $brightcove_views = get_post_meta($resultPost['ID'], 'brightcove_views', true);
                $merged = array_merge(
                    $resultPost,
                    array(
                        'rank_summatory' => $arrayInfoElementos[$candidatoId],
                        'media_votes' => $arrayInfoElementosMediaVotes[$candidatoId],
                        'brightcove_views' => $brightcove_views
                    )
                );
                $resultsToIterate[] = $merged;
            }

            array_sort_by_column($resultsToIterate, 'rank_summatory');
            $this->postsCount = count($resultsToIterate);

            if(count($resultsToIterate) > 0 ){
                array_sort_by_column($resultsToIterate, 'rank_summatory');
            }else{
                $resultsToIterate = false;
            }

//            echo '<!-- QUERY_RESULTS:';
//            var_dump(count($resultsToIterate));
//            echo ' -->';

        }
        $this->resultsToIterate = $resultsToIterate;
        return $this;
    }

    //public function searchOrderByMasValorados($offset,$numberOfPosts,$wpdb, $tipo, $texto, $strGenero, $pais, $categoria, $corto_america_latina, $estrenado_en_espana, $corto_espanol_ficcion, $corto_animacion, $editado_con_kinemaster, $jsonHcResponse){

    public function searchOrderByMasValorados($offset,$numberOfPosts,$wpdb, $tipo, $texto, $strGenero, $pais, $categoria, $corto_america_latina, $estrenado_en_espana, $corto_espanol_ficcion, $corto_animacion, $jsonHcResponse){

        $resultsToIterate = false;
        if($jsonHcResponse) {

            $dataToShowStr = '';
            foreach($tipo as $data){
                $dataToShowStr .= "'" . $data . "'";
                $dataToShowStr .= "," ;
            }
            $dataToShowStr = substr($dataToShowStr, 0, -1);

            $query_string = "";
            $query_table = "";
            $query_from_array = array();

            $query_from_array[] = "$wpdb->postmeta AS pm_1";

            if(!empty($texto)){

                $query_from = "$wpdb->postmeta AS pm_2";
                $query_from_array[] = $query_from;

                $query_table .= " AND $wpdb->posts.ID = pm_2.post_id";
                $query_string .= "
                AND (
                
                    (pm_2.meta_key = 'director' AND pm_2.meta_value LIKE '%$texto%')
                    OR 
                    ($wpdb->posts.post_title LIKE '%$texto%')
                    
                )";
            }

            if(!empty($strGenero)){
                $query_from = "$wpdb->postmeta AS pm_3";
                $query_from_array[] = $query_from;

                $query_table .= " AND $wpdb->posts.ID = pm_3.post_id";
                $query_string .= " AND (pm_3.meta_key = 'genero' AND pm_3.meta_value IN ($strGenero) )";
            }

            if(!empty($pais)){
                $query_from = "$wpdb->postmeta AS pm_4";
                $query_from_array[] = $query_from;

                $query_table .= " AND $wpdb->posts.ID = pm_4.post_id";
                $query_string .= " AND (pm_4.meta_key = 'pais' AND pm_4.meta_value IN ($pais) )";
            }

            if(!empty($categoria)){
                $query_from = "$wpdb->postmeta AS pm_5";
                $query_from_array[] = $query_from;

                $query_table .= " AND $wpdb->posts.ID = pm_5.post_id";
                $query_string .= " AND (pm_5.meta_key = 'categoria' AND pm_5.meta_value = '$categoria')";
            }

            if(!empty($corto_america_latina)){
                $query_from = "$wpdb->postmeta AS pm_6";
                $query_from_array[] = $query_from;

                $query_table .= " AND $wpdb->posts.ID = pm_6.post_id";
                $query_string .= " AND (pm_6.meta_key = 'corto_america_latina' AND pm_6.meta_value = $corto_america_latina )";
            }

            if(!empty($estrenado_en_espana)){
                $query_from = "$wpdb->postmeta AS pm_7";
                $query_from_array[] = $query_from;

                $query_table .= " AND $wpdb->posts.ID = pm_7.post_id";
                $query_string .= " AND (pm_7.meta_key = 'estrenado_en_espana' AND pm_7.meta_value = $estrenado_en_espana )";
            }

            if(!empty($corto_espanol_ficcion)){
                $query_from = "$wpdb->postmeta AS pm_8";
                $query_from_array[] = $query_from;

                $query_table .= " AND $wpdb->posts.ID = pm_8.post_id";
                $query_string .= " AND (pm_8.meta_key = 'corto_espanol_ficcion' AND pm_8.meta_value = $corto_espanol_ficcion )";
            }

            if(!empty($corto_animacion)){
                $query_from = "$wpdb->postmeta AS pm_9";
                $query_from_array[] = $query_from;

                $query_table .= " AND $wpdb->posts.ID = pm_9.post_id";
                $query_string .= " AND (pm_9.meta_key = 'corto_animacion' AND pm_9.meta_value = $corto_animacion )";
            }

//            if(!empty($editado_con_kinemaster)){
//                $query_from = "$wpdb->postmeta AS pm_10";
//                $query_from_array[] = $query_from;
//
//                $query_table .= " AND $wpdb->posts.ID = pm_10.post_id";
//                $query_string .= " AND (pm_10.meta_key = 'editado_con_kinemaster' AND pm_10.meta_value = $editado_con_kinemaster )";
//            }

            $query_from_string = implode(',', $query_from_array);

            $arrayElementos = array();
            $arrayInfoElementos = array();
            $arrayInfoElementosRank = array();

            $apiHcData = $jsonHcResponse[0]['options'];

            $resultsCount = count($apiHcData);
            $this->postsCount = $resultsCount;

//            echo '<!-- postcount-query-de-count-mas-valorados:';
//            echo 'damos valor a postCount:' . $this->postsCount;
//            echo ' -->';

            $apiHcData = array_slice($apiHcData, $offset, $numberOfPosts);

            foreach ($apiHcData as $video) {
                array_push($arrayElementos, $video['id']);
                $arrayInfoElementos[$video['id']] = $video['media_votes'];
                $arrayInfoElementosRank[$video['id']] = $video['rank_summatory'];
            }

            $strElementos = implode(",", $arrayElementos);

            $query_string_to_execute = "
                SELECT $wpdb->posts.*
                FROM 
                $wpdb->posts, 
                $query_from_string
                      
                WHERE 
                $wpdb->posts.ID = pm_1.post_id          
                $query_table
                     
                AND $wpdb->posts.post_type IN ($dataToShowStr)
                AND $wpdb->posts.post_status = 'publish'
                
                $query_string
                
                AND (pm_1.meta_key = 'candidato_id' AND pm_1.meta_value IN ($strElementos) )
            ";

            $query_string_to_execute .= "
            GROUP BY $wpdb->posts.ID";

//            echo '<!-- QUERY_STRING-MAS-VALORADOS:';
//            var_dump($query_string_to_execute);
//            echo ' -->';

            $results = $wpdb->get_results($query_string_to_execute, ARRAY_A);

            $resultsToIterate = array();
            foreach ($results as $resultPost) {
                $candidatoId = get_post_meta($resultPost['ID'], 'candidato_id', true);
                $brightcove_views = get_post_meta($resultPost['ID'], 'brightcove_views', true);
                $merged = array_merge(
                    $resultPost,
                    array(
                        'rank_summatory' => $arrayInfoElementosRank[$candidatoId],
                        'media_votes' => $arrayInfoElementos[$candidatoId],
                        'brightcove_views' => $brightcove_views
                    )
                );
                $resultsToIterate[] = $merged;
            }

            array_sort_by_column($resultsToIterate, 'media_votes');
            $this->postsCount = count($resultsToIterate);

            if(count($resultsToIterate) > 0 ){
                array_sort_by_column($resultsToIterate, 'media_votes');
            }else{
                $resultsToIterate = false;
            }

//            echo '<!-- QUERY_RESULTS_30_mas_valorados:';
//            var_dump($resultsToIterate);
//            echo ' -->';

        }
        $this->resultsToIterate = $resultsToIterate;
        return $this;
    }
}