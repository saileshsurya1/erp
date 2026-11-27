<?php
function approval_supplier($con, $table_name,$id,$sts)
{
    $sql = mysqli_query($con, "UPDATE fin_local_supplier SET isapprove='$sts' WHERE id='$id'");
    if($sql){
        return 1;
    }else{
        return 2;
    }
}
?>