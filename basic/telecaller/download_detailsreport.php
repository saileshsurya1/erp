<?php require_once('../config.php'); ?>
<?php


if (isset($_POST['assign_contact'])) {
    $filename = "assign_contact_report.csv";
    $file = fopen($filename, "w");
    fputcsv($file, ["Sl No", "Projects", "Subprojects", "No of Units", "No of Officials", "No of Beneficiary"]);

    $assign = mysqli_query($con, "SELECT x.*, x.id as xid, y.*, y.id as yid FROM prj_project x, prj_subproject y WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' ORDER BY x.`id` asc");

    while ($fetch = mysqli_fetch_object($assign)) {
        $prj_name = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE id = '$fetch->xid' AND status='1'");
        $f_prj_name = mysqli_fetch_object($prj_name)->pname;

        $sub_prj_name = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id = '$fetch->yid' AND status='1'");
        $f_subprj_name = mysqli_fetch_object($sub_prj_name)->spname;
        $subprj_info = "$f_subprj_name$fetch->yid";

        $unit = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid  FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '".$fetch->xid."' AND y.sp_name = '".$fetch->yid."' ");
                        if(mysqli_num_rows($unit) > 0)
                        {
                         $last_no = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid ,sum(z.qty) as zqty FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '".$fetch->xid."' AND y.sp_name = '".$fetch->yid."' ");
                         
                         $fetch_u = mysqli_fetch_object($last_no);
                        $unt =$fetch_u->zqty;
                         $unit = $fetch_u->zqty;
                     }
                     else {
                            $qty = mysqli_query($con,"SELECT *,id as zid,SUM(raise_unit) as untall FROM `main_prj_add` WHERE `project_id` = '$fetch->xid' AND `subprj_id` = '$fetch->yid'");
                            if(mysqli_num_rows($qty) > 0)
                             {
                                     
                                  $fetch_u = mysqli_fetch_object($qty);
                                  $unt = $fetch_u->untall;
                                  $unit = $fetch_u->qty;
                                  //echo 0;
                             }
                      else{
                        $unit = 0;
                      }
                         }

        $prj_of = mysqli_num_rows(mysqli_query($con, "SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid"));
        $prj_bn = mysqli_num_rows(mysqli_query($con, "SELECT * FROM `main_ben_project_subject_wish` WHERE `project_id` = $fetch->xid  AND `sub_project_id` = $fetch->yid"));

        $lineData = [$fetch->id, $f_prj_name, $subprj_info, $unt, $prj_of, $prj_bn];
        fputcsv($file, $lineData);
    }

    fclose($file);

    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=".$filename);
    header("Content-Type: application/csv");
    readfile($filename);
    exit();
}






//Excel download code for assign_caller....
if (isset($_POST['assign_caller'])) {
    $filename = "assign_caller.csv";
    $file = fopen($filename, "w");

    fputcsv($file, ["Sl No", "Projects", "Subprojects", "No of Officials", "Assigned", "Unassigned", "No of Beneficiary", "Assigned", "Unassigned"]);

    $assign_call = mysqli_query($con, "SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' ORDER BY x.`id` asc");

    $i = 1;
    while ($fetch = mysqli_fetch_object($assign_call)) {
        $slno = $i;

        $prj_name_query = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE id = '$fetch->xid' AND status='1'");
        $f_prj_name = mysqli_fetch_object($prj_name_query)->pname;

        $sub_prj_name_query = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id = '$fetch->yid' AND status='1'");
        $f_subprj_name = mysqli_fetch_object($sub_prj_name_query)->spname;

        $Officials = mysqli_num_rows(mysqli_query($con, "SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid"));
        $asson = mysqli_num_rows(mysqli_query($con, "SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"));
        $assoff = mysqli_num_rows(mysqli_query($con, "SELECT * FROM `main_officer_contact` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 0"));

        $Beneficiary = mysqli_num_rows(mysqli_query($con, "SELECT * FROM `main_ben_project_subject_wish` WHERE `project_id` = $fetch->xid  AND `sub_project_id` = $fetch->yid"));
        $asson_1 = mysqli_num_rows(mysqli_query($con, "SELECT * FROM `main_ben_project_subject_wish` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"));
        $assoff_1 = mysqli_num_rows(mysqli_query($con, "SELECT * FROM `main_ben_project_subject_wish` WHERE status = 1 AND project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 0"));

        $lineData = [$slno, $f_prj_name, $f_subprj_name, $Officials, $asson, $assoff, $Beneficiary, $asson_1, $assoff_1];
        fputcsv($file, $lineData);

        $i++;
    }

    fclose($file);

    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=" . $filename);
    header("Content-Type: application/csv");
    header("Content-Length: " . filesize($filename));
    readfile($filename);

    // Uncomment the next line to delete the file after download
    // unlink($filename);

    exit();
}






//Excel download code for caller_C....
if (isset($_POST['caller_c'])) {
    $filename = "caller_c.csv";
    $file = fopen($filename, "w");

    fputcsv($file, ["Sl No", "Projects", "Subprojects","Clint_Total", "Clint_Scheduled", "Clint_Comp", "Clint_Overdue", "officer_Total", "officer_Scheduled", "officer_Comp", "officer_Overdue"]);

    $caller_c = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid FROM prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype = 'EPC' AND x.status='1' AND y.status ='1' ORDER BY x.id ");

    $i = 1;
    while ($fetch = mysqli_fetch_object($caller_c)) {
        $prj_name = mysqli_fetch_object(mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->xid."' AND status='1'"));
        $sub_prj_name = mysqli_fetch_object(mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->yid."' AND status='1'"));

        $Clint_Total = mysqli_num_rows(mysqli_query($con,"SELECT * FROM main_ben_project_subject_wish WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"));
        $Clint_Scheduled = mysqli_num_rows(mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date = CURDATE() AND status_update != 1"));
        $Clint_Comp = mysqli_num_rows(mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND status_update = 1"));
        $Clint_Overdue = mysqli_num_rows(mysqli_query($con,"SELECT * FROM `main_project_flow_ben_history` WHERE `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date < CURDATE() AND status_update = 0"));

        $officer_Total = mysqli_num_rows(mysqli_query($con,"SELECT * FROM main_officer_contact WHERE project_id = $fetch->xid AND sub_project_id = $fetch->yid AND assign_status = 1"));
        $officer_Scheduled = mysqli_num_rows(mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date = CURDATE() AND status_update != 1"));
        $officer_Comp = mysqli_num_rows(mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND status_update = 1"));
        $officer_Overdue = mysqli_num_rows(mysqli_query($con,"SELECT * FROM `main_project_flow_contact_history` WHERE `project_id` = $fetch->xid  AND `sub_project_id`=$fetch->yid AND nxt_date < CURDATE() AND status_update = 0"));

        $lineData = array(
            $i, 
            $prj_name->pname, 
            $sub_prj_name->spname, 
            $Clint_Total, 
            $Clint_Scheduled, 
            $Clint_Comp, 
            $Clint_Overdue, 
            $officer_Total, 
            $officer_Scheduled, 
            $officer_Comp, 
            $officer_Overdue
        );

        fputcsv($file, $lineData);
        $i++;
    }
    fclose($file);

    // Download
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=" . $filename);
    header("Content-Type: application/csv");
    readfile($filename);

    exit();
}

//////
if (isset($_POST['ac_view'])) {
    $filename = "ac_view.csv";
    $file = fopen($filename, "w");

    fputcsv($file, ["Sl No", "Name", "Email", "Contact No", "Alternative Contact No", "Position", "Level", "State", "District", "Block", "GP", "Village", "Habitat"]);

    $onbdngslct_dtlsqry = mysqli_query($con, "SELECT main_add_official_contacts.*, main_position_master.position_name,prj_state.sname,prj_district.distname,prj_block.blockname,prj_gpanchayat.gpname,prj_village.villagename,
                                prj_habitat.habitatname,main_add_official_contacts_history.name AS new_name,
                                main_add_official_contacts_history.email AS new_email,
                                main_add_official_contacts_history.contact AS new_contact,
                                main_add_official_contacts_history.alt_contact AS new_alt_contact
                                FROM ((((((((main_add_official_contacts
                                LEFT JOIN main_position_master ON main_add_official_contacts.position_id = main_position_master.id)
                                LEFT JOIN prj_state ON main_add_official_contacts.state_id = prj_state.id)
                                LEFT JOIN prj_district ON main_add_official_contacts.dist_id = prj_district.id)
                                LEFT JOIN prj_block ON main_add_official_contacts.block_id = prj_block.id)
                                LEFT JOIN prj_gpanchayat ON main_add_official_contacts.gp_id = prj_gpanchayat.id)
                                LEFT JOIN prj_village ON main_add_official_contacts.vill_id = prj_village.id)
                                LEFT JOIN prj_habitat ON main_add_official_contacts.habitat = prj_habitat.id) 
                                LEFT JOIN main_add_official_contacts_history ON main_add_official_contacts.id =
                                 main_add_official_contacts_history.contact_h_id AND main_add_official_contacts_history.status = 1
                                 AND main_add_official_contacts_history.status_list = 0)ORDER BY main_add_official_contacts.id DESC");
    $i = 1;
    while ($fetch = mysqli_fetch_object($onbdngslct_dtlsqry)) {

        $slno = $i;
        $name = $fetch->new_name;
        $eml =  $fetch->new_email;
        $cont = $fetch->new_contact;

        if (!empty($fetch->new_alt_contact)) {
            $alt_contact = $fetch->new_alt_contact;
        } else {
            $alt_contact = "NA";
        }

        $position = $fetch->position_name;
        $level = $fetch->level; // Assuming $level is fetched from the database
        $sname = $fetch->sname;

        $dname = !empty($fetch->distname) ? $fetch->distname : "NA";
        $blockname = !empty($fetch->blockname) ? $fetch->blockname : "NA";
        $gname = !empty($fetch->gpname) ? $fetch->gpname : "NA";
        $vname = !empty($fetch->villagename) ? $fetch->villagename : "NA";
        $hbt = !empty($fetch->habitatname) ? $fetch->habitatname : "NA";

        $lineData = array($slno, $name, $eml, $cont, $alt_contact, $position, $level, $sname, $dname, $blockname, $gname, $vname, $hbt);
        fputcsv($file, $lineData);
        $i++;
    }
    fclose($file);

    // Download
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=" . $filename);
    header("Content-Type: application/csv");
    readfile($filename);

    // deleting file
    //unlink($filename);
    exit();
}
///////////
//Excel download code for hand over....
if (isset($_POST['contact_hv'])) {

    $filename = "hand_over.csv";

    $file = fopen($filename, "w");

    fputcsv($file, ["Sl No", "Name", "Email", "Contact No", "Alternative Contact No"]);

    $onbdngslct_dtlsqry = mysqli_query($con, "SELECT a.* FROM main_officer_contact a WHERE a.status = 1");
    $i = 1;
    while ($fetch = mysqli_fetch_object($onbdngslct_dtlsqry)) {

        $slno = $i;
        $name = $fetch->name;
        $eml =  $fetch->email;
        $cont = $fetch->contact;

        if (!empty($fetch->alt_contact)) {
            $alt_contact = $fetch->new_alt_contact;
        } else {
            $alt_contact = "NA";
        }

        $lineData = array($slno, $name, $eml, $cont, $alt_contact);
        fputcsv($file, $lineData);
        $i++;
    }
    fclose($file);

    // Download
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=" . $filename);
    header("Content-Type: application/csv");
    readfile($filename);

    // deleting file
    //unlink($filename);
    exit();
}




?>