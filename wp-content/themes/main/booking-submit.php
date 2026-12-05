<?php

    require __DIR__.'/vendor/autoload.php';
    use PHPMailer\PHPMailer\PHPMailer;

    if( !empty( $_GET['tour_name'] ) ){

        $info  = '';
        $info .= 'Tour name: '.$_GET['tour_name'].'<br>';
        $info .= 'Tour price: '.$_GET['tour_price'].'<br>';
        $info .= 'First name: '.$_GET['firstname'].'<br>';
        $info .= 'Last name: '.$_GET['lastname'].'<br>';
        $info .= 'Email: '.$_GET['email'].'<br>';
        $info .= 'Phone number: '.$_GET['phone_number'].'<br>';
        $info .= 'Number adult: '.$_GET['number_adult'].'<br>';
        $info .= 'Number children: '.$_GET['number_children'].'<br>';
        $info .= 'Departure date: '.$_GET['departure_date'].'<br>';
        $info .= 'Special request: '.$_GET['special_request'].'<br>';
        
        try{
        
            $mail = new PHPMailer();
            $mail->CharSet = "utf-8";
            $mail->isSMTP();
            
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'victoryeratravel@gmail.com';
            $mail->Password = 'suou mxxf cthl xmpq';

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->addAddress( 'victoryeratravel@gmail.com' );
            $mail->isHTML(true);
            $mail->setFrom('victoryeratravel@gmail.com', 'Victoryeratravel');
            $mail->Subject = 'Booking from Victoryeratravel !';
            $mail->Body = $info;
            $mail->send();
        
        }catch (Exception $e){
            return $e;
        }

        if (!$mail->send()) {
            echo 'Mailer Error: ' . $mail->ErrorInfo;
        } else {
            echo 'The email message was sent.';
        }
        
   }

echo '<a href="victoryeratravel.com">Quay về</a>';
die();
