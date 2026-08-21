<?php   $role = Session::get('role'); ?>

<div><a href="#"><img src="<?php   echo URL;?>public/images/delton_logo_.jpg" style="width:90%;margin-top:20%;margin-bottom:20%;margin-left:5%;color:#ddd;"></a></div>
<!-- <div><a href="#"><i class="fa fa-renren" style="font-size:190px;margin-top:10%;margin-left:8%;color:#ddd;"></i></a></div> -->
<ul id="menu">
	<?php  
		if($role == 1){
		?>
		<li><a class="<?php if(one == 'Index'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Index"><i class="fa fa-desktop"></i>Dashboard</a></li>
		<li><a class="<?php if(one == 'Company'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Company"><i class="fa fa-institution"></i>Company</a></li>
		<li><a class="<?php if(one == 'Items'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Items"><i class="fa fa-list"></i>Items</a></li>

		<li><a class="<?php if(one == 'Item_Price'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Item_Price"><i class="fa fa-inr"></i>Item Price</a></li>
		
		<li><a class="<?php if(one == 'Add_Brands'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Add_Brands"><i class="fa fa-th"></i>Add Brands</a></li>
		<li><a class="<?php if(one == 'Employee_Add'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Employee_Add"><i class="fa fa-users"></i>Employee Add</a></li>
		<li><a class="<?php if(one == 'Customer_Add'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Customer_Add"><i class="fa fa-user"></i>Customer Add</a></li>
		<li><a class="<?php if(one == 'Supplier_Add'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Supplier_Add"><i class="fa fa-truck"></i>Suppliers Add</a></li>
		<li><a class="<?php if(one == 'Customer_Feedback'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Customer_Feedback"><i class="fa fa-comments"></i>Customer Feedbacks</a></li>
		<li><a class="<?php if(one == 'Quotation_Entry'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Quotation_Entry"><i class="fa fa-bar-chart-o"></i>Quotation Entry</a></li>
		<li><a class="<?php if(one == 'Quotation_Print'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Quotation_Print"><i class="fa fa-print"></i>Quotation Print</a></li>
		<li><a class="<?php if(one == 'Send_Enquiry'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Send_Enquiry"><i class="fa fa-sign-in"></i>Send Enquiry</a></li>
<li><a class="<?php if(one == 'Catlogs'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Catlogs"><i class="fa fa-photo"></i>Catlogs</a></li>
		<li><a class="<?php if(one == 'Compare'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Compare"><i class="fa fa-retweet"></i>Compare Items</a></li>
		<li><a class="<?php if(one == 'Assignment'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Assignment"><i class="fa fa-dot-circle-o"></i>Assignment</a></li>
<li><a class="<?php if(one == 'Sales'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Sales"><i class="fa fa-line-chart"></i>Tax Invoice</a></li>
				<li><a class="<?php if(one == 'Purchase'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Purchase"><i class="fa fa-cubes"></i>Purchase Order</a></li>
		<li><a id="show_div" rel="Country_State_City"><i class="fa fa-map-marker"></i><b style="float:left;padding:0px;font-weight:normal;">Country & State & City</b> <i class="fa fa-caret-down" style="float:left;font-size:16px;margin-right:25px;margin-top:12px;color:#C44600;"></i></a>
			<?php 
			if(one == 'Country_State_City'){
				$dis = 'block';
			}else{
				$dis = 'none';
			}
			?>
			<div id="Country_State_City" class="all_divs" style="display:<?php echo $dis;?>;">
				<ul>					
					<li><a href="<?php   echo URL;?>Country_State_City/Country_Info"><i class="fa fa-shield"></i>Country</a></li>
					<li><a href="<?php   echo URL;?>Country_State_City/State_Info"><i class="fa fa-star-half"></i>State</a></li>
					<li><a href="<?php   echo URL;?>Country_State_City/City_Info"><i class="fa fa-building-o"></i>City</a></li>
				</ul>
			</div>
		</li>
		<li><a class="Quotation_Reports" href="#" id="show_div" rel="Quotation_Reports"><i class="fa fa-edit"></i><b style="float:left;padding:0px;font-weight:normal;">Quotation Reports</b> <i class="fa fa-caret-down" style="float:right;font-size:16px;margin-right:31px;margin-top:12px;color:#C44600;"></i></a>
			<?php 
			if(one == 'Quotation_Reports' && two == 'Employee_Wise_Reports' || two == 'Customer_Wise_Reports' || two == 'Total_Day_Wise_Reports' || two == 'Total_Month_Wise_Reports' || two == 'Location_Wise_Reports' || two == 'Employee_Wise_Reports' || two == 'Employee_Days_Wise_Reports' || two == 'Employee_Month_Wise_Reports' || two == 'Employee_Customer_Wise_Reports' || two == 'Customer_Month_Wise_Reports' || two == 'Customer_Days_Wise_Reports' || two == 'Location_Days_Wise_Reports' || two == 'Location_Month_Wise_Reports'){
				$dis = 'block';
			}else{
				$dis = 'none';
			}
			?>
			<div id="Quotation_Reports" class="all_divs" style="display:<?php echo $dis;?>;">
				<ul>					
					<li><a href="<?php   echo URL;?>Quotation_Reports/Employee_Wise_Reports"><i class="fa fa-users"></i>Employee Wise Reports</a></li>
					<li><a href="<?php   echo URL;?>Quotation_Reports/Customer_Wise_Reports"><i class="fa fa-user"></i>Customer Wise Reports</a></li>
					<li><a href="<?php   echo URL;?>Quotation_Reports/Location_Wise_Reports"><i class="fa fa-location-arrow"></i>Location Wise Reports</a></li>
					<li><a href="<?php   echo URL;?>Quotation_Reports/Total_Day_Wise_Reports"><i class="fa fa-dedent"></i>Total Day Wise Reports</a></li>
					<li><a href="<?php   echo URL;?>Quotation_Reports/Total_Month_Wise_Reports"><i class="fa fa-calendar"></i>Total Month Wise Reports</a></li>
				</ul>
			</div>
		</li>	
		<li><a id="show_div" rel="Email_Reports"><i class="fa fa-envelope-o"></i><b style="float:left;padding:0px;font-weight:normal;">Email Reports</b>  <i class="fa fa-caret-down" style="float:right;font-size:16px;margin-right:31px;margin-top:12px;color:#C44600;"></i></a>
			<?php 
			if(one == 'Quotation_Reports' && two == 'Status_Wise_Email_Reports' || two == 'Customer_Wise_Email_Reports' || two == 'Month_Wise_Email_Reports' || two == 'Day_Wise_Email_Reports' || two == 'Days_Wise_Email_Reports' || two == 'Customer_Wise_Email_Reports_' || two == 'Customer_Month_Wise_Email_Reports'){
				$dis = 'block';
			}else{
				$dis = 'none';
			}
			?>
			<div id="Email_Reports" class="all_divs" style="display:<?php echo $dis;?>;">
				<ul>					
					<li><a href="<?php   echo URL;?>Quotation_Reports/Status_Wise_Email_Reports"><i class="fa fa-sort-amount-desc"></i>Status Wise Reports</a></li>
					<li><a href="<?php   echo URL;?>Quotation_Reports/Customer_Wise_Email_Reports_"><i class="fa fa-user"></i>Customer Wise Reports</a></li>
				</ul>
			</div>
		</li>
		<li><a style="border-bottom: 1px solid #FF7B24;" id="show_div" rel="Sms_Reports"><i class="fa fa-comment-o"></i><b style="float:left;padding:0px;font-weight:normal;">Sms Reports</b> <i class="fa fa-caret-down" style="float:right;font-size:16px;margin-right:31px;margin-top:12px;color:#C44600;"></i></a>
			<div id="Sms_Reports" class="all_divs" style="display:none;">
				<ul>					
					<li><a href="#"><i class="fa fa-users"></i>Employee Wise Reports</a></li>
					<li><a href="#"><i class="fa fa-user"></i>Customer Wise Reports</a></li>
					<li><a href="#"><i class="fa fa-dedent"></i>Day Wise Reports</a></li>
					<li><a href="#"><i class="fa fa-calendar"></i>Month Wise Reports</a></li>
				</ul>
			</div>
		</li>
		
		<?php }elseif($role == 2){?>
		<li><a href="<?php   echo URL;?>"><i class="fa fa-desktop"></i>Dashboard</a></li>
		<li><a href="<?php   echo URL;?>Items"><i class="fa fa-list"></i>Items</a></li>
		<li><a class="<?php if(one == 'Add_Brands'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Add_Brands"><i class="fa fa-th"></i>Add Brands</a></li>
		<li><a href="<?php   echo URL;?>Customer_Add"><i class="fa fa-user"></i>Customer Add</a></li>
		<li><a class="<?php if(one == 'Supplier_Add'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Supplier_Add"><i class="fa fa-truck"></i>Suppliers Add</a></li>
		<li><a href="<?php   echo URL;?>Quotation_Print"><i class="fa fa-print"></i>Quotation Print</a></li>
		<li><a href="<?php   echo URL;?>Quotation_Entry"><i class="fa fa-bar-chart-o"></i>Quotation Entry</a></li>
<li><a class="<?php if(one == 'Sales'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Sales"><i class="fa fa-line-chart"></i>Tax Invoice</a></li>
		
<li><a class="<?php if(one == 'Catlogs'){echo 'selected';}else{echo '';}?>" href="<?php   echo URL;?>Catlogs"><i class="fa fa-photo"></i>Catlogs</a></li>
		<li><a style="border-bottom: 1px solid #FF7B24;" id="show_div" rel="Country_State_City"><i class="fa fa-map-marker"></i><b style="float:left;padding:0px;font-weight:normal;">Country & State & City</b> <i class="fa fa-caret-down" style="float:left;font-size:16px;margin-right:25px;margin-top:12px;color:#C44600;"></i></a>
			<?php 
			if(one == 'Country_State_City'){
				$dis = 'block';
			}else{
				$dis = 'none';
			}
			?>
			<div id="Country_State_City" class="all_divs" style="display:<?php echo $dis;?>;">
				<ul>					
					<li><a href="<?php   echo URL;?>Country_State_City/Country_Info"><i class="fa fa-shield"></i>Country</a></li>
					<li><a href="<?php   echo URL;?>Country_State_City/State_Info"><i class="fa fa-star-half"></i>State</a></li>
					<li><a href="<?php   echo URL;?>Country_State_City/City_Info"><i class="fa fa-building-o"></i>City</a></li>
				</ul>
			</div>
		</li>
		
		<?php }?>
	
</ul>
<script>
$(function(){
	$(document).on('click','#show_div', function(){
		$('.all_divs').fadeOut();
		var show_div = $(this).attr('rel');
		$('div#'+show_div).toggle();
	});
});
</script>