<?php
error_reporting(0);
function getOrderEntryApproverFn($con,$loi_approver,$loa_approver,$ag_approver){
    $loiApprover = explode('|',$loi_approver);
    $loaApprover = explode('|',$loa_approver);
    $agApprover = explode('|',$ag_approver);

    $loiAprvr='';
    for($i=0;$i<count($loiApprover);$i++){
        $qry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$loiApprover[$i]'");
        $rows = mysqli_fetch_object($qry);
        $loiAprvr.=$rows->fullname.'|';
    }
    $loaAprvr='';
    for($i=0;$i<count($loaApprover);$i++){
        $qry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$loaApprover[$i]'");
        $rows = mysqli_fetch_object($qry);
        $loaAprvr.=$rows->fullname.'|';
    }
    $agAprvr='';
    for($i=0;$i<count($agApprover);$i++){
        $qry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$agApprover[$i]'");
        $rows = mysqli_fetch_object($qry);
        $agAprvr.=$rows->fullname.'|';
    }

    $approverName[] = ['loiAprvr'=>$loiAprvr,'loaAprvr'=>$loaAprvr,'agAprvr'=>$agAprvr];

    return $approverName;
};




?>