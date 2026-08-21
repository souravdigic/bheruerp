<?php   
$data=$this->permanent_expences_Data_Display;
$e_data=$data['data'][0];
$expences=$data['expences'];
//print_r($e_data);exit;
//print_r($expences);exit;
$company_details=$data['company_details'];
//print_r($company_details);exit;
?>

<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery-ui.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>views/permanent_expences/js/default.js"></script>


<script type="text/javascript" src="<?php   echo URL;?>views/permanent_expences/js/jquery.fileuploadmulti.min_.js"></script>
<script>
function check()
{
var count=document.getElementById('count').value;
for(var j=1;j<=count;j++)
{
  if($("#Description_"+j).length>0 && $("#Description_"+j).val()=='' )
  {
alert('description can not be empty');
return false;
  }
  if($("#exp_"+j).length>0 && $("#exp_"+j).val()=='' )
  {
alert('value can not be empty');
return false;
  }
if($("#name_"+j).length>0 && $("#name_"+j).val()=='' )
  {
alert('name can not be empty');
return false;
  }


}
return true;
}
</script>
<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<link href="<?php   echo URL;?>views/permanent_expences/css/uploadfilemulti.css" rel="stylesheet" type="text/css" />

<div id="Dashbord_Msg">
	<?php  
		
		echo '<h3><i class="fa fa-info-circle"></i>Manage Add permanent_expences </h3>';
	?>
</div>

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
  top: 180%;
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
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>


<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>permanent_expences"><i class="fa fa-align-justify"></i>Daily Expences Details</a>
		<a href="<?php   echo URL;?>permanent_expences/Add_permanent_expences_" class="prese"><i class="fa fa-plus"></i>Daily Expences Entry</a>
		<a><i class="fa fa-wrench"></i>Daily Expences Edit</a>
		
	</div>
	

	<div id="data_div">
	<form action="<?php   echo URL;?>permanent_expences/permanent_expences_Update" method="POST" enctype="multipart/form-data" onsubmit="return check();">
		
		<input type="hidden" name="id" value="<?php   echo $e_data['id']; ?>">
	
	
		
		<br style="clear: both;"/>
		<h3>Date:</h3>
		<div id="data_border" style="border-top: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
				
				<div style="float:left;width:50%;">
					<label>permanent_expences Date <font color="red">*</font> </label><input type="date" value="<?php echo $e_data['date_'];?>" style="width:30%;" name="permanent_expences_Date" id="permanent_expences_Date" placeholder="TIN Number"><br/>
									<label>permanent_expences Name <font color="red">*</font> </label><input type="text" value="<?php echo $e_data['name'];?>" style="width:30%;" name="permanent_expences_name" id="permanent_expences_name" placeholder="name"><br/>

				</div>
				
				
				<input type="hidden" value="<?php   echo rand(0,91020999);?>" id="rad_code" name="rad_code"> 
		</div><br style="clear: both;"/>

		
		<br style="clear: both;"/>
		<h3>Expences Add</h3>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0;">
			
			<div id="data_save_ajax" style="">
			<span class="main" style="margin-left:7px;width:40px;border:1px solid #eee;float:left;"><b>S.No.</b></span>
      	   	<span class="main" style="width:240px;float:left;"><b>Name</b></span>
      	   	<span class="main" style="width:200px;float:left;"><b>Description</b></span>
      	   	<span class="main" style="width:55px;float:left;"><b>Expence</b></span>
      	  
      	   	<span class="main" style="width:55px;float:left;"><b>Delete</b></span>
			
			<div id="sub">
				<input type="hidden" id="count" value="<?php   echo count($expences); ?>">
				<?php   
$c=0;
				foreach($expences as $expence){
$c++;
					?>
<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_<?php   echo $c; ?>">
	<span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;" id="s_n"><?php   echo $c; ?></span>
	<span style="float:left;display:block;width:230px;"><input type="text" id="name_<?php   echo $c?>" name="name[]" value="<?php   echo $expence['name']; ?>" style="width:200px;"></span><span style="float:left;display:block;width:190px;">

<textarea id="Description_<?php   echo $c?>" style="width:200px;" name="des[]"><?php   echo $expence['descriptions'] ?></textarea>

</span>
	<span id="qty_<?php   echo $c?>" style="float:left;display:block;width:20px;"><input type="text" name="exp[]" class="exp_"  value="<?php   echo $expence['value']; ?>" style="width:50px;"></span>
	<span style="float:left;display:block;width:45px;margin-left:120px;">
<input type="hidden" name="exp_id[]" value="<?php   echo $expence['id']; ?>">

		<a id="Delete_Item" rel="<?php   echo $c; ?>" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;"><i class="fa fa-trash-o delete"></i></a></span></div><br/>


<?php   

} ?>


			</div>

			</div>
			<br style="clear: both;"/>

			<div class="q_yab">
				
				<span style="float:left;margin-left:10px;"><b>Name</b><br/><input type="text" id="part_number" style="width:200px;"></span>
				<span style="float:left;margin-left:10px;"><b>Description</b><br/><textarea id="Description" style="width:200px;"></textarea></span>
				<span style="float:left;margin-left:10px;"><b>Expence</b><br/><input type="text" id="Qty" style="width:50px;"></span>
				<!--<span style="float:left;margin-left:10px;"><b>Unit Price</b><br/><input type="text" id="Unit_Price" style="width:70px;"></span>
				<span style="float:left;margin-left:10px;"><b>Dis%</b><br/><input type="text" id="dis" value="0" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:10px;"><b>Dis Price%</b><br/><input type="text" value="0" id="Dis_Price" readonly style="width:80px;"></span>
				<span style="float:left;margin-left:10px;"><b>With Dis%</b><br/><input type="text" value="0" id="With_Price" readonly style="width:80px;"></span>
				<span style="float:left;margin-left:10px;"><b>Total Price</b><br/><input type="text" value="0" id="Total_Price" readonly style="width:110px;"></span>
				<span style="float:left;margin-left:10px;"><b>Del.Period</b><br/><input type="text" id="Del_Period" style="width:70px;"></span>-->
				<span style="float:left;margin-left:10px;"><a class="btn btn-blue add_style" id="add">Add</a></span>
			</div>
			<div style="float:left;">
				<font color="red"><b>Note : You Can Put [%$*-+/'\",.:;!@#^&()-=_] This Special Characters Only</b></font>
			</div>
		
			<input type="text" name="nett_amount" id="nett_amount" readonly style="width:170px;float:right;margin-right:50px;"><label style="float:right;width:100px;">Nett Expences <font color="red">*</font> </label>
			 
		</div>

		<br style="clear: both;"/>
		<h3>Company For</h3>
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				
				
				<div style="float:left;width:50%;">
				
					<label>For <font color="red">*</font> </label>
					<select name="For" required>
					<?php  
						foreach ($company_details as $value_c_d) {
							if($e_data['for_']==$value_c_d['c_d_id'])
							{
					echo '<option selected value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';

							}
							else
							{
					echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';

							}
						}
					?>
					</select><br/>
				
					
				</div>

<div style="float:right;width:50%;">
				<?php   
$payment=$e_data['payment'];
				?>
					<label>Select Payment</label>
					<select name="payment" id="payment">
				<option value="cash" <?php   if($payment=='cash'){echo 'selected';}?> >Cash</option>
				    <option value="cheque" <?php   if($payment=='cheque'){echo 'selected';}?> >Cheque</option>
                      <option value="neft" <?php   if($payment=='neft'){echo 'selected';}?> >Neft</option>
                      <option value="debitcard" <?php   if($payment=='debitcard'){echo 'selected';}?> >Debitcard</option>
                      <option value="creditcard" <?php   if($payment=='creditcard'){echo 'selected';}?> >Creditcard</option>
                      <option value="ime" <?php   if($payment=='ime'){echo 'selected';}?> >Ime</option>
					</select>
					<br/>
				
					
				</div>
				<br style="clear: both;"/>
				<div style="float:left;width:50%;">
				
					<label>Upload <font color="red">*</font> </label>
					<input type="file" name="file" id="file">
					<br/>
				
					
				</div>
                <div style="float:left;width:50%;">
				
					<div id="payment_values">
						<?php  
						if($payment=='ime')
{
echo '<label>IME No<font color="red">*</font> </label> <input type="text" value="'.$e_data['ime_no'].'" name="ime_no" required><label>Bank <font color="red">*</font> </label> <input type="text"   value="'.$e_data['bank'].'" id="bank" name="bank" required><label>Branch <font color="red">*</font> </label> <input type="text"  value="'.$e_data['branch'].'" name="branch" required>';

}
else if($payment=='cheque')
{
echo '<label>Cheque No <font color="red">*</font> </label> <input type="text" value="'.$e_data['cheque_no'].'"name="cheque_no" required><label>Cheque Date <font color="red">*</font> </label> <input type="text" name="cheque_date" value="'.$e_data['cheque_date'].'" required><br/><label>Bank <font color="red">*</font> </label> <input type="text" id="bank" name="bank" value="'.$e_data['bank'].'" required><label>Branch <font color="red">*</font> </label> <input type="text" value="'.$e_data['branch'].'" name="branch" required>';


}else if($payment=='cash')
{

}else if($payment=='neft')
{
echo '<label>UTI No<font color="red">*</font> </label> <input type="text" name="uti_no" value="'.$e_data['uti_no'].'" required><label>Bank <font color="red">*</font> </label> <input type="text" value="'.$e_data['bank'].'" id="bank" name="bank" required><label>Branch <font color="red">*</font> </label> <input type="text"  value="'.$e_data['branch'].'" name="branch" required>';

}else if($payment=='debitcard')
{
echo '<label>Debitcard No<font color="red">*</font> </label> <input type="text" value="'.$e_data['debitcard_no'].'" name="debitcard_no" required><label>Bank <font color="red">*</font> </label> <input type="text" value="'.$e_data['bank'].'" id="bank" name="bank" required><label>Branch <font color="red">*</font> </label> <input type="text"  value="'.$e_data['branch'].'" name="branch" required>';

}else if($payment=='creditcard')
{
echo '<label>Creditcard No<font color="red">*</font> </label> <input type="text" value="'.$e_data['creditcard_no'].'" name="creditcard_no" required><label>Bank <font color="red">*</font> </label> <input type="text" value="'.$e_data['bank'].'" id="bank" name="bank" required><label>Branch <font color="red">*</font> </label> <input type="text"  value="'.$e_data['branch'].'" name="branch" required>';

}
?>
					</div>
				
					
				</div>
				<br style="clear: both;"/>

				<label></label><input type="submit" value="Save daily_expences" style="width:15%;" id="Save_daily_expences" class="btn btn-blue btn-block">
		</div>
		</form>
		</div>
	</div>
	
</div>


