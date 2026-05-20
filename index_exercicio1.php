<?php

class Bow
{

    private $nomeBase;
    private $physicalDamage;
    private $criticalChance;
    private $attackSpeed;

//////////////////////////////////////////////////////////////////////////////////////// 
        
    public function setNomeBase($nomeBase)      //SET   $nomeBase
    {
        $this->nomeBase = $nomeBase;
    }    
        
    public function getNomeBase()      //GET    $nomeBase
    {
        return $this->nomeBase;
    }
    
    public function atacar()     //MET
    {
        echo $this->nomeBase . " atacou" . "<br>";
    }

//////////////////////////////////////////////////////////////////////////////////////// 

    public function setPhysicalDamage($physicalDamage)      //SET   $physicalDamage
    {
        $this->physicalDamage = $physicalDamage;
    }  

    public function getPhysicalDamage()      //GET  $physicalDamage
    {
        return $this->physicalDamage;
    }

    public function setAttackSpeed($attackSpeed)        //SET   $attackSpeed
    {
        $this->attackSpeed = $attackSpeed;
    }

    public function getAttackSpeed()        //GET   $attackSpeed
    {
        return $this->attackSpeed;
    }

    public function mostrarDPS()        //MET
    {
        return $this->physicalDamage * $this->attackSpeed;
    }

//////////////////////////////////////////////////////////////////////////////////////// 

    public function setCriticalChance($criticalChance)      //SET   $criticalChance
    {
        $this->criticalChance = $criticalChance;
    }
    
    public function getCriticalChance()     //GET   $criticalChance
    {
        return $this->criticalChance;
    }

    public function ehCritico()      //MET
    {
        if ($this->criticalChance >= 5) {
            echo "Alta chance de crítico!";
        } else {
            echo "Baixa chance de crítico!";
        }
    }
}

$bow = new Bow();

$bow->setNomeBase("Short Bow");
$bow->setPhysicalDamage(10);
$bow->setCriticalChance(5);
$bow->setAttackSpeed(5);

$bow->atacar();

echo "DPS: " . $bow->mostrarDPS() . "<br>";

$bow->ehCritico();
