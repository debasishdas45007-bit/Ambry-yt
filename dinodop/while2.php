<<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	
	<form method="POST">
		<input type="Number" name="t1" placeholder="Enter an number"><br><br>
		<input type = "submit" value="Reverse" name="b1">

	<?php
	//write a program to input  a number and reverse it.

		if (isset($_POST['b1']))
		{
			$n=$_POST["t1"];
			$rs=0;
			while($n>1)
			{
				$rm=$n % 10;
				$rs = $rs *10 + $rm;
				$n=(int)$n/10;
			}
		}
		echo "Result ".$rs;

	?>

			</form>

</body>
</html>
