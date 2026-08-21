<input type="hidden" id="con_id" value="<?php echo $_GET['Country_Id'];?>">
<script>
	$(document).ready(function () {
		$.getJSON(URL+"Country_State_City/countrys_details",function (data) {
			var con_id = $('#con_id').val();
			$('#Span_Country_Name').html('<select id="Country_Name" name="Country_Name"></select>');
			
			for (var i = 0; i < data.length; i++) {
				if(data[i].country_id == con_id){
					$('#Country_Name').append('<option value="'+data[i].country_id+'" selected>'+data[i].country_name+'</option>');
				}else{
					$('#Country_Name').append('<option value="'+data[i].country_id+'">'+data[i].country_name+'</option>');
				}
			}
			$('#Country_Name').selectBoxIt();
		});

		
	});

</script>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Country_State_City/State_Info"><i class="fa fa-align-justify"></i>State Details</a>
		<a href="<?php   echo URL;?>Country_State_City/State_Add" class="prese"><i class="fa fa-plus"></i>State Add</a>
		<a><i class="fa fa-wrench"></i>State Edit</a>
	</div>
	<div id="data_div">
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<form action="<?php   echo URL;?>Country_State_City/Update_State/<?php echo $_GET['State_Id'];?>" method="POST">
					<div style="float:left;width:50%;">
						<label>Country Name <font color="red">*</font> </label>
						<span id="Span_Country_Name">
						<select id="Country_Name" name="Country_Name"></select>
						</span>
						<br/><br/>
						<label>State Nmae <font color="red">*</font> </label><input type="text" name="State_Name" id="State_Name" value="<?php echo $_GET['State_Name'];?>" placeholder="State Name" required><br/>

						<label></label><input type="submit" id="save_company" value="State Update" name="save_data" class="btn btn-blue btn-block">
					</div>
			</form>
		</div>
	</div>
	
</div>
