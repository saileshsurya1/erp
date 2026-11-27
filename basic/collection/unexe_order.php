<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');

 ///$get_no=$_GET['page'];

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Un Executed Order :" ;} ?> : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        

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
    
    <link rel="shortcut icon" href="../images/favicon.png" />
    
<!-- Calendar Date Picker-->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">


<!-- //Calendar -->
<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->    
         <!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<link href="../css/startmin.css" rel="stylesheet">
<!-- // -->

<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>

  $(function () {

      $('.datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
      //$('#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});

    });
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
.panel {margin-top: 0px;}
.panel .panel-heading { padding: 5px 5px 0 5px;}
.panel .nav-tabs {border-bottom: none;}

/* inactive tabs */ 
.ss > li > a               { background-color: #f5f5f5; color: #676767; border-color: #dddddd; border-width: 1px; padding: 5px 15px; line-height: 2; -webkit-transition: all 0.75s; -moz-transition: all 0.75s; transition: all 0.75s; }} 
.ss > li > a:active        { background-color: #f5f5f5; color: #676767;}
.ss > li > a:focus         { background-color: #f5f5f5; color: #676767;} 
.ss > li > a:hover         { background-color: #eeeeee; color: #676767; border-color: #dddddd;} 

/* active tabs */ 
.nav > li.active > a:hover  {color: #222222;} 
</style>
    </head>
    <script>
      $(document).ready(function(){
        $('#tblid').DataTable();
         $('#tbld').DataTable();
           


          
          //var get_no = getno-1;
    
         //var table = $('#tblid').dataTable();
        //table.fnPageChange(get_no,true);
     
         //var dt = $("#tblid").DataTable();
        // dt.ajax.reload(null, false); 

      
    
        
    });
    </script>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
         <?php require_once('../header.php'); // include Header Portion ?>
               
         <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                <!-- /.row -->
        <div class="row">
                    <div class="col-lg-12">

                        <h4 class="page-header" style="text-align: center;">UNEXECUTED ORDER</h4>
            <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                 
                
                <div class="row">
                    <div  class="panel panel-default panel-fade">
                  
                        <div class="panel-heading">

                                <ul class="nav nav-tabs ss">
                                 <li class="item1 active"><a href="#project" data-toggle="tab"><i class="fa fa-briefcase fa-fw"></i>PROJECT</a></li>
                                    <li class="item2"><a href="#cmc" data-toggle="tab"><span class="glyphicon glyphicon-cog"></span>CMC</a></li>
                                   <!--  <li><a href="#resco" data-toggle="tab"><i class="glyphicon glyphicon-list"></i>RESCO</a></li> -->
                                </ul>
     <div class="panel-body">
     <div class="tab-content">
     <div class="tab-pane fade in active" id="project">
        

        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; }?>
    
                  <div class="col-lg-12" >
                  
                <div class="table-responsive">
                <table class="table table-bodered"  id="tblid">
                 <thead> 
                      <tr>
                        <th>SL No.</th>  
                        <th>PROJECT</th>
                        <th>SUB PROJECT</th>
                        <th>SUBPROJECT VALUE</th>
                        <th>BILL RAISED</th>
                        <th>BILL PENDING</th>
                        <th>COLLECTION</th>
                        <th>COLLECTION PENDING</th>
                      </tr> 
                </thead> 
                        <tbody>     
                          <?php

                           $total_pend=0;
                           $total_coll_pend =0;
                           $sql = mysqli_query($con,"SELECT x.*,y.sp_name,p.pname,s.spname FROM prj_order x,prj_order_details y,prj_project p,prj_subproject s WHERE x.unique_id =y.unique_id AND x.project_name = p.id  AND y.sp_name=s.id");

                       // echo "SELECT x.award_value,(z.qty) as qtys FROM prj_order x,prj_order_add z WHERE x.unique_id =z.unique_id";exit;
                            $i=0;
                          while($fetch = mysqli_fetch_object($sql)){
                          ?>
                          <tr>
                            <td><?php echo $i;?></td>
                            <td><?php echo $fetch->pname;?><?php  $fetch->project_name;?></td>
                            <td><?php echo $fetch->spname;?><?php  $fetch->sp_name;?></td>
                           
                            <td>
                          <?php  
                          $sqlqty = mysqli_query($con,"SELECT SUM(qty) AS tqty FROM  prj_order_add WHERE unique_id='$fetch->unique_id'");
                          $fetch_qty = mysqli_fetch_object($sqlqty);
                          $totalunitycost = $fetch_qty->tqty;
                          $getbdvalue = mysqli_query($con,"SELECT db_vlu FROM `prj_valuation`  WHERE `project_id` = '$fetch->project_name' AND `subprj_id` ='$fetch->sp_name'"); 
                           $fetch_dbvalue = mysqli_fetch_object($getbdvalue);
                          //$totaldbcost = $fetch_dbvalue->db_vlu;
                            if(isset($fetch_dbvalue->db_vlu)){
                              $totaldbcost = $fetch_dbvalue->db_vlu;
                             }else{
                               $totaldbcost = 0;
                              ///echo $sub_prj_value;
                             }
                             $sub_prj_value =$totalunitycost*$totaldbcost;
                           echo number_format($sub_prj_value,2);
                             ?>
                               
                             </td>

                            <td>
                              <?php
                             $sql_bill_raised = mysqli_query($con,"SELECT SUM(y.amount) AS sm_amt,x.id FROM prj_billprint x,prj_amt_details y WHERE x.project_id='$fetch->project_name' AND x.sp_id='$fetch->sp_name' AND x.unique_id=y.unique_id AND first_approve_status = '1' AND second_approve_status = '1'");
                               // echo "SELECT SUM(y.amount) AS sm_amt,x.id FROM prj_billprint x,prj_amt_details y WHERE x.project_id='$fetch->project_name' AND x.sp_id='$fetch->sp_name' AND x.unique_id=y.unique_id AND first_approve_status = '1' AND second_approve_status = '1'";exit;


                                 $sql_trial_bill_raised = mysqli_query($con,"SELECT SUM(y.amount) AS sm_trial_amt,x.id FROM prj_billprint x,prj_amt_trial_details y WHERE x.project_id='$fetch->project_name' AND x.sp_id='$fetch->sp_name' AND x.unique_id=y.unique_id AND first_approve_status = '1' AND second_approve_status = '1'");

                                $fetch_bill_raised = mysqli_fetch_object($sql_bill_raised);
                                $fetch_trial_bill_raised = mysqli_fetch_object($sql_trial_bill_raised);
                                if(isset($fetch_bill_raised->sm_amt)){
                                  $bill_raised = $fetch_bill_raised->sm_amt;
                                  //echo $bill_raised;
                                   }else{
                                  $bill_raised = 0;
                                  //echo $bill_raised;
                                   }
                                  if(isset( $fetch_trial_bill_raised->sm_trial_amt)){
                                  $trial_bill_raised = $fetch_trial_bill_raised->sm_trial_amt;
                                  //echo $trial_bill_raised;
                                  }else{
                                  $trial_bill_raised = 0;
                                  //echo $trial_bill_raised;
                                  }
                                  $total_bill_raised = $bill_raised + $trial_bill_raised;


                                  //echo $total_bill_raised;
                              ?>
                            <a href="unexe_details.php?prj_id=<?php echo $fetch->project_name;?>&sub_prj_id=<?php echo $fetch->sp_name;?>&total_billraised=<?php echo number_format($total_bill_raised,2);?>"><?php echo number_format($total_bill_raised,2);?></a>
                            </td>
                            <td>
                              <?php
                              if(isset($sub_prj_value) || isset($bill_raised)){
                              $bill_pending = $sub_prj_value - $total_bill_raised;
                              echo number_format($bill_pending,2);
                              }
                              ?>
                            </td>
                            <td>
                              <?php
                                  $sql_total_cr = mysqli_query($con,"SELECT SUM(z.`coll_amount`) AS sum_cmt,z.`coll_date` FROM prj_billprint x,  coll_collection z WHERE x.`project_id`='$fetch->project_name' AND x.`sp_id`='$fetch->sp_name' AND x.`id`= z.`bill_id` AND x.`first_approve_status` = '1' AND x.`second_approve_status` = '1'");
                                 
                                  //AND x.`orgn`='$org_id' AND z.`coll_date` BETWEEN '$frmdate' AND '$todate'
                                  $fetch_total_cr = mysqli_fetch_object($sql_total_cr);
                                  $coll_amt =   $fetch_total_cr->sum_cmt;
                                  
                                  $total = $coll_amt;
                                  if($total!='')
                                  {
                                    $total;
                                  }else{
                                    $total=0;
                                  }

                               //$total = $coll_amt + $noncllt_amt + $collt_amt;
                                  //echo $total;
                                ?>
                            <a href="unexe_details.php?prj_id=<?php echo $fetch->project_name;?>&sub_prj_id=<?php echo $fetch->sp_name;?>&coll_ttl=<?php echo $total;?>"><?php  echo number_format($total,2); ?></a>
                            </td>
                            <td>
                              <?php
                              $coll_pending = $total_bill_raised - $total;
                              echo number_format($coll_pending,2);
                              ?>
                             
                            </td>
                          </tr>
                          <?php 
                          $total_pend = $total_pend+$bill_pending;
                            $total_coll_pend = $total_coll_pend+$coll_pending;
                           ?>
                        
                        <?php 
                         $i++;
                          } 
                        ?>
                          
                        </tbody>
                    <p><b style="right:100px;padding-left:30%;"> BILL PENDING:  <?php echo number_format($total_pend,2); ?></b><br>
                        <b style="right:100px;padding-left:30%;">COLLECTION PENDING:  <?php echo  number_format($total_coll_pend,2);?></b>
   
                      <span style="float:right; padding-right:10px;margin-bottom:5px;">
                       <form method="POST" class="form-inline" action="dwnld_unexe_oreder.php">
                       <input type="submit" name="smtdown_treport" value="Download" class="btn btn-primary btn-xs">
                       </form>
                       </span></p>
                    </table>
                    
                    </div>
                     
                  </div>
        
        
              
         <!-- //Body Ends Here -->
         </div>

         <div class="tab-pane fade" id="cmc">

          
                
                  <div class="col-lg-12" >
                                <div class="table-responsive">
                                    <table class="table table-bodered"  id="tbld">
                <thead> 
                      <tr>  
                        <th style="width:125px";>PROJECT</th>
                        <th>SUB PROJECT</th>
                        <th>SUBPROJECT VALUE</th>
                        <th>BILL RAISED</th>
                        <th>BILL PENDING</th>
                        <th>COLLECTION</th>
                        <th>COLLECTION PENDING</th>
                      </tr> 
                    </thead> 
                        <tbody>
                         <?php
                          $total_cmc_pending=0;
                          $total_cmc_coll_pending=0;
                            $sql_cmc = mysqli_query($con,"SELECT x.*,p.pname,s.spname FROM  prj_project p,prj_subproject s,prj_valuation x WHERE x.maintenance='Yes' AND x.project_id=p.id AND x.subprj_id=s.id");
                            $sql_cmc1 = mysqli_query($con,"SELECT x.*,p.pname,s.spname FROM  prj_project p,prj_subproject s,main_valuation_add x WHERE  x.project_id=p.id AND x.subproject_id=s.id");

                     while($getval = mysqli_fetch_object($sql_cmc))
                        {
                         ?>
                          <tr>
                            <td><?php echo $getval->pname;?><?php  $getval->project_id;?></td>
                            <td><?php echo $getval->spname;?><?php  $getval->subprj_id;?></td>
                            <td>
                            <?php 

                           $results = mysqli_query($con,"SELECT x.*,y.sp_name FROM prj_order x,prj_order_details y WHERE x.unique_id =y.unique_id AND x.project_name ='$getval->project_id'  AND y.sp_name='$getval->subprj_id'");
                           $fetch_data = mysqli_fetch_object($results);
                           
                           if(isset($fetch_data->unique_id))
                           {
                           $sqlcmcqty = mysqli_query($con,"SELECT SUM(qty) AS cqty FROM  prj_order_add WHERE unique_id='$fetch_data->unique_id'");
                           $fetch_cmcqty = mysqli_fetch_object($sqlcmcqty);
                            $totalcmc_qty =  $fetch_cmcqty->cqty; 
                           }
                           else{
                            $totalcmc_qty=0;
                           }
                          ?>

                        <?php 
                        $sub_val=$getval->main_vlu; 
                       echo $total_cost = $totalcmc_qty*$sub_val;
                        ?></td>


                           <td>
                             <?php
                                 $sql_cmcbill_raised = mysqli_query($con,"SELECT SUM(y.amount) AS sm_amts,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval->project_id' AND x.sp_id='$getval->subprj_id' AND x.unique_id=y.unique_id AND first_approve_status = '1' AND second_approve_status = '1'");
                                //echo "SELECT SUM(y.amount) AS sm_amt,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval->project_id' AND x.sp_id='$getval->subprj_id' AND x.unique_id=y.unique_id AND first_approve_status = '1' AND second_approve_status = '1'";exit;
                                $fetch_cmcbill_raised = mysqli_fetch_object($sql_cmcbill_raised);
                                
                                if(isset($fetch_cmcbill_raised->sm_amts)){
                                  $cmcbill_raised = $fetch_cmcbill_raised->sm_amts;
                                  //echo $bill_raised;
                                   }else{
                                  $cmcbill_raised = 0;
                                  //echo $bill_raised;
                                   }
                                  //echo $total_bill_raised;
                              ?>
                            <a href="cmc_unexe_details.php?prj_id=<?php echo $getval->project_id;?>&sub_prj_id=<?php echo $getval->subprj_id;?>&total_billraised=<?php echo number_format($cmcbill_raised,2);?>"><?php echo number_format($cmcbill_raised,2);?></a>
                           </td>
                            <td>  
                               <?php
                              if(isset($total_cost) || isset($cmcbill_raised)){
                              $cmcbill_pending = $total_cost - $cmcbill_raised;
                              echo number_format($cmcbill_pending,2);
                              }
                              ?> 
                            </td>
                            <td>
                               <?php  
                               $sql_total_coll = mysqli_query($con,"SELECT SUM(z.`coll_amount`) AS sum_collmt,z.`coll_date` FROM coll_cmc_billprint x,cmc_coll_collection z WHERE x.`project_id`='$getval->project_id' AND x.`sp_id`='$getval->subprj_id' AND x.`id` = z.`bill_id` AND x.`first_approve_status` = '1' AND x.`second_approve_status` = '1'");
                                 
                                  //AND x.`orgn`='$org_id' AND z.`coll_date` BETWEEN '$frmdate' AND '$todate'
                                  $fetch_total_coll = mysqli_fetch_object($sql_total_coll);
                                  $totalcoll_amt =   $fetch_total_coll->sum_collmt;
                                  $totalcollected = $totalcoll_amt;
                                  if($totalcollected!='')
                                  {
                                     $totalcollected = $totalcoll_amt;
                                  }else{
                                    $totalcollected=0;
                                  }
                                   //$total = $coll_amt + $noncllt_amt + $collt_amt;
                                  //echo $total;
                                 ?>
                                 <a href="cmc_unexe_details.php?prj_id=<?php echo $getval->project_id?>&sub_prj_id=<?php echo $getval->subprj_id;?>&coll_ttl=<?php echo $totalcollected;?>"><?php  echo number_format($totalcollected,2); ?></a> 
                            </td>
                            <td>
                                 <?php
                              echo $cmccoll_pending = $cmcbill_raised - $totalcollected;
                              //echo round($coll_pending,2);
                              ?>
                            </td>
                             <?php 
                                 $total_cmc_pending = $total_cmc_pending+$cmcbill_pending;
                                 $total_cmc_coll_pending = $total_cmc_coll_pending+$cmccoll_pending;
                             ?>
                         </tr>
                        <?php
                           }
                         if(mysqli_num_rows($sql_cmc1) >0){

                          $total_cmc_pending1=0;
                          $total_cmc_coll_pending1=0;
                      
                          while($getval_main = mysqli_fetch_object($sql_cmc1))
                            {
                           ?>
                          <tr>
                            <td><?php echo $getval_main->pname;?><?php  $getval_main->project_id;?></td>
                            <td><?php echo $getval_main->spname;?><?php $getval_main->subproject_id;?></td>
                            <td><?php //echo  number_format($getval_main->unit_value,2);
                             $cmc_results = mysqli_query($con,"SELECT sum(qty) as cmc_qty FROM main_prj_add WHERE project_id='$getval_main->project_id' AND subprj_id='$getval_main->subproject_id'");
                             $get_fetch_qty = mysqli_fetch_object($cmc_results);

                            if(isset($get_fetch_qty->cmc_qty))
                             {

                            $allquty = $get_fetch_qty->cmc_qty;

                             }else{

                              $allquty=0;  
                             }
                            echo $total_cmc_cost=$getval_main->unit_value*$allquty;
                            ?>
                               
                           </td>
                             <td>
                             <?php
                                 $sql_cmcbill_raised1 = mysqli_query($con,"SELECT SUM(y.amount) AS tot_amts,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval_main->project_id' AND x.sp_id='$getval_main->subproject_id' AND x.unique_id=y.unique_id AND first_approve_status = '1' AND second_approve_status = '1'");
                                //echo "SELECT SUM(y.amount) AS sm_amt,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval->project_id' AND x.sp_id='$getval->subprj_id' AND x.unique_id=y.unique_id AND first_approve_status = '1' AND second_approve_status = '1'";exit;
                                $fetch_cmcbill_raised1 = mysqli_fetch_object($sql_cmcbill_raised1);
                                
                                if(isset($fetch_cmcbill_raised1->tot_amts)){
                                  $cmcbill_raised1 = $fetch_cmcbill_raised1->tot_amts;
                                  //echo $bill_raised;
                                   }else{
                                  $cmcbill_raised1= 0;
                                  //echo $bill_raised;
                                   }
                                  //echo $total_bill_raised;
                              ?>
                            <a href="cmc_unexe_details.php?prj_id=<?php echo $getval_main->project_id;?>&sub_prj_id=<?php echo $getval_main->subproject_id;?>&total_billraised=<?php echo number_format($cmcbill_raised1,2);?>"><?php echo number_format($cmcbill_raised1,2);?></a>
                           </td>
                            <td>  
                               <?php
                              if(isset($total_cmc_cost) || isset($cmcbill_raised1)){
                              $cmcbill_pending1 = $total_cmc_cost - $cmcbill_raised1;
                              echo number_format($cmcbill_pending1,2);
                              }
                              ?> 
                            </td>
                            <td>
                                <?php  
                               $sql_total_colls = mysqli_query($con,"SELECT SUM(z.`coll_amount`) AS sum_collmts,z.`coll_date` FROM coll_cmc_billprint x,cmc_coll_collection z WHERE x.`project_id`='$getval_main->project_id' AND x.`sp_id`='$getval_main->subproject_id' AND x.`id` = z.`bill_id` AND x.`first_approve_status` = '1' AND x.`second_approve_status` = '1'");
                                 
                                  //AND x.`orgn`='$org_id' AND z.`coll_date` BETWEEN '$frmdate' AND '$todate'
                                  $fetch_total_colls = mysqli_fetch_object($sql_total_colls);
                                  $totalcoll_amts =   $fetch_total_colls->sum_collmts;
                                  
                                  $totalcollect= $totalcoll_amts;
                                  if($totalcollect!='')
                                  {
                                     $totalcollect = $totalcoll_amts;
                                  }else{
                                    $totalcollect=0;
                                  }
                                   //$total = $coll_amt + $noncllt_amt + $collt_amt;
                                   //echo $total;
                                 ?>
                                <a href="cmc_unexe_details.php?prj_id=<?php echo $getval_main->project_id?>&sub_prj_id=<?php echo $getval_main->subproject_id;?>&coll_ttl=<?php echo $totalcollect;?>"><?php  echo number_format($totalcollect,2); ?></a> 
                            </td>
                            <td>
                            <?php
                              echo $cmccoll_pendings = $cmcbill_raised1 - $totalcollect;
                               //echo round($coll_pending,2);
                              ?></td>
                              <?php 
                                 $total_cmc_pending1 = $total_cmc_pending1+$cmcbill_pending1;
                                 $total_cmc_coll_pending1 = $total_cmc_coll_pending1+$totalcollect;
                             ?>
                         </tr>
                        <?php
                         }
                         }
                         ?>
                         <?php
                         $total_pending = $total_cmc_pending+$total_cmc_pending1;
                         $total_coll_pending = $total_cmc_coll_pending+ $total_cmc_coll_pending1; 
                        ?>
                     </tbody>
                        <p><b style="right:100px;padding-left:30%;"> BILL PENDING: <?php echo number_format($total_pending,2);?></b><br>
                            <b style="right:100px;padding-left:30%;">COLLECTION PENDING: <?php echo  number_format($total_coll_pending,2);?></b>

                      <span style="float:right; padding-right:10px;margin-bottom:5px;">
                       <form method="POST" class="form-inline" action="cmc_dwnld_unexe_oreder.php">
                       <input type="submit" name="smtdown_treport" value="Download" class="btn btn-primary btn-xs">
                       </form>
                       </span></p>

                    </table>
                   
                    </div>
                     
                  </div>
              
         <!-- //Body Ends Here -->
       
         </div>

         </div>   
         </div>
             </div>   
                </div>
                <!-- /.row -->
            </div>
            </div> <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
       
        <!-- /#wrapper -->
  <script>
        $(document).ready(function(){

            var tab =  '<?php echo "." .$_GET['tab'];?>';
            var tabname = '<?php echo $_GET['tab'];?>'; //for 
            if(tabname == 'item2'){
               $('li.active').removeClass('active'); 
               $(tab).addClass('active');
               $('#project').removeClass('active');
               $('#cmc').addClass('active in');
           }       
         
       });
       </script>
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
