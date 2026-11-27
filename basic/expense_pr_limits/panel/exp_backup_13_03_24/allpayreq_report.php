<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>All Journal Expense List : Suryam Group</title>
      <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <link href="../../css/responsive.css" rel="stylesheet">
        <link href="../../css/custom-menu.css" rel="stylesheet">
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
            <!-- Custom CSS -->
            <link href="../../css/startmin.css" rel="stylesheet">
<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../../images/favicon.png" />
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
   </head>
   <body>
      <div id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../../header.php'); // include Header Portion ?>
            <?php require_once('../../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h4 class="page-header alert-success p-3">All Payment Request</h4>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <form name="form" method="get">
                        <div class="form-row">
                           <div class="form-group col-xs-12 col-sm-6 col-lg-3">
                              <label for="pid"><b>Request By</b></label>
                              <select name="rby" id="rby"  class="form-control">
                                 <option value="">--Select Employee--</option>
                                 <?php
                                    $pq = "SELECT id,fullname FROM mstr_emp"; 
                                    $pfq=mysqli_query($con,$pq); 
                                    
                                    while ($pgq = mysqli_fetch_object($pfq))
                                      { 
                                    $selected = ( $pgq->id==$_GET['rby'] ? ' selected' : '' );
                                    echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->fullname.'</option>';
                                      }
                                    ?>
                              </select>
                           </div>
                           <div class="form-group col-xs-12 col-sm-6 col-lg-3">
                              <label for="pid"><b>Request For</b></label>
                              <select name="rfor" id="rfor" class="form-control">
                                 <option value="">--Select Employee--</option>
                                 <?php
                                    $pq = "SELECT id,fullname FROM mstr_emp"; 
                                    $pfq=mysqli_query($con,$pq); 
                                    
                                    while ($pgq = mysqli_fetch_object($pfq))
                                         { 
                                     $selected = ( $pgq->id==$_GET['rfor'] ? ' selected' : '' );
                                     echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->fullname.'</option>';
                                     // echo '<option value="'. $pgq->id . '">' . $pgq->fullname .'</option>';
                                         }
                                    ?>
                              </select>
                           </div>
                           <div class="form-group col-xs-12 col-sm-6 col-lg-2">
                              <label for="frm_dt">From Date</label>
                              <div class='input-group date' id='datetimepicker1'>
                                 <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                                 <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                              </div>
                           </div>
                           <div class="form-group col-xs-12 col-sm-6 col-lg-2">
                              <label for="to_dt">To Date</label>
                              <div class='input-group date' id='datetimepicker2'>
                                 <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                                 <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                              </div>
                           </div>
                           <div class="form-group col-xs-12 col-sm-6 col-lg-2 text-right">
                              <div style="margin-top: 23px;">
                                 <input type="submit" id="search"  value="SEARCH" class="btn btn-primary btn-xs">
                                 <a href="allpayreq_report.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                              </div>
                           </div>
                        </div>
                     </form>
                  </div>
               </div>
               <div class ="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="panel panel-default">
                        <div class="panel-heading" style="height: 40px;">
                           <?php 
                              if(isset($_GET['rfor'])){
                                  $rfor = $_GET['rfor'];
                              $rby = $_GET['rby'];
                                  $date_1 = $_GET['date1'];
                                  $date_2 = $_GET['date2']; 
                              ?>  
                           <form method="post" class="form-inline" action="downld_all_payment_reprt.php?rfor=<?php echo $rfor ?>&rby=<?php echo $rby ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                              <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                           </form>
                           <form method="post" class="form-inline" action="downld_all_payment_reprt_xlxs.php?rfor=<?php echo $rfor ?>&rby=<?php echo $rby ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>">
                              <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                           </form>
                           </br>
                           <?php } ?>
                        </div>
                        <div class="panel-body p-3">
                           <div class="table-responsive">
                              <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                                 <thead>
                                    <tr>
                                       <?php
                                          $session_id =$_SESSION['ERP_SESS_ID']; ?>
                                       <th>Sl. No.</th>
                                       <th>Request No.</th>
                                       <th>Request By</th>
                                       <th>Request for</th>
                                       <th>Request Date</th>
                                       <th>Total Amount</th>
                                       <th>Purpose</th>
                                       <th>Status</th>
                                       <th>Operations</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php            
                                      $enteredid=$_SESSION['ERP_SESS_ID'];
                                      $rfor = $_GET['rfor'];
                                      $rby = $_GET['rby'];
                                          $date1 = date("Y-m-d", strtotime($_GET['date1']));
                                          $date2 = date("Y-m-d", strtotime($_GET['date2']));
                                          //echo $date1;
                                      if(isset($_GET['rfor'])&&$_GET['rfor']!= "" &&isset($_GET['rby'])&&$_GET['rby']!= ""&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['date1']!=""&&$_GET['date2']!=""){
                                          $result = mysqli_query($con,"SELECT x.`id`,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,DATE_FORMAT(x.`req_time`,'%Y-%m-%d')as requestdate,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`is_approve_show`,x.`total_amount`,  a.`fullname`,    b.`pname` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_for`=$rfor AND x.`req_by`=$rby AND DATE(DATE_FORMAT (x.`req_time`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2'  AND x.`status`='1' order by x.`id` desc");
                                      }
                                          else if(isset($_GET['rby'])&&$_GET['rby']!= ""&&isset($_GET['rfor'])&&$_GET['rfor']!= "" ){
                                         $result = mysqli_query($con,"SELECT x.`id`,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,DATE_FORMAT(x.`req_time`,'%Y-%m-%d')as requestdate,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`is_approve_show`,x.`total_amount`,  a.`fullname`,    b.`pname` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_by`=$rby AND x.`req_for`=$rfor AND x.`status`='1' order by x.`id` desc");
                                         }
                                          else if(isset($_GET['rfor'])&&$_GET['rfor']!= "" && $_GET['date1']== ""&& $_GET['date2']== ""){
                                         $result = mysqli_query($con,"SELECT x.`id`,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,DATE_FORMAT(x.`req_time`,'%Y-%m-%d')as requestdate,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`is_approve_show`,x.`total_amount`,  a.`fullname`,    b.`pname` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_for`=$rfor  AND x.`status`='1' order by x.`id` desc");
                                         }
                                      else if(isset($_GET['rby'])&&$_GET['rby']!= ""&& $_GET['date1']== ""&& $_GET['date2']== ""){
                                         $result = mysqli_query($con,"SELECT x.`id`,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,DATE_FORMAT(x.`req_time`,'%Y-%m-%d')as requestdate,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`is_approve_show`,x.`total_amount`,  a.`fullname`,    b.`pname` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND x.`req_by`=$rby  AND x.`status`='1' order by x.`id` desc");
                                         }
                                              
                                          else if(isset($_GET['date1']) && isset($_GET['date2'])&& $_GET['date1']!= ""&& $_GET['date2']!= ""&&$_GET['rfor']== ""&&$_GET['rby']== ""){
                                              $result = mysqli_query($con,"SELECT x.`id`,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,DATE_FORMAT(x.`req_time`,'%Y-%m-%d')as requestdate,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`is_approve_show`,x.`total_amount`,  a.`fullname`,    b.`pname` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND DATE(DATE_FORMAT (x.`req_time`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2'  AND x.`status`='1' order by x.`id` desc");
                                              } 
                                          else if(isset($_GET['rfor'])&&$_GET['rfor']!= "" &&$_GET['rby']== ""&&isset($_GET['date1']) && isset($_GET['date2'])&& $_GET['date1']!= ""&& $_GET['date2']!= "" ){
                                              $result = mysqli_query($con,"SELECT x.`id`,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,DATE_FORMAT(x.`req_time`,'%Y-%m-%d')as requestdate,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`is_approve_show`,x.`total_amount`,  a.`fullname`,    b.`pname` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND DATE(DATE_FORMAT (x.`req_time`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' AND x.`req_for`=$rfor  AND x.`status`='1' order by x.`id` desc");
                                              }   
                                          else if(isset($_GET['rby'])&&$_GET['rby']!= ""&&$_GET['rfor']== ""&&isset($_GET['date1']) && isset($_GET['date2'])&& $_GET['date1']!= ""&& $_GET['date2']!= "" ){
                                              $result = mysqli_query($con,"SELECT x.`id`,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,DATE_FORMAT(x.`req_time`,'%Y-%m-%d')as requestdate,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`is_approve_show`,x.`total_amount`,  a.`fullname`,    b.`pname` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id` AND DATE(DATE_FORMAT (x.`req_time`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' AND x.`req_by`=$rby  AND x.`status`='1' order by x.`id` desc");
                                              }                
                                      else{
                                         $result = mysqli_query($con,"SELECT x.`id`,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,DATE_FORMAT(x.`req_time`,'%Y-%m-%d')as requestdate,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`is_approve_show`,x.`total_amount`,  a.`fullname`,    b.`pname` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b where x.`req_for`=a.`id` AND x.`project_id`=b.`id`  AND x.`status`='1' order by x.`id` desc");
                                      }
                                        //echo"<pre>"; print_r($result); exit;
                                       //  while($row = mysqli_fetch_array($result))
                                       // {
                                       //    print_r($row);exit;
                                       // } 
                                       $total_results = mysqli_num_rows($result); 
                                       $st=1;
                                       while($fetch=mysqli_fetch_object($result))  
                                       { ?>
                                    <tr>
                                       <td><?php echo $st; ?></td>
                                       <td><?php echo $fetch->req_no; ?></td>
                                       <?php
                                          $requestno=$fetch->req_no;
                                          $sqlqwerty=mysqli_query($con,"SELECT x.fullname from `mstr_emp` x ,`exp_payment_request` y where x.id=y.req_by and y.req_no='$requestno' and x.status='1'");
                                          $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                                          ?>
                                       <td><?php  echo $fetchqwerty->fullname; ?></td>
                                       <td><?php echo $fetch->fullname; ?></td>
                                       <!-- <td><?php // if($fetch->req_for_emp_code==0){ echo "NA";}else{ echo $fetch->req_for_emp_code;} ?></td>  -->
                                       <td><?php echo $fetch->requestdate; ?></td>
                                       <td>&#x20B9; <?php echo $fetch->total_amount; ?></td>
                                       <td><?php echo $fetch->purpose; ?></td>
                                       <!-- <td><?php echo $fetch->d_rcr_balnc; ?></td> -->
                                       <td><?php if ($fetch->is_approve_show == 1) { echo "<span style='color: #0f6d69;'>Request Raised</span>"; } if ($fetch->is_approve_show == 2) { echo "<span style='color: #305837bf;'>Awaiting Approval</span>"; }if ($fetch->is_approve_show == 3) { echo "<span style='color: #10e034f7;'>Approved</span>"; }if ($fetch->is_approve_show == 4) { echo "<span style='color: #9da706;'>Hold</span>"; }if ($fetch->is_approve_show == 5) { echo "<span style='color: #af750b;'>Object</span>"; }if ($fetch->is_approve_show == 6) { echo "<span style='color: #ff0000f7;'>Reject</span>"; } ?>
                                       </td>
                                       <td>
                                          <a href="viewpayreq.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                       </td>
                                    </tr>
                                    <?php 
                                       $st++;
                                       }
                                       // Error Message For Record Not Found.
                                       ?>
                                 </tbody>
                              </table>
                           </div>
                           <!-- /.table-responsive -->
                        </div>
                        <!-- panel body ends-->
                     </div>
                  </div>
               </div>
            </section>
            <!-- /row ends here -->
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../../footer.php'); ?>
      </div>
      <script src="../../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->     
        <script src="../../js/startmin.js"></script>
      <!-- /#wrapper -->
      <script>
         $(document).ready(function() {
         $('#rfor').select2();
         });
      </script>
      <script>
         $(document).ready(function() {
         $('#rby').select2();
         });
      </script>
      <script>
         $(function () {
          $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
         });
      </script>
   </body>
</html>