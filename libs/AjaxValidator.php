<?php 

/**
* Validator
*/
class AjaxValidator
{
	function __construct()
	{

		parent::__construct();

		Session::init();

	}

	/**
	*username validation
	*@param $username string
	*this function allowed only letters only
	*/

	public function username($username)
	{

		if($username == '' || $username == null) {

			echo json_encode('required user name field !');
			die();
		}else{
			return true;
		}

	} // end function->username


	/**
	*password validation
	*@param $password string 
	*this function allowed all letters
	*/

	public function password($password)
	{

		if($password == '' || $password == null) {

			echo json_encode('required password field !');
			die();
		}else{
			return true;
		}

	} // end function->password



	/**
	*name validation
	*@param $name string 
	*this function allowed only lowercase letters only
	*/

	public function name($data,$field)
	{

		if($data == '' || $data == null) {

			$a = array( 'msg' => '<li>Required '.$field.'</li>' , 'typ' => 'E');
			echo json_encode($a);
			die();

		}
		else {

			if(preg_match("/[ !@#$%^&*()_+-=`~,.\/<>?\[\]{};:\\\\'\"]/", $data)) {
				$a = array( 'msg' => '<li>Only allowed alphabets in '.$field.'</li>' , 'typ' => 'E');
				echo json_encode($a);
				die();
			}else{
				return $data;
			}
			
		}

	} // end function->fname


// end
}

?>