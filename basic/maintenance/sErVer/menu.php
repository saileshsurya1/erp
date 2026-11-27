<?php require_once('auth.php'); ?>

<!-- Menu Portion --> 
<div class="navbar-default sidebar" role="navigation">
    <div class="sidebar-nav navbar-collapse">
        <ul class="nav" id="side-menu">
			
            <li>
                <a href="index.php" style="color: #1eb575;"><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
            </li>		
			
			<li>
                <a href="#" style="color: #1eb575;"><i class="fa fa-edit fa-fw"></i> Maintenance<span class="fa arrow"></span></a>
                <ul class="nav nav-second-level">
                    <li>
                        <a href="#" style="color: #d02525;"><i class="fa fa-map-marker fa-fw"></i> Manage Complaints<span class="fa arrow"></span></a>
                        <ul class="nav nav-second-level" style="margin-left: 15px;">
                            
							<?php if($_SESSION['MAINTENANCE_SESS_USERTYPE']=='1' AND ($_SESSION['MAINTENANCE_SESS_ID']=='1' || $_SESSION['MAINTENANCE_SESS_ID']=='2' || $_SESSION['MAINTENANCE_SESS_ID']=='26' || $_SESSION['MAINTENANCE_SESS_ID']=='68' || $_SESSION['MAINTENANCE_SESS_ID']=='16' || $_SESSION['MAINTENANCE_SESS_ID']=='83')) { ?>
                            <li><a href="addcomplaint.php" style="color: #837d11;"> Register A Complaint</a></li>
                            <li><a href="givencomplaints.php" style="color: #837d11;"> Complaints By Me</a></li>
                            <?php } ?>
							
							<li><a href="mycomplaints.php" style="color: #837d11;"> Complaints To Me</a></li>

                            <li><a href="cmpltcomplaints.php" style="color: #837d11;"> Completed Complaints</a></li>

                            <?php if($_SESSION['MAINTENANCE_SESS_USERTYPE']=='1' AND ($_SESSION['MAINTENANCE_SESS_ID']=='1' || $_SESSION['MAINTENANCE_SESS_ID']=='2' || $_SESSION['MAINTENANCE_SESS_ID']=='26' || $_SESSION['MAINTENANCE_SESS_ID']=='68' || $_SESSION['MAINTENANCE_SESS_ID']=='16' || $_SESSION['MAINTENANCE_SESS_ID']=='83')) { ?>
                            <li><a href="complaints.php" style="color: #837d11;">All Complaints</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                    <li>
                        <a href="sitereports.php" style="color: #d02525;"><i class="fa fa-list-alt fa-fw"></i> Site Reports</a>
                    </li>
                </ul>
                <!-- /.nav-second-level -->
            </li>
							
            <?php if($_SESSION['MAINTENANCE_SESS_USERTYPE']=='1') { // This Menu is set for only to ADMIN User ?>							
            <li>
                <a href="#" style="color: #1eb575;"><i class="fa fa-wrench fa-fw"></i> Master Data<span class="fa arrow"></span></a>
                <ul class="nav nav-second-level">
                <?php if($_SESSION['MAINTENANCE_SESS_USERTYPE']=='1' AND ($_SESSION['MAINTENANCE_SESS_ID']=='2')) { // This Menu is set for only to Super ADMIN User ?>
                    <li>
                        <a href="mngemp.php" style="color: #d02525;"><i class="fa fa-users fa-fw"></i> Manage Employee</a>
                    </li>
                    <?php } ?>
                    <li>
                        <a href="mngproject.php" style="color: #d02525;"><i class="fa fa-tasks fa-fw"></i> Manage Project</a>
                    </li>
					<li>
                        <a href="mngsubproject.php" style="color: #d02525;"><i class="fa fa-files-o fa-fw"></i> Manage Sub-Project</a>
                    </li>
                    <li>
                        <a href="#" style="color: #1eb575;"><i class="fa fa-map-marker fa-fw"></i> Manage Location<span class="fa arrow"></span></a>
                        <ul class="nav nav-second-level" style="margin-left: 15px;">
                            <li><a href="mngstate.php" style="color: #837d11;"> Manage State</a></li>
                            <li><a href="mngdist.php" style="color: #837d11;"> Manage District</a></li>
                            <li><a href="mngblock.php" style="color: #837d11;"> Manage Block</a></li>
                            <li><a href="mnggp.php" style="color: #837d11;"> Manage Gram Panchayat</a></li>
                            <li><a href="mngvillage.php" style="color: #837d11;"> Manage Village</a></li>
                        </ul>    
                    </li>
				    <li>
                        <a href="mngstatus.php" style="color: #d02525;"><i class="fa fa-line-chart fa-fw"></i> Manage Project Status</a>
                    </li> 
                    <li>
                        <a href="mngmaterial.php" style="color: #d02525;"><i class="fa fa-cogs fa-fw"></i> Manage Materials</a>
                    </li>
                </ul>
                <!-- /.nav-second-level -->
            </li>				
							
            <?php } ?>

			<li>
                <a href="pguide.php" style="color: #1eb575;"><i class="fa fa-table fa-fw"></i> Process Guide</a>
            </li>
        </ul>
    </div>
</div>	
				
				
				
				