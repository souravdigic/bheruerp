<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Add_Brands"><i class="fa fa-align-justify"></i>Brands Details</a>
		<a href="<?php   echo URL;?>Add_Brands/Add_Brands"><i class="fa fa-plus"></i>Brands Add</a>
		<a class="prese"><i class="fa fa-wrench"></i>Brands Edit</a>
	</div>
	<div id="data_div">
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<?php  
					foreach ($this->brands_data_edit as $key => $value) {
						?>
						<form action="<?php   echo URL;?>Add_Brands/Update_Brands/<?php echo $value['id']?>" method="POST">
							<div style="float:left;width:50%;">
								<label>Brands Name <font color="red">*</font> </label><input type="text" name="brands" id="brands_name" value="<?php   echo $value['brands_name'];?>" placeholder="Brands Name" required><br/>
								<label></label><input type="submit" id="save_company" value="Brand Update" name="save_data" class="btn btn-blue btn-block">
							</div>							
						<?php 	
					}
				?>
			</form>
		</div>
	</div>
	
</div>
