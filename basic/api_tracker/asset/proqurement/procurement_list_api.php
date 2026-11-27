<?php require_once('index.php');

$sessionid = $input_files->createdby_id;
$pageName = $input_files->pageName;
$tab_ID = $input_files->tabId;

if (isset($pageName)) { 
    if($sessionid==''){
        $allquery= "SELECT x.*, x.id as x_id, x.app_status, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name`, y.bu_name FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE 1";
        $approve_query= "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name`, y.bu_name FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.app_status='1'";
        $pending_query= "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name`, y.bu_name FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.app_status IN ('0','2')";
        $recheck_query= "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name`, y.bu_name FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.app_status='3'";
        $hold_query= "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name`, y.bu_name FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.app_status='4'";
        $reject_query= "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name`, y.bu_name FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.app_status='6'";
    }else{
        $allquery= "SELECT x.id AS xid, x.req_by AS xreqby,x.status AS xstatus,x.stage_no AS xstage,x.id AS xid, x.project, x.sub_prj, x.organization_id, x.godown, x.aset_pr_no, x.created_on, x.purpose, x.amount, y.id AS yid, z.fullname, z.id AS zid, z1.fullname, z1.id AS z1id, w.name, w.id AS wid, v.pname, v.id AS vid, a.req_for, b.id AS bid, b.spname, c.id AS reqto_id, c.amount, o.organisation FROM aset_pr AS x LEFT JOIN aset_pr_detail AS y ON x.id = y.last_id LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_item_creation AS w ON y.aset_name = w.id LEFT JOIN prj_project AS v ON x.project = v.id LEFT JOIN aset_pr_to AS a ON a.last_id = x.id LEFT JOIN mstr_emp AS z1 ON a.req_for = z1.id LEFT JOIN prj_subproject AS b ON x.sub_prj = b.id LEFT JOIN prj_organisation AS o ON x.organization_id = o.id LEFT JOIN aset_pr_req_to AS c ON c.pr_id = x.id WHERE x.req_by = '$sessionid' GROUP BY x.`aset_pr_no`";
        $approve_query= "SELECT x.id AS xid, x.req_by AS xreqby,x.status AS xstatus,x.stage_no AS xstage,x.id AS xid, x.project, x.sub_prj, x.organization_id, x.godown, x.aset_pr_no, x.created_on, x.purpose, x.amount, y.id AS yid, z.fullname, z.id AS zid, z1.fullname, z1.id AS z1id, w.name, w.id AS wid, v.pname, v.id AS vid, a.req_for, b.id AS bid, b.spname, c.id AS reqto_id, c.amount, o.organisation FROM aset_pr AS x LEFT JOIN aset_pr_detail AS y ON x.id = y.last_id LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_item_creation AS w ON y.aset_name = w.id LEFT JOIN prj_project AS v ON x.project = v.id LEFT JOIN aset_pr_to AS a ON a.last_id = x.id LEFT JOIN mstr_emp AS z1 ON a.req_for = z1.id LEFT JOIN prj_subproject AS b ON x.sub_prj = b.id LEFT JOIN prj_organisation AS o ON x.organization_id = o.id LEFT JOIN aset_pr_req_to AS c ON c.pr_id = x.id WHERE x.status = '1' AND x.req_by = '$sessionid' GROUP BY x.`aset_pr_no`";
        $pending_query= "SELECT x.id AS xid, x.req_by AS xreqby,x.status AS xstatus,x.stage_no AS xstage,x.id AS xid, x.project, x.sub_prj, x.organization_id, x.godown, x.aset_pr_no, x.created_on, x.purpose, x.amount, y.id AS yid, z.fullname, z.id AS zid, z1.fullname, z1.id AS z1id, w.name, w.id AS wid, v.pname, v.id AS vid, a.req_for, b.id AS bid, b.spname, c.id AS reqto_id, c.amount, o.organisation FROM aset_pr AS x LEFT JOIN aset_pr_detail AS y ON x.id = y.last_id LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_item_creation AS w ON y.aset_name = w.id LEFT JOIN prj_project AS v ON x.project = v.id LEFT JOIN aset_pr_to AS a ON a.last_id = x.id LEFT JOIN mstr_emp AS z1 ON a.req_for = z1.id LEFT JOIN prj_subproject AS b ON x.sub_prj = b.id LEFT JOIN prj_organisation AS o ON x.organization_id = o.id LEFT JOIN aset_pr_req_to AS c ON c.pr_id = x.id WHERE (x.status = '0' OR x.status = '2') AND x.req_by = '$sessionid' GROUP BY x.`aset_pr_no`";
        $recheck_query= "SELECT x.id AS xid, x.req_by AS xreqby,x.status AS xstatus,x.stage_no AS xstage,x.id AS xid, x.project, x.sub_prj, x.organization_id, x.godown, x.aset_pr_no, x.created_on, x.purpose, x.amount, y.id AS yid, z.fullname, z.id AS zid, z1.fullname, z1.id AS z1id, w.name, w.id AS wid, v.pname, v.id AS vid, a.req_for, b.id AS bid, b.spname, c.id AS reqto_id, c.amount, o.organisation FROM aset_pr AS x LEFT JOIN aset_pr_detail AS y ON x.id = y.last_id LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_item_creation AS w ON y.aset_name = w.id LEFT JOIN prj_project AS v ON x.project = v.id LEFT JOIN aset_pr_to AS a ON a.last_id = x.id LEFT JOIN mstr_emp AS z1 ON a.req_for = z1.id LEFT JOIN prj_subproject AS b ON x.sub_prj = b.id LEFT JOIN prj_organisation AS o ON x.organization_id = o.id LEFT JOIN aset_pr_req_to AS c ON c.pr_id = x.id WHERE x.status ='3' AND x.req_by = '$sessionid' GROUP BY x.`aset_pr_no`";
        $hold_query= "SELECT x.id AS xid, x.req_by AS xreqby,x.status AS xstatus,x.stage_no AS xstage,x.id AS xid, x.project, x.sub_prj, x.organization_id, x.godown, x.aset_pr_no, x.created_on, x.purpose, x.amount, y.id AS yid, z.fullname, z.id AS zid, z1.fullname, z1.id AS z1id, w.name, w.id AS wid, v.pname, v.id AS vid, a.req_for, b.id AS bid, b.spname, c.id AS reqto_id, c.amount, o.organisation FROM aset_pr AS x LEFT JOIN aset_pr_detail AS y ON x.id = y.last_id LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_item_creation AS w ON y.aset_name = w.id LEFT JOIN prj_project AS v ON x.project = v.id LEFT JOIN aset_pr_to AS a ON a.last_id = x.id LEFT JOIN mstr_emp AS z1 ON a.req_for = z1.id LEFT JOIN prj_subproject AS b ON x.sub_prj = b.id LEFT JOIN prj_organisation AS o ON x.organization_id = o.id LEFT JOIN aset_pr_req_to AS c ON c.pr_id = x.id WHERE x.status ='4' AND x.req_by = '$sessionid' GROUP BY x.`aset_pr_no`";
        $reject_query= "SELECT x.id AS xid, x.req_by AS xreqby,x.status AS xstatus,x.stage_no AS xstage,x.id AS xid, x.project, x.sub_prj, x.organization_id, x.godown, x.aset_pr_no, x.created_on, x.purpose, x.amount, y.id AS yid, z.fullname, z.id AS zid, z1.fullname, z1.id AS z1id, w.name, w.id AS wid, v.pname, v.id AS vid, a.req_for, b.id AS bid, b.spname, c.id AS reqto_id, c.amount, o.organisation FROM aset_pr AS x LEFT JOIN aset_pr_detail AS y ON x.id = y.last_id LEFT JOIN mstr_emp AS z ON x.req_by = z.id LEFT JOIN aset_item_creation AS w ON y.aset_name = w.id LEFT JOIN prj_project AS v ON x.project = v.id LEFT JOIN aset_pr_to AS a ON a.last_id = x.id LEFT JOIN mstr_emp AS z1 ON a.req_for = z1.id LEFT JOIN prj_subproject AS b ON x.sub_prj = b.id LEFT JOIN prj_organisation AS o ON x.organization_id = o.id LEFT JOIN aset_pr_req_to AS c ON c.pr_id = x.id WHERE x.status ='6' AND x.req_by = '$sessionid' GROUP BY x.`aset_pr_no`";
    }
    
    $statement = mysqli_query($con, $allquery);
    $total_data = mysqli_num_rows($statement);
    
    $approve_statement = mysqli_query($con, $approve_query);
    $approve_data = mysqli_num_rows($approve_statement);
    
    $pending_statement = mysqli_query($con, $pending_query);
    $pending_data = mysqli_num_rows($pending_statement);
    
    $recheck_statement = mysqli_query($con, $recheck_query);
    $recheck_data = mysqli_num_rows($recheck_statement);
    
    $hold_statement = mysqli_query($con, $hold_query);
    $hold_data = mysqli_num_rows($hold_statement);

    $reject_statement = mysqli_query($con, $reject_query);
    $reject_data = mysqli_num_rows($reject_statement);
    
        $url = 'asset/asset_panel/procurement_new/procurement_apprvl.php';
        $menuid = getMenuById($con, $url);
        if ($total_data > 0) {
            $res = [];
            $i=1;
            while ($fetch = mysqli_fetch_object($statement)) {
                        $id = $fetch->zid;
                        $req_by = getAllemployeedetails($con, $id);
                    
                        $id = $fetch->z1id;
                        $req_for = getAllemployeedetails($con, $id);
                    
                        $id = $fetch->xid;
                        $qry = "SELECT x.id,x.aset_name,x.last_id, y.name, z.pr_id, z.amount FROM aset_pr_detail as x 
                                            LEFT JOIN aset_item_creation as y ON x.aset_name = y.id 
                                            LEFT JOIN aset_pr_req_to as z ON x.last_id = z.pr_id 
                                            WHERE z.pr_id = '$id' GROUP BY x.id";
                        $query2 = mysqli_query($con, $qry);
                        $j = 1;
                        $item = '';
                    
                        while ($ftch_dtl = mysqli_fetch_object($query2)) {
                          $item .= '<b>' . $j++ . '.</b> ' . $ftch_dtl->name . '<br>';
                        }
                    
                        $create = date('d-m-Y H:i:s A', strtotime($fetch->created_on));
                        $id = $fetch->xid;
                        $query = mysqli_query($con, "SELECT x.* FROM aset_pr x WHERE x.id = '$id' AND x.status = 1 ORDER BY x.id DESC LIMIT 1");
                        $fetch_position = mysqli_fetch_object($query);
                    
                    
                        $query = mysqli_query($con, "SELECT x.id,x.pr_id,x.req_to,x.date,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");
                        $fetch_position = mysqli_fetch_object($query);
                        if ($fetch->xstatus == 1) {
                          $date = date('d-m-Y', strtotime($fetch_position->date));
                        } else {
                          $date = '';
                        }
                        $aset_pr_no = $fetch->aset_pr_no;
                        $org = $fetch->organisation;
                        $prj_name = $fetch->pname;
                        $sub_prjname = $fetch->spname;
                        $location = $fetch->godown;
                        $stage_no = $fetch->xstage;
                        $stat = $fetch->xstatus;
                        $prj_id = $fetch->project;
                        $subproj_id = $fetch->sub_prj;
                        $created_by = $fetch->xreqby;
                        $dept_id = getdeptid($con, $created_by);
                        $request_amount = $fetch->amount;
                        $rec_id = $fetch->xid;
                        $orgn_id = $fetch->organization_id;
                        $table = "aset_pr_req_to";  /// history table
                        $fieldname = "pr_id"; // parent id column name in details table
                        $refid = $fetch->xid; // parent id of main table
                        $getfield  = "stage_remark"; /// status remark
                        $refcolmn  = "status";  ///// history table status colunm name
                        $dtlsapprovercol = "req_to";  //// approver id colunm name in history table
                        $hstg_nm = "stage_no";
                        $approver_array = array();
                        $group_id_col          = "group_id";
                        $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
                        $group_id_value = getDbResult($con, $group_id_col, $table, $where);
                        $main_table_nm         = "aset_pr";
                        $main_table_stat_nm    = "status";
                        $main_table_stg_nm     = "stage_no";
                        $tblld                 = 'id';
                    
                        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subproj_id, $dept_id, $request_amount, $created_by, $table, $fieldname, $rec_id, $refcolmn, $hstg_nm, $dtlsapprovercol, $orgn_id, $group_id_col, $group_id_value);
                        // print_r($employeeid);exit();
                        //  echo "ss : ".$menuid.'---'.$stage_no.'---'.$stat.'---'.$prj_id.'---'.$subproj_id.'---'.$dept_id.'---'.$request_amount.'---'.$created_by.'---'.$table.'---'.$fieldname.'---'.$hstg_nm.'---'.$dtlsapprovercol.'---'.$orgn_id; exit();
                    
                        $approver_array[] = $employeeid;
                    
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                        $statusdata = $status;
                    
                        ///// For Status
                        if ($stat == 1) {
                          // Fetch the latest approver from aset_pr_req_to history table for this PR record
                          $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT m.fullname FROM aset_pr_req_to h LEFT JOIN mstr_emp m ON h.req_to = m.id WHERE h.pr_id = '$refid' AND h.status = '1' ORDER BY h.id DESC LIMIT 1"));
                    
                          if ($upfetch && !empty($upfetch->fullname)) {
                            $data = "Approved By $upfetch->fullname";
                          } else {
                            $data = "Approved by other"; // fallback if no match
                          }
                        } else {
                          $data = ($stat == 0 || $stat == 2)
                            ? payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subproj_id, $dept_id, $request_amount, $created_by, $table, $fieldname, $dtlsapprovercol, $refcolmn, $tblld, $refid, $hstg_nm, $orgn_id, $group_id_col, $group_id_value, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm)
                            : statuswithother($con, $table, $fieldname, $rec_id, $stat, $dtlsapprovercol, $refcolmn);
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
                    
                        //-------------------Status value
                        // ---------------- ACTION BUTTONS ------------------
                        $approver_values = explode(',', $approver_array[0]);
                        $action_html = '';
                    
                        if ($pageName == 'allproc_details') {
                          $action_html = '1';
                        } elseif ($pageName == 'listproc_details') {
                          if ($stat == 3 || $stat == 0) {
                            $action_html = '2';
                          }
                          $action_html = '1';
                        } elseif ($pageName == 'apprvlproc_details') {
                          if (($tab_ID == '0' && in_array($sessionid, $approver_values)) || $tab_ID == '4') {
                            $action_html = '1';
                          } elseif ($tab_ID == '33') {
                    
                            $action_html = '1';
                          }
                        }
                    
                        if ($tab_ID == '0' && $pageName == 'apprvlproc_details') {
                          if (!in_array($sessionid, $approver_values)) {
                            continue;
                          }
                        }
                    
                       
               //if actionhtml 1 then view for 2 its edit.
                $res[] = ['slno'=>$i,'asset_pr_no'=>$aset_pr_no, 'created_on'=>$create, 'request_by'=>$req_by, 'request_for'=>$req_for, 'item'=>$item, 'org'=>$org, 'prj_name'=>$prj_name, 'sub_prj_name'=>$sub_prjname, 'location'=>$location, 'status'=>$status, 'apprv_status'=>$data, 'status_data'=>$stat,'approved_date'=>$date, 'action_html_all'=>$action_html,'refid'=>$refid];
               $i++;
           }
                $count_data[] = ['all_data'=>$total_data,'approve_data'=>$approve_data,'pending_data'=>$pending_data,'recheck_data'=>$recheck_data,'hold_data'=>$hold_data,'reject_data'=>$reject_data];
        
            $procdata['status']='Success';
            $procdata['procdetails'] = $res;
            $procdata['countdata'] = $count_data;
            
        }else{
            $procdata['status']='Faild';
            $procdata['procdetails'] = [];
            $procdata['countdata'] = [];
        }
        
        echo json_encode($procdata);
  }
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   


?>