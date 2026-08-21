$(document).ready(function() {

});

function fetch_all_data (page,id) {
	
	$('#items_data').html('');
	$('#items_data').html('<span>Loading Please Wait</span>');	

	$.getJSON("Add_Brands/Brands_Display/",{page:page,id:id},function (data) {

		$('#items_data').html('');
		for (var i = 0; i < data.length; i++) {

			$('#items_data').append('<tr><td class="data_span" style="width:40.58%;border-left: 0px solid #c3c5ce;">'+data[i].brands+'</td><td class="data_span"><a href="Add_Brands/Brands_Edit/'+data[i].b_id+'"><i class="fa fa-wrench edit"></i></a><a href="Add_Brands/Brands_Delete/'+data[i].b_id+'"><i class="fa fa-trash-o delete"></i></a></td></tr>');
			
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
