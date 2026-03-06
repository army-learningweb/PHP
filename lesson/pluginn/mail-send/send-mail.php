<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Gọi các phương thức để làm việc
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);
try {
    //Server settings ( Cài đặt sever )
    $mail->isSMTP();                                                // Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                           // Cấu hình Sever google mail
    $mail->SMTPAuth   = true;                                       // Bật xác thực
    $mail->Username   = 'luuvy.learning.web@gmail.com';             // Tài khoản mail
    $mail->Password   = 'wmpm oqfg nhvw llnn';                      // Mật khẩu AppPassword của mail
    $mail->SMTPSecure = 'ssl';                                      // Cấu hình SMTP
    $mail->Port       = 465;                                        // Cổng gửi

    //Recipients ( Người nhận )
    $mail->setFrom('luuvy.learning.web@gmail.com', 'Lưu Đức Vỹ');   // Người gửi mail
    $mail->addAddress('luuvy15899@gmail.com');                      // Người nhận mail
    // $mail->addReplyTo('info@example.com', 'Information');        // Email sẽ phản hồi lại người nhận
    // $mail->addCC('cc@example.com');                              // Thêm người nhận ( Có thể copy ra thêm);

    //Attachments ( File đính kèm )
    // $mail->addAttachment('/tmp/image.jpg','new.jpg');            // Thêm file, cài đặt đổi tên ( có thể đổi hoặc không );

    //Content ( Nội dung )
    $mail->isHTML(true);                                            // Set email format to HTML
    $mail->Subject = 'Gửi từ luuvy.learning.web@gmail.com';         // Tiêu đề mail
    $mail->Body    = 'The message body <b>in bold!</b>';            // Nội dung với định dạng HTML
    $mail->CharSet = 'UTF-8';                                       // Định dạng chữ cái

    // Thông báo gửi mail thành công hoặc lỗi
    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
