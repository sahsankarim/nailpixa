"""Takes a screenshot of a local HTML file with headless Chrome or Edge."""
import sys, subprocess, os, tempfile, shutil

CHROME = [os.environ.get("CHROME_PATH", ""),
    r"C:\Program Files\Google\Chrome\Application\chrome.exe", r"C:\Program Files (x86)\Google\Chrome\Application\chrome.exe",
    r"C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe",
    "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome", "google-chrome", "chromium", "chromium-browser"]

def find_chrome():
    for c in CHROME:
        if c and (os.path.isfile(c) or shutil.which(c)):
            return c if os.path.isfile(c) else shutil.which(c)
    sys.exit("Chrome was not found. Set CHROME_PATH to your browser's program file.")

def shot(html, out, w, h):
    tmp = tempfile.mkdtemp()
    subprocess.run([find_chrome(), "--headless=new", "--disable-gpu", "--hide-scrollbars", "--no-first-run",
        "--virtual-time-budget=10000", f"--window-size={w},{h}", f"--screenshot={os.path.abspath(out)}",
        f"--user-data-dir={tmp}/p", "file:///" + os.path.abspath(html).replace(os.sep, "/")], timeout=90,
        stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
    shutil.rmtree(tmp, ignore_errors=True)
if __name__ == "__main__":
    shot(sys.argv[1], sys.argv[2], int(sys.argv[3]), int(sys.argv[4]))
