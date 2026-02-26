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
               <?php
$currentMonth = date('m');
$currentYear  = date('Y');

$balQuery = mysqli_query($db, "SELECT total FROM funds ORDER BY id DESC LIMIT 1");
$balanceRow = mysqli_fetch_assoc($balQuery);
$availableBalance = $balanceRow ? $balanceRow['total'] : 0;

$creditQuery = mysqli_query($db,
"SELECT SUM(cstatus) as totalCredit 
 FROM funds 
 WHERE MONTH(cdate)='$currentMonth' 
 AND YEAR(cdate)='$currentYear'");
$creditRow = mysqli_fetch_assoc($creditQuery);
$totalCredit = $creditRow['totalCredit'] ?? 0;

$debitQuery = mysqli_query($db,
"SELECT SUM(dstatus) as totalDebit 
 FROM funds 
 WHERE MONTH(cdate)='$currentMonth' 
 AND YEAR(cdate)='$currentYear'");
$debitRow = mysqli_fetch_assoc($debitQuery);
$totalDebit = $debitRow['totalDebit'] ?? 0;

$netAmount = $totalCredit - $totalDebit;
?>

<!-- SUMMARY ROW -->
<div class="row mb-4">

    <div class="col-md-3">
        <div class="card dash-widget">
            <div class="card-body">
                <span class="dash-widget-icon">
                    <i class="fa-solid fa-wallet"></i>
                </span>
                <div class="dash-widget-info">
                    <span>Available Balance</span>
                    <h3>₹ <?php echo number_format($availableBalance); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card dash-widget">
            <div class="card-body">
                <span class="dash-widget-icon bg-success">
                    <i class="fa-solid fa-arrow-down"></i>
                </span>
                <div class="dash-widget-info">
                    <span>This Month Credit</span>
                    <h3 class="text-success">₹ <?php echo number_format($totalCredit); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card dash-widget">
            <div class="card-body">
                <span class="dash-widget-icon bg-danger">
                    <i class="fa-solid fa-arrow-up"></i>
                </span>
                <div class="dash-widget-info">
                    <span>This Month Expense</span>
                    <h3 class="text-danger">₹ <?php echo number_format($totalDebit); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card dash-widget">
            <div class="card-body">
                <span class="dash-widget-icon bg-warning">
                    <i class="fa-solid fa-chart-line"></i>
                </span>
                <div class="dash-widget-info">
                    <span>Net This Month</span>
                    <h3>₹ <?php echo number_format($netAmount); ?></h3>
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
<div class="card shadow-sm border-0">
   

    <div class="card">
    <div class="card-header">
        <h4 class="card-title mb-0">Transaction History</h4>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Item</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Balance</th>
                    </tr>
                </thead>
                <tbody>

                <?php
                $i=1;
                $data = mysqli_query($db,"SELECT * FROM funds ORDER BY id DESC");
                while($row=mysqli_fetch_assoc($data)){

                    if($row['cstatus'] > 0){
                        $type = "<span class='badge bg-success'>Credit</span>";
                        $amount = $row['cstatus'];
                    }else{
                        $type = "<span class='badge bg-danger'>Debit</span>";
                        $amount = $row['dstatus'];
                    }
                ?>

                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo date('d-m-Y',strtotime($row['cdate'])); ?></td>
                        <td><?php echo $row['item'] ?? '-'; ?></td>
                        <td><?php echo $type; ?></td>
                        <td>₹ <?php echo number_format($amount); ?></td>
                        <td><strong>₹ <?php echo number_format($row['total']); ?></strong></td>
                    </tr>

                <?php } ?>

                </tbody>

                <tfoot>
                    <tr>
                        <td colspan="4" class="text-end fw-bold">Monthly Expense :</td>
                        <td class="text-danger fw-bold">
                            ₹ <?php echo number_format($totalDebit); ?>
                        </td>
                        <td></td>
                    </tr>
                </tfoot>

            </table>
        </div>
    </div>
</div>

</div>
            <!-- /Page Wrapper -->
            <!-- Add Expense Modal -->
<div id="add_expense" class="modal custom-modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Expense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <?php
                if(isset($_POST['save_expense'])){

                    $item   = $_POST['item'];
                    $date   = $_POST['date'];
                    $amount = $_POST['amount'];

                    $last = mysqli_query($db,"SELECT total FROM funds ORDER BY id DESC LIMIT 1");
                    $lastRow = mysqli_fetch_assoc($last);
                    $lastTotal = $lastRow ? $lastRow['total'] : 0;

                    $newTotal = $lastTotal - $amount;

                    mysqli_query($db,
                    "INSERT INTO funds (cdate,item,cstatus,dstatus,total)
                     VALUES('$date','$item','0','$amount','$newTotal')");

                    echo "<script>window.location='provided-fund.php';</script>";
                }
                ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Item Name</label>
                        <input type="text" name="item" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Amount</label>
                        <input type="number" name="amount" class="form-control" required>
                    </div>

                    <div class="text-end">
                        <button type="submit" name="save_expense" class="btn btn-danger">
                            Save Expense
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>


<!-- Add Fund Modal -->
<div id="add_fund" class="modal custom-modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Fund</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <?php
                if(isset($_POST['save_fund'])){

                    $amount = $_POST['amount'];
                    $today  = date('Y-m-d');

                    $last = mysqli_query($db,"SELECT total FROM funds ORDER BY id DESC LIMIT 1");
                    $lastRow = mysqli_fetch_assoc($last);
                    $lastTotal = $lastRow ? $lastRow['total'] : 0;

                    $newTotal = $lastTotal + $amount;

                    mysqli_query($db,
                    "INSERT INTO funds (cdate,cstatus,dstatus,total)
                     VALUES('$today','$amount','0','$newTotal')");

                    echo "<script>window.location='provided-fund.php';</script>";
                }
                ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Amount</label>
                        <input type="number" name="amount" class="form-control" required>
                    </div>

                    <div class="text-end">
                        <button type="submit" name="save_fund" class="btn btn-success">
                            Save Fund
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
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