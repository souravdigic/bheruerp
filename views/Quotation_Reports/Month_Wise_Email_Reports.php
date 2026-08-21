<style type="text/css">
	br{
		clear: both;
	}
</style>
<script type="text/javascript" src="<?php   echo URL;?>views/Quotation_Reports/js/default.js"></script>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage Email Wise Reports </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Quotation_Reports/Status_Wise_Email_Reports"><i class="fa fa-spinner"></i>Individual Email Reports</a>
		<a href="<?php   echo URL;?>Quotation_Reports/Days_Wise_Email_Reports"><i class="fa fa-dedent"></i>Email Days Wise Reports</a>
		<a href="<?php   echo URL;?>Quotation_Reports/Month_Wise_Email_Reports" class="prese"><i class="fa fa-calendar"></i>Email Month Wise Reports</a>
		<a href="<?php   echo URL;?>Quotation_Reports/Customer_Wise_Email_Reports"><i class="fa fa-user"></i>Email Customer Wise Reports</a>
		
	</div>
	<div id="data_div">
	<label>Select <font color="red">*</font></label>
		<select id="Select_Type_">
			<option value="" disabled selected>Type</option>
			<option value="Pending">Pending</option>
			<option value="Error">Error</option>
			<option value="Success">Success</option>
		</select>
		<br/><br/>
		<label>Select <font color="red">*</font></label>
		<select id="Select_Month">
			<option value="">Month</option>
			<option value="01">January</option>
			<option value="02">February</option>
			<option value="03">March</option>
			<option value="04">April</option>
			<option value="05">May</option>
			<option value="06">June</option>
			<option value="07">July</option>
			<option value="08">August</option>
			<option value="09">September</option>
			<option value="10">October</option>
			<option value="11">November</option>
			<option value="12">December</option>
		</select><br/><br/>
		<label></label><a href="#" class="btn btn-blue btn-block show" id="Show_Reports_Email_Month">SHOW</a>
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

