<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage Citys </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Country_State_City/City_Info" class="prese"><i class="fa fa-align-justify"></i>Citys Details</a>
		<a href="<?php   echo URL;?>Country_State_City/City_Add"><i class="fa fa-plus"></i>Citys Add</a>
		<a><i class="fa fa-wrench"></i>Citys Edit</a>
	</div>
	<div id="data_div" align="center">
		
			 <table id="data_border" style="border-collapse: collapse;width:80%;">
	
			<thead>
				<tr>
					<td class="main_span" style="width:25.5%;">Country Name</td><td class="main_span" style="width:19.72%;">State Name</td><td class="main_span" style="width:19.72%;">City Name</td><td class="main_span" style="width:10%;">Actions</td>
				</tr>
			</thead>

			<tbody id="Customer_Details_Data_Div_">
				<tr id="img_"><td><img src="<?php echo URL;?>public/images/loader_H.gif"></td></tr>
			</tbody>

		</table>

	</div>
	
</div>
<p id="legend2">
        </p>
        <div class="holder">
        </div>
<link href="<?php   echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
<script src="<?php   echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
<script src="<?php   echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
<link href="<?php   echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />
<script>
	
	$(function () {
		$.getJSON(URL+"Country_State_City/citys_details",function (data) {
			$('#Customer_Details_Data_Div_').html('');
			$('#img_').html('');
			for (var i = 0; i < data.length; i++) {
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:27.5%;">'+data[i].country_name+'</td><td class="data_span">'+data[i].statename+'</td><td class="data_span">'+data[i].city+'</td><td class="data_span" style="width:10%;"><a href="'+URL+'Country_State_City/City_Edit/?State_Id='+data[i].sid+'&City_Name='+data[i].city+'&Country_Id='+data[i].countryid+'&City_Id='+data[i].cid+'"><i class="fa fa-wrench edit"></i></a><a href="'+URL+'Country_State_City/City_Delete/'+data[i].cid+'"><i class="fa fa-trash-o delete"></i></a></td></tr>');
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
		});
		

	});

</script>