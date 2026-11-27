<?php
require_once('../../config.php'); 

echo $_POST['pro_id'];

if(isset($_POST['pro_id']) && $_POST['pro_id']!=""){
?>
<option value=''>--Select Sub Project--</option>
<?php
    $prjid=$_POST['pro_id'];
    echo "SELECT  * FROM `prj_subproject` WHERE status='1' AND pid = '$prjid' ";
    $getsprj = mysqli_query($con, "SELECT  * FROM `prj_subproject` WHERE status='1' AND pid = '$prjid' ");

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