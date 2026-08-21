$(document).ready(function() {
	$('#Select_Employee').change(function(){
		if($(this).val() == '' || $(this).val() == null){
			alert('Select Employee..?');
			return false;
		}else{
			employee_wise($(this).val());
			$('#data_border').slideDown();
			$('#date_asin').slideDown();
			
		}
	});
	
	$(document).on('click','#Go_',function(){
		var Assign_To_Employee = $('#Select_Employee').val();
		var Start_Date = $('#start_date').val();
		var End_Date	= $('#end_date').val();
		assign_to_qtn_date_wise(Assign_To_Employee,Start_Date,End_Date);
	});
	
	$(document).on('click','#Go_Assign',function(){
		var Assign_To_Employee = $('#Assign_To_Employee').val();
		
		if(Assign_To_Employee == '' || Assign_To_Employee == null){
			alert('Select Assign To..?');
			return false;
		}else{
			var Select_Employee = $('#Select_Employee').val();		
			if(Assign_To_Employee == Select_Employee){
				alert('Error Check This...');
				return false;	
			}else{

				var Made_By = Select_Employee;
				var Assign_To = Assign_To_Employee;
				var Start_Date = $('#start_date').val();
				var End_Date	= $('#end_date').val();
				assign_to_em_data(Made_By,Assign_To,Start_Date,End_Date);
				
			}
		}
	});
	$(document).on('click','#assign_to',function(){
		var assign = $(this).attr('rel');
		var check_and_uncheck_ = $('#check_and_uncheck_'+assign).attr('class');
		var Assign_To_Employee = $('#Assign_To_Employee').val();
		
		if(Assign_To_Employee == '' || Assign_To_Employee == null){
			alert('Select Assign To..?');
			return false;
		}else{
			$('a.assign_to_'+assign).html('<i id="check_and_uncheck_'+assign+'" class="fa fa-check-square-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 25px;width:34%;font-size:20px;cursor: pointer;color: #555;"></i>');
			
		}

		if(check_and_uncheck_ == 'fa fa-check-square-o'){
		}else{
			var r = confirm("Are you sure you want to Assign Quotation To "+Assign_To_Employee+" !");
			if (r == true) {
				assign_to_qtn(assign,Assign_To_Employee);
				alert('Successfully Assigned To '+Assign_To_Employee);
			}else{
				$('#check_and_uncheck_'+assign).attr('class','fa fa-square-o');
			}
		}

	});



});

function assign_to_qtn(qt_id,em_email){
	$.getJSON(URL+"Assignment/qt_assign_to?qt_id="+qt_id+"&em_email="+em_email,function(data){});
}

function assign_to_em_data(Made_By,Assign_To,Start_Date,End_Date){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Assignment/assign_to_em_data?Made_By="+Made_By+"&Assign_To="+Assign_To+"&Start_Date="+Start_Date+"&End_Date="+End_Date,function(data){});	
	setTimeout(function() {
		$('#Customer_Details_Data_Div_').html('<tr><td style="color:green;font-weight:bold;">Successfully Assigned To '+Assign_To+'</td></tr>');			   
	}, 3000);
}

function assign_to_qtn_date_wise(Assign_To_Employee,Start_Date,End_Date){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
    $.getJSON(URL+"Assignment/data_display_employee_and_date_wise?Assign_To_Employee="+Assign_To_Employee+"&Start_Date="+Start_Date+"&End_Date="+End_Date,function(data){
    	$('#Customer_Details_Data_Div_').html('');
    	$.each(data, function(i, item) {
    		if(data[i].Email_Status == 'Pending'){
				var Status = '<a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:40%;color: #fbfbfb;"></i></a>';
			}else if(data[i].Email_Status == 'Error'){
				var Status = '<b style="color:red;">Error</b><a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:40%;color: #fbfbfb;"></i></a>';
			}else{
				var Status = '<b style="color:green;">Sent</b>';
			}
    		if(data[i].print_root == 'Edit'){
				var print_ = '<a href="'+URL+'Quotation_Entry/Quotation_Edit_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:34%;color: #fbfbfb;"></i></a>';
			}else{
				var print_ = '<a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:34%;color: #fbfbfb;"></i></a>';
			}
    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td><td style="border-left:1px solid #b5b7c3;border-bottom:1px solid #b5b7c3;"><a id="assign_to" class="assign_to_'+data[i].q_s_id+'" rel="'+data[i].q_s_id+'"><i id="check_and_uncheck_'+data[i].q_s_id+'" class="fa fa-square-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 20px;width:34%;font-size:20px;cursor: pointer;color: #555;"></i></a></td><td class="data_span" style="width:10%;">'+data[i].made_it+'</td></tr>');
    	});
		
		$("div.holder").jPages({
	        containerID: "Customer_Details_Data_Div_",
	        perPage: 10,
	        keyBrowse: true,
	        scrollBrowse: false,
	        animation: "pulse",
	            callback: function (pages,items) {
	            	if(items.count == 0){
	            		$('#Customer_Details_Data_Div_').html('<tr><td style="color:red;">Data Not Found..?</td></tr>');
	            	}else{
	            		$('#Go_Assign').slideDown();
	            	}
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });
    });  
}

function employee_wise(value_){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
    $.getJSON(URL+"Assignment/data_display_employee_wise?value_="+value_,function(data){
    	$('#Customer_Details_Data_Div_').html('');
    	$.each(data, function(i, item) {
    		if(data[i].Email_Status == 'Pending'){
				var Status = '<a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:40%;color: #fbfbfb;"></i></a>';
			}else if(data[i].Email_Status == 'Error'){
				var Status = '<b style="color:red;">Error</b><a href="'+URL+'Quotation_Entry/Quotation_Sent_Email_And_Sms/'+data[i].q_s_id+'" class="link_icon_sty"><i class="fa fa-share-square-o" style="margin-top: 3.4px;margin-bottom: 0px;background-color: #D8AB38;width:40%;color: #fbfbfb;"></i></a>';
			}else{
				var Status = '<b style="color:green;">Sent</b>';
			}
    		if(data[i].print_root == 'Edit'){
				var print_ = '<a href="'+URL+'Quotation_Entry/Quotation_Edit_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:34%;color: #fbfbfb;"></i></a>';
			}else{
				var print_ = '<a href="'+URL+'Quotation_Entry/Quotation_Print/'+data[i].q_s_id+'" class="link_icon_sty" target="_blank"><i class="fa fa-file-pdf-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 15px;background-color: #0088cc;width:34%;color: #fbfbfb;"></i></a>';
			}
    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td><td style="border-left:1px solid #b5b7c3;border-bottom:1px solid #b5b7c3;"><a id="assign_to" class="assign_to_'+data[i].q_s_id+'" rel="'+data[i].q_s_id+'"><i id="check_and_uncheck_'+data[i].q_s_id+'" class="fa fa-square-o" style="margin-top: 3.4px;margin-bottom: 0px;margin-left: 20px;width:34%;font-size:20px;cursor: pointer;color: #555;"></i></a></td><td class="data_span" style="width:10%;">'+data[i].made_it+'</td></tr>');
    	});
		$("div.holder").jPages({
	        containerID: "Customer_Details_Data_Div_",
	        perPage: 10,
	        keyBrowse: true,
	        scrollBrowse: false,
	        animation: "pulse",
	            callback: function (pages,items) {
	            	if(items.count == 0){
	            		$('#Customer_Details_Data_Div_').html('<tr><td style="color:red;">Data Not Found..?</td></tr>');
	            	}
	                $("#legend1").html("Page " + pages.current + " of " + pages.count);
	                $("#legend2").html("Elements "+items.range.start + " - " + items.range.end + " of " + items.count);
	            }
	       });
    });         
}
