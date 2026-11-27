<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>CS Request Details : Suryam Group</title>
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
                     <h4 class="page-header alert-success p-3">CS Request Report</h4>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <form name="form" method="get" onsubmit="return valid_form();">
                        <div class="form-row">
                           <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-3">
                              <label for="pid"><b>Project Name</b></label>
                              <select name="project_id" id="project_id"  class="form-control">
                                 <option value="">--Select Project--</option>
                                 <?php
                                    $prj = "SELECT id,pname FROM prj_project WHERE status='1'"; 
                                      $prj_r=mysqli_query($con,$prj); 
                                      
                                      while ($prj_row = mysqli_fetch_object($prj_r))
                                           { 
                                       $selected = ( $prj_row->id==$_GET['project_id'] ? ' selected' : '' );
                                       echo '<option value="'.$prj_row->id.'"'.$selected.'>'.$prj_row->pname.'</option>';
                                           }
                                      ?>
                              </select>
                           </div>
                           <div class="form-group col-xs-12 col-sm-6 col-lg-9 text-right">
                              <div style="margin-top: 23px;">
                                 <input type="submit" id="search" name="search" value="SEARCH" class="btn btn-primary btn-xs">
                                 <a href="new_comparison_statement_rqst.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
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
                           <a href="new_comparison_statement_rqst.php"  class="btn btn-default btn-md active">All Request</a>
                           <a href="new_cs_initiate_pending_reqst.php" class="btn btn-info btn-xs" >Pending Request</a>   
                           <a href="new_pnding_cs_stmnt_rqst.php" class="btn btn-info btn-xs">Pending Approval</a>
                           <a href="new_all_comparison_statement.php" class="btn btn-info btn-xs">CS Details</a>
                           <a href="new_canceled_cs.php" class="btn btn-info btn-xs">Reopened CS</a>
                           <?php 
                              if(isset($_GET['search'])){
                                  if(isset($_GET['project_id'])){
                                  $project_id = $_GET['project_id'];
                                  }else{
                                  $project_id ="";  
                                  }
                              ?>
                              <div class="form-row float-right"> 
                                 <form method="post" class="mr-3" action="downld_cs_reprt.php?project_id=<?php echo $project_id;?>&type=1"> 
                                    <input type="submit" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right fw-bolder">
                                 </form>
                                 <form method="post" class="form-inline" action="downld_cs_reprt_xlxs.php?project_id=<?php echo $project_id;?>&type=1">
                                    <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs fw-bolder">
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
                                       <th>Sl. No.</th>
                                       <th>RFQ No.</th>
                                       <th>Project Type</th>
                                       <th>Project</th>
                                       <th>No Of Quotations</th>
                                       <th>Operation</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php
                                       if(isset($_GET['search'])){
                                       
                                       if(isset($_GET['project_id']) && $_GET['project_id']!=''){
                                       $project_id=$_GET['project_id'];
                                       $srch_pct_id="x.prj_id='$project_id'";
                                       }else{
                                       $srch_pct_id="1=1";   
                                       }
                                       
                                       $sql="SELECT x.*,y.`pname`, z.`prj_type` as ptype FROM `prj_rfq` x, `prj_project` y, `mstr_rate_rqst_type` z WHERE x.`prj_id`=y.`id` AND x.`prj_type`= z.`id` AND $srch_pct_id ORDER BY x.`id` DESC";
                                       
                                       $ftqry = mysqli_query($con,$sql);
                                       }
                                       else // For Normal
                                       {
                                       $sql="SELECT x.*,y.`pname`, z.`prj_type` as ptype FROM `prj_rfq` x, `prj_project` y, `mstr_rate_rqst_type` z WHERE x.`prj_id`=y.`id` AND x.`prj_type`= z.`id` ORDER BY x.`id` DESC";
                                       
                                       $ftqry = mysqli_query($con,$sql); 
                                       
                                       } 
                                       $i = 1;
                                       
                                       while ($fetch=mysqli_fetch_object($ftqry)) {
      
                                       
                                       ?>
                                    <tr class="cont">
                                       <td><?php echo $i; ?></td>
                                       <td><?php echo $fetch->rfq_no;?></td>
                                       <td><?php echo $fetch->ptype;?></td>
                                       <td><?php echo $fetch->pname;?></td>
                                       <td>
                                          <?php $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$fetch->rfq_no);
                                             $cntftch = mysqli_fetch_object($cntqry);
                                             echo $cntftch->num; ?>
                                       </td>
                                       <td>
                                          <?php if($cntftch->num == 0){ ?>
                                          <a href="rfq_quote_mnl.php?rfq_no=<?php echo $fetch->rfq_no; ?>" class="btn btn-xs btn-info" >ADD SUPPLIER</a>
                                          <?php } else{?>
                                          <a href="cs_rqst_viewcs.php?rfq_no=<?php echo $fetch->rfq_no; ?>&&prj_id=<?php echo $fetch->prj_id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a> <?php } ?>
                                       </td>
                                    </tr>
                                    <?php $i++;}?>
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
            </section>
         </div>
         <!-- /#page-wrapper -->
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