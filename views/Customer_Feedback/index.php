<script type="text/javascript" src="<?php   echo URL;?>views/Employee_Add/js/default.js"></script>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.str_replace('_', ' ', one).' </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Customer_Feedback" class="prese"><i class="fa fa-align-justify"></i>Feedback Details</a>
		<a href="<?php   echo URL;?>Customer_Feedback/Add_Feedback_"><i class="fa fa-plus"></i>Feedbacks Entry </a>
		<a><i class="fa fa-file-text-o"></i>Feedback View</a>
		<a><i class="fa fa-wrench"></i>Feedbacks Edit</a>
		
	</div>
	<div id="data_div">
  <span>
    <label style="width:11%;">Search Feedbacks :</label><input type="text" style="width:40%;" id="Customer_Search"><a id="Find_Go" style="margin-left:5px;margin-top:0px;color:#fff;font-size:18px;width:30px;" class="btn btn-blue">GO</a>
    
	<table id="data_border" style="border-collapse: collapse">
		<thead>
			<tr>
				<td class="main_span" style="width:30%;">Company Name</td><td class="main_span" style="width:13%;">Fresh Or Follow Up</td><td class="main_span" style="width:14%;">Remarks</td><td class="main_span" style="width:7%;">Date</td><td class="main_span" style="width:7%;">Time</td><td class="main_span" style="width:8%;">Made By</td><td class="main_span" style="width:5%;">Actions</td>
			</tr>
		</thead>
		<tbody id="Customer_Details_Data_Div_">
			<tr id="img_"><td><img src="<?php echo URL;?>public/images/loader_H.gif"></td></tr>
		</tbody>
	</table>
		<div class="pagination" id="pagination"></div>
	</div>

</div>


<p id="legend2"></p>
<div class="holder"></div>

<link href="<?php   echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
<script src="<?php   echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
<script src="<?php   echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
<link href="<?php   echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />


<script>
	$(function(){
    $("#Customer_Search").autocomplete({
        source: URL+"Customer_Feedback/Get_Customer_Data/",
        minLength: 1,
       
        focus: function(event, ui) {}

      });
    $(document).on('click','#Find_Go',function(){
      var Search_Feedbacks = $('#Customer_Search').val();
      if(Search_Feedbacks == ''){
        alert('Could Not Be Empty Search Feedbacks Input..?');
        return false;
      }else{
          $('#pagination').hide();
           $.getJSON(URL+"Customer_Feedback/Feedback_Details_Get_For_Ser?Search_Feedbacks="+Search_Feedbacks,function (data) {

            $('#Customer_Details_Data_Div_').html('');
            for (var i = 0; i < data.length; i++) {
              if(data[i].typs_ == 'Remainder'){
                var typs_ = data[i].typs_+'('+data[i].remainder_date+')';
              }else{
                var typs_ = data[i].typs_;
              }  
              $('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].fresh_+'</td><td class="data_span" style="width:10%;">'+typs_+'</td><td class="data_span" style="width:10%;">'+data[i].main_date+'</td><td class="data_span" style="width:10%;">'+data[i].remainder_time+'</td><td class="data_span">'+data[i].made_by+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'Customer_Feedback/Customer_Feedback_View/'+data[i].c_d_id+'" class="link_icon_sty"><i class="fa fa-file-text-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #0088cc;width:30%;color: #fbfbfb;"></i></a></td></tr>');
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
    });
  });

function fetch_all_data (page,id) {
  
  $('#Customer_Details_Data_Div_').html('');
  $('#Customer_Details_Data_Div_').html('<span>Loading Please Wait</span>');  

  $.getJSON(URL+"Customer_Feedback/Feedback_Details/",{page:page,id:id},function (data) {

    $('#Customer_Details_Data_Div_').html('');
    for (var i = 0; i < data.length; i++) {
			if(data[i].typs_ == 'Remainder'){
				var typs_ = data[i].typs_+'('+data[i].remainder_date+')';
			}else{
				var typs_ = data[i].typs_;
			}  
      $('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].fresh_+'</td><td class="data_span" style="width:10%;">'+typs_+'</td><td class="data_span" style="width:10%;">'+data[i].main_date+'</td><td class="data_span" style="width:10%;">'+data[i].remainder_time+'</td><td class="data_span">'+data[i].made_by+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'Customer_Feedback/Customer_Feedback_View/'+data[i].c_d_id+'" class="link_icon_sty"><i class="fa fa-file-text-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #0088cc;width:30%;color: #fbfbfb;"></i></a></td></tr>');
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


</script>