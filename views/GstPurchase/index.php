<link href="<?php    echo URL;?>public/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery.js"></script>
<script type="text/javascript" src="<?php    echo URL;?>public/js/jquery-ui.js"></script>
<script type="text/javascript" src="<?php    echo URL;?>views/GstPurchase/js/entry_edit.js"></script>
<div id="Dashbord_Msg">
  <?php   
    echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
  ?>
</div>

<style type="text/css">
  br{
    clear: both;
  }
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
  top: 50%;
  left: 30%;
  margin: 0px auto;
  width: 500px;
  
  padding: 0px;
  border: 10px solid #555555;
  background-color: white;
  z-index:1002;
  overflow: auto;
  -webkit-box-shadow: 0px 0px 10px #444;
     -moz-box-shadow: 0px 0px 10px #444;
          box-shadow: 0px 0px 10px #444;
}
</style>

<div id="lb-back" style="display: none;"></div>
<div class="s-t-t" style="display: none;">
  <div class="s-t-t-hold">
  <br/>
  <div id="How_Many_Members_Div">
  <form>
    <table id="data_border" style="border-collapse: collapse">
      <thead id="Customer_Details_Data_Div_Thead">
       
      </thead>

      <tbody id="Customer_Details_Data_Div_Tbody">
        <tr id="img_"><td><img src="<?php   echo URL;?>public/images/loader_H.gif"></td></tr>
      </tbody>
     
    </table><br/>
    <a class="Cancel" id="Cancel_email_form">Cancel</a>
  </form>
  </div>
  <br/>
  </div>
</div>

<?php    $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php    $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
  <div id="links_tabs">
    <a href="<?php    echo URL;?>GstPurchase" class="prese"><i class="fa fa-align-justify"></i>GstPurchase Bill Details</a>
    <a href="<?php    echo URL;?>GstPurchase/GstPurchase_Bill"><i class="fa fa-plus"></i>GstPurchase Bill Add</a>
    <a href="<?php    echo URL;?>GstPurchase/GstPurchase_bill_report"><i class="fa fa-plus"></i>GstPurchase Bill Report</a>
    
	<a><i class="fa fa-wrench"></i>GstPurchase Bill Edit</a>
  </div>
  <input type="hidden" id="eamil_v" value="<?php   echo $Email;?>">

  <div id="data_div">
  <label> Search Company :</label>
  <input type="text" id="Name_Mobile" class="ui-autocomplete-input" autocomplete="off">
  <label style="width:80px;">Bill No : </label>
  <input type="text" id="GstPurchase_No" style="width:110px;">
  <label style="width:40px;">For : </label>
  <select id="ForCom"><option value="0">Select One</option>
  <?php   
    foreach ($this->company_details as $CompanyValue) {
      echo '<option value="'.$CompanyValue['c_d_id'].'">'.$CompanyValue['company_name'].'</option>';
    }
  ?>  
  </select>
  <a class="btn btn-blue" id="invice_get_data" style="margin-left:5px;color:#fff;">GO</a>
    <table id="data_border" style="border-collapse: collapse">
      <thead>
        <tr>
        <?php   
          if($Email == 'admin@bheru.in'){
            $email_sms = '<td class="main_span" style="width:5%;">Send</td>';
          }else{
            $email_sms = '';
          }
        ?>
          <td class="main_span" style="width:30%;">Company Name</td><td class="main_span" style="width:8%;">Date</td><td class="main_span" style="width:8%;">Time</td><td class="main_span" style="width:10%;">Bill No</td><td class="main_span" style="width:10%;">For</td><td class="main_span">Made By</td><td class="main_span" style="width:18%;">Actions</td><?php   echo $email_sms;?>
        </tr>
      </thead>

      <tbody id="Customer_Details_Data_Div_">
        <tr id="img_"><td><img src="<?php   echo URL;?>public/images/loader_H.gif"></td></tr>
      </tbody>
      <div class="pagination" id="pagination"></div>

    </table>
      <p id="legend2"></p>
      <div class="holder"></div>
      <link href="<?php    echo URL;?>public/css/animate.css" rel="stylesheet" type="text/css" />
      <script src="<?php    echo URL;?>public/js/jPages.min.js" type="text/javascript"></script>
      <script src="<?php    echo URL;?>public/js/Pagination.js" type="text/javascript"></script>
      <link href="<?php    echo URL;?>public/css/P_Style.css" rel="stylesheet" type="text/css" />
  </div>
  
</div>


<script>
  $(function(){
    $(function(){
    $(document).on('click','#invice_get_data',function(){
      var Bill_No = $('#GstPurchase_No').val();
      var Name_Mobile = $('#Name_Mobile').val();
      var ForCom = $('#ForCom').val();
      bill_get_data_(Name_Mobile,Bill_No,ForCom);
     
    });

    $('#GstPurchase_No').keyup(function(){
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
        $('#Name_Mobile').val('');
        if(numberRegex.test(str)) {
          
        }else{
            //alert('not number...');
            return false;
        }
     });

     $('#Name_Mobile').keyup(function(){
         $('#GstPurchase_No').val('');
     });

    
  });

  function bill_get_data_(Name_Mobile,Bill_No,ForCom){
    var eamil_v = $('#eamil_v').val();
    $('#Customer_Details_Data_Div_').html('');
    $('#Customer_Details_Data_Div_').html('<span>Loading Please Wait</span>');  

    $.getJSON(URL+"GstPurchase/GstPurchase_get_data_all/",{Name_Mobile:Name_Mobile,Bill_No:Bill_No,ForCom:ForCom},function (data) {

      $('#Customer_Details_Data_Div_').html('');
      if(data.length != 0){
      for (var i = 0; i < data.length; i++) {
        
         if(data[i].on_or_off == 'off'){
            var on_or_off = '<a href="'+URL+'GstPurchase/GstPurchase_Per/'+data[i].p_b_id+'---'+data[i].on_off_code+'" class="link_icon_sty"><i class="fa fa-toggle-off" style="margin-top: 3.4px;width:14%;margin-left: -5px;margin-bottom: 0px;border:1px solid #ededed;background-color: #f7f7f7;color: #900;"></i></a>';
          }else{
            var on_or_off = '<a href="'+URL+'GstPurchase/GstPurchase_Per/'+data[i].p_b_id+'---'+data[i].on_off_code+'" class="link_icon_sty"><i class="fa  fa-toggle-on" style="margin-top: 3.4px;width:14%;margin-left: -5px;margin-bottom: 0px;border:1px solid #ededed;background-color: #f7f7f7;color: rgba(37, 129, 19, 1);"></i></a>';
          }
          if(data[i].DelateValues == 0){
            var StyleRep = 'text-decoration:none;';
          }else{
            var StyleRep = 'text-decoration:line-through;color:red;';
          }

          if(eamil_v == 'admin@bheru.in'){
              $('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;'+StyleRep+'">'+data[i].company_name+'</td><td class="data_span" style="width:8%;'+StyleRep+'">'+data[i].date_+'</td><td class="data_span" style="width:8%;'+StyleRep+'">'+data[i].time_+'</td><td class="data_span" style="width:10%;'+StyleRep+'">'+data[i].bill_no+'</td><td class="data_span" style="width:10%;'+StyleRep+'">'+data[i].for_+'</td><td class="data_span" style="'+StyleRep+'">'+data[i].made_it+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a id="type_val" rel="'+data[i].p_b_id+'" class="link_icon_sty"><i class="fa fa-money" style="width:13.9%;margin-top: 3.4px;margin-bottom: 0px;background-color: #6B6B6B;margin-left: -1px;color: #fbfbfb;cursor: pointer;"></i></a><a href="'+URL+'GstPurchase/GstPurchase_Print/'+data[i].p_b_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: -5px;background-color: #0088cc;width:13.9%;color: #fbfbfb;"></i></a><a href="'+URL+'GstPurchase/GstPurchase_Edit/'+data[i].p_b_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:13.9%;margin-top: 3.4px;margin-left: -5px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'GstPurchase/GstPurchase_Delete/'+data[i].p_b_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:13.9%;margin-bottom: 0px;margin-left: -7px;background-color: #d84a38;color: #fbfbfb;"></i></a>'+on_or_off+'</td><td class="data_span" style="width:10%;"><a href="'+URL+'GstPurchase/GstPurchase_Sent_Email_And_Sms/'+data[i].p_b_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:100%;color: #fbfbfb;"></i></a></td></tr>');
          }else{
              $('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;'+StyleRep+'">'+data[i].company_name+'</td><td class="data_span" style="width:8%;'+StyleRep+'">'+data[i].date_+'</td><td class="data_span" style="width:8%;'+StyleRep+'">'+data[i].time_+'</td><td class="data_span" style="width:10%;'+StyleRep+'">'+data[i].bill_no+'</td><td class="data_span" style="width:10%;'+StyleRep+'">'+data[i].for_+'</td><td class="data_span" style="'+StyleRep+'">'+data[i].made_it+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'GstPurchase/GstPurchase_Print/'+data[i].p_b_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a><a href="'+URL+'GstPurchase/GstPurchase_Edit/'+data[i].p_b_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a></td></tr>');
          }
      }
      $(".holder").show();
      $("#legend2").show();
      
      $('#pagination').hide();
      $("div.holder").jPages({
          containerID: "Customer_Details_Data_Div_",
          perPage: 10,
          keyBrowse: true,
          scrollBrowse: false,
          animation: "flipInX",
              callback: function (pages,items) {
                  $("#legend1").html("Page " + pages.current + " of " + pages.count);
                  $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
              }
         });

    }else{
      $('#Customer_Details_Data_Div_').html('<b style="color:red;">Data Not Found..</b>');
      $(".holder").hide();
      $("#legend2").hide();
      
    }

    });
  }
    $(document).on('click','#type_val',function(){
      var id = $(this).attr('rel');
       $('#lb-back').fadeIn();
       $('.s-t-t').fadeIn();
       //$('#text_boxs_appends_div').html(id);
       if(id == '' || id == null){
        alert('Empty..? ');
        return false;
       }else{

          $.getJSON(URL+"GstPurchase/GstPurchase_Bill_Details/",{id:id},function (data) {

            $('#Customer_Details_Data_Div_Thead').html('');
            $('#Customer_Details_Data_Div_Tbody').html('');
            for (var i = 0; i < data.length; i++) {
                if(data[i].payment == 'CASH'){
                    $('#Customer_Details_Data_Div_Thead').html('<tr><td style="font-weight:bold;">Payment Type :-</td><td style="font-weight:bold;color:green;">'+data[i].payment+'</td></tr><tr><td class="main_span" style="font-weight:bold;font-size:12px;">Cash Amount</td><td class="main_span" style="font-weight:bold;font-size:12px;">Cash Given By Supplier</td><td class="main_span" style="font-weight:bold;font-size:12px;">Cash To Be Returned To Supplier</td><td class="main_span" style="font-weight:bold;font-size:12px;">Nett Amount</td></tr>');
                    $('#Customer_Details_Data_Div_Tbody').html('<tr><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].cash_amount+'</td><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].cash_given_by_supplier+'</td><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].cash_to_be_returned_to_supplier+'</td><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].nett_amount+'</td></tr>');
                }else if(data[i].payment == 'CREDIT'){
                    $('#Customer_Details_Data_Div_Thead').html('<tr><td style="font-weight:bold;">Payment Type :-</td><td style="font-weight:bold;color:green;">'+data[i].payment+'</td></tr><tr><td class="main_span" style="font-weight:bold;font-size:12px;">Credit Amount</td><td class="main_span" style="font-weight:bold;font-size:12px;">Nett Amount</td></tr>');
                    $('#Customer_Details_Data_Div_Tbody').html('<tr><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].credit_amount+'</td><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].nett_amount+'</td></tr>');
                }else if(data[i].payment == 'CHEQUE'){
                    $('#Customer_Details_Data_Div_Thead').html('<tr><td style="font-weight:bold;">Payment Type :-</td><td style="font-weight:bold;color:green;">'+data[i].payment+'</td></tr><tr><td class="main_span" style="font-weight:bold;font-size:12px;">Chq Date</td><td class="main_span" style="font-weight:bold;font-size:12px;">Chq No.</td><td class="main_span" style="font-weight:bold;font-size:12px;">Bank</td><td class="main_span" style="font-weight:bold;font-size:12px;">Cheque Amount</td><td class="main_span" style="font-weight:bold;font-size:12px;">Nett Amount</td></tr>');
                    $('#Customer_Details_Data_Div_Tbody').html('<tr><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].chq_date+'</td><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].chq_no+'</td><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].bank+'</td><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].cheque_amount+'</td><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].nett_amount+'</td></tr>');
                }else if(data[i].payment == 'NEFT'){
                    $('#Customer_Details_Data_Div_Thead').html('<tr><td style="font-weight:bold;">Payment Type :-</td><td style="font-weight:bold;color:green;">'+data[i].payment+'</td></tr><tr><td class="main_span" style="font-weight:bold;font-size:12px;">Part Payment</td><td class="main_span" style="font-weight:bold;font-size:12px;">Full Payment</td><td class="main_span" style="font-weight:bold;font-size:12px;">Advance</td><td class="main_span" style="font-weight:bold;font-size:12px;">Nett Amount</td></tr>');
                    $('#Customer_Details_Data_Div_Tbody').html('<tr><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].part_payment+'</td><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].full_payment+'</td><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].advance+'</td><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].nett_amount+'</td></tr>');
                }else{
                    $('#Customer_Details_Data_Div_Thead').html('<tr><td style="font-weight:bold;">Payment Type :-</td><td style="font-weight:bold;color:green;">'+data[i].payment+'</td></tr><tr><td class="main_span" style="font-weight:bold;font-size:12px;">Part Payment</td><td class="main_span" style="font-weight:bold;font-size:12px;">Full Payment</td><td class="main_span" style="font-weight:bold;font-size:12px;">Advance</td><td class="main_span" style="font-weight:bold;font-size:12px;">Nett Amount</td></tr>');
                    $('#Customer_Details_Data_Div_Tbody').html('<tr><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].part_payment+'</td><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].full_payment+'</td><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].advance+'</td><td class="data_span" style="font-weight:bold;border-left: 1px solid #c3c5ce;">'+data[i].nett_amount+'</td></tr>');
                }
            }

          });
       }
    });
    $(document).on('click','#lb-back',function(){
        $('#lb-back').fadeOut();
        $('.s-t-t').fadeOut();
    });
  });
function fetch_all_data (page,id) {
  var eamil_v = $('#eamil_v').val();
  
  $('#Customer_Details_Data_Div_').html('');
  $('#Customer_Details_Data_Div_').html('<span>Loading Please Wait</span>');  

  $.getJSON(URL+"GstPurchase/GstPurchase_Details/",{page:page,id:id},function (data) {

    $('#Customer_Details_Data_Div_').html('');
    for (var i = 0; i < data.length; i++) {
       if(data[i].on_or_off == 'off'){
          var on_or_off = '<a href="'+URL+'GstPurchase/GstPurchase_Per/'+data[i].p_b_id+'---'+data[i].on_off_code+'" class="link_icon_sty"><i class="fa fa-toggle-off" style="margin-top: 3.4px;width:14%;margin-left: -5px;margin-bottom: 0px;border:1px solid #ededed;background-color: #f7f7f7;color: #900;"></i></a>';
        }else{
          var on_or_off = '<a href="'+URL+'GstPurchase/GstPurchase_Per/'+data[i].p_b_id+'---'+data[i].on_off_code+'" class="link_icon_sty"><i class="fa  fa-toggle-on" style="margin-top: 3.4px;width:14%;margin-left: -5px;margin-bottom: 0px;border:1px solid #ededed;background-color: #f7f7f7;color: rgba(37, 129, 19, 1);"></i></a>';
        }
        if(data[i].DelateValues == 0){
          var StyleRep = 'text-decoration:none;';
        }else{
          var StyleRep = 'text-decoration:line-through;color:red;';
        }

        if(eamil_v == 'admin@bheru.in'){
            $('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;'+StyleRep+'">'+data[i].company_name+'</td><td class="data_span" style="width:8%;'+StyleRep+'">'+data[i].date_+'</td><td class="data_span" style="width:8%;'+StyleRep+'">'+data[i].time_+'</td><td class="data_span" style="width:10%;'+StyleRep+'">'+data[i].bill_no+'</td><td class="data_span" style="width:10%;'+StyleRep+'">'+data[i].for_+'</td><td class="data_span" style="'+StyleRep+'">'+data[i].made_it+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a id="type_val" rel="'+data[i].p_b_id+'" class="link_icon_sty"><i class="fa fa-money" style="width:13.9%;margin-top: 3.4px;margin-bottom: 0px;background-color: #6B6B6B;margin-left: -1px;color: #fbfbfb;cursor: pointer;"></i></a><a href="'+URL+'GstPurchase/GstPurchase_Print/'+data[i].p_b_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: -5px;background-color: #0088cc;width:13.9%;color: #fbfbfb;"></i></a><a href="'+URL+'GstPurchase/GstPurchase_Edit/'+data[i].p_b_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:13.9%;margin-top: 3.4px;margin-left: -5px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a> <a href="'+URL+'GstPurchase/GstPurchase_Delete/'+data[i].p_b_id+'" class="link_icon_sty"><i class="fa fa-trash-o" style="margin-top: 3.4px;width:13.9%;margin-bottom: 0px;margin-left: -7px;background-color: #d84a38;color: #fbfbfb;"></i></a>'+on_or_off+'</td><td class="data_span" style="width:10%;"><a href="'+URL+'GstPurchase/GstPurchase_Sent_Email_And_Sms/'+data[i].p_b_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:100%;color: #fbfbfb;"></i></a></td></tr>');
        }else{
            $('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;'+StyleRep+'">'+data[i].company_name+'</td><td class="data_span" style="width:8%;'+StyleRep+'">'+data[i].date_+'</td><td class="data_span" style="width:8%;'+StyleRep+'">'+data[i].time_+'</td><td class="data_span" style="width:10%;'+StyleRep+'">'+data[i].bill_no+'</td><td class="data_span" style="width:10%;'+StyleRep+'">'+data[i].for_+'</td><td class="data_span" style="'+StyleRep+'">'+data[i].made_it+'</td><td class="data_span" style="padding-top:0px;width:8%;"><a href="'+URL+'GstPurchase/GstPurchase_Print/'+data[i].p_b_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:14%;color: #fbfbfb;"></i></a><a href="'+URL+'GstPurchase/GstPurchase_Edit/'+data[i].p_b_id+'" class="link_icon_sty"><i class="fa fa-wrench" style="width:14%;margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;color: #fbfbfb;"></i></a></td></tr>');
        }

      
    }

    pagination_buttons(data[0].lastpage,page);
    
  });
}

fetch_all_data(1,'');

function pagination_buttons (lastpage_id,page) {

  var pn=page; var lastPage = lastpage_id

  if(pn < 1) { pn = 1; } else if(pn > lastPage) { pn = lastPage; }
   
  var centerPages = ""; var sub1 = pn - 1; var sub2 = pn - 2; var add1 = pn + 1; var add2 = pn + 2;

  if (pn == 1) {

    centerPages += '<span onclick=pagination('+pn+') class="pagination_active">'+pn+'</span>';
    centerPages += '<span onclick=pagination('+add1+')>'+add1+'</span>';
  }
  else if (pn == lastPage) {
    centerPages += '<span onclick=pagination('+sub1+')>'+sub1+'</span>';
    centerPages += '<span onclick=pagination('+pn+') class="pagination_active">'+pn+'</span>';
  }
  else if (pn > 2 && pn < (lastPage - 1)) {
    centerPages += '<span onclick=pagination('+sub2+')>'+sub2+'</span>';
    centerPages += '<span onclick=pagination('+sub1+')>'+sub1+'</span>';
    centerPages += '<span onclick=pagination('+pn+') class="pagination_active">'+pn+'</span>';
    centerPages += '<span onclick=pagination('+add1+')>'+add1+'</span>';
    centerPages += '<span onclick=pagination('+add2+')>'+add2+'</span>';
  }
  else if (pn > 1 && pn < lastPage) {
    centerPages += '<span onclick=pagination('+sub1+')>'+sub1+'</span>';
    centerPages += '<span onclick=pagination('+pn+') class="pagination_active">'+pn+'</span>';
    centerPages += '<span onclick=pagination('+add1+')>'+add1+'</span>';
  }

  var paginationDisplay = "";

  if (lastPage != "1") {

    if (pn != 1) {

      previous = pn - 1;
      paginationDisplay +=  '<span onclick=pagination(1) class="p_back" style="border-right:1px solid #CCCCCC;"><img src="public/images/first.gif" /></span>';
      paginationDisplay +=  '<span onclick=pagination('+previous+') class="p_back" style="border-right:1px solid #CCCCCC;"><img src="public/images/back.gif" /></span>';
    }

    paginationDisplay += centerPages ;

    if (pn != lastPage) {

      nextPage = pn + 1;
      paginationDisplay +=  '<span onclick=pagination('+lastPage+') class="p_next"><img src="public/images/last.gif" /></span>';
      paginationDisplay +=  '<span onclick=pagination('+nextPage+') class="p_next"><img src="public/images/next.gif" /></span>';
    }
  }


  $('#pagination').html(paginationDisplay);
  
}

function pagination (page) {
  fetch_all_data(page,'');
}


</script>