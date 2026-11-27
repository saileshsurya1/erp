<?php 
  require_once('../../auth.php');
  require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible
  require_once('../../config.php'); 
  
    include_once('../../erp_reports/all_activity/function.php');

  function logSetPositionEditActivity($con, $record_id, $sts_dtls) {
    $module = "Master Data";
    $sub_module = "Module Approval";
    $sub_sub_module = "Set Position";
    $sub_sub_sub_module = "";
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $reqbyid = $_SESSION['ERP_SESS_ID'];
    $module_dtls = "master_module_approval/setposition_parallel/set_position_view.php?id=" . $record_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
  }

function getAllemployeedetailsUpdate($con, $employeeid, $selected = '', $isExcelExport = false)
{
    $option = '';

    // Fetch ALL employees by removing the "y.id = '$employeeid'" filter
    $empalldetails = mysqli_query($con, "
        SELECT x.id AS empID, x.position AS desig, y.id, y.fullname AS name, d.dept_name, x.employee_id, y.status 
        FROM hr_employee_service_register x 
        JOIN mstr_emp y ON x.emp_name = y.id 
        JOIN hr_department d ON x.department_id = d.id 
        WHERE x.ref_id = 0 
        
        UNION 
        
        SELECT x.id AS empID, x.position AS desig, y.id, y.fullname AS name, d.dept_name, x.employee_id, y.status 
        FROM hr_employee_service_register x 
        JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id 
        JOIN hr_department d ON x.department_id = d.id 
        WHERE x.ref_id <> 0
    ");

    if (!$empalldetails) {
        return "Error In getAllemployeedetailsUpdate function: " . mysqli_error($con);
    }

    // Determine target ID for pre-selection (favoring $selected, otherwise $employeeid)
    $targetSelect = (!empty($selected) || $selected === '0' || $selected === 0) ? $selected : $employeeid;

    // Add "Other" option (Select it if targetSelect is '0')
    $isOtherSelected = ($targetSelect == '0') ? 'selected' : '';
    $option .= '<option value="0" ' . $isOtherSelected . '>Other</option>';

    if (mysqli_num_rows($empalldetails) > 0) {

        while ($fetchqwerty = mysqli_fetch_object($empalldetails)) {

            // Format Employee Status
            $statusDisplay = '';
            if ($fetchqwerty->status == '0') {
                $statusDisplay = ' (Resigned Employee)';
            } elseif ($fetchqwerty->status == '1') {
                $statusDisplay = ' (Active Employee)';
            } elseif ($fetchqwerty->status == '2') {
                $statusDisplay = ' (Blocked Employee)';
            }

            // Construct Label
            $empDetails = $fetchqwerty->name .
                ' (' . $fetchqwerty->desig . ', ' .
                $fetchqwerty->dept_name . ', ' .
                $fetchqwerty->employee_id . ')' .
                $statusDisplay;

            // Check if this option should be selected
            $isSelected = ($targetSelect == $fetchqwerty->id) ? 'selected' : '';

            $option .= '<option value="' . $fetchqwerty->id . '" ' . $isSelected . '>' .
                $empDetails .
                '</option>';
        }
    }

    return $option;
}

  if(isset($_GET['id'])){
    $id = $_GET['id'];
    $get_data = mysqli_query($con,"SELECT * FROM module_set_position WHERE id = '$id'");
    if ($get_data->num_rows > 0) {
      while($fetch = mysqli_fetch_assoc($get_data)) {
        $position=$fetch['position'];
        $headname=$fetch['head_name'];
        $subprj=$fetch['sub_prj'];
        if ($fetch['abbreviation'] == "BH") {
          $table = 'module_bsns_unit';
        }else if ($fetch['abbreviation'] == "ZH") {
          $table = 'module_zone';
          $custype = "cust_type=zonal_head&";
        }else if ($fetch['abbreviation'] == "DH") {
          $table = 'hr_department';
          $custype = "cust_type=dept_head&";
        }else if ($fetch['abbreviation'] == "VH") {
          $table = 'hr_department';
          $custype = "cust_type=verti_head&";
        }else if ($fetch['abbreviation'] == "PM") {
          $table = 'prj_project';
          $custype = "cust_type=prj_mngr&";
        }else if ($fetch['abbreviation'] == "PI") {
          $table = 'prj_project';
          $custype = "cust_type=prj_ichrg&";
        }else if ($fetch['abbreviation'] == "SM") {
          $table = 'module_segment';
          $custype = "cust_type=seg_mngr&";
        }else if ($fetch['abbreviation'] == "FM") {
          $table = 'crmwtp_factory';
          $custype = "cust_type=fact_mngr&";
        }else if ($fetch['abbreviation'] == "LM") {
          $table = 'hr_location';
          $custype = "cust_type=loc_mngr&";
        }else if ($fetch['abbreviation'] == "OM") {
          $table = 'prj_organisation';
          $custype = "cust_type=om_mngr&";
        }
        // Unit //Zone // Dept. // Project
          $pos_table = mysqli_query($con,"SELECT * FROM ".$table." WHERE id ='".$fetch['position']."'");
          $fetch_pos = mysqli_fetch_object($pos_table);
        // Sub-Project
          $sbpos_table = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id ='".$fetch['sub_prj']."'");
          $fetch_sbpos = mysqli_fetch_object($sbpos_table);
        // Mstr_Emp
          $emp_table = mysqli_query($con,"SELECT * FROM mstr_emp WHERE id ='".$fetch['head_name']."'");
          $fetch_name = mysqli_fetch_object($emp_table);
          $created_by = mysqli_query($con,"SELECT * FROM mstr_emp WHERE id ='".$fetch['created_by']."'");
          $fetch_cby = mysqli_fetch_object($created_by);
        // Main Table (Position-Set)
          $con_date = mysqli_query($con,"SELECT * FROM module_set_position WHERE id = '$id'");
          $fetch_date = mysqli_fetch_object($con_date);
        // Menu Table (Menu Name)
         $menunm = mysqli_query($con, "SELECT menu_nme FROM master_menu WHERE id = '" . $fetch['menu_id'] . "'");
         $fetch_menu = mysqli_fetch_object($menunm);
      }
    } else {
      echo "No data found in the table";
    }
  }
//UPDATE Queries
   $updated_by = $_SESSION['ERP_SESS_ID'];// Updated by
   $updated_on = date('Y-m-d H:i:s');// Updated On 
   // Business Unit Update-qry
     if((isset($_POST['unitupdt']))){
       $buhname = $_POST['buhname'];
       $ipaddress = $_SERVER['REMOTE_ADDR'];
       $abbr = $_POST['abbr'];
       
            $select_prj_sprj = mysqli_query($con, "SELECT a.position,a.sub_prj,a.abbreviation FROM module_set_position AS a WHERE a.id = '$id'");
            $result = mysqli_fetch_object($select_prj_sprj);
            if($abbr == 'PM'){
            $check_manpower = mysqli_query($con, "SELECT a.id,b.id AS order_id,b.project_name,c.sp_name FROM prj_manpower AS a INNER JOIN prj_order AS b ON a.prj_id = b.id INNER JOIN prj_order_details AS c ON b.unique_id = c.unique_id WHERE b.project_name = '$result->position' AND c.sp_name = '$result->sub_prj'");
            $res = mysqli_fetch_object($check_manpower);
            $Reqcount = mysqli_num_rows($check_manpower);
            
                if ($Reqcount > 0) {
                //echo $add_manpower_hist = "INSERT INTO prj_manpwr_hist (`p_id`,`created_on`,`created_by`,`project_manager`,`msg`,`ip_address`) VALUES ('$res->id','$updated_on','$updated_by','$buhname','Update From Approval Matrix Set Position','$ipaddress')";exit;
                 $update_manpower = "UPDATE prj_manpower SET project_manager ='$buhname' , position_sts = '1'  WHERE id = '$res->id'";
                 $updt_sql =  mysqli_query($con, $update_manpower);
                 $add_manpower_hist = "INSERT INTO prj_manpwr_hist (`p_id`,`created_on`,`created_by`,`project_manager`,`msg`,`ip_address`) VALUES ('$res->order_id','$updated_on','$updated_by','$buhname','Update From Approval Matrix Set Position','$ipaddress')";
                 $add_hist_sql =  mysqli_query($con, $add_manpower_hist);
                }else{
                 $fetch_manpow_rec = mysqli_query($con,"SELECT b.id FROM prj_order AS b INNER JOIN prj_order_details AS c ON b.unique_id = c.unique_id WHERE b.project_name = '$result->position' AND c.sp_name = '$result->sub_prj'");
                 $res_manpow = mysqli_fetch_object($fetch_manpow_rec);
                 $add_manpower = "INSERT INTO prj_manpower (`prj_id`,`project_manager`,`created_on`,`status`,`position_sts`) VALUES ('$res_manpow->id','$buhname','$updated_on','1','1')";
                 $add_sql =  mysqli_query($con, $add_manpower);   
                 $last_req_id = mysqli_insert_id($con);
                 $add_manpower_hist = "INSERT INTO prj_manpwr_hist (`p_id`,`created_on`,`created_by`,`project_manager`,`msg`,`ip_address`) VALUES ('$res_manpow->id','$updated_on','$updated_by','$buhname','Added From Approval Matrix Set Position','$ipaddress')";
                 $add_hist_sql =  mysqli_query($con, $add_manpower_hist);
                }
            }

            if($abbr == 'VH'){
               $update_hr_vh = mysqli_query($con, "UPDATE hr_department SET vertical_head = '$buhname' WHERE `id`='$result->position'");
               
               $Update_Hr_DH = mysqli_query($con, "UPDATE hr_employee_service_register SET vertical_head = '$buhname' WHERE department_id = '$result->position' ");
               
               $updt_vh_new = mysqli_query($con, "UPDATE hr_assignment_promotion_archive_new t1 SET t1.vertical_hd = '".$buhname."' WHERE t1.department = ".$result->position." ");
            }
            if($abbr == 'DH'){
                $Update_Hr_DH = mysqli_query($con, "UPDATE hr_employee_service_register SET dept_head = '$buhname' WHERE department_id = '$result->position' ");
                
                $updt_dh_new = mysqli_query($con, "UPDATE hr_assignment_promotion_archive_new t1 SET t1.dept_head = '".$buhname."' WHERE t1.department = ".$result->position."  ");
            }

         
         $update = mysqli_query($con, "UPDATE module_set_position SET head_name='$buhname', updated_by='$updated_by', updated_on=NOW() WHERE `id`='$id'");
         $update_history = mysqli_query($con, "INSERT INTO module_set_position_records(set_posn_id,updated_by,msg,updated_on,status,ip_address) VALUES('$id','$updated_by','Updated From Approval Matrix Set Position','$updated_on','1','$ipaddress')");
         if($update){
           logSetPositionEditActivity($con, $id, $abbr . " Position Updated");
         }
         $existmsg = "Set_Head_Position_Updated_Successfully";
         echo"<script>";
         echo"document.location='set_position.php?".$custype."existmsg=".$existmsg."'";
         echo"</script>";
     }
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Edit Position : Suryam Group</title>
      <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
      <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css?v=<?php echo time(); ?>" rel="stylesheet" />
      <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
      <!-- SELECT 2 link -->
      <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <!-- script and css for search select box -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <!-- Bootstrap Core JavaScript -->
      <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!-- alert -->  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <!--Clock-->
      <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
      <script src="<?php echo SITE_URL; ?>/basic/js/emdsection.js"></script>
    <!-- SELECT 2() -->
      <script>
        $(document).ready(function() { $('#buhname').select2(); });
      </script> 
    <!-- JQuery Validation-->
      <script>
        $(document).ready(function () {
          //Input field validaton 
          $("#buh_id").click(function(){ 
            var uname = $("#uname").val();
            var hname = $("#hname").val();
            if(uname ==''){
              $("#unmsg").html("* Business Unit name can not be Blank");
              $("#errorun").show().delay(6000).fadeOut();
              $('#uname').css("border","1px solid #ec1313");
              $('#uname').focus();
              return false;
            }else if(hname ==''){
              $("#buhnamemsg").html("* Please Select a  Head");
              $("#errorbuhname").show().delay(6000).fadeOut();
              $('#buhname').css("border","1px solid #ec1313");
              $('#buhname').focus();
              return false;
            }else {
              return true;
            }
          });
        });
      </script>
   </head>
   <body>
      <div id="wrapper">
         <!-- Navigation -->
         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../../header.php'); // include Header Portion ?>
            <?php require_once('../../menu.php');  // include Menu Portion ?>
         </nav>
         <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="alert-success p-3 fw-bolder">UPDATE POSITION</h4>
                  </div>
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                     <button onClick='javascript:location.href="set_position.php"' class="btn btn-default">Back to List</button>
                  </div>
               </div>
               <div class="row">
                  <?php if (isset($_GET['existmsg'])){ ?>
                    <script>
                      swal.fire({
                        title: "Already Exist...!",
                        text: "You clicked the button!",
                        icon: "error"
                      });
                    </script>
                  <?php } ?>
              
                  <!-- Business Unit Head -->
                  <div id="buh" class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
                      <div class="form-row">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                          <div class="form-group"> 
                            <label for="abbr">Abbreviation:</label>
                            <input type="text" name="abbr" id="abbr" class= "form-control abbr" value="<?php
                              if(isset($_GET['id'])){
                                // if ($table == 'module_bsns_unit') {
                                //   echo $fetch_date->abbreviation;
                                // }
                                // else if($table == 'module_zone') {
                                //   echo $fetch_date->abbreviation;
                                // }
                                // else if($table == 'hr_department') {
                                //   echo $fetch_date->abbreviation;
                                // }
                                // else if($table == 'prj_project') {
                                //   echo $fetch_date->abbreviation;
                                // }
                                // else if($table == 'module_segment') {
                                //   echo $fetch_date->abbreviation;
                                // }
                                echo $fetch_date->abbreviation;
                              }
                            ?>" readonly>
                          </div>
                        </div>
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group"> 
                                 <label for="type">Position:</label>
                                 <input type="text" name="type" id="type" class= "form-control type" value="<?php
                                    if(isset($_GET['id'])){
                                      // if ($table == 'module_bsns_unit') {
                                      //   echo $fetch_date->type;
                                      // }
                                      // else if($table == 'module_zone') {
                                      //   echo $fetch_date->type;
                                      // }
                                      // else if($table == 'hr_department') {
                                      //   echo $fetch_date->type;
                                      // }
                                      // else if($table == 'prj_project') {
                                      //   echo $fetch_date->type;
                                      // }
                                      // else if($table == 'module_segment') {
                                      //   echo $fetch_date->type;
                                      // }
                                      echo $fetch_date->type;
                                    }
                                    ?>" readonly>
                              </div>
                           </div>
                           <?php
                            $id = $_GET['id'];
                            $get_data = mysqli_query($con,"SELECT * FROM module_set_position WHERE id = '$id'");
                            $fetch = mysqli_fetch_object($get_data);
                            if ($fetch->abbreviation == "OM") {  ?>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group"> 
                                 <label for="uname"><b>Menu Name :</b></label> 
                                 <input class="form-control uname" value="<?php
                                    if(isset($_GET['id'])){
                                      $get_menu_data = mysqli_query($con,"SELECT menu_nme FROM master_menu WHERE id = '$fetch->menu_id'");
                                      $fetch_mn = mysqli_fetch_object($get_menu_data);
                                      echo $fetch_mn->menu_nme;
                                    }
                                      ?>" disabled>   
                              </div>
                           </div>
                           <?php }
                           ?>
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group"> 
                                 <label for="uname"><b>Designated For :</b></label> 
                                 <input class="form-control uname" value="<?php
                                    if(isset($_GET['id'])){
                                      if ($table == 'module_bsns_unit') {
                                        echo $fetch_pos->unit_name;
                                      }
                                      else if($table == 'module_zone') {
                                        echo $fetch_pos->zone_name;
                                      }
                                      else if($table == 'hr_department') {
                                        echo $fetch_pos->dept_name;
                                      }
                                      else if($table == 'prj_project') {
                                        echo $fetch_pos->pname;
                                      }
                                    else if($table == 'module_segment') {
                                      echo $fetch_pos->segment_name;
                                    }
                                    else if($table == 'crmwtp_factory') {
                                      echo $fetch_pos->factory_name;
                                    }
                                    else if($table == 'hr_location') {
                                      echo $fetch_pos->lname;
                                    }
                                    else if($table == 'prj_organisation') {
                                      echo $fetch_pos->organisation;
                                    }
                                    }
                                      ?>" disabled>   
                              </div>
                           </div>
                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="buhname">Head Name:</label>
                                 <select name="buhname" id="buhname" class="form-control buhname" onfocusout="checkName(this)">
                                    <?php
                                      $employeeid = $fetch_date->head_name;
                                      if(isset($_GET['id'])){
                                        
                                        echo getAllemployeedetailsUpdate($con, $employeeid, $employeeid, $isExcelExport = false);
                                      }
                                      //echo getAllemployeedetailsUpdate($con, $employeeid, $employeeid, $isExcelExport = false);
                                    ?>
                                 </select>
                                 <div class="col-md-12" id="errorbuhname" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 11px;" id="buhnamemsg"></strong>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <input type="submit" name="unitupdt" id="buh_id" value="UPDATE POSITION" class="btn btn-success btn-mr-2">
                           </div>
                        </div>
                     </form>
                  </div>
               </div>
            </section>
         </div>
         <?php require_once('../../footer.php'); ?>
      </div>
      <script src="../../js/metisMenu.min.js"></script>
      <script src="../../js/startmin.js"></script>
   </body>
</html>