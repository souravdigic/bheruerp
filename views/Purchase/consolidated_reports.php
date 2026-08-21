<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery-ui.js"></script>
<style type="text/css">
	br{
		clear: both;
	}
</style>

<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage Total Consolidated Purchase Reports </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Purchase/Total_Consolidated_Reports" class="prese"><i class="fa fa-calendar"></i>Total Consolidated Reports</a>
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
		
		<label></label><a href="#" class="btn btn-blue btn-block show" id="Show_Reports_Total_Month">SHOW</a>
		<a class="btn btn-blue btn-block show" style="display:block;margin-top:-0.1px;width:12%;" id="Download_Excel" target="_blank">Download Excel</a>
		<br/><br/>
		
		
		
  
  
		<br>
  </div>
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

<script type="text/javascript">

$(function () {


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


	  	$(document).on('click','a#Show_Reports_Total_Month',function(){
			$('#data_border').slideDown();
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			var values = 'From='+$('#start_date').val()+'&To='+$('#end_date').val()+'&For_='+$('#For_').val();
			
total_days_repo(values);
		});
	  	
});

function total_days_repo(values){
	
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	//alert(URL+"Purchase/data_display_consolidated_repo?"+values);
	$.getJSON(URL+"Purchase/data_display_consolidated_repo?"+values,function(data){
if(data.length==0)
{
$('#Customer_Details_Data_Div_').html('<tr><td style="color:red;">Data Not Found..?</td></tr>');
 $("#legend1").html('');
$("#legend2").html('');
}
		console.log(data[0].xlsxUrl);
    	$('#Customer_Details_Data_Div_').html('');
    	$('tr#Total_Val').html('');
var excellink='<?php   echo URL ?>'+data[0].xlsxUrl;
		$('#Download_Excel').attr('href',excellink);
		var total_purchase_value=0;
		var total_tax_amount=0;
		var total_total_value=0;
		$.each(data, function(i, item) {

           total_purchase_value=parseFloat(total_purchase_value)+parseFloat(data[i].purchase_value);
           total_tax_amount=parseFloat(total_tax_amount)+parseFloat(data[i].tax_amount);
           total_total_value=parseFloat(total_total_value)+parseFloat(data[i].total_value);
		});


    	$.each(data, function(i, item) {
    		
    			$('tr#table_tr_data').html('<td class="main_span" style="width:30%;">Date</td><td class="main_span" style="width:8%;">Seller Name</td><td class="main_span" style="width:4%;">Seller Tin Number</td><td class="main_span" style="width:4%;">Purchase Bill No</td><td class="main_span" style="width:5%;">For</td><td class="main_span" style="width:8%;">Purchase Value</td><td class="main_span" style="width:5%;">Tax Rate</td><td class="main_span" style="width:8%;">Tax Amount</td><td class="main_span" style="width:4%;">Total Value</td>');

    			$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].seller_name+'</td><td class="data_span" style="width:4%;">'+data[i].seller_tin+'</td><td class="data_span" style="width:4%;">'+data[i].purchase_number+'</td><td class="data_span" style="width:4%;">'+data[i].for_+'</td><td class="data_span" style="width:5%;">'+data[i].purchase_value+'</td><td class="data_span" style="width:8%;">'+data[i].tax_rate+'</td><td class="data_span" style="width:5%;">'+data[i].tax_amount+'</td><td class="data_span" style="width:8%;">'+data[i].total_value+'</td></tr>');

    			$('tr#Total_Val').html('<td class="main_span" style="width:30%;font-weight:bold;">Total </td><td class="main_span" style="width:8%;"></td><td class="main_span" style="width:10%;"></td><td class="main_span" style="width:7%;"></td><td class="main_span" style="width:6%;"></td><td class="main_span" style="width:8%;color:green;font-weight:bold;">'+total_purchase_value+'</td><td class="main_span" style="width:6%;"></td><td class="main_span" style="width:6%;color:green;font-weight:bold;">'+total_tax_amount+'</td><td class="main_span" style="width:8%;color:green;font-weight:bold;">'+total_total_value+'</td>');
    		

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

