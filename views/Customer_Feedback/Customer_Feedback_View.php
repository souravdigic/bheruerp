<script type="text/javascript" src="<?php   echo URL;?>views/Employee_Add/js/default.js"></script>
<div id="Dashbord_Msg">
	<?php  
		echo '<h3><i class="fa fa-info-circle"></i>Manage  '.str_replace('_', ' ', one).' </h3>';
	?>
</div>
<style type="text/css">
	#lb-back {
    display: inline-block;
    background-color: #ccc;
    position: fixed;
    top: 0%;
    left: 0%;
    width: 100%;
    height: 100%;
    z-index: 999;
    -moz-opacity: 0.5;
    opacity: .50;
    filter: alpha(opacity=50);
  }
  .s-t-t {
    display: inline-block;
    width: 900px;
    margin: 0px auto;
    border: 0px solid #000;
    background-color: #ccc;
    overflow: hidden;
  }

.s-t-t-hold {
  background-color: #fff;
 /* width: 500px;
  height: 300px;*/
  position: absolute;
  top: 15%;
  left: 18.5%;
  margin: 0px auto;
  width: 1070px;
  
  padding: 0px;
  border: 10px solid #555555;
  background-color: white;
  z-index:999999999;
  overflow: auto;
  -webkit-box-shadow: 0px 0px 10px #444;
     -moz-box-shadow: 0px 0px 10px #444;
          box-shadow: 0px 0px 10px #444;
}
</style>

<?php   $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php   $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>

<div id="data_Insert">
<div id="lb-back" style="display: none;"></div>
<div class="s-t-t" style="display: none;">
  <div class="s-t-t-hold">
  <br/>
  <div id="How_Many_Members_Div">
  <form>
    <table id="data_border" style="border-collapse: collapse">
		<thead>
			<tr>
				<td class="main_span" style="width:40%;">Feedback</td><td class="main_span" style="width:10%;">Contact Person</td><td class="main_span" style="width:14%;">Date & Time</td>
			</tr>
		</thead>

      <tbody id="Customer_Details_Data_Div_Tbody">
        <tr id="img_"><td><img src="<?php echo URL;?>public/images/loader_H.gif"></td></tr>
      </tbody>
     
    </table><br/>
    <a class="Cancel" id="Cancel_email_form">Cancel</a>
  </form>
  </div>
  <br/>
  </div>
</div>
	<div id="links_tabs">
		<a href="<?php   echo URL;?>Customer_Feedback" ><i class="fa fa-align-justify"></i>Feedback Details</a>
		<a href="<?php   echo URL;?>Customer_Feedback/Add_Feedback_"><i class="fa fa-plus"></i>Feedbacks Entry </a>
		<a class="prese"><i class="fa fa-file-text-o"></i>Feedback View</a>
		<a><i class="fa fa-wrench"></i>Feedbacks Edit</a>
		
	</div>

	<div id="CT_data_div" style="width:100%;background:#f7f7f7;float:left;">
		
		<span style="width:10%;background:#ffffff;line-height:30px;padding-left:5px;border-bottom:0px solid #dedede;border-right:1px solid #dedede;display:inline-block;">Company Name : </span>
		<span id="Company_Name" style="color:green;font-weight:bold;width:69%;display:inline-block;">
			<?php   
				foreach ($this->Customer_Feedback_View['cs_data'] as $value) {
					echo $value;
				}
			?>
		</span><br/>
		<table id="data_border" style="border-collapse: collapse">
		<thead>
			<tr>
				<td class="main_span" style="width:20%;">Category</td><td class="main_span" style="width:10%;">No.</td><td class="main_span" style="width:15%;">Fresh Or Follow Up</td><td class="main_span" style="width:14%;">Remarks</td><td class="main_span" style="width:14%;">Date & Time</td><td class="main_span" style="width:16%;">Actions</td>
			</tr>
		</thead>
		<tbody id="Customer_Details_Data_Div_">
			<?php   
			foreach ($this->Customer_Feedback_View['feedbacks_data'] as $feedbacks_data) {
				echo '<tr>';
				echo '<td class="data_span" style="overflow-wrap: break-word;max-width:32em;background-color:#ffffff;border-left: 0px solid #c3c5ce;">'.$feedbacks_data['category'].'</td>';
				echo '<td class="data_span" style="overflow-wrap: break-word;max-width:32em;background-color:#ffffff;">'.$feedbacks_data['no_'].'</td>';

				echo '<td class="data_span" style="width:15%;background-color:#ffffff;">'.$feedbacks_data['fresh_and_follow_up'].'</td>';
				
				if($feedbacks_data['remarks_'] == 'Remainder'){
					echo '<td class="data_span" style="width:14%;background-color:#ffffff;">'.$feedbacks_data['remarks_'].' ('.$feedbacks_data['remainder_date'].')'.'</td>';
				}else{
					echo '<td class="data_span" style="width:14%;background-color:#ffffff;">'.str_replace('_', ' ', $feedbacks_data['remarks_']).'</td>';
				}
				if($feedbacks_data['on_off'] == 'off'){
					$on_off = '<a class="link_icon_sty"><i class="fa fa-power-off" style="width:20%;margin-top: 3.4px;margin-bottom: 0px;background-color: #f7f7f7;color: #900101;"></i></a>';
				}else{
					$on_off = '<a class="link_icon_sty"><i class="fa fa-toggle-on" style="width:20%;margin-top: 3.4px;margin-bottom: 0px;background-color: #F7F7F7;color: #125C02;"></i></a>';
				}

				echo '<td class="data_span" style="width:14%;background-color:#ffffff;">'.str_replace('_', ' ', $feedbacks_data['remainder_time']).'</td>';			
				echo '<td class="data_span" style="padding-top:0px;max-width:12em;"><a href="'.URL.'Customer_Feedback/Customer_Feedback_Edit/'.$feedbacks_data['f_b_id'].'" class="link_icon_sty"><i class="fa fa-sign-in" style="width:20%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> '.$on_off.'<a style="cursor: pointer;" id="view_all_feedbacks" rel="'.$feedbacks_data['category'].'---'.$feedbacks_data['no_'].'" class="link_icon_sty"><i class="fa fa-eye" style="width:20%;margin-top: 3.4px;margin-bottom: 0px;background-color: #1464CF;color: #fbfbfb;"></i></a></td>';
				echo '</tr>';
			}
			?>
		</tbody>
	</table>
	</div>
</div>
<script>
	$(function () {
		$(document).on('click','#view_all_feedbacks',function(){

	       var id = $(this).attr('rel');
	       $('#lb-back').fadeIn();
	       $('.s-t-t').fadeIn();
	       //$('#text_boxs_appends_div').html(id);
	       if(id == '' || id == null){
	        alert('Empty..? ');
	        return false;
	       }else{

	          $.getJSON(URL+"Customer_Feedback/Customer_Feedback_Cat_Details?val="+id,function (data) {

	            $('#Customer_Details_Data_Div_Tbody').html('');
	            for (var i = 0; i < data.length; i++) {
	                $('#Customer_Details_Data_Div_Tbody').append('<tr><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].feedback+'</td><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].contact_person+'</td><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].remainder_time.replace('_',' ')+'</td></tr>');
	            }

	          });
	       }
	    });
		
		$(document).on('click','#Cancel_email_form',function(){
	        $('#lb-back').fadeOut();
	        $('.s-t-t').fadeOut();
	    });

		$(document).on('click','#lb-back',function(){
	        $('#lb-back').fadeOut();
	        $('.s-t-t').fadeOut();
	    });
	});
</script>