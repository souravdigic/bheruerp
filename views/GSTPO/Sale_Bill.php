<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery-ui.js"></script>




<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css">
<style type="text/css">
	br{
		clear: both;
	}
</style>
<script type="text/javascript" src="<?php   echo URL;?>views/GSTPO/js/entry_edit.js"></script>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  GSTPO Bill </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>GSTPO"><i class="fa fa-align-justify"></i>Purcahse Order Details</a>
		<a href="<?php   echo URL;?>GSTPO/Sale_Bill" class="prese"><i class="fa fa-plus"></i>Purcahse Order Add</a>
		<a><i class="fa fa-wrench"></i>Purcahse Order Edit</a>
	</div>
	<div id="data_div">

	<div id="data_border" style="width:100%;float:left;border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
		<br/>
			<label for="Name_Mobile">Supplier Name <font color="red">*</font> </label><input type="text" id="Name_Mobile" placeholder="Supplier.." name="Name_Mobile">
		<div class="ui-widget" id="data_display">
		</div>
		<br/><br/>
	</div>
	
	
	<br/>
	<form action="<?php   echo URL;?>GSTPO/Invoice_Save" method="POST" enctype="multipart/form-data">
		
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
		<label>GSTPO Date <font color="red">*</font> </label><input type="text" value="<?php   echo date('d-m-Y');?>" name="gstpo_date" id="GSTPO_Date" placeholder="Date.."><br/><br/><br/>
	
				<input type="hidden" value="<?php   echo rand(0,91020999);?>" id="rad_code" name="rad_code"> 
		

	
		<br style="clear: both;"/>
		<h3>Item Add</h3>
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
					<label>TOTAL<font color="red">*</font> </label><input type="text"  id="Total_Amount" value="" readonly=""><br/>
					<!--<label>VAT <font color="red">*</font> </label>--><input onkeypress="return isNumberKey(event)" type="hidden" value="0" name="Sales_Tax" id="Sales_Tax" placeholder="VAT.." autocomplete="off" required>
					<!--<label>CST <font color="red">*</font> </label>--><input onkeypress="return isNumberKey(event)" type="hidden" value="0" name="CST" id="CST" placeholder="CST.."><br/>				
					<label>P&F <font color="red">*</font> </label><input type="text" name="P_and_F" id="P_and_F" value="0" placeholder="P&F.." onkeyup="get_total()"><br/>
					<label>Transport <font color="red">*</font> </label><input type="text" name="Transport" value="0" id="Transport" value="0" placeholder="Transport.." onkeyup="get_total()"><br/>
					
					<label>Unload </label><input type="text" name="Unload" id="Unload" value="0" placeholder="Unload.." onkeyup="get_total()"><br/>
					<label>Req No <font color="red">*</font> </label><input type="text" name="Req_No" id="Req_No" placeholder="Req No.."><br/>
					
					<label>N.B. <font color="red">*</font> </label><textarea name="N_B" id="N_B" placeholder="Enter some text here" required></textarea><br/>
				
				</div>
				
				<div style="float:left;width:50%;">
					<!--<label>ED <font color="red">*</font> </label>--><input type="hidden" name="ED" id="ED" value="0" placeholder="ED.."><br/>
					<label>Loding Charge </label><input type="text" name="Loding_Charge" value="0" id="Loding_Charge" placeholder="Loding Charge.." onkeyup="get_total()"><br/>
					<label>Crec & Commiss </label><input type="text" name="Crec_Commiss" value="0" id="Crec_Commiss" placeholder="Crec & Commiss.." onkeyup="get_total()"><br/>

					<!---<label>Fax No </label>--><input type="hidden" name="Fax_No" id="Fax_No" value="0" placeholder="Fax No.."><br/>
					<label>OUR REF NO <font color="red">*</font> </label><input type="text" name="OUR_REF_NO" id="OUR_REF_NO" placeholder="OUR REF NO.."><br/>
					<label>For <font color="red">*</font> </label>
					<select name="For" required>
					<?php  
						foreach ($this->company_details as $value_c_d) {
							echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
						}
					?>
					</select><br/>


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
                                  $("#payment_type_html").html('<label>Credit Amount</label><input type="text" id="credit_amount" readonly>');

                                 $("#payment,#payment_html,#payment_html1").css("display","none");
                                 	$("#payment_label").css("display","none");

                                 	 $("#payment1_html").html('');
                                    $("#payment_html").html('');
                                       $("#payment_actual_id").val('');
                                  	var rad_code=$("#rad_code").val();
	//alert(rad_code);
	$.ajax({
       url:URL+'/GSTPO/get_item_total/'+rad_code,
       type:"POST",
       dataType:"json",
       success:function(res)
       {
       	var item_total=res.total;
       	//alert(item_total);
         	var Loding_Charge=clean($("#Loding_Charge").val());
       	 	var Crec_Commiss=clean($("#Crec_Commiss").val());
       	  	var Transport=clean($("#Transport").val());
       	   	var Unload=clean($("#Unload").val());
       	  var P_and_F=clean($("#P_and_F").val());

       	  var pf_amount=(parseFloat(item_total)*parseFloat(P_and_F))/100;
//alert(pf_amount);
       	  var total=parseFloat(item_total)+parseFloat(pf_amount)+parseFloat(Loding_Charge)+parseFloat(Crec_Commiss)+parseFloat(Transport)+parseFloat(Unload);
       	  //alert(total);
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
						
				</div><br style="clear: both;"/>

				<label></label><input type="submit" value="Save Bill" style="width:15%;" id="Save_Sale_Bill" class="btn btn-blue btn-block">
		</div>
		</form>
	</div>
	
</div>

<SCRIPT language=Javascript>
	//var obj='[{"value":"CASH","item":[{"value":"ChashAmount","item":"0"}]} ]';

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
       success:function(res)
       {
       	var item_total=res.total;
       	//alert(item_total);
       	var Loding_Charge=clean($("#Loding_Charge").val());
       	 	var Crec_Commiss=clean($("#Crec_Commiss").val());
       	  	var Transport=clean($("#Transport").val());
       	   	var Unload=clean($("#Unload").val());
       	  var P_and_F=clean($("#P_and_F").val());

       	  var pf_amount=(parseFloat(item_total)*parseFloat(P_and_F))/100;
//alert(pf_amount);
       	  var total=parseFloat(item_total)+parseFloat(pf_amount)+parseFloat(Loding_Charge)+parseFloat(Crec_Commiss)+parseFloat(Transport)+parseFloat(Unload);
       	  //alert(total);
       	  $("#Total_Amount").val(total);
       	  $("#credit_amount").val(total);
       	   $("[name='ChashAmount']").val(total);
         $("[name='ChequeAmount']").val(total);
       }
	});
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
});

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

       function isNumberKey(evt)
       {
          var charCode = (evt.which) ? evt.which : evt.keyCode;
          if (charCode != 46 && charCode > 31 
            && (charCode < 48 || charCode > 57))
             return false;

          return true;
       }
       //-->
       $(function(){
       	$(document).on('change','#Payment',function(){
       		var Payment_Cat = $(this).val();
       		if(Payment_Cat == 'credit'){
       			$('#Payment_Values').html('<label>Credit Date <font color="red">*</font> </label><input type="text" style="width:100px;" name="date_credit" id="date_credit" required><br/><label>Advance <font color="red">*</font> </label><input type="text" name="Credit_Advance_Amount" id="Credit_Advance_Amount" onkeypress="return isNumberKey(event)" value="0" required>');
       			$( "#date_credit" ).datepicker({ dateFormat: 'yy-mm-dd', minDate:new Date()}).datepicker("setDate", new Date());

       		}else if(Payment_Cat == 'cash'){
       			$('#Payment_Values').html('');
       		}else if(Payment_Cat == 'cheque'){
				$('#Payment_Values').html('<label>Cheque Info <font color="red">*</font> </label><input type="text" name="cheque_info_credit" id="cheque_info_credit" required><br/><label>Amount <font color="red">*</font> </label><input type="text" name="cheque_amount" id="cheque_amount" onkeypress="return isNumberKey(event)" required>');
       		}
       	});
       	/*$(document).on('click','#Save_Sale_Bill',function(){
       		//alert();
       		var Payment_Cat = $('#Payment').val();
       		
       		if(Payment_Cat == '' || Payment_Cat == null){
       			alert('Should Select Payment...');
       			return false;
       		}
       	});*/
       });

       function items_data_send_to_db(values){

//alert(URL+"GstSales/add_items_data_save_gst/?"+values);
  $.ajax({
          url: URL+"GstSales/add_items_data_save_gst/?"+values,
          type: 'POST',
          dataType: 'json',
          data: "projects=true",
          async:false,
          success: function (datas) {
          	//alert(datas.msg);
            /*$('#change_class').slideDown();
            $('#change_class').attr('class','Success');
            $('#change_class').html(datas);*/
            get_total();
          }
  });
}
    </SCRIPT>

