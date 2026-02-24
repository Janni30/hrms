<?php
    $user=$_SESSION["user"];
?>

<?php
include "connect.php";

if (isset($_POST['submit'])) 
{
    $eid = $_POST['eid'];
    $taskname = $_POST['taskname'];
    $tdes = $_POST['tdes'];
    $tsdate = $_POST['tsdate'];
    $tedate = $_POST['tedate'];

    $result = mysqli_query($db, "INSERT INTO task (eid, taskname, tdes, tsdate, tedate) VALUES ('$eid', '$taskname', '$tdes', '$tsdate', '$tedate')");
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
    $page = 'Task';
    include "h1.php";
    ?>
    <?php
    include "nav1.php";
    ?>
</head>
<body>

    <!-- Header -->
    
    <!-- /Header -->
    <!-- Sidebar -->
    
    <!-- /Sidebar -->

    <!-- Page Wrapper -->
    <div class="page-wrapper">

        <!-- Page Content -->
        <div class="content container-fluid">

            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">Tasks Are</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="user-dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Tasks</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /Page Header -->

            <?php 
            $query = mysqli_query($db, "SELECT * FROM employee");
            if ($query->num_rows > 0) {
                $row = mysqli_fetch_all($query, MYSQLI_ASSOC);
            }
            ?>

            <!-- Form to assign task -->
            <form method="POST" action="">
                <div class="col-sm-6">
                    <div class="input-block mb-3">
                        <label class="col-form-label">Employees</label>
                        <select class="form-control" id="" name="eid">
                            <option disabled selected>--Select--</option>
                            <?php 
                            foreach ($row as $rows) {
                            ?>
                                <option value="<?php echo $rows['eid']; ?>"><?php echo $rows['eid']; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="input-block mb-3">
                        <label class="col-form-label">Task</label>
                        <input class="form-control" type="text" name="taskname">
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="input-block mb-3">
                        <label class="col-form-label">Task Description</label>
                        <textarea class="form-control" id="" name="tdes" rows="4" cols="30"></textarea>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="input-block mb-3">
                        <label class="col-form-label">Start Date</label>
                        <input class="form-control" type="date" name="tsdate">
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="input-block mb-3">
                        <label class="col-form-label">End Date</label>
                        <input class="form-control" type="date" name="tedate">
                    </div>
                </div>
                <div class="submit-section">
                    <button class="btn btn-primary submit-btn" type="submit" name="submit">Assign</button>
                </div>
            </form>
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