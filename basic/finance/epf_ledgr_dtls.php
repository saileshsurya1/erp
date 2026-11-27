<?php 
require_once('../auth.php');
require_once('../config.php'); 
include "dbFun.php";
$db = new Dbfun($con);
$cu_year = date('Y');
$cu_month = date('m');
$tot_days=cal_days_in_month(CAL_GREGORIAN,$cu_month,$cu_year);

// $edt_b41month=date('Y-m-d', strtotime('-30 day', strtotime($edt)));
// $cy = date('Y');
//$empid = $_SESSION['ERP_SESS_ID'];

$mainpg=$_POST['mainpg'];
$mainpgback=$_POST['mainpgback'];
if(isset($_POST['sch_month']) && $_POST['sch_month']!='' && isset($_POST['sch_year']) && $_POST['sch_year']!=''){
    $sch_month=$_POST['sch_month'];
    $sch_year=$_POST['sch_year'];
}else if($mainpgback==1){
    header("location: epf_paayable_ledgr.php");
    exit();
}else{
    if($mainpg==1){
        header("location: epf_emp_ledgr.php");
        exit();
    }else if($mainpg==2){
        header("location: epf_emplr_ledger.php");
        exit();
    }else if($mainpg==3){
        header("location: eps_emplr_ledgr.php");
        exit();
    }
}
$monyrstmt="AND c.fmonth='$sch_month' AND c.fyear='$sch_year'";

if($mainpg==1){
    $segment="EPF EMPLOYEE";
    $epfhead="Employee EPF";
    $title="Employee EPF Details";
}else if($mainpg==2){
    $segment="EPF EMPLOYER EPF";
    $epfhead="Employer EPF";
    $title="Employer EPF Details";
}else if($mainpg==3){
    $segment="EPF EMPLOYER EPS";
    $epfhead="Employer EPS";
    $title="Employer EPS Details";
}

$gstres=$db->mysqli->query("SELECT c.fyear, c.fmonth, a.mstr_id, a.emp_name, a.unique_id, a.pd AS working_days, a.created_on, b.basic, b.total_ctc, b.gross FROM hr_attendance_monthly_details a LEFT JOIN hr_employee_service_register b ON a.emp_srvc_id=b.id LEFT JOIN hr_attendance_appr_details c ON a.unique_id=c.hamd_req_id WHERE c.m_actn='1' AND a.status='1' $monyrstmt");
$gstcnt=$gstres->num_rows;
//echo"<br>gstcnt=".$gstcnt;exit();

//=========total EPF=============
    $epf_rate=$db->shownamefromidAlt("value","hr_mstr_statutory_copy","segment='$segment' AND status='1' ORDER BY id DESC LIMIT 1");
    $tot_basic=0;
    $tot_basic_payable=0;
    $tot_epf_payable=0;
    while($gstdtl=$gstres->fetch_assoc()){
        $unique_id=$gstdtl['unique_id'];
        $created_on=$gstdtl['created_on'];
        $working_days=$gstdtl['working_days'];
        $basic=$gstdtl['basic'];
        $total_ctc=$gstdtl['total_ctc'];
        $gross=$gstdtl['gross'];

        $epf_actual=$basic*$epf_rate/100;
        $epf_payable=($epf_actual/$tot_days)*$working_days;
        $tot_basic+=$basic;
        $tot_basic_payable+=($basic/$tot_days)*$working_days;
        $tot_epf_payable+=$epf_payable;
    }
    $tot_basic=number_format((float)$tot_basic, 2, '.', '');
    $tot_basic_payable=number_format((float)$tot_basic_payable, 2, '.', '');
    $tot_epf_payable=number_format((float)$tot_epf_payable, 2, '.', '');
//=========total EPF=============
$gstres->data_seek(0);


//$orgres=$db->getRecordsfromDatabase("id,organisation","prj_organisation","id>0","","");
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?=$title?> : Suryam Group</title>
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <link href="../css/timeline.css" rel="stylesheet">
      <link href="../css/startmin.css" rel="stylesheet">
      <link href="../css/morris.css" rel="stylesheet">
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css"> 

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <link rel="shortcut icon" href="images/favicon.png" />
      <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
      <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap.min.css">
      <script src="../js/jquery.min.js"></script>
      <!-- <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script> -->
      <script src="../js/bootstrap.min.js"></script>
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <script type="text/javascript" src="../calendar/datepicker.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <script src="../js/clock.js" type="text/javascript"></script>

      <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
      <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap.min.js"></script>
      <!-- date picker -->
      <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
      <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
      <!-- date picker -->
      <style type="text/css">
         td{
         font-weight: normal;
         }
         .alright{text-align: right;}
         .input-sm { padding: 5px 3px; }
         .form-group { margin-bottom: 0px; }
         #example_filter{display: none;}
         input, select { color: dimgray; }
      </style>
      <script>
         $(document).ready(function() { 
           startclock ();
         });
         if ( window.history.replaceState ) {
             window.history.replaceState( null, null, window.location.href );
         }


      </script>
   </head>
   <body>
        <?php include("../includes/loader.php"); ?>
        <div id="loader" style="display:none;"></div><div id="pageoverlay" style="display:none;"></div>
        <div id="wrapper">
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
                <?php require_once('../header.php'); // include Header Portion ?>
                <?php require_once('../menu.php');  ?>
            </nav>
            <div id="page-wrapper">
                <section class="top-sec">
                    <div class="row pt-2">
                        <div class="col-lg-10">
                            <h4 class="float-left"><b><?=$title?></b></h4>
                        </div>
                        <div class="col-lg-2"></div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 col-md-12">
                            <div class="panel panel-default">
                                <div class="panel-heading" style="padding: 5px 15px;">
                                   <form id="filterform" method="POST" action="">
                                      <div class="row">
                                         <div class="col-md-1 col-xs-6">
                                            <div class="form-group">
                                                <label for="date">Year</label>
                                                <select class="form-control input-sm" name="sch_year" id="sch_year" onchange="subform()">
                                                    <option value="2022">2022</option>
                                                    <option value="2021">2021</option>
                                                    <option value="2020">2020</option>
                                                    <option value="2019">2019</option>
                                                </select>
                                            </div>
                                         </div>
                                         <div class="col-md-1 col-xs-6">
                                            <div class="form-group">
                                               <label for="date">Month</label>
                                               <select class="form-control input-sm" name="sch_month" id="sch_month" onchange="subform()">
                                                   <option value="08" <?php if($sch_month=='08')echo'selected'; ?>>August</option>
                                                   <option value="09" <?php if($sch_month=='09')echo'selected'; ?>>September</option>
                                                   <option value="10" <?php if($sch_month=='10')echo'selected'; ?>>October</option>
                                                   <option value="11" <?php if($sch_month=='11')echo'selected'; ?>>November</option>
                                                   <option value="12" <?php if($sch_month=='12')echo'selected'; ?>>December</option>
                                               </select>
                                            </div>
                                         </div>
                                        <div class="col-md-1 col-xs-6" style="margin-top: 20px;">
                                            <div class="form-group text-center">
                                                <?php if($mainpgback==1){ ?>
                                                    <button onclick="goback(4)" class="btn btn-sm btn-danger">Back</button>
                                                <?php }else{ ?>
                                                    <button onclick="goback(<?=$mainpg?>)" class="btn btn-sm btn-danger">Back</button>
                                                <?php } ?>
                                            </div>
                                        </div>
                                        <!-- <div class="col-md-1 col-xs-6" style="margin-top: 20px;">
                                            <div class="form-group text-center">
                                                <?php if($gstcnt>0){ ?>
                                                    <input type="hidden" name="action" value="gstreg_exp2csv">
                                                    <button onclick="export2csv()" class="btn btn-sm btn-primary">Download</button>
                                                <?php } ?>
                                            </div>
                                        </div> -->
                                      </div>
                                   </form>
                                </div>                            
                                <div class="panel-body p-3" id="divtoprint2">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered " id="example">
                                            <thead>
                                                <tr class="warning">
                                                    <td colspan="3" align="right"><strong>Total</strong></td>
                                                    <td align="right"><strong><?=$tot_basic?></strong></td>
                                                    <td align="right"><strong><?=$tot_basic_payable?></strong></td>
                                                    <td align="right"><strong><?=$tot_epf_payable?></strong></td>
                                                </tr>
                                                <tr class="success">
                                                   <th>S/N</th>
                                                   <th>Name of the Employee</th>
                                                   <th>Present Days</th>
                                                   <th style="text-align: right;">Basic</th>
                                                   <th style="text-align: right;">Basic Pay</th>
                                                   <th style="text-align: right;"><?=$epfhead?> @ <?=$epf_rate?>%</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if($gstcnt>0){
                                                    $slno=0;
                                                    while($gstrec=$gstres->fetch_assoc()){
                                                        $emp_name=$gstrec['emp_name'];
                                                        $working_days=$gstrec['working_days'];
                                                        $basic=$gstrec['basic'];
                                                        $basic_payable=($basic/$tot_days)*$working_days;
                                                        $epf_actual=$basic*$epf_rate/100;
                                                        $epf_payable=($epf_actual/$tot_days)*$working_days;
                                                        $basic=number_format((float)$basic, 2, '.', '');
                                                        $basic_payable=number_format((float)$basic_payable, 2, '.', '');
                                                        $epf_payable=number_format((float)$epf_payable, 2, '.', '');
                                                       	$slno++;
                                                        ?>
                                                        <tr>
                                                            <td><?=$slno?></td>
                                                            <td><?=$emp_name?></td>
                                                            <td><?=$working_days?></td>
                                                            <td align="right"><?=$basic?></td>
                                                            <td align="right"><?=$basic_payable?></td>
                                                            <td align="right"><?=$epf_payable?></td>
                                                        </tr>
                                                    <?php }
                                                } ?>
                                            </tbody>
                                        </table>
                                          
                                    </div>
                                    <div class="row" id="pagefooter" align="right" style="padding-right: 15px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <?php require_once('../footer.php'); ?>
        </div>

        <script src="../js/metisMenu.min.js"></script>
        <script src="../js/startmin.js"></script>
   </body>
    <script type="text/javascript">
        /*$(document).ready(function() {
            $('#example').DataTable();
            $("#example_paginate").detach().appendTo('#pagefooter');

            $( ".dtt" ).datepicker({
                dateFormat:"yy-mm-dd",
                maxDate: 0,
                changeMonth: true,
                changeYear: true,
                onSelect: function(dateText) {
                    subform();

                }
            });

            function paginateScroll() {
                $('html, body').animate({
                    scrollTop: $(".dataTables_wrapper").offset().top
                }, 100);
                //console.log('pagination button clicked'); //remove after test
                $(".paginate_button").unbind('click', paginateScroll);
                $(".paginate_button").bind('click', paginateScroll);
            }
            paginateScroll();
        });*/

        function subform(){
            $("#loader").show();//loader
            $("#pageoverlay").show();//loader
            $("#filterform").attr('action', 'epf_emp_ledgr_dtls.php');
            $("#filterform").submit();
        }

        function goback(mainpg){
            var mainpgurl="";
            if(mainpg==1)mainpgurl="epf_emp_ledgr.php";
            else if(mainpg==2)mainpgurl="epf_emplr_ledger.php";
            else if(mainpg==3)mainpgurl="eps_emplr_ledgr.php";
            else if(mainpg==4)mainpgurl="epf_payable_ledgr.php";

            $("#loader").show();//loader
            $("#pageoverlay").show();//loader
            $("#filterform").attr('action', mainpgurl);
            $("#filterform").submit();
        }

        function export2csv(){
            $("#filterform").attr('action', 'exptocsv.php');
            $("#filterform").submit();
        }
    </script>
</html>