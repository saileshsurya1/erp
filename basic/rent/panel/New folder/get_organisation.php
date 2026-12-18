<?php include("../../config.php"); ?>

<?php
if (isset($_POST['p_id'])) {
    $prid = $_POST['p_id'];

    // Fetch the project type
    $sql = "SELECT y.`ptype` FROM prj_project y WHERE y.`id` = $prid";
    $res = mysqli_query($con, $sql);
    $row = mysqli_fetch_object($res);

    if ($row->ptype == 'Corporate') {
        $sql2 = "SELECT x.`organisation`, x.`id` 
                    FROM prj_organisation x 
                    WHERE x.`status` = '1' ORDER BY x.organisation";
        $res2 = mysqli_query($con, $sql2);
        echo "<option value=''>---Select Organisation---</option>";

        while ($row2 = mysqli_fetch_object($res2)) {
            echo "<option value='" . $row2->id . "'>" . $row2->organisation . "</option>";
        }
    } else {
        $sql3 = "SELECT x.`organisation`, x.`id`, y.`ptype_org`, y.`id` as pid, y.`ptype` 
                    FROM prj_organisation x 
                    INNER JOIN prj_project y ON x.`id` = y.`ptype_org` 
                    WHERE y.`id` = $prid AND x.`status` = '1' AND y.ptype_org != '' ";
        $res3 = mysqli_query($con, $sql3);
        $total_data = mysqli_num_rows($res3);
        if($total_data > 0){
            while ($row3 = mysqli_fetch_object($res3)) {
                echo "<option value='" . $row3->id . "'>" . $row3->organisation . "</option>";
            }
        }else{
            echo "<option value=''>No Records Found</option>";
        }

    }

}
?>
