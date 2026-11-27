<?php 
    require_once('../auth.php');
    require_once('../config.php'); 
    error_reporting('1');
?>

<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: addtow.php <self page name>
# About Page: This page is used for master BMS add.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-07-20

# Modification By: jyotirani panda
# Modification Date: 2021-08-10

# Linked Page(s): get_sub_project.php
# Database Tables: prj_manpower_tow, prj_bms_supply_mstr, prj_bms_work_mstr

-->

<?php
$date = date('Y/m/d H:i:s');
$history="-1";
$prsnid = $_SESSION['ERP_SESS_ID'];

if(isset($_POST['bms_sbmt'])) // Add query
{
    // echo "<pre>";print_r($_POST);

    $project_id = $_POST['project_id'];
    $suply_cost = $_POST['supp'];
    $created_on = date('Y-m-d H:i:s');
    $random = rand(100000,999999); 

    $spj = count($_POST['sproject_id']);

    for($n = 0; $n < $spj; $n++){

    $spjd[] = $_POST['sproject_id'][$n];
    }

    $im = implode(",",$spjd);

    //$chk=$_POST['all_checkdata'];
    //print_r($chk);exit;

    $check=mysqli_query($con,"SELECT * from prj_manpower_tow where project_id='$project_id' and sproject_id='$im' ");
    $checkrows=mysqli_num_rows($check);

    /*if($checkrows>0) {
        $msgs="Billing Milestone Already Exists....";
    }else{ */ 

        //echo $im; 
        //exit();
        $query="INSERT INTO `prj_manpower_tow` (`unique_id`, `project_id`, `sproject_id`, `suply_cost` ,`created_on`,`created_by`, `status`) VALUES ('$random','$project_id' , '$im','$suply_cost','$created_on','$prsnid','1')";
        $sql = mysqli_query($con , $query);
        if($sql){
            $nmt = count($_POST['bms_supply']);
            for ($i=0; $i <$nmt ; $i++) 
            {  
                $chk = $_POST['all_checkdata'][$i];
                $bms_supply =  mysqli_real_escape_string($con,$_POST['bms_supply'][$i]);
                $bms_supply_desc =mysqli_real_escape_string($con, $_POST['bms_supply_desc'][$i]);
                $bms_supply_alias = mysqli_real_escape_string($con,$_POST['bms_supply_alias'][$i]);
                $bms_supply_ssc = mysqli_real_escape_string($con,$_POST['bms_supply_ssc'][$i]);
                $bms_supply_uom = mysqli_real_escape_string($con,$_POST['bms_supply_uom'][$i]);
                $bms_mulbill = mysqli_real_escape_string($con,$_POST['bms_mulbill'][$i]);

                $new_query = "INSERT INTO `prj_bms_supply_mstr`(`bms_supply`, `bms_supply_desc`, `bms_supply_alias`, `bms_supply_ssc`, `bms_supply_uom`, `unique_id`,`multiple_bill`,`supply_bill`) VALUES ('$bms_supply' , '$bms_supply_desc', '$bms_supply_alias', '$bms_supply_ssc', '$bms_supply_uom', '$random', '$bms_mulbill','$chk')";
                $new_sql = mysqli_query($con, $new_query);

                $last_id = mysqli_insert_id($con); 

                if($bms_mulbill=='Yes')
                {
                    $stcntsupp = $i+1;
                    $bms_billsupply = 'bms_billsupply'.$stcntsupp;
                    $persup = 'per'.$stcntsupp;
                    $cntsupp = count($_POST[$bms_billsupply]); // Total employee counts per stage

                    for ($k=0; $k<$cntsupp; $k++) { 
                        $bmsbillsupply = mysqli_real_escape_string($con, $_POST[$bms_billsupply][$k]);
                        $per_sup = mysqli_real_escape_string($con, $_POST[$persup][$k]);

                        $insemp = mysqli_query($con, "INSERT INTO `prj_bms_billing` (`bmsid`, `type`, `billing_nam`, `billing_per`,`status`) VALUES ('$last_id', '2', '$bmsbillsupply', '$per_sup','1')");

                    }
                }
                else{

                     $bmsbillsupply = $bms_supply."A";
                    $insemp = mysqli_query($con, "INSERT INTO `prj_bms_billing` (`bmsid`, `type`, `billing_nam`, `billing_per`, `status`) VALUES ('$last_id', '2', '$bmsbillsupply', '100','1')");

                }
                //echo $last_id;
                
            }
            $nmt1 = count($_POST['bms_work']);
            for ($j=0; $j <$nmt1 ; $j++) 
            { 
                $bms_work = mysqli_real_escape_string($con,$_POST['bms_work'][$j]);
                $bms_work_desc = mysqli_real_escape_string($con,$_POST['bms_work_desc'][$j]);
                $bms_work_alias = mysqli_real_escape_string($con,$_POST['bms_work_alias'][$j]);
                $bms_work_ssc = mysqli_real_escape_string($con,$_POST['bms_work_ssc'][$j]);
                $bms_work_uom = mysqli_real_escape_string($con,$_POST['bms_work_uom'][$j]);
                $bms_mulbillwork = mysqli_real_escape_string($con,$_POST['bms_billwork'][$j]);


               $new_query1 = "INSERT INTO `prj_bms_work_mstr`(`bms_work`, `bms_supply`, `bms_work_desc`, `bms_work_alias`, `bms_work_ssc`, `bms_work_uom`, `unique_id`,`multiple_bill`) VALUES ('$bms_work' , '$last_id', '$bms_work_desc', '$bms_work_alias', '$bms_work_ssc', '$bms_work_uom', '$random','$bms_mulbillwork')";

                $new_sql1 = mysqli_query($con, $new_query1);

                $last_work = mysqli_insert_id($con); 


                if($bms_mulbillwork =='Yes')
                {
                    $stcntwork = $j+1;
                    $bms_billswork = 'bms_billswork'.$stcntwork;
                    $perwsup = 'perw'.$stcntwork;
                    $cntwork = count($_POST[$bms_billswork]);

                    for ($z=0; $z<$cntwork; $z++) 
                    { 

                        $bmsbillwork = mysqli_real_escape_string($con, $_POST[$bms_billswork][$z]);
                        $perworksup = mysqli_real_escape_string($con, $_POST[$perwsup][$z]);

                        $insemp = mysqli_query($con, "INSERT INTO `prj_bms_billing` (`bmsid`, `type`, `billing_nam`, `billing_per`,`status`) VALUES ('$last_work', '1', '$bmsbillwork', '$perworksup', '1')");
                      
                    }
                }
                else
                {

                    $bmsbillwork = $bms_work."A";

                    $insemp = mysqli_query($con, "INSERT INTO `prj_bms_billing` (`bmsid`, `type`, `billing_nam`, `billing_per`, `status`) VALUES ('$last_work', '1', '$bmsbillwork', '100','1')");

                }


            }
        }

        if($sql) { 
            $msg="Billing Milestone Added Successfully."; 
            echo '<script>location.href="mngtow.php?msg=add"</script>';
        }
    //}
}
?>

<?php 
if(isset($_POST['upbms_sbmt'])) // Update query
{
   //echo "<pre>";print_r($_POST);exit;
    $project_id = $_POST['project_id'];
    $suply_cost = $_POST['supp'];
    $created_on = date('Y-m-d H:i:s');
    $random = $_POST['unq'];
    $id = $_GET['id'];

    $spj = count($_POST['sproject_id']);

    for($n = 0; $n < $spj; $n++){

        $spjd[] = $_POST['sproject_id'][$n];
        //print_r($spjd);
        //exit();
    }
    //print_r($_POST['sid']);exit;
    //print_r($_POST['all_checkdata']);exit;


    $im = implode(",",$spjd);

    $up = "UPDATE `prj_manpower_tow` SET `unique_id`='$random', `project_id`='$project_id', `sproject_id`='$im',suply_cost='$suply_cost',`created_on`='$created_on' WHERE `id`=".$id;
    $upsql = mysqli_query($con , $up);
    //$upsql ='1';
    $unqi = mysqli_query($con,"SELECT unique_id FROM `prj_manpower_tow` WHERE id ='$id' ");
    $new_id = mysqli_fetch_object($unqi);
    $ftchid = $new_id->unique_id;

    if($upsql)
    {
        

       //$delete1 = mysqli_query($con, "DELETE FROM `prj_bms_supply_mstr` WHERE `unique_id` = $ftchid");
       // $delete2 = mysqli_query($con, "DELETE FROM `prj_bms_work_mstr` WHERE `unique_id` = $ftchid");

        $nmt = count($_POST['bms_supply']);
        for ($i=0; $i <$nmt ; $i++) 
        {  
            $chk = $_POST['all_checkdata'][$i]; 
            $bms_supply = mysqli_real_escape_string($con,$_POST['bms_supply'][$i]);
            $bms_supply_id = mysqli_real_escape_string($con,$_POST['bms_supply_id'][$i]);
            $bms_supply_desc = mysqli_real_escape_string($con,$_POST['bms_supply_desc'][$i]);
            $bms_supply_alias = mysqli_real_escape_string($con,$_POST['bms_supply_alias'][$i]);
            $bms_supply_ssc = mysqli_real_escape_string($con,$_POST['bms_supply_ssc'][$i]);
            $bms_supply_uom = mysqli_real_escape_string($con,$_POST['bms_supply_uom'][$i]);
            $sid = mysqli_real_escape_string($con,$_POST['sid'][$i]);
            $bms_mulbill = mysqli_real_escape_string($con,$_POST['bms_mulbill'][$i]);
            $bill_mill_Sid = mysqli_real_escape_string($con,$_POST['bill_mill_Sid'][$i]);
            $bmsbill    =  mysqli_real_escape_string($con,$_POST['bmsbill'][$i]);
            if($sid!="")
            {
                //echo "UPDATE `prj_bms_supply_mstr` SET `bms_supply`='$bms_supply', `bms_supply_desc`='$bms_supply_desc',`bms_supply_alias`='$bms_supply_alias',`bms_supply_ssc`='$bms_supply_ssc',`bms_supply_uom`='$bms_supply_uom', `multiple_bill`='$bms_mulbill',`supply_bill`='$chk' WHERE `id`='$sid'";
                $new_query =  mysqli_query($con , "UPDATE `prj_bms_supply_mstr` SET `bms_supply`='$bms_supply', `bms_supply_desc`='$bms_supply_desc',`bms_supply_alias`='$bms_supply_alias',`bms_supply_ssc`='$bms_supply_ssc',`bms_supply_uom`='$bms_supply_uom', `multiple_bill`='$bms_mulbill',`supply_bill`='$chk' WHERE `id`='$sid'");
                 
                if($bmsbill!="")
                {
                   
                    $count = $i+1;
                    $bill_mill_Sid = 'bill_mill_Sid'.$count;
                    $persup = 'per'.$count;
                    $count_supp = count($_POST[$bill_mill_Sid]); 
                    for ($k=0; $k<$count_supp; $k++) 
                    { 
                        $prj_billmill_id = mysqli_real_escape_string($con, $_POST[$bill_mill_Sid][$k]);
                        $bmsbillsupply = mysqli_real_escape_string($con, $_POST[$bms_billsupply][$k]);
                        $per_sup = mysqli_real_escape_string($con, $_POST[$persup][$k]);
                        
                        mysqli_query($con , "UPDATE `prj_bms_billing` SET `billing_per`='$per_sup' WHERE `id`='$prj_billmill_id'");

                    }  

                }else{
                    $stcntsupp = $i+1;
                    $bms_billsupply = 'bms_billsupply'.$stcntsupp;
                    $persup = 'per'.$stcntsupp;
                    $cntsupp = count($_POST[$bms_billsupply]); // Total employee counts per stage

                    for ($k=0; $k<$cntsupp; $k++) { 
                        $bmsbillsupply = mysqli_real_escape_string($con, $_POST[$bms_billsupply][$k]);
                        $per_sup = mysqli_real_escape_string($con, $_POST[$persup][$k]);

                       $insemp = mysqli_query($con, "INSERT INTO `prj_bms_billing` (`bmsid`, `type`, `billing_nam`, `billing_per`,`status`) VALUES ('$sid', '2', '$bmsbillsupply', '$per_sup','1')");

                    }                  
                }
                
            }else{

                $new_query = "INSERT INTO `prj_bms_supply_mstr`(`bms_supply`, `bms_supply_desc`, `bms_supply_alias`, `bms_supply_ssc`, `bms_supply_uom`, `unique_id`, `multiple_bill`,`supply_bill`) VALUES ('$bms_supply' , '$bms_supply_desc', '$bms_supply_alias', '$bms_supply_ssc', '$bms_supply_uom', '$random', '$bms_mulbill','$chk')";

                $new_sql = mysqli_query($con, $new_query);
                
                $last_supply = mysqli_insert_id($con);
                if($bms_mulbill=='Yes')
                {
                    $stcntsupp = $i+1;
                    $bms_billsupply = 'bms_billsupply'.$stcntsupp;
                    $persup = 'per'.$stcntsupp;
                    $cntsupp = count($_POST[$bms_billsupply]); // Total employee counts per stage

                    for ($k=0; $k<$cntsupp; $k++) { 
                        $bmsbillsupply = mysqli_real_escape_string($con, $_POST[$bms_billsupply][$k]);
                        $per_sup = mysqli_real_escape_string($con, $_POST[$persup][$k]);

                        $insemp = mysqli_query($con, "INSERT INTO `prj_bms_billing` (`bmsid`, `type`, `billing_nam`, `billing_per`,`status`) VALUES ('$last_supply', '2', '$bmsbillsupply', '$per_sup','1')");

                    }
                }
                else
                {
                    $bmsbillsupply = $bms_supply."A";
                    $insemp = mysqli_query($con, "INSERT INTO `prj_bms_billing` (`bmsid`, `type`, `billing_nam`, `billing_per`, `status`) VALUES ('$last_supply', '2', '$bmsbillsupply', '100','1')");
                }

            }
            
        }
        //exit;

        $last_id = mysqli_insert_id($con);
        //echo $last_id;
        $nmt1 = count($_POST['bms_work']);
        for ($j=0; $j <$nmt1 ; $j++) 
        {  
            $bms_work = mysqli_real_escape_string($con,$_POST['bms_work'][$j]);
            $bms_work_id = mysqli_real_escape_string($con,$_POST['bms_work_id'][$j]);
            $bms_work_desc = mysqli_real_escape_string($con,$_POST['bms_work_desc'][$j]);
            $bms_work_alias = mysqli_real_escape_string($con,$_POST['bms_work_alias'][$j]);
            $bms_work_ssc = mysqli_real_escape_string($con,$_POST['bms_work_ssc'][$j]);
            $bms_work_uom = mysqli_real_escape_string($con,$_POST['bms_work_uom'][$j]);
            $wid = mysqli_real_escape_string($con,$_POST['wid'][$j]);
            $bms_mulbillwork = mysqli_real_escape_string($con,$_POST['bms_billwork'][$j]);
            $bmsworkbill    =  mysqli_real_escape_string($con,$_POST['bmsworkbill'][$j]);
            if($wid!="")
            {
                $new_sql1 =  mysqli_query($con , "UPDATE `prj_bms_work_mstr` SET `bms_work`='$bms_work', `bms_work_desc`='$bms_work_desc',`bms_work_alias`='$bms_work_alias',`bms_work_ssc`='$bms_work_ssc',`bms_work_uom`='$bms_work_uom', `multiple_bill`='$bms_mulbillwork'  WHERE `id`='$wid'");

                if($bmsworkbill!="")
                {
                   

                    $cntw = $j+1;
                    $bill_mill_Wid = 'bill_mill_Wid'.$cntw;
                    $perwsup = 'perw'.$cntw;                           
                    $cnt_work = count($_POST[$bill_mill_Wid]); 

                    for ($z=0; $z<$cnt_work; $z++) 
                    { 
                        $prj_billmill_id = mysqli_real_escape_string($con, $_POST[$bill_mill_Wid][$z]);
                        $perwork = mysqli_real_escape_string($con, $_POST[$perwsup][$z]);                                
                       
                        mysqli_query($con , "UPDATE `prj_bms_billing` SET `billing_per`='$perwork' WHERE `id`='$prj_billmill_id'");
                        
                    }

                }else{


                    $stcntwork = $j+1;
                    $bms_billswork = 'bms_billswork'.$stcntwork;
                    $perwsup = 'perw'.$stcntwork;
                    $cntwork = count($_POST[$bms_billswork]); 

                    for ($z=0; $z<$cntwork; $z++) 
                    { 

                        $bmsbillwork = mysqli_real_escape_string($con, $_POST[$bms_billswork][$z]);
                        $perworksup = mysqli_real_escape_string($con, $_POST[$perwsup][$z]);


                        $insemp = mysqli_query($con, "INSERT INTO `prj_bms_billing` (`bmsid`, `type`, `billing_nam`, `billing_per`,`status`) VALUES ('$wid', '1', '$bmsbillwork', '$perworksup', '1')");

                    }


                }

            }else{
                $new_query1 = "INSERT INTO `prj_bms_work_mstr`(`bms_work`, `bms_work_desc`, `bms_work_alias`, `bms_work_ssc`, `bms_work_uom`, `unique_id`, `multiple_bill`) VALUES ('$bms_work' , '$bms_work_desc', '$bms_work_alias', '$bms_work_ssc', '$bms_work_uom', '$random', '$bms_mulbillwork')";

                $new_sql1 = mysqli_query($con, $new_query1);

                $last_work = mysqli_insert_id($con); 
                if($bms_mulbillwork =='Yes')
                {
                    $stcntwork = $j+1;
                    $bms_billswork = 'bms_billswork'.$stcntwork;
                    $perwsup = 'perw'.$stcntwork;
                    $cntwork = count($_POST[$bms_billswork]); 

                    for ($z=0; $z<$cntwork; $z++) 
                    { 

                        $bmsbillwork = mysqli_real_escape_string($con, $_POST[$bms_billswork][$z]);
                        $perworksup = mysqli_real_escape_string($con, $_POST[$perwsup][$z]);

                        $insemp = mysqli_query($con, "INSERT INTO `prj_bms_billing` (`bmsid`, `type`, `billing_nam`, `billing_per`, `status`) VALUES ('$last_work', '1', '$bmsbillwork', '$perworksup','1')");

                    }
                }
                else
                {

                    $bmsbillwork = $bms_work."A";

                    $insemp = mysqli_query($con, "INSERT INTO `prj_bms_billing` (`bmsid`, `type`, `billing_nam`, `billing_per`, `status`) VALUES ('$last_work', '1', '$bmsbillwork', '100','1')");

                }
            }


        }

        if($upsql) { 
            $msg="Billing Milestone Updated Successfully."; 
            echo '<script>location.href="mngtow.php?msg=update"</script>';
           //$history="-2";
        }

        if($new_sql){
            mysqli_query($con,"UPDATE `prj_manpower_tow` SET `first_stage_aprrove`='0', `sec_stage_approve`='0' WHERE `id`=".$id);
        }
        if($new_sql1){

            mysqli_query($con,"UPDATE `prj_manpower_tow` SET `first_stage_aprrove`='0', `sec_stage_approve`='0' WHERE `id`=".$id); 
        }

    } 
}
?>

<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `prj_manpower_tow` where `id`=".$id);
    $row = mysqli_fetch_array($fetch);
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Billing Milestone :"; } else { echo "Add Billing Milestone :" ;} ?> : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        
         <!-- jQuery -->
        <script src="../js/jquery-3.2.1.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>

        <link rel="stylesheet" href="../project/panel/chosen/chosen.css">
        
        <link rel="shortcut icon" href="../images/favicon.png" />

        <!-- SELECTIZE CDNs -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
        <!-- SELECTIZE CDNs -->
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>
        $(document).ready(function() { 
            startclock ();
        })
        </script>
        <style>
            .form-control {
                display: block;
                width: 110% !important;
            } 
        </style>
        <style>
            .notes {
                background-color: lightgrey;
                width: 800px;
                border: 3px solid green;
                padding: 5px;
                margin: 5px;
                font-style: italic;
            }
            .mt-3 {
                margin-top: 1rem!important;
            }
            /*PENDING APPROVALS*/
            .p-0{
               padding: 0 !important;
            }
            .mr-2{  
                margin-right: 8px!important;    
            } 
            .mt-2 {
                margin-top: 18px!important;
            }
            .ps-0 {
                padding-left: 0!important;
            }
            .w-100 {    
                 width: 100%!important;     
            } 
            .mr-1{
                margin-right: 4px!important;
            }
            .px-2 {
                padding-right: 3px!important;
                padding-left: 3px!important;
            }
            .mx-2 { 
                margin-right: 0px!important;    
                margin-left: 6px!important; 
            }
        </style>
        


        <script>
            // Form Validation
            $(document).ready(function(){
                
                $("#bms_sbmt").click(function(){
                    
                    var project_id = $("#project_id").val();
                    var spjct_id = $("#sproject_id").val();
                    var bms_supply = $("#bms_supply").val();
                    var bms_supply_desc = $("#bms_supply_desc").val();
                    var bms_supply_alias = $("#bms_supply_alias").val();
                    var bms_work = $("#bms_work").val();
                    var bms_work_desc = $("#bms_work_desc").val();
                    var bms_work_alias = $("#bms_work_alias").val();
                    var counts = $("#counts").val();
                    var countw = $("#countw").val();
                    var sup_cost = $("input[type = 'radio']:checked").val();

                    var x = $("input[type = 'radio']:checked"); 
                    var checked = $(".chk3:checked").length > 0;          

                    if(project_id ==''){
                        $('#project_id').css("border","2px solid #ec1313");
                        alert("Select Project");
                        $('#project_id').focus();
                        return false;
                    }
                    else if( spjct_id ==''){
                        $('#project_id').css("border","1px solid #D3D3D3");
                        $('#sproject_id').css("border","2px solid #ec1313");
                        alert("Select Sub Project");
                        $('#sproject_id').focus();
                        return false;
                    }
                    else if(x.length == '0')  
                    {  
                        alert("Select supply cost type");
                        $('#supyes').focus();  
                        return false;      
                    } 
                    else if( bms_supply ==''){
                        $('#project_id,#sproject_id').css("border","1px solid #D3D3D3");
                        $('#bms_supply').css("border","2px solid #ec1313");
                        alert("Enter Billing Milestone Supply");
                        $('#bms_supply').focus();
                        return false;
                    }
                    else if( bms_supply_desc ==''){
                        $('#project_id,#sproject_id,#bms_supply').css("border","1px solid #D3D3D3");
                        $('#bms_supply_desc').css("border","2px solid #ec1313");
                        alert("Enter Billing Milestone Description");
                        $('#bms_supply_desc').focus();
                        return false;
                    }
                    else if( bms_supply_alias ==''){
                        $('#project_id,#sproject_id,#bms_supply,#bms_supply_desc').css("border","1px solid #D3D3D3");
                        $('#bms_supply_alias').css("border","2px solid #ec1313");
                        alert("Enter Billing Milestone Alias");
                        $('#bms_supply_alias').focus();
                        return false;
                    }
                    else if( bms_work ==''){
                        $('#project_id,#sproject_id,#bms_supply,#bms_supply_desc,#bms_supply_alias').css("border","1px solid #D3D3D3");
                        $('#bms_work').css("border","2px solid #ec1313");
                        alert("Enter Billing Milestone Work");
                        $('#bms_work').focus();
                        return false;
                    }
                    else if( bms_work_desc ==''){
                      
                        $('#project_id,#sproject_id,#bms_supply,#bms_supply_desc,#bms_supply_alias,#bms_work').css("border","1px solid #D3D3D3");
                        $('#bms_work_desc').css("border","2px solid #ec1313");
                        alert("Enter Billing Milestone Description");
                        $('#bms_work_desc').focus();
                        return false;
                    }
                    else if( bms_work_alias ==''){
                        
                      
                        $('#project_id,#sproject_id,#bms_supply,#bms_supply_desc,#bms_supply_alias,#bms_work,#bms_work_desc').css("border","1px solid #D3D3D3");
                        $('#bms_work_alias').css("border","2px solid #ec1313");
                        alert("Enter Billing Milestone Alias");
                        $('#bms_work_alias').focus();
                        return false;
                    }
                    else if(sup_cost =='No'){

                          $('#bms_mulbill').removeAttr('required');
                   
                    }
                    else if(sup_cost =='No' && counts!=countw){

                          $('#bms_mulbill').removeAttr('required');

                        alert("work should be same with supply");
                    return false;
                    }
                    else if (!checked){
                        alert("Please check at least one checkbox");
                        return false;
                            
                    }
                    
                    else {
                        return true;
                    }

                });
            });

        </script>
        <!-- Append BMS billing Name -->
        <script type="text/javascript">
            /*$(document).ready(function() {
                var max_fields = 5; //Maximum input boxes allowed
                var wrapper = $("#getinnerdiv1"); //Fields wrapper
                var add_button = $("#subaddrem1"); //Add button ID
                var char ='A';
                var x = 1; //initlal text box count
                $(add_button).click(function(e){ 

                    e.preventDefault(); 
              
                    char = String.fromCharCode(char.charCodeAt(0) + 1);
                    x++;

                    $(wrapper).append('<div class="col-lg-12 appe" id="myDIV1" ><div class="col-lg-2"><div class="form-group"><label for="bms_billsupply">BMS billing Name</label><input type="text" class="form-control" name="bms_billsupply1[]" id="bms_billsupply" autocomplete="off" value="BM1S'+char+'" readonly></div></div> <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label><input type="text" name="per1[]" id="per" class="form-control"></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Rate</label><input type="text" name="rate1[]" id="rate" class="form-control"></div></div> <div class="col-lg-1" style="margin-top: 10px;"><button class="btn btn-danger btn-xs" id="rmv_empe">X</button></div>'); 
                 
                });            

                $(wrapper).on("click","#rmv_empe", function(e){
                    alert();
                    e.preventDefault();
                     $(this).parent().parent('.appe').remove();
                     char = String.fromCharCode(char.charCodeAt(0)-1);
                      x--;            
                });
            });*/
        </script>
        <!-- End of Append BMS billing Name -->

        <!----for edit part ----->
        <?php 
        if(isset($_GET['id'])) // Fetch query w.r.t `id` 
        {   
            ?>
            <script>
                $(document).ready(function() {
                    var max_fields      = 1000; //Maximum input boxes allowed
                    var wrapper         = $(".bms_supply"); //Fields wrapper
                    var add_button      = $(".addv"); //Add button ID
                    var x = $("#conts").val();
                    var y = parseInt($("#conts").val())+parseInt(1); //initlal text box count
                   
                
                    $(add_button).click(function(e){ //on add input button click
                        e.preventDefault();
                        if(x < max_fields){ //max input box allowed
                            x++;
                            //text box increment
                            
                            $(wrapper).append('<div class="col-lg-12 appendv" id="supp'+x+'" data-id="'+y+'"><div class="col-lg-2 p-0"><input type="checkbox" id="chk'+y+'" name="chk[]" value="0" class="chk3"><input type="hidden" name="all_checkdata[]" value="0" id="hidden_chk'+y+'"><div class="form-group" style="float: right;"><input type="text" class="form-control  px-2 mr-1" name="bms_supply[]" id="bms_supply" placeholder="Enter BMS Name" autocomplete="off" value="BM'+x+'S" required readonly></div></div><div class="col-lg-2"><div class="form-group"><textarea name="bms_supply_desc[]" id="bms_supply_desc" class="form-control mx-2" placeholder="Enter Description" autocomplete="off" required></textarea></div></div><div class="col-lg-2"><div class="form-group"><input type="text" class="form-control" name="bms_supply_alias[]" id="bms_supply_alias" placeholder="Enter Alias" autocomplete="off" required></div></div><div class="col-lg-1"><div class="form-group"><input type="number" class="form-control" name="bms_supply_ssc[]" id="bms_supply_ssc" placeholder="Enter HSN Code" autocomplete="off" required ></div></div><div class="col-lg-1"><div class="form-group"><input type="text" class="form-control" name="bms_supply_uom[]" id="bms_supply_uom" placeholder="Enter UOM" autocomplete="off" required></div></div><div class="col-lg-2"><select class="form-control"  data-id="'+y+'" name="bms_mulbill[]" id="bms_mulbill'+x+'" required onchange="bms_mulbill_supply('+x+', this.value, event);" ><option value="">Select</option><option value="Yes">yes</option><option value="No">No</option> </select></div><button id="remove_fieldv" style="margin-left:10px;" class="btn btn-danger btn-xs remove_fieldv">X</button><div id="getinnerdiv'+x+'" data-id="'+y+'" ><div class="col-lg-12" id="myDIV'+y+'" hidden><div class="col-lg-2"><div class="form-group"><label for="bms_billsupply">BMS billing Name</label><input type="text" class="form-control" name="bms_billsupply'+x+'[]" id="bms_billsupply" autocomplete="off" value="BM'+x+'SA" readonly></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label><input type="text" pattern="[0-9]+(\.[0-9]+)?" name="per'+x+'[]" id="per'+x+'" required onkeyup="calculateSum('+x+')" class="form-control  gep'+x+' "></div></div>  <div class="col-lg-1" style="margin-top: 8px;"><div class="form-group"><br><button id="subaddrem'+x+'" data-id="'+y+'" class="btn btn-primary btn-xs subaddv">+</button></div><br></div></div></div></div>');

                            /* Append of BMS billing Name */
                            var dataId = $("#getinnerdiv"+x).attr("data-id");
                            var char ='A';
                            var h = 1;
                            var a = 1;
                            //    $("#subaddrem"+dataId).click(function(e){              
                            //     e.preventDefault();             
                            //    char = String.fromCharCode(char.charCodeAt(0) + 1);

                            //      h++;

                            //    var gid = $(this).attr("data-id");  

                            //    var wra  = $('#getinnerdiv'+gid); 

                            //  $(wra).append('<div class="col-lg-12 appe" id="myDIV'+gid+'" ><div class="col-lg-2"><div class="form-group"><label for="bms_billsupply">BMS billing Name</label><input type="text" class="form-control" name="bms_billsupply'+x+'[]" id="bms_billsupply" autocomplete="off" value="BM'+gid+'S'+char+'" readonly></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label><input type="text" name="per'+x+'[]" id="per" class="form-control"></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Rate</label><input type="text" name="rate'+x+'[]" id="rate" class="form-control"></div></div> <div class="col-lg-1" style="margin-top: 10px;"><button class="btn btn-danger btn-xs" id="rmv_sup">X</button></div>');              

                            //  $(wra).on("click","#rmv_sup", function(e){
                            //     e.preventDefault();

                            //     $(this).parent().parent('.appe').remove();
                            //     char = String.fromCharCode(char.charCodeAt(0)-1);
                             
                            //   y--;
                           
                            // });

                            //});
                            // Update value of corresponding hidden input field when checkbox is checked or unchecked
                        
                            $("#chk" + y).change(function() {
                                var checkboxId = $(this).attr('id'); // Get the ID of the checkbox that triggered the event
                                var hiddenChkId = checkboxId.replace('chk', 'hidden_chk'); // Generate the ID of the corresponding hidden input field
                                if ($(this).is(":checked")) {
                                    $("#" + hiddenChkId).val("1");
                                    //$("#" + hiddenChkId).val(); // Alert the value of the hidden input field
                                } else {
                                    $("#" + hiddenChkId).val("0");
                                    //$("#" + hiddenChkId).val(); // Alert the value of the hidden input field
                                }
                            });

                        }


                        else{
                            alert('Maximum '+max_fields+' groups are allowed.');
                        }
                        $("#counts").val(x);


                        /*$("#bms_mulbill"+x).change(function() { 

                            var get_bms = $(this).val();
                            var dataId = $(this).attr('data-id');  

                            if(get_bms == "Yes") 
                            {
                                $("#getinnerdiv"+dataId).html('<div class="col-lg-12 appe" id="myDIV'+dataId+'" data-char="'+char+'"><div class="col-lg-2"><div class="form-group"><label for="bms_billsupply">BMS billing Name</label><input type="text" class="form-control" name="bms_billsupply'+dataId+'[]" id="bms_billsupply" autocomplete="off" value="BM'+dataId+'S'+char+'" readonly></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label><input type="text" name="per'+dataId+'[]" id="per" class="form-control"></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Rate</label><input type="text" name="rate'+dataId+'[]" id="rate" class="form-control"></div></div> <div class="col-lg-1" style="margin-top: 10px;"><button id="subaddrem1" data-id="" class="btn btn-primary btn-xs subaddv" onclick="show_supply_indiv('+dataId+',event)">+</button></div>');

                            } 
                            else if(get_bms == "No")  
                            {

                                $("#getinnerdiv"+dataId).html('<div class="col-lg-12 appe" id="myDIV1" ><div class="col-lg-2"><div class="form-group"><label for="bms_billsupply">BMS billing Name</label><input type="text" class="form-control" name="bms_billsupply'+dataId+'[]" id="bms_billsupply" autocomplete="off" value="BM'+dataId+'SA" readonly></div></div> <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label><input type="text" name="per'+dataId+'[]" id="per" class="form-control" value="100"></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Rate</label><input type="text" name="rate'+dataId+'[]" id="rate" class="form-control"></div></div>');
                            }
                            else
                            {
                                $("#getinnerdiv"+dataId).html('');
                            }

                        });*/

                        y++; 

                    });


                
               
                    $(wrapper).on("click","#remove_fieldv", function(e){ //user click on remove text
                        e.preventDefault(); 
                        $(this).parent('.appendv').remove(); x--;
                        $("#counts").val(x);
                    });
                });
                
            </script>
            <?php
        }else{
            ?>
            <!----for add part ----->
            <script>
                $(document).ready(function() {
                    var max_fields      = 1000; //Maximum input boxes allowed
                    var wrapper         = $(".bms_supply"); //Fields wrapper
                    var add_button      = $(".addv"); //Add button ID
                   
                    var x = 1;
                    var y =2;
               
                
                    $(add_button).click(function(e){ //on add input button click
                        e.preventDefault();
                        if(x < max_fields){ //max input box allowed
                            x++;
                            //text box increment
                            
                            $(wrapper).append('<div class="col-lg-12 appendv" id="supp'+x+'" data-id="'+y+'"><div class="col-lg-2 p-0"><input type="checkbox" id="chk'+y+'" name="chk[]" value="0" class="chk3"><input type="hidden" name="all_checkdata[]" value="0" id="hidden_chk'+y+'"><div class="form-group" style="float: right;"><input type="text" class="form-control  px-2 mr-1" name="bms_supply[]" id="bms_supply" placeholder="Enter BMS Name" autocomplete="off" value="BM'+x+'S" required readonly></div></div><div class="col-lg-2"><div class="form-group"><textarea name="bms_supply_desc[]" id="bms_supply_desc" class="form-control mx-2" placeholder="Enter Description" autocomplete="off" required></textarea></div></div><div class="col-lg-2"><div class="form-group"><input type="text" class="form-control" name="bms_supply_alias[]" id="bms_supply_alias" placeholder="Enter Alias" autocomplete="off" required></div></div><div class="col-lg-1"><div class="form-group"><input type="number" class="form-control" name="bms_supply_ssc[]" id="bms_supply_ssc" placeholder="Enter HSN Code" autocomplete="off" required ></div></div><div class="col-lg-1"><div class="form-group"><input type="text" class="form-control" name="bms_supply_uom[]" id="bms_supply_uom" placeholder="Enter UOM" autocomplete="off" required></div></div><div class="col-lg-2"><select class="form-control"  data-id="'+y+'" name="bms_mulbill[]" id="bms_mulbill'+x+'" required onchange="bms_mulbill_supply('+x+', this.value, event);" ><option value="">Select</option><option value="Yes">yes</option><option value="No">No</option> </select></div><button id="remove_fieldv" style="margin-left:10px;" class="btn btn-danger btn-xs remove_fieldv">X</button><div id="getinnerdiv'+x+'" data-id="'+y+'" ><div class="col-lg-12" id="myDIV'+y+'" hidden><div class="col-lg-2"><div class="form-group"><label for="bms_billsupply">BMS billing Name</label><input type="text" class="form-control" name="bms_billsupply'+x+'[]" id="bms_billsupply" autocomplete="off" value="BM'+x+'SA" readonly></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label><input type="text" pattern="[0-9]+(\.[0-9]+)?" name="per'+x+'[]" id="per'+x+'" required onkeyup="calculateSum('+x+')" class="form-control  gep'+x+' "></div></div>  <div class="col-lg-1" style="margin-top: 8px;"><div class="form-group"><br><button id="subaddrem'+x+'" data-id="'+y+'" class="btn btn-primary btn-xs subaddv">+</button></div><br></div></div></div></div>');

                            /* Append of BMS billing Name */
                         

                            var dataId = $("#getinnerdiv"+x).attr("data-id");
                            var char ='A';
                            var h = 1;
                            var a = 1;
                            //    $("#subaddrem"+dataId).click(function(e){              
                            //     e.preventDefault();             
                            //    char = String.fromCharCode(char.charCodeAt(0) + 1);

                            //      h++;

                            //    var gid = $(this).attr("data-id");  

                            //    var wra  = $('#getinnerdiv'+gid); 

                            //  $(wra).append('<div class="col-lg-12 appe" id="myDIV'+gid+'" ><div class="col-lg-2"><div class="form-group"><label for="bms_billsupply">BMS billing Name</label><input type="text" class="form-control" name="bms_billsupply'+x+'[]" id="bms_billsupply" autocomplete="off" value="BM'+gid+'S'+char+'" readonly></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label><input type="text" name="per'+x+'[]" id="per" class="form-control"></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Rate</label><input type="text" name="rate'+x+'[]" id="rate" class="form-control"></div></div> <div class="col-lg-1" style="margin-top: 10px;"><button class="btn btn-danger btn-xs" id="rmv_sup">X</button></div>');              

                            //  $(wra).on("click","#rmv_sup", function(e){
                            //     e.preventDefault();

                            //     $(this).parent().parent('.appe').remove();
                            //     char = String.fromCharCode(char.charCodeAt(0)-1);
                             
                            //   y--;
                           
                            // });

                            //});

                            // Update value of corresponding hidden input field when checkbox is checked or unchecked
                        
                            $("#chk" + y).change(function() {
                                var checkboxId = $(this).attr('id'); // Get the ID of the checkbox that triggered the event
                                var hiddenChkId = checkboxId.replace('chk', 'hidden_chk'); // Generate the ID of the corresponding hidden input field
                                if ($(this).is(":checked")) {
                                    $("#" + hiddenChkId).val("1");
                                    //$("#" + hiddenChkId).val(); // Alert the value of the hidden input field
                                } else {
                                    $("#" + hiddenChkId).val("0");
                                    //$("#" + hiddenChkId).val(); // Alert the value of the hidden input field
                                }
                            });

                        }


                        else{
                            alert('Maximum '+max_fields+' groups are allowed.');
                        }
                        $("#counts").val(x);


                        /*$("#bms_mulbill"+x).change(function() { 

                          var get_bms = $(this).val();
                           var dataId = $(this).attr('data-id');  

                            if(get_bms == "Yes") 
                            {
                                $("#getinnerdiv"+dataId).html('<div class="col-lg-12 appe" id="myDIV'+dataId+'" data-char="'+char+'"><div class="col-lg-2"><div class="form-group"><label for="bms_billsupply">BMS billing Name</label><input type="text" class="form-control" name="bms_billsupply'+dataId+'[]" id="bms_billsupply" autocomplete="off" value="BM'+dataId+'S'+char+'" readonly></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label><input type="text" name="per'+dataId+'[]" id="per" class="form-control"></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Rate</label><input type="text" name="rate'+dataId+'[]" id="rate" class="form-control"></div></div> <div class="col-lg-1" style="margin-top: 10px;"><button id="subaddrem1" data-id="" class="btn btn-primary btn-xs subaddv" onclick="show_supply_indiv('+dataId+',event)">+</button></div>');

                            } 
                            else if(get_bms == "No")  
                            {

                                $("#getinnerdiv"+dataId).html('<div class="col-lg-12 appe" id="myDIV1" ><div class="col-lg-2"><div class="form-group"><label for="bms_billsupply">BMS billing Name</label><input type="text" class="form-control" name="bms_billsupply'+dataId+'[]" id="bms_billsupply" autocomplete="off" value="BM'+dataId+'SA" readonly></div></div> <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label><input type="text" name="per'+dataId+'[]" id="per" class="form-control" value="100"></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Rate</label><input type="text" name="rate'+dataId+'[]" id="rate" class="form-control"></div></div>');
                            }
                            else
                            {
                                $("#getinnerdiv"+dataId).html('');
                            }

                        });*/

                        y++; 

                    });
                    $(wrapper).on("click","#remove_fieldv", function(e){ //user click on remove text
                        e.preventDefault(); 
                        $(this).parent('.appendv').remove(); x--;
                        $("#counts").val(x);
                    });
                });
            
            </script>
            <script>
                $(document).ready(function(){
                    $("#chk1").change(function() {
                        var checkboxId = $(this).attr('id'); // Get the ID of the checkbox that triggered the event
                        var hiddenChkId = checkboxId.replace('chk', 'hidden_chk'); // Generate the ID of the corresponding hidden input field
                        if ($(this).is(":checked")) {
                            $("#" + hiddenChkId).val("1");
                            //$("#" + hiddenChkId).val(); // Alert the value of the hidden input field
                        } else {
                            $("#" + hiddenChkId).val("0");
                            //$("#" + hiddenChkId).val(); // Alert the value of the hidden input field
                        }
                    });
                });
            </script>
            <?php
        }
        ?>
         <script type="text/javascript">
            /*$(document).ready(function() {
                      var max_fields = 5; //Maximum input boxes allowed
                      var wrapper = $("#getinnerdivwork1"); //Fields wrapper
                      var add_button = $("#subaddwork1"); //Add button ID
                      var char ='A';
                      var x = 1; //initlal text box count
                     $(add_button).click(function(e){  
                        e.preventDefault();                 
                        char = String.fromCharCode(char.charCodeAt(0) + 1);
                         x++;

                     $(wrapper).append('<div class="col-lg-12 apppe" id="myDIVwork1" ><div class="col-lg-2"><div class="form-group"><label for="bms_billswork">BMS billing Name</label><input type="text" class="form-control" name="bms_billswork1[]" id="bms_billswork" autocomplete="off" value="BM1W'+char+'" readonly></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label><input type="text" class="form-control" name="perw1[]" id="perw"  autocomplete="off" value="" ></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Rate</label><input type="text" name="ratew1[]" id="ratew" class="form-control"></div></div> <div class="col-lg-1" style="margin-top: 10px;"><button class="btn btn-danger btn-xs" id="rmv_billwork">X</button></div>');

                     });            

                     $(wrapper).on("click","#rmv_billwork", function(e){
                        e.preventDefault();
                     $(this).parent().parent('.apppe').remove();
                     char = String.fromCharCode(char.charCodeAt(0)-1);
                      x--;            
                });
             });*/
        </script>
        <script>
            $(document).ready(function() {
            var max_fields      = 1000; //Maximum input boxes allowed
            var wrapper         = $(".bms_work"); //Fields wrapper
            var add_button      = $(".addp"); //Add button ID
           
          <?php if(isset($_GET['id'])) // Fetch query w.r.t `id` 
             {
            ?>
            var x = $("#contw").val(); //initlal text box count
            var y = parseInt($("#contw").val())+parseInt(1); 
            <?php
            }else{
           ?>
            var x = 1;
            var y =2;
           <?php  
            }
           ?> //initlal text box count
            $(add_button).click(function(e){ //on add input button click
                e.preventDefault();
                if(x < max_fields){ //max input box allowed
                    x++; //text box increment
                    
                   $(wrapper).append('<div class="col-lg-12 appendp"><div class="col-lg-2"><div class="form-group"> <input type="text" class="form-control" name="bms_work[]" id="bms_work" placeholder="Enter BMS Name" autocomplete="off" value="BM'+x+'W" required readonly></div></div><div class="col-lg-2"><div class="form-group"><textarea name="bms_work_desc[]" id="bms_work_desc" class="form-control" placeholder="Enter Description" autocomplete="off" required></textarea></div></div><div class="col-lg-2"><div class="form-group"><input type="text" class="form-control" name="bms_work_alias[]" id="bms_work_alias" placeholder="Enter Alias" autocomplete="off" required></div></div><div class="col-lg-2"><div class="form-group"><input type="Number" class="form-control" name="bms_work_ssc[]" id="bms_work_ssc" placeholder="Enter SAC Code" autocomplete="off" required></div></div><div class="col-lg-1"><div class="form-group"><input type="text" class="form-control" name="bms_work_uom[]" id="bms_work_uom" placeholder="Enter UOM" autocomplete="off" required></div></div><div class="col-lg-2"><select class="form-control"  data-id="'+y+'" name="bms_billwork[]" id="bms_billwork'+x+'" required onchange="bms_mulbill_work('+x+', this.value, event);" ><option value="">Select</option><option value="Yes">yes</option><option value="No">No</option> </select></div><button id="remove_fieldp" style="margin-left:10px;" class="btn btn-danger btn-xs remove_fieldp">X</button><div id="getinnerdivwork'+x+'" data-id="'+y+'" ><div class="col-lg-12" id="myDIVwork'+y+'" hidden><div class="col-lg-2"><div class="form-group"><label for="bms_billsupply">BMS billing Name</label><input type="text" class="form-control" name="bms_billswork'+x+'[]" id="bms_billwork" autocomplete="off" value="BM'+x+'WA" readonly></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label>  <input type="text" pattern="[0-9]+(\.[0-9]+)?" required onkeyup="calculateSumw('+x+')" class="form-control gepw'+x+'" name="perw'+x+'[]" id="perw"  autocomplete="off" value="" ></div></div> <div class="col-lg-1" style="margin-top: 8px;"><div class="form-group"><br><button id="subaddwork'+x+'" data-id="'+y+'" class="btn btn-primary btn-xs subaddw">+</button></div><br></div></div></div></div>');


                          /* Append of BMS billing Name */

                      var dataId = $("#getinnerdivwork"+x).attr("data-id");
                       var char ='A';
                       var h = 1;
                       var a = 1;
                       $("#subaddwork"+dataId).click(function(e){              
                        e.preventDefault();             
                        char = String.fromCharCode(char.charCodeAt(0) + 1);

                         h++;

                       var gid = $(this).attr("data-id");  

                       var wra  = $('#getinnerdivwork'+gid); 


                    //  $(wra).append('<div class="col-lg-12 appew" id="myDIVwork'+gid+'" ><div class="col-lg-2"><div class="form-group"><label for="bms_billsupply">BMS billing Name</label><input type="text" class="form-control" name="bms_billwork'+x+'[]" id="bms_billwork" autocomplete="off" value="BM'+gid+'W'+char+'" readonly></div></div><div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label><input type="text" class="form-control" name="perw'+x+'[]" id="perw"  autocomplete="off" value="" ></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Rate</label><input type="text" name="ratew'+x+'[]" id="ratew" class="form-control"></div></div>  <div class="col-lg-1" style="margin-top: 10px;"><button class="btn btn-danger btn-xs" id="rmv_empw">X</button></div>');              

                    //  $(wra).on("click","#rmv_empw", function(){
                    //  $(this).parent().parent('.appew').remove();
                    //   char = String.fromCharCode(char.charCodeAt(0)-1);
                    //   h--;
                
                   
                    // });

                });
                  
                }else{
                    alert('Maximum '+max_fields+' groups are allowed.');
                }
                 $("#countw").val(x);


            
            //  $("#bms_billwork"+x).change(function() { 

            //        var get_bms = $(this).val();
            //        var dataId = $(this).attr('data-id');  

            //        if(get_bms == "Yes") {

            //      $("#getinnerdivwork"+dataId).show();
            //         $("#myDIVwork"+dataId).show();

            //         } else {

            //        $("#getinnerdivwork"+dataId).hide();
            //       }
          
            // });


          y++; 
         

          
            });
           
            $(wrapper).on("click","#remove_fieldp", function(e){ //user click on remove text
                e.preventDefault(); 
                $(this).parent('.appendp').remove(); x--;
                 $("#countw").val(x);
            });
        });
            
        </script>

        <script>
            $(document).ready(function () {
                $('#project_id').selectize({
                    sortField: 'text'
                });
            });
        </script>

        <script>
            $(document).ready(function() {
              $("#project_id").change(function() { 
                var p_id = $(this).val();
                if(p_id != "") {
                  $.ajax({
                    url:"get_sub_project.php",
                    data:{prid:p_id},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#spnm").html(resp);
                    }
                  });
                } else {
                  $("#spnm").html("<option value=''>------- Select --------</option>");
                }
              });
            

        // $("#bms_mulbill").change(function() { 
        //     var get_bms = $(this).val();

        //     if(get_bms == "Yes") 
        //     {

        //         $('#getinnerdiv1').html('<div class="col-lg-12 appe" id="myDIV1" data-char="A"><div class="col-lg-2"><div class="form-group"><label for="bms_billsupply">BMS billing Name</label><input type="text" class="form-control" name="bms_billsupply1[]" id="bms_billsupply" autocomplete="off" value="BM1SA" readonly></div></div> <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label><input type="text" name="per1[]" id="per" class="form-control"></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Rate</label><input type="text" name="rate1[]" id="rate" class="form-control"></div></div> <div class="col-lg-1" style="margin-top: 10px;"><button id="subaddrem1" data-id="" class="btn btn-primary btn-xs subaddv" onclick="show_supply_indiv(1,event)">+</button></div>');

        //     } 
        //     else if(get_bms == "No") 
        //     {
        //         // $("#myDIV1").hide();
        //         $('#getinnerdiv1').html('<div class="col-lg-12 appe" id="myDIV1" ><div class="col-lg-2"><div class="form-group"><label for="bms_billsupply">BMS billing Name</label><input type="text" class="form-control" name="bms_billsupply1[]" id="bms_billsupply" autocomplete="off" value="BM1SA" readonly></div></div> <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label><input type="text" name="per1[]" id="per" class="form-control" value="100"></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Rate</label><input type="text" name="rate1[]" id="rate" class="form-control"></div></div>');
        //     }
        //     else
        //     {
        //         $('#getinnerdiv1').html('');
        //     }

        // });


        // $("#bms_billwork").change(function() { 
        //   var get_bms = $(this).val();

        //   if(get_bms == "Yes") {

        //     $("#myDIVwork1").show();

        //     } else {

        //    $("#myDIVwork1").hide();
        //   }

        // });



        });
            
        function bms_mulbill_supply(i, get_bms, e)
        {
            e.preventDefault();
            if(get_bms == "Yes") 
            {

                $('#getinnerdiv'+i).html('<div class="col-lg-12 appe" id="myDIV'+i+'" data-char="A"><div class="col-lg-2"><div class="form-group"><label for="bms_billsupply">BMS billing Name</label><input type="text" class="form-control" name="bms_billsupply'+i+'[]" id="bms_billsupply" autocomplete="off" value="BM'+i+'SA" readonly></div></div> <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label><input type="text" pattern="[0-9]+(\.[0-9]+)?" name="per'+i+'[]"  id="per'+i+'" required  onkeyup="calculateSum('+i+')" class="form-control gep'+i+' "></div></div> <div class="col-lg-1" style="margin-top: 10px;"><button id="subaddrem'+i+'" data-id="" class="btn btn-primary btn-xs subaddv" onclick="show_supply_indiv('+i+',event)">+</button></div>');

            } 
            else if(get_bms == "No") 
            {
                // $("#myDIV1").hide();
                $('#getinnerdiv'+i).html('<div class="col-lg-12 appe" id="myDIV'+i+'" ><div class="col-lg-2"><div class="form-group"><label for="bms_billsupply">BMS billing Name</label><input type="text" class="form-control" name="bms_billsupply'+i+'[]" id="bms_billsupply" autocomplete="off" value="BM'+i+'SA" readonly></div></div> <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label><input type="text" pattern="[0-9]+(\.[0-9]+)?" name="per'+i+'[]" id="per" class="form-control" value="100" readonly></div></div>');
            }
            else
            {
                $('#getinnerdiv'+i).html('');
            }
        }


        var charS ='A';
        function show_supply_indiv(in_i,e)
        {
            e.preventDefault();
            let last_char = $('#getinnerdiv'+in_i+' .appe:last').attr('data-char');

            charS = String.fromCharCode(last_char.charCodeAt(0) + 1);

            $('#getinnerdiv'+in_i).append('<div class="col-lg-12 appe" id="myDIV'+in_i+'" data-char="'+charS+'"><div class="col-lg-2"><div class="form-group"><label for="bms_billsupply">BMS billing Name</label><input type="text" class="form-control" name="bms_billsupply'+in_i+'[]" id="bms_billsupply" autocomplete="off" value="BM'+in_i+'S'+charS+'" readonly></div></div> <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label><input type="text" name="per'+in_i+'[]" id="per'+in_i+'" required onkeyup="calculateSum('+in_i+')" pattern="[0-9]+(\.[0-9]+)?" class="form-control gep'+in_i+'"></div></div> <div class="col-lg-1" style="margin-top: 10px;"><button class="btn btn-danger btn-xs" id="rmv_empe" >X</button></div>');

            $(document).on("click","#rmv_empe", function(e){
                e.preventDefault();
                $(this).parent().parent('.appe').remove();            
            });
        } 

        var charW = 'A';
        function bms_mulbill_work(i, get_bmw, e)
        {
            e.preventDefault();
            // alert(get_bms);
            if(get_bmw == "Yes") 
            {
                $('#getinnerdivwork'+i).html('<div class="col-lg-12 appew" id="myDIVwork'+i+'" data-char="A"><div class="col-lg-2"><div class="form-group"><label for="bms_billswork">BMS billing Name</label><input type="text" class="form-control" name="bms_billswork'+i+'[]" id="bms_billswork" autocomplete="off" value="BM'+i+'WA" readonly></div></div>  <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label><input type="text" pattern="[0-9]+(\.[0-9]+)?" required class="form-control  gepw'+i+'" name="perw'+i+'[]" id="perw"  onkeyup="calculateSumw('+i+')"  autocomplete="off" value="" ></div></div>  <div class="col-lg-1" style="margin-top: 10px;"><button id="subaddrem'+i+'"  data-id="" class="btn btn-primary btn-xs subaddv" onclick="show_work_indiv('+i+',event)">+</button></div>');
            } 
            else if(get_bmw == "No") 
            {
                $('#getinnerdivwork'+i).html('<div class="col-lg-12 appew" id="myDIVwork'+i+'" ><div class="col-lg-2"><div class="form-group"><label for="bms_billswork">BMS billing Name</label><input type="text" class="form-control" name="bms_billswork'+i+'[]" id="bms_billswork" autocomplete="off" value="BM'+i+'WA" readonly></div></div> <div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label><input type="text" name="perw'+i+'[]" id="perw" pattern="[0-9]+(\.[0-9]+)?" class="form-control" value="100" readonly></div></div> ');
            }
            else
            {
                $('#getinnerdivwork'+i).html('');
            }
        }

        function show_work_indiv(inw_i,e)
        {
            e.preventDefault();
            let last_char = $('#getinnerdivwork'+inw_i+' .appew:last').attr('data-char');

            charW = String.fromCharCode(last_char.charCodeAt(0) + 1);

            $('#getinnerdivwork'+inw_i).append('<div class="col-lg-12 appew" id="myDIVwork'+inw_i+'" data-char="'+charW+'"><div class="col-lg-2"><div class="form-group"><label for="bms_billsupply">BMS billing Name</label><input type="text" class="form-control" name="bms_billswork'+inw_i+'[]" id="bms_billswork" autocomplete="off" value="BM'+inw_i+'W'+charW+'" readonly></div></div><div class="col-lg-2"><div class="form-group"><label for="bms_desc">Percentage</label><input type="text" pattern="[0-9]+(\.[0-9]+)?" name="perw'+inw_i+'[]" id="perw" required  autocomplete="off" value="" onkeyup="calculateSumw('+inw_i+')" class="form-control gepw'+inw_i+'" ></div></div>  <div class="col-lg-1" style="margin-top: 10px;"><button class="btn btn-danger btn-xs" id="rmv_empw">X</button></div>');  

            $(document).on("click","#rmv_empw", function(e){
                e.preventDefault();
                $(this).parent().parent('.appew').remove();            
            });
        } 

        function calculateSum(get_id) {



          var textfields = $(".gep"+get_id);
          var sum = 0;
          textfields.each(function() {
            var value = $(this).val();
            if ($.isNumeric(value)) {
             value = parseFloat(value);
             sum += value;
             }
           });
         
         if (sum > 100) {

            alert("Percentage should not be greater than 100");
            $(".gep"+get_id).val("");
       
        }  
      } 


      function calculateSumw(get_id) {

          var textfields = $(".gepw"+get_id);
          var sum = 0;

          textfields.each(function() {
            var value = $(this).val();
            if ($.isNumeric(value)) {
             value = parseFloat(value);
             sum += value;
             }
           });
         
         if (sum > 100) {

            alert("Percentage should not be greater than 100");
            $(".gepw"+get_id).val("");
       
        }  
      }  

      
        </script>


            </head>
            <body>

                <div id="wrapper">

                    <!-- Navigation -->
                    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
                       
                       <?php require_once('../header.php'); // include Header Portion ?>
                       
                       <?php require_once('../menu.php'); // include Menu Portion ?>
                      
                    </nav>

                    <div id="page-wrapper">
                         <div class="row">
                            <div class="col-lg-12">
                            <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Billing Milestone :"; } else { echo "Add Billing Milestone :" ;} ?></h4>
                            </div>
                            <!-- /.col-lg-12 -->
                        </div>
                       
                        <!-- /.row -->
                        <div class="row">
                        <!-- Body Starts Here -->  
                        <span style="float:right;">
                            <button onClick='javascript:location.href="mngtow.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                        </span>  
                        <div class="notes"><h6>If Supply Cost 'No', In this case work bms must be same with supply bms. </h6></div>         
                        <?php if(isset($msg)) { echo "<b style=color:#33D15B;>".$msg."</b>"; } ?>
                        <?php if(isset($msgs)) { echo "<b style=color:#FF0000;>".$msgs."</b>"; } ?>
                            <form name="form" method="post" class="forms-sample">
                        <fieldset style="margin-top: 20px;">
                            <legend><h5><b>&nbsp;</b></h5></legend>
                            <div class="col-lg-12">
                                <div class="col-lg-3">
                                <?php
                                    $sels = "SELECT * from prj_project WHERE status= '1'";
                                    $ress = mysqli_query($con,$sels);
                                ?>              
                                    <div class="form-group">
                                        <label for="project_name">Project Name</label>
                                        <select name="project_id" id="project_id" class="form-control" <?php if(isset($_GET['id'])){echo 'readonly';} ?>>
                                            <?php
                                                if(isset($_GET['id'])) { // Only for Update Purpose
                                                $idp = $_GET['id'];
                                                $unitprj=mysqli_query($con,"SELECT x.*,y.`pname` FROM `prj_manpower_tow` x, `prj_project` y WHERE x.`id` = $idp AND x.`project_id` = y.`id` AND x.`status`='1'");
                                                $getunitprj = mysqli_fetch_object($unitprj);
                                                
                                                $get_suplycost = $getunitprj->suply_cost;

                                                echo '<option value="'. $getunitprj->project_id . '">' . $getunitprj->pname .'</option>'; ?>
                                            <?php } ?>
                                            <?php if(!isset($_GET['id'])){ ?>
                                                <option value="">Select Project Name</option>
                                            <?php while ($rows = mysqli_fetch_array($ress)) { ?>
                                                <?php echo "<option value='" . $rows['id'] ."'>" . $rows['pname']."</option>";
                                            } ?>
                                        <?php } ?>
                                        </select>

                                        <?php
                                            if(isset($_GET['id'])) { ?>
                                                <input type="hidden" name="unq" id="unq" value="<?php echo $getunitprj->unique_id;?>">
                                        <?php } ?>

                                    </div>
                                </div>

                                <div class="col-lg-3" id="spnm">
                                    <?php 
                                        if(isset($_GET['id'])) {
                                        $idnew = $_GET['id'];
                                        $subqry = mysqli_query($con,"SELECT y.`project_id`, y.`sproject_id` FROM `prj_manpower_tow` y WHERE y.`id` = '$idnew'");
                                        
                                        $ftchsb = mysqli_fetch_object($subqry);

                                    ?>
                                        <label for="spjct">Sub Project Name</label>
                                        <select name="sproject_id[]"  id="sproject_id" data-placeholder="Choose a Sub Project..." <?php if(isset($ftchsb->sproject_id)){ ?>  class="form-control" <?php } else{?> class="chosen-select form-control" multiple <?php }?> >
                                            <?php
                                            if(isset($ftchsb->sproject_id)){
                                                $spj = $ftchsb->sproject_id;
                                                $exsp = explode(',',$spj);
                                                $cn  = count($exsp);

                                                for($nt = 0; $nt < $cn; $nt++){
                                                    $spq = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '$exsp[$nt]' ");
                                                    $ftsq = mysqli_fetch_object($spq);
                                                    echo "<option  value='".$ftsq->id."' selected>".$ftsq->spname."</option>";
                                                }
                                            }

                                                if($ftchsb->sproject_id != ''){
                                                    $spp = $ftchsb->sproject_id;
                                                
                                                    $sql = "SELECT * FROM `prj_subproject` WHERE `pid` = $ftchsb->project_id AND !FIND_IN_SET('$spp') ";
                                                    
                                                    $res = mysqli_query($con, $sql);

                                                    while($row = mysqli_fetch_object($res)) {
                                                        echo "<option value='".$row->id."'>".$row->spname."</option>";
                                                    }
                                                }else{
                                                    $sql = "SELECT * FROM `prj_subproject` WHERE `pid` = $ftchsb->project_id ";
                                                    
                                                    $res = mysqli_query($con, $sql);

                                                    while($row = mysqli_fetch_object($res)) {
                                                        echo "<option value='".$row->id."'>".$row->spname."</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                    <?php } ?>
                                </div>
                             <div class="col-lg-1">
                             </div>
                                 <div class="col-lg-3">
                                     <label for="spjct">Supply Cost</label></br>
                                     <label for="spjct">Yes</label>
                                     <input type="radio" name="supp" id="supyes" value="Yes" <?php echo ($get_suplycost == 'Yes') ?  "checked" : "" ;  ?>>
                                    
                                     <label for="spjct">No</label>
                                     <input type="radio" name="supp" id="supno" value="No" <?php echo ($get_suplycost == 'No') ?  "checked" : "" ;  ?>>
                                 </div>
                            </div>    
                        </fieldset>

                        <fieldset style="margin-top: 20px;">
                            <legend><h5><b>Supply</b></h5></legend>
                            <div class="bms_supply">
                                <?php if(!isset($_GET['id'])){?>
                                <div class="col-lg-12">

                                    <div class="col-lg-2 p-0">
                                        <input type="checkbox" id="chk1" name="chk[]" value="0" class="chk3 mt-2">
                                        <input type="hidden" name="all_checkdata[]" value="0" id="hidden_chk1">
                                        <div class="form-group" style="float: right;"> 
                                            <label for="bms_supply">BMS Name</label>
                                            <input type="text" class="form-control px-2 mr-1" name="bms_supply[]" id="bms_supply" placeholder="Enter BMS Name" autocomplete="off" value="BM1S" readonly>
                                        </div>
                                    </div>
                                    <!-- <div class="col-lg-2">              
                                        <div class="form-group">
                                            <label for="bms_supply">BMS Name</label>
                                            <input type="text" class="form-control" name="bms_supply[]" id="bms_supply" placeholder="Enter BMS Name" autocomplete="off" value="BM1S" readonly>
                                        </div>
                                    </div> -->
                                    <div class="col-lg-2">
                                        <div class="form-group">
                                            <label for="bms_desc">Description</label>
                                            <textarea name="bms_supply_desc[]" id="bms_supply_desc" class="form-control" placeholder="Enter Description" autocomplete="off"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="form-group">
                                            <label for="bms_alias">Alias</label>
                                            <input type="text" class="form-control" name="bms_supply_alias[]" id="bms_supply_alias" placeholder="Enter Alias" autocomplete="off" >
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="form-group">
                                            <label for="bms_ssc">HSN Code</label>   
                                            <input type="number" class="form-control" name="bms_supply_ssc[]" id="bms_supply_ssc" placeholder="Enter HSN Code" autocomplete="off" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-1">
                                        <div class="form-group">
                                            <label for="bms_uom">UOM</label>
                                            <input type="text" class="form-control" name="bms_supply_uom[]" id="bms_supply_uom" placeholder="Enter UOM" autocomplete="off" required>
                                        </div>
                                    </div>
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label for="bms_mulbill">Having multiple billing</label>
                                                <select class="form-control"  id="bms_mulbill" name="bms_mulbill[]" required onchange="bms_mulbill_supply(1, this.value, event);"> 
                                                    <option value=''>Select</option>
                                                    <option value='Yes'>yes</option>
                                                    <option value='No'>No</option>
                                                </select>
                                            </div>
                                        </div>

                                     
                                        <div class="col-lg-1" style="margin-top: 8px;">
                                            <div class="form-group"><br>
                                                <button id="addrem" class="btn btn-primary btn-xs addv">+</button>
                                            </div><br>
                                        </div>
                                   </div>
                                   <div id="getinnerdiv1">
<!--                                         <div class="col-lg-12" id="myDIV1">
                                            <div class="col-lg-2">              
                                                <div class="form-group">
                                                    <label for="bms_billsupply">BMS billing Name</label>
                                                    <input type="text" class="form-control" name="bms_billsupply1[]" id="bms_billsupply"  autocomplete="off" value="BM1SA" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="bms_desc">Percentage</label>
                                                    <input type="text" name="per1[]" id="per" class="form-control">
                                                </div>
                                            </div>

                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="bms_desc">Rate</label>
                                                    <input type="text" name="rate1[]" id="rate" class="form-control">
                                                </div>
                                            </div>

                                            <div class="col-lg-1" style="margin-top: 8px;">
                                                <div class="form-group"><br>
                                                    <button id="subaddrem1"   data-id="" class="btn btn-primary btn-xs subaddv">+</button>
                                                </div><br>
                                            </div>
                                        </div> -->
                                    </div>
                                <?php } ?>
                              
                                <?php 
                                if(isset($_GET['id']))
                                { 
                                    ?>
                                    <div class="col-lg-1" style="margin-top: 8px;">
                                        <div class="form-group"><br>
                                            <button id="addrem" class="btn btn-primary btn-xs addv">+</button>
                                        </div><br>
                                    </div>
                                    <?php
                                    $uni_id = $_GET['id'];
                                    $plan_add = mysqli_query($con, "SELECT x.`unique_id` as unid, y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`id` = $uni_id AND x.`unique_id` = y.`unique_id` AND x.`status` = '1' ");
                                    $m = 1;
                                    $cntplan = mysqli_num_rows($plan_add);
                                }
                                ?>
                                <input type="hidden" id="conts" value="<?=$cntplan;?>">
                                <?php
                                if (isset($_GET['id']))
                                {
                                    for ($i=0; $i<$cntplan; $i++) 
                                    {
                                        $fetchplan = mysqli_fetch_object($plan_add); 
                                        ?>

                                        <div class="col-lg-12 appendv">
                                            <div class="col-lg-2 p-0">
                                                <input type="checkbox" id="chk<?=$i+1?>" name="chk[]" value="<?php echo $fetchplan->supply_bill; ?>"  <?php echo ($fetchplan->supply_bill == '1') ? 'checked' : ''?> class="chk3 mt-2" disabled>

                                                <!-- <input type="hidden" id="chk<?//=$i+1?>" name="chk[]"  value="0" class="chk3 mt-2" > -->
                                                <input type="hidden" name="all_checkdata[]" value="<?php echo $fetchplan->supply_bill; ?>" id="hidden_chk<?=$i+1?>">
                                                <script type="text/javascript">
                                                    $(document).ready(function() {
                                                        $("#chk<?=$i+1?>").change(function() {
                                                            var hiddenChkId = "#hidden_chk<?=$i+1?>"; // Generate the ID of the corresponding hidden input field
                                                            if ($(this).is(":checked")) {
                                                                $(hiddenChkId).val("1");
                                                                //alert($(hiddenChkId).val()); // Alert the value of the hidden input field
                                                            } else {
                                                                $(hiddenChkId).val("0");
                                                                //alert($(hiddenChkId).val()); // Alert the value of the hidden input field
                                                            }
                                                        });
                                                    });
                                                </script>
                                          
                                                <div class="form-group" style="float: right;">
                                                    <label for="bms_supply">BMS Name</label>
                                                    <input type="text" class="form-control px-2 mr-1" name="bms_supply[]" id="bms_supply" placeholder="Enter BMS Name" autocomplete="off" value="<?php echo $fetchplan->bms_supply; ?>" readonly>

                                                    <input type="hidden" class="form-control" name="bms_supply_id[]" id="bms_supply_id" placeholder="Enter BMS Name" autocomplete="off" value="<?php echo $fetchplan->id; ?>">
                                                </div>
                                            </div>

                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="bms_desc">Description</label>
                                                    <textarea name="bms_supply_desc[]" id="bms_supply_desc" class="form-control" placeholder="Enter Description" autocomplete="off"  <?php  if($fetchplan->first_stage_aprrove == '2' || $fetchplan->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?> ><?php echo $fetchplan->bms_supply_desc; ?></textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="bms_alias">Alias</label>
                                                    <input type="text" class="form-control" name="bms_supply_alias[]" id="bms_supply_alias" placeholder="Enter Alias" autocomplete="off" value="<?php echo $fetchplan->bms_supply_alias; ?>" <?php  if($fetchplan->first_stage_aprrove == '2' || $fetchplan->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?>>
                                                </div>
                                            </div>
                                            <div class="col-lg-1">
                                                <div class="form-group">
                                                    <label for="bms_ssc">HSN Code</label>
                                                    <input type="text" class="form-control" name="bms_supply_ssc[]" id="bms_supply_ssc" placeholder="Enter HSN Code" autocomplete="off" required value="<?php echo $fetchplan->bms_supply_ssc; ?>" <?php  if($fetchplan->first_stage_aprrove == '2' || $fetchplan->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?>>
                                                </div>
                                            </div>
                                            
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="bms_uom">UOM</label>
                                                    <input type="text" class="form-control" name="bms_supply_uom[]" id="bms_supply_uom" placeholder="Enter UOM" autocomplete="off" required value="<?php echo $fetchplan->bms_supply_uom; ?>" <?php  if($fetchplan->first_stage_aprrove == '2' || $fetchplan->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?>>
                                                </div>
                                            </div>

                                            <?php 
                                            $readonly = ($fetchplan->multiple_bill!='') ? "readonly" : '';
                                            $css = ($fetchplan->multiple_bill!='') ? "pointer-events:none;" : '';
                                            ?>

                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="bms_mulbill">Having multiple billing</label>
                                                      <input type="hidden" name="bmsbill[]" value="<?=$fetchplan->multiple_bill?>">
                                                    <select class="form-control"  id="bms_mulbill" name="bms_mulbill[]" onchange="bms_mulbill_supply(<?=$i+1?>, this.value, event);" <?= $readonly ?> style="<?=$css?>"> 
                                                        <option value=''>Select</option>
                                                        <option value='Yes' <?php if($fetchplan->multiple_bill=='Yes'){echo "selected";} ?> >yes</option>
                                                        <option value='No' <?php if($fetchplan->multiple_bill=='No'){echo "selected";} ?>>No</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-1">
                                                <div class="form-group">
                                                    <label for="bms_uom">Status</label><br>
                                                    
                                                    <input type="hidden" name="sid[]" value="<?=$fetchplan->id?>">
                                                    <?php 
                                                    if($fetchplan->first_stage_aprrove == '1' && $fetchplan->sec_stage_approve == '1')
                                                    {
                                                        echo "<b style='color:green;'>Approved</b>";
                                                    }

                                                    if($fetchplan->first_stage_aprrove == '2' || $fetchplan->sec_stage_approve == '2')
                                                    {
                                                        echo "<b style='color:orange;'>Recheck</b>";
                                                    }
                                                            
                                                    if($fetchplan->first_stage_aprrove == '0' && $fetchplan->sec_stage_approve == '0')
                                                    {
                                                        echo "<b style='color:orange;'>Pending</b>";
                                                    }

                                                    if($fetchplan->first_stage_aprrove == '1' && $fetchplan->sec_stage_approve == '0')
                                                    {
                                                        echo "<b style='color:orange;'>PASSED</b>";
                                                    }

                                                    if($fetchplan->first_stage_aprrove == '3' || $fetchplan->sec_stage_approve == '3')
                                                    {
                                                        echo "<b style='color:red;'>Rejected </b>";
                                                    }
                                                    ?>
                                                </div>
                                            </div>

                                            <?php 
                                            $prj_bms_billing = mysqli_query($con, "SELECT * FROM prj_bms_billing WHERE bmsid='".$fetchplan->id."' AND type='2' ");
                                            ?>
                                            <div id="getinnerdiv<?= $m ?>">
                                                <?php
                                                if ($prj_bms_billing->num_rows>0) 
                                                {
                                                    foreach ($prj_bms_billing as $key => $fetch_bms_bill) 
                                                    {
                                                        // echo "<pre>";print_r($fetch_bms_bill);echo "</pre>";
                                                        $class = ($key>0) ? "appe" : '';

                                                        ?>
                                                        <div class="col-lg-12 appe" id="myDIV<?= $m ?>" data-char="<?=substr($fetch_bms_bill['billing_nam'], -1) ; ?>">
                                                            <div class="col-lg-2">              
                                                                <div class="form-group">
                                                                    <label for="bms_billsupply">BMS billing Name</label>
                                                                    <input type="text" class="form-control" name="bms_billsupply<?= $m ?>[]" id="bms_billsupply" autocomplete="off" value="<?= $fetch_bms_bill['billing_nam']?>" readonly="">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2">
                                                                <div class="form-group">
                                                                    <label for="bms_desc">Percentage</label>
                                                                    <input type="text" name="per<?= $m ?>[]" id="per<?= $m ?>" pattern="[0-9]+(\.[0-9]+)?" required  onkeyup="calculateSum(<?= $m ?>)" class="form-control gep'+<?= $m ?>+'" value="<?= $fetch_bms_bill['billing_per']?>" readonly>     
                                                                </div>
                                                            </div>

                                                            <!--<div class="col-lg-1" style="margin-top: 8px;">
                                                                <?php 
                                                                    if ($key == 0 ) 
                                                                    {
                                                                        ?>
                                                                        <button id="subaddrem1" data-id="" class="btn btn-primary btn-xs subaddv" onclick="show_supply_indiv(<?=$i+1?>,event)">+</button>
                                                                        <?php
                                                                    }
                                                                    else
                                                                    {
                                                                        ?>
                                                                        <button class="btn btn-danger btn-xs" id="rmv_empe">X</button>
                                                                        <?php
                                                                    }
                                                                ?>
                                                            </div>-->
                                                            <input type="hidden" name="bill_mill_Sid<?= $m ?>[]" value="<?= $fetch_bms_bill['id']?>">
                                                        </div>
                                                        <?php
                                                    }
                                                }
                                                ?>
                                            </div>
                                        </div>

                                        <?php 
                                        $m++; 
                                    } 
                                } 
                                ?>

                            </div> 
                        </fieldset>

                        <fieldset>
                            <legend><h5><b>Work</b></h5></legend>
                            <div class="bms_work">
                                <?php 
                                if(!isset($_GET['id']))
                                { 
                                ?>
                                    <div class="col-lg-12">
                                        <div class="col-lg-2">              
                                            <div class="form-group">
                                                <label for="bms_work">BMS Name</label>
                                                <input type="text" class="form-control" name="bms_work[]" id="bms_work" placeholder="Enter BMS Name" autocomplete='off' value="BM1W" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-2">              
                                            <div class="form-group">
                                                <label for="bms_desc">Description</label>
                                                <textarea name="bms_work_desc[]" id="bms_work_desc" class="form-control" placeholder="Enter Description" autocomplete="off"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-2">              
                                            <div class="form-group">
                                                <label for="bms_alias">Alias</label>
                                                <input type="text" class="form-control" name="bms_work_alias[]" id="bms_work_alias" placeholder="Enter Alias" autocomplete='off'>
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label for="bms_ssc">SAC Code</label>
                                                <input type="Number" class="form-control" name="bms_work_ssc[]" id="bms_work_ssc" placeholder="Enter SAC Code" autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-lg-1">
                                            <div class="form-group">
                                                <label for="bms_uom">UOM</label>
                                                <input type="text" class="form-control" name="bms_work_uom[]" id="bms_work_uom" placeholder="Enter UOM" autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label for="bms_mulbill">Having multiple billing</label>
                                                <select class="form-control"  id="bms_billwork" name="bms_billwork[]" required onchange="bms_mulbill_work(1, this.value, event);"> 
                                                    <option value=''>Select</option>
                                                    <option value='Yes'>yes</option>
                                                    <option value='No'>No</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-1" style="margin-top: 8px;">
                                            <div class="form-group"><br>
                                                <button id="addrem" class="btn btn-primary btn-xs addp">+</button>
                                            </div><br>
                                        </div>
                                    </div>
                                    <div id="getinnerdivwork1">
                                     <!--    <div class="col-lg-12" id="myDIVwork1" hidden>
                                            <div class="col-lg-2">              
                                                <div class="form-group">
                                                    <label for="bms_billsupply">BMS billing Name</label>
                                                    <input type="text" class="form-control" name="bms_billswork1[]" id="bms_billwork"  autocomplete="off" value="BM1WA" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="bms_desc">Percentage</label>
                                                     <input type="text" class="form-control" name="perw1[]" id="perw"  autocomplete="off" value="">
                                                </div>
                                            </div>

                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="bms_desc">Rate</label>
                                                     <input type="text" class="form-control" name="ratew1[]" id="ratew"  autocomplete="off" value="">
                                                </div>
                                            </div>

                                            <div class="col-lg-1" style="margin-top: 8px;">
                                                <div class="form-group"><br>
                                                    <button id="subaddwork1"    class="btn btn-primary btn-xs subaddw">+</button>
                                                </div><br>
                                            </div>
                                        </div> -->
                                    </div>
                                <?php 
                                } 

                                if(isset($_GET['id']))
                                { 
                                    ?>
                                    <div class="col-lg-1" style="margin-top: 8px;">
                                        <div class="form-group"><br>
                                            <button id="addrem" class="btn btn-primary btn-xs addp">+</button>
                                        </div><br>
                                    </div>
                                    <?php
                                    $uni_id = $_GET['id'];
                                    $plan_chng = mysqli_query($con, "SELECT x.`unique_id` as unid, y.* FROM `prj_manpower_tow` x, `prj_bms_work_mstr` y WHERE x.`id` = $uni_id AND x.`unique_id` = y.`unique_id` AND x.`status` = '1' ");
                                    $w = 1;
                                    $cntchng = mysqli_num_rows($plan_chng);
                                }
                                ?>
                                <input type="hidden" id="contw" value="<?=$cntchng;?>">
                                <?php
                                if (isset($_GET['id']))
                                {
                                    for ($i=0; $i<$cntchng; $i++) 
                                    {
                                        $fetchchng = mysqli_fetch_object($plan_chng);

                                        ?>

                                        <div class="col-lg-12 appendp">
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="bms_work">BMS Name</label>
                                                    <input type="text" class="form-control" name="bms_work[]" id="bms_work" placeholder="Enter BMS Name" autocomplete="off" value="<?php echo $fetchchng->bms_work; ?>" readonly>

                                                    <input type="hidden" class="form-control" name="bms_work_id[]" id="bms_work_id" placeholder="Enter BMS Name" autocomplete="off" value="<?php echo $fetchchng->id; ?>" <?php  if($fetchchng->first_stage_aprrove == '2' || $fetchchng->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?>>
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="bms_desc">Description</label>
                                                    <textarea name="bms_work_desc[]" id="bms_work_desc" class="form-control" placeholder="Enter Description" autocomplete="off" <?php  if($fetchchng->first_stage_aprrove == '2' || $fetchchng->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?>><?php echo $fetchchng->bms_work_desc; ?></textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="bms_alias">Alias</label>
                                                    <input type="text" class="form-control" name="bms_work_alias[]" id="bms_work_alias" placeholder="Enter Alias" autocomplete="off" value="<?php echo $fetchchng->bms_work_alias; ?>" <?php  if($fetchchng->first_stage_aprrove == '2' || $fetchchng->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?>>
                                                </div>
                                            </div>
                                            <div class="col-lg-1">
                                                <div class="form-group">
                                                    <label for="bms_ssc">SAC Code</label>
                                                    <input type="text" class="form-control" name="bms_work_ssc[]" id="bms_work_ssc" placeholder="Enter SAC Code" autocomplete="off" value="<?php echo $fetchchng->bms_work_ssc; ?>" <?php  if($fetchchng->first_stage_aprrove == '2' || $fetchchng->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?>>
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="bms_uom">UOM</label>
                                                    <input type="text" class="form-control" name="bms_work_uom[]" id="bms_work_uom" placeholder="Enter UOM" autocomplete="off" value="<?php echo $fetchchng->bms_work_uom; ?>"<?php  if($fetchchng->first_stage_aprrove == '2' || $fetchchng->sec_stage_approve == '2'){?> <?php }else{?> readonly <?php }?>>
                                                </div>
                                            </div>
                                            <?php 
                                            $readonly = ($fetchchng->multiple_bill!='') ? "readonly" : '';
                                            $css = ($fetchchng->multiple_bill!='') ? "pointer-events:none;" : '';
                                            ?>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="bms_mulbill">Having multiple billing</label>
                                                     <input type="hidden" name="bmsworkbill[]" value="<?=$fetchchng->multiple_bill?>">
                                                    <select class="form-control"  id="bms_billwork" name="bms_billwork[]" onchange="bms_mulbill_work(<?=$i+1?>, this.value, event);" <?=$readonly?> style="<?= $css ?>"> 
                                                        <option value=''>Select</option>
                                                        <option value='Yes' <?php if($fetchchng->multiple_bill=='Yes'){echo "selected";} ?> >yes</option>
                                                        <option value='No' <?php if($fetchchng->multiple_bill=='No'){echo "selected";} ?>>No</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-1">
                                                <div class="form-group">
                                                    <label for="bms_uom">Status</label><br>
                                                  <input type="hidden" name="wid[]" value="<?=$fetchchng->id?>">
                                                    <?php 
                                                    if($fetchchng->first_stage_aprrove == '1' && $fetchchng->sec_stage_approve == '1')
                                                    {
                                                        echo "<b style='color:green;'>Approved</b>";
                                                    }
                                                      if($fetchchng->first_stage_aprrove == '2' || $fetchchng->sec_stage_approve == '2'){
                                                      echo "<b style='color:orange;'>Recheck</b>";
                                                    }
                                                    if($fetchchng->first_stage_aprrove == '0' && $fetchchng->sec_stage_approve == '0'){
                                                      echo "<b style='color:orange;'>Pending</b>";
                                                    }
                                                     if($fetchchng->first_stage_aprrove == '1' && $fetchchng->sec_stage_approve == '0'){
                                                      echo "<b style='color:orange;'>PASSED</b>";
                                                    }
                                                    if($fetchchng->first_stage_aprrove == '3' || $fetchchng->sec_stage_approve == '3'){
                                                      echo "<b style='color:red;'>Rejected </b>";
                                                    }
                                                    ?>
                                                </div>
                                            </div>

                                            <?php 
                                            $prj_bms_billing = mysqli_query($con, "SELECT * FROM prj_bms_billing WHERE bmsid='".$fetchchng->id."' AND type='1' ");
                                            ?>
                                            <div id="getinnerdivwork<?= $w ?>">
                                                <?php
                                                if ($prj_bms_billing->num_rows>0) 
                                                {
                                                    foreach ($prj_bms_billing as $key => $fetch_bms_bill) 
                                                    {
                                                        // echo "<pre>";print_r($fetch_bms_bill);echo "</pre>";
                                                        $class = ($key>0) ? "appew" : '';
                                                        ?>
                                                        <div class="col-lg-12 appew" id="myDIVwork<?= $w ?>" data-char="<?=substr($fetch_bms_bill['billing_nam'], -1) ; ?>">
                                                            <div class="col-lg-2">              
                                                                <div class="form-group">
                                                                    <label for="bms_billsupply">BMS billing Name</label>
                                                                    <input type="text" class="form-control" name="bms_billswork<?= $w ?>[]" id="bms_billwork" autocomplete="off" value="<?= $fetch_bms_bill['billing_nam']?>" readonly="">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2">
                                                                <div class="form-group">
                                                                    <label for="bms_desc">Percentage</label>
                                                                    <input type="text" name="perw<?= $w ?>[]"   id="perw" pattern="[0-9]+(\.[0-9]+)?" class="form-control  gepw'+<?= $m ?>+'"  onkeyup="calculateSumw(<?= $m ?>)"  value="<?= $fetch_bms_bill['billing_per']?>" readonly>
                                                                </div>
                                                            </div>

                                                            <input type="hidden" name="bill_mill_Wid<?= $w ?>[]" value="<?= $fetch_bms_bill['id']?>">
                                                        </div>
                                                        <?php
                                                    }
                                                }
                                                ?>
                                            </div>
                                        </div>

                                        <?php 
                                        $w++; 
                                    } 
                                } 
                                ?>
                            </div> 
                        </fieldset>
             <input type="hidden" id="counts" value="<?php if(isset($_GET['id'])){ echo $cntplan; } else { echo "1" ;}?>">
             <input type="hidden" id="countw" value="<?php if(isset($_GET['id'])){ echo $cntchng; } else { echo "1" ;}?>">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upbms_sbmt"; } else { echo "bms_sbmt" ;} ?>" id="bms_sbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px; float: right;">
                            </div>
                        </div>
                    </form>
                        
                        <p style="padding-top:20px;">&nbsp;</p>
                                    
                         <!-- //Body Ends Here -->      
                        </div>
                        <!-- /.row -->
                    </div>
                    <!-- /#page-wrapper -->
                <?php require_once('../footer.php'); ?>
                </div>
                <!-- /#wrapper -->

                <!-- Metis Menu Plugin JavaScript -->
                <script src="../js/metisMenu.min.js"></script>

                <!-- Custom Theme JavaScript -->
                <script src="../js/startmin.js"></script>

                <script src="../project/panel/chosen/chosen.jquery.js" type="text/javascript"></script>
        <!-- init.js called after the DOM load -->
        <script src="../project/panel/chosen/init.js" type="text/javascript" charset="utf-8"></script>

            </body>
        </html>
