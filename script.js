const collections = [
  {
    id: 'ganesha',
    name: 'Arca Ganesha',
    cat: 'Arca',
    period: 'Hindu-Buddha',
    material: 'Batu andesit',
    year: 'Abad ke-9',
    origin: 'Jawa Tengah',
    dim: 'Tinggi 85 cm',
    inv: '1234/MT/2020',
    status: 'Koleksi Tetap',
    image: 'https://cdn.medcom.id/dynamic/photos/2024/10/15/67955/000_36JY3FL.jpg?w=1024',
    desc: 'Arca Ganesha merupakan koleksi penting yang menggambarkan sosok dewa Ganesha dalam tradisi Hindu-Buddha. Arca dibuat dari batu andesit dengan teknik pahat halus.'
  },
  {
    id: 'prasasti',
    name: 'Prasasti Kebon Kopi',
    cat: 'Prasasti',
    period: 'Hindu-Buddha',
    material: 'Batu',
    year: 'Abad ke-5',
    origin: 'Jawa Barat',
    dim: 'Tinggi 90 cm',
    inv: '1235/MT/2020',
    status: 'Koleksi Tetap',
    image: 'https://asset-a.grid.id/crop/0x0:0x0/700x465/photo/2023/12/29/sejarah-prasasti-kebon-kopijpg-20231229081531.jpg',
    desc: 'Prasasti Kebon Kopi merupakan peninggalan sejarah yang menjadi sumber penting untuk mempelajari perkembangan kerajaan dan kebudayaan Nusantara.'
  },
  {
    id: 'keramik',
    name: 'Keramik Dinasti Ming',
    cat: 'Keramik',
    period: 'Islam',
    material: 'Porselen',
    year: 'Abad ke-15',
    origin: 'Tiongkok',
    dim: 'Diameter 28 cm',
    inv: '1236/MT/2020',
    status: 'Koleksi Tetap',
    image: 'https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEhoKDQ-fK6p5Rylqddr9RpMtYEirLbldzCihvkjSacN7ikSVshkXXDvT8IhXH0veZJ4QvUH8TJmWOazjI3Hb92Uf9Adxk5_qkVcejOtla0RUwsRLNYDpL3lv5PNLWSm06-wfwN9giP-Zaw/s1600/20170425_115006.jpg',
    desc: 'Keramik Dinasti Ming menunjukkan hubungan perdagangan dan pertukaran budaya antara Tiongkok dan wilayah Nusantara.'
  },
  {
    id: 'batik',
    name: 'Kain Batik Nusantara',
    cat: 'Tekstil',
    period: 'Modern',
    material: 'Kain katun',
    year: 'Abad ke-20',
    origin: 'Jawa',
    dim: '250 × 110 cm',
    inv: '1237/MT/2020',
    status: 'Koleksi Tekstil',
    image: 'https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEjhI-Jn68S13kO_LgVmXYsdlahqe8lv7lQxMqZdahuOemngOFewuozQGTSlzZ1h8ZxLBXra8XHksri0mdGIgVNCt6f_sinvYQEPYOpXai7eZ0rw6DQBn_xbTWCTyEHyEc6GkjwgajZRLEcp/s1600/museum+gajah5.jpg',
    desc: 'Kain batik Nusantara memperlihatkan keragaman motif, teknik, dan makna budaya yang berkembang di Indonesia.'
  },
  {
    id: 'lukisan',
    name: 'Lukisan Pemandangan',
    cat: 'Lukisan',
    period: 'Kolonial',
    material: 'Cat minyak di atas kanvas',
    year: 'Abad ke-19',
    origin: 'Jawa',
    dim: '80 × 120 cm',
    inv: '1238/MT/2020',
    status: 'Koleksi Seni',
    image: 'https://tflpaper.id/wp-content/uploads/2024/10/museum-nasional-indonesia-03.jpg',
    desc: 'Lukisan pemandangan menggambarkan suasana alam Nusantara dan menjadi bagian dari perkembangan seni rupa masa kolonial.'
  },
  {
    id: 'dokumen',
    name: 'Dokumen Sejarah',
    cat: 'Dokumen',
    period: 'Kolonial',
    material: 'Kertas',
    year: 'Awal abad ke-20',
    origin: 'Batavia',
    dim: '21 × 30 cm',
    inv: '1239/MT/2020',
    status: 'Koleksi Arsip',
    image: 'https://awsimages.detik.net.id/community/media/visual/2024/08/19/pameran-arsip-bung-hatta-di-gedung-arsip-nasional-jakarta_169.jpeg?w=620',
    desc: 'Dokumen sejarah merupakan sumber primer untuk memahami berbagai peristiwa dan perkembangan masyarakat pada masa lalu.'
  }
];

function card(x) {
  return `
    <article class="card">
      <div class="card-img">
        <img src="${x.image}" alt="${x.name}">
      </div>
      <h3>${x.name}</h3>
      <p>${x.period} | ${x.material}</p>
      <a class="btn" href="detail.html?id=${x.id}">Lihat Detail</a>
    </article>
  `;
}

const form = document.getElementById('searchForm');
if (form) {
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const q = document.getElementById('searchInput').value.trim();
    location.href = 'katalog.html' + (q ? '?q=' + encodeURIComponent(q) : '');
  });
}

const featured = document.getElementById('featured');
if (featured) {
  featured.innerHTML = collections.slice(0, 3).map(card).join('');
}

const grid = document.getElementById('catalogGrid');
if (grid) {
  const p = new URLSearchParams(location.search);
  const q = (p.get('q') || '').toLowerCase();

  if (q) {
    document.getElementById('searchInput').value = q;
    const searchInfo = document.getElementById('searchInfo');
    searchInfo.className = 'search-info';
    searchInfo.innerHTML = `Hasil pencarian: <b>"${q}"</b>`;
  }

  function render() {
    let r = collections.filter((x) =>
      !q || [x.name, x.cat, x.period, x.material, x.inv].some((v) => v.toLowerCase().includes(q))
    );
    const cats = [...document.querySelectorAll('[name=cat]:checked')].map((x) => x.value);
    const periods = [...document.querySelectorAll('[name=period]:checked')].map((x) => x.value);

    if (cats.length) r = r.filter((x) => cats.includes(x.cat));
    if (periods.length) r = r.filter((x) => periods.includes(x.period));

    grid.innerHTML = r.map(card).join('');
    document.getElementById('count').textContent = `${r.length} koleksi ditemukan`;
    document.getElementById('empty').hidden = !!r.length;
  }

  render();
  document.getElementById('filterBtn').onclick = render;
  document.getElementById('resetBtn').onclick = () => (location.href = 'katalog.html');
}

const detail = document.getElementById('detail');
if (detail) {
  const id = new URLSearchParams(location.search).get('id');
  const x = collections.find((a) => a.id === id);

  if (!x) {
    detail.innerHTML = `
      <div class="empty">
        <h3>Koleksi tidak ditemukan</h3>
        <a class="btn" href="katalog.html">Kembali ke Katalog</a>
      </div>
    `;
  } else {
    document.getElementById('crumb').textContent = x.name;
    document.title = x.name + ' | Museum Nasional';
    detail.innerHTML = `
      <div class="detail">
        <div class="gallery">
          <div class="main-img">
            <img src="${x.image}" alt="${x.name}">
          </div>
          <div class="thumbs">
            <div><img src="${x.image}" alt="${x.name}"></div>
            <div><img src="${x.image}" alt="${x.name}"></div>
            <div><img src="${x.image}" alt="${x.name}"></div>
          </div>
        </div>
        <div class="metadata">
          <span class="tag">${x.cat}</span>
          <h1>${x.name}</h1>
          <table>
            <tr><td>Nama Koleksi</td><td>${x.name}</td></tr>
            <tr><td>Nomor Inventaris</td><td>${x.inv}</td></tr>
            <tr><td>Bahan</td><td>${x.material}</td></tr>
            <tr><td>Tahun/Periode</td><td>${x.year}</td></tr>
            <tr><td>Asal</td><td>${x.origin}</td></tr>
            <tr><td>Dimensi</td><td>${x.dim}</td></tr>
            <tr><td>Kategori</td><td>${x.cat}</td></tr>
            <tr><td>Status</td><td>${x.status}</td></tr>
          </table>
        </div>
      </div>
      <div class="desc">
        <b>Deskripsi Koleksi</b>
        <p>${x.desc}</p>
      </div>
      <div class="actions">
        <button class="btn" type="button" onclick="alert('Simulasi: metadata PDF siap diunduh.')">⬇ Unduh PDF Metadata</button>
        <button class="btn" type="button" onclick="navigator.clipboard?.writeText(location.href);alert('Tautan koleksi disalin.')">↗ Bagikan Koleksi</button>
        <a class="btn" href="katalog.html">← Kembali ke Katalog</a>
      </div>
    `;
  }
}