<!DOCTYPE html>
<html>
<head>


<noscript>
	<style> .nos {text-align: center;background-color: #900000;font-size: 18px;color: yellow;height: 100px;line-height: 100px;} </style> 
	<div class="nos">Please enable JavaScript in your browser for better use of the website..</div>
</noscript>


<title>Bheru Industrial Suppliers</title>

<link rel="stylesheet" type="text/css" href="<?php   echo URL;?>public/css/styles.css" media="screen" />
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>views/login/js/default.js"></script>
</head>
<body style=" margin:0px;">
<div id="tital_">Bheru Industrial Suppliers</div>
<?php Session::init();?>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div  class="Error" style="display:block;">'.$Error.'</div>';unset($_SESSION['Error']);} ?>

<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div  class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>


<?php   $p_s = Session::get('password_send'); if(!empty($p_s)) { echo '<div  class="Success" style="display:block;">'; echo $p_s; unset($_SESSION['password_send']); echo '</div>'; } ?>

<div class="Error"></div>
	<form action="<?php   echo URL;?>Login/verify_user" method="POST" style="width: 300px;margin: 50px auto;">
	<img src="<?php   echo URL;?>public/images/Account_Type.png" style="width:170px;margin-left:70px;">
		<h2 id="logn_div">Login</h2>
		<div id="logn_div">
		<select id="Account_Type" name="Account_Type" style="width:255px;">
			<option value="" disabled selected>Account Type</option>
			<option value="Admin">Admin</option>
			<option value="Employee">Employee</option>
<option value="Others">Others</option>
		</select><br/><br/>
		<input type="email" name="email" id="email" placeholder="Email"><br/><br/>
		<input type="password" name="password" id="password" placeholder="Password"><br/><br/>
		<button type="submit" id="login_main" class="btn btn-blue btn-block">
		Login
		</button>

		<br/>
		Forgot Password for Admin?<a href="<?php   echo URL; ?>Login/mail_admin_password"> Click Here</a>
		</div>	
	</form>
</body>
</html>