<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Manage Payment Overview : Suryam Group</title>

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
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
      <?php require_once('../header.php'); // include Header Portion ?>

      <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="row">
            <div class="col-lg-10 col-md-8 col-sm-8 col-xs-8">
            <?php
              if (isset($_GET['accid'])) {
                $accid = $_GET['accid'];
                $accqr = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `id`='$accid'");
                $fthacc = mysqli_fetch_object($accqr);
              }
            ?>
              <h4 class="page-header"><span style="color: #6b1010;"><?php if (isset($_GET['accid'])) { echo $fthacc->accnm; } ?></span> Payment Overview</h4>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-4 col-xs-4" style="margin-top: 40px;">
              <span style="float:right;">
                <button onClick='javascript:location.href="mngpayentry.php"' class="btn btn-warning btn-xs" style="font-weight: bold;"><< Back To Accounts List</button>
              </span>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          
          <div class="row">
          <!-- Body Starts Here -->
            <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading" style="height: 43px;">
                  <span style="font-size: 12px;"><strong>Opening Balance of <?php if (isset($_GET['accid'])) { echo $fthacc->accnm; } ?>: <span style="color: #119a0f;">&#8377; <?php if (isset($_GET['accid'])) { echo $fthacc->accamount; } ?></span></strong></span>
                  <span style="float: right;">
                    <form name='search' method='get'>
                      <input type='text' name='accnum' placeholder='Account Number' autocomplete='off' style="width:105px;" required>
                      <input type='hidden' name='accid' value='<?php echo $_GET["accid"]; ?>'>
                      <input type='submit' value='Search' class="btn btn-success btn-xs">
                    </form>
                  </span>
                  <?php if(isset($_GET['accnum']))  { // Show Only if Search Action Performed ?>
                  <span style="float:right; padding-right:10px;">
                    <button onClick='javascript:location.href="mngpayoverview.php?accid=<?php echo $_GET['accid']; ?>"' class="btn btn-primary btn-xs">Refresh</button>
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
                          <th>PR No.</th>
                          <th>Account No.</th>
                          <th>Payee Name</th>
                          <th>Transaction Type</th>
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
      $query = mysqli_query($con, "SELECT COUNT(*) AS `num` FROM `fin_banking_imports` WHERE `status`='1' AND `bnkaccid`='$accid'");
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
    
      $next = $showing_limit + 1;               // Next page is page + 1
    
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
    
    if(isset($_GET['accnum'])) // For Search
    {
      $accnum = mysqli_real_escape_string($con,$_GET['accnum']); // Prevent SQL-Injection
      $result = mysqli_query($con,"SELECT * FROM `fin_banking_imports` WHERE (`account_num` LIKE '%$accnum%') AND `status`='1' AND `bnkaccid`='$accid' ORDER BY `created_on` ASC");
    }
    else // For Normal
    {
      $result = mysqli_query($con,"SELECT * FROM `fin_banking_imports` WHERE `status`='1' AND `bnkaccid`='$accid' ORDER BY `id` ASC limit $start,$limit");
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
                    <td><?php echo $fetch->pr_num; ?></td>
                    <td><?php echo $fetch->account_num; ?></td>
                    <td><?php echo $fetch->payee_name; ?></td>
                    <td><?php echo $fetch->transac_type; ?></td>
                    <td>
                      <?php 
                        if ($fetch->transac_type == "Credit") {
                          echo "&#8377; ".$fetch->transac_amt;
                        }
                      ?>
                    </td>
                    <td>
                      <?php 
                        if ($fetch->transac_type == "Debit") {
                          echo "&#8377; ".$fetch->transac_amt;
                        }
                      ?>
                    </td>
                    <td>&#8377; <?php echo $fetch->running_amt; ?></td>
                    <td nowrap>
                    <?php // if ($fetch->payee_type == '') { ?>
                    <?php
                      $chckqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `unique_code`='$fetch->unique_code' AND `status`='1'");
                      $fthpay = mysqli_fetch_object($chckqr);
                      if (mysqli_num_rows($chckqr) == 0) {
                    ?>
                      <a href="vwpaydetails.php?bimpid=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                      <button type="button" name='assigns' id='assigns' class='btn btn-danger btn-xs' onclick='window.open("addpayentry.php?bimpid=<?php echo $fetch->id; ?>", "_blank", "width=600, height=500");'><strong>Assign</strong></button>

                    <?php } else { ?>

                      <a href="vwpaydetails.php?bimpid=<?php echo $fetch->id; ?>&peid=<?php echo $fthpay->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                      <button type="button" name='assignd' id='assignd' class='btn btn-success btn-xs' onclick='window.open("addpayentry.php?bimpid=<?php echo $fetch->id; ?>&peid=<?php echo $fthpay->id; ?>", "_blank", "width=600, height=500");'><strong>Assigned</strong></button>
                    <?php } ?>
                    <?php // } ?>
                    </td>
                  </tr>
  <?php $i++; } ?>
  <?php // Error Message For Record Not Found.
    if(isset($Error_message))
    {
      echo "<tr align='center'><td colspan='10'> $Error_message </td></tr>";
    }
  ?>
                  </tbody>
                </table>
  <?php 
  //Displaying Pagination. 
    if(!isset($_GET['accnum']))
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
