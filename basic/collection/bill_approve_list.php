<?php
   require_once('../auth.php'); 
   require_once('../config.php'); 
   require_once('../new_header.php'); //-  for header 
   $sessionid = $_SESSION['ERP_SESS_ID']; ?>
<?php require_once('collection_approver.php'); ?>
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

   <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <h5 class="alert-success p-3"> <center>Bill Approve List</center></h5>
         
      </div>
   </div>

   <div class="row"> 
        <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
        <?php
        $allreq = mysqli_query($con,"SELECT * FROM prj_billprint");
        $myreq = mysqli_query($con,"SELECT * FROM prj_billprint WHERE prprd_by_id='".$sessionid."' ");
        $approved = mysqli_query($con,"SELECT * FROM prj_billprint WHERE approve_status='7' AND inv_no!='' ");


        ?>
      <div class="col-lg-12 col-md-12">
         <div class="panel tabbed-panel panel-info mt-1">
            <!-- <form method="POST" id="exportForm"> -->
            <div class="panel-heading clearfix p-0 bg-info">
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                   <ul class="nav nav-tabs">
                      <li class="active"><a onClick='getValStatus(1)' data-toggle="tab" aria-expanded="true">All Requests( <?php echo $allreq->num_rows;?> )</a></li>
                      <li class=""><a onClick='getValStatus(2)' data-toggle="tab" aria-expanded="false">My Request( <?php echo $myreq->num_rows;?> )</a></li>
                      <?php  $where_sts = '';

                    //pending request for head

                    if ( in_array($sessionid, $first_approver['dept_head']) ) 
                    {
                    $where_sts = "WHERE approve_status='0' || (approve_status='7' AND inv_no='') ";
                    }

                    if ( in_array($sessionid, $second_approver['dept_head']) ) 
                    {
                    $where_sts = "WHERE approve_status='1' ";
                    }

                    if ( in_array($sessionid, $third_approver['dept_head']) ) 
                    {
                    $where_sts = "WHERE approve_status='4' ";
                    }
                    $pending_bill = mysqli_query($con,"SELECT * FROM prj_billprint ".$where_sts." ");

                    if ( (in_array($sessionid, $first_approver['dept_head'])) || (in_array($sessionid, $second_approver['dept_head']))|| (in_array($sessionid, $third_approver['dept_head'])) ) 
                    {
                    ?>
                      <li class=""><a onClick='getValStatus(4)' data-toggle="tab" aria-expanded="false">Pending( <?php echo $pending_bill->num_rows;?> )</a></li>
                    <?php } ?>
                      <li class=""><a onClick='getValStatus(3)' data-toggle="tab" aria-expanded="false">Approved( <?php echo $approved->num_rows;?> )</a></li>
                   </ul>
                   <input type="hidden" name="sts" id="sts" value="1">
                   <input type="hidden" name="tab_type" id="tab_type" value="all_request">
                </div>
                <script>
                  function getValStatus(st){
                     $('#sts').val(st);
                     if(st==1){
                       var tab_type="all_request";
                     }else if(st==2){
                        var tab_type="my_request";
                     }else if(st==4){
                        var tab_type="pending_bill";
                     }else if(st==3){
                        var tab_type="approved_list";
                     }
                     $('#tab_type').val(tab_type);
                     load_data("",0);
                  }
                  </script>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                  <div class="list_icon text-right mr-1">
                     <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="get_excelpdf(1);" target="_blank"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                     <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="get_excelpdf(2);" target="_blank"></i></a>
                     <a href="billprint_request.php" class="btn btn-primary btn-xs fw-bolder">RAISE REQUEST</a>
                  </div>
               </div>
            </div>
            <div class="tab-content">
               <div class="panel-heading clearfix p-0">
                  <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid;?>"> <!--menu-->
                  <div class="form-row">
                     <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                        <div class="form-group mb-1">
                           <label for="p_id"><b>PROJECT NAME:</b></label>
                           <select name="p_id" id="p_id" class="form-control select2" onchange="callFunc(1);">
                           <?php
                              $getprj = mysqli_query($con, "SELECT * FROM `prj_project` WHERE status='1'");
                              echo "<option value='' >--Select Project--</option>";
                              if($getprj->num_rows > 0){
                                while ($ftch_prj = $getprj->fetch_object()) {
                                  echo "<option value='".$ftch_prj->id."'>".$ftch_prj->pname."</option>";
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
                              $getsprj = mysqli_query($con, "SELECT  * FROM `prj_subproject` WHERE status='1' ");
                              echo "<option value='' >--Select Subproject--</option>";
                              if($getsprj->num_rows > 0){
                                while ($ftch_sprj = $getsprj->fetch_object()) {
                                  echo "<option value='".$ftch_sprj->id."'>".$ftch_sprj->spname."</option>";
                                }
                              }
                              ?>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-1 col-md-1 col-sm-4 col-xs-2">
                        <a  type="button" class="btn btn-info mt-2" onClick="history.go(0);"><span class="glyphicon glyphicon-refresh"></span></a>
                     </div>
                     <div class="col-lg-4 col-md-9 col-sm-7 col-xs-4"></div>
                     <div class="col-lg-2 col-md-2 col-sm-3 col-xs-4 mt-2">
                        <div class="num_rows">
                           <!-- Show Numbers Of Rows -->
                           <select class="form-control" name="maxRow" id="maxRows" onChange="load_data('',0)">
                              <option value="10" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                              <option value="25" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                              <option value="50" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                              <option value="100" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                              <option value="200" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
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
                     <table class="table table-striped w-100" id='pro_id'>
                        <thead>
                            <tr class="bg-dark">
                                <th>SL.NO.</th>
                                <th>DATE</th>
                                <th>REQ NO</th>
                                <th>PI INVOICE NO</th>
                                <th>PI INVOICE DATE</th>
                                <th>INSTRUMENT DATE</th>
                                <th>BILL TYPE</th>
                                <th>BASIC %</th>
                                <th>VALUE</th>
                                <th>PROJ</th>
                                <th>SUB PROJ</th>
                                <th>COLLEXE</th>
                                <th>CREATED BY</th>
                                <th>STATUS</th>
                                <th style="text-align:center;">OPERATION</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php 
                              $test = "SELECT bl_prnt.*, prj.pname, sub_prj.spname, emp.fullname
                              FROM prj_billprint AS bl_prnt
                              LEFT JOIN prj_project AS prj ON bl_prnt.project_id = prj.id
                              LEFT JOIN prj_subproject AS sub_prj ON bl_prnt.sp_id = sub_prj.id
                              LEFT JOIN mstr_emp AS emp ON bl_prnt.collection_exe = emp.id
                              ".$where_sts."
                              ORDER BY bl_prnt.id DESC";
                              if(isset($_SESSION['maxRow'])){
                              $limit = $_SESSION['maxRow'];
                              }else{
                              $limit = 10; 
                              }
                              $page = 1;
                              
                              $start = 0;
                              $_SESSION['maxRow']=$limit;
                              $_SESSION['pgNum']=$page;

                              $filter_query = $test . ' LIMIT '.$start.', '.$limit.'';
                              $statement = mysqli_query($con, $test);

                              $total_data = mysqli_num_rows($statement);

                              $result = mysqli_query($con, $filter_query);

                              $output="";
                              $output1="";
                              if($total_data > 0){
                              $i= $start + 1;
                              while($fetch=mysqli_fetch_object($result)){


                              $tot_WS_value = mysqli_query($con,"SELECT SUM(amt_det.igst) AS sum_igst, SUM(amt_det.cgst) AS sum_cgst, SUM(amt_det.sgst) AS sum_sgst, SUM(amt_det.gst_val) AS sum_gst_amt, SUM(amt_det.amount) AS sum_amt_WS 
                              FROM prj_amt_details AS amt_det
                              LEFT JOIN prj_billprint AS p_bilprnt ON amt_det.unique_id = p_bilprnt.unique_id
                              WHERE p_bilprnt.id='".$fetch->id."' AND amt_det.unique_id='".$fetch->unique_id."' ");
                              $fetch_tot_WS_val = mysqli_fetch_object($tot_WS_value);

                              $WS_tval = ( $fetch_tot_WS_val->sum_amt_WS!='' )? $fetch_tot_WS_val->sum_amt_WS : 0 ;

                              $tot_trl_value = mysqli_query($con,"SELECT SUM(amt_det_trl.igst) AS sum_igst, SUM(amt_det_trl.cgst) AS sum_cgst, SUM(amt_det_trl.sgst) AS sum_sgst, SUM(amt_det_trl.gst_val) AS sum_gst_amt, SUM(amt_det_trl.amount) AS sum_amt_trl 
                              FROM prj_amt_trial_details AS amt_det_trl
                              LEFT JOIN prj_billprint AS p_bilprnt ON amt_det_trl.unique_id = p_bilprnt.unique_id
                              WHERE p_bilprnt.id='".$fetch->id."' AND amt_det_trl.unique_id='".$fetch->unique_id."' ");
                              $fetch_tot_trl_val = mysqli_fetch_object($tot_trl_value);

                              $Trial_tval = ( $fetch_tot_trl_val->sum_amt_trl!='' )? $fetch_tot_trl_val->sum_amt_trl : 0 ;

                              $total_val = $WS_tval + $Trial_tval;

                              $createdby = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='".$fetch->prprd_by_id."' ");
                              $res_createdby = mysqli_fetch_object($createdby);

                              if( $fetch->approve_status == '0' )
                              {   
                              $pending_bill="pending_bill";
                              $first_name=get_firstappr_name($first_approver['fullname']);
                              $status = "<b style='color:maroon;'>Pending to ".$first_name."</b>";
                              }

                              if( $fetch->approve_status == '1' )
                              {   
                              $pending_bill="pending_bill";
                              $second_name=get_secondappr_name($second_approver['fullname']);
                              $status = "<b style='color:maroon;'>Pending to ".$second_name."</b>"; //finance approve
                              }

                              if( $fetch->approve_status == '2' )
                              {
                              $first_name=get_firstappr_name($first_approver['fullname']);
                              $status = "<b style='color:orange;'>Recheck by ".$first_name."</b>";
                              }
                              if( $fetch->approve_status == '3' )
                              {
                              $first_name=get_firstappr_name($first_approver['fullname']);
                              $status = "<b style='color:red;'>Rejected by ".$first_name."</b>";
                              }

                              if( $fetch->approve_status == '4' )
                              {   
                              $pending_bill="pending_bill";
                              $final_name=get_finalappr_name($third_approver['fullname']);
                              $status = "<b style='color:maroon;'>Pending to ".$final_name."</b>"; 
                              }

                              if( $fetch->approve_status == '5' )
                              {
                              $second_name=get_secondappr_name($second_approver['fullname']);
                              $status = "<b style='color:orange;'>Recheck by ".$second_name."</b>";
                              }

                              if( $fetch->approve_status == '6' )
                              {
                              $second_name=get_secondappr_name($second_approver['fullname']);
                              $status = "<b style='color:red;'>Rejected by ".$second_name."</b>";
                              }

                              if( $fetch->approve_status == '7' && $fetch->inv_no != '')
                              {
                              $status = "<b style='color:green;'>Approved</b>";
                              }

                              if( $fetch->approve_status == '7' && $fetch->inv_no == '' )
                              {
                              $pending_bill="invoice_bill";
                              $first_name=get_firstappr_name($first_approver['fullname']);
                              $status = "<b style='color:red;'>Pending to ".$first_name." (for PI Invoice)</b>";
                              }

                              if( $fetch->approve_status == '8' )
                              {
                              $final_name=get_finalappr_name($third_approver['fullname']);
                              $status = "<b style='color:orange;'>Recheck by ".$final_name."</b>";
                              }

                              if( $fetch->approve_status == '9' )
                              {
                              $final_name=get_finalappr_name($third_approver['fullname']);
                              $status = "<b style='color:red;'>Rejected by ".$final_name."</b>";
                              }

                              

                              $invoice_dt = ($fetch->invoice_date!='0000-00-00') ? date('d-m-Y',strtotime($fetch->invoice_date)) : '';  

                              $b='<a href="bill_view.php?view_id='.$fetch->id.'&unique_id='.$fetch->unique_id.'" target="blank" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>';

                              $basic_percentage='<button class="btn btn-primary btn-xs" data-toggle="modal" data-target="#myModal" onclick="openModal('.$fetch->id.')"><b>View</b></a>';

                              $output .='<tr>
                              <td>'.$i.'</td>
                              <td>'.$fetch->dated.'</td>
                              <td>'.$fetch->req_no.'</td>
                              <td>'.$fetch->inv_no.'</td>
                              <td>'.$fetch->ins_date.'</td>
                              <td>'.$invoice_dt.'</td>
                              <td>'.$fetch->bill_type.'</td>
                              <td>'.$basic_percentage.'</td>
                              <td>Rs.'.number_format($total_val,2).'</td>
                              <td>'.$fetch->pname.'</td>
                              <td>'.$fetch->spname.'</td>
                              <td>'.$fetch->fullname.'</td>
                              <td>'.$res_createdby->fullname.'</td>
                              <td>'.$status.'</td>
                              <td nowrap style="text-align:center;">'.$b.'</td>
                              </tr>';


                              $i++;
                              }
                              }
                              
                              echo $output;
                           ?>
                        </tbody>

                     </table>
                  </div>
               </div>

               <div id="rows_count">
                  <?php 
                  $end = $limit * $page; 
                  $string = "Showing ". $start ." to ". $end ." of ". $total_data ." entries";

                  $output1 .= '
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
                     <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                        <div class="pagination-container">
                           <nav>
                             <ul class="pagination">';
                                 if($total_data!=0){
                                   $total_links = ceil($total_data/$limit);
                                 }else{
                                   $total_links = 1;
                                 }
                                 
                                 $previous_link = '';
                                 $next_link = '';
                                 $page_link = '';

                                 //echo $total_links;

                                 if($total_links > 4)
                                 {
                                     if($page < 5)
                                     {
                                         for($count = 1; $count <= 5; $count++)
                                         {
                                             $page_array[] = $count;
                                         }
                                         $page_array[] = '...';
                                         $page_array[] = $total_links;
                                     }
                                     else
                                     {
                                         $end_limit = $total_links - 5;
                                         if($page > $end_limit)
                                         {
                                             $page_array[] = 1;
                                             $page_array[] = '...';
                                             for($count = $end_limit; $count <= $total_links; $count++)
                                             {
                                                 $page_array[] = $count;
                                             }    
                                         }else{
                                             $page_array[] = 1;
                                             $page_array[] = '...';
                                             for($count = $page - 1; $count <= $page + 1; $count++)
                                             {
                                                 $page_array[] = $count;
                                             }
                                             $page_array[] = '...';
                                             $page_array[] = $total_links;
                                         }
                                     }
                                 }
                                 else
                                 {  
                                     for($count = 1; $count <= $total_links; $count++)
                                     {
                                         $page_array[] = $count;
                                     }
                                 }

                                 for($count = 0; $count < count($page_array); $count++)
                                 { 
                                     if($page == $page_array[$count])
                                     {
                                         $page_link .= '
                                         <li class="page-item active">
                                           <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].' <span class="sr-only">(current)</span></a>
                                         </li>';

                                         $previous_id = $page_array[$count] - 1;
                                         if($previous_id > 0)
                                         {
                                             $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
                                         }else{
                                             $previous_link = '
                                             <li class="page-item disabled">
                                                 <a class="page-link" href="#">Previous</a>
                                             </li>
                                           ';
                                         }
                                         $next_id = $page_array[$count] + 1;
                                         if($next_id >= $total_links)
                                         {
                                             $next_link = '
                                             <li class="page-item disabled">
                                                 <a class="page-link" href="#">Next</a>
                                             </li>';
                                         }
                                         else
                                         {
                                             $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
                                         }
                                     }else{
                                         if($page_array[$count] == '...')
                                         {
                                             $page_link .= '
                                             <li class="page-item disabled">
                                                 <a class="page-link" href="#">...</a>
                                             </li>';
                                         }
                                         else
                                         {
                                             $page_link .= '
                                             <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>';
                                         }
                                     }  
                                 }

                                 $output1 .= $previous_link . $page_link . $next_link;
                                 $output1 .= '
                             </ul>
                           </nav>
                        </div>
                     </div>
                  </div>';
                  echo $output1;
                  ?>
               </div>
            </div>
            <!-- /.panel-body -->
         </div>
      </div>
   </div>
   </div>
   <script>
      function openModal(id) {
         var parameter = 'basic_percent_modal';
         var rowid = id;
         $.ajax({
            url: "ajax_Collection/basic_percent_collection.php",
            data: {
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
   </script>
   <!--basic % modal-->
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
                        <th>BM/HABIT.</th>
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
         <!-- modal-content -->
      </div>
   </div>
<!--basic % modal end-->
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
     {
      var p_id = $('#p_id').val();
      getSubProject(p_id);
      $('#sub_id').val("");
      load_data('', 0);
     }
     if(opt == 2)
     {
      var p_id = $('#p_id').val();
      
      load_data('', 0);
     }
    }


   function getSubProject(p_id){
      if(p_id!=""){
      var sub_id = $('#sub_id').val();
      $.ajax({
       url:"ajax_Collection/getsubproject_ajax.php", 
       method:"POST",                   
       data:{p_id:p_id},
                        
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
   function load_data(current, start){ 
    
     var limit = $('#maxRows').val();
     $('#pro_id td, #pro_id th').show();
     $('.table_column_filter .toggles :checkbox').prop('checked', true);
     //alert(start);
     if(start!=""){var start= "<?php echo $_SESSION['pgNum'];?>"; }
   
     
     var p_id = $('#p_id').val();
     
     //alert(sts);

     //alert(sub_id);

     if(p_id != ""){
      if(sub_id == ""){
         getSubProject(p_id);  
      }       
     }else{
      getSubProject(p_id); 
     }

     var sub_id = $('#sub_id').val();
     var sts = $('#sts').val();
     var tab_type = $('#tab_type').val();

     //alert(sub_id);
     $.ajax({
       url:"ajax_Collection/new_bill_list_approve.php", 
       method:"POST",                   
       data:{action:"bill_approve_list",page:current,limit:limit,start:start,val:sts,p_id:p_id,sub_id:sub_id,tab_type:tab_type},
       beforeSend: function() {
         $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
       },                  
       success:function(data)
       {
         //alert(data);
         //console.log(data);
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
     //load_data("",0); 
     //$('#pro_id th').addClass('sorting');            
   
   });  
</script>



