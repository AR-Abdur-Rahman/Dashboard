<?php

	include 'auth.php';

// DB Connection
require_once 'inc/db.php';

// Update category
if(isset($_POST['edit_category'])) {
	$category_id = $_POST['category_id'];
	$name = $_POST['category_name'];
	$status = $_POST['status'];

	// slug generate
	$slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

	// duplicate check
	$originalSlug = $slug;
	$count = 1;

	while(true){
		$check = "SELECT id FROM category WHERE slug='$slug' AND id != '$category_id'";
		$result = $conn->query($check);

		if($result->num_rows == 0){
			break; // unique slug found
		}

		$slug = $originalSlug . '-' . $count;
		$count++;
	}

	if($conn->query("UPDATE category SET name='$name', slug='$slug', status='$status' WHERE id='$category_id'")){
		header("Location: category.php");
		exit();
	} else {
		die("<h3 class='text-danger mt-2' >Something went wrong: </h3>" . $conn->error);
	}

}

//select category data for edit
if(isset($_GET['id'])) {
	
	$category_id = $_GET['id'];

	$select = "SELECT * FROM category WHERE id='$category_id'";
	$result = $conn->query($select);
	if($result->num_rows == 1){
	
		while($category = $result->fetch_assoc()){;

?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="shortcut icon" href="img/icons/icon-48x48.png" />


	<title> Edit Category</title>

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

					<li class="sidebar-item active">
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

					<h1 class="h3 mb-3"> Edit Category</h1>

					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-header">
									<h5 class="card-title mb-0">Manage Category</h5>
								</div>
								<div class="card-body">

									<div class="row">

										<div class="col-md-5">

											<form action="" method="POST">
												<div class="mt-2">
													<input value="<?php echo $category['id']; ?>" type="hidden" name="category_id">
													<label for="category_name" class="form-label">Name</label>
													<input type="text" class="form-control" id="category_name" name="category_name" value="<?php echo $category['name']; ?>" required>

													<label for="category_slug" class="form-label mt-2">Slug</label>
													<input type="text" class="form-control" id="category_slug" name="category_slug" value="<?php echo $category['slug']; ?>" readonly>

													<label for="status" class="form-label mt-2">Status</label>
													<select class="form-control" id="status" name="status">
														<option value="1" <?php echo ($category['status'] == 1) ? 'selected' : ''; ?>>Publish</option>
														<option value="2" <?php echo ($category['status'] == 2) ? 'selected' : ''; ?>>Draft</option>
													</select>

												</div>

												<button type="submit" name="edit_category" class="btn btn-success mt-3">Update Category</button>
											</form>

											
										</div>

										<div class="col-md-7">

											<table class="table table-striped mb-3">
												<thead>
													<tr>
													<th>SL</th>
													<th>Category Name</th>
													<th>Slug</th>
													<th>Status</th>
													<th>Actions</th>
													</tr>
												</thead>
												<tbody>
													<?php
													$sql = "SELECT * FROM category ORDER BY id DESC";
													$result = $conn->query($sql);

													$sl = 1;
													if($result->num_rows > 0){
														while($row = $result->fetch_assoc()){
															?>
															<tr>
															<td><?php echo $sl++; ?></td>
															<td><?php echo htmlspecialchars($row['name']); ?></td>
															<td><?php echo htmlspecialchars($row['slug']); ?></td>
															<td>
																<?php 

																	if($row['status'] == 1){
																		echo '<span class="badge bg-success">Publish</span>';
																	} else {
																		echo '<span class="badge bg-secondary">Draft</span>';
																	}

																?>
															</td>
															<td>
																<a href="edit_category.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary"><i class="align-middle" data-feather="edit"></i></a>
																<a href="delete_category.php?id=<?php echo $row['id']; ?>" 
																class="btn btn-sm btn-danger" 
																onclick="return confirm('Are you sure to delete this category?');"><i class="align-middle" data-feather="delete"></i></a>
															</td>
															</tr>
															<?php
														}
													} else {
														echo '<tr><td colspan="4" class="text-center">No Categories Found</td></tr>';
													}
													?>
												</tbody>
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

<?php

		}

	} else {
		die("Category not found.");
	}


}else{
	// Redirect if no ID provided
	header("Location: category.php");
	exit();
}

?>