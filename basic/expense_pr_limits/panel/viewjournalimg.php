<?php require_once('../../config.php'); ?>
<?php 
$id = $_GET['id'];
$nmg = $_GET['nmg'];
$imgid = $_GET['imgid'];
if ($nmg=="new") {
  $query = mysqli_query($con,"SELECT * FROM `exp_journal_attachment` WHERE `id`='$id'");
  $fetch = mysqli_fetch_object($query);
  $image = $fetch->attachment;
}else{
  $query = mysqli_query($con,"SELECT id,attachment FROM exp_journal_expenditure WHERE id='$id'");
  $fetch = mysqli_fetch_object($query);
  $image = $fetch->attachment;
}
?>
<!DOCTYPE html>
<html lang="en">
   <head>
       <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Expenses : Suryam Group</title>

      <!-- Bootstrap Core CSS -->
      <link href="../../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../../css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
       <!-- Timeline CSS -->
      <link href="../../css/timeline.css" rel="stylesheet">

      <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- HTML5 Shim AND Respond.js IE8 support of HTML5 elements AND media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
      <![endif]-->    
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="images/favicon.png"/>
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!-- image rotate and zoom in zoom out -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
      <link href="https://www.jqueryscript.net/css/jquerysctipttop.css" rel="stylesheet" type="text/css">
      <link rel="preconnect" href="https://fonts.gstatic.com">
      <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->     
      <script src="../../js/startmin.js"></script>
            <script type="text/javascript" src="../../js/ezoom.js"></script>
  <script type="text/javascript">
    $(document).ready(function(){

      ezoom.onInit($('#imgDiv img'), {
        hideControlBtn: false,
        onClose: function (result) {
          console.log(result);
        },
        onRotate: function (result) {
          console.log(result);
        },
      });

    });
  </script>
      <!-- image rotate and zoom in zoom out -->
   </head>
   <body>
    <div style="text-align-last: center;">
      <?php 
      $path = $image;
      $extension = pathinfo($path, PATHINFO_EXTENSION);
      if ($extension=='pdf' || $extension=='xlsx' || $extension=='csv' || $extension=='docs') { ?>
        <embed src="uploads/exp_journal/<?php echo $image; ?>" style="width:900px; height:900px;padding-left:20px;">
      <?php }else{ ?>
        <div id="imgDiv">
          <img src="uploads/exp_journal/<?php echo $image; ?>" style="width:900px; height:900px;padding-left:20px;" />
        </div>
      <?php } ?>
    </div>
     
   </body>
</html>