<?php require_once('../../auth.php'); ?>
<!-- ../authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Procurement Request Status: Suryam Group</title>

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
  <style>
         .dataTables_scrollHeadInner {
             width: 100% !important;
             box-sizing: inherit !important;
         }
      </style>
      <!--
         <script>
           $(document).ready(function() {
             startclock ();
             $('#proid').DataTable();
           })
         </script>
         -->
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../../header.php'); // include Header Portion ?>
            <?php require_once('../../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="page-header alert-success p-3">Procurement Order Status</h4>
                  </div>
               </div>

               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <form name="form" method="get" onsubmit="return valid_form();">
                        <div class="form-row">
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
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
                           </div>
                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="frm_dt">From Date</label>
                                 <div class='input-group date' id='datetimepicker1'>
                                    <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="to_dt">To Date</label>
                                 <div class='input-group date' id='datetimepicker2'>
                                    <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="pid"><b>Status</b></label>
                                 <select name="status" id="status" class="form-control">
                                    <option value="">--Select--</option>
                                    <option value="1" <?php if(isset($_GET['status']) && $_GET['status']==1){echo "selected";} ?>>COMPLETE</option>
                                    <option value="2" <?php if(isset($_GET['status']) && $_GET['status']==2){echo "selected";} ?>>PROGRESS</option>
                                    <option value="3" <?php if(isset($_GET['status']) && $_GET['status']==3){echo "selected";} ?>>PENDING</option>
                                    <option value="4" <?php if(isset($_GET['status']) && $_GET['status']==4){echo "selected";} ?>>All</option>
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group text-right">
                                 <div style="margin-top: 23px;">
                                    <input type="submit" id="search" name="search" value="SEARCH" class="btn btn-primary btn-xs">
                                    <a href="new_po_status.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </form>
                  </div>
               </div>
               <div class="row">
                  <!-- Body Starts Here -->    
                  <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>   
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">
                        <div class="panel-heading">

                           <?php 
                              if(isset($_GET['search'])){
                                  if(isset($_GET['project_id'])){
                                  $project_id = $_GET['project_id'];
                                  }else{
                                  $project_id ="";  
                                  }
                                  if(isset($_GET['date1'])){
                                  $date_1 = $_GET['date1'];
                                  }else{
                                  $date_1 ="";  
                                  }
                                  if(isset($_GET['date2'])){
                                  $date_2 = $_GET['date2'];
                                  }else{
                                  $date_2 ="";  
                                  }
                                  if(isset($_GET['status'])){
                                  $status = $_GET['status'];
                                  }else{
                                  $status ="";  
                                  }
                              ?>
                             <div class="form-row"> 
                               <form method="post" class="mr-3" action="downld_po_status_reprt.php?project_id=<?php echo $project_id;?>&date1=<?php echo $date_1;?>&date2=<?php echo $date_2;?>&status=<?php echo $status;?>&type=1"> 
                                 <input type="submit" name="smtdown_treport" value="PDF" class="btn btn-warning fw-bolder">
                              </form>

                              <form method="post" class="form-inline" action="downld_po_status_reprt_xlxs.php?project_id=<?php echo $project_id;?>&date1=<?php echo $date_1;?>&date2=<?php echo $date_2;?>&status=<?php echo $status;?>&type=1">
                                 <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success fw-bolder">
                              </form>
                           </div>
                           <?php }?>
                             
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body p-1">
                           <div class="table-responsive">
                              <table id="dlrtbl" class="table table-striped table-hover table-bordered w-100">
                                 <thead>
                                    <tr>
                                       <th>Sl. No</th>
                                       <th>PO No</th>
                                       <th>Date</th>
                                       <th>Project</th>
                                       <th>Complete Date</th>
                                       <th>Ageing</th>
                                       <th>Status</th>
                                       <th>Details</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       if(isset($_GET['search'])){
                                       // $project_id = $_GET['project_id'];
                                       // $date1 = date("Y-m-d", strtotime($_GET['date1']));
                                       // $date2 = date("Y-m-d", strtotime($_GET['date2']));
                                       if(isset($_GET['project_id']) && $_GET['project_id']!=''){
                                       $project_id=$_GET['project_id'];
                                       $srch_pct_id="x.prj_id='$project_id'";
                                       }else{
                                       $srch_pct_id="1=1";   
                                       }
                                       if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                                       $date1=$_GET['date1'];
                                       $date2=$_GET['date2'];
                                       $dtstmt="AND DATE(x.created_on) BETWEEN '$date1' AND '$date2'";
                                       }else{
                                       $dtstmt="AND 1=1";
                                       }
                                       $sql="SELECT x.po_no, x.created_on, x.prj_id, y.*, z.material_name as mat, a.pname FROM prj_po_order x, prj_dispatch_initial_po_material y, prj_material z, prj_project a WHERE x.po_no=y.po_no AND y.modl_id=z.id AND x.prj_id=a.id AND $srch_pct_id $dtstmt GROUP BY x.po_no ORDER BY x.po_no asc";
                                       
                                       $result = mysqli_query($con,$sql);
                                       }
                                       else // For Normal
                                       {
                                       $sql="SELECT x.po_no, x.created_on, x.prj_id, y.*, z.material_name as mat, a.pname FROM prj_po_order x, prj_dispatch_initial_po_material y, prj_material z, prj_project a WHERE x.po_no=y.po_no AND y.modl_id=z.id AND x.prj_id=a.id GROUP BY x.po_no ORDER BY x.po_no asc";
                                       
                                       $result = mysqli_query($con,$sql); 
                                       
                                       } 
                                       $i = 1;
                                       
                                       while($nwobj = mysqli_fetch_object($result)) {
                                       
                                       
                                       $qrt1 = mysqli_query($con,"SELECT SUM(ordr_qty) as ttl_ordr FROM prj_dispatch_initial_po_material WHERE po_no = '$nwobj->po_no' ");
                                       $ftc2 = mysqli_fetch_object($qrt1);
                                       
                                       $qrt2 = mysqli_query($con,"SELECT SUM(dispatched_qty) as ttl_disp FROM prj_dispatch_initial_po_material WHERE po_no = '$nwobj->po_no'");
                                       $ftc1 = mysqli_fetch_object($qrt2);
                                       
                                       if(isset($_GET['status']) && $_GET['status']!="" && $_GET['status']!=4){
                                       if($_GET['status']==1){
                                       $srch_status=$ftc1->ttl_disp>=$ftc2->ttl_ordr;
                                       }
                                       if($_GET['status']==2){
                                       $srch_status=$ftc1->ttl_disp<$ftc2->ttl_ordr && $ftc1->ttl_disp!=0;
                                       }
                                       if($_GET['status']==3){
                                       $srch_status=$ftc1->ttl_disp==0;
                                       }
                                       }else{
                                       $srch_status="1=1";   
                                       }
                                       //echo $srch_status;
                                       if($srch_status){
                                       //echo $srch_status;
                                       ?>
                                    <tr class="cont">
                                       <td><?php echo $i;?></td>
                                       <td><?php echo $nwobj->po_no; ?></td>
                                       <td><?php echo $nwobj->created_on; ?></td>
                                       <td><?php echo $nwobj->pname; ?></td>
                                       <td>
                                          <?php
                                             $qry3 = mysqli_query($con,"SELECT x.created_on FROM prj_dispatch x, prj_dispatch_initial_po_material y WHERE y.po_no = '$nwobj->po_no' AND x.`unique_id` = y.`unique_id` ORDER BY x.created_on DESC LIMIT 1 ");
                                             $ftc3 = mysqli_fetch_object($qry3);
                                             
                                             if(isset($ftc3->created_on)){echo $ftc3->created_on;}else{echo '';}
                                             ?>
                                       </td>
                                       <td>
                                          <?php
                                             if(isset($nwobj->created_on) && isset($ftc3->created_on)){
                                                 $start_dte = strtotime($nwobj->created_on);
                                                 $end_dte = strtotime($ftc3->created_on);
                                                 $sec = $end_dte-$start_dte;
                                                 $res = ceil($sec/86400);
                                                 
                                                     echo $res." days";
                                                 }else{
                                                     $start_dte = strtotime($nwobj->created_on);
                                                     $enddate=date('Y-m-d H:i:s');
                                                     $end_dte = strtotime($enddate);
                                                     $sec = $end_dte-$start_dte;
                                                     $res = ceil($sec/86400);
                                                         echo $res." days";
                                                     //echo '';
                                                 }
                                             ?>
                                       </td>
                                       <td>
                                          <?php  
                                             if($ftc1->ttl_disp>=$ftc2->ttl_ordr){
                                             echo "<b id='green' style='color:green;font-weight:bold;'>" ."Completed"."</b>"; 
                                             }elseif($ftc1->ttl_disp<$ftc2->ttl_ordr && $ftc1->ttl_disp!=0){
                                             echo "<b id='orange' style='color:orange;font-weight:bold;'>" ."Progress"; 
                                             } elseif($ftc1->ttl_disp==0) { echo "<b id='red' style='color:red;font-weight:bold;'>" ."Pending"; 
                                             } 
                                             ?>
                                       </td>
                                       <td nowrap>
                                          <a href="powise_report.php?po=<?php echo $nwobj->po_no; ?>&dt=<?php echo $nwobj->created_on; ?>&pid=<?php echo $nwobj->prj_id; ?>" style="text-decoration:none;" class="btn btn-info btn-xs">
                                          <b>Details</b>
                                          </a>
                                       </td>
                                    </tr>
                                    <?php $i++;} } ?>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                        <!-- /.panel-body -->
                     </div>
                     <!-- /.panel -->
                  </div>
                  <!-- //Body Ends Here -->      
               </div>
            </section>
         </div><!-- /#page-wrapper -->
         
         <?php // Error Message For Record Not Found.
            if(isset($Error_message))
              {
            echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
              }
            ?>
         <center> <?php require_once('../../footer.php'); ?> </center>
      </div>
      <!-- /#wrapper -->
      <script>
         $(document).ready(function() {
         $('#project_id').select2();
         });
      </script>
      <script>
         $(function () {
          $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
         });
      </script>
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
   </body>
</html>