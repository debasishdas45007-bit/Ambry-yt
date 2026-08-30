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
				<input type="number" name=t2 placeholder="2nd No."><br><br>
			</div>

			<div id="col">
				<button name=b1>></button><button name="b2"><</button><button name="b3">>=</button><br><br>
				<button name="b4"><=</button><button name="b5">==</button><button name ="b6">!=</button>
			</div>


			<div id ="col">
				<?php
					$a=$_POST['t1'];
					$b=$_POST['t2'];
					if(isset($_POST['b1']))
					
					{
							if(empty($a) || empty($b))
								echo "<b>Text field canot be left blank</b>";
							else
							{
							if($a>$b)
								echo "<b>True</b>";
							else
								echo "<b>False</b>"; 

							} 
					}

					if(isset($_POST['b2']))
					
					{
							if(empty($a) || empty($b))
								echo "<b>Text field canot be left blank</b>";
							else
							{
							if($a<$b)
								echo "<b>True</b>";
							else
								echo "<b>False</b>"; 

							} 
					}

					if(isset($_POST['b3']))
					
					{
							if(empty($a) || empty($b))
								echo "<b>Text field canot be left blank</b>";
							else
							{
							if($a>=$b)
								echo "<b>True</b>";
							else
								echo "<b>False</b>"; 


							} 
					}

					if(isset($_POST['b4']))
					{

						
							if(empty($a) || empty($b))
								echo "<b>Text field canot be left blank</b>";
							else
							{
							if($a<=$b)
								echo "<b>false</b>";
							else
								echo "<b>True</b>"; 
							}
					}

					if(isset($_POST['b5']))
					{
					
							
							if(empty($a) || empty($b))
								echo "<b>Text field canot be left blank</b>";
							else
							{
							if($a==$b)
								echo "<b>True</b>";
							else
								echo "<b>False</b>"; 
							} 
					}

					if(isset($_POST['b6']))
					
					{
							
							if(empty($a) || empty($b))
								echo "<b>Text field canot be left blank</b>";
							else
							{
							if($a!=$b)
								echo "<b>True</b>";
							else
								echo "<b>False</b>"; 

							} 
					}

					

					?>
			</div>

		</div>
		
	</div>	
	</form>

</body>
</html>