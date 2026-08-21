
// check empty fields
function check_emptys (fields,noti) {

	//var fields = ['username','password','repassword'];
	var length = (fields.length)-1;

	for(i=0;i<=length;i++) {

		var field = $('#'+fields[i]).val();

		if(field == "" || field == null) {

			$('#'+fields[i]).css('border','1px solid #ff878f');
			var lab = $('#'+fields[i]).prev().html();
			$('#'+noti).html(lab+' field requried');
			$('#'+noti).slideDown();
			return false;
		}
		else {

			$('#'+fields[i]).css('border','1px solid green');
		}
	}


}