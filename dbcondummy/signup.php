<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>SignIn</title>
<style>
body { 
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #74ebd5, #ACB6E5);
    font-family: Arial, sans-serif; 
}
.container {
    background: white;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    width: 300px;
    animation: fadeIn 1s ease-in-out;
}
input {
    width: 90%;
    padding: 10px;
    margin: 10px 0;
    border: 2px solid #4CAF50;
    border-radius: 10px;
    outline: none;
    transition: 0.3s;
}
input:focus{
    border-color: #2196F3;
    box-shadow: 0 0 8px #2196F3;
    transform: scale(1.05);
}
button{
    width: 100%;
    padding: 10px;
    margin: 5px 0;
    border: none;
    border-radius: 10px;
    background: #f44336;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}
button:hover{
    background: #45a049;
    transform: translateY(-3px);
    box-shadow: 0 5px 10px rgba(0,0,0,0.2);
}
/* Animation */
@keyframes fadeIn{
    from{
        opacity: 0;
        transform: translateY(-30px);
    }
    to{
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
</head>
<body>

<div class="container">
<h2>Signup</h2>

<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="signup">Signup</button>
<a href="login.php"><button type="button">Login</button></a>
</form>

<?php
if(isset($_POST['signup'])) {
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $sql = "INSERT INTO users (username, email, password)
            VALUES ('$user', '$email', '$pass')";

    if($conn->query($sql)) {
        echo "Signup successful!";
        header("Location: login.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

</div>
</body>
</html>