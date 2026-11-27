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
    

    <title>Store to Store MY Request Details: Suryam Group</title>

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

    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">
    <script>
      $(document).ready(function() { 
        startclock ();
      })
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
            <h4 class="page-header">STORE TO STORE MY REQUEST DETAILS</h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
                
        <!-- /.row -->
        <div class="row" style="margin-top: 25px;">
          
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading">
                <span>
                  <a href="str_my_dsptch_dtl.php" class="btn btn-default btn-md active"><b>Issue Pendings</b></a>  
                  <a href="str_my_dsptch_dtl_closed.php" class="btn btn-primary btn-xs"><b>Issue Closed</b></a> 
                  <a href="str_my_dsptch_dtl_issue.php" class="btn btn-success btn-xs"><b>Material Issue Details</b></a>
                  <a href="str_my_dsptch_dtl_accep.php" class="btn btn-warning btn-xs"><b>Material Acceptance Pending</b></a>
                </span>
              </div>
              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive" style="overflow: unset;">
                  <table class="table table-striped" id="proid">
                    <thead> 
                        <tr> 
                          <th>Sl. No</th>
                          <th>Req No</th>
                          <th>Date</th>
                          <th>Req By</th>
                          <th>From Store</th>
                          <th>To Store</th>
                          <th>Mat. Status</th>
                          <th>App. Status</th>
                          <th>Operations</th>  
                        </tr> 
                    </thead> 
                    <tbody>
                      <?php
                        $sql ="SELECT prj_str_dispatch_req_svp.*,mstr_emp.fullname, A.inventory_name as FromStore, B.inventory_name as ToStore FROM prj_str_dispatch_req_svp 
                        INNER JOIN mstr_emp ON prj_str_dispatch_req_svp.dispatchReq_by = mstr_emp.id
                        INNER JOIN prj_inventory A ON prj_str_dispatch_req_svp.dispatchReq_fromStr = A.id
                        INNER JOIN prj_inventory B ON prj_str_dispatch_req_svp.dispatchReq_toStr = B.id
                        WHERE prj_str_dispatch_req_svp.dispatchReq_stat = 1";

                        $res = mysqli_query($con,$sql);
                        $i = 0;
                        while($row = mysqli_fetch_assoc($res)){ 
                            
                             $sql2 ="SELECT count(id) AS total FROM prj_inventory WHERE id = '".$row['dispatchReq_toStr']."' AND ( godown_incharge = '".$_SESSION['ERP_SESS_ID']."' OR godown_mngr = '".$_SESSION['ERP_SESS_ID']."' OR godown_keeper = '".$_SESSION['ERP_SESS_ID']."')";

                        $res2 = mysqli_query($con,$sql2);
                        $row2 = mysqli_fetch_all($res2,MYSQLI_ASSOC);
                            
                         if($row2[0]['total'] >0){   
                            $i++;

                          $sqlSum1 = "SELECT SUM(`dispatchIssueMtrl_qty`) as DeliveredQty FROM `prj_str_dispatch_issue_mtrl_svp` 
                          WHERE `dispatchIssueMtrl_reqNo` = '".$row['dispatchReq_id']."' AND dispatchIssueMtrl_stat = 1";
                          $resSum1 = mysqli_query($con,$sqlSum1);
                          $rowSum1 = mysqli_fetch_assoc($resSum1);

                          $sqlSum2="SELECT SUM(dispatchReqMtrl_qty) AS RequestedQty FROM prj_str_dispatch_req_mtrl_svp
                          WHERE dispatchReqMtrl_reqNo = '".$row['dispatchReq_id']."'";
                          $resSum2 = mysqli_query($con,$sqlSum2);
                          $rowSum2 = mysqli_fetch_assoc($resSum2);
                          
                          if($rowSum1['DeliveredQty'] != $rowSum2['RequestedQty']){
                      ?>
                         <tr> 
                          <td><?= $i ?></td>
                          <td><?=$row['dispatchReq_id']?></td>
                          <td><?=$row['dispatchReq_date']?></td>
                          <td><?=$row['fullname']?></td>
                          <td><?=$row['FromStore']?></td>
                          <td><?=$row['ToStore']?></td>
                          <td> 
                            <?php
                              if($rowSum1['DeliveredQty'] == $rowSum2['RequestedQty']){
                                echo 'Completed';
                              }
                              else if($rowSum1['DeliveredQty']>0){
                                echo 'In-Progress';
                              }
                              else{
                                echo 'Pending';
                              }
                            ?>
                          </td>
                          <td> Approved </td>
                          <td>
                            <button type="button" class="btn btn-info"  onclick="javascript:location.href = 'vw_str_disp_req.php?reqNo=<?=$row['dispatchReq_id']?>';">View</button> 
                            <?php if($rowSum1['DeliveredQty'] != $rowSum2['RequestedQty']){ ?>
                              <button type="button" class="btn btn-success"  onclick="javascript:location.href = 'str_dsptch.php?reqNo=<?=$row['dispatchReq_id']?>';">Issue</button> 
                            <?php } ?>                         
                          </td>
                        </tr> 
                        

                      <?php 
                          }
                         }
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
