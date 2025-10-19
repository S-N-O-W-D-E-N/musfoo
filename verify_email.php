<?php
session_start();
$uid = $_GET['uid'];

include './includes/connect.php'; // Database connection
$con = $lib->openConnection();


$check_user = $con->prepare("SELECT * FROM users WHERE id = ?");
$check_user->execute([$uid]);
$row = $check_user->fetch();
$email = $row['email'];
function maskEmail($email) {
    list($user, $domain) = explode('@', $email);
    $userLength = strlen($user);
    $maskedUser = substr($user, 0, 2) . str_repeat('*', $userLength - 2);
    return $maskedUser . '@' . $domain;
}


include 'includes/header.php'; 

?>
<style>

.height-100 {
    height: 100vh
}

.card {
    /*width: 400px;*/
    border: none;
    height: 350px;
    box-shadow: 0px 5px 20px 0px #d2dae3;
    z-index: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    margin-left: 10px;
}

.card h6 {
    color: red;
    font-size: 20px
}

.inputs input {
    width: 40px;
    height: 40px
}

input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    margin: 1
}

.card-2 {
    background-color: #fff;
    padding: 10px;
    width: 350px;
    height: 100px;
    bottom: -50px;
    left: 20px;
    position: absolute;
    border-radius: 5px
}

.card-2 .content {
    margin-top: 50px
}

.card-2 .content a {
    color: red
}

.form-control:focus {
    box-shadow: none;
    border: 2px solid red
}

.validate {
    border-radius: 20px;
    height: 40px;
    background-color: red;
    border: 1px solid red;
    width: 140px
}

</style>

<body style="background: radial-gradient(circle at center, #a8e6cf, #56ab2f);">
    <br><br>
    <div class="row">
    <div class="col-md-12">
        <div style="display: flex; justify-content: center; align-items: center;">
            <div class="card w-100 text-center" style="width: 100%">
                    <form method="POST">
                    <br>
                    <h6>Please enter the one time password <br> to verify your account</h6><hr>
                    <div> <span>A code has been sent to your registered email (<?= maskEmail($email);?>)</span>  </div>
                    <br>
                    <div id="otp" class="inputs mt-2" style="display: flex; justify-content: center; align-items: center">
                        <input class="m-2 text-center form-control rounded" type="text" name="inp1" id="first" maxlength="1" required />
                        <input class="m-2 text-center form-control rounded" type="text" name="inp2" id="second" maxlength="1" required />
                        <input class="m-2 text-center form-control rounded" type="text" name="inp3" id="third" maxlength="1" required />
                        <input class="m-2 text-center form-control rounded" type="text" name="inp4" id="fourth" maxlength="1" required />
                        <input class="m-2 text-center form-control rounded" type="text" name="inp5" id="fifth" maxlength="1" required />
                        <input class="m-2 text-center form-control rounded" type="text" name="inp6" id="sixth" maxlength="1" required />
                    </div>
                    <div class="mt-4"> 
                        <button type="submit" id="validateBtn" name="validate" class="btn btn-danger px-4 validate">Validate</button> 
                    </div>
                    </form>
                </div>
        </div>
    </div>
    </div>


  <?php include 'includes/scripts.php' ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.all.min.js" integrity="sha512-xY6WH58rPXt0+5LumlzGmgubLDO+SnuAqjBRO6i1B0VTFFSZR/aXszP6xjdT431rS24D8ztDPVjVPHb3Se9f6Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        $(document).ready(function () {
            <?php if (isset($_SESSION['error'])) { ?>
                $.notify({
                    message: "<?php echo $_SESSION['error']; ?>",
                    icon: "fa fa-exclamation-triangle"
                }, {
                    type: "danger",
                    placement: {
                        from: "top",
                        align: "right"
                    },
                    delay: 3000
                });

                <?php unset($_SESSION['error']); ?> // Clear the session error after displaying
            <?php } ?>
        });
    </script>
    <script>
    
    document.addEventListener("DOMContentLoaded", function() {
    function OTPInput() {
        const inputs = document.querySelectorAll('#otp > input');
        for (let i = 0; i < inputs.length; i++) {
            inputs[i].addEventListener('input', function() {
                if (this.value.length > 1) {
                    this.value = this.value[0]; //    
                }
                if (this.value !== '' && i < inputs.length - 1) {
                    inputs[i + 1].focus(); //   
                }
            });

            inputs[i].addEventListener('keydown', function(event) {
                if (event.key === 'Backspace') {
                    this.value = '';
                    if (i > 0) {
                        inputs[i - 1].focus();   
                    }
                }
            });
        }
    }

    OTPInput();


});
    
    

</script>

<?php 

if(isset($_POST['validate'])){
    
    $stmt = $con->prepare("SELECT * FROM tbl_otp WHERE userid = ? AND type = ? AND stat = ?");
    $stmt->execute([$uid,'email_verification',0]);
    
    if($stmt->rowCount()>0){
        
        $row = $stmt->fetch();
    
        $inp1 = $_POST['inp1'];
        $inp2 = $_POST['inp2'];
        $inp3 = $_POST['inp3'];
        $inp4 = $_POST['inp4'];
        $inp5 = $_POST['inp5'];
        $inp6 = $_POST['inp6'];
        
        $otp_entered = $inp1.$inp2.$inp3.$inp4.$inp5.$inp6;
        $otp_saved   = $row['otp'];
        
        if($otp_entered == $otp_saved){
            
            
            ?>

            <script>
                const Toast = Swal.mixin({
                  toast: true,
                  position: "top-end",
                  showConfirmButton: false,
                  timer: 5000,
                  timerProgressBar: true,
                  didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                  }
                });
                Toast.fire({
                  icon: "success",
                  title: "Email Verified!",
                  html: "<b>Welcome Back!</b> You’ve been automatically logged in for your convenience."
                });
                
                
                setTimeout(function(){
                    
                    window.location.href = "./login_auth.php?uid=<?=$uid;?>";
                    
                }, 5000);
            </script>

            <?php
            
        }else{
                        ?>
            <script>
                const Toast = Swal.mixin({
                  toast: true,
                  position: "top-end",
                  showConfirmButton: false,
                  timer: 5000,
                  timerProgressBar: true,
                  didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                  }
                });
                Toast.fire({
                  icon: "error",
                  title: "OTP code not matched!"
                });
            </script>

            <?php
        }
        
    }
    
    
    
}


?>
</body>

</html>