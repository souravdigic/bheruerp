<style type="text/css">
	br{
		clear: both;
	}
</style>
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
		<a href="<?php   echo URL;?>Quotation_Reports/Employee_Wise_Reports"><i class="fa fa-users"></i>Individual Employee Reports</a>
		<a href="<?php   echo URL;?>Quotation_Reports/Employee_Days_Wise_Reports" class="prese"><i class="fa fa-dedent"></i>Employee Days Wise Reports</a>
		<a href="<?php   echo URL;?>Quotation_Reports/Employee_Month_Wise_Reports"><i class="fa fa-calendar"></i>Employee Month Wise Reports</a>
		<a href="<?php   echo URL;?>Quotation_Reports/Employee_Customer_Wise_Reports"><i class="fa fa-user"></i>Employee Customer Wise Reports</a>
		
	</div>
	<div id="data_div">
	<label>Select <font color="red">*</font></label>
		<select id="Select_Employee_Days">
			<option value="" disabled selected>Employee</option>
		<?php  
			foreach ($this->Employees_Display as $key => $value) {
				echo '<option value="'.$value['login_email'].'">'.$value['first_name'].'</option>';
			}
		?>
		</select>
		<br/><br/>
		<label>From <font color="red">*</font></label><input type="text" id="start_date" style="padding:0.3em;line-height:20px;width:200px;"><br/>
		<label>To <font color="red">*</font></label><input type="text" id="end_date" style="padding:0.3em;line-height:20px;width:200px;"><br/>
		<label></label><a href="#" class="btn btn-blue btn-block show" id="Show_Reports_Em">SHOW</a>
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

<script type="text/javascript">

$(document).ready(function () {


	$( "#start_date" ).datepicker({ dateFormat: 'dd-mm-yy'}).datepicker("setDate", new Date());
    $( "#end_date" ).datepicker({ dateFormat: 'dd-mm-yy'}).datepicker("setDate", new Date());
    
        $("#start_date").datepicker({
          dateFormat: 'dd-mm-yy',        
      
            onSelect: function (dateText, inst) {
                 var $endDate = $('#start_date').datepicker('getDate');
                 $endDate.setDate($endDate.getDate() + 1);
                 $('#end_date').datepicker('setDate', $endDate).datepicker("option", 'minDate', $endDate);
            },
            onClose: function (dateText, inst) {
                //$("#StartDate").val($("#start_date").val());
            }
        });

        $("#end_date").datepicker({
            dateFormat: 'dd-mm-yy',
       
            onClose: function (dateText, inst) {
                //$("#EndDate").val($("#end_date").val());
            }
        });

        var $endDate = $('#start_date').datepicker('getDate');
        $endDate.setDate($endDate.getDate() + 1);
        $('#end_date').datepicker('setDate', $endDate).datepicker("option", 'minDate', $endDate);
  
});
</script>

<link href="<?php   echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
<script src="<?php   echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
<script src="<?php   echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
<link href="<?php   echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />

