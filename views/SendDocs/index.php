<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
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
			<form action="<?php   echo URL;?>SendDocs/__Go" method="POST">
				<div style="float:left;width:50%;">
					<label>All <input type="checkbox" name="all_docs[]" value="all" id="selectChb"></label><br/>
				</div>
				<div style="float:left;width:50%;">
					<label>CST Certificate Back DP <input type="checkbox" name="all_docs[]" value="CST Certificate Back DP.pdf" id="selectChb"><a href="<?php   echo URL.'uploads/SendDocs/CST Certificate Back DP.pdf';?>" target="_blank">View</a></label><br/>
				</div>

				<!--<div style="float:left;width:50%;">
					<label>Aathar Card <input type="checkbox" name="all_docs[]" value="aathar card-14.07.15.pdf" id="selectChb"><a href="<?php   echo URL.'uploads/SendDocs/aathar card-14.07.15.pdf';?>" target="_blank">View</a></label><br/>
			 	</div>
				<div style="float:left;width:50%;">
					<label>Delton Pnematics Sales bill from April 2015 To August 2015<input type="checkbox" name="all_docs[]" value="Delton Pnematics Sales bill from April 2015 To August 2015.docx" id="selectChb"><a href="<?php   echo URL.'uploads/SendDocs/Delton Pnematics Sales bill from April 2015 To August 2015.docx';?>" target="_blank">View</a></label><br/>
			 	</div>-->

				<div style="float:left;width:50%;">
			 		<label>Bank Detailsnan <input type="checkbox" name="all_docs[]" value="bank detailsnan (1).pdf" id="selectChb"><a href="<?php   echo URL.'uploads/SendDocs/bank detailsnan (1).pdf';?>" target="_blank">View</a></label><br/>
			 	</div>
				<div style="float:left;width:50%;">
			 			<label>DP Bank Details <input type="checkbox" name="all_docs[]" value="DP bank details.docx" id="selectChb"><a href="<?php   echo URL.'uploads/SendDocs/DP bank details.pdf';?>" target="_blank">View</a></label><br/>
			 	</div>

				<div style="float:left;width:50%;">
			 		<label>CST Certificate - DP (1) <input type="checkbox" name="all_docs[]" value="CST Certificate - DP (1).pdf" id="selectChb"><a href="<?php   echo URL.'uploads/SendDocs/CST Certificate - DP (1).pdf';?>" target="_blank">View</a></label><br/>
			 	</div>
				<div style="float:left;width:50%;">
			  		<label>DP Pan Card <input type="checkbox" name="all_docs[]" value="DP-pan-card.jpg" id="selectChb"><a href="<?php   echo URL.'uploads/SendDocs/DP-pan-card.jpg';?>" target="_blank">View</a></label><br/>
				</div>

				<div style="float:left;width:50%;">
			 		<label>CST Certificate - DP <input type="checkbox" name="all_docs[]" value="CST Certificate - DP.pdf" id="selectChb"><a href="<?php   echo URL.'uploads/SendDocs/CST Certificate - DP.pdf';?>" target="_blank">View</a></label><br/>
				</div>

				

	

				<div style="float:left;width:50%;">
			   		<label>VAT Tin <input type="checkbox" name="all_docs[]" value="VAT tin.jpg" id="selectChb"><a href="<?php   echo URL.'uploads/SendDocs/VAT tin.jpg';?>" target="_blank">View</a></label><br/>
				</div>

				<div style="float:left;width:50%;">
			 		<label>DP_ cancelled_cheque_allahabad_bank<input type="checkbox" name="all_docs[]" value="DP_cancelled_cheque_allahabad_bank.jpg" id="selectChb"><a href="<?php   echo URL.'uploads/SendDocs/DP_cancelled_cheque_allahabad_bank.jpg';?>" target="_blank">View</a></label><br/>
				</div>
				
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
