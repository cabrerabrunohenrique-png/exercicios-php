<?php

echo 'Boa noite, 2026 é o ano do Rio Branco de Americana Abalar as estruturas'. '<br>' . '<hr>';

$nome ='Maria';

echo "Olá {$nome}" . '<hr>' . '<br>';

function soma($n1, $n2, $n3){
    return $n1 + $n2 + $n3;
}
echo soma(100,300,500). '<br>' . '<hr>';


function soma1($n1,$n2,$n3,$n4,$n5){

    return(($n1+$n2)*$n3/$n4-$n5);
    
}
echo soma1(10,5,2,3,8). '<br>' .'<hr>';


$idade = 10;

if ($idade >= 18){
    echo("Você é maior de idade". '<br>'. '<hr>');

}else
{
    echo("Você é MENOR DE IDADE". '<br>'. '<hr>');


}

for ($i = 0; $i<=30; $i++){
        echo "{$i}". '<hr>';
}




$animal =[
    'Anta', 'Burro', 'Capivara'
];
echo "Este animal é a $animal[0]". '<br>';
echo "Este animal é o $animal[1]". '<br>';
echo "Este animal é a $animal[2]". '<br>';

for ($n = 2; $n <30; $n++ ){
        echo "{$n}". '<hr>';
}


?>  