<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

 <?php
if(isset($_GET['approve_id']))
{
    $approve_id = $_GET['approve_id'];
//if($_SESSION['ERP_SESS_ID'] == '216') {

    $sql_update = mysqli_query($con,"UPDATE hr_leave_cancel SET first_approve_status ='1' WHERE id='$approve_id'");

    $sql_cnl = mysqli_query($con,"SELECT x.lv_app_req,x.id AS cid,x.created_by,y.* FROM hr_leave_cancel x,hr_chk_lv_cancel y WHERE x.unique_id = y.unique_id AND x.id='$approve_id'");
    
     while($fetch_cnl = mysqli_fetch_object($sql_cnl))
     {
     $sql_mtch_lv = mysqli_query($con,"SELECT x.unique_id,x.fullday AS fdy,x.halfday,y.* FROM hr_leave_app x,hr_chk_leave y WHERE x.unique_id = y.unique_id AND x.created_by='$fetch_cnl->created_by' AND x.req_no='$fetch_cnl->lv_app_req' AND y.dated='$fetch_cnl->dated'");
     /*s*/
     $fetch_mtch_lv = mysqli_fetch_object($sql_mtch_lv);

     /*$sq_upt_status = mysqli_query($con,"UPDATE hr_chk_leave SET cancel_status='1' WHERE dated='$fetch_mtch_lv->dated' AND unique_id='$fetch_mtch_lv->unique_id'");
        //echo "UPDATE hr_chk_leave SET cancel_status='1' WHERE dated='$fetch_mtch_lv->dated' AND unique_id='$fetch_mtch_lv->unique_id'";*/

     if($fetch_mtch_lv->fullday == 'fullday'){
     /* echo $fetch_mtch_lv->fullday;
         echo '<br>';*/
        $full = 1;
      }else{
         $full = 0;
      }
      if($fetch_mtch_lv->first_half == '1st_half' || $fetch_mtch_lv->second_half == '2nd_half'){
         /* echo $fetch_mtch_lv->first_half;
          echo '<br>';*/
          $half = 0.5;
      }else{
         $half = 0;
      }
         $initial_halfday=$fetch_mtch_lv->halfday;
         $cal_hlfdy=$initial_halfday/2;
        $full_day = $fetch_mtch_lv->fdy - $full;
        $half_day = $cal_hlfdy - $half;
        //echo $full."<br>";
        //echo $full_day."<br>";
        $total = $full_day +  $half_day ;
         $aftrcal_hlfday=$half_day/0.5;
         
      $sq_upt_status = mysqli_query($con,"UPDATE hr_leave_app SET cncl_status='1',fullday='$full_day',halfday='$aftrcal_hlfday',t_lv_apply='$total' WHERE unique_id='$fetch_mtch_lv->unique_id'");
      $sq_upt_cancel_status = mysqli_query($con,"UPDATE hr_chk_leave SET cancel_status='1' WHERE id='$fetch_mtch_lv->id' AND dated='$fetch_cnl->dated'");
        /* echo $fetch_mtch_lv->fdy;
         echo '<br>';
         echo $full_day;
         echo '<br>';
         echo $fetch_mtch_lv->halfday;
         echo '<br>';
         echo $half_day;
         echo '<br>';
          echo $total;
         echo '<br>';
*/
}

      // $sq_upt_self_status = mysqli_query($con,"UPDATE hr_leave_cancel SET self_cnl_status='1' WHERE id='$fetch_cnl->id'");
//}
}
?>
<?php
if(isset($_GET['reapply_id']))
{
    $reapply_id = $_GET['reapply_id'];
//if($_SESSION['ERP_SESS_ID'] == '216') {

    $sql_update = mysqli_query($con,"UPDATE hr_leave_app SET reapply_status ='1',first_approve_status ='0' WHERE id='$reapply_id'");
//}
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Leave Cancel List: Suryam Group</title>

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
    table.dataTable td {
  font-size: 1em;
}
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
              <h4 class="page-header">Leave Cancel Apply</h4>
            
                    </div>
                    <!-- /.col-lg-12 --><?php if(isset($msg)) { echo $msg; } ?>
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
          <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span><button onClick='javascript:location.href="leave_cancel.php"' class="btn btn-success btn-xs" style="font-weight: bold;">RAISE CANCEL REQUEST</button>
                </span>
                
                
              
              </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                        
  
                            <div class="col-lg-12">
                                <section class="home-content-top">

    
    <!--our-quality-shadow-->
    
    
    <div class="tabbable-panel">
      <div class="tabbable-line" style="margin:10px;">
       <ul class="nav nav-tabs tabtop" >
                   <?php
                     $sql_count_allreq = mysqli_query($con,"SELECT * FROM hr_leave_cancel");
                     $count_all = mysqli_num_rows($sql_count_allreq);
                    ?>
<!--------------------Table for all request------------------->
             <li class="active"> <a href="#tab_default1" data-toggle="tab">All Requests&nbsp;&nbsp;&nbsp;( <?php echo $count_all;?> )</a></li>
                   <?php
                     $sql_count_myreq = mysqli_query($con,"SELECT * FROM hr_leave_cancel WHERE created_by='$_SESSION[ERP_SESS_ID]'");
                     $count_my = mysqli_num_rows($sql_count_myreq);
                   ?>
<!--------------------Table for my request------------------->
             <li> <a href="#tab_default2" data-toggle="tab">My Request&nbsp;&nbsp;&nbsp;( <?php echo $count_my;?> )</a></li>
                  <?php 
    //--------------------------Fetching data from emoployee service register To know wheather the employee belongs to office or site .
                      $sid=$_SESSION['ERP_SESS_ID'];//Session Id.
        
                                     $qry5 = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$sid'");
                                     $res5 = mysqli_fetch_object($qry5);
                                     $a5 = $res5->mstr_ref_id;
                                     if($a5 == 0){
			
                                     $ftchfrmsrvc5 = mysqli_query($con, "SELECT y.id, y.location_id, y.department_id, y.hierarchy_level, y.reporting_person, z.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_location z WHERE x.id=y.emp_name AND y.location_id=z.id AND x.id='$sid'");
                                     $mstrdata5 =mysqli_fetch_object($ftchfrmsrvc5);
         
                                                } 
                                      else {
          
                                      $ftchfrmsrvc5 = mysqli_query($con, "SELECT y.id, y.location_id, y.department_id, y.hierarchy_level, y.reporting_person, z.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_location z  WHERE x.mstr_ref_id=y.ref_id AND y.location_id=z.id AND y.ref_id='$a5' ");
                                      $mstrdata5 =mysqli_fetch_object($ftchfrmsrvc5);
           
   
                                           }
                               
                                $srvc_id=$mstrdata5->id;
                                $loc_typee=$mstrdata5->loc_type;
                                $deptide=$mstrdata5->department_id;
                                $hierarchy_levele=$mstrdata5->hierarchy_level;
           
                        if($loc_typee == 'office' && $hierarchy_levele == '1'){
                            //Query for count pending request for office employee.
                                $sql_count_mypendingo = mysqli_query($con,"SELECT x.* FROM hr_leave_cancel x, hr_leave_app y WHERE y.dept='$deptide' AND x.lv_app_req=y.req_no AND x.first_approve_status='0' AND x.self_cnl_status !='1'");
                                $count_mypendingo = mysqli_num_rows($sql_count_mypendingo);?>
                           
                                   <li> <a href="#tab_default3" data-toggle="tab">Pending&nbsp;&nbsp;&nbsp;( <?php echo  $count_mypendingo ;?> )</a></li>
                              <?php  
                                    $sql_count_completedo = mysqli_query($con,"SELECT x.* FROM hr_leave_cancel x, hr_leave_app y WHERE x.lv_app_req=y.req_no AND x.first_approve_status='1' OR x.first_approve_status='2' AND y.dept='$deptide'");
                                    $count_completedo = mysqli_num_rows($sql_count_completedo);
                               ?>
                                   <li><a href="#tab_default4" data-toggle="tab">Completed &nbsp;&nbsp;&nbsp;( <?php echo  $count_completedo ;?> )</a></li>
                          <?php }
                               else if($loc_typee == 'project'){ //employee belongs to site.
                                 
                                            $ftchfrmsrvcsite = mysqli_query($con, "SELECT y.id FROM hr_employee_service_register y WHERE y.reporting_person='$sid'");
                                            $mstrdatasite =mysqli_num_rows($ftchfrmsrvcsite);
	
                                            //echo $mstrdatasite;
                                             
                                                
                                       if($mstrdatasite>0)
                                          {
                                          
                                           //Query for count pending request for site employee.
                                        
                                             
                                            $sql_count_mypendings = mysqli_query($con,"SELECT x.* FROM hr_leave_cancel x, hr_leave_app y, hr_employee_service_register z WHERE y.srvc_id=z.id AND x.unique_id=y.unique_id AND x.first_approve_status='0' AND x.self_cnl_status !='1' AND z.repoting_person ='$sid'");
                                            $count_mypendings = mysqli_num_rows($sql_count_mypendings);
                                           //  echo "SELECT x.* FROM hr_leave_app x WHERE x.first_approve_status='0' AND cncl_status !='1' AND x.srvc_id='$pid'";
                                         ?>
                                           <li> <a href="#tab_default3" data-toggle="tab">Pending&nbsp;&nbsp;&nbsp;( <?php echo  $count_mypendings ;?> )</a></li>
            
                                     <?php 
                                             
                                            $sql_count_completeds = mysqli_query($con,"SELECT x.* FROM hr_leave_cancel x, hr_leave_app y, hr_employee_service_register z WHERE y.srvc_id=z.id AND x.unique_id=y.unique_id AND x.first_approve_status='1' OR x.first_approve_status='2' AND z.repoting_person ='$sid'");
                                            $count_completeds = mysqli_num_rows($sql_count_completeds);
                                        
                                                 
                                            ?>
            
                                           <li><a href="#tab_default4" data-toggle="tab">Completed &nbsp;&nbsp;&nbsp;( <?php echo  $count_completeds ;?> )</a></li>
                    
                                         <?php  }
                                      }
                                ?>
                
            
        </ul>
        <div class="tab-content margin-tops margin-bottom">
          <div class="tab-pane fade in active" id="tab_default1">
            
            <div class="col-md-12">
<!-------------------All Tab Table----------------> 
<table class="table table-striped table-hover table-bordered tbla" style=" border-collapse:collapse; margin:10px;">
                <thead>
                  <tr>
                <th >SL.NO.</th>
                <th style="text-align: center;">NAME</th>
                <th style="text-align: center;">LOCATION</th>
                <th style="text-align: center;">REQ NO.</th>
                 <th>START DATE</th>
                <th>END DATE</th> 
                <!--<th>NO. OF LV DURATION</th> 
                <th>NO. OF AAPLY LV</th>  -->
                <th style="text-align: center;">STATUS</th> 
                <th style="text-align: center;">Operation</th>
                </tr>
                </thead>
                <tbody>
                  <?php
                  $z = 1;
                  $sql_ftchat = mysqli_query($con,"SELECT y.*,x.lv_app_req,x.id AS cnl_id,x.self_cnl_status,x.first_approve_status AS first FROM hr_leave_cancel x,hr_leave_app y WHERE  x.lv_app_req=y.req_no  ORDER BY x.id DESC");
                  while($fetch_listat = mysqli_fetch_object($sql_ftchat)){
    //--------------------------------------------------Fetching full name and location name.
         $eidat=$fetch_listat->name;// Here eid means employ's mstr_emp table id.
        
        $qryat = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eidat'");
        $resat = mysqli_fetch_object($qryat);
        $aat = $resat->mstr_ref_id;
        if($aat == 0){
			
         $ftchfrmsrvcat = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eidat'");
         $mstrdataat =mysqli_fetch_object($ftchfrmsrvcat);
          
         } else {
          
         $ftchfrmsrvcat = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$aat'");
         $mstrdataat =mysqli_fetch_object($ftchfrmsrvcat);
	
   
        }
        
        //query to fetch master data
                  
                  ?>
                  <tr>
                    <td style="text-align: center;"><?php echo $z;?></td>
                    <td style="text-align: center;"><?php echo $mstrdataat->fullname;?></td>
                    <td style="text-align: center;"><?php echo $mstrdataat->lname;?></td>
                    <td style="text-align: center;"><?php echo $fetch_listat->req_no;?></td>
                     <td><?php echo $fetch_listat->from_date;?></td>
                    <td><?php echo $fetch_listat->to_date;?></td>
                    <!--<td><?php echo $fetch_listat->lv_duration;?></td>
                    <td><?php echo $fetch_listat->t_lv_apply;?></td> -->
                    <td style="text-align: center;">
                     <?php 
                     if($fetch_listat->first == '1'){
                                echo "<b style='color:green;'>Approved</b>";
                            }
                            elseif ($fetch_listat->first == '2') {
                                echo "<b style='color:red;'>Rejected</b>";
                            }elseif ($fetch_listat->self_cnl_status == '1') {
                                echo "<b style='color:red;'>Self Canceled</b>";
                            }
                            
                             elseif($fetch_listat->first == '0' && $fetch_listat->self_cnl_status == '0'){
                                echo "<b style='color:orange;'>Pending</b>";
                            }
                           

                            ?>
                                            
                                        </td>
                    <td style="text-align: center;" nowrap><a href="leave_cnl_view.php?view_id=<?php echo $fetch_listat->cnl_id;?>&req=<?php echo $fetch_listat->lv_app_req;?>"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a></td>
                  </tr>
                <?php $z++;} ?>
                
                </tbody>
              </table>
    
               </div>
      
          </div>
                    <div class="tab-pane fade in" id="tab_default2">
          
            <div class="col-md-12">
   <!----------------------MY PENDING TAB-------------->       
<table class="table table-striped table-hover table-bordered tblb">
                <thead>
                  <tr>
                  <th style="text-align: center;">SL.NO.</th>
                <th style="text-align: center;">NAME</th>
                <th style="text-align: center;">LOCATION</th>
                <th style="text-align: center;">REQ NO.</th>
                 <th>START DATE</th>
                <th>END DATE</th> 
                <!--<th>NO. OF LV DURATION</th> 
                <th>NO. OF AAPLY LV</th>  -->
                <th>STATUS</th> 
                <th>Operation</th>
                </tr>
                </thead>
                <tbody>
                  <?php
                  $i = 1;
                  $sql_ftchmp = mysqli_query($con,"SELECT y.*,x.lv_app_req,x.id AS cnl_id,x.self_cnl_status ,x.first_approve_status AS first FROM hr_leave_cancel x,hr_leave_app y WHERE  x.lv_app_req=y.req_no AND x.created_by='$_SESSION[ERP_SESS_ID]'  ORDER BY x.id DESC");
                  while($fetch_listmp = mysqli_fetch_object($sql_ftchmp)){
                      //--------------------------------------------------Fetching full name and location name.
         $eidmp=$fetch_listmp->name;// Here eid means employ's mstr_emp table id.
        
        $qrymp = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eidmp'");
        $resmp = mysqli_fetch_object($qrymp);
        $amp = $resmp->mstr_ref_id;
        if($amp == 0){
			
         $ftchfrmsrvcmp = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eidmp'");
         $mstrdatamp =mysqli_fetch_object($ftchfrmsrvcmp);
        
         } else {
          
         $ftchfrmsrvcmp = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$amp'");
         $mstrdatamp =mysqli_fetch_object($ftchfrmsrvcmp);
	
   
        }
        
        //query to fetch master data
                  
                  ?>
                
                  <tr>
                    <td style="text-align: center;"><?php echo $i;?></td>
                    <td style="text-align: center;"><?php echo $mstrdatamp->fullname;?></td>
                    <td style="text-align: center;"><?php echo $mstrdatamp->lname;?></td>
                    <td style="text-align: center;"><?php echo $fetch_listmp->req_no;?></td>
                     <td><?php echo $fetch_listmp->from_date;?></td>
                    <td><?php echo $fetch_listmp->to_date;?></td>
                    <!--<td><?php echo $fetch_list->lv_duration;?></td>
                    <td><?php echo $fetch_list->t_lv_apply;?></td> -->
                    <td style="text-align: center;">
                        <?php 
                     if($fetch_listmp->first == '1'){
                                echo "<b style='color:green;'>Approved</b>";
                            }elseif ($fetch_listmp->first == '2') {
                                echo "<b style='color:red;'>Rejected</b>";
                            }elseif ($fetch_listmp->self_cnl_status == '1') {
                                echo "<b style='color:red;'>Self Canceled</b>";
                            }
                            
                            elseif($fetch_listmp->first == '0' && $fetch_listmp->reapply_status == '0'){
                                echo "<b style='color:orange;'>Pending</b>";
                            }
                             elseif($fetch_listmp->first == '0' && $fetch_listmp->reapply_status == '1'){
                                echo "<b style='color:#06375c;'>ReApply</b>";
                            }
                            ?>
                                  
                    </td>
                    <td style="text-align: center;" nowrap><a href="leave_cnl_view.php?view_id=<?php echo $fetch_listmp->cnl_id;?>&req=<?php echo $fetch_listmp->lv_app_req;?>"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a> 
                        <!-- <?php if($fetch_list->first_approve_status != '2' && $fetch_list->first_approve_status != '1'){?>
                        <a href="leave_cancel.php?edit_id=<?php echo $fetch_list->cnl_id;?>"><button  class="btn btn-info btn-xs" style="font-weight: bold;">EDIT</button></a></td>
                        <?php }?> -->
                  </tr>
                <?php $i++;} ?>
                
                </tbody>
              </table>
               </div>
      
      
          </div>           
            
            
            <?php 
            
            if ($loc_typee == 'office' && $hierarchy_levele == '1') { ?>

                        <div class="tab-pane fade in" id="tab_default3">
           <div class="col-md-12">
<!---------------------pending tab---------------------->        
<table class="table table-striped table-hover table-bordered tblc">
                <thead>
                  <tr>
                  <th style="text-align: center;">SL.NO.office</th>
                <th style="text-align: center;">NAME</th>
                <th style="text-align: center;">LOCATION</th>
                <th style="text-align: center;">REQ NO.</th>
                <th>START DATE</th>
                <th>END DATE</th> 
                <!-- <th>NO. OF LV DURATION</th> 
                <th>NO. OF AAPLY LV</th> -->
                <th style="text-align: center;">Operation</th>
                </tr>
                </thead>
                <tbody>
                  <?php
                  $z = 1;
                  $sql_ftchpn = mysqli_query($con,"SELECT y.*,x.lv_app_req,x.id AS cnl_id,x.self_cnl_status,x.first_approve_status AS first FROM hr_leave_cancel x,hr_leave_app y WHERE y.dept='$deptide' AND  x.lv_app_req=y.req_no AND x.first_approve_status ='0' AND  x.self_cnl_status !='1' ORDER BY x.id DESC");
                  while($fetch_listpn = mysqli_fetch_object($sql_ftchpn)){  
    //--------------------------------------------------Fetching full name and location name.
         $eidpn=$fetch_listpn->name;// Here eid means employ's mstr_emp table id.
        
        $qrypn = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eidpn'");
        $respn = mysqli_fetch_object($qrypn);
        $apn = $respn->mstr_ref_id;
        if($apn == 0){
			
         $ftchfrmsrvcpn = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eidpn'");
         $mstrdatapn =mysqli_fetch_object($ftchfrmsrvcpn);
        
         } else {
          
         $ftchfrmsrvcpn = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$apn'");
         $mstrdatapn =mysqli_fetch_object($ftchfrmsrvcpn);
	
   
        }
        
        //query to fetch master data
                  
                  ?>
                  <tr>
                    <td style="text-align: center;"><?php echo $z;?></td>
                    <td style="text-align: center;"><?php echo $mstrdatapn->fullname;?></td>
                    <td style="text-align: center;"><?php echo $mstrdatapn->lname;?></td>
                    <td style="text-align: center;"><?php echo $fetch_listpn->req_no;?></td>
                     <td><?php echo $fetch_listpn->from_date;?></td>
                    <td><?php echo $fetch_listpn->to_date;?></td>
                   <!-- <td><?php echo $fetch_list->lv_duration;?></td>
                    <td><?php echo $fetch_list->t_lv_apply;?></td> -->
                
                    <td  style="text-align: center;" nowrap><a href="leave_cnl_view.php?view_id=<?php echo $fetch_listpn->cnl_id;?>&req=<?php echo $fetch_listpn->lv_app_req;?>&pgCheck=1"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a>
                       <!-- <a href="leave_cancel_list.php?approve_id=<?php echo $fetch_listpn->cnl_id;?>"><button  class="btn btn-primary btn-xs" style="font-weight: bold;">Approve</button></a>
                        <button  class="btn btn-danger btn-xs" style="font-weight: bold;" id="reject<?php echo $fetch_listpn->cnl_id;?>">Reject</button>
                       
                         <script>

    $(document).on('click', '#reject<?php echo $fetch_listpn->cnl_id;?>', function(e) {
            swal({
              title: 'Message',
              input: 'textarea',
              inputPlaceholder: 'Please type Your Message',
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              preConfirm: (email) => {
                return new Promise((resolve) => {
                  setTimeout(() => {
                    if (email === 'example@email.com') {
                      swal.showValidationError(
                        'This email is already taken.'
                      )
                    }
                    resolve()
                  }, 2000)
                })
              },
              allowOutsideClick: false
            }).then((result) => {
              if (result.value) {
                
                             var msg = result.value;
                             var rej_id = <?php echo $fetch_listpn->cnl_id;?>;
                            //alert(msg);
                            if(msg != ''){
                                $.ajax({
                                    url:'check_cnl_msg.php',
                                    data:{message:msg,reject_id:rej_id},
                                    type:'POST',
                                    success:function(bat){
                                        var sd = $.trim(bat);
                                        //$('#spid').html(sd);
                                      //alert(sd);
                                    }

                                });
                            }
                      

                swal({
                  type: 'success',
                  title: "<b style='color:red;'>Leave Cancel Successfully Rejected!</b>",
                  html: 'Your Submitted Message: ' + result.value
                })

              }
            });
        });
</script>-->

                    </td>
                  </tr>
                <?php $z++;} ?>
                 
                </tbody>
              </table>
           
 
               </div>
  


          </div>
                       <div class="tab-pane fade in" id="tab_default4">
            <div class="col-md-12">
<!--------------------------------Completed table--------------------->          
<table class="table table-striped table-hover table-bordered " id="tbl" >
                <thead>
                  <tr>
                  <th style="text-align: center;">SL.NO.office</th>
                <th style="text-align: center;">NAME</th>
                <th style="text-align: center;">LOCATION</th>
                <th style="text-align: center;">REQ NO.</th>
                 <th>START DATE</th>
                <th>END DATE</th> 
                <!--<th>NO. OF LV DURATION</th> 
                <th>NO. OF AAPLY LV</th>  -->
                <th style="text-align: center;">STATUS</th> 
                <th style="text-align: center;">Operation</th>
                </tr>
                </thead>
                <tbody>
                  <?php
                  $z = 1;
                 
                  $sql_ftch_cm = mysqli_query($con,"SELECT y.*,x.lv_app_req,x.id AS cnl_id,x.self_cnl_status,x.first_approve_status AS first FROM hr_leave_cancel x,hr_leave_app y WHERE  x.lv_app_req=y.req_no AND x.first_approve_status !='0' ORDER BY x.id DESC");
                  while($fetch_list_cm = mysqli_fetch_object($sql_ftch_cm)){
                 //--------------------------------------------------Fetching full name and location name.
         $eidcm=$fetch_list_cm->name;// Here eid means employ's mstr_emp table id.
        
        $qrycm = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eidcm'");
        $rescm = mysqli_fetch_object($qrycm);
        $acm = $rescm->mstr_ref_id;
        if($acm == 0){
			
         $ftchfrmsrvccm = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eidcm'");
         $mstrdatacm =mysqli_fetch_object($ftchfrmsrvccm);
        
         } else {
          
         $ftchfrmsrvccm = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$acm'");
         $mstrdatacm =mysqli_fetch_object($ftchfrmsrvccm);
	
   
        }
        
        //query to fetch master data
                  
                  ?>
                  <tr>
                    <td style="text-align: center;"><?php echo $z;?></td>
                    <td style="text-align: center;"><?php echo $mstrdatacm->fullname;?></td>
                    <td style="text-align: center;"><?php echo $mstrdatacm->lname;?></td>
                    <td style="text-align: center;"><?php echo $fetch_list_cm->req_no;?></td>
                    <td><?php echo $fetch_list_cm->from_date;?></td>
                    <td><?php echo $fetch_list_cm->to_date;?></td>
                     <!-- <td><?php echo $fetch_list_cm->lv_duration;?></td>
                   <td><?php echo $fetch_list_cm->t_lv_apply;?></td> -->
                    <td style="text-align: center;">
                     <?php 
                     if($fetch_list_cm->first == '1'){
                                echo "<b style='color:green;'>Approved</b>";
                            }
                     elseif ($fetch_list_cm->first == '2') {
                                echo "<b style='color:red;'>Rejected</b>";
                            }
                            
                            // elseif($fetch_list_cm->first == '0'){
                            //     echo "<b style='color:orange;'>Pending</b>";
                            // }
                            //  elseif($fetch_list_cm->first == '0' && $fetch_list->reapply_status == '1'){
                            //     echo "<b style='color:#06375c;'>ReApply</b>";
                            // }

                            ?>
                                            
                                        </td>
                    <td style="text-align: center;" nowrap><a href="leave_cnl_view.php?view_id=<?php echo $fetch_list_cm->cnl_id;?>&req=<?php echo $fetch_list_cm->lv_app_req;?>"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a>
                      <!-- <?php if($fetch_list_cm->first != '2'){ ?>
                      <a href="leave_apply_list.php?reapply_id=<?php echo $fetch_list_cm->id;?>"><button  class="btn btn-primary btn-xs" style="font-weight: bold;">ReApply</button></a>
                    <?php } ?> -->
                    </td>
                  </tr>
                <?php $z++;} ?>
                
                </tbody>
              </table>
    
               </div>
      
      
      
          </div>
              <?php }
           else if($loc_typee == 'project'){
                  $ftchfrmsrvcsite = mysqli_query($con, "SELECT y.id FROM  hr_employee_service_register y WHERE y.reporting_person='$sid'");
                  $mstrdatasite =mysqli_num_rows($ftchfrmsrvcsite);
	
                                            //echo $mstrdatasite;
                                             
                                                
                  if($mstrdatasite>0)
                                          
                  {?>
                                         
                                             
          

                        <div class="tab-pane fade in" id="tab_default3">
           <div class="col-md-12">
<!---------------------pending tab---------------------->        
<table class="table table-striped table-hover table-bordered tblc">
                <thead>
                  <tr>
                  <th style="text-align: center;">SL.NO.site</th>
                <th style="text-align: center;">NAME</th>
                <th style="text-align: center;">LOCATION</th>
                <th style="text-align: center;">REQ NO.</th>
                <th>START DATE</th>
                <th>END DATE</th> 
                <!-- <th>NO. OF LV DURATION</th> 
                <th>NO. OF AAPLY LV</th> -->
                <th style="text-align: center;">Operation</th>
                </tr>
                </thead>
                <tbody>
                  <?php
                  $z = 1;
                  $sql_ftchpn = mysqli_query($con,"SELECT y.*,x.lv_app_req,x.id AS cnl_id,x.self_cnl_status,x.first_approve_status AS first FROM hr_leave_cancel x,hr_leave_app y, hr_location z WHERE  x.lv_app_req=y.req_no AND x.first_approve_status ='0' AND  x.self_cnl_status !='1' AND y.location='$siteloc_id' AND y.location=z.id AND z.loc_type='project' ORDER BY x.id DESC");
                  while($fetch_listpn = mysqli_fetch_object($sql_ftchpn)){  
    //--------------------------------------------------Fetching full name and location name.
         $eidpn=$fetch_listpn->name;// Here eid means employ's mstr_emp table id.
        
        $qrypn = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eidpn'");
        $respn = mysqli_fetch_object($qrypn);
        $apn = $respn->mstr_ref_id;
        if($apn == 0){
			
         $ftchfrmsrvcpn = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eidpn'");
         $mstrdatapn =mysqli_fetch_object($ftchfrmsrvcpn);
        
         } else {
          
         $ftchfrmsrvcpn = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$apn'");
         $mstrdatapn =mysqli_fetch_object($ftchfrmsrvcpn);
	
   
        }
        
        //query to fetch master data
                  
                  ?>
                  <tr>
                    <td style="text-align: center;"><?php echo $z;?></td>
                    <td style="text-align: center;"><?php echo $mstrdatapn->fullname;?></td>
                    <td style="text-align: center;"><?php echo $mstrdatapn->lname;?></td>
                    <td style="text-align: center;"><?php echo $fetch_listpn->req_no;?></td>
                     <td><?php echo $fetch_listpn->from_date;?></td>
                    <td><?php echo $fetch_listpn->to_date;?></td>
                   <!-- <td><?php echo $fetch_list->lv_duration;?></td>
                    <td><?php echo $fetch_list->t_lv_apply;?></td> -->
                
                    <td  style="text-align: center;" nowrap><a href="leave_cnl_view.php?view_id=<?php echo $fetch_listpn->cnl_id;?>&req=<?php echo $fetch_listpn->lv_app_req;?>"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a>
                        <a href="leave_cancel_list.php?approve_id=<?php echo $fetch_listpn->cnl_id;?>"><button  class="btn btn-primary btn-xs" style="font-weight: bold;">Approve</button></a>
                        <button  class="btn btn-danger btn-xs" style="font-weight: bold;" id="reject<?php echo $fetch_listpn->cnl_id;?>">Reject</button>
                       
                         <script>

    $(document).on('click', '#reject<?php echo $fetch_listpn->cnl_id;?>', function(e) {
            swal({
              title: 'Message',
              input: 'textarea',
              inputPlaceholder: 'Please type Your Message',
              showCancelButton: true,
              confirmButtonText: 'Submit',
              showLoaderOnConfirm: true,
              preConfirm: (email) => {
                return new Promise((resolve) => {
                  setTimeout(() => {
                    if (email === 'example@email.com') {
                      swal.showValidationError(
                        'This email is already taken.'
                      )
                    }
                    resolve()
                  }, 2000)
                })
              },
              allowOutsideClick: false
            }).then((result) => {
              if (result.value) {
                
                             var msg = result.value;
                             var rej_id = <?php echo $fetch_listpn->cnl_id;?>;
                            //alert(msg);
                            if(msg != ''){
                                $.ajax({
                                    url:'check_cnl_msg.php',
                                    data:{message:msg,reject_id:rej_id},
                                    type:'POST',
                                    success:function(bat){
                                        var sd = $.trim(bat);
                                        //$('#spid').html(sd);
                                      //alert(sd);
                                    }

                                });
                            }
                      

                swal({
                  type: 'success',
                  title: "<b style='color:red;'>Leave Cancel Successfully Rejected!</b>",
                  html: 'Your Submitted Message: ' + result.value
                }).then(function() {
    window.location = "leave_cancel_list.php";
});


              }
            });
        });
</script>

                    </td>
                  </tr>
                <?php $z++;} ?>
                 
                </tbody>
              </table>
           
 
               </div>
  


          </div>
                       <div class="tab-pane fade in" id="tab_default4">
            <div class="col-md-12">
<!--------------------------------Completed table--------------------->          
<table class="table table-striped table-hover table-bordered " id="tbl" >
                <thead>
                  <tr>
                  <th style="text-align: center;">SL.NO.site</th>
                <th style="text-align: center;">NAME</th>
                <th style="text-align: center;">LOCATION</th>
                <th style="text-align: center;">REQ NO.</th>
                 <th>START DATE</th>
                <th>END DATE</th> 
                <!--<th>NO. OF LV DURATION</th> 
                <th>NO. OF AAPLY LV</th>  -->
                <th style="text-align: center;">STATUS</th> 
                <th style="text-align: center;">Operation</th>
                </tr>
                </thead>
                <tbody>
                  <?php
                  $z = 1;
                 
                  $sql_ftch_cm = mysqli_query($con,"SELECT y.*,x.lv_app_req,x.id AS cnl_id,x.self_cnl_status,x.first_approve_status AS first FROM hr_leave_cancel x,hr_leave_app y,hr_location z WHERE  x.lv_app_req=y.req_no AND x.first_approve_status !='0' AND y.location='$siteloc_id' AND y.location=z.id AND z.loc_type='project' ORDER BY x.id DESC");
                  while($fetch_list_cm = mysqli_fetch_object($sql_ftch_cm)){
                 //--------------------------------------------------Fetching full name and location name.
         $eidcm=$fetch_list_cm->name;// Here eid means employ's mstr_emp table id.
        
        $qrycm = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$eidcm'");
        $rescm = mysqli_fetch_object($qrycm);
        $acm = $rescm->mstr_ref_id;
        if($acm == 0){
			
         $ftchfrmsrvccm = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eidcm'");
         $mstrdatacm =mysqli_fetch_object($ftchfrmsrvccm);
        
         } else {
          
         $ftchfrmsrvccm = mysqli_query($con, "SELECT x.id, x.fullname, k.lname FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$acm'");
         $mstrdatacm =mysqli_fetch_object($ftchfrmsrvccm);
	
   
        }
        
        //query to fetch master data
                  
                  ?>
                  <tr>
                    <td style="text-align: center;"><?php echo $z;?></td>
                    <td style="text-align: center;"><?php echo $mstrdatacm->fullname;?></td>
                    <td style="text-align: center;"><?php echo $mstrdatacm->lname;?></td>
                    <td style="text-align: center;"><?php echo $fetch_list_cm->req_no;?></td>
                    <td><?php echo $fetch_list_cm->from_date;?></td>
                    <td><?php echo $fetch_list_cm->to_date;?></td>
                     <!-- <td><?php echo $fetch_list_cm->lv_duration;?></td>
                   <td><?php echo $fetch_list_cm->t_lv_apply;?></td> -->
                    <td style="text-align: center;">
                     <?php 
                     if($fetch_list_cm->first == '1'){
                                echo "<b style='color:green;'>Approved</b>";
                            }
                     elseif ($fetch_list_cm->first == '2') {
                                echo "<b style='color:red;'>Rejected</b>";
                            }
                            
                            // elseif($fetch_list_cm->first == '0'){
                            //     echo "<b style='color:orange;'>Pending</b>";
                            // }
                            //  elseif($fetch_list_cm->first == '0' && $fetch_list->reapply_status == '1'){
                            //     echo "<b style='color:#06375c;'>ReApply</b>";
                            // }

                            ?>
                                            
                                        </td>
                    <td style="text-align: center;" nowrap><a href="leave_cnl_view.php?view_id=<?php echo $fetch_list_cm->cnl_id;?>&req=<?php echo $fetch_list_cm->lv_app_req;?>"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a>
                      <!-- <?php if($fetch_list_cm->first != '2'){ ?>
                      <a href="leave_apply_list.php?reapply_id=<?php echo $fetch_list_cm->id;?>"><button  class="btn btn-primary btn-xs" style="font-weight: bold;">ReApply</button></a>
                    <?php } ?> -->
                    </td>
                  </tr>
                <?php $z++;} ?>
                
                </tbody>
              </table>
    
               </div>
      
      
      
          </div>
            
                                                <?php }
                                           }
                                
            
            ?>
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
<script>
<?php
  if(isset($_GET['approve_id'])){
  ?>
  $(document).ready(function(){
 // setTimeout(function(){ swal("Good job!", "Followup Successfully Done!", "success"); }, 2000);
        //setTimeout(2000); 
swal("LEAVE CANCEL!", "Approved!", "success").then(function() {
    window.location = "leave_cancel_list.php";
});


});
<?php } ?>
</script>
<script>
$(document).ready(function() { 
 
  $('.tbla').DataTable();
    $('.tblb').DataTable();
    $('.tblc').DataTable();
     $('#tbl').DataTable();
});
</script>
    </body>
</html>
