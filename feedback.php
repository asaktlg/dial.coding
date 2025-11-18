<?php
$host = "localhost";
$user = "root";   
$pass = "";       
$db   = "barangay_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function getSentiment($feedback) {
    $escaped = escapeshellarg($feedback);
    $command = "python sentiment_predict.py $escaped";
    $output = shell_exec($command);
    return trim($output);
}

$message = ""; 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['services'])) {
        $valid = false;

        foreach ($_POST['services'] as $service) {
            $key = md5($service);
            $feedback = $_POST["feedback_$key"] ?? "";

            if (!empty(trim($feedback))) {
                $valid = true;
                $sentiment = getSentiment($feedback);

                $stmt = $conn->prepare("INSERT INTO tbl_feedback (service, feedback, sentiment, submitted_at) 
                                        VALUES (?, ?, ?, NOW())");
                $stmt->bind_param("sss", $service, $feedback, $sentiment);
                $stmt->execute();
                $stmt->close();
            }
        }

        if ($valid) {
            $message = "<p class='success-msg'> Feedback submitted successfully!</p>";
        } else {
            $message = "<p class='error-msg'> Please write feedback before submitting.</p>";
        }

    } else {
        $message = "<p class='error-msg'> Please select at least one service.</p>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Barangay Palanginan Services Feedback</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #1e1e1e;
        color: #f5f5f5;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        text-align: center;
    }

    .container {
        background: #2b2b2b;
        padding: 40px;
        border-radius: 12px;
        max-width: 750px;
        width: 100%;
        box-shadow: 0 4px 20px rgba(0,0,0,0.5);
        border: 1px solid #d4af37;
    }

    .logo {
        border-radius: 50%;
        width: 110px;
        margin: 10px auto 20px;
        display: block;
    }

    h2 {
        color: #d4af37;
        margin-bottom: 25px;
        font-size: 26px;
    }

    .success-msg, .error-msg {
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 20px;
    }
    .success-msg { background: #2e7d32; color: #fff; }
    .error-msg { background: #8b2d2d; color: #fff; }

    .services-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .service-item {
        padding: 15px;
        background: #3a3a3a;
        border-radius: 8px;
        border: 1px solid #555;
        text-align: left;
        box-sizing: border-box;
    }

    .service-item label {
        font-weight: bold;
        color: #fff;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .feedback-box {
        margin-top: 10px;
        display: none;
    }

    textarea {
        width: 100%;
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #555;
        background: #1e1e1e;
        color: #f5f5f5;
        resize: none;
        box-sizing: border-box; 
    }

    textarea::placeholder {
        color: #aaa;
    }

    #submitBtn {
        margin-top: 20px;
        padding: 12px;
        width: 100%;
        background: #d4af37;
        color: #1e1e1e;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        display: none;
    }

    #submitBtn:hover {
        background: #b9962e;
    }
</style>
</head>
<body>

<div class="container">

    <?php if (!empty($message)) { echo $message; } ?>

    <img src="palanginan_logo.jpg" class="logo">

    <h2>Barangay Palanginan Services Feedback</h2>

    <form method="POST">
        <div class="services-list">

        <?php
        $services = [
            "Peace and Order Services",
            "Health and Nutrition Services",
            "Waste Management Services",
            "Farmers and Fisheries Welfare",
            "Administrative Services",
            "Lupon Services / Mediation Process",
            "Youth and Sports Services",
            "Infrastructure Development",
            "Disaster Management Services",
            "Educational Services"
        ];

        foreach ($services as $service) {
            $key = md5($service);
            echo "
            <div class='service-item'>
                <label>
                    <input type='checkbox' name='services[]' value='$service' onclick='toggleFeedback(\"fb_$key\", this)'>
                    $service
                </label>

                <div class='feedback-box' id='fb_$key'>
                    <textarea name='feedback_$key' rows='3' placeholder='Write your feedback for $service...'></textarea>
                </div>
            </div>
            ";
        }
        ?>

        </div>

        <button id="submitBtn" type="submit">Submit All Feedback</button>
    </form>
</div>

<script>
function toggleFeedback(id, checkbox) {
    const box = document.getElementById(id);
    const submitBtn = document.getElementById("submitBtn");

    if (checkbox.checked) {
        box.style.display = "block";
    } else {
        box.style.display = "none";
        box.querySelector("textarea").value = "";
    }

    const anyChecked = document.querySelectorAll("input[type='checkbox']:checked").length > 0;
    submitBtn.style.display = anyChecked ? "block" : "none";
}
</script>

</body>
</html>
