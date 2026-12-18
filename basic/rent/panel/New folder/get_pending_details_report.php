<?php require_once('../../config.php');
session_start();
$created_by = $_SESSION['ERP_SESS_ID'];
?>

<link href="../../css/bootstrap.min.css" rel="stylesheet">

<!-- DATETIMEPICKER CDNs -->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

<!-- DATETIMEPICKER CDNs -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<link rel="shortcut icon" href="images/favicon.png" />

<!-- Calendar -->
<script type="text/javascript" src="../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../calendar/datepicker.css" />
<!-- Custom Fonts -->
<link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
<!-- //Calendar -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
  $(document).ready(function() {


    $('#pro_id').DataTable({

      pagingType: "full_numbers",
      stateSave: true
    });
  });
</script>
<?php if (isset($_POST['org'])) {

  $o_id  = $_POST['org'];
  $query = mysqli_query($con, "SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`status`='1' AND x.`ent_status`='1' AND x.`currenr_rent_status`='1' AND x.`org_id`='$o_id' ");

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
        $i = 1;
        while ($fetch = mysqli_fetch_object($query)) {
        ?>
          <tr style="background-color:#f5f0f4;">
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
            <td nowrap="">
              <a href="view_renw_dtls_report.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
              <!-- <a href="add_rent_renewal_report.php?id=<?php //echo $fetch->id; 
                                                            ?>&u_id=<?php //echo $fetch->unique_id; 
                                                                    ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Renew</b></a> -->
              <a href="mng_renw_rent_report.php?id=<?php echo $fetch->id; ?>"></a>
              <button type="button" class="btn btn-danger btn-xs" style="font-weight: bold;" data-toggle="modal" onclick="doClose('<?php echo $fetch->id; ?>')">Close</button>
            </td>
          </tr>
      <?php $i++;
        }
      } ?>
      </tbody>
    </table>
  </div>


  <!-- Modal -->
  <div class="modal fade" id="managerent" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="border: 1px solid black; border: 2px solid #bce8f1;">
        <div class="modal-header" style="background: #bce8f1" ;>
          <h4 class="modal-title text-center" id="exampleModalLongTitle">Close Form</h4>
          <!-- <button type="button" class="btn btn-danger pull-right " data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span> -->
          </button>
        </div>
        <div class="modal-body" style="background-color: #f5f5f5" ;>

          <form id=" rent_hstry" name="submitform" method="POST" action="rent_closing_details.php">

            <div class="form-group">
              <input type="hidden" name="rentid" id="rentid" value="">
            </div>
            <div class="form-group">
              <label for="message-text" class=" col-form-label">Message:</label>
              <input type="text" class="form-control" cols="1000" id="message" name="message" placeholder="enter your message here">
            </div>
            <!--- 
            <div class="form-group">
              <label for="created_by"><b>Created By:</b></label>
              <select name="fullname" id="fullname" class="form-control ">
                <option class="w3-opacity" value="">--- Select name ---</option>
                <?php

                $result = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `status`= '1' Group BY `fullname` DESC; ");

                while ($fetch = mysqli_fetch_object($result)) {
                  echo '<option value="' . $fetch->id . '">' . $fetch->fullname . '</option>';
                }
                ?>
              </select>
            </div>
            --->

            <div class="form-group">
              <input type="hidden" name="created_by" value="<?php echo $created_by ?>">
                <label for="message-text" class="col-form-label">Closed Date:</label>
                <input type="date" class="form-control" name="closed_date" id="txtDate">
            </div>
            
            <div class="form-group text-center">
              <button type="button btn-danger" class="btn btn-danger" data-dismiss="modal">Close</button>
              <button class="btn btn-primary" type="submit" id="submit" name="submit" value="submit">Submit</button>
            </div>

          </form>
        </div>

      </div>
    </div>
  </div>

  <script>
    function doClose(rentid) {
      //alert(rentid);
      var answer = window.confirm("Do you want to Close ?");
      if (answer) {
        $("#rentid").val(rentid);
        $("#managerent").modal("show");
      } else {
        alert('Please Try Again!!');
      }
    }
  </script>

  <script language="javascript">
    $(document).ready(function() {
      $(function() {
        var dtToday = new Date();

        var month = dtToday.getMonth() + 1;
        var day = dtToday.getDate();
        var year = dtToday.getFullYear();
        if (month < 10)
          month = '0' + month.toString();
        if (day < 10)
          day = '0' + day.toString();

        var minDate = year + '-' + month + '-' + day;

        $('#txtDate').attr('min', minDate);
      });
    });
  </script>