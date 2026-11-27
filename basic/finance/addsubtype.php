<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php if(isset($_POST['sbtypsbmt'])){ //Add   
    $subtypenm = mysqli_real_escape_string($con, $_POST['subtypenm']);
    $undergrp = mysqli_real_escape_string($con, $_POST['undergrp']);
    $grptypnm = mysqli_real_escape_string($con, $_POST['grptypnm']);
    $link = mysqli_real_escape_string($con, $_POST['lnkwith']);

    $checkheadqry=mysqli_query($con,"SELECT count(id) AS cnt FROM fin_grouping_subtype WHERE subtypenm='$subtypenm'");
    $checkheadrec=$checkheadqry->fetch_assoc();
    $cnt=$checkheadrec['cnt'];
    if($cnt==0){
        if ($link == "Indivisual") {
          $lnkwith = $link;
          $col_nm = '';
          $mstr_tbl_id='';
        }
        else {
            $mstr_tbl_id=$link;
            $sql2 = mysqli_query($con, "SELECT master_tbl_name,column_name FROM all_master_tables WHERE id=$mstr_tbl_id");
            while($ress=mysqli_fetch_assoc($sql2)){
                $lnkwith=$ress['master_tbl_name'];
                $col_nm=$ress['column_name'];
            }
        }
        $empid = $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');
        $sql = mysqli_query($con, "INSERT INTO `fin_grouping_subtype` (`subtypenm`, `undergrp`, `grptypnm`, `mstr_tbl_id`, `lnkwith`, `col_nm`, `created_by`, `created_on`, `status`) VALUES ('$subtypenm', '$undergrp', '$grptypnm', '$mstr_tbl_id', '$lnkwith', '$col_nm', '$empid', '$created_on', '1')");
        if($sql) { echo"<script>alert('Sub Type Name Added Successfully.');window.location.replace('mngsubtype.php');</script>"; }
        else{ echo"<script>alert('! Failed to Add Sub Type.');</script>"; }
    }else{ echo"<script>alert('! Failed to Add Sub Type. Sub Type Name already exist.');</script>"; }
}

if(isset($_POST['upsbtypsbmt'])){ //Update
    $id = $_GET['id'];
    $subtypenm = mysqli_real_escape_string($con, $_POST['subtypenm']);
    $undergrp = mysqli_real_escape_string($con, $_POST['undergrp']);
    $grptypnm = mysqli_real_escape_string($con, $_POST['grptypnm']);
    $link = mysqli_real_escape_string($con, $_POST['lnkwith']);

    $checkheadqry=mysqli_query($con,"SELECT count(id) AS cnt FROM fin_grouping_subtype WHERE subtypenm='$subtypenm' AND id!=$id");
    $checkheadrec=$checkheadqry->fetch_assoc();
    $cnt=$checkheadrec['cnt'];
    if($cnt==0){
        if ($link == "Indivisual") {
          $lnkwith = $link;
          $col_nm = '';
          $mstr_tbl_id = '';
        }else {
            $mstr_tbl_id=$link;
            $sql2 = mysqli_query($con, "SELECT master_tbl_name,column_name FROM all_master_tables WHERE id=$mstr_tbl_id");
            while($ress=mysqli_fetch_assoc($sql2)){
                $lnkwith=$ress['master_tbl_name'];
                $col_nm=$ress['column_name'];
            }
        }

        $up="UPDATE `fin_grouping_subtype` SET `subtypenm`='$subtypenm', `undergrp`='$undergrp', `grptypnm`='$grptypnm', `mstr_tbl_id`='$mstr_tbl_id', `lnkwith`='$lnkwith', `col_nm`='$col_nm' WHERE `id`='$id'";
        $upsql = mysqli_query($con, $up);    
        if($upsql) { echo"<script>alert('Sub Type Name Updated Successfully.');window.location.replace('mngsubtype.php');</script>"; }
        else{ echo"<script>alert('! Failed to Update Sub Type.');</script>"; }
    }else{ echo"<script>alert('! Failed to Update Sub Type. Sub Type Name already exist.');</script>"; }
}

if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_grouping_subtype` WHERE `id`='$id'");
    $row = mysqli_fetch_object($fetch);
}

$fetch2 = mysqli_query($con,"SELECT subtypenm FROM `fin_grouping_subtype`");
while($row2 = mysqli_fetch_assoc($fetch2)){
  $subtypenmarray[]=ucwords(strtolower($row2['subtypenm']));
}
 ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['id'])) { echo "Update Sub Type Details"; } else { echo "Add Sub Type Details" ;} ?> : Suryam Group</title>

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
    	
        $("#sbtypsbmt").click(function(){

            var subtypenm = $("#subtypenm").val();
            var undergrp = $("#undergrp").val();
            var grptypnm = $("#grptypnm").val();
            var lnkwith = $("#lnkwith").val();

            if(subtypenm ==''){
                $("#errormsg").html("! Sub Type Name is Mandatory");
                $("#errordiv").show().delay(6000).fadeOut();
                $("#subtypenm").focus();
                return false;
            }else if(undergrp ==''){
                $("#errormsg").html("! Under is Mandatory");
                $("#errordiv").show().delay(6000).fadeOut();
                $("#undergrp").focus();
                return false;
            }else if(grptypnm ==''){
                $("#errormsg").html("! Name is Mandatory");
                $("#errordiv").show().delay(6000).fadeOut();
                $("#grptypnm").focus();
                return false;
            }else if(lnkwith ==''){
                $("#errormsg").html("! Link with is Mandatory");
                $("#errordiv").show().delay(6000).fadeOut();
                $("#lnkwith").focus();
                return false;
            }else {
                return true;
            }
        });
    });

    </script>

    <script type="text/javascript">
      $(document).ready(function() {
        $("#undergrp").change(function() {
          var ungrp = $(this).val();
          
          if(ungrp != '') {
            $.ajax({
              url:"get_grp_names.php",
              data:{undergrp:ungrp},
              type:'POST',
              success:function(response) {
                var resp = $.trim(response);
                $("#grptypnm").html(resp);
              }
            });
          }
          else {
            $("#grptypnm").html('<option value="">Select A Valid Grouping Under</option>');
          }
        });
      });
    </script>

  <?php if (isset($_GET['id'])) { ?>
    <script type="text/javascript">
      $(document).ready(function() {
        getNames();
        function getNames() {
          var ungrp = $("#undergrp").val();
          
          $.ajax({
            url:"get_grp_names.php",
            data:{undergrp:ungrp,grptypid:<?php echo $row->grptypnm; ?>},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#grptypnm").html(resp);
            }
          });
        }
      });
    </script>
  <?php } ?>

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
                    <h4 class="page-header"><b><?php if(isset($_GET['id'])){ echo"Update Sub Type"; }else{ echo"Add Sub Type"; } ?></b></h4>
                </div>
                <div class="col-md-2" style="padding-top: 35px;" align="right">
                    <a class="btn btn-primary" href="mngsubtype.php" style="font-weight: 600;">Manage Sub Type</a>
                </div>
            </div>

          <!-- /.row -->
          <div class="row" style="margin: auto;">
          <!-- Body Starts Here -->
  				  
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
  				  <form name="form" method="post" class="forms-sample" style="margin-top: 20px;">
  				    <fieldset>
                <!-- <legend><h5><b style="color: #752c2c;">Details:</b></h5></legend> -->
  			        <div class="row">
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group autocomplete" style="width:100%;">
                      <label for="subtypenm">Sub Type Name</label>
                      <input type="text" class="form-control" name="subtypenm" id="subtypenm" value="<?php if (isset($_GET['id'])) { echo $row->subtypenm; } ?>" placeholder="Mention The Sub Type Name" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="undergrp">Under</label>
                      <select class="form-control" name="undergrp" id="undergrp">
                        <?php
                          if (isset($_GET['id'])) {
                            echo "<option value='".$row->undergrp."'>".$row->undergrp."</option>";
                          }
                        ?>
                        <option value="">--- Select Under Grouping ---</option>
                        <option value="Head">Head</option>
                        <option value="Group">Group</option>
                        <option value="Sub Group">Sub Group</option>
                        <option value="Type">Type</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="grptypnm">Name</label>
                      <select class="form-control" name="grptypnm" id="grptypnm">
                        <option value="">--- Select Name ---</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="lnkwith">Indivisual/Link With Master Table</label>
                        <?php
                            $edit_master_id=$row->mstr_tbl_id;
                            $lnkwith=$row->lnkwith;
                            $tblsqr = mysqli_query($con, "SELECT id,purpose_for FROM `all_master_tables` WHERE `status`='1'");
                        ?>
                        <select class="form-control" name="lnkwith" id="lnkwith">
                            <option value="">--- Select ---</option>
                            <option value="Indivisual" <?php if($lnkwith=="Indivisual")echo'selected'; ?>>Indivisual</option>
                            <?php while ($gettbls = mysqli_fetch_object($tblsqr)) {
                                $id=$gettbls->id;
                                $purpose_for=$gettbls->purpose_for;
                                if(isset($edit_master_id) && $edit_master_id==$id)$sel='selected';
                                else $sel='';
                                ?><option value="<?=$id?>" <?=$sel?>><?=$purpose_for?></option><?php
                            } ?>
                        </select>
                    </div>
                  </div>

                        <div class="col-lg-11">
                            <div id="errordiv" style="display:none;margin-top:27px;" align="center">
                                <strong style="color:red" id="errormsg"></strong>
                            </div>
                        </div>
                        <div class="col-lg-1" align="right">    
                            <div class="form-group">
                                <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upsbtypsbmt"; } else { echo "sbtypsbmt" ;} ?>" id="sbtypsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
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
              var lists =<?php echo json_encode($subtypenmarray);?>;
              autocomplete(document.getElementById("subtypenm"), lists);
          </script>        
      <!-- Autocomplete -->

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

  </body>
</html>
