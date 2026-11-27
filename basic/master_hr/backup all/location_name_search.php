<?php include("../config.php"); ?>

<?php
if (isset($_POST['loc_id'])) {
    $sql = mysqli_query($con, "SELECT id, lname FROM hr_location WHERE app_status ='1'");
    
    $firstLiActive = true;
    
    while ($fetch = mysqli_fetch_object($sql)) {
        echo '<button type="button" class="btn button-pill btn-md mb-1';
        
        if ($firstLiActive) {
            echo ' active';
            $firstLiActive = false;
        }
        
        echo '" data-loc-id="' . $fetch->id . '" value="' . $fetch->id . '">' . $fetch->lname . '</button>';
    }
}
?>
