<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php
error_reporting(0);
if(isset($_GET['id'])) // Update query
{
  $id = $_GET['id'];  
 
    $updt="UPDATE `prj_credit_lmt_othr` SET `is_approve`='1' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
    echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
}
if(isset($_GET['hid'])) // Update query
{
  $id = $_GET['hid'];
 
    $updt="UPDATE `prj_credit_lmt_othr` SET `is_approve`='2' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
      echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
  }

if(isset($_GET['cid'])) // Update query
{
  $id = $_GET['cid'];
    $updt="UPDATE `prj_credit_lmt_othr` SET `is_approve`='3' WHERE `id`=".$id;
    $updsql = mysqli_query($con , $updt);
      echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
}
?>
<!-- Custom CSS -->
<script>
$(document).ready(function() {  
  $('#req').DataTable();

});
</script>     <div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-body">
      <!-- uy -->
        <div class="panel tabbed-panel panel-info">
          
                            <div class="panel-body">
                                <div class="tab-content">

<div class="table-responsive">
                                <table class="table table-striped" id="req">
                                           <thead> 
                                            <tr>
                                                <th style="text-align:center;">Sl.no</th>
                                                <th style="text-align:center;">Name</th>
                                                <th style="text-align:center;">Location</th>
                                                <th style="text-align:center;">Credit Amount</th>
                                                <th style="text-align:center;">Operations</th>  
                                            </tr>
                                        </thead> 
  <tbody>

     <?php       
if ($_SESSION['ERP_SESS_ID'] == '1') {
     $test = "SELECT * FROM `prj_credit_lmt_othr` WHERE status ='1' AND `is_approve` = '0' ORDER BY `id` DESC";
                $result = mysqli_query($con,$test);

    }  
$i=1;
    while($fetchp=mysqli_fetch_object($result))
      {
?>
      <tr> 
       <td style="text-align:center;"><?php echo $cnt; ?></td> 
        <td style="text-align:center;"><?php echo $fetchp->othr_name; ?></td>
        <td style="text-align:center;"><?php echo $fetchp->othr_location; ?></td>
        <td style="text-align:center;"><?php echo $fetchp->othr_amount; ?></td>
        <td nowrap style="text-align:center;">
            <a href="project\otherapp.php?id=<?php echo $fetchp->id;?>" style="text-decoration:none;" class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Approve?');"><b>Approve</b></a>
            <a href="project\otherapp.php?hid=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs" onClick="return confirm('Are you sure to Hold?');"><b>Hold</b></a>
            <a href="project\otherapp.php?cid=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Cancel?');"><b>Cancel</b></a>    
        </td>
    </tr> 
<?php $i++; } ?>
                                        </tbody>
                                    </table>

                               </div>
                         </div>                                    

                      </div>
                  </div>
              </div>
<!-- uy -->
<!-- /.table-responsive -->
      </div>
    <!-- panel body ends-->
           </div>
      </div>
  </div>