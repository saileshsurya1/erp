<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
require_once('function.php'); ?>
<?php //error_reporting(E_ERROR | E_PARSE);?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Additional Job Order List: Suryam Group</title>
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
            $('#bnkaccs').DataTable({
              pagingType: "full_numbers",
              stateSave: true
            });
            });
    </script>
    <style>
        .py-2 {
        padding-top: 8px!important;
        padding-bottom: 8px!important;
        }
        .w-100 {
        width: 100%!important; 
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
            <h4 class="page-header mark  alert-success p-3">Additional Job Order Work List</h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        
        <!-- /.row -->
        <div class="row">
       
        <!-- Body Starts Here -->
          <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <!-- <span>
                        <a href="add_additional_job_order.php" class="btn btn-success btn-xs">RAISE REQUEST</a> 
                    </span>	 -->
                </div>
              <?php //if(isset($_GET['date1'])){ ?>
              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                    <table border="1px solid" class="table table-striped w-100" id="bnkaccs">
                        <thead style="background-color:#bec3ac;">
                            <tr> 
                                <th>SL</th>
                                <th>J.O. Date</th>
                                <th>J.O. No</th>
                                <th>Job type.</th>
                                <th>Vendor Name</th>
                                <th>BU</th>
                                <th>Zone</th>
                                <th>Project</th>
                                <th>Project Type</th>
                                <th>Sub Project</th>
                                <th>Value</th>  
                                <th>Action</th>  
                                
                            </tr> 
                        </thead>
                            <?php
                                // $res = "select * from prj_joborder_req where first_stage_approve='1' and second_stage_approve='1' and joborder_type='3' and jon!=''"; 
                                // $result= mysqli_query($con,$res);

                                $res="SELECT prj_joborder_req.*,prj_project.ptype FROM prj_joborder_req 
                                  LEFT JOIN prj_project ON prj_project.id = prj_joborder_req.proj_id
                                  WHERE prj_joborder_req.first_stage_approve = '1' AND prj_joborder_req.second_stage_approve='1' AND jon != '' AND prj_joborder_req.joborder_type='3'  OR prj_joborder_req.joborder_type='6' OR prj_project.ptype='Corporate' ";
                                $result = mysqli_query($con,$res);

                            ?>
                            
                          <tbody>
                        <?php 
                        $i=0;
                        while($fetchp =mysqli_fetch_object($result))
                        {
                                $i++;
                                $jobid = $fetchp->id;
                                //$apv_dt = $fetchp->apv_dt;
                                $first_stage_approve = $fetchp->first_stage_approve;
                                $second_stage_approve = $fetchp->second_stage_approve;
                                $first_stage_approve_by = $fetchp->first_stage_approve_by;
                                $second_stage_approve_by = $fetchp->second_stage_approve_by;
                                $jon = $fetchp->jon;
                                $jondt = $fetchp->jondt;
                                $uniqval = $fetchp->uniqval;
                                $subid = $fetchp->uniqval;
                                
                                $jondts = date('d-m-Y',strtotime($jondt));
                                
                                // first_stage_approve, second_stage_approve, first_stage_approve_by, second_stage_approve_by
    
                                $ssq = mysqli_query($con,"select sum(total) as tot from prj_joborder_req_dtls where uniqcode='$uniqval'") or die($con);
                                while($ro = mysqli_fetch_object($ssq))
                                {
                                    $totval = $ro->tot;
                                }
                                $projnm = getDtls($con,'pname','prj_project','id',$fetchp->proj_id);
                               $subprj="SELECT prj_subproject.spname  as subprjname,prj_joborder_req_dtls.sub_proj_id,prj_joborder_req_dtls.bm from prj_joborder_req_dtls

                                             LEFT JOIN prj_subproject ON prj_subproject.id = prj_joborder_req_dtls.sub_proj_id

                                             where uniqcode='$uniqval' group by prj_joborder_req_dtls.sub_proj_id ";
                                $subprjsql=mysqli_query($con,$subprj);
                                 $subprjnames = [];
                                while ($row = mysqli_fetch_object($subprjsql)) {
                                    $subprjnames[] = $row->subprjname;  
                                }
                                $vendor = getDtls($con,'vendor_name','prj_vendor','id',$fetchp->vendor);
                             
                              
                            ?>
                                <tr> 
                                    <td><?php echo $i; ?></td> 
                                    <td><?php echo $jondts; ?></td> 
                                    <td><?php echo $jon; ?></td>
                                    <td><?php echo getJoborderType($fetchp->joborder_type); ?></td> 
                                    <td><?php echo $vendor; ?></td>
                                    <td></td>
                                    <td></td>
                                    <td><?php echo $projnm; ?></td>
                                    <td><?php echo $fetchp->ptype; ?></td>
                                    <td><?php echo implode(", ", $subprjnames);  ?></td>
                                    <td><?php echo number_format($totval,2); ?></td>
                                    <td nowrap>
                                        <a href="add_additional_job_order.php?id=<?php echo $fetchp->id; ?>&prj_id=<?php echo $fetchp->proj_id;?>&unique_val=<?php echo $fetchp->uniqval;?>&jon=<?php echo $fetchp->jon; ?>&vend=<?php echo $fetchp->vendor; ?>&ptype=<?php echo $fetchp->joborder_type; ?>" target="_blank" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Update</b></a>
                                    </td>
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
