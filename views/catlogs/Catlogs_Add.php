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


<script type="text/javascript" src="<?php   echo URL;?>views/Quotation_Entry/js/jquery.fileuploadmulti.min_.js"></script>

<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<link href="<?php   echo URL;?>views/Quotation_Entry/css/uploadfilemulti.css" rel="stylesheet" type="text/css" />

<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage Items Add </h3>';
	?>
</div>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Catlogs"><i class="fa fa-align-justify"></i>Catlogs Details</a>
		<a href="<?php   echo URL;?>Catlogs/Catlogs_Add" class="prese"><i class="fa fa-plus"></i>Catlogs Add</a>
		<a href="<?php   echo URL;?>Catlogs/Catlog_Send_To_Customer"><i class="fa fa-user"></i>To Customer</a>
		<a href="<?php   echo URL;?>Catlogs/Catlog_Send_To_Supplier"><i class="fa fa-truck"></i>To Supplier</a>
	</div>
	<div id="data_div">
			<div style="float:left;width:50%;">
				<div id="mulitplefileuploader">Upload</div>
	 
				<div id="status"></div>	
				<script>
 
					$(document).ready(function()
					{
					 
					var settings = {
					    url: "Upload_Files",
					    method: "POST",
					    allowedTypes:"jpg,png,gif,doc,docx,pdf,zip",
					    fileName: "myfile",
					    multiple: true,
					    onSuccess:function(files,data,xhr)
					    {
					        $("#status").html("<font color='green'>Upload is success</font>");
					        },
					        afterUploadAll:function()
					        {
					                alert("File uploaded!!");
					        },
					    onError: function(files,status,errMsg)
					    {        
					        $("#status").html("<font color='red'>Upload is Failed</font>");
					    }
					}
					$("#mulitplefileuploader").uploadFile(settings);
					 
					});
					</script>
			</div>
		


		</div>

			</form>
		</div>
	</div>
	
</div>
