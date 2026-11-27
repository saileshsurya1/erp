<?php
require_once('index.php');
session_start();

$data = array();

if(!empty($input_files->s_id)){

    $aset_no = mysqli_real_escape_string($con, $input_files->s_id);

    $query = mysqli_query($con, "SELECT serial_no, date_purchase, warrenty 
                                 FROM aset_stock_entry 
                                 WHERE auto_serial = '$aset_no'");

    if($query && mysqli_num_rows($query) > 0){

        $row = mysqli_fetch_object($query);

        $data['status'] = "Success";
        $data['asset_serial_no'] = $row->serial_no;
        $data['purchase_date'] = date('d-m-Y', strtotime($row->date_purchase));
        $data['warrenty'] = $row->warrenty;

    }else{
        $data['status'] = "No Record Found";
    }

}else{
    $data['status'] = "Invalid Asset ID";
}

echo json_encode($data);
?>