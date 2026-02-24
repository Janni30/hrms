<div id="edit_leave" class="modal custom-modal fade" role="dialog">
					<div class="modal-dialog modal-dialog-centered" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Add Leave</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">
								<form method="POST">
									<div class="input-block mb-3">

										<label class="col-form-label" name="leave_type">Leave Type <span class="text-danger">*</span></label>
										<div class="form-floating">
										<select class="form-select" id="floatingSelect" aria-label="Floating label select example">
				                           <option> -- Select -- </option>
				                           <option>Casual Leave</option>
				                           <option>Medical Leave</option>
				                           <option>Loss of Pay</option>
			                           </select>
		                             </div>

									</div>
									<div class="input-block mb-3">
										<label class="col-form-label" name="from">From <span class="text-danger">*</span></label>
										<div class="cal-icon">
											<input class="form-control datetimepicker" type="text">
										</div>
									</div>
									<div class="input-block mb-3">
										<label class="col-form-label" name="to">To <span class="text-danger">*</span></label>
										<div class="cal-icon">
											<input class="form-control datetimepicker" type="text">
										</div>
									</div>
									<div class="input-block mb-3">
										<label class="col-form-label" name="days">Number of days <span class="text-danger">*</span></label>
										<input class="form-control">
									</div>
									
									<div class="input-block mb-3">
										<label class="col-form-label" name="raeson">Leave Reason <span class="text-danger">*</span></label>
										<textarea rows="4" class="form-control"></textarea>
									</div>
									<div class="submit-section">
										<button class="btn btn-primary submit-btn" name="sav" type="submit">Submit</button>
									</div>
								</form>
							</div>
						</div>
					</div>
							</div>

                            <div class="modal custom-modal fade" id="delete_approve" role="dialog">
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
											<a href="javascript:void(0);" class="btn btn-primary continue-btn">Delete</a>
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
                <?php

if(isset($_POST['sav']))
{
$leave_type=$_POST['leave_type'];
$from=$_POST['from'];
   $to=$_POST['to'];
$days=$_POST['days'];
$raeson=$_POST['raeson']; 
$resul=mysqli_query($db,"INSERT INTO leave (leave_type,from,to,days,raeson) VALUES('$leave_type','$from','$to','$days','$raeson')");
if($resul){
 echo '<script>alert("successfully")</script>'; 
echo "<script> window.location='user-leaves.php';</script>";
}else{
    echo"Pending";
}
}
?>

</body>