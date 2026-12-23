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
    header('Location: ' . $_SERVER['PHP_SELF']); exit;
}
?>
<html>
<head>
    <title>PHP XOX Example</title>
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        #kapsayici {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        #kapsayici > div {
            display: flex;
            gap: 8px;
        }
        #kapsayici button {
            width: 110px;
            height: 110px;
            background-color: #f0f0f0;;
            border: 1px solid #a1a1a1;
            font-size: 32px;
        }
        #kapsayici button:disabled {
            color: #000000 ;
            opacity: 1 !important;     
            cursor: not-allowed;       
        }
        #kapsayici #sifirlama_butonu{
            background-color:#f0f0f0 !important;
            width: 346px;
            height:100px;
        }
        #kapsayici button.x{
            width: 110px;
            height: 110px;
            background-color: green;
            color: white !important;
            border: 1px solid #a1a1a1;
            font-size: 32px;
        }
        #kapsayici button.o{
            width: 110px;
            height: 110px;
            background-color: blue;
            color: white !important;
            border: 1px solid #a1a1a1;
            font-size: 32px;
        }
        #kapsayici button.beraberlik{
            width: 110px;
            height: 110px;
            background-color: #ffc107;
            color: black;
            border: 1px solid #a1a1a1;
            font-size: 32px;
        }
    </style>
</head>
<body>
<form method="post" action="">
<div id="kapsayici">

<?php
$valueSayaci = 0;
for ($i = 0; $i < 3; $i++){
    $tahta = $_SESSION["tahta"];
    ?>
        <div>
            <?php 
                for ($j = 0; $j < 3; $j++){
                    $butonClass = ($butonRenk == "beraberlik") ? "beraberlik" : "";
                    if (in_array($valueSayaci, $_SESSION["kazananButonlar"])){
                        $butonClass = ($tahta[$valueSayaci] == "X") ? "x": "o";
                    }
                    ?> <button class="<?= $butonClass ?>" <?= $kilit ?> name="hucre" value="<?= $valueSayaci ?>"><?= $tahta[$valueSayaci] ?? '' ?>
                </button><?php 
                $valueSayaci+=1;
                }
        ?>
        </div>
        <?php
    }
?>
        <button id="sifirlama_butonu" name="sifirla">Sıfırla </button>
    </div>
</form>
</body>
</html>
