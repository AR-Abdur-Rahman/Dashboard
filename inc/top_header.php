<?php
include 'inc/db.php';
// 🔔 inactive author count
$inactive_author = $conn->query("SELECT * FROM user WHERE role= 3 AND status= 2");
$total_inactive_author = $inactive_author->num_rows;

// 📱 device detect
$user_agent = $_SERVER['HTTP_USER_AGENT'];

if(strpos($user_agent, 'Mobile') !== false){
    $device = "Mobile";
}elseif(strpos($user_agent, 'Windows') !== false){
    $device = "Windows PC";
}else{
    $device = "Unknown Device";
}
?>

<nav class="navbar navbar-expand navbar-light navbar-bg">
	<a class="sidebar-toggle js-sidebar-toggle">
		<i class="hamburger align-self-center"></i>
	</a>

	<div class="navbar-collapse collapse">
		<ul class="navbar-nav navbar-align">

			<!-- 🔔 Notification -->
			<li class="nav-item dropdown">
				<a class="nav-icon dropdown-toggle" href="#" data-bs-toggle="dropdown">
					<div class="position-relative">
						<i class="align-middle" data-feather="bell"></i>
						<span class="indicator"><?php echo $total_inactive_author; ?></span>
					</div>
				</a>

				<div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0">
					<div class="dropdown-menu-header">
						<?php echo $total_inactive_author; ?> New Notifications
					</div>

					<div class="list-group">

						<!-- Inactive Author -->
						<a href="inactive_user.php" class="list-group-item">
							<div class="row g-0 align-items-center">
								<div class="col-2">
									<i class="text-danger" data-feather="user-x"></i>
								</div>
								<div class="col-10">
									<div class="text-dark">
										<?php echo $total_inactive_author; ?> Inactive Authors
									</div>
									<div class="text-muted small mt-1">
										Need admin approval
									</div>
									<div class="text-muted small mt-1">
										Just now
									</div>
								</div>
							</div>
						</a>

						<!-- Device Info -->
						<a href="#" class="list-group-item">
							<div class="row g-0 align-items-center">
								<div class="col-2">
									<i class="text-primary" data-feather="monitor"></i>
								</div>
								<div class="col-10">
									<div class="text-dark">
										Logged in from <?php echo $device; ?>
									</div>
									<div class="text-muted small mt-1">
										Current session
									</div>
								</div>
							</div>
						</a>

					</div>

					<div class="dropdown-menu-footer">
						<a href="inactive_user.php" class="text-muted">Show all notifications</a>
					</div>
				</div>
			</li>

			<!-- 💬 Messages (static রাখলাম) -->
			<li class="nav-item dropdown">
				<a class="nav-icon dropdown-toggle" href="#" data-bs-toggle="dropdown">
					<div class="position-relative">
						<i class="align-middle" data-feather="message-square"></i>
					</div>
				</a>
				<div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0">
					<div class="dropdown-menu-header">
						Messages
					</div>
					<div class="dropdown-menu-footer">
						<a href="#" class="text-muted">No messages</a>
					</div>
				</div>
			</li>

			<!-- user info -->

			<?php
			$user_id = $_SESSION['id'];

			$select_qry = "SELECT * FROM user WHERE id = '$user_id'";

			$result = $conn->query($select_qry);

			$row = $result->fetch_assoc();
			?>

			<!-- user info -->

			<!-- 👤 User -->
			<li class="nav-item dropdown">
				<a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown">
					<img src="uploads/img/<?php echo $row['profile'] ?? 'default.png'; ?>" 
					class="avatar img-fluid rounded me-1" />
					<span class="text-dark"><?php echo $row['name']; ?></span>
				</a>
				
				<div class="dropdown-menu dropdown-menu-end">
					<a class="dropdown-item" href="profile.php">
						<i class="align-middle me-1" data-feather="user"></i> Profile
					</a>
					<div class="dropdown-divider"></div>
					<a class="dropdown-item" href="logout.php">
						<i class="align-middle me-1" data-feather="log-out"></i> Log out
					</a>
				</div>
			</li>

		</ul>
	</div>
</nav>