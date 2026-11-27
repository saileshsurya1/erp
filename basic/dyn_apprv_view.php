<?php require_once('auth.php'); ?>
<?php require_once('config.php'); ?>

<?php require_once 'new_header.php' ?>

<?php
error_reporting(0);
include "settings/siteSettingFun.php";
$objSettingfun = new Settingfun($con);
?>

<?php
$sesid = $_SESSION['ERP_SESS_ID'];
?>

<?php 
if(isset($_GET['vid']) && $_GET['vid']!=''){
    $viewid = $_GET['vid'];
    $getrecord = mysqli_query($con, "SELECT * FROM `tbl_dynamic_approval` WHERE pending_at='$sesid' AND id='$viewid'");
    $numrows = mysqli_num_rows($getrecord);
    if($numrows==1){

        $fetchData = mysqli_fetch_object($getrecord);

        $rowid = $fetchData->id;
        $module_name = $fetchData->module_name;
        $activity_name = $fetchData->activity_name;
        $reffno = $fetchData->reffno;
        $raised_person = $fetchData->raised_by;
        $pending_person = $fetchData->pending_at;
        $raised_date = $fetchData->raised_date;
        $msg_type = $fetchData->message_type;
        if($msg_type==0){
            $message_type = "New Message";
        }
        if($msg_type==1){
            $message_type = "Reply Message";
        }
        $message = $fetchData->message;
        $holdupto = $fetchData->holdupto;

        if($holdupto!=""){
            $holdupto = $holdupto;
        }else{
            $holdupto = "NA";
        }

        $sqlemp = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='$raised_person' AND status='1'");
        $fetchEMPData = mysqli_fetch_object($sqlemp);
        $raised_by = $fetchEMPData->fullname;
                
        $sqlemp1 = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='$pending_person' AND status='1'");
        $fetchEMPData1 = mysqli_fetch_object($sqlemp1);
        $pending_at = $fetchEMPData1->fullname;   
    }
}?>
<!-- modify on 29-04-2023 -->
<?php
if(isset($_POST['rplybtn'])){
   // Get the current Master Table ID
    $rid = $_POST['hidrid']; 
    
    // Get the message data from the textarea
    $rplymessage = $_POST['replymsg'];

    $getdetails = mysqli_query($con, "SELECT * FROM `tbl_dynamic_approval_details` WHERE mstr_id='$rid' AND pending_at='$sesid'");
    $getAllData = mysqli_fetch_object($getdetails);
    $raised_by = $getAllData->raised_by;
    //$pending_at = $getAllData->pending_at;
    $tab_id = $getAllData->tab_id;

    $updtquery = "INSERT INTO tbl_dynamic_approval_details (`mstr_id`, `raised_by`, `pending_at`, `created_date`, `tab_id`, `message`) 
                    VALUES ('$rid', '$sesid', '$raised_by', NOW(), '$tab_id', '$rplymessage')";
    mysqli_query($con, $updtquery);
}?>

<div id="page-wrapper"> 
	<section class="top-sec animatePageIn" id="pageContent">
   	<div class="row">
      	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
            <div class="alert-success table-responsive">
               <div class="col-lg-5 col-md-5 col-sm-5 col-xs-6">
                  <h4>Listing Design</h4>
               </div>
               <div class="col-lg-7 col-md-7 col-sm-7 col-xs-6 mt-1 text-right">
                  <a href="dynamic_approvals.php" class="btn btn-success fw-bolder btn-sm">Back to List</a>
               </div>
            </div>
      	</div>
   	</div>

        <div class="panel-body">
            <div class="dataTable_wrapper">
               <div  class="dataTables_wrapper form-inline dt-bootstrap no-footer">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="container-fluid jumbotron" style="font-size:15px">
                                <div class="row">
                                    <div class="col-sm-4">Module Name : <?php echo $module_name; ?></div>
                                    <div class="col-sm-4">Activity Name : <?php echo $activity_name; ?></div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-4">Reffno : <?php echo $reffno; ?></div>
                                    <div class="col-sm-4">Requested By : <?php echo $raised_by; ?></div>
                                    <div class="col-sm-4">Pending At : <?php echo $pending_at; ?></div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-4">Requested Date : <?php echo $raised_date; ?></div>
                                    <!-- <div class="col-sm-4">Message Type: <?php //echo $message_type; ?></div> -->
                                    <div class="col-sm-4">Message :  <?php echo  $message; ?></div>
                                    <div class="col-sm-4">Holding Date : <?php echo $holdupto; ?></div>
                                </div>
                                <br/><br/>

                                <?php
                                // Assuming $pending_at and $holdupto are retrieved from the database
                                // and $sesid contains the ID of the current user
                                $getrecord = mysqli_query($con, "SELECT * FROM `tbl_dynamic_approval` WHERE pending_at='$sesid' AND id='$viewid'");
                                $numrows = mysqli_num_rows($getrecord);
                                
                                if ($numrows==1){?>
                                    <div class="row">
                                        <form method="post">
                                            <div class="col-6">
                                                <textarea rows="5" cols="50" name="replymsg" placeholder="Enter your text here..." required></textarea>
                                                <input type="hidden" name="hidrid" value="<?php if(isset($_GET['vid'])){echo $_GET['vid'];} ?>" reaonly />
                                            </div>
                                            <div class="col-6">
                                                <button type="submit" class="btn btn-primary" name="rplybtn">Send Message</button>
                                            </div>
                                        </form>
                                    </div>
                                <?php
                                }?>
                            </div>
                              <!--modify by on 28-04-2023-->
                                <div class="row">
                                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover dataTable" id="data_Tbl">
                                            <thead>
                                                <tr role="row" class="bg-primary">
                                                    <th>SL</th>
                                                    <th>Requested By</th>
                                                    <th>Pending At</th>
                                                    <th>Created Date</th>
                                                    <th>Message</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $getdetailsrecord = mysqli_query($con, "SELECT * FROM `tbl_dynamic_approval_details` WHERE mstr_id='$viewid'");
                                                $num_rows = mysqli_num_rows($getdetailsrecord);
                                                if($num_rows>0){
                                                    $i = 1;
                                                    while($getData = mysqli_fetch_object($getdetailsrecord))
                                                    {
                                                        $rowid = $getData->id;
                                                        $raised_by = $getData->raised_by;
                                                        $pending_at = $getData->pending_at;
                                                        $created_date = $getData->created_date;
                                                        $tab_id = $getData->tab_id;
                                                        $message = $getData->message;
                                                    ?>
                                                    <tr class="gradeA odd">
                                                        <td class="sorting_1"> <?=$i;?> </td>
                                                        <td>
                                                            <?php
                                                                $sqlemp3 = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='$raised_by' AND status='1'");
                                                                $fetchEMPData3 = mysqli_fetch_object($sqlemp3);
                                                                echo $fetchEMPData3->fullname;
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $sqlemp4 = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='$pending_at' AND status='1'");
                                                            $fetchEMPData4 = mysqli_fetch_object($sqlemp4);
                                                            echo $fetchEMPData4->fullname;
                                                            ?>
                                                        </td>
                                                        <td><?=$created_date;?></td>
                                                        <td><?=$message;?></td>
                                                    </tr>
                                                    <?php
                                                    $i++;
                                                    }
                                                }?>
                                                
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
   </section>
</div>
<!-- /#page-wrapper -->
</div>
<script>
   $(function (){
      $('[data-toggle="tooltip"]').tooltip()
   });
</script>

<?php require_once('new_footer.php'); ?>