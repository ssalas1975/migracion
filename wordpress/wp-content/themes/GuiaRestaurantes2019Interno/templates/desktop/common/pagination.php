<?php

$base=str_replace('/guia-restaurantes',"",$_SERVER['REQUEST_URI']);
$base=explode('?',$base)[0];
$base=preg_replace('/\/([0-9]+)\/?/m','',$base);
if(substr($base,strlen($base)-1,1)!="/")
    $base.="";


$page_links= paginate_links(array(
             'base'=> '/guia-restaurantes'.$base.'%_%',
             'prev_text' => '<svg class="icono" viewbox="0 0 24 24"><path d="M15.41,16.58L10.83,12L15.41,7.41L14,6L8,12L14,18L15.41,16.58Z"></path></svg>',
             'next_text' => '<svg class="icono" viewbox="0 0 24 24"><path d="M8.59,16.58L13.17,12L8.59,7.41L10,6L16,12L10,18L8.59,16.58Z"></path></svg>',
             'mid_size'  => 1,
             'type'      => 'array'
));


if($page_links)
{

    array_walk($page_links,function(&$page_item){
       //$page_item=str_replace("/pagina","",$page_item);
        $page_item=str_replace("/index_amp.html","",$page_item);
        $page_item=str_replace("//","/",$page_item);
        $page_item=str_replace(":/","://",$page_item);
        $page_item=str_replace("<span aria-current=\"page\" class=\"page-numbers current\">","<a href='#' class='activo'>",$page_item);
        $page_item=str_replace("<span aria-current='page' class='page-numbers current'>","<a href='#' class='activo'>",$page_item);
        $page_item=str_replace("<span class='page-numbers current'>","<a href='#' class='activo'>",$page_item);
        $page_item=str_replace("<span class=\"page-numbers current\">","<a href='#' class='activo'>",$page_item);
        $page_item=str_replace("<span class=\"page-numbers dots\">","<a class='page-numbers dots'>",$page_item);
        $page_item=str_replace('</span>',"</a>",$page_item);
        $page_item=str_replace('page-numbers',"",$page_item);

    });


    $allowed = [
        'activo',
        'prev',
        'next',
        'page',
        'pagina',
        'dots',
        'page-numbers'
    ];

    //$page_links = array_filter(
    //    $page_links,
    //    function( $value ) use ( $allowed ) {
    //        foreach( (array) $allowed as $tag )
    //        {
    //            if( false !== strpos( $value, $tag ) )
    //                return true;
    //        }
    //        return false;
    //    }
    //);



    echo '<span class="paginacion">'.join( "", $page_links ).'</span>';
}
?>


