<?php
//Super Global - send data, receive for the server, access PHP
//$_SERVER - request user & server 
//$_GET - Data from URL

// $_FILES['input name']['name'];
// $_FILES['input name']['type'];
// $_FILES['input name']['error'];
// $_FILES['input name']['size'];

$result = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['myfile']) && $_FILES['myfile']['name']) {
        $fileName = $_FILES['myfile']['name'];
        $fileType = $_FILES['myfile']['type'];
        $fileSize = $_FILES['myfile']['size'];
        $fileError = $_FILES['myfile']['error'];

        if ($fileError === UPLOAD_ERR_OK) {
            $result = "File uploaded successfully! Name: " . htmlspecialchars($fileName) . " | Type: " . htmlspecialchars($fileType) . " | Size: " . ($fileSize / 1024) . " KB";
        } else {
            $result = "File upload error (Code: " . $fileError . ")";
        }
    } else {
        $result = "No file selected (Error)";
    }
}

?>
<!DOCTYPE html>
<html>

<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>FILES Demo</title>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-96">
        <h1 class="text-2xl font-bold mb-4">$_FILES Demo</h1>

        <!-- enctype is REQUIRED for file uploads -->
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="file" name="myfile" class="w-full" />

            <button class="bg-purple-600 text-white w-full py-2 rounded-lg">
                Upload
            </button>
        </form>

        <!-- php below -->
        <?php if (isset($result) && $result !== "") : ?>
            <p class="mt-4 text-purple-700 font-semibold">
                <?= $result ?>
            <?php endif; ?>
            </p>

    </div>
</body>

</html>