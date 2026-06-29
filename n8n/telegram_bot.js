/**
 * ============================================================
 * DAILY REPORT BOT — PT MATA TATA RUANG
 * Telegram Bot (Node.js + node-telegram-bot-api)
 * ============================================================
 *
 * SETUP:
 *   npm install node-telegram-bot-api axios form-data dotenv
 *
 * .env file:
 *   BOT_TOKEN=your_telegram_bot_token
 *   ANTHROPIC_API_KEY=your_claude_api_key
 *   GOTENBERG_URL=http://localhost:3000
 *   MANAGEMENT_CHAT_ID=your_management_group_chat_id
 *
 *   # Google Drive (Service Account)
 *   GOOGLE_SERVICE_ACCOUNT_EMAIL=your-sa@your-project.iam.gserviceaccount.com
 *   GOOGLE_PRIVATE_KEY="-----BEGIN RSA PRIVATE KEY-----\n...\n-----END RSA PRIVATE KEY-----\n"
 *   GDRIVE_ROOT_FOLDER_ID=your_root_folder_id
 *   # Folder struktur otomatis: Root → NamaProyek → Tanggal → daily_report.pdf
 *
 * CARA PAKAI SUPERVISOR:
 *   1. /mulai → Bot minta isi info proyek step by step
 *   2. Kirim foto satu per satu (boleh dengan caption kegiatan)
 *   3. Ketik SELESAI atau DONE → Bot generate PDF, kirim ke Telegram + simpan ke Drive
 * ============================================================
 */

require("dotenv").config();
const TelegramBot = require("node-telegram-bot-api");
const axios = require("axios");
const FormData = require("form-data");
const fs = require("fs");
const path = require("path");
const { google } = require("googleapis");

const bot = new TelegramBot(process.env.BOT_TOKEN, { polling: true });

// ============================================================
// SESSION STORE (in-memory, ganti Redis kalau production)
// ============================================================
const sessions = {};

const STEPS = ["lokasi", "spk", "client", "tanggal", "pic"];

const STEP_PROMPTS = {
  lokasi: "📍 *Lokasi proyek?*\nContoh: Terravia F5/8, BSD",
  spk: "📋 *Nomor SPK?*\nContoh: SPK/MATA/2518/SPK/KON/INT/01/R0",
  client: "👤 *Nama client?*\nContoh: Ko Aliang",
  tanggal:
    "📅 *Tanggal laporan?*\nContoh: 20/05/2026\n_(kosongkan untuk hari ini)_",
  pic: "✍️ *Nama supervisor/PIC lapangan?*\nContoh: Darius",
};

function getToday() {
  const d = new Date();
  return `${String(d.getDate()).padStart(2, "0")}/${String(d.getMonth() + 1).padStart(2, "0")}/${d.getFullYear()}`;
}

function initSession(chatId) {
  sessions[chatId] = {
    step: "lokasi",
    info: {},
    kegiatan_raw: [],
    photos: [], // { fileId, caption, index }
    photo_counter: 0,
    started_at: Date.now(),
  };
}

// ============================================================
// COMMAND: /mulai — start new report session
// ============================================================
bot.onText(/\/mulai/, (msg) => {
  const chatId = msg.chat.id;

  if (sessions[chatId]) {
    bot.sendMessage(
      chatId,
      "⚠️ Sesi laporan sedang berjalan. Ketik *BATAL* untuk mulai ulang.",
      { parse_mode: "Markdown" }
    );
    return;
  }

  initSession(chatId);
  bot.sendMessage(
    chatId,
    `🏗️ *DAILY REPORT — PT MATA TATA RUANG*\n\nMulai laporan baru! Jawab pertanyaan berikut satu per satu.\n\n${STEP_PROMPTS["lokasi"]}`,
    { parse_mode: "Markdown" }
  );
});

// ============================================================
// COMMAND: /batal — cancel session
// ============================================================
bot.onText(/\/batal|^BATAL$/i, (msg) => {
  const chatId = msg.chat.id;
  delete sessions[chatId];
  bot.sendMessage(chatId, "❌ Sesi dibatalkan. Ketik /mulai untuk memulai lagi.");
});

// ============================================================
// COMMAND: /status — check session status
// ============================================================
bot.onText(/\/status/, (msg) => {
  const chatId = msg.chat.id;
  const s = sessions[chatId];
  if (!s) {
    bot.sendMessage(chatId, "Tidak ada sesi aktif. Ketik /mulai untuk memulai.");
    return;
  }
  const photoCount = s.photos.length;
  const kegiatanCount = s.kegiatan_raw.length;
  bot.sendMessage(
    chatId,
    `📊 *Status Sesi:*\n` +
      `📍 Lokasi: ${s.info.lokasi || "-"}\n` +
      `📋 SPK: ${s.info.spk || "-"}\n` +
      `👤 Client: ${s.info.client || "-"}\n` +
      `📅 Tanggal: ${s.info.tanggal || "-"}\n` +
      `✍️ PIC: ${s.info.pic || "-"}\n\n` +
      `🖼️ Foto terkirim: ${photoCount}\n` +
      `📝 Kegiatan dicatat: ${kegiatanCount}\n\n` +
      `_Ketik SELESAI jika sudah selesai._`,
    { parse_mode: "Markdown" }
  );
});

// ============================================================
// MAIN MESSAGE HANDLER
// ============================================================
bot.on("message", async (msg) => {
  const chatId = msg.chat.id;
  const text = msg.text?.trim();
  const s = sessions[chatId];

  // Skip commands
  if (text && text.startsWith("/")) return;

  // No active session
  if (!s) {
    if (text && !text.startsWith("/")) {
      bot.sendMessage(chatId, "Ketik /mulai untuk memulai laporan harian.");
    }
    return;
  }

  // ─── HANDLE: SELESAI / DONE ───────────────────────────────
  if (text && /^(SELESAI|DONE)$/i.test(text)) {
    if (s.step !== "collecting") {
      bot.sendMessage(chatId, "⚠️ Lengkapi info proyek dulu sebelum mengirim SELESAI.");
      return;
    }
    if (s.photos.length === 0) {
      bot.sendMessage(chatId, "⚠️ Belum ada foto terkirim. Kirim minimal 1 foto kegiatan.");
      return;
    }

    await handleFinalize(chatId, s);
    return;
  }

  // ─── HANDLE: INFO COLLECTION STEPS ───────────────────────
  if (STEPS.includes(s.step)) {
    const currentStep = s.step;

    // Tanggal: boleh kosong → pakai hari ini
    if (currentStep === "tanggal") {
      s.info.tanggal = text && text.length > 3 ? text : getToday();
    } else {
      if (!text) {
        bot.sendMessage(chatId, "⚠️ Tidak boleh kosong. Coba lagi:");
        return;
      }
      s.info[currentStep] = text;
    }

    // Next step
    const nextIndex = STEPS.indexOf(currentStep) + 1;
    if (nextIndex < STEPS.length) {
      s.step = STEPS[nextIndex];
      bot.sendMessage(chatId, STEP_PROMPTS[s.step], { parse_mode: "Markdown" });
    } else {
      // All info collected → move to photo collection
      s.step = "collecting";
      bot.sendMessage(
        chatId,
        `✅ *Info proyek tersimpan!*\n\n` +
          `Sekarang kirim:\n` +
          `🖼️ *Foto-foto* progress (satu per satu)\n` +
          `📝 *Teks kegiatan* bisa dikirim kapan saja (format bebas, AI yang olah)\n\n` +
          `💡 *Tips caption foto:*\n` +
          `_"Pemasangan plafon area laundry - Done"_\n` +
          `_"Plimiran HPL bedroom 3 - On Progress"_\n\n` +
          `Ketik *SELESAI* jika sudah semua terkirim.`,
        { parse_mode: "Markdown" }
      );
    }
    return;
  }

  // ─── HANDLE: TEXT KEGIATAN (during collecting) ────────────
  if (s.step === "collecting" && text) {
    s.kegiatan_raw.push(text);
    bot.sendMessage(chatId, `📝 Catatan kegiatan tersimpan. (${s.kegiatan_raw.length} total)`);
    return;
  }
});

// ============================================================
// PHOTO HANDLER
// ============================================================
bot.on("photo", async (msg) => {
  const chatId = msg.chat.id;
  const s = sessions[chatId];

  if (!s || s.step !== "collecting") {
    bot.sendMessage(chatId, "Ketik /mulai dulu untuk memulai sesi laporan.");
    return;
  }

  s.photo_counter++;
  const caption = msg.caption || "";
  const fileId = msg.photo[msg.photo.length - 1].file_id; // ambil resolusi tertinggi

  s.photos.push({
    index: s.photo_counter,
    fileId,
    caption,
  });

  bot.sendMessage(
    chatId,
    `🖼️ Foto #${s.photo_counter} diterima.${caption ? `\n_"${caption}"_` : ""}\n\nKirim foto berikutnya atau ketik *SELESAI* jika sudah.`,
    { parse_mode: "Markdown" }
  );
});

// ============================================================
// FINALIZE: Download foto → Claude API → Generate PDF → Kirim + Drive
// ============================================================
async function handleFinalize(chatId, session) {
  bot.sendMessage(chatId, "⏳ Memproses laporan... mohon tunggu sebentar.");

  try {
    // 1. Download semua foto dan convert ke base64
    bot.sendMessage(chatId, "📥 Mengunduh foto...");
    const photosBase64 = await downloadPhotos(session.photos);

    // 2. Kirim ke Claude untuk analisis dan strukturisasi
    bot.sendMessage(chatId, "🤖 AI sedang menganalisis dan menyusun laporan...");
    const reportData = await analyzeWithClaude(session, photosBase64);

    // 3. Generate HTML → PDF via Gotenberg
    bot.sendMessage(chatId, "📄 Membuat PDF...");
    const pdfBuffer = await generatePDF(reportData, photosBase64);

    // Nama file PDF: Daily_Report_NamaProyek_YYYYMMDD.pdf
    const safeLokasi = reportData.lokasi.replace(/[^a-zA-Z0-9]/g, "_");
    const safeDate = reportData.tanggal.replace(/\//g, "");
    const pdfName = `Daily_Report_${safeLokasi}_${safeDate}.pdf`;

    // 4. Upload ke Google Drive (jalankan paralel dengan pengiriman Telegram)
    bot.sendMessage(chatId, "☁️ Menyimpan ke Google Drive...");
    const driveResult = await uploadToGoogleDrive(pdfBuffer, pdfName, reportData);

    // 5. Kirim PDF ke chat supervisor
    await bot.sendDocument(chatId, pdfBuffer, {}, { filename: pdfName, contentType: "application/pdf" });

    // 6. Kirim ke grup manajemen jika ada
    if (process.env.MANAGEMENT_CHAT_ID) {
      const driveLink = driveResult?.webViewLink
        ? `\n🔗 [Lihat di Drive](${driveResult.webViewLink})`
        : "";

      await bot.sendDocument(
        process.env.MANAGEMENT_CHAT_ID,
        pdfBuffer,
        {
          caption:
            `📋 *Daily Report Masuk*\n` +
            `📍 ${reportData.lokasi}\n` +
            `👤 Client: ${reportData.client}\n` +
            `📅 ${reportData.tanggal}\n` +
            `✍️ PIC: ${reportData.pic}\n` +
            `📊 Total kegiatan: ${reportData.kegiatan.length} item` +
            driveLink,
          parse_mode: "Markdown",
        },
        { filename: pdfName, contentType: "application/pdf" }
      );
    }

    // 7. Notifikasi sukses ke supervisor dengan link Drive
    const driveMsg = driveResult?.webViewLink
      ? `\n☁️ Tersimpan di Drive: ${driveResult.webViewLink}`
      : "\n☁️ Google Drive: tidak dikonfigurasi";

    bot.sendMessage(
      chatId,
      `✅ *Laporan berhasil dibuat!*\n\n📄 PDF sudah dikirim${driveMsg}`,
      { parse_mode: "Markdown", disable_web_page_preview: true }
    );

    // Hapus sesi
    delete sessions[chatId];
  } catch (err) {
    console.error("Error finalize:", err);
    bot.sendMessage(
      chatId,
      `❌ Terjadi error: ${err.message}\n\nCoba ketik SELESAI lagi atau hubungi admin.`
    );
  }
}

// ============================================================
// HELPER: Download foto dari Telegram → base64
// ============================================================
async function downloadPhotos(photos) {
  const results = [];
  for (const photo of photos) {
    const fileUrl = await bot.getFileLink(photo.fileId);
    const response = await axios.get(fileUrl, { responseType: "arraybuffer" });
    const base64 = Buffer.from(response.data).toString("base64");
    results.push({
      index: photo.index,
      caption: photo.caption,
      base64,
      mimeType: "image/jpeg",
    });
  }
  return results;
}

// ============================================================
// HELPER: Claude API — analisis foto + strukturisasi JSON
// ============================================================
async function analyzeWithClaude(session, photosBase64) {
  const systemPrompt = `Kamu adalah asisten yang bertugas membuat laporan harian proyek interior untuk PT Mata Tata Ruang.
Analisis foto-foto proyek dan teks kegiatan yang diberikan, lalu hasilkan HANYA JSON valid tanpa markdown, tanpa penjelasan tambahan.

Struktur JSON yang harus dihasilkan:
{
  "spk": "string",
  "lokasi": "string", 
  "client": "string",
  "tanggal": "string",
  "pic": "string",
  "manpower": [
    { "no": 1, "klasifikasi": "Tim Office", "aktif_site": 0, "aktif_ws": 0, "lembur": 0, "alpha": 0, "jumlah": 0 },
    { "no": 2, "klasifikasi": "Tim Kayu", "aktif_site": 0, "aktif_ws": 0, "lembur": 0, "alpha": 0, "jumlah": 0 },
    { "no": 3, "klasifikasi": "Tim Finishing", "aktif_site": 0, "aktif_ws": 0, "lembur": 0, "alpha": 0, "jumlah": 0 },
    { "no": 4, "klasifikasi": "Tim Elektrikal", "aktif_site": 0, "aktif_ws": 0, "lembur": 0, "alpha": 0, "jumlah": 0 },
    { "no": 5, "klasifikasi": "Tim Sipil", "aktif_site": 0, "aktif_ws": 0, "lembur": 0, "alpha": 0, "jumlah": 0 },
    { "no": 6, "klasifikasi": "Tim Kaca/Cermin", "aktif_site": 0, "aktif_ws": 0, "lembur": 0, "alpha": 0, "jumlah": 0 },
    { "no": 7, "klasifikasi": "Tim Sofa", "aktif_site": 0, "aktif_ws": 0, "lembur": 0, "alpha": 0, "jumlah": 0 },
    { "no": 8, "klasifikasi": "Tim Lain-lain", "aktif_site": 0, "aktif_ws": 0, "lembur": 0, "alpha": 0, "jumlah": 0 }
  ],
  "kegiatan": [
    {
      "no": 1,
      "tim": "Tim Kayu",
      "deskripsi": "string",
      "status": "Done" | "On Progress",
      "foto_ref": [1, 2]
    }
  ]
}

ATURAN PENTING:
- Kelompokkan kegiatan berdasarkan tim (Tim Kayu, Tim Sipil, Tim Finishing, dst)
- foto_ref: array nomor foto yang relevan dengan kegiatan tersebut (cocokkan dari caption foto)
- status: "Done" jika pekerjaan selesai, "On Progress" jika masih berlangsung
- Perkirakan manpower dari konteks foto dan teks (berapa orang yang terlihat/disebut per tim)
- jumlah manpower = aktif_site + aktif_ws
- Jika info tidak cukup, isi dengan 0`;

  // Build content array dengan semua foto
  const content = [];

  // Tambahkan semua foto
  for (const photo of photosBase64) {
    content.push({
      type: "image",
      source: {
        type: "base64",
        media_type: photo.mimeType,
        data: photo.base64,
      },
    });
    if (photo.caption) {
      content.push({
        type: "text",
        text: `[Foto #${photo.index}]: ${photo.caption}`,
      });
    }
  }

  // Tambahkan teks kegiatan tambahan dari supervisor
  content.push({
    type: "text",
    text: `
INFO PROYEK:
- SPK: ${session.info.spk}
- Lokasi: ${session.info.lokasi}
- Client: ${session.info.client}
- Tanggal: ${session.info.tanggal}
- PIC: ${session.info.pic}

CATATAN KEGIATAN DARI SUPERVISOR:
${session.kegiatan_raw.length > 0 ? session.kegiatan_raw.join("\n") : "Tidak ada catatan tambahan"}

Total foto: ${photosBase64.length} foto

Hasilkan JSON laporan sesuai struktur yang diminta. HANYA JSON, tanpa markdown.
    `,
  });

  const response = await axios.post(
    "https://api.anthropic.com/v1/messages",
    {
      model: "claude-sonnet-4-20250514",
      max_tokens: 4000,
      system: systemPrompt,
      messages: [{ role: "user", content }],
    },
    {
      headers: {
        "Content-Type": "application/json",
        "x-api-key": process.env.ANTHROPIC_API_KEY,
        "anthropic-version": "2023-06-01",
      },
    }
  );

  const rawText = response.data.content[0].text.trim();

  // Strip markdown kalau ada
  const cleaned = rawText.replace(/```json|```/g, "").trim();
  return JSON.parse(cleaned);
}

// ============================================================
// HELPER: Generate HTML → PDF via Gotenberg
// ============================================================
async function generatePDF(reportData, photosBase64) {
  const html = buildHTML(reportData, photosBase64);

  const form = new FormData();
  form.append("files", Buffer.from(html, "utf-8"), {
    filename: "index.html",
    contentType: "text/html",
  });
  form.append("paperWidth", "8.27");   // A4
  form.append("paperHeight", "11.69");
  form.append("marginTop", "0.5");
  form.append("marginBottom", "0.5");
  form.append("marginLeft", "0.5");
  form.append("marginRight", "0.5");

  const response = await axios.post(
    `${process.env.GOTENBERG_URL}/forms/chromium/convert/html`,
    form,
    {
      headers: form.getHeaders(),
      responseType: "arraybuffer",
      timeout: 60000,
    }
  );

  return Buffer.from(response.data);
}

// ============================================================
// HELPER: Build HTML template untuk PDF
// ============================================================
function buildHTML(data, photos) {
  // Group kegiatan by tim
  const grouped = {};
  for (const k of data.kegiatan) {
    if (!grouped[k.tim]) grouped[k.tim] = [];
    grouped[k.tim].push(k);
  }

  // Build manpower rows
  const manpowerRows = data.manpower
    .map(
      (m) => `
    <tr>
      <td>${m.no}</td>
      <td>${m.klasifikasi}</td>
      <td>${m.aktif_site || ""}</td>
      <td>${m.aktif_ws || ""}</td>
      <td>${m.lembur || ""}</td>
      <td>${m.alpha || ""}</td>
      <td>${m.jumlah || ""}</td>
    </tr>`
    )
    .join("");

  // Build kegiatan rows (grouped by tim)
  let kegiatanRows = "";
  const timOrder = [
    "Tim Kayu", "Tim Office", "Tim Finishing", "Tim Elektrikal",
    "Tim Sipil", "Tim Kaca/Cermin", "Tim Sofa", "Tim Lain-lain",
  ];

  for (const tim of timOrder) {
    if (!grouped[tim] || grouped[tim].length === 0) continue;
    kegiatanRows += `
      <tr class="tim-header">
        <td colspan="4">PROGRESS ${tim.toUpperCase()} ONSITE</td>
      </tr>`;
    for (const k of grouped[tim]) {
      const statusClass = k.status === "Done" ? "status-done" : "status-progress";
      const fotoRefs = k.foto_ref && k.foto_ref.length > 0
        ? k.foto_ref.map((r) => `#${r}`).join(", ")
        : "";
      kegiatanRows += `
      <tr>
        <td>${k.no}</td>
        <td>${k.deskripsi}</td>
        <td class="${statusClass}">${k.status}</td>
        <td class="foto-ref">${fotoRefs}</td>
      </tr>`;
    }
  }

  // Build dokumentasi grid
  const fotoGrid = photos
    .map(
      (p) => `
      <div class="foto-item">
        <img src="data:${p.mimeType};base64,${p.base64}" alt="Foto ${p.index}" />
        <div class="foto-number">${p.index}</div>
        ${p.caption ? `<div class="foto-caption">${p.caption}</div>` : ""}
      </div>`
    )
    .join("");

  return `<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  
  body {
    font-family: 'Arial', sans-serif;
    font-size: 10px;
    color: #1a1a1a;
    background: #fff;
  }

  /* ── HEADER ── */
  .header {
    display: flex;
    align-items: center;
    border: 2px solid #1a1a1a;
    margin-bottom: 12px;
  }
  .header-logo {
    width: 80px;
    min-height: 60px;
    border-right: 2px solid #1a1a1a;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 8px;
    font-size: 8px;
    font-weight: bold;
    color: #555;
    text-align: center;
  }
  .header-title {
    flex: 1;
    text-align: center;
    padding: 8px;
  }
  .header-title h1 {
    font-size: 20px;
    font-weight: 900;
    letter-spacing: 2px;
    color: #1a1a1a;
  }
  .header-title p {
    font-size: 10px;
    color: #444;
    margin-top: 2px;
  }
  .header-title .project-name {
    font-size: 12px;
    font-weight: 700;
    color: #1a1a1a;
    margin-top: 4px;
  }

  /* ── META INFO ── */
  .meta-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4px;
    margin-bottom: 14px;
    font-size: 9.5px;
  }
  .meta-item { display: flex; gap: 4px; }
  .meta-label { font-weight: 700; min-width: 55px; }

  /* ── SECTION TITLE ── */
  .section-title {
    background: #1a1a1a;
    color: #fff;
    text-align: center;
    font-weight: 700;
    font-size: 10px;
    padding: 5px;
    letter-spacing: 1px;
    margin-bottom: 0;
  }

  /* ── TABLES ── */
  table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 16px;
    font-size: 9.5px;
  }
  th {
    background: #f0f0f0;
    border: 1px solid #999;
    padding: 5px 6px;
    font-weight: 700;
    text-align: center;
  }
  td {
    border: 1px solid #bbb;
    padding: 5px 6px;
    vertical-align: middle;
  }
  tr:nth-child(even) td { background: #fafafa; }

  /* Manpower table */
  .manpower-table td:first-child,
  .manpower-table th:first-child { width: 30px; text-align: center; }
  .manpower-table td:not(:first-child):not(:nth-child(2)) { text-align: center; }

  /* Kegiatan table */
  .kegiatan-table td:first-child { width: 28px; text-align: center; }
  .kegiatan-table td:nth-child(3) { width: 80px; text-align: center; }
  .kegiatan-table td:nth-child(4) { width: 60px; text-align: center; font-size: 8.5px; color: #666; }

  .tim-header td {
    background: #e8e8e8 !important;
    font-weight: 700;
    font-size: 9px;
    letter-spacing: 0.5px;
    padding: 4px 6px;
    border: 1px solid #999;
  }

  .status-done {
    color: #1a7a1a;
    font-weight: 700;
  }
  .status-progress {
    color: #b85c00;
    font-weight: 700;
  }
  .foto-ref {
    font-size: 8px;
    color: #555;
  }

  /* ── SIGNATURE ── */
  .signature-row {
    display: flex;
    justify-content: space-between;
    margin: 8px 0 20px;
    font-size: 9.5px;
  }
  .signature-box {
    text-align: center;
    width: 160px;
  }
  .signature-box .sig-line {
    border-top: 1px solid #1a1a1a;
    margin-top: 40px;
    padding-top: 4px;
  }

  /* ── DOKUMENTASI ── */
  .foto-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin-top: 4px;
  }
  .foto-item {
    border: 1px solid #ccc;
    overflow: hidden;
    page-break-inside: avoid;
  }
  .foto-item img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    display: block;
  }
  .foto-number {
    background: #1a1a1a;
    color: #fff;
    text-align: center;
    font-size: 9px;
    font-weight: 700;
    padding: 3px;
  }
  .foto-caption {
    font-size: 8px;
    color: #444;
    padding: 3px 5px;
    border-top: 1px solid #eee;
    font-style: italic;
  }

  /* ── PAGE BREAK ── */
  .page-break { page-break-before: always; }
</style>
</head>
<body>

<!-- HEADER -->
<div class="header">
  <div class="header-logo">
    MATA<br>STUDIO
  </div>
  <div class="header-title">
    <h1>DAILY PROGRESS</h1>
    <p>PT MATA TATA RUANG</p>
    <p class="project-name">Proyek : ${data.lokasi}</p>
  </div>
</div>

<!-- META INFO -->
<div class="meta-grid">
  <div class="meta-item">
    <span class="meta-label">SPK</span>
    <span>: ${data.spk}</span>
  </div>
  <div class="meta-item">
    <span class="meta-label">Add</span>
    <span>: -</span>
  </div>
  <div class="meta-item">
    <span class="meta-label">Lokasi</span>
    <span>: ${data.lokasi}</span>
  </div>
  <div class="meta-item">
    <span class="meta-label">Tanggal</span>
    <span>: ${data.tanggal}</span>
  </div>
  <div class="meta-item">
    <span class="meta-label">Client</span>
    <span>: ${data.client}</span>
  </div>
</div>

<!-- MANPOWER TABLE -->
<div class="section-title">MAN POWER</div>
<table class="manpower-table">
  <thead>
    <tr>
      <th>NO</th>
      <th>KLASIFIKASI</th>
      <th>AKTIF (Site)</th>
      <th>AKTIF (Ws)</th>
      <th>LEMBUR</th>
      <th>ALPHA</th>
      <th>JUMLAH</th>
    </tr>
  </thead>
  <tbody>
    ${manpowerRows}
  </tbody>
</table>

<!-- KEGIATAN TABLE -->
<div class="section-title">KEGIATAN</div>
<table class="kegiatan-table">
  <thead>
    <tr>
      <th>NO</th>
      <th>KEJADIAN & KEGIATAN LAPANGAN</th>
      <th>KET.</th>
      <th>FOTO REF</th>
    </tr>
  </thead>
  <tbody>
    ${kegiatanRows}
  </tbody>
</table>

<!-- SIGNATURE -->
<div class="signature-row">
  <div class="signature-box">
    <p>Diajukan Oleh:</p>
    <div class="sig-line">${data.pic}</div>
  </div>
  <div class="signature-box">
    <p>Diperiksa Oleh:</p>
    <div class="sig-line"></div>
  </div>
</div>

<!-- DOKUMENTASI -->
<div class="page-break"></div>
<div class="section-title">DOKUMENTASI</div>
<div class="foto-grid">
  ${fotoGrid}
</div>

</body>
</html>`;
}

// ============================================================
// GOOGLE DRIVE: Auth via Service Account
// ============================================================
function getDriveAuth() {
  const credentials = {
    client_email: process.env.GOOGLE_SERVICE_ACCOUNT_EMAIL,
    private_key: process.env.GOOGLE_PRIVATE_KEY?.replace(/\\n/g, "\n"),
  };

  const auth = new google.auth.JWT(
    credentials.client_email,
    null,
    credentials.private_key,
    ["https://www.googleapis.com/auth/drive"]
  );

  return auth;
}

// ============================================================
// GOOGLE DRIVE: Cari atau buat folder berdasarkan nama
// ============================================================
async function findOrCreateFolder(drive, name, parentId) {
  // Cari folder dengan nama ini di dalam parent
  const search = await drive.files.list({
    q: `name='${name}' and mimeType='application/vnd.google-apps.folder' and '${parentId}' in parents and trashed=false`,
    fields: "files(id, name)",
    spaces: "drive",
  });

  if (search.data.files.length > 0) {
    return search.data.files[0].id;
  }

  // Buat folder baru jika tidak ada
  const folder = await drive.files.create({
    requestBody: {
      name,
      mimeType: "application/vnd.google-apps.folder",
      parents: [parentId],
    },
    fields: "id",
  });

  return folder.data.id;
}

// ============================================================
// GOOGLE DRIVE: Upload PDF
// Struktur folder: Root → Nama Proyek → Tanggal (DD-MM-YYYY)
// ============================================================
async function uploadToGoogleDrive(pdfBuffer, filename, reportData) {
  // Skip jika env tidak lengkap
  if (
    !process.env.GOOGLE_SERVICE_ACCOUNT_EMAIL ||
    !process.env.GOOGLE_PRIVATE_KEY ||
    !process.env.GDRIVE_ROOT_FOLDER_ID
  ) {
    console.warn("⚠️ Google Drive env tidak lengkap, skip upload.");
    return null;
  }

  try {
    const auth = getDriveAuth();
    const drive = google.drive({ version: "v3", auth });

    const rootFolderId = process.env.GDRIVE_ROOT_FOLDER_ID;

    // Buat/cari folder proyek → contoh: "Terravia F5/8"
    const proyekFolderId = await findOrCreateFolder(
      drive,
      reportData.lokasi,
      rootFolderId
    );

    // Buat/cari folder tanggal → contoh: "20-05-2026"
    const tanggalFormatted = reportData.tanggal.replace(/\//g, "-");
    const tanggalFolderId = await findOrCreateFolder(
      drive,
      tanggalFormatted,
      proyekFolderId
    );

    // Upload PDF ke folder tanggal
    const { Readable } = require("stream");
    const stream = new Readable();
    stream.push(pdfBuffer);
    stream.push(null);

    const uploadResponse = await drive.files.create({
      requestBody: {
        name: filename,
        mimeType: "application/pdf",
        parents: [tanggalFolderId],
      },
      media: {
        mimeType: "application/pdf",
        body: stream,
      },
      fields: "id, name, webViewLink, webContentLink",
    });

    // Set permission: anyone with link can view
    await drive.permissions.create({
      fileId: uploadResponse.data.id,
      requestBody: {
        role: "reader",
        type: "anyone",
      },
    });

    console.log(`✅ Drive upload sukses: ${uploadResponse.data.webViewLink}`);
    return uploadResponse.data;
  } catch (err) {
    // Drive upload error tidak boleh stop flow utama
    console.error("❌ Google Drive upload error:", err.message);
    return null;
  }
}

console.log("🤖 Daily Report Bot aktif. Menunggu pesan...");
