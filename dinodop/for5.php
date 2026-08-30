<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>sum</title>
</head>
<body>
	<?php
	$sm1=0;
	$sm2=0;
	for($n=1;$n<=50;$n++)
	{
		if($n%2==0)
			$sm1+=$n;
	}
	echo "the sum of even is".$sm1;

	for($n=1;$n<=50;$n++)
	{
		if($n%2!==0)
			$sm2+=$n;

	}
	echo "the sum of odd is".$sm2;
	?>

</body>
</html>