<?php 

class Player

{
    private $nome;
    private $vida;
    private $mana_pull;
    private $custo_mana;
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

        public function setManaPull($mana_pull)
    {
        $this->mana_pull = $mana_pull;
    }
    
    public function getManaPull()
    {
        return $this->mana_pull;
    }

        public function setCustoMana($custo_mana)
    {
        $this->custo_mana = $custo_mana;
    }
    
    public function getCustoMana()
    {
        return $this->custo_mana;
    }

        public function setDano($dano)
    {
        $this->dano = $dano;
    }
    
    public function getDano()
    {
        return $this->dano;
    }

    public function usarSkill($alvo)
    {
        if  ($this->getManaPull() >= $this->getCustoMana()){
            $this->setManaPull($this->getManaPull() - $this->getCustoMana());
            $alvo->receberDano($this->getDano());
        } else {
            die ($this->getNome() . " não tem mana o suficiente, game-over");
        }
    }
    public function receberDano($valor)
    {
        $this->vida -= $valor;
    }
    public function mostrarStatus()
    {
        if ($this->vida > 0){
        echo $this->nome . "<br> vida atual: " . $this->vida . "<br> mana atual: " . $this->mana_pull . "<br>" . "<br>"; 
        } else {
            echo $this->nome . " morreu!";
        } 
    }

}   
$player1 = new Player();

$player1->setNome("Romário");
$player1->setVida(100);
$player1->setManaPull(50);
$player1->setCustoMana(50);
$player1->setDano(50);

$player2 = new Player();

$player2->setNome("Luciano");
$player2->setVida(100);
$player2->setManaPull(50);
$player2->setCustoMana(10);
$player2->setDano(10);

$player1->usarSkill($player2);
$player1->mostrarStatus();
$player2->mostrarStatus();

?>