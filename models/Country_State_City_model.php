<?php

class Country_State_City_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}
	public function Insert_Countrys($data){
		$this->db->insert('country',
			array(
				'country_name'=>$data['Country_Name']
			));
		$this->countrys_details_json_data_save();
		Session::set('Success','Successfully Saved..');
		header('Location:'.URL.'Country_State_City/Country_Info');
		exit();
	}

	public function countrys_details(){
		return $this->db->select('SELECT c.country_id as "country_id",c.country_name as "country_name" FROM country as c ORDER BY country_id DESC');
	}
	
	public function States_details(){
		return $this->db->select('SELECT s.id as id,c.country_name as "country_name",s.countryid as "countryid",s.statename as "statename" FROM state as s LEFT JOIN country AS c ON c.country_id = s.countryid ORDER BY id DESC');
	}

	public function Citys_Details(){
		return $this->db->select('SELECT ct.id as cid,ct.city as city,ct.stateid as stateid,ct.countryid as countryid,st.statename as statename,st.id as sid,c.country_name as country_name FROM citys as ct LEFT JOIN state as st ON st.id = ct.stateid LEFT JOIN country AS c ON c.country_id = ct.countryid ORDER BY ct.id DESC');
	}

	public function States_detailsByID($con_id){

		return $this->db->select('SELECT s.id as id, s.statename as statename, s.countryid as country_id FROM state as s WHERE countryid = '.$con_id.' ');
	}

	public function City_Insert($data){
		$this->db->insert('citys',
			array(
				'city'=>$data['City_Name'],
				'stateid'=>$data['State_Id'],
				'countryid'=>$data['Country_Id']
			));
		$this->citys_details_json_data_save();
		Session::set('Success','Successfully Saved..');
		header('Location:'.URL.'Country_State_City/City_Info');
		exit();
	}

	public function Insert_State($data){
		$this->db->insert('state',array(
			'countryid'=>$data['Country_Name'],
			'statename'=>$data['State_Name']
			));
		$this->states_details_json_data_save();
		Session::set('Success','Successfully Saved..');
		header('Location:'.URL.'Country_State_City/State_Info');
		exit();

	}

	public function Update_State($data){

		$postData = array(
				'countryid'=>$data['Country_Name'],
				'statename'=>$data['State_Name']
		);	
		$this->db->update('state', $postData, "`id` = '{$data['State_Id']}' ");
		$this->states_details_json_data_save();
		Session::set('Success','Successfully UpDate..');
		header('Location:'.URL.'Country_State_City/State_Info');
		exit();
	}

	public function City_Update($data){
		$postData = array(
				'city'=>$data['City_Name'],
				'stateid'=>$data['State_Id'],
				'countryid'=>$data['Country_Id']
		);	
		$this->db->update('citys', $postData, "`id` = '{$data['City_Id']}' ");
		$this->citys_details_json_data_save();
		Session::set('Success','Successfully UpDate..');
		header('Location:'.URL.'Country_State_City/City_Info');
		exit();
	}

	public function Country_Delete($id){
		$this->db->delete('country', "country_id = '$id'");
		$this->countrys_details_json_data_save();
		Session::set('Success','Successfully Deleted..');
		header('Location:'.URL.'Country_State_City/Country_Info');
		exit();
	}
	
	public function City_Delete($id){
		$this->db->delete('citys', "id = '$id'");
		$this->citys_details_json_data_save();
		Session::set('Success','Successfully Deleted..');
		header('Location:'.URL.'Country_State_City/City_Info');
		exit();
	}

	public function State_Delete($id){
		$this->db->delete('state', "id = '$id'");
		$this->states_details_json_data_save();
		Session::set('Success','Successfully Deleted..');
		header('Location:'.URL.'Country_State_City/State_Info');
		exit();
	}
	
	public function citys_details_json_data_save(){
		$json = '[';
		$first = true;
		$country = $this->db->select('SELECT * FROM citys ORDER BY city ASC');
		foreach ($country as $key => $value) {
			if (!$first) { $json .=  ','; } else { $first = false; }
		
			$json .= '{"city_id":"'.$value['id'].'",';
			$json .= '"city_name":"'.$value['city'].'",';
			$json .= '"stateid":"'.$value['stateid'].'",';
			$json .= '"state_name":"'.$this->state($value['stateid']).'",';
			$json .= '"country_name":"'.$this->cunt($value['countryid']).'",';
			$json .= '"countryid":"'.$value['countryid'].'"}';
			
		}

		$json .= ']';
		echo $json;

		$content = $json;
		$fp = fopen($_SERVER['DOCUMENT_ROOT'] . "/Admin/json/save_citys_details.json","wb");
		fwrite($fp,$content);
		fclose($fp);
	}

	public function countrys_details_json_data_save(){
		$json = '[';
		$first = true;
		$country = $this->db->select('SELECT * FROM country ORDER BY country_name ASC');
		foreach ($country as $key => $value) {
			if (!$first) { $json .=  ','; } else { $first = false; }
			if(!empty($value['country_id'])){$country_id = $value['country_id'];}else{$country_id = 'N/A';}
			if(!empty($value['country_name'])){$country_name = $value['country_name'];}else{$country_name = 'N/A';}
			
			$json .= '{"country_id":"'.$country_id.'",';
			$json .= '"country_name":"'.$country_name.'"}';
			
		}

		$json .= ']';
		echo $json;

		$content = $json;
		$fp = fopen($_SERVER['DOCUMENT_ROOT'] . "/Admin/json/save_countrys_details.json","wb");
		fwrite($fp,$content);
		fclose($fp);
	}

	public function states_details_json_data_save(){
		$json = '[';
		$first = true;
		$country = $this->db->select('SELECT * FROM state ORDER BY statename ASC');
		foreach ($country as $key => $value) {
			if (!$first) { $json .=  ','; } else { $first = false; }
			
			$json .= '{"state_id":"'.$value['id'].'",';
			$json .= '"country_id":"'.$value['countryid'].'",';
			$json .= '"country_name":"'.$this->cunt($value['countryid']).'",';
			$json .= '"statename":"'.$value['statename'].'"}';
			
		}

		$json .= ']';
		echo $json;

		$content = $json;
		$fp = fopen($_SERVER['DOCUMENT_ROOT'] . "/Admin/json/save_States_details.json","wb");
		fwrite($fp,$content);
		fclose($fp);
	}



	public function cunt($id){

		$Query = "SELECT * FROM country WHERE country_id = ".$id."";
		$sth = $this->db->prepare($Query);
		$sth->execute();
		$data = $sth->fetch();
		return $data[1];
	}
	public function state($id){

		$Query = "SELECT * FROM state WHERE id = ".$id."";
		$sth = $this->db->prepare($Query);
		$sth->execute();
		$data = $sth->fetch();
		return $data[2];
	}
// /END //
}