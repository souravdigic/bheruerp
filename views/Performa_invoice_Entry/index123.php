<div id="Dashbord_Msg">
	<?php   echo '<h3><i class="fa fa-info-circle"></i>Manage Quotation Entry </h3>';?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">'; echo $Error; echo '</div>'; unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<?php  
	echo '<input type="hidden" value="'.$Email.'" id="admin_or_emp">';
?>

<?php  

if(Session::get('role')==2){


$read_rights = $this->rights[0]['read_from_db'];
$create_rights = $this->rights[0]['insert_into_db'];
$update_rights = $this->rights[0]['update_db'];


if($read_rights==1)
{

?>

<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Quotation_Entry" class="prese"><i class="fa fa-align-justify"></i>Quotation Details</a>
		 <?php  
		if($create_rights==1)
{
		?>
		<a href="<?php   echo URL;?>Quotation_Entry/Add_Quotation_" ><i class="fa fa-plus"></i>Quotation Entry</a>
		<?php  
}
		?>
  <?php  
		if($update_rights==1)
{
		?>
		<a><i class="fa fa-wrench"></i>Quotation Edit</a>
		<?php  
}
		?>
		
		<?php  
			if($Email == 'admin@poonamelectricals.in'){
				echo '<a href="'.URL.'Quotation_Entry/Attach_Quotation_To_Customer" ><i class="fa fa-link"></i>Attach Quotation To Customer</a>';
			}else{
				
			}
		?>
	</div>
	
	<div id="data_div">
	<label style="width:60px;">Search <font color="red">*</font> </label><input type="text" id="Search" placeholder="Company Name.." style="padding:6px;width:220px;">
	<input type="hidden" id="check_c_d_id">
<div>
		<label style="width:100px;">Quotation No.</label><input type="text" id="Quotation_No" placeholder="Quotation No.." style="width:100px;">
		<label style="width:50px;">Item/Des</label><input type="text" placeholder="Items & Description.." id="Items_nd_Description" style="width:230px;">
		<label style="width:40px;">For</label><select id="For" style="width:150px;">
					<option value="0">Select</option>
					<?php  
						foreach ($this->company_details as $value_c_d) {
							echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
						}
					?>
					</select>
		<a id="Find" style="margin-left:5px;margin-top:2px;color:#fff;font-size:18px;width:30px;" class="btn btn-blue">GO</a><br /><br />
		<input type="hidden" id="check_">

		
	</div>
		<table id="data_border" style="border-collapse: collapse">
			
			<thead>
				<tr>
					<?php  
						if($Email == 'admin@poonamelectricals.in'){
							$email_sms = '<td class="main_span" style="width:4%;">Send</td>';
						}else{
							$email_sms = '<td class="main_span" style="width:4%;">Send</td>';
						}
					?>
					<td class="main_span" style="width:30%;">Company Name</td><td class="main_span" style="width:8%;">Date</td><td class="main_span" style="width:8%;">Time</td><td class="main_span" style="width:5%;">Qt No</td><td class="main_span" style="width:3%;">For</td><td class="main_span" style="width:8%;">Made By</td><td class="main_span" style="width:8%;">Email</td><td class="main_span" style="width:18%;">Actions</td><?php echo $email_sms;?>
				</tr>
			</thead>

			<tbody id="Customer_Details_Data_Div_">
				<tr id="img_"><td><img src="<?php   echo $URL;?>public/images/loader_H.gif"></td></tr>
			</tbody>

		</table>

	</div>
	
</div>
<div class="pagination" id="pagination"></div>
<p id="legend2"></p>
<div class="holder"></div>


<?php  

}
else
{
echo '<h1 style="margin-left:60px;">You do not have rights to access this module</h1>';	
}
}
else
{
	$update_rights = 1;
	$create_rights = 1;
?>



<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Quotation_Entry" class="prese"><i class="fa fa-align-justify"></i>Quotation Details</a>
		 <?php  
		if($create_rights==1)
{
		?>
		<a href="<?php   echo URL;?>Quotation_Entry/Add_Quotation_" ><i class="fa fa-plus"></i>Quotation Entry</a>
		<?php  
}
		?>
  <?php  
		if($update_rights==1)
{
		?>
		<a><i class="fa fa-wrench"></i>Quotation Edit</a>
		<?php  
}
		?>
		
		<?php  
			if($Email == 'admin@poonamelectricals.in'){
				echo '<a href="'.URL.'Quotation_Entry/Attach_Quotation_To_Customer" ><i class="fa fa-link"></i>Attach Quotation To Customer</a>';
			}else{
				
			}
		?>
	</div>
	
	<div id="data_div">
	<label style="width:60px;">Search <font color="red">*</font> </label><input type="text" id="Search" placeholder="Company Name.." style="padding:6px;width:220px;">
	<input type="hidden" id="check_c_d_id">
<div>
		<label style="width:100px;">Quotation No.</label><input type="text" id="Quotation_No" placeholder="Quotation No.." style="width:100px;">
		<label style="width:50px;">Item/Des</label><input type="text" placeholder="Items & Description.." id="Items_nd_Description" style="width:230px;">
		<label style="width:40px;">For</label><select id="For" style="width:150px;">
					<option value="0">Select</option>
					<?php  
						foreach ($this->company_details as $value_c_d) {
							echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
						}
					?>
					</select>
		<a id="Find" style="margin-left:5px;margin-top:2px;color:#fff;font-size:18px;width:30px;" class="btn btn-blue">GO</a><br /><br />
		<input type="hidden" id="check_">

		
	</div>
		<table id="data_border" style="border-collapse: collapse">
			
			<thead>
				<tr>
					
					<td class="main_span" style="width:30%;">Company Name</td>
					<td class="main_span" style="width:8%;">Date</td>
					<td class="main_span" style="width:8%;">Time</td>
					<td class="main_span" style="width:5%;">Qt No</td>
					<td class="main_span" style="width:3%;">For</td>
					<td class="main_span" style="width:8%;">Made By</td>
					<td class="main_span" style="width:8%;">Email</td>
					<td class="main_span" style="width:18%;">Actions</td>
					<td class="main_span" style="width:4%;">Send</td>
				</tr>
			</thead>

			<tbody id="Customer_Details_Data_Div_">
				<tr id="img_"><td><img src="<?php   echo $URL;?>public/images/loader_H.gif"></td></tr>
			</tbody>

		</table>

	</div>
	
</div>
<div class="pagination" id="pagination"></div>
<p id="legend2"></p>
<div class="holder"></div>

<?php  
}
?>


<link href="<?php   echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
<script src="<?php   echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
<script src="<?php   echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
<link href="<?php   echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />

<script>
	
function fetch_all_data (page,id) {
  var eamil_v = $('#eamil_v').val();
  
  var x = 10;
  
  $('#Customer_Details_Data_Div_').html('');
  $('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');  

  $.getJSON(URL+"Quotation_Entry/Quotation_Details_Get/",{page:page,id:id},function (data) {
      console.log(data);
    $('#Customer_Details_Data_Div_').html('');
    $.each(data, function(i, item) {
		
		if(x>0){
			var Status = '<span id="email_span_'+data[i].q_s_id+'"></span>';
			
			if(data[i].follow_up == 0){
				var _follow_up_ = '<a href="'+URL+'Quotation_Entry/Quotation_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
			}else if(data[i].follow_up == 'done'){
				var _follow_up_ = '<a href="'+URL+'Quotation_Entry/Quotation_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-check-square-o" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: green;"></i></a>';
			}else{
				var _follow_up_ = '<a href="'+URL+'Quotation_Entry/Quotation_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
			}

			var print_ = '<span id="print_span_'+data[i].q_s_id+'"></span>';
			
						<?php  
		
		
		if($update_rights==1 && Session::get('role')==2)
          {

	?>
			
			$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:6%;">'+data[i].date_+'</td><td class="data_span" style="width:7%;">'+data[i].time_+'</td><td class="data_span" style="width:5%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:3%;">'+data[i].for_+'</td><td class="data_span" style="width:8%;">'+data[i].made_it+'</td><td class="data_span" style="width:8%;"><span id="email_data_'+data[i].q_s_id+'"></span></td><td class="data_span" style="padding-top:0px;width:8%;">'+_follow_up_+print_+'<a href="'+URL+'Quotation_Entry/Quotation_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> </td><td class="data_span" style="width:4%;">'+Status+'</td></tr>');
			
				<?php  
			
		  }elseif($update_rights==0 && Session::get('role')==2)
		  {
		  
		  ?>
		  	$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:6%;">'+data[i].date_+'</td><td class="data_span" style="width:7%;">'+data[i].time_+'</td><td class="data_span" style="width:5%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:3%;">'+data[i].for_+'</td><td class="data_span" style="width:8%;">'+data[i].made_it+'</td><td class="data_span" style="width:8%;"><span id="email_data_'+data[i].q_s_id+'"></span></td><td class="data_span" style="padding-top:0px;width:8%;">Cannot edit or delete</td><td class="data_span" style="width:4%;">No status</td></tr>');
		  
		  	  <?php  
		  
		  }elseif(Session::get('role')==1)
		  {
		  ?>
		  	$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:6%;">'+data[i].date_+'</td><td class="data_span" style="width:7%;">'+data[i].time_+'</td><td class="data_span" style="width:5%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:3%;">'+data[i].for_+'</td><td class="data_span" style="width:8%;">'+data[i].made_it+'</td><td class="data_span" style="width:8%;"><span id="email_data_'+data[i].q_s_id+'"></span></td><td class="data_span" style="padding-top:0px;width:8%;">'+_follow_up_+print_+'<a href="'+URL+'Quotation_Entry/Quotation_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a><a href="'+URL+'Quotation_Entry/Quotation_Delete/'+data[i].Code+'---'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a><a href="<?php   echo URL;?>Quotation_Entry/qt_to_inv/'+data[i].q_s_id+'">Convert Quotation to invoice</a> </td><td class="data_span" style="width:4%;">'+Status+'</td></tr>');
		  
		  <?php  
		  }
		  ?>
			if(data[i].emails_count == 1){
				var emails_one = data[i].emails.split('----');
				
				var Email_Status = data[i].Email_Status;
				$('#email_data_'+data[i].q_s_id).html(emails_one[0]);
				if(emails_one[3] == 'Edit'){
					var print_s = '<a href="'+URL+'Quotation_Entry/Quotation_Edit_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
				}else{
					var print_s = '<a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
				}
				$('#print_span_'+data[i].q_s_id).html(print_s);

	
					var Status_Send = '<a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:100%;color: #fbfbfb;"></i></a>';
				
				$('#email_span_'+data[i].q_s_id).html(Status_Send);
			}else{
				$('#print_span_'+data[i].q_s_id).html('<a id="check_print_" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #003049;width:14%;color: #fbfbfb;"></i></a>');
				$('#email_span_'+data[i].q_s_id).html('<a id="check_email_" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #7B5800;width:100%;color: #fbfbfb;"></i></a>');
				 var emails_ = data[i].emails.split('----');
				 
	             $('#email_data_'+data[i].q_s_id).html('<select id="select_email_'+data[i].q_s_id+'" onChange="check_whether_mail_sent_or not('+data[i].q_s_id+');"><option disabled selected value="">Select Email</option></select>');
	            for(var e = 0; e < emails_.length; e++){
	            	var e_v_d = emails_[e].split('----');
	               $('#select_email_'+data[i].q_s_id).append('<option value="'+emails_[e]+'">'+emails_[e]+'</option>');
	            }
                var Email_Status = data[i].Email_Status;
	            $('#select_email_'+data[i].q_s_id).change(function(){
	            	var _email_ = $(this).val();
	            	var emails_one = _email_.split('----');
					if(emails_one[3] == 'Edit'){
						var print_s = '<a href="'+URL+'Quotation_Entry/Quotation_Edit_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
					}else{
						var print_s = '<a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
					}
					$('#print_span_'+data[i].q_s_id).html(print_s);

					
						var Status_Send = '<a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:100%;color: #fbfbfb;"></i></a>';
					
					
					$('#email_span_'+data[i].q_s_id).html(Status_Send);
	            });

			}

		}else{
		   if(x>0){
			   	var Status = '<span id="email_span_'+data[i].q_s_id+'"></span>';
			
				if(data[i].follow_up == 0){
					var _follow_up_ = '<a href="'+URL+'Quotation_Entry/Quotation_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
				}else if(data[i].follow_up == 'done'){
					var _follow_up_ = '<a href="'+URL+'Quotation_Entry/Quotation_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-check-square-o" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: green;"></i></a>';
				}else{
					var _follow_up_ = '<a href="'+URL+'Quotation_Entry/Quotation_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
				}

				var print_ = '<span id="print_span_'+data[i].q_s_id+'"></span>';
				
								<?php  
		
		
		if($update_rights==1 && Session::get('role')==2)
          {

	?>
				
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:6%;">'+data[i].date_+'</td><td class="data_span" style="width:7%;">'+data[i].time_+'</td><td class="data_span" style="width:5%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:3%;">'+data[i].for_+'</td><td class="data_span" style="width:8%;">'+data[i].made_it+'</td><td class="data_span" style="width:8%;"><span id="email_data_'+data[i].q_s_id+'"></span></td><td class="data_span" style="padding-top:0px;width:8%;">'+_follow_up_+print_+'<a href="'+URL+'Quotation_Entry/Quotation_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a></td><td class="data_span" style="width:4%;">'+Status+'</td></tr>');
				
				
		<?php  
			
		  }elseif($update_rights==0 && Session::get('role')==2)
		  {
		  
		  ?>
		  
		  	$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:6%;">'+data[i].date_+'</td><td class="data_span" style="width:7%;">'+data[i].time_+'</td><td class="data_span" style="width:5%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:3%;">'+data[i].for_+'</td><td class="data_span" style="width:8%;">'+data[i].made_it+'</td><td class="data_span" style="width:8%;"><span id="email_data_'+data[i].q_s_id+'"></span></td><td class="data_span" style="padding-top:0px;width:8%;">Cannot edit or delete or print</td><td class="data_span" style="width:4%;">'+Status+'</td></tr>');
		  
		  
		  	  <?php  
		  
		  }elseif(Session::get('role')==1)
		  {
		  ?>
		  
		  
		  
		  	$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:6%;">'+data[i].date_+'</td><td class="data_span" style="width:7%;">'+data[i].time_+'</td><td class="data_span" style="width:5%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:3%;">'+data[i].for_+'</td><td class="data_span" style="width:8%;">'+data[i].made_it+'</td><td class="data_span" style="width:8%;"><span id="email_data_'+data[i].q_s_id+'"></span></td><td class="data_span" style="padding-top:0px;width:8%;">'+_follow_up_+print_+'<a href="'+URL+'Quotation_Entry/Quotation_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'Quotation_Entry/Quotation_Delete/'+data[i].Code+'---'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a><a href="<?php   echo URL;?>Quotation_Entry/qt_to_inv'+data[i].q_s_id+'">Convert Quotation to invoice</a></td><td class="data_span" style="width:4%;">'+Status+'</td></tr>');
		  
		  
		  
		  <?php  
		  }
		  ?>		
				
				
				if(data[i].emails_count == 1){
					var emails_one = data[i].emails.split('----');
					$('#email_data_'+data[i].q_s_id).html(emails_one[1]);
					if(emails_one[3] == 'Edit'){
						var print_s = '<a href="'+URL+'Quotation_Entry/Quotation_Edit_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
					}else{
						var print_s = '<a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
					}
					$('#print_span_'+data[i].q_s_id).html(print_s);

					if(emails_one[2] == 'Pending'){
						var Status_Send = '<b style="color:#CD6703;">Not Send</b>';
					}else if(emails_one[2] == 'Error'){
						var Status_Send = '<b style="color:red;">Error</b><a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:100%;color: #fbfbfb;"></i></a>';
					}else{
						var Status_Send = '<b style="color:green;">Sent</b>';
					}
					$('#email_span_'+data[i].q_s_id).html(Status_Send);
				}else{
					$('#print_span_'+data[i].q_s_id).html('<a id="check_print_" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #003049;width:14%;color: #fbfbfb;"></i></a>');
					$('#email_span_'+data[i].q_s_id).html('<a id="check_email_" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #7B5800;width:100%;color: #fbfbfb;"></i></a>');
					 var emails_ = data[i].emails.split('||||____');
		             $('#email_data_'+data[i].q_s_id).html('<select id="select_email_'+data[i].q_s_id+'"><option disabled selected value="">Select Email</option></select>');
		            for(var e = 0; e < emails_.length; e++){
		            	var e_v_d = emails_[e].split('----');
		               $('#select_email_'+data[i].q_s_id).append('<option value="'+emails_[e]+'">'+e_v_d[1]+'</option>');
		            }

		            $('#select_email_'+data[i].q_s_id).change(function(){
		            	var _email_ = $(this).val();
		            	var emails_one = _email_.split('----');
						if(emails_one[3] == 'Edit'){
							var print_s = '<a href="'+URL+'Quotation_Entry/Quotation_Edit_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
						}else{
							var print_s = '<a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
						}
						$('#print_span_'+data[i].q_s_id).html(print_s);

						if(emails_one[2] == 'Pending'){
							var Status_Send = '<b style="color:#CD6703;">Not Send</b>';
						}else if(emails_one[2] == 'Error'){
							var Status_Send = '<b style="color:red;">Error</b><a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:100%;color: #fbfbfb;"></i></a>';
						}else{
							var Status_Send = '<b style="color:green;">Sent</b>';
						}
						$('#email_span_'+data[i].q_s_id).html(Status_Send);
		            });

				}
			   }
	   }
	});

    pagination_buttons(data[0].lastpage,page);
    
  });
}

fetch_all_data(1,'');

function pagination_buttons (lastpage_id,page) {

  var pn=page; var lastPage = lastpage_id

  if(pn < 1) { pn = 1; } else if(pn > lastPage) { pn = lastPage; }
   
  var centerPages = ""; var sub1 = pn - 1; var sub2 = pn - 2; var add1 = pn + 1; var add2 = pn + 2;

  if (pn == 1) {

    centerPages += '<span onclick=pagination('+pn+') class="pagination_active">'+pn+'</span>';
    centerPages += '<span onclick=pagination('+add1+')>'+add1+'</span>';
  }
  else if (pn == lastPage) {
    centerPages += '<span onclick=pagination('+sub1+')>'+sub1+'</span>';
    centerPages += '<span onclick=pagination('+pn+') class="pagination_active">'+pn+'</span>';
  }
  else if (pn > 2 && pn < (lastPage - 1)) {
    centerPages += '<span onclick=pagination('+sub2+')>'+sub2+'</span>';
    centerPages += '<span onclick=pagination('+sub1+')>'+sub1+'</span>';
    centerPages += '<span onclick=pagination('+pn+') class="pagination_active">'+pn+'</span>';
    centerPages += '<span onclick=pagination('+add1+')>'+add1+'</span>';
    centerPages += '<span onclick=pagination('+add2+')>'+add2+'</span>';
  }
  else if (pn > 1 && pn < lastPage) {
    centerPages += '<span onclick=pagination('+sub1+')>'+sub1+'</span>';
    centerPages += '<span onclick=pagination('+pn+') class="pagination_active">'+pn+'</span>';
    centerPages += '<span onclick=pagination('+add1+')>'+add1+'</span>';
  }

  var paginationDisplay = "";

  if (lastPage != "1") {

    if (pn != 1) {

      previous = pn - 1;
      paginationDisplay +=  '<span onclick=pagination(1) class="p_back" style="border-right:1px solid #CCCCCC;"><img src="public/images/first.gif" /></span>';
      paginationDisplay +=  '<span onclick=pagination('+previous+') class="p_back" style="border-right:1px solid #CCCCCC;"><img src="public/images/back.gif" /></span>';
    }

    paginationDisplay += centerPages ;

    if (pn != lastPage) {

      nextPage = pn + 1;
      paginationDisplay +=  '<span onclick=pagination('+lastPage+') class="p_next"><img src="public/images/last.gif" /></span>';
      paginationDisplay +=  '<span onclick=pagination('+nextPage+') class="p_next"><img src="public/images/next.gif" /></span>';
    }
  }


  $('#pagination').html(paginationDisplay);
  
}

function pagination (page) {
  fetch_all_data(page,'');
}


</script>

