<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery-ui.js"></script>

<script type="text/javascript" src="<?php   echo URL;?>views/dc/js/entry_edit.js"></script>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Dc" class="prese"><i class="fa fa-align-justify"></i>DC Bill Details</a>
		<a href="<?php   echo URL;?>Dc/add_dc"><i class="fa fa-plus"></i>DC Bill Add</a>
		<a><i class="fa fa-wrench"></i>Dc Bill Edit</a>
  
	</div>
	<input type="hidden" id="eamil_v" value="<?php   echo $Email;?>">
	<div id="data_div">
  <label> Search Company :</label><input type="text" id="Name_Mobile"> <label style="width:80px;">DC No : </label> <input type="text" id="DC_No" style="width:110px;"> <a class="btn btn-blue" id="invice_get_data" style="margin-left:5px;color:#fff;">GO</a>
		<table id="data_border" style="border-collapse: collapse">
			<thead>
				<tr>
			
					<td class="main_span" style="width:30%;">Company Name</td><td class="main_span" style="width:8%;">Date</td><td class="main_span" style="width:8%;">Time</td><td class="main_span" style="width:10%;">DC No</td><td class="main_span" style="width:6%;">For</td><td class="main_span" style="width:6%;">Emails</td><td class="main_span" style="width:10%;">Made By</td><td class="main_span" style="width:14%;">Actions</td><td class="main_span" style="width:18%;">SEND</td>
				</tr>
			</thead>

			<tbody id="Customer_Details_Data_Div_">
				<tr id="img_"><td><img src="<?php   echo URL;?>public/images/loader_H.gif"></td></tr>
			</tbody>
			<div class="pagination" id="pagination"></div>
		</table>
	<p id="legend2"></p>
  <div class="holder"></div>
  </div>

  <link href="<?php   echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
  <script src="<?php   echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
  <script src="<?php   echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
  <link href="<?php   echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />

</div>

<script>

function get_send_status(val)
		  {
			 
			 var mail_id = $('#dc_mails_'+val).val();
			 
			 var for_ = $('#for_'+val).html();
			 
			 
			 var dc_id = val;
			 
			 var erp = val;
			  
			    $.ajax({
				   url: 'Dc/get_send_status',
				   type:'POST',
				   data:{
				   mail_id:mail_id,
				   id:val
				   },
				    success: function(data){
						
						//alert(data);
						if(data==1)
						{
							
							
							$('#data_spanx_'+erp).html('<i style="font-size:30px;margin-top:10px;color:green;" class="fa fa-share-square"></i><span style="color:green;">Sent</span>');
						}
						if(data==0)
						{
							if(for_=="BH")
							{
							$('#data_spanx_'+erp).html('<a href="Dc/send_mail2/'+mail_id+'-'+dc_id+'"><i style="font-size:30px;margin-top:10px;" class="fa fa-share-square-o"></i></a>');
							$('#pdf_'+erp).attr('href',URL+'Dc/create_pdf2/'+dc_id);
				            }
							else if(for_=="DAC")
							{
							$('#data_spanx_'+erp).html('<a href="Dc/send_mail1/'+mail_id+'-'+dc_id+'"><i style="font-size:30px;margin-top:10px;" class="fa fa-share-square-o"></i></a>');	
							$('#pdf_'+erp).attr('href',URL+'Dc/create_pdf1/'+dc_id);	
							}
						}
					}
					
				});
		  }

	$(function(){
		
		fetch_all_data(1,'');
		
    $(document).on('click','#invice_get_data',function(){
      var DC_No = $('#DC_No').val();
      var Name_Mobile = $('#Name_Mobile').val();
     
        invice_get_data_(Name_Mobile,DC_No);
     
    });

    $('#DC_No').keyup(function(){
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
        $('#Name_Mobile').val('');
        if(numberRegex.test(str)) {
          
        }else{
            alert('not number...');
            return false;
        }
     });

     $('#Name_Mobile').keyup(function(){
         $('#DC_No').val('');
     });

    
  });

function invice_get_data_(Name_Mobile,DC_No){
  /*var eamil_v = $('#eamil_v').val();
  $('#Customer_Details_Data_Div_').html('');
  $('#Customer_Details_Data_Div_').html('<span>Loading Please Wait</span>');  

  $.getJSON(URL+"Dc/dc_get_data_all/",{Name_Mobile:Name_Mobile,DC_No:DC_No},function (data) {

    

  });*/

var eamil_v = $('#eamil_v').val();
$("#pagination").hide();
  $('#Customer_Details_Data_Div_').html('');
  $('#Customer_Details_Data_Div_').html('<span>Loading Please Wait</span>');  

  $.getJSON(URL+"Dc/dc_get_data_all/",{Name_Mobile:Name_Mobile,DC_No:DC_No},function (data) {

      $('#Customer_Details_Data_Div_').html('');
    for(var i = 0; i < data.length; i++) {
		
		var _follow_up_ = '';
		
		var print_ = '';
		
		var Status = '';
       
$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:6%;">'+data[i].date_+'</td><td class="data_span" style="width:7%;">'+data[i].time_+'</td><td class="data_span" style="width:1%;">'+data[i].dc_id+'</td><td class="data_span" id="for_'+data[i].dc_id+'" style="width:8%;">'+data[i].for_+'</td><td class="data_span" id="data_span_'+data[i].dc_id+'" style="width:8%;"></td><td class="data_span" style="width:8%;"><span id="email_data_'+data[i].dc_id+'">'+data[i].made_by+'</span></td><td class="data_span" style="padding-top:0px;width:8%;">'+_follow_up_+print_+'<a href="'+URL+'Dc/dc_Edit/'+data[i].dc_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a><a id="pdf_'+data[i].dc_id+'" href="'+URL+'Dc/Dc_Print/'+data[i].dc_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a><a id="convert_'+data[i].dc_id+'" href="'+URL+'Dc/convert_to_invoice/'+data[i].dc_id+'" class="link_icon_sty" target="_blank">Convert To Invoice</a></td><td class="data_span" id="data_spanx_'+data[i].dc_id+'" style="width:10%;">'+Status+'</td></tr>');


      var mailsxx = data[i].mails.split("||");
	  
	  var id = data[i].dc_id;
	  
	  $('#data_span_'+id).html('<select OnChange="get_send_status('+id+');" style="width:190px;padding:8px;" name="dc_mails[]" id="dc_mails_'+id+'">');
	  
	  $('#dc_mails_'+id).append('<option value="">Please Select</option>');  
	  for(var k = 0; k < mailsxx.length; k++) {
		  
		  var mailyy = mailsxx[k].split("---");
		  
		$('#dc_mails_'+id).append('<option value="'+mailyy[0]+'">'+mailyy[1]+'</option>');  
		  
	  }

	 $('#data_span_'+id).append('</select>'); 
    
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

function fetch_all_data(page,id) {
  $('#pagination').show();
  var eamil_v = $('#eamil_v').val();
  
  $('#Customer_Details_Data_Div_').html('');
  $('#Customer_Details_Data_Div_').html('<span>Loading Please Wait</span>');  

     $.getJSON(URL+"Dc/dc_details_get/",{page:page,id:id}, function (data) {

    $('#Customer_Details_Data_Div_').html('');
    for(var i = 0; i < data.length; i++) {
		
		var _follow_up_ = '';
		
		var print_ = '';
		
		var Status = '';
       
$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:6%;">'+data[i].rdate_+'</td><td class="data_span" style="width:7%;">'+data[i].time_+'</td><td class="data_span" style="width:1%;">'+data[i].dc_id+'</td><td class="data_span" id="for_'+data[i].dc_id+'" style="width:8%;">'+data[i].for_+'</td><td class="data_span" id="data_span_'+data[i].dc_id+'" style="width:8%;"></td><td class="data_span" style="width:8%;"><span id="email_data_'+data[i].dc_id+'">'+data[i].made_by+'</span></td><td class="data_span" style="padding-top:0px;width:8%;">'+_follow_up_+print_+'<a href="'+URL+'Dc/dc_Edit/'+data[i].dc_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'Dc/dc_Delete/'+data[i].dc_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:14%;margin-bottom: 0px;background-color: #d84a38;color: #fbfbfb;"></i></a><a id="pdf_'+data[i].dc_id+'"  class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a><a href="'+URL+'Dc/convert_to_invoice/'+data[i].dc_id+'">convert_to_invoice</a></td><td class="data_span" id="data_spanx_'+data[i].dc_id+'" style="width:10%;">'+Status+'</td></tr>');

		if(data[i].emails_count == 0){

		}else{
	      var mailsxx = data[i].mails.split("||");
		  
		  var id = data[i].dc_id;
		  
		  $('#data_span_'+id).html('<select OnChange="get_send_status('+id+');" style="width:190px;padding:8px;" name="dc_mails[]" id="dc_mails_'+id+'">');
		  
		  $('#dc_mails_'+id).append('<option value="">Please Select</option>');  
		  for(var k = 0; k < mailsxx.length; k++) {
			  
			  var mailyy = mailsxx[k].split("---");
			  
			$('#dc_mails_'+id).append('<option value="'+mailyy[0]+'">'+mailyy[1]+'</option>');  
			  
		  }

		 $('#data_span_'+id).append('</select>'); 
	    }
    }
	pagination_buttons(data[0].lastpage,page);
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



		  
		  
		
		  
		  
		  </script> 