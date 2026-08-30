<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>sum</title>
</head>
<body>
	<?php
	$sm=0;
	for($n=111;$n>=11;$n--)
	{
		if($n%2==0) 
			$sm+=$n;

	}
echo "the sum is".$sm;
?>

</body>
</html>
