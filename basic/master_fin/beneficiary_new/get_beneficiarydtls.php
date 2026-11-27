<?php 
  require_once('../../config.php');
  $action = $_REQUEST['action']; 
?>

<?php

  if(isset($_POST['sbtypid'])) {

    $subtype = $_POST['sbtypid'];
    $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");

    $res = mysqli_fetch_object($sql);
    $lnkwith=$res->lnkwith;
    $col_nm=$res->col_nm;
?>
    <option value=''>-- Select Beneficiary --</option>
<?php
    if($col_nm != '') {
      $qury=mysqli_query($con,"SELECT `id`, $col_nm FROM $lnkwith");
      while($row = mysqli_fetch_object($qury)){
        echo "<option value='".$row->id."'>".$row->$col_nm."</option>";
      }
    }
    else {
      echo "<option value='0'>NA</option>";
    }
  }
?>
<?php
//= for filter beneficiary list 
if($action =="beneficiary_filter"){
  $subtyp_id = $_POST['subtyp_id'];
  $qry1 = "SELECT x.`subtype`,x.`beneficiary_nm` FROM `fin_beneficiary_accuntdtls` x LEFT JOIN `fin_grouping_subtype` y ON x.`subtype`= y.`id` WHERE x.`subtype`='$subtyp_id' GROUP BY x.`beneficiary_nm`";
  $srch_ben=mysqli_query($con,$qry1);
  echo '<option value="">--Select Beneficiary--</option>';
  while ($beni = mysqli_fetch_object($srch_ben)) {
    $subtype=$beni->subtype;
    $beneficiary_nmid = $beni->beneficiary_nm;
    $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");
    $res = mysqli_fetch_object($sql);
    $lnkwith=$res->lnkwith;
    $col_nm=$res->col_nm;
    $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
    $fthbnficiary = mysqli_fetch_object($gtbnficiary);
    //$selected = ( $prj->yid==$_GET['prj_id'] ? ' selected' : '' );
    echo '<option value="'. $fthbnficiary->id.'">'. $fthbnficiary->$col_nm.'</option>';
  }
}
?>
<?php
//= for Approval filter beneficiary list 
if($action =="beneficiary_apvlfilter"){
  $subtyp_id = $_POST['subtyp_id'];
  $qry1 = "SELECT x.`subtype`,x.`beneficiary_nm` FROM `fin_beneficiary_accuntdtls` x LEFT JOIN `fin_grouping_subtype` y ON x.`subtype`= y.`id` WHERE x.`subtype`='$subtyp_id' AND x.apvl_status='1' GROUP BY x.`beneficiary_nm`";
  $srch_ben=mysqli_query($con,$qry1);
  echo '<option value="">--Select Beneficiary--</option>';
  while ($beni = mysqli_fetch_object($srch_ben)) {
    $subtype=$beni->subtype;
    $beneficiary_nmid = $beni->beneficiary_nm;
    $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$subtype'");
    $res = mysqli_fetch_object($sql);
    $lnkwith=$res->lnkwith;
    $col_nm=$res->col_nm;
    $gtbnficiary = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$beneficiary_nmid'");
    $fthbnficiary = mysqli_fetch_object($gtbnficiary);
    //$selected = ( $prj->yid==$_GET['prj_id'] ? ' selected' : '' );
    echo '<option value="'. $fthbnficiary->id.'">'. $fthbnficiary->$col_nm.'</option>';
  }
}
if ($action === 'account_filter') {
    $subtyp_id = (int)($_POST['subtyp_id'] ?? 0);
    if ($subtyp_id <= 0) { echo "<option value=''>Select Account Number</option>"; exit; }

    $q = mysqli_query($con,
        "SELECT DISTINCT account_no
         FROM fin_beneficiary_accuntdtls
         WHERE entry_stats='1'
           AND subtype = '$subtyp_id'
           AND account_no <> ''
         ORDER BY account_no");

    echo "<option value=''>Select Account Number</option>";
    while ($r = mysqli_fetch_object($q)) {
        $v = htmlspecialchars($r->account_no, ENT_QUOTES, 'UTF-8');
        echo "<option value='$v'>$v</option>";
    }
    exit;
}
?>





