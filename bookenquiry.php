<?php

include "config.php";

$email_error = "";

if (isset($_POST['book_enquiry'])) {

    // Get form data

    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $room_type = $_POST['room_type'];
    $adults = $_POST['adults'];
    $children = $_POST['children'];

    // Check email format

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $email_error = "Invalid email format";

    } else {

        // Get domain

        $domain = explode("@", $email)[1];

        // Allowed domains

        $allowed_domains = [

            "gmail.com",
            "yahoo.com",
            "outlook.com",
            "hotmail.com"

        ];

        // Check domain

        if (!in_array($domain, $allowed_domains)) {

            $email_error = "Please enter a valid email address";

        }

    }

    // Save data if there is no error

    if (empty($email_error)) {

        $query = "INSERT INTO bookings (

            full_name,
            email,
            phone,
            check_in,
            check_out,
            room_type,
            adults,
            children,
            status

        ) VALUES (

            '$full_name',
            '$email',
            '$phone',
            '$check_in',
            '$check_out',
            '$room_type',
            '$adults',
            '$children',
            'pending'

        )";

        $result = mysqli_query($conn, $query);

        if ($result) {

            header("Location: index.php?success=1#booking");

            exit();

        } else {

            die("Query failed: " . mysqli_error($conn));

        }

    }

}

?>