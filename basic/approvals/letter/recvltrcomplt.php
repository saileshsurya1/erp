<?php require_once('../../config.php'); ?>
<?php session_start(); ?>

<script>
  $(document).ready(function() {
    $('#pro_id').DataTable({
      pagingType: "full_numbers",
      stateSave: true
    });
  });
</script>

<script>

  function myFunction(str) {
    document.getElementById("myDropdown"+str).classList.toggle("show");
  }

  // Close the dropdown if the user clicks outside of it
  window.onclick = function(event) {
    if (!event.target.matches('.dropbtn')) {
      var dropdowns = document.getElementsByClassName("dropdown-content");
      var i;
      for (i = 0; i < dropdowns.length; i++) {
        var openDropdown = dropdowns[i];
        if (openDropdown.classList.contains('show')) {
          openDropdown.classList.remove('show');
        }
      }
    }
  }
</script>
<style>

  .dropbtn {
    background-color:#75a3a3;
    color: white;
    padding: 5px;
    font-size: 11px;
    border: none;
    cursor: pointer;
  }

  .dropbtn:hover, .dropbtn:focus {
    background-color: #cccc00;
  }

  .dropdown_nw {
    display: inline-block;
  }

  .dropdown-content {
    display: none;
    position: absolute;
    background-color: #f1f1f1;
    min-width: auto;
    overflow: auto;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
    z-index: 1;
  }

  .dropdown-content a {
    color: black;
    padding: 5px 5px;
    text-decoration: none;
    display: block;
  }

  .dropdown_nw a:hover {background-color: #ddd;}

  .show {display: block;}
</style>
<?php
// if(isset($_GET['mailid'])){
//    $sql_qry = mysqli_query($con, "SELECT  x.*,y.mail_id FROM ltr_details x,hr_employee_service_register y WHERE  x.id=y.id AND x.id=".$_GET['mailid']);
//    $ftch = mysqli_fetch_object($sql_qry);
//     $to = $ftch->mail_id; 
//     $id = $ftch->id;

//    $from = '17cse168.nehamahana@giet.edu'; // Consta

//      $from_name = 'Surya International';

//       $subject = 'CV shortlisting from Surya International.';
//echo smtp_mailer('nehamahana5353@gmail.com','subject',)
//     $sql_qry1 = mysqli_query($con, "SELECT * FROM `ltr_details` WHERE `id`=".$_GET['mailid']);
// $ftch1 = mysqli_fetch_object($sql_qry1);
// if($ftch1){


?>
<div class="col-lg-12" >
  <div class="panel panel-default">
    <div class="panel-heading">

      <?php

          $where = "y.`id` = x.`entered_by` AND x.`organisation`=p.`id`  AND x.`department`= a.`id` AND x.`letter_status`= '2' ";

           $sql = "SELECT DISTINCT(x.`id`),x.`entered_by`,x.`date`,x.`organisation`,x.`department`,x.`letter_type`,x.`letter_no`,x.`letter_date`,x.`sender`,
           x.`subject`,x.`letter_priority`,x.`attachment`,x.`received_through`,x.`docket_no`,x.`received_by`,x.`received_date`,x.`assign_to`,x.`comments`,
           x.`notes`,x.`letter_status`,x.`comptdt`, x.`created_on` , x.`status`, y.`fullname` ,p.`organisation` as o_nm, a.`dept_name` FROM 
           recv_ltr_dtls x ,mstr_emp y,prj_organisation p , hr_department a  WHERE ".$where." ORDER BY x.`id` DESC";
       
   
           $query = mysqli_query($con,$sql);
      ?>

      <div class="table-responsive">
        <table class="table table-striped" id='pro_id' style="width:100%;margin-top: 15px" border='2'>
          <thead> 
              <tr style="background-color:#a2fc8b;"> 
                <th>Sl. No.</th>
                <th>Entry Date</th>
                <th>Letter Date</th>
                <th>Department</th>
                <th>Organisation</th>
                <th>Type</th>
                <th>Sender</th>
                <th>Priority</th>
                <th>Recieve Date</th>
                <th>Complete Date</th>
                <th>Ageing</th>
                <th>Entered By</th>
                <th>Status</th>
                <th>operation</th>
              </tr>
          </thead>
          <tbody>
            <?php
              $cntrw=mysqli_num_rows($query);
              if($cntrw>0){
                $i=1;
                $todate=date('Y-m-d');
                while($fetch222=mysqli_fetch_object($query)){
                  $cmpdt_date=($fetch222->comptdt=='0000-00-00')?$todate:$fetch222->comptdt;
                  $age= ceil(abs(strtotime($cmpdt_date) - strtotime($fetch222->letter_date))/86400);
                  $rcrdav=1; 

                  $sql2 = "SELECT `dept_head` FROM `hr_employee_service_register` WHERE `department_id` = $fetch222->department limit 1";
                  $query2 = mysqli_query($con,$sql2);
                  while($fetch2=mysqli_fetch_object($query2)){
                    $dept_head = $fetch2->dept_head;
                  }
                    if($dept_head == $_SESSION['ERP_SESS_ID']){
                  
            ?>
            <tr style="background-color:#f5f0f4;">
                  <td><?php echo $i; ?></td>
                  <td><?php $sid=$_SESSION['ERP_SESS_ID']; echo $fetch222->date; ?></td>
                  <td><?php echo $fetch222->letter_date; ?></td>
                  <td><?php echo $fetch222->dept_name; ?></td>
                  <td><?php echo $fetch222->o_nm; ?></td>
                  <td><?php echo $fetch222->letter_type; ?></td>
                  <td><?php echo $fetch222->sender; ?></td>
                  <td><?php echo $fetch222->letter_priority; ?></td>
                  <td><?php echo $fetch222->received_date; ?></td>
                  <td><?php echo $fetch222->comptdt; ?></td>
                  <td><?php echo $age; ?></td>
                  <td><?php echo $fetch222->fullname; ?></td>
                  <td><?php if( $fetch222->letter_status == '0'){ echo 'Pending'; }else if($fetch222->letter_status == '1') { echo 'In Progress'; }else if($fetch222->letter_status == '2') { echo 'Completion Submitted'; }else if($fetch222->letter_status == '3') { echo 'On Hold'; }else{ echo 'completed'; }?></td>
                  <td nowrap="">
                  <a href="letter/approvecompleteltr.php?id=<?php echo $fetch222->id; ?>&assign_to=<?php echo $fetch222->assign_to; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Approve</b></a>
                  </td>
            </tr> 
            <?php
                $i++;
                }
              }
              }else{
              } 
            ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>
