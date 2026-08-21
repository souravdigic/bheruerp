<link href="<?php   echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery.js"></script>
<script type="text/javascript" src="<?php   echo URL;?>public/js/jquery-ui.js"></script>

<script type="text/javascript" src="<?php   echo URL;?>views/Supplier_Add/js/default.js"></script>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.str_replace('_', ' ', one).' </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Supplier_Add" class="prese"><i class="fa fa-align-justify"></i>Suppliers Details</a>
		<a href="<?php   echo URL;?>Supplier_Add/Add_Suppliers"><i class="fa fa-plus"></i>Suppliers Add</a>
		<!--<a><i class="fa fa-wrench"></i>Suppliers Edit</a>-->
	</div>
	<div id="data_div">
	<label style="width:80px;">Search</label><input type="text" id="Suppliers_Or_Brand" style="width:400px;" placeholder="Can Find By Brand  & Company..">
	<label style="width:80px;">Item/Des</label><input type="text" id="Product" placeholder="Items & Description.."><a id="Find" style="margin-left:5px;color:#fff;font-size:18px;width:30px;" class="btn btn-blue">GO</a>
		
		<table id="data_border" style="border-collapse: collapse">
		<thead>
			<tr>
				<td class="main_span">Brands</td>
				<td class="main_span">Company Name</td>
				<td class="main_span">Supplier</td>
				<td class="main_span">Email</td>
				<td class="main_span">Mobile</td>
				<td class="main_span">Code</td>
				<td class="main_span">Actions</td>
			</tr>
		</thead>
			<tbody id="Customer_Details_Data_Div_">
				<tr id="img_"><td><img src="<?php echo URL;?>public/images/loader_H.gif"></td></tr>
			</tbody>

		<div class="pagination" id="pagination"></div>
		</table>

	</div>
	
</div>


<p id="legend2"></p>
<div class="holder"></div>

<link href="<?php   echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
<script src="<?php   echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
<script src="<?php   echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
<link href="<?php   echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />

<script type="text/javascript">
	$(function () {
		$(document).on('keyup','#Suppliers_Or_Brand',function(){
			$('#Product').val('');
		});
		$(document).on('keyup','#Product',function(){
			$('#Suppliers_Or_Brand').val('');
		});

		$(document).on('click','#Find',function(){
			var Suppliers_Find = $('#Suppliers_Or_Brand').val();
			var Product	= $('#Product').val();

			//var twoAreEmpty = $("#Suppliers_Or_Brand, #Product").find("input:empty").length;
			var filtered = [Suppliers_Find, Product].filter(function( str ) {
			    return !str.length;
			});

			if(filtered.length === 2) {
			    alert('Empty Request..');
				return false;
			}else{
				var values = '?Suppliers_Find='+Suppliers_Find+'&Product='+Product;
				Supplier_Find_(values);
			}

	   });
	});

function Supplier_Find_(values){
	
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	var coun = 1;
	/*$.ajax({
url:"Supplier_Add/Sup_Details_Get_/"+values,
type:'POST',
success:function(data)
{
alert(data);
}

});*/
	$.getJSON(URL+"Supplier_Add/Sup_Details_Get_/"+values,function (data) {
		$('#Customer_Details_Data_Div_').html('');
			
			$.each(data, function(i, item) {
				
				if(data[i].count_ == 1){
					$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:27.5%;">'+data[i].brands+'</td><td class="data_span" style="width:27.5%;">'+data[i].company_name+'</td><td class="data_span" style="width:19.72%;">'+data[i].name+'</td><td class="data_span" style="width:7.5%;">'+data[i].email+'</td><td class="data_span" style="width:15%;">'+data[i].mobile+'</td><td class="data_span" style="width:15%;">'+data[i].supplier_code+'</td><td class="data_span" style="width:10%;"><a href="'+URL+'Supplier_Add/Supplier_Edit/'+data[i].s_a_id+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-wrench edit"></i></a><a href="'+URL+'Supplier_Add/Supplier_Delete/'+data[i].rand_code+'---'+data[i].s_a_id+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-trash-o delete"></i></a></td></tr>');
				}else{
					var coun_ = coun++;
					$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:27.5%;">'+data[i].brands+'</td><td class="data_span" style="width:27.5%;">'+data[i].company_name+'</td><td class="data_span" id="s_name_'+data[i].s_a_id+'" style="width:19.72%;"><select style="width:200px;" id="names_select_'+data[i].s_a_id+'" class="names_select"></select></td><td class="data_span" id="email_'+data[i].s_a_id+'" style="width:7.5%;"></td><td class="data_span" id="mobile_'+data[i].s_a_id+'" style="width:15%;"></td><td class="data_span" style="width:15%;">'+data[i].supplier_code+'</td><td class="data_span" style="width:10%;"><a href="'+URL+'Supplier_Add/Supplier_Edit/'+data[i].s_a_id+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-wrench edit"></i></a><a href="'+URL+'Supplier_Add/Supplier_Delete/'+data[i].supplier_code+'---'+data[i].s_a_id+'"><i style="margin-right: 3px;display:inline-block;width:40%;" class="fa fa-trash-o delete"></i></a></td></tr>');
					var s_name = data[i].name.split('____||||');
					var email_ = data[i].email.split('____||||');
					var mobile_ = data[i].mobile.split('____||||');
					
					for(var v = 0; v < s_name.length; v++){
						$('#names_select_'+data[i].s_a_id).append('<option value="'+data[i].s_a_id+'_'+v+'">'+s_name[v]+'</option>');
					}

					for(var e = 0; e < email_.length; e++){
						$('#email_'+data[i].s_a_id).append('<span id="email_span_'+data[i].s_a_id+'_'+e+'" class="email_span_'+data[i].s_a_id+'" style="display:none;">'+email_[e]+'</span>');
						$('span#email_span_'+data[i].s_a_id+'_0').slideDown();
					}

					for(var m = 0; m < email_.length; m++){
						$('#mobile_'+data[i].s_a_id).append('<span id="mobile_span_'+data[i].s_a_id+'_'+m+'" class="mobile_span_'+data[i].s_a_id+'" style="display:none;">'+mobile_[m]+'</span>');
						$('span#mobile_span_'+data[i].s_a_id+'_0').slideDown();
					}

				}
			 
			});
			
			$("div.holder").jPages({
	            containerID: "Customer_Details_Data_Div_",
	            perPage: 10,
	            keyBrowse: true,
	            scrollBrowse: false,
	            animation: "flipInX",
	            callback: function (pages,items) {
	            	if(items.count == 0){
	            		$('#Customer_Details_Data_Div_').html('<tr><td style="color:red;">Data Not Found..?</td></tr>');
	            	}
	            	$('div.pagination').slideUp();
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });
	});
	
}
</script>
