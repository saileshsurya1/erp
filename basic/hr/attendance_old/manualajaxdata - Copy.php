<?php
    require_once('../../config.php');
    require_once('../../auth.php');
    include('../../approvalmatrixfunction.php');
    $id = $_SESSION['ERP_SESS_ID'];
    $output = $output1 = "";

    // Query for pending results
    $pending_result = mysqli_query($con, "SELECT x.*, y.reporting_person, z.fullname FROM hr_attendance_manual_mstr x JOIN hr_employee_service_register y ON x.srvc_reg_id=y.id JOIN mstr_emp z ON y.reporting_person=z.id WHERE x.mstr_emp_id='$id' AND (x.in_status='2' OR x.out_status='2') GROUP BY x.pdate ORDER BY x.pdate DESC");
    $pending_data = mysqli_fetch_object($pending_result);
    // Query for complete results
    $complete_result = mysqli_query($con, "SELECT x.*, y.reporting_person, z.fullname FROM hr_attendance_manual_mstr x JOIN hr_employee_service_register y ON x.srvc_reg_id=y.id JOIN mstr_emp z ON y.reporting_person=z.id WHERE ((x.in_status='2' AND (x.in_app_status = '1' OR x.in_app_status = '8')) OR (x.out_status='2' AND (x.out_app_status = '1' OR x.out_app_status = '8'))) AND x.mstr_emp_id='$id' GROUP BY x.pdate ORDER BY x.pdate DESC");

    $ttl_pending_count = mysqli_num_rows($pending_result);
    $ttl_complete_count = mysqli_num_rows($complete_result);

    $url = "hr/attendance/hr_attendance_aprvl.php";
    $menuid = getMenuById($con, $url);
    $stat = $stage_no = '';

    if ($ttl_pending_count > 0) {
        $i = 1;
        if ($pending_data->in_status='2'){
            $in_pending_result = mysqli_query($con, "SELECT x.*, y.reporting_person, z.fullname FROM hr_attendance_manual_mstr x JOIN hr_employee_service_register y ON x.srvc_reg_id=y.id JOIN mstr_emp z ON y.reporting_person=z.id WHERE x.mstr_emp_id='$id' AND x.in_status='2' GROUP BY x.pdate ORDER BY x.pdate DESC");
            while ($fetch = mysqli_fetch_object($in_pending_result)) {
                if (($fetch->in_status='2') && ($fetch->in_app_status != '1' && $fetch->in_app_status != '8')) {
                    $stat = $fetch->in_app_status;
                    $stage_no = $fetch->in_stage;
                    $table = "hr_att_aprvl_history";
                    $fieldname = "mstr_id";
                    $refid = $fetch->mstr_emp_id;
                    $refcolmn = "aprvl_status";
                    $getfield = "remark";
                    $empid = $fetch->mstr_emp_id;
                    $deptid = getdeptid($con, $empid);
                    $project_id = $subproj_id = $request_amount = '';
                    if ($stat == '0' || $stat == '2') {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id,$subproj_id, $deptid, $request_amount, $empid);
                    } else {
                        $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
                    }
                    $stg_cl = '';
                    switch ($stat) {
                    case '0':
                        $stg_cl .= 'color:#cf8e09';
                        break;
                    case '6':
                        $stg_cl .= 'color:#ed063ed6';
                        break;
                    case '3':
                        $stg_cl .= 'color:#a74402';
                        break;
                    case '1':
                        $stg_cl .= 'color:#419f0f';
                        break;
                    default:
                        $stg_cl .= 'color:#696cff';
                        break;
                    }
                    $output .= '<tr>
                        <td>' . $i . '</td>
                        <td>IN</td>
                        <td>' . date('d-m-Y', strtotime($fetch->pdate)) . '</td>
                        <td>';
    
                    if ($fetch->min_entry_time != '0000-00-00 00:00:00') {
                        $etime1 = $fetch->min_entry_time;
                        $etime1p = date('h:i:s A', strtotime($etime1));
                        $output .= $etime1p;
                    } else {
                        $output .= '00:00:00';
                    }
    
                    $output .= '</td>
                        <td>';
    
                    $mintime1 = $fetch->m_in_time;
                    $mintime1p = date('h:i:s A', strtotime($mintime1));
                    $output .= $mintime1p;
    
                    $output .= '</td>
                        <td><span style="'.$stg_cl .'"><b>' . $data . '</b></span></td>
                        <td class="text-center">
                            <a href="' . SITE_URL . '/basic/hr/attendance/view_att_aprvl.php?id=' . $fetch->id . '&type=IN" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                        </td>
                    </tr>';
    
                    $i++;
                }
            }
        }
        if ($pending_data->out_status='2'){
            $out_pending_result = mysqli_query($con, "SELECT x.*, y.reporting_person, z.fullname FROM hr_attendance_manual_mstr x JOIN hr_employee_service_register y ON x.srvc_reg_id=y.id JOIN mstr_emp z ON y.reporting_person=z.id WHERE x.mstr_emp_id='$id' AND x.out_status='2' GROUP BY x.pdate ORDER BY x.pdate DESC");
            while ($fetch = mysqli_fetch_object($out_pending_result)) {

                if (($fetch->out_status ='2') && ($fetch->out_app_status != '1' && $fetch->out_app_status != '8')) {
                    $stat = $fetch->out_app_status;
                    $stage_no = $fetch->out_stage;
                    $table = "hr_att_aprvl_history";
                    $fieldname = "mstr_id";
                    $refid = $fetch->mstr_emp_id;
                    $refcolmn = "aprvl_status";
                    $getfield = "remark";
                    $empid = $fetch->mstr_emp_id;
                    $deptid = getdeptid($con, $empid);
                    if ($stat == '0' || $stat == '2') {
                        $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                    } else {
                        $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
                    }
                    $stg_cl = '';
                    switch ($stat) {
                    case '0':
                        $stg_cl .= 'color:#cf8e09';
                        break;
                    case '6':
                        $stg_cl .= 'color:#ed063ed6';
                        break;
                    case '3':
                        $stg_cl .= 'color:#a74402';
                        break;
                    case '1':
                        $stg_cl .= 'color:#419f0f';
                        break;
                    default:
                        $stg_cl .= 'color:#696cff';
                        break;
                    }
                    $output .= '<tr>
                        <td>' . $i . '</td>
                        <td>OUT</td>
                        <td>' . date('d-m-Y', strtotime($fetch->pdate)) . '</td>
                        <td>';

                    if ($fetch->mout_entry_time != '0000-00-00 00:00:00') {
                        $etime1 = $fetch->mout_entry_time;
                        $etime1p = date('h:i:s A', strtotime($etime1));
                        $output .= $etime1p;
                    } else {
                        $output .= '00:00:00';
                    }

                    $output .= '</td>
                        <td>';

                    $mintime1 = $fetch->m_out_time;
                    $mintime1p = date('h:i:s A', strtotime($mintime1));
                    $output .= $mintime1p;

                    $output .= '</td>
                        <td><span style="'.$stg_cl .'"><b>' . $data . '</b></span></td>
                        <td class="text-center">
                            <a href="' . SITE_URL . '/basic/hr/attendance/view_att_aprvl.php?id=' . $fetch->id . '&type=OUT" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                        </td>
                    </tr>';

                    $i++;
                }
            }
        }
    }
    if ($ttl_complete_count > 0) {
        $i = 1;
        while ($fetch = mysqli_fetch_object($complete_result)) {

            if ($fetch->in_status == '2' && ($fetch->in_app_status != '')) {
                $stat = $fetch->in_app_status;
                $stage_no = $fetch->in_stage;
            } elseif ($fetch->out_status == '2' && ($fetch->out_app_status != '')) {
                $stat = $fetch->out_app_status;
                $stage_no = $fetch->out_stage;
            }

            $table = "hr_att_aprvl_history";
            $fieldname = "mstr_id";
            $refid = $fetch->mstr_emp_id;
            $refcolmn = "aprvl_status";
            $getfield = "remark";
            $empid = $fetch->mstr_emp_id;
            $deptid = getdeptid($con, $empid); 
            $data = statuswithother($con, 'hr_att_aprvl_history', 'mstr_id', $refid, $stat, 'created_by');
        
            $stg_cl = '';
            switch ($stat) {
              case '0':
                  $stg_cl .= 'color:#cf8e09';
                  break;
              case '6':
                  $stg_cl .= 'color:#ed063ed6';
                  break;
              case '3':
                  $stg_cl .= 'color:#a74402';
                  break;
              case '1':
                  $stg_cl .= 'color:#419f0f';
                  break;
              default:
                  $stg_cl .= 'color:#696cff';
                  break;
            }
            if (in_array($fetch->in_app_status, array('1', '8'))) {
                $output1 .= '<tr>
                    <td>' . $i . '</td>
                    <td>IN</td>
                    <td>' . date('d-m-Y', strtotime($fetch->pdate)) . '</td>
                    <td>';

                if ($fetch->min_entry_time != '0000-00-00 00:00:00') {
                    $etime1 = $fetch->min_entry_time;
                    $etime1p = date('h:i:s A', strtotime($etime1));
                    $output1 .= $etime1p;
                } else {
                    $output1 .= '00:00:00';
                }

                $output1 .= '</td>
                    <td>';

                $mintime1 = $fetch->m_in_time;
                $mintime1p = date('h:i:s A', strtotime($mintime1));
                $output1 .= $mintime1p;

                $output1 .= '</td>
                    <td><span style="'.$stg_cl .'"><b>' . $data . '</b></span></td>
                    <td class="text-center">
                        <a href="' . SITE_URL . '/basic/hr/attendance/view_att_aprvl.php?id=' . $fetch->id . '&type=IN" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                    </td>
                </tr>';

                $i++;
            }
            if (in_array($fetch->out_app_status, array('1', '8'))) {
                $output1 .= '<tr>
                    <td>' . $i . '</td>
                    <td>OUT</td>
                    <td>' . date('d-m-Y', strtotime($fetch->pdate)) . '</td>
                    <td>';

                if ($fetch->mout_entry_time != '0000-00-00 00:00:00') {
                    $etime1 = $fetch->mout_entry_time;
                    $etime1p = date('h:i:s A', strtotime($etime1));
                    $output1 .= $etime1p;
                } else {
                    $output1 .= '00:00:00';
                }

                $output1 .= '</td>
                    <td>';

                $mintime1 = $fetch->m_out_time;
                $mintime1p = date('h:i:s A', strtotime($mintime1));
                $output1 .= $mintime1p;

                $output1 .= '</td>
                    <td><span style="'.$stg_cl .'"><b>' . $data . '</b></span></td>
                    <td class="text-center">
                        <a href="' . SITE_URL . '/basic/hr/attendance/view_att_aprvl.php?id=' . $fetch->id . '&type=OUT" style="text-decoration:none;" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa-solid fa-eye"></i> <b>VIEW</b></a>
                    </td>
                </tr>';

                $i++;
            }
        }
    }

    echo json_encode(array('pending' => $output, 'complete' => $output1));

?>
