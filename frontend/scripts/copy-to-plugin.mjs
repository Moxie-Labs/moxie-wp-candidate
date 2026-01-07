import fs from 'node:fs'
import path from 'node:path'
import { fileURLToPath } from 'node:url'

const __dirname = path.dirname(fileURLToPath(import.meta.url))
const root = path.resolve(__dirname, '..')
const dist = path.join(root, 'dist')
const pluginAssets = path.resolve(root, '../wp-content/plugins/moxie-case-studies/assets')

if (!fs.existsSync(dist)) {
  console.error('dist/ not found. Run npm run build first.')
  process.exit(1)
}

fs.mkdirSync(pluginAssets, { recursive: true })

for (const entry of ['manifest.json', 'assets']) {
  const src = path.join(dist, entry)
  if (!fs.existsSync(src)) continue
  const dest = path.join(pluginAssets, entry)
  fs.rmSync(dest, { recursive: true, force: true })
  fs.cpSync(src, dest, { recursive: true })
}

console.log('Copied build output to plugin assets/')
