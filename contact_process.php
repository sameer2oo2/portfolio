<?php
// Database connection details
$servername = "localhost";
$username = "crazydev";  // Use just the username, not the full username with @localhost
$password = "Fik33oj11F";  // Replace with your database password
$dbname = "crazydev_";  // Use your actual database name

// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variable for the response message
$response = [];

// Check if the form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data and sanitize it
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $country_code = trim($_POST["country_code"]);
    $number = trim($_POST["number"]);
    $subject = trim($_POST["subject"]);
    $message = trim($_POST["message"]);

    // Validate that all fields are filled out
    if (!empty($name) && !empty($email) && !empty($country_code) && !empty($number) && !empty($subject) && !empty($message)) {
        // Concatenate country code and number
        $full_number = $country_code . $number;

        // Insert form data into the database
        $stmt = $conn->prepare("INSERT INTO contact_form (name, email, whatsapp, subject, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $full_number, $subject, $message);

        if ($stmt->execute()) {
            // Send email notification
            $to = "your_email@example.com";  // Replace with your email address
            $email_subject = "New Contact Form Message: $subject";
            $email_body = "
                Name: $name\n
                Email: $email\n
                Whatsapp: $full_number\n
                Subject: $subject\n
                Message:\n$message
            ";
            $headers = "From: $email\r\n";
            $headers .= "Reply-To: $email\r\n";
            $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

            if (mail($to, $email_subject, $email_body, $headers)) {
                // Send success message to AJAX
                $response['status'] = 'success';
                $response['message'] = 'Your message has been sent successfully!';
            } else {
                // Send email failure message to AJAX
                $response['status'] = 'error';
                $response['message'] = 'There was an error sending your email notification.';
            }
        } else {
            // Send database error message to AJAX
            $response['status'] = 'error';
            $response['message'] = 'There was an error saving your message. Please try again later.';
        }

        $stmt->close();
    } else {
        // Send validation error message to AJAX
        $response['status'] = 'error';
        $response['message'] = 'Please fill out all fields.';
    }
} else {
    // Send error message if form was not submitted correctly
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method.';
}

// Close the database connection
$conn->close();

// Return the response as JSON
echo json_encode($response);
?>
