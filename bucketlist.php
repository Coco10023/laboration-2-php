<?php 

//Starta en session för CSRF-skydd
session_start();

require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Bucketlist.php';

// Skapa databasanslutning
$database = new Database();
$pdo = $database->connect();

$bucketlist = new Bucketlist($pdo);

$errors = [];

// Skapa CSRF-token om den inte redan finns
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Standardvärden för formuläret 
$name = '';
$description = '';
$priority = null;

//Hantera POST - förfrågningar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    //Kontrollera CSRF-token
    $submittedToken = $_POST['csrf_token'] ?? '';
    
    if(
        !is_string($submittedToken) ||
        !hash_equals(
            $_SESSION['csrf_token'],
            $submittedToken
    )
    ){
        http_response_code(403);
        exit('Ogiltig säkerhetstoken. Ladda om sidan.');
    }

     // Radera mål
    if (isset($_POST['delete_item'])) {

        $rawId = $_POST['id'] ?? null;
        $id = is_string($rawId)
            ? filter_var($rawId, FILTER_VALIDATE_INT)
            : false;

        if ($id !== false && $id !== null && $id > 0) {

            $bucketlist->delete($id);

            // Omdirigera efter radering för att undvika
            // att POST-förfrågan skickas igen vid omladdning
            header('Location: bucketlist.php?deleted=1');
            exit;
        }

        $errors[] = 'Ogiltigt ID för radering.';
    }

    // Lägg till nytt mål
    elseif (isset($_POST['add_item'])) {


        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';

        $name = is_string($name) ? trim($name) : '';
        $description = is_string($description)
            ? trim($description)
            : '';


        $rawPriority = $_POST['priority'] ?? null;

        $priority = is_string($rawPriority)
            ? filter_var($rawPriority, FILTER_VALIDATE_INT)
            : false;

        // Validera namn
        if ($name === '') {
            $errors[] = 'Du måste ange ett namn.';
        } elseif (preg_match_all('/./us', $name) > 100) {
            $errors[] = 'Namnet får vara högst 100 tecken.';
        }

        // Validera beskrivning
        if ($description === '') {
            $errors[] = 'Du måste ange en beskrivning.';
        }

        // Validera prioritet
        if (
            $priority === false ||
            $priority === null ||
            !in_array($priority, [1, 2, 3], true)
        ) {
            $errors[] = 'Du måste välja en giltig prioritet.';
        }

        // Spara om inmatningen är giltig
        if (empty($errors)) {

            $bucketlist->add(
                $name,
                $description,
                $priority
            );

            // Omdirigera efter POST för att förhindra
            // att samma mål läggs till igen vid omladdning
            header('Location: bucketlist.php?added=1');
            exit;
        }
    }
}

// Hämta alla mål
$items = $bucketlist->getAll();

// Läs in sidhuvudet efter formulärhanteringen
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
    <?php if (($_GET['added'] ?? '') === '1'): ?>
        <p class="success-message">
            Målet har lagts till!
        </p>
    <?php endif; ?>

    <!-- Meddelanden när ett mål har raderats -->
    <?php if (($_GET['deleted'] ?? '') === '1'): ?>
    <p class="success-message">
        Målet har raderats!
    </p>
    <?php endif; ?>


    <p>Här kan du se mina mål och drömmar.</p>

        <h3>Lägg till ett nytt mål</h3>

            <form method="POST" action="bucketlist.php">
            
            <input type = "hidden" name = "csrf_token" value = "<?= htmlspecialchars(
                $_SESSION['csrf_token'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
            >

            <label for="name">Namn på mål:</label>
            <input type="text"
                    id="name"
                    name="name"
                    maxlength="100"
                     value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                    required>

            <label for="description">Beskrivning:</label>
            <textarea id="description" name="description" 
            required><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea>

            <label for="priority">Prioritet:</label>

            <select id="priority" name="priority" required>

                <option value="" disabled <?= !in_array($priority, [1, 2, 3], true) ? 'selected' : '' ?>>
                    Välj prioritet
                </option>

                <option value="1" <?= $priority === 1 ? 'selected' : '' ?>>
                    Hög
                </option>
                <option value="2" <?= $priority === 2 ? 'selected' : '' ?>>
                     Medel
                </option>
                <option value="3" <?= $priority === 3 ? 'selected' : '' ?>>
                    Låg
                </option>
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

            <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(
                $_SESSION['csrf_token'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
        >

            <input
            type="hidden"
            name="id"
            value="<?= (int) $item['id'] ?>"
        >

            <button
            type="submit"
            name="delete_item"
            class="delete-button"
        >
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
