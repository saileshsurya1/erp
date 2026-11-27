<?php require_once('../../config.php'); ?>

<?php require_once('../../workflownotif.php'); ?>

<?php
session_start();
include "clsOperatorPayment.php";
$objOptrPayment = new clsOperatorPayment($con);

date_default_timezone_set('Asia/Kolkata');
$sesid = $_SESSION['ERP_SESS_ID'];
?>

<?php

#Code for fetching project name

if(isset($_GET['p_id']) && $_GET['p_id']!=''){

  $sql1 = "SELECT id, pname FROM `prj_project` WHERE status='1' ORDER BY pname";

  $result1 = mysqli_query($con, $sql1);

  $numrows = mysqli_num_rows($result1);

  if($numrows > 0){
    echo "<option value=''>--Select--</option>";
    while($projdata = mysqli_fetch_object($result1)){
      echo "<option value='$projdata->id'> $projdata->pname </option>";
    }
  }
}

#Code for fetching sub-project name

if(isset($_GET['proj_id']) && $_GET['proj_id']!=''){

  $projid = $_GET['proj_id'];

  $sql2 = "SELECT id, spname FROM `prj_subproject` WHERE pid='$projid' AND status='1'";

  $result2 = mysqli_query($con, $sql2);

  $numrows = mysqli_num_rows($result2);

  if($numrows > 0){
    echo "<option value=''>--Select--</option>";

    while($subprojdata = mysqli_fetch_object($result2)){
      echo "<option value='$subprojdata->id'> $subprojdata->spname </option>";
    }
  }else{
    echo "<option value=''> Not Available </option>";
  }
}


#Code for fetching state name

if(isset($_GET['stnm']) && $_GET['stnm']!=''){

  $sql3 = "SELECT id, sname FROM `prj_state` WHERE status='1' ORDER BY sname";
  $result3 = mysqli_query($con, $sql3);
  $numrows = mysqli_num_rows($result3);
  if($numrows > 0){
    echo "<option value=''>--Select--</option>";
    while($statedata = mysqli_fetch_object($result3)){
      echo "<option value='$statedata->id'> $statedata->sname </option>";
    }
  }
}

#Code for fetching district name according to state name

if(isset($_GET['stid']) && $_GET['stid']!=''){

  $stateid = $_GET['stid'];

  //$sql4 = "SELECT id, distname FROM `prj_district` WHERE sid='$stateid' AND status='1' GROUP BY distname ORDER BY distname";

  $sql4 = "SELECT id, distname FROM `prj_district` WHERE sid='$stateid' AND status='1' ORDER BY distname";

  $result4 = mysqli_query($con, $sql4);

  $numrows = mysqli_num_rows($result4);

  if($numrows > 0){

    echo "<option value=''>--Select--</option>";

    while($distdata = mysqli_fetch_object($result4)){
      echo "<option value='$distdata->id'> $distdata->distname </option>";
    }
  }else{
    echo "<option value=''> Not Available </option>";
  }
}

#Code for fetching block name according to state and distict name

if(isset($_GET['sttid']) && $_GET['sttid']!='' && isset($_GET['distid']) && $_GET['distid']!=''){

  $stateid = $_GET['sttid'];

  $distid = $_GET['distid'];


  //$sql5 = "SELECT id, blockname FROM `prj_block` WHERE sid='$stateid' AND did='$distid' AND status='1' GROUP BY blockname ORDER BY blockname";

  $sql5 = "SELECT id, blockname FROM `prj_block` WHERE sid='$stateid' AND did='$distid' AND status='1' ORDER BY blockname";

  $result5 = mysqli_query($con, $sql5);

  $numrows = mysqli_num_rows($result5);

  if($numrows > 0){

    echo "<option value=''>--Select--</option>";

    while($blockdata = mysqli_fetch_object($result5)){
      echo "<option value='$blockdata->id'> $blockdata->blockname </option>";
    }
  }

  else{
    echo "<option value=''> Not Available </option>";
  }
}


#Code for fetching GP name according to state, distict and block name

if(isset($_GET['stt_id']) && $_GET['stt_id']!='' && isset($_GET['dist_id']) && $_GET['dist_id']!='' && isset($_GET['blkid']) && $_GET['blkid']!=''){

  $stateid = $_GET['stt_id'];

  $distid = $_GET['dist_id'];

  $blkid = $_GET['blkid'];


  //$sql6 = "SELECT id, gpname FROM `prj_gpanchayat` WHERE sid='$stateid' AND did='$distid' AND bid='$blkid' AND status='1' GROUP BY gpname ORDER BY gpname";

  $sql6 = "SELECT id, gpname FROM `prj_gpanchayat` WHERE sid='$stateid' AND did='$distid' AND bid='$blkid' AND status='1' ORDER BY gpname";

  $result6 = mysqli_query($con, $sql6);

  $numrows = mysqli_num_rows($result6);

  if($numrows > 0){

    echo "<option value=''>--Select--</option>";

    while($gpdata = mysqli_fetch_object($result6)){
      echo "<option value='$gpdata->id'> $gpdata->gpname </option>";
    }
  }

  else{
    echo "<option value=''> Not Available </option>";
  }
}

#Code for fetching Village name according to state, distict, block and GP name

if(isset($_GET['stateID']) && $_GET['stateID']!='' && isset($_GET['distictID']) && $_GET['distictID']!='' && isset($_GET['blockID']) && $_GET['blockID']!='' && isset($_GET['gpid']) && $_GET['gpid']!=''){

  $stateid = $_GET['stateID'];

  $distid = $_GET['distictID'];

  $blkid = $_GET['blockID'];

  $gpid = $_GET['gpid'];


  //$sql7 = "SELECT id, villagename FROM `prj_village` WHERE sid='$stateid' AND did='$distid' AND bid='$blkid' AND gid='$gpid' AND status='1' GROUP BY villagename ORDER BY villagename";

  $sql7 = "SELECT id, villagename FROM `prj_village` WHERE sid='$stateid' AND did='$distid' AND bid='$blkid' AND gid='$gpid' AND status='1' ORDER BY villagename";

  $result7 = mysqli_query($con, $sql7);

  $numrows = mysqli_num_rows($result7);

  if($numrows > 0){

    echo "<option value=''>--Select--</option>";

    while($villagedata = mysqli_fetch_object($result7)){

      echo "<option value='$villagedata->id'> $villagedata->villagename </option>";

    }

  }

  else{

    echo "<option value=''> Not Available </option>";

  }

}



# Code for fetching Habitat name
if(
    isset($_GET['pjid']) && $_GET['pjid']!='' && 

    isset($_GET['subpjid']) && $_GET['subpjid']!='' && 

    isset($_GET['stdid']) && $_GET['stdid']!='' && 

    isset($_GET['dstid']) && $_GET['dstid']!='' && 

    isset($_GET['blkid']) && $_GET['blkid']!='' && 

    isset($_GET['pnchtid']) && $_GET['pnchtid']!='' && 

    isset($_GET['villageid']) && $_GET['villageid']!='')
  {

    $prjid = $_GET['pjid'];

    $subprjid = $_GET['subpjid'];

    $stdid = $_GET['stdid'];

    $dstid = $_GET['dstid'];

    $blkid = $_GET['blkid'];

    $pnchtid = $_GET['pnchtid'];

    $villageid = $_GET['villageid'];


    /* $query1 = mysqli_query($con, "SELECT `unique_id` FROM `prj_order` WHERE `project_name`='$prjid' AND `status`='1'");

    $prjdata = mysqli_fetch_object($query1);

    $prj_unique_id = $prjdata->unique_id;


    $query2 = mysqli_query($con, "SELECT `sid` FROM `prj_order_details` WHERE `sp_name`='$subprjid' AND `unique_id`='$prj_unique_id' AND `sid`='$stdid' AND `status`='1'");

    $statedata = mysqli_fetch_object($query2);

    $state_id = $statedata->sid;


    $query3 = mysqli_query($con, "SELECT `id`, `habitatname`, `qty` FROM `prj_order_add` WHERE `unique_id`='$prj_unique_id' AND `did`='$dstid' AND `bid`='$blkid' AND `gid`='$pnchtid' AND `vid`='$villageid' AND `status`='1'");

    $numrows = mysqli_num_rows($query3);

    if($numrows > 0){

      echo "<option value=''>--Select--</option>";

      while($habitatdata = mysqli_fetch_object($query3)){

        echo "<option value='$habitatdata->id'> $habitatdata->habitatname </option>";

      }

    }

    else{

      echo "<option value=''> Not Available </option>";

    } */

    $query3 = "SELECT poa.id, poa.unique_id, poa.habitatname
              FROM prj_order po, prj_order_details pod, prj_order_add poa
              WHERE 
              po.unique_id=pod.unique_id AND 
              po.unique_id=poa.unique_id AND 
              pod.unique_id=poa.unique_id AND
              po.status=pod.status=1 AND po.status=poa.status=1 AND 
              po.project_name='$prjid' AND pod.sp_name='$subprjid' AND pod.sid='$stdid' AND 
              poa.did='$dstid' AND poa.bid='$blkid' AND poa.gid='$pnchtid' AND poa.vid='$villageid'";

    $fetchdata = mysqli_query($con, $query3);
    $numrows = mysqli_num_rows($fetchdata);
    if($numrows > 0){
      echo "<option value=''>--Select--</option>";
      while($habitatdata = mysqli_fetch_object($fetchdata)){
        echo "<option value='$habitatdata->id#$habitatdata->habitatname'>$habitatdata->habitatname</option>";
      }
    }
    else{
      $habitatsql = "SELECT id, habitatname FROM `main_prj_add` WHERE `project_id`='$prjid' AND `subprj_id`='$subprjid' 
                    AND `sid`='$stdid' AND `did`='$dstid' AND `bid`='$blkid' AND `gid`='$pnchtid' AND `vid`='$villageid' AND status='1'";

      $fetchhabitat = mysqli_query($con, $habitatsql);
      echo "<option value=''>--Select--</option>";
      $num_rows = mysqli_num_rows($fetchhabitat);
      if($num_rows > 0){
        while( $habitatdata = mysqli_fetch_object($fetchhabitat) ){
          echo "<option value='$habitatdata->id#$habitatdata->habitatname'>$habitatdata->habitatname</option>";
        }
      }
      else{
        echo "<option value=''> Not Available </option>";
      }
    }
  }
?>

<?php
if(isset($_GET['optrno']) && $_GET['optrno']!='')

{

  $operatorid = $_GET['optrno'];


  # Master Datas

  $query1 = "SELECT * FROM `prj_optr_master` WHERE status='1' AND operatorid='$operatorid'";

  $results1 = mysqli_query($con, $query1);

  $num_rows1 = mysqli_num_rows($results1);

  if($num_rows1 > 0){

    while($arrOptrMaster = mysqli_fetch_object($results1)){
      $operatorname = $arrOptrMaster->operatorname;
      $fathername = $arrOptrMaster->operatorfathername;
      $dob = $arrOptrMaster->operatordob;
      $contactno = $arrOptrMaster->operatorcontact;
      $address = $arrOptrMaster->operatoraddrs;
    }
  }

  # Project Datas

  $query2 = "SELECT * FROM `prj_optr_prjdetails` WHERE optrid='$operatorid'";

  $results2 = mysqli_query($con, $query2);

  $num_rows2 = mysqli_num_rows($results2);

  if($num_rows2 > 0){

    while($arrProjectMaster = mysqli_fetch_object($results2))
    {

      $projname = $objOptrPayment->getProjectName($arrProjectMaster->prjid);

      $subprojname = $objOptrPayment->getSubProjectName($arrProjectMaster->subprjid, $arrProjectMaster->prjid);

      $statename = $objOptrPayment->getStateName($arrProjectMaster->stateid);

      $districtname = $objOptrPayment->getDistrictName($arrProjectMaster->distid, $arrProjectMaster->stateid);

      $blockname = $objOptrPayment->getBlockName($arrProjectMaster->blockid, $arrProjectMaster->stateid, $arrProjectMaster->distid);

      $gpname = $objOptrPayment->getPanchayatName($arrProjectMaster->gpid, $arrProjectMaster->stateid, $arrProjectMaster->distid, $arrProjectMaster->blockid);

      $villagename = $objOptrPayment->getVillageName($arrProjectMaster->villageid, $arrProjectMaster->stateid, $arrProjectMaster->distid, $arrProjectMaster->blockid, $arrProjectMaster->gpid);

      $habitatname = $objOptrPayment->getHabitatName($arrProjectMaster->habitatid, $arrProjectMaster->stateid, $arrProjectMaster->distid, $arrProjectMaster->blockid);

      $unit = $arrProjectMaster->unitid;

      $unithandover = $arrProjectMaster->unithandover;

      $unitassigned = $arrProjectMaster->unitassigned;

      $agreementdoc = $arrProjectMaster->agrmnt;

      $fromdate = $arrProjectMaster->fromdate;

      $todate = $arrProjectMaster->todate;
    }
  }


  # Bank Datas

  $query3 = "SELECT * FROM `prj_optr_bankdetails` WHERE optrid='$operatorid'";

  $results3 = mysqli_query($con, $query3);

  $num_rows3 = mysqli_num_rows($results3);

  if($num_rows3 > 0){

    while($arrBankMaster = mysqli_fetch_object($results3)){

      $paymode = $arrBankMaster->paymentmode;

      $aadharno = base64_decode($arrBankMaster->aadharno);

      $panno = base64_decode($arrBankMaster->pan);

      $bankname = $arrBankMaster->bankname;

      $accntno = base64_decode($arrBankMaster->bankaccntno);

      $bankifsc = $arrBankMaster->bankifsc;

      $benefname = $arrBankMaster->beneficiaryname;

      $relationship = $arrBankMaster->relationship;

      $attachmentdoc = $arrBankMaster->attachment;

    }

  }

?>

  <form class="well well-sm" method="POST" style="margin-top:10px">

    <div class="row">

      <div class="col-lg-12">

        <h6 class="bg-heading text-primary">Basic Information</h6>

      </div>

    </div>


    <section style="border:1px solid #ddd; padding:5px">

      <div class="row">

        <div class="col-sm-2">

          <div class="form-group">

            <label for="project">Operator Name</label> <br/>

            <label> <?php echo $operatorname;?> </label>

          </div>

        </div>


        <div class="col-sm-2">

          <div class="form-group">

            <label for="subprj">Father's Name</label> <br/>

            <label> <?php echo $fathername;?> </label>

          </div>

        </div>


        <div class="col-sm-2">

          <div class="form-group">

            <label for="rate">Date of Birth</label> <br/>

            <label> <?php echo $dob;?> </label>

          </div>

        </div>


        <div class="col-sm-2">

          <div class="form-group">

            <label for="rate">Contact No</label> <br/>

            <label> <?php echo $contactno;?> </label>

          </div>

        </div>


        <div class="col-sm-4">

          <div class="form-group">

            <label for="rate">Permanent Address</label> <br/>

            <label> <?php echo $address;?> </label>

          </div>

        </div>

      </div>

    </section>


    <div class="row">

      <div class="col-lg-12">

        <h6 class="bg-heading text-primary">Professional Information</h6>

      </div>

    </div>


    <section style="border:1px solid #ddd; padding:5px">

      <div class="row">

        <div class="col-sm-2">

          <div class="form-group">

            <label for="project">Project Name</label>

            <label> <?php echo $projname;?> </label>

          </div>

        </div>


        <div class="col-sm-2">

          <div class="form-group">

            <label for="subprj">Sub Project</label>

            <label> <?php echo $subprojname;?> </label>

          </div>

        </div>


        <div class="col-sm-2">

          <div class="form-group">

            <label for="state">State</label> <br/>

            <label> <?php echo $statename;?> </label>

          </div>

        </div>


        <div class="col-sm-2">

          <div class="form-group">

            <label for="rate">District</label> <br/>

            <label> <?php echo $districtname;?> </label>

          </div>

        </div>


          <div class="col-sm-2">

            <div class="form-group">

              <label for="rate">Block</label> <br/>

              <label> <?php echo $blockname;?> </label>

            </div>

          </div>


          <div class="col-sm-2">

            <div class="form-group">

              <label for="rate">GP</label> <br/>

              <label> <?php echo $gpname;?> </label>

            </div>

          </div>

      </div>


      <div class="row">

        <div class="col-sm-2">

          <div class="form-group">

            <label for="project">Village</label> <br/>

            <label> <?php echo $villagename;?> </label>

          </div>

        </div>


        <div class="col-sm-2">

          <div class="form-group">

            <label for="subprj">Habitat</label> <br/>

            <label> <?php echo $habitatname;?> </label>

          </div>

        </div>


        <div class="col-sm-2">

          <div class="form-group">

            <label for="rate">Unit</label> <br/>

            <label> <?php echo $unit;?> </label>

          </div>

        </div>


        <div class="col-sm-2">

          <div class="form-group">

            <label for="rate">Unit Handover</label> <br/>

            <label> <?php echo $unithandover;?> </label>

          </div>

        </div>


        <div class="col-sm-2">

          <div class="form-group">

            <label for="rate">Unit Assigned</label> <br/>

            <label> <?php echo $unitassigned;?> </label>

          </div>

        </div>


        <div class="col-sm-2">

          <div class="form-group">

            <label for="rate">Agreement</label>

            <!-- <label> <?php //echo $agreementdoc;?></label> -->

            <?php
            $count = substr_count($agreementdoc,",");
            if($count > 1){
              for($i=0; $i<$count; $i++){
                $getdata = explode(",", $agreementdoc);
                $imgnum = $getdata[$i];
              ?>
                <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $imgnum;?>" target="_blank"> <?php echo $imgnum;?></a> </label>
              <?php
              }
            }
            else if($count==1){
              $getdata = explode(",", $agreementdoc);
              $imgnum1 = $getdata[0];
              $imgnum2 = $getdata[1];
            ?>
            <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $imgnum1;?>" target="_blank"> <?php echo $imgnum1;?></a> </label>
            <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $imgnum2;?>" target="_blank"> <?php echo $imgnum2;?></a> </label>
            <?php 
            }
            else{ ?>
              <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $agreementdoc;?>" target="_blank"> <?php echo $agreementdoc;?></a> </label>
            <?php } ?>

          </div>

        </div>

      </div>

    </section>



    <div class="row">

      <div class="col-lg-12">

        <h6 class="bg-heading text-primary">Other Information</h6>

      </div>

    </div>



    <section style="border:1px solid #ddd; padding:5px">

      <div class="row">

        <div class="col-sm-2">

          <div class="form-group">

            <label for="project">From Date</label> <br/>

            <label> <?php echo $fromdate;?> </label>

          </div>

        </div>



        <div class="col-sm-2">

          <div class="form-group">

            <label for="subprj">To Date</label> <br/>

            <label> <?php echo $todate;?> </label>

          </div>

        </div>



        <div class="col-sm-2">

          <div class="form-group"> 

            <label for="rate">Payment Mode</label> <br/>

            <label> <?php echo $paymode;?> </label>

          </div>

        </div>



        <div class="col-sm-2">

          <div class="form-group">

              <label for="rate">Aadhar No</label> <br/>

              <label> <?php echo $aadharno;?> </label>

          </div>

        </div>



        <div class="col-sm-2">

          <div class="form-group">

            <label for="rate">PAN</label> <br/>

            <label> <?php echo $panno;?> </label>

          </div>

        </div>



        <div class="col-sm-2">

          <div class="form-group">

            <label for="rate">Bank Name</label> <br/>

              <label> <?php echo $bankname;?> </label>

          </div>

        </div>

      </div>



      <div class="row">

        <div class="col-sm-2">

          <div class="form-group">

            <label for="rate">Bank A/C</label> <br/>

            <label> <?php echo $accntno;?> </label>

          </div>

        </div>



        <div class="col-sm-2">

          <div class="form-group">

            <label for="project">IFSC</label> <br/>

            <label> <?php echo $bankifsc;?> </label>

          </div>

        </div>



        <div class="col-sm-2">

          <div class="form-group">

            <label for="subprj">Beneficiary Name</label> <br/>

            <label> <?php echo $benefname;?> </label>

          </div>

        </div>



        <div class="col-sm-2">

          <div class="form-group">

            <label for="rate">Relationship</label> <br/>

            <label> <?php echo $relationship;?> </label>

          </div>

        </div>



        <div class="col-sm-2">

          <div class="form-group">

            <label for="rate">Attachment</label> 

            <label> <?php //echo $attachmentdoc;?> </label>

            <?php
            $count = substr_count($attachmentdoc,",");
            if($count >1){
              for($j=0; $j<$count; $j++){
                $getdata = explode(",", $attachmentdoc);
                $imgnum = $getdata[$j];
              ?>
                <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $imgnum;?>" target="_blank"> <?php echo $imgnum;?></a> </label>
              <?php
              }
            }
            else if($count==1){
              $getdata = explode(",", $attachmentdoc);
              $imgnum1 = $getdata[0];
              $imgnum2 = $getdata[1];
            ?>
            <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $imgnum1;?>" target="_blank"> <?php echo $imgnum1;?></a> </label>
            <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $imgnum2;?>" target="_blank"> <?php echo $imgnum2;?></a> </label>
            <?php 
            }
            else{ ?>
              <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $attachmentdoc;?>" target="_blank"> <?php echo $attachmentdoc;?></a> </label>
            <?php } ?>

          </div>

        </div>

      </div>

    </section>

  </form>

<?php

}?>



<?php

#Code for fetching Operator details according to operatorid

if(isset($_GET['optr_id']) && $_GET['optr_id']!='')

{

  $optrid = $_GET['optr_id'];


  # If Operator Rate is already assigned, then fetch this amount

  $sql_optr_cost = "SELECT id, optrrate, optr_ratefor FROM `prj_optr_rate` WHERE operatorid='$optrid' AND status='1'";

  $optr_cost = mysqli_query($con, $sql_optr_cost);

  $tot_rows = mysqli_num_rows($optr_cost);

  if($tot_rows==1){

    $arrOptrCost = mysqli_fetch_object($optr_cost);

    $rowid = $arrOptrCost->id;

    $optrrate = $arrOptrCost->optrrate;

    $rate_for = $arrOptrCost->optr_ratefor;

  }

  else{

    $optrrate = 0.00;

    $rate_for = "Null";

  }



  $sqloptr = "SELECT * FROM `prj_optr_prjdetails` WHERE optrid='$optrid'";

  $optrdata = mysqli_query($con, $sqloptr);

  $totrows = mysqli_num_rows($optrdata);

  if($totrows > 0)

  {

    while($arroptrdata = mysqli_fetch_object($optrdata))

    {

      $statename = $objOptrPayment->getStateName($arroptrdata->stateid);

      $districtname = $objOptrPayment->getDistrictName($arroptrdata->distid, $arroptrdata->stateid);

      $blockname = $objOptrPayment->getBlockName($arroptrdata->blockid, $arroptrdata->stateid, $arroptrdata->distid);

      $gpname = $objOptrPayment->getPanchayatName($arroptrdata->gpid, $arroptrdata->stateid, $arroptrdata->distid, $arroptrdata->blockid);

      $villagename = $objOptrPayment->getVillageName($arroptrdata->villageid, $arroptrdata->stateid, $arroptrdata->distid, $arroptrdata->blockid, $arroptrdata->gpid);

      $habitatname = $objOptrPayment->getHabitatName($arroptrdata->habitatid, $arroptrdata->stateid, $arroptrdata->distid, $arroptrdata->blockid);



      $dataArray = array(

                  "statename"=>$statename,

                  "stateid"=>$arroptrdata->stateid,



                  "distname"=>$districtname,

                  "distid"=>$arroptrdata->distid,



                  "blockname"=>$blockname,

                  "blockid"=>$arroptrdata->blockid,



                  "panchayatname"=>$gpname,

                  "panchayatid"=>$arroptrdata->gpid,



                  "villagename"=>$villagename,

                  "villageid"=>$arroptrdata->villageid,



                  "habitatname"=>$habitatname,

                  "habitatid"=>$arroptrdata->habitatid,

                  

                  "operatorcost"=>$optrrate,

                  "optrratefor"=> $rate_for

              );

    }

    echo json_encode($dataArray);

  }

}

?>

<?php
#Code to save All Operators Rate
if( 
  isset($_POST['prjid']) && $_POST['prjid']!='' && 
  isset($_POST['subprjid']) && $_POST['subprjid']!='' && 
  isset($_POST['prjrate']) && $_POST['prjrate']!='' && 
  isset($_POST['prjterm']) && $_POST['prjterm']!='' &&
  isset($_POST['hidopid']) && $_POST['hidopid']!='')
{

  $prjid = $_POST['prjid'];
  $subprjid = $_POST['subprjid'];
  $prjrate = $_POST['prjrate'];
  $prjterm = ucfirst($_POST['prjterm']);
  $hidoptrid = $_POST['hidopid'];

  $optrid_array = json_decode($hidoptrid,true);
  $totoptrid = count($optrid_array);
  $uniqueid = date('Ymdhis');


  # Fetching Project Name According to Project ID

  $result1 = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE id='$prjid' AND status='1'");
  $projdata = mysqli_fetch_object($result1);
  $project_name = $projdata->pname;

  # Fetching Sub-Project Name According to Project and Sub-Project ID

  $result2 = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE pid='$prjid' AND id='$subprjid' AND status='1'");
  $subprojdata = mysqli_fetch_object($result2);
  $sub_prj_name = $subprojdata->spname;

  # Duplicate Record Checking

  /*$duplicatesql =  "SELECT * FROM `prj_optr_rate` WHERE `projectid`='$prjid' AND `subprojectid`='$subprjid'";

  $duplicatedata = mysqli_query($con, $duplicatesql);

  $numRows = mysqli_num_rows($duplicatedata);

  if($numRows >=1){

    $response = 2;

  }

  else{*/

    for($i=0; $i<$totoptrid; $i++)
    {
      $eachoptrid =  $optrid_array[$i];

      # Duplicate Record Checking if Operator is Already available or not. If availabl then that Operator ID will skip and others wil be insert.

      $ifduplicate = mysqli_query($con, "SELECT * FROM `prj_optr_rate` WHERE `operatorid`='$eachoptrid' AND `status`='1'");

      $num_rows = mysqli_num_rows($ifduplicate);

      if($num_rows >=1){
        $response = 2;
      }

      else{

        # Fetching Operators Project Data

        $getOptrData = mysqli_query($con, "SELECT * FROM `prj_optr_prjdetails` WHERE `optrid`='$eachoptrid'");

        $fetchAllData = mysqli_fetch_object($getOptrData);

        $stateid = $fetchAllData->stateid;

        $distid = $fetchAllData->distid;

        $blockid = $fetchAllData->blockid;

        $gpid = $fetchAllData->gpid;

        $villageid = $fetchAllData->villageid;

        $habitatid = $fetchAllData->habitatid;

        $prjoptrrateInsert = "INSERT INTO `prj_optr_rate`(`uniqueid`, `projectid`, `subprojectid`, `operatorid`, `optr_ratefor`, `otherterms`, `stateid`, `distid`, `blockid`, `gpid`, `villageid`, `habitatid`, `optrrate`, `aprvstatus`, `holdstatus`, `approvedby`, `approvaldate`, `updatestatus`, `updatedby`, `updateddate`, `status`)
                              VALUES('$uniqueid', '$prjid', '$subprjid', '$eachoptrid', 'all_optr', '$prjterm', '$stateid', '$distid', '$blockid', '$gpid', '$villageid', '$habitatid', '$prjrate', '0', '0', '$sesid', NOW(), '0', '0', '', '1')";

        $projrate_inserted = mysqli_query($con, $prjoptrrateInsert);
        $inserted_id = mysqli_insert_id($con);
      }
    }

    if($inserted_id > 0){
      $prjoptrrateInsertAprvl = "INSERT INTO `prj_optr_rate_approval_details`(porid, projid, sub_projid, approvaldate, approvalstatus, holdstatus, approvedby, remarks)
                                VALUES('$uniqueid', '$prjid', '$subprjid', NOW(), '0', '0', '$sesid', 'Raised')";

      $projrate_insertedAprvl = mysqli_query($con, $prjoptrrateInsertAprvl);
    }

    if($inserted_id && $projrate_insertedAprvl){

      $response = 1;

      //=========Work Flow Notification for Operator=====================================================

      $created_on = date('Y-m-d H:i:s');

      //$rowid = $inserted_id;

      $codedkey = base64_encode('all_optr');

      $page_url = "finance/view_optr_ratedetails.php?rid=$uniqueid&pid=$prjid&spid=$subprjid&key=$codedkey";

      $type_name = "Operator Rate Approval";

      $noticemsg = "Project : ".$project_name." and Sub-project : ".$sub_prj_name." having Operator rate : ".$prjrate.", is pending for first approval";

      $apprv_id = "89";

      saveNotice($con, $uniqueid, $type_name, $uniqueid, $page_url, $prjrate, $noticemsg, $apprv_id, $sesid, $created_on);      

      //======================Work Flow Notification=======================================================

    }

    else{

      $response = 0;

    }

  //}

  echo $response;

}?>

<?php

#Fetch All Operators names according to Project and Sub-project name

if(isset($_POST['projectid']) && $_POST['projectid']!='' && isset($_POST['subprojectid']) && $_POST['subprojectid']!='')
{

  $projectid = $_POST['projectid'];

  $subprojectid = $_POST['subprojectid'];

  $optrsql = "SELECT pom.operatorname AS optrname, pod.optrid AS optrid

          FROM prj_optr_master pom, prj_optr_prjdetails pod

          WHERE pod.optrid=pom.operatorid AND pom.status='1' AND pom.approvalstatus='2'

          AND pod.prjid='$projectid' AND pod.subprjid='$subprojectid' 

          ORDER BY pom.operatorname";

  $fetchoptr = mysqli_query($con, $optrsql);

  $numrows = mysqli_num_rows($fetchoptr);

  if($numrows > 0){

    echo "<option value=''>--Select--</option>";

    while($optrdata = mysqli_fetch_object($fetchoptr)){

      echo "<option value='$optrdata->optrid'> $optrdata->optrname </option>";

    }

  }else{

    echo "<option value=''> Not Available </option>";

  }

}

?>

<?php

# Fetching total number of operator according to Project and Sub-project id

if(isset($_POST['pj_id']) && $_POST['pj_id']!='' && isset($_POST['sp_id']) && $_POST['sp_id']!=''){

  $proj_id = $_POST['pj_id'];

  $sbproj_id = $_POST['sp_id'];


  //$sqlquery =  "SELECT optrid FROM `prj_optr_prjdetails` WHERE `prjid`='$proj_id' AND `subprjid`='$sbproj_id'";

  $sqlquery =  "SELECT pod.optrid, pom.operatorname

              FROM prj_optr_prjdetails pod, prj_optr_master pom

              WHERE pod.optrid=pom.operatorid AND pom.status='1' AND pom.approvalstatus='2' AND 

              pod.prjid='$proj_id' AND pod.subprjid='$sbproj_id'";

  $getdata = mysqli_query($con, $sqlquery);

  $tot_rows = mysqli_num_rows($getdata);


  if($tot_rows > 0){

    $data = array(); 

    while($optrsdata = mysqli_fetch_object($getdata)){

      $operator_id = $optrsdata->optrid;

      $data[] = $operator_id; 

    }

    $response = json_encode($data);

  }

  else{

    $response = 0;

  }

  echo $response;

}

?>



<?php

# Fetching operator rate details according to Project and Sub-project id when page load

if(isset($_GET['alldata']) && $_GET['alldata']!='')

{

  $sqlquery =  "SELECT * FROM `prj_optr_rate` ORDER BY id";

  $getdatas = mysqli_query($con, $sqlquery);

  $totrows = mysqli_num_rows($getdatas);

  if($totrows>0)

  {

    $j=1;

    while($fetchedata = mysqli_fetch_object($getdatas))

    {

      $prjid = $fetchedata->projectid;

      $subprjid = $fetchedata->subprojectid;

      $operatorid = $fetchedata->operatorid;

      $aprvstatus = $fetchedata->aprvstatus;

      $holdstatus = $fetchedata->holdstatus;

      $ratetype = $fetchedata->optr_ratefor;

    ?>

      <tr>

        <td><?php echo $j;?></td>

        <td><?php echo $objOptrPayment->getProjectName($prjid);?></td>

        <td><?php echo $objOptrPayment->getSubProjectName($subprjid,$prjid);?></td>

        <td>

          <?php

          $optrname = $objOptrPayment->fetchOperatorNameById($operatorid);

          echo "<span class='text-primary'> $optrname </span>";

          ?>

        </td>

        <td><?php echo $fetchedata->optrrate;?></td>

        <td></td>

        <td>

          <?php

          if($aprvstatus==0 && $holdstatus==0){

            echo "<span style='color:#00a6ff; font-weight:bold'> Raised </span>";

          }

          if($aprvstatus==1 && $holdstatus==0){

            echo "<span style='color:#20e1dc; font-weight:bold'> Passed </span>";

          }

          if($aprvstatus==2 && $holdstatus==0){

            echo "<span style='color:#20e120; font-weight:bold'> Approved </span>";

          }

          if($aprvstatus==3 && $holdstatus==1){

            echo "<span style='color:#FF0000; font-weight:bold'> Recheck </span>";

          }?>

        </td>

        <td>

          <?php

          if($ratetype=='all_optr'){

              $Key = base64_encode("all_optr");

          }

          if($ratetype=='sngl_optr'){

              $Key = base64_encode("sngl_optr");

          }?>

          <a href="view_optr_ratedetails.php?opid=<?php echo base64_encode($operatorid);?>&key=<?=$Key;?>" class="btn btn-xs btn-default"> View </a>

        </td>

      </tr>

      <?php

      $j++;

    }

  }

}

?>



<?php

# Fetching operator rate details according to Project and Sub-project id

if(isset($_POST['rate_type']) && $_POST['rate_type']!='' && isset($_POST['chk_sts']) && $_POST['chk_sts']!='')

{

  $ratetype = $_POST['rate_type'];

  $chk_sts = $_POST['chk_sts'];



  if($ratetype=='all_optr'){

    if($chk_sts=='all'){

      $sqlqry =  "SELECT * FROM `prj_optr_rate` WHERE `optr_ratefor`='all_optr'";

    }

    else{

      $sqlqry =  "SELECT * FROM `prj_optr_rate` WHERE `optr_ratefor`='all_optr' AND `aprvstatus`='$chk_sts'";

    }

  }



  if($ratetype=='sngl_optr'){

    if($chk_sts=='all'){

      $sqlqry =  "SELECT * FROM `prj_optr_rate` WHERE `optr_ratefor`='sngl_optr'";

    }

    else{

      $sqlqry =  "SELECT * FROM `prj_optr_rate` WHERE `optr_ratefor`='sngl_optr' AND `aprvstatus`='$chk_sts'";

    }

  }

    

  //echo $sqlqry;

  $getdatas = mysqli_query($con, $sqlqry);

  $tot_rows = mysqli_num_rows($getdatas);

  if($tot_rows>0)

  {

    $j=1;

    while($fetchedata = mysqli_fetch_object($getdatas))

    {

      $prjid = $fetchedata->projectid;

      $subprjid = $fetchedata->subprojectid;

      $operatorid = $fetchedata->operatorid;

      $aprvstatus = $fetchedata->aprvstatus;

    ?>

      <tr>

        <td><?php echo $j;?></td>

        <td><?php echo $objOptrPayment->getProjectName($prjid);?></td>

        <td><?php echo $objOptrPayment->getSubProjectName($subprjid,$prjid);?></td>

        <td>

			<?php

			if($ratetype=='sngl_optr'){

				$optrname = $objOptrPayment->fetchOperatorNameById($operatorid);

				echo "<span class='text-primary'> $optrname </span>";

			}?>

        </td>

        <td><?php echo $fetchedata->optrrate;?></td>

        <td></td>

        <td>

          <?php

          if($aprvstatus==0){

            echo "<span style='color:#00a6ff;font-weight:bold'> Pending </span>";

          }

          if($aprvstatus==1){

            echo "<span style='color:#0000FF;font-weight:bold'> Passed </span>";

          }

          if($aprvstatus==2){

            echo "<span style='color:#00FF00;font-weight:bold'> Approved </span>";

          }

          if($aprvstatus==3){

            echo "<span style='color:#FF0000;font-weight:bold'> Recheck </span>";

          }?>

        </td>

        <td>

          <?php

          if($ratetype=='all_optr'){

            $Key = base64_encode("all");

          }

          if($ratetype=='sngl_optr'){

            $Key = base64_encode("single");

          }?>

          <a href="view_optr_ratedetails.php?opid=<?php echo base64_encode($operatorid);?>&key=<?=$Key;?>" class="btn btn-xs btn-default"> View </a>

        </td>

      </tr>

      <?php

      $j++;

    }

  }

}?>



<?php

# Calculating Operator Status Count for both Single and All Operators

if(isset($_POST['status_count']) && $_POST['status_count']!=''){



  $optrtype = $_POST['status_count'];

  // Here the $optrtype type either "All" or "Sngl"



  if($optrtype=='all_optr'){

      # Calculate Total Pending Records

      $sql1 = "SELECT count(aprvstatus) AS totpending FROM `prj_optr_rate` WHERE `optr_ratefor`='all_optr' AND `aprvstatus`='0'";

      $result1 = mysqli_query($con, $sql1);

      $arrpendingdata = mysqli_fetch_object($result1);

      $pending = $arrpendingdata->totpending;

      if($pending==0){

        $pending = 0;

      }else{

        $pending = $pending;

      }


      # Calculate Total Passed Records

      $sql2 = "SELECT count(aprvstatus) AS totpassed FROM `prj_optr_rate` WHERE `optr_ratefor`='all_optr' AND `aprvstatus`='1'";

      $result2 = mysqli_query($con, $sql2);

      $arrpasseddata = mysqli_fetch_object($result2);

      $passed = $arrpasseddata->totpassed;

      if($passed==0){

        $passed = 0;

      }else{

        $passed = $passed;

      }

      # Calculate Total Approved Records

      $sql3 = "SELECT count(aprvstatus) AS totapproved FROM `prj_optr_rate` WHERE `optr_ratefor`='all_optr' AND `aprvstatus`='2'";

      $result3 = mysqli_query($con, $sql3);

      $arrapprvdata = mysqli_fetch_object($result3);

      $apprvd = $arrapprvdata->totapproved;

      if($apprvd==0){

        $apprvd = 0;

      }else{

        $apprvd = $apprvd;

      }

      # Calculate Total Recheck Records

      $sql4 = "SELECT count(aprvstatus) AS totrecheck FROM `prj_optr_rate` WHERE `optr_ratefor`='all_optr' AND `aprvstatus`='3'";

      $result4 = mysqli_query($con, $sql4);

      $arrrecheckdata = mysqli_fetch_object($result4);

      $rechecked = $arrrecheckdata->totrecheck;

      if($rechecked==0){

        $rechecked = 0;

      }else{

        $rechecked = $rechecked;

      }

      echo $pending."#".$passed."#".$apprvd."#".$rechecked;

  }

    if($optrtype=='sngl_optr'){

        # Calculate Total Pending Records

        $sql1 = "SELECT count(aprvstatus) AS totpending FROM `prj_optr_rate` WHERE `optr_ratefor`='sngl_optr' AND `aprvstatus`='0'";

        $result1 = mysqli_query($con, $sql1);

        $arrpendingdata = mysqli_fetch_object($result1);

        $pending = $arrpendingdata->totpending;

        if($pending==0){

          $pending = 0;

        }else{

          $pending = $pending;

        }


        # Calculate Total Passed Records

        $sql2 = "SELECT count(aprvstatus) AS totpassed FROM `prj_optr_rate` WHERE `optr_ratefor`='sngl_optr' AND `aprvstatus`='1'";

        $result2 = mysqli_query($con, $sql2);

        $arrpasseddata = mysqli_fetch_object($result2);

        $passed = $arrpasseddata->totpassed;

        if($passed==0){

          $passed = 0;

        }else{

          $passed = $passed;

        }


        # Calculate Total Approved Records

        $sql3 = "SELECT count(aprvstatus) AS totapproved FROM `prj_optr_rate` WHERE `optr_ratefor`='sngl_optr' AND `aprvstatus`='2'";

        $result3 = mysqli_query($con, $sql3);

        $arrapprvdata = mysqli_fetch_object($result3);

        $apprvd = $arrapprvdata->totapproved;

        if($apprvd==0){

          $apprvd = 0;

        }else{

          $apprvd = $apprvd;

        }

        # Calculate Total Recheck Records

        $sql4 = "SELECT count(aprvstatus) AS totrecheck FROM `prj_optr_rate` WHERE `optr_ratefor`='sngl_optr' AND `aprvstatus`='3'";

        $result4 = mysqli_query($con, $sql4);

        $arrrecheckdata = mysqli_fetch_object($result4);

        $rechecked = $arrrecheckdata->totrecheck;

        if($rechecked==0){

          $rechecked = 0;

        }else{

          $rechecked = $rechecked;

        }
        echo $pending."#".$passed."#".$apprvd."#".$rechecked;
    }
}
?>

<?php

# Calculating Total number of UNIT and Unit Handover According to Project and Sub-project name

if(isset($_POST['post_data']) && $_POST['post_data']!='' && isset($_POST['habitatdetails']) && $_POST['habitatdetails']!=''){

  $getStr = $_POST['post_data'];

  $habitatdtls = $_POST['habitatdetails'];


  $dataArray = explode('&', $getStr);
  $getData = explode('=', $dataArray[0]);
  $projectname = $getData[1];


  $getData = explode('=', $dataArray[1]);
  $subproject = $getData[1];

  $getData = explode('=', $dataArray[2]);

  $state = $getData[1];


  $getData = explode('=', $dataArray[3]);

  $district = $getData[1];


  $getData = explode('=', $dataArray[4]);

  $block = $getData[1];


  $getData = explode('=', $dataArray[5]);

  $panchayat = $getData[1];


  $getData = explode('=', $dataArray[6]);

  $village = $getData[1];


  /*$getData = explode('=', $dataArray[7]);

  $habitat = $getData[1];*/


  $habitatarr = explode('#', $habitatdtls);

  $habitatid = $habitatarr[0];
  $habitatname = $habitatarr[1];


  /* $sql1 = "SELECT SUM(poa.qty) AS TOTALQUANTITY FROM prj_order po, prj_order_details pod, prj_order_add poa

          WHERE 

          po.unique_id = pod.unique_id AND 

          po.unique_id = poa.unique_id AND 

          po.project_name = '$projectname' AND pod.sp_name = '$subproject' AND 

          pod.sid = '$state' AND poa.did = '$district' AND poa.bid = '$block' AND 

          poa.gid = '$panchayat' AND poa.vid = '$village' AND poa.id='$habitat'"; */



  /*$sql1 = "SELECT SUM(poa.qty) AS TOTALQUANTITY

          FROM prj_order po, prj_order_details pod, prj_order_add poa

          WHERE

          po.unique_id = pod.unique_id AND 

          po.unique_id = poa.unique_id AND 

          po.status=pod.status=1 AND po.status=poa.status=1 AND po.project_name='$projectname' AND pod.sp_name='$subproject'";

  $result1 = mysqli_query($con, $sql1);

  $tot_rows = mysqli_num_rows($result1);

  if($tot_rows > 0){

    $fetchqnty = mysqli_fetch_object($result1);

    $totalunit = $fetchqnty->TOTALQUANTITY;

  }

  else{

    $sqlqry = mysqli_query($con, "SELECT SUM(qty) AS TOTALQUANTITY FROM `main_prj_add` WHERE `project_id`='$projectname' AND `subprj_id`='$subproject'");

    $numrows = mysqli_num_rows($sqlqry);

    if($numrows > 0){

      $fetchqnty = mysqli_fetch_object($sqlqry);

      $totalunit = $fetchqnty->TOTALQUANTITY;

    }

  }

  

  if($totalunit > 0){

    $totalunit = $totalunit;

  }else{

    $totalunit = 0;

  }



  $sql2 = "SELECT SUM(accept) AS HANDOVERUNIT FROM `main_accept` WHERE `p_id` = '$projectname' AND `s_id` = '$subproject' AND `status`='1'";

  $result2 = mysqli_query($con, $sql2);

  $fetchhandoverqnty = mysqli_fetch_object($result2);

  $totalhandoverunit = $fetchhandoverqnty->HANDOVERUNIT;



  if($totalhandoverunit > 0){

    $totalhandoverunit = $totalhandoverunit;

  }else{

    $totalhandoverunit = 0;

  }*/


  $sql2 = "SELECT raised, accept FROM `main_accept` WHERE `p_id`='$projectname' AND `s_id`='$subproject' AND `status`='1' AND `habitat` LIKE '%$habitatname%'";

  $result2 = mysqli_query($con, $sql2);

  $numrows = mysqli_num_rows($result2);

  if($numrows > 0){

    $fetchhandoverqnty = mysqli_fetch_object($result2);

    $totalunit = $fetchhandoverqnty->raised;

    $totalhandoverunit = $fetchhandoverqnty->accept;


    if($totalunit==0){$totalunit = 0;}

    else{$totalunit=$totalunit;}


    if($totalhandoverunit==0){$totalhandoverunit = 0;}

    else{$totalhandoverunit=$totalhandoverunit;}

  }
  
  /*else if{
    $sqlqry3 = "SELECT qty FROM `prj_order_add` WHERE `id`='$habitatid' AND `status`='1'";
    $result21 = mysqli_query($con, $sqlqry3);
    $num_rows = mysqli_num_rows($result21);

    if($num_rows=="" || $num_rows==0){
      $totalunit = 0;
    }
    else{
      $totqnty = mysqli_fetch_object($result21);
      $totalunit = $totqnty->qty;
    }
  }*/

  else{
    $totalunit = 0;
    $totalhandoverunit = 0;
  }

  echo $totalunit."#".$totalhandoverunit;
}?>


<?php

# Code for fetching Operators Payment Details after Payment (Reporting Page)

if(isset($_POST['project_id']) && isset($_POST['subproj_id']))

{

  $projID = $_POST['project_id'];

  $subProjID = $_POST['subproj_id'];



  if($projID=="All" && $subProjID=="All"){

    $sqlquery = "SELECT * FROM `prj_optr_master` WHERE `status`='1' AND `approvalstatus`='2' ORDER BY operatorname";

  }

  else{

    $sqlquery = "SELECT pom.*, pop.* FROM `prj_optr_master` pom, `prj_optr_prjdetails` pop 

                WHERE pom.`status`='1' AND pom.`approvalstatus`='2' AND pom.operatorid=pop.optrid AND pop.prjid='$projID' AND pop.subprjid='$subProjID' ORDER BY pom.operatorname";

    //AND `projectid`='$projID' AND `subprojectid`='$subProjID'

  }

  //echo $sqlquery;

  $fetchdatas = mysqli_query($con, $sqlquery);

  $totrows = mysqli_num_rows($fetchdatas);

  if($totrows > 0)

  {

    $i=1;

    while($result = mysqli_fetch_object($fetchdatas))

    { $rowid = $result->id;

      $optrid = $result->operatorid;

      $optrID = base64_encode($optrid);



      $fetchList = mysqli_query($con,"SELECT `prjid`, `subprjid`, `stateid`, `distid`, `blockid`, `gpid`, `villageid`, `fromdate`, `todate` FROM `prj_optr_prjdetails` WHERE `optrid`='$optrid'");

      $arrData = mysqli_fetch_object($fetchList);



      $prjid = $arrData->prjid;

      $subprjid = $arrData->subprjid;



      $stateid = $arrData->stateid;

      $distid = $arrData->distid;

      $blockid = $arrData->blockid;

      $gpid = $arrData->gpid;

      $villageid = $arrData->villageid;



      $fromDate = $arrData->fromdate;

      $toDate = $arrData->todate;

    ?>

      <tr>

        <td> <?php echo $i; ?> </td>

        <td class="text-primary"> <?=$result->operatorname;?> </td>

        <td> <?php echo $result->operatorcontact;?> </td>

        <td> <?php echo $districtname = $objOptrPayment->getDistrictName($distid, $stateid);?> </td>

        <td> <?php echo $blockname = $objOptrPayment->getBlockName($blockid, $stateid, $distid);?> </td>

        <td> <?php echo $panchayatname = $objOptrPayment->getPanchayatName($gpid, $stateid, $distid, $blockid);?> </td>

        <td> <?php echo $villagename = $objOptrPayment->getVillageName($villageid, $stateid, $distid, $blockid, $gpid);?> </td>

        <td> 

          <?php

          $sqlrate = mysqli_query($con,"SELECT `optrrate` FROM `prj_optr_rate` WHERE `operatorid`='$optrid' AND `projectid`='$prjid' AND `subprojectid`='$subprjid'");

          $numrows = mysqli_num_rows($sqlrate);

          if($numrows > 0){

            $getData = mysqli_fetch_object($sqlrate);

            $optcost = $getData->optrrate;

            if($optcost==""){$optcost = 0;}

            else{$optcost = $optcost;}

            echo $optcost;

          }

          else{echo "<span class='text-danger'> Not Assigned </span>";}

          ?>

        </td>



        <td>

          <?php

          $ts1 = strtotime($fromDate);

          $ts2 = strtotime($toDate);



          $year1 = date('Y', $ts1);

          $year2 = date('Y', $ts2);



          $month1 = date('m', $ts1);

          $month2 = date('m', $ts2);



          echo $noofmonths = (($year2 - $year1) * 12) + ($month2 - $month1);

          ?>

        </td>



        <td> <?php echo $totpaidmonth = $objOptrPayment->optrTotalPaidMonth($optrid,$optcost);?> </td>



        <td> <?php echo $totpendmonth = $objOptrPayment->optrTotalPendingMonth($optrid,$noofmonths,$optcost);?> </td>



        <!-- <td> 0 </td> -->



        <td>

          <?php

          $paidAmnt = $objOptrPayment->optrTotalPaidAmnt($optrid);

          echo round($paidAmnt, 2);

          ?> 

        </td>



        <td> <a class='text-success' href="optrdetails.php?opid=<?=$optrID;?>"> Details </a> </td>

      </tr>

    <?php

    $i++;

    }

  }

}

?>



