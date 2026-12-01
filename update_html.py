from pathlib import Path
import re

for path in Path('.').glob('*.html'):
    text = path.read_text(encoding='utf-8')
    new = re.sub(
        r'<script src="https://cdn\.tailwindcss\.com"></script>\s*<style>[\s\S]*?</style>',
        '<link rel="stylesheet" href="dist/styles.css">',
        text,
        count=1,
    )
    if '<script src="https://cdn.tailwindcss.com"></script>' in new:
        new = new.replace(
            '<script src="https://cdn.tailwindcss.com"></script>',
            '<link rel="stylesheet" href="dist/styles.css">',
        )
    path.write_text(new, encoding='utf-8')
    print(f'Updated {path}')
