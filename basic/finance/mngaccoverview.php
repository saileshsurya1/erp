<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Manage Account Overview : Suryam Group</title>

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

    <script>
      function formRedirect() {
        // alert(document.getElementById('transac').value);
        switch(document.getElementById('transac').value) {
          case "ca":
            window.location="addcusadv.php?accid=<?php echo $_GET['accid']; ?>";
            break;

          case "cp":
            window.location="addcuspay.php?accid=<?php echo $_GET['accid']; ?>";
            break;

          case "tfaa":
            window.location="addtransfer.php?accid=<?php echo $_GET['accid']; ?>";
            break;

          case "ii":
            window.location="addinterestinc.php?accid=<?php echo $_GET['accid']; ?>";
            break;

          case "oi":
            window.location="addincome.php?accid=<?php echo $_GET['accid']; ?>";
            break;

          case "er":
            window.location="addrefund.php?accid=<?php echo $_GET['accid']; ?>";
            break;

          case "dfoa":
            window.location="addeposit.php?accid=<?php echo $_GET['accid']; ?>";
            break;

          case "oc":
            window.location="addownercontri.php?accid=<?php echo $_GET['accid']; ?>";
            break;

          case "vcr":
            window.location="addvendorcr_refund.php?accid=<?php echo $_GET['accid']; ?>";
            break;

          case "vpr":
            window.location="addvendor_pay_refund.php?accid=<?php echo $_GET['accid']; ?>";
            break;

          case "ex":
            window.location="addexpense.php?accid=<?php echo $_GET['accid']; ?>";
            break;

          case "va":
            window.location="addvndradv.php?accid=<?php echo $_GET['accid']; ?>";
            break;

          case "vp":
            window.location="addvndrpay.php?accid=<?php echo $_GET['accid']; ?>";
            break;

          case "ttaa":
            window.location="addtrnsfrto.php?accid=<?php echo $_GET['accid']; ?>";
            break;

          case "cdp":
            window.location="addcardpay.php?accid=<?php echo $_GET['accid']; ?>";
            break;

          case "od":
            window.location="addownerdraw.php?accid=<?php echo $_GET['accid']; ?>";
            break;

          case "cnr":
            window.location="addcrrefund.php?accid=<?php echo $_GET['accid']; ?>";
            break;

          case "pr":
            window.location="addpayrefund.php?accid=<?php echo $_GET['accid']; ?>";
            break;
        }
      }
    </script>

  </head>
  
  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
      <?php require_once('../header.php'); // include Header Portion ?>

      <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
				<div class="row">
          <div class="col-lg-10 col-md-8 col-sm-8 col-xs-8">
            <h4 class="page-header">Manage Account Overview</h4>
          </div>
          <div class="col-lg-2 col-md-4 col-sm-4 col-xs-4" style="margin-top: 40px;">
            <span style="float:right;">
              <button onClick='javascript:location.href="mngbankacc.php"' class="btn btn-danger btn-xs" style="font-weight: bold;"><< Back To Accounts List</button>
            </span>
          </div>
          <!-- /.col-lg-12 -->
        </div>
			   
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
					<div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading" style="height: 50px;">
                <span>
                  <a href="importbnk_statement.php" class="btn btn-info"><strong>Import Bank Statement</strong></a>
								</span>
								<span style="float: right;">
                  <div class="row">
                    <div class="col-lg-6">
                      <select class="form-control" name="transac" id="transac" style="width:180px;" onChange="formRedirect();">
                        <option value="">ADD TRANSACTION</option>
                        <optgroup label="Money In">
                          <option value="ca">Customer Advance</option>
                          <option value="cp">Customer Payment</option>
                          <option value="tfaa">Transfer From Another Account</option>
                          <option value="ii">Interest Income</option>
                          <option value="oi">Other Income</option>
                          <option value="er">Expense Refund</option>
                          <option value="dfoa">Deposit From Other Accounts</option>
                          <option value="oc">Owner's Contribution</option>
                          <option value="vcr">Vendor Credit Refund</option>
                          <option value="vpr">Vendor Payment Refund</option>
                        </optgroup>
                        <optgroup label="Money Out">
                          <option value="ex">Expense</option>
                          <option value="va">Vendor Advance</option>
                          <option value="vp">Vendor Payment</option>
                          <option value="ttaa">Transfer To Another Account</option>
                          <option value="cdp">Card Payment</option>
                          <option value="od">Owner Drawings</option>
                          <option value="cnr">Credit Note Refund</option>
                          <option value="pr">Payment Refund</option>
                        </optgroup>
                      </select>
                    </div>
                    <div class="col-lg-6">
                      <form name='search' method='get'>
                        <input type='text' name='formnm' placeholder='Form Type' autocomplete='off' style="width:105px;" required>
						            <input type='hidden' name='accid' value='<?php echo $_GET["accid"]; ?>'> 
                        <input type='submit' value='Search' class="btn btn-success btn-xs">
                      </form>
                    </div>
                  </div>
								</span>
                <?php if(isset($_GET['formnm']))	{ // Show Only if Search Action Performed ?>
								<span style="float:right; padding-right:10px;">
								  <button onClick='javascript:location.href="mngaccoverview.php?accid=<?php echo $_GET['accid']; ?>"' class="btn btn-primary btn-xs">Refresh</button>
								</span>
							<?php } ?>
							</div>

              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                  <table class="table table-striped">
                    <thead>
											<tr>
												<th>#</th>
                        <th>Transaction Date</th>
                        <th>Transaction Type</th>
                        <th>Form Type</th>
                        <th>Deposits</th>
                        <th>Withdrawals</th>
                        <th>Running Balance</th>
												<th>Operations</th>
											</tr>
										</thead> 
                    <tbody>
<?php
// Pagination
    $accid = $_GET['accid'];
    $query = mysqli_query($con, "SELECT COUNT(*) AS `num` FROM `fin_banking_transaction` WHERE `status`='1' AND `bnkacc_id`='$accid'");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
	
    $limit = 50;                                 // How many items to show per page
	
  	if(isset($_GET['page'])) { 
  		$page = $_GET['page'];
  	} else {
  		$page = 0;
  	}
	
    if($page) 
      $start = ($page - 1) * $limit;          // First item to display on this page
    else
      $start = 0;                             // If no page var is given, set start to

    /* Setup page vars for display. */
    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
    $prev = $page - 1;                          // Previous page is page - 1
	
  	$first_number = $prev+1;                    // Mid Portion
  	$showing_limit = $first_number+2;           // Pagination
	
    $next = $showing_limit + 1;            		// Next page is page + 1
	
    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
    $last_number = $lastpage-2;

    $pagination = "";

    if($lastpage > 1)
    {   
      $pagination .= "<div class=\"pagination\">";
       
		// Previous button
    if ($page > 1) 
    {
      $pagination.= "<a href=\"?page=1&accid=$accid\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
      $pagination.= "<a href=\"?page=$prev&accid=$accid\">« Previous</a> &nbsp;&nbsp;&nbsp;";
    }

    else
		{
      $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
      $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 
		}
		
		
		if ($page > $last_number)
    {
		  for($i = $last_number; $i <= $last_number+2; $i++) 
    	{
        $pagination .= '<a href="?page='.$i.'&accid='.$accid.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
	    }
    }
		
		else
	  {
      for($i = $first_number; $i <= $showing_limit; $i++)
      {
        $pagination .= '<a href="?page='.$i.'&accid='.$accid.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
      }
	  }
		
    // Next button
    if ($page < $last_number)
    {
      $pagination.= "<a href=\"?page=$next&accid=$accid\">Next »</a> &nbsp;&nbsp;&nbsp;";
      $pagination.= "<a href=\"?page=$lastpage&accid=$accid\">Last »|</a>";
    }
    else
    {
      $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
      $pagination.= "<span class=\"disabled\">Last »|</span>";
    }		
      
    $pagination.= "</div>\n";
  }
	
	if(isset($_GET['formnm'])) // For Search
  {
    $formnm = mysqli_real_escape_string($con,$_GET['formnm']); // Prevent SQL-Injection
		$result = mysqli_query($con,"SELECT * FROM `fin_banking_transaction` WHERE (`form_type` LIKE '%$formnm%') AND `status`='1' AND `bnkacc_id`='$accid' ORDER BY `created_on` DESC");
	}
	else // For Normal
	{
    $result = mysqli_query($con,"SELECT * FROM `fin_banking_transaction` WHERE `status`='1' AND `bnkacc_id`='$accid' ORDER BY `created_on` DESC limit $start,$limit");
	}

	$total_results = mysqli_num_rows($result);
	
	if($total_results == 0) // Set For Record Not Found
	{
		$Error_message="NO RECORDS FOUND";
	}
	
  $i=$start;
  while($fetch=mysqli_fetch_object($result))
	{
?>
                <tr>
  								<td><?php echo $i; ?></td>
                  <td><?php echo $fetch->transac_dt; ?></td>
                  <td><?php echo $fetch->transac_type; ?></td>
                  <td><?php echo $fetch->form_type; ?></td>
                  <td>
                    <?php 
                      if ($fetch->transac_type == "Money In") {
                        echo "&#8377; ".$fetch->transac_amt;
                      }
                    ?>
                  </td>
                  <td>
                    <?php 
                      if ($fetch->transac_type == "Money Out") {
                        echo "&#8377; ".$fetch->transac_amt;
                      }
                    ?>
                  </td>
                  <td>&#8377; <?php echo $fetch->final_amt; ?></td>
  								<td nowrap>
                  <?php if ($fetch->form_type == "Customer Advance") { ?>
  									<a href="addcusadv.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <a href="vwcusadv.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                  <?php } else if ($fetch->form_type == "Customer Payment") { ?>
                    <a href="addcuspay.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <a href="vwcuspay.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                  <?php } else if ($fetch->form_type == "Transfer From Another Account") { ?>
                    <a href="addtransfer.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <a href="vwtransfer.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                  <?php } else if ($fetch->form_type == "Interest Income") { ?>
                    <a href="addinterestinc.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <a href="vwinterestinc.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                  <?php } else if ($fetch->form_type == "Other Income") { ?>
                    <a href="addincome.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <a href="vwincome.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                  <?php } else if ($fetch->form_type == "Expense Refund") { ?>
                    <a href="addrefund.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <a href="vwrefund.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                  <?php } else if ($fetch->form_type == "Deposit From Other Accounts") { ?>
                    <a href="addeposit.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <a href="vwdeposit.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                  <?php } else if ($fetch->form_type == "Owner's Contribution") { ?>
                    <a href="addownercontri.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <a href="vwownercontri.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                  <?php } else if ($fetch->form_type == "Vendor Credit Refund") { ?>
                    <a href="addvendorcr_refund.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <a href="vwvendorcr_refund.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                  <?php } else if ($fetch->form_type == "Vendor Payment Refund") { ?>
                    <a href="addvendor_pay_refund.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <a href="vwvendor_pay_refund.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                  <?php } else if ($fetch->form_type == "Expense") { ?>
                    <a href="addexpense.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <a href="vwexpense.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                  <?php } else if ($fetch->form_type == "Vendor Advance") { ?>
                    <a href="addvndradv.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <a href="vwvndradv.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                  <?php } else if ($fetch->form_type == "Vendor Payment") { ?>
                    <a href="addvndrpay.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <a href="vwvndrpay.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                  <?php } else if ($fetch->form_type == "Transfer To Other Account") { ?>
                    <a href="addtrnsfrto.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <a href="vwtrnsfrto.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                  <?php } else if ($fetch->form_type == "Card Payment") { ?>
                    <a href="addcardpay.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <a href="vwcardpay.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                  <?php } else if ($fetch->form_type == "Owner Drawings") { ?>
                    <a href="addownerdraw.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <a href="vwownerdraw.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                  <?php } else if ($fetch->form_type == "Credit Note Refund") { ?>
                    <a href="addcrrefund.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <a href="vwcrrefund.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                  <?php } else if ($fetch->form_type == "Payment Refund") { ?>
                    <a href="addpayrefund.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                    <a href="vwpayrefund.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                  <?php } else if ($fetch->form_type == "Manually Added") { ?>
                    <a href="vwimportdata.php?accid=<?php echo $_GET['accid']; ?>&txn=<?php echo $fetch->txn_code; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>
                  <?php } ?>
  								</td>
  							</tr>
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
  {
    echo "<tr align='center'><td colspan='8'> $Error_message </td></tr>";
  }
?>
                </tbody>
              </table>
<?php 
//Displaying Pagination. 
  if(!isset($_GET['formnm']))
  {
    echo $pagination;
  }
?>
                </div>
                <!-- /.table-responsive -->
              </div>
              <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
          </div>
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
