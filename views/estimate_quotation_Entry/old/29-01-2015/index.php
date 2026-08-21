<div id="Dashbord_Msg">
	<?php   
		echo '<h3><i class="fa fa-info-circle"></i>Manage Quotation Entry </h3>';
	?>
</div>
<?php    $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php    $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<?php   
	echo '<input type="hidden" value="'.$Email.'" id="admin_or_emp">';
?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php    echo URL;?>Quotation_Entry" class="prese"><i class="fa fa-align-justify"></i>Quotation Details</a>
		<a href="<?php    echo URL;?>Quotation_Entry/Add_Quotation_" ><i class="fa fa-plus"></i>Quotation Entry</a>
		<a><i class="fa fa-wrench"></i>Quotation Edit</a>
		<?php   
			if($Email == 'admin@bheru.in'){
				echo '<a href="'.URL.'Quotation_Entry/Attach_Quotation_To_Customer" ><i class="fa fa-link"></i>Attach Quotation To Customer</a>';
			}else{
				
			}
		?>
	</div>
	
	<div id="data_div">
	<label style="width:60px;">Search <font color="red">*</font> </label><input type="text" id="Search" placeholder="Company Name.." style="padding:6px;width:220px;">
<input type="hidden" id="check_c_d_id">
	
<div>
		<label style="width:100px;">Quotation No.</label><input type="text" id="Quotation_No" placeholder="Quotation No.." style="width:100px;">
		<label style="width:50px;">Item/Des</label><input type="text" placeholder="Items & Description.." id="Items_nd_Description" style="width:230px;">
		<label style="width:40px;">For</label><select id="For" style="width:150px;">
					<option value="0">Select</option>
					<?php   
						foreach ($this->company_details as $value_c_d) {
							echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
						}
					?>
					</select>
		<a id="Find" style="margin-left:5px;margin-top:2px;color:#fff;font-size:18px;width:30px;" class="btn btn-blue">GO</a>
		<input type="hidden" id="check_">
	</div>
		<table id="data_border" style="border-collapse: collapse">
			
			<thead>
				<tr>
				<?php   
					if($Email == 'admin@bheru.in'){
						$email_sms = '<td class="main_span" style="width:5%;">Send</td>';
					}else{
						$email_sms = '<td class="main_span" style="width:5%;">Send</td>';
					}
				?>
					<td class="main_span" style="width:30%;">Company Name</td><td class="main_span" style="width:8%;">Date</td><td class="main_span" style="width:8%;">Time</td><td class="main_span" style="width:10%;">Qt No</td><td class="main_span" style="width:10%;">For</td><td class="main_span">Made By</td><td class="main_span" style="width:18%;">Actions</td><?php   echo $email_sms;?>
				</tr>
			</thead>

			<tbody id="Customer_Details_Data_Div_">
				<tr id="img_"><td><img src="<?php   echo URL;?>public/images/loader_H.gif"></td></tr>
			</tbody>

		</table>

	</div>
	
</div>
<div class="pagination" id="pagination"></div>
<p id="legend2"></p>
<div class="holder"></div>

<link href="<?php    echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
<script src="<?php    echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
<script src="<?php    echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
<link href="<?php    echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />
<script>
	
function fetch_all_data (page,id) {
  var eamil_v = $('#eamil_v').val();
  
  $('#Customer_Details_Data_Div_').html('');
  $('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');  

  $.getJSON(URL+"Quotation_Entry/Quotation_Details_Get/",{page:page,id:id},function (data) {

    $('#Customer_Details_Data_Div_').html('');
    $.each(data, function(i, item) {
		if($('#admin_or_emp').val() == 'admin@bheru.in'){
			if(data[i].Email_Status == 'Pending'){
				var Status = '<a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:100%;color: #fbfbfb;"></i></a>';
			}else if(data[i].Email_Status == 'Error'){
				var Status = '<b style="color:red;">Error</b><a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:100%;color: #fbfbfb;"></i></a>';
			}else{
				var Status = '<b style="color:green;">Sent</b>';
			}
			if(data[i].follow_up == 0){
				var _follow_up_ = '<a href="'+URL+'Quotation_Entry/Quotation_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
			}else if(data[i].follow_up == 'done'){
				var _follow_up_ = '<a href="'+URL+'Quotation_Entry/Quotation_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-check-square-o" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: green;"></i></a>';
			}else{
				var _follow_up_ = '<a href="'+URL+'Quotation_Entry/Quotation_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
			}

			if(data[i].print_root == 'Edit'){
				var print_ = '<a href="'+URL+'Quotation_Entry/Quotation_Edit_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
			}else{
				var print_ = '<a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
			}
			$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span">'+data[i].made_it+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+_follow_up_+print_+'<a href="'+URL+'Quotation_Entry/Quotation_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'Quotation_Entry/Quotation_Delete/'+data[i].Code+'---'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a></td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
		
		}else{
		   if(item.made_it.match($('#admin_or_emp').val())){
			   	if(data[i].Email_Status == 'Pending'){
					var Status = '<b style="color:#D8AB38;">Not Send</b>';
				}else if(data[i].Email_Status == 'Error'){
					var Status = '<b style="color:red;">Error</b>';
				}else{
					var Status = '<b style="color:green;">Sent</b>';
				}
				if(data[i].follow_up == 0){
					var _follow_up_ = '<a href="'+URL+'Quotation_Entry/Quotation_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
				}else if(data[i].follow_up == 'done'){
					var _follow_up_ = '<a href="'+URL+'Quotation_Entry/Quotation_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-check-square-o" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: green;"></i></a>';
				}else{
					var _follow_up_ = '<a href="'+URL+'Quotation_Entry/Quotation_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
				}
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span">'+data[i].made_it+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+_follow_up_+'<a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a><a href="'+URL+'Quotation_Entry/Quotation_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a></td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
		   }
	   }
	});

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


</script>

<script>
	$(document).ready(function () {
		/*$.getJSON(URL+"json/save_quotation_data.json",function (data) {
			$('#Customer_Details_Data_Div_').html('');

			$.each(data, function(i, item) {
				if($('#admin_or_emp').val() == 'admin@bheru.in'){
					if(data[i].Email_Status == 'Pending'){
						var Status = '<a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:100%;color: #fbfbfb;"></i></a>';
					}else if(data[i].Email_Status == 'Error'){
						var Status = '<b style="color:red;">Error</b><a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:100%;color: #fbfbfb;"></i></a>';
					}else{
						var Status = '<b style="color:green;">Sent</b>';
					}
					if(data[i].print_root == 'Edit'){
						var print_ = '<a href="'+URL+'Quotation_Entry/Quotation_Edit_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
					}else{
						var print_ = '<a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a>';
					}
					$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span">'+data[i].made_it+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'<a href="'+URL+'Quotation_Entry/Quotation_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'Quotation_Entry/Quotation_Delete/'+data[i].Code+'---'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a></td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
				
				}else{
				   if(item.made_it.match($('#admin_or_emp').val())){
					   	if(data[i].Email_Status == 'Pending'){
							var Status = '<b style="color:#D8AB38;">Not Send</b>';
						}else if(data[i].Email_Status == 'Error'){
							var Status = '<b style="color:red;">Error</b>';
						}else{
							var Status = '<b style="color:green;">Sent</b>';
						}
						$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span">'+data[i].made_it+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a><a href="'+URL+'Quotation_Entry/Quotation_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a></td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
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
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });

		});*/
	
		$('#Search').keyup(function(){
$('#Quotation_No').val('');
			$('#pagination').hide();
			$(this).autocomplete({
			    source: URL+"Customer_Add/Get_costm",
			    minLength: 3,
			    select: function(event, data) {
			    	//Customer_Details_Scr(data.item.value);
$('#check_c_d_id').val(data.item.c_d_id);

			    }
			});
		});
$('#Items_nd_Description').autocomplete({
		    source: URL+"Quotation_Entry/Get_Item_Info/",
		    minLength: 1,
focus: function(event, ui) {
	        	$('#Quotation_No').val('');
	         
	        }
		});
$(document).on('keyup','#Quotation_No', function(){
				$('#Items_nd_Description').val('');
				$("select#For").val('0');
$('#Search').val('');		
		});
		$('#Search,#Quotation_No,#Items_nd_Description').keyup(function(){
			$('#check_').val('1');
		});

 $(document).on('click','#Find',function(){
 			$('#pagination').hide();
	  		var Search	= $('#check_c_d_id').val();
	  		var Quotation_No	= $('#Quotation_No').val();
	  		var Items_nd_Description	= $('#Items_nd_Description').val();
	  		var For_	= $('#For').val();
	  		var check_ = $('#check_').val();
	  		if(check_ == '' || check_ == null){
	  			alert('Could not get data..');
	  			return false;
	  		}else if(Quotation_No != ''){
	  			qt_Details_Scr(Quotation_No);
				$('#data_border').slideDown();
	  		}else{
	  			var values = '?com='+Search+'&qt_no='+Quotation_No+'&it_des='+Items_nd_Description+'&for='+For_;
	  			qt_Details_Send(values);
	  			$('#data_border').slideDown();
	  		}
	   });
$(document).on('change','#For',function(){
			$('#Quotation_No').val('');
$('#check_').val('1');
		});
$('#Quotation_No').keyup(function(){
				$('#Items_nd_Description').val('');
				
		});
});
function qt_Details_Send(values){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Quotation_Entry/qt_Details_Get_/"+values,function (data) {
		$('#Customer_Details_Data_Div_').html('');
			
			$.each(data, function(i, item) {
				if($('#admin_or_emp').val() == 'admin@bheru.in'){
					
						if(data[i].Email_Status == 'Pending'){
							var Status = '<a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;width:100%;"></i></a>';
						}else{
							var Status = '<b style="color:green;">Sent</b>';
						}
						$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span">'+data[i].made_it+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a> <a href="'+URL+'Quotation_Entry/Quotation_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'Quotation_Entry/Quotation_Delete/'+data[i].Code+'---'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a></td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
					
				}else{
				   if(item.made_it.match($('#admin_or_emp').val())){
					  
						 	if(data[i].Email_Status == 'Pending'){
								var Status = '<b style="color:#D8AB38;">Not Send</b>';
							}else if(data[i].Email_Status == 'Error'){
								var Status = '<b style="color:red;">Error</b>';
							}else{
								var Status = '<b style="color:green;">Sent</b>';
							}
							$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span">'+data[i].made_it+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a><a href="'+URL+'Quotation_Entry/Quotation_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a></td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
					   	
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
	            	if(items.count == 0){
	            		$('#Customer_Details_Data_Div_').html('<tr><td style="color:red;">Data Not Found..?</td></tr>');
	            	}
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });
	});
}

function qt_Details_Scr(id){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Quotation_Entry/Qt_No_Details_Get_/?qt="+id,function (data) {
		$('#Customer_Details_Data_Div_').html('');
			
			$.each(data, function(i, item) {
				if($('#admin_or_emp').val() == 'admin@bheru.in'){
					
						if(data[i].Email_Status == 'Pending'){
							var Status = '<a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;width:100%;"></i></a>';
						}else{
							var Status = '<b style="color:green;">Sent</b>';
						}
						if(data[i].follow_up == 0){
							var _follow_up_ = '<a href="'+URL+'Quotation_Entry/Quotation_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
						}else if(data[i].follow_up == 'done'){
							var _follow_up_ = '<a href="'+URL+'Quotation_Entry/Quotation_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-check-square-o" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: green;"></i></a>';
						}else{
							var _follow_up_ = '<a href="'+URL+'Quotation_Entry/Quotation_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
						}
						$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span">'+data[i].made_it+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+_follow_up_+'<a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a> <a href="'+URL+'Quotation_Entry/Quotation_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'Quotation_Entry/Quotation_Delete/'+data[i].Code+'---'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a></td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
					
				}else{
				   if(item.made_it.match($('#admin_or_emp').val())){
					  
						 	if(data[i].Email_Status == 'Pending'){
								var Status = '<b style="color:#D8AB38;">Not Send</b>';
							}else if(data[i].Email_Status == 'Error'){
								var Status = '<b style="color:red;">Error</b>';
							}else{
								var Status = '<b style="color:green;">Sent</b>';
							}
							if(data[i].follow_up == 0){
								var _follow_up_ = '<a href="'+URL+'Quotation_Entry/Quotation_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
							}else if(data[i].follow_up == 'done'){
								var _follow_up_ = '<a href="'+URL+'Quotation_Entry/Quotation_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-check-square-o" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: green;"></i></a>';
							}else{
								var _follow_up_ = '<a href="'+URL+'Quotation_Entry/Quotation_Follow_Up/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-exclamation-triangle" style="width:5%;margin-top: 3.4px;margin-bottom: 0px;background-color: #fff;color: #900;"></i></a>';
							}
							$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span">'+data[i].made_it+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+_follow_up_+'<a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a><a href="'+URL+'Quotation_Entry/Quotation_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a></td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
					   	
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
	            	if(items.count == 0){
	            		$('#Customer_Details_Data_Div_').html('<tr><td style="color:red;">Data Not Found..?</td></tr>');
	            	}
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });
	});
}

function Customer_Details_Scr(id){
	$.getJSON(URL+"json/save_quotation_data.json",function (data) {
		$('#Customer_Details_Data_Div_').html('');
			
			$.each(data, function(i, item) {
				if($('#admin_or_emp').val() == 'admin@bheru.in'){
					if(item.company_name.match(id)){
						if(data[i].Email_Status == 'Pending'){
							var Status = '<a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;width:100%;"></i></a>';
						}else{
							var Status = '<b style="color:green;">Sent</b>';
						}
						$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span">'+data[i].made_it+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a> <a href="'+URL+'Quotation_Entry/Quotation_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'Quotation_Entry/Quotation_Delete/'+data[i].Code+'---'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a></td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
					}
				}else{
				   if(item.made_it.match($('#admin_or_emp').val())){
					   if(item.company_name.match(id)){
						 	if(data[i].Email_Status == 'Pending'){
								var Status = '<b style="color:#D8AB38;">Not Send</b>';
							}else if(data[i].Email_Status == 'Error'){
								var Status = '<b style="color:red;">Error</b>';
							}else{
								var Status = '<b style="color:green;">Sent</b>';
							}
							$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span">'+data[i].made_it+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a><a href="'+URL+'Quotation_Entry/Quotation_Edit/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a></td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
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
	            	if(items.count == 0){
	            		$('#Customer_Details_Data_Div_').html('<tr><td style="color:red;">Data Not Found..?</td></tr>');
	            	}
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });
		});
}
function getData(url) {
    var data;
    $.ajax({
        async: false, //thats the trick
         url: URL+"json/save_customer_details.json",
        dataType: 'json',
        success: function(response){
           data = response;
        }
    });
    return data;
}
function capitaliseFirstLetter(string)
{
    return string.charAt(0).toUpperCase() + string.slice(1);
}
</script>