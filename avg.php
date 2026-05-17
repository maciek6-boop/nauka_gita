function obliczSrednia(array $liczby): float {
    if (empty($liczby)) {
        return 0;
    }
    
    return array_sum($liczby) / count($liczby);
}

$oceny = [4, 5, 3, 5, 2];
echo "Średnia wynosi: " . obliczSrednia($oceny); 

