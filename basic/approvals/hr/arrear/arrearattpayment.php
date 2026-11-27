
   <?php require_once('../../../config.php'); ?>
<?php include('../../../approvalmatrixfunction.php'); ?>
<?php require_once('../../../auth.php');?>
<!-- Data tables start-->
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
		<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
		<!--  Data tables end// -->
<script>
            $(document).ready(function() { 
            $('#all_request_table').DataTable();
          })
</script>

  
            <div class="row">
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                  <div class="panel tabbed-panel panel-info">
                     <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                           <ul class="nav nav-tabs">
                       </ul>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <h5 class="fw-bolder text-center">Payment for Arrear List</h5>
                    </div>
                    <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                       <div class="list_icon text-right mr-1">
                          
                        </div>
                        </div>
                     </div>
                     <div class="panel-body p-0">
                        <div class="tab-content">
                              
                               <div class="tab-pane fade active in" id="listing_reqtab">
                          
                            <div class="table-responsive">
                                  
                                <table class="table table-striped table-bordered table-hover w-100 table-one" id="all_request_table">
                                        <thead class="bg-dark">
                                          <tr>
                                            <th class="sn">Sl No</th>
                                            <th class="text-center pi">Req. Date</th>
                                            <th class="invoicenum">Req. No.</th>
                                            <th class="text-center rwqno">Req. By</th>
                                            <th class="text-center piinvoicedate">Year</th>
                                            <th class="text-center platform">Month</th>
                                            <th class="text-center engineversion">Organization</th>
                                            <th class="text-center operations">No. of employees</th>
                                            <th class="text-center viewp">Gross Salary</th>
                                            <th class="text-center engineversion">EPF</th>
                                            <th class="text-center operations">ESI</th>
                                            <!--<th class="text-center viewp">Deduction</th>-->
                                            <th class="text-center engineversion">Net</th>
                                            <th class="text-center operations">Status</th>
                                            <th class="text-center operations">Pending With</th>
                                            <th class="text-center viewp">Operation</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       <?php
                                    $query = mysqli_query($con , "SELECT * FROM hr_arrear_salary_mstr WHERE (status= 2 || status = 0) ORDER BY `id` DESC");
                                    $i=1;
                                    while($fetch=mysqli_fetch_object($query)){
                                                $stage_no = $fetch->stage_no;
                                                $stat = $fetch->status;
                                                $url = 'hr/arrear/mngarrearpayment.php';
                                                $menuid = getMenuById($con,$url);// provide menu id
                                                $action_button_show = checkbutton($con,$menuid,$stage_no,$stat);
                                                $empdtls = explode(',',$action_button_show);
                                                if(in_array($sessionid, $empdtls)){
                                        ?>
                                          <tr>
                                         <td class="sn"><?php echo $i;?></td>
                                            <td class="pi"><?php $new_date_created_on = date('d-m-y g:i A', strtotime($fetch->created_on)); echo $new_date_created_on ?></td>
                                            <td class="invoicenum">ARR_ATT<?php echo $fetch->year;?>/<?php echo $fetch->month;?>/<?php echo $fetch->id;?></td>
                                            <td class="rwqno"><?php  $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                               $empdtls = mysqli_fetch_object($empdetails); echo $empdtls->fullname;?></td>
                                            <td class="piinvoicedate"><?php echo $fetch->year;?></td>
                                            <td class="status"><?php echo date('F', mktime(0, 0, 0, $fetch->month, 10));  ?></td>
                                            <td class="platform"><?php
                                            $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org'");
                                            $ftporg= mysqli_fetch_object($orgp);                                      
                                            echo $ftporg->organisation; 
                                            ?></td>
                                            <td class="engineversion"><?php 
                                            $arrear_apply = mysqli_query($con , "SELECT * FROM hr_arrear_salary_detail WHERE arrear_salary_id= '$fetch->id'");
                                            $no_arrear = mysqli_num_rows($arrear_apply);
                                            echo $no_arrear;
                                            ?></td>
                                            <td class="operations"><?php
                                             $arrear_gross = mysqli_query($con , "SELECT SUM(gross) as gross FROM hr_arrear_salary_detail WHERE arrear_salary_id= '$fetch->id'");
                                             $gross=mysqli_fetch_object($arrear_gross);
                                             echo $gross->gross;
                                            ?></td>
                                            <td><?php
                                            $arrear_epf = mysqli_query($con , "SELECT SUM(epf) as epf FROM hr_arrear_salary_detail WHERE arrear_salary_id= '$fetch->id'");
                                             $epf=mysqli_fetch_object($arrear_epf);
                                             echo $epf->epf;
                                            ?></td>
                                            <td><?php
                                            $arrear_esi1 = mysqli_query($con , "SELECT SUM(esiemye) as esiemye FROM hr_arrear_salary_detail WHERE arrear_salary_id= '$fetch->id'");
                                             $esi1=mysqli_fetch_object($arrear_esi1);
                                             $arrear_esi2 = mysqli_query($con , "SELECT SUM(esiempr) as esiempr FROM hr_arrear_salary_detail WHERE arrear_salary_id= '$fetch->id'");
                                             $esi2=mysqli_fetch_object($arrear_esi2);
                                             echo $esi= $esi1->esiemye + $esi2->esiempr;
                                            
                                            ?></td>
                                            
                                            <td><?php
                                             $arrear_net = mysqli_query($con , "SELECT SUM(net) as net FROM hr_arrear_salary_detail WHERE arrear_salary_id= '$fetch->id'");
                                             $net=mysqli_fetch_object($arrear_net);
                                             echo $net->net;
                                            ?></td>
                                            <td>
                                                  <?php
                                                $stage_no = $fetch->stage_no;
                                                $stat = $fetch->status;
                                                   $url = 'hr/arrear/mngarrearpayment.php';
                                                   $menuid = getMenuById($con,$url);// provide menu id
                                                   $array =  payliststatus($con,$menuid,$stage_no,$stat);
                                                   $status = $array[0];
                                                   $color = $array[1];
                                                ?>
                                                <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                            </td>
                                             <td>
                                                <?php
                                                $stage_no = $fetch->stage_no;
                                                $stat = $fetch->status;
                                                if($stat == '4'){
                                                    $query_action = mysqli_query($con , "SELECT * FROM hr_arrear_salary_msg WHERE arrear_salary_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                                    $fatch=mysqli_fetch_object($query_action);
                                                    $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->message_by'");
                                                    $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                                    echo "Hold By ". $empdtlsm->fullname;
                                                }
                                                 if($stat == '5'){
                                                    $query_action = mysqli_query($con , "SELECT * FROM hr_arrear_salary_msg WHERE arrear_salary_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                                    $fatch=mysqli_fetch_object($query_action);
                                                    $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->message_by'");
                                                    $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                                    echo "Reject By ". $empdtlsm->fullname;
                                                }
                                                 if($stat == '3'){
                                                    $query_action = mysqli_query($con , "SELECT * FROM hr_arrear_salary_msg WHERE arrear_salary_id = '$fetch->id' ORDER BY `id` DESC limit 1");
                                                    $fatch=mysqli_fetch_object($query_action);
                                                    $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->message_by'");
                                                    $empdtlsm = mysqli_fetch_object($empdetailsm); 
                                                    echo "Recheck Request By ". $empdtlsm->fullname;
                                                }
                                                if(($stat == '0') || ($stat == '2') || ($stat == '1')){
                                                $url = 'hr/arrear/mngarrearpayment.php';
                                                $menuid = getMenuById($con,$url);// provide menu id
                                                $data =  payliststatuswith($con,$menuid,$stage_no,$stat);
                                                echo $data;
                                                }
                                                ?>
                                                
                                            </td>
                                            <td class="text-center viewp">
                                               <a href="../../basic/hr/arrear/vwarrearpayment.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                                            </td>    
                                        </tr>
                                         <?php $i++; } }?>
                                    </tbody>
                                </table>
                         </div>
                       </div>
                        </div>
                     </div>
                  </div>
          


