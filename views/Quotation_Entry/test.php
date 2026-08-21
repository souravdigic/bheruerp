<?php  






$arr = array();

$cnt = 0;
foreach($this->values as $key)
{
	$cnt++;
	if($cnt>10)
	{
		
		array_push($arr,$key);
	}
	
	
}

echo '<pre>';
print_r($arr);
echo '</pre>';
die();

?>