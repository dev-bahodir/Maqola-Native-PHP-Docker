<?php

require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/models/Article.php';

$article = new Article($pdo);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title']);
    $author = trim($_POST['author']);

    if ($title === '' || $author === '') {

        $error = "Barcha maydonlarni to'ldiring.";

    } else {

        $article->create($title, $author);

        header("Location: index.php");
        exit;
    }
}

if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    $article->delete($id);

    header("Location: index.php");

    exit;
}

$search = trim($_GET['search'] ?? '');

if ($search !== '') {

    $articles = $article->search($search);

} else {

    $articles = $article->all();

}

?>

<?php if ($error): ?>

    <div class="alert alert-danger">

        <?= htmlspecialchars($error) ?>

    </div>

<?php endif; ?>

<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maqolalar</title>

    <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
            rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <h2 class="mb-4">
        Maqolalar boshqaruvi
    </h2>

    <div class="card mb-4">

        <div class="card-header">
            Yangi maqola
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Maqola nomi
                    </label>

                    <input
                            type="text"
                            name="title"
                            class="form-control"
                            required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Muallif
                    </label>

                    <input
                            type="text"
                            name="author"
                            class="form-control"
                            required>

                </div>

                <button
                        type="submit"
                        class="btn btn-primary">

                    Saqlash

                </button>

            </form>

        </div>

    </div>

    <form method="GET" class="mb-3">

        <div class="input-group">

            <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Maqola nomi bo'yicha qidirish"
                    value="<?= htmlspecialchars($search) ?>">

            <button class="btn btn-outline-primary">
                Qidirish
            </button>

        </div>

    </form>

    <div class="card">

        <div class="card-header">
            Maqolalar ro'yxati
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead>

                <tr>

                    <th>ID</th>

                    <th>Maqola nomi</th>

                    <th>Muallif</th>

                    <th>Qo'shilgan sana</th>

                    <th>Amal</th>

                </tr>

                </thead>

                <tbody>

                <?php foreach ($articles as $item): ?>

                    <tr>

                        <td><?= $item['id'] ?></td>

                        <td><?= htmlspecialchars($item['title']) ?></td>

                        <td><?= htmlspecialchars($item['author']) ?></td>

                        <td><?= $item['created_at'] ?></td>

                        <td>
                            <a
                                    href="?delete=<?= $item['id'] ?>"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Rostdan ham o‘chirmoqchimisiz?')">

                                O'chirish

                            </a>
                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>