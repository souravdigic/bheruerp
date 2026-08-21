<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>

<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Leads" class="prese"><i class="fa fa-align-justify"></i>Leads Details</a>
		<a href="<?php   echo URL;?>Leads/Add_Leads"><i class="fa fa-plus"></i>Add Leads</a>
		<a><i class="fa fa-wrench"></i>Leads Edit</a>
	</div>
	<div id="data_div">
	<label> Search Company :</label>
	<input type="text" id="Name_Mobile" class="ui-autocomplete-input" autocomplete="off">
	<a class="btn btn-blue" id="invice_get_data" style="margin-left:5px;color:#fff;">GO</a>
		<table id="data_border" style="border-collapse: collapse">
		<thead>
			<tr>
				
				<td class="main_span" style="width:15%;">Company Name</td>
				<td class="main_span" style="width:12%;">Contact Person</td>
				<td class="main_span" style="width:10%;">Lead Source</td>
				<td class="main_span" style="width:8%;">Phone No</td>
				<td class="main_span" style="width:10%;">Email</td>
				<td class="main_span" style="width:8%;">City</td>
				<td class="main_span" style="width:8%;">Date</td>
				<td class="main_span" style="width:8%;">Time</td>
				<td class="main_span" style="width:14%;">Actions</td>
				<td class="main_span" style="width:6%;">Send</td>
				
			</tr>
		</thead>
			<tbody id="Customer_Details_Data_Div_">
				<tr id="img_"><td><img src="<?php echo URL;?>public/images/loader_H.gif"></td></tr>
			</tbody>

		<div class="pagination" id="pagination"></div>
		</table>

	</div>
	
</div>

<a href="#" target="_blank"></a>
<p id="legend2"></p>
<div class="holder"></div>

<link href="<?php   echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
<script src="<?php   echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
<script src="<?php   echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
<link href="<?php   echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />

<script type="text/javascript">
	$(function () {
		 $(document).on('click','#invice_get_data',function(){
		      var Name_Mobile = $('#Name_Mobile').val();
		      if(Name_Mobile != ''){
		      	Leads_Find_Get(Name_Mobile);
		      }
	    });

		$("#Name_Mobile").autocomplete({
	        source: URL+"Quotation_Entry/Get_Customer/",
	        minLength: 1,
	        focus: function(event, ui) {}
      	});

	});

function Leads_Find_Get(Name_Mobile){
	
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	var coun = 1;
	$.getJSON(URL+"Leads/Leads_Details_Get_ByCom/"+Name_Mobile,function (data) {
		$('#Customer_Details_Data_Div_').html('');
			
			$.each(data, function(i, item) {
				if(data[i].qtSetOrNot == 0){
					var _qtSendOrNot_ = '<b style="color:red;font-weight:bold;">Not Send</b>';
				}else{
					var _qtSendOrNot_ = '<b style="color:green;font-weight:bold;">Send</b>';
				}
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:10%;">'+data[i].company_name+'</td><td class="data_span" style="width:15%;">'+data[i].ContactPerson+'</td><td class="data_span" style="width:10%;">'+data[i].LeadSource+'</td><td class="data_span" style="width:10%;">'+data[i].PhoneNumber+'</td><td class="data_span" style="width:10%;">'+data[i].Email+'</td><td class="data_span" style="width:8%;">'+data[i].City+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span"><a href="'+URL+'Leads/LeadsViews/'+data[i].l_id+'" target="_blank"><i class="fa fa-file-pdf-o" style="background-color: #0088cc;margin-right:5px;color: #fbfbfb;"></i></a><a href="'+URL+'Leads/Leads_Edit/'+data[i].l_id+'"><i style="display:inline-block;margin-right:5px;" class="fa fa-wrench edit"></i></a><a href="'+URL+'Leads/Leads_Delete/'+data[i].l_id+'"><i style="display:inline-block;margin-right:5px;" class="fa fa-trash-o delete"></i></a></td><td class="data_span" style="width:6%;">'+_qtSendOrNot_+'</td></tr>');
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
	            	$('div.pagination').slideUp();
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });
	});
	
}


function Leads_Find_(){
	
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	var coun = 1;
	$.getJSON(URL+"Leads/Leads_Details_Get_/",{page:page,id:id}, function (data) {
		$('#Customer_Details_Data_Div_').html('');
			
			$.each(data, function(i, item) {
				if(data[i].qtSetOrNot == 0){
					var _qtSendOrNot_ = '<b style="color:red;font-weight:bold;">Not Send</b>';
				}else{
					var _qtSendOrNot_ = '<b style="color:green;font-weight:bold;">Send</b>';
				}
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:10%;">'+data[i].company_name+'</td><td class="data_span" style="width:15%;">'+data[i].ContactPerson+'</td><td class="data_span" style="width:10%;">'+data[i].LeadSource+'</td><td class="data_span" style="width:10%;">'+data[i].PhoneNumber+'</td><td class="data_span" style="width:10%;">'+data[i].Email+'</td><td class="data_span" style="width:8%;">'+data[i].City+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span"><a href="'+URL+'Leads/LeadsViews/'+data[i].l_id+'" target="_blank"><i class="fa fa-file-pdf-o" style="background-color: #0088cc;margin-right:5px;color: #fbfbfb;"></i></a><a href="'+URL+'Leads/Leads_Edit/'+data[i].l_id+'"><i style="display:inline-block;margin-right:5px;" class="fa fa-wrench edit"></i></a><a href="'+URL+'Leads/Leads_Delete/'+data[i].l_id+'"><i style="display:inline-block;margin-right:5px;" class="fa fa-trash-o delete"></i></a></td><td class="data_span" style="width:6%;">'+_qtSendOrNot_+'</td></tr>');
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
	            	$('div.pagination').slideUp();
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });
	});
	
}


function fetch_all_data(page,id){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	var coun = 1;
	$.getJSON(URL+"Leads/Leads_Details_Get_/",{page:page,id:id},function (data) {
		$('#Customer_Details_Data_Div_').html('');
			
			$.each(data, function(i, item) {
				if(data[i].qtSetOrNot == 0){
					var _qtSendOrNot_ = '<b style="color:red;font-weight:bold;">Not Send</b>';
				}else{
					var _qtSendOrNot_ = '<b style="color:green;font-weight:bold;">Send</b>';
				}
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:10%;">'+data[i].company_name+'</td><td class="data_span" style="width:15%;">'+data[i].ContactPerson+'</td><td class="data_span" style="width:10%;">'+data[i].LeadSource+'</td><td class="data_span" style="width:10%;">'+data[i].PhoneNumber+'</td><td class="data_span" style="width:10%;">'+data[i].Email+'</td><td class="data_span" style="width:8%;">'+data[i].City+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span"><a href="'+URL+'Leads/LeadsViews/'+data[i].l_id+'" target="_blank"><i class="fa fa-file-pdf-o" style="background-color: #0088cc;margin-right:5px;color: #fbfbfb;"></i></a><a href="'+URL+'Leads/Leads_Edit/'+data[i].l_id+'"><i style="display:inline-block;margin-right:5px;" class="fa fa-wrench edit"></i></a><a href="'+URL+'Leads/Leads_Delete/'+data[i].l_id+'"><i style="display:inline-block;margin-right:5px;" class="fa fa-trash-o delete"></i></a></td><td class="data_span" style="width:6%;">'+_qtSendOrNot_+'</td></tr>');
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
