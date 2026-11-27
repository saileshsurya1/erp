<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once '../new_header.php' ?>
<?php 
 session_start(); // Start the session
 //require_once('../config.php');
 // Retrieve the session ID
 $sessionId = $_SESSION['ERP_SESS_ID'];
 $id=$_GET['id'];

?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-3">
                <h4 class=""> View Page</h4>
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
                <h5 class="fw-bolder border-bottom">Details view Page:</h5>
                <form name="form" method="post" class="forms-sample">
                    <div class="form-row mt-1">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="raiser_pn">Raiser Person Name : </label>
                                <?php
                                // Fetching data from the database
                                $query = "SELECT DISTINCT m.fullname, m.id FROM mstr_emp AS m JOIN raise_format_control AS r ON m.id = r.raiser_pn WHERE r.id = '".$_GET['id']."'";
                                $result = mysqli_query($con, $query);

                                // Displaying the fetched data
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $raiser_pn = $row['fullname'];
                                    echo $raiser_pn;
                                }
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="raiser_dept_name">Raiser Person Dept. : </label>
                                <?php
                                // SQL query to fetch data
                                $query = "SELECT DISTINCT hd.dept_name FROM hr_department hd INNER JOIN raise_format_control rfc ON rfc.raise_pd = hd.id WHERE rfc.id = '".$_GET['id']."'";
                                $result = mysqli_query($con, $query);

                                // Check if the query was successful
                                if ($result) {
                                    // Fetch the data
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $deptName = $row['dept_name'];
                                        echo $deptName ;
                                    }   
                                }
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="formatName">Format Name :</label>
                                <?php
                                // SQL query to fetch the data
                                $sql = "SELECT  master_type_dtls.mstr_type_value FROM  master_type_dtls INNER JOIN raise_format_control ON  master_type_dtls.id = raise_format_control.format_name WHERE raise_format_control.id ='$id' ";
                                $result = $con->query($sql);
                                if ($result->num_rows > 0) {
                                    // Loop through each row and retrieve the data
                                    while ($row = $result->fetch_assoc()) {
                                        // Access the data from the row
                                        $formatName = $row['mstr_type_value'];
                                        echo  $formatName ;
                                    }
                                } 
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="formatToBeUsed">Format To Be Used By Dept :</label>
                                <?php
                                $sql = "SELECT hr_department.dept_name,raise_format_control.format_to_be_used_by_dept
                                FROM hr_department
                                INNER JOIN raise_format_control ON hr_department.id = raise_format_control.format_to_be_used_by_dept
                                WHERE raise_format_control.id = $id";
                                $result = mysqli_query($con, $sql);

                                // Checking if the query was successful and fetching the department name
                                if ($result && mysqli_num_rows($result) > 0) {
                                    $row = mysqli_fetch_assoc($result);
                                    $depts = explode(',',$row['format_to_be_used_by_dept']);
                                        $deptsn=array();
                                        for($i=0;$i<count($depts);$i++){
                                            $query2 = "SELECT hr_department.dept_name AS department_names FROM hr_department WHERE id= $depts[$i]";
                                            $query2 =  mysqli_query($con ,$query2);
                                            $row2 = mysqli_fetch_assoc($query2);
                                            $deptsn[$i]=$row2['department_names'];
                                        }
                                        $detsn = implode($deptsn,',');
                                }
                                echo $detsn;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="description">Description :</label>
                                <?php
                                $sql = "SELECT  description FROM raise_format_control WHERE raise_format_control.id ='$id'";

                                // Execute the query
                                $result = mysqli_query($con, $sql);

                                // Check if any rows were returned
                                if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $description = $row['description'];
                                        echo $description ;
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="attachment">Attachment :</label>
                                <?php
                                $query = "SELECT attachment FROM raise_format_control WHERE raise_format_control.id ='$id'";
                                $result = mysqli_query($con, $query);

                                if ($result) {
                                    // Check if any rows were returned
                                    if (mysqli_num_rows($result) > 0) {
                                        // Fetch the first row
                                        $row = mysqli_fetch_assoc($result);

                                        $attachment = $row['attachment'];
                                        echo '<a href="uploads/' . $attachment . '" download>Download Attachment</a>';
                                    } else {
                                        echo 'No attachment found.';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="from_date">Raised Date & Time :</label>
                                <?php
                                $sql = "SELECT raised_dt FROM raise_format_control WHERE raise_format_control.id ='$id'";
                                $result = $con->query($sql);
                                
                                if ($result->num_rows > 0) {
                                    // Output data of the first row (assuming there's only one row)
                                    $row = $result->fetch_assoc();
                                    $raised_dt = $row["raised_dt"];
                                    echo $raised_dt;
                                }
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="formatCreatedBy">Format Created By :</label>
                                <?php
                                // SQL query to retrieve fullname and id
                                $sql = "SELECT mstr_emp.fullname, mstr_emp.id
                                        FROM raise_format_control
                                        INNER JOIN mstr_emp ON raise_format_control.format_created_by = mstr_emp.id WHERE raise_format_control.id ='$id'";

                                $result = $con->query($sql);

                                if ($result->num_rows > 0) {
                                    // Output data of each row
                                    while ($row = $result->fetch_assoc()) {
                                        $fullname = $row["fullname"];  
                                        echo $fullname ;
                                        $empid = $row["id"]; 
                                    }
                                } 
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="dept">Dept. :</label>
                                <?php
                                    $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$empid'");
                                    $res = mysqli_fetch_object($qry);
                                    $m_ref = $res->mstr_ref_id;

                                    if($m_ref == 0) {
                                        $ftchmstrdata = mysqli_query($con, "SELECT z.dept_name, z.id, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id=z.id AND y.location_id=k.id AND x.id='$empid'");
                                    } else {
                                        $ftchmstrdata = mysqli_query($con, "SELECT z.dept_name, z.id, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=z.id AND y.location_id=k.id AND y.ref_id='$m_ref'");
                                    }

                                    $afmstrdata = mysqli_fetch_object($ftchmstrdata);
                                        $dept_id = $afmstrdata->id;

                                    $dept_query = mysqli_query($con, "SELECT dept_name FROM hr_department WHERE id='$dept_id'");
                                    $dept_result = mysqli_fetch_object($dept_query);
                                    $dept_name = $dept_result->dept_name;  
                                    echo $dept_name;
                                ?>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!-- table Design -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class=""> Details</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead class="bg-success">
                            <tr>
                                <th style="width: 53px;">Sl No.</th>
                                <th class="text-center">Version</th>
                                <th class="text-center">Name</th>
                                <th class="text-center">Date & Time</th>
                                <th class="text-center">Format Name</th>
                                <th class="text-center">Format Used By</th>
                                <th class="text-center">Operation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Add table data here -->
                            <?php
                                $sn = 1;
                                $query = mysqli_query($con, "SELECT * FROM raise_format_control_edit_new WHERE raiser_id = '$id'");
                                $last_raiser_id = null; // Initialize the last_raiser_id variable

                                while ($row = mysqli_fetch_assoc($query)) {
                                    // Concatenate Date and Time
                                    $date_time = $row['raised_at_new'];
                                    $sql=  mysqli_query($con, "SELECT raiser_id FROM raise_format_control_edit_new WHERE id = raiser_id");

                                    // Get Format Name from prj_format_control table
                                    $format_id = $row['format_name_new'];
                                    $query_format = mysqli_query($con, "SELECT mstr_type_value FROM master_type_dtls WHERE id = $format_id");
                                    $row_format = mysqli_fetch_assoc($query_format);
                                    $format_name = $row_format['mstr_type_value'];

                                    // Get the full name from the mstr_emp table using the raiser_pn_new field
                                    $raiser_pn_new = $row['raiser_pn_new'];
                                    $query_emp = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $raiser_pn_new");
                                    $row_emp = mysqli_fetch_assoc($query_emp);
                                    $fullname = $row_emp['fullname'];

                                    // Get Format Used By
                                    $dept_ids = explode(',', $row['format_to_be_used_by_dept_new']);
                                    $format_used_by = array();
                                    for ($i = 0; $i < count($dept_ids); $i++) {
                                        $query_dept = mysqli_query($con, "SELECT hr_department.dept_name AS department_names FROM hr_department WHERE id= $dept_ids[$i]");
                                        $row_dept = mysqli_fetch_assoc($query_dept);
                                        $format_used_by[$i] = $row_dept['department_names'];
                                    }
                                    $format_used_by = implode(', ', $format_used_by);
                                    $sl_no = $sn;
                                    $version = $sl_no;

                                    //Operation field    
                                    if ($row['raiser_id'] == $last_raiser_id) {
                                        $operation = 'Download'; // Set operation as 'Download'
                                    } else {
                                        $operation = 'NA'; // Set operation as 'NA'
                                    }

                                    // Check if there are multiple rows with the same raiser_id
                                    $raiser_id = $row['raiser_id'];
                                    $query_same_raiser_id = mysqli_query($con, "SELECT id FROM raise_format_control_edit_new WHERE raiser_id = $raiser_id order by id desc limit 1");
                                    $row_same_raiser_id = mysqli_fetch_assoc($query_same_raiser_id);
                                    $same_raisers_id = $row_same_raiser_id['id'];
                                    if ($same_raisers_id == $row['id']) {
                                        // If there are multiple rows with the same raiser_id, set the operation to 'Download'
                                        $operation = 'Download';
                                    }
                                    else{
                                      $operation = "NA";
                                    }

                                    $last_raiser_id = $row['raiser_id']; // Update the last_raiser_id for the next iteration
                                    
                                    ?>
                                    <tr>
                                        <td class="text-center"><?php echo $sn++; ?></td>
                                        <td class="text-center"><?php echo $version; ?></td>
                                        <td class="text-center"><?php echo $fullname; ?></td>
                                        <td class="text-center "><?php echo $date_time; ?></td>
                                        <td class="text-center "><?php echo $format_name; ?></td>
                                        <td class="text-center "><?php echo $format_used_by; ?></td>
                                        <td class="text-center ">
                                            <?php  if ($operation === 'Download') {
                                                $attachment_path = $row['attachment_new']; 
                                                ?>
                                                <a href="uploads/<?php echo $attachment_path; ?>" download>Download</a>
                                                <?php
                                            } else {
                                                echo $operation;
                                            } ?>
                                        </td>
                                    </tr>
                                    <?php
                                }

                                if (mysqli_num_rows($query) === 0) {
                                    // No rows found
                                    ?>
                                    <tr>
                                        <td colspan="5">No Record Available</td>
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