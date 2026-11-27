<?php 
function getCompanyName($con,$comid)
    {
      $splyqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$comid'");
      $fthst = mysqli_fetch_object($splyqr);
      return $fthst->organisation;
    }
  function getStatusName($con='',$status)
{
  if($status=='0')
  {
    return '<span style="background: orange;
    color: white; padding:5px;">Pending</span>';
  } 
  else if($status=='2')
  {
    return '<span style="background: red;
    color: white; padding:5px;">Rejected</span>';
  }
  else if($status=='1')
  {
    return '<span style="background: green;
    color: white; padding:5px;">Approved</span>';
  }
  else if($status=='3')
    {
      return '<span style="background: blue;
      color: white; padding:5px;">Passed</span>';
    }

}
function getFactoryName($con,$factid)
  {
    $splyqr = mysqli_query($con, "SELECT * FROM `crmwtp_factory` WHERE `id`='$factid'");
    $fthst = mysqli_fetch_object($splyqr);
    return $fthst->factory_name;
  }
function getDispatchStatus($con='',$status)
{
  if($status=='0')
  {
    return '<span style="background: orange;
    color: white; padding:5px;">Raised</span>';
  } 
  else if($status=='2')
  {
    return '<span style="background: red;
    color: white; padding:5px;">Rejected</span>';
  }
  else if($status=='1')
  {
    return '<span style="background: green;
    color: white; padding:5px;">Finance Approved</span>';
  }
  else if($status=='3')
  {
    return '<span style="background: green;
    color: white; padding:5px;">Invoiced</span>';
  }


} 
 ?>