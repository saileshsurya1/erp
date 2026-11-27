<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php');
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
?>

<?php 
    if(isset($_POST['upprjsbmt'])) // Update query
    {
        $id = $_GET['id'];
        $category_name = mysqli_real_escape_string($con,$_POST['category_name']);
        $category_id = mysqli_real_escape_string($con,$_POST['category_under']);
        $category_code = mysqli_real_escape_string($con,$_POST['category_code']);
        $category_comment = mysqli_real_escape_string($con,$_POST['category_comment']);

        $up_subcategory="UPDATE `prj_subcategory`SET `name`='$category_name',`category_id`='$category_id',`code`='$category_code', `comment`='$category_comment', `status`= 0  WHERE `id`=".$id;
        $up_subcategory_sql = mysqli_query($con , $up_subcategory);

        $message = "Sub Category Name: ".$category_name." updated successfully. ";
        $created_at = date("Y-m-d H:i:s");
        $created_by = $_SESSION['ERP_SESS_ID'];
        $stage_no = '0';
        $approve_status = '0';
        $parent_id = $id;
        $remark = "Updated"; 
        $hold_end_date = '0000-00-00'; 
        
        $up_subcategory_history_details = "INSERT INTO `prj_subcategory_message_history`(`parent_id`, `message`, `hold_days`, `created_on`, `message_by`, `remark`, `stage`, `hold_end_date`, `approve_status`) VALUES ('$parent_id', '$message', '0', '$created_at', '$created_by','$remark', '$stage_no', $hold_end_date, '$approve_status')";
        $up_subcategory_history_details_sql = mysqli_query($con, $up_subcategory_history_details);
        
        if($up_subcategory && $up_subcategory_history_details_sql) { 
            ///*******notification add*********///
           $menuurl = "master/manage_category/mngsub_category.php";
           $menuid = getMenuById($con,$menuurl);
           $dept_id = getdeptid($con,$empid);
           $stage_no = '0';
           $status = '0';
           $employeeid = getapprover($con,$menuid,$stage_no ,$status ,"","",$dept_id,"");
           $status_type = "Updated";
           $last_id = '';
           $notmsg = "Sub Category Name :". $category_name ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
           sendWfnotification($con,$notmsg,$last_id,"Manage Category Details",'','',$employeeid,$menuurl,$created_by);
           /*notification */
           echo "<script>alert('Sub Category Name Updated Successfully.')</script>";
           echo "<script>";
           echo "document.location='mngsub_category.php'";
           echo "</script>";    
        } 
    }
?>

<?php
    if(isset($_GET['id'])) // Fetch query w.r.t `id` 
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT * FROM `prj_subcategory` where `id`=".$id);
        $row = mysqli_fetch_array($fetch);
    }
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <h4 class="m-1">Update Sub Category :</h4>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <div class="list_icon text-right mt-1">
                    <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" autocomplete="off" onsubmit="return validateForm()">
                            <div class="form-row">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="category_name">Name <span id="lblError" style="color: red;font-weight: bold;">*</span></label>
                                        <input type="text" oninput="this.value = this.value.toUpperCase()" class="form-control" name="category_name" id="category_name" value="<?php echo isset($row['name']) ? $row['name'] : ''; ?>" placeholder="Enter Name..." autocomplete='off'>
                                        <span id="categoryError" class="text-danger"></span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="uom">Under Category <span id="lblError" style="color: red;font-weight: bold;">*</span></label>
                                        <select name="category_under" id="category_under" class="form-control select2" onchange="sub_category_action()">
                                            <option value="">--Select  Category--</option>
                                            <?php 

                                                if (isset($_GET['id'])){
                                                    if(($row['category_id']) == 'Primary'){
                                                        echo "<option value='Primary'>Primary</option>";
                                                    }else{
                                                        $fetch1 = mysqli_query($con,"SELECT * FROM `prj_category` where `id`=".$row['category_id']);
                                                        $row1 = mysqli_fetch_array($fetch1); 
                                                    
                                                    
                                                    echo "<option value='".$row1['id']."'>".$row1['name']."</option>";
                                                    
                                                    }
                                                }
                                            ?> 
                                        </select>
                                        <span id="underError" class="text-danger"></span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="lpp">Code <span id="lblError" style="color: red;font-weight: bold;">*</span></label>
                                        <textarea class="form-control" oninput="this.value = this.value.toUpperCase()" name="category_code" id="category_code" rows="1" placeholder="Code" style="resize: none;"><?php echo isset($row['code']) ? $row['code'] : ''; ?></textarea>
                                        <span id="codeError" class="text-danger"></span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="lpd">Comment <span id="lblError" style="color: red;font-weight: bold;">*</span></label>
                                        <textarea class="form-control" name="category_comment" id="category_comment" rows="3" placeholder="Categoty Comment...." style="resize: none;" ><?php echo isset($row['comment']) ? $row['comment'] : ''; ?></textarea>
                                        <span id="commentError" class="text-danger"></span>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <input type="submit" name="upprjsbmt" id="prjsbmt" value="UPDATE" class="btn btn-success mr-2" style="margin-top: 24px;">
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
    function sub_category_action() {
        var category_under = $('#category_under').val();
        //alert(category_under);
        if(category_under != 'Primary'){
            $.ajax({    
	            url:"addsubcategory_ajax.php",
	            data:{category_under : category_under },
	            type:'POST',
	            success:function(response) {
		            var resp = $.trim(response); 
                    //alert(resp);
                    //alert("Selected Code Under -" + resp);
                    var stringLength = resp.length;
                    var last = resp.charAt(stringLength - 1);
                    var number = parseInt(last);
                    var addnumber = number + 1;
                    //alert(resp.slice(0, -1));
                    var code = resp.slice(0, -1) + addnumber;
                    document.getElementById("category_code").innerHTML = code;
                    document.getElementById("category_code").readOnly = true;
                    }
                });
        }else{
            document.getElementById("category_code").innerHTML = '';
        }              
    } 
</script>
<script>
    function validateForm(){
        var categorynm = document.getElementById("category_name").value;
        var categoryunder = document.getElementById("category_under").value;
        var categorycode = document.getElementById("category_code").value;
        var categorycomment = document.getElementById("category_comment").value;
        
        var categoryError = document.getElementById("categoryError");
        var underError = document.getElementById("underError");
        var codeError = document.getElementById("codeError");
        var commentError = document.getElementById("commentError");
        
        var categoryInput = document.getElementById("category_name");
        var underInput = document.getElementById("category_under");
        var codeInput = document.getElementById("category_code");
        var commentInput = document.getElementById("category_comment");

        if (categorynm.trim() === "") {
            categoryError.textContent = "Please Enter Name....";
            categoryError.style.color = "red"; 
            categoryInput.style.border = "2px solid red"; 
            return false;
        } else {
            categoryError.textContent = "";
            categoryInput.style.border = "";
        }
        
        if (categoryunder.trim() === "") {
            underError.textContent = "Please Select Under Category....";
            underError.style.color = "red"; 
            underInput.style.border = "2px solid red"; 
            return false;
        } else {
            underError.textContent = "";
            underInput.style.border = "";
        }

        if (categorycode.trim() === "") {
            codeError.textContent = "Please Enter Code....";
            codeError.style.color = "red"; 
            codeInput.style.border = "2px solid red"; 
            return false;
        } else {
            codeError.textContent = "";
            codeInput.style.border = "";
        }

        if (categorycomment.trim() === "") {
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

    document.getElementById("category_name").addEventListener("input", function() {
        var categoryError = document.getElementById("categoryError");
        var categoryInput = document.getElementById("category_name");
        
        if (this.value.trim() !== "") {
            categoryError.textContent = "";
            categoryInput.style.border = ""; 
        }
    });

    document.getElementById("category_under").addEventListener("select", function() {
        var underError = document.getElementById("underError");
        var underInput = document.getElementById("category_under");
        
        if (this.value.trim() !== "") {
            underError.textContent = "";
            underInput.style.border = ""; 
        }
    });

    document.getElementById("category_code").addEventListener("input", function() {
        var codeError = document.getElementById("codeError");
        var codeInput = document.getElementById("category_code");
        
        if (this.value.trim() !== "") {
            codeError.textContent = "";
            codeInput.style.border = ""; 
        }
    });

    document.getElementById("category_comment").addEventListener("input", function() {
        var commentError = document.getElementById("commentError");
        var commentInput = document.getElementById("category_comment");
        
        if (this.value.trim() !== "") {
            commentError.textContent = "";
            commentInput.style.border = ""; 
        }
    });
</script>