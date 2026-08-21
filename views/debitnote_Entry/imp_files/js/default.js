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
          if(ui.item.state == 'Tamil Nadu'){
            $('#Sales_Tax').val('VAT 14.5% Extra');
          }else{
            $('#Sales_Tax').val('VAT 2.5% Extra');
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

    count = 1;
      $('#add').click(function(){
      		
      		
            var item_name           = $('#part_number').val();
            var rate                = $('#Unit_Price').val();
            var qty                 = $('#Qty').val();
            var total               = $('#Total_Price').val();
            var item_id             = $('#item_id').val();
            var Description         = $('#Description').val();
            var Del_Period 			    = $('#Del_Period').val();
            var rad_code            = $('#rad_code').val();
            
      	if(qty == '' || qty == null){
      		alert('Qty Empty..?');
      		return false;
      	}else if(Del_Period == '' || Del_Period == null){
      		alert('Del.Period Empty..?');
      		return false;
      	}else{
      		$('#data_save_ajax').slideDown();
      		$('.q_yab').css('margin-top','20px');
      		
      		c_v =  $("input#add_item_id").length+1;
      	   var data_align_span   = '<div class="data_align_span" id="data_align_span_'+item_id+'"><span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;">'+c_v+'</span><span style="float:left;display:block;width:230px;">'+item_name.substr(0, 34)+'</span><span style="float:left;display:block;width:350px;">'+Description.substr(0, 34)+'</span><span id="qty_'+item_id+'" style="float:left;display:block;width:45px;">'+qty+'</span><span id="rate_'+item_id+'" style="float:left;display:block;width:70px;">'+rate+'</span><span style="float:left;display:block;width:110px;" class="total_" id="total_'+item_id+'">'+total+'</span><span style="float:left;display:block;width:70px;" id="Del_Period_'+item_id+'">'+Del_Period+'</span><span style="float:left;display:block;width:45px;"><a id="Delete_Item" rel="'+item_id+'---'+rad_code+'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;"><i class="fa fa-trash-o delete"></i></a></span><input type="hidden" value="'+item_id+'" id="add_item_id"><input type="hidden" value="'+item_name+'" id="item_name_v_'+item_id+'"><input type="hidden" value="'+Description+'" id="description_v_'+item_id+'"><input type="hidden" value="'+qty+'" id="qty_v_'+item_id+'"><input type="hidden" value="'+rate+'" id="rate_v_'+item_id+'"><input type="hidden" value="'+total+'" id="total_v_'+item_id+'"><input type="hidden" value="'+Del_Period+'" id="Del_Period_v_'+item_id+'"></div>';
           var count_s = count++;
            if(count_s == 1){
                $('#data_save_ajax div#sub').append(data_align_span);
                $('#nett_amount').val(total);
                var values = 'item_id='+item_id+'&item_name='+item_name+'&qty='+qty+'&rate='+rate+'&Description='+Description+'&Del_Period='+Del_Period+'&total='+total+'&rad_code='+rad_code;
                items_data_send_to_db(values);
            }else{
                $("input#add_item_id").each(function(){
                    var add_item_ids  = $(this).val();
                    if(add_item_ids == item_id){
                             //$('#data_save_ajax').html(data_align_span);
                            var t_val = $('#qty_'+add_item_ids).text();
                            var t_al =  +t_val+ +qty;
                         
                            var rate_val = $('#rate_'+add_item_ids).text();

                            var all = t_al*rate_val;
                            $('#Del_Period_'+add_item_ids).html(Del_Period);
                            $('#Del_Period_v_'+add_item_ids).val(Del_Period);
                            $('#qty_'+add_item_ids).html(t_al);
                            $('#total_'+add_item_ids).html(all+'.00');
                            $('#qty_v_'+add_item_ids).val(t_al);
                            $('#total_v_'+add_item_ids).val(all+'.00');
                            var values = 'item_id='+add_item_ids+'&item_name='+item_name+'&qty='+t_al+'&rate='+rate_val+'&Description='+Description+'&Del_Period='+Del_Period+'&total='+all+'&rad_code='+rad_code;
                            items_data_send_to_db(values);
                            //$('#nett_amount').val(all+'.00');
                            return false;
                     }else{
                            $('#data_save_ajax div#sub').append(data_align_span);
                            var values = 'item_id='+item_id+'&item_name='+item_name+'&qty='+qty+'&rate='+rate+'&Description='+Description+'&Del_Period='+Del_Period+'&total='+total+'&rad_code='+rad_code;
                            items_data_send_to_db(values);
                     }
                });
             

                counts = 1;
                $("div#data_align_span_"+item_id).each(function(){
                        var counts_t = counts++;
                        if(counts_t == 1){

                        }else{
                            $(this).remove();
                        }
                });

               var sum = 0;
                $("span.total_").each(function(){
                    value = $(this).text();
                    value = parseFloat(value) || 0;
                    sum += value;
                });
               $('#nett_amount').val(sum+'.00');
            }
        }
    	
      });
	
		$(document).on('click','div.data_align_span a#Delete_Item',function(){
			var id = $(this).attr('rel');
			var r = confirm("Are you sure you want to delete!");
			if (r == true) {
        c_v =  $("input#add_item_id").length;
        var id_val = id.split('---');
        $('#data_align_span_'+id_val[0]).remove();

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