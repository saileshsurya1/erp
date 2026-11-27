
<?php require_once('../config.php'); ?>


<?php
if(isset($_POST['reqnumber'])) {
  $nm = $_POST['reqnumber'];
  $sql = "SELECT x.*,y.`dept_name` FROM chq_rqentry  x , hr_department y where x.`status`='1' and x.`id`='$nm' and x.`dprtmnt`=y.`id`";
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0)
  {
    $row = mysqli_fetch_object($res);
    $dprtmntid=$row->dprtmnt;
    $dprtmntnm=$row->dept_name;
    $chqtype=$row->chqtyp;
    $propstyp=$row->propstyp;
    $rcrdid=$row->id;
    $purposestoredid=$row->prpsnm;
    $prpsother=$row->prpsother;

    $amount=$row->amount;
    $orgid=$row->organisation;

    $orgnm=mysqli_query($con,"SELECT * from prj_organisation where `status`='1' and id='$orgid'");
    $orgdetl=mysqli_fetch_object($orgnm);
    $orgnm=$orgdetl->organisation;

    if($purposestoredid==0) {
        $purposenm="OTHERS(SPECIFY DETAILS)";
    }else if($purposestoredid==2){  
        $purposenm="Insurance";
    }else if($purposestoredid==3){
        $purposenm="Finance";
    }else if($purposestoredid==4){  
        $purposenm="New account Opening";
    }else if($purposestoredid==5){  
        $purposenm="For Unsecured Loan";
    }else if($purposestoredid==6){  
        $purposenm="DD";                      //show purpose name
    }else if($purposestoredid==7){  
        $purposenm="FD";
    }else if($purposestoredid==8){  
        $purposenm="Vendor";
    }else if($purposestoredid==9){
        $purposenm="Transporter";
    }else if($purposestoredid==10){ 
        $purposenm="Employee";
    }else if($purposestoredid==1){ 
        $purposenm="SUPPLY";
    }
  if($propstyp=='1'){
    $partyoriginalid=$row->prtynm;
    $partyother='';
        $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$partyoriginalid' ";
        $res = mysqli_query($con, $sql);
        $fthsplr = mysqli_fetch_object($res);                
        $suplrnm=$fthsplr->supplier_name;

    $partyoriginalshow=$suplrnm;
  }else{
    $partyoriginalid=0;
    $partyother=$row->prtyother;
    $suplrnm='';
    $partyoriginalshow=$partyother;   
  }


    //$deptmntqry=mysqli_query($con,"SELECT * FROM `fin_bank` WHERE status='1' and orgname='$orgid'");
    $deptmntqry=mysqli_query($con,"SELECT x.*, y.bankname FROM `fin_bank` x, `fin_bankname` y WHERE x.nickname= y.id AND x.orgname='$orgid' AND x.status='1' GROUP BY x.nickname ORDER BY x.nickname ");
    $deptcnt=mysqli_num_rows($deptmntqry);
    if($deptcnt>0)
    {
      $isuebnk="<option value=''>--Select Bank--</option>";
      while($data=mysqli_fetch_object($deptmntqry))
      {
        $isuebnk.="<option value='".$data->nickname."'>".$data->bankname."</option>";
      }
    }else{
      $isuebnk="<option>No Records Found</option>";
    }
  }else{
        $dprtmntid=0;   //deptid store
        $dprtmntnm="NA";   //dept name show
        $chqtype="NA";   //cheque type store and store
        $propstyp='';   // purpose type store 
        $purposenm='';     // purpose name store

        $amount=0;
        $purposestoredid='';  //
        $prpsother='';
        $suplrnm='';
        $partyoriginalid='';
        $partyother='';
        $partyoriginalshow='';
        $orgid=0;
        $orgnm='';
        $isuebnk="<option>No Records Found</option>";
  }


  $sqlqry = "SELECT sum(amount) as chqisuamnt FROM `chqissueentry` WHERE reqno='$nm'";
  $reslt = mysqli_query($con, $sqlqry);
  if(mysqli_num_rows($reslt) > 0)
  {
    $row = mysqli_fetch_object($reslt);
    if($row->chqisuamnt!=''){
        $prvchqisuamnt=$row->chqisuamnt;
    }else{
        $prvchqisuamnt=0;
    }
    
  }else{
    $prvchqisuamnt=0;
  }



  echo $dprtmntid."*".$dprtmntnm."*".$chqtype."*".$propstyp."*".$purposenm."*".$purposestoredid."*".$prpsother."*".$partyoriginalid."*".$partyoriginalshow."*".$partyother."*".$orgnm."*".$orgid."*".$amount."*".$isuebnk."*".$prvchqisuamnt;
}
?>