<style type="text/css">
	br{
		clear: both;
	}
</style>

<div id="Dashbord_Msg">
	<?php   
		echo '<h3><i class="fa fa-info-circle"></i>Manage Payment Pending Day Wise Reports </h3>';
	?>
</div>
<?php    $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php    $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php    echo URL;?>Sales/Payment_Pending_Day_Wise_Reports" class="prese"><i class="fa fa-dedent"></i>Total Days Wise Reports</a>
		<a href="<?php    echo URL;?>Sales/Payment_Pending_Month_Wise_Reports"><i class="fa fa-dedent"></i>Total Month Wise Reports</a>
		<a href="<?php    echo URL;?>Sales/Total_Customer_Wise_Reports"><i class="fa fa-dedent"></i>Total Customer Wise Reports</a>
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
		<label>Type</label>
		<select id="Tax_Type">
			<option value="Total_Amount">Total Amount</option>
			<option value="Customer">Customer</option>
		</select>
		<br/><br/>
		<div id="Tax_Type_Div"></div>
		<label>From <font color="red">*</font></label><input type="text" id="start_date" style="padding:0.3em;line-height:20px;width:200px;"><br/>
		<label>To <font color="red">*</font></label><input type="text" id="end_date" style="padding:0.3em;line-height:20px;width:200px;"><br/>
		<label></label><a href="#" class="btn btn-blue btn-block show" id="Show_Reports_Total_Days">SHOW</a>
		<br/><br/>
		<table id="data_border" style="display:none;border-collapse: collapse;">

			<thead>
				<tr id="table_tr_data" style="font-weight:bold;">
					
				</tr>
			</thead>
			<tbody id="Customer_Details_Data_Div_">
				<tr id="img_"><td><img src="<?php   echo URL;?>public/images/loader_H.gif"></td></tr>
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

<script type="text/javascript">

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

	  	$(document).on('click','a#Show_Reports_Total_Days',function(){
			$('#data_border').slideDown();
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			
			if($('#Tax_Type').val() == 'Customer'){
				var values = 'from='+$('#start_date').val()+'&to='+$('#end_date').val()+'&tax_type='+$('#Tax_Type').val()+'&For_='+$('#For_').val()+'&C_ID='+$('#c_id').val();
			}else{
				var values = 'from='+$('#start_date').val()+'&to='+$('#end_date').val()+'&tax_type='+$('#Tax_Type').val()+'&For_='+$('#For_').val();
			}

			total_days_repo(values);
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

});

function total_days_repo(values){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Sales/payment_pending_data_display_total_days_repo?"+values,function(data){
    	$('#Customer_Details_Data_Div_').html('');
    	$('tr#Total_Val').html('');
    	$.each(data, function(i, item) {    		
    			$('tr#table_tr_data').html('<td class="main_span" style="padding: 0.1%;line-height: 16px;width:30%;">Company Name</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:8%;">DT</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:8%;">Crdt DT</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:8%;">Crdt Adv Amt</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:4%;">Invoc No</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:4%;">Chk No</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:4%;">Chk Amt</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:5%;">Vat</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:8%;">V-Tax</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:5%;">Cst</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:8%;">C-Tax</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:4%;">Tin No.</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:18%;">P-Amt</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:18%;">T-Amt</td>');
    			$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="padding: 0.1%;line-height: 16px;width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:8%;">'+data[i].date_+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:8%;">'+data[i].credit_date+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:8%;">'+data[i].cr_adv_amt+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:4%;">'+data[i].invoice_number+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:4%;">'+data[i].cheque_info+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:4%;">'+data[i].cheque_amount+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:5%;">'+data[i].vat_+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:8%;">'+data[i].vat_tax+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:5%;">'+data[i].cst_+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:8%;">'+data[i].cst_tax+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:8%;">'+data[i].tin_number+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:18%;color:red;font-weight:bold;">'+data[i].p_amt_ind+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:18%;">'+data[i].amount_+'</td></tr>');
    			$('tr#Total_Val').html('<td class="main_span" style="padding: 0.1%;line-height: 16px;width:30%;font-weight:bold;">Total </td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:8%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:10%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:7%;color:green;font-weight:bold;">'+data[i].t_adv_amt+'</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:7%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:7%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:7%;color:green;font-weight:bold;">'+data[i].t_chk_amt+'</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:6%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:8%;color:green;font-weight:bold;">'+data[i].vat_count_+'</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:6%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:6%;color:green;font-weight:bold;">'+data[i].cst_count_+'</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:6%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:6%;color:green;font-weight:bold;">'+data[i].p_t_amt+'</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:8%;color:green;font-weight:bold;">'+data[i].total_amount_val+'</td>');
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

<link href="<?php    echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
<script src="<?php    echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
<script src="<?php    echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
<link href="<?php    echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />

