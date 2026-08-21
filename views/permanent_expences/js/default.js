$(function() {
  /*$('#part_number').autocomplete({
        source: URL+"Quotation_Entry/Get_Item_Info/",
        minLength: 1,
        focus: function(event, ui) {
          $('#part_number').val(ui.item.item_name);
          $('#Description').val(ui.item.description);
          $('#Unit_Price').val(ui.item.price_);
          $('#Qty').val('1');
          $('#Total_Price').val(ui.item.price_);
        }

      });*/
$("#bank").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
$(document).on('change','#payment',function(){
var payment=$("#payment").val();
if(payment=='ime')
{
$("#payment_values").html('<label>IME No<font color="red">*</font> </label> <input type="text" name="ime_no" required><label>Bank <font color="red">*</font> </label> <input type="text" name="bank" id="bank" required><label>Branch <font color="red">*</font> </label> <input type="text" name="branch" required>');
 $("#bank").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
}
else if(payment=='cheque')
{
$("#payment_values").html('<label>Cheque No <font color="red">*</font> </label> <input type="text" name="cheque_no" required><label>Cheque Date <font color="red">*</font> </label> <input type="date" name="cheque_date" required><br/><label>Bank <font color="red">*</font> </label> <input type="text" name="bank" id="bank" required><label>Branch <font color="red">*</font> </label> <input type="text" name="branch" required>');
$("#bank").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });

}else if(payment=='cash')
{
$("#payment_values").html('');
}else if(payment=='neft')
{
$("#payment_values").html('<label>UTI No<font color="red">*</font> </label> <input type="text" name="uti_no" required><label>Bank <font color="red">*</font> </label> <input type="text" name="bank" id="bank" required><label>Branch <font color="red">*</font> </label> <input type="text" name="branch" required>');
$("#bank").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
}else if(payment=='debitcard')
{
$("#payment_values").html('<label>Debitcard No<font color="red">*</font> </label> <input type="text" name="debitcard_no" required><label>Bank <font color="red">*</font> </label> <input type="text" name="bank" id="bank" required><label>Branch <font color="red">*</font> </label> <input type="text" name="branch" required>');
$("#bank").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
}else if(payment=='creditcard')
{
$("#payment_values").html('<label>Creditcard No<font color="red">*</font> </label> <input type="text" name="creditcard_no" required><label>Bank <font color="red">*</font> </label> <input type="text" name="bank" id="bank" required><label>Branch <font color="red">*</font> </label> <input type="text" name="branch" required>');
$("#bank").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
}
});
  $(document).on('click','a#get_data',function(){
    var c_d_id = $('#c_d_id').val();
    if(c_d_id == '' || c_d_id == null){
      alert('Company Name Should Not Be Empty..?');
      return false;
    }else{
      $('#_data_customer_dis').html('');
      $.getJSON(URL+"Quotation_Entry/Customer_Details_Get_Unit_Wise?c_d_id="+c_d_id,function (data) {
         $.each(data, function(i, item) {
          if(data[i].units == 0){
             $('span#Email').html('can see left side..');
             $('span#Mobile_Number').val('can see left side..');
            $('#_data_customer_dis').append('<div class="data_span" id="all_data_'+data[i].c_d_id+'" style="cursor: pointer;"></div>');
            if(data[i].count_val == 0){
              $('#all_data_'+data[i].c_d_id).html('<label style="width:100%;padding:0px;"><div><input checked name="Customer_Details_[]" checked="checked" id="check_show_'+data[i].c_d_id+'" type="checkbox">'+data[i].email+' ('+data[i].mobile_number+')</div></label>');
              $('#check_show_'+data[i].c_d_id).val('no---'+data[i].c_d_id+'---'+data[i].email+'---'+data[i].mobile_number);
            }else if(data[i].count_val == 1){
              $('#all_data_'+data[i].c_d_id).html('<label style="width:100%;padding:0px;"><div><input checked name="Customer_Details_[]" checked="checked" id="check_show_'+data[i].c_d_id+'" type="checkbox">'+data[i].email+' ('+data[i].mobile_number+')</div></label>');
              $('#check_show_'+data[i].c_d_id).val('no---'+data[i].c_d_id+'---'+data[i].email+'---'+data[i].mobile_number);
            }else{
                $('span#Email').html('can see left side..');
              $('span#Mobile_Number').val('can see left side..');  
              var email_ = data[i].email.split('____||||');
              var mobile_ = data[i].mobile_number.split('____||||');
              for(var e = 0; e < email_.length; e++){
                 $('#all_data_'+data[i].c_d_id).append('<label style="width:100%;padding:0px;"><div><input type="checkbox" checked="checked" name="Customer_Details_[]" value="no---'+data[i].c_d_id+'---'+email_[e]+'---'+mobile_[e]+'" ><span class="'+data[i].c_d_id+e+'">'+email_[e]+' ('+mobile_[e]+')</span></div></label>');
              }

              /*$('#mobile_show_'+data[i].c_d_id).html('');
              for(var m = 0; m < mobile_.length; m++){
                $('#mobile_show_'+data[i].c_d_id).append('<span id="span_'+data[i].c_d_id+'" class="mobile_span_'+data[i].c_d_id+m+'"">'+mobile_[m]+'<input type="hidden" class="'+data[i].c_d_id+'" id="sel_'+data[i].c_d_id+m+'" value="'+mobile_[m]+'"></span>');
                $('span.mobile_span_'+data[i].c_d_id+'0').slideDown();
              }*/

              
            }
          }else{
             $('#Email').html('can see left side..');
             $('#Mobile_Number').val('can see left side..');
            $('#_data_customer_dis').append('<div id="units_show_'+data[i].c_d_id+'" style="height:575px;display:inline-block;overflow-x: hidden;">Loding..</div>');        
            
            var units_ = data[i].units.split('----');
            var units_ids_ = data[i].units_ids.split('----');
            $('#units_show_'+data[i].c_d_id).html('<label>Click Units : </label><br/><span id="select_units_'+data[i].c_d_id+'"></span>');
            for(var u = 0; u < units_.length; u++){
                $('#select_units_'+data[i].c_d_id).append('<a class="'+units_ids_[u]+'" style="width: 90%;display: inline-block;border: 1px solid #ccc;cursor: pointer;padding: 0.5% 0.5% 0.5% 1.5%;margin-bottom: 2px;" id="select_units_link" rel="'+data[i].c_d_id+'||||'+units_[u]+'||||'+units_ids_[u]+'"><i class="fa fa-minus-square-o"></i> '+units_[u]+'</a><div id="email_show_'+data[i].c_d_id+units_ids_[u]+'" style="width:90%;display:inline-block;">'+data[i].email+'</div>');
            }

            $(document).on('click','a#select_units_link', function(){
              var select_ = $(this).attr('rel');
              var class_ = $(this).attr('class');

              $.getJSON(URL+"Customer_Add/Customer_Units_Emails_Get?value="+select_,function (data_) {

                for (var n = 0; n < data_.length; n++) {
                  if(data_[n].count_val == 1){
                      $('#email_show_'+data_[n].c_d_id+data_[n]._val_id).html('<div id="select_email_'+data_[n].c_d_id+'"><label style="width: 100%;"><input name="Customer_Details_[]" type="checkbox" value="unit---'+data_[n]._val_id+'---'+data_[n].email+'---'+data_[n].mobile_number+'">'+data_[n].email+' ('+data_[n].mobile_number+')</label></div>');                     
                      //$('#mobile_show_'+data_[n].c_d_id+data_[n]._val_id).html('<span id="span_'+data_[n].c_d_id+'" class="mobile_span_'+data_[n].c_d_id+'">'+data_[n].mobile_number+'<input type="hidden" class="'+data_[n].c_d_id+'" id="sel_'+data_[n].c_d_id+'" value="'+data_[n].mobile_number+'"></span>');
                  }else{

                      var email_ = data_[n].email.split('____||||');
                      var mobile_ = data_[n].mobile_number.split('____||||');
                      $('#email_show_'+data_[n].c_d_id+data_[n]._val_id).html('<div id="select_email_'+data_[n].c_d_id+'" style="width: 488px;height: 220px;border: 1px solid rgb(226, 226, 226);overflow-x: hidden;"></div>');
                      for(var e = 0; e < email_.length; e++){
                        $('#select_email_'+data_[n].c_d_id).append('<label style="width: 100%;line-height: 10px;padding: 0px;"><input name="Customer_Details_[]" value="unit---'+data_[n]._val_id+'---'+email_[e]+'---'+mobile_[e]+'" type="checkbox">'+email_[e]+' ('+mobile_[e]+')</label>');
                      }

                      $(document).on('change','#select_email_'+data_[n].c_d_id+'',function(){
                        var select_ = $(this).val();
                        var select_input = $('input#sel_'+select_).val();
                        var hide_span = $('input#sel_'+select_).attr('class');
                        $('span#span_'+hide_span).hide();
                        $('span.mobile_span_'+select_).show();
                      });
                    }

                  }


              });
            });

          }
          
          $('#Customer_Name').val(data[i].customer_name);
          
          $('#Person_Name').val(data[i].customer_name);
          $('#Company_Name').val(data[i].company_name);

          $('#Department_Name').val(data[i].department_name);
          $('#c_d_id').val(data[i].c_d_id);
          $('#TIN_Number').val(data[i].tin_number);
          $('#CST_Number').val(data[i].cst_number);
          $('#Pin_Code').val(data[i].pin_code);
          $('#Ref_No').val(data[i].ref_no);
          $('#Address').val(data[i].address);
          $('#Company_Code').val(data[i].customer_code);
          $('#ECC_Number').val(data[i].ecc_number);
          $('#Area_Location').val(data[i].area_location);
          $('#Fax').val(data[i].fax);
          $('#Email').val(data[i].email);
          $('#Landline_Number').val(data[i].landline_number);
          $('span#Country_Span').html('<select id="Country" name="Country"><option value="'+data[i].country+'">'+data[i].country+'</option></select>');
          $('span#State_Span').html('<select id="State" name="State"><option>'+data[i].state+'</option></select>');
          

          $('span#City_Span').html('<select id="City" name="City"><option>'+data[i].city+'</option></select>');
          $('#tb_data').html('<table id="data_border" style="border-collapse: collapse"><thead><tr><td class="main_span" style="text-align:left;font-weight:bold;width:25%;">Company Name</td><td class="data_span" style="width:70%;"><span id="Company_Name">'+data[i].company_name+'</span></td></tr><tr><td class="main_span" style="text-align:left;font-weight:bold;width:25%;">Customer Name</td><td class="data_span" style="width:70%;"><span id="Customer_Name">'+data[i].customer_name+'</span></td></tr><tr><td class="main_span" style="text-align:left;font-weight:bold;width:25%;">TIN Number</td><td class="data_span" style="width:70%;"><span id="TIN_Number">'+data[i].tin_number+'</span></td></tr><tr><td class="main_span" style="text-align:left;font-weight:bold;width:25%;">CST Number</td><td class="data_span" style="width:70%;"><span id="CST_Number">'+data[i].cst_number+'</span></td></tr><tr><td class="main_span" style="text-align:left;font-weight:bold;width:25%;">Department Name</td><td class="data_span" style="width:70%;"><span id="Department_Name">'+data[i].department_name+'</span></td></tr><tr><td class="main_span" style="text-align:left;font-weight:bold;width:25%;">Ref. No.</td><td class="data_span" style="width:70%;"><span id="Ref_No">'+data[i].ref_no+'</span></td></tr><tr><td class="main_span" style="text-align:left;font-weight:bold;width:25%;">Address</td><td class="data_span" style="width:70%;"><span id="Address">'+data[i].address+'</span></td></tr><tr><td class="main_span" style="text-align:left;font-weight:bold;width:25%;">Company Code</td><td class="data_span" style="width:70%;"><span id="Company_Code">'+data[i].customer_code+'</span></td></tr><tr>\
              <td class="main_span" style="text-align:left;font-weight:bold;width:25%;">ECC Number</td><td class="data_span" style="width:70%;"><span id="ECC_Number">'+data[i].ecc_number+'</span></td></tr><tr><td class="main_span" style="text-align:left;font-weight:bold;width:25%;">Area / Location</td><td class="data_span" style="width:70%;"><span id="Area_Location">'+data[i].area_location+'</span></td></tr><tr><td class="main_span" style="text-align:left;font-weight:bold;width:25%;">Mobile Number</td>\
              <td class="data_span" style="width:70%;"><span id="Mobile_Number"></span></td></tr><tr><td class="main_span" style="text-align:left;font-weight:bold;width:25%;">Landline Number</td><td class="data_span" style="width:70%;"><span id="Landline_Number">'+data[i].landline_number+'</span></td></tr><tr><td class="main_span" style="text-align:left;font-weight:bold;width:25%;">Pin Code</td>\
              <td class="data_span" style="width:70%;"><span id="Pin_Code">'+data[i].pin_code+'</span></td></tr><tr><td class="main_span" style="text-align:left;font-weight:bold;width:25%;">Landmark</td><td class="data_span" style="width:70%;"><span id="Landmark"></span></td></tr><tr><td class="main_span" style="text-align:left;font-weight:bold;width:25%;">Fax</td><td class="data_span" style="width:70%;"><span id="Fax">'+data[i].fax+'</span></td></tr><tr>\
              <td class="main_span" style="text-align:left;font-weight:bold;width:25%;">Email</td><td class="data_span" style="width:70%;"><span id="Email"></span></td></tr><tr><td class="main_span" style="text-align:left;font-weight:bold;width:25%;">Country</td><td class="data_span" style="width:70%;"><span id="Country_Span_">'+data[i].country+'</span></td></tr><tr><td class="main_span" style="text-align:left;font-weight:bold;width:25%;">State</td><td class="data_span" style="width:70%;"><span id="State_Span_">'+data[i].state+'</span></td>\
            </tr><tr><td class="main_span" style="text-align:left;font-weight:bold;width:25%;">City</td>\
              <td class="data_span" style="width:70%;"><span id="City_Span_">'+data[i].city+'</span></td>\
            </tr>\
          </thead>\
        </table>');

          });
      });
    }

  });

	$("#Name_Mobile").autocomplete({
        source: URL+"Quotation_Entry/Get_Customer/",
        minLength: 1,
       
        focus: function(event, ui) {
          $('#Customer_Name').val(ui.item.customer_name);
          $('#Person_Name').val(ui.item.customer_name);
          $('#Company_Name').val(ui.item.company_name);
          $('#Department_Name').val(ui.item.department_name);
          $('#c_d_id').val(ui.item.c_d_id);
          $('#TIN_Number').val(ui.item.tin_number);
          $('#CST_Number').val(ui.item.cst_number);
          $('#Pin_Code').val(ui.item.pin_code);
          $('#Ref_No').val(ui.item.ref_no);
          $('#Address').val(ui.item.address);
          $('#Company_Code').val(ui.item.customer_code);
          $('#ECC_Number').val(ui.item.ecc_number);
          $('#Area_Location').val(ui.item.area_location);
          $('#Fax').val(ui.item.fax);
          $('#Email').val(ui.item.email);
          $('#Mobile_Number').val(ui.item.mobile_number);
          $('#Landline_Number').val(ui.item.landline_number);
          $('#Country_Span').html('<select id="Country" name="Country"><option value="'+ui.item.country+'">'+ui.item.country+'</option></select>');
          $('#State_Span').html('<select id="State" name="State"><option>'+ui.item.state+'</option></select>');
          $('#City_Span').html('<select id="City" name="City"><option>'+ui.item.city+'</option></select>');
          
          //Sales_Tax
          if(ui.item.state == 'TamilNadu'){
            $('#Sales_Tax').val('0');
          }else if(ui.item.state == 'Tamil Nadu'){
            $('#Sales_Tax').val('0');
          }else{
            $('#Sales_Tax').val('0');
          }
        }

      });


	$("#Item_Search").autocomplete({
        source: "Get_Items/",
        minLength: 1,
       
        focus: function(event, ui) {
        	$('#part_number').val(ui.item.item_name);
        	$('#Description').val(ui.item.item_description);
        	$('#Unit_Price').val(ui.item.item_price);
        	$('#item_id').val(ui.item.i_id);
          $('#Qty').val('');
          $('#Del_Period').val('');
          $('#Total_Price').val('');
        }

      });
	
	$('#Qty').keyup(function(){
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
        if(numberRegex.test(str)) {
            var qty_val = $(this).val();
            var rate_val = $('#Unit_Price').val();
            var all = qty_val*rate_val;
            $('#Total_Price').val(all+'.00');
        }else{
            alert('not number...');
            return false;
        }
  });

  $('#Unit_Price').keyup(function(){
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
        if(numberRegex.test(str)) {
            var qty_val = $('#Qty').val();
            var rate_val = $(this).val();
            var all = qty_val*rate_val;
            $('#Total_Price').val(all+'.00');
        }else{
            alert('not number...');
            return false;
        }
       
  });
  $('#dis').keyup(function(){
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
          if(str == '' || str == null){
              $('#With_Price').val('0');
              $('#Dis_Price').val('0');
           }else if(numberRegex.test(str)) {
           var Qty = $('#Qty').val();
           var Unit_Price = $('#Unit_Price').val();
           if(Unit_Price == '' || Unit_Price == null){
              alert('Unit Price Can Not Be Empty..?')
              return false;
           }else if(Qty == '' || Qty == null){
              alert('Qty Can Not Be Empty..?');
              return false;
           }else if(str == '0'){
             $('#With_Price').val('0');
             $('#Dis_Price').val('0');
           }else{
              var Total_Price = $('#Total_Price').val();
             
              var Total_Price = $("#Total_Price").val();
              var Dis_Price = (str / 100) * Total_Price;
              var With_Price = Total_Price-Dis_Price;
            /* 
             $('#Total_Price').val(all_unit_amount+all_with_dis);*/
             $('#Dis_Price').val(Dis_Price.toFixed(2));
             $('#With_Price').val(With_Price);
             //$('#With_Dis').val(all_unit_amount);
           }
        }else{
            //$('#Total_Price').val('');
            alert('not number...');
            return false;
        }
  });
  $('input#dis_edit').keyup(function(){
     var A_I_M_Id = $(this).attr('class').split('---');
     
     var qty_ = $('#qty_'+A_I_M_Id[0]).val();
     var rate_ = $('#rate_'+A_I_M_Id[0]).val();
     $('a.'+A_I_M_Id[0]).css('display','inline-block');
     //dis_price_edit_
     //with_dis_edit_
     if($(this).val() == '0'){
        $('#dis_price_edit_'+A_I_M_Id[1]).val('0');
        $('#with_dis_edit_'+A_I_M_Id[1]).val('0');
        $('a.'+A_I_M_Id[0]).css('display','none');
     }else if($(this).val() == ''){
        $('#dis_price_edit_'+A_I_M_Id[1]).val('0');
        $('#with_dis_edit_'+A_I_M_Id[1]).val('0');
        $('a.'+A_I_M_Id[0]).css('display','none');
     }else{
        
        var Total_Price = $("#total_"+A_I_M_Id[0]).val();
        var Dis_Price = ($(this).val() / 100) * Total_Price;
        var With_Price = Total_Price-Dis_Price;
        $('#dis_price_edit_'+A_I_M_Id[1]).val(Dis_Price.toFixed(2));
        $('#with_dis_edit_'+A_I_M_Id[1]).val(With_Price.toFixed(2));
       
     }
  });


  $('span#qty_input input').keyup(function(){
     var A_I_M_Id = $(this).attr('class').split('---');

     $('a.'+A_I_M_Id[0]).css('display','inline-block');

     var qty_ = $('#qty_'+A_I_M_Id[0]).val();
     var rate_ = $('#rate_'+A_I_M_Id[0]).val();
     
     var all = qty_*rate_;
     $("#total_"+A_I_M_Id[0]).val(all);
     //dis_price_edit_
     //with_dis_edit_
     if($('.dis_edit .'+$(this).attr('class')).val() == '0'){
        $('#dis_price_edit_'+A_I_M_Id[1]).val('0');
        $('#with_dis_edit_'+A_I_M_Id[1]).val('0');
        
        
     }else if($('.dis_edit .'+$(this).attr('class')).val() == ''){
        $('#dis_price_edit_'+A_I_M_Id[1]).val('0');
        $('#with_dis_edit_'+A_I_M_Id[1]).val('0');
        
        
     }else{
      

        var Total_Price = $("#total_"+A_I_M_Id[0]).val();
        var Dis_Price = ($('.dis_edit .'+$(this).attr('class')).val() / 100) * Total_Price;
        var With_Price = Total_Price-Dis_Price;
        $('#dis_price_edit_'+A_I_M_Id[1]).val(Dis_Price.toFixed(2));
        $('#with_dis_edit_'+A_I_M_Id[1]).val(With_Price.toFixed(2));
       
     }
  });

  $('span#rate_input input').keyup(function(){
     var A_I_M_Id = $(this).attr('class').split('---');


     var qty_ = $('#qty_'+A_I_M_Id[0]).val();
     var rate_ = $('#rate_'+A_I_M_Id[0]).val();
     
     var all = qty_*rate_;
     $("#total_"+A_I_M_Id[0]).val(all);
     $('a.'+A_I_M_Id[0]).css('display','inline-block');
     //dis_price_edit_
     //with_dis_edit_
     if($('.dis_edit .'+$(this).attr('class')).val() == '0'){
        $('#dis_price_edit_'+A_I_M_Id[1]).val('0');
        $('#with_dis_edit_'+A_I_M_Id[1]).val('0');
       
        
     }else if($('.dis_edit .'+$(this).attr('class')).val() == ''){
        $('#dis_price_edit_'+A_I_M_Id[1]).val('0');
        $('#with_dis_edit_'+A_I_M_Id[1]).val('0');
       
        
     }else{
      

        var Total_Price = $("#total_"+A_I_M_Id[0]).val();
        var Dis_Price = ($('.dis_edit .'+$(this).attr('class')).val() / 100) * Total_Price;
        var With_Price = Total_Price-Dis_Price;
        $('#dis_price_edit_'+A_I_M_Id[1]).val(Dis_Price.toFixed(2));
        $('#with_dis_edit_'+A_I_M_Id[1]).val(With_Price.toFixed(2));
       
     }
  });


    count = 1;
      $('#add').click(function(){
      		
      		  //var cc = count++;
            
            //var item_name    = document.getElementById('part_number').value.split('#').join('_yash_').split('+').join('_plus_').split('&').join('_and_').split('%').join('_percentage_');
           var item_name    = document.getElementById('part_number').value;
            var qty          = document.getElementById('Qty').value;
       
           // var Description  = document.getElementById('Description').value.split('#').join('_yash_').split('+').join('_plus_').split('&').join('_and_').split('%').join('_percentage_');

var Description  = document.getElementById('Description').value;

var count=document.getElementById('count').value;
for(var j=1;j<=count;j++)
{
  if($("#Description_"+j).length>0 && $("#Description_"+j).val()=='' )
  {
alert('description can not be empty');
return false;
  }
  if($("#exp_"+j).length>0 && $("#exp_"+j).val()=='' )
  {
alert('value can not be empty');
return false;
  }
if($("#name_"+j).length>0 && $("#name_"+j).val()=='' )
  {
alert('name can not be empty');
return false;
  }


}
         
            count++;
        if(item_name == '' || item_name == null){
          alert('Name Can Not Be Empty..?');
          return false;
        }else if(Description == '' || Description == null){
          alert('Description Can Not Be Empty..?');
          return false;
        }else if(qty == '' || qty == null){
          alert('Qty Can Not Be Empty..?');
          return false;
        }
        else{
      		$('#data_save_ajax').slideDown();
      		$('.q_yab').css('margin-top','20px');
      	

      	//	c_v =  $("div.data_align_span").length+1;
      	   var data_align_span   = '<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_'+count+'"><span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;" id="s_n">'+count+'</span><span style="float:left;display:block;width:230px;"><input type="hidden" name="name[]" value="'+item_name+'">'+item_name.substr(0, 34)+'</span><span style="float:left;display:block;width:190px;"><input type="hidden" name="des[]" value="'+Description+'">'+Description.substr(0, 34)+'</span><span id="qty_" style="float:left;display:block;width:45px;"><input type="hidden" name="exp[]" value="'+qty+'">'+qty+'</span><span style="float:left;display:block;width:45px;"><a id="Delete_Item" rel="'+count+'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;"><i class="fa fa-trash-o delete"></i></a></span></div><br/>';
         // alert(data_align_span);
    
           $("#count").val(count);
                $('#data_save_ajax div#sub').append(data_align_span);
if($('#nett_amount').val()=='')
{
$('#nett_amount').val(0);
}
                $('#nett_amount').val(parseFloat($('#nett_amount').val())+parseFloat(qty));
                /*var values = 'name='+item_name+'&qty='+qty+'&&Description='+Description+'&Del_Period='+Del_Period+'&total='+total+'&rad_code='+rad_code+'&dis='+dis+'&Dis_Price='+Dis_price+'&With_Dis='+With_Price;
                
                items_data_send_to_db(values);*/
                $('#part_number').val('');
            
                $('#Qty').val('');
               
                $('#Description').val('');
            

               /*var sum = 0;
                $("span#all_neet_price_").each(function(){
                    value = $(this).text();
                    value = parseFloat(value);
                    sum += value;
                });*/
               //$('#nett_amount').val(sum);
               
        }
    	
      });
  
    $(document).on('click','#Save_Items',function(){
      var item_code = $(this).attr('rel').split('---');
      var r = confirm("Are You Sure You Want To Update This Row!");
      if (r == true) {
        var Item_Main_Id = item_code[0];
        var Item_Id = item_code[1];
        var Item_Name = $('#item_name_'+item_code[1]).val().split('#').join('_yash_').split('+').join('_plus_').split('&').join('_and_').split('%').join('_percentage_');
        
        var Qty = $('#qty_'+item_code[1]).val()
        var Rate = $('#rate_'+item_code[1]).val();
        var Description = $('#description_'+item_code[1]).val().split('#').join('_yash_').split('+').join('_plus_').split('&').join('_and_').split('%').join('_percentage_');
        var Del_Period = $('#Del_Period_'+item_code[1]).val();
        var Total = $('#total_'+item_code[1]).val();
        var Rad_Code = item_code[2];
        var Dis = $('.dis_edit .'+item_code[1]+'---'+item_code[0]).val();
        var Dis_price = $('#dis_price_edit_'+item_code[0]).val();
        var With_Price = $('#with_dis_edit_'+item_code[0]).val();
        
        var values = 'item_id='+Item_Id+'&item_name='+Item_Name+'&qty='+Qty+'&rate='+Rate+'&description='+Description+'&del_period='+Del_Period+'&total='+Total+'&rad_code='+Rad_Code+'&dis='+Dis+'&dis_price='+Dis_price+'&with_dis='+With_Price+'&Item_Main_Id='+Item_Main_Id;
        items_data_update_to_db(values);
      }else{
        return false;   
      }
    });

		$(document).on('click','div.data_align_span a#Delete_Item',function(){
			var id = $(this).attr('rel');
			var r = confirm("Are you sure you want to delete!");
			if (r == true) {
        c_v =  $("input#add_item_id").length;
        var id_val = id.split('---');
        $('#data_align_span_'+id_val[0]).remove();
        //s_n
        count_sn = 1;
        $("span#s_n").each(function(){
          var c_val = count_sn++;
          $(this).text(c_val);
        });
        var sum = 0;
        $("span.total_").each(function(){
            value = $(this).text();
            value = parseFloat(value) || 0;
            sum += value;
        });
       $('#nett_amount').val(sum+'.00');
        if(c_v == 1){
          location.reload();
        }
				//item_delete_(id);
			} else {
			    return false;
			}

		});

	$('#Add_Fildes').click(function(){
    $('#text_boxs_appends_div').html('');
    var How_Many_Members = $('#How_Many_Members').val();
    var all = +How_Many_Members+ +1;
    for (var i = 1; i < all; i++) {
      $('#text_boxs_appends_div').append('<div style="width:500px;float:left;" class="emai_'+i+'"><label>Email '+i+'</label><input type="text" id="append_emails_" class="'+i+'"> <a class="can_sty" rel="'+i+'">X</a></div><div class="ui-widget" id="data_display_'+i+'"></div>');
    }
  });
  
  $(document).on('click','a.can_sty',function(){
   var ids = $(this).attr('rel');
    $('div.emai_'+ids).remove();
  });
  $(document).on('click','#Cancel_email_form',function(){
       $('#lb-back').fadeOut();
       $('.s-t-t').fadeOut();
  });
  
  $(document).on('click','a#Add_Emails',function(){
       $('#lb-back').fadeIn();
       $('.s-t-t').fadeIn();
  });

  $(document).on('click','a#save_email_data_',function(){
     var rand_code = $('#rad_code').val();
     var r = confirm("Are you sure you want to save!");
     if (r == true) {
        var count = 0;
        var all_email_data_ = '';
        $('#Add_Emails_Display_Div').html('');
        $("input#append_emails_").each(function(){
          $('#Add_Emails_Display_Div').append('<div><a id="file_name_" style="width:300px;">'+$(this).val()+'</a></div>');
            var value = $(this).val()+'____';
            all_email_data_ += value;
            count++;
        });
        all_data_val = 'values='+all_email_data_+'&rand_code='+rand_code+'&count_='+count;
        send_data_to_db(all_data_val);
        $('#How_Many_Members_Div').html('<b style="color:green;margin-left: 20px;font-size: 18px;">Successfully Saved..</b>');
        
        setTimeout(function(){
          $('#lb-back').fadeOut();
          $('.s-t-t').fadeOut();
          $('#Add_Emails').text('Added');
        }, 2000);
     }else{
      return false;
     }

  });
  
  $(document).on('click','#Delete_Emails',function(){
    var Delete_Emails = $(this).attr('rel');
    var r = confirm("Are you sure you want to Delete!");
    if (r == true) {
       delete_emails_db_(Delete_Emails);
       $('div.'+Delete_Emails).remove();
    }else{
       return false;
    }
  });
  $(document).on('click','#Delete_Catalog_File',function(){
    var Delete_Catalog_File = $(this).attr('rel');
    var title = $(this).attr('title');
    var values = 'id='+Delete_Catalog_File+'&title='+title
    var r = confirm("Are you sure you want to Delete!");
    if (r == true) {
        delete_catalog_file_db_(values);
        $('div.'+Delete_Catalog_File).remove();
    }else{
       return false;
    }
  });

  
});

function getData(url) {
    var data;
    $.ajax({
        async: false, //thats the trick
         url: URL+"json/email_coki_data.json",
        dataType: 'json',
        success: function(response){
           data = response;
        }
    });
    return data;
}

function send_data_to_db(values){
  $.ajax({
          url: URL+"Quotation_Entry/add_emails_/?"+values,
          type: 'POST',
          success: function (datas) {
            /*$('#change_class').slideDown();
            $('#change_class').attr('class','Success');
            $('#change_class').html(datas);*/
          }
  });
}

function items_data_send_to_db(values){

  $.ajax({
          url: URL+"Quotation_Entry/add_items_data_save/?"+values,
          type: 'POST',
          dataType: 'json',
          data: "projects=true",
          success: function (datas) {
            /*$('#change_class').slideDown();
            $('#change_class').attr('class','Success');
            $('#change_class').html(datas);*/
          }
  });
}
function items_data_update_to_db(values){

  $.ajax({
          url: URL+"Quotation_Entry/add_items_data_update/?"+values,
          type: 'POST',
          success: function (datas) {
            /*$('#change_class').slideDown();
            $('#change_class').attr('class','Success');
            $('#change_class').html(datas);*/
          }
  });
}
function item_delete_(id){
  $.ajax({
          url: URL+"Quotation_Entry/item_delete_/?id="+id,
          type: 'POST',
          success: function (datas) {}
  }); 
}

function delete_catalog_file_db_(values){
  $.ajax({
          url: URL+"Quotation_Entry/delete_catalog_file_/?"+values,
          type: 'POST',
          success: function (datas) {}
  }); 
}

function delete_emails_db_(id){
  $.ajax({
          url: URL+"Quotation_Entry/delete_emails_/?id="+id,
          type: 'POST',
          success: function (datas) {}
  }); 
}

function slide_down (id,type) {
		$(id).slideDown();
		$(type).css('border','1px solid red');
}
function slide_up (id,type) {
	$(id).slideUp();
	$(type).css('border','1px solid green');
}