const https = require('https');
const http = require('http');

function follow(url, n) {
  if (n > 10) { console.log('too many redirects'); return; }
  const mod = url.startsWith('https') ? https : http;
  const opts = { headers: { 'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36' } };
  mod.get(url, opts, function(r) {
    if (r.statusCode >= 300 && r.headers.location) {
      const loc = r.headers.location;
      const next = loc.startsWith('http') ? loc : 'https://maps.google.com' + loc;
      console.log('redirect ->', next.substring(0, 120));
      follow(next, n + 1);
      return;
    }
    let b = '';
    r.on('data', function(d) { b += d; });
    r.on('end', function() {
      console.log('final status:', r.statusCode);
      const m1 = b.match(/@(-?\d+\.\d+),(-?\d+\.\d+)/);
      if (m1) console.log('COORDS @  lat:', m1[1], ' lon:', m1[2]);
      const m2 = b.match(/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/);
      if (m2) console.log('COORDS 3d lat:', m2[1], ' lon:', m2[2]);
      const m3 = b.match(/ll=(-?\d+\.\d+),(-?\d+\.\d+)/);
      if (m3) console.log('COORDS ll lat:', m3[1], ' lon:', m3[2]);
    });
  }).on('error', function(e) { console.log('error:', e.message); });
}

follow('https://maps.app.goo.gl/bqa6nLQvXFgfTNyS6', 0);
