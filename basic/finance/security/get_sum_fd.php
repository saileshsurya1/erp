<?php
require_once('../../config.php');
if(isset($_POST['btn']) && $_POST['btn'] == 1){
    $btn=$_POST['btn'];
    $orgidc=$_POST['slct'];
    $today = date("Y-m-d");
    $sql="SELECT * FROM `fin_fddtls` WHERE `id` NOT IN (SELECT `fd_id` FROM `fin_fdregister_status` WHERE `status`='1') AND `status`='2' AND fdexpr_date > NOW()  AND `orgnist`='$orgidc' ORDER BY `id` DESC";
    
    }else if(isset($_POST['btn']) && $_POST['btn'] == 0){
    $btn=$_POST['btn'];
    $orgidc=$_POST['slct'];
    $sql= "SELECT x.* FROM `fin_fddtls` x WHERE (x.`status`='5' or x.`status`='10' or x.`fdexpr_date` < NOW()) AND x.`orgnist`='$orgidc' ORDER BY x.`id` DESC";
   
  
}
$statement = mysqli_query($con, $sql);
//$statement->execute(); 
$total_fd_amt=0;
$total_data = mysqli_num_rows($statement);
if($total_data > 0){
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)){
        $total_fd_amt+=$fetch->fd_amt;
    }}
echo $total_fd_amt;
?>