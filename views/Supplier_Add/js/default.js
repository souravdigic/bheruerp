function remove_special_characters(valu){
	return valu.replace(/[^\w\s]/gi, '');
}

function send_data_to_db_items(values){
	$('#items_Details_Data_Div_').html('');
	$.getJSON(URL+"Supplier_Add/send_data_to_db_items_/?"+values, function (data) {
		
		$.each(data, function(i, itam){
			$('#items_Details_Data_Div_').append('<tr class="'+data[i].i_id+'"><td class="data_span">'+data[i].item_name+'</td><td class="data_span">'+data[i].item_description+'</td><td class="data_span">'+data[i].brands+'</td><td class="data_span">'+data[i].suppliers_code+'</td><td class="data_span"><a id="i_d_delete" style="cursor: pointer;" rel="'+data[i].i_id+'"><i class="fa fa-trash-o delete"></i></a></td></tr>');
		});
	});		
}

function is_d_delete(val_id){
	$.getJSON(URL+"Supplier_Add/Items_Data_Delete/"+val_id, function (data) {

	});
	$('tr.'+val_id).fadeOut();
}

function s_e_d_delete_(id){
	$.getJSON(URL+"Supplier_Add/Supplier_Email_Data_Delete/"+id, function (data) {

	});
}
function send_data_to_db_custmor(values){
	$.getJSON(URL+"Supplier_Add/supplier_data_send_to_db/?"+values, function (data) {
		$('#Customer_Details_Data_Div_').html('');
		$.each(data, function(i, itam){
			$('#Customer_Details_Data_Div_').append('<tr class="'+data[i].s_m_d_id+'"><td class="data_span">'+data[i].mr_ms+'</td><td class="data_span">'+data[i].p_name+'</td><td class="data_span">'+data[i].email+'</td><td class="data_span">'+data[i].mobile_number+'</td><td class="data_span"><a href="#" id="s_e_d_delete" rel="'+data[i].s_m_d_id+'"><i class="fa fa-trash-o delete"></i></a></td></tr>');
		});
	});
}

function validatenumber(el) {
  var regex = /^[0-9]*(?:\.\d{1,2})?$/; 
   var mobile_ = $('input.mobile_'+el).val();   // allow only numbers [0-9] 
  if(mobile_ == '' || mobile_ == null){
  	alert('Empty number..');
  	$('input.mobile_'+el).css('border','1px solid red');
  	return false;
  }else if(!regex.test(mobile_) ) {
      alert('invalid number..');
      $('input.mobile_'+el).css('border','1px solid red');
      return false;
  }else{
  	  $('input.mobile_'+el).css('border','1px solid green');
      $('a#save_email_data_').slideDown();
      return true;
  }
}
 function isValidEmailAddress(emailAddress) {
    var pattern = /^\b[A-Z0-9._%-]+@[A-Z0-9.-]+\.[A-Z]{2,4}\b$/i;
   	var email_ = $('.email_'+emailAddress).val();
    if(email_ == '' || email_ == null){
    	alert('Empty email..');
    	$('.email_'+emailAddress).css('border','1px solid red');
        return false;
    }else if(!pattern.test(email_)) {
	    alert('invalid email..');
	    $('.email_'+emailAddress).css('border','1px solid red');
        return false;
	}else{
		$('.email_'+emailAddress).css('border','1px solid green');
       	$('a#save_email_data_').slideDown();
        return true;
	}
}

function all_citys_get(id){
	$.getJSON("citys_data_get/",{id:id},function (data) {

		$('#City_Span').html('<select id="City" name="City"></select>');
		for (var i = 0; i < data.length; i++) {
			$('#City_Span #City').append('<option value="'+data[i].city+'---'+data[i].id+'">'+data[i].city+'</option>');
		}

		$('select#City').selectBoxIt();
		
	});
}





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


function fetch_all_data (page,id) {
	
	$('#Customer_Details_Data_Div_').html('');
	$('#Customer_Details_Data_Div_').html('<span>Loading Please Wait</span>');	
	var url=URL+"Supplier_Add/Supplier_Details/?page="+page+"&id="+id;
$.ajax({
url:url,
type:'POST',
success:function(data)
{
//alert(data);
}

});
		var coun = 1;

	$.getJSON("Supplier_Add/Supplier_Details/",{page:page,id:id},function (data) {
//alert(data);
		$('#Customer_Details_Data_Div_').html('');
		for (var i = 0; i < data.length; i++) {
			if(data[i].count_ == 1){
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:27.5%;">'+data[i].brands+'</td><td class="data_span" style="width:27.5%;">'+data[i].company_name+'</td><td class="data_span" style="width:19.72%;">'+data[i].name+'</td><td class="data_span" style="width:7.5%;">'+data[i].email+'</td><td class="data_span" style="width:15%;">'+data[i].mobile+'</td><td class="data_span" style="width:15%;">'+data[i].supplier_code+'</td><td class="data_span" style="width:10%;"><a href="'+URL+'Supplier_Add/Supplier_Edit/'+data[i].s_a_id+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-wrench edit"></i></a><a href="'+URL+'Supplier_Add/Supplier_Delete/'+data[i].rand_code+'---'+data[i].s_a_id+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-trash-o delete"></i></a></td></tr>');
			}else{
				
				var coun_ = coun++;
				$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:27.5%;">'+data[i].brands+'</td><td class="data_span" style="width:27.5%;">'+data[i].company_name+'</td><td class="data_span" id="s_name_'+data[i].s_a_id+'" style="width:19.72%;"><select style="width:200px;" id="names_select_'+data[i].s_a_id+'" class="names_select"></select></td><td class="data_span" id="email_'+data[i].s_a_id+'" style="width:7.5%;"></td><td class="data_span" id="mobile_'+data[i].s_a_id+'" style="width:15%;"></td><td class="data_span" style="width:15%;">'+data[i].supplier_code+'</td><td class="data_span" style="width:10%;"><a href="'+URL+'Supplier_Add/Supplier_Edit/'+data[i].s_a_id+'"><i style="margin-right:3px;display:inline-block;width:40%;" class="fa fa-wrench edit"></i></a><a href="'+URL+'Supplier_Add/Supplier_Delete/'+data[i].rand_code+'---'+data[i].s_a_id+'"><i style="margin-right: 3px;display:inline-block;width:40%;" class="fa fa-trash-o delete"></i></a></td></tr>');
				var s_name = data[i].name.split('____||||');
				var email_ = data[i].email.split('____||||');
				var mobile_ = data[i].mobile.split('____||||');
				
				for(var v = 0; v < s_name.length; v++){
					$('#names_select_'+data[i].s_a_id).append('<option value="'+data[i].s_a_id+'_'+v+'">'+s_name[v]+'</option>');
				}

				for(var e = 0; e < email_.length; e++){
					$('#email_'+data[i].s_a_id).append('<span id="email_span_'+data[i].s_a_id+'_'+e+'" class="email_span_'+data[i].s_a_id+'" style="display:none;">'+email_[e]+'</span>');
					$('span#email_span_'+data[i].s_a_id+'_0').slideDown();
				}

				for(var m = 0; m < email_.length; m++){
					$('#mobile_'+data[i].s_a_id).append('<span id="mobile_span_'+data[i].s_a_id+'_'+m+'" class="mobile_span_'+data[i].s_a_id+'" style="display:none;">'+mobile_[m]+'</span>');
					$('span#mobile_span_'+data[i].s_a_id+'_0').slideDown();
				}

			}
		}

		pagination_buttons(data[0].lastpage,page);
		
	});
}
function get_state_code(state)
{
	$("#state_code").val('');
	$.ajax({
     url:URL+"Customer_Add/get_state_code/"+state,
     type:"POST",
     success:function(res)
     {
     	$("#state_code").val(res);
     }
	});

}
$(document).ready(function() {

var country_ = $('#country_').val();
var state_ = $('#state_').val();
var city_ = $('#city_').val();

$.getJSON(URL+"json/save_countrys_details.json",function (data) {
		$('#Span_Country_Name').html('<select id="Country_Name" name="Country"><option value="">Country</option></select>');
			
		for (var i = 0; i < data.length; i++) {
			if(data[i].country_name == country_){
				$('#Country_Name').append('<option value="'+data[i].country_id+'" selected>'+data[i].country_name+'</option>');
			}else{
				$('#Country_Name').append('<option value="'+data[i].country_id+'">'+data[i].country_name+'</option>');
			}
		}
	$('#Country_Name').selectBoxIt();
});

$.getJSON(URL+"json/save_States_details.json",function (data) {
	$('#Span_State_Name').html('<select id="State_Name" name="State" onchange="get_state_code(this.value)"><option value="">State</option></select>');
	$.each(data, function(i, item) {
	   if(item.country_name.match(country_)){
	   		if(data[i].statename == state_){
	   			$('#State_Name').append('<option value="'+data[i].statename+'" selected>'+data[i].statename+'</option>');
	   		}else{
				$('#State_Name').append('<option value="'+data[i].statename+'">'+data[i].statename+'</option>');				   			
	   		}
	   }
	});
	$('#State_Name').selectBoxIt();
});


$.getJSON(URL+"json/save_citys_details.json",function (data) {
	$('#Span_City_Name').html('<select id="City_Name" name="City"><option value="">City</option></select>');
	$.each(data, function(i, item) {
	   if(item.state_name.match(state_)){
	   		if(data[i].city_name == city_){
	   			$('#City_Name').append('<option value="'+data[i].city_name+'" selected>'+data[i].city_name+'</option>');
	   		}else{
				$('#City_Name').append('<option value="'+data[i].city_name+'">'+data[i].city_name+'</option>');				   			
	   		}
	   }
	});
	$('#City_Name').selectBoxIt();
});

$(document).on('change','#Country_Name', function(){
		var con_id = $(this).val();
		$.getJSON(URL+"json/save_States_details.json",function (data) {
			$('#Span_State_Name').html('<select id="State_Name" name="State"><option value="">State</option></select>');
			
			$.each(data, function(i, item) {
			   if(item.country_id.match(con_id)){
			   	// $('#itemContainer').append('<li>'+item.person_name+'</li>');
			 	 $('#State_Name').append('<option value="'+data[i].statename+'">'+data[i].statename+'</option>');
			   }
			});
			$('#State_Name').selectBoxIt();
		});
});

$(document).on('change','#State_Name', function(){
		var state_id = $(this).val();
		$.getJSON(URL+"json/save_citys_details.json",function (data) {
			$('#Span_City_Name').html('<select id="City_Name" name="City"><option value="">City</option></select>');
			
			$.each(data, function(i, item) {
			  if(item.state_name.match(state_id)){
			   	// $('#itemContainer').append('<li>'+item.person_name+'</li>');
			 	$('#City_Name').append('<option value="'+data[i].city_name+'">'+data[i].city_name+'</option>');				   			
			   }
			});
			$('#City_Name').selectBoxIt();
		});
});








   fetch_all_data(1,'');
	$("#Suppliers_Or_Brand").autocomplete({
        source: URL+"Supplier_Add/Get_Supplier_new/",
        minLength: 1,
        focus: function(event, ui) {}
    });

    $("#Product").autocomplete({
        source: URL+"Supplier_Add/Get_Supplier_Items/",
        minLength: 1,
        focus: function(event, ui) {}
    });

	$(document).on('click','#save_company',function(){
		var Country = $('#Country_Name').val();
		var State = $('#State_Name').val();
		var City = $('#City_Name').val();
		if(Country == '' || Country == null){
			alert('Empty Country..?');
			return false;
		}else if(State == '' || State == null){
			alert('Empty State..?');
			return false;
		}else if(City == '' || City == null){
			alert('Empty City..?');
			return false;
		}else{
			return true;
		}
	});

	$('#Products').change(function(){
		//s-t-t-hold
		if($(this).val() == 'Items'){
			$('#lb-back').fadeIn();
			$('.s-t-t').fadeIn();
			$('.s-t-t-hold').html('<div id="How_Meny_Fildes">\
				<br/>\
				<form>\
				<label> How Meny Items </label><input type="text" id="How_Meny_Items"><a class="button_add" style="padding: 1.46%;background-color: rgb(6, 141, 22);display: inline-block;color: #fff;cursor: pointer;"><i class="fa fa-plus"></i></a>\
				<div id="text_boxs_appends_"></div>\
				<div id="but_save_can"><a class="Cancel" id="item_data_cancel_">Cancel</a><a id="item_data_save_" style="display:none;" class="Save">Save</a></div>\
				</form>\
				<br/>\
				<br/>\
				</div>');
		}else{
			$('#lb-back').fadeOut();
			$('.s-t-t').fadeOut();
		}
	});
	
	$(document).on('keyup','input#name_value',function(){
		$('a#item_data_save_').slideDown();
	});
	
	$(document).on('click','#item_data_save_',function(){
		
	     var r = confirm("Are you sure you want to save!");
	     if (r == true) {

	        
	        var Suppliers_Code = $('#Suppliers_Code').val();
	        var Brands_ = $('#Brands').val();
	        if(Brands_ == '' || Brands_ == null){
	        	var Brands = '';
	        }else{
	        	var Brands = Brands_;
	        }
	        var count_vals = 0;
	        var description_ = '';
	        $("textarea#description_").each(function(){
	            description_ += $(this).val().split("'").join('_topcoll_').split('"').join('_bigcoll_').split('#').join('_yash_').split('+').join('_plus_').split('&').join('_and_').split('%').join('_percentage_').split('$').join('_dolar_')+'____';
	        	count_vals++;
	        });
			
	        var nam_ = '';
	        $('input#name_value').each(function(){
	            nam_ += $(this).val().split("'").join('_topcoll_').split('"').join('_bigcoll_').split('#').join('_yash_').split('+').join('_plus_').split('&').join('_and_').split('%').join('_percentage_').split('$').join('_dolar_')+'____';
	        });
	     
	        all_data_vals = 'name_='+nam_+'&description_='+description_+'&Suppliers_Code_='+Suppliers_Code+'&Brands='+Brands+'&count_vals='+count_vals;
	       
	       	send_data_to_db_items(all_data_vals);
	       	$('table.items_data_table').slideDown();
	        $('#text_boxs_appends_').html('');
	        $('#text_boxs_appends_').html('<b style="color:green;margin-left: 20px;font-size: 18px;">Successfully Saved..</b>');
	        

	        setTimeout(function(){
	          $('#lb-back').fadeOut();
	          $('.s-t-t').fadeOut();
	        }, 1500);

	     }else{
	      return false;
	     }		
	});
	


	$(document).on('click','a.button_add', function(){
		var How_Meny_Items = $('#How_Meny_Items').val();
	    var all_ = +How_Meny_Items+ +1;
	    for (var i = 1; i < all_; i++) {
	      $('#text_boxs_appends_').append('<br class="'+i+'"/><div style="width:500px;float:left;" class="emai_'+i+'"><label style="width:100px;">'+i+'. Item </label><input type="text" id="name_value" placeholder="Item Name.."><textarea placeholder="Item Description.." style="width:250px;height:80px;" id="description_" class="email_'+i+'"></textarea> <a class="can_sty" rel="'+i+'">X</a></div><div class="ui-widget" id="data_display_'+i+'"></div><br class="'+i+'"/>');
	    }
	});

	/*$('#State').change(function(){
		var State = $(this).val();
		if(State == '' || State == null){

		}else{
			var State_S = State.split('---');
			all_citys_get(State_S[1]);
		}
	});*/
	$('#Customise').click(function(){
		alert();
		$('#lb-back').fadeIn();
			$('.s-t-t').fadeIn();
			$('.s-t-t-hold').html('<div id="How_Many_Members_Div">\
				<br/>\
				<form>\
				<label>How Many Members : </label><input type="text" id="How_Many_Members" name="How_Many_Members"><a id="Add_Fildes" style="margin-left:10px;margin-top:3px;">Add</a>\
				<div id="text_boxs_appends_div"></div><br/>\
				<a class="Cancel" id="Cancel_email_form">Cancel</a><a id="save_email_data_" style="display:none;" class="Save">Save</a><br/>\
				</form>\
				<br/>\
				</div>');

	});

	$(document).on('click','#Add_Fildes',function(){
	    $('#text_boxs_appends_div').html('<br/><b style="clear: both;color:red;margin-left:10%;">Note : Red colors fildes means values wrong..?</b><div></div>');
	    var How_Many_Members = $('#How_Many_Members').val();
	    var all = +How_Many_Members+ +1;
	    for (var i = 1; i < all; i++) {
	      $('#text_boxs_appends_div').append('<br class="'+i+'"/><div style="width:500px;float:left;" class="emai_'+i+'"><label style="width:100px;">'+i+'. Person </label><select id="mr_ms" class="'+i+'" style="width:70px;"><option value="Mr">Mr</option><option value="Ms">Ms</option></select><input type="hidden" id="idval" value="'+i+'"><input type="hidden" value="Mr" id="mr_ms_" class="mr_ms_input_'+i+'"><input type="text" id="name_" placeholder="Name.." class="name_'+i+'"><input type="text" placeholder="Email.." onfocusout="isValidEmailAddress('+i+');" id="emails_" class="email_'+i+'"><input type="text" style="margin-left:180px;" placeholder="Mobile.." onkeyup="validatenumber('+i+');" id="mobile_" class="mobile_'+i+'"> <a class="can_sty" rel="'+i+'">X</a></div><div class="ui-widget" id="data_display_'+i+'"></div><br class="'+i+'"/>');
	    }
	  });
	$(document).on('change','#mr_ms',function(){
		var mr_ms = $(this).val();
		
		var class_ = $(this).attr('class');
		$('.mr_ms_input_'+class_).val(mr_ms);
	});
	$(document).on('click','a.can_sty',function(){
	    var ids = $(this).attr('rel');
	    $('div.emai_'+ids+', .'+ids).remove();
	});
	
	$(document).on('click','#Cancel_email_form',function(){
	    $('#lb-back').fadeOut();
	    $('.s-t-t').fadeOut();
	});
	$(document).on('click','#lb-back,.Cancel',function(){
	    $('#lb-back').fadeOut();
	    $('.s-t-t').fadeOut();
	});
	
	$(document).on('click','a#Add_Emails',function(){
	    $('#lb-back').fadeIn();
	    $('.s-t-t').fadeIn();
	});

	$(document).on('click','a#save_email_data_',function(){
	     var Company_Code = $('#rand_code_').val();
	     var r = confirm("Are you sure you want to save!");
	     if (r == true) {

	        $('#Add_Emails_Display_Div').html('');

	        var mr_ms_ = '';
	        $("input#mr_ms_").each(function(){
	        	var ids_ = $('input#idval').val();
	            mr_ms_ += $(this).val()+'____';
	        });

	        var name_ ='';
	        $("input#name_").each(function(){
	        	var ids_ = $('input#idval').val();
	            name_ += $(this).val()+'____';
	        });

	        var emails_ = '';
	        $("input#emails_").each(function(){
	        	var ids_ = $('input#idval').val();
	            emails_ += $(this).val()+'____';
	        });

	        var mobile_ = '';
	        $("input#mobile_").each(function(){
	        	var ids_ = $('input#idval').val();
	            mobile_ += $(this).val()+'____';
	            
	        });
	        
	        all_data_val = 'mr_ms_='+mr_ms_+'&name_='+name_+'&emails_='+emails_+'&mobile_='+mobile_+'&Company_Code='+Company_Code;
	        send_data_to_db_custmor(all_data_val);
	        $('#text_boxs_appends_div').html('<b style="color:green;margin-left: 20px;font-size: 18px;">Successfully Saved..</b>');
	        
	        setTimeout(function(){
	          $('#lb-back').fadeOut();
	          $('.s-t-t').fadeOut();
	          $('#Add_Emails').text('Added');
	          $('table.Customise_data_table').slideDown();
	        }, 1500);
	     }else{
	      return false;
	     }

	  });
	$(document).on('change','select.names_select',function(){
		//Names_Input_
		var select_id = $(this).val();
		var id_val = select_id.split('_');
		/*var select_id = $(this).attr('data');
		var select_ = select_id.replace('names_select_','');*/
		$('span.email_span_'+id_val[0]).slideUp();
		$('span.mobile_span_'+id_val[0]).slideUp();
		$('span#mobile_span_'+select_id).slideDown();
		$('span#email_span_'+select_id).slideDown();
	});
	$(document).on('click','a#s_e_d_delete',function(){
		var s_e_d_delete = $(this).attr('rel');
		var r = confirm("Are you sure you want to save!");
	    if (r == true) {
			s_e_d_delete_(s_e_d_delete);
			$('#Customer_Details_Data_Div_ tr.'+s_e_d_delete).slideUp();
		}else{
			return false;
		}
	});
	$(document).on('click','#i_d_delete',function(){
		is_d_delete($(this).attr('rel'));
	});

	

});

