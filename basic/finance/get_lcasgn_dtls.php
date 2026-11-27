<?php require_once('../config.php'); ?>
<?php 
 
/*::Page Nomenclature::

::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcasgnentry.php <self page name>
# About Page: This page is used for lc assign listing addition page.
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-10-01 <page creation date>
# Modification By:  <who recently modified this page>
# Modification Date:  <page modification date>
# Linked Page(s): lcentry.php   <pages name that link with this page>
# Database Tables: fin_lce, fin_lcr, prj_supplier, prj_organisation, fin_bank, mstr_emp <tables name that link with this page>
*/
?>

<?php
if(isset($_POST['lcnumid'])){
  $lcnumid = $_POST['lcnumid'];
  $sql = "SELECT x.*, b.`bnkname`,b.`accnum`,y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` FROM `fin_lce` x,`fin_lcr` a,`prj_supplier` z,`prj_organisation` y,`fin_bank` b,`mstr_emp` c  WHERE x.`lcrreqnum`=a.`id`and x.`id`='$lcnumid' and  x.`partyid`=z.`id` and x.`orgid`=y.`id` and x.`accnoid`=b.`id` and x.`created_by`= c.`id` and x.`status`='1' ORDER BY x.`id` DESC";
  $res = mysqli_query($con, $sql);
  $cnt=mysqli_num_rows($res);
  if($cnt > 0)
  {
    $row = mysqli_fetch_object($res);
    
    $orgnm=$row->organisation;
    $orgid=$row->orgid;
    $bnknm=$row->bnkname;
    $bnkid=$row->issuebank;
    $accnm=$row->accnum;
    $accid=$row->accnoid;
    $dte=$row->issudt;
    $lcsplrnm=$row->supplier_name;
    $lcsplrid=$row->partyid;    
    $amnt=$row->amnt;
    $cday=$row->cday;
  }else{
    $orgid='';
    $orgnm='';
    $bnknm='';
    $bnkid='';
    $accid='';
    $accnm='';
    $dte='';
    $lcsplrid='';
    $lcsplrnm='';
    $amnt='';
    $cday='';
  }
$lceditid = $_POST['lceditid'];
$lcnumid = $_POST['lcnumid'];
$rcrdid = $_POST['rcrdid'];
  if($lcnumid==$lceditid){
    $rslt = mysqli_query($con, "SELECT sum(totalinvcamnt) as myamnt FROM `fin_lcasgn` WHERE lcnumid='$lcnumid' and id<>'$rcrdid'");
  }else{
    $rslt = mysqli_query($con, "SELECT sum(totalinvcamnt) as myamnt FROM `fin_lcasgn` WHERE lcnumid='$lcnumid'");    
  }
  $rw = mysqli_fetch_object($rslt);
  if($rw->myamnt!='')
  {
    $prvslcamnt=$rw->myamnt;
  }else{
    $prvslcamnt=0;
  }
  echo $orgnm."*".$orgid."*".$bnknm."*".$bnkid."*".$accnm."*".$accid."*".$dte."*".$lcsplrnm."*".$lcsplrid."*".$amnt."*".$prvslcamnt."*".$cday;
} ?>