<?php

class Login_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}

	function add_user_activity($module,$details)
	{
		$insert['emp_id']=Session::get('user_id');
		$insert['module']=$module;
		$insert['details']=$details;
		$insert['date_time']=date('Y-m-d H:i:s');
        $this->db->insert("user_activity",$insert);
	}


	# admin login
	public function admin_login($data)
	{
		$row = $this->db->select('SELECT * FROM admin_user WHERE BINARY username =:username',array(':username'=>$data['admin_username']));
		$rowCount = count($row);

		if($rowCount == 1) {

			if(PasswordHash::check_password($row[0]['password'],$data['admin_password'])) {

				Session::set('role',1);

				echo json_encode('1');	
			}
			else {

				echo json_encode('<b style="color:#900;">Password not match for Administration !</b>');
				die();
			}
				
		}
		else {

			echo json_encode('<b style="color:#900;">User not found</b>');
			die();
		}
		
	}
	# admin login/


	# teacher login
	public function teacher_login($data)
	{
		$row = $this->db->select('SELECT * FROM teacher_user WHERE BINARY username =:username',array(':username'=>$data['teacher_username']));
		$rowCount = count($row);

		if($rowCount == 1) {

			if(PasswordHash::check_password($row[0]['password'],$data['teacher_password'])) {

				Session::set('role',2);

				echo json_encode('1');
			}
			else {

				echo json_encode('<b style="color:#900;">Password not match for Teacher !</b>');
				die();
			}
				
		}
		else {

			echo json_encode('<b style="color:#900;">Teacher not found</b>');
			die();
		}
		
	}
	# teacher login/


	# parent login
	public function parent_login($data)
	{
		$row = $this->db->select('SELECT * FROM parent_users WHERE BINARY username =:username',array(':username'=>$data['parent_username']));
		$rowCount = count($row);

		if($rowCount == 1) {

			if(PasswordHash::check_password($row[0]['password'],$data['parent_password'])) {

				if($row[0]['status'] == 0) {

					echo json_encode('<b style="color:#900;">Account was not activated yet !</b>');
					die();
				}

				Session::set('role',3);
				Session::set('StudentID',$row[0]['student_id']);

				$student_data = $this->db->select('SELECT * FROM students WHERE admission_id =:admission_id',array(':admission_id'=>$row[0]['student_id']));

				foreach ($student_data as $student_info) {
					Session::set('StudentName',$student_info['f_name'].'_'.$student_info['m_name'].'_'.$student_info['l_name']);
				}

				echo json_encode('1');
			}
			else {

				echo json_encode('<b style="color:#900;">Password not match for parent !</b>');
				die();
			}
				
		}
		else {

			echo json_encode('<b style="color:#900;">parent not found</b>');
			die();
		}
		
	}
	# parent login/


	# register teachers
	public function add_teachers($data)
	{
		$this->db->insert( 'teacher_user', array(

			'username'		=>	$data['t_username'],
			'password'		=>	PasswordHash::hash($data['t_password'])
		));

		echo json_encode('Successfully Added');

	}
	# register teachers/


	# register parents
	public function parent_reg($data)
	{
		if($this->db->insert( 'parent_users', array(

			'username'		=>	$data['username'],
			'password'		=>	PasswordHash::hash($data['password']),
			'student_id'	=>	$data['stuids']
		)) == true) {
			echo json_encode('1');	
		}

		

	}
	# register parents/

	public function verify_user($data){
		$admin_value=$this->db->select('SELECT * FROM login WHERE ac_type = :Ac_Type',array(':Ac_Type'=>'Admin'));
		$admin_email=$admin_value[0]['email'];
		$admin_type=$admin_value[0]['ac_type'];
		$row = $this->db->select('SELECT * FROM login WHERE ac_type = :Ac_Type AND email = :Email',array(':Email'=>$data['email'],':Ac_Type'=>$data['Account_Type']));
		$rowCount = count($row);
		
		if($rowCount == 1) {
			if($row[0]['enable_and_disable'] == 'Enable'){
				if(PasswordHash::check_password($row[0]['pass'],$data['password'])) {

					if($row[0]['ac_type'] == 'Admin'){
						Session::set('role',1);
						Session::set('ac_type',$row[0]['ac_type']);
						Session::set('Email',$row[0]['email']);
						Session::set('Em_Name','Admin');
						Session::set('user_id',$row[0]['em_id']);
						$em_name = $this->me_name(7);

						
						Session::set('Land_Line',$em_name['land_line']);
						Session::set('Signature',$em_name['signature']);
                                                if($data['email']=='others@gmail.com')
                                               {
                                               Session::set('email_to_block',$data['email']);
                                               }

						header('location:'.URL.'Index');
					}elseif($row[0]['ac_type'] == 'Employee'){
						
						Session::set('role',2);
						Session::set('ac_type',$row[0]['ac_type']);
						Session::set('Email',$row[0]['email']);
						Session::set('user_id',$row[0]['em_id']);
						$em_name = $this->me_name($row[0]['em_id']);

						Session::set('Em_Name',$em_name['first_name']);
						Session::set('Em_Login',$em_name['login_email']);
						Session::set('Em_Pass',$em_name['login_pass']);
						Session::set('Land_Line',$em_name['land_line']);
						Session::set('Signature',$em_name['signature']);	
						Session::set('ac_type',$admin_type);

						Session::set('Email',$admin_email);				
						header('location:'.URL.'Index');
					}elseif($row[0]['ac_type'] == 'Others'){
						Session::set('role',3);
						Session::set('ac_type',$row[0]['ac_type']);
						Session::set('Email',$row[0]['email']);
						Session::set('user_id',$row[0]['em_id']);
						$em_name = $this->me_name($row[0]['em_id']);
						$AcPer = $this->AcPer_name($row[0]['em_id']);
						Session::set('AcPer',$AcPer);
						
						Session::set('Em_Name',$em_name['first_name']);
						Session::set('Em_Login',$em_name['login_email']);
						Session::set('Em_Pass',$em_name['login_pass']);
						Session::set('Land_Line',$em_name['land_line']);
						Session::set('Signature',$em_name['signature']);
							Session::set('ac_type',$admin_type);

						Session::set('Email',$admin_email);						
						header('location:'.URL.'Index');
					}
					$this->add_user_activity("Login","Logged In");
			}

			else {
				$msg = 'Password not match..!';
				Session::set('Error',$msg);
				header('location:'.URL.'Login');
				exit();
				die();
			}
			}else{
				$msg = 'Your Account Has Been Disabled..!';
				Session::set('Error',$msg);
				header('location:'.URL.'Login');
				exit();
				die();	
			}
				
		}
		else {

			
				$msg = 'details does not match...?';
				Session::set('Error',$msg);
				header('location:'.URL.'Login');
				exit();
				die();
		}
	}
public function AcPer_name($id){
		return $this->db->select('SELECT Permissions FROM permissions WHERE EmpID = :EmpID', array(':EmpID'=>$id));
	}
	public function me_name($id){
		$valus = array();
		$data = $this->db->select('SELECT * FROM employee_add WHERE e_a_id = :E_A_Id', array(':E_A_Id'=>$id));
		$valus['first_name'] = $data[0]['first_name'];
		$valus['login_email'] = $data[0]['login_email'];
		$valus['land_line'] = $data[0]['land_line'];
		$valus['signature'] = $data[0]['signature'];
		$valus['login_pass'] = $data[0]['login_pass'];
		return $valus;
	}


	public function mail_admin_password()
	{
		$pass=$this->db->select('SELECT  password FROM admin_password WHERE id = :ID', array(':ID'=>'1'));
		$password=$pass[0]['password'];

		require './libs/PHPMailerAutoload.php';
			require './libs/class.smtp.php';
			require './libs/class.phpmailer.php';
				
				$mail = new PHPMailer(); // create a new object
				//$mail->IsSMTP(); // enable SMTP
				$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
				$mail->SMTPAuth = true; // authentication enabled
				$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
				$mail->Host = "smtp.gmail.com"; //smtp.mail.yahoo.com
				$mail->Port = 465; // or 587
				$mail->IsHTML(true);
				$mail->Username = 'cloplusteam@gmail.com';
				$mail->Password = 'cloplus999';
				$mail->SetFrom('cloplusteam@gmail.com');
				$mail->FromName = 'Delton Aircontrol';
				
				$mail->WordWrap = 50;
				$mail->IsHTML(true);
				
					$msg = '<html>
							<head></head>
							<body>
							
							<div>
								
								<div style="color:red;">
								 deltonaircontrol ERP Password for Admin 
								
								</div>
									
									<div>Password:- '.$password.' </div>
							</div>
							</body>
							</html>';			

				$mail->Subject  = 'ERP Password';
				$mail->Body     = $msg;
				
				
				
				$mail->AddAddress('deltonpneumatics@gmail.com');
					//$mail->AddAddress('enquiry@deltongroup.in');
					/*$mail->AddAddress('sourav.digic@gmail.com');
				$mail->AddAddress('vikrwl999@gmail.com');*/

					
				
				
				
				


				

				 if(!$mail->Send())
				    {
					   Session::set('password_send','Password send failed....!!!');
				    }
				    else
				    {
				   
						Session::set('password_send','Password send Successfully..pls check your email');
				    }
				    	header('location:'.URL.'Login');
				exit();
				die();


}
	
// /END //
}