<?php

class SendDocs extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}

	public function index() {
	 	
		$this->view->render('SendDocs/index');
	}
public function DCA()
	{
		$this->view->render('SendDocs/dca');
	}

public function __GoDca(){
 		$all_docs = $_POST['all_docs'];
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
		$mail->Username = 'enquiry@deltongroup.in';
		$mail->Password = 'IAPSAPNA1';
		$mail->SetFrom('enquiry@deltongroup.in');
		$mail->FromName = trim($_POST['txtEmailTitle']);
		
		$mail->WordWrap = 50;
		$mail->IsHTML(true);
		
			$msg = '<html>
					<head></head>
					<body>
					<div>
						'.trim($_POST['txtEmailSubject']).'	
					</div>
					<div>
						<h3>Thanks & Regards,</h3>
						<div style="color:#8D8686;">
							<h4><font color="#BE0000">Pramod Surana</font> | <font color="#f5821f">Delton</font> <font color="#555555">Air Control</font></h4>
							<div id="adders_text_">
								#15,Errabalu Street, Area Parrys Chennai - 600001, <br/>
								Tamil Nadu,India.<br/>
								Tel : +(91)-(44)-43012780
							</div>
						</div>
							<div>Web Site :- <a href="http://www.deltongroup.in/">www.deltongroup.in</a></div>
							<div>Email id :- enquiry@deltongroup.in</div>
					</div>
					</body>
					</html>';			

		$mail->Subject  = $_POST['txtEmailSubject'];
		$mail->Body     = $msg;
		if (strpos(trim($_POST['txtToEmail']), '|') !== false) {
		    $txtToEmail = explode('|', trim($_POST['txtToEmail']));
		    foreach ($txtToEmail as $ETValue) {
		    	$mail->AddAddress($ETValue);
		    }
		}else{
			$address 		= trim($_POST['txtToEmail']);
		  	$mail->AddAddress($address);
		}
		foreach ($all_docs as $key => $value) {
 			if($value == 'all'){

 			}else{
 				$mail->AddAttachment($_SERVER['DOCUMENT_ROOT'].'/Admin/uploads/SendDocs/DCA/'.$value);	
 			}	
 		}
	 
        $mail->AddAddress('deltonaircontrol@gmail.com');
		 if(!$mail->Send()){
			    Session::set('Error','There was some error plz try again..');
			    header('Location:'.URL.'SendDocs/DCA');
				exit();
		 }else{

			 
			Session::set('Success','Documents Sent Successfully..');
	    	
			header('Location:'.URL.'SendDocs/DCA');
			exit();
	    }
 	}
 	
 	public function __Go(){
 		$all_docs = $_POST['all_docs'];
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
		$mail->Username = 'enquiry@deltongroup.in';
		$mail->Password = 'IAPSAPNA1';
		$mail->SetFrom('enquiry@deltongroup.in');
		$mail->FromName = trim($_POST['txtEmailTitle']);
		
		$mail->WordWrap = 50;
		$mail->IsHTML(true);
		
			$msg = '<html>
					<head></head>
					<body>
					<div>
						'.trim($_POST['txtEmailSubject']).'	
					</div>
					<div>
						<h3>Thanks & Regards,</h3>
						<div style="color:#8D8686;">
							<h4><font color="#BE0000">Pramod Surana</font> | <font color="#f5821f">Delton</font> <font color="#555555">Pneumatics</font></h4>
							<div id="adders_text_">
								#15,Errabalu Street, Area Parrys Chennai - 600001, <br/>
								Tamil Nadu,India.<br/>
								Tel : +(91)-(44)-43012780
							</div>
						</div>
							<div>Web Site :- <a href="http://www.deltongroup.in/">www.deltongroup.in</a></div>
							<div>Email id :- enquiry@deltongroup.in</div>
					</div>
					</body>
					</html>';			

		$mail->Subject  = $_POST['txtEmailSubject'];
		$mail->Body     = $msg;

		if (strpos(trim($_POST['txtToEmail']), '|') !== false) {
		    $txtToEmail = explode('|', trim($_POST['txtToEmail']));
		    foreach ($txtToEmail as $ETValue) {
		    	$mail->AddAddress($ETValue);
		    }
		}else{
			$address 		= trim($_POST['txtToEmail']);
		  	$mail->AddAddress($address);
		}

		foreach ($all_docs as $key => $value) {
 			if($value == 'all'){

 			}else{
 				$mail->AddAttachment($_SERVER['DOCUMENT_ROOT'].'/Admin/uploads/SendDocs/'.$value);	
 			}	
 		}
	   $mail->AddAddress('deltonaircontrol@gmail.com');

		 if(!$mail->Send()){
			    Session::set('Error','There was some error plz try again..');
			    header('Location:'.URL.'SendDocs');
				exit();
		 }else{

			 
			Session::set('Success','Documents Sent Successfully..');
	    	
			header('Location:'.URL.'SendDocs');
			exit();
	    }
 	}
}