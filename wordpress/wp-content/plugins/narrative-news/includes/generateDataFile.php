<?php
$requestUri = $_SERVER["REQUEST_URI"];
$host = $_SERVER["HTTP_HOST"];


$re = '/\.([^\.]+)\./';
//$str = 'pre-bots.abc.es';

preg_match($re, $host, $matches, PREG_OFFSET_CAPTURE, 0);

// // Print the entire match result
// var_dump($matches[1][0]);

// die();

switch($requestUri){

  case $requestUri == '/podcast/feed/narrative-news/alexa.json':

      header('Content-Type: application/json');

      $opts = array(
          'http'=>array(
              'method'=>"GET",
              'header'=>"User-Agent: feed proxy bots.abc.es\r\n"
          )
      );
      $context  = stream_context_create($opts);

      $uri = "https://www.abc.es/podcast/feed/narrative-news/alexa.json";
      $data = file_get_contents($uri, false, $context);

      echo $data;

      die();
      break;

  case $requestUri == '/podcast/feed/narrative-news/rss.xml':

      header('Content-Type: application/xml');

      $opts = array(
          'http'=>array(
              'method'=>"GET",
              'header'=>"User-Agent: feed proxy bots.abc.es\r\n"
          )
      );

      $context  = stream_context_create($opts);


      $uri = "https://www.abc.es/podcast/feed/narrative-news/rss.xml";
      $data = file_get_contents($uri, false, $context);

      echo $data;

      die();
      break;
}

