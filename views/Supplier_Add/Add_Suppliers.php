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
  top: 30%;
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

<div id="lb-back" style="display: none;"></div>
<div class="s-t-t" style="display: none;">
	<div class="s-t-t-hold">
	<br/>
	<div id="How_Many_Members_Div">
	<form>
		<label>How Many Members : </label><input type="text" id="How_Many_Members" name="How_Many_Members"> <a id="Add_Fildes" style="margin-left:10px;margin-top:3px;">Add</a>
		<div id="text_boxs_appends_div"></div><br/>
		<a class="Cancel" id="Cancel_email_form">Cancel</a><a id="save_email_data_" style="display:none;" class="Save">Save</a>
	<br/>
	</form>
	</div>
	<br/>
	</div>
</div>
<script type="text/javascript" src="<?php   echo URL;?>views/Supplier_Add/js/default.js"></script>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage Add Suppliers </h3>';
	?>
</div>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Supplier_Add"><i class="fa fa-align-justify"></i>Suppliers Details</a>
		<a href="<?php   echo URL;?>Supplier_Add/Add_Suppliers" class="prese"><i class="fa fa-plus"></i>Suppliers Add</a>
		<!--<a><i class="fa fa-wrench"></i>Suppliers Edit</a>-->
	</div>
	<div id="data_div">
		<div id="data_border">
		
			<form action="<?php   echo URL;?>Supplier_Add/Insert_Supplier" method="POST">

				<div style="float:left;width:50%;">
				<label>Select <font color="red">*</font> </label><select name="Brands" id="Brands" required><option value="">Brands</option>
					<?php  
						foreach ($this->Brands as $key => $brands_value) {
							echo '<option value="'.$brands_value['id'].'---'.$brands_value['brands_name'].'">'.$brands_value['brands_name'].'</option>';
						}
					?>
				</select>
				<?php   
				
				$rand_code = rand(0,9999999);
				?>
				
				<br/>
					<label>Company Name <font color="red">*</font> </label><input type="text" name="Company_Name" id="Company_Name" placeholder="Company Name" required><br/>
					<label>Contact Person <font color="red">*</font> </label><input type="text" name="Supplier_Name" id="Supplier_Name" placeholder="Contact Person" required><br/>
					<label>Mr/Ms <font color="red">*</font> </label><select id="mr_ms" name="mr_ms" style="width:110px;"><option value="Mr">Mr</option><option value="Ms">Ms</option></select><br/>
					<label>website </label><input type="text" name="website" id="website" placeholder="WebSite"><br/>
					
					<input type="hidden" name="rand_code_" id="rand_code_" value="<?php   echo $rand_code;?>">
					
				</div>
				
				<div style="float:left;width:50%;">
					<label>Department Name </label><input type="text" name="Department_Name" id="Department_Name" placeholder="Department Name."><br/>
					
					<label>Address <font color="red">* (don't put country,state,city,pincode)</font> </label><textarea name="Address" id="Address" placeholder="Address" required></textarea><br/>
					<label>Area / Location </label><input type="text" name="Area_Location" id="Area_Location" placeholder="Area / Location"><br/>
					<label>Supplier Mobile <font color="red">*</font> </label><input type="text" name="Supplier_Mobile" id="Supplier_Mobile" placeholder="Supplier Mobile.."><br/>
				</div>


<div style="float:left;width:50%;">
					
					<label>Ref No </label><input type="text" name="Ref_No" id="Ref_No" placeholder="Ref No."><br/>
					<label>Country </label>
							<span id="Span_Country_Name">
							<select id="Country_Name" name="Country"><option value="India">India</option></select>
							</span>
							<br/>
							<label>State </label>
							<span id="Span_State_Name">
							<select id="State_Name" name="State" onchange="get_state_code(this.value)"><option value="">SELECT STATE</option><option value="Tamil Nadu">Tamil Nadu</option></select>
							</span><br/>
							<label>City </label>
							<span id="Span_City_Name">
							<select id="City_Name" name="City"><option value="Chennai">Chennai</option></select>
							</span><br/>
							<label>Pin Code <font color="red">*</font> </label><input type="number" name="Pin_Code" id="Pin_Code" placeholder="Pin Code" ><br/>	
							<label>Supplier Email <font color="red">*</font> </label><input type="text" name="Supplier_Email" id="Supplier_Email" placeholder="Supplier Email" required><br/>
					<label>Supplier Code <font color="red">*</font> </label>
					<?php  
						foreach ($this->Supplier_Max_Valus as $key => $value) {
							if(!empty($value['MAX_VALUE'])){
								$MAX_VALUE = $value['MAX_VALUE']+1;
								echo '<input type="text" name="Suppliers_Code" value="SUP'.$MAX_VALUE.'" id="Suppliers_Code" readonly required>';		
							}else{
								echo '<input type="text" name="Suppliers_Code" value="SUP1000" id="Suppliers_Code" readonly required>';		
							}
						}
					?>
					<br/>

					<label>GST IN <font color="red">*</font> </label><input type="text" name="gst_number" id="gst_number" placeholder="GST IN" pattern=".{15,15}" title="Only 15 Characters" ><br/>

					<label></label><input type="submit" id="save_company" value="Save Supplier" name="save_data" class="btn btn-blue btn-block">
				</div>
				<div style="float:left;width:50%;">
					
					<label>Landline Number </label><input type="text" name="Landline_Number" id="Landline_Number" placeholder="Landline Number"><br/>
					<label>Landmark </label><input type="text" name="Landmark" id="Landmark" placeholder="Landmark"><br/>
					<label>Fax </label><input type="text" name="Fax" id="Fax" placeholder="Fax"><br/>
                   <label>State Code </label><input type="text" name="state_code" id="state_code" placeholder="State Code"><br/>

						<label>Supplier Bank Name </label><input type="text" name="bank" id="bank" placeholder="Bank Name"><br/>
					<label>Bank Branch </label><input type="text" name="branch" id="branch" placeholder="Bank Branch"><br/>
					<label>A/C No </label><input type="text" name="account_no" id="account_no" placeholder="Account No"><br/>
					<label>A/C Type </label><input type="text" name="account_type" id="account_type" placeholder="Account Type"><br/>
					<label>IFSC COde </label><input type="text" name="ifsc_code" id="ifsc_code" placeholder="IFSC CODE"><br/>
					
					<label>Add </label><a href="<?php   echo URL;?>Supplier_Add/suppliers_mails_add/<?php   echo $MAX_VALUE.'_'.$rand_code;?>">Customise</a>
					<table id="data_border" class="Customise_data_table" style="border-collapse: collapse;display:block;">
					<thead>
						<tr>

							<td class="main_span" style="width:7.5%;">Unit</td><td class="main_span" style="width:27.5%;">Person Name</td><td class="main_span" style="width:19.72%;">Email</td><td class="main_span" style="width:7.5%;">Mobile</td><td class="main_span" style="width:10%;">Actions</td>
						</tr>
					</thead>
					<tbody id="Supplier_Details_Data_Div_">
					<?php  
						foreach ($this->suppliers_mails_add['supplier_multiple_emails'] as $value_c_m_u) {
							echo '<tr>';
						
								echo '<td class="data_span">0</td>';
							
							echo '<td class="data_span">'.$value_c_m_u['mr_ms'].' '.$value_c_m_u['name'].'</td>';
							echo '<td class="data_span">'.$value_c_m_u['email'].'</td>';
							echo '<td class="data_span">'.$value_c_m_u['mobile'].'</td>';
							echo '<td class="data_span" style="width:100%;"><a href="'.URL.'Supplier_Add/supplier_mail_delete/'.$value_c_m_u['s_m_d_id'].'---'.$value_c_m_u['supplier_code'].'"><i class="fa fa-trash-o delete"></i></a></td>';
							echo '</tr>';
						}
					?>
					</tbody>
				</table>
					<br/>
					<label>Select </label>
					<select id="Products">
						<option value="">Products</option>
						<option value="Items">Items</option>
					</select>
					<table id="data_border" class="items_data_table" style="border-collapse: collapse;display:none;">
						<thead>
							<tr>
								<td class="main_span" style="width:7.5%;">Item Name</td><td class="main_span" style="width:27.5%;">Description</td><td class="main_span" style="width:19.72%;">Brands</td><td class="main_span" style="width:7.5%;">SUP Code</td><td class="main_span" style="width:10%;">Actions</td>
							</tr>
						</thead>
						<tbody id="items_Details_Data_Div_">
							
						</tbody>
					</table><br/>
					<input type="hidden" id="Customise_">

					
				</div>

			</form>
		</div>
		
	</div>
	
</div>

<script>
/*$(document).ready(function(){

	
var country_ = $('#country_').val();
var state_ = $('#state_').val();
var city_ = $('#city_').val();
$.getJSON(URL+"json/save_countrys_details.json",function (data) {
		$('#Span_Country_Name').html('<select id="Country_Name" name="Country"><option value="">Country</option></select>');
			
		for (var i = 0; i < data.length; i++) {
			if(data[i].country_name == country_){
				$('#Country_Name').append('<option value="'+data[i].country_id+'" selected>'+data[i].country_name+'</option>');
			}else{
				$('#Country_Name').append('<option value="'+data[i].country_id+'">'+data[i].country_name+'</option>');
			}
		}
	$('#Country_Name').selectBoxIt();
});

$.getJSON(URL+"json/save_States_details.json",function (data) {
	$('#Span_State_Name').html('<select id="State_Name" name="State"><option value="">State</option></select>');
	$.each(data, function(i, item) {
	   if(item.country_name.match(country_)){
	   		if(data[i].statename == state_){
	   			$('#State_Name').append('<option value="'+data[i].statename+'" selected>'+data[i].statename+'</option>');
	   		}else{
				$('#State_Name').append('<option value="'+data[i].statename+'">'+data[i].statename+'</option>');				   			
	   		}
	   }
	});
	$('#State_Name').selectBoxIt();
});

$.getJSON(URL+"json/save_citys_details.json",function (data) {
	$('#Span_City_Name').html('<select id="City_Name" name="City"><option value="">City</option></select>');
	$.each(data, function(i, item) {
	   if(item.state_name.match(state_)){
	   		if(data[i].city_name == city_){
	   			$('#City_Name').append('<option value="'+data[i].city_name+'" selected>'+data[i].city_name+'</option>');
	   		}else{
				$('#City_Name').append('<option value="'+data[i].city_name+'">'+data[i].city_name+'</option>');				   			
	   		}
	   }
	});
	$('#City_Name').selectBoxIt();
});

$(document).on('change','#Country_Name', function(){
	var con_id = $(this).val();
	$.getJSON(URL+"json/save_States_details.json",function (data) {
		$('#Span_State_Name').html('<select id="State_Name" name="State"><option value="">State</option></select>');
		
		$.each(data, function(i, item) {
		   if(item.country_id.match(con_id)){
		   	//$('#itemContainer').append('<li>'+item.person_name+'</li>');
		 	$('#State_Name').append('<option value="'+data[i].statename+'">'+data[i].statename+'</option>');
		   }
		});
		$('#State_Name').selectBoxIt();
	});
});

$(document).on('change','#State_Name', function(){
		var state_id = $(this).val();
		$.getJSON(URL+"json/save_citys_details.json",function (data) {
			$('#Span_City_Name').html('<select id="City_Name" name="City"><option value="">City</option></select>');
			
			$.each(data, function(i, item) {
			  if(item.state_name.match(state_id)){
			   	// $('#itemContainer').append('<li>'+item.person_name+'</li>');
			 	$('#City_Name').append('<option value="'+data[i].city_name+'">'+data[i].city_name+'</option>');				   			
			   }
			});
			$('#City_Name').selectBoxIt();
		});
});

});*/
</script>
