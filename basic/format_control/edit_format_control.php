<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php 
   session_start(); // Start the session
   $sessionId = $_SESSION['ERP_SESS_ID'];
   
   if (isset($_GET['id'])) {
       $id = $_GET['id'];
   
       // Fetch old data from `raise_format_control` table
       $query = "SELECT * FROM raise_format_control WHERE id = $id";
       $result = mysqli_query($con, $query);
       $data = mysqli_fetch_assoc($result);
   
       // Assign the fetched data to variables
       $raiser_pn = $data['raiser_pn'];
       $raiser_dept_id = $data['raise_pd'];
       $description = $data['description'];
       $raised_dt = $data['raised_dt'];
       $formatCreatedBy = $data['format_created_by'];
       $formatName = $data['format_name'];
       $formatToBeUsed = explode(',', $data['format_to_be_used_by_dept']);
       $attachment = $data['attachment'];
       $dept_nm = $_POST['dept_nm'];

        // Access full name from mstr_emp table using session ID  
        $query1 = "SELECT  * FROM mstr_emp where id='$sessionId'";
        $result1 = mysqli_query($con, $query1);
        $row1 = mysqli_fetch_assoc($result1);
        $fullname = $row1['fullname'];

        // Access department name from hr_department table using session ID


        $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='".$sessionId."'");
        $res = mysqli_fetch_object($qry);
        $m_ref = $res->mstr_ref_id;

        if($m_ref == 0) {
            $ftchmstrdata = mysqli_query($con, "SELECT z.dept_name, z.id, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id=z.id AND y.location_id=k.id AND x.id='".$sessionId."'");
        } else {
            $ftchmstrdata = mysqli_query($con, "SELECT z.dept_name, z.id, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=z.id AND y.location_id=k.id AND y.ref_id='$m_ref'");
        }

        $afmstrdata = mysqli_fetch_object($ftchmstrdata);
            $dept_id = $afmstrdata->id;

        $dept_query = mysqli_query($con, "SELECT dept_name FROM hr_department WHERE id='$dept_id'");
        $dept_result = mysqli_fetch_object($dept_query);
        $raiser_dept_name = $dept_result->dept_name;  
    }
?>

<?php
    if (isset($_POST['updateData'])) {
        // Get the new values from the submitted form
        $raiser_pn_new = $_POST['raiser_id_new'];
        $raiser_dept_id_new = $_POST['raiser_dept_id'];
        $formatName_new = $_POST['formatName'];
        $formatToBeUsed_new = implode(',', $_POST['formatToBeUsed']);
        $description_new = $_POST['description'];
        $raised_dt_new = $_POST['from_date'];
        $formatCreatedBy_new = $_POST['formatCreatedBy'];
        $dept_nm_new=$_POST['dept_nm'];
        $id=$_POST['edit_id'];

        if (!empty($_FILES['attachment']['name'])) {
            $attachment_new = $_FILES['attachment']['name'];
            $target_directory = "uploads/";
            $target_path = $target_directory . $attachment_new;
            $attachment_tmp_name = $_FILES['attachment']['tmp_name'];
            move_uploaded_file($attachment_tmp_name, $target_path);

            $updateQuery = "UPDATE raise_format_control SET
            raiser_pn = '$raiser_pn_new',
            raise_pd = '$raiser_dept_id_new',
            format_name = '$formatName_new',
            format_to_be_used_by_dept = '$formatToBeUsed_new',
            `description` = '$description_new',
            raised_dt = '$raised_dt_new',
            format_created_by = '$formatCreatedBy_new',
            attachment = '$attachment_new',
            dept_nm= ' $dept_nm_new'
            WHERE id = $id";
        }else{
            $attachment_new = "";
            $updateQuery = "UPDATE raise_format_control SET
            raiser_pn = '$raiser_pn_new',
            raise_pd = '$raiser_dept_id_new',
            format_name = '$formatName_new',
            format_to_be_used_by_dept = '$formatToBeUsed_new',
            `description` = '$description_new',
            raised_dt = '$raised_dt_new',
            format_created_by = '$formatCreatedBy_new'
            dept_nm= '$dept_nm_new'
            WHERE id = $id";
        }

        
        // Insert the updated data into raise_format_control_edit_new table
        if (mysqli_query($con, $updateQuery)) {
            // After updating the main table, insert the updated data into `raise_format_control_edit_new` table
                 $insertQuery = "INSERT INTO raise_format_control_edit_new 
                (raiser_id, raiser_pn_new, raiser_pd_new, format_name_new, format_to_be_used_by_dept_new, description_new, attachment_new, raised_at_new, format_created_by_new, status_new, stage_no_new,dept_nm_new)
                VALUES 
                ('$id', '$raiser_pn_new', '$raiser_dept_id_new', '$formatName_new', '$formatToBeUsed_new', '$description_new', '$attachment_new', '$raised_dt_new', '$formatCreatedBy_new', ' ', '','$dept_nm_new')";
    
            if (mysqli_query($con, $insertQuery)) {
                echo "<script>window.location.href = 'format_control_list.php'</script>";
                exit();
            } else {
                // // Handle the case where insertion into `raise_format_control_edit_new` table fails
                // echo "Error inserting data into raise_format_control_edit_new table: " . mysqli_error($con);
            }
        } else {
            // // Handle the case where the update operation on `raise_format_control` table fails
            // echo "Error updating data in raise_format_control table: " . mysqli_error($con);
        }
    }
?>
<?php require_once '../new_header.php' ?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/css/bootstrap-multiselect.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.min.js"></script>
<style type="text/css">
    .iti 
    {
        position: relative;
        display: block;
    }
</style>

<script>
    function showEmpDept(str) {
    var xhttp;
    xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
        document.getElementById("showEmpDept").innerHTML = this.responseText;
        }
    };
    xhttp.open("GET", "getEmpDept.php?q="+str, true);
    xhttp.send();   
    }
</script>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-3">
                <h4 class=""> Edit Format Control Page</h4>
            </div>
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                <h6 class="fw-bolder m text-center text-danger">* Kindly don't refresh the page while Entering the Details.</h6>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1">
                <div class="list_icon text-right mt-1">
                    <a href="javascript: history.go(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <form action="" class="form-row" method="post" onsubmit="return validateForm()" name="format_control" id="format_control" enctype="multipart/form-data">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Raiser Person Name</label>
                                        <input type="text" name="raiser_pn" class="form-control" placeholder="Enter your raiser person name" value="<?php echo $fullname;?>" readonly>
                                        <input type="hidden" name="raiser_id_new" class="form-control" placeholder="Enter your raiser person name" value="<?php echo $sessionId;?>" >
                                        <input type="hidden" name="edit_id" class="form-control" value="<?php echo $id;?>" >
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Raiser Person Dept.</label>
                                       
                                        <input type="text" name="raise_pd" class="form-control" placeholder="Enter your raiser person dept." value="<?php echo $raiser_dept_name;?>" readonly>
                                        <input type="hidden" name="raiser_dept_id" class="form-control" placeholder="Enter your raiser person dept." value="<?php echo $dept_id;?>" >
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Format Name</label>
                                        <select class="form-control select2" id="formatName" name="formatName">
                                            <option>---Select Format Name---</option>
                                            <?php
                                            // Perform the query to fetch format names from the table
                                            $query = "SELECT x.*,y.mstr_type FROM master_type_dtls x,master_type y WHERE x.parent_id = y.id AND y.mstr_type='FORMAT CONTROL'  ";
                                            $result = mysqli_query($con, $query);

                                            // Iterate through the result and create the dropdown options
                                            while ($row = mysqli_fetch_assoc($result)) {
                                            $id1 = $row['id'];
                                            $format_Name = $row['mstr_type_value'];
                                            ?>
                                            <option value='<?php echo $id1;?>' <?php if($id1==$formatName){echo "selected";}?>><?php echo $format_Name;?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group"> 
                                        <label>Format To Be Used By Dept</label>
                                        <select class="form-control select2" name="formatToBeUsed[]" id="formatToBeUsed" multiple="multiple">
                                            <?php
                                                // Fetch data from hr_department table
                                                $query = "SELECT id, dept_name FROM hr_department";
                                                $result = mysqli_query($con, $query);

                                                // Get an array of departments already selected for the format
                                                $selectedDepartmentsQuery = "SELECT format_to_be_used_by_dept FROM raise_format_control WHERE id = $id";
                                                $selectedDepartmentsResult = mysqli_query($con, $selectedDepartmentsQuery);
                                                $selectedDepartmentsData = mysqli_fetch_assoc($selectedDepartmentsResult);
                                                $selectedDepartments = explode(',', $selectedDepartmentsData['format_to_be_used_by_dept']);

                                                // Generate options dynamically
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    $deptId = $row['id'];
                                                    $deptName = $row['dept_name'];
                                                    ?>
                                                    <option value='<?php echo $deptId;?>' <?php if(in_array($deptId, $selectedDepartments)) echo 'selected'; ?>> <?php echo $deptName;?></option>
                                                <?php
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <!-- Multiple select -->
                                <script>
                                  $('#formatToBeUsed').select2();
                                </script>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Description</label>
                                        <textarea class="form-control" rows="2" id="description" name="description"><?php echo $description; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Attachment</label>
                                        <input type="file" class="form-control p-1" id="attachment" name="attachment" >
                                        <?php
                                        if (isset($_GET['id'])) {
                                            $id = $con->real_escape_string($_GET['id']);

                                            // Prepare and execute the SQL query
                                            $query = "SELECT attachment FROM raise_format_control WHERE id = '$id'";
                                            $result = $con->query($query);

                                            if ($result && $result->num_rows > 0) {
                                                $fetch = $result->fetch_object();
                                                if ($fetch->attachment != '') {
                                                    ?>
                                                    <a href="uploads/<?php echo $fetch->attachment; ?>" target="_blank" p-3=""><?php echo $fetch->attachment; ?></a>
                                                    <input type="hidden" name="oldattachment" value="<?php echo $fetch->attachment; ?>" class="form-control">
                                                    <?php
                                                }
                                            }
                                        } else {
                                            ?>
                                            <input type="text" class="form-control" readonly>
                                            <?php
                                        }
                                        ?>
                                        <span style="color: #008000;">Only pdf, exel, doc,png format  upto 2 mb files supported.</span>
                                        <p id="message" style="color: red;"></p>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="date">Raised Date & Time</label>
                                        <div class="input-group date" id="datetimepicker1">
                                            <input type="text" class="form-control" name="from_date" id="id_0" placeholder="Select Date $ Time" value="<?php echo $raised_dt; ?>" autocomplete="off" readonly>
                                            <span class="input-group-addon" >
                                                <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Format Created By</label>
                                        <select class="form-control select2" id="formatCreatedBy" name="formatCreatedBy" onchange="showEmpDept(this.value)">
                                            <option>---Select Format Created By---</option>
                                            <?php
                                                // Fetch all the IDs and names from the database table
                                                $query = "SELECT id, fullname FROM mstr_emp WHERE status='1'";
                                                $result = mysqli_query($con, $query);

                                                // Check if the query was successful and if any rows were returned
                                                if ($result && mysqli_num_rows($result) > 0) {
                                                    while ($row = mysqli_fetch_assoc($result)) {
                                                        $employeeId = $row['id'];
                                                        $employeeName = $row['fullname'];

                                                        // Display each employee as an option in the dropdown
                                                        $selected = ($employeeId == $formatCreatedBy) ? "selected" : "";
                                                        echo "<option value='$employeeId' $selected>$employeeName</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group" id="showEmpDept">
                                        <label>Dept.</label>
                                        <?php
                                        $query = "SELECT rfc.dept_nm, hd.dept_name FROM raise_format_control AS rfc JOIN hr_department AS hd ON rfc.dept_nm = hd.id WHERE rfc.id = '$id'"; // You can replace '1' with the appropriate id value

                                        $result = mysqli_query($con, $query);

                                        if ($row = mysqli_fetch_assoc($result)) {
                                            $deptName = $row['dept_name'];
                                            echo '<input type="text" class="form-control" placeholder="automated fill the dept." value="'.$deptName.'" id="dept" name="dept" readonly>';
                                        } 
                                        ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 mt-2">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-success" name="updateData">Update</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css">

<!-- JS -->

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>

<script>
    $(document).ready(function () {
        // Initialize the DateTimePicker
        $('#datetimepicker1').datetimepicker({
            format: 'YYYY-MM-DD HH:mm:ss',
            showClear: true,
            useCurrent: false
        });

        // Show the DateTimePicker when the calendar icon is clicked
        $('#calendar-icon').click(function () {
            $('#datetimepicker1').data('DateTimePicker').toggle();
        });

        // Update the input field when a date is selected
        $('#datetimepicker1').on('dp.change', function (e) {
            $('#id_0').val(e.date.format('YYYY-MM-DD HH:mm:ss'));
        });
    });
</script>

<!-- Js Validation -->
<script>
    function validateForm() {
        var formatName = document.getElementById('formatName').value;
        var formatToBeUsed = document.getElementById('formatToBeUsed').value;
        var description = document.getElementById('description').value;
        var attachment = document.getElementById('attachment').value;
        var formatCreatedBy = document.getElementById('formatCreatedBy').value;

        if (formatName == '---Select Format Name---') {
            showError('formatName', 'Please fill in the Format Name field.');
            return false;
        }

        if (formatToBeUsed == '') {
            showError('formatToBeUsed', 'Please select a Format To Be Used By Dept.');
            return false;
        }

        if (description == '') {
            showError('description', 'Please enter a Description.');
            return false;
        }

        var fileInput = document.getElementById('attachment');
        var file = fileInput.files[0];

        if (!file) {
            showError('attachment', 'Please attach a file.');
            return false;
        }

        if (formatCreatedBy == '---Select Format Created By---') {
            showError('formatCreatedBy', 'Please select a Format Created By.');
            return false;
        }

        return true; // Submit the form if all fields are valid
    }

    function showError(fieldId, errorMessage) {
        var field = document.getElementById(fieldId);
        field.style.borderColor = 'red';
        field.focus();
        
        // Remove any existing error messages
        var errorContainer = field.parentNode.querySelector('.error-message');
        if (errorContainer) {
            field.parentNode.removeChild(errorContainer);
        }
        
        // Create and append the new error message
        errorContainer = document.createElement('span');
        errorContainer.className = 'error-message';
        errorContainer.style.color = 'red';
        errorContainer.innerHTML = errorMessage;
        field.parentNode.appendChild(errorContainer);
    }
    
    function clearError(fieldId) {
        var field = document.getElementById(fieldId);
        field.style.borderColor = '';
        
        // Remove error message if it exists
        var errorContainer = field.parentNode.querySelector('.error-message');
        if (errorContainer) {
            field.parentNode.removeChild(errorContainer);
        }
    }

    function clearErrorState() {
        var fileInput = document.getElementById('attachment');
        clearError('attachment');
    }
</script>

<script>
    $(document).ready(function() {
        $('#attachment').change(function() {
            var fileInput = $(this);
            var file = fileInput[0].files[0];

            if (file) {
                var fileSize = file.size;
                var maxSizeInBytes = 2 * 1024 * 1024; // 2MB in bytes

                if (fileSize > maxSizeInBytes) {
                    var message = 'File size exceeds the limit of 2MB.';
                    showError('attachment', message);
                    fileInput.val(''); 
                    return;
                }

                var allowedFileTypes = ['application/msword', 'application/vnd.ms-excel', 'application/pdf', 'image/jpeg', 'image/png', 'text/csv', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
                var fileType = file.type;

                if (!allowedFileTypes.includes(fileType)) {
                    var message = 'Invalid file type. Only Word, Excel, PDF, JPG, PNG, CSV, DOC, TXT, and XLSX files are allowed.';
                    showError('attachment', message);
                    fileInput.val(''); 
                    return;
                }

                if (fileType.includes('video')) {
                    var message = 'Your file is a video, which is not allowed.';
                    showError('attachment', message);
                    fileInput.val(''); 
                    return;
                }
            }
            // Clear error state and message
            clearErrorState();
        });

        $('#formatName, #formatToBeUsed, #description, #formatCreatedBy').on('input', function() {
            var fieldId = $(this).attr('id');
            clearError(fieldId);
        });
    });
</script>