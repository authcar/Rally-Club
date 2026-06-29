# 🏗️ Daily Report Bot — PT Mata Tata Ruang

Sistem otomasi laporan harian proyek interior via Telegram.

---

## Stack

| Komponen | Tool |
|---|---|
| Bot Interface | Telegram Bot API |
| Runtime | Node.js |
| AI Analisis | Claude Sonnet (Anthropic) |
| PDF Renderer | Gotenberg (Docker) |

---

## Cara Setup

### 1. Install Node.js dependencies
```bash
npm install
```

### 2. Buat file `.env`
```env
BOT_TOKEN=isi_token_dari_botfather
ANTHROPIC_API_KEY=isi_claude_api_key
GOTENBERG_URL=http://localhost:3000
MANAGEMENT_CHAT_ID=isi_chat_id_grup_manajemen

# Google Drive (Service Account)
GOOGLE_SERVICE_ACCOUNT_EMAIL=your-sa@your-project.iam.gserviceaccount.com
GOOGLE_PRIVATE_KEY="-----BEGIN RSA PRIVATE KEY-----\nisi_private_key\n-----END RSA PRIVATE KEY-----\n"
GDRIVE_ROOT_FOLDER_ID=isi_folder_id_dari_url_drive
```

---

## Setup Google Drive (Service Account)

> Cara ini tidak butuh login browser sama sekali — cocok untuk server/bot.

### Langkah 1: Buat Service Account di Google Cloud
1. Buka [console.cloud.google.com](https://console.cloud.google.com)
2. Buat project baru atau pilih yang existing
3. Aktifkan **Google Drive API**:
   - Cari "Google Drive API" di search bar
   - Klik Enable
4. Buka **IAM & Admin → Service Accounts**
5. Klik **Create Service Account**
   - Nama: `mata-report-bot` (bebas)
   - Klik Create and Continue → Done
6. Klik service account yang baru dibuat
7. Buka tab **Keys** → Add Key → Create New Key → **JSON**
8. File JSON akan ter-download otomatis

### Langkah 2: Ambil data dari file JSON
Buka file JSON yang didownload, ambil:
```json
{
  "client_email": "→ ini untuk GOOGLE_SERVICE_ACCOUNT_EMAIL",
  "private_key": "→ ini untuk GOOGLE_PRIVATE_KEY"
}
```

> ⚠️ Saat paste `private_key` ke `.env`, pastikan ada tanda kutip di awal dan akhir

### Langkah 3: Share folder Google Drive ke Service Account
1. Buat folder di Google Drive (contoh: "Daily Reports - Mata Studio")
2. Klik kanan folder → **Share**
3. Masukkan email service account (`...@...iam.gserviceaccount.com`)
4. Set role: **Editor**
5. Klik Send

### Langkah 4: Ambil Folder ID
URL folder Google Drive: `https://drive.google.com/drive/folders/`**`1AbcDef123XYZ`**

Bagian setelah `/folders/` itu adalah `GDRIVE_ROOT_FOLDER_ID`.

---

## Struktur Folder di Google Drive

Bot akan otomatis buat folder dengan struktur:

```
📁 Daily Reports - Mata Studio (root, kamu buat manual)
└── 📁 Terravia F5/8               ← dibuat otomatis per proyek
    └── 📁 20-05-2026              ← dibuat otomatis per tanggal
        └── 📄 Daily_Report_Terravia_F5_8_20052026.pdf
```

### 3. Jalankan Gotenberg via Docker
```bash
docker run --rm -p 3000:3000 gotenberg/gotenberg:8
```

### 4. Jalankan Bot
```bash
npm start
```

---

## Cara Pakai (Supervisor Lapangan)

```
1. Buka chat dengan bot di Telegram
2. Ketik /mulai
3. Jawab pertanyaan bot (lokasi, SPK, client, tanggal, nama PIC)
4. Kirim foto-foto progress satu per satu
   → Tambahkan caption pada foto untuk deskripsi kegiatan
   → Contoh caption: "Pemasangan plafon laundry - Done"
5. Boleh juga kirim teks kegiatan tambahan kapan saja
6. Ketik SELESAI atau DONE jika semua sudah terkirim
7. Bot akan generate PDF dan kirim otomatis
```

### Commands tersedia:
| Command | Fungsi |
|---|---|
| `/mulai` | Mulai sesi laporan baru |
| `/status` | Cek status sesi aktif |
| `/batal` | Batalkan sesi |
| `SELESAI` atau `DONE` | Finalisasi dan generate PDF |

---

## Cara Dapat MANAGEMENT_CHAT_ID

1. Tambahkan bot ke grup manajemen
2. Kirim pesan sembarang di grup
3. Buka: `https://api.telegram.org/bot<TOKEN>/getUpdates`
4. Cari field `"chat": {"id": ...}` → itu chat ID grupnya

---

## Cara Dapat BOT_TOKEN

1. Chat @BotFather di Telegram
2. Ketik `/newbot`
3. Ikuti instruksi → copy token yang diberikan

---

## Troubleshooting

**PDF tidak generate:**
- Pastikan Gotenberg container running: `docker ps`
- Cek GOTENBERG_URL di .env sudah benar

**AI error:**
- Cek ANTHROPIC_API_KEY sudah valid
- Pastikan ada saldo/quota di Anthropic console

**Bot tidak merespons:**
- Pastikan BOT_TOKEN benar
- Cek apakah ada bot lain dengan token yang sama yang sedang running
