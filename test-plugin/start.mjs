// Starts a throwaway WordPress on http://127.0.0.1:9410 with the four snippets loaded.
import { existsSync, readFileSync, writeFileSync } from 'node:fs';
import { spawn } from 'node:child_process';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

const here = path.dirname(fileURLToPath(import.meta.url));
for (const name of ['brand', 'pages', 'code', 'gallery']) {
  const code = readFileSync(path.join(here, '..', 'tool', `${name}-snippet.php`), 'utf8');
  writeFileSync(path.join(here, `${name}-snippet.php`), '<?php\n' + code);
}
const cli = path.join(here, '..', 'node_modules', '@wp-playground', 'cli', 'wp-playground.js');
if (!existsSync(cli)) { console.error('Run "npm install" first.'); process.exit(1); }
spawn(process.execPath, [cli, 'server', '--port=9410', '--mount-dir', here, '/wordpress/wp-content/plugins/np-test',
  `--blueprint=${path.join(here, 'blueprint.json')}`], { stdio: 'inherit' }).on('exit', (code) => process.exit(code ?? 0));
