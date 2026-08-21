<?php
//echo "This pages are not available!!!!";
//exit;
//echo '<img src="http://www.deltonaircontrol.com/Admin/assets/img/account-suspend.jpg">';exit;
ob_start();
date_default_timezone_set('Asia/Kolkata');


//echo "Not Available!!!";exit;
//require 'config/paths.php';
//require 'config/database.php';
require 'config.php';

// Also spl_autoload_register (Take a look at it if you like)
/*function __autoload($class)
{
	require LIBS . $class .".php";
}*/

require 'libs/AjaxValidator.php';
require 'libs/Auth.php';
require 'libs/Bootstrap.php';
require 'libs/Controller.php';
require 'libs/Database.php';
require 'libs/Email.php';
require 'libs/Model.php';
require 'libs/PasswordHash.php';
require 'libs/Session.php';
require 'libs/Validator.php';
require 'libs/View.php';
require 'libs/UploadHandler.php';



$app = new Bootstrap();

