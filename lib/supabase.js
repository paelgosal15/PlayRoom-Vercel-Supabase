import { createClient } from '@supabase/supabase-js';

export const bucket = 'asset-files';

let client;
export function getSupabase() {
  const projectUrl = process.env.SUPABASE_URL;
  const secretKey = process.env.SUPABASE_SECRET_KEY || process.env.SUPABASE_SERVICE_ROLE_KEY;
  if (!projectUrl || !secretKey) {
    const error = new Error('Konfigurasi Supabase server belum lengkap. Atur SUPABASE_URL dan SUPABASE_SECRET_KEY di Vercel, lalu redeploy.');
    error.code = 'SUPABASE_CONFIG_MISSING';
    throw error;
  }
  if (!client) client = createClient(projectUrl, secretKey, {
    auth: { persistSession: false, autoRefreshToken: false }
  });
  return client;
}
