<?php 
  require_once('../../auth.php'); 
  require_once('../../authadmin.php'); 
  require_once('../../config.php'); 
  require_once('../../new_header.php'); 
  include('../../approvalmatrixfunction.php');
  include_once('../../workflownotif.php'); 
?>

<?php
    if(isset($_POST['villagesbmt'])){
        $sid = $_POST['sid'];
        $did = $_POST['did'];
        $bid = $_POST['bid'];
        $gid = $_POST['gid'];
        $created_on = date('Y-m-d H:i:s');
        $created_by = $_SESSION['ERP_SESS_ID'];
        $vilage = count($_POST['villagename']);
        
        for ($i = 0; $i < $vilage; $i++) {
            $villagename = mysqli_real_escape_string($con, $_POST['villagename'][$i]);
            $check = mysqli_query($con, "SELECT * FROM prj_village WHERE sid='$sid' AND did ='$did' AND bid='$bid' AND gid='$gid' AND villagename='$villagename' AND status != 6");
            $checkrows = mysqli_num_rows($check);
            
            if ($checkrows > 0) {
                $msg = "Village Already Exists....";
            } else {
                $query = "INSERT INTO `prj_village` (`sid`, `did`, `bid`, `gid`, `villagename`, `created_on`, `status`, `created_by`, `stage_no`) VALUES ('$sid', '$did', '$bid', '$gid', '$villagename', '$created_on', '0', '$created_by', '0')";
                $sql = mysqli_query($con, $query);
            }
        }
        if($sql) {
            $last_inserted_id = mysqli_insert_id($con);
            // Insert data into prj_district_history_details
            $message = "Village Name: $villagename added successfully.";
            $hold_days = 0; 
            $remark = "Request Raised"; 
            $stage_no = 0; 
            $hold_end_date = "NULL"; 
            $approve_status = 0; 
            $created_at = date("Y-m-d H:i:s");
            $history_query = "INSERT INTO `prj_village_history_details` (`parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`) VALUES ('$last_inserted_id', '$message', '0', '$created_at', '$created_by', '$remark', '$stage_no', '$hold_end_date', '$approve_status')";
            
            $history_sql = mysqli_query($con, $history_query); 
            if($history_sql) {
                ///*******notification add*********///
                $menuurl = "master/manage_location/mngvillage.php";
                $menuid = getMenuById($con,$menuurl);
                $dept_id = getdeptid($con,$empid);
                $stage_no = '0';
                $status = '0';
                $employeeid = getapprover($con,$menuid,$stage_no ,$status ,"","",$dept_id,"");
                $status_type = "Updated";
                $last_id = '';
                $page_url = "master/manage_location/mngvillage.php";
                $notmsg = "Village Name :". $villagename ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
                sendWfnotification($con,$notmsg,$last_id,"Manage Village Details",'','',$employeeid,$page_url,$created_by);
                /*notification */
                echo "<script>alert('Village Name Added Successfully.')</script>";
                echo "<script>";
                echo "document.location='mngvillage.php'";
                echo "</script>";  
            }  
        }
    }
    
?>

<?php
    if(isset($_POST['upvillagesbmt'])) {
        $id = mysqli_real_escape_string($con, $_GET['id']);
        $sid = mysqli_real_escape_string($con, $_POST['sid']);
        $did = mysqli_real_escape_string($con, $_POST['did']);
        $bid = mysqli_real_escape_string($con, $_POST['bid']);
        $gid = mysqli_real_escape_string($con, $_POST['gid']);
        
        $villageNames = $_POST['villagename'];
        $villageNamesEscaped = array();
        
        foreach($villageNames as $villagename) {
            $villageNamesEscaped[] = mysqli_real_escape_string($con, $villagename);
        }
        
        $villageNamesString = implode(",", $villageNamesEscaped);

        $up_village = "UPDATE `prj_village` SET `sid`='$sid', `did`='$did', `bid`='$bid', `gid`='$gid', `villagename`='$villageNamesString', `status`='0' WHERE `id`='$id'";
        $up_village_sql = mysqli_query($con, $up_village);

        $message = "Village Names: ".$villageNamesString." Updated Successfully.";
        $created_at = date("Y-m-d H:i:s");
        $created_by = $_SESSION['ERP_SESS_ID'];
        $stage_no = '0';
        $approve_status = '0';
        $parent_id = $id;
        $remark = "Updated";
        
        $up_village_history_details = "INSERT INTO `prj_village_history_details` (`parent_id`, `message`, `created_at`, `created_by`, `remark`, `stage_no`, `approve_status`) VALUES ('$parent_id', '$message', '$created_at', '$created_by','$remark', '$stage_no', '$approve_status')";
        $up_village_history_details_sql = mysqli_query($con, $up_village_history_details);
        
        if($up_village_sql && $up_village_history_details_sql) {
            ///*******notification add*********///
            $menuurl = "master/manage_location/mngvillage.php";
            $menuid = getMenuById($con, $menuurl);
            $dept_id = getdeptid($con, $empid);
            $stage_no = '0';
            $status = '0';
            $employeeid = getapprover($con, $menuid, $stage_no, $status, "", "", $dept_id, "");
            $status_type = "Updated";
            $last_id = '';
            $page_url = "master/manage_location/mngvillage.php";
            $notmsg = "Village Names: ". $villageNamesString . " " . $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
            sendWfnotification($con, $notmsg, $last_id, "Manage Village Details", '', '', $employeeid, $page_url, $created_by);
            
            /*notification */
            echo "<script>alert('Village Names Updated Successfully.')</script>";
            echo "<script>document.location='mngvillage.php';</script>";
        }
    }
?>


<?php
    if(isset($_GET['id'])) // Fetch query w.r.t `id` 
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT * FROM `prj_village` where `id`=".$id);
        $row = mysqli_fetch_array($fetch);
    }
?>

<script>
    $(document).ready(function() {
        $("#sid").change(function() { 
            var state_id = $(this).val();
            if(state_id != "") {
                $.ajax({
                    url:"get_districts.php",
                    data:{s_id:state_id},
                    type:'POST',
                    success:function(response) {
                        var resp = $.trim(response);
                        $("#did").html(resp);
                    }
                });
            } else {
                $("#did").html("<option value=''>------- Select --------</option>");
            }

        });

    });

    $(document).ready(function() {
        $("#did").change(function() { 
            var district_id = $(this).val();
            if(district_id != "") {
                $.ajax({
                    url:"get_blocks.php",
                    data:{d_id:district_id},
                    type:'POST',
                    success:function(response) {
                        var resp = $.trim(response);
                        $("#bid").html(resp);
                    }
                });
            } else {
                $("#bid").html("<option value=''>------- Select --------</option>");
            }
        });
    });

    $(document).ready(function() {
        $("#bid").change(function() { 
            var gp_id = $(this).val();
            if(gp_id != "") {
                $.ajax({
                    url:"get_gpanchayat.php",
                    data:{g_id:gp_id},
                    type:'POST',
                    success:function(response) {
                        var resp = $.trim(response);
                        $("#gid").html(resp);
                    }
                });
            } else {
                $("#gid").html("<option value=''>------- Select --------</option>");
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
        var max_fields      = 100; //Maximum input boxes allowed
        var wrapper         = $(".add_village"); //Fields wrapper
        var add_button      = $(".add"); //Add button ID
    
        var x = 1; //initlal text box count
        var y = 10;
        
        $(add_button).click(function(e){ //on add input button click
            e.preventDefault();
            if(x < max_fields){ //max input box allowed
                x++; //text box increment
                
            $(wrapper).append('<div class="col-lg-12 p-0 appendvil"><div class="col-lg-6 col-md-10 col-sm-10 col-xs-10"><div class="form-group"><input type="text" class="form-control" name="villagename[]" id="villagename"value="<?php if(isset($_GET['id'])) { echo $row['villagename']; } ?>" placeholder="Village Name"autocomplete="off"></div></div><button id="remove_field" class="btn btn-danger btn-xs remove_field" style="margin-top:2px;">X</button></div>'); //add input box
            
            }else{
                alert('Maximum '+max_fields+' groups are allowed.');
            }
        });
    
        $(wrapper).on("click","#remove_field", function(e){ //user click on remove text
            e.preventDefault(); 
            $(this).parent('.appendvil').remove(); x--;
        });
    });
</script>


<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <h4 class="m-1"><?php if(isset($_GET['id'])) { echo "Update Village :"; } else { echo "Add Village :" ;} ?></h4>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <div class="list_icon text-right mt-1">
                    <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                </div>
            </div>
        </div>
        <div class="row">
            <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" autocomplete="off" onsubmit="return validateForm();">
                            <div class="form-row">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="pname">State Name:</label>
                                        <select name="sid" id="sid" class="form-control select2">
                                            <option value="">--Select State--</option>
                                            <?php
                                            $prjqry = "SELECT * FROM prj_state WHERE status ='1'"; 
                                            $fetprjqry=mysqli_query($con,$prjqry);
                                            
                                            if(mysqli_num_rows($fetprjqry) > 0){
                                                while ($getprj = mysqli_fetch_object($fetprjqry)){
                                                    if(isset($_GET['id'])){
                                                        ?>
                                                        <option value="<?php echo $getprj->id ; ?>" <?php if($getprj->id == $row['sid']){ echo "selected";}?> ><?php echo $getprj->sname; ?></option>
                                                        <?php
                                                    }else{
                                                        echo '<option value="'. $getprj->id . '">' . $getprj->sname .'</option>';
                                                    }
                                                }
                                            }else{
                                                echo "<option value=''>Data Not Available</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="distname">District Name:</label>
                                        <select name="did" class="form-control select2" id="did" >
                                            <option value="">--Select District--</option>
                                            <?php
                                                $prjqry = "SELECT * FROM prj_district WHERE status ='1'";
                                                $fetprjqry=mysqli_query($con,$prjqry);
                                                if(mysqli_num_rows($fetprjqry) > 0){
                                                    while ($getprj = mysqli_fetch_object($fetprjqry)){
                                                        if(isset($_GET['id'])){
                                                            ?>
                                                            <option value="<?php echo $getprj->id ; ?>" <?php if($getprj->id == $row['did']){ echo "selected";}?> ><?php echo $getprj->distname; ?></option>
                                                            <?php
                                                        }else{
                                                            echo '<option value="'. $getprj->id . '">' . $getprj->distname .'</option>';
                                                        }
                                                    }
                                                }else{
                                                    echo "<option value=''>Data Not Available</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="blockname">Block Name:</label>
                                        <select name="bid" class="form-control select2" id="bid" >
                                            <option value="">--Select Block--</option>
                                            <?php
                                                $prjqry = "SELECT * FROM prj_block WHERE status ='1'";
                                                $fetprjqry=mysqli_query($con,$prjqry);
                                                if(mysqli_num_rows($fetprjqry) > 0){
                                                    while ($getprj = mysqli_fetch_object($fetprjqry)){
                                                        if(isset($_GET['id'])){
                                                            ?>
                                                            <option value="<?php echo $getprj->id ; ?>" <?php if($getprj->id == $row['bid']){ echo "selected";}?> ><?php echo $getprj->blockname; ?></option>
                                                            <?php
                                                        }else{
                                                            echo '<option value="'. $getprj->id . '">' . $getprj->blockname .'</option>';
                                                        }
                                                    }
                                                }else{
                                                    echo "<option value=''>Data Not Available</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="gpname">Grama Panchayat Name:</label>
                                        <select name="gid" class="form-control select2" id="gid" >
                                            <option value="">--Select GramaPanchayat--</option>
                                            <?php
                                                $prjqry = "SELECT * FROM prj_gpanchayat WHERE status ='1'";
                                                $fetprjqry=mysqli_query($con,$prjqry);
                                                if(mysqli_num_rows($fetprjqry) > 0){
                                                    while ($getprj = mysqli_fetch_object($fetprjqry)){
                                                        if(isset($_GET['id'])){
                                                            ?>
                                                            <option value="<?php echo $getprj->id ; ?>" <?php if($getprj->id == $row['gid']){ echo "selected";}?> ><?php echo $getprj->gpname; ?></option>
                                                            <?php
                                                        }else{
                                                            echo '<option value="'. $getprj->id . '">' . $getprj->gpname .'</option>';
                                                        }
                                                    }
                                                }else{
                                                    echo "<option value=''>Data Not Available</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-4 col-sm-12 col-xs-12 add_village p-0" >
                                    <div class="col-lg-6 col-md-10 col-sm-10 col-xs-10">
                                        <div class="form-group">
                                            <label for="villagename">Village Name:</label>
                                            <input type="text" class="form-control" name="villagename[]" id="villagename" value="<?php if(isset($_GET['id'])) { echo $row['villagename']; } ?>" placeholder="Village Name" autocomplete='off'>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2" style="margin-top: 25px;">
                                        <div class="form-group" id="add">
                                            <button id="addrem" class="btn btn-xs btn-primary add">+</button>
                                        </div>    
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upvillagesbmt"; } else { echo "villagesbmt" ;} ?>" id="villagesbmt"
                                        value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px;">
                                    </div>    
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>

<script>
    function validateForm(){
        var sid = document.getElementById('sid').value;
        var did = document.getElementById('did').value;
        var bid = document.getElementById('bid').value;
        var gid = document.getElementById('gid').value;
        var villagename = document.getElementById('villagename').value;
        if (sid == '') {
            showError('sid', 'Please fill in the Select State field.');
            return false;
        }
        if(did ==''){
            showError('did', 'Please fill in the Select District field.');
            return false;
        }

        if (bid == '') {
            showError('bid', 'Please fill in the Select Block field.');
            return false;
        }
        if(gid == ''){
            showError('gid', 'Please fill in the Select gramapanchayat field.');
            return false;
        }
        if(villagename == ''){
            showError('villagename', 'Please enter village name.');
            return false;
        }
        return true;
    }

    function showError(fieldId, errorMessage) {
        var field = document.getElementById(fieldId);
        field.style.borderColor = 'red';
        field.focus();
        
        var errorContainer = field.parentNode.querySelector('.error-message');
        if (errorContainer) {
            field.parentNode.removeChild(errorContainer);
        }
        
        errorContainer = document.createElement('span');
        errorContainer.className = 'error-message';
        errorContainer.style.color = 'red';
        errorContainer.innerHTML = errorMessage;
        field.parentNode.appendChild(errorContainer);
    }

    function clearError(fieldId) {
        var field = document.getElementById(fieldId);
        field.style.borderColor = '';
        
        
        var errorContainer = field.parentNode.querySelector('.error-message');
        if (errorContainer) {
            field.parentNode.removeChild(errorContainer);
        }
    }

    $('#sid,#did, #bid,#gid,#villagename').on('input', function() {
        var fieldId = $(this).attr('id');
        clearError(fieldId);
    });
</script>