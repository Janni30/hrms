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
						<li><a class="<?php if($page=='holidays'){echo 'active';} ?>" href="holidays.php">Holidays</a></li>
						<li><a class="<?php if($page=='leave'){echo 'active';} ?>" href="leaves.php">Leaves (User) <span class="badge rounded-pill bg-primary float-end"></span></a></li>
					  </ul>
				</li>
				<li class="submenu">
					<a href="#"><i class="la la-rocket"></i> <span> Projects</span> <span class="menu-arrow"></span></a>
					<ul>
						<li><a href="task.php">Tasks</a></li>
						
					</ul>
				</li> 
			</ul>
		</div>
	</div>
</div>
