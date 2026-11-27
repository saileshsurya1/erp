 <?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['s_id'])&&isset($_POST['u_id']))
{
	$unit = $_POST['s_id'];
    $unique = $_POST['u_id'];
    
      
       
	?>



 <thead> 
                                            <tr> 
                                                <th>SlNO</th>
                                                <th>Test Date</th>
                                                <th>Letter No</th>
                                                <th>Standard Value</th>
                                                <th>Raw Water </th>
                                                <th>Filter Water </th>
                                                <th>Backwash Date</th>
                                                <th>Photo Of Letter</th>
                                                <th>Testing Photo</th>
                                                <th>Issue Raise</th>
                                                <th>Issuue Close</th>
                                                <th>Issue Details</th>
                                            </tr> 
                                        </thead> 
                                        <tbody>

<?php
              
                    
                $result = mysqli_query($con,"SELECT * FROM `main_test_report` WHERE `status`='1' AND `unique_id`='$unique' AND `unit_no`='$unit' ORDER BY `id` ASC"); 
                echo "SELECT * FROM `main_test_report` WHERE `status`='1' AND `unique_id`='$unique' AND `unit_no`='$unit' ORDER BY `id`";
                    
       
     
$i=1; 
    while($fetch=mysqli_fetch_object($result))
        {
?>
                                   
                                                 <tr>  
                        <td><?php echo $i; ?></td> 
                        <td><?php echo $fetch->date;?></td>
                        <td>
                        <?php 
                        $up_query=mysqli_query($con,"SELECT * FROM `main_test_update` WHERE `unique_id`='$fetch->unique_id' AND `status`='1'");
                      
                        if(mysqli_num_rows($up_query)>0)
                        {
                          $fetch_letter = mysqli_fetch_object($up_query);
                          echo $fetch_letter->letter_no;
                        }
                        else{
                          echo "No Update";
                        }


                        ?></td>
                        <td><?php echo $fetch->standard_val;?></td>
                        <td><?php echo $fetch->raw_water_value;?></td>
                        <td><?php echo $fetch->treated_water_value;?></td>
                        <td></td>
                        <td>
                          <?php
                          if(mysqli_num_rows($up_query)>0)
                          {
                                           $arr_doc=array();
                                           $update_doc = mysqli_query($con,"SELECT * FROM `main_test_pic_attach_update` WHERE `update_id` = '$fetch_letter->id' AND `status` ='1'");
                                           while($fetch_doc = mysqli_fetch_object($update_doc))
                                           {
                                            $arr_doc[]=$fetch_doc->picture_name;
                                           }
                                           ?>
                                         
                                                      <?php
                                                      if (!empty($arr_doc))
                                                      {
                                                       ?>
                                                       <ul>
                                                       <?php
                                                      foreach ($arr_doc as $document)
                                                      {
                                                      ?>

                                                      <li><a href="testingwater_doc/<?php echo $document; ?>" target="_blank"><?php echo $document; ?></a></li>
                                                      <?php
                                                      }
                                                      ?>
                                                    </ul>
                                                    <?php
                                                     
                                                    }
                                                  
                                                    
                                                  }
                                                    else{
                                                      echo "No Update";
                                                    }
                                                      ?>
                                                      </td>

                             <td>
                                                      <?php $file_array = $fetch->testing_photo;
                                                      $array = explode(",",$file_array);
                                                      // print_r ($array);

                                                      ?>
                                                      <ul> 
                                                      <?php
                                                      foreach ($array as $value)
                                                      {
                                                      ?>
                                                      <li><a href="testingwater_update/<?php echo $value; ?>" target="_blank"><?php echo $value; ?></a></li> 
                                                      <?php
                                                      }
                                                      ?>
                                                      </ul> 
               
                                                     </td>
                        <td>
                          <?php
                          $issue_date = mysqli_query($con,"SELECT * FROM `main_issue` WHERE `unique_id`='$fetch->unique_id'");
                          if(mysqli_num_rows($issue_date)>0)
                          {
                            $issue_raise = mysqli_fetch_object($issue_date);
                            echo $issue_raise->present_date;
                          }

                          ?>
                        </td>
                        <td>
                           <?php
                          $issue_close = mysqli_query($con,"SELECT * FROM `main_issue_solve` WHERE `unique_id`='$fetch->unique_id' AND `issue_id`='$issue_raise->id' AND `i_status`='closed'");

                          if(mysqli_num_rows($issue_close)>0)
                          {
                            $issue_close = mysqli_fetch_object($issue_close);
                            echo $issue_close->present_date;
                          }
                          else{
                            echo "Yet To Close";
                          }

                          ?>
                        </td>
                        <td><a href="testissue_followuo.php?unique=<?php echo $fetch->unique_id;?>&id=<?php echo  $issue_raise->id;  ?>&issue_date=<?php echo $issue_raise->issue_date;?>&issue=<?php echo $issue_raise->issue;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>ISSUE DETAILS</b></a></td>

                    </tr>
                    <?php $i++; } ?>
                            </tbody>
                            <?php
                        }
                        ?>