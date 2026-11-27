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
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -->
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
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../../images/favicon.png" />
      <link href="../../css/startmin.css" rel="stylesheet">
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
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
      <script>
         $(document).ready(function() { 
           startclock ();
         })
      </script>
      <script>
         $(document).ready(function() {
           $('#dlrtbl').DataTable( {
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
                
      </script>
   </head>
   <body>
   iv id="wrapper">
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
                <?php require_once('../../header.php'); // include Header Portion ?>
               <?php require_once('../../menu.php'); // include Menu Portion ?>
         </nav>

         <div id="page-wrapper">
         <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12">
                  <h4 class="page-header mark alert-success p-3">All Journal Expense List</h4>
               </div>
               <div class="col-lg-12 col-md-12">
                  <form name="form" method="get" class="forms-sample">
                     <div class="form-row">
                        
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
                        <div class="form-group col-lg-3 col-md-6 col-xs-6">
                              <label><b>Expense For</b></label>
                              <select name="eid" id="eid" class="form-control ">
                                  <option value="">--Select Employee--</option>
                                  <?php
                                 $pq = "SELECT id,fullname FROM mstr_emp"; 
                                 $pfq=mysqli_query($con,$pq); 
                                 
                                 while ($pgq = mysqli_fetch_object($pfq))
                                         { 
                                     $selected = ( $pgq->id==$_GET['eid'] ? ' selected' : '' );
                                     echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->fullname.'</option>';
                                     // echo '<option value="'. $pgq->id . '">' . $pgq->fullname .'</option>';
                                         }
                                 ?>
                              </select>
                          </div>
                        <div class="form-group col-lg-3 col-md-6 col-xs-6 text-right">
                           <div style="margin-top: 23px;">
                              <input type="submit" id="search"  value="SEARCH" class="btn btn-primary btn-xs">
                              <a href="journallist_report.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                          </div>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
            <!-- /row ends here -->
            <div class ="row">

                 <div class="col-lg-12 col-md-12 col-sm-12">
          <div class="panel panel-default" style="margin-bottom: 0;">
            <div class="panel-heading" style="height: 40px;">
            <?php 
            if(isset($_GET['eid'])){ 
                $emid = $_GET['eid'];
                $date_1 = $_GET['date1'];
                $date_2 = $_GET['date2'];
        ?>  
            <form method="post" class="form-inline" action="downld_journal_reprt.php?eid=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
            </form>
            <form method="post" class="form-inline" action="downld_journal_reprt_xlxs.php?eid=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
            </form>
        <?php } ?>
            </div>
          </div>
            </div>
               <div class="col-lg-12 col-md-12 col-sm-12">
                  <div class="panel-body p-3">
                     <div class="table-responsive">
                        <table id="dlrtbl" class="table table-hover table-bordered" width="100%">
                           <thead>
                              <tr >
                                 <th>Slno</th>
                                 <th>Ref No.</th>
                                 <th>Expense date</th>
                                 <th>Expense Sheet Number</th>
                                 <th>Expense For</th>
                                 <th>Total Amount</th>
                                 <th>Status</th>
                                 <th>Created By</th>
                                 <th>Created On</th>
                                 <th>Operations</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php            
                                 $enteredid=$_SESSION['ERP_SESS_ID'];
                                   //$result = mysqli_query($con,"SELECT * FROM `dolr_pymnt_entry` WHERE status='1' ORDER BY `id` desc ");
                                 $eid = $_GET['eid'];
                                 $date1 = date("Y-m-d", strtotime($_GET['date1']));
                                 $date2 = date("Y-m-d", strtotime($_GET['date2']));
                                 if(isset($_GET['eid'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['eid']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                                     $result = mysqli_query($con,"SELECT mstr_emp.fullname,exp_journal_entry.*  FROM `exp_journal_entry`
                                 LEFT JOIN  mstr_emp ON exp_journal_entry.employee_name = mstr_emp.id
                                 WHERE exp_journal_entry.status='1' AND exp_journal_entry.employee_name=".$eid." AND DATE(exp_journal_entry.`dt`) BETWEEN '$date1' AND '$date2' ORDER BY exp_journal_entry.id desc");
                                   }
                                 else if(isset($_GET['eid']) && $_GET['eid']!= "" ) 
                                 {  
                                 $result = mysqli_query($con,"SELECT mstr_emp.fullname,exp_journal_entry.*  FROM `exp_journal_entry`
                                 LEFT JOIN  mstr_emp ON exp_journal_entry.employee_name = mstr_emp.id
                                 WHERE exp_journal_entry.status='1' AND exp_journal_entry.employee_name=".$eid."  ORDER BY exp_journal_entry.id desc");}
                                   else if($_GET['eid']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                                     $result = mysqli_query($con,"SELECT mstr_emp.fullname,exp_journal_entry.*  FROM `exp_journal_entry`
                                 LEFT JOIN  mstr_emp ON exp_journal_entry.employee_name = mstr_emp.id
                                 WHERE exp_journal_entry.status='1' AND DATE(exp_journal_entry.`dt`) BETWEEN '$date1' AND '$date2'  ORDER BY exp_journal_entry.id desc");
                                   }
                                 else{
                                 $result = mysqli_query($con,"SELECT mstr_emp.fullname,exp_journal_entry.*  FROM `exp_journal_entry`
                                 LEFT JOIN  mstr_emp ON exp_journal_entry.employee_name = mstr_emp.id
                                 WHERE exp_journal_entry.status='1' ORDER BY exp_journal_entry.id desc");
                                 }
                                 $total_results = mysqli_num_rows($result); 
                                 $st=1;
                                 while($fetch=mysqli_fetch_object($result))  
                                 { ?>
                              <tr>
                                 <td><?php  echo $st; ?></td>
                                 <?php           
                                    $empname=mysqli_query($con,"SELECT fullname from `mstr_emp` where id = '$fetch->entered_by' and status='1'");
                                    $fetchempname=mysqli_fetch_object($empname);  ?>
                                 <td><?php echo $fetch->ref_no; ?></td>
                                 <td><?php $dt = $fetch->dt; echo $dt; ?></td>
                                 <td><?php echo $fetch->shtno; ?></td>
                                 <?php
                                    $qry = mysqli_query($con,"SELECT mstr_ref_id,fullname FROM mstr_emp WHERE id='$fetch->employee_name'");
                                               $res = mysqli_fetch_object($qry);
                                               if(mysqli_num_rows($qry) > 0){
                                                 //$prj_co = "mstr_emp";  
                                                 $prj_co = $res->fullname;
                                               }else{
                                                 $qry = mysqli_query($con,"SELECT ref_id,emp_name FROM hr_employee_service_register WHERE id='$fetch->employee_name'");
                                                 $res = mysqli_fetch_object($qry);
                                                 $prj_co = $res->emp_name;
                                               }
                                      //$prj_co=mysqli_query($con,"select fullname from `mstr_emp` where id = '$fetch->employee_name'  and status='1'");
                                     //$fetchprj_co=mysqli_fetch_object($prj_co);
                                     //$prj_co=$fetchprj_co->fullname; 
                                     ?>
                                 <td><?php echo $prj_co; ?></td>
                                 <td>&#x20B9;<?php echo $fetch->total_amount; ?></td>
                                 <td>
                                    <?php                                      										$expfordetail=mysqli_query($con,"SELECT * FROM mstr_emp_type WHERE emp_id='$fetch->employee_name'");										$mstrdata=mysqli_fetch_object($expfordetail);										$emp_type=$mstrdata->emp_type; 										$prj_co=$mstrdata->prj_co; 										$dept_head=$mstrdata->dept_head;										$sql=mysqli_query($con,"SELECT * FROM exp_journal_approval WHERE journal_id='$fetch->id'");										$fetchqapprv=mysqli_fetch_object($sql);										if ($emp_type=="0") {										$sqlqwerty=mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");										$fetchqwerty=mysqli_fetch_object($sqlqwerty);										$frstapprvrid = $fetchqwerty->id;										$frstapprvr = $fetchqwerty->fullname;										$secsqlqwerty=mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");										$secfetchqwerty=mysqli_fetch_object($secsqlqwerty);										$sectapprvrid = $secfetchqwerty->id;										$sectapprvr = $secfetchqwerty->fullname;										}else{										$secsqlqwerty=mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");										$secfetchqwerty=mysqli_fetch_object($secsqlqwerty);										$sectapprvrid = $secfetchqwerty->id;										$sectapprvr = $secfetchqwerty->fullname;										}										if($emp_type=="0" && $fetchqapprv->pro_co_status=="0" && $fetchqapprv->depthd_status=="0" && $fetch->finl_aprvl=='0'){										echo '<span style="color:red">Pending with </b>'; 										echo $frstapprvr;										}										if($emp_type=="0" && $fetchqapprv->pro_co_status=="1" && $fetchqapprv->depthd_status=="0" && $fetch->finl_aprvl=='0'){										echo '<span style="color:red">Pending with </b>'; 										echo $sectapprvr;										}										if($emp_type=="1" && $fetchqapprv->depthd_status=="0" && $fetch->finl_aprvl=='0'){ 										echo '<span style="color:red">Pending with </b>'; 										echo $sectapprvr;										}										if($fetchqapprv->depthd_status=="1" && $fetchqapprv->comm_emp_status=="0" && $fetch->finl_aprvl=='0'){ 										echo '<span style="color:red">Pending with Sasmita Pradhan</b>'; 										}										if($fetch->finl_aprvl=='1'){										echo '<span style="color:green"><b>Approved</b></span';										}										if($fetch->finl_aprvl=='2'){										echo '<span style="color:red"><b>Cancelled</b></span';										}										if($fetch->finl_aprvl=='3'){										echo '<span style="color:red"><b>Rechecked</b></span';										}                                    ?>
                                 </td>
                                 <td><?php  echo  $fetchempname->fullname;  ?></td>
                                 <td><?php $crtd=$fetch->created_on; echo date('Y-m-d',strtotime($crtd)); ?></td>
                                 <th><a href="viewjournalentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b>
                                 </th>
                              </tr>
                              <?php $st++; 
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
            <!-- /row ends here --> 
         </section>
         <?php require_once('../../footer.php'); ?>
   </div>

<!-- /#wrapper -->
 <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->     
        <script src="../../js/startmin.js"></script>
      </div> <!-- /#page-wrapper -->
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
   </div>
   </body>
</html>