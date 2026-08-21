<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>

<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Company" class="prese"><i class="fa fa-align-justify"></i>Company Details</a>
		<a href="<?php   echo URL;?>Company/Add_Company"><i class="fa fa-plus"></i>Add Company</a>
		<a><i class="fa fa-wrench"></i>Company Edit</a>
	</div>
	<div id="data_div">
		<table id="data_border" style="border-collapse: collapse">
			<thead>
			<tr>
			 <td class="main_span">Company Name</td><td class="main_span">Email</td><td class="main_span">GST Number</td><td class="main_span">Mobile Number</td><td class="main_span">Web Site</td><td class="main_span">Actions</td>
			</tr>
			</thead>
			<tbody id="Customer_Details_Data_Div_">
			<?php  
				foreach ($this->Company_Details as $key => $value) {
					echo '<tr>';
					echo '<td class="data_span" style="border-left: 0px solid #c3c5ce;">'.$value['company_name'].'</td>';
					echo '<td class="data_span">'.$value['email'].'</td>';
					echo '<td class="data_span">'.$value['gst_number'].'</td>';
					echo '<td class="data_span">'.$value['mobile_number'].'</td>';
					echo '<td class="data_span">'.$value['web_site'].'</td>';
					echo '<td class="data_span"><a href="'.URL.'Company/Company_Edit/'.$value['c_d_id'].'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a></td>';
					echo '</tr>';
				}
			?>
			</tbody>
		</table>

	</div>
	
</div>
