<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery-ui.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>views/Quotation_Entry/js/default.js"></script>


<script type="text/javascript" src="<?php   echo URL;?>views/Quotation_Entry/js/jquery.fileuploadmulti.min_.js"></script>

<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<link href="<?php   echo URL;?>views/Quotation_Entry/css/uploadfilemulti.css" rel="stylesheet" type="text/css" />

<div id="Dashbord_Msg">
	<?php  
		
		echo '<h3><i class="fa fa-info-circle"></i>Manage Catlog Send To Customer </h3>';
	?>
</div>

<style type="text/css">
	br{
		clear: both;
	}
	#lb-back {
		display: inline-block;
		background-color: #ccc;
		position: fixed;
		top: 0%;
		left: 0%;
		width: 100%;
		height: 100%;
		z-index: 999;
		-moz-opacity: 0.5;
		opacity: .50;
		filter: alpha(opacity=50);
	}
	.s-t-t {
		display: inline-block;
		width: 900px;
	 	margin: 0px auto;
		border: 0px solid #000;
		background-color: #ccc;
		overflow: hidden;
	}

.s-t-t-hold {
  background-color: #fff;
 /* width: 500px;
  height: 300px;*/
  position: absolute;
  top: 80%;
  left: 30%;
  margin: 0px auto;
  width: 500px;
  
  padding: 0px;
  border: 10px solid #555555;
  background-color: white;
  z-index:1002;
  overflow: auto;
  -webkit-box-shadow: 0px 0px 10px #444;
     -moz-box-shadow: 0px 0px 10px #444;
          box-shadow: 0px 0px 10px #444;
}
</style>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="lb-back" style="display: none;"></div>
<div class="s-t-t" style="display: none;">
	<div class="s-t-t-hold">
	<br/>
	<div id="How_Many_Members_Div">
	<form>
		<label>How Many Members : </label><input type="text" id="How_Many_Members" name="How_Many_Members"> <a id="Add_Fildes" style="margin-left:10px;margin-top:3px;">Add</a>
		<div id="text_boxs_appends_div"></div><br/>
		<a class="Cancel" id="Cancel_email_form">Cancel</a><a id="save_email_data_" class="Save">Save</a>
	</form>
	</div>
	<br/>
	</div>
</div>

<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Catlogs"><i class="fa fa-align-justify"></i>Catlogs Details</a>
		<a href="<?php   echo URL;?>Catlogs/Catlogs_Add"><i class="fa fa-plus"></i>Catlogs Add</a>
		<a href="<?php   echo URL;?>Catlogs/Catlog_Send_To_Customer" class="prese"><i class="fa fa-user"></i>To Customer</a>
		<a href="<?php   echo URL;?>Catlogs/Catlog_Send_To_Supplier"><i class="fa fa-truck"></i>To Supplier</a>
	</div>
	<div id="data_div">
	<form action="<?php   echo URL;?>Catlogs/Catlogs_Save" method="POST" enctype="multipart/form-data">
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<label for="Name_Mobile">Company Name <font color="red">*</font> </label><input type="text" id="Name_Mobile" name="Name_Mobile">
			<div class="ui-widget" id="data_display">
			</div>
			<br/><br/>
		</div>
		<br/>
		
		<h3>Customer Details</h3>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
				
				<div style="float:left;width:50%;"><br/>
					<label>Company Name </label><input type="text" name="Company_Name" id="Company_Name" placeholder="Company Name"><br/>
					<label>Customer Name <font color="red">*</font> </label><input type="text" name="Customer_Name" id="Customer_Name" placeholder="Customer Name"><br/>
					<label>Area / Location <font color="red">*</font> </label><input type="text" name="Area_Location" id="Area_Location" placeholder="Area / Location"><br/>
				</div>
				
				<div style="float:left;width:50%;"><br/>
				
					<label>Department Name </label><input type="text" name="Department_Name" id="Department_Name" placeholder="Department Name"><br/>
					
					<label>Address <font color="red">*</font> </label><textarea name="Address" id="Address" placeholder="Address"></textarea><br/>
					<input type="hidden" id="c_d_id" name="c_d_id">
				</div>

				<div style="float:left;width:50%;">
					
					
					<label>Country <font color="red">*</font> </label><span id="Country_Span"><select id="Country" name="Country"><option value="India">India</option></select></span><br/>
					<label>State <font color="red">*</font> </label><span id="State_Span"><select id="State" name="State"><option value="">State</option></select></span><br/>
					<label>City <font color="red">*</font> </label><span id="City_Span"><select id="City" name="City"><option value="">City</option></select></span><br/>
					
				</div>

				<div style="float:left;width:50%;">
					<label>Mobile Number <font color="red">*</font> </label><input type="text" name="Mobile_Number" id="Mobile_Number" placeholder="Mobile Number"><br/>
					<label>Email <font color="red">*</font> </label><input type="email" name="Email" id="Email" placeholder="Email"><br/>
					
				</div>
					<div style="float:left;width:50%;">
					<label>Add Emails <font color="red">*</font> </label><a id="Add_Emails">Add</a><br/>
					<div id="Add_Emails_Display_Div"></div>
					
				</div>

		</div>
		<h3>Catlog File</h3>
		<label>Search Catlog File <font color="red">*</font> </label><input type="text" id="Search_Catlog_File" style="border:1px solid red;" placeholder="Search Catlog File..">
		<div id="Catlog_Files"></div><br style="clear: both;"/>
		<div id="Catlog_Files_Align"></div>
		<br style="clear: both;"/>
		<div id="data_border" style="border-top: 0px solid #CDCDCD;padding:0.1%;border-bottom: 0px solid #CDCDCD;">
				<div style="float:left;width:50%;">
					<label>Email Subject Text <font color="red">*</font> </label><textarea name="Email_Subject_Text" id="Email_Subject_Text" placeholder="Email Subject Text" required></textarea><br/>
				</div>
				
				<input type="hidden" value="<?php   echo rand(0,91020999);?>" id="rad_code" name="rad_code"> 
		</div>
		<div id="data_border" style="border-top: 0px solid #CDCDCD;padding:0.1%;border-bottom: 0px solid #CDCDCD;">
				<div style="float:left;width:50%;">

					<label>Email Body Text <font color="red">*</font> </label><textarea name="Quotation_Start_Text" id="Quotation_Start_Text" placeholder="Email body text"></textarea><br/>
				</div>
		</div>
		<label></label><input type="submit" value="Send" style="width:15%;color:#fff;" id="Save_" class="btn btn-blue btn-block">
		<br style="clear: both;"/>

		
		</form>
		</div>
	</div>
	
</div>

<script type="text/javascript">
	$(function() {

		$('#Search_Catlog_File').autocomplete({
	        source: URL+"Catlogs/Search_Catlog_File_/",
	        minLength: 1,
	        focus: function(event, ui) {
	          	$('#Catlog_Files').html('<a href="'+URL+'uploads/'+ui.item.catlog_name+'" target="_blank">'+ui.item.catlog_name+'</a> <a style="cursor: pointer;" id="add_catlog" rel="'+ui.item.c_f_id+'---'+ui.item.catlog_name+'---'+$('#rad_code').val()+'">Add</a>');
	        }
      	});

      	$(document).on('click','#add_catlog',function(){
      		var r = confirm("Are you sure you want to save!");
	     	if (r == true) {
      			//alert($(this).attr('rel'));
      			$.getJSON(URL+"Catlogs/Catlogs_File_Data_Insert/?data="+$(this).attr('rel'), function (data) {
					$('#Catlog_Files_Align').html('');
					$.each(data, function(i, itam){
						$('#Catlog_Files_Align').append('<span id="span_catlog_'+data[i].catlog_id+'">'+data[i].catlog_name+'</span> <a id="delete_catlog_'+data[i].catlog_id+'" class="del_cat" rel="'+data[i].catlog_id+'" style="cursor: pointer;color:red;">Delete</a><br/>');
					});
				});
	     	}else{
	     		return false;
	     	}
      	});


      	$(document).on('click','.del_cat',function(){
var rel=$(this).attr('rel');
alert(rel);
var anchor_id="#delete_catlog_"+rel;
var span_id="#span_catlog_"+rel;

$(anchor_id).hide();
$(span_id).hide();

$.getJSON(URL+"Catlogs/Catlogs_File_Data_delete/?data="+rel, function (data) {


	});

      	});



		$("#Name_Mobile").autocomplete({
        source: URL+"Quotation_Entry/Get_Customer/",
        minLength: 1,
       
        focus: function(event, ui) {
          $('#c_d_id').val(ui.item.c_d_id);
          $('#Customer_Name').val(ui.item.customer_name);
          $('#Person_Name').val(ui.item.customer_name);
          $('#Company_Name').val(ui.item.company_name);
          $('#Department_Name').val(ui.item.department_name);
          $('#c_d_id').val(ui.item.c_d_id);
          $('#Address').val(ui.item.address);
          $('#Company_Code').val(ui.item.customer_code);
          $('#Area_Location').val(ui.item.area_location);
          $('#Email').val(ui.item.email);
          $('#Mobile_Number').val(ui.item.mobile_number);
          $('#Country_Span').html('<select id="Country" name="Country"><option value="'+ui.item.country+'">'+ui.item.country+'</option></select>');
          $('#State_Span').html('<select id="State" name="State"><option>'+ui.item.state+'</option></select>');
          $('#City_Span').html('<select id="City" name="City"><option>'+ui.item.city+'</option></select>');
          //Sales_Tax
          
        }

      });
	});
</script>
