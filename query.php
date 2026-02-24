

<?php
include "connect.php";
?>

<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">

<head>
        <title>Query - BlackStone HRM</title>
		<?php
		include "head.php";
		?>
		
		 
    </head>
    <body>
		<!-- Main Wrapper -->
        <div class="main-wrapper">
		
			<!-- Header -->
            <?php
            	include "header.php";
            ?>
        <!-- /Header -->
			
		<!-- Sidebar -->
            <?php
              $page='query';
              include "nav.php";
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
								<h3 class="page-title">Queries</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="admin-dashboard.php">Dashboard</a></li>
									<li class="breadcrumb-item active">Queries</li>
								</ul>
							</div> 
						</div>
					</div>
					<!-- /Page Header --> 

                    <?php
include "connect.php";
$query = mysqli_query($db, "SELECT * FROM employee");
$row = [];
if ($query && mysqli_num_rows($query) > 0) {
    $row = mysqli_fetch_all($query, MYSQLI_ASSOC);
} 
?>

                    				<!-- Display Submitted Queries -->

    <div class="row"> 
        <h4 class="mt-4">Submitted Queries</h4>


<?php

$query = mysqli_query($db, "SELECT * FROM harsh");
        
        // Check if any queries are returned
        if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
        ?>
                <!-- <div class="col-lg-6 col-sm-6 col-md-4 col-xl-3 d-flex"> -->
				<div class="col-lg-6 col-md-6 col-sm-10 mb-5">
                    <div class="card w-130">
                        <div class="card-body">
                            <h4 class="project-title">Employee ID: <?php echo $row['eid']; ?></h4><br>
                            <p><strong>Name:</strong> <?php echo $row['ename']; ?></p>
                            <p><strong>Query:</strong> <?php echo $row['quries']; ?></p>
                        </div>
                    </div>
                </div>
        <?php
            }
        } else {
            echo "<p>No queries found for this employee.</p>";
        }
        ?>
    </div>
</div>

      
    </div>
<!-- </div>  -->
                    
            </div>
            <!-- /Page Wrapper -->
            
        </div>
        <!-- /Main Wrapper -->

        <!-- jQuery -->
       <script src="assets/js/jquery-3.7.1.min.js"></script>
        
        <!-- Bootstrap Core JS -->
        <script src="assets/js/bootstrap.bundle.min.js"></script>
        
        <!-- Slimscroll JS -->
        <script src="assets/js/jquery.slimscroll.min.js"></script>
        
        <!-- Select2 JS -->
        <script src="assets/js/select2.min.js"></script>
        
        <!-- Datatable JS -->
        <script src="assets/js/jquery.dataTables.min.js"></script>
        <script src="assets/js/dataTables.bootstrap4.min.js"></script>
        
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
				