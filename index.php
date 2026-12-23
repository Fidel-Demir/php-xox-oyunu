<?php require_once 'game.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>PHP XOX Example</title>
    <link rel="stylesheet" href="style.css">
    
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