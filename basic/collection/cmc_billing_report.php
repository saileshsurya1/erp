<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!-- 
::Page Nomenclature::

# Module Name: Collection Module <Module name for which is it used>
# Page Name: cmc_billing Report.php <self page name>
# About Page: This page is used for bill generation of  cmc.

# Creation By: Sitesh Moharana <who created the page>
# Creation Date: 2021-08-15 <page creation date>

# Linked Page(s): cmc_bill_details.php <pages name that link with this page>
# Database Tables: prj_project,prj_subproject,prj_valuation,main_valuation_add,prj_order_details,prj_order_add,main_bill_conversion,main_prj_add,main_prj,main_prj_details,prj_district,prj_block,prj_gpanchayat,prj_village <tables name that link with this page>

-->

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
      <?php if(!isset($_GET['type'])){?>
      <button onClick="history.go(-1)" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
      <?php }else{ ?>
      <button onClick="history.go(-1)" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
      <?php } ?>
      </span>

      <fieldset>
      <legend><h4>CMC Billing Report:</h4></legend>  
        <div class="col-lg-12">
          <div class="col-lg-3">
            <div class="form-group">
            <label for="mtype">PROJECT: </label>
            <?php 
            $sql = mysqli_query($con,"SELECT pname  FROM prj_project WHERE id='$prj_id'");
            $fetch_prj = mysqli_fetch_object($sql);
            if(isset($fetch_prj->pname)){ echo $fetch_prj->pname; }
            ?>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
            <label for="tname">SUB PROJECT: </label>
            <?php 
            $sql1 = mysqli_query($con,"SELECT spname  FROM prj_subproject WHERE id='$sub_prj_id'");
            $fetch_sub_prj = mysqli_fetch_object($sql1);
            if(isset($fetch_sub_prj->spname)){ echo $fetch_sub_prj->spname; }
            ?>
            </div>
          </div>
        </div>
        <div class="col-lg-12">
          <div class="col-lg-3">
            <div class="form-group">
            <label for="mtype">CMC PERIOD:</label>
            <?php  
            $query2 = mysqli_query($con,"SELECT main_time,select_main_mode FROM prj_valuation  WHERE project_id='$prj_id' AND subprj_id='$sub_prj_id'");
            if(mysqli_num_rows($query2) > 0){
              $fetch_perioud =  mysqli_fetch_object($query2);
              if(isset($fetch_perioud->main_time)){
              $cmc_per  = $fetch_perioud->main_time;
              echo  $cmc_per ;
              $mode = $fetch_perioud->select_main_mode;
              }
            }else{
              $query2 = mysqli_query($con,"SELECT cmc_per,mode FROM main_valuation_add  WHERE project_id='$prj_id' AND subproject_id='$sub_prj_id'");
              $fetch_perioud =  mysqli_fetch_object($query2);
              if(isset($fetch_perioud->cmc_per)){
              //echo "hello";
              $cmc_per  = $fetch_perioud->cmc_per;
              echo  $cmc_per;
              $mode = $fetch_perioud->mode;
              }
            }
            ?>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
            <label for="mtype">MODE : </label>
            <?php if(isset($mode)){ 
            echo $mode; 
            if( $mode == 'Monthly')
            {
            $time_period = 1;
            }
            else if( $mode == 'Quarterly')
            {
            $time_period = 3;
            }
            else if( $mode == 'Half Yearly')
            {
            $time_period = 6;
            }
            else if( $mode == 'Yearly')
            {
            $time_period = 12;
            }
            }?>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
            <label for="mtype">NO OF PERIOD : </label>
            <?php 
            if(isset($mode)){
              if($mode == 'Monthly'){
              $count_per = ($cmc_per * 12)/1;
              echo $count_per;
              }
              else if($mode == 'Quarterly')
              {
              $count_per = ($cmc_per * 12)/3;
              echo $count_per;
              }
              else if($mode == 'Half Yearly')
              {
              $count_per = ($cmc_per * 12)/6;
              echo $count_per;
              }
              else if($mode == 'Yearly')
              {
              $count_per = ($cmc_per * 12)/12;
              echo $count_per;
              }
            }
            ?>
            </div>
          </div>
        </div>  
      </fieldset>
    </div>
    <div class="row">
      <div class="col-lg-12">
        <div class="table-responsive">
          <table class="table table-striped dt">
            <thead> 
              <tr> 
              <th>SL.NO</th>
              <th>DIST</th>
              <th>BLOCK</th>
              <th>GP</th>
              <th>VILL</th>
              <th>HABITAT</th>
              <th>UNIT</th>
              <th>COMP DT.</th>
              <th>COMP PERIOD</th>
              <th>UNIT TILL NOW&nbsp&nbsp(<span id="unit"></span>)</th>
              <th>PASSED&nbsp&nbsp(<span id="passed"></span>)</th>
              <th>BILLED</th>
              <th>UNBILLED</th>
              <th>OPERATION</th>
              </tr>

            </thead> 

            <tbody>
            <?php
            $sli = 1;

            $res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename FROM prj_order_details y,prj_order_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE   y.sp_name = '$sub_prj_id' AND y.unique_id=z.unique_id AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id ");


            $count = mysqli_num_rows($res);


            if($count > 0){

            while($fetch = mysqli_fetch_object($res)){ ?>

            <tr>
              <td><?php echo $sli; $sli++; ?></td>
              <td><?php echo $fetch->distname;?></td>
              <td><?php echo $fetch->blockname;?></td>
              <td><?php echo $fetch->gpname;?></td>
              <td><?php echo $fetch->villagename;?></td>
              <td><?php echo $fetch->habitatname;?></td>
              <td><?php $unt =  $fetch->qty;echo $unt;?></td> 
              <td>
              <?php 
              $sql_comp_dt = mysqli_query($con,"SELECT x.*,y.date FROM main_prj x,main_prj_details y WHERE x.id = y.p_id AND x.project = '$prj_id' AND x.sub_project = '$sub_prj_id' AND y.habitat = '$fetch->habitatname' AND x.status = '1' AND x.unique_id=y.unique_id ORDER BY y.id DESC LIMIT 1");
              if(mysqli_num_rows($sql_comp_dt) > 0 ){
                $fetch_comp_dt = mysqli_fetch_object($sql_comp_dt);
                if(isset($fetch_comp_dt->date)){
                $compl_dt = $fetch_comp_dt->date;
                echo $compl_dt;
              }
              }else{
              $sql_comp_dt = mysqli_query($con,"SELECT * FROM main_prj_add WHERE project_id ='$prj_id' AND subprj_id='$sub_prj_id' AND habitatname='$fetch->habitatname' ORDER BY id DESC LIMIT 1");
              if(mysqli_num_rows($sql_comp_dt) > 0 ){
              $fetch_comp_dt = mysqli_fetch_object($sql_comp_dt);
              if(isset($fetch_comp_dt->start_date)){
              $compl_dt = $fetch_comp_dt->start_date;
              echo $compl_dt;
              }
              }else{
              $compl_dt = '';
              }
              }
              ?>

              </td>
              <td>
              <?php
              if($compl_dt != ''){
              $date = new DateTime($compl_dt);
              $date->modify('+'.$cmc_per.'Year');
              $last_date = $date->format('Y-m-d');
              }else{
              $last_date = '';
              }
              $today_date = date('Y-m-d');
              if($today_date < $last_date){

              $date = new DateTime($compl_dt);
              for($i = 0;$i < $count_per;$i++){
              $date->modify('+'.$time_period.'month');
              $modewise = $date->format('Y-m-d');
              $arr[] = $modewise;
              } 
              $per=array();
              foreach ($arr as  $value) {
              if( $value < $today_date ){

              array_push($per,$value);
              }

              }
              $cnt = count($per);
              echo $cnt;
              //print_r($per);
              }else{
              $cnt = 0;
              echo $cnt;
              }

              ?>
              </td>
              <script>
              $(document).ready(function(){
              var sum1 = 0;
              var sum_pass1 = 0;
              $('.untillnow').each(function(){
              sum1 += Number($(this).val());

              });
              $('#unit').html(sum1);

              $('.passed_value').each(function(){
              sum_pass1 += Number($(this).val());
              });
              $('#passed').html(sum_pass1);

              });
              </script>
              <td>
              <?php
              $unit_till_now = $unt * $cnt;
              echo $unit_till_now;
              ?>
              <input type="hidden" name="unit_till" class="untillnow" value="<?php echo $unit_till_now;?>">
              </td>
              <td>
              <?php
              $sql_passed = mysqli_query($con,"SELECT SUM(conversion) AS sm_convert FROM main_bill_conversion WHERE project_id='$prj_id' AND subprj_id='$sub_prj_id' AND habitatname='$fetch->habitatname'");
              $fetch_passed = mysqli_fetch_object($sql_passed);
              if(isset($fetch_passed->sm_convert)){
              $total_conversion = $fetch_passed->sm_convert;
              echo  $total_conversion;
              }else{
              $total_conversion = 0;
              echo $total_conversion;
              }

              ?>
              <input type="hidden" name="pass" value="<?php echo $total_conversion;?>" class="passed_value">
              </td>
              <td>
              <?php
              $sql_bill_unitraised = mysqli_query($con,"SELECT SUM(y.total_unit) AS sum_t_unit FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id'  AND x.unique_id=y.unique_id AND x.first_approve_status='1' AND y.habitate='$fetch->habitatname' AND x.second_approve_status='1' ");

              $fetch_sql_bill_unitraised = mysqli_fetch_object($sql_bill_unitraised);
              $bill_unitraised = $fetch_sql_bill_unitraised->sum_t_unit;
              //echo $bill_unitraised;
              if(isset($bill_unitraised))
              {
              echo $bill_unitraised;
              }else{
              echo '0';
              }
              ?>
              </td>
              <td>
              <?php
              $total_pending = $total_conversion - $bill_unitraised;
              echo $total_pending;
              ?>
              </td>
              <td><a href="cmc_bill_details.php?prj_id=<?php echo $prj_id;?>&sub_prj_id=<?php echo $sub_prj_id;?>&habitate=<?php echo $fetch->habitatname;?>"><button  class="btn btn-success btn-xs" style="font-weight: bold;">VIEW</button></a></td>
            </tr>

            <?php 
            }}
            else{
            $j =1;
            $res = mysqli_query($con,"SELECT z.*,d.distname,b.blockname,g.gpname,v.villagename FROM main_prj_add z,prj_district d,prj_block b,prj_gpanchayat g,prj_village v WHERE  z.project_id = '$prj_id' AND z.subprj_id = '$sub_prj_id' AND z.did=d.id AND z.bid=b.id AND z.gid=g.id AND z.vid=v.id");

            while($fetch = mysqli_fetch_object($res)){ ?>

            <tr>
              <td><?php echo $j;?></td>
              <td><?php echo $fetch->distname;?></td>
              <td><?php echo $fetch->blockname;?></td>
              <td><?php echo $fetch->gpname;?></td>
              <td><?php echo $fetch->villagename;?></td>
              <td><?php echo $fetch->habitatname;?></td>
              <td><?php $unt = $fetch->qty;echo $unt;?></td>
              <td>
              <?php 
              $sql_comp_dt = mysqli_query($con,"SELECT x.*,y.date FROM main_prj x,main_prj_details y WHERE x.id = y.p_id AND x.project = '$prj_id' AND x.sub_project = '$sub_prj_id' AND y.habitat = '$fetch->habitatname' AND x.status = '1' AND x.unique_id=y.unique_id ORDER BY y.id DESC LIMIT 1");
              //echo"SELECT x.*,y.date FROM main_prj x,main_prj_details y WHERE x.id = y.p_id AND x.project = '$prj_id' AND x.sub_project = '$sub_prj_id' AND y.habitat = '$fetch->habitatname' AND x.status = '1' ORDER BY y.id DESC LIMIT 1";
              if(mysqli_num_rows($sql_comp_dt) > 0 ){
              $fetch_comp_dt = mysqli_fetch_object($sql_comp_dt);

              if(isset($fetch_comp_dt->date)){
              $comp_dt = $fetch_comp_dt->date;
              echo $comp_dt;
              }
              }else{

              $sql_comp_dt = mysqli_query($con,"SELECT * FROM main_prj_add WHERE project_id ='$prj_id' AND subprj_id='$sub_prj_id' AND habitatname='$fetch->habitatname' ORDER BY id DESC LIMIT 1");
              //echo "SELECT * FROM main_prj_add WHERE project_id ='$prj_id' AND subprj_id='$sub_prj_id' AND habitatname='$fetch->habitatname' ORDER BY id DESC LIMIT 1";
              if(mysqli_num_rows($sql_comp_dt) > 0){
              $fetch_comp_dt = mysqli_fetch_object($sql_comp_dt);
              if(isset($fetch_comp_dt->start_date)){
              $comp_dt = $fetch_comp_dt->start_date;
              echo $comp_dt;
              }
              }else{
              $comp_dt = '';
              }
              }
              ?>
              </td>
              <td>
              <?php
              if($comp_dt != ''){
              $date = new DateTime($comp_dt);
              $date->modify('+'.$cmc_per.'Year');
              $last_date = $date->format('Y-m-d');
              //echo $last_date;
              //echo $compl_dt;
              }else{

              $last_date = '';
              }
              $today_date = date('Y-m-d');

              if($today_date < $last_date){
              $date = new DateTime($comp_dt);
              for($i = 0;$i < $count_per;$i++){



              $date->modify('+'.$time_period.'month');
              $modewise = $date->format('Y-m-d');
              //$last_date = new DateTime($date);
              $arr[] = $modewise;


              } 
              //print_r($arr);
              $per=array();
              foreach ($arr as  $value) {
              if( $value < $today_date ){

              array_push($per,$value);
              }

              }
              //print_r($per);
              $cnt = count($per);
              echo $cnt;
              }else{
              $cnt = 0;
              echo $cnt;
              }
              ?>
              </td>
              <td>
              <?php
              $unit_till_now = $unt * $cnt;
              echo $unit_till_now;
              ?>
              <input type="hidden" name="unit_till1" value="<?php echo $unit_till_now;?>" class="unit_till">
              </td>
              <script>
              $(document).ready(function(){
              var sum = 0;
              var sum_pass = 0;
              $('.unit_till').each(function(){
              sum += Number($(this).val());
              //alert(sum);
              });
              $('#unit').html(sum);

              $('.passing').each(function(){
              sum_pass += Number($(this).val());
              //alert(sum);
              });
              $('#passed').html(sum_pass);
              });
              </script>
              <td>
              <?php
              $sql_passed = mysqli_query($con,"SELECT SUM(conversion) AS sm_convert FROM main_bill_conversion WHERE project_id='$prj_id' AND subprj_id='$sub_prj_id' AND habitatname='$fetch->habitatname'");
              $fetch_passed = mysqli_fetch_object($sql_passed);
              if(isset($fetch_passed->sm_convert)){
              $total_conversion = $fetch_passed->sm_convert;
              echo  $total_conversion;
              }else{
              $total_conversion = 0;
              echo $total_conversion;
              }

              ?>
              <input type="hidden" name="passn" value="<?php echo $total_conversion;?>" class="passing">
              </td>
              <td>
              <?php
              $sql_bill_unitraised = mysqli_query($con,"SELECT SUM(y.total_unit) AS sum_t_unit FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$prj_id' AND x.sp_id='$sub_prj_id'  AND x.unique_id=y.unique_id AND x.first_approve_status='1' AND y.habitate='$fetch->habitatname' AND x.second_approve_status='1' ");

              $fetch_sql_bill_unitraised = mysqli_fetch_object($sql_bill_unitraised);
              $bill_unitraised = $fetch_sql_bill_unitraised->sum_t_unit;
              //echo $bill_unitraised;
              if(isset($bill_unitraised))
              {
              echo $bill_unitraised;
              }else{
              echo '0';
              }
              ?>
              </td>
              <td>
              <?php
              $total_pending = $total_conversion - $bill_unitraised;
              echo $total_pending;
              ?>
              </td>
              <td><a href="cmc_bill_details.php?prj_id=<?php echo $prj_id;?>&sub_prj_id=<?php echo $sub_prj_id;?>&habitate=<?php echo $fetch->habitatname;?>"><button  class="btn btn-success btn-xs" style="font-weight: bold;">VIEW</button></a>
              </td>
            </tr>

            <?php 
            $j++;}
            } 
            ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <p style="padding-top:20px;">&nbsp;</p>

    <!-- //Body Ends Here -->      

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