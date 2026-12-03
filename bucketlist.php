<?php

require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Bucketlist.php';

$database = new Database();
$pdo = $database->connect();

$bucketlist = new Bucketlist($pdo);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_item'])) {
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    if ($id !== false && $id !== null && $id > 0) {
        $bucketlist->delete($id);
        header('Location: bucketlist.php?deleted=1');
        exit;
    }
    $errors[] ='Ogiltigt ID för radering.';
}

// Hantera formuläret
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['add_item'])) {

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priority = filter_var(
        $_POST['priority'] ?? null,
        FILTER_VALIDATE_INT
    );

    // Validera inmatningen
    if ($name === '') {
        $errors[] = 'Du måste ange ett namn.';
    } elseif (mb_strlen($name) > 100) {
        $errors[] = 'Namnet får vara högst 100 tecken.';
    }

    if ($description === '') {
        $errors[] = 'Du måste ange en beskrivning.';
    }

    if ($priority === false || $priority === null
        || !in_array($priority, [1, 2, 3], true)) {
        $errors[] = 'Du måste välja en giltig prioritet.';
    }

    // Spara om inga fel finns
    if (empty($errors)) {
        $bucketlist->add($name, $description, $priority);

        header('Location: bucketlist.php?added=1');
        exit;
    }
}

// Hämta alla mål
$items = $bucketlist->getAll();

require_once __DIR__ . '/includes/header.php';
?>


<section>
    <h2>Min Bucketlist</h2>

    <!-- Visa felmeddelanden -->
    <?php if (!empty($errors)): ?>
        <div class="error-messages" role="alert">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Meddelanden när ett mål har lagts till -->
    <?php if (isset($_GET['added'])): ?>
        <p class="success-message">
            Målet har lagts till!
        </p>
    <?php endif; ?>

    <!-- Meddelanden när ett mål har raderats -->
    <?php if (isset($_GET['deleted'])): ?>
    <p class="success-message">
        Målet har raderats!
    </p>
    <?php endif; ?>


    <p>Här kan du se mina mål och drömmar.</p>

        <h3>Lägg till ett nytt mål</h3>

            <form method="POST" action="bucketlist.php">
            <label for="name">Namn på mål:</label>
            <input type="text"
                    id="name"
                    name="name"
                    maxlength="100"
                    required>

            <label for="description">Beskrivning:</label>
            <textarea id="description" name="description" required></textarea>

            <label for="priority">Prioritet:</label>
            <select id="priority" name="priority" required>
            <option value="1">Hög</option>
            <option value="2">Medel</option>
            <option value="3">Låg</option>
            </select>

            <button type="submit" name="add_item">
            Lägg till mål
            </button>
            </form>

    <?php if (empty($items)): ?>
        <p>Din bucketlist är tom.</p>
    <?php else: ?>

        <ul class = "bucketlist-items">
            <?php foreach ($items as $item): ?>
                <li class = "bucketlist-item">
                    <h3>
                        <?= htmlspecialchars($item['name']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($item['description']) ?>
                    </p>

                    <p>
                        Prioritet:
                        <?= (int) $item['priority'] ?>
                    </p>

                    <p>
                        Tillagd:
                        <?= htmlspecialchars($item['created_at']) ?>
                    </p>

                    <!-- Raderingsknappen -->
                    <form method="POST" action="bucketlist.php">
                    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>"
    >
                    <button type="submit" name="delete_item" class="delete-button">
                        Radera
                    </button>
                    </form>

                </li>
            <?php endforeach; ?>
        </ul>

    <?php endif; ?>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
