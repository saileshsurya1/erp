<?php

    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php');
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
?>
<?php
    if(isset($_POST['prjsbmt'])) {
        $group_name = mysqli_real_escape_string($con, $_POST['group_name']);        
        $group_under = mysqli_real_escape_string($con, $_POST['group_under']);
        $group_code = mysqli_real_escape_string($con, $_POST['group_code']);
        $group_comment = mysqli_real_escape_string($con, $_POST['group_comment']);
        $category_under_name = mysqli_real_escape_string($con, $_POST['category_under_name']);
        $created_on = date('Y-m-d H:i:s');
        $created_by = $_SESSION['ERP_SESS_ID'];

        $check_category = mysqli_query($con, "SELECT * FROM `prj_group` WHERE name = '$group_name' AND subcategory_id = '$group_under' AND category_id = '$category_under_name' AND  comment = '$group_comment' AND status != 6");
        $checkrows_category = mysqli_num_rows($check_category);

        if($checkrows_category > 0) {
            $msg = "Group Already Exists....";
        } else {
            
            $query = "INSERT INTO `prj_group` (`subcategory_id`, `category_id`, `name`, `code`, `comment`, `created_on`, `created_by`, `status`, `stage_no`) VALUES ('$group_under', '$category_under_name', '$group_name', '$group_code', '$group_comment', '$created_on', '$created_by', '0', '0')";
            $sql = mysqli_query($con, $query);

            if($sql) {
                $last_group_id = mysqli_insert_id($con);                
                $message = "Group Name: $group_name added successfully."; 
                $message_by = $_SESSION['ERP_SESS_ID']; 
                $stage = 0; 
                $hold_days = 0; 
                $remark = 'Request Raised'; 
                $hold_end_date = '0000-00-00'; 
                $approve_status = 0; 

                $history_query = "INSERT INTO `prj_group_message_history` (`parent_id`, `message`, `created_on`, `message_by`, `stage`, `hold_days`, `remark`, `hold_end_date`, `approve_status`) VALUES ('$last_group_id', '$message', '$created_on', '$message_by', '$stage', '$hold_days', '$remark', '$hold_end_date', '$approve_status')";

                $history_sql = mysqli_query($con, $history_query);

                if($history_sql) {
                    ///*******notification add*********///
                    $menuurl = "master/manage_group/mnggroupcreate.php";
                    $menuid = getMenuById($con,$menuurl);
                    $dept_id = getdeptid($con,$empid);
                    $stage_no = '0';
                    $status = '0';
                    $employeeid = getapprover($con,$menuid,$stage_no ,$status ,"","",$dept_id,"");
                    $status_type = "Added";
                    $last_id = '';
                    $notmsg = "Group Name :". $group_name ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
                    sendWfnotification($con,$notmsg,$last_id,"Manage Group Details",'','',$employeeid,$menuurl,$created_by);
                    /*notification */
                    echo "<script>alert('Group Name Added Successfully.')</script>";
                    echo "<script>";
                    echo "document.location='mnggroupcreate.php'";
                    echo "</script>";
                }
            }
        }
    }
?>
<?php 
    if(isset($_POST['upprjsbmt'])) 
    {
        $id = $_GET['id'];
        $group_name = mysqli_real_escape_string($con,$_POST['group_name']);
        $group_under = mysqli_real_escape_string($con,$_POST['group_under']);
        $group_code = mysqli_real_escape_string($con,$_POST['group_code']);
        $group_comment = mysqli_real_escape_string($con,$_POST['group_comment']);
        $category_under_name = mysqli_real_escape_string($con,$_POST['category_under_name']);
        $created_on = date('Y-m-d H:i:s');
        $created_by = $_SESSION['ERP_SESS_ID'];

        $up_group="UPDATE `prj_group`SET `name`='$group_name',`category_id`='$category_under_name',`code`='$group_code', `comment`='$group_comment',`subcategory_id` = '$group_under' ,`status`= 0  WHERE `id`=".$id;
        $up_group_sql = mysqli_query($con , $up_group);

        $message = "Group Name: ".$group_name." updated successfully. ";
        $created_at = date("Y-m-d H:i:s");
        $message_by = $_SESSION['ERP_SESS_ID'];
        $stage_no = 0;
        $approve_status = 0;
        $parent_id = $id;
        $hold_end_date = '0000-00-00'; 
        $remark = "Updated"; 
        
        $up_group_history_details = "INSERT INTO `prj_group_message_history`(`parent_id`, `message`, `hold_days`, `created_on`, `message_by`, `remark`, `stage`, `hold_end_date`, `approve_status`) VALUES ('$parent_id', '$message', '0', '$created_at', '$message_by','$remark', '$stage_no', '$hold_end_date', '$approve_status')";
        $up_group_history_details_sql = mysqli_query($con, $up_group_history_details);
        if($up_group_sql && $up_group_history_details_sql) { 
            ///*******notification add*********///
            $menuurl = "master/manage_group/mnggroupcreate.php";
            $menuid = getMenuById($con,$menuurl);
            $dept_id = getdeptid($con,$empid);
            $stage_no = '0';
            $status = '0';
            $employeeid = getapprover($con,$menuid,$stage_no ,$status ,"","",$dept_id,"");
            $status_type = "Updated";
            $last_id = '';
            $notmsg = "Group Name :". $group_name ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
            sendWfnotification($con,$notmsg,$last_id,"Manage Group Details",'','',$employeeid,$menuurl,$created_by);
            /*notification */
            echo "<script>alert('Group Name Updated Successfully.')</script>";
            echo "<script>";
            echo "document.location='mnggroupcreate.php'";
            echo "</script>"; 
        }
    }
?>
<?php
    if(isset($_GET['id'])) // Fetch query w.r.t `id` 
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT * FROM `prj_group` where `id`=".$id);
        $row = mysqli_fetch_array($fetch);
    }
?>

<title><?php if(isset($_GET['id'])) { echo "Update Material Name :"; } else { echo "Add Material Name :" ;} ?> : Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <h4 class="m-1"><?php if(isset($_GET['id'])) { echo "Update Group :"; } else { echo "Add Group :" ;} ?></h4>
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
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" autocomplete="off" onsubmit="return validateForm()">
                            <div class="form-row">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="group_name">Name <span id="lblError" style="color: red;font-weight: bold;">*</span></label>
    					                <input type="text" oninput="this.value = this.value.toUpperCase()" class="form-control" name="group_name" id="group_name" value="<?php if(isset($_GET['id'])) { echo $row['name']; } ?>" placeholder="Enter Name..." autocomplete='off'>
                                        <span id="groupError" class="text-danger"></span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="uom">Under Subcategory<span id="lblError" style="color: red;font-weight: bold;">*</span></label>
                                        <select name="group_under" id="group_under" class="form-control select2" onchange="sub_category_action()">
                                            <?php
                                                if (isset($_GET['id'])){
                                                    if(($row['category_id']) == 'Primary'){
                                                        echo "<option value='Primary'>Primary</option>";
                                                    }else{
                                                        $fetch1 = mysqli_query($con,"SELECT * FROM `prj_subcategory` where `id`=".$row['subcategory_id']);
                                                    $row1 = mysqli_fetch_array($fetch1); 
                                                echo "<option value='".$row1['id']."'>".$row1['name']."</option>";
                                                    
                                                    }
                                                }
                                            ?>
                                            <option value="">Select Sub Category</option>
                                            <?php
                                                $sqll = mysqli_query($con,"SELECT * FROM `prj_subcategory` WHERE `status`='1'") or die(mysqli_error($con));
                                                while($rr = mysqli_fetch_object($sqll)){
                                                    $ids = $rr->id;
                                                    $name = $rr->name; 
                                                    ?><option value="<?php echo $ids; ?>"><?php echo $name; ?></option><?php
                                                }
                                            ?>
                                        </select>
                                        <span id="underError" class="text-danger"></span>
                                    </div>
                                </div>
                                <?php if ((isset($_GET['id'])) && (($row['category_id']) != 0)){?>
                                <div class="col-lg-3" id="show_under_category">  
                                <?php }else{?>    
                                    <div class="col-lg-3" id="show_under_category" style="display: none;"> 
                                    <?php }?>
                                    <div class="form-group">
                                        <label for="uom">Category</label>
                                        <select name="category_under_name" id="category_under_name" class="form-control" onchange="category_action()">
                                            <?php
                                                if (isset($_GET['id'])){

                                                    $fetch1 = mysqli_query($con,"SELECT * FROM `prj_group` where `id`=".$id);
                                                    $row1 = mysqli_fetch_array($fetch1); 
                                                if(($row1['category_id']) != ''){
                                                    $fetch2 = mysqli_query($con,"SELECT * FROM `prj_category` where `id`=".$row1['category_id']);
                                                    $row2 = mysqli_fetch_array($fetch2); 

                                                echo "<option value='".$row2['id']."'>".$row2['name']."</option>";
                                                }
                                                }
                                                                                
                                            ?>
                                            <option value="">Select Category</option>
                                            <option value="Primary">Primary</option>
                                            <?php 

                                                $sqll = mysqli_query($con,"select * from `prj_category` where status='2' AND under = 'Primary'") or die(mysqli_error($con));

                                                while($rr = mysqli_fetch_object($sqll)){

                                                $ids = $rr->id;

                                                $name = $rr->name;

                                                ?><option value="<?php echo $ids; ?>"><?php echo $name; ?></option><?php	

                                            } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="lpp">Code <span id="lblError" style="color: red;font-weight: bold;">*</span></label>
                                        <textarea oninput="this.value = this.value.toUpperCase()" class="form-control" name="group_code" id="group_code" rows="1" placeholder="Code" style="resize: none;"><?php if(isset($_GET['id'])) { echo $row['code']; } ?></textarea>
                                        <span id="codeError" class="text-danger"></span>
                                    </div> 
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="lpd">Comment <span id="lblError" style="color: red;font-weight: bold;">*</span></label>
                                        <textarea class="form-control" name="group_comment" id="group_comment" rows="3" placeholder="Group Comment...." style="resize: none;" ><?php if (isset($_GET['id'])) {echo $row['comment'];} ?></textarea>
                                        <span id="commentError" class="text-danger"></span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upprjsbmt"; } else { echo "prjsbmt" ;} ?>" id="prjsbmt"
                                         value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px; ">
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
    function sub_category_action(){
        var category_under = $('#group_under').val();
        if(category_under != 'Primary' &&  category_under!=''){
            $.ajax({
                url:"addgroup_ajax.php",
                data:{category_under : category_under },
                type:'POST',
                success:function(response) {
                    var resp = $.trim(response);    
                    // let data = JSON.parse(resp); 
                    document.getElementById("show_under_category").style.display = 'none';
                    var stringLength = resp.length;
                    var last = resp.charAt(stringLength - 1);
                    var number = parseInt(last);
                    var addnumber = number + 1;
                    var code = resp.slice(0, -1) + addnumber;
                    document.getElementById("group_code").innerHTML = code;
                    document.getElementById("group_code").readOnly = true;
                }
            });
        }
    }
</script>
<script>
    function category_action(){
        var category_under = $('#category_under_name').val();
        if(category_under != 'Primary'){
            $.ajax({
                    url:"addgroup_ajax2.php",
                    data:{category_under : category_under },
                    type:'POST',

                success:function(response) {
                    var resp = $.trim(response);    
                    // let data = JSON.parse(resp); 
                    var stringLength = resp.length;
                    var last = resp.charAt(stringLength - 1);
                    var number = parseInt(last);
                    var addnumber = number + 1;
                    var code = resp.slice(0, -1) + addnumber;
                    document.getElementById("group_code").innerHTML = code;
                }
            });
        }else{
            document.getElementById("group_code").innerHTML = '';
        } 
    }
</script>

<script>
    function validateForm() {
        var group_name = document.getElementById("group_name").value;
        var group_under = document.getElementById("group_under").value;
        var group_code = document.getElementById("group_code").value;
        var group_comment = document.getElementById("group_comment").value;

        var groupError = document.getElementById("groupError");
        var underError = document.getElementById("underError");
        var codeError = document.getElementById("codeError");
        var commentError = document.getElementById("commentError");

        var groupInput = document.getElementById("group_name");
        var underInput = document.getElementById("group_under");
        var codeInput = document.getElementById("group_code");
        var commentInput = document.getElementById("group_comment");

        if (group_name.trim() === "") {
            groupError.textContent = "Please Enter Name....";
            groupError.style.color = "red";
            groupInput.style.border = "2px solid red";
            return false;
        } else {
            groupError.textContent = "";
            groupInput.style.border = "";
        }

        if (group_under.trim() === "") {
            underError.textContent = "Please Select Under Category....";
            underError.style.color = "red";
            underInput.style.border = "2px solid red";
            return false;
        } else {
            underError.textContent = "";
            underInput.style.border = "";
        }

        if (group_code.trim() === "") {
            codeError.textContent = "Please Enter Code....";
            codeError.style.color = "red";
            codeInput.style.border = "2px solid red";
            return false;
        } else {
            codeError.textContent = "";
            codeInput.style.border = "";
        }

        if (group_comment.trim() === "") {
            commentError.textContent = "Please Enter Comment....";
            commentError.style.color = "red";
            commentInput.style.border = "2px solid red";
            return false;
        } else {
            commentError.textContent = "";
            commentInput.style.border = "";
        }

        return true;
    }

    document.getElementById("group_name").addEventListener("input", function() {
        var groupError = document.getElementById("groupError");
        var groupInput = document.getElementById("group_name");

        if (this.value.trim() !== "") {
            groupError.textContent = "";
            groupInput.style.border = "";
        }
    });

    document.getElementById("group_under").addEventListener("change", function() {
        var underError = document.getElementById("underError");
        var underInput = document.getElementById("group_under");

        if (this.value.trim() !== "") {
            underError.textContent = "";
            underInput.style.border = "";
        }
    });

    document.getElementById("group_code").addEventListener("input", function() {
        var codeError = document.getElementById("codeError");
        var codeInput = document.getElementById("group_code");

        if (this.value.trim() !== "") {
            codeError.textContent = "";
            codeInput.style.border = "";
        }
    });

    document.getElementById("group_comment").addEventListener("input", function() {
        var commentError = document.getElementById("commentError");
        var commentInput = document.getElementById("group_comment");

        if (this.value.trim() !== "") {
            commentError.textContent = "";
            commentInput.style.border = "";
        }
    });
</script>
