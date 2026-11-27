<?php
error_reporting(0);
 require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['cstmrsbmt'])) // Add query
  {   
    $cstmrtype = mysqli_real_escape_string($con, $_POST['cstmrtype']);
    $salutation = mysqli_real_escape_string($con, $_POST['salutation']);
    $prmcontact = mysqli_real_escape_string($con, $_POST['prmcontact']);
    $prmcontnm = $salutation." ".$prmcontact;
    $companynm = mysqli_real_escape_string($con, $_POST['companynm']);
    $cusmail = mysqli_real_escape_string($con, $_POST['cusmail']);
    $workph = mysqli_real_escape_string($con, $_POST['workph']);
    $mobileno = mysqli_real_escape_string($con, $_POST['mobileno']);
    $dsgntn = mysqli_real_escape_string($con, $_POST['dsgntn']);
    $dprtmnt = mysqli_real_escape_string($con, $_POST['dprtmnt']);
    $website = mysqli_real_escape_string($con, $_POST['website']);
    $gsttreat = mysqli_real_escape_string($con, $_POST['gsttreat']);
    $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
    $pan = mysqli_real_escape_string($con, $_POST['pan']);
    $supplyplace = mysqli_real_escape_string($con, $_POST['supplyplace']);
    $taxprefer = mysqli_real_escape_string($con, $_POST['taxprefer']);

    if ($taxprefer == "Taxable") {
      $exmrsn = '';
    } 
    else {
      $exmrsn = mysqli_real_escape_string($con, $_POST['exmrsn']);
    }

    $opnbal = mysqli_real_escape_string($con, $_POST['opnbal']);
    $bilattn = mysqli_real_escape_string($con, $_POST['bilattn']);
    $bilcntry = mysqli_real_escape_string($con, $_POST['bilcntry']);
    $biladd = mysqli_real_escape_string($con, $_POST['biladd']);
    $bilcity = mysqli_real_escape_string($con, $_POST['bilcity']);
    $bilstate = mysqli_real_escape_string($con, $_POST['bilstate']);
    $bilzip = mysqli_real_escape_string($con, $_POST['bilzip']);
    $bilphone = mysqli_real_escape_string($con, $_POST['bilphone']);
    $bilfax = mysqli_real_escape_string($con, $_POST['bilfax']);
    $shpattn = mysqli_real_escape_string($con, $_POST['shpattn']);
    $shpcntry = mysqli_real_escape_string($con, $_POST['shpcntry']);
    $shpadd = mysqli_real_escape_string($con, $_POST['shpadd']);
    $shpcity = mysqli_real_escape_string($con, $_POST['shpcity']);
    $shpstate = mysqli_real_escape_string($con, $_POST['shpstate']);
    $shpzip = mysqli_real_escape_string($con, $_POST['shpzip']);
    $shpphone = mysqli_real_escape_string($con, $_POST['shpphone']);
    $shpfax = mysqli_real_escape_string($con, $_POST['shpfax']);
    $contsalute = mysqli_real_escape_string($con, $_POST['contsalute']);
    $contnm = mysqli_real_escape_string($con, $_POST['contnm']);
    $conprsnm = $contsalute." ".$contnm;
    $contmail = mysqli_real_escape_string($con, $_POST['contmail']);
    $contphn = mysqli_real_escape_string($con, $_POST['contphn']);
    $contmob = mysqli_real_escape_string($con, $_POST['contmob']);
    $gstin_attach=$_FILES['gstin_attach']['name'];
    $pan_attach=$_FILES['pan_attach']['name'];
    $other_name = $_POST['other_name']; 
   
   
    $group_type = mysqli_real_escape_string($con, $_POST['group_type']);
    $group_subtype = mysqli_real_escape_string($con, $_POST['group_subtype']);

    $empid = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');

    $fetchchk = mysqli_query($con,"SELECT * FROM `fin_customers` WHERE `gstin`='$gstin' and gsttreat !='Unregistered Business' and `cust_status`!='2'");
    $numchk=mysqli_num_rows($fetchchk);
    if($numchk>0)
    {
      $msg="Customer Details Already Added"; 
    }
    else{

     $query="INSERT INTO `fin_customers` (`group_type`,`group_subtype`,`cstmrtype`, `prmcontnm`, `companynm`, `cusmail`, `workph`, `mobileno`, `dsgntn`, `dprtmnt`, `website`, `gsttreat`, `gstin`, `pan`, `gstin_attach`,`pan_attach`,`supplyplace`, `taxprefer`, `exmrsn`, `opnbal`, `bilattn`, `bilcntry`, `biladd`, `bilcity`, `bilstate`, `bilzip`, `bilphone`, `bilfax`, `shpattn`, `shpcntry`, `shpadd`, `shpcity`, `shpstate`, `shpzip`, `shpphone`, `shpfax`, `conprsnm`, `contmail`, `contphn`, `contmob`, `created_by`, `created_on`, `status`) VALUES ('$group_type','$group_subtype','$cstmrtype', '$prmcontnm', '$companynm', '$cusmail', '$workph', '$mobileno', '$dsgntn', '$dprtmnt', '$website', '$gsttreat', '$gstin', '$pan','$gstin_attach','$pan_attach', '$supplyplace', '$taxprefer', '$exmrsn', '$opnbal', '$bilattn', '$bilcntry', '$biladd', '$bilcity', '$bilstate', '$bilzip', '$bilphone', '$bilfax', '$shpattn', '$shpcntry', '$shpadd', '$shpcity', '$shpstate', '$shpzip', '$shpphone', '$shpfax', '$conprsnm', '$contmail', '$contphn', '$contmob', '$empid', '$created_on', '1')";

    $sql = mysqli_query($con , $query);
    $customer_id=mysqli_insert_id($con);
    if($sql) {
      move_uploaded_file($_FILES['gstin_attach']['tmp_name'], 'customer_attach/'.$gstin_attach);
      move_uploaded_file($_FILES['pan_attach']['tmp_name'], 'customer_attach/'.$pan_attach);
      foreach ($other_name as $key => $other) {
        if ($other!='') {
        
        $document_name=$other;
        $doc_attach=$_FILES['other_attach']['name'][$key];
        $sql_docs="INSERT INTO `fin_customer_otherdocs` (`customer_id`,`document_name`,`doc_attach`,`status`) VALUES ('$customer_id','$document_name','$doc_attach','1')";
        mysqli_query($con,$sql_docs); 
        move_uploaded_file($_FILES['other_attach']['tmp_name'][$key], 'customer_attach/'.$doc_attach);
      }
     }
     //Telegram Notifacation for Customer Entry
    //require_once('customer_notification.php');
    //CustomerAddNotification($con,$customer_id);
      
      
      $msg="Customer Details Added Successfully"; 
    }
  }
  }
?>

<?php 
  if(isset($_POST['upcstmrsbmt'])) // Update query
  {
    $id = $_GET['id'];
    $cstmrtype = mysqli_real_escape_string($con, $_POST['cstmrtype']);
    $salutation = mysqli_real_escape_string($con, $_POST['salutation']);
    $prmcontact = mysqli_real_escape_string($con, $_POST['prmcontact']);
    $prmcontnm = $salutation." ".$prmcontact;
    $companynm = mysqli_real_escape_string($con, $_POST['companynm']);
    $cusmail = mysqli_real_escape_string($con, $_POST['cusmail']);
    $workph = mysqli_real_escape_string($con, $_POST['workph']);
    $mobileno = mysqli_real_escape_string($con, $_POST['mobileno']);
    $dsgntn = mysqli_real_escape_string($con, $_POST['dsgntn']);
    $dprtmnt = mysqli_real_escape_string($con, $_POST['dprtmnt']);
    $website = mysqli_real_escape_string($con, $_POST['website']);
    $gsttreat = mysqli_real_escape_string($con, $_POST['gsttreat']);
    $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
    $pan = mysqli_real_escape_string($con, $_POST['pan']);
    $supplyplace = mysqli_real_escape_string($con, $_POST['supplyplace']);
    $taxprefer = mysqli_real_escape_string($con, $_POST['taxprefer']);
    $exmrsn = mysqli_real_escape_string($con, $_POST['exmrsn']);
    $opnbal = mysqli_real_escape_string($con, $_POST['opnbal']);
    $bilattn = mysqli_real_escape_string($con, $_POST['bilattn']);
    $bilcntry = mysqli_real_escape_string($con, $_POST['bilcntry']);
    $biladd = mysqli_real_escape_string($con, $_POST['biladd']);
    $bilcity = mysqli_real_escape_string($con, $_POST['bilcity']);
    $bilstate = mysqli_real_escape_string($con, $_POST['bilstate']);
    $bilzip = mysqli_real_escape_string($con, $_POST['bilzip']);
    $bilphone = mysqli_real_escape_string($con, $_POST['bilphone']);
    $bilfax = mysqli_real_escape_string($con, $_POST['bilfax']);
    $shpattn = mysqli_real_escape_string($con, $_POST['shpattn']);
    $shpcntry = mysqli_real_escape_string($con, $_POST['shpcntry']);
    $shpadd = mysqli_real_escape_string($con, $_POST['shpadd']);
    $shpcity = mysqli_real_escape_string($con, $_POST['shpcity']);
    $shpstate = mysqli_real_escape_string($con, $_POST['shpstate']);
    $shpzip = mysqli_real_escape_string($con, $_POST['shpzip']);
    $shpphone = mysqli_real_escape_string($con, $_POST['shpphone']);
    $shpfax = mysqli_real_escape_string($con, $_POST['shpfax']);
    $contsalute = mysqli_real_escape_string($con, $_POST['contsalute']);
    $contnm = mysqli_real_escape_string($con, $_POST['contnm']);
    $conprsnm = $contsalute." ".$contnm;
    $contmail = mysqli_real_escape_string($con, $_POST['contmail']);
    $contphn = mysqli_real_escape_string($con, $_POST['contphn']);
    $contmob = mysqli_real_escape_string($con, $_POST['contmob']);

    $fetch2 = mysqli_query($con,"SELECT * FROM `fin_customers` WHERE `id`=".$id);
    $row1 = mysqli_fetch_array($fetch2);

    $gstin_attach=($_FILES['gstin_attach']['name'])?$_FILES['gstin_attach']['name']:$row1['gstin_attach'];
    $pan_attach=($_FILES['pan_attach']['name'])?$_FILES['pan_attach']['name']:$row1['pan_attach'];
    $other_name = $_POST['other_name']; 
   
    $group_type = mysqli_real_escape_string($con, $_POST['group_type']);
    $group_subtype = mysqli_real_escape_string($con, $_POST['group_subtype']);
     $othrattach_id = $_POST['othrattach_id']; 

    $up="UPDATE `fin_customers` SET `group_type`='$group_type',`group_subtype`='$group_subtype',`cstmrtype`='$cstmrtype', `prmcontnm`='$prmcontnm', `companynm`='$companynm', `cusmail`='$cusmail', `workph`='$workph', `mobileno`='$mobileno', `dsgntn`='$dsgntn', `dprtmnt`='$dprtmnt', `website`='$website', `gsttreat`='$gsttreat', `gstin`='$gstin', `pan`='$pan', `gstin_attach`='$gstin_attach',`pan_attach`='$pan_attach', `supplyplace`='$supplyplace', `taxprefer`='$taxprefer', `exmrsn`='$exmrsn', `opnbal`='$opnbal', `bilattn`='$bilattn', `bilcntry`='$bilcntry', `biladd`='$biladd', `bilcity`='$bilcity', `bilstate`='$bilstate', `bilzip`='$bilzip', `bilphone`='$bilphone', `bilfax`='$bilfax', `shpattn`='$shpattn', `shpcntry`='$shpcntry', `shpadd`='$shpadd', `shpcity`='$shpcity', `shpstate`='$shpstate', `shpzip`='$shpzip', `shpphone`='$shpphone', `shpfax`='$shpfax', `conprsnm`='$conprsnm', `contmail`='$contmail', `contphn`='$contphn', `contmob`='$contmob' WHERE `id`=".$id;

    $upsql = mysqli_query($con, $up);
    if($upsql) { 
      move_uploaded_file($_FILES['gstin_attach']['tmp_name'], 'customer_attach/'.$gstin_attach);
      move_uploaded_file($_FILES['pan_attach']['tmp_name'], 'customer_attach/'.$pan_attach);
      foreach ($other_name as $key => $other) {
        if ($other!='') {
        $othrattachid=$othrattach_id[$key];
        if($othrattachid)
        {
          $fetch22 = mysqli_query($con,"SELECT * FROM `fin_customer_otherdocs` WHERE `id`=".$othrattachid);
          $row12 = mysqli_fetch_array($fetch22);

           $document_name=$other;
        $doc_attach=($_FILES['other_attach']['name'][$key])?$_FILES['other_attach']['name'][$key]:$row12['doc_attach'];
        $sql_docs="UPDATE `fin_customer_otherdocs` SET `document_name`='$document_name',`doc_attach`='$doc_attach' WHERE id='$othrattachid'";
        mysqli_query($con,$sql_docs); 
        move_uploaded_file($_FILES['other_attach']['tmp_name'][$key], 'customer_attach/'.$doc_attach);

        }else{
        $document_name=$other;
        $doc_attach=$_FILES['other_attach']['name'][$key];
        $sql_docs="INSERT INTO `fin_customer_otherdocs` (`customer_id`,`document_name`,`doc_attach`,`status`) VALUES ('$id','$document_name','$doc_attach','1')";
        mysqli_query($con,$sql_docs); 
        move_uploaded_file($_FILES['other_attach']['tmp_name'][$key], 'customer_attach/'.$doc_attach);
        }
        }
      }
      $msg="Customer Details Updated Successfully"; 
    }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_customers` WHERE `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['id'])) { echo "Update Customer Details"; } else { echo "Add Customer Details" ;} ?> : Suryam Group</title>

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

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
   
    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
		
    <link rel="shortcut icon" href="../images/favicon.png" />

     <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous">

    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>

    <script>
    // Form Validation
    $(document).ready(function(){
    	
      $("#cstmrsbmt").click(function(){
        	
        var group_subtype = $("#group_subtype").val();
        var salutation = $("#salutation").val();
        var prmcontact = $("#prmcontact").val();
        var companynm = $("#companynm").val();
        var workph = $("#workph").val();
        var website = $("#website").val();
        var gsttreat = $("#gsttreat").val();
        var gstin = $("#gstin").val();
        var gstinval = $("#gstinval").val();
        var pan = $("#pan").val();
        var supplyplace = $("#supplyplace").val();

        var bilattn = $("#bilattn").val();
        var bilcntry = $("#bilcntry").val();
        var biladd = $("#biladd").val();
        var bilcity = $("#bilcity").val();
        var bilstate = $("#bilstate").val();
        var bilzip = $("#bilzip").val();
        var bilphone = $("#bilphone").val();
        var shpattn = $("#shpattn").val();
        var shpcntry = $("#shpcntry").val();
        var shpadd = $("#shpadd").val();
        var shpcity = $("#shpcity").val();
        var shpstate = $("#shpstate").val();
        var shpzip = $("#shpzip").val();
        var shpphone = $("#shpphone").val();


        // Checking for Blank Fields.
        if(group_subtype ==''){
          $('#group_subtype').css("border","2px solid #ec1313");
          alert("Select The Group Sub type For Customer");
          $('#group_subtype').focus();
          return false;
        }
        if(salutation ==''){
          $('#group_subtype').css("border","1px solid #D3D3D3");
          $('#salutation').css("border","2px solid #ec1313");
          alert("Select The Salutation For The Primary Contact Name");
          $('#salutation').focus();
          return false;
        }

        else if (prmcontact == '') {
          $('#group_subtype,#salutation').css("border","1px solid #D3D3D3");

          $('#prmcontact').css("border","2px solid #ec1313");
          alert("Mention The Primary Contact Name");
          $('#prmcontact').focus();
          return false;
        }

        else if (companynm == '') {
          $('#group_subtype,#salutation, #prmcontact').css("border","1px solid #D3D3D3");

          $('#companynm').css("border","2px solid #ec1313");
          alert("Mention The Company Name");
          $('#companynm').focus();
          return false;
        }

        else if (workph == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm').css("border","1px solid #D3D3D3");

          $('#workph').css("border","2px solid #ec1313");
          alert("Provide The Work Phone Number");
          $('#workph').focus();
          return false;
        }

       /* else if (website == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph').css("border","1px solid #D3D3D3");

          $('#website').css("border","2px solid #ec1313");
          alert("Mention The Website Address");
          $('#website').focus();
          return false;
        }*/

        else if (gsttreat == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website').css("border","1px solid #D3D3D3");

          $('#gsttreat').css("border","2px solid #ec1313");
          alert("Select The GST Treatment");
          $('#gsttreat').focus();
          return false;
        }
        else if (gstin == '' && (gsttreat == 'Registered Business - Regular' || gsttreat == 'Registered Business - Composition' || gsttreat == 'Special Economic Zone')) {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website,#gsttreat').css("border","1px solid #D3D3D3");

          $('#gstin').css("border","2px solid #ec1313");
          alert("Please Enter GSTIN");
          $('#gstin').focus();
          return false;
        }
        else if (gstin != '' && gsttreat != 'Unregistered Business' && gstinval==1) {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website,#gsttreat').css("border","1px solid #D3D3D3");

          $('#gstin').css("border","2px solid #ec1313");
          alert("Customer already exist.Please Enter another  GSTIN");
          $('#gstin').focus();
          return false;
        }
        else if (pan == '' && (gsttreat == 'Registered Business - Regular' || gsttreat == 'Registered Business - Composition' || gsttreat == 'Special Economic Zone')) {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website,#gsttreat,#gstin').css("border","1px solid #D3D3D3");

          $('#pan').css("border","2px solid #ec1313");
          alert("Please enter pan");
          $('#pan').focus();
          return false;
        }
        else if (supplyplace == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website,#gsttreat,#gstin,#pan').css("border","1px solid #D3D3D3");

          $('.selectized').css("border","2px solid #ec1313");
          alert("Select The supply place");
          $('.selectized').focus();
          return false;
        }

        

        else if (bilattn == '') {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #supplyplace').css("border","1px solid #D3D3D3");

          $('#bilattn').css("border","2px solid #ec1313");
          alert("Mention The Billing Attention");
          $('#addrs').click();
          $('#bilattn').focus();
          return false;
        }

        else if (bilcntry == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn').css("border","1px solid #D3D3D3");

          $('#bilcntry').css("border","2px solid #ec1313");
          alert("Mention The Billing Country Name");
          $('#bilcntry').focus();
          return false;
        }

        else if (biladd == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry').css("border","1px solid #D3D3D3");

          $('#biladd').css("border","2px solid #ec1313");
          alert("Mention The Billing Address");
          $('#biladd').focus();
          return false;
        }

        else if (bilcity == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd').css("border","1px solid #D3D3D3");

          $('#bilcity').css("border","2px solid #ec1313");
          alert("Mention The Billing City");
          $('#bilcity').focus();
          return false;
        }

        else if (bilstate == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity').css("border","1px solid #D3D3D3");

          $('#bilstate').css("border","2px solid #ec1313");
          alert("Mention The Billing State");
          $('#bilstate').focus();
          return false;
        }

        else if (bilzip == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate').css("border","1px solid #D3D3D3");

          $('#bilzip').css("border","2px solid #ec1313");
          alert("Mention The Billing Zip Code");
          $('#bilzip').focus();
          return false;
        }

        else if (bilphone == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip').css("border","1px solid #D3D3D3");

          $('#bilphone').css("border","2px solid #ec1313");
          alert("Mention The Billing Phone Number");
          $('#bilphone').focus();
          return false;
        }

        else if (shpattn == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone').css("border","1px solid #D3D3D3");

          $('#shpattn').css("border","2px solid #ec1313");
          alert("Mention The Shipping Attention");
          $('#shpattn').focus();
          return false;
        }

        else if (shpcntry == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone, #shpattn').css("border","1px solid #D3D3D3");

          $('#shpcntry').css("border","2px solid #ec1313");
          alert("Mention The Shipping Country");
          $('#shpcntry').focus();
          return false;
        }

        else if (shpadd == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone, #shpattn, #shpcntry').css("border","1px solid #D3D3D3");

          $('#shpadd').css("border","2px solid #ec1313");
          alert("Mention The Shipping Address");
          $('#shpadd').focus();
          return false;
        }

        else if (shpcity == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone, #shpattn, #shpcntry, #shpadd').css("border","1px solid #D3D3D3");

          $('#shpcity').css("border","2px solid #ec1313");
          alert("Mention The Shipping City");
          $('#shpcity').focus();
          return false;
        }

        else if (shpstate == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone, #shpattn, #shpcntry, #shpadd, #shpcity').css("border","1px solid #D3D3D3");

          $('#shpstate').css("border","2px solid #ec1313");
          alert("Mention The Shipping State");
          $('#shpstate').focus();
          return false;
        }

        else if (shpzip == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone, #shpattn, #shpcntry, #shpadd, #shpcity, #shpstate').css("border","1px solid #D3D3D3");

          $('#shpzip').css("border","2px solid #ec1313");
          alert("Mention The Shipping Zip Code");
          $('#shpzip').focus();
          return false;
        }

        else if (shpphone == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone, #shpattn, #shpcntry, #shpadd, #shpcity, #shpstate, #shpzip').css("border","1px solid #D3D3D3");

          $('#shpphone').css("border","2px solid #ec1313");
          alert("Mention The Shipping Phone Number");
          $('#shpphone').focus();
          return false;
        }

        else {
        	return true;
        }
      });
    });
    </script>

    <script type="text/javascript">
      $(document).ready(function(){
        $("input[type='radio']").change(function(){
          if($(this).val()=="Tax Exempt"){
            $("#exmrsn").attr("required",true);
            $("#showReason").show();
          }
          else {
            $("#showReason").hide();
          }
          });
      });
    </script>
<script type="text/javascript">
$(document).ready(function() {
    var max_fields      = 7; //Maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap"); //Fields wrapper
    var add_button      = $(".add_field_button"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
           $(wrapper).append('<div class="col-lg-12" id="append"> <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">   <div class="form-group">        <input type="text" class="form-control" name="other_name[]" id="other_name"  placeholder="Enter Name" autocomplete="off"> </div>   </div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"> <input type="file" class="form-control" name="other_attach[]" id="other_attach" placeholder="Mention GSTIN/UIN" autocomplete="off"></div></div><button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button> </div>'); //add input box
    } 
    
    
    });
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append').remove(); x--;
    })
});
</script>  
    <script>

      function getShipDtls() {

        var bilattn = document.getElementById("bilattn");
        var shpattn = document.getElementById("shpattn");
        var attn = bilattn.value;
        shpattn.value = attn;

        var bilcntry = document.getElementById("bilcntry");
        var shpcntry = document.getElementById("shpcntry");
        var cntry = bilcntry.value;
        shpcntry.value = cntry;

        var biladd = document.getElementById("biladd");
        var shpadd = document.getElementById("shpadd");
        var addrs = biladd.value;
        shpadd.value = addrs;

        var bilcity = document.getElementById("bilcity");
        var shpcity = document.getElementById("shpcity");
        var city = bilcity.value;
        shpcity.value = city;

        var bilstate = document.getElementById("bilstate");
        var shpstate = document.getElementById("shpstate");
        var state = bilstate.value;
        shpstate.value = state;

        var bilzip = document.getElementById("bilzip");
        var shpzip = document.getElementById("shpzip");
        var zip = bilzip.value;
        shpzip.value = zip;

        var bilphone = document.getElementById("bilphone");
        var shpphone = document.getElementById("shpphone");
        var phone = bilphone.value;
        shpphone.value = phone;

        var bilfax = document.getElementById("bilfax");
        var shpfax = document.getElementById("shpfax");
        var fax = bilfax.value;
        shpfax.value = fax;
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

      <div id="page-wrapper">
				<div class="row">
          <div class="col-lg-12">
            <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Customer Details"; } else { echo "Add Customer Details" ;} ?></h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
			  <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->  
  				<span style="float:right;">
  					<button onClick='javascript:location.href="mngcustomer.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
  				</span>					
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
				    <fieldset>
              <legend><h5><b>&nbsp;</b></h5></legend>	
               <div class="row" style="margin-left: 10px;">
                <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                  <div class="form-group">
                    <label for="cstmrtype">Type </label><br>
                     <select class="form-control " name="group_type" readonly>
                      <?php
                        $plcqr = mysqli_query($con, "SELECT * FROM `fin_grouping_type` WHERE `status`='1' and id='5'");
                        while ($fthplc = mysqli_fetch_object($plcqr)) {
                          $select='';
                          if ($row->group_type == $fthplc->id) {
                             $select='selected';
                          }
                          echo "<option value='".$fthplc->id."'".$select.">".$fthplc->typenm."</option>";
                        }
                      ?>
                    </select>
                   
                  </div>
                </div>
                <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                  <div class="form-group">
                    <label for="cstmrtype"> SubType</label><br>
                   <select class="form-control " name="group_subtype" id="group_subtype">
                      <option value="">--- Select ---</option>
                      <?php
                        $plcqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `undergrp`='Type' and `grptypnm`='5' and  `status`='1'");
                        while ($fthplc = mysqli_fetch_object($plcqr)) {
                           $select='';
                           if ($row->group_subtype == $fthplc->id) {
                             $select='selected';
                          }
                          echo "<option value='".$fthplc->id."'".$select.">".$fthplc->subtypenm."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
              </div>
				      <div class="row" style="margin-left: 10px;">
                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                  <div class="form-group">
                    <label for="cstmrtype">Customer Type</label><br>
                    <input type="radio" name="cstmrtype" id="cstmrtype" value="Business"
                      <?php
                        if (isset($_GET['id'])) {
                          if ($row->cstmrtype == "Business") {
                            echo "checked";
                          }
                        } else { echo "checked"; }
                      ?>> Business &nbsp; &nbsp;
                    <input type="radio" name="cstmrtype" id="cstmrtype" value="Individual"
                      <?php
                        if (isset($_GET['id'])) {
                          if ($row->cstmrtype == "Individual") {
                            echo "checked";
                          }
                        }
                      ?>> Individual
                  </div>
                </div>
              </div>
              <div class="row" style="margin-left: 10px;">
                <div class="col-lg-5">
                  <div class="form-group">
                    <label for="prmcontact">Primary Contact</label><br>
                    <div class="row">
                      <?php
                        if (isset($_GET['id'])) {
                          $contnm = $row->prmcontnm;
                          $fnm = explode(". ", $contnm);
                        }
                      ?>
                      <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                        <select class="form-control" name="salutation" id="salutation">
                          <?php 
                            if (isset($_GET['id'])) {
                              echo "<option value='".$fnm[0]."."."'>".$fnm[0]."."."</option>";
                            }
                          ?>
                          <option value="">Salutation</option>
                          <option value="Mr.">Mr.</option>
                          <option value="Mrs.">Mrs.</option>
                          <option value="Ms.">Ms.</option>
                          <option value="Miss.">Miss.</option>
                          <option value="Dr.">Dr.</option>
                        </select>
                      </div>
                      <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                        <input type="text" class="form-control" name="prmcontact" id="prmcontact" placeholder="Name of The Customer" value="<?php if (isset($_GET['id'])) { echo $fnm[1]; } ?>" autocomplete="off" style="margin-left: -25px;">
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="companynm">Company Name</label><br>
                    <input type="text" class="form-control" name="companynm" id="companynm" value="<?php if (isset($_GET['id'])) { echo $row->companynm; } ?>" placeholder="Name of The Company" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3 ">
                  <div class="form-group">
                    <label for="cusmail">Customer Email</label><br>
                    <input type="email" class="form-control" name="cusmail" id="cusmail" value="<?php if (isset($_GET['id'])) { echo $row->cusmail; } ?>" placeholder="Mail ID of The Customer" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-4 ">
                  <div class="form-group">
                    <label for="cusphone">Customer Phone</label><br>
                    <div class="row">
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                        <input type="text" class="form-control" name="workph" id="workph" value="<?php if (isset($_GET['id'])) { echo $row->workph; } ?>" placeholder="Work Phone" autocomplete="off">
                      </div>
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="margin-left: -20px;">
                        <input type="text" class="form-control" name="mobileno" id="mobileno" value="<?php if (isset($_GET['id'])) { echo $row->mobileno; } ?>" placeholder="Mobile" autocomplete="off">
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-2 ">
                  <div class="form-group">
                    <label for="dsgntn">Designation</label><br>
                    <input type="text" class="form-control" name="dsgntn" id="dsgntn" value="<?php if (isset($_GET['id'])) { echo $row->dsgntn; } ?>" placeholder="Mention Designation" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="dprtmnt">Department</label><br>
                    <input type="text" class="form-control" name="dprtmnt" id="dprtmnt" value="<?php if (isset($_GET['id'])) { echo $row->dprtmnt; } ?>" placeholder="Department Name" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="website">Website</label><br>
                    <input type="text" class="form-control" name="website" id="website" value="<?php if (isset($_GET['id'])) { echo $row->website; } ?>" placeholder="www.websitename.com" autocomplete="off">
                  </div>
                </div>

                <div class="col-lg-12" style="margin-top: 10px;">
                  <div class="panel panel-default" style="overflow: auto;">
                    <!-- <div class="panel-heading">
                      Basic Tabs
                    </div> -->
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                      <!-- Nav tabs -->
                      <ul class="nav nav-tabs">
                        <li class="active"><a href="#othrdtls" data-toggle="tab">Other Details</a></li>
                        <li><a href="#address" data-toggle="tab" id="addrs">Address</a></li>
                        <!-- <li><a href="#contacts" data-toggle="tab">Contact Persons</a></li> -->
                      </ul>

                      <!-- Tab panes -->
                      <div class="tab-content">
                        <div class="tab-pane fade in active" id="othrdtls">
                          <div class="othrcontent" style="margin-top: 10px;">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                              <div class="form-group">
                                <label for="gsttreat">GST Treatment</label><br>
                                <select class="form-control" name="gsttreat" id="gsttreat">
                                  <?php
                                    if (isset($_GET['id'])) {
                                      echo "<option value='".$row->gsttreat."'>".$row->gsttreat."</option>";
                                    }
                                  ?>
                                  <option value="">--- Select ---</option>
                                  <option value="Registered Business - Regular">Registered Business - Regular</option>
                                  <option value="Registered Business - Composition">Registered Business - Composition</option>
                                  <option value="Unregistered Business">Unregistered Business</option>
                                  <option value="Consumer">Consumer</option>
                                  <option value="Overseas">Overseas</option>
                                  <option value="Special Economic Zone">Special Economic Zone</option>
                                  <option value="Deemed Export">Deemed Export</option>
                                </select>
                              </div>
                            </div>
                             <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                              <div class="form-group">
                                <label for="supplyplace">Place Of Supply</label><br>
                                <select class="form-control selectized" name="supplyplace" id="supplyplace">
                                  <?php
                                    if (isset($_GET['id'])) {
                                      $stid = $row->supplyplace;
                                      $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
                                      $fthst = mysqli_fetch_object($splyqr);
                                      echo "<option value='".$fthst->id."'>".$fthst->sname."</option>";
                                    }
                                  ?>
                                  <option value="">--- Select ---</option>
                                  <?php
                                    $plcqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");
                                    while ($fthplc = mysqli_fetch_object($plcqr)) {
                                      echo "<option value='".$fthplc->id."'>".$fthplc->sname."</option>";
                                    }
                                  ?>
                                </select>
                              </div>
                            </div>
                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                              <div class="form-group">
                                <label for="taxprefer">Tax Preference</label><br>
                                <input type="radio" name="taxprefer" id="taxprefer" value="Taxable" 
                                <?php 
                                  if (isset($_GET['id'])) {
                                    if ($row->taxprefer == "Taxable") {
                                      echo "checked";
                                    }
                                  } else { echo "checked"; }
                                ?>> Taxable &nbsp; &nbsp;
                                <input type="radio" name="taxprefer" id="taxprefer" value="Tax Exempt"
                                <?php 
                                  if (isset($_GET['id'])) {
                                    if ($row->taxprefer == "Tax Exempt") {
                                      echo "checked";
                                    }
                                  }
                                ?>> Tax Exempt
                              </div>
                            </div>
                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12" id="showReason" style="
                            <?php
                              if (isset($_GET['id'])) {
                                if ($row->taxprefer == "Taxable") {
                                  echo "display: none;";
                                }
                              } else { echo "display: none;"; }
                            ?>">
                              <div class="form-group">
                                <label for="exmrsn">Exemption Reason</label><br>
                                <input type="text" class="form-control" name="exmrsn" id="exmrsn" value="<?php if (isset($_GET['id'])) { echo $row->exmrsn; } ?>" placeholder="Reason for Excluding This Contact From GST" autocomplete="off">
                              </div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                              <div class="form-group">
                                <label for="gstin">GSTIN / UIN</label><br>
                                <input type="text" class="form-control" name="gstin" id="gstin" value="<?php if (isset($_GET['id'])) { echo $row->gstin; } ?>" placeholder="Mention GSTIN/UIN" autocomplete="off" onblur="Checkgstin();">
                                <input type="hidden" name="gstinval" id="gstinval" value="">
                              </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                              <div class="form-group">
                                <label for="gstin_attach">GSTIN Attachment</label><br>
                                <input type="file" class="form-control" name="gstin_attach" id="gstin_attach" value="<?php if (isset($_GET['id'])) { echo $row->gstin_attach; } ?>" placeholder="Mention GSTIN/UIN" autocomplete="off">
                                <?php if(isset($_GET['id'])) {?>
                                  <br>
                                  <span><a href="customer_attach/<?php echo $row->gstin_attach;  ?>" target="_blank"><?php echo $row->gstin_attach;  ?></a></span>
                                <?php } ?>
                              </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                              <div class="form-group">
                                <label for="pan">PAN</label><br>
                                <input type="text" class="form-control" name="pan" id="pan" value="<?php if (isset($_GET['id'])) { echo $row->pan; } ?>" placeholder="Provide PAN" autocomplete="off">
                              </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                              <div class="form-group">
                                <label for="pan_attach">Pan Attachment</label><br>
                                <input type="file" class="form-control" name="pan_attach" id="pan_attach" value="<?php if (isset($_GET['id'])) { echo $row->pan_attach; } ?>" placeholder="Mention GSTIN/UIN" autocomplete="off">
                                 <?php if(isset($_GET['id'])) {?>
                                  <br>
                                  <span><a href="customer_attach/<?php echo $row->pan_attach;  ?>" target="_blank"><?php echo $row->pan_attach;  ?></a></span>
                                <?php } ?>
                              </div>
                            </div>
                            <div class="input_fields_wrap">
                            <div  class="col-lg-12">
                              <?php if(isset($_GET['id'])){ 
                                $attachother = mysqli_query($con, "SELECT * FROM `fin_customer_otherdocs` WHERE `status`='1' and customer_id='".$_GET['id']."'");
                        while ($fthother = mysqli_fetch_object($attachother)) {
                                ?>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                  <div class="form-group">
                                    <label for="other_name">Other</label><br>
                                    <input type="text" class="form-control" name="other_name[]" id="other_name" value="<?php if (isset($_GET['id'])) { echo $fthother->document_name; } ?>" placeholder="Enter Attachment Name" autocomplete="off">
                                  </div>
                                </div>
                            
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                  <div class="form-group">
                                    <label for="other_attach">Other Attachment</label><br>
                                    <input type="file" class="form-control" name="other_attach[]" id="other_attach" value="<?php if (isset($_GET['id'])) { echo $fthother->doc_attach; } ?>" placeholder="Mention GSTIN/UIN" autocomplete="off">
                                     <?php if(isset($_GET['id'])) {?>
                                  <br>
                                  <span><a href="customer_attach/<?php echo $fthother->doc_attach;  ?>" target="_blank"><?php echo $fthother->doc_attach;  ?></a></span>
                                <?php } ?>
                                    <input type="hidden" name="othrattach_id[]" value="<?php if (isset($_GET['id'])) { echo $fthother->id; } ?>">
                                  </div>
                                </div>
                                <div class="clearfix"></div>
                              <?php } }?>
                               
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                  <div class="form-group">
                                    <label for="other_name">Other</label><br>
                                    <input type="text" class="form-control" name="other_name[]" id="other_name"  placeholder="Enter Attachment Name" autocomplete="off">
                                  </div>
                                </div>
                            
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                  <div class="form-group">
                                    <label for="other_attach">Other Attachment</label><br>
                                    <input type="file" class="form-control" name="other_attach[]" id="other_attach"  placeholder="Mention GSTIN/UIN" autocomplete="off">

                                  </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                  <div class="form-group">
                                    <label for="other">&nbsp;</label>
                                    <button type="button" class="btn btn-primary btn-xs add_field_button" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                  </div>
                                </div>
                              
                             </div>
                           </div>
                           
                          </div>
                        </div>

                        <div class="tab-pane fade" id="address">
                          <div class="adrs" style="margin-top: 10px;">
                            <div class="row">
                              <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                <h5><strong style="text-decoration: underline;">BILLING ADDRESS</strong></h5>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="bilattn">Attention</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input class="form-control" type="text" name="bilattn" id="bilattn" value="<?php if (isset($_GET['id'])) { echo $row->bilattn; } ?>" placeholder="Billing Attention" autocomplete="off">
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="bilcntry">Country</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <select class="form-control" name="bilcntry" id="bilcntry">
                                      <?php
                                        if (isset($_GET['id'])) {
                                          echo "<option value='".$row->bilcntry."'>".$row->bilcntry."</option>";
                                        }
                                      ?>
                                      <option value="">Select</option>
                                      <option value="India">India</option>
                                      <option value="Myanmar (Burma)">Myanmar (Burma)</option>
                                      <option value="Sri Lanka">Sri Lanka</option>
                                      <option value="Bangladesh">Bangladesh</option>
                                      <option value="Thailand">Thailand</option>
                                    </select>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="biladd">Address</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <textarea class="form-control" name="biladd" id="biladd" rows="3" placeholder="Billing Address Details" autocomplete="off" style="resize: none;"><?php if (isset($_GET['id'])) { echo $row->biladd; } ?></textarea>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="bilcity">City</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input class="form-control" type="text" name="bilcity" id="bilcity" value="<?php if (isset($_GET['id'])) { echo $row-> bilcity; } ?>" placeholder="Name of The City" autocomplete="off">
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="bilstate">State</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <select class="form-control" name="bilstate" id="bilstate">
                                      <?php
                                        $blstid = $row->bilstate;
                                        $sqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$blstid'");
                                        $fst = mysqli_fetch_object($sqr);
                                        echo "<option value='".$fst->id."'>".$fst->sname."</option>";
                                      ?>
                                      <option value="">Select</option>
                                      <?php
                                        $sqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");
                                        while ($fthst = mysqli_fetch_object($sqr)) {
                                          echo "<option value='".$fthst->id."'>".$fthst->sname."</option>";
                                        }
                                      ?>
                                    </select>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="bilzip">Zip Code</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input type="text" class="form-control" name="bilzip" id="bilzip" value="<?php if (isset($_GET['id'])) { echo $row->bilzip; } ?>" placeholder="Enter ZIP" autocomplete="off">
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="bilphone">Phone</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input type="text" class="form-control" name="bilphone" id="bilphone" value="<?php if (isset($_GET['id'])) { echo $row->bilphone; } ?>" placeholder="Provide Phone Number" autocomplete="off">
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="bilfax">Fax</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input type="text" class="form-control" name="bilfax" id="bilfax" value="<?php if (isset($_GET['id'])) { echo $row->bilfax; } ?>" placeholder="Fax Number If Any" autocomplete="off">
                                  </div>
                                </div>
                              </div>
                              <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                <div class="row">
                                  <div class="col-lg-6">
                                    <h5><strong style="text-decoration: underline;">SHIPPING ADDRESS</strong></h5>
                                  </div>
                                  <div class="col-lg-6">
                                    <input type="button" class="btn btn-info" name="copybildtls" id="copybildtls" value="▼ Copy Billing Address" onClick="getShipDtls();">
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="shpattn">Attention</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input class="form-control" type="text" name="shpattn" id="shpattn" value="<?php if (isset($_GET['id'])) { echo $row->shpattn; } ?>" placeholder="Shipping Attention" autocomplete="off">
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="shpcntry">Country</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <select class="form-control" name="shpcntry" id="shpcntry">
                                      <?php
                                        if (isset($_GET['id'])) {
                                          echo "<option value='".$row->shpcntry."'>".$row->shpcntry."</option>";
                                        }
                                      ?>
                                      <option value="">Select</option>
                                      <option value="India">India</option>
                                      <option value="Myanmar (Burma)">Myanmar (Burma)</option>
                                      <option value="Sri Lanka">Sri Lanka</option>
                                      <option value="Bangladesh">Bangladesh</option>
                                      <option value="Thailand">Thailand</option>
                                    </select>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="shpadd">Address</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <textarea class="form-control" name="shpadd" id="shpadd" rows="3" placeholder="Shipping Address Details" autocomplete="off" style="resize: none;"><?php if (isset($_GET['id'])) { echo $row->shpadd; } ?></textarea>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="shpcity">City</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input class="form-control" type="text" name="shpcity" id="shpcity" value="<?php if (isset($_GET['id'])) { echo $row->shpcity; } ?>" placeholder="Name of The City" autocomplete="off">
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="shpstate">State</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <select class="form-control" name="shpstate" id="shpstate">
                                      <?php
                                        $sid = $row->shpstate;
                                        $stateqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$sid'");
                                        $fhst = mysqli_fetch_object($stateqr);

                                        echo "<option value='".$fhst->id."'>".$fhst->sname."</option>";
                                      ?>
                                      <option value="">Select</option>
                                      <?php
                                        $sqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");
                                        while ($fthst = mysqli_fetch_object($sqr)) {
                                          echo "<option value='".$fthst->id."'>".$fthst->sname."</option>";
                                        }
                                      ?>
                                    </select>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="shpzip">Zip Code</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input type="text" class="form-control" name="shpzip" id="shpzip" value="<?php if (isset($_GET['id'])) { echo $row->shpzip; } ?>" placeholder="Enter ZIP" autocomplete="off">
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="shpphone">Phone</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input type="text" class="form-control" name="shpphone" id="shpphone" value="<?php if (isset($_GET['id'])) { echo $row->shpphone; } ?>" placeholder="Provide Phone Number" autocomplete="off">
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="shpfax">Fax</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input type="text" class="form-control" name="shpfax" id="shpfax" value="<?php if (isset($_GET['id'])) { echo $row->shpfax; } ?>" placeholder="Fax Number If Any" autocomplete="off">
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>

                        <!-- <div class="tab-pane fade" id="contacts">
                          <div class="conts" style="margin-top: 10px;">
                            <div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
                              <div class="form-group">
                                <label for="contnm">Contact Person Name</label><br>
                                <div class="row">
                                  <?php
                                    if (isset($_GET['id'])) {
                                      $conp = $row->conprsnm;
                                      $cpnm = explode(". ", $conp);
                                    }
                                  ?>
                                  <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <select class="form-control" name="contsalute" id="contsalute">
                                      <?php
                                        if (isset($_GET['id'])) {
                                          echo "<option value='".$cpnm[0]."."."'>".$cpnm[0]."."."</option>";
                                        }
                                      ?>
                                      <option value="">Salutation</option>
                                      <option value="Mr.">Mr.</option>
                                      <option value="Mrs.">Mrs.</option>
                                      <option value="Ms.">Ms.</option>
                                      <option value="Miss.">Miss.</option>
                                      <option value="Dr.">Dr.</option>
                                    </select>
                                  </div>
                                  <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                                    <input type="text" class="form-control" name="contnm" id="contnm" value="<?php if (isset($_GET['id'])) { echo $cpnm[1]; } ?>" placeholder="Name of The Contact Person" autocomplete="off" style="margin-left: -25px;">
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                              <div class="form-group">
                                <label for="contmail">Email Address</label>
                                <input type="email" class="form-control" name="contmail" id="contmail" value="<?php if (isset($_GET['id'])) { echo $row->contmail; } ?>" placeholder="contact@mail.com" autocomplete="off">
                              </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                              <div class="form-group">
                                <label for="contphn">Work Phone</label>
                                <input type="text" class="form-control" name="contphn" id="contphn" value="<?php if (isset($_GET['id'])) { echo $row->contphn; } ?>" placeholder="Provide Work Phone Number" autocomplete="off">
                              </div>
                            </div>
                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
                              <div class="form-group">
                                <label for="contmob">Mobile</label>
                                <input type="text" class="form-control" name="contmob" id="contmob" value="<?php if (isset($_GET['id'])) { echo $row->contmob; } ?>" placeholder="Mobile Number" autocomplete="off">
                              </div>
                            </div>
                          </div>
                        </div> -->
                      </div>
                    </div>
                    <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
                </div>
                <!-- /.col-lg-6 -->

                <div class="col-lg-12">	
                  <div class="form-group">
    						    <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upcstmrsbmt"; } else { echo "cstmrsbmt" ;} ?>" id="cstmrsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
    				      </div>
                </div>
				      </div>
				    </fieldset> 
					</form>
				
				  <p style="padding-top:20px;">&nbsp;</p>
							
        <!-- //Body Ends Here -->    	
        </div>
        <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
    <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->
       

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>
   <script type="text/javascript">
  $(document).ready(function () {
      $('#supplyplace').selectize({
          sortField: 'text'
      });
  });
  function Checkgstin()
     {
         var gstin = $('#gstin').val();

        if(gstin != "") {
          $.ajax({
            url:"checkgstinno.php",
            data:{gstin:gstin},
            type:'POST',

            success:function(response) {

              $('#gstinval').val(response);


            }

          });

        } 
        
     }
</script> 

  </body>
</html>
