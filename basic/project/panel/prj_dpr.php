<?php
// Set appropriate headers to prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1.
header("Pragma: no-cache"); // HTTP 1.0.
header("Expires: 0"); // Proxies.
?>
<?php require_once "../../auth.php";
require_once "../../config.php";
include_once "../../workflownotif.php"; // Workflow Notification
include_once('../../approvalmatrixfunction.php'); /// dynamic approval
error_reporting(0);
 $menulink_url = 'project/panel/work_update/wp_approver_list.php';
 $menuid = getMenuById($con,$menulink_url);// provide menu id
$empid = $_SESSION["ERP_SESS_ID"];
$new_val = $_GET["value"];
$ip = $_SERVER['REMOTE_ADDR']; //-ip address

function compressAndMoveImage($sourcePath, $destinationPath)
{
    $info = getimagesize($sourcePath);

    if (isset($info['mime'])) {
        $img = null;

        if ($info['mime'] == "image/jpeg") {
            $img = imagecreatefromjpeg($sourcePath);
        } elseif ($info['mime'] == "image/png") {
            $img = imagecreatefrompng($sourcePath);
        }

        if (isset($img)) {
            imagejpeg($img, $destinationPath, 20);

            // Move the compressed image to the destination folder
            return true;
        }
    } 
}
if ($new_val == "YES") {
    $history = "-1";
    if (isset($_POST["dailysbmt"])) {
        // Add query
        $dpr_date = $_POST["dpr_date"];
        $uniquecd = date("YmdHmis");
        if ($_POST["pr_reading"] != "") {
            $asset_no = $_POST["asset_no"];
            $asset_name = $_POST["vechilename"];
            $vechileno = $_POST["vechileno"];
            $project_site = $_POST["project"];
            $date = $_POST["date"];
            $preading = $_POST["pr_reading"];
            $reading = $_POST["reading"];
            $id = $_POST["asset_id"];
            $updated_by = $_SESSION["ERP_SESS_ID"];
            $created_time = date("Y-m-d H:i:s");
              try {
                if ($_FILES['today_image']['name'] != '') {
                    $bflnm = pathinfo($_FILES['today_image']['name'], PATHINFO_FILENAME);
                    $bextn = pathinfo($_FILES['today_image']['name'], PATHINFO_EXTENSION);
                    $bdocsss = $_FILES['today_image']['name'];
                    $newFileNamesst = $uniquecd . '.' . $bdocsss;
                    $output_path = 'images/dpraset/' . $newFileNamesst;
                    // Process and compress the "before work" image
                    $compressedBeforeWorkImage = compressAndMoveImage($_FILES["today_image"]["tmp_name"], $output_path);
                }

                // Additional code for handling other image uploads and database insertions...

            } catch (Exception $e) {
                echo "Error: " . $e->getMessage();
                // You may want to redirect the user, display an error message, or handle it accordingly.
            }

             $sql34 = "INSERT INTO aset_vehicle_report (`aset_no`,`vname`, `vserial`,`date`,`location`,`pr_reading`,`reading`,`updated_by`, `asset_id`,`status`,`created_time`,`today_image`) VALUES ('$asset_no', '$asset_name','$vechileno', '$date', '$project_site', '$preading', '$reading','$updated_by','$id', '1','$created_time','$newFileNamesst')";
            $sql4 = mysqli_query($con, $sql34);
        }
        if (isset($_POST["store"]) && $_POST["store"] == "store") {
            if (
                $_SESSION["ChkGPS"] == 0 &&
                $_SESSION["ChkInter"] == 0 &&
                $_SESSION["ChkStop"] == 0
            ) {
                $dpr_value = "STORE";
                  $total = count($_POST["projectt"]);
for ($k = 0; $k < $total; $k++) {
    $projectt = $_POST["projectt"][$k];
    $godown = $_POST["godown"][$k];
    $sub_projectt = $_POST["sub_projt"][$k];
    $workdtlst = mysqli_real_escape_string($con, $_POST["workdtlst"][$k]);
    $materialreceivet = mysqli_real_escape_string($con, $_POST["materialreceivet"][$k]);
    $materialissuet = mysqli_real_escape_string($con, $_POST["materialissuet"][$k]);
    $prjproblemst = mysqli_real_escape_string($con, $_POST["prjproblemst"][$k]);
    $empid = $_SESSION["ERP_SESS_ID"];
    $created_on = date("Y-m-d H:i:s");

                 $newFileNamest = '';

    try {
        if ($_FILES['bfrwrkpict']['name'][$k] != '') {
            // Handle the image for each iteration independently
            $bflnm = pathinfo($_FILES['bfrwrkpict']['name'][$k], PATHINFO_FILENAME);
            $bextn = pathinfo($_FILES['bfrwrkpict']['name'][$k], PATHINFO_EXTENSION);
            $bdocs = $_FILES['bfrwrkpict']['name'][$k];
            $newFileNamest = $uniquecd . '.' . $bextn;
            $output_path = 'images/dpr/' . $newFileNamest;
            $compressedBeforeWorkImage = compressAndMoveImage($_FILES["bfrwrkpict"]["tmp_name"][$k], $output_path);
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
        exit;
    }

                     $insquery = "INSERT INTO `prj_dpr` (`dpr_date`, `dpr_value`, `godown`, `projectID`, `subprojectID`, `workdtls`, `prjproblems`, `materialreceive`, `materialissue`, `bfrwrkpic`, `created_by`, `created_on`)
                 VALUES ('$dpr_date','$dpr_value','$godown','$projectt','$sub_projectt', '$workdtlst', '$prjproblemst','$materialreceivet','$materialissuet', '$newFileNamest', '$empid', '$created_on')";

    $sql = mysqli_query($con, $insquery);
    $last_id = mysqli_insert_id($con);
                   if ($prjproblemst != "") {
        $created_date = date("Y-m-d H:i:s");
        $raised_by = $_SESSION["ERP_SESS_ID"];
        $sql3 = "INSERT INTO prj_dpr_problem (`dpr_id`, `raised_by`, `created_on`, `status`)
                 VALUES ('$last_id','$raised_by', '$created_date', '0')";
        $sql4 = mysqli_query($con, $sql3);

        // Insert coordinators
        if (isset($_POST['pcnm'][$k])) {
            $sup = count($_POST['pcnm'][$k]);
            for ($j = 0; $j < $sup; $j++) {
                 $coordinator_id = $_POST['pcnm'][$k][$j];
                $query = "INSERT INTO prj_dpr_cocodinator (dpr_id, co_ordinator_id) VALUES ('$last_id', '$coordinator_id')";
                $result = mysqli_query($con, $query);

                if (!$result) {
                    echo "Error inserting Coordinator ID " . $coordinator_id . ": " . mysqli_error($con);
                    exit;
                }
            }
        }
    }
                    if ($sql) {
                        echo '<script>location.href="view_prj_dpr.php"</script>';
                        $msg =
                            "<p style='color:#1578a5;'><strong>Daily Progress Report has been submitted</strong></p>";
                    } else {
                        echo '<script>location.href="view_prj_dpr.php"</script>';
                        $msg =
                            "<p style='color:#1578a5;'><strong>Daily Progress Report can't be submitted</strong></p>";
                    }
                    $ftch_god = mysqli_query(
                        $con,
                        "SELECT * FROM prj_inventory WHERE `id`= $godown AND status = '1'"
                    );
                    $ftch_g = mysqli_fetch_object($ftch_god);
                    $dprgod = $ftch_g->inventory_name;
                    $eqr = mysqli_query(
                        $con,
                        "SELECT created_on FROM `prj_dpr` WHERE `id`=" .
                            $last_id
                    );
                    $efqj = mysqli_fetch_object($eqr);
                    $dprdate = $efqj->created_on;
                    $eq = mysqli_query(
                        $con,
                        "SELECT * FROM `prj_project` WHERE `id`=" . $project
                    );
                    $efq = mysqli_fetch_object($eq);
                    $prj_name = $efq->pname;
                    $esq = mysqli_query(
                        $con,
                        "SELECT * FROM `prj_subproject` WHERE `id`=" .
                            $sub_project
                    );
                    $efqs = mysqli_fetch_object($esq);
                    $prj_names = $efqs->spname;
                    $ftchmstrdata = mysqli_query(
                        $con,
                        "SELECT y.id as empID, y.fullname as name ,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='6'  AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='6' AND  x.location_id=z.id AND z.loc_type='office')"
                    );
                    while ($rows = mysqli_fetch_object($ftchmstrdata)) {
                        $get_data[] = $rows->empID;
                    }
                    $get_data[] = "1";
                    $frstapprvr = implode(",", $get_data);

                    $status_type = "Added";

                    $notmsg =
                        "New DPR " .
                        $status_type .
                        " By " .
                        $_SESSION["ERP_SESS_FULLNAME"] .
                        " for Project " .
                        $prj_name .
                        " and SubProject " .
                        $prj_names .
                        "  on " .
                        $dprdate .
                        " for Godown " .
                        $dprgod;

                    sendWfnotification(
                        $con,
                        $notmsg,
                        $last_id,
                        "DPR Type Having STORE Work",
                        $project,
                        "",
                        $frstapprvr,
                        "project/panel/view_prj_dpr.php",
                        $empid
                    );

                    if ($prjproblemst != "") {
                        $notmsg =
                            "A new DPR Problem " .
                            $status_type .
                            " By " .
                            $_SESSION["ERP_SESS_FULLNAME"] .
                            " for Project " .
                            $prj_name;
                        sendWfnotification(
                            $con,
                            $notmsg,
                            $last_id,
                            "PROJECT DPR PROBLEMS",
                            $project,
                            "",
                            $frstapprvr,
                            "project/panel/view_problem_dpr.php",
                            $empid
                        );
                    }
                }
            } else {
                echo '<script>location.href="my_dpr_check.php"
                            alert("Please Give the GPS/Internet off and Unplanned Stoppage Details First");
                             </script>';
            }
        }
        if (isset($_POST["sitevisit"]) && $_POST["sitevisit"] == "sitevisit") {
            if (
                $_SESSION["ChkGPS"] == 0 &&
                $_SESSION["ChkInter"] == 0 &&
                $_SESSION["ChkStop"] == 0
            ) {
                $dpr_value = "YES";
                $total = count($_POST["projects"]);
                $k = 0;
                for ($j = 0; $j < $total; $j++) {
                    $projects = $_POST["projects"][$j];
                    $sub_projects = $_POST["sub_projs"][$j];
                    $sids = mysqli_real_escape_string($con, $_POST["sids"][$j]);
                    $dids = mysqli_real_escape_string($con, $_POST["dids"][$j]);
                    $bids = mysqli_real_escape_string($con, $_POST["bids"][$j]);
                    $gids = mysqli_real_escape_string($con, $_POST["gids"][$j]);

                    $vids = mysqli_real_escape_string($con, $_POST["vids"][$j]);

                    $hids = mysqli_real_escape_string($con, $_POST["hids"][$j]);

                    $prjproblemss = mysqli_real_escape_string(
                        $con,
                        $_POST["prjproblemss"][$j]
                    );

                    $workdtlss = mysqli_real_escape_string(
                        $con,
                        $_POST["workdtlss"][$j]
                    );

                    $work_remark = mysqli_real_escape_string(
                        $con,
                        $_POST["work_remark"][$j]
                    );

                    $empid = $_SESSION["ERP_SESS_ID"];

                    $created_on = date("Y-m-d H:i:s");

                     try {
    if ($_FILES['bfrwrkpics']['name'][$j] != '') {
        $bflnm = pathinfo($_FILES['bfrwrkpics']['name'][$j], PATHINFO_FILENAME);
        $bextn = pathinfo($_FILES['bfrwrkpics']['name'][$j], PATHINFO_EXTENSION);
        $bdocs = $_FILES['bfrwrkpics']['name'][$j];
        $newFileName = $uniquecd . '.' . $bdocs;
        $output_path = 'images/dpr/' . $newFileName;
        // Process and compress the "before work" image
        $compressedBeforeWorkImage = compressAndMoveImage($_FILES["bfrwrkpics"]["tmp_name"][$j], $output_path);
    }

    // Additional code for handling other image uploads and database insertions...

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    // You may want to redirect the user, display an error message, or handle it accordingly.
}

                try {
    if ($_FILES['aftrwrkpics']['name'][$j] != '') {
        $aflnm = pathinfo($_FILES['aftrwrkpics']['name'][$j], PATHINFO_FILENAME);
        $aextn = pathinfo($_FILES['aftrwrkpics']['name'][$j], PATHINFO_EXTENSION);
        $adocs = $_FILES['aftrwrkpics']['name'][$j];
        $newFileNamess = $uniquecd . '.' . $adocs;
        $output_path = 'images/dpr/' . $newFileNamess;

        // Process and compress the "after work" image
        $compressedAfterWorkImage = compressAndMoveImage($_FILES["aftrwrkpics"]["tmp_name"][$j], $output_path);
    }

    // Additional code for handling other image uploads and database insertions...

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    // You may want to redirect the user, display an error message, or handle it accordingly.
}

                    $total_unit = $_POST["total_unit"][$j];

                    $wrkng_unit = $_POST["wrkng_unit"][$j];

                    $sub_work = $_POST["sub_work"][$j];

                    $vendor_name = $_POST["vendor_name"][$j];

                    $jo_no = $_POST["jo_no"][$j];
                    $sub_work_new = $_POST["sub_work_new"][$j];

                     $vendor_name_new = $_POST["vendor_name_new"][$j];

                   $jo_no_new = $_POST["jo_no_new"][$j];
                    $work_remark_new = mysqli_real_escape_string(
                        $con,
                        $_POST["work_remark_new"][$j]
                    );
                    $no_of_labour = mysqli_real_escape_string(
                        $con,
                        $_POST["no_of_labour"][$j]
                    );

                    //$compl_vendor = mysqli_real_escape_string($con, $_POST['compl_vendor'][$j]);

                    $work_value = mysqli_real_escape_string(
                        $con,
                        $_POST["work_value"][$j]
                    );

                    $work_percent = mysqli_real_escape_string(
                        $con,
                        $_POST["work_percent"][$j]
                    );

                    $habi_work_percent = mysqli_real_escape_string(
                        $con,
                        $_POST["totalwork_percent"][$j]
                    );

                    $activity = $_POST["activity"][$j];

                    if ($activity == "Completed") {
                        $cmpl_dt = date("Y-m-d H:i:s");

                        $cmplt_unit = $wrkng_unit;
                    } else {
                        $cmpl_dt = "";

                        $cmplt_unit = "0";
                    }

                    $work_remark = mysqli_real_escape_string(
                        $con,
                        $_POST["work_remark"][$j]
                    );


                $insquery = "INSERT INTO `prj_dpr` (`dpr_date`,`dpr_value`,`projectID`,`subprojectID`,`prjproblems`,`sid`, `did`, `bid`, `gid`, `vid`,`hid`, `workdtls`, `bfrwrkpic`, `aftrwrkpic`, `created_by`, `created_on`) VALUES ('$dpr_date','$dpr_value','$projects','$sub_projects','$prjproblemss','$sids', '$dids', '$bids', '$gids', '$vids', '$hids', '$workdtlss', '$newFileName', '$newFileNamess', '$empid', '$created_on')";

                    $sql = mysqli_query($con, $insquery);

                    $last_id = mysqli_insert_id($con);

                    if ($prjproblemss != "") {
                        $created_date = date("Y-m-d H:i:s");

                        $raised_by = $_SESSION["ERP_SESS_ID"];

                        $sql3 = "INSERT INTO prj_dpr_problem (`dpr_id`,`raised_by`, `created_on`,`status`) VALUES ('$last_id','$raised_by', '$created_date', '0')";

                        $sql4 = mysqli_query($con, $sql3);
                        if (isset($_POST['pcnm'])) {
    // Get the number of selected coordinators
     $sup = count($_POST['pcnm']);
    
    // Loop through each selected coordinator and insert into the database
    for ($k = 0; $k < $sup; $k++) {
        // Get the coordinator ID at the current loop iteration
        $coordinator_id = $_POST['pcnm'][$k];

        // Debug: Check each coordinator ID before insertion
        echo "Inserting Coordinator ID: " . $coordinator_id . "<br>";

        // Prepare SQL query to insert the individual coordinator ID
        $query = "INSERT INTO prj_dpr_cocodinator (dpr_id, co_ordinator_id) VALUES ('$last_id', '$coordinator_id')";

        // Execute the query
        $result = mysqli_query($con, $query);

        // Debug: Check if the query was successful
        if ($result) {
            echo "Coordinator ID " . $coordinator_id . " inserted successfully.<br>";
        } else {
            echo "Error inserting Coordinator ID " . $coordinator_id . ": " . mysqli_error($con) . "<br>";exit;
        }
    }
}

                    }
                 if (isset($_POST["wrkupdtno"], $work_value,$work_percent) && $_POST["wrkupdtno"] == "wrkupdtno" && $work_value == "" && $work_percent == "") {
                        $empid = $_SESSION["ERP_SESS_ID"];
                        $remarks = "";
                        //   $dpr_value = 'yes';
                        $created_on = date("Y-m-d H:i:s");
                        $random = date("Ymdhis");
                        $pmngr = count($_POST["pmid"]);

                        for ($n = 0; $n < $pmngr; $n++) {
                            $pmid = $_POST["pmid"][$n];

                            $query = "INSERT INTO `prj_dpr_pm` (`pmid`, `created_on`, `status`, `unique_id`) VALUES ('$pmid', '$created_on', '1', '$random')";

                            $sql = mysqli_query($con, $query);
                        }
                       
                        $queryd = "INSERT INTO `prj_dpr_work` (`report_submit_by`, `dpr_value`,`last_dpr_id`, `remarks`, `created_on`, `status`, `unique_id`,`having_wu`) VALUES ('$empid', 'yes','$last_id','$remarks', '$created_on', '1', '$random','No')";

                        $sqld = mysqli_query($con, $queryd);
                        $lastdpr_id = mysqli_insert_id($con);
                        $inssub = mysqli_query(
                            $con,
                            "INSERT INTO `prj_dpr_subwork` (`dprwrk_id`,`project_name`, `sub_prj_id`,`did`,`bid`,`gid`,`vid`,`habitat`, `total_unit`, `cmplt_unit`, `wrkng_unit`, `sub_work`, `vendor_name`,`jo_no`, `no_of_labour`, `work_value`, `work_percent`, `habi_work_percent`,`activity`, `cmpl_dt`, `work_remark`, `unique_id`, `status`, `created_on`) VALUES ('$lastdpr_id','$projects', '$sub_projects', '$dids','$bids','$gids','$vids','$hids', '$total_unit', '$cmplt_unit', '0', '$sub_work_new', '$vendor_name_new','$jo_no_new', '0', '$work_value', '$work_percent','$habi_work_percent', '$activity', '$cmpl_dt', '$work_remark_new', '$random', '1', '$created_on') "
                        );     
                    }
        if (isset($_POST["wrkupdt"]) && $_POST["wrkupdt"] == "wrkupdt") {
              if (isset($sub_work, $vendor_name, $jo_no, $work_value) && $sub_work !== "" && $vendor_name !== "" && $jo_no !== "" && $work_value !== "") {                        $empid = $_SESSION["ERP_SESS_ID"];

                        $remarks = "";

                        //   $dpr_value = 'yes';

                        $created_on = date("Y-m-d H:i:s");

                        $random = date("Ymdhis");

                        $pmngr = count($_POST["pmid"]);

                        for ($n = 0; $n < $pmngr; $n++) {
                            $pmid = $_POST["pmid"][$n];

                            $query = "INSERT INTO `prj_dpr_pm` (`pmid`, `created_on`, `status`, `unique_id`) VALUES ('$pmid', '$created_on', '1', '$random')";

                            $sql = mysqli_query($con, $query);
                        }
                       
                        $queryd = "INSERT INTO `prj_dpr_work` (`report_submit_by`, `dpr_value`,`last_dpr_id`, `remarks`, `created_on`, `status`, `unique_id`,`having_wu`) VALUES ('$empid', 'yes','$last_id','$remarks', '$created_on', '1', '$random','Yes')";

                        $sqld = mysqli_query($con, $queryd);
                        $lastdpr_id = mysqli_insert_id($con);
                        $inssub = mysqli_query(
                            $con,
                            "INSERT INTO `prj_dpr_subwork` (`dprwrk_id`,`project_name`, `sub_prj_id`,`did`,`bid`,`gid`,`vid`,`habitat`, `total_unit`, `cmplt_unit`, `wrkng_unit`, `sub_work`, `vendor_name`,`jo_no`, `no_of_labour`, `work_value`, `work_percent`, `habi_work_percent`,`activity`, `cmpl_dt`, `work_remark`, `unique_id`, `status`, `created_on`) VALUES ('$lastdpr_id','$projects', '$sub_projects', '$dids','$bids','$gids','$vids','$hids', '$total_unit', '$cmplt_unit', '$wrkng_unit', '$sub_work', '$vendor_name','$jo_no', '$no_of_labour', '$work_value', '$work_percent','$habi_work_percent', 'Completed', '$cmpl_dt', '$work_remark', '$random', '1', '$created_on') "
                        );
                         $lbrwwork = $j+1;
                          $labwork = 'lbr_name'.$lbrwwork;
                         $nooflab = count($_POST[$labwork]);
                        for ($s = 0; $s < $nooflab; $s++) {
                                 $lbr_name = $_POST[$labwork][$s];
                                 $lbr_number = $_POST['lbr_number'.$lbrwwork][$s];
                                  $lbr_query = "INSERT INTO `prj_dpr_labour_details` (`dpr_id`,`wrkupdt_id`, `created_time`, `status`, `unique_id`,`no_of_lbr`,`labour_name`,`labour_contact`,`dpr_by`) VALUES ('$last_id','$lastdpr_id', '$created_on', '1', '$random','$no_of_labour','$lbr_name','$lbr_number','$empid')";

                                $lbr_sql = mysqli_query($con, $lbr_query);
                            }
                            $stcntwork = $j+1;
                           $matwork = 'material'.$stcntwork;
                           $cnt = count($_POST[$matwork]);   
       for($i=0; $i < $cnt; $i++){
         $material_name = $_POST[$matwork][$i];
        $uom = mysqli_real_escape_string($con,$_POST['uom'.$stcntwork][$i]);
         // $used_quantity = mysqli_real_escape_string($con,$_POST['ttl_qty'][$i]);
          $used_quantity = mysqli_real_escape_string($con,$_POST['used_quantity'.$stcntwork][$i]);
        $quantity_dmg = mysqli_real_escape_string($con,$_POST['quantity_dmg'.$stcntwork][$i]);
        $theft_qty = mysqli_real_escape_string($con,$_POST['theft_qty'.$stcntwork][$i]);
        $pndng_qty = mysqli_real_escape_string($con,$_POST['pndng_qty'.$stcntwork][$i]);
        $mat_lpp = mysqli_real_escape_string($con,$_POST['mat_lpp'.$stcntwork][$i]);
        $url= $_SERVER['HTTP_HOST'];    
        $url.= $_SERVER['REQUEST_URI'];
        if($material_name!='' && $uom !=''){
          $new_queryss = "INSERT INTO `prj_dpr_material` (`lastdpr_id`,`sub_work`,`material_name`, `uom`, `used_quantity`, `quantity_dmg`, `theft_qty`, `pndng_qty`, `unique_id`, `status`, `created_on`,`mat_lpp`) VALUES ('$lastdpr_id','$sub_work','$material_name', '$uom', '$used_quantity', '$quantity_dmg', '$theft_qty', '$pndng_qty', '$random', '1', '$created_on','$mat_lpp')";
          $new_sqlss = mysqli_query($con, $new_queryss);
                               if($used_quantity!='0'){
                                 $vendor_stock=mysqli_query($con,"INSERT INTO prj_vendor_material_transaction_svp(transac_material, transac_date, transac_receivedQty, transac_issuedQty, 
              transac_with, transac_withType, transac_withProject, transac_withSubProject,transac_withBMS, transac_withOrganisation, transac_store, 
              transac_organisation, transac_project, transac_subProject,transac_BMS, transac_refNo, transac_category, transac_raisedBy, transac_approvedBy, 
              transac_createdBy, transac_createdAt, transac_createdFrom) 
              VALUES ('$material_name','$created_on','0','$used_quantity','DPR','DPR','$projects','$sub_projects','$sub_work','','$vendor_name','','$projects','$sub_projects','$sub_work','$random','Material Used In dpr','$empid','$empid','$empid','$created_on','$url')");
                             }if($quantity_dmg!='0'){
                    $vendor_stocks=mysqli_query($con,"INSERT INTO prj_vendor_material_transaction_svp(transac_material, transac_date, transac_receivedQty, transac_issuedQty, 
              transac_with, transac_withType, transac_withProject, transac_withSubProject,transac_withBMS, transac_withOrganisation, transac_store, 
              transac_organisation, transac_project, transac_subProject,transac_BMS, transac_refNo, transac_category, transac_raisedBy, transac_approvedBy, 
              transac_createdBy, transac_createdAt, transac_createdFrom) 
              VALUES ('$material_name','$created_on','0','$quantity_dmg','DPR','DPR','$projects','$sub_projects','$sub_work','','$vendor_name','','$projects','$sub_projects','$sub_work','$random','Material Damage','$empid','$empid','$empid','$created_on','$url')");
                }if($theft_qty!='0'){
                    $vendor_stockss=mysqli_query($con,"INSERT INTO prj_vendor_material_transaction_svp(transac_material, transac_date, transac_receivedQty, transac_issuedQty, 
              transac_with, transac_withType, transac_withProject, transac_withSubProject,transac_withBMS, transac_withOrganisation, transac_store, 
              transac_organisation, transac_project, transac_subProject,transac_BMS, transac_refNo, transac_category, transac_raisedBy, transac_approvedBy, 
              transac_createdBy, transac_createdAt, transac_createdFrom) 
              VALUES ('$material_name','$created_on','0','$theft_qty','DPR','DPR','$projects','$sub_projects','$sub_work','','$vendor_name','','$projects','$sub_projects','$sub_work','$random','Material in Theft','$empid','$empid','$empid','$created_on','$url')");
                }
            }
        }
    }
                        $nameWithoutSpaces = str_replace(' ', '', $hids);
                        $choose_mat =
                            "choose_mat" . $nameWithoutSpaces . $vendor_name . $sub_work;

                        if(isset($_POST[$choose_mat])) {
                            $nm = count($_POST[$choose_mat]);

                            for ($i = 0; $i < $nm; $i++) {
                                $numat = $_POST[$choose_mat][$i];

                                $material_name = mysqli_real_escape_string(
                                    $con,
                                    $_POST["material_name$numat"]
                                );

                                $uom = mysqli_real_escape_string(
                                    $con,
                                    $_POST["uom$numat"]
                                );

                                $used_quantity = mysqli_real_escape_string(
                                    $con,
                                    $_POST["used_quantity$numat"]
                                );

                                $quantity_dmg = mysqli_real_escape_string(
                                    $con,
                                    $_POST["quantity_dmg$numat"]
                                );

                                $theft_qty = mysqli_real_escape_string(
                                    $con,
                                    $_POST["theft_qty$numat"]
                                );

                                $pndng_qty = mysqli_real_escape_string(
                                    $con,
                                    $_POST["pndng_qty$numat"]
                                );
                                $mat_lpp = mysqli_real_escape_string($con,$_POST["mat_lpp$numat"]);

                               $url= $_SERVER['HTTP_HOST'];    
                                $url.= $_SERVER['REQUEST_URI'];
                             $new_query = "INSERT INTO `prj_dpr_material` (`lastdpr_id`,`sub_work`,`material_name`, `uom`, `used_quantity`, `quantity_dmg`, `theft_qty`, `pndng_qty`, `unique_id`, `status`, `created_on`,`mat_lpp`) VALUES ('$lastdpr_id','$sub_work','$material_name', '$uom', '$used_quantity', '$quantity_dmg', '$theft_qty', '$pndng_qty', '$random', '1', '$created_on','$mat_lpp')";

                                $new_sql = mysqli_query($con, $new_query);
                                if($used_quantity!='0'){
                                 $vendor_stock=mysqli_query($con,"INSERT INTO prj_vendor_material_transaction_svp(transac_material, transac_date, transac_receivedQty, transac_issuedQty, 
              transac_with, transac_withType, transac_withProject, transac_withSubProject,transac_withBMS, transac_withOrganisation, transac_store, 
              transac_organisation, transac_project, transac_subProject,transac_BMS, transac_refNo, transac_category, transac_raisedBy, transac_approvedBy, 
              transac_createdBy, transac_createdAt, transac_createdFrom) 
              VALUES ('$material_name','$created_on','0','$used_quantity','DPR','DPR','$projects','$sub_projects','$sub_work','','$vendor_name','','$projects','$sub_projects','$sub_work','$random','Material Used In dpr','$empid','$empid','$empid','$created_on','$url')");
                             }if($quantity_dmg!='0'){
                    $vendor_stocks=mysqli_query($con,"INSERT INTO prj_vendor_material_transaction_svp(transac_material, transac_date, transac_receivedQty, transac_issuedQty, 
              transac_with, transac_withType, transac_withProject, transac_withSubProject,transac_withBMS, transac_withOrganisation, transac_store, 
              transac_organisation, transac_project, transac_subProject,transac_BMS, transac_refNo, transac_category, transac_raisedBy, transac_approvedBy, 
              transac_createdBy, transac_createdAt, transac_createdFrom) 
              VALUES ('$material_name','$created_on','0','$quantity_dmg','DPR','DPR','$projects','$sub_projects','$sub_work','','$vendor_name','','$projects','$sub_projects','$sub_work','$random','Material Damage','$empid','$empid','$empid','$created_on','$url')");
                }if($theft_qty!='0'){
                    $vendor_stockss=mysqli_query($con,"INSERT INTO prj_vendor_material_transaction_svp(transac_material, transac_date, transac_receivedQty, transac_issuedQty, 
              transac_with, transac_withType, transac_withProject, transac_withSubProject,transac_withBMS, transac_withOrganisation, transac_store, 
              transac_organisation, transac_project, transac_subProject,transac_BMS, transac_refNo, transac_category, transac_raisedBy, transac_approvedBy, 
              transac_createdBy, transac_createdAt, transac_createdFrom) 
              VALUES ('$material_name','$created_on','0','$theft_qty','DPR','DPR','$projects','$sub_projects','$sub_work','','$vendor_name','','$projects','$sub_projects','$sub_work','$random','Material in Theft','$empid','$empid','$empid','$created_on','$url')");
                }
                            }
                        }

                        $pm = count($_POST["pmid"]);

                        for ($l = 0; $l < $pm; $l++) {
                            $pmid = $_POST["pmid"][$l];

                            $approveins = mysqli_query(
                                $con,
                                "INSERT INTO `prj_dpr_approval` (`unique_id`, `pmid`, `approve`, `created_on`, `status`) VALUES ('$random', '$pmid', '0', '$created_on', '1')"
                            );
                        }
                     $deptid = getdeptid($con, $empid);
                           $squeryl = mysqli_query(
                            $con,
                            "INSERT INTO `prj_dpr_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`,`remark`,`apvl_stage`,`ip_address`,`dpr_id`) VALUES ('$random','Request Raised Successfully','$empid','$created_on','0','Raised','0','$ip','$lastdpr_id')"
                        );
                    }

                    if ($sql) {
                        echo '<script>location.href="view_prj_dpr.php"</script>';

                        $msg =
                            "<p style='color:#1578a5;'><strong>Daily Progress Report has been submitted</strong></p>";
                    } else {
                        echo '<script>location.href="view_prj_dpr.php"</script>';

                        $msg =
                            "<p style='color:#1578a5;'><strong>Daily Progress Report can't be submitted</strong></p>";
                    }

                    $eqr = mysqli_query(
                        $con,
                        "SELECT created_on FROM `prj_dpr` WHERE `id`=" .
                            $last_id
                    );

                    $efqj = mysqli_fetch_object($eqr);

                    $dprdate = $efqj->created_on;

                    $eq = mysqli_query(
                        $con,
                        "SELECT * FROM `prj_project` WHERE `id`=" . $projects
                    );

                    $efq = mysqli_fetch_object($eq);

                    $prj_name = $efq->pname;

                    $esq = mysqli_query(
                        $con,
                        "SELECT * FROM `prj_subproject` WHERE `id`=" .
                            $sub_projects
                    );

                    $efqs = mysqli_fetch_object($esq);

                    $prj_names = $efqs->spname;

                    $ftchmstrdata = mysqli_query(
                        $con,
                        "SELECT y.id as empID, y.fullname as name ,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='6'  AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='6' AND  x.location_id=z.id AND z.loc_type='office')"
                    );

                    while ($rows = mysqli_fetch_object($ftchmstrdata)) {
                        $get_data[] = $rows->empID;
                    }

                    $get_data[] = "1";

                    $frstapprvr = implode(",", $get_data);

                    $status_type = "Added";

                    $notmsg =
                        "New DPR " .
                        $status_type .
                        " By " .
                        $_SESSION["ERP_SESS_FULLNAME"] .
                        " for Project " .
                        $prj_name .
                        " and SubProject " .
                        $prj_names .
                        "  on " .
                        $dprdate;

                    sendWfnotification(
                        $con,
                        $notmsg,
                        $last_id,
                        "DPR Type SITEVISIT Work",
                        $project,
                        "",
                        $frstapprvr,
                        "project/panel/view_prj_dpr.php",
                        $empid
                    );
                    $sql_fetch = mysqli_query($con,"SELECT prj_dpr_work.approve,prj_dpr_work.apprv_stage,prj_dpr_work.report_submit_by,prj_project.pname,prj_subproject.spname,prj_dpr_subwork.habitat,prj_dpr_subwork.project_name,prj_dpr_subwork.sub_prj_id,prj_dpr_subwork.work_value FROM `prj_dpr_work`  INNER JOIN prj_dpr_subwork ON prj_dpr_work.unique_id=prj_dpr_subwork.unique_id AND prj_dpr_work.`id`= prj_dpr_subwork.dprwrk_id INNER JOIN prj_project ON prj_dpr_subwork.project_name=prj_project.id INNER JOIN prj_subproject ON prj_dpr_subwork.`project_name`=prj_subproject.id WHERE prj_dpr_work.`id` = '$lastdpr_id'");
            $fetch = mysqli_fetch_object($sql_fetch);
            $status_apvl = $fetch->approve;
            $stage_no1 = $fetch->apprv_stage;
            $project_nm = $fetch->project_name;
            $subproject_nm = $fetch->sub_prj_id;
            $value=$fetch->work_value;
            //- employee name
            $empName = getEmpByName($con,$fetch->report_submit_by); 
            $approve_datess = date('d-m-Y');
            $empids = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$empid' ");
            $ftchempid = mysqli_fetch_object($empids);
            $empName = $ftchempid->fullname;
            $get_tbl="prj_dpr_aprrove";
            $frngky="dpr_id";
            $main_id_ss="id";
            $frntbl_app="approve_by";
            $frntbl_sts="status";
            $frntbl_stg="apvl_stage";
            $employeeid = getapprover($con, $menuid, $stage_no1, $status_apvl,$project_nm,$subproject_nm, $deptid,$value,$empid,$get_tbl,$frngky,$lastdpr_id,$frntbl_sts, $frntbl_stg,$frntbl_app);

            $approver_ids = explode(',', $employeeid);
                                    $notificationmsg = "New Work update for Project: " . $prj_name . " and sub project: " . $prj_names . " Habitat:" . $hids . " and created on date:" . $approve_datess . " Work update by:" . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for approval from your Side";
                        foreach ($approver_ids as $approver_id) {
                            saveNotice($con, $lastdpr_id, "Work Update", "", "project/panel/work_update/wp_approver_list.php", "", $notificationmsg, $approver_id, $prsnid, $created_on);
                        }
                    if ($prjproblemss != "") {
                        $notmsg =
                            "A new DPR Problem " .
                            $status_type .
                            " By " .
                            $_SESSION["ERP_SESS_FULLNAME"] .
                            " for Project " .
                            $prj_name;
                        sendWfnotification(
                            $con,
                            $notmsg,
                            $last_id,
                            "PROJECT DPR PROBLEMS",
                            $project,
                            "",
                            $frstapprvr,
                            "project/panel/view_problem_dpr.php",
                            $empid
                        );
                    }
                }
            } else {
                echo '<script>location.href="my_dpr_check.php"
                alert("Please Give the GPS/Internet off and Unplanned Stoppage Details First");
                </script>';
            }
        }
    }
}
?>
<?php
$new_val = $_GET["value"];

if ($new_val == "NO") {
    $history = "-1";

    if (isset($_POST["dailysbmt"])) {
        // Add query

        $empid = $_SESSION["ERP_SESS_ID"];

        $dpr_date = $_POST["dpr_date"];
        $projectsst = $_POST["projectsst"];
        $subprojectsst = $_POST["sub_projsst"];
        $dpr_value = $_GET["value"];

        $created_on = date("Y-m-d H:i:s");

        $workdtls = $_POST["workdtls"];

        $created_on = date("Y-m-d H:i:s");

        $queryd = "INSERT INTO `prj_dpr` (`dpr_date`,`projectID`,`subprojectID`,`dpr_value`,`workdtls`,`created_by`,`created_on`) VALUES ('$dpr_date','$projectsst','$subprojectsst','$dpr_value','$workdtls','$empid','$created_on')";

        $sqld = mysqli_query($con, $queryd);

        $last_id = mysqli_insert_id($con);

        if ($sqld) {
            echo '<script>location.href="view_prj_dpr.php"</script>';

            $msg =
                "<p style='color:#1578a5;'><strong>Daily Progress Report has been submitted</strong></p>";
        } else {
            echo '<script>location.href="view_prj_dpr.php"</script>';

            $msg =
                "<p style='color:#1578a5;'><strong>Daily Progress Report can't be submitted</strong></p>";
        }

        $eqr = mysqli_query(
            $con,
            "SELECT created_on FROM `prj_dpr` WHERE `id`=" . $last_id
        );

        $efqj = mysqli_fetch_object($eqr);

        $dprdate = $efqj->created_on;

        $ftchmstrdata = mysqli_query(
            $con,
            "SELECT y.id as empID, y.fullname as name ,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='6'  AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='6' AND  x.location_id=z.id AND z.loc_type='office')"
        );

        while ($rows = mysqli_fetch_object($ftchmstrdata)) {
            $get_data[] = $rows->empID;
        }

        $get_data[] = "1";

        $frstapprvr = implode(",", $get_data);

        $status_type = "Added";

        $notmsg =
            "New DPR " .
            $status_type .
            " By " .
            $_SESSION["ERP_SESS_FULLNAME"] .
            "  on " .
            $dprdate;

        sendWfnotification(
            $con,
            $notmsg,
            $last_id,
            "DPR Type Having No Work",
            $dpr_date,
            "",
            $frstapprvr,
            "project/panel/view_prj_dpr.php",
            $empid
        );
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> <?php if(isset($_GET['id'])) { echo "Daily Progress Report :"; } else { echo "Daily Progress Report :" ;} ?> : Suryam Group </title>
    <link rel="stylesheet" type="text/css" href="../../css/custom-menu.css">
    <!-- Bootstrap Core CSS -->
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="../../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="../../css/timeline.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">
    <!-- Morris Charts CSS -->
    <link href="../../css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <!-- <script src="../js/bootstrap.min.js"></script> -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <!--Clock-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="../../js/clock.js" type="text/javascript"></script>
    <style>
      label {
        text-align: center;
      }
    </style>
    <style>
    .input-pair {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }
    .input-pair label {
        margin-right: 10px;
    }
    .input-pair input {
        flex: 1;
    }
</style>
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
        <script> 
            $(document).ready(function() {
             startclock();
                 })
        </script> 
        <script type = "text/javascript"> 
            $(document).ready(function() {
                $('#site_pic').change(function() {
                var fp = $("#site_pic");
                var lg = fp[0].files.length; // get length
                var items = fp[0].files;
                var fileSize = 0;
                if (lg > 0) {
                    for (var i = 0; i < lg; i++) {
                        fileSize = fileSize + items[i].size; // get file size
                    }
                    if (fileSize > 600000) {
                        alert('Image size must not be more than 600 KB');
                        $('#site_pic').val('');
                    }
                }
                });
                }); 
        </script> 
        <script> function sum() {
                var from_date = document.getElementById('datepicker').value;
                if (from_date != '') {
                    $.ajax({
                        url: "daily_travel.php",
                        data: {
                            s_d: from_date
                        },
                        type: 'POST',
                        success: function(data) {
                            var sd = $.trim(data);
                            $("#vn2").html(sd);
                        }
                    });
                }
                } 
            </script> 
            <script type = "text/javascript"> 
                $(document).ready(function() {
                $(".newAdd2").hide();
                $("#store").click(function() {
                $(".newAdd2").toggle();
                });
                }); 
            </script> 
            <script type = "text/javascript"> 
                $(document).ready(function() {
                $(".newAdd3").hide();
                $("#sitevisit").click(function() {
                $(".newAdd3").toggle();
                });
                }); 
            </script>
            </head>
            <body>
<div id="wrapper">
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
        <?php require_once('../../header.php'); // include Header Portion ?>
        <?php require_once('../../menu.php'); // include Menu Portion ?>
    </nav>
<div id="page-wrapper">
      <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
              <h3 class="alert-success p-3"><b><?php if(isset($_GET['id'])) { echo "Update Daily Progress Report :"; } else { echo "Add Daily Progress Report :" ;} ?></b></h3>
              <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the daily progress report.</span><br>
          </div>
      </div>
      <div class="row">
          <span style="float:right;">
              <button onClick='javascript:location.href="view_prj_dpr.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
          </span>
          <?php 
              if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
          ?>
              <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">



                   <?php
                   $new = $_GET["value"];

                   if ($new == "YES") {
                       $slid = $_SESSION["ERP_SESS_ID"];

                       $qry = mysqli_query(
                           $con,
                           "SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'"
                       );

                       $res = mysqli_fetch_object($qry);

                       $m_ref = $res->mstr_ref_id;

                       if ($m_ref == 0) {
                           $ftchmstrdata = mysqli_query(
                               $con,
                               "SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND x.id='$slid'"
                           );
                       } else {
                           $ftchmstrdata = mysqli_query(
                               $con,
                               "SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND y.ref_id='$m_ref'"
                           );
                       }

                       $afmstrdata = mysqli_fetch_object(
                           $ftchmstrdata
                       );

                       $loc_id = $afmstrdata->location_id;

                       $dept_id = $afmstrdata->department_id;

                       $location_type = $afmstrdata->loc_type;
                       $doj= $afmstrdata->date_of_joining;

                       $curmonth = date("m");
                       $lastmonth = date('m', strtotime('-1 month'));   
                 if ($curmonth == '01') {
                      $current_year = date('Y') - 1;
                  } else {
                      $current_year = date('Y');
                  }
                    // echo"SELECT x.id, x.fyear, x.fmonth,y.unique_id FROM hr_attendance_appr_details x, hr_attendance_monthly_details y WHERE y.pyear='$current_year' AND y.pmonth='$lastmonth' AND y.pyear=x.fyear AND y.pmonth=x.fmonth AND y.mstr_id='$_SESSION[ERP_SESS_ID]' AND x.hamd_req_id=y.unique_id AND (x.hr_actn='0' OR x.hr_actn='1') AND (x.f_actn='0' OR x.f_actn='1') AND (x.m_actn='0' OR x.m_actn='1') ORDER BY x.id DESC LIMIT 1";

                       $ftchatdmonth = mysqli_query($con,"SELECT x.id, x.fyear, x.fmonth,y.unique_id FROM hr_attendance_appr_details x, hr_attendance_monthly_details y WHERE y.pyear='$current_year' AND y.pmonth='$lastmonth' AND y.pyear=x.fyear AND y.pmonth=x.fmonth AND y.mstr_id='$_SESSION[ERP_SESS_ID]' AND x.hamd_req_id=y.unique_id AND (x.hr_actn='0' OR x.hr_actn='1') AND (x.f_actn='0' OR x.f_actn='1') AND (x.m_actn='0' OR x.m_actn='1') ORDER BY x.id DESC LIMIT 1");

                       $ftchatdmonthrw = mysqli_num_rows(
                           $ftchatdmonth
                       );

                       $ftchatdmonthrs = mysqli_fetch_object(
                           $ftchatdmonth
                       );

                       if (
                           $ftchatdmonthrw > 0 &&
                           $ftchatdmonthrs->id != null &&
                           $ftchatdmonthrs->fyear != null &&
                           $ftchatdmonthrs->fmonth != null
                       ) {
                           $month =
                               $ftchatdmonthrs->fyear .
                               "-" .
                               $ftchatdmonthrs->fmonth;

                           $month;

                           $date = new DateTime($month);

                           $date->modify(
                               "last day of this month"
                           );

                           $ldt1 = $date->format("Y-m-d");

                           $ldt = $ldt1;
                       } else {
                           $ldt = "2020-12-31";
                       }

                       $disable_date = [];

                       $att_date = [];

                       $resultarr = [];
                       $link_attendance = mysqli_query(
                           $con,
                           "SELECT pdate FROM hr_attendance_mstr WHERE mstr_emp_id='$_SESSION[ERP_SESS_ID]' AND loc_type='office'"
                       );

                       while (

                           $fetch_link_attendance = mysqli_fetch_object(
                               $link_attendance
                           )
                       ) {
                           $att_date[] =
                               $fetch_link_attendance->pdate;
                       }

                       // print_r($attendance_date);die;

                       $sql_disble_date = mysqli_query(
                           $con,
                           "SELECT pdate 
                                                FROM main_dpr 
                                                WHERE created_by = '$_SESSION[ERP_SESS_ID]' AND status != '3'
                                                GROUP BY pdate
                                                UNION
                                                SELECT dpr_date as pdate
                                                FROM coll_dpr 
                                                WHERE created_by = '$_SESSION[ERP_SESS_ID]' AND status != '3'
                                                GROUP BY dpr_date
                                                UNION
                                                SELECT dpr_date as pdate
                                                FROM prj_dpr 
                                                WHERE created_by = '$_SESSION[ERP_SESS_ID]' AND status != '3' AND status!='5'
                                                GROUP BY dpr_date
                                                UNION
                                                SELECT pdate 
                                                FROM special_case_dpr 
                                                WHERE created_by = '$_SESSION[ERP_SESS_ID]' AND status != '3'
                                                GROUP BY pdate
                                                UNION
                                                SELECT rdate 
                                                FROM resco_dpr 
                                                WHERE adminId = '$_SESSION[ERP_SESS_ID]' AND status != '3'
                                                GROUP BY rdate
                                                UNION
                                                SELECT pdate 
                                                FROM additional_dpr 
                                                WHERE created_by = '$_SESSION[ERP_SESS_ID]' AND status != '3' 
                                                GROUP BY pdate
                                                ORDER BY pdate"
                       );

                       $allowed_ids = ['109','163'];
                       if (mysqli_num_rows($sql_disble_date) >= 0 && !in_array($_SESSION['ERP_SESS_ID'], $allowed_ids)) {
                           while (
                               $fetch_disble_date = mysqli_fetch_object(
                                   $sql_disble_date
                               )
                           ) {
                               $disable_date[] =
                                   $fetch_disble_date->pdate;
                           }

                            $resultarr = array_merge(
                               $att_date,
                               $disable_date
                           );
                           ?>
                            <script>
                $(document).ready(function(){
                  var dates = <?php echo json_encode($resultarr);?>;
                  var doj = new Date("<?php echo $doj; ?>");
                  var dojTimestamp = doj.getTime();
                  // Calculate minDate as one day before the joining date
                  var minDate1 = new Date(dojTimestamp);
                  minDate1.setDate(minDate1.getDate() - 1);

                  // Calculate minDate as 5 days before the current date
                  var currentDate = new Date();
                  var minDate2 = new Date(currentDate);
                  minDate2.setDate(currentDate.getDate() - 5);

                  // Choose the larger of the two minDates
                  var minDate = new Date(Math.max(minDate1, minDate2, new Date('<?php echo $ldt;?>')));

                  $('.date1').datetimepicker({
                    format: 'YYYY-MM-DD',
                    disabledDates: dates,
                    minDate: minDate,
                    maxDate: new Date(),
                    useCurrent: false
                  });
                    $('.date1 input').on('keydown', function(event) {
                    event.preventDefault();
                    this.blur(); // Remove focus from the input
                    return false;
                 });
                });

                                </script>
                          
                          <?php
                          }elseif(in_array($_SESSION['ERP_SESS_ID'], $allowed_ids)){
                           while (
                               $fetch_disble_date = mysqli_fetch_object(
                                   $sql_disble_date
                               )
                           ) {
                               $disable_date[] =
                                   $fetch_disble_date->dpr_date;
                           }

                           $resultarr = array_merge(
                               $att_date,
                               $disable_date
                           );
                           ?>
                            <script>
                $(document).ready(function(){
                  var dates = <?php echo json_encode($resultarr);?>;
                  var doj = new Date("<?php echo $doj; ?>");
                  var dojTimestamp = doj.getTime();
                  // Calculate minDate as one day before the joining date
                  var minDate1 = new Date(dojTimestamp);
                  minDate1.setDate(minDate1.getDate() - 1);

                  // Calculate minDate as 5 days before the current date
                  // var currentDate = new Date();
                  // var minDate2 = new Date(currentDate);
                  // minDate2.setDate(currentDate.getDate() - 5);

                  // Choose the larger of the two minDates
                  var minDate = new Date(Math.max(minDate1, new Date('<?php echo $ldt;?>')));

                  $('.date1').datetimepicker({
                    format: 'YYYY-MM-DD',
                    disabledDates: dates,
                    minDate: minDate,
                    maxDate: new Date(),
                    useCurrent: false
                  });
                    $('.date1 input').on('keydown', function(event) {
                    event.preventDefault();
                    this.blur(); // Remove focus from the input
                    return false;
                 });
                });

                                </script>
                          <?php } else {
                           $resultarr[] = ""; 
                           ?>
                          <script>
                          $(document).ready(function(){
                  // var dates = <?php echo json_encode($resultarr);?>;
                  var doj = new Date("<?php echo $doj; ?>");
                  var dojTimestamp = doj.getTime();
                  // Calculate minDate as one day before the joining date
                  var minDate1 = new Date(dojTimestamp);
                                minDate1.setDate(minDate1.getDate() - 1);
                                var currentDate = new Date();
                                var minDate2 = new Date(currentDate);
                                minDate2.setDate(currentDate.getDate() - 5);
                                minDate = new Date(Math.max(minDate1, minDate2, new Date('<?php echo $ldt;?>')));

                 $('.date1').datetimepicker({format:'YYYY-MM-DD', minDate: minDate, maxDate: new Date(),useCurrent: false });
                 $('.date1 input').on('keydown', function(event) {
                    event.preventDefault();
                    this.blur(); // Remove focus from the input
                    return false;
                 });
                });
                          </script>
                          <script> 
                          $(function() {
                              $( "#datepicker" ).datepicker({   format: 'mm-dd-yyyy',
                                  endDate: '+0d',
                                  autoclose: true });
                            });
                          </script> 
                          <?php
                          }
                          ?>
                         <?php
                            $today = date('Y-m-d');
                            $twoDaysAgo = date('Y-m-d', strtotime('-2 days', strtotime($today)));

                            // Fetch MRNs
                            $mrn_block = mysqli_query($con, "SELECT id, arrival_dte FROM prj_mrn WHERE status='1' AND rspnb_prsn_id='$_SESSION[ERP_SESS_ID]' AND ((mrn_status= '0' AND arrival_dte < '$twoDaysAgo') OR mrn_status= '1')");
                            $mrn_block_count = mysqli_num_rows($mrn_block);
                            if($doj=='0000-00-00'){ ?>
                                  <div class="col-lg-12">
                                <div class="bg-danger border form-group mb-0 mt-1 p-1">
                                    <h5><p class="fw-bolder text-danger"><i>You don't Have Joining Date in ERP,Please contact with HR</i></p></h5>

                                <input type="hidden" id="datepicker" name="dpr_date" class="form-control" placeholder="DPR Date" onblur="sum()">        
                              </div>
                            </div>
                       <?php }
                        elseif ($mrn_block_count == '0') {
                                // Allow DPR submission
                                ?>
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-lg-3 alert-success p-3" style="background-color:#cce2e7;">
                                            <div class="form-group">
                                                <label>DPR Date:</label>
                                                <div class='input-group date1'>
                                                    <input type="text" id="datepicker" name="dpr_date" class="form-control" autocomplete="off" placeholder="Enter Date" onblur="sum()">
                                                    <span class="input-group-addon">
                                                        <span class="glyphicon glyphicon-calendar"></span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="vn2"></div>
                            <?php } elseif($mrn_block_count > 0) {
                             $mrndate=mysqli_fetch_object($mrn_block);
                               $mrndate_count=$mrndate->arrival_dte;
                             ?>
                                <!-- Display error message -->
                                <div class="col-lg-12">
                                        <div class="bg-danger border form-group mb-0 mt-1 p-1">
                                            <h5><p class="fw-bolder text-danger"><i>You have not submitted the MRN and It's Pending with you since <?php echo $mrndate->arrival_dte; ?>. Provide all pending MRN then You Will be able to Submit Your DPR</i></p></h5>

                                            <input type="hidden" id="datepicker" name="dpr_date" class="form-control" autocomplete="off" placeholder="Enter Date" onblur="sum()" >

                                        </div>
                                </div>
                                           
                            <?php } ?>
                          <div class="col-lg-12" style="margin-top: 20px;">
                            <div class="col-lg-2">
                              <div class="form-group">
                                <input type="checkbox" name="store" id="store" value="store" class="store">
                                <label for="store" style="font-size: 13px;color: coral;">Store DPR</label>
                              </div>
                            </div>
                            <div class="col-lg-2">
                              <div class="form-group">
                                <input type="checkbox" name="sitevisit" id="sitevisit" value="sitevisit" class="sitevisit">
                                <label for="sitevisit" style="font-size: 13px;color: coral;">Sitevisit DPR</label>
                              </div>
                            </div>
                          </div>
          <script type = "text/javascript"> 
              function loadSubProjects(project) {
              let subprojhtml = '';
              if (project != '') {
                  $.ajax({
                      url: "new_dpr_subproject.php",
                      data: {
                          s_id: project
                      },
                      dataType: "json",
                      type: 'POST',
                      success: function(data) {
                          subprojhtml += '<option value="">--SELECT SUB PROJECT--</option>';
                          $.each(data.arr_subproj_all, function() {
                              if (this.nody == "1") {
                                  subprojhtml += '<option value="' + this.subproj_id + '">' + this.subproj_name + '</option>';
                              }
                              if (this.nody == "0") {
                                  subprojhtml += '<option value="">No Data Found...</option>';
                              }
                          });
                          $('#sub_projs').html(subprojhtml);
                      }
                  });
              }
          } </script> 
          <script> 
              $(document).ready(function() {
              $("#projects").change(function() {
                  var project_id = $("#projects").val();
                  if (project_id != "") {
                      $.ajax({
                          url: "getpmid.php",
                          data: {
                              p_id: project_id
                          },
                          type: 'POST',
                          success: function(response) {
                              var resp = $.trim(response);
                              $("#pmid").html(resp);
                          }
                      });
                  }
                  else {
                      $("#pmid").html("<p>NO RECORDS FOUND</p>");
                  }
              });
          }); 
$(document).ready(function() {
    // Fetch project and subproject details when sub_project dropdown changes
    $("#sub_projs").change(function() {
        var project_id = $("#projects").val();
        var sub_project = $("#sub_projs").val();

        if (project_id != "") {
            $.ajax({
                url: "getpcid.php", // Your PHP script for fetching coordinators
                type: 'POST',
                data: {
                    p_id: project_id,
                    sp_id: sub_project
                },
                success: function(response) {
                    var coordinators = JSON.parse(response); // Parse the JSON response

                    // Clear current options in the select element
                    $('#pcnm').empty();

                    // Populate the select options dynamically
                    if (coordinators.length > 0) {
                        coordinators.forEach(function(coordinator) {
                            var option = $("<option></option>")
                                .attr("value", coordinator.id)
                                .text(coordinator.name)
                                .attr("selected", "selected"); // By default, selected

                            $('#pcnm').append(option);
                        });

                        // Re-initialize selectize after populating the select
                        if ($('#pcnm').data('selectize')) {
                            $('#pcnm')[0].selectize.destroy();
                        }
                        $('#pcnm').selectize({
                            plugins: ['remove_button'],
                            persist: false
                        });
                    } else {
                        $('#pcnm').append('<option>No coordinators found</option>');
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error("Error: ", textStatus, errorThrown);
                }
            });
        }
    });

    // Show the coordinator details when checkbox is clicked
    $("#prjproblems").click(function() {
        if ($(this).is(":checked")) {
            $("#pc-details").show();  // Show the details
        } else {
            $("#pc-details").hide();  // Hide the details if unchecked
        }
    });
});


      </script>

           <script> $(document).ready(function() {
              $("#sub_projs").change(function() {
                  var sub_proj_id = $(this).val();
                  if (sub_proj_id != "") {
                      $.ajax({
                          url: "new_dpr_state.php",
                          data: {
                              sub_proj: sub_proj_id
                          },
                          type: 'POST',
                          success: function(response) {
                              var resp = $.trim(response);
                              $("#sids").html(resp);
                          }
                      });
                  }
                  else {
                      $("#sids").html("<option value=''>Select A Sub Project First</option>");
                  }
              });
          }); </script>
           <script> $(document).ready(function() {
              $("#sids").change(function() {
                  var state_id = $(this).val();
                  if (state_id != "") {
                      $.ajax({
                          url: "new_dpr_district.php",
                          data: {
                              sid: state_id
                          },
                          type: 'POST',
                          success: function(response) {
                              var resp = $.trim(response);
                              $("#dids").html(resp);
                          }
                      });
                  }
                  else {
                      $("#dids").html("<option value=''>Select A State First</option>");
                  }
              });
          }); </script>
           <script> $(document).ready(function() {
              $("#dids").change(function() {
                  var district_id = $(this).val();
                  if (district_id != "") {
                      $.ajax({
                          url: "new_dpr_block.php",
                          data: {
                              did: district_id
                          },
                          type: 'POST',
                          success: function(response) {
                              var resp = $.trim(response);
                              $("#bids").html(resp);
                          }
                      });
                  }
                  else {
                      $("#bids").html("<option value=''>Select A District First</option>");
                  }
              });
          }); </script>
           <script> $(document).ready(function() {
              $("#bids").change(function() {
                  var block_id = $(this).val();
                  if (block_id != "") {
                      $.ajax({
                          url: "new_dpr_gp.php",
                          data: {
                              bid: block_id
                          },
                          type: 'POST',
                          success: function(response) {
                              var resp = $.trim(response);
                              $("#gids").html(resp);
                          }
                      });
                  }
                  else {
                      $("#gids").html("<option value=''>Select A Block First</option>");
                  }
              });
          }); </script>
           <script> $(document).ready(function() {
              $("#gids").change(function() {
                  var gp_id = $(this).val();
                  if (gp_id != "") {
                      $.ajax({
                          url: "new_dpr_village.php",
                          data: {
                              gid: gp_id
                          },
                          type: 'POST',
                          success: function(response) {
                              var resp = $.trim(response);
                              $("#vids").html(resp);
                          }
                      });
                  }
                  else {
                      $("#vids").html("<option value=''>Select A Gram Panchayat First</option>");
                  }
              });
          }); </script>
           <script> 
               $(document).ready(function() {
             $("#vids").change(function() {
                  var v_id = $(this).val();
                  var prj_id = $("#projects").val();
                  var sub_project = $("#sub_projs").val();
                  if (v_id != "") {
                      $.ajax({
                          url: "new_dpr_site.php",
                          data: {
                              vid: v_id,prj_id:prj_id,sub_project:sub_project
                          },
                          type: 'POST',
                          success: function(response) {
                              var resp = $.trim(response);
                              $("#hids").html(resp);
                          }
                      });
                  }
                  else {
                      $("#hids").html("<option value=''>Select A Habitat First</option>");
                  }
              });
          });
          $(document).ready(function() {
                     $("#jo_no").change(function() { 

                                var sub_id = $("#sub_work").val();

                                var prj = $("#projects").val();

                                var spj = $("#sub_projs").val();

                                var vndr = $("#vendor_name").val();

                                var hab = $("#hids").val();
                                 var jo_no = $(this).val();



                                if(sub_id != "") {

                                  $.ajax({

                                    url:"get_bmvlu.php",

                                    data:{s_id:sub_id,pid:prj,sp_id:spj,vndr_id:vndr,habt:hab,jono:jo_no},

                                    type:'POST',

                                    success:function(response) {

                                        



                                      var resp = $.trim(response);

                                      //alert(resp);

                                      $("#test_vlu").val(resp);

                                    }

                                  });

                                }

                            });
              $("#work_percent").keyup(function() {
                  var prcnt = $(this).val();
                  var ttl = $("#test_vlu").val();
                  var totalwork = $("#totalwork_percent").val();
                  var new_val = ((prcnt * ttl) / 100).toFixed(2);
                  $("#work_value").val(new_val);
                  var shw_pctsn = $("#shw_pctsn").val();
                  if (shw_pctsn != "") {
                      var rem_pct = 100 - (shw_pctsn)
                      var toalperc = rem_pct * (prcnt / 100).toFixed(2);
                      $("#totalwork_percent").val(toalperc);
                  }
              });
          });
          $("#jo_no").change(function() {
              var sub_work = $("#sub_work").val();
              var habitat = $("#hids").val();
              var vendor_name = $("#vendor_name").val();
              var project_name = $("#projects").val();
              var sub_project = $("#sub_projs").val();
              var jo_no = $("#jo_no").val();
              var z = 1;
              if (jo_no != "") {
                  $.ajax({
                      url: "get_asgn_qty.php",
                      data: {
                          vid: vendor_name,
                          sid: sub_work,
                          hab_nm: habitat,
                          zi: z,
                          p_nm: project_name,
                          sp_nm: sub_project,
                          jo_no: jo_no
                      },
                      type: 'POST',
                      success: function(response) {
                          var resp = $.trim(response);
                          var str = resp;
                          var unit_id = str.split("*");
                          //$("#total_unit").val(unit_id[0]);
                          $("#asgnd_unit").val(unit_id[0]);
                          $("#lft_unit").val(unit_id[1]);
                          $("#unit_prcnt").val(unit_id[2]);
                      }
                  });
              }
              else {
                  $("#asgnd_unit").val('');
                  $("#lft_unit").val('');
                  $("#unit_prcnt").val('');
              }
          }); </script>
           <script> $(document).ready(function() {
              $("#jo_no").change(function() {
                var jo_no = $(this).val();

                  var sub_work = $("#sub_work").val();
                  var habitat = $("#hids").val();
                  var vendor_name = $("#vendor_name").val();
                  var z = 1;
                  if (vendor_name != "") {
                      $.ajax({
                          url: "get_show_percent.php",
                          data: {
                              vid: vendor_name,
                              sid: sub_work,
                              hab_nm: habitat,
                              zi: z,
                              jo_no:jo_no
                          },
                          type: 'POST',
                          success: function(response) {
                              var resp = $.trim(response);
                              $("#show_percent").html(resp);
                          }
                      });
                  }
              });
          }); </script>
            <script type = "text/javascript" > $(document).ready(function() {
                      var maxfields = 15; //Maximum input boxes allowed
                      var wrapper = $(".addMaterial3"); //Fields wrapper
                      var addbtn = $(".Add3"); //Add button ID
                      var i = 1; //initlal text box count
                      var z = 2;
                      function initializeSelect2(element) {
                $(element).select2();
            }
                      $(addbtn).click(function(e) { //on add input button click
                                  e.preventDefault();
                                  if (i < maxfields) { //max input box allowed
                                      i++; //text box increment                      
                        $(wrapper).append('<div class="col-lg-12" id= "append3" style="margin-top:20px;"><div class="col-lg-3"><div class="form-group"><label for="project">Select Project</label><select name="projects[]" id="projects'+i+'"  data-id="'+i+'" class="form-control project" required><option value="">------ SELECT ------</option><?php $efq=mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1'");  while ($getqry = mysqli_fetch_object($efq)) { echo '<option value="'. $getqry->id . '">' . $getqry->pname .'</option>'; }?></select></div></div><div class="col-lg-3"><div class="form-group" id="sub" ><label for="sub_project">Sub Project</label><select name="sub_projs[]" id="sub_projs'+i+'" data-id="'+i+'" class="form-control" required><option value="">--No Data--</option></select></div></div><div class="col-lg-3"><div class="form-group"><label for="sid">State</label><select name="sids[]" id="sids'+i+'" data-id="'+i+'" class="form-control" required><option value="">--No Data--</option></select></div> </div><div class="col-lg-2"><div class="form-group"><label for="did">District</label><select name="dids[]" id="dids'+i+'" data-id="'+i+'" class="form-control" required ><option value="">--No Data--</option> </select></div></div><label>Action</label><br><button class="btn btn-danger remove_material3">X</button><div class="col-lg-3"><div class="form-group"><label for="bid">Block</label><select name="bids[]" id="bids'+i+'" data-id="'+i+'" class="form-control" required><option value="">--No Data--</option></select></div></div><div class="col-lg-3"><div class="form-group"><label for="gid">Gram Panchayat</label><select name="gids[]" id="gids'+i+'" data-id="'+i+'" class="form-control" required><option value="">--No Data--</option> </select></div> </div><div class="col-lg-3"><div class="form-group"><label for="vid">Village</label><select name="vids[]" id="vids'+i+'" data-id="'+i+'" class="form-control" required><option value="">--No Data-- </option> </select> </div> </div><div class="col-lg-3"><div class="form-group"><label for="habitat">Site / Habitat Name</label> <select name="hids[]" id="hids'+i+'" data-id="'+i+'" class="form-control" required><option value="">--No Data--</option> </select></div></div><div class="row"><div class="col-lg-6"><div class="form-group"><label for="workdtls">Work Details</label><textarea class="form-control" name="workdtlss[]" id="workdtlss'+i+'" required rows="3" autocomplete="off" placeholder="Mention the work details in brief" style="resize: none;"></textarea></div></div><div class="col-lg-3"><div class="form-group"><label for="bfrwrkpic">Before Work Photo</label><input type="file" name="bfrwrkpics[]" id="bfrwrkpics'+i+'" required class="form-control"></div></div><div class="col-lg-3"><div class="form-group"><label for="aftrwrkpic">After Work Photo</label><input type="file" name="aftrwrkpics[]" id="aftrwrkpics'+i+'" required class="form-control"></div></div><div class="col-lg-12" style=" color: red;"><label for="prjproblems">Having any payment related issue or material issue or any other problems(If Yes):</label><input type="checkbox" class="form-check-input" id="prjproblems'+i+'" data-id="'+i+'" name="prjproblems[]"><div id="pc-details'+i+'" data-id="'+i+'" style="display:none;"><div class="form-group"><label for="pcnm">Project Coordinator</label><select name="pcnm[]" id="pcnm'+i+'" data-id="'+i+'" class="form-control" multiple></select></div></div></div> <div class="col-lg-12" id="prjproble'+i+'"  style="display: none;"><div class="form-group"><label for="prjproblemss"></label><textarea name="prjproblemss[]" rows="3" autocomplete="off" id="prjproblemss'+i+'" data-id="'+i+'" placeholder="Enter Problems" class="form-control" ></textarea></div></div><div class="col-lg-12"><label for="wrkupdt">Having Workupdate(If Yes):</label><input type="checkbox" class="form-check-input" id="wrkupdt'+i+'" data-id="'+i+'" name="wrkupdt" value="wrkupdt"></div> <div class="col-lg-12"> <label for="wrkupdtno">Having Workupdate (If No):</label><input type="checkbox" class="form-check-input" id="wrkupdtno'+i+'" data-id="'+i+'" name="wrkupdtno" value="wrkupdtno"></div><div class="col-lg-12" id="wrkupdate'+i+'" style="display: none;"><div class="col-lg-2" id="sub_work_block'+i+'" data-id="'+i+'"><div class="form-group"><label for="sub_work">Sub Work</label><select name="sub_work[]" id="sub_work'+i+'" data-id="'+i+'" class="form-control"><option value="">Select Sub Work</option></select></div></div><div class="col-lg-2" id="vendor_name_block'+i+'" data-id="'+i+'"><div class="form-group"><label for="vendor_name">Vendor Name</label><select name="vendor_name[]" id="vendor_name'+i+'" data-id="'+i+'" class="form-control"><option value="">Select Vendor</option></select></div></div><div class="col-lg-2" id="vendor_name_block"><div class="form-group"><label for="jo_no">Job order No</label><select name="jo_no[]" id="jo_no'+i+'" data-id="'+i+'" class="form-control"><option value="">Select Job order no</option></select></div></div><div class="col-lg-2" style="display:none;"><div class="form-group"><label for="total_unit">Total Unit</label><input type="text" name="total_unit[]" id="total_unit'+i+'" data-id="'+i+'" class="form-control" readonly><input type="hidden" name="work_percent1" id="work_percent1"></div></div><div class="col-lg-2" style="display:none;"><div class="form-group" id="assign"><label for="asgnd_unit">Assigned Unit</label><input type="text" name="asgnd_unit[]" id="asgnd_unit'+i+'" data-id="'+i+'"class="form-control" readonly><input type="hidden" name="unit_prcnt[]" id="unit_prcnt'+i+'" data-id="'+i+'" readonly class="form-control"></div></div><div class="col-lg-2"><div class="form-group"><label for="lft_unit">No of unit left</label><input type="text" name="lft_unit[]" id="lft_unit'+i+'" data-id="'+i+'" class="form-control" readonly><input type="hidden" name="ttl_prcnt[]" id="ttl_prcnt'+i+'" data-id="'+i+'" class="form-control" readonly><input type="hidden" name="ttl_wrk_unt[]" id="ttl_wrk_unt'+i+'"  data-id="'+i+'" class="form-control" readonly></div></div><div class="col-lg-2"><div class="form-group"><label for="activity">Achievement</label><select name="activity[]" id="activity'+i+'" data-id="'+i+'" class="form-control"><option value="">Select</option><option value="Completed">Completed</option></select></div></div><div class="col-lg-2 content1'+i+'" data-id="'+i+'"><div class="form-group"><label for="wrkng_unit">Working Unit</label><input type="text" name="wrkng_unit[]" id="wrkng_unit'+i+'" data-id="'+i+'" class="form-control wrkng" onKeyPress="return validateNumber(event)"></div></div> <div class="col-lg-2"><div class="form-group"><label for="work_percent">% of Work<span style="color: green;font-weight: bold;">(Compltd = <span id="shw_pct'+i+'" data-id="'+i+'"></span>%)</span></label><input type="text" name="work_percent[]" id="work_percent'+i+'" data-id="'+i+'" class="form-control" placeholder="Enter Percent Of Work" onKeyPress="return validateNumber(event)"><input type="hidden" name="shw_pctn[]" id="shw_pctn'+i+'" data-id="'+i+'"></div></div><div class="col-lg-2" id="worktotal'+i+'" data-id="'+i+'" style="display:none"><div class="form-group"><label for="work_percent">% of Worktotal<span style="color: green;font-weight: bold;">(Compltd = <span id="shw_pcts'+i+'" data-id="'+i+'"></span>%)</label><input type="text" name="totalwork_percent[]" id="totalwork_percent'+i+'"  data-id="'+i+'"class="form-control" readonly><input type="hidden" name="shw_pctsn[]" id="shw_pctsn'+i+' data-id="'+i+'""></div></div><div class="col-lg-2"><div class="form-group"><label for="work_value">Value<span style="color: green;font-weight: bold;">(Completed = <span id="shw_vlu'+i+'" data-id="'+i+'"></span>)</span></label><input type="text" name="work_value[]" id="work_value'+i+'" data-id="'+i+'" class="form-control" placeholder="Enter Total  Value" readonly></div></div><input type="hidden" name="test_vlu[]" id="test_vlu'+i+'" data-id="'+i+'"><div id="vendor_block"><div class="col-lg-2"><div class="form-group"><label for="no_of_labour">No of Labour Used</label><input type="text" name="no_of_labour[]" id="no_of_labour'+i+'" data-id="'+i+'" class="form-control no_of_labour" placeholder="Enter No of Labour" onKeyPress="return validateNumber(event)"></div></div></div><div id="input_container'+i+'" data-id="'+i+'"></div><div id="pmid"></div><div id="local_material'+i+'" data-id="'+i+'"><div class="col-lg-5"><div class="form-group"><label for="local_material">Remark</label><textarea name="work_remark[]" id="work_remark'+i+'" class="form-control"></textarea></div></div></div> <div class="fieldGroup" style="margin-top: 30px;"><div class="col-lg-12" id="show_percent'+i+'" data-id="'+i+'"></div></div> <div id="matid'+i+'" data-id="'+i+'"></div><div class="col-lg-12" id="vw_all'+i+'" data-id="'+i+'"style="margin-top: 20px;"></div></div><div class="col-lg-12" id="wrkupdateno'+i+'" data-id="'+i+'" style="display: none;"><div class="col-lg-2" id="sub_work_block"><div class="form-group"><label for="sub_work">Sub Work</label><select name="sub_work_new[]" id="sub_work_new'+i+'" data-id="'+i+'" class="form-control select2"><option value="">Select Sub Work</option></select></div> </div><div class="col-lg-2" id="vendor_name_block"><div class="form-group"><label for="vendor_name">Vendor Name</label><select name="vendor_name_new[]" id="vendor_name_new'+i+'" data-id="'+i+'" class="form-control select2"><option value="">Select Vendor</option></select></div></div><div class="col-lg-2" id="vendor_name_block"> <div class="form-group"><label for="jo_no">Job order No</label><select name="jo_no_new[]" id="jo_no_new'+i+'" data-id="'+i+'" class="form-control select2"><option value="">Select Job order no</option></select> </div></div><div id="pmid"></div> <div id="local_material"><div class="col-lg-5"><div class="form-group"><label for="work_remark">Remark</label><textarea name="work_remark_new[]" id="work_remark_new'+i+'" data-id="'+i+'" class="form-control"></textarea></div></div></div></div></div></div>'); //add input box
                                    initializeSelect2('#projects' + i);
                                    initializeSelect2('#sub_projs' + i);
                                    initializeSelect2('#sids' + i);
                                    initializeSelect2('#dids' + i);
                                    initializeSelect2('#bids' + i);
                                    initializeSelect2('#gids' + i);
                                    initializeSelect2('#vids' + i);
                                    initializeSelect2('#hids' + i);
                                    initializeSelect2('#sub_work' + i);
                                    initializeSelect2('#vendor_name' + i);
                                    initializeSelect2('#jo_no' + i);
                                    initializeSelect2('#sub_work_new' + i);
                                    initializeSelect2('#vendor_name_new' + i);
                                    initializeSelect2('#jo_no_new' + i);
                       }
                          $(document).ready(function() {
                              $("#projects" + z).change(function() {
                                  var datdem = $(this).attr("data-id");
                                  var project_id = $("#projects" + datdem).val();
                                  
                                  if (project_id != "") {
                                      $.ajax({
                                          url: "getpmid.php",
                                          data: {
                                              p_id: project_id
                                          },
                                          type: 'POST',
                                          success: function(response) {
                                              var resp = $.trim(response);
                                              $("#pmid" + datdem).html(resp);
                                          }
                                      });
                                  }
                                  else {
                                      $("#pmid" + datdem).html("<p>NO RECORDS FOUND</p>");
                                  }
                              });
                          });
                          $("#projects" + z).change(function() {
                              var dataId = $(this).attr("data-id");
                              var project = $("#projects" + dataId).val();
                              let subprojhtml = '';
                              {
                                  if (project != '') {
                                      $.ajax({
                                          url: "new_dpr_subproject.php",
                                          data: {
                                              s_id: project
                                          },
                                          dataType: "json",
                                          type: 'POST',
                                          success: function(data) {
                                              subprojhtml += '<option value="">--SELECT SUB PROJECT--</option>';
                                              $.each(data.arr_subproj_all, function() {
                                                  if (this.nody == "1") {
                                                      subprojhtml += '<option value="' + this.subproj_id + '">' + this.subproj_name + '</option>';
                                                  }
                                                  if (this.nody == "0") {
                                                      subprojhtml += '<option value="">No Data Found...</option>';
                                                  }
                                              });
                                              $('#sub_projs' + dataId).html(subprojhtml);
                                          }
                                      });
                                  }
                              }
                          });
                           $("#sub_projs"+z).change(function() {
                        var data_bmvlss = $(this).attr("data-id");  // Get the data-id attribute dynamically
                        var project_id = $("#projects" + data_bmvlss).val();  // Modify the selector to include data-id
                        var sub_project = $("#sub_projs" + data_bmvlss).val();  // Modify the selector to include data-id

                        if (project_id != "") {
                            $.ajax({
                                url: "getpcid.php", // Your PHP script for fetching coordinators
                                type: 'POST',
                                data: {
                                    p_id: project_id,
                                    sp_id: sub_project
                                },
                                success: function(response) {
                                    var coordinators = JSON.parse(response); // Parse the JSON response

                                    // Clear current options in the select element
                                    $('#pcnm' + data_bmvlss).empty();  // Modify the selector to include data-id

                                    // Populate the select options dynamically
                                    if (coordinators.length > 0) {
                                        coordinators.forEach(function(coordinator) {
                                            var option = $("<option></option>")
                                                .attr("value", coordinator.id)
                                                .text(coordinator.name)
                                                .attr("selected", "selected"); // By default, selected

                                            $('#pcnm' + data_bmvlss).append(option);  // Modify the selector to include data-id
                                        });

                                        // Re-initialize selectize after populating the select
                                        if ($('#pcnm' + data_bmvlss).data('selectize')) {
                                            $('#pcnm' + data_bmvlss)[0].selectize.destroy();  // Modify the selector to include data-id
                                        }
                                        $('#pcnm' + data_bmvlss).selectize({
                                            plugins: ['remove_button'],
                                            persist: false
                                        });
                                    } else {
                                        $('#pcnm' + data_bmvlss).append('<option>No coordinators found</option>');  // Modify the selector to include data-id
                                    }
                                },
                                error: function(jqXHR, textStatus, errorThrown) {
                                    console.error("Error: ", textStatus, errorThrown);
                                }
                            });
                        }
                    });

                     // Show the coordinator details when checkbox is clicked
                        $("#prjproblems"+ z).click(function() {
                            var clckss = $(this).attr("data-id");
                            if ($(this).is(":checked")) {
                                $("#pc-details"+ clckss).show();  // Show the details
                            } else {
                                $("#pc-details"+ clckss).hide();  // Hide the details if unchecked
                            }
                        });
                          $("#sub_projs" + z).change(function() {
                              var dataid = $(this).attr("data-id");
                              var sub_proj_id = $("#sub_projs" + dataid).val();
                              if (sub_proj_id != "") {
                                  $.ajax({
                                      url: "new_dpr_state.php",
                                      data: {
                                          sub_proj: sub_proj_id
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                          var resp = $.trim(response);
                                          $("#sids" + dataid).html(resp);
                                      }
                                  });
                              }
                              else {
                                  $("#sids" + dataid).html("<option value=''>Select A Sub Project First</option>");
                              }
                          });
                          $("#sub_projs" + z).change(function() {
                              var sup_id = '<?php echo $empid; ?>'
                              var dataid_subwrk = $(this).attr("data-id");
                              var prj_id = $("#projects" + dataid_subwrk).val();
                              var sub_project = $("#sub_projs" + dataid_subwrk).val();
                              if (prj_id != "") {
                                  $.ajax({
                                      url: "get_dpr_subwork.php",
                                      data: {
                                          p_id: prj_id,
                                          sid: sup_id,
                                          sp_id: sub_project
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                          var resp = $.trim(response);
                                          $("#sub_work" + dataid_subwrk).html(resp);
                                      }
                                  });
                              }
                          });
                          $("#sids" + z).change(function() {
                              var dataI = $(this).attr("data-id");
                              var state_id = $("#sids" + dataI).val();
                              if (state_id != "") {
                                  $.ajax({
                                      url: "new_dpr_district.php",
                                      data: {
                                          sid: state_id
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                          var resp = $.trim(response);
                                          $("#dids" + dataI).html(resp);
                                      }
                                  });
                              }
                              else {
                                  $("#dids" + dataI).html("<option value=''>Select A State First</option>");
                              }
                          });
                          $("#dids" + z).change(function() {
                              var datad = $(this).attr("data-id");
                              var district_id = $("#dids" + datad).val();
                              if (district_id != "") {
                                  $.ajax({
                                      url: "new_dpr_block.php",
                                      data: {
                                          did: district_id
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                          var resp = $.trim(response);
                                          $("#bids" + datad).html(resp);
                                      }
                                  });
                              }
                              else {
                                  $("#bids" + datad).html("<option value=''>Select A District First</option>");
                              }
                          });
                          $("#bids" + z).change(function() {
                              var data = $(this).attr("data-id");
                              var block_id = $("#bids" + data).val();
                              if (block_id != "") {
                                  $.ajax({
                                      url: "new_dpr_gp.php",
                                      data: {
                                          bid: block_id
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                          var resp = $.trim(response);
                                          $("#gids" + data).html(resp);
                                      }
                                  });
                              }
                              else {
                                  $("#gids" + data).html("<option value=''>Select A Block First</option>");
                              }
                          });
                          $("#gids" + z).change(function() {
                              var dt = $(this).attr("data-id");
                              var gp_id = $("#gids" + dt).val();
                              if (gp_id != "") {
                                  $.ajax({
                                      url: "new_dpr_village.php",
                                      data: {
                                          gid: gp_id
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                          var resp = $.trim(response);
                                          $("#vids" + dt).html(resp);
                                      }
                                  });
                              }
                              else {
                                  $("#vids" + dt).html("<option value=''>Select A Gram Panchayat First</option>");
                              }
                          });
                         $("#vids" + z).change(function() {
                              var did = $(this).attr("data-id");
                              var v_id = $("#vids" + did).val();
                              var prj_id = $("#projects" + did).val();
                              var sub_project = $("#sub_projs" + did).val();
                              if (v_id != "") {
                                  $.ajax({
                                      url: "new_dpr_site.php",
                                      data: {
                                          vid: v_id,prj_id:prj_id,sub_project:sub_project
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                          var resp = $.trim(response);
                                          $("#hids" + did).html(resp);
                                      }
                                  });
                              }
                              else {
                                  $("#hids" + did).html("<option value=''>Select A Habitat First</option>");
                              }
                          });
                          $("#hids" + z).change(function() {
                              var sup_id = '<?php echo $empid; ?>'
                              var data_id_v = $(this).attr("data-id");
                              var prj_id = $("#projects" + data_id_v).val();
                              var sub_project = $("#sub_projs" + data_id_v).val();
                              var hab = $("#hids" + data_id_v).val();
                              var vlg_id = $("#vids" + data_id_v).val();
                              var sub_work = $("#sub_work" + data_id_v).val();
                              if (prj_id != "") {
                                  $.ajax({
                                      url: "get_dpr_vendor.php",
                                      data: {
                                          p_id: prj_id,
                                          sid: sub_project,
                                          hab_nm: hab,
                                          vlg: vlg_id,
                                          sub_work: sub_work
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                          var resp = $.trim(response);
                                          $("#vendor_name" + data_id_v).html(resp);
                                      }
                                  });
                              }
                          });
                          $("#hids" + z).change(function() {
                              var sup_id = '<?php echo $empid; ?>'
                              var data_id_v = $(this).attr("data-id");
                              var prj_id = $("#projects" + data_id_v).val();
                              var sub_project = $("#sub_projs" + data_id_v).val();
                              var hab = $("#hids" + data_id_v).val();
                              var vlg_id = $("#vids" + data_id_v).val();
                              var sub_work = $("#sub_work_new" + data_id_v).val();
                              if (prj_id != "") {
                                  $.ajax({
                                      url: "get_dpr_vendor.php",
                                      data: {
                                          p_id: prj_id,
                                          sid: sub_project,
                                          hab_nm: hab,
                                          vlg: vlg_id,
                                          sub_work: sub_work
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                          var resp = $.trim(response);
                                          $("#vendor_name_new" + data_id_v).html(resp);
                                      }
                                  });
                              }
                          });
                          $("#sub_work" + z).change(function() {
                              var sup_id = '<?php echo $empid; ?>'
                              var data_id_ven = $(this).attr("data-id");
                              var prj_id = $("#projects" + data_id_ven).val();
                              var sub_project = $("#sub_projs" + data_id_ven).val();
                              var hab = $("#hids" + data_id_ven).val();
                              var vlg_id = $("#vids" + data_id_ven).val();
                              var sub_work = $("#sub_work" + data_id_ven).val();
                              $("#matid" + data_id_ven).html('');
                              if (prj_id != "") {
                                  $.ajax({
                                      url: "get_dpr_vendor.php",
                                      data: {
                                          p_id: prj_id,
                                          sid: sub_project,
                                          hab_nm: hab,
                                          vlg: vlg_id,
                                          sub_work: sub_work
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                          var resp = $.trim(response);
                                          $("#vendor_name" + data_id_ven).html(resp);
                                      }
                                  });
                              }
                          });
                           $("#sub_work_new" + z).change(function() {
                              var sup_id = '<?php echo $empid; ?>'
                              var data_id_ven = $(this).attr("data-id");
                              var prj_id = $("#projects" + data_id_ven).val();
                              var sub_project = $("#sub_projs" + data_id_ven).val();
                              var hab = $("#hids" + data_id_ven).val();
                              var vlg_id = $("#vids" + data_id_ven).val();
                              var sub_work = $("#sub_work_new" + data_id_ven).val();
                              $("#matid_new" + data_id_ven).html('');
                              if (prj_id != "") {
                                  $.ajax({
                                      url: "get_dpr_vendor.php",
                                      data: {
                                          p_id: prj_id,
                                          sid: sub_project,
                                          hab_nm: hab,
                                          vlg: vlg_id,
                                          sub_work: sub_work
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                          var resp = $.trim(response);
                                          $("#vendor_name_new" + data_id_ven).html(resp);
                                      }
                                  });
                              }
                          });
                          $("#vendor_name" + z).change(function() {
                              var sup_id = '<?php echo $empid; ?>'
                              var data_id_jo = $(this).attr("data-id");
                              var prj_id = $("#projects" + data_id_jo).val();
                              var sub_project = $("#sub_projs" + data_id_jo).val();
                              var hab = $("#hids" + data_id_jo).val();
                              var vlg_id = $("#vids" + data_id_jo).val();
                              var sub_work = $("#sub_work" + data_id_jo).val();
                              var vendor_id = $("#vendor_name" + data_id_jo).val();
                              if (prj_id != "") {
                                  $.ajax({
                                      url: "get_dpr_vendor_jo.php",
                                      data: {
                                          p_id: prj_id,
                                          sid: sub_project,
                                          hab_nm: hab,
                                          vlg: vlg_id,
                                          sub_work: sub_work,
                                          vendor_id: vendor_id
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                          var resp = $.trim(response);
                                          $("#jo_no" + data_id_jo).html(resp);
                                      }
                                  });
                              }
                          });
                           $("#vendor_name_new" + z).change(function() {
                              var sup_id = '<?php echo $empid; ?>'
                              var data_id_jo = $(this).attr("data-id");
                              var prj_id = $("#projects" + data_id_jo).val();
                              var sub_project = $("#sub_projs" + data_id_jo).val();
                              var hab = $("#hids" + data_id_jo).val();
                              var vlg_id = $("#vids" + data_id_jo).val();
                              var sub_work = $("#sub_work_new" + data_id_jo).val();
                              var vendor_id = $("#vendor_name_new" + data_id_jo).val();
                              if (prj_id != "") {
                                  $.ajax({
                                      url: "get_dpr_vendor_jo.php",
                                      data: {
                                          p_id: prj_id,
                                          sid: sub_project,
                                          hab_nm: hab,
                                          vlg: vlg_id,
                                          sub_work: sub_work,
                                          vendor_id: vendor_id
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                          var resp = $.trim(response);
                                          $("#jo_no_new" + data_id_jo).html(resp);
                                      }
                                  });
                              }
                          });
                          $("#hids" + z).change(function() {
                              var sup_id = '<?php echo $empid; ?>'
                              var data_id_unit = $(this).attr("data-id");
                              //alert(sup_id);
                              var prj_id = $("#projects" + data_id_unit).val();
                              var sub_project = $("#sub_projs" + data_id_unit).val();
                              var hab = $("#hids" + data_id_unit).val();
                              // var vlg_id = $("#vid").val();
                              if (prj_id != "") {
                                  $.ajax({
                                      url: "get_dpr_unit.php",
                                      data: {
                                          p_id: prj_id,
                                          sid: sub_project,
                                          hab_nm: hab
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                          var resp = $.trim(response);
                                          //$("#total_unit").val(resp);
                                          var str = resp;
                                          var unit_id = str.split("*");
                                          $("#total_unit" + data_id_unit).val(unit_id[0]);
                                          $("#curnt_unit" + data_id_unit).val(unit_id[1]);
                                      }
                                  });
                              }
                          });
                            $("#vendor_name" + z).change(function() {
                                var data_id_mat = $(this).attr("data-id");
                                 $("#vw_all" + data_id_mat).html('');
                                var p_id = $("#projects" + data_id_mat).val();
                                var spi = $("#sub_projs" + data_id_mat).val();
                                var hab = $("#hids" + data_id_mat).val();
                                var sub_work = $("#sub_work" + data_id_mat).val(); // corrected variable name
                                var vendor_id = $("#vendor_name" + data_id_mat).val();
                                if (vendor_id != "") { // corrected variable name
                                    $.ajax({
                                        url: "new_append_dpr_material.php",
                                        data: {
                                            prid: p_id, // corrected variable name
                                            spr_id: spi, // corrected variable name
                                            hab_nmd: hab,
                                            sub_id: sub_work, // corrected variable name
                                            vndrn: vendor_id,
                                            data_id_mat:data_id_mat
                                        },
                                        type: 'POST',
                                        success: function(response) {
                                            var resp = $.trim(response);
                                            //$("#vw_all").html(resp);
                                            if (resp != "") {
                                                $("#vw_all" + data_id_mat).html(resp);
                                            } else {
                                                $("#vw_all" + data_id_mat).remove();
                                            }
                                        }
                                    });
                                }
                            });
                          $(document).ready(function() {
                             $("#jo_no" + z).change(function() {
                                  var data_bmvl = $(this).attr("data-id");
                                  var sub_id = $("#sub_work" + data_bmvl).val();
                                  var prj = $("#projects" + data_bmvl).val();
                                  var spj = $("#sub_projs" + data_bmvl).val();
                                  var vndr = $("#vendor_name" + data_bmvl).val();
                                  var hab = $("#hids" + data_bmvl).val();
                                  var jo_no = $(this).val();
                                  if (sub_id != "") {
                                      $.ajax({
                                          url: "get_bmvlu.php",
                                          data: {
                                              s_id:sub_id,pid:prj,sp_id:spj,vndr_id:vndr,habt:hab,jono:jo_no
                                          },
                                          type: 'POST',
                                          success: function(response) {
                                              var resp = $.trim(response);
                                              //alert(resp);
                                              $("#test_vlu" + data_bmvl).val(resp);
                                          }
                                      });
                                  }
                              });
                        
                              $("#work_percent" + z).keyup(function() {
                                  var data_bml = $(this).attr("data-id");
                                  var prcnt = $(this).val();
                                  var ttl = $("#test_vlu" + data_bml).val();
                                  var totalwork = $("#totalwork_percent" + data_bml).val();
                                  var new_val = ((prcnt * ttl) / 100).toFixed(2);
                                  $("#work_value" + data_bml).val(new_val);
                                  var shw_pctsn = $("#shw_pctsn" + data_bml).val();
                                  if (shw_pctsn != "") {
                                      var rem_pct = 100 - (shw_pctsn)
                                      var toalperc = rem_pct * (prcnt / 100).toFixed(2);
                                      $("#totalwork_percent" + data_bml).val(toalperc);
                                  }
                              });
                          });
                          $(document).ready(function() {
                              $("#wrkng_unit" + z).keyup(function() {
                                  var data_id_prcnt = $(this).attr("data-id");
                                  var wrk = parseFloat($("#wrkng_unit" + data_id_prcnt).val());
                                  var cmp = parseFloat($("#lft_unit" + data_id_prcnt).val());
                                  var unit_prcnt = $("#unit_prcnt" + data_id_prcnt).val();
                                  var ttl = $("#test_vlu" + data_id_prcnt).val();
                                  var ttl_wrk_unt = $("#ttl_wrk_unt" + data_id_prcnt).val();
                                  var shw_pctn = $("#shw_pctn" + data_id_prcnt).val();
                                  var sub_id = $("#sub_work" + data_id_prcnt).val();
                                  var vndr = $("#vendor_name" + data_id_prcnt).val();
                                  var hab = $("#hids" + data_id_prcnt).val();
                                  var jo_no = $("#jo_no" + data_id_prcnt).val();
                                  if (wrk > cmp) {
                                      $("#wrkng_unit" + data_id_prcnt).val('');
                                      $("#work_percent" + data_id_prcnt).val('');
                                      $("#work_value" + data_id_prcnt).val('');
                                      $("#work_percent1" + data_id_prcnt).val('');
                                      wrk = '';
                                      alert("Working unit should not be greater than no of unit left");
                                  }
                                  //else{
                                  if (wrk != "") {
                                      $.ajax({
                                          url: "get_ttl_prcnt.php",
                                          data: {
                                              wrk_unt: wrk,
                                              untp: unit_prcnt,
                                              ttl_vlu: ttl,
                                              ttlw: ttl_wrk_unt,
                                              shwp: shw_pctn,
                                              cmp: cmp,
                                              habitat: hab,
                                              sub_work: sub_id,
                                              vendor_name: vndr,
                                              jo_no: jo_no
                                          },
                                          type: 'POST',
                                          success: function(response) {
                                              var resp = $.trim(response);
                                              var str = resp;
                                              var unit_id = str.split("*");
                                              $("#work_percent" + data_id_prcnt).val(unit_id[0]);
                                              $("#work_value" + data_id_prcnt).val(unit_id[1]);
                                              $("#work_percent1" + data_id_prcnt).val(unit_id[2]);
                                              var workp = (unit_id[0]);
                                              var shw = $("#shw_pctsn" + data_id_prcnt).val();
                                              var totshw = 100 - (shw);
                                              if (workp != "") {
                                                  if (shw != "") {
                                                      var toalpercs = totshw * (workp / 100).toFixed(2);
                                                      $("#totalwork_percent" + data_id_prcnt).val(toalpercs);
                                                  }
                                              }
                                          }
                                      });
                                  }
                              });
                              $("#work_percent" + z).blur(function() {
                                  var data_wrk_prcnt = $(this).attr("data-id");
                                  var prcnt = parseFloat($(this).val());
                                  var ttl_prcnt = parseFloat($("#ttl_prcnt" + data_wrk_prcnt).val());
                                  var ttl_wrk_unt = $("#wrkng_unit" + data_wrk_prcnt).val();
                                  var asgnd_unit = $("#asgnd_unit" + data_wrk_prcnt).val();
                                  var wp = parseFloat($("#work_percent1" + data_wrk_prcnt).val());
                                  if (prcnt < wp) {
                                      alert("Work Percent should not be less than " + wp + '%');
                                      $("#work_percent" + data_wrk_prcnt).val(wp);
                                  }
                                  if ((prcnt == 100) && (ttl_wrk_unt != asgnd_unit)) {
                                      $("#wrkng_unit" + data_wrk_prcnt).val('');
                                      $("#work_percent" + data_wrk_prcnt).val('');
                                      $("#work_value" + data_wrk_prcnt).val('');
                                      $("#work_percent1" + data_wrk_prcnt).val('');
                                      alert("For 100% of work assigned qty should be match with given working unit.");
                                  }
                                  var smprcnt = prcnt + ttl_prcnt;
                                  if (smprcnt > 100) {
                                      $("#wrkng_unit" + data_wrk_prcnt).val('');
                                      $("#work_percent" + data_wrk_prcnt).val('');
                                      $("#work_value" + data_wrk_prcnt).val('');
                                      $("#work_percent1" + data_wrk_prcnt).val('');
                                      alert("Percent of work should not be greater than 100%");
                                  }
                                  if (smprcnt == 100 && (ttl_wrk_unt != asgnd_unit)) {
                                      $("#wrkng_unit" + data_wrk_prcnt).val('');
                                      $("#work_percent" + data_wrk_prcnt).val('');
                                      $("#work_value" + data_wrk_prcnt).val('');
                                      $("#work_percent1" + data_wrk_prcnt).val('');
                                      alert("For 100%  work complete  No of unit left must be same with working unit.");
                                  }
                              });
                          });
                          $(document).ready(function() {
                              $(".content1" + z).hide();
                              // alert(sup_id);
                              $("#activity" + z).change(function() {
                                  var dtcontent1 = $(this).attr("data-id");
                                  var actvt = $(this).val();
                                  if (actvt == 'Completed') {
                                      $('#wrkng_unit' + dtcontent1).attr('required', true);
                                      $(".content1" + dtcontent1).show();
                                  }
                                  else {
                                      $('#wrkng_unit' + dtcontent1).attr('required', false);
                                      $(".content1" + dtcontent1).hide();
                                      $("#wrkng_unit" + dtcontent1).val('');
                                      $("#work_percent" + dtcontent1).val('');
                                      $("#work_value" + dtcontent1).val('');
                                      $("#work_percent1" + dtcontent1).val('');
                                  }
                              });
                          });
                          $(document).ready(function() {
                              $("#prjproblems" + z).click(function() {
                                  var clck = $(this).attr("data-id");
                                  if ($("#prjproblems" + clck).is(":checked")) {
                                      $("#prjproble" + clck).show();
                                  }
                                  else {
                                      $("#prjproble" + clck).hide();
                                  }
                              });
                          });
                              $(document).ready(function() {
                              $("#wrkupdt" + z).click(function() {
                                  var wrkp = $(this).attr("data-id");
                                  if ($("#wrkupdt" + wrkp).is(":checked")) {
                                      $("#wrkupdate" + wrkp).show();
                                  }
                                  else {
                                      $("#wrkupdate" + wrkp).hide();
                                  }
                              });
                          });
                             $(document).ready(function() {
                              $("#wrkupdtno" + z).click(function() {
                                  var wrkpno = $(this).attr("data-id");
                                  if ($("#wrkupdtno" + wrkpno).is(":checked")) {
                                      $("#wrkupdateno" + wrkpno).show();
                                  }
                                  else {
                                      $("#wrkupdateno" + wrkpno).hide();
                                  }
                              });
                          });
                    //       $(document).ready(function() {
                    //     $("#wrkupdt" + z).click(function(e) { // Add 'e' as a parameter
                    //         var wrkp = $(this).attr("data-id");
                    //         var checkbox_ca = $(this).is(":checked"); // Use $(this) instead of repeating the selector

                    //         if (checkbox_ca) {
                    //             $("#wrkupdate" + wrkp).show();
                    //         } else {
                    //             $("#wrkupdate" + wrkp).hide();
                    //         }
                    //     });
                    // });

                          $(document).ready(function() {
                          $("#jo_no" + z).change(function() {
                              var prcntdata = $(this).attr("data-id");
                              var spj = $("#sub_projs" + prcntdata).val();
                              var prjid = $("#projects" + prcntdata).val();
                              var sub_work = $("#sub_work" + prcntdata).val();
                              var habitat = $("#hids" + prcntdata).val();
                              var vendor_name = $("#vendor_name" + prcntdata).val();
                              var did = $("#dids" + prcntdata).val();
                              var bid = $("#bids" + prcntdata).val();
                              var gid = $("#gids" + prcntdata).val();
                              var vid = $("#vids" + prcntdata).val();
                              var jo_no = $(this).val();
                              if (jo_no != "") {
                                  $.ajax({
                                      url: "get_ttl_prcnt.php",
                                      data: {
                                          pjd: prjid,
                                          spjd: spj,
                                          did: did,
                                          bid: bid,
                                          gid: gid,
                                          vid: vid,
                                          habitat: habitat,
                                          sub_work: sub_work,
                                          vendor_name: vendor_name,
                                          jo_no: jo_no
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                          var resp = $.trim(response);
                                          var str = resp;
                                          var unit_id = str.split("*");
                                          $("#ttl_prcnt" + prcntdata).val(unit_id[0]);
                                          $("#shw_pct" + prcntdata).text(unit_id[1]);
                                          $("#shw_pctn" + prcntdata).val(unit_id[2]);
                                          $("#shw_vlu" + prcntdata).text(unit_id[3]);
                                          $("#ttl_wrk_unt" + prcntdata).val(unit_id[4]);
                                      }
                                  });
                              }
                          });
                          $("#jo_no" + z).change(function() {
                              var wrkdata = $(this).attr("data-id");
                              var spj = $("#sub_projs" + wrkdata).val();
                              var prjid = $("#projects" + wrkdata).val();
                              var sub_work = $("#sub_work" + wrkdata).val();
                              var habitat = $("#hids" + wrkdata).val();
                              var vendor_name = $("#vendor_name" + wrkdata).val();
                              var did = $("#dids" + wrkdata).val();
                              var bid = $("#bids" + wrkdata).val();
                              var gid = $("#gids" + wrkdata).val();
                              var vid = $("#vids" + wrkdata).val();
                              var jo_no = $(this).val();
                              if (jo_no != "") {
                                  $.ajax({
                                      url: "get_worktotal.php",
                                      data: {
                                          pjd: prjid,
                                          spjd: spj,
                                          did: did,
                                          bid: bid,
                                          gid: gid,
                                          vid: vid,
                                          habitat: habitat,
                                          sub_work: sub_work,
                                          vendor_name: vendor_name,
                                          jo_no: jo_no
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                          var resp = $.trim(response);
                                          if (resp != "") {
                                              $("#worktotal" + wrkdata).show();
                                              $("#shw_pcts" + wrkdata).text(resp);
                                              $("#shw_pctsn" + wrkdata).val(resp);
                                          }
                                          else {
                                              $("#worktotal" + wrkdata).hide();
                                              $("#shw_pcts" + wrkdata).text('');
                                              $("#shw_pctsn" + wrkdata).val('');
                                          }
                                      }
                                  });
                                  $.ajax({
                                      url: "joborder_worktotal.php",
                                      data: {
                                          pjd: prjid,
                                          spjd: spj,
                                          did: did,
                                          bid: bid,
                                          gid: gid,
                                          vid: vid,
                                          habitat: habitat,
                                          sub_work: sub_work,
                                          vendor_name: vendor_name,
                                          jo_no: jo_no
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                          var respd = $.trim(response);
                                          if (respd != "") {
                                              $("#shw_pcts" + wrkdata).text(respd);
                                          }
                                      }
                                  });
                                  $.ajax({
                                      url: "joborder_workupdate_chk.php",
                                      data: {
                                          pjd: prjid,
                                          spjd: spj,
                                          did: did,
                                          bid: bid,
                                          gid: gid,
                                          vid: vid,
                                          habitat: habitat,
                                          sub_work: sub_work,
                                          vendor_name: vendor_name,
                                          jo_no: jo_no
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                          var respd = $.trim(response);
                                          if (respd != "") {
                                              $("#shw_err" + wrkdata).html(respd);
                                              //$("#dailysbmt"+wrkdata).prop('disabled',true);
                                          }
                                          else {
                                              $("#shw_err" + wrkdata).html('');
                                              $("#dailysbmt" + wrkdata).prop('disabled', false);
                                          }
                                      }
                                  });
                              }
                          });
                          $(document).ready(function() {
                              $("#jo_no" + z).change(function() {

                                  var wrkper = $(this).attr("data-id");
                                  var jo_no = $("#jo_no"+wrkper).val();
                                  var sub_work = $("#sub_work" + wrkper).val();
                                  var habitat = $("#hids" + wrkper).val();
                                  var vendor_name = $("#vendor_name" + wrkper).val();
                                  // var z = 1;
                                  if (jo_no != "") {
                                      $.ajax({
                                          url: "get_show_percent.php",
                                          data: {
                                              vid: vendor_name,
                                              sid: sub_work,
                                              hab_nm: habitat,
                                              zi: z,
                                              jo_no:jo_no
                                          },
                                          type: 'POST',
                                          success: function(response) {
                                              var resp = $.trim(response);
                                              $("#show_percent" + wrkper).html(resp);
                                          }
                                      });
                                  }
                              });
                          });
                          $(document).ready(function() {
                              $("#jo_no" + z).change(function() {
                                  var wrkperqty = $(this).attr("data-id");
                                  var sub_work = $("#sub_work" + wrkperqty).val();
                                  var habitat = $("#hids" + wrkperqty).val();
                                  var vendor_name = $("#vendor_name" + wrkperqty).val();
                                  var project_name = $("#projects" + wrkperqty).val();
                                  var sub_project = $("#sub_projs" + wrkperqty).val();
                                  var jo_no = $("#jo_no" + wrkperqty).val();
                                  // var z = 1;
                                  if (jo_no != "") {
                                      $.ajax({
                                          url: "get_asgn_qty.php",
                                          data: {
                                              vid: vendor_name,
                                              sid: sub_work,
                                              hab_nm: habitat,
                                              zi: z,
                                              p_nm: project_name,
                                              sp_nm: sub_project,
                                              jo_no: jo_no
                                          },
                                          type: 'POST',
                                          success: function(response) {
                                              var resp = $.trim(response);
                                              var str = resp;
                                              var unit_id = str.split("*");
                                              $("#asgnd_unit" + wrkperqty).val(unit_id[0]);
                                              $("#lft_unit" + wrkperqty).val(unit_id[1]);
                                              $("#unit_prcnt" + wrkperqty).val(unit_id[2]);
                                          }
                                      });
                                  }
                                  else {
                                      $("#asgnd_unit" + wrkperqty).val('');
                                      $("#lft_unit" + wrkperqty).val('');
                                      $("#unit_prcnt" + wrkperqty).val('');
                                  }
                              });
                          });
//                           $(document).ready(function() {
//                               $("#vendor_name" + z).change(function() {
//                                   var vndrdt = $(this).attr("data-id");
//                                    $("#matid" + vndrdt).html('');
//                                   var sub_id = $("#sub_work" + vndrdt).val();
//                                   var prj = $("#projects" + vndrdt).val();
//                                   var spj = $("#sub_projs" + vndrdt).val();
//                                   var vnd_id = $("#vendor_name" + vndrdt).val();
//                                   var habt = $("#hids" + vndrdt).val();
//                                   if (vnd_id != "") {
//                                       $.ajax({
//                                           url: "dpr_getmat.php",
//                                           data: {
//                                               s_id: sub_id,
//                                               pid: prj,
//                                               sp_id: spj,
//                                               vndrn: vnd_id,
//                                               hab_nmd: habt
//                                           },
//                                           type: 'POST',
//                                           success: function(response) {
//                                               var resp = $.trim(response);
//                                               // $("#matid" + vndrdt).html(resp);
//                                                if (resp != "") {
//                                                       $("#matid" + vndrdt).html(resp);
//                                                       // $("#dailysbmt").prop('disabled',true);
//                                                   }
//                                                   else {
//                                                        $("#matid" + vndrdt).remove();
//                                                   }
//                                           }
//                                       });
//                                   }
//                               });
//                                 $("#dailysbmt").click(function(){
//      var sub_id = $("#sub_work").val();
//   var vnd_id = $("#vendor_name").val();
//   var habt = $("#hids").val();
//     var checked = $(".mxchk" + habt + vnd_id + sub_id + ":checked").length > 0;
//     alert(checked);
//     if (!checked){
//         alert("Please check at least one checkbox");
//         return false;
//            }
   
// });
//                             });
                         $(document).ready(function() {
    var currentDataId; // Variable to store current data-id value
$("#vendor_name" + z).change(function() {
    // $("[id^='vendor_name']").change(function() {
        currentDataId = $(this).attr("data-id");
        $("#matid" + currentDataId).html('');
        var sub_id = $("#sub_work" + currentDataId).val();
        var prj = $("#projects" + currentDataId).val();
        var spj = $("#sub_projs" + currentDataId).val();
        var vnd_id = $("#vendor_name" + currentDataId).val();
        var habt = $("#hids" + currentDataId).val();

        if (vnd_id != "") {
            $.ajax({
                url: "dpr_getmat_app.php",
                data: {
                    s_id: sub_id,
                    pid: prj,
                    sp_id: spj,
                    vndrn: vnd_id,
                    hab_nmd: habt,
                    dynamicid:currentDataId
                },
                type: 'POST',
                success: function(response) {
                    var resp = $.trim(response);
                    if (resp != "") {
                        $("#matid" + currentDataId).html(resp);
                    } else {
                        $("#matid" + currentDataId).remove();
                    }
                }
            });
        }
    });

    $("[id^='dailysbmt']").click(function() {
        if (!currentDataId) {
            console.error("Data-id not available for dailysbmt button.");
            return;
        }
        var sub_ids = $("#sub_work" + currentDataId).val();
        var vnd_ids = $("#vendor_name" + currentDataId).val();
        var habts = $("#hids" + currentDataId).val();
        var matids = $("#matid" + currentDataId).html();
        var checkss = $(".mxchk" + habts.replace(/\s/g, '') + vnd_ids + sub_ids).length > 0;
        if (checkss) {
            var checked = $(".mxchk" + habts.replace(/\s/g, '') + vnd_ids + sub_ids + ":checked").length > 0;
        //var checked = $(".mxchk" + habts + vnd_ids + sub_ids + ":checked").length > 0;
            if (!checked && matids.trim() != "" && sub_ids != '' && vnd_ids != '') {
            alert("Please select at least one material for consumption");
            return false;
        }
      }
    });
});
                           $(document).ready(function () {
            // Initialize Select2
            // function clearSpecificFields(fields) {
            //     fields.each(function() {
            //         if ($(this).is('select')) {
            //             $(this).val(null).trigger('change'); // Reset select element to the first option
            //         } else if ($(this).is('input[type="text"]')) {
            //             $(this).val(''); // Clear text input
            //         } else if ($(this).is('textarea')) {
            //             $(this).val(''); // Clesar textarea
            //         }
            //     });
            // }

            function clearFieldsAndHide(selector) {
                $(selector).hide();
                // clearSpecificFields($(selector).find('select, input[type="text"], textarea'));
            }

            $('#wrkupdt'+ z).change(function () {
                if ($(this).is(':checked')) {
                    newID = $(this).attr("data-id");
                    $('#wrkupdtno'+ newID).prop('checked', false);
                    clearFieldsAndHide('#wrkupdateno'+ newID);
                    $('#wrkupdate'+ newID).show();
                    $('#matid'+ newID).html("");
                    $('#vw_all'+ newID).html("");
                } else {
                    clearFieldsAndHide('#wrkupdate'+ newID);
                }
            });

            $('#wrkupdtno'+ z).change(function () {
                if ($(this).is(':checked')) {
                    newID2 = $(this).attr("data-id");
                    $('#wrkupdt'+ newID2).prop('checked', false);
                    clearFieldsAndHide('#wrkupdate'+ newID2);
                    $('#wrkupdateno'+ newID2).show();
                    $('#matid'+ newID2).html("");
                    $('#vw_all'+ newID2).html("");
                } else {
                    clearFieldsAndHide('#wrkupdateno'+ newID2);
                }
            });
        });
$(document).ready(function() {
    $(document).on('input', '.no_of_labour', function() {
        var z = $(this).data('id'); // Get the unique identifier for this set of fields
        var numberOfLabour = parseInt($(this).val());
        var container = $('#input_container' + z);
        container.empty(); // Clear previous content

        // Add new input fields based on the entered number
        for (var i = 0; i < numberOfLabour; i++) {
            var inputContainerId = 'input_container' + z + '_' + i; // Unique ID for each input container
            var colDiv = $('<div>').addClass('col-lg-6');

            var inputPairDiv = $('<div>').addClass('input-pair');

            var nameLabel = $('<label>').text('Name:');
            var nameInput = $('<input>').attr({
                type: 'text',
                name: 'lbr_name' + z + '[]',
                placeholder: 'Name ' + (i + 1),
                class: 'form-control',
                required: true
            });

            var numberLabel = $('<label>').text('Number:');
            var numberInput = $('<input>').attr({
                type: 'text',
                name: 'lbr_number' + z + '[]',
                placeholder: 'Number ' + (i + 1),
                class: 'form-control',
                required: true
            });

            // Add space between Name input and Number label
            var space = $('<span>').html('&nbsp;&nbsp;');
            inputPairDiv.append(nameLabel, nameInput, space, numberLabel, numberInput);
            colDiv.append(inputPairDiv);
            container.append(colDiv);

            // Add event listener to numberInput for input event
            numberInput.on('input', function() {
                // Remove non-numeric characters and limit to 10 digits
                $(this).val($(this).val().replace(/[^0-9]/g, '').slice(0, 10));
            });

            // Add event listener to nameInput for input event
            nameInput.on('input', function() {
                // Remove non-alphabetic characters
                $(this).val($(this).val().replace(/[^a-zA-Z\s]/g, ''));
            });
        }
    });

    // Initially trigger input event to generate fields for default value
    $('.no_of_labour').trigger('input');
});

                          });
                          z++;
                          });
                          $(wrapper).on("click", ".remove_material3", function(e) { //user click on remove text
                          e.preventDefault();
                          $(this).parent('#append3').remove();
                          i--;
                          });
                          });
                           </script>
                           <script type = "text/javascript">
                            function loadSubProjectt(project) {
                                  let subprojhtml = '';
                                  if (project != '') {
                                      $.ajax({
                                          url: "new_dpr_subproject.php",
                                          data: {
                                              s_id: project
                                          },
                                          dataType: "json",
                                          type: 'POST',
                                          success: function(data) {
                                              subprojhtml += '<option value="">--SELECT SUB PROJECT--</option>';
                                              $.each(data.arr_subproj_all, function() {
                                                  if (this.nody == "1") {
                                                      subprojhtml += '<option value="' + this.subproj_id + '">' + this.subproj_name + '</option>';
                                                  }
                                                  if (this.nody == "0") {
                                                      subprojhtml += '<option value="">No Data Found...</option>';
                                                  }
                                              });
                                              $('#sub_projt').html(subprojhtml);
                                          }
                                      });
                                  }
                              } 
                              $(document).ready(function() {
    // Fetch project and subproject details when sub_project dropdown changes
    $("#sub_projt").change(function() {
        var project_id = $("#projectt").val();
        var sub_project = $("#sub_projt").val();

        if (project_id != "") {
            $.ajax({
                url: "getpcid.php", // Your PHP script for fetching coordinators
                type: 'POST',
                data: {
                    p_id: project_id,
                    sp_id: sub_project
                },
                success: function(response) {
                    var coordinators = JSON.parse(response); // Parse the JSON response

                    // Clear current options in the select element
                    $('#pcnms').empty();

                    // Populate the select options dynamically
                    if (coordinators.length > 0) {
                        coordinators.forEach(function(coordinator) {
                            var option = $("<option></option>")
                                .attr("value", coordinator.id)
                                .text(coordinator.name)
                                .attr("selected", "selected"); // By default, selected

                            $('#pcnms').append(option);
                        });

                        // Re-initialize selectize after populating the select
                        if ($('#pcnms').data('selectize')) {
                            $('#pcnms')[0].selectize.destroy();
                        }
                        $('#pcnms').selectize({
                            plugins: ['remove_button'],
                            persist: false
                        });
                    } else {
                        $('#pcnms').append('<option>No coordinators found</option>');
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error("Error: ", textStatus, errorThrown);
                }
            });
        }
    });

    // Show the coordinator details when checkbox is clicked
    $("#prjproblemstss").click(function() {
        if ($(this).is(":checked")) {
            $("#pc-detailss").show();  // Show the details
        } else {
            $("#pc-detailss").hide();  // Hide the details if unchecked
        }
    });
});
                              </script> 
                              <script type = "text/javascript">
                               $(document).ready(function() {
                                  var maxfields = 15; //Maximum input boxes allowed
                                  var wrapper = $(".addMaterial2"); //Fields wrapper
                                  var addbtn = $(".Add2"); //Add button ID
                                  var i = 1; //initlal text box count
                                  var z = 2;
                                  $(addbtn).click(function(e) { //on add input button click
                                              e.preventDefault();
                                              if (i < maxfields) { //max input box allowed
                                                  i++; //text box increment

                                  $(wrapper).append('<div class="col-lg-12" id= "append2" style="margin-top:20px;"><div class="col-lg-3"><div class="form-group"><label for="godown">Select Godown</label><select name="godown[]" id="godown'+i+'"  data-id="'+i+'" class="form-control godown" required><option value="">------ SELECT ------</option><?php $efq=mysqli_query($con,"SELECT * FROM `prj_inventory` WHERE `status`='1'");  while ($getqry = mysqli_fetch_object($efq)) { echo '<option value="'. $getqry->id . '">' . $getqry->inventory_name .'</option>'; }?></select></div></div><div class="col-lg-3"><div class="form-group"><label for="project">Select Project</label><select name="projectt[]" id="projectt'+i+'"  data-id="'+i+'" class="form-control project"><option value="">------ SELECT ------</option><?php $efq=mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1'");  while ($getqry = mysqli_fetch_object($efq)) { echo '<option value="'. $getqry->id . '">' . $getqry->pname .'</option>'; }?></select></div></div><div class="col-lg-3"><div class="form-group" id="sub" ><label for="sub_project">Sub Project</label><select name="sub_projt[]" id="sub_projt'+i+'" data-id="'+i+'" class="form-control" required><option value="">--No Data--</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="bfrwrkpic">Picture</label><input type="file" name="bfrwrkpict[]" id="bfrwrkpict'+i+'" required class="form-control"></div></div><label>Action</label><br><button class="btn btn-danger remove_material2">X</button><div class="row">  <div class="col-lg-3"><div class="form-group"><label for="workdtls">Material Issue</label><textarea name="materialissuet[]" id="materialissuet" placeholder="Enter Material Issue Details" required class="form-control" ></textarea></div></div><div class="col-lg-3"><div class="form-group"><label for="workdtls">Material Receive</label><textarea name="materialreceivet[]" id="materialreceivet" required placeholder="Enter Materials Received Details" class="form-control" ></textarea></div></div><div class="col-lg-3"><div class="form-group"><label for="workdtls">Work Details</label><textarea name="workdtlst[]" id="wrkdtlst" placeholder="Enter Remarks" class="form-control" ></textarea></div></div> <div class="col-lg-12" style=" color: red;"><label for="prjproblems">Having any payment related issue or material issue or any other problems(If Yes):</label><input type="checkbox" class="form-check-input" id="prjproblemstss'+i+'" data-id="'+i+'" name="prjproblemstss"><div id="pc-detailss'+i+'" data-id="'+i+'" style="display:none;"><div class="form-group"><label for="pcnm">Project Coordinator</label><select name="pcnm[]" id="pcnms'+i+'" data-id="'+i+'" class="form-control" multiple></select></div></div></div> <div class="col-lg-12" id="prjproblet'+i+'" data-id="'+i+'" style="display: none;"><div class="form-group"><label for="prjproblemss"></label><textarea name="prjproblemst[]" rows="3" autocomplete="off" id="prjproblemst'+i+'" data-id="'+i+'" placeholder="Enter Problems" class="form-control" ></textarea></div></div> </div></div>'); //add input box
                              }
                                              $("#projectt" + z).change(function() {
                                                  var dataId = $(this).attr("data-id");
                                                  var project = $("#projectt" + dataId).val();
                                                  let subprojhtml = '';
                                                  {
                                                      if (project != '') {
                                                          $.ajax({
                                                              url: "new_dpr_subproject.php",
                                                              data: {
                                                                  s_id: project
                                                              },
                                                              dataType: "json",
                                                              type: 'POST',
                                                              success: function(data) {
                                                                  subprojhtml += '<option value="">--SELECT SUB PROJECT--</option>';
                                                                  $.each(data.arr_subproj_all, function() {
                                                                      if (this.nody == "1") {
                                                                          subprojhtml += '<option value="' + this.subproj_id + '">' + this.subproj_name + '</option>';
                                                                      }
                                                                      if (this.nody == "0") {
                                                                          subprojhtml += '<option value="">No Data Found...</option>';
                                                                      }
                                                                  });
                                                                  $('#sub_projt' + dataId).html(subprojhtml);
                                                              }
                                                          });
                                                      }
                                                  }
                                              });
                                              $("#sub_projt"+z).change(function() {
        var data_bmvls = $(this).attr("data-id");  // Get the data-id attribute dynamically
        var project_id = $("#projectt" + data_bmvls).val();  // Modify the selector to include data-id
        var sub_project = $("#sub_projt" + data_bmvls).val();  // Modify the selector to include data-id

        if (project_id != "") {
            $.ajax({
                url: "getpcid.php", // Your PHP script for fetching coordinators
                type: 'POST',
                data: {
                    p_id: project_id,
                    sp_id: sub_project
                },
                success: function(response) {
                    var coordinators = JSON.parse(response); // Parse the JSON response

                    // Clear current options in the select element
                    $('#pcnms' + data_bmvls).empty();  // Modify the selector to include data-id

                    // Populate the select options dynamically
                    if (coordinators.length > 0) {
                        coordinators.forEach(function(coordinator) {
                            var option = $("<option></option>")
                                .attr("value", coordinator.id)
                                .text(coordinator.name)
                                .attr("selected", "selected"); // By default, selected

                            $('#pcnms' + data_bmvls).append(option);  // Modify the selector to include data-id
                        });

                        // Re-initialize selectize after populating the select
                        if ($('#pcnms' + data_bmvls).data('selectize')) {
                            $('#pcnms' + data_bmvls)[0].selectize.destroy();  // Modify the selector to include data-id
                        }
                        $('#pcnms' + data_bmvls).selectize({
                            plugins: ['remove_button'],
                            persist: false
                        });
                    } else {
                        $('#pcnms' + data_bmvls).append('<option>No coordinators found</option>');  // Modify the selector to include data-id
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error("Error: ", textStatus, errorThrown);
                }
            });
        }
    });

                // Show the coordinator details when checkbox is clicked
                $("#prjproblemstss"+ z).click(function() {
                    var clckss = $(this).attr("data-id");
                    if ($(this).is(":checked")) {
                        $("#pc-detailss"+ clckss).show();  // Show the details
                    } else {
                        $("#pc-detailss"+ clckss).hide();  // Hide the details if unchecked
                    }
                });
                                          $(document).ready(function() {
                                                // Use event delegation to handle clicks on dynamically generated checkboxes
                                                $(document).on('click', "[id^='prjproblemstss']", function() {
                                                    var clcks = $(this).attr("data-id");
                                                    if ($(this).is(":checked")) {
                                                        $("#prjproblet" + clcks).show();
                                                    } else {
                                                        $("#prjproblet" + clcks).hide();
                                                    }
                                                });
                                            });

                                              z++;
                                              });
                                              $(wrapper).on("click", ".remove_material2", function(e) { //user click on remove text
                                              e.preventDefault();
                                              $(this).parent('#append2').remove();
                                              i--;
                                              });
                                              }); 
                                             </script> 
                                              <script> 
                                                  $(document).ready(function() {
                                                  $("#sub_projs").change(function() {
                                                      var sup_id = '<?php echo $empid; ?>'
                                                      //alert(sup_id);
                                                      var prj_id = $("#projects").val();
                                                      var sub_project = $("#sub_projs").val();
                                                      if (prj_id != "") {
                                                          $.ajax({
                                                              url: "get_dpr_subwork.php",
                                                              data: {
                                                                  p_id: prj_id,
                                                                  sid: sup_id,
                                                                  sp_id: sub_project
                                                              },
                                                              type: 'POST',
                                                              success: function(response) {
                                                                  var resp = $.trim(response);
                                                                  $("#sub_work").html(resp);
                                                              }
                                                          });
                                                      }
                                                  });
                                                  $("#sub_projs").change(function() {
                                                      var sup_id = '<?php echo $empid; ?>'
                                                      //alert(sup_id);
                                                      var prj_id = $("#projects").val();
                                                      var sub_project = $("#sub_projs").val();
                                                      if (prj_id != "") {
                                                          $.ajax({
                                                              url: "get_dpr_subwork.php",
                                                              data: {
                                                                  p_id: prj_id,
                                                                  sid: sup_id,
                                                                  sp_id: sub_project
                                                              },
                                                              type: 'POST',
                                                              success: function(response) {
                                                                  var resp = $.trim(response);
                                                                  $("#sub_work_new").html(resp);
                                                              }
                                                          });
                                                      }
                                                  });
                                              }); </script> 
                                                  <script> 
                                                  $(document).ready(function() {
                                                  $("#hids").change(function() {
                                                      var sup_id = '<?php echo $empid; ?>'
                                                      //alert(sup_id);
                                                      var prj_id = $("#projects").val();
                                                      var sub_project = $("#sub_projs").val();
                                                      var hab = $("#hids").val();
                                                      var vlg_id = $("#vids").val();
                                                      var sub_work = $("#sub_work").val();
                                                      if (prj_id != "") {
                                                          $.ajax({
                                                              url: "get_dpr_vendor.php",
                                                              data: {
                                                                  p_id: prj_id,
                                                                  sid: sub_project,
                                                                  hab_nm: hab,
                                                                  vlg: vlg_id,
                                                                  sub_work: sub_work
                                                              },
                                                              type: 'POST',
                                                              success: function(response) {
                                                                  var resp = $.trim(response);
                                                                  $("#vendor_name").html(resp);
                                                              }
                                                          });
                                                      }
                                                  });
                                                  $("#hids").change(function() {
                                                      var sup_id = '<?php echo $empid; ?>'
                                                      //alert(sup_id);
                                                      var prj_id = $("#projects").val();
                                                      var sub_project = $("#sub_projs").val();
                                                      var hab = $("#hids").val();
                                                      var vlg_id = $("#vids").val();
                                                      var sub_work = $("#sub_work_new").val();
                                                      if (prj_id != "") {
                                                          $.ajax({
                                                              url: "get_dpr_vendor.php",
                                                              data: {
                                                                  p_id: prj_id,
                                                                  sid: sub_project,
                                                                  hab_nm: hab,
                                                                  vlg: vlg_id,
                                                                  sub_work: sub_work
                                                              },
                                                              type: 'POST',
                                                              success: function(response) {
                                                                  var resp = $.trim(response);
                                                                  $("#vendor_name_new").html(resp);
                                                              }
                                                          });
                                                      }
                                                  });
                                                  $("#sub_work").change(function() {

                                                      var sup_id = '<?php echo $empid; ?>'
                                                      //alert(sup_id);
                                                       // $("#matid").hide();
                                                      var prj_id = $("#projects").val();
                                                      var sub_project = $("#sub_projs").val();
                                                      var hab = $("#hids").val();
                                                      var vlg_id = $("#vids").val();
                                                      var sub_work = $("#sub_work").val();
                                                      $("#matid").html('');
                                                      if (prj_id != "") {
                                                          $.ajax({
                                                              url: "get_dpr_vendor.php",
                                                              data: {
                                                                  p_id: prj_id,
                                                                  sid: sub_project,
                                                                  hab_nm: hab,
                                                                  vlg: vlg_id,
                                                                  sub_work: sub_work
                                                              },
                                                              type: 'POST',
                                                              success: function(response) {
                                                                  var resp = $.trim(response);
                                                                  $("#vendor_name").html(resp);
                                                              }
                                                          });
                                                      }
                                                  });
                                                   $("#sub_work_new").change(function() {

                                                      var sup_id = '<?php echo $empid; ?>'
                                                      //alert(sup_id);
                                                       // $("#matid").hide();
                                                      var prj_id = $("#projects").val();
                                                      var sub_project = $("#sub_projs").val();
                                                      var hab = $("#hids").val();
                                                      var vlg_id = $("#vids").val();
                                                      var sub_work = $("#sub_work_new").val();
                                                      $("#matid").html('');
                                                      if (prj_id != "") {
                                                          $.ajax({
                                                              url: "get_dpr_vendor.php",
                                                              data: {
                                                                  p_id: prj_id,
                                                                  sid: sub_project,
                                                                  hab_nm: hab,
                                                                  vlg: vlg_id,
                                                                  sub_work: sub_work
                                                              },
                                                              type: 'POST',
                                                              success: function(response) {
                                                                  var resp = $.trim(response);
                                                                  $("#vendor_name_new").html(resp);
                                                              }
                                                          });
                                                      }
                                                  });
                                                  $("#vendor_name").change(function() {
                                                      var sup_id = '<?php echo $empid; ?>'
                                                      //alert(sup_id);
                                                      var prj_id = $("#projects").val();
                                                      var sub_project = $("#sub_projs").val();
                                                      var hab = $("#hids").val();
                                                      var vlg_id = $("#vids").val();
                                                      var sub_work = $("#sub_work").val();
                                                      var vendor_id = $("#vendor_name").val();
                                                      if (prj_id != "") {
                                                          $.ajax({
                                                              url: "get_dpr_vendor_jo.php",
                                                              data: {
                                                                  p_id: prj_id,
                                                                  sid: sub_project,
                                                                  hab_nm: hab,
                                                                  vlg: vlg_id,
                                                                  sub_work: sub_work,
                                                                  vendor_id: vendor_id
                                                              },
                                                              type: 'POST',
                                                              success: function(response) {
                                                                  var resp = $.trim(response);
                                                                  $("#jo_no").html(resp);
                                                              }
                                                          });
                                                      }
                                                  });
                                                  $("#vendor_name_new").change(function() {
                                                      var sup_id = '<?php echo $empid; ?>'
                                                      //alert(sup_id);
                                                      var prj_id = $("#projects").val();
                                                      var sub_project = $("#sub_projs").val();
                                                      var hab = $("#hids").val();
                                                      var vlg_id = $("#vids").val();
                                                      var sub_work = $("#sub_work_new").val();
                                                      var vendor_id = $("#vendor_name_new").val();
                                                      if (prj_id != "") {
                                                          $.ajax({
                                                              url: "get_dpr_vendor_jo.php",
                                                              data: {
                                                                  p_id: prj_id,
                                                                  sid: sub_project,
                                                                  hab_nm: hab,
                                                                  vlg: vlg_id,
                                                                  sub_work: sub_work,
                                                                  vendor_id: vendor_id
                                                              },
                                                              type: 'POST',
                                                              success: function(response) {
                                                                  var resp = $.trim(response);
                                                                  $("#jo_no_new").html(resp);
                                                              }
                                                          });
                                                      }
                                                  });
                                                  $("#vendor_name").change(function() { 
                                                     $("#vw_all").html('');
                                                    var p_id = $("#projects").val();
                                                    var spi = $("#sub_projs").val();
                                                    var vendor_id = $("#vendor_name").val();
                                                    var hab = $("#hids").val();
                                                    var sub_id = $("[id='sub_work']").val();

                                                    //alert(p_id);
                                                    if(vendor_id != "") {
                                                      $.ajax({
                                                        url:"new_dpr_material.php",
                                                        data:{prid:p_id,spr_id:spi,vndrn:vendor_id,hab_nmd:hab,sub_id:sub_id},
                                                        type:'POST',
                                                        success:function(response) {
                                                          var resp = $.trim(response);
                                                           if (resp != "") {
                                                              $("#vw_all").html(resp);
                                                              selectedMaterials = [];
                                                              // $("#dailysbmt").prop('disabled',true);
                                                          }
                                                          else {
                                                               $("#vw_all").remove();
                                                          }
                                                        }
                                                      });
                                                    }
                                                  });
                                              }); 
                                              </script> 
                                              <script>
                                               $(document).ready(function() {
                                                  $("#hids").change(function() {
                                                      var sup_id = '<?php echo $empid; ?>'
                                                      //alert(sup_id);
                                                      var prj_id = $("#projects").val();
                                                      var sub_project = $("#sub_projs").val();
                                                      var hab = $("#hids").val();
                                                      // var vlg_id = $("#vid").val();
                                                      if (prj_id != "") {
                                                          $.ajax({
                                                              url: "get_dpr_unit.php",
                                                              data: {
                                                                  p_id: prj_id,
                                                                  sid: sub_project,
                                                                  hab_nm: hab
                                                              },
                                                              type: 'POST',
                                                              success: function(response) {
                                                                  var resp = $.trim(response);
                                                                  //$("#total_unit").val(resp);
                                                                  var str = resp;
                                                                  var unit_id = str.split("*");
                                                                  $("#total_unit").val(unit_id[0]);
                                                                  $("#curnt_unit").val(unit_id[1]);
                                                              }
                                                          });
                                                      }
                                                  });
                                              }); </script> 
                                               <script > 
                                                  $(document).ready(function() {
                                                  $("#wrkng_unit").keyup(function() {
                                                      var wrk = parseFloat($("#wrkng_unit").val());
                                                      var cmp = parseFloat($("#lft_unit").val());
                                                      var unit_prcnt = $("#unit_prcnt").val();
                                                      // alert(unit_prcnt);
                                                      var ttl = $("#test_vlu").val();
                                                      var ttl_wrk_unt = $("#ttl_wrk_unt").val();
                                                      var shw_pctn = $("#shw_pctn").val();
                                                      var sub_work = $("#sub_work").val();
                                                      var habitat = $("#hids").val();
                                                      var vendor_name = $("#vendor_name").val();
                                                      var jo_no = $("#jo_no").val();
                                                      if (wrk > cmp) {
                                                          $("#wrkng_unit").val('');
                                                          $("#work_percent").val('');
                                                          $("#work_value").val('');
                                                          $("#work_percent1").val('');
                                                          wrk = '';
                                                          alert("Working unit should not be greater than no of unit left");
                                                      }
                                                      if (wrk != "") {
                                                          $.ajax({
                                                              url: "get_ttl_prcnt.php",
                                                              data: {
                                                                  wrk_unt: wrk,
                                                                  untp: unit_prcnt,
                                                                  ttl_vlu: ttl,
                                                                  ttlw: ttl_wrk_unt,
                                                                  shwp: shw_pctn,
                                                                  cmp: cmp,
                                                                  habitat: habitat,
                                                                  sub_work: sub_work,
                                                                  vendor_name: vendor_name,
                                                                  jo_no: jo_no
                                                              },
                                                              type: 'POST',
                                                              success: function(response) {
                                                                  var resp = $.trim(response);
                                                                  var str = resp;
                                                                  var unit_id = str.split("*");
                                                                  $("#work_percent").val(unit_id[0]);
                                                                  $("#work_value").val(unit_id[1]);
                                                                  $("#work_percent1").val(unit_id[2]);
                                                                  var workp = (unit_id[0]);
                                                                  var shw = $("#shw_pctsn").val();
                                                                  var totshw = 100 - (shw);
                                                                  if (workp != "") {
                                                                      if (shw != "") {
                                                                          var toalpercs = totshw * (workp / 100).toFixed(2);
                                                                          $("#totalwork_percent").val(toalpercs);
                                                                      }
                                                                  }
                                                              }
                                                          });
                                                      }
                                                  });
                                              }); </script> 
                                                <script> 
                                                  $(document).ready(function() {
                                                  $("#work_percent").blur(function() {
                                                      var prcnt = parseFloat($(this).val());
                                                      var ttl_prcnt = parseFloat($("#ttl_prcnt").val());
                                                      var ttl_wrk_unt = $("#wrkng_unit").val();
                                                      var asgnd_unit = $("#asgnd_unit").val();
                                                      var lft_unit = $("#lft_unit").val();
                                                      
                                                      //alert(ttl_wrk_unt);alert(asgnd_unit);
                                                      var wp = parseFloat($("#work_percent1").val());
                                                      if (prcnt < wp) {
                                                          alert("Work Percent should not be less than " + wp + '%');
                                                          $("#work_percent").val(wp);
                                                      }
                                                      if ((prcnt == 100) && (ttl_wrk_unt != lft_unit)) {
                                                          $("#wrkng_unit").val('');
                                                          $("#work_percent").val('');
                                                          $("#work_value").val('');
                                                          $("#work_percent1").val('');
                                                          alert("For 100% of work assigned qty should be match with given working unit.");
                                                      }
                                                      var smprcnt = prcnt + ttl_prcnt;
                                                      //alert(smprcnt);
                                                      if (smprcnt > 100) {
                                                          $("#wrkng_unit").val('');
                                                          $("#work_percent").val('');
                                                          $("#work_value").val('');
                                                          $("#work_percent1").val('');
                                                          alert("Percent of work should not be greater than 100%");
                                                      }
                                                      if (smprcnt == 100 && (ttl_wrk_unt != lft_unit)) {
                                                          $("#wrkng_unit").val('');
                                                          $("#work_percent").val('');
                                                          $("#work_value").val('');
                                                          $("#work_percent1").val('');
                                                          alert("For 100%  work complete  No of unit left must be same with working unit.");
                                                      }
                                                  });
                                              }); </script> 
                                                  <script> 
                                                  $(document).ready(function() {
                                                  $(".content1").hide();
                                                  $("#activity").change(function() {
                                                      var actvt = $(this).val();
                                                      if (actvt == 'Completed') {
                                                          $('#wrkng_unit').attr('required', true);
                                                          $(".content1").show();
                                                      }
                                                      else {
                                                          $('#wrkng_unit').attr('required', false);
                                                          $(".content1").hide();
                                                          $("#wrkng_unit").val('');
                                                          $("#work_percent").val('');
                                                          $("#work_value").val('');
                                                          $("#work_percent1").val('');
                                                      }
                                                  });
                                              });
                                               </script> 
                                               <script> 
                                                  $(document).ready(function() {
                                                  $("#jo_no").change(function() {
                                                      var spj = $("#sub_projs").val();
                                                      var prjid = $("#projects").val();
                                                      var sub_work = $("#sub_work").val();
                                                      var habitat = $("#hids").val();
                                                      var vendor_name = $("#vendor_name").val();
                                                      var did = $("#dids").val();
                                                      var bid = $("#bids").val();
                                                      var gid = $("#gids").val();
                                                      var vid = $("#vids").val();
                                                      var jo_no = $(this).val();
                                                      if (jo_no != "") {
                                                          $.ajax({
                                                              url: "get_ttl_prcnt.php",
                                                              data: {
                                                                  pjd: prjid,
                                                                  spjd: spj,
                                                                  did: did,
                                                                  bid: bid,
                                                                  gid: gid,
                                                                  vid: vid,
                                                                  habitat: habitat,
                                                                  sub_work: sub_work,
                                                                  vendor_name: vendor_name,
                                                                  jo_no: jo_no
                                                              },
                                                              type: 'POST',
                                                              success: function(response) {
                                                                  var resp = $.trim(response);
                                                                  var str = resp;
                                                                  var unit_id = str.split("*");
                                                                  $("#ttl_prcnt").val(unit_id[0]);
                                                                  $("#shw_pct").text(unit_id[1]);
                                                                  $("#shw_pctn").val(unit_id[2]);
                                                                  $("#shw_vlu").text(unit_id[3]);
                                                                  $("#ttl_wrk_unt").val(unit_id[4]);
                                                              }
                                                          });
                                                      }
                                                  });
                                                  $("#jo_no").change(function() {
                                                      var spj = $("#sub_projs").val();
                                                      var prjid = $("#projects").val();
                                                      var sub_work = $("#sub_work").val();
                                                      var habitat = $("#hids").val();
                                                      var vendor_name = $("#vendor_name").val();
                                                      var did = $("#dids").val();
                                                      var bid = $("#bids").val();
                                                      var gid = $("#gids").val();
                                                      var vid = $("#vids").val();
                                                      var jo_no = $(this).val();
                                                      if (jo_no != "") {
                                                          $.ajax({
                                                              url: "get_worktotal.php",
                                                              data: {
                                                                  pjd: prjid,
                                                                  spjd: spj,
                                                                  did: did,
                                                                  bid: bid,
                                                                  gid: gid,
                                                                  vid: vid,
                                                                  habitat: habitat,
                                                                  sub_work: sub_work,
                                                                  vendor_name: vendor_name,
                                                                  jo_no: jo_no
                                                              },
                                                              type: 'POST',
                                                              success: function(response) {
                                                                  var resp = $.trim(response);
                                                                  if (resp != "") {
                                                                      $("#worktotal").show();
                                                                      $("#shw_pcts").text(resp);
                                                                      $("#shw_pctsn").val(resp);
                                                                  }
                                                                  else {
                                                                      $("#worktotal").hide();
                                                                      $("#shw_pcts").text('');
                                                                      $("#shw_pctsn").val('');
                                                                  }
                                                              }
                                                          });
                                                          $.ajax({
                                                              url: "joborder_worktotal.php",
                                                              data: {
                                                                  pjd: prjid,
                                                                  spjd: spj,
                                                                  did: did,
                                                                  bid: bid,
                                                                  gid: gid,
                                                                  vid: vid,
                                                                  habitat: habitat,
                                                                  sub_work: sub_work,
                                                                  vendor_name: vendor_name,
                                                                  jo_no: jo_no
                                                              },
                                                              type: 'POST',
                                                              success: function(response) {
                                                                  var respd = $.trim(response);
                                                                  if (respd != "") {
                                                                      $("#shw_pcts").text(respd);
                                                                  }
                                                              }
                                                          });
                                                          $.ajax({
                                                              url: "joborder_workupdate_chk.php",
                                                              data: {
                                                                  pjd: prjid,
                                                                  spjd: spj,
                                                                  did: did,
                                                                  bid: bid,
                                                                  gid: gid,
                                                                  vid: vid,
                                                                  habitat: habitat,
                                                                  sub_work: sub_work,
                                                                  vendor_name: vendor_name,
                                                                  jo_no: jo_no
                                                              },
                                                              type: 'POST',
                                                              success: function(response) {
                                                                  var respd = $.trim(response);
                                                                  if (respd != "") {
                                                                      $("#shw_err").html(respd);
                                                                      // $("#dailysbmt").prop('disabled',true);
                                                                  }
                                                                  else {
                                                                      $("#shw_err").html('');
                                                                      $("#dailysbmt").prop('disabled', false);
                                                                  }
                                                              }
                                                          });
                                                      }
                                                  });
                                              }); 
                                              </script> 
                                             <!--  <script> 
                                                  $(document).ready(function() {
                                                  $("#vendor_name").change(function() {
                                                      var sub_work = $("#sub_work").val();
                                                      var habitat = $("#hids").val();
                                                      var vendor_name = $("#vendor_name").val();
                                                      var z = 1;
                                                      if (vendor_name != "") {
                                                          $.ajax({
                                                              url: "get_show_percent.php",
                                                              data: {
                                                                  vid: vendor_name,
                                                                  sid: sub_work,
                                                                  hab_nm: habitat,
                                                                  zi: z
                                                              },
                                                              type: 'POST',
                                                              success: function(response) {
                                                                  var resp = $.trim(response);
                                                                  $("#show_percent").html(resp);
                                                              }
                                                          });
                                                      }
                                                  });
                                              }); </script> -->
                                               <script> $(document).ready(function() {
                                                  $("#jo_no").change(function() {
                                                      var sub_work = $("#sub_work").val();
                                                      var habitat = $("#hids").val();
                                                      var vendor_name = $("#vendor_name").val();
                                                      var project_name = $("#projects").val();
                                                      var sub_project = $("#sub_projs").val();
                                                      var jo_no = $("#jo_no").val();
                                                      var z = 1;
                                                      if (jo_no != "") {
                                                          $.ajax({
                                                              url: "get_asgn_qty.php",
                                                              data: {
                                                                  vid: vendor_name,
                                                                  sid: sub_work,
                                                                  hab_nm: habitat,
                                                                  zi: z,
                                                                  p_nm: project_name,
                                                                  sp_nm: sub_project,
                                                                  jo_no: jo_no
                                                              },
                                                              type: 'POST',
                                                              success: function(response) {
                                                                  var resp = $.trim(response);
                                                                  var str = resp;
                                                                  var unit_id = str.split("*");
                                                                  //$("#total_unit").val(unit_id[0]);
                                                                  $("#asgnd_unit").val(unit_id[0]);
                                                                  $("#lft_unit").val(unit_id[1]);
                                                                  $("#unit_prcnt").val(unit_id[2]);
                                                              }
                                                          });
                                                      }
                                                      else {
                                                          $("#asgnd_unit").val('');
                                                          $("#lft_unit").val('');
                                                          $("#unit_prcnt").val('');
                                                      }
                                                  });
                                              }); </script>  
                                             <script type = "text/javascript"> 
                                                  $(document).ready(function() {
                                                  $("[id='prjproblemstss']").click(function() {
                                                      //alert(this.value);
                                                      if ($("#prjproblemstss").is(":checked")) {
                                                          $("[id='prjproblet']").show();
                                                      }
                                                      else {
                                                          $("[id='prjproblet']").hide();
                                                      }
                                                  });
                                              }); </script> <script type = "text/javascript"> 
                                                  $(document).ready(function() {
                                                  $("[id='prjproblems']").click(function() {
                                                      //alert(this.value);
                                                      if ($("#prjproblems").is(":checked")) {
                                                          $("[id='prjproble']").show();
                                                      }
                                                      else {
                                                          $("[id='prjproble']").hide();
                                                      }
                                                  });
                                              }); </script>
                                               <script type = "text/javascript"> 
                                                  $(document).ready(function() {
                                                  $("[id='wrkupdt']").click(function() {
                                                      //alert(this.value);
                                                      if ($("#wrkupdt").is(":checked")) {
                                                          $("[id='wrkupdate']").show();
                                                      }
                                                      else {
                                                          $("[id='wrkupdate']").hide();
                                                      }
                                                  });
                                              });
                                               </script>
<?php
$ftch_prj = mysqli_query($con,"SELECT * FROM prj_inventory WHERE status = '1'"); 
?>
<div class="newAdd2">
  <div class="col-lg-12" style="border: 3px double darkgrey;border-radius: 15px 30px;">
    <div class="panel-heading" style="background-color:#eafbd3;">
      <h4>
        <i>
          <b>Store Details</b>
        </i>
      </h4>
    </div>
    <div class="addMaterial2">
      <div class="row">
        <div class="col-lg-3">
          <div class="form-group">
            <label for="godown">Godown</label>
            <select name="godown[]" id="godown" class="form-control select2">
              <option value="">Select Godown</option> 
              <?php 
                 $ftch_prj = mysqli_query($con,"SELECT * FROM prj_inventory WHERE status = '1'");  
                       while($ftch_id = mysqli_fetch_object($ftch_prj))
                       {
                         echo "<option value='$ftch_id->id'>$ftch_id->inventory_name</option>";
                       }
                ?>
            </select>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="form-group">
            <label for="project">Project <span>*</span>
            </label>
            <select name="projectt[]" id="projectt" class="form-control select2" onchange="return loadSubProjectt(this.value);">
              <option value=''>--SELECT PROJECT--</option> <?php
                      $efq= mysqli_query($con,"SELECT DISTINCT y.`pname`,y.`id` FROM `prj_order` x, `prj_project` y WHERE x.`project_name` = y.`id` AND x.`status` = '1' ");  //for all project in loop
                        while($egq = mysqli_fetch_object($efq))
                        {
                          ?> 
                          <option value="<?php echo $egq->id ?>"> <?php echo $egq->pname ?> </option> 
                     <?php
                         }
                     ?>
            </select>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="form-group" id="sub">
            <label for="sub_project">Sub Project</label>
            <select name="sub_projt[]" id="sub_projt" class="form-control select2">
              <option value="">--No Data--</option>
            </select>
          </div>
        </div>
        <div class="col-lg-2">
          <div class="form-group">
            <label for="bfrwrkpic">Picture</label>
            <input type="file" name="bfrwrkpict[]" id="bfrwrkpict" class="form-control">
          </div>
        </div>
        <div class="col-lg-1">
          <div class="form-group">
            <label>Add</label>
            <div id="Add2">
              <a href="javascript:void(0)" class="btn btn-primary Add2" id="Add2">+</a>
            </div>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="form-group">
            <label for="workdtls">Material Issue</label>
            <textarea name="materialissuet[]" id="materialissuet" placeholder="Enter Material Issue Details" class="form-control"></textarea>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="form-group">
            <label for="workdtls">Material Receive</label>
            <textarea name="materialreceivet[]" id="materialreceivet" placeholder="Enter Materials Received Details" class="form-control"></textarea>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="form-group">
            <label for="workdtls">Work Details</label>
            <textarea name="workdtlst[]" id="wrkdtlst" placeholder="Enter Remarks" class="form-control"></textarea>
          </div>
        </div>
        <div class="col-lg-12" style="color: red;">
                <label for="prjproblems">Having any payment-related issue, material issue, or other problems (If Yes):</label>
                <input type="checkbox" class="form-check-input" id="prjproblemstss" name="prjproblemstss">
                <div id="pc-detailss" style="display:none;">
                    <div class="form-group">
                        <label for="pcnm">Project Coordinator</label>
                        <select name="pcnm[]" id="pcnms" class="form-control" multiple>
                            <!-- Options will be populated dynamically -->
                        </select>
                    </div>
                </div>
            </div>
        <div class="col-lg-12" id="prjproblet" style="display: none;">
          <div class="form-group">
            <label for="prjproblemss"></label>
            <textarea name="prjproblemst[]" rows="3" autocomplete="off" id="prjproblemst" placeholder="Enter Problems" class="form-control"></textarea>
          </div>
        </div>
      </div>
    </div>
<!-- <script type="text/javascript">
                    $(document).ready(function () {
                        $("#wsmt").hide();
                        $("#vechilenameed1").change(function(){
                          var name = $("#vechilenameed1").val();
                          console.log(name);
                          if(name != '1')
                          {
                            $.ajax({
                                  url:"vechilereportdata.php",
                                  data:{s_id:name},
                                  type:'POST',
                                  success:function(data) {
                                  var sd = $.trim(data);
                                  $("#used_details_data1").html(sd);
                                  $("#wsmt").show();
                                  }
                                });
                          }else{
                            $("#used_details_data1").html('');
                             $("#wsmt").hide();
                          }
                    });
                    });
                </script>
            <div class="row">
             <div class="col-lg-12" >
                 <legend><h5><b style="color: red;">Asset Performance:</b></h5></legend>
                <fieldset>
                    <?php
                    $user_id =  $_SESSION['ERP_SESS_ID'];
                        $query = mysqli_query($con, "SELECT x.*,x.id as xid,y.*,y.description as ydesc,z.*,w.km_reading  FROM aset_stock_assaignment x,aset_stock_entry y,aset_item_creation z,aset_km_reading w WHERE x.assaign_to =  '$user_id' AND x.status = '1' AND x.asset_no = y.auto_serial AND y.item_name = z.id  AND x.id = w.asset_no_id AND z.sub_type = '6' ORDER BY x.id ");        
                              if(mysqli_num_rows($query) > 0)
                      {
                  ?>
                  <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                          <label for="vechilename">Vehicle Name:</label>
                            <select name="vechilenameed" id="vechilenameed1" class="form-control" >
                                <option value="1">--SELECT--</option>
                                    <?php
                                        $abs = mysqli_query($con, "SELECT x.*,x.id as xid,y.*,y.description as ydesc,z.*,w.km_reading  FROM aset_stock_assaignment x,aset_stock_entry y,aset_item_creation z,aset_km_reading w WHERE x.assaign_to =  '$user_id' AND x.status = '1' AND x.asset_no = y.auto_serial AND y.item_name = z.id  AND x.id = w.asset_no_id AND z.sub_type = '6' GROUP BY x.asset_no ORDER BY x.id ");
                                      while ($ftab = mysqli_fetch_object($abs))
                                      {
                                        $auto_serial = $ftab->auto_serial;
                                        $query1 = mysqli_query($con,"SELECT * FROM `aset_stock_assaignment` WHERE  `asset_no` = '$auto_serial' ORDER BY `id`DESC LIMIT 1");
                                        while($fetch_id = mysqli_fetch_object($query1))
                                        {
                                            if($user_id == $fetch_id->assaign_to)
                                            {
                                            echo "<option value='".$ftab->auto_serial."'>".$ftab->ydesc."</option>";
                                            }
                                        }
                                      }
                              ?>
                            </select>
                        </div>
                      </div> 
                    </div>
                    <div id="used_details_data1"></div> 
                            <?php
                                }
                            else{
                                   echo "<i style=color:#D71313;>NO VEHICLE ALLOTTED</i>";
                                }
                           ?>                         
                 </fieldset>  
               </div>
            </div> -->
          </div>
        </div>
<?php
$ftch_prj = mysqli_query($con,"SELECT DISTINCT y.`pname`,y.`id` FROM `prj_order` x, `prj_project` y WHERE x.`project_name` = y.`id` AND x.`status` = '1' "); 
?>
<div class="newAdd3">
  <div class="col-lg-12" style="border: 3px double darkgrey;padding: 10px;border-radius: 15px 30px;">
    <fieldset style="margin-left: 10px;">
      <div class="panel-heading" style="background-color:#eafbd3;">
        <h4>
          <i>
            <b>Sitevisit Details</b>
          </i>
        </h4>
      </div>
      <div class="addMaterial3">
        <div class="row">
          <div class="col-lg-3">
            <div class="form-group">
              <label for="project">Project <span>*</span>
              </label>
              <select name="projects[]" id="projects" class="form-control select2" onchange="return loadSubProjects(this.value);">
                <option value=''>--SELECT PROJECT--</option> <?php
                      $efq=mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1'");   //for all project in loop
                        while($egq = mysqli_fetch_object($efq))
                        {
                          ?> 
                          <option value="<?php echo $egq->id ?>"> <?php echo $egq->pname ?> </option>
                        <?php
                         }
                        ?>
              </select>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group" id="sub">
              <label for="sub_project">Sub Project</label>
              <select name="sub_projs[]" id="sub_projs" class="form-control select2">
                <option value="">--No Data--</option>
              </select>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
              <label for="sid">State</label>
              <select name="sids[]" id="sids" class="form-control select2">
                <option value="">--No Data--</option>
              </select>
            </div>
          </div>
          <div class="col-lg-2">
            <div class="form-group">
              <label for="did">District</label>
              <select name="dids[]" id="dids" class="form-control select2">
                <option value="">--No Data--</option>
              </select>
            </div>
          </div>
          <div class="col-lg-1">
            <div class="form-group">
              <label>Add</label>
              <div id="Add3">
                <a href="javascript:void(0)" class="btn btn-primary Add3" id="Add3">+</a>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
              <label for="bid">Block</label>
              <select name="bids[]" id="bids" class="form-control select2">
                <option value="">--No Data--</option>
              </select>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
              <label for="gid">Gram Panchayat</label>
              <select name="gids[]" id="gids" class="form-control select2">
                <option value="">--No Data--</option>
              </select>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
              <label for="vid">Village</label>
              <select name="vids[]" id="vids" class="form-control select2">
                <option value="">--No Data--</option>
              </select>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
              <label for="habitat">Site / Habitat Name</label>
              <select name="hids[]" id="hids" class="form-control select2">
                <option value="">Select Habitat</option>
              </select>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="form-group">
              <label for="workdtls">Work Details</label>
              <textarea class="form-control" name="workdtlss[]" id="workdtlss" rows="3" autocomplete="off" placeholder="Mention the work details in brief" style="resize: none;"></textarea>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
              <label for="bfrwrkpic">Before Work Photo</label>
              <input type="file" name="bfrwrkpics[]" id="bfrwrkpics" class="form-control">
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
              <label for="aftrwrkpic">After Work Photo</label>
              <input type="file" name="aftrwrkpics[]" id="aftrwrkpics" class="form-control">
            </div>
          </div>
          <div class="col-lg-12" style="color: red;">
                <label for="prjproblems">Having any payment-related issue, material issue, or other problems (If Yes):</label>
                <input type="checkbox" class="form-check-input" id="prjproblems" name="prjproblems">
                <div id="pc-details" style="display:none;">
                    <div class="form-group">
                        <label for="pcnm">Project Coordinator</label>
                        <select name="pcnm[]" id="pcnm" class="form-control" multiple>
                            <!-- Options will be populated dynamically -->
                        </select>
                    </div>
                </div>
            </div>

          <div class="col-lg-12" id="prjproble" style="display: none;">
            <div class="form-group">
              <label for="prjproblemss"></label>
              <textarea name="prjproblemss[]" rows="3" autocomplete="off" id="prjproblemss" placeholder="Enter Problems" class="form-control"></textarea>
            </div>
          </div>
         <div class="col-lg-12">
        <label for="wrkupdt">Having Workupdate (If Yes):</label>
        <input type="checkbox" class="form-check-input" id="wrkupdt" name="wrkupdt" value="wrkupdt">
            </div>
            <div class="col-lg-12">
                <label for="wrkupdtno">Having Workupdate (If No):</label>
                <input type="checkbox" class="form-check-input" id="wrkupdtno" name="wrkupdtno" value="wrkupdtno">
            </div>
          <div class="col-lg-12" id="wrkupdate" style="display: none;">
            <div class="col-lg-2" id="sub_work_block">
              <div class="form-group">
                <label for="sub_work">Sub Work</label>
                <select name="sub_work[]" id="sub_work" class="form-control select2">
                  <option value="">Select Sub Work</option>
                </select>
              </div>
            </div>
            <div class="col-lg-2" id="vendor_name_block">
              <div class="form-group">
                <label for="vendor_name">Vendor Name</label>
                <select name="vendor_name[]" id="vendor_name" class="form-control select2">
                  <option value="">Select Vendor</option>
                </select>
              </div>
            </div>
            <div class="col-lg-2" id="vendor_name_block">
              <div class="form-group">
                <label for="jo_no">Job order No</label>
                <select name="jo_no[]" id="jo_no" class="form-control select2">
                  <option value="">Select Job order no</option>
                </select>
              </div>
            </div>
            <div class="col-lg-2" style="display:none;">
              <div class="form-group">
                <label for="total_unit">Total Unit</label>
                <input type="text" name="total_unit[]" id="total_unit" class="form-control" readonly>
                <input type="hidden" name="work_percent1[]" id="work_percent1">
              </div>
            </div>
            <div class="col-lg-2" style="display:none;">
              <div class="form-group" id="assign">
                <label for="asgnd_unit">Assigned Unit</label>
                <input type="text" name="asgnd_unit[]" id="asgnd_unit" class="form-control" readonly>
                <input type="hidden" name="unit_prcnt[]" id="unit_prcnt" readonly class="form-control">
              </div>
            </div>
            <div class="col-lg-2">
              <div class="form-group">
                <label for="lft_unit">No of unit left</label>
                <input type="text" name="lft_unit[]" id="lft_unit" class="form-control" readonly>
                <input type="hidden" name="ttl_prcnt[]" id="ttl_prcnt" class="form-control" readonly>
                <input type="hidden" name="ttl_wrk_unt[]" id="ttl_wrk_unt" class="form-control" readonly>
              </div>
            </div>
            <div class="col-lg-2">
              <div class="form-group">
                <label for="activity">Achievement</label>
                <select name="activity[]" id="activity" class="form-control">
                  <option value="">Select</option>
                  <option value="Completed">Completed</option>
                </select>
              </div>
            </div>
            <div class="col-lg-2 content1">
              <div class="form-group">
                <label for="wrkng_unit">Working Unit</label>
                <input type="text" name="wrkng_unit[]" id="wrkng_unit" class="form-control wrkng" onKeyPress="return validateNumber(event)">
              </div>
            </div>
            <script>
              $(document).ready(function() {
                $("#vendor_name").change(function() {
                    $("#matid").html('');
                  var sub_id = $("[id='sub_work']").val();
                  var prj = $("#projects").val();
                  var spj = $("#sub_projs").val();
                  var vnd_id = $("#vendor_name").val();
                  var habt = $("#hids").val();
                  if (vnd_id != "") {
                    $.ajax({
                      url: "dpr_getmat.php",
                      data: {
                        s_id: sub_id,
                        pid: prj,
                        sp_id: spj,
                        vndrn: vnd_id,
                        hab_nmd: habt
                      },
                      type: 'POST',
                      success: function(response) {
                        var resp = $.trim(response);
                        
                        if (resp != "") {
                              $("#matid").html(resp);
                              // $("#dailysbmt").prop('disabled',true);
                          }
                          else {
                               $("#matid").remove();
                          }
                        
                      }
                    });
                  } 
                });
   $("#dailysbmt").click(function(){
     var sub_id = $("#sub_work").val();
  var vnd_id = $("#vendor_name").val();
  var habt = $("#hids").val();
  var matid = $("#matid").html();
 var check = $(".mxchk" + habt.replace(/\s/g, '') + vnd_id + sub_id).length > 0;
if (check) {
    var checked = $(".mxchk" + habt.replace(/\s/g, '') + vnd_id + sub_id + ":checked").length > 0;
    if (!checked && matid.trim() !== "" && sub_id !== '' && vnd_id !== '') {
        alert("Please select at least one material for consumption");
        return false;
    }
  }
});
              });
            </script>
            <div class="col-lg-2">
              <div class="form-group">
                <label for="work_percent">% of Work <span style="color: green;font-weight: bold;">(Compltd = <span id="shw_pct"></span>%) </span>
                </label>
                <input type="text" name="work_percent[]" id="work_percent" class="form-control" placeholder="Enter Percent Of Work" onKeyPress="return validateNumber(event)">
                <input type="hidden" name="shw_pctn[]" id="shw_pctn">
              </div>
            </div>
            <div class="col-lg-2" id="worktotal" style="display:none">
              <div class="form-group">
                <label for="work_percent">% of Worktotal <span style="color: green;font-weight: bold;">(Compltd = <span id="shw_pcts"></span>%) </label>
                <input type="text" name="totalwork_percent[]" id="totalwork_percent" class="form-control" readonly>
                <input type="hidden" name="shw_pctsn[]" id="shw_pctsn">
              </div>
            </div>
            <div class="col-lg-2">
              <div class="form-group">
                <label for="work_value">Value <span style="color: green;font-weight: bold;">(Completed = <span id="shw_vlu"></span>) </span>
                </label>
                <input type="text" name="work_value[]" id="work_value" class="form-control" placeholder="Enter Total  Value" readonly>
              </div>
            </div>
            <input type="hidden" name="test_vlu[]" id="test_vlu">
            <div id="vendor_block">
              <div class="col-lg-2">
                <div class="form-group">
                  <label for="no_of_labour">No of Labour Used</label>
                  <input type="text" name="no_of_labour[]" id="no_of_labour" class="form-control" placeholder="Enter No of Labour" onKeyPress="return validateNumber(event)">
                </div>
              </div>
            </div>
            <div id="input_container"></div>
            <div id="pmid"></div>
            <div id="local_material">
              <div class="col-lg-5">
                <div class="form-group">
                  <label for="work_remark">Remark</label>
                  <textarea name="work_remark[]" id="work_remark" class="form-control"></textarea>
                  <!-- <input type="text" name="local_material[]" id="local_material" class="form-control" placeholder="Enter Work Remark"> -->
                </div>
              </div>
            </div>
          </div>
          <div class="fieldGroup" style="margin-top: 30px;">
            <div class="col-lg-12" id="show_percent"></div>
          </div>
          <div id="matid"></div>
          <div class="col-lg-12" id="vw_all" style="margin-top: 20px;">
            </div>
            <div class="col-lg-12" id="wrkupdateno" style="display: none;">
            <div class="col-lg-2" id="sub_work_block">
              <div class="form-group">
                <label for="sub_work">Sub Work</label>
                <select name="sub_work_new[]" id="sub_work_new" class="form-control select2">
                  <option value="">Select Sub Work</option>
                </select>
              </div>
            </div>
            <div class="col-lg-2" id="vendor_name_block">
              <div class="form-group">
                <label for="vendor_name">Vendor Name</label>
                <select name="vendor_name_new[]" id="vendor_name_new" class="form-control select2">
                  <option value="">Select Vendor</option>
                </select>
              </div>
            </div>
            <div class="col-lg-2" id="vendor_name_block">
              <div class="form-group">
                <label for="jo_no">Job order No</label>
                <select name="jo_no_new[]" id="jo_no_new" class="form-control select2">
                  <option value="">Select Job order no</option>
                </select>
              </div>
            </div>
            <div id="pmid"></div>
            <div id="local_material">
              <div class="col-lg-5">
                <div class="form-group">
                  <label for="work_remark">Remark</label>
                  <textarea name="work_remark_new[]" id="work_remark_new" class="form-control"></textarea>
                  <!-- <input type="text" name="local_material[]" id="local_material" class="form-control" placeholder="Enter Work Remark"> -->
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- END OF PHOTOS GALLERY -->
    </fieldset>
                             </div>
                            </div>
                             <?php 
                              } 
                             ?>
<script>
    document.getElementById('no_of_labour').addEventListener('input', function() {
        var numberOfLabour = parseInt(this.value);
        var container = document.getElementById('input_container');

        // Clear previous content
        container.innerHTML = '';

        // Add new input fields based on the entered number
        for (var i = 0; i < numberOfLabour; i++) {
            var colDiv = document.createElement('div');
            colDiv.classList.add('col-lg-6');

            var inputPairDiv = document.createElement('div');
            inputPairDiv.classList.add('input-pair');

            var nameLabel = document.createElement('label');
            nameLabel.textContent = 'Name:';
            inputPairDiv.appendChild(nameLabel);

            var nameInput = document.createElement('input');
            nameInput.type = 'text';
            nameInput.name = 'lbr_name1[]'; // Using array notation to send multiple values
            nameInput.placeholder = 'Name ' + (i + 1);
            nameInput.classList.add('form-control');
            nameInput.required = true; // Make the name field required
            inputPairDiv.appendChild(nameInput);

            // Add space between Name and Number
            var space = document.createElement('span');
            space.innerHTML = '&nbsp;&nbsp;';
            inputPairDiv.appendChild(space);

            var numberLabel = document.createElement('label');
            numberLabel.textContent = 'Number:';
            inputPairDiv.appendChild(numberLabel);

            var numberInput = document.createElement('input');
            numberInput.type = 'text';
            numberInput.name = 'lbr_number1[]'; // Using array notation to send multiple values
            numberInput.placeholder = 'Number ' + (i + 1);
            numberInput.classList.add('form-control');
            numberInput.required = true; // Make the number field required
            inputPairDiv.appendChild(numberInput);

            colDiv.appendChild(inputPairDiv);
            container.appendChild(colDiv);

            // Add event listener to numberInput for input event
            numberInput.addEventListener('input', function() {
                // Remove non-numeric characters from the input value
                this.value = this.value.replace(/[^0-9]/g, '');
                // Ensure the number is exactly 10 digits
                if (this.value.length > 10) {
                    this.value = this.value.slice(0, 10);
                }
            });

            // Add event listener to nameInput for input event
            nameInput.addEventListener('input', function() {
                // Remove non-alphabetic characters from the input value
                this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
            });
        }
    });

    // Initially trigger input event to generate fields for default value
    document.getElementById('no_of_labour').dispatchEvent(new Event('input'));
</script>                           
<?php
    $new = $_GET["value"];

    if ($new == "YES") { ?>
          <script type="text/javascript">
  $(document).ready(function() {
    $("#wsmt").hide();
    $("#vechilenameed").change(function() {
      var name = $("#vechilenameed").val();
      console.log(name);
      if (name != '1') {
        $.ajax({
          url: "vechilereportdata.php",
          data: {
            s_id: name
          },
          type: 'POST',
          success: function(data) {
            var sd = $.trim(data);
            $("#used_details_data").html(sd);
            $("#wsmt").show();
          }
        });
      } else {
        $("#used_details_data").html('');
        $("#wsmt").hide();
      }
    });
  });
</script>
<div class="row">
  <div class="col-lg-12 col-md-12 col-sm-12">
   <div style="border: 3px double darkgrey;border-radius: 15px 30px;" class="p-2">
          <h5 class="fw-bolder">
            Asset Performance:
          </h5>
            <!-- <form name="form" method="post" class="forms-sample"> -->
            <fieldset>
               <?php
                  $user_id =  $_SESSION['ERP_SESS_ID'];
                    $query = mysqli_query($con, "SELECT x.*,x.id as xid,y.*,y.description as ydesc,z.*,w.km_reading  FROM aset_stock_assaignment x,aset_stock_entry y,aset_item_creation z,aset_km_reading w WHERE x.assaign_to =  '$user_id' AND x.status = '1' AND x.asset_no = y.auto_serial AND y.item_name = z.id  AND x.id = w.asset_no_id AND z.sub_type = '6' ORDER BY x.id ");
                          if(mysqli_num_rows($query) > 0)
                          {
                      ?> 
                <div class="row">
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label for="vechilename">Vehicle Name:</label>
                        <select name="vechilenameed" id="vechilenameed" class="form-control">
                          <option value="1">--SELECT--</option> <?php
                          $abs = mysqli_query($con, "SELECT x.*,x.id as xid,y.*,y.description as ydesc,z.*,w.km_reading  FROM aset_stock_assaignment x,aset_stock_entry y,aset_item_creation z,aset_km_reading w WHERE x.assaign_to =  '$user_id' AND x.status = '1' AND x.asset_no = y.auto_serial AND y.item_name = z.id  AND x.id = w.asset_no_id AND z.sub_type = '6' GROUP BY x.asset_no ORDER BY x.id ");
                      while ($ftab = mysqli_fetch_object($abs))
                      {
                        $auto_serial = $ftab->auto_serial;
                        $query1 = mysqli_query($con,"SELECT * FROM `aset_stock_assaignment` WHERE  `asset_no` = '$auto_serial' ORDER BY `id`DESC LIMIT 1");
                        while($fetch_id = mysqli_fetch_object($query1))
                        {
                            if($user_id == $fetch_id->assaign_to)
                            {
                            echo "<option value='".$ftab->auto_serial."'>".$ftab->ydesc."</option>";
                            }
                        }
                      }
                     ?>
                        </select>
                      </div>
                    </div>
                </div>
                <div id="used_details_data"></div> 
                     <?php
                      }
                        else{
                         echo "<i style=color:#D71313;>NO VEHICLE ALLOTTED</i>";
                        }
                      ?>
            </fieldset>
        </div>
    </div>

    </div>
    <?php
      }
       $new = $_GET["value"];

    if ($new == "NO") { ?>
    <div class="col-lg-12" style="border: 3px double darkgrey;padding: 10px;border-radius: 15px 30px;">
    <?php
    $slid = $_SESSION["ERP_SESS_ID"];

    $qry = mysqli_query(
        $con,
        "SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'"
    );

    $res = mysqli_fetch_object($qry);

    $m_ref = $res->mstr_ref_id;

    if ($m_ref == 0) {
        $ftchmstrdata = mysqli_query(
            $con,
            "SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND x.id='$slid'"
        );
    } else {
        $ftchmstrdata = mysqli_query(
            $con,
            "SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND y.ref_id='$m_ref'"
        );
    }

    $afmstrdata = mysqli_fetch_object($ftchmstrdata);

    $loc_id = $afmstrdata->location_id;

    $dept_id = $afmstrdata->department_id;

    $location_type = $afmstrdata->loc_type;
    $doj= $afmstrdata->date_of_joining;
    $curmonth = date("m");
    $lastmonth = date('m', strtotime('-1 month'));               

    if ($curmonth == '01') {
                      $current_year = date('Y') - 1;
                  } else {
                      $current_year = date('Y');
                  }

    // $unique_id =
    //     $dept_id . "-" . $location_type . "-" . $current_year . "-" . $curmonth;
// echo"SELECT x.id, x.fyear, x.fmonth,y.unique_id FROM hr_attendance_appr_details x, hr_attendance_monthly_details y WHERE y.pyear='$current_year' AND y.pmonth='$lastmonth' AND y.pyear=x.fyear AND y.pmonth=x.fmonth AND y.mstr_id='$_SESSION[ERP_SESS_ID]' AND x.hamd_req_id=y.unique_id AND (x.hr_actn='0' OR x.hr_actn='1') AND (x.f_actn='0' OR x.f_actn='1') AND (x.m_actn='0' OR x.m_actn='1') ORDER BY x.id DESC LIMIT 1";
    $ftchatdmonth = mysqli_query($con,"SELECT x.id, x.fyear, x.fmonth,y.unique_id FROM hr_attendance_appr_details x, hr_attendance_monthly_details y WHERE y.pyear='$current_year' AND y.pmonth='$lastmonth' AND y.pyear=x.fyear AND y.pmonth=x.fmonth AND y.mstr_id='$_SESSION[ERP_SESS_ID]' AND x.hamd_req_id=y.unique_id AND (x.hr_actn='0' OR x.hr_actn='1') AND (x.f_actn='0' OR x.f_actn='1') AND (x.m_actn='0' OR x.m_actn='1') ORDER BY x.id DESC LIMIT 1");

    $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);

    $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);

    if (
        $ftchatdmonthrw > 0 &&
        $ftchatdmonthrs->id != null &&
        $ftchatdmonthrs->fyear != null &&
        $ftchatdmonthrs->fmonth != null
    ) {
        $month = $ftchatdmonthrs->fyear . "-" . $ftchatdmonthrs->fmonth;

        $month;

        $date = new DateTime($month);

        $date->modify("last day of this month");

        $ldt1 = $date->format("Y-m-d");

        $ldt = $ldt1;
    } else {
        $ldt = "2020-12-31";
    }

    $disable_date = [];

    $att_date = [];

    $resultarr = [];

    $link_attendance = mysqli_query(
        $con,
        "SELECT pdate FROM hr_attendance_mstr WHERE mstr_emp_id='$_SESSION[ERP_SESS_ID]' AND loc_type='office'"
    );

    while ($fetch_link_attendance = mysqli_fetch_object($link_attendance)) {
        $att_date[] = $fetch_link_attendance->pdate;
    }

    // print_r($attendance_date);die;

    $sql_disble_date = mysqli_query(
        $con,
        "SELECT pdate 
                                                FROM main_dpr 
                                                WHERE created_by = '$_SESSION[ERP_SESS_ID]' AND status != '3'
                                                GROUP BY pdate
                                                UNION
                                                SELECT dpr_date as pdate
                                                FROM coll_dpr 
                                                WHERE created_by = '$_SESSION[ERP_SESS_ID]' AND status != '3'
                                                GROUP BY dpr_date
                                                UNION
                                                SELECT dpr_date as pdate
                                                FROM prj_dpr 
                                                WHERE created_by = '$_SESSION[ERP_SESS_ID]' AND status != '3' AND status!='5'
                                                GROUP BY dpr_date
                                                UNION
                                                SELECT pdate 
                                                FROM special_case_dpr 
                                                WHERE created_by = '$_SESSION[ERP_SESS_ID]' AND status != '3'
                                                GROUP BY pdate
                                                UNION
                                                SELECT rdate 
                                                FROM resco_dpr 
                                                WHERE adminId = '$_SESSION[ERP_SESS_ID]' AND status != '3'
                                                GROUP BY rdate
                                                UNION
                                                SELECT pdate 
                                                FROM additional_dpr 
                                                WHERE created_by = '$_SESSION[ERP_SESS_ID]' AND status != '3' 
                                                GROUP BY pdate
                                                ORDER BY pdate"
    );

    $allowed_ids = ['109','163'];
                       if (mysqli_num_rows($sql_disble_date) >= 0 && !in_array($_SESSION['ERP_SESS_ID'], $allowed_ids)) {
                           while (
                               $fetch_disble_date = mysqli_fetch_object(
                                   $sql_disble_date
                               )
                           ) {
                               $disable_date[] =
                                   $fetch_disble_date->pdate;
                           }

                           $resultarr = array_merge(
                               $att_date,
                               $disable_date
                           );
                           ?>
                            <script>
                $(document).ready(function(){
                  var dates = <?php echo json_encode($resultarr);?>;
                  var doj = new Date("<?php echo $doj; ?>");
                  var dojTimestamp = doj.getTime();
                  // Calculate minDate as one day before the joining date
                  var minDate1 = new Date(dojTimestamp);
                  minDate1.setDate(minDate1.getDate() - 1);

                  // Calculate minDate as 5 days before the current date
                  var currentDate = new Date();
                  var minDate2 = new Date(currentDate);
                  minDate2.setDate(currentDate.getDate() - 5);

                  // Choose the larger of the two minDates
                  var minDate = new Date(Math.max(minDate1, minDate2, new Date('<?php echo $ldt;?>')));

                  $('.date1').datetimepicker({
                    format: 'YYYY-MM-DD',
                    disabledDates: dates,
                    minDate: minDate,
                    maxDate: new Date(),
                    useCurrent: false
                  });
                    $('.date1 input').on('keydown', function(event) {
                    event.preventDefault();
                    this.blur(); // Remove focus from the input
                    return false;
                 });
                });

                                </script>
                          
                          <?php
                          }elseif(in_array($_SESSION['ERP_SESS_ID'], $allowed_ids)){
                           while (
                               $fetch_disble_date = mysqli_fetch_object(
                                   $sql_disble_date
                               )
                           ) {
                               $disable_date[] =
                                   $fetch_disble_date->dpr_date;
                           }

                           $resultarr = array_merge(
                               $att_date,
                               $disable_date
                           );
                           ?>
                            <script>
                $(document).ready(function(){
                  var dates = <?php echo json_encode($resultarr);?>;
                  var doj = new Date("<?php echo $doj; ?>");
                  var dojTimestamp = doj.getTime();
                  // Calculate minDate as one day before the joining date
                  var minDate1 = new Date(dojTimestamp);
                  minDate1.setDate(minDate1.getDate() - 1);

                  // Calculate minDate as 5 days before the current date
                  // var currentDate = new Date();
                  // var minDate2 = new Date(currentDate);
                  // minDate2.setDate(currentDate.getDate() - 5);

                  // Choose the larger of the two minDates
                  var minDate = new Date(Math.max(minDate1, new Date('<?php echo $ldt;?>')));

                  $('.date1').datetimepicker({
                    format: 'YYYY-MM-DD',
                    disabledDates: dates,
                    minDate: minDate,
                    maxDate: new Date(),
                    useCurrent: false
                  });
                    $('.date1 input').on('keydown', function(event) {
                    event.preventDefault();
                    this.blur(); // Remove focus from the input
                    return false;
                 });
                });

                                </script>
                          <?php } else {
                           $resultarr[] = ""; 
                           ?>
                          <script>
                          $(document).ready(function(){
                  // var dates = <?php echo json_encode($resultarr);?>;
                  var doj = new Date("<?php echo $doj; ?>");
                  var dojTimestamp = doj.getTime();
                  // Calculate minDate as one day before the joining date
                  var minDate1 = new Date(dojTimestamp);
                                minDate1.setDate(minDate1.getDate() - 1);
                                var currentDate = new Date();
                                var minDate2 = new Date(currentDate);
                                minDate2.setDate(currentDate.getDate() - 5);
                                minDate = new Date(Math.max(minDate1, minDate2, new Date('<?php echo $ldt;?>')));

                 $('.date1').datetimepicker({format:'YYYY-MM-DD', minDate: minDate, maxDate: new Date(),useCurrent: false });
                  $('.date1 input').on('keydown', function(event) {
                    event.preventDefault();
                    this.blur(); // Remove focus from the input
                    return false;
                 });
                });
                          </script>
                          <script> 
                          $(function() {
                              $( "#datepicker" ).datepicker({   format: 'mm-dd-yyyy',
                                  endDate: '+0d',
                                  autoclose: true });
                            });
                          </script> 
                          <?php
                          }
                          ?>
                          <script type="text/javascript">
// $(document).ready(function(){
function loadSubProjectsst(project)
{
    let subprojhtml=''; 
  if(project != '')
  {
      $.ajax({
          url:"new_dpr_subproject.php",
          data:{s_id:project},
          dataType: "json",
          type:'POST',
          success:function(data) 
          {
              subprojhtml+='<option value="">--SELECT SUB PROJECT--</option>';
              $.each(data.arr_subproj_all, function() 
          {
                if(this.nody == "1")
                {
            subprojhtml+='<option value="'+this.subproj_id+'">'+this.subproj_name+'</option>';
                }

                if(this.nody == "0")
                {
                  subprojhtml+='<option value="">No Data Found...</option>';
                }
          });
              $('#sub_projsst').html(subprojhtml);
      }
      });
  }
}
</script>
<script>
 $("form").submit(function(e) {
        var projectsst = $("#projectsst").val();
        var sub_projsst = $("#sub_projsst").val();
        if (projectsst === "") {
            alert("Please Select Project.");
            e.preventDefault();
            return false;
        }if (sub_projsst === "") {
            alert("Please Select Subproject.");
            e.preventDefault();
            return false;
        }
         });
</script>
                <div class="row">
                 <?php
                            $today = date('Y-m-d');
                            $twoDaysAgo = date('Y-m-d', strtotime('-2 days', strtotime($today)));

                            // Fetch MRNs
                            $mrn_block = mysqli_query($con, "SELECT id, arrival_dte FROM prj_mrn WHERE status='1' AND rspnb_prsn_id='$_SESSION[ERP_SESS_ID]' AND ((mrn_status= '0' AND arrival_dte < '$twoDaysAgo') OR mrn_status= '1')");
                            $mrn_block_count = mysqli_num_rows($mrn_block);
                            if ($mrn_block_count == '0') {
                                // Allow DPR submission
                                ?>
                                <div class="container">
                                    <div class="row">
                                        <div class="col-lg-4 alert-success p-3" style="background-color:#cce2e7;">
                                            <div class="form-group">
                                                <label>DPR Date:</label>
                                                <div class='input-group date1'>
                                                    <input type="text" id="datepicker" name="dpr_date" class="form-control" autocomplete="off" placeholder="Enter Date" onblur="sum()">
                                                    <span class="input-group-addon">
                                                        <span class="glyphicon glyphicon-calendar"></span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="vn2"></div>
                            <?php } elseif($mrn_block_count > 0) {
                             $mrndate=mysqli_fetch_object($mrn_block);
                               $mrndate_count=$mrndate->arrival_dte;
                             ?>
                                <!-- Display error message -->
                                <div class="col-lg-12">
                                        <div class="bg-danger border form-group mb-0 mt-1 p-1">
                                            <h5><p class="fw-bolder text-danger"><i>You have not submitted the MRN and It's Pending with you since <?php echo $mrndate->arrival_dte; ?>. Provide all pending MRN then You Will be able to Submit Your DPR</i></p></h5>

                                            <input type="hidden" id="datepicker" name="dpr_date" class="form-control" autocomplete="off" placeholder="Enter Date" onblur="sum()" >

                                        </div>
                                </div>
                                           
                            <?php } ?>
                             <div class="col-lg-3">
                               <div class="form-group">
                                 <label for="project">Project <span>*</span></label>
                                    <select name="projectsst" id="projectsst" class="form-control project select2" onchange="return loadSubProjectsst(this.value);">
                                      <option value=''>--SELECT PROJECT--</option>
                                       <?php
                                         $efq=mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1'");   //for all project in loop
                                            while($egq = mysqli_fetch_object($efq))
                                            {
                                         ?>
                                          <option value="<?php echo $egq->id ?>" ><?php echo $egq->pname ?></option>
                                            <?php
                                          }
                                      ?>
                                     </select> 
                                  </div>
                               </div>
                               <div class="col-lg-3">  
                                  <div class="form-group" id="sub" > 
                                     <label for="sub_project">Sub Project</label>
                                        <select name="sub_projsst" id="sub_projsst" class="form-control select2">
                                            <option value="">--No Data--</option>
                                        </select> 
                                  </div>
                               </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="reason">Enter Reason</label>
                      <textarea name="workdtls" id="reason" placeholder="Enter Reason" class="form-control" style="width: 500px;"></textarea>
                    </div>
                  </div>
                </div>
             </div>
           <?php } ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                 <input type="submit" name="dailysbmt" id="dailysbmt" value="SUBMIT" class="btn btn-success mt-1 pull-right">
            </div>                              
           </form>
            <p style="padding-top:20px;">&nbsp;</p>
         </div>
        </div>
<?php require_once('../../footer.php'); ?>
      </div>
<script>
  $(document).ready(function() {
    $('.select2').select2();
  });
</script>
<script>
function validateImageType(filename) {
    var allowedExtensions = ['jpg', 'jpeg', 'png'];
    var fileExtension = filename.split('.').pop().toLowerCase();
    return allowedExtensions.indexOf(fileExtension) !== -1;
}
</script>
   <script>
        $(document).ready(function () {
            // Initialize Select2
            $('.select2').select2();

            // function clearSpecificFields(fields) {
            //     fields.each(function() {
            //         if ($(this).is('select')) {
            //             $(this).val(null).trigger('change'); // Reset select element to the first option
            //         } else if ($(this).is('input[type="text"]')) {
            //             $(this).val(''); // Clear text input
            //         } else if ($(this).is('textarea')) {
            //             $(this).val(''); // Clesar textarea
            //         }
            //     });
            // }

            function clearFieldsAndHide(selector) {
                $(selector).hide();
                // clearSpecificFields($(selector).find('select, input[type="text"], textarea'));
            }

            $('#wrkupdt').change(function () {
                if ($(this).is(':checked')) {
                    $('#wrkupdtno').prop('checked', false);
                    clearFieldsAndHide('#wrkupdateno');
                    $('#wrkupdate').show();
                    $('#matid').html("");
                    $('#vw_all').html("");
                } else {
                    clearFieldsAndHide('#wrkupdate');
                }
            });

            $('#wrkupdtno').change(function () {
                if ($(this).is(':checked')) {
                    $('#wrkupdt').prop('checked', false);
                    clearFieldsAndHide('#wrkupdate');
                    $('#wrkupdateno').show();
                    $('#matid').html("");
                    $('#vw_all').html("");
                } else {
                    clearFieldsAndHide('#wrkupdateno');
                }
            });
        });
    </script>
<script>
 $("form").submit(function(e) {
        var checkbox_a = $("#store").is(":checked");
        var checkbox_b = $("#sitevisit").is(":checked");
        var checkbox_c = $("#wrkupdt").is(":checked");
        var checkbox_d = $('#wrkupdtno').is(':checked');
        var prjproblemstss = $("#prjproblemstss").is(":checked");
        var prjproblems = $("#prjproblems").is(":checked");
        var date = $("#datepicker").val();
        var godown = $("#godown").val();
        var projectt = $("#projectt").val();
        var sub_projt = $("#sub_projt").val();
        var materialissuet = $("#materialissuet").val();
        var materialreceivet = $("#materialreceivet").val();
        var workdtlst = $("#workdtlst").val();
        var prjproblemst = $("#prjproblemst").val();
        var pcnms = $("#pcnms").val();
        var image_a = $("#bfrwrkpict").val();
        var projects = $("#projects").val();
        var sub_projs = $("#sub_projs").val();
        var sids = $("#sids").val();
        var dids = $("#dids").val();
        var bids = $("#bids").val();
        var gids = $("#gids").val();
        var vids = $("#vids").val();
        var hids = $("#hids").val();
        var workdtlss = $("#workdtlss").val();
        var image_b = $("#bfrwrkpics").val();
        var image_c = $("#aftrwrkpics").val();
        var prjproblemss = $("#prjproblemss").val();
        var pcnm = $("#pcnm").val();
        var sub_work = $("#sub_work").val();
        var vendor_name = $("#vendor_name").val();
        var jo_no = $("#jo_no").val();
        var total_unit = $("#total_unit").val();
        var asgnd_unit = $("#asgnd_unit").val();
        var lft_unit = $("#lft_unit").val();
        var wrkng_unit = $("#wrkng_unit").val();
        var work_percent = $("#work_percent").val();
        var totalwork_percent = $("#totalwork_percent").val();
        var work_value = $("#work_value").val();
        var work_remark = $("#work_remark").val();
        var sub_work_new = $("#sub_work_new").val();
        var vendor_name_new = $("#vendor_name_new").val();
        var jo_no_new = $("#jo_no_new").val();
        var work_remark_new = $("#work_remark_new").val();
        // var workRemark = document.getElementById('ttl_qty<?php echo $fetchs->id; ?>').value;
     
        if (date === "") {
            alert("Please Select Date.");
            e.preventDefault();
            return false;
        }if (checkbox_a && godown === "") {
            alert("Please Select Godown.");
            e.preventDefault();
            return false;
        }if (checkbox_a && projectt === "") {
            alert("Please Select Project.");
            e.preventDefault();
            return false;
        }if (checkbox_a && sub_projt === "") {
            alert("Please Select Subproject.");
            e.preventDefault();
            return false;
        }
        if (checkbox_a && materialissuet === "") {
            alert("Please Give Material Issue Details.");
            e.preventDefault();
            return false;
        }if (checkbox_a && materialreceivet === "") {
            alert("Please Give Material Receive Details.");
            e.preventDefault();
            return false;
        }if (checkbox_a && workdtlst === "") {
            alert("Please Give Work Details.");
            e.preventDefault();
            return false;
        }if (checkbox_a && image_a === "") {
            alert("Please upload an image.");
            e.preventDefault();
            return false;
        }if (checkbox_a && !validateImageType($('#bfrwrkpict').val())) {
            $('#bfrwrkpict').css("border", "2px solid #ec1313");
            alert("Only JPG or PNG images are allowed for Before Work Image");
            $('#bfrwrkpict').val(''); // Clear the file input
            $('#bfrwrkpict').focus();
            return false;
        }if (prjproblemstss && prjproblemst === "") {
            alert("Please Provide Problem in details.");
            e.preventDefault();
            return false;
        }
        if (prjproblemstss && (!pcnms || pcnms.length === 0)) {
            alert("Please Select Project Co-Ordinator.");
            e.preventDefault();
            return false;
        }
        if (checkbox_b && projects === "") {
            alert("Please Select Project.");
            e.preventDefault();
            return false;
        }if (checkbox_b && sub_projs === "") {
            alert("Please Select Subproject.");
            e.preventDefault();
            return false;
        }if (checkbox_b && sids === "") {
            alert("Please Select State.");
            e.preventDefault();
            return false;
        }
        if (checkbox_b && dids === "") {
            alert("Please Select District.");
            e.preventDefault();
            return false;
        }
        if (checkbox_b && bids === "") {
            alert("Please Select Block.");
            e.preventDefault();
            return false;
        }if (checkbox_b && gids === "") {
            alert("Please Select Gram Panchayat.");
            e.preventDefault();
            return false;
        }if (checkbox_b && vids === "") {
            alert("Please Select Village.");
            e.preventDefault();
            return false;
        }if (checkbox_b && hids === "") {
            alert("Please Select Habitat.");
            e.preventDefault();
            return false;
        }if (checkbox_b && workdtlss === "") {
            alert("Please Provide The Workdetails First.");
            e.preventDefault();
            return false;
        }if (checkbox_b && image_b === "") {
            alert("Please upload Before work photo.");
            e.preventDefault();
            return false;
        }if (checkbox_b && !validateImageType($('#bfrwrkpics').val())) {
            $('#bfrwrkpics').css("border", "2px solid #ec1313");
            alert("Only JPG or PNG images are allowed for Before Work Image");
            $('#bfrwrkpics').val(''); // Clear the file input
            $('#bfrwrkpics').focus();
            return false;
        }
        if (checkbox_b && image_c === "") {
            alert("Please upload After work photo.");
            e.preventDefault();
            return false;
        }if (checkbox_b && !validateImageType($('#aftrwrkpics').val())) {
            $('#aftrwrkpics').css("border", "2px solid #ec1313");
            alert("Only JPG or PNG images are allowed for Before Work Image");
            $('#aftrwrkpics').val(''); // Clear the file input
            $('#aftrwrkpics').focus();
            return false;
        }if (prjproblems && prjproblemss === "") {
            alert("Please Provide Problem in details.");
            e.preventDefault();
            return false;
        }if (prjproblems && (!pcnm || pcnm.length === 0)) {
            alert("Please Provide Project Co-Ordinator First.");
            e.preventDefault();
            return false;
        }if (checkbox_b && !checkbox_c && !checkbox_d) {
            alert("Please Select atleast one checkbox.");
            e.preventDefault();
            return false;
        }
        if (checkbox_c && sub_work === "") {
            alert("Please Select Subwork.");
            e.preventDefault();
            return false;
        }if (checkbox_c && vendor_name === "") {
            alert("Please Select Vendor name .");
            e.preventDefault();
            return false;
        }if (checkbox_c && jo_no === "") {
            alert("Please Select Joborder Number.");
            e.preventDefault();
            return false;
        }if (checkbox_c && asgnd_unit === "") {
            alert("Please Provide assigned unit.");
            e.preventDefault();
            return false;
        }if (checkbox_c && work_value === "") {
            alert("Please Provide totalworking value.");
            e.preventDefault();
            return false;
        }if (checkbox_c && work_remark === "") {
            alert("Please Provide remark.");
            e.preventDefault();
            return false;
        }if ($('#vechilenameed').val()=='1') {
                $('#vechilenameed').css("border", "1px solid #D3D3D3"); 
                alert("Please give the vehicle details");
                $('#vechilenameed').focus();
                return false;
            }
        if (checkbox_d && sub_work_new === "") {
            alert("Please Select Subwork.");
            e.preventDefault();
            return false;
        }if (checkbox_d && vendor_name_new === "") {
            alert("Please Select Vendor name .");
            e.preventDefault();
            return false;
        }if (checkbox_d && jo_no_new === "") {
            alert("Please Select Joborder Number.");
            e.preventDefault();
            return false;
        }if (checkbox_d && work_remark_new === "") {
            alert("Please Provide remark.");
            e.preventDefault();
            return false;
        }
        var dynamicElementCount = 20;
        for (var i = 2; i < dynamicElementCount; i++) {
            var checkbox_ca = $("#wrkupdt" + i).is(":checked");
            var checkbox_cabc = $("#wrkupdtno" + i).is(":checked");
            var sub_worka = $("#sub_work" + i).val();
            var vendor_namea = $("#vendor_name" + i).val();
            var jo_noa = $("#jo_no" + i).val();
            var total_unita = $("#total_unit" + i).val();
            var asgnd_unita = $("#asgnd_unit" + i).val();
            var work_valuea = $("#work_value" + i).val();
            var work_remarka = $("#work_remark" + i).val();
            var sub_worka_new = $("#sub_work_new" + i).val();
            var vendor_namea_new = $("#vendor_name_new" + i).val();
            var jo_noa_new = $("#jo_no_new" + i).val();
            var work_remarka_new = $("#work_remark_new" + i).val();
            var checkbox1 = $("#wrkupdt" + i).length > 0;
            var checkbox2 = $("#wrkupdtno" + i).length > 0;
            var prjproblems = $("#prjproblems" + i).is(":checked");
            var prjproblemss = $("#prjproblemss" + i).val();
            var pcnm = $("#pcnm" + i).val();
            var prjproblemstss = $("#prjproblemstss" + i).is(":checked");
            var prjproblemst = $("#prjproblemst" + i).val();
            var pcnms = $("#pcnms" + i).val();
            if (prjproblems && prjproblemss === "") {
                alert("Please Provide Problem in details for element " + i);
                e.preventDefault();
                return false;
            }
            if (prjproblems && (!pcnm || pcnm.length === 0)) {
                alert("Please Provide Project Co-Ordinator First for element " + i);
                e.preventDefault();
                return false;
            }

            // Validation for dynamic prjproblemstss and prjproblemst
            if (prjproblemstss && prjproblemst === "") {
                alert("Please Provide Problem in details for element " + i);
                e.preventDefault();
                return false;
            }
            if (prjproblemstss && (!pcnms || pcnms.length === 0)) {
                alert("Please Select Project Co-Ordinator for element " + i);
                e.preventDefault();
                return false;
            }
            if (checkbox_ca && sub_worka === "") {
                alert("Please Select Subwork.");
                e.preventDefault();
                return false;
            }
            if (checkbox_ca && vendor_namea === "") {
                alert("Please Select Vendor name.");
                e.preventDefault();
                return false;
            }
            if (checkbox_ca && jo_noa === "") {
                alert("Please Select Joborder Number.");
                e.preventDefault();
                return false;
            }
            if (checkbox_ca && asgnd_unita === "") {
                alert("Please Provide assigned unit.");
                e.preventDefault();
                return false;
            }
            if (checkbox_ca && work_valuea === "") {
                alert("Please Provide total working value.");
                e.preventDefault();
                return false;
            }
            if (checkbox_ca && work_remarka === "") {
                alert("Please Provide remark.");
                e.preventDefault();
                return false;
            }
            if (checkbox_cabc && sub_worka_new === "") {
                alert("Please Select Subwork.");
                e.preventDefault();
                return false;
            }
            if (checkbox_cabc && vendor_namea_new === "") {
                alert("Please Select Vendor name.");
                e.preventDefault();
                return false;
            }
            if (checkbox_cabc && jo_noa_new === "") {
                alert("Please Select Joborder Number.");
                e.preventDefault();
                return false;
            }
            if (checkbox_cabc && work_remarka_new === "") {
                alert("Please Provide remark.");
                e.preventDefault();
                return false;
            }

            // Ensure at least one checkbox is checked
            if (checkbox1 || checkbox2) {
                var checked1 = $("#wrkupdt" + i + ":checked").length > 0;
                var checked2 = $("#wrkupdtno" + i + ":checked").length > 0;

                if (!checked1 && !checked2) {
                    alert("Please select at least one Checkbox for element " + i);
                    e.preventDefault();
                    return false;
                }
            }
        }
    });
</script>
        <script src="../../js/metisMenu.min.js"></script>
        <script src="../../js/startmin.js"></script>
        <script type="text/javascript">
              function validateNumber(event){
                var key = window.event ? event.keyCode : event.which;
                if (event.keyCode === 8 || event.keyCode === 46) {
                    return true;
                } else if ( key < 48 || key > 57 ) {
                    return false;
                } else {
                    return true;
                }
            };
        </script>
       
      </body>
</html>



        <script type="text/javascript">
              function validateNumber(event){
                var key = window.event ? event.keyCode : event.which;
                if (event.keyCode === 8 || event.keyCode === 46) {
                    return true;
                } else if ( key < 48 || key > 57 ) {
                    return false;
                } else {
                    return true;
                }
            };
        </script>
       
      </body>
</html>



