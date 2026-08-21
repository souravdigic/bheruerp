
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Item_Price" class="prese"><i class="fa fa-align-justify"></i>Item Price Details</a>
	</div>
	<div id="data_div">
	<label>Search <font color="red">*</font></label><input type="text" id="item_price_find" placeholder="Item Name Or Code">
		<table id="data_border" style="border-collapse: collapse">
		<thead>
			<tr>
				<td class="main_span">Item Name</td>
				<td class="main_span">Item Description</td>
				<td class="main_span">Unit(Price)</td>
			</tr>
		</thead>
			<tbody id="Customer_Details_Data_Div_">
				
			</tbody>

		<div class="pagination" id="pagination"></div>
		</table>

	</div>
	
</div>
<script>
	$(function () {
		$('#item_price_find').autocomplete({
        source: URL+"Item_Price/Get_Item_Price/",
        minLength: 1,
       
        focus: function(event, ui) {
        	$('#Customer_Details_Data_Div_').html('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:27.5%;">'+ui.item.item_name+'</td><td class="data_span" style="width:27.5%;">'+ui.item.description+'</td><td class="data_span" style="width:19.72%;">'+ui.item.price_+'</td></tr>');
        	
        }

      });
	});
</script>