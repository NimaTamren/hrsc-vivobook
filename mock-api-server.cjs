/**
 * ============================================================
 *  MOCK API SERVER — HR Safety Campus (Demo Lokal)
 * ============================================================
 *  Format JSON disesuaikan 100% dengan API asli perusahaan.
 *
 *  Cara jalankan:
 *    node mock-api-server.js
 *
 *  Endpoint:
 *    GET http://localhost:8001/vendor_kontraktor
 *    GET http://localhost:8001/user_supervisor
 *
 *  Di .env Laravel:
 *    INTERNAL_API_URL=http://127.0.0.1:8001
 * ============================================================
 */

const http = require('http');
const PORT = 8001;

// ============================================================
//  DATA VENDOR / KONTRAKTOR
//  Field: kode_vendor, nama_vendor, alamat, status
//  (format 100% sesuai API asli)
// ============================================================
const vendorKontraktor = [
  { kode_vendor: "A-0043",   nama_vendor: "Agungkarya Reka Lestari, PT",      alamat: "",                                                                 status: "1" },
  { kode_vendor: "A-0087",   nama_vendor: "Agung Jasa Poetra, PT",             alamat: "Jl. Lintas Timur Komplek Serai Indah Blok F No.01, OKI",           status: "1" },
  { kode_vendor: "A-0118",   nama_vendor: "Agung Group, CV",                   alamat: "Dusun VI RT/RW.027/008 Desa Braja Luhur, Lampung Timur",           status: "1" },
  { kode_vendor: "A-0119",   nama_vendor: "Ardin Sehati, CV",                  alamat: "Jl. Cinta Damai RT.001/RW.015, Pangkalan Kerinci, Riau",           status: "1" },
  { kode_vendor: "A-0143",   nama_vendor: "Adi Mulya, CV",                     alamat: "Dusun II RT.001 RW.002 Gaya Baru Lima, Lampung Tengah",            status: "1" },
  { kode_vendor: "A-0144",   nama_vendor: "Agro Berkah Persada, PT",           alamat: "Jl. KH Hasyim Ashari No.39 Lantai 1, Jakarta Pusat",               status: "1" },
  { kode_vendor: "A-0151",   nama_vendor: "Agung Podomoro, CV",                alamat: "Negara Jaya RT.003 RW.002 Desa Negara Jaya, Way Kanan, Lampung",   status: "1" },
  { kode_vendor: "A-0222",   nama_vendor: "Anugrah Bersama, CV",               alamat: "Kibang Trijaya RT/RW 009/002 Tri Jaya, Tulang Bawang Barat",       status: "1" },
  { kode_vendor: "A-0272",   nama_vendor: "Abdi Karya Perdana, CV",            alamat: "DUSUN VII, Desa Tanjung Rejo, Kec. Pubian, Lampung Tengah",        status: "1" },
  { kode_vendor: "A-0273",   nama_vendor: "Arta Jaya Permata, CV",             alamat: "Dusun III, Desa Margo, Kec. Belitang II, OKU Timur, Sumsel",       status: "1" },
  { kode_vendor: "A-0301",   nama_vendor: "Aheng Perkasa Nusantara, CV",       alamat: "Pendowo Asri RT.001/RW.002, Dente Telada, Tulang Bawang",          status: "1" },
  { kode_vendor: "B-0022",   nama_vendor: "BRAMA MANDIRI, CV",                 alamat: "Blok 07 Jalur 22 No.05 Bumi Dipasena Jaya, Rawajitu Selatan",      status: "1" },
  { kode_vendor: "B-0032",   nama_vendor: "Bangkit Santia Margo, PT",          alamat: "Jl. Polri No.89 Kampung Bandar Agung, Terusan Nunyai, Lampung Tengah", status: "1" },
  { kode_vendor: "B-0068",   nama_vendor: "Berkah Kalian, CV",                 alamat: "Jl. Poros SP4 Suka Makmur RT.007 RW.002, Penawar Aji, Tulang Bawang", status: "1" },
  { kode_vendor: "B-0125",   nama_vendor: "Berkat Doa Ibu, CV",                alamat: "Jl. Suprapto 05 RT.008/RW.003 Tanjung Mas Rejo, Mesuji Timur",    status: "1" },
  { kode_vendor: "B-0142",   nama_vendor: "Berkah Abadi Af, CV",               alamat: "Dusun II RT/RW 000/000 Sungai Ceper, Sungai Menang, OKI, Sumsel", status: "1" },
  { kode_vendor: "B-0169",   nama_vendor: "Berkah Tebu Perkasa, CV",           alamat: "Moris Jaya, Kec. Banjar Agung, Kab. Tulang Bawang, Lampung",      status: "1" },
  { kode_vendor: "B-0178",   nama_vendor: "Barokah Alam Sukses, CV",           alamat: "Desa 1, Sungai Jeruju, Cengal, OKI, Sumatera Selatan",            status: "1" },
  { kode_vendor: "C-0075",   nama_vendor: "Cahaya Anugrah Ramadhan, CV",       alamat: "Pendowo Asri RT.004/RW.002, Dente Telada, Tulang Bawang",          status: "1" },
  { kode_vendor: "C-0104",   nama_vendor: "CV. DPM DOA PUTRI MANDIRI",         alamat: "Gedung Rejo Sakti RT.002 RW.001, Penawar Aji, Tulang Bawang",      status: "1" },
  { kode_vendor: "C-0106",   nama_vendor: "CV. DUA PUTRI JAYA MANDIRI",        alamat: "Dusun II Sonor Indah RT.001 RW.001, Sungai Menang, OKI, Sumsel",   status: "1" },
  { kode_vendor: "C-0118",   nama_vendor: "CV J SPORT",                        alamat: "Poros Ampera No.1B, Desa Sungaipinang, Kec. Rambutan, Banyuasin",  status: "1" },
  { kode_vendor: "C-0128",   nama_vendor: "CV BDB Berkat Doa Bersama",         alamat: "Tebing Tinggi Talang Batu, Mesuji, Lampung",                       status: "1" },
  { kode_vendor: "C-0130",   nama_vendor: "CV Karya Maju",                     alamat: "Jl. Hasanudin LK.II, Bandar Jaya, Terbanggi Besar, Lampung Tengah",status: "1" },
  { kode_vendor: "C-0134",   nama_vendor: "CV. AGRO BANGUN CIPTA",             alamat: "Dusun 1, RT 002 RW 001 Rama Indra, Seputih Raman, Lampung Tengah", status: "1" },
  { kode_vendor: "D-0073",   nama_vendor: "Dua Saudara Mesuji, CV",            alamat: "Jl. Garuda Hitam RT.002 RW.002, Wiralaga II, Mesuji, Lampung",     status: "1" },
  { kode_vendor: "D-0082",   nama_vendor: "Doa Ibu, CV",                       alamat: "Jl. SK 02A RT.01/RW.01, Sumber Agung, Rawa Pitu, Tulang Bawang",   status: "1" },
  { kode_vendor: "D-0129",   nama_vendor: "Desi Jaya Makmur, CV",              alamat: "Wiralaga, Desa Wiralaga I, Kec. Mesuji, Kab. Mesuji, Lampung",     status: "1" },
  { kode_vendor: "E-0050",   nama_vendor: "Enam Energi Nusantara PT",          alamat: "Jl. Raya Pasar Jengkol No.86 Lot A-1, Setu, Tangerang Selatan",    status: "1" },
  { kode_vendor: "F-0028",   nama_vendor: "Fajar Hidayah, CV",                 alamat: "Tanjung Menang RT/RW 003/003, Mesuji Timur, Mesuji, Lampung",      status: "1" },
  { kode_vendor: "G-0084",   nama_vendor: "Gajah Sakti Mandira, CV",           alamat: "Dsn IV, Gajah Mati, Sungai Menang, OKI, Sumatera Selatan",        status: "1" },
  { kode_vendor: "H-0054",   nama_vendor: "Haikal Putra, CV",                  alamat: "Kampung Sendang Agung, Kec. Sendang Agung, Lampung Tengah",        status: "1" },
  { kode_vendor: "H-0062",   nama_vendor: "Huthama Kiat Lestari, PT",          alamat: "Jl. Pemuda Komplek Pemuda City Walk Blok C No.23, Pekanbaru, Riau",status: "1" },
  { kode_vendor: "H-0070",   nama_vendor: "Hafid Jaya Wardana, CV",            alamat: "Sumber Bahagia, Kec. Seputih Banyak, Lampung Tengah",              status: "1" },
  { kode_vendor: "I-0041",   nama_vendor: "Ister Fani Suka Damai, CV",         alamat: "Gg. 2000 RT.002/RW.002, PKL Kerinci Timur, Pelalawan, Riau",       status: "1" },
  { kode_vendor: "J-0018",   nama_vendor: "Jaya Abadi, CV (Kontraktor)",        alamat: "Desa Sidoarum RT.05 RW.05, Kec. Jakenan, Kab. Pati, Jawa Tengah", status: "1" },
  { kode_vendor: "J-0033",   nama_vendor: "JAGUAR LANGGENG JAYA, CV",          alamat: "",                                                                 status: "1" },
  { kode_vendor: "J-0058",   nama_vendor: "Jes Per Solai, CV",                 alamat: "Hilibadalu RT 000 RW 000, Sifoasoasi Gomo, Nias Selatan, Sumut",   status: "1" },
  { kode_vendor: "K-0043",   nama_vendor: "Karya Mandiri, CV",                 alamat: "Sumber Sari RT/RW 01/06, Kec. Penawar Aji, Tulang Bawang",        status: "1" },
  { kode_vendor: "K-0058",   nama_vendor: "Karya Mesuji Abadi, CV",            alamat: "Desa Sungai Sidang RT.002/RW.003, Rawajitu Utara, Mesuji",        status: "1" },
  { kode_vendor: "M-0087",   nama_vendor: "Mulya Mandiri, CV",                 alamat: "Dusun Adi Negoro RT.024, Desa Adi Jaya, Terbanggi Besar, Lampung Tengah", status: "1" },
  { kode_vendor: "OT-0144",  nama_vendor: "CV Imam Santoso",                   alamat: "",                                                                 status: "1" },
  { kode_vendor: "P-0016",   nama_vendor: "Putra Rimba Nusantara, PT",         alamat: "Jl. Nelayan/Siak 2 Palas, Kel. Sri Meranti, Kec. Rumbai, Pekanbaru", status: "1" },
  { kode_vendor: "P-0082",   nama_vendor: "Putra Mandiri Sukses, CV",          alamat: "Dusun I Desa Gajah Mati RT.000 RW.000, Sungai Menang, OKI, Sumsel", status: "1" },
  { kode_vendor: "P-0195",   nama_vendor: "PT. Swakarya Ranum Indonesia",      alamat: "Margo Mulyo, Desa Margo Mulyo, Kec. Jati Agung, Lampung Selatan", status: "1" },
  { kode_vendor: "P-0215",   nama_vendor: "PT. CAHAYA ANUGERAH RAMADAN",       alamat: "Pendowo Asri RT.004/RW.002, Dente Telada, Tulang Bawang, Lampung", status: "1" },
  { kode_vendor: "R-0031",   nama_vendor: "Restu Ibu, CV - Mesuji",            alamat: "Desa Wiralaga II RT.004/RW.004, Kec. Mesuji, Kab. Mesuji",        status: "1" },
  { kode_vendor: "R-0043",   nama_vendor: "Rojer Makmur Jaya, CV",             alamat: "Agung Dalam RT/RW 004/005, Kec. Banjar Margo, Tulang Bawang",     status: "1" },
  { kode_vendor: "S-0106",   nama_vendor: "Sri Rejeki, CV",                    alamat: "Dusun 4 RT/RW 015/004, Varia Agung, Seputih Mataram, Lampung Tengah", status: "1" },
  { kode_vendor: "S0074-0023", nama_vendor: "Sukses Bersama Sahabat, CV",      alamat: "Jl. P. Antasari GG Waru I No.210, Kalibalau Kencana, Bandar Lampung", status: "1" },
  { kode_vendor: "S0074-0104", nama_vendor: "Sinar Jaya Abadi, CV (Kontraktor)", alamat: "Desa Gajah Mati, Dusun III, Kec. Sungai Menang, Kab. OKI, Sumsel", status: "1" },
  { kode_vendor: "P-0131",   nama_vendor: "Putra Mabam Abadi, PT",             alamat: "Ds Simpang Mesuji RT.001/RW.002, Simpang Pematang, Mesuji, Lampung", status: "1" },
  { kode_vendor: "XXX",      nama_vendor: "INTERNAL",                          alamat: "",                                                                 status: "1" },
];

// ============================================================
//  DATA SUPERVISOR / PENANGGUNG JAWAB
//  Field: id, username, nama, email, status, level,
//         department_id, nama_department, section_id,
//         nama_section, location
//  (format 100% sesuai API asli)
// ============================================================
const userSupervisor = [
  {
    id: "87",  username: "al.widyasworo",   nama: "Al Widyasworo",
    email: "al.widyasworo@pns.co.id",  status: "1", level: "4",
    department_id: "2",  nama_department: "HUMAN RESOURCE DEVELOPMENT & GENERAL SERVICES",
    section_id: "4",     nama_section: "People Development",  location: "CO"
  },
  {
    id: "474", username: "angga.wibowo",    nama: "Angga Wibowo",
    email: "angga.wibowo@pns.co.id",   status: "1", level: "4",
    department_id: "25", nama_department: "HARVESTING",
    section_id: "26",    nama_section: "Harvesting",           location: "E2"
  },
  {
    id: "489", username: "cahyono",         nama: "Cahyono",
    email: "cahyono@pns.co.id",        status: "1", level: "4",
    department_id: "21", nama_department: "PLANTATION",
    section_id: "86",    nama_section: "Plantation Zona A",    location: "E3"
  },
  {
    id: "70",  username: "catur.handayani", nama: "Catur Handayani",
    email: "catur.handayani@pns.co.id", status: "1", level: "4",
    department_id: "2",  nama_department: "HUMAN RESOURCE DEVELOPMENT & GENERAL SERVICES",
    section_id: "5",     nama_section: "Talent Acquisition & Monitoring", location: "HO"
  },
  {
    id: "301", username: "damai.hati",      nama: "Damai Hati",
    email: "damai.hati@pns.co.id",     status: "1", level: "4",
    department_id: "21", nama_department: "PLANTATION",
    section_id: "86",    nama_section: "Plantation Zona A",    location: "E1"
  },
  {
    id: "135", username: "dodi.susilo",     nama: "Dodi Susilo",
    email: "dodi.susilo@pns.co.id",    status: "1", level: "4",
    department_id: "25", nama_department: "HARVESTING",
    section_id: "26",    nama_section: "Harvesting",           location: "E1"
  },
  {
    id: "555", username: "heksa.helmi",     nama: "Heksa Helmi Saputra",
    email: "",                         status: "1", level: "4",
    department_id: "21", nama_department: "PLANTATION",
    section_id: "88",    nama_section: "Plantation Zona B",    location: "E1"
  },
  {
    id: "94",  username: "idris.afandi",    nama: "Idris Afandi",
    email: "idris.afandi@pns.co.id",   status: "1", level: "4",
    department_id: "2",  nama_department: "HUMAN RESOURCE DEVELOPMENT & GENERAL SERVICES",
    section_id: "75",    nama_section: "HR",                   location: "CO"
  },
  {
    id: "508", username: "imam.wijaya",     nama: "Imam Wijaya",
    email: "imam.wijaya@pns.co.id",    status: "1", level: "4",
    department_id: "21", nama_department: "PLANTATION",
    section_id: "88",    nama_section: "Plantation Zona B",    location: "E2"
  },
  {
    id: "488", username: "irwan.heriyanto", nama: "Irwan Heriyanto",
    email: "irwan.heriyanto@pns.co.id", status: "1", level: "4",
    department_id: "2",  nama_department: "HUMAN RESOURCE DEVELOPMENT & GENERAL SERVICES",
    section_id: "3",     nama_section: "Compensation Benefit & Personal Admin", location: "HO"
  },
  {
    id: "436", username: "i.nyoman",        nama: "I Nyoman Oke",
    email: "i.nyoman@pns.co.id",       status: "1", level: "4",
    department_id: "21", nama_department: "PLANTATION",
    section_id: "86",    nama_section: "Plantation Zona A",    location: "E1"
  },
  {
    id: "26",  username: "jhonyzar.abriansyah", nama: "Jhonyzar Abriansyah",
    email: "jhonyzar.abrisansyah@pns.co.id", status: "1", level: "4",
    department_id: "2",  nama_department: "HUMAN RESOURCE DEVELOPMENT & GENERAL SERVICES",
    section_id: "7",     nama_section: "GA",                   location: "CO"
  },
  {
    id: "521", username: "miftahul.khoiry", nama: "Miftahul Khoiry",
    email: "miftahul.khoiry@pns.co.id", status: "1", level: "4",
    department_id: "2",  nama_department: "HUMAN RESOURCE DEVELOPMENT & GENERAL SERVICES",
    section_id: "80",    nama_section: "General Services",     location: "HO"
  },
  {
    id: 530,   username: "rudi.izhar",      nama: "Rudi Izhar",
    email: "",                         status: 1,   level: 4,
    department_id: 0,    nama_department: "",
    section_id: 0,       nama_section: "",            location: ""
  },
  {
    id: 543,   username: "samsul.hadi",     nama: "Samsul Hadi",
    email: "",                         status: 1,   level: 4,
    department_id: 0,    nama_department: "",
    section_id: 0,       nama_section: "",            location: ""
  },
  {
    id: "511", username: "sptd.harvesting1", nama: "SPTD Harvesting1",
    email: "",                         status: "1", level: "4",
    department_id: "25", nama_department: "HARVESTING",
    section_id: "26",    nama_section: "Harvesting",           location: "E1"
  },
  {
    id: "530", username: "sptd.planting.est2", nama: "SPTD Planting Mechanical Estate 2",
    email: "",                         status: "1", level: "4",
    department_id: "21", nama_department: "PLANTATION",
    section_id: "23",    nama_section: "Planting & Mechanical", location: "E2"
  },
  {
    id: "543", username: "sptd.pzb.e3",    nama: "SPTD Plantation Zona B Estate 3",
    email: "",                         status: "1", level: "4",
    department_id: "21", nama_department: "PLANTATION",
    section_id: "88",    nama_section: "Plantation Zona B",    location: "E3"
  },
  {
    id: "206", username: "sri.wardani",     nama: "Sri Wardani",
    email: "sri.wardani@pns.co.id",    status: "1", level: "4",
    department_id: "2",  nama_department: "HUMAN RESOURCE DEVELOPMENT & GENERAL SERVICES",
    section_id: "6",     nama_section: "Organization Development & Performance Management", location: "HO"
  },
];

// ============================================================
//  HTTP SERVER
// ============================================================
const server = http.createServer((req, res) => {
  res.setHeader('Content-Type', 'application/json');
  res.setHeader('Access-Control-Allow-Origin', '*');

  const url = req.url.split('?')[0];

  if (url === '/vendor_kontraktor') {
    const body = JSON.stringify({ data: vendorKontraktor, count: vendorKontraktor.length });
    res.writeHead(200);
    res.end(body);
    console.log(`[${new Date().toLocaleTimeString()}] GET /vendor_kontraktor  → ${vendorKontraktor.length} vendor`);

  } else if (url === '/user_supervisor') {
    const body = JSON.stringify({ data: userSupervisor, count: userSupervisor.length });
    res.writeHead(200);
    res.end(body);
    console.log(`[${new Date().toLocaleTimeString()}] GET /user_supervisor   → ${userSupervisor.length} supervisor`);

  } else {
    res.writeHead(404);
    res.end(JSON.stringify({ success: false, message: 'Endpoint tidak ditemukan' }));
    console.log(`[${new Date().toLocaleTimeString()}] 404 ${req.url}`);
  }
});

server.listen(PORT, '127.0.0.1', () => {
  console.log('');
  console.log('╔══════════════════════════════════════════════════╗');
  console.log('║       MOCK API SERVER — HR Safety Campus         ║');
  console.log('╠══════════════════════════════════════════════════╣');
  console.log(`║  Berjalan di: http://127.0.0.1:${PORT}              ║`);
  console.log('║                                                  ║');
  console.log('║  Endpoint aktif:                                 ║');
  console.log(`║    GET /vendor_kontraktor  (${vendorKontraktor.length} kontraktor)     ║`);
  console.log(`║    GET /user_supervisor    (${userSupervisor.length} supervisor)      ║`);
  console.log('║                                                  ║');
  console.log('║  Di .env Laravel set:                            ║');
  console.log(`║    INTERNAL_API_URL=http://127.0.0.1:${PORT}         ║`);
  console.log('║                                                  ║');
  console.log('║  Tekan Ctrl+C untuk menghentikan.                ║');
  console.log('╚══════════════════════════════════════════════════╝');
  console.log('');
});