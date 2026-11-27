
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
if(isset($_POST['orgid'])) {
  $orgid = $_POST['orgid'];

  $deptmntqry=mysqli_query($con,"SELECT * FROM `fin_bank` WHERE status='1' AND orgname='$orgid'");
  $deptcnt=mysqli_num_rows($deptmntqry);
  if($deptcnt>0)
  {
    echo "<option value=''>--Select Bank--</option>";
    while($data=mysqli_fetch_object($deptmntqry))
    {
      echo "<option value='".$data->id."'>".$data->bnkname."</option>";

    }
  }else{
    //$isuebnk="<option>No Records Found</option>";
    echo "<option>No Records Found</option>";
  }  
  //echo $isuebnk;
}

if(isset($_POST['bnk']) && isset($_POST['organid'])){
  $bnk = $_POST['bnk'];
  $orgid = $_POST['organid'];
  $sql = "SELECT `id`,`accnum` FROM `fin_bank`  WHERE `orgname`='$orgid' AND id='$bnk'";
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
  echo $accnum."*".$id;
}
?>