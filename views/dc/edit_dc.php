<?php  


$data = $this->dc_Edit;





$add_items_manage = $data['add_items_manage'];

$cities = $data['cities'];

$states = $data['states'];

$countries = $data['countries'];

$cd = $data['customer_details'];

$city_key = $cd[0]['city']; 

$state_key = $cd[0]['state']; 


$country_key = $cd[0]['country']; 

$mails = $data['customer_multiple_and_units_all_data'];

$company_details = $data['company_details'];

$qt_data = $data['qt_data'];


$dc_id = $qt_data[0]['id'];
?>

<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery-ui.js"></script>




<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css">
<style type="text/css">
	br{
		clear: both;
	}
</style>
<script type="text/javascript" src="<?php   echo URL;?>views/dc/js/entry_edit.js"></script>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Dc"><i class="fa fa-align-justify"></i>DC Bill Details</a>
		<a href="<?php   echo URL;?>Dc/add_dc" class="prese"><i class="fa fa-plus"></i>DC Bill Add</a>
		<a><i class="fa fa-wrench"></i>DC Bill Edit</a>
	</div>
	<div id="data_div">

	<div id="data_border" style="width:50%;float:left;border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
		<br/>
			<label for="Name_Mobile">Company Name <font color="red">*</font> </label><input type="text" id="Name_Mobile" name="Name_Mobile">
			<br/><br/>
		
		<br/><br/>
	</div>
	
	<div id="data_border" style="margin-left:2%;width:40%;float:left;border-top: 1px solid #CDCDCD;padding:1.5%;border-bottom: 1px solid #CDCDCD;">
		<form action="#" method="POST">
			<label for="Qt_Number" style="width:100px;margin-right:2%;">Qt Number <font color="red">*</font> </label><input type="text" id="Qt_Number" name="Qt_Number" style="width:100px;margin-right:2%;"> <input type="submit" style="width:80px;color:#fff;" class="btn btn-blue btn-block">
		</form>
	</div>
	<br/>
	<form action="<?php   echo URL;?>Dc/dc_edit_save" method="POST" enctype="multipart/form-data">
		
		<h3>Customer Details</h3>
		
		<div class="ui-widget" id="data_display">
		
		<?php   echo $mails;?>
		</div>
		
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0.1%;border-bottom: 0px solid #CDCDCD;">
				
				<div style="float:left;width:49%;">
				<input type="hidden" name="Customer_id" id="Customer_id" placeholder="Customer Name" value="<?php   echo $cd[0]['c_d_id'];?>">
				<input type="hidden" name="dc_id" id="dc_id"  value="<?php   echo $dc_id;?>">
					<label>Company Name </label><input type="text" name="Company_Name" id="Company_Name" placeholder="Company Name" value="<?php   echo $cd[0]['company_name'];?>"><br/>
					<label>Customer Name <font color="red">*</font> </label><input type="text" name="Customer_Name" id="Customer_Name" placeholder="Customer Name" value="<?php   echo $cd[0]['customer_name'];?>"><br/>
					<label>TIN Number </label><input type="text" name="TIN_Number" id="TIN_Number" placeholder="TIN Number" value="<?php   echo $cd[0]['tin_number'];?>"><br/>
					<label>CST Number </label><input type="text" name="CST_Number" id="CST_Number" placeholder="CST Number" value="<?php   echo $cd[0]['cst_number'];?>"><br/>
					
					<label>Mobile Number <font color="red">*</font> </label><input type="text" name="Mobile_Number" id="Mobile_Number" placeholder="Mobile Number" value="<?php   echo $cd[0]['mobile_number'];?>"><br/>
					<label>Landline Number </label><input type="text" name="Landline_Number" id="Landline_Number" placeholder="Landline Number" value="<?php   echo $cd[0]['landline_number'];?>"><br/>
					<label>Pin Code <font color="red">*</font> </label><input type="text" name="Pin_Code" id="Pin_Code" placeholder="Pin Code" value="<?php   echo $cd[0]['pin_code'];?>"><br/>
					<label>Landmark </label><input type="text" name="Landmark" id="Landmark" placeholder="Landmark"value="<?php   echo $cd[0]['landmark'];?>"><br/>
					<label>Fax </label><input type="text" name="Fax" id="Fax" placeholder="Fax" value="<?php   echo $cd[0]['fax'];?>"><br/>
					<label>Email <font color="red">*</font> </label><input type="email" name="Email" id="Email" placeholder="Email" value="<?php   echo $cd[0]['email'];?>"><br/>
					<input type="hidden" style="margin-left:-3px;width:97px;" name="c_d_id" id="c_d_id" value="<?php   echo $cd[0]['c_d_id'];?>"/>
<label>Purchase Order No<font color="red">*</font> </label><input type="text" name="Purchase_Order_No" id="Purchase_Order_No" placeholder="Purchase Order No" value="<?php   echo $data['qt_data'][0]['purchase_order_no'];?>"><br/>
<label>Purchase Order Date <font color="red">*</font> </label><input type="text" name="Purchase_Order_Date" id="Purchase_Order_Date" placeholder="Purchase Order Date" value="<?php   echo $data['qt_data'][0]['purchase_order_date'];?>"><br/>
				</div>
				
				<div style="float:left;width:49%;">
				
					<label>Department Name </label><input type="text" name="Department_Name" id="Department_Name" placeholder="Department Name" value="<?php   echo $cd[0]['department_name'];?>"><br/>
					<label>Ref. No. </label><input type="text" name="Ref_No" id="Ref_No" placeholder="Ref. No." value="<?php   echo $cd[0]['ref_no'];?>"><br/>
					<label>Address <font color="red">*</font> </label><textarea name="Address" id="Address" placeholder="Address"><?php   echo $cd[0]['c_d_id'];?></textarea><br/>
					
				</div>

				<div style="float:left;width:49%;">
					<label>Company Code <font color="red">*</font> </label>
					<input type="text" name="Company_Code" placeholder="Company Code" id="Company_Code" value="<?php   echo $cd[0]['customer_code'];?>"><br/>
					<label>ECC Number </label><input type="text" name="ECC_Number" id="ECC_Number" placeholder="ECC Number" value="<?php   echo $cd[0]['ecc_number'];?>"><br/>
					<label>Area / Location <font color="red">*</font> </label><input type="text" name="Area_Location" id="Area_Location" placeholder="Area / Location" value="<?php   echo $cd[0]['area_location'];?>"><br/>
					
					<label>Country <font color="red">*</font> </label><span id="Country_Span">
					<select id="Country" name="Country">
					<option value="">Please Select</option>
					<?php  
					
					foreach($countries as $key)
					{
						if($key['country_id']==$country_key)
						{
							
					?>		
						
<option value="<?php   echo $key['country_id'];?>" selected="selected"><?php   echo $key['country_name'];?></option>
                    <?php  						
						}
						else
						{
							
						?>		
				<option value="<?php   echo $key['country_id'];?>"><?php   echo $key['country_name'];?></option>		

                    <?php  		
							
							
						}
						
						
					}
					
					
					?>
					
					</select>
					</span><br/>
					<label>State <font color="red">*</font> </label>
					<span id="State_Span">
					<select id="State" name="State">
					<option value="">Please Select</option>
					<?php  
					
					foreach($states as $key)
					{
						if($key['statename']==$state_key)
						{
							
					?>		
						
<option value="<?php   echo $key['id'];?>" selected="selected"><?php   echo $key['statename'];?></option>
                    <?php  						
						}
						else
						{
							
						?>		
				<option value="<?php   echo $key['id'];?>"><?php   echo $key['statename'];?></option>		

                    <?php  		
							
							
						}
						
						
					}
					
					?>
					</select>
					
					</span><br/>
					<label>City <font color="red">*</font> </label>
					<span id="City_Span">
					<select id="City" name="City">
					<option value="">Please Select</option>
					<?php  
					
					foreach($cities as $key)
					{
						if($key['city']==$city_key)
						{
							
					?>		
						
<option value="<?php   echo $key['id'];?>" selected="selected"><?php   echo $key['city'];?></option>
                    <?php  						
						}
						else
						{
							
						?>		
				<option value="<?php   echo $key['id'];?>"><?php   echo $key['city'];?></option>		

                    <?php  		
							
							
						}
						
						
					}
				 
					?>
					</select>
					</span>
					<br/>
					<label>DC Date <font color="red">*</font> </label><br><input type="text" value="<?php   echo $data['qt_data'][0]['rdate_'];?>" style="width:30%;" name="Bill_Date" id="Dc_Date" placeholder="Date.."><br/>
				</div>
<br><br>
<div style="clear:both;"></div>
			

		</div>
		<br />
	
				<input type="hidden" value="<?php   echo $qt_data[0]['rad_code'];?>" id="rad_code" name="rad_code"> 
		

	
		<br style="clear: both;"/>
		<h3>Item Add</h3>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0;">
			
			<div id="data_save_ajax" style="display:block;">
			<span class="main" style="margin-left:7px;width:40px;border:1px solid #eee;float:left;"><b>S.No.</b></span>
      	   	<span class="main" style="width:240px;float:left;"><b>Item Name</b></span>
      	   	<span class="main" style="width:200px;float:left;"><b>Description</b></span>
      	   	<span class="main" style="width:45px;float:left;"><b>Qty</b></span>
				<span class="main" style="width:55px;float:left;"><b>Delete</b></span>
      	 
			
			<div id="sub">
			<?php  
			$count = 1;

			foreach ($add_items_manage as $key) {
				//echo $value['mr_ms'];
				
				echo '<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_'.$key['id'].'">';
				echo '<span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;">'.$count++.'</span>';
				echo '<span style="float:left;display:block;width:200px;padding:0px;"><input type="text" style="margin-top:5px;margin-bottom:6px;padding:3px;width:200px;float:left;" value="'.$key['item_name'].'" id="item_name_'.$key['id'].'"></span>';
				//echo '<span style="float:left;display:block;width:200px;padding:0px;"><input type="text" style="margin-top:5px;margin-bottom:6px;padding:3px;width:290px;float:left;" value="'.$key['item_desc'].'" id="description_'.$key['id'].'"></span>';

										echo '<span style="float:left;display:block;width:200px;padding:0px;"><textarea style="margin-top:5px;margin-bottom:6px;padding:0px;width:200px;float:left;" id="description_'.$key['id'].'">'.$key['item_desc'].'</textarea></span>';

				echo '<span id="qty_input" style="float:left;display:block;width:45px;padding:0px;"><input type="text" style="width:45px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$key['qty'].'" class="'.$key['id'].'" id="qty_'.$key['id'].'"></span>';
				echo '<span style="float:left;display:block;width:75px;">';
				echo '<a id="Save_Items" alt="Save" style="display:inline-block;" title="Save" rel="'.$key['id'].'---'.$key['rad_code'].'" class="btn btn-red '.$key['id'].'" style="margin-top:0px;margin-bottom:1.5px;">';
				echo '<i class="fa fa-save"></i>';
				echo '</a>';
				echo '<a id="Delete_Item" alt="Delete" title="Delete" rel="'.$key['id'].'---'.$key['rad_code'].'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;">';
				echo '<i class="fa fa-trash-o delete"></i>';
				echo '</a>';
				echo '</span>';
				echo '<input type="hidden" value="'.$key['id'].'" id="add_id_v_'.$key['id'].'">';
				echo '<input type="hidden" value="'.$key['item_name'].'" id="item_name_v_'.$key['id'].'">';
				echo '<input type="hidden" value="'.$key['item_desc'].'" id="description_v_'.$key['id'].'">';
				echo '<input type="hidden" value="'.$key['qty'].'" id="qty_v_'.$key['id'].'">';
				echo '</div><br/>';
			}
			?>
			
			</div>

			</div>
			<br style="clear: both;"/>

			<div class="q_yab">
				
				<span style="float:left;margin-left:10px;"><b>Item Name</b><br/><input type="text" id="part_number" style="width:200px;"></span>
				<span style="float:left;margin-left:10px;"><b>Description</b><br/><textarea id="Description" style="width:200px;"></textarea></span>
				<span style="float:left;margin-left:10px;"><b>Qty</b><br/><input type="text" id="Qty" style="width:50px;"></span>
				
				<span style="float:left;margin-left:10px;"><a class="btn btn-blue add_style" id="add">Add</a></span>
			</div>
			<div style="float:left;">
				<font color="red"><b>Note : You Can Put [%$*-+/'\",.:;!@#^&()-=_] This Special Characters Only</b></font>
			</div>
			<br style="clear: both;"/>
			
			 
		</div>
		
		
		<br style="clear: both;"/>
		<h3>Business Terms</h3>
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<div style="float:left;width:50%;">
					<label>TOTAL<font color="red">*</font> </label><input onkeypress="return isNumberKey(event)" type="text" name="total" id="total" placeholder="TOTAL" value="0" autocomplete="off" required><br/>
					
					
					<label>For <font color="red">*</font> </label>
					<select name="For" required>
					<?php  
					
					$for = $qt_data[0]['for'];
						foreach ($company_details as $value_c_d) {
							
							if($value_c_d['c_d_id']==$for)
							{
							echo '<option value="'.$value_c_d['c_d_id'].'" selected="selected">'.$value_c_d['company_name'].'</option>';	
							}
							else
							{
							echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';	
								
							}
							
						}
					?>
					</select><br/>
				</div>
				
				<div style="float:left;width:50%;">
					
					
					
					
					
					
					
						
	
										
				</div><br style="clear: both;"/>

				<label></label><input type="submit" value="Save DC" style="width:15%;" id="Save_Sale_DC" class="btn btn-blue btn-block">
		</div>
		</form>
	</div>
	
</div>


