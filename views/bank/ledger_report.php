<link rel="stylesheet" type="text/css" href="<?php   echo URL;?>public/css/bootstrap.css">
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery-ui.js"></script>
<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<style type="text/css">
	br{
		clear: both;
	}
	#lb-back {display: inline-block;
		background-color: #ccc;position: fixed;top: 0%;left: 0%;width: 100%;height: 100%;z-index: 999;-moz-opacity: 0.5;opacity: .50;filter: alpha(opacity=50);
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
		<label>How Many Principles : </label><input type="text" id="How_Many_Members" name="How_Many_Members"> <a id="Add_Fildes" style="margin-left:10px;margin-top:3px;">Add</a>
		<div id="text_boxs_appends_div"></div><br/>
		<a class="Cancel" id="Cancel_email_form">Cancel</a><a id="save_email_data_" class="Save">Save</a>
	<br/>
	</form>
	</div>
	<br/>
	</div>
</div>

<script type="text/javascript" src="<?php   echo URL;?>views/bank/js/default.js"></script>

<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Bank Ledger Reports</h3>';
	?>
</div>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>bank/ledger_report"><i class="fa fa-align-justify"></i>Ledger Report</a>
		
		
	</div>
	<div id="data_div">
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0.1%;">
			<br/>

			<div class="row">
			<form action="<?php   echo URL;?>bank/Insert_bank" method="POST" enctype="multipart/form-data">
				<div class="col-md-4">
				<div style="float:left;width:50%;">
		

					
							<label for="Item_Description">Bank Name <font color="red">*</font> </label><input type="text" name="bank_name" id="bank_name" placeholder="Bank Name" ><br/>
							
						<input type="hidden" name="bank_id" id="bank_id">
							
							
						</div>
						</div>
						<div class="col-md-4">
						
							<br>


							<label></label><a href="#" class="btn btn-blue btn-block show" id="search">SHOW</a><br>
		<a class="btn btn-blue btn-block show" style="display:block;margin-top:-0.1px;width:12%;" id="Download_Excel" target="_blank">Download Excel</a>
		<br/><br/>
		<table id="data_border" style="border-collapse: collapse">
			

			<thead>
				<tr id="table_tr_data">
					
				</tr>
			</thead>
			<tbody id="Customer_Details_Data_Div_">
				</tbody>
			<thead style="margin-bottom:10%;">
				<tr id="Total_Val">

				</tr>
			</thead>
		</table>

				</div>
				
			</form>
		</div><!-- end row -->
		</div>
	</div>
	
</div>
<p id="legend2"></p>
<div class="holder"></div>

<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />


<script type="text/javascript">




$(document).ready(function() {

$("#search").click(function(){

	var bank_id=$("#bank_id").val();
if(bank_id=='')
{
alert("please select bank name...");
return false;
}
$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');

	$.getJSON(URL+"bank/get_ledger_report?bank_id="+bank_id,function(data){
		$('#Customer_Details_Data_Div_').html('');

		if(data.length==0)
{
$('#Customer_Details_Data_Div_').html('<tr><td style="color:red;">Data Not Found..?</td></tr>');
 $("#legend1").html('');
$("#legend2").html('');
}
		var excellink='<?php   echo URL ?>'+data[0].xls;
		$('#Download_Excel').attr('href',excellink);

		
			
		
		$.each(data, function(i, item) {
			/*---------------start--------------*/
			
$('tr#table_tr_data').html('<td class="main_span" style="padding: 0.1%;line-height: 16px;width:20%;">Transaction</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:4%;">Bill No.</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:4%;">For</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:8%;">DATE</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:4%;">Payment Type</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:5%;">Cheque No</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:6%;">Company Name</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:5%;">Customer Name</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:8%;">Bank</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:8%;">Amount</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:9%;">Balance</td>');

    			$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="padding: 0.1%;line-height: 16px;width:20%;border-left: 0px solid #c3c5ce;">'+data[i].type+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:8%;">'+data[i].number+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:8%;">'+data[i].for_+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:8%;">'+data[i].date_+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:4%;">'+data[i].payment+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:5%;">'+data[i].cheque_number+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:6%;">'+data[i].company+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:5%;">'+data[i].customer+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:4%;">'+data[i].bank+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:4%;">'+data[i].amount+'</td><td class="data_span" style="padding: 0.1%;line-height: 16px;width:9%;">'+data[i].balance+'</td></tr>');

    			$('tr#Total_Val').html('<td class="main_span" style="padding: 0.1%;line-height: 16px;width:20%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:4%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:4%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:8%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:4%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:5%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:6%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:5%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:8%;color:red;font-weight:bold;">BALANCE</td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:8%;"></td><td class="main_span" style="padding: 0.1%;line-height: 16px;width:9%;">'+data[i].balance+'</td>');
			/*--------------end--------------*/
		});
			$("div.holder").jPages({
	        containerID: "Customer_Details_Data_Div_",
	        perPage: 15,
	        keyBrowse: true,
	        scrollBrowse: false,
	        animation: "pulse",
	            callback: function (pages,items) {
	            	if(items.count == 0){
	            		alert();
	            		$('#Customer_Details_Data_Div_').html('<tr><td style="color:red;">Data Not Found..?</td></tr>');
	            	}
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });
	   
	   
	});
});

	 $("#bank_name").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1,
         select: function(event, ui) {
         	
         	$("#bank_id").val(ui.item.i_id);
         }
      });
});
</script>

<link href="<?php   echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
<script src="<?php   echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
<script src="<?php   echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
<link href="<?php   echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />