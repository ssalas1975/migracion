<?php
class KrammerHelper {

    public static function getLatest($limit=5,$filter=false){

        if($filter)
            $filter="&filter=".$filter;

        $jsonResults=json_decode(file_get_contents(get_option('guiarestaurantes_krammer_url')."?filter=tipo:blog&alt=json&sortby=-fechapublicacion&printfields=&hits=".$limit.$filter));
        return $jsonResults;
    }


	public static function search($query,$page,$ipp) {
		return KrammerHelper::makeSearch($query,$page,$ipp);
    }

    public static function searchbyblog($query,$urlblog,$page,$ipp) {
		return KrammerHelper::makeSearchByblog($query,$urlblog,$page,$ipp);
    }

    function  makeSearchByblog($query,$urlblog,$page,$ipp,$alt='json') {
		$blogsearch="%20AND%20".$urlblog;
		$jsonResults=json_decode(file_get_contents(get_option('guiarestaurantes_krammer_url')."?filter=dominio:".$_SERVER['HTTP_HOST']."&queryadv=".urlencode('"'.$query.'"'). $blogsearch."&offset=".($page*$ipp)."&hits=".$ipp."&alt=".$alt));
		$krammerResult=new KrammerHelperResults($jsonResults);
		return $krammerResult;
    }


	function  makeSearch($query,$page,$ipp,$alt='json') {

		$jsonResults=json_decode(file_get_contents(get_option('krammer_url')."?filter=dominio:".$_SERVER['HTTP_HOST']."&queryadv=".urlencode('"'.$query.'"')."&offset=".($page*$ipp)."&hits=".$ipp."&alt=".$alt));
		$krammerResult=new KrammerHelperResults($jsonResults);
		return $krammerResult;
    }

    function morerecents()
    {
        $jsonResults=json_decode(file_get_contents(get_option('krammer_url')."?filter=dominio:".$_SERVER['HTTP_HOST']."&exclude=tipo:documentoimagen&offset=0&hits=5&sortby=-fecha&alt=json"));
		$krammerResult=new KrammerHelperResults($jsonResults);
		return $krammerResult;
    }

}

class KrammerHelperResults{

	public $total_items=0;
	public $page_items=0;
	public $current_page=0;
	public $total_pages=0;
	public $results=array();


    function __construct($arrayResults){



		$this->total_items=$arrayResults->feed->totalResults;
		$this->total_pages=intval($this->total_items/10);
		if($this->total_items%10>0)
			$this->total_pages=$this->total_pages+1;
		$this->page_items=$arrayResults->feed->count;
		$this->current_page=intval($arrayResults->feed->startIndex/10);
		$this->results=$arrayResults->entries;

	}
}
?>