<?php require_once('../auth.php'); ?>



<?php require_once('../config.php');



   include_once('../workflownotif.php');



   // require_once('function.php')



   error_reporting(0);



    ?>



<?php



   $erpid = $_SESSION['ERP_SESS_ID'];



   



   $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$erpid'");



   



   $res = mysqli_fetch_object($qry);



   



   $m_ref = $res->mstr_ref_id;



   



   if($m_ref == 0)



   {



    $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.id=y.emp_name AND y.department_id=k.id AND y.location_id=z.id AND x.id='$erpid'");



   } 



   else 



   {



    $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=k.id AND y.location_id=z.id  AND y.ref_id='$m_ref'");



   }



   $afmstrdata =mysqli_fetch_object($ftchmstrdata);



   $get_adminvalue=$user='';



   if ( ($afmstrdata->loc_type=="office"))



   {



    $get_adminvalue =$_SESSION['ERP_SESS_ID']; 



    }



   if ($afmstrdata->loc_type=="project")



   {



     $user=$_SESSION['ERP_SESS_ID'];



   }



  $approved_on = date('Y-m-d H:i:s');



if (isset($_POST['approve_btn'])  && (isset($_POST['Present'])||isset($_POST['FirstHalf'])|| isset($_POST['SecondHalf'])!="" )) 



{



  $getid= $_POST['id'];



  $dpr_date= $_POST['pdate'];



  $created_by= $_POST['created_by'];



    $query =mysqli_query($con, "UPDATE `coll_dpr` set `status`='1' ,`by_Approve_ID`='".$_SESSION['ERP_SESS_ID']."',`approve_reason`='".$_POST['reason_approve']."' ,`approval_date`='$approved_on' WHERE `status`!='3' AND dpr_date='".$_POST['pdate']."' AND created_by='".$_POST['created_by']."' ");



    $sqls=mysqli_query($con,"SELECT * FROM coll_dpr where id='".$_POST['id']."' ");



    $data=mysqli_fetch_object($sqls);



    $created_id=$data->created_by;
         $qrys = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$created_id'");
          $ress = mysqli_fetch_object($qrys);
            $m_refs = $ress->mstr_ref_id;
           if($m_refs == 0){
           $ftchmstrdata = mysqli_query($con,"SELECT y.`id`, y.`location_id`, y.`department_id`, y.`dept_head` FROM `mstr_emp` x, `hr_employee_service_register` y WHERE x.`id` = y.`emp_name` AND x.`id` = '$created_id'");
            }else{ 
           $ftchmstrdata = mysqli_query($con,"SELECT y.`id`, y.`location_id`, y.`department_id`, y.`dept_head` FROM `mstr_emp` x, `hr_employee_service_register` y WHERE x.`mstr_ref_id` = y.`ref_id` AND y.`ref_id` = '$m_refs'");
                }
            $afmstrdata = mysqli_fetch_object($ftchmstrdata);
            $emp_srvc_reg_id = $afmstrdata->id;
            $location = $afmstrdata->location_id;
            $dept_id = $afmstrdata->department_id;
            $dept_head = $afmstrdata->dept_head;


    $pdate=$data->dpr_date;



    $query_user_reviews = mysqli_query($con, "UPDATE `coll_dpr_admin_review` set `read_status`='1'  WHERE `dpr_id` = '".$_POST['id']."' AND `userID`='admin' " );



if(isset($_POST['Present']) && $_POST['Present'] == 'Present') {



    $sss = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `in_status`='1' , `in_app_status`='1' , `out_status`='1' , `out_app_status`='1' WHERE mstr_emp_id='$created_id' AND pdate='$pdate' ");



               }



               if(isset($_POST['FirstHalf']) && $_POST['FirstHalf'] == 'FirstHalf') {



    $sss = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `in_status`='1' , `in_app_status`='1' WHERE mstr_emp_id='$created_id' AND pdate='$pdate' ");



               }



               if(isset($_POST['SecondHalf']) && $_POST['SecondHalf'] == 'SecondHalf') {



    $sss = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `out_status`='1' , `out_app_status`='1' WHERE mstr_emp_id='$created_id' AND pdate='$pdate' ");



               }   
 $check_leave = mysqli_query($con, "SELECT x.dated as h_date, y.dated as a_date FROM hr_holidays z INNER JOIN hr_common_holidays x ON z.unique_id = x.unique_id LEFT JOIN hr_addional_holidays y ON z.id = y.holiday_id LEFT JOIN hr_location w ON w.id = z.office WHERE (x.dated = '$pdate' OR y.dated = '$pdate') AND z.office = '$location'");
                         $check_row = mysqli_num_rows($check_leave);
                         $dayOfWeek = date('w', strtotime($pdate));
                         if ($dayOfWeek == '0' || $check_row != '0') {
                             include_once("dpr_cl.php");
                         }


         $abc=mysqli_query($con,"SELECT x.*, y.* FROM  api_sur_upstoppage x, api_user_location y WHERE y.user_id=x.emp_id AND y.date='$pdate' AND y.user_id='$created_id'");



    $def=mysqli_fetch_object($abc);



    $lat=$def->upstoppage_lat;



    $long=$def->upstoppage_lng;



    $sst = mysqli_query($con, "UPDATE `api_sur_upstoppage` SET `status`='2'  WHERE emp_id='$created_by' AND upstoppage_lat='$lat' AND upstoppage_lng='$long'");



     $amount = "";



    $created = $get_adminvalue ;



    $apprv_id = $data->created_by;



    $msg = "Your DPR Request is Approved By ".$_SESSION['ERP_SESS_FULLNAME'] ." for DATE ". $pdate;



    $page_url = "collection/view_col_dpr.php";



    sendWfnotification($con,$msg,$getid,"Approve Message","",$amount,$apprv_id,$page_url,$created);



    if(($_GET['ex']=='1'))



      {



       echo '<script>location.href="../approvals/pendingapprovals.php"</script>';



      }



      elseif (($_GET['searchdpr']==NULL)){    



       echo '<script>location.href="view_col_dpr.php"</script>';



               }



      else{



       echo '<script>history.go(-2)</script>';



          }



}

if (isset($_POST['approve_btn_aftrp'])) 



{



  $getid= $_POST['id'];



  $dpr_date= $_POST['pdate'];



  $created_by= $_POST['created_by'];

    $query =mysqli_query($con, "UPDATE `coll_dpr` set `status`='1' ,`by_Approve_ID`='".$_SESSION['ERP_SESS_ID']."',`approve_reason`='".$_POST['reason_approve_aftrp']."',`approval_date`='$approved_on',`apprv_type`='1' WHERE `status`!='3' AND dpr_date='".$_POST['pdate']."' AND created_by='".$_POST['created_by']."' ");


    // $query =mysqli_query($con, "UPDATE `coll_dpr` set `status`='1' ,`by_Approve_ID`='".$_SESSION['ERP_SESS_ID']."',`approve_reason`='".$_POST['reason_approve_aftrp']."',`approval_date`='$approved_on' WHERE `status`!='3' AND dpr_date='".$_POST['pdate']."' AND created_by='".$_POST['created_by']."' ");



    $sqls=mysqli_query($con,"SELECT * FROM coll_dpr where id='".$_POST['id']."' ");



    $data=mysqli_fetch_object($sqls);



    $created_id=$data->created_by;



    $pdate=$data->dpr_date;



    $query_user_reviews = mysqli_query($con, "UPDATE `coll_dpr_admin_review` set `read_status`='1'  WHERE `dpr_id` = '".$_POST['id']."' AND `userID`='admin' " );  

         $abc=mysqli_query($con,"SELECT x.*, y.* FROM  api_sur_upstoppage x, api_user_location y WHERE y.user_id=x.emp_id AND y.date='$pdate' AND y.user_id='$created_id'");



    $def=mysqli_fetch_object($abc);



    $lat=$def->upstoppage_lat;



    $long=$def->upstoppage_lng;



    $sst = mysqli_query($con, "UPDATE `api_sur_upstoppage` SET `status`='2'  WHERE emp_id='$created_by' AND upstoppage_lat='$lat' AND upstoppage_lng='$long'");



     $amount = "";



    $created = $get_adminvalue ;



    $apprv_id = $data->created_by;



    $msg = "Your DPR Request is Approved By ".$_SESSION['ERP_SESS_FULLNAME'] ." for DATE ". $pdate;



    $page_url = "collection/view_col_dpr.php";



    sendWfnotification($con,$msg,$getid,"Approve Message","",$amount,$apprv_id,$page_url,$created);



    if(($_GET['ex']=='1'))



      {



       echo '<script>location.href="../approvals/pendingapprovals.php"</script>';



      }



      elseif (($_GET['searchdpr']==NULL)){    



       echo '<script>location.href="view_col_dpr.php"</script>';



               }



      else{



       echo '<script>history.go(-2)</script>';



          }



}



if (isset($_POST['review_btn'])) //for admin



{



   $getid= $_POST['id'];



   $dpr_date= $_POST['pdate'];



   $created_by= $_POST['created_by'];



   $query1 =mysqli_query($con, "UPDATE `coll_dpr` set `status`='2' WHERE `status`='0' AND  `dpr_date`='".$_POST['pdate']."' AND created_by='".$_POST['created_by']."' ");



  $sqls=mysqli_query($con,"SELECT * FROM coll_dpr where id='".$_POST['id']."' ");



    $data=mysqli_fetch_object($sqls);



    $created_id=$data->created_by;



    $pdate=$data->dpr_date;



     $query_user_review = mysqli_query($con, "UPDATE `coll_dpr_admin_review` set `read_status`='1'  WHERE dpr_id = '".$_POST['id']."' AND userID='user' " );



  



   $review_qry = mysqli_query($con,"INSERT INTO coll_dpr_admin_review(dpr_id,Reviewby,Reviewmsg,userID) VALUES ('".$_POST['id']."', '".$_SESSION['ERP_SESS_ID']."', '".$_POST['comment_review']."', 'admin') ");



  $amount = "";



  $created = $get_adminvalue ;



  $apprv_id = $data->created_by;



  $msg = "Your DPR Request for Date ". $pdate  ." is Reviewed By ".$_SESSION['ERP_SESS_FULLNAME'] ." ";



  $page_url = "collection/view_col_dpr.php";



  sendWfnotification($con,$msg,$getid,"Recheck Message","",$amount,$apprv_id,$page_url,$created);



  if(($_GET['ex']=='1'))



      {



       echo '<script>location.href="../approvals/pendingapprovals.php"</script>';



      }



   elseif (($_GET['searchdpr']==NULL) && ($review_qry==true)){    



  echo '<script>location.href="view_col_dpr.php"</script>';



   } else{



      echo '<script>history.go(-2)</script>';



   }



      // if ($review_qry==true) {



      //  echo "<script>window.location.href = 'view_col_dpr.php';</script>";



      // }



          



}







if (isset($_POST['review_user_submit'])) //for user



{



  $getid= $_POST['main_user'];



  $dpr_date= $_POST['pdate'];



  $created_by= $_POST['created_by'];



   $query1 =mysqli_query($con, "UPDATE `coll_dpr` set `status`='0' WHERE `status`='2' AND  `dpr_date`='".$_POST['pdate']."' AND created_by='".$_POST['created_by']."' ");







     $updt_read_sts = mysqli_query($con, "UPDATE `coll_dpr_admin_review` set `read_status`='1'  WHERE `dpr_id` = '".$_POST['main_user']."' AND `userID`='admin' " );







     $review_user_qry = mysqli_query($con,"INSERT INTO coll_dpr_admin_review(dpr_id,Reviewby,Reviewmsg,userID) VALUES ('".$_POST['main_user']."', '".$_SESSION['ERP_SESS_ID']."', '".$_POST['user-review']."', 'user') ");



 $sqls=mysqli_query($con,"SELECT * FROM coll_dpr where id='".$_POST['main_user']."' ");



    $data=mysqli_fetch_object($sqls);



    $created_id=$data->created_by;



    $pdate=$data->dpr_date;



$ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='8' AND (x.location_id='1'||x.location_id='2'||x.location_id='3') UNION (SELECT y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='8' AND (x.location_id='1'||x.location_id='2'||x.location_id='3'))");



while($rows = mysqli_fetch_object($ftchmstrdata))



{



$get_data[] = $rows->empID;



}



$frstapprvr= implode(",",$get_data);







     $amount = "";



         $apprv_id = $frstapprvr;



         $created = $data->created_by;



         $pdate=$data->dpr_date;



               $msg = "This DPR Request is Replayed By ".$_SESSION['ERP_SESS_FULLNAME'] ." for DATE ".  $pdate  ." " ;



         $page_url = "collection/view_col_dpr.php";



         sendWfnotification($con,$msg,$getid,"Recheck Message","",$amount,$apprv_id,$page_url,$created_id);







if(($_GET['ex']=='1'))



      {



       echo '<script>location.href="../approvals/pendingapprovals.php"</script>';



      }



elseif (($_GET['searchdpr']==NULL)&&($review_user_qry==true)){    



   echo '<script>location.href="view_col_dpr.php"</script>';



}  else{



      echo '<script>history.go(-2)</script>';



   } 







}







if (isset($_POST['cancel_btn'])) 



{

 $getid= $_POST['id'];



    $dpr_date= $_POST['pdate'];



    $created_by= $_POST['created_by'];



    $query =mysqli_query($con, "UPDATE `coll_dpr` set `status`='3' ,`by_Approve_ID`='".$_SESSION['ERP_SESS_ID']."',`approve_reason`='".$_POST['reason_cancel']."',`approval_date`='$approved_on' WHERE  dpr_date='".$_POST['pdate']."' AND created_by='".$_POST['created_by']."' ");



    $sqls=mysqli_query($con,"SELECT * FROM coll_dpr where id='".$_POST['id']."' ");



    $data=mysqli_fetch_object($sqls);



    $created_id=$data->created_by;



    $pdate=$data->dpr_date;



    // $sss = mysqli_query($con, "UPDATE `hr_attendance_mstr` SET `in_status`='1' , `in_app_status`='5' WHERE mstr_emp_id='$created_id' AND pdate='$pdate' ");







    $query_user_reviews = mysqli_query($con, "UPDATE `coll_dpr_admin_review` set `read_status`='1'  WHERE `dpr_id` = '".$_POST['id']."' AND `userID`='admin' " );



 $amount = "";



 $created = $get_adminvalue ;



$apprv_id = $data->created_by;



$msg = "Your DPR Request is Rejected By ".$_SESSION['ERP_SESS_FULLNAME'] ." for DATE ". $pdate  ." " ;



$page_url = "collection/view_col_dpr.php";



sendWfnotification($con,$msg,$getid,"Reject Message","",$amount,$apprv_id,$page_url,$created);



if(($_GET['ex']=='1'))



      {



       echo '<script>location.href="../approvals/pendingapprovals.php"</script>';



      }



elseif (($_GET['searchdpr']==NULL)){    



echo '<script>location.href="view_col_dpr.php"</script>';



} else{



      echo '<script>history.go(-2)</script>';



   }   





}



   ?>



<!DOCTYPE html>



<html lang="en">



   <head>



      <meta charset="utf-8">



      <meta http-equiv="X-UA-Compatible" content="IE=edge">



      <meta name="viewport" content="width=device-width, initial-scale=1">



      <title>Collection DPR Approval: Suryam Group</title>



      <!-- Bootstrap Core CSS -->



      <link href="../css/bootstrap.min.css" rel="stylesheet">



      <link rel="stylesheet" type="text/css" href="../css/custom-menu.css">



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



      <!-- jQuery -->



      <script src="../js/jquery.min.js"></script>



      <!-- Bootstrap Core JavaScript -->



      <script src="../js/bootstrap.min.js"></script>



      <link rel="shortcut icon" href="../images/favicon.png" />



      <!--Clock-->



      <script src="../js/clock.js" type="text/javascript"></script>



      <!--//Clock-->



      <script>



         $(document).ready(function() { 



           startclock ();



         })



      </script>



      <script>



         function myPopup(myURL, title, myWidth, myHeight) {



            var left = (screen.width - myWidth) / 2;         



            var top = (screen.height - myHeight) / 4;



            var myWindow = window.open(myURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width=' + myWidth + ', height=' + myHeight + ', top=' + top + ', left=' + left);



         }



         



      </script>



<style type="text/css">



  #map-layer {



  max-width: 250px;



  min-height: 250px;



  position: relative;



}</style>



   </head>



   <body>



      <div id="wrapper">



         <!-- Navigation -->



         <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">   



            <?php require_once('../header.php'); // include Header Portion ?>



            <?php require_once('../menu.php'); // include Menu Portion ?>



         </nav>



         <div id="page-wrapper">



            <section class="top-sec">



               <div class="row">



                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">



                    <center> <h4 class="alert-success p-3"><b>COLLECTION DPR APPROVAL</b></h4> </center>



                  </div>



                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right mb-2">

                     <button onClick='location.href="view_col_dpr.php"' class="btn btn-warning btn-xs">Back to Profile</button>





                  </div>



               </div>



               <?php  



                  $id=$_GET['id'];



                  $created_by=$_GET['created_by'];



                  $ldate=$_GET['pdate'];



                  $getDt=mysqli_query($con,"SELECT * FROM coll_dpr WHERE `created_by`='$created_by' AND `dpr_date`='$ldate' ");



                  $mygetDt=mysqli_fetch_object($getDt);



                  $apprv_by_name = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$mygetDt->created_by."' ");



                  $fetch_apprv_name=mysqli_fetch_object($apprv_by_name);



                  $result2 = mysqli_query($con,"SELECT x.* FROM `api_user_punchin` x WHERE  x.`date`='".$ldate."' AND   x.`user_id`='".$created_by."'");



                   $fetch2= mysqli_fetch_object($result2);



                  $result3 = mysqli_query($con,"SELECT x.* FROM `api_user_phone_details` x WHERE  x.`date`='".$ldate."' AND  x.`user_id`='".$created_by."'");



                  $fetch3= mysqli_fetch_object($result3);



                  



                  ?>



               <div class="row">







                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">



                     <div class="panel tabbed-panel panel-danger">



                        <div class="panel-heading clearfix">



                           <div class="panel-title pull-left">



                              <h4 class="modal-title mt-2"><b><?php echo $fetch_apprv_name->fullname." (".$ldate.")";?></b> </h4>

                             <?php if($mygetDt->apprv_type=='1'){?><p style="text-align:right;"><b>DPR approved after attendance  processing, So your Attendance is marked as absent in ERP.</b></p><?php } ?>

                           </div>



                        </div>



                        <div class="panel-body">



                           <div class="tab-content">



                              <div class="tab-pane fade in active">



                                   <?php



                                $xyz=mysqli_query($con,"SELECT a.*,h.pname,i.spname FROM `coll_dpr` a, `mstr_emp` g ,`prj_project` h,`prj_subproject` i WHERE a.`created_by`= g.`id` AND a.`projectID`=h.`id` AND a.`subprojectID`=i.`id` AND  a.`created_by`='$mygetDt->created_by' AND   a.`dpr_date`='$ldate'  ORDER BY a.`id` DESC ");



                                    while($abc=mysqli_fetch_object($xyz)){



                                   ?> 







                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">



                                       <div class="bg-info form-row m-0 mb-2 pt-2 rounded-1">



                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">



                                             <div class="form-group">



                                                <label for="pono">Project Name: </label>



                                                <?php if(isset($abc->pname)){ echo $abc->pname;}?>



                                             </div>



                                          </div>



                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">



                                             <div cass="form-group">



                                                <label for="loa_date">Sub Project Name: </label>



                                                <?php if(isset($abc->spname)){ echo $abc->spname;}?>



                                             </div>



                                          </div>



                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">



                                             <div class="form-group">



                                                <label for="unit_value">Created date: </label>



                                                <?php if(isset($abc->created_on)){ echo $abc->created_on; } ?>



                                             </div>



                                          </div>



                                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">



                                             <div class="form-group">



                                                <label for="unit_value">Status: </label>



                                                <?php



                                                   if($abc->status==1){



                                                    echo "<b style='color:green;'>Approved</b>";



                                                   }



                                                   



                                                   if($abc->status==0){



                                                    echo "<b style='color:red;'>Pending</b>";



                                                   }



                                                   if($abc->status==2){



                                                    echo "<b style='color:blue;'>Review</b>";



                                                   }



                                                   if($abc->status==3){



                                                    echo "<b style='color:#5b6eb7;'>Rejected </b>";



                                                   }



                                                 ?>



                                             </div>



                                          </div>



                                         



                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">



                                             <div class="form-group">



                                                <label for="pono">Remarks: </label>



                                                <?php if(isset($abc->workdtls)){ echo $abc->workdtls;}?>



                                             </div>



                                          </div>



                                             <?php 



                                       $que = mysqli_query($con, "SELECT * FROM `coll_detail_dpr` WHERE `id`='$abc->id'");



                                       while ($res = mysqli_fetch_object($que)) { 



                                       ?>



                                      



                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">



                                             <div class="form-group">



                                                <label for="pono">Discussion With Whom: </label>



                                                <?php if(isset($res->mtwhm)){ echo $res->mtwhm;}?>



                                             </div>



                                          </div>



                                          <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">



                                             <div cass="form-group">



                                                <label for="loa_date">Discussion About What: </label>



                                                <?php if(isset($res->discussion)){ echo $res->discussion;}?>



                                             </div>



                                          </div>



                                     



                                    <?php } ?>



                                         </div>



                                       <div class="bg-dark m-0 mb-2 row">



                                           <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">



                                             <h4 class="fw-bolder">InTime</h4>



                                          </div>



                                          <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">



                                             <h4 class="fw-bolder">Photo Before Work</h4>



                                          </div>



                                           <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">



                                             <h4 class="fw-bolder">OutTime</h4>



                                          </div>



                                          <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">



                                             <h4 class="fw-bolder">Photo After Work</h4>



                                          </div>







                                       </div>



                                       <div class="row">



                                          <div class="clearfix"></div>



                                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">



                                              <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">



                                                <p class="fw-bolder"> <?php echo $abc->in_time;?></p>



                                             </div>



                                             <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">



                                                <?php 



                                                   if ($abc->bfrwrkpic != '') {



                                                   



                                                   ?>



                                                <a href="images/dpr/<?php echo $abc->bfrwrkpic; ?>" target="_blank">



                                                <img src="images/dpr/<?php echo $abc->bfrwrkpic; ?>" width="100px" height="100px">



                                                </a>



                                                <?php



                                                   }



                                                   



                                                   else



                                                   



                                                   {



                                                   



                                                   echo "No Image";



                                                   



                                                   }



                                                   



                                                              



                                                   



                                                   ?>



                                             </div>



                                             <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">



                                                <p class="fw-bolder"> <?php echo $abc->out_time;?></p>



                                             </div>



                                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">



                                                   <?php



                                                      if ($abc->aftrwrkpic != '') {



                                                      



                                                      ?>



                                                   <a href="images/dpr/<?php echo $abc->aftrwrkpic; ?>" target="_blank">



                                                   <img src="images/dpr/<?php echo $abc->aftrwrkpic; ?>" width="100px" height="100px">



                                                   </a>



                                                   <?php



                                                      }



                                                      



                                                        else



                                                      



                                                      {



                                                      



                                                        echo "No Image";



                                                      



                                                      }



                                                      



                                                      ?>



                                                </div>



                                          </div>







                                       </div>



                                    <?php 



                                  if($abc->prjproblemss!=''){



                                  ?>



                                       <div class="bg-danger m-0 mb-2 row">



                                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">



                                             <h4 class="fw-bolder">Having any payment related issue or material issue or any other problems</h4>



                                          </div>



                                       </div>



                                       <div class="row">



                                          <div class="clearfix"></div>



                                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">



                                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">



                                                <p class="fw-bolder"> <?php echo $abc->prjproblemss;?></p>



                                              </div>



                                          </div>



                                       </div>                                   



                                   <?php



                                      } 

                                    

                                      $created_on = date('Y-m-d', strtotime($abc->created_on));



                             $aset_dtls=mysqli_query($con,"SELECT aset_vehicle_report.*,coll_dpr.* FROM coll_dpr 



                           LEFT JOIN aset_vehicle_report ON coll_dpr.created_on = aset_vehicle_report.created_time 



                           WHERE aset_vehicle_report.date = '$ldate' AND aset_vehicle_report.updated_by = '$created_by' AND coll_dpr.created_on= '$abc->created_on' GROUP BY coll_dpr.created_on");                                 

                                         while($fect_dt=mysqli_fetch_object($aset_dtls)){



                                      ?>



                                       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">



                                        <div class="bg-info form-row m-0 mb-2 pt-2 rounded-1">



                                           <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">



                                             <div class="form-group">



                                                <label for="workdtls">Asset Number: </label>



                                                <?php if(isset($fect_dt->aset_no)){ echo $fect_dt->aset_no; } ?>



                                             </div>



                                           </div>



                                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">



                                             <div class="form-group">



                                                <label for="created_on">Asset Name: </label>



                                                <?php  echo $fect_dt->vname;  ?>



                                             </div>



                                           </div>



                                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">



                                             <div class="form-group">



                                                <label for="status">Total Reading: </label>



                                                <?php  echo $fect_dt->pr_reading;  ?>



                                             </div>



                                           </div>



                                           <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">



                                             <div class="form-group">



                                                <label for="created_on">Today's Reading: </label>



                                                <?php  echo $fect_dt->reading;  ?>



                                             </div>



                                           </div>
                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                               <div class="form-group">

                                                <label for="created_on">Today's Photo: </label>
                                                <?php
                                                   if ($fect_dt->today_image != '') {
                                                   ?>
                                                <a href="images/dpraset/<?php echo $fect_dt->today_image; ?>" target="_blank">
                                                <img src="images/dpraset/<?php echo $fect_dt->today_image; ?>" width="100px" height="100px">
                                                </a>
                                                <?php
                                                   }
                                                     else
                                                   {
                                                     echo "No Image";
                                                   }
                                                   ?>
                                             </div>
                                         </div>



                                         </div>



                                        </div>



                                        <?php



                                           } 

                                         }

                                        ?>



                                  </div>



                              

                              </div>



                           </div>



                        </div>



                     </div>



                  </div>            



               </div>



               <div class="row">



                  <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">



                     <h4 class="fw-bolder" style="color: #c54242;">Unavailability Times</h4>



                     <?php 



                        $intrnet=mysqli_query($con,"SELECT * FROM `api_user_internet_status` WHERE `user_id`='$mygetDt->created_by' AND `date`='$ldate' AND `remarks`!='' ");



                        while($internetdtls=mysqli_fetch_object($intrnet)){



                        ?>



                     <div class="row project_detail">



                        <!-- <div><?php echo $i; ?></div> -->



                        <div class="col-md-4"><b>From Time: </b> <?php echo $internetdtls->created_on;?></div>



                        <div class="col-md-4"><b>To Time: </b> <?php echo $internetdtls->ended_on;?></div>



                        <div class="col-md-4"><b>Time Taken: </b> <?php echo $internetdtls->time_gap; ?></div>



                        <div class="col-md-4"><b>Remarks: </b> <?php echo $internetdtls->remarks; ?></div>



                        <div class="col-md-4"><b>Activities: </b> <?php echo "INTERNET OFF"; ?></div>



                     </div>



                     <?php  } ?>



                     <?php 



                        $gps=mysqli_query($con,"SELECT * FROM `api_user_gps_status` WHERE `user_id`='$mygetDt->created_by' AND `date`='$ldate' AND gps='GPS OFF' AND `remarks`!='' ");



                        while($gpsdtls=mysqli_fetch_object($gps)){



                        ?>



                     <div class="row project_detail">



                        <!-- <div><?php echo $i; ?></div> -->



                        <div class="col-md-4"><b>From Time: </b> <?php echo $gpsdtls->created_on;?></div>



                        <div class="col-md-4"><b>To Time: </b> <?php echo $gpsdtls->ended_on;?></div>



                        <div class="col-md-4"><b>Time Taken: </b> <?php echo $gpsdtls->time_gap; ?></div>



                        <div class="col-md-4"><b>Remarks: </b> <?php echo $gpsdtls->remarks; ?></div>



                        <div class="col-md-4"><b>Activities: </b> <?php echo $gpsdtls->gps; ?></div>



                     </div>



                     <?php  } ?>



                     <h4 class="fw-bolder" style="color: #c54242;">Unplanned Stoppages</h4>



                     <?php 



                        $location=mysqli_query($con,"SELECT * FROM `api_user_location` WHERE `user_id`='$mygetDt->created_by' AND `date`='$ldate' AND `identified_stopage`!=''");



                        



                        while($mylocation=mysqli_fetch_object($location)){



                        ?>



                     <div class="row project_detail">



                        <div class="col-md-4"><b>From Time: </b> <?php echo $mylocation->created_on;?></div>



                        <div class="col-md-4"><b>To Time: </b> <?php echo $mylocation->end_time;?></div>



                        <div class="col-md-4"><b>Time Taken: </b> <?php echo $mylocation->time_taken; ?></div>



                        <div class="col-md-4"><b>Stoppage Type: </b> <?php echo $mylocation->stopage_type; ?></div>



                        <div class="col-md-4"><b>Stoppage Name: </b> <?php echo $mylocation->identified_stopage; ?></div>



                        <div class="col-md-4"><b>Purpose: </b> <?php echo $mylocation->stopage_purpose; ?></div>



                        <?php if($mylocation->stopage_type == 'Official'){?>



                        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#myModal<?=$mylocation->id?>">Update</button>



                        <?php 



                           }



                           ?>



                     </div>



                     <div class="modal fade" id="myModal<?=$mylocation->id?>" role="dialog">



                        <form action="" class="row<?=$mylocation->id?>" method="post" id="myfrm<?=$mylocation->id?>">



                           <div class="modal-dialog modal-md">



                              <div class="modal-content">



                                 <div class="modal-header">



                                    <button type="button" class="close" data-dismiss="modal">&times;</button>



                                    <h4 class="modal-title">Highlight Unplanned Stoppage</h4>



                                 </div>



                                 <div class="modal-body">



                                    <div class="form-group col-md-8">



                                       <label for="email">Stoppage Name:</label>



                                       <input type="hidden" class="form-control" id="mypldate" name="mypldate" value="<?=$mylocation->date?>" readonly>



                                       <input type="text" name="stoppageName" class="form-control" id="stoppageName" value="<?=$mylocation->identified_stopage?>" required>



                                    </div>



                                    <div class="form-group col-md-4">



                                       <label for="email">Stoppage Type:</label>



                                       <select name="stoppageType" class="form-control" id="stoppageType" required>



                                          <option value="Official">Official</option>



                                          <option value="Personal">Non-Official</option>



                                       </select>



                                    </div>



                                    <div class="form-group col-md-12">



                                       <label for="email">Stoppage Purpose:</label>



                                       <textarea class="form-control" name="stoppagePurpose" id="stoppagePurpose" readonly><?=$mylocation->stopage_purpose?></textarea>



                                    </div>



                                    <div class="form-group col-md-6">



                                       <label for="email">Lattitude:</label>



                                       <input type="text" class="form-control" name="stoppageLat" id="stoppageLat" value="<?=$mylocation->latitude?>" readonly>



                                    </div>



                                    <div class="form-group col-md-6">



                                       <label for="email">Longitude:</label>



                                       <input type="text" class="form-control" name="stoppageLng" id="stoppageLng" value="<?=$mylocation->longitude?>" readonly>



                                    </div>



                                    <div class="text-right">



                                       <input type="hidden" class="form-control" name="id" value="<?=$mylocation->id?>" readonly>



                                       <input type="hidden" class="form-control" name="UserId" value="<?=$mylocation->user_id?>" readonly>



                                       <button type="submit" name="UpdateUPStoppage" class="btn btn-success" value="<?= $mylocation->id?>">Update</button>



                                    </div>



                                 </div>



                              </div>



                           </div>



                        </form>



                     </div>



                     <script type="text/javascript">



                        $(document).ready(function() {



                        $("#myfrm<?=$mylocation->id?>").submit(function(e) {



                          e.preventDefault();



                          $.ajax({



                            type: "POST",



                            url: "updt_stpge.php",



                            data: $('form.row<?=$mylocation->id?>').serialize(),



                            success: function(data) {



                              console.log(data);



                              $("#myModal<?=$mylocation->id?>").modal("hide");



                              $("#myfrm<?=$mylocation->id?>")[0].reset();



                                location.href="alldpr.php";



                            }



                          });



                        });



                        });



                     </script>



                     <?php  } ?>



                </div>



                     <?php 



                     define("API_KEY", "AIzaSyD2yKxsf9uvFjVs9CWeYN9BdI2ZtG3t6ls");



                     if(isset($_GET['created_by']))



                           {



                           $ldate=$_GET['pdate'];



                           $created_by=$_GET['created_by'];



                           $user_name=$_GET['name'];



                           }



                           else{



                           $ldate=date('Y-m-d');



                           $created_by=$_SESSION['ERP_SESS_ID'];



                           $user_name=$_SESSION['ERP_SESS_FULLNAME'];



                           }



                             $sql_phn="SELECT * FROM `api_user_phone_details` where `status`='1' and user_id='$created_by' and date='$ldate'";



                             $res_phn= mysqli_query($con,$sql_phn);



                             $row_phn = mysqli_fetch_assoc($res_phn);



                             $query2="SELECT * FROM `api_user_punchin` WHERE `user_id`='$created_by' and  `date`='$ldate' ";



                             $result2=mysqli_query($con , $query2);



                             $data2 = mysqli_fetch_assoc($result2);

                             $cc = count($data2);

                             $query_loc="SELECT * FROM `api_user_location` WHERE user_id='$created_by' and `date`='$ldate' and `status`='1'";



                             $result_loc=mysqli_query($con,$query_loc);



                             $query_loc2="SELECT * FROM `api_user_location` WHERE user_id='$created_by' and `date`='$ldate' and `status`='1'";



                             $result_loc2=mysqli_query($con , $query_loc2);



                             $data_loc2 = mysqli_fetch_array($result_loc2);



                         ?>



                  <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">



                     <?php



                                    $status2='';



                                    if ($cc == 0 || $data2->status=='0') 



                                     {



                                     echo  $status2="<center><h3><span class='btn btn-danger mr-2 mt-1'>NO</span></h3></center>";



                                     }



                                    else



                                     {



                                    echo  $status2="<center><h3><span class='btn btn-success mr-2 mt-1'>YES</span></h3></center>";



                                     }



                                     ?>



                         <a href="map.php?user_id=<?php echo $created_by; ?>&date=<?php echo $ldate; ?>&name=<?php echo $fetch_apprv_name->fullname;?>" style="text-decoration:none;" ><div id="map-layer"></div></a>



                  </div>



          </div>  







                  <?php 



                  $slid = $created_by;



               $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");



               $res = mysqli_fetch_object($qry);



               $m_ref = $res->mstr_ref_id;



               if($m_ref == 0){



                           $ftchmstrdata = mysqli_query($con,"SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND x.id='$slid'");



               } else {



                         $ftchmstrdata = mysqli_query($con,"SELECT x.id, x.fullname,y.id as srvcid,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, l.organisation, k.loc_type,z.dept_name FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND y.ref_id='$m_ref'");



                }



               $afmstrdata =mysqli_fetch_object($ftchmstrdata);



                $loc_id = $afmstrdata->location_id; 



                $dept_id = $afmstrdata->department_id;



                $location_type = $afmstrdata->loc_type;



                $curmonth = date('m');



                $lastmonth = date('m', strtotime('-1 month'));



                if ($curmonth == '01') {

                      $current_year = date('Y') - 1;

                  } else {

                      $current_year = date('Y');

                  } 



                // $unique_id= $dept_id.'-'.$location_type.'-'.$current_year.'-'.$lastmonth; 

                $ftchatdmonth = mysqli_query($con,"SELECT x.id, x.fyear, x.fmonth,y.unique_id FROM hr_attendance_appr_details x,hr_attendance_monthly_details y WHERE y.pyear='$current_year' AND y.pmonth='$lastmonth' AND y.mstr_id='$slid' AND y.pyear=x.fyear AND y.pmonth=x.fmonth AND x.hamd_req_id=y.unique_id AND (x.hr_actn='0' OR x.hr_actn='1') AND (x.f_actn='0' OR x.f_actn='1') AND (x.m_actn='0' OR x.m_actn='1') ORDER BY x.id DESC LIMIT 1");

               // $ftchatdmonth = mysqli_query($con,"SELECT id, fyear, fmonth FROM hr_attendance_appr_details WHERE hamd_req_id='$unique_id' AND (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1");



                $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);



               $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);



         if($ftchatdmonthrw>0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth !=NULL )



        {



          $month = $ftchatdmonthrs->fyear.'-'.$ftchatdmonthrs->fmonth;



          $month;



          $date = new DateTime($month);



          $date->modify('last day of this month');



          $ldt1 = $date->format('Y-m-d');



          $ldt = $ldt1;



        }



        else{



            $ldt = '2020-12-31';



        }



        // echo $ldt1;



        // echo $ldate;exit();



                 if($ldate>$ldt){



                     $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='8' AND (x.location_id='1'||x.location_id='2'||x.location_id='3') UNION (SELECT y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='8' AND (x.location_id='1'||x.location_id='2'||x.location_id='3'))");



                     while($rows = mysqli_fetch_object($ftchmstrdata))



                     {



                     $get_data[] = $rows->empID;



                     }   

// echo"SELECT * FROM coll_dpr where dpr_date='$ldate' AND created_by='$created_by' AND status!='3'  AND status!='1'";

                     $get_appv = mysqli_query($con,"SELECT * FROM coll_dpr where dpr_date='$ldate' AND created_by='$created_by' AND status!='3'  AND status!='1'");



                     $num_count=mysqli_num_rows($get_appv);



                     $appvstatus = mysqli_fetch_object($get_appv);



                    



                     $appfirstid=$get_data;



                    



                     



                     if((in_array($erpid,$appfirstid))&&($num_count>0)){



                     ?>

<div class="panel-body">

   <!-- Nav tabs -->

 <div class="nav nav-pills">
          <a class="btn btn-success" href="#tab_default1" role="button" data-toggle="tab" aria-expanded="false">Approve</a>
          <a class="btn btn-info" href="#tab_default2" role="button" data-toggle="tab" aria-expanded="false">Review</a>
          <a class="btn btn-danger" href="#tab_default3" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
       </div>

   <!-- Tab panes -->

   <div class="tab-content">

      <div class="tab-pane fade in active" id="tab_default1">

         <form method="post">

            <input type="hidden" name="id" value="<?php echo $mygetDt->id; ?>">

            <input type="hidden" name="pdate" value="<?php echo $mygetDt->dpr_date; ?>">

            <input type="hidden" name="created_by" value="<?php echo $mygetDt->created_by; ?>">

            <div class="col-lg-6">

               <div class="form-group">

                  <br>

                  <label for="pname">Message</label>

                  <textarea class="form-control" name="reason_approve" required></textarea>

                  <div class="col-lg-12" style="margin-top: 20px;">

                     <div class="col-lg-4">

                        <div class="form-group">

                           <label for="project">PLEASE SELECT ONE CHECKBOX <span>*</span></label>

                        </div>

                     </div>

                     <div class="col-lg-2">

                        <div class="form-group">

                           <input type="checkbox" name="Present" id="Present" value="Present" class="mai">

                           <label for="Present" style="font-size: 13px;color: coral;">Present</label>

                        </div>

                     </div>

                     <div class="col-lg-2">

                        <div class="form-group">

                           <input type="checkbox" name="FirstHalf" id="FirstHalf" value="FirstHalf" class="mai">

                           <label for="FirstHalf" style="font-size: 13px;color: coral;">FirstHalf</label>

                        </div>

                     </div>

                     <div class="col-lg-2">

                        <div class="form-group">

                           <input type="checkbox" name="SecondHalf" id="SecondHalf" value="SecondHalf" class="main">

                           <label for="SecondHalf" style="font-size: 13px;color: coral;">SecondHalf</label>

                        </div>

                     </div>

                  </div>

               </div>

               <?php if($app_first == '1') { ?>

               <button class="btn btn-success btn-xs" style="font-weight: bold;" name="sec_approve" type="submit">APPROVE</button>

               <?php } else { ?>

               <input type="submit" value="Approve" name="approve_btn" onclick="validateCheckboxes()" class="btn btn-success btn-md"/>

               <?php } ?>

               <script type="text/javascript">

                  $(document).ready(function() {

                    var checkboxes = document.querySelectorAll('input[type="checkbox"]');

                    checkboxes.forEach(function(checkbox) {

                      checkbox.addEventListener('click', function() {

                        checkboxes.forEach(function(otherCheckbox) {

                          if (otherCheckbox !== checkbox) {

                            otherCheckbox.checked = false;

                          }

                        });

                      });

                    });

                  });

               </script>

               <script>

                  function validateCheckboxes() {

                    var checkbox1 = document.getElementById("Present");

                    var checkbox2 = document.getElementById("FirstHalf");

                    var checkbox3 = document.getElementById("SecondHalf");

                    if (!checkbox1.checked && !checkbox2.checked && !checkbox3.checked) {

                      alert("Please select one checkbox");

                      return false;

                    } else {

                      return true;

                    }

                  }

               </script>

            </div>

         </form>

      </div>

      <div class="tab-pane fade in" id="tab_default2">

         <form method="post" action="">

            <input type="hidden" name="id" value="<?php echo $mygetDt->id; ?>">

            <input type="hidden" name="pdate" value="<?php echo $mygetDt->dpr_date; ?>">

            <input type="hidden" name="created_by" value="<?php echo $mygetDt->created_by; ?>">

            <div class="col-lg-6">

               <div class="form-group"><br>

                  <label for="pname">Message</label>

                  <textarea class="form-control" name="comment_review" required></textarea>

               </div>

               <input type="submit" value="Review" name="review_btn" class="btn btn-success btn-md"/>

            </div>

         </form>

      </div>

      <div class="tab-pane fade in" id="tab_default3">

         <form method="post" action="">

            <input type="hidden" name="id" value="<?php echo $mygetDt->id; ?>">

            <input type="hidden" name="pdate" value="<?php echo $mygetDt->dpr_date; ?>">

            <input type="hidden" name="created_by" value="<?php echo $mygetDt->created_by; ?>">

            <div class="col-lg-6">

               <div class="form-group"><br>

                  <label for="pname">Message</label>

                  <textarea class="form-control" name="reason_cancel" required></textarea>

               </div>

               <input type="submit" value="Cancel" name="cancel_btn" class="btn btn-success btn-md"/>

            </div>

         </form>

      </div>

   </div>

</div>
 <?php } 
     if ($mygetDt->status != '0' && $mygetDt->status != '2') {?>
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="panel-heading bg-dark">
                      <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approval Trail:</h5>
                   </div>
                   <!-- /.panel-heading -->
                   <div class="panel-body">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <div class="table-responsive">
                              <table class="table table-striped table-bordered table-hover">
                                 <thead>
                                    <tr class="bg-success">
                                       <th style="width: 73px;">Sl.NO</th>
                                       <th>Status</th>
                                       <th>By</th>
                                       <th>Date</th>
                                       <th>Message</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                   <?php 
                                $resultapp = mysqli_query($con,"SELECT status,approval_date,approve_reason from `coll_dpr` where id='$mygetDt->id'");
                                $a=1;
                                while($ftchappv = mysqli_fetch_object($resultapp)){
                                  ?> 
                                      <tr>
                                        <td><?=$a;?></td>
                                        <td class="text-warning2 fw-bolder"> 
                                              <?php 
                                                    if($ftchappv->status == '1'){
                                                     echo "<b style='color:green;'>Approved</b>";
                                                     }
                                                    
                                                    if($ftchappv->status == '3'){
                                                    echo "<b style='color:red;'>Rejected</b>";
                                                    }
                                              ?>    
                                        </td>
                                       <?php
                                          $apprv_by_name = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$mygetDt->by_Approve_ID."' ");
                                           $fetch_apprv_name=mysqli_fetch_object($apprv_by_name);
                                        ?>
                                        <td><?=$fetch_apprv_name->fullname;?></td>
                                        <td><?php if($mygetDt->approval_date!=NULL){ ?>
                                            <?php echo $mygetDt->approval_date;?>
                                            <?php } ?></td>
                                        <td><?=$mygetDt->approve_reason;?></td>
                                      </tr> 
                                    <?php 
                                    $a++;
                                    }
                                    ?>                           
                                 </tbody>
                              </table>
                           </div>
                        </div>
                    </div>
                  </div>
               <?php
                  }



                     $getreview = mysqli_query($con, "SELECT * FROM `coll_dpr_admin_review`  WHERE dpr_id='".$mygetDt->id."' ORDER BY dpr_id ASC");



                                        if ($getreview->num_rows>0) 



                                        {



                                        echo "<h3><u>Reviews</u></h3>";



                                        while ($fetchreview=mysqli_fetch_object($getreview)) 



                                            {



                                        $admin_user_name = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchreview->Reviewby."' ");



                                         $fetch_au_name = mysqli_fetch_object($admin_user_name);



                                          echo "<div class='row'><div class='col-md-3'><b>".$fetch_au_name->fullname.":</b></div> <div class='col-md-3'>".$fetchreview->Reviewmsg."</div> <div class='col-md-3'>".date("Y-m-d", strtotime($fetchreview->created_date))."</div></div> <br>";



                                                }



                                          



                                       if ($_SESSION['ERP_SESS_ID']==$user) //for user



                                        {



                                       if($mygetDt->status==2) 



                                        {



                                     ?>



                                    <form method="post">



                                    <input type="hidden" name="main_user" value="<?php echo $mygetDt->id; ?>">



                                    <input type="hidden" name="dpr_date" value="<?php echo $mygetDt->dpr_date;?>">



                                   <input type="hidden" name="created_by" value="<?php echo $mygetDt->created_by;?>">



                                    <textarea class="form-control" placeholder="Enter Review" name="user-review"></textarea>



                                    <input type="submit" name="review_user_submit" class="btn btn-success btn-md" value="Review Submit">



                                 </form>



                            <?php



                              }



                             }



                            }



                           }else{

                     $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='8' AND (x.location_id='1'||x.location_id='2'||x.location_id='3') UNION (SELECT y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='8' AND (x.location_id='1'||x.location_id='2'||x.location_id='3'))");



                     while($rows = mysqli_fetch_object($ftchmstrdata))



                     {



                     $get_data[] = $rows->empID;



                     }   

// echo"SELECT * FROM coll_dpr where dpr_date='$ldate' AND created_by='$created_by' AND status!='3'  AND status!='1'";

                     $get_appv = mysqli_query($con,"SELECT * FROM coll_dpr where dpr_date='$ldate' AND created_by='$created_by' AND status!='3'  AND status!='1'");



                     $num_count=mysqli_num_rows($get_appv);



                     $appvstatus = mysqli_fetch_object($get_appv);



                    



                     $appfirstid=$get_data;



                    



                     



                     if((in_array($erpid,$appfirstid))&&($num_count>0)){



                     ?>

<div class="panel-body">

   <!-- Nav tabs -->

 <div class="nav nav-pills">
          <a class="btn btn-success" href="#tab_default1" role="button" data-toggle="tab" aria-expanded="false">Approve</a>
          <a class="btn btn-info" href="#tab_default2" role="button" data-toggle="tab" aria-expanded="false">Review</a>
          <a class="btn btn-danger" href="#tab_default3" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
       </div>

   <!-- Tab panes -->

   <div class="tab-content">

      <div class="tab-pane fade in active" id="tab_default1">

         <form method="post">

            <input type="hidden" name="id" value="<?php echo $mygetDt->id; ?>">

            <input type="hidden" name="pdate" value="<?php echo $mygetDt->dpr_date; ?>">

            <input type="hidden" name="created_by" value="<?php echo $mygetDt->created_by; ?>">

            <div class="col-lg-6">

               <div class="form-group">

                  <br>

                  <label for="pname">Message</label>

                  <textarea class="form-control" name="reason_approve_aftrp" required></textarea>

               </div>

             <h5 class="fw-bolder text-danger">Attendance is already processed for this month, You can Still approve the DPR,But It will not Consider as Present Day.</h5>



               <?php if($app_first == '1') { ?>

               <button class="btn btn-success btn-xs" style="font-weight: bold;" name="sec_approve" type="submit">APPROVE</button>

               <?php } else { ?>

               <input type="submit" value="Approve" name="approve_btn_aftrp" onclick="validateCheckboxes()" class="btn btn-success btn-md"/>

               <?php } ?>

            </div>

         </form>

      </div>

      <div class="tab-pane fade in" id="tab_default2">

         <form method="post" action="">

            <input type="hidden" name="id" value="<?php echo $mygetDt->id; ?>">

            <input type="hidden" name="pdate" value="<?php echo $mygetDt->dpr_date; ?>">

            <input type="hidden" name="created_by" value="<?php echo $mygetDt->created_by; ?>">

            <div class="col-lg-6">

               <div class="form-group"><br>

                  <label for="pname">Message</label>

                  <textarea class="form-control" name="comment_review" required></textarea>

               </div>

               <input type="submit" value="Review" name="review_btn" class="btn btn-success btn-md"/>

            </div>

         </form>

      </div>

      <div class="tab-pane fade in" id="tab_default3">

         <form method="post" action="">

            <input type="hidden" name="id" value="<?php echo $mygetDt->id; ?>">

            <input type="hidden" name="pdate" value="<?php echo $mygetDt->dpr_date; ?>">

            <input type="hidden" name="created_by" value="<?php echo $mygetDt->created_by; ?>">

            <div class="col-lg-6">

               <div class="form-group"><br>

                  <label for="pname">Message</label>

                  <textarea class="form-control" name="reason_cancel" required></textarea>

               </div>

               <input type="submit" value="Cancel" name="cancel_btn" class="btn btn-success btn-md"/>

            </div>

         </form>

      </div>

   </div>

</div>









                     <?php } 
   if ($mygetDt->status != '0' && $mygetDt->status != '2') {?>
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="panel-heading bg-dark">
                      <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approval Trail:</h5>
                   </div>
                   <!-- /.panel-heading -->
                   <div class="panel-body">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <div class="table-responsive">
                              <table class="table table-striped table-bordered table-hover">
                                 <thead>
                                    <tr class="bg-success">
                                       <th style="width: 73px;">Sl.NO</th>
                                       <th>Status</th>
                                       <th>By</th>
                                       <th>Date</th>
                                       <th>Message</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                   <?php 
                                $resultapp = mysqli_query($con,"SELECT status,approval_date,approve_reason from `coll_dpr` where id='$mygetDt->id'");
                                $a=1;
                                while($ftchappv = mysqli_fetch_object($resultapp)){
                                  ?> 
                                      <tr>
                                        <td><?=$a;?></td>
                                        <td class="text-warning2 fw-bolder"> 
                                              <?php 
                                                    if($ftchappv->status == '1'){
                                                     echo "<b style='color:green;'>Approved</b>";
                                                     }
                                                    
                                                    if($ftchappv->status == '3'){
                                                    echo "<b style='color:red;'>Rejected</b>";
                                                    }
                                              ?>    
                                        </td>
                                       <?php
                                          $apprv_by_name = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$mygetDt->by_Approve_ID."' ");
                                           $fetch_apprv_name=mysqli_fetch_object($apprv_by_name);
                                        ?>
                                        <td><?=$fetch_apprv_name->fullname;?></td>
                                        <td><?php if($mygetDt->approval_date!=NULL){ ?>
                                            <?php echo $mygetDt->approval_date;?>
                                            <?php } ?></td>
                                        <td><?=$mygetDt->approve_reason;?></td>
                                      </tr> 
                                    <?php 
                                    $a++;
                                    }
                                    ?>                           
                                 </tbody>
                              </table>
                           </div>
                        </div>
                    </div>
                  </div>
               <?php
                  }
                     $getreview = mysqli_query($con, "SELECT * FROM `coll_dpr_admin_review`  WHERE dpr_id='".$mygetDt->id."' ORDER BY dpr_id ASC");



                                        if ($getreview->num_rows>0) 



                                        {



                                        echo "<h3><u>Reviews</u></h3>";



                                        while ($fetchreview=mysqli_fetch_object($getreview)) 



                                            {



                                        $admin_user_name = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchreview->Reviewby."' ");



                                         $fetch_au_name = mysqli_fetch_object($admin_user_name);



                                          echo "<div class='row'><div class='col-md-3'><b>".$fetch_au_name->fullname.":</b></div> <div class='col-md-3'>".$fetchreview->Reviewmsg."</div> <div class='col-md-3'>".date("Y-m-d", strtotime($fetchreview->created_date))."</div></div> <br>";



                                                }



                                          



                                       if ($_SESSION['ERP_SESS_ID']==$user) //for user



                                        {



                                       if($mygetDt->status==2) 



                                        {



                                     ?>



                                    <form method="post">



                                    <input type="hidden" name="main_user" value="<?php echo $mygetDt->id; ?>">



                                    <input type="hidden" name="dpr_date" value="<?php echo $mygetDt->dpr_date;?>">



                                   <input type="hidden" name="created_by" value="<?php echo $mygetDt->created_by;?>">



                                    <textarea class="form-control" placeholder="Enter Review" name="user-review"></textarea>



                                    <input type="submit" name="review_user_submit" class="btn btn-success btn-md" value="Review Submit">



                                 </form>



                              <?php

                              }



                             }



                            }

  

                           }



                           ?>



                  </div>



               </div>



            </section>



         </div>



          <script>



     $('#emp_list').hide();



         var map;



         var address;



         var pathCoordinates = Array();



         var ploylineArray = Array();



        function initMap() {



              var countryLength;



              var mapLayer = document.getElementById("map-layer"); 



              var centerCoordinates = new google.maps.LatLng(<?php echo ($data_loc2['latitude'])?$data_loc2['latitude']:20.2399; ?>, <?php echo ($data_loc2['longitude'])?$data_loc2['longitude']:85.8086; ?>);



              var defaultOptions = { center: centerCoordinates, zoom: 14,mapTypeId: google.maps.MapTypeId.ROADMAP,zoomControlOptions: {



                    position: google.maps.ControlPosition.LEFT_BOTTOM



                },



             streetViewControlOptions: {



                    position: google.maps.ControlPosition.LEFT_BOTTOM



              },



            fullscreenControlOptions: {



                    position: google.maps.ControlPosition.LEFT_BOTTOM



                }



           }



            map = new google.maps.Map(mapLayer, defaultOptions);



            geocoder = new google.maps.Geocoder();



             var countryLength=<?php echo mysqli_num_rows($result_loc);?>;



              <?php



            if (mysqli_num_rows($result_loc)>0) {



            ?>



            <?php



            $i=1;



            while($data_latlong = mysqli_fetch_array($result_loc))



                {



                  if($data_latlong['latitude']!='' and $data_latlong['longitude']!=''){



            ?>  



                  var latitude = <?php echo $data_latlong['latitude']; ?>;



                  var longitude = <?php echo $data_latlong['longitude']; ?>;



                  pathCoordinates.push({lat: latitude, lng: longitude});



                new google.maps.Marker({



                              position: new google.maps.LatLng(latitude, longitude),



                              icon: {



                                path: google.maps.SymbolPath.CIRCLE,



                                scale: 3,



                                strokeColor: "#57b5e3",



                              },



                              map: map,



                              title: '<?php echo date('h:i A',strtotime($data_latlong['created_on'])); ?>'



                          });



                  if(countryLength == pathCoordinates.length) {



                      drawPath();



                  }



              <?php



              if($i==1){



                ?>



                 new google.maps.Marker({



                    position: { lat: latitude, lng: longitude },



                    map,



                    label: {



                      text: "Start",



                      fontFamily: "Material Icons",



                      color: "#ffffff",



                      fontSize: "12px",



                    },



                    title: "Start the visit @<?php echo date('h:i A',strtotime($data_latlong['created_on'])); ?>",



                  });



                <?php



              }



              if($i==mysqli_num_rows($result_loc)){



                ?>



                 new google.maps.Marker({



                    position: { lat: latitude, lng: longitude },



                    map,



                   



                    label: {



                      text: "End",



                      fontFamily: "Material Icons",



                      color: "#ffffff",



                      fontSize: "12px",



                    },



                    title: "End the visit @<?php echo date('h:i A',strtotime($data_latlong['created_on'])); ?>",



                  });



                  



                <?php



              }



              $i++;



                  }   



                }



            }



            ?>  



        }



      function drawPath() {



        var symbolTwo = {



                            path: 'M-4,-4 L0,-8 L4,-4',



                            strokeColor: '#000000',



                            strokeWeight: 1



                        };



          for (var i = 0; i < pathCoordinates.length - 1; i++) {



              var line=new google.maps.Polyline({



                  path: [{lat: pathCoordinates[i].lat, lng: pathCoordinates[i].lng}, {lat: pathCoordinates[i + 1].lat, lng: pathCoordinates[i + 1].lng}],



                  strokeColor: '#000000',



                  strokeWeight: 1,



                  icons: [



                    {



                      icon: symbolTwo,



                      offset: "50%",



                    },



                  ],



                  map: map



            }); 



              ploylineArray.push(line);



          }







        }



         // function fullscreen()



         //  {



         //    $('.sidebar').hide();



         //    $('#page-wrapper').css("margin-left","0px");



         //    $('#maxim').hide();



         //    $('#minim').show();



         //  } 



         //  function miniscreen()



         //  {



         //    $('.sidebar').show();



         //    $('#page-wrapper').css("margin-left","200px");



         //    $('#minim').hide();



         //    $('#maxim').show();



         //  }



           function searchEmployee(val)



         {



             var emp_name = val;



             if(emp_name!='')



             {



              $('#emp_list').show();



              $.ajax({



                url:"search_employee.php",



                data:{emp_name:emp_name},



                type:'POST',







                success:function(response) {







                  var resp = $.trim(response);







                  $('#emp_list').html(resp);











                }







              });



            }



            else{



              $('#emp_list').hide();



            }







            



         }



         function setEmployeeId(empid)



         {



            $('#emp_list').hide();



            $('#employee_id').val(empid);



            LoadEmpMap();



         } 



         function getloadmap()



         {



            LoadEmpMap();



         }



         function LoadEmpMap()



         {



             var timeline_date = $('#timeline_date').val();



             var emp_id = $('#employee_id').val();







              $.ajax({



                url:"load_employee_roadmap.php",



                data:{timeline_date:timeline_date,emp_id:emp_id},



                type:'POST',



                beforeSend: function() {



                    $("#road_map_search").html('<img id="loading-image" src="img/loader.gif"/>');



                 },



                success:function(response) {







                  var resp = $.trim(response);







                  $('#road_map_search').html(resp);











                }







              });







            



         }



  </script>



 <script type="text/javascript">



      function getAddress(latitude,longitude,val){



        //address get from lat long



         var latlng =  new google.maps.LatLng(latitude, longitude);



          // This is making the Geocode request



          //var geocoder = new google.maps.Geocoder();



          geocoder.geocode({ 'latLng': latlng },  (results, status) =>{



              if (status !== google.maps.GeocoderStatus.OK) {



              }



              // This is checking to see if the Geoeode Status is OK before proceeding



              if (status == google.maps.GeocoderStatus.OK) {



                  //console.log(results);



                  var address = results[0].formatted_address;



                  $('#unplanstop_address'+val).html(address);



              }



          });



      }



     </script>     







   <script async defer



    src="https://maps.googleapis.com/maps/api/js?key=<?php echo API_KEY; ?>&callback=initMap">



   </script>



         <!-- /#page-wrapper -->



         <?php require_once('../footer.php'); ?>



      </div>



      <!-- /#wrapper -->



      <!-- Metis Menu Plugin JavaScript -->



      <script src="../js/metisMenu.min.js"></script>



      <!-- Custom Theme JavaScript -->



      <script src="../js/startmin.js"></script>



   </body>



</html>