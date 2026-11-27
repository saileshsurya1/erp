  <div class="panel-body">
     <div class="col-lg-12">
    <section class="home-content-top">
    
    <!--our-quality-shadow-->
    
    <div class="tabbable-panel">
      <div class="tabbable-line">
        <ul class="nav nav-tabs tabtop">
        
          <li class="active"> <a href="#tab_default3" data-toggle="tab">Pending</a></li>
          
     <li> <a href="#tab_default4" data-toggle="tab">Completed</a></li>
        </ul>
        <div class="tab-content margin-tops">
          <div class="tab-pane fade in active" id="tab_default3">
            <span style="float:right;">
                    <form name='search' method='GET'>
                      <input type='text' name='tname' placeholder='Search Project' autocomplete='off' style="width:95px;" required>
                      <input type='submit' value='Search' class="btn btn-success btn-xs">
                    </form>
                </span> 
                <?php if(isset($_GET['tname']))  { // Show Only if Search Action Performed ?>
                <span style="float:right; padding-right:10px;">
                <button onClick='javascript:location.href="bill_details.php"' class="btn btn-primary btn-xs">Refresh</button>
                </span> 
              <?php } ?>
            <div class="col-md-12 table-responsive">
<table class="table table-striped">

                    <thead> 
                      <tr> 
                        <th>SL.NO.</th>
                        <th>DATE</th>
                        <th>BILL NO</th>
                        <th>INSTRUMENT DATE</th> 
                   
                        <th>VALUE</th> 
                        <th>PROJ</th> 
                        <th>SUB PROJ</th> 
                        <th>COLL EXE</th>
                        <!-- <th>STATUS</th>
                        <th>LOCATION</th>
                        <th>AGEING</th> -->
                        <th>Operation</th>
                        
                      </tr> 
                    </thead> 
                  <tbody>


<?php

// Pagination
    
   // $query = mysqli_query($con, "SELECT COUNT(*) As `num` FROM `task_task_to` x, `task_task` y where y.`status`='1' AND y.`p_status` IN (1,2,3,6) AND x.taskto_match_id = y.taskto_match_id AND x.`taskto_id` = ".$_SESSION['ERP_SESS_ID']);
  
  $query = mysqli_query($con, "SELECT COUNT(*) As `num` FROM `coll_cmc_billprint`");
  
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
  
  $limit = 15;                                 // How many items to show per page
    
  
  if(isset($_GET['page'])) { 
    $page = $_GET['page'];
  } else {
    $page = 0;
  }
  
    if($page) 
        $start = ($page - 1) * $limit;          // First item to display on this page
    else
        $start = 0;                             // If no page var is given, set start to 
   
   
    /* Setup page vars for display. */
    if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
    $prev = $page - 1;                          // Previous page is page - 1
  
  $first_number = $prev+1;                    // Mid Portion 
  $showing_limit = $first_number+2;           // Pagination
  
    $next = $showing_limit + 1;               // Next page is page + 1
  
    $lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
    $last_number = $lastpage-2;

    $pagination = "";

    if($lastpage > 1)
    {   
        $pagination .= "<div class=\"pagination\">";
       
    // Previous button
        if ($page > 1) 
     {
      $pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
      $pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
     }
        else
     {
            $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
            $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 

     }
    
    
    if ($page > $last_number)
         {
          for($i = $last_number; $i <= $last_number+2; $i++)
             
              {
                  $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
          }
             }
    
    else
      {
             for($i = $first_number; $i <= $showing_limit; $i++)
             
              {
                 $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
          }
      }
    
        // Next button
        if ($page < $last_number)
         {
            $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
        $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
         }
        else
        {
       $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
        $pagination.= "<span class=\"disabled\">Last »|</span>";
        }
    
      
     $pagination.= "</div>\n";       
    }
  
    if(isset($_GET['tname'])) // For Search
                 {
          
        $tname = mysqli_real_escape_string($con,$_GET['tname']); // Prevent SQL-Injection
          $result = mysqli_query($con,"SELECT x.*,y.pname FROM coll_cmc_billprint x, prj_project y WHERE y.pname LIKE '%$tname%' AND x.project_id = y.id AND x.first_approve_status = '1' AND x.second_approve_status = '1' AND x.final_coll_status != '1' ORDER BY `id` DESC");
          //echo"SELECT x.*,y.pname FROM `prj_billprint` x, prj_project y WHERE y.`pname` LIKE '%$tname%' AND x.`project_id` = '$tname' ORDER BY `id` DESC";
                 }
         else // For Normal
          {
  
      //$result = mysqli_query($con,"SELECT x.*, y.taskto_match_id FROM `vw_task` x, `task_task_to` y WHERE x.taskto_match_id = y.taskto_match_id AND y.`taskto_id` !=x.`taskby_id` AND y.taskto_id = ".$_SESSION['ERP_SESS_ID']." AND x.p_status IN (1,2,3,6) ORDER BY `id` DESC limit $start,$limit");
       
      $result = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE first_approve_status = '1' AND second_approve_status = '1' AND final_coll_status != '1' ORDER BY `id` DESC limit $start,$limit");
          } 
          
      $total_results = mysqli_num_rows($result);
    
    if($total_results == 0) // Set For Record Not Found 
    {
      $Error_message="No View Details(s) Found";
    }
   
   $i=$start;
    while($fetch=mysqli_fetch_object($result))
      {
        
?>             <tr> 
                        <td><?php echo $i; ?>
                          
                        </td> 
                        <td><?php echo $fetch->dated; ?></td>
                        <td>
                        <?php
                          echo $fetch->id;  
                        ?>                  
                        </td>
                        <td><?php echo $fetch->ins_date; ?></td> 
                     
                        <td>
                          <?php
             
              $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM coll_cmc_amt_details x,coll_cmc_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");
         
               
              $fetch_total = mysqli_fetch_object($sql_total);
              echo $fetch_total->sum_amt;
              ?>
                        </td> 
                        <td><?php
                        $sql_pr = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='$fetch->project_id'");
                        $fetch_project = mysqli_fetch_object($sql_pr);
                        echo $fetch_project->pname;
                        //echo "SELECT pname FROM prj_project WHERE id='$fetch->project_id'";
                        ?></td> 
                        <td>
                          <?php
                        $sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='$fetch->sp_id'");
                        $fetch_sub_project = mysqli_fetch_object($sql_sub_pr);
                        echo $fetch_sub_project->spname;

                        ?>
                        </td> 

                     <td>
                    
                       <?php
                        $sql_coll = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->collection_exe'");
                        $fetch_coll = mysqli_fetch_object($sql_coll);
                        echo $fetch_coll->fullname;
                        ?>
                    </td>
                        <!-- 
                        <td>
                          
                        </td> 
                      <td>
                        
                      </td>
                      <td></td> -->
                  
                        
                        <td nowrap>

                      <!-- <a href="#" target="blank"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">VIEW</button></a> -->
                      <button id="cmc_follow_up<?php echo $fetch->id;?>" class="btn btn-success btn-xs"><strong>Follow Up</strong></button>
                      
                      <a href="collection.php?bill_id=<?php echo $fetch->id;?>" target="blank"><button id="collection<?php echo $fetch->id;?>" class="btn btn-info btn-xs"><strong>Collection</strong></button></a>
                   
                    </tr> 
                    <script>

// This Script is Dynamic Hide/Show for "Message Box" Table.

$(document).ready(function(){

  $("#cmc_showdetail<?php echo $fetch->id; ?>").hide();

  

    $("#cmc_follow_up<?php echo $fetch->id; ?>").click(function(){

        $("#cmc_showdetail<?php echo $fetch->id; ?>").slideDown();

    });

    $("#cmc_close<?php echo $fetch->id; ?>").click(function(){

        $("#cmc_showdetail<?php echo $fetch->id; ?>").fadeOut();

    
});
    });

</script>
            <tr>
              <td colspan="13">
                <table class="table table-striped" id="cmc_showdetail<?php echo $fetch->id;?>"style="border: 3px double darkred;">
                  <tr>
                      <td colspan="13">
                         <!-- <span><button onClick='javascript:location.href="#"' class="btn btn-success btn-xs" style="font-weight: bold;">RAISE LETTER</button>
                          <span><button onClick='javascript:location.href="#"' class="btn btn-primary btn-xs" style="font-weight: bold;">VIEW AND EDIT</button>
                    </span> -->
                      </td> 
                  </tr>
                  <tr>

                    <td colspan="13">
                      <?php
                      $sql_clear1 = mysqli_query($con,"SELECT * FROM coll_bill_followup  WHERE bill_approve_id = '$fetch->id' ORDER BY id DESC LIMIT 1"); 

                      $fetch_clear1 = mysqli_fetch_object($sql_clear1);
                      if(isset($fetch_clear1->id)){
                      $sql_clear = mysqli_query($con,"SELECT * FROM coll_bill_followup_clear  WHERE followup_id = '$fetch_clear1->id' ORDER BY id DESC LIMIT 1"); 
                      $fetch_clear = mysqli_fetch_object($sql_clear);
                       }
                      $sql_count = mysqli_query($con,"SELECT * FROM coll_bill_followup WHERE bill_approve_id = '$fetch->id'");
                      $cnt = mysqli_num_rows($sql_count);
                      
                      if(isset($fetch_clear->clear_date)){
                        $ftc = $fetch_clear->clear_date;
                      }else{
                        $ftc = '';
                      }
                      if(($ftc != '') || ($cnt == '0')){
                        //echo $fetch_clear->clear_date;
                      ?>

                      <form method="POST" name="bill_followup">
                        <div class="col-lg-12">
                          
            <div class="col-lg-3">
              <input type="hidden" name="bill_approve_id" value="<?php echo $fetch->id; ?>">   

                  <input type="hidden" class="form-control" name="date_followup" id="date_followup<?php echo $fetch->id; ?>" value="<?php echo date('Y-m-d');?>">
              <div class="form-group">
                <label for="lc">LOCATION</label>
                <select name="location" id="location<?php echo $fetch->id; ?>" class="form-control" required>
                  <option value="">Choose Location</option>
                  <?php
                  $sql_location = mysqli_query($con,"SELECT x.*,y.jccflowdept,y.id FROM coll_jccflow x,coll_jccflowdept y WHERE x.pid='$fetch->project_id' AND x.spid='$fetch->sp_id' AND x.jccflow_match_id=y.jccflow_match_id");
                  while($fetch_location = mysqli_fetch_object($sql_location)){
                    ?>
                      <option value="<?php echo $fetch_location->id;?>"><?php echo $fetch_location->jccflowdept;?></option>
                  <?php }
                  ?>
                </select>
              </div>
            </div>
                          <div class="col-lg-3">
                            <div class="form-group">
                              <label for="fa">FILE ARRIVAL</label>
                        <div class='input-group date datetimepicker1' id='datetimepicker2'>
                               

                  <input type="text" class="form-control" name="file_arrival" id="file_arrival<?php echo $fetch->id; ?>" min="2000-01-02" required>

                  <span class="input-group-addon">

                              <span class="glyphicon glyphicon-calendar"></span>

                          </span>

                    </div>
                            </div>
                          </div>
                        
                        
                      <input type="submit" name="sbmtenqry" id="sbmtenqry" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
                      </form>
                     <?php } ?>
                    </td>

                  </tr>
                  <tr>
                    <th>SL.NO</th>
                    <th>DATE</th>
                    <th>LOCATION</th>
                    <th>FILE ARRIVAL</th>
                    <th>FILE CLEAR</th>
                    <th>AGEING</th>
                    <th>FOLLOW UP</th>
                    <th><button id="cmc_close<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button>

                        </th>
                  </tr>
                  <tr>
                    <?php
                    $j = 1;
                    $sql_tbl = mysqli_query($con,"SELECT * FROM coll_bill_followup WHERE bill_approve_id='$fetch->id' ORDER BY id DESC");
                    while($fetch_tbl = mysqli_fetch_object($sql_tbl)){
                    ?>
                    <td><?php echo $j;?></td>
                    <td><?php echo $fetch_tbl->tdate;?></td>
                    <td><?php 
                    $sql_loc = mysqli_query($con,"SELECT jccflowdept FROM coll_jccflowdept WHERE id='$fetch_tbl->location'");
                    $fetch_loc = mysqli_fetch_object($sql_loc);
                    echo $fetch_loc->jccflowdept;
                    ?></td>
                    <td><?php echo $fetch_tbl->arrival_date;?></td>
                  <td>
                       <?php
                      $sql_date = mysqli_query($con,"SELECT arrival_date,tdate FROM coll_bill_followup WHERE bill_approve_id='$fetch->id' AND id='$fetch_tbl->id' ORDER BY id DESC LIMIT 1");

                      $fetch_dates = mysqli_fetch_object($sql_date);
                      $arv = $fetch_dates->arrival_date;
                      $today = $fetch_dates->tdate;
                      $sql_clr =  mysqli_query($con,"SELECT clear_date FROM coll_bill_followup_clear WHERE followup_id='$fetch_tbl->id' ORDER BY id DESC LIMIT 1");
                      $fetch_clr = mysqli_fetch_object($sql_clr);
                      if(isset($fetch_clr->clear_date)){
                      $clr = $fetch_clr->clear_date;
                      
                      echo $clr;
                    }
                  
                      ?> 
                    </td>      

                    <td>
                      <?php 
                        if (isset($clr)) {
                          $datetime1 = date_create($arv); 
                          $datetime2 = date_create($clr); 
                          $interval = date_diff($datetime1, $datetime2); 
                          echo $interval->format('%a days'); 

                          //echo $ageing;
                        }else{
                          
                          $datetime1 = date_create($arv); 
                          $datetime2 = date_create($today); 
                          $interval = date_diff($datetime1, $datetime2); 
                          echo $interval->format('%a days'); 
                        }
                      ?> 
                        
                      </td>
                    <td>
                      
                          <?php
                          if(isset($fetch_clr->clear_date)){
                            $f_clr = $fetch_clr->clear_date;
                          }else{
                            $f_clr = '';
                          }
                          if($f_clr == ''){
                          ?>
                        <button name="follow_up1" id="follow_up1<?php echo $fetch_tbl->id;?>" class="btn btn-primary btn-xs"><strong>Follow Up</strong></button>
                      <?php }else{
                        ?>
                        <button name="clear" id="clear<?php echo $fetch_tbl->id;?>" class="btn btn-success btn-xs"><strong>Cleared</strong></button>
                        <button name="view1" id="view1<?php echo $fetch_tbl->id;?>" class="btn btn-warning btn-xs"><strong>View</strong></button>
                    <?php } ?>
                      
                    </td>
                    <td>
                      
                    </td>
                    </tr>
                    <tr>
                      <script>

// This Script is Dynamic Hide/Show for "Message Box" Table.

$(document).ready(function(){

  $("#showdetails<?php echo $fetch_tbl->id;?>").hide();

  $("#ss<?php echo $fetch_tbl->id;?>").hide();

    $("#follow_up1<?php echo $fetch_tbl->id; ?>").click(function(){

        $("#showdetails<?php echo $fetch_tbl->id;?>").slideDown();
        //alert('hello');
         $("#ss<?php echo $fetch_tbl->id;?>").slideDown();
    });

    $("#close<?php echo $fetch_tbl->id; ?>").click(function(){

   
        $("#showdetails<?php echo $fetch_tbl->id; ?>").fadeOut();

      });

     $("#view1<?php echo $fetch_tbl->id;?>").click(function(){

         $("#ss<?php echo $fetch_tbl->id;?>").slideToggle();
    });

    });

</script>
<!-- <script>
  $(document).ready(function(){

  })
</script> -->
                      <td colspan="13">
                        
                        <form method="POST" id="showdetails<?php echo $fetch_tbl->id;?>">
                          
                          <div class="col-lg-12">
                            <input type="hidden" name="followup_id" value="<?php echo $fetch_tbl->id;?>">
                              <div class="col-lg-4">
                            <div class="form-group">
                      <label for="fc">FILE CLEAR</label>
                      <div class='input-group date datetimepicker1' id='datetimepicker3'>

            <input type="text" class="form-control" name="file_clear" id="file_clear<?php echo $fetch_tbl->id;?>">

            <span class="input-group-addon">

                        <span class="glyphicon glyphicon-calendar"></span>

                    </span>

              </div>
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="form-group">
                      <label for="fc">REMARK</label>
                      

                      <textarea id="remark<?php echo $fetch_tbl->id;?>" name="remark" class="form-control"></textarea>
                    
                            </div>
                          </div>
                          <div class="col-lg-4">
                            <div class="form-group">
                      <label for="fc">ACTION TAKEN</label>
                      

                      <textarea id="action_taken<?php echo $fetch_tbl->id;?>" name="action_taken" class="form-control"></textarea>
                      
                            </div>
                          </div>
                        </div>
                        <input type="submit" name="insert" id="insert<?php echo $fetch_tbl->id;?>" value="Submit" class="btn btn-success mr-2" style="margin-top:5px;">
                        </form>
                        
                      </td>
                    </tr>
                    <tr>
                      <td colspan="13">
                        <table id="ss<?php echo $fetch_tbl->id;?>"class="table table-striped" style="border: 3px double cadetblue;">
                          <tr>
                            <th>SL. No</th>
                            <th>FOLLOWUP DATE</th>
                          <th>CLEAR DATE</th>
                          <th>REAMRK</th>
                          <th>ACTION TAKEN</th>
                          </tr>
                          <tr>
                            <?php
                            $sql_fetch_clear = mysqli_query($con,"SELECT * FROM coll_bill_followup_clear WHERE followup_id= '$fetch_tbl->id' ORDER BY id DESC");
                            $e = 1;
                            while($fetch_clear_tbl = mysqli_fetch_object($sql_fetch_clear)){?>
                              <td><?php echo $e;?></td>
                              <td><?php echo $fetch_clear_tbl->followup_date;?></td>
                              <td><?php echo $fetch_clear_tbl->clear_date;?></td>
                        <td><?php echo $fetch_clear_tbl->remark;?></td>
                        <td><?php echo $fetch_clear_tbl->action_taken;?></td>   
                          </tr>
                          <?php $e++; }?>
                        </table>
                      </td>
                    </tr>
                    
                    <?php 
                    
                   $j++;}
                    ?>
                </table>

     
              </td>
            </tr>

                  
    
                    
                    
          
                    
<?php $i++; } ?>

                                        </tbody>
                                    </table>

                <?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='14'> $Error_message </td></tr>";
    }
?>
                                 
               </div>
                 <?php 
//Displaying Pagination. 
 if(!isset($_GET['tname']))
    {
   echo $pagination;
    } 
?>
      
          </div>
                    <div class="tab-pane fade in" id="tab_default4">
            <div class="col-md-12 table-responsive">
          
<table class="table table-striped table-hover table-bordered tbl">
                                     <thead> 
                      <tr> 
                        <th>SL.NO.</th>
                        <th>DATE</th>
                        <th>BILL NO</th>
                        <th>INSTRUMENT DATE</th> 
                      
                        <th>VALUE</th> 
                        <th>PROJ</th> 
                        <th>SUB PROJ</th> 
                        <th>COLL EXE</th>
                        <th>Operation</th>
                        
                      </tr>
                    </thead> 
                <tbody>
                  <?php
                  $i = 1;
                  $sql_ftch = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE  final_coll_status= '1' ORDER BY id DESC");
                  while($fetch = mysqli_fetch_object($sql_ftch)){
                  ?>
                  <tr> 
                        <td><?php echo $i; ?></td> 
                        <td><?php echo $fetch->dated; ?></td>
                        <td>
                        <?php
                          echo $fetch->id;  
                        ?>                  
                        </td>
                        <td><?php echo $fetch->ins_date; ?></td> 
              
                        <td>
                          <?php
              if($fetch->bill_type != '3'){

              $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");
            }else{
              $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM prj_amt_trial_details x,prj_billprint y WHERE x.unique_id=y.unique_id AND y.id='$fetch->id'");
            }
              $fetch_total = mysqli_fetch_object($sql_total);
              echo $fetch_total->sum_amt;
              ?>
                        </td> 
                        <td><?php
                        $sql_pr = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='$fetch->project_id'");
                        $fetch_project = mysqli_fetch_object($sql_pr);
                        echo $fetch_project->pname;

                        ?></td> 
                        <td>
                          <?php
                        $sql_sub_pr = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='$fetch->sp_id'");
                        $fetch_sub_project = mysqli_fetch_object($sql_sub_pr);
                        echo $fetch_sub_project->spname;

                        ?>
                        </td> 
                        
                        <td>
                          
                          <?php
                        $sql_coll = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$fetch->collection_exe'");
                        $fetch_coll = mysqli_fetch_object($sql_coll);
                        echo $fetch_coll->fullname;
                        ?>

                        </td>
                      
                        <td>
                        <a href="followup_details.php?bill_id=<?php echo $fetch->id;?>" target="blank"><button id="collection<?php echo $fetch->id;?>" class="btn btn-info btn-xs"><strong>View</strong></button></a>
                        </td>
                       
                    </tr>
                <?php $i++;} ?>
                
                </tbody>
              </table>

               </div>
      
          </div>           
            
          
            </div>
          </div>
        </div>
</section>

                            </div>
    
                            </div>
                          </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">





</div>