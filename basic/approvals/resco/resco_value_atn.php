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

                <li class="active"><a href="#tab-primary-2" data-toggle="tab" aria-expanded="true">Pendings (<?php echo totalevaluetn($con,$sessionid); ?>)</a></li>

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

                        <th>SubProject</th>

                        <th>RESCO Value</th>

                        <th style="display: none;">GST</th>

                        <th style="display: none;">Basic</th>

                        <th style="display: none;">GST Value</th>

                        <th>RESCO Per</th>

                        <th>MODE</th>

                        <th>NO. Of Per </th>

                        <th>Billing Name</th>

                        <td>Status</td>

                        <th>Update</th>

                       </tr> 

                    </thead>

                    <tbody>

                      <?php

                      $i = 1;
                      $fstapp = array("489","615");  // deepika biswal , 615- jogasish barik 
                      $session_id = $_SESSION['ERP_SESS_ID'];;

                      if(in_array($session_id, $fstapp)){

                        $get_val_tion = mysqli_query($con,"SELECT x.*, y.pname, z.spname FROM `resco_valuation_add` x 

                          LEFT JOIN prj_project y ON x.project_id = y.id 

                          LEFT JOIN prj_subproject z ON x.subproject_id = z.id 

                          WHERE x.status ='1' AND x.apvl_status='0' ORDER BY id DESC ");

                      }

                      $i = 0;

                        if(mysqli_num_rows($get_val_tion) > 0)

                        {

                          while($fetch = mysqli_fetch_object($get_val_tion))

                          {

                            $i++;

                            ?>

                            <tr> 

                              <td><?php echo $i; ?></td> 

                              <td>

                              <?php echo $fetch->pname; ?> </td>

                              <td><?php echo $fetch->spname; ?></td>

                              <td><?php echo $fetch->unit_value;?></td>

                              <td style="display:none;"><?php echo $fetch->gst;?></td>

                              <td style="display: none;"><?php echo $fetch->basic_amount;?></td>

                              <td style="display:none;"><?php echo $fetch->gst_amount;?></td>

                              <td><?php echo $fetch->resco_per;?></td>

                              <td><?php echo $fetch->mode;?></td>

                              <td>

                                <?php

                                if($fetch->mode == 'Monthly')

                                {

                                  $val = ($fetch->resco_per*12)/1;

                                  echo $val;

                                }

                                if($fetch->mode == 'Quarterly' )

                                {

                                  $val = ($fetch->resco_per*12)/3;

                                  echo $val;

                                }

                                if($fetch->mode == 'Half Yearly')

                                {

                                  $val = ($fetch->resco_per*12)/6;

                                  echo $val;

                                }

                                if($fetch->mode == 'Yearly')

                                {

                                  $val = ($fetch->resco_per*12)/12;

                                  echo $val;

                                }

                                ?>

                              </td>

                              <td><?php echo $fetch->billing_name;?></td>

                              <td>

                                <?php

                                if($fetch->apvl_status=='0'){ echo "<i style=color:#0f6d69;>Pending With DEEPIKA BISWAL,JOGASHISH BARIK</i>"; } 

                                ?>

                              </td>

                              <td>

                                <a href="../resco/resco_panel/view_valueevalutn.php?id=<?php echo $fetch->id; ?>&types=pendings " style="text-decoration:none;" class="btn btn-primary btn-xs" >View</a>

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