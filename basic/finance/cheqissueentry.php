<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include_once('../workflownotif.php');  // Workflow Notification ?>
<!--  ORIGINAL JOURNAL ENTRY FILE -->

<?php 
if(isset($_POST['rqstsbmt'])) // Add query
{
  $createdby =$_SESSION['ERP_SESS_ID'];
  $current_date = date("Y-m-d H:i:s");
  $chqnumber =mysqli_real_escape_string($con , $_POST['chqnumber']);      
  $reqnumber =mysqli_real_escape_string($con , $_POST['reqnumber']);
  $isuebnk =mysqli_real_escape_string($con , $_POST['isuebnk']);
  $bnkacountno =mysqli_real_escape_string($con , $_POST['bnkacountno']);
  $amnt =mysqli_real_escape_string($con , $_POST['amnt']);
  $issudate =mysqli_real_escape_string($con , $_POST['issudt']);
  $dprtmnt =mysqli_real_escape_string($con , $_POST['dprtmnt']);
  $chqtyp =mysqli_real_escape_string($con , $_POST['chqtyp']);
  $validfromdte =mysqli_real_escape_string($con , $_POST['validfromdte']);
  $validuptodat =mysqli_real_escape_string($con , $_POST['validuptodat']);
  $orgid =mysqli_real_escape_string($con , $_POST['orgid']);
  $chqrqamnt =mysqli_real_escape_string($con , $_POST['chqrqamnt']);
  $prvchqisuamnt =mysqli_real_escape_string($con , $_POST['prvchqisuamnt']);
  $purpose =mysqli_real_escape_string($con , $_POST['purpose']);
  $otherspurpose =mysqli_real_escape_string($con , $_POST['otherspurpose']);
  $prpstype =mysqli_real_escape_string($con , $_POST['prpstype']);
  $partyrlnm =mysqli_real_escape_string($con , $_POST['partyrlnm']);
  $partyother =mysqli_real_escape_string($con , $_POST['partyother']);
  $create_date = date("Y-m-d");

  //$datamove=mysqli_query($con,"INSERT INTO chqissueentry(organisation,chqrqamnt,prvchqisuamnt,chqno,reqno,issuebank,bnkacountno,amount,issuedate,chqtyp,validfrom,validupto,dprtmnt,prps_typ,prps_rl_nm,prps_other_nm,party_rl_nm,party_other_nm,created_by,created_on,status,entrydate) VALUES ('$orgid','$chqrqamnt','$prvchqisuamnt','$chqnumber','$reqnumber','$isuebnk','$bnkacountno','$amnt','$issudate','$chqtyp','$validfromdte','$validuptodat','$dprtmnt','$prpstype','$purpose','$otherspurpose','$partyrlnm','$partyother','$createdby','$current_date','1','$current_date')");
  $datamove=mysqli_query($con,"INSERT INTO `chqissueentry`(`chqno`, `reqno`, `issuebank`, `bnkacountno`, `chqrqamnt`, `prvchqisuamnt`, `amount`, `issuedate`, `chqtyp`, `organisation`, `validfrom`, `validupto`, `dprtmnt`, `prps_typ`, `prps_rl_nm`, `prps_other_nm`, `party_rl_nm`, `party_other_nm`, `created_by`, `created_on`, `status`, `entrydate`) VALUES ('$chqnumber', '$reqnumber', '$isuebnk', '$bnkacountno', '$chqrqamnt', '$prvchqisuamnt', '$amnt', '$issudate', '$chqtyp', '$orgid', '$validfromdte', '$validuptodat', '$dprtmnt', '$prpstype', '$purpose', '$otherspurpose', '$partyrlnm', '$partyother', '$createdby', '$current_date', '1', '$current_date')");
  $last_id = mysqli_insert_id($con);
  if($datamove){
    $getaccno = mysqli_query($con, "SELECT `accnum` FROM `fin_bank` WHERE `id`='$bnkacountno'");
    $ftchaccno = mysqli_fetch_object($getaccno);
    $acc_no=$ftchaccno->accnum;

    $getisubnk = mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$isuebnk'");
    $ftchisubnk = mysqli_fetch_object($getisubnk);
    $issue_bnk=$ftchisubnk->bankname;
    
    $getchkno = mysqli_query($con, "SELECT `no_ofchq` FROM `chq_bkno_list` WHERE `id`='$chqnumber'");
    $ftchchkno = mysqli_fetch_object($getchkno);
    $chkno=$ftchchkno->no_ofchq;

    $notmsg = "Cheque no. ". $chkno. " having bank account no.". $acc_no. "(". $issue_bnk .") of Rs.". $amnt ." Awaiting for approval";
    sendWfnotification($con,$notmsg,$last_id,"Cheque Request Entry",$chkno,$amnt,"43","finance/cheqissuelist.php",$createdby);
    $upchqno = mysqli_query($con, "UPDATE `chq_bkno_list` SET `status`='4',`create_date`='$create_date' WHERE `id`='$chqnumber'");
    /*****************for image***************/
    $totl = count($_FILES['attach_img']['name']);
    for($x = 0; $x < $totl;  $x++)
    {
      // $fname8 = pathinfo($_FILES['attach_img']['name'][$x], PATHINFO_FILENAME);
      // $exn8 = pathinfo($_FILES['attach_img']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename   jpg
      // if($_FILES['attach_img']['name'][$x]=='') // Returns Filename without extention  a)
      // { 
      //   $docs8 =  '';
      // }
      // else
      // {
      //   $docs8 = $fname8.'-'.time().'.'.$exn8;
      // }
      // move_uploaded_file($_FILES["attach_img"]["tmp_name"][$x], 'images/cheque_enty_attachmt/'.$docs8);
      
      $shortnm=$_FILES['attach_img']['name'][$x];
        if($shortnm!=''){
          $tmpFilePath = $_FILES['attach_img']['tmp_name'][$x];
          $shortname = date('dmYHis').'-'.$_FILES['attach_img']['name'][$x];
          $filePath = "images/cheque_enty_attachmt/".date('dmYHis').'-'.$_FILES['attach_img']['name'][$x];
          move_uploaded_file($tmpFilePath, $filePath);
        }else{
          $shortname='';
        }


      $imgqry=mysqli_query($con,"INSERT INTO `chq_entry_imgdtls`(`chqenty_id`, `attach_img`, `status`, `creation_on`) VALUES ('$last_id','$shortname','1','$current_date')");
    }
    /*****************for image***************/ 
  }
  
  if($upchqno && $imgqry){
    $msg="Successfully Inserted"; 
  }else{
    $msg="Failed to Insert";
  }
}
if(isset($_POST['updatesbmt'])) // update query
{
  // echo "<pre>";
  // print_r($_POST);
  // die();
  $id = $_GET['id'];
  $hidnchqno =mysqli_real_escape_string($con , $_POST['hidnchqno']); 
  $chqnumber =mysqli_real_escape_string($con , $_POST['chqnumber']);      
  $reqnumber =mysqli_real_escape_string($con , $_POST['reqnumber']);
  $isuebnk =mysqli_real_escape_string($con , $_POST['isuebnk']);
  $bnkacountno =mysqli_real_escape_string($con , $_POST['bnkacountno']);
  $amnt =mysqli_real_escape_string($con , $_POST['amnt']);
  $issudate =mysqli_real_escape_string($con , $_POST['issudt']);
  $dprtmnt =mysqli_real_escape_string($con , $_POST['dprtmnt']);
  $chqtyp =mysqli_real_escape_string($con , $_POST['chqtyp']);
  $validfromdte =mysqli_real_escape_string($con , $_POST['validfromdte']);
  $validuptodat =mysqli_real_escape_string($con , $_POST['validuptodat']);
  $orgid =mysqli_real_escape_string($con , $_POST['orgid']);
  $chqrqamnt =mysqli_real_escape_string($con , $_POST['chqrqamnt']);
  $prvchqisuamnt =mysqli_real_escape_string($con , $_POST['prvchqisuamnt']);
  $purpose =mysqli_real_escape_string($con , $_POST['purpose']);
  $otherspurpose =mysqli_real_escape_string($con , $_POST['otherspurpose']);
  $prpstype =mysqli_real_escape_string($con , $_POST['prpstype']);
  $partyrlnm =mysqli_real_escape_string($con , $_POST['partyrlnm']);
  $partyother =mysqli_real_escape_string($con , $_POST['partyother']);//ref generatn
  $create_date = date("Y-m-d");
  $datamove=mysqli_query($con,"UPDATE chqissueentry SET approvestatus='0', chqno='$chqnumber',reqno='$reqnumber',issuebank='$isuebnk',bnkacountno='$bnkacountno',chqrqamnt='$chqrqamnt',prvchqisuamnt='$prvchqisuamnt',organisation='$orgid',amount='$amnt',issuedate='$issudate',chqtyp='$chqtyp',validfrom='$validfromdte',validupto='$validuptodat',dprtmnt='$dprtmnt',prps_typ='$prpstype',prps_rl_nm='$purpose',prps_other_nm='$otherspurpose',party_rl_nm='$partyrlnm',party_other_nm='$partyother',recvdstatus='0',rcvdby='0' WHERE `id`='$id'");
  if($datamove){
    $upchqno = mysqli_query($con, "UPDATE `chq_bkno_list` SET `status`='1',`create_date`='$create_date' WHERE `id`='$hidnchqno'"); 

    $upchqno1 = mysqli_query($con, "UPDATE `chq_bkno_list` SET `status`='4',`create_date`='$create_date' WHERE `id`='$chqnumber'"); 
    if ($fetchrchk->approvestatus=="5") {
      $getaccno = mysqli_query($con, "SELECT `accnum` FROM `fin_bank` WHERE `id`='$bnkacountno'");
      $ftchaccno = mysqli_fetch_object($getaccno);
      $acc_no=$ftchaccno->accnum;

      $getisubnk = mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$isuebnk'");
      $ftchisubnk = mysqli_fetch_object($getisubnk);
      $issue_bnk=$ftchisubnk->bankname;
    
      $getchkno = mysqli_query($con, "SELECT `no_ofchq` FROM `chq_bkno_list` WHERE `id`='$chqnumber'");
      $ftchchkno = mysqli_fetch_object($getchkno);
      $chkno=$ftchchkno->no_ofchq;

      $notmsg = "Cheque no. ". $chkno. " having bank account no.". $acc_no. "(". $issue_bnk .") of Rs.". $amnt ." Awaiting for approval";
      sendWfnotification($con,$notmsg,$id,"Cheque Request Entry",$chkno,$amnt,"43","finance/cheqissuelist.php",$createdby);
    }
    /*****************for image***************/
    //$delet_qury = mysqli_query($con, "DELETE FROM `chq_entry_imgdtls` WHERE `chqenty_id`='$id'");



    // $totl = count($_FILES['attach_img']['name']);
    // for($x = 0; $x < $totl;  $x++)
    // {
    //   // $fname8 = pathinfo($_FILES['attach_img']['name'][$x], PATHINFO_FILENAME);
    //   // $exn8 = pathinfo($_FILES['attach_img']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename   jpg
    //   // if($_FILES['attach_img']['name'][$x]=='') // Returns Filename without extention  a)
    //   // { 
    //   //   $docs8 =  '';
    //   // }
    //   // else
    //   // {
    //   //   $docs8 = $fname8.'-'.time().'.'.$exn8;
    //   // }
    //   // move_uploaded_file($_FILES["attach_img"]["tmp_name"][$x], 'images/cheque_enty_attachmt/'.$docs8); 

    //   $imgqry=mysqli_query($con,"INSERT INTO `chq_entry_imgdtls`(`chqenty_id`, `attach_img`, `status`, `creation_on`) VALUES ('$id','$docs8','1','$create_date')");
    // }

    ///////////////////////////////////////////////////////////
    
    // $totlold  = count($_POST['attach_img']);
    // if($totlold){
    //   for($x = 0; $x < $totlold;  $x++)
    //   {
    //     $attach_imgold=  mysqli_real_escape_string($con, $_POST['attach_imgold'][$x]);
    //     $imgqry=mysqli_query($con,"INSERT INTO `chq_entry_imgdtls`(`chqenty_id`, `attach_img`, `status`, `creation_on`) VALUES ('$id','$attach_imgold','1','$create_date')");
    //     $imgqry=mysqli_query($con,"UPDATE `chq_entry_imgdtls` SET `attach_img`='[value-3]',`status`=[value-4],`creation_on`=[value-5] WHERE `chqenty_id`='$id'");
    //   }
    // }
    
    //////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////
    //if($delet_qury){
      $totl = count($_FILES['attach_img']['name']);
      for($x = 0; $x < $totl;  $x++)
      {
        // $shortnm=$_FILES['attach_img']['name'][$x];
        // if($shortnm=='')
        // {
        //   if(isset($_POST['attach_imgold'][$x])){
        //     $attach_imgold=  mysqli_real_escape_string($con, $_POST['attach_imgold'][$x]);
        //   }
        //   else{
        //     $attach_imgold='';
        //   }
        //   $imgqry=mysqli_query($con,"INSERT INTO `chq_entry_imgdtls`(`chqenty_id`, `attach_img`, `status`, `creation_on`) VALUES ('$id','$attach_imgold','1','$create_date')");
        // }
        // else{
        //   $tmpFilePath = $_FILES['attach_img']['tmp_name'][$x];
        //   $shortname = date('dmYHis').'-'.$_FILES['attach_img']['name'][$x];
        //   $filePath = "images/cheque_enty_attachmt/" . date('dmYHis').'-'.$_FILES['attach_img']['name'][$x];
        //   move_uploaded_file($tmpFilePath, $filePath);
        //   $imgqry=mysqli_query($con,"INSERT INTO `chq_entry_imgdtls`(`chqenty_id`, `attach_img`, `status`, `creation_on`) VALUES ('$id','$shortname','1','$create_date')");
        // }


        $shortnm=$_FILES['attach_img']['name'][$x];
        if($shortnm!='')
        {
          $tmpFilePath = $_FILES['attach_img']['tmp_name'][$x];
          $shortname = date('dmYHis').'-'.$_FILES['attach_img']['name'][$x];
          $filePath = "images/cheque_enty_attachmt/" . date('dmYHis').'-'.$_FILES['attach_img']['name'][$x];
          move_uploaded_file($tmpFilePath, $filePath);
        }
        else{
          $shortname ='';
          
        }

        $imgqry=mysqli_query($con,"INSERT INTO `chq_entry_imgdtls`(`chqenty_id`, `attach_img`, `status`, `creation_on`) VALUES ('$id','$shortname','1','$create_date')");

      }
    //   $msg="Data Successfully Updated"; 
    // }else{
    //   $msg="Failed to Update";
    // }


    ///////////////////////////////////////////////////////////////////////
    //$msg="Data Successfully Updated"; 
    /***************for image end ************/
  }
  // /else{
  //     $msg="Failed to Update";
  //   }
  if($upchqno1 && $imgqry){
      $msg="Data Successfully Updated"; 
    }else{
      $msg="Failed to Update";
    }
}
?>
<?php
// if (isset($_GET['del_id'])) {
//  $id = $_GET['id'];
//   $select="delete from chq_entry_imgdtls where id='".$_GET['del_id']."'";
// $query=mysqli_query($con, $select);
// header("Location:cheqissueentry.php?id=$id");
// }
?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Cheque Entry :" ;} ?> : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">    
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="images/favicon.png" />
      <!-- Calendar -->
      <script type="text/javascript" src="../calendar/datepicker.js"></script>
      <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
      <!-- //Calendar -->

      <!--Choosen typing select style-->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css"> 
      <!-- Used For Auto Typing Search -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <!-- // Used For Auto Typing Search-->
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
   
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!--//Clock-->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"/>
      <script>
      $(document).ready(function() { 
        startclock ();
      })
      </script>
      <script>
        $(function(){
          $('#datepicker1,#datepicker2,#datepicker3').datetimepicker({
            format:'YYYY-MM-DD',
          });
        });
      </script>
      <script type="text/javascript">
      $(document).ready(function(){
        $("#rqstsbmt,#updatesbmt").click(function()
        {
          // chqnumber reqnumber isuebnk amnt  issudt  dprtmnt  chqtyp validfromdte   validuptodat  recvdby   purpose    ***  otherspurpose partyother  partyrlnm
          var chqnumber = $("#chqnumber").val();
          var reqnumber = $("#reqnumber").val();
          var isuebnk = $("#isuebnk").val();
          var bnkacountno = $("#bnkacountno").val();
          var amnt = $("#amnt").val();
          var amnt = parseFloat(amnt); 

          var issudt = $("#issudt").val();
          var chqtyp = $("#chqtyp").val();

          var validfromdte = $("#validfromdte").val();
          var validuptodat = $("#validuptodat").val();
          var chqrqamnt = $("#chqrqamnt").val();
          var chqrqamnt = parseFloat(chqrqamnt);

          var prvchqisuamnt=$("#prvchqisuamnt").val();
          var prvchqisuamnt = parseFloat(prvchqisuamnt);

          //var rqrdamnt= chqrqamnt-prvchqisuamnt;
          var rqrdamnt= Math.round(chqrqamnt-prvchqisuamnt);
          // Checking for Blank Fields.
          if( chqnumber ==''){
            $('#chqnumber').css("border","2px solid red");
            alert("Enter Cheque Number");
            $('#chqnumber').focus();
            return false;
          }else if(reqnumber=='' ){
            $('#chqnumber').css("border","1px solid #D3D3D3");
            $('#reqnumber').css("border","2px solid #ec1313");
            alert("Select Request Number");
            $('#reqnumber').focus();
            return false;
          }else if(isuebnk=='' ){
            $('#chqnumber,#reqnumber').css("border","1px solid #D3D3D3");
            $('#isuebnk').css("border","2px solid #ec1313");
            alert("Select Issuing Bank");
            $('#isuebnk').focus();
            return false;
          }else if(bnkacountno=='' ){
            $('#bnkacountno').css("border","1px solid #D3D3D3");
            $('#bnkacountno').css("border","2px solid #ec1313");
            alert("Select Bank A/C Number");
            $('#bnkacountno').focus();
            return false;
          }else if(amnt==''){
            $('#chqnumber,#reqnumber,#isuebnk').css("border","1px solid #D3D3D3");
            $('#amnt').css("border","2px solid #ec1313");
            alert("Enter Amount");
            $('#amnt').focus();
            return false;
          }else if(amnt>rqrdamnt){
            $('#chqnumber,#reqnumber,#isuebnk').css("border","1px solid #D3D3D3");
            $('#amnt,#chqrqamnt').css("border","2px solid #ec1313");
            alert("Enter Amount cannot be more than Cheque Request Amount , maximum amount can be entered = "+rqrdamnt);
            $('#amnt,#chqrqamnt').focus();
            return false;
          }else if(issudt=='' ){
            $('#chqnumber,#reqnumber,#isuebnk,#amnt,#chqrqamnt').css("border","1px solid #D3D3D3");
            $('#issudt').css("border","2px solid #ec1313");
            alert("Select Issue Date");
            $('#issudt').focus();
            return false;
          }else if(chqtyp=='' ){
            $('#chqnumber,#reqnumber,#isuebnk,#amnt,#chqrqamnt,#issudt,#dprtmnt').css("border","1px solid #D3D3D3");
            $('#chqtyp').css("border","2px solid #ec1313");
            alert("Select Cheque Type");
            $('#chqtyp').focus();
            return false;
          }else if(chqtyp != 'Security Deposit' && validfromdte == '' ){
            $('#chqnumber,#reqnumber,#isuebnk,#amnt,#chqrqamnt,#issudt,#dprtmnt,#chqtyp').css("border","1px solid #D3D3D3");
            $('#validfromdte').css("border","2px solid #ec1313");
            alert("Select Valid From Date");
            $('#validfromdte').focus();
            return false;
          }else if(chqtyp != 'Security Deposit' && validuptodat == '' ){
            $('#chqnumber,#reqnumber,#isuebnk,#amnt,#chqrqamnt,#issudt,#dprtmnt,#chqtyp,#validfromdte').css("border","1px solid #D3D3D3");
            $('#validuptodat').css("border","2px solid #ec1313");
            alert("Select Valid Upto Date");
            $('#validuptodat').focus();
            return false;
          }else if(chqtyp != 'Security Deposit' && (validfromdte >= validuptodat || issudt >= validuptodat) ){
            $('#chqnumber,#reqnumber,#isuebnk,#amnt,#chqrqamnt,#issudt,#dprtmnt,#chqtyp,#validfromdte').css("border","1px solid #D3D3D3");
            $('#validuptodat,#validfromdte,#issudt').css("border","2px solid #ec1313");
            alert("Valid Upto Date must not be greater than or equal to Valid From Date or Issuing Date");
            $('#validuptodat,#validfromdte,#issudt').focus();
            return false;
          }else{
            return true;
          }
        })
      });
      </script>
      <script type="text/javascript">
        $(document).ready(function(){
          $("#rqstsbmt").click(function()
          {
           var attach_img=$("#attach_img").val();
            var isattach_imgempty =0;
            
            $(".attach_img").each(function (item) {  
            var attach_img=$(this).parent().parent().find('.attach_img').val();
            //var unit_bms = $(this).val();
            //alert(mat_name);
            if(attach_img==''){
              $("#tblmsg").html("! Please Choose Attachment File");
              $("#errortbl").show().delay(6000).fadeOut();
              $(this).parent().parent().find('.attach_img').focus();
              isattach_imgempty=Number(isattach_imgempty+1);
              return false;
            }
            
          });
          if(isattach_imgempty>0){
                return false;
          }else{
              return true;
            }
          })
        });
      </script>
      <script>
          $(function () {  
              $('#issudt,#validfromdte,#validuptodat').datetimepicker({format:'YYYY-MM-DD'});
          });
      </script>

      <script>
        // $(document).ready(function () {
        //   $('#isuebnk').selectize({
        //       sortField: 'text'
        //   });
        // });
      </script>
      <script type="text/Javascript"> 
        function checkDec(el){ 
         var ex = /^[0-9]+\.?[0-9]*$/; 
         if(ex.test(el.value)==false){ 
           el.value = el.value.substring(0,el.value.length - 1); 
          } 
        } 
      </script>
    </head>
    <body>
      <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">               
           <?php require_once('../header.php'); // include Header Portion ?>               
           <?php require_once('../menu.php'); // include Menu Portion ?> 
        </nav>
        <!-- EMPLOYEE DATA RETRIEVE FROM SESSION VARIABLE ---------------     ---------->
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
               <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Cheque Entry :"; } else { echo "Add Cheque Entry :";  } ?></h4>
               <?php if(isset($_GET['id'])) { ?>
                 <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while updating Cheque Entry.</span><br>
               <?php }else { ?>
                <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while entering Cheque Entry.</span><br>
               <?php } ?>
               <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
            </div>
            <!-- .col-lg-12 -->
          </div>

          <div class="row">
            <span style="float:right;">
              <?php if(isset($msg)) { ?>
                <a href="cheqissuelist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
              <?php }else { ?>
               <a onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
               <?php } ?>
            </span>

            <form name="form" method="POST" class="forms-sample" enctype="multipart/form-data">
            <fieldset>
            <legend><h5><b>Cheque Entry Info:</b></h5></legend>
              <?php 
              if(isset($_GET['id'])){
              $id=$_GET['id'];
              //$query = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bnkname`,a.`dept_name`, b.`fullname` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bank` z,`hr_department` a,`mstr_emp` b   WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`id`='$id' and x.`created_by`=b.`id`");
              $query = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b, `chq_bkno_list` c  WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`id`='$id' and x.`created_by`=b.`id` and x.`chqno`=c.`id`");
              $fetch = mysqli_fetch_object($query);
              } ?>
              <input type="hidden" name="idpass" id="idpass" value="<?php if(isset($_GET['id'])) { echo $fetch->id; } ?>">

              <?php 
              if(isset($_GET['id']))
              {
                if($fetch->approvestatus=='5')
                { ?>
                  <div class="col-lg-12">
                    <div class="col-lg-8">
                      <div class="form-group">
                          <label for="ltr_ctg_nm">Recheck message :</label>
                          <span style="color:blue"><?php echo "$fetch->rcvd_msg"; ?></span>
                      </div>
                    </div>
                  </div>
                <?php 
                }
              } ?>

              <div class="col-lg-12">
                <?php
                  $enteredid=$_SESSION['ERP_SESS_ID'];
                  $enteredby=$_SESSION['ERP_SESS_FULLNAME'];
                  $empunm=$_SESSION['ERP_SESS_USER'];
                  $emputyp=$_SESSION['ERP_SESS_USERTYPE'];
                  $dt = date('d-m-y');
                ?>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Entered By :</label>
                    <input type="text" class="form-control" name="enteredby" id="enteredby" value="<?php if(isset($_GET['id'])){ echo $fetch->fullname; }else{ echo $enteredby; } ?>"  readonly>
                    <input type="hidden" class="form-control" name="enteredby" id="enteredby" value="<?php if(isset($_GET['id'])){ echo $fetch->created_by; }else{ echo $enteredid; }   ?>"  readonly>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Date :</label>
                    <?php  if(isset($_GET['id'])) {?>
                    <input type="text" class="form-control" name="dtt" id="dtt" value="<?php echo $fetch->entrydate; ?>"  readonly>
                    <?php }else { ?>
                    <input type="text" class="form-control" name="dtt" id="dtt" value="<?php echo  $dt; ?>"  readonly>
                    <?php } ?>
                  </div>
                </div>         
              </div>
              <div class="col-lg-12">
              <!-- new form entry start
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Cheque Number :</label>
                    <input type="text" class="form-control" placeholder="Enter Cheque Number" name="chqnumber" id="chqnumber" value="<?php // if(isset($_GET['id'])) { echo $fetch->chqno; } ?>"  autocomplete="off" >
                  </div>
                </div> -->
                <div class="col-lg-4">
                  <div class="form-group">
                      <label for="ltr_ctg_nm">Request Number :</label>
                      <select id="reqnumber" name="reqnumber" class="form-control">
                        <?php
                        if(isset($_GET['id'])) { echo "<option value='".$fetch->reqno."'>".$fetch->chquniqnm."</option>"; }
                        $reqnoqry=mysqli_query($con,"SELECT * FROM chq_rqentry where status='1' and aprvl_status='1'");
                        $reqnocnt=mysqli_num_rows($reqnoqry);
                        if($reqnocnt>0)
                        {
                         echo "<option value=''>--Select Request Number--</option>";
                         while($data=mysqli_fetch_object($reqnoqry))
                         {
                           echo "<option value='".$data->id."'>".$data->chquniqnm."</option>";  
                         }
                        }else{
                          echo "<option>No Records Found</option>";
                        } ?>
                      </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Department :</label>
                    <input type="hidden" name="dprtmnt" id="dprtmnt" value="<?php  if(isset($_GET['id'])) { echo $fetch->dprtmnt; } ?>" class="form-control" placeholder="Enter Department Here" readonly>   
                    <input type="text" name="dprtmntshow" id="dprtmntshow" class="form-control"  value="<?php  if(isset($_GET['id'])) { echo $fetch->dept_name; } ?>" placeholder="Enter Department Here" readonly>
                  </div>
                </div>
                 <div class="col-lg-4">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Cheque Type :</label>
                    <input type="text" name="chqtyp" id="chqtyp" class="form-control" value="<?php  if(isset($_GET['id'])) { echo $fetch->chqtyp; } ?>" placeholder="Cheque Type Here" readonly>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
               
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Purpose :</label>
                    <input type="text" name="purposeshow" id="purposeshow" placeholder="Purpose Here" value="<?php if(isset($_GET['id']) ){ if($fetch->prps_rl_nm==0) { echo "OTHERS(SPECIFY DETAILS)"; }else if($fetch->prps_rl_nm==2){ echo "Insurance";  }else if($fetch->prps_rl_nm==3){ echo "Finance"; }else if($fetch->prps_rl_nm==4){ echo "New account Opening"; }else if($fetch->prps_rl_nm==5){ echo "For Unsecured Loan"; }else if($fetch->prps_rl_nm==6){ echo "DD"; }else if($fetch->prps_rl_nm==7){ echo "FD"; }else if($fetch->prps_rl_nm==8){ echo "Vendor"; }else if($fetch->prps_rl_nm==9){ echo "Transporter"; }else if($fetch->prps_rl_nm==10){ echo "Employee"; }else if($fetch->prps_rl_nm==1){ echo "SUPPLY";} } ?>"  class="form-control" readonly>

                    <!-- hidden field insert start here-->
                    <input type="hidden" placeholder="Other Purpose" name="otherspurpose" id="otherspurpose" value="<?php if(isset($_GET['id']) ){ echo $fetch->prps_other_nm; } ?>"  class="form-control" readonly>       

                    <input type="hidden" placeholder="Purpose ID Here" name="purpose" id="purpose" value="<?php if(isset($_GET['id']) ){ echo $fetch->prps_rl_nm; } ?>"  class="form-control" readonly>
                    <input type="hidden" placeholder="Purpose Type Here" name="prpstype" id="prpstype"  value="<?php if(isset($_GET['id']) ){ echo $fetch->prps_typ; } ?>"  class="form-control" readonly>

                    <input type="hidden" placeholder="Party Real Name Here" name="partyrlnm" id="partyrlnm"  value="<?php if(isset($_GET['id']) ){ echo $fetch->party_rl_nm; } ?>"  class="form-control" readonly>

                    <input type="hidden" placeholder="Other Party Name Here" name="partyother" id="partyother"  value="<?php if(isset($_GET['id']) ){ echo $fetch->party_other_nm; } ?>"  class="form-control" readonly>
                    <!-- hidden field insert end here -->
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Other Purpose If Any :</label>
                    <input type="text" name="others" id="others" class="form-control" placeholder="Cheque Type Here" value="<?php if(isset($_GET['id']) ){ echo $fetch->prps_other_nm; } ?>" readonly>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Party Name :</label>  
                    <?php 
                    if(isset($_GET['id']) && $fetch->prps_typ=='0' ) { 
                      $partynmshow=$fetch->party_other_nm;
                    }else if(isset($_GET['id']) && $fetch->prps_typ=='1'){
                      $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                      $res = mysqli_query($con, $sql);
                      $fthsplr = mysqli_fetch_object($res);                
                      $suplrnm=$fthsplr->supplier_name;

                      $partynmshow = $suplrnm;
                    }  ?>
                      <input type="text" name="partyshow" id="partyshow" placeholder="Party Name Here" value="<?php if(isset($_GET['id']) ){ echo $partynmshow; } ?>"  class="form-control" readonly>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Organisation :</label>  
                    <?php 
                    if(isset($_GET['id']) && $fetch->prps_typ=='0' ) { 
                      $partynmshow=$fetch->party_other_nm;
                    }else if(isset($_GET['id']) && $fetch->prps_typ=='1'){
                      $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                      $res = mysqli_query($con, $sql);
                      $fthsplr = mysqli_fetch_object($res);                
                      $suplrnm=$fthsplr->supplier_name;
                      $partynmshow = $suplrnm;
                    }
                    if(isset($_GET['id'])){
                    $orgnm=mysqli_query($con,"SELECT * from prj_organisation where `status`='1' and id='$fetch->organisation'");
                      $orgdetl=mysqli_fetch_object($orgnm);
                      //echo $orgdetl->organisation;
                    }
                    ?>
                      <input type="text" name="orgnm" id="orgnm" placeholder="Organisation Name Here" value="<?php if(isset($_GET['id']) ){ echo $orgdetl->organisation; } ?>"  class="form-control" readonly>
                      <input type="hidden" name="orgid" id="orgid" placeholder="Organisation ID Here" value="<?php if(isset($_GET['id']) ){ echo $fetch->organisation; } ?>"  class="form-control" readonly>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Cheque Request Amount :</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span> 
                      <input type="text" name="chqrqamnt" id="chqrqamnt" placeholder="Cheque Request Amount Here" value="<?php if(isset($_GET['id']) ){ echo $fetch->chqrqamnt; } ?>"  class="form-control" readonly>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Previous Cheque Amount Entered :</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span> 
                      <input type="text" name="prvchqisuamnt" id="prvchqisuamnt" placeholder="Previous Cheque Amount Here" value="<?php if(isset($_GET['id']) ){ echo $fetch->prvchqisuamnt; } ?>"  class="form-control" readonly>
                    </div>
                  </div>
                </div>

              </div>
              <div class="col-lg-12">
                
                <!-- <div class="col-lg-4">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Total Ammount Entered Before on This Cheque Request :</label>
                      <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span> 
                        <input type="text" name="ttlrcdamnt" id="ttlrcdamnt" placeholder="Amount Here" value="<?php // if(isset($_GET['id']) ){ echo $partynmshow; } ?>"  class="form-control" readonly>
                      </div>
                  </div>
                </div> -->
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Issuing Bank :</label> 
                    <select id="isuebnk" name="isuebnk" class="form-control" onchange="loadbnkacount();">
                      <?php
                      // if(isset($_GET['id']) ){ 
                      //   echo "<option value='".$fetch->issuebank."'>".$fetch->bnkname."</option>";
                      // }

                      //$deptmntqry=mysqli_query($con,"SELECT * FROM `fin_bank` WHERE status='1' and orgname='$fetch->organisation'");
                      $deptmntqry=mysqli_query($con,"SELECT x.*, y.bankname FROM `fin_bank` x, `fin_bankname` y WHERE x.nickname= y.id AND x.orgname='$fetch->organisation' AND x.status='1' GROUP BY x.nickname ORDER BY x.nickname");
                      $deptcnt=mysqli_num_rows($deptmntqry);
                      $selected = "selected";
                      echo "<option value=''>--Select Bank--</option>";
                        while($data=mysqli_fetch_object($deptmntqry))
                        {
                          if(isset($_GET['id']))
                          { 
                          ?>
                           <option value="<?php echo $data->nickname;?>" <?php if($fetch->issuebank == $data->nickname) {
                            echo $selected;} ?> > <?php echo $data->bankname; ?></option>
                          <?php
                          }
                          else
                          {
                            $isuebnk.="<option value='".$data->nickname."'>".$data->bankname."</option>";
                          }
                          
                        }
                       
                      ?>
                    </select> 
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="bnkacountno">Bank A/C No.:</label> 
                    <select id="bnkacountno" name="bnkacountno" class="form-control" onchange="loadbkanknm();">
                      <?php
                      $deptmntqry=mysqli_query($con,"SELECT id, accnum FROM `fin_bank` WHERE orgname='$fetch->organisation' AND nickname='$fetch->issuebank' AND status='1' ");
                      $deptcnt=mysqli_num_rows($deptmntqry);
                      $selected = "selected";
                      echo "<option value=''>--Select Bank A/C No--</option>";
                        while($data=mysqli_fetch_object($deptmntqry))
                        {
                          if(isset($_GET['id']))
                          { 
                         ?>
                            <option value="<?php echo $data->id;?>" <?php if($fetch->bnkacountno == $data->id) {
                              echo $selected;} ?> > <?php echo $data->accnum; ?></option>
                           <?php
                          }
                          else
                          {
                            $isuebnk.="<option value='".$data->id."'>".$data->accnum."</option>";
                          }
                          
                        }
                       
                      ?>
                    </select> 
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="Cheque Number ">Cheque Number :</label>
                    <select id="chqnumber" name="chqnumber" class="form-control">
                     <!--  <option value="">---Select Cheque Number---</option> -->
                      <?php
                      if(isset($_GET['id'])) { echo "<option value='".$fetch->chqno."'>".$fetch->no_ofchq."</option>"; }
                      //$getdtls = mysqli_query($con, "SELECT n.* FROM (SELECT x.no_ofchq,x.id,x.chqbkenty_id FROM chq_bkno_list x, chq_bkentry y WHERE x.chqbkenty_id = y.id AND x.status='1' GROUP BY x.no_ofchq) AS n JOIN (SELECT id,banknm,orgs FROM `chq_bkentry` WHERE `orgs`= '$fetch->organisation' AND `banknm`= '$fetch->issuebank' AND `apvl_status`='1') AS m ON n.chqbkenty_id=m.id ");
                      $getdtls = mysqli_query($con, "SELECT n.* FROM (SELECT x.no_ofchq,x.id,x.chqbkenty_id FROM chq_bkno_list x, chq_bkentry y WHERE x.chqbkenty_id = y.id AND x.status='1') AS n JOIN (SELECT id,banknm,orgs,bankacno FROM `chq_bkentry` WHERE `orgs`= '$fetch->organisation' AND `banknm`= '$fetch->issuebank' AND `bankacno`='$fetch->bnkacountno' AND `apvl_status`='1') AS m ON n.chqbkenty_id=m.id ORDER BY n.no_ofchq ASC");
                      if(mysqli_num_rows($getdtls) > 0)
                      {
                        echo "<option value=''>--Select Cheque Number--</option>";
                        while($ftch_dtls = mysqli_fetch_object($getdtls))
                        {
                          echo "<option value='".$ftch_dtls->id."'>".$ftch_dtls->no_ofchq."</option>";
                        }
                      }
                      ?>
                    </select>
                    <input type="hidden" name="hidnchqno" id="hidnchqno" value="<?php if(isset($_GET['id']) ){ echo $fetch->chqno; } ?>"  class="form-control" readonly>
                  </div>
                </div>

              <!-- repeat here -->
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="ltr_ctg_nm">Amount :</label>
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>   
                    <input type="number" step="0.01" name="amnt" id="amnt" class="form-control" placeholder="9699.99" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $fetch->amount; } ?>" onkeyup="checkDec(this);">
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="ltr_ctg_nm">Issuing Date :</label>
                  <div class="input-group">
                    <input type="text" name="issudt" placeholder="Select Issuing Date" id="issudt" class="form-control" value="<?php if(isset($_GET['id'])) { echo $fetch->issuedate; } ?>" >
                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                  </div>
                </div>
              </div>
              <!-- 3rd repeat here -->
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="ltr_ctg_nm">Valid From :</label>
                  <div class="input-group">
                    <input type="text" value="<?php if(isset($_GET['id'])) { if($fetch->validfrom!="0000-00-00"){ echo $fetch->validfrom; }else{ echo ""; } } ?>" class="form-control" name="validfromdte"  placeholder="Select Valid From Date" id="validfromdte">
                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                  </div>
                </div>
              </div>

              <div class="col-lg-4" id="vldupto">
                <div class="form-group">
                  <label for="ltr_ctg_nm">Valid Upto :</label>
                  <div class="input-group">
                    <input type="text" name="validuptodat" id="validuptodat"  value="<?php if(isset($_GET['id'])) { if($fetch->validupto!="0000-00-00"){ echo $fetch->validupto; }else{ echo ""; } } ?>" class="form-control" placeholder="Select Valid Upto Date">
                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                  </div>
                </div>
              </div>
              <div class="input_fields_wrap">
              <?php
              if(isset($_GET['id']))
              {
                $img_data = mysqli_query($con,"SELECT * FROM `chq_entry_imgdtls` WHERE `chqenty_id` = '$fetch->id'");
                $k=1;
                $i = 550;
                if(mysqli_num_rows($img_data)>0)
                {
                  while ($fetch_data = mysqli_fetch_object($img_data)) 
                  {
                    if($fetch_data->attach_img!='')
                    { 
                      ?>
                      <!-- <div class="col-lg-12" style="padding-left: 5px;" id="append"> -->
                      <div class="col-lg-12" style="padding-left: 5px;" id="tt">  
                        <div class="col-lg-4">
                          <div class="form-group">
                            <!-- <label for="attach_img">Attachment :</label> -->
                            <input type="file" name="attach_img[]" id="attach_img<?php echo $i;?>" value="<?php echo $fetch_data->attach_img; ?> "class= "form-control" disabled>
                            <input type="hidden" name="attach_imgold[]" id="attach_imgold<?php echo $i;?>" value="<?php echo $fetch_data->attach_img; ?> "class= "form-control" readonly>
                            <a data-toggle="modal" data-target="#fstapvlExampleModal<?php echo $fetch_data->id;?>" class="Update<?php echo $fetch_data->id;?>"> <?php echo $fetch_data->attach_img; ?></a>
                            <!-- Modal start Approval-->
                            <div class="modal fade" id="fstapvlExampleModal<?php echo $fetch_data->id;?>" tabindex="-1" role="dialog">
                              <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                    <h5 class="modal-title"><b style="text-align: center;">Attachment</b></h5>
                                  </div>
                                  <div class="modal-body">
                                    <embed src="images/cheque_enty_attachmt/<?php echo $fetch_data->attach_img; ?>" style="width:450px; height:450px;">
                                    <a href="dwnload_filecheque.php?download_file=<?php echo $fetch_data->attach_img; ?>">Download</a> 
                                  </div>
                                  <div class="modal-footer">
                                    <input type="button" id="btnClosePopup" value="Close" class="btn btn-danger" data-dismiss="modal">
                                  </div>
                                </div>
                              </div>
                            </div>
                            <!-- Modal end-->
                            <script type="text/javascript">
                              $(function () {
                                $("a[class='Update<?php echo $fetch_data->id; ?>']").click(function () {
                                  $("#fstapvlExampleModal<?php echo $fetch_data->id; ?>").modal("show");
                                    return false;
                                });
                              });
                            </script>
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <!-- <input type="text" name="del_btnid" id="del_btnid" value="<?php //echo $fetch_data->id;?>"> -->
                            <?php 
                            if($k==1) { ?>
                              <button class="btn btn-primary btn-xs add_field_button">+</button>
                            <?php 
                            }else{
                            ?>
                             <!--  <button class="btn btn-danger btn-xs remove_field" onclick="deleteme(<?php //echo $fetch_data->id; ?>)">X</button> -->
                             <button class="btn btn-danger btn-xs remove_field" data-id="<?php echo $fetch_data->id; ?>">X</button>
                            <?php
                            } ?>
                          </div>
                        </div>
                      </div>
                    <?php 
                      $i++;
                      $k++;
                    }
                  } 
                } 
              }else
              { 
                ?>
                <div class="col-lg-12" style="padding-left: 4px;"> 
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="attach_img">Attachment :</label>
                      <input type="file" name="attach_img[]" id="attach_img" class="form-control attach_img" value="" placeholder="Select Attachment" accept=".png, .gif,.jpeg,.jpg,.pdf">
                    </div>
                  </div>
                  <div class="col-lg-2">
                    <div class="form-group">
                      <button class="btn btn-primary btn-xs add_field_button">+</button>
                    </div>
                  </div>
                </div>
              <?php 
              } ?>

              </div>
              <div class="col-md-4" id="errortbl" style="display:none;" align="center">
                <strong style="color:red;font-size: 14px;" id="tblmsg"></strong>   
              </div>
            <div id="orderdtls">
            </div>
            <!-- /.col-lg-12 --> <!-- <?php //if(isset($msg)) { echo $msg; } ?> -->
            </fieldset>
            <div class="col-lg-12">
              <input type="submit" name="<?php if(isset($_GET['id'])) { echo "updatesbmt"; } else { echo "rqstsbmt"; } ?>" id="<?php if(isset($_GET['id'])) { echo "updatesbmt"; } else { echo "rqstsbmt"; } ?>" value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "INSERT"; } ?>" class="btn btn-success mr-2" style="float:right;">
            </div>          
            </form>
          </div>
          <!-- /.row -->
        </div>
        <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
      </div>

      <script type="text/javascript">
      $("#reqnumber").change(function(){
        var reqnumber = $("#reqnumber").val();
        //$('#chqnumber').attr('disabled',true);
        if( reqnumber != ''){
          $.ajax(
          {
            url:"getdpt.php",
            data:{reqnumber:reqnumber},
            type:'POST',
            success:function(hulk)
            {
              var sd = $.trim(hulk);
              var str = sd;
              var orderinfo = str.split("*");
              document.getElementById("dprtmnt").value = orderinfo[0];
              document.getElementById("dprtmntshow").value = orderinfo[1];
              document.getElementById("chqtyp").value = orderinfo[2];
              var chqtyp=orderinfo[2];
              if(chqtyp=='Security Deposit'){
                $("#vldupto").hide();
              }else{
                $("#vldupto").show();
              }
              document.getElementById("prpstype").value = orderinfo[3];
              document.getElementById("purposeshow").value = orderinfo[4];
              document.getElementById("purpose").value = orderinfo[5];
              document.getElementById("otherspurpose").value = orderinfo[6];
              document.getElementById("others").value = orderinfo[6];
              document.getElementById("partyrlnm").value = orderinfo[7];
              document.getElementById("partyshow").value = orderinfo[8];
              document.getElementById("partyother").value = orderinfo[9];

              document.getElementById("orgnm").value = orderinfo[10];
              document.getElementById("orgid").value = orderinfo[11];
              document.getElementById("chqrqamnt").value = orderinfo[12];
              //document.getElementById("chqrqamnt").value = Math.round(orderinfo[12]);
              //alert(orderinfo[14]);
              $("#isuebnk").html(orderinfo[13]);  
              //document.getElementById("prvchqisuamnt").value = orderinfo[14];
              document.getElementById("prvchqisuamnt").value = Math.round(orderinfo[14]);

             // id="isuebnk"
            }
          });
        }else{
          $('#chqnumber').attr('disabled',true);//.attr('disabled', true);

          document.getElementById("dprtmnt").value = '';
          document.getElementById("dprtmntshow").value = '';
          document.getElementById("chqtyp").value = '';
          document.getElementById("prpstype").value = '';
          document.getElementById("purposeshow").value = '';
          document.getElementById("purpose").value = '';
          document.getElementById("otherspurpose").value = '';
          document.getElementById("partyrlnm").value = '';
          document.getElementById("partyother").value = '';
          document.getElementById("partyshow").value = '';
          document.getElementById("others").value = '';
          document.getElementById("orgnm").value = '';
          document.getElementById("orgid").value = '';
          document.getElementById("chqrqamnt").value = '';
          $("#isuebnk").html('');
          document.getElementById("prvchqisuamnt").value = '';
        }
      })
      </script>
      <script>
        function loadbkanknm(){
          var isuebnknm = $('#isuebnk').val();
          var orgid = $('#orgid').val();
          var bnkacountnoid = $('#bnkacountno').val();
          // alert(orgid);
          // alert(isuebnknm);
          // alert(bnkacountnoid);
          if(isuebnknm !='' && orgid !=''){
            $('#chqnumber').attr('disabled',false);
            $.ajax({
              url:'ajaxapi/get_cheqisueentry.php',
              data:{isuebnknm:isuebnknm, orgid:orgid, bnkacountnoid:bnkacountnoid},
              type: 'POST',
              success:function(data)
              {
                $('#chqnumber').html(data);
              }
            });
          }
          else{
            $('#chqnumber').html('');
            $('#chqnumber').attr('disabled',true);  
          }
        }
      </script>
      <script>
        function loadbnkacount(){
          var isuebnknmid = $('#isuebnk').val();
          var orgid = $('#orgid').val();
          //alert(isuebnknmid);
          //alert(orgid);
          if(isuebnknmid !='' && orgid !=''){
            $.ajax({
              url:'ajaxapi/get_cheqisueentryacno.php',
              data:{isuebnknmid:isuebnknmid, orgid:orgid},
              type: 'POST',
              success:function(res)
              {
                $('#bnkacountno').html(res);
              }
            });
          }
          else{
            $('#bnkacountno').html('');
          }

        }
      </script>
      <script type="text/javascript">
        $(function(){    
        $("#reqnumber").chosen();
        //$("#isuebnk").chosen();
        $("#subproj").chosen();
        });
      </script>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
      <script>
        $(document).ready(function() {
          $(window).keydown(function(event){
            if(event.keyCode == 13) {
              event.preventDefault();
              return false;
            }
          });
        });
      </script>
      <script>
        $(document).ready(function() {
          var max_fields      = 20; //Maximum input boxes allowed
          var wrapper         = $(".input_fields_wrap"); //Fields wrapper
          var add_button      = $(".add_field_button"); //Add button ID
          var x = 1; //initlal text box count
          $(add_button).click(function(e){ //on add input button click
              e.preventDefault();
              if(x < max_fields){ //max input box allowed
                  x++; //text box increment
            
                 $(wrapper).append('<div id="append" class="col-lg-12" style="padding-left: 5px;"><div><div class="col-lg-4"><div class="form-group"><input type="file" name="attach_img[]" id="attach_img'+x+'" class="form-control attach_img" placeholder="Select Attachment" accept=".png, .gif,.jpeg,.jpg,.pdf"></div> </div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); //add input box
             }
          });
           
          $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
              e.preventDefault(); 
          $(this).closest('#append').remove(); x--;
          })
        });
        </script>
        <!-- <script type="text/javascript">
          $(document).ready(function(){
            $('.remove_field').click(function() {
              $.post('delete.php?mode=delete', { row_id: $(this).data('row_id')}).done(function(data) {
                // Reload your table/data display
              });
            });
          });
        </script> -->
      <script>     
      // function deleteme(delid) 
      // {
      //         window.location.href='delete.php?del_id='+delid+'';
      //         return true;
      // }

        $(document).ready(function(){
          // Delete 
          $('.remove_field').click(function(){
            var el = this;
            // Delete id
            var deleteid = $(this).data('id');
            var confirmalert = confirm("Are You Sure Want To Delete?");
            if (confirmalert == true) {
              // AJAX Request
              $.ajax({
                url: 'delete.php',
                type: 'POST',
                data: { id:deleteid },
                success: function(response){
                  if(response == 1)
                  {
                    //Remove row from HTML Table
                    $(el).closest('#tt');
                    $(el).closest('#tt').fadeOut(800,function(){
                      $(this).remove();
                    });
                  }else{
                    alert('Invalid Image.');
                  }
                }
              });
            }
          });
        });
      </script>
    </body>
  </html>

