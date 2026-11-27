<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Billing Report</title>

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
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="../images/favicon.png" />
    
<!-- Calendar -->
<script type="text/javascript" src="../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
<!-- //Calendar -->
<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->    
    
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<style>
  @import url(https://fonts.googleapis.com/css?family=Lato:400,900,700,300);
.heading4{font-size:18px;font-weight:400;font-family:'Lato', sans-serif;color:#111111;margin:0px 0px 5px 0px;}
.heading1{font-size:30px;line-height:20px;font-family:'Lato', sans-serif;text-transform:uppercase;color:#1b2834;font-weight:900;}
.content-quality{float:left;width:193px;}
.content-quality p{margin-left:10px;font-family:'Open Sans', sans-serif;font-size:14px;font-weight:600;line-height:17px;}
.content-quality p span{display:block;}
.tabtop li a{font-family:'Lato', sans-serif;font-weight:700;color:#1b2834;border-radius:0px;margin-right:22.008px;border:1px solid #ebebeb !important;}
.tabtop .active a:before{content:"♦";position:absolute;top:15px;left:82px;color:#e31837;font-size:30px;}
.tabtop li a:hover{color:#e31837 !important;text-decoration:none;}
.tabtop .active a:hover{color:#fff !important;}
.tabtop .active a{background-color:#e31837 !important;color:#FFF !important;}
.margin-tops{margin-top:30px;}
.tabtop li a:last-child{padding:10px 22px;}
.thbada{padding:10px 28px !important;}
section p{font-family:'Lato', sans-serif;}
.margin-tops4{margin-top:20px;}
.tabsetting{border-top:5px solid #ebebeb;padding-top:6px;}
.services{background-color:#d4d4d4;min-height:710px;padding:65px 0 27px 0;}
.services a:hover{color:#000;}
.services h1{margin-top:0px !important;}
.heading-container p{font-family:'Lato', sans-serif;text-align:center;font-size:16px !important;text-transform:uppercase;}
</style>


    </head>
    <body>
      <?php

      if(isset($_REQUEST['pid']) && isset($_REQUEST['spid'])){
        $prj_id = $_REQUEST['pid'];
        $sub_prj_id = $_REQUEST['spid'];
        $tab_type = $_REQUEST['tab_type'];
        $query = mysqli_query($con,"SELECT x.pono,x.award_value,x.received_date,x.close_date,s.spname,p.pname FROM prj_order x,prj_order_details y,prj_project p,prj_subproject s WHERE x.project_name='$prj_id' AND y.sp_name='$sub_prj_id' AND x.unique_id=y.unique_id AND p.id='$prj_id' AND s.id='$sub_prj_id'");
        $fetch_po = mysqli_fetch_object($query);

      }
      ?>
        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
        <div class="row">

                    <div class="col-lg-12">
                        <h4 class="page-header"></h4>
            
                    </div>
                    <!-- /.col-lg-12 -->

                </div>
       
         
                <!-- /.row -->
                <div class="row">
                  <span style="float:right;">
       <?php if(!isset($_GET['typen'])){?>
        <button onClick="window.location='bill_conversion.php?prj=<?php echo $prj_id;?>&subprj=<?php echo $sub_prj_id;?>&tabn=<?php echo $tab_type;?>'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
     <?php }else{ ?>
        <button onClick="window.location='bill_conversion.php?prjpro=<?php echo $prj_id;?>&sub_pro=<?php echo $sub_prj_id;?>&tabnpro=<?php echo $tab_type;?>'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
     <?php } ?>
      </span>
                <!-- Body Starts Here -->  
              
        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          <form name="form" method="post" class="forms-sample">
        <fieldset>
                    <legend><h4>Billing Report:</h4></legend>  
        
        <div class="col-lg-12">
          <div class="col-lg-3">
          <div class="form-group">
                      <label for="mtype">Project: </label>
                       <?php if(isset($fetch_po->pname)){ echo $fetch_po->pname; }?>
                    </div>
          </div>
          <div class="col-lg-3">
          <div class="form-group">
                     <label for="tname">Sub Project: </label>
                    <?php if(isset($fetch_po->spname)){ echo $fetch_po->spname; }?>
                    </div>
                  </div>
  
                            <div class="col-lg-12">
                                <section class="home-content-top">
  <div>
    
    <!--our-quality-shadow-->
    <div class="clearfix"></div>
    
    <div class="tabbable-panel margin-tops4 ">
      <div class="tabbable-line">
        <ul class="nav nav-tabs tabtop  tabsetting">
          <li class="active"> <a href="#tab_default_1" data-toggle="tab">WORK REPORT</a> </li>
          <li> <a href="#tab_default_2" data-toggle="tab">SUPPLY REPORT</a> </li>
         <?php
                $sql_check = mysqli_query($con,"SELECT trial_cost FROM prj_valuation WHERE project_id='$prj_id' AND subprj_id='$sub_prj_id' AND trial_cost='Yes'");
               $cnt = mysqli_num_rows($sql_check);
               if($cnt > 0 ){?>
          <li> <a href="#tab_default_3" data-toggle="tab">TRIALRUN REPORT</a> </li>
        <?php } ?>
        </ul>
        <div class="tab-content margin-tops">
          <div class="tab-pane active fade in" id="tab_default_1">
            <div class="col-md-12">
         
             <?php if(isset($_REQUEST['pid']) AND isset($_REQUEST['spid'])){
    $prj_id = $_REQUEST['pid'];
    $sub_prj_id = $_REQUEST['spid'];
 ?>
<table class="table table-striped">
                <thead>
                  <tr>
                  <th>BILL MILESTONE</th>
                  <th>BT</th>
                  <th>BC</th>
                  <th>BP</th>
                  <th>UT<p style="color:red;display:inline;">(*Total CC)</p></th>
                  <th>UC</th>
                  <th>UP</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                 

                    $sql = "SELECT x.*,y.bms_work,y.id,z.work_vlu FROM prj_manpower_tow x,prj_bms_work_mstr y,prj_bms_work_valuation z, prj_bms_valuation a WHERE x.project_id='$prj_id' AND x.unique_id=y.unique_id AND y.id=z.bms_work_id AND z.unique_id = a.unique_id AND a.project_id = '$prj_id' AND a.subprj_id = '$sub_prj_id' ";
                    $result = mysqli_query($con,$sql);
                    while ($fetch_work = mysqli_fetch_object($result)) { ?>
                          
                          <tr>
                            <td><?php echo $fetch_work->bms_work;?></td>
                             <td>
                             
                              <?php
                               $sql2 = "SELECT  SUM(y.qty) AS snum FROM prj_order_details x,prj_order_add y WHERE x.sp_name='$sub_prj_id' AND x.unique_id=y.unique_id AND x.status='1'";
                                $query = mysqli_query($con,$sql2);
                                $rap = mysqli_fetch_object($query);
                                $site_count = $rap->snum;

                                $sql_cc = mysqli_query($con,"SELECT SUM(cc) AS sum1 FROM prj_add_conversion WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id' AND bms_id='$fetch_work->id'");
                              //echo"SELECT SUM(cc) AS sum1 FROM prj_add_conversion WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id' AND bms_id='$fetch->id' AND habitate='$fetch->habitatname'";
                              $fetch_cc = mysqli_fetch_object($sql_cc);
                              if(isset($fetch_cc->sum1))
                              {
                                $wrk_cc = $fetch_cc->sum1;
                                //echo $wrk_cc;
                              }else{
                                $wrk_cc = '0';
                                //echo $wrk_cc;
                              }

                                 $vlu = $fetch_work->work_vlu;
                               $total = $wrk_cc * $vlu;
                               echo $total;
                               ?>
                             </td>
                             <td>
                                <?php
                               $sql_wrk_bill_raised1 = mysqli_query($con,"SELECT SUM(x.total_unit) AS t_wrk1_unit FROM prj_amt_details x,prj_billprint y WHERE y.project_id='$prj_id' AND y.sp_id='$sub_prj_id' AND y.unique_id=x.unique_id AND x.bms_id='$fetch_work->id' AND y.bill_type='1' AND y.first_approve_status='1' AND y.second_approve_status='1'");
                               //echo "SELECT SUM(x.total_unit) AS t_wrk1_unit FROM prj_amt_details x,prj_billprint y WHERE y.project_id='$prj_id' AND y.sp_id='$sub_prj_id' AND y.unique_id=x.unique_id AND x.bms_id='$fetch_work->id' AND y.bill_type='1' AND y.first_approve_status='1' AND y.second_approve_status='1'";
                               $fetch_wrk_bill_raised1 = mysqli_fetch_object($sql_wrk_bill_raised1);
                               if(isset($fetch_wrk_bill_raised1->t_wrk1_unit)){
                                  $wrk_bill_raised1 = $fetch_wrk_bill_raised1->t_wrk1_unit;
                              
                               }else{
                                $wrk_bill_raised1 = '0';
                               
                               }
                               $bc = $wrk_bill_raised1 * $vlu;
                               echo $bc;
                               ?>
                             </td>
                             <td>
                               <?php

                               $up =  $wrk_cc - $wrk_bill_raised1;
                               $bp =  $up * $vlu;
                               echo $bp;
                               ?>
                             </td>
                             <td>
                              <?php
                              echo $wrk_cc;
                              ?>
                             </td>
                             <td>
                               <?php
                              echo $wrk_bill_raised1;
                               ?>
                             </td>
                             <td>
                               <?php
                               echo $up;
                               ?>
                             </td>
                          </tr>
                   
                 <?php }
                 
                  ?>
                </tbody>
              </table>
           <?php } ?>
               </div>
               <div style="padding-top:10px;">
 <table class="table table-striped">
                <thead>
                  <tr>
                  <th>SL.NO</th>
                  <th>BILLING MILESTONE</th>
                  <th>DIST</th>
                  <th>BLOCK</th>
                  <th>GP</th>
                  <th>VILLAGE</th>
                  <th>HABITAT</th>
                  <th>TOTAL SITE</th>
                  <th>CC</th>
                  <th>Bill COMPLETE</th>
                  <th>UNIT VALUE</th>
                  <th>PENDING UNIT</th>
                  <th>PENDING VALUE</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                    // pagination

                  $sqlnew = mysqli_query($con,"SELECT x.`unique_id` FROM prj_order x, prj_order_details y WHERE x.`project_name` = '$prj_id' AND y.`sp_name` = '$sub_prj_id'  AND x.`unique_id` = y.`unique_id`");
//echo "SELECT x.`unique_id` FROM prj_order x, prj_order_details y WHERE x.`project_name` = '$prj_id' AND y.`sp_name` = '$sub_prj_id'  AND x.`unique_id` = y.`unique_id`";
                    $ftchnew = mysqli_fetch_object($sqlnew);

$query = mysqli_query($con , "SELECT COUNT(*) AS num FROM prj_order_add y,prj_district d,prj_block b,prj_gpanchayat g,prj_village v, prj_bms_work_mstr x, prj_manpower_tow a,prj_bms_work_valuation m,prj_bms_valuation n WHERE a.`project_id` = $prj_id AND a.`unique_id` = x.`unique_id` AND y.`unique_id` = '$ftchnew->unique_id' AND y.`did`=d.`id` AND y.`bid`=b.`id` AND y.`gid`=g.`id` AND y.`vid`=v.`id` AND m.bms_work_id=x.id AND n.project_id= '$prj_id' AND n.subprj_id= '$sub_prj_id' AND m.unique_id=n.unique_id");
//echo "SELECT COUNT(*) AS num FROM prj_order_add y,prj_district d,prj_block b,prj_gpanchayat g,prj_village v, prj_bms_work_mstr x, prj_manpower_tow a WHERE a.`project_id` = $prj_id AND a.`unique_id` = x.`unique_id` AND y.`unique_id` = '$ftchnew->unique_id' AND y.`did`=d.`id` AND y.`bid`=b.`id` AND y.`gid`=g.`id` AND y.`vid`=v.`id`";



$pages = mysqli_fetch_array($query);

$pages = $pages['num'];

$limit = 10;
 if (isset($_GET['page']))

  {

    $page = $_GET['page'];

  } else {

    $page = 0;

  }

  if($page) 

        $start = ($page - 1) * $limit;

    else

        $start = 0;

    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.

    $prev = $page - 1;                          // Previous page is page - 1

  

  $first_number = $prev+1;                    // Mid Portion 

  $showing_limit = $first_number+2;           // Pagination 

    $next = $showing_limit + 1;               // Next page is page + 1

  

    $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.

    $last_number = $lastpage-2;



    $pagination = "";



    if($lastpage > 1)

    {   

        $pagination .= "<div class=\"pagination\">";

       

    // Previous button

        if ($page > 1) 

     {

      $pagination.= "<a href=\"?page=1&pid=".$_REQUEST['pid']."&spid=".$_REQUEST['spid']."\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link

      $pagination.= "<a href=\"?page=$prev&pid=".$_REQUEST['pid']."&spid=".$_REQUEST['spid']."\">« Previous</a> &nbsp;&nbsp;&nbsp;";

     }

        else

     {

            $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 

            $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 



     }

     if ($page > $last_number)

         {

          for($i = $last_number; $i <= $last_number+2; $i++)

             

              {

                   $pagination .= '<a href="?page='.$i.'&pid='.$_REQUEST['pid'].'&spid='.$_REQUEST['spid'].'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';

          }

             }

    

    else

      {

             for($i = $first_number; $i <= $showing_limit; $i++)

             

              {

              $pagination .= '<a href="?page='.$i.'&pid='.$_REQUEST['pid'].'&spid='.$_REQUEST['spid'].'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';

          }

      }

    

        // Next button

        if ($page < $last_number)

         {

            $pagination.= "<a href=\"?page=$next&pid=".$_REQUEST['pid']."&spid=".$_REQUEST['spid']."\">Next »</a> &nbsp;&nbsp;&nbsp;";

        $pagination.= "<a href=\"?page=$lastpage&pid=".$_REQUEST['pid']."&spid=".$_REQUEST['spid']."\">Last »|</a>";

         }

        else

       {

            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";

        $pagination.= "<span class=\"disabled\">Last »|</span>";

       }

    

      

     $pagination.= "</div>\n";       

    }                           
    ?>
                  <?php 

                    $sqlnew = mysqli_query($con,"SELECT x.`unique_id` FROM prj_order x, prj_order_details y WHERE x.`project_name` = '$prj_id' AND y.`sp_name` = '$sub_prj_id'  AND x.`unique_id` = y.`unique_id`");

                    $ftchnew = mysqli_fetch_object($sqlnew);
                      if(isset($ftchnew->unique_id)){
                        $unique = $ftchnew->unique_id;
                      }else{
                          $unique = 0;
                      }
                    $result2 = mysqli_query($con,"SELECT x.`bms_work`,x.`id`, y.`habitatname`,y.qty,d.`distname`,d.id AS distid,b.`blockname`,b.id AS blockid,g.`gpname`,g.id AS gpid,v.`villagename`,v.id AS vllgid FROM prj_order_add y,prj_district d,prj_block b,prj_gpanchayat g,prj_village v, prj_bms_work_mstr x, prj_manpower_tow a,prj_bms_work_valuation m,prj_bms_valuation n WHERE a.`project_id` = $prj_id AND a.`unique_id` = x.`unique_id` AND y.`unique_id` = $unique AND y.`did`=d.`id` AND y.`bid`=b.`id` AND y.`gid`=g.`id` AND y.`vid`=v.`id` AND m.bms_work_id=x.id AND n.project_id= '$prj_id' AND n.subprj_id= '$sub_prj_id' AND m.unique_id=n.unique_id limit $start,$limit");

                      //echo "SELECT x.`bms_work`,x.`id`, y.`habitatname`,y.qty,d.`distname`,d.id AS distid,b.`blockname`,b.id AS blockid,g.`gpname`,g.id AS gpid,v.`villagename`,v.id AS vllgid FROM prj_order_add y,prj_district d,prj_block b,prj_gpanchayat g,prj_village v, prj_bms_work_mstr x, prj_manpower_tow a,prj_bms_work_valuation m,prj_bms_valuation n WHERE a.`project_id` = $prj_id AND a.`unique_id` = x.`unique_id` AND y.`unique_id` = $unique AND y.`did`=d.`id` AND y.`bid`=b.`id` AND y.`gid`=g.`id` AND y.`vid`=v.`id` AND m.bms_work_id=x.id AND n.project_id= '$prj_id' AND n.subprj_id= '$sub_prj_id' AND m.unique_id=n.unique_id limit $start,$limit";
                    //$row = mysqli_fetch_object($result2);
                      $j = $start;
                    while($fetch= mysqli_fetch_object($result2)){
                        
                    
                     ?>
                       
                          <tr>
                            <td><?php echo $j;?>
                               <input type="hidden" name="row<?php echo $j;?>" value="<?php echo $j;?>">
                            </td>
                            <td><?php echo $fetch->bms_work;?>
                              <input type="hidden" name="bmsid<?php echo $j;?>" value="<?php echo $fetch->id;?>">
                            </td>
                            <td><?php echo $fetch->distname;?>
                              <input type="hidden" name="distid<?php echo $j;?>" value="<?php echo $fetch->distid;?>">
                            </td>
                            <td><?php echo $fetch->blockname;?>
                              <input type="hidden" name="blockid<?php echo $j;?>" value="<?php echo $fetch->blockid;?>">
                            </td>
                            <td><?php echo $fetch->gpname;?>
                              <input type="hidden" name="gpid<?php echo $j;?>" value="<?php echo $fetch->gpid;?>">
                            </td>
                            <td><?php echo $fetch->villagename;?>
                                <input type="hidden" name="vllgid<?php echo $j;?>" value="<?php echo $fetch->vllgid;?>">
                            </td>
                            <td><?php echo $fetch->habitatname;?>
                              <input type="hidden" name="habitname<?php echo $j;?>" value="<?php echo $fetch->habitatname;?>">
                            </td>
                            <td><?php echo $fetch->qty;?>
                              <input type="hidden" name="quantity<?php echo $j;?>" value="<?php echo $fetch->qty;?>">
                            </td>
                            <td>
                              <?php
                              $sql_cc = mysqli_query($con,"SELECT SUM(cc) AS sum1 FROM prj_add_conversion WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id' AND bms_id='$fetch->id' AND habitate='$fetch->habitatname'");
                              //echo"SELECT SUM(cc) AS sum1 FROM prj_add_conversion WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id' AND bms_id='$fetch->id' AND habitate='$fetch->habitatname'";
                              $fetch_cc = mysqli_fetch_object($sql_cc);
                              if(isset($fetch_cc->sum1))
                              {
                                $wrk_cc = $fetch_cc->sum1;
                                echo $wrk_cc;
                              }else{
                                $wrk_cc = '0';
                                echo $wrk_cc;
                              }
                              ?>
                            </td> 
                             <td>
                               <?php
                               $sql_wrk_bill_raised = mysqli_query($con,"SELECT SUM(x.bill_unit) AS sm_unit FROM prj_billprint_request x,prj_billprint y WHERE x.bms_id='$fetch->id' AND x.habitate='$fetch->habitatname' AND x.unique_id=y.unique_id AND y.first_approve_status = '1' AND y.second_approve_status ='1'");
                               
                               $fetch_wrk_bill_raised = mysqli_fetch_object($sql_wrk_bill_raised);
                               if(isset($fetch_wrk_bill_raised->sm_unit)){
                                  $wrk_bill_raised = $fetch_wrk_bill_raised->sm_unit;
                                echo $wrk_bill_raised;
                               }else{
                                $wrk_bill_raised = '0';
                                echo $wrk_bill_raised;
                               }
                               ?>
                             </td>
                            
                            <td>
                              <?php
                              $query1 = mysqli_query($con,"SELECT work_vlu FROM prj_bms_work_valuation WHERE bms_work_id='$fetch->id'");
                              $fetcht_work = mysqli_fetch_object($query1);
                              if(isset($fetcht_work->work_vlu))
                              {
                                 echo $fetcht_work->work_vlu;
                              }
                             
                              ?>
                                <input type="hidden" name="workvalue<?php echo $j;?>" value="<?php echo $fetcht_work->work_vlu;?>">
                            </td>

                            <td>
                              <?php
                              $pending_unit = $wrk_cc - $wrk_bill_raised;
                              echo $pending_unit;
                              ?>
                           
                            </td>
                            <td>
                              <?php
                                $pending_value =  $pending_unit * $fetcht_work->work_vlu;
                                echo $pending_value;
                              ?>
                            </td>
                          
                          </tr>
                 <?php $j++; } ?>
                 
                </tbody>
              </table>

            <?php 

//Displaying Pagination. 
   echo $pagination;
?>
   
                                <!-- /.table-responsive -->
                            </div>
          </div>
          <div class="tab-pane fade" id="tab_default_2">
            <div class="col-md-12">

                <table class="table table-striped">
                <thead>
                  <tr>
                  <th>BILL MILESTONE</th>
                  <th>SV</th>
                  <th>SC</th>
                  <th>SP</th>
                  <th>UT</th>
                  <th>UC</th>
                  <th>UP</th>
                  </tr>
                </thead>
                <tbody>

                  <?php 
                    // pagination

                  $sqlnew = mysqli_query($con,"SELECT x.`unique_id` FROM prj_order x, prj_order_details y WHERE x.`project_name` = '$prj_id' AND y.`sp_name` = '$sub_prj_id'  AND x.`unique_id` = y.`unique_id`");
//
                    $ftchnew = mysqli_fetch_object($sqlnew);

$query = mysqli_query($con,"SELECT COUNT(*) AS num FROM prj_manpower_tow x,prj_bms_supply_mstr y WHERE x.project_id='$prj_id' AND x.unique_id=y.unique_id ");


$pages = mysqli_fetch_array($query);

$pages = $pages['num'];

$limit = 10;
 if (isset($_GET['page1']))

  {

    $page = $_GET['page1'];

  } else {

    $page = 0;

  }

  if($page) 

        $start = ($page - 1) * $limit;

    else

        $start = 0;

    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.

    $prev = $page - 1;                          // Previous page is page - 1

  

  $first_number = $prev+1;                    // Mid Portion 

  $showing_limit = $first_number+2;           // Pagination 

    $next = $showing_limit + 1;               // Next page is page + 1

  

    $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.

    $last_number = $lastpage-2;



    $pagination = "";



    if($lastpage > 1)

    {   

        $pagination .= "<div class=\"pagination\">";

       

    // Previous button

        if ($page > 1) 

     {

      $pagination.= "<a href=\"?page1=1&pid=".$_REQUEST['pid']."&spid=".$_REQUEST['spid']."\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link

      $pagination.= "<a href=\"?page1=$prev&pid=".$_REQUEST['pid']."&spid=".$_REQUEST['spid']."\">« Previous</a> &nbsp;&nbsp;&nbsp;";

     }

        else

     {

            $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 

            $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 



     }

     if ($page > $last_number)

         {

          for($i = $last_number; $i <= $last_number+2; $i++)

             

              {

                   $pagination .= '<a href="?page1='.$i.'&pid='.$_REQUEST['pid'].'&spid='.$_REQUEST['spid'].'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';

          }

             }

    

    else

      {

             for($i = $first_number; $i <= $showing_limit; $i++)

             

              {

              $pagination .= '<a href="?page1='.$i.'&pid='.$_REQUEST['pid'].'&spid='.$_REQUEST['spid'].'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';

          }

      }

    

        // Next button

        if ($page < $last_number)

         {

            $pagination.= "<a href=\"?page1=$next&pid=".$_REQUEST['pid']."&spid=".$_REQUEST['spid']."\">Next »</a> &nbsp;&nbsp;&nbsp;";

        $pagination.= "<a href=\"?page1=$lastpage&pid=".$_REQUEST['pid']."&spid=".$_REQUEST['spid']."\">Last »|</a>";

         }

        else

       {

            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";

        $pagination.= "<span class=\"disabled\">Last »|</span>";

       }

    

      

     $pagination.= "</div>\n";       

    }                           
    ?>
                  <?php
                 if(isset($_REQUEST['pid']) && isset($_REQUEST['spid']))
                 {
                  $prj_id = $_REQUEST['pid'];
                   $sub_prj_id = $_REQUEST['spid'];
                    $sql_supply = "SELECT x.*,y.bms_supply,y.id FROM prj_manpower_tow x,prj_bms_supply_mstr y WHERE x.project_id='$prj_id' AND x.unique_id=y.unique_id limit $start,$limit";
                    $result1 = mysqli_query($con,$sql_supply);
                    while ($fetch_supply = mysqli_fetch_object($result1)) { ?>
                          
                          <tr>
                            <td><?php echo $fetch_supply->bms_supply;?></td>
                            <?php
                            $sql4 = "SELECT supply_vlu FROM prj_bms_supply_valuation WHERE bms_supply_id='$fetch_supply->id'";
                            $result4 = mysqli_query($con,$sql4);
                            $fetch4 = mysqli_fetch_object($result4);
                            ?>
                             <td><?php 
                             if(isset($fetch4->supply_vlu)){

                              $supply_vlu = $fetch4->supply_vlu;

                             $total_supply_vlu = $site_count *  $supply_vlu;
                             echo $total_supply_vlu;
                           }else{
                              $total_supply_vlu ='0';
                              echo $total_supply_vlu;
                           } 
                             
                             ?></td>

                              <td><?php  
                             if(isset($fetch4->supply_vlu)){

                                 $sql_wrk_bill_raised1 = mysqli_query($con,"SELECT SUM(x.total_unit) AS t_supply_unit FROM prj_amt_details x,prj_billprint y WHERE y.project_id='$prj_id' AND y.sp_id='$sub_prj_id' AND y.unique_id=x.unique_id AND x.bms_id='$fetch_supply->id' AND y.bill_type='2' AND y.first_approve_status='1' AND y.second_approve_status='1'");
                               $fetch_supply_billraised = mysqli_fetch_object($sql_wrk_bill_raised1);
                               if(isset($fetch_supply_billraised->t_supply_unit)){

                                  $supply_bill_raised = $fetch_supply_billraised->t_supply_unit;  
                              
                               }else{
                                $supply_bill_raised = '0';
                               
                               }
                              
                             $complte_supply_value = $supply_bill_raised * $supply_vlu;
                             echo $complte_supply_value;
                           }else{
                              $complte_supply_value ='0';
                              echo $complte_supply_value;
                           } 
                             ?>
                               
                             </td>
                             <td><?php  
                            if(isset($fetch4->supply_vlu)){
                                 $unit_pending = $site_count -  $supply_bill_raised;
                             $pending_supply_value = $unit_pending * $supply_vlu;
                             echo $pending_supply_value;
                           }else{
                              $pending_supply_value ='0';
                              echo $pending_supply_value;
                           } 
                             ?></td>
                             <td><?php echo  $site_count;?></td>
                             <td>
                               <?php
                                echo $supply_bill_raised;
                               ?>
                             </td>
                             <td>
                              <?php
                             
                              echo $unit_pending;
                              ?>
                             </td>
                          </tr>
                   
                 <?php }
                 }
                  ?>
                </tbody>
              </table>
                <?php 

//Displaying Pagination. 
   echo $pagination;
?>
             </div>
          </div>
    
          <div class="tab-pane fade" id="tab_default_3">
            <div class="col-md-12">

               <table class="table table-striped">
                <thead>
                  <tr>
                  <th>SL.NO</th>
                  <th>DIST</th>
                  <th>BLOCK</th>
                  <th>GP</th>
                  <th>VILLAGE</th>
                  <th>HABITAT</th>
                  <th>TOTAL SITE</th>
                  <th>VALUE</th>
                
                  <!-- <th>WC</th> -->
                  <th>CC</th>
                 <!--  <th>CP</th> -->
                  <th>BC</th>
                  <th>BP</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                    // pagination

                  $sqlnew = mysqli_query($con,"SELECT x.`unique_id` FROM prj_order x, prj_order_details y WHERE x.`project_name` = '$prj_id' AND y.`sp_name` = '$sub_prj_id'  AND x.`unique_id` = y.`unique_id`");
                    $ftchnew = mysqli_fetch_object($sqlnew);

        $query = mysqli_query($con , "SELECT COUNT(*) AS num FROM prj_order_add y,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE y.unique_id = '$ftchnew->unique_id' AND y.did=d.id AND y.bid=b.id AND y.gid=g.id AND y.vid=v.id");

$pages = mysqli_fetch_array($query);

$pages = $pages['num'];

$limit = 10;
 if (isset($_GET['page2']))

  {

    $page = $_GET['page2'];

  } else {

    $page = 0;

  }

  if($page) 

        $start = ($page - 1) * $limit;

    else

        $start = 0;

    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.

    $prev = $page - 1;                          // Previous page is page - 1

  

  $first_number = $prev+1;                    // Mid Portion 

  $showing_limit = $first_number+2;           // Pagination 

    $next = $showing_limit + 1;               // Next page is page + 1

  

    $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.

    $last_number = $lastpage-2;



    $pagination = "";



    if($lastpage > 1)

    {   

        $pagination .= "<div class=\"pagination\">";

       

    // Previous button

        if ($page > 1) 

     {

      $pagination.= "<a href=\"?page2=1&pid=".$_REQUEST['pid']."&spid=".$_REQUEST['spid']."\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link

      $pagination.= "<a href=\"?page2=$prev&pid=".$_REQUEST['pid']."&spid=".$_REQUEST['spid']."\">« Previous</a> &nbsp;&nbsp;&nbsp;";

     }

        else

     {

            $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 

            $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 



     }

     if ($page > $last_number)

         {

          for($i = $last_number; $i <= $last_number+2; $i++)

             

              {

                   $pagination .= '<a href="?page2='.$i.'&pid='.$_REQUEST['pid'].'&spid='.$_REQUEST['spid'].'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';

          }

             }

    

    else

      {

             for($i = $first_number; $i <= $showing_limit; $i++)

             

              {

              $pagination .= '<a href="?page2='.$i.'&pid='.$_REQUEST['pid'].'&spid='.$_REQUEST['spid'].'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';

          }

      }

    

        // Next button

        if ($page < $last_number)

         {

            $pagination.= "<a href=\"?page2=$next&pid=".$_REQUEST['pid']."&spid=".$_REQUEST['spid']."\">Next »</a> &nbsp;&nbsp;&nbsp;";

        $pagination.= "<a href=\"?page2=$lastpage&pid=".$_REQUEST['pid']."&spid=".$_REQUEST['spid']."\">Last »|</a>";

         }

        else

       {

            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";

        $pagination.= "<span class=\"disabled\">Last »|</span>";

       }

    

      

     $pagination.= "</div>\n";       

    }                           
    ?>
                  <?php
      
                  $query2 = mysqli_query($con,"SELECT x.`unique_id` FROM prj_order x, prj_order_details y WHERE x.`project_name` = '$prj_id' AND y.`sp_name` = '$sub_prj_id'  AND x.`unique_id` = y.`unique_id`");

                    $fetch_unique = mysqli_fetch_object($query2);
                    
                  $sql_trial = mysqli_query($con,"SELECT y.qty, y.habitatname,d.distname,d.id AS district_id,b.blockname,b.id AS block_id,g.gpname,g.id AS gp_id,v.villagename,v.id AS village_id FROM prj_order_add y,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE y.unique_id = '$fetch_unique->unique_id' AND y.did=d.id AND y.bid=b.id AND y.gid=g.id AND y.vid=v.id limit $start,$limit");
                  $query3 = mysqli_query($con,"SELECT trial_vlu FROM prj_valuation WHERE project_id='$prj_id' AND subprj_id='$sub_prj_id'");

                  $fetch_tv = mysqli_fetch_object($query3);
                      $a = $start;
                  while($fetch_trial = mysqli_fetch_object($sql_trial)){ ?>
                    <tr>
                      <td><?php echo $a;?></td>
                      <td><?php echo $fetch_trial->distname;?>
                        <input type="hidden" name="trial_dist<?php echo $a;?>" value="<?php echo $fetch_trial->district_id;?>">
                      </td>
                      <td><?php echo $fetch_trial->blockname;?>
                         <input type="hidden" name="trial_block<?php echo $a;?>" value="<?php echo $fetch_trial->block_id;?>">
                      </td>
                      <td><?php echo $fetch_trial->gpname;?>
                        <input type="hidden" name="trial_gpname<?php echo $a;?>" value="<?php echo $fetch_trial->gp_id;?>">
                      </td>
                      <td><?php echo $fetch_trial->villagename;?>
                        <input type="hidden" name="trial_villagename<?php echo $a;?>" value="<?php echo $fetch_trial->village_id;?>">
                      </td>
                      <td><?php echo $fetch_trial->habitatname;?>
                        <input type="hidden" name="trial_habitatname<?php echo $a;?>" value="<?php echo $fetch_trial->habitatname;?>">
                      </td>
                      <td><?php echo $fetch_trial->qty;?>
                        <input type="hidden" name="trial_qty<?php echo $a;?>" value="<?php echo $fetch_trial->qty;?>" id="trial_qnty<?php echo $a;?>">
                      </td>
                      <td><?php 
                      $qty = $fetch_trial->qty;
                      if(isset($fetch_tv->trial_vlu)){
                        $vall = $qty * $fetch_tv->trial_vlu;
                      //echo $vall;
                      
                        echo $vall; 
                      
                      }else{
                        echo "0";
                      }
                      
                      
                      ?>
                        <input type="hidden" name="trial_value<?php echo $a;?>" value="<?php echo $vall;?>">
                      </td>
                       <!-- <td>
                         <?php
                              $wct = 0;
                              echo $wct;
                              ?>
                              <input type="hidden" name="wct<?php echo $a;?>" value="<?php echo  $wct;?>" id="wt<?php echo $a;?>">
                      </td> -->
                      <td>
                        <?php
                            $sql_cct = mysqli_query($con,"SELECT SUM(cc) AS sm_cct,SUM(given_unit) AS sm_ut,cp FROM prj_add_trial_conversion WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id' AND habitate='$fetch_trial->habitatname'");
                            //echo"SELECT SUM(cc) AS sm_cc,cp FROM prj_add_conversion WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id' AND bms_id='$fetch->id' AND habitate='$fetch->habitatname'";
                           $fetch_cct = mysqli_fetch_object($sql_cct);
                           echo $fetch_cct->sm_cct;

                            ?>  
                             <input type="hidden" name="cctt<?php echo $a;?>" value="<?php echo $fetch_cct->sm_cct;?>" id="cctt<?php echo $a;?>">
                      </td>
                    <!--   <td>
                        <?php 
                              $conversion_trial_pending = $wct - $fetch_cct->sm_cct;
                              echo $conversion_trial_pending;
                              ?>
                      </td>  -->
                      <td>
                        <?php
                         $sql_trial_bill = mysqli_query($con,"SELECT SUM(x.total_unit) AS t_trial_unit FROM prj_amt_trial_details x,prj_billprint y WHERE y.project_id='$prj_id' AND y.sp_id='$sub_prj_id' AND y.unique_id=x.unique_id AND y.bill_type='3' AND x.habitate='$fetch_trial->habitatname'AND y.first_approve_status='1' AND y.second_approve_status='1'");
                         
                         $fetch_trial_bill = mysqli_fetch_object($sql_trial_bill);
                          echo $fetch_trial_bill->t_trial_unit;
                          
                        ?>
                      </td>
                       <td>
                         <?php
                         if(isset($fetch_trial_bill->t_trial_unit)){
                          $trial_unt = $fetch_trial_bill->t_trial_unit;
                          
                         }else{
                          $trial_unt = 0;
                         }
                         $trial_cc = $fetch_cct->sm_cct;
                          $diff  = $trial_cc - $trial_unt;
                          echo $diff;
                         ?>
                       </td>
     
                    </tr>


                  <?php 
                  $a++;} 

                  ?>
                </tbody>
              </table>
              <?php 

//Displaying Pagination. 
   echo $pagination;
?>
               </div>
          </div>

         
            
            
            
</section>
                            </div>

        </div>
<!-- Used For Auto Typing Search -->        

<!-- //Used For Auto Typing Search -->      
        


  
        </fieldset>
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

    </body>
</html>

