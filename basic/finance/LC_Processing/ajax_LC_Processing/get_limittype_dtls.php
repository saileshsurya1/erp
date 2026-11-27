<?php require_once('../../../config.php'); ?>
<?php  
/*::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: get_lcr_dtls.php <self page name>
# About Page: This page is used to get lcr details for lc entry ajax page.
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-09-08 <page creation date>
# Modification By: trupti <who recently modified this page>
# Modification Date: 24/5/2022 <page modification date>
# Linked Page(s): lcentry.php,   <pages name that link with this page>
# Database Tables: fin_lcr , prj_organisation , prj_supplier , fin_bank <tables name that link with this page>
*/
?>

<?php

if( isset($_POST['issuebank']) && isset($_POST['orgid'])  )
{
  $issuebank = $_POST['issuebank']; //LC limit ID from fin_lclimit
  $orgid = $_POST['orgid'];

  //get limit type
  $limit_type = mysqli_query($con, "SELECT * FROM `lclimitentry_type`  WHERE `fin_lclimit_id`='".$issuebank."' ");

  if($limit_type->num_rows > 0)
  {
    $all_limits="<option value=''>--Limit Type--</option>";
    while($row_limit_type = mysqli_fetch_object($limit_type))
    {
      //for edit part
      if ( $_POST['parameter_id']!='' ) 
      {
        $fin_lce=mysqli_query($con,"SELECT * FROM fin_lce  WHERE id='".$_POST['parameter_id']."' "); 
        $res_fin_lce=mysqli_fetch_object($fin_lce);
        if ( ($res_fin_lce->limits_type)==($row_limit_type->limits) ) 
        {
          $selected="selected";
        }
        else
        {
          $selected="";
        }
        $all_limits.="<option value='".$row_limit_type->limits."' ".$selected." >".$row_limit_type->limits."</option>";
      }
      else
      {
        $all_limits.="<option value='".$row_limit_type->limits."'>".$row_limit_type->limits."</option>";
      }
      
    }
  }
  else
  {
    $all_limits.="<option value=''>No Records Found</option>";
  }
  echo $all_limits;
}
?>