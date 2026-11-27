<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   

    <title>Process Guide : Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
	
	 <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
	
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function() { 
      startclock ();
      })
    </script>
  </head>

  <body>
    <div id="wrapper">
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header">Process Guide</h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>

        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->    
					
          <h3 style="text-decoration: underline; color: #ad381d;">Tender Module System</h3><br>
          <ul>
            <li>
              <p>After Login, We first Manage Employee, Organisation, Department, Project, Location.</p>
              <strong>
                <p>
                  "Menu ⇒ Master Data ⇒ Manage Employee" [For Employee]<br>
                  "Menu ⇒ Master Data ⇒ Manage Organisation" [For Organisation]<br>
                  "Menu ⇒ Master Data ⇒ Manage Department" [For Department]<br>
                  "Menu ⇒ Master Data ⇒ Manage Project" [For Project]<br>
                  "Menu ⇒ Master Data ⇒ Manage Location" [For Location]
                </p>
              </strong>
            </li><br>

            <li>
              <p>We Can Add A Tender Searching Details.</p>
              <strong>
                <p>"Menu ⇒ Tender ⇒ Searching ⇒ Add Searching"</p>
              </strong>
            </li><br>

            <li>
              <p>We Can Add Tech Bidding Details For The Same Tender Number Which Was Given In Searching.</p>
              <strong>
                <p>"Menu ⇒ Tender ⇒ Searching ⇒ Add Searching" [*Searching Approval should be done first for the same tender number]</p>
              </strong>
            </li><br>

            <li>
              <p>Once The Tech Bidding Approval is Done, We Can Able To Add Tender Costing, Testing, Financial, JV-Consortium - Tech Tie Up, Document Upgradation & Order Entry For The Approved Tender Number.</p>
              <strong>
                <p>
                  "Menu ⇒ Tender ⇒ Costing ⇒ Add Costing" [For Costing]<br>
                  "Menu ⇒ Tender ⇒ Testing ⇒ Add Testing" [For Testing]<br>
                  "Menu ⇒ Tender ⇒ Financial ⇒ Add Financial" [For Financial]<br>
                  "Menu ⇒ Tender ⇒ JV-Consortium - Tech Tie Up ⇒ Add JV-Consortium - Tech Tie Up" [For JV-Consortium - Tech Tie Up]<br>
                  "Menu ⇒ Tender ⇒ Document Upgradation ⇒ Add Document Upgradation" [For Document Upgradation]<br>
                  "Menu ⇒ Tender ⇒ Order Entry ⇒ Add Order Entry" [For Order Entry]
                </p>
              </strong>
            </li>
          </ul>		
				 <!-- //Body Ends Here -->    	
        </div>
        <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
      <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->
  

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

  </body>
</html>
