<?php 
  require_once('../../auth.php');
  require_once('../../config.php');
  //require_once('calculation.php');
  include "dbFunctions.php";
  $db = new Dbfunctions($con);
?>
<?php error_reporting(E_ERROR | E_PARSE);?>
<!-- 
::Page Nomenclature::

# Module Name: Resco Module <Module name for which is it used>
# Page Name: unit_bill_listdownload.php <self page name>
# About Page: This page is used for to fetch the data from bill(its a view page of resco bill).
        
# Creation By: puja verma <who created the page>
# Creation Date: 2023-02-07 <page creation date>
# Linked Page(s):  unt_billist_dtls.php<pages name that link with this page>
# Database Tables:
---->
  <?php 
    $p_id = $_GET['p_id'];
    $sub_id = $_GET['sub_id'];
    $unt_id = $_GET['unt_id']; 
    $bill_dt = $_GET['bill_dt'];
    $id = $_GET['id'];

  ?>

<html>
  <head>
    <title>Resco Billing Report</title>
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="../../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="../../css/timeline.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">
    <!-- Morris Charts CSS -->
    <link href="../../css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- jQuery -->
    <!-- <script src="../js/jquery.min.js"></script> -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>
    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <!-- // -->

    <link rel="shortcut icon" href="../../images/favicon.png" />
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <style type="text/css" media="print">
      @media print
      {

        .fw-bolder {
        font-weight: bolder!important;
        }
        .noprint {
        visibility: hidden;
        }
        .fs-5 {
        font-size: 1.50rem!important;
        }
        .fs-4 {
        font-size: 1.5rem!important;
        }
        .p-0{
        padding: 0 !important;
        }
        .mt-1 {
        margin-top: 4px!important;
        }
        .mt-2 {
        margin-top: 18px!important;
        }
        .pt-1 {
        padding-top: 4px!important;
        }
        .pt-2 {
        padding-top: 24px!important;
        }
        .py-1 {
        padding-top: 2px!important;
        padding-bottom: 2px!important;
        }
        .border-0 {
        border: 0!important;
        }
        .border-bottom {
        border-bottom: 1px solid #dee2e6!important;
        }
        .border-bottom-0 {
        border-bottom: 0!important;
        }
        .border-bottom-solidb {
        border-bottom: 1px solid; #747474!important;
        }
        .border-bottom-dashed {
        border-bottom: 1px dashed #747474!important;
        }

        .border-solidb {
        border-bottom: 1px solid #a3a3a3!important;
        }
        .border-dashedrs {
        border-right: 1px solid #ddd!important;
        }
        .border-dashedb {
        border-bottom: 1px dashed #747474!important;
        }
        .border-dashedt {
        border-top: 1px dashed #747474!important;
        }
        .border-solidl {
        border-left: 1px solid #747474!important;
        }
        .border-solidr {
        border-right: 1px solid #747474!important;
        }
        .border-dashedr {
        border-right: 1px dashed #747474!important;
        }

        .mt-3 {
        margin-top: 22px !important;
        }
        .bg-dark{
        background-color: #e1e0e0 !important;
        }
      }
    </style>
  </head>
  <body>
      
    <div class="container">
      <?php
        $get_bilinvc_dtls=$db->getRecordsfromDatabase("*","resco_bill_unitvalu_invice","id=$id","","");
        $ftch_bilinvc=$get_bilinvc_dtls->fetch_object();
        $inveno=$ftch_bilinvc->bil_invicnumbr;
        $invice_dat=date('d-m-Y', strtotime($ftch_bilinvc->bill_dat)); 
        $apval_status=$ftch_bilinvc->apval_status;
        $due_date= date('d-m-Y', strtotime($ftch_bilinvc->bill_dat. ' + 10 days'));

        //project
        $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$p_id."'"); 
        $f_prj_name = mysqli_fetch_object($prj_name);
        $ptype_org = $f_prj_name->ptype_org;
        
        //orgnization
        $get_org = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status='1' AND id='$ptype_org' "); 
        $ftchorg = mysqli_fetch_object($get_org);
        $org_id = $ftchorg->id;
        $orgname = ( $ftchorg->organisation !='' ) ? $ftchorg->organisation : 'NA';
        
        //valuation state  
        $get_valstat = mysqli_query($con,"SELECT * FROM resco_valuation_add WHERE status='1' AND `org_nm`='".$org_id."' AND `project_id`='".$p_id."' AND `subproject_id`='".$sub_id."' ");
        $ftcho_valstat = mysqli_fetch_object($get_valstat);
        $state_id = $ftcho_valstat->state_nm;

        /// get Consigneer GST No and address
        $get_gst_adrs = mysqli_query($con,"SELECT addrs_1,addrs_2,addrs_3,pin_code,gst_no FROM `pur_address` WHERE `sid`='".$state_id."'  AND `org_id`='".$org_id."' AND `addrss_type`='Billing Address' AND `status`='1' ");
        $ftch_gst_adrs = mysqli_fetch_object($get_gst_adrs);
        $consigneer_gstno = $ftch_gst_adrs->gst_no;
        $consigneer_addrs_1 = $ftch_gst_adrs->addrs_1;
        $consigneer_addrs_2 = $ftch_gst_adrs->addrs_2;
        $consigneer_addrs_3 = $ftch_gst_adrs->addrs_3;
        $consigneer_pin_code = $ftch_gst_adrs->pin_code;
        
        /// get Consignee client NAME, GST NO details
        $get_clintdtls = mysqli_query($con,"SELECT reco_clnt.*, fin_cusmr.* FROM resco_add_client AS reco_clnt 
          LEFT JOIN fin_customers AS fin_cusmr ON reco_clnt.client_id = fin_cusmr.id
          WHERE reco_clnt.status='1' AND reco_clnt.prj_id='".$p_id."' AND reco_clnt.subprj_id='".$sub_id."' AND reco_clnt.apval_status='1' ");

        $get_clintdtls1 = mysqli_query($con,"SELECT pr_ord.*, prj.*, fin_cusmr.prmcontnm FROM `prj_order` pr_ord 
          INNER JOIN `prj_order_details` pr_ord_dtl ON pr_ord.unique_id=pr_ord_dtl.unique_id 
          INNER JOIN `prj_project` prj ON pr_ord.project_name = prj.id
          INNER JOIN `fin_customers` fin_cusmr ON pr_ord.client_name = fin_cusmr.id WHERE prj.ptype ='RESCO' AND pr_ord.project_name='".$p_id."' AND pr_ord_dtl.sp_name='".$sub_id."' ");

        if( $get_clintdtls->num_rows >0 )
        {
          $ftch_clintdtls = mysqli_fetch_object($get_clintdtls);
          $client_nm = $ftch_clintdtls->prmcontnm;
          $consigee_gstn = $ftch_clintdtls->gstin;
          //$consigee_addrs = $ftch_clintdtls->biladd;
        }
        else if( $get_clintdtls1->num_rows >0 )
        {
          $ftch_clintdtls1 = mysqli_fetch_object($get_clintdtls1);
          $client_nm = $ftch_clintdtls1->prmcontnm;
          $consigee_gstn = $ftch_clintdtls1->client_gst;
          //$consigee_addrs = $ftch_clintdtls1->client_address;
        }
        else{
          $client_nm = '';
          $consigee_gstn = '';
        }
        
        /// get unit name, consignee address 
        $get_untnm  = mysqli_query($con, "SELECT unitname, unt_address FROM `resco_unitbill` WHERE `id`= '$unt_id'");
        $fetch_untnm = mysqli_fetch_object($get_untnm);
        $consigne_untnm = $fetch_untnm->unitname;
        $consignee_addrs = $fetch_untnm->unt_address;
        
        ///get present, previouse, generation reading and date

        $get_bildtls = mysqli_query($con, "SELECT *, SUM(plant_capcity) AS plnt_capcty FROM resco_bill_unitvalu WHERE `bil_invic_id`='".$id."' AND `status`='1' ");
        $ftch_bildtls = $get_bildtls->fetch_object();
        $prev_dt_rd = date('d-m-Y', strtotime($ftch_bildtls->prev_dt)); 
        $bill_dt_rd = date('d-m-Y', strtotime($ftch_bildtls->bill_dt));
        $total_presntrd = $ftch_bildtls->totl_presnt_rd;
        $total_genratn=  $ftch_bildtls->totl_genratn;
        $total_prevrd = $total_presntrd - $total_genratn;
        $total_plnt_capcty = ($ftch_bildtls->plnt_capcty !='') ? $ftch_bildtls->plnt_capcty : '0';
   

        //// Get calculation Details
        $get_flddtls=$db->getRecordsfromDatabase("*","resco_bill_unitvalu_calcutn","bil_invic_id_one=$id","","");
        while($row=$get_flddtls->fetch_assoc())
        {
          $fild_cod[] = $row['fild_cod'];
          $caculatn_nm[] = $row['caculatn_nm'];
          $details_nm[] = $row['details_nm'];
          $rate_nm[] = $row['rate_nm'];
          $all_dataval[] = number_format((float)$row['totl_data_calcultn'], 2, '.', '');
        }
        

        $h_indx_fildcod = array_search("H",$fild_cod);
        $h_details_nm = $details_nm[$h_indx_fildcod];
        $h_fildcod_val = $all_dataval[$h_indx_fildcod];
        $h_fildcod_rate1 = $rate_nm[$h_indx_fildcod];

        $paymnt_befordue_dt = $all_dataval[5];
        $paymnt_aftrdue_dt = $all_dataval[6];
          
      ?>
      <!-- <section class="top-sec"> -->
        <div class="row" style="margin-top: 20px;">
          <div class="col-lg-12">
            <span style="float:right;">
              <?php 
              if($apval_status =='1')
              { 
                ?>
                <a class="btn btn-info" id="salprnt" onClick="javascript:location.href='unit_bill_listdownloadpdf.php?id=<?=$id?>&p_id=<?php echo $p_id; ?>&sub_id=<?php echo $sub_id; ?>&unt_id=<?php echo $unt_id; ?>&bill_dt=<?php echo $bill_dt;?>'" style="font-weight: bold;" target="_blank" rel="noopener noreferrer"><i class="fa fa-download"></i>Download</a>
                <?php
              }
              else
              {
                ?>
                <button class="btn btn-info" onclick="return confirm('Before Approval Can Not Download');" style="font-weight: bold;"><i class="fa fa-download"></i> Download</button>
                <?php
              }
              ?>  
            </span>
            <span style="float:right; margin-right: 20px;">
              <?php
              if(isset($_GET['apvl_lst']))
              {
                ?>
                <button onclick="window.location.href='unit_bill_apvllist_view.php?id=<?=$id?>&p_id=<?=$p_id?>&sub_id=<?=$sub_id?>&unt_id=<?=$unt_id?>&bill_dt=<?=$bill_dt?>'" class="btn btn-warning" style="font-weight: bold;">Back</button> 
              <?php
              }
              else
              {
                ?>
                <button onclick="window.location.href='unt_bilvalu_dtlsview.php?id=<?=$id?>&p_id=<?=$p_id?>&sub_id=<?=$sub_id?>&unt_id=<?=$unt_id?>&bill_dt=<?=$bill_dt?>'" class="btn btn-warning" style="font-weight: bold;">Back</button> 
                
                <?php
              }
              ?> 
            </span>
            <!-- <a href="downloadpdf.php?file=gfgpdf">Download PDF Now</a> -->
          </div>
        </div>
          
        <div class="row">
          <div class="col-lg-12">
            <h2 style="font-weight: 600; text-align: center;">
              <?php 
              /// get organization
              echo $orgname;
              ?>
            </h2>
            <h4 style="font-weight: 600; text-align: center;"><?= $consigneer_addrs_1.' '.$consigneer_addrs_2.' '.$consigneer_addrs_3.' '.$consigneer_pin_cod; ?></h4>
          </div>
          <div class="col-lg-12 col-md-12" style="border-right:1px solid #747474 !important; border-left:1px solid #747474 !important; border-top: 1px solid #747474!important;">
            <table class="table mb-0" style="margin-bottom: 0px !important;">
              <thead></thead>
              <tbody>
                <tr>
                  <td colspan="2" style="border-right:1px solid #747474 !important;">Consigneer</td>
                
                  <td class="border-0 border-dashedrs " colspan="2" style="border-right:1px solid #747474 !important;">Consignee</td>

                  <td class="border-0" style="font-weight: 600;">Invoice No</td>
                  <td class="border-0">:<?php echo $inveno;?></td>
                </tr>
                <tr>
                  <td class="border-0 border-dashedrs" colspan="2" rowspan="3" style="border-right:1px solid #747474 !important; width: 100px !important;">
                    <?= $orgname ."<br/>" ?>
                    <strong>Address: </strong>
                    <?= $consigneer_addrs_1.' '.$consigneer_addrs_2.' '.$consigneer_addrs_3.' '.$consigneer_pin_cod; ?>
                  </td>
                 
                  <td class="border-0 border-dashedrs" colspan="2" rowspan="3" style="border-right:1px solid #747474 !important; width: 100px !important;">
                    <strong>Unit Name : </strong><?=$consigne_untnm?><br>
                    <strong>Client Name : </strong><?=$client_nm?><br>
                    <strong>Address : </strong><?=$consignee_addrs?><br>
                  </td>
                  <td class="border-0" style="font-weight: 600; width: 100px !important;">Invoice Date.</td>
                  <td class="border-0">: <?=$invice_dat?></td>
                </tr>
                <tr>
                  <td class="border-0" style="font-weight: 600;">Due Date</td>
                  <td class="border-0"> : <?=$due_date;?></td>
                </tr>
                <tr>
                  <td class="border-0" style="font-weight: 600;">Before Due Date:</td>
                  <td class="border-0"> : <span class="">Rs.</span> <?php echo $all_dataval[5];?></td>
                </tr>
                <tr>
                  <td class="border-0" style="font-weight: 600;">GSTIN No.</td>
                  <td class="border-0 border-dashedrs" style="border-right:1px solid #747474 !important;"> : 
                    <?= $consigneer_gstno; ?>
                  </td>
                  <td class="border-0" style="font-weight: 600;">GSTIN No.</td>
                  <td class="border-0 border-dashedrs" style="border-right:1px solid #747474 !important;"> : 
                    <?= $consigee_gstn;?>
                  </td>
                  <td class="border-0" style="font-weight: 600;">After Due Date:</td>
                  <td class="border-0">: <span class="">Rs.</span> <?php echo $all_dataval[6];?></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        
        <div class="row">
          <div class="col-lg-12 col-md-12" style="border-right:1px solid #747474 !important; border-left:1px solid #747474 !important; border-top: 1px dashed #747474!important; border-bottom: 1px solid #747474 !important;">
            <div class="col-lg-6 col-md-6">
              <table class="table table-striped">
                <thead>
                </thead>
                <tbody>
                  <tr>
                    <td class="border-0">Product</td>
                    <td>Solar Electricity Charge</td>
                  </tr>
                  <tr>
                    <td class="border-0">Plant Capacity</td>
                    <td class="border-0 border-dashedrs"> <?=$total_plnt_capcty;?> KWP</td>
                  </tr>
                  <tr>
                    <td class="border-0">Previous Reading</td>
                    <td class="border-0 border-dashedrs"><?=$total_prevrd;?></td>
                  </tr>
                  <tr>
                    <td class="border-0">Previous Reading Date</td>
                    <td class="border-0 border-dashedrs"><?=$prev_dt_rd;?></td>
                  </tr>
                  <tr>
                    <td class="border-0">Present Reading</td>
                    <td class="border-0 border-dashedrs"><?=$total_presntrd;?></td>
                  </tr>
                  <tr>
                    <td class="border-0">Present Reading Date</td>
                    <td class="border-0 border-dashedrs"><?=$bill_dt_rd;?></td>
                  </tr>
                  <tr>
                    <td class="border-0">Energy Used (Kwh)</td>
                    <td class="border-0 border-dashedrs"><?= $total_genratn ?></td>
                  </tr>
                  <tr>
                    <td class="border-0">Tariff (Rs./Kwh)</td>
                    <td class="border-0 border-dashedrs"><?=round(($all_dataval[0]), 2);?></td>
                  </tr>
                  <tr>
                    <td class="border-0">Gross Amount<?php //echo $details_nm[2];?></td>
                    <td class="border-0 border-dashedrs"><span class="">Rs.</span> <?php echo $all_dataval[2];?></td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="col-lg-6 col-md-6">
              <table class="table table-striped">
                <thead>
                </thead>
                <tbody>
                  <?php
                  $j=0;
                  $get_flddtls=$db->getRecordsfromDatabase("*","resco_bill_unitvalu_calcutn","bil_invic_id_one=$id","","");
                  while($row_data=$get_flddtls->fetch_assoc())
                  {
                    $j++;
                    $details_nm_data = $row_data['details_nm'];
                    $rate_nm_data = ( ($row_data['rate_nm']) ) ? ' @ '. $row_data['rate_nm'] . ' % ' : '';
                    $all_dataval_data = number_format((float)$row_data['totl_data_calcultn'], 2, '.', '');
                    
                    if($j==4)
                    {
                      $get_roundoff2=fmod($all_dataval_data, 1);
                      // $whole_num = floor($all_dataval_data); // 15
                      // $get_roundoff1 = $all_dataval_data - $whole_num; // .27
                      $get_roundoff = number_format((float)$get_roundoff2, 2, '.', '');
                      $totl_vlu = (round($all_dataval_data));
                      ?>
                      <tr>
                        <td class="border-0"><?=$details_nm_data?></td>
                        <td class="border-0"><span class="">Rs.</span><?=$all_dataval_data?></td>
                      </tr>
                      <tr>
                        <td class="border-0">Round Off </td>
                        <td class="border-0"><span class="">Rs.</span> <?=$get_roundoff ?></td>
                      </tr>
                      <tr>
                        <td style="font-weight: 600;">Total</td>
                        <td class="border-0"><span class="">Rs.</span> <?=$totl_vlu ?></td>
                      </tr>
                      <?php
                    }
                    if($j>4)
                    {
                      ?>
                      <tr>
                        <td class="border-0"><?= $details_nm_data . $rate_nm_data ?></td>
                        <td class="border-0"><span class="">Rs.</span><?=$all_dataval_data?></td>
                      </tr>
                      <?php
                    }
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-12 col-md-12" style="border-right:1px solid #747474 !important; border-left:1px solid #747474 !important;border-bottom: 1px solid #747474 !important; border-top: 1px solid #747474!important;">
            <div class="table-responsive">
              <table class="table mb-0">
                <tbody>
                  <tr>
                    <td class="border-0"><strong>AMOUNT IN WORDS :</strong><?php echo AmountInWords($totl_vlu);?></td>
                    </tr>
                    <tr>
                    <td style="font-weight: 600;" class="border-0">Our bank Details : A/c No. 1122566321155, IFSC Code: SBIN0004553, State bank of india, Lewis Road, BBSR</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <!-- </section> -->
    </div>
  </body>
</html>
