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
#Units{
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
#data_dis_tr td{
	 width: 15.78%;
	  border-bottom: 1px solid #b5b7c3;
	  border-left: 1px solid #c3c5ce;
	  padding: 0.3%;
	  line-height: 30px;
	  text-align: center;
}
</style>
<?php   
	foreach ($this->Company_Details['customer_details'] as $key => $value){
		echo '<input type="hidden" value="'.$value['country'].'" id="country_">';
		echo '<input type="hidden" value="'.$value['state'].'" id="state_">';
		echo '<input type="hidden" value="'.$value['city'].'" id="city_">';
	}
?>
<div id="lb-back" style="display: none;"></div>
<div class="s-t-t" style="display: none;">
	<div class="s-t-t-hold">
	<br/>
	<div id="How_Many_Members_Div">
	<form>
		<label>How Many Members : </label><input type="text" id="How_Many_Members" name="How_Many_Members"> <a id="Add_Fildes" style="margin-left:10px;margin-top:3px;">Add</a>
		<div id="text_boxs_appends_div"></div><br/>
		<a class="Cancel" id="Cancel_email_form">Cancel</a><a id="save_email_data_" class="Save">Save</a>
	<br/>
	</form>
	</div>
	<br/>
	</div>
</div>
<script type="text/javascript" src="<?php    echo URL;?>views/Customer_Add/js/default.js"></script>
<div id="Dashbord_Msg">
	<?php   
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<style type="text/css">
	br{
		clear: both;
	}

</style>
<div id="data_Insert">
	
	<div id="links_tabs">
		<a href="<?php    echo URL;?>Customer_Add"><i class="fa fa-align-justify"></i>Customer Details</a>
		<a href="<?php    echo URL;?>Customer_Add/Add_Customer_"><i class="fa fa-plus"></i>Customer Add</a>
		<a class="prese"><i class="fa fa-wrench"></i>Customer Edit</a>
		<!--<a><i class="fa fa-cogs"></i>Customer Units Add</a>
		<a><i class="fa fa-pagelines"></i>Customer Emails & Names Add</a>
		<a><i class="fa fa-codepen"></i>Units & Customers Edit</a>-->
	</div>
	<div id="data_div">
		<div id="data_border">
			<form action="<?php    echo URL;?>Customer_Add/Customer_Update" method="POST">
				<?php   
					foreach ($this->Company_Details['customer_details'] as $key => $value) {
						?>
							<input type="hidden" name="id" value="<?php   echo $value['c_d_id'];?>">
							<div style="float:left;width:50%;">
							<label>Company Name </label><input type="text" name="Company_Name" value="<?php    echo $value['company_name'];?>" id="Company_Name" value="<?php    echo $value['company_name'];?>" placeholder="Company Name" required><br/>
							
							<label>Customer Name </label>
							<select name="mr_miss" style="width:55px;">
								<option value="Mr">Mr</option>
								<option value="Ms">Ms</option>
							</select>
							<input type="text" name="Customer_Name" value="<?php    echo $value['customer_name'];?>" style="width:180px;" id="Customer_Name" placeholder="Customer Name" required> <font style="font-size:13px;color:red;font-weight:bold;"> (Don't Put Mr Or Ms)</font><br/>
							
							
							</div>
							<div style="float:left;width:50%;">
							<label>Department Name </label><input type="text" name="Department_Name" id="Department_Name" value="<?php    echo $value['department_name'];?>" placeholder="Department Name"><br/>
							<label>Vendor Code </label><input type="text" name="vendor_code" id="vendor_code" placeholder="Vendor Code" value="<?php    echo $value['vendor_code']?>" ><br/>

							<label>WebSite </label><input type="text" name="website" id="website" placeholder="WebSite" value="<?php    echo $value['website']?>" ><br/>

							<label>Ref. No. </label><input type="text" name="Ref_No" id="Ref_No" placeholder="Ref. No." value="<?php    echo $value['ref_no'];?>"><br/>
							<label>Address<font color="red">* (don't put country,state,city,pincode)</font> </label><textarea name="Address" id="Address" placeholder="Address" required><?php    echo $value['address']?></textarea><br/>
							</div>

							<div style="float:left;width:50%;">
							<label>Customer Code </label><input type="text" name="Customer_Code" id="Company_Code" value="<?php    echo $value['customer_code']?>" readonly placeholder="Company Code"><br/>
							
							<label>Area / Location </label><input type="text" name="Area_Location" id="Area_Location" placeholder="Area / Location" value="<?php    echo $value['area_location']?>"><br/>
							<label>Fax </label><input type="text" name="Fax" id="Fax" placeholder="Fax" value="<?php    echo $value['fax']?>"><br/>
							<label>Email </label><input type="email" name="Email" id="Email" placeholder="Email" value="<?php    echo $value['email']?>" required><br/>


<label>Priority Customer </label>
					<span id="Span_Priority">
						<select id="priority" name="priority"><option <?php   if($value['priority']=='' ||$value['priority']=='0' ){echo 'selected'; }?> value="0">No</option><option  <?php   if($value['priority']=='1'){echo 'selected'; }?> value="1">Yes</option></select>
					</span><br/>

							</div>
							
				
							<div style="float:left;width:50%;">
							<label>Mobile Number </label><input type="text" name="Mobile_Number" id="Mobile_Number" placeholder="Mobile Number" value="<?php    echo $value['mobile_number']?>"><font style="font-size:13px;color:red;font-weight:bold;"> (Give Multiple Mobile by ,)</font><br/>
							<label>Landline Number </label><input type="text" name="Landline_Number" id="Landline_Number" placeholder="Landline Number" value="<?php    echo $value['landline_number']?>"><br/>
							<label>Country </label>
							<span id="Span_Country_Name">
							<select id="Country" name="Country"><option value="India">India</option></select>
							</span>
							<br/>
							<label>State </label>
							<span id="Span_State_Name" >
							<select id="State" name="State" onchange="get_state_code(this.value)">  
								<option value="">SELECT STATE</option>
							<option value="Tamil Nadu">Tamil Nadu</option>
						</select>
							</span><br/>
							<label>City </label>
							<span id="Span_City_Name">
							<select id="City" name="City"><option value="Chennai">Chennai</option></select>
							</span><br/>
							<label>Pin Code <font color="red">*</font> </label><input type="number" name="Pin_Code" id="Pin_Code" value="<?php    echo $value['pin_code'];?>" placeholder="Pin Code" required><br/>	

							<label>GST Number <font color="red">*</font> </label><input type="text" name="gst_number" id="gst_number" placeholder="GST NUMBER" value="<?php    echo $value['gst_number'];?>" pattern=".{15,15}"  title="Only 15 Character"><br/>	
					<!--<label>PAN Number <font color="red">*</font> </label><input type="text" name="pan_number" id="pan_number" placeholder="PAN NUMBER" value="<?php    //echo $value['pan_number'];?>"><br/>-->

					<label>State Code <font color="red">*</font> </label><input type="text" name="state_code" id="state_code" placeholder="STATE CODE" value="<?php    echo $value['state_code'];?>"><br/>	
						
							<label>Add <font color="red">*</font></label><a id="Customise" href="<?php   echo URL;?>Customer_Add/Customers_emails_add/<?php   echo $value['customer_code'];?>" target="_blank">Customise</a><br/>
							<input type="hidden" id="Customise_">
							<?php   
								$display = '';
								if(count($this->Customers_emails_add['customer_multiple_emails']) == 0){
									$display = 'none';
								}else{
									$display = 'block';
								}
							?>
					
							<table id="data_border" class="Customise_data_table" style="border-collapse: collapse;display:<?php   echo $display;?>;">
								<thead>
									<tr>
										<td class="main_span" style="width:7.5%;">Unit</td><td class="main_span" style="width:27.5%;">Person Name</td><td class="main_span" style="width:19.72%;">Email</td><td class="main_span" style="width:7.5%;">Mobile</td><td class="main_span" style="width:10%;">Actions</td>
									</tr>
								</thead>
								<tbody id="Customer_Details_Data_Div_">
									<?php   
										foreach ($this->Customers_emails_add['customer_multiple_emails'] as $value_c_m_u) {
											echo '<tr>';
											if(!empty($value_c_m_u['unit'])){
												echo '<td class="data_span">'.$value_c_m_u['unit'].'</td>';
											}else{
												echo '<td class="data_span">0</td>';
											}
											echo '<td class="data_span">'.$value_c_m_u['customer_name'].'</td>';
											echo '<td class="data_span">'.$value_c_m_u['email'].'</td>';
											echo '<td class="data_span">'.$value_c_m_u['mobile_number'].'</td>';
											echo '<td class="data_span" style="width:100%;"><a href="'.URL.'Customer_Add/Units_Delete/'.$value_c_m_u['c_m_e_id'].'---'.$value_c_m_u['customer_code'].'"><i class="fa fa-trash-o delete"></i></a></td>';
											echo '</tr>';
										}
									?>
								</tbody>
							</table>
							<label></label><input type="submit" id="save_company" value="UpDate Company" name="save_data" class="btn btn-blue btn-block">
							</div>
						<?php   	
					}
				?>
				<div style="float:left;width:50%;">
							<label>Unit </label><input type="text" name="Unit" readonly id="Unit" value="0" style="width:15%;" placeholder="Units.."> <a href="<?php   echo URL;?>Customer_Add/Units_Add_/<?php   echo $value['customer_code'];?>" id="Units" target="_blank">Add</a> <a id="Cancel_Units" style="display:none;">Cancel</a><br/>
								<?php   
									if($this->Units_Get_['customer_multiple_units_count'] == 0){
							
										echo '<div id="Unit_Add_Div" style="width: 500px;height: 200px;overflow-x: hidden;border: 1px solid #E2E2E2;display:none;">';
									}else{
										echo '<div id="Unit_Add_Div" style="width: 500px;height: 200px;overflow-x: hidden;border: 1px solid #E2E2E2;display:block;">';
										?>
										<table id="data_border" class="Customise_data_table" style="border-collapse: collapse;display:block;">
											<thead>
												<tr>
													<td class="main_span" style="width:27.5%;">Unit</td><td class="main_span" style="width:19.72%;">Area / Location</td><td class="main_span" style="width:10%;">Actions</td>
												</tr>
											</thead>
											<tbody id="Customer_Details_Data_Div_">
											<?php   
												foreach ($this->Units_Get_['customer_multiple_units'] as $value_c_m_u) {
													echo '<tr>';
													echo '<td class="data_span">'.$value_c_m_u['unit'].'</td>';
													echo '<td class="data_span">'.$value_c_m_u['unit_area_location_'].'</td>';
													echo '<td class="data_span" style="width:10%;"><a href="'.URL.'Customer_Add/Units_Edit_/'.$value_c_m_u['c_m_u'].'"><i class="fa fa-wrench edit"></i></a><a href="'.URL.'Customer_Add/Units_Delete/'.$value_c_m_u['c_m_u'].'---'.$value_c_m_u['c_m_code'].'"><i class="fa fa-trash-o delete"></i></a></td>';
													echo '</tr>';
												}
											?>
											</tbody>
										</table>
										<?php   
									}
								?>
							</div><br/>
					
	
			</form>
		</div>
	</div>
	
</div>


<script>
	function get_state_code(state)
{
	//alert(state);
	$("#state_code").val('');
$.ajax({
url:URL+"Customer_Add/get_state_code/"+state,
type:"POST",
success:function(res)
{
	//alert(res);
	$("#state_code").val(res);
}
});
}
$(document).ready(function(){
	
var country_ = $('#country_').val();
var state_ = $('#state_').val();
var city_ = $('#city_').val();
$.getJSON(URL+"json/save_countrys_details.json",function (data) {
		$('#Span_Country_Name').html('<select id="Country_Name" name="Country"><option value="">Country</option></select>');
		for (var i = 0; i < data.length; i++) {
			if(data[i].country_id == country_){
				$('#Country_Name').append('<option value="'+data[i].country_id+'" selected>'+data[i].country_name+'</option>');
			}else{
				$('#Country_Name').append('<option value="'+data[i].country_id+'">'+data[i].country_name+'</option>');
			}
		}
	$('#Country_Name').selectBoxIt();
});

$.getJSON(URL+"json/save_States_details.json",function (data) {
	$('#Span_State_Name').html('<select id="State_Name" onchange="get_state_code(this.value)" name="State"><option value="">State</option></select>');
	$.each(data, function(i, item) {
	   if(item.country_id.match(country_)){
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
			   	// $('#itemContainer').append('<li>'+item.person_name+'</li>');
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

});
</script>
