$(function() {
	$("#Name_Mobile").autocomplete({
        source: "Get_Customer/",
        minLength: 1,
       
        focus: function(event, ui) {
        	$('#Customer_Name').val(ui.item.customer_name);
          $('#Person_Name').val(ui.item.customer_name);
          $('#Company_Name').val(ui.item.company_name);
          $('#Department_Name').val(ui.item.department_name);
          $('#c_d_id').val(ui.item.c_d_id);
        	$('#TIN_Number').val(ui.item.tin_number);
        	$('#CST_Number').val(ui.item.cst_number);
        	$('#Ref_No').val(ui.item.ref_no);
        	$('#Address').val(ui.item.address);
        	$('#Company_Code').val(ui.item.customer_code);
        	$('#ECC_Number').val(ui.item.ecc_number);
        	$('#Area_Location').val(ui.item.area_location);
        	$('#Fax').val(ui.item.fax);
        	$('#Email').val(ui.item.email);
        	$('#Mobile_Number').val(ui.item.mobile_number);
        	$('#Landline_Number').val(ui.item.landline_number);
          $('#Country_Span').html('<select id="Country" name="Country"><option value="India">India</option></select>');
          $('#State_Span').html('<select id="State" name="State"><option>'+ui.item.state+'</option></select>');
          $('#City_Span').html('<select id="City" name="City"><option>'+ui.item.city+'</option></select>');
          //Sales_Tax
          if(ui.item.state == 'TamilNadu'){
            $('#Sales_Tax').val('VAT 14.5% Extra');
          }else if(ui.item.state == 'Tamil Nadu'){
            $('#Sales_Tax').val('VAT 14.5% Extra');
          }else{
            $('#Sales_Tax').val('VAT 2% Extra');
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
            var item_name    = $('#part_number').val();
            var rate         = $('#Unit_Price').val();
            var qty          = $('#Qty').val();
            var total        = $('#Total_Price').val();
            var dis          = $('#dis').val();
            var Description  = $('#Description').val();
            var Del_Period 	 = $('#Del_Period').val();
            var rad_code     = $('#rad_code').val();
            var Dis_price    = $('#Dis_Price').val();
            var With_Price   = $('#With_Price').val();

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
        }else if(Del_Period == '' || Del_Period == null){
      		alert('Del.Period Can Not Be Empty..?');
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
      	   var data_align_span   = '<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_'+number+'"><span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;" id="s_n">'+c_v+'</span><span style="float:left;display:block;width:230px;">'+item_name.substr(0, 34)+'</span><span style="float:left;display:block;width:190px;">'+Description.substr(0, 34)+'</span><span id="qty_" style="float:left;display:block;width:35px;">'+qty+'</span><span id="rate_" style="float:left;display:block;width:70px;">'+rate+'</span><span style="float:left;display:block;width:30px;">'+dis+'</span><span style="float:left;display:block;width:70px;">'+Dis_price+'</span><span style="float:left;display:block;width:70px;">'+With_Price+'</span><span style="float:left;display:block;width:90px;" class="total_" id="total_">'+total+'</span><span style="float:left;display:block;width:70px;" id="Del_Period_">'+Del_Period+'</span><span id="all_neet_price_" style="display:none;">'+With_Price_And_Total_Price+'</span><span style="float:left;display:block;width:45px;"><a id="Delete_Item" rel="'+number+'---'+rad_code+'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;"><i class="fa fa-trash-o delete"></i></a></span></div><br/>';
           var count_s = count++;
                $('#data_save_ajax div#sub').append(data_align_span);
                $('#nett_amount').val(total);
                var values = 'item_id='+number+'&item_name='+item_name+'&qty='+qty+'&rate='+rate+'&Description='+Description+'&Del_Period='+Del_Period+'&total='+total+'&rad_code='+rad_code+'&dis='+dis+'&Dis_Price='+Dis_price+'&With_Dis='+With_Price;
                
                items_data_send_to_db(values);
                $('#part_number').val('');
                $('#Unit_Price').val('');
                $('#Qty').val('');
                $('#Total_Price').val('');
                $('#Description').val('');
                $('#Del_Period').val('');

                $('#dis').val('0');
                $('#Dis_Price').val('0');
                $('#With_Price').val('0');

               var sum = 0;
                $("span#all_neet_price_").each(function(){
                    value = $(this).text();
                    value = parseFloat(value) || 0;
                    sum += value;
                });
               $('#nett_amount').val(sum+'.00');
        }
    	
      });
  
    $(document).on('click','#Save_Items',function(){
      var item_code = $(this).attr('rel').split('---');
      var r = confirm("Are You Sure You Want To Update This Row!");
      if (r == true) {
        var Item_Main_Id = item_code[0];
        var Item_Id = item_code[1];
        var Item_Name = $('#item_name_'+item_code[1]).val();
        
        var Qty = $('#qty_'+item_code[1]).val()
        var Rate = $('#rate_'+item_code[1]).val();
        var Description = $('#description_'+item_code[1]).val();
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
				item_delete_(id);
			} else {
			    return false;
			}

		});

	
    
});

function items_data_send_to_db(values){

  $.ajax({
          url: URL+"Quotation_Entry/add_items_data_save/?"+values,
          type: 'POST',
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

function slide_down (id,type) {
		$(id).slideDown();
		$(type).css('border','1px solid red');
}
function slide_up (id,type) {
	$(id).slideUp();
	$(type).css('border','1px solid green');
}