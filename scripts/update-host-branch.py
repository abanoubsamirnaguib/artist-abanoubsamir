"""Publish public_html as the `host` branch.

That branch is the Hostinger document root. It does not contain vendor,
node_modules, or .env, so a pull on the server keeps the copies already there.
"""
import shutil
import subprocess
from pathlib import Path

root = Path(__file__).resolve().parents[1]
source = root / "public_html"
wt = Path.home() / "AppData" / "Local" / "Temp" / "artist-host-wt"
skip_dirs = {"vendor", "node_modules"}
skip_files = {".env", ".env.backup"}


def git(*args, cwd):
    subprocess.check_call(["git", *args], cwd=cwd)


def ignore(path, names):
    path = Path(path)
    skipped = []
    if path.name == "backend":
        skipped.extend(name for name in names if name in skip_dirs or name in skip_files)
    if path.name == "public" and (path.parent.name == "backend") and "storage" in names:
        skipped.append("storage")
    return skipped


def main():
    if not (source / "index.html").is_file():
        raise SystemExit("public_html/index.html is missing. Run npm run build:host first.")
    if wt.exists():
        subprocess.call(["git", "worktree", "remove", "--force", str(wt)], cwd=root)
        if wt.exists():
            shutil.rmtree(wt, ignore_errors=True)
    exists = subprocess.call(["git", "rev-parse", "--verify", "host"], cwd=root, stdout=subprocess.DEVNULL)
    if exists == 0:
        git("worktree", "add", "--force", str(wt), "host", cwd=root)
    else:
        git("worktree", "add", "--detach", str(wt), "HEAD", cwd=root)
        git("checkout", "--orphan", "host", cwd=wt)
    for child in wt.iterdir():
        if child.name == ".git":
            continue
        if child.is_dir():
            shutil.rmtree(child)
        else:
            child.unlink()
    shutil.copytree(source, wt, dirs_exist_ok=True, ignore=ignore)
    git("add", "-A", cwd=wt)
    status = subprocess.run(["git", "status", "--porcelain"], cwd=wt, text=True, capture_output=True, check=True)
    if status.stdout.strip():
        git("commit", "-m", "Publish the Hostinger document root.", cwd=wt)
    else:
        print("host branch already matches public_html")
    git("push", "-u", "origin", "host", cwd=wt)
    print("pushed host")


if __name__ == "__main__":
    main()
