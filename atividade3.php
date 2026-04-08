<?php

$paises = array();

for ($i = 0; $i < 5; $i++) { 
    $array ['nome'] = readline("nome: ");
    $array ['continente'] = readline("continente: ");
    $array ['Habitantes'] = readline("quantidade de habitantes: ");
    
    array_push($paises, $array);
}

foreach ($paises as $p) {
    print "nome do país: $p[nome]\nContinente: $p[continente]\nHabitantes: $p[Habitantes] \n\n";
    
}
