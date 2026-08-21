$(function() {
 $('#part_number').autocomplete({
        source: URL+"Quotation_Entry/Get_Item_Info/",
        minLength: 1,
        focus: function(event, ui) {
          $('#part_number').val(ui.item.item_name);
		  $('#item_name').val(ui.item.item_name);
		  $('#Description').val(ui.item.description);
          $('#Unit_Price').val(ui.item.price);
          $('#Qty').val('1');
          $('#Total_Price').val(ui.item.price);
		  $('#item_id').val(ui.item.item_id);
		   $('#ToTalQty').val(ui.item.total_qty);
        }

      });

  $("#Name_Mobile").autocomplete({
        source: URL+"Dc/Get_Customer/",
        minLength: 1,
       focus: function(event, ui) {
		   
		   $('#Customer_id').val(ui.item.c_d_id);
          $('#Customer_Name').val(ui.item.customer_name);
		
		  var mail_span = ui.item.mails.split("||");
		  console.log(ui.item.mails);
          $('#mail_span').html('');
		  
		   for(var u = 0; u < mail_span.length; u++){
			   
			   var email_ = mail_span[u].split("---");
              $('#mail_span').append('<label style="width:100%;padding:10px;"><div><input type="checkbox" checked="checked" name="Customer_Details_[]" value="'+email_[0]+'---'+email_[1]+'---'+email_[2]+'" ><span>'+email_[1]+' ('+email_[2]+')</span></div></label>');   
            }
		  
		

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
          //Quotation_Entry_Tax
          if(ui.item.state == 'TamilNadu'){
            $('#Quotation_Entry_Tax').val('14.5');
            $('#CST').val('0');
          }else if(ui.item.state == 'Tamil Nadu'){
            $('#Quotation_Entry_Tax').val('14.5');
            $('#CST').val('0');
          }else{
            $('#Quotation_Entry_Tax').val('0');
            $('#CST').val('2');
            
          }
        }

      });


  $("#Item_Search").autocomplete({
        source: URL+"Quotation_Entry/Get_Items/",
        minLength: 1,
       
        focus: function(event, ui) {
          $('#part_number').val(ui.item.item_name);
          $('#Description').val(ui.item.item_description);
          $('#Unit_Price').val(ui.item.item_price);
          $('#item_id').val(ui.item.i_id);
          $('#Qty').val('');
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
            var strDis = $('#dis').val();

            var qty_val = $('#Qty').val();
            var rate_val = $(this).val();
            var all = qty_val*rate_val;
            $('#Total_Price').val(all+'.00');

            var Total_Price = $("#Total_Price").val();
            var Dis_Price = (strDis / 100) * Total_Price;
            var With_Price = Total_Price-Dis_Price;
            
          /* 
           $('#Total_Price').val(all_unit_amount+all_with_dis);*/
           $('#Dis_Price').val(Dis_Price.toFixed(2));
           $('#With_Price').val(With_Price);
           //$('#With_Dis').val(all_unit_amount);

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
            
            var item_name    = document.getElementById('part_number').value.split('#').join('_yash_').split('+').join('_plus_').split('&').join('_and_').split('%').join('_percentage_');
            var Description         = document.getElementById('Description').value;
            var qty          = document.getElementById('Qty').value;
			 var rad_code          = document.getElementById('rad_code').value;
         
		   //alert(Description);
var number = 1 + Math.floor(Math.random() * 999999);

          c_v =  $("div.data_align_span").length+1;
           var data_align_span   = '<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_'+number+'"><span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;" id="s_n">'+c_v+'</span><span style="float:left;display:block;width:230px;">'+item_name.substr(0, 34)+'</span><span style="float:left;display:block;width:190px;">'+Description.substr(0, 34)+'</span><span id="qty_" style="float:left;display:block;width:35px;">'+qty+'</span><span style="float:left;display:block;width:45px;"><a id="Delete_Item" rel="'+number+'---'+rad_code+'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;"><i class="fa fa-trash-o delete"></i></a></span></div><br/>';
           var count_s = count++;
                $('#data_save_ajax div#sub').append(data_align_span);
                $('#nett_amount').val(total);
                 var values = 'item_desc='+encodeURIComponent(Description)+'&item_name='+encodeURIComponent(item_name)+'&qty='+qty+'&rad_code='+rad_code;
                
                items_data_send_to_db(values);
                $('#part_number').val('');
                $('#Unit_Price').val('');
                $('#Qty').val('');
                $('#Description').val('');

               var sum = 0;
                $("span#all_neet_price_").each(function(){
                    value = $(this).text();
                    value = parseFloat(value) || 0;
                    sum += value;
                });
               $('#nett_amount').val(sum+'.00');
        
      
      });
  
    $(document).on('click','#Save_Items',function(){
      var item_code = $(this).attr('rel').split('---');
      var r = confirm("Are You Sure You Want To Update This Row!");
      if (r == true) {
        var Item_Main_Id = item_code[0];
        var Item_Id = item_code[1];
        var Item_Name = $('#item_name_'+item_code[0]).val();
        
        var Qty = $('#qty_'+item_code[0]).val()
        var Rate = $('#rate_'+item_code[1]).val();
        var Description = $('#description_'+item_code[0]).val();
        var Total = $('#total_'+item_code[1]).val();
        var Rad_Code = item_code[1];
        var Dis = $('.dis_edit .'+item_code[1]+'---'+item_code[0]).val();
        var Dis_price = $('#dis_price_edit_'+item_code[0]).val();
        var With_Price = $('#with_dis_edit_'+item_code[0]).val();
		
		    var add_id = $('#add_id_v_'+item_code[0]).val();
        
        var values = 'item_id='+Item_Id+'&item_name='+encodeURIComponent(Item_Name)+'&qty='+Qty+'&item_desc='+encodeURIComponent(Description)+'&rad_code='+Rad_Code+'&Item_Main_Id='+Item_Main_Id+'&id='+add_id;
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
        item_delete_(id);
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
          
          }
  });
}

function items_data_send_to_db(values){
//alert(URL+"Dc/add_items_data_save/?"+values);
  $.ajax({
          url: URL+"Dc/add_items_data_save/?"+values,
          type: 'POST',
          /*dataType: 'json',
          data:{
			  values:values
		  }, */
          success: function (datas) {
           //alert(datas);
          }
  });
}
function items_data_update_to_db(values){

  $.ajax({
          url: URL+"Dc/add_items_data_update?"+values,
          type: 'POST',
		   /*data:{
			  values:values
		  }, */
          success: function (datas) {
           
          }
  });
}
function item_delete_(id){
  $.ajax({
          url: URL+"Dc/item_delete_/?id="+id,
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


