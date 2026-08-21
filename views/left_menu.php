<link rel="stylesheet" href="<?php   echo URL;?>public/css/menu_styles.css">
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery_1.9.min.js"></script>
<script src="<?php   echo URL;?>public/js/menu_script.js"></script>

<?php   

$role = Session::get('role'); 
$em_name=trim(Session::get('Em_Name'));
//echo $em_login;exit;
?>


<!-- <div><a href="#"><i class="fa fa-renren" style="font-size:190px;margin-top:10%;margin-left:8%;color:#ddd;"></i></a></div> -->

	<?php  
if($Email=='others@deltongroup.in')
{

?>

		
<?php  
}

		else if($role == 1 || $em_name=='sourav'){
		?>

		
		

		<?php   }elseif($role == 2){?>
		
		<?php   }elseif($role == 3){?>
			
		<?php   }?>




<script>
$(function(){
	$(document).on('click','#show_div', function(){
		$('.all_divs').fadeOut();
		var show_div = $(this).attr('rel');
		$('div#'+show_div).toggle();
	});
});
</script>