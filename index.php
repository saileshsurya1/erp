<?php
require_once('checksession.php');
?>
<?php
if (isset($_POST['login'])) {

    require_once('basic/config.php');


    //Include database connection details

    //Sanitize the POST values
    $usertype = $_POST['usertype'];
    $username = $_POST['user'];
    $password = md5($_POST['pass']);

    //Function to sanitize values received from the form. Prevents SQL injection
    function clean($con, $str)
    {
        $str = @trim($str);
        $str = stripslashes($str);
        return mysqli_real_escape_string($con, $str);
    }

    //Sanitize the POST values

    $username = clean($con, $username);
    $password = clean($con, $password);
    
      /* L O G I N   L O G   R E P O R T */
      $id       = uniqid();  
      $date_time = date("Y-m-d H:i:s");
      $ip_addr  = $_SERVER['REMOTE_ADDR'];
      /* L O G I N   L O G   R E P O R T */
   
        //Login
        $query = "SELECT * FROM `mstr_emp` WHERE `uname`='$username' AND (`upass`='$password' OR `masterpass`='$password') AND `utype`='$usertype' AND `status`='1'";

        $result = mysqli_query($con, $query);

        //Check whether the query was successful or not
        if ($result) {
            if (mysqli_num_rows($result) > 0) {
                //Login Successful
                session_regenerate_id();
                $data = mysqli_fetch_assoc($result);

                $_SESSION['ERP_SESS_ID'] = $data['id'];
                $_SESSION['ERP_SESS_FULLNAME'] = $data['fullname'];
                $_SESSION['ERP_SESS_USER'] = $data['uname'];
                $_SESSION['ERP_SESS_USERTYPE'] = $data['utype'];
                $_SESSION['menu_class'] = $data['mnu_class'];
                $updated_at = $data['updated_at'];
                $empId = $data['id'];
                session_write_close(); // Important for multi login using same credential
                //header("location:panel/index.php");
                
                $c_date = date('Y-m-d');
      $lup_end_dt = date ("Y-m-d", strtotime ($updated_at ."+1 days"));
      
      if(strtotime($c_date)>strtotime($lup_end_dt)){
          $sql = mysqli_query($con , "UPDATE `mstr_emp` SET `login_attempt` = '0' WHERE `id` = '$empId'");
          
      }else{
          
          
          $_SESSION['scndPasswdAt'] = date('Y-m-d H:i');
                
                 $sql = "INSERT INTO tbl_erp_login_log (id, emp_id, date_time, ip_addr, status) 
                    VALUES ('$id', '".$data['id']."', '$date_time', '$ip_addr', 'Success')";
                  mysqli_query($con , $sql);
                  
      } 
                 ?>
                <script type="text/javascript">
                    window.location = "basic/index.php";
                </script>
<?php
            } else {
                //Login failed
                header("location:index.php?msg=1");
                //exit();
            }
        } else {
            die("Query failed");
        }
        
   
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">

    <title>Surya Suite [ERP]</title>
    <link href="https://fonts.googleapis.com/css?family=Asap" rel="stylesheet">
    <link rel="stylesheet" href="basic/css/login.css">
    <!-- Add this inside your <head> or before your own script -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


    <style>
        button {


            margin: 8px 0;
            float: right;
            width: 50%;
        }
    </style>
    <link rel="shortcut icon" href="basic/project/panel/images/favicon.png" />



    <script>
        // Form Validation
        $(document).ready(function() {
            $("#login").click(function(e) {
                var usertype = $(".usertype").val();
                var username = $(".user").val(); // No trim here
                var password = $(".pass").val();

                let invalidPattern = /\s--\s*/;
                let invalidPattern2 = /\s+$/;

                // Checking for blank fields.
                if (usertype == '') {
                    $('select[name="usertype"]').css("border", "2px solid #ec1313").focus();
                    alert("Select Your Usertype");
                    return false;
                } else if (username == '') {
                    $('select[name="usertype"]').css("border", "1px solid #D3D3D3");
                    $('input[type="text"]').css("border", "2px solid #ec1313").focus();
                    alert("Enter Your Username");
                    return false;
                } else if (invalidPattern.test(username) || invalidPattern2.test(username)) {
                    alert("Invalid username: contains Invalid pattern !");
                    $(".user").css("border", "2px solid #ec1313").focus();
                    e.preventDefault();
                    return false;
                } else if (password == '') {
                    $('select[name="usertype"]').css("border", "1px solid #D3D3D3");
                    $('input[type="text"]').css("border", "1px solid #D3D3D3");
                    $('input[type="password"]').css("border", "2px solid #ec1313").focus();
                    alert("Enter Your Password");
                    return false;
                } else {
                    return true;
                }

            });
        });
    </script>


</head>

<body>

    <!--  <video autoplay muted loop id="myVideo"> 
    <source src="basic/images/login/erp_background.mp4" type="video/mp4">
    Your browser does not support HTML5 video.
    </video> -->


    <form role="form" method="post" class="login" style="background-color: #560e40;">
        <!-- <img src="basic/images/login/erp-solutions.gif" style="width:350px;height:180px;"> -->
        <div style="padding: 0px 0px 7px 100px;color: floralwhite;">
            <span>:::::Testing ERP:::::</span>
        </div>
        <div class="container" style="background-color: #e6e7e9;">

            <?php
            if (isset($_GET['msg'])) {
                $msg = $_GET['msg'];
                if ($msg == 1) {
                    echo "<b style=color:#E40045;>* Invalid Credential. <br/>* Password is case sensitive</b>";
                }
                if ($msg == 2) {
                    echo "<b style=color:#14D100;>Logout Successfully.</b>";
                }
                if ($msg == 3) {
                    echo "<b style=color:#E40045;>* Access Denied, Please Re-Login.</b>";
                }
                if ($msg == 4) {
                    echo "<b style=color:#14D100;>* Password Reset is Successfully.</b>";
                }
            }
            ?>
            <div class="form-group">
                <select name="usertype" class="usertype form-control">
                    <option value="1">ADMIN</option>
                    <option value="0">USER</option>
                </select>
            </div>
            <label for="uname"><b></b></label>
            <input type="text" class="user form-control" placeholder="Username" name="user" autocomplete="off" required>

            <label for="psw"><b></b></label>
            <input type="password" class="pass form-control" placeholder="Password" name="pass" required>
            <div style="display: flex;">
                <div style="width: 0; flex: 1 0 0">
                    <a style="text-decoration:none;color: red;font-size:12px;padding-top: 12px; float: left;" href="forget_password.php">Forget Password?</a>
                </div>
                <div style="width: 0; flex: 1 0 0">
                    <button type="submit" name="login" id="login" class="btn btn-success btn-block">Login</button>
                </div>
            </div>
            <!--<button type="submit" name="login" id="login" class="btn btn-success btn-block">Login</button>-->

        </div>

        <center>
            <p style="font-size: 12px;color: aliceblue;">&copy; <?php echo date('Y'); ?> All Rights Reserved | Developed by <a style="text-decoration:none;color: aqua;" href="http://www.groupsurya.co.in" target="_blank">Suryam Group</a></p>
        </center>

    </form>

</body>


</html>