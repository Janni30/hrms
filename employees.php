				<?php
				  include "connect.php";

                  if(isset($_POST['create']))
                  {
					$eid = isset($_POST['eid']) ? $_POST['eid'] : null;
					$ename = isset($_POST['ename']) ? $_POST['ename'] : null;
					$mail = isset($_POST['mail']) ? $_POST['mail'] : null;
					$pass = isset($_POST['pass']) ? $_POST['pass'] : null;
					$cpass = isset($_POST['cpass']) ? $_POST['cpass'] : null;
					$jdate = isset($_POST['jdate']) ? $_POST['jdate'] : null;
					$phone = isset($_POST['phone']) ? $_POST['phone'] : null;
					$emp_dest = isset($_POST['emp_dest']) ? $_POST['emp_dest'] : null;
					$dept = isset($_POST['dept']) ? $_POST['dept'] : null;
					$filename = isset($_FILES['image']['name']) ? $_FILES['image']['name'] : null;
					

                    // Select file type
                    $imageFileType = strtolower(pathinfo($filename,PATHINFO_EXTENSION));
  
                    // valid file extensions
                    $extensions_arr = array("jpg","jpeg","png");
 
                    // Check extension
                    if( in_array($imageFileType,$extensions_arr) )
                    {
 
                      // Upload files and store in database
                      if(move_uploaded_file($_FILES["image"]["tmp_name"],'assets/eimg/'.$filename))
                      {
    
                        // Image db insert sql
                        $insert = "INSERT into employee(eid,name,mail,pass,cpass,jdate,phone,emp_dest,dept,file_name,uploaded_on,status) values('$eid','$ename','$mail','$pass','$cpass','$jdate','$phone','$emp_dest','$dept','$filename',now(),1)";
                        if(mysqli_query($db, $insert))
                        {
                          $insert =mysqli_query($db,"INSERT INTO emergency_contact(eid, name) VALUE('$eid', '$ename')");
                          $insert1=mysqli_query($db,"INSERT INTO personal_info(eid, name) VALUE('$eid', '$ename')");
                          $insert2=mysqli_query($db,"INSERT INTO bank_details(eid, name) VALUE('$eid', '$ename')");
                          $insert3=mysqli_query($db,"INSERT INTO basic_salary_info(eid, name) VALUE('$eid', '$ename')");
                          $insert4=mysqli_query($db,"INSERT INTO harassement(eid, name) VALUE('$eid', '$ename')");

                          echo '<script>alert("New Employee Added Successfully")</script>';
                          echo "<script> window.location='employees.php';</script>";
                        }
                        else
                        {
                          echo 'Error: '.mysqli_error($db);
                        }
                      }
                      else
                      {
                        echo 'Error in uploading file - '.$_FILES['image']['name'].'<br/>';
                      }
                    }
                  }
				?>



<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">

<head>
	<title>Employees - BlackStone HRM</title>
	<?php
	include "head.php";
	?>
</head>
    <body>
		<!-- Main Wrapper -->
        <div class="main-wrapper">
		
		<!-- Header -->
            <?php
            	$page='employee';
            	include "header.php";
            ?>
        <!-- /Header -->
			
		<!-- Sidebar -->
            <?php
            $page='employee';
              include "nav.php";
            ?>
		<!-- /Sidebar -->
		
            <div class="page-wrapper">
			
				<!-- Page Content -->
                <div class="content container-fluid">
				
					<!-- Page Header -->
					<div class="page-header">
						<div class="row align-items-center">
							<div class="col">
								<h3 class="page-title">Employee</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="admin-dashboard.php">Dashboard</a></li>
									<li class="breadcrumb-item active">Employee</li>
								</ul>
							</div>
							<div class="col-auto float-end ms-auto">
								<a href="#" class="btn add-btn" data-bs-toggle="modal" data-bs-target="#add_employee"><i class="fa-solid fa-plus"></i> Add Employee</a>
							</div>
						</div>
					</div>
					<!-- /Page Header -->
					
					<!-- Search Filter -->
					<div class="row filter-row">
						<div class="col-sm-6 col-md-3">  
							<div class="input-block mb-3 form-focus">
								<input type="text" class="form-control floating">
								<label class="focus-label">Search Here...</label>
							</div>
						</div>
                    </div>
					<!-- Search Filter -->
					
					<div class="row staff-grid-row">
						<?php
							$data = mysqli_query($db,"SELECT * FROM employee");
							while ($row = mysqli_fetch_assoc($data)) {
						?>
						<div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-3">
							<div class="profile-widget">
								<div class="profile-img">
									<a onclick="location.href='profile1.php?eid=<?php echo $row['eid'];?>'" class="avatar"><img src="assets/eimg/<?php echo $row['file_name'];?>" alt="User Image"></a>
								</div>
								<div class="dropdown profile-action">
									<a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
									<div class="dropdown-menu dropdown-menu-right">
										<a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#delete_employee<?php echo $row['id'];?>"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</a>
									</div>
								</div>
							<h4 class="user-name m-t-10 mb-0 text-ellipsis">
    <a href="profile1.php?eid=<?php echo $row['eid']; ?>">
        <?php echo $row['name']; ?>
    </a>
</h4>

<a href="profile1.php?eid=<?php echo $row['eid']; ?>">
    <div class="small text-muted">
        <?php echo $row['emp_dest']; ?>
    </div>
</a>

<a href="profile1.php?eid=<?php echo $row['eid']; ?>">
    <div style="color:#ff9b44">
        <?php echo $row['eid']; ?>
    </div>
</a>
							</div>
						</div>
						    
						<!-- Delete Designation Modal -->
						<div class="modal custom-modal fade" id="delete_employee<?php echo $row['id'] ?>" role="dialog">
							<div class="modal-dialog modal-dialog-centered">
								<div class="modal-content">
									<div class="modal-body">
										<div class="form-header">
											<h3>Delete Employee</h3>
											<p>Are you sure want to delete?</p>
										</div>
										<div class="modal-btn delete-action">
											<div class="row">
												<div class="col-6">
													<a href="empdelete.php?id=<?php echo $row['id'];?>" class="btn btn-primary continue-btn">Delete</a>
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
					</div>


				<!-- /Page Content -->
				
				<!-- Add Employee Modal -->
				<div id="add_employee" class="modal custom-modal fade" role="dialog">
					<div class="modal-dialog modal-dialog-centered modal-lg">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Add Employee</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">
				
								<form method="POST" enctype="multipart/form-data">

									<div class="row">
										<div class="col-sm-6">  
											<div class="input-block mb-3">
												<label class="col-form-label">Employee ID <span class="text-danger">*</span></label>
												<input type="text" class="form-control" name="eid">
											</div>
										</div>
										<div class="col-sm-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Employee Name <span class="text-danger">*</span></label>
												<input class="form-control" type="text" name="ename">
											</div>
										</div>
										<div class="col-sm-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Email <span class="text-danger">*</span></label>
												<input class="form-control" type="email" name="mail">
											</div>
										</div>
										<div class="col-sm-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Password</label>
												<input type="text" class="form-control" type="password" name="pass">
											</div>
										</div>
										<div class="col-sm-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Confirm Password</label>
												<input type="text" class="form-control" type="password" name="cpass">
											</div>
										</div>
										<div class="col-sm-6">  
											<div class="input-block mb-3">
												<label class="col-form-label">Joining Date <span class="text-danger">*</span></label>
												<input type="date" class="form-control" name="jdate">
											</div>
										</div>
										<div class="col-sm-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Phone </label>
												<input class="form-control" type="text" name="phone">
											</div>
										</div>
										
										<div class="col-sm-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Department </label>
												<select class="form-control" id="first" name="dept">
													<option disabled selected value="all">-- Select Team --</option>
													<option value="HR">HR</option>
													<option value="IT Team">IT Team</option>
													<option value="BDE">BDE</option>
													<option value="AT&T">AT&T</option>
													<option value="Admin">Admin</option>
												</select>
											</div>
										</div>

										<?php 
                          $query =mysqli_query($db,"SELECT * FROM dept");
                          // $result = $db->query($query);
                          if($query->num_rows> 0){
                            $row= mysqli_fetch_all($query, MYSQLI_ASSOC);
                          }
                      ?>

										<div class="col-sm-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Designation </label>

												<select class="form-control" id="second" name="emp_dest">
                          <option disabled selected>--Select Application--</option>
                          <?php 
                            foreach ($row as $rows) {
                          ?>
                          <option value="<?php echo $rows['des']; ?>" data-category="<?php echo $rows['dept']; ?>" ><?php echo $rows['des']; ?></option>

                          <?php
                            }
                          ?>
                        </select>
											</div>
										</div>

										<div class="col-sm-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Photo </label>
												<input class="form-control" type="file" name="image">
											</div>
										</div>
									</div>
									<div class="submit-section">
										<button class="btn btn-primary submit-btn" type="submit" name="create">Create</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<!-- /Add Employee Modal -->

				<script>
        // Get references to the dropdowns
        const firstDropdown = document.getElementById("first");
        const secondDropdown = document.getElementById("second");

        // Add an event listener to the category first
        firstDropdown.addEventListener("change", function () {
            const selectedCategory = firstDropdown.value;

            // Show all products by default
            if (selectedCategory === "all") {
                secondDropdown.querySelectorAll("option").forEach(option => option.style.display = "block");
            } else {
                // Hide products that do not belong to the selected category
                secondDropdown.querySelectorAll("option").forEach(option => {
                    if (option.getAttribute("data-category") === selectedCategory) {
                        option.style.display = "block";
                    } else {
                        option.style.display = "none";
                    }
                });
            }
        });
    </script>
				
				
            </div>
			<!-- /Page Wrapper -->
			
        </div>
	
		<!-- jQuery -->
       <script src="assets/js/jquery-3.7.1.min.js"></script>
		
		<!-- Bootstrap Core JS -->
        <script src="assets/js/bootstrap.bundle.min.js"></script>
		
		<!-- Slimscroll JS -->
		<script src="assets/js/jquery.slimscroll.min.js"></script>
		
		<!-- Select2 JS -->
		<script src="assets/js/select2.min.js"></script>
		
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