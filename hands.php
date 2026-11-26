<?php

namespace amount;

class hands
{
    public int $anteHands;
    public int $extraHands;
    public int $amountHands;

    public function __construct($anteHands, $extraHands, $amountHands)
    {
        $this->anteHands = $anteHands;
        $this->extraHands = $extraHands;
        $this->amountHands = $extraHands + $anteHands;
    }
    public function getHandAmount(): int
    {
        $this->amountHands = $this->anteHands + $this->extraHands;
        return $this->amountHands;
    }
}
