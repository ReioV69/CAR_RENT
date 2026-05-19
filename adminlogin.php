<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://phptutorial.net/app/css/style.css">
    <title>Login</title>
</head>
<body>

 <?php
 include('config.php');
 
	session_start();
    if($_SERVER["REQUEST_METHOD"] == "POST"){
	

	  //kontrollime kas väljad on täidetud
	if (!empty($_POST['email']) && !empty($_POST['password_hash'])) {
	
    //eemaldame kasutaja sisestusest kahtlase pahna
		$login = $_POST['email'];
		$password = $_POST['password_hash'];

		//kontrollime kas andmebaasis on selline kasutaja ja parool
		$paring = "SELECT id, email, password_hash FROM users WHERE email='$login'";
		$valjund = mysqli_query($yhendus, $paring);
        $rida = mysqli_fetch_assoc($valjund);
        $hash = $rida['password_hash'];
        $hashed_password = password_verify($password, $hash);
		//kui on, siis loome sessiooni ja suuname
		if (!empty($rida) && $hashed_password) {
			$_SESSION['tuvastamine'] = 1;
            $_SESSION['user_id'] = $rida['id'];
			header('Location: admin.php');
            exit();
		} else {
			echo "kasutaja või parool on vale";
		}
	}
    }
    var_dump($_SESSION);
    echo password_hash("Password", PASSWORD_DEFAULT);
 ?>

<main>
    <form method="post">
        <h1>Login</h1>
        <div>
            <input type="text" name="email" placeholder="Email">
        </div>
        <div>
            <label for="password_hash">Password:</label>
            <input type="password" name="password_hash">
        </div>
        <section>
            <button type="submit">Login</button>
            <a href="register.php">Register</a>
        </section>
    </form>
</main>
</body>

</html>