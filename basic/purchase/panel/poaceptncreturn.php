<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php

if(isset($_POST['sbmtacptnce'])){

$po_acc_id =$_POST['po_acc_id'];



$ext = pathinfo($_FILES['file_attchmnt']['name'], PATHINFO_EXTENSION);



    $pic_name = time().rand(1000,9999).'.'.$ext;



    $upl = move_uploaded_file($_FILES["file_attchmnt"]["tmp_name"], 'po_acceptance_attachment/'.$pic_name);



  $accqry = mysqli_query($con,"UPDATE `prj_po_order` SET `po_attachment`='$pic_name', `po_acceptance_status` = '1' WHERE `id`=".$po_acc_id);

if($accqry){



  $msg = "PO Acceptance Added Successfully.";

}

}





 ?>

<?php $ide = $_POST['poid'];

$ft_qry = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `prj_po_followup` x,`mstr_emp` y WHERE x.`followup_by_id` = y.`id` AND x.`po_tbl_id`=".$ide." ORDER BY `id` DESC");

$fetchp = mysqli_fetch_object($ft_qry);?>

<form name="myflwp" method="post" enctype="multipart/form-data">

        <div class="form-group col-lg-6 col-md-6">

          <label for="file_attchmnt">Attach File</label>

<input type="file" name="file_attchmnt" id="file_attchmnt" value=""  class="form-control" required>

<input type="hidden" name="po_acc_id" value="<?php echo $ide; ?>">



 

        </div>

 



        </div>



        <div class="modal-footer">

       

     <input type="submit" name="sbmtacptnce" value="SUBMIT" class="btn btn-success" id="sbmtacptnce">  



  </div>

</form>
