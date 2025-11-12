<?php

namespace App\Taxe;


class CalculatorTaxe
{
    
    public function calculerTVA(float $prixHT): float
    {
        return $prixHT * 0.20;
    }

    
    public function calculerTTC(float $prixHT): float
    {
        
        $tva = $this->calculerTVA($prixHT);
        return $prixHT + $tva;
    }
}