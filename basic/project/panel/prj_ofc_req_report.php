<?php require_once('../../auth.php'); ?>
 <!-- ../authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Project Requisition Reports: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <link href="../../css/responsive.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>

        <![endif]-->
         <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

        

        <link rel="shortcut icon" href="../../images/favicon.png" />
<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
        <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
      <!--Data Table-->  
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!--End Data Table-->
        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>
$(document).ready(function() { 
  startclock ();
  $('#proid').DataTable();
})
</script>

<script>
    $(document).ready(function () {
      //Pagination numbers
      $('#dlrtbl').DataTable({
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
    });
</script>
<script>
function valid_form(){
  var project_id = document.getElementById('project_id').value;
  var plc_by = document.getElementById('plc_by').value;
  var bil_ml = document.getElementById('bil_ml').value;
  var date1 = document.getElementById('date1').value;
  var date2 = document.getElementById('date2').value;
  
    if(project_id=="" && plc_by=="" && bil_ml=="" && date1=="" && date2==""){
      alert("Please Enter Any of the filter Field.")
      return false;
    }else{
        return true;
    }
}
</script>
    </head>
    <body>

        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

        <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <h4 class="page-header mark  alert-success p-3">OFFICE REQUISITION REPORT</h4>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12">
               <form name="form" method="get" onsubmit="return valid_form();">
                  <div class="form-row">
                     <div class="form-group col-xs-12 col-sm-6 col-lg-2">
                        <label for="pid"><b>Project Name</b></label>
                        <select name="project_id" id="project_id"  class="form-control">
                           <option value="">--Select Project--</option>
                           <?php
                            $prj = "SELECT id,pname FROM prj_project"; 
                              $prj_r=mysqli_query($con,$prj); 
                              
                              while ($prj_row = mysqli_fetch_object($prj_r))
                                   { 
                               $selected = ( $prj_row->id==$_GET['project_id'] ? ' selected' : '' );
                               echo '<option value="'.$prj_row->id.'"'.$selected.'>'.$prj_row->pname.'</option>';
                                   }
                              ?>
                        </select>
                     </div>
                     <div class="form-group col-xs-12 col-sm-6 col-lg-2">
                        <label for="pid"><b>Placed By</b></label>
                        <select name="plc_by" id="plc_by" class="form-control">
                           <option value="">--Select Employee--</option>
                           <?php
                              $pq = "SELECT id,fullname FROM mstr_emp"; 
                              $pfq=mysqli_query($con,$pq); 
                              
                              while ($pgq = mysqli_fetch_object($pfq))
                                   { 
                               $selected = ( $pgq->id==$_GET['plc_by'] ? ' selected' : '' );
                               echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->fullname.'</option>';
                                   }
                              ?>
                        </select>
                     </div>
                     <div class="form-group col-xs-12 col-sm-6 col-lg-2">
                        <label for="pid"><b>Billing Milestone</b></label>
                        <select name="bil_ml" id="bil_ml" class="form-control">
                           <option value="">--Select--</option>
                           <?php
                              $psb = "SELECT id,sub_bms FROM prj_sub_bms"; 
                              $psb_r=mysqli_query($con,$psb); 
                              
                              while ($psb_row = mysqli_fetch_object($psb_r))
                                   { 
                               $selected = ( $psb_row->id==$_GET['bil_ml'] ? ' selected' : '' );
                               echo '<option value="'.$psb_row->id.'"'.$selected.'>'.$psb_row->sub_bms.'</option>';
                                   }
                              ?>
                        </select>
                     </div>
                     <div class="form-group col-xs-12 col-sm-6 col-lg-2">
                        <label for="frm_dt">Req From Date</label>
                        <div class='input-group date' id='datetimepicker1'>
                           <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                           <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                     </div>
                     <div class="form-group col-xs-12 col-sm-6 col-lg-2">
                        <label for="to_dt">Req To Date</label>
                        <div class='input-group date' id='datetimepicker2'>
                           <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                           <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                     </div> 
                      <div class="form-group col-xs-12 col-sm-6 col-lg-2 text-right">
                        <div style="margin-top: 23px;">
                          <input type="submit" id="search" name="search" value="SEARCH" class="btn btn-primary btn-xs">
                           <a href="prj_req_report.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                        </div>
                      </div>
                  </div>
               </form>
            </div>

        </div>
        <!-- /.row -->
        <div class="row">
                <!-- Body Starts Here -->    
      <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>   
          <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading" style="height: 40px;">
                  <div class="row">
                    <div class="col-lg-6">
                    <span> 
                    <a href="prj_req_report.php" class="btn btn-info btn-xs "><b>EPC Requisitions</b></a>  
                    <a href="prj_ofc_req_report.php" class="btn btn-default btn-md active"><b>Office Requisitions</b></a>
                    </span>
                    <span>
                    <button onClick='javascript:location.href="daily_progress_report.php"' class="btn btn-success btn-xs" style="font-weight: bold; visibility: hidden;"></button>
                    <!-- <a href="dpr_check.php" class="btn btn-success btn-xs">ADD DAILY REPORT</a> --> 
                    </span>
                    </div>
                    <div class="col-lg-6">
                    <?php 
                    if(isset($_GET['search'])){
                        $project_id = $_GET['project_id'];
                        $plc_by = $_GET['plc_by'];
                        $bil_ml = $_GET['bil_ml'];
                        $date_1 = $_GET['date1'];
                        $date_2 = $_GET['date2']; 
                    ?>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_ofc_req_reprt.php?project_id=<?php echo $project_id ?>&plc_by=<?php echo $plc_by ?>&bil_ml=<?php echo $bil_ml ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                        <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    </span>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_ofc_req_reprt_xlxs.php?project_id=<?php echo $project_id ?>&plc_by=<?php echo $plc_by ?>&bil_ml=<?php echo $bil_ml ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>">
                        <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    
                    </span> 
                    <?php }?>
                    </div>
                  
                </div>
              </div>
      <!-- /.panel-heading -->
      <div class="panel-body">
          <div class="table-responsive">
              <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                  <thead> 
                    <tr> 
                          <th>Sl. No</th>
                          <th>Req No</th>
                          <th>Req Date</th>
                          <th>Project Name</th>
                          <th>Sub Project</th>
                          <th>Billing Milestone</th>
                          <th>Placed By</th>
                          <th>Approval Date</th>
                          <th>Approved By</th>
                          <th>Operations</th>  
                    </tr> 
                  </thead> 
                  <tbody>


        <?php
        if(isset($_GET['search'])){
        $project_id = $_GET['project_id'];
        $plc_by = $_GET['plc_by'];
        $bil_ml = $_GET['bil_ml'];
        $date1 = date("Y-m-d", strtotime($_GET['date1']));
        $date2 = date("Y-m-d", strtotime($_GET['date2']));

          if($_GET['project_id']== "" && $_GET['plc_by']=="" && $_GET['bil_ml']=="" && $_GET['date1']=="" && $_GET['date2']==""){
          echo "<script>window.location.href='prj_ofc_req_report.php'; </script>";
          }

          else if($project_id!= "" && $plc_by!= "" && $bil_ml!= "" &&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['date1']!=""&&$_GET['date2']!=""){

          $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND c.`id`=$bil_ml AND b.`project_name` = y.`id` AND y.`id`=$project_id AND x.`placed_by` =m.`id` AND m.`id`=$plc_by AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND DATE(DATE_FORMAT (x.`req_date`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' ORDER BY x.`created_on`";
          $result = mysqli_query($con,$test);

          }
          else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['plc_by']=="" && $_GET['bil_ml']=="" && $_GET['date1']=="" && $_GET['date2']==""){

          $project_id = $_GET['project_id'];

          $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND b.`project_name` = y.`id` AND y.`id`=$project_id AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND x.`placed_by`=m.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' ORDER BY x.`created_on`";
          $result = mysqli_query($con,$test);

          }

          else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['plc_by']!="" && $_GET['bil_ml']=="" && $_GET['date1']=="" && $_GET['date2']==""){

          $project_id = $_GET['project_id'];
          $plc_by = $_GET['plc_by'];

          $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =$plc_by AND x.`sub_work` = c.`id` AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND y.`id`=$project_id AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' ORDER BY x.`created_on`";
          $result = mysqli_query($con,$test);

          }
          else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['plc_by']!="" && $_GET['bil_ml']!="" && $_GET['date1']=="" && $_GET['date2']==""){

          $project_id = $_GET['project_id'];
          $plc_by = $_GET['plc_by'];
          $bil_ml = $_GET['bil_ml'];

          $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =$plc_by AND x.`sub_work` = c.`id` AND c.`id`=$bil_ml AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND y.`id`=$project_id AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' ORDER BY x.`created_on`";
          $result = mysqli_query($con,$test);

          }
          else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['plc_by']=="" && $_GET['bil_ml']!="" && $_GET['date1']=="" && $_GET['date2']==""){

          $project_id = $_GET['project_id'];
          $bil_ml = $_GET['bil_ml'];

          $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND x.`sub_work` = c.`id` AND c.`id`=$bil_ml AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND y.`id`=$project_id AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' ORDER BY x.`created_on`";
          $result = mysqli_query($con,$test);

          }

          else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['plc_by']!="" && $_GET['bil_ml']=="" && $_GET['date1']!="" && $_GET['date2']!=""){

          $project_id = $_GET['project_id'];
          $plc_by = $_GET['plc_by'];
          $date1 = date("Y-m-d", strtotime($_GET['date1']));
          $date2 = date("Y-m-d", strtotime($_GET['date2']));

          $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =$plc_by AND x.`sub_work` = c.`id` AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND y.`id`=$project_id AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND DATE(DATE_FORMAT (x.`req_date`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' ORDER BY x.`created_on`";
          $result = mysqli_query($con,$test);

          }

          else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['plc_by']=="" && $_GET['bil_ml']!="" && $_GET['date1']!="" && $_GET['date2']!=""){

          $project_id = $_GET['project_id'];
          $bil_ml = $_GET['bil_ml'];
          $date1 = date("Y-m-d", strtotime($_GET['date1']));
          $date2 = date("Y-m-d", strtotime($_GET['date2']));

          $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND x.`sub_work` = c.`id` AND c.`id`=$bil_ml AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND y.`id`=$project_id AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND DATE(DATE_FORMAT (x.`req_date`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' ORDER BY x.`created_on`";
          $result = mysqli_query($con,$test);

          }
          else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['plc_by']=="" && $_GET['bil_ml']=="" && $_GET['date1']!="" && $_GET['date2']!=""){

          $project_id = $_GET['project_id'];
          $date1 = date("Y-m-d", strtotime($_GET['date1']));
          $date2 = date("Y-m-d", strtotime($_GET['date2']));

          $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND x.`sub_work` = c.`id` AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND y.`id`=$project_id AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND DATE(DATE_FORMAT (x.`req_date`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' ORDER BY x.`created_on`";
          $result = mysqli_query($con,$test);

          }
          else if($_GET['project_id']== "" && $_GET['plc_by']=="" && $_GET['bil_ml']=="" && $_GET['date1']!="" && $_GET['date2']!=""){
          $date1 = date("Y-m-d", strtotime($_GET['date1']));
          $date2 = date("Y-m-d", strtotime($_GET['date2']));

          $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND x.`sub_work` = c.`id` AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND DATE(DATE_FORMAT (x.`req_date`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' ORDER BY x.`created_on`";
          $result = mysqli_query($con,$test);

          }
          else if($_GET['project_id']== "" && $_GET['plc_by']!="" && $_GET['bil_ml']=="" && $_GET['date1']!="" && $_GET['date2']!=""){
          $plc_by = $_GET['plc_by'];
          $date1 = date("Y-m-d", strtotime($_GET['date1']));
          $date2 = date("Y-m-d", strtotime($_GET['date2']));

          $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND m.`id`=$plc_by AND x.`sub_work` = c.`id` AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND DATE(DATE_FORMAT (x.`req_date`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' ORDER BY x.`created_on`";
          $result = mysqli_query($con,$test);

          }
          else if($_GET['project_id']== "" && $_GET['plc_by']=="" && $_GET['bil_ml']!="" && $_GET['date1']!="" && $_GET['date2']!=""){
          $bil_ml = $_GET['bil_ml'];
          $date1 = date("Y-m-d", strtotime($_GET['date1']));
          $date2 = date("Y-m-d", strtotime($_GET['date2']));

          $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND x.`sub_work` = c.`id` AND c.`id`=$bil_ml AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND DATE(DATE_FORMAT (x.`req_date`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' ORDER BY x.`created_on`";
          $result = mysqli_query($con,$test);

          }
          else if($_GET['project_id']== "" && $_GET['plc_by']!="" && $_GET['bil_ml']!="" && $_GET['date1']!="" && $_GET['date2']!=""){
          $bil_ml = $_GET['bil_ml'];
          $bil_ml = $_GET['bil_ml'];
          $date1 = date("Y-m-d", strtotime($_GET['date1']));
          $date2 = date("Y-m-d", strtotime($_GET['date2']));

          $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND m.`id`=$plc_by AND x.`sub_work` = c.`id` AND c.`id`=$bil_ml AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND DATE(DATE_FORMAT (x.`req_date`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' ORDER BY x.`created_on`";
          $result = mysqli_query($con,$test);

          }
          else if($_GET['project_id']== "" && $_GET['plc_by']!="" && $_GET['bil_ml']!="" && $_GET['date1']=="" && $_GET['date2']==""){
          $bil_ml = $_GET['bil_ml'];
          $plc_by = $_GET['plc_by'];

          $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND m.`id`=$plc_by AND x.`sub_work` = c.`id` AND c.`id`=$bil_ml AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' ORDER BY x.`created_on`";
          $result = mysqli_query($con,$test);

          }
          else if($_GET['project_id']== "" && $_GET['plc_by']=="" && $_GET['bil_ml']!="" && $_GET['date1']=="" && $_GET['date2']==""){
          $bil_ml = $_GET['bil_ml'];

          $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND x.`sub_work` = c.`id` AND c.`id`=$bil_ml AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' ORDER BY x.`created_on`";
          $result = mysqli_query($con,$test);

          }
          else if($_GET['project_id']== "" && $_GET['plc_by']!="" && $_GET['bil_ml']=="" && $_GET['date1']=="" && $_GET['date2']==""){
          $plc_by = $_GET['plc_by'];

          echo $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND m.`id`=$plc_by AND x.`sub_work` = c.`id` AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' ORDER BY x.`created_on`";
          $result = mysqli_query($con,$test);

          }
        }
        else{

        $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' ORDER BY x.`created_on`";
        $result = mysqli_query($con,$test);

        }
          
    $total_results = mysqli_num_rows($result);
    if($total_results == 0) // Set For Record Not Found 
    {
      $Error_message="NO RECORDS FOUND.";
    }
   
$i=1; 
    while($fetchp=mysqli_fetch_object($result))
      {
?>
  <tr> 
    <td><?php echo $i; ?></td> 
    <td><?php echo $fetchp->reqno; ?></td>
    <td><?php echo $fetchp->req_date; ?></td>
    <td><?php echo $fetchp->pname; ?></td>
    <td><?php echo $fetchp->spname; ?></td>
    <td><?php echo $fetchp->sub_bms; ?></td>
    <td>
      <?php
        $place = mysqli_query($con, "SELECT b.`fullname` FROM `prj_requisition` x, `mstr_emp` b WHERE x.`reqno` = '$fetchp->reqno' AND x.`placed_by` = b.`id` ");
        $placeby = mysqli_fetch_object($place);
        echo $placeby->fullname;
      ?>
    </td>

    <?php
      $apv = mysqli_query($con, "SELECT *,DATE(approval_date) as adt FROM `prj_req_approval` WHERE `reqno` = '$fetchp->reqno' ");
      $apvby = mysqli_fetch_object($apv);
    ?>
    <td>
      <?php
        $apv_dt = $apvby->approval_date;
        if($apv_dt == ''){
          echo "<b style='color:red;'>Not Approved</b>";
        }else{
          echo $apvby->adt;
        }
      ?>
    </td>
    
    <td>
      <?php
        $apvd = $apvby->approved_by;
        if($apvd == ''){
          echo "<b style='color:red;'>Not Approved</b>";
        }else{
          $ft_apv = mysqli_query($con,"SELECT a.`fullname` FROM `prj_req_approval` x, `mstr_emp` a WHERE x.`reqno` = '$fetchp->reqno' AND x.`approved_by` = a.`id` ");
          $aprvd = mysqli_fetch_object($ft_apv);
          echo $aprvd->fullname;
        }
      ?>     
    </td>
    
    <td nowrap>
      <a href="view_rfq.php?id=<?php echo $fetchp->req_id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
      <!-- <a href="edit_receipt.php?id=<?php //echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
      <?php
        $emplyID = array("1","2","16","215","90","74"); // Setting Up the user id's who gonna access this.
        if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) // Only for Choosable Super Admin  
        { 
      ?>
        <!-- <a href="view_req.php?rid=<?php echo $fetchp->req_id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b></a> -->
      <?php } ?>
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
        <center> <?php require_once('../../footer.php'); ?> </center>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>
<!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->     
        <script src="../../js/startmin.js"></script>

<script>
    $(document).ready(function() {
    $('#plc_by').select2();
    });
</script>
<script>
    $(document).ready(function() {
    $('#project_id').select2();
    });
</script>
<script>
    $(document).ready(function() {
    $('#bil_ml').select2();
    });
</script>
<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
  });
</script>
    </body>
</html>
