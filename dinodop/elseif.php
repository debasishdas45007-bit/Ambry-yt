<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<form method="POST">
		Enter  Name:<input type="text" name="t1">
		select your Cast:<input type="radio" value="sc" name = t2>SC
		<input type="radio" value="st" name = t2>ST<br><br>
		<input type="radio" value="obc" name = t2>OBC<br><br>
		<input type="radio" value="gen" name = t2>GENERAL<br><br>


		Salary:<input type="number" name="t3"><br><br>
				<input type="submit" value="check" name="b1" >
		</form>
<?php
$nm=$_POST['t1'];
$cs=$_POST['t2'];
if(isset($_POST['b1']))
{
			if($cs=="sc")
				echo "ur fees:Rs.500/-";
			else if($cs=="st");
				 echo "ur fees:Rs.400/-";
			else if($cs=="obc");
				 echo "ur fees:Rs.800/-";
			else 
				echo "ur fees:Rs.1200/-"

				
		}
	?>

</body>
</html>