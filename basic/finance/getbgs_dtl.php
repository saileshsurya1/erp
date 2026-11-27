<?php include("../config.php"); ?>
<?php 
if(isset($_POST['scrtyp']) && isset($_POST['bgorgf'])){

	$orgfd = $_POST['bgorgf'];

	//echo $orgfd; 

	                  echo "<option value=''>"."--- Select---"."</option>";   

 $slctfdno = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `scnd_stgapv`='2' AND `fd_final_aprvl`='0' AND `remaingfd_amt` != '0.00' AND status_bg='0' AND `orgnist` ='$orgfd'"); 
 
// $slctfdno = mysqli_query($con, "SELECT final_fd.fd_no FROM fin_fddtls as final_fd left join `fin_fd_useddetail` as fd_details ON final_fd.fd_no=fd_details.fd_no LEFT JOIN fin_bgdtls as bg_details ON fd_details.bg_id=bg_details.id and (bg_details.scnds_aprvl=2 or (fd_details.bg_id!=bg_details.id)) and bg_details.orgnstion='$orgfd' group by final_fd.fd_no");
 
 //$slctfdno = mysqli_query($con, "SELECT * FROM `fin_fddtls` LEFT JOIN fin_fd_useddetail ON fin_fddtls.fd_no=fin_fd_useddetail.fd_no LEFT JOIN fin_bgdtls ON fin_fd_useddetail.bg_id=fin_bgdtls.id WHERE fin_bgdtls.scnds_aprvl=2 OR fin_fddtls.fd_no!= fin_fd_useddetail.fd_no and fin_bgdtls.orgnstion='$orgfd' group by fin_fddtls.fd_no");
 



                    while($ftchfddtl = mysqli_fetch_object($slctfdno))
                    {
                     echo '<option value="'.$ftchfddtl->id.'">'.$ftchfddtl->fd_no.'</option>';
                    }
}

?>

