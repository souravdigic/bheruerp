<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery-ui.js"></script>




<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />

<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Items2017" class="prese"><i class="fa fa-align-justify"></i>Items2017 Details</a>
		<a href="<?php   echo URL;?>Items2017/Items2017_Add"><i class="fa fa-plus"></i>Items2017 Add</a>
		<a href="<?php   echo URL;?>Items2017/Items2017_File_Upload"><i class="fa fa-arrow-circle-o-up"></i>Items2017 File UpLoad</a>
		<a><i class="fa fa-wrench"></i>Items2017 Edit</a>
	</div>
	<div id="data_div">
	
	
	
	<label style="width:120px;">Part/Des/Mobel</label><input type="text" id="Item_Name" style="width:350px;" placeholder="Part & Description & Model.."><a id="Find" style="margin-left:5px;color:#fff;font-size:18px;width:30px;" class="btn btn-blue">GO</a>
	
   	<div style="clear:both"></div>
	<a id="add_to_url" href="#" onclick="add_to_url();">Add value to URL</a>
	<br>
	<a id="export_to_excel" href="<?php   echo URL;?>Items2017/export_to_excel"  style="cursor:pointer;"><img src="<?php   echo URL;?>public/images/excel.png"></a>
	<br>




	<table id="data_border" style="border-collapse: collapse">
		<thead>
			<tr>
				<td class="main_span">Model No</td>
				<!--<td class="main_span">Item Code</td>-->
				<td class="main_span">Part No</td>
				<td class="main_span">Brands</td>
				<td class="main_span">Box</td>
				<td class="main_span">Qty</td>
				<td class="main_span">Price</td>
				<td class="main_span">Actions</td>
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

function add_to_url()
{
var product = $('#Product').val();




var href = $('#export_to_excel').attr('href');




var href = href+'/'+product;

var dataxx = href.split("/");

var len = dataxx.length;



$('#export_to_excel').attr('href',href);
	
}

$(document).ready(function() {
	//Search_Items2017
	
	/*$('#Item_Name').autocomplete({
	    source: URL+"Items2017/Get_Item_Info/",
	    minLength: 1,
	    focus: function(event, ui) {
	    	$('.pagination').slideUp();
	        $('#Customer_Details_Data_Div_').html('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:27.5%;">'+ui.item.item_name+'</td><td class="data_span" style="width:27.5%;">'+ui.item.description+'</td><td class="data_span" style="width:19.72%;">'+ui.item.brands+'</td><td class="data_span">'+ui.item.box+'</td><td class="data_span">'+ui.item.qty+'</td><td class="data_span">'+ui.item.price+'</td><td class="data_span">'+ui.item.godown+'</td><td class="data_span" style="width:10%;"><a href="'+URL+'Items2017/Items2017_Edit/'+ui.item.i_id+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-wrench edit"></i></a><a href="'+URL+'Items2017/Items2017_Delete/'+ui.item.i_id+'---'+ui.item.item_code+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-trash-o delete"></i></a></td></tr>');
	    }

	});
	*/
	
	$("#Item_Name").autocomplete({
        source: URL+"Items2017/Get_Item_Info/",
        minLength: 1,
       
        select: function(event, ui) {
          $('.pagination').slideUp();

	       // $('#Customer_Details_Data_Div_').html('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:27.5%;">'+ui.item.item_name+'</td><td class="data_span" style="width:27.5%;">'+ui.item.item_code+'</td><td class="data_span" style="width:19.72%;">'+ui.item.item_description+'</td><td class="data_span">'+ui.item.box+'</td><td class="data_span">'+ui.item.qty+'</td><td class="data_span">'+ui.item.price+'</td><td class="data_span">'+ui.item.godown+'</td><td class="data_span" style="width:10%;"><a href="'+URL+'Items2017/Items2017_Edit/'+ui.item.i_id+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-wrench edit"></i></a><a href="'+URL+'Items2017/Items2017_Delete/'+ui.item.i_id+'---'+ui.item.item_code+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-trash-o delete"></i></a></td></tr>');
	       $('#Customer_Details_Data_Div_').html('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:27.5%;">'+ui.item.item_name+'</td><td class="data_span" style="width:19.72%;">'+ui.item.item_description+'</td><td class="data_span">'+ui.item.brands+'</td><td class="data_span">'+ui.item.box+'</td><td class="data_span">'+ui.item.qty+'</td><td class="data_span">'+ui.item.price+'</td><td class="data_span" style="width:10%;"><a href="'+URL+'Items2017/Items2017_Edit/'+ui.item.i_id+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-wrench edit"></i></a><a href="'+URL+'Items2017/Items2017_Delete/'+ui.item.i_id+'---'+ui.item.item_code+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-trash-o delete"></i></a></td></tr>');
        }

      });

	$(document).on('keyup','#Search_Items2017',function(){
		var Brands = $(this).val();
		if($(this).val() == '' || $(this).val() == null){
			$('.pagination').slideDown();
			fetch_all_data(1,'');
		}else{
			return true;
		}
	});

	$(document).on('click','#save_company',function(){
		var Brands = $('#Brands').val();
		if(Brands == '' || Brands == null){
			alert('Select Brands...');
			return false;
		}else{
			return true;
		}
	});
	$('#Principles').click(function(){
		var Brands = $('#Brands').val();
		/*if(Brands == '' || Brands == null){
			alert('Select Brands...');
		}else{
		}*/
			$('#lb-back').fadeIn();
			$('.s-t-t').fadeIn();

	});

	$('#Add_Fildes').click(function(){
	    $('#text_boxs_appends_div').html('<br/><b style="color:red;">1, Category (Size,Stroke,ext..)<br/>2, value (325,95 mm,ext..)</b><div></div>');
	    var How_Many_Members = $('#How_Many_Members').val();
	    var all = +How_Many_Members+ +1;
	    for (var i = 1; i < all; i++) {
	      $('#text_boxs_appends_div').append('<br class="'+i+'"/><div style="width:500px;float:left;" class="emai_'+i+'"><label style="width:100px;">'+i+'. Principles </label><input type="text" id="category_" placeholder="Category.." class="category_'+i+'"><input type="text" placeholder="Value.." id="value_" class="value_'+i+'"> <a class="can_sty" rel="'+i+'">X</a></div><div class="ui-widget" id="data_display_'+i+'"></div><br class="'+i+'"/>');
	    }
	  });
	
	$(document).on('click','a.can_sty',function(){
	    var ids = $(this).attr('rel');
	    $('div.emai_'+ids+', .'+ids).remove();
	});
	
	$(document).on('click','#Cancel_email_form',function(){
	    $('#lb-back').fadeOut();
	    $('.s-t-t').fadeOut();
	});
	$(document).on('click','#lb-back',function(){
	    $('#lb-back').fadeOut();
	    $('.s-t-t').fadeOut();
	});
	
	$(document).on('click','a#Add_Emails',function(){
	    $('#lb-back').fadeIn();
	    $('.s-t-t').fadeIn();
	});

	$(document).on('click','a#save_email_data_',function(){
	     var Item_Code = $('#rand_code').val();
	     var r = confirm("Are you sure you want to save!");
	     if (r == true) {

	        $('#Add_Emails_Display_Div').html('');

	        var category_ = '';
	        var cou = 1;
	        var count_val = '';
	        $("input#category_").each(function(){
	        	count_val = cou++;
	        	if($(this).val() == '' || $(this).val() == null){
	        	}else{
	        		
	            	category_ += $(this).val()+'____';
	        	}
	        });
	        

	        var value_ = '';
	        $("input#value_").each(function(){
	            if($(this).val() == '' || $(this).val() == null){

	        	}else{
	           		value_ += $(this).val()+'____';
	        	}
	        });
	        if(category_ == '' || category_ == null){
	        	alert('Principles Category Can Not Be Empty..');
	        	return false;
	        }else if(value_ == '' || value_ == null){
	        	alert('Principles Value Can Not Be Empty..');
	        	return false;
	        }else{

	        	all_data_val = 'category_='+category_+'&value_='+value_+'&Item_Code='+Item_Code+'&count_val='+count_val;
	        	send_data_to_db_custmor(all_data_val);
	        	$('#text_boxs_appends_div').html('<b style="color:green;margin-left: 20px;font-size: 18px;">Successfully Saved..</b>');
		        setTimeout(function(){
		          $('#lb-back').fadeOut();
		          $('.s-t-t').fadeOut();
		          $('#Add_Emails').text('Added');
		          $('table.Customise_data_table').slideDown();
		        }, 1500);
	        }
	        
	     }else{
	      return false;
	     }

	  });
	$(document).on('change','select.names_select',function(){
		//Names_Input_
		var select_id = $(this).val();
		var id_val = select_id.split('_');
		/*var select_id = $(this).attr('data');
		var select_ = select_id.replace('names_select_','');*/
		$('span.email_span_'+id_val[0]).slideUp();
		$('span.mobile_span_'+id_val[0]).slideUp();
		$('span#mobile_span_'+select_id).slideDown();
		$('span#email_span_'+select_id).slideDown();
	});
	$(document).on('click','a#i_d_delete',function(){
		var i_d_delete = $(this).attr('rel');
		var r = confirm("Are you sure you want to save!");
	    if (r == true) {
			s_e_d_delete_(i_d_delete);
			$('#Items2017_data tr.'+i_d_delete).slideUp();
		}else{
			return false;
		}
	});
});
function s_e_d_delete_(id){
	$.getJSON(URL+"Items2017/Items2017_Principles_Data_Delete/"+id, function (data) {

	});
}
function send_data_to_db_custmor(values){
	$.getJSON(URL+"Items2017/principles_data_send_to_db/?"+values, function (data) {
		$('#Items2017_data').html('');
		$.each(data, function(i, itam){
			$('#Items2017_data').append('<tr class="'+data[i].i_p_id+'"><td class="data_span">'+data[i].category_+'</td><td class="data_span">'+data[i].value_+'</td><td class="data_span"><a href="#" id="i_d_delete" rel="'+data[i].i_p_id+'"><i class="fa fa-trash-o delete"></i></a></td></tr>');
		});
	});
}

function fetch_all_data (page,id) {
	
	$('#Customer_Details_Data_Div_').html('');
	$('#Customer_Details_Data_Div_').html('<span>Loading Please Wait</span>');	

	$.getJSON(URL+"Items2017/Items2017_Details/",{page:page,id:id},function (data) {

		$('#Customer_Details_Data_Div_').html('');
		for (var i = 0; i < data.length; i++) {
			//$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:10.5%;">'+data[i].item_name+'</td><td class="data_span" style="width:27.5%;">'+data[i].item_code+'</td><td class="data_span" style="width:19.72%;">'+data[i].item_description+'</td><td class="data_span">'+data[i].brands+'</td><td class="data_span">'+data[i].box+'</td><td class="data_span">'+data[i].qty+'</td><td class="data_span">'+data[i].Price+'</td><td class="data_span" style="width:10%;"><a href="'+URL+'Items2017/Items2017_Edit/'+data[i].i_id+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-wrench edit"></i></a><a href="'+URL+'Items2017/Items2017_Delete/'+data[i].i_id+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-trash-o delete"></i></a></td></tr>');	


			$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:10.5%;">'+data[i].item_name+'</td><td class="data_span" style="width:19.72%;">'+data[i].item_description+'</td><td class="data_span">'+data[i].brands+'</td><td class="data_span">'+data[i].box+'</td><td class="data_span">'+data[i].qty+'</td><td class="data_span">'+data[i].Price+'</td><td class="data_span" style="width:10%;"><a href="'+URL+'Items2017/Items2017_Edit/'+data[i].i_id+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-wrench edit"></i></a><a href="'+URL+'Items2017/Items2017_Delete/'+data[i].i_id+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-trash-o delete"></i></a></td></tr>');	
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
			paginationDisplay +=  '<span onclick=pagination(1) class="p_back" style="border-right:1px solid #CCCCCC;"><img src="public/images/first.gif" /></span>';
			paginationDisplay +=  '<span onclick=pagination('+previous+') class="p_back" style="border-right:1px solid #CCCCCC;"><img src="public/images/back.gif" /></span>';
		}

		paginationDisplay += centerPages ;

		if (pn != lastPage) {

			nextPage = pn + 1;
			paginationDisplay +=  '<span onclick=pagination('+lastPage+') class="p_next"><img src="public/images/last.gif" /></span>';
			paginationDisplay +=  '<span onclick=pagination('+nextPage+') class="p_next"><img src="public/images/next.gif" /></span>';
		}
	}


	$('#pagination').html(paginationDisplay);
	
}

function pagination (page) {
	fetch_all_data(page,'');
}



	$(function () {
	
		$(document).on('click','#Find',function(){
			
			var Product	= $('#Item_Name').val();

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
	$.getJSON(URL+"Items2017/Get_Item_/",{page:page,id:id,Product:Product},function (data) {

		$('#Customer_Details_Data_Div_').html('');
		for (var i = 0; i < data.length; i++) {
			//$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:27.5%;">'+data[i].PartNo+'</td><td class="data_span" style="width:27.5%;">'+data[i].ModelName+'</td><td class="data_span" style="width:19.72%;">'+data[i].item_description+'</td><td class="data_span">'+data[i].brands+'</td><td class="data_span">'+data[i].box+'</td><td class="data_span">'+data[i].qty+'</td><td class="data_span">'+data[i].Price+'</td><td class="data_span" style="width:10%;"><a href="'+URL+'Items2017/Items2017_Edit/'+data[i].i_id+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-wrench edit"></i></a><a href="'+URL+'Items2017/Items2017_Delete/'+data[i].i_id+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-trash-o delete"></i></a></td></tr>');

			$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:27.5%;">'+data[i].item_name+'</td><td class="data_span" style="width:19.72%;">'+data[i].item_description+'</td><td class="data_span">'+data[i].brands+'</td><td class="data_span">'+data[i].box+'</td><td class="data_span">'+data[i].qty+'</td><td class="data_span">'+data[i].Price+'</td><td class="data_span" style="width:10%;"><a href="'+URL+'Items2017/Items2017_Edit/'+data[i].i_id+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-wrench edit"></i></a><a href="'+URL+'Items2017/Items2017_Delete/'+data[i].i_id+'---'+data[i].item_code+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-trash-o delete"></i></a></td></tr>');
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
