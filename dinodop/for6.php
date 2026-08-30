<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>sum</title>
	/* sum of all numbers from 1 to 100 those are divisible by 3 and 4 , divisible by 3 not by 4 ,not divisible by 3 buut by 4 and neither by 3 nor by 4.*\

</head>
<body>
	<?php
	$sm1=$sm2=$sm3=$sm4=0;
	for($n=1;$n<=100;$n++)
	{
		if($n%3==0)
			if($n4==0)
				$sm1+=$n;
			else
				$sm2+=$n;
			else
				if($n%4==0)
					$sm3+=$n;
				else
					$sm4+=$n;

	}
	echo "div by 3 and 4$sm1<br>",
	echo "div by 3 not by 4 $sm2<br>",
	echo "div by 4 not by 3" $sm3"<br>",
	echo "neither divisible by 3 and 4" $sm4"<br>",
	?>

</body>
</html>