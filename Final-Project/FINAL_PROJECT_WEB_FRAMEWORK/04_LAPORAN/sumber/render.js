// node render.js input.html output.pdf  — render dengan Paged.js lalu cetak PDF A4
const puppeteer = require('/home/claude/shot/node_modules/puppeteer-core');
(async () => {
  const [inp, out] = process.argv.slice(2);
  const b = await puppeteer.launch({ executablePath: '/usr/bin/google-chrome', headless: 'new', args: ['--no-sandbox', '--allow-file-access-from-files'] });
  const p = await b.newPage();
  p.on('console', m => { if (/error/i.test(m.type())) console.log('console:', m.text()); });
  await p.goto('file://' + inp, { waitUntil: 'networkidle0', timeout: 120000 });
  await p.waitForFunction('window.__pagedDone === true', { timeout: 180000 });
  const pages = await p.evaluate(() => document.querySelectorAll('.pagedjs_page').length);
  await p.pdf({ path: out, preferCSSPageSize: true, printBackground: true });
  console.log('pages', pages);
  await b.close();
})().catch(e => { console.error(e); process.exit(1); });
