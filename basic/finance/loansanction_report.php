<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>
<?php 
include "dbFunctions.php";
$db = new Dbfunctions($con);
$orgres=$db->getRecordsfromDatabase("id,organisation","prj_organisation","id>0","","");
?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Manage Limit Sanction : Suryam Group</title>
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
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <!-- // -->
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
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
           $('#allLoans').DataTable( {
               dom: 'lBfrtip',
               scrollY: 400,
               scrollX: true,
               buttons: [
              {extend: 'copy'},
              {extend: 'csv'},
              {extend: 'excel'},
              {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
              {extend: 'print',
                  customize: function(win) {
                      $(win.document.body).addClass('white-bg');
                      $(win.document.body).css('font-size', '10px');
                      $(win.document.body).find('table')
                              .addClass('compact')
                              .css('font-size', 'inherit');
          }
            }
        ]
           } );
       } );
          $(document).ready(function() {
          $('#pendingLoans').DataTable({
            });
          });
          $(document).ready(function() {
        $('#recheckLoans').DataTable({
            });
          });
          $(document).ready(function() {
        $('#liveLoans').DataTable({
            });
          });
          $(document).ready(function() {
        $('#closedLoans').DataTable({
            });
          });

      </script>
      <script>
            function gettype(){
              var attributeValue=  document.getElementById("allsel").getAttribute("href");
              if(attributeValue == "#all"){
                $("#type").val(attributeValue);
                $("#type2").val(attributeValue);
              }
            
            }
            function gettype2(){
              var attributeValue=  document.getElementById("pendingsel").getAttribute("href");
              if(attributeValue == "#pending"){
                $("#type").val(attributeValue);
                $("#type2").val(attributeValue);
              }
            }
            function gettype3(){
              var attributeValue=  document.getElementById("rechecksel").getAttribute("href");
              if(attributeValue == "#recheck"){
                $("#type").val(attributeValue);
                $("#type2").val(attributeValue);
              }
            }
            function gettype4(){
              var attributeValue=  document.getElementById("livesel").getAttribute("href");
              if(attributeValue == "#live"){
                $("#type").val(attributeValue);
                $("#type2").val(attributeValue);
              }
            }
            function gettype5(){
              var attributeValue=  document.getElementById("closedsel").getAttribute("href");
              if(attributeValue == "#closed"){
                $("#type").val(attributeValue);
                $("#type2").val(attributeValue);
              }
            }

      </script>

       <script>
         $(function () {
          $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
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
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <?php
                if (isset($_GET['accid'])) {
                $accid = $_GET['accid'];
                $accqr = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `id`='$accid'");
                $fthacc = mysqli_fetch_object($accqr);
                }
                ?>
                <h4 class="page-header mark  alert-success p-3"><span style="color: #6b1010;"><?php if (isset($_GET['accid'])) { echo $fthacc->accnm; } ?></span> Limit Sanction</h4>
              </div>
              <div class="col-lg-12 col-md-12 col-xs-12 col-sm-12">
                      <div class="col-lg-10">
                        <form name='search' method='get'>
                            <div class="form-group col-xs-12 col-sm-6 col-lg-4">
                             <label for="pid"><b>Organisation</b></label>
                                  <select name="srch_org_id" id="srch_org_id" class="form-control ">
                                  <option value="">--Select Organisation--</option>
                                  <?php
                                 $pq = "SELECT id,organisation FROM prj_organisation"; 
                                 $pfq=mysqli_query($con,$pq); 
                                 
                                 while ($pgq = mysqli_fetch_object($pfq))
                                         { 
                                     $selected = ( $pgq->id==$_GET['srch_org_id'] ? ' selected' : '' );
                                     echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->organisation.'</option>';
                                     // echo '<option value="'. $pgq->id . '">' . $pgq->organisation .'</option>';
                                         }
                                 ?>
                              </select>
                            </div>
                          <div class="col-xs-12 col-sm-6 col-lg-3">
                          <div class="form-group">
                            <label for="pid"><b>From Date</b></label>
                            <div class='input-group date' id='datetimepicker1'>
                                       <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                                       <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            </div>
                          </div>
                          </div>
                          <div class="col-xs-12 col-sm-6 col-lg-3">
                          <div class="form-group">
                          <label for="pid"><b>To Date</b></label>
                            <div class='input-group date' id='datetimepicker2'>
                              <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                              <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            </div>
                          </div>
                          </div>
                          <div class="col-xs-12 col-sm-6 col-lg-1">
                          <input type="submit" id="srcbtn" value="Search" class="btn btn-success" style="margin-top: 20px;">
                          </div>
                          <div class="col-xs-12 col-sm-6 col-lg-1">
                            <a href="loansanction_report.php" type="button" class="btn btn-info" style="margin-top: 20px;"><span class = "glyphicon glyphicon-refresh"><span></a>
                          </div>
                        </form>
                      </div>
    
                    </div>
              <!-- /.col-lg-12 -->
            </div>
            <div class="row">
            <!-- Body Starts Here -->
            

                <div class="panel panel-default">
                  <div class="panel-heading" style="height: 40px;">
                  <?php 
                        if(isset($_GET['srch_org_id'])){ 
                            $emid = $_GET['srch_org_id'];
                            $date_1 = $_GET['date1'];
                            $date_2 = $_GET['date2'];
                            
                    ?>  

                        <form method="post" class="form-inline" action="loan_sanction_pdfdownload.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                            <input type="hidden" id="type" value="#all" name="type">
                            <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                        </form>
                        <form method="post" class="form-inline" action="loan_sanction_excelexport.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                            <input type="hidden" id="type2" value="#all" name="type2">
                            <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                        </form>
                    <?php } ?>  
                
              </div>
              

                <!-- /.panel-heading -->
                  <div class="panel-body">
                  <!-- Approvals -->
                  <?php if(isset($msge)) { echo "<b><p style=color:#05b832;>".$msge."</p></b>"; } ?>
                    <div class="panel tabbed-panel panel-success">
                      <div class="panel-heading clearfix">
                        <div class="pull-right">
                          <ul class="nav nav-tabs" style="font-weight: bold;">
                            <li class="active"><a href="#all" onclick="gettype();" id="allsel" data-toggle="tab">All</a></li>
                            <li><a href="#pending" data-toggle="tab" onclick="gettype2();" id="pendingsel">PENDING</a></li>
                            <li><a href="#recheck" data-toggle="tab" onclick="gettype3();" id="rechecksel">RECHECK</a></li>
                            <li><a href="#live" data-toggle="tab" onclick="gettype4();" id="livesel">LIVE</a></li>
                            <li><a href="#closed" data-toggle="tab" onclick="gettype5();" id="closedsel">CLOSED</a></li>
                          </ul>
                        </div>
                      </div>
                      <div class="panel-body">
                        <div class="tab-content">
                          <div class="tab-pane fade in active" id="all">
                            
                          <!------------------- Initial Assignment Table ------------------->
                          <div class="col-lg-12 col-md-12">
                            <div class="table-responsive">
                              <table class="table table-striped table-bordered" id="allLoans">
                              <input type="hidden" id="alltype" value="1">
                                <thead>
                                  <tr>
                                    <th>SL.NO.</th>
                                    <th>Sanction ID</th>
                                    <th>LETTER NO.</th>
                                    <th>FINANCIAL INST NAME</th>
                                    <th>BRANCH</th>
                                    <th>FIN INST TYPE</th>
                                    <th>ORGANISATION</th>
                                    <th>SANC AMT</th>
                                    <th>DT OF SANC</th>
                                    <th>DT OF EXP</th>
                                    <th>STATUS</th>
                                    <th>OPERATIONS</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php
                                  $srch_org_id = $_GET['srch_org_id'];
                                  //echo $srch_org_id;exit;
                                  $date1 = date("Y-m-d", strtotime($_GET['date1']));
                                  $date2 = date("Y-m-d", strtotime($_GET['date2']));

                                    if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                                      $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `id` DESC");
                                    }
                                    else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                                    {  
                                        
                                      $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE fin_loan_sanction.org_id=".$srch_org_id." ORDER BY `id` DESC");
                    
                                    }
                                    else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                                      $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2'  ORDER BY `id` DESC");
                                    }
                                    else{
                                      $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` ORDER BY `id` DESC");
                
                                    }
                                  
                                  $i=1;
                                  while($fetch=mysqli_fetch_object($result))
                                  {
                                    //print_r($fetch);exit;
                                  ?>
                                  <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->sanc_id; ?></td>
                                    <td><?php echo $fetch->letter_no; ?></td>
                                    <td>
                                      <?php
                                        if ($fetch->fin_inst_type == 'Bank') {
                                          $bnkid = $fetch->bank_nbfc_id;
                                          $bnkqr = mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$bnkid' AND `status`='1'");
                                          $fthbnk = mysqli_fetch_object($bnkqr);
                                          echo $fthbnk->bankname;
                                        } else {
                                          $nbfcid = $fetch->bank_nbfc_id;
                                          $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid' AND `status`='1'");
                                          $fthnbfc = mysqli_fetch_object($nbfcqr);
                                          echo $fthnbfc->nbfcname;
                                        }
                                      ?>
                                    </td>
                                    <td><?php echo $fetch->branch_name; ?></td>
                                    <td><?php echo $fetch->fin_inst_type; ?></td>
                                    <td>
                                        <?php
                                          $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                          $fthorg = mysqli_fetch_object($nbfcqr);
                                          echo $fthorg->organisation;
                                        ?>
                                    </td>
                                    <td><?php echo $fetch->sanc_amt; ?></td>
                                    <td><?php echo $fetch->do_sanc; ?></td>
                                    <td><?php echo $fetch->do_exp; ?></td>
                                    <td>
                                    <?php if($fetch->firstg_apv == 0 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0){
                                    echo "Waiting For Approval";
                                    } elseif ($fetch->firstg_apv == 1 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0) {
                                    echo "First Stage(Approve)";
                                    }
                                    elseif($fetch->firstg_apv == 0 && $fetch->firstg_rechk == 3 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0)
                                    {
                                    echo "First Stage(Recheck)";
                                    }
                                    elseif ($fetch->firstg_apv == 0 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 5 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0) {
                                    echo "First Stage(Cancel)";
                                    }
                                    elseif ($fetch->firstg_apv == 1 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 2 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0) {
                                    echo "Second Stage(Approve)";
                                    }
                                    elseif($fetch->firstg_apv == 0 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 4 && $fetch->scndstg_cancl == 0){
                                    echo "Second Stage(Recheck)";
                                    }
                                    elseif($fetch->firstg_apv == 1 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 6){
                                    echo "Second Stage(Cancel)";
                                    }
                                    ?>
                                    </td>
                                    <td>
                                      <a href="viewloanlimit.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                      <?php if($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 2){ ?>
                                      <a href="renewloanlimit.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Renew</b></a>
                                      <?php } ?>
                                    </td>
                                  </tr>
                                  <?php $i++; } ?>
                                </tbody>
                              </table>
                            </div>
                          </div>
                          <!------------------- Initial Assignment End ------------------->
                          </div>
                          <div class="tab-pane fade" id="pending">
                          <!------------------- Confirmation Table ------------------->
                          <div class="col-lg-12 col-md-12">
                            <div class="table-responsive">
                              <table class="table table-striped table-bordered" id="pendingLoans">
                              <input type="hidden" id="alltype" value="2">
                              <thead>
                                  <tr>
                                    <th>SL.NO.</th>
                                    <th>Sanction ID</th>
                                    <th>LETTER NO.</th>
                                    <th>FINANCIAL INST NAME</th>
                                    <th>BRANCH</th>
                                    <th>FIN INST TYPE</th>
                                    <th>ORGANISATION</th>
                                    <th>SANC AMT</th>
                                    <th>DT OF SANC</th>
                                    <th>DT OF EXP</th>
                                    <th>STATUS</th>
                                    <th>OPERATIONS</th>
                                  </tr>
                                </thead>
                                <tbody>
                                <?php 
                                if($_SESSION['ERP_SESS_ID']=='43'){
                                if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                            
                                  $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='0' AND `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' 
                                  AND fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                                }
                                else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                                {  
                                    
                                  $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='0' AND `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' 
                                  AND fin_loan_sanction.org_id=".$srch_org_id." ORDER BY `sanc_id` ASC");
                
                                }
                                else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                                  $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='0' AND `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' 
                                   AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                                }
                                else{
                                  $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='0' AND `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' ORDER BY `sanc_id` ASC");
            
                                }
                               }
                               else if ($_SESSION['ERP_SESS_ID']=='8') {
                                if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                            
                                  $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE  `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' AND fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1'
                                   AND '$date2' ORDER BY `sanc_id` ASC");
                                }
                                else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                                {  
                                  $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE  `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' AND fin_loan_sanction.org_id=".$srch_org_id."  ORDER BY `sanc_id` ASC");
                
                                }
                                else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                                  $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE  `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' AND fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1'
                                   AND '$date2' ORDER BY `sanc_id` ASC");
                                }
                                else{
                                  $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE  `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' ORDER BY `sanc_id` ASC");
            
                                }
                               }
                                  
                                // if($_SESSION['ERP_SESS_ID']=='43'){
                                //   $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='0' AND `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' ORDER BY `sanc_id` ASC");
                                // } else if ($_SESSION['ERP_SESS_ID']=='8') {
                                //   $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE  `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' ORDER BY `sanc_id` ASC");
                                // }
                                  $i=1;
                                  while($fetch=mysqli_fetch_object($result))
                                  {
                                  ?>
                                  <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->sanc_id; ?></td>
                                    <td><?php echo $fetch->letter_no; ?></td>
                                    <td>
                                      <?php
                                        if ($fetch->fin_inst_type == 'Bank') {
                                          $bnkid = $fetch->bank_nbfc_id;
                                          $bnkqr = mysqli_query($con, "SELECT `bnkname` FROM `fin_bank` WHERE `id`='$bnkid' AND `status`='1'");
                                          $fthbnk = mysqli_fetch_object($bnkqr);
                                          echo $fthbnk->bnkname;
                                        } else {
                                          $nbfcid = $fetch->bank_nbfc_id;
                                          $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid' AND `status`='1'");
                                          $fthnbfc = mysqli_fetch_object($nbfcqr);
                                          echo $fthnbfc->nbfcname;
                                        }
                                      ?>
                                    </td>
                                    <td><?php echo $fetch->branch_name; ?></td>
                                    <td><?php echo $fetch->fin_inst_type; ?></td>
                                    <td>
                                        <?php
                                          $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                          $fthorg = mysqli_fetch_object($nbfcqr);
                                          echo $fthorg->organisation;
                                        ?>
                                    </td>
                                    <td><?php echo $fetch->sanc_amt; ?></td>
                                    <td><?php echo $fetch->do_sanc; ?></td>
                                    <td><?php echo $fetch->do_exp; ?></td>
                                    <td><?php echo "Pending"; ?></td>
                                    <td>
                                      <a href="viewloanlimit.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                    </td>
                                  </tr>
                                  <?php $i++; } ?>
                                </tbody>
                              </table>
                            </div>
                          </div>
                          <!------------------- Confirmation End ------------------->
                          </div>
                          <div class="tab-pane fade" id="recheck">
                          <!------------------- Final Statement Table------------------->
                            <div class="table-responsive">
                              <table class="table table-striped table-bordered" id="recheckLoans">
                                <thead>
                                  <tr>
                                    <th>SL.NO.</th>
                                    <th>Sanction ID</th>
                                    <th>LETTER NO.</th>
                                    <th>FINANCIAL INST NAME</th>
                                    <th>BRANCH</th>
                                    <th>FIN INST TYPE</th>
                                    <th>ORGANISATION</th>
                                    <th>SANC AMT</th>
                                    <th>DT OF SANC</th>
                                    <th>DT OF EXP</th>
                                    <th>STATUS</th>
                                    <th>OPERATIONS</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php
                                  if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                        
                                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_rechk`='3' AND `scndstg_rechk`='4' AND fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                                  }
                                  else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                                  {  
                                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_rechk`='3' AND `scndstg_rechk`='4' AND fin_loan_sanction.org_id=".$srch_org_id." ORDER BY `sanc_id` ASC");  
                                
                  
                                  }
                                  else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_rechk`='3' AND `scndstg_rechk`='4' AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                                  }
                                  else{
                                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_rechk`='3' AND `scndstg_rechk`='4' ORDER BY `sanc_id` ASC");
              
                                  }

                                  
                                  $i=1;
                                  while($fetch=mysqli_fetch_object($result))
                                  {
                                  ?>
                                  <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->sanc_id; ?></td>
                                    <td><?php echo $fetch->letter_no; ?></td>
                                    <td>
                                      <?php
                                        if ($fetch->fin_inst_type == 'Bank') {
                                          $bnkid = $fetch->bank_nbfc_id;
                                          $bnkqr = mysqli_query($con, "SELECT `bnkname` FROM `fin_bank` WHERE `id`='$bnkid' AND `status`='1'");
                                          $fthbnk = mysqli_fetch_object($bnkqr);
                                          echo $fthbnk->bnkname;
                                        } else {
                                          $nbfcid = $fetch->bank_nbfc_id;
                                          $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid' AND `status`='1'");
                                          $fthnbfc = mysqli_fetch_object($nbfcqr);
                                          echo $fthnbfc->nbfcname;
                                        }
                                      ?>
                                    </td>
                                    <td><?php echo $fetch->branch_name; ?></td>
                                    <td><?php echo $fetch->fin_inst_type; ?></td>
                                    <td>
                                        <?php
                                          $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                          $fthorg = mysqli_fetch_object($nbfcqr);
                                          echo $fthorg->organisation;
                                        ?>
                                    </td>
                                    <td><?php echo $fetch->sanc_amt; ?></td>
                                    <td><?php echo $fetch->do_sanc; ?></td>
                                    <td><?php echo $fetch->do_exp; ?></td>
                                    <td><?php echo "Recheck"; ?></td>
                                    <td>
                                      <a href="viewloanlimit.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                    </td>
                                  </tr>
                                  <?php $i++; } ?>
                                </tbody>
                              </table>
                            </div>
                          <!------------------- Final Statement End ------------------->
                          </div>
                          <div class="tab-pane fade" id="live">
                          <!------------------- Final Statement Table------------------->
                            <div class="table-responsive">
                              <table class="table table-striped table-bordered" id="liveLoans">
                                <thead>
                                  <tr>
                                    <th>SL.NO.</th>
                                    <th>Sanction ID</th>
                                    <th>LETTER NO.</th>
                                    <th>FINANCIAL INST NAME</th>
                                    <th>BRANCH</th>
                                    <th>FIN INST TYPE</th>
                                    <th>ORGANISATION</th>
                                    <th>SANC AMT</th>
                                    <th>DT OF SANC</th>
                                    <th>DT OF EXP</th>
                                    <th>STATUS</th>
                                    <th>OPERATIONS</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php
                                  if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                        
            
                                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='1' AND `scndstg_apv`='2' AND fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                                  }
                                  else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                                  {  
                                    
                                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='1' AND `scndstg_apv`='2' AND fin_loan_sanction.org_id=".$srch_org_id." ORDER BY `sanc_id` ASC");
                                
                  
                                  }
                                  else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='1' AND `scndstg_apv`='2' AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                                  }
                                  else{
                                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='1' AND `scndstg_apv`='2' ORDER BY `sanc_id` ASC");
              
                                  }
                                
                                  $i=1;
                                  while($fetch=mysqli_fetch_object($result))
                                  {
                                  ?>
                                  <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->sanc_id; ?></td>
                                    <td><?php echo $fetch->letter_no; ?></td>
                                    <td>
                                      <?php
                                        if ($fetch->fin_inst_type == 'Bank') {
                                          $bnkid = $fetch->bank_nbfc_id;
                                          $bnkqr = mysqli_query($con, "SELECT `bnkname` FROM `fin_bank` WHERE `id`='$bnkid' AND `status`='1'");
                                          $fthbnk = mysqli_fetch_object($bnkqr);
                                          echo $fthbnk->bnkname;
                                        } else {
                                          $nbfcid = $fetch->bank_nbfc_id;
                                          $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid' AND `status`='1'");
                                          $fthnbfc = mysqli_fetch_object($nbfcqr);
                                          echo $fthnbfc->nbfcname;
                                        }
                                      ?>
                                    </td>
                                    <td><?php echo $fetch->branch_name; ?></td>
                                    <td><?php echo $fetch->fin_inst_type; ?></td>
                                    <td>
                                        <?php
                                          $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                          $fthorg = mysqli_fetch_object($nbfcqr);
                                          echo $fthorg->organisation;
                                        ?>
                                    </td>
                                    <td><?php echo $fetch->sanc_amt; ?></td>
                                    <td><?php echo $fetch->do_sanc; ?></td>
                                    <td><?php echo $fetch->do_exp; ?></td>
                                    <td><?php echo "Approved"; ?></td>
                                    <td>
                                      <a href="viewloanlimit.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                      <a href="renewloanlimit.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Renew</b></a>
                                    </td>
                                  </tr>
                                  <?php $i++; } ?>
                                </tbody>
                              </table>
                            </div>
                          <!------------------- Final Statement End ------------------->
                          </div>
                          <div class="tab-pane fade" id="closed">
                          <!------------------- Final Statement Table------------------->
                            <div class="table-responsive">
                              <table class="table table-striped table-bordered" id="closedLoans">
                                <thead>
                                  <tr>
                                    <th>SL.NO.</th>
                                    <th>Sanction ID</th>
                                    <th>LETTER NO.</th>
                                    <th>FINANCIAL INST NAME</th>
                                    <th>BRANCH</th>
                                    <th>FIN INST TYPE</th>
                                    <th>ORGANISATION</th>
                                    <th>SANC AMT</th>
                                    <th>DT OF SANC</th>
                                    <th>DT OF EXP</th>
                                    <th>STATUS</th>
                                    <th>OPERATIONS</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php
                                   if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                        
                                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_cancl`='5' OR `scndstg_cancl`='6' AND fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                    
                                  }
                                  else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                                  {  
                                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_cancl`='5' OR `scndstg_cancl`='6' AND fin_loan_sanction.org_id=".$srch_org_id." ORDER BY `sanc_id` ASC");
                                   }
                                  else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_cancl`='5' OR `scndstg_cancl`='6' AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                                
                                  }
                                  else{
                                    $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_cancl`='5' OR `scndstg_cancl`='6' ORDER BY `sanc_id` ASC");
              
                                  }
                                  
                                  $i=1;
                                  while($fetch=mysqli_fetch_object($result))
                                  {
                                  ?>
                                  <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->sanc_id; ?></td>
                                    <td><?php echo $fetch->letter_no; ?></td>
                                    <td>
                                      <?php
                                        if ($fetch->fin_inst_type == 'Bank') {
                                          $bnkid = $fetch->bank_nbfc_id;
                                          $bnkqr = mysqli_query($con, "SELECT `bnkname` FROM `fin_bank` WHERE `id`='$bnkid' AND `status`='1'");
                                          $fthbnk = mysqli_fetch_object($bnkqr);
                                          echo $fthbnk->bnkname;
                                        } else {
                                          $nbfcid = $fetch->bank_nbfc_id;
                                          $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid' AND `status`='1'");
                                          $fthnbfc = mysqli_fetch_object($nbfcqr);
                                          echo $fthnbfc->nbfcname;
                                        }
                                      ?>
                                    </td>
                                    <td><?php echo $fetch->branch_name; ?></td>
                                    <td><?php echo $fetch->fin_inst_type; ?></td>
                                    <td>
                                        <?php
                                          $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                          $fthorg = mysqli_fetch_object($nbfcqr);
                                          echo $fthorg->organisation;
                                        ?>
                                    </td>
                                    <td><?php echo $fetch->sanc_amt; ?></td>
                                    <td><?php echo $fetch->do_sanc; ?></td>
                                    <td><?php echo $fetch->do_exp; ?></td>
                                    <td><?php echo "Closed"; ?></td>
                                    <td>
                                      <a href="viewloanlimit.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                    </td>
                                  </tr>
                                  <?php $i++; } ?>
                                </tbody>
                              </table>
                            </div>
                          <!------------------- Final Statement End ------------------->
                          </div>
                        </div>
                      </div>
                    </div>
                  <!-- <span style="font-size: 12px; color: #d36e05;"><strong>Opening Balance of <?php // if (isset($_GET['accid'])) { echo $fthacc->accnm; } ?>: <span style="color: #119a0f;">&#8377; <?php // if (isset($_GET['accid'])) { echo $fthacc->accamount; } ?></span></strong></span> -->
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
      <script>
        function excelpdf(optn){
          if(optn==1){
            $("#excelpdfrm").attr('action', 'loan_sanction_pdfdownload.php');
            $("#excelpdfrm").submit();
          }
          else if(optn==2){
            $("#excelpdfrm").attr('action', 'loan_sanction_excelexport.php');
            $("#excelpdfrm").submit();
          }
        }
      </script>
    </body>
  </html>
