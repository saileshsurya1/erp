<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php');
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
?>
<?php
    if(isset($_POST['prjsbmt'])) {
        $subgroup_name = mysqli_real_escape_string($con,$_POST['subgroup_name']);
        $group_id = mysqli_real_escape_string($con,$_POST['group_under']);
        $subcategory_id = mysqli_real_escape_string($con,$_POST['subcategory_under_name']);
        $category_id = mysqli_real_escape_string($con,$_POST['category_under_name']);
        $subgroup_code = mysqli_real_escape_string($con,$_POST['subgroup_code']);
        $subgroup_comment = mysqli_real_escape_string($con,$_POST['subgroup_comment']);
        $created_on = date('Y-m-d H:i:s');
        $created_by = $_SESSION['ERP_SESS_ID'];

        $check_subgroup = mysqli_query($con,"SELECT * FROM `prj_subgroup` WHERE name= '$subgroup_name' AND `group_id` = '$group_id' AND subcategory_id = '$subcategory_id' AND category_id = '$category_id' AND  comment='$subgroup_comment' AND status != 6");
        $checkrows_subgroup=mysqli_num_rows($check_subgroup);
        
        if($checkrows_subgroup>0){
            $msg="Sub Group Already Exists....";
        } else {
            $query="INSERT INTO `prj_subgroup` (`group_id`,`sub_category_id`,`category_id`,`name`,`code`, `comment`,`created_on`,`created_by`,`status`,`stage_no`) VALUES ('$group_id','$subcategory_id', '$category_id', '$subgroup_name','$subgroup_code','$subgroup_comment','$created_on','$created_by','0','0')";
            $sql = mysqli_query($con , $query);
            
            if($sql){
                $last_subgroup_id = mysqli_insert_id($con); 
                $message = "Sub Group Name: $subgroup_name added successfully."; 
                $message_by = $_SESSION['ERP_SESS_ID']; 
                $stage = '0'; 
                $hold_days = '0'; 
                $remark = 'Request Raised'; 
                $hold_end_date = '0000-00-00';
                $approve_status = '0'; 

                $history_query = "INSERT INTO `prj_subgroup_message_history` (`parent_id`, `message`, `created_on`, `message_by`, `stage`, `hold_days`, `remark`, `hold_end_date`, `approve_status`) VALUES ('$last_subgroup_id', '$message', '$created_on', '$message_by', '$stage', '$hold_days', '$remark', '$hold_end_date', '$approve_status')";
                
                $history_sql = mysqli_query($con, $history_query);

                if($history_sql) {
                    // Notification and redirection code here
                    $menuurl = "master/manage_group/mngsubgroupcreate.php";
                    $menuid = getMenuById($con,$menuurl);
                    $dept_id = getdeptid($con,$empid);
                    $stage_no = '0';
                    $status = '0';
                    $employeeid = getapprover($con,$menuid,$stage_no ,$status ,"","",$dept_id,"");
                    $status_type = "Added";
                    $last_id = '';
                    $notmsg = "Sub Group Name: $subgroup_name $status_type By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
                    sendWfnotification($con,$notmsg,$last_id,"Manage Sub Group Details",'','',$employeeid,$menuurl,$created_by);
                    /*notification */
                    echo "<script>alert('Sub Group Name Added Successfully.')</script>";
                    echo "<script>";
                    echo "document.location='mngsubgroupcreate.php'";
                    echo "</script>";
                }
            }
        }
    }
?>
<?php 
    if(isset($_POST['upprjsbmt'])) 
    {
        $id = mysqli_real_escape_string($con, $_GET['id']);
        $subgroup_name = mysqli_real_escape_string($con, $_POST['subgroup_name']);
        $group_id = mysqli_real_escape_string($con, $_POST['group_under']);
        $subcategory_id = mysqli_real_escape_string($con, $_POST['subcategory_under_name']);
        $category_id = mysqli_real_escape_string($con, $_POST['category_under_name']);
        $subgroup_code = mysqli_real_escape_string($con, $_POST['subgroup_code']);
        $subgroup_comment = mysqli_real_escape_string($con, $_POST['subgroup_comment']);

        $created_on = date('Y-m-d H:i:s');
        $created_by = $_SESSION['ERP_SESS_ID'];
        $up_subgroup = "UPDATE `prj_subgroup` SET `name`='$subgroup_name', `category_id`='$category_id', `code`='$subgroup_code', `comment`='$subgroup_comment', `status`= 0, `group_id`='$group_id', `sub_category_id`='$subcategory_id' WHERE `id`='$id'";
        $up_subgroup_sql = mysqli_query($con, $up_subgroup);

        $message = "Sub Group Name: ".$subgroup_name." updated successfully.";
        $created_at = date("Y-m-d H:i:s");
        $created_by = $_SESSION['ERP_SESS_ID'];
        $stage_no = '0';
        $approve_status = '0';
        $parent_id = $id;
        $remark = "Updated"; 
        $hold_end_date = '0000-00-00';
        
        $up_subgroup_history_details = "INSERT INTO `prj_subgroup_message_history`(`parent_id`, `message`, `created_on`, `message_by`, `stage`, `hold_days`, `remark`, `hold_end_date`, `approve_status`) VALUES ('$parent_id', '$message','$created_at', '$created_by','$stage_no','0','$remark', '$hold_end_date', '$approve_status')";
        $up_subgroup_history_details_sql = mysqli_query($con, $up_subgroup_history_details);

        if($up_subgroup_sql && $up_subgroup_history_details_sql) { 
            // *******notification add********* ///
            $menuurl = "master/manage_group/mngsubgroupcreate.php";
            $menuid = getMenuById($con, $menuurl);
            $dept_id = getdeptid($con, $empid);
            $stage_no = '0';
            $status = '0';
            $employeeid = getapprover($con, $menuid, $stage_no, $status, "", "", $dept_id, "");
            $status_type = "Updated";
            $last_id = '';
            $notmsg = "Sub Group Name: ". $subgroup_name ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
            sendWfnotification($con, $notmsg, $last_id, "Manage Sub Group Details", '', '', $employeeid, $menuurl, $created_by);
            /*notification */
            echo "<script>alert('Sub Group Name Updated Successfully.')</script>";
            echo "<script>";
            echo "document.location='mngsubgroupcreate.php'";
            echo "</script>"; 
        }
    }
?>




<?php
    if(isset($_GET['id'])) // Fetch query w.r.t `id` 
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT * FROM `prj_subgroup` where `id`=".$id);
        $row = mysqli_fetch_array($fetch);
    }
?>
<title><?php if(isset($_GET['id'])) { echo "Update Sub Group Name :"; } else { echo "Add Sub Group Name :" ;} ?> : Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <h4 class="m-1"><?php if(isset($_GET['id'])) { echo "Update Sub Group :"; } else { echo "Add Sub Group :" ;} ?></h4>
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
                                        <label for="subgroup_name">Name <span id="lblError" style="color: red;font-weight: bold;">*</span></label>
                                        <input type="text" class="form-control" oninput="this.value = this.value.toUpperCase()" name="subgroup_name" id="subgroup_name" value="<?php if(isset($_GET['id'])) { echo $row['name']; } ?>" placeholder="Name" autocomplete='off'>
                                        <span id="subsubgroupError" class="text-danger"></span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="uom">Under Group<span id="lblError" style="color: red;font-weight: bold;">*</span></label>
                                        <select name="group_under" id="group_under" class="form-control select2" onchange="group()">
                                            <?php
                                                if (isset($_GET['id'])){
                                                    if(($row['group_id']) == 'Primary'){
                                                        echo "<option value='Primary'>Primary</option>";
                                                    }else{
                                                        $fetch1 = mysqli_query($con,"SELECT * FROM `prj_group` where `id`=".$row['group_id']);
                                                        $row1 = mysqli_fetch_array($fetch1);                                                
                                                        echo "<option value='".$row1['id']."'>".$row1['name']."</option>";
                                                    }                                               
                                                } 
                                            ?>
                                            <option value="">Select  Group</option>
                                            <?php 
                                                $sqll = mysqli_query($con,"select * from `prj_group` where status='1'") or die(mysqli_error($con));
                                                while($rr = mysqli_fetch_object($sqll)){
                                                $ids = $rr->id;
                                                $name = $rr->name;
                                                ?><option value="<?php echo $ids; ?>"><?php echo $name; ?></option><?php	
                                            } ?>
                                        </select>
                                        <span id="underError" class="text-danger"></span>
                                    </div>
                                </div>
                                <?php if ((isset($_GET['id'])  && (($row['sub_category_id']) != 0))){?>
                                <div class="col-lg-3" id="show_under_group">  
                                <?php }else{?>    
                                    <div class="col-lg-3" id="show_under_group" style="display: none;"> 
                                    <?php }?>
                                    <div class="form-group">
                                        <label for="uom">Sub Category</label>
                                        <select name="subcategory_under_name" id="subcategory_under_name" class="form-control" onchange="subcategory()">
                                        <?php
                                            if (isset($_GET['id'])){
                                                $fetch1 = mysqli_query($con,"SELECT * FROM `prj_subgroup` where `id`=".$id);
                                                $row1 = mysqli_fetch_array($fetch1); 
                                                if(($row1['sub_category_id']) != 0){
                                                    if(($row['sub_category_id']) == 'Primary'){
                                                        echo "<option value='Primary'>Primary</option>";
                                                    }else{
                                                        $fetch2 = mysqli_query($con,"SELECT * FROM `prj_subcategory` where `id`=".$row1['sub_category_id']);
                                                        $row2 = mysqli_fetch_array($fetch2); 
                                                    
                                                        echo "<option value='".$row2['id']."'>".$row2['name']."</option>";
                                                    }
                                                }
                                            }                                                                    
                                            ?>
                                            <option value="">Select Sub Category</option>
                                            <option value='Primary'>Primary</option>
                                            <?php 
                                                $sqll = mysqli_query($con,"select * from `prj_subcategory` where status='1'") or die(mysqli_error($con));
                                                while($rr = mysqli_fetch_object($sqll)){
                                                $ids = $rr->id;
                                                $name = $rr->name;
                                                ?><option value="<?php echo $ids; ?>"><?php echo $name; ?></option><?php	
                                            } ?>
                                        </select>
                                    </div>
                                </div>
                                <?php if ((isset($_GET['id'])) && (($row['category_id']) != 0)){?>
                                <div class="col-lg-3" id="show_under_subcategory">  
                                <?php }else{?>    
                                    <div class="col-lg-3" id="show_under_subcategory" style="display: none;"> 
                                    <?php }?>
                                    <div class="form-group">
                                        <label for="uom">Category</label>
                                        <select name="category_under_name" id="category_under_name" class="form-control" onchange="category()">
                                            <?php
                                                if (isset($_GET['id'])){

                                                    $fetch1 = mysqli_query($con,"SELECT * FROM `prj_subgroup` where `id`=".$id);
                                                    $row1 = mysqli_fetch_array($fetch1); 
                                                    if(($row1['category_id']) != 0){
                                                        $fetch2 = mysqli_query($con,"SELECT * FROM `prj_category` where `id`=".$row1['category_id']);
                                                        $row2 = mysqli_fetch_array($fetch2); 

                                                    echo "<option value='".$row2['id']."'>".$row2['name']."</option>";
                                                    }
                                                }                                                               
                                            ?>
                                            <option value="">Select Category</option>
                                            <option value='Primary'>Primary</option>
                                            <?php 
                                                $sqll = mysqli_query($con,"select * from `prj_category` where status='1'") or die(mysqli_error($con));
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
                                        <textarea class="form-control" oninput="this.value = this.value.toUpperCase()" name="subgroup_code" id="subgroup_code" rows="1" placeholder="Code" style="resize: none;"><?php if(isset($_GET['id'])) { echo $row['code']; } ?></textarea>
                                        <span id="codeError" class="text-danger"></span>
                                    </div> 
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="lpd">Comment <span id="lblError" style="color: red;font-weight: bold;">*</span></label>
                                        <textarea class="form-control" name="subgroup_comment" id="subgroup_comment" rows="3" placeholder="Comment" style="resize: none;" ><?php if (isset($_GET['id'])) {echo $row['comment'];} ?></textarea>
                                        <span id="commentError" class="text-danger"></span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upprjsbmt"; } else { echo "prjsbmt" ;} ?>" id="prjsbmt"
                                             value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px;">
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
    function group() {
        var group_under = $('#group_under').val();
        if(group_under != 'Primary'){
            $.ajax({
	            url:"addsubgroup_ajax.php",
	            data:{group_under : group_under },
	            type:'POST',
                success:function(response) {
                    var resp = $.trim(response);    
                //   let data = JSON.parse(resp);  
                //   $("#under_name").html(data['under']);
                    var stringLength = resp.length;
                    var last = resp.charAt(stringLength - 1);
                    var number = parseInt(last);
                    var addnumber = number + 1;
                    var code = resp.slice(0, -1) + addnumber;
                    document.getElementById("show_under_group").style.display = 'none';
                    document.getElementById("subgroup_code").innerHTML = code; 
                    document.getElementById("subgroup_code").readOnly = true;
                }
            });
        }else{
            document.getElementById("show_under_group").style.display = 'block'; 
            document.getElementById("subgroup_code").innerHTML = ''; 
        }
    } 
</script>
<script>
    function subcategory() {
        var subcategory_under_name = $('#subcategory_under_name').val();
        if(subcategory_under_name != 'Primary'){
            $.ajax({
                url:"addsubgroup_ajax2.php",
                data:{subcategory_under_name : subcategory_under_name },
                type:'POST',
                success:function(response) {
                    var resp = $.trim(response);    
                    // let data = JSON.parse(resp);
                    var stringLength = resp.length;
                    var last = resp.charAt(stringLength - 1);
                    var number = parseInt(last);
                    var addnumber = number + 1;
                    var code = resp.slice(0, -1) + addnumber;
                    document.getElementById("show_under_subcategory").style.display = 'none';
                    document.getElementById("subgroup_code").innerHTML = code; 
                }
            });
        }else{
            document.getElementById("show_under_subcategory").style.display = 'block';
            document.getElementById("subgroup_code").innerHTML = ''; 
        }
    } 
</script>
<script>
    function validateForm() {
        var subgroup_name = document.getElementById("subgroup_name").value;
        var group_under = document.getElementById("group_under").value;
        var subgroup_code = document.getElementById("subgroup_code").value;
        var subgroup_comment = document.getElementById("subgroup_comment").value;

        var subgroupError = document.getElementById("subsubgroupError");
        var underError = document.getElementById("underError");
        var codeError = document.getElementById("codeError");
        var commentError = document.getElementById("commentError");

        var subgroupInput = document.getElementById("subgroup_name");
        var underInput = document.getElementById("group_under");
        var codeInput = document.getElementById("subgroup_code");
        var commentInput = document.getElementById("subgroup_comment");

        if (subgroup_name.trim() === "") {
            subgroupError.textContent = "Please Enter Name....";
            subgroupError.style.color = "red";
            subgroupInput.style.border = "2px solid red";
            return false;
        } else {
            subgroupError.textContent = "";
            subgroupInput.style.border = "";
        }

        if (group_under.trim() === "") {
            underError.textContent = "Please Select Under Group....";
            underError.style.color = "red";
            underInput.style.border = "2px solid red";
            return false;
        } else {
            underError.textContent = "";
            underInput.style.border = "";
        }

        if (subgroup_code.trim() === "") {
            codeError.textContent = "Please Enter Code....";
            codeError.style.color = "red";
            codeInput.style.border = "2px solid red";
            return false;
        } else {
            codeError.textContent = "";
            codeInput.style.border = "";
        }

        if (subgroup_comment.trim() === "") {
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

    document.getElementById("subgroup_name").addEventListener("input", function() {
        var subgroupError = document.getElementById("subsubgroupError");
        var subgroupInput = document.getElementById("subgroup_name");

        if (this.value.trim() !== "") {
            subgroupError.textContent = "";
            subgroupInput.style.border = "";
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

    document.getElementById("subgroup_code").addEventListener("input", function() {
        var codeError = document.getElementById("codeError");
        var codeInput = document.getElementById("subgroup_code");

        if (this.value.trim() !== "") {
            codeError.textContent = "";
            codeInput.style.border = "";
        }
    });

    document.getElementById("subgroup_comment").addEventListener("input", function() {
        var commentError = document.getElementById("commentError");
        var commentInput = document.getElementById("subgroup_comment");

        if (this.value.trim() !== "") {
            commentError.textContent = "";
            commentInput.style.border = "";
        }
    });
</script>