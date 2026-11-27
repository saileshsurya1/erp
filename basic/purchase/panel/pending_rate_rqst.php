<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php require_once('../../new_header.php'); ?>

<title>Manage Rate Request : Suryam Group</title>

<?php

if(isset($_REQUEST['apprv_id'])){



$id = $_REQUEST['apprv_id'];

$up_msg = $_POST['up_msg'];

$sel = mysqli_query($con,"SELECT * FROM `pur_rate_request` WHERE `id`=".$id);

$sel_ftch = mysqli_fetch_object($sel);



$no_of = $sel_ftch->no_of_stgs;

$current_no = $sel_ftch->current_no_of_stages;



if($no_of != $current_no){

  

          if($sel_ftch->current_stage == 'Raised'){



            $current = '1';



               }

               else{



                            $req_curnt_id = $sel_ftch->current_stage;

                            $get_last_crnt = explode(" ", $req_curnt_id);

                            $current= $get_last_crnt[1]+1;



                   }

           $current_stage = 'Stage '.$current;        



    $req_nxt_id = $sel_ftch->next_stage;

    $get_last_nxt = explode(" ", $req_nxt_id);

    $next= $get_last_nxt[1]+1;



    $next_stage = 'Stage '.$next;  



$current_no_of_stages = $current_no+1;



$rate_req_id = $_REQUEST['apprv_id'];

$approved_by = $_SESSION['ERP_SESS_ID'];

$created_on = date('Y-m-d H:i:s');

$ipaddress = $_SERVER['REMOTE_ADDR'];



  $nw_qry = mysqli_query($con,"SELECT * FROM `pur_rate_request_apprvl` WHERE `rate_req_id`='$id' order by `id` DESC limit 1;");

  $nw_ftch = mysqli_fetch_object($nw_qry);

  $nw_count = mysqli_num_rows($nw_qry);



                if($nw_count >= 1){





                  $req_auto_id = $nw_ftch->stage_name;

                  $get_last = explode(" ", $req_auto_id);

                  $stage= $get_last[1]+1;





                }

                else {



                  $stage = '1';

                }

           $stage_name ='Stage '.$stage;     



$ins_qry = mysqli_query($con,"INSERT INTO `pur_rate_request_apprvl`(`rate_req_id`, `stage_name`, `dtls_msg`, `approved_by`, `created_on`,`ip_address`, `status`) VALUES ('$rate_req_id', '$stage_name', '$up_msg','$approved_by', '$created_on','$ipaddress', '1')");



$last_id = mysqli_insert_id($con);



if($ins_qry){



  $upqry = mysqli_query($con,"UPDATE `pur_rate_request` SET `current_no_of_stages`='$current_no_of_stages' ,`current_stage`='$current_stage',`next_stage` ='$next_stage' WHERE `id`='$id' ");

}



if($ins_qry){

include_once('tlgrm_rr_aprvl_ntfcn.php'); 

  $msg = "Rate Request Approved Successfully.";?>

  <?php if(isset($_GET['pg'])=='pend_aprvl' && isset($_GET['pg'])){?>

    

     echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
        
     
       
       
      
    <?php  } else{?>
    <script type="text/javascript">
     window.setTimeout(function () {
        window.location = 'pending_rate_rqst.php?msg=<?php echo $msg;?>';
    }, 1000); 
     </script>

   <?php }?>

  

  



 

<?php }



} //end of if statement.



else{

 if($sel_ftch->apprval_flag == '0'){

  $upqry = mysqli_query($con,"UPDATE `pur_rate_request` SET `apprval_flag`='1'  WHERE `id`='$id' ");

}

    $msg = "Rate Request Already Approved."; ?>

         <script type="text/javascript">

    window.setTimeout(function () { 

        window.location = 'pending_rate_rqst.php?msg=<?php echo $msg;?>';

    }, 1000); 

  

  </script>

<?php }

}//end of isset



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
    /*#pro_id th,
    #pro_id td {
        white-space: nowrap;
    }*/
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
  </style>



            <div id="page-wrapper">
                <section class="top-sec">
                    <form name="search" method="post" action="pend_rate_rqst_dwnld.php">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-3">
                            <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">
                             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                                <?php $result_qry = mysqli_query($con, "SELECT x.`id` FROM `pur_rate_request` x,`prj_project`y,`mstr_emp` z,`mstr_rate_rqst_type` a WHERE x.`prj_id`=y.`id` AND x.`req_rr_by_id`=z.`id` AND x.`prj_type`= a.`id` AND x.`status`='1'");
                  $cnt_rate_rqst =mysqli_num_rows($result_qry);
                  $prsn_id = $_SESSION['ERP_SESS_ID'];
                  $result2_qry = mysqli_query($con, "SELECT x.`id` FROM `pur_rate_request` x,`prj_project` y,`mstr_emp` z,`mstr_rate_rqst_type` a,`mstr_rate_rqst_stg_aaprvl` b WHERE x.`prj_id`=y.`id` AND x.`req_rr_by_id`=z.`id` AND x.`status`='1' AND a.`unique_id`=b.`unique_id` AND x.`prj_type`=a.`id` AND IF(x.`current_stage` = 'Rechecked', x.`req_rr_by_id`='$prsn_id', b.`stage_nm`=x.`next_stage` AND b.`apprvl_emp_id`='$prsn_id') AND x.`cncl_flag`= '0' AND x.`no_of_stgs` <> x.`current_no_of_stages` GROUP BY x.`req_no_rr`");
                  $cnt__pend_rate_rqst =mysqli_num_rows($result2_qry);
                  ?>
                  <ul class="nav nav-tabs" id="tab">
                     <li>
                        <a href="mng_rate_rqst.php">All Request <span class="badge"><?php echo $cnt_rate_rqst;?></span></a>
                     </li>
                     <li class="active">
                        <a href="pending_rate_rqst.php">Pending Request <span class="badge"><?php echo $cnt__pend_rate_rqst;?></span></a>
                     </li>
                  </ul>
                             </div>
                             <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                             <h5 class="fw-bolder m-0 pt-1 text-center">Manage Rate Request</h5>
                             </div>
                             <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                <div class="list_icon text-right mr-1">
                                   <button type="submit" title="Download Excel" class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF"><i class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>  
                                   <button type="button" onClick='javascript:location.href="all_pend_rate_rqst_dwnld.php" 'title="All Download Excel" class="alert-info border-0 btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF">
                        <i class="fa-sharp fa-solid fa-file-excel fa-md" style="color: #28c76f;"></i></button>                                  
                                </div>
                             </div>
                          </div>
                          <div class="panel-body p-0">
                     <div class="tab-content p-1">
                          <div class="panel-heading p-1"> 
                        
                        <div class="form-row">
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="proje_type" id="proje_type"  class="form-control select2">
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
                                             <input name="spname" id="spname" class="form-control" type="text" placeholder="Sub Project Name" />
                                          </div>
                                       </div>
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
                                             <input type="text" name="rr_no" id="rr_no" class="form-control" placeholder="RR No" />
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <input type="text" name="material" id="material" class="form-control" placeholder="Material"/>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                          <div class="form-group mb-1">
                                             <input type="text" name="supplier" id="supplier" class="form-control" placeholder="Supplier"/>
                                          </div>
                                       </div>
                                       <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                          <div class="form-group mb-1">
                                             <select name="raised_by" id="raised_by" class="form-control select2">
                                        <option value="">Raised By</option>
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
                                       <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                <div class="text-center">
                                    <input type="button" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
                                </div>
                                </div> 
                                       <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                          <div class="num_rows mb-1">
                                             <!--Show Numbers Of Rows -->
                                             <select class="form-control" name="state" id="maxRows" onChange="load_data()"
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
                                            <input type="text" class="form-control" id="search_input_all" onblur="load_data('', 0)" placeholder="Search...">
                                            <span class="input-group-btn">
                                              <button class="btn btn-primary" type="button">
                                                  <i class="fa fa-search"></i>
                                              </button>
                                            </span>
                                          </div>
                                       </div>
                                       <div class="col-lg-12 col-md-2 col-sm-3 col-xs-6">
                                            <div class="pull-right">
                                              <a class="btn btn-bitbucket pull-left mr-2" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                             <span class="table_filtericon mb-1 pull-left" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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

                 <?php if(isset($_GET['msg'])) {?> <strong class="text-success p-3"><?php echo $_GET['msg'];?></strong><?php } ?>

                                

                            </div>

                            

                            <!-- /.panel-heading -->

                            <div class="panel-body">

                                <div class="table-responsive">

                                    <table class="table table-striped table-bordered table-hover w-100" id='pro_id'>



                                        <thead> 



                                            <tr class="bg-dark"> 

                                             <th>Sl. No.</th>
                                              <th class="sorting" id="rr_no">RR No.</th>
                                              <th class="sorting" id="rfq_date">Date</th>
                                              <th class="sorting" id="mtrls">Material</th>
                                             
                                              <th class="sorting" id="supplier">Supplier</th>
                                              <th class="sorting" id="proje_type">Project Type</th>
                                              <th class="sorting" id="project">Project</th>
                                              <th class="sorting" id="subproject">Sub Project</th>
                                              <th class="sorting" id="org">Organisation</th>
                                              <th>Total Amount</th>
                                              <th class="sorting" id="pl_by">Raised By</th>
                                              <th>Status</th>
                                              <th>Operations</th>  

                                            </tr> 



                                        </thead> 



                                         <tbody>



                                            



<?php





$prsn_id = $_SESSION['ERP_SESS_ID'];

//echo "SELECT x.*,y.`pname`,z.`fullname`, a.prj_type FROM `pur_rate_request` x,`prj_project`y,`mstr_emp` z,`mstr_rate_rqst_type` a,`mstr_rate_rqst_stg_aaprvl` b WHERE x.`prj_id`=y.`id` AND x.`req_rr_by_id`=z.`id` AND x.`status`='1' AND a.`unique_id`=b.`unique_id` AND x.`prj_type`=a.`id` AND b.`stage_nm`=x.`next_stage` AND b.`apprvl_emp_id`='$prsn_id' AND x.`cncl_flag`= '0' ORDER BY x.`id` DESC";

                $result = "SELECT x.*,y.`pname`,z.`fullname`, a.`prj_type`, o.`id` as o_id, o.`organisation` FROM `pur_rate_request` x,`prj_project` y,`mstr_emp` z,`mstr_rate_rqst_type` a,`mstr_rate_rqst_stg_aaprvl` b, `prj_organisation` o WHERE x.`prj_id`=y.`id` AND x.`req_rr_by_id`=z.`id` AND x.`status`='1' AND a.`unique_id`=b.`unique_id` AND x.`prj_type`=a.`id` AND IF(x.`current_stage` = 'Rechecked', x.`req_rr_by_id`='$prsn_id', b.`stage_nm`=x.`next_stage` AND b.`apprvl_emp_id`='$prsn_id') AND x.`cncl_flag`= '0' AND  x.`no_of_stgs` <> x.`current_no_of_stages` AND y.`ptype_org`=o.`id` GROUP BY x.`req_no_rr`";

                                                      ?>
                                        </tbody>



                                    </table>



                                </div>

                                <!-- /.table-responsive -->

                                <div id="rows_count"></div>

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

        <?php require_once('../../new_footer.php'); ?>

        <script>

     






         function rr_cncl(id){



                        //e.preventDefault();



                        var cncl = prompt( 'Why Do You Want To Cancel?');

                         //var id = $(this).attr("id").val();



                       if (cncl != null) {

                      $.ajax({

                    url:"cncl_rate_rqst.php",

                    data:{cancel_rsn:cncl,nw_id:id},

                    type:'POST',

                    success:function(e) {

                     alert('Rate Request Cancelled Successfully');

                    }

                  });

           

} 



 else {

 prompt.close();



 }



          

           

        }

     

 



</script>       



    <script>

     





        function rr_revise(id){



                        //e.preventDefault();



                        var rvise = prompt( 'Why Do You Want To Revise?');

                         //var id = $(this).attr("id");



                       if (rvise != null) {

                      $.ajax({

                    url:"rvise_rate_rqst.php",

                    data:{revise_rsn:rvise,nww_id:id},

                    type:'POST',

                    success:function(e) {

                     alert('Rate Request Revised Successfully');

                    }

                  });

           

} 



 else {

 prompt.close();



 }



          

           

        }

    





</script> 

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

    function load_data(current, start){ 
            var limit = $('#maxRows').val();
            var pgNm = "pend_rate_rqst";            
            $('#pro_id td, #pro_id th').show();
            $('.table_column_filter .toggles :checkbox').prop('checked', true);
            

            if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
                var query = "<?php echo $result;?>";
            

               // Search panel section..............
            var fdt = convertDateFormat($('#id_0').val());
    var tdt = convertDateFormat($('#id_1').val());
                var raised_by = $('#raised_by').val();
                var proje_type = $('#proje_type').val();
                var rr_no = $('#rr_no').val();
                var project = $('#project').val();
                var subproject = $('#spname').val();
               var material = $('#material').val();
                var supplier = $('#supplier').val();
                var altbsurch = $("#search_input_all").val();
                var organisation = $('#organisation').val();
              if(fdt!='' && tdt!=''){
                   query += " AND date(x.`req_dte_rr`) BETWEEN '"+fdt+"' AND '"+tdt+"'";
               } else if(fdt!=''){
                  query += " AND date(x.`req_dte_rr`) = '"+fdt+"'";
               } else if(tdt!=''){
                  query += " AND date(x.`req_dte_rr`) = '"+tdt+"'";
               }
                if(raised_by!=''){
                  query += " AND x.`req_rr_by_id`='"+raised_by+"'";
               } 
               if(rr_no!=''){ 
                  query += " AND x.`req_no_rr` LIKE '%"+rr_no+"%'";
               }
               if(proje_type!=''){
                query += " AND a.prj_type LIKE '%"+proje_type+"%'";
               }
               if(project!=''){
                  query += " AND x.`prj_id` = '"+project+"'";
               }
               if(subproject!=''){
                 query += " AND x.`sub_prjct` LIKE '%"+subproject+"%'";
              }
              if(material!=''){
                 query += " AND x.`mtrls` LIKE '%"+material+"%'";
              }
               if(supplier!=''){
                  query += " AND x.`supplier` LIKE '%"+supplier+"%'";
               }
               if(organisation!=''){
                 query += " AND o.`id` = '"+organisation+"'";
               }
               if(altbsurch !=""){
                    query += " AND ( date(x.`req_dte_rr`) LIKE '%"+altbsurch+"%' OR  x.`req_no_rr` LIKE '%"+altbsurch+"%' OR y.`pname` LIKE '%"+altbsurch+"%' OR a.`prj_type` LIKE '%"+altbsurch+"%' OR z.`fullname` LIKE '%"+altbsurch+"%' OR x.`supplier` LIKE '%"+altbsurch+"%' OR x.`mtrls` LIKE '%"+altbsurch+"%' OR x.`sub_prjct` LIKE '%"+altbsurch+"%' OR o.`organisation` LIKE '%"+altbsurch+"%')"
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
                 sortby = " ORDER BY x.`id` DESC";
               }
               if(field=='pl_by'){
                  query += " ORDER BY z.`fullname`";
               } 
               if(field=='rfq_date'){
                query += " ORDER BY x.`created_on`";
               }
               if(field=='proje_type'){
                  query += " ORDER BY a.`prj_type`";
               }
               if(field=='project'){
                query += " ORDER BY y.`pname`";
               }
               if(field=='subproject'){
                 query += " ORDER BY x.`sub_prjct`";
              }
               if(field=='supplier'){
                  query += " ORDER BY x.`supplier`";
               }
               if(field=='mtrls'){
                  query += " ORDER BY x.`mtrls`";
               }
               if(field=='rr_no'){
                  query += " ORDER BY x.`req_no_rr`";
               }
               if(field=='org'){
                   query += " ORDER BY o.`organisation`";
                   }

               
               query += sortby;
            

            $.ajax({
                url:"get_data_table.php",
                method:"POST",                   
                data:{query:query,page:current,limit:limit,start:start,pageName:pgNm},                    
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },                  
                success:function(data)
                {
                    var obj = jQuery.parseJSON(data);
                    //var obj = JSON.stringify(data);
                    //console.log(obj['tbl']);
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
    $('#pro_id th').addClass('text-center text-uppercase'); 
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
        }
});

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
