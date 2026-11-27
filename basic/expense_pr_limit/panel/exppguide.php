<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Process Guide : Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../../css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
		
    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../../images/favicon.png" />
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>
  </head>

  <body>

    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
      <?php require_once('../../header.php'); // include Header Portion ?>
      <?php require_once('../../menu.php'); // include Menu Portion ?>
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
          <h3 style="text-decoration: underline; color: #ad381d;">Expense Module System</h3><br>
          <ul>
          	<li>After Login, We have various forms to use for Expense.</br>
              <strong>
                <p>"Menu ⇒ Payment Request ⇒ Request By Me" [For Payment request by me page contains the payment request that has been added by the me]</p>

                <p>"Menu ⇒ Payment Request ⇒ Request For Me" [For Payment request by me page contains the payment request that has been added for the me]</p>
            
                <p>"Menu ⇒ Payment Request ⇒ Payment Approval" [For Payment Approval page contains the payment request for the approvers]</p>
            
                <p>"Menu ⇒ Journal Entry Expense ⇒ Journal Expense For Me" [For Journal Expense For Me page contains the Journal request that has been added by the me]</p>
            
                <p>"Menu ⇒ Journal Entry Expense ⇒ Journal Expense By Me" [For Journal Expense For Me page contains the Journal request that has been added for the me]</p>
            
                <p>"Menu ⇒ Journal Entry Expense ⇒ Expense Approval" [For Expense Approval page contains the journal request for the approvers ]</p>
            
                <p>"Menu ⇒ Expense Bill Entry ⇒ Bill Entry" [For Local Supplier bill entry]</p>
            
                <p>"Menu ⇒ Expense Report ⇒ All Payment Requests" [For Expenses Payment Request Reports ]</p>
            
                <p>"Menu ⇒ Expense Report ⇒ Employee Ledger" [For Employee Ledger list consist of list of all the employees with their total opening balance, total credit and total debit for a particular time period]</p>
            
                <p>"Menu ⇒ Expense Report ⇒ My Statement" [For My Statement we can get all the transactions of that employee with total and pdf/excel download provision]</p>
            
                <p>"Menu ⇒ Expense Report ⇒ Supplier Statement" [For Supplier Statement we can get all the transactions of Supplier ]</p>
            
                <p>"Menu ⇒ Expense Report ⇒ Expense objection" [For Expense objection we can get the all recheck journal list ]</p>

                <p><span><a href="document/payment_request_flow.pptx" class="btn btn-success btn-xs">Download Payment Request PPT</a></span></p>
                
                <p><span><a href="document/Journal.pptx" class="btn btn-success btn-xs">Download Journal Request PPT</a></span></p>
                
                <p><span><a href="document/Expense_bill.pptx" class="btn btn-success btn-xs">Download Bill Entryt PPT</a></span></p>
                
                <p><span><a href="document/Expense_report.pptx" class="btn btn-success btn-xs">Download Expense Report PPT</a></span></p>
              </strong>
          	</li>
          </ul>		
          <!-- //Body Ends Here -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
    <?php require_once('../../footer.php'); ?>
    </div>
    <!-- /#wrapper -->

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../../js/startmin.js"></script>

  </body>
</html>
