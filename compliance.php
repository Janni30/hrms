<?php
    session_start();  
?>
<?php
    $user=$_SESSION["user"];
?>

<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">

<head>
        <title>Compliance - BlackStone HRM</title>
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
              $page='compliance';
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
								<h3 class="page-title">Compliance</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="admin-dashboard.php">Dashboard</a></li>
									<li class="breadcrumb-item active">Compliance</li>
								</ul>
							</div>  
							<div class="col-auto float-end ms-auto">
								<a href="#" class="btn add-btn" data-bs-toggle="modal" data-bs-target="#add_salary"><i class="fa-solid fa-plus"></i> Add Compliance</a>
							</div>
						</div>
					</div>
					<!-- /Page Header --> 

					<!-- Add Salary Modal -->
				<div id="add_salary" class="modal custom-modal fade" role="dialog">
					<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Add Compliance</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div> 

							<?php 
                          $query =mysqli_query($db,"SELECT * FROM employee");
                          // $result = $db->query($query);
                          if($query->num_rows> 0){
                            $row= mysqli_fetch_all($query, MYSQLI_ASSOC);
                          }
                                   ?>
							 
							<div class="modal-body">
								<form action="" method="POST">
									<div class="row"> 
										<div class="col-sm-6"> 
											<div class="input-block mb-3">
												<label class="col-form-label" class="eid">Select Staff</label>
												<select class="form-control" name="eid">
													<option disabled selected>--SELECT--</option>
													<?php
													foreach ($row as $rows) {
												     ?>
												  <option value="<?php echo $rows['eid']; ?>" ><?php echo $rows['eid']; ?></option>
						
												  <?php
													}
												  ?> 
													
												</select>
											</div>
										</div>
										
									</div>
									<div class="row"> 
										<div class="col-sm-6"> 
											<!-- <h4 class="text-primary"></h4> -->
											<div class="input-block mb-3">
												<label class="col-form-label" name="name">Name</label>
												<input class="form-control" type="text" name="nquries">
											</div>
											
										</div>
										<div class="col-sm-6">  
											<!-- <h4 class="text-primary">Quries</h4> -->
											<div class="input-block mb-3">
												<label class="col-form-label" name="quries">Quries</label>
												<input class="form-control" type="text" name="quries">
											</div> 
										</div>
									</div>
									<div class="submit-section">
										<button class="btn btn-primary submit-btn" name="save">Submit</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<!-- /Add Salary Modal -->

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
