<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery-ui.js"></script>
<style type="text/css">
	br{
		clear: both;
	}
	#Units,.back_right{
		background-color: #03728A;
		padding: 0.5% 2% 0.5% 2%;
		text-shadow: 0 0 0 rgba(255,255,255,0.8);
		color: #fff;
		-moz-border-radius: 3px;
		-webkit-border-radius: 3px;
		border-radius: 3px;
		cursor: pointer;
		display: inline-block;	
		margin-left: 5px;

	}
	.save_sty{
		padding: 0% 1% 1% 1%;font-size: 22px;color: green;cursor: pointer;
	}
	#Cancel_Units{
		font-weight: bold;
		background-color: #C70101;
		padding: 0.5% 2% 0.5% 2%;
		text-shadow: 0 0 0 rgba(255,255,255,0.8);
		color: #fff;
		-moz-border-radius: 3px;
		-webkit-border-radius: 3px;
		border-radius: 3px;
		cursor: pointer;
		display: inline-block;	
		margin-left: 5px;

	}
</style>

<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage Add Supplier </h3>';
		
	?>
</div>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Supplier_Add"><i class="fa fa-align-justify"></i>Supplier Details</a>
		<a href="<?php   echo URL;?>Supplier_Add/Add_Supplier_"><i class="fa fa-plus"></i>Supplier Add</a>
		<a><i class="fa fa-wrench"></i>Supplier Edit</a>
		<!--<a><i class="fa fa-cogs"></i>Supplier Units Add</a>
		<a class="prese"><i class="fa fa-pagelines"></i>Supplier Emails & Names Add</a>
		<a><i class="fa fa-codepen"></i>Units & Suppliers Edit</a>-->
	</div>

	<a href="<?php   echo URL;?>Supplier_Add/Add_Suppliers" style="text-decoration: none;font-weight: bold;float:right;" class="back_right">Back</a>

	<div id="data_div">
			
			<form action="<?php   echo URL.'Supplier_Add/Suppliers_Emails_Insert';?>" method="POST">
			<?php  
				if($this->suppliers_mails_add['supplier_multiple_units_count'] == 0){
					?>
						<div id="How_Many_Members_Div">
							<label>How Many Members : </label>
							<input type="hidden" id="rand_code" name="rand_code" value="<?php   echo $this->rand_code;?>">
							
							<input type="text" id="How_Many_Members" name="How_Many_Members"> <a id="Add_Fildes" style="margin-left:10px;margin-top:3px;">Add</a>
							<div id="text_boxs_appends_div" style="width:100%;min-height: 230px;height:auto;border: 1px solid #E2E2E2;"></div><br/>
							<a class="Cancel" style="margin-top: 0px;border: 0px;margin-right: 0px;padding:2px 11px 3px 11px;">Cancel</a>
							<input type="submit" value="Save" style="float: right;-webkit-box-shadow: 0 0 0px #17A4C2 inset;-moz-box-shadow: 0 0 0px #17A4C2 inset;box-shadow: 0 0 0px #17A4C2 inset;width: 12%;color: #ffffff;-webkit-border-radius: 0px;-moz-border-radius: 0px;border-radius: 0px;display:none;" class="btn btn-blue btn-block">
						</div>
					<?php  
				}else{
					
					?>
					<div id="hide_show_div">
						<input type="hidden" id="rand_code" name="rand_code" value="<?php   echo $this->rand_code;?>">
							
						<label>How Many Members : </label><input type="text" id="How_Many_Members" name="How_Many_Members"> <a id="Add_Fildes" style="margin-left:10px;margin-top:3px;">Add</a><br/>
						<div id="text_boxs_appends_div" style="width:100%;min-height: 230px;height:auto;border: 1px solid #E2E2E2;"></div><br/>
						<a class="Cancel" style="margin-top: 0px;border: 0px;margin-right: 0px;padding:2px 11px 3px 11px;">Cancel</a>
						<input type="submit" value="Save" style="float: right;-webkit-box-shadow: 0 0 0px #17A4C2 inset;-moz-box-shadow: 0 0 0px #17A4C2 inset;box-shadow: 0 0 0px #17A4C2 inset;width: 12%;color: #ffffff;-webkit-border-radius: 0px;-moz-border-radius: 0px;border-radius: 0px;display:none;" class="btn btn-blue btn-block">
					</div>
					<?php  
				}
			?>
				<div style="margin-left:1%;float:left;margin-top: 3.8%;width:50%;">
				<table id="data_border" class="Customise_data_table" style="border-collapse: collapse;display:block;">
					<thead>
						<tr>

							<td class="main_span" style="width:7.5%;">Unit</td><td class="main_span" style="width:27.5%;">Person Name</td><td class="main_span" style="width:19.72%;">Email</td><td class="main_span" style="width:7.5%;">Mobile</td><td class="main_span" style="width:10%;">Actions</td>
						</tr>
					</thead>
					<tbody id="Supplier_Details_Data_Div_">
					<?php  
						foreach ($this->suppliers_mails_add['supplier_multiple_emails'] as $value_c_m_u) {
							echo '<tr>';
						
								echo '<td class="data_span">0</td>';
							
							echo '<td class="data_span">'.$value_c_m_u['mr_ms'].' '.$value_c_m_u['name'].'</td>';
							echo '<td class="data_span">'.$value_c_m_u['email'].'</td>';
							echo '<td class="data_span">'.$value_c_m_u['mobile'].'</td>';
							echo '<td class="data_span" style="width:100%;"><a href="'.URL.'Supplier_Add/supplier_mail_delete/'.$value_c_m_u['s_m_d_id'].'---'.$value_c_m_u['supplier_code'].'"><i class="fa fa-trash-o delete"></i></a></td>';
							echo '</tr>';
						}
					?>
					</tbody>
				</table>
				</div><br>
				<input type="hidden" name="Supplier_multiple_units_id" value="0" id="Supplier_multiple_units_id">
				<?php  
						
						echo '<input type="hidden" name="supplier_units_code" value="'.$this->code.'">';
					
				?>

			</form>

			</div>
		
	

</div>

<script>
$(function() {
	$(document).on('click','a.Cancel',function(){
		location.reload(true);
	});
	$('#Add_Fildes').click(function(){
		
		$('#text_boxs_appends_div').hide().slideDown();
	    $('#text_boxs_appends_div').html('<br/><b style="clear: both;color:red;margin-left:10%;">Note : Red colors fildes means values wrong..?</b><div></div>');
	    var How_Many_Members = $('#How_Many_Members').val();
	    var all =parseFloat(How_Many_Members)+1;
		
	    for(var i=1;i<all;i++) {
		   $('#text_boxs_appends_div').append('<br class="'+i+'"/><div style="width:500px;float:left;" class="emai_'+i+'"><label style="width:100px;">'+i+'. Person </label><select id="mr_ms" name="mr_ms[]" class="'+i+'" style="width:70px;"><option value="Mr">Mr</option><option value="Ms">Ms</option></select><input type="hidden" id="idval" value="'+i+'"><input type="hidden" value="Mr" id="mr_ms_" name="mr_ms_[]" class="mr_ms_input_'+i+'"><input type="text" id="name_" name="name_[]" placeholder="Name.." class="name_'+i+'"><br><input style="margin-left: 180px;" type="text" name="emails_[]" placeholder="Email.." onfocusout="isValidEmailAddress('+i+');" id="emails_" class="email_'+i+'"><input type="text" style="margin-left:180px;" placeholder="Mobile.." onkeyup="validatenumber('+i+');" name="mobile_[]" id="mobile_" class="mobile_'+i+'"> <a class="can_sty" rel="'+i+'">X</a></div><div class="ui-widget" id="data_display_'+i+'"></div><br class="'+i+'"/>');
	    }
	});
	
	$(document).on('keyup','input#emails_', function(){
		$('.btn-block').slideDown();
	});

	$(document).on('click','input:radio', function(){
	    $('#hide_show_div').slideDown();
		if($('input:radio:checked').length == 0){
	        alert('You have to check Remarks..?');
	        return false;
	    }else{
	    	var ids = $(this).attr('id');
	    	$('#Supplier_multiple_units_id').val(ids);
	    }
	});
});
</script>
