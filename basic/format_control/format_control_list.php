<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once ('../new_header.php'); ?>
<style type="text/css">
    .toggles {
        display: flex;
        flex-direction: column;
        position: absolute;
        background: #efefef;
        min-width: 200px;
        padding: 10px 20px;
        border-radius: 10px;
        right: 0;
        box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
    }
    .dropdown_table1{
        right: 0;
        padding: 0;
        box-shadow: unset;
        border: unset;
        top: 60px;
        position: absolute;
        z-index: 9999;
        display: none;
    }   
    .dropdown_table1.open{
        display:block;
    }

</style>
<?php
    $session_id = $_SESSION['ERP_SESS_ID'];
    $edit_view_auth= array("84","1"); //84 - manoranjan sir , 1- kk sir  
    if(isset($_GET['filter'])){
        
        if(isset($_GET['formatCreatedBy'])  && $_GET['formatCreatedBy'] !=""){
        $formatCreatedBy=$_GET['formatCreatedBy'];
        }else{
        $formatCreatedBy="";   
        }

        if(isset($_GET['raiser_pn']) && $_GET['raiser_pn'] !=""){
            $raiser_pname = $_GET['raiser_pn'];
            
        }else{
            $raiser_pname="";
        }
        
        if(isset($GET['formatName']) && $_GET['formatName'] !=""){
            $formatName = $_GET['formatName'];
            
        }else{
            $formatName ="";
        }

        if(isset($_GET['formatToBeUsed']) && $_GET['formatToBeUsed'] !=""){
            $formatToBeUsed = $_GET['formatToBeUsed'];
            
        }else{
            $formatToBeUsed="";
        }

        if(isset($_GET['fromDateInput']) && $_GET['fromDateInput'] !="" && isset($_GET['toDateInput']) && $_GET['toDateInput'] !="")
        {
            $todate = $_GET['toDateInput'];
            $formdate =$_GET['fromDateInput'];
            
        }else{
            $todate  ="";
            $formdate ="";
        }
        
    }                                        
?>
<script>
    function downloadExcel() {
    // Make a request to the PHP script that generates the Excel file
    window.location.href = 'format_control_excel_file.php?formatCreatedBy=<?php echo $formatCreatedBy;?>&raiser_pn=<?php echo $raiser_pname ;?>&formatName=<?php echo $formatName;?>&formatToBeUsed=<?php echo $formatToBeUsed ;?>&fromDateInput=<?php echo  $formdate;?>&toDateInput=<?php echo $todate;?>';
    }
    function downloadExcelalll() {
    // Make a request to the PHP script that generates the Excel file
    window.location.href = 'format_control_all_excel_file.php';
    }
</script>

<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 ">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Raise Format Listing</h5>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <a onclick="downloadExcelalll()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadExcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="raise_form.php" class="btn btn-primary btn-xs fw-bolder">Add Raise Form</a>
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div> 
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="panel-heading">
                                <div class="row">
                                    <form action="" method="get">                                       
                                        <div class="form-row">
                                            <!-- Format Created By: -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="formatCreatedBy">Format Created By:</label>
                                                    <select name="formatCreatedBy" id="formatCreatedBy" class="form-control select2">
                                                        <option class="w3-opacity" value="">---Select Format Created By--- </option>
                                                        <?php
                                                        // Perform the SQL query to fetch the format_created_by
                                                        $sql = "SELECT me.fullname,me.id FROM raise_format_control rc  JOIN mstr_emp me ON rc.format_created_by = me.id GROUP BY me.id";
                                                
                                                            $result = mysqli_query($con, $sql);
                                                
                                                            if ($result) {
                                                                // Iterate over the result set and generate the <option> tags
                                                                while ($row = mysqli_fetch_assoc($result)) {
                                                                    $formatName = $row['fullname'];
                                                                    $format_id = $row['id'];
                                                                    if ($format_id == $formatCreatedBy) {
                                                                        echo "<option value='" . $format_id . "' selected>" . ($formatName) . "</option>";
                                                                    } else {
                                                                        echo "<option value='" . $format_id . "'>" . ($formatName) . "</option>";
                                                                    }
                                                                }
                                                
                                                                // Free the result set
                                                                mysqli_free_result($result);
                                                            } 
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <!-- Raise By -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="raiser_pn">Raise By :</label>
                                                    <select class="form-control select2" name="raiser_pn" id="raiser_pn">
                                                        <option class="w3-opacity" value=""> ---Select Raise By--- </option>
                                                        <?php
                                                            // Prepare the SQL query to fetch the raiser_pn
                                                            $sql = "SELECT me.fullname,me.id FROM raise_format_control rc JOIN mstr_emp me ON rc.raiser_pn = me.id GROUP BY me.id";
                                                
                                                            $result = mysqli_query($con, $sql);
                                                
                                                            if ($result) {
                                                                // Iterate over the result set and generate the <option> tags
                                                                while ($row = mysqli_fetch_assoc($result)) {
                                                                    $raiserName = $row['fullname'];
                                                                    $raiser_id= $row['id'];
                                                                    if($raiser_id == $raiser_pname){
                                                                    echo "<option value='" .$raiser_id. "' selected>" . ($raiserName) . "</option>";
                                                                    }else{
                                                                    echo "<option value='" .$raiser_id. "'>" . ($raiserName) . "</option>";
                                                                    }
                                                                }
                                                
                                                                // Free the result set
                                                                mysqli_free_result($result);
                                                            } 
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <!-- Format Name -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="formatName">Format Name:</label>
                                                    <select class="form-control select2" name="formatName" id="formatName">
                                                        <option class="w3-opacity" value=""> ---Format Name--- </option>
                                                        <?php
                                                            // Prepare the SQL query to fetch the format_name
                                                            $sql = "SELECT x.*,y.mstr_type FROM master_type_dtls x,master_type y WHERE x.parent_id = y.id AND y.mstr_type='FORMAT CONTROL'";

                                                            $result = mysqli_query($con, $sql);

                                                            if ($result) {
                                                                // Iterate over the result set and generate the <option> tags
                                                                while ($row = mysqli_fetch_assoc($result)) {
                                                                    $formatName = $row['mstr_type_value'];
                                                                    $format_id = $row['id'];
                                                                    if($format_id == $formatName){
                                                                    echo "<option value='" .$format_id. "' selected>" . ($formatName) . "</option>";
                                                                    }else{
                                                                    echo "<option value='" .$format_id. "'>" . ($formatName) . "</option>";
                                                                    }
                                                                }

                                                                // Free the result set
                                                                mysqli_free_result($result);
                                                            } 
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <!-- Format Be Used By Dept -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="formatToBeUsed">Format Be Used By Dept:</label>
                                                    <select class="form-control select2" name="formatToBeUsed" id="formatToBeUsed">
                                                        <option class="w3-opacity" value="">---Format To Be Used By Dept---</option>
                                                        <?php
                                                            $sql = "SELECT format_to_be_used_by_dept FROM raise_format_control";
                                                            $result = mysqli_query($con, $sql);                                    
                                                            if ($result) {
                                                                // Iterate over the result set and generate the <option> tags
                                                                while ($row = mysqli_fetch_assoc($result)) {
                                                                    $deptIds = explode(',', $row['format_to_be_used_by_dept']);
                                                                    $deptNames = array();
                                                                    $dept_ids = array();                                          
                                                                    foreach ($deptIds as $deptId) {
                                                                        $query2 = "SELECT dept_name,id FROM hr_department WHERE id = $deptId";
                                                                        $query2Result = mysqli_query($con, $query2);
                                                
                                                                        if ($query2Result && mysqli_num_rows($query2Result) > 0) {
                                                                            $deptRow = mysqli_fetch_assoc($query2Result);
                                                                            $dept_ids[] = $deptRow['id'];
                                                                            $deptNames[] = $deptRow['dept_name'];
                                                                        }
                                                                    }
                                                                    $deptNamesString = implode(',', $deptNames);
                                                                    $deptids = implode(',', $dept_ids);
                                                                    if($dept_ids == $formatToBeUsed){
                                                                    echo "<option value='" .($deptids). "' selected>" . ($deptNamesString) . "</option>";
                                                                    }else{
                                                                    echo "<option value='" .($deptids). "'>" . ($deptNamesString) . "</option>";
                                                                    }
                                                                }                                          
                                                                // Free the result set
                                                                mysqli_free_result($result);
                                                            } 
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <!-- Form Date -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="fromDateInput">Form Date:</label>
                                                    <div class="input-group">
                                                        <input type="text" name="fromDateInput" class="form-control" id="fromDateInput" value="<?php echo $formdate;?>" placeholder="Form Date">
                                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- To Date -->
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="toDateInput">To Date:</label>
                                                    <div class="input-group">
                                                        <input type="text" name="toDateInput" class="form-control" id="toDateInput" value ="<?php echo $todate;?>" placeholder="To Date">
                                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                                <div class="text-center">
                                                    <input type="submit" name="filter" id="filter" value="Search" class="btn btn-success form-control">
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                                <div class="text-center">
                                                    <a href="format_control_list.php" class="btn btn-bitbucket" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover w-100" >
                        <thead class="bg-primary">
                            <tr>
                                <th class="text-center">Sl No.</th>
                                <th class="text-center">Format Created By.</th>
                                <th class="text-center">Raise/Change By</th>
                                <th class="text-center">Format Name</th>
                                <th class="text-center">Description</th>
                                <th class="text-center">Format To Be Used By</th>
                                <th class="text-center">Update Date & Time</th>
                                <th class="text-center">OPERATIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Add  table data here -->
                            <?php

                                if(isset($_GET['filter'])){
                                                    
                                    $srch_pct_id = "1=1";
                                    $srch_raise_id = "1=1";
                                    $srch_formatname_id = "1=1";
                                    $srch_formatToBeUsed = "1=1";
                                    $srch_formdate_raise = "1=1";
                                
                                    // Check each filter parameter and modify the corresponding condition accordingly
                                    if (isset($_GET['formatCreatedBy']) && $_GET['formatCreatedBy'] != "") {
                                        $formatCreatedBy = $_GET['formatCreatedBy'];
                                        $srch_pct_id = "raise_format_control.format_created_by = '$formatCreatedBy'";
                                    }
                                
                                    if (isset($_GET['raiser_pn']) && $_GET['raiser_pn'] != "") {
                                        $raiser_pname = $_GET['raiser_pn'];
                                        $srch_raise_id = "raise_format_control.raiser_pn = '$raiser_pname'";
                                    }
                                
                                    if (isset($_GET['formatName']) && $_GET['formatName'] != "") {
                                        $formatName = $_GET['formatName'];
                                        $srch_formatname_id = "raise_format_control.format_name = '$formatName'";
                                    }
                                
                                    if (isset($_GET['formatToBeUsed']) && $_GET['formatToBeUsed'] != "") {
                                        $formatToBeUsed = $_GET['formatToBeUsed'];
                                        $srch_formatToBeUsed = "raise_format_control.format_to_be_used_by_dept LIKE '%$formatToBeUsed%'";
                                    }
                                
                                    if (isset($_GET['fromDateInput']) && $_GET['fromDateInput'] != "" && isset($_GET['toDateInput']) && $_GET['toDateInput'] != "") {
                                        $todate = $_GET['toDateInput'];
                                        $formdate = $_GET['fromDateInput'];
                                        $srch_formdate_raise = "raise_format_control.raised_dt BETWEEN '$formdate' AND '$todate'";
                                    }
                                    
                                    $query = "SELECT raise_format_control.id AS main_id, a.fullname AS employee_fullname, b.fullname AS raisedby, master_type_dtls.mstr_type_value AS format_name, raise_format_control.description AS description, hr_department.dept_name AS department_name, raise_format_control.raised_dt AS update_datetime, raise_format_control.format_to_be_used_by_dept FROM raise_format_control 
                                    INNER JOIN mstr_emp a ON raise_format_control.format_created_by = a.id 
                                    INNER JOIN mstr_emp b ON raiser_pn = b.id 
                                    INNER JOIN master_type_dtls ON raise_format_control.format_name = master_type_dtls.id 
                                    LEFT JOIN hr_department ON raise_format_control.format_to_be_used_by_dept = hr_department.id 
                                    WHERE $srch_pct_id AND $srch_raise_id AND $srch_formatname_id AND $srch_formatToBeUsed AND $srch_formdate_raise";
                                
                                } else {
                                    $query = "SELECT raise_format_control.id AS main_id, a.fullname AS employee_fullname, b.fullname AS raisedby, master_type_dtls.mstr_type_value AS format_name, raise_format_control.description AS description, hr_department.dept_name AS department_name, raise_format_control.raised_dt AS update_datetime, raise_format_control.format_to_be_used_by_dept FROM raise_format_control 
                                    INNER JOIN mstr_emp a ON raise_format_control.format_created_by = a.id 
                                    INNER JOIN mstr_emp b ON raiser_pn = b.id 
                                    INNER JOIN master_type_dtls ON raise_format_control.format_name = master_type_dtls.id 
                                    LEFT JOIN hr_department ON raise_format_control.format_to_be_used_by_dept = hr_department.id";
                                }
                                    
                                $query =  mysqli_query($con ,$query);
                                if (mysqli_num_rows($query) > 0) {
                                    $sn = 1;
                                    while ($row = mysqli_fetch_assoc($query)) {
                                        //echo $row['main_id'];
                                        $depts = explode(',',$row['format_to_be_used_by_dept']);
                                        $deptsn=array();
                                        for($i=0;$i<count($depts);$i++){
                                            $query2 = "SELECT hr_department.dept_name AS department_names FROM hr_department WHERE id= $depts[$i]";
                                            $query2 =  mysqli_query($con ,$query2);
                                            $row2 = mysqli_fetch_assoc($query2);
                                            $deptsn[$i]=$row2['department_names'];
                                        }
                                        $detsn = implode($deptsn,',');
                                        ?>
                                        
                                        <tr>
                                            <td class="text-center"><?php echo $sn++; ?></td>
                                            <td class="text-center"><?php echo $row['employee_fullname']; ?></td>
                                            <td class="text-center"><?php echo $row['raisedby']; ?></td>
                                            <td class="text-center"><?php echo $row['format_name']; ?></td>
                                            <td class="text-center"><?php echo $row['description']; ?></td>
                                            <td class="text-center"><?php echo $detsn;  ?></td>
                                            <td class="text-center"><?php echo $row['update_datetime']; ?></td>
                                            <td class="text-center">
                                                <?php
                                                    if(in_array($session_id, $edit_view_auth))  
                                                    {
                                                        ?>
                                                        <a href="view_format_control.php?id=<?php echo $row['main_id']; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                                        <!-- <a href="#?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Download</b></a> -->
                                                        <a href="edit_format_control.php?id=<?php echo $row['main_id']; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>Edit</b></a>
                                                        <?php
                                                    }else{
                                                        ?>
                                                        <a href="view_format_control.php?id=<?php echo $row['main_id']; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                                        <?php  
                                                    }
                                                ?>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    // No rows found
                                    ?>
                                    <tr>
                                        <td colspan="8">No data available</td>
                                    </tr>
                                    <?php
                                }
                            ?>
                        </tbody>
                    </table>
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

<!-- JavaScript code to initialize the datepickers -->
<script>
    $(document).ready(function () {
        // Initialize the DateTimePicker for form date
        $('#fromDateInput').datetimepicker({
            format: 'YYYY-MM-DD HH:mm:ss',
            showClear: true,
            useCurrent: false
        });

        // Show the DateTimePicker for form date when the calendar icon is clicked
        $('#fromDateIcon').click(function () {
            $('#fromDateInput').data('DateTimePicker').toggle();
        });

        // Update the input field for form date when a date is selected
        $('#fromDateInput').on('dp.change', function (e) {
            $('#fromDateInput').val(e.date.format('YYYY-MM-DD HH:mm:ss'));
        });

        // Initialize the DateTimePicker for to date
        $('#toDateInput').datetimepicker({
            format: 'YYYY-MM-DD HH:mm:ss',
            showClear: true,
            useCurrent: false
        });

        // Show the DateTimePicker for to date when the calendar icon is clicked
        $('#toDateIcon').click(function () {
            $('#toDateInput').data('DateTimePicker').toggle();
        });

        // Update the input field for to date when a date is selected
        $('#toDateInput').on('dp.change', function (e) {
            $('#toDateInput').val(e.date.format('YYYY-MM-DD HH:mm:ss'));
        });
    });
</script>

<script type="text/javascript">
     $(document).ready(function () {
        $('#filter').click(function (e) {
            
            var formatCreatedBy = $('#formatCreatedBy').val();
            var raiser_pn = $('#raiser_pn').val();
            var formatName = $('#formatName').val();
            var formatToBeUsed = $('#formatToBeUsed').val();
            var fromDateInput = $('#fromDateInput').val();
            var toDateInput = $('#toDateInput').val();

            if (
                formatCreatedBy === '' &&
                raiser_pn === '' &&
                formatName === '' &&
                formatToBeUsed === '' &&
                fromDateInput === '' &&
                toDateInput === ''
            ) {
                e.preventDefault(); 
                alert('Please select at least one option field to search.'); // Show alert message
            }
        });
    });
</script>

