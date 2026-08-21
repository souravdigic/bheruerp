<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage Add Country </h3>';
	?>
</div>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Country_State_City/Country_Info"><i class="fa fa-align-justify"></i>Country Details</a>
		<a href="<?php   echo URL;?>Country_State_City/Country_Add" class="prese"><i class="fa fa-plus"></i>Country Add</a>
	</div>
	<div id="data_div">
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
			<form action="<?php   echo URL;?>Country_State_City/Insert_Countrys" method="POST">
				<div style="float:left;width:50%;">
							<label>Country Name <font color="red">*</font> </label><input type="text" name="Country_Name" id="Country_Name" placeholder="Country Name" required><br/>
							<label></label><input type="submit" id="save_company" value="Item Add" name="save_data" class="btn btn-blue btn-block">
				</div>
				
			</form>
		</div>
	</div>
	
</div>
