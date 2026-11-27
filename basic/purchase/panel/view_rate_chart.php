<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php');
 require_once('../../new_header.php');?>

<?php

if(isset($_GET['id'])){



$mtrl_id = $_GET['id'];

$yr = $_GET['yr'];



$ftqry = "SELECT a.`matid`,a.`rate`,z.`created_on`,z.`supl_name`,z.`prj_id` FROM `prj_cs_approval` x, `prj_cs_approval_msg` y, `prj_cs_quotation` z,`prj_cs_quotation_material` a WHERE x.`rfq_no`=y.`rfq_no` AND x.`status`='1' AND z.`quote_no`=y.`quote_no` AND z.`unique_id`=a.`unique_id` AND a.`matid`='$mtrl_id' AND y.`id` IN(SELECT max(`id`) FROM  `prj_cs_approval_msg` GROUP BY `rfq_no`) AND YEAR(z.`created_on`)='$yr' UNION ALL SELECT t.`material_id`,t.`rate`,s.`created_on`,s.`supplier`,s.`prj_id` FROM `pur_rate_request` s,`pur_rate_request_materials` t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` AND t.`material_id`='$mtrl_id' AND YEAR(s.`created_on`)='$yr' AND s.`status`='1' ";







$result = mysqli_query($con,$ftqry);



$mtrl = mysqli_fetch_object($result);





}





 ?>



       



        <title>View Rate Chart: Suryam Group</title>



        

<!--//Clock-->

<script>

$(document).ready(function() { 

  startclock ();

})

</script>



<style>

  #disp th{

    text-align: center;

  }

</style>

    



            <div id="page-wrapper">
                <section class="top-sec">

         <div class="row">

                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                        <h5 class="alert-success p-3 fw-bolder text-center">View Rate Chart
                        <span class="pull-right list_icon">
                  <a href="##" onclick="location.href = document.referrer; return false;"><i class="fa-lg fa-duotone fa-square-left"></i></a>
               </span>
           </h5>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

       

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here --> 

                   

      

        <div class="row">

<div class="col-lg-12">

               <div class="col-lg-6">              

                                  <div class="form-group">

                                    <label for="trnsprt">Material Name : </label>

                                      <?php $mtr = mysqli_query($con,"SELECT DISTINCT `material_name` FROM `prj_material` WHERE `id`=".$mtrl->matid);

                                      $mtr_ft = mysqli_fetch_object($mtr);



                                      echo $mtr_ft->material_name; ?>

                                  </div>

                                </div>

                                     <div class="col-lg-6">              

                                  <div class="form-group">

                                    <label for="trnsprt">Year : </label>

                                      <?php 



                                      echo $yr; ?>

                                  </div>

                                </div>

                 

</div>

        </div>

        

        

                    <legend><h5><b>Material Details:-</b></h5></legend>

<div class="table-responsive">

                    <table class="table table-striped table-bordered table-hover w-100">

                      <thead>

                        <tr id="disp" class="bg-dark">

                          <th>Sl. No</th>

                          <th>Date</th>

                          <th>Price</th>

                          <th>Supplier Name</th>

                           <th>Project</th>

                        



                        </tr>

                      </thead>



    

                            

                            <tbody>

                                                <?php 

                        

              $i = 1;

$result = mysqli_query($con,$ftqry);

                        while ($fetchs = mysqli_fetch_object($result)) { ?>

                              <tr>

                                <td><?php echo $i; ?></td>

                              

                                <td><?php echo date('d/m/Y h:i A', strtotime($fetchs->created_on)); ?></td>

                                <td><b>&#8377; </b><?php echo $fetchs->rate; ?></td>

                                <td><?php echo $fetchs->supl_name; ?></td>

                                <td><?php $prjj = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$fetchs->prj_id);

                                      $prj_ft = mysqli_fetch_object($prjj);



                                      echo $prj_ft->pname;?></td>

                              </tr>



                        <?php

                          $i++; 

                          } ?>

                    

                            </tbody>







                    </table>
                

                  </div>

              

         <!-- //Body Ends Here -->      

                </div>

                <!-- /.row -->

            </div>

            <!-- /#page-wrapper -->

        <?php require_once('../../new_footer.php'); ?>