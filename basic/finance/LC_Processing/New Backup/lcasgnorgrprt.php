<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!-- 
::Page Nomenclature::
# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcasgnorgprt.php <self page name>
# About Page: This page is used for lc assign report addition page.
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-10-11 <page creation date>
# Modification By:  Trupti<who recently modified this page>
# Modification Date:  28/06/2022<page modification date>
# Linked Page(s): lcasgnorgprt.php,lcasgndetails.php   <pages name that link with this page>
# Database Tables: fin_lce, fin_lcr, prj_supplier, prj_organisation, fin_bank, mstr_emp <tables name that link with this page>
-->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LC Assignment : Suryam Group</title>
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
<script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
<![endif]-->
  <!-- jQuery -->
  <script src="../../js/jquery.min.js"></script>
  <!-- Bootstrap Core JavaScript -->
  <script src="../../js/bootstrap.min.js"></script>
  <link rel="shortcut icon" href="../../images/favicon.png" />
  <!-- Data tables-->
 <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
 <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
 <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
 <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
 <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
 <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
 <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
 <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>

  <!-- Custom CSS -->
  <link href="../../css/startmin.css" rel="stylesheet">
  <!--Clock-->
  <script src="../../js/clock.js" type="text/javascript"></script>

  <!--//Clock-->

  <script>
    $(document).ready(function(){
      startclock ();
    })
  </script>
  <script>
    $(document).ready(function(){
    //Pagination numbers
    $('#dlrtbl').DataTable({
        "dom": 'lBfrtip',
      "buttons": [
        {extend: 'copy'},
        {extend: 'csv'},
        {extend: 'excel'},
        {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
        {extend: 'print',
          customize: function(win) {
            $(win.document.body).addClass('white-bg');
            $(win.document.body).css('font-size', '10px');
            $(win.document.body).find('table')
                .addClass('compact')
                .css('font-size', 'inherit');
            }
        }
      ],
      "pagingType": "simple_numbers"
    });
  });
</script>
<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#dolrtbl').DataTable({
      "pagingType": "simple_numbers"
    });
  });
</script>
<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#dollartbl,#myhold,#myreq,#mypend').DataTable({
      "pagingType": "simple_numbers"
    });
  });
</script>
</head>
<body>
 <div id="wrapper">
  <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
   <?php require_once('../../header.php'); // include Header Portion ?>
   <?php require_once('../../menu.php'); // include Menu Portion    ?>
 </nav>
  <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h4 class="page-header alert-success p-3">LC Assignment Statement List</h4>
                     <?php $sessionid=$_SESSION['ERP_SESS_ID']; ?>
                  </div>
                  <!-- /.col-lg-12 -->
               </div>
               <div class ="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="panel panel-default">
                        <div class="panel-heading">
                        </div>
                        <div class="panel-body">
                           <!-- uy -->
                           <div class="panel tabbed-panel panel-primary border-0">
                              <div class="panel-heading clearfix">
                              
                                    <ul class="nav nav-tabs" style="font-weight: bold">
                                       <li class="active"><a href="#tab-primary-1" data-toggle="tab">
                                          <?php
                                             //$result = mysqli_query($con,"SELECT DISTINCT lcnumid,`orgid`, `bnkid` FROM `fin_lcasgn` WHERE aprv_status='2' AND `status`='1'");
                                             /*$result = mysqli_query($con,"SELECT DISTINCT a.`orgid`, a.`bnkid`, b.`limits_type`, c.`organisation`, d.`fin_lclimit_id`, d.`limits`, d.`account_no`, d.`fin_bankacc_id`, d.`sanc_id_name`,d.limit_type, e.id AS loan_sanc_id, e.`sanc_id`, e.`fin_inst_type`, e.`bank_nbfc_id` 
                                                   FROM `fin_lcasgn` a, `fin_lce` b, `prj_organisation` c, `lclimitentry_type` d, `fin_loan_sanction` e, `prj_supplier` f WHERE a.`lcnumid`=b.`id` AND a.`orgid`=c.`id` AND a.`bnkid`=d.`fin_lclimit_id` AND b.`limits_type`=d.`limits` AND d.`sanc_id_name`= e.`sanc_id` AND e.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE firstg_apv='1' AND scndstg_apv='2' GROUP BY sanc_id)  GROUP BY a.`lcnumid` DESC");*/
                                              $result = mysqli_query($con,"SELECT DISTINCT a.`orgid`, a.`bnkid`, b.`limits_type`, c.`organisation`, d.`fin_lclimit_id`, d.`limits`, d.`account_no`, d.`fin_bankacc_id`, d.`sanc_id_name`,d.limit_type, e.id AS loan_sanc_id, e.`sanc_id`, e.`fin_inst_type`, e.`bank_nbfc_id` 
                                                   FROM `fin_lcasgn` a, `fin_lce` b, `prj_organisation` c, `lclimitentry_type` d, `fin_loan_sanction` e, `prj_supplier` f WHERE a.`lcnumid`=b.`id` AND a.`orgid`=c.`id` AND a.`bnkid`=d.`fin_lclimit_id` AND b.`limits_type`=d.`limits` AND d.`sanc_id_name`= e.`sanc_id` AND e.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status='1' GROUP BY sanc_id)  GROUP BY a.`lcnumid`");
                                             $total_results = mysqli_num_rows($result); ?> 
                                          All (<?php echo "$total_results"?>)</a>
                                       </li>
                                    </ul>
                                
                              </div>
                              <div class="panel-body">
                                 <div class="tab-content">
                                    <div class="tab-pane fade in active" id="tab-primary-1">
                                       <div class="table-responsive">
                                          <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                                             <thead>
                                                <tr>
                                                   <th>Sl. No.</th>
                                                   <th>Organisation</th>
                                                   <th>Loan Type</th>
                                                   <th>Bank</th>
                                                   <th>A/C No.</th>
                                                   <th>LIMIT</th>
                                                   <th>PAID</th>
                                                   <th>USED</th>
                                                   <th>Processed</th>
                                                   <th>Balance</th>
                                                   <th>Details</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   //$total_results = mysqli_num_rows($result); // df
                                                   $st=1;
                                                   while($fetch=mysqli_fetch_object($result))
                                                   { //  $id=$fetch->id; 
                                                     if($fetch->fin_inst_type=='NBFC/Others')
                                                     {
                                                       $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`=".$fetch->bank_nbfc_id." AND `status`='1'");
                                                       $gtnbfc = mysqli_fetch_object($nbfcqr);
                                                       $institutename= $gtnbfc->nbfcname;
                                                     }
                                                   
                                                     if($fetch->fin_inst_type=='Bank')
                                                     {
                                                       $bnknameqry=mysqli_query($con,"SELECT * FROM `fin_bankname` WHERE `id`=".$fetch->bank_nbfc_id);
                                                       $getbnkname = mysqli_fetch_object($bnknameqry);
                                                       $institutename= $getbnkname->bankname;
                                                     }
                                                   
                                                     if ($fetch->account_no!='') 
                                                     {
                                                       $account_no=$fetch->account_no;
                                                     }
                                                     else
                                                     {
                                                       $bank_account = mysqli_query($con,"SELECT * FROM `fin_bankaccount` WHERE orgid='".$fetch->orgid."' AND id='".$fetch->fin_bankacc_id."' AND `status`='1' ORDER BY `accnm` ASC");
                                                       $getbnk_acc = mysqli_fetch_object($bank_account);
                                                       $account_name=$getbnk_acc->accnm;
                                                       $account_no=$getbnk_acc->accntnum. "(".$account_name.")";
                                                     }
                                                     ?>
                                                <tr>
                                                   <td><?php echo $st; ?></td>
                                                   <td><?php echo $fetch->organisation; ?></td>
                                                   <td><?php echo $fetch->limits; ?></td>
                                                   <td><?php echo $institutename;// echo $fetch->lcisuedt; ?></td>
                                                   <td><?php echo $account_no; ?></td>
                                                   <td>
                                                      <?php
                                                         if ( $fetch->limit_type=='primary_limit' && $fetch->limits=='LC' ) 
                                                         {
                                                           $lc_limit= mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='".$fetch->loan_sanc_id."' AND `loan_type`='LC' ");
                                                           $res_lc_limit = mysqli_fetch_object($lc_limit);
                                                         
                                                           $limits=$res_lc_limit->loan_limit;
                                                         }
                                                         
                                                         if ( $fetch->limit_type=='sub_limit' ) 
                                                         {
                                                           if ($fetch->limits=='WCDL') 
                                                           {
                                                             $wcdl_limit= mysqli_query($con, "SELECT * FROM `fin_loan_type_wcdl_lc` WHERE `loan_sanc_id`='".$fetch->loan_sanc_id."' ");
                                                             $res_wcdl_limit = mysqli_fetch_object($wcdl_limit);
                                                         
                                                             $limits=$res_wcdl_limit->wcdl_lc_limit;
                                                           }
                                                         
                                                           if ($fetch->limits=='CC') 
                                                           {
                                                             $cc_limit= mysqli_query($con, "SELECT * FROM `fin_loan_type_cc_lc` WHERE `loan_sanc_id`='".$fetch->loan_sanc_id."' ");
                                                             $res_cc_limit = mysqli_fetch_object($cc_limit);
                                                         
                                                             $limits=$res_cc_limit->cc_lc_limit;
                                                           }
                                                         
                                                           if ($fetch->limits=='BG') 
                                                           {
                                                             $bg_limit= mysqli_query($con, "SELECT * FROM `fin_loan_type_bg_lc` WHERE `loan_sanc_id`='".$fetch->loan_sanc_id."' ");
                                                             $res_bg_limit = mysqli_fetch_object($bg_limit);
                                                         
                                                             $limits=$res_bg_limit->bg_lc_limit;
                                                           }
                                                         }
                                                         echo $limits;
                                                         ?>
                                                   </td>
                                                   <td>
                                                      <?php 
                                                       $paid_query = mysqli_query($con, "SELECT SUM(x.invcamnt) AS total_paid FROM fin_lce AS z INNER JOIN fin_lcasgn AS y ON z.id = y.lcnumid INNER JOIN fin_lcasgn_dtls AS x ON y.id = x.lcasgnid WHERE z.`issuebank`='".$fetch->bnkid."' AND z.`limits_type`='".$fetch->limits."' AND y.aprv_status = '2' AND x.aprv_status = '2' AND x.paid_status = '1' AND z.aprv_status = '2'");
                                                       $paid_query_amnt = mysqli_fetch_object($paid_query);
                                                       $total_paid = $paid_query_amnt-> total_paid;
                                                       echo number_format($total_paid ,2);
                                                      ?>
                                                   </td>
                                                   <td>
                                                      <?php
                                                         $usedshow=0;
                                                         /*$rsltusd = mysqli_query($con,"SELECT sum(x.invcamnt) AS suminvcamnt FROM `fin_lcasgn_stmt` AS x, `fin_lcasgn` AS y  WHERE  x.`refid`=y.`id` AND y.orgid=".$fetch->orgid." AND y.bnkid=".$fetch->bnkid." AND typ='invc' ");
                                                         $fthusd=mysqli_fetch_object($rsltusd);
                                                         $used=$fthusd->suminvcamnt;
                                                         if($used!=''){
                                                           $usedshow=$used;
                                                         }
                                                         
                                                         $paidshow=0;
                                                         $rsltpaid = mysqli_query($con,"SELECT sum(x.invcamnt) AS paidsum FROM `fin_lcasgn_stmt` AS x, `fin_lcasgn` AS y WHERE x.`refid`=y.`id` AND y.orgid=".$fetch->orgid." AND y.bnkid=".$fetch->bnkid." AND typ!='invc' ");
                                                         $fthpaid=mysqli_fetch_object($rsltpaid);
                                                         $paid=$fthpaid->paidsum;
                                                         if($paid!=''){
                                                           $paidshow=$paid;
                                                         }
                                                         
                                                         $amount=0;
                                                         $resultamount = mysqli_query($con,"SELECT DISTINCT J.`lcnumid`, K.`lcnum`, K.`amnt`  FROM `fin_lcasgn_stmt` AS J, `fin_lce` AS K WHERE K.`issuebank`=".$fetch->bnkid." and K.`orgid`=".$fetch->orgid." AND J.`lcnumid`=K.`id` AND K.`aprv_status`='1' ORDER BY `invcdt` DESC");
                                                         
                                                             $st=1;
                                                             if($resultamount->num_rows>0)
                                                             {
                                                               $ttllimitused=0;
                                                               while($fetchamount=mysqli_fetch_object($resultamount))
                                                               {
                                                                 $amnt=$fetchamount->amnt;
                                                                 $amount=$amount+$amnt;
                                                               }
                                                             }
                                                         
                                                             $lcbal=$amount-$used;
                                                             if($usedshow==$paidshow)
                                                             {
                                                               $limitused=$amount-$paidshow-$lcbal;
                                                             }else{
                                                               $limitused=$amount-$paidshow;
                                                             }
                                                             echo number_format($limitused,2);*/ 
                                                         
                                                             /*Get the LC Used Limit
                                                             ---------------------*/
                                                             $fin_lce = mysqli_query($con, "SELECT SUM(`amnt`) AS tot_limit_used FROM `fin_lce` WHERE `issuebank`='".$fetch->bnkid."' AND `limits_type`='".$fetch->limits."' AND status='1' AND aprv_status IN ('2') ");
                                                             $res_fin_lce = mysqli_fetch_object($fin_lce);
                                                         
                                                             if ($fetch->limits=='WCDL' || $fetch->limits=='CC' || $fetch->limits=='LC' || $fetch->limits=='BG') 
                                                             {
                                                         
                                                               if ( $fin_lce->num_rows > 0 ) 
                                                               {
                                                                 $tot_LC_limit_used=$res_fin_lce->tot_limit_used;
                                                               }
                                                               else
                                                               {
                                                                 $tot_LC_limit_used=0;
                                                               }
                                                             }
                                                         
                                                             echo number_format($tot_LC_limit_used ,2);
                                                             ?>
                                                   </td>
                                                   <td>
                                                        <?php
                                                        /*get processed limit ("LC Entry")
                                                                ==================================*/
                                                        $processed_limit = mysqli_query($con, "SELECT SUM(amnt) AS Processed_amnt FROM `fin_lce` WHERE `issuebank`='".$fetch->bnkid."' AND `limits_type`='".$fetch->limits."' AND status='1' AND aprv_status IN ('0','1','3','4') "); //0=raised, 1=1st approve, 3 and 4=recheck
                                                        $res_process_amnt = mysqli_fetch_object($processed_limit);
                                                        if ($res_process_amnt->Processed_amnt != '') {
                                                          $Processed_amnt = $res_process_amnt->Processed_amnt;
                                                        } else {
                                                          $Processed_amnt = 0;
                                                        }
                        
                                                        echo number_format($Processed_amnt, 2);
                                                        ?>
                                                   </td>
                                                   <td>
                                                      <?php  
                                                         if(isset($_GET['bnkid'])){
                                                           $bnkid=$_GET['bnkid'];
                                                         }  //accnum
                                                         // $balnc=$limits-$limitused;
                                                         $balnc=$limits-($tot_LC_limit_used+$Processed_amnt);
                                                         echo number_format($balnc + $total_paid,2);
                                                         
                                                         ?>
                                                   </td>
                                                   <th>
                                                      <a href="lcasgnoverview.php?bnkid=<?php echo $fetch->bnkid; ?>&orgid=<?php echo $fetch->orgid; ?>&loan_type=<?php echo $fetch->limits; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>CLICK</b></a> 
                                                   </th>
                                                </tr>
                                                <?php 
                                                   $st++;
                                                   }  // Error Message For Record Not Found. 
                                                   ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <!-- uy -->
                           <!-- /.table-responsive -->
                        </div>
                        <!-- panel body ends-->
                     </div>
                  </div>
               </div>
               <!-- /row ends here -->
            </section>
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