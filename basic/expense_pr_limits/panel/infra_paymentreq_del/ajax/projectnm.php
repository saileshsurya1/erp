<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" /> -->
<?php require_once('../../../../config.php'); ?>
<?php
    if(isset($_POST['bms'])) {
        $nm = $_POST['bms'];
        $sql = "SELECT sub_bms,id FROM prj_sub_bms WHERE `project_id`=$nm";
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
        $sql = "SELECT * FROM prj_subproject WHERE `pid`=".$nm;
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

