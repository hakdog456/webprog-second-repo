#!/usr/bin/env python3
"""Deploy the Jurassic Bark site to the live host over FTPS.

Credentials come from the environment only (GitHub Actions secrets
FTP_SERVER / FTP_USERNAME / FTP_PASSWORD). Nothing is ever printed.

Layout this script assumes (alwaysdata production):

    FTP root /
    |-- www/        <- docroot: exactly the contents of public/
    |-- includes/   <- outside the docroot (public pages do ../includes/...)
    `-- config/     <- outside the docroot; config/config.php is NOT in the
                       repo (git-ignored), so it is never overwritten

    public/**    ->  www/**
    includes/**  ->  includes/**

Everything else in the repository (.github, config, database, docs, *.md,
.htaccess at the repo root, scratch/) is not part of the deployed site.

Modes (DEPLOY_MODE):
    compare  - list ONLY_LIVE / ONLY_LOCAL / DIFFER / SAME, upload nothing
    diff     - compare, then download every DIFFER file and print a real
               content diff against this branch (uploads nothing)
    upload   - create missing directories and upload ONLY_LOCAL + DIFFER
               (live files that are already identical are skipped)
"""

from __future__ import annotations

import difflib
import ftplib
import hashlib
import os
import re
import sys
import tempfile

FTP_SERVER = os.environ.get("FTP_SERVER", "")
FTP_USERNAME = os.environ.get("FTP_USERNAME", "")
FTP_PASSWORD = os.environ.get("FTP_PASSWORD", "")
MODE = os.environ.get("DEPLOY_MODE", "compare").strip().lower()

REPO_ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

# (local directory inside the repo, remote directory relative to the FTP root)
MAPPINGS = [
    ("public", "www"),
    ("includes", "includes"),
]

# Never shipped to the host even if they appear inside a mapped directory.
SKIP_NAMES = {".git", ".gitignore", "scratch", "zz_payment_harness.html"}

# Directories that must exist on the server before their files are uploaded.
REQUIRED_REMOTE_DIRS = ["www", "includes"]

# Every live file this run downloads is stashed here, so a publish can always
# be reversed even for files that were edited directly on the server.
BACKUP_DIR = os.environ.get("LIVE_BACKUP_DIR") or os.path.join(
    os.environ.get("RUNNER_TEMP", tempfile.gettempdir()), "live-files-audit")


def scrub(text: str) -> str:
    """Never let a credential reach the workflow log."""
    for secret in (FTP_PASSWORD, FTP_USERNAME):
        if secret:
            text = text.replace(secret, "***")
    return text


def save_backup(path: str, data: bytes) -> None:
    """Stash a copy of a live file so a publish can always be reversed."""
    dest = os.path.join(BACKUP_DIR, path)
    os.makedirs(os.path.dirname(dest), exist_ok=True)
    with open(dest, "wb") as fh:
        fh.write(data)


def backup_live(ftp, path: str) -> None:
    """Download the current live copy of path before it gets overwritten."""
    try:
        chunks: list[bytes] = []
        ftp.retrbinary(f"RETR {path}", chunks.append)
    except ftplib.all_errors as exc:
        print(f"WARNING no backup of live {path}: {scrub(str(exc)).strip()}")
        return
    save_backup(path, b"".join(chunks))


def connect():
    host = FTP_SERVER.strip()
    for scheme in ("ftp://", "ftps://", "https://", "http://"):
        if host.lower().startswith(scheme):
            host = host[len(scheme):]
    host = host.rstrip("/")
    port = 21
    if ":" in host.rsplit("/", 1)[-1]:
        host, _, raw_port = host.rpartition(":")
        port = int(raw_port)

    ftp = ftplib.FTP_TLS()
    ftp.connect(host, port, timeout=30)
    ftp.login(FTP_USERNAME, FTP_PASSWORD)
    ftp.prot_p()  # explicit TLS on the data channel too
    return ftp, host


def pick_root(ftp):
    """Confirm the account home (the folder that holds www/ and includes/)."""
    candidates = [ftp.pwd()]
    account = FTP_USERNAME.split("_")[0]
    if account:
        candidates.append(f"/home/{account}")
    candidates.append("/")
    for cand in candidates:
        try:
            ftp.cwd(cand)
        except ftplib.all_errors:
            continue
        names = listed_names(ftp, ".")
        if "www" in names:
            return cand, names
    ftp.cwd(candidates[0])
    return ftp.pwd(), listed_names(ftp, ".")


def walk_remote(ftp, base, prefix=""):
    """Return {path relative to base: size} for everything under base."""
    out = {}
    full = base if not prefix else f"{base}/{prefix}"
    try:
        entries = list(ftp.mlsd(full))
    except ftplib.error_perm:
        # Older servers: nlst gives files only, so directories are inferred.
        try:
            for name in ftp.nlst(full):
                rel = name[len(full) + 1:] if name.startswith(full + "/") else name
                out[rel] = int(ftp.size(name) or -1)
        except ftplib.all_errors:
            pass
        return out
    for name, facts in entries:
        if name in (".", ".."):
            continue
        rel = f"{prefix}/{name}" if prefix else name
        if facts.get("type") == "dir":
            out.update(walk_remote(ftp, base, rel))
        elif facts.get("type") == "file":
            out[rel] = int(facts.get("size", -1))
    return out


def listed_names(ftp, path):
    try:
        return {name for name, _ in ftp.mlsd(path)}
    except ftplib.error_perm:
        try:
            names = set()
            for entry in ftp.nlst(path):
                names.add(entry.rstrip("/").rpartition("/")[2])
            return names
        except ftplib.all_errors:
            return set()


def walk_local(rel_dir):
    """Return {path relative to rel_dir: (abspath, size)}."""
    base = os.path.join(REPO_ROOT, rel_dir)
    out = {}
    for root, dirs, files in os.walk(base):
        dirs[:] = [d for d in dirs if d not in SKIP_NAMES]
        for name in files:
            if name in SKIP_NAMES:
                continue
            abspath = os.path.join(root, name)
            rel = os.path.relpath(abspath, base).replace(os.sep, "/")
            out[rel] = (abspath, os.path.getsize(abspath))
    return out


def main():
    if not (FTP_SERVER and FTP_USERNAME and FTP_PASSWORD):
        print("Missing FTP_SERVER / FTP_USERNAME / FTP_PASSWORD.")
        return 2
    if MODE not in ("compare", "diff", "upload"):
        print(f"Unknown DEPLOY_MODE {MODE!r} (expected compare, diff or upload).")
        return 2

    ftp, host = connect()
    print(f"Connected to {host} over FTPS (mode: {MODE})")
    root, top_names = pick_root(ftp)
    print(f"FTP root: {root}")
    print(f"Top level: {', '.join(sorted(top_names))}")

    missing_dirs = [d for d in REQUIRED_REMOTE_DIRS if d not in top_names]
    if missing_dirs:
        print(f"ABORT - expected directories not found at the FTP root: {missing_dirs}")
        print("This layout check exists precisely so nothing is uploaded to the wrong place.")
        ftp.quit()
        return 3

    total_local = total_same = 0
    only_local, only_live, differ = [], [], []
    local_by_path = {}

    for rel_dir, remote_dir in MAPPINGS:
        local = walk_local(rel_dir)
        remote = walk_remote(ftp, remote_dir)
        total_local += len(local)

        for rel, (abspath, size) in sorted(local.items()):
            rpath = f"{remote_dir}/{rel}"
            local_by_path[rpath] = abspath
            if rel not in remote:
                only_local.append((rpath, size))
            elif remote[rel] != size:
                differ.append((rpath, remote[rel], size))
            else:
                total_same += 1

        for rel, size in sorted(remote.items()):
            if rel not in local:
                only_live.append((f"{remote_dir}/{rel}", size))

        print(f"\n{rel_dir}/ -> {remote_dir}/ : {len(local)} local file(s), "
              f"{len(remote)} live file(s)")

    print(f"\nSAME (byte-size match): {total_same}")
    print(f"ONLY_LOCAL (new, {len(only_local)}):")
    for path, size in only_local:
        print(f"  + {path} ({size} B)")
    print(f"DIFFER ({len(differ)}):")
    for path, live_size, local_size in differ:
        print(f"  ~ {path} live {live_size} B -> local {local_size} B")
    print(f"ONLY_LIVE ({len(only_live)}) - present on the host, not in the repo "
          f"(left untouched):")
    for path, size in only_live[:40]:
        print(f"  ? {path} ({size} B)")
    if len(only_live) > 40:
        print(f"  ... {len(only_live) - 40} more")

    if MODE == "diff":
        for path, live_size, local_size in differ:
            chunks = []
            try:
                ftp.retrbinary(f"RETR {path}", chunks.append)
            except ftplib.all_errors as exc:
                print(f"\n=== {path}: could not read live file "
                      f"({scrub(str(exc)).strip()})")
                continue
            live_bytes = b"".join(chunks)
            save_backup(path, live_bytes)
            with open(local_by_path[path], "rb") as fh:
                local_bytes = fh.read()
            live_norm = live_bytes.replace(b"\r\n", b"\n")
            local_norm = local_bytes.replace(b"\r\n", b"\n")
            if live_norm == local_norm:
                print(f"\n=== {path}: SAME content, differs only in line endings")
                continue
            live_text = live_norm.decode("utf-8", "replace").splitlines()
            local_text = local_norm.decode("utf-8", "replace").splitlines()
            ud = list(difflib.unified_diff(local_text, live_text,
                                           fromfile="branch", tofile="live",
                                           lineterm="", n=1))
            changed = [ln for ln in ud if ln[:1] in "+-"
                       and ln[:3] not in ("+++", "---")]
            bust = lambda lines: [re.sub(r"\?v=\d+", "?v=X", ln) for ln in lines]
            label = ("differs only in ?v= cache-bust numbers"
                     if bust(local_text) == bust(live_text)
                     else "REAL CONTENT DIFFERENCE")
            print(f"\n=== {path}: live {live_size} B vs branch {local_size} B, "
                  f"{len(changed)} differing line(s) -> {label}")
            for ln in ud[:60]:
                print("   " + ln[:220])
            if len(ud) > 60:
                print(f"   ... {len(ud) - 60} more diff lines")
        print(f"\nDiff only - nothing was uploaded. Live copies are in {BACKUP_DIR}")
        ftp.quit()
        return 0

    if MODE == "compare":
        print("\nCompare only - nothing was uploaded.")
        ftp.quit()
        return 0

    uploaded = failed = 0
    for rel_dir, remote_dir in MAPPINGS:
        local = walk_local(rel_dir)
        remote = walk_remote(ftp, remote_dir)
        for rel, (abspath, size) in sorted(local.items()):
            if rel in remote and remote[rel] == size:
                continue
            if rel in remote:
                # The host copy differs: keep it before replacing it.
                backup_live(ftp, f"{remote_dir}/{rel}")
            parts = rel.split("/")[:-1]
            cur = remote_dir
            for part in parts:
                cur = f"{cur}/{part}"
                try:
                    ftp.mkd(cur)
                except ftplib.error_perm:
                    pass  # already exists
            try:
                with open(abspath, "rb") as fh:
                    ftp.storbinary(f"STOR {remote_dir}/{rel}", fh)
                new_size = ftp.size(f"{remote_dir}/{rel}")
                if new_size is not None and new_size != size:
                    print(f"SIZE MISMATCH after upload: {remote_dir}/{rel} "
                          f"({new_size} != {size})")
                    failed += 1
                else:
                    uploaded += 1
            except ftplib.all_errors as exc:
                print(f"FAILED {remote_dir}/{rel}: {scrub(str(exc)).strip()}")
                failed += 1

    print(f"\nUploaded {uploaded} file(s), {failed} failure(s); "
          f"{total_same} already identical.")
    print(f"Pre-upload copies of the live files are in {BACKUP_DIR}")
    ftp.quit()
    return 1 if failed else 0


if __name__ == "__main__":
    try:
        sys.exit(main())
    except ftplib.all_errors as exc:
        print("FTP error: " + scrub(str(exc)).strip())
        sys.exit(1)
