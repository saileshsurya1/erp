<?php require_once('../auth.php'); ?>
<?php
    session_start(); // Start the session
    require_once('../config.php');
    // Retrieve the session ID
    $sessionId = $_SESSION['ERP_SESS_ID'];

    // For message
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Check if all fields are filled
        $formatName = $_POST['formatname'];
        $description = $_POST['description'];
        $attachment = $_FILES['attachment'];
        $formatCreatedBy = $_POST['formatCreatedBy'];
        $raiser_id = $_POST['raiser_id'];
        $raiser_dept_id = $_POST['raiser_dept_id'];
        $dept_nm = $_POST['dept_nm'];
        if ($formatName !== '' && $formatToBeUsed !== '' && $description !== '' && $formatCreatedBy !== '' && $dept_nm !== '') {
            // All fields are filled, show success message

            // Handle formatToBeUsedByDept field
            $formatToBeUsedByDept = $_POST['formatToBeUsed']; // This will be an array
            $formatToBeUsedByDeptStr = implode(',', $formatToBeUsedByDept); // Convert array to comma-separated string

            //$attachmentName = '';
            if ($attachment['name'] !== '') {
                // Upload the attachment file
                $attachmentName = $attachment['name'];
                $targetDir = 'uploads/'; // Specify the directory where you want to save the attachments
                $targetFilePath = $targetDir . $attachmentName;

                if (move_uploaded_file($attachment['tmp_name'], $targetFilePath)) {
                    // File uploaded successfully
                } 
            }
            
            // Insert the data into the table
            $query = "INSERT INTO `raise_format_control`(`raiser_pn`, `raise_pd`, `format_name`, `format_to_be_used_by_dept`, `description`, `attachment`, `raised_dt`, `format_created_by`, `status`, `stage_no`, `dept_nm`) 
                    VALUES ('$raiser_id','$raiser_dept_id','$formatName','$formatToBeUsedByDeptStr','$description','$attachmentName',NOW(),'$formatCreatedBy','','','$dept_nm')";
            


            if (mysqli_query($con, $query)) {
                $last_id=$con->insert_id;
                 $insertQuery = "INSERT INTO raise_format_control_edit_new 
                (raiser_id, raiser_pn_new, raiser_pd_new, format_name_new, format_to_be_used_by_dept_new, description_new, attachment_new, raised_at_new, format_created_by_new, status_new, stage_no_new,dept_nm_new)
                VALUES 
                ('$last_id', '$raiser_id', '$raiser_dept_id', '$formatName', '$formatToBeUsedByDeptStr', '$description', '$attachmentName', NOW(), '$formatCreatedBy', ' ', '','$dept_nm')";
                $sql1=mysqli_query($con, $insertQuery);
                // Redirect to the desired page after successful submission
                echo "<script>alert('The data is successfully added.'); window.location.href = 'format_control_list.php';</script>";
                exit();
        }   } 
    }
    require_once('../new_header.php');
?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/css/bootstrap-multiselect.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.min.js"></script>
<style type="text/css">
    .iti 
    {
        position: relative;
        display: block;
    }
    .error {
        border: 1px solid red;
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
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <h4 class="m-1">Raise Form Control Page</h4>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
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
                                        <?php 
                                        $query = "SELECT fullname,id FROM mstr_emp WHERE id = '$sessionId'";
                                        $result = mysqli_query($con, $query);
                            
                                        // Check if the query was successful and if any rows were returned
                                        if ($result && mysqli_num_rows($result) > 0) {
                                            $row = mysqli_fetch_assoc($result);
                                            $raiser_pn= $row['fullname'];
                                            $raiser_id= $row['id'];
                                        } 
                                        ?>
                                        <input type="text" name="raiser_pn" class="form-control" placeholder="Enter your raiser person name" value="<?php echo $raiser_pn;?>" readonly>
                                        <input type="hidden" name="raiser_id" class="form-control" placeholder="Enter your raiser person name" value="<?php echo $raiser_id;?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Raiser Person Dept.</label>
                                        <?php 
                                            $dept_name = '';
                                            
                                            $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$all_fetch->sessionId'");
                                            $res = mysqli_fetch_object($qry);
                                            $m_ref = $res->mstr_ref_id;
                                            
                                            if($m_ref == 0) {
                                                $ftchmstrdata = mysqli_query($con, "SELECT z.dept_name, z.id, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id=z.id AND y.location_id=k.id AND x.id='$name_id'");
                                            } else {
                                                $ftchmstrdata = mysqli_query($con, "SELECT z.dept_name, z.id, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=z.id AND y.location_id=k.id AND y.ref_id='$m_ref'");
                                            }
                                            
                                            $afmstrdata = mysqli_fetch_object($ftchmstrdata);
                                            $dept_id = $afmstrdata->id;
                                            
                                            $dept_query = mysqli_query($con, "SELECT dept_name FROM hr_department WHERE id='$dept_id'");
                                            $dept_result = mysqli_fetch_object($dept_query);
                                            $dept_name = $dept_result->dept_name;  
                                            $dept_name;
                                        ?>
                                        <input type="text" name="raiser_dept_name" class="form-control" placeholder="Enter your raiser person dept." value="<?php echo $dept_name;?>" readonly>
                                        <input type="hidden" name="raiser_dept_id" class="form-control" placeholder="Enter your raiser person dept." value="<?php echo $dept_id;?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Format Name</label>
                                        <select class="form-control select2" id="formatName" name="formatname">
                                            <option>---Select Format Name---</option>
                                            <?php
                                                // Perform the query to fetch format names from the table
                                                $query = "SELECT x.*,y.mstr_type FROM master_type_dtls x,master_type y WHERE x.parent_id = y.id AND y.mstr_type='FORMAT CONTROL' ";
                                                $result = mysqli_query($con, $query);

                                                // Iterate through the result and create the dropdown options
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    $id = $row['id'];
                                                    $formatName = $row['mstr_type_value'];
                                                    echo "<option value='$id'>$formatName</option>";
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
                                                
                                                // Generate options dynamically
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    $id = $row['id'];
                                                    $deptName = $row['dept_name'];
                                                    echo "<option value='$id'>$deptName</option>";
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
                                        <textarea class="form-control" rows="2" id="description" name="description"></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Attachment</label>
                                        <input type="file" class="form-control p-1" id="attachment" name="attachment">
                                        <span style="color: #008000;"> Only pdf, exel, doc,png format  upto 2 mb files supported.</span>
                                        <p id="message" style="color: red;"></p>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="date">Raised Date & Time</label>
                                        <div class="input-group date" id="datetimepicker1">
                                            <input type="text" class="form-control" name="from_date" id="id_0" placeholder="Select Date $ Time" value="" autocomplete="off" readonly>
                                            <span class="input-group-addon">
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
                                                        echo "<option value='$employeeId'>$employeeName</option>";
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
                                            echo '<input type="text" class="form-control" placeholder="automated fill the dept." value="" id="dept" name="dept" readonly>';
                                        ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 mt-2">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-success">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> <!-- Section end -->
</div>
<!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>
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




