<?php

class Comm
{
	
	public static function HandleLogin() {

		@session_start();
		//session_destroy();

		if(!empty($_SESSION['role']) ) {

			# if admin 
			if($_SESSION['role'] == 1) {


			}

			# if teacher 
			if($_SESSION['role'] == 2) {

				if(	two == 'ALL-Students' || 
					two == 'Ajax_get_students' || 
					two == 'Ajax_get_P_bar' ||
					one == '' || 
					one == 'Index' ||
					two == 'Profile' ||
					two == 'Profile_HTML' ||
					two == 'Profile_WORD'
				) {

				}
				else {

					header('location:'.URL.'Permissions/Denied');
				}
				
			}

			# if parent 
			if($_SESSION['role'] == 3) {

				if(	two == 'Profile' ||
					one == '' || 
					one == 'Index' ||
					two == 'Profile_HTML' ||
					two == 'Profile_WORD'

				) {
				}
				else {

					header('location:'.URL.'Permissions/Denied');
				}

			}

		}
		else if(isset($_GET['Session'])) { 

			# for download pdf #

		}else {

			session_destroy();
			header('location:'.URL.'Login');
			exit;
		}





	}


	
}