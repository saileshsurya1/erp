<?php 
require_once('../../auth.php'); 
 require_once('../../config.php'); 
 
 if(isset($_POST['accept'])){

    $sql1="UPDATE `prj_str_dispatch_issue_mtrl_svp` SET `dispatchIssueMtrl_accepStat`='1' WHERE `dispatchIssueMtrl_id`='".$_POST['issueId']."'";
    $query1 = mysqli_query($con , $sql1);

    echo '
    <script type="text/javascript">
      alert("Request Status Updated Successfully");
      window.location.href = "str_dsptch_dtl_pending.php";
    </script>
    ';
  }

  if(isset($_POST['reject'])){  
    $sql1="UPDATE `prj_str_dispatch_issue_mtrl_svp` SET `dispatchIssueMtrl_accepStat`='2',`dispatchIssueMtrl_stat`='0' WHERE `dispatchIssueMtrl_id`='".$_POST['issueId']."'";
    $query1 = mysqli_query($con , $sql1);
    
    $sql2="UPDATE `prj_store_material_transaction_svp` SET `transac_stat`='0' WHERE `transac_refNo`='".$_POST['issueId']."'";
    $query2 = mysqli_query($con , $sql2);
    
    echo '
    <script type="text/javascript">
      alert("Request Status Updated Successfully");
      window.location.href = "str_dsptch_dtl_pending.php";
    </script>
    ';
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
            <h4 class="page-header">STORE TO STORE MY ACCEPT PENDING DETAILS</h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
                
        <!-- /.row -->
        <div class="row" style="margin-top: 25px;">
          
          <div class="col-lg-12">
            <div class="panel panel-default">
              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive" style="overflow: unset;">
                  <table class="table table-striped" id="proid">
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
                          <th>App. Status</th>
                          <th>Operations</th>  
                        </tr> 
                    </thead> 
                    <tbody>
                      <?php
                        $sql ="SELECT A.*,C.fullname,D.inventory_name AS FromStore,E.inventory_name AS ToStore,F.material_name,B.dispatchReq_toStr FROM prj_str_dispatch_issue_mtrl_svp A
                        INNER JOIN prj_str_dispatch_req_svp B ON B.dispatchReq_id = A.dispatchIssueMtrl_reqNo 
                        INNER JOIN mstr_emp C ON C.id = B.dispatchReq_by AND B.dispatchReq_id = A.dispatchIssueMtrl_reqNo
                        INNER JOIN prj_inventory D ON B.dispatchReq_fromStr = D.id AND B.dispatchReq_id = A.dispatchIssueMtrl_reqNo
                        INNER JOIN prj_inventory E ON B.dispatchReq_toStr = E.id AND B.dispatchReq_id = A.dispatchIssueMtrl_reqNo AND E.godown_incharge = '".$_SESSION['ERP_SESS_ID']."'
                        INNER JOIN prj_material F ON A.dispatchIssueMtrl_reqMtrl = F.id";

                        $res = mysqli_query($con,$sql);
                        $i = 0;
                        while($row = mysqli_fetch_assoc($res)){ $i++;
                        
                        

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
                          <td> 
                            <?php
                                if($row['dispatchIssueMtrl_accepStat'] == 1){
                                    echo "Accepted";
                                }
                                else if($row['dispatchIssueMtrl_accepStat'] == 2){
                                    echo "Rejected";
                                }
                                else{
                                    echo "Pending";
                                }
                            ?>
                          </td>
                          <td>
                            <form method="post"> 
                                <input type="hidden" name="issueId" value="<?=$row['dispatchIssueMtrl_id']?>">
                                <button type="button" class="btn btn-info"  onclick="javascript:location.href = 'vw_str_disp_req.php?reqNo=<?=$row['dispatchIssueMtrl_reqNo']?>';">View</button> 
                                <?php if($row['dispatchIssueMtrl_accepStat'] == 0){ ?><button type="submit" name="accept" class="btn btn-success">Accept</button>
                                <button type="submit" name="reject" class="btn btn-warning">Reject</button><?php } ?>
                            </form>                      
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
