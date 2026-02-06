<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= $title ?? "HomeController Page" ?></title>
</head>
<body>
    <h1>Home Page</h1>
    <hr />
    <div>
        <?php if (!empty($invoice)): ?>
            <h3>Invoice ID: <?= htmlspecialchars($invoice['id']) ?></h3>
            <h3>Invoice Amount: <?= htmlspecialchars($invoice['amount']) ?></h3>
            <h3>User: <?= htmlspecialchars($invoice['full_name']) ?></h3>
        <?php endif; ?>
    </div>
</body>
</html>