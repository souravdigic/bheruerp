<?php   
if(!empty($this->values))
{

$arr = array();

		
$arr = $this->values;

}
else
{
	
$arr = array();	
}

$cnt = 0;

$data_align_span = "";
?>
<script src="http://www.srisiddha.com/IapERP/public/js/jquery_1.9.min.js"></script>
<!--<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery_1.9.min.js"></script>-->
<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery-ui.js"></script>
<script type="text/javascript" src="<?php    echo URL;?>views/estimate_quotation_Entry/js/default.js"></script>
 <link rel="stylesheet" href="<?php    echo URL;?>public/css/bootstrap.min1.css">
 <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script> -->
  <script src="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

<!--<script type="text/javascript" src="<?php    echo URL;?>views/estimate_quotation_Entry/js/jquery.fileuploadmulti.min_.js"></script>-->
<script type="text/javascript">

function add_new_customer()
{
var contact_person=$('#contact_person1').val();
var company_name=$('#company_name1').val();
var mobile_no=$('#mobile_no1').val();
var tin=$('#tin1').val();
var cst=$('#cst1').val();
var area=$('#area1').val();
var email=$('#email1').val();
if(company_name=='')
{
company_name=contact_person;
}
if(contact_person=='')
{
alert('Please give contact person name');
return false;
}
if(mobile_no=='')
{
alert('Please give mobile number');
return false;
}

$.ajax({
url:URL+"estimate_quotation_Entry/add_customer_express",
type:"POST",
data:{
contact_person:contact_person,
company_name:company_name,
mobile_no:mobile_no,
tin:tin,
cst:cst,
area:area,
email:email

},
success:function(data){
alert('You have added this');
$('#close_modal').click();

}


});
}
function save_excel_sheet_to_db()
{
	 $("#save").hide();
	 $("#success_msg").html('<font color="red">please Wait...</font>');
	var Description    = $('input[name^=Description1]');
	
    var item_name  = $('input[name^=item_name]');
	
	var qty  = $('input[name^=qty]');
	
	var rate  = $('input[name^=rate]');
	
	var dis  = $('input[name^=dis]');
	
	var Dis_price  = $('input[name^=Dis_price]');
	
	var With_Price  = $('input[name^=With_Price]');
	
	var total  = $('input[name^=total]');
	
	var Del_Period  = $('input[name^=Del_Period]');
	
	
	var Des = new Array();
	
	var item_name1 = new Array();
	
	var qty1 = new Array();
	
	
	var rate1= new Array();
	
	var dis1 = new Array();
	
	var Dis_price1 = new Array();
	
	var With_Price1 = new Array();
	
	var total1 = new Array();

	var number1=new Array();
	
	var Del_period1 = new Array(); var Dis_show1 = new Array();

	
Object.keys(Description).forEach(function (key) {
  Des.push(Description[key].value);
});

Object.keys(item_name).forEach(function (key) {
  item_name1.push(item_name[key].value);

  var number = 1 + Math.floor(Math.random() * 999999);
  number1.push(number);
});


Object.keys(qty).forEach(function (key) {
  qty1.push(qty[key].value);
});

Object.keys(rate).forEach(function (key) {
  rate1.push(rate[key].value);
});


Object.keys(dis).forEach(function (key) {
	
  dis1.push(dis[key].value);
});


Object.keys(Dis_price).forEach(function (key) {
  Dis_price1.push(Dis_price[key].value);
});


Object.keys(With_Price).forEach(function (key) {
  With_Price1.push(With_Price[key].value);
});


Object.keys(total).forEach(function (key) {
  total1.push(total[key].value);
});


Object.keys(Del_Period).forEach(function (key) {
	//alert(Del_Period[key].value);
  Del_period1.push(Del_Period[key].value);
});

//alert('end');


var rad_code = $('#rad_code').val();
	

	
	 $.ajax({
          url: URL+"estimate_quotation_Entry/add_items_data_savex/",
		  data:{
			Description:Des,
			item_name:item_name1,
			qty:qty1,
			rate:rate1,
			dis:dis1,
			Dis_Price:Dis_price1,
			With_Dis:With_Price1,
			total:total1,
			Del_period:Del_period1,
			
			rad_code:rad_code,
			number:number1  
		  },
          type: 'POST',
         // dataType: 'json',
          asynch:false,
        
          success: function (datas) {
        

         $("#success_msg").html('<font color="green">Data Saved Successfully...</font>');
           $("#upload_via_excel").hide();

          }
  });
	
//alert("Data Saved Sucessfully");	
}


</script>

<link href="<?php    echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<link href="<?php    echo URL;?>views/estimate_quotation_Entry/css/uploadfilemulti.css" rel="stylesheet" type="text/css" />

<div id="Dashbord_Msg">
	<?php   
		
		echo '<h3><i class="fa fa-info-circle"></i>Manage Add estimate_quotation </h3>';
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
<?php    $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php    $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>


<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php    echo URL;?>estimate_quotation_Entry"><i class="fa fa-align-justify"></i>estimate_quotation Details</a>
		<a href="<?php    echo URL;?>estimate_quotation_Entry/Add_estimate_quotation_" class="prese"><i class="fa fa-plus"></i>estimate_quotation Entry</a>
		<a><i class="fa fa-wrench"></i>estimate_quotation Edit</a>
		<?php   
			if($Email == 'admin@bheru.in'){
				//echo '<a href="'.URL.'estimate_quotation_Entry/Attach_estimate_quotation_To_Customer" ><i class="fa fa-link"></i>Attach estimate_quotation To Customer</a>';
			}else{
				
			}
		?>
	</div>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0;">
			<?php    if(empty($this->values)) {?>
		<!-- <form name="upload_via_excel" id="upload_via_excel" enctype="multipart/form-data" method="POST" action="<?php    echo URL;?>estimate_quotation_Entry/get_data_from_excel">
        <h1 style="font-size:24px;">Upload Items via Excel Sheet</h1>
        
		<input type="file" name="item_add_from_excel" id="item_add_from_excel" style="width:80px;" class="btn btn-blue btn-block">
		<input type="submit" name="up_ex" id="up_ex" class="btn btn-blue btn-block" style="width:80px;" value="Upload">
		</form> -->
		<?php    } ?>
		<br>
		</div>
	

	<div id="data_div">
		 <a style="margin-left:20px;margin-top:27px;" class="btn red btn-outline sbold" data-toggle="modal" href="#basic">ADD CUSTOMER</a>
	 <br/><br/><br/>
	<form action="<?php    echo URL;?>estimate_quotation_Entry/estimate_quotation_Save" method="POST" enctype="multipart/form-data">
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<label for="Name_Mobile">Company Name <font color="red">*</font> </label><input type="text" id="Name_Mobile" name="Name_Mobile"><a class="btn btn-blue" id="get_data" style="margin-left:5px;color:#fff;">GO</a>
			<div class="ui-widget" id="data_display">
			</div>
			<br/>
		</div>
		
		<h3>Customer Details</h3>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
				<div style="float:left;width:50%;" id="_data_customer_dis">
					
				</div>

				<div style="float:left;width:50%;">
				<div id="tb_data"></div>
					<input type="hidden" name="Company_Name" id="Company_Name" placeholder="Company Name">
					<input type="hidden" name="Customer_Name" id="Customer_Name" placeholder="Customer Name">
					<input type="hidden" name="TIN_Number" id="TIN_Number" placeholder="TIN Number">
					<input type="hidden" name="CST_Number" id="CST_Number" placeholder="CST Number">
					<input type="hidden" style="margin-left:-3px;width:97px;" name="c_d_id" id="c_d_id"/>
					<input type="hidden" name="Department_Name" id="Department_Name" placeholder="Department Name">
					<input type="hidden" name="Ref_No" id="Ref_No" placeholder="Ref. No.">
					<textarea name="Address" style="display:none;" id="Address" placeholder="Address"></textarea>
					
					<input type="hidden" name="Company_Code" placeholder="Company Code" id="Company_Code">
					<input type="hidden" name="ECC_Number" id="ECC_Number" placeholder="ECC Number">
					<input type="hidden" name="Area_Location" id="Area_Location" placeholder="Area / Location">
					
					<span style="display:none;" id="Country_Span"><select id="Country" name="Country"><option value="India">India</option></select></span>
					<span style="display:none;" id="State_Span"><select id="State" name="State"><option value="">State</option></select></span>
					<span style="display:none;" id="City_Span"><select id="City" name="City"><option value="">City</option></select></span>
					<input type="hidden" name="Mobile_Number" id="Mobile_Number" placeholder="Mobile Number">
					<input type="hidden" name="Landline_Number" id="Landline_Number" placeholder="Landline Number">
					<input type="hidden" name="Pin_Code" id="Pin_Code" placeholder="Pin Code">
					<input type="hidden" name="Landmark" id="Landmark" placeholder="Landmark">
					<input type="hidden" name="Fax" id="Fax" placeholder="Fax">
					<input type="hidden" name="Email" id="Email" placeholder="Email">
				</div>

		</div>
		
		<br style="clear: both;"/>
		<h3>Kind Attn : (Optional)</h3>
		<div id="data_border" style="border-top: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
				
				<div style="float:left;width:50%;">
					<label>estimate_quotation Date <font color="red">*</font> </label><input type="text" value="<?php   echo date('d-m-Y');?>" style="width:30%;" name="estimate_quotation_Date" id="estimate_quotation_Date" placeholder="TIN Number"><br/>
					<label>Email Subject Text <font color="red">*</font> </label><textarea name="Email_Subject_Text" id="Email_Subject_Text" placeholder="Email Subject Text" required></textarea>
				</div>
				
				<div style="float:left;width:50%;">
					<label>estimate_quotation Number <font color="red">*</font> </label>
					<?php   
						
							if(!empty($this->estimate_quotation_Max_Valus)){
								$MAX_VALUE = $this->estimate_quotation_Max_Valus+1;
								echo '<input type="number" name="estimate_quotation_Number" value="'.$MAX_VALUE.'" id="estimate_quotation_Number" readonly>';		
							}else{
								echo '<input type="number" name="estimate_quotation_Number" value="1000" id="estimate_quotation_Number" readonly>';		
							}
						
					?>
					<br/>
					<label>estimate_quotation Start Text <font color="red">*</font> </label><textarea name="estimate_quotation_Start_Text" id="estimate_quotation_Start_Text" placeholder="We are pleased to give our best rates"></textarea>
					
				</div>
				<input type="hidden" value="<?php    echo rand(0,91020999);?>" id="rad_code" name="rad_code"> 
		</div><br style="clear: both;"/>

		
		<br style="clear: both;"/>
		<h3>Item Add</h3>

		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0;">
		<?php   

		if(!empty($arr))
		{
		
		
		?>
			<div id="data_save_ajax" style="display:block;">
            <span class="main" style="display:block;margin-left:7px;width:40px;border:1px solid #eee;float:left;"><b>S.No.</b></span>
      	   	<span class="main" style="display:block;width:130px;float:left;"><b>Item Name</b></span>
      	   	<span class="main" style="display:block;width:285px;float:left;"><b>Description</b></span>
      	   	<span class="main" style="display:block;width:58px;float:left;"><b>Qty</b></span>
      	   		<span class="main" style="display:block;width:105px;float:left;"><b>ActualUnit</b></span>
      	   	<span class="main" style="display:block;width:105px;float:left;"><b>UnitPrice</b></span>
      	   	<span class="main" style="display:block;width:40px;float:left;"><b>Dis%</b></span><br />

      	   	<span class="main" style="display:block;width:75px;float:left;display:none;"><b>Dis Price%</b></span>
      	   	
      	   	<span class="main" style="display:block;width:75px;margin-left:6px;float:left;display:none;"><b>With Dis%</b></span>
      	   	<span class="main" style="display:block;width:80px;float:left;"><b>Total Price</b></span>
      	   	
           <span class="main" style="display:none;width:280px;float:left;display:none;"><b>With_Price_And_Total_Price</b></span>

      	   	<span class="main" style="display:block;width:75px;float:left;"><b>Del.Period</b></span>
      	   	<span class="main" style="display:block;width:45px;float:left;"><b>Delete</b></span>
		<?php   
		}
		else
		{
			?>
		
			
			<div id="data_save_ajax" style="display:none;">
			<span class="main" style="margin-left:7px;width:40px;border:1px solid #eee;float:left;"><b>S.No.</b></span>
      	   	<span class="main" style="width:170px;float:left;"><b>Item Name</b></span>
      	   	<span class="main" style="width:190px;float:left;"><b>Description</b></span>
      	   	<span class="main" style="width:45px;float:left;"><b>Qty</b></span>
      	   	<span class="main" style="width:80px;float:left;"><b>Unit Price</b></span>
      	   	<span class="main" style="width:40px;float:left;"><b>Dis%</b></span>

      	   	<span class="main" style="width:80px;float:left;"><b>Dis Price%</b></span>
      	   	
      	   	<span class="main" style="width:80px;float:left;"><b>With Dis%</b></span>
      	   	<span class="main" style="width:80px;float:left;"><b>Total Price</b></span>

      	   	<span class="main" style="width:60px;float:left;"><b>Del.Period</b></span>
      	   	<span class="main" style="width:50px;float:left;"><b>Delete</b></span>
      	   	<?php   
      	   } ?>
			
			<div id="sub"></div>

			</div>
			<br style="clear: both;"/>

			 <?php   
			if(!empty($arr)){
			foreach($arr as $key)
{
	

$k = $cnt+1;	
$rad_code = "";

$des = $key['C'];

$item_name = $key['B'];

$rate = $key['E'];

$qty = $key['D'];


$dis_per = $key['F'];

if(strpos($dis_per,'-')!==false) 
{
	
	
	$dis_per_arr = str_replace("-","",$dis_per);
	$dis = $dis_per_arr;
	


$with_price = ((100-$dis)/100)*$rate*$qty;

$dis_price = ($dis/100)*$rate;
}
else
{
	
	$dis = $dis_per;
	



$with_price = ((100-$dis)/100)*$rate*$qty;

$dis_price =($dis/100)*$rate;	
}
$del_period = $key['G'];



if($dis_per=='')
{
$tot = $rate * $qty;
}
else
{
	//$new_rate=($rate+($rate*($dis_per/100)));
	$new_rate=$rate;
	$tot=$new_rate*$qty;
	$rate=$new_rate;
}

echo '<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_'.$k.'">
<span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;" id="s_n">'.$k.'</span>';
echo '<span style="float:left;display:block;width:120px;"><input style="margin-left:4px;width:100px;" type="text" name="item_name[]" id="item_name_'.$k.'" value="'.$item_name.'"></span>';

echo '<span style="float:left;display:block;width:274px;"><input style="margin-left:5px;" type="text" name="Description1[]" id="Description_'.$k.'" value="'.$des.'"></span>';
echo '<span id="qty_" style="float:left;display:block;width:56px;"><input style="margin-left:1px;width:52px;" type="text" name="qty[]" id="qty_'.$k.'" value="'.$qty.'"  onkeyup="calc_dis_excel(this.id);"></span>';
echo '<span id="rate_" style="float:left;display:block;width:100px;"><input style="margin-left:3px;width:96px;" type="text" name="rate[]" id="rate_'.$k.'" value="'.$key['E'].'" onkeyup="calc_dis_excel(this.id);"></span>';

//echo '<span id="rate_" style="float:left;display:block;width:100px;"><input style="margin-left:3px;width:96px;" type="text" name="rate[]" id="rate_'.$k.'" value="'.$rate.'" onkeyup="calc_dis_excel(this.id);"></span>';

echo '<span style="float:left;display:block;width:40px;"><input style="margin-left:3px;width:36px;" type="text" name="dis[]" id="dis_'.$k.'" value="'.$dis.'" onkeyup="calc_dis_excel(this.id);"></span><br><br>';

echo '<span style="float:left;display:block;width:120px;"><input style="margin-left:3px;width:110px;" type="hidden" name="Dis_price[]" id="Dis_price_'.$k.'" value="'.$dis_price.'"></span>';
echo '<span style="float:left;display:block;width:120px;"><input style="margin-left:3px;width:110px;" type="hidden" name="With_Price[]" id="With_Price_'.$k.'" value="'.$with_price.'"></span>';

echo '<span style="float:left;display:block;width:120px;" class="total_"  id="total_"><input style="margin-left:3px;width:110px;" type="text" name="total[]" id="total_'.$k.'" value="'.$tot.'"></span>';
//echo '<span style="float:left;display:block;width:45px;" id="Del_Period_"><input style="margin-left:3px;width:40px;" type="text" name="dis_show_add[]" id="dis_show_add'.$k.'" value="'.$dis_show.'"></span>';

echo '<span style="float:left;display:block;width:45px;" id="Del_Period_"><input style="margin-left:3px;width:40px;" type="text" name="Del_Period[]" id="Del_Period_'.$k.'" value="'.$del_period.'"></span>';
//echo '<span id="all_neet_price_" style="float:left;display:block;width:45px;"><input style="margin-left:3px;width:40px;" type="text" name="With_Price_And_Total_Price[]" id="With_Price_And_Total_Price_'.$k.'" value="0"></span>';
echo '<span style="float:left;display:block;width:45px;"><a id="Delete_Item" rel="'.$k.'---'.$rad_code.'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;"><i class="fa fa-trash-o delete"></i></a></span><br/><br></div>';


$cnt++;

}
?>
<input type="button" name="save" id="save" class="btn btn-blue btn-block" style="width:100px;" value="SAVE" onclick="save_excel_sheet_to_db();"/>  
 <div id="success_msg"></div>
 <?php   
			}
			else
			{
			
			?>

			<div class="q_yab">
				
				<span style="float:left;margin-left:5px;"><b>Item Name</b><br/><input type="text" id="part_number" style="width:180px;"></span>
				<span style="float:left;margin-left:5px;"><b>Description</b><br/><textarea id="Description" style="width:200px;"></textarea></span>
				<span style="float:left;margin-left:5px;"><b>Qty</b><br/><input type="text" id="Qty" style="width:50px;"></span>
				<span style="float:left;margin-left:5px;"><b>Unit Price</b><br/><input type="text" id="Unit_Price" style="width:70px;"></span>
				<span style="float:left;margin-left:5px;"><b>Dis%</b><br/><input type="text" id="dis" value="0" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:5px;"><b>Dis Price%</b><br/><input type="text" value="0" id="Dis_Price" readonly style="width:80px;"></span>
				<span style="float:left;margin-left:5px;"><b>With Dis%</b><br/><input type="text" value="0" id="With_Price" readonly style="width:80px;"></span>
				<span style="float:left;margin-left:5px;"><b>Total Price</b><br/><input type="text" value="0" id="Total_Price" readonly style="width:100px;"></span>
				<span style="float:left;margin-left:5px;"><b>Del.Period</b><br/><input type="text" id="Del_Period" style="width:60px;" value="0"></span>
				<span style="float:left;margin-left:5px;"><a class="btn btn-blue add_style" id="add">Add</a></span>
			</div>
			<?php    } ?>
			<div style="float:left;">
				<font color="red"><b>Note : You Can Put [%$*-+/'\",.:;!@#^&()-=_] This Special Characters Only</b></font>
			</div>
			<br style="clear: both;"/>
			<select name="Price_Type" style="width:100px;float:right;">
			<option value="INR">INR</option>
			<option value="USD">USD</option>
			</select>
			<label style="width:100px;float:right;">Price Type :</label>
			<input type="text" name="nett_amount" id="nett_amount" readonly style="width:170px;float:right;margin-right:50px;"><label style="float:right;width:100px;">Nett Amount <font color="red">*</font> </label>
			 
			 <label>For <font color="red">*</font> </label>
					<select name="For" required>
					<?php   
						foreach ($this->company_details as $value_c_d) {
							echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
						}
					?>
					</select><br/>
					<label>Note 1: <font color="red">*</font> </label><textarea name="Note_1" id="Note_1" placeholder="Enter some text here">0</textarea><br/>
		</div>

		<br style="clear: both;"/>
		<h3 style="display:none;">Business Terms</h3>
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<div style="float:left;width:50%;display:none;">
					<label>Discount <font color="red">*</font> </label><input type="text" name="Discount" id="Discount" value="0" required><br/>
					<label>Excise Duty <font color="red">*</font> </label><input type="text" name="Excise_Duty" id="Excise_Duty" value="0" required><br/>
					<label>Sales Tax <font color="red">*</font> </label><input type="text" name="Sales_Tax" id="Sales_Tax" value="0" required><br/>
					<label>Freight <font color="red">*</font> </label><input type="text" name="Freight" id="Freight" value="0" required><br/>
					<label>Validity <font color="red">*</font> </label><input type="text" name="Validity" id="Validity" value="30 Days" required><br/>
					
					<label>SEZ ZONE </label><input type="text" name="Sez_Zone" id="Validity" value="0" required><br/>
				</div>
				
				<div style="float:left;width:50%;display:none;">
					<label>P&F <font color="red">*</font> </label><input type="text" name="P_F" id="P_F" value="0" required><br/>
					<label>CESS <font color="red">*</font> </label><input type="text" name="CESS" id="CESS" value="0" required><br/>
					<label>Payment <font color="red">*</font> </label><input type="text" name="Payment" id="Payment" value="100% Against Delivery" required><br/>
					<label>Dely Period <font color="red">*</font> </label><input type="text" name="Dely_Period" id="Dely_Period" value="Mentioned Against Each Item" required><br/>
					
					<label>CST </label><input type="text" name="cst" id="Validity" value="0" required><br/>
					<label>MEPZ ZONE </label><input type="text" name="Mepz_Zone" id="Validity" value="0" required><br/>
					<label>GREEN CARD </label><input type="text" name="Green_Card" id="Validity" value="0" required><br/>
					
				</div><br style="clear: both;"/>
				<label></label><input type="submit" value="Save estimate_quotation" style="width:15%;" id="Save_estimate_quotation" class="btn btn-blue btn-block">
		</div>
		</form>
		</div>
	</div>




	 <div class="modal fade" id="basic" tabindex="-1" role="basic" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                                                            <h4 class="modal-title">ADD CUSTOMER</h4>
                                                        </div>
                                                        <div class="modal-body">
                                                        	<p><label style="float:left;">CONTACT PERSON: </label><input type="text" name="contact_person1" id="contact_person1" class="col-md-12 form-control" style="margin-left:30px;width:180px;float:left;"  placeholder="CONTACT PERSON"></p>
	<div style="clear:both;"><br></div>
														<p><label style="float:left;">COMPANY NAME:</label> <input style="margin-left:30px;width:180px;float:left;" type="text" name="company_name1" id="company_name1" class="col-md-12 form-control"  placeholder="COMPANY NAME"></p>
														<div style="clear:both;"><br></div>
                                                        <p><label style="float:left;">MOBILE NO:</label> <input type="text" style="margin-left:30px;width:180px;float:left;" name="mobile_no1" id="mobile_no1" class="col-md-12 form-control"  placeholder="MOBILE NO"></p>
															<div style="clear:both;"><br></div>
															
<p><label style="float:left;">AREA:</label> <input type="text" style="margin-left:30px;width:180px;float:left;"  name="area1" id="area1" class="col-md-12 form-control"  placeholder="AREA"></p>
	<div style="clear:both;"><br></div>
<p><label style="float:left;">EMAIL : </label><input type="text" name="email1" id="email1" class="col-md-12 form-control" style="margin-left:30px;width:180px;float:left;"  placeholder="EMAIL"></p>
	<div style="clear:both;"><br></div>

<p><label style="float:left;">TIN NO: </label><input type="text" name="tin1" id="tin1" class="col-md-12 form-control" style="margin-left:30px;width:180px;float:left;"  placeholder="TIN"></p>
	<div style="clear:both;"><br></div>
<p><label style="float:left;">CST NO:</label> <input type="text" name="cst1" id="cst1" class="col-md-12 form-control" style="margin-left:30px;width:180px;float:left;"  placeholder="CST"></p>														
	<div style="clear:both;"><br></div>
														</div>
                                        <div class="modal-footer">
                                             <button type="button" id="close_modal" class="btn dark btn-outline" data-dismiss="modal">Close</button>
                                             <button type="button" OnClick="add_new_customer();" class="btn green" >Save changes</button>
                                        </div>
                                                    </div>
                                                    <!-- /.modal-content -->
                                                </div>
                                                <!-- /.modal-dialog -->
                                            </div>

	
</div>


