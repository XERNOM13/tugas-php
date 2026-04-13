<?php

$arr = ['eminem', 'tupac', 'ice cube', 'biggie'];

if (is_array($arr)) {
    echo "array\n";
}else{
    echo "not array\n";
}

$nama = $arr[1];
$sub = substr($nama, 0, 3);

echo "$sub \n";

$panjang_arr = count($arr);
echo "Panjang array adalah: $panjang_arr \n";

echo 'Array sebelum diurutkan: ';
for ($i=0; $i < count($arr); $i++) { 
    echo "$arr[$i] ";
}

sort($arr);
echo "\nArray setelah diurutkan (sort): ";
for ($i=0; $i < count($arr); $i++) { 
    echo "$arr[$i] ";
}

shuffle($arr);
echo "\nArray setelah diacak (shuffle): ";
for ($i=0; $i < count($arr); $i++) { 
    echo "$arr[$i] ";
}

array_push($arr, 'mustafa');
echo "\nArray setelah ditambahkan data baru: ";
for ($i=0; $i < count($arr); $i++) { 
    echo "$arr[$i] ";
}

array_pop($arr);
echo "\nArray habsi elemen terakhir di delete: ";
for ($i=0; $i < count($arr); $i++) { 
    echo "$arr[$i] ";
}

$arr2 = ['Akbar','Malik','Hambal','Syafi'];
$arr_gab = array_merge($arr, $arr2);
echo "\nArray setelah digabung: ";
for ($i=0; $i < count($arr_gab); $i++) { 
    echo "$arr_gab[$i] ";
}

$cari_data = array_search('zayn', $arr_gab);
if ($cari_data !== false) {
    echo "\nData ada pada index ke-$cari_data";
}else {
    echo "\nData not found";
}

?>