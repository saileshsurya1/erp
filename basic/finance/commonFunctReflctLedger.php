<?php 
    //used to show payment reflected in ledger or not
    function getBobPendingPayments($trnscto, $conn,$payentid = '') {
        $detailsMap = [
            'LC_Processing'     => ['fin_payment_entry_lc',         'payent_id'],
            'Supplier'          => ['fin_payment_entry_supplier',   'payent_id'],
            'Vendor'            => ['fin_payment_entry_vendor',     'payent_id'],
            'Transporter'       => ['fin_payment_entry_transporter','payent_id'],
            'Expense'           => ['fin_payment_entry_expense',    'payent_id'],
            'Others'            => ['fin_payment_entry_others',     'payent_id'],
            'Salary Processing' => ['fin_payment_entry_sal_pro',    'payent_id'],
            'Operator'          => ['fin_payment_entry_operator',   'fin_pay_entry_id'],
            'Collection'        => ['fin_payment_entry_collection', 'payent_id'],
            'FD'                => ['fin_payment_entry_fd',         'payent_id'],
            'FNF'               => ['fin_payment_entry_fnf',        'parent_id'],
            'Bill_Discounting'  => ['fin_payment_entry_rxil',       'payent_id'],
            'Bonus'             => ['fin_payment_entry_bonus',      'payent_id'],
            'Rent'              => ['fin_payment_entry_rent',       'payent_id'],
            'Cheque'            => ['fin_payment_entry_chq',        'payent_id'],
        ];
    
        if (!isset($detailsMap[$trnscto])) return '<b style="color:red;">No</b>';
    
        [$detailTable, $joinCol] = $detailsMap[$trnscto];
    
        //-- Check m.id does NOT exist in $detailTable.$joinCol
        $sql = "SELECT a.id FROM fin_payment_entry a WHERE a.trnscto = '$trnscto' AND NOT EXISTS (SELECT 1 FROM `$detailTable` d WHERE d.`$joinCol` = '$payentid')"; 



        $result = mysqli_query($conn, $sql);
        
        if (!$result) {
            return '<b style="color:orange;">Error: ' . mysqli_error($conn) . '</b>';
        }
        
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            return '<b style="color:Red;">Missing ID: ' . $payentid . ' Not Reflect in Ledger</b>';
        } else {
            return '<b style="color:green;">Reflected</b>';
        }
    }
    // used to fetch assigned to name 
    // function getassignedto($trnscto, $conn, $payentid = '') {

    
    //         'Transporter'       => ['fin_payment_entry_transporter', 'payent_id', 'trnsprtrnm'],
    //         'Expense'           => ['fin_payment_entry_expense',     'payent_id', 'expns_for'],
    //         'Others'            => ['fin_payment_entry_others',      'payent_id', 'particlr'],
    //         'Salary Processing' => ['fin_payment_entry_sal_pro',     'payent_id', 'benif_acc'],
    //         'Operator'          => ['fin_payment_entry_operator',    'fin_pay_entry_id', 'operator_name'],
    //         'Collection'        => ['fin_payment_entry_collection',  'payent_id', 'clientnm'],
    //         'FD'                => ['fin_payment_entry_fd',          'payent_id', 'fdno'],
    //         'FNF'               => ['fin_payment_entry_fnf',         'parent_id', 'emp_id'],
    //         'Bill_Discounting'  => ['fin_payment_entry_rxil',        'payent_id', 'financer_id'],
    //         'Bonus'             => ['fin_payment_entry_bonus',       'payent_id', 'benif_acc'],
    //         'Rent'              => ['fin_payment_entry_rent',        'payent_id', 'client'],
    //         'Cheque'            => ['fin_payment_entry_chq',         'payent_id', 'chqclient'],
    //     ];
    
    // }
    function getassignedto($trnscto, $conn, $payentid = '') {

        $detailstableMap = [

            'LC_Processing' => [
                'detail_table' => 'fin_payment_entry_lc',
                'join_col'     => 'payent_id',
                'fetch_col'    => 'client_id',
                'master_table' => 'prj_supplier',
                'master_id'    => 'id',
                'master_name'  => 'supplier_name'
            ],
            'Supplier' => [
                'detail_table' => 'fin_payment_entry_supplier',
                'join_col'     => 'payent_id',
                'fetch_col'    => 'suplrnm',
                'master_table' => 'prj_supplier',
                'master_id'    => 'id',
                'master_name'  => 'supplier_name'
            ],
            'Vendor' => [
                'detail_table' => 'fin_payment_entry_vendor',
                'join_col'     => 'payent_id',
                'fetch_col'    => 'vndrnm',
                'master_table' => 'prj_vendor',
                'master_id'    => 'id',
                'master_name'  => 'vendor_name'
            ],
            'Transporter' => [
                'detail_table' => 'fin_payment_entry_transporter',
                'join_col'     => 'payent_id',
                'fetch_col'    => 'trnsprtrnm',
                'master_table' => 'prj_transport',
                'master_id'    => 'id',
                'master_name'  => 'transport_name'
            ],

        ];

        if (!isset($detailstableMap[$trnscto])) {
            return '<b style="color:red;">Not Available</b>';
        }

        $config = $detailstableMap[$trnscto];

        // Step 1: Get ID from detail table
        $sql = "SELECT `{$config['fetch_col']}` FROM `{$config['detail_table']}` 
                WHERE `{$config['join_col']}` = '$payentid'";
        $result = mysqli_query($conn, $sql);
        if (!$result) {
            return mysqli_error($conn);
        }
        if (mysqli_num_rows($result) == 0) {
            return '<b style="color:red;">Not Available</b>';
        }
        $row = mysqli_fetch_assoc($result);
        $fetchId = $row[$config['fetch_col']];
        // Step 2: Get Name from master table
        $nameSql = "SELECT `{$config['master_name']}` FROM `{$config['master_table']}` WHERE `{$config['master_id']}` = '$fetchId'";
        $nameResult = mysqli_query($conn, $nameSql);

        if (!$nameResult) {
            return mysqli_error($conn);
        }

        if (mysqli_num_rows($nameResult) > 0) {

            $nameRow = mysqli_fetch_assoc($nameResult);

            return $nameRow[$config['master_name']];
        }
    }


    //--- Fetch Assign Project and sub project 
    function getAssign_ProjectDetails($tranfor, $conn, $payentid = '') {
        $detailsMap = [
            'LC_Processing'     => ['fin_payment_entry_lc',          'payent_id',        'prj_id',       'subprj_id'],
            'Supplier'          => ['fin_payment_entry_supplier',    'payent_id',        'prj_name',     'subprjid'],
            'Vendor'            => ['fin_payment_entry_vendor',      'payent_id',        'prjct_name',   'subprjct_nm'],
            'Transporter'       => ['fin_payment_entry_transporter', 'payent_id',        'prjctnm',      'subprjnm'],
            'Expense'           => ['fin_payment_entry_expense',     'payent_id',        'prjct',        'sub_prjct'],
            'Others'            => ['fin_payment_entry_others',      'payent_id',        'prj_name',     'sprj_name'],
            //'Salary Processing' => ['fin_payment_entry_sal_pro',     'payent_id',        'prj_id',       'subprj_id'],
            'Operator'          => ['fin_payment_entry_operator',    'fin_pay_entry_id', 'project_id',   'sub_project_id'],
            'Collection'        => ['fin_payment_entry_collection',  'payent_id',        'prj_id',       'subprj_id'],
            'FD'                => ['fin_payment_entry_fd',          'payent_id',        'prj_name',     'sprj_name'],
            'FNF'               => ['fin_payment_entry_fnf',         'parent_id',        'prj_id',       'subprj_id'],
            'Bill_Discounting'  => ['fin_payment_entry_rxil',        'payent_id',        'prj_id',       'subprj_id'],
            'Bonus'             => ['fin_payment_entry_bonus',       'payent_id',        'prjId',        'subprjId'],
            'Rent'              => ['fin_payment_entry_rent',        'payent_id',        'prjct',        'sub_prj'],
            'Cheque'            => ['fin_payment_entry_chq',         'payent_id',        'prj_id',       'subprj_id']
        ];

        if (!isset($detailsMap[$tranfor])) {
            return [
                'projectname'    => '<b style="color:#7e071a;">Not Given</b>',
                'subprojectname' => '<b style="color:#7e071a;">Not Given</b>'
            ];
        }

        list($table, $idCol, $prjCol, $subPrjCol) = $detailsMap[$tranfor];

        $sql = "SELECT p.pname AS projectname, sp.spname AS subprojectname FROM $table t LEFT JOIN prj_project p ON p.id = t.$prjCol LEFT JOIN prj_subproject sp ON sp.id = t.$subPrjCol WHERE t.$idCol='$payentid' LIMIT 1 ";

        $res = mysqli_query($conn, $sql);

        if (!$res || mysqli_num_rows($res) == 0) {
            return [
                'projectname'    => '<b style="color:red;">Not Available</b>',
                'subprojectname' => '<b style="color:red;">Not Available</b>'
            ];
        }

        $row = mysqli_fetch_assoc($res);

        return [
            'projectname'    => !empty($row['projectname']) ? $row['projectname'] : '<b style="color:red;">Not Available</b>',
            'subprojectname' => !empty($row['subprojectname']) ? $row['subprojectname'] : '<b style="color:red;">Not Available</b>'
        ];
    }

    //-- Fetch Request Project and subproject 
    function getReqst_ProjectDetails($tranfor, $con, $payentid = ''){
        switch ($tranfor) {

            case 'LC_Processing':
                $sql = "SELECT p.`pname` AS projectname, sp.`spname` AS subprojectname FROM `fin_payment_entry_lc` x LEFT JOIN `fin_lce` y ON y.`id` = x.`lc_id` LEFT JOIN `fin_lcr` z ON z.`id` = y.`lcrreqnum` LEFT JOIN `prj_project` p ON p.`id` = z.`pr_id` LEFT JOIN `prj_subproject` sp ON sp.`id` = z.`spr_id` WHERE x.`payent_id`='$payentid' ";
                break;

            case 'Supplier':
                $sql = "SELECT p.`pname` AS projectname, sp.`spname` AS subprojectname FROM `fin_payment_entry_supplier` x LEFT JOIN `fin_payment_request_supplier` y ON y.`payreq_id` = x.`pay_rqst_id` LEFT JOIN `prj_project` p ON p.`id` = y.`prjctnm` LEFT JOIN `prj_subproject` sp ON sp.`id` = y.`sprjctnm` WHERE x.`pay_rqst_id`='$payentid' ";
                break;

            case 'Vendor':
                $sql = "SELECT p.`pname` AS projectname, sp.`spname` AS subprojectname FROM `fin_payment_entry_vendor` x LEFT JOIN `fin_payment_request_vendor` y ON y.`payreq_id` = x.`pay_rqst_id` LEFT JOIN `fin_payment_request_vendor_subprj` z ON (z.`payreqid` = x.`pay_rqst_id` AND z.`vndr_req_id`=y.`id`) LEFT JOIN `prj_project` p ON p.`id`= y.`prjnm` LEFT JOIN `prj_subproject` sp ON sp.`id` = z.`subprjid` WHERE x.`payent_id`='$payentid' ";
                break;

            case 'Transporter':
                $sql = "SELECT p.`pname` AS projectname, sp.`spname` AS subprojectname FROM `fin_payment_entry_transporter` x LEFT JOIN `fin_payment_request_transporter` y ON y.`payreq_id` = x.`pay_rqst_id` LEFT JOIN `prj_project` p ON p.id = y.`prjid` LEFT JOIN `prj_subproject` sp ON sp.`id` = y.`subprj_id` WHERE x.`payent_id`='$payentid' ";
                break;

            case 'Expense':
                $sql = "SELECT p.`pname` AS projectname, sp.`spname` AS subprojectname FROM `fin_payment_entry_expense` x LEFT JOIN `exp_payment_request` y ON y.`payreq_id` = x.`pay_rqst_id` LEFT JOIN `prj_project` p ON p.`id` = y.`prjct` LEFT JOIN `prj_subproject` sp ON sp.`id` = y.`sub_prjct` WHERE x.`payent_id`='$payentid' ";
                break;
            
            case 'Others':
                $sql = "SELECT p.`pname` AS projectname, sp.`spname` AS subprojectname FROM `fin_payment_entry_others` x LEFT JOIN `fin_payment_request_others` y ON y.`payreq_id` = x.`pay_rqst_id` LEFT JOIN `prj_project` p ON p.`id` = y.`prj_name` LEFT JOIN `prj_subproject` sp ON sp.`id` = y.`sprj_name` WHERE x.`payent_id`='$payentid' ";
                break;

            /* case 'Salary Processing': //-- Unable to find the project and sub-project id from hr_employee_salary_report 
                $sql = "SELECT p.`pname` AS projectname, sp.`spname` AS subprojectname FROM `fin_payment_entry_sal_pro` x LEFT JOIN `hr_employee_salary_report` y ON y.`req_id` = x.`sp_req_id` LEFT JOIN `prj_project` p ON p.`id` = y.`prj_name` LEFT JOIN `prj_subproject` sp ON sp.`id` = y.`sprj_name` WHERE x.`payent_id`='$payentid' ";
                break; */
            
            case 'Operator':
                $sql = "SELECT p.`pname` AS projectname, sp.`spname` AS subprojectname FROM `fin_payment_entry_operator` x LEFT JOIN `prj_optr_payrqst` y ON y.`pay_request_id` = x.`pay_request_id` LEFT JOIN `prj_project` p ON p.`id` = y.`projectid` LEFT JOIN `prj_subproject` sp ON sp.`id` = y.`subprojectid` WHERE x.`fin_pay_entry_id`='$payentid' ";
                break;

            /* case 'Collection':  //-- Unable to find the project and sub-project id from fin_payment_request_collection
                $sql = "SELECT p.`pname` AS projectname, sp.`spname` AS subprojectname FROM `fin_payment_entry_collection` x LEFT JOIN `fin_payment_request_collection` y ON y.`payreq_id` = x.`payent_id` LEFT JOIN `prj_project` p ON p.`id` = y.`projectid` LEFT JOIN `prj_subproject` sp ON sp.`id` = y.`subprojectid` WHERE x.`payent_id`='$payentid' ";
                break; */ 
            
            /* case 'FD': //-- Unable to find the project and sub-project id from fin_fddtls
                $sql = "SELECT p.`pname` AS projectname, sp.`spname` AS subprojectname FROM `fin_payment_entry_fd` x LEFT JOIN `fin_fddtls` y ON y.`id` = x.`pay_rqst_id` LEFT JOIN `prj_project` p ON p.`id` = y.`projectid` LEFT JOIN `prj_subproject` sp ON sp.`id` = y.`subprojectid` WHERE x.`payent_id`='$payentid' ";
                break; */

            case 'FNF':
                $sql = "SELECT p.`pname` AS projectname, sp.`spname` AS subprojectname FROM `fin_payment_entry_fnf` x LEFT JOIN `hr_fnf_settlements` y ON y.`id` = x.`fnf_settlement_id` LEFT JOIN `prj_project` p ON p.`id` = y.`prj_id` LEFT JOIN `prj_subproject` sp ON sp.`id` = y.`subprj_id` WHERE x.`parent_id`='$payentid' ";
                break;

            case 'Bill_Discounting':
                $sql = "SELECT p.`pname` AS projectname, sp.`spname` AS subprojectname FROM `fin_payment_entry_rxil` x LEFT JOIN `fin_rxil_discounting` y ON y.`id` = x.`pay_rqst_id` LEFT JOIN `prj_project` p ON p.`id` = y.`prj_id` LEFT JOIN `prj_subproject` sp ON sp.`id` = y.`subprj_id` WHERE x.`payent_id`='$payentid' ";
                break;

            /* case 'Bonus':  //-- Unable to find the project and sub-project id from hr_bonus
                $sql = "SELECT p.`pname` AS projectname, sp.`spname` AS subprojectname FROM `fin_payment_entry_bonus` x LEFT JOIN `hr_bonus_emp_list` y ON y.`emp_sl_id` = x.`bonus_req_id` LEFT JOIN `hr_bonus` z ON z.`id` = y.`ebr_id` LEFT JOIN `prj_project` p ON p.`id` = y.`prj_id` LEFT JOIN `prj_subproject` sp ON sp.`id` = y.`subprj_id` WHERE x.`payent_id`='$payentid' ";
                break; */
            
            case 'Rent':
                $sql = "SELECT p.`pname` AS projectname, sp.`spname` AS subprojectname FROM `fin_payment_entry_rent` x LEFT JOIN `rent_entry_details` y ON y.`id` = x.`pay_rqst_id` LEFT JOIN `prj_project` p ON p.`id` = y.`prj_id` LEFT JOIN `prj_subproject` sp ON sp.`id` = y.`sp_id` WHERE x.`payent_id`='$payentid' ";
                break;

            case 'Cheque':
                $sql = "SELECT p.`pname` AS projectname, sp.`spname` AS subprojectname FROM `fin_payment_entry_chq` x LEFT JOIN `chqissueentry` y ON (y.`id` = x.`chqno` AND y.`chq_request_number`=x.`req_no`) LEFT JOIN `prj_project` p ON p.`id` = y.`prj_id` LEFT JOIN `prj_subproject` sp ON sp.`id` = y.`subprj_id` WHERE x.`payent_id`='$payentid' ";
                break;

            default:
                return [
                    'projectname' => '<b style="color:#7e071a;">Not Given</b>',
                    'subprojectname' => '<b style="color:#7e071a;">Not Given</b>'
                ];
        }

        $res = mysqli_query($con, $sql);

        if ($res && mysqli_num_rows($res) > 0) {
            $row = mysqli_fetch_assoc($res);

            return [
                'projectname'    => $row['projectname'] ?: '<b style="color:red;">Not Available</b>',
                'subprojectname' => $row['subprojectname'] ?: '<b style="color:red;">Not Available</b>'
            ];
        }

        return [
            'projectname' => '<b style="color:red;">Not Available</b>',
            'subprojectname' => '<b style="color:red;">Not Available</b>'
        ];
    }

?>