<?php
    $filename = "meeting_report.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=".$filename);
    header("Content-Type: application/csv");
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');

        $file = fopen($filename, "w");
        $lineData = array("Sl No","Meet No","Meet Type","Participate Members","Meet Date","Created By","Created Date","Status","Stage");
        fputcsv($file, $lineData);
        if(isset($_GET['query'])){
            $query = $_GET['query'];
            $newfrmDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : '';
            $newtoDate = isset($_GET['toDate']) ? $_GET['toDate'] : '';
            $searchmeet_id = isset($_GET['searchmeet_id']) ? $_GET['searchmeet_id'] : '';
            $searchmeettype = isset($_GET['searchmeettype']) ? $_GET['searchmeettype'] : '';
            $members = isset($_GET['members']) ? $_GET['members'] : '';
            $dd_status = isset($_GET['dd_status']) ? $_GET['dd_status'] : '';

            if ($newfrmDate !== 'null' && $newtoDate !== 'null') {
                $query .= " AND x.`meet_date` BETWEEN '$newfrmDate' AND '$newtoDate'";
            } else if ($newfrmDate !== 'null') {
                $query .= " AND x.`meet_date` LIKE '%$newfrmDate%'";
            } else if ($newtoDate !== 'null') {
                $query .= " AND x.`meet_date` LIKE '%$newtoDate%'";
            }

            if ($searchmeet_id != '') {
                $query .= " AND x.`meet_id` LIKE '%$searchmeet_id%'";
            }

            if ($searchmeettype != '') {
                $query .= " AND x.`meet_type`='$searchmeettype'";
            }

            if (trim($members) !== '') {
                $query .= " AND x.`members` IN ($members)";
            }

            if ($dd_status) {
                switch ($dd_status) {
                    case 'pending':
                        $query .= " AND (x.`approval_status`='0' OR x.`approval_status`='2')";
                        break;
                    case '01':
                        $query .= " AND (x.`approval_status`='1')";
                        break;
                    case '03':
                        $query .= " AND (x.`approval_status`='3')";
                        break;
                    case '04':
                        $query .= " AND (x.`approval_status`='4')";
                        break;
                    case '06':
                        $query .= " AND (x.`approval_status`='6')";
                        break;
                }
            }

            $sortby = " ORDER BY x.`created_on` DESC";
            $query .= $sortby;
            $result = mysqli_query($con,$query);
        } else {
            $result = mysqli_query($con, "SELECT x.*, y.`meet_type`, z.`fullname`,(SELECT GROUP_CONCAT(m.`fullname` SEPARATOR ', ') FROM `mstr_emp` m WHERE FIND_IN_SET(m.`id`, x.`members`) > 0) AS emp_names FROM `master_meeting` x JOIN `master_meeting_type` y ON x.`meet_type` = y.`id` JOIN `mstr_emp` z ON x.`created_by` = z.`id` WHERE x.`created_by` = '" . $_SESSION['ERP_SESS_ID'] . "' ORDER BY x.`created_on` DESC");
        }
        $i=1;
        while ($fetch = mysqli_fetch_object($result))
        {
            $slno = $i;
            $url = "master/meeting/meeting_approval.php";
            $menuid = getMenuById($con, $url);
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $stat = $fetch->approval_status;
            $stage_no = $fetch->approval_stage;
            $table = "master_meeting_history";
            $fieldname = "meet_main_id";
            $refid = $fetch->meet_id;
            $refcolmn = "approve_status";
            $getfield = "stage_remark";
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $approver_array = array();
            $project_id = $subproj_id = $request_amount ='';
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
            $approver_array[] = $employeeid;
            //for status...
            if ($stat == '0') {
                $status = 'Raised';
            } else {
                $status = getstatus($con, $table, $fieldname, '"'.$refid.'"', $getfield, $refcolmn);
            }
            //for stage...
            if ($stat == '0' || $stat == '2') {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
            } else {
                $data = statuswithother($con, 'master_meeting_history', 'meet_main_id', '"'.$refid.'"', $stat, 'action_by');
            }
            $meet_id=$fetch->meet_id;
            $meet_type=$fetch->meet_type;
            $meet_date=date('d-m-Y', strtotime($fetch->meet_date));
            $created_on=date('d-m-Y', strtotime($fetch->created_on));
            $no_emp[] = "<b class='text-danger'>No Employees Found.</b>";
            $emp_names = isset($fetch->emp_names) ? explode(',', $fetch->emp_names) : $no_emp;
            $members = '';
            foreach ($emp_names as $emp_name) {
                $members .= $emp_name;
            }
            $empname=$fetch->fullname;
            if ($stat == '0') {
              $stage = $data ;

            }elseif ($stat == '6') {
              $stage = $data ;

            }
            elseif ($stat == '3') {
              $stage = $data ;

            } elseif ($stat == '1') {
               $stage = $data ;

            }else{
              $stage = $data ;
            }

            $lineData = array($slno, $meet_id, $meet_type, $members, $meet_date, $empname, $created_on, $stage, $status);
            fputcsv($file, $lineData);
            $i++;
        }

    fclose($file);
    readfile($filename);
     // deleting file
    unlink($filename);
    exit();

?>