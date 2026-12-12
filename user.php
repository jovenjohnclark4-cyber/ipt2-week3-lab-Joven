<?php
$url = 'https://jsonplaceholder.typicode.com/users';

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$body = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($status !== 200) {
    die("Could not load users. Status: " . $status);
}

$users = json_decode($body, true);

if (!$users) {
    die("No users found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Directory</title>
</head>
<body>

<h1>Mini User Directory</h1>

<p><?php echo count($users); ?> users loaded.</p>

<a href="newpost.php">Create New Post</a>

<table border="1" cellpadding="10">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>City</th>
    <th>Company</th>
</tr>

<?php foreach ($users as $u): ?>
<tr>
    <td>
        <a href="posts.php?userId=<?php echo (int)$u['id']; ?>">
            <?php echo htmlspecialchars($u['name']); ?>
        </a>
    </td>

    <td><?php echo htmlspecialchars($u['email']); ?></td>

    <td><?php echo htmlspecialchars($u['address']['city']); ?></td>

    <td><?php echo htmlspecialchars($u['company']['name']); ?></td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>