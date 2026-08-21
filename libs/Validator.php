<?php 

/**
* Validator
*/
class Validator
{
	function __construct()
	{

		parent::__construct();

		Session::init();

	}

	

	/**
	*required validation
	*@param $notnull string 
	*/

	public function notnull($notnull,$field)
	{

		if($notnull == '' || $notnull == null) {

			$field = str_replace(' ', '_', $field);

			Session::set($field,'<li>Required '.str_replace('_', ' ', $field).'</li>');
		}

	} // end function->notnull


	/**
	*first name validation
	*@param $fname string 
	*this function allowed only lowercase letters only
	*/

	public function fname($fname)
	{

		if($fname == '' || $fname == null) {

			Session::set('fname','<li>Required first name</li>');
		}
		else {

			if(preg_match("/[0-9 !@#$%^&*()_+-=`~,.\/<>?\[\]{};:\\\\'\"]/", $fname)) {

				Session::set('fname','<li>Enter letters with out spaces in first name</li>');
			}
			
		}

	} // end function->fname



	/**
	*middle name validation
	*@param $mname string 
	*this function allowed only lowercase letters only
	*/

	public function mname($mname)
	{

		if($mname != '' || $mname != null) {

			if(preg_match("/[0-9 !@#$%^&*()_+-=`~,.\/<>?\[\]{};:\\\\'\"]/", $mname)) {

				Session::set('mname','<li>Enter letters with out spaces in middle name</li>');
			}
		}

	} // end function->mname



	/**
	*last name validation
	*@param $lname string 
	*this function allowed only lowercase letters only
	*/

	public function lname($lname)
	{

		if($lname == '' || $lname == null) {

			Session::set('lname','<li>Required last name</li>');
		}
		else {

			if(preg_match("/[0-9 !@#$%^&*()_+-=`~,.\/<>?\[\]{};:\\\\'\"]/", $lname)) {

				Session::set('lname','<li>Enter letters with out spaces in last name</li>');
			}
			
		}

	} // end function->lname



	/**
	*gender validation
	*@param $gender string 
	*this function allowed only lowercase letters only
	*/

	public function gender($gender)
	{

		if($gender == '' || $gender == null) {

			Session::set('egender','<li>Required gender</li>');
		}
		/*else {

			if($gender != 'Male' || $gender != 'FeMale') {

				Session::set('egender','<li>Please select a gender</li>');
			}
			
		}*/

	} // end function->gender




	/**
	*admission id validation
	*@param $admission_id int 
	*this function allowed only lowercase letters only
	*/

	public function admissionid($admission_id)
	{

		if($admission_id == '' || $admission_id == null) {

			Session::set('admissionid','<li>Required admission </li>');
		}
		else {

			if(is_numeric($admission_id)) {

			}
			else {
				Session::set('admissionid','<li>admission id is must be numaric ->'.$admission_id.'</li>');
			}
			
		}

	} // end function->admission_id




// end
}

?>