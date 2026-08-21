$(function() {
  $('#part_number').autocomplete({
        source: URL+"Quotation_Entry/Get_Item_Info/",
        minLength: 1,
        focus: function(event, ui) {
          $('#part_number').val(ui.item.item_name);
          $('#Description').val(ui.item.description);
          $('#Unit_Price').val(ui.item.price_);
          $('#Qty').val('1');
          $('#Total_Price').val(ui.item.price_);
        }

      });

  $("#Name_Mobile").autocomplete({
        source: URL+"Send_Enquiry/Get_Supplier/",
        minLength: 1,
        select:function(event,ui)
       {
        //alert(ui.item.company_name);
        event.preventDefault();
             $("#Name_Mobile").val(ui.item.company_name);

              if(ui.item.state.trim().replace(' ','').toUpperCase()=='TAMILNADU')
                     {
                      $("#cRate").val(9);
                      $("#sRate").val(9);
                      $("#iRate").val(0);
                     }
                     else
                     {
                      $("#cRate").val(0);
                      $("#sRate").val(0);
                      $("#iRate").val(18);

                     }
       },
       
        focus: function(event, ui) {
          $('#s_d_id').val(ui.item.s_a_id);
          $('#Company_Name').val(ui.item.company_name);
          $('#CST_Number').val(ui.item.cst_number);
          if(ui.item.sup_data_count == 1){
              $('#sup_data_display tbody#Customer_Details_Data_Div_').html('');
              $('#sup_data_display').hide('');
              $('#Supplier_Name,.Supplier_Name').show();
              $('#Supplier_Email,.Supplier_Email').show();
              $('#Supplier_Mobile,.Supplier_Mobile').show();
              $('#Mr_Ms,.Mr_Ms').show();
              $('#Person_Name,.Person_Name').show();
              
              $('#Supplier_Name').val(ui.item.supplier_name);
              $('#Supplier_Email').val(ui.item.supplier_email);
              $('#Supplier_Mobile').val(ui.item.mobile_number);
              $('#Mr_Ms').val(ui.item.mr_ms);
              $('#Person_Name').val(ui.item.supplier_name);
          }else{
              $('#sup_data_display').show();
              $('#sup_data_display tbody#Customer_Details_Data_Div_').html(ui.item.all_data);
              $('#Supplier_Name').val('N/A');
              $('#Supplier_Email').val('N/A');
              $('#Supplier_Mobile').val('N/A');
              $('#Mr_Ms').val('N/A');
              $('#Person_Name').val('N/A');

              $('#Supplier_Name,.Supplier_Name').hide();
              $('#Supplier_Email,.Supplier_Email').hide();
              $('#Supplier_Mobile,.Supplier_Mobile').hide();
              $('#Mr_Ms,.Mr_Ms').hide();
              $('#Person_Name,.Person_Name').hide();
          }
         // alert(ui.item.sup_data_count);
            
          
          $('#TIN_Number').val(ui.item.tin_number);
          $('#Address').val(ui.item.address);
          $('#Pin_Code').val(ui.item.pin_code);

          $('#Department_Name').val(ui.item.department_name);
          $('#Ref_No').val(ui.item.ref_no);
          $('#ECC_Number').val(ui.item.ecc_number);

          $('#Country_Span').html('<select id="Country" name="Country"><option value="'+ui.item.country+'">'+ui.item.country+'</option></select>');
          $('#State_Span').html('<select id="State" name="State"><option value="'+ui.item.state+'">'+ui.item.state+'</option></select>');
          $('#City_Span').html('<select id="City" name="City"><option value="'+ui.item.city+'">'+ui.item.city+'</option></select>');
          $('#Area_Location').val(ui.item.area);
          $('#Supplier_Code').val(ui.item.supplier_code);
          $('#Landline_Number').val(ui.item.landline_number);
          $('#Fax').val(ui.item.fax);
          $('#Landmark').val(ui.item.landmark);
          $('#Brands').val(ui.item.brands);
          //all_data_sup(ui.item.all_data);
         }

      });

  /*$('#payment').change(function(){
    
      var payment = $('#payment').val();
      if(payment == 'CASH'){
        $('#payment_options').slideDown();
        $('#payment_options').html('<label style="width:100px;">Cash Amount </label><input type="text" id="Cash_Amount" name="Cash_Amount" style="margin-left:5.6%;width:100px;">\
          <label style="width:150px;">Cash Given By Supplier </label><input type="text" id="Cash_Given_By_Supplier" name="Cash_Given_By_Supplier" style="width:100px;">\
          <label style="width:190px;">Cash To Be Returned To Supplier </label><input type="text" id="Cash_To_Be_Returned_To_Supplier" name="Cash_To_Be_Returned_To_Supplier" style="width:100px;">\
          <label style="width:100px;">Nett Amount </label><input type="text" id="Nett_Amount" name="Nett_Amount" style="width:100px;"><br style="clear: both;"/>');
      }else if(payment == 'CREDIT'){
          $('#payment_options').slideDown();
          $('#payment_options').html('<label style="width:100px;">Credit Amount </label><input type="text" id="Credit_Amount" name="Credit_Amount" style="margin-left:5.6%;width:100px;">\
          <label style="width:150px;">Nett Amount </label><input type="text" id="Nett_Amount" name="Nett_Amount" style="width:100px;"><br style="clear: both;"/>');
      }else if(payment == 'CHEQUE'){
          $('#payment_options').slideDown();
          $('#payment_options').html('<label style="width:100px;">Chq Date </label><input type="date" id="Chq_Date" name="Chq_Date" style="margin-left:5.6%;width:142px;">\
            <label style="width:70px;">Chq No. </label><input type="text" id="Chq_No" name="Chq_No" style="width:150px;">\
            <label style="width:50px;">Bank </label><input type="text" id="Bank" name="Bank" style="width:200px;">\
            <label style="width:50px;">Branch </label><input type="text" id="branch" name="branch" style="width:200px;">\
            <label style="width:100px;">Cheque Amount </label><input type="text" id="Cheque_Amount" name="Cheque_Amount" style="width:100px;"><br style="clear: both;"/>\
            <label>Nett Amount</label><input type="text" name="Nett_Amount" id="Nett_Amount" style="width:140px;"><br style="clear: both;"/>');  
          $("#Bank").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
      }else if(payment == 'NEFT'){
          $('#payment_options').slideDown();
          $('#payment_options').html('<label style="width:100px;">Payment </label><input type="text" id="neft_payment" name="neft_payment" style="margin-left:5.6%;width:100px;">\
            <label style="width:90px;">Part Payment </label><input type="text" id="Part_Payment" name="Part_Payment" style="width:100px;">\
            <label style="width:90px;">Full Payment </label><input type="text" id="Full_Payment" name="Full_Payment" style="width:100px;">\
            <label style="width:50px;">Advance </label><input type="text" id="Advance" name="Advance" style="width:100px;">\
            <label style="width:80px;">Nett Amount</label><input type="text" name="Nett_Amount" id="Nett_Amount" style="width:120px;">\
            <label style="width:50px;">Bank </label><input type="text" id="Bank" name="Bank" style="width:200px;">\
            <label style="width:50px;">Branch </label><input type="text" id="branch" name="branch" style="width:200px;">\
             <label style="width:50px;">UTI No </label><input type="text" id="uti_no" name="uti_no" style="width:200px;">\
            <br style="clear: both;"/>');
           $("#Bank").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
      
      }else{
          $('#payment_options').slideDown();
          $('#payment_options').html('<label style="width:100px;">Payment </label><input type="text" id="neft_payment" name="neft_payment" style="margin-left:5.6%;width:100px;">\
            <label style="width:90px;">Part Payment </label><input type="text" id="Part_Payment" name="Part_Payment" style="width:100px;">\
            <label style="width:90px;">Full Payment </label><input type="text" id="Full_Payment" name="Full_Payment" style="width:100px;">\
            <label style="width:50px;">Advance </label><input type="text" id="Advance" name="Advance" style="width:100px;">\
            <label style="width:80px;">Nett Amount</label><input type="text" name="Nett_Amount" id="Nett_Amount" style="width:120px;"><br style="clear: both;"/>');
      
      }
  });*/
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
            $('#Total_Price').val(all.toFixed(2));
        }else{
            alert('not number...');
            return false;
        }
       
  });

  $(document).on('click','#Save_Enquiry',function(){
        var sup_info_ = $('[name="sup_info_[]"]:checked').length;
        if($('[name="sup_info_[]"]').val() == '' || $('[name="sup_info_[]"]').val() == null){
          
        }else{
          if(sup_info_ == 0){
            alert('Supplier Does Not Checked..');
            return false;
          }else{
            return true;
          }
        }
  });

  $('#Unit_Price').keyup(function(){
        var numberRegex = /^[+-]?\d+(\.\d+)?([eE][+-]?\d+)?$/;
        var str = $(this).val();
        if(numberRegex.test(str)) {
            var qty_val = $('#Qty').val();
            var rate_val = $(this).val();
            var all = qty_val*rate_val;
            $('#Total_Price').val(all.toFixed(2));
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
            
            var item_name    = document.getElementById('part_number').value.split('#').join('_yash_').split('+').join('_plus_').split('&').join('_and_').split('%').join('_percentage_');
            var rate         = document.getElementById('Unit_Price').value;
            var qty          = document.getElementById('Qty').value;
            var total        = document.getElementById('Total_Price').value;
            var dis          = document.getElementById('dis').value;
            var Description  = document.getElementById('Description').value.split('#').join('_yash_').split('+').join('_plus_').split('&').join('_and_').split('%').join('_percentage_');
            var rad_code     = document.getElementById('rad_code').value;
            var Dis_price    = document.getElementById('Dis_Price').value;
            var With_Price   = document.getElementById('With_Price').value;

            var number = 1 + Math.floor(Math.random() * 999999);
            
        if(item_name == '' || item_name == null){
          alert('Item Name Can Not Be Empty..?');
          return false;
        }else if(Description == '' || Description == null){
          alert('Description Can Not Be Empty..?');
          return false;
        }else if(qty == '' || qty == null){
          alert('Qty Can Not Be Empty..?');
          return false;
        }else if(rate == '' || rate == null){
          alert('Unit Price Can Not Be Empty..?');
          return false;
        }
        else{
          $('#data_save_ajax').slideDown();
          $('.q_yab').css('margin-top','20px');
          if(dis == '0' || dis == ''){
            var With_Price_And_Total_Price = total;
          }else{
            var With_Price_And_Total_Price = With_Price;
          }


          c_v =  $("div.data_align_span").length+1;
           var data_align_span   = '<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_'+number+'"><span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;" id="s_n">'+c_v+'</span><span style="float:left;display:block;width:230px;">'+item_name.substr(0, 34)+'</span><span style="float:left;display:block;width:190px;">'+Description.substr(0, 34)+'</span><span id="qty_" style="float:left;display:block;width:35px;">'+qty+'</span><span id="rate_" style="float:left;display:block;width:70px;">'+rate+'</span><span style="float:left;display:block;width:30px;">'+dis+'</span><span style="float:left;display:block;width:70px;">'+Dis_price+'</span><span style="float:left;display:block;width:70px;">'+With_Price+'</span><span style="float:left;display:block;width:90px;" class="total_" id="total_">'+total+'</span><span id="all_neet_price_" style="display:none;">'+With_Price_And_Total_Price+'</span><span style="float:left;display:block;width:45px;"><a id="Delete_Item" rel="'+number+'---'+rad_code+'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;"><i class="fa fa-trash-o delete"></i></a></span></div><br/>';
           var count_s = count++;
                $('#data_save_ajax div#sub').append(data_align_span);
                $('#nett_amount').val(total);
                var values = 'item_id='+number+'&item_name='+item_name+'&qty='+qty+'&rate='+rate+'&Description='+Description+'&Del_Period=0&total='+total+'&rad_code='+rad_code+'&dis='+dis+'&Dis_Price='+Dis_price+'&With_Dis='+With_Price;
                
                items_data_send_to_db(values);
                $('#part_number').val('');
                $('#Unit_Price').val('');
                $('#Qty').val('');
                $('#Total_Price').val('');
                $('#Description').val('');

                $('#dis').val('0');
                $('#Dis_Price').val('0');
                $('#With_Price').val('0');

               var sum = 0;
                $("span#all_neet_price_").each(function(){
                    value = $(this).text();
                    value = parseFloat(value) || 0;
                    sum += value;
                });
               $('#nett_amount').val(sum.toFixed(2));
        }
      
      });
  
    $(document).on('click','#Save_Items__',function(){
      var item_code = $(this).attr('rel').split('---');
      var r = confirm("Are e You Sure You Want To Update This Row!");
      if (r == true) {
        var Item_Main_Id = item_code[0];
        var Item_Id = item_code[1];
        var Item_Name = $('#item_name_'+item_code[1]).val().split('#').join('_yash_').split('+').join('_plus_').split('&').join('_and_').split('%').join('_percentage_');
        
        var Qty = $('#qty_'+item_code[1]).val();
        var part_no=$('#part_no_'+item_code[1]).val();
        var Rate = $('#rate_'+item_code[1]).val();
        var Description = $('#description_'+item_code[1]).val().split('#').join('_yash_').split('+').join('_plus_').split('&').join('_and_').split('%').join('_percentage_');
        var Total = $('#total_'+item_code[1]).val();
        var Rad_Code = item_code[2];
        var Dis = $('.dis_edit .'+item_code[1]+'---'+item_code[0]).val();
        var Dis_price = $('#dis_price_edit_'+item_code[0]).val();
        var With_Price = $('#with_dis_edit_'+item_code[0]).val();
        
        var values = 'item_id='+Item_Id+'&item_name='+Item_Name+'&qty='+Qty+'&rate='+Rate+'&description='+Description+'&del_period=0&total='+Total+'&rad_code='+Rad_Code+'&dis='+Dis+'&dis_price='+Dis_price+'&with_dis='+With_Price+'&Item_Main_Id='+Item_Main_Id+'&part_no='+part_no;
        //alert(values);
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
alert(URL+"GstSales/add_items_data_update_gst/?"+values);
  $.ajax({
          url: URL+"GstSales/add_items_data_update_gst/?"+values,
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


