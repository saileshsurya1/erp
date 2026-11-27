<?php
    $filename = "meeting_report.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=".$filename);
    header("Content-Type: application/csv");
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');

        if(isset($_GET['query'])){
            $query = $_GET['query'];
        }
        if(isset($_GET['tab'])){
            $tab = $_GET['tab'];
        }
        if(isset($_GET['page'])){
            $page = $_GET['page'];
        }

        if(!$page){
            $file = fopen($filename, "w");
            $lineData = array("Sl No","Meet No","Meet Type","Participate Members","Meet Date","Created By","Created Date","Department Name","Status Details","Status");
            fputcsv($file, $lineData);

            if($query && isset($_GET['action'])){
                $newfrmDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : '';
                $newtoDate = isset($_GET['toDate']) ? $_GET['toDate'] : '';
                $newmeetDate = isset($_GET['meetDate']) ? $_GET['meetDate'] : '';
                $searchmeet_id = isset($_GET['searchmeet_id']) ? $_GET['searchmeet_id'] : '';
                $searchmeettype = isset($_GET['searchmeettype']) ? $_GET['searchmeettype'] : '';
                $members = isset($_GET['members']) ? $_GET['members'] : '';
                $creator = isset($_GET['creator']) ? $_GET['creator'] : '';
                $dept = isset($_GET['dept']) ? $_GET['dept'] : '';
                $dd_status = isset($_GET['dd_status']) ? $_GET['dd_status'] : '';
                $search_input_all = isset($_GET['search_input_all']) ? $_GET['search_input_all'] : '';

                if ($newfrmDate !== 'null' && $newtoDate !== 'null') {
                    $query .= " AND x.`created_on` BETWEEN '$newfrmDate' AND '$newtoDate'";
                } else if ($newfrmDate !== 'null') {
                    $query .= " AND x.`created_on` LIKE '%$newfrmDate%'";
                } else if ($newtoDate !== 'null') {
                    $query .= " AND x.`created_on` LIKE '%$newtoDate%'";
                }

                if ($newmeetDate !== 'null') {
                    $query .= " AND x.`meet_date` LIKE '%$newmeetDate%'";
                }

                if ($searchmeet_id != '') {
                    $query .= " AND x.`meet_id` ='$searchmeet_id'";
                }

                if ($searchmeettype != '') {
                    $query .= " AND x.`meet_type`='$searchmeettype'";
                }

                if($dept!=''){
                    $query .= " AND x.`dept_name`='$dept'";
                }

                if($creator!=''){
                    $query .= " AND x.`created_by`='$creator'";
                }

                if (trim($members) != '') {
                    $query .= " AND EXISTS ( SELECT 1 FROM master_meeting_member b WHERE b.meeting_main_id = x.meet_id AND FIND_IN_SET(b.members, '".$members."') > 0 )";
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
                if ($search_input_all != '') {
                    $query .= " AND (x.`meet_id` LIKE '%" . $search_input_all . "%' OR y.`meet_type` LIKE '%" . $search_input_all . "%' OR DATE_FORMAT(x.`meet_date`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%' OR DATE_FORMAT(x.`created_on`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%' OR z.`fullname` LIKE '%" . $search_input_all . "%' OR d.`dept_name` LIKE '%" . $search_input_all . "%')";
                }

                $grpby = " GROUP BY x.`meet_id` ";
                $query .= $grpby;
                $sortby = " ORDER BY x.`created_on` DESC";
                $query .= $sortby;
                $result = mysqli_query($con,$query);
            } else {
                $newquery =  $query ." GROUP BY x.`meet_id` ORDER BY x.`created_on` DESC";
                $result = mysqli_query($con,$newquery);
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
                if ($tab == 'pending_tab'){
                    $approver_values = explode(',', $approver_array[0]);
                    if (in_array($sessionid, $approver_values) ) {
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
                        $created_on=date('d-m-Y h:i:s', strtotime($fetch->created_on));
                        $no_emp[] = "No Employees Found.";
                        $emp_names = isset($fetch->member_fullnames) ? explode(',', $fetch->member_fullnames) : $no_emp;
                        $members = '';
                        foreach ($emp_names as $emp_name) {
                            $members .= $emp_name . ' , ';
                        }
                        $members = rtrim($members, ' , '); 
                        $dept_name = $fetch->dept_name;
                        $empname=$fetch->created_by_fullname;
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
                    }

                    $lineData = array($slno, $meet_id, $meet_type, $members, $meet_date, $empname, $created_on, $dept_name, $stage, $status);
                    fputcsv($file, $lineData);
                    $i++;
                } else {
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
                    $created_on=date('d-m-Y h:i:s', strtotime($fetch->created_on));
                    $no_emp[] = "No Employees Found.";
                    $emp_names = isset($fetch->member_fullnames) ? explode(',', $fetch->member_fullnames) : $no_emp;
                    $members = '';
                    foreach ($emp_names as $emp_name) {
                        $members .= $emp_name . ' , ';
                    }
                    $members = rtrim($members, ' , '); 
                    $dept_name = $fetch->dept_name;
                    $empname=$fetch->created_by_fullname;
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

                    $lineData = array($slno, $meet_id, $meet_type, $members, $meet_date, $empname, $created_on, $dept_name, $stage, $status);
                    fputcsv($file, $lineData);
                    $i++;
                }            
            }
        }    
        if($page){
            $file = fopen($filename, "w");
            $lineData = array("ID","MEET NO","SERIAL NO","MEETING DATE","MEET TYPE","CREATED BY","APPROVED DATE & TIME");
            fputcsv($file, $lineData);
            $i = 1;
            $result = mysqli_query($con,$query); 
            while ($res_slno = mysqli_fetch_object($result)) {
                $slno = $i;
                $meet_id = $res_slno->meet_id;
                $meet_sl_no = $res_slno->meet_sl_no;
                $meet_date = date('d-m-Y', strtotime($res_slno->meet_date));
                $meet_type = $res_slno->m_type;
                $empname = $res_slno->creator;
                $created_on = date('d-m-Y g:i A', strtotime($res_slno->approved_date));
                $lineData = array($slno, $meet_id, $meet_sl_no, $meet_date, $meet_type, $empname, $created_on);
                fputcsv($file, $lineData);
                $i++;
            }
        }

    fclose($file);
    readfile($filename);
     // deleting file
    unlink($filename);
    exit();

?>