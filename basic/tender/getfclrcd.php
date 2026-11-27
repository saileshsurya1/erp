<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php 
if(isset($_POST['search_id'])) {

  $search_id= $_POST['search_id'];


  ?> 
         <div class="col-lg-12">   

         	 <legend><h5><b style="color: #148c98;">Call Records:</b></h5></legend>

                          <div class="form-group">

                             <table class="table table-bordered">

                              <thead>

                                <tr style="color: #900c09;">

                                  <th>#</th>

                                  <th>Processed By:</th>

                                  <th>Name:</th>

                                  <th>Date & Time:</th>

                                  <th>Duration:</th>

                                  <th>Details:</th>

                                </tr>

                              </thead>

                                <?php
                              
                                $sl = 1;
                                $slqurycl = mysqli_query($con, "SELECT * FROM `tend_jvasg_call_dtls` WHERE `status`='1' AND `srch_id`='$search_id' ORDER BY `id` DESC");
                                $countcalr = mysqli_num_rows($slqurycl);

                                if ($countcalr > 0) {
                               while ($getcalr = mysqli_fetch_object($slqurycl)) {
                              ?>            
                              <tbody>                       
                              <tr>

                              <td><?php echo $sl; ?></td>

                              <td>
                              <strong><?php $jvasgby=$getcalr->jvasgncall_by;

                              $sljvab= mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$jvasgby'");
                              $fetchemp= mysqli_fetch_object($sljvab);

                             echo $fetchemp->fullname;
                               
                               ?></strong>
                              </td>

                              <td><strong><?php echo $getcalr->clnt_name; ?></strong></td>

                              <td><strong><?php echo $getcalr->call_date; ?></strong></td>

                              <td><strong><?php echo $getcalr->call_dur; ?></strong></td>

                              <td><strong><?php echo $getcalr->call_detls; ?></strong></td>
                              </tr>                     
                             </tbody>
                                <?php $sl++; } } else { ?>
                            <tbody>
                              <tr>
                              <td colspan="6" style="text-align: center;"><strong>No Records Found</strong></td></tr>
                            </tbody>
                          <?php } ?>
                        </table>
                     </div>                    
                </div>


  <?php } ?>