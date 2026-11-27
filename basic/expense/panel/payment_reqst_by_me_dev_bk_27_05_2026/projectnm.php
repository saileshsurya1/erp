<?php 
require_once('../../../config.php'); 
require_once('../../../auth.php');

?>
<?php

if (isset($_POST['bms'])) {
    $nm = $_POST['bms'];
    $sql = "SELECT sub_bms,id from prj_sub_bms where `project_id`=$nm";
    $res = mysqli_query($con, $sql);
    if (mysqli_num_rows($res) > 0) { ?>
        <option value=''>--SELECT--</option>
<?php
        while ($row = mysqli_fetch_object($res)) {
            echo "<option value='" . $row->id . "'>" . $row->sub_bms . "</option>";
        }
    } else {
        echo "<option value='0'>No Records Found</option>";
    }
}
?>
<?php
if (isset($_POST['pnm'])) {
    $nm = $_POST['pnm'];
    $sql = "SELECT * from prj_subproject where `pid`=" . $nm;
    $res = mysqli_query($con, $sql);
    if (mysqli_num_rows($res) > 0) { ?>
        <option value='0'>--SELECT--</option>
<?php
        while ($row = mysqli_fetch_object($res)) {
            echo "<option value='" . $row->id . "'>" . $row->spname . "</option>";
        }
    }
}
?>
<?php

if (isset($_POST['org']) && isset($_POST['Type'])) {
    $project_id = $_POST['org'];
    $formType = $_POST['Type'];

    if ($formType == 'paymentRequest') {
        if ($project_id == 186) { // RWSS Ramanaguda (Sreedhar = as per the Request for this project only it Automatically selects // Surya International Enterprises PVT. Ltd (id = 4)) 27-09-2025

            $project_id = (int)$project_id;

            $sql = "SELECT ptype, ptype_org FROM prj_project WHERE id = $project_id";
            $project_result = mysqli_query($con, $sql);
            $project = mysqli_fetch_object($project_result);

            $orgnmqr = mysqli_query($con, "SELECT id, organisation FROM prj_organisation WHERE status = '1' AND id IN ('$project->ptype_org', '4') ");

            echo "<option value=''>--- Select Organisation ---</option>";

            while ($fthbanksn = mysqli_fetch_object($orgnmqr)) {
                $selected = ($fthbanksn->id == 4) ? "selected" : "disabled";
                echo "<option value='" . $fthbanksn->id . "' $selected>" . htmlspecialchars($fthbanksn->organisation) . "</option>";
            }
        } else {
            $sql = "SELECT ptype, ptype_org FROM prj_project WHERE id = $project_id";
            $project_result = mysqli_query($con, $sql);
            $project = mysqli_fetch_object($project_result);

            if ($project->ptype == "Corporate" && $project->ptype_org == '') {
                $orgnmqr = mysqli_query($con, "SELECT id, organisation FROM prj_organisation WHERE status = '1' AND organisation != 'Surya Infrastructure Pvt Ltd'");
                echo "<option value=''>--- Select Organisation ---</option>";
                while ($fthbanksn = mysqli_fetch_object($orgnmqr)) {
                    echo "<option value='" . $fthbanksn->id . "'>" . $fthbanksn->organisation . "</option>";
                }
            } else {
                $orgnmqr = mysqli_query($con, "SELECT id, organisation FROM prj_organisation WHERE id = '$project->ptype_org' AND status = '1'");
                $organisation = mysqli_fetch_object($orgnmqr);
                echo "<option value='" . $organisation->id . "' selected readonly>" . $organisation->organisation . "</option>";
            }
        }
    }

    if ($formType == 'infraPaymentRequest') {
        $sql = "SELECT id, organisation FROM prj_organisation WHERE organisation = 'Surya Infrastructure Pvt Ltd'";
        $res = mysqli_query($con, $sql);
        if (mysqli_num_rows($res) > 0) {
            $row = mysqli_fetch_object($res);
            $data = array(
                'id' => $row->id,
                'organisation' => $row->organisation
            );
            echo json_encode($data);
        } else {
            echo json_encode(array('error' => 'No Records Found'));
        }
    }
}


?>