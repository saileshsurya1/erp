<option value=''>--Select Sub Project--</option>
<?php
require_once('../../../../auth.php'); 
require_once('../../../../config.php'); 

if(isset($_POST['p_id']) && $_POST['p_id']!=""){
    $getsprj = mysqli_query($con, "SELECT  * FROM `prj_subproject` WHERE status='1' AND pid = '$_POST[p_id]' ");

?>

<?php
if(mysqli_num_rows($getsprj)>0){
    while($fetch_row=$getsprj->fetch_object()){
        if($fetch_row->id!=0){
?>
        <option value='<?php echo $fetch_row->id;?>'><?php echo $fetch_row->spname;?></option>
<?php
        }
    }
}
}else{
$getsprj = mysqli_query($con, "SELECT  * FROM `prj_subproject` WHERE status='1'");
    while($fetch_row=$getsprj->fetch_object()){
    if($fetch_row->id!=0){
?>  
    <option value='<?php echo $fetch_row->id;?>'><?php echo $fetch_row->spname;?></option>
<?php
    }
    }
}
?>