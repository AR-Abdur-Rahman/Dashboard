<!-- =========db connection========= -->
<?php 
include 'auth.php';
include 'inc/db.php';


//user update 

    if(isset($_POST['update_user'])){

		$name    	= $_POST['name'];
		$email   	= $_POST['email'];
		$phone   	= $_POST['phone'];
		$role    	= $_POST['role'];
		$status  	= $_POST['status'];
		$password 	= $_POST['password'];
		$e_id 		= $_GET['id'];

        if(!empty($password)){

           $hash_pass = password_hash($password,PASSWORD_DEFAULT);

            $update = "UPDATE user SET name='$name', email='$email', phone='$phone', password='$hash_pass',role='$role', status='$status' WHERE id=$e_id";

           }else{

            $update = "UPDATE user SET  name='$name', email='$email', phone='$phone', role='$role', status='$status' WHERE id=$e_id";

            }

			if( $conn -> query($update)){

				header("Location: all_user.php");
				exit();

			}else{

				die("<h3 class='text-danger mt-2' >Something went wrong: </h3>" . $conn->error);

			}

        }

// select user for edit
if(isset($_GET['id'])){

	$e_id = $_GET['id'];

	// fetch user data
    $sql = "SELECT * FROM user WHERE id=$e_id";
    $result = $conn->query($sql);
	if($result -> num_rows > 0 ){
    while($row = $result->fetch_assoc()){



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


	<title>All User</title>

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

					<h1 class="h3 mb-3">Edit User</h1>

					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-header">
									<h5 class="card-title mb-0">Manage User</h5>
								</div>
								<div class="card-body">

                                    <form method="post">

                                        <div class="row">

                                            <div class="col-md-6">

                                                <label class="form-label">Name</label>
                                                <input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>">

                                                <label class="form-label mt-3">Email</label>
                                                <input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>">

                                                <label class="form-label mt-3">Phone</label>
                                                <input type="text" name="phone" class="form-control" value="<?php echo $row['phone']; ?>">

												<button class="btn btn-primary mt-4" name="update_user">
                                                Update User
                                                </button>

                                            </div>

                                            <div class="col-md-6">

                                                <label class="form-label">Role</label>

                                                <select name="role" class="form-select">

                                                <option value="1" <?php if($row['role']==1) echo "selected"; ?>>Admin</option>
                                                <option value="2" <?php if($row['role']==2) echo "selected"; ?>>Editor</option>
                                                <option value="3" <?php if($row['role']==3) echo "selected"; ?>>Author</option>

                                                </select>

                                                <label class="form-label mt-3">Status</label>

                                                <select name="status" class="form-select">

                                                <option value="1" <?php if($row['status']==1) echo "selected"; ?>>Active</option>
                                                <option value="0" <?php if($row['status']==2) echo "selected"; ?>>Inactive</option>

                                                </select>

												<label class="form-label mt-3">Password (optional)</label>
                                                <input type="password" name="password" class="form-control" value="<?php echo $row['password']; ?>">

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

<?php
		}

	}else{

		header("Locaion: all_user.php");
		exit;

	}


}else{

	header("Locaion: all_user.php");
	exit;

}

?>