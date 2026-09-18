<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('index');
    }

    public function sendEnquiry()
    {
        // Handle the contact form submission

            $name    = $_POST['username'];
            $email   = $_POST['email'];
            $message = $_POST['message'];

            $mail = \Config\Services::email();

            

            //$mail->setTo('officemybooks@gmail.com');
            $mail->setTo('we4uvikash@gmail.com');

            $mail->setFrom($email, $name);

            $mail->setSubject('New Contact Form Submission');

            $body = "
        <h3>New Contact Form Message</h3>

        <p><strong>Name:</strong> {$name}</p>

        <p><strong>Email:</strong> {$email}</p>


        <p><strong>Message:</strong><br>{$message}</p>
    ";

            $mail->setMessage($body);

            if ($mail->send()) {
                echo "<script>alert('Thank you for contacting us. We will get back to you soon.');</script>";
                return redirect()->to(base_url('/'));
            } else {
                echo $mail->printDebugger(['headers']);
            }
        }
    }

