<script type="text/javascript" src="<?php   echo URL;?>views/Employee_Add/js/default.js"></script>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.str_replace('_', ' ', one).' </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Employee_Add" class="prese"><i class="fa fa-align-justify"></i>Employee Details</a>
		<a href="<?php   echo URL;?>Employee_Add/Add_Employee_"><i class="fa fa-plus"></i>Employee Add</a>
		<a><i class="fa fa-wrench"></i>Employee Edit</a>
	</div>
	<div id="data_div">
	<table id="data_border" style="border-collapse: collapse">
		<thead>
			<tr>
				<td class="main_span" style="width:30%;">First Name</td><td class="main_span" style="width:8%;">Last Name</td><td class="main_span" style="width:8%;">Email</td><td class="main_span" style="width:10%;">Mobile</td><td class="main_span" style="width:13%;">Actions</td><td class="main_span" style="width:8%;">Status</td>
			</tr>
		</thead>
		<tbody id="Employee_Details_Data_Div_">
			<tr id="img_"><td><img src="<?php echo URL;?>public/images/loader_H.gif"></td></tr>
		</tbody>
	</table>
		<div class="pagination" id="pagination"></div>
	</div>
	
</div>
