<?php 
 require_once('../../auth.php'); 
 require_once('../../config.php'); 
 
 if(isset($_POST['statChanger'])){

  $sql1="UPDATE `prj_str_dispatch_req_svp` SET `dispatchReq_stat`='".$_POST['status']."' WHERE `dispatchReq_id`='".$_POST['reqNo']."'";
  $query1 = mysqli_query($con , $sql1);

  if($query1) { 
    $id=time();
    $created_at = date('Y-m-d H:i:s');
    $sql2="INSERT INTO `prj_str_dispatch_req_stat_svp`(`dispReqStat_id`, `dispReqStat_reqNo`, `dispReqStat_by`, `dispReqStat_stat`, `dispReqStat_msg`, `created_at`)
    VALUES ('$id','".$_POST['reqNo']."','".$_SESSION['ERP_SESS_ID']."','".$_POST['status']."','".$_POST['message']."','$created_at')";
    $query2 = mysqli_query($con , $sql2);
  }

  if($query2) { 
    echo '
    <script type="text/javascript">
      alert("Request Status Updated Successfully");
      window.location.href = "mtrl_str_dsptch_my_req.php";
    </script>
    ';
  }

 }
 
 ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    

    <title>Store to Store Material Dispatch Details: Suryam Group</title>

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
  
    <link rel="shortcut icon" href="images/favicon.png" />
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->

    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- DATETIMEPICKER CDNs -->
    
    
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.0/css/dataTables.dataTables.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.0.0/css/buttons.dataTables.css" />
    
    <script src="https://cdn.datatables.net/2.0.0/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.0.0/js/dataTables.buttons.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.0.0/js/buttons.dataTables.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.0.0/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.0.0/js/buttons.print.min.js"></script>

    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">
    <script>
      $(document).ready(function() { 
        startclock ();
      })
      
      $(document).ready( function () {
            $('#myTable').DataTable();
        } );
        
    </script>


    <script>
        $(document).ready( function () {
        new DataTable('#example', {
        layout: {
            topStart: {
                buttons: ['excel', 'pdf']
            }
        }
    });
        } );
    </script>


    <script>
        $(function () {
        $('#datetimepicker1').datetimepicker({
            format:'YYYY-MM-DD',
            widgetPositioning:{
                horizontal: 'auto',
                vertical: 'bottom'
            }
        });
      });
    </script>
  </head>
  <body>

    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">       
        <?php require_once('../../header.php'); // include Header Portion ?>       
        <?php require_once('../../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header">STORE TO STORE ALL ISSUE DETAILS</h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
                
        <!-- /.row -->
        <div class="row" style="margin-top: 25px;">
          
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading">
                <span>
                    <a href="str_dsptch_dtl.php" class="btn btn-info btn-xs"><b>Issue Pendings</b></a>  
                    <a href="str_dsptch_dtl_closed.php" class="btn btn-primary btn-xs"><b>Issue Closed</b></a> 
                    <a href="str_all_dsptch_dtl_issue.php" class="btn btn-default btn-md active"><b>Material Issue Details</b></a>
                    <a href="str_all_dsptch_dtl_accep.php" class="btn btn-warning btn-xs"><b>Material Acceptance Pending</b></a> 
                </span>
              </div>
              <!-- /.panel-heading -->
              <div class="panel-body">
               
                <div class="table-responsive" style="overflow: auto;">
                  <table class="table table-striped" id="example" style="width:100%">
                    <thead> 
                        <tr> 
                          <th>Sl. No</th>
                          <th>Req No</th>
                          <th>Date</th>
                          <th>Issued By</th>
                          <th>From Store</th>
                          <th>To Store</th>
                          <th>Material Name</th>
                          <th>Issued Quantity</th>
                          <th>Unit</th>
                          <th>Issued Ammount</th>
                          <th>App. Status</th>
                          <th>Operations</th>  
                        </tr> 
                    </thead> 
                    <tbody>
                      <?php
                        $sql ="SELECT A.*,C.fullname,D.inventory_name AS FromStore,E.inventory_name AS ToStore,F.id AS matId,F.uom,F.material_name FROM prj_str_dispatch_issue_mtrl_svp A
                        INNER JOIN prj_str_dispatch_req_svp B ON B.dispatchReq_id = A.dispatchIssueMtrl_reqNo 
                        INNER JOIN mstr_emp C ON C.id = B.dispatchReq_by AND B.dispatchReq_id = A.dispatchIssueMtrl_reqNo
                        INNER JOIN prj_inventory D ON B.dispatchReq_fromStr = D.id AND B.dispatchReq_id = A.dispatchIssueMtrl_reqNo
                        INNER JOIN prj_inventory E ON B.dispatchReq_toStr = E.id AND B.dispatchReq_id = A.dispatchIssueMtrl_reqNo
                        INNER JOIN prj_material F ON A.dispatchIssueMtrl_reqMtrl = F.id";

                        $res = mysqli_query($con,$sql);
                        $i = 0;
                        while($row = mysqli_fetch_assoc($res)){ $i++;
                        
                            //$mtrl_id = $parentFetch->matId;
                            $mtrl_id = $row['matId'];
                                
                            $mtrl_fetch = mysqli_query($con,"SELECT MAX(L.created_on)as yy FROM ( SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,
                            prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id 
                            and a.matid='$mtrl_id' UNION SELECT s.`created_on` FROM pur_rate_request s,pur_rate_request_materials t 
                            WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$mtrl_id' ) as L  ORDER BY L.created_on DESC ");	
                            if($rw = mysqli_num_rows($mtrl_fetch) > 0){
                            
                                $fetchp2=mysqli_fetch_object($mtrl_fetch);
                                // echo $fetchp2->yy; 
                            
                            
                                $rate_ft = mysqli_query($con,"SELECT a.`rate` FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a 
                                WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.`created_on`='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$mtrl_id' 
                                UNION SELECT t.`rate` FROM pur_rate_request s,pur_rate_request_materials t 
                                WHERE s.`unique_id`=t.`unique_id` and s.`created_on`='$fetchp2->yy' AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$mtrl_id'");
                            
                                if($rww = mysqli_num_rows($rate_ft) > 0){
                                    $rt=mysqli_fetch_object($rate_ft);
                                    $rate = $rt->rate; 
                                }
                                else{
                                    $rate = 0;
                                }
                            }

                      ?>
                         <tr> 
                          <td><?= $i ?></td>
                          <td><?=$row['dispatchIssueMtrl_reqNo']?></td>
                          <td><?=$row['created_at']?></td>
                          <td><?=$row['fullname']?></td>
                          <td><?=$row['FromStore']?></td>
                          <td><?=$row['ToStore']?></td>
                          <td><?=$row['material_name']?></td>
                          <td><?=$row['dispatchIssueMtrl_qty']?></td>
                          <td><?=$row['uom']?></td>
                          <td><?=$row['dispatchIssueMtrl_qty']*$rate?></td>
                          <td> 
                            <?php
                                if($row['dispatchIssueMtrl_accepStat'] == 1){
                                    echo "Approved";
                                }
                                else if($row['dispatchIssueMtrl_accepStat'] == 2){
                                    echo "Rejected";
                                }
                                else{
                                    echo "Pending with <b>".$row['ToStore']."</b> Incherge";
                                }
                            ?>
                          </td>
                          <td>
                            <button type="button" class="btn btn-info"  onclick="javascript:location.href = 'vw_str_disp_req.php?reqNo=<?=$row['dispatchIssueMtrl_reqNo']?>';">View</button> 
                                                  
                          </td>
                        </tr> 

                      <?php 
                        
                      } 
                      ?>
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
        <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
      <center> <?php require_once('../../footer.php'); ?> </center>
    </div>
    <!-- /#wrapper -->
    
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="../../js/startmin.js"></script>

  </body>
</html>
