<?php
class ServiceResultWrapper
{
    public $title="";
	public $url="";
    public $author_name="";
    public $author_url="";
    public $blog_name="";
    public $blog_url="";
    public $blog_id="";
    public $id=false;
    public $post_id;
    public $post;

    function __construct(){

    }

    public static function createFromKrammer($krammerResponse ,$singleSite=false,$limit=5){

        $results=array();

        foreach($krammerResponse->entries as $resultStat)
        {
            $result= new ServiceResultWrapper();
            $result->title=$resultStat->titulo;
            $result->url=$resultStat->href;
            $result->author_name=$resultStat->autores->autor[0]->nombre;
            $result->author_url=$resultStat->autores->autor[0]->id;
            $result=ServiceResultWrapper::mapAuthorBlogData($result,$resultStat->href);
            if($singleSite)
            {
                if($result && !ServiceResultWrapper::arrayHasBlogPost($results,$result))
                    array_push($results,$result);
            }
            else{

                if($result)
                    array_push($results,$result);
            }

            if(count($results)==$limit)
                return $results;

        }

        return $results;

    }

    public static function createFromStats($statsResponse){

        $results=array();

        foreach($statsResponse->data as $resultStat)
        {
            $result= new ServiceResultWrapper();
            $result->title=$resultStat->title;
            //$result->url=str_replace("pre-abcblogsv2.abc.es","local.abc.es",$resultStat->url);
            $result->url=$resultStat->url;
            $result=ServiceResultWrapper::mapAuthorBlogData($result,$result->url);
            if($result)
                array_push($results,$result);
        }

        return $results;

    }


    public static function createFromStatsSingleBlog($statsResponse,$limit=5){

        $results=array();

        foreach($statsResponse->data as $resultStat)
        {
            $result= new ServiceResultWrapper();
            $result->title=$resultStat->title;
            //$result->url=str_replace("pre-abcblogsv2.abc.es","local.abc.es",$resultStat->url);
            $result->url=$resultStat->url;
            $result=ServiceResultWrapper::mapAuthorBlogData($result,$result->url);
            if($result && !ServiceResultWrapper::arrayHasBlogPost($results,$result))
                array_push($results,$result);

            if(count($results)==$limit)
                return $results;
        }

        return $results;

    }


    private static function arrayHasBlogPost($results,$result)
    {
        foreach($results as $re)
        {
            if(($result->blog_id == $re->blog_id))
                return true;
        }
        return false;
    }


    public static function createFromGigya($gigyaResponse,$singleSite=false,$limit=5){

        $results=array();

        foreach($gigyaResponse->streams as $resultGigya)
        {
            $result= new ServiceResultWrapper();
            $result->title=$resultGigya->streamTitle;
            $result->title=preg_replace('/\|(.+)/m',"",$result->title);
            $result->url=$resultGigya->streamURL;
            $result->url= preg_replace('/#(.+)/m','',$result->url);

            $re = '/p=([0-9]+)/m';
            preg_match_all($re, $resultGigya->streamID,$matches);
            if(count($matches) && isset($matches[1][0]))
                $result->id=$matches[1][0];


            $result=ServiceResultWrapper::mapAuthorBlogData($result,$resultGigya->streamURL);

            if($singleSite)
            {
                if($result && !ServiceResultWrapper::arrayHasBlogPost($results,$result))
                    array_push($results,$result);
            }
            else{

                if($result)
                    array_push($results,$result);
            }

            if(count($results)==$limit)
                return $results;
        }

        return $results;

    }


    private static function mapAuthorBlogData($result,$url){
        global $INVISIBLE_BLOGS;

        $blogdetails=ServiceResultWrapper::getBlogDetailsFromUrl($url);
        if($blogdetails)
        {
            $result->blog_name=$blogdetails->blogname;
            $result->blog_url=get_site_url($blogdetails->blog_id);
            $result->blog_id=$blogdetails->blog_id;

            if(in_array($result->blog_id,$INVISIBLE_BLOGS))
                return false;

            //Intentamos recuperar el autor partiendo de la URL
            //$url=str_replace("abcblogs.","abcblogsv2.",$url);

            if(strpos($url,"https")===false)
            {
                $url= "https:". $url;
            }

            switch_to_blog(intval($blogdetails->blog_id));
            $result->post_id=url_to_postid("http:".$url);
            if( $result->post_id)
            {
                $result->post=get_post($result->post_id);
            }

            if($result->author_url)
            {
                $auth= get_user_by('slug',$result->author_url);
                if($auth)
                {
                    $result->author_url=get_author_posts_url($auth->ID);
                    $result->author_name=$auth->display_name;
                }
                else{
                    $result->author_url=false;
                }
            }



            if(!$result->post_id)
            {
                //Formato ID en URL
                $re = '/([0-9]+)\.asp/m';
                preg_match_all($re, $url, $matches);
                if($matches && count($matches))
                {
                    $post_id=$matches[1][0];
                    if($post_id)
                        $result->post_id=$post_id;
                }

                //Si no se identifica por ningun campo devuelto, probamos a recuperar por URL
                if(!$result->post_id)
                {
                    $post_id=url_to_postid($url);
                    if($post_id)
                        $result->post_id=$post_id;
                }
            }


            if($result->post_id)
            {
                $auth_id=get_post($result->post_id)->post_author;
                if($auth_id)
                {
                    $userdata= get_userdata($auth_id);
                    if($userdata)
                    {
                        $result->author_name=$userdata->display_name;
                        $result->author_url=get_author_posts_url($auth_id);
                    }
                }

            }


            ////Si no obtenemos autor, lo sacamos por defecto de la config del blog
            //if(!$result->author_url || $result->author_url==null)
            //{
            //    $authordata=abcblogs_get_blog_author_data($blogdetails->blog_id);
            //    $result->author_name=$authordata->display_name;
            //    $result->author_url=get_author_posts_url($authordata->ID);
            //}

            restore_current_blog();
            return $result;
        }
        else{

            $result->author_url=false;
        }

        return $result;


    }


    private static function getBlogDetailsFromUrl($url)
    {
        $re = '/\/\/(.[^\/]+)\/(.[^\/]+)/m';
        preg_match_all($re, $url, $matches);
        //$blog_id= get_blog_id_from_url( $matches[1][0], "/".$matches[2][0]."/" );
        $blog_id= get_blog_id_from_url( $_SERVER['HTTP_HOST'], "/".$matches[2][0]."/" );
        if($blog_id && $blog_id!=1)
        {
            return get_blog_details($blog_id);
        }
        return false;
    }
}


?>