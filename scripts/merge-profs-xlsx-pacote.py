#!/usr/bin/env python3
"""Gera pacote ótimo de corpo docente: Profs.xlsx (coordenação) + CSV/fotos do pacote."""
from __future__ import annotations

import csv
import re
import shutil
import sys
import urllib.error
import urllib.request
from pathlib import Path

try:
    import openpyxl
except ImportError:
    import subprocess

    subprocess.check_call([sys.executable, "-m", "pip", "install", "openpyxl", "-q"])
    import openpyxl

ROOT = Path(__file__).resolve().parents[1]
XLSX = Path(r"c:\Users\yagoa\Downloads\Profs.xlsx")
PACOTE = ROOT / "docs" / "pacote-corpo-docente"
OUT = ROOT / "docs" / "pacote-corpo-docente-merge"
FOTOS_SRC = PACOTE / "fotos"
FOTOS_OUT = OUT / "fotos"

UA = "Mozilla/5.0 (compatible; PortalSI-Merge/1.0)"


def lattes_id_from_url(url: str) -> str:
    if not url:
        return ""
    m = re.search(r"(\d{15,16})", url)
    return m.group(1) if m else ""


def classic_lattes(url_or_id: str) -> str:
    lid = lattes_id_from_url(url_or_id) if "://" in (url_or_id or "") else (url_or_id or "").strip()
    if not lid:
        return ""
    return f"https://lattes.cnpq.br/{lid}"


def foto_api(lid: str) -> str:
    return f"https://busca-cv-lattes-api.cnpq.br/busca-textual-api/v1/foto-perfil/{lid}"


def slug_nome(nome: str) -> str:
    import unicodedata

    s = unicodedata.normalize("NFKD", nome)
    s = "".join(c for c in s if not unicodedata.combining(c))
    s = s.lower()
    s = re.sub(r"[^a-z0-9]+", "-", s).strip("-")
    return s


def load_pacote_csv() -> dict[str, dict]:
    path = PACOTE / "professores.csv"
    by_name: dict[str, dict] = {}
    with path.open(encoding="utf-8-sig", newline="") as f:
        for row in csv.DictReader(f):
            nome = (row.get("nome") or "").strip()
            if nome:
                by_name[nome.casefold()] = row
    return by_name


def load_xlsx() -> list[dict]:
    wb = openpyxl.load_workbook(XLSX, data_only=True)
    ws = wb[wb.sheetnames[0]]
    grupo = "coordenacao"
    out: list[dict] = []
    ordem_coord = 10
    ordem_colab = 200
    for r in range(1, ws.max_row + 1):
        c2 = ws.cell(r, 2).value
        c3 = ws.cell(r, 3).value
        c4 = ws.cell(r, 4).value
        c5 = ws.cell(r, 5).value
        c6 = ws.cell(r, 6).value
        if c2 is None:
            continue
        text = str(c2).strip()
        if text.startswith("Professor"):
            if "Colaborador" in text:
                grupo = "colaborador"
            else:
                grupo = "coordenacao"
            continue
        if not isinstance(ws.cell(r, 1).value, (int, float)) and not (
            isinstance(ws.cell(r, 1).value, str) and str(ws.cell(r, 1).value).isdigit()
        ):
            # skip headers / totals without numeric Nº
            if text in ("Nº",) or c3 in ("Doutor", "Mestre", "Espec.", "Total Professores"):
                continue
            if c3 and not c6 and not c5:
                continue
        nome = text
        if nome in ("Nº",) or nome.startswith("Professor"):
            continue
        # skip summary rows like "Doutor" alone in col 3
        if not c6 and not c5 and str(c3) in ("Doutor", "Mestre", "Espec.", "Total Professores"):
            continue
        if not c6:
            continue

        curr_id = lattes_id_from_url(str(c6))
        foto_id = lattes_id_from_url(str(c5) if c5 else "")
        # Corrigir mismatch óbvio (ex.: Diego com foto da Cíntia)
        if foto_id and curr_id and foto_id != curr_id:
            foto_id = curr_id
        elif not foto_id and curr_id:
            foto_id = curr_id

        if grupo == "coordenacao":
            ordem = ordem_coord
            ordem_coord += 10
        else:
            ordem = ordem_colab
            ordem_colab += 10

        out.append(
            {
                "nome": nome,
                "titulacao": (str(c3).strip() if c3 else ""),
                "regime": (str(c4).strip() if c4 else ""),
                "curriculo_id": curr_id,
                "foto_id": foto_id,
                "grupo": grupo,
                "ordem": str(ordem),
            }
        )
    return out


def find_local_foto(nome: str, pacote_row: dict | None) -> Path | None:
    if pacote_row:
        fa = (pacote_row.get("foto_arquivo") or "").strip()
        if fa:
            p = FOTOS_SRC / fa
            if p.is_file():
                return p
    slug = slug_nome(nome)
    for ext in (".jpg", ".jpeg", ".png", ".webp"):
        p = FOTOS_SRC / f"{slug}{ext}"
        if p.is_file():
            return p
    # fuzzy: startswith
    for p in FOTOS_SRC.glob("*"):
        if p.stem.casefold().startswith(slug[:12]):
            return p
    return None


def download_foto(lid: str, dest: Path) -> tuple[bool, str]:
    url = foto_api(lid)
    req = urllib.request.Request(url, headers={"User-Agent": UA})
    try:
        with urllib.request.urlopen(req, timeout=30) as resp:
            data = resp.read()
            ctype = (resp.headers.get("Content-Type") or "").lower()
        if len(data) < 500:
            return False, f"resposta pequena ({len(data)} bytes) {url}"
        if "json" in ctype or data[:1] in (b"{", b"["):
            return False, f"não é imagem ({ctype}) {url}"
        ext = ".jpg"
        if "png" in ctype:
            ext = ".png"
        elif "webp" in ctype:
            ext = ".webp"
        if dest.suffix.lower() not in (".jpg", ".jpeg", ".png", ".webp"):
            dest = dest.with_suffix(ext)
        dest.write_bytes(data)
        return True, f"OK {len(data)} bytes ← {url}"
    except urllib.error.HTTPError as e:
        return False, f"HTTP {e.code} {url}"
    except Exception as e:  # noqa: BLE001
        return False, f"{type(e).__name__}: {e} {url}"


def validate_curriculo(url: str) -> tuple[bool, str]:
    req = urllib.request.Request(url, method="HEAD", headers={"User-Agent": UA})
    try:
        with urllib.request.urlopen(req, timeout=20) as resp:
            return True, f"HTTP {resp.status}"
    except urllib.error.HTTPError as e:
        # alguns Lattes devolvem 405 em HEAD — tentar GET parcial
        if e.code in (403, 405, 404):
            try:
                req2 = urllib.request.Request(url, headers={"User-Agent": UA})
                with urllib.request.urlopen(req2, timeout=20) as resp:
                    return True, f"GET HTTP {resp.status}"
            except Exception as e2:  # noqa: BLE001
                return False, f"HTTP {e.code} / GET fail {e2}"
        return False, f"HTTP {e.code}"
    except Exception as e:  # noqa: BLE001
        return False, f"{type(e).__name__}: {e}"


def main() -> int:
    if not XLSX.is_file():
        print("ERRO: Profs.xlsx não encontrado:", XLSX)
        return 1

    if OUT.exists():
        shutil.rmtree(OUT)
    FOTOS_OUT.mkdir(parents=True)

    pacote = load_pacote_csv()
    xrows = load_xlsx()
    report: list[str] = []
    merged: list[dict] = []
    issues: list[str] = []

    report.append(f"XLSX professores: {len(xrows)}")
    report.append(f"Pacote CSV: {len(pacote)}")
    report.append("")

    for xr in xrows:
        nome = xr["nome"]
        key = nome.casefold()
        old = pacote.get(key)
        if not old:
            # tentar match parcial
            for k, v in pacote.items():
                if k.startswith(key[:20]) or key.startswith(k[:20]):
                    old = v
                    report.append(f"MATCH fuzzy: {nome} ← {v.get('nome')}")
                    break
        if not old:
            issues.append(f"AVISO: {nome} não estava no pacote antigo — sem biografia herdada")
            old = {}

        curr = classic_lattes(xr["curriculo_id"])
        lid = xr["curriculo_id"]
        foto_id_xlsx = xr["foto_id"]
        if foto_id_xlsx != lid:
            # já corrigido em load_xlsx; só regista se xlsx bruto divergia
            pass

        local = find_local_foto(nome, old)
        foto_arquivo = ""
        foto_url = ""
        foto_note = ""

        if local:
            dest_name = local.name
            shutil.copy2(local, FOTOS_OUT / dest_name)
            foto_arquivo = dest_name
            foto_note = f"foto local (pacote): {dest_name}"
        elif lid:
            dest_name = f"{slug_nome(nome)}.jpg"
            dest = FOTOS_OUT / dest_name
            ok, msg = download_foto(lid, dest)
            if ok:
                # se download mudou extensão
                if not dest.exists():
                    matches = list(FOTOS_OUT.glob(slug_nome(nome) + ".*"))
                    if matches:
                        dest = matches[0]
                        dest_name = dest.name
                foto_arquivo = dest_name
                foto_note = f"foto baixada Lattes ID {lid}: {msg}"
            else:
                foto_url = foto_api(lid)
                foto_note = f"FALHA download — fallback foto_url: {msg}"
                issues.append(f"FOTO: {nome} — {msg}")
        else:
            foto_note = "sem foto"
            issues.append(f"FOTO: {nome} — sem ID Lattes")

        ok_c, msg_c = validate_curriculo(curr) if curr else (False, "vazio")
        if not ok_c:
            issues.append(f"CURRICULO: {nome} — {msg_c} — {curr}")

        # titulacao: xlsx ganha; se vazio, pacote
        titulacao = xr["titulacao"] or (old.get("formacao") or old.get("titulacao") or "")
        # no modelo antigo titulacao estava vazia e formacao tinha Doutor
        if not xr["titulacao"] and old.get("formacao"):
            titulacao = old.get("formacao") or ""
        if xr["titulacao"]:
            titulacao = xr["titulacao"]

        formacao = (old.get("formacao") or "").strip()
        # se formacao era só "Doutor" e agora temos titulacao, manter biografia; formacao pode ficar igual ou vazia
        if formacao in ("Doutor", "Doutora", "Mestre", "Espec.") and titulacao:
            # manter como está no pacote (resumo curto) — ok
            pass

        row = {
            "nome": nome,
            "titulacao": titulacao,
            "regime": xr["regime"] or (old.get("regime") or ""),
            "curriculo": curr,
            "grupo": xr["grupo"] or (old.get("grupo") or "coordenacao"),
            "email": (old.get("email") or "").strip(),
            "formacao": formacao,
            "areas": (old.get("areas") or "").strip(),
            "linhas_pesquisa": (old.get("linhas_pesquisa") or "").strip(),
            "biografia": (old.get("biografia") or "").strip(),
            "resumo": (old.get("resumo") or "").strip() or titulacao,
            "foto_arquivo": foto_arquivo,
            "foto_url": foto_url,
            "ordem": xr["ordem"] or (old.get("ordem") or ""),
            "status": (old.get("status") or "publish").strip() or "publish",
        }
        merged.append(row)
        report.append(
            f"OK {nome} | grupo={row['grupo']} | lattes={lid} | {foto_note} | curr={msg_c}"
        )

    # CSV
    fields = [
        "nome",
        "titulacao",
        "regime",
        "curriculo",
        "grupo",
        "email",
        "formacao",
        "areas",
        "linhas_pesquisa",
        "biografia",
        "resumo",
        "foto_arquivo",
        "foto_url",
        "ordem",
        "status",
    ]
    csv_path = OUT / "professores.csv"
    with csv_path.open("w", encoding="utf-8-sig", newline="") as f:
        w = csv.DictWriter(f, fieldnames=fields, quoting=csv.QUOTE_MINIMAL)
        w.writeheader()
        w.writerows(merged)

    # LEIA-ME + validação
    val = OUT / "VALIDACAO.md"
    lines = [
        "# Validação — pacote merge corpo docente",
        "",
        f"Fonte XLSX: `{XLSX}`",
        f"Fonte pacote: `{PACOTE}`",
        f"Saída: `{OUT}`",
        "",
        "## Resumo",
        f"- Professores no CSV: **{len(merged)}**",
        f"- Fotos em `fotos/`: **{len(list(FOTOS_OUT.glob('*')))}**",
        f"- Issues: **{len(issues)}**",
        "",
        "## Issues",
    ]
    if issues:
        lines.extend(f"- {i}" for i in issues)
    else:
        lines.append("- Nenhum issue bloqueante.")
    lines.extend(["", "## Log", ""])
    lines.extend(f"- {r}" for r in report)
    lines.extend(
        [
            "",
            "## Como importar",
            "1. ZIP: pasta `professores.csv` + `fotos/`.",
            "2. wp-admin → Professores → Importar planilha.",
            "3. Conferir Diego (foto própria) e 2–3 perfis com biografia.",
            "",
        ]
    )
    val.write_text("\n".join(lines), encoding="utf-8")

    (OUT / "LEIA-ME.txt").write_text(
        "Pacote gerado por scripts/merge-profs-xlsx-pacote.py\n"
        "Currículos: Lattes clássico a partir dos IDs da planilha da coordenação.\n"
        "Fotos: preferência ficheiro local do pacote; senão download API CNPq (ID do currículo).\n"
        "Biografias/e-mail: herdados do pacote anterior.\n"
        "Ver VALIDACAO.md\n",
        encoding="utf-8",
    )

    print(f"CSV: {csv_path}")
    print(f"Fotos: {FOTOS_OUT} ({len(list(FOTOS_OUT.glob('*')))})")
    print(f"Validacao: {val}")
    print("--- ISSUES ---")
    for i in issues:
        print(i)
    print("--- FIM ---")
    # exit 0 even with warnings (foto download) — user decides
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
