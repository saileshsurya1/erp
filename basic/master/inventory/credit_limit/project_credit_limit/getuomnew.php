<?php include("../../../../config.php"); ?>
<?php
	$id = $_POST['m_id'];
	if(isset($_POST['m_id'])) { 

		
                                
            $newm = "SELECT * FROM `prj_material` WHERE `id`=$id and status ='1'";
            $resm = mysqli_query($con,$newm);
            $fetchs = mysqli_fetch_object($resm);
            
            echo $fetchs->uom;
             

 } ?>
