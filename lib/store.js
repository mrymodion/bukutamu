import { nowBangkokSql } from './format.js';

// In-memory store replacing MySQL tables (settings, datatamu) and foto/ directory.
const settings = {
  id: 1,
  isi_data: 1,
  jum_data_hal: 10,
  nama_acara: 'Buku Tamu Digital Pengadilan Negeri Bale Bandung',
};

let nextGuestId = 4;

const guests = [
  {
    id: 1,
    nama: 'BUDI SANTOSO',
    jabatan: 'PEGAWAI NEGERI SIPIL',
    instansi: 'BANDUNG',
    checkin: '2026-12-29 08:15:00',
  },
  {
    id: 2,
    nama: 'SITI RAHMAWATI',
    jabatan: 'ADVOKAT',
    instansi: 'BALEENDAH, KAB. BANDUNG',
    checkin: '2026-12-29 09:30:00',
  },
  {
    id: 3,
    nama: 'AHMAD FAUZI',
    jabatan: 'WIRASWASTA',
    instansi: 'SOREANG, KAB. BANDUNG',
    checkin: '2026-12-29 10:45:00',
  },
];

// Map<guestId, { buffer: Buffer, mime: string }>
const photos = new Map();

// Map<sessionId, { buffer: Buffer, mime: string }>
const tmpPhotos = new Map();

const MAX_PHOTO_BYTES = 5 * 1024 * 1024;

export function getSettings() {
  return { ...settings };
}

export function updateSettings({ isi_data, jum_data_hal, nama_acara }) {
  settings.isi_data = String(isi_data) === '0' ? 0 : 1;
  const parsedLimit = Number.parseInt(String(jum_data_hal), 10);
  if (Number.isFinite(parsedLimit) && parsedLimit >= 1 && parsedLimit <= 500) {
    settings.jum_data_hal = parsedLimit;
  }
  settings.nama_acara = String(nama_acara ?? '').trim().slice(0, 500);
  return getSettings();
}

export function countGuests() {
  return guests.length;
}

export function listGuests({ offset = 0, limit = null, order = 'DESC' } = {}) {
  const sorted = [...guests].sort((a, b) => (order === 'ASC' ? a.id - b.id : b.id - a.id));
  if (limit === null) {
    return sorted;
  }
  return sorted.slice(offset, offset + limit);
}

export function getGuest(id) {
  const numId = Number.parseInt(String(id), 10);
  return guests.find((g) => g.id === numId) ?? null;
}

export function addGuest({ nama, jabatan, instansi }, sessionId) {
  const id = nextGuestId++;
  const entry = {
    id,
    nama: String(nama ?? '').trim().toUpperCase(),
    jabatan: String(jabatan ?? '').trim().toUpperCase(),
    instansi: String(instansi ?? '').trim().toUpperCase(),
    checkin: nowBangkokSql(),
  };
  guests.push(entry);

  if (sessionId && tmpPhotos.has(sessionId)) {
    photos.set(id, tmpPhotos.get(sessionId));
    tmpPhotos.delete(sessionId);
  }
  return entry;
}

export function updateGuest(id, { nama, jabatan, instansi }) {
  const entry = getGuest(id);
  if (!entry) return null;
  entry.nama = String(nama ?? '').trim().toUpperCase();
  entry.jabatan = String(jabatan ?? '').trim().toUpperCase();
  entry.instansi = String(instansi ?? '').trim().toUpperCase();
  return entry;
}

export function deleteGuest(id) {
  const numId = Number.parseInt(String(id), 10);
  const idx = guests.findIndex((g) => g.id === numId);
  if (idx === -1) return false;
  guests.splice(idx, 1);
  photos.delete(numId);
  return true;
}

export function decodeDataUrl(raw) {
  if (typeof raw !== 'string' || !raw.length) return null;
  const commaIdx = raw.indexOf(',');
  if (commaIdx === -1) return null;
  const header = raw.slice(0, commaIdx);
  const payload = raw.slice(commaIdx + 1).trim();
  if (!payload) return null;

  let mime = 'image/jpeg';
  if (/image\/png/i.test(header)) mime = 'image/png';
  else if (/image\/webp/i.test(header)) mime = 'image/webp';

  const buffer = Buffer.from(payload, 'base64');
  if (!buffer.length || buffer.length > MAX_PHOTO_BYTES) return null;
  return { buffer, mime };
}

export function saveTempPhoto(sessionId, photo) {
  if (!sessionId || !photo) return false;
  tmpPhotos.set(sessionId, photo);
  return true;
}

export function getTempPhoto(sessionId) {
  return tmpPhotos.get(sessionId) ?? null;
}

export function clearTempPhoto(sessionId) {
  if (sessionId) tmpPhotos.delete(sessionId);
}

export function getGuestPhoto(id) {
  const numId = Number.parseInt(String(id), 10);
  return photos.get(numId) ?? null;
}

export function hasGuestPhoto(id) {
  const numId = Number.parseInt(String(id), 10);
  return photos.has(numId);
}
