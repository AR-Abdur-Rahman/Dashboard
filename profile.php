<?php
include 'auth.php';
include 'inc/db.php';

$user_id = $_SESSION['id'];

$query = "SELECT * FROM user WHERE id='$user_id'";
$result = $conn->query($query);
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>Profile</title>

	<link href="css/app.css" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>
	<div class="wrapper">

		<!-- Sidebar -->
		<nav id="sidebar" class="sidebar js-sidebar">
			<div class="sidebar-content js-simplebar">
				<a class="sidebar-brand" href="#">
          			<span class="align-middle">NewsRoom</span>
        		</a>

				<ul class="sidebar-nav">

					<li class="sidebar-item">
						<a class="sidebar-link" href="dashboard.php">
							<i data-feather="sliders"></i> Dashboard
						</a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="add_user.php">
							<i data-feather="user-plus"></i> Add User
						</a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="all_user.php">
							<i data-feather="users"></i> All Users
						</a>
					</li>

					<li class="sidebar-item active">
						<a class="sidebar-link" href="profile.php">
							<i data-feather="user"></i> Profile
						</a>
					</li>

					<li class="sidebar-item">
						<a class="sidebar-link" href="category.php">
							<i class="align-middle" data-feather="folder"></i> <span class="align-middle">Category</span>
						</a>
					</li>

				</ul>
			</div>
		</nav>

		<!-- Main -->
		<div class="main">

			<!-- Top Header -->
			<?php include 'inc/top_header.php'; ?>

			<main class="content">
				<div class="container-fluid p-0">

					<h1 class="h3 mb-3">Profile</h1>

					<div class="row">

						<div class="col-md-12 col-xl-12 justify-content-center text-center">
							<div class="card text-center">

								<div class="card-body">

									<!-- Profile Image -->
									<img src="uploads/img/<?php echo $user['profile'] ?? 'default.png'; ?>" 
									class="rounded-circle mb-3" width="120" height="120">

									<!-- Name -->
									<h4><?php echo $user['name']; ?></h4>

									<!-- Role -->
									<p class="text-muted">
										<?php 
											if($user['role'] == 1){

												echo "Admin";

											}elseif($user['role'] == 2){

												echo "Editor";

											}elseif($user['role'] == 3){
												echo "Author";
											}
										?>
									</p>

									<!-- Edit Button -->
									<a href="edit_profile.php" class="btn btn-success btn-sm">Edit Profile</a>

								</div>

								<hr>

								<div class="card-body text-center">

									<h5>About</h5>

									<p><strong>Address:</strong> <?php echo $user['address'] ?? 'Not set'; ?></p>
									<p><strong>Bio:</strong> <?php echo $user['bio'] ?? 'No bio added'; ?></p>
									<p><strong>Phone:</strong> <?php echo $user['phone'] ?? 'Not set'; ?></p>

								</div>

								<hr>

								<div class="card-body text-center">

									<h5>Social Links</h5>

									<p>
										<a href="<?php echo $user['fb'] ?? '#'; ?>" target="_blank">Facebook</a>
									</p>

									<p>
										<a href="<?php echo $user['in'] ?? '#'; ?>" target="_blank">LinkedIn</a>
									</p>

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