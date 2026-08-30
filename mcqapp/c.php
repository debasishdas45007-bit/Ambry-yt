<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>welcom to my Quiz Application</title>
	<style>
		*{
			font-family:cursive;
		}
		#row{
			display:flex;
		}
		#col2{
			margin-left: 300px;
		}
		h2{
			text-align: center;
			color: burlywood;
		}
		#id1{
			color:lawngreen;
			font-weight: bold;
		}
		#col1{
			background: blanchedalmond;
			width: 70%;
		}
		#col2{
			background: yellowgreen;
			width: 30%;
		}
		h3{
			text-align: center;
			color: gray;
		}
		b{
			color:goldenrod;
		}
	</style>
</head>
<body>
<form method = "POST">
<div id = container>
	<h2>MCQ TEST ON C LANGUAGE</h2>
	<hr colour=blue size="8">
	<div id = "row">
		<div id = "col1">	
			<b>q1. which of the following is capital of  Odisha?</b><br><br>
			<input type="radio" name="q1" value="0"><b id=id1>cuttack<br>
			<input type="radio" name="q1" value="1"><b id=id1> Bhubanerwar<br>
			<input type="radio" name="q1" value="2"><b id=id1> Puri<br>
			<input type="radio" name="q1" value="3"><b id=id1> Dhenkanal<br>
		</div>
		<div id = "col2">
			<?php
				$rs1=0;
				if(isset($_POST['b1']))
				{
					$r1=$_POST['q1'];
					if($r1==1)
						$rs1+=2;
					else
						$rs1+=0;

					echo"<h3>".$rs1."</h3>";
				}
			?>
		</div>
	</div>
	<div id = "row">
		<div id = "col1">	
			<b>q2. which of the following is capital of Bihar?</b><br><br>
			<input type="radio" name="q2" value="1"><b id=id1>Patna<br>
			<input type="radio" name="q2" value="0"><b id=id1>Bhubanerwar<br>
			<input type="radio" name="q2" value="0"><b id=id1>Puri<br>
			<input type="radio" name="q2" value="0"><b id=id1>Dhenkanal<br>
		</div>
		<div id = "col2">
			<?php
				$rs2=0;
				if(isset($_POST['b1']))
				{
					$r2=$_POST['q2'];
					if($r2==1)
						$rs2+=2;
					else
						$rs2+=0;

					echo"<h3>".$rs2."</h3>";
				}
			?>
		</div>
	</div>
<?php
	$total=$rs1+$rs2;
?>
</div>
<input type="submit" name="b1" value="submit">
<?php
	echo $total;
?>
</form>
</body>
</html>