<!-- WRAP END -->
</div>
<!-- FOOTER -->
<div id="footer">

	Copyright &copy; 2012 I All Rights Reserved

</div> 

<!-- FOOTER -->
</body>

<script type="text/javascript">

function blink(selector){

	$(selector).fadeOut('slow', function(){
		$(this).fadeIn('slow', function(){
			blink(this);
		});
	});
}

blink('#noti');
</script>

</html>