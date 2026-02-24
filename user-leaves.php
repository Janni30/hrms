<?php
    session_start();  
?>
<?php
    $user=$_SESSION["user"];
?>

<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">

<head>
        <title>Leave - BlackStone HRM</title>
		<?php 
      include "connect.php";
		include "head.php";
		?>
		
		<!-- Header -->
		<?php 
              $page='leaves';
            	include "h1.php";
            ?>
        <!-- /Header --> 

		<?php
     include "nav1.php";
	 ?>
		 
    </head>
    <body>
		<!-- Main Wrapper -->
        <div class="main-wrapper">
	

			<!-- Page Wrapper -->
            <div class="page-wrapper">
			
				<!-- Page Content -->
                <div class="content container-fluid">
				
					<!-- Page Header -->
					<div class="page-header">
						<div class="row align-items-center">
							<div class="col">
								<h3 class="page-title">Leaves</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="user-dashboard.php">Dashboard</a></li>
									<li class="breadcrumb-item active">Leaves</li>
								</ul>
							</div>
							<div class="col-auto float-end ms-auto">
								<a href="#" class="btn add-btn" data-bs-toggle="modal" data-bs-target="#add_leave"><i class="fa-solid fa-plus"></i> Add Leave</a>
							</div>
						</div>
					</div>
					<!-- /Page Header -->
					
					<!-- Leave Statistics -->
					<div class="row">
						<div class="col-md-4 d-flex">
							<div class="stats-info w-100">
								<h6>Today Presents</h6> 
								<?php
                                         $cdb = mysqli_query($db, "SELECT * FROM att WHERE status='present' AND DATE(tdate)=CURDATE()");
										 $cdd = mysqli_num_rows($cdb); 

										 
                                               ?>

                                     <h4><?php echo "$cdd"; ?> <span>Today</span></h4>
								
							</div>
						</div>
						<div class="col-md-4 d-flex">
							<div class="stats-info w-100">
							<h6>Today Absent</h6> 
								<?php
                                $sql = mysqli_query($db, "SELECT * FROM att WHERE status='absent' AND DATE(tdate)=CURDATE()");
								$as = mysqli_num_rows($sql);
                                               ?>

                                     <h4><?php echo $as; ?> <span>Today</span></h4>
								 
							</div>
						</div>
					
						<div class="col-md-4 d-flex">
							<div class="stats-info w-100">
								<h6>Pending Requests</h6>
								
								<?php
                                $sql = mysqli_query($db, "SELECT * FROM leaves WHERE eid='$user' AND status='pending'");
								$je = mysqli_num_rows($sql);
                                               ?>

                                     <h4><?php echo $je; ?> <span>Today</span></h4>
							</div>
						</div>
					</div>
					<!-- /Leave Statistics -->
					
					<!-- Search Filter -->
					<?php 
                          $query =mysqli_query($db,"SELECT * FROM employee WHERE eid='$user'");
                          if($query->num_rows> 0){
                            $row= mysqli_fetch_all($query, MYSQLI_ASSOC);
                          }
                                   ?>
<form method="post" action="">
    <div class="row filter-row">
        <div class="col-sm-6 col-md-3 col-lg-3 col-xl-3 col-12">
            <div class="input-block mb-3 form-focus">
                <select class="form-control" name="employee_id">
                    <option disabled selected value="">--SELECT--</option>
                    <?php
                    foreach ($row as $rows) {
                    ?>
                        <option value="<?php echo $rows['eid']; ?>"><?php echo $rows['eid']; ?> - <?php echo $rows['name']; ?></option>
                    <?php
                    }
                    ?> 
                </select>
            </div>
        </div>
        <div class="col-sm-6 col-md-3 col-lg-3 col-xl-3 col-12">
            <div class="input-block mb-3 form-focus">
                <div class="cal-icon">
                    <input id="from" class="form-control floating datetimepicker" name="from_date" placeholder="From">
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3 col-lg-3 col-xl-3 col-12">
            <div class="input-block mb-3 form-focus">
                <div class="cal-icon">
                    <input id="to" class="form-control floating datetimepicker" name="to_date" placeholder="To">
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3 col-lg-3 col-xl-3 col-12">
            <button id="search" class="btn btn-success w-100" type="submit">Search</button>
        </div>
    </div>
</form>
 
<?php
include "connect.php";

// Get filter values from the form
$employee_id = isset($_POST['employee_id']) ? $_POST['employee_id'] : '';
$from_date = isset($_POST['from_date']) ? $_POST['from_date'] : '';
$to_date = isset($_POST['to_date']) ? $_POST['to_date'] : '';

// Base query
$query = "SELECT * FROM leaves WHERE eid='$user'";

// Add filters to the query
if (!empty($from_date)) {
    $from_date = date('Y-m-d', strtotime($from_date));
    $query .= " AND lfrom >= '$from_date'";
}

if (!empty($to_date)) {
    $to_date = date('Y-m-d', strtotime($to_date));
    $query .= " AND lto <= '$to_date'";
}

// Execute the query
$jet = mysqli_query($db, $query);

?>

					<!-- /Search Filter -->

					<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table table-striped custom-table mb-0 datatable" id="filter">
                <thead>
                    <tr>
                        <th>Employee ID</th>
                        <th>Employee Name</th>
                        <th>Leave Type</th>
                        <th>From</th>
                        <th>To</th>
                        <th>No of Days</th>
                        <th>Reason</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($row = mysqli_fetch_array($jet)) {
                        // Fetch employee details
                        $dd = $row['eid'];
                        $data = mysqli_query($db, "SELECT * FROM employee WHERE eid='$dd'"); 
                        $rows = mysqli_fetch_array($data);
                        $ename = $rows['file_name'];
                    ?>
                    <tr>
                        <td><?php echo $row['eid']; ?></td>
                        <td>
                            <h2 class="table-avatar">
                                <a class="avatar"><img src="assets/eimg/<?php echo $ename; ?>" alt="User Image"></a>
                                <a><?php echo $row['ename']; ?></a>
                            </h2>
                        </td>
                        <td><?php echo $row['ltype']; ?></td>
                        <td><?php echo $row['lfrom']; ?></td>
                        <td><?php echo $row['lto']; ?></td>
                        <td><?php echo $row['lday']; ?> days</td>
                        <td><?php echo $row['reason']; ?></td>
                        <td class="text-center">
                            <div class="dropdown action-label">
                                <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                                    <?php 
                                    if ($row['status'] == 'pending') {
                                        echo '<i class="fa-regular fa-circle-dot text-info"></i>';
                                    } elseif ($row['status'] == 'approved') {
                                        echo '<i class="fa-regular fa-circle-dot text-success"></i>';
                                    } else {
                                        echo '<i class="fa-regular fa-circle-dot text-danger"></i>';
                                    }
                                    ?>  
                                    <?php echo $row['status']; ?>
                                </a>
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#edit_leave<?php echo $row['id'] ?>"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#delete_approve<?php echo $row['id']?>"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</a>
                                </div>
                            </div>
                        </td>
                    </tr>

										<!-- Edit Leave Modal -->
				<div id="edit_leave<?php echo $row['id']?>" class="modal custom-modal fade" role="dialog">
					<div class="modal-dialog modal-dialog-centered" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Edit Leave</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">
								<form method="POST" action="leaveupdate.php?id=<?php echo $row['id'];?>">
									<div class="row">
										<input type="hidden" name="id" value="<?php echo $row['id']; ?>" readonly>
        								<div class="col-lg-6 col-md-6 col-sm-12 mb-3">
        									<label class="col-form-label">Employee ID <span class="text-danger">*</span></label>
        									<input type="text" name="eid" class="form-control" value="<?php echo $row['eid'] ?>" readonly>
        								</div>
        								<div class="col-lg-6 col-md-6 col-sm-12 mb-3">
        									<label class="col-form-label">Employee Name <span class="text-danger">*</span></label>
        									<input type="text" name="ename" class="form-control" value="<?php echo $row['ename'] ?>" readonly>
        								</div>
        								<div class="col-lg-12 col-md-12 col-sm-12 mb-3">
        									<label class="col-form-label">Leave Type <span class="text-danger">*</span></label>
        									<select class="form-control" name="ltype">
												<option value="<?php echo $row['ltype'] ?>"><?php echo $row['ltype'] ?></option>
												<option value="Medical Leave">Medical Leave</option>
												<option value="Casual Leave">Casual Leave</option>
												<option value="Loss of Pay">Loss of Pay</option>
											</select>
        								</div>

        								<div class="col-lg-4 col-md-6 col-sm-12 mb-3">
        									<label class="col-form-label">From <span class="text-danger">*</span></label>
        									<input type="date" name="fdate" id="fdate1" class="form-control" value="<?php echo $row['lfrom'] ?>">
        								</div>
        								<div class="col-lg-4 col-md-6 col-sm-12 mb-3">
        									<label class="col-form-label">To <span class="text-danger">*</span></label>
        									<input type="date" name="tdate" id="tdate1" class="form-control" value="<?php echo $row['lto'] ?>">
        								</div>
        								<div class="col-lg-4 col-md-6 col-sm-12 mb-3">
        									<label class="col-form-label">No of Days <span class="text-danger">*</span></label>
        									<input type="number" name="nod" id="nod1" class="form-control" value="<?php echo $row['lday'] ?>" readonly>
        								</div>

        								<div class="col-lg-12 col-md-12 col-sm-12">
        									<label class="col-form-label">Leave Reason <span class="text-danger">*</span></label>
											<textarea rows="4" class="form-control" name="reason"><?php echo $row['reason'] ?></textarea>
        								</div>

        								<div class="submit-section">
											<button class="btn btn-primary submit-btn" type="submit">Update</button>
										</div>
        							</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<!-- /Edit Leave Modal -->

				<!-- Delete Leave Modal -->
				<div class="modal custom-modal fade" id="delete_approve<?php echo $row['id']?>" role="dialog">
					<div class="modal-dialog modal-dialog-centered">
						<div class="modal-content">
							<div class="modal-body">
								<div class="form-header">
									<h3>Delete Leave</h3>
									<p>Are you sure want to delete this leave?</p>
								</div>
								<div class="modal-btn delete-action">
									<div class="row">
										<div class="col-6">
											<a href="leavedelete.php?id=<?php echo $row['id'];?>" class="btn btn-primary continue-btn">Delete</a>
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
				<!-- /Delete Leave Modal -->
								<script>
								    function calculateDays() {
								        const fdate = document.getElementById('fdate1').value;
								        const tdate = document.getElementById('tdate1').value;

								        if (fdate && tdate) {
								            const startDate = new Date(fdate);
								            const endDate = new Date(tdate);
								            const timeDiff = endDate - startDate;
								            const dayDiff = Math.floor(timeDiff / (1000 * 3600 * 24)) + 1; // Add 1 to include the start date

								            document.getElementById('nod1').value = dayDiff;
								        } else {
								            document.getElementById('nod1').value = '';
								        }
								    }

								    document.getElementById('fdate1').addEventListener('change', calculateDays);
								    document.getElementById('tdate1').addEventListener('change', calculateDays);
								</script>
										<?php 
										}
										?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
                </div>
				<!-- /Page Content -->
				
				<!-- Add Leave Modal -->
				<div id="add_leave" class="modal custom-modal fade" role="dialog">
					<div class="modal-dialog modal-dialog-centered" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Add Leave</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">

								<?php 
									include "connect.php";

								 	if(isset($_POST['save']))
								   {
								     $eid=$_POST['eid'];
								     $ename=$_POST['ename'];
								     $ltype=$_POST['ltype'];
								     $fdate=$_POST['fdate'];
								     $tdate=$_POST['tdate'];
								     $nod=$_POST['nod'];
								     $reason=$_POST['reason'];
								     $status='pending';

								     $result=mysqli_query($db, "INSERT INTO leaves (eid, ename, ltype, lfrom, lto, lday, reason, status) VALUES ('$eid', '$ename', '$ltype', '$fdate', '$tdate', '$nod', '$reason','$status')");  

								     if($result) {
					                        echo '<script>alert("Leave added successfully")</script>';
					                        echo "<script>window.location='user-leaves.php';</script>";
					                    } else {
					                        echo "Error: " . mysqli_error($db);
					                    } 
									}
								?>

								<form method="POST">
									<?php 
									$data = mysqli_query($db,"SELECT * FROM employee WHERE eid='$user'"); 
									$row=mysqli_fetch_array($data);
        							$ename=$row['name'];
        							?>

        							<div class="row">
        								<div class="col-lg-6 col-md-6 col-sm-12 mb-3">
        									<label class="col-form-label">Employee ID <span class="text-danger">*</span></label>
        									<input type="text" name="eid" class="form-control" value="<?php echo $user;?>" readonly>
        								</div>
        								<div class="col-lg-6 col-md-6 col-sm-12 mb-3">
        									<label class="col-form-label">Employee Name <span class="text-danger">*</span></label>
        									<input type="text" name="ename" class="form-control" value="<?php echo $ename;?>" readonly>
        								</div>
        								<div class="col-lg-12 col-md-12 col-sm-12 mb-3">
        									<label class="col-form-label">Leave Type <span class="text-danger">*</span></label>
        									<select class="form-control" name="ltype">
												<option disabled selected>Select Leave Type</option>
												<option value="Medical Leave">Medical Leave</option>
												<option value="Casual Leave">Casual Leave</option>
												<option value="Loss of Pay">Loss of Pay</option>
											</select>
        								</div>

        								<div class="col-lg-4 col-md-6 col-sm-12 mb-3">
        									<label class="col-form-label">From <span class="text-danger">*</span></label>
        									<input type="date" name="fdate" id="fdate" class="form-control">
        								</div>
        								<div class="col-lg-4 col-md-6 col-sm-12 mb-3">
        									<label class="col-form-label">To <span class="text-danger">*</span></label>
        									<input type="date" name="tdate" id="tdate" class="form-control">
        								</div>
        								<div class="col-lg-4 col-md-6 col-sm-12 mb-3">
        									<label class="col-form-label">No of Days <span class="text-danger">*</span></label>
        									<input type="number" name="nod" id="nod" class="form-control" readonly>
        								</div>

        								<div class="col-lg-12 col-md-12 col-sm-12">
        									<label class="col-form-label">Leave Reason <span class="text-danger">*</span></label>
											<textarea rows="4" class="form-control" name="reason"></textarea>
        								</div>

        								<div class="submit-section">
											<button class="btn btn-primary submit-btn" type="submit" name="save">Submit</button>
										</div>
        							</div>
								</form>

								<script>
								    function calculateDays() {
								        const fdate = document.getElementById('fdate').value;
								        const tdate = document.getElementById('tdate').value;

								        if (fdate && tdate) {
								            const startDate = new Date(fdate);
								            const endDate = new Date(tdate);
								            const timeDiff = endDate - startDate;
								            const dayDiff = Math.floor(timeDiff / (1000 * 3600 * 24)) + 1; // Add 1 to include the start date

								            document.getElementById('nod').value = dayDiff;
								        } else {
								            document.getElementById('nod').value = '';
								        }
								    }

								    document.getElementById('fdate').addEventListener('change', calculateDays);
								    document.getElementById('tdate').addEventListener('change', calculateDays);
								</script>
							</div>
						</div>
					</div>
				</div>
				<!-- /Add Leave Modal -->
				
            </div>
			<!-- /Page Wrapper -->

        </div>
		<!-- /Main Wrapper -->
<!-- 
			<div class="offcanvas-footer border-top p-3 text-center"> 
				<div class="row"> 
					<div class="col-6"> 
						<button type="button" class="btn btn-light w-100 bor-rad-50" id="reset-layout">Reset</button> 
					</div> 
					<div class="col-6"> 
						<a href="https://themeforest.net/item/smarthr-bootstrap-admin-panel-template/21153150" target="_blank" class="btn btn-primary w-100 bor-rad-50">Buy Now</a> 
					</div> 
				</div> 
			</div> 
		</div>   -->

		<script>
document.getElementById('search').addEventListener('click', function() {
    const fromDate = document.getElementById('fromDate').value;
    const toDate = document.getElementById('toDate').value;
    const table = document.getElementById('filter');
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 1; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName('td');
        if (cells.length > 0) {
            const fromCell = cells[3].innerText; // "From" date in 4th column
            const toCell = cells[4].innerText;   // "To" date in 5th column

            const fromCellDate = new Date(fromCell);
            const toCellDate = new Date(toCell);

            if ((!fromDate || new Date(fromDate) <= fromCellDate) && (!toDate || new Date(toDate) >= toCellDate)) {
                rows[i].style.display = ''; // Show row if within range
            } else {
                rows[i].style.display = 'none'; // Hide row if not within range
            }
        }
    }
});
</script>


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