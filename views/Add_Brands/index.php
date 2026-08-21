<script type="text/javascript" src="<?php   echo URL;?>views/Add_Brands/js/default.js"></script>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.str_replace('_', ' ',one).' </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Add_Brands" class="prese"><i class="fa fa-align-justify"></i>Brands Details</a>
		<a href="<?php   echo URL;?>Add_Brands/Add_Brands"><i class="fa fa-plus"></i>Brands Add</a>
		<a><i class="fa fa-wrench"></i>Brands Edit</a>
	</div>
	<div id="data_div">
		<table id="data_border" style="border-collapse: collapse">
		<thead>
			<tr>
				<td class="main_span">Brands</td>
				<td class="main_span">Actions</td>
			</tr>
		</thead>
			<tbody id="items_data">
				<tr id="img_"><td><img src="<?php echo URL;?>public/images/loader_H.gif"></td></tr>
			</tbody>

		<div class="pagination" id="pagination"></div>
		</table>

	</div>
	
</div>
