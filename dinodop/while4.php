<html>
<body>
<form method="POST">
		<input type="Number" name="t1" placeholder="Enter an number"><br><br>
		<input type = "submit" value=check name="b1">
	</form>
	<?php
// write a programm to check a number is perfect or not. 
	

		if (isset($_POST['b1']))
		{
			$sm=0;
			$n=$_POST["t1"];
			$a=1;
			while($a<$n)
			{
				if ($n % $a==0) {
					$sm+=$a;
				$a++;
			}
			if ($sm == $n)
				echo "$n is a perfect";
			else 
				echo "$n is not a perfect";
			
		}
	?>
</body>
</html>
