<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Website</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>My Simple Website</h1>
    <p>HTML + CSS + JavaScript + PHP + MySQL</p>
</header>

<section class="hero">
    <img src="images/sword.jpg" alt="Banner Image">
</section>

<section class="content">
    <h2>Contact Form</h2>

    <form action="save_message.php" method="POST" id="contactForm">
        <input type="text" name="name" placeholder="Your Name" required>

        <input type="email" name="email" placeholder="Your Email" required>

        <textarea name="message" placeholder="Your Message" required></textarea>

        <button type="submit">Send Message</button>
    </form>

    <p id="successMessage"></p>
</section>

<section class="messages">
    <h2>Saved Messages</h2>

    <?php
    $sql = "SELECT * FROM messages ORDER BY id DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {

            echo "<div class='message-box'>";

            echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";

            echo "<p><strong>Email:</strong> " .
                 htmlspecialchars($row['email']) .
                 "</p>";

            echo "<p>" .
                 htmlspecialchars($row['message']) .
                 "</p>";

            echo "</div>";
        }
    } else {
        echo "<p>No messages yet.</p>";
    }
    ?>
</section>

<script src="script.js"></script>

</body>
</html>