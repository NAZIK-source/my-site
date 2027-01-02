"""Рендер кадров сцены: python3 cap.py <имя_сценария> <кадров> [секунды для тестовых скриншотов...]
Сцена описана в cfg_<имя>.js, движок — scene.html. Кадры: /tmp/botpro_frames/<имя>/."""
import sys, os
from pathlib import Path
from playwright.sync_api import sync_playwright
HERE = Path(__file__).resolve().parent
v, N = sys.argv[1], int(sys.argv[2]); times = [float(x) for x in sys.argv[3:]]
d = Path('/tmp/botpro_frames') / v; d.mkdir(parents=True, exist_ok=True)
with sync_playwright() as p:
    b = p.chromium.launch(); pg = b.new_page(viewport={'width': 1280, 'height': 720})
    pg.goto(f'file://{HERE}/scene.html?v={v}'); pg.evaluate('document.fonts.ready'); pg.evaluate('window.ready'); pg.wait_for_timeout(800)
    if times:
        for t in times:
            pg.evaluate(f'render({t})'); pg.screenshot(path=str(d / f's{t}.png'))
    else:
        for i in range(N):
            pg.evaluate(f'render({i/30})'); pg.screenshot(path=str(d / f'{i:04d}.jpg'), type='jpeg', quality=92)
    b.close()
