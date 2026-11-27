<?php
    // Get organisa
    function organizationname($con,$orgid){
      $getorgdetails = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE id = '".$orgid."'");
      $getorgname = mysqli_fetch_object($getorgdetails);
      $orgnname = $getorgname->organisation;
      return $orgnname;
    }

?>