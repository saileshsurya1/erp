<?php 
   require_once('../auth.php');
   require_once('../config.php'); 
   include "dbFun.php";
   $db = new Dbfun($con);
   //======================================================================================
   # Module Name: Budget Module
   # About Page: This page is used by management team and employee for viewing details of Budget.
   # Creation By: Trupti
   # Creation Date: 2023-05-31
   # Database Tables: budget_target_inputter, budget_target_bsnsdetail
   //======================================================================================

    if(isset($_GET['uniq_id'])){
       $bsns_uniq_id=$_GET['uniq_id'];
       $result = mysqli_query($con, "SELECT * FROM budget_target_inputter WHERE budget_unique_id='".$bsns_uniq_id."' ");
       if($result->num_rows > 0){
          while ($row = $result->fetch_assoc()){        
             $year=$row['year'];
             $zone_id = $row['zone_id'];
             $bu_id = $row['bsns_unit_id'];
             $sub_bu_id = $row['sub_bsns_unit_id'];
             $collec_target = $row['collection_target'];
             $bill_PI_target = $row['billing_PI_target'];
             $expns_head_id = $row['expns_head_id'];
             $subexpns_head_id = $row['subexpns_head_id'];
             $subsubexpns_head_id = $row['subsubexpns_head_id'];
             $paysent_cat = $row['paysent_cat'];
             $respons_office = $row['responsible_office'];
             $owner_id = $row['owner_name'];
             $owner_dept = $row['owner_dept'];
             $first_lvl_supp = $row['first_lvl_supp'];
             $secnd_lvl_supp = $row['secnd_lvl_supp'];
             $tot_budget_amount = $row['tot_budget_amount'];
             $created_by = $row['created_by'];
          }
       }
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Achievement : Suryam Group</title>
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

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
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
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>          
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <link rel="shortcut icon" href="images/favicon.png" />
     
      <!-- Calendar -->
      <script type="text/javascript" src="../calendar/datepicker.js"></script>
      <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
      <!-- //Calendar -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->

      <style type="text/css">
         .form-control { padding: 5px 5px; }
      </style>
    
      <script>
         $(document).ready(function() { 
           startclock ();
         });         
      </script>
      <script>
         if ( window.history.replaceState ) {
               window.history.replaceState( null, null, window.location.href );
           }
      </script>
      
    </head>
    <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php');  ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
                <div class="row pt-2">
                    <div class="col-lg-10">
                    </div>
                </div>
                <div class="row" >
                    <span style="float:right;">
                        <a class="btn btn-warning btn-xs" href="budget_target_list.php"style="font-weight: bold;">Back </a>
                    </span>
                    <legend><h3 ><b>Business Target Dtls:-</b></h3></legend>
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="col-lg-12">
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="tarno">year:</label>
                                     <?php echo $year; ?>
                                  </div>
                               </div>
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="empname">Zone Name:</label>
                                     <?= $db->shownamefromidAlt("name", "target_mstr_zone", "id=$zone_id") ?>
                                  </div>
                               </div>
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="office name">BU Name:</label>
                                     <?= $db->shownamefromidAlt("name", "target_mstr_businessunit", "id=$bu_id") ?>
                                  </div>
                               </div>
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="designation">Sub BU Name:</label>
                                     <?= $db->shownamefromidAlt("name", "target_mstr_subbusinessunit", "id=$sub_bu_id") ?>
                                  </div>
                               </div>
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="position">Collection Target:</label>
                                     <?php echo $collec_target; ?>
                                  </div>
                               </div>
                            
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="grade:">Billing PI Target: </label>
                                     <?php echo $bill_PI_target; ?>
                                  </div>
                               </div>
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="cost_category">Expense Head: </label>
                                     <?= $db->shownamefromidAlt("name", "target_mstr_expenseshead", "id=$expns_head_id") ?>
                                  </div>
                               </div>
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="cost_center">Sub Expenses Head: </label>
                                     <?= $db->shownamefromidAlt("name", "target_mstr_subexpense", "id=$subexpns_head_id") ?>
                                  </div>
                               </div>
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="function">Sub Sub Expenses Head: </label>
                                     <?= $db->shownamefromidAlt("name", "target_mstr_subsubhead", "id=$subsubexpns_head_id") ?>
                                  </div>
                               </div>
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="Dept.">Pay Sent Category: </label>
                                     <?= $db->shownamefromidAlt("name", "target_mstr_paysentcategory", "id=$paysent_cat") ?>
                                  </div>
                               </div>
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="vertical">Responsible Office: </label>
                                     <?php echo $respons_office; ?>
                                  </div>
                               </div>
                            
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="bu">Owner Name: </label>
                                     <?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$owner_id") ?>
                                  </div>
                               </div>
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="skill">Owner Dept: </label>
                                     <?= $db->shownamefromidAlt("dept_name", "hr_department", "id=$owner_dept") ?> 
                                  </div>
                               </div>
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="work_shift">1st Level Sup.: </label>
                                     <?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$first_lvl_supp") ?>
                                  </div>
                               </div>
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="shift st time">2nd Level Sup.: </label>
                                     <?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$secnd_lvl_supp") ?>
                                  </div>
                               </div>
                            
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="Shift end Time">Total Budget: </label>
                                     <?php echo $tot_budget_amount; ?>
                                  </div>
                               </div>
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="financial r">Created By: </label>
                                     <?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by") ?>
                                  </div>
                               </div>
                            </div>
                        </div>
                    </div>
                </div>

                <legend><h3 ><b>Business Target Deapartment Dtls:-</b></h3></legend>
                <div class="row">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead>
                                <tr>
                                    <th>Department</th>
                                    <th>Business Owner Name</th>
                                    <th>1st Level Supp</th>
                                    <th>2nd Level Supp</th>
                                    <th>Amount</th>
                                    <th>Jan</th>
                                    <th>Feb</th>
                                    <th>March</th>
                                    <th>April</th>
                                    <th>May</th>
                                    <th>June</th>
                                    <th>July</th>
                                    <th>Aug</th>
                                    <th>Sep</th>
                                    <th>Oct</th>
                                    <th>Nov</th>
                                    <th>Dec</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $bsns_budget_array = $db->getRecordsfromDatabase("*","budget_target_bsnsdetail","budget_unique_id=$bsns_uniq_id","id ASC",'');
                                foreach($bsns_budget_array as $key => $bsns_budget){
                                    $dept_id = $bsns_budget['dept_name'];
                                    $owner_id = $bsns_budget['dept_owner_name'];
                                    $fst_lvl_sup = $bsns_budget['first_level_supervisor'];
                                    $sec_lvl_supp = $bsns_budget['sec_level_supervisor'];
                                ?>
                                    <tr>
                                        <td><?= $db->shownamefromidAlt("dept_name", "hr_department", "id=$dept_id") ?></td>
                                        <td><?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$owner_id") ?></td>
                                        <td><?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$fst_lvl_sup") ?></td>
                                        <td><?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$sec_lvl_supp") ?></td>
                                        <td><?= $bsns_budget['amount'] ?></td>
                                        <td><?php echo $bsns_budget['jan']; ?></td>
                                        <td><?php echo $bsns_budget['feb'];  ?></td>
                                        <td><?php echo $bsns_budget['march'];  ?></td>
                                        <td><?php echo $bsns_budget['april'];  ?>
                                        <td><?php echo $bsns_budget['may']; ?></td>
                                        <td><?php echo $bsns_budget['june'];  ?></td>
                                        <td><?php echo $bsns_budget['july'];  ?></td>
                                        <td><?php echo $bsns_budget['august'];  ?></td>
                                        <td><?php echo $bsns_budget['september']; ?></td>
                                        <td><?php echo $bsns_budget['october'];  ?></td>
                                        <td><?php echo $bsns_budget['november'];  ?></td>
                                        <td><?php echo $bsns_budget['december'];  ?></td>
                                    </tr>
                                <?php } 

                                $month_budget_array = $db->getRecordsfromDatabase("*","budget_target_month","budget_unique_id=$bsns_uniq_id","id ASC",'');
                                foreach($month_budget_array as $key => $month_budget){
                                    ?>
                                    <tr>
                                       <td colspan="4"><b>Business Target Month Total</b></td>
                                       <td><?php echo $month_budget['tot_budget_month']; ?></td>
                                        <td><?php echo $month_budget['jan']; ?></td>
                                        <td><?php echo $month_budget['feb'];  ?></td>
                                        <td><?php echo $month_budget['march'];  ?></td>
                                        <td><?php echo $month_budget['april'];  ?>
                                        <td><?php echo $month_budget['may']; ?></td>
                                        <td><?php echo $month_budget['june'];  ?></td>
                                        <td><?php echo $month_budget['july'];  ?></td>
                                        <td><?php echo $month_budget['aug'];  ?></td>
                                        <td><?php echo $month_budget['sep']; ?></td>
                                        <td><?php echo $month_budget['oct'];  ?></td>
                                        <td><?php echo $month_budget['nov'];  ?></td>
                                        <td><?php echo $month_budget['december'];  ?></td>
                                    </tr>
                                    <?php 
                                } ?>
                            </tbody>
                        </table>
                    </div>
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
