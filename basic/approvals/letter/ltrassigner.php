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

<!-- /.panel-heading -->
<div class="panel-body" id="">
  <table class="table table-striped table-bordered" id='pro_id'>
    <thead> 
      <tr> 
        <th>Sl. No.</th>
        <th>Assigner Name</th>
        <th>Created By</th>
        <th>Created Date</th>
        <th>Status</th>
        <th>Action</th>
      </tr> 
    </thead> 
    <tbody >  
      <?php
        $sql ="SELECT ltr_recv_ltr_assigner.*,mstr_emp.fullname,
        (SELECT mstr_emp.fullname FROM mstr_emp WHERE mstr_emp.id=ltr_recv_ltr_assigner.created_by) as createdby 
        FROM ltr_recv_ltr_assigner INNER JOIN mstr_emp ON ltr_recv_ltr_assigner.assigner_id = mstr_emp.id AND ltr_recv_ltr_assigner.status = 0";
        $i=0;
        $query = mysqli_query($con,$sql);
        while($fetch=mysqli_fetch_object($query)){ $i++; if($_SESSION['ERP_SESS_ID'] == 1 || $_SESSION['ERP_SESS_ID'] == 605){
      ?>
        <tr > 
          <td><?=$i?></td>
          <td><?=$fetch->fullname?></td>  
          <td><?=$fetch->createdby?></td>  
          <td><?=$fetch->created_on?></td>  
          <td>
            <?php 
            if($fetch->status == 0){echo 'Pending';}
            if($fetch->status == 1){echo 'Approved';}
            if($fetch->status == 2){echo 'Rejected';}
            ?>
          </td>     
          <td>
            <?php 
              if($_SESSION['ERP_SESS_ID'] == 1 || $_SESSION['ERP_SESS_ID'] == 605){
                if($fetch->status == 0){
                  echo '<a href="../master-ltr/ltr-recv-assigner.php?id2='.$fetch->id.'&stat=1"><button type="button" class="btn btn-success"> Approve</button></a> '; 
                  echo '<a href="../master-ltr/ltr-recv-assigner.php?id2='.$fetch->id.'&stat=2"><button type="button" class="btn btn-warning"> Reject</button></a> ';
                  echo '<a href="../master-ltr/ltr-recv-assigner.php?dlt2='.$fetch->id.'"><button type="button" class="btn btn-danger"> Delete</button></a> ';
                }
                if($fetch->status == 1){
                  echo '<a href="../master-ltr/ltr-recv-assigner.php?id2='.$fetch->id.'&stat=2"><button type="button" class="btn btn-warning"> Reject</button></a> ';
                }
                if($fetch->status == 2){
                  echo '<a href="../master-ltr/ltr-recv-assigner.php?id2='.$fetch->id.'&stat=1"><button type="button" class="btn btn-success"> Approve</button></a> ';
                  echo '<a href="../master-ltr/ltr-recv-assigner.php?dlt2='.$fetch->id.'"><button type="button" class="btn btn-danger"> Delete</button></a> '; 
                }
              }
            ?>
          </td>                           
        </tr>

        


      <?php } } ?>
    </tbody>
  </table>
  <!-- /.table-responsive -->
</div>
<!-- /.panel-body -->