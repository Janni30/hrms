<?php
    session_start();  
?>

<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">

<head>
        <title>Leave - BlackStone HRM</title>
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
              $page='leave';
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
								<h3 class="page-title">Leaves</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="admin-dashboard.php">Dashboard</a></li>
									<li class="breadcrumb-item active">Leaves</li>
								</ul>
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
                                $sql = mysqli_query($db, "SELECT * FROM att WHERE status='present' AND DATE(tdate)=CURDATE()");
								$tp = mysqli_num_rows($sql);
                                               ?>

                                     <h4><?php echo $tp; ?> <span>Today</span></h4>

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
                                $sql = mysqli_query($db, "SELECT * FROM leaves WHERE status='pending'");
								$ja = mysqli_num_rows($sql);
                                               ?>

                                     <h4><?php echo $ja; ?> <span>Today</span></h4>

								
							</div>
						</div>
					</div>
					<!-- /Leave Statistics -->
					
					<!-- Search Filter --> 
					<?php
include "connect.php";
$query = mysqli_query($db, "SELECT * FROM employee");
$row = [];
if ($query && mysqli_num_rows($query) > 0) {
    $row = mysqli_fetch_all($query, MYSQLI_ASSOC);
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
                    <input class="form-control floating datetimepicker" name="from_date" placeholder="From">
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3 col-lg-3 col-xl-3 col-12">
            <div class="input-block mb-3 form-focus">
                <div class="cal-icon">
                    <input class="form-control floating datetimepicker" name="to_date" placeholder="To">
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3 col-lg-3 col-xl-3 col-12">
            <button class="btn btn-success w-100" type="submit">Search</button>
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
$query = "SELECT * FROM leaves WHERE 1=1";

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
$result = mysqli_query($db, $query);
?>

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
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($row = mysqli_fetch_array($result)) {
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
                                <div class="dropdown-menu dropdown-menu-right">
                                    <form method="POST" action="adminleaveupdate.php">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>" readonly>
                                        <button class="dropdown-item" type="submit" name="status" value="approved"><i class="fa-regular fa-circle-dot text-success"></i> Approved</button>
                                        <button class="dropdown-item" type="submit" name="status" value="declined"><i class="fa-regular fa-circle-dot text-danger"></i> Declined</button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

				<!-- /Page Content -->
				
            </div>
			<!-- /Page Wrapper --> 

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