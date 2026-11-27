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
            </div>
            <!-- /row ends here -->
            <div class ="row">

                 <div class="col-lg-12 col-md-12 col-sm-12">
          <div class="panel panel-default" style="margin-bottom: 0;">
            <div class="panel-heading" style="height: 40px;">
           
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
                                 <th>Expense For</th>
                                 <th>Total Amount</th>
                                 <th>Status</th>
                                 <th>Coordinator</th>
                                 <th>Apprv Date</th>
                                 <th>Dept head</th>
                                 <th>Apprv Date</th>
                                 <th>Commercial Emp</th>
                                 <th>Apprv Date</th>
                                 <th>Commercial Head</th>
                                 <th>Apprv Date</th>
                                 <th>Finance Emp</th>
                                 <th>Apprv Date</th>
                                 <th>Finance Head</th>
                                 <th>Apprv Date</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php            
                                 $enteredid=$_SESSION['ERP_SESS_ID'];
                                 $result = mysqli_query($con,"SELECT e.`id`,e.`ref_no`,e.`employee_name`,e.`total_amount`,e.`dt`,e.`apprvl_stg`,e.`finl_aprvl`,a.* FROM `exp_journal_entry` e INNER JOIN `exp_journal_approval` a ON e.`id`= a.`journal_id` ORDER BY e.`id` DESC");
                                 
                                 $total_results = mysqli_num_rows($result); 
                                 $st=1;
                                 while($fetch=mysqli_fetch_object($result))  
                                 { ?>
                              <tr>
                                 <td><?php  echo $st; ?></td>
                                 
                                 <td><?php echo $fetch->ref_no; ?></td>
                                 <td><?php $dt = $fetch->dt; echo $dt; ?></td>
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
                                     ?>
                                 <td><?php echo $prj_co; ?></td>
                                 <td>&#x20B9;<?php echo $fetch->total_amount; ?></td>
                                 <td>
                                  <?php           
                                  if($fetch->apprvl_stg=='1'){
                                      echo '<span style="color:red"><b>Pending</b>(Project Coordinator)</span>'; 
                                   }else if($fetch->apprvl_stg=='2' && $fetch->finl_aprvl=='0'){
                                      echo '<span style="color:red"><b>Pending</b>(Department Head)';
                                   }else if($fetch->apprvl_stg=='3' && $fetch->finl_aprvl=='0'){
                                      echo '<span style="color:red"><b>Pending</b>(Commercial Employee)</span>';
                                   }else if($fetch->apprvl_stg=='4' && $fetch->finl_aprvl=='0'){
                                      echo '<span style="color:red"><b>Pending</b>(Commercial Head)<span>';
                                   }else if($fetch->apprvl_stg=='5' && $fetch->finl_aprvl=='0'){
                                      echo '<span style="color:red"><b>Pending</b>(Financial Employee)<span>';
                                   }else if($fetch->apprvl_stg=='6' && $fetch->finl_aprvl=='0'){
                                      echo '<span style="color:red"><b>Pending</b>(Financial Head)';
                                   }else if($fetch->finl_aprvl=='1'){
                                      echo '<span style="color:green"><b>Approved</b></span';
                                   }  ?>
                                  </td>
                                 <td><?php           
                                    $empname=mysqli_query($con,"SELECT fullname from `mstr_emp` where id = '$fetch->pro_co_id' and status='1'");
                                    $fetchempname=mysqli_fetch_object($empname);
                                    if ($fetch->pro_co_id!="0") {
                                       echo $fetchempname->fullname;
                                    }else{
                                       echo "NA";
                                    }   
                                      ?></td>
                                    <td><?php echo $fetch->pro_co_appv_dt; ?></td>
                                    
                                 <td><?php           
                                    $dhempname=mysqli_query($con,"SELECT fullname from `mstr_emp` where id = '$fetch->depthd_id' and status='1'");
                                    $dhfetchempname=mysqli_fetch_object($dhempname);
                                    if ($fetch->depthd_id!="0") {
                                       echo $dhfetchempname->fullname;
                                    }else{
                                       echo "NA";
                                       
                                    }
                                      ?></td>
                                    <td><?php echo $fetch->depthd_appv_dt; ?></td>
                                 <td>
                                    <?php           
                                    $comm_empempname=mysqli_query($con,"SELECT fullname from `mstr_emp` where id = '$fetch->comm_emp_id' and status='1'");
                                    $comm_empfetchempname=mysqli_fetch_object($comm_empempname);
                                    if ($fetch->comm_emp_id!="0") {
                                    echo $comm_empfetchempname->fullname;
                                    }else{
                                       echo "NA";
                                       
                                    }
                                      ?>
                                    </td>
                                    <td><?php echo $fetch->comm_hd_appv_dt; ?></td>
                                 <td>
                                    <?php           
                                    $comm_hdempname=mysqli_query($con,"SELECT fullname from `mstr_emp` where id = '$fetch->comm_hd_id' and status='1'");
                                    $comm_hdfetchempname=mysqli_fetch_object($comm_hdempname);
                                    if ($fetch->comm_hd_id!="0") {
                                    echo $comm_hdfetchempname->fullname;
                                    }else{
                                       echo "NA";
                                       
                                    }
                                      ?>
                                    </td>
                                    <td><?php echo $fetch->comm_hd_appv_dt; ?></td>
                                 <td>
                                    <?php           
                                    $fin_empempname=mysqli_query($con,"SELECT fullname from `mstr_emp` where id = '$fetch->fin_emp_id' and status='1'");
                                    $fin_empfetchempname=mysqli_fetch_object($fin_empempname);
                                    if ($fetch->fin_emp_id!="0") {
                                    echo $fin_empfetchempname->fullname;
                                    }else{
                                       echo "NA";
                                       
                                    }
                                      ?>
                                    </td>
                                    <td><?php echo $fetch->fin_emp_appv_dt; ?></td>
                                 <td>
                                    <?php           
                                    $fin_hdempname=mysqli_query($con,"SELECT fullname from `mstr_emp` where id = '$fetch->fin_hd_id' and status='1'");
                                    $fin_hdfetchempname=mysqli_fetch_object($fin_hdempname);
                                    if ($fetch->fin_hd_id!="0") {
                                    echo $fin_hdfetchempname->fullname;
                                    }else{
                                       echo "NA";
                                       
                                    }
                                      ?>
                                    </td>
                                    <td><?php echo $fetch->fin_hd_appv_dt; ?></td>
                                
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