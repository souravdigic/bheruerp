<script type="text/javascript" src="<?php   echo URL;?>views/Assignment/js/default.js"></script>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<input type="hidden" id="admin_or_emp" value="<?php echo $Email;?>">
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Assignment" class="prese"><i class="fa fa-location-arrow"></i>Quotation Assignment</a>
	</div>
	<div id="data_div">
	<div style="float:left;">
		<label>Made By <font color="red">*</font></label>
		<select id="Select_Employee">
			<option value="" disabled selected>Employee</option>
		<?php  
			foreach ($this->Employee_Select as $key => $value) {
				echo '<option value="'.$value['login_email'].'">'.$value['first_name'].'</option>';
			}
		?>
		</select><br/><br/>
		<span id="date_asin" style="display:none;"><label style="width:38px;">From :</label><input type="text" name="start_date" id="start_date" style="width:90px;">	<label style="width:22px;">To :</label><input type="text" name="end_date" id="end_date" style="width:90px;">
		<a id="Go_" style="margin-left:5px;margin-top:0px;color:#fff;font-size:18px;width:6%;" class="btn btn-blue">GO</a> <a id="Go_Assign" style="display:none;margin-left:0px;margin-top:0px;color:#fff;font-size:18px;background-color: #FF2D2D;border-color: #A60101;-webkit-box-shadow: 0 0 5px #FF9191 inset;-moz-box-shadow: 0 0 5px #FF9191 inset;box-shadow: 0 0 5px #FF9191 inset;" class="btn btn-blue">Assign</a>

		</span>
		</div>
		<div style="float:left;">
		<label>Assign To <font color="red">*</font></label>
		<select id="Assign_To_Employee">
			<option value="" disabled selected>Employee</option>
		<?php  
			foreach ($this->Employee_Select as $key => $value) {
				echo '<option value="'.$value['login_email'].'">'.$value['first_name'].'</option>';
			}
		?>
		</select>
		</div>
		<div>
			<label style="width:100px;">Quotation No.</label><input type="text" id="Quotation_No" style="width:100px;">
			<a id="Find" style="margin-left:5px;margin-top:0px;color:#fff;font-size:18px;width:4%;" class="btn btn-blue">Find</a>
		</div>
		<br/><br/>

		<table id="data_border" style="display:none;border-collapse: collapse">
			<thead>
				<tr>
					<td class="main_span" style="width:30%;">Company Name</td><td class="main_span" style="width:8%;">Date</td><td class="main_span" style="width:8%;">Time</td><td class="main_span" style="width:10%;">Qt No</td><td class="main_span" style="width:10%;">For</td><td class="main_span" style="width:8%;">Actions</td><td class="main_span" style="width:8%;">Send</td><td class="main_span" style="width:5%;">Assign</td><td class="main_span" style="width:8%;">Made By</td>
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

$(document).ready(function () {


    $("#start_date").datepicker({
    	dateFormat: 'yy-mm-dd',
        numberOfMonths: 2,
        onSelect: function(selected) {
          $("#end_date").datepicker("option","minDate", selected)
        }
    });
    $("#end_date").datepicker({ 
    	dateFormat: 'yy-mm-dd',
        numberOfMonths: 2,
        onSelect: function(selected) {
           $("#start_date").datepicker("option","maxDate", selected)
        }
    }); 

	$( "#start_date" ).datepicker({ dateFormat: 'dd-mm-yy'}).datepicker("setDate", new Date());
    $( "#end_date" ).datepicker({ dateFormat: 'dd-mm-yy'}).datepicker("setDate", new Date());
    
        
});

	$(document).ready(function () {
		
		$(document).on('click','#Find',function(){
			var Quotation_No = $('#Quotation_No').val();
			if(Quotation_No == '' || Quotation_No == null){
				alert('Quotation No Can Not Be Empty..');
				return false;
			}else{
				Customer_Details_Scr(Quotation_No);
				$('#data_border').slideDown();
			}
		});

	});

function Customer_Details_Scr(id){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"json/save_quotation_data.json", function (data) {
		$('#Customer_Details_Data_Div_').html('');
		//$('#data_border').slideDown();
			$.each(data, function(i, item) {
				if(item.quotation_number.match(id)){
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
		    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td><td style="border-left:1px solid #b5b7c3;border-bottom:1px solid #b5b7c3;"><a id="assign_to" class="assign_to_'+data[i].q_s_id+'" rel="'+data[i].q_s_id+'"><i id="check_and_uncheck_'+data[i].q_s_id+'" class="fa fa-square-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 20px;width:34%;font-size:20px;cursor: pointer;color: #555;"></i></a></td><td class="data_span" style="width:10%;">'+data[i].made_it+'</td></tr>');
					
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
    var data_;
    $.ajax({
    	 type: "GET",
        async: false, //thats the trick
        url: URL+"json/save_customer_details.json",
        dataType: 'json',
        data: {limit: 3}, 
        success: function(data){
        	
           data_ = data;

        }
    });
    return data_;
}
function capitaliseFirstLetter(string)
{
    return string.charAt(0).toUpperCase() + string.slice(1);
}
</script>