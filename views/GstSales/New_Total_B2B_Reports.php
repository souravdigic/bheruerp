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
		echo '<h3><i class="fa fa-info-circle"></i>Manage B2B Reports </h3>';
	?>
</div>
<?php     $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php     $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php     echo URL;?>GstSales/New_B2B_Reports" class="prese"><i class="fa fa-dedent"></i>Total B2B Reports</a>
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




		$("#Name_Mobile").autocomplete({
        source: URL+"Quotation_Entry/Get_Customer/",
        minLength: 1,
       
        focus: function(event, ui) {
          $('#c_d_id').val(ui.item.c_d_id);
         
        }

      });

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
	//alert(URL+"GstSales/new_data_display_B2B_repo?"+values);
	$.getJSON(URL+"GstSales/new_data_display_B2B_repo?"+values,function(data){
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
    	var total_invoice_value=total_taxable_value=0;
    	$.each(data, function(i, item) { 
    		 total_invoice_value=parseFloat(total_invoice_value)+parseFloat(data[i].invoice_value);
			 total_taxable_value=parseFloat(total_taxable_value)+parseFloat(data[i].taxable_value);
		
			
		});

    	$.each(data, function(i, item) {
    		
    			$('tr#table_tr_data').html('<td class="main_span" style="width:30%;">GSTIN</td><td class="main_span" style="width:8%;">Invoice Number</td><td class="main_span" style="width:4%;">Invoice Date</td><td class="main_span" style="width:4%;">Invoice Value</td><td class="main_span" style="width:4%;">Place of Supply</td><td class="main_span" style="width:5%;">Reverse Charge</td><td class="main_span" style="width:8%;">Invoice Type</td><td class="main_span" style="width:5%;">E-commerce GSTIN</td><td class="main_span" style="width:8%;">Rate</td><td class="main_span" style="width:4%;">Taxable value</td><td class="main_span" style="width:18%;">Cess Amount</td><td class="main_span" style="width:8%;">For</td>');

    			$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].gst_in+'</td><td class="data_span" style="width:8%;">'+data[i].invoice_no+'</td><td class="data_span" style="width:4%;">'+data[i].date_+'</td><td class="data_span" style="width:4%;">'+data[i].invoice_value+'</td><td class="data_span" style="width:4%;">'+data[i].place_of_supply+'</td><td class="data_span" style="width:4%;">'+data[i].reverse_charge+'</td><td class="data_span" style="width:5%;">'+data[i].invoice_type+'</td><td class="data_span" style="width:8%;">'+data[i].ecommerce_gst_in+'</td><td class="data_span" style="width:5%;">'+data[i].rate+'</td><td class="data_span" style="width:8%;">'+data[i].taxable_value+'</td><td class="data_span" style="width:8%;">'+data[i].cess_amount+'</td><td class="data_span" style="width:18%;">'+data[i].for_+'</td></tr>');

    			$('tr#Total_Val').html('<td class="main_span" style="width:30%;font-weight:bold;">Total </td><td class="main_span" style="width:8%;"></td><td class="main_span" style="width:10%;"></td><td class="main_span" style="width:6%;">'+total_invoice_value+'</td><td class="main_span" style="width:8%;color:green;font-weight:bold;"></td><td class="main_span" style="width:6%;"></td><td class="main_span" style="width:6%;color:green;font-weight:bold;"></td><td class="main_span" style="width:6%;"></td><td class="main_span" style="width:8%;color:green;font-weight:bold;"></td><td class="main_span" style="width:8%;color:green;font-weight:bold;">'+total_taxable_value+'</td><td class="main_span" style="width:8%;color:green;font-weight:bold;"></td><td class="main_span" style="width:8%;color:green;font-weight:bold;"></td>');
    		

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

