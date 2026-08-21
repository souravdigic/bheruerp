

<div id="Dashbord_Msg">

	<div style="float:left;">
		<div style="display:inline-block;"><a href="#"><img src="<?php   echo URL;?>public/images/delton_logo.png" style="width:200px;margin-top:2%;margin-bottom:2%;margin-left:0%;color:#ddd;"></a></div>
	</div>

	<div style="float:left;">

	

	<?php  
		//ac_type
		$ac_type = Session::get('ac_type');
		$role = Session::get('role');
		echo '<h3 style="display:inline-block;"><i class="fa fa-info-circle"></i>'.$ac_type.' Dashboard </h3>';
	?>
	</div>
	<?php  

		if($Email == 'admin@bheru.in'){
			?>
			<div style="margin-top:20px;float:right;">
				<h4>
				<span>Employees</span>
				<?php  
					echo '<b style="color: #8fae53;">'.number_format($this->count_customer_and_emp['employee_count']).'</b>';
				?>
				</h4>
			</div>
			<div style="margin-top:20px;float:right;border-right:1px dotted #aaa;">
				<h4>
				<span>Customers</span>
				<?php  
					echo '<b style="color: #c75d5d;">'.number_format($this->count_customer_and_emp['customer_count']).'</b>';
				?>
				</h4>
			</div>

			<div style="margin-top:20px;float:right;border-right:1px dotted #aaa;">
				<h4>
				<span>Suppliers</span>
				<?php  
					echo '<b style="color: #DB9336;">'.number_format($this->count_customer_and_emp['suppliers_count']).'</b>';
				?>
				</h4>
			</div>

			<div style="margin-top:20px;float:right;border-right:1px dotted #aaa;">
				<h4>
				<span>Brands</span>
				<?php  
					echo '<b style="color: #80006A;">'.number_format($this->count_customer_and_emp['brands_count']).'</b>';
				?>
				</h4>
			</div>


			<div style="margin-top:20px;float:right;border-right:1px dotted #aaa;">
				<h4>
				<span>Stock Items</span>
				<?php  
					echo '<b style="color: #00807B;">'.number_format($this->count_customer_and_emp['items_count']).'</b>';
				?>
				</h4>
			</div>

			<div style="margin-top:20px;float:right;border-right:1px dotted #aaa;">
				<h4>
				<span>Total Qty</span>
				<?php  
					echo '<b style="color: #07B6AF;">'.number_format($this->count_customer_and_emp['to_items_count']).'</b>';
				?>
				</h4>
			</div>
			<?php 
		}
	?>

</div>
<div id="cat_icons">
	<?php   if($role == 1 && $Email == 'admin@bheru.in'){
		?>
			<a href="<?php   echo URL;?>Company"><i class="fa fa-institution"></i><br/>Company</a>
			<a href="<?php   echo URL;?>Items"><i class="fa fa-list"></i><br/>Items</a>
			<!--<a href="<?php   echo URL;?>Item_Price"><i class="fa fa-inr"></i><br/>Item Price</a>-->
			<!--<a href="<?php   echo URL;?>Add_Brands"><i class="fa fa-th"></i><br/>Add Brands</a>-->
			<a href="<?php   echo URL;?>Employee_Add"><i class="fa fa-users"></i><br/>Employee Add</a>
			<a href="<?php   echo URL;?>Customer_Add"><i class="fa fa-user"></i><br/>Customer Add</a>
			<a href="<?php   echo URL;?>Supplier_Add"><i class="fa fa-truck"></i><br/>Suppliers Add</a>
			<!--<a href="<?php   echo URL;?>Customer_Feedback"><i class="fa fa-comments"></i><br/>Customer Feedbacks</a>-->
			<a href="<?php   echo URL;?>GstQuotation"><i class="fa fa-bar-chart-o"></i><br/>Quotation Entry</a>
			<a href="<?php   echo URL;?>estimate_quotation_Entry"><i class="fa fa-bar-chart-o"></i><br/>Estimate Quotation Entry</a>
			<!--<a href="<?php   echo URL;?>Quotation_Print"><i class="fa fa-print"></i><br/>Quotation Print</a>-->
			<!--<a href="<?php   echo URL;?>Quotation_Reports"><i class="fa fa-edit"></i><br/>Quotation Reports</a>-->
			 
			<!--<a href="<?php   echo URL;?>Country_State_City"><i class="fa fa-map-marker"></i><br/>Country & State & City</a>-->
			<!--<a href="<?php   echo URL;?>Compare"><i class="fa fa-retweet"></i><br/>Compare Items</a>-->
			<!--<a href="<?php   echo URL;?>Send_Enquiry"><i class="fa fa-sign-in"></i><br/>Send Enquiry</a>-->
			<!--<a href="<?php   echo URL;?>Assignment"><i class="fa fa-dot-circle-o"></i><br/>Assignment</a>-->
<a href="<?php   echo URL;?>Catlogs"><i class="fa fa-photo"></i><br/>Catlogs</a>
<a href="<?php   echo URL;?>GstSales"><i class="fa fa-line-chart"></i><br/>Tax Invoice</a>
<a href="<?php   echo URL;?>GstPurchase"><i class="fa fa-cubes"></i><br/>Purchase Bill</a>
<a href="<?php   echo URL;?>GSTPO"><i class="fa fa-cubes"></i><br/>Purchase Order</a>

			
		<?php 
	}elseif($role == 2 && $Email == 'admin@bheru.in'){
		?>
		<!-- <a href="<?php   //echo URL;?>Category"><i class="fa fa-sitemap"></i>Category</a> -->
		<a href="<?php   echo URL;?>Items"><i class="fa fa-list"></i><br/>Items</a>
		<a href="<?php   echo URL;?>Customer_Add"><i class="fa fa-user"></i><br/>Customer Add</a>
		<a href="<?php   echo URL;?>GstQuotation"><i class="fa fa-bar-chart-o"></i><br/>Quotation Entry</a>
<a href="<?php   echo URL;?>Catlogs"><i class="fa fa-photo"></i><br/>Catlogs</a>
	
<a href="<?php   echo URL;?>GstSales"><i class="fa fa-line-chart"></i><br/>Tax Invoice</a>
<a href="<?php   echo URL;?>GstPurchase"><i class="fa fa-cube"></i><br/>Purchase</a>
			
	<?php }
else if($Email=='others@deltongroup.in')
{
?>
<a href="<?php   echo URL;?>GstSales"><i class="fa fa-line-chart"></i><br/>Tax Invoice</a>
<a href="<?php   echo URL;?>GstPurchase"><i class="fa fa-cube"></i><br/>Purchase</a>
<?php  
}

?>
</div>
<?php 
	if($role == 3 && $Email == 'admin@bheru.in')
{
}
else if($role != 3 && $Email == 'admin@bheru.in')
 
{
		?>
<script type="text/javascript" src="<?php echo URL;?>js_charts/fusioncharts.js"></script>
<script type="text/javascript" src="<?php echo URL;?>js_charts/themes/fusioncharts.theme.zune.js"></script>
<script type="text/javascript" src="<?php echo URL;?>views/index/js/default.js"></script>

<div id="result_items" style="float:left;">
  <div id="chartContainer">FusionCharts XT will load here!</div>
  </div>
  <div id="result_items" style="float:left;">
  <div id="chartContainer_month">FusionCharts XT will load here!</div>
  </div>
<br style="clear: both;"/>

<style>
	h4{
		display: inline-block;
		text-align: center;
		margin: 0;
		text-shadow: 0 1px rgba(255,255,255,0.5);
		min-width: 100px;
		font-size: 17.5px;
		color: #8fae53;
	}
	h4 span{
		color: #717e88;
		font-size: 14px;
		display: block;
		text-align: center;
		font-weight: 400;
	}
</style>
<?php 
}
?>
