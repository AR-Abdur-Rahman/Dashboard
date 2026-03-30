<?php
session_start();
include 'inc/db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="shortcut icon" href="img/icons/icon-48x48.png" />


	<title>Sign Up</title>

	<link href="css/app.css" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>
	<main class="d-flex w-100">
		<div class="container d-flex flex-column">
			<div class="row vh-100">
				<div class="col-sm-10 col-md-8 col-lg-6 col-xl-5 mx-auto d-table h-100">
					<div class="d-table-cell align-middle">

						<div class="text-center mt-4">
							<h1 class="h2">Get started</h1>
							<p class="lead">
								Start creating the best possible user experience for you customers.
							</p>
						</div>

						<div class="card">
							<div class="card-body">
								<div class="m-sm-3">
									<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
										<div class="mb-3">
											<label class="form-label">Full name</label>
											<input class="form-control form-control-lg" type="text" name="name" placeholder="Enter your name" required/>
										</div>
										<div class="mb-3">
											<label class="form-label">Email</label>
											<input class="form-control form-control-lg" type="email" name="email" placeholder="Enter your email" required/>
										</div>
										<div class="mb-3">
											<label class="form-label">Password</label>
											<input class="form-control form-control-lg" type="password" name="password" placeholder="Enter password" required />
										</div>
										<div class="mb-3">
											<label class="form-label">Re-password</label>
											<input class="form-control form-control-lg" type="password" name="r-password" placeholder="Enter password" required />
										</div>
										<div class="d-grid gap-2 mt-3">
											<button type="submit" name="submit" class="btn btn-lg btn-primary">Sign up</button>
										</div>
									</form>
<?php

if(isset($_POST['submit'])){

    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $rpass    = $_POST['r-password'];

    // password match check
    if($password == $rpass){

			$c_pass = md5($password);

		    // email check
			$check = "SELECT * FROM user WHERE email='$email'";
			$result = $conn->query($check);

			if($result->num_rows > 0){
				echo "<p class='text-danger'>Email already exists</p>";
				exit;
			}

			// ✅ Insert Query (auto id, so no need to insert id)
			$insert = "INSERT INTO user(name, email, password, join_date) VALUES('$name', '$email', '$c_pass', now() )";

			if($conn->query($insert)){

				// last inserted id
				$user_id = $conn->insert_id;

				$getUser = $conn->query("SELECT * FROM user WHERE id='$user_id'");
				$user = $getUser->fetch_assoc();

				// ✅ admin হলে auto login
				if($user['role'] == 1){

					$_SESSION['id']    = $user['id'];
					$_SESSION['name']  = $user['name'];
					$_SESSION['email'] = $user['email'];
					$_SESSION['role']  = $user['role'];

					header("Location: dashboard.php");
					exit;

				} else {
					echo "<p class='text-success mt-3'>Registered successfully! <span class='text-danger mt-3'>Admin approval required</span></p>";
				}

			} else {
				echo "<p class='text-danger'>Insert failed</p>";
			}

    }else{
		echo "<p class='text-danger mt-3'>Password not matched</p>";
        exit;
	}

}
?>
								</div>
							</div>
						</div>
						<div class="text-center mb-3">
							Already have account? <a href="index.php">Log In</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>

	<script src="js/app.js"></script>

</body>

</html>