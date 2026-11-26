<?php
class profile
{
    public $money;
    public $ante;
    public $points;
    function set_details($money, $ante, $points)
    {
        $this->money = $money;
        $this->ante = $ante;
        $this->points = $points;
    }
    function get_details()
    {
        echo "money: " . $this->money . "<br>" . "ante: " . $this->ante . "<br>" . "Points: " . $this->points . "<br><br>";
    }
}
