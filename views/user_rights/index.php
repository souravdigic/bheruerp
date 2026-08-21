<script>
function get_current_User_rights()
{
	var user_id = $('#emp_id').val();
	//alert('please wait....');
$("#wait").show();	
$("#data_div").hide();
	$.getJSON(URL+"User_rights/get_User_rights/",{user_id:user_id},function (dataxx) {

$('.checkAll').prop('checked', false);
			
		    
			
		$('.test').prop('checked', false);
		
	
		//var super_count = dataxx.super_count;
		var cnt = 0;

		
		$.each(dataxx, function(key, item) {
              var id = dataxx[key].module_id;		
 var name = dataxx[key].module_name;
  var can_write = dataxx[key].can_write;
   var can_read = dataxx[key].can_read;
    var can_edit = dataxx[key].can_edit;
	 var can_delete = dataxx[key].can_delete;
	 var can_send_email = dataxx[key].can_send_email;
	 var can_view_pdf = dataxx[key].can_view_pdf;
	 //alert(name);
	 //alert(can_write);
 if(can_write==1)
	 {
		 
		 $('#can_write_'+id).prop('checked', true);
		  
		 
	 }
	
	  
$('#id_'+id).val(id);
	 
	 
	  if(can_read==1)
	 {
		 
		 $('#read_'+id).prop('checked', true);
		  
		 
	 }
	
	 
	  if(can_edit==1)
	 {
		 
		 $('#edit_'+id).prop('checked', true);
		 
		 
	 }
	 
	 
	  if(can_delete==1)
	 {
		 
		 $('#delete_'+id).prop('checked', true);
		 
		 
	 }
	 
	 
	  if(can_send_email==1)
	 {
		 
		 $('#mail_'+id).prop('checked', true);
		 
		 
	 }
	 
	 
	  if(can_view_pdf==1)
	 {
		 
		 $('#pdf_'+id).prop('checked', true);
		 
		 
	 }
	 
  cnt++;

		});



$("#data_div").show();
$("#wait").hide();


	});
	
}
</script>
<?php  

$data = $this->mod_name;
$emp = $this->emp;

?>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.str_replace('_', ' ',one).' </h3>';
	?>
</div>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>User_rights" class="prese"><i class="fa fa-align-justify"></i>User Rights</a>
	<br><br>
	
	<form action="<?php   echo URL;?>User_rights/save_User_rights" method="POST" enctype="multipart/form-data">
		
		<select name="emp_id" id="emp_id" onChange="get_current_User_rights();">
		<option value="">Please Select for</option>
		<?php  
		
		
		
		foreach($this->emp as $key)
		{
		?>
		<option value="<?php   echo $key['em_id'];?>"><?php   echo $key['first_name'].' '.$key['last_name'];?></option>
		<?php  
		
		}
		
		?>
		
		
		</select>
		
		<br><br>
	</div>
	<div id="wait" style="display:none">Please Wait....</div>
	<div id="data_div">
		<table id="data_border" style="border-collapse: collapse">
		<thead>
			<tr>
				
				<td class="main_span">Module</td>
				<td class="main_span">Add</td>
				<td class="main_span">Edit</td>
				<td class="main_span">Read</td>
				
				<td class="main_span">Delete</td>
				<td class="main_span">See pdf</td>
				<td class="main_span">Send mail</td>
				
			</tr>
		</thead>
			<tbody id="items_data">
			<?php  
	
			foreach($data as $key)
			{
			?>
				<tr>
				
				<td class="data_span"><input type="hidden" name="module_name[<?php   echo $key['id'];?>]" id="create_<?php   echo $key['id'];?>" value="<?php   echo $key['id'];?>"><?php   echo $key['module_name'];?></td>
				<td class="data_span"><input type="checkbox"  class="checkAll" name="can_write[<?php   echo $key['id'];?>]" 
				id="can_write_<?php   echo $key['id'];?>"></td>
				<td class="data_span"><input type="checkbox" class="checkAll" name="edit[<?php   echo $key['id'];?>]" id="edit_<?php   echo $key['id'];?>"></td>
				<td class="data_span"><input type="checkbox" class="checkAll" name="read[<?php   echo $key['id'];?>]" id="read_<?php   echo $key['id'];?>"></td>
				<td class="data_span"><input type="checkbox" class="checkAll" name="delete[<?php   echo $key['id'];?>]" id="delete_<?php   echo $key['id'];?>"></td>
				<td class="data_span"><input type="checkbox" class="checkAll" name="pdf[<?php   echo $key['id'];?>]" id="pdf_<?php   echo $key['id'];?>"></td>
				<td class="data_span"><input type="checkbox" class="checkAll" name="mail[<?php   echo $key['id'];?>]" id="mail_<?php   echo $key['id'];?>"></td>
				<input type="hidden" name="id[<?php   echo $key['id'];?>]" id="id_<?php   echo $key['id'];?>">
				</tr>
				
			<?php  
			
            }
            ?>			
			</tbody>

		
		</table>
		
		<input type="submit" name="submit" value="Save">
		</form>

	</div>
	
</div>

<script>

function get_current_User_rights1()
{
	
	var user_id = $('#emp_id').val();
	alert(user_id);
	 $.ajax({
	 		 url: "<?php   echo URL;?>User_rights/get_User_rights", 
		 type:"POST",
		 data:{
			user_id:user_id 
		 },
	
		 success: function(dataxx){
			//dataxx = $.parseJSON(data); 
			//var dataxx=data;
		//alert(dataxx):
	$('.checkAll').prop('checked', false);
			
		    
			
		$('.test').prop('checked', false);
		
	
		var super_count = dataxx.super_count;
		var cnt = 0;
	/*Object.keys(dataxx).forEach(function (key) {
 var id = dataxx[key].module_id;		
 var name = dataxx[key].module_name;
  var can_write = dataxx[key].can_write;
   var can_read = dataxx[key].can_read;
    var can_edit = dataxx[key].can_edit;
	 var can_delete = dataxx[key].can_delete;
	 var can_send_email = dataxx[key].can_send_email;
	 var can_view_pdf = dataxx[key].can_view_pdf;
	 
 if(can_write==1)
	 {
		 
		 $('#can_write_'+id).prop('checked', true);
		  
		 
	 }
	
	  
$('#id_'+id).val(id);
	 
	 
	  if(can_read==1)
	 {
		 
		 $('#read_'+id).prop('checked', true);
		  
		 
	 }
	
	 
	  if(can_edit==1)
	 {
		 
		 $('#edit_'+id).prop('checked', true);
		 
		 
	 }
	 
	 
	  if(can_delete==1)
	 {
		 
		 $('#delete_'+id).prop('checked', true);
		 
		 
	 }
	 
	 
	  if(can_send_email==1)
	 {
		 
		 $('#mail_'+id).prop('checked', true);
		 
		 
	 }
	 
	 
	  if(can_view_pdf==1)
	 {
		 
		 $('#pdf_'+id).prop('checked', true);
		 
		 
	 }
	 
  cnt++;
});
			
    }*/
	
	});
}
   

</script>
