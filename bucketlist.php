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
