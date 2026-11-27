<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');?>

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
    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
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
         
            $('.table').DataTable(); 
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
                    <h4 class="page-header" style="text-align: center;">UNEXECUTED ORDER</h4>
                    <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page.</span>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="home-content-top">
                 
                        <div class="panel tabbed-panel panel-info">
                            <div class="panel-heading clearfix">                                
                                <div class=" pull-left">
                                    <ul class="nav nav-tabs">
                                        <li class="active">
                                            <a href="#project" data-toggle="tab" aria-expanded="false">PROJECT</a>
                                        </li>
                                        <li class="">
                                            <a href="#cmc" data-toggle="tab" aria-expanded="true">CMC</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="tab-content">

                                    <div class="tab-pane fade active in" id="project">

                                        <div class="col-md-12 table-responsive">
                                            <table class="table table-bodered"  id="tblid">
                                                <thead> 
                                                    <tr>  
                                                        <th>Sl.no</th>
                                                        <th>PROJECT</th>
                                                        <th>SUB PROJECT</th>
                                                        <th>PROJECT VALUE</th>
                                                        <th>PI VALUE</th>
                                                        <th>PI PENDING</th>
                                                        <th>EI VALUE</th>
                                                        <th>EI PENDING</th>
                                                        <th>COLLECTION</th>
                                                        <th>COLLECTION PENDING</th>
                                                    </tr> 
                                                </thead> 
                                                <tbody>
                                                <?php
                                                    $prj=1; 
                                                    $sql_proj_val = mysqli_query($con,"SELECT prj_val.*, proj.pname, sub_proj.spname FROM prj_valuation AS prj_val 
                                                        LEFT JOIN prj_project AS proj ON prj_val.project_id = proj.id 
                                                        LEFT JOIN prj_subproject AS sub_proj ON prj_val.subprj_id = sub_proj.id 
                                                        WHERE proj.id!='' AND sub_proj.id!=''
                                                        ORDER BY prj_val.id ASC"); 
                                                    while ( $fetch_proj_val = mysqli_fetch_object($sql_proj_val) ) 
                                                    {
                                                        $project_id = $fetch_proj_val->project_id;
                                                        $subproj_id = $fetch_proj_val->subprj_id;
                                                        $proj_val = $fetch_proj_val->db_vlu;

                                                        $PI_WS_rsd = mysqli_query($con,"SELECT SUM(amt_det.amount) AS WS_PI_amts
                                                                FROM prj_billprint AS pbr
                                                                LEFT JOIN prj_amt_details AS amt_det ON pbr.unique_id=amt_det.unique_id
                                                                WHERE pbr.approve_status='7' AND pbr.inv_no!='' AND pbr.project_id='".$project_id."' AND pbr.sp_id='".$subproj_id."' ");
                                                        $fetch_PI_WS_rsd = mysqli_fetch_object($PI_WS_rsd);

                                                        $PI_trl_rsd = mysqli_query($con,"SELECT SUM(trl_amt_det.amount) AS trl_PI_amts
                                                                FROM prj_billprint AS pbr
                                                                LEFT JOIN prj_amt_trial_details AS trl_amt_det ON pbr.unique_id=trl_amt_det.unique_id
                                                                WHERE pbr.approve_status='7' AND pbr.inv_no!='' AND pbr.project_id='".$project_id."' AND pbr.sp_id='".$subproj_id."' ");
                                                        $fetch_PI_trl_rsd = mysqli_fetch_object($PI_trl_rsd);

                                                        $direct_EI_sql = mysqli_query($con,"SELECT tot_EI_amnt 
                                                                FROM prj_billprint_ei AS pbr_ei
                                                                LEFT JOIN prj_billprint_ei_dtl AS pbr_ei_dtl ON pbr_ei.EI_inv_no=pbr_ei_dtl.EI_inv_no
                                                                WHERE pbr_ei.approve_status='7' AND pbr_ei_dtl.PI_inv_no='' AND pbr_ei.project_id='".$project_id."' AND pbr_ei.sp_id='".$subproj_id."' ");
                                                        $fetch_direct_EI = mysqli_fetch_object($direct_EI_sql);

                                                        $direct_EI = ($direct_EI_sql->num_rows>0) ? $fetch_direct_EI->tot_EI_amnt : 0 ;

                                                        $convrt_EI_rsd = mysqli_query($con,"SELECT tot_EI_amnt 
                                                                FROM prj_billprint_ei AS pbr_ei
                                                                LEFT JOIN prj_billprint_ei_dtl AS pbr_ei_dtl ON pbr_ei.EI_inv_no=pbr_ei_dtl.EI_inv_no
                                                                WHERE pbr_ei.approve_status='7' AND pbr_ei_dtl.PI_inv_no!='' AND pbr_ei.project_id='".$project_id."' AND pbr_ei.sp_id='".$subproj_id."' ");
                                                        $fetch_convrt_EI = mysqli_fetch_object($convrt_EI_rsd);
                                                        $cnvrt_EI = ($convrt_EI_rsd->num_rows>0) ? $fetch_convrt_EI->tot_EI_amnt : 0 ;

                                                        $total_EI_val = $cnvrt_EI + $direct_EI;

                                                        if ($total_EI_val==0) 
                                                        {
                                                            $tot_PI_rsd = $fetch_PI_WS_rsd->WS_PI_amts + $fetch_PI_trl_rsd->trl_PI_amts + $direct_EI;                                                         
                                                        }
                                                        else
                                                        {
                                                            $tot_PI_rsd = $total_EI_val;
                                                        }

                                                        $PI_pendng = $proj_val - $tot_PI_rsd;
                                                        $EI_pendng = $tot_PI_rsd - $total_EI_val;

                                                        $tot_collection_sql = mysqli_query($con,"SELECT SUM(coll.coll_amount) AS collec_amt FROM coll_collection AS coll
                                                            LEFT JOIN prj_billprint_ei AS pbr_ei ON coll.EI_invoice_no=pbr_ei.EI_inv_no
                                                            WHERE coll.collection_approve IN ('0','1','3','5') AND pbr_ei.project_id='".$project_id."' AND pbr_ei.sp_id='".$subproj_id."' ");
                                                        $fetch_total_coll = mysqli_fetch_object($tot_collection_sql); 

                                                        $total_collection = ($fetch_total_coll->collec_amt=='') ? $fetch_total_coll->collec_amt : 0 ;
                                                        $coll_pending = $total_EI_val-$total_collection;
                                                        ?>
                                                        <tr>
                                                            <td><?= $prj++ ?></td>
                                                            <td><?= $fetch_proj_val->pname;?></td>
                                                            <td><?= $fetch_proj_val->spname;?></td>
                                                            <td><?= $proj_val; ?></td>
                                                            <td>
                                                                <a href="proj_unexe_details.php?prj_id=<?= $project_id ?>&sub_prj_id=<?=$subproj_id ?>&type=PI"><?= number_format($tot_PI_rsd,2); ?></a>
                                                            </td>
                                                            <td><?= number_format($PI_pendng,2); ?></td>
                                                            <td><?= number_format($total_EI_val,2); ?></td>
                                                            <td><?= number_format($EI_pendng,2); ?></td>
                                                            <td><?= number_format($total_collection,2); ?></td>
                                                            <td><?= number_format($coll_pending,2); ?></td>
                                                        </tr>
                                                        <?php
                                                    }
                                                ?> 
                                                </tbody>
                                            </table>
                                        </div>
                                        
                                    </div>

                                    <div class="tab-pane fade" id="cmc">
                                        <div class="col-lg-12 table-responsive">
                                            
                                            <table class="table table-bodered"  id="tbld">
                                                <thead> 
                                                  <tr>  
                                                    <th>Sl.no</th>
                                                    <th>PROJECT</th>
                                                    <th>SUB PROJECT</th>
                                                    <th>SUBPROJECT VALUE</th>
                                                    <th>PI VALUE</th>
                                                    <th>PI PENDING</th>
                                                    <th>EI VALUE</th>
                                                    <th>EI PENDING</th>
                                                    <th>COLLECTION</th>
                                                    <th>COLLECTION PENDING</th>
                                                  </tr> 
                                                </thead> 
                                                <tbody>
                                                    <?php
                                                    $a=1;
                                                    $total_cmc_pending=0;
                                                    $total_cmc_coll_pending=0;
                                                    $sql_cmc = mysqli_query($con,"SELECT x.*,p.pname,s.spname FROM  prj_project p,prj_subproject s,prj_valuation x WHERE x.maintenance='Yes' AND x.project_id=p.id AND x.subprj_id=s.id");

                                                    $sql_cmc1 = mysqli_query($con,"SELECT x.*,p.pname,s.spname FROM  prj_project p,prj_subproject s,main_valuation_add x WHERE  x.project_id=p.id AND x.subproject_id=s.id");

                                                    while($getval = mysqli_fetch_object($sql_cmc))
                                                    {
                                                    ?>
                                                      <tr>
                                                        <td><?php echo $a++;?></td>
                                                        <td><?php echo $getval->pname;?><?php  $getval->project_id;?></td>
                                                        <td><?php echo $getval->spname;?><?php  $getval->subprj_id;?></td>
                                                        <td>
                                                        <?php 
                                                        //echo "SELECT x.*,y.sp_name FROM prj_order x,prj_order_details y WHERE x.unique_id =y.unique_id AND x.project_name ='$getval->project_id' AND y.sp_name='$getval->subprj_id'";
                                                        $results = mysqli_query($con,"SELECT x.*,y.sp_name FROM prj_order x,prj_order_details y WHERE x.unique_id =y.unique_id AND x.project_name ='$getval->project_id' AND y.sp_name='$getval->subprj_id'");
                                                        $fetch_data = mysqli_fetch_object($results);

                                                        if(isset($fetch_data->unique_id))
                                                        {
                                                        //echo "SELECT SUM(qty) AS cqty FROM  prj_order_add WHERE unique_id='$fetch_data->unique_id'";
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
                                                        $main_time=$getval->main_time;
                                                        $main_mode=$getval->select_main_mode;
                                                        if($main_mode=="Monthly"){
                                                          $unit_time=$main_time*12;
                                                        }elseif($main_mode=="Quarterly"){
                                                          $unit_time=$main_time*4;
                                                        }
                                                        elseif($main_mode=="Half Yearly"){
                                                          $unit_time=$main_time*2;
                                                        }
                                                        elseif($main_mode=="Yearly"){
                                                          $unit_time=$main_time;
                                                        } 
                                                        $total_cost = ($totalcmc_qty*$sub_val)*$unit_time;
                                                        echo number_format($total_cost,2);
                                                        ?>
                                                        </td>


                                                        <td>
                                                        <?php
                                                        $sql_cmcbill_raised = mysqli_query($con,"SELECT SUM(y.amount) AS sm_amts,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval->project_id' AND x.sp_id='$getval->subprj_id' AND x.unique_id=y.unique_id AND x.approve_status='7'");
                                                        //echo "SELECT SUM(y.amount) AS sm_amt,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval->project_id' AND x.sp_id='$getval->subprj_id' AND x.unique_id=y.unique_id AND first_approve_status = '1' AND second_approve_status = '1'";exit;
                                                        $fetch_cmcbill_raised = mysqli_fetch_object($sql_cmcbill_raised);

                                                        $sql_cmcbill_raised_dpi = mysqli_query($con,"SELECT SUM(y.amount) AS dpi_sm_amts,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval->project_id' AND x.sp_id='$getval->subprj_id' AND x.unique_id=y.unique_id AND x.approve_status='7' AND x.bill_type='PI'");
                                                        //echo "SELECT SUM(y.amount) AS pi_sm_amts,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval->project_id' AND x.sp_id='$getval->subprj_id' AND x.unique_id=y.unique_id AND x.approve_status='7' AND x.bill_type='PI'";
                                                        $fetch_cmcbill_raised_dpi = mysqli_fetch_object($sql_cmcbill_raised_dpi);

                                                        $sql_cmcbill_raised_ei = mysqli_query($con,"SELECT SUM(y.amount) AS ei_sm_amts,x.id FROM coll_cmc_billprint_ei x,coll_cmc_amt_details_ei y WHERE x.project_id='$getval->project_id' AND x.sp_id='$getval->subprj_id' AND x.unique_id=y.unique_id AND x.approve_status='7'");
                                                        //echo "SELECT SUM(y.amount) AS sm_amt,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval->project_id' AND x.sp_id='$getval->subprj_id' AND x.unique_id=y.unique_id AND first_approve_status = '1' AND second_approve_status = '1'";exit;
                                                        $fetch_cmcbill_raised_ei = mysqli_fetch_object($sql_cmcbill_raised_ei);

                                                        $sql_cmcbill_raised_dei = mysqli_query($con,"SELECT SUM(y.amount) AS dei_sm_amts,x.id FROM coll_cmc_billprint_ei x,coll_cmc_amt_details_ei y WHERE x.project_id='$getval->project_id' AND x.sp_id='$getval->subprj_id' AND x.unique_id=y.unique_id AND x.PI_inv_no!='' AND x.approve_status='7'");
                                                        //echo "SELECT SUM(y.amount) AS sm_amt,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval->project_id' AND x.sp_id='$getval->subprj_id' AND x.unique_id=y.unique_id AND first_approve_status = '1' AND second_approve_status = '1'";exit;
                                                        $fetch_cmcbill_raised_dei = mysqli_fetch_object($sql_cmcbill_raised_dei);

                                                        

                                                        if(isset($fetch_cmcbill_raised->sm_amts)){
                                                        $cmcbill_raised = $fetch_cmcbill_raised->sm_amts;
                                                        //echo $bill_raised;
                                                        }else{
                                                        $cmcbill_raised = 0;
                                                        //echo $bill_raised;
                                                        }
                                                        //echo $total_bill_raised;

                                                        if(isset($fetch_cmcbill_raised_ei->ei_sm_amts)){
                                                          $ei_bill_raised = $fetch_cmcbill_raised_ei->ei_sm_amts;
                                                        }else{
                                                          $ei_bill_raised = 0;
                                                        }

                                                        if(isset($fetch_cmcbill_raised_dpi->dpi_sm_amts)){
                                                          $dpi_bill_raised = $fetch_cmcbill_raised_dpi->dpi_sm_amts;
                                                        }else{
                                                          $dpi_bill_raised = 0;
                                                        }

                                                        if(isset($fetch_cmcbill_raised_dei->dei_sm_amts)){
                                                          $dei_bill_raised = $fetch_cmcbill_raised_dei->dei_sm_amts;
                                                        }else{
                                                          $dei_bill_raised = 0;
                                                        }
                                                        ?>
                                                        <a href="cmc_unexe_details.php?prj_id=<?php echo $getval->project_id;?>&sub_prj_id=<?php echo $getval->subprj_id;?>&total_billraised=<?php echo number_format($cmcbill_raised,2);?>&type=PI"><?php echo number_format($cmcbill_raised,2);?></a>
                                                        </td>
                                                        <td>  
                                                        <?php
                                                        if(isset($total_cost) || isset($cmcbill_raised)){
                                                        $cmcbill_pending = $total_cost - $cmcbill_raised;
                                                        echo number_format($cmcbill_pending,2);
                                                        }
                                                        ?> 
                                                        </td>
                                                        <td><a href="cmc_unexe_details.php?prj_id=<?php echo $getval->project_id;?>&sub_prj_id=<?php echo $getval->subprj_id;?>&total_billraised=<?php echo number_format($ei_bill_raised,2);?>&type=EI"><?php echo number_format($ei_bill_raised,2);?></td>
                                                        <td>  
                                                        <?php
                                                        if(isset($dpi_bill_raised) || isset($dei_bill_raised)){
                                                        $ei_cmcbill_pending = $dpi_bill_raised - $dei_bill_raised;
                                                        echo number_format($ei_cmcbill_pending,2);
                                                        }
                                                        ?> 
                                                        </td>
                                                        <td>
                                                        <?php
                                                        $totalcoll_amt=0; 
                                                        $sql_ei = mysqli_query($con,"SELECT x.* FROM coll_cmc_billprint_ei x WHERE x.`project_id`='$getval->project_id' AND x.`sp_id`='$getval->subprj_id' AND x.`approve_status` = '7' AND EI_inv_no!='' AND collection_approve in ('0','1','3','5') group by x.EI_inv_no");
                                                        if(mysqli_num_rows($sql_ei)){
                                                          
                                                          while($fetch_ei = mysqli_fetch_object($sql_ei)){
                                                          $sql_total_coll = mysqli_query($con,"SELECT SUM(z.`coll_amount`) AS sum_collmt,z.`coll_date` FROM coll_collection z WHERE z.`EI_invoice_no` = '".$fetch_ei->EI_inv_no."' AND collection_approve in ('0','1','3','5')");
                                                          $fetch_total_coll = mysqli_fetch_object($sql_total_coll);
                                                          $totalcoll_amt = $totalcoll_amt + $fetch_total_coll->sum_collmt;
                                                          }

                                                        }

                                                        

                                                        //AND x.`orgn`='$org_id' AND z.`coll_date` BETWEEN '$frmdate' AND '$todate'
                                                        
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
                                                        $cmccoll_pending = $cmcbill_raised - $totalcollected;
                                                        //echo round($coll_pending,2);
                                                        echo number_format($cmccoll_pending,2);
                                                        ?>
                                                        </td>
                                                        <?php 
                                                        $total_cmc_pending = $total_cmc_pending+$cmcbill_pending;
                                                        $total_cmc_coll_pending = $total_cmc_coll_pending+$cmccoll_pending;
                                                        ?>
                                                      </tr>
                                                      <?php
                                                      }
                                                      if(mysqli_num_rows($sql_cmc1)>0){

                                                      $total_cmc_pending1=0;
                                                      $total_cmc_coll_pending1=0;

                                                      while($getval_main = mysqli_fetch_object($sql_cmc1))
                                                      {
                                                      ?>
                                                      <tr>
                                                        <td><?php echo $a++;?></td>
                                                        <td><?php echo $getval_main->pname;?><?php  $getval_main->project_id;?></td>
                                                        <td><?php echo $getval_main->spname;?><?php  $getval_main->subproject_id;?></td>
                                                        <td>
                                                        <?php 
                                                        //echo "SELECT x.*,y.sp_name FROM prj_order x,prj_order_details y WHERE x.unique_id =y.unique_id AND x.project_name ='$getval_main->project_id' AND y.sp_name='$getval_main->subproject_id'";
                                                        $results1 = mysqli_query($con,"SELECT x.*,y.sp_name FROM prj_order x,prj_order_details y WHERE x.unique_id =y.unique_id AND x.project_name ='$getval_main->project_id' AND y.sp_name='$getval_main->subproject_id'");
                                                        $fetch_data1 = mysqli_fetch_object($results1);

                                                        if(isset($fetch_data1->unique_id))
                                                        {
                                                        //echo "SELECT SUM(qty) AS cqty FROM  prj_order_add WHERE unique_id='$fetch_data->unique_id'";
                                                        $sqlcmcqty1 = mysqli_query($con,"SELECT SUM(qty) AS cqty FROM  prj_order_add WHERE unique_id='$fetch_data1->unique_id'");
                                                        $fetch_cmcqty1 = mysqli_fetch_object($sqlcmcqty1);
                                                        $totalcmc_qty1 =  $fetch_cmcqty1->cqty; 
                                                        }
                                                        else{
                                                        $totalcmc_qty1=0;
                                                        }
                                                        ?>

                                                        <?php 
                                                        $sub_val1=$getval_main->unit_value;
                                                        $main_time1=$getval_main->cmc_per;
                                                        $main_mode1=$getval_main->mode;
                                                        if($main_mode1=="Monthly"){
                                                          $unit_time1=$main_time1*12;
                                                        }elseif($main_mode1=="Quarterly"){
                                                          $unit_time1=$main_time1*4;
                                                        }
                                                        elseif($main_mode1=="Half Yearly"){
                                                          $unit_time1=$main_time1*2;
                                                        }
                                                        elseif($main_mode1=="Yearly"){
                                                          $unit_time1=$main_time1;
                                                        } 
                                                        $total_cost1 = ($totalcmc_qty1*$sub_val1)*$unit_time1;
                                                        echo number_format($total_cost1,2);
                                                        ?>
                                                        </td>


                                                        <td>
                                                        <?php
                                                        $sql_cmcbill_raised1 = mysqli_query($con,"SELECT SUM(y.amount) AS sm_amts,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval_main->project_id' AND x.sp_id='$getval_main->subproject_id' AND x.unique_id=y.unique_id AND x.approve_status='7'");
                                                        //echo "SELECT SUM(y.amount) AS sm_amt,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval->project_id' AND x.sp_id='$getval->subproject_id' AND x.unique_id=y.unique_id AND first_approve_status = '1' AND second_approve_status = '1'";exit;
                                                        $fetch_cmcbill_raised1 = mysqli_fetch_object($sql_cmcbill_raised1);

                                                        $sql_cmcbill_raised1_pi = mysqli_query($con,"SELECT SUM(y.amount) AS pi_sm_amts,x.id FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.project_id='$getval_main->project_id' AND x.sp_id='$getval_main->subproject_id' AND x.unique_id=y.unique_id AND x.approve_status='7' AND x.bill_type='PI'");
                                                        $fetch_cmcbill_raised1_pi = mysqli_fetch_object($sql_cmcbill_raised1_pi);

                                                        $sql_cmcbill_raised1_ei = mysqli_query($con,"SELECT SUM(y.amount) AS ei_sm_amts,x.id FROM coll_cmc_billprint_ei x,coll_cmc_amt_details_ei y WHERE x.project_id='$getval_main->project_id' AND x.sp_id='$getval_main->subproject_id' AND x.unique_id=y.unique_id AND x.approve_status='7'");
                                                        $fetch_cmcbill_raised1_ei = mysqli_fetch_object($sql_cmcbill_raised1_ei);

                                                        $sql_cmcbill_raised1_dei = mysqli_query($con,"SELECT SUM(y.amount) AS dei_sm_amts,x.id FROM coll_cmc_billprint_ei x,coll_cmc_amt_details_ei y WHERE x.project_id='$getval_main->project_id' AND x.sp_id='$getval_main->subproject_id' AND x.unique_id=y.unique_id AND x.PI_inv_no!='' AND x.approve_status='7'");
                                                        $fetch_cmcbill_raised1_dei = mysqli_fetch_object($sql_cmcbill_raised1_dei);

                                                        if(isset($fetch_cmcbill_raised1->sm_amts)){
                                                        $cmcbill_raised1 = $fetch_cmcbill_raised1->sm_amts;
                                                        //echo $bill_raised;
                                                        }else{
                                                        $cmcbill_raised1 = 0;
                                                        //echo $bill_raised;
                                                        }
                                                        //echo $total_bill_raised;
                                                        if(isset($fetch_cmcbill_raised1_ei->ei_sm_amts)){
                                                          $ei_bill_raised1 = $fetch_cmcbill_raised1_ei->ei_sm_amts;
                                                        }else{
                                                          $ei_bill_raised1 = 0;
                                                        }

                                                        if(isset($fetch_cmcbill_raised1_pi->pi_sm_amts)){
                                                          $pi_bill_raised1 = $fetch_cmcbill_raised1_pi->pi_sm_amts;
                                                        }else{
                                                          $pi_bill_raised1 = 0;
                                                        }

                                                        if(isset($fetch_cmcbill_raised1_dei->dei_sm_amts)){
                                                          $dei_bill_raised1 = $fetch_cmcbill_raised1_dei->dei_sm_amts;
                                                        }else{
                                                          $dei_bill_raised1 = 0;
                                                        }
                                                        ?>
                                                        <a href="cmc_unexe_details.php?prj_id=<?php echo $getval_main->project_id;?>&sub_prj_id=<?php echo $getval_main->subproject_id;?>&total_billraised=<?php echo number_format($cmcbill_raised1,2);?>&type=PI"><?php echo number_format($cmcbill_raised1,2);?></a>
                                                        </td>
                                                        <td>  
                                                        <?php
                                                        if(isset($total_cost1) || isset($cmcbill_raised1)){
                                                        $cmcbill_pending1 = $total_cost1 - $cmcbill_raised1;
                                                        echo number_format($cmcbill_pending1,2);
                                                        }
                                                        ?> 
                                                        </td>
                                                        <td>
                                                          <a href="cmc_unexe_details.php?prj_id=<?php echo $getval->project_id;?>&sub_prj_id=<?php echo $getval->subprj_id;?>&total_billraised=<?php echo number_format($ei_bill_raised1,2);?>&type=EI"><?php echo number_format($ei_bill_raised1,2);?></a>
                                                        </td>
                                                        <td>  
                                                        <?php
                                                        if(isset($pi_bill_raised1) || isset($dei_bill_raised1)){
                                                        $ei_cmcbill_pending1 = $pi_bill_raised1 - $dei_bill_raised1;
                                                        echo number_format($ei_cmcbill_pending1,2);
                                                        }
                                                        ?> 
                                                        </td>
                                                        <td>
                                                        <?php
                                                        $totalcoll_amt1=0; 
                                                        $sql_ei = mysqli_query($con,"SELECT x.* FROM coll_cmc_billprint_ei x WHERE x.`project_id`='$getval_main->project_id' AND x.`sp_id`='$getval_main->subproject_id' AND x.`approve_status` = '7' AND EI_inv_no!='' AND collection_approve in ('0','1','3','5') group by x.EI_inv_no");
                                                        if(mysqli_num_rows($sql_ei)){
                                                          
                                                          while($fetch_ei = mysqli_fetch_object($sql_ei)){
                                                          $sql_total_coll = mysqli_query($con,"SELECT SUM(z.`coll_amount`) AS sum_collmt,z.`coll_date` FROM coll_collection z WHERE z.`EI_invoice_no` = '".$fetch_ei->EI_inv_no."' AND collection_approve in ('0','1','3','5')");
                                                          $fetch_total_coll = mysqli_fetch_object($sql_total_coll);
                                                          $totalcoll_amt1 = $totalcoll_amt1 + $fetch_total_coll->sum_collmt;
                                                          }

                                                        }

                                                        

                                                        //AND x.`orgn`='$org_id' AND z.`coll_date` BETWEEN '$frmdate' AND '$todate'
                                                        
                                                        $totalcollected1 = $totalcoll_amt1;
                                                        if($totalcollected1!='')
                                                        {
                                                        $totalcollected1 = $totalcoll_amt1;
                                                        }else{
                                                        $totalcollected1=0;
                                                        }
                                                        //$total = $coll_amt + $noncllt_amt + $collt_amt;
                                                        //echo $total;
                                                        ?>
                                                        <a href="cmc_unexe_details.php?prj_id=<?php echo $getval_main->project_id?>&sub_prj_id=<?php echo $getval_main->subproject_id;?>&coll_ttl=<?php echo $totalcollected1;?>"><?php  echo number_format($totalcollected1,2); ?></a> 
                                                        </td>
                                                        <td>
                                                        <?php
                                                        $cmccoll_pending1 = $cmcbill_raised1 - $totalcollected1;
                                                        //echo round($coll_pending,2);
                                                        echo number_format($cmccoll_pending1,2);
                                                        ?>
                                                        </td>
                                                        <?php 
                                                        $total_cmc_pending1 = $total_cmc_pending1+$cmcbill_pending1;
                                                        $total_cmc_coll_pending1 = $total_cmc_coll_pending1+$cmccoll_pending1;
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
                                                </p>
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                      <span style="float:right; padding-right:10px;margin-bottom:5px;">
                                                        <a href="cmc_dwnld_unexe_oreder_excel.php?type=1&total_pending_amt=<?php echo  $total_pending;?>&total_coll_pending=<?php echo  $total_coll_pending;?>" class="btn btn-primary btn-xs">Excel</a>
                                                      </span>
                                                      <span style="float:right; padding-right:10px;margin-bottom:5px;">
                                                        <a href="cmc_dwnld_unexe_oreder_pdf.php?type=1&total_pending_amt=<?php echo  $total_pending;?>&total_coll_pending=<?php echo  $total_coll_pending;?>" class="btn btn-warning btn-xs">PDF</a>
                                                      </span>
                                                    </div>
                                                </div>
                                            </table>

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div> 
            </div>
        </div><!-- /#page-wrapper -->

    </div> <!-- /#wrapper -->
    <?php require_once('../footer.php'); ?>

    <script>
    $(document).ready(function(){

        var tab =  '<?php echo "." .$_GET['tab'];?>';
        var tabname = '<?php echo $_GET['tab'];?>'; 
        if(tabname == 'item2')
        {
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
