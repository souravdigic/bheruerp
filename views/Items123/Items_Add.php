<style type="text/css">
	br{
		clear: both;
	}
	#lb-back {
		display: inline-block;
		background-color: #ccc;
		position: fixed;
		top: 0%;
		left: 0%;
		width: 100%;
		height: 100%;
		z-index: 999;
		-moz-opacity: 0.5;
		opacity: .50;
		filter: alpha(opacity=50);
	}
	.s-t-t {
		display: inline-block;
		width: 900px;
	 	margin: 0px auto;
		border: 0px solid #000;
		background-color: #ccc;
		overflow: hidden;
	}

.s-t-t-hold {
  background-color: #fff;
 /* width: 500px;
  height: 300px;*/
  position: absolute;
  top: 30%;
  left: 30%;
  margin: 0px auto;
  width: 500px;
  
  padding: 0px;
  border: 10px solid #555555;
  background-color: white;
  z-index:1002;
  overflow: auto;
  -webkit-box-shadow: 0px 0px 10px #444;
     -moz-box-shadow: 0px 0px 10px #444;
          box-shadow: 0px 0px 10px #444;
}
</style>

<div id="lb-back" style="display: none;"></div>
<div class="s-t-t" style="display: none;">
	<div class="s-t-t-hold">
	<br/>
	<div id="How_Many_Members_Div">
	<form>
		<label>How Many Principles : </label><input type="text" id="How_Many_Members" name="How_Many_Members"> <a id="Add_Fildes" style="margin-left:10px;margin-top:3px;">Add</a>
		<div id="text_boxs_appends_div"></div><br/>
		<a class="Cancel" id="Cancel_email_form">Cancel</a><a id="save_email_data_" class="Save">Save</a>
	<br/>
	</form>
	</div>
	<br/>
	</div>
</div>

<script type="text/javascript" src="<?php   echo URL;?>views/Items/js/default.js"></script>

<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage Items Add </h3>';
	?>
</div>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Items"><i class="fa fa-align-justify"></i>Items Details</a>
		<a href="<?php   echo URL;?>Items/Items_Add" class="prese"><i class="fa fa-plus"></i>Items Add</a>
		<a href="<?php   echo URL;?>Items/Items_File_Upload"><i class="fa fa-arrow-circle-o-up"></i>Items File UpLoad</a>
		<a><i class="fa fa-wrench"></i>Items Edit</a>
	</div>
	<div id="data_div">
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0.1%;">
			<br/>
			<form action="<?php   echo URL;?>Items/Insert_Items" method="POST" enctype="multipart/form-data">
				<div style="float:left;width:50%;">
							<label>Select <font color="red">*</font> </label><select name="Brands" id="Brands"><option value="" disabled selected>Brands</option>
								<?php  
									foreach ($this->Brands as $key => $brands_value) {
										echo '<option value="'.$brands_value['id'].'---'.$brands_value['brands_name'].'">'.$brands_value['brands_name'].'</option>';
									}
								?>
							</select>
							<br/>
							<input type="hidden" name="rand_code" id="rand_code" value="<?php   echo rand(0,999999);?>">
							<label>Item  <font color="red">*</font> </label><input type="text" name="Item_Name" id="Item_Name" placeholder="Item Code / Model No. / Name" required><br/>
							<label>Item Description <font color="red">*</font> </label><textarea name="Item_Description" id="Item_Description" placeholder="Item Description" required></textarea><br/>
							<!-- <label>Add <font color="red">*</font></label><a id="Principles">Item Principles</a><br/>
							<table id="data_border" class="Customise_data_table" style="border-collapse: collapse;display:none;">
								<thead>
									<tr>
										<td class="main_span" style="width:19.72%;">Category</td><td class="main_span" style="width:7.5%;">Value</td><td class="main_span" style="width:10%;">Actions</td>
									</tr>
								</thead>
								<tbody id="items_data">
									
								</tbody>
							</table> -->
							<label>Box </label><input type="text" name="box" placeholder="Item Box">
							<label>Qty </label><input type="text" name="qty" placeholder="Item Qty">
							<label>Godown </label><input type="text" name="godown" placeholder="Item Godown">
							<label>Price </label><input type="text" name="price" placeholder="Item Price">
							<label>File</label><input type="file" name="file"><br/>
							<label></label><input type="submit" id="save_company" value="Item Add" name="save_data" class="btn btn-blue btn-block">
				</div>
				
			</form>
		</div>
	</div>
	
</div>
