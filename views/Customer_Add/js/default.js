$(document).ready(function() {
	$('#State').change(function(){
		var State = $(this).val();
		if(State == '' || State == null){

		}else{
			var State_S = State.split('---');
			all_citys_get(State_S[1]);
		}
	});
});

function all_citys_get(id){
	$.getJSON("citys_data_get/",{id:id},function (data) {

		$('#City_Span').html('<select id="City" name="City"></select>');
		for (var i = 0; i < data.length; i++) {
			$('#City_Span #City').append('<option value="'+data[i].city+'---'+data[i].id+'">'+data[i].city+'</option>');
		}

		$('select#City').selectBoxIt();
		
	});
}

function fetch_all_data (page,id) {
	
	$('#Customer_Details_Data_Div_').html('');
	$('#Customer_Details_Data_Div_').html('<span>Loading Please Wait</span>');	

	$.getJSON("Customer_Add/Customer_Details/",{page:page,id:id},function (data) {

		$('#Customer_Details_Data_Div_').html('');
		for (var i = 0; i < data.length; i++) {
			$('#Customer_Details_Data_Div_').append('<tr><td class="data_span" style="border-left: 0px solid #c3c5ce;width:27.5%;">'+data[i].customer_name+'</td><td class="data_span" style="width:19.72%;">'+data[i].email+'</td><td class="data_span" style="width:7.5%;">'+data[i].mobile_number+'</td><td class="data_span" style="width:15%;">'+data[i].state+'</td><td class="data_span" style="width:15%;">'+data[i].city+'</td><td class="data_span" style="width:10%;"><a href="Customer_Add/Customer_Edit/'+data[i].c_d_id+'"><i class="fa fa-wrench edit"></i></a><a href="Customer_Add/Customer_Delete/'+data[i].c_d_id+'"><i class="fa fa-trash-o delete"></i></a></td></tr>');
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
