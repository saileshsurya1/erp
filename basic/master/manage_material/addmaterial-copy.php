<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php');
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
?>
<?php
    if(isset($_POST['prjsbmt'])) // Add query
    {
        $material_name = mysqli_real_escape_string($con, $_POST['material_name']);
        $uom = mysqli_real_escape_string($con, $_POST['uom']);
        $hsn_code = mysqli_real_escape_string($con, $_POST['hsn_code']);
        $lpp = mysqli_real_escape_string($con, $_POST['lpp']);
        $lpd = mysqli_real_escape_string($con, $_POST['lpd']);
        $lpv = mysqli_real_escape_string($con, $_POST['lpv']);
        $subcategory_id = mysqli_real_escape_string($con, $_POST['sub_category']);
        $category_id = mysqli_real_escape_string($con, $_POST['category_id']);
        $subgroup_id = mysqli_real_escape_string($con, $_POST['subgroup_id']);
        $group_id = mysqli_real_escape_string($con, $_POST['group_id']);
        $code = mysqli_real_escape_string($con, $_POST['code']);
        $comment = mysqli_real_escape_string($con, $_POST['comment']);
        $created_on = date('Y-m-d H:i:s');
        $created_by = $_SESSION['ERP_SESS_ID'];

        $check_material = mysqli_query($con, "SELECT * FROM `prj_material` WHERE material_name= '$material_name' AND `uom` = '$uom' AND hsn_code = '$hsn_code' AND lpp = '$lpp' AND lpd='$lpd' AND lpv='$lpv' AND subcategory_id ='$subcategory_id' AND category_id ='$category_id' AND subgroup_id='$subgroup_id' AND group_id ='$group_id' AND comment ='$comment' AND status != 6");
        $checkrows_material = mysqli_num_rows($check_material);

        if($checkrows_material > 0) {
            $msg = "Material Already Exists....";
        } else {
            $query = "INSERT INTO `prj_material` (`material_name`, `uom`, `hsn_code`, `lpp`, `lpd`, `lpv`, `created_on`, `created_by`, `status`, `comment`, `code`, `subcategory_id`, `category_id`, `subgroup_id`, `group_id`, `update_status`, `stage_no`) VALUES ('$material_name', '$uom', '$hsn_code', '$lpp', '$lpd', '$lpv', '$created_on', '$created_by', '0', '$comment', '$code', '$subcategory_id', '$category_id', '$subgroup_id', '$group_id', '0', '0')";

            $sql = mysqli_query($con, $query);

            if($sql) {
                $last_id = mysqli_insert_id($con); 

                // Step 2: Insert data into `prj_material_message_history` using the retrieved `id`
                $message = "Material Name: $material_name added successfully.";
                $message_by = $_SESSION['ERP_SESS_ID'];
                $stage = '0';
                $hold_days = '0';
                $remark = 'Request Raised';
                $hold_end_date = 'NULL';
                $approve_status = '0';

                $history_query = "INSERT INTO `prj_material_message_history` (`meterial_id`, `message`, `created_on`, `message_by`, `stage`, `hold_days`, `remark`, `hold_end_date`, `approve_status`) VALUES ('$last_id', '$message', '$created_on', '$message_by', '$stage', '$hold_days', '$remark', '$hold_end_date', '$approve_status')";

                $history_sql = mysqli_query($con, $history_query);

                if($history_sql) {
                    ///*******notification add*********///
                    $menuurl = "master/manage_material/mngmaterial.php";
                    $menuid = getMenuById($con, $menuurl);
                    $dept_id = getdeptid($con, $empid); // Assuming $empid is defined somewhere in your code
                    $stage_no = '0';
                    $status = '0';
                    $employeeid = getapprover($con, $menuid, $stage_no, $status, "", "", $dept_id, "");
                    $status_type = "Added";
                    $last_id = '';
                    $notmsg = "Material Name: $material_name $status_type By " . $_SESSION['ERP_SESS_FULLNAME'] . " Pending for approval";
                    sendWfnotification($con, $notmsg, $last_id, "Manage Material Details", '', '', $employeeid, $menuurl, $created_by);
                    /*notification */
                    echo "<script>alert('Material Name Added Successfully.')</script>";
                    echo "<script>document.location='mngmaterial.php'</script>";
                }
            }
        }
    }
?>
<?php
if(isset($_POST['upprjsbmt'])) // Update query
{
    $id = mysqli_real_escape_string($con, $_GET['id']);
    $material_name = mysqli_real_escape_string($con, $_POST['material_name']);
    $uom = mysqli_real_escape_string($con, $_POST['uom']);
    $hsn_code = mysqli_real_escape_string($con, $_POST['hsn_code']);
    $lpp = mysqli_real_escape_string($con, $_POST['lpp']);
    $lpd = mysqli_real_escape_string($con, $_POST['lpd']);
    $lpv = mysqli_real_escape_string($con, $_POST['lpv']);
    $subcategory_id = mysqli_real_escape_string($con, $_POST['sub_category']);
    $category_id = mysqli_real_escape_string($con, $_POST['category_id']);
    $subgroup_id = mysqli_real_escape_string($con, $_POST['subgroup_id']);
    $group_id = mysqli_real_escape_string($con, $_POST['group_id']);
    $code = mysqli_real_escape_string($con, $_POST['code']);
    $comment = mysqli_real_escape_string($con, $_POST['comment']);
    
    $up_material = "UPDATE `prj_material` SET `material_name`='$material_name', `uom`='$uom', `hsn_code`='$hsn_code', `lpp`='$lpp', `lpd`='$lpd', `lpv`='$lpv', `status`='0', `comment`='$comment', `code`='$code', `subcategory_id`='$subcategory_id', `category_id`='$category_id', `subgroup_id`='$subgroup_id', `group_id`='$group_id', `update_status`='0' WHERE `id`='$id'";
    
    $up_material_sql = mysqli_query($con, $up_material);

    $message = "Material Name: $material_name updated successfully.";
    $created_at = date("Y-m-d H:i:s");
    $created_by = $_SESSION['ERP_SESS_ID'];
    $stage_no = '0';
    $approve_status = '0';
    $parent_id = $id;
    $remark = "Updated";
    $hold_end_date = 'NULL';

    $up_material_history_details = "INSERT INTO `prj_material_message_history`(`meterial_id`, `message`, `created_on`, `message_by`, `stage`, `hold_days`, `remark`, `hold_end_date`, `approve_status`) VALUES ('$parent_id', '$message', '$created_at', '$created_by', '$stage_no', '0', '$remark', '$hold_end_date', '$approve_status')";
    
    $up_material_history_details_sql = mysqli_query($con, $up_material_history_details);

    if($up_material_sql && $up_material_history_details_sql) {
        ///*******notification add*********///
        $menuurl = "master/manage_material/mngmaterial.php";
        $menuid = getMenuById($con, $menuurl);
        $dept_id = getdeptid($con, $empid);
        $stage_no = '0';
        $status = '0';
        $employeeid = getapprover($con, $menuid, $stage_no, $status, "", "", $dept_id, "");
        $status_type = "Updated";
        $last_id = '';
        $notmsg = "Material Name: $material_name $status_type By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
        sendWfnotification($con, $notmsg, $last_id, "Manage Material Details", '', '', $employeeid, $menuurl, $created_by);
        
        /*notification */
        echo "<script>alert('Material Name Updated Successfully.')</script>";
        echo "<script>document.location='mngmaterial.php'</script>";
    } else {
        echo "<script>alert('Error updating Material Name.')</script>";
    }
}
?>


<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT * FROM `prj_material` where `id`=".$id);
        $row = mysqli_fetch_array($fetch);
    }
?>

<title><?php if(isset($_GET['id'])) { echo "Update Material Name :"; } else { echo "Add Material Name :" ;} ?> : Suryam Group</title>
<style>
    .error-message {
        color: red;
    }
</style>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <h4 class="m-1"><?php if(isset($_GET['id'])) { echo "Update Material Name :"; } else { echo "Add Material Name :" ;} ?></h4>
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
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" autocomplete="off" >
                            <div class="form-row">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="material_name">Material Name :<span id="lblError" style="color: red;font-weight: bold;">*</span></label>
    					                <input type="text" class="form-control" name="material_name" id="material_name" value="<?php if(isset($_GET['id'])) { echo $row['material_name']; } ?>" placeholder="Enter Material Name....." autocomplete='off'>
                                        <span id="material_name_error" class="error-message"></span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="uom">Unit Of Measurement :</label>
                                        <select name="uom" id="uom" class="form-control select2">
                                            <?php
                                                if(isset($_GET['id'])) { // Only for Update Purpose

                                                $unit=mysqli_query($con,"SELECT * FROM `prj_material` WHERE `id` = ".$_GET['id']);
                                                $getunit = mysqli_fetch_object($unit);

                                                echo '<option value="'. $getunit->uom . '">' . $getunit->uom .'</option>';
                                                }
                                            ?>
                                            <option value="">--Select Measurement Unit--</option>
                                            <option value="KG">KG</option>
                                            <option value="Nos">Nos</option>
                                            <option value="Mtr">Mtr</option>
                                            <option value="Ltr">Ltr</option>
                                            <option value="Set">Set</option>
                                            <option value="Bag">Bag</option>
                                            <option value="Pcs">Pcs</option>
                                            <option value="Ft">Ft</option>
                                            <option value="Roll">Roll</option>
                                            <option value="Cum">Cum</option>
                                            <option value="Sqft">Sqft</option>
                                        </select>
                                        <span id="uom_error" class="error-message"></span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="hsn_code">HSN Code :</label>
                                        <input type="text" class="form-control" name="hsn_code" id="hsn_code" value="<?php if(isset($_GET['id'])) { echo $row['hsn_code']; } ?>" placeholder="Enter HSN Code....." autocomplete='off'>
                                        <span id="hsn_code_error" class="error-message"></span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="lpp">Last Purchased Price :</label>
                                        <input type="text" class="form-control" name="lpp" id="lpp" value="<?php if(isset($_GET['id'])) { echo $row['lpp']; } ?>" placeholder="Last Purchased Price" autocomplete='off'>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="lpd">Last Purchased Date :</label>
                                        <input type="date" class="form-control" name="lpd" id="lpd" value="<?php if(isset($_GET['id'])) { echo $row['lpd']; } ?>" placeholder="Last Purchased Date" autocomplete='off' style="line-height: 16px;">
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="lpv">Last Purchased Vendor :</label>
                                        <input type="text" class="form-control" name="lpv" id="lpv" value="<?php if(isset($_GET['id'])) { echo $row['lpv']; } ?>" placeholder="Last Purchased Vendor" autocomplete='off'>
                                    </div>
                                </div>
                            </div>
                                <div class="col-lg-12 col-md-12 p-0">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                                        <?php if ((isset($_GET['id'])) && (($row['subgroup_id']) != '')){?>
                                        <div class="col-lg-3" id="subgroup_view">  
                                        <?php }else{?>    
                                            <div class="col-lg-3" id="subgroup_view"> 
                                            <?php }?>
                                            <div class="form-group">
                                                <label for="lpv">Sub Group :</label>
                                                <select name="subgroup_id" id="subgroup_id" class="form-control" onchange="sub_group_action()">
                                            <?php

                                            if (isset($_GET['id'])){


                                                $fetch1 = mysqli_query($con,"SELECT * FROM `prj_material` where `id`=".$id);
                                                $row1 = mysqli_fetch_array($fetch1); 
                                            if(($row1['subgroup_id']) != ''){
                                                if(($row1['subgroup_id']) == 'Primary'){
                                                    echo "<option value='Primary'>Primary</option>";
                                                }else{
                                                    $fetch1 = mysqli_query($con,"SELECT * FROM `prj_subgroup` where `id`=".$row1['subgroup_id']);
                                                    $row1 = mysqli_fetch_array($fetch1); 
                                                
                                                
                                                echo "<option value='".$row1['id']."'>".$row1['name']."</option>";
                                                
                                                }
                                            }


                                            }
                                            ?>
                                        <option value="">--Select Sub Group--</option>
                                        <option value="Primary">Primary</option>
                                        <?php 

                                        $sqll = mysqli_query($con,"select * from `prj_subgroup` where status='1'") or die(mysqli_error($con));

                                        while($rr = mysqli_fetch_object($sqll)){

                                        $ids = $rr->id;

                                        $name = $rr->name;

                                        ?><option value="<?php echo $ids; ?>"><?php echo $name; ?></option><?php	

                                        } ?>

                                        </select>
                                            </div>
                                        </div>

                                        <?php if ((isset($_GET['id'])) && (($row['group_id']) != '')){?>
                                        <div class="col-lg-3" id="group_view">  
                                        <?php }else{?>    
                                            <div class="col-lg-3" id="group_view" style="display: none;"> 
                                            <?php }?>
                                            <div class="form-group">
                                                <label for="lpv">Group :</label>
                                                <select name="group_id" id="group_id" class="form-control" onchange="group_action()">
                                        <?php

                                            if (isset($_GET['id'])){

                                                $fetch1 = mysqli_query($con,"SELECT * FROM `prj_material` where `id`=".$id);
                                                $row1 = mysqli_fetch_array($fetch1); 
                                            if(($row1['group_id']) != ''){
                                                if(($row1['group_id']) == 'Primary'){
                                                    echo "<option value='Primary'>Primary</option>";
                                                }else{
                                                    $fetch1 = mysqli_query($con,"SELECT * FROM `prj_group` where `id`=".$row1['group_id']);
                                                    $row1 = mysqli_fetch_array($fetch1); 
                                                
                                                
                                                echo "<option value='".$row1['id']."'>".$row1['name']."</option>";
                                                
                                                }
                                            }
                                            }

                                        ?>
                                        <option value="">--Select Group--</option>
                                        <option value="Primary">Primary</option>
                                        <?php 
                                        $sqll = mysqli_query($con,"select * from `prj_group` where status='1'") or die(mysqli_error($con));

                                        while($rr = mysqli_fetch_object($sqll)){

                                        $ids = $rr->id;

                                        $name = $rr->name;

                                        ?><option value="<?php echo $ids; ?>"><?php echo $name; ?></option><?php	

                                        } ?>

                                        </select>
                                            </div>
                                        </div>

                                        <?php if ((isset($_GET['id'])) && (($row['subcategory_id']) != '')){?>
                                        <div class="col-lg-3" id="subcategory_view">  
                                        <?php }else{?>    
                                            <div class="col-lg-3" id="subcategory_view" style="display: none;"> 
                                            <?php }?>
                                            <div class="form-group">
                                                <label for="lpv">Sub Category :</label>
                                                <select name="sub_category" id="sub_category" class="form-control" onchange="sub_category_action()">
                                        
                                                <?php

                                                    if (isset($_GET['id'])){

                                                        if(($row['subcategory_id']) == 'Primary'){
                                                            echo "<option value='Primary'>Primary</option>";
                                                        }else{
                                                            $fetch1 = mysqli_query($con,"SELECT * FROM `prj_subcategory` where `id`=".$row['subcategory_id']);
                                                            $row1 = mysqli_fetch_array($fetch1); 


                                                    echo "<option value='".$row1['id']."'>".$row1['name']."</option>";
                                                        
                                                        }
                                                    }

                                                ?>                            
                                                <option value="">--Select Sub Category--</option>
                                                <option value="Primary">Primary</option>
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
                                        <?php if ((isset($_GET['id'])) && (($row['category_id']) != '')){?>
                                        <div class="col-lg-3" id="category_view">  
                                        <?php }else{?>    
                                            <div class="col-lg-3" id="category_view" style="display: none;"> 
                                            <?php }?>
                                            <div class="form-group">
                                                <label for="lpv">Category :</label>
                                                <select name="category_id" id="category_id" class="form-control" onchange="category_action()">
                                                <?php

                                                    if (isset($_GET['id'])){

                                                        $fetch1 = mysqli_query($con,"SELECT * FROM `prj_material` where `id`=".$id);
                                                        $row1 = mysqli_fetch_array($fetch1); 
                                                        if(($row1['category_id']) != ''){
                                                            if(($row1['category_id']) == 'Primary'){
                                                            //echo "<option value='Primary'>Primary</option>";
                                                            }else{
                                                                $fetch1 = mysqli_query($con,"SELECT * FROM `prj_category` where `id`=".$row1['category_id']);
                                                                $row1 = mysqli_fetch_array($fetch1); 
                                                            
                                                            
                                                            echo "<option value='".$row1['id']."'>".$row1['name']."</option>";
                                                            
                                                            }
                                                        }

                                                    }
                                                ?>
                                                <option value="">--Select Category--</option>
                                                <!-- <option value="Primary">Primary</option> -->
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
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="lpp">Code</label>
                                        <textarea class="form-control" name="code" id="code" rows="1" placeholder="Code" readonly style="resize: none; readonly"><?php if(isset($_GET['id'])) { echo $row['code']; } ?></textarea>
                                        <span id="code_error" class="error-message"></span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="lpv">Comment</label>
                                        <textarea class="form-control" name="comment" id="comment" rows="4"  placeholder="Comment" autocomplete='off' style="resize: none;"><?php if(isset($_GET['id'])) { echo $row['comment']; } ?></textarea>
                                        <span id="comment_error" class="error-message"></span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upprjsbmt"; } else { echo "prjsbmt" ;} ?>" id="prjsbmt"
                                            value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="margin-top: 34px;">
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
        var sub_category = $('#sub_category').val();
        if(sub_category != 'Primary'){
            $.ajax({
                url:"addmaterial_ajax.php",
                data:{sub_category : sub_category },
                type:'POST',
                success:function(response) {
                    var resp = $.trim(response);    
                    // let data = JSON.parse(resp);
                    var stringLength = resp.length;
                    var last = resp.charAt(stringLength - 1);
                    var number = parseInt(last);
                    var addnumber = number + 1;
                    var code = resp.slice(0, -1) + addnumber;
                    document.getElementById("code").innerHTML = code;
                    document.getElementById("category_view").style.display = 'none';
                    //document.getElementById("subgroup_view").style.display = 'none';
                    // document.getElementById("group_view").style.display = 'none';
                    document.getElementById("category_id").value= '' ;
                    //document.getElementById("subgroup_id").value= '' ;
                    //document.getElementById("group_id").value= '' ;
                    document.getElementById("code").readOnly = true;
                }
            });
        }else{
            document.getElementById("category_view").style.display = 'block';
            document.getElementById("code").innerHTML = '';
            document.getElementById("code").readOnly = true;
        }            
    }
    function category_action(){
        var category_id = $('#category_id').val();
        if(category_id != 'Primary'){
            $.ajax({
                url:"addmaterial_ajax2.php",
                data:{category_id : category_id },
                type:'POST',
                success:function(response) {
                    var resp = $.trim(response);    
                    // let data = JSON.parse(resp);        
                    var stringLength = resp.length;
                    var last = resp.charAt(stringLength - 1);
                    var number = parseInt(last);
                    var addnumber = number + 1;
                    var code = resp.slice(0, -1) + addnumber;
                    document.getElementById("code").innerHTML = resp;
                    //document.getElementById("subgroup_view").style.display = 'none';
                    //document.getElementById("group_view").style.display = 'none';
                    // document.getElementById("subgroup_id").value= '' ;
                    //document.getElementById("group_id").value= '' ;
                    document.getElementById("code").readOnly = true;
                }
            });
        }else{
            document.getElementById("subgroup_view").style.display = 'block';
            document.getElementById("code").innerHTML = '';
            document.getElementById("code").readOnly = false;
        }       
    }
    function sub_group_action(){
        var subgroup_id = $('#subgroup_id').val();
        if(subgroup_id != 'Primary'){
            $.ajax({
                url:"addmaterial_ajax3.php",
                data:{subgroup_id : subgroup_id },
                type:'POST',
                success:function(response) {
                    var resp = $.trim(response);    
                    // let data = JSON.parse(resp);
                    var stringLength = resp.length;
                    var last = resp.charAt(stringLength - 1);
                    var number = parseInt(last);
                    var addnumber = number + 1;
                    var code = resp.slice(0, -1) + addnumber;
                    document.getElementById("code").innerHTML = code;
                    document.getElementById("category_view").style.display = 'none';
                    document.getElementById("subcategory_view").style.display = 'none';
                    document.getElementById("group_view").style.display = 'none';
                    document.getElementById("group_id").value= '' ;
                    document.getElementById("category_id").value= '' ;
                    document.getElementById("sub_category").value= '' ;
                    document.getElementById("code").readOnly = true;
                }
            });
        }else{
            document.getElementById("group_view").style.display = 'block';
            document.getElementById("code").innerHTML = '';
            document.getElementById("code").readOnly = true;
        }            
    }
    function group_action(){
        var group_id = $('#group_id').val();
        if(group_id != 'Primary'){
            $.ajax({
                url:"addmaterial_ajax4.php",
                data:{group_id : group_id },
                type:'POST',
                success:function(response) {
                    var resp = $.trim(response);    
                    // let data = JSON.parse(resp);
                    var stringLength = resp.length;
                    var last = resp.charAt(stringLength - 1);
                    var number = parseInt(last);
                    var addnumber = number + 1;
                    var code = resp.slice(0, -1) + addnumber;
                    document.getElementById("category_view").style.display = 'none';
                    document.getElementById("subcategory_view").style.display = 'none';
                    document.getElementById("code").innerHTML = code;
                    document.getElementById("category_id").value= '' ;
                    document.getElementById("sub_category").value= '' ;
                    document.getElementById("code").readOnly = true;
                }
            });
        }else{
            document.getElementById("code").innerHTML = '';
            document.getElementById("code").readOnly = true;
            document.getElementById("subcategory_view").style.display = 'block';
        }            
    }
    
</script>



<script>
    // Form Validation
    $(document).ready(function(){
        $("#prjsbmt").click(function(){
            var material_name = $("#material_name").val();
            var uom = $("#uom").val();
            var hsn_code = $("#hsn_code").val();
            var code = $("#code").val();
            var comment = $("#comment").val();
            var isValid = true;

            // Reset borders and error messages
            $(".form-control").css("border", "1px solid #D3D3D3");
            $(".error-message").text("");

            // Checking for Blank Fields and Validations
            if(material_name ==''){
                $('#material_name').css("border","2px solid #ec1313");
                $('#material_name_error').text("Enter the Material Name");
                $('#material_name').focus();
                isValid = false;
            }
            else if(code ==''){
                $('#code').css("border","2px solid #ec1313");
                $('#code_error').text("Enter Code");
                $("#code").focus();
                isValid = false;
            }
            else if(comment ==''){
                $('#comment').css("border","2px solid #ec1313");
                $('#comment_error').text("Enter Comment");
                $("#comment").focus();
                isValid = false;
            }
            <?php if(!isset($_GET['id'])) {?>
            else if(/^[A-Za-z0-9\-\s^.^,^°^½^¼^/]+$/.test(material_name) == false) {
                $('#material_name').css("border","2px solid #ec1313");
                $('#material_name_error').text("Special Characters are not allowed.");
                $('#material_name').focus();
                isValid = false;
            }
            <?php } ?>
            else if(uom ==''){
                $("#uom").css("border","2px solid #ec1313");
                $('#uom_error').text("Select UOM");
                $("#uom").focus();
                isValid = false;
            }
            else if(hsn_code ==''){
                $('#hsn_code').css("border","2px solid #ec1313");
                $('#hsn_code_error').text("Enter HSN Code");
                $("#hsn_code").focus();
                isValid = false;
            }
            else if(!/^[0-9]+$/.test(hsn_code)){
                $('#hsn_code').css("border","2px solid #ec1313");
                $('#hsn_code_error').text("Only enter numeric Characters");
                $("#hsn_code").focus();
                isValid = false;
            }

            return isValid;
        });
    });

    $(function () {
        $("#material_name").keypress(function (e) {
            var keyCode = e.keyCode || e.which;
            $("#lblError").html("");
 
            // Regex for Valid Characters i.e. Alphabets and Numbers.
            var regex = /^[A-Za-z0-9\-\s^.^,^°^½^¼^/]+$/;
 
            // Validate TextBox value against the Regex.
            var isValid = regex.test(String.fromCharCode(keyCode));
            if (!isValid) {
                $("#lblError").html("Only Alphabets and Numbers allowed.");
            }
 
            return isValid;
        });
    });
</script>




