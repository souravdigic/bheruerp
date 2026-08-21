<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery-ui.js"></script>




<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />

<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  Invoice Remainder </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	
	<div id="data_div">
	
	
	
	<label style="width:120px;">Company or Customer Name</label><input type="text" id="Company_Name" style="width:350px;" placeholder="Company Or Customer.."><a id="Find" style="margin-left:5px;color:#fff;font-size:18px;width:30px;" class="btn btn-blue">GO</a>
	
   	<div style="clear:both"></div>
	




	<table id="data_border" style="border-collapse: collapse">
		<thead>
			<tr>
				<td class="main_span">Company Name</td>
				<td class="main_span">Customer Name</td>
				<td class="main_span">Date</td>
				
			</tr>
		</thead>
			<tbody id="Customer_Details_Data_Div_">
				<tr id="img_"><td><img src="<?php echo URL;?>public/images/loader_H.gif"></td></tr>
			</tbody>

		<div class="pagination" id="pagination"></div>
		</table>

	</div>
	
</div>

<p id="legend2"></p>
<div class="holder"></div>

<link href="<?php   echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
<script src="<?php   echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
<script src="<?php   echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
<link href="<?php   echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />

<script type="text/javascript">



$(document).ready(function() {
	
	


	$("#Company_Name").autocomplete({
        source: URL+"Sales/Get_Customer/",
        minLength: 1,
       
        focus: function(event, ui) {

        }
    });

});

	
	

	
	
	




function fetch_all_data (page,id) {
	
	$('#Customer_Details_Data_Div_').html('');
	$('#Customer_Details_Data_Div_').html('<span>Loading Please Wait</span>');	
//alert(URL+"Remainder/Invoice_Details/");
	$.getJSON(URL+"Remainder/Invoice_Details/",{page:page,id:id},function (data) {

		$('#Customer_Details_Data_Div_').html('');
		for (var i = 0; i < data.length; i++) {
			$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:10.5%;">'+data[i].company_name+'</td><td class="data_span" style="width:27.5%;">'+data[i].customer_name+'</td><td class="data_span" style="width:19.72%;">'+data[i].date_+'</td></tr>');		
		}

		pagination_buttons(data[0].lastpage,page);
		
	});
}

fetch_all_data(1,'');

function pagination_buttons (lastpage_id,page) {

	var pn=page; var lastPage = lastpage_id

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


	$('#pagination').html(paginationDisplay);
	
}

function pagination (page) {
	fetch_all_data(page,'');
}



	$(function () {
	
		$(document).on('click','#Find',function(){
			
			var Company	= $('#Company_Name').val();

			if(Company == '' || Company == null) {
			    alert('Empty Request..');
				return false;
			}else{
				
				fetch_all_data_item(1,'',Company);
			}

	   });
	});


function fetch_all_data_item(page,id,Company) {
	
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Remainder/Get_Invoice_/",{page:page,id:id,Company:Company},function (data) {

		$('#Customer_Details_Data_Div_').html('');
		for (var i = 0; i < data.length; i++) {
			


			$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:10.5%;">'+data[i].company_name+'</td><td class="data_span" style="width:27.5%;">'+data[i].customer_name+'</td><td class="data_span" style="width:19.72%;">'+data[i].date_+'</td></tr>');		
		}

		pagination_(data[0].lastpage,page,Company);
		
	});
}


function pagination_ (lastpage_id,page,Product) {

	var pn=page; var lastPage = lastpage_id;

	if(pn < 1) { pn = 1; } else if(pn > lastPage) { pn = lastPage; }
	 
	var centerPages = ""; var sub1 = pn - 1; var sub2 = pn - 2; var add1 = pn + 1; var add2 = pn + 2;

	if (pn == 1) {

		centerPages += '<span onclick=pagination_val('+pn+',"'+Product+'") class="pagination_active">'+pn+'</span>';
		centerPages += '<span onclick=pagination_val('+add1+',"'+Product+'")>'+add1+'</span>';
	}
	else if (pn == lastPage) {
		centerPages += '<span onclick=pagination_val('+sub1+',"'+Product+'")>'+sub1+'</span>';
		centerPages += '<span onclick=pagination_val('+pn+',"'+Product+'") class="pagination_active">'+pn+'</span>';
	}
	else if (pn > 2 && pn < (lastPage - 1)) {
		centerPages += '<span onclick=pagination_val('+sub2+',"'+Product+'")>'+sub2+'</span>';
		centerPages += '<span onclick=pagination_val('+sub1+',"'+Product+'")>'+sub1+'</span>';
		centerPages += '<span onclick=pagination_val('+pn+',"'+Product+'") class="pagination_active">'+pn+'</span>';
		centerPages += '<span onclick=pagination_val('+add1+',"'+Product+'")>'+add1+'</span>';
		centerPages += '<span onclick=pagination_val('+add2+',"'+Product+'")>'+add2+'</span>';
	}
	else if (pn > 1 && pn < lastPage) {
		centerPages += '<span onclick=pagination_val('+sub1+',"'+Product+'")>'+sub1+'</span>';
		centerPages += '<span onclick=pagination_val('+pn+',"'+Product+'") class="pagination_active">'+pn+'</span>';
		centerPages += '<span onclick=pagination_val('+add1+',"'+Product+'")>'+add1+'</span>';
	}

	var paginationDisplay = "";

	if (lastPage != "1") {

		if (pn != 1) {

			previous = pn - 1;
			paginationDisplay +=  '<span onclick=pagination_val(1,"'+Product+'") class="p_back" style="border-right:1px solid #CCCCCC;"><img src="public/images/first.gif" /></span>';
			paginationDisplay +=  '<span onclick=pagination_val('+previous+',"'+Product+'") class="p_back" style="border-right:1px solid #CCCCCC;"><img src="public/images/back.gif" /></span>';
		}

		paginationDisplay += centerPages ;

		if (pn != lastPage) {

			nextPage = pn + 1;
			paginationDisplay +=  '<span onclick=pagination_val('+lastPage+',"'+Product+'") class="p_next"><img src="public/images/last.gif" /></span>';
			paginationDisplay +=  '<span onclick=pagination_val('+nextPage+',"'+Product+'") class="p_next"><img src="public/images/next.gif" /></span>';
		}
	}


	$('#pagination').html(paginationDisplay);
	
}

function pagination_val (page,Product) {
	fetch_all_data_item(page,'',Product);
}





</script>
