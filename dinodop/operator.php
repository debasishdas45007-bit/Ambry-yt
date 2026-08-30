<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>RELATIONAL OPERATOR</title>
	<style type="text/css">
		#row{
			display: flex;
		}
		#col{
			width: 33%;
		}
		button{
			margin-left: 50px;
			width: 70px;
			background: cyan;
			color: red;
			border-radius: 5px;
			font-size: 20px;
		}
		input{
			background: skyblue;
			color: brown;
			font-size: 15px;
			border-radius: 5px;

		}
		b{
			font-size: 20px;
			color: red;

		}
		input:hover{
			background: navy;
			color: yellow;
		}
	</style>
</head>
<body>
	<form method="POST">
	<div id="container">
		<div id="row">
			<div id="col">
				<input type="number" name=t1 placeholder="1st No."><br><br>

			<div id="col">
				<button name=b1>
				</div>


			<div id ="col">
				<?php
					$a=$_POST['t1'];
					if(isset($_POST['b1']))
					{
						echo "<b>After post increment".$a++."</b>"

					}
					if(isset($_POST['b2']))
					{
						echo "<b>After post decrement".$a--."</b>"
					}
					if(isset($_POST['b1']))
					{
						echo "<b>After pre increment".++$a."</b>"
					}
					if(isset($_POST['b1']))
					{
						echo "<b>After pre decrement".--$a."</b>"
					}
					
					
			?>

							
				</div>

		</div>
		
	</div>	
	</form>

</body>
</html>