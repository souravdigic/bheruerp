<?php   //print_r($value);exit;?>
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

<script type="text/javascript" src="<?php   echo URL;?>views/Items2017/js/default.js"></script>

<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Items2017"><i class="fa fa-align-justify"></i>Items2017 Details</a>
		<a href="<?php   echo URL;?>Items2017/Items2017_Add"><i class="fa fa-plus"></i>Items2017 Add</a>
		<a href="<?php   echo URL;?>Items2017/Items2017_File_Upload"><i class="fa fa-arrow-circle-o-up"></i>Items2017 File UpLoad</a>
		<a class="prese"><i class="fa fa-wrench"></i>Items2017 Edit</a>
	</div>
	<div id="data_div">
			<div class="row">

				<?php  

					foreach ($this->Items2017_Select['item_data'] as $key => $value) {
						?>
						<form action="<?php   echo URL;?>Items2017/Update_Items2017/<?php echo $value['i_id']?>" method="POST" enctype="multipart/form-data">
						<div class="col-md-4">
							<div style="float:left;width:50%;">
									<label>Select <font color="red">*</font> </label><select name="Brands" id="Brands"><option value="" disabled <?php   if($value['brands']==''){echo "selected"; }?> >Brands</option>
									<option value="0---xyz">XYZ</option>
										<?php  
											foreach ($this->Brands as $key => $brands_value) {
												if($brands_value['brands_name'] == $value['brands']){
													echo '<option value="'.$brands_value['id'].'---'.$brands_value['brands_name'].'" selected>'.$brands_value['brands_name'].'</option>';
												}else{
													echo '<option value="'.$brands_value['id'].'---'.$brands_value['brands_name'].'">'.$brands_value['brands_name'].'</option>';
												}
											}
										?>
									</select>
									<br/>
									<label for="part_no">Part No </label><input type="text" name="part_no" id="part_no" value="<?php   echo $value['item_description'];?>" placeholder="Part No">
									<label for="Item_Name">Model Name  <font color="red">*</font> </label><input type="text" value="<?php   echo $value['item_name'];?>" name="Item_Name" id="Item_Name" placeholder="Model Name.."><br/>
									<label for="Item_Description">Item Name <font color="red">*</font> </label><input type="text" name="Item_Description" value="<?php   echo $value['ItemName'];?>" id="Item_Description" placeholder="Item Name"><br/>
									
							 		<label for="purchase_date">Purchase Date </label><input type="text" name="purchase_date" id="purchase_date" value="<?php   echo $value['PurchaseDate'];?>" placeholder="Purchase Date">
									<label for="purchase_invoice_no">Purchase Invoice No </label><input type="text" name="purchase_invoice_no" value="<?php   echo $value['PurchaseInvoiceNo'];?>" id="purchase_invoice_no" placeholder="Purchase Invoice No">
									<label for="box">Rack </label><input type="text" name="box" value="<?php   echo $value['Rack'];?>" id="box" placeholder="Rack">
									<label for="mrp">MRP </label><input type="text" name="mrp" id="mrp" placeholder="MRP" value="<?php   echo $value['MRP'];?>">
									<label></label><input type="submit" id="item_add" value="Item UpDate" style="width:25%;color:#fff;" name="save_data" class="btn btn-blue btn-block">
									</div>

									<div class="col-md-4">
									<div style="float:right;width:50%;">
									<label for="qty">Qty </label><input type="text" name="qty" id="qty" value="<?php   echo $value['qty'];?>" placeholder="Item Qty">
									<label for="qty">Box </label><input type="text" name="box" id="box" value="<?php   echo $value['box'];?>" placeholder="Box">
									<label for="godown">Godown </label><input type="text" name="godown" value="<?php   echo $value['godown'];?>" id="godown" placeholder="Item Godown">
									<label for="price">Price (Rs)</label><input type="text" name="price" value="<?php   echo $value['price'];?>" id="price" placeholder="Item Price">
									<label for="dead_stock">Dead Stock </label><input type="text" name="dead_stock" value="<?php   echo $value['DeadStock'];?>" id="dead_stock" placeholder="Dead Stock">
									<label for="stock_minimum_quantity">Stock Minimum Quantity </label><input type="text" value="<?php   echo $value['StockMinimumQuantity'];?>" name="stock_minimum_quantity" id="stock_minimum_quantity" placeholder="Stock Minimum Quantity">
									<label for="stock_maximum_quantity">Stock Maximum Quantity </label><input type="text" value="<?php   echo $value['StockMaximumQuantity'];?>" name="stock_maximum_quantity" id="stock_maximum_quantity" placeholder="Stock Maximum Quantity">

									<input type="hidden" name="ex_qty" value="<?php echo $value['qty'];?>">
									<label>File</label><input type="file" name="file">
									<?php 
										if(!empty($value['FileName'])){
											$up = "uploads/Items2017/";
											$var_ = URL.$up.$value['FileName'];
											echo '<span><a target="_blank" href="'.$var_.'">View File</a></span><br/>';
										}else{
											echo '<br/>';
										}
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
		var Item_name = $('#Item_Name').val();
		var Item_description = $('#Item_Description').val();
		var Part_no = $('#part_no').val();
		var Purchase_date = $('#purchase_date').val();
		var Purchase_invoice_no = $('#purchase_invoice_no').val();
		var Box = $('#box').val();
		var Qty = $('#qty').val();
		var Godown = $('#godown').val();
		var Price = $('#price').val();
		var Dead_stock = $('#dead_stock').val();
		var Stock_minimum_quantity = $('#stock_minimum_quantity').val();
		var Stock_maximum_quantity = $('#stock_maximum_quantity').val();

		if(ValidateNo(Part_no,'Part No','part_no') == true)
		if(allLetter(Item_name,'Model Name','Item_Name') == true)
		if(allLetter(Item_description,'Item Name','Item_Description') == true)
		if(Purchase_date != "" || Purchase_date != null)
		//if(ValidateNo(Purchase_invoice_no,'Purchase Invoice No','purchase_invoice_no') == true)
		//if(ValidateNo(Box,'Rack','box') == true)
		if(ValidateNo(Qty,'Qty','qty') == true)
		//if(allLetter(Godown,'Godown','godown') == true)
		//if(ValidatePrice(Price,'Price','price') == true)
		//if(ValidateNo(Dead_stock,'Dead Stock','dead_stock') == true)
		//if(ValidateNo(Stock_minimum_quantity,'Stock Minimum Quantity','stock_minimum_quantity') == true)
		//if(ValidateNo(Stock_maximum_quantity,'Stock Maximum Quantity','stock_maximum_quantity') == true)
			return true;
		 
		
		return false;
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