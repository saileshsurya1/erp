<?php include("../../config.php"); ?>
<?php
if(isset($_POST['val']) && isset($_POST['type'])) {
$type=$_POST['type'];
$id = $_POST['val'];
$val1 = $_POST['val1'];
if($type==1){
    $dlt_atch_img=mysqli_query($con,"DELETE FROM `prj_vendor_rate_req_attachment` where id='".$id."'");
}else{
    $dlt_atch_img=mysqli_query($con,"DELETE FROM `prj_advendor_rate_req_attachment` where id='".$id."'"); 
}

?>
<h6><b>WhatsApp Attachment:</b></h6>
<?php 
if($type==1){
    $whtsapp_sql=mysqli_query($con,"SELECT id,prjm_id,attachment FROM prj_vendor_rate_req_attachment WHERE prjm_id='".$val1."'");
}else{
    $whtsapp_sql=mysqli_query($con,"SELECT id,prjm_id,attachment FROM prj_advendor_rate_req_attachment WHERE prjm_id='".$val1."'");   
}

while($whtsapp_fecth=mysqli_fetch_object($whtsapp_sql)){
?>
<div class="col-lg-2">
    <img src="whatsapp_attch/<?php echo $whtsapp_fecth->attachment;?>" style="width:150px;"> <button type="button" class="fa fa-remove" style="font-size:24px;color:red" onclick="dlt_atch_img(<?php echo $whtsapp_fecth->id;?>,<?php echo $val1;?>)"></button>
</div>
<?php }}?>