const fs = require('fs');
const code = fs.readFileSync('C:/Users/ghali/.gemini/antigravity/scratch/jr-portal-kantor-cabang/prototype/tools/figma_add_screens.js', 'utf-8');
try {
  new Function('figma', 'return (async () => {' + code + '})()');
  console.log('VALID SYNTAX!');
} catch (e) {
  console.error('ERROR:', e);
}
