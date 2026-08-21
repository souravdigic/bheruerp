<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery-ui.js"></script>
<link href="<?php    echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<style type="text/css">
	br{
		clear: both;
	}
</style>
<script type="text/javascript" src="<?php    echo URL;?>views/GstPurchase/js/entry_edit.js"></script>

<div id="Dashbord_Msg">
	<?php   
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<?php    $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php    $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php    echo URL;?>GstPurchase"><i class="fa fa-align-justify"></i>GstPurchase Bill Details</a>
		<a href="<?php    echo URL;?>GstPurchase/GstPurchase_Bill" class="prese"><i class="fa fa-plus"></i>GstPurchase Bill Add</a>
		<a><i class="fa fa-wrench"></i>GstPurchase Bill Edit</a>
	</div>
	<div id="data_div">

	<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
		<br/>
			<label for="Name_Mobile">Supplier Add <font color="red">*</font> </label><input type="text" id="Name_Mobile" placeholder="Supplier Add.." name="Name_Mobile">
		<div class="ui-widget" id="data_display">
		</div>
		<br/><br/>
	</div>
	<br/>
	
	<form action="<?php    echo URL;?>GstPurchase/GstPurchase_Bill_Save" method="POST" enctype="multipart/form-data">
		
		<h3>Supplier Details</h3>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
				
				<div style="float:left;width:50%;">
					<label>Company Name <font color="red">*</font> </label><input type="text" name="Company_Name" id="Company_Name" placeholder="Company Name"><br/>
					<div id="sup_data_display" style="display:none;">
						<table id="data_border" class="Customise_data_table" style="border-collapse: collapse;">
							<thead>
								<tr>
									<td class="main_span" style="width:10%;">Actions</td><td class="main_span" style="width:7.5%;">Mr Or Ms</td><td class="main_span" style="width:27.5%;">Supplier Name</td><td class="main_span" style="width:19.72%;">Mobile</td><td class="main_span" style="width:7.5%;">Email</td>
								</tr>
							</thead>
							<tbody id="Customer_Details_Data_Div_">

							</tbody>
						</table>
					<br/></div>
					<label class="Supplier_Name">Contact Person <font color="red">*</font> </label><input type="text" name="Supplier_Name" id="Supplier_Name" placeholder="Contact Person"><br/>
					<label class="Supplier_Email">Supplier Email <font color="red">*</font> </label><input type="text" name="Supplier_Email" id="Supplier_Email" placeholder="Supplier Email" required><br/>
					<input type="hidden" style="margin-left:-3px;width:97px;" name="s_d_id" id="s_d_id"/>
					<label class="Supplier_Mobile">Supplier Mobile <font color="red">*</font> </label><input type="text" name="Supplier_Mobile" id="Supplier_Mobile" placeholder="Supplier Mobile.."><br/>
				</div>
				
				<div style="float:left;width:50%;">
					<label>TIN Number </label><input type="text" name="TIN_Number" id="TIN_Number" placeholder="TIN Number"><br/>
					<label>Ref No. </label><input type="text" name="Ref_No" id="Ref_No" placeholder="Ref No"><br/>
					<label>Department Name </label><input type="text" name="Department_Name" id="Department_Name" placeholder="Department Name.."><br/>
					<label>ECC Number </label><input type="text" name="ECC_Number" id="ECC_Number" placeholder="ECC Number"><br/>
					<label>CST Number </label><input type="text" name="CST_Number" id="CST_Number" placeholder="CST Number"><br/>
					<label>Address <font color="red">* (don't put country,state,city,pincode)</font> </label><textarea name="Address" id="Address" placeholder="Address"></textarea><br/>
					<label>Area / Location </label><input type="text" name="Area_Location" id="Area_Location" placeholder="Area / Location"><br/>
					
				</div>

				<div style="float:left;width:50%;">
					<label>Supplier Code <font color="red">*</font> </label><input type="text" name="Supplier_Code" placeholder="Supplier Code" id="Supplier_Code" readonly><br/>
					<input type="hidden" name="Brands" id="Brands">
					<label>Country <font color="red">*</font> </label><span id="Country_Span"><select id="Country" name="Country"><option value="India">India</option></select></span><br/>
					<label>State <font color="red">*</font> </label><span id="State_Span"><select id="State" name="State"><option value="">State</option></select></span><br/>
					<label>City <font color="red">*</font> </label><span id="City_Span"><select id="City" name="City"><option value="">City</option></select></span><br/>
					
				</div>

				<div style="float:left;width:50%;">
					<label>Landline Number </label><input type="text" name="Landline_Number" id="Landline_Number" placeholder="Landline Number"><br/>
					<label>Landmark </label><input type="text" name="Landmark" id="Landmark" placeholder="Landmark"><br/>
					<label>Fax </label><input type="text" name="Fax" id="Fax" placeholder="Fax"><br/>
					<label>Pin Code <font color="red">*</font> </label><input type="number" name="Pin_Code" id="Pin_Code" placeholder="Pin Code"><br/>	
				</div>
				<div id="all_data"></div>
		</div>
		<br />
	
				<input type="hidden" value="<?php    echo rand(0,91020999);?>" id="rad_code" name="rad_code"> 
		

	
		<br style="clear: both;"/>
		<h3>Item Add a</h3>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0;">
			<div id="data_save_ajax" style="display:none;">
			
		<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				
				<span style="float:left;margin-left:680px;"><b>CGST</b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>

				<span style="float:left;margin-left:50px;"><b>SGST</b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>

				<span style="float:left;margin-left:55px;"><b>IGST</b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<br>

				<span style="float:left;margin-left:10px;"><b>HSN/SAC</b><br/><input type="hidden" id="HSN1" style="width:60px;"></span>
				<span style="float:left;margin-left:30px;"><b>Item Description</b><br/><textarea id="Description1" style="width:130px;display:none;"></textarea></span>
				<span style="float:left;margin-left:38px;"><b>Qty</b><br/><input type="hidden" id="Qty1" style="width:50px;"></span>
				<span style="float:left;margin-left:20px;"><b>Unit</b><br/><input type="hidden" id="Unit1" style="width:50px;"></span>
				<span style="float:left;margin-left:21px;"><b>Rate</b><br/><input type="hidden" id="Rate1" value="0" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:20px;"><b>Total</b><br/><input type="hidden" value="0" id="Total1" readonly style="width:70px;"></span>
				<span style="float:left;margin-left:30px;"><b>Discount</b><br/><input type="hidden" value="0" id="Discount1"  style="width:60px;"></span>
				<span style="float:left;margin-left:30px;"><b>Gross</b><br/><input type="hidden" value="0" id="Gross1" readonly style="width:70px;"></span>
				
				<span style="float:left;margin-left:39px;"><b>Rate</b><br/><input type="hidden" id="cRate1" value="0" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:30px;"><b>Amount</b><br/><input type="hidden" id="cAmount1" value="0" placeholder="%" style="width:60px;" readonly ></span>

				<span style="float:left;margin-left:33px;"><b>Rate</b><br/><input type="hidden" id="sRate1" value="0" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:40px;"><b>Amount</b><br/><input type="hidden" id="sAmount1" value="0" placeholder="%" style="width:60px;" readonly ></span>

				<span style="float:left;margin-left:29px;"><b>Rate</b><br/><input type="hidden" id="iRate1" value="0" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:40px;"><b>Amount</b><br/><input type="hidden" id="iAmount1" value="0" placeholder="%" style="width:60px;" readonly ></span>

			</div>
			<div id="sub"></div>

			
			<br style="clear: both;"/>

			<div class="q_yab">
			<input type="hidden"  id="ToTalQty" readonly>
			<input type="hidden"  id="I_ID" value="">
			
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>

				<span style="float:left;margin-left:640px;"><b>CGST</b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>

				<span style="float:left;margin-left:75px;"><b>SGST</b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>

				<span style="float:left;margin-left:80px;"><b>IGST</b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>

				
				<br>

				<span style="float:left;margin-left:10px;"><b>HSN/SAC</b><br/><input type="text" id="HSN" style="width:60px;"></span>

				<span style="float:left;margin-left:10px;"><b>Part No</b><br/><input type="text" id="part_no" style="width:60px;"></span>

				<span style="float:left;margin-left:10px;"><b>Item Description</b><br/><textarea id="Description" style="width:130px;"></textarea></span>
				<span style="float:left;margin-left:10px;"><b>Qty</b><br/><input type="text" id="Qty" style="width:50px;"></span>
				<!--<span style="float:left;margin-left:10px;"><b>Unit</b><br/><input type="text" id="Unit" style="width:50px;" value="0"></span>-->
				<span style="float:left;margin-left:10px;width:50px;"><b>Unit</b><br/><select id="Unit"><option value="Nos">Nos</option><option value="Pcs">Pcs</option><option value="Mtr">Mtr</option></select></span>
				<span style="float:left;margin-left:10px;"><b>Rate</b><br/><input type="text" id="Rate" value="0" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:10px;"><b>Total</b><br/><input type="text" value="0" id="Total" readonly style="width:70px;"></span>
				<span style="float:left;margin-left:10px;"><b>Discount</b><br/><input type="text" value="0" id="Discount"  style="width:60px;"></span>
				<span style="float:left;margin-left:10px;"><b>Gross</b><br/><input type="text" value="0" id="Gross" readonly style="width:70px;"></span>
				
				
                	<span style="float:left;margin-left:10px;"><b>Rate</b><br/><input type="text" id="cRate" value="0" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:10px;"><b>Amount</b><br/><input type="text" id="cAmount" value="0" placeholder="%" style="width:60px;" readonly ></span>

				<span style="float:left;margin-left:10px;"><b>Rate</b><br/><input type="text" id="sRate" value="0" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:10px;"><b>Amount</b><br/><input type="text" id="sAmount" value="0" placeholder="%" style="width:60px;" readonly ></span>

				<span style="float:left;margin-left:10px;"><b>Rate</b><br/><input type="text" id="iRate" value="0" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:10px;"><b>Amount</b><br/><input type="text" id="iAmount" value="0" placeholder="%" style="width:60px;" readonly ></span>

			

			


				<span style="float:left;margin-left:10px;"><a class="btn btn-blue add_style"  onClick="add_click_append();">Add</a></span>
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

					<label>TOTAL</label><input type="text"  value="" id="Total_Amount" readonly=""><br/>

					<input onkeypress="return isNumberKey(event)" type="hidden" name="Sales_Tax" value="0" id="Sales_Tax" placeholder="VAT.." autocomplete="off">
					<input onkeypress="return isNumberKey(event)" type="hidden" name="CST" id="CST" value="0" placeholder="CST.." autocomplete="off">
					<label>Your Order No <font color="red">*</font> </label><input type="text" name="Your_Order_No" value="0" id="Your_Order_No" placeholder="Your Order No.."><br/>
					<label>P & F <font color="red">*</font> </label><input type="text" name="P_F" id="P_F" value="0" placeholder="P&F.." onkeyup="get_total()"><br/>
					<label>Despatched To <font color="red">*</font> </label><input type="text" name="Despatched_To" value="N/A" id="Despatched_To" placeholder="Despatched To.."><br/>			
					<label>Invoice Date <font color="red">*</font> </label><input type="text" name="Invoice_Date" value="<?php   echo date('Y-m-d');?>" required><font color="red"> *Give in Format (YYYY-MM-DD)</font><br/>	
					<label>Remarks <font color="red">*</font> </label><textarea name="Remarks" id="Remarks" placeholder="Remarks.." required></textarea><br/>
						<label>Payment Type <font color="red">*</font> </label>
					<select name="payment_type" required onchange="get_payment_type(this.value)">
						<option value="" selected disabled>Select Payment Type</option>
					<?php  
					$payment_types=array("Credit","Advance","FullPayment");
						foreach ($payment_types as $payment_type) {
							echo '<option value="'.$payment_type.'">'.$payment_type.'</option>';
						}
					?>
					</select><br/>
					<div id="payment_type_html"></div><br/>
					<script type="text/javascript">
						function get_payment_type(val)
						{
							$("#payment_type_html").html('');
                                 if(val=='Credit')
                                 {
                                 	$("#payment,#payment_html,#payment_html1").css("display","none");
                                 	$("#payment_label").css("display","none");

                                 	 $("#payment1_html").html('');
                                    $("#payment_html").html('');
                                       $("#payment_actual_id").val('');
                                      
                                  $("#payment_type_html").html('<label>Credit Amount</label><input type="text" id="credit_amount" readonly>');
                                   $("#payment_type_html").append('<br/><label>Credit Date</label><input type="date" id="credit_date" name="credit_date" >');
                                  	var rad_code=$("#rad_code").val();
	//alert(rad_code);
	$.ajax({
       url:URL+'/GSTPO/get_item_total/'+rad_code,
       type:"POST",
       dataType:"json",
       success:function(res)
       {
       	var item_total=res.total;
        		   	           var Freight=clean($("#Freight").val());
              var Packaging_Charges=clean($("#Packaging_Charges").val());
              var Delivery_Charges=clean($("#Delivery_Charges").val());
          var P_and_F=clean($("#P_F").val());

       	  var pf_amount=(parseFloat(item_total)*parseFloat(P_and_F))/100;
//alert(pf_amount);
       	  var total=parseFloat(item_total)+parseFloat(pf_amount)+parseFloat(Freight)+parseFloat(Packaging_Charges)+parseFloat(Delivery_Charges);
       	  $("#credit_amount").val(total);
       }
	});   
                                 }
                                 else if(val=='Advance')
                                 {
                                 	$("#payment,#payment_html,#payment_html1").css("display","inline");
                                 		$("#payment_label").css("display","inline");
                                  $("#payment_type_html").html('<label>Advance Amount</label><input type="text" id="advance_amount" name="advance_amount">');   
                                 }
                                 else
                                 {
                                 	$("#payment,#payment_html,#payment_html1").css("display","inline");
                                 	$("#payment_label").css("display","inline");
                                 }
						}
					</script>
					
					<label id="payment_label">Payment Method<font color="red">*</font> </label>
					<div id="payment"></div>
<div id="payment_html"></div>
<div id="payment1_html"></div>
					<br/>
				</div>
				
				<div style="float:left;width:50%;">
					<label>L R / R R No <font color="red">*</font> </label><input type="text" name="L_R_R_R_No" value="N/A" id="L_R_R_R_No" placeholder="L R / R R No.."><br/>
					<label>Freight <font color="red">*</font> </label><input type="text" name="Freight" id="Freight" value="0" placeholder="Freight.." onkeyup="get_total()"><br/>

					<label>Sent Through <font color="red">*</font> </label><input type="text" name="Sent_Through" id="Sent_Through" placeholder="Sent Through.." value="N/A"><br/>
					<label>Packaging Charges <font color="red">*</font> </label><input type="text" name="Packaging_Charges" id="Packaging_Charges" value="0" placeholder="Packaging Charges.." onkeyup="get_total()"><br/>
					<input type="hidden" name="ED" id="ED" value="0" placeholder="ED.."><br/>
					<label>Delivery Charges <font color="red">*</font> </label><input type="text" name="Delivery_Charges" id="Delivery_Charges" placeholder="Delivery Charges.." value="0" onkeyup="get_total()"><br/>
					<label>For <font color="red">*</font> </label>
					<select name="For" required>
					<?php   
						foreach ($this->company_details as $value_c_d) {
							echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
						}
					?>
					</select><br/>
					
<label>Supplier Invoice No <font color="red">*</font> </label><input type="text" value="0" name="Supplier_Invoice_No" required>

				</div><br style="clear: both;"/>
				
				<label></label><input type="submit" value="Save Bill" style="width:15%;" id="Save_Quotation" class="btn btn-blue btn-block">
				<br/><br/><br/><br/>
		</div>
		</form>
	</div>
	
</div>

<SCRIPT language=Javascript>

		//var obj='[{"value":"CASH","item":[{"value":"ChashAmount","item":"0","type":"text"},{"value":"CashGivenBySupplier","item":"0","type":"text"},{"value":"CashToBeReturnedToSupplier","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"}]}, {"value":"CREDITCARD","item":[{"value":"Creditcardno","item":"0","type":"text"}]},{"value":"DEBITCARD","item":[{"value":"Debitcardno","item":"0","type":"text"}]},{"value":"IMPS","item":[{"value":"Imps_no","item":"0","type":"text"}]},{"value":"PAYTM","item":[{"value":"Paytmno","item":"0","type":"text"}]},{"value":"CHEQUE","item":[{"value":"Chq_Date","item":"0","type":"date"},{"value":"ChequeNo","item":"0","type":"text"},{"value":"Bank","item":"0","type":"Bank"},{"value":"Branch","item":"0","type":"text"},{"value":"ChequeAmount","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"}]},{"value":"NEFT","item":[{"value":"NeftPayment","item":"0","type":"text"},{"value":"PartPayment","item":"0","type":"text"},{"value":"FullPayment","item":"0","type":"text"},{"value":"Advance","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"},{"value":"Bank","item":"0","type":"Bank"},{"value":"Branch","item":"0","type":"text"},{"value":"UTINo","item":"0","type":"text"}]},{"value":"RTGS","item":[{"value":"RTGSPayment","item":"0","type":"text"},{"value":"PartPayment","item":"0","type":"text"},{"value":"FullPayment","item":"0","type":"text"},{"value":"Advance","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"}]}]';
			var obj='[{"value":"CASH","item":"0"},{"value":"CREDITCARD","item":[{"value":"Creditcardno","item":"0","type":"text"}]},{"value":"DEBITCARD","item":[{"value":"Debitcardno","item":"0","type":"text"}]},{"value":"IMPS","item":[{"value":"Imps_no","item":"0","type":"text"}]},{"value":"PAYTM","item":[{"value":"Paytmno","item":"0","type":"text"}]},{"value":"CHEQUE","item":[{"value":"Chq_Date","item":"0","type":"date"},{"value":"ChequeNo","item":"0","type":"text"},{"value":"Bank","item":"0","type":"Bank"},{"value":"Branch","item":"0","type":"text"},{"value":"ChequeAmount","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"}]},{"value":"NEFT","item":[{"value":"NeftPayment","item":"0","type":"text"},{"value":"PartPayment","item":"0","type":"text"},{"value":"FullPayment","item":"0","type":"text"},{"value":"Advance","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"},{"value":"Bank","item":"0","type":"Bank"},{"value":"Branch","item":"0","type":"text"},{"value":"UTINo","item":"0","type":"text"}]},{"value":"RTGS","item":[{"value":"RTGSPayment","item":"0","type":"text"},{"value":"PartPayment","item":"0","type":"text"},{"value":"FullPayment","item":"0","type":"text"},{"value":"Advance","item":"0","type":"text"},{"value":"NettAmount","item":"0","type":"text"}]}]';


	//var obj='[{"value":"CASH","item":[{"value":"ChashAmount","item":"0"}]} ]';
var obj=JSON.parse(obj);
set_payment(obj);

function clean(val)
{
if(val.trim()=='')
{
val=0;
}
return val;
}
function get_total()
{
  
  var rad_code=$("#rad_code").val();
  //alert(rad_code);
  $.ajax({
       url:URL+'/GSTPO/get_item_total/'+rad_code,
       type:"POST",
       dataType:"json",
       async:false,
       success:function(res)
       {
        var item_total=res.total;
      
            var Freight=clean($("#Freight").val());
              var Packaging_Charges=clean($("#Packaging_Charges").val());
              var Delivery_Charges=clean($("#Delivery_Charges").val());
          var P_and_F=clean($("#P_F").val());

          var pf_amount=(parseFloat(item_total)*parseFloat(P_and_F))/100;
//alert(pf_amount);
          var total=parseFloat(item_total)+parseFloat(pf_amount)+parseFloat(Freight)+parseFloat(Packaging_Charges)+parseFloat(Delivery_Charges);
          //alert(total);
          $("#Total_Amount").val(total);
          $("#credit_amount").val(total);
         $("[name='ChashAmount']").val(total);
         $("[name='ChequeAmount']").val(total);
       }
  });
  
}
  
   function isNumberKey(evt)
   {
      var charCode = (evt.which) ? evt.which : evt.keyCode;
      if (charCode != 46 && charCode > 31 
        && (charCode < 48 || charCode > 57))
         return false;

      return true;
   }
  

  function disable()
{
	//loader_image('start');
	//$("#Save_Sale_Bill").prop('disabled', true);
	//$("#main_form").submit();
	return true;
}

function select_company(id)
{
	loader_image('start');
$.ajax({
url:URL+'GstSales/get_max_invoice_number_by_company/'+id,
type:'POST',
success:function(data){

	$("#Bill_Number").val(data);
	loader_image('end');
}


});

}

function add_click_append()
	  {
           
			count = 1;
         
			var HSN=$('#HSN').val();
			var Description=$('#Description').val();
			var Qty=$('#Qty').val();
			var Unit=$('#Unit').val();
			var Rate=$('#Rate').val();
			var Total=$('#Total').val();
			var Discount=$('#Discount').val();
			var Gross=$('#Gross').val();

			var cRate=$('#cRate').val();
			var cAmount=$('#cAmount').val();
			var sRate=$('#sRate').val();
			var sAmount=$('#sAmount').val();
			var iRate=$('#iRate').val();
			var iAmount=$('#iAmount').val();
          var rad_code=$('#rad_code').val();
            var number = 1 + Math.floor(Math.random() * 999999);
			
		    var part_no=$("#part_no").val();
		   
		   
                
            
       
          $('#data_save_ajax').css('display','block');
          $('.q_yab').css('margin-top','20px');
        


          c_v =  $("div.data_align_span").length+1;
           var data_align_span   = '<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_'+number+'"><span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;" id="s_n">'+HSN+'</span><span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;" id="s_n">'+part_no+'</span><span style="float:left;display:block;width:140px;">'+Description.substr(0, 34)+'</span><span style="float:left;display:block;width:30px;">'+Qty+'</span><span id="qty_" style="float:left;display:block;width:35px;">'+Unit+'</span><span id="rate_" style="float:left;display:block;width:40px;">'+Rate+'</span><span style="float:left;display:block;width:50px;">'+Total+'</span><span style="float:left;display:block;width:70px;">'+Discount+'</span><span style="float:left;display:block;width:70px;">'+Gross+'</span><span style="float:left;display:block;width:50px;" class="total_" id="total_">'+cRate+'</span><span id="all_neet_price_" style="float:left;display:block;width:70px;">'+cAmount+'</span><span style="float:left;display:block;width:50px;" class="total_" id="total_">'+sRate+'</span><span id="all_neet_price_" style="float:left;display:block;width:70px;">'+sAmount+'</span><span style="float:left;display:block;width:50px;" class="total_" id="total_">'+iRate+'</span><span id="all_neet_price_" style="float:left;display:block;width:90px;width:70px;">'+iAmount+'</span><span style="float:left;display:block;width:45px;"><a id="Delete_Item" rel="'+number+'---'+rad_code+'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;"><i class="fa fa-trash-o delete"></i></a></span></div><br/>';
           var count_s = count++;
                $('#sub').append(data_align_span);
                $('#nett_amount').val(total);
                //var values = 'item_id='+number+'&part_number='+item_name+'&item_name='+item_name1+'&qty='+qty+'&rate='+rate+'&Description='+Description+'&Del_Period=0&total='+total+'&rad_code='+rad_code+'&dis='+dis+'&Dis_Price='+Dis_price+'&With_Dis='+With_Price+'&I_ID='+I_ID;
                var values = 'item_id='+number+'&HSN='+encodeURIComponent(HSN)+'&Description='+encodeURIComponent(Description)+'&Qty='+Qty+'&Rate='+Rate+'&Total='+Total+'&Discount='+Discount+'&Gross='+Gross+'&cRate='+cRate+'&cAmount='+cAmount+'&sRate='+sRate+'&sAmount='+sAmount+'&iRate='+iRate+'&iAmount='+iAmount+'&rad_code='+rad_code+'&Unit='+Unit+'&part_no='+encodeURIComponent(part_no);
                //alert(values);

                items_data_send_to_db(values);
                $('#Discount').val('0');
				$('#Total').val('0');
                $('#Gross').val('0');
                $('#Qty').val('');
                $('#Rate').val('0');
               // $('#iRate').val('0');
                $('#iAmount').val('0');
               // $('#sRate').val('0');
                $('#sAmount').val('0');
               // $('#cRate').val('0');
                $('#cAmount').val('0');
                $('#part_no').val('');
                $('#HSN').val('');
                $('#Description').val('');
                $('#Unit').val('0');
      }
  

$(function() {
  $('#HSN').autocomplete({
        source: URL+"Quotation_Entry/Get_Item_Info/",
        minLength: 1,
        focus: function(event, ui) {
          if(ui.item.qty != 0){
            $('#addSpn').slideDown();
          }else{
             $('#addSpn').slideUp();
          }
		  $('#part_no').val(ui.item.PartNo);
		  $('#item_name').val(ui.item.item_name);
          
          $('#Description').val(ui.item.description);
          $('#Unit_Price').val(ui.item.price_);
          $('#Qty').val('1');
          $('#ToTalQty').val(ui.item.qty);
          $('#Total_Price').val(ui.item.price_);

          $('#I_ID').val(ui.item.i_id);
        }

      });

  $("#Name_Mobile_").autocomplete({
        source: URL+"Quotation_Entry/Get_Customer/",
        minLength: 1,
       
        focus: function(event, ui) {
        	if(ui.item.tin_number=='')
        	{
//ui.item.tin_number='00';
        	}
          $('#Customer_Name').val(ui.item.customer_name);
          $('#Person_Name').val(ui.item.customer_name);
          $('#Company_Name').val(ui.item.company_name);
          $('#Department_Name').val(ui.item.department_name);
          $('#c_d_id').val(ui.item.c_d_id);
          $('#TIN_Number').val(ui.item.tin_number);
          $('#CST_Number').val(ui.item.cst_number);
          $('#GST_Number').val(ui.item.gst_number);
          $('#Pin_Code').val(ui.item.pin_code);
          $('#Ref_No').val(ui.item.ref_no);
          $('#Address').val(ui.item.address);
          $('#Company_Code').val(ui.item.customer_code);
          $('#ECC_Number').val(ui.item.ecc_number);
          $('#Area_Location').val(ui.item.area_location);
          $('#Fax').val(ui.item.fax);
          $('#Email').val(ui.item.email);
          $('#Mobile_Number').val(ui.item.mobile_number);
          $('#Landline_Number').val(ui.item.landline_number);
          var country = ui.item.country;
          var state = ui.item.state;
          var city = ui.item.city;
		 
		  
		   $("#Country").val(country);  
		  get_state(country,state);
		  get_city(state,city);
          
          if(ui.item.state == 'TamilNadu'){
            $('#Sales_Tax').val('0');
            $('#CST').val('0');
          }else if(ui.item.state == 'Tamil Nadu'){
            $('#Sales_Tax').val('0');
            $('#CST').val('0');
          }else{
            $('#Sales_Tax').val('0');
            $('#CST').val('0');
            
          }
        }

      });


  $("#Item_Search").autocomplete({
        source: URL+"Quotation_Entry/Get_Items/",
        minLength: 1,
       
        focus: function(event, ui) {
          $('#part_number').val(ui.item.item_name);
          $('#Description').val(ui.item.item_description);
          $('#Unit_Price').val(ui.item.item_price);
          $('#item_id').val(ui.item.i_id);
          $('#Qty').val('');
          $('#Total_Price').val('');
        }

      });
  
  function setval()
  {
  	var Rate=$("#Rate").val();
			 var Qty=$("#Qty").val();
			 var Discount=$("#Discount").val();
			 var cRate=$("#cRate").val();
			 var sRate=$("#sRate").val();
			 var iRate=$("#iRate").val();
			 if(Rate=='')
			 {
			 	Rate=0;
			 }
			  if(Qty=='')
			 {
			 	Qty=0;
			 }
			  if(Discount=='')
			 {
			 	Discount=0;
			 }
           
             if(cRate=='')
			 {
			 	cRate=0;
			 }
			  if(sRate=='')
			 {
			 	sRate=0;
			 }
			  if(iRate=='')
			 {
			 	iRate=0;
			 }
          var total=parseFloat(Qty)*parseFloat(Rate);
          var dis=(parseFloat(total)*parseFloat(Discount))/100;
          var gross=parseFloat(total)-parseFloat(dis);

          var cAmount,sAmount,iAmount;
          cAmount=(cRate*gross)/100;
          sAmount=(sRate*gross)/100;
          iAmount=(iRate*gross)/100;
          $("#Total").val(total);
          $("#Gross").val(gross);

$("#cAmount").val(cAmount);
$("#sAmount").val(sAmount);
$("#iAmount").val(iAmount);

 var cRate=$("#cRate").val();
			 var sRate=$("#sRate").val();
			 var iRate=$("#iRate").val();
			 /*if(sRate>0)
			 {
			 	sAmount=(sRate*gross)/100;
			 	$("#cAmount").val(sAmount);
			 	$("#cRate").val(sRate);
			 }
			 if(iRate>0)
			 {
			 	iAmount=(iRate*gross)/100;
			 		$("#cAmount").val(iAmount);
			 	$("#cRate").val(iRate);
			 }*/
  }

  $('#Qty').keyup(function(){
  
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
       
        if(numberRegex.test(str)) {
          
			 setval();

        }else{
            $('#addSpn').slideUp();
            
            return false;
        }
  });
   $('#Rate').keyup(function(){
  
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
       
        if(numberRegex.test(str)) {
          
			 setval();

        }else{
            $('#addSpn').slideUp();
            
            return false;
        }
  });
   $('#Discount').keyup(function(){
  
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
       
        if(numberRegex.test(str)) {
          
			 setval();

        }else{
            $('#addSpn').slideUp();
            
            return false;
        }
  });
   $('#cRate').keyup(function(){
  
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
       
        if(numberRegex.test(str)) {
          
			 setval();

        }else{
            $('#addSpn').slideUp();
            
            return false;
        }
  });
   $('#sRate').keyup(function(){
  
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
       
        if(numberRegex.test(str)) {
          
           if(str>0)
			 {
			 	//$("#iRate").val('0');
			 	//$("#iAmount").val('0');

			 }
			 setval();
			

        }else{
            $('#addSpn').slideUp();
            
            return false;
        }
  });
   $('#iRate').keyup(function(){
  
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
       
        if(numberRegex.test(str)) {
           if(str>0)
			 {
			 	//$("#sRate").val('0');
			 	//$("#sAmount").val('0');
			 }
			 setval();
			

        }else{
            $('#addSpn').slideUp();
            
            return false;
        }
  });
  $('#Qty').bind('paste', function (e) {
       e.preventDefault();
    });

  $('#Unit_Price').keyup(function(){
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
        if(numberRegex.test(str)) {
            var qty_val = $('#Qty').val();
            var rate_val = $(this).val();
            var all = qty_val*rate_val;
            $('#Total_Price').val(all+'.00');
        }else{
            
            return false;
        }
       
  });
  $('#dis').keyup(function(){
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
          if(str == '' || str == null){
              $('#With_Price').val('0');
              $('#Dis_Price').val('0');
           }else if(numberRegex.test(str)) {
           var Qty = $('#Qty').val();
           var Unit_Price = $('#Unit_Price').val();
           if(Unit_Price == '' || Unit_Price == null){
              alert('Unit Price Can Not Be Empty..?')
              return false;
           }else if(Qty == '' || Qty == null){
              alert('Qty Can Not Be Empty..?');
              return false;
           }else if(str == '0'){
             $('#With_Price').val('0');
             $('#Dis_Price').val('0');
           }else{
              var Total_Price = $('#Total_Price').val();
             
              var Total_Price = $("#Total_Price").val();
              var Dis_Price = (str / 100) * Total_Price;
              var With_Price = Total_Price-Dis_Price;
            /* 
             $('#Total_Price').val(all_unit_amount+all_with_dis);*/
             $('#Dis_Price').val(Dis_Price.toFixed(2));
             $('#With_Price').val(With_Price);
             //$('#With_Dis').val(all_unit_amount);
           }
        }else{
            //$('#Total_Price').val('');
            
            return false;
        }
  });
  $('input#dis_edit').keyup(function(){
     var A_I_M_Id = $(this).attr('class').split('---');
     
     var qty_ = $('#qty_'+A_I_M_Id[0]).val();
     var rate_ = $('#rate_'+A_I_M_Id[0]).val();
     $('a.'+A_I_M_Id[0]).css('display','inline-block');
     //dis_price_edit_
     //with_dis_edit_
     if($(this).val() == '0'){
        $('#dis_price_edit_'+A_I_M_Id[1]).val('0');
        $('#with_dis_edit_'+A_I_M_Id[1]).val('0');
        //$('a.'+A_I_M_Id[0]).css('display','none');
     }else if($(this).val() == ''){
        $('#dis_price_edit_'+A_I_M_Id[1]).val('0');
        $('#with_dis_edit_'+A_I_M_Id[1]).val('0');
        //$('a.'+A_I_M_Id[0]).css('display','none');
     }else{
        
        var Total_Price = $("#total_"+A_I_M_Id[0]).val();
        var Dis_Price = ($(this).val() / 100) * Total_Price;
        var With_Price = Total_Price-Dis_Price;
        $('#dis_price_edit_'+A_I_M_Id[1]).val(Dis_Price.toFixed(2));
        $('#with_dis_edit_'+A_I_M_Id[1]).val(With_Price.toFixed(2));
       
     }
  });


  $('span#qty_input input').keyup(function(){
     var A_I_M_Id = $(this).attr('class').split('---');

     var ToTalQty = $('#tqty_v_'+A_I_M_Id[0]).val();
     $('a.'+A_I_M_Id[0]).css('display','inline-block');

     var qty_ = $('#qty_'+A_I_M_Id[0]).val();
     var rate_ = $('#rate_'+A_I_M_Id[0]).val();
     
    
        var all = qty_*rate_;
        $("#total_"+A_I_M_Id[0]).val(all);

        if($('.dis_edit .'+$(this).attr('class')).val() == '0'){
            $('#dis_price_edit_'+A_I_M_Id[1]).val('0');
            $('#with_dis_edit_'+A_I_M_Id[1]).val('0');
            
            
         }else if($('.dis_edit .'+$(this).attr('class')).val() == ''){
            $('#dis_price_edit_'+A_I_M_Id[1]).val('0');
            $('#with_dis_edit_'+A_I_M_Id[1]).val('0');
            
            
         }else{

            var Total_Price = $("#total_"+A_I_M_Id[0]).val();
            var Dis_Price = ($('.dis_edit .'+$(this).attr('class')).val() / 100) * Total_Price;
            var With_Price = Total_Price-Dis_Price;
            $('#dis_price_edit_'+A_I_M_Id[1]).val(Dis_Price.toFixed(2));
            $('#with_dis_edit_'+A_I_M_Id[1]).val(With_Price.toFixed(2));
           
         }
    

  });

  $('span#rate_input input').keyup(function(){
     var A_I_M_Id = $(this).attr('class').split('---');


     var qty_ = $('#qty_'+A_I_M_Id[0]).val();
     var rate_ = $('#rate_'+A_I_M_Id[0]).val();
     
     var all = qty_*rate_;
     $("#total_"+A_I_M_Id[0]).val(all);
     $('a.'+A_I_M_Id[0]).css('display','inline-block');
     //dis_price_edit_
     //with_dis_edit_
     if($('.dis_edit .'+$(this).attr('class')).val() == '0'){
        $('#dis_price_edit_'+A_I_M_Id[1]).val('0');
        $('#with_dis_edit_'+A_I_M_Id[1]).val('0');
       
        
     }else if($('.dis_edit .'+$(this).attr('class')).val() == ''){
        $('#dis_price_edit_'+A_I_M_Id[1]).val('0');
        $('#with_dis_edit_'+A_I_M_Id[1]).val('0');
       
        
     }else{
      

        var Total_Price = $("#total_"+A_I_M_Id[0]).val();
        var Dis_Price = ($('.dis_edit .'+$(this).attr('class')).val() / 100) * Total_Price;
        var With_Price = Total_Price-Dis_Price;
        $('#dis_price_edit_'+A_I_M_Id[1]).val(Dis_Price.toFixed(2));
        $('#with_dis_edit_'+A_I_M_Id[1]).val(With_Price.toFixed(2));
       
     }
  });


    
      
    $(document).on('click','#Save_Items',function(){
      var item_code = $(this).attr('rel').split('---');
      var Qty = $('#qty_'+item_code[1]).val()
      var ToTalQty = $('#tqty_v_'+item_code[1]).val()

     
          var r = confirm("Are You Sure You Want To Update This Row!");
          if (r == true) {
                var Item_Main_Id = item_code[0];
                var Item_Id = item_code[1];
                var Item_Name = $('#item_name_'+item_code[1]).val().split('#').join('_yash_').split('+').join('_plus_').split('&').join('_and_').split('%').join('_percentage_');
                
                var Rate = $('#rate_'+item_code[1]).val();
                var Description = $('#description_'+item_code[1]).val().split('#').join('_yash_').split('+').join('_plus_').split('&').join('_and_').split('%').join('_percentage_');
                var Total = $('#total_'+item_code[1]).val();
                var Rad_Code = item_code[2];
                var Dis = $('.dis_edit .'+item_code[1]+'---'+item_code[0]).val();
                var Dis_price = $('#dis_price_edit_'+item_code[0]).val();
                var With_Price = $('#with_dis_edit_'+item_code[0]).val();
                
                var values = 'item_id='+Item_Id+'&item_name='+Item_Name+'&qty='+Qty+'&rate='+Rate+'&description='+Description+'&del_period=0&total='+Total+'&rad_code='+Rad_Code+'&dis='+Dis+'&dis_price='+Dis_price+'&with_dis='+With_Price+'&Item_Main_Id='+Item_Main_Id+'&TqtyValues='+ToTalQty;
                items_data_update_to_db(values);
          }else{
            return false;   
          }

       
    });

    $(document).on('click','div.data_align_span a#Delete_Item',function(){
      var id = $(this).attr('rel');
      var r = confirm("Are you sure you want to delete!");
      if (r == true) {
        c_v =  $("input#add_item_id").length;
        var id_val = id.split('---');
        $('#data_align_span_'+id_val[0]).remove();
        //s_n
        count_sn = 1;
        $("span#s_n").each(function(){
          var c_val = count_sn++;
          $(this).text(c_val);
        });
        var sum = 0;
        $("span.total_").each(function(){
            value = $(this).text();
            value = parseFloat(value) || 0;
            sum += value;
        });
       $('#nett_amount').val(sum+'.00');
        if(c_v == 1){
          location.reload();
        }
        item_delete_(id);
      } else {
          return false;
      }

    });

  $('#Add_Fildes').click(function(){
    $('#text_boxs_appends_div').html('');
    var How_Many_Members = $('#How_Many_Members').val();
    var all = +How_Many_Members+ +1;
    for (var i = 1; i < all; i++) {
      $('#text_boxs_appends_div').append('<div style="width:500px;float:left;" class="emai_'+i+'"><label>Email '+i+'</label><input type="text" id="append_emails_" class="'+i+'"> <a class="can_sty" rel="'+i+'">X</a></div><div class="ui-widget" id="data_display_'+i+'"></div>');
    }
  });
  
  $(document).on('click','a.can_sty',function(){
   var ids = $(this).attr('rel');
    $('div.emai_'+ids).remove();
  });
  $(document).on('click','#Cancel_email_form',function(){
       $('#lb-back').fadeOut();
       $('.s-t-t').fadeOut();
  });
  
  $(document).on('click','a#Add_Emails',function(){
       $('#lb-back').fadeIn();
       $('.s-t-t').fadeIn();
  });

  $(document).on('click','a#save_email_data_',function(){
     var rand_code = $('#rad_code').val();
     var r = confirm("Are you sure you want to save!");
     if (r == true) {
        var count = 0;
        var all_email_data_ = '';
        $('#Add_Emails_Display_Div').html('');
        $("input#append_emails_").each(function(){
          $('#Add_Emails_Display_Div').append('<div><a id="file_name_" style="width:300px;">'+$(this).val()+'</a></div>');
            var value = $(this).val()+'____';
            all_email_data_ += value;
            count++;
        });
        all_data_val = 'values='+all_email_data_+'&rand_code='+rand_code+'&count_='+count;
        send_data_to_db(all_data_val);
        $('#How_Many_Members_Div').html('<b style="color:green;margin-left: 20px;font-size: 18px;">Successfully Saved..</b>');
        
        setTimeout(function(){
          $('#lb-back').fadeOut();
          $('.s-t-t').fadeOut();
          $('#Add_Emails').text('Added');
        }, 2000);
     }else{
      return false;
     }

  });
  
  $(document).on('click','#Delete_Emails',function(){
    var Delete_Emails = $(this).attr('rel');
    var r = confirm("Are you sure you want to Delete!");
    if (r == true) {
       delete_emails_db_(Delete_Emails);
       $('div.'+Delete_Emails).remove();
    }else{
       return false;
    }
  });
  $(document).on('click','#Delete_Catalog_File',function(){
    var Delete_Catalog_File = $(this).attr('rel');
    var title = $(this).attr('title');
    var values = 'id='+Delete_Catalog_File+'&title='+title
    var r = confirm("Are you sure you want to Delete!");
    if (r == true) {
        delete_catalog_file_db_(values);
        $('div.'+Delete_Catalog_File).remove();
    }else{
       return false;
    }
  });

  
});

function getData(url) {
    var data;
    $.ajax({
        async: false, //thats the trick
         url: URL+"json/email_coki_data.json",
        dataType: 'json',
        success: function(response){
           data = response;
        }
    });
    return data;
}

function send_data_to_db(values){
  $.ajax({
          url: URL+"Quotation_Entry/add_emails_/?"+values,
          type: 'POST',
          success: function (datas) {
            /*$('#change_class').slideDown();
            $('#change_class').attr('class','Success');
            $('#change_class').html(datas);*/
          }
  });
}

function items_data_send_to_db(values){

//alert(URL+"GstSales/add_items_data_save_gst/?"+values);
  $.ajax({
          url: URL+"GstSales/add_items_data_save_gst/?"+values,
          type: 'POST',
          dataType: 'json',
          data: "projects=true",
          success: function (datas) {
            /*$('#change_class').slideDown();
            $('#change_class').attr('class','Success');
            $('#change_class').html(datas);*/
            get_total();
          }
  });
}
function items_data_update_to_db(values){

  $.ajax({
          url: URL+"Quotation_Entry/add_items_data_update/?"+values,
          type: 'POST',
          success: function (datas) {
            /*$('#change_class').slideDown();
            $('#change_class').attr('class','Success');
            $('#change_class').html(datas);*/
          }
  });
}
function item_delete_(id){
  $.ajax({
          url: URL+"Quotation_Entry/item_delete_/?id="+id,
          type: 'POST',
          success: function (datas) {
          	get_total();
          }
  }); 
}

function delete_catalog_file_db_(values){
  $.ajax({
          url: URL+"Quotation_Entry/delete_catalog_file_/?"+values,
          type: 'POST',
          success: function (datas) {}
  }); 
}

function delete_emails_db_(id){
  $.ajax({
          url: URL+"Quotation_Entry/delete_emails_/?id="+id,
          type: 'POST',
          success: function (datas) {}
  }); 
}

function slide_down (id,type) {
    $(id).slideDown();
    $(type).css('border','1px solid red');
}
function slide_up (id,type) {
  $(id).slideUp();
  $(type).css('border','1px solid green');
}




function get_city()
{
	
	
	  $("#city").autocomplete({
        source: URL+"Quotation_Entry/Get_city/",
        minLength: 1,
       
        focus: function(event, ui) {
         
            
         
        }

      });
}


function get_state()
{
	
	
	
	  $("#State").autocomplete({
        source: URL+"Quotation_Entry/Get_state/",
        minLength: 1,
       
        focus: function(event, ui) {
         
            
         
        }

      });
}

function calc_total_num()
{
	
   var total_num = $('#nett_amount').val();	
	
  var Sales_Tax = $('#Sales_Tax').val();
  
  var cst = $('#CST').val();
  
  var tax = '';
  
  if(Sales_Tax == '')
  {
	  
	   tax = cst;
  }
  else
  {
	  tax = Sales_Tax;
  }
  
  var amt = parseFloat(tax/100)*parseFloat(total_num)+parseFloat(total_num);
  
  
  
  $('#amount_after_items').val(amt.toFixed(2));
  
  var total_amt = $('#amount_after_items').val();
  
  
  var P_and_F = $('#P_and_F').val();
  
  var ptype = $('#ptype').val();
  
  
  if(ptype=="per")
  {
  var P_and_F_tax = parseFloat(P_and_F/100)*parseFloat(total_amt);
  }
  else
  {
	var P_and_F_tax = parseFloat(P_and_F); 
  }
  var Insurance = $('#Insurance').val();
  
  var itype = $('#itype').val();
  
  if(itype=="per")
  {
  var Insurance_tax = parseFloat(Insurance/100)*parseFloat(total_amt);
  }
  else
  {
	var Insurance_tax = parseFloat(Insurance); 
  }
  
  var ED = $('#ED').val();
  var etype = $('#etype').val();
  
  if(etype=="per")
  {
  var ED_tax = parseFloat(ED/100)* parseFloat(total_amt);
  }
  else
  {
	var ED_tax = parseFloat(ED); 
  }
  
  var Freight = $('#Freight').val();
  var ftype = $('#ftype').val();
  
  if(ftype=="per")
  {
  var Freight_tax = parseFloat(Freight/100)* parseFloat(total_amt);
  }
  else
  {
	var Freight_tax = parseFloat(Freight); 
  }
  
  
 
  
  
  
  var total_tax = parseFloat(tax) + parseFloat(P_and_F_tax) + parseFloat(Insurance_tax) + parseFloat(ED_tax) + parseFloat(Freight_tax);

  var total_amount = parseFloat(total_amt) + parseFloat(total_tax);

  $('#total_num').val(total_amount.toFixed(2));
  	
}
</SCRIPT>