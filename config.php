<?php
$url = isset($_GET['url']) ? $_GET['url'] : null;
$url = rtrim($url, '/');
$url = explode('/', $url);
//print_r($url);

if(!empty($url[0]))
	define('one', $url[0]);
else
	define('one', '');

if(!empty($url[1]))
	define('two', $url[1]);
else
	define('two', '');

if(!empty($url[2]))
	define('three', $url[2]);
else
	define('three', '');

if(!empty($url[3]))
	define('four', $url[3]);
else
	define('four', '');


//define('URL', 'http://www.pragnyacloplus.com/bheruerp/');
define('URL', 'http://localhost/bheruerp/');

define('LIBS', 'libs/');


define('DB_TYPE', 'mysql');

define('DB_HOST', 'localhost');

define('DB_NAME', 'bheruerp');

define('DB_USER', 'root');

define('DB_PASS', '');

define('DC', $_SERVER['DOCUMENT_ROOT'].'/bheruerp');

// Agent login text with id

define('LoginText', 'IMARK-');



// Index page pagination count -> per page

//define('Pagination_Count_Index' , '6');

//changed

// Dashboard page pagination count -> per page

define('Pagination_Count_Students_List' , '15');



// Account type location count -> int

define('Free',10); 

define('Silver',25); 

define('Gold',60); 