<?php include("../../config.php"); ?>

<?php
if($_POST['type']=='orgnsn'){
    if (isset($_POST['orgid'])) {
        $orgid = $_POST['orgid'];
        $prjqr = mysqli_query($con, "SELECT id,pname FROM prj_project WHERE status='1' AND (ptype_org='$_POST[orgid]' OR ptype='Corporate')");
        echo "<option value=''>Select Project</option>";
        while ($prjnm = mysqli_fetch_object($prjqr)) {
            echo "<option value='$prjnm->id'>".$prjnm->pname."</option>";
        }
    }
}
if($_POST['type']=='prjnm')
{
  if(isset($_POST['prjid'])) {
   $prjid = $_POST['prjid'];
   $spqr = mysqli_query($con, "SELECT id,spname FROM prj_subproject WHERE pid='$prjid'");
   if(mysqli_num_rows($spqr) > 0) 
   {
      echo "<option value=''>Select Sub Project</option>";
      while($sprjnm = mysqli_fetch_object($spqr))
      {
      echo "<option value='".$sprjnm->id."'>".$sprjnm->spname."</option>";
      }
   }
   else 
   {
    echo "<option value=''>No Sub Project Found</option>";
   }
  }
}
?>