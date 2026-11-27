<?php require_once('../config.php');
require_once('checkauth.php');   //Auth key check exist or not
 ?>
<?php
  if(isset($_POST['exp'])) {

    $exp = $_POST['exp'];
    $exp_nm = $_POST['expnm'];

    $sql = mysqli_query($con,"SELECT lnkwith,col_nm from fin_grouping_subtype where `id`='$exp'");

    $res = mysqli_fetch_object($sql);
    $lnkwith=$res->lnkwith;
    $col_nm=$res->col_nm;
   if($col_nm!='')
    {
        if($exp_nm!='')
    {
        $qury=mysqli_query($con,"select id,$col_nm from $lnkwith where $col_nm LIKE '%$exp_nm%'");
    }else{
       $qury=mysqli_query($con,"select id,$col_nm from $lnkwith");
    }
	   $result = array();
       ?>
      
      <?php  while($row = mysqli_fetch_object($qury)) 
       {
          
		  $exp_list = array("ID" => $row->id, "SupplierName" =>$row->$col_nm);
		  array_push($result, $exp_list);
       }
    }else
    {
      
	  $result = array(array("ID" => '0', "SupplierName" =>'NA'));
    }								
										
 echo json_encode($result);
  }
?>