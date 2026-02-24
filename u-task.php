<?php
	session_start();
?>
<?php
$leid = $_SESSION["user"];
?>

<?php
include "connect.php";

if (isset($_POST['submit'])) {
    $eid = $_POST['eid'];
    $taskname = $_POST['taskname'];
    $tdes = $_POST['tdes'];
    $tsdate = $_POST['tsdate'];
    $tedate = $_POST['tedate'];
    $sts = $_POST['sts'];

    $result = mysqli_query($db, "INSERT INTO task (eid, taskname, tdes, tsdate, tedate,sts) VALUES ('$eid', '$taskname', '$tdes', '$tsdate', '$tedate','$sts')");
    // Execute
    if ($result) {
        echo '<script>alert("Task Assigned Successfully")</script>';
        echo "<script> window.location='task.php';</script>";
    } else {
        echo "Pending";
    }
}
?>

<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task - BlackStone HRM</title>

    <?php
    include "head.php";
    ?>
     <?php
       $page = 'task';
       include "h1.php";
    ?>
</head>
<body>

    <!-- Header -->
   
    <!-- /Header -->
    <!-- Sidebar -->
    <?php
    include "nav1.php";
    ?>
    <!-- /Sidebar -->

    <!-- Page Wrapper -->
    <div class="page-wrapper">

        <!-- Page Content -->
        <div class="content container-fluid">

            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">Tasks</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="admin-dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Tasks</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /Page Header -->




<!-- Fetch and display tasks -->
<div class="row">
<?php
$query = mysqli_query($db, "SELECT * FROM task WHERE eid='$leid'");
while ($rows = mysqli_fetch_assoc($query)){
?>
    <div class="col-lg-4 col-sm-6 col-md-4 col-xl-3 d-flex">
        <div class="card w-100">
            <div class="card-body">
                <h4 class="project-title"><?php echo $rows['taskname']; ?></h4><br>
                <p class="text"><?php echo $rows['tdes']; ?></p>
                    <div class="pro-deadline m-b-15">
                        <div class="sub-title">
                            Project Start Date:
                        </div>
                        <div class="text-muted">
                            <?php echo $rows['tsdate']; ?>
                        </div><br>
                        <div class="sub-title">
                            Project End Date:
                        </div>
                        <div class="text-muted">
                            <?php echo $rows['tedate']; ?>
                        </div>
                    </div> 
                <p class="m-b-5" >Progress <span class="text-success float-end" ><?php echo $rows['sts']; ?>%</span></p>
                <div class="progress progress-xs mb-0">
                    <div class="progress-bar bg-success" role="progressbar"  style="width: <?php echo $rows['sts']; ?>%;" data-bs-toggle="tooltip"title="<?php echo $rows['sts']; ?>%"></div>
                </div>
                <div class="dropdown dropdown-action profile-action" >
                    <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                    <div class="dropdown-menu dropdown-menu-right" >
                        <button class="btn w-100" data-bs-toggle="modal" data-bs-target="#add_employee">Edit</button>
                    </div>
                </div> 
            </div>
        </div>
    </div>
    <?php
	}
	?>
</div>
<!-- /Fetch and display tasks -->

                <div id="add_employee" class="modal custom-modal fade" role="dialog">
					<div class="modal-dialog modal-dialog-centered modal-lg">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Edit Task</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>

							<div class="modal-body">

                            <?php 
                            if(isset($_POST['update'])){
                            $sts=$_POST['sts'];
                            $update = mysqli_query($db,"UPDATE task SET sts='$sts' WHERE eid='$leid'");
                            } 
                            ?>

                                <form method="POST">

                                    <div class="row">
                                        <div class="col-sm-6">  
                                            <div class="input-block mb-3">
                                                <label class="col-form-label">Progress Status <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="sts">
                                            </div>
                                        </div>

                                        <div class="submit-section">
										    <button class="btn btn-primary submit-btn" type="submit" name="update">Update</button>
									    </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <!-- /Page Content -->

    </div>
    <!-- /Page Wrapper -->
      

    <!-- jQuery -->
    <script src="assets/js/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap Core JS -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <!-- Slimscroll JS -->
    <script src="assets/js/jquery.slimscroll.min.js"></script>

    <!-- Datetimepicker JS -->
    <script src="assets/js/moment.min.js"></script>
    <script src="assets/js/bootstrap-datetimepicker.min.js"></script>

    <!-- Theme Settings JS -->
    <script src="assets/js/layout.js"></script>
    <script src="assets/js/theme-settings.js"></script>
    <script src="assets/js/greedynav.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/app.js"></script>

</body>
</html>