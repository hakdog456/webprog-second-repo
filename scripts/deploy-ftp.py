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
    upload   - create missing directories and upload ONLY_LOCAL + DIFFER
               (live files that are already identical are skipped)
"""

from __future__ import annotations

import ftplib
import hashlib
import os
import sys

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


def scrub(text: str) -> str:
    """Never let a credential reach the workflow log."""
    for secret in (FTP_PASSWORD, FTP_USERNAME):
        if secret:
            text = text.replace(secret, "***")
    return text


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


def walk_remote(ftp, remote_dir, prefix=""):
    """Return {relative_path: size} for everything under remote_dir."""
    out = {}
    full = remote_dir if not prefix else f"{prefix}/{remote_dir}"
    try:
        entries = list(ftp.mlsd(full))
    except ftplib.error_perm:
        # Older servers: nlst gives files only, so directories are inferred.
        try:
            for name in ftp.nlst(full):
                rel = name[len(prefix) + 1:] if prefix else name
                if "/" in rel:
                    out[rel] = int(ftp.size(name) or -1)
        except ftplib.all_errors:
            pass
        return out
    for name, facts in entries:
        if name in (".", ".."):
            continue
        rel = f"{prefix}/{name}" if prefix else name
        if facts.get("type") == "dir":
            out.update(walk_remote(ftp, remote_dir, rel))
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
    if MODE not in ("compare", "upload"):
        print(f"Unknown DEPLOY_MODE {MODE!r} (expected compare or upload).")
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

    for rel_dir, remote_dir in MAPPINGS:
        local = walk_local(rel_dir)
        remote = walk_remote(ftp, remote_dir)
        total_local += len(local)

        for rel, (_, size) in sorted(local.items()):
            rpath = f"{remote_dir}/{rel}"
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
    ftp.quit()
    return 1 if failed else 0


if __name__ == "__main__":
    try:
        sys.exit(main())
    except ftplib.all_errors as exc:
        print("FTP error: " + scrub(str(exc)).strip())
        sys.exit(1)
