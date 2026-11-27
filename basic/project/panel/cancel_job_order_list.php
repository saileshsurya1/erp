<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
//require_once('function.php'); 
?>
<?php //error_reporting(E_ERROR | E_PARSE);?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Cancel Additional Job Order List: Suryam Group</title>
    <!-- Bootstrap Core CSS -->
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="../../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="../../css/timeline.css" rel="stylesheet">
    <!-- Morris Charts CSS -->
    <link href="../../css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>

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
  <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <link rel="stylesheet" href=
    "https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">
    
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>
   <script>
         $(document).ready(function() {
         $('#site_id').select2();
         });
    </script>
    <script>
        $(function()
        {
            $('#datepicker1, #datepicker2').datetimepicker({
            format:'YYYY-MM-DD',
            });
        });
    </script>
    <script>
          $(document).ready(function() {
            $('#pro_id').DataTable({
              pagingType: "full_numbers",
              stateSave: true
            });
          });
    </script>
     <style type="text/css">
         .dataTables_scrollHeadInner {
             width: 100% !important;
             
         }
         .dataTables_scrollBody {
            position: relative;
             /* overflow: auto; */
           /*  width: 100%;
             max-height: 300px;
             height: 300px;*/
             overflow-y: overlay !important;
        }
      </style>

  </head>
  
  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
      <?php require_once('../../header.php'); // include Header Portion ?>
      <?php require_once('../../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header mark  alert-success p-3">Cancel Additional Job Order Work List</h4>
          </div>
         
          <!-- /.col-lg-12 -->
        </div>
        <span style="float:right;">
              <!--<a href="all_approval_job_order_list.php"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button></a>-->
          </span>
        
        <!-- /.row -->
        <div class="row">
          
       
        <!-- Body Starts Here -->
          <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <button type="button" class="btn btn-default btn-md" style="margin-bottom: 5px;" onClick="window.location.href='all_job_order_list.php'">All</button>
                    <button type="button" class="btn btn-info btn-md active" style="margin-bottom: 5px;" onClick="window.location.href='all_approval_job_order_list.php'">Pending</button>
                    <button type="button" class="btn btn-success btn-md" style="margin-bottom: 5px;" onClick="window.location.href='approval_job_order_list.php'">Approved</button>
                    <button type="button" class="btn btn-warning btn-md" style="margin-bottom: 5px;" onClick="window.location.href='cancel_job_order_list.php'">Cancel</button>
                    <button type="button" class="btn btn-primary btn-md" style="margin-bottom: 5px;" onClick="window.location.href='recheck_job_order_list.php'">Recheck</button>
                    <!-- <span>
                        <a href="add_additional_job_order.php" class="btn btn-success btn-xs">RAISE REQUEST</a> 
                    </span>	 -->
                </div>
              <?php //if(isset($_GET['date1'])){ ?>
              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                    <table border="1px solid" class="table table-striped w-100" id="pro_id">
                        <thead style="background-color:#bec3ac;">
                            <tr> 
                                <th>SL</th>
                                <th>J.O. Date</th>
                                <th>J.O. No</th>
                                <th>Project Name</th>
                                <th>Sub Project Name</th>
                                <th>BMS</th>
                                <th>Total Unit</th>
                                <th>Complete Unit</th>
                                <th>Work Value</th>  
                                <th>Work Percent</th>  
                                 <th>Responsible Person</th>
                                <th>Submitted By</th> 
                                <th>Approval Date</th> 
                                <th>Cancel BY</th> 
                                <th>Status</th>
                                <th>Operations</th>
                            </tr> 
                        </thead>
                            <?php
                             $sessionid = $_SESSION['ERP_SESS_ID'];   
                               $qry="SELECT prj_adj_job_subwork.*,prj_vendor.vendor_name as vendname,prj_project.pname,prj_subproject.spname,prj_sub_bms_rate.sub_bms,mstr_emp.fullname,prj_dpr_approval_details.approval_date,prj_dpr_approval_details.approved_by FROM prj_adj_job_subwork
									  LEFT JOIN prj_adj_job_dpr_work ON prj_adj_job_dpr_work.unique_id = prj_adj_job_subwork.unique_id 
									  LEFT JOIN mstr_emp ON mstr_emp.id = prj_adj_job_dpr_work.report_submit_by 
									  LEFT JOIN prj_vendor ON prj_vendor.id = prj_adj_job_subwork.vendor_name 
									  LEFT JOIN prj_project ON prj_project.id = prj_adj_job_subwork.project_name 
									  LEFT JOIN prj_subproject ON prj_subproject.id = prj_adj_job_subwork.sub_prj_id 
									  LEFT JOIN prj_sub_bms_rate ON prj_sub_bms_rate.id = prj_adj_job_subwork.sub_work 
									  LEFT JOIN prj_dpr_approval_details ON prj_dpr_approval_details.unique_id = prj_adj_job_subwork.unique_id 
                                      WHERE prj_dpr_approval_details.approved_by=" . $sessionid . " AND prj_adj_job_dpr_work.status ='6' AND prj_adj_job_dpr_work.status=prj_dpr_approval_details.status ORDER BY `created_on` DESC";
								
                            $resb = mysqli_query($con,$qry);
                            
                              
                                ?>
                            
                          <tbody>
                        <?php 
                        $i=0;
                        while($fetchp =mysqli_fetch_object($resb))
                        {
                                $i++;
                                $approvename="SELECT mstr_emp.fullname as approvername FROM mstr_emp WHERE `id`=" . $fetchp->approved_by . "";
                                $apprvsql=mysqli_query($con,$approvename);
                                $apprvqry=mysqli_fetch_object($apprvsql);
                              
                            ?>
                                <tr> 
                                    <td><?php echo $i; ?></td> 
                                    <td><?php echo $fetchp->created_on; ?></td> 
                                    <td><?php echo $fetchp->jo_no; ?></td>
                                    <td><?php echo $fetchp->pname; ?></td>
                                    <td><?php echo $fetchp->spname; ?></td>
                                    <?php 
                                        if($fetchp->ptype == "1"){
                                          $qry3="SELECT prj_sub_bms.sub_bms FROM prj_adj_job_subwork 
                                          LEFT JOIN prj_sub_bms ON prj_sub_bms.id = prj_adj_job_subwork.sub_work 
                                          WHERE prj_adj_job_subwork.sub_work = '$fetchp->sub_work'";
                                          $res3 = mysqli_query($con,$qry3);
                                          $sqlptype=mysqli_fetch_object($res3);
                                          $subbms=$sqlptype->sub_bms;
                                        }else{
                                          $subbms=$fetchp->sub_bms;
                                        }
                                    ?>
                                    <td><?php echo $subbms; ?></td>
                                    <td><?php echo $fetchp->total_unit; ?></td>
                                    <td><?php echo $fetchp->wrkng_unit; ?></td>
                                    <td><?php echo $fetchp->work_value; ?></td>
                                    <td><?php echo $fetchp->work_percent; ?></td>
                                    <td>
                                    <?php
                                    
                                    
                                    $splyqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetchp->resp_name'");

                                           $fthst = mysqli_fetch_object($splyqr);
                                           
                                           if(mysqli_num_rows($splyqr>0)){
                                               
                                         echo $fthst->fullname;   
                                
                                        }
                                        ?>
                                        </td>
                                    <td><?php echo $fetchp->fullname; ?></td>
                                    <td><?php echo $fetchp->approval_date; ?></td>
                                    <td><?php echo $apprvqry->approvername; ?></td>
                                    <td style="color:red"><b><?php echo "CANCEL"; ?></b></td>
                                    <td><a href="view_additional_daily_report.php?id=<?=$fetchp->id;?>&uniq_id=<?php echo $fetchp->unique_id;?>" style="text-decoration:none;" class="btn btn-primary btn-xs">view</a></td>
                                </tr> 
                    <?php } 
                    //}?>
                           
                          </tbody>
                                    
                    </table>
                                                
                </div>
       
              </div>
              <?php // } ?>
           
              <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
          </div>
        <!-- //Body Ends Here -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /#page-wrapper -->
  <?php require_once('../../footer.php'); ?>
  </div>
  <!-- /#wrapper -->

  <!-- Metis Menu Plugin JavaScript -->
  <script src="../../js/metisMenu.min.js"></script>

  <!-- Custom Theme JavaScript -->
  <script src="../../js/startmin.js"></script>

  </body>
</html>
