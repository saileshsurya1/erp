
<?php require_once('../../../config.php'); ?>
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
        $nm = $_POST['org'];
        $sql = "SELECT id, organisation FROM prj_organisation WHERE organisation = 'Surya Infrastructure Pvt Ltd'";
        $res = mysqli_query($con, $sql);
        if(mysqli_num_rows($res) > 0) {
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
?>


