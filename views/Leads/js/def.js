
$(function () {

	
    
	$(document).on('click','#save_lead',function(){
		var Company 		= $('#Company_Name').val();
		var Contactperson 	= $('#Contact_person').val();
		var Dates 			= $('#Date').val();
		var Leadcategorys 	= $('#Lead_category').val();
		var Leadassigneds 	= $('#Lead_assigned').val();
		var Leadstages 		= $('#Lead_stage').val();
		var Leadsources 	= $('#Lead_source').val();
		var Customerbudgets = $('#Customer_budget').val();
		var Actions 		= $('#Action').val();
		var Prioriryactions = $('#Prioriry_action').val();
		var Leadsubjects 	= $('#Lead_subject').val();
		var Leaddetails 	= $('#Lead_details').val();
		var Approvalstatus 	= $('#Approval_status').val();
		var Leadstatus 		= $('#Lead_status').val();
		var Remark 			= $('#Remarks').val();
		var Leadentrys 		= $('#Lead_entry').val();
		if(allLetter(Company,'Company Name','Company_Name') == true){
		if(allLetter(Contactperson,'Contact Person','Contact_person') == true){
						if(date(Dates,'Date','Date') == true){
							if(allLetter(Leadcategorys,'Lead Category','Lead_category') == true){
							if(allLetter(Leadassigneds,'Lead Assigned To','Lead_assigned') == true){
								if(allLetter(Leadstages,'Lead Stage','Lead_stage') == true){
								if(allLetter(Leadsources,'Lead Source','Lead_source') == true){
									if(allLetter(Customerbudgets,'Customer Budget','Customer_budget') == true){
									if(allLetter(Actions,'Next Action To Be Taken','Action') == true){
										if(allLetter(Prioriryactions,'Prioriry Of Action','Prioriry_action') == true){
										if(allLetter(Leadsubjects,'Lead Subject','Lead_subject') == true){
											if(allLetter(Leaddetails,'Lead Details','Lead_details') == true){
											if(allLetter(Approvalstatus,'Approval Status','Approval_status') == true){
											if(allLetter(Leadstatus,'Lead Status','Lead_status') == true){
												if(allLetter(Remark,'Remarks','Remarks') == true){
													
														if(allLetter(Leadentrys,'Lead Entry','Lead_entry') == true){
																	return true;
																
															}
														}
													}
													
													
													}

													}

													}

													}	
												}
											}
										}
									}
								}
							}
						}
					}
				}
				
		return false;
	});

	function notEmpty(selname,text,id){
		if(selname == '' || selname == null){
			alert(text+' Can Not Be Empty..');
			$('#'+id).focus();
			$('#'+id).css('border','1px solid red');
			return false;
		}else{  
			$('#'+id).css('border','1px solid green');
			return true;
		}
	}

	function allLetter(uname,text,id){
		var letters = /^[A-Za-z ]+$/;  
		if(uname == '' || uname == null){
			alert(text+' Can Not Be Empty..');
			$('#'+id).focus();
			$('#'+id).css('border','1px solid red');
			return false;
		}
		else if(uname.match(letters)){  
			$('#'+id).css('border','1px solid green');
			return true;
		}else{
			alert(text+' must have alphabet characters only');  
			$('#'+id).focus();  
			return false;  
		}  
	}

	function ValidateEmail(uemail,text,id){  
		var mailformat = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;  
		if(uemail == '' || uemail == null){
			alert(text+' Can Not Be Empty..');
			$('#'+id).focus();
			$('#'+id).css('border','1px solid red');
			return false;
		}else if(uemail.match(mailformat)){
			$('#'+id).css('border','1px solid green');
			return true;
		}else{  
			alert("You have entered an invalid email address!");  
			$('#'+id).focus();  
			return false;  
		}
	}

	$(document).on('click','a.deleteImg', function(){

		var confirmAlert = confirm("Are You Sure You Want To Delete This Image..!");
	    if (confirmAlert == true) {
	    	var deleteRel 	= $(this).attr('rel');
	    	var titleId 	= $(this).attr('title');

	    	var deleteImg 	= $('a.deleteImg').length; 	
	    	var mainLength 	= 5-deleteImg;  
	    	var mainLengthCul = mainLength+1;
	    	
			var data = 'img_path='+deleteRel;

			$.ajax({

				url:'libs/process.php',
				type:'POST',
				data:data,
				dataType:'JSON',
				success:function (result) {}
			});

		    $('#image_preview .'+titleId).slideUp();
		    $('#image_preview .'+titleId).remove();
			

			$('#UploadImages').slideDown();
			$('#lblUploadImages').slideDown();

			$('.limitErrorMsg').html('<b style="color:red;font-weight:bold;">Stil You Have '+mainLengthCul+' Images Limit Only...</b>');
			
	    }else{
	    	return false;
	    }
		
	});
	
	$("#UploadImages").change(function() {
		var count 	= $('a.deleteImg').length; 	
		var file = this.files[0];
		var imagefile = file.type;
		var match= ["image/jpeg","image/png","image/jpg"];
		if(!((imagefile==match[0]) || (imagefile==match[1]) || (imagefile==match[2])))
		{
			$("#message").html("<p id='error'>Please Select A valid Image File</p>"+"<h4>Note : </h4>"+"<span id='error_message'>Only jpeg, jpg and png Images type allowed</span>");
			return false;
		}else{
			var reader = new FileReader();
			reader.onload = imageIsLoaded;
			reader.readAsDataURL(this.files[0]);

			var file_data = $('#UploadImages').prop('files')[0];   
		    var form_data = new FormData();                  
		    form_data.append('UploadImages', file_data);
		    form_data.append('RandId', $('#RandId').val());
		    var counts = count++;

			$.ajax({
				url: "libs/process.php",
				type: "POST",            
				data: form_data,
				contentType: false,      
				cache: false,            
				processData:false,       
				success: function(data){
					$("#image_preview").append(data);
					var progressbar = $('#progressbar'+counts),
				    max = progressbar.attr('max'),
				    time = (1000/max)*5,    
				    value = progressbar.val();
				 
				    var loading = function() {
				        value += 1;
				        addValue = progressbar.val(value);
				        if(value == 100){
				        	$('#progressbar'+counts).hide();
				        	$('span.progress-value'+counts).hide();
				        	$('span.progress-value'+counts).next('b').css('width','35%').css('display','inline-block').css('text-align','right');
				        	
				        }else{
				        	$('span.progress-value'+counts).html(value + '%');
				        }
				        
				 
				        if (value == max) {
				            clearInterval(animate);                    
				        }
				    };
				 
				    var animate = setInterval(function() {
				        loading();
				    }, time);

					
				}
			});

		}
	});
	

	function imageIsLoaded(e) {
		
		var countlinth = $('#image_preview #imgAll').length;
		var Tcount = 4-countlinth;

		if($('#image_preview img').length >= 5){
			alert('Your limit Is Over..');
			$('#UploadImages').attr('opacity','0.5');
		}else{
			//$("#UploadImages").css("color","green");
			//$('#image_preview').css("display", "block");
			//$('#image_preview').append('<div id="imgAll"><img src="'+e.target.result+'" id="img_path" width="120px" height="120px"></div>');

			$('.limitErrorMsg').html('<b style="color:red;font-weight:bold;">Stil You Have '+Tcount+' Images Limit Only...</b>');
		}

		if(Tcount == 0){
			alert('Your limit Is Over..');
			$('#UploadImages').slideUp();
			$('#lblUploadImages').slideUp();
		}
		
	}
});
