<label>Price </label><input type="text" id="price_input" value="5"><br/>
	<label>Currency </label><select id="currency_select"><option id="62">USD</option></select><br/>
	<label>From </label>
	<select id="From_Num">
		<option value="1">1</option>
		<option value="2">2</option>
		<option value="3">3</option>
		<option value="4">4</option>
		<option value="5">5</option>
		<option value="6">6</option>
		<option value="7">7</option>
		<option value="8">8</option>
		<option value="9">9</option>
		<option value="10">10</option>
	</select>
	<br/>
	<label>To </label>
	<select id="To_Num">
		<option value="1">1</option>
		<option value="2">2</option>
		<option value="3">3</option>
		<option value="4">4</option>
		<option value="5">5</option>
		<option value="6">6</option>
		<option value="7">7</option>
		<option value="8">8</option>
		<option value="9">9</option>
		<option value="10">10</option>
	</select>
	<br/>
	<label>Per </label><input type="text" id="per_input" value="1"><br/>
	<a href="#" id="show_res" onclick="">Show</a>

	<div id="show_res_div">HI</div>

</form>
<!-- <script src="http://pure.github.io/pure/libs/pure.js"></script>
   -->
  <!-- <div>
    Hello <span></span>
  </div> -->
 
 
  <script type="text/javascript">
	  $(document).ready(function () {
	  	$(document).on('click','#show_res',function() {
	  		var From_Num = $('#From_Num').val();
	  		var To_Num = $('#To_Num').val();
		  	$('#show_res_div').html('<div id="new_row"></div>');
		    var price_input = $('#price_input').val();
		    var currency_select = $('#currency_select').val();
		     var per_input = $('#per_input').val();
		    
		    for (var i = From_Num; i < To_Num; i++) {
		    	
		       $('#new_row').append('<div>$ '+price_input*per_input+'</div>');
		    }
	  		
	  	});
	  });

   /* var data = {
      'who': 'BeeBole!'
    },
      directive = {
      'span': 'who' //look for the SPAN, set its text to the value of property 'who'
    };

    //render the template
    $p('div').render( data, directive );*/

  </script>