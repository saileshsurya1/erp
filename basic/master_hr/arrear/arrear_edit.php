<?php require_once('../../config.php'); 
 require_once '../../new_header.php';
?>
<?php 
//error_reporting(E_ALL);
if(isset($_POST['update'])) { // Update querya
    //echo "<pre>"; print_r($_POST); exit;
  // $adate = str_replace('/', '-', $_GET["applicable_date"]);
  // $applicableDate = date("Y-m-d", strtotime($adate));
  $id                     = $_GET['id'];
  //$arrear_id              = $_POST['arrear'];
  $arrear_calculation_id  = $_POST['arr_c'];
  $description            = $_POST['desc'];
  $applicable_date        = $_POST['appl_date'];
  $remark                 = $_POST['myCheck'];
  $updated_on             = date("Y-m-d H:i:s");
  $updated_by             = $_SESSION['ERP_SESS_ID'];
  $stage_no = 0;
  $status = 0;
  $sql = mysqli_query($con, "UPDATE hr_arrear_mstr SET arrear_calculation_id='$arrear_calculation_id',description='$description',applicable_date='$applicable_date',remark='$remark',updated_on='$updated_on',updated_by='$updated_by',status='$status' WHERE id ='$id'");
  if ($sql) {
  echo"<script>document.location.href='arrear_list.php';</script>";
}
}
?>
<?php
if(isset($_GET['id'])) {
$id = $_GET['id'];
$edit_data = mysqli_query($con, "SELECT a.*, b.mstr_type_value, b.id as bId,c.mstr_type_value as arrearId,c.id as cId FROM `hr_arrear_mstr` as a
LEFT JOIN master_type_dtls as b on a.arrear_calculation_id = b.id
LEFT JOIN master_type_dtls as c on a.arrear_id = c.id
WHERE a.id = '$id'");

$edit_value = mysqli_fetch_object($edit_data);
//echo"<pre>";print_r($edit_value);
}
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
              <h4 class="m-1"> Update Arrear Form</h4>
          </div>
          <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
             <div class="list_icon text-right mt-1">
                 <a href="arrear_list.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
               </div>
           </div>
        </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="panel panel-default">
                        <div class="panel-body p-1">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <form class="form-row" name="form" method="POST" class="forms-sample" >
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                         <label for="arrear">Arrear Name:</label>
                                         <input type="hidden" name="arrear" id = "arrear" value="<?php echo $edit_value->cId; ?>">
                                         <input class="form-control" value="<?php echo $edit_value->arrearId; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="ltr_ctg_nm">  Arrear Calculation On :</label>
                                            <select name="arr_c" id="arr_c" class="form-control" >
                                                <?php
                                                $get_arr_cal = mysqli_query($con, "SELECT * FROM master_type_dtls WHERE `status`='1' and `parent_id`='24'");
                                                while($get_arr_cal_res = mysqli_fetch_object($get_arr_cal)) { ?>
                                                    <option value="<?php echo $get_arr_cal_res->id; ?>" <?php if($edit_value->arrear_calculation_id == $get_arr_cal_res->id) {echo "selected";} ?>><?php echo $get_arr_cal_res->mstr_type_value; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Applicable Date :</label>
                                            <div class="input-group date" id="datepicker2">
                                            <input class="form-control" name="appl_date" id="appl_date" value="<?php echo $edit_value->applicable_date; ?>">
                                            <span class="input-group-addon">
                                          <i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i>
                                          </span>
                                       </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="ltr_ctg_nm1"> Description : </label>
                                            <textarea  id="desc" name="desc" class="form-control" rows="3"    style="resize:none"><?php echo $edit_value->description; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="ltr_ctg_nm">Remarks : </label>
                                            <textarea id="myCheck" name="myCheck" class="form-control" rows="3" style="resize:none" ><?php echo $edit_value->remark; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <input type="submit" value="Update" name="update" class="btn btn-primary btn-md " id="validationForm">
                                    </div>
                                </form>
                            </div> 
                         </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php require_once('../../new_footer.php'); ?>
   <script type='text/javascript'>
    $(function() {
   $('#datepicker1').datetimepicker({
       format: 'YYYY-MM-DD',
   });
   $('#datepicker2').datetimepicker({
       format: 'YYYY-MM-DD',
   });
  });
$("#validationForm").click(function(){
    // Make quick references to our fields
    //alert("hiiiiiii");
    var arrear_cal = document.getElementById('arr_c').value;
    var apdate = document.getElementById('id_0').value;
    var desc = document.getElementById('desc').value;
    var remark = document.getElementById('myCheck').value;

    if( arrear_cal=="" || arrear_cal==null){
         alert("Please Select arrear calculation on");
         return false;
     }if( apdate=="" || apdate==null){
         alert("Please Enter applicable date");
         return false;
     }if( desc=="" || desc==null){
         alert("Please Enter description");
         return false;
     }if( remark=="" || remark==null){
         alert("Please Enter remark");
         return false;
     }
});
</script>

   </body>
</html>



  



  