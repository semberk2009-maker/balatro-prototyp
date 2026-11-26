<?php


class cards
{
    public $suit;
    public $rank;
    public $edition;

    public function __construct($rank, $suit, $edition = 'base')
    {
        $this->rank = $rank;
        $this->suit = $suit;
        $this->edition = $edition;
    }
    public function render()
    {
        $symbols = ['Hearts' => '♥', 'Diamonds' => '♦', 'Clubs' => '♣', 'Spades' => '♠'];
        $color = ($this->suit === 'Hearts' || $this->suit === 'Diamonds') ? 'red' : 'black';
        $symbol = $symbols[$this->suit];
        echo "<br><div class='card {$this->edition}' style='color: {$color};'>";
        echo "<div class='bottom'>{$this->rank} {$symbol}</div>";
        echo "</div>";
    }
}

class Deck
{
    public $points;
    public $cards = [];
    public function __construct()
    {
        $suits = ['Hearts', 'Diamonds', 'Clubs', 'Spades'];
        $ranks = ['2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K', 'A'];

        foreach ($suits as $suit) {
            foreach ($ranks as $rank) {
                $this->cards[] = new Cards($rank, $suit);
            }
        }
    }
    public function shuffleDeck()
    {
        shuffle($this->cards);
    }

    public function draw(int $amount): array
    {
        return array_splice($this->cards, 0, $amount);
    }

    public function check(array $cards)
    {
        $cardPoints = [
            '2'  => 2,
            '3'  => 3,
            '4'  => 4,
            '5'  => 5,
            '6'  => 6,
            '7'  => 7,
            '8'  => 8,
            '9'  => 9,
            '10' => 10,
            'J'  => 10,
            'Q'  => 10,
            'K'  => 10,
            'A'  => 11
        ];
        $handScores = [
            'Royal Flush'     => ['chips' => 100, 'mult' => 8],
            'Straight Flush'  => ['chips' => 100, 'mult' => 8],
            'Four of a Kind'  => ['chips' => 60,  'mult' => 7],
            'Full House'      => ['chips' => 40,  'mult' => 4],
            'Flush'           => ['chips' => 35,  'mult' => 4],
            'Straight'        => ['chips' => 30,  'mult' => 4],
            'Three of a Kind' => ['chips' => 30,  'mult' => 3],
            'Two Pair'        => ['chips' => 20,  'mult' => 2],
            'Pair'            => ['chips' => 10,  'mult' => 2],
            'High Card'       => ['chips' => 5,   'mult' => 1]
        ];

        if (empty($cards)) {
            echo "Nog geen kaarten gespeeld.";
            return;
        }

        $ranks = [];
        foreach ($cards as $card) {
            $ranks[] = $card->rank;
        }

        $suits = [];
        foreach ($cards as $card) {
            $suit[] = $card->suit;
        }

        $rankCounts = array_count_values($ranks);
        rsort($rankCounts);

        $suitCounts = array_count_values($suits);
        rsort($suitCounts);

        $pattern = 'High Card';
        if ($rankCounts[0] === 4) {
            $pattern = 'Four of a Kind';
        } elseif ($rankCounts[0] === 3 && isset($rankCounts[1]) && $rankCounts[1] === 2) {
            $pattern = 'Full House';
        } elseif ($rankCounts[0] === 3) {
            $pattern = 'Three of a Kind';
        } elseif ($rankCounts[0] === 2 && isset($rankCounts[1]) && $rankCounts[1] === 2) {
            $pattern = 'Two Pair';
        } elseif ($rankCounts[0] === 2) {
            $pattern = 'Pair';
        }

        echo "Gevonden patroon: " . $pattern;

        $baseChips = $handScores[$pattern]['chips'];
        $mult      = $handScores[$pattern]['mult'];

        $extraChips = 0;
        foreach ($cards as $card) {
            $extraChips += $cardPoints[$card->rank];
        }

        $handScore = ($baseChips + $extraChips) * $mult;
        $this->points += $handScore;

        return "{$pattern}: ({$baseChips} + {$extraChips} kaarten) x {$mult} Mult = {$handScore} punten!";
    }
}
