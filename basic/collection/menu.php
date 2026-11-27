<?php //require_once('auth.php'); ?>
<?php
  //require_once('config.php');
  if (session_id() == ""){
	  session_start(); 
	}
?>



<script type="text/javascript">

// To active third level menu on active mode upon visit By:Jitendra //

$(document).ready(function() { 



var url = window.location;
$('ul.nav a').filter(function () {

    return this.href == url;

}).addClass('active').parents('#side-menu ul').addClass('in');



});

</script>


<!-- Custom style change in Menu By:Jitendra -->
<style>
  .navbar-default {
	  background-color: #FFF;
  }

  .sidebar ul li a.active {
      background-color: #5cb85c  !important;
	  color: #000;
	  font-weight:bold;
  }
  .navbar-default ul li a:hover {
      background-color: #f0ad4e  !important;
	  color: #000;
	  font-weight:bold;
  }
  .navbar-default ul li a:focus {
      background-color: #337ab7  !important;
	  font-weight:bold;
  }
  
  .nav-first-level li a {
	  color:#000;
	   
  }
  
  .nav .nav-second-level li a {
	  color:#F40606;
	  
  }
  
  .nav .nav-third-level li a {
	  color:#1f1801;;
	   
  }
  .nav .nav-fourth-level li a {
	  color:#09a3d2;
	   
  }
  .nav .nav-fifth-level li a {
	  color:#bb1eb1;
	   
  }
</style>



<!-- Menu Portion --> 
<div class="navbar-default sidebar" role="navigation" style="position: fixed; overflow-y: auto; top: 0; bottom: 0;">
  <div class="sidebar-nav navbar-collapse">

  <ul class="nav nav-first-level" id="side-menu">
    <li>
      <a href="<?php echo SITE_URL; ?>/basic/index.php" ><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
    </li>

    <li>
      <a href="#" ><i class="fa fa-tasks fa-fw"></i> Task<span class="fa arrow"></span></a>
      <ul class="nav nav-second-level">
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/task/index.php" ><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/task/panel/taskassign.php" ><i class="fa fa-plus-square fa-fw"></i> Assign Task</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/task/panel/selftask.php" ><i class="fa fa-user fa-fw"></i> Self Assign Task</a>
        </li>
        <li>
          <a href="#" ><i class="fa fa-table fa-fw"></i> My Task <span class="fa arrow"></span></a>
          <ul class="nav nav-third-level">
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/task/panel/mytask.php" >Task To Me</a>
            </li>
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/task/panel/giventask.php" >Task By Me</a>
            </li>
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/task/panel/compttask.php" >Completed Task</a>
            </li>
          </ul>
          <!-- /.nav-third-level -->
        </li>

		<?php 

		  $taskID = array("1","2","215","216","219","83","8","6","42","74","16","175","84"); // Setting Up the user id's who gonna access this.

		  if (in_array($_SESSION['ERP_SESS_ID'], $taskID))  

		{ ?>

        <li>
          <a href="<?php echo SITE_URL; ?>/basic/task/panel/alltask.php" ><i class="fa fa-bar-chart-o fa-fw"></i> All Task</a>
        </li>
        <?php } ?>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/task/panel/dailywu.php" ><i class="fa fa-pie-chart fa-fw"></i> Daily Work Update</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/task/panel/innovation.php" ><i class="fa fa-share-square-o fa-fw"></i> Share Innovation</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/task/panel/suggestion.php" ><i class="fa fa-universal-access fa-fw"></i> Suggestion Invited</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/task/panel/pguide.php" ><i class="fa fa-file-text fa-fw"></i> Process Guide</a>
        </li>
      </ul>
      <!-- /.nav-second-level -->
    </li>  

      
  <!-- Expense Section -->

    <li>
      <a href="#" ><i class="fa fa-dollar fa-fw"></i> Expense <span class="fa arrow"></span></a>
      <ul class="nav nav-second-level">
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/expense/index.php" > Dashboard </a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/expense/panel/mypayreq.php" >Payment Request   <span class="fa arrow"></span></a>
          <ul class="nav nav-third-level">
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/expense/panel/payreqbyme.php" >Request By Me</a>
            </li>
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/expense/panel/payreqforme.php" >Request For Me</a>
            </li>
          <?php
            $payreqID = array("1","2","215","216","219","8","43","13","18","218","74"); // Setting Up the user id's who gonna access this.
            if (in_array($_SESSION['ERP_SESS_ID'], $payreqID))  {
          ?>
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/expense/panel/allpayreq.php" >All Payment Requests</a>
            </li>
          <?php } ?>
          </ul>
        </li>

        <li>
          <a href="<?php echo SITE_URL; ?>/basic/expense/panel/mypayreq.php"> Journal Entry Expense <span class="fa arrow"></span></a>
          <ul class="nav nav-third-level">
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/expense/panel/journallistforme.php">Journal Expense For Me</a>
            </li>
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/expense/panel/journallistbyme.php">Journal Expense By Me</a>
            </li>
            <?php
              if (in_array($_SESSION['ERP_SESS_ID'], $payreqID))  {
            ?>
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/expense/panel/journallist.php">All Expenses</a>
            </li>
          <?php } ?>
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/expense/panel/journalrequest.php">Expense Approval</a>
            </li>
          </ul>
        </li>

        <li>
          <a href="#"> Expense Bill Entry <span class="fa arrow"></span></a>
          <ul class="nav nav-third-level">
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/expense/panel/billlist.php"> Bill Entry </a>
            </li>
          </ul>
        </li>

        <li>
          <a href="#"> Expense Report <span class="fa arrow"></span></a>
          <ul class="nav nav-third-level">
            <li>
            <a href="<?php echo SITE_URL; ?>/basic/expense/panel/expensereport.php">Employee Ledger</a>
            </li>
          <?php 
            $exptestID = array("2","8","13","18","215","216","219","328","74"); // Setting Up the user id's who gonna access this.

            if (in_array($_SESSION['ERP_SESS_ID'], $exptestID))  {

          ?>
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/expense/panel/exporghdstmt.php">Head Statement</a>
            </li>
          <?php } ?>
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/expense/panel/lclsplrstmt.php"> Supplier Statement </a>
            </li>
          </ul>
        </li>
      </ul>
    </li>

  <!-- End of Expense Section -->

  <!-- Dollar Section --><!-- Dollar Section --><!-- Dollar Section --><!-- Dollar Section -->
  <?php
    $dollarID = array("1","2","8","13","18","74","216","328","327"); // Setting Up the user id's who gonna access this.
    if (in_array($_SESSION['ERP_SESS_ID'], $dollarID))  {
  ?>
    <li>
      <a href="#" ><i class="fa fa-dollar fa-fw"></i> Dollar <span class="fa arrow"></span></a>
      <ul class="nav nav-second-level">
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/dollar/index.php"><i class="fa fa-dashboard fa-fw"></i> Dashboard </a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/dollar/panel/dolrlist.php"><i class="fa fa-ruble fa-fw"></i> Dollar Assignment</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/dollar/panel/dolrpaylist.php"><i class="fa fa-ruble fa-fw"></i> Dollar Payment Request</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/dollar/panel/dolrexplist.php"><i class="fa fa-ruble fa-fw"></i> Dollar Expense Entry</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/dollar/panel/dolrpyentrylist.php"><i class="fa fa-ruble fa-fw"></i> Dollar Payment Entry</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/dollar/panel/dolrhdstmt.php"><i class="fa fa-ruble fa-fw"></i> Dollar Head Statement</a>
        </li>
      </ul>
    </li>
  <?php } ?>

  <!-- End of Dollar Section -->


  <!-- Finance Section --><!-- Finance Section --><!-- Finance Section --><!-- Finance Section -->

  <?php 

    $finID = array("1","2","215","216","219","83","8","43","14","13","18","23","20","87","6","67","218","42","74","16","175","313","328"); // Setting Up the user id's who gonna access this.

    if (in_array($_SESSION['ERP_SESS_ID'], $finID))  {

  ?>

    <li>
      <a href="#" ><i class="fa fa-money fa-fw"></i> Finance<span class="fa arrow"></span></a>
      <ul class="nav nav-second-level">
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/finance/index.php" ><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
        </li>
        <li>
          <a href="#" ><i class="fa fa-columns fa-fw"></i> Grouping <span class="fa arrow"></span></a>
          <ul class="nav nav-third-level">
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/finance/mnghead.php" ><i class="fa fa-sign-in fa-fw"></i> Manage Head</a>
            </li>
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/finance/mnggroup.php" ><i class="fa fa-sign-in fa-fw"></i> Manage Group</a>
            </li>
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/finance/mngsubgroup.php" ><i class="fa fa-sign-in fa-fw"></i> Manage Sub Group</a>
            </li>
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/finance/mngtype.php" ><i class="fa fa-sign-in fa-fw"></i> Manage Type</a>
            </li>
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/finance/mngsubtype.php" ><i class="fa fa-sign-in fa-fw"></i> Manage Sub Type</a>
            </li>
          </ul>
        </li>

        <li>
          <a href="#" ><i class="fa fa-columns fa-fw"></i> Voucher Entry For Invoice Processing <span class="fa arrow"></span></a>
          <ul class="nav nav-third-level">
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/finance/voucher_entry.php" ><i class="fa fa-sign-in fa-fw"></i> Vendor </a>
            </li>
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/finance/transport_voucher_entry.php" ><i class="fa fa-sign-in fa-fw"></i> Transport </a>
            </li>
		        <li>
              <a href="<?php echo SITE_URL; ?>/basic/finance/adjs_list.php" ><i class="fa fa-sign-in fa-fw"></i> Adjustment Entry </a>
            </li> 
          </ul>
        </li>
            
			  <li>
  		    <a href="<?php echo SITE_URL; ?>/basic/finance/debitnotes.php" ><i class="fa fa-money fa-fw"></i>Debit Note</a>
  			</li>
				<li>
          <a href="<?php echo SITE_URL; ?>/basic/finance/debitnotes_list.php" ><i class="fa fa-money fa-fw"></i>Debit Note List</a>
        </li>  
			
        <li>
          <a href="#" ><i class="fa fa-columns fa-fw"></i> Invoice Processing <span class="fa arrow"></span></a>
          <ul class="nav nav-third-level">
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/finance/mngsplrinvproc.php" ><i class="fa fa-sign-in fa-fw"></i> Supplier Invoice Processing</a>
            </li>
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/finance/mngvndrinvproc.php" ><i class="fa fa-sign-in fa-fw"></i> Vendor Invoice Processing</a>
            </li>
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/finance/mngtransinvproc.php" ><i class="fa fa-sign-in fa-fw"></i> Transport Invoice Processing</a>
            </li>
            <!--<li>
              <a href="<?php echo SITE_URL; ?>/basic/finance/mngexpinvproc.php" ><i class="fa fa-sign-in fa-fw"></i> Expense Invoice Processing</a>
            </li>-->
          </ul>
        </li>

  		  <li>
    			<a href="<?php echo SITE_URL; ?>/basic/finance/finreport.php" ><i class="fa fa-money fa-fw"></i> Financial Report</a>
    		</li>
			
        <li>
          <a href="#" ><i class="fa fa-money fa-fw"></i> Payment <span class="fa arrow"></span></a>
          <ul class="nav nav-third-level">
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/finance/mngmypayreq.php" ><i class="fa fa-rupee fa-fw"></i> Payment Request</a>
            </li>
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/finance/mngbankacc.php" ><i class="fa fa-sign-in fa-fw"></i> Payment Entry</a>
            </li>
            <!-- <li>
              <a href="<?php // echo SITE_URL; ?>/basic/finance/mngbankacc.php" ><i class="fa fa-bank fa-fw"></i> Banking Transactions</a>
            </li> -->
            <li>
              <a href="<?php echo SITE_URL; ?>/basic/finance/payapproval.php"><i class="fa fa-sign-in fa-fw"></i> Payment Approval</a>
            </li>
          </ul>
        </li>

        <li>
          <a href="<?php echo SITE_URL; ?>/basic/finance/mngloan.php" ><i class="fa fa-credit-card fa-fw"></i> Loan Details</a>
        </li>
        <!-- <li>
          <a href="<?php // echo SITE_URL; ?>/basic/finance/mngbankdtls.php" ><i class="fa fa-bank fa-fw"></i> Bank Details</a>
        </li> -->
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/finance/mngimprest.php" ><i class="fa fa-info-circle fa-fw"></i> Imprest Status</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/finance/mngrentrpt.php" ><i class="fa fa-home fa-fw"></i> Rent Details</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/finance/mngtds.php" ><i class="fa fa-list fa-fw"></i> TDS</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/finance/mnggstcmplnc.php" ><i class="fa fa-calculator fa-fw"></i> GST Compliance</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/finance/mngpbgwork.php" ><i class="fa fa-chain fa-fw"></i> PBG Work Contract</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/finance/mngexpnsrpt.php" ><i class="fa fa-dollar fa-fw"></i> Monthly Expenses</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/finance/mngfnf.php" ><i class="fa fa-thumbs-up fa-fw"></i> Full & Final Settlement</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/finance/pguide.php" ><i class="fa fa-table fa-fw"></i> Process Guide</a>
        </li>
      </ul>
      <!-- /.nav-second-level -->
    </li>

    <?php } ?>
    <!-- End of Finance Section --><!-- End of Finance Section --><!-- End of Finance Section -->

      

    <!-- Tender Section --><!-- Tender Section --><!-- Tender Section --><!-- Tender Section --><!-- Tender Section -->
    <?php 

      $tendID = array("1","2","215","216","219","83","175","26","30","53","16","279","280","90","17","74","52","8","6","282","283","284","42","74","318","338","349","350","316","372","373","374","375","376","377","378","295"); // Setting Up the user id's who gonna access this.

      if (in_array($_SESSION['ERP_SESS_ID'], $tendID)) {
    ?>

    <li>
      <a href="#" ><i class="fa fa-bullhorn fa-fw"></i> Tender<span class="fa arrow"></span></a>
      <ul class="nav nav-second-level">
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/tender/index.php" ><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
        </li>
        <li>
          <a href="#" ><i class="fa fa-search fa-fw"></i> Searching<span class="fa arrow"></span></a>
          <ul class="nav nav-third-level">                            
            <li><a href="<?php echo SITE_URL; ?>/basic/tender/mngsearching.php">Add Searching</a></li>
          <?php
            $srchID = array("1","2","215","216","219","83","175","26","6","42","74","16","8"); // Setting Up the user id's who gonna access this.
            if (in_array($_SESSION['ERP_SESS_ID'], $srchID)) {
          ?>
            <li><a href="<?php echo SITE_URL; ?>/basic/tender/allsearching.php">All Searchings</a></li>
          <?php } ?>
            <li><a href="<?php echo SITE_URL; ?>/basic/tender/aprvsearching.php">Approval Searching</a></li>
          </ul>
        </li>
        <li>
          <a href="#" ><i class="fa fa-gavel fa-fw"></i> Tech Bidding<span class="fa arrow"></span></a>
          <ul class="nav nav-third-level">
            <li><a href="<?php echo SITE_URL; ?>/basic/tender/mngtechbid.php">Add Tech Bidding</a></li>
          <?php
            $techID = array("1","2","215","216","219","83","175","26","6","42","74","16","8"); // Setting Up the user id's who gonna access this.
            if (in_array($_SESSION['ERP_SESS_ID'], $techID)) {
          ?>
            <li><a href="<?php echo SITE_URL; ?>/basic/tender/alltechbid.php" >All Tech Biddings</a></li>
          <?php } ?>
            <li><a href="<?php echo SITE_URL; ?>/basic/tender/aprvtbiding.php">Approval Tech Biddings</a></li>
          </ul>
        </li>
        <li><a href="<?php echo SITE_URL; ?>/basic/tender/approvetender.php"><i class="fa fa-thumbs-up"></i>Approved Tenders</a></li>

        <li>
          <a href="#" ><i class="fa fa-money fa-fw"></i> Costing<span class="fa arrow"></span></a>
          <ul class="nav nav-third-level">
            <li><a href="<?php echo SITE_URL; ?>/basic/tender/mngcosting.php">Add Costing</a></li>
             <li><a href="<?php echo SITE_URL; ?>/basic/tender/allcosting.php">All Costing</a></li>
            <li><a href="<?php echo SITE_URL; ?>/basic/tender/aprvcosting.php">Approval Costing</a></li>
          </ul>
        </li>
        <li>
          <a href="#" ><i class="fa fa-check fa-fw"></i> Testing<span class="fa arrow"></span></a>
          <ul class="nav nav-third-level">
            <li><a href="<?php echo SITE_URL; ?>/basic/tender/mngtesting.php">Add Testing</a></li>
            <li><a href="<?php echo SITE_URL; ?>/basic/tender/alltesting.php" >All Testing</a></li>
            <li><a href="<?php echo SITE_URL; ?>/basic/tender/tfollowup.php" >Testing Follow-up</a></li>
            <li><a href="<?php echo SITE_URL; ?>/basic/tender/aprvtesting.php">Approval Testing</a></li>
          </ul>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/tender/mngfinancial.php" ><i class="fa fa-inr fa-fw"></i> Financial</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/tender/mngjv.php" ><i class="fa fa-file fa-fw"></i> JV-Consortium - Tech Tie Up</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/tender/mngdocsupgrd.php" ><i class="fa fa-file-text fa-fw"></i> Document Upgradation</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/tender/mngorderentry.php" ><i class="fa fa-keyboard-o fa-fw"></i> Order Entry</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/tender/mngapproval.php" ><i class="fa fa-thumbs-up"></i> Approval System</a>
        </li>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/tender/pguide.php" ><i class="fa fa-table fa-fw"></i> Process Guide</a>
        </li>
      </ul>
      <!-- /.nav-second-level -->
    </li>

    <?php } ?>
    <!-- End of Tender Section --><!-- End of Tender Section --><!-- End of Tender Section -->



    <!-- Maintenance Section --><!-- Maintenance Section --><!-- Maintenance Section --><!-- Maintenance Section -->
    <?php 

      $mainID = array("1","2","215","216","219","83","68","174","197","190","110","16","90","17","74","52","8","184","185","186","188","192","193","220","221","222","223","224","225","136","149","140","103","209","262","205","208","153","207","204","111","265","260","156","253","249","206","210","244","6","287","168","206","228","145","128","42","74","175","340","341","342","343","344","202"); // Setting Up the user id's who gonna access this

      if (in_array($_SESSION['ERP_SESS_ID'], $mainID)) {

    ?>

    <li>

      <a href="#" ><i class="fa fa-wrench fa-fw"></i> Maintenance<span class="fa arrow"></span></a>

      <ul class="nav nav-second-level">

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/maintenance/index.php"><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>

        </li>

        <li>

          <a href="#" ><i class="fa fa-map-marker fa-fw"></i> Manage Complaints<span class="fa arrow"></span></a>

          <ul class="nav nav-third-level">

            <li><a href="<?php echo SITE_URL; ?>/basic/maintenance/addcomplaint.php"> Register A Complaint</a></li>

            <li><a href="<?php echo SITE_URL; ?>/basic/maintenance/givencomplaints.php"> Complaints By Me</a></li>

            <li><a href="<?php echo SITE_URL; ?>/basic/maintenance/mycomplaints.php"> Complaints To Me</a></li>

            <li><a href="<?php echo SITE_URL; ?>/basic/maintenance/cmpltcomplaints.php"> Completed Complaints</a></li>

            <?php

              $cmpID = array("1","2","215","216","219","83","68","174","6","287","42","74","16","175","8","202"); // Setting Up the user id's who gonna access this.

              if (in_array($_SESSION['ERP_SESS_ID'], $cmpID)) {

            ?>

            <li><a href="<?php echo SITE_URL; ?>/basic/maintenance/complaints.php"> All Complaints</a></li>

            <?php } ?>

          </ul>

        </li>

        <li>

          <a href="#" ><i class="fa fa-map-marker fa-fw"></i> Manage Old Complaints<span class="fa arrow"></span></a>

          <ul class="nav nav-third-level">

            <li><a href="<?php echo SITE_URL; ?>/basic/maintenance/givencomplaints_old.php"> Complaints By Me</a></li>

            <li><a href="<?php echo SITE_URL; ?>/basic/maintenance/mycomplaints_old.php"> Complaints To Me</a></li>

            <li><a href="<?php echo SITE_URL; ?>/basic/maintenance/cmpltcomplaints_old.php"> Completed Complaints</a></li>

            <?php

              $cmpID = array("1","2","215","216","219","83","68","174","6","287","42","74","16","175","8","202"); // Setting Up the user id's who gonna access this.

              if (in_array($_SESSION['ERP_SESS_ID'], $cmpID)) {

            ?>

            <li><a href="<?php echo SITE_URL; ?>/basic/maintenance/complaints_old.php"> All Complaints</a></li>

            <?php } ?>

          </ul>

        </li>

        <li>

          <a href="#" ><i class="fa fa-file fa-fw"></i> Manage DPR<span class="fa arrow"></span></a>

          <ul class="nav nav-third-level">

            <li><a href="<?php echo SITE_URL; ?>/basic/maintenance/mngdpr.php" > Add Daily DPR</a></li>

          <?php

            $dprID = array("1","2","215","216","219","83","68","174","6","287","42","74","16","175","8","202"); // Setting Up the user id's who gonna access this.

            if (in_array($_SESSION['ERP_SESS_ID'], $dprID)) {

          ?>

            <li><a href="<?php echo SITE_URL; ?>/basic/maintenance/alldpr.php" > All DPR</a></li>

          <?php } ?>

          </ul>

        </li>

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/maintenance/cmc_panel/main_prj.php"><i class="fa fa-list fa-fw"></i>CMC Project</a>

        </li>

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/maintenance/cmc_panel/cmc_material.php" ><i class="fa fa-google-wallet fa-fw"></i> CMC Material</a>

        </li>
         <li>

          <a href="<?php echo SITE_URL; ?>/basic/maintenance/cmc_panel/valueevaluation.php" ><i class="fa fa-hourglass fa-fw"></i> CMC Value Evaluation</a>

        </li>

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/maintenance/cmc_panel/cmc_procrument_details.php"><i class="fa fa-code-fork fa-fw"></i> CMC Procurement</a>

        </li>
        <?php 

          $mainID1 = array("16","202","215"); // Setting Up the user id's who gonna access this

          if (in_array($_SESSION['ERP_SESS_ID'], $mainID1)) {

        ?>
        <li>

          <a href="<?php echo SITE_URL; ?>/basic/maintenance/cmc_panel/pr_approval.php"><i class="fa fa-legal fa-fw"></i> CMC Procurement Approval</a>

        </li>
      <?php } ?>

      <li>

          <a href="<?php echo SITE_URL; ?>/basic/maintenance/cmc_panel/project_billing_details.php"><i class="fa fa-list fa-fw"></i> CMC Project Billing Details</a>

        </li>

        
        <li>

          <a href="<?php echo SITE_URL; ?>/basic/maintenance/cmc_panel/backwashupdate.php"><i class="fa fa-cubes fa-fw"></i> Backwash Update</a>

        </li>

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/maintenance/cmc_panel/backwash_operator_report.php"><i class="fa fa-bullseye fa-fw"></i> Backwash Operator Report</a>

        </li>
    

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/maintenance/sitereports.php" ><i class="fa fa-list-alt fa-fw"></i> Site Reports</a>

        </li>

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/maintenance/sitereports_old.php" ><i class="fa fa-list-alt fa-fw"></i> Old Site Reports</a>

        </li>

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/maintenance/pguide.php" ><i class="fa fa-table fa-fw"></i> Process Guide</a>

        </li>

      </ul>

      <!-- /.nav-second-level -->

    </li>

    <?php } ?>

    <!-- End of Maintenance Section --><!-- End of Maintenance Section --><!-- End of Maintenance Section -->



    <?php 

    $emplyID = array("124","121","99","159","146","182","217","126","181","179","96","131","21","95","119","115","130","139","233","234", "122","235","106","145","204","135","103","236","205","111","114","156","169","128","144","163","240","161","241","109","242","230","138","136","149","38","94","244","154","116","108","150","98","89","152","118","171","155","105","88","120","64","66","249","212","180","252","153","185","253","206","184","186","192","188","224","258","259","260","261","262","209","208","210","211","228","265","266","222","221","199","269","134","277","271","285","301","32","354","292","319"); // Setting Up the user id's who gonna access this.


    if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) // Only for Choosable Super Admin  

  { ?>



        

    <li>

      <a href="#" ><i class="fa fa-edit fa-fw"></i> Project<span class="fa arrow"></span></a>

      <ul class="nav nav-second-level">

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/view_report.php" ><i class="fa fa-bar-chart fa-fw"></i> Daily Progress Report</a>

        </li>

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/view_mrn.php" ><i class="fa fa-cubes fa-fw"></i> Materials Receive</a>

        </li>

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/vw_str_site_dsptch.php" ><i class="fa fa-tty fa-fw"></i> Store to Site Dispatch </a>

        </li>
        
        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/vw_material_request.php"><i class="fa fa-cube fa-fw"></i> Material Internal Request</a>

        </li>

      </ul>

    </li>

  <?php }  ?>

		

    <!-- Project Menu -->

    <?php 
// Disable By Jitendra for wrongly upload by Saheb
      $prjID = array("1","2","215","216","219","203","90","16","226","84","83","227","202","137","170","17","74","52","8","286","6","42","74","175","288","286","314","320","18","346","72","548"); // Setting Up the user id's who gonna access this.

	  //$prjID = array("$prjID"); // Setting Up the user id's who gonna access this.


      if (in_array($_SESSION['ERP_SESS_ID'], $prjID)) {

    ?>

		<li>

      <a href="#" ><i class="fa fa-edit fa-fw"></i> Project<span class="fa arrow"></span></a>

      <ul class="nav nav-second-level">

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/index.php" ><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>

        </li>

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/view_orders.php" ><i class="fa fa-file-excel-o fa-fw"></i> Order Receipt</a>

        </li>
        
        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/view_all_bom.php" ><i class="fa fa-file-excel-o fa-fw"></i> BOM Approval</a>

        </li>
        
        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/view_valuation.php" ><i class="fa fa-calculator fa-fw"></i> Project Valuation</a>

        </li>

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/req_approve.php" ><i class="fa fa-thumbs-up fa-fw"></i> Requisition Approval</a>

        </li>

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/view_req.php" ><i class="fa fa-exchange fa-fw"></i> Requisition List</a>

        </li>

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/vw_ppr.php" ><i class="fa fa-info-circle fa-fw"></i> Project Planning Report</a>

        </li>

        <!-- <li>-->

        <!--  <a href="view_dpr_planning.php" >DPR Planning</a>-->

        <!--</li>-->

        <li>

          <a href="#" ><i class="fa fa-bar-chart-o fa-fw"></i> All DPR Reports<span class="fa arrow"></span></a>

          <ul class="nav nav-third-level">

            <li>

              <a href="<?php echo SITE_URL; ?>/basic/project/panel/view_report.php" >Daily Progress Report</a>

            </li>

            <li>

              <a href="<?php echo SITE_URL; ?>/basic/project/panel/dpr_approve.php" >DPR Approval</a>

            </li>

            <li>

              <a href="<?php echo SITE_URL; ?>/basic/project/panel/view_store_report.php" >Store DPR</a>

            </li>

            <li>

              <a href="<?php echo SITE_URL; ?>/basic/project/panel/store_dpr_approve.php" >Store DPR Approval</a>

            </li>

            <li>

              <a href="<?php echo SITE_URL; ?>/basic/project/panel/view_site_visit_report.php" >Site Visit DPR</a>

            </li>

            <li>

              <a href="<?php echo SITE_URL; ?>/basic/project/panel/site_visit_approve.php" >Site Visit DPR Approval</a>

            </li>

          </ul>

        </li>

        <li>
          <a href="<?php echo SITE_URL; ?>/basic/project/panel/vw_rate_rqst.php" ><i class="fa fa-file-zip-o fa-fw"></i> Vendor Rate Request</a>
        </li>
		
		

        <?php 
          $rtID = array("1","2","12","16","215","216","219","203","74","90"); // Setting Up the user id's who gonna access this.

          if (in_array($_SESSION['ERP_SESS_ID'], $rtID)) {
        ?>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/project/panel/vw_rate_rqstapv.php" ><i class="fa fa-thumbs-up fa-fw"></i> Vendor Rate Request Approval</a>
        </li>
        <?php } ?>



        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/vw_job_order_rqst.php" ><i class="fa fa-first-order fa-fw"></i> Job Order Request</a>

        </li>



        <?php 

          $rtID = array("1","2","12","16","215","216","219","18","8","74","90"); // Setting Up the user id's who gonna access this.



          if (in_array($_SESSION['ERP_SESS_ID'], $rtID)) {

        ?>

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/vw_jo_rqstapv.php" ><i class="fa fa-thumbs-up fa-fw"></i> Job Order Approval</a>

        </li>

        <?php } ?>
        
        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/jo_list.php" ><i class="fa fa-first-order fa-fw"></i> List of JO</a>

        </li>
        
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/project/panel/vw_credit_limit_req.php" ><i class="fa fa-credit-card-alt"></i> Credit Limit Request</a>
        </li>
        
        <?php 

          $rtID = array("1","2","12","16","215","216","219","18","8","74"); // Setting Up the user id's who gonna access this.

          if (in_array($_SESSION['ERP_SESS_ID'], $rtID)) {

        ?>
        <li>
          <a href="<?php echo SITE_URL; ?>/basic/project/panel/vw_credit_limit_apv.php" ><i class="fa fa-thumbs-up fa-fw"></i> Credit Limit Approval</a>
        </li>
<?php } ?>
        <!--<li>-->

        <!--  <a href="<?php echo SITE_URL; ?>/basic/project/panel/view_mrn.php" ><i class="fa fa-cubes fa-fw"></i> Materials Receive</a>-->

        <!--</li>-->
        
        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/vw_material_request.php"><i class="fa fa-cube fa-fw"></i> Material Internal Request</a>

        </li>

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/vw_material_issue.php"><i class="fa fa-cube fa-fw"></i> Materials Issue</a>

        </li>
        
        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/vw_material_transfer.php"><i class="fa fa-exchange fa-fw"></i> Material Inter Transfer</a>

        </li>
        
        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/vw_mtrl_gdwn.php"><i class="fa fa-exchange fa-fw"></i> Material Return to Godown</a>

        </li>

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/view_mtrl_mrn.php"><i class="fa fa-exchange fa-fw"></i> Material Receive Note</a>

        </li>

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/maintenance/cmc_panel/handover_listing.php"><i class="fa fa-table fa-fw"></i> CMC Handover</a>

        </li>

        <!--<li>-->

        <!--  <a href="<?php echo SITE_URL; ?>/basic/project/panel/material_issue.php" ><i class="fa fa-cube fa-fw"></i> Materials Issue</a>-->

        <!--</li>-->

        <!--<li>-->

        <!--  <a href="<?php echo SITE_URL; ?>/basic/project/panel/vw_str_site_dsptch.php" ><i class="fa fa-tty fa-fw"></i> Store to Site Dispatch </a>-->

        <!--</li>-->

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/consumption_report.php" ><i class="fa fa-shopping-cart fa-fw"></i> Consumption Report</a>

        </li>
        
        
        
        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/bill_generation.php" ><i class="fa fa-shopping-cart fa-fw"></i> Convert to Bill</a>

        </li>

         

        <!-- <li>

          <a href="requisition.php" >Requisition Form</a>

        </li> -->

        <!-- <li>

          <a href="view_bill_material.php" >Bill Of Materials</a>

        </li> -->

        <!-- <li>

          <a href="#" >Vendor Assesment Form</a>

        </li> -->

       

        <!-- <li>

          <a href="#" >Allotment to Vendor</a>

        </li> -->

                                            



<!-- <?php //if($_SESSION['ERP_SESS_ID']=='1' || $_SESSION['ERP_SESS_ID']=='2' || $_SESSION['ERP_SESS_ID']=='4') { ?>

        <li>

          <a href="bom_approval.php" >BOM Approval</a>

        </li>

    <?php //} ?> -->

					<!-- <li>

						<a href="#" >Vendor Details</a>

					</li> -->

      <!-- /.nav-third-level -->

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/project/panel/pguide.php" ><i class="fa fa-table fa-fw"></i> Process Guide</a>

        </li>

      </ul>

      <!-- /.nav-second-level -->

    </li>

  <?php }?>

  <!-- Project Menu -->



<!-- Purchase Menu -->

  <?php 

    $purID = array("1","2","215","216","219","74","82","83","52","72","548","18","19","53","90","16","17","8","6","294","295","296","42","74","175","278","331","13","202"); // Setting Up the user id's who gonna access this.



    if (in_array($_SESSION['ERP_SESS_ID'], $purID))  

  { ?>

    <li>

      <a href="#" ><i class="fa fa-shopping-cart fa-fw"></i> Purchase<span class="fa arrow"></span></a>

      <ul class="nav nav-second-level">

        <li>

            <a href="<?php echo SITE_URL; ?>/basic/purchase/index.php" ><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>

        </li>
        
        <li>

            <a href="<?php echo SITE_URL; ?>/basic/purchase/panel/bom_entry.php" ><i class="fa fa-industry fa-fw"></i> BOM Entry</a>

        </li>

        <li>

            <a href="<?php echo SITE_URL; ?>/basic/purchase/panel/bom_view.php" ><i class="fa fa-navicon fa-fw"></i> Manage BOM</a>

        </li>

        <li>

            <a href="<?php echo SITE_URL; ?>/basic/purchase/panel/view_req.php" ><i class="fa fa-exchange fa-fw"></i> Requisition</a>

        </li>
        <li>
            <a href="<?php echo SITE_URL; ?>/basic/purchase/panel/mng_rfq.php" ><i class="fa fa-clipboard" aria-hidden="true"></i> RFQ Manual</a>
</li>

        <li>

            <a href="<?php echo SITE_URL; ?>/basic/purchase/panel/view_quotation.php" ><i class="fa fa-quote-left fa-fw"></i> Quotation</a>

        </li>
        <li>
   <a href="<?php echo SITE_URL; ?>/basic/purchase/panel/mng_rate_rqst.php"  ><i class="fa fa-inr fa-fw"></i> Rate Request</a>
</li>

   <li>
                  <li>
     
            <a href="<?php echo SITE_URL; ?>/basic/purchase/panel/mng_rate_chart.php?yearpicker=<?php echo date("Y"); ?>"  ><i class="fa fa-sort-amount-asc" aria-hidden="true"></i> Rate Chart</a>
        </li>

        <li>

            <a href="<?php echo SITE_URL; ?>/basic/purchase/panel/comparison_statement.php" ><i class="fa fa-file-code-o fa-fw"></i> CS Report</a>

        </li>

        <li>

            <a href="<?php echo SITE_URL; ?>/basic/purchase/panel/all_comparison_statement.php" ><i class="fa fa-newspaper-o fa-fw"></i> CS Details</a>

        </li>

        <li>

            <a href="<?php echo SITE_URL; ?>/basic/purchase/panel/view_po_terms.php" ><i class="fa fa-leaf fa-fw"></i> PO Terms</a>

        </li>

        <li>

            <a href="<?php echo SITE_URL; ?>/basic/purchase/panel/po_approve.php" ><i class="fa fa-thumbs-o-up fa-fw"></i> PO Approval</a>

        </li>

        <!-- <li>

            <a href="generate_po.php" >Raise PO</a>

        </li> -->

        <li>

            <a href="<?php echo SITE_URL; ?>/basic/purchase/panel/po_list.php" ><i class="fa fa-list fa-fw"></i> List of PO</a>

        </li>
                <li>
   <a href="<?php echo SITE_URL; ?>/basic/purchase/panel/mng_po_fllwp.php"  ><i class="fa fa-arrow-up"></i> PO Follow Up</a>
</li>
<!-- 
        <li>

          <a href="<?php //echo SITE_URL; ?>/basic/purchase/panel/payment_request.php" ><i class="fa fa-money fa-fw"></i> Payment Requisition</a>

        </li> -->

<!--         <?php 

          // $pymntID = array("74","83","1","215","216","2","219","42","74","16","175","8"); // Setting Up the user id's who gonna access this.



            //if (in_array($_SESSION['ERP_SESS_ID'], $pymntID))  

              { ?>

                  <li>

                    <a href="<?php //echo SITE_URL; ?>/basic/purchase/panel/payment_approval.php" ><i class="fa fa-thumbs-up fa-fw"></i> Payment Approval</a>

                  </li>

              <?php } ?> -->

        <li>

          <a href="<?php echo SITE_URL; ?>/basic/purchase/panel/view_invoice.php" ><i class="fa fa-barcode fa-fw"></i> Invoice Processing</a>

        </li>

        <li>

            <a href="<?php echo SITE_URL; ?>/basic/purchase/panel/view_dispatch.php" ><i class="fa fa-automobile fa-fw"></i> Transit Details</a>

        </li>
                <li>
            <a href="<?php echo SITE_URL; ?>/basic/purchase/panel/mngmrn.php" ><i class="fa fa-sticky-note fa-fw"></i> Manage MRN</a>
        </li>

        <!-- <li>

            <a href="party_ledger.php" >Party Ledger</a>

        </li> -->

        <li>

            <a href="<?php echo SITE_URL; ?>/basic/purchase/panel/view_item_enquiry.php" ><i class="fa fa-paperclip fa-fw"></i> Item Enquiry</a>

        </li>

        <li>

            <a href="<?php echo SITE_URL; ?>/basic/purchase/panel/pguide.php" ><i class="fa fa-table fa-fw"></i> Process Guide</a>

        </li>

      </ul>

    </li>

  <?php } ?>



<!-- Purchase Menu -->

<!-- Rent Menu -->
    <li>
        <a href="#"  ><i class="fa fa-home fa-fw" aria-hidden="true"></i> Rent<span class="fa arrow"></span></a>
        <ul class="nav nav-second-level">
            <li>
                <a href="<?php echo SITE_URL; ?>/basic/rent/index.php"  ><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
            </li>
        <li>
            <a href="<?php echo SITE_URL; ?>/basic/rent/panel/mng_rent_apprvl.php"  ><i class="fa fa-building fa-fw"></i> Rent Approval</a>
        </li>                      
        </ul>
                                <!-- /.nav-second-level -->
    </li>
    <!-- Rent Menu -->


<!-- HR Menu -->



    <li>

        <a href="#" ><i class="fa fa-user fa-fw"></i> HR<span class="fa arrow"></span></a>

        <ul class="nav nav-second-level">

            <li>

                <a href="<?php echo SITE_URL; ?>/basic/hr/index.php" ><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>

            </li>

                    

             <li>
			<a href="#" ><i class="fa fa-users fa-fw"></i>Manpower Requisition<span class="fa arrow"></span></a>
              
              <ul class="nav nav-third-level">
			  
                <li>
                  <a href="<?php echo SITE_URL; ?>/basic/hr/mngmpwr.php" >Requisition Request</a>
                </li>
				<?php $hrIDs = array("215","1","74","2","312","24","216","219");
				if (in_array($_SESSION['ERP_SESS_ID'], $hrIDs)){?>
                <li>
                  <a href="<?php echo SITE_URL; ?>/basic/hr/mngmpwr_approve.php" >Requisition Approval</a>
                </li>
				<?php } ?>
              </ul>
            </li>		

              <?php  

          $hrID = array("1","2","219","215","216","24","83","6","303","42","74","16","175","8","312");



          if (in_array($_SESSION['ERP_SESS_ID'], $hrID)){ // This Menu is set for only to Super ADMIN User ?>

            <li>

                <a href="<?php echo SITE_URL; ?>/basic/hr/mngjob.php" ><i class="fa fa-briefcase fa-fw"></i> Job Description</a>

            </li>
            
            <li>
                <a href="<?php echo SITE_URL; ?>/basic/hr/caltracking_list.php" ><i class="fa fa-phone fa-fw"></i>Call Tracking</a>
            </li>

                <li>

                <a href="<?php echo SITE_URL; ?>/basic/hr/mngcv.php" ><i class="fa fa-file fa-fw"></i> CV Shortlisting Format</a>

            </li>
			
			<li>
			
                <a href="<?php echo SITE_URL; ?>/basic/hr/mngintrvw.php"><i class="fa fa-file fa-fw"></i> Interview Process</a>
				
            </li>
            
            <li>
			<a href="#"><i class="fa fa-users fa-fw"></i> Onboarding Process<span class="fa arrow"></span></a>
              
              <ul class="nav nav-third-level">
			  
                <li>
                  <a href="<?php echo SITE_URL; ?>/basic/hr/onboarding_process_selected.php">Selected List</a> 
                </li>
				<?php //$hrIDs = array("219","216");
				//if (in_array($_SESSION['ERP_SESS_ID'], $hrIDs)){?>
                <li>
                  <a href="<?php echo SITE_URL; ?>/basic/hr/onboarding_process_approve.php">Onboarding Approval</a>
                </li>
				<li>
				<a href="<?php echo SITE_URL; ?>/basic/hr/onboarding_process_allrequest.php">All Request</a>
				</li>
				<li>
				<a href="<?php echo SITE_URL; ?>/basic/hr/onboarding_process_final_selection.php">Final Selection List</a>
				</li>
				<?php //} ?>
              </ul>
            </li>		
            
            <li>
                <a href="<?php echo SITE_URL; ?>/basic/hr/offer_letter_listing.php"><i class="fa fa-file fa-fw"></i> Offer Letter </a>
            </li>
                                             

            <li>

                <a href="<?php echo SITE_URL; ?>/basic/hr/mngempsrvc.php" ><i class="fa fa-book fa-fw"></i> Employee Service Register</a>

            </li>

          <?php } ?>              

            <li>

              <a href="#" ><i class="fa fa-cab fa-fw"></i> Out Station Duty<span class="fa arrow"></span></a>

              <ul class="nav nav-third-level">

                <li>

                  <a href="<?php echo SITE_URL; ?>/basic/hr/mngoutstation.php" >Apply OD</a>

                </li>

                <li>

                  <a href="<?php echo SITE_URL; ?>/basic/hr/mngapproveod.php" >Approve OD</a>

                </li>

              </ul>

            </li>

            <li>

              <a href="#" ><i class="fa fa-calendar fa-fw"></i> Leave Application<span class="fa arrow"></span></a>

              <ul class="nav nav-third-level">

            <?php



            if (in_array($_SESSION['ERP_SESS_ID'], $hrID)){ // This Menu is set for only to Super ADMIN User ?>

                <li>

                  <a href="<?php echo SITE_URL; ?>/basic/hr/mngleaveentitl.php" >Leave Entitled</a>

                </li>

              <?php } ?>

                <li>

                  <a href="<?php echo SITE_URL; ?>/basic/hr/mngleave.php" >Leave Request</a>

                </li>

                <li>

                  <a href="<?php  echo SITE_URL; ?>/basic/hr/mngapproveleave.php" >Leave Approval</a>

                </li>                      

              </ul>

            </li>         

            <li>

              <a href="<?php echo SITE_URL; ?>/basic/hr/mngsalaryadv.php" ><i class="fa fa-rupee fa-fw"></i> Salary Advance</a>

            </li>



<?php  





if (in_array($_SESSION['ERP_SESS_ID'], $hrID)){ // This Menu is set for only to Super ADMIN User ?>            

                                    

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/hr/mngmobpolicy.php" ><i class="fa fa-mobile fa-fw"></i> Mobile Policy</a>

                                    </li>

<?php } ?>

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/hr/mngapplyloan.php" ><i class="fa fa-money fa-fw"></i> Loan Application</a>

                                    </li>

                                    <li>

                                        <a href="#" ><i class="fa fa-graduation-cap fa-fw"></i> Performance Review<span class="fa arrow"></span></a>

                                        <ul class="nav nav-third-level">

                                            <li>

                                                <a href="<?php echo SITE_URL; ?>/basic/hr/mngperreview.php" >Self Review</a>

                                            </li>

                                            <?php



            if (in_array($_SESSION['ERP_SESS_ID'], $hrID)){ // This Menu is set for only to Super ADMIN User ?>

                                            <li>

                                                <a href="<?php echo SITE_URL; ?>/basic/hr/mngfinalreview.php" >Final Review</a>

                                            </li>

                                            

<?php } ?>



                                        </ul>

                                    </li>

                                    <?php  





if (in_array($_SESSION['ERP_SESS_ID'], $hrID)){ // This Menu is set for only to Super ADMIN User ?>  

                                <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/hr/mngrecmnt.php" ><i class="fa fa-shield fa-fw"></i> Recruitment Tracker</a>

                                    </li>

                                    

                                    <!--<li>

 <a href="<?php// echo SITE_URL; ?>/basic/hr/mngwalkinintvw.php" ><i class="fa fa-blind fa-fw"></i> Walk In Interview Tracker</a>

</li>-->

                                    <?php }?>

                                    <li>

                                        <a href="#" ><i class="fa fa-credit-card-alt fa-fw"></i> Salary<span class="fa arrow"></span></a>

                                        <ul class="nav nav-third-level">

                                        <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/hr/mngsalslip.php" >Salary Slip</a>

                                       </li>

 <?php  





if (in_array($_SESSION['ERP_SESS_ID'], $hrID)){ // This Menu is set for only to Super ADMIN User ?>                                        

                                       <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/hr/mngsalsheet.php" >Salary Sheet</a>

                                       </li>

<?php } ?>                                       

                                      </ul>

                                    </li>



                                    <li>

                                <a href="<?php echo SITE_URL; ?>/basic/hr/pguide.php" ><i class="fa fa-table fa-fw"></i> Process Guide</a>

                            </li>



                                    

                                </ul>

                                <!-- /.nav-second-level -->

                            </li>



                  <!-- HR Menu -->



                            <li>

                              <a href="<?php echo SITE_URL; ?>/basic/hr/mngltrmgmt.php" ><i class="fa fa-envelope  fa-fw"></i> Letter Management</a>

                            </li>



<!-- Non-Compliance -->

<li>

  <a href="#" ><i class="fa fa-bug fa-fw"></i> Non-Compliance<span class="fa arrow"></span></a>

  <ul class="nav nav-second-level">

    <li>

    <a href="<?php echo SITE_URL; ?>/basic/non-compliance/mngnoncompliance.php" ><i class="fa fa-tasks fa-fw"></i> Manage Non-Compliance</a>

    </li>

  <?php

  $ncID = array("1","2","215","216","219","6","42","74","16","175","8"); // Setting Up the user id's who gonna access this.

  if (in_array($_SESSION['ERP_SESS_ID'], $ncID)) {

  ?>

    <li>

    <a href="<?php echo SITE_URL; ?>/basic/non-compliance/allnoncompliance.php" ><i class="fa fa-question fa-fw"></i> All Non-Compliance</a>

    </li>

  <?php } ?>

  </ul>

</li>

<!-- End of Non-Compliance -->



<!-- Audit -->

<?php 

$auditID = array("2","219","215","216","42","74","16","175","8");



if (in_array($_SESSION['ERP_SESS_ID'], $auditID)){ ?>

<li>

  <a href="#" ><i class="fa fa-history fa-fw"></i> Audit<span class="fa arrow"></span></a>

  <ul class="nav nav-second-level">

    <li>

    <a href="<?php echo SITE_URL; ?>/basic/audit/mngaudit.php" ><i class="fa fa-list fa-fw"></i> Manage Audit</a>

    </li>

  <?php

    $adtID = array("215","216","219","42","74","16","175","8"); // Setting Up the user id's who gonna access this.

    if (in_array($_SESSION['ERP_SESS_ID'], $adtID)) {

  ?>

    <li>

    <a href="<?php echo SITE_URL; ?>/basic/audit/allaudit.php" ><i class="fa fa-eye fa-fw"></i> All Audit</a>

    </li>

  <?php } ?>

  </ul>

</li>

<?php } ?>

<!-- End of Audit -->





<?php 

$fndingID = array("1","2","219","215","216","24","6","8","83","218","67","281","6","300","42","74","16","175","355");



if (in_array($_SESSION['ERP_SESS_ID'], $fndingID)){ ?>

                  <!-- Funding Menu -->

                            <li>

                                        <a href="#" ><i class="fa fa-bank  fa-fw"></i> Funding<span class="fa arrow"></span></a>

                                        <ul class="nav nav-second-level">

                                            <li>

                                                 <a href="<?php echo SITE_URL; ?>/basic/funding/index.php" ><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>

                                            </li>

                                            

                                            <li>

                                

                                        <a href="#" ><i class="fa fa-question-circle fa-fw"></i> Enquiry<span class="fa arrow"></span></a>

                                        <ul class="nav nav-third-level">

                                            <li>

                                                <a href="<?php echo SITE_URL; ?>/basic/funding/mngtodyinvstrenqr.php" >Today's Follow Up</a>

                                            </li>

                                            <li>

                                                <a href="<?php echo SITE_URL; ?>/basic/funding/mnginvstrdtls.php" >Investor Enquiry</a>

                                            </li>

                                            <li>

                                                <a href="<?php echo SITE_URL; ?>/basic/funding/mngcmpltdenqinvstr.php" >Completed Enquiry</a>

                                            </li>

                                            <li>

                                                <a href="<?php echo SITE_URL; ?>/basic/funding/mngallenqry.php" >All Enquiry</a>

                                            </li>

                                             </ul>

                                         </li>

                                        <li>

                                                 <a href="<?php echo SITE_URL; ?>/basic/funding/dtwiserpt.php" ><i class="fa fa-calendar fa-fw"></i>Date Wise Report</a>

                                            </li> 

                                         <li>

                                <a href="<?php echo SITE_URL; ?>/basic/funding/pguidefndng.php" ><i class="fa fa-table fa-fw"></i> Process Guide</a>

                            </li>

                                        </ul>

                                        

                            </li>

                       <?php } ?>     



                <!-- Funding Menu -->




  <!-- CRM Group Menu -->
  <?php 
$crmgrpID = array("1","2","219","215","216","42","19","33","83","34","35","70","6","74","16","175","8","24","293","272","273","323","305","280","295","296","316","53","283","324","325","326","336","13","337","292","351","352","353","14","43","360","168","379","380","381","382","331","347","386","397");

if (in_array($_SESSION['ERP_SESS_ID'], $crmgrpID)){


 ?>
        <li>
            <a href="#" ><i class="fa fa-users fa-fw"></i> Relationship Mngmt<span class="fa arrow"></span></a>
                        <ul class="nav nav-second-level">
                  
                <?php 
$crmID = array("1","2","219","215","216","42","19","33","83","34","35","70","6","74","16","175","8","24","293","323","316","13");

if (in_array($_SESSION['ERP_SESS_ID'], $crmID)){


 ?>
              <!-- CRM Menu -->

              <li>
                                <a href="#" ><i class="fa fa-cogs fa-fw"></i> CRM<span class="fa arrow"></span></a>
                                <ul class="nav nav-third-level">
                                    <li >
                                <a href="<?php echo SITE_URL; ?>/basic/crm/index.php" ><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
                            </li>
                                
                                <li>
                                
                                        <a href="#" ><i class="fa fa-question-circle fa-fw"></i> Enquiry<span class="fa arrow"></span></a>
                                        <ul class="nav nav-fourth-level">
                                            <li>
                                                <a href="<?php echo SITE_URL; ?>/basic/crm/mngtodynqry.php" >Today's Follow Up</a>
                                            </li>
                                            <li>
                                                <a href="<?php echo SITE_URL; ?>/basic/crm/mngenqry.php" >Manage Enquiry</a>
                                            </li>
                                            <li>
                                                <a href="<?php echo SITE_URL; ?>/basic/crm/mngcmpltdenq.php" >Completed Enquiry</a>
                                            </li>
                                             </ul>
                                         </li>
                                         <li>
                                <a href="<?php echo SITE_URL; ?>/basic/crm/mngquotation.php" ><i class="fa fa-quote-left fa-fw"></i> Quotation</a>
                            </li>
                            
                             <li>
                                <a href="<?php echo SITE_URL; ?>/basic/crm/pguidecrm.php" ><i class="fa fa-table fa-fw"></i> Process Guide</a>
                            </li>

                            </ul>  


                            </li>

                    <?php } ?>        

            <!-- CRM Menu -->
                <!-- CRMWTP Menu -->
                <?php
                   
                  $crmwtpID = array("1","2","219","215","216","272","273","175","19","83","323","34","35","6","305","280","295","296","33","42","74","16","175","8","24","293","70","336","316","13","337","292","351","352","353","14","43","168","382","397");

                    if (in_array($_SESSION['ERP_SESS_ID'], $crmwtpID)){

                 ?>

                            <li>
                                <a href="#" ><i class="fa fa-files-o fa-fw"></i> CRMWTP<span class="fa arrow"></span></a>
                                <ul class="nav nav-third-level">
                                    <li>
                                        <a href="<?php echo SITE_URL; ?>/basic/crmwtp/index.php" ><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
                                    </li>
                                
                                <li>
                                
                                        <a href="#" ><i class="fa fa-info fa-fw"></i> Enquiry<span class="fa arrow"></span></a>
                                        <ul class="nav nav-fourth-level">
                                            <li>
                                                <a href="<?php echo SITE_URL; ?>/basic/crmwtp/mngtodynqry.php" >Today's Follow Up</a>
                                            </li>
                                            <li>
                                                <a href="<?php echo SITE_URL; ?>/basic/crmwtp/mngenqry.php" >Manage Enquiry</a>
                                            </li>
                                            <li>
                                                <a href="<?php echo SITE_URL; ?>/basic/crmwtp/mngcmpltdenq.php" >Completed Enquiry</a>
                                            </li>
                                             </ul>
                                         </li>
                                        <!--  <li>
                                <a href="<?php //echo SITE_URL; ?>/basic/crmwtp/mngquotation.php" ><i class="fa fa-quote-left fa-fw"></i> Quotation</a>
                                
                            </li> -->
                            <li>
                                <a href="<?php echo SITE_URL; ?>/basic/crmwtp/quotation_list.php" ><i class="fa fa-file fa-fw"></i> Quotation List</a>
                                
                            </li>
                           <!--  <li>
                                <a href="<?php //echo SITE_URL; ?>/basic/crmwtp/mngprfrminv.php" ><i class="fa fa-file-pdf-o fa-fw"></i> Proforma Invoice</a>
                                
                            </li>
                            <li>
                                <a href="<?php //echo SITE_URL; ?>/basic/crmwtp/mngpaymntentry.php" ><i class="fa fa-cc-mastercard fa-fw"></i> Payment Entry</a>
                                
                            </li>
                            <li>
                                <a href="<?php //echo SITE_URL; ?>/basic/crmwtp/mngsalsordr.php" ><i class="fa fa-shopping-cart fa-fw"></i> Sales Order</a>
                                
                            </li> -->
                             <li>
                                <a href="<?php echo SITE_URL; ?>/basic/crmwtp/pricelist.php" ><i class="fa fa-money fa-fw"></i> Price List</a>
                                
                            </li>
                            <li>
                                <a href="<?php echo SITE_URL; ?>/basic/crmwtp/discountlist.php" ><i class="fa fa-percent fa-lg"></i> Discount Approval</a>
                                
                            </li>
                              <li>
                                <a href="<?php echo SITE_URL; ?>/basic/crmwtp/podetails_list.php" ><i class="fa fa-files-o fa-fw"></i> SO Details</a>
                                
                            </li>
                            <li>
                                <a href="<?php echo SITE_URL; ?>/basic/crmwtp/pidetails_list.php" ><i class="fa fa-file-pdf-o fa-fw"></i> PI Details</a>
                                
                            </li>
                             <li>
                                <a href="<?php echo SITE_URL; ?>/basic/crmwtp/collection_list.php" ><i class="fa fa-money fa-fw"></i> Collection</a>
                                
                            </li>
                             <li>
                                <a href="<?php echo SITE_URL; ?>/basic/crmwtp/sodetails_list.php"><i class="fa fa-truck fa-fw"></i> DO Details</a>
                                
                            </li>
                            <li>
                                <a href="<?php echo SITE_URL; ?>/basic/crmwtp/sofactory_list.php"><i class="fa fa-money fa-fw"></i> DO Factory</a>
                                
                            </li>
                            <li>
                                <a href="<?php echo SITE_URL; ?>/basic/crmwtp/pguide.php" ><i class="fa fa-table fa-fw"></i> Process Guide</a>
                            </li>

                            </ul>  


                            </li>
<?php } ?>
                <!-- CRMWTP Menu -->
                 <!-- CRMMEDICAL Menu -->
                <?php
                   
                  //$crmmedID = array("1","2","219","215","216","272","273","175","19","83","323","34","35","6","305","280","295","296","33","42","74","16","175","8","24","293");
                $crmmedID=array("1","2","215","216","219","74","316","53","283","296","324","325","326","13","360","379","380","381","331","347","386");

                    if (in_array($_SESSION['ERP_SESS_ID'], $crmmedID)){

                 ?>

                            <li>
                                <a href="#" ><i class="fa fa-files-o fa-fw"></i> CRM Medical<span class="fa arrow"></span></a>
                                <ul class="nav nav-third-level">
                                    <li>
                                        <a href="<?php echo SITE_URL; ?>/basic/crm_medical/index.php" ><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
                                    </li>
                                
                                <li>
                                
                                        <a href="#" ><i class="fa fa-info fa-fw"></i> Enquiry<span class="fa arrow"></span></a>
                                        <ul class="nav nav-fourth-level">
                                            <li>
                                                <a href="<?php echo SITE_URL; ?>/basic/crm_medical/mngtodynqry.php" >Today's Follow Up</a>
                                            </li>
                                            <li>
                                                <a href="<?php echo SITE_URL; ?>/basic/crm_medical/mngenqry.php" >Manage Enquiry</a>
                                            </li>
                                            <li>
                                                <a href="<?php echo SITE_URL; ?>/basic/crm_medical/mngcmpltdenq.php" >Completed Enquiry</a>
                                            </li>
                                             </ul>
                                         </li>
                                         <!-- <li>
                                <a href="<?php //echo SITE_URL; ?>/basic/crm_medical/mngquotation.php" ><i class="fa fa-quote-left fa-fw"></i> Quotation</a>
                                
                            </li>
                            <li>
                                <a href="<?php //echo SITE_URL; ?>/basic/crm_medical/mngprfrminv.php" ><i class="fa fa-file-pdf-o fa-fw"></i> Proforma Invoice</a>
                                
                            </li>
                            <li>
                                <a href="<?php //echo SITE_URL; ?>/basic/crm_medical/mngpaymntentry.php" ><i class="fa fa-cc-mastercard fa-fw"></i> Payment Entry</a>
                                
                            </li>
                            <li>
                                <a href="<?php //echo SITE_URL; ?>/basic/crm_medical/mngsalsordr.php" ><i class="fa fa-shopping-cart fa-fw"></i> Sales Order</a>
                                
                            </li>
                             <li>
                                <a href="<?php //echo SITE_URL; ?>/basic/crm_medical/pricelist.php" ><i class="fa fa-money fa-fw"></i> Price List</a>
                                
                            </li> -->
                            <li>
                                <a href="<?php echo SITE_URL; ?>/basic/crm_medical/podetails_list.php" ><i class="fa fa-files-o fa-fw"></i> SO Details</a>
                                
                            </li>
                            <li>
                                <a href="<?php echo SITE_URL; ?>/basic/crm_medical/pidetails_list.php" ><i class="fa fa-file-pdf-o fa-fw"></i> PI Details</a>
                                
                            </li>
                             <li>
                                <a href="<?php echo SITE_URL; ?>/basic/crm_medical/collection_list.php" ><i class="fa fa-money fa-fw"></i> Collection</a>
                                
                            </li>
                             <li>
                                <a href="<?php echo SITE_URL; ?>/basic/crm_medical/sodetails_list.php"><i class="fa fa-truck fa-fw"></i> DO Details</a>
                                
                            </li>
                            <li>
                                <a href="<?php echo SITE_URL; ?>/basic/crm_medical/sofactory_list.php"><i class="fa fa-money fa-fw"></i> DO Factory</a>
                                
                            </li>
                            <li>
                                <a href="<?php echo SITE_URL; ?>/basic/crm_medical/pguide.php" ><i class="fa fa-table fa-fw"></i> Process Guide</a>
                            </li>

                            </ul>  


                            </li>
<?php } ?>
                <!-- CRMMEDICAL Menu -->
                
                

          </ul>
        </li>
      <!-- CRM Group  Menu -->
    <?php } ?>

<?php

$vehclID = array("1","2","219","215","216","19","83","6","42","74","16","175","8");   



if (in_array($_SESSION['ERP_SESS_ID'], $vehclID)){



 ?>

                <!-- Vehicle Menu -->



                            <li>

                                <a href="#" ><i class="fa fa-motorcycle fa-fw"></i> Vehicle Maintenance<span class="fa arrow"></span></a>

                                <ul class="nav nav-second-level">

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/vehicle/index.php" ><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>

                                    </li>

                                

                                <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/vehicle/mngownrshp.php" ><i class="fa fa-user fa-fw"></i> Ownership</a>

                                    </li>

                                    <li>

                                

                                        <a href="<?php echo SITE_URL; ?>/basic/vehicle/mngmntnce.php" ><i class="fa fa-gears fa-fw"></i> Maintenance</a>

                                        

                                         </li>

                                         

                                         <li>

                                <a href="<?php echo SITE_URL; ?>/basic/vehicle/pguidebyk.php" ><i class="fa fa-table fa-fw"></i> Process Guide</a>

                            </li>

                            </ul>

                            </li>

<?php } ?>





            <!-- Vehicle Menu -->

<?php 



$collctnID = array("1","2","219","215","216","60","17","83","16","90","74","52","8","6","42","74","175","356","89");



if (in_array($_SESSION['ERP_SESS_ID'], $collctnID)){

 ?>

            <!-- Collection Menu -->



                          <li>

                                <a href="#" ><i class="fa fa-folder-open fa-fw"></i> Collection<span class="fa arrow"></span></a>

                                <ul class="nav nav-second-level">

                                    <li>

                                       <a href="<?php echo SITE_URL; ?>/basic/collection/index.php" ><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>

                                    </li>
                                    
                                    <li>

                                       <a href="<?php echo SITE_URL; ?>/basic/collection/bill_conversion.php"><i class="fa fa-dashboard fa-fw"></i> Bill Conversion</a>

                                    </li>
                                    
                                    <?php 



$collctnID1 = array("16","74");



if (in_array($_SESSION['ERP_SESS_ID'], $collctnID1)){

 ?>

                                    <li>

                                       <a href="<?php echo SITE_URL; ?>/basic/collection/bill_list_approve.php"><i class="fa fa-dashboard fa-fw"></i> Bill Print Approve</a>

                                    </li>
                                    
                                    <?php } ?>

                                    <li>

                                       <a href="<?php echo SITE_URL; ?>/basic/collection/bill_list.php"><i class="fa fa-dashboard fa-fw"></i> Bill Print Request</a>

                                    </li>
                                    
                                    <li>

                                       <a href="<?php echo SITE_URL; ?>/basic/collection/bill_details.php"><i class="fa fa-money fa-fw"></i>Collection Bill Details</a>

                                    </li>
                                    
                                    <li>

                                        <!-- <a href="<?php echo SITE_URL; ?>/basic/collection/deduction.php" style="color: #8B0000;"><i class="fa fa-info-circle fa-fw"></i>Deduction</a> -->
                                         <a href="#"><i class="fa fa-dashboard fa-fw"></i>Deduction<span class="fa arrow"></span></a>
                                         <ul class="nav nav-third-level">
                                          <li>
                                            <a href="<?php echo SITE_URL; ?>/basic/collection/deduction.php"><i class="fa fa-info-circle fa-fw"></i>Collectable Deduction</a> 
                                          </li>
                                           <li>
                                            <a href="<?php echo SITE_URL; ?>/basic/collection/collection_deduction.php"><i class="fa fa-credit-card fa-fw"></i>Collection of Deduction</a> 
                                          </li>
                                          <li>
                                            <a href="<?php echo SITE_URL; ?>/basic/collection/non_collectable_deduction.php"><i class="fa fa-tasks fa-fw"></i>Non Collectable Deduction</a> 
                                          </li>
                                          <li>
                                            <a href="<?php echo SITE_URL; ?>/basic/collection/gst_deduction.php"><i class="fa fa-briefcase fa-fw"></i>GST Deduction</a> 
                                          </li>
                                          <li>
                                            <a href="<?php echo SITE_URL; ?>/basic/collection/collection_gst_deduction.php"><i class="fa fa-briefcase fa-fw"></i>Collection of GST Deduction</a> 
                                          </li>
                                           <li>
                                            <a href="<?php echo SITE_URL; ?>/basic/collection/tds_deduction.php"><i class="fa fa-briefcase fa-fw"></i>TDS Deduction</a> 
                                          </li>
                                           <li>
                                            <a href="<?php echo SITE_URL; ?>/basic/collection/collection_tds_deduction.php"><i class="fa fa-briefcase fa-fw"></i> Collection of TDS Deduction</a> 
                                          </li>
                                           
                                         </ul>

                                    </li>

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/collection/mngcollctn.php" ><i class="fa fa-info-circle fa-fw"></i> Collection Info</a>

                                    </li>
                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/collection/unexe_order.php" ><i class="fa fa-info-circle fa-fw"></i> Unexecuted Order Value</a>

                                    </li>

                                    <li>

                                <a href="#" ><i class="fa fa-credit-card fa-fw"></i> JCC Collection <span class="fa arrow"></span></a>

                                <ul class="nav nav-third-level">



                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/collection/jccbillingstatus.php" >JCC Billing Status</a>

                                    </li>



                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/collection/jccbillingstatusreport.php" > JCC Billing Report</a>

                                    </li>
                                    
                                    

                                

                            

                        

                            <li>

                                <a href="#" ><i class="fa fa-briefcase fa-fw"></i> Settings <span class="fa arrow"></span></a>

                                <ul class="nav nav-third-level">



                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/collection/mngjccflow.php" >Manage JCC Documents Flow</a>

                                    </li>



                                </ul>

                                <!-- /.nav-third-level -->

                            </li>

                          

                                

                                </ul>

                                <!-- /.nav-second-level -->

                            </li>

                            <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/collection/monthly_summery.php"><i class="fa fa-info-circle fa-fw"></i>Monthly Summary</a>

                                    </li>

                            <li>

                                <a href="<?php echo SITE_URL; ?>/basic/collection/pguidecollctn.php" ><i class="fa fa-table fa-fw"></i> Process Guide</a>

                            </li>



                                </ul>



                            </li>

<?php } ?>

              <!-- Collection Menu -->

 <?php 
//$assetID = array("2","74","316");

//if (in_array($_SESSION['ERP_SESS_ID'], $assetID)){

 ?>
              <!-- Asset Menu -->
                <li>
                    <a href="#" ><i class="fa fa-desktop"></i> Assets<span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                      <?php 
                        $assetID = array("1","2","55","74","24","215","216","316","330");
                      
                           ?>
                           <?php
                           if (in_array($_SESSION['ERP_SESS_ID'], $assetID))  

                      {
                        ?>
                        <li>

                          <a href="<?php echo SITE_URL; ?>/basic/asset/asset_panel/listing.php" > Item Details </a>

                        </li>
                        <li>

                          <a href="<?php echo SITE_URL; ?>/basic/asset/asset_panel/view.php" > Field Details</a>

                        </li>
                        
                        <li>

                          <a href="<?php echo SITE_URL; ?>/basic/asset/asset_panel/stock_view.php" >Stock Entry</a>

                        </li>
                        <li>

                        <a href="<?php echo SITE_URL; ?>/basic/asset/asset_panel/aset_assaignment_listing.php"> Stock Assignment</a>

                      </li>
                       <li>

                        <a href="<?php echo SITE_URL; ?>/basic/asset/asset_panel/manage_assaignment.php"> Manage Assignment</a>

                      </li>
                      <?php
                      }
                      ?>
                        <li>

                        <a href="<?php echo SITE_URL; ?>/basic/asset/asset_panel/pr_view.php">Procurement Request</a>

                      </li>
                      <li>

                        <a href="<?php echo SITE_URL; ?>/basic/asset/asset_panel/aset_maintain_view.php" >Maintenance Request</a>

                      </li>
                      <?php 
                          if (in_array($_SESSION['ERP_SESS_ID'], $assetID))  

                      { ?>
                      <li>

                      <a href="<?php echo SITE_URL; ?>/basic/asset/asset_panel/aset_approved_req.php" >Maintenance Entry Accept</a>

                    </li>
                    <?php
                    }
                    ?>
                      <li>

                      <a href="<?php echo SITE_URL; ?>/basic/asset/asset_panel/stockreport.php">Stock Report</a>

                    </li>
                     <li>

                         <a href="<?php echo SITE_URL; ?>/basic/asset/asset_panel/vechilereport.php" >Vehicle Report</a>

                    </li>
                    <?php 
                    if (in_array($_SESSION['ERP_SESS_ID'], $assetID))  

                { ?>
                       <li>

                        <a href="<?php echo SITE_URL; ?>/basic/asset/asset_panel/recoverydata.php" >Recovery</a>

                      </li>
                      <?php
                    }
                    ?>
                       <li>

                        <a href="<?php echo SITE_URL; ?>/basic/asset/asset_panel/vechiledataupdate.php" >Vehicle doc update</a>

                      </li>
                    </ul>

                  </li>
             <!--  Asset menu end -->
<?php //} ?>

              <!-- ERP Development Menu -->

              

              

              <li>

                                <a href="#" ><i class="fa fa-bar-chart-o fa-fw"></i> IT Development<span class="fa arrow"></span></a>

                                <ul class="nav nav-second-level">

								<li>

								<a href="<?php echo SITE_URL; ?>/basic/erp_dev/panel/dev_request_dashboard.php" ><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>

								</li>

								<li>

								<a href="<?php echo SITE_URL; ?>/basic/erp_dev/panel/dev_request.php" ><i class="fa fa-plus-square fa-fw"></i> Dev Request Assign</a>

								</li>

							<li>

							<a href="#" ><i class="fa fa-table fa-fw"></i> Dev Request(s) <span class="fa arrow"></span></a>

							<ul class="nav nav-third-level">

							<li>

                            <a href="<?php echo SITE_URL; ?>/basic/erp_dev/panel/dev_request_list_by_me.php" ><i class="fa fa-arrows-h fa-fw"></i>Dev Request(By Me)</a>

                            </li>

                            <li>

                                <a href="<?php echo SITE_URL; ?>/basic/erp_dev/panel/dev_request_list_to_me.php" ><i class="fa fa-arrows-h fa-fw"></i>Dev Request(To Me)</a>

                            </li>
                            <?php 

                                        $erpdevID = array("2","1","216","219","215","74","312"); // Setting Up the user id's who gonna access this.



                                        if (in_array($_SESSION['ERP_SESS_ID'], $erpdevID)) // Only for Choosable Super Admin  

                                            { ?>

							<li>

                                <a href="<?php echo SITE_URL; ?>/basic/erp_dev/panel/dev_request_all_request.php" ><i class="fa fa-edit fa-fw"></i>All Requests</a>

                            </li>
                            <?php } ?>

							</ul>

							</li>

							

							<?php 

                                        $erpdevID = array("2","1","216","219","215","74","312"); // Setting Up the user id's who gonna access this.



                                        if (in_array($_SESSION['ERP_SESS_ID'], $erpdevID)) // Only for Choosable Super Admin  

                                            { ?>

							<li>

                                <a href="<?php echo SITE_URL; ?>/basic/erp_dev/panel/dev_request_approval.php" ><i class="fa fa-check-circle fa-fw"></i>Change Request Approval</a>

                            </li>
<?php } ?>
							

							<li>

                         <a href="<?php echo SITE_URL; ?>/basic/erp_dev/panel/dev_request_process_guide.php" ><i class="fa fa-file-text fa-fw"></i> Process Guide</a>

                            </li>

                            </ul> 

							</li>

              

              <!-- ERP Development Manu -->


<!-- MOM Menu -->




<li>
                    <a href="#" ><i class="fa fa-users fa-fw"></i>MOM<span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
    <li>
    <a href="<?php echo SITE_URL; ?>/basic/mom/panel/mom_dashboard.php" ><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
    </li>
    <li>
    <a href="<?php echo SITE_URL; ?>/basic/mom/panel/mom_add.php" ><i class="fa fa-plus-square fa-fw"></i>Create MOM</a>
    </li>
  
  <li>
  <a href="#" ><i class="fa fa-table fa-fw"></i> MOM Data Listing <span class="fa arrow"></span></a>
  <ul class="nav nav-third-level">
  <li>
                <a href="<?php echo SITE_URL; ?>/basic/mom/panel/mom_by_participate_meb_list.php" ><i class="fa fa-arrows-h fa-fw"></i>MOM(Participate Member)</a>
                </li>
                <li>
                    <a href="<?php echo SITE_URL; ?>/basic/mom/panel/mom_by_assign_reviewer_list.php" ><i class="fa fa-arrows-h fa-fw"></i>MOM(Assign Reviewer)</a>
                </li>
<?php 
    $momID = array("312","215","216","219","2","1","74"); // Setting Up the user id's who gonna access this.
    if (in_array($_SESSION['ERP_SESS_ID'], $momID)) // Only for Choosable Super Admin  

        { ?>
                <li>
                    <a href="<?php echo SITE_URL; ?>/basic/mom/panel/mom_by_all_list.php" ><i class="fa fa-edit fa-fw"></i>All MOM</a>
                </li>
<?php } ?>
  </ul>
  </li>
  
  <li>
             <a href="<?php echo SITE_URL; ?>/basic/mom/panel/mom_process_guide.php" ><i class="fa fa-file-text fa-fw"></i> Process Guide</a>
                </li>
                </ul> 
  </li>
  
<!-- MOM Menu End-->
							

					

                            <li>

                                <a href="#" ><i class="fa fa-medium fa-fw"></i> Master Data<span class="fa arrow"></span></a>

                                <ul class="nav nav-second-level">

                                    <li>

                                    <a href="#" ><i class="fa fa-bookmark fa-fw"></i>General<span class="fa arrow"></span></a>

                                <ul class="nav nav-third-level">

                                    <?php 

                                        $empID = array("2","215","216","219"); // Setting Up the user id's who gonna access this.



                                        if (in_array($_SESSION['ERP_SESS_ID'], $empID)) // Only for Choosable Super Admin  

                                            { ?>



                                        <li>

                                            <a href="<?php echo SITE_URL; ?>/basic/master/mngemp.php" >Manage Employee</a>

                                        </li>

                                    <?php } ?>
                                    <li>
                                      <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngemptype.php"> Manage Employee Type</a>
                                    </li>
                                    <li>
                                      <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngcustomer.php" > Manage Customers</a>
                                    </li>
                                        <li>
                                      <a href="<?php echo SITE_URL; ?>/basic/master/mngcreditor.php" > Manage Creditors</a>
                                    </li>
                                    <li>
                                      <a href="<?php echo SITE_URL; ?>/basic/master_fin/mnglclsuplr.php">Manage Local Supplier</a>
                                    </li>
                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master/mngstatus.php" >Manage Status</a>

                                    </li>

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngorg.php" >Manage Organization</a>

                                    </li>
                                     <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngfactory.php">Manage Factory</a>

                                    </li>
                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngoffice.php">Manage Office</a>

                                    </li>

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngletrcg.php" >Manage Letter Category</a>

                                    </li>

                                </ul>

                                </li>



                                <li>

                                  <a href="#" ><i class="fa fa-tasks fa-fw"></i> Task<span class="fa arrow"></span></a>

                                    <ul class="nav nav-third-level">

                                      <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master_task/mngproject.php" >Manage Project</a>

                                    </li>

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master_task/mngsubproject.php" >Manage Sub-Project</a>

                                    </li>

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master_task/mngloc.php" >Manage Location</a>

                                    </li>

                                    </ul>

                                </li>



                      <?php 

      $prjID = array("1","2","215","216","219","203","90","16","226","84","83","227","202","137","170","52","74","6","42","74","175","8","82","278","294","286","346","72","548","174","68"); // Setting Up the user id's who gonna access this.



      if (in_array($_SESSION['ERP_SESS_ID'], $prjID)) {

    ?> 

                                 <li>

                                        <a href="#" ><i class="fa fa-edit fa-fw"></i>Project<span class="fa arrow"></span></a>   

                                    <!-- <li>

                                        <a href="mngorder.php" >Manage Order Name</a>

                                    </li> -->

                                    <ul class="nav nav-third-level">

                                    <!-- <li>

                                      <a href="<?php // echo SITE_URL; ?>/basic/master/mngorganisation.php" >Manage Organisation</a>

                                    </li> -->

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master/mnggst.php" >Manage GST</a>

                                    </li>

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master/mngproject.php" >Manage Project</a>

                                    </li>

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master/mngsubproject.php" >Manage Sub-Project</a>

                                    </li>

                                    <li>

                                        <a href="#" >Manage Location<span class="fa arrow"></span></a>

                                        <ul class="nav nav-fourth-level">

                                            <li>

                                                <a href="<?php echo SITE_URL; ?>/basic/master/mngstate.php" style="">Manage State</a>

                                            </li>

                                            <li>

                                                <a href="<?php echo SITE_URL; ?>/basic/master/mngdistrict.php" style="">Manage District</a>

                                            </li>

                                            <li>

                                                <a href="<?php echo SITE_URL; ?>/basic/master/mngblock.php" style="">Manage Block</a>

                                            </li>

                                            <li>

                                                <a href="<?php echo SITE_URL; ?>/basic/master/mnggpanchayat.php" style="">Manage Gramapanchayat</a>

                                            </li>

                                            <li>

                                                <a href="<?php echo SITE_URL; ?>/basic/master/mngvillage.php" style="">Manage Village</a>

                                            </li>

                                            <li>

                                                <a href="<?php echo SITE_URL; ?>/basic/master/mnghabitat.php" style="">Manage Habitat</a>

                                            </li>

                                        </ul>

                                    </li>

                                        <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master/mngmaterial.php" >Manage Materials</a>

                                    </li>

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master/mnginventory.php" >Manage Godown</a>

                                    </li>

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master/mngmaterial_inventory.php" >Stock Entry</a>

                                    </li>

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master/mngsupplier.php" >Manage Supplier</a>

                                    </li>

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master/mngvendor.php" >Manage Vendor</a>

                                    </li>

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master/mngmanpower.php" >Manage Manpower Work</a>

                                    </li>

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master/mngtools.php" >Manage Tools & Machine</a>

                                    </li>

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master/mngtow.php" >Manage BMS</a>

                                    </li>

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master/mngtransport.php" >Manage Transport</a>

                                    </li>

                                    </ul>

                                </li>

                              <?php } ?>



                              <?php

                                if (in_array($_SESSION['ERP_SESS_ID'], $purID)) {

                              ?>



                              <li>

                                <a href="#" ><i class="fa fa-shopping-cart fa-fw"></i>Purchase<span class="fa arrow"></span></a>

                                <ul class="nav nav-third-level">

                                  <li>

                                    <a href="<?php echo SITE_URL; ?>/basic/master/mngaddress.php" >Manage Address</a>

                                  </li>

                              <li>
                    <a href="<?php echo SITE_URL; ?>/basic/master/mng_rate_rqst_aaprvl.php" >Manage Rate Request Approval</a>
                  </li>

                                </ul>

                              </li>

                            <?php } ?>



        <!-- Finance Master -->

        <?php
          if (in_array($_SESSION['ERP_SESS_ID'], $finID)) {
        ?>
         <li>
            <a href="#" ><i class="fa fa-rupee fa-fw"></i> Finance<span class="fa arrow"></span></a>
            <ul class="nav nav-third-level">
              <li>
                <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngvendor.php" ><i class="fa fa-industry fa-fw"></i> Manage Vendor</a>
              </li>
              <li>
                <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngbank.php" ><i class="fa fa-bank fa-fw"></i> Manage Bank</a>
              </li>
              <li>
                <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngnbfc.php" ><i class="fa fa-bank fa-fw"></i> Manage NBFC & Others</a>
              </li>
              <li>
                <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngopenbal.php" ><i class="fa fa-bank fa-fw"></i> Manage Opening Balance</a>
              </li>
              <li>
                <a href="#" >Manage Duties & Taxation<span class="fa arrow"></span></a>
                  <ul class="nav nav-fourth-level">
                    <li>
                      <a href="<?php echo SITE_URL; ?>/basic/master_fin/mnggstslab.php" ><i class="fa fa-bank fa-fw"></i> Manage GST Slabs</a>
                    </li>
                  </ul>
              </li>
              <li>
                <a href="#" >Payment Approval<span class="fa arrow"></span></a>
                <ul class="nav nav-fourth-level">
                  <li>
                    <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngaprvstage.php" ><i class="fa fa-step-forward fa-fw"></i> Approval Stages</a>
                  </li>
                  <li>
                    <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngpayaprvl.php" ><i class="fa fa-check fa-fw"></i> Manage Payment Approval</a>
                  </li>
                </ul>
              </li>
              <li>
                <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngcostcenter.php" ><i class="fa fa-users fa-fw"></i> Manage Cost Center</a>
              </li>
              <li>
                <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngexpense.php" ><i class="fa fa-rupee fa-fw"></i> Manage Expenses</a>
              </li>
              <li>
                <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngloc.php" ><i class="fa fa-map-marker fa-fw"></i> Manage Location</a>
              </li>
              <li>
                <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngpaymode.php" ><i class="fa fa-bank fa-fw"></i> Manage Payment Mode</a>
              </li>
              <li>
                <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngcustomer.php" ><i class="fa fa-users fa-fw"></i> Manage Customers</a>
              </li>
              <li>
                <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngaccount.php" ><i class="fa fa-home fa-fw"></i> Manage Accounts</a>
              </li>
            </ul>
          </li>
        <?php } ?>

        <!-- Finance Master End -->


        <!-- Dollar Master Start -->

          <li>
            <a href="#"><i class="fa fa-dollar fa-fw"></i> Dollar<span class="fa arrow"></span></a>
            <ul class="nav nav-third-level">
              <li>
                <a href="<?php echo SITE_URL; ?>/basic/master_fin/dolrheadlist.php"><i class="fa fa-ruble fa-fw"></i> Dollar Head</a>
              </li>
              <li>
                <a href="<?php echo SITE_URL; ?>/basic/master_fin/dolrhdopenlist.php"><i class="fa fa-ruble fa-fw"></i>Dollar Head Opening</a>
              </li>
              <li>
                <a href="<?php echo SITE_URL; ?>/basic/master_fin/dolrpositnlist.php"><i class="fa fa-table fa-fw"></i> Dollar Position</a>
              </li>
              <li>
                <a href="<?php echo SITE_URL; ?>/basic/master_fin/dolrdeprtmntlist.php"><i class="fa fa-home fa-fw"></i> Dollar Department</a>
              </li>
            </ul>
          </li>

        <!-- Dollar Master End -->



        <!-- Tender Master -->

        <?php

          if (in_array($_SESSION['ERP_SESS_ID'], $tendID)) {

        ?>

        <li>

          <a href="#" ><i class="fa fa-trello fa-fw"></i> Tender<span class="fa arrow"></span></a>

          <ul class="nav nav-third-level">

            <li>

              <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngdepartment.php" ><i class="fa fa-building-o fa-fw"></i> Manage Department</a>

            </li>

            <!-- <li>

              <a href="<?php // echo SITE_URL; ?>/basic/master_fin/mng_organisation.php" ><i class="fa fa-home fa-fw"></i> Manage Organisation</a>

            </li> -->

            <li>

              <a href="<?php echo SITE_URL; ?>/basic/master_fin/mng_project_tend.php" ><i class="fa fa-tasks fa-fw"></i> Manage Project</a>

            </li>

            <li>
              <a href="<?php echo SITE_URL; ?>/basic/master_fin/mngaprvlmatrix.php"><i class="fa fa-thumbs-up"></i>Approval Matrix </a>
            </li>

            <li>

              <a href="#" ><i class="fa fa-map-marker fa-fw"></i> Manage Location<span class="fa arrow"></span></a>

              <ul class="nav nav-fourth-level">

                <li><a href="<?php echo SITE_URL; ?>/basic/master_fin/mngstate.php"> Manage State</a></li>

              </ul>

            </li>

          </ul>

        </li>

        <?php } ?>

        <!-- Tender Master End -->



        <!-- Maintenance Master -->

        <?php

          if (in_array($_SESSION['ERP_SESS_ID'], $mainID)) {

        ?>

        <li>

          <a href="#" ><i class="fa fa-cogs fa-fw"></i> Maintenance<span class="fa arrow"></span></a>

          <ul class="nav nav-third-level">

            <li>

              <a href="#" ><i class="fa fa-map-marker fa-fw"></i> Manage Location<span class="fa arrow"></span></a>

              <ul class="nav nav-fourth-level">

                <li><a href="<?php echo SITE_URL; ?>/basic/master_fin/mng_state.php" > Manage State</a></li>

                <li><a href="<?php echo SITE_URL; ?>/basic/master_fin/mng_dist.php" > Manage District</a></li>

                <li><a href="<?php echo SITE_URL; ?>/basic/master_fin/mng_block.php" > Manage Block</a></li>

                <li><a href="<?php echo SITE_URL; ?>/basic/master_fin/mng_gp.php" > Manage Gram Panchayat</a></li>

                <li><a href="<?php echo SITE_URL; ?>/basic/master_fin/mng_village.php" > Manage Village</a></li>

              </ul>

            </li>

            <li>

              <a href="<?php echo SITE_URL; ?>/basic/master_fin/mng_project.php" ><i class="fa fa-tasks fa-fw"></i> Manage Project</a>

            </li>

            <!-- <li>

              <a href="<?php // echo SITE_URL; ?>/basic/master_fin/mng_subproject.php" ><i class="fa fa-files-o fa-fw"></i> Manage Sub-Project</a>

            </li> -->

            <li>

              <a href="<?php echo SITE_URL; ?>/basic/master_fin/mng_material.php" ><i class="fa fa-cogs fa-fw"></i> Manage Materials</a>

            </li>

          </ul>

        </li>

        <?php } ?>

        <!-- Maintenance Master End -->



<?php  



if (in_array($_SESSION['ERP_SESS_ID'], $hrID)){ // This Menu is set for only to Super ADMIN User ?>  

          <li>

    <a href="#" ><i class="fa fa-user fa-fw"></i> HR<span class="fa arrow"></span></a>

                                <ul class="nav nav-third-level">

                                                 



                                

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngloc.php" >Manage Place</a>

                                    </li>

                                

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngdept.php" >Manage Department</a>

                                    </li>



                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngassigndept.php" >Manage Assign Department</a>

                                    </li>

                          

                                      <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngsalalloc.php" >Manage Salary Allocation</a>

                                    </li>
                                    
                                    
                                    <li>
                                        <a href="#"> Attendance Master<span class="fa arrow"></span></a>
                                        <ul class="nav nav-third-level">
                                           
                                        <li>
                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/attendance_master.php" style="color: #5e590a;">Holiday Master</a>
                                       </li>
                                      
                                      <li>
                                            
                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/timing_master.php" style="color: #5e590a;">Office Timing</a>
                                        
                                       </li>
                                       
                                         <li>
                                             
                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/od_master.php" style="color: #5e590a;">On Duty Off</a>
                                        
                                       </li>
                                       
                                       <li>
                                           
                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/late_comming_master.php" style="color: #5e590a;">Late and Early Entry</a>
                                        
                                       </li>
                
                                      
                                      </ul>
                                    </li>
                                    
                                    
                                        
                                    

                                    <li>

                                    <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngposthr.php" >Manage Post</a>
                                    
                                      </li>
                                    <li>
										<a href="<?php echo SITE_URL; ?>/basic/master_hr/addgradehr.php">Manage Grade</a>
									</li>
                                    
									<li>
										<a href="<?php echo SITE_URL; ?>/basic/master_hr/mngsalcompnt.php">Manage Salary Component</a>
									</li>
									
									<li>
										<a href="<?php echo SITE_URL; ?>/basic/master_hr/mngstatutory.php">Manage Statutory</a>
									</li>
                                    

                                </ul>



</li>

<?php } ?>





<?php

if (in_array($_SESSION['ERP_SESS_ID'], $fndingID)){

 ?>

<li>

    <a href="#" ><i class="fa fa-bank  fa-fw"></i> Funding<span class="fa arrow"></span></a>

                                <ul class="nav nav-third-level">

                                     <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/mnginvstrcg.php" > Manage Investors Category</a>

                                    </li>



 

                                </ul>



</li>



<?php } ?>





<!-- CRM Group Menu -->
  <?php 

if (in_array($_SESSION['ERP_SESS_ID'], $crmgrpID)){


 ?>
        <li>
            <a href="#" ><i class="fa fa-users fa-fw"></i> Relationship Mngmt<span class="fa arrow"></span></a>
                        <ul class="nav nav-third-level">




<?php 

if (in_array($_SESSION['ERP_SESS_ID'], $crmID)){ ?>
<li>
    <a href="#" ><i class="fa fa-cogs fa-fw"></i> CRM<span class="fa arrow"></span></a>
                                <ul class="nav nav-fourth-level">
                                <li>
                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngprdctcrm.php" >Manage Product</a>
                                    </li>
                                    <li>
                                
                                        <a href="#" >Manage Location<span class="fa arrow"></span></a>
                                        <ul class="nav nav-fifth-level">
                                            <li>
                                                <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngstate.php" >Manage State</a>
                                            </li>
                                            <li>
                                                <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngdistrict.php" >Manage District</a>
                                            </li>
                                        </ul>
                                    </li>
 
                                    <li>
                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngstatuscrm.php" >Manage Status</a>
                                    </li>  
                                </ul>

</li>
<?php } ?>
<?php if (in_array($_SESSION['ERP_SESS_ID'], $crmwtpID)){ ?>
<li>
    <a href="#" ><i class="fa fa-files-o fa-fw"></i> CRMWTP<span class="fa arrow"></span></a>
                                <ul class="nav nav-fourth-level">
                                    
                                    <li>
                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngprdct.php" >Manage Product Details</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngprdtctgcrmwtp.php" >Manage Product</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngsubprdtctgcrmwtp.php" >Manage Sub Product</a>
                                    </li>
                                    <li>
                                
                                        <a href="#" >Manage Location<span class="fa arrow"></span></a>
                                        <ul class="nav nav-fifth-level">
                                            <li>
                                                <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngstate.php" >Manage State</a>
                                            </li>
                                            <li>
                                                <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngdistrict.php" >Manage District</a>
                                            </li>
                                             </ul>
                                         </li>
                                     <li>
                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/manage_payment_terms.php" >Manage Payment Terms</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/manage_other_terms.php" >Manage Other Terms</a>
                                    </li>
                                
 
                                </ul>

</li>
<?php } ?>
<?php 

  if (in_array($_SESSION['ERP_SESS_ID'], $crmmedID)){?>
  <li>
    <a href="#" ><i class="fa fa-files-o fa-fw"></i> CRM Medical<span class="fa arrow"></span></a>
                                <ul class="nav nav-fourth-level">
                                    
                                    <li>
                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngprdctmed.php" >Manage Product Details</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngprdtctgcrmmed.php" >Manage Product</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngsubprdtctgcrmmed.php" >Manage Sub Product</a>
                                    </li>
                                    <li>
                                
                                        <a href="#" >Manage Location<span class="fa arrow"></span></a>
                                        <ul class="nav nav-fifth-level">
                                            <li>
                                                <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngstate.php" >Manage State</a>
                                            </li>
                                            <li>
                                                <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngdistrict.php" >Manage District</a>
                                            </li>
                                            <li>
                                                <a href="<?php echo SITE_URL; ?>/basic/master_hr/mnglocality.php" >Manage Locality</a>
                                            </li>
                                             </ul>
                                         </li>
                                
 
                                </ul>

</li>
  <?php } ?>

  
  </ul>
</li>
<?php } ?>

<!-- CRM Group Menu End-->





<?php    



if (in_array($_SESSION['ERP_SESS_ID'], $vehclID)){ ?>

<li>

    <a href="#" ><i class="fa fa-motorcycle fa-fw"></i> Vehicle<span class="fa arrow"></span></a>

                                <ul class="nav nav-third-level">

                                

 

                                   <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngbikedtls.php" >Manage Vehicle Details</a>

                                    </li>  

                                </ul>



</li>



<?php } ?>



<?php



if (in_array($_SESSION['ERP_SESS_ID'], $collctnID)){ ?>

<li>

    <a href="#" ><i class="fa fa-money fa-fw"></i> Collection<span class="fa arrow"></span></a>

                                <ul class="nav nav-third-level">

                               <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngproject.php" >Manage Project</a>

                                    </li>

                                    <li>

                                        <a href="<?php echo SITE_URL; ?>/basic/master_hr/mngsubproject.php" >Manage Sub-Project</a>

                                    </li>  

                                </ul>



</li>



<?php } ?>







                                </ul>

                                    

                               

                            </li>

                           

							<li>

                                <a href="#" ><i class="fa fa-file-text fa-fw"></i> Reports<span class="fa arrow"></span></a>

    

                                <ul class="nav nav-second-level">
								
	<!--Task report-->
								
	<?php 

    	$taskID = array("1","2","83","8","18","6","42","74","16","175","84"); // Setting Up the user id's who gonna access this.

  			if (in_array($_SESSION['ERP_SESS_ID'], $taskID))  

        	{

     ?>
				<li>
					<a href="#" >Task Reports<span class="fa arrow"></span></a>
					<ul class="nav nav-third-level">
						<li>
						  <a href="<?php echo SITE_URL; ?>/basic/task/panel/wreport.php" > Work Reports</a>
						</li>
						<li>
						  <a href="<?php echo SITE_URL; ?>/basic/task/panel/treport.php" > Task Reports</a>
						</li>
					</ul>
				</li>
	<?php } ?>
	
	<!--Task report End-->
	
	
	<!--ERP Development report-->

    <?php 

  $devID = array("2","215","216","219","312","1","74"); // Setting Up the user id's who gonna access this.

  if (in_array($_SESSION['ERP_SESS_ID'], $devID))  

        { ?>

                   

			<li>
				<a href="#" >IT Development Reports<span class="fa arrow"></span></a>
				<ul class="nav nav-third-level">
					<li>
					 <a href="<?php echo SITE_URL; ?>/basic/erp_dev/panel/dev_request_modification_report.php" >Request Assign Reports</a> 
					</li>
				</ul>
			</li>

		<?php } ?>
  

                      <!-- ERP Development report end... -->
					  
					  <!-- MOM Report -->
    <?php 

  $devID = array("2","215","216","219","312"); // Setting Up the user id's who gonna access this.

  if (in_array($_SESSION['ERP_SESS_ID'], $devID))  

        { ?>
                      
		<li>
			<a href="#" > MOM Reports<span class="fa arrow"></span></a>
			<ul class="nav nav-third-level">
				<li>
				   <a href="<?php echo SITE_URL; ?>/basic/mom/panel/mom_report.php" > Reports</a>
			   </li>
			</ul>
		</li>
	
	<?php } ?>
                      <!-- MOM Report End -->
					  
					  <!-- Project Report -->
  <?php 

  $prjID = array("1","2","215","216","219","203","90","16","226","84","83","227","6","42","74","175","8"); // Setting Up the user id's who gonna access this.

  if (in_array($_SESSION['ERP_SESS_ID'], $prjID))  

        { ?>
		
			<li>
				<a href="#" >Project Reports<span class="fa arrow"></span></a>
				<ul class="nav nav-third-level">
					<li>
						<a href="<?php echo SITE_URL; ?>/basic/project/panel/dpr_report.php" > DPR Report</a>
					</li>
          <li>
            <a href="<?php echo SITE_URL; ?>/basic/project/panel/vndr_stck_rprt.php" > Vendor Stock Report</a>
          </li>
          <li>
            <a href="<?php echo SITE_URL; ?>/basic/project/panel/store_stock_report.php" > Store Stock Report</a>
          </li>
          <li>
            <a href="<?php echo SITE_URL; ?>/basic/project/panel/material_receive_report.php" > Material Receive Report</a>
          </li>
          <li>
            <a href="<?php echo SITE_URL; ?>/basic/project/panel/material_issue_report.php" > Material Issue Report</a>
          </li>
				</ul>
			</li>
		
	  <?php } ?>

						<!-- Project Report End -->
						
						<!-- Collection Report -->
  <?php 

  $prjID = array("1","2","215","216","219","203","90","16","226","84","83","227","6","42","74","175","8"); // Setting Up the user id's who gonna access this.

  if (in_array($_SESSION['ERP_SESS_ID'], $prjID))  

        { ?>
		
			<li>
				<a href="#" >Collection Reports<span class="fa arrow"></span></a>
				<ul class="nav nav-third-level">
					<li>
                                     <a href="<?php echo SITE_URL; ?>/basic/collection/collection_report.php" style="color: #5e590a;"><i class="fa fa-gears fa-fw"></i>Collection Report</span></a>
                                  </li>
				</ul>
			</li>
		
	  <?php } ?>

						<!-- Collection Report End -->
						
<!-- CRM Group Menu -->
  <?php 
 $crmgrpIDrpt = array("1","2","219","215","216","175","19","83","323","6","42","74","16","8","24","33","316","53","283","296","324","325","326");
if (in_array($_SESSION['ERP_SESS_ID'], $crmgrpIDrpt)){


 ?>

        <li>
            <a href="#">Relationship Mngmt<span class="fa arrow"></span></a>
                  <ul class="nav nav-second-level">       
                              <?php 

                              
                    $crmIDrpt = array("1","2","219","215","216","42","19","33","83","6","42","74","16","175","8","24","323");

if (in_array($_SESSION['ERP_SESS_ID'], $crmIDrpt)){ 
  ?>
                                <ul class="nav nav-third-level">
                                    <li>
                                        <a href="#" >CRM Reports<span class="fa arrow"></span></a>
                                        <ul class="nav nav-fourth-level">
                                            <li>
                                               <a href="<?php echo SITE_URL; ?>/basic/crm/enqryreprt.php" > Reports</a>
                                           </li>
                                        </ul>
                                    </li>
                                </ul>
                                <?php }
                                ?>
                          <?php 
                          $crmwtpIDrpt = array("1","2","219","215","216","175","19","83","323","6","42","74","16","8","24","316");


                              if (in_array($_SESSION['ERP_SESS_ID'], $crmwtpIDrpt)){ ?> 
                                <ul class="nav nav-third-level">
                                    <li>
                                        <a href="#" >CRMWTP Reports<span class="fa arrow"></span></a>
                                        <ul class="nav nav-fourth-level">
                                            <li>
                                             <a href="<?php echo SITE_URL; ?>/basic/crmwtp/enqryreprt.php" > Reports</a> 
                                            </li>
                                            <li>
                                             <a href="<?php echo SITE_URL; ?>/basic/crmwtp/crmmaster_report.php" > All Reports</a> 
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                 
                               <?php } 
                 // $crmmedIDrpt = array("1","2","219","215","216","42","19","33","83","6","42","74","16","175","8","24");
                          $crmmedIDrpt=array("1","2","215","216","219","74","316","53","283","296","324","325","326");

if (in_array($_SESSION['ERP_SESS_ID'], $crmmedIDrpt)){ 
  ?>
                                 <ul class="nav nav-third-level">
                                    <li>
                                        <a href="#" >CRM Medical Reports<span class="fa arrow"></span></a>
                                        <ul class="nav nav-fourth-level">
                                            <li>
                                             <a href="<?php echo SITE_URL; ?>/basic/crm_medical/enqryreprt.php" > Reports</a> 
                                            </li>
                                            <li>
                                             <a href="<?php echo SITE_URL; ?>/basic/crm_medical/crmmaster_report.php" > All Reports</a> 
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                                <?php }
                                ?>
                </ul> 
            </li>
			
          <?php } ?>
          <!-- CRM Group Menu End  -->
						
	<!-- Vehicle Reports -->

		   <?php if (in_array($_SESSION['ERP_SESS_ID'], $vehclID)){ ?> 

				<li>
					<a href="#" >Vehicle Reports<span class="fa arrow"></span></a>
					<ul class="nav nav-third-level">
						<li>
						   <a href="<?php echo SITE_URL; ?>/basic/vehicle/enqrybike.php" > Vehicle Reports</a> 
						</li>
					</ul>
				</li>

		  <?php } ?>
		  
	<!-- Vehicle Reports End -->
	


                                </ul>

                            </li>



                        </ul>
                        <p style="padding-top:150px;">&nbsp;</p>
                   

                    </div>

                </div>



				

				