<?php require_once('index.php');

$sessionid = $input_files->createdby_id;
$pageName = $input_files->pageName;
$tab_ID = $input_files->tabId;

if (isset($pageName)) { 
    if($pageName=='maintenance_dtls'){   
        $allquery= "SELECT x.id, x.asset_id, x.asset_req_no, x.req_by, x.organization, x.project, x.sub_project, x.created_on, x.appr_status, x.stage_no, x.total_amount, x.maintenance_status, y.description, y.serial_no, y.auto_serial, y.warrenty, y.asset_type, m.fullname, m.id AS mid, a.feild_name, a.aset_id, o.organisation, p.pname, sp.spname FROM aset_req_details AS x LEFT JOIN mstr_emp AS m ON x.req_by = m.id LEFT JOIN prj_organisation o ON x.organization = o.id LEFT JOIN prj_project p ON x.project = p.id LEFT JOIN prj_subproject sp ON x.sub_project = sp.id LEFT JOIN aset_stock_entry AS y ON x.asset_id = y.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id LEFT JOIN aset_stock_assaignment AS b ON x.asset_id = b.asset_no AND b.assaign_to = m.id WHERE x.req_by = '$sessionid' GROUP BY `asset_req_no` ORDER BY x.id DESC";
        $approve_query= "SELECT x.id, x.asset_id, x.asset_req_no, x.req_by, x.organization, x.project, x.sub_project, x.created_on, x.appr_status, x.stage_no, x.total_amount, x.maintenance_status, y.description, y.serial_no, y.auto_serial, y.warrenty, y.asset_type, m.fullname, m.id AS mid, a.feild_name, a.aset_id, o.organisation, p.pname, sp.spname FROM aset_req_details AS x LEFT JOIN mstr_emp AS m ON x.req_by = m.id LEFT JOIN prj_organisation o ON x.organization = o.id LEFT JOIN prj_project p ON x.project = p.id LEFT JOIN prj_subproject sp ON x.sub_project = sp.id LEFT JOIN aset_stock_entry AS y ON x.asset_id = y.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id LEFT JOIN aset_stock_assaignment AS b ON x.asset_id = b.asset_no AND b.assaign_to = m.id WHERE x.appr_status = '1' AND x.req_by = '$sessionid' ORDER BY x.id DESC";
        $pending_query= "SELECT x.id, x.asset_id, x.asset_req_no, x.req_by, x.organization, x.project, x.sub_project, x.created_on, x.appr_status, x.stage_no, x.total_amount, x.maintenance_status, y.description, y.serial_no, y.auto_serial, y.warrenty, y.asset_type, m.fullname, m.id AS mid, a.feild_name, a.aset_id, o.organisation, p.pname, sp.spname FROM aset_req_details AS x LEFT JOIN mstr_emp AS m ON x.req_by = m.id LEFT JOIN prj_organisation o ON x.organization = o.id LEFT JOIN prj_project p ON x.project = p.id LEFT JOIN prj_subproject sp ON x.sub_project = sp.id LEFT JOIN aset_stock_entry AS y ON x.asset_id = y.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id LEFT JOIN aset_stock_assaignment AS b ON x.asset_id = b.asset_no AND b.assaign_to = m.id WHERE x.appr_status IN ('0','2') AND x.req_by = '$sessionid' ORDER BY x.id DESC";
        $recheck_query= "SELECT x.id, x.asset_id, x.asset_req_no, x.req_by, x.organization, x.project, x.sub_project, x.created_on, x.appr_status, x.stage_no, x.total_amount, x.maintenance_status, y.description, y.serial_no, y.auto_serial, y.warrenty, y.asset_type, m.fullname, m.id AS mid, a.feild_name, a.aset_id, o.organisation, p.pname, sp.spname FROM aset_req_details AS x LEFT JOIN mstr_emp AS m ON x.req_by = m.id LEFT JOIN prj_organisation o ON x.organization = o.id LEFT JOIN prj_project p ON x.project = p.id LEFT JOIN prj_subproject sp ON x.sub_project = sp.id LEFT JOIN aset_stock_entry AS y ON x.asset_id = y.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id LEFT JOIN aset_stock_assaignment AS b ON x.asset_id = b.asset_no AND b.assaign_to = m.id WHERE x.appr_status = '3' AND x.req_by = '$sessionid' ORDER BY x.id DESC";
        $hold_query= "SELECT x.id, x.asset_id, x.asset_req_no, x.req_by, x.organization, x.project, x.sub_project, x.created_on, x.appr_status, x.stage_no, x.total_amount, x.maintenance_status, y.description, y.serial_no, y.auto_serial, y.warrenty, y.asset_type, m.fullname, m.id AS mid, a.feild_name, a.aset_id, o.organisation, p.pname, sp.spname FROM aset_req_details AS x LEFT JOIN mstr_emp AS m ON x.req_by = m.id LEFT JOIN prj_organisation o ON x.organization = o.id LEFT JOIN prj_project p ON x.project = p.id LEFT JOIN prj_subproject sp ON x.sub_project = sp.id LEFT JOIN aset_stock_entry AS y ON x.asset_id = y.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id LEFT JOIN aset_stock_assaignment AS b ON x.asset_id = b.asset_no AND b.assaign_to = m.id WHERE x.appr_status = '4' AND x.req_by = '$sessionid' ORDER BY x.id DESC";
        $reject_query= "SELECT x.id, x.asset_id, x.asset_req_no, x.req_by, x.organization, x.project, x.sub_project, x.created_on, x.appr_status, x.stage_no, x.total_amount, x.maintenance_status, y.description, y.serial_no, y.auto_serial, y.warrenty, y.asset_type, m.fullname, m.id AS mid, a.feild_name, a.aset_id, o.organisation, p.pname, sp.spname FROM aset_req_details AS x LEFT JOIN mstr_emp AS m ON x.req_by = m.id LEFT JOIN prj_organisation o ON x.organization = o.id LEFT JOIN prj_project p ON x.project = p.id LEFT JOIN prj_subproject sp ON x.sub_project = sp.id LEFT JOIN aset_stock_entry AS y ON x.asset_id = y.auto_serial LEFT JOIN aset_feild_entry_maintain AS a ON a.aset_id = x.id LEFT JOIN aset_stock_assaignment AS b ON x.asset_id = b.asset_no AND b.assaign_to = m.id WHERE x.appr_status = '6' AND x.req_by = '$sessionid' ORDER BY x.id DESC";
    }
    if($tab_ID == '1'){
    $finalQuery = $approve_query;
    }elseif($tab_ID == '2'){
        $finalQuery = $pending_query;
    }elseif($tab_ID == '3'){
        $finalQuery = $recheck_query;
    }elseif($tab_ID == '4'){
        $finalQuery = $hold_query;
    }elseif($tab_ID == '6'){
        $finalQuery = $reject_query;
    }else{
        $finalQuery = $allquery;
    }
    
    $statement = mysqli_query($con, $finalQuery);
    $total_data = mysqli_num_rows($statement);
    
        $url = 'asset/asset_panel/maintenance_new/maintenance_appr.php?mainten_type=pending';
        $menuid = getMenuById($con, $url);
        if ($total_data > 0) {
               
                while ($fetch = mysqli_fetch_object($statement)) {
                   
                  $emp_id                 = $fetch->id;
                  $req_by                 = $fetch->req_by;
                  $empname                = getAllemployeedetails($con,$req_by);
                  $created_on             = date('d-m-Y H:i:s', strtotime($fetch->created_on));
                  $req_no                 = $fetch->asset_req_no;
                  $asset_name             = $fetch->description;
                  $serial_no              = $fetch->serial_no;
                  $organization           = $fetch->organisation;
                  $project                = $fetch->pname;
                  $sub_project            = $fetch->spname;
                  $aset_type              = $fetch->asset_type;
                  $asset_id               = $fetch->asset_id;
                  $used_by                = getAllemployeedetails($con, $fetch->mid); 
            
                  if ($fetch->maintenance_status == 1) {
                    $maintenance_status = "Maintenance Request Pending With Admin";
                  } elseif ($fetch->maintenance_status == 2) {
                    $maintenance_status = "Maintenance Request Pending With User";
                  } elseif ($fetch->maintenance_status == 3) {
                    $maintenance_status = "Recheck Maintenance Request";
                  } elseif ($fetch->maintenance_status == 4) {
                    $maintenance_status = "Maintenance Request Completed";
                  } else {
                    $maintenance_status = "Maintenance Request Not Yet Started";
                  }
            
                  $qry = "SELECT x.id,y.aset_id, y.feild_name FROM aset_req_details as x LEFT JOIN aset_feild_entry_maintain as y ON x.id = y.aset_id WHERE y.aset_id = '$emp_id'";
                  $query2 = mysqli_query($con, $qry);
                    $j = 1;
                    $desc = '';
                    while ($ftch_dtl = mysqli_fetch_object($query2)) {
                      $desc .= '<b>' . $j++ . '.</b> ' . $ftch_dtl->feild_name . '<br>';
                    }   
            
                  $url                     = 'asset/asset_panel/maintenance_new/maintenance_appr.php?mainten_type=pending';
                  $menuid                  = getMenuById($con, $url);
                  $stage_no                = $fetch->stage_no;
                  $stat                    = $fetch->appr_status;
                  $prj                     = $fetch->project;
                  $sub_prj                 = $fetch->sub_project;
                  $dept_id                 = getdeptid($con, $req_by);
                  $approver_array          = array();
                  $request_amount          = $fetch->total_amount;
                  $histry_dtls             = "aset_req_to";             /////// History table name 
                  $refcol_nm               = "req_id";                  //////  History table foreign key
                  $refid                   = $emp_id;
                  $stscolmn                = "app_status";
                  $hstg_nm                 = "stage_no";
                  $dtlsapprovercol         = "req_by";
                  $orgn_id                 = $fetch->organization;
                  $group_id_col            = "group_id";
                  $where = "$refcol_nm = '$refid' ORDER BY id DESC LIMIT 1";
                  $group_id_value = getDbResult($con, $group_id_col, $histry_dtls, $where);
                  $main_table_nm           = "aset_req_details";
                  $main_table_stat_nm      = "appr_status";
                  $main_table_stg_nm       = "stage_no";
                  $tblld                   = 'id';
                  $getfield                = "stage_remark";
                  $asset_id   =$fetch->asset_id;
            
                  $query_status = mysqli_query($con, "SELECT app_status FROM aset_req_to WHERE req_id = '$refid' ORDER BY id DESC LIMIT 1");
                  $fetch_status = mysqli_fetch_object($query_status);
                  $hist_status = $fetch_status->app_status;
            
                  // echo "ss : ".$menuid.'---'.$stage_no.'---'.$stat.'---'.$prj.'---'.$sub_prj.'---'.$dept_id.'---'.$request_amount.'---'.$req_by.'---'.$histry_dtls.'---'.$dtlsapprovercol.'---'.$refid.'---'.$stscolmn.'---'.$hstg_nm.'---'.$dtlsapprovercol.'---'.$orgn_id.'---'.$group_id_col.'---'.$group_id_value;
                  // exit();
            
                  $employeeid = getapprover($con, $menuid, $stage_no, $stat, $prj, $sub_prj, $dept_id, $request_amount, $req_by, $histry_dtls, $refcol_nm, $refid, $stscolmn, $hstg_nm, $dtlsapprovercol, $orgn_id, $group_id_col, $group_id_value);
            
                  $approver_array[] = $employeeid;
                  if ($stat == '0') {
                    $status = 'Raised';
                  } else {
                    $status = getstatus($con, $histry_dtls, $refcol_nm, $refid, $getfield, $stscolmn); 
                  }
                  
                  if ($stat == 0 || $stat == 2 ) {
                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prj, $sub_prj, $dept_id, $request_amount, $refid, $histry_dtls, $refcol_nm, $dtlsapprovercol, $stscolmn, $tblld, $refid, $hstg_nm, $orgn_id, $group_id_col, $group_id_value, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                  }else {
                    $data = statuswithother($con, $histry_dtls, $refcol_nm, $refid, $stat, $dtlsapprovercol,$stscolmn);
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
            
                  $colors = isset($ColorOptions[$stat]) ? $ColorOptions[$stat] : $default;
            
                  $st_style = $colors['style'];
                  $stg_cl = $colors['stage'];
                  
                  $action_html = '';
                  if ($pageName == 'maintenance_all') {
                    $action_html .= '1';
                  } elseif ($pageName == 'maintenance_admin'){
                    $action_html .= '1';
                  } elseif ($pageName == 'maintenance_user'){
                    $action_html .= '1';
                  } elseif ($pageName == 'maintenance_dtls') {
                    if ($stat == '3' || ($stat == '0' && $hist_status == '0')) {
                      $action_html .= '2';
                    } 
                    $action_html .= '1';
                  } elseif ($pageName == 'maintenance_apprvl') {
                    if (($tab_ID == '0') || $tab_ID == '4') {
                      $action_html .= '1';
                    } elseif ($tab_ID == '3') {
                      $action_html .= '1';
                    }
                  }
                  $showMaintenanceStatus = ($pageName == 'maintenance_all' || $pageName == 'maintenance_admin' || $pageName == 'maintenance_user');
            
                $approver_values = explode(',', $approver_array[0]);
                // $approver_values = explode(',', $employeeid);
                if ($tab_ID == '0' && $pageName == 'maintenance_apprvl') {
                  if (!in_array($sessionid, $approver_values)) {
                    continue;
                  }
                }
                $maindata['procdetails'][] = [
                   "slno" => $i,
                   "created_on" => $created_on,
                   "req_no" => $req_no,
                   "asset_name" => $asset_name,
                   "serial_no" => $serial_no,
                   "usedby"=>$used_by, 
                   "reqby"=>$empname,
                   "organization"=>$organization,
                   "project"=>$project,
                   "sub_project"=>$sub_project,
                   "desc"=> $desc,
                   "aset_type"=>$aset_type,
                   "maintenance_status"=>$maintenance_status,
                   "status"=>$stat,
                   "apprv_status"=>$data,
                   "ref_id"=>$refid,
                   "asset_id"=>$asset_id,
                   "action_html_all" => $action_html
                ];
                
                 
                
                  $i++;
                }
                $maindata['status']='Success';
                $maindata['countdata'] = $total_data;
         }else{
            $maindata['status']='Faild';
            $maindata['procdetails'] = '';
            $maindata['countdata'] = [];  
        }
        
        echo json_encode($maindata);
  }

?>