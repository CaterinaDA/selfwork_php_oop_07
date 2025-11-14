<?php

require_once('testa_abstract.php');
require_once('braccia_abstract.php');
require_once('gambe_abstract.php');

require_once('testa.php');
require_once('braccia.php');
require_once('gambe.php');

class IronMan{

    public $defense;
    public $attack;
    public $move;

    public static $counter = 0;


    public function __construct(Testa $difesa, Braccia $attacco, Gambe $movimento){
        $this->defense = $difesa;
        $this->attack = $attacco;
        $this->move = $movimento;

        self::$counter++;
    }


    public function defense(){
        $this->defense->defense();
    }
    public function attack(){
        $this->attack->attack();
    }
    public function move(){
        $this->move->move();
    }

    public static function contatore(){
        echo self::$counter . "\n";
    }
}


$arrayTesta = array(new Elmetto, new Occhi);
$random_testa = $arrayTesta[array_rand($arrayTesta)];

$arrayBraccia = array(new RaggioRepulsore, new GuantoInfinito);
$random_braccia = $arrayBraccia[array_rand($arrayBraccia)];

$arrayGambe = array(new Propulsore, new Corsa);
$random_gambe = $arrayGambe[array_rand($arrayGambe)];

// $iron1 = new IronMan($random_testa, $random_braccia, $random_gambe);

$esercito = [];
for ($i=0; $i < 10 ; $i++) { 
    $random_testa = $arrayTesta[array_rand($arrayTesta)];
    $random_braccia = $arrayBraccia[array_rand($arrayBraccia)];
    $random_gambe = $arrayGambe[array_rand($arrayGambe)];

    $esercito[] = new IronMan($random_testa, $random_braccia, $random_gambe);
}

foreach ($esercito as $index => $iron) {
    echo "IronMan " . ($index+1) . "\n";

    $iron->defense();
    $iron->attack();
    $iron->move();
}

IronMan::contatore();