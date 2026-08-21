<style type="text/css">
	br{
		clear: both;
	}
	#Units{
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

<script type="text/javascript" src="<?php    echo URL;?>views/Customer_Add/js/default.js"></script>
<div id="Dashbord_Msg">
	<?php   
		echo '<h3><i class="fa fa-info-circle"></i>Manage Add Customer </h3>';
	?>
</div>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php    echo URL;?>Customer_Add"><i class="fa fa-align-justify"></i>Customer Details</a>
		<a href="<?php    echo URL;?>Customer_Add/Add_Customer_"><i class="fa fa-plus"></i>Customer Add</a>
		<a><i class="fa fa-wrench"></i>Customer Edit</a>
		<a class="prese"><i class="fa fa-cogs"></i>Customer Units Add</a>
		<a><i class="fa fa-codepen"></i>Units & Customers Edit</a>
	</div>
	<div id="data_div">
		<div id="data_border">
		
			<form action="<?php    echo URL;?>Customer_Add/Insert_Units" method="POST">
				
				<div style="float:left;width:50%;">
					<label>Customer Code <font color="red">*</font> </label>
					<?php   

						echo '<input type="text" name="Company_Code" value="'.$this->Units_Add_.'" id="Company_Code" readonly required>';		
							
					?>
					<br/>
					<label>Unit </label><input type="text" name="Unit" id="Unit" value="0" style="width:15%;" placeholder="Units.."> <a id="Units">Add</a> <a id="Cancel_Units" style="display:none;">Cancel</a><br/>
					<div id="Unit_Add_Div" style="width: 500;height: 290;overflow-x: hidden;border: 1px solid #E2E2E2;display:none;"></div><br/>
					
					<label></label><input type="submit" id="save_company" value="Save Units" name="save_data" class="btn btn-blue btn-block">
				</div>


			</form>
		</div>
		
	</div>
	
</div>

<script>
$(document).ready(function(){
	$('a#Cancel_Units').click(function(){
		$('input#Unit').attr('readonly',false);
		$('input#Unit').val('0');
		$(this).slideUp();
		$('#Unit_Add_Div').slideUp();
		$('#Unit_Add_Div').html('');
		$('#Customise_Add,#Customise').slideDown();
	});

	$('a#Units').click(function(){
		var Unit_Val = $('input#Unit').val();
		if(Unit_Val == 0){
			alert('Empty Value..?');
			return false;
		}else{

			$('#Customise_Add,#Customise').slideUp();
			$('input#Unit').attr('readonly',true);
			$('#Cancel_Units').slideDown();
			$('#Unit_Add_Div').slideDown();
			var Area_Location = $('#Area_Location').val('0');
			var Address = $('#Address').val('0');
			$('#Unit_Add_Div').html('');
		    var all = +Unit_Val+ +1;
		    for (var i = 1; i < all; i++) {
		      	$('#Unit_Add_Div').append('<br class="'+i+'"/><div style="width:500px;float:left;" class="emai_'+i+'"><label style="width:100px;">'+i+'. Unit </label><input type="hidden" id="idval" value="'+i+'"><input type="text" id="name_" name="Unit_Name_[]" placeholder="Unit Name.." class="name_'+i+'"><input type="text" style="margin-left:110px;" placeholder="Unit Area / Location.." name="Unit_Area_Location_[]" id="Unit_Area_Location_" class="email_'+i+'"><textarea name="Unit_Address[]" style="margin-left:110px;" placeholder="Unit Address.." id="Address" class="mobile_'+i+'"></textarea> <a class="can_sty" rel="'+i+'">X</a><a class="save_sty" rel="'+i+'"><i class="fa fa-check-square"></i></a></div><div class="ui-widget" id="data_display_'+i+'"></div><br class="'+i+'"/>');
		    }

			$(document).on('click','a.save_sty', function(){
				var save_sty = $(this).attr('rel');
				var name_ = $('.name_'+save_sty).val();
				var email_ = $('.email_'+save_sty).val();
				var mobile_ = $('.mobile_'+save_sty).val();
				var r = confirm("Are you sure you want to save!");
				if(name_ == '' || email_ == '' || mobile_ == ''){
					alert('Empty Fildes...?');
					return false;
				}else{					
					if (r == true) {
						$('.name_'+save_sty).attr('readonly',true);
						$('.email_'+save_sty).attr('readonly',true);
						$('.mobile_'+save_sty).attr('readonly',true);
						$('#Customise_Add,#Customise').slideDown();
					}else{
					    return false;
					}
				}
			});

		}
	});
	
	});
</script>
