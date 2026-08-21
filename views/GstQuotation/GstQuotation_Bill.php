<link href="<?php       echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<link href="<?php    echo URL;?>views/Quotation_Entry/css/uploadfilemulti.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="<?php       echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php       echo URL;?>public/js/jquery-ui.js"></script>

<script type="text/javascript" src="<?php    echo URL;?>views/Quotation_Entry/js/jquery.fileuploadmulti.min_.js"></script>




<style type="text/css">
	br{
		clear: both;
	}
</style>
<script type="text/javascript" src="<?php       echo URL;?>views/GstQuotation/js/entry_edit.js"></script>

<!-- for loading-->
<script type="text/javascript">
function loader_image(val)
{
  if(val=='start')
  {
    //alert(val);
    $("#modal-overlay1").attr("id","modal-overlay");
    $("#ajaxLoadingBox1").attr("id","ajaxLoadingBox");
  }
  else if(val=='end')
  {
   //alert(val);   
    $("#modal-overlay").attr("id","modal-overlay1");
    $("#ajaxLoadingBox").attr("id","ajaxLoadingBox1");
  }
  
}
</script>
<style>
#modal-overlay {
 
    position: fixed; 
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
   background-color: rgb(0,0,0); 
    background-color: rgba(0,0,0,0.4); 
    opacity: 1;
    filter: alpha(opacity=80);
    z-index:50;

}
#ajaxLoadingBox {
position: fixed;
  top: 30%;
  left: 50%;
  height: 60px;
  width: 60px;
  background: #333 url('<?php       echo URL?>public/images/loading-icon.gif') no-repeat;
  border-radius: 10px;
 background-color: #fefefe;

}
</style>
<div>
  <div id="modal-overlay1">
<div id="ajaxLoadingBox1"></div>
  </div>
  
</div>
<!--End loading-->
<div id="Dashbord_Msg">
	<?php      
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<?php       $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php       $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php       echo URL;?>GstQuotation"><i class="fa fa-align-justify"></i>Quotation Details</a>
		<a href="<?php       echo URL;?>GstQuotation/GstQuotation_Entry" class="prese"><i class="fa fa-plus"></i>Quotation Add</a>
		<!--<a><i class="fa fa-wrench"></i>Quotation Bill Edit</a>-->
	</div>
	<div id="data_div">

	<div id="data_border" style="width:50%;float:left;border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
		<br/>
			<label for="Name_Mobile">Company Name <font color="red">*</font> </label><input type="text" id="Name_Mobile" name="Name_Mobile">
			<a class="btn btn-blue" id="get_data" style="margin-left:5px;color:#fff;">GO</a>
		<div class="ui-widget" id="data_display">
		</div>
		<br/><br/>
	</div>
	
	
	<br/>
	<form action="<?php       echo URL;?>GstQuotation/Quotation_Save" method="POST" enctype="multipart/form-data">
		
		<h3>Customer Details</h3>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
      	<div style="float:left;width:50%;" id="_data_customer_dis">
					
				</div><br/>
			<div style="float:left;width:50%;">
					<label>Company Name </label><input type="text" name="Company_Name" id="Company_Name" placeholder="Company Name">
                     
					<br/>
					
					<label>GST Number </label><input type="text" name="GST_Number" id="GST_Number" placeholder="GST Number" ><br/>
					<input type="hidden" style="margin-left:-3px;width:97px;" name="c_d_id" id="c_d_id"/>


					<label>Quotation Date <font color="red">*</font> </label><input type="text" value="<?php       echo date('d-m-Y');?>" style="width:30%;" name="Quotation_Date" id="Bill_Date" placeholder="Date.."><br/>

					<label style="display: none;">Select State Of Supply <font color="red">*</font> </label>
             <select name="state_of_supply" id="state_of_supply" onchange="select_state_of_supply(this.value)" style="display: none;">
             <option value="">Pls Select State of Supply</option>	
             <?php      foreach($this->states as $key=>$val){?>
             <option value="<?php     echo $key;?>"><?php     echo $key;?></option>
             <?php     }?>
             </select>
             
         </div><div style="float:right;width:50%;">
               <label>Quotation NO <font color="red">*</font> </label>
					<?php      
						
							if(!empty($this->Quotation_Max_Valus)){
								$MAX_VALUE = $this->Quotation_Max_Valus+1;
								echo '<input type="text" name="Quotation_Number" value="'.$MAX_VALUE.'" id="Bill_Number"  placeholder="Quotation NO" required readonly>';	
							}else{
								echo '<input type="text" name="Quotation_Number" value="1" id="Bill_Number"  placeholder="Quotation NO" required readonly>';		
							}
						
					?>
					<br/>
				<label>Price Type <font color="red">*</font> </label>
             <select name="price_type" id="price_type">
             <option value="INR">INR</option>
             <option value="USD">USD</option>
             </select>
				<br/>
<input type="hidden" name="place_of_supply" id="place_of_supply"  placeholder="Place Of Supply"><br/>





				</div>
				
				

		</div>
		<br />

		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
      	<div style="float:left;width:50%;" id="_data_customer_dis">
					
				</div><br/>
			<div style="float:left;width:50%;"><label>Email Subject Text <font color="red">*</font> </label>
<textarea name="email_subject_text"></textarea></div>

			<div style="float:left;width:50%;"><label>Quotation Start text <font color="red">*</font> </label>
<textarea name="quotation_start_text"></textarea></div>
		</div>
	
				<input type="hidden" value="<?php       echo rand(0,91020999);?>" id="rad_code" name="rand_code"> 
		

	
		<br style="clear: both;"/>
		<h3>Item Add</h3>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0;">
			
			<div id="data_save_ajax" style="display:none;">
			<!--<span class="main" style="margin-left:7px;width:40px;border:1px solid #eee;float:left;"><b>S.No.</b></span>
      	   	<span class="main" style="width:240px;float:left;"><b>HSN</b></span>
      	   	<span class="main" style="width:200px;float:left;"><b>Item Description</b></span>
      	   	<span class="main" style="width:45px;float:left;"><b>Qty</b></span>
      	   	<span class="main" style="width:80px;float:left;"><b>Unit</b></span>
      	   	<span class="main" style="width:40px;float:left;"><b>Rate</b></span>

      	   	<span class="main" style="width:80px;float:left;"><b>Total</b></span>
      	   	
      	   	<span class="main" style="width:80px;float:left;"><b>Discount</b></span>
      	   	<span class="main" style="width:100px;float:left;"><b>Gross</b></span>

      	   	<span class="main" style="width:55px;float:left;"><b>Delete</b></span>-->

      	   <span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
                <span style="float:left;margin-left:10px;"><b></b><br/></span>
                <span style="float:left;margin-left:10px;"><b></b><br/></span>
                <span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				
				<span style="float:left;margin-left:650px;"><b>IGST</b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:90px;"><b>CGST</b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:58px;"><b>SGST</b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>

				

				
				<br>
                <span style="float:left;margin-left:10px;"><b>Item</b><br/><input type="hidden" id="HSN1" style="width:50px;"></span>

				<span style="float:left;margin-left:10px;"><b>HSN/SAC</b><br/><input type="hidden" id="HSN1" style="width:50px;"></span>
				<span style="float:left;margin-left:10px;"><b>Item Description</b><br/><textarea id="Description1" style="width:100px;display:none;"></textarea></span>
				<span style="float:left;margin-left:20px;"><b>Qty</b><br/><input type="hidden" id="Qty1" style="width:50px;"></span>
				<span style="float:left;margin-left:13px;"><b>Unit</b><br/><input type="hidden" id="Unit1" style="width:40px;"></span>
				<span style="float:left;margin-left:21px;"><b>Rate</b><br/><input type="hidden" id="Rate1" value="0" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:20px;"><b>Total</b><br/><input type="hidden" value="" id="Total1" readonly style="width:70px;"></span>
				<span style="float:left;margin-left:30px;"><b>Discount</b><br/><input type="hidden" value="" id="Discount1"  style="width:40px;"></span>
				<span style="float:left;margin-left:20px;"><b>Gross</b><br/><input type="hidden" value="" id="Gross1" readonly style="width:70px;"></span>

				<span style="float:left;margin-left:20px;"><b>Rate</b><br/><input type="hidden" id="iRate1" value="" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:20px;"><b>Amount</b><br/><input type="hidden" id="iAmount1" value="" placeholder="%" style="width:60px;" readonly ></span>
				
				<span style="float:left;margin-left:20px;"><b>Rate</b><br/><input type="hidden" id="cRate1" value="" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:20px;"><b>Amount</b><br/><input type="hidden" id="cAmount1" value="" placeholder="%" style="width:60px;" readonly ></span>

				<span style="float:left;margin-left:20px;"><b>Rate</b><br/><input type="hidden" id="sRate1" value="" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:20px;"><b>Amount</b><br/><input type="hidden" id="sAmount1" value="" placeholder="%" style="width:50px;" readonly ></span>
				<span style="float:left;margin-left:20px;"><b>Total</b><br/><input type="hidden" id="sAmount1" value="" placeholder="%" style="width:50px;" readonly ></span>

				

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
				
<span style="float:left;margin-left:745px;"><b>IGST</b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>
				<span style="float:left;margin-left:75px;"><b>CGST</b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>

				<span style="float:left;margin-left:63px;"><b>SGST</b><br/></span>
				<span style="float:left;margin-left:10px;"><b></b><br/></span>

				

				
				<br>
                <span style="float:left;margin-left:10px;"><b>Item</b><br/><input type="text" id="Item_name" style="width:60px;"></span>
                <span style="float:left;margin-left:10px;"><b>Part No</b><br/><input type="text" id="Part_no" style="width:60px;"></span>
				<span style="float:left;margin-left:10px;"><b>HSN/SAC</b><br/><input type="text" id="HSN" style="width:60px;"></span>
				<span style="float:left;margin-left:10px;"><b>Item Description</b><br/><textarea id="Description" style="width:110px;"></textarea></span>
				<span style="float:left;margin-left:10px;"><b>Qty</b><br/><input type="text" id="Qty" style="width:50px;"></span>
				<!--<span style="float:left;margin-left:10px;"><b>Unit</b><br/><input type="text" id="Unit" style="width:50px;" value="0"></span>-->
				<span style="float:left;margin-left:10px;width:40px;"><b>Unit</b><br/><select id="Unit"><option value="Nos">Nos</option><option value="Pcs">Pcs</option><option value="Mtr">Mtr</option></select></span>
				<span style="float:left;margin-left:10px;"><b>Rate</b><br/><input type="text" id="Rate" value="" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:10px;"><b>Total</b><br/><input type="text" value="" id="Total" readonly style="width:70px;"></span>
				<span style="float:left;margin-left:10px;"><b>Discount</b><br/><input type="text" value="" id="Discount"  style="width:60px;"></span>
				<span style="float:left;margin-left:10px;"><b>Gross</b><br/><input type="text" value="" id="Gross" readonly style="width:70px;"></span>
				
				

				

				<span style="float:left;margin-left:10px;"><b>Rate</b><br/><input type="text" id="iRate" value="" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:10px;"><b>Amount</b><br/><input type="text" id="iAmount" value="" placeholder="%" style="width:60px;" readonly ></span>

				<span style="float:left;margin-left:10px;"><b>Rate</b><br/><input type="text" id="cRate" value="" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:10px;"><b>Amount</b><br/><input type="text" id="cAmount" value="" placeholder="%" style="width:60px;" readonly ></span>

				<span style="float:left;margin-left:10px;"><b>Rate</b><br/><input type="text" id="sRate" value="" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:10px;"><b>Amount</b><br/><input type="text" id="sAmount" value="" placeholder="%" style="width:50px;" readonly ></span>
				<span style="float:left;margin-left:10px;"><b>Total</b><br/><input type="text" id="Total_amount" value="" placeholder="%" style="width:50px;" readonly ></span>
               <span style="float:left;margin-left:10px;"><b>Del Period</b><br/><!--<input type="text" id="Del_period" value="" placeholder="" style="width:50px;"  >-->
                 <?php    $del_array=array("1 day","2 days","3 days","4 days","5 days","6 days","7 days","8 days","9 days","1 week","2 weeks","3 weeks","4 weeks","5 weeks","6 weeks","7 weeks","8 weeks","9 weeks","10 weeks","11 weeks","12 weeks","13 weeks","14 weeks","15 weeks","16 weeks","17 weeks","18 weeks","19 weeks","Ex-Stock");?>

                <select id="del_period" style="width:78px;">
                 	<?php     foreach($del_array as $del_val){?>
                        <option value="<?php    echo $del_val; ?>"><?php    echo $del_val; ?></option>
                 	<?php    } ?>
                 </select>

               </span>

			


				<span style="float:left;margin-left:10px;"><a class="btn btn-blue add_style"  onClick="add_click_append();">Add</a></span>
			</div>
			<div style="float:left;">
				<font color="red"><b>Note : You Can Put [%$*-+/'\",.:;!@#^&()-=_] This Special Characters Only</b></font>
			</div>
			<br style="clear: both;"/>
			<!--<input type="text" name="nett_amount" id="nett_amount" readonly style="width:170px;float:right;margin-right:50px;"><label style="float:right;width:100px;">Nett Amount <font color="red">*</font> </label>-->
			 
		</div>
		<div style="float:left;width:50%;">
				<div id="mulitplefileuploader">UPLOAD ATTACHMENTS</div>
	 
				<div id="status"></div>	
				<script>
 
					$(document).ready(function()
					{
					 //alert();
					var settings = {
					    url: URL+"/GstQuotation/Upload_Files/"+$('#rad_code').val(),
					    method: "POST",
					    dataType:"json",
					    allowedTypes:"jpg,png,gif,doc,docx,pdf,zip,xlsx",
					    fileName: "myfile",
					    multiple: false,
					    onSuccess:function(files,data,xhr)
					    {
					    	var data=jQuery.parseJSON(data);
					         $("#status").append("<br/><br/><span style='font-weight:bold;font-size:18px;' id='attachment_span_id_"+data.id+"'>"+data.file_name+"&nbsp;&nbsp;&nbsp;<a href='javascript:void(0)' style='color:red;' onclick='del_file("+data.id+")'>Delete</a></span>");
					        },
					        afterUploadAll:function()
					        {
					                alert("File uploaded!!");
					               
					        },
					    onError: function(files,status,errMsg)
					    {        
					        //$("#status").html("<font color='red'>Upload is Failed</font>");
					        alert("Upload is Failed!!!");
					    }
					}
					$("#mulitplefileuploader").uploadFile(settings);
					 
					});
					</script>
			</div>
		<?php      
			
			/*$totle_sum_ = '20000';

			$p_and_f = '2';
			$p_and_f_total = ($p_and_f / 100) * $totle_sum_;
			
			$totle_sum_p_and_f = $totle_sum_+$p_and_f_total;
			$ed = '10.36';
			$ed_total = ($ed / 100) * $totle_sum_p_and_f;

			$totle_sum_cst_or_vat = $ed_total+$totle_sum_p_and_f;

			$cst_or_vat = '2';
			$cst_or_vat_total = ($cst_or_vat / 100) * $totle_sum_cst_or_vat;
			
			$Freight = '150';
			$Insurance = '1500';
			
			
			echo 'Amount --- Rs. 20000/-<br/>';
			echo 'P&F - 2% - Rs. '.$p_and_f_total.'/- <br/>';
			echo 'ED - 10.36% - Rs. '.$ed_total.'/- <br/>';
			echo 'CST - 2% - Rs. '.$cst_or_vat_total.'/- <br/>';

			$totle_sum = '20000';
			$sum_all = $cst_or_vat_total+$p_and_f_total+$ed_total+$totle_sum;
			$sum_all_ = $sum_all+$Freight+$Insurance;
			
			echo 'Total :- Rs. '.$sum_all.'/-  <br/>';
			echo 'Freight - Rs. '.$Freight.'/- <br/>';
			echo 'Insurance - Rs. '.$Insurance.'/- <br/>';
			$val_m_p = explode('.', round($sum_all_,2));
			if($val_m_p[1] >= '50'){
				$dis_roung_off = '(+) 0.'.$val_m_p[1];
			}else{
				$dis_roung_off = '(-) 0.'.$val_m_p[1];
			}
			echo 'Round Off - Rs. '.$dis_roung_off.'/-<br/>';
			echo 'Grand Total :- Rs. '.number_format(round($sum_all_),2).'/-';
			*/
		?>
		<br style="clear: both;"/>
		<h3>Business Terms</h3>
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<div style="float:left;width:50%;">
					<label>Next Quotation Date <font color="red">*</font> </label><input type="text" readonly style="width:90px;" value="" name="next_quotation_date" id="next_quotation_date"><br/>
					<script type="text/javascript">
						$("#next_quotation_date").datepicker({ dateFormat: 'dd-mm-yy', minDate:new Date()});
					</script>
					<!--<label>Sales Tax <font color="red">*</font> </label>--><input onkeypress="return isNumberKey(event)" onKeyup="calc_total_num();" type="hidden" name="Quotation_Tax" id="Quotation_Tax" placeholder="VAT.." value="0" autocomplete="off" required><br/>
					<!--<label>CST <font color="red">*</font> </label>--><input type="hidden" name="CST" id="CST" onkeypress="return isNumberKey(event)" onKeyup="calc_total_num();" value="0" placeholder="CST.."><br/>	

					<label>GST <font color="red">*</font> </label><input type="text" name="GST" id="GST" onkeypress="return isNumberKey(event)" onKeyup="calc_total_num();" value="0" placeholder="GST.."><br/>	

					<!--<label>Amount <font color="red">*</font> </label>--><input type="hidden" name="amount_after_items" id="amount_after_items" placeholder="AMOUNT AFTER ITEMS">				
					
					
					<label>P&F <font color="red">*</font></label> <select style="width:70px;" name="ptype" id="ptype" onchange="calc_total_num()">
<option value="per">%</option>
<option value="amt">amount</option>
</select>
<input type="text" name="P_and_F" id="P_and_F" onKeyup="calc_total_num();" value="0" placeholder="P&F.."><br/>
					<!--<label>Insurance <font color="red">*</font></label>--> <select style="width:70px;display: none;" name="itype" id="itype" onchange="calc_total_num()">
<option value="amt">amount</option>
<option value="per">%</option>

</select>
<input type="hidden" name="Insurance" value="0" onKeyup="calc_total_num();" id="Insurance" value="0" placeholder="Insurance..">
					
					<!--<label>L/R No Date <font color="red">*</font> </label>--><input type="hidden" name="L_R_No" id="L_R_No" onKeyup="calc_total_num();" placeholder="L/R No.." style="width:150px;"><input type="hidden" style="width:90px;" value="<?php       echo date('d-m-Y');?>" name="L_R_No_Date">

					<label>Validity <font color="red"></font> </label><input type="text"  value="30 Days" name="validity"><br/>

					<label>Del Period <font color="red">*</font> </label><input type="text"  value="Mentioned Against Each Item" name="del_period"><br/>

					<label>Note 1 <font color="red">*</font> </label><textarea name="N_B" id="N_B" onKeyup="calc_total_num();" placeholder="Enter some text here" required>0</textarea><br/>

					
						
				</div>
				
				<div style="float:left;width:50%;">
					<!--<label>ED <font color="red">*</font> </label>--><select style="width:70px;display: none;" name="etype" id="etype" onchange="calc_total_num()">
<option value="per">%</option>
<option value="amt">amount</option>
</select>
<input type="hidden" name="ED" id="ED" onKeyup="calc_total_num();" value="0" placeholder="ED..">
					<label>Freight <font color="red">*</font> </label><select style="width:70px;" name="ftype" id="ftype" onchange="calc_total_num()">
						<option value="amt">amount</option>
<option value="per">%</option>

</select>
<input type="text" name="Freight" onKeyup="calc_total_num();" value="0" id="Freight" placeholder="Freight.."><br/>
					<!--<label>Order No Date<font color="red">*</font> </label>--><input type="hidden" name="Order_No" id="Order_No" placeholder="Order No.." style="width:150px;" value="0"><input type="hidden" style="width:90px;" value="<?php       echo date('d-m-Y');?>" name="Order_No_Date">
					
					<label>For <font color="red">*</font> </label>
					<select name="For" required onchange="select_company(this.value);">
						<!--<option value="">Pleas Select Company</option>-->
					<?php      
						foreach ($this->company_details as $value_c_d) {
							echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
						}
					?>
					</select><br/>
					 <div id="select_bank"></div>
					<!--<label>Despatch Through <font color="red">*</font> </label>--><input type="hidden" name="despatch_to" id="despatch_to" placeholder="Despatch To.." value="0">
					<!--<label>Delivery Challan No Date <font color="red">*</font> </label>--><input type="hidden" name="Delivery_Challan_No" id="Delivery_Challan_No" placeholder="Delivery Challan No.." style="width:150px;" value="0"><input type="hidden" style="width:90px;" value="<?php       echo date('d-m-Y');?>" name="Delivery_Challan_No_Date">
					<!--<label>Payment Method<font color="red">*</font> </label>-->
					<?php      
					
					$arr = array('credit'=>'Credit','NEFT'=>'NEFT','Advance'=>'Advance','cash'=>'Cash','cheque'=>'Cheque','creditcard'=>'Creditcard','debitcard'=>'Debitcard');
					?>
					<select name="payment" id="Payment" style="display: none;">
						<option value="" disabled selected>Select</option>
						
						<?php      
						foreach($arr as $key => $val)
						{
						?>
						<option value="<?php       echo $key;?>"><?php       echo $val;?></option>
						<?php      
						}
						?>
					</select>
					<br><br/>
					<div id="Payment_Values"></div>		
					<br/>
					<label>Payment </label>
					<input type="text" name="payment_status" id="payment_status" value="100% against P.O">
					 <br/>
					 <label>SEZ ZONE </label>
					<input type="text" name="sez_zone" id="sez_zone" value="">
					 <br/>
					 <label>MEPZ ZONE </label>
					<input type="text" name="mepz_zone" id="mepz_zone" value="">
					 <br/>
					 <label>Green Card </label>
					<input type="text" name="green_card" id="green_card" value="">
					 <br/>
					<span style="float:left;">Total</span><span style="float:left;margin-left:60px;"><input type="text" name="total_num" id="total_num" value="">
					</span>
					
					<br/>
					
					<span style="float:left;">Round off </span><span style="float:left;margin-left:60px;"><input readonly type="text" name="round_off" id="round_off" value="">
					</span>
							
				</div><br style="clear: both;"/>

				<label></label><input type="submit" value="Save Quotation" style="width:15%;" id="Save_Sale_Bill"  onclick="disable()" class="btn btn-blue btn-block">
		</div>
		</form>
	</div>
	
</div>

<script type="text/javascript">
	function del_file(id)
	{
		if(!confirm("Are You Sure To Remove This Attachment?"))
		{
           return;
		}
       $("#attachment_span_id_"+id).remove();
       $.ajax({
          url:URL+"/GstQuotation/Delete_Attachment_File/"+id,
          type:"POST",
          success:function(res){

          }
       });
     }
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
//alert(iAmount);
 var cRate=$("#cRate").val();
			 var sRate=$("#sRate").val();
			 var iRate=$("#iRate").val();
			 var grand_total=parseFloat(gross)+parseFloat(cAmount)+parseFloat(sAmount)+parseFloat(iAmount);
			 $("#Total_amount").val(grand_total);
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
	$(document).on('click','a#get_data',function(){
    var c_d_id = $('#c_d_id').val();
    //alert();
    $("#_data_customer_dis").val('');
    if(c_d_id == '' || c_d_id == null){
      alert('Company Name Should Not Be Empty..?');
      return false;
    }else{
      $('#_data_customer_dis').html('');
      $.getJSON(URL+"GstQuotation/Customer_Details_Get_Unit_Wise?c_d_id="+c_d_id,function (data) {
         $.each(data, function(i, item) {


         	var val=data[i].state;
	if(val=='N/A' || val=='n/a')
						{
                            val='';
						}
                     $("#place_of_supply").val(val);
                     if(val.trim().replace(' ','').toUpperCase()=='TAMILNADU')
                     {
                      $("#cRate").val(9);
                      $("#sRate").val(9);
                      $("#iRate").val(0);
                     }
                     else
                     {
                     	$("#cRate").val(0);
                      $("#sRate").val(0);
                      $("#iRate").val(18);

                     }
                     setval();


          if(data[i].units == 0){
             $('span#Email').html('can see left side..');
             $('span#Mobile_Number').val('can see left side..');
            $('#_data_customer_dis').append('<div class="data_span" id="all_data_'+data[i].c_d_id+'" style="cursor: pointer;"></div>');
            if(data[i].count_val == 0){
              $('#all_data_'+data[i].c_d_id).html('<label style="width:100%;padding:0px;"><div><input checked name="Customer_Details_[]" checked="checked" id="check_show_'+data[i].c_d_id+'" type="checkbox">'+data[i].email+' ('+data[i].mobile_number+')</div></label>');
              $('#check_show_'+data[i].c_d_id).val('no---'+data[i].c_d_id+'---'+data[i].email+'---'+data[i].mobile_number+'---'+data[i].c_m_e_id);
            }else if(data[i].count_val == 1){
              $('#all_data_'+data[i].c_d_id).html('<label style="width:100%;padding:0px;"><div><input checked name="Customer_Details_[]" checked="checked" id="check_show_'+data[i].c_d_id+'" type="checkbox">'+data[i].email+' ('+data[i].mobile_number+')</div></label>');
              $('#check_show_'+data[i].c_d_id).val('no---'+data[i].c_d_id+'---'+data[i].email+'---'+data[i].mobile_number+'---'+data[i].c_m_e_id);
            }else{
                $('span#Email').html('can see left side..');
              $('span#Mobile_Number').val('can see left side..');  
              var email_ = data[i].email.split('____||||');
              var mobile_ = data[i].mobile_number.split('____||||');
                var c_m_e_id_ = data[i].c_m_e_id.split('____||||');

              for(var e = 0; e < email_.length; e++){
                 $('#all_data_'+data[i].c_d_id).append('<label style="width:100%;padding:0px;"><div><input type="checkbox" checked="checked" name="Customer_Details_[]" value="no---'+data[i].c_d_id+'---'+email_[e]+'---'+mobile_[e]+'---'+c_m_e_id_[e]+'" ><span class="'+data[i].c_d_id+e+'">'+email_[e]+' ('+mobile_[e]+')</span></div></label>');
              }

              /*$('#mobile_show_'+data[i].c_d_id).html('');
              for(var m = 0; m < mobile_.length; m++){
                $('#mobile_show_'+data[i].c_d_id).append('<span id="span_'+data[i].c_d_id+'" class="mobile_span_'+data[i].c_d_id+m+'"">'+mobile_[m]+'<input type="hidden" class="'+data[i].c_d_id+'" id="sel_'+data[i].c_d_id+m+'" value="'+mobile_[m]+'"></span>');
                $('span.mobile_span_'+data[i].c_d_id+'0').slideDown();
              }*/

              
            }
          }else{
             $('#Email').html('can see left side..');
             $('#Mobile_Number').val('can see left side..');
            $('#_data_customer_dis').append('<div id="units_show_'+data[i].c_d_id+'" style="height:575px;display:inline-block;overflow-x: hidden;">Loding..</div>');        
            
            var units_ = data[i].units.split('----');
            var units_ids_ = data[i].units_ids.split('----');
            $('#units_show_'+data[i].c_d_id).html('<label>Click Units : </label><br/><span id="select_units_'+data[i].c_d_id+'"></span>');
            for(var u = 0; u < units_.length; u++){
                $('#select_units_'+data[i].c_d_id).append('<a class="'+units_ids_[u]+'" style="width: 90%;display: inline-block;border: 1px solid #ccc;cursor: pointer;padding: 0.5% 0.5% 0.5% 1.5%;margin-bottom: 2px;" id="select_units_link" rel="'+data[i].c_d_id+'||||'+units_[u]+'||||'+units_ids_[u]+'"><i class="fa fa-minus-square-o"></i> '+units_[u]+'</a><div id="email_show_'+data[i].c_d_id+units_ids_[u]+'" style="width:90%;display:inline-block;">'+data[i].email+'</div>');
            }

            $(document).on('click','a#select_units_link', function(){
              var select_ = $(this).attr('rel');
              var class_ = $(this).attr('class');

              $.getJSON(URL+"Customer_Add/Customer_Units_Emails_Get?value="+select_,function (data_) {

                for (var n = 0; n < data_.length; n++) {
                  if(data_[n].count_val == 1){
                      $('#email_show_'+data_[n].c_d_id+data_[n]._val_id).html('<div id="select_email_'+data_[n].c_d_id+'"><label style="width: 100%;"><input name="Customer_Details_[]" type="checkbox" value="unit---'+data_[n]._val_id+'---'+data_[n].email+'---'+data_[n].mobile_number+'">'+data_[n].email+' ('+data_[n].mobile_number+')</label></div>');                     
                      //$('#mobile_show_'+data_[n].c_d_id+data_[n]._val_id).html('<span id="span_'+data_[n].c_d_id+'" class="mobile_span_'+data_[n].c_d_id+'">'+data_[n].mobile_number+'<input type="hidden" class="'+data_[n].c_d_id+'" id="sel_'+data_[n].c_d_id+'" value="'+data_[n].mobile_number+'"></span>');
                  }else{

                      var email_ = data_[n].email.split('____||||');
                      var mobile_ = data_[n].mobile_number.split('____||||');
                      $('#email_show_'+data_[n].c_d_id+data_[n]._val_id).html('<div id="select_email_'+data_[n].c_d_id+'" style="width: 488px;height: 220px;border: 1px solid rgb(226, 226, 226);overflow-x: hidden;"></div>');
                      for(var e = 0; e < email_.length; e++){
                        $('#select_email_'+data_[n].c_d_id).append('<label style="width: 100%;line-height: 10px;padding: 0px;"><input name="Customer_Details_[]" value="unit---'+data_[n]._val_id+'---'+email_[e]+'---'+mobile_[e]+'" type="checkbox">'+email_[e]+' ('+mobile_[e]+')</label>');
                      }

                      $(document).on('change','#select_email_'+data_[n].c_d_id+'',function(){
                        var select_ = $(this).val();
                        var select_input = $('input#sel_'+select_).val();
                        var hide_span = $('input#sel_'+select_).attr('class');
                        $('span#span_'+hide_span).hide();
                        $('span.mobile_span_'+select_).show();
                      });
                    }

                  }


              });
            });

          }
        

          });
      });
    }

  });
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
	var bank_html='<input type="hidden" value="0" name="select_bank">';
  if(id==2)
  {
 bank_html='<label>Select bank <font color="red">*</font> </label><select name="Select_Bank" required><option value="">Please Select bank</option>';
bank_html+='<option value="1">Allahabad bank</option>';
bank_html+='<option value="2">Karur Vysya Bank</option>';
bank_html+='</select><br/>';
  }
  else if(id==4)
  {
 bank_html='<label>Select bank <font color="red">*</font> </label><select name="Select_Bank" required>';

bank_html+='<option value="3">Karur Vysya Bank</option>';
bank_html+='</select><br/>';
  }

$("#select_bank").html(bank_html);
$.ajax({
url:URL+'GstQuotation/get_max_Quotation_number_by_company/'+id,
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
			var Item_name=$("#Item_name").val();
			var Total_amount=$("#Total_amount").val();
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
          var part_no=$('#Part_no').val();
          var del_period=$('#del_period').val();
            var number = 1 + Math.floor(Math.random() * 999999);
			
		
		   
		   
                if(Rate=='')
                {
              alert('Pls give rate for this Item');
              return false;
                }
                  if(Gross=='')
                {
             alert('Gross amount can not be blank');
              return false;
                }
            
       
          $('#data_save_ajax').css('display','block');
          $('.q_yab').css('margin-top','20px');
        


          c_v =  $("div.data_align_span").length+1;
           var data_align_span   = '<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_'+number+'"><span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;" id="s_n">'+Item_name+'</span><span style="float:left;display:block;width:35px;border-left:1px solid #eee;margin-left:7px;" id="s_n">'+HSN+'</span><span style="float:left;display:block;width:35px;border-left:1px solid #eee;margin-left:7px;" id="s_n">'+part_no+'</span><span style="float:left;display:block;width:120px;">'+Description.substr(0, 34)+'</span><span style="float:left;display:block;width:30px;">'+Qty+'</span><span id="qty_" style="float:left;display:block;width:35px;">'+Unit+'</span><span id="rate_" style="float:left;display:block;width:40px;">'+Rate+'</span><span style="float:left;display:block;width:50px;">'+Total+'</span><span style="float:left;display:block;width:40px;">'+Discount+'</span><span style="float:left;display:block;width:70px;" class="gross_span">'+Gross+'</span><span style="float:left;display:block;width:40px;" class="total_" id="total_">'+iRate+'</span><span id="all_neet_price_" style="float:left;display:block;width:50px;" class="iamount_span">'+iAmount+'</span><span style="float:left;display:block;width:40px;" class="total_" id="total_">'+cRate+'</span><span id="all_neet_price_" style="float:left;display:block;width:90px;width:50px;" class="camount_span">'+cAmount+'</span><span style="float:left;display:block;width:40px;" class="total_" id="total_">'+sRate+'</span><span id="all_neet_price_" style="float:left;display:block;width:50px;" class="samount_span">'+sAmount+'</span><span id="all_neet_price_" style="float:left;display:block;width:70px;" class="samount_span">'+Total_amount+'</span><span id="all_neet_price_" style="float:left;display:block;width:70px;" class="samount_span">'+del_period+'</span><span style="float:left;display:block;width:45px;"><a id="Delete_Item" rel="'+number+'---'+rad_code+'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;"><i class="fa fa-trash-o delete"></i></a></span></div><br/>';
           var count_s = count++;
                $('#sub').append(data_align_span);
                $('#nett_amount').val(total);
                //var values = 'item_id='+number+'&part_number='+item_name+'&item_name='+item_name1+'&qty='+qty+'&rate='+rate+'&Description='+Description+'&Del_Period=0&total='+total+'&rad_code='+rad_code+'&dis='+dis+'&Dis_Price='+Dis_price+'&With_Dis='+With_Price+'&I_ID='+I_ID;
                var values = 'Item_name='+encodeURIComponent(Item_name)+'&Total_amount='+Total_amount+'&item_id='+number+'&HSN='+encodeURIComponent(HSN)+'&Description='+encodeURIComponent(Description)+'&Qty='+Qty+'&Rate='+Rate+'&Total='+Total+'&Discount='+Discount+'&Gross='+Gross+'&cRate='+cRate+'&cAmount='+cAmount+'&sRate='+sRate+'&sAmount='+sAmount+'&iRate='+iRate+'&iAmount='+iAmount+'&rad_code='+rad_code+'&Unit='+Unit+'&Part_no='+encodeURIComponent(part_no)+'&Del_period='+del_period;
                //alert(values);

                items_data_send_to_db(values);
                $('#Discount').val('0');
                $('#Part_no').val('');
				$('#Total').val('0');
                $('#Gross').val('0');
                $('#Qty').val('');
                $('#Rate').val('0');
                $('#iRate').val(iRate);
                $('#iAmount').val('0');
                $('#sRate').val(sRate);
                $('#sAmount').val('0');
                $('#cRate').val(cRate);
                $('#cAmount').val('0');

                $('#HSN').val('');
                $('#Item_name').val('');
                $('#Total_amount').val('');
                $('#Description').val('');
                $('#Unit').val('0');
                calc_total_num();
      }
  

$(function() {
  $('#HSN').autocomplete({
        source: URL+"Quotation_Entry/Get_Item_Info_hsn/",
        minLength: 1,
        focus: function(event, ui) {
          if(ui.item.qty != 0){
            $('#addSpn').slideDown();
          }else{
             $('#addSpn').slideUp();
          }
		  $('#Part_no').val(ui.item.PartNo);
		  $('#Item_name').val(ui.item.item_name);
		  $('#HSN').val(ui.item.hsn);
          
          $('#Description').val(ui.item.description);
          $('#Unit_Price').val(ui.item.price_);
          $('#Qty').val('');
          $('#ToTalQty').val(ui.item.qty);
          $('#Total_Price').val(ui.item.price_);

          $('#I_ID').val(ui.item.i_id);
        }

      });

   $('#Item_name').autocomplete({
        source: URL+"Quotation_Entry/Get_Item_Info/",
        minLength: 1,
        focus: function(event, ui) {
          if(ui.item.qty != 0){
            $('#addSpn').slideDown();
          }else{
             $('#addSpn').slideUp();
          }
          //alert(ui.item.PartNo);
		  $('#Part_no').val(ui.item.PartNo);
		  $('#Item_name').val(ui.item.item_name);
		  $('#HSN').val(ui.item.hsn);
          
          $('#Description').val(ui.item.description);
          $('#Unit_Price').val(ui.item.price_);
          $('#Qty').val('');
          $('#ToTalQty').val(ui.item.qty);
          $('#Total_Price').val(ui.item.price_);

          $('#I_ID').val(ui.item.i_id);
        }

      });

  $("#Name_Mobile").autocomplete({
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
            $('#Quotation_Tax').val('0');
            $('#CST').val('0');
          }else if(ui.item.state == 'Tamil Nadu'){
            $('#Quotation_Tax').val('0');
            $('#CST').val('0');
          }else{
            $('#Quotation_Tax').val('0');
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
$("#state_of_supply").change(function(){
	var val=$("#state_of_supply").val();
	if(val=='OTHERS')
						{
                            val='';
						}
                     $("#place_of_supply").val(val);
                     if(val.trim().replace(' ','').toUpperCase()=='TAMILNADU')
                     {
                      $("#cRate").val(9);
                      $("#sRate").val(9);
                      $("#iRate").val(0);
                     }
                     else
                     {
                     	$("#cRate").val(0);
                      $("#sRate").val(0);
                      $("#iRate").val(18);

                     }
                     setval();

});
  
  
 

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
      var r = confirm("Are you sure you want to delete this Row!");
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
        calc_total_num();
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
//document.body.innerHTML=URL+"GstQuotation/add_items_data_save_gst/?"+values;
//return;
  $.ajax({
          url: URL+"GstQuotation/add_items_data_save_gst/?"+values,
          type: 'POST',
          dataType: 'json',
          data: "projects=true",
          success: function (datas) {
            /*$('#change_class').slideDown();
            $('#change_class').attr('class','Success');
            $('#change_class').html(datas);*/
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
          success: function (datas) {}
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
	
  var total_gross=0;
	var total_iamount=0;
	var total_samount=0;
	var total_camount=0;
   var elements = document.getElementsByClassName( 'gross_span' );
    
     for ( var i = 0; i < elements.length; ++i )
    {
    	
       total_gross+=parseFloat(elements[i].innerHTML);
    }
    var elements = document.getElementsByClassName( 'iamount_span' );
    
     for ( var i = 0; i < elements.length; ++i )
    {
       total_iamount+=parseFloat(elements[i].innerHTML);
    }
    var elements = document.getElementsByClassName( 'camount_span' );
    
     for ( var i = 0; i < elements.length; ++i )
    {
       total_camount+=parseFloat(elements[i].innerHTML);
    }
    var elements = document.getElementsByClassName( 'samount_span' );
    
     for ( var i = 0; i < elements.length; ++i )
    {
       total_samount+=parseFloat(elements[i].innerHTML);
    }
  var total_amt=parseFloat(total_gross);

  var total_tax=parseFloat(total_iamount)+parseFloat(total_samount)+parseFloat(total_camount);
  
  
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
  //alert(P_and_F_tax);
  total_amt=total_amt+parseFloat(P_and_F_tax);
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
  total_amt=total_amt+parseFloat(ED_tax);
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
  
  
 
  
  
  
  var total_tax_ =  parseFloat(Insurance_tax)  + parseFloat(Freight_tax);
  //alert(total_tax);
  var total_amount = parseFloat(total_amt) + parseFloat(total_tax_)+parseFloat(total_tax);
  var decimal = total_amount - Math.floor(total_amount);
if(parseFloat(decimal)>=.5)
{
var round_off=Math.ceil(total_amount);
}
else
{
	var round_off=Math.floor(total_amount);
}


  $('#total_num').val(total_amount.toFixed(2));
  $('#round_off').val(round_off);
  	
}

</script>

<SCRIPT language=Javascript>


       <!--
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
       			//$('#Payment_Values').html('<label>Credit Date <font color="red">*</font> </label><input type="text" style="width:100px;" name="date_credit" id="date_credit" required><br/><label>Advance <font color="red">*</font> </label><input type="text" name="Credit_Advance_Amount" id="Credit_Advance_Amount" onkeypress="return isNumberKey(event)" value="0" required>');
       			$('#Payment_Values').html('<label>Credit Date <font color="red">*</font> </label><input type="text" style="width:100px;" name="date_credit" id="date_credit" required><br/>');
       			$( "#date_credit" ).datepicker({ dateFormat: 'yy-mm-dd'}).datepicker("setDate", new Date());

       		}else if(Payment_Cat == 'cash'){
       			$('#Payment_Values').html('');
       		}else if(Payment_Cat == 'cheque'){
       			var total_num=$("#total_num").val();
			 	$('#Payment_Values').html('<label>Cheque Amount <font color="red">*</font> </label><input type="text" name="cheque_amount" id="cheque_amount" value="'+total_num+'" required><br/>');
       		    
				$('#Payment_Values').append('<label>Bank name <font color="red">*</font> </label><input type="text" name="bank_name" id="bank_name" required><br/><label>Deposited Bank name <font color="red">*</font> </label><input type="text" name="d_bank_name" id="d_bank_name" required><br/><label>Branch <font color="red">*</font> </label><input type="text" name="branch" id="branch" required>');
       		  
				
       		     	$("#bank_name").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
       		     			$("#d_bank_name").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
			    $('#Payment_Values').append('<label>cheque number <font color="red">*</font> </label><input type="text" name="cheque_number" id="cheque_number" onKeyup="get_city();" required>');
			    $('#Payment_Values').append('<label>cheque date <font color="red">*</font> </label><input type="text" name="cheque_date" id="cheque_date"  onKeyup="get_state();" required>');
			 $( "#cheque_date" ).datepicker({ dateFormat: 'yy-mm-dd'}).datepicker("setDate", new Date());

			}
			else if(Payment_Cat == 'NEFT'){
				$('#Payment_Values').html('');
					$('#Payment_Values').append('<label>Bank name <font color="red">*</font> </label><input type="text" name="bank_name" id="bank_name" required><br/><label>Deposited Bank name <font color="red">*</font> </label><input type="text" name="d_bank_name" id="d_bank_name" required><br/><label>Branch <font color="red">*</font> </label><input type="text" name="branch" id="branch" required>');
				
       		     	$("#bank_name").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
       		     			$("#d_bank_name").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
       		}
			else if(Payment_Cat == 'Advance'){
				$('#Payment_Values').html('<label>Advance Amount paid <font color="red">*</font> </label><input type="text" name="amount_advance" id="amount_advance" required><br/><label>Advanced Date  <font color="red">*</font> </label><input type="text" name="adv_date" id="adv_date"  required>');
       		    
       		    $( "#adv_date" ).datepicker({ dateFormat: 'yy-mm-dd'}).datepicker("setDate", new Date());

				$('#Payment_Values').append('<label>Payment <font color="red">*</font> </label><select name="advance_payment_type" id="advance_payment_type"><option value="" disabled selected>Select</option><option value="credit">Credit</option><option value="NEFT">NEFT</option><option value="cash">Cash</option><option value="cheque">Cheque</option></select>');
			$('#Payment_Values').append('<span id="Payment_Values1"></span>');
			}
			else if(Payment_Cat == 'creditcard'){
				 $('#Payment_Values').html('<label>Credit Card Name <font color="red">*</font> </label><input type="text" name="credit_card_name" id="credit_card_name"  required>');
			    $('#Payment_Values').append('<label>Credit Card Number <font color="red">*</font> </label><input type="text" name="credit_card_number" id="credit_card_number"   required>');
       		}
			else if(Payment_Cat == 'debitcard'){
				 $('#Payment_Values').html('<label>Debit Card Name  <font color="red">*</font> </label><input type="text" name="debit_card_name" id="debit_card_name"  required>');
			    $('#Payment_Values').append('<label>Debit Card Number  <font color="red">*</font> </label><input type="text" name="debit_card_number" id="debit_card_number"  onKeyup="get_state();" required>');
       		}
			
       	});
		
		
		$(function(){
       	$(document).on('change','#advance_payment_type',function(){
       		var Payment_Cat = $(this).val();
       		if(Payment_Cat == 'credit'){
       			//$('#Payment_Values1').html('<label>Credit Date <font color="red">*</font> </label><input type="text" style="width:100px;" name="date_credit" id="date_credit" required><br/><label>Advance <font color="red">*</font> </label><input type="text" name="Credit_Advance_Amount" id="Credit_Advance_Amount" onkeypress="return isNumberKey(event)" value="0" required>');
       				$('#Payment_Values1').html('<label>Credit Date <font color="red">*</font> </label><input type="text" style="width:100px;" name="date_credit" id="date_credit" required><br/>');
       			$( "#date_credit" ).datepicker({ dateFormat: 'yy-mm-dd'}).datepicker("setDate", new Date());

       		}else if(Payment_Cat == 'cash'){
       			$('#Payment_Values1').html('');
       		}else if(Payment_Cat == 'cheque'){
			 	$('#Payment_Values1').html('<label>Bank name <font color="red">*</font> </label><input type="text" name="bank_name" id="bank_name" required><br/><label>Deposited Bank name <font color="red">*</font> </label><input type="text" name="d_bank_name" id="d_bank_name" required><br/><label>Branch <font color="red">*</font> </label><input type="text" name="branch" id="branch" required>');
       		
				
       		     	$("#bank_name").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
       		     			$("#d_bank_name").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
			    $('#Payment_Values1').append('<label>cheque number <font color="red">*</font> </label><input type="text" name="cheque_number" id="cheque_number" onKeyup="get_city();" required>');
			    $('#Payment_Values1').append('<label>cheque date <font color="red">*</font> </label><input type="text" name="cheque_date" id="cheque_date"  onKeyup="get_state();" required>');
			 $( "#cheque_date" ).datepicker({ dateFormat: 'yy-mm-dd'}).datepicker("setDate", new Date());
			}
			else if(Payment_Cat == 'NEFT'){
				$('#Payment_Values1').html('');
					$('#Payment_Values1').append('<label>Bank name <font color="red">*</font> </label><input type="text" name="bank_name" id="bank_name" required><br/><label>Deposited Bank name <font color="red">*</font> </label><input type="text" name="d_bank_name" id="d_bank_name" required><br/><label>Branch <font color="red">*</font> </label><input type="text" name="branch" id="branch" required>');
				
       		     	$("#bank_name").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
       		     		$("#d_bank_name").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
       		}
			else if(Payment_Cat == 'creditcard'){
				 $('#Payment_Values1').html('<label>Credit Card Name <font color="red">*</font> </label><input type="text" name="credit_card_name" id="credit_card_name"  required>');
			    $('#Payment_Values1').append('<label>Credit Card Number <font color="red">*</font> </label><input type="text" name="credit_card_number" id="credit_card_number"   required>');
       		}
			else if(Payment_Cat == 'debitcard'){
				 $('#Payment_Values1').html('<label>Debit Card Name  <font color="red">*</font> </label><input type="text" name="debit_card_name" id="debit_card_name"  required>');
			    $('#Payment_Values1').append('<label>Debit Card Number  <font color="red">*</font> </label><input type="text" name="debit_card_number" id="debit_card_number"  onKeyup="get_state();" required>');
       		}
			
       	});
		});
       	$(document).on('click','#Save_Sale_Bill',function(){
       		//alert();
       		/*var Payment_Cat = $('#Payment').val();
       		
       		if(Payment_Cat == '' || Payment_Cat == null){
       			alert('Should Select Payment...');
       			return false;
       		}*/
       	});
       });
    </SCRIPT>
	
	<script>
		
		function get_state(val,state)
		{
			
			
			$.ajax({
				url: URL+"Company/get_states",
                type: "POST",
				dataType: 'json',
                data:{
					id:val
				},				
				success: function(data){
				
				var opt = '<option value="">Please Select state</option>';	
				$('#State').html(opt);
      $.each(data,function(index, value){
		 if(value.id==state)
		 {
			 $('#State').append('<option value="'+value.id+'" selected="selected">'+value.name+'</option>'); 
		 }
		 else
		 {
		    $('#State').append('<option value="'+value.id+'">'+value.name+'</option>');
         } 
});
       

         }
	});
			
			
		}
		
		
		function get_city(val,city)
		{
			
				$.ajax({
				url: URL+"Company/get_cities",
                type: "POST",
                data:{
					id:val
				},	
                dataType: 'json',				
				success: function(data){
        var opt = '<option value="">Please Select City</option>';	
      $.each(data,function(index, value){
		  
if(value.id==city)
		 {
			 $('#City').append('<option value="'+value.id+'" selected="selected">'+value.name+'</option>'); 
		 }
		 else
		 {
		    $('#City').append('<option value="'+value.id+'">'+value.name+'</option>');
         } 		   

	
    
});
     
         }
	});
			
		}
		
		</script>