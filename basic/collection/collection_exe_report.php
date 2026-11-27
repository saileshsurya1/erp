<?php
   require_once('../auth.php'); 
   require_once('../config.php'); 
   require_once('../new_header.php'); //-  for header 
 

   //  $project = $_GET['prj'];
   //  $subproject = $_GET['subprj'];
?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: RESCO Module 
   # Page Name: add_material_detail.php 
   # About Page: add material list to the product details
           
   # Creation By: Manaswini Samantaray 
   # Creation Date: 2021-08-03
   
   # Modification By: Puja Verma
   # Modification Date: 2022-08-16 
   
   # Linked Page(s): add_material_detail.php,mat_replace.php,add_component.php,accept_detail.php
   # Database Tables: 
   
   -->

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
   #proid th{
   cursor: pointer;
   }
   #pro_id th.sorting:after, #proid th.sorting.asc:after, #proid th.sorting.desc:after {                 
   float: none;
   margin-left: 0.5em;
   font-family: "Font Awesome 6 Pro";
   color: rgba(50,50,50,.5);
   }
   #proid th.sorting:after{
   content: "\f0dc"; 
   }
   #proid th.sorting.asc:after {
   content: "\f0de";
   }
   #proid th.sorting.desc:after {
   content: "\f0dd";
   }
   #proid th.actv,
   #proid td.actv {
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
         <h5 class="alert-success p-3"><center>Executive wise Collection Report</center></h5>
         
      </div>
   </div>
 
  
           
          
            
   <div class="row"> 
     
      
      <div class="col-lg-12 col-md-12">
         <div class="panel tabbed-panel panel-info mt-1">
            <!-- <form method="POST" id="exportForm"> -->
            <div class="bg-info clearfix">
               <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 p-0 pull-left">
                 
               <ul class="border-0 nav nav-tabs tabtop">
                  <li class="active"><a  onClick='getValStatus(1)' data-toggle="tab" aria-expanded="false"><b>Project</b></a></li>
                  <li class=""><a onClick='getValStatus(2)' data-toggle="tab" aria-expanded="false"><b>CMC</b></a></li>
               </ul>
                
                  
                 
                  <input type="hidden" name="sts" id="sts" value="1">
                  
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
                     <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="get_excelpdf(1);" target="_blank"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a> -->
                     <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="get_excelpdf(2);" target="_blank"></i></a>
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
                           <label for="sub_id"><b>Executive Name:</b></label>
                           <select name="exe_id" id="exe_id" class="form-control select2" onchange="load_data('',0);">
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
                           <label for="frm_dt">From Date</label>
                           <div class='input-group date' id='datetimepicker1'>
                              <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['frmdate']) ? $_GET['frmdate'] : '' ?>" name="frmdate" id="frmdate" readonly>
                              <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                           </div>
                     </div>
                     <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                           <label for="to_dt">To Date</label>
                           <div class='input-group date' id='datetimepicker2'>
                              <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['todate']) ? $_GET['todate'] : '' ?>" name="todate" id="todate" readonly>
                              <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                           </div>
                     </div>
                     <div class="col-lg-1 col-md-1 col-sm-4 col-xs-2">
                        <a  type="button" class="btn btn-info mt-2" onClick="window.location.href='sd_report.php';"><span class="glyphicon glyphicon-refresh"></span></a>
                     </div>
                  </div>
                  <div class="row" >
                     <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                     </div>
                     <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                     </div>
                     <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                     </div>
                     <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                     </div>
                     <div class="col-lg-1 col-md-1 col-sm-4 col-xs-2">
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-3 col-xs-4 mt-2">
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
                     <div class="col-lg-1 col-md-1 col-sm-2 col-xs-2 mt-2">
                        <div class="dropdown">
                           <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
               <div class="tab-content" id="">
                  <div class="table-responsive">
                     <table class="table table-striped w-100" id='proid'>
                        <thead>
                            <tr class="bg-dark"> 
                                <th>SL.NO.</th>
                                <th id='exe'>Collection Exe</th>
                                <th id='prj'>PROJECT</th>
                                <th id='sp'>SUBPROJECT</th> 
                                <th>DATE</th>
                                <th>INSTRUMENT DATE</th>
                                <th>PI INV No.</th>
                                <th>PI BILL VALUE</th>
                                <th>PI COLLECTED</th>
                                <th>PI RECEIVED AMT</th>
                                <th>PI DEDUCTION</th>
                                <th>EI INV No.</th>
                                <th>COLLECTION DATE</th>
                                <th>EI BILL VALUE</th>
                                <th>EI BASIC</th> 
                                <th>EI GST</th>
                                <th>EI COLL AMT</th>
                                <th>EI RECEIVED AMT</th>
                                <th>EI DEDUCTION</th> 
                                <th>NCD</th> 
                                <th>CD</th>
                            </tr> 		
                        </thead>
                        <?php
                        $result1="SELECT y.*,x.EI_invoice_no,z.collection_exe,e.fullname AS emp_name,p.pname,sp.spname,z.dated,z.ins_date,z.unique_id AS uniq_id,z.EI_rcvd_amt,z.EI_deduct_amt,z.PI_inv_no,x.unique_id AS collc_unique_id,x.coll_date,x.invoice_amount,x.basi_value,x.gst_value,x.coll_amount,x.deduction,x.cash_rcv FROM prj_project p,prj_subproject sp,mstr_emp e,coll_collection x,prj_billprint_ei y,prj_billprint_ei_dtl z WHERE x.type='1' AND x.EI_invoice_no=y.EI_inv_no AND y.EI_inv_no=z.EI_inv_no AND z.collection_exe=e.id AND y.project_id=p.id AND y.sp_id=sp.id";

                        $result2="SELECT y.*, x.EI_invoice_no,y.collection_exe,e.fullname AS emp_name,p.pname,sp.spname,y.dated,y.ins_date,x.unique_id AS collc_unique_id,x.coll_date,x.invoice_amount,x.basi_value,x.gst_value,x.coll_amount,x.deduction,x.cash_rcv FROM prj_project p,prj_subproject sp,mstr_emp e,coll_collection x,coll_cmc_billprint_ei y WHERE x.type='2' AND x.EI_invoice_no=y.EI_inv_no AND y.collection_exe=e.id AND y.project_id=p.id AND y.sp_id=sp.id";
                        ?>
                        <tbody>
                        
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
     let th = $('#proid th').map(function () {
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
           $('#proid td, #proid th').show();
           $('.table_column_filter .toggles :checkbox').prop('checked', true);
         } else {
           $('#proid td, #proid th').hide();
           $('.table_column_filter .toggles :checkbox').prop('checked', false);
         }
         $('#proid td, #proid th').toggle(status);
       } else {
         $('#proid td:nth-child(' + (th.indexOf(value) + 1) + '), #proid th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
       }
     }
     $form.on('change', toggleColumn);
     
   });
    $(".table_filtericon").click("on", function(){
       $(".table_column_filter").toggleClass("open");
   });  
</script>
<script>





   function load_data(current, start){ 
    
      var limit = $('#maxRows').val();
      $('#proid td, #proid th').show();
      $('.table_column_filter .toggles :checkbox').prop('checked', true);

      if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }

      var pro_id = $('#pro_id').val();
      var sub_id = $('#sub_id').val();
      var exe_id = $('#exe_id').val();
      var sts = $('#sts').val();
      if(sts==1){
         var query = "<?php echo $result1; ?>";
      }else{
         var query = "<?php echo $result2; ?>";
      }
      

      


      if(pro_id != ""){
      if(sub_id == ""){
         getSubProject(pro_id);  
      }       
      }else{
      getSubProject(pro_id); 
      }

      if (pro_id != '') {
            query += " AND y.project_id = '" + pro_id + "'";
      }
      if (sub_id != '') {
            query += " AND y.`sp_id` = '" + sub_id + "'";
      }

      if (exe_id != '') {
            query += " AND z.`collection_exe` = '" + exe_id + "'";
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
         if(sts==1){
         sortby = " ORDER BY z.`collection_exe`";
         }else{
         sortby = " ORDER BY y.`collection_exe`";
         }
      }

      if (field == 'prj') {
         query += " ORDER BY prj.project_name";
      }
      if (field == 'sp') {
            query += " ORDER BY sprj.`sp_name`";
      }
      if (field == 'exe') {
            query += " ORDER BY e.`emp_name`";
      }

      query += sortby;

      //alert(query);

      var act = "view_col_rpt_ajax";
      $.ajax({
         url:"get_collection_exe_report.php", 
         method:"POST",                   
         data:{action:act,page:current,limit:limit,start:start,pro_id:pro_id,sub_id:sub_id,exe_id:exe_id,query:query,sts:sts},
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
            $('tbody').html(obj['tbl']);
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
     //load_data(); 
     $('#proid th').addClass('sorting');            
   
   }); 

   $('#proid th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#proid th').removeClass('desc');
            $('#prproido_id th').removeClass('asc');
            $(this).addClass('asc');

        } else {
            $('#proid th').removeClass('desc');
            $('#proid th').removeClass('asc');
            $(this).addClass('desc');


        }
        load_data();
    });
</script>


<script>
   
     
  function get_excelpdf(option){
   var pro_id = $('#pro_id').val();
      var sub_id = $('#sub_id').val();
      var exe_id = $('#exe_id').val();
      var sts = $('#sts').val();
      if(sts==1){
         var query = "<?php echo $result1; ?>";
      }else{
         var query = "<?php echo $result2; ?>";
      }
      

      


      if(pro_id != ""){
      if(sub_id == ""){
         getSubProject(pro_id);  
      }       
      }else{
      getSubProject(pro_id); 
      }

      if (pro_id != '') {
            query += " AND y.project_id = '" + pro_id + "'";
      }
      if (sub_id != '') {
            query += " AND y.`sp_id` = '" + sub_id + "'";
      }

      if (exe_id != '') {
            query += " AND z.`collection_exe` = '" + exe_id + "'";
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
         if(sts==1){
         sortby = " ORDER BY z.`collection_exe`";
         }else{
         sortby = " ORDER BY y.`collection_exe`";
         }
      }

      if (field == 'prj') {
         query += " ORDER BY prj.project_name";
      }
      if (field == 'sp') {
            query += " ORDER BY sprj.`sp_name`";
      }
      if (field == 'exe') {
            query += " ORDER BY e.`emp_name`";
      }

      query += sortby;
      //alert(query);
      if(option ==1){
         var dwnld_type = 'dwnld_pdf';
      window.location.replace("download_exe_collection_report_excel.php?action=" + query + "& dwnld_type=" + dwnld_type + "& pro_id=" + pro_id + "& sub_id=" + sub_id + "& exe_id=" + exe_id + "& sts=" + sts);
      }if(option ==2){
         var dwnld_type = 'dwnld_excel';
      window.location.replace("download_exe_collection_report_excel.php?action=" + query + "& dwnld_type=" + dwnld_type + "& pro_id=" + pro_id + "& sub_id=" + sub_id + "& exe_id=" + exe_id + "& sts=" + sts);
      }
   }
   $(document).ready(function(){
    load_data(); 
    //$('#pro_id th').addClass('sorting');            

   });
  </script> 