<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');

/*
::Page Nomenclature::

            # Module Name: HR
            # Page Name: hr_attendance_savedraft.php
            # About Page: This page is used store ao as draft.
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 2022-09-27

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): hr_employe_attreport_view.php
            # Database Tables: mstr_emp,hr_employee_service_register,hr_attendance_mstr,
                               hr_leave_master,hr_leave_app,hr_chk_leave,hr_common_holidays,
                               hr_addional_holidays,hr_outstation_duty
*/
?>

<?php 


    $year = $_POST['varr'];
    //echo $empid;
    $month = $_POST['varrd'];
    $locationid = $_POST['varrl'];
    echo "<script>console.log('".$locationid."');</script>";
    $loc_type = $_POST['varrlt'];
    $ao = $_POST['varrao'];
    $empid = $_POST['varrempid'];
    $createdon = date('Y-m-d H:i:s');
    //check data exist or not.....
   $uniqueid = $locationid.'-'.$loc_type.'-'.$year.'-'.$month;
//   $checkdataexist = mysqli_query($con,"SELECT `id` FROM `hr_attendance_draftsave` WHERE `unique_id`='$uniqueid' AND `emp_id`='$empid'");
        $checkdataexist = mysqli_query($con,"SELECT *
            FROM hr_attendance_draftsave
            WHERE `unique_id` LIKE '%-$year%' AND `unique_id` LIKE '%-$month%' AND `emp_id`='$mstr_id'");
   
   $checkdataexistrw = mysqli_num_rows($checkdataexist);
   if($checkdataexistrw > 0)
   {
    //   echo "UPDATE `hr_attendance_draftsave` SET `ao`='$ao', `updated_on`='$createdon' WHERE `unique_id`='$uniqueid' AND `emp_id`='$empid' ";
        $insertdata = mysqli_query($con,"UPDATE `hr_attendance_draftsave` SET `ao`='$ao', `updated_on`='$createdon' WHERE `unique_id` LIKE '%-$year%' AND `unique_id` LIKE '%-$month%' AND `emp_id`='$empid'");
   }
else
   {
    // echo "INSERT INTO hr_attendance_draftsave(`unique_id`,`emp_id`,`ao`,`created_on`,`updated_on`,`status`) VALUES ('$uniqueid','$empid','$ao','$createdon','','1')";
            $insertdata = mysqli_query($con,"INSERT INTO hr_attendance_draftsave(`unique_id`,`emp_id`,`ao`,`created_on`,`updated_on`,`status`) VALUES ('$uniqueid','$empid','$ao','$createdon','','1')");
   }



?>