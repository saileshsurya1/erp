<?php
require_once('../../auth.php');
// require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../erp_reports/all_activity/function.php');
?>
<?php
function logSetPositionActivity($con, $record_id, $sts_dtls) {
   $module = "Master Data";
   $sub_module = "Module Approval";
   $sub_sub_module = "Set Position";
   $sub_sub_sub_module = "";
   $ipaddress = $_SERVER['REMOTE_ADDR'];
   $reqbyid = $_SESSION['ERP_SESS_ID'];
   $module_dtls = "master_module_approval/setposition_parallel/set_position_view.php?id=" . $record_id;
   storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
}
// Business Unit Insert-qry
if ((isset($_POST['unitsbmt']))) {
   $buhname = $_POST['buhname'];
   $uname =  $_POST['uname'];
   $created_by = $_SESSION['ERP_SESS_ID']; // Created by
   $created_on = date('Y-m-d H:i:s'); // Created On
   $dupcheck = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation='BH' AND position LIKE '$uname' ");
   if ((mysqli_num_rows($dupcheck)) > 0) {
      $existmsg = "Business_Head_Already_Exits.";
      echo "<script>";
      echo "document.location='set_position_add.php?existmsg=" . $existmsg . "'";
      echo "</script>";
      exit;
   } else {
      $insert = mysqli_query($con, "INSERT INTO module_set_position(type,abbreviation,position,head_name,status,created_on,created_by) VALUES('business_head','BH','$uname','$buhname','1',NOW(),'$created_by')");
      $insid = $con->insert_id;
      if ($insert) {
         $update_history = mysqli_query($con, "INSERT INTO module_set_position_records(set_posn_id,updated_by,updated_on,status) VALUES('$insid','$created_by',NOW(),'1')");
         logSetPositionActivity($con, $insid, "Business Unit Head Added");
      }
      $existmsg = "Business_Head_Added_Successfully";
      echo "<script>";
      echo "document.location='set_position.php?existmsg=" . $existmsg . "'";
      echo "</script>";
   }
}
// Zonal Insert-qry
if ((isset($_POST['zonesbmt']))) {
   $zhname = $_POST['zhname'];
   $zname =  $_POST['zname'];
   $created_by = $_SESSION['ERP_SESS_ID']; // Created by
   $created_on = date('Y-m-d H:i:s'); // Created On
   $dupcheck = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation='ZH' AND position LIKE '$zname'");
   if ((mysqli_num_rows($dupcheck)) > 0) {
      $existmsg = "Zonal_Head_Already_Exits.";
      echo "<script>";
      echo "document.location='set_position_add.php?existmsg=" . $existmsg . "'";
      echo "</script>";
      exit;
   } else {
      $insert = mysqli_query($con, "INSERT INTO module_set_position(type,abbreviation,position,head_name,status,created_on,created_by) VALUES('zonal_head','ZH','$zname','$zhname','1',NOW(),'$created_by')");
      $insid = $con->insert_id;
      if ($insert) {
         $update_history = mysqli_query($con, "INSERT INTO module_set_position_records(set_posn_id,updated_by,updated_on,status) VALUES('$insid','$created_by',NOW(),'1')");
         logSetPositionActivity($con, $insid, "Zone Head Added");
      }
      $existmsg = "Zonal_Head_Added_Successfully";
      echo "<script>";
      echo "document.location='set_position.php?cust_type=zonal_head&existmsg=" . $existmsg . "'";
      echo "</script>";
   }
}
// Department Insert-qry
if ((isset($_POST['deptsbmt']))) {
   $dhname = $_POST['dhname'];
   $dname =  $_POST['dname'];
   $created_by = $_SESSION['ERP_SESS_ID']; // Created by
   $created_on = date('Y-m-d H:i:s'); // Created On
   $dupcheck = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation='DH' AND position LIKE '$dname'");
   if ((mysqli_num_rows($dupcheck)) > 0) {
      $existmsg = "department_Head_Already_Exits.";
      echo "<script>";
      echo "document.location='set_position_add.php?existmsg=" . $existmsg . "'";
      echo "</script>";
      exit;
   } else {
      
      $insert = mysqli_query($con, "INSERT INTO module_set_position(type,abbreviation,position,head_name,status,created_on,created_by) VALUES('department_head','DH','$dname','$dhname','1',NOW(),'$created_by')");
      $insid = $con->insert_id;
      if ($insert) {
         $Update_Hr_DH = mysqli_query($con, "UPDATE hr_employee_service_register SET dept_head = '$dhname' WHERE department_id = '$dname' ");
         $update_history = mysqli_query($con, "INSERT INTO module_set_position_records(set_posn_id,updated_by,updated_on,status) VALUES('$insid','$created_by',NOW(),'1')");
         logSetPositionActivity($con, $insid, "Department Head Added");
      }
      $existmsg = "department_Head_Added_Successfully";
      echo "<script>";
      echo "document.location='set_position.php?cust_type=dept_head&existmsg=" . $existmsg . "'";
      echo "</script>";
   }
}
// Vertical Insert-qry
if ((isset($_POST['vertisbmt']))) {
   $vhname = $_POST['vhname'];
   $vname =  $_POST['vname'];
   
   $created_by = $_SESSION['ERP_SESS_ID']; // Created by
   $created_on = date('Y-m-d H:i:s'); // Created On
   $dupcheck = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation='VH' AND position LIKE '$vname' ");
   if ((mysqli_num_rows($dupcheck)) > 0) {
      $existmsg = "vertical_Head_Already_Exits.";
      echo "<script>";
      echo "document.location='set_position_add.php?existmsg=" . $existmsg . "'";
      echo "</script>";
      exit;
   } else {
      $insert = mysqli_query($con, "INSERT INTO module_set_position(type,abbreviation,position,head_name,status,created_on,created_by) VALUES('vertical_head','VH','$vname','$vhname','1',NOW(),'$created_by')");
      $insid = $con->insert_id;
      if ($insert) {
         $update_hr_vh = mysqli_query($con, "UPDATE hr_department SET vertical_head = '$vhname' WHERE `id`='$vname'");
         $update_history = mysqli_query($con, "INSERT INTO module_set_position_records(set_posn_id,updated_by,updated_on,status) VALUES('$insid','$created_by',NOW(),'1')");
         logSetPositionActivity($con, $insid, "Vertical Head Added");
      }
      $existmsg = "vertical_Head_Added_Successfully";
      echo "<script>";
      echo "document.location='set_position.php?cust_type=verti_head&existmsg=" . $existmsg . "'";
      echo "</script>";
   }
}
// Prj-Manager Insert-qry
if ((isset($_POST['pmsbmt']))) {
   $pmname = $_POST['pmname'];
   $pname =  $_POST['pname'];
   $spname =  $_POST['spname'];
   $created_by = $_SESSION['ERP_SESS_ID']; // Created by
   $created_on = date('Y-m-d H:i:s'); // Created On
   $ipaddress = $_SERVER['REMOTE_ADDR'];
   $dupcheck = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation='PM' AND position LIKE '$pname' AND sub_prj LIKE '$spname' ");
   if ((mysqli_num_rows($dupcheck)) > 0) {
      $existmsg = "Project manager_Already_Exits.";
      echo "<script>";
      echo "document.location='set_position_add.php?existmsg=" . $existmsg . "'";
      echo "</script>";
      exit;
   } else {
      $check_manpower = mysqli_query($con, "SELECT a.id,b.id AS order_id,b.project_name,c.sp_name FROM prj_manpower AS a INNER JOIN prj_order AS b ON a.prj_id = b.id INNER JOIN prj_order_details AS c ON b.unique_id = c.unique_id WHERE b.project_name = '$pname' AND c.sp_name = '$spname'");
      $res = mysqli_fetch_object($check_manpower);
        $Reqcount = mysqli_num_rows($check_manpower);
        if ($Reqcount > 0) {
          $update_manpower = "UPDATE prj_manpower SET project_manager ='$pmname' , position_sts = '1'  WHERE id = '$res->id'";
          $sql_query5 = mysqli_query($con, $update_manpower);
          $add_manpower_hist = "INSERT INTO prj_manpwr_hist (`p_id`,`created_on`,`created_by`,`project_manager`,`msg`,`ip_address`) VALUES ('$res->order_id','$created_on','$created_by','$pmname','Update From Approval Matrix Set Position','$ipaddress')";
          $add_hist_sql =  mysqli_query($con, $add_manpower_hist);
        }else{
         $fetch_manpow_rec = mysqli_query($con,"SELECT b.id FROM prj_order AS b INNER JOIN prj_order_details AS c ON b.unique_id = c.unique_id WHERE b.project_name = '$pname' AND c.sp_name = '$spname'");
         $res_manpow = mysqli_fetch_object($fetch_manpow_rec);
         $add_manpower = "INSERT INTO prj_manpower (`prj_id`,`project_manager`,`created_on`,`status`,`position_sts`) VALUES ('$res_manpow->id','$pmname','$created_on','1','1')";
         $add_sql =  mysqli_query($con, $add_manpower);
         $last_req_id = mysqli_insert_id($con);
         $add_manpower_hist = "INSERT INTO prj_manpwr_hist (`p_id`,`created_on`,`created_by`,`project_manager`,`msg`,`ip_address`) VALUES ('$res_manpow->id','$created_on','$created_by','$pmname','Added From Approval Matrix Set Position','$ipaddress')";
         $add_hist_sql =  mysqli_query($con, $add_manpower_hist);
        }

      $insert = mysqli_query($con, "INSERT INTO module_set_position(type,abbreviation,position,sub_prj,head_name,status,created_on,created_by) VALUES('project_manager','PM','$pname','$spname','$pmname','1','$created_on','$created_by')");
      $insid = $con->insert_id;
      if ($insert) {
         $update_history = mysqli_query($con, "INSERT INTO module_set_position_records(set_posn_id,updated_by,msg,updated_on,status,ip_address) VALUES('$insid','$created_by','Added From Approval Matrix Set Position','$created_on','1','$ipaddress')");
         logSetPositionActivity($con, $insid, "Project Manager Added");
      }
      $existmsg = "Project manager_Added_Successfully";
      echo "<script>";
      echo "document.location='set_position.php?cust_type=prj_mngr&existmsg=" . $existmsg . "'";
      echo "</script>";
   }
}
// Prj-Incharge Insert-qry
if ((isset($_POST['pisbmt']))) {
   $piname = $_POST['piname'];
   $pname2 =  $_POST['pname2'];
   $spname2 =  $_POST['spname2'];
   $created_by = $_SESSION['ERP_SESS_ID']; // Created by
   $created_on = date('Y-m-d H:i:s'); // Created On
   $dupcheck = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation='PI' AND position LIKE '$pname2' AND sub_prj LIKE '$spname2' ");
   if ((mysqli_num_rows($dupcheck)) > 0) {
      $existmsg = "Project incharge Already_Exits.";
      echo "<script>";
      echo "document.location='set_position_add.php?existmsg=" . $existmsg . "'";
      echo "</script>";
      exit;
   } else {
      $insert = mysqli_query($con, "INSERT INTO module_set_position(type,abbreviation,position,sub_prj,head_name,status,created_on,created_by) VALUES('project_incharge','PI','$pname2','$spname2','$piname','1',NOW(),'$created_by')");
      $insid = $con->insert_id;
      if ($insert) {
         $update_history = mysqli_query($con, "INSERT INTO module_set_position_records(set_posn_id,updated_by,updated_on,status) VALUES('$insid','$created_by',NOW(),'1')");
         logSetPositionActivity($con, $insid, "Project Incharge Added");
      }
      $existmsg = "Project incharge Added_Successfully";
      echo "<script>";
      echo "document.location='set_position.php?cust_type=prj_ichrg&existmsg=" . $existmsg . "'";
      echo "</script>";
   }
}
//segment manager insert query
if ((isset($_POST['smsbmt']))) {
   $segname = $_POST['segname'];
   $smname = $_POST['smname'];
   $created_by = $_SESSION['ERP_SESS_ID']; // Created by
   $created_on = date('Y-m-d H:i:s'); // Created On
   $dupcheck = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation='SM' AND position LIKE '$segname' ");
   if ((mysqli_num_rows($dupcheck)) > 0) {
      $existmsg = "Segment Manager_Already_Exits.";
      echo "<script>";
      echo "document.location='set_position_add.php?existmsg=" . $existmsg . "'";
      echo "</script>";
      exit;
   } else {
      $insert = mysqli_query($con, "INSERT INTO module_set_position(type,abbreviation,position,sub_prj,head_name,status,created_on,created_by) VALUES('segment_manager','SM','$segname','','$smname','1',NOW(),'$created_by')");
      $insid = $con->insert_id;
      if ($insert) {
         $update_history = mysqli_query($con, "INSERT INTO module_set_position_records(set_posn_id,updated_by,updated_on,status) VALUES('$insid','$created_by',NOW(),'1')");
         logSetPositionActivity($con, $insid, "Segment Manager Added");
      }
      $existmsg = "Segment Manager_Added_Successfully";
      echo "<script>";
      echo "document.location='set_position.php?cust_type=seg_mngr&existmsg=" . $existmsg . "'";
      echo "</script>";
   }
}
//factory manager insert query
if ((isset($_POST['fmsbmt']))) {
   $fmname = $_POST['fmname'];
   $facname =  $_POST['facname'];
   $created_by = $_SESSION['ERP_SESS_ID']; // Created by
   $created_on = date('Y-m-d H:i:s'); // Created On
   $dupcheck = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation='FM' AND position LIKE '$facname'  ");
   if ((mysqli_num_rows($dupcheck)) > 0) {
      $existmsg = "Factory_Manage_Already_Exits.";
      echo "<script>";
      echo "document.location='set_position_add.php?existmsg=" . $existmsg . "'";
      echo "</script>";
      exit;
   } else {
      $insert = mysqli_query($con, "INSERT INTO module_set_position(type,abbreviation,position,sub_prj,head_name,status,created_on,created_by) VALUES('factory_manager','FM','$facname','','$fmname','1',NOW(),'$created_by')");
      $insid = $con->insert_id;
      if ($insert) {
         $update_history = mysqli_query($con, "INSERT INTO module_set_position_records(set_posn_id,updated_by,updated_on,status) VALUES('$insid','$created_by',NOW(),'1')");
         logSetPositionActivity($con, $insid, "Factory Manager Added");
      }
      $existmsg = "Factory_Manager_Added_Successfully";
      echo "<script>";
      echo "document.location='set_position.php?cust_type=fact_mngr&existmsg=" . $existmsg . "'";
      echo "</script>";
   }
}
//Location manager insert query
if ((isset($_POST['lmsbmt']))) {
   $locname = $_POST['locname'];
   $lmname =  $_POST['lmname'];
   $created_by = $_SESSION['ERP_SESS_ID']; // Created by
   $created_on = date('Y-m-d H:i:s'); // Created On
   $dupcheck = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation='LM' AND position LIKE '$locname'  ");
   if ((mysqli_num_rows($dupcheck)) > 0) {
      $existmsg = "Location_Manage_Already_Exits.";
      echo "<script>";
      echo "document.location='set_position_add.php?existmsg=" . $existmsg . "'";
      echo "</script>";
      exit;
   } else {
      $insert = mysqli_query($con, "INSERT INTO module_set_position(type,abbreviation,position,sub_prj,head_name,status,created_on,created_by) VALUES('Location_manager','LM','$locname','','$lmname','1',NOW(),'$created_by')");
      $insid = $con->insert_id;
      if ($insert) {
         $update_history = mysqli_query($con, "INSERT INTO module_set_position_records(set_posn_id,updated_by,updated_on,status) VALUES('$insid','$created_by',NOW(),'1')");
         logSetPositionActivity($con, $insid, "Location Manager Added");
      }
      $existmsg = "Location_Manager_Added_Successfully";
      echo "<script>";
      echo "document.location='set_position.php?cust_type=loc_mngr&existmsg=" . $existmsg . "'";
      echo "</script>";
   }
}

//Organisation Manager Insert query
if ((isset($_POST['omsbmt']))) {
   $module = $_POST['module'];
   $sub_module = $_POST['sub_module'];
   if ($_POST['4s_sub_module'] != '' && $_POST['3s_sub_module'] != '' && $_POST['s_sub_module'] != '' && $_POST['sub_module'] != '' && $_POST['module'] != '') {
     $menu_id = $_POST['4s_sub_module'];
     $main_parent_id = $_POST['module'];
     $parent_module_id = $_POST['3s_sub_module'];
   } else if ($_POST['4s_sub_module'] == '' && $_POST['3s_sub_module'] != '' && $_POST['s_sub_module'] != '' && $_POST['sub_module'] != '' && $_POST['module'] != '') {
     $menu_id = $_POST['3s_sub_module'];
     $main_parent_id = $_POST['module'];
     $parent_module_id = $_POST['s_sub_module'];
   } else if ($_POST['4s_sub_module'] == '' && $_POST['3s_sub_module'] != '' && $_POST['s_sub_module'] != '' && $_POST['sub_module'] != '' && $_POST['module'] != '') {
     $menu_id = $_POST['3s_sub_module'];
     $main_parent_id = $_POST['module'];
     $parent_module_id = $_POST['s_sub_module'];
   } else if ($_POST['4s_sub_module'] == '' && $_POST['3s_sub_module'] == '' && $_POST['s_sub_module'] != '' && $_POST['sub_module'] != '' && $_POST['module'] != '') {
     $menu_id = $_POST['s_sub_module'];
     $main_parent_id = $_POST['module'];
     $parent_module_id = $_POST['sub_module'];
   } else if ($_POST['4s_sub_module'] == '' && $_POST['3s_sub_module'] == '' && $_POST['s_sub_module'] == '' && $_POST['sub_module'] != '' && $_POST['module'] != '') {
     $menu_id = $_POST['sub_module'];
     $main_parent_id = $_POST['module'];
     $parent_module_id = $_POST['module'];
   }
   $orgname = $_POST['orgname'];
   $omname =  $_POST['omname'];
   $created_by = $_SESSION['ERP_SESS_ID']; // Created by
   $created_on = date('Y-m-d H:i:s'); // Created On
   $dupcheck = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation='OM' AND main_menu_id = '$main_parent_id' AND parent_menu_id = '$parent_module_id' AND menu_id = '$menu_id' AND position = '$orgname' ");
   if ((mysqli_num_rows($dupcheck)) > 0) {
      $existmsg = "Organisation_Manager_Already_Exits.";
      echo "<script>";
      echo "document.location='set_position_add.php?existmsg=" . $existmsg . "'";
      echo "</script>";
      exit;
   } else {
      $insert = mysqli_query($con, "INSERT INTO module_set_position(type,abbreviation,position,main_menu_id,parent_menu_id,menu_id,sub_prj,head_name,status,created_on,created_by) VALUES('Organisation_Manager','OM','$orgname','$main_parent_id','$parent_module_id','$menu_id','','$omname','1',NOW(),'$created_by')");
      $insid = $con->insert_id;
      if ($insert) {
         $update_history = mysqli_query($con, "INSERT INTO module_set_position_records(set_posn_id,updated_by,updated_on,status) VALUES('$insid','$created_by',NOW(),'1')");
         logSetPositionActivity($con, $insid, "Organisation Added");
      }
      $existmsg = "Organisation_Manager_Added_Successfully";
      echo "<script>";
      echo "document.location='set_position.php?cust_type=om_mngr&existmsg=" . $existmsg . "'";
      echo "</script>";
   }
}
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="<?php echo SITE_URL; ?>/basic/master_module_approval/css/moduleapproval.css" rel="stylesheet">
<title>Position Listing : Suryam Group</title>
<div id="page-wrapper">
   <section class="top-sec" id="pageContent">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel tabbed-panel panel-info">
               <div class="clearfix panel-heading px-2">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12"></div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left">
                     <h4 class="text-center fw-bolder"> SET POSITION</h4>
                  </div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right">
                     <div class="list_icon text-right">
                        <a href="javascript:history.back(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                     </div>
                  </div>
               </div>
               <!-- /.row -->
               <span>
                  <?php if (isset($_GET['existmsg'])) { ?>
                     <script>
                        swal.fire({
                           title: "Already Exist...!",
                           text: "You clicked the button!",
                           icon: "error"
                        });
                     </script>
                  <?php } ?>
               </span>
               <div class="panel-heading clearfix p-0">
                  <div class="col-lg-6 col-md-6 col-sm-8 col-xs-12 pull-left px-2">
                     <ul class="nav nav-tabs">
                        <?php
                        $select_bh = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation = 'BH' AND status = '1'");
                        $bh = mysqli_num_rows($select_bh);
                        $select_zh = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation = 'ZH' AND status = '1'");
                        $zh = mysqli_num_rows($select_zh);
                        $select_dh = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation = 'DH' AND status = '1'");
                        $dh = mysqli_num_rows($select_dh);
                        $select_vh = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation = 'VH' AND status = '1'");
                        $vh = mysqli_num_rows($select_vh);
                        $select_pm = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation = 'PM' AND status = '1'");
                        $pm = mysqli_num_rows($select_pm);
                        $select_pi = mysqli_query($con, "SELECT id FROM module_set_position WHERE abbreviation = 'PI' AND status = '1'");
                        $pi = mysqli_num_rows($select_pi);
                        ?>
                        <h5 class="fw-bolder border-bottom">Select to Assign Authority</h5>
                        <!-- Business Head -->
                        <input type="button" onclick="openCity(event,'buh')" value="Set Business Head" class="tablinks btn mb-1 btn-info">
                        <!-- Zonal Head -->
                        <input type="button" onclick="openCity(event, 'zh')" value="Set Zonal Head" class="tablinks btn  mb-1">
                        <!-- Department Head -->
                        <input type="button" onclick="openCity(event, 'dh')" value="Set Department Head" class="tablinks btn  mb-1">
                        <!-- Vertival head -->
                        <input type="button" onclick="openCity(event, 'vh')" value="Set Vertical Head" class="tablinks btn  mb-1">
                        <!-- Project Manager -->
                        <input type="button" onclick="openCity(event, 'pm')" value="Set Project Manager" class="tablinks btn  mb-1">
                        <!-- Project Incharge -->
                        <input type="button" onclick="openCity(event, 'pi')" value="Set Project Incharge" class="tablinks btn  mb-1">
                        <!---Sitesh section--->
                        <input type="button" onclick="openCity(event, 'ra')" value="Set Reporting Authority" class="tablinks btn  mb-1">
                        <!---Sitesh section/ --->
                        <input type="button" onclick="openCity(event, 'sm')" value="Set segment Manager" class="tablinks btn  mb-1">
                        <input type="button" onclick="openCity(event, 'fm')" value="Set factory Manager" class="tablinks btn  mb-1">
                        <input type="button" onclick="openCity(event, 'lcm')" value="Set Location Manager" class="tablinks btn  mb-1">
                        <input type="button" onclick="openCity(event, 'orgM')" value="Set Organisation Manager" class="tablinks btn  mb-1">
                     </ul>
                  </div>
               </div>
               <div class="panel-body p-0">
                  <div class="row">
                     <div id="buh" class="tabcontent">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                              <div class="form-row">
                                 <div class="col-lg-12">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="abbr">Abbreviation:</label>
                                          <input type="text" name="abbr" id="abbr" class="form-control abbr" value="BH" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="type">Position:</label>
                                          <input type="text" name="type" id="type" class="form-control type" value="Business Head" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="uname"><b>Business Unit :</b></label>
                                          <select name="uname" id="uname" class="form-control uname">
                                             <b>Edit </b> .>
                                             <option value="">--- Select Business Unit ---</option>
                                             <?php
                                             $qry = "SELECT id,unit_name FROM `module_bsns_unit` WHERE `status` = '1' ORDER BY id DESC";
                                             $srch_uname = mysqli_query($con, $qry);
                                             while ($uname = mysqli_fetch_object($srch_uname)) {
                                                $selected = ($uname->id == $_GET['uname'] ? ' selected' : '');
                                                echo '<option value="' . $uname->id . '" ' . $selected . '>' . $uname->unit_name . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errorun" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="unmsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="buhname">Business Head:</label>
                                          <select name="buhname" id="buhname" class="form-control buhname">
                                             <b>Edit </b>
                                             <option value="">--- Select Name ---</option>
                                             <?php
                                             $srch_buhname = mysqli_query($con, "SELECT id,fullname FROM mstr_emp ORDER BY id DESC");
                                             while ($buhname = mysqli_fetch_object($srch_buhname)) {
                                                $selected = ($buhname->id == $_GET['buhname'] ? ' selected' : '');
                                                echo '<option value="' . $buhname->id . '" ' . $selected . '>' . $buhname->fullname . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errorbuhname" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="buhnamemsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-xs-12 col-xs-12 mb-2">
                                 <div class="form-group">
                                    <!-- <input type="submit" name="cstmrsbmt" id="cstmrsbmt" value="ADD" class="btn btn-success mr-2" style="margin-top: 15px; float: right;"> -->
                                    <input type="submit" name="unitsbmt" id="buh_id" value="SET POSITION" class="btn btn-success btn-mr-2">
                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>
                     <!-- Zonal Head -->
                     <div id="zh" class="tabcontent" style="display:none;">
                        <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                              <div class="form-row">
                                 <div class="col-lg-12">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="abbr">Abbreviation:</label>
                                          <input type="text" name="abbr" id="abbr" class="form-control abbr" value="ZH" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="type">Position:</label>
                                          <input type="text" name="type" id="type" class="form-control type" value="Zonal Head" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="zname"><b>Zone Name:</b></label>
                                          <select name="zname" id="zname" class="form-control zname">
                                             <b>Edit </b> .>
                                             <option value="">--- Select Zone ---</option>
                                             <?php
                                             $qry = "SELECT id,zone_name FROM `module_zone` WHERE `status` = '1' ORDER BY id DESC";
                                             $srch_zname = mysqli_query($con, $qry);
                                             while ($zname = mysqli_fetch_object($srch_zname)) {
                                                $selected = ($zname->id == $_GET['zname'] ? ' selected' : '');
                                                echo '<option value="' . $zname->id . '" ' . $selected . '>' . $zname->zone_name . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errorzn" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="znmsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="zhname">Zonal Head:</label>
                                          <select name="zhname" id="zhname" class="form-control zhname">
                                             <b>Edit </b> .>
                                             <option value="">--- Select Name ---</option>
                                             <?php
                                             $srch_zhname = mysqli_query($con, "SELECT id,fullname FROM mstr_emp ORDER BY id DESC");
                                             while ($zhname = mysqli_fetch_object($srch_zhname)) {
                                                $selected = ($zhname->id == $_GET['zhname'] ? ' selected' : '');
                                                echo '<option value="' . $zhname->id . '" ' . $selected . '>' . $zhname->fullname . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errorzhname" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="zhnamemsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-xs-12 col-xs-12 mb-2">
                                 <div class="form-group">
                                    <input type="submit" name="zonesbmt" id="zh_id" value="SET POSITION" class="btn btn-success mr-2">
                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>
                     <!-- location Manager -->
                     <div id="lcm" class="tabcontent" style="display:none;">
                        <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                              <div class="form-row">
                                 <div class="col-lg-12">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="abbr">Abbreviation:</label>
                                          <input type="text" name="abbr" id="abbr" class="form-control abbr" value="LM" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="type">Position:</label>
                                          <input type="text" name="type" id="type" class="form-control type" value="Location Manager" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="pmname">Select Location Name:</label>
                                          <select name="locname" id="locname" class="form-control locname">
                                             <b>Edit </b>
                                             <option value="">--- Select Name ---</option>
                                             <?php
                                             $srch_locname = mysqli_query($con, "SELECT id,lname FROM hr_location ORDER BY id DESC");
                                             while ($locname = mysqli_fetch_object($srch_locname)) {
                                                $selected = ($locname->id == $_GET['locname'] ? ' selected' : '');
                                                echo '<option value="' . $locname->id . '" ' . $selected . '>' . $locname->lname . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errorlocname" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="locnamemsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="pmname">Location Manager:</label>
                                          <select name="lmname" id="lmname" class="form-control lmname">
                                             <b>Edit </b>
                                             <option value="">--- Select Name ---</option>
                                             <?php
                                             $srch_pmname = mysqli_query($con, "SELECT id,fullname FROM mstr_emp ORDER BY id DESC");
                                             while ($pmname = mysqli_fetch_object($srch_pmname)) {
                                                $selected = ($pmname->id == $_GET['lmname'] ? ' selected' : '');
                                                echo '<option value="' . $pmname->id . '" ' . $selected . '>' . $pmname->fullname . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errorlmname" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="lmnamemsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-xs-12 col-xs-12 mb-2">
                                 <div class="form-group">
                                    <input type="submit" name="lmsbmt" id="lm_id" value="SET POSITION" class="btn btn-success mr-2">
                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>
                     <!-- location Manager -->
                     <!-- organisation Manager -->
                     <div id="orgM" class="tabcontent" style="display:none;">
                        <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                              <div class="form-row">
                                 <div class="col-lg-12">
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="abbr">Abbreviation:</label>
                                          <input type="text" name="abbr" id="abbr" class="form-control abbr" value="OM" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="type">Position:</label>
                                          <input type="text" name="type" id="type" class="form-control type" value="Organisation Manager" readonly>
                                       </div>
                                    </div>
                                    <!-- module -->
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="module">Select Module</label>
                                          <select class="form-control" name="module" id="module">
                                             <option value="">--Select--</option>
                                             <?php
                                             $module1 = mysqli_query($con, "SELECT * FROM master_menu WHERE parent_id = '0' AND active_status = '1' AND is_approval = '1' ORDER BY menu_nme");
                                             while ($rowmodule = mysqli_fetch_object($module1)) {
                                                echo "<option value='" . $rowmodule->id . "'>" . $rowmodule->menu_nme . "</option>";
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errormodule" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="emodule"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- sub_module -->
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="sub_module">Select Next Module</label>
                                          <select class="form-control" name="sub_module" id="sub_module">
                                             <option value="">--Select--</option>
                                          </select>
                                          <div class="col-md-12" id="errorsub_module" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="sub_modulemsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- 2s_sub_module -->
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="display:none;" id="ssubmodule">
                                       <div class="form-group">
                                          <label for="s_sub_module">Select Sub Sub Module</label>
                                          <select class="form-control" name="s_sub_module" id="s_sub_module">
                                             <option value="">--Select--</option>
                                          </select>
                                          <div class="col-md-12" id="errorssubmodule" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="ssubmodulemsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- 3s_sub_module -->
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="display:none;" id="3submodule">
                                       <div class="form-group">
                                          <label for="pname">Select Next Sub Module</label>
                                          <select class="form-control" name="3s_sub_module" id="3s_sub_module">
                                             <option value="">---Select---</option>
                                          </select>
                                          <div class="col-md-12" id="error3submodule" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="3submodulemsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- 4s_sub_module -->
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="display:none;" id="4submodule">
                                       <div class="form-group">
                                          <label for="pname">Select Next Sub Module</label>
                                          <select class="form-control" name="4s_sub_module" id="4s_sub_module">
                                             <option value="">--Select--</option>
                                          </select>
                                          <div class="col-md-12" id="error4submodule" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="4submodulemsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="orgname">Select Organisation Name:</label>
                                          <select name="orgname" id="orgname" class="form-control orgname">
                                             <b>Edit </b>
                                             <option value="">--- Select Organisation Name ---</option>
                                             <?php
                                             $srch_orgname = mysqli_query($con, "SELECT id,organisation FROM prj_organisation ORDER BY id DESC");
                                             while ($orgname = mysqli_fetch_object($srch_orgname)) {
                                                $selected = ($orgname->id == $_GET['orgname'] ? ' selected' : '');
                                                echo '<option value="' . $orgname->id . '" ' . $selected . '>' . $orgname->organisation . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errororgname" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="orgnamemsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="omname">Organisation Manager:</label>
                                          <select name="omname" id="omname" class="form-control omname">
                                             <b>Edit </b>
                                             <option value="">--- Select Name ---</option>
                                             <?php
                                             $srch_omname = mysqli_query($con, "SELECT id,fullname FROM mstr_emp ORDER BY id DESC");
                                             while ($om_name = mysqli_fetch_object($srch_omname)) {
                                                $selected = ($om_name->id == $_GET['omname'] ? ' selected' : '');
                                                echo '<option value="' . $om_name->id . '" ' . $selected . '>' . $om_name->fullname . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="erroromname" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="omnamemsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-xs-12 col-xs-12 mb-2">
                                 <div class="form-group">
                                    <input type="submit" name="omsbmt" id="om_id" value="SET POSITION" class="btn btn-success mr-2">
                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>
                     <!-- organisation Manager -->
                     <!-- Department Head -->
                     <div id="dh" class="tabcontent" style="display:none;">
                        <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                              <div class="form-row">
                                 <div class="col-lg-12">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="abbr">Abbreviation:</label>
                                          <input type="text" name="abbr" id="abbr" class="form-control abbr" value="DH" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="type">Position:</label>
                                          <input type="text" name="type" id="type" class="form-control type" value="Department Head" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="dname"><b>Department Name:</b></label>
                                          <select name="dname" id="dname" class="form-control dname">
                                             <b>Edit </b> .>
                                             <option value="">--- Select Department ---</option>
                                             <?php
                                             $qry = "SELECT id,dept_name FROM `hr_department` WHERE `status` = '1' ORDER BY id DESC";
                                             $srch_dname = mysqli_query($con, $qry);
                                             while ($dname = mysqli_fetch_object($srch_dname)) {
                                                $selected = ($dname->id == $_GET['dname'] ? ' selected' : '');
                                                echo '<option value="' . $dname->id . '" ' . $selected . '>' . $dname->dept_name . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errordn" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="dnmsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="dhname">Department Head:</label>
                                          <select name="dhname" id="dhname" class="form-control dhname">
                                             <b>Edit </b> .>
                                             <option value="">--- Select Name ---</option>
                                             <?php
                                             $srch_dhname = mysqli_query($con, "SELECT id,fullname FROM mstr_emp ORDER BY id DESC");
                                             while ($dhname = mysqli_fetch_object($srch_dhname)) {
                                                $selected = ($dhname->id == $_GET['dhname'] ? ' selected' : '');
                                                echo '<option value="' . $dhname->id . '" ' . $selected . '>' . $dhname->fullname . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errordhname" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="dhnamemsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-xs-12 col-xs-12 mb-2">
                                 <div class="form-group">
                                    <input type="submit" name="deptsbmt" id="dh_id" value="SET POSITION" class="btn btn-success mr-2">
                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>
                     <!-- Vertical Head -->
                     <div id="vh" class="tabcontent" style="display:none;">
                        <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                              <div class="form-row">
                                 <div class="col-lg-12">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="abbr">Abbreviation:</label>
                                          <input type="text" name="abbr" id="abbr" class="form-control abbr" value="VH" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="type">Position:</label>
                                          <input type="text" name="type" id="type" class="form-control type" value="Vertical Head" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="vname"><b>Vertical Name:</b></label>
                                          <select name="vname" id="vname" class="form-control vname">
                                             <b>Edit </b> .>
                                             <option value="">--- Select Department ---</option>
                                             <?php
                                             $qry = "SELECT id,dept_name FROM `hr_department` WHERE `status` = '1' ORDER BY id DESC";
                                             $srch_vname = mysqli_query($con, $qry);
                                             while ($vname = mysqli_fetch_object($srch_vname)) {
                                                $selected = ($vname->id == $_GET['vname'] ? ' selected' : '');
                                                echo '<option value="' . $vname->id . '" ' . $selected . '>' . $vname->dept_name . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errorvn" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="vnmsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="vhname">Department Head:</label>
                                          <select name="vhname" id="vhname" class="form-control vhname">
                                             <b>Edit </b> .>
                                             <option value="">--- Select Name ---</option>
                                             <?php
                                             $srch_vhname = mysqli_query($con, "SELECT id,fullname FROM mstr_emp ORDER BY id DESC");
                                             while ($vhname = mysqli_fetch_object($srch_vhname)) {
                                                $selected = ($vhname->id == $_GET['vhname'] ? ' selected' : '');
                                                echo '<option value="' . $vhname->id . '" ' . $selected . '>' . $vhname->fullname . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errorvhname" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="vhnamemsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-xs-12 col-xs-12 mb-2">
                                 <div class="form-group">
                                    <input type="submit" name="vertisbmt" id="vh_id" value="SET POSITION" class="btn btn-success mr-2">
                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>
                     <!-- Project Manager -->
                     <div id="pm" class="tabcontent" style="display:none;">
                        <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                              <div class="form-row">
                                 <div class="col-lg-12">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="abbr">Abbreviation:</label>
                                          <input type="text" name="abbr" id="abbr" class="form-control abbr" value="PM" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="type">Position:</label>
                                          <input type="text" name="type" id="type" class="form-control type" value="Project Manager" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="pname"><b>Project Name:</b></label>
                                          <select name="pname" id="pname" class="form-control pname">
                                             <b>Edit </b>
                                             <option class="w3-opacity" value="">--- Select Project ---</option>
                                             <?php
                                             $qry1 = "SELECT id,pname FROM `prj_project` WHERE `status` = '1' ORDER BY id DESC";
                                             $srch_pname = mysqli_query($con, $qry1);
                                             while ($pname = mysqli_fetch_object($srch_pname)) {
                                                $selected = ($pname->id == $_GET['pname'] ? ' selected' : '');
                                                echo '<option value="' . $pname->id . '"' . $selected . '>' . $pname->pname . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errorpn" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="pnmsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="spname"><b>Sub-Project :</b></label>
                                          <select name="spname" id="spname" class="form-control spname">
                                             <b>Edit </b>
                                             <option class="w3-opacity" value="">--- Select Sub-Project ---</option>
                                             <?php
                                             $qry1 = "SELECT x.*, x.id AS xid FROM `prj_subproject` x, prj_project y WHERE x.pid=y.id AND x.status = '1' ORDER BY x.id DESC";
                                             $srch_spname = mysqli_query($con, $qry1);
                                             while ($spname = mysqli_fetch_object($srch_spname)) {
                                                $selected = ($spname->xid == $_GET['spname'] ? ' selected' : '');
                                                echo '<option value="' . $spname->xid . '"' . $selected . '>' . $spname->spname . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errorspn" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="spnmsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="pmname">Project Manager:</label>
                                          <select name="pmname" id="pmname" class="form-control pmname">
                                             <b>Edit </b>
                                             <option value="">--- Select Name ---</option>
                                             <?php
                                             $srch_pmname = mysqli_query($con, "SELECT id,fullname FROM mstr_emp ORDER BY id DESC");
                                             while ($pmname = mysqli_fetch_object($srch_pmname)) {
                                                $selected = ($pmname->id == $_GET['pmname'] ? ' selected' : '');
                                                echo '<option value="' . $pmname->id . '" ' . $selected . '>' . $pmname->fullname . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errorpmname" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="pmnamemsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-xs-12 col-xs-12 mb-2">
                                 <div class="form-group">
                                    <input type="submit" name="pmsbmt" id="pm_id" value="SET POSITION" class="btn btn-success mr-2">
                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>
                     <!-- Project Incharge -->
                     <div id="pi" class="tabcontent" style="display:none;">
                        <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                              <div class="form-row">
                                 <div class="col-lg-12">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="abbr">Abbreviation:</label>
                                          <input type="text" name="abbr" id="abbr" class="form-control abbr" value="PI" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="type">Position:</label>
                                          <input type="text" name="type" id="type" class="form-control type" value="Project Incharge" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="pname2"><b>Project Name:</b></label>
                                          <select name="pname2" id="pname2" class="form-control pname2">
                                             <b>Edit </b> .>
                                             <option class="w3-opacity" value="">--- Select Project ---</option>
                                             <?php
                                             $qry1 = "SELECT id,pname FROM `prj_project` WHERE `status` = '1' ORDER BY id DESC";
                                             $srch_pname = mysqli_query($con, $qry1);
                                             while ($pname = mysqli_fetch_object($srch_pname)) {
                                                $selected = ($pname->id == $_GET['pname2'] ? ' selected' : '');
                                                echo '<option value="' . $pname->id . '"' . $selected . '>' . $pname->pname . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errorpn2" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="pn2msg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="spname2"><b>Sub-Project :</b></label>
                                          <select name="spname2" id="spname2" class="form-control spname2">
                                             <b>Edit </b> .>
                                             <option class="w3-opacity" value="">--- Select Sub-Project ---</option>
                                             <?php
                                             $qry1 = "SELECT x.*, x.id AS xid FROM `prj_subproject` x, prj_project y WHERE x.pid=y.id AND x.status = '1' ORDER BY x.id DESC";
                                             $srch_spname = mysqli_query($con, $qry1);
                                             while ($spname = mysqli_fetch_object($srch_spname)) {
                                                $selected = ($spname->xid == $_GET['spname2'] ? ' selected' : '');
                                                echo '<option value="' . $spname->id . '"' . $selected . '>' . $spname->spname . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errorspn2" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="spn2msg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="piname">Project Incharge:</label>
                                          <select name="piname" id="piname" class="form-control piname">
                                             <b>Edit </b> .>
                                             <option value="">--- Select Name ---</option>
                                             <?php
                                             $srch_piname = mysqli_query($con, "SELECT id,fullname FROM mstr_emp ORDER BY id DESC");
                                             while ($piname = mysqli_fetch_object($srch_piname)) {
                                                $selected = ($piname->id == $_GET['piname'] ? ' selected' : '');
                                                echo '<option value="' . $piname->id . '" ' . $selected . '>' . $piname->fullname . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errorpiname" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="pinamemsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-xs-12 col-xs-12 mb-2">
                                 <div class="form-group">
                                    <input type="submit" name="pisbmt" id="pi_id" value="SET POSITION" class="btn btn-success mr-2">
                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>
                     <!---Sitesh section--->
                     <div id="ra" class="tabcontent" style="display:none;">
                        <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form_auth" id="form_auth" action="submit_reporting_athority.php">
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                              <div class="form-row">
                                 <div class="col-lg-12">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="abbr">Abbreviation:</label>
                                          <input type="text" name="auth_abbr" id="auth_abbr" class="form-control abbr" value="RA" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="type">Position:</label>
                                          <input type="text" name="aoth_type" id="aoth_type" class="form-control type" value="Reporting Authority" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="dept"><b>Department:</b></label>
                                          <select name="auth_dept" id="auth_dept" class="form-control dept" onchange="return getEmployee_auth(this.value);">
                                             <b>Edit </b>
                                             <option class="w3-opacity" value="">--- Select Department ---</option>
                                             <?php
                                             $qry1 = "SELECT id,dept_name FROM `hr_department` WHERE `status` = '1' ORDER BY id DESC";
                                             $srch_dname = mysqli_query($con, $qry1);
                                             while ($dname = mysqli_fetch_object($srch_dname)) {
                                                $query = "SELECT id FROM `module_set_reporting_auth` WHERE abbreviation = 'RA' AND status = '1' AND auth_dept='$dname->id'";
                                                $result = mysqli_query($con, $query);
                                                $total_results = mysqli_num_rows($result);
                                                if ($total_results == 0) {
                                             ?>
                                                   <option value="<?php echo $dname->id; ?>"><?php echo $dname->dept_name; ?></option>
                                             <?php
                                                }
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errorpn2" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="pn2msg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="form-row" id="employee_auth">
                                 <div class="col-lg-12 col-md-12 col-xs-12 col-xs-12 mb-2">
                                    <input type="hidden" name="cnt_auth" id="cnt_auth" value="">
                                 </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-xs-12 col-xs-12 mb-2">
                                 <div class="form-group">
                                    <input type="submit" name="rasbmt" id="rasbmt" value="SET AUTHORITY" class="btn btn-success mr-2" onclick="return auth_validate()">
                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>
                     <!--- Sitesh section End --->
                     <!-- Segment Manager -->
                     <div id="sm" class="tabcontent" style="display:none;">
                        <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                              <div class="form-row">
                                 <div class="col-lg-12">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="abbr">Abbreviation:</label>
                                          <input type="text" name="abbr" id="abbr" class="form-control abbr" value="SM" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="type">Position:</label>
                                          <input type="text" name="type" id="type" class="form-control type" value="Segment Manager" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="pmname">Select Segment Name:</label>
                                          <select name="segname" id="segname" class="form-control segname">
                                             <b>Edit </b>
                                             <option value="">--- Select Name ---</option>
                                             <?php
                                             $srch_segname = mysqli_query($con, "SELECT id,segment_name FROM module_segment ORDER BY id DESC");
                                             while ($segname = mysqli_fetch_object($srch_segname)) {
                                                $selected = ($segname->id == $_GET['segname'] ? ' selected' : '');
                                                echo '<option value="' . $segname->id . '" ' . $selected . '>' . $segname->segment_name . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errorsmname" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="smnamemsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="pmname">Segment Manager:</label>
                                          <select name="smname" id="smname" class="form-control smname">
                                             <b>Edit </b>
                                             <option value="">--- Select Name ---</option>
                                             <?php
                                             $srch_pmname = mysqli_query($con, "SELECT id,fullname FROM mstr_emp ORDER BY id DESC");
                                             while ($pmname = mysqli_fetch_object($srch_pmname)) {
                                                $selected = ($pmname->id == $_GET['smname'] ? ' selected' : '');
                                                echo '<option value="' . $pmname->id . '" ' . $selected . '>' . $pmname->fullname . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errorsegname" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="segnamemsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-xs-12 col-xs-12 mb-2">
                                 <div class="form-group">
                                    <input type="submit" name="smsbmt" id="sm_id" value="SET POSITION" class="btn btn-success mr-2">
                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>
                     <!-- Factory Manager -->
                     <div id="fm" class="tabcontent" style="display:none;">
                        <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                              <div class="form-row">
                                 <div class="col-lg-12">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="abbr">Abbreviation:</label>
                                          <input type="text" name="abbr" id="abbr" class="form-control abbr" value="FM" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="type">Position:</label>
                                          <input type="text" name="type" id="type" class="form-control type" value="Factory Manager" readonly>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="pmname">Select Factory Name:</label>
                                          <select name="facname" id="facname" class="form-control facname">
                                             <b>Edit </b>
                                             <option value="">--- Select Name ---</option>
                                             <?php
                                             $srch_facname = mysqli_query($con, "SELECT id,factory_name FROM crmwtp_factory ORDER BY id DESC");
                                             while ($facname = mysqli_fetch_object($srch_facname)) {
                                                $selected = ($facname->id == $_GET['facname'] ? ' selected' : '');
                                                echo '<option value="' . $facname->id . '" ' . $selected . '>' . $facname->factory_name . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errorfacname" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="facnamemsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                       <div class="form-group">
                                          <label for="pmname">Factory Manager:</label>
                                          <select name="fmname" id="fmname" class="form-control smname">
                                             <b>Edit </b>
                                             <option value="">--- Select Name ---</option>
                                             <?php
                                             $srch_pmname = mysqli_query($con, "SELECT id,fullname FROM mstr_emp ORDER BY id DESC");
                                             while ($pmname = mysqli_fetch_object($srch_pmname)) {
                                                $selected = ($pmname->id == $_GET['fmname'] ? ' selected' : '');
                                                echo '<option value="' . $pmname->id . '" ' . $selected . '>' . $pmname->fullname . '</option>';
                                             }
                                             ?>
                                          </select>
                                          <div class="col-md-12" id="errorfmname" style="display:none;" align="center">
                                             <strong style="color:red;font-size: 11px;" id="fmnamemsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-12 col-md-12 col-xs-12 col-xs-12 mb-2">
                                    <div class="form-group">
                                       <input type="submit" name="fmsbmt" id="fm_id" value="SET POSITION" class="btn btn-success mr-2">
                                    </div>
                                 </div>
                              </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- //Body Ends Here -->
</div>
<?php
require_once('../../new_footer.php'); ?> <script>
   $(document).ready(function() {
      $('#uname,#buhname,#zname,#zhname,#dname,#dhname,#vname,#vhname,#pname,#spname,#pname2,#spname2,#pmname,#piname,#smname,#segname,#fmname,#facname,#lmname,#locname,#orgname,#omname,#module,#sub_module,#s_sub_module,#3s_sub_module,#4s_sub_module').select2();
      $('#auth_dept').select2();
      // Using Module name get <<  sub-menu_name  >>
      $("#module").on('change', function() {
         var module = $(this).val();
         $("#ssubmodule, #3submodule, #4submodule").hide(); // Renamed IDs to be valid
         $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/apprsub_module_data.php",
            data: {
               module: module,
               parameter: "module"
            },
            type: 'POST',
            success: function(data) {
               if (data == 1) {
                  $("#sub_module").html("<option value=''>---Sub Module Not Available---</option>");
               } else {
                  $('#sub_module').html(data);
               }
            }
         });
      });
      // Using Module name get <<  sub-sub-menu_name  >>
      $("#sub_module").on('change', function() {
         var module = $("#module").val();
         var submodule = $(this).val();
         $("#3submodule, #4submodule").hide(); // Renamed IDs to be valid
         if (submodule != '0') {
            $.ajax({
               url: "<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/apprsub_module_data.php",
               data: {
                  module: module,
                  submodule: submodule,
                  parameter: "submodule"
               },
               type: 'POST',
               success: function(data) {
                  if (data == 1) {
                     $("#ssubmodule").hide();
                  } else {
                     $("#ssubmodule").show();
                     $('#s_sub_module').html(data);
                  }
               }
            });
         } else {
            $("#s_sub_module").hide();
         }
      });
      // Using Module name get <<  sub-sub-sub-menu_name  >>
      $("#s_sub_module").on('change', function() {
         var module = $("#module").val();
         var submodule = $("#sub_module").val();
         var s_sub_module = $(this).val();
         if (s_sub_module != '0') {
            $.ajax({
               url: "<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/apprsub_module_data.php",
               data: {
                  s_sub_module: s_sub_module,
                  module: module,
                  submodule: submodule,
                  parameter: "subsubmodule"
               },
               type: 'POST',
               success: function(data) {
                  if (data == 1) {
                     $("#3submodule").hide();
                  } else {
                     $("#3submodule").show();
                     $('#3s_sub_module').html(data);
                  }
               }
            });
         } else {
            $("#3s_sub_module").hide();
         }
      });
      // Using Module name get <<  sub-sub-sub-sub-menu_name  >>
      $("#3s_sub_module").on('change', function() {
         var module = $("#module").val();
         var submodule = $("#sub_module").val();
         var s_sub_module = $("#3s_sub_module").val();
         var sss_sub_module = $(this).val();
         if (sss_sub_module != '0') {
            $.ajax({
               url: "<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/apprsub_module_data.php",
               data: {
                  sss_sub_module: sss_sub_module,
                  s_sub_module: s_sub_module,
                  module: module,
                  submodule: submodule,
                  parameter: "subsubsubmodule"
               },
               type: 'POST',
               success: function(data) {
                  if (data == 1) {
                     $("#4submodule").hide();
                  } else {
                     $("#4submodule").show();
                     $('#4s_sub_module').html(data);
                     $("#others_name").hide();
                  }
               }
            });
         } else {
            $("#4submodule").hide();
         }
      });
      //Input field validaton 
      $("#buh_id").click(function() {
         var uname = $("#uname").val();
         var hname = $("#hname").val();
         if (uname == '') {
            $("#unmsg").html("* Business Unit name can not be Blank");
            $("#errorun").show().delay(6000).fadeOut();
            $('#uname').css("border", "1px solid #ec1313");
            $('#uname').focus();
            return false;
         } else if (hname == '') {
            $("#buhnamemsg").html("* Please Select a Businesss Head");
            $("#errorbuhname").show().delay(6000).fadeOut();
            $('#buhname').css("border", "1px solid #ec1313");
            $('#buhname').focus();
            return false;
         } else {
            return true;
         }
      });
      $("#zh_id").click(function() {
         var zname = $("#zname").val();
         var zhname = $("#zhname").val();
         if (zname == '') {
            $("#znmsg").html("* Zone Name can not be Blank");
            $("#errorzn").show().delay(6000).fadeOut();
            $('#zname').css("border", "1px solid #ec1313");
            $('#zname').focus();
            return false;
         } else if (zhname == '') {
            $("#zhnamemsg").html("* Please Select a Zonal Head");
            $("#errorzhname").show().delay(6000).fadeOut();
            $('#zhname').css("border", "1px solid #ec1313");
            $('#zhname').focus();
            return false;
         } else {
            return true;
         }
      });
      $("#dh_id").click(function() {
         var dname = $("#dname").val();
         var dhname = $("#dhname").val();
         if (dname == '') {
            $("#dnmsg").html("* Department Name can not be Blank");
            $("#errordn").show().delay(6000).fadeOut();
            $('#dname').css("border", "1px solid #ec1313");
            $('#dname').focus();
            return false;
         } else if (dhname == '') {
            $("#dhnamemsg").html("* Please Select a Department Head");
            $("#errordhname").show().delay(6000).fadeOut();
            $('#dhname').css("border", "1px solid #ec1313");
            $('#dhname').focus();
            return false;
         } else {
            return true;
         }
      });
      $("#vh_id").click(function() {
         var vname = $("#vname").val();
         var vhname = $("#vhname").val();
         if (vname == '') {
            $("#vnmsg").html("* Vertical Name can not be Blank");
            $("#errorvn").show().delay(6000).fadeOut();
            $('#vname').css("border", "1px solid #ec1313");
            $('#vname').focus();
            return false;
         } else if (vhname == '') {
            $("#vhnamemsg").html("* Please Select a Vertical Head");
            $("#errorvhname").show().delay(6000).fadeOut();
            $('#vhname').css("border", "1px solid #ec1313");
            $('#vhname').focus();
            return false;
         } else {
            return true;
         }
      });
      $("#pm_id").click(function() {
         var pname = $("#pname").val();
         var spname = $("#spname").val();
         var pmname = $("#pmname").val();
         if (pname == '') {
            $("#pnmsg").html("* Project Name can not be Blank");
            $("#errorpn").show().delay(6000).fadeOut();
            $('#pname').css("border", "1px solid #ec1313");
            $('#pname').focus();
            return false;
         } else if (spname == '') {
            $("#spnmsg").html("* Sub-Project Name can not be Blank");
            $("#errorspn").show().delay(6000).fadeOut();
            $('#spname').css("border", "1px solid #ec1313");
            $('#spname').focus();
            return false;
         } else if (pmname == '') {
            $("#pmnamemsg").html("* Please Select a Project Manager");
            $("#errorpmname").show().delay(6000).fadeOut();
            $('#pmname').css("border", "1px solid #ec1313");
            $('#pmname').focus();
            return false;
         } else {
            return true;
         }
      });
      $("#pi_id").click(function() {
         var pname2 = $("#pname2").val();
         var spname2 = $("#spname2").val();
         var piname = $("#piname").val();
         if (pname2 == '') {
            $("#pn2msg").html("* Project Name can not be Blank");
            $("#errorpn2").show().delay(6000).fadeOut();
            $('#pname2').css("border", "1px solid #ec1313");
            $('#pname2').focus();
            return false;
         } else if (spname2 == '') {
            $("#spn2msg").html("* Sub-Project Name can not be Blank");
            $("#errorspn2").show().delay(6000).fadeOut();
            $('#spname2').css("border", "1px solid #ec1313");
            $('#spname2').focus();
            return false;
         } else if (piname == '') {
            $("#pinamemsg").html("* Please Select a Project Incharge");
            $("#errorpiname").show().delay(6000).fadeOut();
            $('#piname').css("border", "1px solid #ec1313");
            $('#piname').focus();
            return false;
         } else {
            return true;
         }
      });
      $("#rasbmt").click(function() {
         var auth_dept = $("#auth_dept").val();
         if (auth_dept == '') {
            $("#auth_deptmsg").html("* department Name can not be Blank");
            $("#errorauth_dept").show().delay(6000).fadeOut();
            $('#auth_dept').css("border", "1px solid #ec1313");
            $('#auth_dept').focus();
            return false;
         } else {
            return true;
         }
      });
      $("#sm_id").click(function() {
         var segname = $("#segname").val();
         var smname = $("#smname").val();
         if (segname == '') {
            $("#smnamemsg").html("* Segment Name can not be Blank");
            $("#errorsmname").show().delay(6000).fadeOut();
            $('#segname').css("border", "1px solid #ec1313");
            $('#segname').focus();
            return false;
         } else if (smname == '') {
            $("#segnamemsg").html("* segment manager Name can not be Blank");
            $("#errorsegname").show().delay(6000).fadeOut();
            $('#smname').css("border", "1px solid #ec1313");
            $('#smname').focus();
            return false;
         } else if (piname == '') {
            $("#pinamemsg").html("* Please Select a Project Incharge");
            $("#errorpiname").show().delay(6000).fadeOut();
            $('#piname').css("border", "1px solid #ec1313");
            $('#piname').focus();
            return false;
         } else {
            return true;
         }
      });
      $("#fm_id").click(function() {
         var fmname = $("#fmname").val();
         var facname = $("#facname").val();
         if (fmname == '') {
            $("#facnamemsg").html("* Factory manager Name can not be Blank");
            $("#errorfacname").show().delay(6000).fadeOut();
            $('#fmname').css("border", "1px solid #ec1313");
            $('#fmname').focus();
            return false;
         } else if (facname == '') {
            $("#facnamemsg").html("* Factory  Name can not be Blank");
            $("#errorfacname").show().delay(6000).fadeOut();
            $('#smname').css("border", "1px solid #ec1313");
            $('#smname').focus();
            return false;
         } else {
            return true;
         }
      });
      $("#lm_id").click(function() {
         var lmname = $("#lmname").val();
         var lacname = $("#locname").val();
         if (lacname == '') {
            $("#locnamemsg").html("* Location  Name can not be Blank");
            $("#errorlocname").show().delay(6000).fadeOut();
            $('#smname').css("border", "1px solid #ec1313");
            $('#smname').focus();
            return false;
         } else if (lmname == '') {
            $("#lmnamemsg").html("* Location manager Name can not be Blank");
            $("#errorlmname").show().delay(6000).fadeOut();
            $('#fmname').css("border", "1px solid #ec1313");
            $('#fmname').focus();
            return false;
         } else {
            return true;
         }
      });
      $("#om_id").click(function() {
         var omname = $("#omname").val();
         var orgname = $("#orgname").val();
         var mainmodule = $("#module").val();
         var sub_module = $("#sub_module").val();
         var s_sub_module = $("#s_sub_module").val();
         var s_sub_length = document.getElementById('s_sub_module').options.length;
         var iiis_submodule = $("#3s_sub_module").val();
         var iiis_sub_length = document.getElementById('3s_sub_module').options.length;
         var ivs_sub_module = $("#4s_sub_module").val();
         var ivs_sub_length = document.getElementById('4s_sub_module').options.length;
         if (mainmodule == '') {
            $("#module").css("border", "2px solid #ec1313");
            $("#module").focus();
            $('#emodule').html(" Select Any Module !");
            $('#errormodule').show().delay(6000).fadeOut();
            return false;
         } else if (sub_module == '') {
            $("#sub_module").css("border", "2px solid #ec1313");
            $("#sub_module").focus();
            $('#sub_modulemsg').html(" Select Any Sub-Module !");
            $('#errorsub_module').show().delay(6000).fadeOut();
            return false;
         } else if (s_sub_module == '' && s_sub_length > 1) {
            $("#s_sub_module").css("border", "2px solid #ec1313");
            $("#s_sub_module").focus();
            $('#ssubmodulemsg').html(" Select Any Sub-Module !");
            $('#errorssubmodule').show().delay(6000).fadeOut();
            return false;
         } else if (iiis_submodule == '' && iiis_sub_length > 1) {
            $("#3s_sub_module").css("border", "2px solid #ec1313");
            $("#3s_sub_module").focus();
            $('#3submodulemsg').html(" Select Any Sub-Module !");
            $('#error3submodule').show().delay(6000).fadeOut();
            return false;
         } else if (ivs_sub_module == '' && ivs_sub_length > 1) {
            $("#4s_sub_module").css("border", "2px solid #ec1313");
            $("#4s_sub_module").focus();
            $('#4submodulemsg').html(" Select Any Sub-Module !");
            $('#error4submodule').show().delay(6000).fadeOut();
            return false;
         }  else if (orgname == '') {
            $("#orgnamemsg").html("* Organisation  Name can not be Blank");
            $("#errororgname").show().delay(6000).fadeOut();
            $('#orgname').css("border", "1px solid #ec1313");
            $('#orgname').focus();
            return false;
         } else if (omname == '') {
            $("#omnamemsg").html("* Organisation manager Name can not be Blank");
            $("#erroromname").show().delay(6000).fadeOut();
            $('#omname').css("border", "1px solid #ec1313");
            $('#omname').focus();
            return false;
         } else {
            return true;
         }
      });
      $("#pname").change(function() {
         var pname = $(this).val();
         if (pname != '') {
            $.ajax({
               url: "<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/ajax.php",
               data: {
                  pname: pname
               },
               type: 'POST',
               success: function(data) {
                  $('#spname').html(data);
               }
            })
         } else {
            $("#spname").html("<option value=''>---Select---</option>");
         }
      });
      $("#pname2").change(function() {
         var pname2 = $(this).val();
         if (pname2 != '') {
            $.ajax({
               url: "<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/ajax.php",
               data: {
                  pname2: pname2
               },
               type: 'POST',
               success: function(data) {
                  $('#spname2').html(data);
               }
            })
         } else {
            $("#spname2").html("<option value=''>---Select---</option>");
         }
      });
      $("#pname3").change(function() {
         var pname3 = $(this).val();
         if (pname3 != '') {
            $.ajax({
               url: "<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/ajax.php",
               data: {
                  pname3: pname3
               },
               type: 'POST',
               success: function(data) {
                  $('#spname3').html(data);
               }
            })
         } else {
            $("#spname3").html("<option value=''>---Select---</option>");
         }
      });
      $("#pname4").change(function() {
         var pname4 = $(this).val();
         if (pname4 != '') {
            $.ajax({
               url: "<?php echo SITE_URL; ?>/basic/master_module_approval/setposition_parallel/ajax.php",
               data: {
                  pname4: pname4
               },
               type: 'POST',
               success: function(data) {
                  $('#spname4').html(data);
               }
            })
         } else {
            $("#spname4").html("<option value=''>---Select---</option>");
         }
      });
   });
</script>
<script>
   function goBack() {
      window.history.back();
   }
</script>
<script>
   function auth_validate() {
      var auth_dept = $("#auth_dept").val();
      var cnt_auth = $("#cnt_auth").val();
      //alert(auth_dept);
      if (auth_dept == "") {
         alert("Please Select Department");
         $('#auth_dept').focus();
         $('#auth_dept').css("border", "2px solid #ec1313");
         return false;
      }
      if (cnt_auth == "") {
         return false;
      } else {
         var a = 0;
         // for(a=1;a<=cnt_auth;a++){
         //    var authority = $("#authority"+a).val();
         //    //alert(authority);
         //    if(authority==""){
         //       alert("Please Select All authority");
         //       $('#authority'+a).focus();
         //       $('#authority'+a).css("border", "2px solid #ec1313");
         //       return false;
         //    }
         // }
         $("#form_auth").submit();
      }
      //return false;
   }
   function getEmployee_auth(dept_id) {
      $.ajax({
         url: "ajax_employee_authority.php",
         data: {
            dept_id: dept_id
         },
         type: 'POST',
         success: function(data) {
            $('#employee_auth').html(data);
         }
      });
   }
</script>
<script>
   function openCity(evt, cityName) {
      var i, tabcontent, tablinks;
      tabcontent = document.getElementsByClassName("tabcontent");
      for (i = 0; i < tabcontent.length; i++) {
         tabcontent[i].style.display = "none";
      }
      tablinks = document.getElementsByClassName("tablinks");
      for (i = 0; i < tablinks.length; i++) {
         tablinks[i].className = tablinks[i].className.replace("btn-info", "");
      }
      document.getElementById(cityName).style.display = "block";
      evt.currentTarget.className += " btn-info";
   }
   document.getElementById("defaultOpen").click();
</script>