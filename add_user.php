<?php 

	include 'auth.php';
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


	<title>Add User</title>

	<link href="css/app.css" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>
	<div class="wrapper">
		<nav id="sidebar" class="sidebar js-sidebar">
			<div class="sidebar-content js-simplebar">
				<a class="sidebar-brand" href="index.html">
          			<span class="align-middle">NewsRoom</span>
        		</a>

				<ul class="sidebar-nav">

					<li class="sidebar-item">
						<a class="sidebar-link" href="dashboard.php">
						<i class="align-middle" data-feather="sliders"></i> <span class="align-middle">Dashboard</span>
						</a>
					</li>

					<li class="sidebar-item active">
						<a class="sidebar-link" href="add_user.php">
								<i class="align-middle" data-feather="user-plus"></i> <span class="align-middle">Add New User</span>
						</a>
					</li>
					<li class="sidebar-item">
						<a class="sidebar-link" href="all_user.php">
								<i class="align-middle" data-feather="users"></i> <span class="align-middle">All Users</span>
						</a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="profile.php">
								<i class="align-middle" data-feather="user"></i> <span class="align-middle">Profile</span>
						</a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="category.php">
							<i class="align-middle" data-feather="folder"></i> <span class="align-middle">Category</span>
						</a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="blank.php">
							<i class="align-middle" data-feather="book"></i> <span class="align-middle">Blank</span>
						</a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="icons-feather.html" target="_blank">
							<i class="align-middle" data-feather="coffee"></i> <span class="align-middle">Icons</span>
						</a>
					</li>
				</ul>

			</div>
		</nav>

		<div class="main">

		<!-- ========Top Header========== -->
		 <?php include 'inc/top_header.php'; ?>
		<!-- ========Top Header========== -->

			<main class="content">
				<div class="container-fluid p-0">

					<h1 class="h3 mb-3">Add a New User</h1>

					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-header">
									<h5 class="card-title mb-0">Add User</h5>
								</div>
								<div class="card-body">

									<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
										<div class="row">
											<div class="col-md-6">

												<label for="name" class="form-label">Name</label>
												<input type="text" class="form-control" id="name" name="name">

												<label for="email" class="form-label mt-3">Email</label>
												<input type="email" class="form-control" id="email" name="email">

												<label for="phone" class="form-label mt-3">Phone</label>
												<input type="text" class="form-control" id="phone" name="phone">

												<label for="password" class="form-label mt-3">Password</label>
												<input type="password" class="form-control" id="password" name="password">

												<input type="submit" value="Add User" class="btn btn-success mt-3" name="add_user">


											</div>
											<div class="col-md-6">

												
												<label for="re_password" class="form-label">Re-Password</label>
												<input type="password" class="form-control" id="re_password" name="re_password">

												<label for="Role" class="form-label mt-3">Role</label>
												<select class="form-select" id="Role" name="role">
													<option value="">Select Role</option>
													<option value="1">Admin</option>
													<option value="2">Editor</option>
													<option value="3">Author</option>
												</select>

												<label for="status" class="form-label mt-3">Status</label>
												<select class="form-select" id="status" name="status">
													<option value="">Select Status</option>
													<option value="1">Active</option>
													<option value="0">Inactive</option>
												</select>


											</div>
										</div>
									</form>

									<?php

										if(isset($_POST['add_user'])){

											$name       = $_POST['name'];
											$email      = $_POST['email'];
											$phone      = $_POST['phone'];
											$password   = $_POST['password'];
											$re_password= $_POST['re_password'];
											$role       = $_POST['role'];
											$status     = $_POST['status'];

											if($password != $re_password){
												echo "<p class='text-danger mt-2'>Password and Re-Password do not match.</p>";
											}else{

												$hash_pass = password_hash($password, PASSWORD_DEFAULT);

												$sql = "INSERT INTO user(name,email,phone,password,role,status,join_date)
												VALUES( '$name','$email','$phone','$hash_pass','$role','$status',CURDATE() )";

												$result = $conn->query($sql);

												if($result){
													echo "<p class='text-success mt-2'>User Added Successfully</p>";
												}else{
													echo "<p class='text-danger mt-2'>Error: ".$conn->error."</p>";
												}

											}

										}

									?>

								</div>
							</div>
						</div>
					</div>

				</div>
			</main>

		</div>
	</div>

	<script src="js/app.js"></script>

</body>

</html>