<?php
$message = "";
$failedVerification = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["uploadID"])) {
        $targetDir = "uploads/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $allowedTypes = ['jpg','jpeg','png'];
        $ocrText = "";

        for ($i = 0; $i < 2; $i++) {
            if (!empty($_FILES["idCard"]["name"][$i])) {
                $fileName = time() . "_" . $i . "_" . basename($_FILES["idCard"]["name"][$i]);
                $targetFile = $targetDir . $fileName;
                $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

                if (in_array($fileType, $allowedTypes)) {
                    if (move_uploaded_file($_FILES["idCard"]["tmp_name"][$i], $targetFile)) {
                        $outputFile = $targetDir . pathinfo($fileName, PATHINFO_FILENAME);
                        $command = "tesseract " . escapeshellarg($targetFile) . " " . escapeshellarg($outputFile) . " -l eng";
                        shell_exec($command);
                        $ocrText .= " " . file_get_contents($outputFile . ".txt");
                    } else {
                        $message = "Error uploading one of your ID images.";
                        $failedVerification = true;
                        break;
                    }
                } else {
                    $message = "Only JPG, JPEG, and PNG files are allowed.";
                    $failedVerification = true;
                    break;
                }
            }
        }

        if (!$failedVerification) {
            if (stripos($ocrText, "Palanginan") !== false) {
                header("Location: feedback.php");
                exit();
            } else {
                $message = "We could not confirm your address from the ID. Please try again with clearer images.";
                $failedVerification = true;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Barangay Palanginan Feedback Analysis System</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #1e1e1e;
            color: #f1c40f;
            margin: 0;
            scroll-behavior: smooth;
        }

        #admin-nav {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1000;
        }
        #admin-nav a {
            background: #f1c40f;
            color: #1e1e1e;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            transition: background 0.2s;
            display: inline-block;
        }
        #admin-nav a:hover {
            background: #d4ac0d;
        }

        .container {
            background: #2c2c2c;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.6);
            width: 440px;
            text-align: center;
            margin: 40px auto;
        }
        .logo {
            border-radius: 50%;
            width: 90px;
            margin-bottom: 15px;
        }
        h2 {
            margin-bottom: 10px;
            color: #f1c40f;
        }
        p {
            font-size: 14px;
            color: #ddd;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin: 12px 0 5px;
            font-weight: bold;
            color: #f1c40f;
        }
        input, button {
            width: 95%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
            border: none;
            font-size: 14px;
        }
        input[type="file"] {
            background: #444;
            color: #ddd;
        }
        button {
            background: #f1c40f;
            color: #1e1e1e;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }
        button:hover {
            background: #d4ac0d;
        }
        .message {
            margin: 15px 0;
            font-weight: bold;
        }
        .error {
            color: #e74c3c;
        }
        .preview {
            margin-top: 10px;
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .preview img {
            width: 120px;
            height: auto;
            border: 2px solid #f1c40f;
            border-radius: 8px;
        }
        footer {
            margin-top: 15px;
            font-size: 12px;
            color: #bbb;
        }
        .researchers {
            width: 90%;
            max-width: 1000px;
            background: #2c2c2c;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.6);
            text-align: center;
            margin: 40px auto;
        }
        .researchers h3 {
            color: #f1c40f;
            margin-bottom: 20px;
        }
        .researcher-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }
        .researcher {
            background: #1e1e1e;
            padding: 15px;
            border-radius: 12px;
            text-align: center;
        }
        .researcher img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 3px solid #f1c40f;
            margin-bottom: 10px;
        }
        .researcher h4 {
            margin: 8px 0 5px;
            color: #f1c40f;
        }
        .researcher p {
            font-size: 13px;
            color: #ccc;
        }

        @media (max-width: 600px) {
            .container {
                width: 95%;
                padding: 20px;
            }
            .researchers {
                padding: 20px;
            }
            .researcher img {
                width: 100px;
                height: 100px;
            }
            .researcher-list {
                grid-template-columns: 1fr; 
            }
            #admin-nav {
                top: 10px;
                left: 10px;
            }
            #admin-nav a {
                padding: 8px 12px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>

<div id="admin-nav">
    <a href="login.php">Admin Dashboard</a>
</div>

<!-- Home Section -->
<div class="container" id="home">
    <img src="palanginan_logo.jpg" alt="Barangay Palanginan Logo" class="logo">
    <h2>Barangay Palanginan Feedback Analysis System</h2>
    <p>Before submitting feedback, we need to check if you are a resident of Palanginan, Iba, Zambales.<br>
       Please upload your ID (front and back if needed) that shows your address.</p>

    <?php if (!$failedVerification): ?>
    <!-- Initial upload form -->
    <form method="post" enctype="multipart/form-data">
        <label for="idCard">Upload up to 2 ID images:</label>
        <input type="file" id="idCard" name="idCard[]" accept="image/*" multiple required onchange="previewFiles(event)">
        <div class="preview" id="preview"></div>
        <button type="submit" name="uploadID">Submit ID</button>
    </form>
    <?php else: ?>
    <!-- Retry form -->
    <div class="message error"><?php echo $message; ?></div>
    <form method="post" enctype="multipart/form-data">
        <label for="idCardRetry">Re-upload your ID:</label>
        <input type="file" id="idCardRetry" name="idCard[]" accept="image/*" multiple required onchange="previewFilesRetry(event)">
        <div class="preview" id="previewRetry"></div>
        <button type="submit" name="uploadID">Try Again</button>
    </form>
    <?php endif; ?>

    <footer>
        &copy; <?php echo date("Y"); ?> Barangay Palanginan Feedback Analysis System
    </footer>
</div>

<div class="researchers">
    <h3>Meet the Researchers</h3>
    <div class="researcher-list">
        <div class="researcher">
            <img src="meli.jpg" alt="Meli Nathalie O. Dizon">
            <h4>Meli Nathalie O. Dizon</h4>
        </div>
        <div class="researcher">
            <img src="dan.jpg" alt="Dan Angelo L. Domingo">
            <h4>Dan Angelo L. Domingo</h4>
        </div>
        <div class="researcher">
            <img src="grant.jpg" alt="Grant Cedric G. Ocbina">
            <h4>Grant Cedric G. Ocbina</h4>
        </div>
        <div class="researcher">
            <img src="jhed.jpg" alt="Jhed Cyna P. Paule">
            <h4>Jhed Cyna P. Paule</h4>
        </div>
    </div>
</div>

<script>
function previewFiles(event) {
    const preview = document.getElementById("preview");
    preview.innerHTML = "";
    const files = event.target.files;
    for (let i = 0; i < files.length; i++) {
        const img = document.createElement("img");
        img.src = URL.createObjectURL(files[i]);
        preview.appendChild(img);
    }
}
function previewFilesRetry(event) {
    const preview = document.getElementById("previewRetry");
    preview.innerHTML = "";
    const files = event.target.files;
    for (let i = 0; i < files.length; i++) {
        const img = document.createElement("img");
        img.src = URL.createObjectURL(files[i]);
        preview.appendChild(img);
    }
}
</script>
</body>
</html>
