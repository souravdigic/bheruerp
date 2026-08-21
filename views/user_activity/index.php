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
		<a href="<?php   echo URL;?>User_activity" class="prese"><i class="fa fa-align-justify"></i>Activity Details</a>
		
	</div>
	<div id="data_div">
	
	
	
	<label style="width:120px;">Employee</label><input type="text" id="Item_Name" style="width:350px;" placeholder="Employee or Admin"><input type="hidden" id="e_a_id"><a id="Find" style="margin-left:5px;color:#fff;font-size:18px;width:30px;" class="btn btn-blue">GO</a>
	
   	<div style="clear:both"></div>
	
	<br>
	<!--<a id="export_to_excel" href="<?php   //echo URL;?>activity/export_to_excel"  style="cursor:pointer;"><img src="<?php   //echo URL;?>public/images/excel.png"></a>-->
	<br>




	<table id="data_border" style="border-collapse: collapse">
		<thead>
			<tr>
				<td class="main_span">SL NO</td>
				<td class="main_span">Employee Name</td>
				<td class="main_span">Module</td>
				<td class="main_span">Details</td>
				<td class="main_span">Date</td>
				<td class="main_span">Time</td>
			
			</tr>
		</thead>
			<tbody id="Customer_Details_Data_Div_">
				<tr id="img_"><td><img src="<?php  echo URL;?>public/images/loader_H.gif"></td></tr>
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

	$("#Find").click(function(){
      if($("#Item_Name").val()=='' && $("#e_a_id").val()=='' )
      {

      }
      else
      {
      	if($("#e_a_id").val()!='')
      	{
        var search=$("#e_a_id").val();
      	}
      	else
      	{
      		var search=$("#Item_Name").val()
      	}
      	fstnch_all_data (1,'',search);

      }
	});
	
	$('#Item_Name').autocomplete({
	    source: URL+"Employee_Add/Get_Employee_Info/",
	    minLength: 1,
	    select: function(event, ui) {
	    	$("#e_a_id").val(ui.item.e_a_id);
	    	
	    }

	});
	$("#Item_Name").keyup(function(){
		$("#e_a_id").val('');

	});

	

	
		
});



function fstnch_all_data (page,id,search='') {
	
	$('#Customer_Details_Data_Div_').html('');
	$('#Customer_Details_Data_Div_').html('<span>Loading Please Wait</span>');	

	$.getJSON(URL+"User_activity/Activity_Details/",{page:page,id:id,search:search},function (data) {


		$('#Customer_Details_Data_Div_').html('');
		for (var i = 0; i < data.length; i++) {

			if(data[i].details.length>50)
			{
              var html=data[i].details.substr(0,50)+'<a href="#" onclick="alert('+"'"+data[i].details+"'"+')">..Details</a>';
			}
			else
			{
				var html=data[i].details;
			}

			
			$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:10.5%;">'+(i+1)+'</td><td class="data_span" style="border-left: 1px solid #c3c5ce;width:10.5%;">'+data[i].emp_name+'</td><td class="data_span" style="border-left: 1px solid #c3c5ce;width:10.5%;">'+data[i].module+'</td><td class="data_span" style="width:19.72%;">'+html+'</td><td class="data_span" style="width:19.72%;">'+data[i].date+'</td><td class="data_span" style="width:27.5%;padding:4px;">'+data[i].time+'</td></tr>');		
		}

		pagination_buttons(data[0].lastpage,page);
		
	});
}

fstnch_all_data(1,'');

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


      	if($("#e_a_id").val()!='')
      	{
        var search=$("#e_a_id").val();
      	}
      	else
      	{
      		var search=$("#Item_Name").val()
      	}
      

      
	fstnch_all_data(page,'',search);
}



	











</script>
