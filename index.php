<?php 

class Player
{

    private $nome;
    private $vida;
    private $cura;

    public function __construct($nome, $vida, $cura)
    {
        $this->nome = $nome;
        $this->vida = $vida;
        $this->cura = $cura;
    }
    
    public function getNome()
    {
        return $this->nome;
    }

    public function getVida()
    {
        return $this->vida;
    }

    public function getCura()
    {
        return $this->cura;
    }

    public function curarAlvo($alvo)
    {
        if($alvo->vida > 0){
            $alvo->receberCura($this->getCura());
        } else {
            echo "Não foi possivel curar " . $alvo->getNome() . " pois ele morreu<br>";
        }
    }

    public function receberCura($valor)
    {
        $this->vida += $valor;
    }
    
    public function mostrarVida()
    {
        if($this->getVida() > 0){
            echo $this->getNome() . " sobreviveu e ficou com " . $this->getVida() . " de vida!<br>"; 
        } else {
            echo $this->getNome() . " morreu!";
        }
    }
}

$player1 = new Player("Romarío" , 100, -25);
$player2 = new Player("Luciano", 5, 20);

$player1->curarAlvo($player2);
$player2->mostrarVida();






?>