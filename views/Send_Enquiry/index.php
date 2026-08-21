<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage Send Enquiry </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<?php 
	echo '<input type="hidden" value="'.$Email.'" id="admin_or_emp">';
?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Send_Enquiry" class="prese"><i class="fa fa-align-justify"></i>Enquiry Details</a>
		<a href="<?php   echo URL;?>Send_Enquiry/Add_Enquiry_" ><i class="fa fa-plus"></i>Enquiry Entry</a>
		<a><i class="fa fa-wrench"></i>Enquiry Edit</a>
		<?php  
			if($Email == 'admin@bheru.in'){
				//echo '<a href="'.URL.'Send_Enquiry/Attach_Enquiry_To_Supplier" ><i class="fa fa-link"></i>Attach Enquiry To Customer Supplier</a>';
			}else{
				
			}
		?>
	</div>
	
	<div id="data_div">
	<label style="width:60px;">Search <font color="red">*</font> </label><input type="text" id="Search" placeholder="Company Name.." style="padding:6px;width:300px;">
		
		<table id="data_border" style="border-collapse: collapse">
			
			<thead>
				<tr>
				<?php  
					if($Email == 'admin@bheru.in'){
						$email_sms = '<td class="main_span" style="width:5%;">EMAIL & SMS</td>';
					}else{
						$email_sms = '';
					}
				?>
					<td class="main_span" style="width:10%;">Brand</td><td class="main_span" style="width:30%;">Company Name</td><td class="main_span" style="width:8%;">Date</td><td class="main_span" style="width:8%;">Time</td><td class="main_span" style="width:10%;">Enq No</td><td class="main_span" style="width:10%;">For</td><td class="main_span" style="width:14%;">Actions</td><?php echo $email_sms;?>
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

<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery-ui.js"></script>
<link href="<?php    echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />

<script>
	$(function () {

		fetch_all_data(1,'');

$('#Search').autocomplete({
			    source: URL+"Send_Enquiry/Get_Supplier",
			    minLength: 1,
			    select: function(event, data) {
			    	Customer_Details_Scr(data.item.value);
			    }
			});
	
		/*$('#Search').keyup(function(){
			$(this).autocomplete({
			    source: URL+"Send_Enquiry/Get_Supplier",
			    minLength: 3,
			    select: function(event, data) {
			    	Customer_Details_Scr(data.item.value);
			    }
			});
		});*/
});

	function fetch_all_data(page,id){
		$.getJSON(URL+"Send_Enquiry/GetEnquiryRecords",{page:page,id:id},function (data) {
			$('#Customer_Details_Data_Div_').html('');
			
			$.each(data, function(i, item) {
				if($('#admin_or_emp').val() == 'admin@bheru.in'){
					if(data[i].Email_Status == 'Pending'){
						var Status = '<a href="'+URL+'Send_Enquiry/Enquiry_Sent_Email_And_Sms/'+data[i].e_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:40%;color: #fbfbfb;"></i></a>';
					}else if(data[i].Email_Status == 'Error'){
						var Status = '<b style="color:red;">Error</b><a href="'+URL+'Send_Enquiry/Enquiry_Sent_Email_And_Sms/'+data[i].e_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:40%;color: #fbfbfb;"></i></a>';
					}else{
						var Status = '<b style="color:green;">Sent</b>';
					}
					if(data[i].print_root == 'Edit'){
						var print_ = '<a href="'+URL+'Send_Enquiry/Enquiry_Edit_Print/'+data[i].e_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:19%;color: #fbfbfb;"></i></a>';
					}else{
						var print_ = '<a href="'+URL+'Send_Enquiry/Enquiry_Print/'+data[i].e_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:19%;color: #fbfbfb;"></i></a>';
					}
					$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:10%;border-left: 0px solid #c3c5ce;">'+data[i].brand+'</td><td class="data_span" style="width:30%;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].enquiry_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'<a href="'+URL+'Send_Enquiry/Enquiry_Edit/'+data[i].e_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:19%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'Send_Enquiry/Enquiry_Delete/'+data[i].Code+'---'+data[i].e_s_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:19%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a><a href="'+URL+'Send_Enquiry/convert_to_purchase/'+data[i].e_s_id+'" class="link_icon_sty">Convert To PO</a></td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
				
				}else{
				   if(item.made_it.match($('#admin_or_emp').val())){
						$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:10%;border-left: 0px solid #c3c5ce;">'+data[i].brand+'</td><td class="data_span" style="width:30%;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].enquiry_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'Send_Enquiry/Enquiry_Print/'+data[i].e_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:19%;color: #fbfbfb;"></i></a></td></tr>');
				   }
			   }
			});
			$('#pagination').show();
			pagination_buttons(data[0].lastpage,page);

		/*$("div.holder").jPages({
	        containerID: "Customer_Details_Data_Div_",
	        perPage: 10,
	        keyBrowse: true,
	        scrollBrowse: false,
	        animation: "flipInX",
	            callback: function (pages,items) {
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });*/

		});
	}

function Customer_Details_Scr(id){
	$.getJSON(URL+"Send_Enquiry/GetEnquiryRecordsByCom",{id:id},function (data) {
		$('#Customer_Details_Data_Div_').html('');
			
			$.each(data, function(i, item) {
				if($('#admin_or_emp').val() == 'admin@bheru.in'){
					if(item.supplier_name.match(id)){
						if(data[i].Email_Status == 'Pending'){
							var Status = '<a href="'+URL+'Send_Enquiry/Enquiry_Sent_Email_And_Sms/'+data[i].e_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;width:40%;"></i></a>';
						}else{
							var Status = '<b style="color:green;">Sent</b>';
						}
						$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:10%;border-left: 0px solid #c3c5ce;">'+data[i].brand+'</td><td class="data_span" style="width:30%;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].enquiry_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'Send_Enquiry/Enquiry_Print/'+data[i].e_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:18.5%;color: #fbfbfb;"></i></a> <a href="'+URL+'Send_Enquiry/Enquiry_Edit/'+data[i].e_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:18.5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'Send_Enquiry/Enquiry_Delete/'+data[i].Code+'---'+data[i].e_s_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:19%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a><a href="'+URL+'Send_Enquiry/convert_to_purchase/'+data[i].e_s_id+'" class="link_icon_sty">Convert To PO</a></td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
					}
				}else{
				   if(item.made_it.match($('#admin_or_emp').val())){
					   if(item.supplier_name.match(id)){
					 	 	if(data[i].Email_Status == 'Pending'){
								var Status = '<a href="'+URL+'Send_Enquiry/Enquiry_Sent_Email_And_Sms/'+data[i].e_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a>';
							}else{
								var Status = '<b style="color:green;">Sent</b>';
							}
							$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:10%;border-left: 0px solid #c3c5ce;">'+data[i].brand+'</td><td class="data_span" style="width:30%;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].enquiry_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'Send_Enquiry/Enquiry_Print/'+data[i].e_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:19%;color: #fbfbfb;"></i></a></td></tr>');
						
					   }	
					}
			   }
			});
			
			$("div.holder").jPages({
	            containerID: "Customer_Details_Data_Div_",
	            perPage: 10,
	            keyBrowse: true,
	            scrollBrowse: false,
	            animation: "flipInX",
	            callback: function (pages,items) {
	            	$('#pagination').hide();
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

function getData(url) {
    var data_;
    $.ajax({
    	 type: "GET",
        async: false, //thats the trick
        url: URL+"json/save_customer_details.json",
        dataType: 'json',
        data: {limit: 3}, 
        success: function(data){
        	
           data_ = data;

        }
    });
    return data_;
}
function capitaliseFirstLetter(string)
{
    return string.charAt(0).toUpperCase() + string.slice(1);
}
</script>