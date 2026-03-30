<?php
include 'auth.php';
include 'inc/db.php';

$user_id = $_SESSION['id'];

// current user data
$query = "SELECT * FROM user WHERE id='$user_id'";
$result = $conn->query($query);
$user = $result->fetch_assoc();


// update profile
if(isset($_POST['update_profile'])){

	$name    = mysqli_real_escape_string($conn, $_POST['name']);
	$phone   = mysqli_real_escape_string($conn, $_POST['phone']);
	$address = mysqli_real_escape_string($conn, $_POST['address']);
	$bio     = mysqli_real_escape_string($conn, $_POST['bio']);
	$fb      = mysqli_real_escape_string($conn, $_POST['fb']);
	$in      = mysqli_real_escape_string($conn, $_POST['in']);

	// image
	$image_name = $_FILES['profile']['name'];
	$tmp_name   = $_FILES['profile']['tmp_name'];

	if(!empty($image_name)){
		move_uploaded_file($tmp_name, "uploads/img/".$image_name);

		$sql = "UPDATE user SET 
			name='$name',
			phone='$phone',
			address='$address',
			Bio='$bio',
			fb='$fb',
			`in`='$in',
			profile='$image_name'
			$pass_sql
			WHERE id='$user_id'";
	}else{
		$sql = "UPDATE user SET 
			name='$name',
			phone='$phone',
			address='$address',
			Bio='$bio',
			fb='$fb',
			`in`='$in'
			$pass_sql
			WHERE id='$user_id'";
	}

	$conn->query($sql);

	header("Location: profile.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="shortcut icon" href="img/icons/icon-48x48.png" />


	<title>Edit profile</title>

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
						<a class="sidebar-link" href="profile.php active">
							<i class="align-middle" data-feather="user"></i> <span class="align-middle">Profile</span>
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

					<h1 class="h3 mb-3">Edit Profile</h1>

					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-header">
									<h5 class="card-title mb-0">Manage User</h5>
								</div>
								<div class="card-body">
                                    
                                    <form method="POST" enctype="multipart/form-data">
                                        <div class="row">

                                            <div class="col-md-6">
                                                <label for="profile" class="form-label">Profile Image</label> <br>
                                                <!-- Image -->
                                                <input type="file" name="profile" onchange="previewImage(event)"> <br> <br>
                                                <img id="preview" src="uploads/img/<?php echo $user['profile'] ?? 'default.png'; ?>" width="100"><br><br>

                                                <!-- Name -->
                                                <label for="name" class="form-label">Name</label>
                                                <input type="text" name="name" id="name" class="form-control" value="<?php echo $user['name']; ?>" placeholder="Name">

                                                <!-- LinkedIn -->
                                                <label for="in" class="form-label">LinkedIn</label>
						                        <input type="text" name="in" id="in" class="form-control" value="<?php echo $user['in']; ?>" placeholder="LinkedIn Link">
                                                
                                                <button type="submit" name="update_profile" class="btn btn-success mt-3" >Update Profile</button>

                                            </div>

                                            <div class="col-md-6">

                                                <!-- Phone -->
                                                <label for="phone" class="form-label">Phone</label>
                                                <input type="text" name="phone" id="phone" class="form-control" value="<?php echo $user['phone']; ?>" placeholder="Phone">

                                                <!-- Facebook -->
                                                <label for="fb" class="form-label mt-2">Facebook</label>
                                                <input type="text" name="fb" id="fb" class="form-control" value="<?php echo $user['fb']; ?>" placeholder="Facebook Link">

                                                <!-- Address -->
                                                <label for="address" class="form-label">Address</label>
                                                <textarea name="address" id="address" class="form-control" placeholder="Address"><?php echo $user['address']; ?></textarea>

                                                <!-- Bio -->
                                                <label for="bio" class="form-label mt-2">Bio</label>
                                                <textarea name="bio" id="bio" class="form-control" placeholder="Bio"><?php echo $user['bio']; ?> </textarea>

                                            </div>
                                        </div>
                                    </form>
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