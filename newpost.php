<?php
$response = "";
$status = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = [
        "title" => $_POST['title'] ?? '',
        "body" => $_POST['body'] ?? '',
        "userId" => (int) ($_POST['userId'] ?? 0)
    ];

    $ch = curl_init('https://jsonplaceholder.typicode.com/posts');

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);

    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);

    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if ($status === 201) {
        $message = "201 Created";
    } else {
        $message = "Could not create post. Status: " . $status;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create New Post</title>
</head>
<body>

<h1>Create New Post</h1>

<form method="POST">

    <label>Title:</label><br>
    <input type="text" name="title" required><br><br>

    <label>Body:</label><br>
    <textarea name="body" required></textarea><br><br>

    <label>User:</label><br>

    <select name="userId">
        <?php for ($i = 1; $i <= 10; $i++): ?>
            <option value="<?php echo $i; ?>">
                User <?php echo $i; ?>
            </option>
        <?php endfor; ?>
    </select>

    <br><br>

    <button type="submit">Create Post</button>

</form>

<?php if (isset($message)): ?>

    <h2><?php echo htmlspecialchars($message); ?></h2>

    <h3>API Response:</h3>

    <pre><?php
    echo htmlspecialchars(
        json_encode(
            json_decode($response, true),
            JSON_PRETTY_PRINT
        )
    );
    ?></pre>

<?php endif; ?>

<br>
<a href="users.php">Back to Users</a>

</body>
</html>