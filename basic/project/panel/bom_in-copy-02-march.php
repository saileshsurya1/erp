<?php 
  require_once('../../auth.php');
  require_once('../../config.php');
  require_once('../../new_header.php'); //- new header 
  $sessionid=$_SESSION['ERP_SESS_ID']; 
?>
  <title>Bill Of Material Report : Suryam Group</title>
<!-- 
::Page Nomenclature::
# Module Name: Project Module
# Page Name: prj_pr_status.php <self page name>
# About Page: This page is used for listing Bill generation Report.
# Creation By: Jyoti rani panda
# Creation Date:  
# Modification By: puja verma
# Modification Date: 26-12-23
# Linked Page(s): 
# Database Table: 
# Database Table Link : 
-->
<?php
//- get dispatch mrn qty in purchage module 
function amountCalcultion_dispatchamunt($con, $pid,$sp_id, $sub_work, $pos, $matrl_id){
  $pos = explode(',', $pos); 
  $mrn_received_qty = 0;
  $total_dispatched_amount = 0;
  $total_dispatched_qty = 0; 

  foreach($pos as $poNo){ 
    $qry6 = mysqli_query($con,"SELECT x.mrn_id FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE  x.`mrn_id` = a.`id` AND x.`mrn_id` = a.`id`  AND y.`reqno` = x.`pr_no` AND y.`project_name`='$pid' AND y.`sp_id` = '$sp_id' AND y.`sub_work` = '$sub_work' AND x.`mrn_mat_id` = '$matrl_id' AND a.mrn_status = '3' AND x.`po_no` = '$poNo'");
    if (mysqli_num_rows($qry6) > 0){
      $invs = array();
      while($fetchs = mysqli_fetch_object($qry6)){
        array_push($invs, $fetchs->mrn_id);
      } 
      $invs = implode(",", $invs);
      $qryinvs = 'AND b.`id` NOT IN ('.$invs.')';
      
      $qrt8 =  mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as dsq, x.`mrn_mat_id` as matId FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE   x.`mrn_id` = a.`id`  AND y.`reqno` = x.`pr_no` AND y.`project_name`='$pid' AND y.`sp_id` = '$sp_id' AND y.`sub_work` = '$sub_work' AND x.`mrn_mat_id` = '$matrl_id' AND a.mrn_status = '3'  AND y.`ref_po_no` = '$poNo'");                                       
        $tot_shrt1 = $row8->dsq;                                    
    }else{

      $tot_shrt1 = 0;
      $qryinvs = '';
    }
    
    $qrt18 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND x.`reqno` = y.`pr_no` AND x.`project_name`='$pid' AND x.`sp_id` = '$sp_id' AND x.`sub_work` = '$sub_work' AND y.`matrl_id_pr` = '$matrl_id' AND y.`ref_po_no` = '$poNo' $qryinvs");

    $ftc18 = mysqli_fetch_object($qrt18);
    $total_dispatched_qty = $ftc18->dsq;  
          
    $mrn_received_qty = $ftc18->dsq + $tot_shrt1;  //- mrn received qty                                            

    $ftch_mat = mysqli_query($con,"SELECT y.rate,y.gst_rate FROM `prj_quotation_material` y, `prj_po_order` a, `prj_requisition` x, `prj_quote_material_vitual_table` z WHERE a.`status`='1' AND y.`unique_id` = a.`unique_id` AND x.`project_name`='$pid' AND x.`sp_id` = '$sp_id' AND x.`sub_work` = '$sub_work' AND y.`matid` = '$matrl_id' AND y.`status`='1' AND  y.`unique_id` = z.`unique_id` AND z.`material_id` = y.`matid` AND x.`reqno` = z.`pr_no` AND a.`follow_up_status` NOT IN('4', '8') AND a.`po_no` = '$poNo'");
    $fetchmat = mysqli_fetch_object($ftch_mat);

    $amount = $mrn_received_qty*$fetchmat->rate;
    $gst_amount = ($mrn_received_qty*$fetchmat->rate*$fetchmat->gst_rate)/100;
    $total_dispatched_amount = $total_dispatched_amount + ($amount+$gst_amount);
  } 
  //return $total_dispatched_amount;  // - dispatch amount
  return [
      'total_dispatched_amount' => $total_dispatched_amount,
      'total_dispatched_qty' => $total_dispatched_qty,
      'mrn_received_qty' => $mrn_received_qty,
  ];

}

?>
  <style type="text/css">
    .toggles {
      display: flex;
      flex-direction: column;
      position: absolute;
      background: #efefef;
      min-width: 200px;
      padding: 10px 20px;
      border-radius: 10px;
      right: 0;
      box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
    }
    .table_column_filter{
      right: 0;
      padding: 0;
      box-shadow: unset;
      border: unset;
      top: 60px;
      position: absolute;
      z-index: 9999;
      display: none;
    }
    .table_column_filter.open{
      display:block;
    }
    #pro_id th{
      cursor: pointer;
    }

    #pro_id th.sorting:after, #pro_id th.sorting.asc:after, #pro_id th.sorting.desc:after {                 
    float: none;
    margin-left: 0.5em;
    font-family: "Font Awesome 6 Pro";
    color: rgba(50,50,50,.5);
    }
    #pro_id th.sorting:after{
      content: "\f0dc"; 
    }
    #pro_id th.sorting.asc:after {
    content: "\f0de";

    }
    #pro_id th.sorting.desc:after {
    content: "\f0dd";

    }

    #pro_id th.actv,
    #pro_id td.actv {
      display: table-cell; white-space: nowrap;
    }
    /**.table_column_filter */
    .table_column_filter .toggles input {
      margin: 0;
      margin-right: 10px;
    }
    .table_column_filter .toggles span {
    font-size: 12px;
    }
    /*Deenabandhu*/
    .dropdown-filter-dropdown {
    position:relative;
    display:inline-block;
    }
    .dropdown-filter-icon:hover {
      cursor:pointer;
    }
    .checkbox-container {
      max-height: 400px;
      overflow-y: scroll;
    }
    .dropdown-filter-content {
      display: none;
      position: absolute;
      background-color: #f9f9f9;
      min-width: 160px;
      box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
      z-index: 1;
      padding-bottom:5px;
      padding-top:5px;
      padding-right:5px;
      padding-left:5px;
      top: 26px;
    }
    .dropdown-filter-content div {
      margin-top:5px;
      margin-left:5px;
      margin-right:5px;
      margin-bottom:5px;
    }
    .dropdown-filter-content div.dropdown-filter-search {
      margin-bottom:10px;
      margin-top:10px;
    }
    .dropdown-filter-content div.dropdown-filter-sort {
      padding-top:5px;
      padding-bottom:5px;
    }
    .dropdown-filter-content div.dropdown-filter-sort:hover {
      background-color:#e1e5e7;
      cursor:pointer;
    }
    .dropdown-filter-content div.dropdown-filter-sort span {
      margin-right:5px;
      margin-left:5px;
      margin-top:5px;
      margin-bottom:5px;
      color:#000000;
    }
    .pagination > li {
    float:left;
    list-style-type: none;
    cursor: pointer;
    }

  </style>
  
  <div id="page-wrapper">
    <section class="top-sec">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
          <div class="panel tabbed-panel panel-info">
            <div class="list_icon text-right mr-1">
              <a onclick="javascript:history.go(-1)" class="btn btn-warning">Back</a>
            </div>
            <div class="panel-heading clearfix p-1 bg-info">
              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
              </div>
              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <h5 class="fw-bolder m-0 pt-1 text-center">BOM vs Dispatch Report</h5>
              </div>
              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <div class="list_icon text-right mr-1">
                 <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="get_excelpdf(1);" target="_blank"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a> -->
                 <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="get_excelpdf(2);" target="_blank"></i></a>
              </div>
              </div>
            </div>
            
            <!-- </form> -->
            <!-----search table data start------->
            <div class="panel-body p-0">
              <!-- <div class="tab-content" id="all_list"> -->
              <div class="tab-content">
                <div class="row w-100">
                  <?php
                    $pid = $_GET['pid'];
                    $spid = $_GET['spid'];
                    
                    $prjqry = mysqli_query($con,"SELECT a.*, b.`id`, a.`id` as newid FROM prj_project a, prj_order b WHERE a.`status`='1' AND b.`id`='$pid' AND b.`project_name`=a.`id`");
                    $prjobj = mysqli_fetch_object($prjqry);
                    $pname = $prjobj->pname;

                    $sprjqry = mysqli_query($con,"SELECT * FROM prj_subproject WHERE status = '1' AND id = '$spid'");
                    $sprjobj = mysqli_fetch_object($sprjqry);
                    $spname = $sprjobj->spname;
                  ?>
                  <form>
                    <input type="hidden" name="pid" id="pid" value="<?php echo $pid; ?>">
                    <input type="hidden" name="spid" id="spid" value="<?php echo $spid; ?>">
                  </form>
                  <div class="col-md-12" style="padding-top:3px;padding-bottom:3px;font-size:16px;">
                    <b>Project Name</b> : <?php echo $pname; ?>
                  </div>
                  <div class="col-md-12" style="padding-top:3px;padding-bottom:3px;font-size:16px;">
                    <b>Sub-Project Name</b> : <?php echo $spname ?>
                  </div>
                </div>
                <hr>
                <div class="table table-responsive table-bordered">
                  <table class="table table-striped w-100">
                    <thead> 
                      <tr> 
                        <th>SL.NO</th>
                        <th>BMS</th>
                        <th>SUB BMS</th>
                        <th>MATERIALS</th>
                        <th>UOM</th>
                        <th>QTY/UNIT</th>
                        <th>TOTAL UNIT</th>
                        <th>TOTAL QTY</th>
                        <th>TOTAL AMT</th>
                        <th>PR APPROVE QTY</th>
                        <th>PR APPROVE AMT</th>
                        <th>PO QTY</th>
                        <th>PO AMT</th>
                        <th>DISPATCHED QTY</th>
                        <th>DISPATCHED AMT</th>
                        <th style="display:none;">PENDING</th>
                        <th style="display:none;">%</th>
                        <th>MRN RECEIVE QTY</th>
                        <th>INVOICE QTY</th>
                        <th>BILL QTY</th>
                        <th>BILL AMT</th>
                        <th>COLLECTION QTY</th>
                        <th>COLLECTION AMT</th>
                      </tr>
                    </thead>
                    <tbody>

                      <?php 
                    //echo "SELECT d.`bms_supply`, d.`id` as bid FROM prj_bms_supply_mstr d, prj_manpower_tow c WHERE c.`project_id`='$prjobj->newid' AND c.`sproject_id`='$sprjobj->id' AND c.`unique_id`=d.`unique_id` GROUP BY d.`id`";
                      $myqry = mysqli_query($con, "SELECT d.`bms_supply`, d.`id` as bid FROM prj_bms_supply_mstr d, prj_manpower_tow c WHERE c.`project_id`='$prjobj->newid' AND c.`sproject_id`='$sprjobj->id' AND c.`unique_id`=d.`unique_id` GROUP BY d.`id`");
                      $cntu = mysqli_num_rows($myqry);
                      $lst=$cntu-1;
                      $i = 1;
                      while ($myobj = mysqli_fetch_object($myqry)) {
                        $pj = $_GET['pid'];
                        $spj = $_GET['spid'];
                        //-- collection --start ----//
                        $bill_qty_ei_1=0;
                        $bill_amt_ei_1=0;
                        $billprint_ei = mysqli_query($con,"SELECT amt.*,e.EI_inv_no FROM  prj_billprint_ei_dtl e,prj_amt_details_ei amt WHERE e.unique_id=amt.unique_id AND e.bill_type='EI' AND amt.bill_against = '2' AND amt.bms_id='$myobj->bid'");
                        if(mysqli_num_rows($billprint_ei)>0){
                          while($bill_ei_fetch=mysqli_fetch_object($billprint_ei)){
                            
                            $total_unit_ei=$bill_ei_fetch->total_unit;
                            $rate_ei=$bill_ei_fetch->rate;
                            $get_taxamount_ei = $total_unit_ei * $rate_ei ;

                            if ( $bill_ei_fetch->igst!=0 ) {
                              $sql_gstslab = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$bill_ei_fetch->igst'");
                              $fetch_igst = mysqli_fetch_object($sql_gstslab);
                              $isgt_value = $fetch_igst->intstrate;

                              $gst_val = ($get_taxamount_ei * $isgt_value / 100) ;
                            }
                            
                            if ( $bill_ei_fetch->cgst!=0 && $bill_ei_fetch->sgst!=0 ) {
                                $sql_gstslab1 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$bill_ei_fetch->cgst'");
                                $fetch_cgst = mysqli_fetch_object($sql_gstslab1);
                                $cgst_value = $fetch_cgst->intstrate;

                                $sql_gstslab2 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_WS_amt->sgst'");
                                $fetch_sgst = mysqli_fetch_object($sql_gstslab2);
                                $sgst_value = $fetch_sgst->intstrate;

                                $gst_val = ($get_taxamount_ei * ($cgst_value + $sgst_value) / 100) ;
                            }

                            $total_amount_ei = $get_taxamount_ei + $gst_val;

                            $bill_amt_ei_1=$bill_amt_ei_1+$total_amount_ei;

                            $bill_qty_ei_1=$bill_qty_ei_1+$total_unit_ei;
                          }
                        }
                        $bill_qty=0;
                        $bill_amt=0;
                        //echo "SELECT pamt.*,p.inv_no FROM  prj_billprint p,prj_amt_details pamt WHERE p.unique_id=pamt.unique_id AND pamt.bill_against = '2' AND pamt.bms_id='$myobj->bid'";
                        $billprint = mysqli_query($con,"SELECT pamt.*,p.inv_no FROM  prj_billprint p,prj_amt_details pamt WHERE p.unique_id=pamt.unique_id AND pamt.bill_against = '2' AND pamt.bms_id='$myobj->bid'");
                        if(mysqli_num_rows($billprint)>0){
                          while($bill_fetch=mysqli_fetch_object($billprint)){
                            $ptotal_unit=$bill_fetch->total_unit;
                            $prate=$bill_fetch->rate;
                            $get_taxamount = $ptotal_unit * $prate ;

                            if ( $bill_fetch->igst!=0 ) {
                              $sql_gstslab1 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$bill_fetch->igst'");
                              $fetch_igst1 = mysqli_fetch_object($sql_gstslab1);
                              $isgt_value1 = $fetch_igst1->intstrate;

                              $gst_val1 = ($get_taxamount * $isgt_value1 / 100) ;
                            }
                            
                            if ( $bill_fetch->cgst!=0 && $bill_fetch->sgst!=0 ) {
                                $sql_gstslab3 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$bill_fetch->cgst'");
                                $fetch_cgst3 = mysqli_fetch_object($sql_gstslab3);
                                $cgst_value3 = $fetch_cgst3->intstrate;

                                $sql_gstslab4 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_WS_amt->sgst'");
                                $fetch_sgst3 = mysqli_fetch_object($sql_gstslab4);
                                $sgst_value3 = $fetch_sgst3->intstrate;

                                $gst_val1 = ($get_taxamount * ($cgst_value3 + $sgst_value3) / 100) ;
                            }

                            $total_amount = $get_taxamount + $gst_val1;

                            $bill_amt=$bill_amt+$total_amount;

                            $bill_qty=$bill_qty+$ptotal_unit;
                          }
                        }
                        $ttl_bill_amt_1=$bill_amt_ei_1+$bill_amt;
                        $ttl_bill_qty_1=$bill_qty_ei_1+$bill_qty;
                        
                        $coll_col_qty_1=0;
                        $coll_col_amt_1=0;
                        $coll_collection=mysqli_query($con,"SELECT * FROM coll_collection ORDER BY pay_collec_id ASC");
                        if(mysqli_num_rows($coll_collection)>0){
                          While($fetch_coll_col=mysqli_fetch_object($coll_collection)){
                            $eidetails=mysqli_query($con,"SELECT prj_amt* FROM prj_billprint_ei_dtl prj_ei,prj_amt_details prj_amt WHERE prj_ei.unique_id=prj_amt.unique_id AND prj_amt.bill_against = '2' AND prj_amt.bms_id='$myobj->bid' AND prj_ei.EI_inv_no = '$fetch_coll_col->EI_inv_no'");
                            if(mysqli_num_rows($eidetails)>0){
                              while($fetch_eidetails=mysqli_fetch_object($eidetails)){
                                $col_qty=$fetch_eidetails->total_unit;
                                $col_amt=$fetch_coll_col->coll_amount;
                                $coll_col_qty_1=$coll_col_qty_1+$col_qty;
                                $coll_col_amt_1=$coll_col_amt_1+$col_amt;
                              }
                            }
                          }
                        }
                        //--collection calculation end ----//

                        $nwqry = mysqli_query($con, "SELECT a.`sub_bms`, a.`id` as aid FROM `prj_sub_bms` a, `prj_bms_supply_mstr` b WHERE a.`main_bms_id`='$myobj->bid' AND a.`bms_type` = 'Supply' GROUP BY a.`sub_bms`");
                        
                        $cntr = mysqli_num_rows($nwqry);
                        $m=0;
                        if($cntr>0){
                          $ar=array();
                          while($nwob = mysqli_fetch_object($nwqry)){
                            array_push($ar,$nwob->aid);
                            $mtqr_d = mysqli_query($con,"SELECT x.*, y.`material_name`, y.`uom`, y.`id` as mtrid FROM `prj_material_info` x, `prj_material` y WHERE x.`project_id` = $pj AND x.`sub_id` = $spj AND x.sub_work = '$nwob->aid' AND x.`material_name` = y.`id`");
                            if(mysqli_num_rows($mtqr_d)==0){
                              $m=$m+1;
                            }
                          }
                          $ar_ids=implode(",",$ar);
                          $mtqr2 = mysqli_query($con,"SELECT x.*, y.`material_name`, y.`uom`, y.`id` as mtrid FROM `prj_material_info` x, `prj_material` y WHERE x.`project_id` = $pj AND x.`sub_id` = $spj AND x.sub_work IN ($ar_ids) AND x.`material_name` = y.`id`");
                          
                          if(mysqli_num_rows($mtqr2)>0){
                            $bms_r=mysqli_num_rows($mtqr2);
                          }else{
                            $bms_r=1;
                          }

                          $nwqr = mysqli_query($con, "SELECT a.`sub_bms`, a.`id` as aid FROM `prj_sub_bms` a, `prj_bms_supply_mstr` b WHERE a.`main_bms_id`='$myobj->bid' AND a.`bms_type` = 'Supply' GROUP BY a.`sub_bms`");
                          $subms_no = mysqli_num_rows($nwqr);
                          
                          if(mysqli_num_rows($mtqr2)==0){
                            $f_row=$bms_r+$subms_no;
                          }else{
                            $f_row=$bms_r+$m+1;
                          }
                      
                          //echo "SELECT a.`sub_bms`, a.`id` as aid FROM `prj_sub_bms` a, `prj_bms_supply_mstr` b WHERE a.`main_bms_id`='$myobj->bid' AND a.`bms_type` = 'Supply' GROUP BY a.`sub_bms`";
                          $nwqry1 = mysqli_query($con, "SELECT a.`sub_bms`, a.`id` as aid FROM `prj_sub_bms` a, `prj_bms_supply_mstr` b WHERE a.`main_bms_id`='$myobj->bid' AND a.`bms_type` = 'Supply' GROUP BY a.`sub_bms`");

                          $cntr1 = mysqli_num_rows($nwqry1);

                          $used_bmamnt = 0;
                      
                          ?>
                          <tr>
                            <td rowspan="<?php echo $f_row; ?>" style="vertical-align : middle;text-align:center;"><?php echo $i; ?></td>
                            <td rowspan="<?php echo $f_row; ?>" style="vertical-align : middle;text-align:center;background: antiquewhite;"><?php echo "<b>" .$myobj->bms_supply."</b>"; ?></td>
                          </tr>
                          <?php
                          $mt=1;
                          while($nwobj = mysqli_fetch_object($nwqry1)){
                            //echo  "SELECT x.*, y.`material_name`, y.`uom`, y.`id` as mtrid FROM `prj_material_info` x, `prj_material` y WHERE x.`project_id` = $pj AND x.`sub_id` = $spj AND x.`sub_work` = '$nwobj->aid' AND x.`material_name` = y.`id`";echo "<br>";
                            $mtqr1 = mysqli_query($con,"SELECT x.*, y.`material_name`, y.`uom`, y.`id` as mtrid FROM `prj_material_info` x, `prj_material` y WHERE x.`project_id` = $pj AND x.`sub_id` = $spj AND x.`sub_work` = '$nwobj->aid' AND x.`material_name` = y.`id`");
                            
                            $mtqr = mysqli_query($con,"SELECT x.*, y.`material_name`, y.`uom`, y.`id` as mtrid FROM `prj_material_info` x, `prj_material` y WHERE x.`project_id` = $pj AND x.`sub_id` = $spj AND x.`sub_work` = '$nwobj->aid' AND x.`material_name` = y.`id` LIMIT 0,1");

                            $cntr_1 = mysqli_num_rows($mtqr1);
                            if($cntr_1!=0){
                              $mlti = $cntr_1;
                            }else{
                              $mlti = 1;
                            }
                      
                            if(mysqli_num_rows($mtqr)>0){
                              ?>
                              <tr> 
                                <td rowspan="<?php echo $mlti; ?>" style="vertical-align : middle;text-align:center;background: aliceblue;"><?php echo "<b>" .$nwobj->sub_bms."</b>"; ?></td>
                                <?php 
                                //$ttlPOQty = 0;
                                while($ftqry = mysqli_fetch_object($mtqr)){ 
                                ?>
                                <td><?php echo $ftqry->material_name; ?></td>
                                <td><?php echo $ftqry->uom; ?></td>
                                <td>
                                  <?php 
                                  if($ftqry->qty != '' ){ 
                                    $qtn = $ftqry->qty; 
                                    echo round($qtn,2); 
                                    $per_qty = $ftqry->qty;
                                  }else{
                                    $per_qty = 0;
                                    $qtn = '0'; 
                                    echo $qtn;
                                  } 
                                  ?>
                                </td>
                                <td>
                                  <?php
                                  $pjd = $_GET['pid'];
                                  $unt = mysqli_query($con,"SELECT SUM(y.`qty`) as tunit FROM `prj_order` x, `prj_order_add` y WHERE x.`id` = $pjd AND x.`unique_id` = y.`unique_id`");
                                  $funt = mysqli_fetch_object($unt);
                                  $unty = $funt->tunit;
                                  echo $unty;
                                  ?>
                                </td>
                                <td>
                                  <?php
                                  $vrty = $ftqry->qty * $unty;
                                  if(isset($vrty)){
                                    $total = round($vrty,2); 
                                  }else{
                                    $total = 0;
                                  }

                                  echo $total;
                                  ?>
                                </td>
                                <td> <?php echo $total*$ftqry->per_pc ?> </td>
                                <td style="vertical-align : middle;text-align:center;background: #c8e99c;">
                                  <?php
                                  ///- PR APPROVAL QUANTITY 
                                  $chek_pr_qty=mysqli_query($con,"SELECT SUM(y.`final_qty`) as total_qty FROM prj_requisition x,prj_requisition_bom y, prj_req_approval z WHERE x.`project_name`='$pid' and x.`sp_id`='$spid' AND x.`sub_work`='$nwobj->aid' AND y.`material_name`='$ftqry->mtrid'  and z.`approve`='1' and x.`unique_id`=z.`unique_id` and x.`project_type`='EPC' AND x.`req_type`!='Additional' AND x.`unique_id`=y.`unique_id`");
                                  if($chek_pr_qty->num_rows > 0){
                                    $check_row = mysqli_fetch_object($chek_pr_qty);
                                    $check_useqty=$check_row->total_qty;
                                  }else{
                                    $check_useqty = 0;
                                  }
                                  //-get total available cancle and close qty of material--

                                  $check_clos_cncl = mysqli_query($con,"SELECT SUM(`qty`) AS totl_clos_cncl FROM `prj_requisition_cnls_clos` WHERE `prj_id`='$pid' AND `subprj_id`='$spid' AND `sub_bms_id`='$nwobj->aid' AND `material_id`='$ftqry->mtrid' AND `req_type`!='Additional' AND `po_status` IN('0','4')");
                                  if(mysqli_num_rows($check_clos_cncl) > 0){
                                  $ftch_clos_cncl = mysqli_fetch_object($check_clos_cncl);
                                  $clos_cncl = $ftch_clos_cncl->totl_clos_cncl;
                                  }else{
                                  $clos_cncl = 0;
                                  }
                                  echo $used_qty = $check_useqty-$clos_cncl; 
                                  ?>
                                </td>
                                <td style="vertical-align : middle;text-align:center;background: #c8e99c;">
                                  <?php 
                                  //- PR APPROVAL BMS AMOUNT 
                                  $pr_bmsamnt=mysqli_query($con,"SELECT SUM(y.`total_value`) AS total_bmsamunt FROM prj_requisition x,prj_requisition_bom y, prj_req_approval z WHERE x.`project_name`='$pid' AND x.`sp_id`='$spid' AND x.`sub_work`='$nwobj->aid' AND y.`material_name`='$ftqry->mtrid'  AND z.`approve`='1' AND x.`unique_id`=z.`unique_id` AND x.`project_type`='EPC' AND x.`req_type`!='Additional' AND x.`unique_id`=y.`unique_id`");
                                  if($pr_bmsamnt->num_rows > 0){
                                    $ftch_pr_bmsamnt = mysqli_fetch_object($pr_bmsamnt);
                                    $used_pr_bmsamnt=$ftch_pr_bmsamnt->total_bmsamunt;
                                  }else{
                                    $used_pr_bmsamnt= 0;
                                  }
                                  //-get total available cancle and close Total bms amount of material--

                                  $getcloscncl_bmamnt = mysqli_query($con,"SELECT SUM(`total_value`) AS totl_closcncl_bmamnt FROM `prj_requisition_cnls_clos` WHERE `prj_id`='$pid' AND `subprj_id`='$spid' AND `sub_bms_id`='$nwobj->aid' AND `material_id`='$ftqry->mtrid' AND `req_type`!='Additional' AND `po_status` IN('0','4')");
                                  if(mysqli_num_rows($getcloscncl_bmamnt) > 0){
                                  $ftch_closcncl_bmamnt = mysqli_fetch_object($getcloscncl_bmamnt);
                                  $closcncl_bmamnt = $ftch_closcncl_bmamnt->totl_closcncl_bmamnt;
                                  }else{
                                  $closcncl_bmamnt = 0;
                                  }
                                  $used_bmamnt = $used_pr_bmsamnt-$closcncl_bmamnt; 
                                  echo "Rs. " . number_format($used_bmamnt, 2);
                                  ?>
                                </td>
                                <td style="vertical-align : middle;text-align:center;background: #e7d7d9;">
                                  <?php
                                  //- get PO quantity
                                  $ttlPOQty = 0; 
                                 
                                  $qry14 = mysqli_query($con, "SELECT SUM(y.`qty`) AS `po_qty` FROM `prj_po_order` a LEFT JOIN `prj_quote_material_vitual_table` y ON a.`unique_id`=y.`unique_id` 
                                  LEFT JOIN `prj_quotation_material` z ON (y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid`) 
                                  LEFT JOIN `prj_requisition` x ON y.`pr_no` = x.`reqno` 
                                  WHERE a.`status`='1' AND x.`req_type`!='Additional' AND a.`follow_up_status` NOT IN('4', '8') AND x.`project_name`='$pid' AND x.`sp_id` = '$spid' AND x.`sub_work` = '$nwobj->aid' AND y.`material_id` = '$ftqry->mtrid' GROUP BY y.`pr_no` ");
                                  
                                  while($ftc14 = mysqli_fetch_object($qry14)){
                                    $ttlPOQty = $ttlPOQty + $ftc14->po_qty;
                                  }
                                  echo $ttlPOQty;

                                  ?>
                                </td>
                                <td style="vertical-align : middle;text-align:center;background: #e7d7d9;">
                                  <?php 
                                  //- get PO Amount 
                                  $totlPOAmnt = 0;
                                  $qry15 = mysqli_query($con, "SELECT SUM(z.`total_amount`) AS PoAmnt FROM `prj_po_order` a LEFT JOIN `prj_quote_material_vitual_table` y ON a.`unique_id`=y.`unique_id` 
                                  LEFT JOIN `prj_quotation_material` z ON (y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid`) 
                                  LEFT JOIN `prj_requisition` x ON y.`pr_no` = x.`reqno` 
                                  WHERE a.`status`='1' AND x.`req_type`!='Additional' AND a.`follow_up_status` NOT IN('4', '8') AND x.`project_name`='$pid' AND x.`sp_id` = '$spid' AND x.`sub_work` = '$nwobj->aid' AND y.`material_id` = '$ftqry->mtrid' GROUP BY y.`pr_no` ");

                                  while($ftc15 = mysqli_fetch_object($qry15)){
                                    $totlPOAmnt += $ftc15->PoAmnt;
                                  }
                                  /*if($ftc15->PoAmnt!=''){
                                    $totlPOAmnt = $ftc15->PoAmnt;
                                    echo "Rs. " . round($totlPOAmnt, 2);
                                  }else{
                                    $totlPOAmnt = 0; 
                                    echo "Rs. " . round($totlPOAmnt, 2);
                                  }*/
                                  echo "Rs. " . number_format($totlPOAmnt, 2);
                                  ?>
                                </td>
                                <td style="vertical-align : middle;text-align:center;background: #e7d7d9;">
                                  <?php
                                  //- get dispatched Qty
                                  $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE  x.`mrn_id` = a.`id`  AND a.mrn_status = '3' AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$spid' AND y.`sub_work` = '$nwobj->aid' AND x.`mrn_mat_id` = '$ftqry->mtrid'");
                                  if (mysqli_num_rows($qry6) > 0){
                                    $invs = array();                        
                                    while($fetchs = mysqli_fetch_object($qry6)){
                                      array_push($invs, $fetchs->mrn_id);
                                    } 
                                    $invs = implode(",", $invs);
                                    $qryinvs = 'AND b.`id` NOT IN ('.$invs.')';

                                    $qry7 = mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as `all_shrt` FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE  x.`mrn_id` = a.`id` AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$spid' AND y.`sub_work` = '$nwobj->aid' AND x.`mrn_mat_id` = '$ftqry->mtrid'");
                                    $row2 = mysqli_fetch_object($qry7);

                                    $tot_shrt1 = $row2->all_shrt;
                                  }else{
                                    $tot_shrt1 = 0;
                                    $qryinvs = '';
                                  }
                                  $qrt8 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x WHERE a.`status`='1' AND b.`status` = '1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND x.`reqno` = y.`pr_no` AND x.`req_type`!='Additional' AND x.`sp_id` = '$spid' AND x.`sub_work` = '$nwobj->aid' AND y.`matrl_id_pr` = '$ftqry->mtrid' $qryinvs");
                                  $ftc8 = mysqli_fetch_object($qrt8);

                                  //echo $tot_recv1 = $ftc8->dsq + $tot_shrt1;  // dispatched Qty
                                  echo $tot_recv1 = $ftc8->dsq ;  // dispatched Qty       
                                  ?>
                                </td>
                                <td style="vertical-align : middle;text-align:center;background: #e7d7d9;"> 
                                  <?php
                                  $qrt7 = mysqli_query($con,"SELECT y.`ref_po_no` FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a, `prj_requisition` x WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND x.`reqno` = y.`pr_no` AND x.`req_type`!='Additional' AND x.`project_name`='$pid' AND x.`sp_id` = '$spid' AND x.`sub_work` = '$nwobj->aid' AND y.`matrl_id_pr` = '$ftqry->mtrid' GROUP BY y.`unique_id`,IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')");
                                  $pos = array();
                                  while($ftc7 = mysqli_fetch_object($qrt7)){
                                    array_push($pos, $ftc7->ref_po_no);
                                  }

                                  $pos = implode(",", $pos);

                                  // Access the returned values of dispatched qty , mrn received qty, dispatched amount

                                  $get_all_dtls_purchase = amountCalcultion_dispatchamunt($con, $pid, $spid, $nwobj->aid, $pos, $ftqry->mtrid); 

                                  $total_dispatched_amount = $get_all_dtls_purchase['total_dispatched_amount'];
                                  //$total_dispatched_qty = $get_all_dtls_purchase['total_dispatched_qty'];
                                  //$mrn_received_qty = $get_all_dtls_purchase['mrn_received_qty']; //- MRN received Amount
                                  // - get dispatched amount
                                  echo " Rs " .number_format($total_dispatched_amount, 2);
                                  ?> 
                                </td>
                                <td style="vertical-align : middle;text-align:center;background: #e7d7d9;">
                                  <?php 
                                    //echo $mrn_received_qty; //- MRN received Amount 

                                    $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE  x.`mrn_id` = a.`id`  AND a.mrn_status = '3' AND y.`reqno` = x.`pr_no` AND y.`req_type`!='Additional' AND y.`sp_id` = '$spid' AND y.`sub_work` = '$nwobj->aid' AND x.`mrn_mat_id` = '$ftqry->mtrid'");
                                    if (mysqli_num_rows($qry6) > 0){

                                      $qry7 = mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as `all_shrt` FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE  x.`mrn_id` = a.`id` AND y.`reqno` = x.`pr_no` AND y.`req_type`!='Additional' AND y.`sp_id` = '$spid' AND y.`sub_work` = '$nwobj->aid' AND x.`mrn_mat_id` = '$ftqry->mtrid'");
                                      $row2 = mysqli_fetch_object($qry7); 

                                      echo $Mrn_Received_Qty = $row2->all_shrt;
                                    }else{
                                      $tot_shrt1 = 0;
                                      $qryinvs = '';
                                                    
                                      $qrt8 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND x.`reqno` = y.`pr_no` AND x.`req_type`!='Additional' AND x.`sp_id` = '$spid' AND x.`sub_work` = '$nwobj->aid' AND y.`matrl_id_pr` = '$ftqry->mtrid' $qryinvs");
                                      $ftc8 = mysqli_fetch_object($qrt8);
                                      echo $Mrn_Received_Qty = $ftc8->dsq;
                                    }
                                  ?> 
                                </td>
                                <td style="vertical-align : middle;text-align:center;background: #e7d7d9;">
                                  <?php echo $tot_recv1; //- Invoice Amount ?>
                                </td>
                                <td style="vertical-align : middle;text-align:center;background: antiquewhite;">
                                  <?php
                                    //- Bill qty of collection 
                                    echo $colctn_bilqty = $ttl_bill_qty_1 * $per_qty;
                                  ?>
                                </td>
                                <td style="vertical-align : middle;text-align:center;background: antiquewhite;">
                                  <?php 
                                  //- Bill Amount Of Collection
                                  $colctn_1 = $used_qty;  //- pr approval qty
                                  $colctn_2 = $used_bmamnt; //pr approval amount
                                  $colctn_bill_amount = ($colctn_2/$colctn_1)*$colctn_bilqty;
                                  if(is_nan($colctn_bill_amount))echo '0';
                                  else echo number_format((float)$colctn_bill_amount, 2, '.', '');
                                  
                                  ?>
                                </td>
                                <td style="vertical-align : middle;text-align:center;background: antiquewhite;">
                                  <?php 
                                  //echo $coll_col_qty; //=== collection qty
                                  echo $coll_col_qty_all = $coll_col_qty_1 * $per_qty;
                                  ?>
                                </td>
                                <td style="vertical-align : middle;text-align:center;background: antiquewhite;">
                                  <?php 
                                  //- Collection Amount
                                  $colctn_amnt_1 = $used_qty;  //- pr approval qty
                                  $colctn_amnt_2 = $used_bmamnt; //pr approval amount
                                  $colctn_amount_all = ($colctn_amnt_2/$colctn_amnt_1)*$coll_col_qty_all;
                                  if(is_nan($colctn_amount_all))echo '0';
                                  else echo number_format((float)$colctn_amount_all, 2, '.', '');
                                  
                                  ?>
                                </td>
                                <?php
                                } 
                                if($mt==1){
                                  $bill_qty_ei=0;
                                  $bill_amt_ei=0;
                                  $billprint_ei = mysqli_query($con,"SELECT amt.*,e.EI_inv_no FROM  prj_billprint_ei_dtl e,prj_amt_details_ei amt WHERE e.unique_id=amt.unique_id AND e.bill_type='EI' AND amt.bill_against = '2' AND amt.bms_id='$myobj->bid'");
                                  if(mysqli_num_rows($billprint_ei)>0){
                                    while($bill_ei_fetch=mysqli_fetch_object($billprint_ei)){
                                      
                                      $total_unit_ei=$bill_ei_fetch->total_unit;
                                      $rate_ei=$bill_ei_fetch->rate;
                                      $get_taxamount_ei = $total_unit_ei * $rate_ei ;

                                      if ( $bill_ei_fetch->igst!=0 ) {
                                        $sql_gstslab = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$bill_ei_fetch->igst'");
                                        $fetch_igst = mysqli_fetch_object($sql_gstslab);
                                        $isgt_value = $fetch_igst->intstrate;

                                        $gst_val = ($get_taxamount_ei * $isgt_value / 100) ;
                                      }
                                      
                                      if ( $bill_ei_fetch->cgst!=0 && $bill_ei_fetch->sgst!=0 ) {
                                          $sql_gstslab1 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$bill_ei_fetch->cgst'");
                                          $fetch_cgst = mysqli_fetch_object($sql_gstslab1);
                                          $cgst_value = $fetch_cgst->intstrate;

                                          $sql_gstslab2 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_WS_amt->sgst'");
                                          $fetch_sgst = mysqli_fetch_object($sql_gstslab2);
                                          $sgst_value = $fetch_sgst->intstrate;

                                          $gst_val = ($get_taxamount_ei * ($cgst_value + $sgst_value) / 100) ;
                                      }

                                      $total_amount_ei = $get_taxamount_ei + $gst_val;

                                      $bill_amt_ei=$bill_amt_ei+$total_amount_ei;

                                      $bill_qty_ei=$bill_qty_ei+$total_unit_ei;
                                    }
                                  }
                                  $bill_qty=0;
                                  $bill_amt=0;
                                  //echo "SELECT pamt.*,p.inv_no FROM  prj_billprint p,prj_amt_details pamt WHERE p.unique_id=pamt.unique_id AND pamt.bill_against = '2' AND pamt.bms_id='$myobj->bid'";
                                  $billprint = mysqli_query($con,"SELECT pamt.*,p.inv_no FROM  prj_billprint p,prj_amt_details pamt WHERE p.unique_id=pamt.unique_id AND pamt.bill_against = '2' AND pamt.bms_id='$myobj->bid'");
                                  if(mysqli_num_rows($billprint)>0){
                                    while($bill_fetch=mysqli_fetch_object($billprint)){
                                      $ptotal_unit=$bill_fetch->total_unit;
                                      $prate=$bill_fetch->rate;
                                      $get_taxamount = $ptotal_unit * $prate ;

                                      if ( $bill_fetch->igst!=0 ) {
                                        $sql_gstslab1 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$bill_fetch->igst'");
                                        $fetch_igst1 = mysqli_fetch_object($sql_gstslab1);
                                        $isgt_value1 = $fetch_igst1->intstrate;

                                        $gst_val1 = ($get_taxamount * $isgt_value1 / 100) ;
                                      }
                                      
                                      if ( $bill_fetch->cgst!=0 && $bill_fetch->sgst!=0 ) {
                                          $sql_gstslab3 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$bill_fetch->cgst'");
                                          $fetch_cgst3 = mysqli_fetch_object($sql_gstslab3);
                                          $cgst_value3 = $fetch_cgst3->intstrate;

                                          $sql_gstslab4 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_WS_amt->sgst'");
                                          $fetch_sgst3 = mysqli_fetch_object($sql_gstslab4);
                                          $sgst_value3 = $fetch_sgst3->intstrate;

                                          $gst_val1 = ($get_taxamount * ($cgst_value3 + $sgst_value3) / 100) ;
                                      }

                                      $total_amount = $get_taxamount + $gst_val1;

                                      $bill_amt=$bill_amt+$total_amount;

                                      $bill_qty=$bill_qty+$ptotal_unit;
                                    }
                                  }
                                  $ttl_bill_amt=$bill_amt_ei+$bill_amt;
                                  $ttl_bill_qty=$bill_qty_ei+$bill_qty;
                                  
                                  $coll_col_qty=0;
                                  $coll_col_amt=0;
                                  $coll_collection=mysqli_query($con,"SELECT * FROM coll_collection ORDER BY pay_collec_id ASC");
                                  if(mysqli_num_rows($coll_collection)>0){
                                    While($fetch_coll_col=mysqli_fetch_object($coll_collection)){
                                      $eidetails=mysqli_query($con,"SELECT prj_amt* FROM prj_billprint_ei_dtl prj_ei,prj_amt_details prj_amt WHERE prj_ei.unique_id=prj_amt.unique_id AND prj_amt.bill_against = '2' AND prj_amt.bms_id='$myobj->bid' AND prj_ei.EI_inv_no = '$fetch_coll_col->EI_inv_no'");
                                      if(mysqli_num_rows($eidetails)>0){
                                        while($fetch_eidetails=mysqli_fetch_object($eidetails)){
                                          $col_qty=$fetch_eidetails->total_unit;
                                          $col_amt=$fetch_coll_col->coll_amount;
                                          $coll_col_qty=$coll_col_qty+$col_qty;
                                          $coll_col_amt=$coll_col_amt+$col_amt;
                                        }
                                      }
                                    }
                                  }
                                  ?>
                                  <!-- <td rowspan="<?php //echo $f_row-1; ?>" style="vertical-align : middle;text-align:center;background: antiquewhite;"><?php //echo $ttl_bill_qty;?></td> -->
                                  <!-- <td rowspan="<?php //echo $f_row-1; ?>" style="vertical-align : middle;text-align:center;background: antiquewhite;"><?php //echo number_format((float)$ttl_bill_amt, 2, '.', '');?></td> -->
                                  <!-- <td rowspan="<?php //echo $f_row-1; ?>" style="vertical-align : middle;text-align:center;background: antiquewhite;"><?php //echo $coll_col_qty;?></td> -->
                                  <!-- <td rowspan="<?php //echo $f_row-1; ?>" style="vertical-align : middle;text-align:center;background: antiquewhite;"><?php //echo number_format((float)$coll_col_amt, 2, '.', '');?></td> -->
                                  <?php 
                                } 
                                ?>
                              </tr>
                              <?php 
                              $mtqr1 = mysqli_query($con,"SELECT x.*, y.`material_name`, y.`uom`, y.`id` as mtrid FROM `prj_material_info` x, `prj_material` y WHERE x.`project_id` = $pj AND x.`sub_id` = $spj AND x.`sub_work` = '$nwobj->aid' AND x.`material_name` = y.`id` LIMIT 1,$mlti");
                              while($ftqry = mysqli_fetch_object($mtqr1)){ 
                                ?>
                                <tr>
                                  <td><?php echo $ftqry->material_name; ?></td>
                                  <td><?php echo $ftqry->uom; ?></td>
                                  <td>
                                    <?php 
                                    /*if($ftqry->qty != '' ){ $qtn = $ftqry->qty; echo round($qtn,2); }else{$qtn = '0'; echo $qtn;} */
                                    if($ftqry->qty != '' ){ 
                                      $qtn = $ftqry->qty; 
                                      echo round($qtn,2); 
                                      $per_qty = $ftqry->qty;
                                    }else{
                                      $per_qty = 0;
                                      $qtn = '0'; 
                                      echo $qtn;
                                    } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php
                                    $pjd = $_GET['pid'];
                                    $unt = mysqli_query($con,"SELECT SUM(y.`qty`) as tunit FROM `prj_order` x, `prj_order_add` y WHERE x.`id` = $pjd AND x.`unique_id` = y.`unique_id`");
                                    $funt = mysqli_fetch_object($unt);
                                    $unty = $funt->tunit;
                                    echo $unty;
                                    ?>
                                  </td>
                                  <td>
                                    <?php
                                    $vrty = $ftqry->qty * $unty;
                                    if(isset($vrty)){
                                    $total = round($vrty,2); 
                                    }else{
                                    $total = 0;
                                    }

                                    echo $total;
                                    ?>
                                  </td>
                                  <td> <?php echo $total*$ftqry->per_pc ?> </td>
                                  <td style="vertical-align : middle;text-align:center;background: #c8e99c;">
                                    <?php
                                    ///- PR APPROVAL QUANTITY 
                                    $chek_pr_qty=mysqli_query($con,"SELECT SUM(y.`final_qty`) as total_qty FROM prj_requisition x,prj_requisition_bom y, prj_req_approval z WHERE x.`project_name`='$pid' and x.`sp_id`='$spid' AND x.`sub_work`='$nwobj->aid' AND y.`material_name`='$ftqry->mtrid'  and z.`approve`='1' and x.`unique_id`=z.`unique_id` and x.`project_type`='EPC' AND x.`req_type`!='Additional' AND x.`unique_id`=y.`unique_id`");
                                    if($chek_pr_qty->num_rows > 0){
                                      $check_row = mysqli_fetch_object($chek_pr_qty);
                                      $check_useqty=$check_row->total_qty;
                                    }else{
                                      $check_useqty=0;
                                    }
                                    //-get total available cancle and close qty of material--

                                    $check_clos_cncl = mysqli_query($con,"SELECT SUM(`qty`) AS totl_clos_cncl FROM `prj_requisition_cnls_clos` WHERE `prj_id`='$pid' AND `subprj_id`='$spid' AND `sub_bms_id`='$nwobj->aid' AND `material_id`='$ftqry->mtrid' AND `req_type`!='Additional' AND `po_status` IN('0','4')");
                                    if(mysqli_num_rows($check_clos_cncl) > 0){
                                    $ftch_clos_cncl = mysqli_fetch_object($check_clos_cncl);
                                    $clos_cncl = $ftch_clos_cncl->totl_clos_cncl;
                                    }else{
                                    $clos_cncl = 0;
                                    }
                                    echo $used_qty = $check_useqty-$clos_cncl; 
                                    ?>
                                  </td>
                                  <td style="vertical-align : middle;text-align:center;background: #c8e99c;">
                                    <?php 
                                    //- PR APPROVAL BMS AMOUNT 
                                    $pr_bmsamnt=mysqli_query($con,"SELECT SUM(y.`total_value`) AS total_bmsamunt FROM prj_requisition x,prj_requisition_bom y, prj_req_approval z WHERE x.`project_name`='$pid' AND x.`sp_id`='$spid' AND x.`sub_work`='$nwobj->aid' AND y.`material_name`='$ftqry->mtrid'  AND z.`approve`='1' AND x.`unique_id`=z.`unique_id` AND x.`project_type`='EPC' AND x.`req_type`!='Additional' AND x.`unique_id`=y.`unique_id`");
                                    if($pr_bmsamnt->num_rows > 0){
                                      $ftch_pr_bmsamnt = mysqli_fetch_object($pr_bmsamnt);
                                      $used_pr_bmsamnt=$ftch_pr_bmsamnt->total_bmsamunt;
                                    }else{
                                      $used_pr_bmsamnt = 0;
                                    }
                                    //-get total available cancle and close Total bms amount of material--

                                    $getcloscncl_bmamnt = mysqli_query($con,"SELECT SUM(`total_value`) AS totl_closcncl_bmamnt FROM `prj_requisition_cnls_clos` WHERE `prj_id`='$pid' AND `subprj_id`='$spid' AND `sub_bms_id`='$nwobj->aid' AND `material_id`='$ftqry->mtrid' AND `req_type`!='Additional' AND `po_status` IN('0','4')");
                                    if(mysqli_num_rows($getcloscncl_bmamnt) > 0){
                                    $ftch_closcncl_bmamnt = mysqli_fetch_object($getcloscncl_bmamnt);
                                    $closcncl_bmamnt = $ftch_closcncl_bmamnt->totl_closcncl_bmamnt;
                                    }else{
                                    $closcncl_bmamnt = 0;
                                    }
                                    $used_bmamnt = $used_pr_bmsamnt-$closcncl_bmamnt; 
                                    echo "Rs. " . number_format($used_bmamnt, 2);
                                    ?>
                                  </td>
                                  <td style="vertical-align : middle;text-align:center;background: #e7d7d9;">
                                    <?php
                                    //- get PO quantity
                                    
                                    $ttlPOQty = 0; 
                                    $qry14 = mysqli_query($con, "SELECT SUM(y.`qty`) AS `po_qty` FROM `prj_po_order` a LEFT JOIN `prj_quote_material_vitual_table` y ON a.`unique_id`=y.`unique_id` 
                                    LEFT JOIN `prj_quotation_material` z ON (y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid`) 
                                    LEFT JOIN `prj_requisition` x ON y.`pr_no` = x.`reqno` 
                                    WHERE a.`status`='1' AND x.`req_type`!='Additional' AND a.`follow_up_status` NOT IN('4', '8') AND x.`project_name`='$pid' AND x.`sp_id` = '$spid' AND x.`sub_work` = '$nwobj->aid' AND y.`material_id` = '$ftqry->mtrid' GROUP BY y.`pr_no` ");
                                    
                                    while($ftc14 = mysqli_fetch_object($qry14)){
                                      $ttlPOQty = $ttlPOQty + $ftc14->po_qty;
                                    }
                                    echo $ttlPOQty;

                                    ?>
                                  </td>
                                  <td style="vertical-align : middle;text-align:center;background: #e7d7d9;">
                                    <?php 
                                    //- get PO Amount
                                    $totlPOAmnt = 0;
                                    $qry15 = mysqli_query($con, "SELECT SUM(z.`total_amount`) AS PoAmnt FROM `prj_po_order` a LEFT JOIN `prj_quote_material_vitual_table` y ON a.`unique_id`=y.`unique_id` 
                                    LEFT JOIN `prj_quotation_material` z ON (y.`unique_id` = z.`unique_id` AND y.`material_id` = z.`matid`) 
                                    LEFT JOIN `prj_requisition` x ON y.`pr_no` = x.`reqno` 
                                    WHERE a.`status`='1' AND x.`req_type`!='Additional' AND a.`follow_up_status` NOT IN('4', '8') AND x.`project_name`='$pid' AND x.`sp_id` = '$spid' AND x.`sub_work` = '$nwobj->aid' AND y.`material_id` = '$ftqry->mtrid' GROUP BY y.`pr_no` ");

                                    while($ftc15 = mysqli_fetch_object($qry15)){
                                      $totlPOAmnt += $ftc15->PoAmnt;
                                    }
                                    /*if($ftc15->PoAmnt!=''){
                                      $totlPOAmnt = $ftc15->PoAmnt;
                                      echo "Rs. " . round($totlPOAmnt, 2);
                                    }else{
                                      $totlPOAmnt = 0; 
                                      echo "Rs. " . round($totlPOAmnt, 2);
                                    }*/
                                    echo "Rs. " . number_format($totlPOAmnt, 2);
                                    ?>
                                  </td>
                                  <td style="vertical-align : middle;text-align:center;background: #e7d7d9;">
                                    <?php
                                    //- get dispatched Qty
                                    $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE  x.`mrn_id` = a.`id`  AND a.mrn_status = '3' AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$spid' AND y.`sub_work` = '$nwobj->aid' AND x.`mrn_mat_id` = '$ftqry->mtrid'");
                                    if (mysqli_num_rows($qry6) > 0){
                                      $invs = array();                        
                                      while($fetchs = mysqli_fetch_object($qry6)){
                                        array_push($invs, $fetchs->mrn_id);
                                      } 
                                      $invs = implode(",", $invs);
                                      $qryinvs = 'AND b.`id` NOT IN ('.$invs.')';

                                      $qry7 = mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as `all_shrt` FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE  x.`mrn_id` = a.`id` AND y.`reqno` = x.`pr_no` AND y.`sp_id` = '$spid' AND y.`sub_work` = '$nwobj->aid' AND x.`mrn_mat_id` = '$ftqry->mtrid'");
                                      $row2 = mysqli_fetch_object($qry7);

                                      $tot_shrt1 = $row2->all_shrt;
                                    }else{
                                      $tot_shrt1 = 0;
                                      $qryinvs = '';
                                    }
                                    $qrt8 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x WHERE a.`status`='1' AND b.`status` = '1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND x.`reqno` = y.`pr_no` AND x.`req_type`!='Additional' AND x.`sp_id` = '$spid' AND x.`sub_work` = '$nwobj->aid' AND y.`matrl_id_pr` = '$ftqry->mtrid' $qryinvs");
                                    $ftc8 = mysqli_fetch_object($qrt8);

                                    //echo $tot_recv1 = $ftc8->dsq + $tot_shrt1;  // dispatched Qty
                                    echo $tot_recv1 = $ftc8->dsq;  // dispatched Qty
                                    
                                    ?>
                                  </td>
                                  <td style="vertical-align : middle;text-align:center;background: #e7d7d9;"> 
                                    <?php
                                    // - get dispatched amount
                                    $qrt7 = mysqli_query($con,"SELECT y.`ref_po_no` FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a, `prj_requisition` x WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND x.`reqno` = y.`pr_no` AND x.`req_type`!='Additional' AND x.`project_name`='$pid' AND x.`sp_id` = '$spid' AND x.`sub_work` = '$nwobj->aid' AND y.`matrl_id_pr` = '$ftqry->mtrid' GROUP BY y.`unique_id`,IF(y.`ref_inv_no` != '', y.`ref_inv_no`,'')");
                                    $pos = array();
                                    while($ftc7 = mysqli_fetch_object($qrt7)){
                                      array_push($pos, $ftc7->ref_po_no);
                                    }
                                    $pos = implode(",", $pos);

                                    // Access the returned values of dispatched qty , mrn received qty, dispatched amount

                                    $get_all_dtls_purchase = amountCalcultion_dispatchamunt($con, $pid, $spid, $nwobj->aid, $pos, $ftqry->mtrid); 

                                    $total_dispatched_amount = $get_all_dtls_purchase['total_dispatched_amount'];
                                    //$total_dispatched_qty = $get_all_dtls_purchase['total_dispatched_qty'];
                                    //$mrn_received_qty = $get_all_dtls_purchase['mrn_received_qty']; //- MRN received Amount

                                    echo " Rs " .number_format($total_dispatched_amount, 2);
                                    ?> 
                                  </td>
                                  <td style="vertical-align : middle;text-align:center;background: #e7d7d9;">
                                    <?php 
                                      //echo $mrn_received_qty; //- MRN received Amount 

                                      $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE  x.`mrn_id` = a.`id`  AND a.mrn_status = '3' AND y.`reqno` = x.`pr_no` AND y.`req_type`!='Additional' AND y.`sp_id` = '$spid' AND y.`sub_work` = '$nwobj->aid' AND x.`mrn_mat_id` = '$ftqry->mtrid'");
                                      if (mysqli_num_rows($qry6) > 0){

                                        $qry7 = mysqli_query($con,"SELECT SUM(x.`mrn_qty_recv`) as `all_shrt` FROM `prj_shot_mrn_pr` x, `prj_mrn` a, `prj_requisition` y  WHERE  x.`mrn_id` = a.`id` AND y.`reqno` = x.`pr_no` AND y.`req_type`!='Additional' AND y.`sp_id` = '$spid' AND y.`sub_work` = '$nwobj->aid' AND x.`mrn_mat_id` = '$ftqry->mtrid'");
                                        $row2 = mysqli_fetch_object($qry7); 

                                        echo $Mrn_Received_Qty = $row2->all_shrt;
                                      }else{
                                        $tot_shrt1 = 0;
                                        $qryinvs = '';
                                                      
                                        $qrt8 = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dsq FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b, `prj_requisition` x WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND x.`reqno` = y.`pr_no` AND x.`req_type`!='Additional' AND x.`sp_id` = '$spid' AND x.`sub_work` = '$nwobj->aid' AND y.`matrl_id_pr` = '$ftqry->mtrid' $qryinvs");
                                        $ftc8 = mysqli_fetch_object($qrt8);
                                        echo $Mrn_Received_Qty = $ftc8->dsq;
                                      }
                                    ?>

                                  </td>
                                  <td style="vertical-align : middle;text-align:center;background: #e7d7d9;">
                                    <?php echo $tot_recv1; //- Invoice Amount ?>
                                  </td>
                                  <td style="vertical-align : middle;text-align:center;background: antiquewhite;">
                                    <?php 
                                      //echo $ttl_bill_qty; //- Bill qty of collection 
                                      echo $colctn_bilqty = $ttl_bill_qty_1 * $per_qty;
                                    ?>
                                  </td>
                                  <td style="vertical-align : middle;text-align:center;background: antiquewhite;">
                                    <?php 
                                    //- Bill Amount Of Collection
                                    $colctn_1 = $used_qty;  //- pr approval qty
                                    $colctn_2 = $used_bmamnt; //pr approval amount
                                    $colctn_bill_amount = ($colctn_2/$colctn_1)*$colctn_bilqty;
                                    if(is_nan($colctn_bill_amount))echo '0';
                                    else echo number_format((float)$colctn_bill_amount, 2, '.', '');
                                    ?>
                                  </td>
                                  <td style="vertical-align : middle;text-align:center;background: antiquewhite;">
                                    <?php 
                                    //echo $coll_col_qty; //=== collection qty
                                    echo $coll_col_qty_all = $coll_col_qty_1 * $per_qty;
                                    ?>
                                  </td>
                                  <td style="vertical-align : middle;text-align:center;background: antiquewhite;">
                                    <?php 
                                    //- Collection Amount
                                    $colctn_amnt_1 = $used_qty;  //- pr approval qty
                                    $colctn_amnt_2 = $used_bmamnt; //pr approval amount
                                    $colctn_amount_all = ($colctn_amnt_2/$colctn_amnt_1)*$coll_col_qty_all;
                                    if(is_nan($colctn_amount_all))echo '0';
                                    else echo number_format((float)$colctn_amount_all, 2, '.', '');
                                    
                                    ?>
                                  </td>
                                </tr>
                                <?php 
                              } 
                            }else{
                              ?>
                              <tr>
                                <td rowspan="<?php echo $mlti; ?>" style="vertical-align : middle;text-align:center;background: aliceblue;"><?php echo "<b>" .$nwobj->sub_bms."</b>"; ?></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td style="vertical-align : middle;text-align:center;background: #c8e99c;"></td>
                                <td style="vertical-align : middle;text-align:center;background: #c8e99c;"></td>
                                <td style="vertical-align : middle;text-align:center;background: #e7d7d9;"></td>
                                <td style="vertical-align : middle;text-align:center;background: #e7d7d9;"></td>
                                <td style="vertical-align : middle;text-align:center;background: #e7d7d9;"></td>
                                <td style="vertical-align : middle;text-align:center;background: #e7d7d9;"></td>
                                <td style="vertical-align : middle;text-align:center;background: #e7d7d9;"></td>
                                <td style="vertical-align : middle;text-align:center;background: #e7d7d9;"></td>
                                <td style="vertical-align : middle;text-align:center;background: antiquewhite;"></td>
                                <td style="vertical-align : middle;text-align:center;background: antiquewhite;"></td>
                                <td style="vertical-align : middle;text-align:center;background: antiquewhite;"></td>
                                <td style="vertical-align : middle;text-align:center;background: antiquewhite;"></td>
                                <?php
                                if($mt==1){
                                  $bill_qty_ei=0;
                                  $bill_amt_ei=0;
                                  $billprint_ei = mysqli_query($con,"SELECT amt.*,e.EI_inv_no FROM  prj_billprint_ei_dtl e,prj_amt_details_ei amt WHERE e.unique_id=amt.unique_id AND e.bill_type='EI' AND amt.bill_against = '2' AND amt.bms_id='$myobj->bid'");
                                  if(mysqli_num_rows($billprint_ei)>0){
                                    while($bill_ei_fetch=mysqli_fetch_object($billprint_ei)){
                                      
                                      $total_unit_ei=$bill_ei_fetch->total_unit;
                                      $rate_ei=$bill_ei_fetch->rate;
                                      $get_taxamount_ei = $total_unit_ei * $rate_ei ;

                                      if ( $bill_ei_fetch->igst!=0 ) {
                                        $sql_gstslab = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$bill_ei_fetch->igst'");
                                        $fetch_igst = mysqli_fetch_object($sql_gstslab);
                                        $isgt_value = $fetch_igst->intstrate;

                                        $gst_val = ($get_taxamount_ei * $isgt_value / 100) ;
                                      }
                                      
                                      if ( $bill_ei_fetch->cgst!=0 && $bill_ei_fetch->sgst!=0 ) {
                                          $sql_gstslab1 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$bill_ei_fetch->cgst'");
                                          $fetch_cgst = mysqli_fetch_object($sql_gstslab1);
                                          $cgst_value = $fetch_cgst->intstrate;

                                          $sql_gstslab2 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_WS_amt->sgst'");
                                          $fetch_sgst = mysqli_fetch_object($sql_gstslab2);
                                          $sgst_value = $fetch_sgst->intstrate;

                                          $gst_val = ($get_taxamount_ei * ($cgst_value + $sgst_value) / 100) ;
                                      }

                                      $total_amount_ei = $get_taxamount_ei + $gst_val;

                                      $bill_amt_ei=$bill_amt_ei+$total_amount_ei;

                                      $bill_qty_ei=$bill_qty_ei+$total_unit_ei;
                                    }
                                  }
                                  $bill_qty=0;
                                  $bill_amt=0;
                                  $billprint = mysqli_query($con,"SELECT pamt.*,p.inv_no FROM  prj_billprint p,prj_amt_details pamt WHERE p.unique_id=pamt.unique_id AND pamt.bill_against == '2' AND pamt.bms_id='$myobj->bid'");
                                  if(mysqli_num_rows($billprint)>0){
                                    while($bill_fetch=mysqli_fetch_object($billprint)){
                                      $ptotal_unit=$bill_fetch->total_unit;
                                      $prate=$bill_fetch->rate;
                                      $get_taxamount = $ptotal_unit * $prate ;

                                      if ( $bill_fetch->igst!=0 ) {
                                        $sql_gstslab1 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$bill_fetch->igst'");
                                        $fetch_igst1 = mysqli_fetch_object($sql_gstslab1);
                                        $isgt_value1 = $fetch_igst1->intstrate;

                                        $gst_val1 = ($get_taxamount * $isgt_value1 / 100) ;
                                      }
                                      
                                      if ( $bill_fetch->cgst!=0 && $bill_fetch->sgst!=0 ) {
                                          $sql_gstslab3 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$bill_fetch->cgst'");
                                          $fetch_cgst3 = mysqli_fetch_object($sql_gstslab3);
                                          $cgst_value3 = $fetch_cgst3->intstrate;

                                          $sql_gstslab4 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_WS_amt->sgst'");
                                          $fetch_sgst3 = mysqli_fetch_object($sql_gstslab4);
                                          $sgst_value3 = $fetch_sgst3->intstrate;

                                          $gst_val1 = ($get_taxamount * ($cgst_value3 + $sgst_value3) / 100) ;
                                      }

                                      $total_amount = $get_taxamount + $gst_val1;

                                      $bill_amt=$bill_amt+$total_amount_ei;

                                      $bill_qty=$bill_qty+$ptotal_unit;
                                    }
                                  }
                                  $ttl_bill_amt=$bill_amt_ei+$bill_amt;
                                  $ttl_bill_qty=$bill_qty_ei+$bill_qty;
                                  
                                  $coll_col_qty=0;
                                  $coll_col_amt=0;
                                  $coll_collection=mysqli_query($con,"SELECT * FROM coll_collection ORDER BY pay_collec_id ASC");
                                  if(mysqli_num_rows($coll_collection)>0){
                                    While($fetch_coll_col=mysqli_fetch_object($coll_collection)){
                                      $eidetails=mysqli_query($con,"SELECT prj_amt* FROM prj_billprint_ei_dtl prj_ei,prj_amt_details prj_amt WHERE prj_ei.unique_id=prj_amt.unique_id AND prj_amt.bill_against = '2' AND prj_amt.bms_id='$myobj->bid' AND prj_ei.EI_inv_no = '$fetch_coll_col->EI_inv_no'");
                                      if(mysqli_num_rows($eidetails)>0){
                                        while($fetch_eidetails=mysqli_fetch_object($eidetails)){
                                          $col_qty=$fetch_eidetails->total_unit;
                                          $col_amt=$fetch_coll_col->coll_amount;
                                          $coll_col_qty=$coll_col_qty+$col_qty;
                                          $coll_col_amt=$coll_col_amt+$col_amt;
                                        }
                                      }
                                    }
                                  }
                                ?>
                                <!-- <td rowspan="<?php //echo $f_row-1; ?>" style="vertical-align : middle;text-align:center;background: antiquewhite;"><?php //echo $ttl_bill_qty;?></td> -->
                                <!-- <td rowspan="<?php //echo $f_row-1; ?>" style="vertical-align : middle;text-align:center;background: antiquewhite;"><?php //echo number_format((float)$ttl_bill_amt, 2, '.', '');?></td> -->

                                <!-- <td rowspan="<?php //echo $f_row-1; ?>" style="vertical-align : middle;text-align:center;background: antiquewhite;"><?php //echo $coll_col_qty;?></td> -->
                                <!-- <td rowspan="<?php //echo $f_row-1; ?>" style="vertical-align : middle;text-align:center;background: antiquewhite;"><?php //echo number_format((float)$coll_col_amt, 2, '.', '');?></td> -->
                                <?php } ?>
                              </tr>
                              <?php 
                            } 
                            $mt++;
                          } 
                        }else{
                          ?>
                          <tr>
                            <td style="vertical-align : middle;text-align:center;"><?php echo $i; ?></td>
                            <td style="vertical-align : middle;text-align:center;background: antiquewhite;"><?php echo "<b>" .$myobj->bms_supply."</b>"; ?></td>
                            <td style="vertical-align : middle;text-align:center;background: aliceblue;"></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td style="vertical-align : middle;text-align:center;background: #c8e99c;"></td>
                            <td style="vertical-align : middle;text-align:center;background: #c8e99c;"></td>
                            <td style="vertical-align : middle;text-align:center;background: #e7d7d9;"></td>
                            <td style="vertical-align : middle;text-align:center;background: #e7d7d9;"></td>
                            <td style="vertical-align : middle;text-align:center;background: #e7d7d9;"></td>
                            <td style="vertical-align : middle;text-align:center;background: #e7d7d9;"></td>
                            <td style="vertical-align : middle;text-align:center;background: #e7d7d9;"></td>
                            <td style="vertical-align : middle;text-align:center;background: #e7d7d9;"></td>
                            <td style="vertical-align : middle;text-align:center;background: antiquewhite;"></td>
                            <td style="vertical-align : middle;text-align:center;background: antiquewhite;"></td>
                            <td style="vertical-align : middle;text-align:center;background: antiquewhite;"></td>
                            <td style="vertical-align : middle;text-align:center;background: antiquewhite;"></td>
                            <?php 
                            $per_qty = 0;
                            $ttl_bill_qty=0;
                            $ttl_bill_amt=0;
                            $coll_col_qty=0;
                            $coll_col_amt=0;
                            ?>
                            <!-- <td rowspan="<?php //echo $bms_r-1; ?>" style="vertical-align : middle;text-align:center;background: antiquewhite;"><?php //echo $ttl_bill_qty;?></td> -->
                            <!-- <td rowspan="<?php //echo $bms_r-1; ?>" style="vertical-align : middle;text-align:center;background: antiquewhite;"><?php //echo number_format((float)$ttl_bill_amt, 2, '.', '');?></td> -->

                            <!-- <td rowspan="<?php //echo $bms_r-1; ?>" style="vertical-align : middle;text-align:center;background: antiquewhite;"><?php //echo $coll_col_qty;?></td> -->
                            <!-- <td rowspan="<?php //echo $bms_r-1; ?>" style="vertical-align : middle;text-align:center;background: antiquewhite;"><?php //echo number_format((float)$coll_col_amt, 2, '.', '');?></td> -->
                          </tr>
                          <?php 
                        }
                        $i++; 
                      }
                      ?>

                    </tbody>
                  </table>
                </div><!-- /.table-responsive -->
              </div>
            </div>
            <!-----search table data end------->
          </div>
        </div>
      </div>
      
    </section>
  </div>

<?php require_once('../../new_footer.php'); ?>
<script>
  function get_excelpdf(option){
    var pro_id = $('#pid').val();
    var sub_id = $('#spid').val();
      if(option ==2){
        var dwnld_type = 'dwnld_excel';
      window.location.replace("bom_in_excel.php?dwnld_type=" + dwnld_type + "& pro_id=" + pro_id + "& sub_id=" + sub_id);
      }
   }
</script> 