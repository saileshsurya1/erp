<?php require_once('../config.php'); ?>

<!-- 
    ::Page Nomenclature::

    # Module Name: HR
    # Page Name: resignation_corn_job.php
    # About Page: This page is used for update resignation status on last working date.

    # Creation By: Sradha Suman Behera
    # Creation Date: 2021-09-12 

    # Modification By: Sradha Suman Behera
    # Modification Date: 2021-09-13,2022-08-24

    # Linked Page(s): corn_job page
    # Database Tables: fin_fnf
-->
<?php
    $current_date   = date('Y-m-d');
    $pdate          = date('Y-m-d',strtotime("-1 days"));
    $sql            = mysqli_query($con,"SELECT x.`id`,x.`emp`, x.`lastdt`, x.`extnsn_date` FROM `fin_fnf` x, `hr_fin_fnf_appr` y WHERE x.id=y.fin_fnf_id AND x.closing_status = '1' AND y.appr_status='1'");
    //echo"SELECT x.`id`,x.`emp`, x.`lastdt`, x.`extnsn_date` FROM `fin_fnf` x, `hr_fin_fnf_appr` y WHERE x.id=y.fin_fnf_id AND x.closing_status = '1' AND y.appr_status='1'";
    while($sql_ftch = mysqli_fetch_object($sql)) {
        $id         = $sql_ftch->id;
        $mstr_id    = $sql_ftch->emp;
        //echo"<pre>";print_r($id);
        if($sql_ftch->extnsn_date != '0000-00-00') {
            echo"UPDATE fin_fnf x JOIN mstr_emp y ON x.emp=y.id SET x.closing_status = '0', y.status='0' WHERE x.emp='$mstr_id' AND x.id = '$id' AND x.extnsn_date = '$pdate'";
            $sql1 = mysqli_query($con, "UPDATE fin_fnf x JOIN mstr_emp y ON x.emp=y.id SET x.closing_status = '0', y.status='0' WHERE x.emp='$mstr_id' AND x.id = '$id' AND x.extnsn_date = '$pdate'");
        } else {
            $sql1 = mysqli_query($con, "UPDATE fin_fnf x JOIN  mstr_emp y ON x.emp=y.id SET x.closing_status = '0', y.status='0' WHERE x.emp='$mstr_id' AND x.id = '$id' AND x.lastdt = '$pdate'");
        }
        //Update last working day in service register....
        if($sql1) {
            $empdtl = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$mstr_id'");
            $res = mysqli_fetch_object($empdtl);
            $m_ref = $res->mstr_ref_id;
            if($m_ref == 0) {
                $ftchempdtl = mysqli_query($con,"UPDATE hr_employee_service_register SET addnl_lst_wrking_dt='$pdate' WHERE emp_name='$mstr_id'");       
            } else {
                $ftchempdtl = mysqli_query($con,"UPDATE hr_employee_service_register SET addnl_lst_wrking_dt='$pdate' WHERE ref_id='$m_ref'");                                                               
            }
        }
    }
 ?>
