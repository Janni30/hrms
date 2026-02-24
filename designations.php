<?php
include "connect.php";
?>

<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">

<head>
    <title>Designations - HRMS admin</title>
		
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
            $page='dept';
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
								<h3 class="page-title">Designations</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="admin-dashboard.php">Dashboard</a></li>
									<li class="breadcrumb-item active">Designations</li>
								</ul>
							</div>
							<div class="col-auto float-end ms-auto">
								<a href="#" class="btn add-btn" data-bs-toggle="modal" data-bs-target="#add_designation"><i class="fa-solid fa-plus"></i> Add New</a>
							</div>
						</div>
					</div>
					<!-- /Page Header -->
					
					<div class="row">
						<div class="col-md-12">
							<div class="table-responsive">
								<table class="table table-striped custom-table mb-0">
									<thead>
										<tr>
											<th class="width-thirty">#</th>
											<th>Designation </th>
											<th>Department </th>
											<th class="text-end">Action</th>
										</tr>
									</thead>

									<?php
									$i=1;
									$jet=mysqli_query($db,"SELECT * FROM dept");
   									while($row = mysqli_fetch_array($jet)){
   									?>

									<tbody>
										<tr>
											<td><?php echo $i++; ?></td>
											<td><?php echo $row['des'];?></td>
											<td><?php echo $row['dept'];?></td>
											<td class="text-end">
                                            <div class="dropdown dropdown-action">
													<a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#edit_designation<?php echo $row['id'] ?>"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#delete_designation<?php echo $row['id'] ?>"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</a>
                                                </div>
												</div>
											</td>
										</tr>
									</tbody>

									<!-- Edit Designation Modal -->
				<div id="edit_designation<?php echo $row['id'] ?>" class="modal custom-modal fade" role="dialog">
					<div class="modal-dialog modal-dialog-centered" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Edit Designation</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">
								<form method="POST" action="dupdate.php?id=<?php echo $row['id'];?>">
									<div class="input-block mb-3">
										<input type="hidden" name="id" value="<?php echo $row['id']; ?>" readonly>
										<label class="col-form-label">Designation Name <span class="text-danger">*</span></label>
										<input class="form-control" type="text" name="des" value="<?php echo $row['des'] ?>">
									</div>
									<div class="input-block mb-3">
										<label class="col-form-label">Department <span class="text-danger">*</span></label>
										<select class="form-control" name="dept">
											<option value="<?php echo $row['dept'] ?>"><?php echo $row['dept'] ?></option>
											<option value="HR">HR</option>
											<option value="IT Team">IT Team</option>
											<option value="BDE">BDE</option>
											<option value="AT&T">AT&T</option>
											<option value="Admin">Admin</option>
										</select>
									</div>
									<div class="submit-section">
										<button class="btn btn-primary submit-btn">Save</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<!-- /Edit Designation Modal -->
				
				<!-- Delete Designation Modal -->
				<div class="modal custom-modal fade" id="delete_designation<?php echo $row['id'] ?>" role="dialog">
					<div class="modal-dialog modal-dialog-centered">
						<div class="modal-content">
							<div class="modal-body">
								<div class="form-header">
									<h3>Delete Designation</h3>
									<p>Are you sure want to delete?</p>
								</div>
								<div class="modal-btn delete-action">
									<div class="row">
										<div class="col-6">
											<a href="ddelete.php?id=<?php echo $row['id'];?>" class="btn btn-primary continue-btn">Delete</a>
										</div>
										<div class="col-6">
											<a href="javascript:void(0);" data-bs-dismiss="modal" class="btn btn-primary cancel-btn">Cancel</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- /Delete Designation Modal -->

									<?php
									}
									?>
								</table>
							</div>
						</div>
					</div>
                </div>
				<!-- /Page Content -->

				<!-- Add Designation Modal -->
				<div id="add_designation" class="modal custom-modal fade" role="dialog">
					<div class="modal-dialog modal-dialog-centered" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Add Designation</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>

							<?php
								if(isset($_POST['add']))
								 {
								   	$des=$_POST['des'];
								   	$dept=$_POST['dept'];

								   	$get=mysqli_query($db,"INSERT INTO dept (des, dept) VALUES('$des','$dept')");
								   	echo "<script> window.location='designations.php';</script>";
								 }
								?>

							<div class="modal-body">
								<form method="POST">
									<div class="input-block mb-3">
										<label class="col-form-label">Designation Name <span class="text-danger">*</span></label>
										<input class="form-control" type="text" name="des" required>
									</div>
									<div class="input-block mb-3">
										<label class="col-form-label">Department <span class="text-danger">*</span></label>
										<select class="form-control" name="dept">
											<option disabled selected>-- Select Department --</option>
											<option value="HR">HR</option>
											<option value="IT Team">IT Team</option>
											<option value="BDE">BDE</option>
											<option value="AT&T">AT&T</option>
											<option value="Admin">Admin</option>
										</select>
									</div>
									<div class="submit-section">
										<button class="btn btn-primary submit-btn" type="submit" name="add">Submit</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<!-- /Add Designation Modal -->
			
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
		
		 <!-- Theme Settings JS -->
		<script src="assets/js/layout.js"></script>
		<script src="assets/js/theme-settings.js"></script>
		<script src="assets/js/greedynav.js"></script>
		<!-- Custom JS -->
		<script src="assets/js/app.js"></script>

    </body>
</html>