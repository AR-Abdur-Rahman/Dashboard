
<!-- =========db connection========= -->
<?php 
include 'auth.php';
include 'inc/db.php';
?>
<!-- =========db connection========= -->

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="shortcut icon" href="img/icons/icon-48x48.png" />


	<title>Inactive User</title>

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

					<li class="sidebar-item">
						<a class="sidebar-link" href="add_user.php">
								<i class="align-middle" data-feather="user-plus"></i> <span class="align-middle">Add New User</span>
						</a>
					</li>
					<li class="sidebar-item active">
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

					<h1 class="h3 mb-3">Inactive User</h1>

					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-header">
									<h5 class="card-title mb-0">Manage User</h5>
								</div>
								<div class="card-body">

								<div class="row">
									<div class="col-md-12">
										<table class="table table-striped">
											<tr>
												<th>Sl</th>
												<th>Profile</th>
												<th>Name</th>
												<th>Email</th>
												<th>Phone</th>
												<th>Role</th>
												<th>Status</th>
												<th>Join Date</th>
												<th>Action</th>
											</tr>

											<?php
											$sql = "SELECT * FROM user WHERE role = 3 AND status = 2";
											$result = $conn->query($sql);

											if($result->num_rows == 0){
												echo "<p class='text-danger'>No inactive authors found</p>";
											}else{

											$serial = 1;

											while($row = $result->fetch_assoc()){
											?>
											<tr>

												<td><?php echo $serial++; ?></td>

												<td>
													<img src="uploads/<?php echo $row['profile']; ?>" width="40" height="40" style="border-radius:50%;">
												</td>

												<td><?php echo $row['name']; ?></td>
												<td><?php echo $row['email']; ?></td>
												<td>
													<?php 
														if (empty($row['phone'])) {
															echo '----';
														}else {
															echo $row['phone'];
														}
													?>
												</td>

												<td>
													<?php
													if($row['role'] == 1){
														echo "Admin";
													}elseif($row['role'] == 2){
														echo "Editor";
													}else{
														echo "Author";
													}
													?>
												</td>

												<td>
													<?php
													if($row['status'] == 1){
														echo '<span class="badge bg-success">Active</span>';
													}else{
														echo '<span class="badge bg-danger">Inactive</span>';
													}
													?>
												</td>

												<td><?php echo $row['join_date']; ?></td>

												<td>
													<a href="edit_user.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary"><i class="align-middle" data-feather="edit"></i></a>

													<a href="delete_user.php?id=<?php echo $row['id']; ?>" 
													class="btn btn-sm btn-danger"
													onclick="return confirm('Are you sure?')"><i class="align-middle" data-feather="delete"></i></a>
												</td>

											</tr>

											<?php } } ?>
										</table>
									</div>
								</div>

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