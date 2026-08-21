$(function() {
	Account_Type = $('#Account_Type');
	Email = $('#email');
	Pass = $('#password');
	Error = $('.Error');
	$('#login_main').click(function(){
		if(Account_Type.val() == '' || Account_Type.val() == null){
			slide_down(Error,Account_Type);
			$('.Error').html('Account Type Empty..?');
			return false;
		}else if(Email.val() == '' || Email.val() == null){
			slide_up(Error,Account_Type);
			slide_down(Error,Email);
			$('.Error').html('Email Empty..?');
			return false;

		}else if(Pass.val() == '' || Pass.val() == null){
			slide_up(Error,Email);
			slide_down(Error,Pass);
			$('.Error').html('Password Empty..?');
			return false;
		}
	});
});

function slide_down (id,type) {
		$(id).slideDown();
		$(type).css('border','1px solid red');
}
function slide_up (id,type) {
	$(id).slideUp();
	$(type).css('border','1px solid green');
}