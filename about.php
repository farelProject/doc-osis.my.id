<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tentang OSIS - SMKN 5 Bulukumba</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .about-container {
            max-width: 1100px;
            margin: auto;
            padding: 30px 20px;
        }

        .about-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .about-flex {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            align-items: flex-start;
            justify-content: center;
        }

        .about-img {
            max-width: 300px;
            border-radius: 12px;
            animation: minimalisir-img 5s infinite alternate ease-in-out;
        }

        .about-content {
            flex: 1;
            min-width: 260px;
        }

        .about-info ul {
            list-style: none;
            padding: 0;
            line-height: 1.8;
        }

        .about-info li {
            margin-bottom: 8px;
        }

        iframe {
            width: 100%;
            height: 350px;
            border: 0;
            border-radius: 12px;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .about-flex {
                flex-direction: column;
                align-items: center;
            }
        }
        .card_object{
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            padding: 25px 20px;
            margin: 10px;
            transition: all 0.3s ease;
            max-width: 280px;
            border-radius: 16px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .card_object::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #10b981);
        }
        .card_object:hover{
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 12px 35px rgba(59, 130, 246, 0.15);
            border-color: #3b82f6;
        }
        .card_image{
            width: 100%;
            max-width: 250px;
            height: 250px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
            border: 5px solid white;
        }
        .card_name{
            color: #1f2937;
            margin: 15px 0 12px 0;
            font-size: 1.25em;
            font-weight: 700;
            line-height: 1.3;
        }
        .card_jabatan{
            color: #6b7280;
            margin-bottom: 0;
            font-size: 0.95em;
            font-weight: 600;
            background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
            padding: 8px 12px;
            border-radius: 20px;
            display: inline-block;
            border: 1px solid #cbd5e1;
        }
        
        .card-x{
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        .card-x-a{
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
        }
        .about-flex{
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        @media (max-width: 768px) {
            .card_object {
                max-width: 100%;
                margin: 10px 5px;
            }
        }

        @keyframes minimalisir-img {
            0% {
                transform: scale(1);
            }
            100% {
                transform: scale(1.05);
            }
        }
    </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="about-container">
    <div style="margin-top:10vh" class="about-header">
        <h1>Tentang OSIS SMKN 5 Bulukumba</h1>
    </div>

    <div class="about-flex">
        <img src="media/profile-osis.jpg" alt="Profil OSIS" class="about-img">
        <div class="about-content">
            <p>
                OSIS SMKN 5 Bulukumba adalah organisasi siswa yang berperan penting dalam membangun karakter, kepemimpinan,
                dan kreativitas siswa. Kami menyelenggarakan berbagai kegiatan kesiswaan, seperti lomba, seminar, dan kegiatan sosial.
            </p>
            <p>
                Visi kami adalah menjadikan OSIS sebagai pelopor kegiatan positif dan inovatif yang mendukung visi sekolah.
            </p>
        </div>
    </div>

    <hr style="margin: 40px 0; border-color: #ddd;">
    <center>
</center>
    <h1 style='text-align: center;'>🔥 STRUKTUR ORGANISASI 🔥</h1>
    <div class="about-flex">
        <div class="card-x">
        </div>
    </div>

    <br>
    <h1 style='text-align: center;'>STRUKTUR ORGANISASI SEKSI BIDANG (SEKBID)</h1>
    <p style="text-align: center; margin-bottom: 30px; color: #6b7280;">
        OSIS SMKN 5 Bulukumba terdiri dari 8 Seksi Bidang sesuai dengan program kerja organisasi
    </p>
    <div class="about-flex">
        <div class="card-x-a">
        </div>
    </div>
    
        <hr style="margin: 40px 0; border-color: #ddd;">

    <div class="about-info">
        <h2>Informasi Sekolah</h2>
        <ul>
            <li><strong>Nama:</strong> SMK Negeri 5 Bulukumba</li>
            <li><strong>Alamat:</strong> Jl. Poros Sampeang, Bontoharu, Kec. Rilau Ale, Kabupaten Bulukumba, Sulawesi Selatan 92552</li>
            <li><strong>Lokasi Map:</strong> J655+GM9 SMK Negeri 5 Bulukumba</li>
            <li><strong>Email:</strong> osis@smkn5bulukumba.sch.id</li>
            
        </ul>
    </div>

    <h2>Lokasi di Google Maps</h2>
    <div style="position: relative;"><div style="position: relative; padding-bottom: 75%; height: 0; overflow: hidden;"><iframe style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border:0;" loading="lazy" allowfullscreen src="https://maps.google.com/maps?q=smkn+negeri+5+bulukumba&output=embed"></iframe></div><a href="https://contentgoblin.ai/ai-pinterest-pin-generator/" rel="noopener" target="_blank" style="position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0;">Powered By Vtech Ai</a></div>
</div>

<?php include 'includes/footer.php'; ?>
<script>

function $(query) {
  return document.querySelector(query);
}

// PENGURUS INTI
let aCard = [
  {
    "nama_pengurus": "Andi Ismail sp. d",
    "jabatan": "Pembina Osis",
    "instagram": "dina.marlina"
  },
  {
    "nama_pengurus": "Dina Afrilianti",
    "jabatan": "Ketua Osis",
    "instagram": "dina.marlina"
  },
  {
    "nama_pengurus": "Nursyafika",
    "jabatan": "Wakil Ketua",
    "instagram": "ahmad.fadli"
  },
  {
    "nama_pengurus": "Hajrah",
    "jabatan": "Sekretaris",
    "instagram": "sari.dewi"
  },
  {
    "nama_pengurus": "Silfa Vinasti",
    "jabatan": "Wakil Sekertaris",
    "instagram": "budi.santoso"
  },
  {
    "nama_pengurus": "Rifda Nurhidayah",
    "jabatan": "Bendahara",
    "instagram": "budi.santoso"
  },
  {
    "nama_pengurus": "A. Reski Amalia Ramadhani",
    "jabatan": "Wakil Bendahara",
    "instagram": "budi.santoso"
  }
];

// SEKBID 1: Ketaqwaan Kepada Tuhan Yang Maha Esa
let sekbid1 = [
  {
    "nama_pengurus": "Nurfa Putri Andayani",
    "jabatan": "Anggota Sekbid 1",
    "instagram": "fatimah.zahra"
  },
  {
    "nama_pengurus": "Putri",
    "jabatan": "Anggota Sekbid 1",
    "instagram": "m.ikhsan"
  }
];

// SEKBID 2: Kehidupan Berbangsa dan Bernegara
let sekbid2 = [
  {
    "nama_pengurus": "Syaepul",
    "jabatan": "Anggota Sekbid 2",
    "instagram": "rizky.pratama"
  },
  {
    "nama_pengurus": "Aliya",
    "jabatan": "Anggota Sekbid 2",
    "instagram": "indira.sari"
  },
  {
    "nama_pengurus": "Afdal Abrar",
    "jabatan": "Anggota Sekbid 2",
    "instagram": "bayu.wijaya"
  }
];

// SEKBID 3: Pendidikan Pendahuluan Bela Negara
let sekbid3 = [
  {
    "nama_pengurus": "Celsi",
    "jabatan": "Anggota Sekbid 3",
    "instagram": "deva.mahardika"
  },
  {
    "nama_pengurus": "Sahrir",
    "jabatan": "Anggota Sekbid 3",
    "instagram": "luna.aprilia"
  },
  {
    "nama_pengurus": "Naila Thulmaira",
    "jabatan": "Anggota Sekbid 3",
    "instagram": "arif.budiman"
  }
];

// SEKBID 4: Kepribadian dan Budi Pekerti Luhur
let sekbid4 = [
  {
    "nama_pengurus": "Riska Febriani",
    "jabatan": "Anggota Sekbid 4",
    "instagram": "maya.safitri"
  },
  {
    "nama_pengurus": "Muhammad Shiddiq",
    "jabatan": "Anggota Sekbid 4",
    "instagram": "farel.ahmad"
  }
];

// SEKBID 5: Berorganisasi, Pendidikan Politik dan Kepemimpinan
let sekbid5 = [
  {
    "nama_pengurus": "Faaza Alfi Rahmaniya",
    "jabatan": "Anggota Sekbid 5",
    "instagram": "kevin.pratama"
  },
  {
    "nama_pengurus": "Eharini",
    "jabatan": "Anggota Sekbid 5",
    "instagram": "galang.surya"
  }
];

// SEKBID 6: Keterampilan dan Kewirausahaan
let sekbid6 = [
  {
    "nama_pengurus": "Dini Andriani",
    "jabatan": "Anggota Sekbid 6",
    "instagram": "anisa.fitri"
  },
  {
    "nama_pengurus": "A. wannas",
    "jabatan": "Anggota Sekbid 6",
    "instagram": "yoga.permana"
  },
  {
    "nama_pengurus": "Nisa",
    "jabatan": "Anggota Sekbid 6",
    "instagram": "diah.kusuma"
  },
  {
    "nama_pengurus": "Ananda Salsabilah Ilyas",
    "jabatan": "Anggota Sekbid 6",
    "instagram": "diah.kusuma"
  }
];

// SEKBID 7: Kesegaran Jasmani dan Daya Kreasi
let sekbid7 = [
  {
    "nama_pengurus": "Reski Muhammad",
    "jabatan": "Anggota Sekbid 7",
    "instagram": "hendra.saputra"
  },
  {
    "nama_pengurus": "Nurhayani",
    "jabatan": "Anggota Sekbid 7",
    "instagram": "riska.amelia"
  }
];

// SEKBID 8: Persepsi, Apresiasi dan Kreasi Seni
let sekbid8 = [
  {
    "nama_pengurus": "Rahmawati",
    "jabatan": "Anggota Sekbid 8",
    "instagram": "citra.melati"
  },
  {
    "nama_pengurus": "Asninda",
    "jabatan": "Anggota Sekbid 8",
    "instagram": "fauzi.rahman"
  },
  {
    "nama_pengurus": "Farel Alfareza",
    "jabatan": "Anggota Sekbid 8",
    "instagram": "lita.sari"
  }
];

// Function to create card
function createCard(card) {
  let card_object = document.createElement('div');
  card_object.className = 'card_object';

  let card_name = document.createElement('h3');
  card_name.className = 'card_name';
  card_name.innerText = card.nama_pengurus;

  let card_jabatan = document.createElement('p');
  card_jabatan.className = 'card_jabatan';
  card_jabatan.innerText = card.jabatan;

  card_object.append(card_name, card_jabatan);
  return card_object;
}

// Render Pengurus Inti
const cardContainer = $('.card-x');
if (cardContainer) {
  aCard.forEach((card) => {
    cardContainer.append(createCard(card));
  });
}

// Render all Sekbid
const sekbidContainer = $('.card-x-a');
if (sekbidContainer) {
  const allSekbid = [
    { title: "🤲 SEKBID 1 🤲\nKetakwaan Terhadap Tuhan Yang Maha Esa", members: sekbid1 },
    { title: "🏛️ SEKBID 2 🏛️\nKehidupan Berbangsa dan Bernegara", members: sekbid2 },
    { title: "🛡️ SEKBID 3 🛡️\nPendidikan Pendahuluan Bela Negara", members: sekbid3 },
    { title: "📚 SEKBID 4 📚\nKepribadian dan Budi Pekerti Luhur", members: sekbid4 },
    { title: "👑 SEKBID 5 👑\nBerorganisasi, Pendidikan Politik dan Kepemimpinan", members: sekbid5 },
    { title: "💼 SEKBID 6 💼\nKeterampilan dan Kewirausahaan", members: sekbid6 },
    { title: "⚽ SEKBID 7 ⚽\nKesegaran Jasmani dan Daya Kreasi", members: sekbid7 },
    { title: "🎨 SEKBID 8 🎨\nTIK (Teknologi Informasi Dan Komunikasi)", members: sekbid8 }
  ];

  allSekbid.forEach((sekbid) => {
    // Create section title
    let sectionTitle = document.createElement('h3');
    sectionTitle.style.cssText = `
      width: 100%;
      text-align: center;
      margin: 30px 0 20px 0;
      color: #1f2937;
      font-size: 1.2em;
      border-bottom: 2px solid #3b82f6;
      padding-bottom: 10px;
      white-space: pre-line;
    `;
    sectionTitle.innerText = sekbid.title;
    sekbidContainer.append(sectionTitle);

    // Create cards container for this sekbid
    let sekbidCards = document.createElement('div');
    sekbidCards.style.cssText = `
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      margin-bottom: 40px;
      width: 100%;
    `;

    sekbid.members.forEach((member) => {
      sekbidCards.append(createCard(member));
    });

    sekbidContainer.append(sekbidCards);
  });
}
</script>
</body>
</html>