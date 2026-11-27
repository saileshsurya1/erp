<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Manage Bank Accounts : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
         <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">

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
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h4 class="page-header alert-success p-3 mb-2">Account Wise Payment Entry</h4><!-- D -->
                  </div>
               </div>
               <div class="row">
                  <!-- Body Starts Here -->
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default tabbed-panel">
                          <div class="clearfix panel-heading">
                              <div class="panel-title pull-left">
                                 <button onClick='javascript:location.href="addbankacc.php"' class="btn btn-success fw-bolder">ADD BANK ACCOUNT</button>
                              </div>
                              <div class="pull-right pt-1">
                                <button class="btn btn-secondary active fw-bolder">Bank Accounts</button>
                                 <a href="mngimprtstmnt.php" class="btn btn-danger">Import Statements</a>
                              </div>
                           </div>

                        <!-- /.panel-heading -->
                        <div class="panel-body ppanel">
                           <div class="table-responsive p-1">
                              <table class="table table-striped table-bordered" id="bnkaccs">
                                 <thead>
                                    <tr class="bg-dark">
                                       <th>#</th>
                                       <th>Account Name</th>
                                       <th>Bank & Branch</th>
                                       <th>Account Number</th>
                                       <th>Running Amount</th>
                                       <th>Organisation Name</th>
                                       <th>Created By</th>
                                       <th>Created On</th>
                                       <th>Operations</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       $result = mysqli_query($con,"SELECT x.*, y.fullname FROM `fin_bankaccount` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' ORDER BY x.`accnm` ASC");
                                       $i=1;
                                       while($fetch=mysqli_fetch_object($result))
                                       {
                                    ?>
                                    <tr>
                                       <td><?php echo $i; ?></td>
                                       <td><strong><a href="mngpayoverview.php?accid=<?php echo $fetch->id; ?>"><?php echo $fetch->accnm; ?></a></strong></td>
                                       <?php 
                                          $bnkid = $fetch->bnkname;
                                          
                                          //acc_type=='1'(bank) and acc_type=='2'(working capital)
                                          if ($fetch->acc_type=='1') 
                                          {
                                            $bnkqr = mysqli_query($con, "SELECT x.*, y.organisation FROM `fin_bank` x, `prj_organisation` y WHERE x.`orgname`=y.`id` AND x.`id`='$bnkid'");
                                            $fthbnk = mysqli_fetch_object($bnkqr);
                                          
                                            $bankname=$fthbnk->bnkname;
                                            $branch_name=$fthbnk->branch;
                                            $accntnum=$fthbnk->accnum;
                                            $orgns=$fthbnk->organisation;
                                          }
                                          
                                          if ($fetch->acc_type=='2') 
                                          {
                                            $working_cap = mysqli_query($con, "SELECT x.*, y.organisation FROM `fin_work_capital` x, `prj_organisation` y WHERE x.`org_id`=y.`id` AND x.`id`='$bnkid'");
                                            $res_workig = mysqli_fetch_object($working_cap);
                                          
                                            $bankname=$res_workig->alies_name;
                                            $branch_name=$res_workig->bnkloc;
                                            $accntnum=$res_workig->bnkaccno;
                                            $orgns=$res_workig->organisation;
                                          }
                                          
                                          ?>
                                       <td><?php echo $bankname."<br><strong><small>&#8594; ".$branch_name."</small></strong>"; ?></td>
                                       <td><?php echo $accntnum; ?></td>
                                       <td>&#8377; <?php echo $fetch->accamount; ?></td>
                                       <td><?php echo $orgns; ?></td>
                                       <td><?php echo $fetch->fullname; ?></td>
                                       <td><?php echo $fetch->created_on; ?></td>
                                       <td nowrap>
                                          <a href="addbankacc.php?id=<?php echo $fetch->id; ?>&bank_id=<?php echo $bnkid; ?>" class="btn btn-warning btn-xs text-decoration-none"><b>Edit</b></a>
                                          <a href="vwbankacc.php?id=<?php echo $fetch->id; ?>&bank_id=<?php echo $bnkid; ?>" class="btn btn-primary btn-xs text-decoration-none"><b>View</b></a>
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
            </section>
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