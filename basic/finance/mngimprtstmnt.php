<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Manage Import Statements : Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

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

    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">
    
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
      $(document).ready(function() {
        $('#bnkaccs').DataTable({
          pagingType: "full_numbers",
          stateSave: true
        }); 
      });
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
          <div class="col-lg-12">
            <h4 class="page-header">Statement Imports</h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading">
                <div class="row">
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <!-- <span>
                      <button onClick='javascript:location.href="addbankacc.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD BANK ACCOUNT</button>
                    </span> -->
                    <span>
                      <a href="importbnk_statement.php" class="btn btn-success btn-xs"><strong>IMPORT BANK STATEMENT</strong></a>
                    </span>
                  </div>
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <span style="float: right;">
                      <a href="mngbankacc.php" class="btn btn-danger btn-xs">Bank Accounts</a>
                      <button class="btn btn-secondary active"><span style="font-weight: bolder; font-size: 13px;">Import Statements</span></button>
                    </span>
                  </div>
                </div>
              </div>

              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                  <table class="table table-striped table-bordered" id="bnkaccs">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Statement Upload Date</th>
                        <th>Organisation</th>
                        <th>Bank Account Name</th>
                        <th>Uploaded By</th>
                        <th>Approval Status</th>
                        <th>Operations</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                        $result = mysqli_query($con,"SELECT x.*, y.organisation, z.accnm, a.fullname FROM `fin_statement_preview` x, `prj_organisation` y, `fin_bankaccount` z, `mstr_emp` a WHERE x.`orgnstn_id`=y.`id` AND x.`bnkacc_id`=z.`id` AND x.`upload_by`=a.`id` AND x.`status`='1' ORDER BY x.`id` DESC");
                        $i=1;
                        while($fetch=mysqli_fetch_object($result))
                        {
                      ?>
                      <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetch->upload_dt; ?></td>
                        <!-- <td><strong><a href="mngpayoverview.php?accid=<?php // echo $fetch->id; ?>"><?php // echo $fetch->accnm; ?></a></strong></td> -->
                      <?php 
                        // $bnkid = $fetch->bnkname;
                        // $bnkqr = mysqli_query($con, "SELECT x.*, y.organisation FROM `fin_bank` x, `prj_organisation` y WHERE x.`orgname`=y.`id` AND x.`id`='$bnkid'");
                        // $fthbnk = mysqli_fetch_object($bnkqr);
                      ?>
                        <!-- <td><?php // echo $fthbnk->bnkname."<br><strong><small>&#8594; ".$fthbnk->branch."</small></strong>"; ?></td> -->
                        <td><?php echo $fetch->organisation; ?></td>
                        <td><?php echo $fetch->accnm; ?></td>
                        <td><?php echo $fetch->fullname; ?></td>
                        <td>
                          <?php 
                            if ($fetch->is_approved == 0) {
                              echo "<span style='font-weight: bold; color: #0ebaa2;'>Not Reviewed</span>";
                            }
                            else if ($fetch->is_approved == 1) {
                              echo "<span style='font-weight: bold; color: green;'>Approved</span>";
                            }
                            else {
                              echo "<span style='font-weight: bold; color: red;'>Rejected</span>";
                            }
                          ?>
                        </td>
                        <td nowrap>
                          <!-- <a href="addbankacc.php?id=<?php // echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
                          <a href="vwstatement.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b><?php if (($fetch->is_approved == 0) && ($fetch->upload_by != $_SESSION['ERP_SESS_ID'])) { echo "Review"; } else { echo "View"; } ?></b></a>
                        </td>
                      </tr>
<?php $i++; } ?>
                    </tbody>
                  </table>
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
