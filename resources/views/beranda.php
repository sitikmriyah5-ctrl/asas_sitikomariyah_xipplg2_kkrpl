
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Jurusan PPLG</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #eeeeee;
    color: #080808;
}

/* NAVBAR */
.navbar {
    width: 100%;
    min-height: 70px;
    background: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 25px;
    gap: 15px;
}

/* LOGO */
.logo {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
}

.logo img {
    width: 55px;
    height: 55px;
    object-fit: contain;
}

.logo-text h2 {
    font-size: 20px;
}

.logo-text p {
    font-size: 14px;
    white-space: nowrap;
}

/* MENU */
.menu {
    display: flex;
    align-items: center;
    gap: 10px;
}

.menu a {
    text-decoration: none;
    color: #172554;
    font-size: 14px;
    padding: 10px 13px;
    display: flex;
    align-items: center;
    gap: 8px;
    border-radius: 15px;
    white-space: nowrap;
}

.menu a.active {
    background: #1557ad;
    color: white;
}

.menu-icon {
    font-size: 22px;
}

/* SEARCH */
.search {
    background: #dedede;
    border-radius: 20px;
    padding: 8px 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.search input {
    width: 110px;
    border: none;
    outline: none;
    background: transparent;
    font-size: 13px;
}

/* PROFILE */
.profile {
    font-size: 25px;
    color: #172554;
}

/* BAGIAN DASHBOARD */
.container {
    background: #edf2ff;
    min-height: 325px;
    padding: 20px 4%;
    display: grid;
    grid-template-columns: 1.6fr 0.8fr 1fr;
    align-items: center;
    gap: 15px;
}

/* BAGIAN TEKS */
.welcome h3 {
    font-size: 21px;
    margin-bottom: 1px;
}

.welcome h1 {
    font-size: 32px;
    margin-bottom: 10px;
}

.subtitle {
    display: inline-block;
    background: #d9dce2;
    padding: 5px 12px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 15px;
    margin-bottom: 25px;
    white-space: nowrap;
}

.description {
    font-size: 15px;
    font-weight: bold;
    line-height: 1.4;
}

/* GAMBAR KOMPUTER */
.hero-image {
    display: flex;
    justify-content: center;
    align-items: center;
}

.hero-image img {
    width: 100%;
    max-width: 250px;
    height: 210px;
    object-fit: contain;
}

/* KARTU FASILITAS */
.facilities {
    background: white;
    border: 2px solid #2196d2;
    border-radius: 15px;
    padding: 12px;
}

.facility {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 8px 2px;
    min-height: 60px;
}

.facility-icon {
    width: 48px;
    height: 48px;
    min-width: 48px;
    border-radius: 50%;
    background: #e8efff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
    color: #172554;
}

.facility p {
    font-size: 13px;
    line-height: 1.4;
}

/* RESPONSIVE HP */
@media (max-width: 750px) {

    .navbar {
        flex-wrap: wrap;
        padding: 10px 15px;
    }

    .logo img {
        width: 45px;
        height: 45px;
    }

    .menu {
        width: 100%;
        justify-content: space-between;
        gap: 3px;
    }

    .menu a {
        font-size: 12px;
        padding: 8px;
    }

    .search {
        display: none;
    }

    .container {
        grid-template-columns: 1fr;
        padding: 25px 20px;
        text-align: center;
        gap: 15px;
    }

    .welcome h1 {
        font-size: 28px;
    }

    .subtitle {
        font-size: 12px;
        white-space: normal;
        margin-bottom: 18px;
    }

    .description {
        text-align: left;
        font-size: 14px;
    }

    .hero-image img {
        max-width: 260px;
        height: 190px;
    }

    .facilities {
        text-align: left;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">

    <!-- LOGO PPLG -->
    <div class="logo">
        <img src="PPLG.jpeg">

        <div class="logo-text">
            <h2>PPLG</h2>
            <p>SMKN 4 TASIKMALAYA</p>
        </div>
    </div>

    <!-- MENU NAVIGASI -->
    <nav class="menu">

        <a href="#" class="active">
            <span class="menu-icon">⌂</span>
            Dashboard
        </a>

        <a href="#">
            <span class="menu-icon">♧</span>
            Data Guru
        </a>

        <a href="#">
            <span class="menu-icon">ⓘ</span>
            About
        </a>

    </nav>

    <!-- SEARCH -->
    <div class="search">
        <span>⌕</span>
        <input type="text" placeholder="Cari Informasi">
    </div>

    <!-- PROFILE -->
    <div class="profile">◎</div>

</header>


<!-- KONTEN UTAMA -->
<main class="container">

    <!-- BAGIAN SELAMAT DATANG -->
    <section class="welcome">

        <h3>Selamat Datang di</h3>

        <h1>Jurusan PPLG</h1>

        <div class="subtitle">
            Pengembangan Perangkat Lunak dan Gim
        </div>

        <p class="description">
            PPLG (Pengembangan Perangkat Lunak dan Gim)
            adalah program keahlian di tingkat Sekolah
            Menengah Kejuruan (SMK) yang fokus mempelajari
            pembuatan, pengembangan, pengujian, dan
            pemeliharaan perangkat lunak serta gim.
        </p>

    </section>


    <!-- GAMBAR KOMPUTER -->
    <section class="hero-image">

        <img src="images (9).jpg"
             alt="Komputer Laboratorium PPLG">

    </section>


    <!-- FASILITAS LABORATORIUM -->
    <section class="facilities">

        <div class="facility">
            <div class="facility-icon">♧</div>
            <p>Fasilitas Laboratorium</p>
        </div>

        <div class="facility">
            <div class="facility-icon">▢</div>
            <p>Laboratorium Komputer</p>
        </div>

        <div class="facility">
            <div class="facility-icon">⌁</div>
            <p>Akses Internet</p>
        </div>

        <div class="facility">
            <div class="facility-icon">▤</div>
            <p>Perangkat pembelajaran</p>
        </div>

    </section>

</main>

</body>
</html>
