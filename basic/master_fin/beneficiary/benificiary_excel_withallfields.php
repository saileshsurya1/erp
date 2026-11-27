<?php 
	require_once('../../auth.php'); 
	require_once('../../config.php');
	include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
	$action = $_REQUEST['action'];
?>
<?php
//== beneficiary account list filter
if($action == "beneficiary_accunt_list"){
	$filename="Beneficiary_Account_ListAll".date("Y-m-d").".csv";
	$file = fopen($filename,"w");

	$subtyp_id = $_POST['subtyp_id'];
  $benificry_id = $_POST['benificry_id'];
  $accunt_type = $_POST['accunt_type'];
  $bnk_nm = $_POST['bnk_nm'];
  $branch_nm = $_POST['branch_nm'];
  $menuid = $_POST['menuid'];
  
  $where_con = '';
  //===
  $maintable = "fin_beneficiary_accuntdtls";
  $histrytable = "fin_beneficiary_accunt_apvl";
  $mainstatus = "apvl_status"; //= main table
  $mainstage = "stage_no"; //= main table
  $maincreated_by = "created_by";
  //===
  if($subtyp_id =='' || $subtyp_id =='NULL'){
      $where_con .= "";
  }else{
      $where_con .= " AND x.subtype='".$subtyp_id."'";
  }
  if($benificry_id =='' || $benificry_id =='NULL'){
      $where_con .= "";
  }else{
      $where_con .= " AND x.beneficiary_nm='".$benificry_id."'";
  }
  if($accunt_type =='' || $accunt_type =='NULL'){
      $where_con .= "";
  }else{
      $where_con .= " AND x.accunt_type='".$accunt_type."'";
  }

  if($bnk_nm =='' || $bnk_nm =='NULL'){
      $where_con .= "";
  }else{
      $where_con .= " AND x.banknm='".$bnk_nm."'";
  }
  if($branch_nm =='' || $branch_nm =='NULL'){
      $where_con .= "";
  }else{
      $where_con .= " AND x.branchnam='".$branch_nm."'";
  }
  
  $column_header = array("Sl.No.","Beneficiary Name","SubType","Account Type","Account Number","Bank Name","IFSC/SWIFT Code","Branch Name","From","Raised By","Message/Remarks","Status","Pending With");
  fputcsv($file,$column_header);

  $i = 1;
  $result = mysqli_query($con, "SELECT x.*, y.subtypenm, z.`fullname` FROM `fin_beneficiary_accuntdtls` x
    LEFT JOIN `fin_grouping_subtype` y ON x.subtype=y.id
    LEFT JOIN `mstr_emp` z ON x.created_by=z.id
    WHERE x.entry_stats='1' ".$where_con." ORDER BY x.id DESC");

  while($ftch_dtls = $result->fetch_object()){
    $id = $ftch_dtls->id; 
    $subtype = $ftch_dtls->subtype; 
    $beneficiary_nmid = $ftch_dtls->beneficiary_nm;
    $subtype_name = $ftch_dtls->subtypenm;
    $account_type = $ftch_dtls->accunt_type;
    $account_no = $ftch_dtls->account_no;
    $banknm = $ftch_dtls->banknm;
    $branchnam = $ftch_dtls->branchnam;
    $apvl_status = $ftch_dtls->apvl_status;
    $stage_no = $ftch_dtls->stage_no;
    $created_by = $ftch_dtls->created_by;
    $creation_on = $ftch_dtls->creation_on;
    $reqmsg = $ftch_dtls->reqmsg;
    $raised_by = $ftch_dtls->fullname;
    $bnkdtls_attch = $ftch_dtls->bnkdtls_attch;
    $bhimscrnshot_attch = $ftch_dtls->bhimscrnshot_attch;
    $deptid = getdeptid($con, $created_by);

    //== Benificiary name
    $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");
    $res = $sql->fetch_object();
    $lnkwith=$res->lnkwith;
    $col_nm=$res->col_nm;

    $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
    $fthbnficiary = $gtbnficiary->fetch_object();
    $benificiary_name = $fthbnficiary->$col_nm;

    //==IFSC/Swift Code
    if($ftch_dtls->accunt_type == 'Domestic')$code = $ftch_dtls->domtic_ifsc;
    if($ftch_dtls->accunt_type == 'International')$code =$ftch_dtls->swift_code;
    
    //=pending with======
    $history_fornid = 'benficary_acunt_id'; //= history table foran id
    $histry_apvlid = 'aprvl_id'; //= history table
    $histry_act_status = 'act_status'; //= history table
    $histry_remrk = "remarks"; //history table 

    //= status
    if($apvl_status == '0'){
      $stat = 'Request Raised';
      $color = 'color:Orange';
    }else{
      $stat =  getstatus($con,$histrytable,$history_fornid,$id,$histry_remrk,$histry_act_status);
      $color = 'color:blue';
    }
    //- status with
    if ($apvl_status == 0 || $apvl_status == 2) {
      $data_with =  payliststatuswith($con, $menuid, $stage_no, $apvl_status, '', '', $deptid, '', $created_by);
    } else {
      $data_with = statuswithother($con, $histrytable, $history_fornid, $id, $apvl_status, $histry_apvlid);
    }
    //-bank details 
    $bank_details = '<img src="images/bnkdtls_attch/'.$bnkdtls_attch.'" class="rounded mx-auto d-block" height="220" width="220">';
    //-bhim image
    $bhim_details ='<img src="images/bhimscreenshot_attch/'.$bhimscrnshot_attch.'" class="rounded mx-auto d-block" height="220" width="220">';
    //-From where 
    $from_where = $ftch_dtls->from_where;
    if($from_where == '1'){
        $from_where_data = 'Operator';
    }else if($from_where == '2'){
        $from_where_data = 'Supplier';
    }else if($from_where == '4'){
        $from_where_data = 'Vendor';
    }else if($from_where == '5'){
        $from_where_data = 'Transporter';
    }else if($from_where == '6'){
        $from_where_data = 'Other';
    }else if($from_where == '7'){
        $from_where_data = 'Customer';
    }else{
        $from_where_data = '';
    }
    
    $Data = array($i,$benificiary_name,$subtype_name,$account_type,$account_no,$banknm,$code,$branchnam,$from_where_data,$raised_by,$reqmsg,$stat,$data_with);
    fputcsv($file,$Data);

    $i++;
  }

  //=after loop close
  fclose($file);

  header("Content-Description: File Transfer");
  header("Content-Disposition: attachment; filename=" . $filename);
  header("Content-Type: application/csv");
  header("Content-Type: text/html");

  readfile($filename);
  unlink($filename);
  exit();

}

//== beneficiary list filter all column 
if($action == "benificiary_listdtls"){
  $filename="Beneficiary_ListAll".date("Y-m-d").".csv";
  $file = fopen($filename,"w");

  $subtyp_id = $_GET['subtyp_id'];
  $benificry_id = $_GET['benificry_id'];
  $accunt_type = $_GET['accunt_type'];
  $bnk_nm = $_GET['bnk_nm'];
  $branch_nm = $_GET['branch_nm'];
  $accountno_or_code = $_GET['accountno_or_code'];
  $menuid = $_GET['menuid'];
  
  $where_con = '';
  //===
  $maintable = "fin_beneficiary_accuntdtls";
  $histrytable = "fin_beneficiary_accunt_apvl";
  $mainstatus = "apvl_status"; //= main table
  $mainstage = "stage_no"; //= main table
  $maincreated_by = "created_by";
  //===
  if($subtyp_id =='' || $subtyp_id =='NULL'){
    $where_con .= "";
  }else{
    $where_con .= " AND x.subtype='".$subtyp_id."'";
  }
  if($benificry_id =='' || $benificry_id =='NULL'){
    $where_con .= "";
  }else{
    $where_con .= " AND x.beneficiary_nm='".$benificry_id."'";
  }
  if($accunt_type =='' || $accunt_type =='NULL'){
    $where_con .= "";
  }else{
    $where_con .= " AND x.accunt_type='".$accunt_type."'";
  }

  if($bnk_nm =='' || $bnk_nm =='NULL'){
    $where_con .= "";
  }else{
    $where_con .= " AND x.banknm='".$bnk_nm."'";
  }
  if($branch_nm =='' || $branch_nm =='NULL'){
    $where_con .= "";
  }else{
    $where_con .= " AND x.branchnam='".$branch_nm."'";
  }
  if($accountno_or_code =='' || $accountno_or_code =='NULL'){
    $where_con .= "";
  }else{
    $where_con .= " AND (x.`account_no` LIKE '%" .$accountno_or_code."%' OR x.`domtic_ifsc` LIKE '%".$accountno_or_code."%' OR x.`swift_code` LIKE '%".$accountno_or_code."%')";
  }
  
  $column_header = array("Sl.No.","Beneficiary Name","SubType","Account Type","Account Number","Bank Name","IFSC/SWIFT Code","Branch Name","Raised By","Message/Remarks","Status");
  fputcsv($file,$column_header);

  $i = 1;
  $result = mysqli_query($con, "SELECT x.*, y.subtypenm, z.`fullname` FROM `fin_beneficiary_accuntdtls` x
    LEFT JOIN `fin_grouping_subtype` y ON x.subtype=y.id
    LEFT JOIN `mstr_emp` z ON x.created_by=z.id
    WHERE x.entry_stats='1' AND x.`apvl_status`='1' ".$where_con." ORDER BY x.id DESC");

  while($ftch_dtls = $result->fetch_object()){
    $id = $ftch_dtls->id; 
    $subtype = $ftch_dtls->subtype; 
    $beneficiary_nmid = $ftch_dtls->beneficiary_nm;
    $subtype_name = $ftch_dtls->subtypenm;
    $account_type = $ftch_dtls->accunt_type;
    $account_no = $ftch_dtls->account_no;
    $banknm = $ftch_dtls->banknm;
    $branchnam = $ftch_dtls->branchnam;
    $apvl_status = $ftch_dtls->apvl_status;
    $stage_no = $ftch_dtls->stage_no;
    $created_by = $ftch_dtls->created_by;
    $creation_on = $ftch_dtls->creation_on;
    $reqmsg = $ftch_dtls->reqmsg;
    $raised_by = $ftch_dtls->fullname;
    $deptid = getdeptid($con, $created_by);

    //== Benificiary name
    $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");
    $res = $sql->fetch_object();
    $lnkwith=$res->lnkwith;
    $col_nm=$res->col_nm;

    $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
    $fthbnficiary = $gtbnficiary->fetch_object();
    $benificiary_name = $fthbnficiary->$col_nm;

    //==IFSC/Swift Code
    if($ftch_dtls->accunt_type == 'Domestic')$code = $ftch_dtls->domtic_ifsc;
    if($ftch_dtls->accunt_type == 'International')$code =$ftch_dtls->swift_code;
    
    //=pending with======
    $history_fornid = 'benficary_acunt_id'; //= history table foran id
    $histry_apvlid = 'aprvl_id'; //= history table
    $histry_act_status = 'act_status'; //= history table
    $histry_remrk = "remarks"; //history table 

    //= status with account  
    $status = $ftch_dtls->status;
    $primry_ac_stus = $ftch_dtls->primry_ac_stus;
    if($status=='0')$stat= "Inactive";
    if($status=='1')$stat= "Active";

    if($primry_ac_stus == '1' && $status=='1')$primry_acunt ="- Primary Account"; 
    $status_withaccount = $stat.''.$primry_acunt;


    $Data = array($i,$benificiary_name,$subtype_name,$account_type,$account_no,$banknm,$code,$branchnam,$raised_by,$reqmsg,$status_withaccount);
    fputcsv($file,$Data);

    $i++;
  }

  //=after loop close
  fclose($file);

  header("Content-Description: File Transfer");
  header("Content-Disposition: attachment; filename=" . $filename);
  header("Content-Type: application/csv");
  header("Content-Type: text/html");

  readfile($filename);
  unlink($filename);
  exit();

}
?>





