<?php 
error_reporting(0);
include("../config.php"); ?>
<?php
    if(isset($_POST['pr_id']))  {

$id= $_POST['pr_id'];
  //echo "$id";
       //echo "hi"; 


   ?>
                                    <div class="col-lg-10" id="ss" style="overflow-X:auto; ">
                                         <div class="form-group">
                                      
                                        <table class="table table-striped table-bordered table-hover"  style="border-color: #ff9900";>
                                            <thead>
                                                <tr style="color: #900c09;">
                                                
                                               <th>Particulars</th>
                                               <th>Specific</th>
                                               <th>Quantity</th>
                                               <th>UOM</th>
                                               <th>Rate</th>
                                               <th>Amount</th>
                                               <th>GST %</th>
                                               <th>GST Amt</th>
                                               <th>Total Amt</th>
                                               <th>Make</th>
                                               <th>LPP</th>
                                               <th>Total Amount</th>
                                               <th>Date</th>
                                                <th>Party</th>
                                               <th>Project</th>
                                                    
                                                </tr>
                                            </thead>
                                            <?php
                                                 //$id = $_POST['pr_id'];

                                                $pbiqr = mysqli_query($con, "SELECT DISTINCT y.`apnd` FROM `tend_costing_pbitotal` y WHERE  y.`id`='$id' ");
                                                
                                                 $count_pbi = mysqli_num_rows($pbiqr);
                                                 //echo "$count_pbi";

                                                if ($count_pbi > 0) {
                                                $getvpbi = mysqli_fetch_object($pbiqr) ;


                          
               $apndstg = $getvpbi->apnd;  
//                   
                  $pbiqr1 = mysqli_query($con, "SELECT x.*, b.* FROM `tend_costing_pricebidi` x, `prj_material` z ,`tend_costing` a, `tend_costing_pbitotal` b WHERE x.`apnd_id`='$apndstg' AND x.`ptclar` = z.`id` AND a.`unique_code` =x.`unq_code` AND b.`unq_code`= x.`unq_code` AND b.`id`='$id' AND `a`.status='1'"); 
                                          
                          $c = 1;
                                $ttlapnd = mysqli_num_rows($pbiqr1);
                              
                                if ($ttlapnd > 0) {
                                  while ($getvpbiap = mysqli_fetch_object($pbiqr1)){
                                     
                             ?>

                                           
                                            <tbody>
                                                <tr>
                                                   
                                                    <td>
                 
                                      <?php
                                            $mtal = $getvpbiap->ptclar;
                                            $mqr = mysqli_query($con, "SELECT `material_name` FROM prj_material WHERE `id`= '$mtal'");
                                            $fthce = mysqli_fetch_object($mqr);
                                            echo $fthce->material_name;
                                        ?>                                       
                                                    </td>


                                                    <td><?php echo $getvpbiap->specificp; ?> </td>
                                                    <td><?php echo $getvpbiap->qnty; ?> </td>
                                                    <td><?php echo $getvpbiap->uom; ?> </td>
                                                    <td><?php echo $getvpbiap->rate; ?> </td>
                                                    <td><?php echo $getvpbiap->amount; ?> </td>
                                                    <td><?php echo $getvpbiap->gst; ?> </td>
                                                    <td><?php echo $getvpbiap->gst_amt; ?> </td>
                                                    <td><?php echo $getvpbiap->t_amt; ?> </td>
                                                    <td><?php echo $getvpbiap->make; ?> </td>
                                                    <td><?php echo $getvpbiap->lpp; ?> </td>
                                                    <td><?php echo $getvpbiap->totala; ?> </td>
                                                    <td><?php echo $getvpbiap->date; ?> </td>
                                                    <td><?php echo $getvpbiap->party; ?> </td>

                                                    <td><?php echo $getvpbiap->project; ?>
                                                    <?php
                                            $prj = $getvpbiap->project;
                                            $pqr = mysqli_query($con, "SELECT `pname` FROM prj_project WHERE `id`= '$prj'");
                                            $fthcp = mysqli_fetch_object($pqr);
                                            echo $fthcp->pname;
                                        ?> 


                                                     </td>
                                                    

                                                </tr>
                                                  <?php $c++; } } ?>
                                                  <?php
                          
                  $pbiqr2 = mysqli_query($con, "SELECT x.*  FROM `tend_costing_pbitotal` x,`tend_costing` a WHERE x.`id`='$id' AND a.`unique_code` =x.`unq_code` AND `a`.`status`='1'"); 
                  //echo "SELECT x.*  FROM `tend_costing_pbitotal` x,`tend_costing` a WHERE x.`id`='$id' AND a.`unique_code` =x.`unq_code`";  
                          $at = 1;
                      
                                  while ($getvpbit = mysqli_fetch_object($pbiqr2)){
                                     
                             ?>
                                           
                                             <tr>
                                               <th colspan="2" style="color: #900c09;">Total</th>
                                                 <th></th>
                                                  <th></th>
                                                  <th></th>
                                              <th colspan="2"><?php echo $getvpbit->amt_sum_tol; ?> </th>
                                               
                                              <th><?php echo $getvpbit->gst_sum_tol; ?></th>
                                              <th colspan="2"><?php echo $getvpbit->tl_sum_tol; ?></th>
                                              <th></th>
                                              <th><?php echo $getvpbit->lpp_sum_tol; ?></th>
                                              <th></th>
                                              <th></th>
                                              <th></th>
                                              
                                            </tr>
                                        <?php } ?>
                                            
                                             
                                             </tbody>
                                        <?php } ?>
                                              
                              
                                        </table>
                                    </div>
                                </div> 
                            
                            <?php } ?>