<!-- <script type="text/javascript" ></script> -->
<!-- src="<?php    //echo URL;?>views/Customer_Add/js/default.js" -->

<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery-ui.js"></script>




<link href="<?php    echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css">

<div id="Dashbord_Msg">
	<?php   
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<?php    $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php    $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php    echo URL;?>Customer_Add" class="prese"><i class="fa fa-align-justify"></i>Customer Details</a>
		<a href="<?php    echo URL;?>Customer_Add/Add_Customer_" ><i class="fa fa-plus"></i>Customer Add</a>
		<a href="<?php    echo URL;?>Customer_Add/Download_Customer" ><i class="fa fa-plus"></i>Download Customer</a>
		<!--<a><i class="fa fa-wrench"></i>Customer Edit</a>
		<a><i class="fa fa-cogs"></i>Customer Units Add</a>
		<a><i class="fa fa-pagelines"></i>Customer Emails & Names Add</a>
		<a><i class="fa fa-codepen"></i>Units & Customers Edit</a>-->
	</div>
	<div id="data_div">
		
	<label style="width:80px;">Search <font color="red">*</font> </label><input type="text" id="Search" placeholder="Company Name">

<input type="button" onClick="search_customer();" style="margin-left:45px;margin-top:2px;color:#fff;font-size:16px;width:90px;" value="Search" class="btn btn-blue">

	   <a  href="<?php    echo URL;?>Customer_Add?priority=1" style="margin-left:45px;margin-top:-6px;color:#fff;font-size:16px;width:90px;text-decoration: none;"  class="btn btn-blue">PRIORITY</a>

	 <!--<input type="button" onClick="search_all();" style="margin-left:5px;margin-top:2px;color:#fff;font-size:16px;width:60px;display: none;" value="ALL" class="btn btn-blue">-->
	<div class="ui-widget">

 
  </div>

	<table id="data_border" style="border-collapse: collapse">
	
	<thead>
		<tr>
			<td class="main_span" style="width:25.5%;">Company Name</td><td class="main_span" style="width:10.5%;">Units</td><td class="main_span" style="width:17.5%;">Email</td><td class="main_span" style="width:7.5%;">Mobile</td><td class="main_span" style="width:12%;">State</td><td class="main_span" style="width:12%;">City</td><td class="main_span" style="width:15%;">Actions</td>
		</tr>
	</thead>

	<tbody id="Customer_Details_Data_Div_">
		<tr id="img_"><td><img src="<?php   echo URL;?>public/images/loader_H.gif"></td></tr>
	</tbody>

</table>

			<!-- 
			<script type="text/javascript" src="<?php    //echo URL;?>views/Customer_Add/js/default.js"></script>
			 <span class="main_span" style="width:27.5%;">Company Name</span>
			 <span class="main_span" style="width:19.72%;">Email</span>
			 <span class="main_span" style="width:7.5%;">Mobile</span>
			 <span class="main_span" style="width:15%;">State</span>
			 <span class="main_span" style="width:15%;">City</span>
			 <span class="main_span" style="width:15%;">Actions</span>
			 <div id="Customer_Details_Data_Div_"></div> -->
		
		</div>
			 <div class="pagination" id="pagination"></div>

	</div>
	
     <p id="legend2">
        </p>
        <div class="holder">
        </div>
<link href="<?php    echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
<script src="<?php    echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
<script src="<?php    echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
<link href="<?php    echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />
<script>
function search_priority()
{
	     	       $('#pagination').html('');
	                $("#legend1").html('');
	                $("#legend2").html('');
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	fetch_all_data(1,'',1);
}
function search_all()
{
	  $('#pagination').html('');
	                $("#legend1").html('');
	                $("#legend2").html('');
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	fetch_all_data(1,'');
}
	
function fetch_all_data(page,id,priority=0){
	if(priority==0)
	{
var priority_send='no';
	}
	else if(priority==1)
	{
var priority_send='yes';
	}
	else
	{
var priority_send=priority;
	}
  $.getJSON(URL+"Customer_Add/Customer_Details/"+priority_send,{page:page,id:id},function (data) {
		$('#Customer_Details_Data_Div_').html('');
		$('#img_').html('');
		var coun = 1;
		for (var i = 0; i < data.length; i++) {
			if(data[i].units == 0){
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:25.5%;">'+capitaliseFirstLetter(data[i].company_name)+'</td><td class="data_span" style="width:10.5%;">'+data[i].units+'</td><td class="data_span" id="email_show_'+data[i].c_d_id+'" style="width:17.5%;">Loding..</td><td class="data_span" id="mobile_show_'+data[i].c_d_id+'" style="width:7.5%;">Loding..</td><td class="data_span" style="width:12%;">'+data[i].state+'</td><td class="data_span" style="width:12%;">'+data[i].city+'</td><td class="data_span" style="width:15%;"><a href="Customer_Add/Customer_Edit/'+data[i].c_d_id+'"><i class="fa fa-wrench edit" style="width: 15%;display: inline-block;line-height: 31px;font-size: 18px;padding: 0% 5% 0% 8%;margin-right: 1px;"></i></a><a href="Customer_Add/Customer_Delete/'+data[i].c_d_id+'"><i class="fa fa-trash-o delete" style="width: 15%;display: inline-block;line-height: 31px;font-size: 18px;padding: 0% 5% 0% 8%;margin-right: 1px;"></i></a><a href="Customer_Add/Customer_view/'+data[i].c_d_id+'"><i class="fa fa-file-pdf-o" style="width: 15%;display: inline-block;line-height: 31px;font-size: 18px;padding: 0% 5% 0% 8%;margin-right: 1px;background-color: #F1B735;color: #fbfbfb;"></i></a></td></tr>');
				if(data[i].count_val == 0){
					$('#email_show_'+data[i].c_d_id).html(data[i].email);
					$('#mobile_show_'+data[i].c_d_id).html(data[i].mobile_number);
				}else if(data[i].count_val == 1){
					$('#email_show_'+data[i].c_d_id).html(data[i].email);
					$('#mobile_show_'+data[i].c_d_id).html(data[i].mobile_number);
				}else{

					var email_ = data[i].email.split('____||||');
					var mobile_ = data[i].mobile_number.split('____||||');
					$('#email_show_'+data[i].c_d_id).html('<select id="select_email_'+data[i].c_d_id+'"></select>');
					for(var e = 0; e < email_.length; e++){
						$('#select_email_'+data[i].c_d_id).append('<option value="'+data[i].c_d_id+e+'">'+email_[e]+'</option>');
					}
					$('#mobile_show_'+data[i].c_d_id).html('');
					for(var m = 0; m < mobile_.length; m++){
						$('#mobile_show_'+data[i].c_d_id).append('<span id="span_'+data[i].c_d_id+'" class="mobile_span_'+data[i].c_d_id+m+'" style="display:none;">'+mobile_[m]+'<input type="hidden" class="'+data[i].c_d_id+'" id="sel_'+data[i].c_d_id+m+'" value="'+mobile_[m]+'"></span>');
						$('span.mobile_span_'+data[i].c_d_id+'0').slideDown();
					}

					$(document).on('change','#select_email_'+data[i].c_d_id+'',function(){
						var select_ = $(this).val();
						var select_input = $('input#sel_'+select_).val();
						var hide_span = $('input#sel_'+select_).attr('class');
						$('span#span_'+hide_span).hide();
						$('span.mobile_span_'+select_).show();
					});
				}
			}else{
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:25.5%;">'+capitaliseFirstLetter(data[i].company_name)+'</td><td class="data_span" id="units_show_'+data[i].c_d_id+'" style="width:10.5%;">Loding..</td><td class="data_span" id="email_show_'+data[i].c_d_id+'" style="width:17.5%;">'+data[i].email+'</td><td class="data_span" id="mobile_show_'+data[i].c_d_id+'" style="width:7.5%;">'+data[i].mobile_number+'</td><td class="data_span" style="width:12%;">'+data[i].state+'</td><td class="data_span" style="width:12%;">'+data[i].city+'</td><td class="data_span" style="width:15%;"><a href="Customer_Add/Customer_Edit/'+data[i].c_d_id+'"><i class="fa fa-wrench edit" style="width: 15%;display: inline-block;line-height: 31px;font-size: 18px;padding: 0% 5% 0% 8%;margin-right: 1px;"></i></a><a href="Customer_Add/Customer_Delete/'+data[i].c_d_id+'"><i class="fa fa-trash-o delete" style="width: 15%;display: inline-block;line-height: 31px;font-size: 18px;padding: 0% 5% 0% 8%;margin-right: 1px;"></i></a><a href="Customer_Add/Customer_view/'+data[i].c_d_id+'"><i class="fa fa-file-pdf-o" style="width: 15%;display: inline-block;line-height: 31px;font-size: 18px;padding: 0% 5% 0% 8%;margin-right: 1px;background-color: #F1B735;color: #fbfbfb;"></i></a></td></tr>');				
				
				var units_ = data[i].units.split('----');
				var units_ids_ = data[i].units_ids.split('----');
				$('#units_show_'+data[i].c_d_id).html('<select id="select_units_'+data[i].c_d_id+'"><option value="" disabled="" selected="">Select</option></select>');
				for(var u = 0; u < units_.length; u++){
					$('#select_units_'+data[i].c_d_id).append('<option value="'+data[i].c_d_id+'||||'+units_[u]+'||||'+units_ids_[u]+'">'+units_[u]+'</option>');
				}

				$(document).on('change','#select_units_'+data[i].c_d_id+'', function(){
					var select_ = $(this).val();

					$.getJSON(URL+"Customer_Add/Customer_Units_Emails_Get?value="+select_,function (data_) {

						for (var n = 0; n < data_.length; n++) {
							var email_ = data_[n].email.split('____||||');
							var mobile_ = data_[n].mobile_number.split('____||||');
							$('#email_show_'+data_[n].c_d_id).html('<select id="select_email_'+data_[n].c_d_id+'"></select>');
							for(var e = 0; e < email_.length; e++){
								$('#select_email_'+data_[n].c_d_id).append('<option value="'+data_[n].c_d_id+e+'">'+email_[e]+'</option>');
							}
							$('#mobile_show_'+data_[n].c_d_id).html('');
							for(var m = 0; m < mobile_.length; m++){
								$('#mobile_show_'+data_[n].c_d_id).append('<span id="span_'+data_[n].c_d_id+'" class="mobile_span_'+data_[n].c_d_id+m+'" style="display:none;">'+mobile_[m]+'<input type="hidden" class="'+data_[n].c_d_id+'" id="sel_'+data_[n].c_d_id+m+'" value="'+mobile_[m]+'"></span>');
								$('span.mobile_span_'+data_[n].c_d_id+'0').slideDown();
							}

							$(document).on('change','#select_email_'+data_[n].c_d_id+'',function(){
								var select_ = $(this).val();
								var select_input = $('input#sel_'+select_).val();
								var hide_span = $('input#sel_'+select_).attr('class');
								$('span#span_'+hide_span).hide();
								$('span.mobile_span_'+select_).show();
							});
						}

					});
				});

			}

			/*if(data[i].count_val == 0){
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:27.5%;">'+capitaliseFirstLetter(data[i].company_name)+'</td><td class="data_span" style="width:19.72%;">'+data[i].email+'</td><td class="data_span" style="width:7.5%;">'+data[i].mobile_number+'</td><td class="data_span" style="width:15%;">'+data[i].state+'</td><td class="data_span" style="width:15%;">'+data[i].city+'</td><td class="data_span" style="width:10%;"><a href="Customer_Add/Customer_Edit/'+data[i].c_d_id+'"><i class="fa fa-wrench edit"></i></a><a href="Customer_Add/Customer_Delete/'+data[i].c_d_id+'"><i class="fa fa-trash-o delete"></i></a></td></tr>');
			}else if(data[i].count_val == 1){
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:27.5%;">'+capitaliseFirstLetter(data[i].company_name)+'</td><td class="data_span" style="width:19.72%;">'+data[i].email+'</td><td class="data_span" style="width:7.5%;">'+data[i].mobile_number+'</td><td class="data_span" style="width:15%;">'+data[i].state+'</td><td class="data_span" style="width:15%;">'+data[i].city+'</td><td class="data_span" style="width:10%;"><a href="Customer_Add/Customer_Edit/'+data[i].c_d_id+'"><i class="fa fa-wrench edit"></i></a><a href="Customer_Add/Customer_Delete/'+data[i].c_d_id+'"><i class="fa fa-trash-o delete"></i></a></td></tr>');
			}else{
				
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:27.5%;">'+capitaliseFirstLetter(data[i].company_name)+'</td><td class="data_span" id="email_'+data[i].c_d_id+'" style="width:19.72%;"><select id="select_email_'+data[i].c_d_id+'" class="select_email"></select></td><td class="data_span" id="mobile_'+data[i].c_d_id+'" style="width:7.5%;"></td><td class="data_span" style="width:15%;">'+data[i].state+'</td><td class="data_span" style="width:15%;">'+data[i].city+'</td><td class="data_span" style="width:10%;"><a href="Customer_Add/Customer_Edit/'+data[i].c_d_id+'"><i class="fa fa-wrench edit"></i></a><a href="Customer_Add/Customer_Delete/'+data[i].c_d_id+'"><i class="fa fa-trash-o delete"></i></a> <a href="Customer_Add/Customer_view/'+data[i].c_d_id+'"><i class="fa fa-file-pdf-o"></i></a></td></tr>');
				var email_ = data[i].email.split('____||||');
				var mobile_ = data[i].mobile_number.split('____||||');

				for(var e = 0; e < email_.length; e++){
					$('#select_email_'+data[i].c_d_id).append('<option value="'+data[i].c_d_id+'---'+data[i].c_d_id+e+'">'+email_[e]+'</option>');
				}

				for(var m = 0; m < mobile_.length; m++){
					$('#mobile_'+data[i].c_d_id).append('<span id="'+data[i].c_d_id+'" class="mobile_span_'+data[i].c_d_id+m+'" style="display:none;">'+mobile_[m]+'<input type="hidden" id="'+data[i].c_d_id+m+'" value="'+mobile_[m]+'"></span>');

					$('span.mobile_span_'+data[i].c_d_id+'0').slideDown();
				}

			}*/
		}

		$(function(){
			$('select.select_email').change(function(){
				var select_ = $(this).val().split('---');
				
				$('td#mobile_'+select_[0]+' span#'+select_[1]).hide();
				$('td#mobile_'+select_[0]+' span.mobile_span_'+select_[1]).show();

			});
		});

    	pagination_buttons(data[0].lastpage,page,priority);
	});
}
</script>
<?php   if(isset($_GET['priority'])) {?>
<script type="text/javascript">search_priority();</script>

<?php   } else {?>
<script type="text/javascript">fetch_all_data(1,'');</script>
<?php   } ?>

<script type="text/javascript">
function pagination_buttons (lastpage_id,page,priority=0) {

  var pn=page; var lastPage = lastpage_id;

  if(pn < 1) { pn = 1; } else if(pn > lastPage) { pn = lastPage; }
   
  var centerPages = ""; var sub1 = pn - 1; var sub2 = pn - 2; var add1 = pn + 1; var add2 = pn + 2;

  if (pn == 1) {

    centerPages += '<span onclick=pagination('+pn+','+priority+') class="pagination_active">'+pn+'</span>';
    centerPages += '<span onclick=pagination('+add1+','+priority+')>'+add1+'</span>';
  }
  else if (pn == lastPage) {
    centerPages += '<span onclick=pagination('+sub1+','+priority+')>'+sub1+'</span>';
    centerPages += '<span onclick=pagination('+pn+','+priority+') class="pagination_active">'+pn+'</span>';
  }
  else if (pn > 2 && pn < (lastPage - 1)) {
    centerPages += '<span onclick=pagination('+sub2+','+priority+')>'+sub2+'</span>';
    centerPages += '<span onclick=pagination('+sub1+','+priority+')>'+sub1+'</span>';
    centerPages += '<span onclick=pagination('+pn+','+priority+') class="pagination_active">'+pn+'</span>';
    centerPages += '<span onclick=pagination('+add1+','+priority+')>'+add1+'</span>';
    centerPages += '<span onclick=pagination('+add2+','+priority+')>'+add2+'</span>';
  }
  else if (pn > 1 && pn < lastPage) {
    centerPages += '<span onclick=pagination('+sub1+','+priority+')>'+sub1+'</span>';
    centerPages += '<span onclick=pagination('+pn+','+priority+') class="pagination_active">'+pn+'</span>';
    centerPages += '<span onclick=pagination('+add1+','+priority+')>'+add1+'</span>';
  }

  var paginationDisplay = "";

  if (lastPage != "1") {

    if (pn != 1) {

      previous = pn - 1;
      paginationDisplay +=  '<span onclick=pagination(1) class="p_back" style="border-right:1px solid #CCCCCC;"><img src="public/images/first.gif" /></span>';
      paginationDisplay +=  '<span onclick=pagination('+previous+','+priority+') class="p_back" style="border-right:1px solid #CCCCCC;"><img src="public/images/back.gif" /></span>';
    }

    paginationDisplay += centerPages ;

    if (pn != lastPage) {

      nextPage = pn + 1;
      paginationDisplay +=  '<span onclick=pagination('+lastPage+','+priority+') class="p_next"><img src="public/images/last.gif" /></span>';
      paginationDisplay +=  '<span onclick=pagination('+nextPage+','+priority+') class="p_next"><img src="public/images/next.gif" /></span>';
    }
  }


  $('#pagination').html(paginationDisplay);
  
}

function pagination (page,priority=0) {
  fetch_all_data(page,'',priority);
}

 
	$(document).ready(function () {
		
		/*$.getJSON(URL+"Customer_Add/Customer_Details",{page:page,id:id},function (data) {
			$('#Customer_Details_Data_Div_').html('');
			$('#img_').html('');
			for (var i = 0; i < data.length; i++) {
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:27.5%;">'+capitaliseFirstLetter(data[i].company_name)+'</td><td class="data_span" style="width:19.72%;">'+data[i].email+'</td><td class="data_span" style="width:7.5%;">'+data[i].mobile_number+'</td><td class="data_span" style="width:15%;">'+data[i].state+'</td><td class="data_span" style="width:15%;">'+data[i].city+'</td><td class="data_span" style="width:10%;"><a href="Customer_Add/Customer_Edit/'+data[i].c_d_id+'"><i class="fa fa-wrench edit"></i></a><a href="Customer_Add/Customer_Delete/'+data[i].c_d_id+'"><i class="fa fa-trash-o delete"></i></a></td></tr>');
			}
			
			$("div.holder").jPages({
	            containerID: "Customer_Details_Data_Div_",
	            perPage: 10,
	            keyBrowse: true,
	            scrollBrowse: false,
	            animation: "bounceIn",
	            callback: function (pages,items) {
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });
		});*/
	
		$('#Search').keyup(function(){
			$(this).autocomplete({
			    source: URL+"Customer_Add/Get_costm",
			    minLength: 3,
			    select: function(event, data) {
			    	Customer_Details_Data_Div(data.item.c_d_id);
			    }
			});
		});

	});

function search_customer()
{
	var v=$("#Search").val();
	if(v=='')
	{
alert("pls give some company name");
return false;
	}
//alert(URL+"Customer_Add/customer_details_autocom_val?value="+v);
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Customer_Add/customer_details_autocom_val?value="+v,function (data) {
	   	$('#Customer_Details_Data_Div_').html('');
	   	var coun = 1;
		for (var i = 0; i < data.length; i++) {
			if(data[i].units == 0){
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:25.5%;">'+capitaliseFirstLetter(data[i].company_name)+'</td><td class="data_span" style="width:10.5%;">'+data[i].units+'</td><td class="data_span" id="email_show_'+data[i].c_d_id+'" style="width:17.5%;">Loding..</td><td class="data_span" id="mobile_show_'+data[i].c_d_id+'" style="width:7.5%;">Loding..</td><td class="data_span" style="width:12%;">'+data[i].state+'</td><td class="data_span" style="width:12%;">'+data[i].city+'</td><td class="data_span" style="width:15%;"><a href="Customer_Add/Customer_Edit/'+data[i].c_d_id+'"><i class="fa fa-wrench edit" style="width: 15%;display: inline-block;line-height: 31px;font-size: 18px;padding: 0% 5% 0% 8%;margin-right: 1px;"></i></a><a href="Customer_Add/Customer_Delete/'+data[i].c_d_id+'"><i class="fa fa-trash-o delete" style="width: 15%;display: inline-block;line-height: 31px;font-size: 18px;padding: 0% 5% 0% 8%;margin-right: 1px;"></i></a><a href="Customer_Add/Customer_view/'+data[i].c_d_id+'"><i class="fa fa-file-pdf-o" style="width: 15%;display: inline-block;line-height: 31px;font-size: 18px;padding: 0% 5% 0% 8%;margin-right: 1px;background-color: #F1B735;color: #fbfbfb;"></i></a></td></tr>');
				if(data[i].count_val == 0){
					$('#email_show_'+data[i].c_d_id).html(data[i].email);
					$('#mobile_show_'+data[i].c_d_id).html(data[i].mobile_number);
				}else if(data[i].count_val == 1){
					$('#email_show_'+data[i].c_d_id).html(data[i].email);
					$('#mobile_show_'+data[i].c_d_id).html(data[i].mobile_number);
				}else{

					var email_ = data[i].email.split('____||||');
					var mobile_ = data[i].mobile_number.split('____||||');
					$('#email_show_'+data[i].c_d_id).html('<select id="select_email_'+data[i].c_d_id+'"></select>');
					for(var e = 0; e < email_.length; e++){
						$('#select_email_'+data[i].c_d_id).append('<option value="'+data[i].c_d_id+e+'">'+email_[e]+'</option>');
					}
					$('#mobile_show_'+data[i].c_d_id).html('');
					for(var m = 0; m < mobile_.length; m++){
						$('#mobile_show_'+data[i].c_d_id).append('<span id="span_'+data[i].c_d_id+'" class="mobile_span_'+data[i].c_d_id+m+'" style="display:none;">'+mobile_[m]+'<input type="hidden" class="'+data[i].c_d_id+'" id="sel_'+data[i].c_d_id+m+'" value="'+mobile_[m]+'"></span>');
						$('span.mobile_span_'+data[i].c_d_id+'0').slideDown();
					}

					$(document).on('change','#select_email_'+data[i].c_d_id+'',function(){
						var select_ = $(this).val();
						var select_input = $('input#sel_'+select_).val();
						var hide_span = $('input#sel_'+select_).attr('class');
						$('span#span_'+hide_span).hide();
						$('span.mobile_span_'+select_).show();
					});
				}
			}else{
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:27.5%;">'+capitaliseFirstLetter(data[i].company_name)+'</td><td class="data_span" id="units_show_'+data[i].c_d_id+'" style="width:19.72%;">Loding..</td><td class="data_span" id="email_show_'+data[i].c_d_id+'" style="width:19.72%;">'+data[i].email+'</td><td class="data_span" id="mobile_show_'+data[i].c_d_id+'" style="width:7.5%;">'+data[i].mobile_number+'</td><td class="data_span" style="width:15%;">'+data[i].state+'</td><td class="data_span" style="width:15%;">'+data[i].city+'</td><td class="data_span" style="width:10%;"><a href="Customer_Add/Customer_Edit/'+data[i].c_d_id+'"><i class="fa fa-wrench edit" style="width: 35%;display: inline-block;line-height: 31px;font-size: 18px;padding: 0% 5% 0% 8%;margin-right: 1px;"></i></a><a href="Customer_Add/Customer_Delete/'+data[i].c_d_id+'"><i class="fa fa-trash-o delete" style="width: 35%;display: inline-block;line-height: 31px;font-size: 18px;padding: 0% 5% 0% 8%;margin-right: 1px;"></i></a></td></tr>');				
				
				var units_ = data[i].units.split('----');
				var units_ids_ = data[i].units_ids.split('----');
				$('#units_show_'+data[i].c_d_id).html('<select id="select_units_'+data[i].c_d_id+'"><option value="" disabled="" selected="">Select</option></select>');
				for(var u = 0; u < units_.length; u++){
					$('#select_units_'+data[i].c_d_id).append('<option value="'+data[i].c_d_id+'||||'+units_[u]+'||||'+units_ids_[u]+'">'+units_[u]+'</option>');
				}

				$(document).on('change','#select_units_'+data[i].c_d_id+'', function(){
					var select_ = $(this).val();

					$.getJSON(URL+"Customer_Add/Customer_Units_Emails_Get?value="+select_,function (data_) {

						for (var n = 0; n < data_.length; n++) {
							var email_ = data_[n].email.split('____||||');
							var mobile_ = data_[n].mobile_number.split('____||||');
							$('#email_show_'+data_[n].c_d_id).html('<select id="select_email_'+data_[n].c_d_id+'"></select>');
							for(var e = 0; e < email_.length; e++){
								$('#select_email_'+data_[n].c_d_id).append('<option value="'+data_[n].c_d_id+e+'">'+email_[e]+'</option>');
							}
							$('#mobile_show_'+data_[n].c_d_id).html('');
							for(var m = 0; m < mobile_.length; m++){
								$('#mobile_show_'+data_[n].c_d_id).append('<span id="span_'+data_[n].c_d_id+'" class="mobile_span_'+data_[n].c_d_id+m+'" style="display:none;">'+mobile_[m]+'<input type="hidden" class="'+data_[n].c_d_id+'" id="sel_'+data_[n].c_d_id+m+'" value="'+mobile_[m]+'"></span>');
								$('span.mobile_span_'+data_[n].c_d_id+'0').slideDown();
							}

							$(document).on('change','#select_email_'+data_[n].c_d_id+'',function(){
								var select_ = $(this).val();
								var select_input = $('input#sel_'+select_).val();
								var hide_span = $('input#sel_'+select_).attr('class');
								$('span#span_'+hide_span).hide();
								$('span.mobile_span_'+select_).show();
							});
						}

					});
				});
			}
		}

	   	$("div.holder").jPages({
	            containerID: "Customer_Details_Data_Div_",
	            perPage: 10,
	            keyBrowse: true,
	            scrollBrowse: false,
	            animation: "flipInX",
	            callback: function (pages,items) {
	            	$('#pagination').slideUp();
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });
   	});
}
function Customer_Details_Data_Div(value){

	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Customer_Add/customer_details_autocom?id="+value,function (data) {
	   	$('#Customer_Details_Data_Div_').html('');
	   	var coun = 1;
		for (var i = 0; i < data.length; i++) {
			if(data[i].units == 0){
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:25.5%;">'+capitaliseFirstLetter(data[i].company_name)+'</td><td class="data_span" style="width:10.5%;">'+data[i].units+'</td><td class="data_span" id="email_show_'+data[i].c_d_id+'" style="width:17.5%;">Loding..</td><td class="data_span" id="mobile_show_'+data[i].c_d_id+'" style="width:7.5%;">Loding..</td><td class="data_span" style="width:12%;">'+data[i].state+'</td><td class="data_span" style="width:12%;">'+data[i].city+'</td><td class="data_span" style="width:15%;"><a href="Customer_Add/Customer_Edit/'+data[i].c_d_id+'"><i class="fa fa-wrench edit" style="width: 15%;display: inline-block;line-height: 31px;font-size: 18px;padding: 0% 5% 0% 8%;margin-right: 1px;"></i></a><a href="Customer_Add/Customer_Delete/'+data[i].c_d_id+'"><i class="fa fa-trash-o delete" style="width: 15%;display: inline-block;line-height: 31px;font-size: 18px;padding: 0% 5% 0% 8%;margin-right: 1px;"></i></a><a href="Customer_Add/Customer_view/'+data[i].c_d_id+'"><i class="fa fa-file-pdf-o" style="width: 15%;display: inline-block;line-height: 31px;font-size: 18px;padding: 0% 5% 0% 8%;margin-right: 1px;background-color: #F1B735;color: #fbfbfb;"></i></a></td></tr>');
				if(data[i].count_val == 0){
					$('#email_show_'+data[i].c_d_id).html(data[i].email);
					$('#mobile_show_'+data[i].c_d_id).html(data[i].mobile_number);
				}else if(data[i].count_val == 1){
					$('#email_show_'+data[i].c_d_id).html(data[i].email);
					$('#mobile_show_'+data[i].c_d_id).html(data[i].mobile_number);
				}else{

					var email_ = data[i].email.split('____||||');
					var mobile_ = data[i].mobile_number.split('____||||');
					$('#email_show_'+data[i].c_d_id).html('<select id="select_email_'+data[i].c_d_id+'"></select>');
					for(var e = 0; e < email_.length; e++){
						$('#select_email_'+data[i].c_d_id).append('<option value="'+data[i].c_d_id+e+'">'+email_[e]+'</option>');
					}
					$('#mobile_show_'+data[i].c_d_id).html('');
					for(var m = 0; m < mobile_.length; m++){
						$('#mobile_show_'+data[i].c_d_id).append('<span id="span_'+data[i].c_d_id+'" class="mobile_span_'+data[i].c_d_id+m+'" style="display:none;">'+mobile_[m]+'<input type="hidden" class="'+data[i].c_d_id+'" id="sel_'+data[i].c_d_id+m+'" value="'+mobile_[m]+'"></span>');
						$('span.mobile_span_'+data[i].c_d_id+'0').slideDown();
					}

					$(document).on('change','#select_email_'+data[i].c_d_id+'',function(){
						var select_ = $(this).val();
						var select_input = $('input#sel_'+select_).val();
						var hide_span = $('input#sel_'+select_).attr('class');
						$('span#span_'+hide_span).hide();
						$('span.mobile_span_'+select_).show();
					});
				}
			}else{
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:27.5%;">'+capitaliseFirstLetter(data[i].company_name)+'</td><td class="data_span" id="units_show_'+data[i].c_d_id+'" style="width:19.72%;">Loding..</td><td class="data_span" id="email_show_'+data[i].c_d_id+'" style="width:19.72%;">'+data[i].email+'</td><td class="data_span" id="mobile_show_'+data[i].c_d_id+'" style="width:7.5%;">'+data[i].mobile_number+'</td><td class="data_span" style="width:15%;">'+data[i].state+'</td><td class="data_span" style="width:15%;">'+data[i].city+'</td><td class="data_span" style="width:10%;"><a href="Customer_Add/Customer_Edit/'+data[i].c_d_id+'"><i class="fa fa-wrench edit" style="width: 35%;display: inline-block;line-height: 31px;font-size: 18px;padding: 0% 5% 0% 8%;margin-right: 1px;"></i></a><a href="Customer_Add/Customer_Delete/'+data[i].c_d_id+'"><i class="fa fa-trash-o delete" style="width: 35%;display: inline-block;line-height: 31px;font-size: 18px;padding: 0% 5% 0% 8%;margin-right: 1px;"></i></a></td></tr>');				
				
				var units_ = data[i].units.split('----');
				var units_ids_ = data[i].units_ids.split('----');
				$('#units_show_'+data[i].c_d_id).html('<select id="select_units_'+data[i].c_d_id+'"><option value="" disabled="" selected="">Select</option></select>');
				for(var u = 0; u < units_.length; u++){
					$('#select_units_'+data[i].c_d_id).append('<option value="'+data[i].c_d_id+'||||'+units_[u]+'||||'+units_ids_[u]+'">'+units_[u]+'</option>');
				}

				$(document).on('change','#select_units_'+data[i].c_d_id+'', function(){
					var select_ = $(this).val();

					$.getJSON(URL+"Customer_Add/Customer_Units_Emails_Get?value="+select_,function (data_) {

						for (var n = 0; n < data_.length; n++) {
							var email_ = data_[n].email.split('____||||');
							var mobile_ = data_[n].mobile_number.split('____||||');
							$('#email_show_'+data_[n].c_d_id).html('<select id="select_email_'+data_[n].c_d_id+'"></select>');
							for(var e = 0; e < email_.length; e++){
								$('#select_email_'+data_[n].c_d_id).append('<option value="'+data_[n].c_d_id+e+'">'+email_[e]+'</option>');
							}
							$('#mobile_show_'+data_[n].c_d_id).html('');
							for(var m = 0; m < mobile_.length; m++){
								$('#mobile_show_'+data_[n].c_d_id).append('<span id="span_'+data_[n].c_d_id+'" class="mobile_span_'+data_[n].c_d_id+m+'" style="display:none;">'+mobile_[m]+'<input type="hidden" class="'+data_[n].c_d_id+'" id="sel_'+data_[n].c_d_id+m+'" value="'+mobile_[m]+'"></span>');
								$('span.mobile_span_'+data_[n].c_d_id+'0').slideDown();
							}

							$(document).on('change','#select_email_'+data_[n].c_d_id+'',function(){
								var select_ = $(this).val();
								var select_input = $('input#sel_'+select_).val();
								var hide_span = $('input#sel_'+select_).attr('class');
								$('span#span_'+hide_span).hide();
								$('span.mobile_span_'+select_).show();
							});
						}

					});
				});
			}
		}

	   	$("div.holder").jPages({
	            containerID: "Customer_Details_Data_Div_",
	            perPage: 10,
	            keyBrowse: true,
	            scrollBrowse: false,
	            animation: "flipInX",
	            callback: function (pages,items) {
	            	$('#pagination').slideUp();
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });
   	});
}

function capitaliseFirstLetter(string)
{
    return string.charAt(0).toUpperCase() + string.slice(1);
}
</script>