  <?php 
    require_once('../../auth.php'); 
    require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible 
    require_once('../../config.php'); 
  ?>
  <script>
    $(document).ready(function() { 
      $('#allLoans').DataTable({
        dom: 'lBfrtip',
        //scrollX: true,
        buttons: [
          {extend: 'copy'},
          {extend: 'csv'},
          {extend: 'excel'},
          {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
          {extend: 'print',
            customize: function(win) {
              $(win.document.body).addClass('white-bg');
              $(win.document.body).css('font-size', '10px');
              $(win.document.body).find('table')
                  .addClass('compact')
                  .css('font-size', 'inherit');
              }
          }
        ]
      });
    });
  </script>
  <?php
    $session_id = $_SESSION['ERP_SESS_ID'];
      $empId = array('43');
      $empId1 = array('8');
      if($_POST['tab_type']== 'pending')
      {
        if(in_array($session_id, $empId))
        {
          $result = mysqli_query($con,"SELECT * FROM `fin_work_capital` WHERE `firstg_apv`='0' AND `scndstg_apv`='0' AND `status`='1' ORDER BY `id` DESC");
           
        }
        else if(in_array($session_id, $empId1))
        {
          $result = mysqli_query($con,"SELECT * FROM `fin_work_capital` WHERE `firstg_apv`='1' AND `scndstg_apv`='0' AND `status`='1' ORDER BY `id` DESC");
            
        }
        else   
        {
          $result = mysqli_query($con,"SELECT * FROM `fin_work_capital` WHERE `created_by`='$session_id' AND ((`firstg_apv`='0' AND `scndstg_apv`='0') OR (`firstg_apv`='1' AND `scndstg_apv`='0')) AND `status`='1' ORDER BY `id` DESC");
        }
        
      }
      if($_POST['tab_type']== 'recheck')
      {
        if(in_array($session_id, $empId) || in_array($session_id, $empId1))
        {
          $result = mysqli_query($con,"SELECT * FROM `fin_work_capital` WHERE (`firstg_apv`='2' AND `scndstg_apv`='0') OR (`firstg_apv`='1' AND `scndstg_apv`='2') AND `status`='1' ORDER BY `id` DESC");
           
        }
        else   
        {
          $result = mysqli_query($con,"SELECT * FROM `fin_work_capital` WHERE `created_by`='$session_id' AND ((`firstg_apv`='2' AND `scndstg_apv`='0') OR (`firstg_apv`='1' AND `scndstg_apv`='2')) AND `status`='1' ORDER BY `id` DESC");
        }
        
      }
      if($_POST['tab_type']== 'live')
      {
        if(in_array($session_id, $empId) || in_array($session_id, $empId1))
        {
          $result = mysqli_query($con,"SELECT * FROM `fin_work_capital` WHERE `firstg_apv`='1' AND `scndstg_apv`='1' AND `status`='1' ORDER BY `id` DESC");
           
        }
        else   
        {
          $result = mysqli_query($con,"SELECT * FROM `fin_work_capital` WHERE `created_by`='$session_id' AND `firstg_apv`='1' AND `scndstg_apv`='1' AND `status`='1' ORDER BY `id` DESC");
        }
        
      }
      if($_POST['tab_type'] == 'closed')
      {
        if(in_array($session_id, $empId) || in_array($session_id, $empId1))
        {
          $result = mysqli_query($con,"SELECT * FROM `fin_work_capital` WHERE (`firstg_apv`='3' AND `scndstg_apv`='0') OR (`firstg_apv`='1' AND `scndstg_apv`='3') AND `status`='1' ORDER BY `id` DESC");
           
        }
        else   
        {
          $result = mysqli_query($con,"SELECT * FROM `fin_work_capital` WHERE `created_by`='$session_id' AND ((`firstg_apv`='3' AND `scndstg_apv`='0') OR (`firstg_apv`='1' AND `scndstg_apv`='3')) AND `status`='1' ORDER BY `id` DESC");
        }
        
      }
      if($_POST['tab_type'] == 'all')
      {
        $result = mysqli_query($con,"SELECT * FROM `fin_work_capital` WHERE `status`='1' ORDER BY `id` DESC");
      }
  ?>
  <!------------------- Initial Assignment Table ------------------->
      <div class="table-responsive">
        <table class="table table-striped table-bordered" id="allLoans">
          <thead>
            <tr>
              <th>SL.NO.</th>
              <th>ORGANISATION</th>
              <th>LOAN TYPE</th>
              <th>INST TYPE</th>
              <th>INST NAME</th>
              <th>SANCTION ID</th>
              <th>LOAN AC NO</th>
              <th>LOAN SUB TYPE</th>
              <th>SANCTIONED AMT</th>
              <th>UTILIZED LIMIT</th>
              <th>RATE OF INT</th>
              <th>CREATED BY</th>
              <th>LOAN STATUS</th>
              <th>DETAILS</th>
            </tr>
          </thead>
          <tbody>
            <?php
            // $session_id = $_SESSION['ERP_SESS_ID'];
            // $empId = array('43');
            // $empId1 = array('8');
            // $result = mysqli_query($con,"SELECT * FROM `fin_work_capital` WHERE `status`='1'ORDER BY `id` DESC");
            $i=1;
            while($fetch=mysqli_fetch_object($result))
            {
      
            ?>
            <tr>
              <td><?php echo $i; ?></td>
              <td>
                  <?php
                    $getorg = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                    $fthorg = mysqli_fetch_object($getorg);
                    echo $fthorg->organisation;
                  ?>
              </td>
              <td><?php echo $fetch->loantype; ?></td>
              <td><?php echo $fetch->intitnfrom_typ; ?></td>
              <td><?php echo $fetch->bnkname;?></td>
              <td>
                <?php
                  $getsanc = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `id`='$fetch->sanctnid'");
                  $ftch_sanc = mysqli_fetch_object($getsanc); 
                    echo $ftch_sanc->sanc_id;  
                 ?>
              </td>
              <td><?php echo $fetch->bnkaccno; ?></td>
              <td><?php echo $fetch->loansub_typ; ?></td>
              <td><?php echo $fetch->lmt_amt; ?></td>
              <td><?php //echo $fetch->lmt_amt; ?></td>
              <td><?php echo $fetch->rtofintrst; ?></td>
              <td>
                <?php
                  $getcretby = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$fetch->created_by'");
                  $ftch_crtby = mysqli_fetch_object($getcretby);
                  echo $ftch_crtby->fullname;
                ?>
              </td>
              <td>
                <?php 
                if($fetch->firstg_apv == 0 && $fetch->scndstg_apv == 0)
                {
                  //echo "<b style=color:#FF8C00;> Waiting For Approval </b>";
                  if ($_POST['tab_type']=='pending') 
                  {
                    echo "<b style=color:#FF8C00;> Pending </b>";
                  }
                  else
                  {
                    echo "<b style=color:#FF8C00;> Waiting For Approval </b>";
                  }

                } 
                elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 0) 
                {
                  if ($_POST['tab_type']=='pending') 
                  {
                    echo "<b style=color:#FF8C00;> Pending </b>";
                  }
                  else
                  {
                    echo "<b style=color:#DAA520;> First Stage(Approve)</b>";
                  }
                }
                elseif($fetch->firstg_apv == 2 && $fetch->scndstg_apv == 0)
                {
                echo "<b style=color:#2D7A68;>First Stage(Recheck)</b>";
                }
                elseif ($fetch->firstg_apv == 3 && $fetch->scndstg_apv == 0)
                {
                  echo "<b style=color:red;>First Stage(Cancel)</b>";
                }
                elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 1) 
                {
                  echo "<b style=color:blue;>Live</b>";
                }
                elseif($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 2)
                {
                  echo "<b style=color:#2D7A68;> Second Stage(Recheck)</b>";
                }
                elseif($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 3)
                {
                  echo "<b style=color:red;> Second Stage(Cancel)</b>";
                }
                ?>
              </td>
              <td>
                <?php 
                if(in_array($session_id, $empId) || in_array($session_id, $empId1))
                {
                ?>
                <a href="view_wrkcaptl_loan.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary">View</a>
                <?php
                  if($fetch->created_by == $session_id  && $fetch->firstg_apv == '2' && $fetch->scndstg_apv == '0')
                  {
                  ?>
                  <a href="addwrkcaptl_loan.php?id=<?php echo $fetch->id; ?>&sanc_id=<?php echo $fetch->sanctnid; ?>" style="text-decoration:none;" class="btn btn-warning">Edit</a> 
                  <?php 
                  }
                  else if($fetch->created_by == $session_id  && $fetch->firstg_apv == '1' && $fetch->scndstg_apv == '2')
                  {
                  ?>
                  <a href="addwrkcaptl_loan.php?id=<?php echo $fetch->id; ?>&sanc_id=<?php echo $fetch->sanctnid; ?>" style="text-decoration:none;" class="btn btn-warning">Edit</a> 
                  <?php 
                  }   
                }
                else if($fetch->firstg_apv == '0' && $fetch->scndstg_apv == '0')
                {
                ?>
                <a href="view_wrkcaptl_loan.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary">View</a>
                <?php
                }
                else if($fetch->firstg_apv == '1' && $fetch->scndstg_apv == '0')
                {
                ?>
                <a href="view_wrkcaptl_loan.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary">View</a>
                <?php
                }
                else if($fetch->firstg_apv == '1' && $fetch->scndstg_apv == '1')
                {
                ?>
                <a href="view_wrkcaptl_loan.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary">View</a>
                <?php
                }
                else if($fetch->firstg_apv == '3' && $fetch->scndstg_apv == '0')
                {
                ?>
                <a href="view_wrkcaptl_loan.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary">View</a>
                <?php
                }
                else if($fetch->firstg_apv == '1' && $fetch->scndstg_apv == '3')
                {
                ?>
                <a href="view_wrkcaptl_loan.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary">View</a>
                <?php
                }
                else if($fetch->firstg_apv == '2' && $fetch->scndstg_apv == '0')
                {
                ?>
                <a href="view_wrkcaptl_loan.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary">View</a>
                <?php
                  if($fetch->created_by == $session_id)
                  {
                  ?>
                  <a href="addwrkcaptl_loan.php?id=<?php echo $fetch->id; ?>&sanc_id=<?php echo $fetch->sanctnid; ?>" style="text-decoration:none;" class="btn btn-warning">Edit</a> 
                  <?php 
                  }
                  
                }
                else if($fetch->firstg_apv == '1' && $fetch->scndstg_apv == '2')
                {
                ?>
                <a href="view_wrkcaptl_loan.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary">View</a>
                <?php
                  if($fetch->created_by == $session_id)
                  {
                  ?>
                  <a href="addwrkcaptl_loan.php?id=<?php echo $fetch->id; ?>&sanc_id=<?php echo $fetch->sanctnid; ?>" style="text-decoration:none;" class="btn btn-warning">Edit</a> 
                  <?php 
                  }
                }
                ?>
                
              </td>
            </tr>
            <?php $i++; } ?>
          </tbody>
        </table>
      </div>
    <!------------------- Initial Assignment End ------------------->