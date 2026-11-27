<?php
require_once('../auth.php');
require_once('../config.php');
include "dbFun.php";
$db = new Dbfun($con);
//======================================================================================
# Module Name: Achievement Module
# Page Name: add_target.php
# About Page: This page is used by management team for Adding Targets.
# Creation By: Sreedhar
# Creation Date: 2023-04-05
# Modification By: Sandeep Kumar Jena
# Modification Date: 2023-04-08
# Linked Page(s): target_list.php
# Database Tables: target, target_dtls
//======================================================================================
$table="mstr_emp";

$id=$_GET['id'];
echo'<script>alert('.$id.');</script>';
$sql=mysqli_query($con,"SELECT * FROM `target` WHERE (id='$id')");

$result=mysqli_fetch_assoc($sql);

$tar_id=$result['id'];

$emp_type=$result['emp_type'];
$tar_cat=$result['tar_cat'];
echo "<script> alert(".$tar_cat.")</script>";
$ofc_id=$result['ofc_id'];
$emp_id=$result['emp_id'];
$ofc_id =$result['ofc_id'];
$grade_id=$result['grade_id'];
$supervisor=$result['supervisor'];
$cost_cat=$result['cost_cat'];
$cost_cent=$result['cost_cent'];
$func=$result['func'];
$vert=$result['vert'];
$bu=$result['bu'];
$skill=$result['skill'];
$wrk_sft=$result['wrk_sft'];
$sft_st_time=$result['sft_st_time'];
$sft_end_time=$result['sft_end_time'];
$fin_resp=$result['fin_resp'];
$travel=$result['travel'];
$f_waightage=$result['total_weight_fin'];
$p_waightage=$result['total_weight_phy'];



$sql2=mysqli_query($con,"SELECT a.fullname,a.designation,b.position,c.name as gar,d.name as cat, e.name as cent,f.name as fun,g.name as ver,h.name as bu,i.name as skil,j.lname FROM  mstr_emp a, hr_employee_service_register b,target_mstr_grade c,target_mstr_category d,target_mstr_center e, target_mstr_function f,target_mstr_vertical g,target_mstr_businessunit h,target_mstr_skill i,hr_location j WHERE (a.id='$emp_id' AND c.id='$grade_id' AND e.id='$cost_cent' AND f.id='$func' AND g.id='$vert' AND h.id='$bu' AND i.id='$skill' AND b.location_id=j.id )");


$result1=mysqli_fetch_assoc($sql2);


$empname=$result1['fullname'];
$designation=$result1['designation'];
$position=$result1['position'];
$grade=$result1['gar'];
$ccategory=$result1['cat'];
$ccenter=$result1['cent'];
$func=$result1['fun'];
$dept=$result1['dept_name'];
$vertical=$result1['ver'];
$bu=$result1['bu'];
$skill=$result1['skil'];
$cclocation=$result1['lname'];


$sql3=mysqli_query($con,"SELECT * FROM `target_dtls` WHERE tar_id='$id'");

$result2=mysqli_fetch_assoc($sql3);

$tar_dtls_id=$result2['id'];

$descptn=$result2['descptn'];
$amnt=$result2['amnt'];
$frequency=$result2['frequency'];
$start_time=$result2['start_time'];
$end_time=$result2['end_time'];
$weight_cent=$result2['weight_cent'];
$qnty=$result2['qnty'];
$uom=$result2p['uom'];




?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Achievement : Suryam Group</title>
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

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js">
    </script>

    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"
        integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"
        integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    <link rel="shortcut icon" href="images/favicon.png" />

    <!-- Calendar -->
    <script type="text/javascript" src="../calendar/datepicker.js"></script>
    <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css" />
    <!-- //Calendar -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->

    <style type="text/css">
    .form-control {
        padding: 5px 5px;
        
    }
    
    </style>

    <script>
    $(document).ready(function() {
        startclock();
    });
    </script>
    <script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
    </script>
   
<script>
    
    var tarcat=<?php echo $tar_cat; ?>;
    if(tarcat==1 || tarcat==2){
       
        $('#phy_or_fin').css('background', 'block');
        $('#both_phy_fin').css('display', 'none');
    }
    else if(tarcat==4){
        document.getElementById("phy_or_fin").style.display = "none";
        $('#phy_or_fin').css('display', 'none');
        $('#both_phy_fin').css('display', 'block');
    }
</script>


</head>

<body onload="myfunction() ">
    <div id="wrapper">
        
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); ?>
        </nav>
        <div id="page-wrapper">
            <section class="top-sec">
                <div class="row pt-2">
                    <div class="col-lg-10">
                        <h4 class="float-left"><b>Add Achievement</b></h4>
                    </div>
                    <div class="col-lg-2">
                        <a class="btn btn-primary float-right" href="target_list.php">Achievement List</a>
                    </div>
                </div><!-- /.row -->

                <form action="achivemnet_entry.php" name="form" onsubmit="return valid()" method="post" class="forms-sample" >

                <div class="row">

                        <fieldset style="background-color:#bce8f1;padding:10px 0 10px 0;margin-top:2px;">
                            <div class="col-lg-12">
                                <div class="row ">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <div class="col-lg-6">
                                                <label for="emploc">Employee Location</label>
                                                <input type="text" name="emploc" class="form-control" id="emplocid"
                                                    value="<?php if($emp_type==1){echo "Office";}else if($emp_type==2){echo "Site";}else{echo "Factory";} ?>"
                                                    readonly>

                                            </div>

                                            <div class="col-lg-6">
                                                <label for="tcategory">Target Category</label>
                                                <input type="text" name="category" class="form-control" id="catid"
                                                    value="<?php if($tar_cat==1){echo "Physical";}else if($tar_cat==2){echo "Financial";}else if($tar_cat==3){echo "Timiline";}else{echo "All";} ?>"
                                                    readonly>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </fieldset>

                        <fieldset>
                            <div class="row" id="ofblock">
                                
                                <div class="col-lg-12">
                                    <h4 id="ofloc"
                                        style="background-color:#bcf1d5;padding:10px 0 10px 5px;margin-top:2px;">
                                    </h4>
                                </div>
                                <div class="col-lg-12">
                                    <div class="col-lg-3" style="background-color:white">
                                        <div class="form-group">
                                            <label for="empid">Employee Name</label>
                                            <input type="text" name="empname" class="form-control" id="empid"
                                                value="<?php echo $empname; ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-lg-3" style="background-color:white">
                                        <div class="form-group">
                                            <label for="ofid">Office Name</label>
                                            <input type="text" name="ofname" class="form-control" id="ofid"
                                                value="<?php if($ofc_id==1){echo "BBSR";}else if($ofc_id==2){echo "Bihar";}else{echo "Gurugaon";} ?>"
                                                readonly>

                                        </div>
                                    </div>

                                    <div class="col-lg-3" style="background-color:white">
                                        <div class="form-group">
                                            <label for="designation">Designation</label>
                                            <input type="text" name="desgname" id="desgid"
                                                value="<?php echo($designation) ; ?>" class="form-control" readonly>
                                        </div>
                                    </div>

                                    <div class="col-lg-3" style="background-color:white">
                                        <div class="form-group">
                                            <label for="position">Position</label>
                                            <input type="text" name="posi" id="poid" value="<?php echo $position; ?>"
                                                class="form-control" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-12 ">
                                    <div class="col-lg-3" style="background-color:white">
                                        <div class="form-group">
                                            <label for="gid">Grade</label>
                                            <input type="text" name="grade" class="form-control" id="gradeid"
                                                value="<?php echo $grade;?>" readonly>

                                        </div>
                                    </div>

                                    <div class="col-lg-3" style="background-color:white">
                                        <div class="form-group">
                                            <label for="supvid">1st Lavel Supervisour</label>
                                            <input type="text" name="supv" class="form-control" id="supvid" value="<?php echo $supervisor;?>"
                                                readonly>

                                        </div>
                                    </div>

                                    <div class="col-lg-3" style="background-color:white">
                                        <div class="form-group">
                                            <label for="coid">Cost Category</label>
                                            <input type="text" name="ccategory" class="form-control" id="ccid"
                                                value="<?php echo $ccategory?>" readonly>

                                        </div>
                                    </div>

                                    <div class="col-lg-3" style="background-color:white">
                                        <div class="form-group">
                                            <label for="cc">Cost Center</label>
                                            <input type="text" name="ccenter" class="form-control" id="ccnid"
                                                value="<?php echo $ccenter?>" readonly>

                                        </div>
                                    </div>
                                </div>

                            

                                <div class="col-lg-12">
                                    <div class="col-lg-2" style="background-color:white">
                                        <div class="form-group">
                                            <label for="functin">Function</label>
                                            <input type="text" name="function" class="form-control" id="funid"
                                                value="<?php echo $func;?>" readonly>

                                        </div>
                                    </div>

                                    <div class="col-lg-3" style="background-color:white">
                                        <div class="form-group">
                                            <label for="department">Department</label>
                                            <input type="text" name="dept" class="form-control" id="dptid"
                                                value="<?php echo $dept;?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-lg-2" style="background-color:white">
                                        <div class="form-group">
                                            <label for="vertical">Vertical</label>
                                            <input type="text" name="vertical" class="form-control" id="vid"
                                                value="<?php echo $vertical; ?>" readonly>

                                        </div>
                                    </div>

                                    <div class="col-lg-2" style="background-color:white">
                                        <div class="form-group">
                                            <label for="bu">BU</label>
                                            <input type="text" name="bu" class="form-control" id="buid"
                                                value="<?php echo $bu ?>" readonly>

                                        </div>
                                    </div>
                                </div>


                                <div class="col-lg-12">

                                    <div class="col-lg-2" style="background-color:white">
                                        <div class="form-group">
                                            <label for="skill">Skill</label>
                                            <input type="text" name="skill" class="form-control" id="skid"
                                                value="<?php echo $skill; ?>" readonly>

                                        </div>
                                    </div>

                                    <div class="col-lg-2" style="background-color:white">
                                        <div class="form-group">
                                            <label for="worksfit">Work Shift</label>
                                            <input type="text" name="worksf" class="form-control" id="wsfid"
                                                value="<?php if($wrk_sft==1){echo "1st Shift";} else{echo "2nd Shift";}; ?>"
                                                readonly>

                                        </div>
                                    </div>

                                    <div class="col-lg-2" style="background-color:white">
                                        <div class="form-group">
                                            <label for="sfsttime">Shift Start Time</label>
                                            <input type="time" name="sfsttime" class="form-control"
                                                value="<?php echo $sft_st_time; ?>" id="sttime" readonly>
                                        </div>
                                    </div>

                                    <div class="col-lg-2" style="background-color:white">
                                        <div class="form-group">
                                            <label for="sfendtime">Shift End Time</label>
                                            <input type="time" name="sfentime" class="form-control"
                                                value="<?php echo $sft_end_time; ?>" id="sfenid" readonly>
                                        </div>
                                    </div>

                                    <div class="col-lg-2" style="background-color:white">
                                        <div class="form-group">
                                            <label for="fires">Financial Resp.</label>
                                            <input type="text" name="fresp" class="form-control" id="fresid"
                                                value="<?php if($fin_resp==1){echo "Low";}else if($fin_resp==2){echo "High";}else{echo "Medium";}?>"
                                                readonly>
                                        </div>
                                    </div>

                                    <div class="col-lg-2" style="background-color:white">
                                        <div class="form-group">
                                            <label for="Travel">Travel</label>
                                            <input type="text" name="travel" class="form-control" id="trid"
                                                value="<?php if($travel==1){echo "STATIC";}else{echo "TRAVEL";}?>"
                                                readonly>

                                        </div>
                                    </div>

                                </div>


                                <div class="col-lg-12">

                                    <div class="col-lg-3" style="background-color:white">
                                        <div class="form-group">
                                            <label for="cloc">Current Location</label>
                                            <input type="text" name="cloc" class="form-control" id="clocid"
                                                value="<?php echo $cclocation; ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="col-lg-3" style="background-color:white">
                                        <div class="form-group">
                                            <label for="zone">Zone</label>
                                            <input type="text" name="zone" class="form-control" id="zid" value=""
                                                readonly>
                                        </div>
                                    </div>

                                    <div class="col-lg-3" style="background-color:white">
                                        <div class="form-group">
                                            <label for="state">State</label>
                                            <input type="text" name="state" class="form-control" id="stid" value=""
                                                readonly>
                                        </div>
                                    </div>

                                    <div class="col-lg-3" style="background-color:white">
                                        <div class="form-group">
                                            <label for="district">District</label>
                                            <input type="text" name="dist" class="form-control" id="distid" value=""
                                                readonly>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </fieldset>

<!-- for physical block code  -->
    <?php
    if($tar_cat==1 || $tar_cat==4 ){
        $sql=mysqli_query($con,"SELECT `tar_qty`, `phy_tar_wt_cent`, `ach_qty`, `phy_ach_cent`, `phy_wt_ach_cent` FROM `target_totals` WHERE `tar_id`='$id'");
        $res=mysqli_fetch_assoc($sql);

        $qnty=$res['tar_qty'];
        $p_waightage=$res['phy_tar_wt_cent'];
        $ach_qty=$res['ach_qty'];
        $phy_ach_cent=$res['phy_ach_cent'];
        $phy_wt_ach_cent=$res['phy_wt_ach_cent'];

        echo'
        <div class="row"  id="phy_or_fin">

        <div class="col-lg-12">
            <h4 id="" style="background-color:#f1e2bc;padding:10px 0 10px 5px;margin-top:2px;">
             Physical Target For Office Employee:- 
            </h4>
             <div class="row">
                <div class="col-lg-12 summ">
                    <div class="col-lg-1" style="margin-left:315px">Total Quantity<input
                            type="tel" name="total_amount" class="form-control" id="total_amount"
                            value="'.$qnty.'" readonly style="margin:0 0 0 0px">
                        </div>
                
                    <div class="col-lg-1" style="margin-left:6px">Total Wei %.<input
                            type="tel" name="total_Weightage" class="form-control" id="total_Weightage"
                            value="'.$p_waightage.'" readonly style="margin:0 0 0 0px">
                        </div>
            
                    <div class="col-lg-1" style="margin-left:266px">Total Ach.Qty.<input
                            type="tel" name="total_ach_qty" class="form-control total" id="total_ach_qty"
                            value="'.$ach_qty.'" readonly style="margin:0 0 0 0px">
                        </div>
                    <div class="col-lg-1" style="margin-left:25px">Total Ach.<input
                            type="tel" name="total_ach" class="form-control" id="total_ach"
                            value="'.$phy_ach_cent.'" readonly style="margin:0 0 0 0px">
                        </div>
            
                    <div class="col-lg-1" style="margin-left:25px">Total Wai.Ach.<input
                            type="tel" name="total_wai_achivment" class="form-control" id="total_wai_achivment"
                            value="'.$phy_wt_ach_cent.'" readonly style="margin:0 0 0 0px">
                        </div>
                </div>
                </div>
        </div>
    </div>';
        
       $sql7=mysqli_query($con,"SELECT * FROM `target_achieved` WHERE tar_id='$id' "); 
       if (mysqli_num_rows($sql7) > 0) {
        while($result0= mysqli_fetch_assoc($sql7)){
            $tar_dtls_id=$result0['tar_dtls_id'];
            


            $sql3=mysqli_query($con,"SELECT * FROM `target_dtls` WHERE (id='$tar_dtls_id' AND cat =1 ) "); 
    
            $result2=mysqli_fetch_assoc($sql3);
            if($result2){
             $tar_dtls_id=$result2['id'];
             $descptn=$result2['descptn'];
             $amnt=$result2['amnt'];
             $frequency=$result2['frequency'];
             $start_time=$result2['start_time'];
             $end_time=$result2['end_time'];
             $weight_cent=$result2['weight_cent'];
             $qnty=$result2['qnty'];
             $uom=$result2['uom'];
 
                 echo '
                 <input type="text" name="id" value="'.$id.'" readonly>
                 <input type="text" name="category" value="'.$tar_cat.'" readonly>    
                 <input type="text" name="target_detls_p" value="'.$tar_dtls_id.'" readonly>
             
                 <div class="row dk" id="physicalblock">
                 <div class="col-lg-12" >
                     <div class="row">
                         <div class="col-lg-3" style="background-color:white" ;>
                             <div class=" form-group">
                                 <label for="Target">Target Description</label>
                                 <input type="text" id="tdesid" name="p_tdesc[]" class="form-control p_tdesc"
                                     placeholder="Enter hear" value="'.$descptn.'" readonly>
                                     <input type="hidden" name="tar_dtls_id[]" value="'.$tar_dtls_id.'">
                             </div>
                         </div>
                         <div class="col-lg-1" style="background-color:white;">
                             <div class="form-group">
                                 <label for="targetq">Quantity</label>
                                 <input type="tel" id="tquaid" name="p_tqua[]" class="form-control p_tqua" placeholder="Quantify"
                                     value="'.$qnty.'" readonly>
                             </div>
                         </div>
                         <div class="col-lg-1" style="background-color:white;">
                             <div class="form-group">
                                 <label for="uom">UOM</label>
                                 <input type="text" id="uomid" name="p_uom[]" class="form-control p_uom" placeholder="UOM"
                                     value="'.$uom.'" readonly>
                             </div>
                         </div>
                         <div class="col-lg-1" style="background-color:white;">
                             <div class="form-group">
                                 <label for="freq">Frequency</label>
                                 <input type="tel" id="freqid" name="p_freq[]" class="form-control p_freq"
                                     placeholder="Frequency" value="'.$frequency.'" readonly>
                             </div>
                         </div>
                         <div class="col-lg-2" style="background-color:white;">
                             <div class="form-group">
                                 <label for="tstd">Target Start Date</label>
                                 <input type="datetime-local" id="tstdid" name="p_tstd[]" class="form-control p_tstd"
                                     value="'. $start_time.'" readonly>
                             </div>
                         </div>
                         <div class="col-lg-2" style="background-color:white;">
                             <div class="form-group">
                                 <label for="tend">Target End Date</label>
                                 <input type="datetime-local" id="tendid" name="p_tend[]" class="form-control p_tend"
                                     value="'.$end_time.'" readonly>
                             </div>
                         </div>
                         <div class="col-lg-1" style="background-color:white;padding: 0px 4px 0px 8px;">
                             <div class="form-group">
                                 <label for="weig">Weightage</label>
                                 <input type="tel" id="weigid" name="p_weig[]" onkeyup="calculateSum()"
                                     class="form-control p_weig" placeholder="in %" value="'.$weight_cent.'" readonly>
                             </div>
                         </div>
                      
                     </div>
                 </div>
             </div>
             ';
             
            $sql0=mysqli_query($con,"SELECT * FROM `target_achieved` WHERE tar_dtls_id='$tar_dtls_id'");
            if (mysqli_num_rows($sql0) > 0) {
            while($result0= mysqli_fetch_assoc($sql0)){
                $a=$result0['id'];
                $qnty=$result0['qnty'];
                $amnt=$result0['amnt'];
                $uom=$result0['uom'];
                $date=$result0['date'];
                $ach_cent=$result0['ach_cent'];
                $wt_ach_cent=$result0['wt_ach_cent'];
                
                echo'
                <div class="row " >
                <input type="text" name="achived_id" value="'.$a.'" readonly> <input type="text" name="target_detls_id_p[]" value="'.$tar_dtls_id.'" readonly>

                <div class="col-lg-12 " >
                    <div class="row " >
            
                    <div class="col-lg-2" style="background-color:white">
                    <div class="form-group">
                        <label for="Targeta" style="">Achievement Quantity</label>
                        <input type="tel" id="" onkeyup="ach_amount_sum()" name="" value="'.$qnty.'"  class="form-control achsum" readonly >
                    </div>
                </div>
            
                <div class="col-lg-2" style="background-color:white">
                    <div class="form-group">
                        <label for="weig" style="">UOM</label>
                        <input type="tel" id="" onkeyup="" value="'.$uom.'" name="" onkeyup="" class="form-control" readonly>
                    </div>
                </div>
            
                <div class="col-lg-2" style="background-color:white;padding:0px">
                    <div class="form-group">
                        <label for="" style=""> Date</label>
                        <input type="datetime-local" id="" name="" value="'.$date.'" class="form-control" style="width:" readonly>
                    </div>
                </div>
            
            
                <div class="col-lg-2" style="background-color:white">
                    <div class="form-group">
                        <label for="weig" style="">Achievement</label>
                        <input type="tel" id=""  value="'.$ach_cent.'" name="" onkeyup="" class="form-control ach" readonly>
                    </div>
                </div>
                
                
                <div class="col-lg-2" style="background-color:white">
                    <div class="form-group">
                        <label for="weig" style="">Weightage Achievement %</label>
                        <input type="tel" id=""  value="'.$wt_ach_cent.'" name="" onkeyup="" class="form-control wach" readonly>
                    </div>
                </div>
    
                    </div>
                </div>

                

                </div>';
            }
            echo '<div class="col-lg-12 container" >
            <div class="row row-to-clone" >
    
            <div class="col-lg-2" style="background-color:white">
            <div class="form-group">
                <label for="Targeta" style="">Achievement Quantity</label>
                <input type="tel" id="" onkeyup="ach_amount_sum()" name="p_ach_qty[]"  class="form-control achsum" placeholder="Enter Amount">
            </div>
        </div>
    
        <div class="col-lg-2" style="background-color:white">
            <div class="form-group">
                <label for="weig" style="">UOM</label>
                <input type="tel" id="" onkeyup="" value="" name="p_ach_uom[]" onkeyup="" class="form-control">
            </div>
        </div>
    
        <div class="col-lg-2" style="background-color:white;padding:0px">
            <div class="form-group">
                <label for="" style=""> Date</label>
                <input type="date" id="" name="p_ach_date[]" value="" class="form-control" style="width:">
            </div>
        </div>
    
    
        <div class="col-lg-2" style="background-color:white">
            <div class="form-group">
                <label for="weig" style="">Achievement</label>
                <input type="tel" id=""  value="" name="p_ach[]" onkeyup="ach_sum()" class="form-control ach">
            </div>
        </div>
        
        
        <div class="col-lg-2" style="background-color:white">
            <div class="form-group">
                <label for="weig" style="">Weightage Achievement %</label>
                <input type="tel" id=""  value="" name="p_wt_ach_cent[]" onkeyup="ach_wai_sum()" class="form-control wach">
            </div>
        </div>
    
                <div class="col-lg-2" style="background-color:white">
                    <div class="form-group">
                    <button  onclick="cloneRow()" class="btn btn-primary btn-xs  add-field"   style="margin-top:23px;white-space: nowrap;">+</button>
        <button class="btn btn-primary btn-xs remove-field" style="margin-top:25px ;white-space: nowrap;">Remove</button>
                        
                      
                    </div>
                </div>
    
            </div>
        </div>';
            break;
        }
             }
             }
        }
    }

?>

<!-- for financial block code -->
 
<?php
  if($tar_cat==2 || $tar_cat==4 ){ 
    $sql=mysqli_query($con,"SELECT `tar_amnt`, `fin_tar_wt_cent`,`ach_amnt`, `fin_ach_cent`, `fin_wt_ach_cent` FROM `target_totals` WHERE `tar_id`='$id'");
    $ress=mysqli_fetch_assoc($sql);

    $tar_amnt=$ress['tar_amnt'];
    $fin_tar_wt_cent=$ress['fin_tar_wt_cent'];
    $ach_amnt=$ress['ach_amnt'];
    $fin_ach_cent=$ress['fin_ach_cent'];
    $fin_wt_ach_cent=$ress['fin_wt_ach_cent'];

    echo' 
    <div class="row"  id="phy_or_fin">

    <div class="col-lg-12">
        <h4 id="" style="background-color:#f1e2bc;padding:10px 0 10px 5px;margin-top:2px;">
         Financial  Target For Office Employee:-
        </h4>
                <div class="row" style="">
<div class="col-lg-12">
    <div class="col-lg-1" style="margin-left:385px">Total Amount<input
            type="tel" name="total_f_ach_amnt" class="form-control" id="total_amount"
            value="'.$tar_amnt.'" readonly style="margin:0 0 0 0px">
        </div>

    <div class="col-lg-1" style="margin-left:65px">Total Wei.<input
            type="tel" name="total_f_Weightage" class="form-control" id="total_Weightage"
            value="'.$fin_tar_wt_cent.'" readonly style="margin:0 0 0 0px">
        </div>

    <div class="col-lg-1" style="margin-left:225px">Total Ach.Amt.<input
            type="tel" name="total_f_ach_achivment" id="total_f_ach_achivment" class="form-control" 
            value="'.$ach_amnt.'" readonly style="margin:0 0 0 0px">
        </div>
    <div class="col-lg-1" style="margin-left:5px">Total Ach. <input
            type="tel" name="total_f_ach_Weightage"  class="form-control" id="total_f_ach_Weightage"
            value="'.$fin_ach_cent.'" readonly style="margin:0 0 0 0px">
        </div>

    <div class="col-lg-1" style="padding-left:10px">Total Wai.Ach.%<input
            type="tel" name="total_f_wai_achivment" class="form-control" id="total_f_wai_achivment"
            value="'.$fin_wt_ach_cent.'" readonly style="margin:0 0 0 0px">
        </div>

</div>
</div>
</div>
</div> ';
        
       $sql7=mysqli_query($con,"SELECT * FROM `target_achieved` WHERE tar_id='$id' "); 
       if (mysqli_num_rows($sql7) > 0) {
        while($result0= mysqli_fetch_assoc($sql7)){
            $tar_dtls_id=$result0['tar_dtls_id'];
            


            $sql3=mysqli_query($con,"SELECT * FROM `target_dtls` WHERE (id='$tar_dtls_id' AND cat =2 ) "); 
    
            $result2=mysqli_fetch_assoc($sql3);
            if($result2){
             $tar_dtls_id=$result2['id'];
             $descptn=$result2['descptn'];
             $amnt=$result2['amnt'];
             $frequency=$result2['frequency'];
             $start_time=$result2['start_time'];
             $end_time=$result2['end_time'];
             $weight_cent=$result2['weight_cent'];
             $qnty=$result2['qnty'];
             $uom=$result2['uom'];
 
                 echo '
                 <input type="text" name="id" value="'.$id.'" readonly>
                <input type="text" name="category" value="'.$tar_cat.'" readonly>    
                <input type="text" name="target_detls_f" value="'.$tar_dtls_id.'" readonly>
                
                <div class="row dkk " name="dkk[]" id="Financialblock" >
                <div class="input_fields_wrap"  >
                
                    <div class="col-lg-12" >
                        <div class="row">
                
                            <div class="col-lg-3" style="background-color:white">
                                <div class="form-group">
                                    <label for="targdes" style="">Tr. Description</label>
                                    <input type="text" id="ftdesid" name="f_tdesc[]" value="'.$descptn.'" readonly
                                        class="form-control" placeholder="Enter Target Description">
                                        <input type="hidden" name="tar_dtls_id[]" value="'.$tar_dtls_id.'">
                                </div>
                            </div>
                
                            <div class="col-lg-2" style="background-color:white">
                                <div class="form-group">
                                    <label for="Targeta" style="">Tr. Amount</label>
                                    <input type="tel" id="tamid" name="f_tamount[]" value="'.$amnt.' " readonly
                                        class="form-control" placeholder="Enter Amount">
                                </div>
                            </div>
                
                            <div class="col-lg-2" style="background-color:white">
                                <div class="form-group">
                                    <label for="freq" style="">Frequency</label>
                                    <input type="tel" id="ffreqid" name="f_freq[]" value="'.$frequency.'" readonly
                                        class="form-control" placeholder="Frequency">
                                </div>
                            </div>
                
                            <div class="col-lg-1" style="background-color:white">
                                <div class="form-group">
                                    <label for="weig" style="">Weightage</label>
                                    <input type="tel" id="fweigid" value="'.$weight_cent.'" name="f_weig[]" onkeyup="" readonly
                                        class="form-control" placeholder="in %">
                                </div>
                            </div>
                
                            <div class="col-lg-2" style="background-color:white;width:180px">
                                <div class="form-group">
                                    <label for="tstd" style="">Tr. Start Date</label>
                                    <input type="datetime-local" id="tstdid" name="f_tstd[]" value="'.$start_time.'" readonly
                                        class="form-control" style="width:150px">
                                </div>
                            </div>
                
                            <div class="col-lg-2" style="background-color:white;width:180px;">
                                <div class="form-group">
                                    <label for="tend" style=";">Tr.End Date</label>
                                    <input type="datetime-local" id="tendid" name="f_tend[]" value="'.$end_time.'" readonly
                                        class="form-control" style="width:150px">
                                </div>
                            </div>
    
                        </div>
                    </div>
                
                </div>
                </div>
             ';
             
            $sql0=mysqli_query($con,"SELECT * FROM `target_achieved` WHERE tar_dtls_id='$tar_dtls_id'");
            if (mysqli_num_rows($sql0) > 0) {
            while($result0= mysqli_fetch_assoc($sql0)){
                $a=$result0['id'];
                $qnty=$result0['qnty'];
                $amnt=$result0['amnt'];
                $uom=$result0['uom'];
                $date=$result0['date'];
                $ach_cent=$result0['ach_cent'];
                $wt_ach_cent=$result0['wt_ach_cent'];
                
                echo'
                <div class="row " >
                <div class="input_fields_wrap"  >
                    <input type="text" name="achived_id" value="'.$a.'" readonly><input type="text" name="target_detls_id_f[]" value="'.$tar_dtls_id.'"  readonly> 
                <div class="col-lg-12 ">
                <div class="row " >
                
                    <div class="col-lg-2" style="background-color:white">
                        <div class="form-group">
                            <label for="Targeta" style="">Ach. Amount</label>
                            <input type="tel" id="aamid" onkeyup="" name="" value="'.$amnt.'" class="form-control amnt"
                                readonly>
                        </div>
                    </div>
                
                
                    <div class="col-lg-2" style="background-color:white;padding:0px">
                        <div class="form-group">
                            <label for="tend" style=""> Date</label>
                            <input type="datetime-local" id=""  name="" value="'.$date.'" class="form-control" style="width:"  readonly>
                        </div>
                    </div>
                
                    <div class="col-lg-2" style="background-color:white">
                        <div class="form-group">
                            <label for="weig" style="">Achivment</label>
                            <input type="tel" id=""  value="'.$ach_cent.'" name="" onkeyup=""
                                class="form-control fach"  readonly>
                        </div>
                    </div>
                
                    <div class="col-lg-2" style="background-color:white">
                        <div class="form-group">
                            <label for="weig" style="">Weightage Achievement %</label>
                            <input type="tel" id="" onkeyup="" value="'.$wt_ach_cent.'" name="" 
                                class="form-control fwtach"  readonly>
                        </div>
                    </div>
                </div>
                </div>

    
                </div>
                </div>';
            }
            echo'  <div class="col-lg-12 container">
            <div class="row  row-to-clone" >
            
                <div class="col-lg-2" style="background-color:white">
                    <div class="form-group">
                        <label for="Targeta" style="">Ach. Amount</label>
                        <input type="tel" id="aamid" onkeyup="f_ach_amount_sum()" name="amnt[]" value="" class="form-control amnt"
                            placeholder="Enter Amount">
                    </div>
                </div>
            
            
                <div class="col-lg-2" style="background-color:white;padding:0px">
                    <div class="form-group">
                        <label for="tend" style=""> Date</label>
                        <input type="datetime-local" id=""  name="f_ach_date[]" value="" class="form-control" style="width:">
                    </div>
                </div>
            
                <div class="col-lg-2" style="background-color:white">
                    <div class="form-group">
                        <label for="weig" style="">Achivment</label>
                        <input type="tel" id="" onkeyup="f_ach_sum()" value="" name="f_achiv[]" onkeyup=""
                            class="form-control fach">
                    </div>
                </div>
            
                <div class="col-lg-2" style="background-color:white">
                    <div class="form-group">
                        <label for="weig" style="">Weightage Achievement %</label>
                        <input type="tel" id="" onkeyup="f_wt_ach_sum()" value="" name="f_wt_ach_cent[]" 
                            class="form-control fwtach">
                    </div>
                </div>
            
                <div class="col-lg-2" style="background-color:white">
                <div class="form-group">
                    <button  onclick="cloneRow()" class="btn btn-primary btn-xs  add-field"   style="margin-top:23px;white-space: nowrap;">+</button>
                    <button class="btn btn-primary btn-xs remove-field" style="margin-top:25px ;white-space: nowrap;">Remove</button>
                    
                </div>
            </div>
            
            </div>
            </div>';
            break;
        }
             }
             }
        }
    }

?>



                </div>
                <!-- /#page-wrapper -->
                <div class="row sub">
                    <div class="col-lg-12" style="text-align:center">
                        <div class="col-lg-10">
                            <h4 class="errordiv " id="errstr" style="color:red"></h4>
                        

                        </div>

                        <div class="col-lg-2">
                            <button type="submit" name="submit" class="btn btn-primary btn-xxs " onsubmit="return valid()" id="sub1" style="margin:10px;">submit</button>
                    
                        </div>

                    </div>
                </div>

                </form>
        </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->



<!-- code for clone of add field  -->
<script>

$(document).on('click', '.add-field', function() {
  var $field = $(this).closest('.row-to-clone');
  var $clone = $field.clone();
  $clone.find('input').val('');
  $field.after($clone);
});

// Remove field
$(document).on('click', '.remove-field', function() {
  var $field = $(this).closest('.row-to-clone');
  if ($('.container .row-to-clone').length > 1) {
    $field.remove();
  }
  else{
    alert("You cannot remove this field");
  }
});

</script>



<!-- this script for validaiton  -->
<script type="text/javascript">
function valid(){

    var loc = <?php echo $tar_cat; ?>;


        var p_ach_qty = document.querySelectorAll("input[name='p_ach_qty[]']");
        var p_ach_uom = document.querySelectorAll("input[name='p_ach_uom[]']");
        var p_ach_date = document.querySelectorAll("input[name='p_ach_date[]']");
        var p_ach = document.querySelectorAll("input[name='p_ach[]']");
        var p_wt_ach_cent = document.querySelectorAll("input[name='p_wt_ach_cent[]']");
        
        var amnt = document.querySelectorAll("input[name='amnt[]']");
        var f_ach_date = document.querySelectorAll("input[name='f_ach_date[]']");
        var f_achiv = document.querySelectorAll("input[name='f_achiv[]']");
        var f_wt_ach_cent = document.querySelectorAll("input[name='f_wt_ach_cent[]']");

if (loc == 1 || loc == 4) {

    for (var i = 0; i < p_ach_qty.length; i++) {
            var input = p_ach_qty[i];
            var input2 = p_ach_uom[i]; 
            var input3 = p_ach_date[i]; 
            var input4 = p_ach[i]; 
            var input5 = p_wt_ach_cent[i]; 

    if (input.value.trim() === '') {
        $(input).focus();
        $("#errstr").text("! Achievement Quantity is Required");
        $(".errordiv").show().delay(4000).fadeOut();
        return false;
    }
    else if (input2.value.trim() === '') {
        $(input2).focus();
        $("#errstr").text("! Achievement UOM is Required");
        $(".errordiv").show().delay(4000).fadeOut();
        return false;
    }
    else if (input3.value.trim() === '') {
        $(input3).focus();
        $("#errstr").text("! Achivment Date is Required");
        $(".errordiv").show().delay(4000).fadeOut();
        return false;
    }
    else if (input4.value.trim() === '') {
        $(input4).focus();
        $("#errstr").text("!  Achievement % is Required");
        $(".errordiv").show().delay(4000).fadeOut();
        return false;
    } 
    else if (input5.value.trim() === '') {
        $(input5).focus();
        $("#errstr").text("! Weightage Achievement % is Required");
        $(".errordiv").show().delay(4000).fadeOut();
        return false;
    } 

}
}

if (loc == 2 || loc == 4) {

    for (var i = 0; i < amnt.length; i++) {
            var input = amnt[i];
            var input2 = f_ach_date[i]; 
            var input3 = f_achiv[i]; 
            var input4 = f_wt_ach_cent[i]; 

    if (input.value.trim() === '') {
        $(input).focus();
        $("#errstr").text("! amnt is Required");
        $(".errordiv").show().delay(4000).fadeOut();
        return false;
    }
    else if (input2.value.trim() === '') {
        $(input2).focus();
        $("#errstr").text("! Date is Required");
        $(".errordiv").show().delay(4000).fadeOut();
        return false;
    }
    else if (input3.value.trim() === '') {
        $(input3).focus();
        $("#errstr").text("! Achivment is Required");
        $(".errordiv").show().delay(4000).fadeOut();
        return false;
    }
    else if (input4.value.trim() === '') {
        $(input4).focus();
        $("#errstr").text("! Weightage Achievement % is Required");
        $(".errordiv").show().delay(4000).fadeOut();
        return false;
    }
  

}
}

}
</script> 



<!-- code for total sum calculation -->
<script>
    window.addEventListener('load', function() { ach_amount_sum();ach_sum(); ach_wai_sum(); f_ach_amount_sum();f_ach_sum();f_wt_ach_sum();});
    function ach_amount_sum() {
    const inputs =document.querySelectorAll(".achsum");
    let total = 0;
    inputs.forEach(function(input) {
    var value = parseFloat(input.value) || 0;
    total += value;
    document.getElementById('total_ach_qty').value = total;
});
}
    function ach_sum() {
    const inputs1 =document.querySelectorAll(".ach");
    let total1 = 0;
    inputs1.forEach(function(input) {
    var value = parseFloat(input.value) || 0;
    total1 += value;
    document.getElementById('total_ach').value = total1;
});
}
function ach_wai_sum() {
    const inputs2 =document.querySelectorAll(".wach");
    let total2 = 0;
    inputs2.forEach(function(input) {
    var value = parseFloat(input.value) || 0;
    total2 += value;
    document.getElementById('total_wai_achivment').value = total2;
});
}
function f_ach_amount_sum() {
    const inputs3 =document.querySelectorAll(".amnt");
    let total3 = 0;
    inputs3.forEach(function(input) {
    var value = parseFloat(input.value) || 0;
    total3 += value;
    document.getElementById('total_f_ach_achivment').value = total3;
});
}
function f_ach_sum() {
    const inputs4 =document.querySelectorAll(".fach");
    let total4 = 0;
    inputs4.forEach(function(input) {
    var value = parseFloat(input.value) || 0;
    total4 += value;
    document.getElementById('total_f_ach_Weightage').value = total4;
});
}
function f_wt_ach_sum() {
    const inputs5 =document.querySelectorAll(".fwtach");
    let total5 = 0;
    inputs5.forEach(function(input) {
    var value = parseFloat(input.value) || 0;
    total5 += value;
    document.getElementById('total_f_wai_achivment').value = total5;
});
}
</script>




    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

</body>

</html>