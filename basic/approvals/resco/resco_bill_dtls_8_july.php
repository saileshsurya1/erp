<?php require_once('../../auth.php'); ?>



<?php require_once('../../config.php'); ?>



<?php //include('../conditionsformatrix.php'); ?>



<?php include('../functions.php'); ?>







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



                      <tr style="background-color:#a2fc8b;">

                        <th>SlNO</th>

                        <th>Project</th>

                        <th>Sub Project</th>

                        <th>Unit Name</th>

                        <th>BILL Date</th>

                        <th>Previous Date</th>

                        <th>Previous Reading</th>

                        <th>Present Reading</th>

                        <th>Generation</th>

                        <th>BILL Status</th>

                        <th>Reading Status</th>

                        <th>Email Status</th>

                        <th>Pending With</th>

                        <th>Details</th>



                       </tr> 



                    </thead>



                    <tbody>



                       <?php



                        $fstapp = array("615"); // 615=jogasish sir



                        $sendapp = array("489"); //489=DEEPIKA BISWAL



                        $session_id = $_SESSION['ERP_SESS_ID'];



                        if(in_array($session_id, $fstapp)){



                          $get_apvl = mysqli_query($con, "SELECT x.*, x.id AS prmanetid, y.*, SUM(y.pr_reading) AS total_presntrd, SUM(y.genration) AS total_genratn, COUNT(y.indibisulbms_id) AS cunttotl FROM `resco_bill_unitvalu_invice` x 

                            LEFT JOIN `resco_bill_unitvalu` y ON x.`id`= y.`bil_invic_id`

                            LEFT JOIN `mstr_emp` z ON z.`id`= x.`created_by`

                            WHERE y.`status`= '1' AND y.`apval_status` IN ('0') GROUP BY y.bill_dt ORDER BY y.bill_dt DESC");



                        }



                        else if(in_array($session_id, $sendapp)){



                          $get_apvl = mysqli_query($con, "SELECT x.*, x.id AS prmanetid, y.*, SUM(y.pr_reading) AS total_presntrd, SUM(y.genration) AS total_genratn, COUNT(y.indibisulbms_id) AS cunttotl FROM `resco_bill_unitvalu_invice` x 

                            LEFT JOIN `resco_bill_unitvalu` y ON x.`id`= y.`bil_invic_id`

                            LEFT JOIN `mstr_emp` z ON z.`id`= x.`created_by`

                            WHERE y.`status`= '1' AND y.`apval_status` IN ('2') GROUP BY y.bill_dt ORDER BY y.bill_dt DESC");



                        }



                        $i = 0;



                        if(mysqli_num_rows($get_apvl) > 0)

                        {

                          while($fetch = mysqli_fetch_object($get_apvl))



                          {



                            $i++;

                            $total_presntrd = $fetch->total_presntrd;

                            $total_genratn=  $fetch->total_genratn;

                            $total_prevrd = $total_presntrd - $total_genratn;



                            ?>

                            <tr>  

                              <td><?php echo $i;?></td> 

                              <td>

                                <?php 

                                  $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id ='$fetch->p_id'");

                                  $fetch_project = mysqli_fetch_object($project);

                                  echo $fetch_project->pname;

                                ?>

                              </td> 

                              <td>

                                <?php 

                                  $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id ='$fetch->sub_id'");

                                  $fetch_sub_project = mysqli_fetch_object($sub_project);

                                  echo $fetch_sub_project->spname;

                                ?>

                              </td>

                              <td>

                                <?php 

                                  $get_untnm  = mysqli_query($con, "SELECT * FROM `resco_unitbill` WHERE `id`= '$fetch->grupbmsid'");

                                  $fetch_untnm = mysqli_fetch_object($get_untnm);

                                  echo $fetch_untnm->unitname;

                                ?>

                              </td>

                              <td><?= $bill_dt = date('d-m-Y', strtotime($fetch->bill_dt)); ?></td>

                              <td><?= date('d-m-Y', strtotime($fetch->prev_dt)); ?></td>

                              <td><?= $total_prevrd; ?></td>

                              <td><?= $total_presntrd; ?></td>

                              <td><?= $total_genratn; ?></td>

                              <td>

                                <?php 

                                if($fetch->apval_status =='0'){ 

                                  $stus = '<b style=color:blue;>Raised</b>'; }

                                if($fetch->apval_status =='1'){ 

                                  $stus = '<b style=color:green;>Approved</b>'; }

                                if($fetch->apval_status =='2'){ 

                                  $stus = '<b style=color:#31b0d5;>Passed</b>'; }

                                // if($fetch->apval_status =='3'){ 

                                //   $stus = '<b style=color:#0b9978;>Released</b>'; }

                                if($fetch->apval_status =='6'){ 

                                  $stus = '<b style=color:#0f6d69;>Recheck</b>'; }

                                if($fetch->apval_status =='7'){ 

                                  $stus = '<b style=color:red;>Reject</b>'; }

                                //$stus = '<b style=color:blue;>Raised</b>';

                                echo $stus;

                                ?>

                              </td>

                              <td>

                                <?php

                                  $get_dtl = mysqli_query($con, "SELECT * FROM `resco_unitbill` WHERE `status` = '1' AND proj='$fetch->p_id' AND subpr_name='$fetch->sub_id' AND unitname='$fetch_untnm->unitname' ");

                                  $ftch_dtl = mysqli_fetch_object($get_dtl);  

                                  $get_id = $ftch_dtl->id;

                                  $mtch_indivdualbms = mysqli_query($con,"SELECT COUNT(x.unity) AS cunttotl1 FROM `resco_untbill_details` x 

                                    LEFT JOIN resco_prjdetails y ON x.`unity` = y.`id` WHERE x.`pid`='$get_id' AND x.status='1'"); 

                                  $ftch_indivdualbms =  mysqli_fetch_object($mtch_indivdualbms);

                                  $totl_cuntbms = $ftch_indivdualbms->cunttotl1;

                                  $totl_singlbms = $fetch->cunttotl;

                                  if($totl_singlbms == $totl_cuntbms){

                                    echo '<b style=color:green;>CAPTURED</b>';

                                    

                                  }

                                  if($totl_singlbms != $totl_cuntbms){

                                    echo '<b>NOT CAPTURED</b>';

                                  }

                                  

                                  ?>

                              </td>

                              <td>

                                <?php

                                if($fetch->email_sts =='0'){ 

                                  echo '<b style=color:orange;>Not Generated</b>';

                                }

                                if($fetch->email_sts =='1'){

                                  echo '<b style=color:green;>Generated</b>';

                                }

                                ?>

                              </td>

                              <td>

                                <?php

                                  $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->aproval_by'");

                                  $fetch_name = mysqli_fetch_object($name);

                                  $fetch_name->fullname;

                                  if($fetch->apval_status=='0'){

                                    echo "<span style='color: #0f6d69;'>Pending With JOGASHISH BARIK </span>";

                                  }if($fetch->apval_status=='2'){

                                    echo "<span style='color: #0f6d69;'>Pending With DEEPIKA BISWAL</span>";

                                  }



                                ?>

                                

                              </td>

                              <td>

                                <a href="../resco/resco_panel/unit_bill_apvllist_view.php?id=<?=$fetch->bil_invic_id?>&p_id=<?php echo $fetch->p_id; ?>&sub_id=<?php echo $fetch->sub_id; ?>&unt_id=<?php echo $fetch->grupbmsid; ?>&bill_dt=<?php echo $fetch->bill_dt; ?>&types=pendings" class="text-decoration-none">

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



        <!-- uy -->



        <!-- /.table-responsive -->



      </div>



      <!-- panel body ends-->



    </div>



  </div>



</div>



</div>











<!-- /row ends here -->