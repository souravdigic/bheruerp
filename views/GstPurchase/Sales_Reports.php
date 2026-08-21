<link href="<?php    echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery-ui.js"></script>
<style type="text/css">
	br{
		clear: both;
	}
</style>

<div id="Dashbord_Msg">
	<?php   
		echo '<h3><i class="fa fa-info-circle"></i>Manage Purchase Reports </h3>';
	?>
</div>
<?php    $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php    $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php    echo URL;?>GstPurchase/Sales_Reports" class="prese"><i class="fa fa-dedent"></i> Purchase Reports</a>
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
				
				?>
				</select><br/><br/>-->

				<label>Tax Type <font color="red">*</font> </label>
				<select id="Tax_Type" required>
				<?php   
				$taxs=array('ALL','IGST','CGST-SGST');
					foreach ($taxs as $tax) {
						echo '<option value="'.$tax.'">'.$tax.'</option>';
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
				<tr id="img_"><td><img src="<?php   echo URL;?>public/images/loader_H.gif"></td></tr>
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
<div class="pagination" id="pagination"></div>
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
		

		/*alert(values);*/
		/*document.body.innerHTML=values;
		return false;*/
		total_days_repo();
	});
	
});


function total_days_repo(page=1){
 $('#pagination').html('');
	var values = 'from='+$('#start_date').val()+'&to='+$('#end_date').val()+'&payment_type=ALL&tax_type='+$("#Tax_Type").val()+'&for_='+$('#For_').val()+'&page='+page;

	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$('tr#Total_Val').html('');
//alert(URL+"GstPurchase/data_display_sales_repo?"+values);
	$.getJSON(URL+"GstPurchase/data_display_sales_repo?"+values,function(data){
		//alert(data.length);
		if(data.length<=0)
		{
        
    
			$('#Customer_Details_Data_Div_').html('<tr><td style="color:red;">Data Not Found..?</td></tr>');
			return false;
		}

		console.log(data[0].xlsxUrl);
    	$('#Customer_Details_Data_Div_').html('');
    	//alert(data[0].xlsxUrl);
    	 var excellink='<?php   echo URL ?>'+data[0].xlsxUrl;
		$('#Download_Excel').attr('href',excellink);
		//$('#Download_Excel').attr('href',data[0].xlsxUrl);
    	$('tr#Total_Val').html('');
    	var tot1=0;
    	var tot2=0;
    	var tot3=0;
    	var tot4=0;
    	var tot5=0;
    	tot1=data[0].grand_gross_amount;
    	tot2=data[0].grand_igst_amount;
    	tot3=data[0].grand_cgst_amount;
    	tot4=data[0].grand_sgst_amount;
    	tot5=data[0].grand_total_amount;
    	/*$.each(data, function(i, item) { 
    		//alert(data[i].company_name);
    		tot1=parseFloat(tot1)+parseFloat(data[i].gross_amount);
			tot2=parseFloat(tot2)+parseFloat(data[i].igst);
			tot3=parseFloat(tot3)+parseFloat(data[i].cgst);
			tot4=parseFloat(tot4)+parseFloat(data[i].sgst);
			tot5=parseFloat(tot5)+parseFloat(data[i].total_amount);
		});*/

    	$.each(data, function(i, item) {
    		//alert(data[i].test);
    			$('tr#table_tr_data').html('<td class="main_span" style="width:30%;">Company Name</td><td class="main_span" style="width:30%;">GST Number</td><td class="main_span" style="width:8%;">Purchase Date</td><td class="main_span" style="width:4%;">Purchase No</td><td class="main_span" style="width:18%;">Gross Amount</td><td class="main_span" style="width:5%;">iGST</td><td class="main_span" style="width:8%;">cGST</td><td class="main_span" style="width:5%;">sGST</td><td class="main_span" style="width:8%;">Total Amount</td><td class="main_span" style="width:4%;">For</td>');

    			$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:30%;border-left: 1px solid #c3c5ce;">'+data[i].gst_number+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:4%;">'+data[i].purchase_no+'</td><td class="data_span" style="width:4%;">'+data[i].gross_amount+'</td><td class="data_span" style="width:5%;">'+data[i].igst+'</td><td class="data_span" style="width:8%;">'+data[i].cgst+'</td><td class="data_span" style="width:5%;">'+data[i].sgst+'</td><td class="data_span" style="width:8%;">'+data[i].total_amount+'</td><td class="data_span" style="width:4%;">'+data[i].for_+'</td></tr>');

    			$('tr#Total_Val').html('<td class="main_span" style="width:30%;font-weight:bold;">Total </td><td class="main_span" style="width:10%;"></td><td class="main_span" style="width:7%;"></td><td class="main_span" style="width:7%;"></td><td class="main_span" style="width:6%;color:green;font-weight:bold;">'+tot1+'</td><td class="main_span" style="width:8%;color:green;font-weight:bold;">'+tot2+'</td><td class="main_span" style="width:6%;color:green;font-weight:bold;">'+tot3+'</td><td class="main_span" style="width:6%;color:green;font-weight:bold;">'+tot4+'</td><td class="main_span" style="width:6%;color:green;font-weight:bold;">'+tot5+'</td><td class="main_span" style="width:8%;color:green;font-weight:bold;"></td>');
    		

    	});
    	

		//pagination_buttons (data[0].lastpage,page);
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


function pagination_buttons (lastpage_id,page) {

  var pn=page; var lastPage = lastpage_id;

  if(pn < 1) { pn = 1; } else if(pn > lastPage) { pn = lastPage; }
   
  var centerPages = ""; var sub1 = pn - 1; var sub2 = pn - 2; var add1 = pn + 1; var add2 = pn + 2;

  if (pn == 1) {

    centerPages += '<span onclick=pagination('+pn+') class="pagination_active">'+pn+'</span>';
    centerPages += '<span onclick=pagination('+add1+')>'+add1+'</span>';
  }
  else if (pn == lastPage) {
    centerPages += '<span onclick=pagination('+sub1+')>'+sub1+'</span>';
    centerPages += '<span onclick=pagination('+pn+') class="pagination_active">'+pn+'</span>';
  }
  else if (pn > 2 && pn < (lastPage - 1)) {
    centerPages += '<span onclick=pagination('+sub2+')>'+sub2+'</span>';
    centerPages += '<span onclick=pagination('+sub1+')>'+sub1+'</span>';
    centerPages += '<span onclick=pagination('+pn+') class="pagination_active">'+pn+'</span>';
    centerPages += '<span onclick=pagination('+add1+')>'+add1+'</span>';
    centerPages += '<span onclick=pagination('+add2+')>'+add2+'</span>';
  }
  else if (pn > 1 && pn < lastPage) {
    centerPages += '<span onclick=pagination('+sub1+')>'+sub1+'</span>';
    centerPages += '<span onclick=pagination('+pn+') class="pagination_active">'+pn+'</span>';
    centerPages += '<span onclick=pagination('+add1+')>'+add1+'</span>';
  }

  var paginationDisplay = "";

  if (lastPage != "1") {

    if (pn != 1) {

      previous = pn - 1;
      paginationDisplay +=  '<span onclick=pagination(1) class="p_back" style="border-right:1px solid #CCCCCC;"><img src="'+URL+'public/images/first.gif" /></span>';
      paginationDisplay +=  '<span onclick=pagination('+previous+') class="p_back" style="border-right:1px solid #CCCCCC;"><img src="'+URL+'public/images/back.gif" /></span>';
    }

    paginationDisplay += centerPages ;

    if (pn != lastPage) {

      nextPage = pn + 1;
      paginationDisplay +=  '<span onclick=pagination('+lastPage+') class="p_next"><img src="'+URL+'public/images/last.gif" /></span>';
      paginationDisplay +=  '<span onclick=pagination('+nextPage+') class="p_next"><img src="'+URL+'public/images/next.gif" /></span>';
    }
  }

//alert(paginationDisplay);
  $('#pagination').html(paginationDisplay);
  
}

function pagination (page) {
  //fetch_all_data(page,'');
  total_days_repo(page);
}
</script>

<link href="<?php    echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
<script src="<?php    echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
<script src="<?php    echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
<link href="<?php    echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />

