<?php

require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Bucketlist.php';

// Skapa anslutningen
$database = new Database();
$pdo = $database->connect();

// Skapa Bucketlist-objektet
$bucketlist = new Bucketlist($pdo);

// Hämta alla mål från databasen
$items = $bucketlist->getAll();

require_once __DIR__ . '/includes/header.php';
?>

<section>
    <h2>Min Bucketlist</h2>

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
            <textarea
            id="description"
            name="description"
            required>
            </textarea>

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

        <ul>
            <?php foreach ($items as $item): ?>
                <li>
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
                </li>
            <?php endforeach; ?>
        </ul>

    <?php endif; ?>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
