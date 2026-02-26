<?php 
include "connect.php";
?>

<?php
$gid = isset($_GET['eid']) ? $_GET['eid'] : '';
?>

<?php

									if(isset($_POST['update']))
									{
										$ename = $_POST['ename'];
										$dob = $_POST['dob'];
										$gender = $_POST['gender'];
										$mail = $_POST['mail'];
										$shift = $_POST['shift'];
										$jt = $_POST['jt'];
										$address = $_POST['address'];
										$state = $_POST['state'];
										$country = $_POST['country'];
										$pincode = $_POST['pincode'];
										$phone = $_POST['phone'];
										$dept = $_POST['dept'];
										$emp_dest = $_POST['emp_dest'];

										$update = mysqli_query($db,"UPDATE employee SET name='$ename',dob='$dob',mail='$mail',shift='$shift',jt='$jt',address='$address',state='$state',country='$country', pincode='$pincode',gender='$gender',phone='$phone',dept='$dept',emp_dest='$emp_dest' WHERE eid='$gid'");
										// header("location:profile1.php?eid='$gid'");

										header("Location: profile1.php?eid=" . urlencode($gid));

									}


									if(isset($_POST['update1']))
									{
										$username = $_POST['username'];
										$password = $_POST['password'];
										$nationality = $_POST['nationality'];
										$religion = $_POST['religion'];
										$marital = $_POST['marital'];
										$supose = $_POST['supose'];
										$child = $_POST['child'];

										$update = mysqli_query($db,"UPDATE personal_info SET username='$username', password='$password', nationality='$nationality', religion='$religion', marital='$marital', supose='$supose', child='$child' WHERE eid='$gid'");
										// header("location:profile1.php?eid='$gid'");
										header("Location: profile1.php?eid=" . urlencode($gid));


									}

									if(isset($_POST['update2']))
									{
										$pname = $_POST['pname'];
										$prel = $_POST['prel'];
										$pnum = $_POST['pnum'];
										$sname = $_POST['sname'];
										$srel = $_POST['srel'];
										$snum = $_POST['snum'];

										$update = mysqli_query($db,"UPDATE emergency_contact SET pname='$pname', prel='$prel', pnum='$pnum', sname='$sname', srel='$srel', snum='$snum' WHERE eid='$gid'");
		                                // header("location:profile1.php");
										header("Location: profile1.php?eid=" . urlencode($gid));


									}

									if(isset($_POST['update3']))
									{
										$cstart = $_POST['cstart'];
										$cend = $_POST['cend'];
										$bname = $_POST['bname'];
										$accno = $_POST['accno'];
										$ifsc = $_POST['ifsc'];
										$pan = $_POST['pan'];

										$update = mysqli_query($db,"UPDATE bank_details SET cstart='$cstart', cend='$cend', bname='$bname', accno='$accno', ifsc='$ifsc', pan='$pan' WHERE eid='$gid'");
		                                // header("location:profile1.php");
										header("Location: profile1.php?eid=" . urlencode($gid));

									} 

									if(isset($_POST['submit']))
									{
										$dinc = $_POST['dinc'];
										$lincient = $_POST['lincient'];
										$hname = $_POST['hname'];
										$dincient = $_POST['dincient'];

										$update = mysqli_query($db,"UPDATE harassement SET dinc='$dinc', lincient='$lincient', hname='$hname', dincient='$dincient' WHERE eid='$gid'");
		                                // header("location:profile1.php");
										header("Location: profile1.php?eid=" . urlencode($gid));

									} 
								?>

<?php
    include "connect.php";

    if (isset($_POST['submit'])) {
        $eid = $_POST['eid'];
        $taskname = $_POST['taskname'];
        $tdes = $_POST['tdes'];
        $tsdate = $_POST['tsdate'];
        $tedate = $_POST['tedate'];

        $result = mysqli_query($db, "INSERT INTO task (eid, taskname, tdes, tsdate, tedate) VALUES ('$eid', '$taskname', '$tdes', '$tsdate', '$tedate')");
        if ($result) {
            echo '<script>alert("Task Assigned Successfully")</script>';
            // echo "<script> window.location='profile.php';</script>"; 
			header("Location: profile1.php?eid=" . urlencode($gid));
        } else {
            echo "Pending";
        }
    }
    ?> 


<?php
    include "connect.php";

    if (isset($_POST['submit'])) {
        $eid = $_POST['eid'];
        $name = $_POST['name'];
        $dinc = $_POST['dinc'];
        $lincient = $_POST['lincient'];
        $hname = $_POST['hname'];
        $dincient = $_POST['dincient'];

        // Insert the data into the harassement table
        $result = mysqli_query($db, "INSERT INTO harassement (eid, name, dinc, lincient, hname, dincient) 
            VALUES ('$eid', '$name', '$dinc', '$lincient', '$hname', '$dincient')");
	}
?> 

<?php
    // include "connect.php";

    // if (isset($_POST['save'])) {
    //     $eid = $_POST['eid'];
    //     $name = $_POST['name'];
    //     $quries = $_POST['quries'];


    //     // Insert the data into the harassement table
    //     $result = mysqli_query($db, "INSERT INTO harsh (eid, name, quries)  VALUES ('$eid', '$name', '$quries')");
	// }
?> 

<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">

<head>
    <title>Employee Profile - BlackStone HRM</title>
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
            	$page='employee';
            	include "nav.php";
            ?>
			<!-- /Sidebar -->
			
			<!-- Page Wrapper -->
            <div class="page-wrapper">
			
				<!-- Page Content -->
                <div class="content container-fluid">
				
					<!-- Page Header -->
					<div class="page-header">
						<div class="row">
							<div class="col-sm-12">
<h3 class="page-title d-flex align-items-center">

    <a href="employees.php" class="me-3 text-decoration-none">
        <i class="fa-solid fa-arrow-left"  style="font-size:18px;	color:orange;"></i>
    </a>

    Profile

</h3>								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="admin-dashboard.php">Dashboard</a></li>
									<li class="breadcrumb-item active">Profile</li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /Page Header -->

					<?php
				$jetsss = mysqli_query($db,"SELECT * FROM employee WHERE eid='$gid'");
$rowsss = mysqli_fetch_array($jetsss);

if(!$rowsss){
    echo "<div class='alert alert-danger'>Employee Not Found!</div>";
    exit;
}
					?> 
	
					<div class="card mb-0">
						<div class="card-body">
							<div class="row">
								<div class="col-md-12">
									<div class="profile-view">
										<div class="profile-img-wrap">
											<div class="profile-img">
												<a href="#"><img src="assets/eimg/<?php echo $rowsss['file_name'];?>" alt="User Image"></a>
											</div>
										</div>
										<div class="profile-basic">
											<div class="row">
												<div class="col-md-5">
													<div class="profile-info-left">
   														<h3 class="user-name m-t-0 mb-0"><?php echo $rowsss['name'];?></h3>
														<h6 class="staff-id"><?php echo $rowsss['dept'];?></h6>
														<small class="staff-id"><?php echo $rowsss['emp_dest'];?></small>
														<div class="staff-id">Employee ID : <?php echo $rowsss['eid'];?></div>
														<div class="staff-id">Date of Join : <?php echo $rowsss['jdate'];?></div>
														<div class="staff-id">Shift : <?php echo $rowsss['shift'];?></div>
														<div class="staff-id">Job Type : <?php echo $rowsss['jt'];?></div>
													</div>
												</div>
												<div class="col-md-7">
													<ul class="personal-info">
														<li>
															<div class="title">Phone:</div>
															<div class="text"><a href="tel:<?php echo $rowsss['phone'];?>"><?php echo $rowsss['phone'];?></a></div>
														</li>
														<li>
															<div class="title">Email:</div>
															<div class="text"><a href="mailto:<?php echo $rowsss['mail'];?>"><span><?php echo $rowsss['mail'];?></span></a></div>
														</li>
														<li>
															<div class="title">Birthday:</div>
															<div class="text"><?php echo $rowsss['dob'];?></div>
														</li>
														<li>
															<div class="title">Gender:</div>
															<div class="text"><?php echo $rowsss['gender'];?></div>
														</li>
														<li>
															<div class="title">Address:</div>
															<div class="text"><?php echo $rowsss['address'];?></div>
														</li>
													</ul>
												</div>
											</div>
										</div>
										<div class="pro-edit"><a data-bs-target="#profile_info" data-bs-toggle="modal" class="edit-icon" href="#"><i class="fa-solid fa-pencil"></i></a></div>
									</div>
								</div>
							</div>
						</div>
					</div>
					
					<div class="card tab-box">
						<div class="row user-tabs">
							<div class="col-lg-12 col-md-12 col-sm-12 line-tabs">
								<ul class="nav nav-tabs nav-tabs-bottom">
									<li class="nav-item"><a href="#emp_profile" data-bs-toggle="tab" class="nav-link active">Policy Management</a></li>
									<li class="nav-item"><a href="#emp_projects" data-bs-toggle="tab" class="nav-link">Projects</a></li>
									<!-- <li class="nav-item"><a href="#bank_statutory" data-bs-toggle="tab" class="nav-link">Bank & Statutory <small class="text-danger">(Admin Only)</small></a></li> -->
									<li class="nav-item"><a href="#bank_statutory" data-bs-toggle="tab" class="nav-link">Bank & Statutory <small class="text-danger">(Admin Only)</small></a></li>
									<li class="nav-item"><a href="#incident_reporting" data-bs-toggle="tab" class="nav-link">Incident Reporting</a></li>
									<li class="nav-item"><a href="#docum_tab" data-bs-toggle="tab" class="nav-link">Document</a></li>
								</ul>
							</div>
						</div>
					</div> 

					<form method="POST" enctype="multipart/form-data">
                        <?php 
                        $data = mysqli_query($db,"SELECT * FROM employee WHERE eid='$gid'"); 
                        $row=mysqli_fetch_array($data);
                        ?>
                        <div class="row">
                            <div class="col-sm-3">  
                                <div class="input-block mb-3">
                                    <label class="col-form-label">Employee ID</label>
                                    <input type="text" name="eid" class="form-control" value="<?php echo $row['eid'];?>" readonly>
                                </div>
                            </div>
                            <div class="col-sm-3">  
                                <div class="input-block mb-3">
                                    <label class="col-form-label">Employee Name</label>
                                    <input type="text" class="form-control" value="<?php echo $row['name'];?>" readonly>
                                </div>
                            </div> 
                        </div> 
                    </form>
					
					<div class="tab-content">
						<!-- Profile Info Tab -->
						<div id="emp_profile" class="pro-overview tab-pane fade show active">
							<div class="row">
								<div class="col-md-6 d-flex">
									<div class="card profile-box flex-fill">
										<div class="card-body">
											<h3 class="card-title">Data Security<a href="#" class="edit-icon" data-bs-toggle="modal" data-bs-target="#personal_info_modal"><i class="fa-solid fa-pencil"></i></a>
											<a href="download_pdf.php?eid=<?php echo $gid; ?>&type=data_security" 
                   class="edit-icon" style="margin-left: 10px;">
                    <i class="fa-solid fa-download"></i>
                </a>></h3>
											<?php
											$jets1 = mysqli_query($db,"SELECT * FROM personal_info WHERE eid='$gid'");
$row1 = mysqli_fetch_array($jets1);

if(!$row1){
    $row1 = [];
}
											?>
											<ul class="personal-info">
											<li>
													<div class="title">Username</div>
													<div class="text"><?php echo $row1['username'] ?? ''; ?></div>
												</li>
												<li>
													<div class="title">Password</div>
													<div class="text"><?php echo $row1['password'] ?? ''; ?></div>
												</li>
												<li>
													<div class="title">Nationality</div>
													<div class="text"><?php echo $row1['nationality'] ?? ''; ?></div>
												</li>
												<li>
													<div class="title">Religion</div>
													<div class="text"><?php echo $row1['religion'] ?? ''; ?></div>
												</li>
												<li>
													<div class="title">Marital status</div>
													<div class="text"><?php echo $row1['marital'] ?? ''; ?></div>
												</li>
												<li>
													<div class="title">Employment of spouse</div>
													<div class="text"><?php echo $row1['supose'] ?? ''; ?></div>
												</li>
												<li>
													<div class="title">No. of children</div>
													<div class="text"><?php echo $row1['child'] ?? ''; ?></div>
												</li>
											</ul>
										</div>
									</div>
								</div>
								<div class="col-md-6 d-flex">
									<div class="card profile-box flex-fill">
										<div class="card-body">
											<h3 class="card-title">Emergency Contact<a href="#" class="edit-icon" data-bs-toggle="modal" data-bs-target="#emergency_contact_modal"><i class="fa-solid fa-pencil"></i></a>
											<a href="download_pdf.php?eid=<?php echo $gid; ?>&type=emergency_contact" 
                   class="edit-icon" style="margin-left: 10px;">
                    <i class="fa-solid fa-download"></i>
                </a>
                      
										</h3>
											<h5 class="section-title">Primary</h5>
											<?php
											$jets=mysqli_query($db,"SELECT * FROM emergency_contact WHERE eid='$gid'");
											$row=mysqli_fetch_array($jets);
											?>
											<ul class="personal-info">
												<li>
													<div class="title">Name</div>
													<div class="text"><?php echo $row['pname'];?></div>
												</li>
												<li>
													<div class="title">Relationship</div>
													<div class="text"><?php echo $row['prel'];?></div>
												</li>
												<li>
													<div class="title">Phone </div>
													<div class="text"><?php echo $row['pnum'];?></div>
												</li>
											</ul>
											<hr>
											<h5 class="section-title">Secondary</h5>
											<ul class="personal-info">
												<li>
													<div class="title">Name</div>
													<div class="text"><?php echo $row['sname'];?></div>
												</li>
												<li>
													<div class="title">Relationship</div>
													<div class="text"><?php echo $row['srel'];?></div>
												</li>
												<li>
													<div class="title">Phone </div>
													<div class="text"><?php echo $row['snum'];?></div>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-6 d-flex">
									<div class="card profile-box flex-fill">
										<div class="card-body">
											<h3 class="card-title">Legal<a href="#" class="edit-icon" data-bs-toggle="modal" data-bs-target="#Bank_information_modal"><i class="fa-solid fa-pencil"></i></a>
											<a href="download_pdf.php?eid=<?php echo $gid; ?>&type=bank_details" class="edit-icon" style="margin-left: 10px;"><i class="fa-solid fa-download"></i> </a>
										</h3>
											<h3 class="card-title"></h3>
											<?php
											$jets2=mysqli_query($db,"SELECT * FROM bank_details WHERE eid='$gid'");
											$row2=mysqli_fetch_array($jets2);
											?>
											<ul class="personal-info">
											<li>
													<div class="title">Contract Start Date</div>
													<div class="text"><?php echo $row2['cstart'];?></div>
												</li>
												<li>
													<div class="title">Contract End Date</div>
													<div class="text"><?php echo $row2['cend'];?></div>
												</li>
												<li>
													<div class="title">Bank name</div>
													<div class="text"><?php echo $row2['bname'];?></div>
												</li>
												<li>
													<div class="title">Bank account No.</div>
													<div class="text"><?php echo $row2['accno'];?></div>
												</li>
												<li>
													<div class="title">IFSC Code</div>
													<div class="text"><?php echo $row2['ifsc'];?></div>
												</li>
												<li>
													<div class="title">PAN No</div>
													<div class="text"><?php echo $row2['pan'];?></div>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</div> 

						<!-- /Profile Info Tab -->
						
							<!-- Projects Tab -->
				<div class="tab-pane fade" id="emp_projects">
                <div class="row">
                <div class="col-auto float-end ms-auto">
                    <a href="#" class="btn add-btn" data-bs-toggle="modal" data-bs-target="#add_employee" style="margin-right: 490px; margin-bottom:50px";><i class="fa-solid fa-plus"></i> Add Task</a>
                </div>
            </div>

    <div id="add_employee" class="modal custom-modal fade" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">Add Task</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="POST" enctype="multipart/form-data">
                        <?php 
                        $data = mysqli_query($db,"SELECT * FROM employee WHERE eid='$gid'"); 
                        $row=mysqli_fetch_array($data);
                        ?>
                        <div class="row">
                            <div class="col-sm-4">  
                                <div class="input-block mb-3">
                                    <label class="col-form-label">Employee ID</label>
                                    <input type="text" name="eid" class="form-control" value="<?php echo $row['eid'];?>" readonly>
                                </div>
                            </div>
                            <div class="col-sm-4">  
                                <div class="input-block mb-3">
                                    <label class="col-form-label">Employee Name</label>
                                    <input type="text" class="form-control" value="<?php echo $row['name'];?>" readonly>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="input-block mb-3">
                                    <label class="col-form-label">Task</label>
                                    <input class="form-control" type="text" name="taskname">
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
                            <div class="col-sm-6">
                                <div class="input-block mb-3">
                                    <label class="col-form-label">Task Description</label>
                                    <textarea class="form-control" name="tdes" rows="4" cols="30"></textarea>
                                </div>
                            </div>
                            <div class="submit-section">
                                <button class="btn btn-primary submit-btn" type="submit" name="submit">Create</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> 

    <!-- Task List Section -->
    <div class="row">
        <?php
        $query = mysqli_query($db, "SELECT * FROM task WHERE eid='$gid'");
        while ($rows = mysqli_fetch_assoc($query)){
        ?>
            <div class="col-lg-4 col-sm-6 col-md-4 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <h4 class="project-title"><?php echo $rows['taskname']; ?></h4><br>
                        <p class="text"><?php echo $rows['tdes']; ?></p>
                        <div class="pro-deadline m-b-15">
                            <div class="sub-title">Project Start Date:</div>
                            <div class="text-muted"><?php echo $rows['tsdate']; ?></div><br>
                            <div class="sub-title">Project End Date:</div>
                            <div class="text-muted"><?php echo $rows['tedate']; ?></div>
                        </div> 
                        <p class="m-b-5">Progress <span class="text-success float-end"><?php echo $rows['sts']; ?>%</span></p>
                        <div class="progress progress-xs mb-0">
                            <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $rows['sts']; ?>%;" data-bs-toggle="tooltip" title="<?php echo $rows['sts']; ?>%"></div>
                        </div>
					<div class="dropdown dropdown-action profile-action">
                        <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                        <div class="dropdown-menu dropdown-menu-right">
                          <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#edit_designation<?php echo $rows['id'] ?>"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                         <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#delete_designation<?php echo $rows['id'] ?>"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</a>                         
						</div>
                    </div> 
                    </div>
                </div>  
            </div> 
			 
			 <!-- Edit Task Modal -->
		<div id="edit_designation<?php echo $rows['id'] ?>" class="modal custom-modal fade" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Task</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" action="tupdate.php?id=<?php echo $rows['id'];?>">
                            <div class="input-block mb-3">
                                <input type="hidden" name="id" value="<?php echo $rows['id']; ?>" readonly>
								<input type="text" name="eid" value="<?php echo $rows['eid']; ?>" readonly>
                                <label class="col-form-label">Task Name <span class="text-danger">*</span></label>
                                <input class="form-control" type="text" name="taskname" value="<?php echo $rows['taskname'] ?>">
                            </div>
                            <div class="input-block mb-3">
                                <label class="col-form-label">Task Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="tdes"><?php echo $rows['tdes'] ?></textarea>
                            </div>
                            <div class="input-block mb-3">
                                <label class="col-form-label">Start Date <span class="text-danger">*</span></label>
                                <input class="form-control" type="date" name="tsdate" value="<?php echo $rows['tsdate'] ?>">
                            </div>
                            <div class="input-block mb-3">
                                <label class="col-form-label">End Date <span class="text-danger">*</span></label>
                                <input class="form-control" type="date" name="tedate" value="<?php echo $rows['tedate'] ?>">
                            </div>
                            <div class="submit-section">
                                <button class="btn btn-primary submit-btn" type="submit">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Edit Task Modal --> 

		<!-- Delete Designation Modal -->
<div class="modal custom-modal fade" id="delete_designation<?php echo $rows['id'] ?>" role="dialog">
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
                            <a href="tdelete.php?id=<?php echo $rows['id'];?>&eid=<?php echo $rows['eid'];?>" class="btn btn-primary continue-btn">Delete</a>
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
</div>

		<!-- Tab Content Wrapper -->

<div class="tab-content">
    <!-- Bank & Statutory Tab Content -->
    <div id="bank_statutory" class="tab-pane fade">
        <div class="row">
            <?php
            if (isset($_POST['save'])) {
                $basis = $_POST['basis'];
                $amt = $_POST['amt'];
                $type = $_POST['type'];

                $update = mysqli_query($db, "UPDATE basic_salary_info SET basis='$basis', amt='$amt', type='$type' WHERE eid='$gid'");
            }
            ?>
            <h3 class="card-title">Basic Salary Information</h3>
            <?php
            $jets2 = mysqli_query($db, "SELECT * FROM basic_salary_info WHERE eid='$gid'");
$row2 = mysqli_fetch_array($jets2);

if(!$row2){
    $row2 = [
        'basis' => '',
        'amt' => '',
        'type' => ''
    ];
}            ?>
            <form method="POST">
                <div class="row">
                    <div class="col-sm-4">
                        <div class="input-block mb-3">
                            <label class="col-form-label">Salary basis <span class="text-danger">*</span></label>
                            <select class="select" name="basis">
                                <option value="<?php echo $row2['basis']; ?>"><?php echo $row2['basis']; ?></option>
                                <option value="Hourly">Hourly</option>
                                <option value="Daily">Daily</option>
                                <option value="Weekly">Weekly</option>
                                <option value="Monthly">Monthly</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="input-block mb-3">
                            <label class="col-form-label">Salary amount <small class="text-muted">per month</small></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="text" class="form-control" placeholder="Type your salary amount" value="<?php echo $row2['amt']; ?>" name="amt">
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="input-block mb-3">
                            <label class="col-form-label">Payment type</label>
                            <select class="select" name="type">
                                <option value="<?php echo $row2['type']; ?>"><?php echo $row2['type']; ?></option>
                                <option value="Bank transfer">Bank transfer</option>
                                <option value="Check">Check</option>
                                <option value="Cash">Cash</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="submit-section">
                    <button class="btn btn-primary submit-btn" type="submit" name="save">Save</button>
                </div>
            </form>
        </div>
    </div>

</div>  

<div class="tab-content">

    <!-- Incident Reporting Content -->
    <div id="incident_reporting" class="pro-overview tab-pane fade">
        <div class="row">
            <div class="col-md-6 d-flex">
                <div class="card profile-box flex-fill">
                    <div class="card-body">
                        <h3 class="card-title">Harassment
                            <a href="#" class="edit-icon" data-bs-toggle="modal" data-bs-target="#incident_modal">
                                <i class="fa-solid fa-pencil"></i>
                            </a>
                        </h3>
						<?php
											$jets5 = mysqli_query($db,"SELECT * FROM harassement WHERE eid='$gid'");
$row5 = mysqli_fetch_array($jets5);

if(!$row5){
    $row5 = [
        'dinc' => '',
        'lincient' => '',
        'hname' => '',
        'dincient' => ''
    ];
}
											?>
											<ul class="personal-info"> 
											    <li>
													<div class="title">Date of Incident</div>
													<div class="text"><?php echo $row5['dinc'];?></div>
												</li> 
												<li>
													<div class="title">Location of Incident</div>
													<div class="text"><?php echo $row5['lincient'];?></div>
												</li>
												<li>
													<div class="title">Harasser’s Name</div>
													<div class="text"><?php echo $row5['hname'];?></div>
												</li>
												<li>
													<div class="title">Details of Incident</div>
													<div class="text"><?php echo $row5['dincient'];?></div>
												</li>
											</ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

				<!-- Display Submitted Queries -->
				<div class="tab-pane fade" id="docum_tab">
    <div class="row"> 
        <h4 class="mt-4">Documents</h4> 

        <?php
        // Fetch employee documents based on the employee ID
        $query = mysqli_query($db, "SELECT * FROM documents WHERE eid='$gid'");

		// Database connection
		$conn = new mysqli('localhost', 'root', '', 'hrm');
		
		// Check the connection
		if ($conn->connect_error) {
			die("Connection failed: " . $conn->connect_error);
		}
		
		// Fetch uploaded documents
		$result = $conn->query("SELECT eid, ename, filename FROM documents");
		
		echo "<h3>Uploaded Documents</h3><ul>";
		while ($row = $result->fetch_assoc()) {
			echo "<li>{$row['ename']} - <a href='uploads/{$row['filename']}' target='_blank'>Download PDF</a></li>";
		}
		echo "</ul>";
		
		$conn->close();
		?>
		
    </div>
</div>

			
					</div>
                </div> 
				<!-- /Page Content --> 

               <!-- /Incident Reporting Content -->     
				
				<!-- Profile Modal -->
				<div id="profile_info" class="modal custom-modal fade" role="dialog">
					<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Profile Information</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">

								<form method="POST">
									<div class="row">
										<div class="col-md-12">
											<div class="profile-img-wrap edit-img">
												<img class="inline-block" src="assets/eimg/<?php echo $rowsss['file_name'];?>" alt="User Image">
											</div>
											<div class="row">
												<div class="col-sm-6">
													<div class="input-block mb-3">
														<label class="col-form-label">Employee Name <span class="text-danger">*</span></label>
														<input class="form-control" type="text" name="ename" value="<?php echo $rowsss['name'];?>">
													</div>
												</div>
												<div class="col-md-6">
													<div class="input-block mb-3">
														<label class="col-form-label">Birth Date</label>
														<div>
															<input class="form-control" type="date" value="<?php echo $rowsss['dob'];?>" name="dob">
														</div>
													</div>
												</div>
												<div class="col-md-6">
													<div class="input-block mb-3">
														<label class="col-form-label">Gender</label>
														<select class="form-control" name="gender">
															<option value="<?php echo $rowsss['gender'] ?>"><?php echo $rowsss['gender'] ?></option>
															<option value="Male">Male</option>
															<option value="Female">Female</option>
														</select>
													</div>
												</div>
												<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Email</label>
												<input type="text" class="form-control" value="<?php echo $rowsss['mail'] ?>" name="mail">
											</div>
										</div>
											</div>
										</div>
									<div class="col-md-6">
													<div class="input-block mb-3">
														<label class="col-form-label">Shift</label>
														<select class="form-control" name="shift">
															<option value="<?php echo $rowsss['shift'] ?>"><?php echo $rowsss['shift'] ?></option>
															<option value="Morning Shift">Morning Shift</option>
															<option value="Night Shift">Night Shift</option>
														</select>
													</div>
												</div> 
												<div class="col-md-6">
													<div class="input-block mb-3">
														<label class="col-form-label">Job Type</label>
														<select class="form-control" name="jt">
															<option value="<?php echo $rowsss['jt'] ?>"><?php echo $rowsss['jt'] ?></option>
															<option value="Full Time">Full Time</option>
															<option value="Part Time">Part Time</option>
														</select>
													</div>
												</div> 
												</div>
									<div class="row">
										<div class="col-md-12">
											<div class="input-block mb-3">
												<label class="col-form-label">Address</label>
												<input type="text" class="form-control" name="address" value="<?php echo $rowsss['address'] ?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">City</label>
												<input type="text" class="form-control" value="<?php echo $rowsss['state'] ?>" name="state">
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">State</label>
												<input type="text" class="form-control" value="<?php echo $rowsss['country'] ?>" name="country">
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Pin Code</label>
												<input type="text" class="form-control" value="<?php echo $rowsss['pincode'] ?>" name="pincode">
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Phone Number</label>
												<input type="text" class="form-control" value="<?php echo $rowsss['phone'] ?>" name="phone">
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Department <span class="text-danger">*</span></label>
												<select class="form-control" name="dept">
													<option value="<?php echo $rowsss['dept'] ?>"><?php echo $rowsss['dept'] ?></option>
													<option value="IT Team">IT Team</option>
													<option value="BDE">BDE</option>
													<option value="Marketing">Marketing</option>
													<option value="Admin">Admin</option>
												</select>
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Designation <span class="text-danger">*</span></label>
												<input class="form-control" type="text" value="<?php echo $rowsss['emp_dest'] ?>" name="emp_dest">
											</div>
										</div>
									</div>
									<div class="submit-section">
										<button class="btn btn-primary submit-btn" type="submit" name="update">Submit</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<!-- /Profile Modal -->
				
				<!-- Personal Info Modal -->
				<div id="personal_info_modal" class="modal custom-modal fade" role="dialog">
					<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Data Security</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">

								<form method="POST">
									<div class="row"> 
									<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Username <span class="text-danger">*</span></label>
												<input class="form-control" type="text" name="username" value="<?php echo $row1['username'];?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Password <span class="text-danger">*</span></label>
												<input class="form-control" type="text" name="password" value="<?php echo $row1['password'];?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Nationality <span class="text-danger">*</span></label>
												<input class="form-control" type="text" name="nationality" value="<?php echo $row1['nationality'];?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Religion</label>
												<input class="form-control" type="text" name="religion"  value="<?php echo $row1['religion'];?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Marital status <span class="text-danger">*</span></label>
												<select class="form-control" name="marital" value="<?php echo $row1['marital'];?>">
													<option value="Single">Single</option>
													<option value="Married">Married</option>
												</select>
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Employment of spouse</label>
												<input class="form-control" type="text" name="supose" value="<?php echo $row1['supose'];?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">No. of children </label>
												<input class="form-control" type="number" name="child" value="<?php echo $row1['child'];?>">
											</div>
										</div>
									</div>
									<div class="submit-section">
										<button class="btn btn-primary submit-btn" type="submit" name="update1">Submit</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<!-- /Personal Info Modal -->
				
				<!-- Emergency Contact Modal -->
				<div id="emergency_contact_modal" class="modal custom-modal fade" role="dialog">
					<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Personal Information</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">
								<form method="POST">
									<div class="card">
										<div class="card-body">
											<h3 class="card-title">Primary Contact</h3>
											<div class="row">
												<div class="col-md-6">
													<div class="input-block mb-3">
														<label class="col-form-label">Name <span class="text-danger">*</span></label>
														<input type="text" class="form-control" name="pname"  required>
													</div>
												</div>
												<div class="col-md-6">
													<div class="input-block mb-3">
														<label class="col-form-label">Relationship <span class="text-danger">*</span></label>
														<input class="form-control" type="text" name="prel" required>
													</div>
												</div>
												<div class="col-md-6">
													<div class="input-block mb-3">
														<label class="col-form-label">Phone <span class="text-danger">*</span></label>
														<input class="form-control" type="text" name="pnum" required>
													</div>
												</div>
											</div>
										</div>
									</div>
									
									<div class="card">
										<div class="card-body">
											<h3 class="card-title">Secondary Contact</h3>
											<div class="row">
												<div class="col-md-6">
													<div class="input-block mb-3">
														<label class="col-form-label">Name <span class="text-danger">*</span></label>
														<input type="text" class="form-control" name="sname">
													</div>
												</div>
												<div class="col-md-6">
													<div class="input-block mb-3">
														<label class="col-form-label">Relationship <span class="text-danger">*</span></label>
														<input class="form-control" type="text" name="srel">
													</div>
												</div>
												<div class="col-md-6">
													<div class="input-block mb-3">
														<label class="col-form-label">Phone <span class="text-danger">*</span></label>
														<input class="form-control" type="text" name="snum">
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="submit-section">
										<button class="btn btn-primary submit-btn" type="submit" name="update2">Submit</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<!-- /Emergency Contact Modal -->

				<!-- Bank Information Modal -->
<div id="Bank_information_modal" class="modal custom-modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Personal Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form method="POST">
                    <?php
                    $jets2a = mysqli_query($db, "SELECT * FROM bank_details WHERE eid='$gid'");
                    $row2a = mysqli_fetch_array($jets2a);
                    ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-block mb-3">
                                <label class="col-form-label">Contact Start Date <span class="text-danger">*</span></label>
                                <input class="form-control" type="date" name="cstart" value="<?php echo $row2a['cstart']; ?>">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="input-block mb-3">
                                <label class="col-form-label">Contract End Date <span class="text-danger">*</span></label>
                                <input class="form-control" type="date" name="cend" value="<?php echo $row2a['cend']; ?>">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="input-block mb-3">
                                <label class="col-form-label">Bank Name <span class="text-danger">*</span></label>
                                <input class="form-control" type="text" name="bname" value="<?php echo $row2a['bname']; ?>">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="input-block mb-3">
                                <label class="col-form-label">Bank Acc. No</label>
                                <input class="form-control" type="text" name="accno" value="<?php echo $row2a['accno']; ?>">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="input-block mb-3">
                                <label class="col-form-label">IFSC Code</label>
                                <input class="form-control" type="text" name="ifsc" value="<?php echo $row2a['ifsc']; ?>">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="input-block mb-3">
                                <label class="col-form-label">PAN No.</label>
                                <input class="form-control" type="text" name="pan" value="<?php echo $row2a['pan']; ?>">
                            </div>
                        </div>
                    </div>

                    <div class="submit-section">
                        <button class="btn btn-primary submit-btn" type="submit" name="update3">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>   

                <!-- incident Modal -->
                <div id="incident_modal" class="modal custom-modal fade" role="dialog">
					<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Harassement</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body"> 

							<?php 
								// 	include "connect.php";

								//  	if(isset($_POST['update4']))
								//    {
								//      $eid=$_POST['eid'];
								//      $ename=$_POST['ename'];
								//      $dinc=$_POST['dinc'];
								//      $lincient=$_POST['lincient'];
								//      $hname=$_POST['hname'];
								//      $dincient=$_POST['dincient'];

								//      $result=mysqli_query($db, "INSERT INTO harassement (eid, ename, dinc, lincient, hname, dincient) VALUES ('$eid', '$ename', '$dinc', '$lincient', '$hname', '$dincient')");  

								// 	}
								?>


<form method="POST">  
    <?php 

        $data = mysqli_query($db, "SELECT * FROM employee WHERE eid='$gid'"); 
        $row = mysqli_fetch_array($data);
    ?>
    <div class="row"> 

        <input type="hidden" name="eid" class="form-control" value="<?php echo $row['eid']; ?>" readonly>

        <input type="hidden" name="name" value="<?php echo $row['name']; ?>">

        <div class="col-md-6">
            <div class="input-block mb-3">
                <label class="col-form-label">Date of Incident<span class="text-danger">*</span></label>
                <input class="form-control" type="date" name="dinc"  value="<?php echo $row5['dinc'];?>">
            </div>
        </div>

        <div class="col-md-6">
            <div class="input-block mb-3">
                <label class="col-form-label">Location of Incident<span class="text-danger">*</span></label>
                <input class="form-control" type="text" name="lincient" value="<?php echo $row5['lincient'];?>">
            </div>
        </div>

        <div class="col-md-6">
            <div class="input-block mb-3">
                <label class="col-form-label">Harasser’s Name<span class="text-danger">*</span></label>
                <input class="form-control" type="text" name="hname" value="<?php echo $row5['hname'];?>">
            </div>
        </div>

        <div class="col-md-6">
            <div class="input-block mb-3">
                <label class="col-form-label">Details of Incident<span class="text-danger">*</span></label>
                <input class="form-control" type="text" name="dincient" value="<?php echo $row5['dincient'];?>">
            </div>
        </div>
    </div>

    <div class="submit-section">
        <button class="btn btn-primary submit-btn" type="submit" name="submit">Submit</button>
    </div>
</form>
							</div>
						</div>
					</div>
				</div>
				<!-- /incient Modal -->

				<!-- /Page Content -->
    
    </div>
</div>

      
				<!-- /Project Tab -->
				
            </div>
			<!-- /Page Wrapper -->

        </div>
		<!-- /Main Wrapper --> 
			

		<!-- jQuery -->
       <script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="assets/js/jquery-3.7.1.min.js"></script>

		<!-- Bootstrap Core JS -->
        <script src="assets/js/bootstrap.bundle.min.js"></script>

		<!-- Slimscroll JS -->
		<script src="assets/js/jquery.slimscroll.min.js"></script>
		
		<!-- Select2 JS -->
		<script src="assets/js/select2.min.js"></script>
		
		<!-- Datetimepicker JS -->
		<script src="assets/js/moment.min.js"></script>
		<script src="assets/js/bootstrap-datetimepicker.min.js"></script>

		<!-- Datatable JS -->
		<script src="assets/js/jquery.dataTables.min.js"></script>
		<script src="assets/js/dataTables.bootstrap4.min.js"></script>
		
		<!-- Tagsinput JS -->
		<script src="assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.min.js"></script>

		 <!-- Theme Settings JS -->
		<script src="assets/js/layout.js"></script>
		<script src="assets/js/theme-settings.js"></script>
		<script src="assets/js/greedynav.js"></script>
		<!-- Custom JS -->
		<script src="assets/js/app.js"></script>
		
    </body>
</html>