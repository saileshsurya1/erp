<?php require_once ('../auth.php');
include ("../config.php"); ?>
<?php
$d = cal_days_in_month(CAL_GREGORIAN, $_POST['month'], $_POST['year']);
$whr1 = '';
if (isset($_POST['orgntn']))
{
    $orgntn1 = $_POST['orgntn'];
    if ($orgntn1 != '' && $orgntn1 != 0)
    {
        $whr1 .= " AND z.`org_nm` = $orgntn1 ";
    }
}
if (isset($_POST['loc']))
{
    $loc1 = $_POST['loc'];
    if ($loc1 != '')
    {
        $whr1 .= " AND z.`loc_id` = $loc1 ";
    }
}
$year = $_POST['year'];
$month = $_POST['month'];
$currmont = $year . '-' . $month;

$whr = '';
    if (isset($_POST['orgntn']))
    {
        $orgntn = $_POST['orgntn'];
        if ($orgntn != '' && $orgntn != 0)
        {
            $whr .= " AND `org_nm` = $orgntn ";
        }
    }
    if (isset($_POST['loc']))
    {
        $loc = $_POST['loc'];
        if ($loc != '')
        {
            $whr .= " AND `location_id` = $loc ";
        }
    }

    if ($year != '' && $month != '')
    {
        $last_date = $year . '-' . $month . '-' . $d . ' 00:00:00';
    }
    if (isset($_POST['emp']))
    {
        $emp = $_POST['emp'];
        if ($emp != '')
        {
            //$whr.=" AND `emp_name` LIKE '%$emp%' ";
            
        }
    }
if ($_POST['totamt'] == 'epf')
{
    $result8 = mysqli_query($con, "SELECT SUM(x.`epf`) as paid  FROM  `hr_employee_salary_report` x, `hr_employee_salary_processing` z WHERE x.`unique_id` = z.`id` AND z.`status`='1' AND z.`month`= '$currmont' $whr1 GROUP BY x.`unique_id`");
    $count2 = mysqli_num_rows($result8);

    if ($count2 > 0)
    {
        $rs8 = mysqli_fetch_object($result8);
        $paid = $rs8->paid;
    }
    else
    {
        $paid = 0;
    }

    

    $sql_fetchm = mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE (`addnl_lst_wrking_dt`='0000-00-00' OR `addnl_lst_wrking_dt`>'$last_date') AND `date_of_joining`< '$last_date' $whr");

    $all_epf = 0;

    while ($fetchm = mysqli_fetch_object($sql_fetchm))
    {
        if ($fetchm->ref_id == 0)
        {
            $emp_id = $fetchm->emp_name;
        }
        else
        {
            $query6 = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `mstr_ref_id` = '$fetchm->ref_id'");
            $exp6 = mysqli_fetch_object($query6);
            $emp_id = $exp6->id;
        }

        $grdp = mysqli_query($con, "SELECT `grade_name` FROM `hr_mstr_grade` WHERE `id`='$fetchm->grade'");
        $ftpgrd = mysqli_fetch_object($grdp);
        $grd = $ftpgrd->grade_name;
        $query7 = mysqli_query($con, "SELECT x.`pd` FROM `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE y.`m_actn`='1' AND y.`hamd_req_id` = x.`unique_id` AND x.`pyear` = '$year' AND x.`pmonth` = '$month' AND x.`mstr_id` = '$emp_id'");
        $count1 = mysqli_num_rows($query7);
        if ($count1 > 0)
        {
            $exp7 = mysqli_fetch_object($query7);
            $working_days = $exp7->pd;
        }
        else
        {
            $working_days = 0;
        }
        $query = mysqli_query($con, "SELECT * FROM `hr_mstr_sal_component_copy` WHERE `status`='1' AND `grade` = '$grd' AND `created_on` < '$last_date' ORDER BY `id` DESC");
        $exp = mysqli_fetch_object($query);
        $basic = $exp->basic;

        if (isset($fetchm->consolidated_or_not) && ($fetchm->consolidated_or_not == 'No' || $fetchm->consolidated_or_not == 'n/a'))
        {
            $query1 = mysqli_query($con, "SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `subtype` = 20 AND `created_on` < '$last_date' ORDER BY `id` DESC");
            $exp1 = mysqli_fetch_object($query1);
            $epf_rate = $exp1->value;
            $epf = $basic * $epf_rate / 100;
        }
        else
        {
            $epf = 0;
        }
        if (!$epf == 0)
        {
            $epf = $epf / $d * $working_days;
            $all_epf += $epf;
        }
    }
    $pend_amt = $all_epf - $paid;
    
    

}
else if($_POST['totamt'] == 'esi'){   
$result8 = mysqli_query($con, "SELECT SUM(x.`esi_emye`) as esi_emye_amt, SUM(x.`esi_empr`) as esi_empr_amt FROM  `hr_employee_salary_report` x, `hr_employee_salary_processing` z WHERE x.`unique_id` = z.`id` AND z.`status`='1' AND z.`month`= '$currmont' $whr1 GROUP BY x.`unique_id`");
    $count2 = mysqli_num_rows($result8);

    if ($count2 > 0)
    {
        $rs8 = mysqli_fetch_object($result8);
        $paid_esi_emye = $rs8->esi_emye_amt;
        $paid_esi_empr = $rs8->esi_empr_amt;
        $paid = $paid_esi_emye + $paid_esi_empr;
    }
    else
    {
        $paid = 0;
    }
    $sql_fetchm = mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE (`addnl_lst_wrking_dt`='0000-00-00' OR `addnl_lst_wrking_dt`>'$last_date') AND `date_of_joining`< '$last_date' $whr");
    $all_esi_emye = 0;
    $all_esi_empr = 0;
    while ($fetchm = mysqli_fetch_object($sql_fetchm))
    {
        if ($fetchm->ref_id == 0)
        {
            $emp_id = $fetchm->emp_name;
        }
        else
        {
            $query6 = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `mstr_ref_id` = '$fetchm->ref_id'");
            $exp6 = mysqli_fetch_object($query6);
            $emp_id = $exp6->id;
        }
        $grdp = mysqli_query($con, "SELECT `grade_name` FROM `hr_mstr_grade` WHERE `id`='$fetchm->grade'");
        $ftpgrd = mysqli_fetch_object($grdp);
        $grd = $ftpgrd->grade_name;
        $query7 = mysqli_query($con, "SELECT x.`pd` FROM `hr_attendance_monthly_details` x, `hr_attendance_appr_details` y WHERE y.`m_actn`='1' AND y.`hamd_req_id` = x.`unique_id` AND x.`pyear` = '$year' AND x.`pmonth` = '$month' AND x.`mstr_id` = '$emp_id'");
        $count1 = mysqli_num_rows($query7);
        if ($count1 > 0)
        {
            $exp7 = mysqli_fetch_object($query7);
            $working_days = $exp7->pd;
        }
        else
        {
            $working_days = 0;
        }
        $query = mysqli_query($con, "SELECT * FROM `hr_mstr_sal_component_copy` WHERE `status`='1' AND `grade` = '$grd' AND `created_on` < '$last_date' ORDER BY `id` DESC");
        $exp = mysqli_fetch_object($query);
        $basic = $exp->basic;
        $ctc = $fetchm->total_ctc;
        $ctc_pay = $ctc / $d * $working_days;
        if (isset($fetchm->consolidated_or_not) && ($fetchm->consolidated_or_not == 'No' || $fetchm->consolidated_or_not == 'n/a'))
        {
            $query1 = mysqli_query($con, "SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'EPF EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
            $exp1 = mysqli_fetch_object($query1);
            $epf_rate = $exp1->value;
            $epf = $basic * $epf_rate / 100;
            $query2 = mysqli_query($con, "SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYER' AND `created_on` < '$last_date' ORDER BY `id` DESC");
            $exp2 = mysqli_fetch_object($query2);
            $esi_rate = $exp2->value;
            $gross = ($ctc - $epf) * 100 / (100 + $esi_rate);
            $query3 = mysqli_query($con, "SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI APPLICABLE UPTO' AND `created_on` < '$last_date' ORDER BY `id` DESC");
            $exp3 = mysqli_fetch_object($query3);
            $esi_upto = $exp3->value;
            if ($gross > $esi_upto)
            {
                $total_gross = $ctc - $epf;

                $esi_emye = 0;
                $esi_empr = 0;
            }
            else
            {
                $total_gross = $gross;
                $query4 = mysqli_query($con, "SELECT * FROM `hr_mstr_statutory_copy` WHERE `status`='1' AND `segment` = 'ESI EMPLOYEE' AND `created_on` < '$last_date' ORDER BY `id` DESC");
                $exp4 = mysqli_fetch_object($query4);
                $esi_emye = $total_gross * $exp4->value / 100;
                $esi_empr = $gross * $esi_rate / 100;
            }
        }
        else
        {
            $esi_emye = 0;
            $esi_empr = 0;
        }

        if (!$esi_emye == 0)
        {

            $esi_emye1 = $esi_emye / $d * $working_days;
            $esi_empr1 = $esi_empr / $d * $working_days;
            $esi1 = $esi_emye1 + $esi_empr1;
            $all_esi += $esi1;
        }
    }
    $pend_amt = $all_esi - $paid;    
}
$paid = number_format($paid, 2);
$pend_amt = number_format($pend_amt, 2);
$array = array($paid,$pend_amt);
echo json_encode($array);
?>
