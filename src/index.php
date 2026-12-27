<?php

function calculerTotal($prix, $quantite)
{
    return $prix * $quantite;
}

$prix = 100;
$quantite = 3;

$total = calculerTotal($prix, $quantite);

echo "Le total est : " . $total;
