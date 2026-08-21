<?php

class Item_Price_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}
	function get_user_rights_bulk_item_upload($emp_id)
	{
		$rights=$this->db->select('SELECT  * FROM user_rights WHERE module_id="4"  AND  emp_id='.$emp_id.'');

		if(count($rights)>0)
		{

return $rights[0];
		}
		else
		{
			return 0;
		}
		
	}

	function get_user_rights($emp_id)
	{
		$rights=$this->db->select('SELECT  * FROM user_rights WHERE module_id="3"  AND  emp_id='.$emp_id.'');

		if(count($rights)>0)
		{

return $rights[0];
		}
		else
		{
			return 0;
		}
		
	}
	function Get_Item_Price($value){
		$email_data_ = $this->db->select('SELECT DISTINCT (item_name),description,rate FROM add_items_manage WHERE item_name LIKE "%'.$value.'%" LIMIT 0,20');
	
		$json = '[';
		$first = true;
		foreach ($email_data_ as $value) {
			
			
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"value":"'.$this->clean($value['item_name']).'",';
			$json .= '"label":"'.$this->clean($value['item_name']).' ('.$this->clean($value['description']).')",';
			$json .= '"item_name":"'.$this->clean($value['item_name']).'",';
			$json .= '"description":"'.$value['description'].'",';
			$json .= '"price_":"Rs. '.number_format($value['rate'],2).'/-"}';
			
		}

		$json .= ']';
		echo $json;
	}

	function clean($string) {
		$string = str_replace('/', ' bar ', $string); // Replaces all spaces with hyphens.
		$string = str_replace('#', 'yash', $string); // Replaces all spaces with hyphens.
		$string_val = preg_replace('/[^A-Za-z0-9\-]/', ' ', $string); // Removes special chars.
		$string_val_y = str_replace('yash', '#', $string_val); // Replaces all spaces with hyphens.
		$string_val_ = str_replace(' bar ', '/', $string_val_y); // Replaces all spaces with hyphens.
		return trim($string_val_);
	}
// /END //
}