<?php require_once('../auth.php'); ?>



<style>
    .sidebar ul li a.active {
        background-color: antiquewhite !important;
    }
</style>

<!-- Menu Portion --> 
				<div class="navbar-default sidebar" role="navigation" style="position: fixed; overflow-y: auto; top: 0; bottom: 0;">
                    <div class="sidebar-nav navbar-collapse">
                        <ul class="nav" id="side-menu">
                            <li>
                                <a href="index.php"><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
                            </li>
		
							<li>
                                <a href="#"><i class="fa fa-edit fa-fw"></i> Project<span class="fa arrow"></span></a>
                                <ul class="nav nav-second-level">
                                    <li>
                                        <a href="view_report.php" style="color: #8B0000;">Daily Progress Report</a>
                                    </li>
                                </ul>
                                <!-- /.nav-second-level -->
                            </li>
                        </ul>
                    </div>
                </div>
				
				
				
<!-- // Used For "share innovation" floating right button -->				
<style type="text/css">
.float {
position: absolute;
width: 135px;
height: 35px;
top: 350px;
right: 0;
line-height: 34px;
background-color: #337ab7;
text-align: center;
border-radius: 6px;
font-weight: bold;
       }

.float2 {
position: absolute;
width: 135px;
height: 35px;
top: 400px;
right: 0;
line-height: 34px;
background-color: #5cb85c;
text-align: center;
border-radius: 6px;
font-weight: bold;
        }
</style>
				
				
				
				
				