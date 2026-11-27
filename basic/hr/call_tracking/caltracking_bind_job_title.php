<?php
  require_once('../../auth.php');
  include("../../config.php");

  $sesid = $_SESSION['ERP_SESS_ID'];
  if(isset($_POST['jd_no'])) {
    $jd = $_POST['jd_no'];
    $sql = "SELECT * from hr_job_description where `status` = '1' AND `jdno` = ".$jd."";
    $res = mysqli_query($con, $sql);
    $jobTitle = null;
    if(mysqli_num_rows($res) > 0) {
      while($row = mysqli_fetch_object($res)) {
        $jobTitle = $row->job_title;
        echo $jobTitle.',';
      }
    }
    if ($jobTitle !== null) {
      $qry = "SELECT * FROM hr_call_tracking WHERE (job_title='$jobTitle' AND is_shortlisted<>'Shortlisted') GROUP BY email,contact ORDER BY created_on DESC";
      $res_qry = mysqli_query($con, $qry);
      if(mysqli_num_rows($res_qry) > 0){ ?>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="form-group">
            <label for="cand_list">Already Existed List of Candidates :</label>
                <select name="cand_list" id="cand_list" class="form-control select2" onchange="getCandDetail(this.value)">
              <option value=""> -- Choose Candidate -- </option>
              <?php
                while($fetch = mysqli_fetch_object($res_qry)){
                  echo '<option value="'. $fetch->id .'">'. $fetch->name .'</option>';
                }
              ?>
            </select>
          </div>
        </div>
      <?php } else {
        echo '<p class="fw-bolder m-0 pt-1 text-center text-danger">NO CANDIDATE AVAILABLE !!!</p>';
      }
    }
  }

  if(isset($_POST['jd_select'])) {
    $lquery =mysqli_query ($con , "SELECT jdno,job_title,created_by,status_for_approve FROM  hr_job_description WHERE status_for_approve='1' AND created_by='$sesid'");
    echo '<option value="">--Select JD--</option>';
    while ($resu = mysqli_fetch_object($lquery))
    {
      echo '<option value="'. $resu->jdno .'">'. $resu->jdno .'('.$resu->job_title.')</option> ';
    }
  }


?>


<?php

  if(isset($_POST['cand_data'])){
    $cand_qry = "SELECT * FROM hr_call_tracking WHERE id = '".$_POST['cand_id']."'";
    $res_can_qry = mysqli_query($con, $cand_qry);
    $res_cand = mysqli_fetch_object($res_can_qry);
      if(mysqli_num_rows($res_can_qry) > 0){ ?>
        <form method="post" class="forms-sample">
          <div class="form-row">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
              <div class="form-group">
                <label for="namee">Name :</label>
                <input type="text" name="ctname" id="ctname" class="form-control" value="<?= $res_cand->name; ?>" placeholder="Name" autocomplete="off" readonly>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
              <div class="form-group">
                <label for="contact">Contact :</label>
                <input type="text" name="contact" id="contact" class="form-control" value="<?= $res_cand->contact; ?>" placeholder="Contact" autocomplete="off" maxlength="10">
              </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
              <div class="form-group">
                <label for="email">Email :</label>
                <input type="email" name="email" id="email" class="form-control" value="<?= $res_cand->email; ?>" placeholder="Email" autocomplete="off">
              </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
              <div class="form-group">
                <label for="experience">Experience :</label>
                <input type="text" name="experience" id="experience" class="form-control" value="<?= $res_cand->experience; ?>" placeholder="Experience" autocomplete="off">
              </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
              <div class="form-group">
                <label for="location">Location</label>
                <input type="text" name="location" id="location" class="form-control" value="<?= $res_cand->location; ?>" placeholder="Enter location" autocomplete="off">
              </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
              <div class="form-group">
                <label for="ctc">CTC :</label>
                <input type="text" name="ex_ctc" id="ctc" class="form-control" value="<?= $res_cand->ctc; ?>" placeholder="CTC" autocomplete="off" readonly>
              </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
              <div class="form-group">
                <label for="ctc">Expected CTC :</label>
                <input type="text" name="ctc" id="ctc" onkeyup="this.value=this.value.replace(/[^\d.]+/g,'')" class="form-control" value="" placeholder="CTC" autocomplete="off">
              </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
              <div class="form-group">
                <?php
                  $src_type = mysqli_fetch_object(mysqli_query($con,"SELECT `id`,`mstr_type` FROM `master_type` WHERE `mstr_type`='RECRUITMENT SOURCES'"));
                ?>
                <label for="mstr_type"><?= $src_type->mstr_type ?> :</label>
                <select name="mstr_type" id="mstr_type" class="form-control select2">
                  <option value="">--Select Source Type--</option>
                    <?php
                      $mstr_type_data =mysqli_query ($con , "SELECT `id`,`parent_id`,`mstr_type_value`,`status` FROM  `master_type_dtls` WHERE `parent_id`='".$src_type->id."' AND `status`='1' ");
                        while ($res_mstr_data = mysqli_fetch_object($mstr_type_data))
                        {
                          echo '<option value="' . $res_mstr_data->id . '" ' . (($res_mstr_data->id == $res_cand->mstr_type_dtl_id) ? 'selected' : '') . '>' . $res_mstr_data->mstr_type_value . '</option>';
                        }
                    ?>
                </select>
              </div>
            </div>

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <div class="form-group">
                <label for="remarks">Remarks :</label>
                <textarea name="remarks" id="remarks" class="form-control" placeholder="Remarks" autocomplete="off"></textarea>
              </div>
            </div>

          </div>
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
            <input type="submit" name="cltrcsubmit" id ="cltrcsubmit" value="Submit" class="btn btn-success mr-2">
          </div>
        </form>
<?php } } ?>


