

<?php
include "connect.php";
?>

<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">

<head>
        <title>Document - BlackStone HRM</title>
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
								<h3 class="page-title">Employee Document</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="admin-dashboard.php">Dashboard</a></li>
									<li class="breadcrumb-item active">Document</li>
								</ul>
							</div> 
						</div>
					</div>
					<!-- /Page Header --> 
                             
                    
                    <form action="" method="POST" enctype="multipart/form-data">
    <div class="row">
        <div class="col-sm-6">
            <div class="input-block mb-3">
                <label class="col-form-label">Employee Photo</label>
                <input class="form-control" type="file" name="image" required>
            </div>
        </div>

        <div class="col-sm-6">
            <div class="input-block mb-3">
                <label class="col-form-label">Aadhar Image</label>
                <input class="form-control" type="file" name="aadhar_image">
            </div>
        </div>

        <div class="col-sm-6">
            <div class="input-block mb-3">
                <label class="col-form-label">PAN Image</label>
                <input class="form-control" type="file" name="pan_image">
            </div>
        </div>

        <div class="col-sm-12">
            <button type="submit" name="save" class="btn btn-primary">Upload Images</button>
        </div>
    </div>
</form>

<?php

// Helper function to upload images
function uploadImage($file, $folder) {
    $filename = basename($file['name']);
    $imageFileType = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $allowed_extensions = ['jpg', 'jpeg', 'png'];

    if (in_array($imageFileType, $allowed_extensions)) {
        $newFileName = uniqid() . '.' . $imageFileType;
        $uploadPath = $folder . $newFileName;

        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return $newFileName;
        } else {
            echo "Error uploading: " . $file['name'] . "<br/>";
            return false;
        }
    } else {
        echo "Invalid file type for: " . $file['name'] . "<br/>";
        return false;
    }          aadhar,pan,photo,
}

// Handle form submission
if (isset($_POST['save'])) { 
    $eid=$_POST['eid'];
    $ename=$_POST['ename'];
    $photo = uploadImage($_FILES['image'], 'assets/eimg/');
    $aadhar = uploadImage($_FILES['aadhar_image'], 'assets/aadhar/');
    $pan = uploadImage($_FILES['pan_image'], 'assets/pan/');

        
        $sql = "INSERT INTO docum (photo, aadhar_image, pan_image, uploaded_at) 
                VALUES ('$photo', '$aadhar', '$pan', NOW())";

 
}

?>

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
				