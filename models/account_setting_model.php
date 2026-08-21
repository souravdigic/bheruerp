<?php

class account_setting_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}

	
public function change_password($password)
{
$new_pass= PasswordHash::hash($password);
$sql="Update login set pass='".$new_pass."' where login_id='1' and ac_type='Admin'";
$this->db->query($sql);
$sql="Update admin_password set password='".$password."'  where id='1'";
$this->db->query($sql);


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
								 deltonaircontrol ERP Password  for Admin has been changed
								
								</div>
									
									<div>New Password:- '.$password.' </div>
							</div>
							</body>
							</html>';			

				$mail->Subject  = 'Password changed';
				$mail->Body     = $msg;
				$address 		= 'enquiry@deltongroup.in';
				
				
				
					$mail->AddAddress('enquiry@deltongroup.in');
					/*$mail->AddAddress('sourav.digic@gmail.com');
					$mail->AddAddress('vikrwl999@gmail.com');*/

					
				
				
				
				


				

				 if(!$mail->Send())
				    {
					   Session::set('password_change','Password Changed Successfully..But Email is not send!!!');
				    }
				    else
				    {
				   
						Session::set('password_change','Password Changed Successfully..');
				    }


}
	

	
}