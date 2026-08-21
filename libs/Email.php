<?php

class Email {

	/**
	* Name : Send
	* email sending when form POST 
	* @param int $to -> receiver email
	* @param string $subject -> Mail title 
	* @param string $message -> email body
	* @return String -> Success Msg
	*/

	public function Send($to,$subject,$message)
	{
		// template or body
		$Mail_template = '
		<html>
		<head><title>Mark-Outdoor</title></head>
		<body style="background-color: #ffffff;margin: 10px auto;width:800px;">
		<div style="500px;border:1px solid #ccc;-moz-box-shadow: 0 0px 10px #e2e2e2;-webkit-box-shadow: 0 0px 10px #e2e2e2;box-shadow: 0 0px 10px #e2e2e2;-moz-border-radius: 2px;-webkit-border-radius: 2px;border-radius: 2px;">
		<div style="border-bottom:1px solid #ccc;">
		<a href="http://www.markoutdoor.com"><img src="http://www.markoutdoor.com/public/images/Title.jpg" width="300px;"></a>
		</div>
		<div>'.$message.'</div>
		</div>
		</body>
		</html>';
		// /template or body //

		// content-type for html email
		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";

		// More headers
		$headers .= 'From: <Mark-Outdoor>' . "\r\n";
		
		if(mail($to,$subject,$Mail_template,$headers)) {

			Session::set("Success",'Successfully Sent');
		}
		else {

			Session::set("Error",'Error-Mail not sent');
		}

	}


// End //
}