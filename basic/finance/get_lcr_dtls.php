<?php require_once('../config.php'); ?>
<?php  
/*::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: get_lcr_dtls.php <self page name>
# About Page: This page is used to get lcr details for lc entry ajax page.
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-09-08 <page creation date>
# Modification By:  <who recently modified this page>
# Modification Date:  <page modification date>
# Linked Page(s): lcentry.php,   <pages name that link with this page>
# Database Tables: fin_lcr , prj_organisation , prj_supplier , fin_bank <tables name that link with this page>
*/
?>

<?php
if(isset($_POST['reqnumber'])) {
  $nm = $_POST['reqnumber'];
  $sql = "SELECT x.`id`,x.`org` , x.`party` , y.`organisation`, z.`supplier_name` FROM `fin_lcr` x,`prj_organisation` y,`prj_supplier` z WHERE x.`org`=y.`id` AND x.`party`=z.`id` AND x.`status`='1' AND x.`id`='$nm'";
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0)
  {
    $row = mysqli_fetch_object($res);
    $orgid=$row->org;
    $orgnm=$row->organisation;
    $paryid=$row->party;
    $partynm=$row->supplier_name;
    $deptmntqry=mysqli_query($con,"SELECT DISTINCT x.`bnk`, z.`bnkname` FROM `fin_lclimit` x,`fin_bank` z WHERE x.`bnk`=z.`id` and x.`status`='1' AND z.`orgname`='$orgid' and z.`status`='1' ORDER BY x.`id` DESC");   //SELECT * FROM `fin_bank` WHERE status='1' AND orgname='$orgid'
    $deptcnt=mysqli_num_rows($deptmntqry);
    if($deptcnt>0)
    {
      $isuebnk="<option value=''>--Select Bank--</option>";
      while($data=mysqli_fetch_object($deptmntqry))
      {
        $isuebnk.="<option value='".$data->bnk."'>".$data->bnkname."</option>";
      }
    }else{
      $isuebnk="<option value=''>No Records Found</option>";
    }
  }else{
    $orgid='';
    $orgnm="NA";
    $paryid='';
    $partynm="NA";
    $isuebnk="<option value=''>No Records Found</option>";
  }
  echo $orgid."*".$orgnm."*".$paryid."*".$partynm."*".$isuebnk;
}

if(isset($_POST['issuebank']) && isset($_POST['orgid'])){
  $issuebank = $_POST['issuebank'];
  $orgid = $_POST['orgid'];
  $sql = "SELECT `id`,`accnum` FROM `fin_bank`  WHERE `orgname`='$orgid' AND id='$issuebank'";
  $res = mysqli_query($con, $sql);
  $cnt=mysqli_num_rows($res);

  if($cnt > 0)
  {
    $row = mysqli_fetch_object($res);
    $id=$row->id;
    $accnum=$row->accnum;
  }else{
    $id='';
    $accnum='';
  }


  $sql = "SELECT sum(lmt) as amnt FROM `fin_lclimit`  WHERE `bnk`='$issuebank'";
  $res = mysqli_query($con, $sql);
  $cnt = mysqli_num_rows($res);
  if($cnt>0){
        $dta = mysqli_fetch_object($res);
        $bnkamnt=$dta->amnt;
        if($bnkamnt=='')
        {
          $bnkamnt=0;
        }
  }else{
    $bnkamnt=0;
  }

//  fin_lce issuebank

  $sql = "SELECT sum(amnt) as rcrdamnt FROM `fin_lce`  WHERE `issuebank`='$issuebank'";
  $res = mysqli_query($con, $sql);
  $cnt = mysqli_num_rows($res);
  if($cnt>0){
        $dta = mysqli_fetch_object($res);
        $rcrdamnt=$dta->rcrdamnt;
        if($rcrdamnt=='')
        {
          $rcrdamnt=0;
        }
  }else{
    $rcrdamnt=0;
  }
  //  $getamount=$row->amnt;
  echo $accnum."*".$id."*".$bnkamnt."*".$rcrdamnt;
}

?>