<?php
$ingilizce = array(
    "Challenge",
    "Confident",
    "Decision",
    "Require",
    "Advantage",
    "Disadvantage",
    "Knowledge",
    "Responsibility",
    "Successful",
    "Necessary",
    "Particularly",
    "Independent",
    "Unexpected",
    "Coronation",
    "Heir",
    "Noble",
    "Conquer",
    "Curious",
    "Ordinary",
    "Rarely",
    "Generous",
    "Dramatic",
    "Value",
    "Hospital",
    "Bridge",
    "Brilliant",
    "Knight",
    "Castle",
    "Computer",
    "Perfume",
    "Reliable",
    "Medicine"
);

$turkce = array(
    "Zorluk",
    "Kendine güvenen",
    "Karar",
    "Gerektirmek",
    "Avantaj",
    "Dezavantaj",
    "Bilgi",
    "Sorumluluk",
    "Başarılı",
    "Gerekli",
    "Özellikle",
    "Bağımsız",
    "Beklenmedik",
    "Taç giyme töreni",
    "Varis",
    "Soylu",
    "Fethetmek",
    "Meraklı",
    "Sıradan",
    "Nadiren",
    "Cömert",
    "Dramatik",
    "Değer / Değer vermek",
    "Hastane",
    "Köprü",
    "Muhteşem / Zeki",
    "Şövalye",
    "Şato / Kale",
    "Bilgisayar",
    "Parfüm",
    "Güvenilir",
    "İlaç"
);
$sira=0;
$dogruSayisi=0;
if(isset($_POST["sira"])){
    $sira=$_POST["sira"];
}
if (isset($_POST["dogruSayisi"])) {
    $dogruSayisi = $_POST["dogruSayisi"];
}
if(isset($_POST["sonraki"])){
    $sira++;
}
$mesaj="";
$kontrolEdildi=false;
if (isset($_POST["cevap"]) && trim($_POST["cevap"]) != "" && $sira < count($ingilizce)) {
    $kontrolEdildi=true;
    $girilen = str_replace("İ", "i", trim($_POST["cevap"]));
    $dogru = str_replace("İ", "i", $turkce[$sira]);
    if(mb_strtolower($girilen) == mb_strtolower($dogru)){
        $mesaj="Doğru cevap";
        $sonucsinifi="dogru";
        $dogruSayisi++;
     } else {
        $mesaj = "Yanlış cevap! Doğru cevap: " . $turkce[$sira];
        $sonucsinifi="yanlis";
    }

}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelime çalışması</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <div class="kelime-kapsayıcı">
            <h2>Kelime çalışması</h2>
        <section class="bölüm kelime-karti">
            <div class="puan-alani">
                <div class="puan-kutusu">
                    <h3><?php echo $dogruSayisi; ?> / 32</h3>
                    <p>Doğru cevap</p>
                </div>
            </div>
            <?php if ($sira < count($ingilizce)) { ?>
            <p class="kelime-sayaci">KELİME <?php echo $sira + 1; ?> / 32</p>
            <h2><?php echo $ingilizce[$sira]; ?></h2>
            <p>Bu kelimenin Türkçe anlamı nedir?</p>
            <?php if (!$kontrolEdildi){ ?>
            <form action="kelimeler.php" method="post">
                <label for="cevap">Türkçe anlamı:</label>
                <input type="hidden" name="sira" Value="<?php echo $sira; ?>">
                <input type="hidden" name="dogruSayisi" Value="<?php echo $dogruSayisi; ?>">
                <input type="text" id="cevap" name="cevap" required>
                <button type="submit">cevabı kontrol et</button>
            </form>
            <?php } else { ?>
            <form action="kelimeler.php" method="post">
                <input type="hidden" name="sira" Value="<?php echo $sira; ?>">
                <input type="hidden" name="dogruSayisi" Value="<?php echo $dogruSayisi; ?>">
                <button type="submit" name="sonraki">Sonraki kelime</button>
            </form>
            <?php } ?>
            <?php
            if ($mesaj !=""){
                echo "<p class='$sonucsinifi'>$mesaj</p>";
            }
            ?>
            <?php } else { ?>
            <p class="kelime-sayaci">TEST TAMAMLANDI</p>
            <h2>Tebrikler!</h2>
            <p>32 kelimenin tamamını bitirdin!</p>
            <form action="kelimeler.php" method="post">
                <button type="submit">Yeniden başla</button>
            </form>
            <?php } ?>
            <p><a href="index.php">Ana sayfaya dön</a></p>
        </section>
        </div>
    </main>
</body>
</html>