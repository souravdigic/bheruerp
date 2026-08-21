$(document).ready(function() {

	$("#Search_Cutm").autocomplete({
        source: URL+"Quotation_Entry/Get_Customer/",
        minLength: 1,
       
        select: function(event, ui) {
        	$('#Search_Cutm_Dom').val(ui.item.c_d_id);
        }

      });



	$(document).on('change','#Select_Employee',function(){
		if($(this).val() == '' || $(this).val() == null){
			alert('Select Employee..?');
			return false;
		}else{
			$('#data_border').slideDown();
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			employee_wise($(this).val());
		}
	});
	$(document).on('click','a#Show_Reports_Em',function(){
		if($('#Select_Employee_Days').val() == '' || $('#Select_Employee_Days').val() == null){
			alert('Select Employee..?');
			return false;
		}else{
			$('#data_border').slideDown();
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			var values = 'em_name='+$('#Select_Employee_Days').val()+'&from='+$('#start_date').val()+'&to='+$('#end_date').val();
			employee_days_wise(values);
		}
	});

	$(document).on('click','a#Show_Reports_Em_Month',function(){
		if($('#Select_Employee_Month').val() == '' || $('#Select_Employee_Month').val() == null){
			alert('Select Employee..?');
			return false;
		}else if($('#Select_Month').val() == '' || $('#Select_Month').val() == null){
			alert('Select Month..?');
			return false;
		}else{
			$('#data_border').slideDown();
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			var values = 'em_name='+$('#Select_Employee_Month').val()+'&Month='+$('#Select_Month').val();
			employee_month_wise(values);
		}
	});

	$(document).on('click','a#Show_Reports_Em_Ctom',function(){
		if($('#Select_Employee_Cotm').val() == '' || $('#Select_Employee_Cotm').val() == null){
			alert('Select Employee..?');
			return false;
		}else if($('#Search_Cutm_Dom').val() == '' || $('#Search_Cutm_Dom').val() == null){
			alert('Search Company..');
			return false;
		}else{
			$('#data_border').slideDown();
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			var values = 'em_name='+$('#Select_Employee_Cotm').val()+'&Company='+$('#Search_Cutm_Dom').val();
			employee_cotm_wise(values);
		}
	});

	$(document).on('click','a#Show_Reports_Ctom',function(){
		if($('#Search_Cutm_Dom').val() == '' || $('#Search_Cutm_Dom').val() == null){
			alert('Search Company..');
			return false;
		}else{
			$('#data_border').slideDown();
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			var values = 'Company='+$('#Search_Cutm_Dom').val();
			employee_cotm_repo(values);
		}
	});

	$(document).on('click','a#Show_Reports_Ctom_Days',function(){
		if($('#Search_Cutm_Dom').val() == '' || $('#Search_Cutm_Dom').val() == null){
			alert('Search Company..');
			return false;
		}else{
			$('#data_border').slideDown();
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			var values = 'Company='+$('#Search_Cutm_Dom').val()+'&from='+$('#start_date').val()+'&to='+$('#end_date').val();
			ctom_days_repo(values);
		}
	});

	$(document).on('click','a#Show_Reports_Ctom_Month',function(){
		if($('#Search_Cutm_Dom').val() == '' || $('#Search_Cutm_Dom').val() == null){
			alert('Search Company..');
			return false;
		}else if($('#Select_Month').val() == '' || $('#Select_Month').val() == null){
			alert('Select Month..?');
			return false;
		}else{
			$('#data_border').slideDown();
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			var values = 'Company='+$('#Search_Cutm_Dom').val()+'&Month='+$('#Select_Month').val();
			cutm_month_wise(values);
		}
	});

	$(document).on('click','a#Show_Reports_Total_Days',function(){
		$('#data_border').slideDown();
		$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
		var values = 'from='+$('#start_date').val()+'&to='+$('#end_date').val();
		total_days_repo(values);
	});
	
	$(document).on('click','a#Show_Reports_Total_Month',function(){
		if($('#Select_Month').val() == '' || $('#Select_Month').val() == null){
			alert('Select Month..?');
			return false;
		}else{
			$('#data_border').slideDown();
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			var values = 'Month='+$('#Select_Month').val();
			total_month_wise(values);
		}
	});

	$('#Select_Type').change(function(){
		if($(this).val() == '' || $(this).val() == null){
			alert('Select Type..?');
			return false;
		}else{
			$('#data_border').slideDown();
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			email_type_wise($(this).val());
		}
	});

	$(document).on('click','a#Show_Reports_Email',function(){
		if($('#Select_Type_').val() == '' || $('#Select_Type_').val() == null){
			alert('Select Type..?');
			return false;
		}else{
			$('#data_border').slideDown();
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			var values = 'Type='+$('#Select_Type_').val()+'&from='+$('#start_date').val()+'&to='+$('#end_date').val();
			email_days_wise_repo(values);
		}
	});
	
	$(document).on('click','a#Show_Reports_Email_Month',function(){
		if($('#Select_Type_').val() == '' || $('#Select_Type_').val() == null){
			alert('Select Type..?');
			return false;
		}else if($('#Select_Month').val() == '' || $('#Select_Month').val() == null){
			alert('Select Month..?');
			return false;
		}else{
			$('#data_border').slideDown();
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			var values = 'Type='+$('#Select_Type_').val()+'&Month='+$('#Select_Month').val();
			email_month_wise(values);
		}
	});

	$(document).on('click','a#Show_Reports_Email_Ctom',function(){
		if($('#Select_Type_').val() == '' || $('#Select_Type_').val() == null){
			alert('Select Type..?');
			return false;
		}else if($('#Search_Cutm_Dom').val() == '' || $('#Search_Cutm_Dom').val() == null){
			alert('Search Company..');
			return false;
		}else{
			$('#data_border').slideDown();
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			var values = 'Type='+$('#Select_Type_').val()+'&Cutm_Id='+$('#Search_Cutm_Dom').val();
			email_ctom_wise(values);
		}
	});

	$(document).on('click','a#Customers_Email_Reports_Days',function(){
		if($('#Select_Type_').val() == '' || $('#Select_Type_').val() == null){
			alert('Select Type..?');
			return false;
		}else if($('#Search_Cutm_Dom').val() == '' || $('#Search_Cutm_Dom').val() == null){
			alert('Search Company..');
			return false;
		}else{
			$('#data_border').slideDown();
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			var values = 'Type='+$('#Select_Type_').val()+'&Cutm_Id='+$('#Search_Cutm_Dom').val()+'&from='+$('#start_date').val()+'&to='+$('#end_date').val();
			ctom_email_reports_days_wise(values);
		}
	});

	$(document).on('click','a#Customers_Email_Reports_Month',function(){
		if($('#Select_Type_').val() == '' || $('#Select_Type_').val() == null){
			alert('Select Type..?');
			return false;
		}else if($('#Search_Cutm_Dom').val() == '' || $('#Search_Cutm_Dom').val() == null){
			alert('Search Company..');
			return false;
		}else if($('#Select_Month_').val() == '' || $('#Select_Month_').val() == null){
			alert('Select Month..?');
			return false;
		}else{
			$('#data_border').slideDown();
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			var values = 'Type='+$('#Select_Type_').val()+'&Cutm_Id='+$('#Search_Cutm_Dom').val()+'&Month='+$('#Select_Month_').val();
			ctom_email_reports_month_wise(values);
		}
	});

	$('#Show_Location_Reports').change(function(){
		if($(this).val() == '' || $(this).val() == null){
			alert('Select Location..?');
			return false;
		}else{
			$('#data_border').slideDown();
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			location_wise('data_display_location_wise_repo?location='+$(this).val());
		}
	});

	$(document).on('click','a#Show_Reports_Location_Days',function(){
		if($('#Show_Location_Reports_Days').val() == '' || $('#Show_Location_Reports_Days').val() == null){
			alert('Select Location..?');
			return false;
		}else{
			$('#data_border').slideDown();
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			var values = 'data_display_location_days_wise_repo?Location='+$('#Show_Location_Reports_Days').val()+'&from='+$('#start_date').val()+'&to='+$('#end_date').val();
			location_wise(values);
		}
	});

	$(document).on('click','a#Show_Reports_Loction_Month',function(){

		if($('#Show_Location_Reports_Month').val() == '' || $('#Show_Location_Reports_Month').val() == null){
			alert('Select Location..?');
			return false;
		}else if($('#Select_Month').val() == '' || $('#Select_Month').val() == null){
			alert('Select Month..?');
			return false;
		}else{
			$('#data_border').slideDown();
			$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
			var values = 'data_display_location_month_wise_repo?Location='+$('#Show_Location_Reports_Month').val()+'&Month='+$('#Select_Month').val();
			location_wise(values);
		}
	});

		
});

function location_wise(value){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Quotation_Reports/"+value,function(data){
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
    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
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

function ctom_email_reports_month_wise(value){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Quotation_Reports/data_display_email_ctom_month_wise_repo?"+value,function(data){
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
    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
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
function ctom_email_reports_days_wise(value){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Quotation_Reports/data_display_email_ctom_days_wise_repo?"+value,function(data){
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
    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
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
function email_ctom_wise(value){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Quotation_Reports/data_display_email_ctom_wise_repo?"+value,function(data){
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
    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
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

function email_month_wise(value){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Quotation_Reports/data_display_email_month_wise_repo?"+value,function(data){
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
    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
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
function email_days_wise_repo(value){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Quotation_Reports/data_display_email_days_wise_repo?"+value,function(data){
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
    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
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
function email_type_wise(value){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Quotation_Reports/data_display_email_type_repo?value="+value,function(data){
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
    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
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
function total_month_wise(values){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Quotation_Reports/data_display_total_month_repo?"+values,function(data){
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
    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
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
function total_days_repo(values){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Quotation_Reports/data_display_total_days_repo?"+values,function(data){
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
    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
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

function cutm_month_wise(values){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Quotation_Reports/data_display_cotm_month_repo?"+values,function(data){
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
    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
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

function ctom_days_repo(values){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Quotation_Reports/data_display_cotm_days_repo?"+values,function(data){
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
    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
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

function employee_cotm_repo(values){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Quotation_Reports/data_display_cotm_repo?"+values,function(data){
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
    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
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
function employee_cotm_wise(values){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Quotation_Reports/data_display_employee_cotm_wise?"+values,function(data){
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
    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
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

function employee_month_wise(values){
	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
	$.getJSON(URL+"Quotation_Reports/data_display_employee_month_wise?"+values,function(data){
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
    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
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

function employee_days_wise(value_){
    $('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
    $.getJSON(URL+"Quotation_Reports/data_display_employee_days_wise?"+value_,function(data){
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
    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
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

   	$('#Customer_Details_Data_Div_').html('<tr id="img_"><td><img src="'+URL+'public/images/loader_H.gif"></td></tr>');
function employee_wise(value_){
    $.getJSON(URL+"Quotation_Reports/data_display_employee_wise?value_="+value_,function(data){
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
    		$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="width:30%;border-left: 0px solid #c3c5ce;">'+data[i].company_name+'</td><td class="data_span" style="width:8%;">'+data[i].date_+'</td><td class="data_span" style="width:8%;">'+data[i].time_+'</td><td class="data_span" style="width:10%;">'+data[i].quotation_number+'</td><td class="data_span" style="width:10%;">'+data[i].for_+'</td><td class="data_span" style="padding-top:0px;width:8%;">'+print_+'</td><td class="data_span" style="width:10%;">'+Status+'</td></tr>');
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

