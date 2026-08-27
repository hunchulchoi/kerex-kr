#!/usr/bin/env bash
set -euo pipefail

node <<'NODE'
const fs = require('fs');

const svg = fs.readFileSync('themes/kerex-ecotec/assets/images/equipment-placeholder.svg', 'utf8');
if (!/<desc\b[^>]*>[^<]*TEREX ECOTEC KOREA[^<]*<\/desc>/.test(svg)) {
  throw new Error('The placeholder SVG description must identify TEREX ECOTEC KOREA exactly.');
}

const template = fs.readFileSync('themes/kerex-ecotec/index.php', 'utf8');
const h1Count = (template.match(/<h1\b/gi) || []).length;
if (h1Count !== 1) {
  throw new Error(`The default template must contain one page-level h1; found ${h1Count}.`);
}
if (!/<h2>\s*<a[\s\S]*?<\?php the_title\(\); \?>\s*<\/a>\s*<\/h2>/.test(template)) {
  throw new Error('Loop article titles must be h2 headings.');
}
NODE
