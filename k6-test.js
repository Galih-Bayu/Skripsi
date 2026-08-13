import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  // Simulasi 50 Pegawai mengakses bersamaan
  vus: 50,
  duration: '1m',
  thresholds: {
    http_req_duration: ['p(95)<60000'], // Mengakomodasi antrean single-thread php artisan serve
    http_req_failed: ['rate<0.01'],    // Error rate maksimal 1%
  },
};

// Kita kembalikan ke php artisan serve (port 8000) karena XAMPP Apache terbukti tidak stabil dan memutus koneksi (EOF)
const BASE_URL = 'http://127.0.0.1:8000/api';

export default function () {
  // Stagger start: Jangan biarkan 50 VU login di milidetik yang sama persis
  // Biarkan mereka masuk satu per satu secara acak dalam rentang 15 detik pertama
  sleep(Math.random() * 15);

  // 1. Pegawai melakukan Login
  const loginPayload = JSON.stringify({
    email: 'pegawai@gmail.com',
    password: 'password123',
  });

  const loginParams = {
    headers: { 'Content-Type': 'application/json' },
  };

  const loginRes = http.post(`${BASE_URL}/auth/login`, loginPayload, loginParams);
  
  check(loginRes, {
    'login is status 200': (r) => r.status === 200,
    'login has token': (r) => r.status === 200 && r.body && r.json('authorisation.token') !== undefined,
  });

  // Jika gagal login (server EOF atau timeout), batalkan sisa request untuk putaran ini
  if (loginRes.status !== 200 || !loginRes.body) {
    return;
  }

  let token;
  try {
    token = loginRes.json('authorisation.token');
  } catch (e) {
    return;
  }

  // Pegawai manusia biasanya butuh waktu 5-10 detik untuk membaca halaman dasbor sebelum mengklik AI
  sleep(Math.random() * 5 + 5);

  // 2. Pegawai memanggil AI Summarizer (Misal Document ID = 1)
  // Ganti documentId dengan UUID dokumen asli dari database Anda saat running
  const summaryPayload = JSON.stringify({
    documentId: '57a7bdd8-4b6d-4faa-91cc-2c6f72ebefe1', 
  });

  const summaryParams = {
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`,
    },
  };

  const summaryRes = http.post(`${BASE_URL}/ai/document-summary`, summaryPayload, summaryParams);

  check(summaryRes, {
    'AI Summarizer status is 200': (r) => r.status === 200,
    'AI response has overview': (r) => r.json('overview') !== undefined,
  });

  // Waktu pegawai membaca hasil AI (Dibuat lama agar MySQL XAMPP lokal tidak pingsan)
  sleep(40);
}
