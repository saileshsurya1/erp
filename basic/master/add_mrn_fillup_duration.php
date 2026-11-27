<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>
<?php require_once('../new_header.php'); ?>
<?php
if(isset($_POST['durationsbmt'])) // Add query
{
    
$dname = $_POST['dname'];
$created_on = date('Y-m-d H:i:s');
$created_by = $_SESSION['ERP_SESS_ID'];

$query="INSERT INTO `prj_mrn_fillup_duration_master` SET `duration` = '$dname', `created_on` = '$created_on', `created_by` = '$created_by', `status` ='1'";

$sql = mysqli_query($con , $query);
if($sql) {
$msg="Duration is Set Successfully."; 
header( 'Location: add_mrn_fillup_duration.php?msg ='.$msg );

}
}

?>
<title>Set Duration for MRN Fill Up : Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-12 col-md-12 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 text-center">SET DURATION IN DAYS</h4>
                        </div>
                    </div>
<?php if(isset($msg)) { echo '<div class="alert alert-info" id="massage_view">'.$msg.'</div>'; } ?>
                    <div class="panel-body p-0">
                        <div class="panel-heading">
                            <form name="form" method="post">
                                <div class="form-row">
                                    <div class="col-lg-4 col-md-5 col-sm-6 col-xs-12">
                                        <div class="form-group mb-1">
                                            <label class="mb-1"><b>Duration (In Days)</b></label>
                                            <input type="number" class="form-control" name="dname" id="dname" placeholder="Duration" autocomplete="off" required>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                        <div class="form-group mb-1" style="margin-top: 22px;">
                                            <input type="submit" name="durationsbmt" id="durationsbmt" value="ADD" class="btn btn-success" style="width: 100%;">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="table-responsive w-100" style="padding:10px;">
                            <table class="table table-striped table-bordered" id="proid" style="width:100%;">
                                <thead>
                                    <tr class="bg-dark">
                                        <th>Sr.No</th>
                                        <th>Duration</th>
                                        <th>Created On</th>
                                        <th>Created By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                
                $result = mysqli_query($con,"SELECT * FROM `prj_mrn_fillup_duration_master` WHERE `status`='1' ORDER BY `id` DESC "); // Modified later
                
               
                    
       
     
$i=1; 
    while($fetch=mysqli_fetch_object($result))
        {
?>
                                    <tr> 
                                                <td><?php echo $i; ?></td> 
                                                <td><?php echo $fetch->duration; ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($fetch->created_on)); ?></td>
                                               
                                                <td><?php echo getEmployeeName($con,$fetch->created_by); ?></td>
                                                
                                        </tr> 
                                    <?php $i++; } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once('../new_footer.php');
function getEmployeeName($con,$empid)
          {
            $splyqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empid'");
            $fthst = mysqli_fetch_object($splyqr);
            return $fthst->fullname;
          }?>
<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip();
    });

    window.onload = function() {
        timedHide(document.getElementById('massage_view'), 10);
        function timedHide(element, seconds) {
            if (element) {
                setTimeout(function() {
                    element.style.display = 'none';
                }, seconds * 1000);
            }
        }
    }

    $(document).ready(function() {
        $('#durationsbmt').click(function() {
            var dname = $('#dname').val();
            if (dname === '') {
                $('#dname').css('border', '2px solid #ec1313');
                alert('Enter the Duration');
                $('#dname').focus();
                return false;
            }
            return true;
        });
    });
</script>