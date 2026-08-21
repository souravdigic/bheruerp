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


// Always provide a TRAILING SLASH (/) AFTER A PATH

define('URL', 'http://localhost/AdminERP1/');
define('LIBS', 'libs/');
define('Pagination_Count_Students_List', '10');

// db connection

define('DB_TYPE', 'mysql');
define('DB_HOST', 'localhost');
define('DB_NAME', 'clopluhe_erp');
define('DB_USER', 'clopluhe_root');
define('DB_PASS', 'dabc909er472');
define('DC', 'http://localhost/AdminERP1/');

// Agent login text with id
/*d_g_quotation*/