<?php
$userId = (int) ($_GET['userId'] ?? 0);

if ($userId <= 0) {
    die('No user selected. <a href="users.php">Go back</a>');
}

$url = "https://jsonplaceholder.typicode.com/posts?userId=" . $userId;

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$body = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($status !== 200) {
    die("Could not load posts. Status: " . $status);
}

$posts = json_decode($body, true);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Posts</title>
</head>
<body>

<h1>User Posts</h1>

<?php if (empty($posts)): ?>

    <p>This user has no posts.</p>

<?php else: ?>

    <?php foreach ($posts as $post): ?>

        <h2><?php echo htmlspecialchars($post['title']); ?></h2>

        <p><?php echo htmlspecialchars($post['body']); ?></p>

        <hr>

    <?php endforeach; ?>

<?php endif; ?>

<a href="users.php">Back to Users</a>

</body>
</html>