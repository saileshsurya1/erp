<?php
include('../../config.php');
require_once('../../approvalmatrixfunction.php');

if (empty($_POST['req_id']) || empty($_POST['reqfor'])) {
    echo '<div class="alert alert-warning text-center">Invalid Request ID</div>';
    exit;
}

$req_id = $_POST['req_id'];
$reqfor = $_POST['reqfor'];
if ($reqfor == 'Supplier' || $reqfor == 'Vendor' || $reqfor == 'Transporter' || $reqfor == 'GST' || $reqfor == 'Withdraw' || $reqfor == 'Collection' || $reqfor == 'Others' || $reqfor == 'Operator'){
   $msgqr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$req_id'");
   ?>

   <div class="table-responsive">
      <table class="table table-striped table-bordered table-hover">
         <thead>
            <tr class="bg-primary">
               <th style="width: 73px;">Sl.NO</th>
               <th>Stage Remark</th>
               <!-- <th>Approval Stage</th> -->
               <th>Action By</th>
               <th>Message/Instructions</th>
               <th>Date</th>
               <th>Time</th>
            </tr>
         </thead>
         <tbody>
            <?php 
             $i = 1;
            while ($getmsg = mysqli_fetch_object($msgqr)) {
               $approveTime = $getmsg->created_on;
               $newapproveTime = date('h:i A', strtotime($approveTime));
               $newdate = date('d-m-Y', strtotime($approveTime));
               if($getmsg->reqaprvstg == '0'){
               	  $reqaprvstg = 'First Stage';
               }elseif($getmsg->reqaprvstg == '1'){
               		$reqaprvstg = 'Second Stage';
               }elseif($getmsg->reqaprvstg == '2'){
               		$reqaprvstg = 'Third Stage';
               }elseif($getmsg->reqaprvstg == '3'){
               		$reqaprvstg = 'Fourth Stage';
               }
               ?>
            <tr>
            	<td><?php echo $i; ?></td>
            	<td><?php echo $getmsg->stage_remark ? $getmsg->stage_remark:'Not Available'; ?></td>
              <!--  <td><?php //echo $reqaprvstg; ?></td> -->
               <td><?php echo $getmsg->fullname; ?></td>
               <td><?php echo $getmsg->reqaprvlmsg; ?></td>
               <td><?php echo $newdate; ?></td>
               <td><?php echo $newapproveTime; ?></td>
            </tr>
            <?php $i++;}?>
         </tbody>
    
      </table>
   </div>

<?php }else if($reqfor == 'Expense'){
    $exppayhistry = mysqli_query($con, "SELECT `id`, `exp_pyrq_id`, `aprvl_msg`, `hold_days`, `aprvr_id`, `created_on`, `action`, `aprvl_stg`, `hold_end_date`, `approve_status`, `ip_address` FROM `exp_pyrq_aprvl_rcrd` WHERE `exp_pyrq_id` = '$req_id' ORDER BY  `id`  ASC");
                if (mysqli_num_rows($exppayhistry) > 0){
            ?>
    <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover">
            <thead>
                <tr class="bg-success">
                    <th style="width: 73px;" class="text-center">Sl.NO</th>
                    <th class="text-center">Stage Remark</th>
                    <th class="text-center">Approval Action By</th>
                    <th class="text-center">Created_At</th>
                    <th class="text-center">Message</th>
                    <th class="text-center">IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $i = 1; 
                    while ($row = mysqli_fetch_object($exppayhistry)) {
                        $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->aprvr_id");
                        $employee = mysqli_fetch_object($employeeQuery);
                ?>
                <tr>
                    <td class="text-center"><?php echo $i; ?></td>
                    <td class="text-center"><?php echo $row->action; ?></td>
                    <td class="text-center"><?php echo $employee->fullname; ?></td>
                    <td class="text-center"><?php $date = new DateTime($row->created_on);echo $date->format('d-m-Y H:i:s');?></td>
                    <td class="text-center"><?php echo $row->aprvl_msg; ?></td>
                    <td class="text-center"><?php echo $row->ip_address; ?></td>
                </tr>
                <?php
                    $i++;
                }
                ?>
            </tbody>
        </table>
    </div>
                                    
    <?php } 
}else if($reqfor == 'Salary Processing'){ ?>
    <table class="table table-striped"  style="table-layout: auto; width: 100%" border='2'>
        <thead>
           <tr>
              <th style="background-color:#b49d12a3;">Sl.No</th>
              <th style="background-color:#b49d12a3;">Date</th>
              <th style="background-color:#b49d12a3;">Message</th>
              <th style="background-color:#b49d12a3;">Approved By</th>
           </tr>
        </thead>
        <tbody>
           <?php $ft_qry = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `hr_approv_updates` x,`mstr_emp` y WHERE x.`updt_by_id` = y.`id` AND x.`unique_id`=".$req_id." ORDER BY `id` ASC");
              $k =1;
              
              while($ftch = mysqli_fetch_object($ft_qry)) {?>
           <tr>
              <td><?php echo $k; ?></td>
              <td><?php echo $ftch->updt_dt; ?></td>
              <td ><?php $str = $ftch->up_msg; 
                 echo wordwrap($str,50,"<br>\n");?></td>
              <td><?php echo $ftch->fullname; ?></td>
           </tr>
           <?php $k++;}?>
        </tbody>
     </table>     
<?php }else if($reqfor == 'FD') { 
 $fdhistry = mysqli_query($con, "SELECT * FROM `fin_fd_enquiry_msgs` WHERE `fd_id` = $req_id ORDER BY  `id`  ASC");
                    if (mysqli_num_rows($fdhistry) > 0){
                    ?>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel panel-default">
            <div class="panel-heading bg-dark">
                <h5 class="fw-bolder m-0">Approval Trail:</h5>
            </div>
            <div class="panel-body">
                <div class="panel-group" id="accordion">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne"
                                    class="text-decoration-none"> <i
                                        class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details
                                    :</a>
                            </h4>
                        </div>
                        <div id="collapseOne" class="panel-collapse collapse in">
                            <div class="panel-body">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead class="bg-success">
                                                <th style="width: 73px;" class="text-center">Sl.NO</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Action By</th>
                                                <th class="text-center">Message</th>
                                                <th class="text-center">Trail Date</th>
                                                <th class="text-center">IP Address</th>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $i = 1; 
                                                while ($row = mysqli_fetch_object($fdhistry)) {
                                                    $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->created_by");
                                                    $employee = mysqli_fetch_object($employeeQuery);
                                            ?>
                                                <tr>
                                                    <td class="text-center"><?php echo $i; ?></td>
                                                    <td class="text-center"><?php echo $row->remark; ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <?php echo $employee->fullname; ?></td>
                                                    <td class="text-center"><?php echo $row->message; ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <?php         
                                                            $created_on = $row->created_on;
                                                            $con_datefomat = getdateformat($con); //D-M-Y
                                                            $con_dt = date($con_datefomat, strtotime($created_on));
                                                            $your_array = explode(" ", $created_on);
                                                        ?>
                                                        <?php echo $con_dt." ".$your_array[1]; ?></td>
                                                    <td class="text-center">
                                                    <?php echo $row->ip_address; ?></td>
                                                </tr>
                                                <?php
                                                $i++;
                                            }
                                            ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php }
}
?>

