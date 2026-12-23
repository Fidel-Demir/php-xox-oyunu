<?php

session_start();

$kilit = "";
$butonRenk = 0;
$butonClass ??= "";

if (!isset($_SESSION["tahta"])){
    $_SESSION["tahta"] = ['', '', '', '', '', '', '', '', ''];
    $_SESSION["sira"] ??= "X";
    $_SESSION["kazanan"] ??= "";
    $_SESSION["kazananButonlar"] = [];
    }

$ksiralar = [
    [0,1,2], [0,3,6], [0,4,8], [1,4,7], 
    [2,4,6], [2,5,8], [3,4,5], [6,7,8]
];

function kazananBelirleme(array $ksiralar, array $tahta){
    foreach ($ksiralar as [$x, $y, $z]){
         if ($tahta[$x] != "" && $tahta[$x] == $tahta[$y] && $tahta[$y] == $tahta[$z])
            { $_SESSION["kazanan"] = $_SESSION["sira"];  $_SESSION["kazananButonlar"] = [$x, $y, $z]; return;}
    }
    if (!in_array("", $_SESSION["tahta"])){
        $_SESSION["kazanan"] = "beraberlik";
        return;
    }
}
  
$t = $_SESSION["tahta"];
if (isset($_POST["hucre"]) && $_SESSION["kazanan"] == ""){
    $i = $_POST["hucre"];
    if ($_SESSION["tahta"][$i] === ''){
        
        $_SESSION["tahta"][$i] = $_SESSION["sira"];
        $t = $_SESSION["tahta"];

        kazananBelirleme($ksiralar, $t);

        $_SESSION["sira"] = $_SESSION["sira"] == "X" ? "O": "X";
    }
}

if ($_SESSION["kazanan"] != ""){
    $kilit = "disabled";
    if ($_SESSION["kazanan"] == "X"){$butonRenk = "x";}
    elseif ($_SESSION["kazanan"] == "O"){$butonRenk = "o";}
    else{$butonRenk = "beraberlik";}
}

if (isset($_POST["sifirla"])){
    unset($_SESSION["tahta"], $_SESSION["sira"], $_SESSION["kazanan"], $_SESSION["kazananButonlar"]);
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>