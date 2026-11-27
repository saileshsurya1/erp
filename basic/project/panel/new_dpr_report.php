<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>DPR Work Report : Suryam Group</title>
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
         $(function () {
          $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
         });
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
           var emp_name = document.getElementById('emp_name').value;
           
             if(emp_name==""){
               alert("Please Enter Name.")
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
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color:#2e5f77;">
            <?php require_once('../../header.php'); // include Header Portion ?>
            <?php require_once('../../menu.php'); // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
                <div class="row">
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="page-header alert-success p-3">DPR Work Report</h4>
                 </div>
               </div>
               <div class="row">
                  <!-- Body Starts Here -->  
                  <form name="form" method="get" class="forms-sample" onsubmit="return valid_form();">
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-lg-3 col-md-3 col-sm-6">
                           <div class="form-group">
                              <label for="date">Date</label>
                              <div class='input-group date' id='datetimepicker1'>
                                 <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['dpr_date']) ? $_GET['dpr_date'] : '' ?>" name="dpr_date" id="dpr_date" required>
                                 <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                              </div>
                           </div>
                        </div>
                        <?php 
                           if(isset($_GET['dpr_date'])){
                               
                               $dpr_date=$_GET['dpr_date'];
                               if(isset($_GET['emp_name'])){
                                   $emp_id=$_GET['emp_name'];
                               }else{
                                   $emp_id="";
                               }
                           ?>
                        <div class="col-lg-3 col-md-3 col-sm-6">
                           <div class="form-group">
                              <label for="date">Employee Name</label>
                              <div id='datetimepicker1'>
                                 <select name="emp_name" id="emp_name" class="form-control">
                                    <option value="">--Select Employee--</option>
                                    <?php
                                       $pq = "SELECT id,fullname FROM mstr_emp WHERE `status`='1' and `id` IN ('124','121','99','159','146','182','217','126','181','179','96','131','122','21','95','119','115','130','139','233','234','235','106','145','204','135','103','110','236','205','111','114','156','169','128','144','163','240','161','241','109','242','230','138','136','149','38','94','244','154','116','108','150','98','89','152','118','171','155','105','88','120','64','66','249','212','180','252','170','153','185','253','206','184','186','192','188','224','258','259','260','261','262','209','208','210','211','228','202','265','266','222','221','199','269','134','215')"; 
                                       $pfq=mysqli_query($con,$pq); 
                                       
                                       while ($pgq = mysqli_fetch_object($pfq))
                                            { 
                                        $selected = ( $pgq->id==$_GET['emp_name'] ? ' selected' : '' );
                                        echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->fullname.'</option>';
                                            }
                                       ?>
                                 </select>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                           <div class="form-group text-right">
                              <div style="margin-top: 23px;">
                                 <input type="submit" id="search" name="search" value="SEARCH" class="btn btn-primary btn-xs">
                                 <a href="new_dpr_report.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                              </div>
                           </div>
                        </div>
                        <?php }else{?>
                        <input type="submit" id="search" value="Get Details" class="btn btn-success btn-xs" style="margin-top:23px;">
                        <?php }?>                       
                     </div>
                  </form>
                  <?php 
                     if(isset($_GET['dpr_date'])) // Show only if `search` is made
                     { 
                         if(isset($_GET['emp_name'])){
                             $emp_id=$_GET['emp_name'];
                         }else{
                             $emp_id="";
                         }
                     
                     ?>
                  <div class="row">
                     <!-- Body Starts Here -->    
                     <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>   
                     <div class="col-lg-12">
                        <div class="panel panel-default">
                           <div class="panel-heading">
                              
                                 <?php 
                                    if(isset($_GET['emp_name'])){
                                        $emp_id=$_GET['emp_name'];
                                        $dpr_date=$_GET['dpr_date'];
                                    ?>
                                 <div class="form-row"> 
                                     <form method="post" class="mr-3" action="downld_dpr_reprt.php?dpr_date=<?php echo $dpr_date; ?>&emp_name=<?php echo $emp_id; ?>"> 
                                          <input type="submit" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs fw-bolder">
                                       </form>
                                    <form method="post" class="form-inline" action="downld_dpr_reprt_xlxs.php?dpr_date=<?php echo $dpr_date; ?>&emp_name=<?php echo $emp_id; ?>;">
                                       <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs fw-bolder">
                                    </form>
                                 </div>

                           
                                 <?php }else if(isset($_GET['dpr_date'])){
                                    $dpr_date=$_GET['dpr_date'];
                                    ?>
                                 <div class="form-row"> 
                                    <form method="post" class="mr-3" action="downld_dpr_reprt.php?dpr_date=<?php echo $dpr_date;?>&emp_name="> 
                                          <input type="submit" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs fw-bolder">
                                       </form>
                                   <form method="post" class="form-inline" action="downld_dpr_reprt_xlxs.php?dpr_date=<?php echo $dpr_date;?>&emp_name=">
                                          <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs fw-bolder">
                                       </form>
                                 </div>

                                 <?php }?>
                              
                           </div>
                           <!-- /.panel-heading -->
                           <div class="panel-body p-1">
                              <div class="table-responsive">
                                 <table class="table table-striped table-bordered w-100" id="dlrtbl">
                                    <thead>
                                       <tr>
                                          <th>Sl. No.</th>
                                          <th>Employee Name</th>
                                          <th>DPR Status</th>
                                          <th>Store DPR Status</th>
                                          <th>Site Visit DPR Status</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php  
                                          $dpr_date = $_GET['dpr_date'];
                                          //echo $dpr_date;
                                          
                                          // $dpr_dt = mysqli_query($con,"SELECT DATE(`created_on`) as dtdpr FROM `prj_dpr_work`" );
                                          // $fetchdt = mysqli_fetch_object($dpr_dt);
                                          // $new_dt = $fetchdt->dtdpr;
                                          if($emp_id!="" && $dpr_date!=""){
                                          
                                          $dpr_emp_id = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' and `id`='$emp_id'");
                                          
                                          }else{
                                          
                                          $dpr_emp_id = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1' and `id` IN ('124','121','99','159','146','182','217','126','181','179','96','131','122','21','95','119','115','130','139','233','234','235','106','145','204','135','103','110','236','205','111','114','156','169','128','144','163','240','161','241','109','242','230','138','136','149','38','94','244','154','116','108','150','98','89','152','118','171','155','105','88','120','64','66','249','212','180','252','170','153','185','253','206','184','186','192','188','224','258','259','260','261','262','209','208','210','211','228','202','265','266','222','221','199','269','134','215')"); 
                                          }
                                          $sl=1;
                                          
                                              while($fetch_name = mysqli_fetch_object($dpr_emp_id))
                                              {
                                          
                                              $empid = $fetch_name->id;
                                              //echo $empid;
                                          
                                              $dpr_status="SELECT count(*) as `dpr_total` FROM `prj_dpr_work` WHERE `report_submit_by`=$empid AND DATE(`created_on`) = '$dpr_date'" ;
                                              $dpr_status1="SELECT count(*) as `dpr_total` FROM `prj_store_dpr_work` WHERE `report_submit_by`=$empid AND DATE(`created_on`) = '$dpr_date'" ;
                                              $dpr_status2="SELECT count(*) as `dpr_total` FROM `prj_site_dpr_work` WHERE `report_submit_by`=$empid AND DATE(`created_on`) = '$dpr_date'" ;
                                          
                                              //echo "SELECT count(*) as `dpr_total` FROM `prj_dpr_work` WHERE `report_submit_by`=$empid AND DATE(`created_on`) = '$dpr_date'";
                                          
                                              $dpr_qry = mysqli_query($con,$dpr_status);
                                              $dpr_qry1 = mysqli_query($con,$dpr_status1);
                                              $dpr_qry2 = mysqli_query($con,$dpr_status2);
                                              $fetch_qry = mysqli_fetch_object($dpr_qry);
                                              $fetch_qry1 = mysqli_fetch_object($dpr_qry1);
                                              $fetch_qry2 = mysqli_fetch_object($dpr_qry2);
                                              $stats = $fetch_qry->dpr_total;
                                              $stats1 = $fetch_qry1->dpr_total;
                                              $stats2 = $fetch_qry2->dpr_total;
                                          
                                              ?>
                                       <tr>
                                          <td><?php echo $sl; ?></td>
                                          <td><?php echo $fetch_name->fullname; ?></td>
                                          <td><?php  if ( $stats > 0) { echo "<b style='color:green;'>Yes</b>" ; }else{echo "<b style='color:red;'>No</b>" ;} ?></td>
                                          <td><?php  if ( $stats1 > 0) { echo "<b style='color:green;'>Yes</b>" ; }else{echo "<b style='color:red;'>No</b>" ;} ?></td>
                                          <td><?php  if ( $stats2 > 0) { echo "<b style='color:green;'>Yes</b>" ; }else{echo "<b style='color:red;'>No</b>" ;} ?></td>
                                       </tr>
                                       <?php 
                                          $sl++;
                                          }?>          
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <?php }?>
                  <!-- /.table-responsive -->
                  <!-- //Body Ends Here -->        
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
   
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
      <script>
         $(document).ready(function() {
         $('#emp_name').select2();
         });
      </script>
   </body>
</html>