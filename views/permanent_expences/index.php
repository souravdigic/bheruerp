<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery-ui.js"></script>


<div id="Dashbord_Msg">
<?php   
$ac_type = Session::get('ac_type');

?>

	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage permanent_expences Entry </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<?php  
	echo '<input type="hidden" value="'.$Email.'" id="admin_or_emp">';
	
	echo '<input type="hidden" value="'.$ac_type.'" id="ac_type">';
?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>permanent_expences" class="prese"><i class="fa fa-align-justify"></i>permanent_expences Details</a>
		<a href="<?php   echo URL;?>permanent_expences/Add_permanent_expences_" ><i class="fa fa-plus"></i>permanent_expences Entry</a>
		<a><i class="fa fa-wrench"></i>permanent_expences Edit</a>
	
	</div>
	
	<div id="data_div">
	<label style="width:60px;">Search <font color="red">*</font> </label><input type="text" id="Search" placeholder="Expence Name.." style="padding:6px;width:220px;">
	<input type="hidden" id="check_c_d_id">
<div>
		<label style="width:100px;">permanent_expences No.</label><input type="text" id="permanent_expences_No" placeholder="permanent_expences No.." style="width:100px;">
		
		<label style="width:40px;">For</label><select id="For" style="width:150px;">
					<option value="">Select</option>
					<?php  
						foreach ($this->company_details as $value_c_d) {
							echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
						}
					?>
					</select>
		<input type="button" onClick="search_db()" style="margin-left:5px;margin-top:2px;color:#fff;font-size:18px;width:30px;" value="GO" class="btn btn-blue">
		<input type="hidden" id="check_">

		
	</div>
		<table id="data_border" style="border-collapse: collapse">
			
			<thead>
				<tr>
					<?php  
						if($Email == 'admin@bheru.in'){
							$email_sms = '<td class="main_span" style="width:4%;">Send</td>';
						}else{
							$email_sms = '<td class="main_span" style="width:4%;">Send</td>';
						}
					?>
					<td class="main_span" style="width:30%;">Name</td><td class="main_span" style="width:8%;">Date</td><td class="main_span" style="width:8%;">For</td><td class="main_span" style="width:18%;">Actions</td>
				</tr>
			</thead>

			<tbody id="Customer_Details_Data_Div_">
				<tr id="img_"><td><img src="<?php echo URL;?>public/images/loader_H.gif"></td></tr>
			</tbody>

		</table>

	</div>
	
</div>
<div class="pagination" id="pagination"></div>
<p id="legend2"></p>
<div class="holder"></div>

<link href="<?php   echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
<script src="<?php   echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
<script src="<?php   echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
<link href="<?php   echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />

<script>


function search_db()
		{
			
			$('#pagination').hide();
	  		var Search	= $('#Search').val();
	  		var permanent_expences_No	= $('#permanent_expences_No').val();
	 
	  		var For_	= $('#For').val();
	  	
	  			var values = '?com='+Search+'&exp_no='+permanent_expences_No+'&for='+For_;
	  
	  			qt_Details_Send(values);
	  			$('#data_border').slideDown();
	  		
		}



function check_whether_mail_sent_or_not(div_id)
{
	
	
	var ac_type =  $('#ac_type').val();
	var val =  $('#select_email_'+div_id).val();
	var val1 =  $('#select_email_'+div_id+' option:selected').text();
	
			 $.ajax({
		 url: URL+"check_whether_mail_sent_or_not.php", 
		 type:"POST",
		 data:{
			val:val 
		 },
		 success: function(data){
                     if(data == '1'){
                         var Status_Send = '<b style="color:green;">Sent</b>';
						}else {
							if(ac_type=="Admin")
							{
							var Status_Send = '<a href="'+URL+'permanent_expences/permanent_expences_Sent_Email_And_Sms/'+div_id+'||'+val1+'||'+val+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:100%;color: #fbfbfb;"></i></a>';
							}
							else
							{
							var Status_Send = '<b style="color:green;">Cannot Send mails</b>';	
								
							}
						}
						$('#email_span_'+div_id).html(Status_Send);
    }
	});
		
	
}

function check_whether_mail_sent_or_not1(email,email_idx,div_id)
{
		var ac_type =  $('#ac_type').val();
	var val =  email_idx;
	var val1 =  email;
	
			 $.ajax({
		 url: URL+"check_whether_mail_sent_or_not.php", 
		 type:"POST",
		 data:{
			val:val 
		 },
		 success: function(data){
                     if(data == '1'){
                         var Status_Send = '<b style="color:green;">Sent</b>';
						}else {
							if(ac_type=="Admin")
							{
							var Status_Send = '<a href="'+URL+'permanent_expences/permanent_expences_Sent_Email_And_Sms/'+div_id+'||'+val1+'||'+val+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:100%;color: #fbfbfb;"></i></a>';
							}
							else
							{
							var Status_Send = '<b style="color:green;">Cannot Send mails</b>';	
								
							}
							
						}
						$('#email_span_'+div_id).html(Status_Send);
    }
	});
		
	
}
	
function fetch_all_data(page,id) {
  var eamil_v = $('#eamil_v').val();
  
  $('#Customer_Details_Data_Div_').html('');
  $('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');  

  $.getJSON(URL+"permanent_expences/permanent_expences_Details_Get/",{page:page,id:id},function (data) {


    $('#Customer_Details_Data_Div_').html('');
    $.each(data, function(i, item) {
		if($('#admin_or_emp').val() == 'admin@bheru.in'){
			
	
				
				//$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].name+'</td><td class="data_span" style="width:6%;">'+data[i].date_+'</td><td class="data_span" style="width:6%;">'+data[i].for_+'</td><td></td></tr>');
	$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].name+'</td><td class="data_span" style="width:6%;">'+data[i].date_+'</td><td class="data_span" style="width:6%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'permanent_expences/permanent_expences_print/'+data[i].id+'" class="link_icon_sty"><i class="fa fa-file-pdf-o" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #0088cc;color: #fbfbfb;"></i></a><a href="'+URL+'permanent_expences/permanent_expences_Edit/'+data[i].id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'permanent_expences/permanent_expences_Delete/'+data[i].id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a><a href="'+URL+'permanent_expences/permanent_expences_Download/'+data[i].id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a></td></tr>');
			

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

<script>

function qt_Details_Scr(id){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"permanent_expences/Qt_No_Details_Get_/?qt="+id,function (data) {
		$('#Customer_Details_Data_Div_').html('');
			
			$.each(data, function(i, item) {
				if($('#admin_or_emp').val() == 'admin@bheru.in'){
			var Status = '<span id="email_span_'+data[i].q_s_id+'"></span>';
			
			if(data[i].follow_up == 0){
				var _follow_up_ = '<a href="'+URL+'permanent_expences/permanent_expences_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
			}else if(data[i].follow_up == 'done'){
				var _follow_up_ = '<a href="'+URL+'permanent_expences/permanent_expences_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-check-square-o" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: green;"></i></a>';
			}else{
				var _follow_up_ = '<a href="'+URL+'permanent_expences/permanent_expences_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
			}

			var print_ = '<span id="print_span_'+data[i].q_s_id+'"></span>';
			
			$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:6%;">'+data[i].date_+'</td><td class="data_span" style="width:7%;">'+data[i].time_+'</td><td class="data_span" style="width:5%;">'+data[i].permanent_expences_number+'</td><td class="data_span" style="width:3%;">'+data[i].for_+'</td><td class="data_span" style="width:8%;">'+data[i].made_it+'</td><td class="data_span" style="width:8%;"><span id="email_data_'+data[i].q_s_id+'"></span></td><td class="data_span" style="padding-top:0px;width:8%;">'+_follow_up_+print_+'<a href="'+URL+'permanent_expences/permanent_expences_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'permanent_expences/permanent_expences_Delete/'+data[i].Code+'---'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a></td><td class="data_span" style="width:4%;">'+Status+'</td></tr>');
			if(data[i].emails_count == 1){
							var emails_one = data[i].emails.split('----');
					var emailx = emails_one[0].split("||");
				$('#email_data_'+data[i].q_s_id).html(emailx[0]);
	if(emails_one[3] == 'Edit'){
					var print_s = '<a href="'+URL+'permanent_expences/permanent_expences_Edit_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
				}else{
					var print_s = '<a href="'+URL+'permanent_expences/permanent_expences_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
				}
				$('#print_span_'+data[i].q_s_id).html(print_s);
                check_whether_mail_sent_or_not1(emailx[0],emailx[1],data[i].q_s_id);
			}else{
				$('#print_span_'+data[i].q_s_id).html('<a id="check_print_" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #003049;width:14%;color: #fbfbfb;"></i></a>');
				$('#email_span_'+data[i].q_s_id).html('<a id="check_email_" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #7B5800;width:100%;color: #fbfbfb;"></i></a>');
				var emails_ = data[i].emails.split('||||____');
	             $('#email_data_'+data[i].q_s_id).html('<select id="select_email_'+data[i].q_s_id+'"><option disabled selected value="">Select Email</option></select>');
	            var e_v_d = data[i].emails.split('----');
				for(var e = 0; e < e_v_d.length; e++){
	            	
                      var emailx  = e_v_d[e].split("_");
	               $('#select_email_'+data[i].q_s_id).append('<option value="'+emailx[1]+'">'+emailx[0]+'</option>');


					}

	            $('#select_email_'+data[i].q_s_id).change(function(){
	            	check_whether_mail_sent_or_not(data[i].q_s_id);
					var _email_ = $(this).val();
	            	var emails_one = _email_.split('----');
					if(emails_one[3] == 'Edit'){
						var print_s = '<a href="'+URL+'permanent_expences/permanent_expences_Edit_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
					}else{
						var print_s = '<a href="'+URL+'permanent_expences/permanent_expences_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
					}
					$('#print_span_'+data[i].q_s_id).html(print_s);

					
	            });

			}

		}else{
				   if(item.made_it.match($('#admin_or_emp').val().replace('@deltongroup.in',''))){
					  
						 	var Status = '<span id="email_span_'+data[i].q_s_id+'"></span>';
			
				if(data[i].follow_up == 0){
					var _follow_up_ = '<a href="'+URL+'permanent_expences/permanent_expences_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
				}else if(data[i].follow_up == 'done'){
					var _follow_up_ = '<a href="'+URL+'permanent_expences/permanent_expences_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-check-square-o" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: green;"></i></a>';
				}else{
					var _follow_up_ = '<a href="'+URL+'permanent_expences/permanent_expences_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
				}

				var print_ = '<span id="print_span_'+data[i].q_s_id+'"></span>';
				
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:6%;">'+data[i].date_+'</td><td class="data_span" style="width:7%;">'+data[i].time_+'</td><td class="data_span" style="width:5%;">'+data[i].permanent_expences_number+'</td><td class="data_span" style="width:3%;">'+data[i].for_+'</td><td class="data_span" style="width:8%;">'+data[i].made_it+'</td><td class="data_span" style="width:8%;"><span id="email_data_'+data[i].q_s_id+'"></span></td><td class="data_span" style="padding-top:0px;width:8%;">'+_follow_up_+print_+'<a href="'+URL+'permanent_expences/permanent_expences_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'permanent_expences/permanent_expences_Delete/'+data[i].Code+'---'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a></td><td class="data_span" style="width:4%;">'+Status+'</td></tr>');
				if(data[i].emails_count == 1){
								var emails_one = data[i].emails.split('----');
					var emailx = emails_one[0].split("||");
				$('#email_data_'+data[i].q_s_id).html(emailx[0]);
	if(emails_one[3] == 'Edit'){
						var print_s = '<a href="'+URL+'permanent_expences/permanent_expences_Edit_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
					}else{
						var print_s = '<a href="'+URL+'permanent_expences/permanent_expences_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
					}
					$('#print_span_'+data[i].q_s_id).html(print_s);

					check_whether_mail_sent_or_not1(emailx[0],emailx[1],data[i].q_s_id);
				}else{
					$('#print_span_'+data[i].q_s_id).html('<a id="check_print_" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #003049;width:14%;color: #fbfbfb;"></i></a>');
					$('#email_span_'+data[i].q_s_id).html('<a id="check_email_" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #7B5800;width:100%;color: #fbfbfb;"></i></a>');
					 var emails_ = data[i].emails.split('||||____');
		             $('#email_data_'+data[i].q_s_id).html('<select id="select_email_'+data[i].q_s_id+'"><option disabled selected value="">Select Email</option></select>');
		            var e_v_d = data[i].emails.split('----');
				for(var e = 0; e < e_v_d.length; e++){
	            	
                      var emailx  = e_v_d[e].split("_");
	               $('#select_email_'+data[i].q_s_id).append('<option value="'+emailx[1]+'">'+emailx[0]+'</option>');


					}

		            $('#select_email_'+data[i].q_s_id).change(function(){
						check_whether_mail_sent_or_not(data[i].q_s_id);
		            	var _email_ = $(this).val();
		            	var emails_one = _email_.split('----');
						if(emails_one[3] == 'Edit'){
							var print_s = '<a href="'+URL+'permanent_expences/permanent_expences_Edit_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
						}else{
							var print_s = '<a href="'+URL+'permanent_expences/permanent_expences_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
						}
						$('#print_span_'+data[i].q_s_id).html(print_s);

						
		            });

				}
					}
			   }
			});
			
			$("div.holder").jPages({
	            containerID: "Customer_Details_Data_Div_",
	            perPage: 10,
	            keyBrowse: true,
	            scrollBrowse: false,
	            animation: "flipInX",
	            callback: function (pages,items) {
	            	if(items.count == 0){
	            		$('#Customer_Details_Data_Div_').html('<tr><td style="color:red;">Data Not Found..?</td></tr>');
	            	}
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });
	});
}

	
		
	



	$(document).ready(function () {
		
		/*$('#Search').autocomplete({
       source: URL+"permanent_expences/Get_Customer/",
        minLength: 1,
        focus: function(event, ui) {
          
        }

      });*/
		
$('#Items_nd_Description').autocomplete({
		    source: URL+"permanent_expences/Get_Item_Info/",
		    minLength: 1,
focus: function(event, ui) {
	        	$('#permanent_expences_No').val('');
	         
	        }
		});
		
		
		
	


	  
$(document).on('keyup','#permanent_expences_No', function(){
				$('#Items_nd_Description').val('');
				$("select#For").val('0');
$('#Search').val('');		
		});
		$('#Search,#permanent_expences_No,#Items_nd_Description').keyup(function(){
			$('#check_').val('1');
		});
		
		
	
	
 		
$(document).on('change','#For',function(){
			$('#permanent_expences_No').val('');
$('#check_').val('1');
		});
$('#permanent_expences_No').keyup(function(){
				$('#Items_nd_Description').val('');
				
		});
});

	function qt_Details_Send(values)
	{
		
		$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
		$('#Customer_Details_Data_Div_').html('');
		
$.getJSON(URL+"permanent_expences/qt_Details_Get_/"+values,function (data) {
//alert(data);

$.each(data, function(i, item) {
				if($('#admin_or_emp').val() == 'admin@bheru.in'){
			//$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].name+'</td><td class="data_span" style="width:6%;">'+data[i].date_+'</td><td class="data_span" style="width:6%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+_follow_up_+print_+'<a href="'+URL+'permanent_expences/permanent_expences_Edit/'+data[i].id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'permanent_expences/permanent_expences_Download/'+data[i].id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a><a href="'+URL+'permanent_expences/permanent_expences_Download/'+data[i].id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a></td></tr>');
	$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].name+'</td><td class="data_span" style="width:6%;">'+data[i].date_+'</td><td class="data_span" style="width:6%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'permanent_expences/permanent_expences_print/'+data[i].id+'" class="link_icon_sty"><i class="fa fa-file-pdf-o" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #0088cc;color: #fbfbfb;"></i></a><a href="'+URL+'permanent_expences/permanent_expences_Edit/'+data[i].id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'permanent_expences/permanent_expences_Delete/'+data[i].id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a><a href="'+URL+'permanent_expences/permanent_expences_Download/'+data[i].id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a></td></tr>');

}

});
$("div.holder").jPages({
	            containerID: "Customer_Details_Data_Div_",
	            perPage: 10,
	            keyBrowse: true,
	            scrollBrowse: false,
	            animation: "flipInX",
	            callback: function (pages,items) {
	            	
	            	if(items.count<1 ){
	            		$('#Customer_Details_Data_Div_').html('<tr><td style="color:red;">Data Not Found..?</td></tr>');
	            	}
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });
});



	}
function qt_Details_Send1(values){
	
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"permanent_expences/qt_Details_Get_/"+values,function (data) {
		$('#Customer_Details_Data_Div_').html('');
			
			$.each(data, function(i, item) {
				if($('#admin_or_emp').val() == 'admin@bheru.in'){
			var Status = '<span id="email_span_'+data[i].q_s_id+'"></span>';
			
			if(data[i].follow_up == 0){
				var _follow_up_ = '<a href="'+URL+'permanent_expences/permanent_expences_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
			}else if(data[i].follow_up == 'done'){
				var _follow_up_ = '<a href="'+URL+'permanent_expences/permanent_expences_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-check-square-o" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: green;"></i></a>';
			}else{
				var _follow_up_ = '<a href="'+URL+'permanent_expences/permanent_expences_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
			}

			var print_ = '<span id="print_span_'+data[i].q_s_id+'"></span>';
			
			$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:6%;">'+data[i].date_+'</td><td class="data_span" style="width:7%;">'+data[i].time_+'</td><td class="data_span" style="width:5%;">'+data[i].permanent_expences_number+'</td><td class="data_span" style="width:3%;">'+data[i].for_+'</td><td class="data_span" style="width:8%;">'+data[i].made_it+'</td><td class="data_span" style="width:8%;"><span id="email_data_'+data[i].q_s_id+'"></span></td><td class="data_span" style="padding-top:0px;width:8%;">'+_follow_up_+print_+'<a href="'+URL+'permanent_expences/permanent_expences_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'permanent_expences/permanent_expences_Delete/'+data[i].Code+'---'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a></td><td class="data_span" style="width:4%;">'+Status+'</td></tr>');
			if(data[i].emails_count == 1){
							var emails_one = data[i].emails.split('----');
					var emailx = emails_one[0].split("||");
				$('#email_data_'+data[i].q_s_id).html(emailx[0]);
	if(emails_one[3] == 'Edit'){
					var print_s = '<a href="'+URL+'permanent_expences/permanent_expences_Edit_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
				}else{
					var print_s = '<a href="'+URL+'permanent_expences/permanent_expences_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
				}
				$('#print_span_'+data[i].q_s_id).html(print_s);

check_whether_mail_sent_or_not1(emailx[0],emailx[1],data[i].q_s_id);				
				}else{
				$('#print_span_'+data[i].q_s_id).html('<a id="check_print_" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #003049;width:14%;color: #fbfbfb;"></i></a>');
				$('#email_span_'+data[i].q_s_id).html('<a id="check_email_" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #7B5800;width:100%;color: #fbfbfb;"></i></a>');
				var emails_ = data[i].emails.split('||||____');
	             $('#email_data_'+data[i].q_s_id).html('<select id="select_email_'+data[i].q_s_id+'"><option disabled selected value="">Select Email</option></select>');
	            var e_v_d = data[i].emails.split('----');
				for(var e = 0; e < e_v_d.length; e++){
	            	
                      var emailx  = e_v_d[e].split("_");
	               $('#select_email_'+data[i].q_s_id).append('<option value="'+emailx[1]+'">'+emailx[0]+'</option>');


					}

	            $('#select_email_'+data[i].q_s_id).change(function(){
					check_whether_mail_sent_or_not(data[i].q_s_id);
	            	var _email_ = $(this).val();
	            	var emails_one = _email_.split('----');
					if(emails_one[3] == 'Edit'){
						var print_s = '<a href="'+URL+'permanent_expences/permanent_expences_Edit_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
					}else{
						var print_s = '<a href="'+URL+'permanent_expences/permanent_expences_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
					}
					$('#print_span_'+data[i].q_s_id).html(print_s);

					
	            });

			}

		}else{
				   if(item.made_it.match($('#admin_or_emp').val().replace('@deltongroup.in',''))){
					  
						 	var Status = '<span id="email_span_'+data[i].q_s_id+'"></span>';
			
				if(data[i].follow_up == 0){
					var _follow_up_ = '<a href="'+URL+'permanent_expences/permanent_expences_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
				}else if(data[i].follow_up == 'done'){
					var _follow_up_ = '<a href="'+URL+'permanent_expences/permanent_expences_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-check-square-o" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: green;"></i></a>';
				}else{
					var _follow_up_ = '<a href="'+URL+'permanent_expences/permanent_expences_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
				}

				var print_ = '<span id="print_span_'+data[i].q_s_id+'"></span>';
				
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:6%;">'+data[i].date_+'</td><td class="data_span" style="width:7%;">'+data[i].time_+'</td><td class="data_span" style="width:5%;">'+data[i].permanent_expences_number+'</td><td class="data_span" style="width:3%;">'+data[i].for_+'</td><td class="data_span" style="width:8%;">'+data[i].made_it+'</td><td class="data_span" style="width:8%;"><span id="email_data_'+data[i].q_s_id+'"></span></td><td class="data_span" style="padding-top:0px;width:8%;">'+_follow_up_+print_+'<a href="'+URL+'permanent_expences/permanent_expences_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'permanent_expences/permanent_expences_Delete/'+data[i].Code+'---'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a></td><td class="data_span" style="width:4%;">'+Status+'</td></tr>');
				if(data[i].emails_count == 1){
								var emails_one = data[i].emails.split('----');
					var emailx = emails_one[0].split("||");
				$('#email_data_'+data[i].q_s_id).html(emailx[0]);
	if(emails_one[3] == 'Edit'){
						var print_s = '<a href="'+URL+'permanent_expences/permanent_expences_Edit_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
					}else{
						var print_s = '<a href="'+URL+'permanent_expences/permanent_expences_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
					}
					$('#print_span_'+data[i].q_s_id).html(print_s);

					check_whether_mail_sent_or_not1(emailx[0],emailx[1],data[i].q_s_id);
				}else{
					$('#print_span_'+data[i].q_s_id).html('<a id="check_print_" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #003049;width:14%;color: #fbfbfb;"></i></a>');
					$('#email_span_'+data[i].q_s_id).html('<a id="check_email_" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #7B5800;width:100%;color: #fbfbfb;"></i></a>');
					 var emails_ = data[i].emails.split('||||____');
		             $('#email_data_'+data[i].q_s_id).html('<select id="select_email_'+data[i].q_s_id+'"><option disabled selected value="">Select Email</option></select>');
		            var e_v_d = data[i].emails.split('----');
				for(var e = 0; e < e_v_d.length; e++){
	            	
                      var emailx  = e_v_d[e].split("_");
	               $('#select_email_'+data[i].q_s_id).append('<option value="'+emailx[1]+'">'+emailx[0]+'</option>');


					}
		            $('#select_email_'+data[i].q_s_id).change(function(){
						check_whether_mail_sent_or_not(data[i].q_s_id);
		            	var _email_ = $(this).val();
		            	var emails_one = _email_.split('----');
						if(emails_one[3] == 'Edit'){
							var print_s = '<a href="'+URL+'permanent_expences/permanent_expences_Edit_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
						}else{
							var print_s = '<a href="'+URL+'permanent_expences/permanent_expences_Print/'+data[i].q_s_id+'.'+emails_one[0]+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
						}
						$('#print_span_'+data[i].q_s_id).html(print_s);

						
		            });

				}
					}
			   }
			});
			
			$("div.holder").jPages({
	            containerID: "Customer_Details_Data_Div_",
	            perPage: 10,
	            keyBrowse: true,
	            scrollBrowse: false,
	            animation: "flipInX",
	            callback: function (pages,items) {
	            	if(items.count == 0){
	            		$('#Customer_Details_Data_Div_').html('<tr><td style="color:red;">Data Not Found..?</td></tr>');
	            	}
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });
	});
}



function Customer_Details_Scr(id){
	$.getJSON(URL+"json/save_permanent_expences_data.json",function (data) {
		$('#Customer_Details_Data_Div_').html('');
			
			$.each(data, function(i, item) {
				if($('#admin_or_emp').val() == 'admin@bheru.in'){
					if(item.company_name.match(id)){
						if(data[i].Email_Status == 'Pending'){
							var Status = '<a href="'+URL+'permanent_expences/permanent_expences_Sent_Email_And_Sms/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;width:100%;"></i></a>';
						}else{
							var Status = '<b style="color:green;">Sent</b>';
						}
						if(data[i].follow_up == 0){
								var _follow_up_ = '<a href="'+URL+'permanent_expences/permanent_expences_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
							}else if(data[i].follow_up == 'done'){
								var _follow_up_ = '<a href="'+URL+'permanent_expences/permanent_expences_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-check-square-o" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: green;"></i></a>';
							}else{
								var _follow_up_ = '<a href="'+URL+'permanent_expences/permanent_expences_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
							}
						$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].permanent_expences_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span">'+data[i].made_it+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+_follow_up_+'<a href="'+URL+'permanent_expences/permanent_expences_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a> <a href="'+URL+'permanent_expences/permanent_expences_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'permanent_expences/permanent_expences_Delete/'+data[i].Code+'---'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a></td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
					}
				}else{
				   if(item.made_it.match($('#admin_or_emp').val().replace('@deltongroup.in',''))){
					   if(item.company_name.match(id)){
						 	if(data[i].Email_Status == 'Pending'){
								var Status = '<b style="color:#D8AB38;">Not Send</b>';
							}else if(data[i].Email_Status == 'Error'){
								var Status = '<b style="color:red;">Error</b>';
							}else{
								var Status = '<b style="color:green;">Sent</b>';
							}
							if(data[i].follow_up == 0){
								var _follow_up_ = '<a href="'+URL+'permanent_expences/permanent_expences_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
							}else if(data[i].follow_up == 'done'){
								var _follow_up_ = '<a href="'+URL+'permanent_expences/permanent_expences_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-check-square-o" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: green;"></i></a>';
							}else{
								var _follow_up_ = '<a href="'+URL+'permanent_expences/permanent_expences_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
							}
							$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].permanent_expences_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span">'+data[i].made_it+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+_follow_up_+'<a href="'+URL+'permanent_expences/permanent_expences_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a><a href="'+URL+'permanent_expences/permanent_expences_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a></td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
					   }	
					}
			   }
			});
			
			$("div.holder").jPages({
	            containerID: "Customer_Details_Data_Div_",
	            perPage: 10,
	            keyBrowse: true,
	            scrollBrowse: false,
	            animation: "flipInX",
	            callback: function (pages,items) {
	            	if(items.count == 0){
	            		$('#Customer_Details_Data_Div_').html('<tr><td style="color:red;">Data Not Found..?</td></tr>');
	            	}
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });
		});
}
function getData(url) {
    var data;
    $.ajax({
        async: false, //thats the trick
         url: URL+"json/save_customer_details.json",
        dataType: 'json',
        success: function(response){
           data = response;
        }
    });
    return data;
}
function capitaliseFirstLetter(string)
{
    return string.charAt(0).toUpperCase() + string.slice(1);
}






</script>