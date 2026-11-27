<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

if (session_id() == "") {
      session_start();
}
$action = $_POST['action'];
$type = $_POST['type'];
$reqtype = $_POST['reqtype'];
$output1 = '';
if ($reqtype == 'listing') {
      if ($type == 'Organisation') {
            $fullname = 'organisation';
            $id = 'id';
            $tablename = 'prj_organisation';
            $condition = 'status ="1"';
            $listid = 'org';
      }
      if ($type == 'Bank') {
            $fullname = 'bankname';
            $id = 'id';
            $tablename = 'fin_bankname';
            $condition = 'status ="1"';
            $listid = 'bank';
      }

      $sql = mysqli_query($con, "SELECT $id, $fullname FROM $tablename WHERE $condition");
      $output1 .= '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group ">
                          <label for="name">' . $type . '</label>
                          <select name="' . $listid . '" id="' . $listid . '" class="form-control select2" >
                              <option value="">--- Select ---</option>';
      while ($row = mysqli_fetch_assoc($sql)) {
            $output1 .= '<option value="' . $row[$id] . '">' . $row[$fullname] . '</option>';
      }
      $output1 .= '</select>
                  <div class="col-md-12" id="errordiv'.$listid.'" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="errormsg'.$listid.'"></strong>
                  </div>
                  </div>
              </div>';
}


$response["pgHtml"] = $output1;
echo json_encode($response);
//======================================================================================
# Module Name: Finance Module
# Page Name: Vendor invocie Entry list . By Sreedhar Panigrahi
# About Page: This page is used for vendor invoice entry list php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 19-10-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 19-10-2023 
# Database Tables: 
//======================================================================================