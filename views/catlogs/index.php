<script type="text/javascript" src="<?php   echo URL;?>views/catlogs/js/default.js"></script>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Catlogs" class="prese"><i class="fa fa-align-justify"></i>Catlogs Details</a>
		<a href="<?php   echo URL;?>Catlogs/Catlogs_Add"><i class="fa fa-plus"></i>Catlogs Add</a>
		<a href="<?php   echo URL;?>Catlogs/Catlog_Send_To_Customer"><i class="fa fa-user"></i>To Customer</a>
		<a href="<?php   echo URL;?>Catlogs/Catlog_Send_To_Supplier"><i class="fa fa-truck"></i>To Supplier</a>
	</div>
	<div id="data_div">
	<label>Search Catlog File <font color="red">*</font> </label><input type="text" id="Search_Catlog_File" placeholder="Search Catlog File.."><div id="Catlog_Files"></div><br style="clear: both;"/>
	
		<table id="data_border" style="border-collapse: collapse">
		<thead>
			<tr>
				<td class="main_span">Company Name</td>
				<td class="main_span">Date</td>
				<td class="main_span">Time</td>
				<td class="main_span">Mobile</td>
				<td class="main_span">Made By</td>
				<td class="main_span">Send</td>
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
	$(function () {
		$('#Search_Catlog_File').autocomplete({
	        source: URL+"Catlogs/Search_Catlog_File_/",
	        minLength: 1,
	        focus: function(event, ui) {
	          	$('#Catlog_Files').html('<a href="'+URL+'uploads/'+ui.item.catlog_name+'" target="_blank">'+ui.item.catlog_name+'</a>');
	        }
      	});
		$(document).on('click','#Find',function(){
			
			var Product	= $('#Product').val();

			if(Product == '' || Product == null) {
			    alert('Empty Request..');
				return false;
			}else{

				fetch_all_data_item(1,'',Product);
			}

	   });
	});


function fetch_all_data_item(page,id,Product) {
	
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Items/Get_Item_/",{page:page,id:id,Product:Product},function (data) {

		$('#Customer_Details_Data_Div_').html('');
		for (var i = 0; i < data.length; i++) {
			$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:27.5%;">'+data[i].item_name+'</td><td class="data_span" style="width:27.5%;">'+data[i].item_description+'</td><td class="data_span" style="width:19.72%;">'+data[i].brands+'</td><td class="data_span">'+data[i].box+'</td><td class="data_span">'+data[i].qty+'</td><td class="data_span">'+data[i].Price+'</td><td class="data_span">'+data[i].Godown+'</td><td class="data_span" style="width:10%;"><a href="'+URL+'Items/Items_Edit/'+data[i].i_id+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-wrench edit"></i></a><a href="'+URL+'Items/Items_Delete/'+data[i].i_id+'---'+data[i].item_code+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-trash-o delete"></i></a></td></tr>');
		}

		pagination_(data[0].lastpage,page,Product);
		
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
