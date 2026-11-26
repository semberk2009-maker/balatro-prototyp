<?php
require_once('cards.php');

require 'Hands.php';

use amount\Hands;

$hands = new Hands(3, 2, 0);
echo $hands->getHandAmount();

// start session
session_start();
// amount to draw.
$amount = 8;
// reset post
if (isset($_POST['reset_game'])) {
    unset($_SESSION['shuffled'], $_SESSION['deck'], $_SESSION['hand'], $_SESSION['last_played'], $_SESSION['score_message']);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// check if the deck is shuffled, exist and hand exists.
if (empty($_SESSION['shuffled']) || empty($_SESSION['deck']) || empty($_SESSION['hand'])) {
    $deck = new Deck();
    $deck->shuffleDeck();
    $hand = $deck->draw($amount);

    $_SESSION['deck'] = $deck;
    $_SESSION['hand'] = $hand;
    $_SESSION['shuffled'] = true;
} else {
    $deck = $_SESSION['deck'];
    $hand = $_SESSION['hand'];
}

// retrieve previously played cards from session to display them once
$selectedCards = $_SESSION['last_played'] ?? [];
unset($_SESSION['last_played']);

// remove the cards from hand.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selected_cards'])) {
    // Alleen PHP-check: maximaal 5 kaarten toegestaan
    if (count($_POST['selected_cards']) > 5) {
        $_SESSION['score_message'] = "<span style='color: red; font-weight: bold;'>Je mag maximaal 5 kaarten tegelijk kiezen!</span>";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $selectedCards = [];
    foreach ($_POST['selected_cards'] as $index) {
        if (isset($hand[$index])) {
            $selectedCards[] = $hand[$index];
            unset($hand[$index]);
        }
    }

    $hand = array_values($hand);
    // check how many cards to draw.
    $cardsToDraw = min(count($selectedCards), count($deck->cards));
    // if cardstodraw is more than 0 draw amount of cardstodraw from deck
    if ($cardsToDraw > 0) {
        $drawnCards = $deck->draw($cardsToDraw);
        // if the amount of drawcards are not empty merge the hand and drawncards arrays.
        if (!empty($drawnCards)) {
            $hand = array_merge($hand, $drawnCards);
        }
    }

    // Kijk op welke knop de speler heeft gedrukt
    if (isset($_POST['play_cards'])) {
        $_SESSION['score_message'] = $deck->check($selectedCards);
    } elseif (isset($_POST['discard_cards'])) {
        $count = count($selectedCards);
        $_SESSION['score_message'] = "Je hebt {$count} kaart(en) weggegooid.";
    }

    // save state and last played cards
    $_SESSION['hand'] = $hand;
    $_SESSION['deck'] = $deck;
    $_SESSION['last_played'] = $selectedCards;

    // redirect to prevent form resubmission on page refresh
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balatro-Prototype</title>
</head>

<body>
    <form id="card-form" method="POST">
        <div class="hand">
            <?php
            foreach ($hand as $index => $card): ?>
                <label>
                    <?php $card->render(); ?>
                    <input type="checkbox" name="selected_cards[]" value="<?php echo $index ?>">
                </label>
            <?php endforeach; ?>
        </div>
        <p id="deck-count">Cards left in deck: <?= count($deck->cards) ?></p>
        <p><strong>Total Points:</strong> <?= $deck->points ?? 0 ?></p>
        <br>
        <?php if (count($hand) > 0): ?>
            <input type="submit" name="play_cards" value="Play">
            <input type="submit" name="discard_cards" value="Discard">
        <?php else: ?>
            <p>You have no cards left.</p>
        <?php endif; ?>
    </form>

    <br>

    <form method="POST">
        <button type="submit" name="reset_game">New Game / Shuffle Deck</button>
    </form>

    <p><?= $_SESSION['score_message'] ?? 'Nog geen kaarten gespeeld.' ?></p>
    <hr>
    <h3>How to Play - Poker Hands</h3>
    <p>Selecteer <strong>1 tot 5 kaarten</strong> en klik op <strong>Play</strong> om punten te scoren, of op <strong>Discard</strong> om nieuwe kaarten te trekken.</p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Patroon (Hand)</th>
                <th>Aantal kaarten</th>
                <th>Uitleg</th>
                <th>Basispunten (Chips × Mult)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Royal Flush</strong></td>
                <td>5 kaarten</td>
                <td>10, J, Q, K, A van dezelfde soort (kleur)</td>
                <td>100 × 8</td>
            </tr>
            <tr>
                <td><strong>Straight Flush</strong></td>
                <td>5 kaarten</td>
                <td>5 opeenvolgende kaarten van dezelfde soort</td>
                <td>100 × 8</td>
            </tr>
            <tr>
                <td><strong>Four of a Kind</strong></td>
                <td>4 kaarten</td>
                <td>4 kaarten met exact dezelfde waarde</td>
                <td>60 × 7</td>
            </tr>
            <tr>
                <td><strong>Full House</strong></td>
                <td>5 kaarten</td>
                <td>3 gelijke kaarten + 2 gelijke kaarten</td>
                <td>40 × 4</td>
            </tr>
            <tr>
                <td><strong>Flush</strong></td>
                <td>5 kaarten</td>
                <td>5 kaarten van dezelfde soort (kleur)</td>
                <td>35 × 4</td>
            </tr>
            <tr>
                <td><strong>Straight</strong></td>
                <td>5 kaarten</td>
                <td>5 opeenvolgende waardes (bijv. 4, 5, 6, 7, 8)</td>
                <td>30 × 4</td>
            </tr>
            <tr>
                <td><strong>Three of a Kind</strong></td>
                <td>3 kaarten</td>
                <td>3 kaarten met exact dezelfde waarde</td>
                <td>30 × 3</td>
            </tr>
            <tr>
                <td><strong>Two Pair</strong></td>
                <td>4 kaarten</td>
                <td>2 verschillende paren (bijv. twee 8-en en twee Koningen)</td>
                <td>20 × 2</td>
            </tr>
            <tr>
                <td><strong>Pair</strong></td>
                <td>2 kaarten</td>
                <td>2 kaarten met exact dezelfde waarde</td>
                <td>10 × 2</td>
            </tr>
            <tr>
                <td><strong>High Card</strong></td>
                <td>1 kaart</td>
                <td>Geen combinatie; alleen de hoogste kaart telt</td>
                <td>5 × 1</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
