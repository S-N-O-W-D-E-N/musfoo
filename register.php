<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require './PHPMailer/PHPMailer/src/Exception.php';
require './PHPMailer/PHPMailer/src/PHPMailer.php';
require './PHPMailer/PHPMailer/src/SMTP.php';

include 'includes/session.php';
include 'includes/connect.php';
$con = $lib->openConnection();

if (isset($_POST['signup'])) {
    
    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $repassword = $_POST['repassword'];
    $contact = $_POST['contact'];
    $provinceId = $_POST["province"];
    $municipalityId = $_POST["municipality"];
    $barangayId = $_POST["barangay"];
    $additionalAddressInfo = $_POST["additional_address_info"];
    
    $valid_id_type = $_POST['valid_id_type'];
    $filename1 = isset($_FILES['valid_id_user']['name']) ? $_FILES['valid_id_user']['name'] : null;
    $filename3 = isset($_FILES['valid_id2_user']['name']) ? $_FILES['valid_id2_user']['name'] : null;
    $filename2 = isset($_FILES['profile_user']['name']) ? $_FILES['profile_user']['name'] : null;
      
    $type = 0;

    if ($password != $repassword) {
        $_SESSION['error'] = 'Passwords did not match';
        header('location: signup.php');
    } else {
        
        move_uploaded_file($_FILES['valid_id_user']['tmp_name'], 'images/' . $filename1);
        move_uploaded_file($_FILES['profile_user']['tmp_name'], 'images/' . $filename2);
        move_uploaded_file($_FILES['valid_id2_user']['tmp_name'], 'images/' . $filename3);
        
        $sql = "SELECT COUNT(*) AS numrows FROM users WHERE email='$email'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        if ($row['numrows'] > 0) {
            $_SESSION['error'] = 'Email already taken';
            header('location: signup.php');
        } else {
            $password = password_hash($password, PASSWORD_DEFAULT);
            // Retrieve province, municipality, and barangay names based on IDs
            $stmt = $conn->prepare("SELECT * FROM provinces WHERE province_id = ?");
            $stmt->bind_param("i", $provinceId);
            $stmt->execute();
            $provinceResult = $stmt->get_result();
            $provinceRow = $provinceResult->fetch_assoc();
            $provinceName = $provinceRow['province_name'];

            $stmt = $conn->prepare("SELECT * FROM municipalities WHERE municipality_id = ?");
            $stmt->bind_param("i", $municipalityId);
            $stmt->execute();
            $municipalityResult = $stmt->get_result();
            $municipalityRow = $municipalityResult->fetch_assoc();
            $municipalityName = $municipalityRow['municipality_name'];

            $stmt = $conn->prepare("SELECT * FROM barangays WHERE barangay_id = ?");
            $stmt->bind_param("i", $barangayId);
            $stmt->execute();
            $barangayResult = $stmt->get_result();
            $barangayRow = $barangayResult->fetch_assoc();
            $barangayName = $barangayRow['barangay_name'];

            // Concatenate the address
            $address = $additionalAddressInfo . ", " . $barangayName . ", " . $municipalityName . ", " . $provinceName;

            // Insert the new user into the database
            $sql = "INSERT INTO users (email, password, type, firstname, middlename, lastname, address, contact, valid_id_type, valid_id, id_with_selfie, profile)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssisssssisss", $email, $password, $type, $firstname, $middlename, $lastname, $address, $contact, $valid_id_type, $filename1,$filename3, $filename2);

            if ($stmt->execute()) {
                $new_user_id = $stmt->insert_id;
                $_SESSION['success'] = 'Account created successfully. Please wait for activation.';

                // Get all admin IDs
                $ad_sql = "SELECT id FROM users WHERE status = 1 AND type = 2";
                $ad_result = $conn->query($ad_sql);

                // Insert a notification for each admin
                while ($admin = $ad_result->fetch_assoc()) {
                    $admin_id = $admin['id'];
                    $notif_sql = "INSERT INTO notifications (user_id, new_user_id, message) VALUES (?, ?, 'A new user has registered')";
                    $notif_stmt = $conn->prepare($notif_sql);
                    $notif_stmt->bind_param("ii", $admin_id, $new_user_id);
                    $notif_stmt->execute();
                }

                function generateOTP($length = 6) {
                    $otp = '';
                    for ($i = 0; $i < $length; $i++) {
                        $otp .= mt_rand(0, 9);
                    }
                    return $otp;
                }
                $otp = generateOTP();
                
                $ins = $con->prepare("INSERT INTO tbl_otp (`userid`,`stat`,`otp`,`type`) VALUES(?,?,?,?)");
    	        $ins->execute([$new_user_id, 0, $otp, 'email_verification']);
                
                $mail = new PHPMailer(true);
    
                try {
                    // Server settings
                    $mail->isSMTP();
                    $mail->Host = 'smtp.hostinger.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'robogenz@autofixfinderpro.com'; // Your Hostinger email
                    $mail->Password = 'Benru@123';    // Your email password
                    $mail->SMTPSecure = 'ssl'; // or 'ssl'
                    $mail->Port = 465;         // 587 for TLS, 465 for SSL
                
                    // Sender and recipient
                    $mail->setFrom('robogenz@autofixfinderpro.com', 'Musfoo');
                    $mail->addAddress($email);
                
                    // Email content
                    $mail->isHTML(true);
                    $mail->Subject = 'Email Verification Code';
                    $mail->Body    = '
                            <div style="font-family: Helvetica,Arial,sans-serif;min-width:1000px;overflow:auto;line-height:2">
                        	  <div style="margin:50px auto;width:70%;padding:20px 0">
                        	    <div style="border-bottom:1px solid #eee">
                        	      <a href="" style="font-size:1.4em;color: green;text-decoration:none;font-weight:600">Musfoo</a>
                        	    </div>
                        	    <p style="font-size:24px; text-align: center">Here\'s the verification code to confirm your email: </p>
                        	    <p>To confirm your email, enter this verification code when prompted:</p>
                        
                                    <h3 style="background: goldenrod;margin: 0 auto;width: max-content;padding: 0 10px;color: #fff;border-radius: 4px;">'.$otp.'</h3>
                        	    
                        	    <p style="font-size:0.9em;">Regards,<br />Musfoo</p>
                        	    <hr style="border:none;border-top:1px solid #eee" />
                        	    <div style="float:right;padding:8px 0;color:#aaa;font-size:0.8em;line-height:1;font-weight:300">
                        	      <p>Ipil, Zamboanga Sibugay</p>
                        	      <p>Phlippines</p>
                        	    </div>
                        	  </div>
                        	</div>';
                
                    $mail->send();
                    
                    ?>
            	    <script type="text/javascript">
            		    setTimeout(function(){
            
        		            window.location.href = "./verify_email.php?uid=<?=$new_user_id;?>";
            
            		    }, 5000)
            		    Swal.fire(
            		      'Please check your email inbox to complete the registration!',
            		      'Verify your email now.',
            		      'success'
            		    );
            		</script>
                    <?php
                    // echo "Verification code sent successfully to $toEmail.";
                } catch (Exception $e) {
                    echo "Mailer Error: {$mail->ErrorInfo}";
                }
            
            } else {
                $_SESSION['error'] = 'Error: ' . $conn->error;
                header('location: signup.php');
                exit();
            }
        }
    }
} else {
    $_SESSION['error'] = 'Fill up signup form first';
    header('location: signup.php');
    exit();
}
?>
<html>
    <body>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="
        https://cdn.jsdelivr.net/npm/sweetalert2@11.21.2/dist/sweetalert2.all.min.js
        "></script>
        <link href="
        https://cdn.jsdelivr.net/npm/sweetalert2@11.21.2/dist/sweetalert2.min.css
        " rel="stylesheet">
    </body>
</html>