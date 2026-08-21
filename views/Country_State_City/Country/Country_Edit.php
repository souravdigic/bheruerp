<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Items"><i class="fa fa-align-justify"></i>Items Details</a>
		<a href="<?php   echo URL;?>Items/Items_Add"><i class="fa fa-plus"></i>Items Add</a>
		<a class="prese"><i class="fa fa-wrench"></i>Items Edit</a>
	</div>
	<div id="data_div">
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<?php  
					foreach ($this->Items_Select as $key => $value) {
						?>
						<form action="<?php   echo URL;?>Items/Update_Items/<?php echo $value['i_id']?>" method="POST">
							<div style="float:left;width:50%;">
								<label>Item Name <font color="red">*</font> </label><input type="text" name="data_send[]" id="Item_Name" value="<?php   echo $value['item_name'];?>" placeholder="Item Name" required><br/>
								<label>Item Price <font color="red">*</font> </label><input type="text" name="data_send[]" id="Item_Name" value="<?php   echo $value['item_price'];?>" placeholder="Item Price" required><br/>
								<label>Item Description <font color="red">*</font> </label><textarea name="data_send[]" id="Item_Description" placeholder="Item Description" required><?php   echo $value['item_description'];?></textarea><br/>
								<label></label><input type="submit" id="save_company" value="Item Update" name="save_data" class="btn btn-blue btn-block">
							</div>							
						<?php 	
					}
				?>
			</form>
		</div>
	</div>
	
</div>
