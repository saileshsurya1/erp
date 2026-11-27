<?php require_once('../../config.php'); ?>
<?php require_once('../../auth.php'); ?>
<?php include('../../workflownotif.php');

$org_id = $_POST['org'];
$location = $_POST['location'];
$dte  = date('Y-m-d h:i:s');
$emp_list_qry = "";
if ($org_id != '' && isset($_POST['org']) && $location == '' && empty($location)) {

    $emp_list_qry = "SELECT z.lname,org.organisation,x.location_id,x.position,x.department_id,y.id as empID, y.fullname as name FROM hr_employee_service_register x, `mstr_emp` y,`hr_location` z,`prj_organisation` org WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1'  AND  x.org_nm like '%$org_id%' AND z.`id` = x.`location_id` AND org.`id` = x.`org_nm` UNION (SELECT z.lname,org.organisation,x.location_id,x.position,x.department_id,y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y,`hr_location` z,`prj_organisation` org WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND z.`id` = x.`location_id` AND org.`id` = x.`org_nm`  AND x.org_nm like '%$org_id%')";
    $emp_list = mysqli_query($con, $emp_list_qry);
} elseif ($location != '' && isset($_POST['location']) && $org_id == '' && empty($org_id)) {

    $emp_list_qry = mysqli_query($con, "SELECT z.lname,org.organisation,x.location_id,x.position,x.department_id,y.id as empID, y.fullname as name FROM hr_employee_service_register x, `mstr_emp` y,`hr_location` z,`prj_organisation` org WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.location_id like '%$location%'  AND z.`id` = x.`location_id` AND org.`id` = x.`org_nm` UNION (SELECT z.lname,org.organisation,x.location_id,x.position,x.department_id,y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y,`hr_location` z,`prj_organisation` org WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND z.`id` = x.`location_id` AND org.`id` = x.`org_nm` AND x.location_id like '%$location%' )");
    $emp_list = mysqli_query($con, $emp_list_qry);
} elseif ($org_id != '' && $location != '' && isset($_POST['org']) && isset($_POST['location'])) {

    $emp_list_qry = "SELECT z.lname,org.organisation,x.location_id,x.position,x.department_id,y.id as empID, y.fullname as name FROM hr_employee_service_register x, `mstr_emp` y,`hr_location` z,`prj_organisation` org WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.location_id = '$location' AND  x.org_nm = '$org_id' AND z.`id` = x.`location_id` AND org.`id` = x.`org_nm` UNION (SELECT z.lname,org.organisation,x.location_id,x.position,x.department_id,y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y,`hr_location` z,`prj_organisation` org WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND z.`id` = x.`location_id` AND org.`id` = x.`org_nm` AND x.location_id = '$location' AND x.org_nm= '$org_id')";
    $emp_list = mysqli_query($con, $emp_list_qry);
}


// $emp_list = mysqli_query($con,"SELECT z.lname,org.organisation,x.location_id,x.position,x.department_id,x.id as empID, y.fullname as name FROM hr_employee_service_register x, `mstr_emp` y,`hr_location` z,`prj_organisation` org WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.location_id = '$location' AND  x.org_nm = '$org_id' AND z.`id` = x.`location_id` AND org.`id` = x.`org_nm` UNION (SELECT z.lname,org.organisation,x.location_id,x.position,x.department_id,x.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y,`hr_location` z,`prj_organisation` org WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND z.`id` = x.`location_id` AND org.`id` = x.`org_nm` AND x.location_id = '$location' AND x.org_nm= '$org_id')");

$output = array();
$output2 = array();
$j = 1;
$emp_list = mysqli_query($con, $emp_list_qry);
$rec_count = mysqli_num_rows($emp_list);

if ($rec_count > 0) {
    while ($emp_data = mysqli_fetch_object($emp_list)) {
    $emp_list_rate_qry2 = mysqli_query($con, "SELECT * FROM `vw_food_rate_list` WHERE `emp_id`='$emp_data->empID' AND `organization`='$org_id' AND `location`='$location'  ORDER BY id DESC LIMIT 1");
    $emp_list_rate = mysqli_fetch_object($emp_list_rate_qry2);
?>
        <tr>
            <td>
                <?php
                    $emp_list_prevrate = mysqli_query($con, "SELECT * FROM `fin_food_expense_details_prev` WHERE `emp_id`='$emp_data->empID' AND status = '1'  ORDER BY id DESC LIMIT 1");
                    $apprvcheck = mysqli_num_rows($emp_list_prevrate);
                    $emp_list_prevrate = mysqli_fetch_object($emp_list_prevrate);
                    if ($apprvcheck > 0) {
                    $newprev_rate = $emp_list_prevrate->current_rate;
                    $newcurrentrate = 0;
                ?>
                    <input type="checkbox" name="allchkbtn[]" class="form-check-input pl" id="allchkbtn<?php echo $j; ?>" value="<?php echo $emp_data->empID; ?>">
                <?php   } else {
                    $newprev_rate = 0;
                    $newcurrentrate = 0;
                    ?>
                <input type="checkbox" name="allchkbtn[]" class="form-check-input pl" id="allchkbtn<?php echo $j; ?>" value="<?php echo $emp_data->empID; ?>">
                <?php } ?>
            </td>
            <td><?php echo $j; ?></td>
            <td>
                <?php echo $emp_data->name; ?>
                <input type="hidden" name="emp_id[]" data-emp_id="<?php echo $emp_data->empID; ?>" id="emp_id<?php echo $j; ?>" value="<?php echo $emp_data->empID; ?>">
            </td>
            <td>
                <?php echo $emp_data->position; ?>
                <!-- <input type="hidden" name="designation[]" id="designation<?php //echo $j;
                                                                                ?>" value="<?php //echo $emp_data->position;
                                                                                                            ?>"> -->
            </td>
            <td>
                <?php echo $emp_data->organisation; ?>
                <!-- <input type="hidden" name="organization[]" data-organization="<?php //echo $org_id;
                                                                                    ?>"  id="organization<?php //echo $j;
                                                                                                                                ?>" value="<?php //echo $org_id;
                                                                                                                                                                          ?>"> -->
            </td>
            <td>
                <?php echo $emp_data->lname; ?>
                <!-- <input type="hidden" name="location[]" data-location="<?php //echo $location;
                                                                            ?>" id="location<?php //echo $j;
                                                                                                                    ?>" value="<?php //echo $location;
                                                                                                                                                ?>"> -->
            </td>
            <td>
                <?php echo $newprev_rate; ?>
                <input type="hidden" name="prev_rate[]" data-prev_rate="<?php echo $newprev_rate; ?>" id="prev_rate<?php echo $j; ?>" value="<?php echo $newprev_rate; ?>">
            </td>
            <td>
                <input type="text" name="current_rate[]" data-current_rate="<?php echo $newcurrentrate; ?>" class="allow_decimal" id="current_rate<?php echo $j; ?>" disabled value="<?php echo $newcurrentrate; ?>" required>
                <input type="hidden" name="current_rate_id[]" class="allow_decimal" id="current_rate_id<?php echo $j; ?>" value="<?php echo $newcurrentrate . '-' . $emp_data->empID; ?>">
            </td>
            <td>
                <?php
                    $applicable_date = '';
                    if ($emp_list_prevrate->applicable_date) {
                        $applicable_date = date("Y-m-d", strtotime($emp_list_prevrate->applicable_date));
                    }
                ?>
                <div class='input-group date datetimepicker1' id=''>
                    <input type='text' class="form-control" data-role="applicable_date" data-applicable_date="<?php echo $applicable_date; ?>" id="applicable_date<?php echo $j; ?>" name="applicable_date[]" value="<?php echo $applicable_date; ?>" disabled required>
                    <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                    <input type="hidden" name="hidden_id[]" id="hidden_id" value="<?php echo $emp_list_rate->food_rate_id; ?>" />
                </div>
            </td>
        </tr>
        <script type="text/javascript">
            $(function() {
                <?php
                    if ($apprvcheck > 0) {
                ?>
                $('.datetimepicker1').each(function() {
                    $(this).datetimepicker({
                        format: 'YYYY-MM-DD',
                        // format: 'YYYY-MM-DD H:mm:ss',
                        // allowInputToggle: true,
                        // minDate: '<?php // $applicable_date; ?>',
                        // disabledDates: ['<?php // $applicable_date; ?>']
                    });
                });
                <?Php  } else{ ?>
                $('.datetimepicker1').each(function() {
                    $(this).datetimepicker({
                        format: 'YYYY-MM-DD',
                        // allowInputToggle: true,
                        // minDate: new Date(),
                        // disabledDates: [new Date()]
                    });
                });
                <?php } ?>
            });
        </script>
        <script>
            $(document).ready(function() {
                $('#allchkbtn<?php echo $j; ?>').click(function() {
                    $('#current_rate<?php echo $j; ?>,#applicable_date<?php echo $j; ?>').attr({
                        'disabled': !this.checked
                    });
                });
                $('#allchk').click(function() {
                    $('#current_rate<?php echo $j; ?>,#applicable_date<?php echo $j; ?>').attr({
                        'disabled': !this.checked
                    });
                });
            });
        </script>
        <script>
            $(".allow_decimal").on("input", function(evt) {
                var self = $(this);
                self.val(self.val().replace(/[^0-9\.]/g, ''));
                if ((evt.which != 46 || self.val().indexOf('.') != -1) && (evt.which < 48 || evt.which > 57)) {
                    evt.preventDefault();
                }
            });
        </script>
    <?php
        $j++;
    }
} else {
    ?>
    <tr>
        <td colspan="9" class='text-center text-danger'> No records found. </td>
    </tr>
<?php
}
?>