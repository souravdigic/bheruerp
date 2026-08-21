<style type="text/css">
	br{
		clear: both;
	}
	#Units,.back_right{
		background-color: #03728A;
		padding: 0.5% 2% 0.5% 2%;
		text-shadow: 0 0 0 rgba(255,255,255,0.8);
		color: #fff;
		-moz-border-radius: 3px;
		-webkit-border-radius: 3px;
		border-radius: 3px;
		cursor: pointer;
		display: inline-block;	
		margin-left: 5px;

	}
	.save_sty{
		padding: 0% 1% 1% 1%;font-size: 22px;color: green;cursor: pointer;
	}
	#Cancel_Units{
		font-weight: bold;
		background-color: #C70101;
		padding: 0.5% 2% 0.5% 2%;
		text-shadow: 0 0 0 rgba(255,255,255,0.8);
		color: #fff;
		-moz-border-radius: 3px;
		-webkit-border-radius: 3px;
		border-radius: 3px;
		cursor: pointer;
		display: inline-block;	
		margin-left: 5px;

	}
</style>

<script type="text/javascript" src="<?php    echo URL;?>views/Customer_Add/js/default.js"></script>
<div id="Dashbord_Msg">
	<?php   
		echo '<h3><i class="fa fa-info-circle"></i>Manage Add Customer </h3>';
	?>
</div>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php    echo URL;?>Customer_Add"><i class="fa fa-align-justify"></i>Customer Details</a>
		<a href="<?php    echo URL;?>Customer_Add/Add_Customer_"><i class="fa fa-plus"></i>Customer Add</a>
		<a><i class="fa fa-wrench"></i>Customer Edit</a>
		<a><i class="fa fa-cogs"></i>Customer Units Add</a>
		<a><i class="fa fa-pagelines"></i>Customer Emails & Names Add</a>
		<a class="prese"><i class="fa fa-codepen"></i>Units & Customers Edit</a>
	</div>

	<div id="data_div">
			<a href="<?php   echo URL;?>Customer_Add/Add_Customer_" style="text-decoration: none;font-weight: bold;float:right;" class="back_right">Back</a>

			<form action="<?php   echo URL.'Customer_Add/Update_Unit_Info_';?>" method="POST">
				<?php   
					foreach ($this->Units_Edit_['customer_multiple_units'] as $c_m_u_value) {
						?>						
						<?php   echo '<input type="hidden" name="unit_id" value="'.$c_m_u_value['c_m_u'].'">';?>
						<label>Unit Name : </label><input type="text" id="name_" name="Unit_Name_" value="<?php   echo $c_m_u_value['unit'];?>" class="name_1"><br/>
						<label>Unit Area / Location : </label><input type="text" value="<?php   echo $c_m_u_value['unit_area_location_'];?>" name="Unit_Area_Location_" id="Unit_Area_Location_" class="email_1"><br/>
						<label>Unit Address : </label><textarea name="Unit_Address"  id="Address" class="mobile_1"><?php   echo $c_m_u_value['unit_address'];?></textarea><br/>
						<?php   
					}

					foreach ($this->Units_Edit_['customer_multiple_emails'] as $key => $c_m_e_value) {
						?>
						<?php   echo '<input type="hidden" name="person_ids[]" value="'.$c_m_e_value['c_m_e_id'].'">';?>
							
							<label style="width:170px;"><?php   echo $key+1;?>. Person </label>
							<select id="mr_ms" name="mr_ms[]">
							<?php   
								if($c_m_e_value['mr_ms'] == 'Mr'){
									?>
									<option value="Mr" selected>Mr</option>
									<?php   
								}
								if($c_m_e_value['mr_ms'] == 'Ms'){
									?>
									<option value="Ms">Ms</option>
									<?php   
								}
							?>
							</select><br/>
							<input type="text" id="name_" name="name_[]" style="margin-left: 180px;" value="<?php   echo $c_m_e_value['customer_name'];?>" class="name_1"><br/>
							<input type="text" name="emails_[]" value="<?php   echo $c_m_e_value['email'];?>" id="emails_" class="email_1" style="margin-left: 180px; border: 1px solid red;"><br/>
							<input type="text" style="margin-left:180px;" value="<?php   echo $c_m_e_value['mobile_number'];?>" name="mobile_[]" id="mobile_" class="mobile_1"> <br/>
							
						<?php   
					}
				?>
				<label></label><input type="submit" id="save_company" style="width:10%;" value="Update Data" name="save_data" class="btn btn-blue btn-block">
			</form>

			</div>
		
	

</div>
