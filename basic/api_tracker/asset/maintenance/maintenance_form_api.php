<?php
require_once('index.php');
session_start();

$id = mysqli_real_escape_string($con, $input_files->emp_id);

$data = [];
$asst_dtl = [];

if (!empty($id)) {

$pq = "SELECT x.*, y.*, z.name 
       FROM aset_stock_assaignment x
       JOIN aset_stock_entry y ON x.asset_no = y.auto_serial
       JOIN aset_item_creation z ON y.item_name = z.id
       WHERE x.assaign_to = '$id' 
       AND x.rcvry_sts = 1";

$pfq = mysqli_query($con, $pq);

while ($pgq = mysqli_fetch_object($pfq)) {

    $asst_sl_no = $pgq->auto_serial;
    $asst_desc = $pgq->description . " (" . $pgq->auto_serial . ")";

    $asst_dtl[] = [
        'asst_sl_no' => $asst_sl_no,
        'asst_desc' => $asst_desc
    ];
}

$assetID = ["2","74","316","215","1","55","330","987"];

if (in_array($id, $assetID)) {

    $admin_data = mysqli_query($con,
        "SELECT y.*, z.name
        FROM aset_stock_entry y
        JOIN aset_item_creation z ON y.item_name = z.id
        WHERE y.asset_type = 'Admin'
        AND y.status = '1'"
    );

    while ($admin_assign = mysqli_fetch_object($admin_data)) {

        $asst_sl_no = $admin_assign->auto_serial;
        $asst_desc = $admin_assign->description . " (" . $admin_assign->auto_serial . ")";

        $asst_dtl[] = [
            'asst_sl_no' => $asst_sl_no,
            'asst_desc' => $asst_desc
        ];
    }
}

$data['status'] = 'Success';
$data['asset_dtl'] = $asst_dtl;

} else {
$data['status'] = 'Failed';
}

echo json_encode($data);
?>