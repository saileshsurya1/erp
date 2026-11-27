<?php require_once('../../config.php'); ?>
<?php session_start(); ?>

<script>
  $(document).ready(function() {
    $('#pro_id').DataTable({
      pagingType: "full_numbers",
      stateSave: true
    });
  } );
</script>
<div class="panel-body" id="">
  <table class="table table-striped table-bordered" id='pro_id'>
    <thead> 
      <tr> 
        <th>Sl. No.</th>
        <th>Department</th>
        <th>Sender Details</th>
      </tr> 
    </thead> 
    <tbody >  
      <?php
        $sql ="SELECT hr_department.id,hr_department.dept_name FROM hr_department INNER JOIN ltr_issu_signatory 
        ON hr_department.id = ltr_issu_signatory.signatory_dep GROUP BY ltr_issu_signatory.signatory_dep";
        $i=0;
        $query = mysqli_query($con,$sql);
        while($fetch=mysqli_fetch_object($query)){ $i++;
      ?>
        <tr > 
          <td><?=$i?></td>
          <td><?=$fetch->dept_name?></td>
          <td>
            <table class="table table-striped table-bordered">
              <tr>
                <th>Signatory Name</th>
                <th>Created On</th>
                <th>Created By</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
              <?php
                $sql2 = "SELECT ltr_issu_signatory.*,mstr_emp.fullname,(SELECT mstr_emp.fullname FROM mstr_emp WHERE mstr_emp.id=ltr_issu_signatory.signatory_CreatedBy) as createdby  FROM ltr_issu_signatory INNER JOIN mstr_emp 
                ON ltr_issu_signatory.signatory_name = mstr_emp.id WHERE signatory_dep = '$fetch->id' AND signatory_stat=0 ";
                $query2 = mysqli_query($con,$sql2);$k=0;
                while($fetch3=mysqli_fetch_object($query2)){ $k++; if($_SESSION['ERP_SESS_ID'] == 605 || $_SESSION['ERP_SESS_ID'] == 1){?>
                  <tr><td><?=$fetch3->fullname?></td>
                  <td><?=$fetch3->signatory_CreatedAt?></td>
                  <td><?=$fetch3->createdby?></td>
                  <td>
                    <?php if($fetch3->signatory_stat == 0){echo "Pending";}
                    elseif($fetch3->signatory_stat == 2){echo "Rejected";}
                    else{echo "Approved";}?>
                  </td>
                  <td>
                  <?php 
                    if($_SESSION['ERP_SESS_ID'] == 605 || $_SESSION['ERP_SESS_ID'] == 1){// Approval allowed for KK Sir
                      if($fetch3->signatory_stat == 0)
                      {echo "<a href='../master-ltr/ltr-issue-signatory.php?id2=".$fetch3->signatory_id."&stat=1'><button>Approve</button></a> 
                             <a href='../master-ltr/ltr-issue-signatory.php?id2=".$fetch3->signatory_id."&stat=2'><button>Reject</button></a> ";}
                      else if($fetch3->signatory_stat == 1)
                      {echo "<a href='../master-ltr/ltr-issue-signatory.php?id2=".$fetch3->signatory_id."&stat=2'><button>Reject</button></a>";}
                      else
                      {echo "<a href='../master-ltr/ltr-issue-signatory.php?id2=".$fetch3->signatory_id."&stat=1'><button>Approve</button></a>";}
                      
                      echo "<a href='../master-ltr/ltr-issue-signatory.php?dlt2=".$fetch3->signatory_id."'><button>Delete</button></a>";
                    }    
                  ?>
                  </td></tr>
              <?php } }?>
            </table>
          </td>
          
        </tr>

        


      <?php } ?>
    </tbody>
  </table>
  <!-- /.table-responsive -->
</div>