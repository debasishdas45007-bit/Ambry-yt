<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<form method = "POST">
		<input type ="submit" value="red" name ="b1">
		<input type ="submit" value="blue" name ="b2">
		<input type ="submit" value="green" name ="b3">

</form>
</body>
</html>
<?php
if(isset($_POST['b1']))
	echo "<font colour=red>lakshya";
if(isset($_POST['b2']))
	echo "<font colour=blue>lakshya";
if(isset($_POST['b3']))
	echo "<font colour=green>lakshya";
?>