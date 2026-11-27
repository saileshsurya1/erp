<?php
//include("../config.php");
require_once('../../auth.php');
require_once('../../config.php');
include('../conditionsformatrix.php');
include('../functions.php');
//session_start();
?>
<script>
    $(document).ready(function() {
        $('#dlrtbl').DataTable({
            "pagingType": "simple_numbers"
        });
    });
</script>
<div class="table-responsive">
    <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
        <thead>
            <tr>
                <th>Slno</th>
                <th>Ref No.</th>
                <th>Expense date</th>
                <th>Expense Sheet Number</th>
                <th>Expense For</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Created By</th>
                <th>Created On</th>
                <th>Operations</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $enteredid = $_SESSION['ERP_SESS_ID'];
            $adtn = '';
            if ($enteredid == '1') {
                $result = mysqli_query($con, "SELECT x.*, z.id AS zid, z.emp_type, z.prj_co, z.dept_head, y.jrnl_id, y.action, y.aprvl_id, y.aprvl_stg, y.id AS yid FROM exp_journal_entry x, mstr_emp_type z, exp_journal_approval_new y
                WHERE x.employee_name = z.emp_id
                    AND x.status = '1'
                    AND z.status = '1'
                    AND x.id = y.jrnl_id
                    AND y.id =( SELECT MAX(id) FROM exp_journal_approval_new WHERE jrnl_id = x.id )
                    AND (y.`aprvl_stg` = '9' OR x.finl_aprvl = '9' )");
            } else if ($enteredid == "740") {
                $result = mysqli_query($con, "SELECT x.*, z.id AS zid, z.emp_type, z.prj_co, z.dept_head,y.jrnl_id,y.action,y.aprvl_id,y.aprvl_stg, y.id AS yid FROM exp_journal_entry x , mstr_emp_type z , exp_journal_approval_new y WHERE x.`organisation`='5' AND x.employee_name=z.emp_id AND x.finl_aprvl='0' AND x.status='1' AND z.status='1' AND x.id= y.jrnl_id AND y.id=(SELECT MAX(id) FROM exp_journal_approval_new WHERE jrnl_id=x.id) AND (( y.`aprvl_stg`='0' AND z.`emp_type`='0' AND z.`prj_co`=$enteredid) OR ( y.`aprvl_stg`='1' AND z.`emp_type`='0' AND z.`dept_head`=$enteredid) OR (y.aprvl_stg='0' AND z.emp_type='1' AND z.dept_head=$enteredid) OR ( y.`aprvl_stg`='2' AND $enteredid='740'))");
            } else {
                $commempid = array('536');
                if (in_array($_SESSION['ERP_SESS_ID'], $commempid)) {
                    $adtn = " OR (y.`depthd_status`='1' AND y.`comm_emp_status`='0') ";
                }
                $result = mysqli_query($con, "SELECT x.*, z.id AS zid, z.emp_type, z.prj_co, z.dept_head,y.jrnl_id,y.action,y.aprvl_id,y.aprvl_stg, y.id AS yid FROM exp_journal_entry x , mstr_emp_type z , exp_journal_approval_new y WHERE x.employee_name=z.emp_id AND x.finl_aprvl='0' AND x.status='1' AND z.status='1' AND x.id= y.jrnl_id AND y.id=(SELECT MAX(id) FROM exp_journal_approval_new WHERE jrnl_id=x.id) AND (( y.`aprvl_stg`='0' AND z.`emp_type`='0' AND z.`prj_co`=$enteredid) OR ( y.`aprvl_stg`='1' AND z.`emp_type`='0' AND z.`dept_head`=$enteredid) OR (y.aprvl_stg='0' AND z.emp_type='1' AND z.dept_head=$enteredid) OR ( x.`organisation`!='5' AND y.`aprvl_stg`='2' AND $enteredid='536'))");
            }

            $total_results = mysqli_num_rows($result);
            $st = 1;
            while ($fetch = mysqli_fetch_object($result)) { ?>
                <tr>
                    <td><?php echo $st; ?></td>
                    <?php
                    $empname = mysqli_query($con, "select fullname from `mstr_emp` where id = '$fetch->entered_by' and status='1'");
                    $fetchempname = mysqli_fetch_object($empname);  ?>
                    <td><?php echo $fetch->ref_no; ?></td>
                    <td><?php $dt = $fetch->dt;
                        echo $dt; ?></td>
                    <td><?php echo $fetch->shtno; ?></td>
                    <?php $empnm = mysqli_query($con, "select fullname from `mstr_emp` where id = '$fetch->employee_name'  and status='1'");
                    $fetchempnm = mysqli_fetch_object($empnm);
                    $empnm = $fetchempnm->fullname; ?>
                    <td><?php echo $empnm; ?></td>
                    <td>&#x20B9;<?php echo $fetch->total_amount; ?></td>
                    <td>
                        <?php
                        $expfordetail = mysqli_query($con, "SELECT * FROM mstr_emp_type WHERE emp_id='$fetch->employee_name'");
                        $mstrdata = mysqli_fetch_object($expfordetail);
                        $emp_type = $mstrdata->emp_type;
                        $prj_co = $mstrdata->prj_co;
                        $dept_head = $mstrdata->dept_head;
                        $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$fetch->id'");
                        $fetchqapprv = mysqli_fetch_object($sql);
                        if ($emp_type == "0") {
                            $sqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");
                            $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                            $frstapprvrid = $fetchqwerty->id;
                            $frstapprvr = $fetchqwerty->fullname;
                            $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                            $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                            $sectapprvrid = $secfetchqwerty->id;
                            $sectapprvr = $secfetchqwerty->fullname;
                        } else {
                            $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                            $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                            $sectapprvrid = $secfetchqwerty->id;
                            $sectapprvr = $secfetchqwerty->fullname;
                        }

                        $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$fetch->id' ORDER BY `id` DESC");
                        $fetchqapprv = mysqli_fetch_object($sql);
                        if ($emp_type == "0") {
                            $sqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");
                            $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                            $frstapprvrid = $fetchqwerty->id;
                            $frstapprvr = $fetchqwerty->fullname;
                            $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                            $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                            $sectapprvrid = $secfetchqwerty->id;
                            $sectapprvr = $secfetchqwerty->fullname;
                        } else {
                            $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                            $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                            $sectapprvrid = $secfetchqwerty->id;
                            $sectapprvr = $secfetchqwerty->fullname;
                        }

                        if ($fetchqapprv->aprvl_stg == "0" && $emp_type == "0" && $fetch->finl_aprvl == '0') {
                            echo '<span style="color:red">Pending with </b>';
                            echo $frstapprvr;
                            echo '</span>';
                        }
                        if ($fetchqapprv->aprvl_stg == "1" && $emp_type == "0" && $fetch->finl_aprvl == '0') {

                            echo '<span style="color:red">Pending with </b>';
                            echo $sectapprvr;
                            echo '</span>';
                        }
                        if ($fetchqapprv->aprvl_stg == "0" && $emp_type == "1" && $fetch->finl_aprvl == '0') {
                            echo '<span style="color:red">Pending with </b>';
                            echo $sectapprvr;
                            echo '</span>';
                        }
                        if ($fetchqapprv->aprvl_stg == "1" && $emp_type == "1" && $fetch->finl_aprvl == '0') {
                            echo '<span style="color:red">Pending with </b>';
                            echo $sectapprvr;
                            echo '</span>';
                        }
                        if ($fetch->organisation != "5" && $fetchqapprv->aprvl_stg == "2" && $fetch->finl_aprvl == '0') {
                            echo '<span style="color:red">Pending with Sasmita Pradhan</b></span>';
                        }
                        if ($fetch->organisation == "5" && $fetchqapprv->aprvl_stg == "2" && $fetch->finl_aprvl == '0') {
                            echo '<span style="color:red">Pending with Rahul Sharma</b></span>';
                        }
                        //   This below section condition and approval status changed as per the Telegram instruction on dated 21/10/2024 #Sreedhar
                        if ($fetchqapprv->aprvl_stg == "9" && $fetch->finl_aprvl == '9') {
                            echo '<span style="color:red">Pending with Kamlesh K Singh</b></span>';
                        }

                        if ($fetch->finl_aprvl == '1') {
                            echo '<span style="color:green"><b>Approved</b></span>';
                        } else if ($fetch->finl_aprvl == '2') {
                            echo '<span style="color:red"><b>Cancelled</b></span>';
                        } else if ($fetch->finl_aprvl == '3') {
                            echo '<span style="color:red"><b>Rechecked</b></span>';
                        }
                        ?>
                    </td>
                    <td><?php echo $empnm; ?></td>
                    <td><?php $crtd = $fetch->created_on;
                        echo date('Y-m-d', strtotime($crtd)); ?></td>
                    <th>
                        <a href="../expense/panel/viewjournalentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View and Approval</b></a>
                    </th>
                </tr>
            <?php $st++;
            }
            // Error Message For Record Not Found.
            ?>
            <?php
            $enteredid = $_SESSION['ERP_SESS_ID'];
            if ($enteredid == '1') { // this new part is added as per the Instruction on telgram 21-10-2024 #Sreedhar 
                $result = mysqli_query($con, "SELECT x.*,y.*,z.* FROM `exp_journal_entry` x, `exp_journal_approval` y, `mstr_emp_type` z
                WHERE x.`employee_name` = z.`emp_id`
                    AND x.`finl_aprvl` = '9'
                    AND x.`status` = '1'
                    AND z.`status` = '1'
                    AND x.`id` = y.`journal_id`
                    AND y.final_apv_status = '0'
                    AND y.`comm_emp_status`='1'
                ORDER BY x.`id` desc");
            } else if ($enteredid == "740") {
                $adtn = '';
                $commempid = array('740');
                if (in_array($_SESSION['ERP_SESS_ID'], $commempid)) {
                    $adtn = " OR (y.`depthd_status`='1' AND y.`comm_emp_status`='0') ";
                }
                $result = mysqli_query($con, "SELECT x.*,y.*, z.* FROM `exp_journal_entry` x ,`exp_journal_approval` y , `mstr_emp_type` z WHERE x.`organisation`='5' AND x.`employee_name`=z.`emp_id` AND x.`finl_aprvl`='0' AND x.`status`='1' AND z.`status`='1' AND x.`id`= y.`journal_id` AND ( ( y.`pro_co_status`='0' AND $enteredid=z.`prj_co` AND z.`emp_type`='0') or ( y.`depthd_status`='0' AND y.`pro_co_status`='1' AND $enteredid=z.`dept_head` AND z.`emp_type`='0' ) or ( y.`depthd_status`='0' AND $enteredid=z.`dept_head` AND z.`emp_type`='1') " . $adtn . ") ORDER BY x.`id` desc");
            } else {
                $adtn = '';
                $commempid = array('536');
                if (in_array($_SESSION['ERP_SESS_ID'], $commempid)) {
                    $adtn = " OR ( x.`organisation`!='5' AND y.`depthd_status`='1' AND y.`comm_emp_status`='0') ";
                }
                $result = mysqli_query($con, "SELECT x.*,y.*, z.* FROM `exp_journal_entry` x ,`exp_journal_approval` y , `mstr_emp_type` z WHERE x.`employee_name`=z.`emp_id` AND x.`finl_aprvl`='0' AND x.`status`='1' AND z.`status`='1' AND x.`id`= y.`journal_id` AND ( ( y.`pro_co_status`='0' AND $enteredid=z.`prj_co` AND z.`emp_type`='0') or ( y.`depthd_status`='0' AND y.`pro_co_status`='1' AND $enteredid=z.`dept_head` AND z.`emp_type`='0' ) or ( y.`depthd_status`='0' AND $enteredid=z.`dept_head` AND z.`emp_type`='1') " . $adtn . ") ORDER BY x.`id` desc");
            }

            $total_results1 = mysqli_num_rows($result);
            $sts = $total_results + 1;
            while ($fetch = mysqli_fetch_object($result)) { ?>
                <tr>
                    <td><?php echo $sts; ?></td>
                    <?php
                    $empname = mysqli_query($con, "select fullname from `mstr_emp` where id = '$fetch->entered_by' and status='1'");
                    $fetchempname = mysqli_fetch_object($empname);  ?>
                    <td><?php echo $fetch->ref_no; ?></td>
                    <td><?php $dt = $fetch->dt;
                        echo $dt; ?></td>
                    <td><?php echo $fetch->shtno; ?></td>
                    <?php $prj_co = mysqli_query($con, "select fullname from `mstr_emp` where id = '$fetch->employee_name'  and status='1'");
                    $fetchprj_co = mysqli_fetch_object($prj_co);
                    $prj_co = $fetchprj_co->fullname; ?>
                    <td><?php echo $prj_co; ?></td>
                    <td>&#x20B9;<?php echo $fetch->total_amount; ?></td>
                    <td>
                        <?php
                        $expfordetail = mysqli_query($con, "SELECT * FROM mstr_emp_type WHERE emp_id='$fetch->employee_name'");
                        $mstrdata = mysqli_fetch_object($expfordetail);
                        $emp_type = $mstrdata->emp_type;
                        $prj_co = $mstrdata->prj_co;
                        $dept_head = $mstrdata->dept_head;
                        $sql = mysqli_query($con, "SELECT * FROM exp_journal_approval WHERE journal_id='$fetch->id'");
                        $fetchqapprv = mysqli_fetch_object($sql);
                        if ($emp_type == "0") {
                            $sqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");
                            $fetchqwerty = mysqli_fetch_object($sqlqwerty);
                            $frstapprvrid = $fetchqwerty->id;
                            $frstapprvr = $fetchqwerty->fullname;
                            $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                            $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                            $sectapprvrid = $secfetchqwerty->id;
                            $sectapprvr = $secfetchqwerty->fullname;
                        } else {
                            $secsqlqwerty = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                            $secfetchqwerty = mysqli_fetch_object($secsqlqwerty);
                            $sectapprvrid = $secfetchqwerty->id;
                            $sectapprvr = $secfetchqwerty->fullname;
                        }

                        if ($emp_type == "0" && $fetchqapprv->pro_co_status == "0" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0') {
                            echo '<span style="color:red">Pending with </b>';
                            echo $frstapprvr;
                        }
                        if ($emp_type == "0" && $fetchqapprv->pro_co_status == "1" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0') {
                            echo '<span style="color:red">Pending with </b>';
                            echo $sectapprvr;
                        }

                        if ($emp_type == "1" && $fetchqapprv->depthd_status == "0" && $fetch->finl_aprvl == '0') {
                            echo '<span style="color:red">Pending with </b>';
                            echo $sectapprvr;
                        }
                        if ($fetch->organisation != "5" && $fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && $fetch->finl_aprvl == '0') {
                            echo '<span style="color:red">Pending with Sasmita Pradhan</b>';
                        }
                        if ($fetch->organisation == "5" && $fetchqapprv->depthd_status == "1" && $fetchqapprv->comm_emp_status == "0" && $fetch->finl_aprvl == '0') {
                            echo '<span style="color:red">Pending with Rahul Sharma</b>';
                        }
                        // This below section condition and approval status changed as per the Telegram instruction on dated 21/10/2024 #Sreedhar

                        if ($fetchqapprv->comm_emp_status == "1" && $fetch->finl_aprvl == '9') {
                            echo '<span style="color:red">Pending with Kamlesh K Singh</b>';
                        }

                        if ($fetch->finl_aprvl == '1') {
                            echo '<span style="color:green"><b>Approved</b></span';
                        } else if ($fetch->finl_aprvl == '2') {
                            echo '<span style="color:red"><b>Cancelled</b></span';
                        } else if ($fetch->finl_aprvl == '3') {
                            echo '<span style="color:red"><b>Rechecked</b></span';
                        }
                        ?>
                    </td>
                    <td><?php echo  $fetchempname->fullname;  ?></td>
                    <td><?php $crtd = $fetch->created_on;
                        echo date('Y-m-d', strtotime($crtd)); ?></td>
                    <th>
                        <a href="../expense/panel/viewjournalentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View and Approval</b></a>
                    </th>
                </tr>
            <?php $sts++;
            }
            // Error Message For Record Not Found.
            ?>
        </tbody>
    </table>
</div>