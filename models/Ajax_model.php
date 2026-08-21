
<?php

class Ajax_Model extends Model
{


public function __construct() {

	parent::__construct();
	
	Session::init();
}




public function get_student($data) {
	$data = $this->db->select('SELECT * FROM students WHERE admission_id = :admission_id',array(':admission_id' => $data['admission_id']));
	$count = count($data);
	if($count == 1){


		$json = '[';
		$first = true;

		foreach ($data as $key => $value) {

			$campus_name  = $this->campus_name($value['campus_id']);
			$class_name   = $this->class_name($value['class_id']);
			$class_amount = $this->class_amount($value['class_id']);
			$section_name = $this->section_name($value['section_id']);
		
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{ 
				"admission_id":"'.$value['admission_id'].'" , 
				"f_name":"'.$value['f_name'].'" , 
				"m_name":"'.$value['m_name'].'" , 
				"l_name":"'.$value['l_name'].'" , 
				"campus_name":"'.$campus_name.'" , 
				"class_name":"'.$class_name.'" , 
				"class_amount":"'.$class_amount.'" , 
				"section_name":"'.$section_name.'" ,
				"roll_no":"'.$value['roll_no'].'"  

			} ';
		}
			$json .= ']';
		
		echo $json;
	}
	else {

		echo json_encode(0);
	}

}


public function campus_name($id)
{
	$sth = $this->db->prepare("SELECT campus FROM campus WHERE id = :id");
	$sth->execute(array(':id'=>$id));
	$data = $sth->fetch();
	return $data[0];
}

public function class_name($id)
{
	$sth = $this->db->prepare("SELECT class_name FROM classes WHERE id = :id");
	$sth->execute(array(':id'=>$id));
	$data = $sth->fetch();
	return $data[0];
}

public function class_amount($id)
{
	$sth = $this->db->prepare("SELECT amount FROM classes WHERE id = :id");
	$sth->execute(array(':id'=>$id));
	$data = $sth->fetch();
	return $data[0];
}

public function section_name($id)
{
	$sth = $this->db->prepare("SELECT section FROM sections WHERE id = :id");
	$sth->execute(array(':id'=>$id));
	$data = $sth->fetch();
	return $data[0];
}


/*END listing students*/

/*LISTING TABLES*/






//send_teacher

public function send_teacher($data)
{
	$eid_ttrowid = explode('-', $data['eid_ttrowid']);

	$postData = array('teacher_id'=>$eid_ttrowid['0']);

	$this->db->update('time_table', $postData, "`id` = '{$eid_ttrowid['1']}' ");


	$postData = array('status' => 1);

	$this->db->update('employee_subjects', $postData, "`employee_id` = '{$eid_ttrowid['0']}' AND `subject_id` = '{$eid_ttrowid['2']}' AND `day_id` = '{$eid_ttrowid['3']}' ");

	echo json_encode('1');
}

//resave_period

public function resave_period($data)
{
	$data = explode('--', $data);

	$postData = array('period'=>$data['1'],'period_time'=>$data['2'],'lunch_break'=>$data['3'],'sort'=>$data['4']);

	$this->db->update('period', $postData, "`id` = '{$data['0']}' ");

	echo json_encode('1');
}



public function remove_teacher($data)
{
	$sth = $this->db->prepare("SELECT * FROM time_table WHERE id = :id");
	
	$sth->execute(array(':id'=>$data['id']));
	
	$datarow = $sth->fetch();

	# employee_subjects set to 0
	$postData = array('status'=> 0 );

	$this->db->update('employee_subjects', $postData, " `employee_id` = '{$datarow['teacher_id']}' AND `day_id` = '{$datarow['day_id']}' AND `subject_id` = '{$datarow['subject_id']}' ");

	# time_table row set teacher_id to 0
	$postData = array('teacher_id'=> 0);

	$this->db->update('time_table', $postData, "`id` = '{$data['id']}' ");

	echo json_encode('1');
}



// /END //
}