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

<script type="text/javascript" src="<?php   echo URL;?>views/Supplier_Add/js/default1.js"></script>

<div id="Dashbord_Msg">
	<?php  
	
		echo '<h3><i class="fa fa-info-circle"></i>Manage Supplier Edit </h3>';
	?>
</div>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Supplier_Add"><i class="fa fa-align-justify"></i>Suppliers Details</a>
		<a href="<?php   echo URL;?>Supplier_Add/Add_Suppliers"><i class="fa fa-plus"></i>Suppliers Add</a>
		<a class="prese"><i class="fa fa-wrench"></i>Suppliers Edit</a>
	</div>
	<div id="data_div">
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0.1%;">
			<br/>
				<?php  
					foreach ($this->Supplier_Data['Supplier_Data'] as $key => $value) {
						?>

						<input type="hidden" id="country_" value="<?php   echo $value['country'];?>">
						<input type="hidden" id="state_" value="<?php   echo $value['state'];?>">
						<input type="hidden" id="city_" value="<?php   echo $value['city'];?>">
						<form action="<?php   echo URL;?>Supplier_Add/Update_Supplier/<?php   echo $value['s_a_id']?>" method="POST">
							
							<div style="float:left;width:50%;">
							<label>Select <font color="red">*</font> </label><select name="Brands" id="Brands" required><option value="" disabled selected>Brands</option>
								<?php  
									foreach ($this->Brands as $key => $brands_value) {
										if($value['brands'] == $brands_value['brands_name']){
											echo '<option value="'.$brands_value['id'].'---'.$brands_value['brands_name'].'" selected>'.$brands_value['brands_name'].'</option>';
										}else{
											echo '<option value="'.$brands_value['id'].'---'.$brands_value['brands_name'].'">'.$brands_value['brands_name'].'</option>';
										}
									}
								?>
							</select>
							<br/>
								<label>Company Name <font color="red">*</font> </label><input type="text" value="<?php   echo $value['company_name'];?>" name="Company_Name" id="Company_Name" placeholder="Company Name" required><br/>
								<label>Contact Person <font color="red">*</font> </label><input type="text" name="Supplier_Name" value="<?php   echo $value['supplier_name'];?>" id="Supplier_Name" placeholder="Contact Person" required><br/>
								<label>WebSite </label><input type="text" name="website" value="<?php   echo $value['website'];?>" id="website" placeholder="WebSite"><br/>
								
								<label>Mr/Ms <font color="red">*</font> </label><select id="mr_ms" name="mr_ms" style="width:110px;">
									<?php  
									$mr_ms = array('Mr','Ms');

									foreach ($mr_ms as $value_mr_ms) {
										if($value_mr_ms == $value['mr_ms']){
											echo '<option value="'.$value_mr_ms.'" selected>'.$value_mr_ms.'</option>';
										}else{
											echo '<option value="'.$value_mr_ms.'">'.$value_mr_ms.'</option>';
										}
									}
									?>
								</select><br/>
								<input type="hidden" name="rand_code_" id="rand_code_" value="<?php   echo $value['rand_code'];?>">
								<label>Supplier Code <font color="red">*</font> </label><input type="text" name="Suppliers_Code" value="<?php   echo $value['supplier_code'];?>" id="Suppliers_Code" readonly required>
										
								<br/>
								<label>GST IN <font color="red">*</font> </label><input type="text" name="gst_number" id="gst_number" placeholder="GST IN" value="<?php   echo $value['gst_number'];?>" pattern=".{15,15}" title="Only 15 Characters" >
							<!--</div>
							
							<div style="float:left;width:50%;">-->
								<label>Department Name </label><input type="text" name="Department_Name" value="<?php   echo $value['department_name'];?>" id="Department_Name" placeholder="Department Name."><br/>
								
								<label>Address <font color="red">* (don't put country,state,city,pincode)</font> </label><textarea name="Address" id="Address" placeholder="Address" required><?php   echo $value['address'];?></textarea><br/>
								<label>Area / Location </label><input type="text" name="Area_Location" value="<?php   echo $value['area'];?>" id="Area_Location" placeholder="Area / Location" ><br/>
								<label>Supplier Mobile <font color="red">*</font> </label><input type="text" name="Supplier_Mobile" value="<?php   echo $value['supplier_mobile'];?>" id="Supplier_Mobile" placeholder="Supplier Mobile.."><br/>
								<label>Supplier Email <font color="red">*</font> </label><input type="text" name="Supplier_Email" value="<?php   echo $value['supplier_email'];?>" id="Supplier_Email" placeholder="Supplier Email" required><br/>
								
							</div>

							<div style="float:left;width:50%;">
								<label>Ref No </label><input type="text" name="Ref_No" id="Ref_No" value="<?php   echo $value['ref_no'];?>" placeholder="Ref No."><br/>
								<label>Country </label>
										<span id="Span_Country_Name">
										<select id="Country_Name" name="Country"><option value="India">India</option></select>
										</span>
										<br/>
										<label>State </label>
										<span id="Span_State_Name">
										<select id="State_Name" name="State" onchange="get_state_code(this.value)"><option value="">SELECT STATE</option><option value="Tamil Nadu">Tamil Nadu</option></select>
										</span><br/>
										<label>State Code </label><input type="text" name="state_code" id="state_code" placeholder="State Code" value="<?php   echo $value['state_code']?>"><br/>
										<label>City </label>
										<span id="Span_City_Name">
										<select id="City_Name" name="City"><option value="Chennai">Chennai</option></select>
										</span><br/>
										<label>Pin Code <font color="red">*</font> </label><input type="number" name="Pin_Code" value="<?php   echo $value['pin_code'];?>" id="Pin_Code" placeholder="Pin Code" ><br/>	
										
							</div>

							<div style="float:left;width:50%;">
								
								<label>Landline Number </label><input type="text" name="Landline_Number" value="<?php   echo $value['landline_number'];?>" id="Landline_Number" placeholder="Landline Number"><br/>
								<label>Landmark </label><input type="text" name="Landmark" id="Landmark" value="<?php   echo $value['landmark'];?>" placeholder="Landmark"><br/>
								<label>Fax </label><input type="text" name="Fax" id="Fax" value="<?php   echo $value['fax'];?>" placeholder="Fax"><br/>

								<label>Supplier Bank Name </label><input type="text" name="bank" id="bank" value="<?php   echo $value['bank']; ?>" placeholder="Bank Name"><br/>
					<label>Bank Branch </label><input type="text" name="branch" id="branch" value="<?php   echo $value['branch']; ?>" placeholder="Bank Branch"><br/>
					<label>A/C No </label><input type="text" name="account_no" id="account_no" value="<?php   echo $value['account_no']; ?>" placeholder="Account No"><br/>
					<label>A/C Type </label><input type="text" name="account_type" id="account_type" value="<?php   echo $value['account_type']; ?>" placeholder="Account Type"><br/>
					<label>IFSC COde </label><input type="text" name="ifsc_code" id="ifsc_code" value="<?php   echo $value['ifsc_code']; ?>" placeholder="IFSC CODE"><br/>
								
								<label>Add <font color="red">*</font></label><a id="Customise">Customise</a><br/>
								<input type="hidden" id="Customise_">
								<table id="data_border" class="Customise_data_table" style="border-collapse: collapse;">
									<thead>
										<tr>
											<td class="main_span" style="width:7.5%;">Mr Or Ms</td><td class="main_span" style="width:27.5%;">Person Name</td><td class="main_span" style="width:19.72%;">Email</td><td class="main_span" style="width:7.5%;">Mobile</td><td class="main_span" style="width:10%;">Actions</td>
										</tr>
									</thead>
									<tbody id="Customer_Details_Data_Div__">
										<?php  
										
										$data = $this->Supplier_Data;
										$mails = $data['Suppliers_Multiple_Emails_Data'];
									
											foreach ($mails as $keyx) {
												echo '<tr>';
												echo '<td class="data_span">'.$keyx['mr_ms'].'</td>';
												echo '<td class="data_span">'.$keyx['name'].'</td>';
												echo '<td class="data_span">'.$keyx['email'].'</td>';
												echo '<td class="data_span">'.$keyx['mobile'].'</td>';
												echo '<td class="data_span"><a href="'.URL.'Supplier_Add/Units_Delete/'.$keyx['s_m_d_id'].'---'.$keyx['supplier_code'].'"><i class="fa fa-trash-o delete"></i></a></td>';
												echo '</tr>';
											}
										
										?>
									</tbody>
								</table><br/>
								<label>Select </label>
								<select id="Products">
									<option value="">Products</option>
									<option value="Items">Items</option>
								</select>
								<table id="data_border" class="items_data_table" style="border-collapse: collapse;">
									<thead>
										<tr>
											<td class="main_span" style="width:7.5%;">Item Name</td><td class="main_span" style="width:27.5%;">Description</td><td class="main_span" style="width:19.72%;">Brands</td><td class="main_span" style="width:7.5%;">SUP Code</td><td class="main_span" style="width:10%;">Actions</td>
										</tr>
									</thead>
									<tbody id="items_Details_Data_Div_">
										<?php  
										if(count($this->Supplier_Data['Supplier_Items']) == 0){

										}else{
											foreach ($this->Supplier_Data['Supplier_Items'] as $value_s_m_e_d) {
												echo '<tr class="'.$value_s_m_e_d['i_id'].'">';
												echo '<td class="data_span">'.$value_s_m_e_d['item_name'].'</td>';
												echo '<td class="data_span">'.$value_s_m_e_d['item_description'].'</td>';
												echo '<td class="data_span">'.$value_s_m_e_d['brands'].'</td>';
												echo '<td class="data_span">'.$value_s_m_e_d['suppliers_code'].'</td>';
												echo '<td class="data_span"><a style="cursor: pointer;" id="i_d_delete" rel="'.$value_s_m_e_d['i_id'].'"><i class="fa fa-trash-o delete"></i></a></td>';
												echo '</tr>';
											}
										}
										?>
									</tbody>
								</table><br/>
								<label></label><input type="submit" id="save_company" value="UpDate Supplier" name="save_data" class="btn btn-blue btn-block">
								<input type="hidden" id="Customise_">

								
							</div>
						
						<?php  	
					}
				?>
			</form>
		</div>
	</div>
	
</div>


<script>
	function send_data_to_db_custmor(values){
	$.getJSON(URL+"Supplier_Add/supplier_data_send_to_db/?"+values, function (data) {
		$('#Customer_Details_Data_Div__').html('');
		$.each(data, function(i, itam){
			$('#Customer_Details_Data_Div__').append('<tr class="'+data[i].s_m_d_id+'"><td class="data_span">'+data[i].mr_ms+'</td><td class="data_span">'+data[i].p_name+'</td><td class="data_span">'+data[i].email+'</td><td class="data_span">'+data[i].mobile_number+'</td><td class="data_span"><a href="'+URL+'Supplier_Add/Units_Delete/'+data[i].s_m_d_id+'---'+data[i].supplier_code+'" id="s_e_d_delete" rel="'+data[i].s_m_d_id+'"><i class="fa fa-trash-o delete"></i></a></td></tr>');
		});
	});
}

function validatenumber(el) {
  var regex = /^[0-9]*(?:\.\d{1,2})?$/; 
   var mobile_ = $('input.mobile_'+el).val();   // allow only numbers [0-9] 
  if(mobile_ == '' || mobile_ == null){
  	alert('Empty number..');
  	$('input.mobile_'+el).css('border','1px solid red');
  	return false;
  }else if(!regex.test(mobile_) ) {
      alert('invalid number..');
      $('input.mobile_'+el).css('border','1px solid red');
      return false;
  }else{
  	  $('input.mobile_'+el).css('border','1px solid green');
      $('a#save_email_data_').slideDown();
      return true;
  }
}
 function isValidEmailAddress(emailAddress) {
    var pattern = /^\b[A-Z0-9._%-]+@[A-Z0-9.-]+\.[A-Z]{2,4}\b$/i;
   	var email_ = $('.email_'+emailAddress).val();
    if(email_ == '' || email_ == null){
    	alert('Empty email..');
    	$('.email_'+emailAddress).css('border','1px solid red');
        return false;
    }else if(!pattern.test(email_)) {
	    alert('invalid email..');
	    $('.email_'+emailAddress).css('border','1px solid red');
        return false;
	}else{
		$('.email_'+emailAddress).css('border','1px solid green');
       	$('a#save_email_data_').slideDown();
        return true;
	}
}
$(document).ready(function(){
	$(document).on('click','a.can_sty',function(){
	    var ids = $(this).attr('rel');
	    $('div.emai_'+ids+', .'+ids).remove();
	});
	$(document).on('click','#Cancel_email_form',function(){
	    $('#lb-back').fadeOut();
	    $('.s-t-t').fadeOut();
	});
	$(document).on('click','a#save_email_data_',function(){
	     var Company_Code = $('#rand_code_').val();
	     var Suppliers_Code=$('#Suppliers_Code').val();
	     var r = confirm("Are you sure you want to save!");
	     if (r == true) {

	        $('#Add_Emails_Display_Div').html('');

	        var mr_ms_ = '';
	        $("input#mr_ms_").each(function(){
	        	var ids_ = $('input#idval').val();
	            mr_ms_ += $(this).val()+'____';
	        });

	        var name_ ='';
	        $("input#name_").each(function(){
	        	var ids_ = $('input#idval').val();
	            name_ += $(this).val()+'____';
	        });

	        var emails_ = '';
	        $("input#emails_").each(function(){
	        	var ids_ = $('input#idval').val();
	            emails_ += $(this).val()+'____';
	        });

	        var mobile_ = '';
	        $("input#mobile_").each(function(){
	        	var ids_ = $('input#idval').val();
	            mobile_ += $(this).val()+'____';
	            
	        });
	        
	        all_data_val = 'mr_ms_='+mr_ms_+'&name_='+name_+'&emails_='+emails_+'&mobile_='+mobile_+'&Company_Code='+Company_Code+'&Suppliers_Code='+Suppliers_Code;
	        alert(all_data_val);
	        send_data_to_db_custmor(all_data_val);
	        $('#text_boxs_appends_div').html('<b style="color:green;margin-left: 20px;font-size: 18px;">Successfully Saved..</b>');
	        
	        setTimeout(function(){
	          $('#lb-back').fadeOut();
	          $('.s-t-t').fadeOut();
	          $('#Add_Emails').text('Added');
	          $('table.Customise_data_table').slideDown();
	        }, 1500);
	     }else{
	      return false;
	     }

	  });

$('#Customise').click(function(){
	//	alert();
		$('#lb-back').fadeIn();
			$('.s-t-t').fadeIn();
			$('.s-t-t-hold').html('<div id="How_Many_Members_Div">\
				<br/>\
				<form>\
				<label>How Many Members : </label><input type="text" id="How_Many_Members" name="How_Many_Members"><a id="Add_Fildes" style="margin-left:10px;margin-top:3px;">Add</a>\
				<div id="text_boxs_appends_div"></div><br/>\
				<a class="Cancel" id="Cancel_email_form">Cancel</a><a id="save_email_data_" style="display:inline;" class="Save">Save</a><br/>\
				</form>\
				<br/>\
				</div>');

	});

	$(document).on('click','#Add_Fildes',function(){
	    $('#text_boxs_appends_div').html('<br/><b style="clear: both;color:red;margin-left:10%;">Note : Red colors fildes means values wrong..?</b><div></div>');
	    var How_Many_Members = $('#How_Many_Members').val();
	    var all = +How_Many_Members+ +1;
	    for (var i = 1; i < all; i++) {
	      $('#text_boxs_appends_div').append('<br class="'+i+'"/><div style="width:500px;float:left;" class="emai_'+i+'"><label style="width:100px;">'+i+'. Person </label><select id="mr_ms" class="'+i+'" style="width:70px;"><option value="Mr">Mr</option><option value="Ms">Ms</option></select><input type="hidden" id="idval" value="'+i+'"><input type="hidden" value="Mr" id="mr_ms_" class="mr_ms_input_'+i+'"><input type="text" id="name_" placeholder="Name.." class="name_'+i+'"><input type="text" placeholder="Email.." onfocusout="isValidEmailAddress('+i+');" id="emails_" class="email_'+i+'"><input type="text" style="margin-left:180px;" placeholder="Mobile.." onkeyup="validatenumber('+i+');" id="mobile_" class="mobile_'+i+'"> <a class="can_sty" rel="'+i+'">X</a></div><div class="ui-widget" id="data_display_'+i+'"></div><br class="'+i+'"/>');
	    }
	  });
	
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
	$('#Span_State_Name').html('<select id="State_Name" name="State"><option value="">State</option></select>');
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
