<?php

//1. Apgrieztais Bubble Sort (dilstošā secībā)

function bubbleSortDilst($arr) {
    $n = count($arr);

    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {

            if ($arr[$j] < $arr[$j + 1]) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }
        }
    }
    return $arr;
}

$input1 = [20, 5, 1, 8, 15, 3];
echo "1. Apgrieztais Bubble Sort rezultāts:\n";
print_r(bubbleSortDilst($input1));
echo '<br>';
echo '<br>';

//2. Bubble Sort ar Skaitītāju

function bubbleSortSkait($arr) {
    $n = count($arr);
    $count = 0;

    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {

            if ($arr[$j] > $arr[$j + 1]) {
                
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;

                $count++; 
            }
        }
    }

    return $count; 
}

$input2 = [5, 1, 4, 2, 8];
echo "\n2. Bubble Sort ar skaitītāju – kopējais maiņu skaits: ";
echo bubbleSortSkait($input2);
echo '<br>';
echo '<br>';

//3. Selection Sort ar String (alfabētiski A → Z)

function selectionSort($arr) {
    $n = count($arr);

    for ($i = 0; $i < $n - 1; $i++) {
        $minIndex = $i;

        for ($j = $i + 1; $j < $n; $j++) {
            if ($arr[$j] < $arr[$minIndex]) {
                $minIndex = $j;
            }
        }

        $temp = $arr[$i];
        $arr[$i] = $arr[$minIndex];
        $arr[$minIndex] = $temp;
    }

    return $arr;
}

$input3 = ["Melon", "Apple", "Zebra", "Grape"];
echo "\n\n3. Selection Sort (A-Z) rezultāts:\n";
print_r(selectionSort($input3));
echo '<br>';
echo '<br>';


//4. Insertion Sort (Dilstošs alfabēts – Z → A)

function insertionSortDilst($arr) {
    $n = count($arr);

    for ($i = 1; $i < $n; $i++) {
        $key = $arr[$i];
        $j = $i - 1;

        while ($j >= 0 && $arr[$j] < $key) {
            $arr[$j + 1] = $arr[$j];
            $j--;
        }

        $arr[$j + 1] = $key;
    }

    return $arr;
}

$input4 = ["Melon", "Apple", "Zebra", "Grape"];
echo "\n4. Insertion Sort dilstoši (Z-A) rezultāts:\n";
print_r(insertionSortDilst($input4));
echo '<br>';
echo '<br>';


// 5. Robežgadījums (Dublikāti)
// Izmantots Selection Sort
// Loģika: ja ir dublikāti, tie netiek īpaši apstrādāti —
// tie salīdzinās kā vienādi un vienkārši paliek blakus,
// nezaudējot kārtību starp sevi.

function selectionSortWithDuplicates($arr) {
    $n = count($arr);

    for ($i = 0; $i < $n - 1; $i++) {
        $minIndex = $i;

        for ($j = $i + 1; $j < $n; $j++) {
            if ($arr[$j] < $arr[$minIndex]) {
                $minIndex = $j;
            }
        }

        $temp = $arr[$i];
        $arr[$i] = $arr[$minIndex];
        $arr[$minIndex] = $temp;
    }

    return $arr;
}

$input5 = [7, 3, 5, 3, 1, 7];
echo "5. Robežgadījums (Dublikāti) rezultāts:\n";
print_r(selectionSortWithDuplicates($input5));
echo "<br>";
echo '<br>';


// 6. Tuples kārtošana (Primārais kritērijs – dilstoši)
// Kārtojam pēc otrā elementa (Atzīmes) dilstošā secībā.
// izmantojam Bubble Sort, salīdzinām arr[j][1]

function bubbleSortTuplesPrimary($arr) {
    $n = count($arr);

    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {

            if ($arr[$j][1] < $arr[$j + 1][1]) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }
        }
    }

    return $arr;
}

$input6 = [[101, 85], [102, 70], [103, 95]];
echo "6. Tuples kārtošana pēc atzīmes (dilstoši):\n";
print_r(bubbleSortTuplesPrimary($input6));
echo "<br>";
echo '<br>';


// 7. Tuples kārtošana (Sekundārais kritērijs)
// Kārtojam tūrisma datus pēc 2 kritērijiem (Bubble Sort):
//  1) pēc valsts nosaukuma (A → Z)
//  2) ja vienādi — pēc cenas (mazākā pirmā)

function bubbleSortTuplesSecondary($arr) {
    $n = count($arr);

    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {

            $countryA = $arr[$j][0];
            $countryB = $arr[$j + 1][0];
            $priceA   = $arr[$j][1];
            $priceB   = $arr[$j + 1][1];

 
            if ($countryA > $countryB) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }

            else if ($countryA === $countryB && $priceA > $priceB) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }

        }
    }

    return $arr;
}

$input7 = [["Latvia", 300], ["Lithuania", 100], ["Latvia", 200]];
echo "7. Tuples kārtošana (Valsts → Cena):\n";
print_r(bubbleSortTuplesSecondary($input7));
echo "<br>";
echo '<br>';


// 8. Negatīvo un Pozitīvo skaitļu nodalīšana
// Visi negatīvie pa kreisi, pozitīvie + nulle pa labi.
// Iekšējā secība nav svarīga.

function separateNegPos($arr) {
    $neg = [];
    $pos = [];

    foreach ($arr as $value) {
        if ($value < 0) {
            $neg[] = $value;
        } else {
            $pos[] = $value;
        }
    }

    return array_merge($neg, $pos);
}

$input8 = [5, -2, 8, -5, 10, 0, -10];
echo "8. Negatīvo un pozitīvo skaitļu nodalīšana:\n";
print_r(separateNegPos($input8));
echo "<br>";
echo '<br>';




