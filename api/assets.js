import { getSupabase, bucket } from '../lib/supabase.js';

export default async function handler(req, res) {
  try {
    const supabase = getSupabase();
    if (req.method === 'GET') {
      const { data, error } = await supabase.from('aset')
        .select('id,judul,nama_file,tipe,ukuran,storage_path,created_at')
        .order('created_at', { ascending: false });
      if (error) throw error;
      const rows = data.map(row => ({
        ...row,
        url: supabase.storage.from(bucket).getPublicUrl(row.storage_path).data.publicUrl
      }));
      return res.status(200).json(rows);
    }
    if (req.method === 'POST') {
      const { title = '', fileName = '', mimeType = '', size = 0, path = '' } = req.body || {};
      const cleanTitle = String(title).trim().slice(0, 150);
      if (!cleanTitle) return res.status(400).json({ error: 'Nama aset wajib diisi.' });
      if (!/^[0-9a-f-]{36}\.(jpg|jpeg|png|gif|webp|mp3|wav|ogg)$/i.test(path)) {
        return res.status(400).json({ error: 'Lokasi file tidak valid.' });
      }
      const { data, error } = await supabase.from('aset').insert({
        judul: cleanTitle,
        nama_file: String(fileName).slice(0, 255),
        tipe: mimeType.toUpperCase(),
        ukuran: Number(size),
        storage_path: path
      }).select('id').single();
      if (error) throw error;
      return res.status(201).json({ id: data.id });
    }
    if (req.method === 'DELETE') {
      const id = Number(req.query.id);
      if (!Number.isInteger(id) || id < 1) return res.status(400).json({ error: 'ID aset tidak valid.' });
      const { data: row, error: findError } = await supabase.from('aset')
        .select('id,storage_path').eq('id', id).single();
      if (findError) throw findError;
      const { error: storageError } = await supabase.storage.from(bucket).remove([row.storage_path]);
      if (storageError) throw storageError;
      const { error: deleteError } = await supabase.from('aset').delete().eq('id', id);
      if (deleteError) throw deleteError;
      return res.status(200).json({ ok: true });
    }
    res.setHeader('Allow', 'GET, POST, DELETE');
    return res.status(405).json({ error: 'Metode tidak didukung.' });
  } catch (error) {
    console.error('assets:', error);
    if (error.code === 'SUPABASE_CONFIG_MISSING') {
      return res.status(503).json({ error: error.message });
    }
    return res.status(500).json({ error: 'Operasi aset gagal. Periksa tabel dan bucket Supabase.' });
  }
}
