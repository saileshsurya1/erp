<?php
include("../config.php");
$output = '';
$location = '';
$organisation = '';
$fullname = '';
if ($_POST['organisation'] != '' || $_POST['branch'] != '' || $_POST['accnum'] != '' || $_POST['fullname'] != '') {
    $organisation = $_POST['organisation'];
    $branch = $_POST['branch'];
    $accnum = $_POST['accnum'];
    $fullname = $_POST['fullname'];
    $currentstatus = $_POST['currentstatus'];

    if ($currentstatus == '10') {
        $result = mysqli_query($con, " SELECT x.*, y.`lname`, z.`organisation`, a.`fullname`, b.`bankname` FROM `fin_bank` x,`fin_location` y,`prj_organisation` z, `mstr_emp` a, `fin_bankname` b WHERE x.`nickname`= b.id AND x.`orgname` = z.`id` AND x.`created_by`=a.`id` AND `organisation` LIKE '%" . $organisation . "%'  AND `branch` LIKE '%" . $branch . "%' AND `accnum` LIKE '%" . $accnum . "%' AND `fullname` LIKE '%" . $fullname . "%'  GROUP BY x.`id` ASC");
    }else{
            $result = mysqli_query($con, " SELECT x.*, y.`lname`, z.`organisation`, a.`fullname`, b.`bankname` FROM `fin_bank` x,`fin_location` y,`prj_organisation` z, `mstr_emp` a, `fin_bankname` b WHERE x.`nickname`= b.id AND x.`orgname` = z.`id` AND x.`created_by`=a.`id` AND x.`status`='" . $currentstatus . "' AND `organisation` LIKE '%" . $organisation . "%'  AND `branch` LIKE '%" . $branch . "%' AND `accnum` LIKE '%" . $accnum . "%' AND `fullname` LIKE '%" . $fullname . "%'  GROUP BY x.`id` ASC");
            
        }
    $total_results = mysqli_num_rows($result);
    if ($total_results) {
        $i = 1;
        $output .= '<table class="table table-striped table-bordered" id="data_Tbl"><thead><tr class="bg-dark"><th>SL.NO</th><th>Organisation</th><th>Bank Name</th><th>Branch</th><th>Account Number</th><th>Location</th><th>Account Opening Document</th><th>Status</th><th>Created By</th><th>Operations</th></tr></thead><tbody>';
        while ($fetch = mysqli_fetch_object($result)) {
            $organisation = $fetch->organisation;
            $bankname = $fetch->bankname;
            // $bankname = $fetnknm->bankname;
            $branch = $fetch->branch;
            $accnum = $fetch->accnum;
            $location = $fetch->lname;
            $account_doc =$fetch->account_doc;
            $fullname = $fetch->fullname;
            $status = '';
        
            if ($currentstatus == 1) {
                $status = '<button href="#tab-info-1" data-toggle="tab" aria-expanded="true" class="btn btn-success">Approved</button>';
            } else if ($currentstatus == 0) {
                $status = '<button href="#tab-info-2" data-toggle="tab" aria-expanded="true" class="btn btn-warning">Pending</button>';
            } else if ($currentstatus == 3) {
                $status = '<button href="#tab-info-3" data-toggle="tab" aria-expanded="true" class="btn btn-danger">Cancelled</button>';
            } else {
                if ($fetch->status == '1') {
                    $status ='<button href="#tab-info-1" data-toggle="tab" aria-expanded="true" class="btn btn-success">Approved</button>';
                } elseif ($fetch->status == '0') {
                    $status = '<button href="#tab-info-2" data-toggle="tab" aria-expanded="true" class="btn btn-warning">Pending</button>';
                } elseif ($fetch->status == '3') {
                    $status = '<button href="#tab-info-3" data-toggle="tab" aria-expanded="true" class="btn btn-danger">Cancelled</button>';
                } else {
                    $status = 'Status not available';
                }
            }

            $output .= '<tr><td>' . $i . '</td><td>' . $organisation . '</td><td>' . $bankname . '</td><td>' . $branch . '</td><td>' . $accnum . '</td><td>' . $location . '</td><td>' . $account_doc . '</td><td><span href="#tab-info-4" data-toggle="tab" aria-expanded="true">' . $status . '</span></td><td>' . $fullname . '</td><td><a href="viewbankaccount.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a></td>';
            $output .= '</td></tr>';
            $i++;
        }
        $output .= '</tbody></table>';
    } else {
        $output .= '<table class="table table-striped table-bordered"><thead><tr class="bg-dark"><th>SL.NO</th><th>Organisation</th><th>Bank Name</th><th>Branch</th><th>Account Number</th><th>Location</th><th>Account Opening Document</th><th>Status</th><th>Pending Status</th><th>Created By</th></thead><tbody><tr><td colspan="11">No Record found</td></tr></tbody></table>';
    }
    echo $output;
} else {
    echo 5;
}

