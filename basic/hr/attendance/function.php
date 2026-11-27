<?php 
require_once('../../auth.php'); 
require_once('../../config.php'); 
include_once('../../approvalmatrixfunction.php');

function getDtls($con , $scrchfld , $table , $tblcndtion , $srchcndtn)
{
	$sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
	 while ($fetchs = mysqli_fetch_object($sqlqry)) 
	 {
		 $returnfld = $fetchs->$scrchfld;
	 }
	 return $returnfld;
}

function AmountInWords($amount){

   $amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;
   // Check if there is any number after decimal
   $amt_hundred = null;
   $count_length = strlen($num);
   $x = 0;
   $string = array();
   $change_words = array(0 => '', 1 => 'One', 2 => 'Two',
     3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six',
     7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
     10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',
     13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
     16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
     19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
     40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
     70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety');
    $here_digits = array('', 'Hundred','Thousand','Lakh', 'Crore');
    while( $x < $count_length ) {
      $get_divider = ($x == 2) ? 10 : 100;
      $amount = floor($num % $get_divider);
      $num = floor($num / $get_divider);
      $x += $get_divider == 10 ? 1 : 2;
      if ($amount) {
       $add_plural = (($counter = count($string)) && $amount > 9) ? 's' : null;
       $amt_hundred = ($counter == 1 && $string[0]) ? ' and ' : null;
       $string [] = ($amount < 21) ? $change_words[$amount].' '. $here_digits[$counter]. $add_plural.' 
       '.$amt_hundred:$change_words[floor($amount / 10) * 10].' '.$change_words[$amount % 10]. ' 
       '.$here_digits[$counter].$add_plural.' '.$amt_hundred;
        }
   else $string[] = null;
   }
   $implode_to_Rupees = implode('', array_reverse($string));
   $get_paise = ($amount_after_decimal > 0) ? "And " . ($change_words[$amount_after_decimal / 10] . " 
   " . $change_words[$amount_after_decimal % 10]) . ' Paise' : '';
   return ($implode_to_Rupees ? $implode_to_Rupees . 'Rupees ' : '') . $get_paise;
}


//Code Written by sradha.
//It is used to fetch employee's basic details for dynamic assess.
function dynamicAccess($con)
{
    //Fetching data for dynamic access.
$slid = $_SESSION['ERP_SESS_ID'];

               $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");

               $res = mysqli_fetch_object($qry);
               $m_ref = $res->mstr_ref_id;
               if($m_ref == 0){
			
               $ftchmstrdata = mysqli_query($con,"SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND x.id='$slid'");
                                                           
                     
               } else {
          
               $ftchmstrdata = mysqli_query($con,"SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND y.ref_id='$m_ref'");
                                                               
               }
               $afmstrdata =mysqli_fetch_object($ftchmstrdata);
                $mstr_id = $afmstrdata->id;
                $srvc_id = $afmstrdata->srvcid;
                $full_name = $afmstrdata->fullname;
                $dateofj = $afmstrdata->date_of_joining;
                $ttlctc = $afmstrdata->total_ctc;
                $org_id = $afmstrdata->org_nm;
                $loc_id = $afmstrdata->location_id;
                $loc_type = $afmstrdata->loc_type;
                $dept_id = $afmstrdata->department_id;
                $hlevel = $afmstrdata->hierarchy_level;
                $accesstyp = $afmstrdata->access_type;
                $dept_name = $afmstrdata->dept_name;
                $reprtngp = $afmstrdata->reporting_person;
                $org = $afmstrdata->organisation;
                $ftchfrmsrvcsite = mysqli_query($con,"SELECT y.id FROM  hr_employee_service_register y WHERE y.reporting_person='$slid'");
                $mstrdatasite =mysqli_num_rows($ftchfrmsrvcsite);
                 $emp_dtl = array($mstr_id,$srvc_id,$full_name,$dateofj,$ttlctc,$org_id,$loc_id,$loc_type,$dept_id,$hlevel,$accesstyp,$dept_name,$reprtngp, $mstrdatasite,$org);
    
      return $emp_dtl;
  }



//Details fetching for month exist or not.
function monthExist($con,$my_details,$org_id)
              {
                
                  $spexist =  mysqli_query($con,"SELECT COUNT(*) AS num FROM hr_employee_salary_processing WHERE org_nm='$org_id' AND month='$my_details'");
               $spexistrs =  mysqli_fetch_object($spexist);
               $num = $spexistrs->num;
                  return $num;
              }
//Details fetching for OD exist or not.
function odexistornot($con,$emp_id,$pdate,$loc_id)
{
    $fetchoddtl = mysqli_query($con,"SELECT COUNT(*) AS od,intime,outtime FROM hr_outstation_duty WHERE ((date(intime)<='$pdate' AND outtime='0000-00-00 00:00:00') OR ('$pdate' BETWEEN date(intime) AND date(outtime))) AND od_type='Onduty' AND od_status='Approved' AND p_name='$emp_id'");
    $fetchoddtlrw = mysqli_num_rows($fetchoddtl);
    $fetchoddtlrs = mysqli_fetch_object($fetchoddtl);
    $odintimedate = $fetchoddtlrs->intime;
    $odintime = date('H:i:s',strtostring($odintimedate));
    $odouttimedate = $fetchoddtlrs->outtime;
    $odouttime = date('H:i:s',strtostring($odouttimedate));
    $fetchofftime = mysqli_query($con,"SELECT max(id) as id, in_time, out_time FROM `hr_timing` WHERE dated<'$pdate' and office='$loc_id'");
    $fetchofftimes = mysqli_fetch_object($fetchofftime);
    $ointimes = $fetchofftimes->in_time;
    $ointime = date('H:i:s', strtotime($ointimes));
    $oouttimes = $fetchofftimes->out_time;
    $oouttime = date('H:i:s', strtotime($oouttimes));
    if($fetchoddtlrw>0)
    {
        if($odintime<$ointime)
        {
            $lateentry = 0;
        }
        if($odouttime>$oouttime)
        {
            $earlygo = 0;
        }
        
    }
    
    $oddata = array($lateentry,$earlygo,$fetchoddtlrw);
    return $oddata;
}
//Detail fetching to check session id is a reporting persion or not.
function ReportingorNot($con)
{
    //Fetching data for dynamic access.
$mstrid = $_SESSION['ERP_SESS_ID'];
$fetchdatareport = mysqli_query($con,"SELECT COUNT(*) as num FROM hr_employee_service_register WHERE reporting_person='$mstrid'");
$fetchdatareportrs = mysqli_fetch_object($fetchdatareport);
    return $fetchdatareportrs->num;

}

     //Code Written by sradha.

    // manual approval fuction by satya -- start

    function getApprovalManualData($con, $stat, $menuid, $stage_no, $empid, $deptid, $refid='') {
        if ($stat == '0' || $stat == '2') {
           
            $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
            $getapproval = mysqli_fetch_object($approval_sqry);
            $parent_id = $getapproval->id;
            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
            if (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type == 'RA') {
                // PEND WITH START FOR RA
                $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$getapprovaldtls->emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$empid' AND y.`auth_dept`='$deptid'");
                $emplid = [];
                foreach($splrsql as $value) {
                    $emplid[] = $value['auth_emp_id'];
                }
    
                if (in_array(1, $emplid)) {
                    array_push($emplid, 42);
                }
    
                $employeeid = implode(",", $emplid);
                $empdata = explode(',', $employeeid);

                $emparray = getEmpByName($con, $empdata);
                $data = "Pending With " . implode(", ", $emparray);
                // PEND WITH END FOR RA
            } elseif(isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type != 'RA') {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
            } else {
                $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = 0");
                $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                $dtlsparentid = $getapprovaldtls->id;
                $employeeid = [];
                if($getapprovaldtls->emp_type == 'IN'){

                $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                 $emplid = array();

                  while ($row = mysqli_fetch_object($approval_empdtls)) {
                       $emplid[] = $row->emp_id;
                   }
                     $employeeid[] = implode(",", $emplid);
               

                }else{
                 $employeeid[] = getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id='',$subproj_id='',$deptid,$empid);    
                }
               // print_r($employeeid);
                if($getapprovaldtls->emp_type == 'RA' ){

                    if (in_array(1, $employeeid)) {
                        array_push($employeeid, 42);
                    }

                    $employees = implode(",", $employeeid);
                    $empdata = explode(',', $employees);

                    $emparray = getEmpByName($con, $empdata);
                    $data = "Pending With " . implode(", ", $emparray);
                }else{
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                } 
            }
        } else {
            $data = statuswithother($con, 'hr_att_aprvl_history', 'refid', $refid, $stat, 'created_by');
        }
        return $data;
    }
    
    // manual approval fuction by satya -- end

?>