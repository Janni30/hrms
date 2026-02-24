<div class="sidebar" id="sidebar">
	<div class="sidebar-inner slimscroll">
		<div id="sidebar-menu" class="sidebar-menu">
		<ul class="sidebar-vertical">
				<li class="menu-title"> 
					<span>Main</span>
				</li>
				<li>
					<a class="<?php if($page=='home'){echo 'active';} ?>" href="admin-dashboard.php"><i class="la la-dashboard"></i> <span>Admin Dashboard</span></a>
				</li>
				  
				<li class="menu-title"> 
					<span>Employees</span>
				</li>
				<li class="submenu">
					<a href="#" class="noti-dot"><i class="la la-user"></i> <span> Employees</span> <span class="menu-arrow"></span></a>
					<ul>
						<li><a class="<?php if($page=='employee'){echo 'active';} ?>" href="employees.php">All Employees</a></li>
						<!-- <li><a class="<?php if($page=='document'){echo 'active';} ?>" href="document.php">Document</a></li> -->
						<li><a class="<?php if($page=='holidays'){echo 'active';} ?>" href="holidays.php">Holidays</a></li>
						<?php
							include "connect.php";
        					$sel=mysqli_query($db,"SELECT * FROM leaves WHERE status='pending'");
        					$dd=mysqli_num_rows($sel);
						?>
						<li><a class="<?php if($page=='leave'){echo 'active';} ?>" href="leaves.php">Leaves (Admin) <span class="badge rounded-pill bg-primary float-end"><?php echo "$dd"; ?></span></a></li>
					  
						<li><a class="<?php if($page=='attendance'){echo 'active';} ?>" href="attendance.php">Attendance (Admin)</a></li>
						<li><a class="<?php if($page=='dept'){echo 'active';} ?>" href="designations.php">Dept & Designations</a></li>	
						<!-- <li><a class="<?php if($page=='query'){echo 'active';} ?>" href="query.php">Query</a></li>		 -->
					</ul>
				</li>
				<li class="menu-title"> 
					<span>HR</span>
				</li>
				<li class="submenu">
					<a href="#"><i class="la la-files-o"></i> <span> Sales </span> <span class="menu-arrow"></span></a>
					<ul>
					<li><a class="<?php if($page=='fund'){echo 'active';} ?>" href="provided-fund.php">Provided Fund and Expenses</a></li>
					</ul>
				</li>
				<li class="submenu">
					<a href="#"><i class="la la-money"></i> <span> Payroll </span> <span class="menu-arrow"></span></a>
					<ul>
						<li><a href="salary.php"> Employee Salary </a></li>
						<!-- <li><a href="Compliance.php"> Compliance Document </a></li> -->

					</ul>
				</li>
			</ul>
		</div>
	</div>
</div>
