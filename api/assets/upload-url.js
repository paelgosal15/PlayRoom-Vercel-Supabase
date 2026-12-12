import { randomUUID } from 'node:crypto';
import { getSupabase, bucket } from '../../lib/supabase.js';

const allowed = new Map([
  ['jpg', 'image/jpeg'], ['jpeg', 'image/jpeg'], ['png', 'image/png'],
  ['gif', 'image/gif'], ['webp', 'image/webp'], ['mp3', 'audio/mpeg'],
  ['wav', 'audio/wav'], ['ogg', 'audio/ogg']
]);

export default async function handler(req, res) {
  if (req.method !== 'POST') return res.status(405).json({ error: 'Metode tidak didukung.' });
  try {
    const supabase = getSupabase();
    const { fileName = '', mimeType = '', size = 0 } = req.body || {};
    const ext = String(fileName).split('.').pop().toLowerCase();
    if (!allowed.has(ext) || allowed.get(ext) !== mimeType) {
      return res.status(400).json({ error: 'Format file tidak didukung.' });
    }
    if (!Number.isFinite(Number(size)) || Number(size) < 1 || Number(size) > 10 * 1024 * 1024) {
      return res.status(400).json({ error: 'Ukuran file maksimal 10 MB.' });
    }
    const path = `${randomUUID()}.${ext}`;
    const { data, error } = await supabase.storage.from(bucket).createSignedUploadUrl(path);
    if (error) throw error;
    return res.status(200).json({ path: data.path, token: data.token });
  } catch (error) {
    console.error('upload-url:', error);
    if (error.code === 'SUPABASE_CONFIG_MISSING') {
      return res.status(503).json({ error: error.message });
    }
    return res.status(500).json({ error: 'Tidak dapat menyiapkan unggahan. Periksa konfigurasi Supabase.' });
  }
}
