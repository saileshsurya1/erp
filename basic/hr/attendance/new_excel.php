<?php
     // Set execution time and memory limit (to avoid timeout)
    ini_set('max_execution_time', 600); // 600 seconds = 10 minutes
    ini_set('memory_limit', '512M'); // Increase memory limit to 512 MB
    $filename = "manual_attendance_report.csv";
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=".$filename);
    header("Content-Type: application/csv");
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');
    include_once('function.php');

        $file = fopen($filename, "w");
        $lineData = array("Sl No","Type","Applied Date","Raised By","Department","Organization","Reporting Authority","IN/OUT Time","IN/OUT Bio Time","Created On","User Message","Status Details","Status");
        fputcsv($file, $lineData);
        if(isset($_GET['query'])){
            $query = $_GET['query'];
        }
        if(isset($_GET['tab'])){
            $tab = $_GET['tab'];
        }
        if($query && $tab == 'pending_tab'){
            $newfrmDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : '';
            $newtoDate = isset($_GET['toDate']) ? $_GET['toDate'] : '';
            $creator = isset($_GET['creator']) ? $_GET['creator'] : '';
            $dept = isset($_GET['dept']) ? $_GET['dept'] : '';
            $searchorg = isset($_GET['searchorg']) ? $_GET['searchorg'] : '';
            $search_input_all = isset($_GET['search_input_all']) ? $_GET['search_input_all'] : '';

            if ($newfrmDate !== '' && $newtoDate !== '') {
                $query .= " AND m.`pdate` BETWEEN '$newfrmDate' AND '$newtoDate'";
            } else if ($newfrmDate !== '') {
                $query .= " AND m.`pdate` LIKE '%$newfrmDate%'";
            } else if ($newtoDate !== '') {
                $query .= " AND m.`pdate` LIKE '%$newtoDate%'";
            }

            if($dept!=''){
                $query .= " AND x.`dept`='$dept'";
            }

            if($creator!=''){
                $query .= " AND m.`mstr_emp_id`='$creator'";
            }

            if ($searchorg) {
            $query .= " AND p.`id`='$searchorg'";
          }
          if ($search_input_all != '') {
            $query .= " AND (DATE_FORMAT(m.`pdate`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%' OR y.`fullname` LIKE '%" . $search_input_all . "%' OR z.`dept_name` LIKE '%" . $search_input_all . "%' OR p.`organisation` LIKE '%" . $search_input_all . "%')";
          }

            $sortby = " ORDER BY m.`pdate` DESC";
            $query .= $sortby;
            
            $result = mysqli_query($con,$query);
            $i=1;
            while ($fetch = mysqli_fetch_object($result))
            {

                $url = "hr/attendance/hr_attendance_aprvl.php";
                $menuid = getMenuById($con, $url);
                $sessionid = $_SESSION['ERP_SESS_ID'];
                $stat = $stage_no = $refid = '';
                if($fetch->in_status == '2' && ($fetch->out_status == '2')){
                    if ($fetch->in_status == '2' && ($fetch->in_app_status == '8' || $fetch->in_app_status == '1')){
                      $refid = '"'.$fetch->refout.'"';
                      $stat = $fetch->out_app_status;
                      $stage_no = $fetch->out_stage;
                    }elseif ($fetch->in_status == '2' && ($fetch->in_app_status != '8' ||                     $fetch->in_app_status != '1')){
                      $refid = '"'.$fetch->refin.'"';
                      $stat = $fetch->in_app_status;
                      $stage_no = $fetch->in_stage;
                    }
                } elseif ($fetch->in_status == '2' && ($fetch->in_app_status != '')) {
                    $refid = '"'.$fetch->refin.'"';
                    $stat = $fetch->in_app_status;
                    $stage_no = $fetch->in_stage;
                } elseif ($fetch->out_status == '2' && ($fetch->out_app_status != '')) {
                    $refid = '"'.$fetch->refout.'"';
                    $stat = $fetch->out_app_status;
                    $stage_no = $fetch->out_stage;
                }
                $table = "hr_att_aprvl_history";
                $fieldname = "refid";
                $refcolmn = "aprvl_status";
                $getfield = "remark";
                $empid = $fetch->mstr_emp_id;
                $deptid = getdeptid($con, $empid);
                $approver_array = array();
                $project_id = $subproj_id = $request_amount ='';
                $approver_values = [];

                $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
                $getapproval = mysqli_fetch_object($approval_sqry);
                $parent_id = $getapproval->id;
                $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND (stage_no > '$stage_no' OR stage_no = '0') ORDER BY stage_no ASC LIMIT 1");
                $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                $empdtls = [];

                

              if (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type == 'RA') {
                  // PEND WITH START FOR RA
                  $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$getapprovaldtls->emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$empid' AND y.`auth_dept`='$deptid'");
                  $emplid = [];
                  foreach($splrsql as $value) {
                      $emplid[] = $value['auth_emp_id'];
                  }
      
                    if (in_array(1, $emplid)) {
                      array_push($emplid, 42);
                    }
                    $employeeid = implode(",", $emplid);
                    $approver_values = explode(',', $employeeid);

                  // PEND WITH END FOR RA
              } elseif(isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type != 'RA') {
                $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                $approver_array[] = $employeeid;
                $approver_values = explode(',', $approver_array[0]);
              } else {
                  $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = 0");
                  $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                  $dtlsparentid = $getapprovaldtls->id;
                  $employeeid = [];
                  if($getapprovaldtls->emp_type == 'IN'){
  
                  $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
  
                  $emplid = array();
  
                  while ($row = mysqli_fetch_object($approval_empdtls)) {
                    $emplid[] = $row->emp_id;
                 }
  
                   $employeeid[] = implode(",", $emplid);
  
                  }else{
                   $employeeid[] = getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id='',$subproj_id='',$deptid,$empid);    
                  }
                  if($getapprovaldtls->emp_type == 'RA' ){
  
                    if (in_array(1, $employeeid)) {
                      array_push($employeeid, 42);
                      
                    }
                    $employees = implode(",", $employeeid);
                    $approver_values = explode(',', $employees);
  
                  }else{   
                    $employees = implode(",", $employeeid);
                    $approver_values = explode(',', $employees);
                  }
              }


                if (in_array($sessionid, $approver_values) ) {
                    $slno = $i;
                    //for status...
                    if ($stat == '0') {
                        $status = 'Raised';
                    } else if($stat == '8') {
                        $status = 'Auto Approved';
                    } else {
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    }
                    //for stage...
                    $data = getApprovalManualData($con, $stat, $menuid, $stage_no, $empid, $deptid, $refid);
       
                    //for data fetching...

                    if($fetch->in_status=='2' && ($fetch->out_status == '2')){
                        if ($fetch->in_status == '2' && ($fetch->in_app_status == '8' || $fetch->in_app_status == '1')){
                          $type = 'OUT';
                          $att_type = $type;
                          $created_on = date('d-m-Y',strtotime($fetch->pdate));
                          $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';
                        }elseif ($fetch->in_status == '2' && ($fetch->in_app_status != '8' || $fetch->in_app_status != '1')){
                          $type = 'IN';
                          $att_type = $type;
                          $created_on = date('d-m-Y',strtotime($fetch->pdate));
                          $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';
                        }
                    } elseif($fetch->in_status=='2' && ($fetch->in_app_status != '')){
                        $type = 'IN';
                        $att_type = $type;
                        $created_on = date('d-m-Y',strtotime($fetch->pdate));
                        $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';
                    } elseif($fetch->out_status=='2' && ($fetch->out_app_status != '')){
                        $type = 'OUT';
                        $att_type = $type;
                        $created_on = date('d-m-Y',strtotime($fetch->pdate));
                        $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';
                    }

                    $ftchbiodata = mysqli_query($con,"SELECT MIN(`attend_time`) AS intime, MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
                    $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
                    if(isset($ftchbiodatars->intime) || isset($ftchbiodatars->outtime)){
                    if($type == 'IN' && ($ftchbiodatars->intime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s' ,(strtotime($ftchbiodatars->intime)));
                    else if($type == 'OUT' && ($ftchbiodatars->outtime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s' ,(strtotime($ftchbiodatars->outtime)));
                    else if(isset($ftchbiodatars->intime) || isset($ftchbiodatars->outtime)) $bio_time = '00:00:00';
                    }else{ $bio_time = '00:00:00'; }

                    $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                    $created_by = $fetch->fullname;
                    $dept_name = $fetch->dept_name;
                    $organisation = $fetch->organisation;

                    $raftch = mysqli_query($con,"SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
                    $raftchrs = mysqli_fetch_object($raftch);
                    $reporting_person = $raftchrs->fullname;

                    $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
                    fputcsv($file, $lineData);
                    $i++;
                }
            }
        }
        if($query){
            $newfrmDate = isset($_GET['fromDate']) ? $_GET['fromDate'] : '';
            $newtoDate = isset($_GET['toDate']) ? $_GET['toDate'] : '';
            $creator = isset($_GET['creator']) ? $_GET['creator'] : '';
            $dept = isset($_GET['dept']) ? $_GET['dept'] : '';
            $searchorg = isset($_GET['searchorg']) ? $_GET['searchorg'] : '';
            $search_input_all = isset($_GET['search_input_all']) ? $_GET['search_input_all'] : '';

            if ($newfrmDate !== '' && $newtoDate !== '') {
                $query .= " AND m.`pdate` BETWEEN '$newfrmDate' AND '$newtoDate'";
            } else if ($newfrmDate !== '') {
                $query .= " AND m.`pdate` LIKE '%$newfrmDate%'";
            } else if ($newtoDate !== '') {
                $query .= " AND m.`pdate` LIKE '%$newtoDate%'";
            }

            if($dept!=''){
                $query .= " AND x.`dept`='$dept'";
            }

            if($creator!=''){
                $query .= " AND m.`mstr_emp_id`='$creator'";
            }

            if ($searchorg) {
            $query .= " AND p.`id`='$searchorg'";
          }
          if ($search_input_all != '') {
            $query .= " AND (DATE_FORMAT(m.`pdate`, '%d-%m-%Y') LIKE '%" . $search_input_all . "%' OR y.`fullname` LIKE '%" . $search_input_all . "%' OR z.`dept_name` LIKE '%" . $search_input_all . "%' OR p.`organisation` LIKE '%" . $search_input_all . "%')";
          }

            $sortby = " ORDER BY m.`pdate` DESC";
            $query .= $sortby;

            $result = mysqli_query($con,$query);
            $i=1;
            while ($fetch = mysqli_fetch_object($result))
            {
              $url = "hr/attendance/hr_attendance_aprvl.php";
              $menuid = getMenuById($con, $url);
              $sessionid = $_SESSION['ERP_SESS_ID'];
              $empid = $fetch->mstr_emp_id;
              $deptid = getdeptid($con, $empid);
              
              
              // Define common variables
              $table = "hr_att_aprvl_history";
              $fieldname = "refid";
              $refcolmn = "aprvl_status";
              $getfield = "remark";
              $created_on = date('d-m-Y', strtotime($fetch->pdate));
              $entry_time = date('d-m-Y h:i:s A', strtotime($fetch->created_on));
              $created_by = $fetch->fullname;
              $dept_name = $fetch->dept_name;
              $organisation = $fetch->organisation;
              $raftch = mysqli_query($con, "SELECT id, fullname FROM `mstr_emp` WHERE `id` = '$fetch->reporting_person'");
              $raftchrs = mysqli_fetch_object($raftch);
              $reporting_person = $raftchrs->fullname;


              // Handle both IN and OUT status
              $statuses = ['in' => ['status' => $fetch->in_status, 'app_status' => $fetch->in_app_status, 'stage' => $fetch->in_stage, 'time_field' => 'm_in_time', 'type' => 'IN', 'msg_field' => 'in'], 
              'out' => ['status' => $fetch->out_status, 'app_status' => $fetch->out_app_status, 'stage' => $fetch->out_stage, 'time_field' => 'm_out_time', 'type' => 'OUT', 'msg_field' => 'out']];

              foreach ($statuses as $key => $status_data) {
                if ($status_data['status'] == '2' && ($tab == "all_tab")) {
                  $slno = $i;
                  $stat = $status_data['app_status'];
                  $stage_no = $status_data['stage'];
                  $refid = '"' . ($key == 'in' ? $fetch->refin : $fetch->refout) . '"';
                  $status = ($stat == '0') ? 'Raised' : (($stat == '8') ? 'Auto Approved' : getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn));
                  $data = getApprovalManualData($con, $stat, $menuid, $stage_no, $empid, $deptid, $refid);

                  $applied_time = ($fetch->{$status_data['time_field']} != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->{$status_data['time_field']})) : '00:00:00';

                  // Fetch bio data
                  $bio_query = mysqli_query($con, "SELECT MAX(`attend_time`) AS outtime, MIN(`attend_time`) AS intime FROM `hr_attend_bio` WHERE `userid` = '$fetch->mstr_emp_id' AND date(`attend_time`) = '$fetch->pdate'");
                  $bio_data = mysqli_fetch_object($bio_query);
                  $bio_time = ($key == 'in') ? ($bio_data->intime ? date('H:i:s', strtotime($bio_data->intime)) : '00:00:00') : ($bio_data->outtime ? date('H:i:s', strtotime($bio_data->outtime)) : '00:00:00');

                  // Fetch message
                  $ftch_msg = mysqli_fetch_object(mysqli_query($con, "SELECT message FROM hr_att_aprvl_history WHERE mstr_id = '$empid' AND pdate = '$fetch->pdate' AND typ = '$key' LIMIT 1"));
                  $msg = $ftch_msg->message;

                  // Write to CSV
                  $lineData = array($slno, $status_data['type'], $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $msg, $data, $status);
                  fputcsv($file, $lineData);
                  $i++;
                }
              }

                if ($fetch->in_status == '2' && ($fetch->in_app_status == '1' || $fetch->in_app_status == '8') &&  ($tab == "aprv_tab")) {
                    $slno = $i;
                    $stat = $fetch->in_app_status;
                    $stage_no = $fetch->in_stage;
                    $table = "hr_att_aprvl_history";
                    $fieldname = "refid";
                    $refid = '"'.$fetch->refin.'"';
                    $refcolmn = "aprvl_status";
                    $getfield = "remark";
                    $empid = $fetch->mstr_emp_id;
                    $deptid = getdeptid($con, $empid);
                    $approver_array = array();
                    $project_id = $subproj_id = $request_amount ='';
                    //for status...
                      if ($stat == '0') {
                        $status = 'Raised';
                      } else if($stat == '8') {
                        $status = 'Auto Approved';
                      } else {
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                      }
                    //for stage...
                    $data = getApprovalManualData($con, $stat, $menuid, $stage_no, $empid, $deptid, $refid);
                    $type = 'IN';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';

                    $ftchbiodata = mysqli_query($con,"SELECT MIN(`attend_time`) AS intime, MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
                    $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
                    if(isset($ftchbiodatars->intime)){
                    if($type == 'IN' && ($ftchbiodatars->intime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s' ,(strtotime($ftchbiodatars->intime)));
                    else if(isset($ftchbiodatars->intime)) $bio_time = '00:00:00';
                    }else{ $bio_time = '00:00:00'; }
                    $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                    $created_by = $fetch->fullname;
                    $dept_name = $fetch->dept_name;
                    $organisation = $fetch->organisation;
                    $raftch = mysqli_query($con,"SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
                    $raftchrs = mysqli_fetch_object($raftch);
                    $reporting_person = $raftchrs->fullname;

                    $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
                    fputcsv($file, $lineData);
                    $i++;
                }
                
                if ($fetch->out_status == '2' && ($fetch->out_app_status == '1' || $fetch->out_app_status == '8') &&  ($tab == "aprv_tab")) {
                    $slno = $i;
                    $stat = $fetch->out_app_status;
                    $stage_no = $fetch->out_stage;
                    $table = "hr_att_aprvl_history";
                    $fieldname = "refid";
                    $refid = '"'.$fetch->refout.'"';
                    $refcolmn = "aprvl_status";
                    $getfield = "remark";
                    $empid = $fetch->mstr_emp_id;
                    $deptid = getdeptid($con, $empid);
                    $approver_array = array();
                    $project_id = $subproj_id = $request_amount ='';
                    //for status...
                      if ($stat == '0') {
                        $status = 'Raised';
                      } else if($stat == '8') {
                        $status = 'Auto Approved';
                      } else {
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                      }
                    //for stage...
                    $data = getApprovalManualData($con, $stat, $menuid, $stage_no, $empid, $deptid, $refid);
                    $type = 'OUT';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';

                    $ftchbiodata = mysqli_query($con,"SELECT MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
                    $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
                    if(isset($ftchbiodatars->outtime)){
                        if($type == 'OUT' && ($ftchbiodatars->outtime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s' ,(strtotime($ftchbiodatars->outtime)));
                        else if(isset($ftchbiodatars->outtime)) $bio_time = '00:00:00';
                    }else{ $bio_time = '00:00:00'; }
                    $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                    $created_by = $fetch->fullname;
                    $dept_name = $fetch->dept_name;
                    $organisation = $fetch->organisation;
                    $raftch = mysqli_query($con,"SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
                    $raftchrs = mysqli_fetch_object($raftch);
                    $reporting_person = $raftchrs->fullname;

                    $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
                    fputcsv($file, $lineData);
                    $i++;
                }

                if ($fetch->in_status == '2' && ($fetch->in_app_status == '3') && ($tab == 'rchk_tab')) {
                    $slno = $i;
                    $stat = $fetch->in_app_status;
                    $stage_no = $fetch->in_stage;
                    $table = "hr_att_aprvl_history";
                    $fieldname = "refid";
                    $refid = '"'.$fetch->refin.'"';
                    $refcolmn = "aprvl_status";
                    $getfield = "remark";
                    $empid = $fetch->mstr_emp_id;
                    $deptid = getdeptid($con, $empid);
                    $approver_array = array();
                    $project_id = $subproj_id = $request_amount ='';
                    //for status...
                      if ($stat == '0') {
                        $status = 'Raised';
                      } else if($stat == '8') {
                        $status = 'Auto Approved';
                      } else {
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                      }
                    //for stage...
                    $data = getApprovalManualData($con, $stat, $menuid, $stage_no, $empid, $deptid, $refid);
                    $type = 'IN';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';

                    $ftchbiodata = mysqli_query($con,"SELECT MIN(`attend_time`) AS intime, MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
                    $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
                    if(isset($ftchbiodatars->intime)){
                    if($type == 'IN' && ($ftchbiodatars->intime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s' ,(strtotime($ftchbiodatars->intime)));
                    else if(isset($ftchbiodatars->intime)) $bio_time = '00:00:00';
                    }else{ $bio_time = '00:00:00'; }
                    $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                    $created_by = $fetch->fullname;
                    $dept_name = $fetch->dept_name;
                    $organisation = $fetch->organisation;
                    $raftch = mysqli_query($con,"SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
                    $raftchrs = mysqli_fetch_object($raftch);
                    $reporting_person = $raftchrs->fullname;

                    $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
                    fputcsv($file, $lineData);
                    $i++;
                }
                
                if ($fetch->out_status == '2' && ($fetch->out_app_status == '3') && ($tab == 'rchk_tab')) {
                    $slno = $i;
                    $stat = $fetch->out_app_status;
                    $stage_no = $fetch->out_stage;
                    $table = "hr_att_aprvl_history";
                    $fieldname = "refid";
                    $refid = '"'.$fetch->refout.'"';
                    $refcolmn = "aprvl_status";
                    $getfield = "remark";
                    $empid = $fetch->mstr_emp_id;
                    $deptid = getdeptid($con, $empid);
                    $approver_array = array();
                    $project_id = $subproj_id = $request_amount ='';
                    //for status...
                      if ($stat == '0') {
                        $status = 'Raised';
                      } else if($stat == '8') {
                        $status = 'Auto Approved';
                      } else {
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                      }
                    //for stage...
                    $data = getApprovalManualData($con, $stat, $menuid, $stage_no, $empid, $deptid, $refid);
                    $type = 'OUT';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';

                    $ftchbiodata = mysqli_query($con,"SELECT MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
                    $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
                    if(isset($ftchbiodatars->outtime)){
                        if($type == 'OUT' && ($ftchbiodatars->outtime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s' ,(strtotime($ftchbiodatars->outtime)));
                        else if(isset($ftchbiodatars->outtime)) $bio_time = '00:00:00';
                    }else{ $bio_time = '00:00:00'; }
                    $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                    $created_by = $fetch->fullname;
                    $dept_name = $fetch->dept_name;
                    $organisation = $fetch->organisation;
                    $raftch = mysqli_query($con,"SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
                    $raftchrs = mysqli_fetch_object($raftch);
                    $reporting_person = $raftchrs->fullname;

                    $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
                    fputcsv($file, $lineData);
                    $i++;
                }

                if ($fetch->in_status == '2' && ($fetch->in_app_status == '4') && ($tab == 'hold_tab')) {
                    $slno = $i;
                    $stat = $fetch->in_app_status;
                    $stage_no = $fetch->in_stage;
                    $table = "hr_att_aprvl_history";
                    $fieldname = "refid";
                    $refid = '"'.$fetch->refin.'"';
                    $refcolmn = "aprvl_status";
                    $getfield = "remark";
                    $empid = $fetch->mstr_emp_id;
                    $deptid = getdeptid($con, $empid);
                    $approver_array = array();
                    $project_id = $subproj_id = $request_amount ='';
                    //for status...
                      if ($stat == '0') {
                        $status = 'Raised';
                      } else if($stat == '8') {
                        $status = 'Auto Approved';
                      } else {
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                      }
                    //for stage...
                    $data = getApprovalManualData($con, $stat, $menuid, $stage_no, $empid, $deptid, $refid);
                    $type = 'IN';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';

                    $ftchbiodata = mysqli_query($con,"SELECT MIN(`attend_time`) AS intime, MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
                    $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
                    if(isset($ftchbiodatars->intime)){
                    if($type == 'IN' && ($ftchbiodatars->intime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s' ,(strtotime($ftchbiodatars->intime)));
                    else if(isset($ftchbiodatars->intime)) $bio_time = '00:00:00';
                    }else{ $bio_time = '00:00:00'; }
                    $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                    $created_by = $fetch->fullname;
                    $dept_name = $fetch->dept_name;
                    $organisation = $fetch->organisation;
                    $raftch = mysqli_query($con,"SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
                    $raftchrs = mysqli_fetch_object($raftch);
                    $reporting_person = $raftchrs->fullname;

                    $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
                    fputcsv($file, $lineData);
                    $i++;
                }
                
                if ($fetch->out_status == '2' && ($fetch->out_app_status == '4') && ($tab == 'hold_tab')) {
                    $slno = $i;
                    $stat = $fetch->out_app_status;
                    $stage_no = $fetch->out_stage;
                    $table = "hr_att_aprvl_history";
                    $fieldname = "refid";
                    $refid = '"'.$fetch->refout.'"';
                    $refcolmn = "aprvl_status";
                    $getfield = "remark";
                    $empid = $fetch->mstr_emp_id;
                    $deptid = getdeptid($con, $empid);
                    $approver_array = array();
                    $project_id = $subproj_id = $request_amount ='';
                    //for status...
                      if ($stat == '0') {
                        $status = 'Raised';
                      } else if($stat == '8') {
                        $status = 'Auto Approved';
                      } else {
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                      }
                    //for stage...
                    $data = getApprovalManualData($con, $stat, $menuid, $stage_no, $empid, $deptid, $refid);
                    $type = 'OUT';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';

                    $ftchbiodata = mysqli_query($con,"SELECT MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
                    $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
                    if(isset($ftchbiodatars->outtime)){
                        if($type == 'OUT' && ($ftchbiodatars->outtime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s' ,(strtotime($ftchbiodatars->outtime)));
                        else if(isset($ftchbiodatars->outtime)) $bio_time = '00:00:00';
                    }else{ $bio_time = '00:00:00'; }
                    $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                    $created_by = $fetch->fullname;
                    $dept_name = $fetch->dept_name;
                    $organisation = $fetch->organisation;
                    $raftch = mysqli_query($con,"SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
                    $raftchrs = mysqli_fetch_object($raftch);
                    $reporting_person = $raftchrs->fullname;

                    $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
                    fputcsv($file, $lineData);
                    $i++;
                }

                if ($fetch->in_status == '2' && ($fetch->in_app_status == '6') && ($tab == 'cncl_tab')) {
                    $slno = $i;
                    $stat = $fetch->in_app_status;
                    $stage_no = $fetch->in_stage;
                    $table = "hr_att_aprvl_history";
                    $fieldname = "refid";
                    $refid = '"'.$fetch->refin.'"';
                    $refcolmn = "aprvl_status";
                    $getfield = "remark";
                    $empid = $fetch->mstr_emp_id;
                    $deptid = getdeptid($con, $empid);
                    $approver_array = array();
                    $project_id = $subproj_id = $request_amount ='';
                    //for status...
                      if ($stat == '0') {
                        $status = 'Raised';
                      } else if($stat == '8') {
                        $status = 'Auto Approved';
                      } else {
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                      }
                    //for stage...
                    $data = getApprovalManualData($con, $stat, $menuid, $stage_no, $empid, $deptid, $refid);
                    $type = 'IN';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_in_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_in_time)) : '00:00:00';

                    $ftchbiodata = mysqli_query($con,"SELECT MIN(`attend_time`) AS intime, MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
                    $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
                    if(isset($ftchbiodatars->intime)){
                    if($type == 'IN' && ($ftchbiodatars->intime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s' ,(strtotime($ftchbiodatars->intime)));
                    else if(isset($ftchbiodatars->intime)) $bio_time = '00:00:00';
                    }else{ $bio_time = '00:00:00'; }
                    $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                    $created_by = $fetch->fullname;
                    $dept_name = $fetch->dept_name;
                    $organisation = $fetch->organisation;
                    $raftch = mysqli_query($con,"SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
                    $raftchrs = mysqli_fetch_object($raftch);
                    $reporting_person = $raftchrs->fullname;

                    $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
                    fputcsv($file, $lineData);
                    $i++;
                }
                
                if ($fetch->out_status == '2' && ($fetch->out_app_status == '6') && ($tab == 'cncl_tab')) {
                    $slno = $i;
                    $stat = $fetch->out_app_status;
                    $stage_no = $fetch->out_stage;
                    $table = "hr_att_aprvl_history";
                    $fieldname = "refid";
                    $refid = '"'.$fetch->refout.'"';
                    $refcolmn = "aprvl_status";
                    $getfield = "remark";
                    $empid = $fetch->mstr_emp_id;
                    $deptid = getdeptid($con, $empid);
                    $approver_array = array();
                    $project_id = $subproj_id = $request_amount ='';
                    //for status...
                      if ($stat == '0') {
                        $status = 'Raised';
                      } else if($stat == '8') {
                        $status = 'Auto Approved';
                      } else {
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                      }
                    //for stage...
                    $data = getApprovalManualData($con, $stat, $menuid, $stage_no, $empid, $deptid, $refid);
                    $type = 'OUT';
                    $att_type = $type;
                    $created_on = date('d-m-Y',strtotime($fetch->pdate));
                    $applied_time = ($fetch->m_out_time != '0000-00-00 00:00:00') ? date('h:i:s A', strtotime($fetch->m_out_time)) : '00:00:00';

                    $ftchbiodata = mysqli_query($con,"SELECT MAX(`attend_time`) AS outtime FROM `hr_attend_bio` WHERE `userid`='$fetch->mstr_emp_id' AND date(`attend_time`)='$fetch->pdate'");
                    $ftchbiodatars = mysqli_fetch_object($ftchbiodata);
                    if(isset($ftchbiodatars->outtime)){
                        if($type == 'OUT' && ($ftchbiodatars->outtime != '0000-00-00 00:00:00')) $bio_time = date('H:i:s' ,(strtotime($ftchbiodatars->outtime)));
                        else if(isset($ftchbiodatars->outtime)) $bio_time = '00:00:00';
                    }else{ $bio_time = '00:00:00'; }
                    $entry_time = date('d-m-Y h:i:s A',strtotime($fetch->created_on));
                    $created_by = $fetch->fullname;
                    $dept_name = $fetch->dept_name;
                    $organisation = $fetch->organisation;
                    $raftch = mysqli_query($con,"SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fetch->reporting_person'");
                    $raftchrs = mysqli_fetch_object($raftch);
                    $reporting_person = $raftchrs->fullname;

                    $lineData = array($slno, $type, $created_on, $created_by, $dept_name, $organisation, $reporting_person, $applied_time, $bio_time, $entry_time, $data, $status);
                    fputcsv($file, $lineData);
                    $i++;
                }
            }
        }


    fclose($file);
    readfile($filename);
     // deleting file
    unlink($filename);
    exit();

?>