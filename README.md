# Nailpixa: virtual nail try-on

<a href="https://nailpixa.com/gallery/"><img src="images/gallery/lavender-flowers.jpg" width="260" alt="Hand with lavender nails and a white flower accent nail, from the Nailpixa gallery"></a>

**[Try nail designs on your own hand at nailpixa.com](https://nailpixa.com/)**. It is free, works on your phone and needs no app or sign-up.

- **[Virtual nail try-on](https://nailpixa.com/):** upload a photo of your hand and the tool finds your nails. Choose from 32 designs, 5 shapes and 3 lengths, then save the picture for your nail tech. Your photo is edited in your browser and only uploaded if you choose to share it.
- **[Nail gallery](https://nailpixa.com/gallery/):** manicure and pedicure looks to copy, with a place to share your own.
- **[Nail ideas blog](https://nailpixa.com/blog/):** seasonal ideas and simple guides, such as [winter nail ideas](https://nailpixa.com/winter-nail-ideas/), [short nail ideas](https://nailpixa.com/short-nail-ideas/) and [French tip nail ideas](https://nailpixa.com/french-tip-nail-ideas/).

This repository holds the code behind the website. It runs on WordPress.

## What's in here

| Path | What it is |
|---|---|
| `tool/code-snippet.php` | Try-on tool, shortcode `[nailpixa_tryon]` |
| `tool/brand-snippet.php` | Site fonts, colours and footer |
| `tool/pages-snippet.php` | About, Contact and blog design, and the contact form (**made by `build_pages.py`**) |
| `tool/pages.css` | Styles used by `build_pages.py` |
| `tool/gallery-snippet.php` | Gallery, uploads and approval, shortcode `[nailpixa_gallery]` |
| `tool/nailpixa-tryon.html` | The tool without WordPress. `boards.py` reads its designs |
| `pages/` | Page content, including the text section under the gallery |
| `images/` | Blog covers, nail boards and gallery starter photos |
| `brand/` | Logo files, icons and brand guide |
| `home-elementor.json` | Home page layout for Elementor |
| `test-plugin/` | Local WordPress test site and gallery tests |

## Setup on your computer

You need [Git](https://git-scm.com), [Python 3.10+](https://python.org), [Node.js 20+](https://nodejs.org) and Chrome or Edge.

```powershell
git clone https://github.com/sahsankarim/nailpixa.git
cd nailpixa
pip install -r requirements.txt
copy config.example.json config.local.json
```

Open `config.local.json` and enter the inbox that should receive contact form messages. Git ignores this file, so the address never reaches GitHub. Then build the pages:

```powershell
python build_pages.py
```

This writes `local/pages-snippet.php`, the copy to use on the live site.

## Setup on WordPress

1. Install the **Astra** theme and these plugins: **Elementor**, **Code Snippets**, **Yoast SEO** and **LiteSpeed Cache**.
2. In **Settings → Permalinks**, choose **Post name**.
3. In **Snippets → Add New**, make four PHP snippets set to **Run everywhere**. Paste in each file, then save and activate:

   | Snippet | File |
   |---|---|
   | Nailpixa nail try-on tool | `tool/code-snippet.php` |
   | Nailpixa brand styles | `tool/brand-snippet.php` |
   | Nailpixa pages, blog design & contact form | `local/pages-snippet.php` (**not** the one in `tool/`) |
   | Nailpixa gallery | `tool/gallery-snippet.php` |

4. Make the pages:

   | Page | Slug | Content |
   |---|---|---|
   | Home | `home` | `home-elementor.json`, pasted into Elementor. For the tool alone, use `[nailpixa_tryon]` |
   | Gallery | `gallery` | `[nailpixa_gallery]`, then `pages/gallery-seo-section.html` in the code editor |
   | About | `about` | `pages/about-block.html` in the code editor |
   | Contact | `contact` | `pages/contact-block.html` in the code editor |
   | Privacy Policy | `privacy-policy` | `pages/privacy.html` |
   | Blog | `blog` | Leave empty |

   Keep these slugs: the designs depend on them. On Home, Gallery, About and Contact, turn off the page title in the Astra settings.
5. In **Settings → Reading**, set Home as the homepage and Blog as the posts page.
6. Upload the logo and site icon from `images/` in **Appearance → Customize**.
7. Send yourself a message from the Contact page. Check Spam if it does not arrive.

The image links in `home-elementor.json` and `pages/gallery-seo-section.html` point to nailpixa.com. Change them if you use another domain.

## Changing the live site

A push to GitHub does **not** update nailpixa.com.

1. Edit the file here. For About, Contact or blog design, edit `build_pages.py` or `tool/pages.css`, then run `python build_pages.py`.
2. Paste the whole file over the matching snippet in WordPress and save.
3. Go to **LiteSpeed Cache → Toolbox → Purge All**.
4. Check the page on a phone.
5. Save the change to GitHub:

```powershell
git add -A
git commit -m "Say what changed"
git push
```

If a snippet breaks the site, turn on [Code Snippets safe mode](https://codesnippets.pro/doc/safe-mode/), then paste the last working version from the GitHub history.

## Test before going live

```powershell
npm install
npm run wp
```

This starts a temporary WordPress at http://127.0.0.1:9410 with all four snippets. The first start takes a few minutes. It sends no email, and everything in it is deleted when you stop it with Ctrl+C.

While it runs, test gallery uploads, approval and removal from a second window:

```powershell
python test-plugin/test_gallery.py
```

Every line should start with `PASS`. The tests use up the hourly upload limit, so restart the test site before running them again.

## Blog pictures

`make_posts2.py` builds the blog posts and draws their pictures. The post text is not in this repository: read it on the [Nailpixa blog](https://nailpixa.com/blog/). With the text files in `posts/`, redraw one post like this:

```powershell
python make_posts2.py chrome-nails
```

If you change a design in the tool, make the same change in `tool/nailpixa-tryon.html`. If Chrome is not found, set `CHROME_PATH` to its program file.

## Keep private

Never commit passwords, API keys, the contact inbox or visitors' photos.

The gallery starter photos in `images/gallery/` were made with Google Gemini. Keep their "AI design" label on the site.

## Rights

© 2026 [Nailpixa](https://nailpixa.com/). All rights reserved.
