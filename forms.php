<?php
session_start();
include_once('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = mysqli_real_escape_string($coni, $_POST['name']);
    $email   = mysqli_real_escape_string($coni, $_POST['email']);
    $phone   = mysqli_real_escape_string($coni, $_POST['phone']);
    $subject = mysqli_real_escape_string($coni, $_POST['subject']);
    $message = mysqli_real_escape_string($coni, $_POST['message']);

    // Insert initially with flag = 0
    $insert = "INSERT INTO contact_messages 
               (name, email, phone, subject, message, flag) 
               VALUES 
               ('$name', '$email', '$phone', '$subject', '$message', 0)";

    if(mysqli_query($coni, $insert)) {

        $last_id = mysqli_insert_id($coni);

        // Prepare email
        $to = "shrutya1992@gmail.com";
        $email_subject = "New Contact Form Submission - MAGUSNETZ";
        
        $email_body = "
        You have received a new message from MAGUSNETZ website:

        Name: $name
        Email: $email
        Phone: $phone
        Subject: $subject

        Message:
        $message
        ";

        $headers = "From: noreply@magusnetz.com\r\n";
        $headers .= "Reply-To: $email\r\n";

        // Send email
        if(mail($to, $email_subject, $email_body, $headers)) {

            // Update flag to 2 if email sent
            mysqli_query($coni, "UPDATE contact_messages SET flag = 2 WHERE id = $last_id");

           
    $_SESSION['form_status'] = "success";
    header("Location: contact.php");
    exit();
        } else {
   $_SESSION['form_status'] = "error";
    header("Location: contact.php");
    exit();
    }

    } else {
       header("Location: contact.php?status=dberror");
exit();}
}
?>