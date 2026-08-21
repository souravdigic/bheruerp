<div id="Dashbord_Msg">
	<?php   
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<?php    $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php    $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<?php   
	echo '<input type="hidden" value="'.$Email.'" id="admin_or_emp">';
?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php    echo URL;?>Quotation_Entry" class="prese"><i class="fa fa-align-justify"></i>Quotation Details</a>
		<a href="<?php    echo URL;?>Quotation_Entry/Add_Quotation_" ><i class="fa fa-plus"></i>Quotation Entry</a>
		<a><i class="fa fa-wrench"></i>Quotation Edit</a>
	</div>
	
	<div id="data_div">
	<label style="width:60px;">Search <font color="red">*</font> </label><input type="text" id="Search" placeholder="Name Or Made It Or Qt No.." style="padding:5px;width:200px;">
	

		<table id="data_border" style="border-collapse: collapse">
			
			<thead>
				<tr>
				<?php   
					if($Email == 'admin@bheru.in'){
						$email_sms = '<td class="main_span" style="width:5%;">EMAIL & SMS</td>';
					}else{
						$email_sms = '';
					}
				?>
					<td class="main_span" style="width:30%;">Company Name</td><td class="main_span" style="width:8%;">Date</td><td class="main_span" style="width:8%;">Time</td><td class="main_span" style="width:10%;">Qt No</td><td class="main_span" style="width:18%;">Actions</td><?php   echo $email_sms;?>
				</tr>
			</thead>

			<tbody id="Customer_Details_Data_Div_">
				<tr id="img_"><td><img src="<?php   echo URL;?>public/images/loader_H.gif"></td></tr>
			</tbody>

		</table>

	</div>
	
</div>

<p id="legend2"></p>
<div class="holder"></div>

<link href="<?php    echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
<script src="<?php    echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
<script src="<?php    echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
<link href="<?php    echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />
<script>
	$(document).ready(function () {
		$.getJSON(URL+"json/save_quotation_data.json",function (data) {
			$('#Customer_Details_Data_Div_').html('');

			$.each(data, function(i, item) {
				if($('#admin_or_emp').val() == 'admin@bheru.in'){
					if(data[i].Email_Status == 'Pending'){
						var Status = '<a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a>';
					}else{
						var Status = '<b style="color:green;">Sent</b>';
					}
					if(data[i].print_root == 'Edit'){
						var print_ = '<a href="'+URL+'Quotation_Entry/Quotation_Edit_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
					}else{
						var print_ = '<a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
					}
					$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+capitaliseFirstLetter(data[i].company_name)+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'<a href="'+URL+'Quotation_Entry/Quotation_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'Quotation_Entry/Quotation_Delete/'+data[i].Code+'---'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a></td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
				
				}else{
				   if(item.made_it.match($('#admin_or_emp').val())){
				   	// $('#Customer_Details_Data_Div_').append('<li>'+item.person_name+'</li>');
						$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+capitaliseFirstLetter(data[i].company_name)+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a> <a href="'+URL+'Quotation_Entry/Quotation_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a></td></tr>');
					
				   }
			   }
			});
			

			$("div.holder").jPages({
	            containerID: "Customer_Details_Data_Div_",
	            perPage: 5,
	            keyBrowse: true,
	            scrollBrowse: false,
	            animation: "flipInX",
	            callback: function (pages,items) {
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });
		});
	
	$('#Search').keyup(function(){
		var id = $(this).val(); 
		$.getJSON(URL+"json/save_quotation_data.json",function (data) {
		$('#Customer_Details_Data_Div_').html('');
			
			$.each(data, function(i, item) {
				if($('#admin_or_emp').val() == 'admin@bheru.in'){
					if(item.company_name.match(id) || item.quotation_number.match(id) || item.made_it.match(id)){
						if(data[i].Email_Status == 'Pending'){
							var Status = '<a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a>';
						}else{
							var Status = '<b style="color:green;">Sent</b>';
						}
						$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+capitaliseFirstLetter(data[i].company_name)+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a> <a href="'+URL+'Quotation_Entry/Quotation_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'Quotation_Entry/Quotation_Delete/'+data[i].Code+'---'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a></td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
					}
				}else{
				   if(item.made_it.match($('#admin_or_emp').val())){
					   if(item.company_name.match(id) || item.quotation_number.match(id) || item.made_it.match(id)){
					 	 	if(data[i].Email_Status == 'Pending'){
								var Status = '<a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a>';
							}else{
								var Status = '<b style="color:green;">Sent</b>';
							}
							$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+capitaliseFirstLetter(data[i].company_name)+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a> <a href="'+URL+'Quotation_Entry/Quotation_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a></td></tr>');
						
					   }
					}
			   }
			});
			
			$("div.holder").jPages({
	            containerID: "Customer_Details_Data_Div_",
	            perPage: 5,
	            keyBrowse: true,
	            scrollBrowse: false,
	            animation: "flipInX",
	            callback: function (pages,items) {
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });
		});
	});

	});
function capitaliseFirstLetter(string)
{
    return string.charAt(0).toUpperCase() + string.slice(1);
}
</script>