<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>multiplication</title>
</head>
<body>
	<form method="POST">
		<input type="number" name="t1" placeholder="Enter a numbre"><br><br>
		<input type="submit" name="b2" value="multiplication Table">
		<?php
		if(isset($_POST['b1']))
		{
			$a=$_POST['t1'];
			for($b=1;$b<=10;$b++)
			{
				$c=$a*$b;
				echo "<br>".$a."*".$b."=".$c;
			}
		}
		?>

	</form>
	
</body>
</html>