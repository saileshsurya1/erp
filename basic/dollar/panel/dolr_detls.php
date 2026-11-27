<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['order'])){
    $order = $_POST['order'];
    $sql = "   SELECT x.*,y.`dprtmnt`,y.`id` as dpmntid,z.`sname`, z.`id` as stateid FROM `dolr_ordr_gnrt` x,`dolr_dprtmnt` y , `prj_state` z WHERE x.`dprtmnt`=y.`id` and x.`status`='1' and z.`id`=x.`stateid` and x.`id`='$order'  ";
    $res = mysqli_query($con, $sql);

    if(mysqli_num_rows($res) > 0) 
    { 
      	$row = mysqli_fetch_object($res);
		$ordr_dt=$row->ordr_dt;
		$wrktyp=$row->wrktyp;
		$dprtmnt=$row->dprtmnt;
		$sname=$row->sname;
		$stateid=$row->stateid;
		$dpmntid=$row->dpmntid;
		$wrktypid=$row->id;
    }
    else 
    {
		$ordr_dt=0;
		$wrktyp=0;
		$dprtmnt=0;
		$sname=0;
		$stateid=0;
		$dpmntid=0;
		$wrktypid=0;
    }
    echo $ordr_dt."*".$dprtmnt."*".$wrktyp."*".$sname."*".$stateid."*".$dpmntid;
  } ?>