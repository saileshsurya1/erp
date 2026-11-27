<?php
require_once('../../../config.php');
require_once('../../../approvalmatrixfunction.php');
// Supplier Function
function autoBlockSupplier($con)
{
    // Fetching number of days  
    $main_query = mysqli_query($con, "SELECT no_of_days FROM fin_creditor_customer_auto_blocking WHERE status = 1 AND apv_status = 1 AND head = 1");
    // supplier
    if (mysqli_num_rows($main_query) > 0) {
        $row = mysqli_fetch_object($main_query);
        $cutoffDate = date("Y-m-d H:i:s", strtotime("-{$row->no_of_days} days"));
        // supplierMap with sub Supplier tables
        $supplierMap = [
            [
                'table'       => 'prj_credit_lmt_suplr',
                'suplr_id'    => 'suplr_id',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'chq_rqentry',
                'suplr_id'    => 'prtynm',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'chqissueentry',
                'suplr_id'    => 'party_rl_nm',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'fin_payment_request_supplier',
                'suplr_id'    => 'splrnm'
            ],
            [
                'table'       => 'fin_payment_request_others',
                'suplr_id'    => 'res_person'
            ],
            [
                'table'       => 'fin_inv_proc_supplier',
                'suplr_id'    => 'suplr_id',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'prj_po_order',
                'suplr_id'    => 'supl_name',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'prj_quotation',
                'suplr_id'    => 'supl_name',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'prj_mrn',
                'suplr_id'    => 'suplr_name_id',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'prj_dispatch',
                'suplr_id'    => 'suplr_name_id',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'pur_po_terms',
                'suplr_id'    => 'supl_name',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'fin_direct_payments',
                'suplr_id'    => 'paymentLedgerTo_no',
                'created_on'  => 'createdDt',
                'head'        => 'paymentLdrHdId'
            ],
            [
                'table'       => 'fin_reversMappingsp',
                'suplr_id'    => 'prtclrId',
                'created_on'  => 'createdDt',
                'head'        => 'othrhead'
            ],
            [
                'table'       => 'adjustment_entry_details',
                'suplr_id'    => 'nm',
                'created_on'  => 'dt',
                'head'        => 'inv_typ'
            ],
            [
                'table'       => 'fin_lcasgn',
                'suplr_id'    => 'splrid',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'fin_lce',
                'suplr_id'    => 'partyid',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'fin_lcr',
                'suplr_id'    => 'party',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'fin_lc_discunt',
                'suplr_id'    => 'suplr_id',
                'created_on'  => 'created_dt'
            ]
        ];
        // Get Main Table Ids 
        $ids = [];
        $idQuery = mysqli_query($con, "SELECT id FROM prj_supplier");
        while ($obj = mysqli_fetch_object($idQuery)) {
            $ids[] = $obj->id;
        }
        // Subtype ids
        $subtypeids = getSubtypeIds($con, 'prj_supplier');
        // Get active supplier IDs
        $active = [];
        foreach ($supplierMap as $key) {

            $baseTable   = $key['table'];
            $parent_col  = $key['suplr_id'];
            $created_col = $key['created_on'];
            $head        = $key['head'];

            if ($baseTable === 'fin_payment_request_supplier'):
                $sql = "SELECT x.$parent_col AS id FROM `$baseTable` x JOIN `fin_all_pay_request` y ON y.id = x.payreq_id GROUP BY x.$parent_col HAVING MAX(y.payreq_dt) BETWEEN '$cutoffDate' AND NOW()";

            elseif ($baseTable === 'fin_payment_request_others'):
                $sql = "SELECT x.$parent_col AS id FROM `$baseTable` x JOIN `fin_all_pay_request` y ON y.id = x.payreq_id AND x.othrhead IN ($subtypeids) GROUP BY x.$parent_col HAVING MAX(y.payreq_dt) BETWEEN '$cutoffDate' AND NOW()";

            elseif (in_array($baseTable, ['fin_direct_payments', 'fin_reversMappingsp', 'adjustment_entry_details'], true) && $head != null):
                $sql = "SELECT $parent_col AS id FROM `$baseTable` WHERE $head IN ($subtypeids) GROUP BY $parent_col HAVING MAX($created_col) BETWEEN '$cutoffDate' AND NOW()";

            else:
                $sql = "SELECT $parent_col AS id FROM `$baseTable` GROUP BY $parent_col HAVING MAX($created_col) BETWEEN '$cutoffDate' AND NOW()";
            endif;

            $res = mysqli_query($con, $sql);
            while ($obj = mysqli_fetch_object($res)) {
                $active[$obj->id] = true;
            }
        }
        // active / inactive array
        $allActiveIds   = [];
        $allInactiveIds = [];
        foreach ($ids as $id) {
            if (isset($active[$id])) {
                $allActiveIds[] = $id;
            } else {
                $allInactiveIds[] = $id;
            }
        }
        // for active array 
        if (!empty($allActiveIds)) {
            $activeId = implode(',', $allActiveIds);
            mysqli_query($con, "UPDATE prj_supplier SET status = '1' WHERE id IN ($activeId) AND status != '2'");
        }
        // for in active array 
        if (!empty($allInactiveIds)) {
            $inActiveId = implode(',', $allInactiveIds);
            mysqli_query($con, "UPDATE prj_supplier SET status = '0' WHERE id IN ($inActiveId) AND status != '2'");
        }
    }
}
// Vendor Function
function autoBlockVendor($con)
{
    // Fetching number of days  
    $main_query = mysqli_query($con, "SELECT no_of_days FROM fin_creditor_customer_auto_blocking WHERE status = 1 AND apv_status = 1 AND head = 2");
    // vendor
    if (mysqli_num_rows($main_query) > 0) {
        $row = mysqli_fetch_object($main_query);
        $cutoffDate = date("Y-m-d H:i:s", strtotime("-{$row->no_of_days} days"));
        // vendorMap with sub Vendor tables
        $vendorMap = [
            [
                'table'       => 'prj_credit_lmt_vndr',
                'vndr_id'     => 'vndr_id',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'fin_voucher',
                'vndr_id'     => 'vendornm',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'fin_payment_request_vendor',
                'vndr_id'     => 'vendornm'
            ],
            [
                'table'       => 'fin_payment_request_others',
                'vndr_id'     => 'res_person'
            ],
            [
                'table'       => 'fin_direct_payments',
                'vndr_id'     => 'paymentLedgerTo_no',
                'created_on'  => 'createdDt',
                'head'        => 'paymentLdrHdId'
            ],
            [
                'table'       => 'fin_reversMappingsp',
                'vndr_id'     => 'prtclrId',
                'created_on'  => 'createdDt',
                'head'        => 'othrhead'
            ],
            [
                'table'       => 'adjustment_entry_details',
                'vndr_id'     => 'nm',
                'created_on'  => 'dt',
                'head'        => 'inv_typ'
            ],
            [
                'table'       => 'prj_joborder_req',
                'vndr_id'     => 'vendor',
                'created_on'  => 'dt'
            ],
            [
                'table'       => 'prj_vendor_assign',
                'vndr_id'     => 'vendor_id',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'prj_dpr_subwork',
                'vndr_id'     => 'vendor_name',
                'created_on'  => 'created_on'
            ],
            [
                'table'       => 'prj_adj_job_subwork',
                'vndr_id'     => 'vendor_name',
                'created_on'  => 'created_on'
            ]
        ];
        // Get Main Table Ids 
        $ids = [];
        $idQuery = mysqli_query($con, "SELECT id FROM prj_vendor");
        while ($obj = mysqli_fetch_object($idQuery)) {
            $ids[] = $obj->id;
        }
        // Subtype ids
        $subtypeids = getSubtypeIds($con, 'prj_vendor');
        // Get active Vendor IDs
        $active = [];
        foreach ($vendorMap as $key) {

            $baseTable   = $key['table'];
            $parent_col  = $key['vndr_id'];
            $created_col = $key['created_on'];
            $head        = $key['head'];

            if ($baseTable === 'fin_payment_request_vendor'):
                $sql = "SELECT x.$parent_col AS id FROM `$baseTable` x JOIN `fin_all_pay_request` y ON y.id = x.payreq_id GROUP BY x.$parent_col HAVING MAX(y.payreq_dt) BETWEEN '$cutoffDate' AND NOW()";

            elseif ($baseTable === 'fin_payment_request_others'):
                $sql = "SELECT x.$parent_col AS id FROM `$baseTable` x JOIN `fin_all_pay_request` y ON y.id = x.payreq_id AND x.othrhead IN ($subtypeids) GROUP BY x.$parent_col HAVING MAX(y.payreq_dt) BETWEEN '$cutoffDate' AND NOW()";

            elseif (in_array($baseTable, ['fin_direct_payments', 'fin_reversMappingsp', 'adjustment_entry_details'], true) && $head != null):
                $sql = "SELECT $parent_col AS id FROM `$baseTable` WHERE $head IN ($subtypeids) GROUP BY $parent_col HAVING MAX($created_col) BETWEEN '$cutoffDate' AND NOW()";

            else:
                $sql = "SELECT $parent_col AS id FROM `$baseTable` GROUP BY $parent_col HAVING MAX($created_col) BETWEEN '$cutoffDate' AND NOW()";
            endif;

            $res = mysqli_query($con, $sql);
            while ($obj = mysqli_fetch_object($res)) {
                $active[$obj->id] = true;
            }
        }
        // active / inactive array
        $allActiveIds   = [];
        $allInactiveIds = [];
        foreach ($ids as $id) {
            if (isset($active[$id])) {
                $allActiveIds[] = $id;
            } else {
                $allInactiveIds[] = $id;
            }
        }
        // for active array 
        if (!empty($allActiveIds)) {
            $activeId = implode(',', $allActiveIds);
            mysqli_query($con, "UPDATE prj_vendor SET status = '1' WHERE id IN ($activeId) AND status != '2'");
        }
        // for in active array 
        if (!empty($allInactiveIds)) {
            $inActiveId = implode(',', $allInactiveIds);
            mysqli_query($con, "UPDATE prj_vendor SET status = '0' WHERE id IN ($inActiveId) AND status != '2'");
        }
    }
}
// Transporter Function
function autoBlockTransporter($con)
{
    // Fetching number of days  
    $main_query = mysqli_query($con, "SELECT no_of_days FROM fin_creditor_customer_auto_blocking WHERE status = 1 AND apv_status = 1 AND head = 3");
    // transporter
    if (mysqli_num_rows($main_query) > 0) {
        $row = mysqli_fetch_object($main_query);
        $cutoffDate = date("Y-m-d H:i:s", strtotime("-{$row->no_of_days} days"));
        // transporterMap with sub Vendor tables
        $transporterMap = [
            [
                'table'       => 'fin_payment_request_transporter',
                'trnsprtnm'   => 'trnsprtnm'
            ],
            [
                'table'       => 'fin_payment_request_others',
                'trnsprtnm'   => 'res_person'
            ],
            [
                'table'       => 'fin_direct_payments',
                'trnsprtnm'   => 'paymentLedgerTo_no',
                'created_on'  => 'createdDt',
                'head'        => 'paymentLdrHdId'
            ],
            [
                'table'       => 'fin_reversMappingsp',
                'trnsprtnm'   => 'prtclrId',
                'created_on'  => 'createdDt',
                'head'        => 'othrhead'
            ],
            [
                'table'       => 'adjustment_entry_details',
                'trnsprtnm'   => 'nm',
                'created_on'  => 'dt',
                'head'        => 'inv_typ'
            ],
            [
                'table'       => 'transport_entry',
                'trnsprtnm'   => 'transporter',
                'created_on'  => 'cdat'
            ]
        ];
        // Get Main Table Ids 
        $ids = [];
        $idQuery = mysqli_query($con, "SELECT id FROM prj_transport");
        while ($obj = mysqli_fetch_object($idQuery)) {
            $ids[] = $obj->id;
        }
        // Subtype ids
        $subtypeids = getSubtypeIds($con, 'prj_transport');
        // Get active Transporter IDs
        $active = [];
        foreach ($transporterMap as $key) {

            $baseTable   = $key['table'];
            $parent_col  = $key['trnsprtnm'];
            $created_col = $key['created_on'];
            $head        = $key['head'];

            if ($baseTable === 'fin_payment_request_transporter'):
                $sql = "SELECT x.$parent_col AS id FROM `$baseTable` x JOIN `fin_all_pay_request` y ON y.id = x.payreq_id GROUP BY x.$parent_col HAVING MAX(y.payreq_dt) BETWEEN '$cutoffDate' AND NOW()";

            elseif ($baseTable === 'fin_payment_request_others'):
                $sql = "SELECT x.$parent_col AS id FROM `$baseTable` x JOIN `fin_all_pay_request` y ON y.id = x.payreq_id AND x.othrhead in ($subtypeids) GROUP BY x.$parent_col HAVING MAX(y.payreq_dt) BETWEEN '$cutoffDate' AND NOW()";

            elseif (in_array($baseTable, ['fin_direct_payments', 'fin_reversMappingsp', 'adjustment_entry_details'], true) && $head != null):
                $sql = "SELECT $parent_col AS id FROM `$baseTable` WHERE $head IN ($subtypeids) GROUP BY $parent_col HAVING MAX($created_col) BETWEEN '$cutoffDate' AND NOW()";

            else:
                $sql = "SELECT $parent_col AS id FROM `$baseTable` GROUP BY $parent_col HAVING MAX($created_col) BETWEEN '$cutoffDate' AND NOW()";
            endif;

            $res = mysqli_query($con, $sql);
            while ($obj = mysqli_fetch_object($res)) {
                $active[$obj->id] = true;
            }
        }
        // active / inactive array
        $allActiveIds   = [];
        $allInactiveIds = [];
        foreach ($ids as $id) {
            if (isset($active[$id])) {
                $allActiveIds[] = $id;
            } else {
                $allInactiveIds[] = $id;
            }
        }

        // for active array 
        if (!empty($allActiveIds)) {
            $activeId = implode(',', $allActiveIds);
            mysqli_query($con, "UPDATE prj_transport SET status = '1' WHERE id IN ($activeId) AND status != '2'");
        }
        // for in active array 
        if (!empty($allInactiveIds)) {
            $inActiveId = implode(',', $allInactiveIds);
            mysqli_query($con, "UPDATE prj_transport SET status = '0' WHERE id IN ($inActiveId) AND status != '2'");
        }
    }
}
// Creditors Function
function autoBlockCreditors($con)
{
    // Fetching number of days  
    $main_query = mysqli_query($con, "SELECT no_of_days FROM fin_creditor_customer_auto_blocking WHERE status = 1 AND apv_status = 1 AND head = 4");
    // transporter
    if (mysqli_num_rows($main_query) > 0) {
        $row = mysqli_fetch_object($main_query);
        $cutoffDate = date("Y-m-d H:i:s", strtotime("-{$row->no_of_days} days"));
        // transporterMap with sub Creditor tables
        $creditorMap = [
            [
                'table'       => 'fin_payment_request_others',
                'crdtr_id'    => 'res_person'
            ],
            [
                'table'       => 'fin_direct_payments',
                'crdtr_id'    => 'paymentLedgerTo_no',
                'created_on'  => 'createdDt',
                'head'        => 'paymentLdrHdId'
            ],
            [
                'table'       => 'fin_reversMappingsp',
                'crdtr_id'    => 'prtclrId',
                'created_on'  => 'createdDt',
                'head'        => 'othrhead'
            ],
            [
                'table'       => 'adjustment_entry_details',
                'crdtr_id'    => 'nm',
                'created_on'  => 'dt',
                'head'        => 'inv_typ'
            ]
        ];
        // Get Main Table Ids 
        $ids = [];
        $idQuery = mysqli_query($con, "SELECT id FROM prj_creditor");
        while ($obj = mysqli_fetch_object($idQuery)) {
            $ids[] = $obj->id;
        } // Subtype ids
        $subtypeids = getSubtypeIds($con, 'prj_creditor');
        // Get active Creditor IDs
        $active = [];
        foreach ($creditorMap as $key) {

            $baseTable   = $key['table'];
            $parent_col  = $key['crdtr_id'];
            $created_col = $key['created_on'];
            $head        = $key['head'];

            if ($baseTable === 'fin_payment_request_others'):
                $sql = "SELECT x.$parent_col AS id FROM `$baseTable` x JOIN `fin_all_pay_request` y ON y.id = x.payreq_id AND x.othrhead in ($subtypeids) GROUP BY x.$parent_col HAVING MAX(y.payreq_dt) BETWEEN '$cutoffDate' AND NOW()";

            elseif (in_array($baseTable, ['fin_direct_payments', 'fin_reversMappingsp', 'adjustment_entry_details'], true) && $head != null):
                $sql = "SELECT $parent_col AS id FROM `$baseTable` WHERE $head IN ($subtypeids) GROUP BY $parent_col HAVING MAX($created_col) BETWEEN '$cutoffDate' AND NOW()";

            else:
                $sql = "SELECT $parent_col AS id FROM `$baseTable` GROUP BY $parent_col HAVING MAX($created_col) BETWEEN '$cutoffDate' AND NOW()";
            endif;

            $res = mysqli_query($con, $sql);
            while ($obj = mysqli_fetch_object($res)) {
                $active[$obj->id] = true;
            }
        }
        // active / inactive array
        $allActiveIds   = [];
        $allInactiveIds = [];
        foreach ($ids as $id) {
            if (isset($active[$id])) {
                $allActiveIds[] = $id;
            } else {
                $allInactiveIds[] = $id;
            }
        }
        // for active array 
        if (!empty($allActiveIds)) {
            $activeId = implode(',', $allActiveIds);
            mysqli_query($con, "UPDATE prj_creditor SET status = '1' WHERE id IN ($activeId) AND status != '2'");
        }
        // for in active array 
        if (!empty($allInactiveIds)) {
            $inActiveId = implode(',', $allInactiveIds);
            mysqli_query($con, "UPDATE prj_creditor SET status = '0' WHERE id IN ($inActiveId) AND status != '2'");
        }
    }
}
// Customer Function
function autoBlockCustomers($con)
{
    // Fetching number of days  
    $main_query = mysqli_query($con, "SELECT no_of_days FROM fin_creditor_customer_auto_blocking WHERE status = 1 AND apv_status = 1 AND head = 5");
    // Customers
    if (mysqli_num_rows($main_query) > 0) {
        $row = mysqli_fetch_object($main_query);
        $cutoffDate = date("Y-m-d H:i:s", strtotime("-{$row->no_of_days} days"));
        // customersrMap with sub customer tables
        $customersrMap = [
            [
                'table'       => 'fin_payment_request_collection',
                'custmr_nm'   => 'client_nm'
            ],
            [
                'table'       => 'fin_payment_request_others',
                'custmr_nm'   => 'res_person'
            ],
            [
                'table'       => 'fin_direct_payments',
                'custmr_nm'   => 'paymentLedgerTo_no',
                'created_on'  => 'createdDt',
                'head'        => 'paymentLdrHdId'
            ],
            [
                'table'       => 'fin_reversMappingsp',
                'custmr_nm'   => 'prtclrId',
                'created_on'  => 'createdDt',
                'head'        => 'othrhead'
            ],
            [
                'table'       => 'adjustment_entry_details',
                'custmr_nm'   => 'nm',
                'created_on'  => 'dt',
                'head'        => 'inv_typ'
            ],
            [
                'table'       => 'prj_credit_lmt_empl',
                'custmr_nm'   => 'emp_name_spcl',
                'created_on'  => 'created_on'
            ]
        ];
        // Get Main Table Ids 
        $ids = [];
        $idQuery = mysqli_query($con, "SELECT id FROM fin_customers");
        while ($obj = mysqli_fetch_object($idQuery)) {
            $ids[] = $obj->id;
        }
        // Subtype ids
        $subtypeids = getSubtypeIds($con, 'fin_customers');
        // Get active Customers IDs
        $active = [];
        foreach ($customersrMap as $key) {

            $baseTable   = $key['table'];
            $parent_col  = $key['custmr_nm'];
            $created_col = $key['created_on'];
            $head        = $key['head'];

            if ($baseTable === 'fin_payment_request_collection'):
                $sql = "SELECT x.$parent_col AS id FROM `$baseTable` x JOIN `fin_all_pay_request` y ON y.id = x.payreq_id GROUP BY x.$parent_col HAVING MAX(y.payreq_dt) BETWEEN '$cutoffDate' AND NOW()";

            elseif ($baseTable === 'fin_payment_request_others'):
                $sql = "SELECT x.$parent_col AS id FROM `$baseTable` x JOIN `fin_all_pay_request` y ON y.id = x.payreq_id AND x.othrhead in ($subtypeids) GROUP BY x.$parent_col HAVING MAX(y.payreq_dt) BETWEEN '$cutoffDate' AND NOW()";

            elseif (in_array($baseTable, ['fin_direct_payments', 'fin_reversMappingsp', 'adjustment_entry_details'], true) && $head != null):
                $sql = "SELECT $parent_col AS id FROM `$baseTable` WHERE $head IN ($subtypeids) GROUP BY $parent_col HAVING MAX($created_col) BETWEEN '$cutoffDate' AND NOW()";

            else:
                $sql = "SELECT $parent_col AS id FROM `$baseTable` GROUP BY $parent_col HAVING MAX($created_col) BETWEEN '$cutoffDate' AND NOW()";
            endif;

            $res = mysqli_query($con, $sql);
            while ($obj = mysqli_fetch_object($res)) {
                $active[$obj->id] = true;
            }
        }
        // active / inactive array
        $allActiveIds   = [];
        $allInactiveIds = [];
        foreach ($ids as $id) {
            if (isset($active[$id])) {
                $allActiveIds[] = $id;
            } else {
                $allInactiveIds[] = $id;
            }
        }

        // for active array 
        if (!empty($allActiveIds)) {
            $activeId = implode(',', $allActiveIds);
            mysqli_query($con, "UPDATE fin_customers SET status = '1' WHERE id IN ($activeId)");
        }
        // for in active array 
        if (!empty($allInactiveIds)) {
            $inActiveId = implode(',', $allInactiveIds);
            mysqli_query($con, "UPDATE fin_customers SET status = '0' WHERE id IN ($inActiveId)");
        }
    }
}

if (isset($_GET['action'])) {
    $action = $_GET['action'] ?? '';
    $action = strtolower(trim($action));
    $array  = [
        'supplier'  => 'autoBlockSupplier',
        'vendor'    => 'autoBlockVendor',
        'transport' => 'autoBlockTransporter',
        'creditor'  => 'autoBlockCreditors',
        'customer'  => 'autoBlockCustomers'
    ];
    if (isset($array[$action]) && function_exists($array[$action])) {
        $function = $array[$action];
        $function($con); 
        echo "Executed: $action";
    } else {
        echo "Function not found!";
    }
}
