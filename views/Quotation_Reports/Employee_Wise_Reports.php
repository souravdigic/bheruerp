<script type="text/javascript" src="<?php   echo URL;?>views/Quotation_Reports/js/default.js"></script>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage Employee Wise Reports </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Quotation_Reports/Employee_Wise_Reports" class="prese"><i class="fa fa-users"></i>Individual Employee Reports</a>
		<a href="<?php   echo URL;?>Quotation_Reports/Employee_Days_Wise_Reports"><i class="fa fa-dedent"></i>Employee Days Wise Reports</a>
		<a href="<?php   echo URL;?>Quotation_Reports/Employee_Month_Wise_Reports"><i class="fa fa-calendar"></i>Employee Month Wise Reports</a>
		<a href="<?php   echo URL;?>Quotation_Reports/Employee_Customer_Wise_Reports"><i class="fa fa-user"></i>Employee Customer Wise Reports</a>
		
	</div>
	<div id="data_div">
	<label>Select <font color="red">*</font></label>
		<select id="Select_Employee">
			<option value="" disabled selected>Employee</option>
		<?php  
			foreach ($this->Employees_Display as $key => $value) {
				echo '<option value="'.$value['login_email'].'">'.$value['first_name'].'</option>';
			}
		?>
		</select>
		<br/><br/>
		<table id="data_border" style="display:none;border-collapse: collapse">
			<thead>
				<tr>
					<td class="main_span" style="width:30%;">Company Name</td><td class="main_span" style="width:8%;">Date</td><td class="main_span" style="width:8%;">Time</td><td class="main_span" style="width:10%;">Qt No</td><td class="main_span" style="width:10%;">For</td><td class="main_span" style="width:8%;">Actions</td><td class="main_span" style="width:8%;">Email</td>
				</tr>
			</thead>
			<tbody id="Customer_Details_Data_Div_">
				<tr id="img_"><td><img src="<?php echo URL;?>public/images/loader_H.gif"></td></tr>
			</tbody>

		
		</table>

	</div>
	
</div>

<p id="legend2"></p>
<div class="holder"></div>

<link href="<?php   echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
<script src="<?php   echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
<script src="<?php   echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
<link href="<?php   echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />


<script>
	$(document).ready(function() {
	$('#Select_Employee').change(function(){
		if($(this).val() == '' || $(this).val() == null){
			alert('Select Employee..?');
			return false;
		}else{
			$('#data_border').slideDown();
			employee_wise($(this).val());
		}
	});

});

function employee_wise(value_){
    $.getJSON(URL+"Quotation_Reports/data_display_employee_wise?value_="+value_,function(data){
    	$('#Customer_Details_Data_Div_').html('');
    	$.each(data, function(i, item) {
    		if(data[i].Email_Status == 'Pending'){
				var Status = '<a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:40%;color: #fbfbfb;"></i></a>';
			}else if(data[i].Email_Status == 'Error'){
				var Status = '<b style="color:red;">Error</b><a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:40%;color: #fbfbfb;"></i></a>';
			}else{
				var Status = '<b style="color:green;">Sent</b>';
			}
    		if(data[i].print_root == 'Edit'){
				var print_ = '<a href="'+URL+'Quotation_Entry/Quotation_Edit_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:34%;color: #fbfbfb;"></i></a>';
			}else{
				var print_ = '<a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:34%;color: #fbfbfb;"></i></a>';
			}
    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
    	});
		$("div.holder").jPages({
	        containerID: "Customer_Details_Data_Div_",
	        perPage: 10,
	        keyBrowse: true,
	        scrollBrowse: false,
	        animation: "pulse",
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

</script>