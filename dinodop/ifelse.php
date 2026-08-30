<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<form method="POST">
		Enter  Name:<input type="text" name="t1"><br><br>
		select your Gender:<input type="radio" value="m" name = t2>male
		<input type="radio" value="f" name = t2>female<br><br>

		Salary:<input type="number" name="t3"><br><br>
				<input type="submit" value="check" name="b1" >
		</form>
<?php
$nm=$_POST['t1'];
$gn=$_POST['t2'];
$sl-$_POST['t3'];
if(isset($_POST['b1']))
{
			if($gn=="m")
				$bn=$sl*15/100;
			else
				$bn=$sl*20/100;
				
				$Tot=$sl+$bn;
				echo "Name:".$nm."<br>";
				echo "Gender:".$gn."<br>";
				echo "Salary:".$sl."<br>";
				echo "Total:".$tot."<br>";
}
	?>

</body>
</html>