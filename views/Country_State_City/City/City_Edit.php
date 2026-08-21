<input type="hidden" id="Country_Id" value="<?php echo $_GET['Country_Id'];?>">
<input type="hidden" id="State_Id" value="<?php echo $_GET['State_Id'];?>">
<script>
	$(document).ready(function () {
		$.getJSON(URL+"Country_State_City/countrys_details",function (data) {
			var con_id = $('#Country_Id').val();
			$('#Span_Country_Name').html('<select id="Country_Name" name="Country_Name"><option value="">Country</option></select>');
			
			for (var i = 0; i < data.length; i++) {
				if(data[i].country_id == con_id){
					$('#Country_Name').append('<option value="'+data[i].country_id+'" selected>'+data[i].country_name+'</option>');
				}else{
					$('#Country_Name').append('<option value="'+data[i].country_id+'">'+data[i].country_name+'</option>');
				}
			}
			$('#Country_Name').selectBoxIt();
		});

			var con_id = $('#Country_Id').val();
			var State_Id = $('#State_Id').val();
			$.getJSON(URL+"Country_State_City/States_details",function (data) {
				$('#Span_State_Name').html('<select id="State_Name" name="State_Name"><option value="">Country</option></select>');
				$.each(data, function(i, item) {
				   if(item.countryid.match(con_id)){
				   		if(data[i].id == State_Id){
				   			$('#State_Name').append('<option value="'+data[i].id+'" selected>'+data[i].statename+'</option>');
				   		}else{
							$('#State_Name').append('<option value="'+data[i].id+'">'+data[i].statename+'</option>');				   			
				   		}
				   }
				});
				$('#State_Name').selectBoxIt();
			});

			$(document).on('change','#Country_Name', function(){
				var con_id = $(this).val();
				
				 $.ajax({
			        url: URL+"Country_State_City/States_detailsByID",
			        type: "post",
			        data: {"con_id":con_id},
			        dataType : "json",
			        success: function(data){
			            $('#Span_State_Name').html('<select id="State_Name" name="State_Name"><option value="">State</option></select>');
						$(data).each(function() {
					 	 	$('#State_Name').append('<option value="'+this.id+'">'+this.statename+'</option>');					   
						});
						$('#State_Name').selectBoxIt();
			        },
			        error:function(){
			            $('#Span_State_Name').html('<select id="State_Name" name="State_Name"><option value="">State</option></select>');
			        }
			    });
				
			});
	});

</script>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
	?>
</div>
<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Country_State_City/City_Info"><i class="fa fa-align-justify"></i>Citys Details</a>
		<a href="<?php   echo URL;?>Country_State_City/City_Add"><i class="fa fa-plus"></i>Citys Add</a>
		<a class="prese"><i class="fa fa-wrench" ></i>Citys Edit</a>
	</div>
	<div id="data_div">
		<div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
			<br/>
				<form action="<?php   echo URL;?>Country_State_City/City_Update/<?php echo $_GET['City_Id'];?>" method="POST">
				<div style="float:left;width:50%;">
							<label>Country Name <font color="red">*</font> </label>
							<span id="Span_Country_Name">
								<select id="Country_Name" Name="Country_Name">
									<option value="">Country</option>
								</select>
							</span><br/><br/>
							<label>State Name <font color="red">*</font> </label>
							<span id="Span_State_Name">
								<select id="State_Name" Name="State_Name">
									<option value="">State</option>
								</select>
							</span><br/><br/>
							<label>City Name <font color="red">*</font> </label>
							<input type="text" id="City_Name" name="City_Name" placeholder="City Name" value="<?php echo $_GET['City_Name'];?>" required>
							<label></label><input type="submit" id="save_company" value="City Update" name="save_data" class="btn btn-blue btn-block">
				</div>
				
			</form>
		</div>
	</div>
	
</div>
