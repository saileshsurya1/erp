<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['typesbmt'])) // Add query
{   
    $headid = mysqli_real_escape_string($con, $_POST['headid']);
    $groupid = mysqli_real_escape_string($con, $_POST['groupid']);
    $subgrpid = mysqli_real_escape_string($con, $_POST['subgrpid']);
    $typenm = mysqli_real_escape_string($con, $_POST['typenm']);
    $checkheadqry=mysqli_query($con,"SELECT count(id) AS cnt FROM fin_grouping_type WHERE typenm='$typenm'");
    $checkheadrec=$checkheadqry->fetch_assoc();
    $cnt=$checkheadrec['cnt'];
    if($cnt==0){
        $empid = $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');
        $sql = mysqli_query($con , "INSERT INTO `fin_grouping_type` (`headid`, `groupid`, `subgrpid`, `typenm`, `created_by`, `created_on`, `status`) VALUES ('$headid', '$groupid', '$subgrpid', '$typenm', '$empid', '$created_on', '1')");
        if($sql) { echo"<script>alert('Type Name Added Successfully.');window.location.replace('mngtype.php');</script>"; }
        else{ echo"<script>alert('! Failed to Add Type.');</script>"; }
    }else{ echo"<script>alert('! Failed to Add Type. Type Name already exist.');</script>"; }
}

if(isset($_POST['uptypesbmt'])) // Update query
{
    $id = $_GET['id'];
    $headid = mysqli_real_escape_string($con, $_POST['headid']);
    $groupid = mysqli_real_escape_string($con, $_POST['groupid']);
    $subgrpid = mysqli_real_escape_string($con, $_POST['subgrpid']);
    $typenm = mysqli_real_escape_string($con, $_POST['typenm']);
    $checkheadqry=mysqli_query($con,"SELECT count(id) AS cnt FROM fin_grouping_type WHERE typenm='$typenm' AND id!=$id");
    $checkheadrec=$checkheadqry->fetch_assoc();
    $cnt=$checkheadrec['cnt'];
    if($cnt==0){
        $upsql = mysqli_query($con, "UPDATE `fin_grouping_type` SET `headid`='$headid', `groupid`='$groupid', `subgrpid`='$subgrpid', `typenm`='$typenm' WHERE `id`='$id'");
        if($upsql) { echo"<script>alert('Type Name Updated Successfully.');window.location.replace('mngtype.php');</script>"; }
        else{ echo"<script>alert('! Failed to Update Type.');</script>"; }
    }else{ echo"<script>alert('! Failed to Update Type. Type Name already exist.');</script>"; }
}

if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_grouping_type` WHERE `id`='$id'");
    $row = mysqli_fetch_object($fetch);
}

$fetch2 = mysqli_query($con,"SELECT typenm FROM `fin_grouping_type`");
while($row2 = mysqli_fetch_assoc($fetch2)){
  $typenmarray[]=ucwords(strtolower($row2['typenm']));
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['id'])) { echo "Update Type Details"; } else { echo "Add Type Details" ;} ?> : Suryam Group</title>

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

    <!-- autocomplete -->
        <style type="text/css">
            .autocomplete {
              position: relative;
              display: inline-block;
            }
            .autocomplete-items {
              position: absolute;
              border: 1px solid #d4d4d4;
              border-bottom: none;
              border-top: none;
              z-index: 99;
              /*position the autocomplete items to be the same width as the container:*/
              top: 100%;
              left: 0;
              right: 0;
            }

            .autocomplete-items div {
              padding: 10px;
              cursor: pointer;
              background-color: #fff; 
              border-bottom: 1px solid #d4d4d4; 
            }

            /*when hovering an item:*/
            .autocomplete-items div:hover {
              background-color: #e9e9e9; 
            }

            /*when navigating through the items using the arrow keys:*/
            .autocomplete-active {
              background-color: DodgerBlue !important; 
              color: #ffffff; 
            }
        </style>
    <!-- autocomplete -->

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <!-- <script src="../js/bootstrap.min.js"></script> -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- DATETIMEPICKER CDNs -->
		
		<link rel="shortcut icon" href="../images/favicon.png" />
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
    $("#typesbmt").click(function(){
        var headid = $("#headid").val();
        var groupid = $("#groupid").val();
        var subgrpid = $("#subgrpid").val();
        var typenm = $("#typenm").val();

        if(headid ==''){
            $("#errormsg").html("! Head Name is Mandatory");
            $("#errordiv").show().delay(6000).fadeOut();
            $("#headid").focus();
            return false;
        }else if(groupid ==''){
            $("#errormsg").html("! Group Name is Mandatory");
            $("#errordiv").show().delay(6000).fadeOut();
            $("#groupid").focus();
            return false;
        }else if(subgrpid ==''){
            $("#errormsg").html("! Sub Group Name is Mandatory");
            $("#errordiv").show().delay(6000).fadeOut();
            $("#subgrpid").focus();
            return false;
        }else if(typenm ==''){
            $("#errormsg").html("! Type Name is Mandatory");
            $("#errordiv").show().delay(6000).fadeOut();
            $("#typenm").focus();
            return false;
        }else {
            return true;
        }
    });
});

</script>

<script type="text/javascript">
  $(document).ready(function() {
    $("#headid").change(function() {
      var hdid = $(this).val();
      
      if(hdid != '') {
        $.ajax({
          url:"get_groups.php",
          data:{headid:hdid},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#groupid").html(resp);
          }
        });
      }
      else {
        $("#groupid").html('<option value="">Select A Valid Head</option>');
      }
    });
  });
</script>

<script type="text/javascript">
  $(document).ready(function() {
    $("#groupid").change(function() {
      var grpid = $(this).val();
      
      if(grpid != '') {
        $.ajax({
          url:"get_subgroups.php",
          data:{groupid:grpid},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#subgrpid").html(resp);
          }
        });
      }
      else {
        $("#subgrpid").html('<option value="">Select A Valid Group</option>');
      }
    });
  });
</script>

<!-- Script for DateTimepickers -->
<script>
  $(function () {
    $('#datetimepicker1,#datetimepicker2').datetimepicker({
      format:'YYYY-MM-DD',
    });
  });
</script>
<!-- End of Script for DateTimepickers -->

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
                <div class="col-md-10">
                    <h4 class="page-header"><b><?php if(isset($_GET['id'])){ echo"Update Type"; }else{ echo"Add Type"; } ?></b></h4>
                </div>
                <div class="col-md-2" style="padding-top: 35px;" align="right">
                    <a class="btn btn-primary" href="mngtype.php" style="font-weight: 600;">Manage Type</a>
                </div>
            </div>

            <!-- /.row -->
            <div class="row" style="margin: auto;">
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
    			  <form name="form" method="post" class="forms-sample" style="margin-top: 20px;">
  				    <fieldset>
                <!-- <legend><h5><b style="color: #752c2c;">Details:</b></h5></legend>	  -->
  			        <div class="row">
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="headid">Select Head</label>
                      <select class="form-control" name="headid" id="headid">
                      <?php
                        if (isset($_GET['id'])) {
                          $hid = $row->headid;
                          $gethead = mysqli_query($con, "SELECT * FROM `fin_grouping_head` WHERE `id`='$hid'");
                          $gthd = mysqli_fetch_object($gethead);
                          echo "<option value='$gthd->id'>".$gthd->headnm."</option>";
                        }
                      ?>
                        <option value="">--- Select The Head Name ---</option>
                      <?php
                        $hdqr = mysqli_query($con, "SELECT * FROM `fin_grouping_head` WHERE `status`='1'");
                        while ($fthhead = mysqli_fetch_object($hdqr)) {
                          echo "<option value='".$fthhead->id."'>".$fthhead->headnm."</option>";
                        }
                      ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="groupid">Select Group</label>
                      <select class="form-control" name="groupid" id="groupid">
                      <?php
                        if (isset($_GET['id'])) {
                          $grid = $row->groupid;
                          $getgroup = mysqli_query($con, "SELECT * FROM `fin_grouping_group` WHERE `id`='$grid'");
                          $gtgrp = mysqli_fetch_object($getgroup);
                          echo "<option value='$gtgrp->id'>".$gtgrp->groupnm."</option>";
                        }
                      ?>
                        <option value="">--- Select The Group Name ---</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="subgrpid">Select Sub Group</label>
                      <select class="form-control" name="subgrpid" id="subgrpid">
                      <?php
                        if (isset($_GET['id'])) {
                          $sbgrid = $row->subgrpid;
                          $getsbgrp = mysqli_query($con, "SELECT * FROM `fin_grouping_subgroup` WHERE `id`='$sbgrid'");
                          $gtsbgrp = mysqli_fetch_object($getsbgrp);
                          echo "<option value='$gtsbgrp->id'>".$gtsbgrp->subgrpnm."</option>";
                        }
                      ?>
                        <option value="">--- Select Sub Group ---</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group autocomplete" style="width:100%;">
                      <label for="typenm">Type Name</label>
                      <input type="text" class="form-control" name="typenm" id="typenm" value="<?php if(isset($_GET['id'])) { echo $row->typenm; } ?>" placeholder="Mention The Type Name" autocomplete="off">
                    </div>
                  </div>

                    <div class="col-lg-11">
                        <div id="errordiv" style="display:none;margin-top:27px;" align="center">
                            <strong style="color:red" id="errormsg"></strong>
                        </div>
                    </div>
                    <div class="col-lg-1" align="right">    
                        <div class="form-group">
                            <input type="submit" name="<?php if(isset($_GET['id'])) { echo "uptypesbmt"; } else { echo "typesbmt" ;} ?>" id="typesbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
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

      <!-- Autocomplete -->
          <script type="text/javascript">
              function autocomplete(inp, arr) {
                /*the autocomplete function takes two arguments,
                the text field element and an array of possible autocompleted values:*/
                var currentFocus;
                /*execute a function when someone writes in the text field:*/
                inp.addEventListener("input", function(e) {
                    var a, b, i, val = this.value;
                    /*close any already open lists of autocompleted values*/
                    closeAllLists();
                    if (!val) { return false;}
                    currentFocus = -1;
                    /*create a DIV element that will contain the items (values):*/
                    a = document.createElement("DIV");
                    a.setAttribute("id", this.id + "autocomplete-list");
                    a.setAttribute("class", "autocomplete-items");
                    /*append the DIV element as a child of the autocomplete container:*/
                    this.parentNode.appendChild(a);
                    /*for each item in the array...*/
                    for (i = 0; i < arr.length; i++) {
                      /*check if the item starts with the same letters as the text field value:*/
                      if (arr[i].substr(0, val.length).toUpperCase() == val.toUpperCase()) {
                        /*create a DIV element for each matching element:*/
                        b = document.createElement("DIV");
                        /*make the matching letters bold:*/
                        b.innerHTML = "<strong>" + arr[i].substr(0, val.length) + "</strong>";
                        b.innerHTML += arr[i].substr(val.length);
                        /*insert a input field that will hold the current array item's value:*/
                        b.innerHTML += "<input type='hidden' value='" + arr[i] + "'>";
                        /*execute a function when someone clicks on the item value (DIV element):*/
                        b.addEventListener("click", function(e) {
                            /*insert the value for the autocomplete text field:*/
                            inp.value = this.getElementsByTagName("input")[0].value;
                            /*close the list of autocompleted values,
                            (or any other open lists of autocompleted values:*/
                            closeAllLists();
                        });
                        a.appendChild(b);
                      }
                    }
                });
                /*execute a function presses a key on the keyboard:*/
                inp.addEventListener("keydown", function(e) {
                    var x = document.getElementById(this.id + "autocomplete-list");
                    if (x) x = x.getElementsByTagName("div");
                    if (e.keyCode == 40) {
                      /*If the arrow DOWN key is pressed,
                      increase the currentFocus variable:*/
                      currentFocus++;
                      /*and and make the current item more visible:*/
                      addActive(x);
                    } else if (e.keyCode == 38) { //up
                      /*If the arrow UP key is pressed,
                      decrease the currentFocus variable:*/
                      currentFocus--;
                      /*and and make the current item more visible:*/
                      addActive(x);
                    } else if (e.keyCode == 13) {
                      /*If the ENTER key is pressed, prevent the form from being submitted,*/
                      e.preventDefault();
                      if (currentFocus > -1) {
                        /*and simulate a click on the "active" item:*/
                        if (x) x[currentFocus].click();
                      }
                    }
                });
                function addActive(x) {
                  /*a function to classify an item as "active":*/
                  if (!x) return false;
                  /*start by removing the "active" class on all items:*/
                  removeActive(x);
                  if (currentFocus >= x.length) currentFocus = 0;
                  if (currentFocus < 0) currentFocus = (x.length - 1);
                  /*add class "autocomplete-active":*/
                  x[currentFocus].classList.add("autocomplete-active");
                }
                function removeActive(x) {
                  /*a function to remove the "active" class from all autocomplete items:*/
                  for (var i = 0; i < x.length; i++) {
                    x[i].classList.remove("autocomplete-active");
                  }
                }
                function closeAllLists(elmnt) {
                  /*close all autocomplete lists in the document,
                  except the one passed as an argument:*/
                  var x = document.getElementsByClassName("autocomplete-items");
                  for (var i = 0; i < x.length; i++) {
                    if (elmnt != x[i] && elmnt != inp) {
                      x[i].parentNode.removeChild(x[i]);
                    }
                  }
                }
                /*execute a function when someone clicks in the document:*/
                document.addEventListener("click", function (e) {
                    closeAllLists(e.target);
                });
              }
              var lists =<?php echo json_encode($typenmarray);?>;
              autocomplete(document.getElementById("typenm"), lists);
          </script>        
      <!-- Autocomplete -->

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

  </body>
</html>
