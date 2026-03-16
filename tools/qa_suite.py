#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
QA/Backup/Load tools for t.txt / t2.txt requirements.

Сценарии:
- login/password + Selenium: запускаются через PHP-скрипты в tests/selenium/
- PSR-1/PSR-2: попытка запустить phpcs, иначе базовая эвристика
- Проверка БД на "пустоты" (NULL/пустые строки) по критичным полям
- Бэкапирование: zip проекта + (опционально) git commit
- Нагрузочное тестирование + график: async HTTP, сохраняет PNG
- Тест сети: ping + измерение download
"""

from __future__ import annotations

import argparse
import asyncio
import os
import re
import shutil
import subprocess
import sys
import time
import zipfile
from dataclasses import dataclass
from pathlib import Path


ROOT = Path(__file__).resolve().parents[1]


@dataclass
class DbCfg:
    host: str
    port: int
    name: str
    user: str
    password: str


def read_php_config(path: Path) -> DbCfg:
    # Читаем config/config.php как "php возвращает массив" — без выполнения PHP в питоне.
    # Поэтому используем переменные окружения как первичный источник.
    host = os.getenv("DB_HOST", "127.0.0.1")
    port = int(os.getenv("DB_PORT", "3306"))
    name = os.getenv("DB_NAME", "project_Simbirtsev")
    user = os.getenv("DB_USER", "***")
    password = os.getenv("DB_PASS", "***")
    return DbCfg(host=host, port=port, name=name, user=user, password=password)


def run(cmd: list[str], cwd: Path | None = None, check: bool = True) -> subprocess.CompletedProcess:
    return subprocess.run(cmd, cwd=str(cwd or ROOT), check=check, text=True, capture_output=True)


def psr_check() -> int:
    print("[psr] checking PSR-1/PSR-2 ...")
    phpcs = shutil.which("phpcs")
    if phpcs:
        p = run([phpcs, "--standard=PSR2", str(ROOT)], check=False)
        print(p.stdout)
        print(p.stderr, file=sys.stderr)
        return p.returncode

    # Fallback heuristic: detect tabs and trailing spaces in PHP files
    bad = 0
    for f in ROOT.rglob("*.php"):
        if "vendor" in f.parts or "storage" in f.parts:
            continue
        txt = f.read_text(encoding="utf-8", errors="ignore")
        if "\t" in txt:
            print(f"[psr] TAB found: {f}")
            bad += 1
        if re.search(r"[ \t]+\n", txt):
            print(f"[psr] trailing spaces: {f}")
            bad += 1
    return 0 if bad == 0 else 1


def complexity_report() -> None:
    print("[complexity] simple code metrics ...")
    total = {
        "files": 0,
        "chars": 0,
        "lines": 0,
        "spaces": 0,
        "newlines": 0,
        "ifs": 0,
        "fors": 0,
        "whiles": 0,
        "switches": 0,
        "ternary": 0,
    }
    rx = {
        "ifs": re.compile(r"\bif\s*\("),
        "fors": re.compile(r"\bfor(each)?\s*\("),
        "whiles": re.compile(r"\bwhile\s*\("),
        "switches": re.compile(r"\bswitch\s*\("),
        "ternary": re.compile(r"\?.*?:"),
    }
    for f in ROOT.rglob("*.php"):
        if "vendor" in f.parts or "storage" in f.parts:
            continue
        txt = f.read_text(encoding="utf-8", errors="ignore")
        total["files"] += 1
        total["chars"] += len(txt)
        total["lines"] += txt.count("\n") + 1
        total["spaces"] += txt.count(" ")
        total["newlines"] += txt.count("\n")
        for k, r in rx.items():
            total[k] += len(r.findall(txt))
    for k, v in total.items():
        print(f"  - {k}: {v}")


def db_null_check(cfg: DbCfg) -> int:
    print("[db] checking NULL/empty critical fields ...")
    try:
        import mysql.connector  # type: ignore
    except Exception as e:
        print("[db] mysql-connector-python not installed. Run: pip install -r tools/requirements.txt")
        return 2

    conn = mysql.connector.connect(
        host=cfg.host, port=cfg.port, user=cfg.user, password=cfg.password, database=cfg.name
    )
    cur = conn.cursor()

    checks = [
        ("users", "username", "username IS NULL OR username = ''"),
        ("users", "password", "password IS NULL OR password = ''"),
        ("posts", "title", "title IS NULL OR title = ''"),
        ("posts", "content", "content IS NULL OR content = ''"),
        ("categories", "slug", "slug IS NULL OR slug = ''"),
    ]
    bad = 0
    for table, col, where in checks:
        cur.execute(f"SELECT COUNT(*) FROM {table} WHERE {where}")
        n = int(cur.fetchone()[0])
        print(f"  - {table}.{col}: {n} bad rows")
        bad += n
    cur.close()
    conn.close()
    return 0 if bad == 0 else 1


def make_backup_zip(label: str) -> Path:
    backups = ROOT / "storage" / "backups"
    backups.mkdir(parents=True, exist_ok=True)
    ts = time.strftime("%Y%m%d_%H%M%S")
    safe = re.sub(r"[^a-zA-Z0-9._-]+", "_", label) or "backup"
    out = backups / f"{ts}_{safe}.zip"

    exclude_dirs = {
        str((ROOT / "storage" / "backups").resolve()),
        str((ROOT / "storage" / "logs").resolve()),
        str((ROOT / "vendor").resolve()),
    }

    with zipfile.ZipFile(out, "w", compression=zipfile.ZIP_DEFLATED) as z:
        for p in ROOT.rglob("*"):
            rp = p.resolve()
            if any(str(rp).startswith(ex) for ex in exclude_dirs):
                continue
            if p.is_dir():
                continue
            rel = p.relative_to(ROOT)
            z.write(p, arcname=str(rel))
    print(f"[backup] created: {out}")
    return out


def git_autosave(message: str) -> int:
    print("[git] autosave ...")
    if not shutil.which("git"):
        print("[git] git not found in PATH")
        return 2
    if not (ROOT / ".git").exists():
        run(["git", "init"], check=True)
    run(["git", "add", "-A"], check=True)
    p = run(["git", "commit", "-m", message], check=False)
    if p.returncode != 0:
        # nothing to commit is OK
        if "nothing to commit" in (p.stdout + p.stderr).lower():
            print("[git] nothing to commit")
            return 0
        print(p.stdout)
        print(p.stderr, file=sys.stderr)
        return p.returncode
    print("[git] committed")
    return 0


async def load_test(url: str, concurrency: int, total_requests: int, out_png: Path) -> None:
    import aiohttp  # type: ignore
    import matplotlib.pyplot as plt  # type: ignore

    sem = asyncio.Semaphore(concurrency)
    lat_ms: list[float] = []
    errors = 0

    async def one(session: aiohttp.ClientSession, i: int) -> None:
        nonlocal errors
        async with sem:
            t0 = time.perf_counter()
            try:
                async with session.get(url, timeout=aiohttp.ClientTimeout(total=15)) as r:
                    await r.read()
                    if r.status >= 400:
                        errors += 1
            except Exception:
                errors += 1
            lat_ms.append((time.perf_counter() - t0) * 1000.0)

    async with aiohttp.ClientSession() as session:
        await asyncio.gather(*[one(session, i) for i in range(total_requests)])

    lat_ms.sort()
    p50 = lat_ms[int(len(lat_ms) * 0.50)] if lat_ms else 0
    p95 = lat_ms[int(len(lat_ms) * 0.95) - 1] if lat_ms else 0
    print(f"[load] done: requests={len(lat_ms)} errors={errors} p50={p50:.1f}ms p95={p95:.1f}ms")

    plt.figure(figsize=(8, 4))
    plt.plot(lat_ms, linewidth=1)
    plt.title(f"Load test latency (ms) - {url}")
    plt.xlabel("request (sorted)")
    plt.ylabel("latency ms")
    plt.grid(True, alpha=0.25)
    plt.tight_layout()
    out_png.parent.mkdir(parents=True, exist_ok=True)
    plt.savefig(out_png)
    print(f"[load] graph saved: {out_png}")


def network_test(host: str) -> int:
    print("[net] ping + download speed ...")
    ping = shutil.which("ping")
    if not ping:
        print("[net] ping not found")
        return 2
    p = run([ping, host, "-n", "4"], check=False)
    print(p.stdout)

    # simple download test (reads bytes)
    try:
        import urllib.request
        t0 = time.perf_counter()
        with urllib.request.urlopen("https://speed.hetzner.de/10MB.bin", timeout=20) as r:
            data = r.read(2_000_000)  # 2MB sample
        dt = time.perf_counter() - t0
        mbps = (len(data) * 8) / dt / 1_000_000
        print(f"[net] download ~{mbps:.2f} Mbps (2MB sample)")
    except Exception as e:
        print(f"[net] download test failed: {e}")
        return 1
    return 0


def run_selenium_php() -> int:
    print("[selenium] running PHP selenium scripts ...")
    scripts = [
        ROOT / "tests" / "selenium" / "test_registration.php",
        ROOT / "tests" / "selenium" / "test_create_post_by_editor.php",
        ROOT / "tests" / "selenium" / "test_comment_and_reply.php",
    ]
    for s in scripts:
        if not s.exists():
            print(f"[selenium] missing: {s}")
            return 2
        p = run(["php", str(s)], check=False)
        print(p.stdout)
        print(p.stderr, file=sys.stderr)
        if p.returncode != 0:
            return p.returncode
    return 0


def main() -> int:
    ap = argparse.ArgumentParser()
    ap.add_argument("--validity", action="store_true", help="PSR + complexity check")
    ap.add_argument("--verification", action="store_true", help="DB null/empty check")
    ap.add_argument("--custom", action="store_true", help="Load test + graph")
    ap.add_argument("--selenium", action="store_true", help="Run selenium (PHP) tests")
    ap.add_argument("--backup", action="store_true", help="Create zip backup")
    ap.add_argument("--backup-label", default="manual")
    ap.add_argument("--git-autosave", action="store_true", help="Git init/add/commit")
    ap.add_argument("--git-message", default="autosave")
    ap.add_argument("--load-url", default="http://127.0.0.1:8000/")
    ap.add_argument("--load-concurrency", type=int, default=20)
    ap.add_argument("--load-requests", type=int, default=200)
    ap.add_argument("--load-out", default=str(ROOT / "storage" / "logs" / "load_graph.png"))
    ap.add_argument("--net", action="store_true", help="Network test")
    ap.add_argument("--net-host", default="8.8.8.8")
    args = ap.parse_args()

    cfg = read_php_config(ROOT / "config" / "config.php")
    code = 0

    if args.backup:
        make_backup_zip(args.backup_label)

    if args.git_autosave:
        code = max(code, git_autosave(args.git_message))

    if args.validity:
        code = max(code, psr_check())
        complexity_report()

    if args.verification:
        code = max(code, db_null_check(cfg))

    if args.selenium:
        code = max(code, run_selenium_php())

    if args.custom:
        out = Path(args.load_out)
        asyncio.run(load_test(args.load_url, args.load_concurrency, args.load_requests, out))

    if args.net:
        code = max(code, network_test(args.net_host))

    return code


if __name__ == "__main__":
    raise SystemExit(main())

