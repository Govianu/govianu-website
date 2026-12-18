# Govianu website theme

WordPress theme for govianu.com: home page with project slider, project list with filters
(ongoing / completed / upcoming / commercial / plots), one page per project (gallery, details,
map, enquiry form), call / WhatsApp / enquire buttons on every page.

## Where things are

| What | File |
|---|---|
| Project details (name, status, price, amenities, map) | `inc/projects.json` |
| Project photos | `assets/img/projects/<project>/1.jpg, 2.jpg …` (+ `t1.jpg` small copies) |
| Phone, WhatsApp, email, address, social links | top of `functions.php` |
| Colours and layout | `assets/css/main.css` |
| Home page | `front-page.php` |
| Project list / project page | `templates/projects.php`, `templates/project.php` |

Enquiries are emailed to info@govianu.com and also saved in wp-admin → **Website enquiries**.

## Install on the server (first time)

```bash
cd <wordpress folder>/wp-content/themes
git clone https://github.com/Govianu/govianu-website.git govianu
chown -R <site user>:<site user> govianu
```

Then wp-admin → Appearance → Themes → Govianu → **Live Preview** → **Activate**,
and Settings → Permalinks → **Save** once.

## Update after changes

```bash
cd <wordpress folder>/wp-content/themes/govianu && git pull
```

To go back to the old design: Appearance → Themes → activate the previous theme.
