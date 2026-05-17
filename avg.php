function obliczSrednia(array $liczby): float {
    if (empty($liczby)) {
        return 0;
    }
    
    return array_sum($liczby) / count($liczby);
}

$oceny = [4, 5, 3, 5, 2];
echo "Średnia wynosi: " . obliczSrednia($oceny); 

function obliczSredniaWazona(array $dane): float {
    $sumaIloczynow = 0;
    $sumaWag = 0;

    foreach ($dane as $element) {
        if (isset($element['wartosc'], $element['waga'])) {
            $sumaIloczynow += $element['wartosc'] * $element['waga'];
            $sumaWag += $element['waga'];
        }
    }

    if ($sumaWag === 0) {
        return 0;
    }

    return $sumaIloczynow / $sumaWag;
}
