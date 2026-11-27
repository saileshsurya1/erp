<?php
require_once('../../config.php'); 
//echo $_GET['q'];

     $sql = "SELECT * FROM prj_project WHERE ptype = '".$_GET['q']."'";
    $query = mysqli_query($con, $sql);
    $str = "";
    while ($row = mysqli_fetch_assoc($query)) {
        $str .= "<option value='{$row['id']}'>{$row['pname']}</option>";
    }
?>
<select name="pname" id="pname" class="form-control select2">
    <option value="">Project</option>
    <?php 
    echo $str;
    ?>
</select>