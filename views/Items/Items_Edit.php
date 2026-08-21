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
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Items"><i class="fa fa-align-justify"></i>Items Details</a>
		<a href="<?php   echo URL;?>Items/Items_Add"><i class="fa fa-plus"></i>Items Add</a>
		<a href="<?php   echo URL;?>Items/Items_File_Upload"><i class="fa fa-arrow-circle-o-up"></i>Items File UpLoad</a>
		<a class="prese"><i class="fa fa-wrench"></i>Items Edit</a>
	</div>
	<div id="data_div">
			<div class="row">
				<?php  
					foreach ($this->Items_Select['item_data'] as $key => $value) {
						?>
						<form action="<?php   echo URL;?>Items/Update_Items/<?php echo $value['i_id']?>" method="POST" enctype="multipart/form-data">
						<div class="col-md-4">
							<div style="float:left;width:50%;">
									<label>Select <font color="red">*</font> </label><select name="brand_id" id="Brands"><option value="" disabled selected>Brands</option>
									<option value="0---xyz">XYZ</option>
										<?php  
											foreach ($this->Brands as $key => $brands_value) {
												if($brands_value['id'] == $value['brand_id']){
													echo '<option value="'.$brands_value['id'].'---'.$brands_value['brands_name'].'" selected>'.$brands_value['brands_name'].'</option>';
												}else{
													echo '<option value="'.$brands_value['id'].'---'.$brands_value['brands_name'].'">'.$brands_value['brands_name'].'</option>';
												}
											}
										?>
									</select>
									<br/>
									
									<label for="Item_Description">Item Name <font color="red">*</font> </label><input type="text" name="item_name" value="<?php   echo $value['item_name'];?>" id="Item_Description" placeholder="Item Name" required><br/>

									<label for="Item_Description">Item Description <font color="red">*</font> </label>

                                    <textarea name="item_description"  id="Item_Description" placeholder="Item Description" ><?php   echo $value['item_description'];?></textarea>
									<!--<input type="text" name="item_description" value="<?php   //echo $value['item_description'];?>" id="Item_Description" placeholder="Item Name">--><br/>
									
							 		<label for="purchase_date">Stock Upload Date </label><input type="text" name="stock_upload_date" id="stock_upload_date" value="<?php   echo $value['stock_upload_date'];?>" placeholder="Stock Upload Date" ><br/>

							 		<label for="purchase_date">Expiry Date </label><input type="text" name="expiry_date" id="expiry_date" value="<?php   echo $value['expiry_date'];?>" placeholder="Expiry Date"><br/>

									<label for="purchase_invoice_no">GST </label><input type="text" name="gst" value="<?php   echo $value['gst'];?>" id="gst" placeholder="GST" >

									<label for="box">Rack </label><input type="text" name="box" value="<?php   echo $value['box'];?>" id="box" placeholder="Rack">
									
									<label></label><input type="submit" id="item_add" value="Item UpDate" style="width:25%;color:#fff;" name="save_data" class="btn btn-blue btn-block">
									</div>

									<div class="col-md-4">
									<div style="float:right;width:50%;">
									<label for="qty">HSN </label><input type="text" name="hsn" id="hsn" value="<?php   echo $value['hsn'];?>" placeholder="HSN" required>
									<label for="qty">Qty </label><input type="text" name="qty" id="qty" value="<?php   echo $value['qty'];?>" placeholder="Item Qty">

									<label for="qty">Part No </label><input type="text" name="part_no" id="part_no" value="<?php   echo $value['part_no'];?>" placeholder="Part No" >

									<label for="godown">Godown </label><input type="text" name="godown" value="<?php   echo $value['godown'];?>" id="godown" placeholder="Item Godown">
									<label for="price">Price (Rs)</label><input type="text" name="price" value="<?php   echo $value['price'];?>" id="price" placeholder="Item Price">

									<label for="Minimum Stock Quantity">Minimum Stock Quantity</label><input type="text" name="minimum_stock_quantity" value="<?php   echo $value['minimum_stock_quantity'];?>" id="minimum_stock_quantity" placeholder="Mimimum Stock Quantity">

									<label for="Maximum Stock Quantity">Maximum Stock Quantity</label><input type="text" name="maximum_stock_quantity" value="<?php   echo $value['maximum_stock_quantity'];?>" id="maximum_stock_quantity" placeholder="Maximum Stock Quantity">

									<label for="Supplier Company Name">Supplier Company Name</label><input type="text" name="supplier_company_name" value="<?php   echo $value['supplier_company_name'];?>" id="supplier_company_name" placeholder="Supplier Company Name">
																		

									<input type="hidden" name="ex_qty" value="<?php echo $value['qty'];?>"><br/>
									<!--<label>File</label><input type="file" name="file">-->
									<?php 
										/*if(!empty($value['file_name'])){
											$up = "uploads/items/";
											$var_ = URL.$up.$value['file_name'];
											echo '<span><a target="_blank" href="'.$var_.'">View File</a></span><br/>';
										}else{
											echo '<br/>';
										}*/
										?>
								

							</div>
						
						<?php 	
					}
				?>
			</div>
			</div>

			</form>
 
	
</div>
</div>
</div>

<script src="js/jquery.js"></script> 

<script type="text/javascript">

$(function () {	

	$(document).on('click','#item_add',function(){
	       return true;
		});
	
	$(document).on('paste','#part_no',function(){
		setTimeout(function(){
			ValidateNo();
		},0);
	});

	$(document).on('paste','#purchase_invoice_no',function(){
		setTimeout(function(){
			ValidateNo();
		},0);
	});

	$(document).on('paste','#qty',function(){
		setTimeout(function(){
			ValidateNo();
		},0);
	});

	$(document).on('paste','#box',function(){
		setTimeout(function(){
			ValidateNo();
		},0);
	});

	$(document).on('paste','#price',function(){
		setTimeout(function(){
			ValidatePrice();
		},0);
	});

	$(document).on('paste','#dead_stock',function(){
		setTimeout(function(){
			ValidateNo();
		},0);
	});
	$(document).on('paste','#stock_minimum_quantity',function(){
		setTimeout(function(){
			ValidateNo();
		},0);
	});
	$(document).on('paste','#stock_maximum_quantity',function(){
		setTimeout(function(){
			ValidateNo();
		},0);
	});

	$(document).on('paste','#Item_Name',function(){
		setTimeout(function(){
			allLetter();
		},0);
	});
	$(document).on('paste','#Item_Description',function(){
		setTimeout(function(){
			allLetter();
		},0);
	});

	$(document).on('paste','#godown',function(){
		setTimeout(function(){
			allLetter();
		},0);
	});
 

	function notEmpty(selname,text,id){
		if(selname == '' || selname == null){
			alert(text+' Can Not Be Empty..');
			$('#'+id).focus();
			$('#'+id).css('border','1px solid red');
			return false;
		}else{  
			$('#'+id).css('border','1px solid green');
			return true;
		}
	}

	function allLetter(uname,text,id){
		var regex = new RegExp("^[a-zA-Z0-9*&#()-/., ]+$");
	    var ids = $('#'+id).val();
		if(ids == '' || ids == null){
			alert(text+' Can Not Be Empty. must have alphabet & characters only.');
			$('#'+id).focus();
			$('#'+id).css('border','1px solid red');
			return false;
		}
		else if(!regex.test(uname)){  
			alert(text+' must have alphabet & characters only');  
			$('#'+id).focus();  
			return false;  
		}else{
			$('#'+id).css('border','1px solid green');
			return true;
		}  
	}

/*	function ValidateEmail(uemail,text,id){  
		var mailformat = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;  
		if(uemail == '' || uemail == null){
			alert(text+' Can Not Be Empty..');
			$('#'+id).focus();
			$('#'+id).css('border','1px solid red');
			return false;
		}else if(uemail.match(mailformat)){
			$('#'+id).css('border','1px solid green');
			return true;
		}else{  
			alert("You have entered an invalid email address!");  
			$('#'+id).focus();  
			return false;  
		}
	}*/

 
	
	$("#price").bind('keypress', function (event) {
	    var regex = new RegExp("^[0-9.]+$");
	    var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
	    if (!regex.test(key)) {
	       event.preventDefault();
	       return false;
	    }
	});

	$("#part_no").bind('keypress', function (event) {
	    var regex = new RegExp("^[0-9]+$");
	    var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
	    if (!regex.test(key)) {
	       event.preventDefault();
	       return false;
	    }
	});
 

	$('#purchase_invoice_no').keypress(function (event) {
    var keycode = event.which;
    if (!(event.shiftKey == false && (keycode == 46 || keycode == 8 || keycode == 37 || keycode == 39 || (keycode >= 48 && keycode <= 57)))) {
        event.preventDefault();
    }
	});


	$('#qty').keypress(function (event) {
    var keycode = event.which;
    if (!(event.shiftKey == false && (keycode == 46 || keycode == 8 || keycode == 37 || keycode == 39 || (keycode >= 48 && keycode <= 57)))) {
        event.preventDefault();
    }
	});

	function ValidatePrice(values,msg,id){
		var regex = new RegExp("^[0-9.]+$");
       	var ids = $('#'+id).val();
		if(ids == "" || ids == null){
			alert('Please enter '+msg);
			$('#'+id).focus();
			$('#'+id).css('border','1px solid red');
			return false;
		}else if(!regex.test(values)){
			alert(msg+' must be numbers only.');
			$('#'+id).focus();
			$('#'+id).css('border','1px solid red');
			return false;
		}else{
			$('#'+id).css('border','1px solid green');
			return true;
		}

	}

	function ValidateNo(values,msg,id) {
		var regex = new RegExp("^[0-9]+$");
       	var ids = $('#'+id).val();
		if(ids == "" || ids == null){
			alert('Please enter '+msg);
			$('#'+id).focus();
			$('#'+id).css('border','1px solid red');
			return false;
		}else if(!regex.test(values)){
			alert(msg+' must be numbers only.');
			$('#'+id).focus();
			$('#'+id).css('border','1px solid red');
			return false;
		}else{
			$('#'+id).css('border','1px solid green');
			return true;
		}

    }


	$('#box').keypress(function (event) {
    var keycode = event.which;
    if (!(event.shiftKey == false && (keycode == 46 || keycode == 8 || keycode == 37 || keycode == 39 || (keycode >= 48 && keycode <= 57)))) {
        event.preventDefault();
    }
	});

	
	$('#price').keypress(function (event) {
    var keycode = event.which;
    if (!(event.shiftKey == false && (keycode == 46 || keycode == 8 || keycode == 37 || keycode == 39 || (keycode >= 48 && keycode <= 57)))) {
        event.preventDefault();
    }
	});

	 
	$('#dead_stock').keypress(function (event) {
    var keycode = event.which;
    if (!(event.shiftKey == false && (keycode == 46 || keycode == 8 || keycode == 37 || keycode == 39 || (keycode >= 48 && keycode <= 57)))) {
        event.preventDefault();
    }
	});

 
	$('#stock_minimum_quantity').keypress(function (event) {
    var keycode = event.which;
    if (!(event.shiftKey == false && (keycode == 46 || keycode == 8 || keycode == 37 || keycode == 39 || (keycode >= 48 && keycode <= 57)))) {
        event.preventDefault();
    }
	});
 

	$('#stock_maximum_quantity').keypress(function (event) {
    var keycode = event.which;
    if (!(event.shiftKey == false && (keycode == 46 || keycode == 8 || keycode == 37 || keycode == 39 || (keycode >= 48 && keycode <= 57)))) {
        event.preventDefault();
    }
	});
 
	$("#Item_Name, #Item_Description, #godown").bind('keypress', function (event) {
	    var regex = new RegExp("^[a-zA-Z0-9*&#()-/., ]$");
	    var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
	    if (!regex.test(key)) {
	       event.preventDefault();
	       return false;
	    }
	});

	 
});

</script>