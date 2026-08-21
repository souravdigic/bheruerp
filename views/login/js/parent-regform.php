<!DOCTYPE html>
<html>
<head>


<noscript>
	<style> .nos {text-align: center;background-color: #900000;font-size: 18px;color: yellow;height: 100px;line-height: 100px;} </style> 
	<div class="nos">Please enable JavaScript in your browser for better use of the website..</div>
</noscript>


<title>School Management System</title>

<link rel="stylesheet" type="text/css" href="<?php   echo URL;?>public/css/styles.css" media="screen" />
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/common.js"></script>

<style type="text/css">

div.PageContainer {
	background-color: transparent;
	min-height: 300px;
}

.NAh1 , form{

	width: 800px;

}

.NAh1 {
	border: 1px solid #5BC400;
	margin-bottom: 0px;
	padding: 2px 10px;
}
form{

	border: 1px solid #ccc;
	border-top: 0px;
	margin-top: -1px;
	/*height: 200px;*/
}

label {
	margin-bottom: 5px;
	color:green;
}
input[type=text],input[type=password] {
	padding: 8px;
	width: 200px;
	font-weight: bold;
	color:green;
}

#wrap {
	border: 0px solid #000;
	margin:10% auto;
	padding: 10px;
	padding-top: 20px;
	width: 1200px;
	overflow: hidden;
}
.holder {
	background-color: #fff;
	border: 1px solid #ccc;
	width:1100px;

	margin:0px auto;

	-moz-box-shadow		: 0 0px 5px #ccc;
	-webkit-box-shadow	: 0 0px 5px #ccc;
	box-shadow 			: 0 0px 5px #ccc;
	
}
.holder .box {
	
	margin: 20px auto;

}


</style>
</head>
<body>
<!-- Page Heading -->
<div class="PageContainer">
<!-- DIV START -->


<div id="wrap">
<div class="holder">
<h1 class="NAh1" style="width:98%;">
	<!-- I MARK SOFTWARE SOLUTIONS -->
	<!-- Swathi Public Schools -->
	
	<span class="NAh1span">School Management System</span>
 <span style="float:right;margin-top:2px;">
    <a href="<?php   echo URL;?>" class="submit" style="text-decoration:none;" >Login</a>
  </span>
</h1>


<div class="box">

<h1 class="NAh1">
<span class="NAh1span">Parent Registration form</span>
 <span style="float:right;">
    <input type="submit" value="Submit" class="submit" onclick="parent_reg();" /> 
  </span>
</h1>
<!-- Page Heading -->

<form id="form1">

<div class="row">
<label>User Name</label>
<input type="text" id="username"  />
</div>


<div class="row">
<label>Password</label>
<input type="password" id="password"  />
</div>

<div class="row">
<label>Repeat Password</label>
<input type="password" id="repassword"  />
</div>

<div class="row">
<label>Students IDs</label>
<input type="password" id="stuids"  />
</div>

<div id="all_noti" style=""></div>
</form>


</div>




<h1 class="NAh1" style="width:98%;text-align:center;font-size:12px;line-height:35px;">
	All rights reserved.
</h1>
</div>


</div>

</div>

</div>

</body>



<script type="text/javascript">

// parent registration
function parent_reg () {
	
	var data = 'username='+$('#username').val()+'&password='+$('#password').val()+'&repassword='+$('#repassword').val()+'&stuids='+$('#stuids').val();


	$.ajax({
		url:'<?php   echo URL;?>Login/parent_reg',
		type:'POST',
		dataType:'JSON',
		data:data,
		beforeSend: function () {

			$('#all_noti').html('');


			var fields = ['username','password','repassword','stuids'];

			if(check_emptys(fields,'all_noti') == false) {
				return false;
			}

			$('#all_noti').html('<img src="<?php   echo URL;?>public/images/loader_H.gif" /> <br/><span style="color:green;">Sending...</span>');

		},
		success:function (result) {
			
			if(result == 1) {

				$('.holder').html('');
				$('.holder').hide();
				$('.holder').html('<span style="color:green;padding:10px;line-height:50px;font-weight:bold;">Successfully Registered </span>');
				$('.holder').slideDown();

				setTimeout(function (){
					
					//window.location="<?php   echo URL;?>";
					//alert(1);
					
				},3000);
				
			}
			else {

				$('#all_noti').html(result);	
			}
			
		}
	});
}
// parent registration/


</script>