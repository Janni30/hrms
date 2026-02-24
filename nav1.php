<div class="sidebar" id="sidebar">
	<div class="sidebar-inner slimscroll">
		<div id="sidebar-menu" class="sidebar-menu">
		<ul class="sidebar-vertical">
				<li class="menu-title"> 
					<span>Main</span>
				</li>
				<li>
					<a class="<?php if($page=='home'){echo 'active';} ?>" href="user-dashboard.php"><i class="la la-dashboard"></i> <span>User Dashboard</span></a>
				</li>
				  
				<li class="menu-title"> 
					<span>Employees</span>
				</li>
				<li class="submenu">
					<a href="#" class="noti-dot"><i class="la la-user"></i> <span> Employees</span> <span class="menu-arrow"></span></a>
					<ul>
						<li><a class="<?php if($page=='employee'){echo 'active';} ?>" href="user-profile.php">Profile</a></li>
						<li><a class="<?php if($page=='holidays'){echo 'active';} ?>" href="user-holiday.php">Holidays</a></li>
						<li><a class="<?php if($page=='leaves'){echo 'active';} ?>" href="user-leaves.php">leaves</a></li>
						<li><a class="<?php if($page=='attendance'){echo 'active';} ?>" href="user-attendance.php">Attendance</a></li>
						<!-- <li><a class="<?php if($page=='compliance'){echo 'active';} ?>" href="user-compliance.php">Compliance</a></li> -->

					</ul>
				</li>
			</ul>
		</div>
	</div>
</div>
