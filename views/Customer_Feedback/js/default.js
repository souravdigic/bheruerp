$(function(){
    $("#Supplier_Search").autocomplete({
        source: URL+"Send_Enquiry/Get_Supplier/",
        minLength: 1,
       
        focus: function(event, ui) {
          
            
          if(ui.item.supplier_name == ''){
                $('#Customer_Name').html('N/A');
            }else{
                $('#Customer_Name').html(ui.item.supplier_name);
            }

            if(ui.item.company_name == ''){
                $('#Company_Name').html('N/A');
            }else{
                $('#Company_Name').html(ui.item.company_name);
            }

            $('#c_d_id').val(ui.item.s_a_id);
            
            if(ui.item.pin_code == ''){
                $('#Pin_Code').html('N/A');
            }else{
                $('#Pin_Code').html(ui.item.pin_code);
            }

            if(ui.item.address == ''){
                $('#Address').html('N/A');
            }else{
                $('#Address').html(ui.item.address);
            }


            if(ui.item.area == ''){
                $('#Area_Location').html('N/A');
            }else{
                $('#Area_Location').html(ui.item.area);
            }

            if(ui.item.email == ''){
                $('#Email').html('N/A');
            }else{
                $('#Email').html(ui.item.email);
            }

            if(ui.item.mobile_number == ''){
                $('#Mobile_Number').html('N/A');
            }else{
                $('#Mobile_Number').html(ui.item.mobile_number);
            }

            if(ui.item.landline_number == ''){
                $('#Landline_Number').html('N/A');
            }else{
                $('#Landline_Number').html(ui.item.landline_number);
            }

            if(ui.item.country == ''){
                $('#Country').html('N/A');
            }else{
                $('#Country').html(ui.item.country);
            }

            if(ui.item.state == ''){
                $('#State').html('N/A');
            }else{
                $('#State').html(ui.item.state);
            }

            if(ui.item.city == ''){
                $('#City').html('N/A');
            }else{
                $('#City').html(ui.item.city);
            }  

            if(ui.item.landmark == ''){
                $('#Landmark').html('N/A');
            }else{
                $('#Landmark').html(ui.item.landmark);
            }  
          
         
         }

      });

	$("#Customer_Search").autocomplete({
        source: "Get_Customer_Data/",
        minLength: 1,
       
        focus: function(event, ui) {

        	if(ui.item.customer_name == ''){
        		$('#Customer_Name').html('N/A');
        	}else{
        		$('#Customer_Name').html(ui.item.customer_name);
            }

            if(ui.item.company_name == ''){
        		$('#Company_Name').html('N/A');
        	}else{
        		$('#Company_Name').html(ui.item.company_name);
            }

            $('#c_d_id').val(ui.item.c_d_id);
        	
        	if(ui.item.pin_code == ''){
        		$('#Pin_Code').html('N/A');
        	}else{
	            $('#Pin_Code').html(ui.item.pin_code);
        	}

        	if(ui.item.address == ''){
        		$('#Address').html('N/A');
        	}else{
        		$('#Address').html(ui.item.address);
        	}


        	if(ui.item.area_location == ''){
        		$('#Area_Location').html('N/A');
        	}else{
        		$('#Area_Location').html(ui.item.area_location);
        	}

        	if(ui.item.email == ''){
        		$('#Email').html('N/A');
        	}else{
        		$('#Email').html(ui.item.email);
        	}

        	if(ui.item.mobile_number == ''){
        		$('#Mobile_Number').html('N/A');
        	}else{
        		$('#Mobile_Number').html(ui.item.mobile_number);
        	}

        	if(ui.item.landline_number == ''){
        		$('#Landline_Number').html('N/A');
        	}else{
        		$('#Landline_Number').html(ui.item.landline_number);
        	}

        	if(ui.item.country == ''){
        		$('#Country').html('N/A');
        	}else{
           		$('#Country').html(ui.item.country);
        	}

        	if(ui.item.state == ''){
        		$('#State').html('N/A');
        	}else{
           		$('#State').html(ui.item.state);
        	}

        	if(ui.item.city == ''){
        		$('#City').html('N/A');
        	}else{
           		$('#City').html(ui.item.city);
        	}  

        	if(ui.item.landmark == ''){
        		$('#Landmark').html('N/A');
        	}else{
           		$('#Landmark').html(ui.item.landmark);
        	}  
         	
         	

        }

      });
	
	$(document).on('click','#fllow_button',function(){
		
		var remarks_ = $('#remarks_').val();
		var Feedbfack = $('#Feedback').val();
		var Customer_Or_Supplier = $('#Customer_Or_Supplier').val();
		var contact_person = $('#contact_person').val();
		var Remarks = $('#Remarks').val();

		if(Customer_Or_Supplier == '' || Customer_Or_Supplier == null){
			alert('Search Type Can Not Be Empty...?');
			return false;
		}else if(Feedback == '' || Feedback == null){
			alert('You have to fill feedback..?');
			return false;
		}else if(contact_person == '' || contact_person == null){
			alert('You have to fill Contact Person..?');
			return false;
		}else if($('input:radio:checked').length == 0){
            alert('You have to check Remarks..?');
            return false;
        }else if(Remarks == '' || Remarks == null){
		    alert('You have to select Select Remarks..?');
		    return false;
		 }else{
		 	return true;  
		 }

	});

    $(document).on('click','#show_button',function(){
        var qt_numbet = $('#qt_numbet').val();
 var select_type = $('#Select_Type').val();
var selCompany = $('#selCompany').val();
        if(qt_numbet == ''){
            alert('Select Type Can Not Be Empty...?');
            return false;
        }else{
             Customer_Details(qt_numbet,select_type,selCompany);
        }

    });
});

function Customer_Details(id,select_type,selCompany){
    $.getJSON(URL+"Customer_Feedback/Get_Customer_/",{id:id,select_type:select_type,selCompany:selCompany},function (data) {
    for (var i = 0; i < data.length; i++) {
        $('#CT_data_div').append('<div style="border-bottom:1px solid #C2BDBD;"><span style="width:30%;">Company Name</span><span id="Company_Name" style="width:69.5%;display:inline-block;">'+data[i].company_name+'</span><br/><span style="width:30%;">Customer Name</span><span id="Customer_Name" style="width:69.5%;display:inline-block;">'+data[i].customer_name+'</span><br/><span style="width:30%;">Area Location</span><span id="Area_Location" style="width:69.5%;display:inline-block;">'+data[i].area_location+'</span><br/><span style="width:30%;">Email</span><span id="Email" style="width:69.5%;display:inline-block;">'+data[i].email+'</span><br/><span style="width:30%;">Address</span><span id="Address" style="width:69.5%;display:inline-block;">'+data[i].address+'</span></div>');
    }

  });
}

/*else if(qt_numbet == '' || qt_numbet == null){
    alert('You have to give QT Number..?');
    return false;
}else if($('input:radio:checked').length == 0){
    alert('You have to check Remarks..?');
    return false;
 }*/