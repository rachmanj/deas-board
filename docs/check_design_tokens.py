#!/usr/bin/env python3
"""Periksa kesetaraan token DESIGN.md dengan @theme di resources/css/app.css.

Dipakai sebagai penjaga: kalau token di CSS berubah tanpa DESIGN.md ikut berubah
(atau sebaliknya), skrip ini gagal dengan daftar perbedaan.

Jalan: python3 docs/check_design_tokens.py
"""

from __future__ import annotations

import re
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
MD = ROOT / "DESIGN.md"
CSS = ROOT / "resources/css/app.css"

# Hanya seksi ini yang wajib kembar dengan @theme (--color-* dan --radius-*).
SECTIONS = {"color", "radius"}


def norm(value: str) -> str:
    return (value or "").replace(" ", "").replace('"', "").replace("'", "").strip().lower()


def css_tokens(text: str) -> dict[str, str]:
    found = re.findall(r"^\s*--(?:color|radius)-([a-z-]+):\s*([^;]+);", text, re.M)
    return {name: value.strip() for name, value in found}


def md_tokens(text: str) -> dict[str, str]:
    """Baca blok `tokens:` di front matter, kembalikan (seksi, kunci) -> nilai."""
    front = text.split("---")[1]
    tokens: dict[str, str] = {}
    in_tokens = False
    section = None
    for line in front.splitlines():
        if re.match(r"^tokens:\s*$", line):
            in_tokens = True
            continue
        if not in_tokens:
            continue
        if re.match(r"^\S", line):          # kunci top-level lain -> selesai
            break
        m_sec = re.match(r"^  ([a-z-]+):\s*$", line)
        if m_sec:
            section = m_sec.group(1)
            continue
        m_kv = re.match(r"^    ([a-z0-9-]+):\s*(.+?)\s*$", line)
        if m_kv and section in SECTIONS:
            value = m_kv.group(2).strip().strip('"').strip("'")
            tokens[m_kv.group(1)] = value
    return tokens


def main() -> int:
    css = css_tokens(CSS.read_text())
    md = md_tokens(MD.read_text())
    problems: list[str] = []

    for name, value in css.items():
        if name not in md:
            problems.append(f"{name}: ada di @theme ({value}) tetapi tidak ada di DESIGN.md")
        elif norm(md[name]) != norm(value):
            problems.append(f"{name}: @theme={value} vs DESIGN.md={md[name]}")

    for name in md:
        if name not in css:
            problems.append(f"{name}: ada di DESIGN.md ({md[name]}) tetapi tidak ada di @theme")

    if problems:
        print("TOKEN TIDAK SAMA:")
        for p in problems:
            print(f"  - {p}")
        return 1

    print(f"token cocok: {len(css)} token ({', '.join(sorted(css))})")
    return 0


if __name__ == "__main__":
    sys.exit(main())
