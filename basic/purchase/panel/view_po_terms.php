<?php require_once('../../auth.php'); ?>
<!-- ../authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>
<?php require_once ('../../new_header.php'); ?>
<title>PO Terms Details: Suryam Group</title>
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
   #pro_id th.sorting:after, #pro_id th.sorting.asc:after, #pro_id th.sorting.desc:after {                 
        float: none;
        font-family: "Font Awesome 6 Pro";
        color: rgba(50,50,50,.5);
        margin-left: 0.5em;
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
   display: table-cell;
   }
   /**.table_column_filter */
   .table_column_filter .toggles input {
   margin: 0;
   margin-right: 10px;
   }
   .table_column_filter .toggles span {
   font-size: 12px;
   }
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
   .pagination1 > li {
   float:left;
   list-style-type: none;
   cursor: pointer;
   }
    .pagination1>span>a{
        position:relative;
        float:left;
        padding:6px 12px;
        margin-left:-1px;
        line-height:1.42857143;
        color:#337ab7;
        text-decoration:none;
        background-color:#fff;
        border:1px solid #ddd;
        cursor: pointer;
     }
      .pagination1>span>a:focus,.pagination1>span>a:hover{
         color:#23527c;
         background-color:#eee;
         border-color:#ddd
      }
      .pagination1>span>a.active,.pagination1>span>a.active:focus,.pagination1>span>a.active:hover{
         z-index:2;
         color:#fff;
         cursor:default;
         background-color:#337ab7;
         border-color:#337ab7
      }
      /*table sticky Deenabandhu*/
   table thead{
    position: sticky;
    top: 50px;
    z-index: 999;
    background: #f9f9f9;
   }
   .table-responsive {
      overflow-x: unset;
      }
     @media (min-width: 320px) and (max-width: 767px){
        table thead{
        position: sticky;
        top: 0px;
        z-index: 999;
        background: #f9f9f9;
       }
    }
/*table sticky End*/
</style>
<?php

    if (isset($_GET['po_id'])) { // This one for Approval 

     
        
        $uid = $_GET['po_id'];
        $approved_by = $_SESSION['ERP_SESS_ID'];
        $appupd = mysqli_query($con,"UPDATE `prj_quotation` SET `approve` = '1', `approved_by` = '$approved_by' WHERE `quote_no` =".$uid);
        $msg_po = "PO Generated Successfully.";

        $terms = mysqli_query($con,"UPDATE `pur_po_terms` SET `po_flag` = '1' WHERE `quotn_id` =".$uid);

        

        $sel = mysqli_query($con, "SELECT * FROM `prj_quotation` WHERE `quote_no` = '$uid'");
        $ftch = mysqli_fetch_object($sel);
        $sel1 = mysqli_query($con, "SELECT `currency` FROM `pur_po_terms` WHERE `quotn_id` = '$uid'");
        $ftch1 = mysqli_fetch_object($sel1);


  $ptrm_type = $ftch->ptrm_type;
        $unique_id = $ftch->unique_id;
        $po_type = $ftch->po_type;
      
        $quote_no = $ftch->quote_no;
        $rfq_no = $ftch->rfq_no;
        $prj_id = $ftch->prj_id;
        $sp_id = $ftch->sp_id;
        $org_id = $ftch->org_id;

        

                 $last_id_qry = mysqli_query($con,"SELECT `po_no` FROM `prj_po_order` WHERE `org_id` ='$org_id' order by `id` DESC limit 1;");
      $count = mysqli_num_rows($last_id_qry);
         if( $org_id == '1') {                              
        if($count >= 1 ) {
          $get_last_id = mysqli_fetch_object($last_id_qry);
          $req_auto_id = $get_last_id->po_no;
          $get_last = explode("/", $req_auto_id);
          $inc_id= $get_last[1]+1;
        } else {
            $inc_id = '1321';
          }
        $po_no = 'A/'.$inc_id;
}else if($org_id == '2'){
          if($count >= 1 ){
            $get_last_id = mysqli_fetch_object($last_id_qry);

          $req_auto_id = $get_last_id->po_no;
          $get_last = explode("/", $req_auto_id);
             $inc_id= $get_last[1]+1;
        } else {
            $inc_id = '2404';
          }
          $po_no = 'B/'.$inc_id;
} else if($org_id == '4'){
        if($count >= 1 ){
            $get_last_id = mysqli_fetch_object($last_id_qry);

          $req_auto_id = $get_last_id->po_no;
          $get_last = explode("/", $req_auto_id);
             $inc_id= $get_last[1]+1;
        } else {
            $inc_id = '1';
          }
          $po_no = 'C/'.$inc_id;
} else if($org_id == '5'){
        if($count >= 1 ){
            $get_last_id = mysqli_fetch_object($last_id_qry);

          $req_auto_id = $get_last_id->po_no;
          $get_last = explode("/", $req_auto_id);
             $inc_id= $get_last[1]+1;
        } else {
            $inc_id = '1';
          }
          $po_no = 'E/'.$inc_id;
} else{
    if($count >= 1 ){
            $get_last_id = mysqli_fetch_object($last_id_qry);

          $req_auto_id = $get_last_id->po_no;
          $get_last = explode("/", $req_auto_id);
             $inc_id= $get_last[1]+1;
        } else {
            $inc_id = '1';
          }
          foreach(range('A','Z') as $key => $v){
    if($org_id==$key+1){ $po_no = $v.'/'.$inc_id; }
}
           

    
 
          
}

      
        $gst_no = $ftch->gst_no;
        
        if(!$ftch->project_contact==''){
              $project_contact = $ftch->project_contact;
            } else{
             $project_contact = 0;
            }
        $phone_no = $ftch->phone_no;
        $mail_id = $ftch->mail_id;
        $supl_name = $ftch->supl_name;
        $supl_address = $ftch->supl_address;
        $supl_gst = $ftch->supl_gst;
        $supl_mail = $ftch->supl_mail;
        $supl_contact = $ftch->supl_contact;
        $bill_addrss_id = $ftch->bill_addrss_id;
        $ship_org_id = $ftch->ship_org_id;
        $ship_addrss_id = $ftch->ship_addrss_id;
        $dist_id = $ftch->dist_id;
        $address = $ftch->address;
        $rfrnce = addslashes($ftch->rfrnce);
        $rspn_prsn_id = $ftch->rspn_prsn_id;
        $rspnbl_cntct_no = $ftch->rspnbl_cntct_no;
        $rspnbl_cntct_altrnt = $ftch->rspnbl_cntct_altrnt;
        $transport_rate = $ftch->transport_rate;
        $transport_gst_rate = $ftch->transport_gst_rate;
        $transport_amount = $ftch->transport_amount;
        $transport_gst_amount = $ftch->transport_gst_amount;
        $transport_total = $ftch->transport_total;
        $inspection_rate = $ftch->inspection_rate;
        $inspection_gst_rate = $ftch->inspection_gst_rate;
        $inspection_amount = $ftch->inspection_amount;
        $inspection_gst_amount = $ftch->inspection_gst_amount;
        $inspection_total = $ftch->inspection_total;
        $tcs_rate = $ftch->tcs_rate;
        $tcs_type = $ftch->tcs_type;
        $tcs_total = $ftch->tcs_total;
        $inspection_total = $ftch->inspection_total;
        $total_sum_amount = $ftch->total_sum_amount;
        $total_sum_gst = $ftch->total_sum_gst;
        $total_sum_all = $ftch->total_sum_all;
        $warranty = $ftch->warranty;
        $other_terms = addslashes($ftch->other_terms);
        $delivery_schedule = $ftch->delivery_schedule;
        $created_on = date('Y-m-d H:i:s');
        $approve = $ftch->approve;
        $approved_by = $_SESSION['ERP_SESS_ID'];
        $status = $ftch->status;
        $follow_up_status = '7';
        $currency_id = $ftch1->currency;
        $insQuery = mysqli_query($con,"INSERT INTO `prj_po_order`(`ptrm_type`,`unique_id`, `po_type`, `po_no`, `quote_no`, `rfq_no`, `prj_id`,`sp_id`, `org_id`, `gst_no`, `project_contact`, `phone_no`, `mail_id`, `supl_name`, `supl_address`, `supl_gst`, `supl_mail`, `supl_contact`, `bill_addrss_id`,`ship_org_id` ,`ship_addrss_id`,`dist_id`,`address`,`rfrnce`,`rspn_prsn_id`,`rspnbl_cntct_no`,`rspnbl_cntct_altrnt`, `currency`, `transport_rate`, `transport_gst_rate`, `transport_amount`, `transport_gst_amount`, `transport_total`, `inspection_rate`, `inspection_gst_rate`, `inspection_amount`, `inspection_gst_amount`, `inspection_total`, `tcs_type`, `tcs_rate`, `tcs_total`, `total_sum_amount`, `total_sum_gst`, `total_sum_all`, `warranty`, `other_terms`, `delivery_schedule`, `created_on`, `approve`, `approved_by`,`uploaded_by`,`po_attachment`,`po_acceptance_status`,`apprval_flag`,`accepted_by`,`accepted_email`,`accepted_phone`,`remark`,`followup_dte`, `follow_up_status`,`nxt_fllwp_dte`,`complt_dte`,`status`) VALUES ('$ptrm_type','$unique_id', '$po_type', '$po_no', '$quote_no', '$rfq_no', '$prj_id','$sp_id', '$org_id', '$gst_no', '$project_contact', '$phone_no', '$mail_id', '$supl_name', '$supl_address', '$supl_gst', '$supl_mail', '$supl_contact', '$bill_addrss_id','$ship_org_id' ,'$ship_addrss_id','$dist_id','$address','$rfrnce','$rspn_prsn_id','$rspnbl_cntct_no','$rspnbl_cntct_altrnt', '$currency_id', '$transport_rate', '$transport_gst_rate', '$transport_amount', '$transport_gst_amount', '$transport_total', '$inspection_rate', '$inspection_gst_rate', '$inspection_amount', '$inspection_gst_amount', '$inspection_total','$tcs_type', '$tcs_rate', '$tcs_total', '$total_sum_amount', '$total_sum_gst', '$total_sum_all', '$warranty', '$other_terms', '$delivery_schedule', '$created_on', '$approve', '$approved_by','','','11','0','0','','','','0000-00-00', '$follow_up_status','0000-00-00','0000-00-00','$status')");


        $supupd = mysqli_query($con,"UPDATE `prj_supplier` SET `status` = '1' WHERE `id` =".$supl_name);
        include_once('pogenrtdntfcn.php');    ?>

<script type="text/javascript">
    window.setTimeout(function () { 
        window.location = 'view_po_terms.php';
    }, 1000); 
  
</script>
<?php  }
?>
<div id="page-wrapper">
   <section class="top-sec">
      <form name="search" method="post" action="potermdownld_reprt.php">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
            <div class="panel tabbed-panel panel-info">
               <div class="panel-heading clearfix p-0">
                <div class="col-lg-12 col-md-12 col-sm-6 col-xs-12">
                     <h5 class="fw-bolder m-0 pt-1 text-center">PO TERMS DETAILS</h5>
                  </div>
                  <div class="col-lg-7 col-md-7 col-sm-6 col-xs-12 pull-left px-2">
                     <?php $result1_qry = mysqli_query($con, "SELECT x.`id` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND b.`po_term_type` = '0'");
                              $cnt_res1 =mysqli_num_rows($result1_qry);



                              

        $result2_qry = mysqli_query($con, "SELECT x.`id` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND b.`po_term_type` = '0' AND x.`recheck_flag` = '1'");
        $cnt_res2 =mysqli_num_rows($result2_qry);
     


        $result3_qry = mysqli_query($con, "SELECT x.`id` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND b.`po_term_type` = '0' AND x.`status` = '0'");
        $cnt_res3 =mysqli_num_rows($result3_qry);

        $result4_qry = mysqli_query($con, "SELECT x.`id` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND b.`po_term_type` = '0' AND x.`recheck_flag` = '0' AND x.`hold_flag` = '0' AND  x.`status` = '1' AND x.`final_approve` NOT IN ('1')");
        $cnt_res4 =mysqli_num_rows($result4_qry);

        $result5_qry = mysqli_query($con, "SELECT x.`id` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND b.`po_term_type` = '0' AND x.`final_approve` IN ('1')");
        $cnt_res5 =mysqli_num_rows($result5_qry);

        $result6_qry = mysqli_query($con, "SELECT x.`id` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND b.`po_term_type` = '0' AND x.`hold_flag` = '1'");
        $cnt_res6 =mysqli_num_rows($result6_qry);

         
            
                              ?>
                     <ul class="nav nav-tabs" id="tab">                        
                           <li id="po_term_all" onClick="activeMenu('all', 1);">
                           <a id="#tab_default1" data-id="1" href="javascript:void(0)"> ALL <span class="badge"><?php echo $cnt_res1;?></a>
                           </li>
                           <li id="po_term_pending" onClick="activeMenu('pending', 2);">
                           <a id="#tab_default4" data-id="4" href="javascript:void(0)"> PENDING <span class="badge"><?php echo $cnt_res4;?></a>
                           </li>
                           <li id="po_term_approved" onClick="activeMenu('approved', 3);">
                           <a id="#tab_default5" data-id="5" href="javascript:void(0)"> APPROVED <span class="badge"><?php echo $cnt_res5;?></a>
                           </li>
                           <li id="po_term_rechecked" onClick="activeMenu('rechecked', 4);">
                           <a id="#tab_default2" data-id="2" href="javascript:void(0)"> RECHECKED <span class="badge"><?php echo $cnt_res2;?></a>
                          </li>
                          <li id="po_term_hold" onClick="activeMenu('hold', 5);">
                           <a id="#tab_default6" data-id="6" href="javascript:void(0)"> HOLD <span class="badge"><?php echo $cnt_res6;?></a>
                           </li>
                          <li id="po_term_rejected" onClick="activeMenu('rejected', 6);">
                           <a id="#tab_default3" data-id="3" href="javascript:void(0)"> REJECTED <span class="badge"><?php echo $cnt_res3;?></a>
                          </li>
                          <input type="hidden" name="tab-pane" id="tab-pane" value="1" />
                     </ul>
                  </div>
                  
                  <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1"> 
                         <button type="button" id="all_xl_dwnl"  onClick='javascript:location.href="all_potermdownld_reprt.php?tab_pane=1"' title="Download All Excel" class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
                         <button type="submit" title="Download Excel" class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>                         
                         <button type="button" onClick='javascript:location.href="po_terms_mnl.php"' class="btn btn-primary btn-xs fw-bolder">Add PO Term</button>
                     </div>
                  </div>
               </div>
               <!-- ...... table....  -->
               <div class="panel-body p-0">                  
                     <div class="panel-heading">                        
                              <div class="form-row">
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="organisation" id="organisation" class="form-control select2">
                                          <option value="">Organisation</option>
                                          <?php $fetchemp = mysqli_query($con,"SELECT `id`,`organisation` FROM `prj_organisation` WHERE `status`='1'"); 
                                             while($fetchemprs = mysqli_fetch_object($fetchemp))
                                                 { ?>
                                          <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                          <?php } ?>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="ptrm_type" id="ptrm_type" class="form-control select2">
                                          <option value="">Project Type</option>
                                          <option value="EPC">EPC</option>
                                          <option value="CMC">CMC</option>
                                          <option value="ASSET">ASSET</option>
                                          <option value="MANUFACTURING">MANUFACTURING</option>
                                          <option value="RESCO">RESCO</option>
                                          <option value="Corporate">Corporate</option>
                                          <option value="RENT">RENT</option>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                       <select name="pname" id="pname" class="form-control select2">
                                          <option value="">Project Name</option>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="supplier_name" id="supplier_name" class="form-control select2">
                                                <option value="">Supplier Name</option>
                                                <?php
                                                   $fetchemp = mysqli_query($con,"SELECT `id`,`supplier_name` FROM `prj_supplier` WHERE `status`='1'");
                                                   while ($fetch = mysqli_fetch_object($fetchemp)) { ?>
                                                <option value="<?php echo $fetch->id; ?>"><?php echo $fetch->supplier_name; ?></option>
                                                <?php }
                                                   ?>
                                             </select>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="raised_by" id="raised_by" class="form-control select2">
                                                <option value="">Generated By</option>
                                                <?php $fetchemp = mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'"); 
                                                   while($fetchemprs = mysqli_fetch_object($fetchemp))
                                                   { ?>
                                                <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                                <?php } ?>
                                             </select>
                                          </div>
                                       </div>
                                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <div class="input-group">
                                                 <input type="text" name="fdate" class="form-control" id="id_0" value="" placeholder="Date From">
                                                 <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                             </div> 
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <div class="input-group">
                                              <input type="text" name="edate" class="form-control" id="id_1" value="" placeholder="Date To">
                                              <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12">
                                            <div class="text-center">
                                                <input type="button" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="getDataWithSelectEntries(0, 10, document.getElementById('tab-pane').value)">
                                            </div>
                                       </div>                                 
                                 <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                    <div class="num_rows mb-1">
                                       <!--Show Numbers Of Rows -->
                                       <select class="form-control" name="state" id="maxRows" onchange="getDataWithSelectEntries(0, this.value, document.getElementById('tab-pane').value)">
                                          <option value="10" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                          <option value="25" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                          <option value="50" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                          <option value="100" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                          <option value="200" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                          <div class="input-group mb-1 custom-search-form">
                                               <input type="text" class="form-control" id="search_input_all" name="search_input_all" onblur="getDataWithSelectEntries(0, 10, document.getElementById('tab-pane').value)" placeholder="Search...">
                                               <span class="input-group-btn">
                                              <button class="btn btn-primary" type="button">
                                                  <i class="fa fa-search"></i>
                                              </button>
                                            </span>
                                          </div>
                                       </div>
                                 <div class="col-lg-6 col-md-2 col-sm-2 col-xs-4">
                                    <div class="pull-right">
                                       <a class="btn btn-bitbucket pull-left mr-2" href="view_po_terms.php"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                       <span class="pull-left table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                       <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                       </span>
                                       <div class="table_column_filter">
                                          <div class="toggles">
                                             <label>
                                             <input type="checkbox" value="all" >
                                             <span>All</span>
                                             </label>
                                          </div>
                                       </div>
                                    </div>
                                 </div>                                 
                              </div>
                           </div>
                        </form>                        
                     <div class="panel-body p-0">
                        <?php if(isset($_GET['rmvmsg'])==1) { echo "<b style=color:red;>Record is Deleted Successfully.</b>"; } ?>
                        <?php if(isset($_GET['rckmsg'])==1) { echo "<b style=color:orange;>PO Term is Recheked Successfully.</b>"; } ?>
                        <?php if(isset($_GET['apvmsg'])==1) { echo "<b style=color:green;>PO Term is Approved Successfully.</b>"; } ?>
                        <?php if(isset($_GET['hldmsg'])==1) { echo "<b style=color:orange;>PO Term is Hold Successfully.</b>"; } ?>
                        
                        <?php if(isset($msg_po)) { echo "<b style=color:green;>".$msg_po."</b>"; }
                        if (isset($_GET['msg'])) {
                         echo "<b style=color:green;>" . $_GET['msg'] . "</b>";
                     }  ?>   
                        <div class="tab-content">
                           <div class="tab-pane fade active in" id="tab_default1">
                              <div class="table-responsive w-100">
                                 <table class="table table-striped table-bordered table-hover w-100" id="pro_id1">
                                    <thead class="bg-dark">
                                       <tr>
                                          <th>Sl. No.</th>                                          
                                          <th class="sorting" id="org">Organisation</th>
                                          <th class="sorting" id="created_on">Date</th>
                                          <th class="sorting" id="ptrm_type">Project Type</th>
                                          <th class="sorting" id="pname">Project Name</th>
                                          <th class="sorting" id="spname">Sub Project Name</th>
                                          <th>Po No.</th>
                                          <th>Reference</th>
                                          <th class="sorting" id="supplier_name">Supplier Name </th>
                                          <th>PO Amount </th>
                                          <th class="sorting" id="fullname">Raised By</th>
                                          <th>Pending With</th>
                                          <th>Remark</th>
                                          <th>Status</th>
                                          <th>Operations</th>
                                       </tr>
                                    </thead>
                                    <tbody id="homePageView1">
                                    <?php                                    
                                    //$result1 ="SELECT x.*,y.`pname`,DATE(x.created_on) as cdate,a.`supplier_name`,c.`organisation`,b.`rfrnce`,b.`total_sum_all`,b.`po_type`,d.`fullname`, e.`spname` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND b.`po_term_type` = '0'";
                                    $result1 ="SELECT x.*, y.`pname`,DATE(x.created_on) as cdate, a.`supplier_name`, c.`organisation`, b.`rfrnce`, b.`total_sum_all`, b.`po_type`, b.`po_term_type`, d.`fullname`, e.`spname` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND b.`po_term_type` = '0'";
                                    ?>
                                    </tbody>
                                 </table>                                 
                              </div>
                           </div>
                           <div class="tab-pane fade" id="tab_default2">
                              <div class="table-responsive w-100">
                                 <table class="table table-striped table-bordered table-hover w-100" id="pro_id2">
                                    <thead class="bg-dark">
                                       <tr>
                                          <th>Sl. No.</th>                                          
                                          <th class="sorting" id="org">Organisation</th>
                                          <th class="sorting" id="created_on">Date</th>
                                          <th class="sorting" id="ptrm_type">Project Type</th>
                                          <th class="sorting" id="pname">Project Name</th>
                                          <th class="sorting" id="spname">Sub Project Name</th>
                                          <th>Po No.</th>
                                          <th>Reference</th>
                                          <th class="sorting" id="supplier_name">Supplier Name </th>
                                          <th>PO Amount </th>
                                          <th class="sorting" id="fullname">Raised By</th>
                                          <th>Pending With</th>
                                          <th>Remark</th>
                                          <th>Status</th>
                                          <th>Operations</th>
                                       </tr>
                                    </thead>
                                    <tbody id="homePageView2">
                                    <?php                                    
                                    $result2 ="SELECT x.*,y.`pname`,DATE(x.created_on) as cdate,a.`supplier_name`,c.`organisation`,b.`rfrnce`,b.`total_sum_all`,b.`po_type`, b.`po_term_type`,d.`fullname`, e.`spname` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND b.`po_term_type` = '0' AND x.`recheck_flag` = '1'";
                                    ?>
                                    </tbody>
                                 </table>                                 
                              </div>
                           </div>
                           <div class="tab-pane fade" id="tab_default3">
                              <div class="table-responsive w-100">
                                 <table class="table table-striped table-bordered table-hover w-100" id="pro_id3">
                                    <thead class="bg-dark">
                                       <tr>
                                          <th>Sl. No.</th>                                          
                                          <th class="sorting" id="org">Organisation</th>
                                          <th class="sorting" id="created_on">Date</th>
                                          <th class="sorting" id="ptrm_type">Project Type</th>
                                          <th class="sorting" id="pname">Project Name</th>
                                          <th class="sorting" id="spname">Sub Project Name</th>
                                          <th>Po No.</th>
                                          <th>Reference</th>
                                          <th class="sorting" id="supplier_name">Supplier Name </th>
                                          <th>PO Amount </th>
                                          <th class="sorting" id="fullname">Raised By</th>
                                          <th>Pending With</th>
                                          <th>Remark</th>
                                          <th>Status</th>
                                          <th>Operations</th>
                                       </tr>
                                    </thead>
                                    <tbody id="homePageView3">
                                    <?php                                    
                                    $result3 ="SELECT x.*,y.`pname`,DATE(x.created_on) as cdate,a.`supplier_name`,c.`organisation`,b.`rfrnce`,b.`total_sum_all`,b.`po_type`, b.`po_term_type`,d.`fullname`, e.`spname` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND b.`po_term_type` = '0' AND x.`status` = '0'";
                                    ?>
                                    </tbody>
                                 </table>                                 
                              </div>
                           </div>
                           <div class="tab-pane fade" id="tab_default4">
                              <div class="table-responsive w-100">
                                 <table class="table table-striped table-bordered table-hover w-100" id="pro_id4">
                                    <thead class="bg-dark">
                                       <tr>
                                          <th>Sl. No.</th>                                          
                                          <th class="sorting" id="org">Organisation</th>
                                          <th class="sorting" id="created_on">Date</th>
                                          <th class="sorting" id="ptrm_type">Project Type</th>
                                          <th class="sorting" id="pname">Project Name</th>
                                          <th class="sorting" id="spname">Sub Project Name</th>
                                          <th>Po No.</th>
                                          <th>Reference</th>
                                          <th class="sorting" id="supplier_name">Supplier Name </th>
                                          <th>PO Amount </th>
                                          <th class="sorting" id="fullname">Raised By</th>
                                          <th>Pending With</th>
                                          <th>Remark</th>
                                          <th>Status</th>
                                          <th>Operations</th>
                                       </tr>
                                    </thead>
                                    <tbody id="homePageView4">
                                    <?php                                    
                                    $result4 ="SELECT x.*,y.`pname`,DATE(x.created_on) as cdate,a.`supplier_name`,c.`organisation`,b.`rfrnce`,b.`total_sum_all`,b.`po_type`, b.`po_term_type`,d.`fullname`, e.`spname` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND b.`po_term_type` = '0' AND x.`recheck_flag` = '0' AND x.`hold_flag` = '0' AND  x.`status` = '1' AND x.`final_approve` NOT IN ('1')";
                                    ?>
                                    </tbody>
                                 </table>                                 
                              </div>
                           </div>
                           <div class="tab-pane fade" id="tab_default5">
                              <div class="table-responsive w-100">
                                 <table class="table table-striped table-bordered table-hover w-100" id="pro_id5">
                                    <thead class="bg-dark">
                                       <tr>
                                          <th>Sl. No.</th>                                          
                                          <th class="sorting" id="org">Organisation</th>
                                          <th class="sorting" id="created_on">Date</th>
                                          <th class="sorting" id="ptrm_type">Project Type</th>
                                          <th class="sorting" id="pname">Project Name</th>
                                          <th class="sorting" id="spname">Sub Project Name</th>
                                          <th>Po No.</th>
                                          <th>Reference</th>
                                          <th class="sorting" id="supplier_name">Supplier Name </th>
                                          <th>PO Amount </th>
                                          <th class="sorting" id="fullname">Raised By</th>
                                          <th>Pending With</th>
                                          <th>Remark</th>
                                          <th>Status</th>
                                          <th>Operations</th>
                                       </tr>
                                    </thead>
                                    <tbody id="homePageView5">
                                    <?php                                    
                                    $result5 ="SELECT x.*,y.`pname`,DATE(x.created_on) as cdate,a.`supplier_name`,c.`organisation`,b.`rfrnce`,b.`total_sum_all`,b.`po_type`, b.`po_term_type`,d.`fullname`, e.`spname` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND b.`po_term_type` = '0' AND x.`final_approve` IN ('1')";
                                    ?>
                                    </tbody>
                                 </table>                                 
                              </div>
                           </div>
                           <div class="tab-pane fade" id="tab_default6">
                              <div class="table-responsive w-100">
                                 <table class="table table-striped table-bordered table-hover w-100" id="pro_id6">
                                    <thead class="bg-dark">
                                       <tr>
                                          <th>Sl. No.</th>                                          
                                          <th class="sorting" id="org">Organisation</th>
                                          <th class="sorting" id="created_on">Date</th>
                                          <th class="sorting" id="ptrm_type">Project Type</th>
                                          <th class="sorting" id="pname">Project Name</th>
                                          <th class="sorting" id="spname">Sub Project Name</th>
                                          <th>Po No.</th>
                                          <th>Reference</th>
                                          <th class="sorting" id="supplier_name">Supplier Name </th>
                                          <th>PO Amount </th>
                                          <th class="sorting" id="fullname">Raised By</th>
                                          <th>Pending With</th>
                                          <th>Remark</th>
                                          <th>Status</th>
                                          <th>Operations</th>
                                       </tr>
                                    </thead>
                                    <tbody id="homePageView6">
                                    <?php                                    
                                    $result6 ="SELECT x.*,y.`pname`,DATE(x.created_on) as cdate,a.`supplier_name`,c.`organisation`,b.`rfrnce`,b.`total_sum_all`,b.`po_type`, b.`po_term_type`,d.`fullname`, e.`spname` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c,  `mstr_emp` d, `prj_subproject` e WHERE x.`prj_id` = y.`id` AND x.`sp_id` = e.`id` AND b.`org_id` = c.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id` AND x.`maker_id` = d.`id` AND b.`po_term_type` = '0' AND x.`hold_flag` = '1'";
                                    ?>
                                    </tbody>
                                 </table>                                 
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>      
   </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script src="<?php echo SITE_URL;?>/basic/js/pagination_fn.js"></script>
  <script>
  
      $('[data-toggle="tooltip"]').tooltip()
   
   // Table column filter dynamic             
   
      //GET ALL COLUMN NAMES
      let th = $('#pro_id1 th').map(function() {
         return $(this).text();
      }).get();
      // APPEND COLUMN NAMES TO FILTER 
      $('.table_column_filter .toggles').append(
         $.map(th, function(ele) {
            return `<label>
                     <input type="checkbox" value="${ele}">
                     <span>${ele}</span>
                     </label>`;
         }).join('')
      );
      // CHECK ALL CHECKBOXES WHEN PAGE LOAD
      $('.table_column_filter .toggles :checkbox').prop('checked', true);
      let $form = $('.table_column_filter .toggles :checkbox');
      function toggleColumn(event) {
         let value = event.target.value;
         let status = event.target.checked;
         // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
         if (value == 'all') {
            if (status) {
               $('table td, table th').show();
               $('.table_column_filter .toggles :checkbox').prop('checked', true);
            } else {
               $('table td, table th').hide();
               $('.table_column_filter .toggles :checkbox').prop('checked', false);
            }
            $('table td, table th').toggle(status);
         } else {
            $('table td:nth-child(' + (th.indexOf(value) + 1) + '), table th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
         }
      }
      $form.on('change', toggleColumn);   
   $(".table_filtericon").click("on", function() {
      $(".table_column_filter").toggleClass("open");
   });
</script>
    <script>
   function allFinalFn(n){ 
           var pageVls = localStorage.getItem('pageVls');
            var tbodyId = localStorage.getItem(pageVls+'_tbodyId_'+n);
            var num = localStorage.getItem(pageVls+'_nums_'+n);
            var getRows = $('#getRowsList'+num).val();
   
            var getRow = $('#numOfClm_'+num).val();  
            var limit = $('#checkRowsList'+num).val();
            
            var query = "";
             if(num=='1'){  query += "<?php if(isset($result1)){echo $result1;}?>";} 
             else if(num=='2'){ query += "<?php if(isset($result2)){echo $result2;}?>";}
             else if(num=='3'){ query += "<?php if(isset($result3)){echo $result3;}?>";}
            else if(num=='4'){ query += "<?php if(isset($result4)){echo $result4;}?>";}
            else if(num=='5'){ query += "<?php if(isset($result5)){echo $result5;}?>";}
            else if(num=='6'){ query += "<?php if(isset($result6)){echo $result6;}?>";}
             
      $('table td, table th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);
      var pgNm = "po_term"; 

      // Search panel section..............
      var fdt = convertDateFormat($('#id_0').val());
      var tdt = convertDateFormat($('#id_1').val());
      var prj_type = $('#ptrm_type').val();
      var organisation = $('#organisation').val();
      var pname = $('#pname').val();
      var spname = $('#spname').val();
      var supplier_name = $('#supplier_name').val();
      var raised_by = $('#raised_by').val();

      var altbsurch = $("#search_input_all").val();
      
   
      if (fdt != '' && tdt != '') {
         query += " AND date(x.`created_on`) BETWEEN '" + fdt + "' AND '" + tdt + "'";
      } else if (fdt != '') {
         query += " AND date(x.`created_on`) = '" + fdt + "'";
      } else if (tdt != '') {
         query += " AND date(x.`created_on`) = '" + tdt + "'";
      }
      if (prj_type != '') {
         query += " AND b.`ptrm_type` LIKE '%" + prj_type + "%'";
      }
      if(organisation!=''){
             query += " AND b.`org_id` = '"+organisation+"'";
           }
      if (pname != '') {
         query += " AND b.`prj_id` = '" + pname + "'";
      }
      if (spname != '') {
         query += " AND b.`sp_id` = '" + spname + "'";
      }
      
      if (supplier_name != '') {
         query += " AND x.`supl_name` = '" + supplier_name + "'";
      }
      if(raised_by!=''){
                query += " AND x.`maker_id` = '"+raised_by+"'";
       }
      if(altbsurch !=""){
         query += " AND ( DATE_FORMAT(x.`created_on`, '%d/%m/%Y') LIKE '%"+altbsurch+"%' OR b.`ptrm_type` LIKE '%"+altbsurch+"%' OR a.`supplier_name` LIKE '%"+altbsurch+"%' OR y.`pname` LIKE '%"+altbsurch+"%' OR e.`spname` LIKE '%"+altbsurch+"%' OR c.`organisation` LIKE '%"+altbsurch+"%' OR d.`fullname` LIKE '%"+altbsurch+"%' OR b.`rfrnce` LIKE '%"+altbsurch+"%')";
      }
      
      var ascsortfield, ascsortfield, sortby, field = '';
      ascsortfield = $(".asc").attr('id');
      descsortfield = $(".desc").attr('id');
   
      if (ascsortfield) {
         sortby = " ASC";
         field = ascsortfield;
      } else if (descsortfield) {
         sortby = " DESC";
         field = descsortfield;
      } else {
         
         sortby = " ORDER BY x.`id` DESC";
        
      }
      if (field == 'ptrm_type') {
         query += " ORDER BY b.`ptrm_type`";
      }
      if (field == 'created_on') {
         query += " ORDER BY x.`created_on`";
      }
      if(field=='org'){
       query += " ORDER BY c.`organisation`";
       }
      if (field == 'pname') {
         query += " ORDER BY y.`pname`";
      }
      if (field == 'spname') {
         query += " ORDER BY e.`spname`";
      }
      if (field == 'supplier_name') {
         query += " ORDER BY a.`supplier_name`";
      }
      if (field == 'fullname') {
         query += " ORDER BY d.`fullname`";
      }
      
      query += sortby;
   
      //console.log(query)
      $.ajax({
         url: "get_data_table_1.php",
         method: "POST",         
         data:{action:'getUserDetailsVls',rows:getRow, query:query, limit:limit,pageName:pgNm},                    
               beforeSend: function() {
                   $('#'+tbodyId).html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
               },                  
         success: function(data) {
            var obj = jQuery.parseJSON(data);
            //var obj = JSON.stringify(data);
            //console.log(obj['tbl']);
            $('#'+tbodyId).html(obj['tbl']);
             
            getTableEntriesVls(obj['tTl'],getRows,num);
         }
      })
   }
      addPageVls();            
      divAdd();               
      getDataWithSelectEntries(0, 10);
      $('table th').addClass('text-center text-uppercase');
      localStorage.setItem('act_menu_Vls','po_term');
      clearStorage();

      $("#ptrm_type").change(function(){ 

         var prj = $("#pname").val();

         var typ = $(this).val();

         $.ajax({

                    url:"get_rqston_prj.php",

                    data:{ptm_typ:typ},

                    type:'POST',

                    success:function(response) {

                      var resp = $.trim(response);

                      $("#pname").html(resp);

                }
         });

  });
  function continuePaginationProcess(){
    inActiveMenuId('all','po_term'); //---Fixed this function
}
  
   $('table th').on("click", function(){                 
       if ($(this).hasClass("desc")){
          $('table th').removeClass('desc');
          $('table th').removeClass('asc');
           $(this).addClass('asc');
       } else{
           $('table th').removeClass('desc');
           $('table th').removeClass('asc');
           $(this).addClass('desc');
       }
       var n = $('#tab-pane').val();
        var getRow = $('#numOfClm_'+n).val();
        var limit = $('#checkRowsList'+n).val();               
  
        var limitsdata = limit.split("|");
          
        var start = (getRow - 1)*limitsdata[1];   

        getDataWithSelectEntries(start, limitsdata[1], n);
   });       
   </script>

<script>
    var buttons = document.querySelectorAll('.nav-tabs li a');

    buttons.forEach(function(button) {
     button.addEventListener('click', function() {
         
          
      this.closest('li').classList.toggle('active');
      buttons.forEach(function(btn) {
      if (btn !== button) {
            btn.closest('li').classList.remove('active');                    
         }
      });                        
            var tab = $(this).data('id');
            $('.tab-pane').removeClass('active in');
            $('#tab_default'+tab).addClass('active in');
            $('#tab-pane').val(tab);
            $('#all_xl_dwnl').attr( 'onclick','javascript:location.href="all_potermdownld_reprt.php?tab_pane='+tab+'"');
        });
    });
</script>