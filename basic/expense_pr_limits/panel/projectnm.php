<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" /> -->
<?php require_once('../../config.php'); ?>
<?php
    if(isset($_POST['bms'])) {
        $nm = $_POST['bms'];
        $sql = "SELECT sub_bms,id from prj_sub_bms where `project_id`=$nm";
        $res = mysqli_query($con, $sql);
        if(mysqli_num_rows($res) > 0) 
        { 
?>
    <option value=''>--SELECT--</option>
<?php 
            while($row = mysqli_fetch_object($res)) 
            {
                echo "<option value='".$row->id."'>".$row->sub_bms."</option>";
            }
        }
        else 
        {
            echo "<option value='0'>No Records Found</option>";
        }
    }
?>
<?php
    if(isset($_POST['pnm'])) {
        $nm = $_POST['pnm'];
        $sql = "SELECT * from prj_subproject where `pid`=".$nm;
        $res = mysqli_query($con, $sql);
        if(mysqli_num_rows($res) > 0) {
?>
    <option value='0'>--SELECT--</option>
<?php 
            while($row = mysqli_fetch_object($res)) {
                echo "<option value='".$row->id."'>".$row->spname."</option>";
            }
        }
    } 
?>
<?php
    if(isset($_POST['org'])) {
        $project_id = $_POST['org'];
        $sql = "SELECT ptype, ptype_org FROM prj_project WHERE id = $project_id";
        $project_result = mysqli_query($con, $sql);
        $project = mysqli_fetch_object($project_result);
    
        if ($project->ptype == "Corporate" && $project->ptype_org == '') {
            $orgnmqr = mysqli_query($con, "SELECT id, organisation FROM prj_organisation WHERE status = '1'");
            echo "<option value=''>--- Select Organisation ---</option>";
            while ($fthbanksn = mysqli_fetch_object($orgnmqr)) {
                echo "<option value='".$fthbanksn->id."'>".$fthbanksn->organisation."</option>";
            }
        } else {
            $orgnmqr = mysqli_query($con, "SELECT id, organisation FROM prj_organisation WHERE id = '$project->ptype_org' AND status = '1'");
            $organisation = mysqli_fetch_object($orgnmqr);
            echo "<option value='".$organisation->id."' selected readonly>".$organisation->organisation."</option>";
        }
    }

?>