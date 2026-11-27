<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../../new_header.php'); ?>
<title>PO Details : Suryam Group</title>

<?php

if(isset($_POST['sbmtacptnce'])){

$po_acc_id =$_POST['po_acc_id'];



$ext = pathinfo($_FILES['file_attchmnt']['name'], PATHINFO_EXTENSION);



    $pic_name = time().rand(1000,9999).'.'.$ext;



    $upl = move_uploaded_file($_FILES["file_attchmnt"]["tmp_name"], 'po_acceptance_attachment/'.$pic_name);



  $accqry = mysqli_query($con,"UPDATE `prj_po_order` SET `po_attachment`='$pic_name', `po_acceptance_status` = '1' WHERE `id`=".$po_acc_id);

if($accqry){



  $msg = "PO Acceptance Added Successfully.";

}

}





 ?>
 <?php 

if(isset($_POST['sbmtflwp'])){



$po_tbl_id = $_POST['po_id'];

$follw_dte = $_POST['follw_dte'];

$follow_msg =mysqli_real_escape_string($con,$_POST['follow_msg']);

//$flwp_stats = $_POST['flwp_stats'];

$nxt_flw_up_dte = $_POST['nxt_flw_up_dte'];

$followup_by_id =$_SESSION['ERP_SESS_ID'];

  $created_on = date('Y-m-d H:i:s');



$ins_qry = mysqli_query($con,"INSERT INTO `prj_po_followup`(`po_tbl_id`, `follw_dte`, `follow_msg`, `nxt_flw_up_dte`, `followup_by_id`, `created_on`, `status`) VALUES ('$po_tbl_id', '$follw_dte', '$follow_msg', '$nxt_flw_up_dte', '$followup_by_id', '$created_on', '1')");



$last_id = mysqli_insert_id($con);

if($ins_qry){



  $up_qry = mysqli_query($con,"UPDATE `prj_po_order` SET `followup_dte`='$follw_dte',`nxt_fllwp_dte`='$nxt_flw_up_dte' WHERE `id`=".$po_tbl_id);

} 



if($ins_qry){

include_once('tlgrm_po_fllwp_ntfcn.php'); 

  $msg = "PO Follow Up Added Successfully.";

}

}





if(isset($_POST['canlpo'])){

$po_tbl_id = $_POST['po_id'];

$feth_qry = mysqli_query($con,"SELECT `follow_up_status` FROM `prj_po_order` WHERE `id`=".$po_tbl_id);

$ftch=mysqli_fetch_object($feth_qry);

if($ftch->follow_up_status == '7'){$flwp_stats = '4';} if($ftch->follow_up_status == '3'){$flwp_stats = '8';}



$follw_dte = date('Y-m-d');

$cancl_msg =mysqli_real_escape_string($con,$_POST['cancl_msg']);



$followup_by_id =$_SESSION['ERP_SESS_ID'];

  $created_on = date('Y-m-d H:i:s');



$ins_qry = mysqli_query($con,"INSERT INTO `prj_po_followup`(`po_tbl_id`, `follw_dte`, `follow_msg`,  `followup_by_id`, `created_on`, `status`) VALUES ('$po_tbl_id', '$follw_dte', '$cancl_msg', '$followup_by_id', '$created_on', '1')");





if($ins_qry){





  $canc_qry = mysqli_query($con,"UPDATE `prj_po_order` SET `follow_up_status`='$flwp_stats',`followup_dte`='$follw_dte', `status`='0' WHERE `id`=".$po_tbl_id);









  $msg = "PO Follow Up Cancelled Successfully.";

}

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
   .table_column_filter {
   right: 0;
   padding: 0;
   box-shadow: unset;
   border: unset;
   top: 60px;
   position: absolute;
   z-index: 9999;
   display: none;
   }
   .table_column_filter.open {
   display: block;
   }
   /*table th,
   table td {
   white-space: nowrap;
   }*/
   table th.sorting:after,
   table th.sorting.asc:after,
   table th.sorting.desc:after {
   float: none;
   font-family: "Font Awesome 6 Pro";
   color: rgba(50, 50, 50, .5);
   margin-left: 0.5em;
   }
   table th.sorting:after {
   content: "\f0dc";
   }
   table th.sorting.asc:after {
   content: "\f0de";
   }
   table th.sorting.desc:after {
   content: "\f0dd";
   }
   table th.actv,
   table td.actv {
   display: table-cell;
   white-space: nowrap;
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
   position: relative;
   display: inline-block;
   }
   .dropdown-filter-icon:hover {
   cursor: pointer;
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
   box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
   z-index: 1;
   padding-bottom: 5px;
   padding-top: 5px;
   padding-right: 5px;
   padding-left: 5px;
   top: 26px;
   }
   .dropdown-filter-content div {
   margin-top: 5px;
   margin-left: 5px;
   margin-right: 5px;
   margin-bottom: 5px;
   }
   .dropdown-filter-content div.dropdown-filter-search {
   margin-bottom: 10px;
   margin-top: 10px;
   }
   .dropdown-filter-content div.dropdown-filter-sort {
   padding-top: 5px;
   padding-bottom: 5px;
   }
   .dropdown-filter-content div.dropdown-filter-sort:hover {
   background-color: #e1e5e7;
   cursor: pointer;
   }
   .dropdown-filter-content div.dropdown-filter-sort span {
   margin-right: 5px;
   margin-left: 5px;
   margin-top: 5px;
   margin-bottom: 5px;
   color: #000000;
   }
   .pagination1>li {
   float: left;
   list-style-type: none;
   cursor: pointer;
   }
  /* .table-responsive{ max-height: 65em; overflow: scroll;  }*/
   table thead tr th{ position:sticky!important;  background-color:#e1e0e0;  top:0;  }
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
</style>


<div id="page-wrapper">
   <section class="top-sec">
   <form name="search" method="post" action="poflwdownld_reprt.php">
   <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
         
            
           <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">
                             <div class="col-lg-5 col-md-5 col-sm-6 col-xs-12 pull-left px-2">
                              <?php $result1_qry = mysqli_query($con, "SELECT y.`id` as po_id FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c,`master_status` d WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id` AND y.`follow_up_status` =d.`id` AND y.`supl_name`=b.`id` AND x.`quotn_id` = y.`quote_no`");
                              $cnt_res1 =mysqli_num_rows($result1_qry);



                              $dte  = date('Y-m-d');                     

        
        $res = mysqli_query($con,"SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND x.`department_id`= '10' AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte') UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND x.`department_id`= '10' AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte')");
        while($prfq=mysqli_fetch_object($res)){

$pr_no_ref[] = $prfq->empID;

      }     
$pr_no_ref[] = "315";

        if (in_array($_SESSION['ERP_SESS_ID'], $pr_no_ref))  

                  {

        $result2_qry = mysqli_query($con, "SELECT y.`id` as po_id FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c,`master_status` d WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id` AND y.`follow_up_status` =d.`id` AND y.`supl_name`=b.`id` AND x.`quotn_id` = y.`quote_no` AND y.`follow_up_status` IN (1,2,3,6,7) AND y.`status` = '1'");
        $cnt_res2 =mysqli_num_rows($result2_qry);
     } else{
      $cnt_res2 = 0;
     }


        $result3_qry = mysqli_query($con, "SELECT y.`id` as po_id FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c,`master_status` d WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id` AND y.`follow_up_status` =d.`id` AND y.`supl_name`=b.`id` AND x.`quotn_id` = y.`quote_no` AND y.`follow_up_status` IN(4,5,8)");
        $cnt_res3 =mysqli_num_rows($result3_qry);

         
            if (in_array($_SESSION['ERP_SESS_ID'], $pr_no_ref))  

                  {


                     $result4_qry = mysqli_query($con,"SELECT y.`id` as po_id FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c,`master_status` d WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id` AND y.`follow_up_status` =d.`id` AND y.`supl_name`=b.`id` AND y.`nxt_fllwp_dte` ='$dte' AND x.`quotn_id` = y.`quote_no` AND y.`follow_up_status` IN (1,2,3,6,7) AND y.`status` = '1'");
                     $cnt_res4 =mysqli_num_rows($result4_qry);
                  } else{
                     $cnt_res4 =0;
                  }
                              ?>
                                <ul class="nav nav-tabs" id="tab">
                                    
                                    <li class="active">
                                        <a id="#tab_default1" data-id="1" href="javascript:void(0)"> ALL PO <span class="badge"><?php echo $cnt_res1;?></a>
                                    </li>
                                    <li>
                                        <a id="#tab_default2" data-id="2" href="javascript:void(0)"> LIVE PO <span class="badge"><?php echo $cnt_res2;?></a>
                                    </li>

                      <li>
                      <a id="#tab_default3" data-id="3" href="javascript:void(0)"> CAN/CLS/COM <span class="badge"><?php echo $cnt_res3;?></a>
                   </li>
                   <li>
                      <a id="#tab_default4" data-id="4" href="javascript:void(0)"> FOLLOWUP SCHEDULE <span class="badge"><?php echo $cnt_res4;?></a>
                   </li>
                      <input type="hidden" name="tab-pane" id="tab-pane" value="1" />
                                </ul>
                             </div>
                             <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                             <h5 class="fw-bolder m-0 pt-1 text-center">PO Details</h5>
                             </div>
                             <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                <div class="list_icon text-right mr-1">
                                   <button type="button" id="all_xl_dwnl"  onClick='javascript:location.href="all_poflwdownld_reprt.php?tab_pane=1"' title="Download All Excel" class="alert-info border-0 btn btn-social-icon"
                              data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i
                                 class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
                                   <button type="submit" title="Download Excel" class="alert-info border-0 btn btn-social-icon"
                                       data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i
                                          class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>                                    
                                </div>
                             </div>
                          </div>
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
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="project" id="project" class="form-control select2">
                           <option value="">Project</option>
                           <?php
                              $fetchdept = mysqli_query($con, "SELECT `id`, `pname` FROM `prj_project` WHERE `status`='1'");
                              while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) { ?>
                           <option value="<?php echo $fetchdeptrs->id; ?>"><?php echo $fetchdeptrs->pname; ?></option>
                           <?php }
                              ?>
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
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                            <input type="text" name="po_no" id="po_no" class="form-control" placeholder="PO No." />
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
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="status" id="status" class="form-control select2">
                                               <option value="">Status</option>
                                               <?php
                                                  $fetchemp = mysqli_query($con,"SELECT `id`,`sname` FROM `master_status` WHERE `status`='1'");
                                                  while ($fetch = mysqli_fetch_object($fetchemp)) { ?>
                                               <option value="<?php echo $fetch->id; ?>"><?php echo $fetch->sname; ?></option>
                                               <?php }
                                                  ?>
                                            </select>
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
                                             <select class="form-control" name="state" id="maxRows" onchange="getDataWithSelectEntries(0, this.value, document.getElementById('tab-pane').value)"
        >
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
                                              <a class="btn btn-bitbucket pull-left mr-2" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
           
            <!-- /.panel-heading -->
            <div class="panel-body p-0">
               <div class="tab-content">
                  <div class="tab-pane fade in active" id="tab_default1">
               <div class="table-responsive w-100">
                  <table class="table table-striped table-bordered table-hover w-100" id='pro_id1'>
                     <thead>
                        <tr class="bg-dark">
                           <th>#</th>
                           <th class="sorting" id="po_no">PO No.</th>
                           <th class="sorting" id="created_on">PO Date</th>
                           <th class="sorting" id="org">Organisation</th>
                           <th class="sorting" id="pname">Project</th>
                           <th class="sorting" id="supplier_name">Supplier Name</th>
                           <th>Contact</th>
                           <th>PO Amount</th>
                                      <th>LC</th>
                                      <th>Cheque</th>
                                      <th>Credit</th>
                                      <th>Cash</th>
                                      <th>Paid</th>
                                      <th>Balance</th>
                                      <th>Completed Date</th>
                           <th>Attach</th>
                           <th class="sorting" id="status">Status</th>
                           <th>Operations</th>
                        </tr>
                     </thead>
                     <tbody id="homePageView1">
                        <?php
                           $result1 = "SELECT y.*,DATE(y.`created_on`) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation`,d.`sname`,x.`lc_amnt`,x.`chque_amnt`,x.`crdt_amnt`,x.`advnc_amt`,x.`intrm_amt`,x.`final_amt` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c,`master_status` d WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id` AND y.`follow_up_status` =d.`id` AND y.`supl_name`=b.`id` AND x.`quotn_id` = y.`quote_no`";
                           ?>
                     </tbody>
                  </table>
               </div>
            </div>
            
            <?php $dte  = date('Y-m-d');                     

        
        $res = mysqli_query($con,"SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND x.`department_id`= '10' AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte') UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND x.`department_id`= '10' AND (x.`addnl_lst_wrking_dt`>'$dte' OR x.`addnl_lst_wrking_dt` = '0000-00-00' OR x.`addnl_lst_wrking_dt`!='$dte')");

      while($prfq=mysqli_fetch_object($res)){

$pr_no_ref[] = $prfq->empID;

      }     
$pr_no_ref[] = "315";

if (in_array($_SESSION['ERP_SESS_ID'], $pr_no_ref))  

      {?>
                     <div class="tab-pane fade" id="tab_default2">
                        <div class="table-responsive w-100">
                           <table class="table table-striped table-bordered table-hover w-100" id='pro_id2'>
                              <thead> 
                                 <tr class="bg-dark">
                                    <th>#</th>
                                    <th class="sorting" id="po_no">PO No.</th>
                                    <th class="sorting" id="created_on">PO Date</th>
                                    <th class="sorting" id="org">Organisation</th>
                                    <th class="sorting" id="pname">Project</th>
                                    <th class="sorting" id="supplier_name">Supplier Name</th>
                                    <th>Contact</th>
                                    <th>PO Amount</th>
                                      <th>LC</th>
                                      <th>Cheque</th>
                                      <th>Credit</th>
                                      <th>Cash</th>
                                      <th>Paid</th>
                                      <th>Balance</th>
                                      <th>Completed Date</th>
                                    <th>Attach</th>
                                    <th class="sorting" id="status">Status</th>
                                    <th>Operations</th>
                                 </tr> 
                              </thead> 
                                        
               <?php $result2 = "SELECT y.*,DATE(y.created_on) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation`,d.`sname`,x.`lc_amnt`,x.`chque_amnt`,x.`crdt_amnt`,x.`advnc_amt`,x.`intrm_amt`,x.`final_amt` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c,`master_status` d WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id` AND y.`follow_up_status` =d.`id` AND y.`supl_name`=b.`id` AND x.`quotn_id` = y.`quote_no` AND y.`follow_up_status` IN (1,2,3,6,7) AND y.`status` = '1'";
              ?>
                                        
                              <tbody id="homePageView2">
                                             
                              </tbody>
                           </table>
                        </div>
                     </div>
                        
                     <?php }?>
                        <div class="tab-pane fade" id="tab_default3">
                           <div class="table-responsive w-100">
                           <table class="table table-striped table-bordered table-hover w-100" id='pro_id3'>
                                 <thead> 
                                    <tr class="bg-dark">
                                       <th>#</th>
                                    <th class="sorting" id="po_no">PO No.</th>
                                    <th class="sorting" id="created_on">PO Date</th>
                                    <th class="sorting" id="org">Organisation</th>
                                    <th class="sorting" id="pname">Project</th>
                                    <th class="sorting" id="supplier_name">Supplier Name</th>
                                    <th>Contact</th>
                                    <th>PO Amount</th>
                                      <th>LC</th>
                                      <th>Cheque</th>
                                      <th>Credit</th>
                                      <th>Cash</th>
                                      <th>Paid</th>
                                      <th>Balance</th>
                                      <th>Completed Date</th>
                                    <th>Attach</th>
                                    <th class="sorting" id="status">Status</th>
                                    <th>Operations</th>
                                    </tr>
                                 </thead> 
                                        <?php $result3 = "SELECT y.*,DATE(y.created_on) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation`,d.`sname`,x.`lc_amnt`,x.`chque_amnt`,x.`crdt_amnt`,x.`advnc_amt`,x.`intrm_amt`,x.`final_amt` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c,`master_status` d WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id` AND y.`follow_up_status` =d.`id` AND y.`supl_name`=b.`id` AND x.`quotn_id` = y.`quote_no` AND y.`follow_up_status` IN(4,5,8)";?>
                                        
                                         <tbody id="homePageView3">
                                            
                                         </tbody>
                                    </table>
                                    </div>
                                </div>
<?php

                                            $dte  = date('Y-m-d');

            $res1 = mysqli_query($con,"SELECT emp_name FROM hr_employee_service_register WHERE department_id= '10' AND (addnl_lst_wrking_dt>'$dte' OR addnl_lst_wrking_dt = '0000-00-00' OR addnl_lst_wrking_dt!='$dte')");
                  while($prfq=mysqli_fetch_object($res1)){
            $pr_no_ref[] = $prfq->emp_name;
            $empID = implode(",",$pr_no_ref);
                  }  
            if (in_array($_SESSION['ERP_SESS_ID'], $pr_no_ref))  

                  {?>
                                <div class="tab-pane fade" id="tab_default4">
                                    <div class="table-responsive w-100">
                                       <table class="table table-striped table-bordered table-hover w-100" id='pro_id4'>
                                          <thead> 
                                             <tr class="bg-dark">
                                                <th>Sl.No.</th>
                                                <th class="sorting" id="po_no">PO No.</th>
                                                <th class="sorting" id="created_on">PO Date</th>
                                                <th class="sorting" id="org">Organisation</th>
                                                <th class="sorting" id="pname">Project</th>
                                                <th class="sorting" id="supplier_name">Supplier Name</th>
                                                <th>Contact</th>
                                                <th>PO Amount</th>
                                      <th>LC</th>
                                      <th>Cheque</th>
                                      <th>Credit</th>
                                      <th>Cash</th>
                                      <th>Paid</th>
                                      <th>Balance</th>
                                      <th>Completed Date</th>
                                                <th>Attach</th>
                                                <th class="sorting" id="status">Status</th>
                                                <th>Operations</th>
                                             </tr> 
                                          </thead> 
                           <?php                         
                            $result4 = "SELECT y.*,DATE(y.created_on) as apprv_date,y.`id` as po_id,z.`pname`,a.`fullname`,b.`supplier_name`,c.`organisation`,d.`sname`,x.`lc_amnt`,x.`chque_amnt`,x.`crdt_amnt`,x.`advnc_amt`,x.`intrm_amt`,x.`final_amt` FROM `prj_po_order` y, `prj_project` z, `pur_po_terms` x,  `mstr_emp` a,`prj_supplier` b,`prj_organisation` c,`mastrr_status` d WHERE y.`approved_by` = a.`id` AND y.`prj_id` = z.`id` AND y.`org_id` = c.`id` AND y.`follow_up_status` =d.`id` AND y.`supl_name`=b.`id` AND y.`nxt_fllwp_dte` ='$dte' AND x.`quotn_id` = y.`quote_no` AND y.`follow_up_status` IN (1,2,3,6,7) AND y.`status` = '1'";
                         

                            ?>
                                                    
                                          <tbody id="homePageView4">
                                                         
                                          </tbody>
                                       </table>
                                    </div>
                        </div>
                     <?php }?>
                             </div>
               
               <!-- /.table-responsive -->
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
<div class="modal fade" id="modalfollowup" tabindex="-1" role="dialog">

         <div class="modal-dialog modal-lg">

            <div class="modal-content">

               <div class="modal-header">

                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                  <h5 class="modal-title"><p style="color: darkred;font-size:25px;">Follow Up</p></h5>

               </div>

               <div class="modal-body">

               </div>

               <div class="modal-footer">

                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

               </div>

            </div>

            <!-- /.modal-content -->

         </div>

         <!-- /.modal-dialog -->

      </div>

      <div class="modal fade" id="Acceptancemodal" tabindex="-1" role="dialog">

         <div class="modal-dialog">

            <div class="modal-content">

               <div class="modal-header">

                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

                  <h5 class="modal-title"><p style="color: darkred;font-size:25px;">PO Acceptance</p></h5>

               </div>

               <div class="modal-body">

               </div>

               <div class="modal-footer">

                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

               </div>

            </div>

            <!-- /.modal-content -->

         </div>

         <!-- /.modal-dialog -->

      </div>
<?php require_once('../../new_footer.php');?>
<script src="<?php echo SITE_URL;?>/basic/js/pagination_fn.js"></script>

<script>
  // $(function () {
      $('[data-toggle="tooltip"]').tooltip()
   //});
   // Table column filter dynamic             
   //$(document).ready(function() {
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
   //});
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
             
      $('table td, table th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);
      var pgNm = "po_flwp";
      
      

      // Search panel section..............
      var fdt = convertDateFormat($('#id_0').val());
      var tdt = convertDateFormat($('#id_1').val());
      var po_no = $('#po_no').val();
      var organisation = $('#organisation').val();
      var pname = $('#project').val();
      var supplier_name = $('#supplier_name').val();
      var status = $('#status').val();
      var altbsurch = $("#search_input_all").val();
      
   
      if (fdt != '' && tdt != '') {
         query += " AND date(y.`created_on`) BETWEEN '" + fdt + "' AND '" + tdt + "'";
      } else if (fdt != '') {
         query += " AND date(y.`created_on`) = '" + fdt + "'";
      } else if (tdt != '') {
         query += " AND date(y.`created_on`) = '" + tdt + "'";
      }
      if (po_no != '') {
         query += " AND y.`po_no` LIKE '%" + po_no + "%'";
      }
      if(organisation!=''){
             query += " AND y.`org_id` = '"+organisation+"'";
           }
      if (pname != '') {
         query += " AND y.`prj_id` = '" + pname + "'";
      }
      if (supplier_name != '') {
         query += " AND y.`supl_name` = '" + supplier_name + "'";
      }
      if (status != '') {
         query += " AND y.`follow_up_status` = '" + status + "'";
      }
      if(altbsurch !=""){
         query += " AND ( date(y.`created_on`) LIKE '%"+altbsurch+"%' OR y.`po_no` LIKE '%"+altbsurch+"%' OR b.`supplier_name` LIKE '%"+altbsurch+"%' OR z.`pname` LIKE '%"+altbsurch+"%' OR c.`organisation` LIKE '%"+altbsurch+"%' OR d.`sname` LIKE '%"+altbsurch+"%' OR y.`supl_contact` LIKE '%"+altbsurch+"%' OR y.`total_sum_all` LIKE '%"+altbsurch+"%')";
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
         
         sortby = " ORDER BY y.`id` DESC";
        
      }
      if (field == 'po_no') {
         query += " ORDER BY y.`po_no`";
      }
      if (field == 'created_on') {
         query += " ORDER BY y.`created_on`";
      }
      if(field=='org'){
       query += " ORDER BY c.`organisation`";
       }
      if (field == 'pname') {
         query += " ORDER BY z.`pname`";
      }
      if (field == 'supplier_name') {
         query += " ORDER BY b.`supplier_name`";
      }
      if (field == 'status') {
         query += " ORDER BY d.`sname`";
      }
      query += sortby;
   
      //console.log(query)
      $.ajax({
         url: "get_data_table.php",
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
   
  /* function navPage(current) {
      $('li.page-item').removeClass('active');
      $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
      load_data(current);
   }*/
  // $(document).ready(function() {
      addPageVls();            
      divAdd();               
      getDataWithSelectEntries(0, 10);
      $('table th').addClass('text-center text-uppercase');
   //});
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
   /*function search_input_all(tableId){               
                    var search = $('#search_input_all'+tableId).val();
                                     
                    $('table#pro_id'+tableId+' tbody tr').hide();
                   
                    var len = $('#tab_default'+tableId+' table tbody tr:not(.notfound) td:contains("'+search+'")').length; 
                                                        
                    if(len > 0){
                      $('table#pro_id'+tableId+' tbody tr:not(.notfound) td:contains("'+search+'")').each(function(){
                          $(this).closest('tr').show();
                      });
                    }else{
                      $('.notfound').show();
                    }                    
                } 
                $.expr[":"].contains = $.expr.createPseudo(function(arg) {
                return function( elem ) {
                    return $(elem).text().toUpperCase().indexOf(arg.toUpperCase()) >= 0;
                };
            }); */  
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
            $('#all_xl_dwnl').attr( 'onclick','javascript:location.href="all_poflwdownld_reprt.php?tab_pane='+tab+'"');
        });
    });
</script>

<script type="text/javascript">

  
         function openpomodal(poid){
         
           

            $.ajax({

                 type: 'POST',

                 url: "<?php echo SITE_URL; ?>/basic/purchase/panel/poflwpreturn.php",

                 data: { poid : poid },

                 cache: false,

                 success: function(html){

                   $("#modalfollowup").find(".modal-body").empty();

                   $("#modalfollowup").find(".modal-body").append(html);

               }

             });

         }

          function openpomodal1(poid){

            

            $.ajax({

                 type: 'POST',

                 url: "<?php echo SITE_URL; ?>/basic/purchase/panel/poaceptncreturn.php",

                 data: { poid : poid },

                 cache: false,

                 success: function(html){

                   $("#Acceptancemodal").find(".modal-body").empty();

                   $("#Acceptancemodal").find(".modal-body").append(html);

               }

             });

         }

     

      </script>