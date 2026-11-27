<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>
<!-- 
    ::Page Nomenclature::
    # Module Name: Finance Module <All APS>
    # Page Name: allaps.php <self page name>
    # About Page: This page For All APS.     
    # Creation By: Gayatri <who created the page>
    # Creation Date: 2022-02-16 <page creation date>
    # Linked Page(s): allaps.php<pages name that link with this page>
    # Database Tables: fin_fddtls.
    #Link Master tables:mst_emp,prj_organisation.
     <tables name that link with this page>
    -->   
<?php
    $history="-1";
    ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>All APS : Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <!-- Morris Charts CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <![endif]-->
        <!-- jQuery -->
        <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <!-- <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script> -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
        <link rel="shortcut icon" href="<?php echo SITE_URL; ?>/basic/images/favicon.png" />
        <!--Clock-->
        <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <!-- Data tables-->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
        <style>
        /* Style the tab */
        .tab {
          overflow: hidden;
          border: 1px solid #0a408d;
          background-color: #0a408d;
          color: #fff;
        }

        /* Style the buttons inside the tab */
        .tab button {
            background-color: inherit;
            float: left;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 5px 16px;
            transition: 0.3s;
            font-size: 12px;
        }

        /* Change background color of buttons on hover */
        .tab button:hover {
          background-color: #ddd;
          color: #000;
        }

        /* Create an active/current tablink class */
        .tab button.active {
          background-color: #ccc;
          color: #000;
        }

        /* Style the tab content */
        .tabcontent {
          display: none;
          padding: 6px 12px;
          border: 1px solid #ccc;
          border-top: none;
        }
        </style>
        <script>
            $(document).ready(function() { 
              startclock ();
            })
        </script>
        <script>
            $(document).ready(function() {
               $('.alemd').DataTable({
                dom: 'lBfrtip',
              scrollY: 300,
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
               });
            } );
          $(document).ready(function() {
              $('.alemd1').DataTable({
              pagingType: "full_numbers",
              stateSave: true
              });
          } );
          $(document).ready(function() {
              $('.alemd2').DataTable({
              pagingType: "full_numbers",
              stateSave: true
              });
          } );
          $(document).ready(function() {
              $('.alemd3').DataTable({
              pagingType: "full_numbers",
              stateSave: true
              });
          } );
          $(document).ready(function() {
              $('.alemd4').DataTable({
              pagingType: "full_numbers",
              stateSave: true
              });
          } );
        </script>
         <script>
         $(document).ready(function() {
         $('#srch_org_id').select2();
         });
    </script>
        <script src="<?php echo SITE_URL; ?>/basic/js/emdsection.js"></script>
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
        <h4 class="page-header mark  alert-success p-3">ALL APS</h4>
        <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12">
              
                <form name='search' method='get'>
                    <div class="form-group  col-sm-12 col-lg-3">
                      <label for="pid"><b>Organisation</b></label>
                          <select name="srch_org_id" id="srch_org_id" class="form-control ">
                          <option value="">--All Organisation--</option>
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
                    
                    <!-- <div class="form-group  col-sm-12 col-lg-4">
                      <label for="pid"><b>Project</b></label>
                          <select name="prj_id" id="prj_id" class="form-control ">
                          <option value="">--Select Project--</option>
                          <?php
                          $qry3 = "SELECT id,pname FROM prj_project"; 
                          $prj2=mysqli_query($con,$qry3); 
                          
                          while ($prj = mysqli_fetch_object($prj2))
                                  { 
                              $selected = ( $prj->id==$_GET['prj_id'] ? ' selected' : '' );
                              echo '<option value="'.$prj->id.'"'.$selected.'>'.$prj->pname.'</option>';
                              // echo '<option value="'. $sup->id . '">' . $pgq->organisation .'</option>';
                                  }
                          ?>
                      </select>
                    </div> -->
                    <!-- <div class="form-group  col-sm-12 col-lg-4">
                      <label for="pid"><b>Sub Project</b></label>
                          <select name="sub_id" id="sub_id" class="form-control ">
                          <option value="">--Select Sub Project--</option>
                          <?php
                          $sub = "SELECT id,spname FROM prj_subproject"; 
                          $sub2=mysqli_query($con,$sub); 
                          
                          while ($subprj = mysqli_fetch_object($sub2))
                                  { 
                              $selected = ( $subprj->id==$_GET['sub_id'] ? ' selected' : '' );
                              echo '<option value="'.$subprj->id.'"'.$selected.'>'.$subprj->spname.'</option>';
                                  }
                          ?>
                      </select>
                    </div> -->
                  
                  <div class="form-group col-sm-12 col-lg-3">
                 
                    <label for="pid"><b>From Date</b></label>
                    <div class='input-group date' id='datepicker1'>
                    <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                          <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                  
                  </div>
                  <div class="form-group col-sm-12 col-lg-3">
                  
                  <label for="pid"><b>To Date</b></label>
                    <div class='input-group date' id='datepicker2'>
                    <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                      <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                
                  </div>
                  <!-- <div class="form-group  col-sm-12 col-lg-2">
                      <label for="pid"><b>Department</b></label>
                          <select name="dept_id" id="dept_id" class="form-control ">
                          <option value="">--Select Siupplier--</option>
                          <?php
                          $su = "SELECT id,supplier_name FROM prj_supplier"; 
                          $su2=mysqli_query($con,$su); 
                          
                          while ($sup = mysqli_fetch_object($su2))
                                  { 
                              $selected = ( $sup->id==$_GET['dept_id'] ? ' selected' : '' );
                              echo '<option value="'.$sup->id.'"'.$selected.'>'.$sup->supplier_name.'</option>';
                                  }
                          ?>
                      </select>
                    </div> -->
                  <div class="col-sm-12 col-lg-2">
                  <input type="submit" id="srcbtn" value="Search" class="btn btn-success" style="margin-top: 20px;">
                  </div>
                  <div class="col-sm-12 col-lg-1">
                    <a href="aps_processing_report.php" type="button" class="btn btn-info" style="margin-top: 20px;"><span class = "glyphicon glyphicon-refresh"><span></a>
                  </div>
                </form>
              </div>
      <!-- /.col-lg-12 -->
    </div></br>
                <span> 
                <?php if(isset($_GET['msg'])) {
                    $msg = $_GET['msg'];
                    
                    echo "<center><i style=color:#33D15B;><strong>".$msg."</strong></i></center>";
                    } ?>
                </span>
                <span><button onClick='javascript:location.href="add_aps.php"' class="btn btn-success btn-md" style="font-weight: bold;">ADD APS</button></span>
                <br><br>
                <!-- /.row -->
                <div class="row">
                    <!-- Body Starts Here -->    
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="tab">
                                <?php 
                                    $slctalld = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `status`='0'");
                                    $cntfts = mysqli_num_rows($slctalld);
                                    $slctscn = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE  `status`='1'");
                                    $cntscn = mysqli_num_rows($slctscn);
                                    $slctrechk = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `created_by`='$_SESSION[ERP_SESS_ID]' AND (`status`='8' or`status`='9')") ; 
                                    $cntrchk = mysqli_num_rows($slctrechk);
                                    $firstcancel = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `created_by`='$_SESSION[ERP_SESS_ID]' AND (`status`='6' or`status`='7')") ; 
                                    $istcancel = mysqli_num_rows($firstcancel);
                                ?>
                                <button class="tablinks" onclick="openCity(event, 'All')" id="defaultOpen">All</button>
                                <button class="tablinks" onclick="openCity(event, 'Pending')">Pending<span class="badge"><?php if($cntfts != 0 && $_SESSION['ERP_SESS_ID'] == '20'){ echo $cntfts; } elseif ($cntscn != 0 && $_SESSION['ERP_SESS_ID'] == '43') { echo $cntscn;  } ?></span></button>
                                <button class="tablinks" onclick="openCity(event, 'Approve')">Approve</button>
                                <button class="tablinks" onclick="openCity(event, 'Cancel')">Cancel<span class="badge"><?php if($istcancel != 0) { echo $istcancel; } ?></span></button>
                                <button class="tablinks" onclick="openCity(event, 'Recheck')">Recheck<span class="badge"><?php if($cntrchk != 0) { echo $cntrchk; } ?></span></button>
                            </div>
                            <?php
                                                $today = date("Y-m-d");
                                                $srch_org_id = $_GET['srch_org_id'];
                                                //echo $sup_id;exit;
                                                $date1 = date("Y-m-d", strtotime($_GET['date1']));
                                                $date2 = date("Y-m-d", strtotime($_GET['date2']));  
                                                $edt = date('Y-m-d');
                                                $bf1year=date('Y-m-d', strtotime('-1095 day', strtotime($edt)));

                                                if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                                                    $date1=$_GET['date1'];
                                                    $date2=$_GET['date2'];
                                                    $dtstmt="AND DATE(fin_apsdtls.return_dt) BETWEEN '$date1' AND '$date2'";
                                                  }
                                                   else{
                                                     $date1=$bf1year;
                                                     $date2=$edt;	
                                                     $dtstmt="AND 1=1";
                            
                                                   }
                          
                                                if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!=''){
                                                  $srch_org_id=$_GET['srch_org_id'];
                                                  $orgstmt="AND fin_apsdtls.orgnstion=".$srch_org_id."";
                                                }else $orgstmt="AND 1=1";
                            ?>
                            <!-- all listing -->
                            <div id="All" class="tabcontent">
                               <div class="panel-body">

                                    <div class="table-responsive" class="tabcontent">
                                        <table class="table table-striped alemd" style="width:100%;" border='2'>
                                            <thead>
                                                <tr style="background-color:#e0dbdb;">   
                                                    <th>#</th>
                                                    <th>APS NO.</th>
                                                    <th>Organisation</th>
                                                    <th>Tender No</th>
                                                    <th>State</th>
                                                    <th>Dept</th>
                                                    <th>Amount</th>
                                                    <th>R. Date</th>
                                                    <th>Status</th>
                                                    <th>View & Operate</th>
                                                </tr> 
                                            </thead>
                                            <tbody> 
                  <div class="panel-heading" style="height: 40px;">
                        <?php 
                                if(isset($_GET['srch_org_id'])){ 

                                    $emid = $_GET['srch_org_id'];
                                    $date_1 = $_GET['date1'];
                                    $date_2 = $_GET['date2']; 
                                    $edt = date('Y-m-d');
                                    $bf1year=date('Y-m-d', strtotime('-365 day', strtotime($edt)));
                            ?>    
                            <form method="post" class="form-inline" action="Aps_processing_pdfdownload.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                                <input type="hidden" id="type" value="#tab-primary-1" name="type">
                                <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                            </form>
                            <form method="post" class="form-inline" action="Aps_processing__excelexport.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                                <input type="hidden" id="type2" value="#tab-primary-1" name="type2">
                                <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                            </form>
                        <?php } ?>  
                    </div>
                                            <?php
                                                $today = date("Y-m-d");
                                                $srch_org_id = $_GET['srch_org_id'];
                                                //echo $sup_id;exit;
                                                $date1 = date("Y-m-d", strtotime($_GET['date1']));
                                                $date2 = date("Y-m-d", strtotime($_GET['date2']));  
                                                $edt = date('Y-m-d');
                                                $bf1year=date('Y-m-d', strtotime('-1095 day', strtotime($edt)));

                                                if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                                                    $date1=$_GET['date1'];
                                                    $date2=$_GET['date2'];
                                                    $dtstmt="AND DATE(fin_apsdtls.return_dt) BETWEEN '$date1' AND '$date2'";
                                                  }
                                                   else{
                                                     $date1=$bf1year;
                                                     $date2=$edt;	
                                                     $dtstmt="AND 1=1";
                            
                                                   }
                          
                                                if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!=''){
                                                  $srch_org_id=$_GET['srch_org_id'];
                                                  $orgstmt=" fin_apsdtls.orgnstion=".$srch_org_id."";
                                                }else $orgstmt=" 1=1";
                                                ?>
                                                <?php
                                                    $result = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE $orgstmt $dtstmt ORDER BY `id` DESC"); 
                                                    $i=1;
                                                    while($fetch=mysqli_fetch_object($result))
                                                    {?>
                                                <tr>  
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo "aps".$fetch->id; ?></td>
                                                    <td><?php 
                                                    $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                                       $ftporg= mysqli_fetch_object($orgp);
                                                    
                                                    echo $ftporg->organisation; 
                                                     ?></td>
                                                    <td><?php 
                                                    $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->aps_tender_no'");
                                                       $fted= mysqli_fetch_object($tend);
                                                    echo $fted->tndrnum; 
                                                     ?></td>
                                                     <td><?php 
                                                    $bds=$fetch->state_aps;
                                                    
                                                    $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                                    
                                                    $fetchst = mysqli_fetch_object($sqry);
                                                    
                                                    echo $fetchst->sname;
                                                    
                                                     ?></td>
                                                    <td>
                                                        <?php  
                                                        $deptid = $fetch->dept_aps;
                                                        $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                                                        $fetchst = mysqli_fetch_object($sqry);
                                                        echo $fetchst->department; 
                                                        ?>
                                                    </td>
                                                    <td><?php echo $fetch->aps_amnt; ?></td>
                                                    <td><?php if($fetch->return_dt != '0000-00-00'){echo $fetch->return_dt;}else{ echo "Not Available";} ?></td>
                                                    <td>
                                                    <?php 
                                                        if($fetch->status == 0){
                                                            echo "Waiting For Approval";
                                                        }elseif ($fetch->status == 1) {
                                                            echo "First Stage (Approve)";
                                                        }elseif ($fetch->status == 2) {
                                                            echo "Approved";
                                                        }elseif ($fetch->status == 3) {
                                                            echo "Used";
                                                        }elseif ($fetch->status == 4) {
                                                            echo "Return";
                                                        }elseif ($fetch->status == 5) {
                                                            echo "Encashed";
                                                        }elseif ($fetch->status == 6) {
                                                            echo "First Stage(Cancel)";
                                                        }elseif ($fetch->status == 7) {
                                                            echo "Second Stage(Cancel)";
                                                        }elseif ($fetch->status == 8) {
                                                            echo "First Stage (Recheck)";
                                                        }elseif($fetch->status == 9){
                                                            echo "Second Stage(Recheck)";
                                                        }elseif($fetch->status == 10){
                                                            echo "Cancelled After Approval";
                                                        }
                                                    ?>
                                                    </td>
                                                    <td>
                                                        <a href="viewaps.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                                        <?php if(($fetch->status == 0 ||  $fetch->status == 8 || $fetch->status == 9) &&  $fetch->created_by == $_SESSION['ERP_SESS_ID']){ ?>
                                                        <a href="add_aps.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>Edit</b></a>
                                                        <?php } ?> 
                                                    </td>
                                                </tr>                                     
                                                <?php  $i++;} ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- all Pending -->
                            <div id="Pending" class="tabcontent">
                               <div class="panel-body">
                                    <div class="table-responsive" class="tabcontent">
                                        <table class="table table-striped alemd1" style="width:100%;" border='2'>
                                            <thead>
                                                <tr style="background-color:#e0dbdb;">   
                                                    <th>#</th>
                                                    <th>APS NO.</th>
                                                    <th>Organisation</th>
                                                    <th>Tender No</th>
                                                    <th>State</th>
                                                    <th>Dept</th>
                                                    <th>Amount</th>
                                                    <th>R. Date</th>
                                                    <th>Status</th>
                                                    <th>View & Operate</th>
                                                </tr> 
                                            </thead>
                                            <tbody>
                                            <div class="panel-heading" style="height: 40px;">
                        <?php 
                                if(isset($_GET['srch_org_id'])){ 

                                    $emid = $_GET['srch_org_id'];
                                    $date_1 = $_GET['date1'];
                                    $date_2 = $_GET['date2']; 
                                    $edt = date('Y-m-d');
                                    $bf1year=date('Y-m-d', strtotime('-365 day', strtotime($edt)));
                            ?>    

                            <form method="post" class="form-inline" action="Aps_pending_processing_pdfdownload.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                                <input type="hidden" id="type" value="#tab-primary-1" name="type">
                                <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                            </form>
                            <form method="post" class="form-inline" action="Aps_pending_processing__excelexport.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                                <input type="hidden" id="type2" value="#tab-primary-1" name="type2">
                                <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                            </form>
                        <?php } ?>  
                    </div>                 
                                                <?php
                                                
                                                $today = date("Y-m-d");
                                                $srch_org_id = $_GET['srch_org_id'];
                                                //echo $sup_id;exit;
                                                $date1 = date("Y-m-d", strtotime($_GET['date1']));
                                                $date2 = date("Y-m-d", strtotime($_GET['date2']));  
                                                $edt = date('Y-m-d');
                                                $bf1year=date('Y-m-d', strtotime('-1095 day', strtotime($edt)));

                                                if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                                                    $date1=$_GET['date1'];
                                                    $date2=$_GET['date2'];
                                                    $dtstmt1="AND DATE(fin_apsdtls.return_dt) BETWEEN '$date1' AND '$date2'";
                                                  }
                                                   else{
                                                     $date1=$bf1year;
                                                     $date2=$edt;	
                                                     $dtstmt1="AND 1=1";
                            
                                                   }
                          
                                                if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!=''){
                                                  $srch_org_id=$_GET['srch_org_id'];
                                                  $orgstmt1="AND fin_apsdtls.orgnstion=".$srch_org_id."";
                                                }else $orgstmt1="AND 1=1";
                                              
                                                    if($_SESSION['ERP_SESS_ID'] == '43'){
                                                        $result = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `status`='1' And return_dt > $today $orgstmt1 $dtstmt1 ORDER BY `id` DESC"); 
                                                    }elseif($_SESSION['ERP_SESS_ID'] == '20'){
                                                        $result = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `status`='0' And return_dt > $today $orgstmt1 $dtstmt1 ORDER BY `id` DESC"); 
                                                    } 
                                                    $i=1;
                                                    while($fetch=mysqli_fetch_object($result))
                                                    {?>
                                                <tr>  
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo "aps".$fetch->id; ?></td>
                                                    <td><?php 
                                                    $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                                       $ftporg= mysqli_fetch_object($orgp);
                                                    
                                                    echo $ftporg->organisation; 
                                                     ?></td>
                                                    <td><?php 
                                                    $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->aps_tender_no'");
                                                       $fted= mysqli_fetch_object($tend);
                                                    echo $fted->tndrnum; 
                                                     ?></td>
                                                     <td><?php 
                                                    $bds=$fetch->state_aps;
                                                    
                                                    $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                                    
                                                    $fetchst = mysqli_fetch_object($sqry);
                                                    
                                                    echo $fetchst->sname;
                                                    
                                                     ?></td>
                                                    <td>
                                                        <?php  
                                                        $deptid = $fetch->dept_aps;
                                                        $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                                                        $fetchst = mysqli_fetch_object($sqry);
                                                        echo $fetchst->department; 
                                                        ?>
                                                    </td>
                                                    <td><?php echo $fetch->aps_amnt; ?></td>
                                                    <td><?php if($fetch->return_dt != '0000-00-00'){echo $fetch->return_dt;}else{ echo "Not Available";} ?></td>
                                                    <td>
                                                    <?php 
                                                        if($fetch->status == 0){
                                                            echo "Waiting For Approval";
                                                        }elseif ($fetch->status == 1) {
                                                            echo "First Stage (Approve)";
                                                        }elseif ($fetch->status == 2) {
                                                            echo "Approved";
                                                        }elseif ($fetch->status == 3) {
                                                            echo "Used";
                                                        }elseif ($fetch->status == 4) {
                                                            echo "Return";
                                                        }elseif ($fetch->status == 5) {
                                                            echo "Encashed";
                                                        }elseif ($fetch->status == 6) {
                                                            echo "First Stage(Cancel)";
                                                        }elseif ($fetch->status == 7) {
                                                            echo "Second Stage(Cancel)";
                                                        }elseif ($fetch->status == 8) {
                                                            echo "First Stage (Recheck)";
                                                        }elseif($fetch->status == 9){
                                                            echo "Second Stage(Recheck)";
                                                        }elseif($fetch->status == 10){
                                                            echo "Cancelled After Approval";
                                                        }
                                                    ?>
                                                    </td>
                                                    <td>
                                                        <a href="viewaps.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                                        <?php if(($fetch->status == 0 ||  $fetch->status == 8 || $fetch->status == 9) &&  $fetch->created_by == $_SESSION['ERP_SESS_ID']){ ?>
                                                        <a href="add_aps.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>Edit</b></a>
                                                        <?php } ?> 
                                                    </td>
                                                </tr>                                     
                                                <?php  $i++;} ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- all Approve -->
                            <div id="Approve" class="tabcontent">
                               <div class="panel-body">
                                    <div class="table-responsive" class="tabcontent">
                                        <table class="table table-striped alemd2" style="width:100%;" border='2'>
                                            <thead>
                                                <tr style="background-color:#e0dbdb;">   
                                                    <th>#</th>
                                                    <th>APS NO.</th>
                                                    <th>Organisation</th>
                                                    <th>Tender No</th>
                                                    <th>State</th>
                                                    <th>Dept</th>
                                                    <th>Amount</th>
                                                    <th>R. Date</th>
                                                    <th>Status</th>
                                                    <th>View & Operate</th>
                                                </tr> 
                                            </thead>
                                            <tbody>
                                            <div class="panel-heading" style="height: 40px;">
                        <?php 
                                if(isset($_GET['srch_org_id'])){ 

                                    $emid = $_GET['srch_org_id'];
                                    $date_1 = $_GET['date1'];
                                    $date_2 = $_GET['date2']; 
                                    $edt = date('Y-m-d');
                                    $bf1year=date('Y-m-d', strtotime('-365 day', strtotime($edt)));
                            ?>    

                            <form method="post" class="form-inline" action="Aps_Approve_pdfdownload.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                                <input type="hidden" id="type" value="#tab-primary-1" name="type">
                                <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                            </form>
                            <form method="post" class="form-inline" action="Aps_Approve__excelexport.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                                <input type="hidden" id="type2" value="#tab-primary-1" name="type2">
                                <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                            </form>
                        <?php } ?>  
                    </div>                 
                                                <?php
                                                    $today = date("Y-m-d");
                                                    $result = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE status='2' And return_dt > $today $orgstmt1 $dtstmt1 ORDER BY `id` DESC"); 
                                                    $i=1;
                                                    while($fetch=mysqli_fetch_object($result))
                                                    {?>
                                                <tr>  
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo "aps".$fetch->id; ?></td>
                                                    <td><?php 
                                                    $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                                       $ftporg= mysqli_fetch_object($orgp);
                                                    
                                                    echo $ftporg->organisation; 
                                                     ?></td>
                                                    <td><?php 
                                                    $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->aps_tender_no'");
                                                       $fted= mysqli_fetch_object($tend);
                                                    echo $fted->tndrnum; 
                                                     ?></td>
                                                     <td><?php 
                                                    $bds=$fetch->state_aps;
                                                    
                                                    $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                                    
                                                    $fetchst = mysqli_fetch_object($sqry);
                                                    
                                                    echo $fetchst->sname;
                                                    
                                                     ?></td>
                                                    <td>
                                                        <?php  
                                                        $deptid = $fetch->dept_aps;
                                                        $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                                                        $fetchst = mysqli_fetch_object($sqry);
                                                        echo $fetchst->department; 
                                                        ?>
                                                    </td>
                                                    <td><?php echo $fetch->aps_amnt; ?></td>
                                                    <td><?php if($fetch->return_dt != '0000-00-00'){echo $fetch->return_dt;}else{ echo "Not Available";} ?></td>
                                                    <td>
                                                    <?php 
                                                        if($fetch->status == 0){
                                                            echo "Waiting For Approval";
                                                        }elseif ($fetch->status == 1) {
                                                            echo "First Stage (Approve)";
                                                        }elseif ($fetch->status == 2) {
                                                            echo "Approved";
                                                        }elseif ($fetch->status == 3) {
                                                            echo "Used";
                                                        }elseif ($fetch->status == 4) {
                                                            echo "Return";
                                                        }elseif ($fetch->status == 5) {
                                                            echo "Return";
                                                        }elseif ($fetch->status == 6) {
                                                            echo "First Stage(Cancel)";
                                                        }elseif ($fetch->status == 7) {
                                                            echo "Second Stage(Cancel)";
                                                        }elseif ($fetch->status == 8) {
                                                            echo "First Stage (Recheck)";
                                                        }elseif($fetch->status == 9){
                                                            echo "Second Stage(Recheck)";
                                                        }
                                                    ?>
                                                    </td>
                                                    <td>
                                                        <a href="viewaps.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                                        <?php if(($fetch->status == 0 ||  $fetch->status == 8 || $fetch->status == 9) &&  $fetch->created_by == $_SESSION['ERP_SESS_ID']){ ?>
                                                        <a href="add_aps.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>Edit</b></a>
                                                        <?php }?> 
                                                    </td>
                                                </tr>                                     
                                                <?php  $i++;} ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- all Cancel -->
                            <div id="Cancel" class="tabcontent">
                               <div class="panel-body">
                                    <div class="table-responsive" class="tabcontent">
                                        <table class="table table-striped alemd3" style="width:100%;" border='2'>
                                            <thead>
                                                <tr style="background-color:#e0dbdb;">   
                                                    <th>#</th>
                                                    <th>APS NO.</th>
                                                    <th>Organisation</th>
                                                    <th>Tender No</th>
                                                    <th>State</th>
                                                    <th>Dept</th>
                                                    <th>Amount</th>
                                                    <th>R. Date</th>
                                                    <th>Status</th>
                                                    <th>View & Operate</th>
                                                </tr> 
                                            </thead>
                                            <tbody>  
                                            <div class="panel-heading" style="height: 40px;">
                        <?php 
                                if(isset($_GET['srch_org_id'])){ 

                                    $emid = $_GET['srch_org_id'];
                                    $date_1 = $_GET['date1'];
                                    $date_2 = $_GET['date2']; 
                                    $edt = date('Y-m-d');
                                    $bf1year=date('Y-m-d', strtotime('-365 day', strtotime($edt)));
                            ?>    

                            <form method="post" class="form-inline" action="Aps_Cancel_pdfdownload.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                                <input type="hidden" id="type" value="#tab-primary-1" name="type">
                                <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                            </form>
                            <form method="post" class="form-inline" action="Aps_Cancel__excelexport.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                                <input type="hidden" id="type2" value="#tab-primary-1" name="type2">
                                <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                            </form>
                        <?php } ?>  
                    </div>               
                                                <?php
                                                    $result = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE (`status`='6' or `status`='7') And `created_by`='$_SESSION[ERP_SESS_ID]' $orgstmt1 $dtstmt1 ORDER BY `id` DESC");
                                                    $i=1;
                                                    while($fetch=mysqli_fetch_object($result))
                                                    {?>
                                                <tr>  
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo "aps".$fetch->id; ?></td>
                                                    <td><?php 
                                                    $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                                       $ftporg= mysqli_fetch_object($orgp);
                                                    
                                                    echo $ftporg->organisation; 
                                                     ?></td>
                                                    <td><?php 
                                                    $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->aps_tender_no'");
                                                       $fted= mysqli_fetch_object($tend);
                                                    echo $fted->tndrnum; 
                                                     ?></td>
                                                     <td><?php 
                                                    $bds=$fetch->state_aps;
                                                    
                                                    $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                                    
                                                    $fetchst = mysqli_fetch_object($sqry);
                                                    
                                                    echo $fetchst->sname;
                                                    
                                                     ?></td>
                                                    <td>
                                                        <?php  
                                                        $deptid = $fetch->dept_aps;
                                                        $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                                                        $fetchst = mysqli_fetch_object($sqry);
                                                        echo $fetchst->department; 
                                                        ?>
                                                    </td>
                                                    <td><?php echo $fetch->aps_amnt; ?></td>
                                                    <td><?php if($fetch->return_dt != '0000-00-00'){echo $fetch->return_dt;}else{ echo "Not Available";} ?></td>
                                                    <td>
                                                    <?php 
                                                        if($fetch->status == 0){
                                                            echo "Waiting For Approval";
                                                        }elseif ($fetch->status == 1) {
                                                            echo "First Stage (Approve)";
                                                        }elseif ($fetch->status == 2) {
                                                            echo "Approved";
                                                        }elseif ($fetch->status == 3) {
                                                            echo "Used";
                                                        }elseif ($fetch->status == 4) {
                                                            echo "Return";
                                                        }elseif ($fetch->status == 5) {
                                                            echo "Return";
                                                        }elseif ($fetch->status == 6) {
                                                            echo "First Stage(Cancel)";
                                                        }elseif ($fetch->status == 7) {
                                                            echo "Second Stage(Cancel)";
                                                        }elseif ($fetch->status == 8) {
                                                            echo "First Stage (Recheck)";
                                                        }elseif($fetch->status == 9){
                                                            echo "Second Stage(Recheck)";
                                                        }
                                                    ?>
                                                    </td>
                                                    <td>
                                                        <a href="viewaps.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                                    </td>
                                                </tr>                                     
                                                <?php  $i++;} ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- all Recheck -->
                            <div id="Recheck" class="tabcontent">
                               <div class="panel-body">
                                    <div class="table-responsive" id="London" class="tabcontent">
                                        <table class="table table-striped alemd4" style="width:100%;" border='2'>
                                            <thead>
                                                <tr style="background-color:#e0dbdb;">   
                                                     <th>#</th>
                                                    <th>APS NO.</th>
                                                    <th>Organisation</th>
                                                    <th>Tender No</th>
                                                    <th>State</th>
                                                    <th>Dept</th>
                                                    <th>Amount</th>
                                                    <th>R. Date</th>
                                                    <th>Status</th>
                                                    <th>View & Operate</th>
                                                </tr> 
                                            </thead>
                                            <tbody>  
                                            <div class="panel-heading" style="height: 40px;">
                        <?php 
                                if(isset($_GET['srch_org_id'])){ 

                                    $emid = $_GET['srch_org_id'];
                                    $date_1 = $_GET['date1'];
                                    $date_2 = $_GET['date2']; 
                                    $edt = date('Y-m-d');
                                    $bf1year=date('Y-m-d', strtotime('-365 day', strtotime($edt)));
                            ?>    

                            <form method="post" class="form-inline" action="Aps_recheck_pdfdownload.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                                <input type="hidden" id="type" value="#tab-primary-1" name="type">
                                <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                            </form>
                            <form method="post" class="form-inline" action="Aps_recheck__excelexport.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                                <input type="hidden" id="type2" value="#tab-primary-1" name="type2">
                                <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                            </form>
                        <?php } ?>  
                    </div>               
                                                <?php
                                                    $result = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `created_by`= '$_SESSION[ERP_SESS_ID]' AND (`status`='8' or `status`='9') And return_dt > $today $orgstmt1 $dtstmt1 ORDER BY `id` DESC"); 
                                                    
                                                    $i=1;
                                                    while($fetch=mysqli_fetch_object($result))
                                                    {?>
                                                <tr>  
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo "aps".$fetch->id; ?></td>
                                                    <td><?php 
                                                    $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                                       $ftporg= mysqli_fetch_object($orgp);
                                                    
                                                    echo $ftporg->organisation; 
                                                     ?></td>
                                                    <td><?php 
                                                    $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->aps_tender_no'");
                                                       $fted= mysqli_fetch_object($tend);
                                                    echo $fted->tndrnum; 
                                                     ?></td>
                                                     <td><?php 
                                                    $bds=$fetch->state_aps;
                                                    
                                                    $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                                    
                                                    $fetchst = mysqli_fetch_object($sqry);
                                                    
                                                    echo $fetchst->sname;
                                                    
                                                     ?></td>
                                                    <td>
                                                        <?php  
                                                        $deptid = $fetch->dept_aps;
                                                        $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                                                        $fetchst = mysqli_fetch_object($sqry);
                                                        echo $fetchst->department; 
                                                        ?>
                                                    </td>
                                                    <td><?php echo $fetch->aps_amnt; ?></td>
                                                    <td><?php if($fetch->return_dt != '0000-00-00'){echo $fetch->return_dt;}else{ echo "Not Available";} ?></td>
                                                    <td>
                                                    <?php 
                                                        if($fetch->status == 0){
                                                            echo "Waiting For Approval";
                                                        }elseif ($fetch->status == 1) {
                                                            echo "First Stage (Approve)";
                                                        }elseif ($fetch->status == 2) {
                                                            echo "Approved";
                                                        }elseif ($fetch->status == 3) {
                                                            echo "Used";
                                                        }elseif ($fetch->status == 4) {
                                                            echo "Return";
                                                        }elseif ($fetch->status == 5) {
                                                            echo "Return";
                                                        }elseif ($fetch->status == 6) {
                                                            echo "First Stage(Cancel)";
                                                        }elseif ($fetch->status == 7) {
                                                            echo "Second Stage(Cancel)";
                                                        }elseif ($fetch->status == 8) {
                                                            echo "First Stage (Recheck)";
                                                        }elseif($fetch->status == 9){
                                                            echo "Second Stage(Recheck)";
                                                        }
                                                    ?>
                                                    </td>
                                                    <td>
                                                        <a href="viewaps.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                                        <?php if(($fetch->status == 0 ||  $fetch->status == 8 || $fetch->status == 9) &&  $fetch->created_by == $_SESSION['ERP_SESS_ID']){ ?>
                                                        <a href="add_aps.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>Edit</b></a>
                                                        <?php } ?> 
                                                    </td>
                                                </tr>                                     
                                                <?php  $i++;} ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>
                    <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->      
        <!-- Metis Menu Plugin JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/startmin.js"></script>
        <script>
            function openCity(evt, cityName) {
              var i, tabcontent, tablinks;
              tabcontent = document.getElementsByClassName("tabcontent");
              for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
              }
              tablinks = document.getElementsByClassName("tablinks");
              for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
              }
              document.getElementById(cityName).style.display = "block";
              evt.currentTarget.className += " active";
            }
            document.getElementById("defaultOpen").click();
        </script>
    </body>
</html>