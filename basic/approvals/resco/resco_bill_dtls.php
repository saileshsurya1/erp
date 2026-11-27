<?php 
  require_once('../../auth.php');
  require_once('../../config.php');
  include('../functions.php'); 
?>
<!-- Data tables-->
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">
<script>
  $(document).ready(function(){
    //Pagination numbers
    $('#mypend').DataTable({
      "pagingType": "simple_numbers"
    });
  });
</script>
<div class ="row">
  <div class="col-lg-12">
    <div class="panel panel-default">
      <div class="panel-body">
        <!-- uy -->
        <div class="panel tabbed-panel panel-primary">
          <div class="panel-heading clearfix">
            <div style="margin-left:20px;">
              <ul class="nav nav-tabs" style="font-weight: bold">
                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings (<?php echo total_bill($con,$sessionid); ?>)</a></li>
              </ul>
            </div>
          </div>
          <div class="panel-body">
            <div class="tab-content">
              <div class="tab-pane fade active in" id="tab-primary-2">
                <div class="table-responsive">
                  <table id="mypend" class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                      <tr style="background-color:#d6e6ef;">
                        <th style="width: 40px;">SNO</th>
                        <th class="text-center">Project</th>
                        <th class="text-center ">Sub Project</th>
                        <th class="text-center ">Unit Name</th>
                        <th class="text-center ">Request Date</th>
                        <th class="text-center ">Previous Date</th>
                        <th class="text-center ">Previous Reading</th>
                        <th class="text-center ">BILL Date</th>
                        <th class="text-center ">Present Reading</th>
                        <th class="text-center ">Generation</th>
                        <th class="text-center ">Bill Amount</th>
                        <th class="text-center ">Bill Status</th>
                        <th class="text-center ">Reading Status</th>
                        <th class="text-center ">Email Status</th>
                        <th class="text-center ">Pending With</th>
                        <th class="text-center ">Details</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $fstapp = array("94"); // 94=Arun indeever
                      $sendapp = array("765"); //765=Manoranjan Patra
                      $session_id = $_SESSION['ERP_SESS_ID'];
                      if(in_array($session_id, $fstapp)){
                        $get_apvl = mysqli_query($con, "SELECT bil_invic.*, bil_invic.id AS prmanetid,prj.pname, sub_prj.spname,rescountbil.unitname,rescountbil.id AS rescountbilnm_id FROM `resco_bill_unitvalu_invice` bil_invic
                            LEFT JOIN `prj_project` prj ON bil_invic.p_id=prj.id
                            LEFT JOIN `prj_subproject` sub_prj ON bil_invic.sub_id=sub_prj.id
                            LEFT JOIN `resco_unitbill` rescountbil ON bil_invic.grupbmsid=rescountbil.id
                            WHERE bil_invic.status='1' AND bil_invic.`apval_status` IN ('0') ORDER BY id DESC");
                      }else if(in_array($session_id, $sendapp)){
                        $get_apvl = mysqli_query($con, "SELECT bil_invic.*, bil_invic.id AS prmanetid,prj.pname, sub_prj.spname,rescountbil.unitname,rescountbil.id AS rescountbilnm_id FROM `resco_bill_unitvalu_invice` bil_invic
                            LEFT JOIN `prj_project` prj ON bil_invic.p_id=prj.id
                            LEFT JOIN `prj_subproject` sub_prj ON bil_invic.sub_id=sub_prj.id
                            LEFT JOIN `resco_unitbill` rescountbil ON bil_invic.grupbmsid=rescountbil.id
                            WHERE bil_invic.status='1' AND bil_invic.`apval_status` IN ('2') ORDER BY id DESC");
                      }
                      $i = 0;
                      if(mysqli_num_rows($get_apvl) > 0){
                        while($ftch_dtls = $get_apvl->fetch_object()){
                          $i++;
                          $rescountbilnm_id = $ftch_dtls->rescountbilnm_id; //unitname id
                          $prmanetid = $ftch_dtls->prmanetid;
                          $prj_nm = $ftch_dtls->pname;
                          $subprj_nm = $ftch_dtls->spname;
                          $untnm = $ftch_dtls->unitname;
                          $invice_date = date('d-m-Y', strtotime($ftch_dtls->invice_dat));
                          $prev_date = date('d-m-Y', strtotime($ftch_dtls->prev_dat));
                          $bill_date = date('d-m-Y', strtotime($ftch_dtls->bill_dat));

                          $total_presntrd = $ftch_dtls->totl_presnt_rd_fst;
                          $total_genratn=  $ftch_dtls->totl_genratn_fst;
                          $total_prevrd = $total_presntrd - $total_genratn;

                          $email_stats = $ftch_dtls->email_stats;
                          $apval_status = $ftch_dtls->apval_status;
                          $aproval_by = $ftch_dtls->aproval_by;
                          $bill_amnt = $ftch_dtls->total_value_amnt;

                          if($apval_status =='0'){ 
                              $stus = '<b style=color:blue;>Raised</b>'; }
                          if($apval_status =='1'){ 
                              $stus = '<b style=color:green;>Approved</b>'; }
                          if($apval_status =='2'){ 
                              $stus = '<b style=color:#31b0d5;>Passed</b>'; }
                          if($apval_status =='6'){ 
                              $stus = '<b style=color:#0f6d69;>Recheck</b>'; }
                          if($apval_status =='7'){ 
                              $stus = '<b style=color:red;>Reject</b>'; }
                          //== get reading status 
                          $mtch_indivdualbms = mysqli_query($con,"SELECT COUNT(x.unity) AS cunttotl1 FROM `resco_untbill_details` x WHERE x.`pid`=".$rescountbilnm_id." AND x.status='1'");
                          
                          $ftch_indivdualbms =  mysqli_fetch_object($mtch_indivdualbms);
                          $totl_cuntbms = $ftch_indivdualbms->cunttotl1;   // count unit of set unit 

                          $get_billing_tbldata = mysqli_query($con, "SELECT COUNT(indibisulbms_id) AS cunttotl FROM `resco_bill_unitvalu` WHERE `bil_invic_id`=".$prmanetid." ");
                          /*$reading_stat= "SELECT COUNT(indibisulbms_id) AS cunttotl FROM `resco_bill_unitvalu` WHERE `bil_invic_id`='$ftch_dtls->prmanetid'";*/
                          $ftch_billing_tbldata = mysqli_fetch_object($get_billing_tbldata);
                          $totl_singlbms = $ftch_billing_tbldata->cunttotl;
                          if($totl_singlbms == $totl_cuntbms)$reading_stat= '<b style=color:green;>CAPTURED</b>';
                          if($totl_singlbms != $totl_cuntbms)$reading_stat='<b>NOT CAPTURED</b>';
                          //== email status
                          if($email_stats =='0')$email_st= '<b style=color:orange;>Not Send</b>';
                          if($email_stats =='1')$email_st= '<b style=color:green;>Send</b>';
                          //== pending with status
                          $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$aproval_by'");
                          $fetch_name = mysqli_fetch_object($name);
                          $fetch_name->fullname;

                          if($apval_status=='0')$pending_with = "<span style='color: #0f6d69;'>Pending With Arun Indeever</span>";
                          if($apval_status=='2')$pending_with = "<span style='color: #0f6d69;'>Pending With Manoranjan Patra</span>";
                          if($apval_status=='1')$pending_with = "<span style='color: #0f6d69;'>Approved By $fetch_name->fullname </span>";
                          if($apval_status=='6')$pending_with = "<span style='color: #0f6d69;'>Recheck By $fetch_name->fullname </span>";
                          if($apval_status=='7')$pending_with = "<span style='color: #0f6d69;'>Rejected By $fetch_name->fullname </span>";
                            ?>
                            <tr>
                              <td><?php echo $i;?></td> 
                              <td><?php echo $prj_nm;?></td> 
                              <td><?php echo $subprj_nm;?></td> 
                              <td><?php echo $untnm;?></td> 
                              <td><?php echo $invice_date;?></td> 
                              <td><?php echo $prev_date;?></td> 
                              <td><?php echo $total_prevrd;?></td> 
                              <td><?php echo $bill_date;?></td> 
                              <td><?php echo $total_presntrd;?></td> 
                              <td><?php echo $total_genratn;?></td> 
                              <td><?php echo $bill_amnt;?></td> 
                              <td><?php echo $stus;?></td> 
                              <td><?php echo $reading_stat;?></td> 
                              <td><?php echo $email_st;?></td> 
                              <td><?php echo $pending_with;?></td> 
                              <td>
                                <a href="../resco/resco_panel/unit_bill_apvllist_view.php?id=<?=$prmanetid?>&p_id=<?php echo $ftch_dtls->p_id; ?>&sub_id=<?php echo $ftch_dtls->sub_id; ?>&unt_id=<?php echo $ftch_dtls->grupbmsid; ?>&bill_dt=<?php echo $ftch_dtls->bill_dat; ?>&types=pendings" class="text-decoration-none">
                                  <button type="button" class="btn btn-primary mb-1 mr-1"><i class="fa fa-eye"></i> View</button>
                                </a>
                              </td>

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
          </div>
        </div>
        <!-- /.table-responsive -->
      </div>
      <!-- panel body ends-->
    </div>
  </div>
</div>
