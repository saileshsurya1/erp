<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>COMPLAIN REGISTER :: Suryam Group</title>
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
            // scrollY: 400,
            // scrollX: true,
             deferRender:true,
             scrollCollapse: true,
            scroller:       true,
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
    var sub_module = "CMC All Complaint Register";
    var module_dtls = "maintenance/register_complaint.php";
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

    // ===== Initialize DataTable with Activity Logging =====
    $('#dlrtbl').DataTable({
      dom: 'lBfrtip',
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

        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
        <div class="row">
                    <div class="col-lg-12">
        <h4 class="page-header mark  alert-success p-3">ALL COMPLAIN REGISTER</h4>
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
                              $selected = ( $pgq->id==$_GET['subproject'] ? ' selected' : '' );
                              echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->spname.'</option>';
                            }
                          } ?>
                        </select>
                      </div>
                    </div>
                    <div class="form-group col-lg-3 col-md-6 col-xs-6">
                      <label><b>Responsible Person</b></label>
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
                          <label for="pid"><b>Status</b></label>
                           <select name="status" id="status" class="form-control mycng">
                            <option value="">Select Type</option>
                            <option value="1" <?=$_GET['status'] == '1' ? ' selected="selected"' : '';?>>Pending</option>
                            <option value="5" <?=$_GET['status'] == '5' ? ' selected="selected"' : '';?>>Solved</option>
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
                        <a href="register_complaint.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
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
                         <div style="float: right;">
<h6><b style="color:#2cc9c2;">Total Complains : <?php $ob = mysqli_query($con,"SELECT COUNT(*) as `num` from  `main_complaints` ");
                       $fetch_num = mysqli_fetch_object($ob);
                  echo $ob = $fetch_num->num; ?> </b> &nbsp;&nbsp;&nbsp;&nbsp; <b style="color:green;">Solved : <?php $ob1 = mysqli_query($con,"SELECT COUNT(*) as `num` from  `main_complaints`  WHERE `complaint_status`= '1' ");
                       $fetch_num1 = mysqli_fetch_object($ob1);
  echo $ob1 = $fetch_num1->num; ?></b> &nbsp;&nbsp;&nbsp;&nbsp; <b style="color:red;">Pending : <?php $ob2 = mysqli_query($con,"SELECT COUNT(*) as `num` from  `main_complaints`  WHERE `complaint_status`= '5' ");
                       $fetch_num2 = mysqli_fetch_object($ob2);
  echo $ob2 = $fetch_num2->num; ?> </b></h6>
  </div>
                    
                        <div class="col-lg-4">
                                 <?php 
                      if(isset($_GET['eid'])){ 
                     
                      $projectnm = $_GET['projectnm'];
                      $subproject = $_GET['subproject'];
                      
                      $emid = $_GET['eid'];
                      $hiddt = $_GET['hiddt'];
                      $date_1 = $_GET['date1'];
                      $date_2 = $_GET['date2'];
                      $status = $_GET['status'];
                    ?>  
<form method="post" class="form-inline" action="downld_complaint_reprt.php?projectnm=<?php echo $projectnm ?>&subproject=<?php echo $subproject ?>&eid=<?php echo $emid ?>&status=<?php echo $status ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>&hiddt=<?php echo $hiddt ?>"> 
                        <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                      </form>
                      <form method="post" class="form-inline" action="downld_complaint_reprt_xlxs.php?projectnm=<?php echo $projectnm ?>&subproject=<?php echo $subproject ?>&eid=<?php echo $emid ?>&status=<?php echo $status ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>&hiddt=<?php echo $hiddt ?>"> 
                        <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                      </form>
                  <?php } ?>  
                        </div>
                      </div>
              <!-- /.panel-heading -->
              <div class="panel-body">

                <div class="table-responsive">
                  <table id="dlrtbl" class="table table-striped">
                   
                    <thead>

                      <tr> 
                        <th>SLNO</th>
                        <th>DOI</th>
                        <th>Responsible Person</th>
                        <th>Project Name</th>
                        <th>Subproject Name</th>
                        <th>State Name</th>
                        <th>District Name</th>
                        <th>Block Name</th>
                        <th>Grampampanchayat Name</th>
                        <th>Village Name</th>
                        <th>Habitat Name</th>
                        <th>Complain Details</th>
                        <th>Major Problem</th>
                        <th>Ticket Number</th>

                         <th>TAT</th>
                        <th>Status</th>
                       
                        <th>Solve Date</th>
                      </tr> 
                    </thead>

                    <tbody>
                      <?php
    //                   $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `main_complaints` WHERE `status`='1'");

    // $total_pages = mysqli_fetch_array($query);
    // $total_pages = $total_pages['num'];
    
    // $limit = 15;                                 // How many items to show per page    
    
    // if(isset($_GET['page'])) { 
    //     $page = $_GET['page'];
    // } else {
    //     $page = 0;
    // }
    
    // if($page) 
    //     $start = ($page - 1) * $limit;          // First item to display on this page
    // else
    //     $start = 0;                             // If no page var is given, set start to 
   
    // /* Setup page vars for display. */
    // if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
    // $prev = $page - 1;                          // Previous page is page - 1
    
    // $first_number = $prev+1;                    // Mid Portion 
    // $showing_limit = $first_number+2;           // Pagination
    
    // $next = $showing_limit + 1;                 // Next page is page + 1
    
    // $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
    // $last_number = $lastpage-2;

    // $pagination = "";

    // if($lastpage > 1)
    // {   
    //     $pagination .= "<div class=\"pagination\">";
       
    //     // Previous button
    //     if ($page > 1) 
    //      {
    //         $pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
    //         $pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
    //      }
    //     else
    //      {
    //         $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
    //         $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 

    //      }
        
        
    //     if ($page > $last_number)
    //          {
    //               for($i = $last_number; $i <= $last_number+2; $i++)
             
    //             {
    //               $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
    //             }
    //          }
        
    //     else
    //       {
    //              for($i = $first_number; $i <= $showing_limit; $i++)
             
    //             {
    //              $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
    //             }
    //       }
        
    //     // Next button
    //     if ($page < $last_number)
    //         {
    //         $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
    //         $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
    //         }
    //     else
    //         {
    //         $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
    //         $pagination.= "<span class=\"disabled\">Last »|</span>";
    //         }
        
      
    //    $pagination.= "</div>\n";       
    // }
                          $whrcon=""; 
                          
                          if ($_GET['projectnm']) {
                            $projectnm = $_GET['projectnm'];
                            $whrcon .=" AND x.costcent='".$projectnm."' ";
                          }
                          if ($_GET['subproject']) {
                            $subproject = $_GET['subproject'];
                            $whrcon .=" AND x.sub_proj='".$subproject."' ";
                          }
                        
                          if ($_GET['eid']) {
                            $eid = $_GET['eid'];
                            $whrcon .=" AND k.cmplnt_assignedto='".$eid."' ";
                          }
                          if ($_GET['status']) {
                            $status = $_GET['status'];
                            $whrcon .=" AND x.complaint_status='".$status."' ";
                          }
                          if ($_GET['date1'] && $_GET['date1']) {
                            $date1 = date("Y-m-d", strtotime($_GET['date1']));
                            $date2 = date("Y-m-d", strtotime($_GET['date2']));
                            $whrcon .="  AND DATE(x.`created_on`) BETWEEN '$date1' AND '$date2' ";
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
                           $status = $_GET['status'];
                          $eid = $_GET['eid'];
                          $date1 = date("Y-m-d", strtotime($_GET['date1']));
                          $date2 = date("Y-m-d", strtotime($_GET['date2']));
    
                          if($hiddt!=''){  
 $result = mysqli_query($con,"SELECT x.*,y.pname,c.spname,z.sname as status ,e.sname,f.distname,g.blockname,h.gpname,i.villagename,j.cname , k.cmplnt_assignedto FROM `main_complaints` x, `prj_project` y, `mstr_status` z,`prj_subproject` c ,`prj_state` e ,`prj_district` f,`prj_block` g,`prj_gpanchayat` h,`prj_village` i,`main_complain_mstr` j ,`main_complaints_assigned_to` k WHERE x.`costcent`= y.`id` AND x.`sid`=e.`id` AND x.`did`=f.`id` AND x.`bid`=g.`id`  AND x.`gpid`=h.`id` AND x.`vid`=i.`id` AND x.`complaint_status`= z.`id` AND x.`cid`=j.`id` AND x.`sub_proj`=c.`id` AND x.`status`='1' AND x.`ticket_number`=k.`ticket_number` " . $whrcon . "  GROUP BY `ticket_number` ORDER BY x.`created_on` DESC ");
                          }
                          else{
  $result = mysqli_query($con,"SELECT x.*,y.pname,c.spname,z.sname as status ,e.sname,f.distname,g.blockname,h.gpname,i.villagename,j.cname , k.cmplnt_assignedto FROM `main_complaints` x, `prj_project` y, `mstr_status` z,`prj_subproject` c ,`prj_state` e ,`prj_district` f,`prj_block` g,`prj_gpanchayat` h,`prj_village` i,`main_complain_mstr` j ,`main_complaints_assigned_to` k WHERE x.`costcent`= y.`id` AND x.`sid`=e.`id` AND x.`did`=f.`id` AND x.`bid`=g.`id`  AND x.`gpid`=h.`id` AND x.`vid`=i.`id` AND x.`complaint_status`= z.`id` AND x.`cid`=j.`id` AND x.`sub_proj`=c.`id` AND x.`status`='1' AND x.`ticket_number`=k.`ticket_number`  GROUP BY `ticket_number` ORDER BY x.`created_on`");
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
                    <td><?php echo $create = date('Y-m-d', strtotime($fetch->created_on)); ?></td>

        <td>
          <?php
            $qry = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `main_complaints_assigned_to` x, `mstr_emp` y WHERE x.`cmplnt_assignedto`= y.`id` AND x.`ticket_number`= '$fetch->ticket_number' AND x.`cmplnt_assignedto`!=".$fetch->complaintby_id);

            $a = 1;
            while($fch = mysqli_fetch_object($qry)) {
              echo $a.". ".$fch->fullname."</br>";
              $a++;
            }
          ?>
        </td>
       
            <td><?php echo $fetch->pname; ?></td>
            <td><?php echo $fetch->spname; ?></td>
            <td><?php echo $fetch->sname; ?></td>
            <td><?php echo $fetch->distname; ?></td>
            <td><?php echo $fetch->blockname; ?></td>
            <td><?php echo $fetch->gpname; ?></td>
            <td><?php echo $fetch->villagename; ?></td>
            <td><?php echo $fetch->hid; ?></td>

            <td><?php echo $fetch->complaint; ?></td>

            <td><?php  
        //     $efgq=mysqli_query($con,"SELECT cname FROM main_complain_mstr WHERE id= '$fetch->cid'");
        // $ghia= mysqli_fetch_object($efgq);
        // $ijkl= $ghia->cname;

            echo $fetch->cname; ?></td>
             <td><?php echo $fetch->ticket_number; ?></td>
            <td><?php echo "$fetch->clsdur".' Days'; ?></td>
            <td><?php //echo $fetch->complaint_status; 
             if ($fetch->complaint_status==1) 
                              {
                              echo  $status="<h5><span class='label label-danger'>Pending</span></h5>";
                              }
                           if ($fetch->complaint_status==5) 
                              {
                               echo  $status="<h5><span class='label label-success'>Solved</span></h5>";
                              }
                       ?></td>        

<!--             <td><span style="color: #ff0000; font-weight: bold;"><?php echo $fetch->status; ?></span></td>
 -->                         

            <td>
                <?php
                      $fthclsdt = mysqli_query($con, "SELECT `created_on` FROM `main_sitereports` WHERE `ticket_number`='$fetch->ticket_number' AND `complaint_status`='5' ORDER BY `created_on` DESC");
                     $getclsdt = mysqli_fetch_object($fthclsdt);
                      $count = mysqli_num_rows($fthclsdt);
                      if ($getclsdt== TRUE) {
                        echo date("Y-m-d", strtotime($getclsdt->created_on));
                      }else{
                        "";
                      }
                ?>
            </td>
    </tr>
<?php $i++; } ?>
             </tbody>
            </table>
          </div>
           <?php // Error Message For Record Not Found.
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
                url:"subproject_nmregister.php",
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
