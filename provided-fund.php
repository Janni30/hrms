<?php
include "connect.php";
?>

<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">

<head>
    <title>Provided Fund - BlackStone HRM</title>
        
    <?php
    include "head.php";
    ?>  


         
    </head>
    <body>
        <!-- Main Wrapper -->
        <div class="main-wrapper">
        
        <!-- Header -->
            <?php
                $page='fund';
                include "header.php";
            ?>
        <!-- /Header -->
            
        <!-- Sidebar -->
            <?php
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
                                <h3 class="page-title">Provided Fund</h3>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="admin-dashboard.php">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Provided Fund</li>
                                </ul>
                            </div>
                            
                            <div class="col-auto float-end ms-auto mt-4">
                                <a href="#" class="btn add-btn mx-2" data-bs-toggle="modal" data-bs-target="#add_fund"><i class="fa-solid fa-plus"></i> Add Fund</a>

                                <a href="#" class="btn add-btn mx-2" data-bs-toggle="modal" data-bs-target="#add_expense"><i class="fa-solid fa-plus"></i> Add Expense</a>
                            </div>
                        </div>
                    </div>
                    <!-- /Page Header -->
                    
                    <!-- Search Filter -->
                    <div class="row">
                        
                        <div class="col-sm-12 col-md-6 col-lg-4 col-xl-4 col-12"> 
                            <div class="card dash-widget">
                                <div class="card-body">
                                    <span class="dash-widget-icon"><i class="fa-solid fa-money-bill-wave"></i></span>
                                    <div class="dash-widget-info">
                                        <span style="font-size: 13px;">Available funds</span>
                                        <?php
                                        $af=mysqli_query($db,"SELECT total FROM funds ORDER BY id DESC LIMIT 1");
                                
                                $afs = $af->fetch_assoc();
                                $ff = $afs["total"];
                                        ?>
                                        <h1>₹ <?php echo "$ff"; ?></h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-4 col-xl-4 col-12">
                            <div class="card dash-widget">
                                <div class="card-body">
                                    <span class="dash-widget-icon"><i class="fa-solid fa-money-bill-wave"></i></span>

                                    <?php
                                        $af1=mysqli_query($db,"SELECT cdate,cstatus FROM funds WHERE status='cstatus' ORDER BY id DESC LIMIT 1");
                                
                                $afs1 = $af1->fetch_assoc();
                                $fcd = $afs1["cdate"];
                                $fcs = $afs1["cstatus"];
                                    ?>

                                    <div class="dash-widget-info">
                                        <span><span style="font-size: 13px;">Last payment</span> <b><?php echo "$fcd"; ?></b></span>
                                        <h1>₹ <?php echo "$fcs"; ?></h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                           
                    </div>
                    <!-- /Search Filter -->

                        <h3>History</h3>

<script>

   document.getElementById('search').addEventListener('click', function() {
    const fromDate = document.getElementById('from').value;
    const toDate = document.getElementById('to').value;
    const table = document.getElementById('filter');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    let totalCreditAmount = 0;
    let totalDebitAmount = 0;

    console.log('From Date:', fromDate);
    console.log('To Date:', toDate);

    for (let i = 0; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName('td');
        if (cells.length > 0) {
            const date = new Date(cells[1].innerText);
            const creditStatus = parseFloat(cells[3].innerText.replace('₹', ''));
            const debitStatus = parseFloat(cells[4].innerText.replace('₹', '')); // Assuming Debit Status is in the 5th column (index 4)

            console.log('Row:', i, 'Date:', date, 'Credit:', creditStatus, 'Debit:', debitStatus);

            if ((!isNaN(creditStatus) || !isNaN(debitStatus)) && 
                (!fromDate || new Date(fromDate) <= date) && 
                (!toDate || new Date(toDate) >= date)) {
                rows[i].style.display = '';
                totalCreditAmount += !isNaN(creditStatus) ? creditStatus : 0;
                totalDebitAmount += !isNaN(debitStatus) ? debitStatus : 0;
            } else {
                rows[i].style.display = 'none';
            }
        }
    }

    document.getElementById('totalCreditAmount').innerText = totalCreditAmount.toFixed(2);
    document.getElementById('totalDebitAmount').innerText = totalDebitAmount.toFixed(2);
});

</script> 

<form method="GET" action="">
    <div class="row filter-row">
        <div class="col-sm-6 col-md-3 col-lg-3 col-xl-2 col-12"> 
            <label>From</label> 
            <div class="input-block mb-3 form-focus">
                <div>
                    <input class="form-control floating" type="date" id="from" name="from" value="<?php echo isset($_GET['from']) ? $_GET['from'] : ''; ?>">
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3 col-lg-3 col-xl-2 col-12">
            <label>To</label>   
            <div class="input-block mb-3 form-focus">
                <div>
                    <input class="form-control floating" type="date" id="to" name="to" value="<?php echo isset($_GET['to']) ? $_GET['to'] : ''; ?>">
                </div>
            </div>
        </div> 
        <div class="col-sm-6 col-md-3 col-lg-3 col-xl-2 col-12">
            <div class="input-block mb-3 form-focus"> 
                <div>
                    <input class="form-control floating" type="submit" value="Search" id="search" style="padding: 12px 12px 12px;margin-top:21px;background:#ff9b44;color:white;">
                </div>
            </div> 
        </div>                 
    </div>
</form>

<?php
$fromDate = isset($_GET['from']) ? $_GET['from'] : '';
$toDate = isset($_GET['to']) ? $_GET['to'] : '';

// Construct the base query
$query = "SELECT * FROM funds WHERE 1";

// Append the date filter conditions
if (!empty($fromDate) && !empty($toDate)) {
    $query .= " AND cdate BETWEEN '$fromDate' AND '$toDate'";
} elseif (!empty($fromDate)) {
    $query .= " AND cdate >= '$fromDate'";
} elseif (!empty($toDate)) {
    $query .= " AND cdate <= '$toDate'";
} else {
    // If no dates are provided, default to the current month
    $query .= " AND MONTH(cdate) = MONTH(CURDATE()) AND YEAR(cdate) = YEAR(CURDATE())";
}

// Execute the query
$jet = mysqli_query($db, $query);
?>

<!-- Table to display the filtered results -->
<div class="table-responsive">
    <table class="table table-striped custom-table mb-0" id="filter">
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Item</th>
                <th>Credit Status</th>
                <th>Debit Status</th>
                <th>Available Balance</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 1;
            while ($row = mysqli_fetch_array($jet)) {
            ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><strong><?php echo $row['cdate']; ?></strong></td>
                    <td><?php echo $row['item']; ?></td>
                    <td class="text-success"><?php echo $row['cstatus']; ?></td>
                    <td class="text-danger"><?php echo $row['dstatus']; ?></td>
                    <td><?php echo $row['total']; ?></td>
                </tr>
            <?php
            }
            ?>

                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <?php
                    // Get the current month and year
                    $currentMonth = date('m');
                    $currentYear = date('Y');

                    // Query to sum cstatus for the current month
                     $ct = mysqli_query($db, "SELECT SUM(cstatus) as ctol FROM funds WHERE MONTH(cdate) = '$currentMonth' ");
                     $ct1 = mysqli_fetch_array($ct);
                     $fct = $ct1['ctol'];
                     ?>
                     <td class="text-success" style="font-size: 23px; font-weight: bold;"><?php echo "$fct"; ?></td>
                     <?php
                     // Query to sum dstatus for the current month
                     $dt = mysqli_query($db, "SELECT SUM(dstatus) as dtol FROM funds WHERE MONTH(cdate) = '$currentMonth' ");
                     $dt1 = mysqli_fetch_array($dt);
                     $fdt = $dt1['dtol'];
                     ?>

                                      <td class="text-danger" style="font-size: 23px; font-weight: bold;" type="hidden"><?php echo "$fdt"; ?></td>
                                      <td style="font-size: 23px; font-weight: bold;" type="hidden"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
         </div>

         
                <!-- /Page Content -->


                <!-- Add Expense Modal -->
                <div id="add_expense" class="modal custom-modal fade" role="dialog">
                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Add Expense</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <?php

                                    if(isset($_POST['submit1']))
                                    {
                                    $cdate = $_POST['pdate'];
                                    $item=$_POST['item'];
                                    $status = 'dstatus';
                    $dstatus = $_POST['amt'];

                    $res1 = mysqli_query($db, "SELECT total FROM funds ORDER BY id DESC LIMIT 1");

                    if ($res1->num_rows > 0) {
                    // Fetch the last ID
                      $roww = $res1->fetch_assoc();
                      $lastId = $roww["total"];

                      // Increment the last ID by one
                      $newId = $lastId - $dstatus;
                    }

                    $total = $newId;

                    $get=mysqli_query($db,"INSERT INTO funds (cdate, item, status, dstatus, total) VALUES('$cdate', '$item', '$status', '$dstatus', '$total')");
                    echo "<script> window.location='provided-fund.php';</script>";
                    }

                    ?>
                    
                                <form method="POST">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="input-block mb-3">
                                                <label class="col-form-label">Item Name</label>
                                                <input class="form-control" type="text" name="item">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="input-block mb-3">
                                                <label class="col-form-label">Purchase Date</label>
                                                <div><input class="form-control" type="date" name="pdate"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="input-block mb-3">
                                                <label class="col-form-label">Amount</label>
                                                <input placeholder="₹1000" class="form-control" type="text" name="amt">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="submit-section mb-3">
                                                <button class="btn btn-primary submit-btn" type="submit" name="submit1">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Add Expense Modal -->
                
                <!-- Add Fund Modal -->
                <div id="add_fund" class="modal custom-modal fade" role="dialog">
                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Add Fund</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <?php

                                if(isset($_POST['submit']))
                                 {                  
                                        $cdate=$_POST['cdate'];
                                        $status='cstatus';
                                    $cstatus=$_POST['cstatus'];

                                    $res = mysqli_query($db, "SELECT total FROM funds ORDER BY id DESC LIMIT 1");

                    if ($res->num_rows > 0) {
                    // Fetch the last ID
                      $roww = $res->fetch_assoc();
                      $lastId = $roww["total"];

                      // Increment the last ID by one
                      $newId = $lastId + $cstatus;
                    }
                    else
                    {
                        $newId = $_POST['cstatus'];
                    }

                    $total = $newId;

                                    $get=mysqli_query($db,"INSERT INTO funds (cdate, status, cstatus, total) VALUES('$cdate', '$status', '$cstatus', '$total')");
                                    echo "<script> window.location='provided-fund.php';</script>";
                                 }

                                ?>
                                <form method="POST">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="input-block">
                                                <label class="col-form-label">Enter Amount</label>
                                                <input class="form-control" type="date" id="currentDateInput" name="cdate" readonly style="display: none;">
                                                <input class="form-control" type="text" name="cstatus">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="submit-section mb-3">
                                                <button class="btn btn-primary submit-btn" type="submit" name="submit">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Add Fund Modal --> 



                <script>
                    document.addEventListener('DOMContentLoaded', (event) => {
    // Get the current date
    const now = new Date();
    const year = now.getFullYear();
    let month = now.getMonth() + 1; // getMonth() returns month from 0 to 11
    let day = now.getDate();

    // Format the month and day with leading zeros if necessary
    month = month < 10 ? '0' + month : month;
    day = day < 10 ? '0' + day : day;

    // Format the date in yyyy-mm-dd format
    const currentDate = ${year}-${month}-${day};

    // Set the input field's value to the current date
    document.getElementById('currentDateInput').value = currentDate;
});
                </script> 


                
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