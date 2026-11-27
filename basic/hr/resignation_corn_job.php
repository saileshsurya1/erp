<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>

<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: resignation_corn_job.php
            # About Page: This page is used for update resignation status on last working date.
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 2021-09-12 

            # Modification By: Sradha Suman Behera
            # Modification Date: 2021-09-13

            # Linked Page(s): corn_job page
            # Database Tables: fin_fnf
-->
<?php
$current_date = date('Y-m-d');
$sql = mysqli_query($con,"SELECT id, lastdt, extnsn_date FROM fin_fnf");
while($sql_ftch = mysqli_fetch_object($sql))
{
    if($sql_ftch->extnsn_date != '0000-00-00'){
$sql1 = mysqli_query($con, "UPDATE fin_fnf SET closing_status = '0' WHERE extnsn_date = '$current_date'");
    }
    else{
        $sql1 = mysqli_query($con, "UPDATE fin_fnf SET closing_status = '0' WHERE lastdt = '$current_date'");
    }
}
 ?>
