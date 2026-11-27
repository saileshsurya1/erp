<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); 

  $arr_dept_head=array("1200"); //1st approver ( M. Madhan)
  $second_approver = array("1","12","42","895"); //2nd approver (Kamlesh Sir, Akhilesh Sir, Diksha, Babita Ma’am)
  $third_approver = array("87","20","43"); //3rd approver (Sangram Sir and Add Umesh Ch Rout,Rohit Mallik)
?>
<?php require_once('../../../new_header.php'); ?>


  <script>
    $(document).ready(function(){
      startclock ();
    })
  </script>

  <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h4 class="page-header alert-success p-3">LC Request List</h4>
                     <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
                  </div>
                  <!-- /.col-lg-12 -->
               </div>
               <div class ="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="panel panel-default">

                        <div class="panel-body">
                           <!-- uy -->
                           <div class="panel tabbed-panel panel-primary border-0">
                              <div class="panel-heading clearfix">

                                    <ul class="nav nav-tabs" style="font-weight: bold">
                                       <?php 
                                          if( in_array($sessionid, $arr_dept_head) || in_array($sessionid, $second_approver) || in_array($sessionid, $third_approver) )
                                          {
                                            $where_pending = $where_myapprved =  $where_myhold = '';
                                            if ( in_array($sessionid, $arr_dept_head) ) 
                                            {
                                              $where_pending.="aprv_status='0'";
                                              $where_myapprved.="aprvr_stg='1' ";
                                              $where_myhold.="aprvr_stg='7' ";
                                            }
                                          
                                            if ( in_array($sessionid, $second_approver) ) 
                                            {
                                              $where_pending.="aprv_status='1'";
                                              $where_myapprved.="aprvr_stg='2' ";
                                              $where_myhold.="aprvr_stg='8' ";
                                            }
                                          
                                            if ( in_array($sessionid, $third_approver) ) 
                                            {
                                              $where_pending.="aprv_status='2'";
                                              $where_myapprved.="aprvr_stg='3' ";
                                              $where_myhold.="aprvr_stg='9' ";
                                            }
                                          
                                            $pending_lcr_request = mysqli_query($con,"SELECT COUNT(id) AS pending_lcr FROM fin_lcr WHERE ".$where_pending." ");
                                            $fetch_pend_lcr_req = mysqli_fetch_object($pending_lcr_request); 
                                          
                                            $hold_lcr_request = mysqli_query($con,"SELECT COUNT(id) AS myhold_lcr FROM fin_lcr_req_aprv WHERE ".$where_myhold." AND id IN (SELECT MAX(id) FROM fin_lcr_req_aprv GROUP BY lc_rq_id)");
                                            $fetch_hold_lcr_req = mysqli_fetch_object($hold_lcr_request);
                                            ?>
                                       <li class="<?php if (in_array($sessionid, $arr_dept_head) || in_array($sessionid, $second_approver) || in_array($sessionid, $third_approver)) { echo 'active'; } ?>">
                                          <a href="#tab-primary-1" data-toggle="tab" onclick="LCRequestList('pendingLCR_list');">My Pendings (<?php echo $fetch_pend_lcr_req->pending_lcr; ?>)</a>
                                       </li>
                                       <li>
                                          <a href="#tab-primary-1" data-toggle="tab" onclick="LCRequestList('holdLCR_list');">My Hold (<?php echo $fetch_hold_lcr_req->myhold_lcr; ?>)</a>
                                       </li>
                                       <?php
                                          }
                                          ?>

                                    </ul>
                              </div>
                              <div class="panel-body border-0">
                                 <div class="tab-content">
                                    <div class="tab-pane fade in active" id="tab-primary-1">
                                       <div class="table-responsive">
                                          <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                                             <thead>
                                                <tr>
                                                   <th>Sl. No.</th>
                                                   <th>LCR No.</th>
                                                   <th>Date</th>
                                                   <th>Organisation</th>
                                                   <th>Project</th>
                                                   <th>Po Number</th>
                                                   <th>Supplier</th>
                                                   <th>Amount</th>
                                                   <th>Credit Days</th>
                                                   <th>Created By</th>
                                                   <th>Status</th>
                                                   <th>Status Pending With</th>
                                                   <th>Operation</th>
                                                </tr>
                                             </thead>
                                             <tbody id="Lc_request_list">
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
    <?php require_once('../../../new_footer.php'); ?>


  <script type="text/javascript">
    $(document).ready(function(){

      LCRequestList();

    });

    function LCRequestList(tab_type)
    {
      if (tab_type==undefined) 
      {
            <?php if( in_array($sessionid, $arr_dept_head) || in_array($sessionid, $second_approver) || in_array($sessionid, $third_approver) )
                  {
                      $ptype = "pendingLCR_list";
                  }else{
                      $ptype = "";
                  }
            ?>
        var tab_type = '<?php echo $ptype; ?>';
      }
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
        "pagingType": "simple_numbers",
        "destroy": true,
        'ajax': {
            'type':'POST',
            'url':'<?php echo SITE_URL; ?>/basic/finance/LC_Processing/lc_pending/LCRequestList.php',
            'dataType': 'json',
            'data':{
              'tab_type':tab_type
            },
           'dataSrc': function (response) { 
              console.log(response) ; 
              return response;
            }
        },
        'columns': [
           { data: 'cont_num' },
           { data: 'lc_req_no' },
           { data: 'lcrdt' },
           { data: 'organisation' },
           { data: 'proj_name' },
           { data: 'Po_number' },
           { data: 'supplier_name' },
           { data: 'req_amnt' },
           { data: 'cday' },
           { data: 'fullname' },
           { data: 'status' },
           { data: 'status_details' },
           { data: 'action_html' },
        ]

      });
    }
  </script>
