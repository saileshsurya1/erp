<?php 
  // Start output buffering
  ob_start();

  $filename = "format_control_excel_all_history.csv";
  header("Content-Description: File Transfer");
  header("Content-Disposition: attachment; filename=$filename");
  header("Content-Type: application/csv");
  header("Pragma: no-cache");
  header("Expires: 0");

  require_once('../auth.php');
  require_once('../config.php'); 
  include_once('../approvalmatrixfunction.php');

  error_reporting(E_ALL);

  $output = fopen('php://output', 'w');
  $lineData = ["SL.NO", "Format Name", "Dept to be used","No of Version","Version Name", "Created By", "Status", "Created On", "Stage", "Description", "Format Created By", "Format Creator Dept", "Format Creator Designation", "Creator Dept"];

  fputcsv($output, $lineData);

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $pg_type = $_POST["pg_type"] ?? '';
    $fromDate = $_POST["fromDate"] ?? '';
    $toDate = $_POST["toDate"] ?? '';
    $frm_n = $_POST["frm_n"] ?? '';
    $vers_n = $_POST["vers_n"] ?? '';
    $dept = $_POST["dept"] ?? '';
    $createby = $_POST["createby"] ?? '';
    $status = $_POST["status"] ?? '';
    $search_input_all = $_POST["search_input_all"] ?? '';
    $query_cond = $_POST["query_cond"] ?? '';

    $query ="SELECT 
                x.*, 
                a.fullname AS format_cby_name,
                a.designation, 
                b.fullname AS created_by_name, 
                mt.mstr_type_value, 
                GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, 
                total.total_count
            FROM 
                raise_format_control x
            LEFT JOIN (
                SELECT format_name, COUNT(*) AS total_count 
                FROM raise_format_control 
                GROUP BY format_name
            ) total ON x.format_name = total.format_name
            INNER JOIN mstr_emp a ON x.format_cby = a.id 
            INNER JOIN mstr_emp b ON x.created_by = b.id 
            INNER JOIN master_type_dtls mt ON x.format_name = mt.id 
            LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' $query_cond ";

    if($fromDate != '' && $toDate != '') {
      $query .= " AND DATE(x.created_on) BETWEEN '" . $fromDate . "' AND '" . $toDate . "' ";
    }
    if($frm_n != '') {
      $query .= " AND x.format_name ='" . $frm_n . "' ";
    }
    if($vers_n != '') {
      $query .= " AND x.version_name ='" . $vers_n . "' ";
    }
    if($dept != '') {
      $query .=" AND FIND_IN_SET('" . $dept . "', x.format_used_dept) > 0";
    }
    if($createby != '') {
      $query .= " AND x.`created_by` ='" . $createby . "' ";
    }
    if($status != '') {
      $query .= " AND x.app_status IN (". $status .") ";
    }

    if($search_input_all != '') {
      $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
      $is_date = false;
      foreach ($possible_formats as $format) {
        $date = DateTime::createFromFormat($format, $search_input_all);
        if($date !== false) {
          $search_input_all1 = $date->format('Y-m-d');
          $query .= "AND (DATE(x.created_on) = '" . $search_input_all1 . "')";
          $is_date = true;
          break;
        }
      }
    }
    $query .= " GROUP BY x.id ";

    if (!$is_date && $search_input_all !== '') {
      $query .= " HAVING (mstr_type_value LIKE '%".$search_input_all."%'".
       "OR dept_names LIKE '%" . $search_input_all . "%' " .
       "OR version_name LIKE '%" . $search_input_all . "%' " .
       "OR total_count LIKE '%" . $search_input_all . "%' " .
       "OR created_by_name LIKE '%" . $search_input_all . "%')";
    }

    $query .= " ORDER BY x.id DESC ";
    $result = mysqli_query($con, $query);
    $i=1;$j=1;
    $url ="mng_format_control/all_format_control_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $i=1;$j=1;
    while ($fetch = mysqli_fetch_object($result)) {
      //for data fetching...
        $format_name = $fetch->mstr_type_value;
        $dept_names = $fetch->dept_names; 
        $no_of_version = $fetch->total_count; 
        $version_name = $fetch->version_name; 
        $createdby =$fetch->created_by_name;
        $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_on));
        
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $stat = $fetch->app_status;
        $stage_no = $fetch->stage;
        $dt = $fetch->dt;
        $datefomat = getdateformat($con); //D-M-Y
        $dts = date($datefomat, strtotime($dt));
        $table = "raise_format_control_history";
        $fieldname = "rfc_id";
        $refid = $fetch->id;
        $refcolmn = "app_status";
        $getfield = "stage_remark";
        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $approver_array = array();
        $project_id = $fetch->prj_id;
        $subproj_id = $fetch->sp_id;
        $request_amount ='';
        $hstg_nm = "stage_no";
        $dtlsapprovercol = "approve_by";
         
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol);
                     
        $approver_array[] = $employeeid;

        // For status...
          $status = ($stat == '0') 
              ? 'Raised' 
              : getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

        // For stage...
          if ($stat == 1) {
              $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->approve_by'"));
              $data = "Approved By $upfetch->fullname";
          } else {
              $data = ($stat == 0 || $stat == 2)
                  ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm)
                  : statuswithother($con, 'raise_format_control_history', 'rfc_id', $fetch->id, $stat, 'approve_by','app_status');
          }

        // Status and Stage color 
          $ColorOptions = [
            '0' => [
              'style' => '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100',
              'stage' => 'color:#cf8e09'
            ],
            '6' => [
              'style' => '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100',
              'stage' => 'color:#ed063ed6'
            ],
            '3' => [
              'style' => '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100',
              'stage' => 'color:#a74402'
            ],
            '1' => [
              'style' => '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100',
              'stage' => 'color:#419f0f'
            ]
          ];

        // Default values
          $default = [
              'style' => '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100',
              'stage' => 'color:#696cff'
          ];

          $colors = $ColorOptions[$stat] ?? $default;
          $st_style = $colors['style'];
          $stg_cl = $colors['stage'];



          // view page data
          $format_cby_id = $fetch->format_cby; 
          $deptid1 = getdeptid($con, $createdby_id);
          $result1 = mysqli_query($con,"SELECT dept_name FROM hr_department where id='$deptid1' ");
          $row1 = mysqli_fetch_object($result1);

          $createdby_id = $fetch->created_by; 
          $deptid2 = getdeptid($con, $createdby_id);
          $result2 = mysqli_query($con,"SELECT dept_name FROM hr_department where id='$deptid2'");
          $row2 = mysqli_fetch_object($result2);

          //for data fetching...

            $description = $fetch->description;  
            $format_cby_name =$fetch->format_cby_name;
            $format_cby_dept =$row1->dept_name;
            $format_cby_desg =$fetch->designation;
            $createdby_dept =$row2->dept_name;

                      
      if ($pg_type == 'pending'){
        $approver_values = explode(',', $approver_array[0]);
        if (in_array($sessionid, $approver_values) ) {
          $slno      = $i++;
          $lineData = [$slno, $format_name, $dept_names,$no_of_version,$version_name, $createdby, $status, $created_on, $data,$description,$format_cby_name,$format_cby_dept,$format_cby_desg,$createdby_dept];
          fputcsv($output,$lineData);
        }
      }else{
        $slno = $i++;
        $lineData = [$slno, $format_name, $dept_names,$no_of_version,$version_name, $createdby, $status, $created_on, $data,$description,$format_cby_name,$format_cby_dept,$format_cby_desg,$createdby_dept];
        fputcsv($output,$lineData);
      }
    }
  }
  fclose($output);
  ob_end_flush();
  exit();
?>