
	<form method="POST">
		<input type="Number" name="t1" placeholder="Enter an number"><br><br>
		<input type = "submit" value=check name="b1">
	</form>

	<?php
	// write a program to input a number check wheather it is prime or not.

	

		if (isset($_POST['b1']))
		{
			$n=$_POST["t1"];
			$ctr=0;
			$a=1;
			while($a<=$n)
			{
				if ($n % $a==0) {
					$ctr++;
				$a++;
			}
			if ($ctr == 2)
				echo "$n is a prime";
			else 
				echo "$n is not a prime";
			
		}
	?>

	