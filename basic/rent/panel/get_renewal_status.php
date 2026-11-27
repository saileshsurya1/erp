<?php require_once('../../config.php'); ?>

             <script>
$(document).ready(function() {
   
   
   $('#pro_id').DataTable({
   
    pagingType: "full_numbers",
    stateSave: true
   
   
   });
   
   
} );
</script>
<?php if(isset($_POST['org'])){



  $o_id = $_POST['org'];
  $st = $_POST['rent_s'];

  $query= mysqli_query($con,"SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`status`='1' AND x.`ent_status`='1' AND x.`currenr_rent_status`='$st' AND x.`org_id`='$o_id' ");

?>

                                <div class="table-responsive">
                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;"> 

                                               <th>Sl. No.</th>
                                               <th>Rent Code</th>
                                                <th>Owner</th>
                                                <th>Organisation</th>
                                                <th>Project</th>
                                                <th>Sub Project</th>
                                                <th>Amount</th>
                                                <th>Start Dt.</th>
                                                <th>End Dt.</th>
                                                <!--  <th>Remaining</th> -->
                                                  <th>Operation</th>
                     

                                            </tr> 

                                        </thead> 

                                         <tbody id="new_bind" class="new_bind">
<?php

$i=1;
while($fetch=mysqli_fetch_object($query)){
 ?>
                                            



                                        <tr style="background-color:#f5f0f4;" > 

                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $fetch->rent_code; ?></td>
                                            <td><?php echo $fetch->companynm; ?></td>
                                            <td><?php echo $fetch->organisation; ?></td>
                                            <td><?php echo $fetch->pname; ?></td>
                                            <td><?php echo $fetch->spname; ?></td>
                                            <td><?php echo $fetch->sd_amount; ?></td>
                                            <td><?php echo $fetch->rent_start_dt; ?></td>
                                            <td><?php echo $fetch->rent_end_dt; ?></td>


<!--                                             <td >
                                              <?php 
//                                               $date1 = $fetch->rent_start_dt;;
// $date2 = $fetch->rent_end_dt;

// $diff = abs(strtotime($date2) - strtotime($date1));

// $years = floor($diff / (365*60*60*24));
// $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
// $days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));

// if(!empty($years)){

//   printf("%d years\n", $years);
// } if(!empty($months)){

//     printf("%d months\n", $months);
// }
// if(!empty($days)){

//     printf("%d days\n", $days);
// }

?>   </td> -->
                                            <td nowrap="">  <a href="view_renw_dtls.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                     <a href="add_rent_renewal.php?id=<?php echo $fetch->id; ?>&u_id=<?php echo $fetch->unique_id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Renew</b></a>
                                                    <a href="mng_renw_rent.php?id=<?php echo $fetch->id; ?>">
                    <button type="button" class="btn btn-danger btn-xs" style="font-weight: bold;" onclick="return confirm('Are you sure to close?');">Close</button></td> </a>                               </td>
                                        </tr> 



<?php $i++; } } ?>

                                  </tbody>

                                    </table>


                     
                        </div>
                     

