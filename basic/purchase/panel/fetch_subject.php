<?php
require_once('../../config.php'); 
//echo $_GET['q'];

     $sql = "SELECT * FROM prj_subproject WHERE pid = '".$_GET['q']."'";
    $query = mysqli_query($con, $sql);
    $str = "";
    while ($row = mysqli_fetch_assoc($query)) {
        $str .= "<option value='{$row['id']}'>{$row['spname']}</option>";
    
    }


?>
<select name="spname" id="spname" class="form-control select2">
                                        <option value="">Sub Project Name </option>
                                       <?php 
                                       echo $str;
                                    ?>
                                    </select>