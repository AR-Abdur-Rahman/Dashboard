<?php
// DB Connection
include 'inc/db.php';
ob_start();
session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="shortcut icon" href="img/icons/icon-48x48.png" />

	<title>Sign In</title>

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
							<h1 class="h2">Welcome back!</h1>
							<p class="lead">
								Sign in to your account to continue
							</p>
						</div>

						<div class="card">
							<div class="card-body">
								<div class="m-sm-3">
									<form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
										<div class="mb-3">
											<label class="form-label">Email</label>
											<input class="form-control form-control-lg" type="email" name="email" placeholder="Enter your email" required />
										</div>
										<div class="mb-3">
											<label class="form-label">Password</label>
											<input class="form-control form-control-lg" type="password" name="password" placeholder="Enter your password" required />
										</div>

										<div class="d-grid gap-2 mt-3">
											<button type="submit" name="submit" class="btn btn-lg btn-primary">Sign in</button>
										</div>
									</form>
									<?php
										if(isset($_POST['submit'])){

											$email    = $_POST['email'];
											$password = md5($_POST['password']); // তোমার DB MD5 hashed

											$query  = "SELECT * FROM user WHERE email='$email'";
											$result = $conn->query($query);

											if($result->num_rows < 1){
												echo "<p class='text-danger mt-3'> Your EMAIL is wrong </p>";
											} else {

												$user = $result->fetch_assoc();

												if($password == $user['password']){

													if($user['role'] != 1){ // ❌ check admin role
														echo "<p class='text-danger mt-3'> Only Admin can login </p>";
														exit;
													}

													// session
													$_SESSION['id']        = $user['id'];
													$_SESSION['profile']   = $user['profile'];
													$_SESSION['name']      = $user['name'];
													$_SESSION['email']     = $user['email'];
													$_SESSION['phone']     = $user['phone'];
													$_SESSION['role']      = $user['role'];
													$_SESSION['status']    = $user['status'];
													$_SESSION['join_date'] = $user['join_date'];

													header("Location: dashboard.php");
													exit;

												} else {
													echo "<p class='text-danger mt-3'> Your PASSWORD is wrong </p>";
												}
											}
										}
									?>
								</div>
							</div>
						</div>
						<div class="text-center mb-3">
							Don't have an account? <a href="sign-up.php">Sign up</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</main>

	<script src="js/app.js"></script>

</body>

</html>
<?php
ob_end_flush();

?>