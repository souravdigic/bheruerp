<link href="<?php     echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="<?php     echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php     echo URL;?>public/js/jquery-ui.js"></script>
<style type="text/css">
	br{
		clear: both;
	}
</style>

<div id="Dashbord_Msg">
	<?php    
		echo '<h3><i class="fa fa-info-circle"></i>Manage GST Sales and Purchase Reports </h3>';
	?>
</div>
<?php     $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php     $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php     echo URL;?>GstSales/Sales_and_Purchase_Reports" class="prese"><i class="fa fa-dedent"></i> Sales Reports</a>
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
		<!--<label>Customer <font color="red">*</font> </label>
				<input type="text" id="Name_Mobile" name="Name_Mobile">
				<input type="hidden" id="c_d_id" name="c_d_id"><br/>-->

				<!--<label>Payment Type <font color="red">*</font> </label>
				<select id="Payment_Type" required>
				<?php    
				//$payments=array('ALL','CREDIT','CHEQUE','CASH','ADVANCE','DEBITCARD','CREDITCARD','NEFT','IMPS');
					/*foreach ($payments as $pay) {
						echo '<option value="'.$pay.'">'.$pay.'</option>';
					}*/
				?>
				</select><br/><br/>

				<label>Tax Type <font color="red">*</font> </label>
				<select id="Tax_Type" required>
				<?php    
				//$taxs=array('ALL','IGST','CGST-SGST');
					/*foreach ($taxs as $tax) {
						echo '<option value="'.$tax.'">'.$tax.'</option>';
					}*/
				?>
				</select><br/><br/>-->
     
		<label>From <font color="red">*</font></label><input type="text" id="start_date" style="padding:0.3em;line-height:20px;width:200px;"><br/>
		<label>To <font color="red">*</font></label><input type="text" id="end_date" style="padding:0.3em;line-height:20px;width:200px;"><br/>
		<label></label><a href="#" class="btn btn-blue btn-block show" id="Show_Reports_Total_Days">SHOW</a>
		
		<a class="btn btn-blue btn-block show" style="display:block;margin-top:-0.1px;width:12%;" id="Download_Excel" target="_blank">Download Excel</a>
		<br/><br/>
		<table id="data_border" style="display:none;border-collapse: collapse">
			

			<thead>
				<tr id="table_tr_data">
					
				</tr>
			</thead>
			<tbody id="Customer_Details_Data_Div_">
				<tr id="img_"><td><img src="<?php    echo URL;?>public/images/loader_H.gif"></td></tr>
			</tbody>
			<thead style="margin-bottom:10%;">
				<tr id="Total_Val">

				</tr>
			</thead>
		
		</table>
		
		
		 
  
  
		<br>
  </div>

	</div>
	
</div>

<p id="legend2"></p>
<div class="holder"></div>

<script type="text/javascript">

$(document).ready(function () {




		/*$("#Name_Mobile").autocomplete({
        source: URL+"Quotation_Entry/Get_Customer/",
        minLength: 1,
       
        focus: function(event, ui) {
          $('#c_d_id').val(ui.item.c_d_id);
         
        }

      });*/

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
		var values = 'from='+$('#start_date').val()+'&to='+$('#end_date').val()+'&for_='+$('#For_').val();

		/*alert(values);*/
		/*document.body.innerHTML=values;
		return false;*/
		total_days_repo(values);
	});
	
});


function total_days_repo(values){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$('tr#Total_Val').html('');
//alert(URL+"GstSales/data_display_sales_and_purchase_repo?"+values);
	$.getJSON(URL+"GstSales/data_display_sales_and_purchase_repo?"+values,function(data){
		//alert(data.length);
		if(data.length<=0)
		{
        
    
			$('#Customer_Details_Data_Div_').html('<tr><td style="color:red;">Data Not Found..?</td></tr>');
			return false;
		}

		console.log(data[0].xlsxUrl);
    	$('#Customer_Details_Data_Div_').html('');
    	//alert(data[0].xlsxUrl);
    	 var excellink='<?php    echo URL ?>'+data[0].xlsxUrl;
		$('#Download_Excel').attr('href',excellink);
		//$('#Download_Excel').attr('href',data[0].xlsxUrl);
    	$('tr#Total_Val').html('');
    	var tot1=0;
    	var tot2=0;
    	var tot3=0;
    	var tot4=0;
    	var tot5=0;

    	var tot6=0;
    	var tot7=0;
    	var tot8=0;
    	var tot9=0;
    	var tot10=0;
    	$.each(data, function(i, item) { 
    		//alert(data[i].company_name);
    		tot1=parseFloat(tot1)+parseFloat(data[i].gross);
			tot2=parseFloat(tot2)+parseFloat(data[i].iamount);
			tot3=parseFloat(tot3)+parseFloat(data[i].camount);
			tot4=parseFloat(tot4)+parseFloat(data[i].samount);
			tot5=parseFloat(tot5)+parseFloat(data[i].total);

			tot6=parseFloat(tot6)+parseFloat(data[i].purchase_gross);
			tot7=parseFloat(tot7)+parseFloat(data[i].purchase_iamount);
			tot8=parseFloat(tot8)+parseFloat(data[i].purchase_camount);
			tot9=parseFloat(tot9)+parseFloat(data[i].purchase_samount);
			tot10=parseFloat(tot10)+parseFloat(data[i].purchase_total);
		});

    	$.each(data, function(i, item) {
    		//alert(data[i].company_name);
    			$('tr#table_tr_data').html('<td class="main_span" style="width:30%;">Date</td><td class="main_span" style="width:8%;">GST Sales Gross</td><td class="main_span" style="width:4%;">GST Sales IGST</td><td class="main_span" style="width:18%;">GST Sales CGST</td><td class="main_span" style="width:5%;">GST Sales SGST</td><td class="main_span" style="width:8%;">Nill Tax</td><td class="main_span" style="width:5%;">GST Sales Total</td><td class="main_span" style="width:8%;">GST Purchase Gross</td><td class="main_span" style="width:4%;">GST Purchase IGST</td><td class="main_span" style="width:4%;">GST Purchase CGST</td><td class="main_span" style="width:4%;">GST Purchase SGST</td><td class="main_span" style="width:4%;">GST Purchase Total</td>');

    			$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].date+'</td><td class="data_span" style="width:8%;">'+data[i].gross+'</td><td class="data_span" style="width:4%;">'+data[i].iamount+'</td><td class="data_span" style="width:4%;">'+data[i].camount+'</td><td class="data_span" style="width:5%;">'+data[i].samount+'</td><td class="data_span" style="width:8%;"></td><td class="data_span" style="width:8%;">'+data[i].total+'</td><td class="data_span" style="width:5%;">'+data[i].purchase_gross+'</td><td class="data_span" style="width:8%;">'+data[i].purchase_iamount+'</td><td class="data_span" style="width:4%;">'+data[i].purchase_camount+'</td><td class="data_span" style="width:4%;">'+data[i].purchase_samount+'</td><td class="data_span" style="width:4%;">'+data[i].purchase_total+'</td></tr>');

    			$('tr#Total_Val').html('<td class="main_span" style="width:30%;font-weight:bold;"> </td><td class="main_span" style="width:10%;">'+tot1+'</td><td class="main_span" style="width:7%;">'+tot2+'</td><td class="main_span" style="width:6%;color:green;font-weight:bold;">'+tot3+'</td><td class="main_span" style="width:8%;color:green;font-weight:bold;">'+tot4+'</td><td class="main_span" style="width:6%;color:green;font-weight:bold;"></td><td class="main_span" style="width:6%;color:green;font-weight:bold;">'+tot5+'</td><td class="main_span" style="width:6%;color:green;font-weight:bold;">'+tot6+'</td><td class="main_span" style="width:8%;color:green;font-weight:bold;">'+tot7+'</td><td class="main_span" style="width:8%;color:green;font-weight:bold;">'+tot8+'</td><td class="main_span" style="width:8%;color:green;font-weight:bold;">'+tot9+'</td><td class="main_span" style="width:8%;color:green;font-weight:bold;">'+tot10+'</td>');
    		

    	});
    	

		$("div.holder").jPages({
	        containerID: "Customer_Details_Data_Div_",
	        perPage: 15,
	        keyBrowse: true,
	        scrollBrowse: false,
	        animation: "pulse",
	            callback: function (pages,items) {
	            	//alert(items.count);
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

<link href="<?php     echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
<script src="<?php     echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
<script src="<?php     echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
<link href="<?php     echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />

