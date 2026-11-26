<?php
class blinds
{

    public int $smallBlind;
    public int $bigBlind;
    public int $bossBlind;

    public function __construct($smallBlind, $bigBlind, $bossBlind)
    {
        $this->smallBlind = $smallBlind;
        $this->bigBlind = $bigBlind;
        $this->bossBlind = $bossBlind;
    }

    public function checkSmall(array $smallBlindScale)
    {
        $smallBlindScale = [
            '<=0' => ['chips' => 100],
            '1' => ['chips' => 300],
            '2' => ['chips' => 800],
            '3' => ['chips' => 2000],
            '4' => ['chips' => 5000],
            '5' => ['chips' => 11000],
            '6' => ['chips' => 20000],
            '7' => ['chips' => 35000],
            '8' => ['chips' => 50000],
        ];
        return $smallBlindScale;

        $key = max(0, min(8, $ante));
        return $smallBlindScale[$key];
    }

        public function checkBig(array $bigBlindScale)
    {
        $bigBlindScale = [
            '<=0' => ['chips' => 150],
            '1' => ['chips' => 450],
            '2' => ['chips' => 1200],
            '3' => ['chips' => 3000],
            '4' => ['chips' => 7500],
            '5' => ['chips' => 16500],
            '6' => ['chips' => 30000],
            '7' => ['chips' => 52500],
            '8' => ['chips' => 75000],
        ];
        return $bigBlindScale;

        $key = max(0, min(8, $ante));
        return $bigBlindScale[$key];
    }

    
        public function checkBoss(array $bossBlindScale)
    {
        $bossBlindScale = [
            '<=0' => ['chips' => 200],
            '1' => ['chips' => 600],
            '2' => ['chips' => 1600],
            '3' => ['chips' => 4000],
            '4' => ['chips' => 10000],
            '5' => ['chips' => 22000],
            '6' => ['chips' => 40000],
            '7' => ['chips' => 70000],
            '8' => ['chips' => 100000],
        ];
        return $bossBlindScale;

        $key = max(0, min(8, $ante));
        return $bossBlindScale[$key];
    }
}
