<?php include 'db.php';?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>welcome to database connective program</title>
</head>
<body>
<form method="post">
	Name of student: <input type="text" name="t1"><br><br>
    Date of Birth : <input type="Date" name="t2"><br><br>
    Gender : <input type="radio" name="t3" value="M">Male
    Gender : <input type="radio" name="t3" value="F">Femail<br><br>
    java : <input type="number" name="t4"min=0 max=20>
    POM : <input type="number" name="t5"min=0 max=20>
    Eng : <input type="number" name="t6"min=0 max=20><br><br>
    CF : <input type="number" name="t7"min=0 max=20>
    RS : <input type="number" name="t8"min=0 max=20>
    MP : <input type="number" name="t9"min=0 max=20><br><br>



	<input type="submit" name="b1" value="Add record">
    <input type="submit" name="b2" value="Display records"><br><br>
    Select an ID to Search: <input type="text" name="t3">
    <!-- <input type="submit" name="b3" value="Search"> -->

</form>
<?php
	if(isset($_POST['b1']))
	{
		$nm = $_POST['t1'];
		$DOB = $_POST['t2'];
        $Gender = $_POST['t3'];
        $Java = $_POST['t4'];
        $POM = $_POST['t5'];
        $CF = $_POST['t7'];
        $ENG = $_POST['t8'];
        $MP = $_POST['t9'];
        $RS = $_POST['t10'];
        

		// if(empty($nm)|| empty($br))
		// {
		// 	echo "Error: Name and branch cannot be empty";
		// }
		// else{

		$qry = "INSERT INTO tab1 (name,DOB,Gender, Java,POM,CF,ENG,MP  ) VALUES ('$nm','$DOB','$Gender','$Java','$POM','$CF','$ENG','$MP',)";
		if($conn->query($qry) === TRUE)
		{
			echo "Record Added Successfully";
		}
		else{
			echo "Error: " . $conn->error;
		}
	}

    // }
    if(isset($_POST['b2']))
    {
        $qry = "SELECT * FROM tab1";
        $result = $conn->query($qry);
        if($result->num_rows > 0)
        {   
            echo "<h2>Stored Records:</h2>";
            echo "<table border='1' cellpadding = '10'>";
            echo "<tr><th>ID</th><th>Name</th><th>DOB</th><th>Gender</th><th>Java</th><th>POM</th><th>CF</th><th>ENG</th><th>MP</th><th>RS</th><th>Action</th></tr>";
            while($row = $result->fetch_assoc())
            {
                echo "<tr>" ;
                echo "<td>" . $row['Id'] . "</td>";
                echo "<td>" . $row['Name'] . "</td>";
                echo "<td>" . $row['DOB'] . "</td>";
                echo "<td>" . $row['Gender'] . "</td>";
                echo "<td>" . $row['Java'] . "</td>";
                echo "<td>" . $row['POM'] . "</td>";
                echo "<td>" . $row['CF'] . "</td>";
                echo "<td>" . $row['ENG'] . "</td>";
                echo "<td>" . $row['MP'] . "</td>";
                echo "<td>" . $row['RS'] . "</td>";
                echo "<td>
                    <form method='POST'
                        onsubmit=\"return confirm('Sure to delete?');\">
                        <input type='hidden' name='did' value='" . $row['Id'] ."'>
                        <input type='submit' name='b4' value='Delete'>
                    </form>
                    </td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        else{
            echo "No records found";
        }
    }
    if(isset($_POST['b4']))
    {
        $id = $_POST['did'];
        $qry = "DELETE FROM tab1 WHERE ID = $id";
        if($conn->query($qry) === TRUE)
        {
            echo "Record no $id Deleted Successfully";
        }
        else{
            echo "Error: " . $conn->error;
        }
    }


?>
</body>
</html>