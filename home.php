<html>
  <head>
    <title>BUMDes Sukses Bersama Desa Sugihwaras</title>
    <link rel="stylesheet" href="src/styles/tampilan.css" />
  </head>

  <body>
    <div id="loader">
    <div class="spinner"></div>
</div>
    <div class="navbar">

    <div class="nav-left">
        <img src="src/public/img/sidarjo.jpeg" width="40">
        <b>BUMDES</b>
    </div>

    <div class="hamburger" onclick="toggleMenu()">
        ☰
    </div>

    <div class="nav-right" id="navMenu">

        <div class="menu">Home</div>

        <div class="menu dropdown">
            Unit Usaha
            <div class="dropdown-content">
                <a href="#">GOR Sugihwaras</a>
                <a href="#">Rental Tenda</a>
                <a href="#">Air Minum</a>
                <a href="#">Kopi Melek</a>
                <a href="#">Peternakan</a>
                <a href="#">Pembayaran PBB</a>
            </div>
        </div>

        <div class="menu">Service</div>
        <div class="menu">Laporan Keuangan</div>
        <div class="menu">Kontak</div>

        <div class="btn-masuk">Masuk</div>

    </div>

</div>

    <div class="hero">
      <div class="hero-text">
        <p class="hero-kecil">Selamat Datang di</p>

        <h1>BUMDes Sukses Bersama</h1>

        <p class="hero-kecil">Desa Sugihwaras</p>

        <a href="#unit-usaha" class="hero-btn">Jelajahi Layanan</a>
      </div>
    </div>

    <section class="pimpinan reveal">
      <h2>Profil Pimpinan</h2>

      <div class="pimpinan-container">
        <!-- CARD 1 -->
        <div class="card">
          <img src="src/public/img/awd.png" alt="pimpinan" />

          <div class="card-nama">
            <h3>Syaiful</h3>
            <p>Komisaris / Kepala Desa</p>
          </div>
        </div>

        <!-- CARD 2 -->
        <div class="card">
          <img src="src/public/img/satu.jpg" />
          <div class="card-nama">
            <h3>Marsudi</h3>
            <p>Direktur</p>
          </div>
        </div>

        <!-- CARD 3 -->
        <div class="card">
          <img src="src/public/img/satu.jpg" />
          <div class="card-nama">
            <h3>Agus</h3>
            <p>Sekretaris</p>
          </div>
        </div>

        <!-- CARD 4 -->
        <div class="card">
          <img src="src/public/img/satu.jpg" />
          <div class="card-nama">
            <h3>Murfi</h3>
            <p>Bendahara</p>
          </div>
        </div>
      </div>
    </section>
    <section class="unit-usaha reveal" id="unit-usaha">
      <h2>Unit Usaha Kami</h2>

      <div class="usaha-container">
        <div class="usaha-card">
          <img src="src/public/img/gor.png" />
          <p>GOR Sugihwaras</p>
        </div>

        <div class="usaha-card">
          <img src="src/public/img/tenda.png" />
          <p>Rental Tenda</p>
        </div>

        <div class="usaha-card">
          <img src="src/public/img/air.png" />
          <p>Air Minum Kemasan</p>
        </div>

        <div class="usaha-card">
          <img src="src/public/img/kopi.png" />
          <p>Kopi Melek</p>
        </div>

        <div class="usaha-card">
          <img src="src/public/img/ternak.png" />
          <p>Peternakan Sapi & Kambing</p>
        </div>

        <div class="usaha-card">
          <img src="src/public/img/pbb.png" />
          <p>Pembayaran PBB</p>
        </div>
      </div>
    </section>
    <section class="reservasi reveal">
      <div class="reservasi-container">
        <!-- FORM -->
        <div class="reservasi-form">
          <h2>Reservasi Online</h2>
          <p>Pesan GOR & Tenda Pasar Dengan Mudah</p>

          <form>
            <input type="text" placeholder="Nama" />

            <input type="text" placeholder="No. HP" />

            <input type="date" />

            <select>
              <option>Pilih Layanan</option>
              <option>Sewa GOR</option>
              <option>Rental Tenda</option>
            </select>

            <button type="submit">Pesan Sekarang</button>
          </form>
        </div>

        <!-- GAMBAR -->
        <div class="reservasi-gambar">
          <img src="src/public/img/gedung.jpg" />
        </div>
      </div>
    </section>
    <section class="kontak reveal">
      <div class="kontak-container">
        <div class="kontak-kiri">
          <h2>Kontak Kami</h2>

          <p>📍 Jl. H. Nur Sugihwaras, RT 11 / RW 03, Rejo, Candi, Sidoarjo</p>

          <p>📞 Telp: 0877-5813-5806</p>

          <p>🟢 WhatsApp: 0877-5813-5806</p>
        </div>

        <div class="kontak-kanan">
          <a href="https://www.facebook.com/login" target="_blank">
    <img src="src/public/img/facebook.png" alt="Facebook" />
          <a href="https://wa.me/6287758135806" target="_blank">
    <img src="src/public/img/whatsapp.png" alt="Whatsapp" />
          <a href="https://www.instagram.com/bumdes.sugihwaras19" target="_blank">
    <img src="src/public/img/instagram.png" alt="Instagram" />
  </a>

        </div>
      </div>
    </section>

    <footer class="footer">
      <p>© 2026 BUMDes Sukses Bersama - Desa Sugihwaras</p>
    </footer>
    <script>

function toggleMenu(){
    var menu = document.getElementById("navMenu");
    menu.classList.toggle("active");
}

</script>
<script>

function reveal(){

    var reveals = document.querySelectorAll(".reveal");

    for(var i = 0; i < reveals.length; i++){

        var windowHeight = window.innerHeight;
        var elementTop = reveals[i].getBoundingClientRect().top;
        var elementVisible = 150;

        if(elementTop < windowHeight - elementVisible){
            reveals[i].classList.add("active");
        }

    }

}

window.addEventListener("scroll", reveal);

</script>
<script>

window.addEventListener("load", function(){
    document.getElementById("loader").style.display = "none";
});

</script>
  </body>
</html>
