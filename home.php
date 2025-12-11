<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Wisata Jawa Tengah</title>
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f4f9;
      color: #333;
    }

    /* Hero section full layar */
    .hero {
      width: 100%;
      height: 100vh;
      background: url('img/lawang sewu.jpeg') center/cover no-repeat;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-align: center;
    }

    .hero::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.4);
    }

    .hero-content {
      position: relative;
      z-index: 2;
    }

    .hero h1 {
      font-size: 3rem;
      letter-spacing: 2px;
      margin-bottom: 10px;
    }

    .hero p {
      font-size: 1.2rem;
      max-width: 700px;
      margin: 0 auto;
    }

    /* Bagian kategori */
    .category {
      display: flex;
      justify-content: center;
      gap: 40px;
      background-color: #fff;
      border-radius: 12px;
      padding: 20px;
      margin: 40px auto;
      max-width: 700px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .category i {
      font-size: 40px;
      cursor: default;
      transition: transform 0.3s ease;
    }

    .category i:hover {
      transform: scale(1.2);
    }

    /* Bagian rekomendasi */
    .recommend {
      background-color: #fff;
      border-radius: 20px;
      padding: 40px 20px;
      max-width: 900px;
      margin: 0 auto 60px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .recommend h2 {
      text-transform: uppercase;
      font-size: 1.2rem;
      color: #3366cc;
      text-align: center;
      margin-bottom: 20px;
    }

    .tour-list {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 20px;
    }

    .tour-card {
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      width: 200px;
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .tour-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    }

    .tour-card img {
      width: 100%;
      height: 130px;
      object-fit: cover;
    }

    .tour-card p {
      font-size: 14px;
      padding: 10px;
      text-align: center;
      color: #333;
    }

    @media (max-width: 768px) {
      .hero h1 {
        font-size: 2rem;
      }

      .hero p {
        font-size: 1rem;
        padding: 0 20px;
      }

      .category {
        flex-wrap: wrap;
        gap: 20px;
      }

      .tour-card {
        width: 150px;
      }
    }
  </style>
</head>
<body>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1>WELCOME TO WISATA JAWA TENGAH!</h1>
      <p>Jawa Tengah menawarkan beraneka ragam tempat wisata yang menarik untuk dikunjungi. 
        Anda bisa menikmati pesona wisata mulai dari pantai, pegunungan, hingga candi yang megah.</p>
    </div>
  </section>

  <!-- Kategori -->
  <section class="category">
    <i>🏖️</i>
    <i>⛰️</i>
    <i>🏯</i>
  </section>

  <!-- Rekomendasi Wisata -->
  <section class="recommend">
    <h2>Recommended Tours</h2>
    <div class="tour-list">
      <div class="tour-card">
        <img src="img/menganti.jpg" alt="Pantai Menganti">
        <p>Pantai Menganti</p>
      </div>
      <div class="tour-card">
        <img src="img/gunung slamet.jpeg" alt="Gunung Slamet">
        <p>Gunung Slamet</p>
      </div>
      <div class="tour-card">
        <img src="img/borobudur.webp" alt="Candi Borobudur">
        <p>Candi Borobudur</p>
      </div>
    </div>
  </section>

</body>
</html>
