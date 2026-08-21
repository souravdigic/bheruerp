<?php

class View {

	function __construct() {
		//echo 'this is the view';
	}

	public function render($name, $noInclude = false)
	{
		if ($noInclude == true)
		{
			require 'views/' . $name . '.php';	
		}
		else
		{
			echo '<div id="header">';
			require 'views/header.php';
			echo '</div>';
			
			echo '<div id="left_menu">';
			require 'views/left_menu.php';
			echo '</div>';

			echo '<div id="right_con">';
			require 'views/' . $name . '.php';
			echo '<div id="footer">Copyright © 2012 I All Rights Reserved</div></div>';
		}
	}

}