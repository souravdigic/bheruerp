<link href="<?php     echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="<?php     echo URL;?>public/js/jquery.js"></script>
<script type="text/javascript" src="<?php     echo URL;?>public/js/jquery-ui.js"></script>

<script type="text/javascript" src="<?php     echo URL;?>views/GstSales/js/entry_edit.js"></script>
<div id="Dashbord_Msg">
	<?php    
		echo '<h3><i class="fa fa-info-circle"></i>Manage   </h3>';
	?>
</div>
<?php     $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php     $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php     echo URL;?>GstSales" class="prese"><i class="fa fa-align-justify"></i>Invoice Bill Details</a>
		<a href="<?php     echo URL;?>GstSales/GstSale_Bill"><i class="fa fa-plus"></i>Invoice Bill Add</a>
		<a><i class="fa fa-wrench"></i>GstSales Bill Edit</a>
    <!-- <a href="<?php     //echo URL;?>GstSales/Bill_Test"><i class="fa fa-wrench"></i>Bill Test</a> -->
	</div>
	<input type="hidden" id="eamil_v" value="<?php     echo $Email;?>">
	<div id="data_div">
  <label> Search Company :</label><input type="text" id="Name_Mobile"> <label style="width:80px;">Invoice No : </label> <input type="text" id="Invoice_No" style="width:110px;"> <a class="btn btn-blue" id="invice_get_data" style="margin-left:5px;color:#fff;">GO</a>
		<table id="data_border" style="border-collapse: collapse">
			<thead>
				<tr>
				<?php    
					if($Email == 'admin@srisiddha.com'){
						$email_sms = '<td class="main_span" style="width:5%;">Send</td>';
					}else{
						$email_sms = '';
					}
				?>
					<td class="main_span" style="width:30%;">Company Name</td>
					<td class="main_span" style="width:8%;">Date</td>
					<td class="main_span" style="width:8%;">Time</td>
					<td class="main_span" style="width:10%;">Old or New</td>
					<td class="main_span" style="width:10%;">Invoice No</td>
					<td class="main_span" style="width:6%;">For</td>
					<td class="main_span" style="width:10%;">Made By</td>
					<td class="main_span" style="width:18%;">Actions</td><?php     echo $email_sms;?>
				</tr>
			</thead>

			<tbody id="Customer_Details_Data_Div_">
				<tr id="img_"><td><img src="<?php    echo URL;?>public/images/loader_H.gif"></td></tr>
			</tbody>

		</table>
	</div>
	
</div>
  <div class="pagination" id="pagination"></div>
      <p id="legend2"></p>
      <div class="holder"></div>

      <link href="<?php     echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
<script src="<?php     echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
<script src="<?php     echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
<link href="<?php     echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />
<script>
	$(function(){
    $(document).on('click','#invice_get_data',function(){
      var Invoice_No = $('#Invoice_No').val();
      var Name_Mobile = $('#Name_Mobile').val();
     
        invice_get_data_(Name_Mobile,Invoice_No);
     
    });

    $('#Invoice_No').keyup(function(){
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
        $('#Name_Mobile').val('');
        if(numberRegex.test(str)) {
          
        }else{
           // alert('not number...');
           // return false;
        }
     });

     $('#Name_Mobile').keyup(function(){

         $('#Invoice_No').val('');
     });

    
  });

function invice_get_data_(Name_Mobile,Invoice_No){
  var eamil_v = $('#eamil_v').val();
$('#pagination').hide();
  $('#Customer_Details_Data_Div_').html('');
    $('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
  //$('#Customer_Details_Data_Div_').html('<span>Loading Please Waiteee</span>');  

  $.getJSON(URL+"GstSales/invice_get_data_all/",{Name_Mobile:Name_Mobile,Invoice_No:Invoice_No},function (data) {

    $('#Customer_Details_Data_Div_').html('');
    for (var i = 0; i < data.length; i++) {
      var payment_status='';
      if(data[i].payment_status=='yes')
      {
payment_status='<i class="fa fa-credit-card" style="font-size:24px;color:green"></i>';
      }
      else if(data[i].payment_status=='some')
      {
payment_status='<i class="fa fa-credit-card" style="font-size:24px;color:#D8AB38"></i>';
      }
      else
      {
payment_status='<i class="fa fa-credit-card" style="font-size:24px;color:red"></i>';
      }
        if(data[i].on_or_off == 'off'){
          var on_or_off = '<a href="'+URL+'GstSales/invoice_edit_approval/'+data[i].s_i_b_b_t_id+'---'+data[i].on_off_code+'" class="link_icon_sty"><i class="fa fa-toggle-off" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;border:1px solid #ededed;background-color: #f7f7f7;color: #900;"></i></a>';
        }else{
          var on_or_off = '<a href="'+URL+'GstSales/invoice_edit_approval/'+data[i].s_i_b_b_t_id+'---'+data[i].on_off_code+'" class="link_icon_sty"><i class="fa  fa-toggle-on" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;border:1px solid #ededed;background-color: #f7f7f7;color: rgba(37, 129, 19, 1);"></i></a>';
        }
        if(data[i].delete_ == '0'){
          var sty_ = 'text-decoration:none;';
        }else{
          var sty_ = 'text-decoration:line-through;color:red;';
        }

        if(eamil_v == 'admin@bheru.in'){
            $('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;'+sty_+'">'+data[i].company_name+'</td><td class="data_span" style="width:8%;'+sty_+'">'+data[i].date_+'</td><td class="data_span" style="width:8%;'+sty_+'">'+data[i].time_+'</td><td class="data_span" style="width:10%;'+sty_+'">'+data[i].old_or_new+'</td><td class="data_span" style="width:10%;'+sty_+'">'+data[i].invoice_number+'</td><td class="data_span" style="width:6%;'+sty_+'">'+data[i].for_+'</td><td class="data_span" style="width:10%;'+sty_+'">'+data[i].made_it.replace('@srisiddha.com','')+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'GstSales/Invoice_Print/'+data[i].s_i_b_b_t_id+'/?type=1" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a><a href="'+URL+'GstSales/Invoice_Print/'+data[i].s_i_b_b_t_id+'/?type=2" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a><a href="'+URL+'GstSales/Invoice_Print/'+data[i].s_i_b_b_t_id+'/?type=3" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a><a href="'+URL+'GstSales/Invoice_Edit/'+data[i].s_i_b_b_t_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'GstSales/Invoice_Delete/'+data[i].rand_code+'---'+data[i].s_i_b_b_t_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a>'+on_or_off+payment_status+'<a href="'+URL+'GstSales/invoice_to_dc/'+data[i].s_i_b_b_t_id+'">Convert To Dc</a></td><td class="data_span" style="width:10%;"><a href="'+URL+'/GstSales/GstSales_Sent_Email_And_Sms/'+data[i].s_i_b_b_t_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:100%;color: #fbfbfb;"></i></a></td></tr>');
        }else{
            $('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;'+sty_+'">'+data[i].company_name+'</td><td class="data_span" style="width:8%;'+sty_+'">'+data[i].date_+'</td><td class="data_span" style="width:8%;'+sty_+'">'+data[i].time_+'</td><td class="data_span" style="width:10%;'+sty_+'">'+data[i].old_or_new+'</td><td class="data_span" style="width:10%;'+sty_+'">'+data[i].invoice_number+'</td><td class="data_span" style="width:6%;'+sty_+'">'+data[i].for_+'</td><td class="data_span" style="width:10%;'+sty_+'">'+data[i].made_it.replace('@srisiddha.com','')+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'GstSales/Invoice_Print/'+data[i].s_i_b_b_t_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a><a href="'+URL+'GstSales/Invoice_Edit/'+data[i].s_i_b_b_t_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a></td></tr>');
        }

       
      
    }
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

function fetch_all_data (page,id) {

  setTimeout(function(){  
  var eamil_v = $('#eamil_v').val();
  
  $('#Customer_Details_Data_Div_').html('');
 // $('#Customer_Details_Data_Div_').html('<span>Loading Please Wait</span>');  
 $('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
  $.getJSON(URL+"GstSales/Invoice_Details/",{page:page,id:id},function(data) {
       console.log(data);
    $('#Customer_Details_Data_Div_').html('');
   
    for (var i = 0; i < data.length; i++) {
      var payment_status='';
      if(data[i].payment_status=='yes')
      {
payment_status='<i class="fa fa-credit-card" style="font-size:24px;color:green"></i>';
      }
      else if(data[i].payment_status=='some')
      {
payment_status='<i class="fa fa-credit-card" style="font-size:24px;color:#D8AB38"></i>';
      }
      else
      {
payment_status='<i class="fa fa-credit-card" style="font-size:24px;color:red"></i>';
      }
        if(data[i].on_or_off == 'off'){
          var on_or_off = '<a href="'+URL+'GstSales/invoice_edit_approval/'+data[i].s_i_b_b_t_id+'---'+data[i].on_off_code+'" class="link_icon_sty"><i class="fa fa-toggle-off" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;border:1px solid #ededed;background-color: #f7f7f7;color: #900;"></i></a>';
        }else{
          var on_or_off = '<a href="'+URL+'GstSales/invoice_edit_approval/'+data[i].s_i_b_b_t_id+'---'+data[i].on_off_code+'" class="link_icon_sty"><i class="fa  fa-toggle-on" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;border:1px solid #ededed;background-color: #f7f7f7;color: rgba(37, 129, 19, 1);"></i></a>';
        }
        if(data[i].delete_ == '0'){
          var sty_ = 'text-decoration:none;';
        }else{
          var sty_ = 'text-decoration:line-through;color:red;';
        }
        if(eamil_v == 'admin@bheru.in'){
            $('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;'+sty_+'">'+data[i].company_name+'</td><td class="data_span" style="width:8%;'+sty_+'">'+data[i].date_+'</td><td class="data_span" style="width:8%;'+sty_+'">'+data[i].time_+'</td><td class="data_span" style="width:10%;'+sty_+'">'+data[i].old_or_new+'</td><td class="data_span" style="width:10%;'+sty_+'">'+data[i].invoice_number+'</td><td class="data_span" style="width:6%;'+sty_+'">'+data[i].for_+'</td><td class="data_span" style="width:10%;'+sty_+'">'+data[i].made_it.replace('@srisiddha.com','')+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'GstSales/Invoice_Print/'+data[i].s_i_b_b_t_id+'/?type=1" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a><a href="'+URL+'GstSales/Invoice_Print/'+data[i].s_i_b_b_t_id+'/?type=2" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a><a href="'+URL+'GstSales/Invoice_Print/'+data[i].s_i_b_b_t_id+'/?type=3" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a><a href="'+URL+'GstSales/Invoice_Edit/'+data[i].s_i_b_b_t_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'GstSales/Invoice_Delete/'+data[i].rand_code+'---'+data[i].s_i_b_b_t_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a>'+on_or_off+payment_status+'<a href="'+URL+'GstSales/invoice_to_dc/'+data[i].s_i_b_b_t_id+'">Convert To Dc</a></td><td class="data_span" style="width:10%;"><a href="'+URL+'/GstSales/GstSales_Sent_Email_And_Sms/'+data[i].s_i_b_b_t_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:100%;color: #fbfbfb;"></i></a></td></tr>');
        }else{
            $('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;'+sty_+'">'+data[i].company_name+'</td><td class="data_span" style="width:8%;'+sty_+'">'+data[i].date_+'</td><td class="data_span" style="width:8%;'+sty_+'">'+data[i].time_+'</td><td class="data_span" style="width:10%;'+sty_+'">'+data[i].old_or_new+'</td><td class="data_span" style="width:10%;'+sty_+'">'+data[i].invoice_number+'</td><td class="data_span" style="width:6%;'+sty_+'">'+data[i].for_+'</td><td class="data_span" style="width:10%;'+sty_+'">'+data[i].made_it.replace('@srisiddha.com','')+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'GstSales/Invoice_Print/'+data[i].s_i_b_b_t_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a><a href="'+URL+'GstSales/Invoice_Edit/'+data[i].s_i_b_b_t_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a></td></tr>');
        }

       
      
    }

    pagination_buttons(data[0].lastpage,page);
    
  });
},0);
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