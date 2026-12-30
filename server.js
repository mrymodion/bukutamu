import crypto from 'node:crypto';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import express from 'express';
import { tulisTglWaktuGaringPendek } from './lib/format.js';
import {
  addGuest,
  countGuests,
  decodeDataUrl,
  deleteGuest,
  getGuestPhoto,
  getSettings,
  getTempPhoto,
  hasGuestPhoto,
  listGuests,
  saveTempPhoto,
  updateGuest,
  updateSettings,
} from './lib/store.js';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const PORT = Number.parseInt(process.env.PORT || '3000', 10);
const HOST = process.env.HOST || '0.0.0.0';

const app = express();
app.disable('x-powered-by');
app.set('view engine', 'ejs');
app.set('views', path.join(__dirname, 'views'));

// Existing static assets from the original repository.
app.use('/assets', express.static(path.join(__dirname, 'assets')));

app.use(express.urlencoded({ extended: true }));
app.use(express.json({ limit: '6mb' }));
app.use(express.text({ type: ['application/upload', 'text/plain'], limit: '6mb' }));

// Lightweight session cookie (replaces PHP session_start() / $_SESSION['idbukutamu']).
function parseCookies(header) {
  const result = {};
  if (!header) return result;
  for (const part of header.split(';')) {
    const idx = part.indexOf('=');
    if (idx === -1) continue;
    const key = part.slice(0, idx).trim();
    const val = part.slice(idx + 1).trim();
    result[key] = decodeURIComponent(val);
  }
  return result;
}

app.use((req, res, next) => {
  const cookies = parseCookies(req.headers.cookie);
  let sid = cookies.bt_sid;
  if (!sid || !/^[a-zA-Z0-9-]{8,64}$/.test(sid)) {
    sid = crypto.randomUUID();
    res.setHeader('Set-Cookie', `bt_sid=${encodeURIComponent(sid)}; Path=/; HttpOnly; SameSite=Lax`);
  }
  req.btSessionId = sid;
  next();
});

const LOGO_SVG = `<svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 120 120">
  <rect width="120" height="120" rx="18" fill="#1b5e20"/>
  <rect x="6" y="6" width="108" height="108" rx="14" fill="none" stroke="#ffc107" stroke-width="4"/>
  <polygon points="60,18 69,44 96,44 74,60 82,86 60,70 38,86 46,60 24,44 51,44" fill="#ffc107"/>
  <text x="60" y="106" text-anchor="middle" font-family="Arial, sans-serif" font-size="13" font-weight="bold" fill="#ffffff">PN BB</text>
</svg>`;

const NO_PHOTO_SVG = `<svg xmlns="http://www.w3.org/2000/svg" width="320" height="240" viewBox="0 0 320 240">
  <rect width="320" height="240" fill="#e9ecef"/>
  <circle cx="160" cy="92" r="42" fill="#adb5bd"/>
  <path d="M84 214c0-42 34-68 76-68s76 26 76 68" fill="#adb5bd"/>
  <text x="160" y="232" text-anchor="middle" font-family="Arial, sans-serif" font-size="13" fill="#6c757d">Tanpa Foto</text>
</svg>`;

// Fallback images replacing missing /img/logo_ma_low.png and /img/tanpafoto.jpg.
app.get('/img/logo_ma_low.png', (_req, res) => {
  res.type('image/svg+xml').send(LOGO_SVG);
});

app.get('/img/tanpafoto.jpg', (_req, res) => {
  res.type('image/svg+xml').send(NO_PHOTO_SVG);
});

// Serve temporary and saved guest photos from in-memory Maps.
app.get('/foto/tmp/:filename', (req, res) => {
  const match = /^([a-zA-Z0-9-]+)\.jpg$/.exec(req.params.filename);
  if (!match) return res.status(404).end();
  const photo = getTempPhoto(match[1]);
  if (!photo) return res.type('image/svg+xml').send(NO_PHOTO_SVG);
  res.setHeader('Cache-Control', 'no-store');
  return res.type(photo.mime).send(photo.buffer);
});

app.get('/foto/:filename', (req, res) => {
  const match = /^(\d+)\.jpg$/.exec(req.params.filename);
  if (!match) return res.status(404).end();
  const photo = getGuestPhoto(match[1]);
  if (!photo) return res.type('image/svg+xml').send(NO_PHOTO_SVG);
  res.setHeader('Cache-Control', 'no-store');
  return res.type(photo.mime).send(photo.buffer);
});

// Helper to render paginated admin list.
function renderAdminList(req, res) {
  const rset = getSettings();
  const jumdata = countGuests();
  const limdata = Math.max(1, rset.jum_data_hal || 10);
  const jumhal = Math.max(1, Math.ceil(jumdata / limdata));

  let page = Number.parseInt(String(req.query.p || '1'), 10);
  if (!Number.isFinite(page) || page < 1) page = 1;
  if (jumdata > 0 && page > jumhal) {
    return res.redirect(`/@dm1n/index.php?isi=list.php&p=${jumhal}`);
  }

  const offset = (page - 1) * limdata;
  const guests = listGuests({ offset, limit: limdata, order: 'DESC' });
  const startNo = jumdata - offset;

  return res.render('admin/layout', {
    partial: 'list',
    partialData: {
      jumdata,
      limdata,
      jumhal,
      page,
      guests,
      startNo,
      formatDate: tulisTglWaktuGaringPendek,
    },
  });
}

function renderAdminSettings(_req, res) {
  return res.render('admin/layout', {
    partial: 'settings',
    partialData: {
      rdat: getSettings(),
    },
  });
}

function handleAdminUpdate(req, res) {
  const id = req.body.id;
  const page = Number.parseInt(String(req.body.page || '1'), 10) || 1;
  updateGuest(id, {
    nama: req.body.nama,
    jabatan: req.body.jabatan,
    instansi: req.body.instansi,
  });
  return res.render('admin/layout', {
    partial: 'message',
    partialData: {
      message: 'Data Tamu telah diperbarui.',
      highlight: '',
      redirectUrl: `/@dm1n/index.php?isi=list.php&p=${page}`,
    },
  });
}

function handleAdminDelete(req, res) {
  const id = req.body.id;
  const page = Number.parseInt(String(req.body.page || '1'), 10) || 1;
  deleteGuest(id);
  return res.render('admin/layout', {
    partial: 'message',
    partialData: {
      message: 'Data Tamu telah',
      highlight: 'DIHAPUS!.',
      redirectUrl: `/@dm1n/index.php?isi=list.php&p=${page}`,
    },
  });
}

function handleAdminSettingsSave(req, res) {
  updateSettings({
    isi_data: req.body.isi_data,
    jum_data_hal: req.body.jum_data_hal,
    nama_acara: req.body.nama_acara,
  });
  return res.render('admin/layout', {
    partial: 'message',
    partialData: {
      message: 'Pengaturan Telah Disimpan.',
      highlight: '',
      redirectUrl: '/@dm1n/index.php?isi=settings.php',
    },
  });
}

// Guestbook main page.
function renderGuestbook(req, res, { savedGuest = null, error = null } = {}) {
  return res.render('guestbook', {
    settings: getSettings(),
    totalGuests: countGuests(),
    sessionId: req.btSessionId,
    hasTempPhoto: Boolean(getTempPhoto(req.btSessionId)),
    savedGuest,
    error,
  });
}

app.get(['/', '/index.php'], (req, res) => {
  return renderGuestbook(req, res);
});

app.post(['/simpan', '/simpan.php'], (req, res) => {
  const currentSettings = getSettings();
  const nama = String(req.body.nama ?? '').trim();
  const jabatan = String(req.body.jabatan ?? '').trim();
  const instansi = String(req.body.instansi ?? '').trim();

  if (currentSettings.isi_data === 1 && (!nama || !jabatan || !instansi)) {
    res.status(400);
    return renderGuestbook(req, res, {
      error: 'Harap lengkapi seluruh kolom data tamu.',
    });
  }

  const entry = addGuest(
    {
      nama: nama || 'TAMU',
      jabatan: jabatan || '-',
      instansi: instansi || '-',
    },
    req.btSessionId,
  );

  return renderGuestbook(req, res, {
    savedGuest: {
      ...entry,
      checkinFormatted: tulisTglWaktuGaringPendek(entry.checkin),
    },
  });
});

// Webcam capture standalone page (port of /ambilfoto.php).
app.get(['/ambilfoto', '/ambilfoto.php'], (_req, res) => {
  return res.render('ambilfoto');
});

// Webcam snapshot save endpoint (port of /ajax_imgsave.php).
app.post(['/ajax_imgsave', '/ajax_imgsave.php'], (req, res) => {
  const raw = typeof req.body === 'string' ? req.body : req.body?.image ?? '';
  const photo = decodeDataUrl(raw);
  if (!photo) {
    return res.status(400).json({ ok: false, error: 'Invalid image payload' });
  }
  saveTempPhoto(req.btSessionId, photo);
  return res.json({ ok: true, id: req.btSessionId });
});

// Admin index router (whitelisted replacement for PHP `include $isi`).
app.get(['/@dm1n', '/@dm1n/', '/@dm1n/index.php'], (req, res) => {
  const isi = String(req.query.isi || 'list.php');
  if (isi === 'settings.php') {
    return renderAdminSettings(req, res);
  }
  return renderAdminList(req, res);
});

app.post('/@dm1n/index.php', (req, res) => {
  const isi = String(req.query.isi || '');
  if (isi === 'update.php') return handleAdminUpdate(req, res);
  if (isi === 'hapus.php') return handleAdminDelete(req, res);
  if (isi === 'settings-simpan.php') return handleAdminSettingsSave(req, res);
  return res.redirect('/@dm1n/index.php');
});

// Direct admin routes matching original PHP filenames.
app.get('/@dm1n/list.php', renderAdminList);
app.get('/@dm1n/settings.php', renderAdminSettings);
app.post('/@dm1n/update.php', handleAdminUpdate);
app.post('/@dm1n/hapus.php', handleAdminDelete);
app.post('/@dm1n/settings-simpan.php', handleAdminSettingsSave);

// Printable guest list (port of /@dm1n/list-cetak.php).
app.get(['/@dm1n/list-cetak', '/@dm1n/list-cetak.php'], (_req, res) => {
  const guests = listGuests({ order: 'ASC' });
  return res.render('admin/list-cetak', {
    rset: getSettings(),
    jumdata: guests.length,
    guests,
    hasPhoto: hasGuestPhoto,
    formatDate: tulisTglWaktuGaringPendek,
  });
});

app.get('/health', (_req, res) => {
  res.json({ ok: true });
});

app.use((err, _req, res, _next) => {
  console.error('Server error:', err);
  res.status(500).send('Internal Server Error');
});

app.listen(PORT, HOST, () => {
  console.log(`Buku Tamu server listening on http://${HOST}:${PORT}`);
});
