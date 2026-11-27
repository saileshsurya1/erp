<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
require_once('collection_approver.php');
include "function.php";

$db = new collectionFun($con);
$sessionid = $_SESSION['ERP_SESS_ID']; 

$url= $_SERVER['HTTP_HOST'];   

   // Append the requested resource location to the URL   
$url.= $_SERVER['REQUEST_URI'];    
     
$str = $url;
$rmv_bfr = "collection/";
$newString = strstr($str, $rmv_bfr);

if(isset($_GET['tab_type']) || isset($_GET['msg'])){
  
  
  if(isset($_GET['ei_type']) && $_GET['ei_type']==2){
  $_SESSION['menu_link']="collection/cmc_bill_list_approve.php";
  }else{
  $_SESSION['menu_link']="collection/cmc_bill_list_ei_approve.php";
  }
  
}else{
$_SESSION['menu_link']=$newString;
}
?>
<!-- 
::Page Nomenclature::

# Module Name: Collection Module <Module name for which is it used>
# Page Name: cmc_bill_list_approve.php <self page name>
# About Page: This page is used for to fetch the data from bill.
        
# Creation By: Ashutosh Mohanty <who created the page>
# Creation Date: 2020-10-1 <page creation date>

# Modification By: Sitesh Moharana <who recently modified this page>
# Modification Date:2023-11-11 <page modification date>

# Linked Page(s): its a list page <pages name that link with this page>
# Database Tables: prj_project,prj_subproject,coll_cmc_billprint,coll_cmc_amt_details,coll_cmc_list_details <tables name that link with this page>

-->

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title> CMC Bill List Approve: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        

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
 <!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>

        <!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->

<!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">
    
    <link rel="shortcut icon" href="../images/favicon.png" />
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
  .tabtop .active a:before{content:"";position:absolute;top:15px;left:82px;color:#e31837;font-size:30px;}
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

<script>
$(document).ready(function() { 
  startclock ();
  $('.tbl').DataTable();
})
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
        <div class="row">
                    <div class="col-lg-12">
              <h4 class="page-header">CMC EI Bill Approve</h4>
            
                    </div>
                    <!-- /.col-lg-12 --><?php if(isset($msg)) { echo $msg; } ?>
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
          <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                               <span><button onClick='javascript:location.href="convert_cmc_ei.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Convert PI CMC BILL TO EI</button>
                </span>
                
                
              
              </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                        
  
                            <div class="col-lg-12">
                                <section class="home-content-top">

    <!--our-quality-shadow-->
       
    <div class="tabbable-panel">
      <div class="tabbable-line">
        <ul class="nav nav-tabs tabtop">
          <?php
          //$apprv_qry = $db->collection_approver(); //from function.php

          $where_sts = '';

          //pending request for head

          if ( in_array($sessionid, $first_approver['dept_head']) ) {

          $where_sts = "WHERE approve_status='0' || (approve_status='7' AND EI_inv_no='') ";

          }



          if ( in_array($sessionid, $second_approver['dept_head']) ) {

              $where_sts = "WHERE approve_status='1' ";

          }



          if ( in_array($sessionid, $third_approver['dept_head']) ) {

              $where_sts = "WHERE approve_status='4' ";

          }


          $sql_count_allreq = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE bill_type='EI'");
          $count_all = mysqli_num_rows($sql_count_allreq);
          ?>
          <?php if(isset($_GET['tab_type'])){
          if($_GET['tab_type']==2){
            $tab1_active="";
            $tab2_active="active";
            $tab3_active="";
            $tab4_active="";
            $tab5_active="";
          }

          if($_GET['tab_type']==3){
            $tab1_active="";
            $tab2_active="";
            $tab3_active="active";
            $tab4_active="";
            $tab5_active="";
          }

          if($_GET['tab_type']==5){
            $tab1_active="";
            $tab2_active="";
            $tab3_active="";
            $tab4_active="";
            $tab5_active="active";
          }

        }else{ 
          $tab1_active="active";
          $tab2_active="";
          $tab3_active="";
          $tab4_active="";
          $tab5_active="";
        }
        ?>
          <li class="<?php echo $tab1_active;?>"> <a href="#tab_default1" data-toggle="tab">All Requests&nbsp&nbsp&nbsp( <?php echo $count_all;?> )</a></li>
           <?php

          $sql_count_myreq = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE bill_type='EI' AND prprd_by_id='$_SESSION[ERP_SESS_ID]'");
          $count_my = mysqli_num_rows($sql_count_myreq);
          ?>
          <li class="<?php echo $tab2_active;?>"> <a href="#tab_default2" data-toggle="tab">My Request&nbsp&nbsp&nbsp( <?php echo $count_my;?> )</a></li>


          <?php 
           if ( (in_array($sessionid, $first_approver['dept_head'])) || (in_array($sessionid, $second_approver['dept_head']))|| (in_array($sessionid, $third_approver['dept_head'])) ) 
              {
                
                $query_1="SELECT * FROM coll_cmc_billprint_ei ".$where_sts." AND bill_type='EI' ORDER BY `id` DESC";
                $result = mysqli_query($con,$query_1);
                // Modified later

                //$sql_count_pending = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE first_approve_status='0' AND second_approve_status='0'");
                $count_pending = mysqli_num_rows($result);
            ?>
              
          <li class="<?php echo $tab3_active;?>"> <a href="#tab_default3" data-toggle="tab">Pending&nbsp&nbsp&nbsp( <?php echo  $count_pending ;?> )</a></li>
          
          <?php } ?>
          <li class="<?php echo $tab4_active;?>"><a href="#tab_default4" data-toggle="tab">Approved<!-- &nbsp&nbsp&nbsp( <?php echo  $count_pending ;?> ) --></a></li>
          <li class="<?php echo $tab5_active;?>"><a href="#tab_default5" data-toggle="tab">Rejected<!-- &nbsp&nbsp&nbsp( <?php echo  $count_pending ;?> ) --></a></li>
        </ul>
        <?php if(isset($_GET['tab_type'])){
          if($_GET['tab_type']==2){
            $tab1="tab-pane fade in";
            $tab2="tab-pane fade in active";
            $tab3="tab-pane fade in";
            $tab4="tab-pane fade in";
            $tab5="tab-pane fade in";
          }

          if($_GET['tab_type']==3){
            $tab1="tab-pane fade in";
            $tab2="tab-pane fade in";
            $tab3="tab-pane fade in active";
            $tab4="tab-pane fade in";
            $tab5="tab-pane fade in";
          }

          if($_GET['tab_type']==5){
            $tab1="tab-pane fade in";
            $tab2="tab-pane fade in";
            $tab3="tab-pane fade in";
            $tab4="tab-pane fade in";
            $tab5="tab-pane fade in active";
          }


        }else{ 
          $tab1="tab-pane fade in active";
          $tab2="tab-pane fade in";
          $tab3="tab-pane fade in";
          $tab4="tab-pane fade in";
          $tab5="tab-pane fade in";
        }
        ?>
        <div class="tab-content margin-tops">
          <div class="<?php echo $tab1;?>" id="tab_default1">
            <div class="col-md-12 table-responsive">
          
              <table class="table table-striped table-hover table-bordered tbl">
                <thead> 
                      <tr> 
                        <th>SL.NO.</th>
                        <th>DATE</th>
                        <th>REQ&nbspNO</th>
                        <th>EI No</th>
                        <th>INSTRUMENT&nbspDATE</th> 
                        <th>BILL TYPE</th> 
                        <th>VALUE</th> 
                        <th>PROJ</th> 
                        <th>SUB&nbspPROJ</th>  
                        <th>COLLEXE</th>
                        <th>STATUS</th>
                       <!--  <th>PREPARED&nbspBY</th> -->
                        <th>OPERATION</th>  
                      </tr> 
                    </thead> 
                <tbody>
                  <?php
                  $z = 1;
                  $sql_ftch = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE bill_type='EI' ORDER BY id DESC");
                  while($fetch = mysqli_fetch_object($sql_ftch)){
                  ?>
                   <tr> 
                        <td><?php echo $z; ?></td> 
                        <td style="width:145px"><?php echo $fetch->dated; ?></td>
                        <td >
                        <?php
                          echo $fetch->req_no;  
                        ?>                  
                        </td>
                        <td><?php echo $fetch->EI_inv_no; ?></td>
                        <td><?php echo $fetch->ins_date; ?></td> 
                        <td><?php echo $fetch->bill_type; ?></td>
                        <td>
                        <?php
                        $result1 = mysqli_query($con,"SELECT * FROM coll_cmc_amt_details_ei WHERE unique_id='$fetch->unique_id'");
                        if(mysqli_num_rows($result1) > 0){
                        $total_value=0;
                        while($fetch_rate = mysqli_fetch_object($result1)){
                        $total_value =  $total_value+($fetch_rate->rate*$fetch_rate->total_unit)+$fetch_rate->gst_val;

                        }
                        echo number_format("$total_value",2);
                        }

                        ?>
                        </td> 
                        <td><?php
                        $sql_pr = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='$fetch->project_id'");
                        $fetch_project = mysqli_fetch_object($sql_pr);
                        echo $fetch_project->pname;

                        ?></td> 
                        <td>
                          <?php
                        $sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='$fetch->sp_id'");
                        $fetch_sub_project = mysqli_fetch_object($sql_sub_pr);
                        echo $fetch_sub_project->spname;

                        ?>
                        </td> 
                        
                        <td>
                          <!-- <button onClick='javascript:window.open("uptask.php?id=<?php echo $fetch->id; ?>", "_self", "scrollbars=yes,resizable=yes,top=100,left=500,width=400,height=450"); return false;' class="btn btn-warning btn-xs"><strong>Edit</strong></button> -->
                          <?php
                        $sql_coll = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->collection_exe'");
                        $fetch_coll = mysqli_fetch_object($sql_coll);
                        echo $fetch_coll->fullname;
                        ?>

                        </td>
                      <td>
                        <?php 
                        if( $fetch->approve_status == '0' )
                        {   
                            $pending_bill="pending_bill";
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:maroon;'>Pending to ".$first_name."</b>";
                        }

                        if( $fetch->approve_status == '1' )
                        {   
                            $pending_bill="pending_bill";
                            $second_name=get_secondappr_name($second_approver['fullname']);
                            $status = "<b style='color:maroon;'>Pending to ".$second_name."</b>"; //finance approve
                        }

                        if( $fetch->approve_status == '2' )
                        {
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:orange;'>Recheck by ".$first_name."</b>";
                        }
                        if( $fetch->approve_status == '3' )
                        {
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:red;'>Rejected by ".$first_name."</b>";
                        }

                        if( $fetch->approve_status == '4' )
                        {   
                            $pending_bill="pending_bill";
                            $final_name=get_finalappr_name($third_approver['fullname']);
                            $status = "<b style='color:maroon;'>Pending to ".$final_name."</b>"; 
                        }

                        if( $fetch->approve_status == '5' )
                        {
                            $second_name=get_secondappr_name($second_approver['fullname']);
                            $status = "<b style='color:orange;'>Recheck by ".$second_name."</b>";
                        }

                        if( $fetch->approve_status == '6' )
                        {
                            $second_name=get_secondappr_name($second_approver['fullname']);
                            $status = "<b style='color:red;'>Rejected by ".$second_name."</b>";
                        }

                        if( $fetch->approve_status == '7' && $fetch->EI_inv_no != '')
                        {
                            $status = "<b style='color:green;'>Approved</b>";
                        }
                        
                        if( $fetch->approve_status == '7' && $fetch->EI_inv_no == '' )
                        {
                            $pending_bill="invoice_bill";
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:red;'>Pending to ".$first_name." (for EI Invoice)</b>";
                        }

                        if( $fetch->approve_status == '8' )
                        {
                            $final_name=get_finalappr_name($third_approver['fullname']);
                            $status = "<b style='color:orange;'>Recheck by ".$final_name."</b>";
                        }

                        if( $fetch->approve_status == '9' )
                        {
                            $final_name=get_finalappr_name($third_approver['fullname']);
                            $status = "<b style='color:red;'>Rejected by ".$final_name."</b>";
                        }
                        if($fetch->approve_status == '7' && ($fetch->collection_approve == '2' || $fetch->collection_approve == '4' || $fetch->collection_approve == '6'))
                        {
                        $status = "<b style='color:red;'>(CMC Deduction Rejected)</b>";
                        }
                        echo $status;
                        ?>
                      </td>
                        <td nowrap>

                          <?php
                          if( (in_array($sessionid, $first_approver['dept_head'])) && $fetch->approve_status == '0')
                          {
                          
                          ?>
                          <a href="cmc_ei_appview.php?view_id=<?php echo $fetch->id;?>&tabtype=<?php echo $pending_bill;?>"><button  class="btn btn-success btn-xs" style="font-weight: bold;">VIEW</button></a>
                          <?php }elseif((in_array($sessionid, $first_approver['dept_head'])) && $fetch->approve_status == '1'){?>
                          <a href="cmc_ei_appview.php?view_id=<?php echo $fetch->id;?>&tabtype=<?php echo $pending_bill;?>"><button  class="btn btn-success btn-xs" style="font-weight: bold;">VIEW</button></a>
                          <?php }elseif((in_array($sessionid, $third_approver['dept_head'])) && $fetch->approve_status == '4'){?>
                          <a href="cmc_ei_appview.php?view_id=<?php echo $fetch->id;?>&tabtype=<?php echo $pending_bill;?>"><button  class="btn btn-success btn-xs" style="font-weight: bold;">VIEW</button></a>
                         <?php }elseif(in_array($sessionid, $first_approver['dept_head']) && $fetch->approve_status == '7' && $fetch->EI_inv_no == ''){?>
                          <a href="cmc_ei_appview.php?view_id=<?php echo $fetch->id;?>&tabtype=<?php echo $pending_bill;?>"><button  class="btn btn-success btn-xs" style="font-weight: bold;">VIEW</button></a>
                          <?php }else{?>
                          <a href="cmc_ei_view.php?view_id=<?php echo $fetch->bill_id;?>&ei_id=<?php echo $fetch->id;?>"><button  class="btn btn-success btn-xs" style="font-weight: bold;">VIEW</button></a>
                         <?php }?>
                      </td>
                    </tr> 
                <?php $z++;} ?>
                
                </tbody>
              </table>
    
               </div>
      
          </div>
          <div class="<?php echo $tab2;?>" id="tab_default2">
            <div class="col-md-12 table-responsive">

              <table class="table table-striped table-hover table-bordered tbl">
                 <thead> 
                      <tr> 
                        <th>SL.NO.</th>
                        <th>DATE</th>
                        <th>REQ&nbspNO</th>
                        <th>EI No</th>
                        <th>INSTRUMENT&nbspDATE</th> 
                        <th>BILL TYPE</th>
                        <th>VALUE</th> 
                        <th>PROJ</th> 
                        <th>SUB&nbspPROJ</th> 
                        <th>COLLEXE</th>
                       <!--  <th>PREPARED&nbspBY</th> -->
                       <th>STATUS</th>
                        <th>OPERATION</th>  
                      </tr> 
                    </thead> 
                <tbody>
                  <?php
                  $i = 1;
                  $sql_ftch = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE bill_type='EI' AND prprd_by_id='$_SESSION[ERP_SESS_ID]' ORDER BY id DESC");
                  while($fetch = mysqli_fetch_object($sql_ftch)){
                  ?>
                  <tr> 
                        <td><?php echo $i; ?></td> 
                        <td  style="width:145px"><?php echo $fetch->dated; ?></td>
                        <td>
                        <?php
                          echo $fetch->req_no;  
                        ?>                  
                        </td>
                        <td><?php echo $fetch->EI_inv_no; ?></td>
                        <td><?php echo $fetch->ins_date; ?></td> 
                        <td><?php echo $fetch->bill_type; ?></td>
                        <td>
                        <?php
                        $result1 = mysqli_query($con,"SELECT main_basic FROM prj_valuation WHERE project_id='$fetch->project_id' AND subprj_id='$fetch->sp_id'");
                        if(mysqli_num_rows($result1) > 0){
                        $fetch_rate = mysqli_fetch_object($result1);
                        $rate =  $fetch_rate->main_basic;
                        echo $rate;
                        }else{
                        $result1 = mysqli_query($con,"SELECT basic_amount FROM main_valuation_add WHERE project_id='$fetch->project_id' AND subproject_id='$fetch->sp_id'");
                        if(mysqli_num_rows($result1) > 0){
                        $fetch_rate = mysqli_fetch_object($result1);
                        $rate =  $fetch_rate->main_basic;
                        echo $rate;
                        }
                        }

                        ?>
                        </td> 
                        <td><?php
                        $sql_pr = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='$fetch->project_id'");
                        $fetch_project = mysqli_fetch_object($sql_pr);
                        echo $fetch_project->pname;

                        ?></td> 
                        <td>
                          <?php
                        $sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='$fetch->sp_id'");
                        $fetch_sub_project = mysqli_fetch_object($sql_sub_pr);
                        echo $fetch_sub_project->spname;

                        ?>
                        </td> 
                        
                        <td>
                          
                          <?php
                        $sql_coll = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->collection_exe'");
                        $fetch_coll = mysqli_fetch_object($sql_coll);
                        echo $fetch_coll->fullname;
                        ?>

                        </td>
                      <!--   <td>
                        
                          <?php
                        $sql_prepare = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->prprd_by_id'");
                        $fetch_prepare = mysqli_fetch_object($sql_prepare);
                        echo $fetch_prepare->fullname;
                        ?>

                        </td> -->
                        <td>
                        <?php 
                        if( $fetch->approve_status == '0' )
                        {   
                            $pending_bill="pending_bill";
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:maroon;'>Pending to ".$first_name."</b>";
                        }

                        if( $fetch->approve_status == '1' )
                        {   
                            $pending_bill="pending_bill";
                            $second_name=get_secondappr_name($second_approver['fullname']);
                            $status = "<b style='color:maroon;'>Pending to ".$second_name."</b>"; //finance approve
                        }

                        if( $fetch->approve_status == '2' )
                        {
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:orange;'>Recheck by ".$first_name."</b>";
                        }
                        if( $fetch->approve_status == '3' )
                        {
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:red;'>Rejected by ".$first_name."</b>";
                        }

                        if( $fetch->approve_status == '4' )
                        {   
                            $pending_bill="pending_bill";
                            $final_name=get_finalappr_name($third_approver['fullname']);
                            $status = "<b style='color:maroon;'>Pending to ".$final_name."</b>"; 
                        }

                        if( $fetch->approve_status == '5' )
                        {
                            $second_name=get_secondappr_name($second_approver['fullname']);
                            $status = "<b style='color:orange;'>Recheck by ".$second_name."</b>";
                        }

                        if( $fetch->approve_status == '6' )
                        {
                            $second_name=get_secondappr_name($second_approver['fullname']);
                            $status = "<b style='color:red;'>Rejected by ".$second_name."</b>";
                        }

                        if( $fetch->approve_status == '7' && $fetch->EI_inv_no != '')
                        {
                            $status = "<b style='color:green;'>Approved</b>";
                        }
                        
                        if( $fetch->approve_status == '7' && $fetch->EI_inv_no == '' )
                        {
                            $pending_bill="invoice_bill";
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:red;'>Pending to ".$first_name." (for EI Invoice)</b>";
                        }

                        if( $fetch->approve_status == '8' )
                        {
                            $final_name=get_finalappr_name($third_approver['fullname']);
                            $status = "<b style='color:orange;'>Recheck by ".$final_name."</b>";
                        }

                        if( $fetch->approve_status == '9' )
                        {
                            $final_name=get_finalappr_name($third_approver['fullname']);
                            $status = "<b style='color:red;'>Rejected by ".$final_name."</b>";
                        }
                        if($fetch->approve_status == '7' && ($fetch->collection_approve == '2' || $fetch->collection_approve == '4' || $fetch->collection_approve == '6'))
                        {
                        $status = "<b style='color:red;'>(CMC Deduction Rejected)</b>";
                        }
                        echo $status;
                        ?>
                        </td>
                        <td nowrap>
                          <a href="cmc_ei_view.php?view_id=<?php echo $fetch->bill_id;?>&ei_id=<?php echo $fetch->id;?>"><button  class="btn btn-success btn-xs" style="font-weight: bold;">VIEW</button></a>
                          <?php if($fetch->approve_status == '2' || $fetch->approve_status == '0' || $fetch->approve_status == '5' || $fetch->approve_status == '8' || $fetch->approve_status == '10'){?>
                          <a href="edit_cmc_ei_billprint.php?edit_id=<?php echo $fetch->bill_id;?>&bill_type=<?php echo $fetch->bill_type;?>&ei_type=<?php echo $fetch->ei_type;?>"><button  class="btn btn-primary btn-xs" style="font-weight: bold;">EDIT</button></a>
                          <?php }?>
                      </td>
                    </tr>
                <?php $i++;} ?>
                
                </tbody>
              </table>
               </div>
      
          </div>           
            
            <?php 
            if ( in_array($sessionid, $first_approver['dept_head']) || in_array($sessionid, $second_approver['dept_head']) || in_array($sessionid, $third_approver['dept_head']))
            {
              ?>

              <div class="<?php echo $tab3;?>" id="tab_default3">
                <div class="col-md-12 table-responsive">
          
                  <table class="table table-striped table-hover table-bordered tbl">
                    <thead> 
                      <tr> 
                        <th>SL.NO.</th>
                        <th>DATE</th>
                        <th>REQ&nbspNO</th>
                        <th>EI No</th>
                        <th>INSTRUMENT&nbspDATE</th> 
                        <th>BILL TYPE</th>
                        <th>VALUE</th> 
                        <th>PROJ</th> 
                        <th>SUB&nbspPROJ</th> 
                        <th>COLLEXE</th>
                       <!--  <th>PREPARED&nbspBY</th> -->
                       <th>STATUS</th>
                        <th>OPERATION</th>  
                      </tr> 
                </thead> 
                <tbody>
                  <?php
                  $z = 1;        
            
                  // $sql_ftch = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE first_approve_status='0' AND second_approve_status ='0'  ORDER BY id DESC");
                  while($fetch = mysqli_fetch_object($result)){
                  ?>
                 <tr> 
                        <td><?php echo $z; ?></td> 
                        <td  style="width:145px"><?php echo $fetch->dated; ?></td>
                        <td>
                        <?php
                          echo $fetch->req_no;  
                        ?>                  
                        </td>
                        <td><?php echo $fetch->EI_inv_no; ?></td>
                        <td><?php echo $fetch->ins_date; ?></td> 
                        <td><?php echo $fetch->bill_type; ?></td>
                        <td>
                        <?php
                        $result1 = mysqli_query($con,"SELECT main_basic FROM prj_valuation WHERE project_id='$fetch->project_id' AND subprj_id='$fetch->sp_id'");
                        if(mysqli_num_rows($result1) > 0){
                        $fetch_rate = mysqli_fetch_object($result1);
                        $rate =  $fetch_rate->main_basic;
                        echo $rate;
                        }else{
                        $result1 = mysqli_query($con,"SELECT basic_amount FROM main_valuation_add WHERE project_id='$fetch->project_id' AND subproject_id='$fetch->sp_id'");
                        if(mysqli_num_rows($result1) > 0){
                        $fetch_rate = mysqli_fetch_object($result1);
                        $rate =  $fetch_rate->main_basic;
                        echo $rate;
                        }
                        }

                        ?>
                        </td> 
                        <td><?php
                        $sql_pr = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='$fetch->project_id'");
                        $fetch_project = mysqli_fetch_object($sql_pr);
                        echo $fetch_project->pname;

                        ?></td> 
                        <td>
                          <?php
                        $sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='$fetch->sp_id'");
                        $fetch_sub_project = mysqli_fetch_object($sql_sub_pr);
                        echo $fetch_sub_project->spname;

                        ?>
                        </td> 
                        
                        <td>
                          <!-- <button onClick='javascript:window.open("uptask.php?id=<?php echo $fetch->id; ?>", "_self", "scrollbars=yes,resizable=yes,top=100,left=500,width=400,height=450"); return false;' class="btn btn-warning btn-xs"><strong>Edit</strong></button> -->
                          <?php
                        $sql_coll = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->collection_exe'");
                        $fetch_coll = mysqli_fetch_object($sql_coll);
                        echo $fetch_coll->fullname;
                        ?>

                        </td>
                        <td>
                        <?php 
                        if( $fetch->approve_status == '0' )
                        {   
                            $pending_bill="pending_bill";
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:maroon;'>Pending to ".$first_name."</b>";
                        }

                        if( $fetch->approve_status == '1' )
                        {   
                            $pending_bill="pending_bill";
                            $second_name=get_secondappr_name($second_approver['fullname']);
                            $status = "<b style='color:maroon;'>Pending to ".$second_name."</b>"; //finance approve
                        }

                        if( $fetch->approve_status == '2' )
                        {
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:orange;'>Recheck by ".$first_name."</b>";
                        }
                        if( $fetch->approve_status == '3' )
                        {
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:red;'>Rejected by ".$first_name."</b>";
                        }

                        if( $fetch->approve_status == '4' )
                        {   
                            $pending_bill="pending_bill";
                            $final_name=get_finalappr_name($third_approver['fullname']);
                            $status = "<b style='color:maroon;'>Pending to ".$final_name."</b>"; 
                        }

                        if( $fetch->approve_status == '5' )
                        {
                            $second_name=get_secondappr_name($second_approver['fullname']);
                            $status = "<b style='color:orange;'>Recheck by ".$second_name."</b>";
                        }

                        if( $fetch->approve_status == '6' )
                        {
                            $second_name=get_secondappr_name($second_approver['fullname']);
                            $status = "<b style='color:red;'>Rejected by ".$second_name."</b>";
                        }

                        if( $fetch->approve_status == '7' && $fetch->EI_inv_no != '')
                        {
                            $status = "<b style='color:green;'>Approved</b>";
                        }
                        
                        if( $fetch->approve_status == '7' && $fetch->EI_inv_no == '' )
                        {
                            $pending_bill="invoice_bill";
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:red;'>Pending to ".$first_name." (for EI Invoice)</b>";
                        }

                        if( $fetch->approve_status == '8' )
                        {
                            $final_name=get_finalappr_name($third_approver['fullname']);
                            $status = "<b style='color:orange;'>Recheck by ".$final_name."</b>";
                        }

                        if( $fetch->approve_status == '9' )
                        {
                            $final_name=get_finalappr_name($third_approver['fullname']);
                            $status = "<b style='color:red;'>Rejected by ".$final_name."</b>";
                        }
                        if($fetch->approve_status == '7' && ($fetch->collection_approve == '2' || $fetch->collection_approve == '4' || $fetch->collection_approve == '6'))
                        {
                        $status = "<b style='color:red;'>(CMC Deduction Rejected)</b>";
                        }
                        echo $status;
                        ?>
                        </td>
                      <!--   <td>
                        
                          <?php
                        $sql_prepare = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->prprd_by_id'");
                        $fetch_prepare = mysqli_fetch_object($sql_prepare);
                        echo $fetch_prepare->fullname;
                        ?>

                        </td> -->
                        <td nowrap>
                          <?php if($fetch->approve_status != '7' || $fetch->EI_inv_no == ''){?>
                          <a href="cmc_ei_appview.php?view_id=<?php echo $fetch->id;?>&tabtype=<?php echo $pending_bill;?>"><button  class="btn btn-success btn-xs" style="font-weight: bold;">VIEW</button></a>
                          <!-- <select class="form-control" name="sts_updt" id="sts_updt">
                            <option value="">--select--</option>
                            <?php echo $option_drpdwn?>
                          </select> -->
                         <?php }else{?>
                          <a href="cmc_ei_view.php?view_id=<?php echo $fetch->bill_id;?>&ei_id=<?php echo $fetch->id;?>"><button  class="btn btn-success btn-xs" style="font-weight: bold;">VIEW</button></a>
                         <?php }?>
                      </td>
                    </tr>
                <?php $z++;} ?>
                 
                </tbody>
              </table>
           
 
               </div>
  

          </div>
          <?php } ?>
          <div class="<?php echo $tab4;?>" id="tab_default4">
            <div class="col-md-12">

              <table class="table table-striped table-hover table-bordered tbl">
                 <thead> 
                      <tr> 
                        <th>SL.NO.</th>
                        <th>DATE</th>
                        <th>REQ&nbspNO</th>
                        <th>EI No</th>
                        <th>INSTRUMENT&nbspDATE</th> 
                        <th>BILL TYPE</th>
                        <th>VALUE</th> 
                        <th>PROJ</th> 
                        <th>SUB&nbspPROJ</th> 
                        <th>COLLEXE</th>
                       <!--  <th>PREPARED&nbspBY</th> -->
                       <th>STATUS</th>
                        <th>OPERATION</th>  
                      </tr> 
                    </thead> 
                <tbody>
                  <?php
                  $sql_ftch = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE bill_type='EI' AND approve_status='7' ORDER BY id DESC");
                  while($fetch = mysqli_fetch_object($sql_ftch)){
                  ?>
                  <tr> 
                        <td><?php echo $i; ?></td> 
                        <td  style="width:145px"><?php echo $fetch->dated; ?></td>
                        <td>
                        <?php
                          echo $fetch->req_no;  
                        ?>                  
                        </td>
                        <td><?php echo $fetch->EI_inv_no; ?></td>
                        <td><?php echo $fetch->ins_date; ?></td> 
                        <td><?php echo $fetch->bill_type; ?></td>
                        <td>
                        <?php
                        $result1 = mysqli_query($con,"SELECT main_basic FROM prj_valuation WHERE project_id='$fetch->project_id' AND subprj_id='$fetch->sp_id'");
                        if(mysqli_num_rows($result1) > 0){
                        $fetch_rate = mysqli_fetch_object($result1);
                        $rate =  $fetch_rate->main_basic;
                        echo $rate;
                        }else{
                        $result1 = mysqli_query($con,"SELECT basic_amount FROM main_valuation_add WHERE project_id='$fetch->project_id' AND subproject_id='$fetch->sp_id'");
                        if(mysqli_num_rows($result1) > 0){
                        $fetch_rate = mysqli_fetch_object($result1);
                        $rate =  $fetch_rate->main_basic;
                        echo $rate;
                        }
                        }

                        ?>
                        </td> 
                        <td><?php
                        $sql_pr = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='$fetch->project_id'");
                        $fetch_project = mysqli_fetch_object($sql_pr);
                        echo $fetch_project->pname;

                        ?></td> 
                        <td>
                          <?php
                        $sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='$fetch->sp_id'");
                        $fetch_sub_project = mysqli_fetch_object($sql_sub_pr);
                        echo $fetch_sub_project->spname;

                        ?>
                        </td> 
                        
                        <td>
                          
                          <?php
                        $sql_coll = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->collection_exe'");
                        $fetch_coll = mysqli_fetch_object($sql_coll);
                        echo $fetch_coll->fullname;
                        ?>

                        </td>
                      <!--   <td>
                        
                          <?php
                        $sql_prepare = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->prprd_by_id'");
                        $fetch_prepare = mysqli_fetch_object($sql_prepare);
                        echo $fetch_prepare->fullname;
                        ?>

                        </td> -->
                        <td>
                        <?php 
                        if( $fetch->approve_status == '0' )
                        {   
                            $pending_bill="pending_bill";
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:maroon;'>Pending to ".$first_name."</b>";
                        }

                        if( $fetch->approve_status == '1' )
                        {   
                            $pending_bill="pending_bill";
                            $second_name=get_secondappr_name($second_approver['fullname']);
                            $status = "<b style='color:maroon;'>Pending to ".$second_name."</b>"; //finance approve
                        }

                        if( $fetch->approve_status == '2' )
                        {
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:orange;'>Recheck by ".$first_name."</b>";
                        }
                        if( $fetch->approve_status == '3' )
                        {
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:red;'>Rejected by ".$first_name."</b>";
                        }

                        if( $fetch->approve_status == '4' )
                        {   
                            $pending_bill="pending_bill";
                            $final_name=get_finalappr_name($third_approver['fullname']);
                            $status = "<b style='color:maroon;'>Pending to ".$final_name."</b>"; 
                        }

                        if( $fetch->approve_status == '5' )
                        {
                            $second_name=get_secondappr_name($second_approver['fullname']);
                            $status = "<b style='color:orange;'>Recheck by ".$second_name."</b>";
                        }

                        if( $fetch->approve_status == '6' )
                        {
                            $second_name=get_secondappr_name($second_approver['fullname']);
                            $status = "<b style='color:red;'>Rejected by ".$second_name."</b>";
                        }

                        if( $fetch->approve_status == '7' && $fetch->EI_inv_no != '')
                        {
                            $status = "<b style='color:green;'>Approved</b>";
                        }
                        
                        if( $fetch->approve_status == '7' && $fetch->EI_inv_no == '' )
                        {
                            $pending_bill="invoice_bill";
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:red;'>Pending to ".$first_name." (for EI Invoice)</b>";
                        }

                        if( $fetch->approve_status == '8' )
                        {
                            $final_name=get_finalappr_name($third_approver['fullname']);
                            $status = "<b style='color:orange;'>Recheck by ".$final_name."</b>";
                        }

                        if( $fetch->approve_status == '9' )
                        {
                            $final_name=get_finalappr_name($third_approver['fullname']);
                            $status = "<b style='color:red;'>Rejected by ".$final_name."</b>";
                        }
                        if($fetch->approve_status == '7' && ($fetch->collection_approve == '2' || $fetch->collection_approve == '4' || $fetch->collection_approve == '6'))
                        {
                        $status = "<b style='color:red;'>(CMC Deduction Rejected)</b>";
                        }
                        echo $status;
                        ?>
                        </td>
                        <td nowrap>
                          <a href="cmc_ei_view.php?view_id=<?php echo $fetch->bill_id;?>&ei_id=<?php echo $fetch->id;?>"><button  class="btn btn-success btn-xs" style="font-weight: bold;">VIEW</button></a>
                         
                      </td>
                    </tr>
                <?php $i++;} ?>
                
                </tbody>
              </table>
    
               </div>
      
          </div>

          <div class="<?php echo $tab5;?>" id="tab_default5">
            <div class="col-md-12">

              <table class="table table-striped table-hover table-bordered tbl">
                 <thead> 
                      <tr> 
                        <th>SL.NO.</th>
                        <th>DATE</th>
                        <th>REQ&nbspNO</th>
                        <th>EI No</th>
                        <th>INSTRUMENT&nbspDATE</th> 
                        <th>BILL TYPE</th>
                        <th>VALUE</th> 
                        <th>PROJ</th> 
                        <th>SUB&nbspPROJ</th> 
                        <th>COLLEXE</th>
                       <!--  <th>PREPARED&nbspBY</th> -->
                       <th>STATUS</th>
                        <th>OPERATION</th>  
                      </tr> 
                    </thead> 
                <tbody>
                  <?php
                  $sql_ftch = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE bill_type='EI' AND approve_status IN ('3','6','9') ORDER BY id DESC");
                  while($fetch = mysqli_fetch_object($sql_ftch)){
                  ?>
                  <tr> 
                        <td><?php echo $i; ?></td> 
                        <td  style="width:145px"><?php echo $fetch->dated; ?></td>
                        <td>
                        <?php
                          echo $fetch->req_no;  
                        ?>                  
                        </td>
                        <td><?php echo $fetch->EI_inv_no; ?></td>
                        <td><?php echo $fetch->ins_date; ?></td> 
                        <td><?php echo $fetch->bill_type; ?></td>
                        <td>
                        <?php
                        $result1 = mysqli_query($con,"SELECT main_basic FROM prj_valuation WHERE project_id='$fetch->project_id' AND subprj_id='$fetch->sp_id'");
                        if(mysqli_num_rows($result1) > 0){
                        $fetch_rate = mysqli_fetch_object($result1);
                        $rate =  $fetch_rate->main_basic;
                        echo $rate;
                        }else{
                        $result1 = mysqli_query($con,"SELECT basic_amount FROM main_valuation_add WHERE project_id='$fetch->project_id' AND subproject_id='$fetch->sp_id'");
                        if(mysqli_num_rows($result1) > 0){
                        $fetch_rate = mysqli_fetch_object($result1);
                        $rate =  $fetch_rate->main_basic;
                        echo $rate;
                        }
                        }

                        ?>
                        </td> 
                        <td><?php
                        $sql_pr = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='$fetch->project_id'");
                        $fetch_project = mysqli_fetch_object($sql_pr);
                        echo $fetch_project->pname;

                        ?></td> 
                        <td>
                          <?php
                        $sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='$fetch->sp_id'");
                        $fetch_sub_project = mysqli_fetch_object($sql_sub_pr);
                        echo $fetch_sub_project->spname;

                        ?>
                        </td> 
                        
                        <td>
                          
                          <?php
                        $sql_coll = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->collection_exe'");
                        $fetch_coll = mysqli_fetch_object($sql_coll);
                        echo $fetch_coll->fullname;
                        ?>

                        </td>
                      <!--   <td>
                        
                          <?php
                        $sql_prepare = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->prprd_by_id'");
                        $fetch_prepare = mysqli_fetch_object($sql_prepare);
                        echo $fetch_prepare->fullname;
                        ?>

                        </td> -->
                        <td>
                        <?php 
                        if( $fetch->approve_status == '0' )
                        {   
                            $pending_bill="pending_bill";
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:maroon;'>Pending to ".$first_name."</b>";
                        }

                        if( $fetch->approve_status == '1' )
                        {   
                            $pending_bill="pending_bill";
                            $second_name=get_secondappr_name($second_approver['fullname']);
                            $status = "<b style='color:maroon;'>Pending to ".$second_name."</b>"; //finance approve
                        }

                        if( $fetch->approve_status == '2' )
                        {
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:orange;'>Recheck by ".$first_name."</b>";
                        }
                        if( $fetch->approve_status == '3' )
                        {
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:red;'>Rejected by ".$first_name."</b>";
                        }

                        if( $fetch->approve_status == '4' )
                        {   
                            $pending_bill="pending_bill";
                            $final_name=get_finalappr_name($third_approver['fullname']);
                            $status = "<b style='color:maroon;'>Pending to ".$final_name."</b>"; 
                        }

                        if( $fetch->approve_status == '5' )
                        {
                            $second_name=get_secondappr_name($second_approver['fullname']);
                            $status = "<b style='color:orange;'>Recheck by ".$second_name."</b>";
                        }

                        if( $fetch->approve_status == '6' )
                        {
                            $second_name=get_secondappr_name($second_approver['fullname']);
                            $status = "<b style='color:red;'>Rejected by ".$second_name."</b>";
                        }

                        if( $fetch->approve_status == '7' && $fetch->EI_inv_no != '')
                        {
                            $status = "<b style='color:green;'>Approved</b>";
                        }
                        
                        if( $fetch->approve_status == '7' && $fetch->EI_inv_no == '' )
                        {
                            $pending_bill="invoice_bill";
                            $first_name=get_firstappr_name($first_approver['fullname']);
                            $status = "<b style='color:red;'>Pending to ".$first_name." (for EI Invoice)</b>";
                        }

                        if( $fetch->approve_status == '8' )
                        {
                            $final_name=get_finalappr_name($third_approver['fullname']);
                            $status = "<b style='color:orange;'>Recheck by ".$final_name."</b>";
                        }

                        if( $fetch->approve_status == '9' )
                        {
                            $final_name=get_finalappr_name($third_approver['fullname']);
                            $status = "<b style='color:red;'>Rejected by ".$final_name."</b>";
                        }
                        if($fetch->approve_status == '7' && ($fetch->collection_approve == '2' || $fetch->collection_approve == '4' || $fetch->collection_approve == '6'))
                        {
                        $status = "<b style='color:red;'>(CMC Deduction Rejected)</b>";
                        }
                        echo $status;
                        ?>
                        </td>
                        <td nowrap>
                          <a href="cmc_ei_view.php?view_id=<?php echo $fetch->bill_id;?>&ei_id=<?php echo $fetch->id;?>"><button  class="btn btn-success btn-xs" style="font-weight: bold;">VIEW</button></a>
                         
                      </td>
                    </tr>
                <?php $i++;} ?>
                
                </tbody>
              </table>
    
               </div>
      
          </div>
              
            </div>
          </div>
        </div>
</section>
                            </div>
    
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>              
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
<script>
<?php
  if(isset($_GET['approve_id'])){
  ?>
  $(document).ready(function(){
 // setTimeout(function(){ swal("Good job!", "Followup Successfully Done!", "success"); }, 2000);
        //setTimeout(2000); 
swal("LEAVE!", "Approved!", "success");
 

});
<?php } ?>
</script>
