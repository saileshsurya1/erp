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

    if(isset($_GET['budg_uniq_id'])){
       $bsns_uniq_id=$_GET['budg_uniq_id'];
       $achv_uniq_id=$_GET['achv_uniq_id'];

       $target_result = mysqli_query($con, "SELECT * FROM budget_target_inputter WHERE budget_unique_id='".$bsns_uniq_id."' ");
       if($target_result->num_rows > 0){
          while ($row_target = $target_result->fetch_assoc()){        
             $year=$row_target['year'];
             $zone_id = $row_target['zone_id'];
             $bu_id = $row_target['bsns_unit_id'];
             $sub_bu_id = $row_target['sub_bsns_unit_id'];
             $collec_target = $row_target['collection_target'];
             $bill_PI_target = $row_target['billing_PI_target'];
             $expns_head_id = $row_target['expns_head_id'];
             $subexpns_head_id = $row_target['subexpns_head_id'];
             $subsubexpns_head_id = $row_target['subsubexpns_head_id'];
             $paysent_cat = $row_target['paysent_cat'];
             $respons_office = $row_target['responsible_office'];
             $owner_id = $row_target['owner_name'];
             $owner_dept = $row_target['owner_dept'];
             $first_lvl_supp = $row_target['first_lvl_supp'];
             $secnd_lvl_supp = $row_target['secnd_lvl_supp'];
             $tot_budget_amount = $row_target['tot_budget_amount'];
             $created_by = $row_target['created_by'];
          }
       }

        $achv_result = mysqli_query($con, "SELECT * FROM budget_achieve_inputter WHERE budget_unique_id='".$bsns_uniq_id."' AND achv_uniq_id='".$achv_uniq_id."' ");
        if($achv_result->num_rows > 0){
            while ($row_achv = $achv_result->fetch_assoc()){        
                $year=$row_achv['select_year'];
                $Collec_Achiev = $row_achv['collec_achiev'];
                $bill_PI_achiev = $row_achv['bill_PI_achiev'];
                $jan_tot_achv = $row_achv['jan_tot_achv'];
                $feb_tot_achv = $row_achv['feb_tot_achv'];
                $march_tot_achv = $row_achv['march_tot_achv'];
                $april_tot_achv = $row_achv['april_tot_achv'];
                $may_tot_achv = $row_achv['may_tot_achv'];
                $june_tot_achv = $row_achv['june_tot_achv'];
                $july_tot_achv = $row_achv['july_tot_achv'];
                $aug_tot_achv = $row_achv['aug_tot_achv'];
                $sep_tot_achv = $row_achv['sep_tot_achv'];
                $oct_tot_achv = $row_achv['oct_tot_achv'];
                $nov_tot_achv = $row_achv['nov_tot_achv'];
                $dec_tot_achv = $row_achv['dec_tot_achv'];
                $tot_achv_months = $row_achv['tot_achv_months'];
                $achv_created_by = $row_achv['created_by'];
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

                <div class="row" >
                    <legend><h3 ><b>Achieve Dtls:-</b></h3></legend>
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
                                     <label for="empname">Collection Achievement:</label>
                                     <?= $Collec_Achiev ?>
                                  </div>
                               </div>
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="office name">Billing PI Achievement (Work):</label>
                                     <?= $bill_PI_achiev ?>
                                  </div>
                               </div>
    
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="Shift end Time">Total Achievement: </label>
                                     <?php echo $tot_achv_months; ?>
                                  </div>
                               </div>
                               <div class="col-lg-3">
                                  <div class="form-group">
                                     <label for="financial r">Created By: </label>
                                     <?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$achv_created_by") ?>
                                  </div>
                               </div>
                            </div>
                            <div class="col-lg-12">
                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr>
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
                                        <td><?php echo $jan_tot_achv; ?></td>
                                        <td><?php echo $feb_tot_achv;  ?></td>
                                        <td><?php echo $march_tot_achv;  ?></td>
                                        <td><?php echo $april_tot_achv;  ?>
                                        <td><?php echo $may_tot_achv; ?></td>
                                        <td><?php echo $june_tot_achv;  ?></td>
                                        <td><?php echo $july_tot_achv;  ?></td>
                                        <td><?php echo $aug_tot_achv;  ?></td>
                                        <td><?php echo $sep_tot_achv; ?></td>
                                        <td><?php echo $oct_tot_achv;  ?></td>
                                        <td><?php echo $nov_tot_achv;  ?></td>
                                        <td><?php echo $dec_tot_achv;  ?></td>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <legend><h3 ><b>Business Achieve Dtls:-</b></h3></legend>
                <div class="row">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead>
                                <tr>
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
                                $bsns_achvdtl_array = $db->getRecordsfromDatabase("*","budget_achieve_detls","budget_unique_id=$bsns_uniq_id AND achv_uniq_id='$achv_uniq_id'","id ASC",'');
                                foreach($bsns_achvdtl_array as $key => $bsns_achvdtl){
                                ?>
                                    <tr>
                                        <td><?php echo $bsns_achvdtl['jan_achv']; ?></td>
                                        <td><?php echo $bsns_achvdtl['feb_achv'];  ?></td>
                                        <td><?php echo $bsns_achvdtl['march_achv'];  ?></td>
                                        <td><?php echo $bsns_achvdtl['apr_achv'];  ?>
                                        <td><?php echo $bsns_achvdtl['may_achv']; ?></td>
                                        <td><?php echo $bsns_achvdtl['june_achv'];  ?></td>
                                        <td><?php echo $bsns_achvdtl['july_achv'];  ?></td>
                                        <td><?php echo $bsns_achvdtl['aug_achv'];  ?></td>
                                        <td><?php echo $bsns_achvdtl['sep_achv']; ?></td>
                                        <td><?php echo $bsns_achvdtl['oct_achv'];  ?></td>
                                        <td><?php echo $bsns_achvdtl['nov_achv'];  ?></td>
                                        <td><?php echo $bsns_achvdtl['dec_achv'];  ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <legend><h3 ><b>Variance percentage:-</b></h3></legend>  
                <div class="row">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead>
                                <tr>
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
                                   <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                                <?php
                                $varnce_percnt_array = $db->getRecordsfromDatabase("*","budget_variance_percent","budget_unique_id=$bsns_uniq_id AND achv_uniq_id='$achv_uniq_id' ","id ASC",'');
                                foreach($varnce_percnt_array as $key => $varnce_percnt){
                                    ?>
                                    <tr>
                                        <td><?php echo $varnce_percnt['jan_varnce_prcnt']; ?></td>
                                        <td><?php echo $varnce_percnt['feb_varnce_prcnt'];  ?></td>
                                        <td><?php echo $varnce_percnt['march_varnce_prcnt'];  ?></td>
                                        <td><?php echo $varnce_percnt['apr_varnce_prcnt'];  ?>
                                        <td><?php echo $varnce_percnt['may_varnce_prcnt']; ?></td>
                                        <td><?php echo $varnce_percnt['june_varnce_prcnt'];  ?></td>
                                        <td><?php echo $varnce_percnt['july_varnce_prcnt'];  ?></td>
                                        <td><?php echo $varnce_percnt['aug_varnce_prcnt'];  ?></td>
                                        <td><?php echo $varnce_percnt['sep_varnce_prcnt']; ?></td>
                                        <td><?php echo $varnce_percnt['oct_varnce_prcnt'];  ?></td>
                                        <td><?php echo $varnce_percnt['nov_varnce_prcnt'];  ?></td>
                                        <td><?php echo $varnce_percnt['dec_varnce_prcnt'];  ?></td>
                                        <td><?php echo $varnce_percnt['tot_vrnce_prcnt'];  ?></td>
                                    </tr>
                                    <?php 
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <legend><h3 ><b>Variance Amount:-</b></h3></legend>  
                <div class="row">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead>
                                <tr>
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
                                   <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $varnce_amnt_array = $db->getRecordsfromDatabase("*","budget_variance_amount","budget_unique_id=$bsns_uniq_id AND achv_uniq_id='$achv_uniq_id' ","id ASC",'');
                                foreach($varnce_amnt_array as $key => $varnce_amnt){
                                    ?>
                                    <tr>
                                        <td><?php echo $varnce_amnt['jan_varnce_amnt']; ?></td>
                                        <td><?php echo $varnce_amnt['feb_varnce_amnt'];  ?></td>
                                        <td><?php echo $varnce_amnt['march_varnce_amnt'];  ?></td>
                                        <td><?php echo $varnce_amnt['apr_varnce_amnt'];  ?>
                                        <td><?php echo $varnce_amnt['may_varnce_amnt']; ?></td>
                                        <td><?php echo $varnce_amnt['june_varnce_amnt'];  ?></td>
                                        <td><?php echo $varnce_amnt['july_varnce_amnt'];  ?></td>
                                        <td><?php echo $varnce_amnt['aug_varnce_amnt'];  ?></td>
                                        <td><?php echo $varnce_amnt['sep_varnce_amnt']; ?></td>
                                        <td><?php echo $varnce_amnt['oct_varnce_amnt'];  ?></td>
                                        <td><?php echo $varnce_amnt['nov_varnce_amnt'];  ?></td>
                                        <td><?php echo $varnce_amnt['dec_varnce_amnt'];  ?></td>
                                        <td><?php echo $varnce_amnt['tot_vrnce_amnt'];  ?></td>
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
