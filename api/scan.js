import dns from 'node:dns/promises';
import net from 'node:net';

function isPublicIp(ip) {
  if (net.isIP(ip) === 4) {
    const a = ip.split('.').map(Number);
    return !(a[0] === 0 || a[0] === 10 || a[0] === 127 || a[0] >= 224 ||
      (a[0] === 169 && a[1] === 254) || (a[0] === 192 && a[1] === 168) ||
      (a[0] === 172 && a[1] >= 16 && a[1] <= 31) ||
      (a[0] === 100 && a[1] >= 64 && a[1] <= 127) ||
      (a[0] === 198 && (a[1] === 18 || a[1] === 19)));
  }
  if (net.isIP(ip) === 6) return /^2|^3/.test(ip) && !ip.toLowerCase().startsWith('2001:db8:');
  return false;
}
function hardware(server) {
  const rules = [
    ['cloudflare','Edge CDN Network (Distributed Proxy)'],['cloudfront','AWS CloudFront (Edge CDN)'],
    ['google','Infrastruktur Google (Cloud)'],['vercel','Serverless / Edge Platform (Vercel)'],
    ['netlify','Serverless / Edge Platform (Netlify)'],['litespeed','Shared / Cloud Hosting dengan LiteSpeed'],
    ['nginx','Server Linux dengan Nginx'],['apache','Server Linux dengan Apache'],['microsoft-iis','Windows Server (IIS)']
  ];
  return rules.find(([key])=>server.toLowerCase().includes(key))?.[1] || 'Tidak dapat diprediksi (identitas server disembunyikan)';
}
export default async function handler(req,res) {
  if(req.method!=='POST') return res.status(405).json({error:'Metode tidak didukung.'});
  const input=String(req.body?.target||'').trim().replace(/^https?:\/\//i,'').split(/[/:?#]/)[0].toLowerCase();
  if(input.length>253 || !/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/i.test(input)) return res.status(400).json({error:'Masukkan nama domain publik yang valid, contoh: github.com'});
  try {
    const addresses=await dns.lookup(input,{all:true,verbatim:true});
    if(!addresses.length || addresses.some(x=>!isPublicIp(x.address))) return res.status(400).json({error:'Target privat atau lokal tidak diizinkan.'});
    const start=performance.now();
    let response;
    try { response=await fetch(`https://${input}`,{method:'HEAD',redirect:'manual',signal:AbortSignal.timeout(8000),headers:{'user-agent':'PlayRoom-Network-Scanner/1.0'}}); }
    catch { response=await fetch(`https://${input}`,{method:'GET',redirect:'manual',signal:AbortSignal.timeout(8000),headers:{'user-agent':'PlayRoom-Network-Scanner/1.0'}}); }
    const elapsed=performance.now()-start;
    if(response.body) response.body.cancel().catch(()=>{});
    const status=response.status;
    let score=100;if(elapsed>400)score-=40;else if(elapsed>200)score-=25;else if(elapsed>100)score-=10;if(status>=500)score-=50;else if(status>=400)score-=30;else if(status<200)score-=50;score=Math.max(0,score);
    const quality=score>=90?'Excellent':score>=75?'Good':score>=50?'Fair':'Poor';
    const server=response.headers.get('server')||'Tidak diketahui';
    return res.status(200).json({host:input,ip:addresses[0].address,status,ms:elapsed,score,quality,server,hardware:hardware(server)});
  } catch(error) { return res.status(502).json({error:`Tidak dapat menghubungi target. ${error.name==='TimeoutError'?'Waktu koneksi habis.':'Periksa domain atau koneksi internet.'}`}); }
}
