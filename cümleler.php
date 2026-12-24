<?php
$sorular = array(
    "Old Trafford is known as the ___ of Dreams.",
    "Kadıköy still misses its ___. The ___ may have left Kadıköy, but the magic he left behind never faded.",
    "In an HTML form, an input with the ___ attribute cannot be left empty.",
    "HTML code is displayed in a ___.",
    "Although the journey was long, the beautiful view made it ___.",
    "The painting was so detailed that it took the artist several months to ___ it.",
    "This website was created as part of a university ___.",
    "Before buying something expensive, I always ___ the prices.",
    "When the singer finished her song, the entire audience stood up and ___.",
    "On Venus, one day is actually ___ than one year."
);

$secenekler = array(
    array("Theatre", "Hospital", "Castle"),
    array("Legendary - Doctor", "Ordinary - Teacher", "Brilliant - Artist"),
    array("Optional", "Required", "Hidden"),
    array("Server", "Browser", "Editor"),
    array("Worthwhile", "Useless", "Ordinary"),
    array("Destroy", "Compare", "Create"),
    array("Competition", "Project", "Lesson"),
    array("Borrow", "Compare", "Explain"),
    array("Whispered", "Applauded", "Disappeared"),
    array("Shorter", "Wider", "Longer")
);

$harfler = array("A", "B", "C");
$dogruCevaplar = array(0, 0, 1, 1, 0, 2, 1, 1, 1, 2);

$sira = 0;
$dogruSayisi = 0;

if (isset($_POST["sira"])) {
    $sira = $_POST["sira"];
}

if (isset($_POST["dogruSayisi"])) {
    $dogruSayisi = $_POST["dogruSayisi"];
}

if (isset($_POST["sonraki"])) {
    $sira++;
}

$mesaj = "";
$sonucsinifi = "";
$kontrolEdildi = false;

if (isset($_POST["cevap"]) && $sira < count($sorular)) {
    $kontrolEdildi = true;

    if ($_POST["cevap"] == $dogruCevaplar[$sira]) {
        $mesaj = "Doğru cevap!";
        $sonucsinifi = "dogru";
        $dogruSayisi++;
    } else {
        $mesaj = "Yanlış cevap! Doğru cevap: " . $secenekler[$sira][$dogruCevaplar[$sira]];
        $sonucsinifi = "yanlis";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cümle tamamlama</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="cümle-alani">
    <div class="kelime-kapsayıcı">
        <h2>Cümle tamamlama</h2>

        <section class="cümle-kart">

        <?php if ($sira < count($sorular)) { ?>

            <div class="puan-alani">
                <div class="puan-kutusu">
                    <h3><?php echo $dogruSayisi; ?> / <?php echo count($sorular); ?></h3>
                    <p>Doğru cevap</p>
                </div>
            </div>

            <div class="kart-ust">
                <span>CÜMLE <?php echo $sira + 1; ?> / <?php echo count($sorular); ?></span>
            </div>

            <h1><?php echo $sorular[$sira]; ?></h1>

            <?php if (!$kontrolEdildi) { ?>

            <form action="cümleler.php" method="post">
                <div class="secenekler">

                    <?php for ($i = 0; $i < count($secenekler[$sira]); $i++) { ?>

                    <label class="secenek">
                        <input type="radio" name="cevap" value="<?php echo $i; ?>" required>
                        <?php echo $harfler[$i] . ") " . $secenekler[$sira][$i]; ?>
                    </label>

                    <?php } ?>

                </div>

                <input type="hidden" name="sira" value="<?php echo $sira; ?>">
                <input type="hidden" name="dogruSayisi" value="<?php echo $dogruSayisi; ?>">

                <button type="submit" class="kontrol-buton">Cevabı kontrol et</button>
            </form>

            <?php } else { ?>

                <p class="<?php echo $sonucsinifi; ?>"><?php echo $mesaj; ?></p>

                <form action="cümleler.php" method="post">
                    <input type="hidden" name="sira" value="<?php echo $sira; ?>">
                    <input type="hidden" name="dogruSayisi" value="<?php echo $dogruSayisi; ?>">

                    <button type="submit" name="sonraki" class="sonraki-buton">Sonraki cümle</button>
                </form>

            <?php } ?>

        <?php } else { ?>

            <div class="kart-ust">
                <h2>Tebrikler!</h2>
                <span>Test tamamlandı</span>
            </div>

            <h1><?php echo count($sorular); ?> cümlenin tamamını bitirdin!</h1>

            <div class="puan-kutusu">
                <h3><?php echo $dogruSayisi; ?> / <?php echo count($sorular); ?></h3>
                <p>Doğru cevap sayın</p>
            </div>

            <form action="cümleler.php" method="post">
                <button type="submit" class="kontrol-buton">Yeniden başla</button>
            </form>

        <?php } ?>

            <p><a href="index.php">Ana sayfaya dön</a></p>

        </section>
    </div>
</main>

</body>
</html>
