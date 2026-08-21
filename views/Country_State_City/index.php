<div id="Dashbord_Msg">
	<?php  
		//ac_type
		$ac_type = Session::get('ac_type');
		$role = Session::get('role');
		echo '<h3><i class="fa fa-info-circle"></i>Country & State & City </h3>';
	?>
</div>
<div id="cat_icons">
	<?php   if($role == 1){
		?>
			<a href="<?php   echo URL;?>Country_State_City/Country_Info"><i class="fa fa-shield"></i><br/>Country</a>
			<a href="<?php   echo URL;?>Country_State_City/State_Info"><i class="fa fa-star-half"></i><br/>State</a>
			<a href="<?php   echo URL;?>Country_State_City/City_Info"><i class="fa fa-building-o"></i><br/>City</a>
		<?php 
	}elseif($role == 2){
		?>
		<!-- <a href="<?php   //echo URL;?>Category"><i class="fa fa-sitemap"></i>Category</a> -->
			<a href="<?php   echo URL;?>Country_State_City/Country_Info"><i class="fa fa-shield"></i><br/>Country</a>
			<a href="<?php   echo URL;?>Country_State_City/State_Info"><i class="fa fa-star-half"></i><br/>State</a>
			<a href="<?php   echo URL;?>Country_State_City/City_Info"><i class="fa fa-building-o"></i><br/>City</a>
	<?php }?>
</div>

<br style="clear: both;"/>