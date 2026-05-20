<?php 

class Player
{
    private $nome;
    private $vida;
    private $cura;

    public function setNome($nome)
    {
        $this->nome = $nome;
    }
    
    public function getNome()
    {
        return $this->nome;
    }

    public function setVida($vida)
    {
        $this->vida = $vida;
    }

    public function getVida()
    {
        return $this->vida;
    }

    public function setCura($cura)
    {
        $this->cura = $cura;
    }

    public function getCura()
    {
        return $this->cura;
    }

    public function curar($alvo)
    {
        if ($alvo->getVida() > 0) {
            echo $this->getNome() . " curou o " . $alvo->getNome() . " em " . $this->getCura() . " de vida!" . "<br>";
            $alvo->receberCura($this->getCura());
        } else {
            echo $alvo->getNome() . " morreu!";
        }
    }
    public function receberCura($valor)
    {
        $this->vida += $valor;
    }
    public function mostrarVida()
    {
        if ($this->getVida() > 0) {
            echo "A vida atual de " . $this->getNome() . " é: " . $this->getVida();
        }
    }
    
}

$player1 = new Player();

$player1->setNome("Romário");
$player1->setVida(100);
$player1->setCura(40);

$player2 = new Player();

$player2->setNome("Luciano");
$player2->setVida(10);
$player2->setCura(40);

$player1->curar($player2);

$player2->mostrarVida();

