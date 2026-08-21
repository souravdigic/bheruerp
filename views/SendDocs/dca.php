<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage Send DCA Docs</h3>';
	?>
</div>
<style type="text/css">
	label{
		width: 100%;
	}

</style>
<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>

<div id="data_Insert">
	<div id="links_tabs">
		<a href="<?php   echo URL;?>SendDocs"><i class="fa fa-retweet"></i>Send Docs</a>
	</div>
	<div id="data_div">
		<div id="data_border">
			<br/>
			<form action="<?php   echo URL;?>SendDocs/__GoDca" method="POST">
				<div style="float:left;width:50%;">
					<label>All <input type="checkbox" name="all_docs[]" value="all" id="selectChb"></label><br/>
				</div>
				<div style="float:left;width:50%;">
					<label>Aathar Card-14.07.15 <input type="checkbox" name="all_docs[]" value="aathar card-14.07.15.pdf" id="selectChb"><a href="<?php   echo URL.'uploads/SendDocs/DCA/aathar card-14.07.15.pdf';?>" target="_blank">View</a></label><br/>
				</div>

				<div style="float:left;width:50%;">
					<label>BANK LETTER <input type="checkbox" name="all_docs[]" value="BANK LETTER.pdf" id="selectChb"><a href="<?php   echo URL.'uploads/SendDocs/DCA/BANK LETTER.pdf';?>" target="_blank">View</a></label><br/>
			 	</div>
				<div style="float:left;width:50%;">
					<label>Chq DCA<input type="checkbox" name="all_docs[]" value="chq dac.pdf" id="selectChb"><a href="<?php   echo URL.'uploads/SendDocs/DCA/chq dac.pdf';?>" target="_blank">View</a></label><br/>
			 	</div>

				<div style="float:left;width:50%;">
			 		<label>CST Certificate - DAC <input type="checkbox" name="all_docs[]" value="CST Certificate - DAC.tif" id="selectChb"><a href="<?php   echo URL.'uploads/SendDocs/DCA/CST Certificate - DAC.tif';?>" target="_blank">View</a></label><br/>
			 	</div>
				<div style="float:left;width:50%;">
			 		<label>Delton Air control Bank details <input type="checkbox" name="all_docs[]" value="Delton Air control Bank details.docx" id="selectChb"><a href="<?php   echo URL.'uploads/SendDocs/DCA/Delton Air control Bank details.pdf';?>" target="_blank">View</a></label><br/>
			 	</div>

				<div style="float:left;width:50%;">
			 		<label>NSIC <input type="checkbox" name="all_docs[]" value="NSIC.pdf" id="selectChb"><a href="<?php   echo URL.'uploads/SendDocs/DCA/NSIC.pdf';?>" target="_blank">View</a></label><br/>
			 	</div>
				<div style="float:left;width:50%;">
			  		<label>Pan Card <input type="checkbox" name="all_docs[]" value="Pan card.pdf" id="selectChb"><a href="<?php   echo URL.'uploads/SendDocs/DCA/Pan card.pdf';?>" target="_blank">View</a></label><br/>
				</div>

				<div style="float:left;width:50%;">
			 		<label>VAT REGISTERATION KVB SIGN DCA <input type="checkbox" name="all_docs[]" value="VAT REGISTERATION KVB SIGN dac.tif" id="selectChb"><a href="<?php   echo URL.'uploads/SendDocs/DCA/VAT REGISTERATION KVB SIGN dac.tif';?>" target="_blank">View</a></label><br/>
				</div>
				<div class="cl"></div>
				
				<div style="float:left;width:50%;">
			   		<label>To Send Email </label><br/>
			   		<input type="text" placeholder="here you need to enter an send email.." required="required" name="txtToEmail" id="selectChb">
			   		<label>Email Title </label><br/>
			   		<input type="text" placeholder="here you need to enter email title.." required="required" name="txtEmailTitle" value="" id="selectChb">
				</div>
				<div style="float:left;width:50%;">
			   		<label>Email Subject </label><br/>
			   		<textarea placeholder="here you need to enter email Subject.." name="txtEmailSubject" required="required" ></textarea>
			   		 
				</div>
				 
				
				<div style="float:right;width:50%;"><br/>
					<input type="submit" id="save_company" value="Send" name="save_data" class="btn btn-blue btn-block">
				</div>
				
			</form>
		</div>
	</div>
	
</div>

<script type="text/javascript">
	$(function(){
		$("#selectChb").on("click", function() {
		  var all = $(this);
		  $('input:checkbox').each(function() {
		       $(this).prop("checked", all.prop("checked"));
		  });
		});
		 
	});
</script>
