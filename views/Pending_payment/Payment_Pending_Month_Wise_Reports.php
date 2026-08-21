<style type="text/css">
	br{
		clear: both;
	}
</style>

<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage Total Customer Wise Reports </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		
		<a href="<?php   echo URL;?>Pending_payment/Payment_Pending_Month_Wise_Reports" class="prese"><i class="fa fa-dedent"></i>Total Customer Wise Reports</a>
		
	</div>
	<div id="data_div">
	<label>For <font color="red">*</font> </label>
				<select id="For_" required>
				<?php  
					foreach ($this->company_details as $value_c_d) {
						echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
					}
				?>
				</select><br/><br/>
                <label>Customer <font color="red">*</font> </label>
				<input type="text" id="Name_Mobile" name="Name_Mobile">
				<input type="hidden" id="c_d_id" name="c_d_id">
               <br/><br/>
		<!--<label>Tax Type</label>
		<select id="Tax_Type">
			<option value="Total_Amount">Total Amount</option>
			<option value="Customer">Customer</option>
		</select>
		<br/><br/>
		<div id="Tax_Type_Div"></div>-->
		<label>Tax Type</label>
		<select id="Tax_Type">
			<option value="Total_Amount">Total Amount</option>
			<option value="CST">CST</option>
			<option value="VAT">VAT</option>
			<option value="NilTax">Nil Tax</option>
		</select>
		<br/><br/>
		
		<div id="SubVal"></div>
		<!--<label>Select <font color="red">*</font></label>
		<select id="Select_Month">
			<option value="01">January</option>
			<option value="02">February</option>
			<option value="03">March</option>
			<option value="04">April</option>
			<option value="05">May</option>
			<option value="06">June</option>
			<option value="07">July</option>
			<option value="08">August</option>
			<option value="09">September</option>
			<option value="10">October</option>
			<option value="11">November</option>
			<option value="12">December</option>
		</select><br/><br/>
		
		
		<label>Select Year <font color="red">*</font></label>
		<select id="Select_Year">
			
		<?php   //$y = date("Y"); ?>
		<?php  
		
		/*for($i=2013;$i<=$y;$i++)
		{
			?>
		<option value="<?php   echo $i;?>"><?php   echo $i;?></option>	
		
		<?php  
		}*/
		
		?>
		
		
			
		</select><br/><br/>-->
		<label>From <font color="red">*</font></label><input type="text" id="start_date" style="padding:0.3em;line-height:20px;width:200px;"><br/>
		<label>To <font color="red">*</font></label><input type="text" id="end_date" style="padding:0.3em;line-height:20px;width:200px;"><br/>
		<label></label><a href="#" class="btn btn-blue btn-block show" id="Show_Reports_Total_Month">SHOW</a>
		<label></label><a href="#" class="btn btn-blue btn-block show" id="Show_Reports_Total_Days_all">SHOW ALL</a>
		<a class="btn btn-blue btn-block show" style="display:block;margin-top:-0.1px;width:12%;" id="Download_Excel" target="_blank">Download Excel</a>
		<br/><br/>
		<table id="data_border" style="display:none;border-collapse: collapse">
			

			<thead>
				<tr id="table_tr_data">
					
				</tr>
			</thead>
			<tbody id="Customer_Details_Data_Div_">
				<tr id="img_"><td><img src="<?php echo URL;?>public/images/loader_H.gif"></td></tr>
			</tbody>
			<thead style="margin-bottom:10%;">
				<tr id="Total_Val">

				</tr>
			</thead>
		
		</table>

	</div>
	
</div>

<p id="legend2"></p>
<div class="holder"></div>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery-ui.js"></script>
<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<script type="text/javascript">
$(document).on('change','#Tax_Type', function(){
	  		var vatorcst = $(this).val();
	  		if(vatorcst == 'CST'){
	  			$('#SubVal').html('<label>Sub Val</label><select style="width:200px;" id="SelSubVal"><option value="2">Cst 2%</option><option value="5">Cst 5%</option></select><br/><br/>');
	  		}else if(vatorcst == 'VAT'){
	  			$('#SubVal').html('<label>Sub Val</label><select style="width:200px;" id="SelSubVal"><option value="5">Vat 5%</option><option value="14.5">Vat 14.5%</option></select><br/><br/>');
	  		}else{
	  			$('#SubVal').html('<label>Sub Val</label><select style="width:200px;" id="SelSubVal"><option value="nosub">No Sub</option></select><br/><br/>');
	  		}
	  	});

$(document).ready(function () {

	var today = new Date();
	$( "#end_date" ).datepicker({ dateFormat: 'dd-mm-yy'}).datepicker("setDate", new Date(today.getTime() + 24 * 60 * 60 * 1000));
	var tomorrow = new Date(today.getTime() + 24 * 60 * 60 * 1000);
	console.log(tomorrow);
	$('#start_date').datepicker({
	   dateFormat: 'dd-mm-yy',
	    onSelect: function (dat, inst) {
	        $('#end_date').datepicker('option', 'minDate', dat);
	    }
	}).datepicker("setDate", new Date());


		$("#Name_Mobile").autocomplete({
        source: URL+"Quotation_Entry/Get_Customer/",
        minLength: 1,
       
        focus: function(event, ui) {
          $('#c_d_id').val(ui.item.c_d_id);
         
        }

      });
		$('#Tax_Type').change(function() {
			if($(this).val() == 'Customer'){
				$('#Tax_Type_Div').html('<label>Customer </label><input type="text" id="Customer_Name_"><input type="hidden" id="c_id"><br/>');
				$("#Customer_Name_").autocomplete({
		        	source: URL+"Quotation_Entry/Get_Customer/",
		        	minLength: 1,
			        focus: function(event, ui) {
			          $('#c_id').val(ui.item.c_d_id);
			        }
		      });

			}else{
				$('#Tax_Type_Div').html('');
			}
		});

	  	$(document).on('click','a#Show_Reports_Total_Month',function(){
	  
			$('#data_border').slideDown();
			var subval='NA';
			if($('#SelSubVal').length>0)
			{
				subval=$('#SelSubVal').val();
			}
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			//var values = 'Select_Month='+$('#Select_Month').val()+'&tax_type='+$('#Tax_Type').val()+'&For_='+$('#For_').val()+'&C_ID='+$('#c_d_id').val()+'&Select_Year='+$('#Select_Year').val()+'&subval='+subval;
			var values = 'from='+$('#start_date').val()+'&tax_type='+$('#Tax_Type').val()+'&For_='+$('#For_').val()+'&C_ID='+$('#c_d_id').val()+'&to='+$('#end_date').val()+'&subval='+subval;
			total_days_repo(values);
		});
		
		$(document).on('click','a#Show_Reports_Total_Days_all',function(){
	  
			$('#data_border').slideDown();
			var subval='NA';
			if($('#SelSubVal').length>0)
			{
				subval=$('#SelSubVal').val();
			}
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			//var values = 'Select_Month='+$('#Select_Month').val()+'&tax_type='+$('#Tax_Type').val()+'&For_='+$('#For_').val()+'&C_ID='+$('#c_d_id').val()+'&Select_Year='+$('#Select_Year').val()+'&subval='+subval;
			var values = 'tax_type='+$('#Tax_Type').val()+'&For_='+$('#For_').val()+'&C_ID='+$('#c_d_id').val()+'&subval='+subval;
			total_days_repo(values);
		});
});

function total_days_repo(values){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
//document.body.innerHTML=URL+"Pending_payment/payment_pending_data_display_total_month_repo?"+values;return;
	$.getJSON(URL+"Pending_payment/payment_pending_data_display_total_month_repo?"+values,function(data){
    	$('#Customer_Details_Data_Div_').html('');
    	$('tr#Total_Val').html('');
    	if(data.length==0)
{
$('#Customer_Details_Data_Div_').html('<tr><td style="color:red;">Data Not Found..?</td></tr>');
 $("#legend1").html('');
$("#legend2").html('');
}
    	var excellink='<?php   echo URL ?>'+data[0].xlsxUrl;
		$('#Download_Excel').attr('href',excellink);
		var tot=0;
		$.each(data, function(i, item) { 
			tot=parseFloat(tot)+parseFloat(data[i].p_amt_ind_);
			
		});
    	$.each(data, function(i, item) {   
    	 		
    			$('tr#table_tr_data').html('<td class="main_span" style="padding: 0.1%;line-height: 16px;width:20%;">Company Name</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:4%;">Tin No.</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:8%;">DATE</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:4%;">Invoc No</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:5%;">Tax Type</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:6%;">Tax</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:5%;">Tax Amount</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:8%;">Payment Type</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:8%;">Cheque No</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:9%;">Total Amount</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:10%;">Amount Paid</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:20%;">Pending Amount</td>');

    			$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="padding: 0.1%;line-height: 16px;width:20%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:8%;">'+data[i].tin_number+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:8%;">'+data[i].date_+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:4%;">'+data[i].invoice_number+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:5%;">'+data[i].tax_type+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:6%;">'+data[i].tax+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:5%;">'+data[i].total_tax+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:4%;">'+data[i].payment_type+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:4%;">'+data[i].cheque_info+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:9%;">'+data[i].amount_+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:10%;">'+data[i].amount_paid+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:20%;color:red;font-weight:bold;">'+data[i].p_amt_ind+'</td></tr>');



    			$('tr#Total_Val').html('<td class="main_span" style="padding: 0.1%;line-height: 16px;width:30%;font-weight:bold;">Total </td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:8%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:10%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:7%;color:green;font-weight:bold;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:7%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:7%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:7%;color:green;font-weight:bold;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:6%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:8%;color:green;font-weight:bold;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:6%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:6%;color:green;font-weight:bold;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:6%;color:green;font-weight:bold;">Rs.'+tot+'/-</td>');
    	});

		$("div.holder").jPages({
	        containerID: "Customer_Details_Data_Div_",
	        perPage: 15,
	        keyBrowse: true,
	        scrollBrowse: false,
	        animation: "pulse",
	            callback: function (pages,items) {
	            	if(items.count == 0){
	            		$('#Customer_Details_Data_Div_').html('<tr><td style="color:red;">Data Not Found..?</td></tr>');
	            	}
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });
    });
}
</script>

<link href="<?php   echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
<script src="<?php   echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
<script src="<?php   echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
<link href="<?php   echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />

