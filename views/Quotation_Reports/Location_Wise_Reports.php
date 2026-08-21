<style type="text/css">
	br{
		clear: both;
	}
   .selectboxit-container .selectboxit-options {

    /* Set's the drop down options width to the same width as the drop down button */
    width: 210px;

    /* Set's the max-height property to only show a subset of the drop down items.
       If you do not set a max-height property, SelectBoxIt will dynamically
       position the dropdown (when opened) to make sure the drop down items are not
       displayed outside of the current window viewport.
    */
    max-height: 340px;

  }
</style>
<script type="text/javascript" src="<?php   echo URL;?>views/Quotation_Reports/js/default.js"></script>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage Location Wise Reports </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Quotation_Reports/Location_Wise_Reports" class="prese"><i class="fa fa-user"></i>Location Wise Reports</a>
		<a href="<?php   echo URL;?>Quotation_Reports/Location_Days_Wise_Reports"><i class="fa fa-dedent"></i>Location Days Wise Reports</a>
		<a href="<?php   echo URL;?>Quotation_Reports/Location_Month_Wise_Reports"><i class="fa fa-calendar"></i>Location Month Wise Reports</a>
	</div>
	<div id="data_div">
	
		<label>Select <font color="red">*</font></label>
		<select id="Show_Location_Reports">
		<option value="" disabled selected>Location</option>
		<?php  
			foreach ($this->Locations_Data_Display as $value) {
				echo '<option value="'.$value['area_location'].'">'.$value['area_location'].'</option>';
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

