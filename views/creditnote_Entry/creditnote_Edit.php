<?php  




if(!empty($this->values))
{

$arr = array();

$cnt = 0;
foreach($this->values as $key)
{
	$cnt++;
	if($cnt>10)
	{
		
		array_push($arr,$key);
	}
	
	
}
}
else
{
	
$arr = array();	
}

$cnt = 0;

$data_align_span = "";






?>

<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery-ui.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>views/creditnote_Entry/js/default.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>views/creditnote_Entry/js/jquery.fileuploadmulti.min_.js"></script>
<link href="<?php   echo URL;?>views/creditnote_Entry/css/uploadfilemulti.css" rel="stylesheet" type="text/css" />
<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />

<script type="text/javascript">

function calc_dis_excel(val)
{
	
	var dataxx = val.split("_");
	
	
	var dis_per = $('#'+val).val();
	
	var qty = $('#qty_'+dataxx[1]).val();
	
	var rate = $('#rate_'+dataxx[1]).val();
	
	
	
	
	var rate_after_discount = (parseFloat(100)-parseFloat(dis_per)/100)*parseFloat(rate);
	
	$('#Dis_price_'+dataxx[1]).val(rate_after_discount);
	
	var total_rate_after_dis = parseFloat(rate) * parseFloat(rate_after_discount);
	
	$('#With_Price_'+dataxx[1]).val(total_rate_after_dis);

	
	
	$('#total_'+dataxx[1]).val(total_rate_after_dis);
}

function save_excel_sheet_to_db_edit()
{
	
	var Description    = $('input[name^=Description1]');
	
    var item_name  = $('input[name^=item_name1]');
	
	var qty  = $('input[name^=qty1]');
	
	var rate  = $('input[name^=rate1]');
	
	var dis  = $('input[name^=dis1]');
	
	var Dis_price  = $('input[name^=Dis_price1]');
	
	var With_Price  = $('input[name^=With_Price1]');
	
	var total  = $('input[name^=total1]');
	
	var Del_Period  = $('input[name^=Del_Period1]');
	
	var Des = new Array();
	
	var item_name1 = new Array();
	
	var qty1 = new Array();
	
	
	var rate1= new Array();
	
	var dis1 = new Array();
	
	var Dis_price1 = new Array();
	
	var With_Price1 = new Array();
	
	var total1 = new Array();
	
	var Del_period1 = new Array();
	
Object.keys(Description).forEach(function (key) {
  Des.push(Description[key].value);
});

Object.keys(item_name).forEach(function (key) {
  item_name1.push(item_name[key].value);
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
  Del_period1.push(Del_Period[key].value);
});


var rad_code = $('#rad_code').val();
	
	
	
	 $.ajax({
          url: URL+"creditnote_Entry/add_items_data_savex/",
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
			rad_code:rad_code  
		  },
          type: 'POST',
          dataType: 'json',
        
          success: function (datas) {
            
          }
  });
	
	
}



</script>
<div id="Dashbord_Msg">
	<?php   echo '<h3><i class="fa fa-info-circle"></i>Manage  creditnote Edit </h3>';?>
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
  top: 80%;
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
<div id="lb-back" style="display: none;"></div>
<div class="s-t-t" style="display: none;">
	<div class="s-t-t-hold">
	<br/>
	<div id="How_Many_Members_Div">
	<form>
		<label>How Many Members : </label><input type="text" id="How_Many_Members" name="How_Many_Members"> <a id="Add_Fildes" style="margin-left:10px;margin-top:3px;">Add</a>
		<div id="text_boxs_appends_div"></div><br/>
		<a class="Cancel" id="Cancel_email_form">Cancel</a><a id="save_email_data_" class="Save">Save</a>
	</form>
	</div>
	<br/>
	</div>
</div>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>creditnote_Entry"><i class="fa fa-align-justify"></i>creditnote Details</a>
		<a href="<?php   echo URL;?>creditnote_Entry/Add_creditnote_"><i class="fa fa-plus"></i>creditnote Entry</a>
		<a href="#" class="prese"><i class="fa fa-wrench"></i>creditnote Edit</a>
		<?php  
			if($Email == 'admin@poonamelectricals.in'){
				echo '<a href="'.URL.'creditnote_Entry/Attach_creditnote_To_Customer" ><i class="fa fa-link"></i>Attach creditnote To Customer</a>';
			}else{
				
			}
		?>
	</div>
	<div id="data_div">
    
    
    <form name="upload_via_excel" id="upload_via_excel" enctype="multipart/form-data" method="POST" action="<?php   echo URL;?>creditnote_Entry/get_data_from_excel_edit/<?php   echo $this->id;?>">
        <h1 style="font-size:24px;">Upload Items via Excel Sheet</h1>
        
		<input type="file" name="item_add_from_excel" id="item_add_from_excel" style="width:80px;" class="btn btn-blue btn-block">
		<input type="submit" name="up_ex" id="up_ex" class="btn btn-blue btn-block" style="width:80px;" value="Upload">
		</form>
		<br>
		</div>
				<?php  
				
			 //echo '<pre>';
				//print_r($this->creditnote_Data_Display['customer_multiple_and_units_all_data']);echo '</pre>';die();
					foreach ($this->creditnote_Data_Display['qt_data'] as $key => $value) {
						//echo $value['mr_ms'];
						?>
	<form action="<?php   echo URL;?>creditnote_Entry/creditnote_Update/<?php   echo $value['q_s_id'];?>" method="POST">
		<?php  
			echo $this->creditnote_Data_Display['customer_multiple_and_units_all_data'];			
		?>
		<br/>
		<h3>Kind Attn : (Optional)</h3>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0%;">
				
				<div style="float:left;width:50%;">
				
					<?php  
						if($Email == 'admin@poonamelectricals.in'){
							echo '<label>creditnote Date <font color="red">*</font> </label><input type="text" value="'.$value['creditnote_date'].'" style="width:30%;" name="creditnote_Date" id="creditnote_Date" placeholder="Qt Date" required><br/>';
						}else{
							echo '<label>creditnote Date <font color="red">*</font> </label><input type="text" value="'.$value['creditnote_date'].'" style="width:30%;" name="creditnote_Date" id="creditnote_Date" placeholder="Qt Date" readonly="true" required><br/>';
						}
					?>
					<label>Email Subject Text <font color="red">*</font> </label><textarea name="Email_Subject_Text" id="Email_Subject_Text" placeholder="Email Subject Text" required><?php   echo $value['email_subject_text'];?></textarea><br/>
				    					<label>Reference <font color="red">*</font> </label><input type="text" name="ref" id="ref" value="<?php   echo $value['ref'];?>" placeholder="Reference">

				    						<label>Purchase Bill No <font color="red">*</font>  </label><input type="text" value="<?php   echo $value['purchase_bill_no'];?>" name="purchase_bill_no"><br/>
<label>Purchase Bill Date <font color="red">*</font>  </label><input type="date" value="<?php   echo $value['purchase_bill_date'];?>" name="purchase_bill_date" placeholder="<?php   echo $value['purchase_bill_date'];?>"><br/>
				</div>
				
				<div style="float:left;width:50%;">
					<label>creditnote Number <font color="red">*</font> </label><input type="text" style="width:15%;" value="<?php   echo $value['creditnote_number'];?>" name="creditnote_Number" id="creditnote_Number" readonly required><br/>
					<label>creditnote Start Text <font color="red">*</font> </label><textarea name="creditnote_Start_Text" id="creditnote_Start_Text" required><?php   echo $value['creditnote_start_text'];?></textarea><br/>


				
<label>Delivered Through<font color="red">*</font> </label><textarea name="delivered_through"><?php   echo $value['delivered_through'];?></textarea><br/>
<label>Delivered To<font color="red">*</font> </label><textarea name="delivered"><?php   echo $value['delivered'];?></textarea><br/>
				</div>
				<input type="hidden" value="<?php   echo $value['rad_code'];?>" id="rad_code" name="rad_code"> 
		</div>
		<?php  
			}
		?>
		
		<br style="clear: both;"/>
		<h3>Attachments : </h3>
					<div id="data_border" style="border-top: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
						<div style="float:left;width:50%;">
							<div id="mulitplefileuploader">Upload</div>
				 
							<div id="status"></div>


							<script>
			 
								$(document).ready(function()
								{
								 
								var setting = {
								    url: URL+"creditnote_Entry/Upload_Xls?rad_code="+$('#rad_code').val(),
								    method: "POST",
								    allowedTypes: "jpg,png,gif,doc,docx,pdf,zip",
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
								$("#mulitplefileuploader").uploadFile(setting);
								 
								});
								</script>
								
						
		<?php  
			
			
			if($this->creditnote_Data_Display['catalog_files'] == '0'){
			
			}else{
				?>
				<?php  
					foreach ($this->creditnote_Data_Display['catalog_files'] as $value) {
						echo '<div class="'.$value['c_f_id'].'"><a id="file_name_">'.$value['files_name'].'</a> <a class="can_sty" id="Delete_Catalog_File" rel="'.$value['c_f_id'].'" title="'.$value['files_name'].'">X</a></div>';
						}
				?>
							
				<?php  
			}
			?>
				</div>
			
			

		<br style="clear: both;"/>

		<h3>Item Add & Edit</h3>
		<div id="data_border" style="border: 0px solid #CDCDCD;padding:0%;">
			
			<div id="data_save_ajax" style="display:block;">
			<span class="main" style="margin-left:7px;width:40px;border:1px solid #eee;float:left;"><b>S.No.</b></span>
      	   	<span class="main" style="width:240px;float:left;"><b>Item Name</b></span>
      	   	<span class="main" style="width:200px;float:left;"><b>Description</b></span>
      	   	<span class="main" style="width:45px;float:left;"><b>Qty</b></span>
      	   	<span class="main" style="width:80px;float:left;"><b>Unit Price</b></span>
      	   	<span class="main" style="width:40px;float:left;display:none;"><b>Dis%</b></span>

      	   	<span class="main" style="width:80px;float:left;display:none;"><b>Dis Price%</b></span>
      	   	
      	   	<span class="main" style="width:80px;float:left;display:none;"><b>With Dis%</b></span>
      	   	<span class="main" style="width:100px;float:left;"><b>Total Price</b></span>

      	   	<span class="main" style="width:50px;float:left;display:none;"><b>Days</b></span>
      	   	<span class="main" style="width:85px;float:left;"><b>Actions</b></span>
			
			<div id="sub_">
			<?php  
			$count = 1;$nett_amount=0;
			foreach ($this->creditnote_Data_Display['add_items_manage'] as $key => $a_i_m_value) {
				//echo $value['mr_ms'];
				$nett_amount=$nett_amount+$a_i_m_value['total'];
				echo '<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_'.$a_i_m_value['item_id'].'">';
				echo '<span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;">'.$count++.'</span>';
				echo '<span style="float:left;display:block;width:240px;padding:0px;"><input type="text" style="margin-top:5px;margin-bottom:6px;padding:3px;width:290px;float:left;" value="'.$a_i_m_value['item_name'].'" id="item_name_'.$a_i_m_value['item_id'].'"></span>';
				echo '<span style="float:left;display:block;width:200px;padding:0px;"><input type="text" style="margin-top:5px;margin-bottom:6px;padding:3px;width:290px;float:left;" value="'.$a_i_m_value['description'].'" id="description_'.$a_i_m_value['item_id'].'"></span>';
				echo '<span id="qty_input" style="float:left;display:block;width:45px;padding:0px;"><input type="text" style="width:45px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['qty'].'" class="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['a_i_m_id'].'" id="qty_'.$a_i_m_value['item_id'].'"></span>';
				echo '<span id="rate_input" style="float:left;display:block;width:80px;padding:0px;"><input type="text" style="width:80px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['rate'].'" class="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['a_i_m_id'].'" id="rate_'.$a_i_m_value['item_id'].'"></span>';
				echo '<span class="dis_edit" style="float:left;display:none;width:40px;padding:0px;"><input type="text" style="width:40px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['dis'].'" id="dis_edit" class="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['a_i_m_id'].'"></span>';
				echo '<span style="float:left;display:none;width:80px;padding:0px;"><input type="text" style="width:80px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['dis_price'].'" id="dis_price_edit_'.$a_i_m_value['a_i_m_id'].'" readonly></span>';
				echo '<span style="float:left;display:none;width:80px;padding:0px;"><input type="text" style="width:80px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['with_dis'].'" id="with_dis_edit_'.$a_i_m_value['a_i_m_id'].'" readonly></span>';
				echo '<span style="float:left;display:block;width:100px;padding:0px;" class="total_"><input type="text" style="width:100px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['total'].'" id="total_'.$a_i_m_value['item_id'].'"></span>';
				echo '<span style="float:left;display:none;width:50px;padding:0px;"><input type="text" value="'.$a_i_m_value['del_period'].'" style="width:50px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" id="Del_Period_'.$a_i_m_value['item_id'].'"></span>';
				echo '<span style="float:left;display:block;width:75px;">';
				echo '<a id="Save_Items" alt="Save" style="display:inline-block;" title="Save" rel="'.$a_i_m_value['a_i_m_id'].'---'.$a_i_m_value['item_id'].'---'.$a_i_m_value['rad_code'].'" class="btn btn-red '.$a_i_m_value['item_id'].'" style="margin-top:0px;margin-bottom:1.5px;">';
				echo '<i class="fa fa-save"></i>';
				echo '</a>';
				echo '<a id="Delete_Item" alt="Delete" title="Delete" rel="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['rad_code'].'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;">';
				echo '<i class="fa fa-trash-o delete"></i>';
				echo '</a>';
				echo '</span>';
				echo '<input type="hidden" value="'.$a_i_m_value['item_id'].'" id="add_item_id">';
				echo '<input type="hidden" value="'.$a_i_m_value['item_name'].'" id="item_name_v_'.$a_i_m_value['item_id'].'">';
				echo '<input type="hidden" value="'.$a_i_m_value['description'].'" id="description_v_'.$a_i_m_value['item_id'].'">';
				echo '<input type="hidden" value="'.$a_i_m_value['qty'].'" id="qty_v_'.$a_i_m_value['item_id'].'">';
				echo '<input type="hidden" value="'.$a_i_m_value['rate'].'" id="rate_v_'.$a_i_m_value['item_id'].'">';
				echo '<input type="hidden" value="'.$a_i_m_value['total'].'" id="total_v_'.$a_i_m_value['item_id'].'">';
				echo '<input type="hidden" value="'.$a_i_m_value['del_period'].'" id="Del_Period_v_'.$a_i_m_value['item_id'].'">';
				echo '</div><br/>';
			}
			?>
            
            
			</div>
			<?php  
		$style = "";
		if(empty($arr))
		{
		
		
		?>
				<?php  
		}
		else
		{
		?>
       <br /><br />
        
        <?php  
		}
		?>
			<div id="sub">
          
          <input type="hidden" name="count_index" id="count_index" value="<?php   echo $count;?>" />
            <?php  
			if(!empty($arr)){
				$nett_amount1=0;
			foreach($arr as $key)
{
	

$k = $count;	
$rad_code = "";

$des = $key['B'];

$qty = $key['C'];

$rate = $key['E'];

$tot = $rate * $qty;
$nett_amount1=$nett_amount1+$tot;
echo '<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_'.$k.'">
<span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;" id="s_n">'.$k.'</span>';
echo '<span style="float:left;display:block;width:120px;"><input style="margin-left:4px;width:100px;" type="text" name="item_name1[]" id="item_name_'.$k.'"></span>';

echo '<span style="float:left;display:block;width:274px;"><input style="margin-left:5px;" type="text" name="Description1[]" id="Description_'.$k.'" value="'.$des.'"></span>';
echo '<span id="qty_" style="float:left;display:block;width:56px;"><input style="margin-left:1px;width:52px;" type="text" name="qty1[]" id="qty_'.$k.'" value="'.$qty.'"></span>';
echo '<span id="rate_" style="float:left;display:block;width:100px;"><input style="margin-left:3px;width:96px;" type="text" name="rate1[]" id="rate_'.$k.'" value="'.$rate.'"></span>';

echo '<span style="float:left;display:block;width:40px;"><input style="margin-left:3px;width:36px;" type="text" name="dis1[]" id="dis_'.$k.'" value="0" onkeyup="calc_dis_excel(this.id);"></span><br><br>';
echo '<span style="float:left;display:block;width:120px;"><input style="margin-left:3px;width:110px;" type="text" name="Dis_price1[]" id="Dis_price_'.$k.'" value="0"></span>';
echo '<span style="float:left;display:block;width:120px;"><input style="margin-left:3px;width:110px;" type="text" name="With_Price1[]" id="With_Price_'.$k.'" value="0"></span>';

echo '<span style="float:left;display:block;width:120px;" class="total_"  id="total_"><input style="margin-left:3px;width:110px;" type="text" name="total1[]" id="total_'.$k.'" value="'.$tot.'"></span>';
echo '<span style="float:left;display:block;width:45px;" id="Del_Period_"><input style="margin-left:3px;width:40px;" type="text" name="Del_Period1[]" id="Del_Period_'.$k.'" value="0"></span>';
//echo '<span id="all_neet_price_" style="float:left;display:block;width:45px;"><input style="margin-left:3px;width:40px;" type="text" name="With_Price_And_Total_Price[]" id="With_Price_And_Total_Price_'.$k.'" value="0"></span>';
echo '<span style="float:left;display:block;width:45px;"><a id="Delete_Item" rel="'.$k.'---'.$rad_code.'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;"><i class="fa fa-trash-o delete"></i></a></span><br/><br></div>';


$count++;

}
			}
			
			?>
            
                 	<?php  
		$style = "";
		if(empty($arr))
		{
		
		
		?>
        
      
				<?php  
		}
		else
		{
		?>
 <br /><br />
 <input type="button" name="save" id="save" class="btn btn-blue btn-block" style="width:100px;" value="SAVE" onclick="save_excel_sheet_to_db_edit();"/>  
        
        <?php  
		}
		?>
			</div><br style="clear: both;"/>

			<div class="q_yab">
				
				<span style="float:left;margin-left:10px;"><b>Item Name</b><br/><input type="text" id="part_number" style="width:200px;"></span>
				<span style="float:left;margin-left:10px;"><b>Description</b><br/><textarea id="Description" style="width:200px;"></textarea></span>
				<span style="float:left;margin-left:10px;"><b>Qty</b><br/><input type="text" id="Qty" style="width:50px;"></span>
				<span style="float:left;margin-left:10px;"><b>Unit Price</b><br/><input type="text" id="Unit_Price" style="width:70px;"></span>
				<span style="float:left;margin-left:10px;display:none;"><b>Dis%</b><br/><input type="text" id="dis" value="0" placeholder="%" style="width:40px;"></span>
				<span style="float:left;margin-left:10px;display:none;"><b>Dis Price%</b><br/><input type="text" value="0" id="Dis_Price" readonly style="width:80px;"></span>
				<span style="float:left;margin-left:10px;display:none;"><b>With Dis%</b><br/><input type="text" value="0" id="With_Price" readonly style="width:80px;"></span>
				<span style="float:left;margin-left:10px;"><b>Total Price</b><br/><input type="text" value="0" id="Total_Price" readonly style="width:110px;"></span>
				<span style="float:left;margin-left:10px;display:none;"><b>Del.Period</b><br/><input type="text" id="Del_Period" style="width:70px;"></span>
				<span style="float:left;margin-left:10px;"><a class="btn btn-blue add_style" id="add">Add</a></span>
				
				
			</div>
			<div style="float:left;">
				<font color="red"><b>Note : You Can Put [%$*-+/'\",.:;!@#^&()-=_] This Special Characters Only</b></font>
			</div><br style="clear: both;"/>
			 
		</div>
		<select name="Price_Type" style="width:100px;float:right;">
			<option value="INR">INR</option>
			<option value="USD">USD</option>
			</select>
			<label style="width:100px;float:right;">Price Type :</label>
			<label>Nett Amount <font color="red">*</font> </label><input type="text" value="<?php   echo $nett_amount; ?>"  name="nett_amount" id="nett_amount" readonly style="width:170px;">
		<br style="clear: both;"/>
		<h3>Business Terms</h3>
		<?php  
			foreach ($this->creditnote_Data_Display['qt_data'] as $key => $value) {
				//echo $value['mr_ms'];
		?>
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<div style="float:left;width:50%;">
					<label>Discount <font color="red">*</font> </label><input type="text" name="Discount" id="Discount" value="<?php   echo $value['discount'];?>" required><br/>
					<label>Excise Duty <font color="red">*</font> </label><input type="text" name="Excise_Duty" id="Excise_Duty" value="<?php   echo $value['excise_duty'];?>" required><br/>
					<label>CST </label><input type="text" name="cst" id="Validity" value="<?php   echo $value['cst'];?>" required><br/>
					<label>Sales Tax(vat) <font color="red">*</font> </label><input type="text" name="Sales_Tax" id="Sales_Tax" value="<?php   echo $value['sales_tax'];?>" required><br/>

						<label>GST <font color="red">*</font> </label><input type="text" name="gst" id="gst" value="<?php   echo $value['gst'];?>" required><br/>
					<label>Freight <font color="red">*</font> </label><input type="text" name="Freight" id="Freight" value="<?php   echo $value['freight'];?>" required><br/>
					<!--<label>Validity <font color="red">*</font> </label><input type="text" name="Validity" id="Validity" value="<?php   //echo $value['validity'];?>" required><br/><br/><br/>-->
					<label>Note 1: <font color="red">*</font> </label><textarea name="Note_1" id="Note_1" placeholder="Enter some text here" required><?php   echo $value['note_1'];?></textarea><br/>
					<!--<label>SEZ ZONE </label><input type="text" name="Sez_Zone" id="Validity" value="<?php   //echo $value['sez_zone'];?>" required>-->
				</div>
				
				<div style="float:left;width:50%;">
					<label>P&F <font color="red">*</font> </label><input type="text" name="P_F" id="P_F" value="<?php   echo $value['p_f'];?>" required><br/>
					<label>CESS <font color="red">*</font> </label><input type="text" name="CESS" id="CESS" value="<?php   echo $value['cess'];?>" required><br/>
					<label>Payment <font color="red">*</font> </label><input type="text" name="Payment" id="Payment" value="<?php   echo $value['payment'];?>" required><br/>
					<label>Dely Period <font color="red">*</font> </label><input type="text" name="Dely_Period" id="Dely_Period" value="<?php   echo $value['dely_period'];?>" required><br/>
					<label>For <font color="red">*</font> </label>
					<select name="For">
					<?php  
						foreach ($this->creditnote_Data_Display['company_details'] as $value_c_d) {
							if($value['for'] == $value_c_d['c_d_id']){
								echo '<option value="'.$value_c_d['c_d_id'].'" selected>'.$value_c_d['company_name'].'</option>';
							}else{
								echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
							}
						}
					?>
					</select><br/>
					<!--<label>CST </label><input type="text" name="cst" id="Validity" value="<?php   echo $value['cst'];?>" required><br/>-->
					<!--<label>MEPZ ZONE </label><input type="text" name="Mepz_Zone" id="Validity" value="<?php   //echo $value['mepz_zone'];?>" required><br/>
					<label>GREEN CARD </label><input type="text" name="Green_Card" id="Validity" value="<?php   //echo $value['green_card'];?>" required><br/>-->
					
				</div>
				<br style="clear: both;"/>
				<label></label><input type="submit" value="Save creditnote" style="width:15%;" id="Save_creditnote" class="btn btn-blue btn-block">
		</div>
		<?php   } ?>
		</form>
		</div>
	</div>
	
</div>
<script type="text/javascript">
$(function(){
	$(document).on('click','a#uncheck',function(){
		var id = $(this).attr('rel');
		var r = confirm("Are You Sure You Want To Delete This Email!");
      if (r == true) {
		return true;
      }else{
      	return false;
      }
	});
});
</script>