<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Conversion bill</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

       

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="../../images/favicon.png" />
    
<!-- Calendar -->
<script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
<!-- //Calendar -->
<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->    
    
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->
 <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
<script>
$(document).ready(function() { 
  startclock ();
  //$('#sos').DataTable();
})
</script>
<?php 
  $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`!='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
  $efq=mysqli_query($con,$eq); 
?>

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

        $query = mysqli_query($con,"SELECT x.pono,x.award_value,x.received_date,x.close_date,s.spname,p.pname FROM prj_order x,prj_order_details y,prj_project p,prj_subproject s WHERE x.project_name='$prj_id' AND y.sp_name='$sub_prj_id' AND x.unique_id=y.unique_id AND p.id='$prj_id' AND s.id='$sub_prj_id'");
        $fetch_po = mysqli_fetch_object($query);

      }
      ?>
        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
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
        <button onClick="window.location='bill_generation.php'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
      </span>
                <!-- Body Starts Here -->  
              
        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          <form name="form" method="post" class="forms-sample">
        <fieldset>
                    <legend><h4>CONVERSION TO BILL:</h4></legend>  
        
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
          <div class="col-lg-3">
          <div class="form-group">
                     <label for="tname">PO/LOA NO. </label>
                     <?php if(isset($fetch_po->pono)){ echo $fetch_po->pono; }?>
                    </div>
                  </div>


          <div class="col-lg-3">
                    <div class="form-group">
                               <label for="tname">Date :</label>
                              
                              </div>
                            </div>
                             <div class="col-lg-3">
                    <div class="form-group">
                               <label for="tname">Work Asgn DT. </label>
                              
                              </div>
                            </div>

                           <div class="col-lg-3">
          <div class="form-group">
                     <label for="tname">Value :</label>
                     <?php if(isset($fetch_po->award_value)){ echo $fetch_po->award_value; }?>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                               <label for="tname">Received Date :</label>
                              <?php if(isset($fetch_po->received_date)){ echo $fetch_po->received_date;}?>
                              </div>
                            </div>
                            <div class="col-lg-3">
                    <div class="form-group">
                               <label for="tname">Closure Date :</label>
                              <?php if(isset($fetch_po->close_date)){echo $fetch_po->close_date;}?>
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
          <li> <a href="#tab_default_3" data-toggle="tab">TRIALRUN REPORT</a> </li>
        </ul>
        <div class="tab-content margin-tops">
          <div class="tab-pane active fade in" id="tab_default_1">
            <div class="col-md-12">
              <table class="table table-striped">
                <thead>
                  <tr>
                  <th>BILL MILESTONE</th>
                  <th>WT</th>
                  <th>WC</th>
                  <th>WP</th>
                  <th>WCC</th>
                  <th>WCP</th>
                  <th>UT</th>
                  <th>UC</th>
                  <th>UP</th>
                  <th>UCC</th>
                  <th>UCP</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                 if(isset($_REQUEST['sc']) || isset($_REQUEST['com']) || isset($_REQUEST['pen']))
                 {
                    $site_count = $_REQUEST['sc'];
                    //$complete = $_REQUEST['com'];
                    $pending = $_REQUEST['pen'];

                    $sql = "SELECT x.*,y.bms_work,y.id FROM prj_manpower_tow x,prj_bms_work_mstr y WHERE x.project_id='$prj_id' AND x.unique_id=y.unique_id";
                    $result = mysqli_query($con,$sql);
                    while ($fetch_work = mysqli_fetch_object($result)) { ?>
                          
                          <tr>
                            <td><?php echo $fetch_work->bms_work;?></td>
                            <?php
                              $sql1 = "SELECT x.work_vlu FROM prj_bms_work_valuation x,prj_bms_valuation y WHERE x.bms_work_id = '$fetch_work->id' AND y.project_id='$prj_id' AND y.subprj_id='$sub_prj_id' AND y.unique_id=x.unique_id";
                              
                              $result1 = mysqli_query($con,$sql1); 
                              $ftch1 = mysqli_fetch_object($result1);
                            ?>
                             <td><?php 
                             if(isset($ftch1->work_vlu)){ 
                                $wrk_vlu = $ftch1->work_vlu;
                                $total_wrk_vlu = $site_count * $wrk_vlu;
                                echo $total_wrk_vlu;
                              }else{
                                $total_wrk_vlu = '0';
                                echo $total_wrk_vlu;
                              }
                             ?></td>

                              <td>
                                <?php 
                              $sp = $_GET['spid'];
                              $sql3 = mysqli_query($con,"SELECT SUM(cmplt_unit) AS cnum FROM prj_dpr_subwork WHERE activity='Completed' AND sub_prj_id='$sp' AND status='1' AND sub_work = '$fetch_work->id' ");
                              $raw = mysqli_fetch_object($sql3); //complete = 3
                              $complete = $raw->cnum;
                               //echo  $complete;?>
                                
                                <?php  
                                if(isset($ftch1->work_vlu)){
                                   $complte_wrk_value = $complete * $wrk_vlu;
                                    echo $complte_wrk_value;
                                }else{
                                $complte_wrk_value = '0';
                                echo $complte_wrk_value;
                              }
                            
                             ?></td>
                             <td><!-- <?php  
                            if(isset($ftch1->work_vlu)){ 
                             $pending_wrk_value = $pending  * $wrk_vlu;
                             echo $pending_wrk_value;
                           }else{
                                $pending_wrk_value = '0';
                                echo $pending_wrk_value;
                           }
                             ?> -->
                               <?php  
                            if(isset($ftch1->work_vlu)){ 
                             $pending_wrk_value = $total_wrk_vlu  - $complte_wrk_value;
                             echo $pending_wrk_value;
                           }else{
                                $pending_wrk_value = '0';
                                echo $pending_wrk_value;
                           }
                             ?>

                             </td>
                             <td>
                               <?php 
                              $sql_ucc = mysqli_query($con,"SELECT SUM(cc) AS ucc,SUM(cp) AS ucp FROM prj_add_conversion WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id' AND bms_id='$fetch_work->id'");
                              $fetch_ucc = mysqli_fetch_object($sql_ucc);
                              //echo $fetch_ucc->ucc;
                              $vv = $fetch_ucc->ucc;
                              if(isset($ftch1->work_vlu)){ 
                             $wcc = $vv  * $wrk_vlu;
                             echo $wcc;
                           }else{
                                $wcc = '0';
                                echo $wcc;
                           }
                              ?>
                             </td>
                             <td>
                             
                              <?php 
                               $tt = $complete - $fetch_ucc->ucc;
                              if(isset($ftch1->work_vlu)){ 
                             $wcp = $tt * $wrk_vlu;
                             echo $wcp;
                           }else{
                                $wcp = '0';
                                echo $wcp;
                           }
                              ?>
                             </td>
                             <td><?php echo  $site_count;?></td>
                             <td>
                              <!-- <?php 
                              $sp = $_GET['spid'];
                              $sql3 = mysqli_query($con,"SELECT SUM(cmplt_unit) AS cnum FROM prj_dpr_subwork WHERE activity='Completed' AND sub_prj_id='$sp' AND status='1' AND sub_work = '$fetch_work->id' ");
                              $raw = mysqli_fetch_object($sql3); //complete = 3
                              $complete = $raw->cnum;
                               echo  $complete;?> -->
                                <?php echo $complete;?>
                              </td>
                             <td><?php   $pending_ucc = $site_count - $complete; echo $pending_ucc;?></td>
                              <td><?php 
                              if(isset($fetch_ucc->ucc)){
                                $tota_ucc = $fetch_ucc->ucc;
                              echo $tota_ucc;
                            }else{
                              $tota_ucc = 0;
                              echo $tota_ucc;
                            }
                              ?></td>
                               <td><?php 
                              
                             if(isset($tota_ucc)){
                              $total_ucp = $complete -  $tota_ucc;
                              echo $total_ucp;
                            }else{
                             $total_ucp = 0;
                             echo $total_ucp;
                            }
                              ?></td>
                          </tr>
                   
                 <?php }
                 }
                  ?>
                </tbody>
              </table>

                <div style="padding-top:10px;">
                  <!-- <form method="POST"> -->
                     <table class="table table-striped" id="sos">
                <thead>
                  <tr>
                  <th>SL.NO</th>
                  <th>BMS</th>
                  <th>DIST</th>
                  <th>BLOCK</th>
                  <th>GP</th>
                  <th>VILLAGE</th>
                  <th>HABITAT</th>
                  <th>TOTAL SITE</th>
                  <th>WC DATE</th>
                  <th>BILL VALUE</th>
                  <th>WC</th>
                  <th>CC</th>
                  <th>CP</th>
                  <th>UNIT</th>
                  <th>OPERATION</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 

                    $sqlnew = mysqli_query($con,"SELECT x.`unique_id` FROM prj_order x, prj_order_details y WHERE x.`project_name` = '$prj_id' AND y.`sp_name` = '$sub_prj_id'  AND x.`unique_id` = y.`unique_id`");

                    $ftchnew = mysqli_fetch_object($sqlnew);

                    $result2 = mysqli_query($con,"SELECT x.`bms_work`,x.`id`, y.`habitatname`,y.qty,d.`distname`,d.id AS distid,b.`blockname`,b.id AS blockid,g.`gpname`,g.id AS gpid,v.`villagename`,v.id AS vllgid FROM prj_order_add y,prj_district d,prj_block b,prj_gpanchayat g,prj_village v, prj_bms_work_mstr x, prj_manpower_tow a WHERE a.`project_id` = $prj_id AND a.`unique_id` = x.`unique_id` AND y.`unique_id` = '$ftchnew->unique_id' AND y.`did`=d.`id` AND y.`bid`=b.`id` AND y.`gid`=g.`id` AND y.`vid`=v.`id`");

                    //$row = mysqli_fetch_object($result2);
                    $j=1;
                    while($fetch= mysqli_fetch_object($result2)){

                    
                     ?>
                       
                <?php

               if(isset($_REQUEST["add_conversion$j"])) 
              {
                $bmsid = $_REQUEST["bmsid$j"];
                $habitname = $_REQUEST["habitname$j"];
                $wc = $_REQUEST["wc$j"];
                $distid = $_REQUEST["distid$j"];
                $blockid = $_REQUEST["blockid$j"];
                $gpid = $_REQUEST["gpid$j"];
                $vllgid = $_REQUEST["vllgid$j"];
                $quantity = $_REQUEST["quantity$j"];
                $com_date = $_REQUEST["com_date$j"];
                $workvalue = $_REQUEST["workvalue$j"];
                $rowid = $_REQUEST["row$j"];
                $created_on = date('Y-m-d H:i:s');

                if(isset($_REQUEST["unit_given$j"])){
                  $cc = $_REQUEST["unit_given$j"];
                }
                
                $cp = $wc - $cc;
                 $sql_insert1 = "INSERT INTO prj_add_conversion(project_id,subproject_id,bms_id,habitate,wc,cc,cp,given_unit) VALUES('$prj_id','$sub_prj_id','$bmsid','$habitname','$wc','$cc','$cp','$cc')";

                 $sql_insert = "INSERT INTO prj_bill_conversion(project_id,sp_id,bms_id,dist_id,block_id,gp_id,vllg_id,habitate_name,qty,complete_date,work_val,created_on,approve_status,row_id) VALUES('$prj_id','$sub_prj_id','$bmsid','$distid','$blockid','$gpid','$vllgid','$habitname','$quantity','$com_date','$workvalue','$created_on','1','$rowid')";
                

                $inss = mysqli_query($con,$sql_insert1);
                $inss1 = mysqli_query($con,$sql_insert);
                if($inss){
                  $msg="Work Conversion Completed";
                  echo "<b style='color: green;'>".$msg. "</b>";
                  ?>
                  <script>
                    window.location='conversion_bill.php?pid=<?php echo  $_REQUEST['pid'];?>&spid=<?php echo  $_REQUEST['spid'];?>&sc=<?php echo  $_REQUEST['sc'];?>&com=<?php echo  $_REQUEST['com'];?>&pen=<?php echo  $_REQUEST['pen'];?>';
                  </script>
             <?php   }

              }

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
                              <input type="hidden" name="quantity<?php echo $j;?>" value="<?php echo $fetch->qty;?>" id="qty<?php echo $j;?>">
                            </td>
                            <td>
                              <?php
                              $nw_qr = mysqli_query($con,"SELECT * FROM prj_sub_bms WHERE main_bms_id = '$fetch->id' AND bms_type = 'Work' ");
                             
                              $ft_qr = mysqli_fetch_object($nw_qr);

                                if(isset($ft_qr->id)){
                               $qr = $ft_qr->id;
                              }else{
                                $qr = '';
                              }
                              $query = mysqli_query($con,"SELECT DATE(cmpl_dt) as cmdt FROM prj_dpr_subwork WHERE sub_work='$qr' AND habitat='$fetch->habitatname' AND activity='Completed'");
                              

                              $fetcht_comdate = mysqli_fetch_object($query);
                              if(isset($fetcht_comdate->cmdt))
                              {
                                 $cmt =  $fetcht_comdate->cmdt;
                                 echo $cmt;
                              }else{
                                $cmt = 0;
                                echo $cmt;
                              }
                             
                              ?>
                              <input type="hidden" name="com_date<?php echo $j;?>" value="<?php echo $cmt;?>">
                            </td>
                            <td>
                              <?php
                              $query1 = mysqli_query($con,"SELECT x.work_vlu FROM prj_bms_work_valuation x,prj_bms_valuation y WHERE x.bms_work_id = '$fetch->id' AND y.project_id='$prj_id' AND y.subprj_id='$sub_prj_id' AND y.unique_id=x.unique_id");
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
                            
                                $wrk_cmp = mysqli_query($con,"SELECT SUM(cmplt_unit) as csm FROM prj_dpr_subwork WHERE project_name='$prj_id' AND sub_prj_id='$sub_prj_id' AND sub_work='$fetch->id' AND habitat='$fetch->habitatname' AND activity = 'Completed'");


                                
                                $ft_cmp = mysqli_fetch_object($wrk_cmp);

                                if(isset($ft_cmp->csm)){
                                  $wc = $ft_cmp->csm;
                                  echo $wc;
                                }else{
                                  $wc = 0;
                                  echo $wc;
                                }
                              ?>
                              <input type="hidden" name="wc<?php echo $j;?>" value="<?php echo $wc;?>" id="w<?php echo $j;?>">
                            </td>
                            <td>
                            <?php
                            $sql_cc = mysqli_query($con,"SELECT SUM(cc) AS sm_cc,SUM(given_unit) AS sm_u,cp FROM prj_add_conversion WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id' AND bms_id='$fetch->id' AND habitate='$fetch->habitatname'");
                            //echo"SELECT SUM(cc) AS sm_cc,cp FROM prj_add_conversion WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id' AND bms_id='$fetch->id' AND habitate='$fetch->habitatname'";
                           $fetch_cc = mysqli_fetch_object($sql_cc);
                           echo $fetch_cc->sm_cc;
                            ?>  
                               <input type="hidden" name="wrk_c<?php echo $j;?>" class="form-control" id="wrk_cc<?php echo $j;?>" value="<?php  echo $fetch_cc->sm_cc;?>">
                            </td> 
                            <td>
                              <?php 
                              $conversion_pending = $wc - $fetch_cc->sm_cc;
                              echo $conversion_pending;
                              ?>
                            </td>
                            <td>

                              <input type="text" name="unit_given<?php echo $j;?>" class="form-control" id="unt<?php echo $j;?>">
                              <input type="hidden" name="ug<?php echo $j;?>" class="form-control" id="ug<?php echo $j;?>" value="<?php echo $fetch_cc->sm_u;?>">
                            </td>
                            <script>
                              $(document).ready(function(){
                                   $('#app<?php echo $j;?>').hide();
                                var quantity = $('#w<?php echo $j;?>').val();
                                 var given_unit = $('#ug<?php echo $j;?>').val();
                                //alert(given_unit);
                                if(quantity == given_unit){
                                  //alert("Cannot Raise Unit");
                                  $('#unt<?php echo $j;?>').attr("readonly","true"); 
                                   $('#addcnv<?php echo $j;?>').hide();
                                    
                                }

                                $('#unt<?php echo $j;?>').keyup(function(){ 
                                  var a = $('#unt<?php echo $j;?>').val();
                                  a1 = parseInt(a);
                                  quantity1 = parseInt(quantity);
                                    var wrk_cc = $('#wrk_cc<?php echo $j;?>').val();
                                      res_wrk = quantity1 - wrk_cc;
                                      res_wr = parseInt(res_wrk);
                                  //alert(quantity1);
                                  if(a1 > quantity1){
                                    alert("Unit should be smaller than WC quantity");
                                  }
                                   if(a1 > res_wr){
                                    alert("You Cannot Raise The Unit");
                                  }
                                 });
                              });
                            </script>
                            <td nowrap>
                              <input type="submit" name="add_conversion<?php echo $j;?>" value="ADD CONVERSION" class="btn btn-success" style="border:0;" id="addcnv<?php echo $j;?>">
                                 
                            </td>
                         
                          </tr>
                 <?php $j++; } ?>
                 
                </tbody>
              </table>
            <!-- </form> -->
                </div>
           
               </div>
          </div>
          <div class="tab-pane fade" id="tab_default_2">
            <div class="col-md-12">

               <!-- <table class="table table-striped">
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
                 if(isset($_REQUEST['sc']) || isset($_REQUEST['com']) || isset($_REQUEST['pen']))
                 {
                    $site_count = $_REQUEST['sc'];
                    $complete = $_REQUEST['com'];
                    $pending = $_REQUEST['pen'];

                    $sql_supply = "SELECT x.*,y.bms_supply,y.id FROM prj_manpower_tow x,prj_bms_supply_mstr y WHERE x.project_id='$prj_id' AND x.unique_id=y.unique_id";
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

                             $complte_supply_value = $complete * $supply_vlu;
                             echo $complte_supply_value;
                           }else{
                              $complte_supply_value ='0';
                              echo $complte_supply_value;
                           } 
                             ?></td>
                             <td><?php  
                            if(isset($fetch4->supply_vlu)){

                             $pending_supply_value = $pending  * $supply_vlu;
                             echo $pending_supply_value;
                           }else{
                              $pending_supply_value ='0';
                              echo $pending_supply_value;
                           } 
                             ?></td>
                             <td><?php echo  $site_count;?></td>
                             <td><?php echo  $complete;?></td>
                             <td><?php echo  $pending;?></td>
                          </tr>
                   
                 <?php }
                 }
                  ?>
                </tbody>
              </table> -->
                <div style="padding-top:10px;">
                  
                     <table class="table table-striped">

                <thead>
                     <tr>
                  <th>SL.NO</th>
                  <th>BILLING MILESTONE</th>
                   <th>BMS NAME</th>
                  <th>TOTAL UNIT</th>
                  <th>TOTAL VALUE</th>
                  <th>UNIT RAISED</th>
                  <th>RAISED VALUE</th>
                  <th>PENDING UNIT</th>
                  <th>PEND VALUE</th>
                  <th>RAISED</th>
                  <th>UNIT</th>
                  <th>VALUE</th>
                  </tr>
                </thead>
                <tbody>
                 <?php
                 $z=1;
                 $sql_supply1 = "SELECT y.*,z.supply_vlu FROM prj_manpower_tow x,prj_bms_supply_mstr y,prj_bms_supply_valuation z WHERE x.project_id='$prj_id' AND x.unique_id=y.unique_id AND y.id=z.bms_supply_id";
                    $result2 = mysqli_query($con,$sql_supply1);
                    while ($fetch_supply1 = mysqli_fetch_object($result2)) { ?>
                    
    <?php
          if(isset($_REQUEST["raised$fetch_supply1->id"])) 
          {
           
          $supply_value = $_REQUEST["supply_value$fetch_supply1->id"];
          $uni_val =$_REQUEST["unit_count$fetch_supply1->id"];
          $uni_add =  $uni_val + $_REQUEST["unit_raised$fetch_supply1->id"];
          $raise_val = $_REQUEST["count_value$fetch_supply1->id"];
          $vlu = $_REQUEST["raise_vlu$fetch_supply1->id"];
          $new_val = $raise_val + $vlu;

          $pending_unit = $_REQUEST["pending_unit$fetch_supply1->id"];
          $pending_unit_val = $site_count - $uni_add;
          $pending_value_val = $pending_unit_val * $supply_value;

          $qry2 = mysqli_query($con,"SELECT unique_id FROM prj_bms_supply_valuation WHERE bms_supply_id = '$fetch_supply1->id' ");
          $ftch = mysqli_fetch_object($qry2);


          $new_qr = mysqli_query($con,"SELECT  * FROM prj_raise_bms WHERE prj_id = $prj_id AND sp_id = $sub_prj_id AND bms_supply_id = '$fetch_supply1->id' ");
          $cn = mysqli_num_rows($new_qr);

          if($cn>0){

            $sql_update = "UPDATE prj_raise_bms SET unit_raised='$uni_add',raise_vlu='$new_val',pending_unit='$pending_unit_val',pending_vlu='$pending_value_val' WHERE bms_supply_id='$fetch_supply1->id' AND prj_id = '$prj_id' AND sp_id = '$sub_prj_id'";
            //echo "UPDATE prj_raise_bms SET unit_raised='$uni_add',raise_vlu='$new_val',pending_unit='$pending_unit_val',pending_vlu='$pending_value_val' WHERE bms_supply_id='$fetch_supply1->id' AND prj_id = '$prj_id' AND sp_id = '$sub_prj_id'";
            mysqli_query($con,$sql_update);
          }else{
          
          $ins_qry = "INSERT INTO `prj_raise_bms`(`unique_id`, `prj_id`, `sp_id`, `bms_supply_id`, `unit_raised`, `raise_vlu`, `pending_unit`, `pending_vlu`) VALUES ('$ftch->unique_id','$prj_id','$sub_prj_id','$fetch_supply1->id','$uni_add','$new_val','$pending_unit_val','$pending_value_val')";
          mysqli_query($con,$ins_qry);
        }

          if($sql_update){
            $msg="Supply Value Raised Successfully";
            echo "<b style='color: green;'>".$msg. "</b>";
          }

          }
    ?>
                 
                 <tr>
                  <td><?php echo $z;?></td>
                   <td><?php echo $fetch_supply1->bms_supply;?>
                     <input type="hidden" name="bms_supply_id" value="<?php echo $fetch_supply1->id;?>">
                   </td>
                   <td><?php echo $fetch_supply1->bms_supply_alias;?></td>
                   <td><?php echo  $site_count;?></td>
                   <td>
                    <?php  
                       $supply_vlu1 = $fetch_supply1->supply_vlu;
                       $total_supply_vlu1 = $site_count *  $supply_vlu1;
                       echo $total_supply_vlu1;

                    ?>
                    <input type="hidden" name="supply_value<?php echo $fetch_supply1->id;?>" value="<?php echo $supply_vlu1;?>" id="supply<?php echo $fetch_supply1->id;?>">
                    </td>

                    <?php
                      $raise_qry = mysqli_query($con,"SELECT * FROM prj_raise_bms WHERE prj_id = $prj_id AND sp_id = $sub_prj_id AND bms_supply_id = '$fetch_supply1->id' ");
                      
                      $ftch_qry = mysqli_fetch_object($raise_qry);

                      if(isset($ftch_qry->unit_raised)){
                        $unt = $ftch_qry->unit_raised;
                      }else{
                        $unt = '0';
                      }
                    ?>


                    <td>
                      <?php if(isset($ftch_qry->unit_raised)){ echo $ftch_qry->unit_raised;}else{echo "0";}?>
                      <input type="hidden" name="unit_raised<?php echo $fetch_supply1->id;?>" value="<?php if(isset($ftch_qry->unit_raised)){ echo $ftch_qry->unit_raised;}else{echo "0";}?>">
                    </td>
                    <td><?php if(isset($ftch_qry->unit_raised)){ echo $ftch_qry->raise_vlu;}else{echo "0";}?>
                      <input type="hidden" name="raise_vlu<?php echo $fetch_supply1->id;?>" value="<?php if(isset($ftch_qry->unit_raised)){ echo $ftch_qry->raise_vlu;}else{echo "0";}?>">
                    </td>
                    <td>
                      <?php 
                        if(isset($ftch_qry->pending_unit)){
                          $pnd = $ftch_qry->pending_unit;
                        }else{
                          $pnd = '0';
                        }
                        if($pnd == '0' AND $site_count != $unt)
                      {
                        $stc = $site_count; //3
                        $pndg = $pnd;//0
                        $mlt = $stc+$pndg;//3
                        echo $mlt;
                      }
                      else{
                        $mlt = $pnd;
                        echo $mlt;
                      }
                      ?>
                      <input type="hidden" name="pending_unit<?php echo $fetch_supply1->id;?>" value="<?php echo $mlt;?>">
                    </td>
                    <td>
                      <?php  
                        if(isset($ftch_qry->pending_vlu)){
                          $pvlu = $ftch_qry->pending_vlu;
                        }else{
                          $pvlu = '0';
                        }
                       if($pvlu == '0' AND $site_count != $unt)
                       {
                         $supply_vlu1 = $fetch_supply1->supply_vlu;
                         $total_supply_vlu1 = $site_count *  $supply_vlu1;
                         $vlu = $pvlu;
                         $mtv = $total_supply_vlu1 + $vlu;
                         echo $mtv;
                       }else{
                        $mtv = $pvlu;
                        echo $mtv;
                       }
                      ?>
                      <input type="hidden" name="pending_value<?php echo $fetch_supply1->id;?>" value="<?php echo $mtv;?>">

                    </td>
                              
                            <?php
                            if($site_count!= $unt){
                            ?>  
                          <td>
                            <input type="submit" name="raised<?php echo $fetch_supply1->id;?>" id="btn1<?php echo $z;?>" class="btn btn-primary" value="RAISE">
                          </td>
                           <?php }
                           else{?>
                            <td><p style="color:green;">Already Raised</p></td>
                           <?php }
                            ?>
        
           <td><input type="text" name="unit_count<?php echo $fetch_supply1->id;?>" id="unit_cc<?php echo $fetch_supply1->id;?>" class="form-control" <?php if($site_count == $unt){ echo 'readonly';} ?>></td>
           
           <td><input type="text" name="count_value<?php echo $fetch_supply1->id;?>" id="cc_value<?php echo $fetch_supply1->id;?>" class="form-control" readonly></td>

           <script>
             $(document).ready(function(){
              $('#unit_cc<?php echo $fetch_supply1->id;?>').on('keyup',function(){
                 //alert('hello');
                 var a = $(this).val();
                //var a2 = Number(a);
                if(a <= <?php echo $mlt;?>){
                supply_value = $('#supply<?php echo $fetch_supply1->id;?>').val();
               
                count_value = a * supply_value;
                count_value1 = parseFloat(count_value).toFixed(2);
                var b = $('#cc_value<?php echo $fetch_supply1->id;?>').val(count_value1);
              }else{
                //$('#cc_value<?php echo $fetch_supply1->id;?>').val('');
                alert("You Cannot Raise the Unit");
                    
              }

              });
             });
           </script>
                 </tr>
               <?php $z++; } ?>
                </tbody>
              </table>
            
                </div>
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
                 <!--  <th>START DATE</th>
                  <th>COMPLETION DATE</th> -->
                  <th>WC</th>
                  <th>CC</th>
                  <th>CP</th>
                  <th>UNIT</th>
                  <th>OPERATION</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $a = 1;
                  $query2 = mysqli_query($con,"SELECT x.`unique_id` FROM prj_order x, prj_order_details y WHERE x.`project_name` = '$prj_id' AND y.`sp_name` = '$sub_prj_id'  AND x.`unique_id` = y.`unique_id`");

                    $fetch_unique = mysqli_fetch_object($query2);

                  $sql_trial = mysqli_query($con,"SELECT y.qty, y.habitatname,d.distname,d.id AS district_id,b.blockname,b.id AS block_id,g.gpname,g.id AS gp_id,v.villagename,v.id AS village_id FROM prj_order_add y,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE y.unique_id = '$fetch_unique->unique_id' AND y.did=d.id AND y.bid=b.id AND y.gid=g.id AND y.vid=v.id");
                  $query3 = mysqli_query($con,"SELECT trial_vlu FROM prj_valuation WHERE project_id='$prj_id' AND subprj_id='$sub_prj_id'");

                  $fetch_tv = mysqli_fetch_object($query3);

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
                      <td>
                         <?php
                              $wct = 0;
                              echo $wct;
                              ?>
                              <input type="hidden" name="wct<?php echo $a;?>" value="<?php echo  $wct;?>" id="wt<?php echo $a;?>">
                      </td>
                      <td>
                        <?php
                            $sql_cct = mysqli_query($con,"SELECT SUM(cc) AS sm_cct,SUM(given_unit) AS sm_ut,cp FROM prj_add_trial_conversion WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id' AND habitate='$fetch_trial->habitatname'");
                            //echo"SELECT SUM(cc) AS sm_cc,cp FROM prj_add_conversion WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id' AND bms_id='$fetch->id' AND habitate='$fetch->habitatname'";
                           $fetch_cct = mysqli_fetch_object($sql_cct);
                           echo $fetch_cct->sm_cct;

                            ?>  
                             <input type="hidden" name="cctt<?php echo $a;?>" value="<?php echo $fetch_cct->sm_cct;?>" id="cctt<?php echo $a;?>">
                      </td>
                      <td>
                        <?php 
                              $conversion_trial_pending = $wct - $fetch_cct->sm_cct;
                              echo $conversion_trial_pending;
                              ?>
                      </td>
                      <td>
                        
                              <input type="text" name="given_unit<?php echo $a;?>" class="form-control" id="unit_trial<?php echo $a;?>">
                              <input type="hidden" name="ugt<?php echo $a;?>" class="form-control" id="ugt<?php echo $a;?>" value="<?php echo $fetch_cct->sm_ut;?>">
                      </td>
                        <td nowrap>
                          <input type="submit" name="trail_conversion<?php echo $a;?>" value="ADD CONVERSION" class="btn btn-success" style="border:0;" id="addtrial<?php echo $a;?>">
                        
                        </td>
                          <script>
                              $(document).ready(function(){
                                   $('#appt<?php echo $a;?>').hide();
                                var t_quantity = $('#trial_qnty<?php echo $a;?>').val();
                                 var t_given_unit = $('#ugt<?php echo $a;?>').val();
                                
                                //alert(cctt); 
                                if(t_quantity == t_given_unit){
                                  //alert("Cannot Raise Unit");
                                  $('#unit_trial<?php echo $a;?>').attr("readonly","true"); 
                                   $('#addtrial<?php echo $a;?>').hide();
                                    $('#appt<?php echo $a;?>').show();
                                }

                                $('#unit_trial<?php echo $a;?>').keyup(function(){ 
                                  var d = $('#unit_trial<?php echo $a;?>').val();
                                  d1 = parseInt(d);
                                  t_quantity1 = parseInt(t_quantity);
                                   var cctt = $('#cctt<?php echo $a;?>').val();
                                   var res =  t_quantity1 - cctt;
                                   res1 = parseInt(res);
                                  //alert(res);
                                  if(d1 > t_quantity1){
                                    alert("Unit should be smaller than quantity");
                                  }
                                   if(d1 > res1){
                                    alert("You Cannot Raise the Unit");
                                  }
                                 });
                              });
                            </script>
                          <?php

               if(isset($_REQUEST["trail_conversion$a"])) 
              {
               
                $trial_habitatname = $_REQUEST["trial_habitatname$a"];
                $wct = $_REQUEST["wct$a"];
                 $trial_dist = $_REQUEST["trial_dist$a"];
                  $trial_block =$_REQUEST["trial_block$a"];
                  $trial_gpname = $_REQUEST["trial_gpname$a"];
                  $trial_villagename = $_REQUEST["trial_villagename$a"];
                  $trial_habitatname = $_REQUEST["trial_habitatname$a"];
                  $trial_qty = $_REQUEST["trial_qty$a"];
                  $trial_value = $_REQUEST["trial_value$a"];
                if(isset($_REQUEST["given_unit$a"])){
                  $cct = $_REQUEST["given_unit$a"];
                }
                
                $cpt = $wct - $cct;
                 $sql_insert_trail = "INSERT INTO prj_add_trial_conversion(project_id,subproject_id,habitate,wc,cc,cp,given_unit) VALUES('$prj_id','$sub_prj_id','$trial_habitatname','$wct','$cct','$cpt','$cct')";

                   $ins_qry1 = "INSERT INTO `prj_trial`(`prj_id`, `sp_id`, `dist`, `block`, `gp`, `village`, `habitate`,`total_site`,`value`,`approve_status`) VALUES ('$prj_id','$sub_prj_id','$trial_dist','$trial_block','$trial_gpname','$trial_villagename','$trial_habitatname','$trial_qty','$trial_value','1')";
        
                $sql_trial = mysqli_query($con,$ins_qry1);
                $inst = mysqli_query($con,$sql_insert_trail);
                if($inst){
                  $msg="Trail Run Conversion Completed";
                  echo "<b style='color: green;'>".$msg. "</b>";
                  ?>
                  <script>
                    window.location='conversion_bill.php?pid=<?php echo  $_REQUEST['pid'];?>&spid=<?php echo  $_REQUEST['spid'];?>&sc=<?php echo  $_REQUEST['sc'];?>&com=<?php echo  $_REQUEST['com'];?>&pen=<?php echo  $_REQUEST['pen'];?>';
                  </script>
                <?php
              }

              }

              ?>
               
                    </tr>


                  <?php 
                  $a++;} 

                  ?>
                </tbody>
              </table>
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
      
        <?php require_once('../../footer.php'); ?>
        </div>
    
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>

