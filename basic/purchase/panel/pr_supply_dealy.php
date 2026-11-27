<?php require_once ('../../auth.php'); ?>
 <!-- authadmin.php Set This Page For Only Admin Accessible --> 

<?php require_once ('../../config.php');
require_once ('../../new_header.php'); ?>
<?php function amountCalcultion($con, $prNo, $poNo, $unique_id, $invNo){

    $total_amount = 0;

$qrt12 = mysqli_query($con,"SELECT y.`dispatched_qty_pr` as dsq, y.`matrl_id_pr` as matId FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a WHERE a.`status`='1' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id` AND  y.`pr_no` = '$prNo' AND  y.`ref_po_no` = '$poNo' AND a.`unique_id` = '$unique_id' AND y.`ref_inv_no` = '$invNo'");


 while($ftc12 = mysqli_fetch_object($qrt12)){

     $ftch_mat = mysqli_query($con,"SELECT y.* FROM `prj_quotation_material` y, `prj_po_order` z WHERE y.`unique_id` = z.`unique_id` AND y.`matid` = '$ftc12->matId' AND z.`po_no` = '$poNo' AND y.`status`='1'");

     $fetchmat = mysqli_fetch_object($ftch_mat);

     $amount = $ftc12->dsq*$fetchmat->rate;

     $gst_amount = ($ftc12->dsq*$fetchmat->rate*$fetchmat->gst_rate)/100;

     $total_amount = $total_amount + ($amount+$gst_amount);

  }

     echo $total_amount;


}

function amountCalcultion1($con, $prNo, $poNo, $unique_id, $invNo){

    $total_amount = 0;

    $qry6 = mysqli_query($con,"SELECT x.* FROM `prj_shot_mrn_pr` x, `prj_mrn` a  WHERE  x.`pr_no` = '$prNo' AND  x.`po_no` = '$poNo' AND x.`mrn_id` = a.`id`  AND a.`inv_no` = '$invNo' AND a.`unique_id` = '$unique_id' AND a.mrn_status = '3'");

                                             

if (mysqli_num_rows($qry6) > 0)

{

   $qrt8 =  mysqli_query($con,"SELECT x.`mrn_qty_recv` as dsq, x.`mrn_mat_id` as matId FROM `prj_shot_mrn_pr` x, `prj_mrn` a  WHERE  x.`pr_no` = '$prNo' AND  x.`po_no` = '$poNo' AND x.`mrn_id` = a.`id`  AND a.`inv_no` = '$invNo' AND a.`unique_id` = '$unique_id' AND a.mrn_status = '3'");                                       

                                            

}

else{

                                                

$qrt8 = mysqli_query($con,"SELECT y.`dispatched_qty_pr` as dsq, y.`matrl_id_pr` as matId FROM `prj_dispatch_initial_pr_material` y, `prj_dispatch` a,  `prj_mrn` b WHERE a.`status`='1' AND b.`status` = '1' AND b.`mrn_status` = '3' AND IF(y.`ref_inv_no` != '', y.`ref_inv_no` = a.`inv_no`,'') AND a.`unique_id` = y.`unique_id`  AND a.`suplr_name_id` = b.`suplr_name_id` AND a.`inv_no`= b.`inv_no` AND a.`ordr_dte` =b.`ordr_dt` AND  y.`pr_no` = '$prNo' AND y.`ref_po_no` = '$poNo' AND a.`unique_id` = '$unique_id' AND y.`ref_inv_no` = '$invNo' ");

                                                

}



  while($ftc8 = mysqli_fetch_object($qrt8)){



    $ftch_mat = mysqli_query($con,"SELECT y.* FROM `prj_quotation_material` y, `prj_po_order` z WHERE y.`unique_id` = z.`unique_id` AND y.`matid` = '$ftc8->matId' AND z.`po_no` = '$poNo' AND y.`status`='1'");

    $fetchmat = mysqli_fetch_object($ftch_mat);



     $amount = $ftc8->dsq*$fetchmat->rate;

     $gst_amount = ($ftc8->dsq*$fetchmat->rate*$fetchmat->gst_rate)/100;

     $total_amount = $total_amount + ($amount+$gst_amount);

 }

     echo $total_amount;

}

function ofrdate($con,$pono){


  $get_date = mysqli_query($con,"select x.`payreq_id` from fin_payment_request_supplier x, fin_all_pay_request z where x.po_num ='$pono' and x.payreq_id=z.`pay_request_id`  order by  po_num  DESC limit 1");

  $ftc_get = mysqli_fetch_object($get_date);

  $get_payreq = $ftc_get->payreq_id;

  $ofrdate = mysqli_query($con,"select created_on from  fin_payreq_aprvl_msg where  payreqid='$get_payreq' order by  created_on  desc limit 1");

  $ofrdates = mysqli_fetch_object($ofrdate);
if(isset($ofrdates->created_on)){

  $getofrdate = $ofrdates->created_on;
     $newofrdate = $getofrdate;

    return $newofrdate;
   
  }
else{
  return 0;
}
}

?>
        <title>PR WISE SUPPLER WISE DELAY : Suryam Group</title> 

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
         /*table sticky Deenabandhu*/
         #pro_id thead{
            position: sticky;
           top: 50px;
            z-index: 999;
            background: #f9f9f9;
         }
         .table-responsive {
            overflow-x: unset;
         }
          @media (min-width: 320px) and (max-width: 767px){
            #pro_id thead{
              position: sticky;
              top: 0px;
              z-index: 999;
              background: #f9f9f9;
             }
          }
         /*table sticky End*/
         .h-7{
            height: 28px;
         }   
         .pagination1>span>a {
            position: relative;
            float: left;
            padding: 6px 12px;
            margin-left: -1px;
            line-height: 1.42857143;
            color: #337ab7;
            text-decoration: none;
            background-color: #fff;
            border: 1px solid #ddd;
            cursor: pointer;
         }

         .pagination1>span>a:focus,
         .pagination1>span>a:hover {
            color: #23527c;
            background-color: #eee;
            border-color: #ddd
         }

         .pagination1>span>a.active,
         .pagination1>span>a.active:focus,
         .pagination1>span>a.active:hover {
            z-index: 2;
            color: #fff;
            cursor: default;
            background-color: #337ab7;
            border-color: #337ab7
         }     
     </style>
<script>

$(document).ready(function() { 
  startclock ();
})
</script>

            <div id="page-wrapper">
                <section class="top-sec">
                    <form name="search" method="post" action="prwisesupplydelaydownld_reprt.php">
                     <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">                    
                        <div class="panel tabbed-panel panel-info">
                           <div class="panel-heading clearfix p-0">
                              
                             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                                
                              </div> 
                              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                 <h5 class="fw-bolder m-0 pt-1 text-center">PR WISE SUPPLER WISE DELAY</h5>
                             </div>                            
                             <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0"> 
                                 <div class="list_icon text-right mr-1"> 
                                 
                                    <button type="button" onClick='javascript:location.href="prwisesupplydelaydownld_pend_reprt.php"' title="Download Excel of Pending Supplier Delay" class="alert-info border-0 btn btn-social-icon"
                                 data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i
                                    class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
                                    <button type="submit" title="Download All Excel" class="alert-info border-0 btn btn-social-icon"
                                 data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i
                                    class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>
                                  
                             </div>
                          </div>
                        </div>
                <!-- Body Starts Here -->  
                <div class="panel-body p-0">
                    
                        <div class="panel-heading">                           
                                 <div class="form-row">
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="proje_type" id="proje_type"
                                                class="form-control select2">
                                                <option value="">Project Type</option>
                                                <option value="EPC">EPC</option>
                                                <option value="CMC">CMC</option>
                                                <option value="ASSET">ASSET</option>
                                                <option value="MANUFACTURING">MANUFACTURING</option>
                                                <option value="RESCOCMC">RESCO</option>
                                                <option value="Office">Corporate</option>
                                                <option value="RENT">RENT</option>
                                             </select>
                                          </div>
                                       </div>                                    
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group mb-1">
                                         <select name="project" id="project" class="form-control select2">
                                            <option value="">Project</option>

                                         </select>
                                      </div>
                                   </div>
                                   <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="spname" id="spname" class="form-control select2">
                                                <option value="">Sub Project Name</option>
                                             </select>
                                        
                                          </div>
                                       </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="req_no" id="req_no" class="form-control select2">
                                                <option value="">PR No.</option>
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
                                    
                                    
                                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                       <div class="input-group mb-1 custom-search-form">
                                          <input type="text" class="form-control" id="search_input_all"  name="search_input_all" onblur="getDataWithSelectEntries(0, 10, document.getElementById('tab-pane').value)" placeholder="Search...">
                                          <span class="input-group-btn">
                                             <button class="btn btn-primary" type="button">
                                                <i class="fa fa-search"></i>
                                             </button>
                                          </span>
                                       </div>
                                    </div>
                                    <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                       <div class="num_rows mb-1">
                                          <!--Show Numbers Of Rows -->
                                          <select class="form-control" name="state" id="maxRows" onChange="getDataWithSelectEntries(0, this.value, document.getElementById('tab-pane').value)">
                                             <option value="10" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '10') { echo "selected";} ?>>10</option>
                                             <option value="25" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '25') {echo "selected";} ?>>25</option>
                                             <option value="50" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '50') { echo "selected";} ?>>50</option>
                                             <option value="100" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '100') { echo "selected";} ?>>100</option>
                                             <option value="200" <?php if (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '200') { echo "selected";} ?>>200</option>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-lg-9 col-md-2 col-sm-3 col-xs-6">
                                       <div class="pull-right">
                                           
                                       <div class="mr-2 pull-left">
                                          <input type="button" name="srcbtn" value="Search"
                                             class="btn btn-success form-control" onClick="load_data('', 0)">
                                       </div>
                                    
                                          <a class="btn btn-bitbucket mr-2 pull-left" href="pr_supply_dealy.php"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                          <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-filter btn btn-success form-control"
                                             aria-hidden="true"></i></span>
                                          <div class="table_column_filter">
                                             <div class="toggles">
                                                <label>
                                                   <input type="checkbox" value="all">
                                                   <span>All</span>
                                                </label>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                           </div>  
                       </form>

                           <?php if (isset($_GET['msg'])) { ?> <strong class="text-success p-3"><?php echo $_GET['msg']; ?></strong><?php } ?>  

                            <!-- /.panel-heading -->

                            <div class="panel-body">

                              

                                <div class="table-responsive">

                                    <table class="table table-striped table-bordered" id='pro_id'>

                                        <thead> 

                                                        <tr class="bg-dark"> 
                                                            <th class="sorting" id="id">Sl. No.</th>
                                                            <th class="sorting" id="prj_type">Project Type</th>
                                                            <th class="sorting" id="pname">Project Name</th>
                                                            <th class="sorting" id="spname">Sub Project Name</th>
                                                            
                                                            <th class="sorting" id="pr_no">PR No</th>
                                                            <th class="sorting" id="approve_date">PR Approve Date</th>
                                                            <th>PO No</th>
                                                            <th>Supplier Name</th>
                                                            <th>PO Date</th>
                                                            <th >OFR Date</th>
                                                            <th>Dispatch Date</th>
                                                            <th >Receive Date</th> 
                                                            <th >PO Delay</th>
                                                            <th >OFR Delay</th>
                                        <th >Dispatch Delay</th>
                                        <th >Receive Delay</th>
                                        <th >Total  Delay</th>

                                        <th >Supplier Delay</th>    

                                                        </tr> 

                                                    </thead> 

                                        <tbody>
                                       <?php
                                       //$result = "SELECT x.*,y.`supplier_name`,z.`pname`,a.`organisation`,b.`inventory_name` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a,`prj_inventory` b WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`status`='1' AND x.`arrvl_flag`= '0' ";


                                       /*$result = "SELECT x.*, y.`supplier_name`, z.`pname`, a.`organisation`, b.`inventory_name` FROM `prj_dispatch` x
                                       JOIN `prj_supplier` y ON x.`suplr_name_id`=y.`id`
                                       JOIN `prj_project` z ON  x.`prj_id`=z.`id`
                                       JOIN `prj_organisation` a ON x.`org_name_id`=a.`id`
                                       JOIN `prj_inventory` b ON x.`godwn_id`=b.`id`
                                       WHERE  x.`status`='1' AND x.`arrvl_flag`= '0'";*/
                                       ?>

                                        </tbody>
                                    </table>
                                </div>
                             <div id="rows_count"></div>
                             
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>  
                 <!-- //Body Ends Here -->
                </div>
             </div>
                <!-- /.row -->
             </section>
            </div>
            <!-- /#page-wrapper -->
            
        <?php require_once ('../../new_footer.php'); ?>
        
        <script>
   $(function () {
   $('[data-toggle="tooltip"]').tooltip()
   });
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
   });
   $(".table_filtericon").click("on", function () {
   $(".table_column_filter").toggleClass("open");
   });  
</script>
<script>
         function load_data(current, start) {   
        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var limit = $('#maxRows').val();
        
        

        if (start != "") {
         var start = "<?php echo $_SESSION['pgNum']; ?>";
      }
        
      
        
      
       // Search panel section..............
       var fdt = convertDateFormat($('#id_0').val());
      var tdt = convertDateFormat($('#id_1').val());

                var prj_type = $('#proje_type').val();
                var req_no = $('#req_no').val();
                var pname = $('#project').val();
                var srch_p_name1 = ""; var srch_sp_name1 = ""; var srch_p_name4 = ""; var srch_p_name2 = ""; var srch_req_no1 = ""; var srch_req_no2 = ""; var srch_req_no3 = ""; var srch_req_no4 = ""; var prj_type1 = ""; var prj_type2 = ""; var prj_type3 = ""; var prj_type4 = "";
                
                var subproject = $('#spname').val();
                
               
                var altbsurch = $("#search_input_all").val();

                 
                var query = "";
                

                    if(prj_type == "EPC" || prj_type == "Office"){

                     
                    if(subproject){
                     srch_sp_name1=" AND c.`id` = '"+subproject+"'";
                  }
                     prj_type1 = " AND x.`project_type` LIKE '"+prj_type+"'";
                  if(pname){
                     srch_p_name1=" AND e.`id` = '"+pname+"'";
                     } 
                     if(req_no){
                     srch_req_no1=" AND x.`reqno` LIKE '%"+req_no+"%'";  
                      } 
                      if(prj_type == "EPC"){
                      query += "SELECT * FROM (SELECT x.`reqno`, x.`project_type`, e.`pname`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_order` y,`prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e WHERE 1 "+prj_type1+" "+srch_req_no1+" "+srch_p_name1+"  "+srch_sp_name1+"  AND y.`id` = x.`project_name` AND y.`project_name` = e.`id` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('EPC')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno`) AS t WHERE 1";
                   } if(prj_type == "Office"){
                      query += "SELECT * FROM (SELECT x.`reqno`, x.`project_type`, e.`pname`, c.`spname`, d.`alias_name`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d, `prj_project` e WHERE 1 "+prj_type2+" "+srch_req_no1+" "+srch_p_name1+"  "+srch_sp_name1+" AND x.`project_name` = e.`id` AND x.`unique_id` = a.`unique_id` AND x.`sp_id` = c.`id` AND x.`sub_work` = d.`id` AND x.`project_type` in('Office')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno`) AS t WHERE 1";
                   }

                    } if(prj_type == "CMC"){

                     prj_type2 = " AND 'CMC' LIKE '"+prj_type+"'";
                     if(req_no){
                        srch_req_no2=" AND x.`cmcpr_no` LIKE '%"+req_no+"%'";
                     }
                         if(pname){
                        srch_p_name2="AND x.`project_id` = '"+pname+"'";
                     }
                        if(subproject){
                         srch_sp_name1=" AND y.`id` = '"+subproject+"'";
                      }
                       query += "SELECT * FROM (SELECT x.`cmcpr_no` as reqno, 'CMC' as project_type, e.`pname`, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `main_pr_req` x,`prj_subproject` y, `main_approval_accept` z, `prj_project` e  WHERE 1 "+prj_type3+" "+srch_req_no2+" "+srch_p_name2+"  "+srch_sp_name1+"  AND x.`project_id` = e.`id` AND x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`cmcpr_no`) AS t WHERE 1";

                     } if(prj_type == "RESCOCMC"){
                        prj_type3 = " AND 'RESCOCMC' LIKE '"+prj_type+"'";
                        if(req_no){
                        srch_req_no3=" AND x.`rescopr_no` LIKE '%"+req_no+"%'";
                     }
                         if(pname){
                        srch_p_name2="AND x.`project_id` = '"+pname+"'";
                     }
                        if(subproject){
                         srch_sp_name1=" AND y.`id` = '"+subproject+"'";
                      }
                       query += "SELECT * FROM (SELECT x.`rescopr_no` as reqno, 'RESCOCMC' as project_type, e.`pname`, y.`spname`, '' as alias_name, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `resco_pr_req` x,`prj_subproject` y, `resco_approval_accept` z, `prj_project` e  WHERE 1 "+prj_type1+" "+srch_req_no3+" "+srch_p_name2+"  "+srch_sp_name1+"  AND x.`project_id` = e.`id` AND x.`subprj_id`=y.`id` AND z.`rel_id` = x.`id` AND x.`approval`= '2' GROUP BY x.`rescopr_no`) AS t WHERE 1";
                     }

                     if(prj_type == "ASSET"){

                     prj_type4 = " AND 'ASSET' LIKE '"+prj_type+"'";
                         if(pname){
                         srch_p_name4=" AND x.`project` = '+p_name+'";
                      }
                      if(req_no){
                         srch_req_no4=" AND x.`aset_pr_no` LIKE '%"+req_no+"%'";
                      }
                         if(subproject){
                         srch_sp_name1=" AND y.`id` = '"+subproject+"'";
                      }

                       query += "SELECT * FROM (SELECT x.`aset_pr_no` as reqno, 'ASSETS' as project_type, e.`pname`, '' as spname, '' as alias_name, x.`created_on`, y.`date` as approve_date FROM `aset_pr` x, `aset_req_details` y, `prj_project` e WHERE 1 "+prj_type4+" "+srch_req_no4+" "+srch_p_name4+" AND x.`project` = e.`id` AND x.id = y.asset_id AND x.`status`= '1'  GROUP BY x.`aset_pr_no`) AS t WHERE 1";

                     }

                     
                   if(prj_type==""){  

                    
query += "SELECT * FROM (SELECT x.`reqno`, x.`project_type`, e.`pname`, c.`spname`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x JOIN `prj_order` y ON y.`id` = x.`project_name` JOIN `prj_req_approval` a ON x.`unique_id` = a.`unique_id` JOIN `prj_subproject` c ON x.`sp_id` = c.`id` JOIN `prj_project` e ON  y.`project_name` = e.`id` WHERE 1  AND x.`project_type` in('EPC')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT x.`reqno`, x.`project_type`, e.`pname`, c.`spname`, x.`created_on`, a.`approval_date` as approve_date FROM `prj_requisition` x JOIN `prj_req_approval` a ON x.`unique_id` = a.`unique_id` JOIN `prj_subproject` c ON x.`sp_id` = c.`id` JOIN `prj_project` e ON x.`project_name` = e.`id` WHERE 1  AND x.`project_type` in('Office')  AND a.`approve` NOT IN('0','2') GROUP BY x.`reqno` UNION ALL SELECT x.`cmcpr_no` as reqno, 'CMC' as project_type, e.`pname`, y.`spname`, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `main_pr_req` x JOIN `prj_subproject` y ON x.`subprj_id`=y.`id` JOIN `main_approval_accept` z ON z.`rel_id` = x.`id` JOIN `prj_project` e ON x.`project_id` = e.`id` WHERE 1  AND x.`approval`= '2' GROUP BY x.`cmcpr_no` UNION ALL SELECT x.`rescopr_no` as reqno, 'RESCOCMC' as project_type, e.`pname`, y.`spname`, x.`present_date` as created_on, z.`approve_dt` as approve_date FROM `resco_pr_req` x JOIN `prj_subproject` y ON x.`subprj_id`=y.`id` JOIN `resco_approval_accept` z ON z.`rel_id` = x.`id` JOIN `prj_project` e  ON x.`project_id` = e.`id` WHERE 1  AND x.`approval`= '2' GROUP BY x.`rescopr_no` UNION ALL SELECT x.`aset_pr_no` as reqno, 'ASSETS' as project_type, e.`pname`, '' as spname, x.`created_on`, y.`date` as approve_date FROM `aset_pr` x JOIN `aset_req_details` y ON x.`id` = y.`asset_id` JOIN `prj_project` e ON x.`project` = e.`id`WHERE 1  AND x.`status`= '1'  GROUP BY x.`aset_pr_no`) AS t WHERE 1";

                    
}
                     
                    
              
           
              if(fdt!='' && tdt!=''){
                   query += " AND date(t.`approve_date`) BETWEEN '"+fdt+"' AND '"+tdt+"'";
               } else if(fdt!=''){
                  query += " AND date(t.`approve_date`) = '"+fdt+"'";
               } else if(tdt!=''){
                  query += " AND date(t.`approve_date`) = '"+tdt+"'";
               }
                 
               
               
               
              if(altbsurch !=""){
                 query += " AND ( date(t.`approve_date`) LIKE '%"+altbsurch+"%' OR t.`reqno` LIKE '%"+altbsurch+"%' OR t.`project_type` LIKE '%"+altbsurch+"%' OR t.`pname` LIKE '%"+altbsurch+"%' OR t.`spname` LIKE '%"+altbsurch+"%' OR t.`approve_date` LIKE '%"+altbsurch+"%')";
              }
              

               var ascsortfield, ascsortfield, sortby, field = '';
               ascsortfield = $(".asc").attr('id');
               descsortfield = $(".desc").attr('id');
               
               if(ascsortfield){
                sortby = " ASC";
                field = ascsortfield;
               } else if(descsortfield){
                sortby =  " DESC";
                field = descsortfield; 
               } else{
                 sortby = " ORDER BY t.`created_on` DESC";
               }
               
                if(field=='id'){
                  query += " ORDER BY t.`created_on`";
               }
               
               if(field=='approve_date'){
                  query += " ORDER BY t.`approve_date`";
               }
               if(field=='pr_no'){
                query += " ORDER BY t.`reqno`";
               }
               
               if(field=='pname'){
                  query += " ORDER BY t.`pname`";
               }
               if(field=='spname'){
                  query += " ORDER BY t.`spname`";
               }
               if(field=='prj_type'){
                  query += " ORDER BY t.`project_type`";
               }
               
               query += sortby;
               console.log(query);
    
                $.ajax({
                    url:"get_data_table.php",
                    method:"POST",                   
                    data:{query:query,page:current,limit:limit,pageName:'pr_supply_delay',start:start},
                    beforeSend: function() {
                        $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                    },                    
                    success:function(data)
                    { 
                        
                        var obj = jQuery.parseJSON(data);
                        $('tbody').html(obj['tbl']);
                        $('#rows_count').html(obj['pgHtml']);
                    }
                })
            }
            
            function navPage(current){ 
              $('li.page-item').removeClass('active');              
              $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
              load_data(current);
         }
        $(document).ready(function(){
            load_data(); 
            $('#pro_id th').addClass('text-uppercase text-center'); 
        });  
        $("#proje_type").change(function(){ 

         var prj = $("#project").val();

         var typ = $(this).val();

         $.ajax({

                    url:"get_rqston_prj.php",

                    data:{ptm_typ:typ},

                    type:'POST',

                    success:function(response) {

                      var resp = $.trim(response);

                      $("#project").html(resp);

                      $("#spname").html('<option value="">------- Select --------</option>');

                    $("#req_no").html('<option value="">------- Select --------</option>');

                    

                                              }
         });

  });
      $("#project").change(function(){          

                var prj = $("#project").val();

                var typ = $("#proje_type").val();

              

                $.ajax({

                    url:"getnewpo1.php",

                    data:{p_id:prj,ptm_typ:typ},

                    type:'POST',

                    success:function(response) {

                      var resp = $.trim(response);

                      $("#spname").html(resp);


                    $("#req_no").html('<option value="">------- Select --------</option>');
        }
});

}); 
      $("#spname").change(function(){ 

         

                var prj = $("#project").val();



                var sprj = $("#spname").val();



                var typ = $("#proje_type").val();



              

                  $.ajax({

                    url:"getnewpo1.php",

                    data:{p_id:prj,sp_id:sprj,ptm_typ:typ},

                    type:'POST',

                    success:function(response) {

                      var resp = $.trim(response);

                      $("#req_no").html(resp);



                                              }

                          });

                                                });
        $('#pro_id th').on("click", function(){                 
                if ($(this).hasClass("desc")){
                   $('#pro_id th').removeClass('desc');
                   $('#pro_id th').removeClass('asc');
                    $(this).addClass('asc');
                    
                } else{
                    $('#pro_id th').removeClass('desc');
                    $('#pro_id th').removeClass('asc');
                    $(this).addClass('desc');

                   
                }
                load_data(); 
            });
       
</script>