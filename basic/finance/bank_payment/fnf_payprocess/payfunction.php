<?php 
  require_once('../../../auth.php'); 
  require_once('../../../config.php'); 

  function getDtls($con , $scrchfld , $table , $tblcndtion , $srchcndtn)
  {
  	$sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
  	 while ($fetchs = mysqli_fetch_object($sqlqry)) 
  	 {
  		 $returnfld = $fetchs->$scrchfld;
  	 }
  	 return $returnfld;
  }
  function getdateformat($con)
{ // get currency form dynamic table

    $getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");

    $getdate = mysqli_fetch_assoc($getdateformatdetails);

    return $getdate['value'];
}

  function gettablecount($con ,$table,$cond,$requestfor) // get total count of record
  {
    $sqlqry = mysqli_query($con,"select COUNT(*) as total from ".$table." where request_for = '".$requestfor."' AND ".$cond) or die(mysqli_error($con));
    $countde = mysqli_fetch_assoc($sqlqry);
    return $countde['total'];
  }
    function getexpensetablecount($con ,$table,$cond) // get total count of record
  {
    $sqlqry = mysqli_query($con,"select COUNT(*) as total from ".$table." where ".$cond) or die(mysqli_error($con));
    $countde = mysqli_fetch_assoc($sqlqry);
    return $countde['total'];
  }

   function getalltablecount($con ,$table,$cond) // get total count of record
  {
    $sqlqry = mysqli_query($con,"select COUNT(*) as total from ".$table." where ".$cond) or die(mysqli_error($con));
    $countde = mysqli_fetch_assoc($sqlqry);
    return $countde['total'];
  }
  
  function getrenttablecount($con) // get total count of record
  {
    $sqlquery = mysqli_query($con, "SELECT COUNT(a.id) as countid FROM fin_payment_request_rent_details a LEFT JOIN fin_all_pay_request s ON (s.pay_request_id = a.payreq_id) WHERE s.payreq_status ='1' AND a.payment_status='0' ");
    $result = mysqli_fetch_object($sqlquery);
    $countid = $result->countid; 
    return $countid;
  }
  function getrenttableappcount($con) // get total count of record
  {
    $sqlquery = mysqli_query($con, "SELECT COUNT(a.id) as countid FROM fin_payment_request_rent_details a LEFT JOIN fin_all_pay_request s ON (s.pay_request_id = a.payreq_id) WHERE s.payreq_status ='1' AND a.payment_status='2' ");
    $result = mysqli_fetch_object($sqlquery);
    $countid = $result->countid; 
    return $countid;
  }
  function gethrtablecount($con) // get total count of record hr section
  { 
    $year = date('Y');
    $month = date('m', strtotime('last month'));
    $currmont = $year.'-'.$month;
    $hrquery = mysqli_query($con, "SELECT COUNT(a.id) as hrcountid FROM `hr_employee_salary_processing` a WHERE  a.month = '".$currmont."' AND a.`status` = '1' AND a.`f_appr` = '3' ORDER BY `id` DESC");
    $hrresult = mysqli_fetch_object($hrquery);
    $hrcountid = $hrresult->hrcountid; 
    return $hrcountid;
  }
  function gethrtableappcount($con) // get total approval count of record
  {
    $sqlquery = mysqli_query($con, "SELECT COUNT(a.id) as countid FROM hr_employee_salary_report a WHERE  a.payment_status='2' ");
    $result = mysqli_fetch_object($sqlquery);
    $countid = $result->countid; 
    return $countid;
  }

  function getbeneficiarydeatils($con,$table,$feildname,$condid,$rowid){// get beneficiary details 
    $beneficiarydetails = mysqli_query($con, "SELECT $feildname as beneficiary FROM $table WHERE condid ='".$rowid."'");
    $fthsplr = mysqli_fetch_assoc($beneficiarydetails);
    return $fthsplr['beneficiary'];

  }

  function getcurrency($con,$table,$feildname,$condid,$rowid){ // get currency form dynamic table
    $getcurrencydetails = mysqli_query($con, "SELECT ".$feildname." as value FROM ".$table." WHERE ".$condid."='".$rowid."'");
    $getcurrency = mysqli_fetch_assoc($getcurrencydetails);
    if($getcurrency['value'] == '' || $getcurrency['value'] == 'INR'){
      $currency =  'Rs';
    }else if($getcurrency['value'] == 'USD'){
      $currency =  '$';
    }else if($getcurrency['value'] == 'EURO'){
      $currency = '€';
    }else if($getcurrency['value'] == 'GBP'){
      $currency = '£';
    }else if($getcurrency['value'] == 'CNY'){
      $currency = '¥';
    }
    return $currency;
  }
  // get beneficiary details based on sub typ
  function getbenedetails($con,$beneid,$tablename){
    $subtypedetails = getDtls($con, 'id', 'fin_grouping_subtype', 'lnkwith', $tablename);
    $subtypeids = [];
    while ($fetchddd = mysqli_fetch_object($subtypedetails)) {
            $subtypeids[] = $fetchddd->id;
    }
    $subtypes = implode(',', $subtypeids);
    $beneficiarydetails = mysqli_query($con, "SELECT x.`account_no`,x.`beneficiary_nm`,x.`banknm`,x.`branchnam`,x.`accunt_type`,x.`domtic_ifsc`,x.`subtype`,x.`benecode`
                    FROM `fin_beneficiary_accuntdtls` x 
                    WHERE x.`subtype` IN ($subtypes) 
                    AND `beneficiary_nm` = '" . $beneid . "' 
                    AND x.`primry_ac_stus` = '1' 
                    AND x.`apvl_status` = '1'");
    $beneficiarydtls = mysqli_fetch_object($beneficiarydetails);
    return $beneficiarydtls;
  }
  // get beneficiary name 
  function getbenename($beneficiary_nm,$subtype){
    if($benedeatils->beneficiary_nm !=''){
        $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='".$benedeatils->subtype."'");
        $res = $sql->fetch_object();
        $lnkwith=$res->lnkwith;
        $col_nm=$res->col_nm;

        $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='".$benedeatils->beneficiary_nm."'");
        $fthbnficiary = $gtbnficiary->fetch_object();
        $benificiary_name = $fthbnficiary->$col_nm;
    }else{
        $benificiary_name = 'Not Available';
    }
    return $benificiary_name;
  }
  // ---------- Cache subtype IDs once ----------
function getSubtypeIds($con, $lnkwith) {
    static $cache = [];
    if (!isset($cache[$lnkwith])) {
        $ids = [];
        $res = mysqli_query($con, "SELECT id FROM fin_grouping_subtype WHERE lnkwith = '$lnkwith'");
        while ($r = mysqli_fetch_object($res)) {
            $ids[] = $r->id;
        }
        $cache[$lnkwith] = implode(',', $ids) ?: "''";
    }
    return $cache[$lnkwith];
}
// beneficiary details===============
function getBeneficiaryDetails($con, $beneficiaryId, $lnkwith) {
    $subtypes = getSubtypeIds($con, $lnkwith);
    $beneficiaryId = mysqli_real_escape_string($con, $beneficiaryId);

    $q = mysqli_query($con, "
        SELECT account_no, beneficiary_nm, banknm, branchnam, domtic_ifsc, subtype,accunt_type,swift_code,benecode FROM fin_beneficiary_accuntdtls WHERE subtype IN ($subtypes) AND beneficiary_nm = '$beneficiaryId' AND primry_ac_stus = '1' AND apvl_status = '1' LIMIT 1
    ");
    return mysqli_fetch_object($q);
}
// get beneficiary name =================
function getBeneficiaryName($con, $benedeatils) {
    if (!$benedeatils || empty($benedeatils->beneficiary_nm)) {
        return "Not Available";
    }
    $sql = mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id='".$benedeatils->subtype."' LIMIT 1");
    if ($res = mysqli_fetch_object($sql)) {
        $gtbnficiary = mysqli_query($con, "SELECT {$res->col_nm} as name FROM {$res->lnkwith} WHERE id='".$benedeatils->beneficiary_nm."' LIMIT 1");
        if ($fth = mysqli_fetch_object($gtbnficiary)) {
            return $fth->name;
        }
    }
    return "Not Available";
}
?>