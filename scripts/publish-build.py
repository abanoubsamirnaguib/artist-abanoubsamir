import shutil
from pathlib import Path

root = Path(__file__).resolve().parents[1]
dist = root / "frontend" / "dist"
out = root / "public_html"
public = root / "frontend" / "public"
keep = {"backend"}

if not (dist / "index.html").is_file():
    raise SystemExit("frontend/dist/index.html is missing. Run the Vue build first.")

for child in out.iterdir():
    if child.name in keep:
        continue
    if child.is_dir():
        shutil.rmtree(child)
    else:
        child.unlink()

shutil.copytree(dist, out, dirs_exist_ok=True)
shutil.copyfile(out / "index.html", out / "404.html")

for name in (".htaccess", "christmass.css", "christmass.js", "note.png", "snow3.gif"):
    src = public / name
    if src.is_file():
        shutil.copyfile(src, out / name)

policy = root / "frontend" / "policy"
if policy.is_dir():
    shutil.copytree(policy, out / "policy", dirs_exist_ok=True)

print("Published Vue build into public_html. backend/ was left in place.")
