<script type="text/javascript" src="<?php    echo URL;?>views/GstPurchase/js/entry_edit.js"></script>
<div id="Dashbord_Msg">
  <?php   
    echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	$data = $this->company_details;
	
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
  top: 50%;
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
    <table id="data_border" style="border-collapse: collapse">
      <thead id="Customer_Details_Data_Div_Thead">
       
      </thead>

      <tbody id="Customer_Details_Data_Div_Tbody">
        <tr id="img_"><td><img src="<?php    echo URL;?>public/images/loader_H.gif"></td></tr>
      </tbody>
     
    </table><br/>
    <a class="Cancel" id="Cancel_email_form">Cancel</a>
  </form>
  </div>
  <br/>
  </div>
</div>

<?php    $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php    $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
  <div id="links_tabs">

    <a href="<?php    echo URL;?>GstPurchase"><i class="fa fa-plus"></i>GstPurchase Bill Details</a>
    <a href="<?php    echo URL;?>GstPurchase/GstPurchase_Bill"><i class="fa fa-plus"></i>GstPurchase Bill Add</a>
      <a href="<?php    echo URL;?>GstPurchase/GstPurchase_bill_report" class="prese"><i class="fa fa-align-justify"></i>GstPurchase Bill Report</a>
	<a><i class="fa fa-wrench"></i>GstPurchase Bill Edit</a>
  </div>

  <div id="data_div">
  <br><br>
  
 <label> For *:</label>
  <select name="For" id="For">
  <option value="">Please Select Company</option>
  <?php    
  foreach($data as $key)
  {
	  
	  $company_name = $key['company_name'];
	  $id = $key['c_d_id'];
	  echo '<option value="'.$id.'">'.$company_name.'</option>';
  }
  
  
  ?>
  </select>
   <br><br>
   
    <label> TAX *:</label>
  <select name="tax" id="tax" onChange="get_tax_per(this.value);">
  <option value="">Please Select tax</option>
  <?php    
  $arr = array("CST"=>"CST","VAT"=>"VAT","GST"=>"GST");
  
  foreach($arr as $key)
  {
	  
	
	  echo '<option value="'.$key.'">'.$key.'</option>';
  }
  
  
  ?>
  </select>
  <br><br>
   
    <label> Sub Val *:</label>
  <select name="sub_val" id="sub_val">
  <option value="">Please Select sub val</option>

  </select>
  
   <br><br>
   
   <?php   
   $month = array("1"=>"January","2"=>"February","3"=>"March","4"=>"April","5"=>"May","6"=>"June","7"=>"July","8"=>"August","9"=>"Sepetember","10"=>"October","11"=>"November","12"=>"December");
   
   ?>
   
    <label> Months *:</label>
  <select name="month" id="month">
  <option value="">Please Select month</option>
  <?php    
foreach($month as $key=>$val)
  {
	  
	
	  echo '<option value="'.$key.'">'.$val.'</option>';
  }
   ?>
  </select>
  <br><br>
  
  <label>Select Year <font color="red">*</font></label>
		<select id="Select_Year">
			
		<?php    $y = date("Y"); ?>
		<?php   
		
		for($i=2013;$i<=$y;$i++)
		{
			?>
		<option value="<?php    echo $i;?>"><?php    echo $i;?></option>	
		
		<?php   
		}
		
		?>
		
		
			
		</select><br/><br/>
  <input type="button" class="btn btn-blue" value="FETCH" onClick="get_GstPurchase_petails();">
  
  <a class="btn btn-blue btn-block show" style="display:block;margin-top:-0.1px;width:12%;" id="Download_Excel" target="_blank">Download Excel</a>
		<br>
  </div>
  
</div>
<table id="data_border" style="display:block;border-collapse: collapse">
			

			<thead>
				<tr id="table_tr_data">
					
				</tr>
			</thead>
			<tbody id="Customer_Details_Data_Div_">
				<tr id="img_"><td><!--<img src="<?php    //echo URL;?>public/images/loader_H.gif">--></td></tr>
			</tbody>
			<thead style="margin-bottom:10%;">
				<tr id="Total_Val">

				</tr>
			</thead>
		
		</table>


<script>


function get_GstPurchase_petails()
{
	var For_ = $('#For').val();
	var tax = $('#tax').val();
	var sub_val = $('#sub_val').val();
	var month = $('#month').val();
	var year = $('#Select_Year').val();
	
	 $.ajax({
		 type:"POST",
		 data:{
			month:month,
			sub_val:sub_val,
			tax:tax,
			For:For_,
			year:year,
		 },
		 url: URL+"GstPurchase/get_GstPurchase_petails_in_xls/", 
		 success: function(data){

			 $('#Download_Excel').attr('href',URL+data);
			  for(i=0;i<data.length;i++) {
      
     
           // $('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].bill_no+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span">'+data[i].made_it+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'GstPurchase/GstPurchase_Print/'+data[i].p_b_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a><a href="'+URL+'GstPurchase/GstPurchase_Edit/'+data[i].p_b_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a></td></tr>');
       

      
    }
        
    }
	});
}
function get_tax_per(val)
{
	
	$('#sub_val').html('<option value="">Please Select sub val</option>');
	if(val=="VAT")
	{
		var opt = '<option value="14.5">VAT 14.5%</option>';
		opt += '<option value="5">VAT 5%</option>';
		$('#sub_val').append(opt);
		
		
	}
	if(val=="CST")
	{
		var opt = '<option value="2">CST 2%</option>';
		opt += '<option value="5">CST 5%</option>';
		$('#sub_val').append(opt);
		
		
	}
	
}

</script>
