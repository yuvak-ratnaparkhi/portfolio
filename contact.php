<?php
include "db.php";

$name = isset($_POST['name']) ? $_POST['name'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$message = isset($_POST['message']) ? $_POST['message'] : '';

$success = false;

// Basic validation before insert
if (!empty($name) && !empty($email) && !empty($message)) {
    // NOTE: Keep keeping beginner logic as requested, using original query approach
    $sql = "INSERT INTO contacts(name,email,message) VALUES('$name','$email','$message')";
    
    if(mysqli_query($conn, $sql)){
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Status | Yuvak Portfolio</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="style.css">

    <style>
        .feedback-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .feedback-card {
            border: 2px solid var(--text-main);
            padding: 60px 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
            box-shadow: 8px 8px 0px var(--text-main);
            background: transparent;
        }
        .feedback-icon {
            font-size: 4rem;
            color: var(--text-main);
            margin-bottom: 20px;
        }
        .feedback-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: var(--title-color);
            margin-bottom: 10px;
            line-height: 1;
        }
        .feedback-desc {
            font-size: 1.1rem;
            font-weight: 500;
            color: var(--text-main);
            margin-bottom: 40px;
            opacity: 0.9;
        }
    </style>
</head>
<body>

    <div class="feedback-wrapper">
        <div class="feedback-card">
            <?php if($success): ?>
                <div class="feedback-icon"><i class="fas fa-check-circle"></i></div>
                <h1 class="feedback-title">sent.</h1>
                <p class="feedback-desc">Thanks for reaching out! I've received your message and will get back to you shortly.</p>
                <a href="index.php" class="btn">Return Home</a>
            <?php else: ?>
                <div class="feedback-icon"><i class="fas fa-exclamation-circle"></i></div>
                <h1 class="feedback-title">error.</h1>
                <p class="feedback-desc">Oops! Something went wrong while sending your message. Please try again.</p>
                <a href="index.php#contact" class="btn">Try Again</a>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
