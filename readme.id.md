<p align="center">
  <img src="assets/img/header.png"><br>
  ezXSS bantu penetration tester dan bug bounty hunter menguji (blind) Cross Site Scripting dengan lebih mudah.<br><br>
  <img src="https://img.shields.io/github/release/ssl/ezXSS?style=flat">
  <img src="https://img.shields.io/github/issues/ssl/ezXSS?style=flat">
  <img src="https://img.shields.io/github/forks/ssl/ezXSS?style=flat">
  <img src="https://img.shields.io/github/stars/ssl/ezXSS?style=flat">
  <img src="https://img.shields.io/github/license/ssl/ezXSS?style=flat">
</p>
<hr>
ezXSS adalah tool untuk menemukan dan mengeksploitasi celah cross-site scripting (XSS). Salah satu kekuatan utama ezXSS adalah mampu mengenali dan mengeksploitasi blind XSS, yang biasanya susah ditemukan dengan cara tradisional.
<br><br>
Kalau payload ezXSS sudah diletakkan, tunggu sampai ia terpicu. Saat itu, ezXSS menyimpan dan mengirim alert berisi semua informasi halaman yang rentan. Laporan itu bisa dipakai untuk melacak dan memetakan data penting. Payload bisa juga diperbarui biar XSS-nya persistent, sehingga target yang terinfeksi bisa dilacak di halaman-halaman yang dikunjungi dan membuka reverse proxy.

## Fitur
* Dashboard yang gampang dipakai: pengaturan, statistik, payload, plus lihat/bagikan/cari laporan
* Sesi XSS persistent dengan reverse proxy selama browser masih aktif
* Bisa mengatur banyak pengguna (tak terbatas) dengan hak akses untuk payload pribadi dan laporan masing-masing
* Alert cepat lewat email, Telegram, Slack, Discord, atau callback URL kustom
* Payload builder untuk memilih jenis injeksi dan membuat snippet yang pas
* Payload JavaScript kustom tambahan
* Tautan payload kustom untuk membedakan titik sisipan
* Ekstrak path tambahan; spider otomatis (rekursif); daftar block dan whitelist; plus filter lain
* CSP beacons tanpa JavaScript yang tetap menangkap upaya yang diblokir dan menunjukkan directive CSP mana yang diizinkan
* Ekstensi untuk server (PHP) dan payload (JavaScript), lihat [ezXSS-extensions](https://github.com/ssl/ezXSS-extensions)
* Login aman dengan Two-factor (2FA)
* Semua fungsi diakses lewat JSON API
* Informasi berikut bisa dikumpulkan di halaman yang rentan:
    * URL halaman
    * Alamat IP
    * Referrer halaman (atau referer yang dibagikan)
    * User-Agent
    * Semua cookie yang bukan HTTP-Only
    * Semua Locale Storage
    * Semua Session Storage
    * Sumber HTML DOM halaman secara lengkap
    * Asal halaman (page origin)
    * Waktu eksekusi
    * URL payload
    * Tangkapan layar halaman
    * Path tambahan yang diambil
    * Konten tautan yang diambil spider (rekursif)
    * Field kustom tambahan (lewat ekstensi atau JS kustom)
* Bisa memicu di semua browser, mulai Chrome 1+, IE 6+, Firefox 1+, Opera 10+, Safari 4+
* dan masih banyak lagi. Singkatnya: ezXSS :-)

## Syarat
* Server atau hosting web bersama dengan PHP 7.1 ke atas
* Database MySQL atau MariaDB
* Nama domain (sebaiknya singkat, atau lihat [shortboost](https://github.com/ssl/shortboost))
* Sertifikat SSL untuk menguji situs https (Cloudflare atau Let's Encrypt bisa dipakai untuk SSL gratis)

## Instalasi
ezXSS gampang dipasang dengan Apache, NGINX, atau Docker.
Lihat [wiki](https://github.com/ssl/ezXSS/wiki) untuk instruksi instalasinya.

## Coba tanpa instalasi
Buat akun gratis di [ezxss.com](https://ezxss.com). Tidak perlu domain atau server.
Beberapa fitur terbatas di versi online. Coba dulu di situ untuk memastikan ezXSS cocok dengan pekerjaanmu, baru pasang sendiri.

## Sponsor
Proyek ini dipelihara oleh semua kontributor dan sponsor.
Sponsor aktif dan masa lalu:

<!-- sponsors --><a href="https://github.com/geeknik"><img src="https:&#x2F;&#x2F;github.com&#x2F;geeknik.png" width="60px" alt="geeknik" /></a>&nbsp;&nbsp;<a href="https://github.com/GlitchSecure"><img src="https:&#x2F;&#x2F;github.com&#x2F;GlitchSecure.png" width="60px" alt="GlitchSecure" /></a>&nbsp;&nbsp;<!-- sponsors -->

<!-- past-sponsors --><a href="https://github.com/Haones"><img src="https:&#x2F;&#x2F;github.com&#x2F;Haones.png" width="40px" alt="Haones" /></a>&nbsp;<a href="https://github.com/geeknik"><img src="https:&#x2F;&#x2F;github.com&#x2F;geeknik.png" width="40px" alt="geeknik" /></a>&nbsp;<a href="https://github.com/KingComic"><img src="https:&#x2F;&#x2F;github.com&#x2F;KingComic.png" width="40px" alt="KingComic" /></a>&nbsp;<a href="https://github.com/GlitchSecure"><img src="https:&#x2F;&#x2F;github.com&#x2F;GlitchSecure.png" width="40px" alt="GlitchSecure" /></a>&nbsp;<a href="https://github.com/vaadata"><img src="https:&#x2F;&#x2F;github.com&#x2F;vaadata.png" width="40px" alt="vaadata" /></a>&nbsp;<a href="https://github.com/yoerivegt"><img src="https:&#x2F;&#x2F;github.com&#x2F;yoerivegt.png" width="40px" alt="yoerivegt" /></a>&nbsp;<a href="https://github.com/redprofession"><img src="https:&#x2F;&#x2F;github.com&#x2F;redprofession.png" width="40px" alt="redprofession" /></a>&nbsp;<a href="https://github.com/Hack-IT-BE"><img src="https:&#x2F;&#x2F;github.com&#x2F;Hack-IT-BE.png" width="40px" alt="Hack-IT-BE" /></a>&nbsp;<!-- past-sponsors -->

<a href="https://github.com/sponsors/ssl">Jadilah sponsor</a> atau beri bintang!