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

<script type="text/javascript" src="<?php   echo URL;?>views/bank/js/default.js"></script>

<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage bank Add </h3>';
	?>
</div>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>bank"><i class="fa fa-align-justify"></i>bank Details</a>
		<a href="<?php   echo URL;?>bank/bank_Add"><i class="fa fa-plus"></i>bank Add</a>
		<a href="<?php   echo URL;?>bank/bank_File_Upload" class="prese"><i class="fa fa-arrow-circle-o-up"></i>bank File UpLoad</a>
		<a><i class="fa fa-wrench"></i>bank Edit</a>
	</div>
	<div id="data_div">
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0.1%;">
			<br/>
			<form action="<?php   echo URL;?>bank/Xls_Files_Data_Save" method="POST" enctype="multipart/form-data">
				<div style="float:left;width:50%;">
							
						
							<input type="hidden" name="rand_code" id="rand_code" value="<?php   echo rand(0,999999);?>">
							<br/>
							<label></label>
							<input type="file" name="xls_file">

							<label></label><input type="submit" id="save_company" value="UpLoad" name="save_data" class="btn btn-blue btn-block">
				</div>
				Xlsx File would be like this format..
				<div><a href="<?php   echo URL;?>public/images/xlsx_bank_file_upload_img2017.jpg" target="_blank"><img width="200px" src="<?php   echo URL;?>public/images/xlsx_bank_file_upload_img2017.jpg"></a></div>
			</form>
		</div>
	</div>
	
</div>
