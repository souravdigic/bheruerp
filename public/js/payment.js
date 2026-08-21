
	function get_payment_html()
		{
			$("#payment_html").html('');
			$("#payment1_html").html('')
			var index1=$("#payment_actual_id").val();
			//alert(index1);
             if(obj=='0')
             {
             return;
             }
             else
             {
             	//alert(obj);

             	var obj1=obj[index1].item;
        
             	$.each(obj1,function(index,value){
             		//alert(value.value);
             		if(value.item=='0')
             		{
                  var cl='';
                  var format='';
                      if(value.type=='Bank')
                      {
                         value.type='text';
                         cl='bank_p';
                        
                      }
                      if(value.type=='date')
                      {
                      //var format='data-date-format="DD MMMM YYYY"';
                      }
                      if(value.value.toLowerCase()=='chashamount' || value.value.toLowerCase()=='chequeamount')
                      {
                     
                 $("#payment_html").append('<br/><label>'+value.value+'<font color="red">*</font> </label><input type="'+value.type+'" class="'+cl+'" '+format+' name="'+value.value+'" value=""><input type="hidden" name="payment_names[]" value="'+value.value+'">');
                    get_total();
                      }
                      else
                      {


                     $("#payment_html").append('<br/><label>'+value.value+'<font color="red">*</font> </label><input type="'+value.type+'" class="'+cl+'" '+format+' name="'+value.value+'"><input type="hidden" name="payment_names[]" value="'+value.value+'">');
                   }
             		}
             		else
             		{
                  var cl=''; var format='';
                      if(value.type=='Bank')
                      {
                         value.type='text';
                         cl='bank_p';
                         //var format='data-date-format="DD MMMM YYYY"';
                      }
                      if(value.type=='date')
                      {
                      //var format='data-date-format="DD MMMM YYYY"';
                      }
                     var html1='<br/><label>'+value.value+'<font color="red">*</font> </label> <input class="'+cl+'" type="'+value.type+'" '+format+' name="'+value.value+'"><input type="hidden" name="payment_names[]" value="'+value.value+'"><br/>';

             			var html1=html1+'<input type="hidden" name="payment_names[]" value="payment1"><label>Select Advance Payment <font color="red">*</font> </label><select name="payment1" id="payment1_actual_id" onchange="get_payment_html_('+index+')"><option value=""  selected disabled>Pls Select Payment</option>';
$.each(value.item,function(index,value){
	html1+="<option value='"+index+"' >"+value.value+"</option>";
});
//html1+="<br/>";
$("#payment_html").append(html1);


             		}
                


	});
             }

              $(".bank_p").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
		}

		//var objj;
function get_payment_html_(ind)
		{
           
			$("#payment1_html").html('');
			var index1=$("#payment_actual_id").val();
			var index2=$("#payment1_actual_id").val();
			
             if(obj=='0')
             {
             return;
             }
             else
             {
             
             	var objj=obj[index1].item;
                
             	var objj=objj[ind].item;
             
             	var objj=objj[index2].item;
$.each(objj,function(index,value){
 var cl=''; var format='';
                      if(value.type=='Bank')
                      {
                         value.type='text';
                         cl='bank_p';
                         //var format='data-date-format="DD MMMM YYYY"';
                      }
                      if(value.type=='date')
                      {
                     // var format='date-format="DD MMMM YYYY"';
                      }
             		
             $("#payment1_html").append('<br/><label>'+value.value+'<font color="red">*</font> </label><input type="'+value.type+'" '+format+' class="'+cl+'" "'+format+'" name="'+value.value+'"><input type="hidden" name="payment_names[]" value="'+value.value+'">');
             		
  
	});
             }
              $(".bank_p").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
		}

		function set_payment()
		{
         var html='<input type="hidden" name="payment_names[]" value="payment"><select name="payment" id="payment_actual_id" onchange="get_payment_html()"><option value="" selected disabled>Pls Select Payment Method</option>';
$.each(obj,function(index,value){
	html+="<option value='"+index+"'>"+value.value+"</option>";

	});
html+='</select>';
$("#payment").html(html);
		}







       function set_payment_edit()
       {
            var payment_index=payment_values_get.payment;


             var html='<input type="hidden" name="payment_names[]" value="payment"><select name="payment" id="payment_actual_id" onchange="get_payment_html()"><option value="" selected disabled>Pls Select Payment Method</option>';

            $.each(obj,function(index,value){
                    if(index==payment_index)
                    {
                    
                    html+="<option value='"+index+"' selected >"+value.value+"</option>";
                  
                    }
                    else
                    {
                       html+="<option value='"+index+"' >"+value.value+"</option>";   
                    }
    

      });
            html+='</select>';
            
           
$("#payment").html(html);
get_payment_html_edit(payment_index);

       }


       function get_payment_html_edit(index)
            {
                //  $("#payment_html").html('');
                 // $("#payment1_html").html('');
                  var index1=index;
                  
             if(obj=='0')
             {
             return;
             }
             else
             {
                  //alert(obj);

                  var obj1=obj[index1].item;
        var count
                  $.each(obj1,function(indexh,value){
                        //alert(value.value);
                        if(value.item=='0')
                        {
                          var cl='';
                      if(value.type=='Bank')
                      {
                         value.type='text';
                         cl='bank_p';
                      }
                              var vall=''+value.value+'';
                              //alert(vall);
                     $("#payment_html").append('<br/><label>'+value.value+'<font color="red">*</font> </label><input type="'+value.type+'" class="'+cl+'" value="'+payment_values_get[vall]+'" name="'+value.value+'"><input type="hidden" name="payment_names[]" value="'+value.value+'">');
                        }
                        else
                        {
                          var cl='';
                      if(value.type=='Bank')
                      {
                         value.type='text';
                         cl='bank_p';
                      }
                              var payment_index1=payment_values_get.payment1;
                          
                            var vall=''+value.value+'';
                     var html1='<br/><label>'+value.value+'<font color="red">*</font> </label> <input type="'+value.type+'" class="'+cl+'" value="'+payment_values_get[vall]+'" name="'+value.value+'"><input type="hidden" name="payment_names[]" value="'+value.value+'"><br/>';
                              var html1=html1+'<input type="hidden" name="payment_names[]" value="payment1"><label>Select Advance Payment <font color="red">*</font> </label><select name="payment1" id="payment1_actual_id" onchange="get_payment_html_('+index+')"><option value=""  selected disabled>Pls Select Payment</option>';
$.each(value.item,function(index,value){
     // alert(value.value);
      if(index==payment_index1)
      {
  html1+="<option value='"+index+"' selected>"+value.value+"</option>";
 
      }
      else
      {
              html1+="<option value='"+index+"' >"+value.value+"</option>";
      }
    
});
//html1+="<br/>";
//alert(html1);
$("#payment_html").append(html1);
 get_payment_html_edit_(indexh);

                        }
                


      });
             }
              $(".bank_p").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
            }
	
	

function get_payment_html_edit_(ind)
            {
           
                //  $("#payment1_html").html('');
                  var index1=$("#payment_actual_id").val();
                  var index2=$("#payment1_actual_id").val();
                  
             if(obj=='0')
             {
             return;
             }
             else
             {
           
                  var objj=obj[index1].item;
                 
                
                  var objj=objj[ind].item;
                   
                  var objj=objj[index2].item;
                
$.each(objj,function(index,value){
                        var vall=''+value.value+'';
                        var cl='';
                      if(value.type=='Bank')
                      {
                         value.type='text';
                         cl='bank_p';
                      }
             $("#payment1_html").append('<br/><label>'+value.value+'<font color="red">*</font> </label><input type="'+value.type+'" class="'+cl+'" name="'+value.value+'"  value="'+payment_values_get[vall]+'"><input type="hidden" name="payment_names[]" value="'+value.value+'">');
                        
  
      });
             }
              $(".bank_p").autocomplete({
        source: URL+"bank/Get_Item_Info/",
        minLength: 1
      });
            }




