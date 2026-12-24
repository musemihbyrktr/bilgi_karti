# İngilizce Bilgi Kartları

HTML5, CSS ve PHP kullanılarak geliştirilmiş etkileşimli **İngilizce Bilgi Kartları** web uygulamasıdır. Kullanıcılar iki farklı çalışma modunda (**Kelime Çalışması** ve **Cümle Tamamlama**) pratik yapabilir, anlık olarak doğru cevap sayılarını takip edebilir ve test sonunda skorlarını görüntüleyip yeniden başlayabilir.

---

## Özellikler

- **Ana Sayfa (`index.php`):** Kelime Çalışması ve Cümle Tamamlama modüllerine yönlendiren çift kartlı giriş ekranı.
- **Kelime Çalışması (`kelimeler.php`):** 32 İngilizce kelimenin Türkçe anlamını yazılı olarak sınayan, doğru/yanlış geri bildirimi veren, skor tutan ve 32. kelimeden sonra bitiş ekranı sunan modül.
- **Cümle Tamamlama (`cümleler.php`):** 10 adet çoktan seçmeli (A, B, C) boşluk doldurma sorusu, anlık puan takibi, yanlış cevapta doğru seçeneği gösterme ve test tamamlama ekranı.
- **Tutarlı Tasarım (`style.css`):** Tüm sayfalara ortak bağlanan tek harici CSS dosyası, petrol yeşili ve kırık beyaz renk paleti, Flexbox kullanmadan temel kutu modeliyle sade yerleşim.

---

## Dosya Yapısı

```text
bilgi_karti/
├── index.php      # Ana sayfa ve modül seçim kartları
├── kelimeler.php  # 32 kelimelik yazılı kelime çalışma modülü
├── cümleler.php   # 10 soruluk çoktan seçmeli cümle tamamlama modülü
├── style.css      # Tüm sayfaların ortak harici stil dosyası
└── README.md      # Proje dokümantasyonu
```

---

## Kod Yapıları ve Çalışma Mantığı

### 1. `index.php` (Ana Sayfa)
- Standart HTML5 iskeleti (`<!DOCTYPE html>`, `<html lang="tr">`, `UTF-8`, `viewport`) ve harici `style.css` bağlantısı içerir.
- `<header class="üst-alan">` bölümünde başlık ve alt açıklama yer alır.
- `<main class="ana-sayfa">` içinde iki `<section class="bölüm">` kartı bulunur:
  - **Kelime çalışması** → `kelimeler.php` bağlantısı
  - **Cümle tamamlama** → `cümleler.php` bağlantısı
- Her karttaki açıklama metinleri `<div class="kart-metin">` içinde tutularak iki kartın butonları aynı yatay hizada dengelenir.

### 2. `kelimeler.php` (Kelime Çalışması)
- **Veri Yapısı:** 32 elemanlı iki paralel dizi kullanılır:
  - `$ingilizce`: İngilizce kelimeler (`Challenge`, `Confident`, ..., `Medicine`)
  - `$turkce`: Karşılık gelen Türkçe anlamlar (`Zorluk`, `Kendine güvenen`, ..., `İlaç`)
- **Durum Yönetimi (`POST`):** HTTP durumsuz olduğu için mevcut soru sırası (`$sira`) ve doğru sayısı (`$dogruSayisi`) form içindeki gizli alanlarla (`<input type="hidden">`) sunucuya taşınır.
- **Akış ve Kontrol:**
  - `isset($_POST["sonraki"])` ile sonraki kelimeye geçilir (`$sira++`).
  - `isset($_POST["cevap"]) && $_POST["cevap"] != "" && $sira < count($ingilizce)` kontrolü ile girilen cevap `$turkce[$sira]` ile karşılaştırılır; `.dogru` veya `.yanlis` sınıfıyla geri bildirim gösterilir.
  - Kontrol sonrası form, `Sonraki kelime` butonunu içeren ikinci `<form method="post">` bloğuna döner.
  - `$sira < count($ingilizce)` koşulu sağlanmadığında (32. kelime bitince) dizi taşması oluşmadan **TEST TAMAMLANDI / Tebrikler!** bitiş ekranı ve **Yeniden başla** butonu gösterilir.

### 3. `cümleler.php` (Cümle Tamamlama)
- **Veri Yapısı:**
  - `$sorular`: 10 adet boşluklu İngilizce cümle
  - `$secenekler`: Her soru için 3 seçenek tutan iç içe dizi (`array(array(...), ...)`)
  - `$harfler`: Seçenek etiketleri (`A`, `B`, `C`)
  - `$dogruCevaplar`: Her sorunun doğru seçenek indeksi (`0`, `1` veya `2`)
- **Dinamik Seçenek Üretimi:** `for ($i = 0; $i < count($secenekler[$sira]); $i++)` döngüsü ile her sorunun seçenekleri `<label class="secenek">` içinde ortak `name="cevap"` değerine sahip `<input type="radio">` kontrolleri olarak üretilir.
- **Akış ve Kontrol:**
  - Kullanıcı bir seçenek işaretleyip **Cevabı kontrol et** butonuna bastığında `$_POST["cevap"] == $dogruCevaplar[$sira]` karşılaştırması yapılır; yanlış cevapta doğru seçenek ekranda gösterilir.
  - Kontrol edildikten sonra ayrı bir `<form method="post">` üzerinden **Sonraki cümle** butonuna geçilir.
  - Tüm sorular tamamlandığında (`$sira >= count($sorular)`) toplam skor ve **Yeniden başla** butonu görüntülenir.

### 4. `style.css` (Ortak Stil Dosyası)
- Tüm sayfalar `<link rel="stylesheet" href="style.css">` ile tek stil dosyasını paylaşır.
- **Yazı Tipi ve Temel Ayarlar:** `body` üzerinde `"Segoe UI", Arial, sans-serif` yedekleme listesi ve `line-height: 1.6` tanımlıdır.
- **Renk Paleti:**

| Kullanım Alanı | Renk Kodu |
| :--- | :--- |
| Sayfa arka planı (`body`, `.kelime-kapsayıcı`) | `#f8f9f4` |
| Üst başlık arka planı (`.üst-alan`) | `#0a6965` |
| Kart arka planı (`.bölüm`, `.cümle-kart`) | `#fdfcfa` |
| Kart kenarlıkları | `#bed2c9` |
| Başlıklar (`h2`, `h3`, `.cümle-kart h1`) | `#0c3c3a` |
| Butonlar ve vurgu rengi | `#0a6b64` (hover: `#085650`) |
| Doğru / Yanlış / Uyarı rozetleri | `#d8f3e5` / `#fce5df` / `#fff1cc` |

- **Yerleşim Yaklaşımı:** Flexbox kullanılmadan temel kutu modeli (`display: inline-block`, `vertical-align: top`, `text-align`, `margin`, `padding`, `min-height`, `max-width`) ile tüm sayfalar sade ve tek ekrana sığacak şekilde konumlandırılmıştır.

---

## Kullanılan Teknolojiler

- **HTML5** (Semantik etiketler, formlar, radyo ve metin girişleri)
- **CSS** (Harici stil dosyası, sınıf/alt öğe/grup seçicileri, `:hover` sözde sınıfı, kutu modeli)
- **PHP** (Diziler, iç içe diziler, `for` döngüsü, `if/else`, `isset()`, `count()`, `$_POST`)

---

## Kurulum ve Çalıştırma

### Yöntem 1: XAMPP ile
1. Proje klasörünü `C:\xampp\htdocs\bilgi_karti` dizinine kopyalayın.
2. XAMPP Control Panel üzerinden **Apache** servisini başlatın.
3. Tarayıcıda şu adresi açın:
   ```text
   http://localhost/bilgi_karti/index.php
   ```

### Yöntem 2: PHP Yerleşik Sunucusu ile
1. Proje klasöründe bir terminal açın ve şu komutu çalıştırın:
   ```bash
   php -S localhost:8000
   ```
2. Tarayıcıda şu adresi açın:
   ```text
   http://localhost:8000/index.php
   ```

---

## AI Kullanımı

Bu projenin geliştirilme sürecinde yapay zekâ araçlarından **kod inceleme, hata ayıklama ve dokümantasyon desteği** amacıyla yararlanılmıştır:

- **CSS Hata Ayıklama ve Düzenleme:** `style.css` dosyasındaki seçici yazım hatalarının tespiti, renk paletinin uyumlu hâle getirilmesi ve ders kapsamına uygun (Flexbox kullanmadan) kutu hizalamalarının düzenlenmesi.
- **PHP Kontrol ve Hata Giderme:** `kelimeler.php` ve `cümleler.php` dosyalarındaki dizi sınırı (`Undefined array key`) hatasının giderilmesi, test bitiş ekranlarının eklenmesi ve ders müfredatına uygun şekilde sadeleştirilmesi.
- **Dokümantasyon:** `README.md` dosyasının kod yapısına uygun olarak hazırlanması.

Tüm kodlar ders notları kapsamında incelenmiş, test edilmiş ve anlaşılarak projeye entegre edilmiştir.
