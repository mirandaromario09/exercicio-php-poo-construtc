<?php

class Player
{
    private $nome;
    private $vida;
    private $dano;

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

    public function setDano($dano)
    {
        $this->dano = $dano;
    }

    public function getDano()
    {
        return $this->dano;
    }

    public function atacar($alvo)
    {
        echo $this->nome . " atacou " . $alvo->getNome() .
            " causando " . $this->dano . " de dano!<br>";

        $alvo->receberDano($this->dano);
    }

    public function receberDano($valor)
    {
        $this->vida -= $valor;
    }

    public function mostrarVida()
    {
        echo "A vida atual de " . $this->nome . " é: " . $this->vida . "<br>";
    }

    public function estaVivo()
    {
        if ($this->vida > 0) {
            echo $this->nome . " esta vivo!";
        } else {
            echo $this->nome . " morreu!";
        }
    }
}

$player1 = new Player();

$player1->setNome("Romário");
$player1->setVida(100);
$player1->setDano(20);

$player2 = new Player();

$player2->setNome("Luciano");
$player2->setVida(20);
$player2->setDano(5);

$player1->atacar($player2);
$player2->mostrarVida();
$player2->estaVivo();
