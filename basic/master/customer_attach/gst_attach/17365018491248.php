<?php require_once('../auth.php'); 
   require_once('../config.php'); 
   require_once('../new_header.php'); 

   $sessionid = $_SESSION['ERP_SESS_ID'];
   require_once('collection_approver.php');
   include('../approvalmatrixfunction.php');
   include('getstages.php');
?>
<title>PI Bill Print Request</title>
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
   #pro_id thead{
      position: sticky;
      top: 50px;
      z-index: 999;
      background: #f9f9f9;
      }
   #view_ordtb .table-responsive {
      overflow-x: unset;
   }
   table.table-bordered tbody td {
      border-left-width: 0;
      border-bottom-width: 0;
      max-width: 100px;
      overflow: hidden;
      text-overflow: ellipsis;
   }
</style>
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
<script>
   $(function () {
         $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
   });
</script>
<div id="page-wrapper">
<section class="top-sec">

   <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h5 class="alert-success p-3"><center>PI Bill Print Request</center></h5>
        </div>
   </div>
 
   <!--<div class="row">-->
   <!--     <div class="panel-heading">-->
   <!--         <span><button onClick='javascript:location.href="invoice_copy_against_bill_ei.php"' class="btn btn-success btn-xs" style="font-weight: bold;">EI Bill Print Request</button>-->
   <!--         </span>-->
   <!--     </div>-->
   <!--</div>-->
           
          
            
   <div class="row"> 
      
      <div class="col-lg-12 col-md-12">
         <div class="panel tabbed-panel panel-info mt-1">
            <!-- <form method="POST" id="exportForm"> -->
            <div class="bg-info clearfix">
               <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 p-0 pull-left">
                 <?php 
                 //echo "SELECT id,on_date,mailed_by,created_by,attachment,mailed_form_id FROM coll_inv_mailed_inf WHERE `status` IN (0,2,4)";
                 $pending_f_atchmnt = mysqli_query($con,"SELECT id,on_date,mailed_by,created_by,attachment,mailed_form_id FROM coll_inv_mailed_inf WHERE `bill_type`='PI' AND `status` IN (0,2,4)");

                 $pending_array=array();
                  
                 if($pending_f_atchmnt->num_rows>0){
                  $table = "coll_inv_mailed_inf";
                  $tblid = "id";
                  $field = "status"; 
                  $field2 = "stage_no";

                  $gettable = 'inv_copy_mailed_inf_appr';
                  $colfield1 = 'inv_copy_inf_id';
                  $historytb_apvlid = 'aprvr_id';
                  $historytable_apvl_status = 'approve_status';
                  $colfield2 = "aprvr_id"; 
                  $colfield3 = "approve_status";
                  $cond1 = "bill_type";
                  $conval1 = "PI";

                  $fetch_f_attach=mysqli_fetch_object($pending_f_atchmnt);
                  $menuurl = "collection/invoice_copy_against_bill.php";
                  $menuid = getMenuById($con,$menuurl);        
                  $total_aprv_stage = getTotalapprovalstage($con,$menuid);
                  $stage_no =  $fetch_f_attach->stage_no;
                  $created_by = $fetch_f_attach->created_by;
                  $creat_by = "created_by";
                  $apval_status = $fetch_f_attach->status;     
                  $prjctid= "";     
                  $subprjctid = "";   
                  $reqstamt = "";   
                  $refdata1 = $fetch_f_attach->id; 
                  //$refdata1 = $id;
                  
                  $dept_id = getdeptid($con,$created_by); 
                 } else{
                  $total_aprv_stage = 0;
                 }
                 $pending_array=get_stages($con, $table, $field, $field2, $menuid, "", $creat_by, $gettable, $cond1, $conval1, $gettable, $colfield1, $colfield2, $colfield3, $tblid,"");

                 $pending_count=$pending_array[0];

                  if ($pending_count > 0) {
                  $pcount = $pending_array[0];
                  $pstage = $pending_array[1];
                  } else {
                        $pcount = 0;
                        $pstage = "";
                  }

                 $all_bill = mysqli_query($con,"SELECT * FROM prj_billprint WHERE approve_status = '7' AND collection_exe='$sessionid'");
                 $my_bill = mysqli_query($con,"SELECT * FROM prj_billprint WHERE approve_status = '7' AND collection_exe='$sessionid'");

                 //$pending_bill = mysqli_query($con,"SELECT bl_prnt.*, prj.pname, sub_prj.spname, emp.fullname FROM prj_billprint AS bl_prnt LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id LEFT JOIN mstr_emp AS emp ON bl_prnt.collection_exe = emp.id $br $where_sts ");

                 //$approved_bill = mysqli_query($con,"SELECT * FROM prj_billprint WHERE pi_type='0' AND approve_status='7' AND inv_no!=''");
                 ?>
                <ul class="border-0 nav nav-tabs tabtop">
                    <li class="active"><a  onClick='getValStatus(1)' data-toggle="tab" aria-expanded="false"><b>PI BILLPRINT( <?php echo $all_bill->num_rows;?> )</b></a></li>
                    <?php if($pstage !== ""){?>
                     <li class=""><a onClick='getValStatus(2)' data-toggle="tab" aria-expanded="false"><b>Pending Request( <?php echo $pending_count;?> )</b></a></li>
                     <?php }?>
                    <!-- <li class=""><a onClick='getValStatus(4)' data-toggle="tab" aria-expanded="false"><b>Approved Request( <?php echo $approved_bill->num_rows;?> )</b></a></li> -->
                </ul>
                
                  
                 
                  <input type="hidden" name="sts" id="sts" value="1">
                  <input type="hidden" name="filter_data" id="filter_data" value="0">
                  <script>
                     
                  function getValStatus(st){
                     $('#sts').val(st);
                     load_data("",0);
                  }
                  </script>
                      
               </div>
                <!-- <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <h5 class="fw-bolder text-center">SD Report</h5>
                </div> -->
               <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                  <div class="list_icon text-right mr-1">
                  <span>

                     <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="download_excelpdf(2);" target="_blank"></i></a>
                  </div>
               </div>
            </div>
            <div class="tab-content">
               <div class="panel-heading clearfix p-0">
                  <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid;?>"> <!--menu-->
                  <div class="form-row">
                     <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                        <div class="form-group mb-1">
                           <label for="pro_id"><b>PROJECT NAME:</b></label>
                           <select name="pro_id" id="pro_id" class="form-control select2" onchange="callFunc(1);">
                           <?php
                        if(!isset($project)){

                           $sql = "SELECT * FROM prj_project WHERE status='1' ORDER BY pname ASC";
                                 echo "<option value='' >--Select Project--</option>";
                                $res = mysqli_query($con,$sql);
                                while($row = mysqli_fetch_object($res)) {
                                  ?>
                                <option value="<?php echo $row->id;?>"><?php echo $row->pname;?></option>
                                <?php 



                        }
                        }else{
                                
                           $sql = "SELECT * FROM prj_project WHERE status='1' AND id = $project ";
                           
                           $res = mysqli_query($con,$sql);
                           while($row = mysqli_fetch_object($res)) {
                             ?>
                           <option value="<?php echo $row->id;?>"><?php echo $row->pname;?></option>
                         <?php
                            }
                           } 
                           
                                ?>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                        <div class="form-group mb-1">
                           <label for="sub_id"><b>SUBPROJECT NAME:</b></label>
                           <select name="sub_id" id="sub_id" class="form-control select2" onchange="callFunc(2);">
                           <?php

                           if($subproject != ""){
                              $getspr = mysqli_query($con, "SELECT  * FROM `prj_subproject` WHERE status='1' AND id = $subproject ");
                             
                              if($getspr->num_rows > 0){
                                while ($ftch_spr = $getspr->fetch_object()) {
                                  echo "<option value='".$ftch_spr->id."'>".$ftch_spr->spname."</option>";
                                }
                              }
                           }else{
                              $getsprj = mysqli_query($con, "SELECT  * FROM `prj_subproject` WHERE status='1' ");
                              echo "<option value='' >--Select Subproject--</option>";
                              if($getsprj->num_rows > 0){
                                while ($ftch_sprj = $getsprj->fetch_object()) {
                                  echo "<option value='".$ftch_sprj->id."'>".$ftch_sprj->spname."</option>";
                                }
                              }
                           }
                              ?>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                        <div class="form-group mb-1">
                           <label for="sub_id"><b>PI Inv No:</b></label>
                           <input type="text" name="inv_no" id="inv_no" class="form-control" onkeyup="load_data();">
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                        <div class="form-group mb-1">
                           <label for="created_by"><b>Created By:</b></label>
                           <select name="created_by" id="created_by" class="form-control select2" onchange="load_data();">
                              <option value="">--Creted By--</option>
                           <?php
                           $getemp = mysqli_query($con, "SELECT x.prprd_by_id as created_by,y.id,y.fullname FROM `prj_billprint` x LEFT JOIN `mstr_emp` y ON x.prprd_by_id=y.id WHERE x.prprd_by_id>0 GROUP BY y.id ORDER BY y.fullname ASC");
                           if($getemp->num_rows > 0){
                              while ($ftch_emp = $getemp->fetch_object()) {
                                    echo "<option value='".$ftch_emp->id."'>".$ftch_emp->fullname."</option>";
                              }
                           }
                           ?>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                           <label for="frm_dt">From Date</label>
                           <input type="date" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['frmdate']) ? $_GET['frmdate'] : '' ?>" name="frmdate" id="frmdate" oninput="load_data()">
                     </div>
                     <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                           <label for="to_dt">To Date</label>
                           <input type="date" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['todate']) ? $_GET['todate'] : '' ?>" name="todate" id="todate" oninput="load_data()">
                     </div>
                     <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                           <label for="pname">Search:</label>
                           <input type="text" name="altbsurch" id="altbsurch" onkeyup="get_filterdata();" placeholder="Search.." class="form-control">
                     </div>
                     <div class="col-lg-1 col-md-3 col-sm-2 col-xs-6 mt-2">
                        <div class="num_rows">
                           <!-- Show Numbers Of Rows -->
                           <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                              <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                              <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                              <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                              <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                              <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                           </select>
                        </div>
                     </div>
                     
                     <div class="col-lg-9 col-md-9 col-sm-4 col-xs-12 mt-2">
                        <div class="pull-right">
                           <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                           <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
            </div>
            <div class="panel-body p-0">
               <div class="tab-content" id="view_ordtb">
                     <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover w-100" id='pro_id'>
                           <thead>
                              <tr class="bg-dark">
                                <th>SL.NO.</th>
                                <th id="created_date">DATE</th>
                                <th>REQ NO</th>
                                <th id="pi_inv">PI INVOICE NO</th>
                                <th id="pi_inv_dt">PI INVOICE DATE</th>
                                <th id="ins_date">INSTRUMENT DATE</th>
                                <th id="billing_from">BILLING FROM</th>
                                <th id="bill_type">BILL TYPE</th>
                                <th>VALUE</th>
                                <th id='prj'>PROJ</th>
                                <th id='sp'>SUB PROJ</th>
                                <th>COLLEXE</th>
                                <th>CREATED BY</th>
                                <th>STATUS</th>
                                <th>OPERATION</th>
                                <th>ADDED ON</th>
                                <th>ADD INV COPY</th>
                              </tr>
                           </thead>
                           <?php 

                           $result1="SELECT bl_prnt.*, prj.pname, sub_prj.spname, emp.fullname FROM prj_billprint AS bl_prnt LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id LEFT JOIN mstr_emp AS emp ON bl_prnt.collection_exe = emp.id WHERE bl_prnt.approve_status = '7' AND bl_prnt.inv_no!='' AND bl_prnt.collection_exe='$sessionid'";

                           if($pstage!==""){
                                $sit=array_unique($pstage);
                                //print_r($sit);
                                $sitesh=implode(',',$sit);
                                $whr=" AND (coll_inv.stage_no IN ($sitesh))";
                              
                           }else{
                              $whr="";
                           }

                           $result2="SELECT bl_prnt.*, prj.pname, sub_prj.spname, emp.fullname,coll_inv.bill_id,coll_inv.status,coll_inv.stage_no FROM prj_billprint AS bl_prnt LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id LEFT JOIN mstr_emp AS emp ON bl_prnt.collection_exe = emp.id LEFT JOIN coll_inv_mailed_inf AS coll_inv ON bl_prnt.id = coll_inv.bill_id WHERE bl_prnt.approve_status = '7' AND bl_prnt.inv_no!='' AND bl_prnt.bill_type='PI' AND coll_inv.bill_id!='' AND coll_inv.bill_type='PI' AND coll_inv.status IN (0,2,4) $whr";
                           ?>
                           <tbody id="get_data">
                           </tbody>
                        </table>
                     </div>
               </div>
               <div id="rows_count"></div>
            </div>
            
            <!-- /.panel-body -->
            
          </div>
        </div>
        </section>
         </div>
      </div>
   </div>
   </div>
   <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-backdrop fade in"></div>
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" id="closebtn" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title" id="myModalLabel">Basic Percent Details</h4>
                    </div>
                    <div class="modal-body">
                        <table style="border:1px solid; width:100%;" >
                            <thead>
                                <tr style="border:1px solid;">
                                    <th>Sl.No.</th>
                                    <th>BASIC %</th>
                                    <th>QTY</th>
                                    <th>RATE</th>
                                </tr>
                            </thead>
                            <tbody id="record_details">
                                
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    


   <!-- /#page-wrapper -->
   <?php require_once('../new_footer.php'); ?>   

<script>
   $('#compdate').datetimepicker({
   allowInputToggle: true,
   showClose: true,
   showClear: true,
   showTodayButton: true,
   format: "DD/MM/YYYY",
   //format: "DD/MM/YYYY hh:mm:ss A",
   icons: {
   time:'fa-sharp fa-solid fa-alarm-clock',
   date:'fa-duotone fa-trash-can',
   up:'fa fa-chevron-up',
   down:'fa fa-chevron-down',
   previous:'fa fa-chevron-left',
   next:'fa fa-chevron-right',
   today:'fa fa-chevron-up',
   clear:'fa fa-trash',
   close:'fa fa-close'
   },
   });
</script>
<script>
 function getpage(){
     var sals = document.getElementById('ei_type').value;
        if(sals != "") {
            if(sals=='0')
                {
                window.location.href = "billprint_request_direct.php?ei_type="+sals;
                }
                else if(sals=='1'){
                window.location.href = "billprint_request_direct_internal.php?ei_type="+sals;
        }
    }
 }

    function openModal(id) {
        var parameter = 'basic_percent_modal';
        var rowid = id;
        $.ajax({
        url: "ajax_Collection/basic_percent_collection.php",
        data: {
            pi_type: 1,
            id: id,
            parameter: parameter,
            rowid: rowid
        },
        type: 'POST',
        success: function(data) {
            $('#myModal').modal('show');
            $('#record_details').html(data);
        }
        });
    }    

    function callFunc(opt){
     if(opt == 1)
     {var pro_id = $('#pro_id').val();
      getSubProject(pro_id);
      $('#sub_id').val("");    
      load_data('', 0);
     }
     if(opt == 2)
     {var pro_id = $('#pro_id').val();
      
      load_data('', 0);
     }
    }

    
   function getSubProject(pro_id){

      if(pro_id!=""){
      var sub_id = $('#sub_id').val();
      $.ajax({
       url:"check.php", 
       method:"POST",                   
       data:{pro_id:pro_id},
                        
       success:function(data)
       { 
         // alert(data);
         $('#sub_id').html(data);
       
       }
     });
   }
   }
   // Table column filter dynamic             
   $(document).ready(function () {        
     //GET ALL COLUMN NAMES
     let th = $('#pro_id th').map(function () {
       return $(this).text();
     }).get();
     // APPEND COLUMN NAMES TO FILTER
     $('.table_column_filter .toggles').append(
       $.map(th, function (ele) {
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
         if (status){
           $('#pro_id td, #pro_id th').show();
           $('.table_column_filter .toggles :checkbox').prop('checked', true);
         } else {
           $('#pro_id td, #pro_id th').hide();
           $('.table_column_filter .toggles :checkbox').prop('checked', false);
         }
         $('#pro_id td, #pro_id th').toggle(status);
       } else {
         $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
       }
     }
     $form.on('change', toggleColumn);
     
   });
    $(".table_filtericon").click("on", function(){
       $(".table_column_filter").toggleClass("open");
   });  
</script>
<script>
   function get_filterdata(){
      var sts = $('#sts').val();
      if(sts==1){
         var query = "<?php echo $result1; ?>";
      }else if(sts==2){
         var query = "<?php echo $result2; ?>";
      }else if(sts==3){
         var query = "<?php echo $result3; ?>";
      }else if(sts==4){
         var query = "<?php echo $result4; ?>";
      }
      var altbsurch = $('#altbsurch').val();
      if (altbsurch != '') {
         query += " AND (bl_prnt.`created_date` LIKE '%" + altbsurch + "%' OR  bl_prnt.`inv_no` LIKE '%" + altbsurch +"%' OR sub_prj.`spname` LIKE '%" + altbsurch + "%' OR prj.`pname` LIKE '%" + altbsurch + "%' OR bl_prnt.`req_no` = '" + altbsurch + "' OR bl_prnt.`ins_date` LIKE '%" + altbsurch + "%' OR bl_prnt.`bill_type` LIKE '%" + altbsurch + "%' OR emp.`fullname` LIKE '%" + altbsurch + "%')";           
      }
      //alert(query);
      $.ajax({
         url:"ajax_Collection/get_filterdata_list_ei.php", 
         method:"POST",                   
         data:{query:query},
         success:function(data)
         {
            //alert(data);
            if(data==1){
               $('#filter_data').val(data);
               var filterdata = $('#filter_data').val();
               if(filterdata==1){
                  load_data();
               }
            }else{
               $('#filter_data').val(data);
               load_data();
            }
         }
      });
   }

   function load_data(current, start){ 
    
      var limit = $('#maxRows').val();
      $('#pro_id td, #pro_id th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);

      if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }

      var pro_id = $('#pro_id').val();
      var sub_id = $('#sub_id').val();
      var frmdate = $('#frmdate').val();
      var todate = $('#todate').val();
      var created_by = $('#created_by').val();
      var sts = $('#sts').val();
      var filter_data = $('#filter_data').val();

      if(filter_data==1){
         var altbsurch = $('#altbsurch').val();
      }else{
         var altbsurch ="";
      }

      var inv_no = $('#inv_no').val();

      if(sts==1){
         var query = "<?php echo $result1; ?>";
      }else if(sts==2){
         var query = "<?php echo $result2; ?>";
      }else if(sts==3){
         var query = "<?php echo $result3; ?>";
      }else if(sts==4){
         var query = "<?php echo $result4; ?>";
      }

      


      if(pro_id != ""){
      if(sub_id == ""){
         getSubProject(pro_id);  
      }       
      }else{
      getSubProject(pro_id); 
      }

      if (pro_id != '') {
        query += " AND bl_prnt.project_id = '" + pro_id + "'";
      }
      if (sub_id != '') {
        query += " AND bl_prnt.sp_id = '" + sub_id + "'";
      }

      if (inv_no != '') {
        query += " AND bl_prnt.inv_no LIKE '%" + inv_no + "%'";
      }

      if(frmdate != '' && todate != ''){
         query += " AND bl_prnt.created_date BETWEEN '"+frmdate+"' AND '"+todate+"'";
      }
      if(created_by != "")
      {
         query += " AND bl_prnt.prprd_by_id = '"+created_by+"' ";
      }
      if (altbsurch != '') {
         query += " AND (bl_prnt.`created_date` LIKE '%" + altbsurch + "%' OR  bl_prnt.`inv_no` LIKE '%" + altbsurch +"%' OR sub_prj.`spname` LIKE '%" + altbsurch + "%' OR prj.`pname` LIKE '%" + altbsurch + "%' OR bl_prnt.`req_no` = '" + altbsurch + "' OR bl_prnt.`ins_date` LIKE '%" + altbsurch + "%' OR bl_prnt.`bill_type` LIKE '%" + altbsurch + "%' OR emp.`fullname` LIKE '%" + altbsurch + "%')";           
      }else{
         var altbsurch = $('#altbsurch').val();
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
      }else{
      sortby = " ORDER BY bl_prnt.id DESC";
      }

      if (field == 'prj') {
         query += " ORDER BY prj.pname";
      }
      if (field == 'sp') {
            query += " ORDER BY sub_prj.spname";
      }
      if (field == 'created_date') {
            query += " ORDER BY bl_prnt.created_date";
      }
      if (field == 'pi_inv') {
            query += " ORDER BY bl_prnt.inv_no";
      }
      if (field == 'pi_inv_dt') {
            query += " ORDER BY bl_prnt.invoice_date";
      }
      if (field == 'billing_from') {
            query += " ORDER BY bl_prnt.billing_from";
      }
      if (field == 'bill_type') {
            query += " ORDER BY bl_prnt.bill_type";
      }
      if (field == 'ins_date') {
            query += " ORDER BY bl_prnt.ins_date";
      }

      query += sortby;

      //alert(query);

      var act = "view_bill_ajax";
      $.ajax({
         url:"ajax_Collection/get_inv_against_pi.php", 
         method:"POST",                   
         data:{action:act,query:query,page:current,limit:limit,start:start,pro_id:pro_id,sub_id:sub_id,tab_type:sts,altbsurch:altbsurch},
         beforeSend: function() {
         $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
         },                  
         success:function(data)
         {
         //alert("hii");
         //alert(data);
         //console.log(data);
            var obj = jQuery.parseJSON(data);
         // var obj = JSON.stringify(data);
         // console.log(obj['tbl']);
            $('#get_data').html(obj['tbl']);
            $('#rows_count').html(obj['pgHtml']);
         }
      });
   }



   

   
   
   function navPage(current){
     $('li.page-item').removeClass('active');
     
     $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
     load_data(current);
   }  

   $(document).ready(function(){
     load_data(); 
     $('#pro_id th').addClass('sorting');            
   
   }); 

   $('#pro_id th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('asc');

        } else {
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('desc');


        }
        load_data();
    });
</script>


<script>
   
     
   function download_excelpdf(option) {
      var pro_id = $('#pro_id').val();
      var sub_id = $('#sub_id').val();
      var frmdate = $('#frmdate').val();
      var todate = $('#todate').val();
      var created_by = $('#created_by').val();
      var sts = $('#sts').val();
      var filter_data = $('#filter_data').val();

      if(filter_data==1){
         var srch = $('#altbsurch').val();
      }else{
         var srch ="";
      }

      var inv_no = $('#inv_no').val();

      if(sts==1){
         var query = "<?php echo $result1; ?>";
      }else if(sts==2){
         var query = "<?php echo $result2; ?>";
      }else if(sts==3){
         var query = "<?php echo $result3; ?>";
      }else if(sts==4){
         var query = "<?php echo $result4; ?>";
      }

      


      if(pro_id != ""){
      if(sub_id == ""){
         getSubProject(pro_id);  
      }       
      }else{
      getSubProject(pro_id); 
      }

      if (pro_id != '') {
        query += " AND bl_prnt.project_id = '" + pro_id + "'";
      }
      if (sub_id != '') {
        query += " AND bl_prnt.sp_id = '" + sub_id + "'";
      }

      if (inv_no != '') {
        query += " AND bl_prnt.inv_no LIKE '%" + inv_no + "%'";
      }

      if(frmdate != '' && todate != ''){
         query += " AND bl_prnt.created_date BETWEEN '"+frmdate+"' AND '"+todate+"'";
      }
      if(created_by != "")
      {
         query += " AND bl_prnt.prprd_by_id = '"+created_by+"' ";
      }
      


      

      //alert(query);

      if(option == 1){
            var pi_list_ajax = 'pi_list_ajax';
            window.location.replace("invoice_copy_agnst_bill_excel.php?action=" + pi_list_ajax + "&query=" + query + "&pro_id=" + pro_id + "&sub_id=" + sub_id + "&tab_type=" + sts +"&srch=" + srch + "&frmdate=" + frmdate + "&todate=" + todate  + "&inv_no=" + inv_no + "&created_by=" + created_by);
      }
      if(option == 2){
            var pi_list_ajax = 'pi_list_ajax';
            window.location.replace("invoice_copy_agnst_bill_excel.php?action=" + pi_list_ajax + "&query=" + query + "&pro_id=" + pro_id + "&sub_id=" + sub_id + "&tab_type=" + sts  +"&srch="+ srch +"&frmdate=" + frmdate + "&todate=" + todate  + "&inv_no=" + inv_no + "&created_by=" + created_by);
      }
      
   }

   $(document).ready(function(){
    load_data(); 
    //$('#pro_id th').addClass('sorting');            

   });
  </script> 