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

	$name    = $_POST['name'];
	$phone   = $_POST['phone'];
	$address = $_POST['address'];
	$bio     = $_POST['bio'];
	$fb      = $_POST['fb'];
	$in      = $_POST['in'];

	// image upload
	$image_name = $_FILES['profile']['name'];
	$tmp_name   = $_FILES['profile']['tmp_name'];

	if(!empty($image_name)){
		move_uploaded_file($tmp_name, "uploads/".$image_name);

		$sql = "UPDATE user SET name='$name', phone='$phone', address='$address', Bio='$bio', fb='$fb',in='$in', profile='$image_name' WHERE id='$user_id'";
	}else{
		$sql = "UPDATE user SET name='$name', phone='$phone', address='$address', Bio='$bio', fb='$fb',
		in='$in' WHERE id='$user_id'";
	}

	$conn->query($sql);

	header("Location: profile.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Edit Profile</title>

	<link href="css/app.css" rel="stylesheet">

	<style>
		.form-box{
			max-width:600px;
			margin:auto;
			background:#fff;
			padding:20px;
			border-radius:10px;
		}
		input, textarea{
			width:100%;
			margin-bottom:10px;
			padding:10px;
		}
		button{
			background:#05796B;
			color:#fff;
			border:none;
			padding:10px 15px;
		}
	</style>
</head>

<body>

<div class="wrapper">

	<?php include 'inc/top_header.php'; ?>

	<div class="main">
		<main class="content">
			<div class="container-fluid">

				<h2>Edit Profile</h2>

				<div class="form-box">

					<form method="POST" enctype="multipart/form-data">

						<!-- Image -->
						<img src="uploads/<?php echo $user['profile'] ?? 'default.png'; ?>" width="100"><br><br>
						<input type="file" name="profile">

						<!-- Name -->
						<input type="text" name="name" value="<?php echo $user['name']; ?>" placeholder="Name">

						<!-- Phone -->
						<input type="text" name="phone" value="<?php echo $user['phone']; ?>" placeholder="Phone">

						<!-- Address -->
						<textarea name="address" placeholder="Address"><?php echo $user['address']; ?></textarea>

						<!-- Bio -->
						<textarea name="bio" placeholder="Bio"><?php echo $user['Bio']; ?></textarea>

						<!-- Facebook -->
						<input type="text" name="fb" value="<?php echo $user['fb']; ?>" placeholder="Facebook Link">

						<!-- LinkedIn -->
						<input type="text" name="in" value="<?php echo $user['in']; ?>" placeholder="LinkedIn Link">

						<button type="submit" name="update_profile">Update Profile</button>

					</form>

				</div>

			</div>
		</main>
	</div>

</div>

</body>
</html>