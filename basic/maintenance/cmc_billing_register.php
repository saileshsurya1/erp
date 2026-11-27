<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CMC BILLING REGISTER :: Suryam Group</title>
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <link href="../css/custom-menu.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <link href="../css/startmin.css" rel="stylesheet">
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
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

  <!--//Clock-->

  <script>
      $(document).ready(function() { 
      startclock ();
      })
      </script>
      <!-- <script>
        $(document).ready(function() {
          $('#dlrtbl').DataTable( {
            dom: 'lBfrtip',
            scrollY: 400,
            scrollX: true,
             deferRender:true,
             scrollCollapse: true,
            scroller:true,
            "bInfo" : false,
            // "bPaginate": false,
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
  </script> -->
<script>
  $(document).ready(function () {
    // ===== Activity Tracking Variables =====
    var module = "Maintenance";
    var sub_module = "CMC Billing Register";
    var module_dtls = "maintenance/cmc_billing_register.php";
    var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";

    // ===== Function to Log User Activity =====
    function allActivity(action) {
      $.ajax({
        url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
        method: 'POST',
        data: {
          module: module,
          sub_module: sub_module,
          sts_dtls: action,
          module_dtls: module_dtls,
          ip_address: ip_address,
          sessionid: sessionid
        },
        success: function (response) {
          console.log('All Activity:', response);
        },
        error: function (xhr, status, error) {
          console.error('Error in All Activity AJAX request:', error);
        }
      });
    }

    // ===== DataTable Initialization =====
    $('#dlrtbl').DataTable({
      dom: 'lBfrtip',
      scrollY: 400,
      scrollX: true,
      deferRender: true,
      scrollCollapse: true,
      scroller: true,
      bInfo: false,
      buttons: [
        {
          extend: 'copy',
          action: function (e, dt, button, config) {
            $.fn.dataTable.ext.buttons.copyHtml5.action.call(this, e, dt, button, config);
            allActivity('Copy Data');
          }
        },
        {
          extend: 'csv',
          action: function (e, dt, button, config) {
            $.fn.dataTable.ext.buttons.csvHtml5.action.call(this, e, dt, button, config);
            allActivity('CSV Data');
          }
        },
        {
          extend: 'excel',
          action: function (e, dt, button, config) {
            $.fn.dataTable.ext.buttons.excelHtml5.action.call(this, e, dt, button, config);
            allActivity('Excel Data');
          }
        },
        {
          extend: 'pdfHtml5',
          orientation: 'landscape',
          pageSize: 'LEGAL',
          action: function (e, dt, button, config) {
            $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, button, config);
            allActivity('PDF Data');
          }
        },
        {
          extend: 'print',
          customize: function (win) {
            $(win.document.body).addClass('white-bg');
            $(win.document.body).css('font-size', '10px');
            $(win.document.body).find('table')
              .addClass('compact')
              .css('font-size', 'inherit');
          },
          action: function (e, dt, button, config) {
            $.fn.dataTable.ext.buttons.print.action.call(this, e, dt, button, config);
            allActivity('Print Data');
          }
        }
      ]
    });
  });
</script>


  </head>

  <body>

<?php 
    


?>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header mark  alert-success p-3">CMC INSTALLATION AND BILLING REGISTER</h4>
        <?php //$sessionid=$_SESSION['ERP_SESS_ID'];?>
          </div>
        <div class="col-lg-12 col-md-12 col-sm-12">
              <form name="form" method="get" class="forms-sample">
                  <div class="form-row">
                    <div class="form-group col-lg-3 col-md-6 col-xs-6">
                      <label for="frm_dt">Project</label>
                      <div class='input-group date'>
                        <select id="projectnm" name="projectnm" class="form-control">
                          <option value="">---- Select ----</option>
                          <?php 
                            $pq = "SELECT id,pname FROM `prj_project` where status='1'";
                            $pfq=mysqli_query($con,$pq);
                            while ($pgq = mysqli_fetch_object($pfq)) {
                            $selected = ( $pgq->id==$_GET['projectnm'] ? ' selected' : '' );
                            echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->pname.'</option>';
                          } ?>
                        </select>
                      </div>
                    </div>
                  <div class="form-group col-lg-3 col-md-6 col-xs-6">
                      <label for="frm_dt">Sub-project</label>
                      <div class='input-group date'>
                        <select id="subprojectid" name="subproject" class="form-control">  
                          <option value="">---- Select ----</option>
                          <?php 
                            if ($_GET['projectnm']) {
                              $pq = "SELECT id,spname FROM `prj_subproject` where `pid`=".$_GET['projectnm'];
                              $pfq=mysqli_query($con,$pq);
                              while ($pgq = mysqli_fetch_object($pfq)) {
                              $selected = ( $pgq->id==$_GET[' '] ? ' selected' : '' );
                              echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->spname.'</option>';
                            }
                          } ?>
                        </select>
                      </div>
                    </div>
                    <div class="form-group col-lg-3 col-md-6 col-xs-6">
                      <label><b>Executive Name</b></label>
                      <select name="eid" id="eid" class="form-control ">
                        <option value="">--Select Employee--</option>
                        <?php
                        $pq = "SELECT id,fullname FROM mstr_emp ORDER BY fullname ASC"; 
                        $pfq=mysqli_query($con,$pq); 

                        while ($pgq = mysqli_fetch_object($pfq))
                        { 
                        $selected = ( $pgq->id==$_GET['eid'] ? ' selected' : '' );
                        echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->fullname.'</option>';
                        }
                        ?>
                      </select>
                    </div>
                    <div class="form-group col-sm-12 col-lg-2">
                          <label for="pid"><b>Mode</b></label>
                           <select name="mode" id="mode" class="form-control mycng">
                            <option value="">Select Mode</option>
                            <option value="Monthly" <?=$_GET['mode'] == 'Monthly' ? ' selected="selected"' : '';?>>Monthly</option>
                            <option value="Quarterly" <?=$_GET['mode'] == 'Quarterly' ? ' selected="selected"' : '';?>>Quarterly</option>
                            <option value="Half Yearly" <?=$_GET['mode'] == 'Half Yearly' ? ' selected="selected"' : '';?>>Half Yearly</option>
                            <option value="Yearly" <?=$_GET['mode'] == 'Yearly' ? ' selected="selected"' : '';?>>Yearly</option>

                          </select>
                  </div>
                    <div class="form-group col-lg-3 col-md-6 col-xs-6">
                      <label for="frm_dt">From Date</label>
                      <div class='input-group date' id='datetimepicker1'>
                        <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                      </div>
                    </div>
                    <div class="form-group col-lg-3 col-md-6 col-xs-6">
                      <label for="to_dt">To Date</label>
                      <div class='input-group date' id='datetimepicker2'>
                        <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                      </div>
                    </div>
                    <div class="form-group col-lg-3 col-md-6 col-xs-6 text-right">
                      <div style="margin-top: 23px;">
                        <input type="submit" id="search"  value="SEARCH" class="btn btn-primary btn-xs">
                        <a href="cmc_billing_register.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                      </div>
                    </div>
                    <input type="hidden" name="hiddt" value="1">
                  </div>
                </form>
              </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
<!--                 <div class="row">
 -->                <!-- Body Starts Here -->
                <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading" style="height: 50px;">
                      <div class="col-lg-4">
                                 <?php 
                      if(isset($_GET['projectnm'])){ 
                     
                      $projectnm = $_GET['projectnm'];
                      $subproject = $_GET['subproject'];
                      $mode = $_GET['mode'];
                      $eid = $_GET['eid'];
                      $hiddt = $_GET['hiddt'];
                      $date_1 = $_GET['date1'];
                      $date_2 = $_GET['date2'];
                    ?>  
                      <form method="post" class="form-inline" action="downld_cmc_billing_reprt.php?projectnm=<?php echo $projectnm ?>&subproject=<?php echo $subproject ?>&eid=<?php echo $eid ?>&mode=<?php echo $mode ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>&hiddt=<?php echo $hiddt ?>"> 
                        <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                      </form>
                      <form method="post" class="form-inline" action="downld_cmc_billing_reprt_xlxs.php?projectnm=<?php echo $projectnm ?>&subproject=<?php echo $subproject ?>&eid=<?php echo $eid ?>&mode=<?php echo $mode ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>&hiddt=<?php echo $hiddt ?>"> 
                        <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                      </form>
                  <?php } ?>  
                        </div>
                      </div>
              <!-- /.panel-heading -->
              <div class="panel-body">

                <div class="table-responsive">
                  <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                   
                    <thead>

                      <tr> 
                        <th>SLNO</th>
                        <th>Project Name</th>
                        <th>Subproject Name</th>
                        <th>State Name</th>
                        <th>District Name</th>
                        <th>Block Name</th>
                        <th>Grampampanchayat Name</th>
                        <th>Village Name</th>
                        <th>Habitat Name</th>
                        <th>Quantity</th>
                        <th>Engineer/Executive</th>
                        <th>CMC Start Date</th>
                        <th>Date After 6 Months</th>
                        <th>CMC Period</th>
                        <th>Mode</th>
                        <th>Rate/Month</th>
                        <th>Total Billabe Periods</th>
                        <th>Rate/Period</th>
                        <th>COLL AMT</th>
                      </tr> 
                    </thead>

                    <tbody>
                      <?php
                          $whrcon=""; 
                          
                          if ($_GET['projectnm']) {
                            $projectnm = $_GET['projectnm'];
                            $whrcon .=" AND x.project_id='".$projectnm."' ";
                            $whrcon2 .=" AND x.project_id='".$projectnm."' ";

                          }
                          if ($_GET['subproject']) {
                            $subproject = $_GET['subproject'];
                            $whrcon .=" AND x.subprj_id ='".$subproject."'";
                           $whrcon2 .=" AND x.subprj_id ='".$subproject."'";

                          }
                          if ($_GET['eid']) {
                            $eid = $_GET['eid'];
                            $whrcon .=" AND b.assign_person='".$eid."' ";
                            // $whrcon .=" OR c.assign_person='".$eid."' ";
                            $whrcon2 .=" AND s.assign_person='".$eid."' ";
                            // $whrcon2 .=" AND t.assign_person='".$eid."' ";

                           }//else{
                          //                               $whrcon .=" OR c.assign_person='".$eid."' ";
                          //                               $whrcon2 .=" AND t.assign_person='".$eid."' ";


                          // }
                           if ($_GET['mode']) {
                            $mode = $_GET['mode'];
                            $whrcon .=" AND a.mode='".$mode."' ";
                            $whrcon2 .=" AND x.select_main_mode='".$mode."' ";

                          }
                          if ($_GET['date1'] && $_GET['date1']) {
                            $date1 = date("Y-m-d", strtotime($_GET['date1']));
                            $date2 = date("Y-m-d", strtotime($_GET['date2']));
                            $whrcon .="  AND DATE(x.`start_date`)  BETWEEN '$date1' AND '$date2' ";
                           $whrcon2 .="  AND  DATE(a.`received_date`) BETWEEN '$date1' AND '$date2' ";

                          }
                          if ($_GET['hiddt']) {
                            $hiddt = $_GET['hiddt'];
                          }else{
                            $hiddt = " ";
                          }
                          $enteredid=$_SESSION['ERP_SESS_ID'];
                          // $orgnstn = $_GET['orgnstn'];
                          $projectnm = $_GET['projectnm'];
                          $subproject = $_GET['subproject'];
                          $mode = $_GET['mode'];
                          $eid = $_GET['eid'];
                          $date1 = date("Y-m-d", strtotime($_GET['date1']));
                          $date2 = date("Y-m-d", strtotime($_GET['date2']));
     

                          if($hiddt!=''){  
 $result = mysqli_query($con,"SELECT a.* ,a.mode as mainmode ,a.project_id , a.subproject_id  , z.spname , y.pname ,x.*,x.id as zid , b.assign_person , c.assign_person FROM `main_valuation_add` a , `prj_project` y , `prj_subproject` z , `main_prj_add` x , `main_test` b , `main_backwash` c WHERE a.`project_id` = y.`id` AND a.`subproject_id` = z.`id` AND a.`status`='1' AND (a.`first_stage_approve` ='1' AND a.`second_stage_approve` ='1') AND x.`project_id` = a.`project_id` AND x.`subprj_id` = a.`subproject_id` AND x.`project_id` =b.`project_id`AND x.`subprj_id` = b.`subp_id` AND x.`project_id` =c.`project_id`AND x.`subprj_id` = c.`subp_id`  " . $whrcon . " GROUP BY `habitatname` ORDER BY a.`id` ASC ");
 $result1 = mysqli_query($con,"SELECT x.* , x.project_id , x.subprj_id  , z.spname , y.pname , a.*,a.id as xid,b.*,c.*,c.id as zid , s.assign_person , t.assign_person FROM `prj_valuation` x , `prj_project` y , `prj_subproject` z , `prj_order` a , `prj_order_details` b ,`prj_order_add` c, `main_test` s , `main_backwash` t WHERE x.`project_id` = y.`id` AND x.`subprj_id` = z.`id` AND x.`status`='1' AND (x.`first_stage_aprrove` ='1' AND x.`second_stage_aprrove` ='1') AND  a.`unique_id` = b.`unique_id` AND a.`unique_id` = c.`unique_id` AND a.`project_name` = x.`project_id` AND b.`sp_name` =  x.`subprj_id`AND x.`project_id` =s.`project_id`AND x.`subprj_id` = s.`subp_id` AND x.`project_id` =t.`project_id`AND x.`subprj_id` = t.`subp_id` " . $whrcon2 . " ORDER BY x.`id` ASC ");
 
}
             else{
 $result = mysqli_query($con,"SELECT a.* ,a.mode as mainmode ,a.project_id , a.subproject_id  , z.spname , y.pname ,x.*,x.id as zid , b.assign_person , c.assign_person FROM `main_valuation_add` a , `prj_project` y , `prj_subproject` z , `main_prj_add` x , main_test b , main_backwash c WHERE a.`project_id` = y.`id` AND a.`subproject_id` = z.`id` AND a.`status`='1' AND (a.`first_stage_approve` ='1' AND a.`second_stage_approve` ='1') AND x.`project_id` = a.`project_id` AND x.`subprj_id` = a.`subproject_id` AND x.`project_id` =b.`project_id`AND x.`subprj_id` = b.`subp_id` AND x.`project_id` =c.`project_id`AND x.`subprj_id` = c.`subp_id` GROUP BY `habitatname` ORDER BY a.`id` ASC ");
 $result1 = mysqli_query($con,"SELECT x.* , x.project_id , x.subprj_id  , z.spname , y.pname , a.*,a.id as xid,b.*,c.*,c.id as zid , s.assign_person , t.assign_person FROM `prj_valuation` x , `prj_project` y , `prj_subproject` z , prj_order a , prj_order_details b ,prj_order_add c, main_test s , main_backwash t WHERE x.`project_id` = y.`id` AND x.`subprj_id` = z.`id` AND x.`status`='1' AND (x.`first_stage_aprrove` ='1' AND x.`second_stage_aprrove` ='1') AND  a.unique_id = b.unique_id AND a.unique_id = c.unique_id AND a.project_name = x.project_id AND b.sp_name =  x.`subprj_id`AND x.`project_id` =s.`project_id`AND x.`subprj_id` = s.`subp_id` AND x.`project_id` =t.`project_id`AND x.`subprj_id` = t.`subp_id`  ORDER BY x.`id` ASC");
                          }                  
        $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found
        {
            $Error_message="NO RECORDS FOUND.";
        }

        $i=1;
        while($fetch=mysqli_fetch_object($result))
          {
    ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $fetch->pname; ?></td>
            <td><?php echo $fetch->spname; ?></td>
            <td><?php 
   $stat_name = mysqli_query($con,"SELECT sname FROM `prj_state` WHERE id = '".$fetch->sid."' AND status='1'");
    $f_st_name = mysqli_fetch_object($stat_name);
    echo $f_st_name->sname;
   ?></td>
            <td><?php 
   $dist_name = mysqli_query($con,"SELECT distname FROM `prj_district` WHERE id = '".$fetch->did."' AND status='1'");
    $f_dist_name = mysqli_fetch_object($dist_name);
    echo $f_dist_name->distname;
   ?></td>
   <td><?php 
   $block_name = mysqli_query($con,"SELECT blockname FROM `prj_block` WHERE id = '".$fetch->bid."' AND status='1'");
    $f_block_name = mysqli_fetch_object($block_name);
    echo $f_block_name->blockname;
   ?></td>
         <td><?php 
   $gp_name = mysqli_query($con,"SELECT gpname FROM `prj_gpanchayat` WHERE id = '".$fetch->gid."' AND status='1'");
    $f_gp_name = mysqli_fetch_object($gp_name);
    echo $f_gp_name->gpname;
   ?></td>  
   <td><?php 
   $vil_name = mysqli_query($con,"SELECT villagename FROM `prj_village` WHERE id = '".$fetch->vid."' AND status='1'");
    $f_vil_name = mysqli_fetch_object($vil_name);
    echo $f_vil_name->villagename;
   ?></td>   
            <td><?php echo $fetch->habitatname; ?></td>

            <td><?php echo $xyz = $fetch->qty; ?></td>

            <td><?php 
        $resultss = mysqli_query($con,"SELECT  x.*,y.`fullname` FROM `main_test` x,`mstr_emp` y WHERE x.`project_id` = '$fetch->project_id' AND  x.`subp_id` = '$fetch->subprj_id' AND x.`habitat` = '$fetch->habitatname' AND x.`status`='1' AND x.`assign_person`=y.`id`"); 
                     $f_test_name = mysqli_fetch_object($resultss);
                     if ($f_test_name) {
                     echo "Testing: $f_test_name->fullname";
                     }else {
                      echo "";

                     }?><br>
                     <?php
        $resultss1 = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `main_backwash` x,`mstr_emp` y WHERE x.`project_id` = '$fetch->project_id' AND x.`subp_id` = '$fetch->subprj_id' AND x.`habitat` = '$fetch->habitatname' AND x.`status`='1' AND x.`assign_person`=y.`id`");  
                     $f_backwash_name = mysqli_fetch_object($resultss1);
                     if ( $f_backwash_name) {
                                          echo "Backwash : $f_backwash_name->fullname";
                     }else{
                      echo " ";
                     }


         ?></td>
             <td><?php echo $weekdate=$fetch->start_date; ?>
             </td>

            <td><?php  $weekdays= new DateTime($weekdate);
      $weekdays->modify('+6month');
       $next_day = $weekdays->format('Y-m-d');
       echo $next_day; ?></td>
                   <td><?php echo "$fetch->cmc_per" . " Years"; ?></td>

            <td><?php echo $fetch->mainmode; ?></td>        
<td><?php echo $fetch->unit_value; ?></td>                     
<td><?php 
 if($fetch->mainmode == 'Monthly')
                    {
                    $val = ($fetch->cmc_per*12);
                    echo $val;
                    }
      if($fetch->mainmode == 'Quarterly' )
                             {
                             $val = ($fetch->cmc_per*4);
                             echo $val;
                           }
                           if($fetch->mainmode == 'Half Yearly')
                             {
                             $val = ($fetch->cmc_per*6);
                             echo $val;
                           }if($fetch->mainmode == 'Yearly')
                             {
                             $val = ($fetch->cmc_per*1);
                             echo $val;
                           }
                             ?></td>
                         <td><?php 
 if($fetch->mainmode == 'Monthly')
                    {
                    $val1 = ($fetch->unit_value*1);
                    echo $val1;
                    }

      if($fetch->mainmode == 'Quarterly' )
                             {
                             $val1 = ($fetch->unit_value*3);
                             echo $val1;
                           }
                           if($fetch->mainmode == 'Half Yearly')
                             {
                             $val1 = ($fetch->unit_value*6);
                             echo $val1;
                           }
                           if($fetch->mainmode == 'Yearly')
                             {
                             $val1 = ($fetch->unit_value*12);
                             echo $val1;
                           }

                         ?></td>  
  <td><?php 
  if ($fetch->unit_value) {
  echo $abc= $xyz* $val *$val1;
  }
                     ?></td>
    </tr>
<?php $i++; } ?>
<?php   
if(mysqli_num_rows($result1) > 0)  
    {
 
   while($fetch_back=mysqli_fetch_object($result1))
        {
?>
          
 <tr>
        <td><?php echo $i; ?></td>

            <td><?php echo $fetch_back->pname; ?></td>
            <td><?php echo $fetch_back->spname; ?></td>
            <td><?php 
   $stat_name = mysqli_query($con,"SELECT sname FROM `prj_state` WHERE id = '".$fetch_back->sid."' AND status='1'");
    $f_st_name = mysqli_fetch_object($stat_name);
    echo $f_st_name->sname;
   ?></td>
            <td><?php 
   $dist_name = mysqli_query($con,"SELECT distname FROM `prj_district` WHERE id = '".$fetch_back->did."' AND status='1'");
    $f_dist_name = mysqli_fetch_object($dist_name);
    echo $f_dist_name->distname;
   ?></td>
   <td><?php 
   $block_name = mysqli_query($con,"SELECT blockname FROM `prj_block` WHERE id = '".$fetch_back->bid."' AND status='1'");
    $f_block_name = mysqli_fetch_object($block_name);
    echo $f_block_name->blockname;
   ?></td>
         <td><?php 
   $gp_name = mysqli_query($con,"SELECT gpname FROM `prj_gpanchayat` WHERE id = '".$fetch_back->gid."' AND status='1'");
    $f_gp_name = mysqli_fetch_object($gp_name);
    echo $f_gp_name->gpname;
   ?></td>  
   <td><?php 
   $vil_name = mysqli_query($con,"SELECT villagename FROM `prj_village` WHERE id = '".$fetch_back->vid."' AND status='1'");
    $f_vil_name = mysqli_fetch_object($vil_name);
    echo $f_vil_name->villagename;
   ?></td>   
            <td><?php echo $fetch_back->habitatname; ?></td>

            <td><?php echo $fgh = $fetch_back->qty; ?></td>

            <td><?php 
            $resultss = mysqli_query($con,"SELECT  x.*,y.`fullname` FROM `main_test` x,`mstr_emp` y WHERE x.`project_id` = '$fetch_back->project_id' AND  x.`subp_id` = '$fetch_back->subprj_id' AND x.`habitat` = '$fetch_back->habitatname' AND x.`status`='1' AND x.`assign_person`=y.`id`"); 
                     $f_test_name = mysqli_fetch_object($resultss);
                    if ($f_test_name) {
                    echo "Testing: $f_test_name->fullname";   
                                      }
                                      else {
                                        echo "";
                                      } 

                   ?><br>
                     <?php
        $resultss1 = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `main_backwash` x,`mstr_emp` y WHERE x.`project_id` = '$fetch_back->project_id' AND x.`subp_id` = '$fetch_back->subprj_id' AND x.`habitat` = '$fetch_back->habitatname' AND x.`status`='1' AND x.`assign_person`=y.`id`");  
                     $f_backwash_name = mysqli_fetch_object($resultss1);
                                         if( $f_backwash_name) {
                                          echo "Backwash : $f_backwash_name->fullname";
                                        }else {
                                          echo "";
                                        }
         ?></td>
             <td><?php //echo $weekdate=$fetch->start_date; ?>
               <?php echo $weekdate=$fetch_back->received_date; ?>

             </td>

            <td><?php  $weekdays= new DateTime($weekdate);
      $weekdays->modify('+6month');
       $next_day = $weekdays->format('Y-m-d');
       echo $next_day; ?></td>
                   <td><?php //echo "$fetch->cmc_per".Years; ?>
                     <?php echo "$fetch_back->main_time" . " Years"; ?>
                   </td>

            <td><?php //echo $fetch->mainmode; 
            echo $fetch_back->select_main_mode; ?></td>        
<td><?php //echo $fetch->unit_value; 

 echo $fetch_back->main_vlu;  ?></td>                     
<td><?php 
 if ($fetch_back->select_main_mode == 'Monthly') {
                      $val12 = ($fetch_back->main_time*12);
                    echo $val12;
                    }
  if ($fetch_back->select_main_mode == 'Quarterly') {
                      $val12 = ($fetch_back->main_time*4);
                    echo $val12;
                    }  
   if ($fetch_back->select_main_mode == 'Half Yearly') {
                      $val12 = ($fetch_back->main_time*6);
                    echo $val12;
                    }  
   if ($fetch_back->select_main_mode == 'Yearly') {
                      $val12 = ($fetch_back->main_time*1);
                    echo $val12;
                    }  
                         ?></td>
                         <td><?php 
 if($fetch_back->select_main_mode == 'Monthly')
                    {
                    $val13 = ($fetch_back->main_vlu*1);
                    echo $val13;
                    }
  if($fetch_back->select_main_mode == 'Quarterly')
                    {
                    $val13 = ($fetch_back->main_vlu*3);
                    echo $val13;
                    }  
  if($fetch_back->select_main_mode == 'Half Yearly')
                    {
                    $val13 = ($fetch_back->main_vlu*6);
                    echo $val13;
                    }  
  if($fetch_back->select_main_mode == 'Yearly')
                    {
                    $val13 = ($fetch_back->main_vlu*12);
                    echo $val13;
                    }    
                         ?></td>  
  <td><?php 
  if ($fetch_back->main_vlu) {
    echo $abc= $fgh* $val12 *$val13;
  }             
                         ?></td>
    </tr>
             
           <?php 

           $i++; }
}
// Error Message For Record Not Found.
  // if(isset($Error_message))
  //   {
  // echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
  //   }
?>
                </tbody>
            </table>
<?php 
//Displaying Pagination. 
 // if(!isset($_GET['cmplntsearch']))
 //    {
 //   echo $pagination;
 //    } 
?>                 <!-- /.table-responsive -->
       </div>
                        <!-- /.panel-body -->
      </div>
                    <!-- /.panel -->
     </div>              
       <!-- //Body Ends Here -->      
<!--             </div>
 -->            <!-- /.row -->
        </div>
        <!-- /#page-wrapper -->
    <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->

    <script src="../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->     
        <script src="../js/startmin.js"></script>
        <script type="text/javascript">
          $("#projectnm").change(function(){
            var projectnm = $("#projectnm").val();
            if( projectnm != ''){
              $.ajax({
                url:"subproject_billingregister.php",
                data:{pnm:projectnm},
                type:'POST',
                success:function(data) {
                  var pd = $.trim(data);
                  $("#subprojectid").html(pd);
                }
              });
            }
          })
        </script>
        <script>
          $(document).ready(function() {
            $('#eid').select2();
          });
        </script>
        <script>
          $(function () {
            $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
          });
        </script>
        <script>
          $(function () {
            $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
          });
        </script>

    </body>
</html>
