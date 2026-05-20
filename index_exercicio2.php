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

    public function atacar()
    {
        echo "Romário atacou causando 20 de dano" . "<br>";
    }
    public function receberDano($valor)
    {
        $this->vida -= $valor;
    }
    public function mostrarVida()
    {
        echo "A vida atual é: " . $this->vida . "<br>";
    }
    public function estaVivo()
    {
        if ($this->vida > 0) {
            echo "O player esta vivo!";
        } else {
            echo "O player morreu!";
        }
    }
}

$player = new Player();

$player->setNome("Romário");
$player->setVida(100);
$player->setDano(20);

$player->atacar();

$player->receberDano(30);

$player->mostrarVida();

$player->estaVivo();
