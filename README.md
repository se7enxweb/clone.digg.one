# diggClone

**diggClone is the complete social news website behind [digg.one](https://digg.one), packaged as one installable
product.** Members submit links and stories, digg the ones they like, discuss them in comments and follow the
categories and members they care about. The community decides what rises to the top, not an editor.

This repository is the whole solution, ready to install and ship to production: the Exponential 6.0.15 kernel, the
same shared design and extensions digg.one runs, the site settings, a Composer project that pulls in every package
the site uses, and a clean starter database for PostgreSQL, MariaDB/MySQL and SQLite with digg.one's category tree,
generic about pages and made-up demo stories. Install it, import the database, point a host name at it and you run
your own digg-style community. A fresh install looks like digg.one's design, with its own diggClone name, wordmark
and accent: rename it in one settings file and it is yours.

| | |
|---|---|
| **Product** | diggClone, the engine of [digg.one](https://digg.one) |
| **Live demo** | [demo.digg.one](https://demo.digg.one): this repository as installed, on PHP 8.5 and PostgreSQL, rebuilt every night |
| **Platform** | [Exponential](https://exponential.earth) 6.0.15 (PHP content management system and application platform) |
| **Shared design** | [sevenx_diggclone](https://github.com/se7enxweb/sevenx_diggclone) ([Packagist](https://packagist.org/packages/se7enxweb/sevenx_diggclone); design "digg", lists, spy, categories, members, REST API) and [sevenx_digg](https://github.com/se7enxweb/sevenx_digg) ([Packagist](https://packagist.org/packages/se7enxweb/sevenx_digg); votes, moderation), from Composer |
| **Recommended stack** | PHP 8.5 and PostgreSQL; MariaDB/MySQL supported; SQLite for a quick local try |
| **Install** | `composer create-project se7enxweb/clone.digg.one` |
| **License** | GNU General Public License, version 2 or any later version |

> **This repository is the distribution, not a website.** The project is named after clone.digg.one, but the page
> [clone.digg.one](https://clone.digg.one) is a section of digg.one's own installation that presents the project;
> it is maintained separately. Everything you need to run your own site is in this repository.

The Exponential kernel's own README is kept with the distribution as [README.default.md](README.default.md).

---

## Table of contents

1. [What diggClone is](#what-diggclone-is)
2. [Features](#features)
3. [How it works for members](#how-it-works-for-members)
4. [The journey of a story](#the-journey-of-a-story)
5. [Architecture](#architecture)
6. [Requirements](#requirements)
7. [Installation](#installation)
8. [First steps after installing](#first-steps-after-installing)
9. [Configuration reference](#configuration-reference)
10. [The REST API and bots](#the-rest-api-and-bots)
11. [Moderation](#moderation)
12. [Going to production](#going-to-production)
13. [Upgrading with xne](#upgrading-with-xne)
14. [Rebranding and customizing the theme](#rebranding-and-customizing-the-theme)
15. [Troubleshooting](#troubleshooting)
16. [FAQ](#faq)
17. [Open source, license and credits](#open-source-license-and-credits)
18. [Links](#links)

---

## What diggClone is

diggClone is a community news site. It is built around a few simple objects:

- **Members** sign up, submit stories, digg stories and write comments.
- **Stories** are links, text posts, images or videos, each filed in one **category**.
- **Diggs** are votes. A member diggs a story once; an undigg takes the digg back.
- **Comments** sit below every story.
- **Feeds** and **Spy** are windows onto all of it: Atom feeds per site, category and member, an OPML list of the
  categories, and a live page of the newest diggs.

The site is the same software that runs [digg.one](https://digg.one). The `/about` pages of digg.one are the
reference copy of how the site presents itself to its members; this README summarizes them for the people who
install and operate a copy:

| Live page | What it covers |
|---|---|
| [digg.one/about](https://digg.one/about) | What the site is, how to join, submit, digg and follow |
| [digg.one/about/introductions](https://digg.one/about/introductions) | A longer tour: categories, lists, accounts, profiles, feeds, developers |
| [digg.one/about/algorithm](https://digg.one/about/algorithm) | How stories move from upcoming to popular, and how lists are ordered |
| [digg.one/about/rest](https://digg.one/about/rest) | Build your own bot: API keys, endpoints, examples |
| [digg.one/about/moderation](https://digg.one/about/moderation) | The moderation policy: flags, rules and outcomes |
| [digg.one/about/open-source](https://digg.one/about/open-source) | The software stack and its repositories |
| [digg.one/about/terms](https://digg.one/about/terms) | Terms of service (an example to adapt for your own site) |
| [digg.one/about/privacy-policy](https://digg.one/about/privacy-policy) | Privacy policy (an example to adapt for your own site) |

The starter database ships digg.one's about pages as they are, under the diggClone name: `/about`,
`/about/introductions`, `/about/algorithm` with its diagrams, `/about/rest` (the bot guide), `/about/moderation`,
`/about/open-source`, `/about/credits` and `/about/license`, and digg.one's `/tools` pages (sitemap, search, e-mail
alerts, top users, top stories, users). The terms of service and the privacy policy (`/about/terms`,
`/about/privacy-policy`) are **placeholders** that say so on the page: replace them with your own, reviewed for your
jurisdiction and the services you embed, before you open the site to the public; review the moderation policy too.

---

## Features

Everything below is part of the shipped code and settings.

### Stories and voting

- **Submit**: members file a story in a category through the "submit story" menu: a link with a description, a text
  story, an image, a YouTube video or an Instagram post.
- **Digg and undigg**: every story shows its digg count and a "digg it" or "undigg" control. With JavaScript the vote
  is sent in the background (ezjscore) and the count changes in place; without JavaScript the vote form is posted and
  the page reloads, so voting never depends on JavaScript. Signed-in votes carry the form token.
- **One digg per member per story**: repeating a digg changes nothing; an undigg removes it.
- **Comments** below every story, with collapsible threads on the story page.
- **Star ratings** (ezstarrating) on the content that has them.

### Lists

- **Upcoming** (`/all/upcoming`, which leads to `/all/(dir)/1`): the newest stories first. This is where voting
  starts.
- **Popular** (the front page and `/stories`): stories the community liked while they were new, most dugg first.
- **All** (`/all`): every story, sorted by diggs.
- **Top stories** (`/tools/top-stories`) and **top users** (`/tools/top-users`).
- **Categories** (`/c`): category cards with filter and activity figures, and a page per category (`/c/<category>`).
- **Spy** (`/spy/overview`): the newest diggs as they happen, updating itself.

### Categories and following

- **Categories**: the starter database ships the category tree digg.one uses (news, world news, technology, science,
  programming, security, software, Linux and Unix, Exponential, images, videos and many more), each with its icon
  and story counts on the category cards.
- **Follow** categories and members; your own followed list is under the account menu.
- **OPML**: the category list as OPML at `/diggcat/opml`, ready to import into a feed reader (for signed-in
  members; give the Anonymous role access to the `diggcat` module to open it to visitors).

### Members and community

- **Sign up** at `/user/register`, sign in at `/user/login` with a password or a passkey, with optional two-step
  sign-in (both are features of the Exponential kernel).
- **Profiles** list each member's submitted and dugg stories.
- **Members directory** at `/users/members`.
- **Top users** (`/tools/topusers`): members ranked by the stories they submitted and the comments they wrote.
- **Private messages** (ezpm) between members.

### Feeds

- **Atom feeds**, as on digg.one: the site feed `/rss/feed/digg`, `/rss/feed/all`, one feed per category
  (`/rss/feed/<category>`) and per member, all defined under RSS in the administration. Their links use the address
  the visitor came by, so they need no setting per installation.
- **Sitemap**: `sitemap.xml` at the site root, generated by bcgooglesitemaps.

### Developers and bots

- **REST API** at `/api/digg/v1` for members' own programs: list categories, read the newest stories, submit a
  story, digg and undigg. Each member creates scoped API keys (`read`, `publish`, `vote`) on the account page. See
  [The REST API and bots](#the-rest-api-and-bots).

### Moderation

- **"Moderate this story"** on every story page: signed-in members flag a story as spam, off topic, poor quality or
  inappropriate. Administrators see the reports and decide; actions go through the kernel's own content operations.
  See [Moderation](#moderation).

### Design

- **The same design as digg.one**: design "digg" of sevenx_diggclone, with its header, mega menu of categories,
  sidebar, story cards, footer, widgets and pager; the site's name, wordmark and accent color come from
  `settings/override/diggbrand.ini.append.php` (see [Rebranding](#rebranding-and-customizing-the-theme)).
- **Light and dark mode**, on by default: a switch in the header, remembered in the browser; without a stored choice
  the site follows the system setting. Dark mode covers every page.
- **Responsive** layout with a mobile menu.
- **Layout sets**: every page also exists as a print version (`/layout/set/print/...`), as OPML (`/layout/set/opml/...`)
  and as an outline (`/layout/set/outline/...`), linked from the footer.
- **Search** with the kernel's built-in search engine.

### Platform features you get with Exponential 6.0.15

- The administration interface on its own host (`edit.<your host>`), with roles and policies, versioning,
  trash, URL aliases, workflows and the setup tools.
- **Request shield** (exp_request_shield): a web application firewall that decides every request before the kernel.
- **Exponential Velocity**: the built-in application server, as an alternative to Apache, nginx or LiteSpeed.
- Cronjobs, an audit trail, image aliases, caching layers, mail preferences for members, and the full
  [Exponential documentation](https://doc.exponential.earth) in `doc/`.

---

## How it works for members

1. **Read without an account.** Every list, story, comment, category, feed and the spy page is public.
2. **Join** at `/user/register` to submit, digg, comment, follow and use the API.
3. **Pick a category, then submit** a story from the "submit story" menu. A duplicate of a story that is already
   there should be dugg rather than submitted again.
4. **Digg what you like.** Your digg counts once; undigg takes it back.
5. **Discuss** in the comments below the story.
6. **Follow** categories and members, subscribe to their Atom feeds, or watch the spy page.
7. **Report rule-breaking** with "Moderate this story" on the story page.

The member-facing rules of good conduct (digg what you like, digg originals, choose the right category, be kind,
report rule-breaking) are on [digg.one/about/algorithm](https://digg.one/about/algorithm).

---

## The journey of a story

The [algorithm page](https://digg.one/about/algorithm) describes it for members; in short:

1. A member **submits** a story to a category.
2. It appears at once in the **upcoming** list, newest first. Voting starts there.
3. **Diggs accumulate.** When enough members like a story while it is still new, it joins the **popular** list: the
   front page and `/stories`.
4. Over time **newer popular stories push older ones off** the popular list.
5. The story **stays** in its category, in `/all` and on the submitter's profile for good.

How the lists are ordered:

| List | Order |
|---|---|
| Upcoming | by time, newest first |
| All, popular, `/stories`, top stories, category pages | by diggs, most first |
| Top users | by stories submitted and comments written |
| Spy | by time, newest digg first |

---

## Architecture

```
diggClone (this repository, Composer type "project")
|
+-- Exponential 6.0.15 kernel            kernel/, lib/, bin/, design/{standard,base,admin*}, settings/*.ini, doc/
|
+-- diggClone site files                 settings/override/, settings/siteaccess/, settings/request-shield/, var/site/storage/
|                                         dba/diggclone.{postgresql,mysql}.sql, dba/diggclone.sqlite, config.php, .htaccess
|
+-- extensions (installed by Composer into extension/)
    +-- sevenx_diggclone                 design "digg": page layout, lists, category cards, spy, follow, members,
    |                                     top users, OPML, dark mode, the REST API provider (sevenxDiggRestProvider)
    +-- sevenx_digg                      the vote datatype (ezdiggboxoption) and DiggVoteService, the AJAX vote,
    |                                     story moderation (diggmoderation), the contextual module
    +-- sevenx_themes_simple             the base theme the digg design builds on
    +-- exp_request_shield               web application firewall
    +-- recaptcha, ezpm, ezstarrating, ezprestapiprovider, bcgooglesitemaps, bcwebsitestatistics,
        xrowmetadata, ezwebin, ezoe, ezjscore, ... (see composer.json)
```

### Siteaccesses

| Siteaccess | Purpose | Default host (`HostMatchMapItems[]`) | Design |
|---|---|---|---|
| `clone` | the public site | `clone.digg.one` (change it to yours) | `digg`, then `digg_account`, `ezwebin`, `standard`, `base`: digg.one's public design list |
| `edit` | the administration | `edit.clone.digg.one` (change it to yours) | `sevenx_site_admin`, then `admin3`, `admin2`, `admin` |
| `digg`, `sevenx_site_admin` | the settings the two above build on (kept for compatibility) | not matched | |
| `base`, `mysite`, `plain` | kernel defaults | not matched | |

Siteaccesses are matched by host name (`[SiteAccessSettings] MatchOrder=host`). The public site uses the path prefix
`digg` (`PathPrefix=digg`), so the content tree under the `digg` folder is served from the root of the host. Its
settings files (`settings/siteaccess/clone/`) are those of digg.one's public siteaccess: the design and its
stylesheet and script lists, the overrides of the views, the menu (contact left out of the header, about last) and
the view cache rules; only the brand, the host names and the mail addresses are the distribution's own.

### Designs

- `design/digg` and `design/digg_account` (sevenx_diggclone, installed by Composer): the page layout, header,
  navigation, lists, cards, spy, members, account pages and dark mode, exactly as digg.one uses them.
- `design/simple` (sevenx_themes_simple): the styles the digg design builds on.
- `ezwebin`, `standard`, `base`: the kernel's and ezwebin's fallbacks.
- Your own design for changes: see [Rebranding and customizing the theme](#rebranding-and-customizing-the-theme).

### Data

- The database holds the content (categories, stories, comments, users), votes (`digginfocollection`,
  `ezinfocollection`), the search index and the URL aliases.
- `var/site/storage` holds uploaded images (category icons, the logo, story pictures).
- `settings/override` and `settings/siteaccess` hold the configuration.

---

## Requirements

| | |
|---|---|
| **PHP** | **8.5 recommended**; 8.0 to 8.5 supported (the kernel also runs on 7.4). Extensions: `dom`, `libxml`, `mbstring`, `pcre`, `json`, `iconv`, `reflection`, `session`, `spl`, `simplexml`, `gd` or ImageMagick, `curl`, `openssl`, `intl`, and the one of your database: `pgsql`, `mysqli` or `sqlite3` |
| **Composer** | 2.x |
| **Database** | **PostgreSQL recommended** (13 or later; the dump is tested on PostgreSQL 19), MariaDB 10.5 or later or MySQL 8, or SQLite 3 for a quick local try. Each has its own starter dump in `dba/`. Exponential also supports Oracle, MongoDB and Microsoft SQL Server ([database support](doc/eng-us/help/database-support.md)) |
| **Web server** | Apache 2.4 with `mod_rewrite` (a `.htaccess` is included) or Exponential Velocity (built in); nginx and LiteSpeed are described below |
| **Mail** | a local `sendmail` or an SMTP server, for registration, password and moderation mail |
| **Cron** | cron or systemd timers, for the kernel's cronjobs |
| **Disk** | about 1.5 GB for the code with all packages, plus room for uploads and caches |

## Installation

The commands below install diggClone on a Linux server with MariaDB and Apache. Replace `example.com` with your own
host name, `/var/www/diggclone` with your directory and `www-data` with the user your web server runs PHP as.

### 1. Get the code

With Composer (recommended): this downloads the project and installs every package it requires.

```bash
composer create-project se7enxweb/clone.digg.one /var/www/diggclone
cd /var/www/diggclone
```

Or with Git, to follow the repository and keep your changes on a branch:

```bash
git clone https://github.com/se7enxweb/clone.digg.one.git /var/www/diggclone
cd /var/www/diggclone
git switch -c my-site
composer install
```

Composer installs the extensions into `extension/` and runs the kernel's autoload generator. To work on the
extensions themselves with their Git history, ask for sources before installing:

```bash
composer config --global 'preferred-install.se7enxweb/*' source
```

### 2. Create the database

The starter database exists for three engines; each dump was made on and for its engine from the same clean source,
and installs into an empty database.

| Engine | Dump | Notes |
|---|---|---|
| PostgreSQL (recommended) | `dba/diggclone.postgresql.sql` | plain SQL for `psql`, no owner or grant statements |
| MariaDB / MySQL | `dba/diggclone.mysql.sql` | `mysqldump` format, utf8mb4 |
| SQLite 3 | `dba/diggclone.sqlite` (and `dba/diggclone.sqlite.sql`, its text dump) | a ready database file |

**PostgreSQL:**

```bash
sudo -u postgres psql <<'SQL'
CREATE ROLE diggclone LOGIN PASSWORD 'choose-a-long-password';
CREATE DATABASE diggclone OWNER diggclone ENCODING 'UTF8' TEMPLATE template0;
\c diggclone
CREATE EXTENSION IF NOT EXISTS pgcrypto;
SQL
```

Exponential uses the `pgcrypto` extension (part of PostgreSQL's contrib package). The dump creates it too; on
PostgreSQL 13 and later a database owner may do that, on older servers create it as above.

**MariaDB / MySQL:**

```bash
mysql -u root -p <<'SQL'
CREATE DATABASE diggclone CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
CREATE USER 'diggclone'@'localhost' IDENTIFIED BY 'choose-a-long-password';
GRANT ALL PRIVILEGES ON diggclone.* TO 'diggclone'@'localhost';
FLUSH PRIVILEGES;
SQL
```

**SQLite:** nothing to create; the file is copied in the next step.

### 3. Import the starter database

```bash
# PostgreSQL
psql -h localhost -U diggclone -d diggclone -v ON_ERROR_STOP=1 -f dba/diggclone.postgresql.sql

# MariaDB / MySQL
mysql -u diggclone -p diggclone < dba/diggclone.mysql.sql

# SQLite
mkdir -p var/storage/sqlite3 && cp dba/diggclone.sqlite var/storage/sqlite3/diggclone.sqlite
```

Every dump already holds the tables of the follow and moderation features of the digg extensions.

The starter database is Exponential 6.0.15's schema with: digg.one's full category tree, the stories, all, top
stories and top users lists, the tools, about and contact pages, the RSS feeds and the short addresses (URL wildcards),
45 made-up demo stories with 84 comments and 211 diggs by 8 fictional members, the classes, roles and sections the site uses, a search index, and these accounts:

| Login | Password | Notes |
|---|---|---|
| `admin` | `publish` | the administrator. **This is the well-known demo password: change it right after installing.** |
| `anonymous` | none | the visitor account |
| fictional members | none | demo members with `@example.invalid` addresses and no usable password |

The dumps carry no personal data, no sessions, no API keys, no secrets and no keys of any kind: a new installation
creates its own.

### 4. Configure the database connection

```bash
cp settings/override/site.ini-dist settings/override/site.ini
```

`settings/override/site.ini-dist` holds one block per engine; keep the one of your database (PostgreSQL is active in
the file) and fill in your values:

```ini
# PostgreSQL
[DatabaseSettings]
DatabaseImplementation=ezpostgresql
Server=localhost
Port=5432
User=diggclone
Password=choose-a-long-password
Database=diggclone
Charset=utf8
Socket=disabled
```

```ini
# MariaDB / MySQL
[DatabaseSettings]
DatabaseImplementation=ezmysqli
Server=localhost
Port=3306
User=diggclone
Password=choose-a-long-password
Database=diggclone
Charset=utf8mb4
Socket=disabled
```

```ini
# SQLite (a name without a slash is a file in var/storage/sqlite3/)
[DatabaseSettings]
DatabaseImplementation=sqlite3
Database=diggclone.sqlite
```

`settings/override/site.ini` is listed in `.gitignore`, so the password never reaches a commit.

### 5. Set your host names

In `settings/override/site.ini.append.php`:

```ini
[SiteAccessSettings]
MatchOrder=host
HostMatchMapItems[]
HostMatchMapItems[]=example.com;clone
HostMatchMapItems[]=edit.example.com;edit
```

In `settings/siteaccess/clone/site.ini.append.php` set `[SiteSettings] SiteURL=example.com`, your `SiteName`,
`SiteDescription` and `MetaDataArray[...]`, and `AdditionalLoginFormActionURL=https://edit.example.com/user/login`.
In `settings/siteaccess/edit/site.ini.append.php` set `SiteURL=edit.example.com`.

Tell the request shield which host is the administration. In `settings/request-shield/exponential-admin-host.rules`
change the host of the `site` block:

```
site edit.example.com {
```

The shield keeps system URLs (`/content/view/full/2`, `/setup/...`) closed on the public host and opens them on the
administration host named there; until it names yours, the administration answers 404 for those pages.

Set the site's mail addresses (they ship as `info@example.invalid`): `[MailSettings] AdminEmail` and `EmailSender`
in `settings/override/site.ini.append.php` and in the `clone` and `edit` siteaccesses, `[UserSettings]
RegistrationEmail` and `[InformationCollectionSettings] EmailReceiver`.

### 6. Set the form-token secret

Every form is protected by a token signed with `[HTMLForms] Secret`. Give your site its own:

```bash
openssl rand -hex 32
```

and put the value in `settings/override/site.ini.append.php`:

```ini
[HTMLForms]
Secret=<the value>
```

### 7. Configure the web server

Apache and Exponential Velocity are both first-class ways to serve diggClone; pick one. nginx and LiteSpeed follow.

#### Apache

Point both host names at the installation directory. The included `.htaccess` holds the rewrite rules (with
`/all` leading to the upcoming list); the virtual host needs `AllowOverride All`:

```apache
<VirtualHost *:443>
    ServerName example.com
    ServerAlias edit.example.com
    DocumentRoot /var/www/diggclone
    <Directory /var/www/diggclone>
        Options FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    SSLEngine on
    SSLCertificateFile    /etc/ssl/certs/example.com.pem
    SSLCertificateKeyFile /etc/ssl/private/example.com.key
</VirtualHost>
```

Run PHP through PHP-FPM ([php-fpm.md](doc/eng-us/examples/web-servers/php-fpm.md)); the kernel's guides are
[apache-virtual-host.md](doc/eng-us/examples/web-servers/apache-virtual-host.md) and
[apache-htaccess.md](doc/eng-us/examples/web-servers/apache-htaccess.md).

#### Exponential Velocity

Velocity is Exponential's own application server: it keeps the application loaded between requests and serves HTTP
and HTTPS itself, with a response cache. Start it for a first look:

```bash
php bin/php/console exp:velocity start --engine=php
```

For production, run it as a service and give it your host names and certificates as
[velocity.md](doc/eng-us/examples/web-servers/velocity.md) describes (an example unit file is
[exponential-velocity.service](doc/eng-us/examples/web-servers/exponential-velocity.service), the engines are in
[velocity-engines.md](doc/eng-us/bc/6.0/velocity-engines.md)). Velocity does not read `.htaccess`, and needs not:
the short addresses are URL wildcards inside Exponential (see [Short addresses](#short-addresses)).

#### nginx

nginx serves the static files and passes the rest to PHP-FPM. The kernel's complete example is
[nginx.conf](doc/eng-us/examples/web-servers/nginx.conf), explained in
[nginx.md](doc/eng-us/examples/web-servers/nginx.md). No diggClone-specific rules are needed.

#### LiteSpeed and OpenLiteSpeed

LiteSpeed reads the included `.htaccess`. OpenLiteSpeed needs the rules in its virtual host:
[litespeed.md](doc/eng-us/examples/web-servers/litespeed.md) and
[openlitespeed-vhost.conf](doc/eng-us/examples/web-servers/openlitespeed-vhost.conf). With the LiteSpeed page
cache, enable the purge settings of the digg extensions ([Caching](#caching)) and see
[litespeed-page-cache.conf](doc/eng-us/examples/web-servers/litespeed-page-cache.conf).

#### Short addresses

diggClone's short addresses are **URL wildcards** in the starter database, so they work on every web server and on
Velocity without any server rule, and an administrator can change them in the administration under
**Setup > URL wildcards**:

| Address | Leads to (301) |
|---|---|
| `/all/upcoming` | `/all/(dir)/1`, the upcoming list |
| `/all/upcomming` | `/all/(dir)/1` (the old spelling) |
| `/news` | `/c/news` |

They need `[URLTranslator] WildcardTranslation=enabled` in `site.ini`, the kernel's default. `/all` itself is the
"all" list's own address: a wildcard applies only where no address of content matches, so `/all` shows that list
on Velocity and nginx, and the included `.htaccess` sends it to `/all/(dir)/0` (by diggs) on Apache and LiteSpeed, as on
digg.one.

#### Others

Caddy, FrankenPHP and IIS: [caddy.md](doc/eng-us/examples/web-servers/caddy.md),
[frankenphp.md](doc/eng-us/examples/web-servers/frankenphp.md), [iis.md](doc/eng-us/examples/web-servers/iis.md).

### 8. File permissions

The web server's PHP user writes to `var/` (caches, logs, uploads, the request shield's state) and, on first use, to
`settings/override/` (the audit keys and the mail-preferences secret the kernel generates for itself):

```bash
chown -R www-data:www-data var settings/override
find var settings/override -type d -exec chmod 2775 {} +
find var settings/override -type f -exec chmod 0664 {} +
```

### 9. Autoloads and caches

```bash
php bin/php/ezpgenerateautoloads.php -e
php bin/php/ezcache.php --clear-all
```

Check the installation:

```bash
php bin/php/console exp:upgrade:status
```

It should report nothing pending and nothing failed.

### 10. Cronjobs

The kernel's cronjobs index content, publish and unpublish on schedule, send notifications and clean up. The
example crontab is `exponential.cron`:

```bash
# as the web server's PHP user (crontab -u www-data -e)
35 6 * * *        cd /var/www/diggclone && php runcronjobs.php -q 2>&1
20 5 * * 1        cd /var/www/diggclone && php runcronjobs.php -q infrequent 2>&1
0,15,30,45 * * * * cd /var/www/diggclone && php runcronjobs.php -q frequent 2>&1
```

Or with systemd timers, one service and one timer per part:

```ini
# /etc/systemd/system/diggclone-cron@.service
[Unit]
Description=diggClone cronjobs (%i)

[Service]
Type=oneshot
User=www-data
WorkingDirectory=/var/www/diggclone
ExecStart=/usr/bin/php runcronjobs.php -q %i
```

```ini
# /etc/systemd/system/diggclone-cron@frequent.timer
[Unit]
Description=diggClone frequent cronjobs

[Timer]
OnCalendar=*:0/15
Persistent=true

[Install]
WantedBy=timers.target
```

```bash
systemctl daemon-reload
systemctl enable --now diggclone-cron@frequent.timer
```

Add `diggclone-cron@infrequent.timer` the same way (`OnCalendar=Mon *-*-* 05:20`). The main set runs without a
part name, so it gets a unit of its own:

```ini
# /etc/systemd/system/diggclone-cron-main.service
[Unit]
Description=diggClone main cronjobs

[Service]
Type=oneshot
User=www-data
WorkingDirectory=/var/www/diggclone
ExecStart=/usr/bin/php runcronjobs.php -q
```

```ini
# /etc/systemd/system/diggclone-cron-main.timer
[Unit]
Description=diggClone main cronjobs, daily

[Timer]
OnCalendar=*-*-* 06:35
Persistent=true

[Install]
WantedBy=timers.target
```

```bash
systemctl daemon-reload
systemctl enable --now diggclone-cron@infrequent.timer diggclone-cron-main.timer
```

The administration shows what runs under Setup > Cronjobs, and `php runcronjobs.php --list` lists the parts.

### 11. Open the site

- The site: `https://example.com/`
- The administration: `https://edit.example.com/` (sign in as `admin`)

---

## First steps after installing

1. **Change the administrator password**, in the administration (top right, your account, change password) or on the
   command line:

   ```bash
   php bin/php/console exp:resetuserpassword -u admin -g -l 24
   ```

   `-g` generates a password of the given length and prints it once. See
   [Change the administrator password](doc/eng-us/help/change-the-admin-password.md).

2. **Create your own administrator account** and keep `admin` for emergencies.

3. **Set up mail.** With a local `sendmail`, `Transport=sendmail` (the default) is enough. For SMTP, in
   `settings/override/site.ini.append.php`:

   ```ini
   [MailSettings]
   Transport=SMTP
   TransportServer=smtp.example.com
   TransportPort=587
   TransportConnectionType=tls
   TransportUser=diggclone@example.com
   TransportPassword=<the password>
   AdminEmail=webmaster@example.com
   EmailSender=webmaster@example.com
   ```

4. **Turn on reCAPTCHA with your own keys.** It ships off: the starter database lets visitors pass the captcha
   (the Anonymous role has the policy `recaptcha/bypass_captcha`), because no keys are set. Get a key pair at
   [google.com/recaptcha](https://www.google.com/recaptcha), put it in `settings/override/recaptcha.ini.append.php`:

   ```ini
   [Keys]
   PublicKey=<your site key>
   PrivateKey=<your secret key>
   ```

   then remove `recaptcha/bypass_captcha` from the Anonymous role (administration, Roles and policies) and clear
   the caches. Until then, registration and comments are protected by the request shield and the form tokens only.

5. **Review the request shield.** It is installed in enforce mode and switched on in `config.php`; its rules are
   in `settings/request-shield/` (`request-shield.rules` includes `exponential.rules` for the public site and
   `exponential-admin-host.rules` for the administration host). Its dashboard is in the administration under Setup > Request shield, with Pause, Enforce, Monitor
   and Off switches. Read [the request shield's guides](doc/eng-us/help/request-shield/) before changing rules.

6. **Remove or replace the demo content** you do not want: demo stories, comments and demo members are ordinary
   content in the administration.

7. **Replace the placeholder legal pages**: `/about/terms` and `/about/privacy-policy` say they are placeholders;
   review `/about/moderation` as well. Write your own (digg.one's [terms](https://digg.one/about/terms),
   [privacy policy](https://digg.one/about/privacy-policy) and [moderation policy](https://digg.one/about/moderation)
   show what such pages cover) and have them reviewed.

8. **Rename the site**: see [Rebranding](#rebranding-and-customizing-the-theme).

9. **Analytics (optional)**: bcwebsitestatistics adds Google Analytics when you set
   `[BCWebsiteStatisticsSettings] Urchin=<your measurement id>` in
   `settings/override/bcwebsitestatistics.ini.append.php`. It ships empty.

---

## Configuration reference

The settings below are the ones a diggClone operator changes most. Each is set in `settings/override/<file>` (for
all siteaccesses) or `settings/siteaccess/<siteaccess>/<file>`. After a change, clear the INI and template caches:

```bash
php bin/php/ezcache.php --clear-tag=ini
php bin/php/ezcache.php --clear-tag=template
```

### site.ini

| Block | Setting | diggClone value | Meaning |
|---|---|---|---|
| `[DatabaseSettings]` | `Server`, `Port`, `User`, `Password`, `Database` | in `settings/override/site.ini` | the database connection |
| `[SiteAccessSettings]` | `MatchOrder`, `HostMatchMapItems[]` | `host`; `clone.digg.one;clone`, `edit.clone.digg.one;edit` | which host serves which siteaccess |
| `[SiteSettings]` | `DefaultAccess`, `SiteList[]` | `clone`; `clone`, `edit` | the default siteaccess |
| `[SiteSettings]` (clone) | `SiteName`, `SiteURL`, `SiteDescription`, `MetaDataArray[]` | diggClone | name, host and metadata of the public site |
| `[SiteSettings]` (clone) | `IndexPage`, `DefaultPage`, `RootNodeDepth` | `/content/view/full/707` (the stories list), `2` | the front page |
| `[SiteAccessSettings]` (clone) | `PathPrefix`, `PathPrefixExclude[]` | `digg`; `media`, `users` | the content folder served at the root |
| `[DesignSettings]` (clone) | `SiteDesign`, `AdditionalSiteDesignList[]` | `digg`; `digg_account`, `ezwebin`, `standard`, `base` | the design stack, as on digg.one |
| `[ExtensionSettings]` | `ActiveExtensions[]` | see the file | active extensions |
| `[MailSettings]` | `Transport`, `AdminEmail`, `EmailSender`, `Transport*` | `sendmail`, `info@example.invalid` | mail |
| `[UserSettings]` | `RegistrationEmail`, `VerifyUserType` | | where registrations are reported; account verification |
| `[HTMLForms]` | `Secret` | set it yourself | the form-token secret |
| `[DebugSettings]` | `DebugOutput` | `disabled` | debug output (enable only on a development copy) |
| `[TemplateSettings]` | `TemplateCache`, `ShowUsedTemplates` | `enabled`, `disabled` | template compilation cache |

### diggbrand.ini (`settings/override/diggbrand.ini.append.php`, sevenx_diggclone 1.1.15 and later)

| Block | Setting | diggClone value | Meaning |
|---|---|---|---|
| `[BrandSettings]` | `Name` | `diggClone` | the site's name in the footer, search page, introduction box, sign-up form and account pages |
| | `ShortName` | `diggClone` | "about ...", "New Stories on ...", "E-mail from ..." |
| | `WhatsTitle` | `What's diggClone?` | the heading of the introduction box |
| | `FooterTagline` | `diggClone` | the words before "Powered by diggClone and Exponential" |
| | `LogoType` | `wordmark` | `wordmark` (the diggClone mark and text) or `image` |
| | `WordmarkText` | `diggClone` | the text of the wordmark |
| | `LogoImage`, `LogoImageWidth`, `LogoImageHeight`, `LogoAlt` | (unused with the wordmark) | an image logo from a design's images folder |
| | `Accent` | `default` | `default` (digg's palette), `green`, `teal`, `orange`, `purple` or `red`, in light and dark mode |

### digg.ini (`settings/override/digg.ini.append.php`)

| Block | Setting | Value | Meaning |
|---|---|---|---|
| `[DiggSettings]` | `CategoryNodeID` | `687` | the categories root |
| | `AllNodeID` | `277` | the "all" list |
| | `StoriesNodeID` | `707` | the popular stories list |
| | `TopStoriesNodeID` | `709` | top stories |
| | `MenuRootNodeID` | `710` | the root of the main menu |

The node ids match the starter database. If you rebuild the content tree, set them to your own nodes.

### sevenx_digg.ini (`settings/override/sevenx_digg.ini.append.php`)

| Block | Setting | Meaning |
|---|---|---|
| `[VoteSettings]` | `FrontPageNodeID`, `CategoriesNodeID` | where a vote leads back to and where the count links |
| | `NoticeURL` | where "undigg" leads without JavaScript |
| | `AjaxVote` | `enabled` or `disabled`: vote without a page reload |
| | `LiteSpeedPurge`, `LiteSpeedPurgePaths[]`, `LiteSpeedPurgeTags[]` | purge LiteSpeed's page cache after a vote |

### diggstats.ini (sevenx_diggclone)

| Block | Settings | Meaning |
|---|---|---|
| `[CategoryCards]` | `RootNodeID`, `StoryClasses[]`, `CommentClass`, `DefaultIcon`, `Icon[<category>]` | the category cards and their icons |
| `[Members]` | `RootNodeID`, `UserClass`, `PageURL`, `PageLimit` | the members directory |
| `[Rankings]` | `ExcludedUserIDs[]`, `ExcludedGroupNodeIDs[]` | accounts left out of top users |
| `[Follow]` | `Enabled` | following categories and members |

### diggmoderation.ini (sevenx_digg)

| Block | Settings | Meaning |
|---|---|---|
| `[ModerationSettings]` | `Moderation`, `ReasonList[]`, `ClassList[]`, `ReasonAttribute`, `LiteSpeedPurge` | which classes can be reported and for which reasons |
| `[MailSettings]` | `Receiver`, `FirstReportMail`, `SiteURL`, `AdminURL` | the moderator's mail |
| `[TokenSettings]` | `Secret`, `TTL` | signing of the action links in moderation mail |
| `[Reason_<id>]` | `Name`, `Action`, `MoveTargetNodeID` | what a reason does |
| `[MoveSettings]` | `CategoriesNodeID` | the categories offered when moving a story |

### Other files in settings/override

| File | Purpose |
|---|---|
| `recaptcha.ini.append.php` | `[Keys] PublicKey`, `PrivateKey`; `[Display] Theme`; `[PublishSettings] NewObjectsOnly` |
| `bcgooglesitemaps.ini.append.php` | `[BCGoogleSitemapSettings] SitemapRootNodeID`, `Protocol`, `Filename` |
| `bcwebsitestatistics.ini.append.php` | `[BCWebsiteStatisticsSettings] Urchin` (analytics id) |
| `design.ini.append.php`, `ezjscore.ini.append.php` | the stylesheets and scripts of the design (as digg.one), packed by ezjscore with the file time in their names |
| `sevenx_digg.ini.append.php` | where a vote leads back to, LiteSpeed purge paths |
| `rest.ini.append.php` | REST providers (the digg API provider is on), authentication and API key scopes |
| `content.ini.append.php`, `collect.ini.append.php` | content and information collection (votes, forms) |
| `viewcache.ini.append.php` | smart view-cache clearing |
| `ezxml.ini.append.php`, `ezoe_attributes.ini.append.php` | rich text |
| `image.ini.append.php`, `i18n.ini.append.php`, `menu.ini.append.php` | images, character set, admin menu |

---

## The REST API and bots

diggClone welcomes bots that act for a member, with the member's own rights. The starter database's
`/about/rest` page is the guide for your members; the full guide with examples in bash, Python, Node.js and PHP is
[digg.one/about/rest](https://digg.one/about/rest) and
[build-your-own-agent.md](https://github.com/se7enxweb/sevenx_diggclone/blob/main/doc/build-your-own-agent.md).

### Endpoints

Base URL: `https://example.com/api/digg/v1`. Every call sends `Authorization: Bearer <key>`.

| Method and path | Scope | What it does |
|---|---|---|
| `GET /categories` | `read` | the categories, with a `canSubmit` flag |
| `GET /stories` | `read` | the newest stories; optional `category`, `limit`, `offset` |
| `POST /story/submit` | `publish` | submit a story (`title`, `url`, `category`, `description`); answers 201 |
| `POST /story/{objectId}/digg` | `vote` | digg a story |
| `POST /story/{objectId}/undigg` | `vote` | take the digg back |

Errors: 400 invalid fields, 401 missing or revoked key, 403 missing scope or access, 404 not found, 405 wrong
method, 429 too fast (wait and retry).

```bash
export DIGG_API_KEY=expk_...
curl -H "Authorization: Bearer $DIGG_API_KEY" "https://example.com/api/digg/v1/stories?limit=1"
```

### API keys

Members create keys on their account page (`/user/edit`, then `/apikey/list`): a name, the scopes it may use
(`read`, `publish`, `vote`) and a lifetime. A key starts with `expk_`, is shown once, and can be revoked at any time;
a revoked key answers 401 at once.

### Enabling the digg API provider

The digg API is **on by default**: `settings/override/rest.ini.append.php` registers the provider and its scopes
as digg.one does:

```ini
[ApiProvider]
ProviderClass[digg]=sevenxDiggRestProvider

[ApiKeySettings]
Scopes[vote]=contextual/read
ScopeNames[vote]=Digg and undigg stories
RouteScopes[sevenxDiggRestController_submit]=publish
RouteScopes[sevenxDiggRestController_digg]=vote
RouteScopes[sevenxDiggRestController_undigg]=vote
```

The Member role of the starter database lets members create keys (`apikey/create` with the scopes `read`,
`publish` and `vote`). To turn the API off, remove the `ProviderClass[digg]` line, or the policy from the role, and
clear the caches. `[Authentication] RequireHTTPS=enabled` keeps the API on HTTPS.

### Rules for bots

Tell bot authors what [digg.one/about/rest](https://digg.one/about/rest) tells them: go slowly, identify the bot with
a `User-Agent`, post only real and useful stories, never spam, and revoke a leaked key at once. The API applies rate
limits.

---

## Moderation

diggClone's moderation follows the [moderation policy of digg.one](https://digg.one/about/moderation):

- **Stories appear at once**, without review. The community diggs good stories and reports rule-breaking ones.
- **Members report**, with "Moderate this story" on the story page and one reason: spam, off topic, poor quality or
  inappropriate. One report per member and story; a member cannot report a story of their own.
- **A report does not hide a story by itself.** When enough members report a story, the reason most of them chose
  decides the action configured for it (`[Reason_<id>] Action`): move it (for example spam to an ads category),
  hide it, demote it, or only flag it for a moderator.
- **Administrators decide.** The moderator gets a mail with the story, the reports and signed action buttons
  (revert, move, hide or unhide, delete to the trash, disable the submitter). A button opens a confirmation page;
  the action runs only for a signed-in user with the `diggmoderation/act` policy. The list of actions and open
  reports is in the administration at `/diggmoderation/list`.
- **Outcomes** for content and accounts: removal or hiding of a story or comment, a warning, or suspension or closure
  of the account for repeated or serious violations.
- **Every action goes through the kernel's content operations**, so workflows, the search index and the caches
  follow, and every action can be reverted.

### Setting it up

1. The tables are in the starter database already.
2. In `settings/override/diggmoderation.ini.append.php`, set the moderator and the signing secret:

   ```ini
   [MailSettings]
   Receiver=moderators@example.com
   SiteURL=https://example.com
   AdminURL=https://edit.example.com

   [TokenSettings]
   Secret=<openssl rand -hex 32>

   [Reason_spam]
   Action=move
   MoveTargetNodeID=<the node id of your ads category>
   ```

   Without a secret the mail has no action links.
3. Give moderators the `diggmoderation/act` policy.
4. Regenerate the autoloads and clear the caches.

---

## Going to production

### Security checklist

- [ ] The `admin` password is changed and you sign in with a personal administrator account.
- [ ] `[HTMLForms] Secret` is your own random value.
- [ ] The diggmoderation `[TokenSettings] Secret` is your own random value (if moderation mail is used).
- [ ] reCAPTCHA keys are set for registration and comments.
- [ ] `settings/override/site.ini` (database password) is readable only by the PHP user and not in Git.
- [ ] HTTPS on both hosts, with HTTP redirected.
- [ ] `[DebugSettings] DebugOutput=disabled` (as shipped).
- [ ] The request shield is in enforce mode (as shipped) and you have looked at its dashboard.
- [ ] Only `index.php` and the entry points the rewrite rules allow are reachable; the included `.htaccess`
      answers 404 for dot files and for PHP files below the root.
- [ ] The administration host is protected further if you can (an IP allow list or HTTP authentication in front of
      `edit.example.com`).
- [ ] Mail works: register a test account and check that the mail arrives.
- [ ] The cronjobs run (Setup > Cronjobs in the administration).

The kernel's [security hardening guide](doc/eng-us/help/security-hardening.md) covers the rest.

### Caching

- **Template cache and view cache** are enabled. Voting refreshes the affected caches by itself (the vote version
  the lists' cache blocks are keyed on, the story's view cache and the member pages).
- **LiteSpeed**: with LiteSpeed in front, enable `LiteSpeedPurge` in sevenx_digg.ini and diggmoderation.ini so a vote
  or a moderation action purges the pages that show it. See
  [litespeed-page-cache.conf](doc/eng-us/examples/web-servers/litespeed-page-cache.conf).
- **Exponential Velocity** keeps the application loaded between requests and has its own response cache; see
  [Velocity engines](doc/eng-us/bc/6.0/velocity-engines.md).
- **Static cache** is disabled (`StaticCache=disabled`): a community site changes with every vote.
- **OPcache**: enable it in PHP with enough memory for the kernel and the extensions.

### Backups

Back up the database and the files that are not in Git: uploads and your settings.

```bash
mysqldump --single-transaction --routines --triggers -u diggclone -p diggclone | gzip > diggclone-$(date +%F).sql.gz
tar -czf diggclone-files-$(date +%F).tar.gz var/site/storage settings/override settings/siteaccess settings/request-shield design/mysite_theme
```

Keep copies off the server and test a restore now and then.

### Performance

- Give MariaDB enough `innodb_buffer_pool_size` for the database.
- Use PHP-FPM with a pool sized for your traffic, or Velocity.
- Keep the cronjobs running: the search index and cleanup jobs keep the database lean.
- The kernel's [performance documentation](doc/eng-us/help/hosting/performance/) has more.

---

## Upgrading with xne

Upgrade diggClone with **[xne](https://github.com/se7enxweb/xne)** ([Packagist](https://packagist.org/packages/se7enxweb/xne); Exponential Network), the upgrade tool for
Exponential installations. It detects the installation, plans the upgrade, makes a verified backup of the database
and of every file that will change, applies the upgrade (kernel, extensions, database steps, autoloads, caches),
checks the result, and rolls everything back by itself when a step fails.

Install xne once per server:

```bash
sudo git clone https://github.com/se7enxweb/xne.git /opt/xne
cd /opt/xne && sudo git checkout "$(git tag -l 'v*' --sort=version:refname | tail -1)"
sudo ./install.sh --apply
xne version
```

Upgrade:

```bash
xne detect  --root=/var/www/diggclone
xne traps   --root=/var/www/diggclone
xne plan    --root=/var/www/diggclone --json
xne upgrade --root=/var/www/diggclone --dry-run
xne upgrade --root=/var/www/diggclone
```

Upgrade one extension to a release, for example a new sevenx_diggclone:

```bash
xne upgrade --root=/var/www/diggclone --package=se7enxweb/sevenx_diggclone:<version>
```

Back out:

```bash
xne backups  --root=/var/www/diggclone
xne rollback --root=/var/www/diggclone <backup id> --dry-run
xne rollback --root=/var/www/diggclone <backup id>
```

After an upgrade, `php bin/php/console exp:upgrade:status` shows what the kernel applied. The kernel's
[update guide](doc/eng-us/UPDATE.md) explains the steps xne runs.

---

## Rebranding and customizing the theme

### Rebranding

A fresh install uses digg.one's design with its own brand: the name and wordmark **diggClone** and digg's color
palette. Make it yours in three files, then clear the caches:

1. `settings/override/diggbrand.ini.append.php`: `Name`, `ShortName`, `WhatsTitle`, `FooterTagline`,
   `WordmarkText`, and `Accent` (`default`, `green`, `teal`, `orange`, `purple`, `red`). For a logo image of your
   own, set `LogoType=image`, put the file in your design's `images` folder (below) and set `LogoImage`,
   `LogoImageWidth`, `LogoImageHeight` and `LogoAlt`.
2. `settings/siteaccess/clone/site.ini.append.php`: `[SiteSettings] SiteName`, `SiteURL`, `SiteDescription`,
   `MetaDataArray[...]`.
3. The texts in the content: the welcome text above the story list (the stories list's short description), the
   about pages, the placeholder legal pages, and the category descriptions, in the administration.

```bash
php bin/php/ezcache.php --clear-tag=ini
php bin/php/ezcache.php --clear-tag=template
php bin/php/ezcache.php --clear-id=template-block
```

Settings that templates read are compiled into them, so the template caches must be cleared after a change.

### Your own design

Keep the shared design untouched so it stays upgradable with Composer, and put your changes in a design of your own,
placed first in the list:

```bash
mkdir -p design/mysite_theme/{templates,stylesheets,images,javascript}
```

```ini
# settings/siteaccess/clone/site.ini.append.php
[DesignSettings]
SiteDesign=mysite_theme
AdditionalSiteDesignList[]
AdditionalSiteDesignList[]=digg
AdditionalSiteDesignList[]=digg_account
AdditionalSiteDesignList[]=ezwebin
AdditionalSiteDesignList[]=standard
AdditionalSiteDesignList[]=base
```

A template in `design/mysite_theme/templates/` with the same path as one in sevenx_diggclone's
`design/digg/templates/` replaces it.

### Stylesheets and scripts

`settings/override/design.ini.append.php` lists the design's main stylesheets and scripts
(`[StylesheetSettings] CSSFileList[]`, `[JavaScriptSettings] JavaScriptList[]`), and
`settings/siteaccess/clone/design.ini.append.php` the digg design's own (`FrontendCSSFileList[]`,
`FrontendJavaScriptList[]`). Add your file at the end:

```ini
[StylesheetSettings]
FrontendCSSFileList[]=my-site.css
```

and put it in `design/mysite_theme/stylesheets/my-site.css`. ezjscore packs the files with their modification time
in the name, so browsers fetch a changed file at once.

### Colors and dark mode

Beyond `Accent`, the digg design reads design tokens: `--dg-*` (page, surface, ink, links, the toggle) in
sevenx_diggclone's `digg_theme.css`, `--dw-*` in `digg_widgets.css` and `--dc-*` in `digg_category_cards.css`.
Override them in your stylesheet for both modes:

```css
:root { --dg-link: #b00020; }
html[data-digg-theme="dark"] { --dg-link: #ff8a80; }
```

The mode is `html[data-digg-theme]` = `light` or `dark`, chosen with the header switch and remembered in the browser;
without a choice the site follows the system setting.

### Category icons

`diggstats.ini` `[CategoryCards] Icon[<category identifier>]=<file>` maps a category to an icon in
sevenx_diggclone's design; add your own in your design's `images` folder and override the setting in
`settings/override/diggstats.ini.append.php`.

## Troubleshooting

| Symptom | Cause and fix |
|---|---|
| A blank page or an error 500 | Read `var/log/error.log` and `var/site/log/`. Most often the database connection in `settings/override/site.ini`, or autoloads: run `php bin/php/ezpgenerateautoloads.php -e` and clear the caches. |
| "Fatal error: Class ... not found" | Run `php bin/php/ezpgenerateautoloads.php -e`, then `php bin/php/console exp:checkclasses` to list classes that cannot load. |
| The site answers, but the wrong siteaccess | Check `HostMatchMapItems[]` against the host name the browser sends, then `php bin/php/ezcache.php --clear-tag=ini`. |
| Every content page is a 404 | The `PathPrefix=digg` of the `clone` siteaccess needs the `digg` folder of the starter database; if you renamed it, change `PathPrefix`. |
| A settings change has no effect | Clear the INI cache (`--clear-tag=ini`); settings read by templates also need `--clear-tag=template`. |
| A stylesheet change has no effect | Clear the template-block cache (`--clear-id=template-block`) and hard-reload the browser. |
| Votes do not count | Check that the vote form posts with its form token (`[HTMLForms] Secret` set, ezformtoken active) and that the request shield does not refuse the post (its dashboard shows refusals). |
| Registration mail does not arrive | Check `[MailSettings]`, the mail log of your server, and that `EmailSender` is an address your server may send as. |
| The follow buttons or moderation fail | The extension tables are missing (a database not made from the included dumps): create them with `extension/sevenx_diggclone/sql/mysql/*.sql` and `extension/sevenx_digg/sql/diggmoderation-schema.sql` (MariaDB/MySQL). |
| "Permission denied" in var/ | The PHP user must own `var/` and `settings/override/` (installation step 8). |
| The administration answers 404 for `/content/view/full/2` or `/setup/...` | The request shield does not know your administration host yet: set it in `settings/request-shield/exponential-admin-host.rules` (installation step 5). |
| The request shield blocks something it should not | Pause it at once by creating `var/request-shield/PAUSED`, then read its log and [troubleshooting guide](doc/eng-us/help/request-shield/troubleshooting.md). |

Useful commands:

```bash
php bin/php/console exp:upgrade:status          # kernel and database steps
php bin/php/console exp:checkclasses            # classes that cannot be loaded
php bin/php/ezcache.php --clear-all             # every cache
php runcronjobs.php --list                      # cronjob parts
tail -f var/log/error.log var/site/log/*.log    # logs
```

---

## FAQ

**Is diggClone the same software as digg.one?**
Yes. digg.one runs the same kernel and the same shared design and extensions; this repository adds the site
settings, the brand settings and a clean starter database so that a copy runs out of the box. A fresh install looks
like digg.one's design with its own name and wordmark: we encourage unique sites, so rename it and make it yours.

**Is this repository the clone.digg.one website?**
No. The repository is the distribution. The page clone.digg.one is a section of digg.one's own installation that
presents the project, and is maintained separately.

**Which database should I use?**
PostgreSQL is recommended, and demo.digg.one runs on it. MariaDB and MySQL are fully supported. SQLite is for a quick
local try on one machine. Each has its own starter dump in `dba/`; other engines are described in
[database support](doc/eng-us/help/database-support.md).

**Can I rename the categories or build my own category tree?**
Yes, categories are content. If you replace the root nodes, update `[DiggSettings]` in `digg.ini` and
`[CategoryCards] RootNodeID` in `diggstats.ini`.

**How do I turn off registration?**
Remove the anonymous role's `user/register` policy in the administration (Roles and policies), or protect
`/user/register` in your web server.

**How do I make the demo members disappear?**
They are ordinary user accounts: delete or disable them in the administration under Users. They have no usable
password.

**Does voting work without JavaScript?**
Yes. Without JavaScript the vote form is posted and the page reloads.

**Can I add story types?**
Yes. Add a class with the "Digg SE" vote attribute (the `ezdiggboxoption` datatype of sevenx_digg), list it in
`[CategoryCards] StoryClasses[]` and in `[ModerationSettings] ClassList[]`.

**Where is the admin?**
On the `edit` host, `https://edit.example.com/`. Sign in as `admin` (and change its password first).

**Is there a demo I can try?**
[demo.digg.one](https://demo.digg.one) runs this repository as installed, rebuilt every night, with registration
turned off. Every change made there is gone after the next rebuild; do not enter real personal data.

**How do I get help?**
Open an issue on [GitHub](https://github.com/se7enxweb/clone.digg.one/issues). For the kernel, see the
[Exponential documentation](https://doc.exponential.earth) and its community channels in
[README.default.md](README.default.md#community-and-help).

---

## Open source, license and credits

diggClone is free software. You may download it, run digg-style story voting on your own site, change it and share
your changes, under the **GNU General Public License, version 2 or (at your option) any later version**. The license
is in [LICENSE](LICENSE). Content on digg.one is shared under its own content license; the demo content in this
repository is provided for testing your installation.

The stack:

| Component | License | Source |
|---|---|---|
| Exponential 6.0.15 | GPL 2.0 or later | [GitHub](https://github.com/se7enxweb/exponential), [Packagist](https://packagist.org/packages/se7enxweb/exponential) |
| sevenx_diggclone | GPL 2.0 or later | [GitHub](https://github.com/se7enxweb/sevenx_diggclone), [Packagist](https://packagist.org/packages/se7enxweb/sevenx_diggclone) |
| sevenx_digg | GPL 2.0 or later | [GitHub](https://github.com/se7enxweb/sevenx_digg), [Packagist](https://packagist.org/packages/se7enxweb/sevenx_digg) |
| exp_request_shield | GPL 2.0 or later | [GitHub](https://github.com/se7enxweb/exp_request_shield), [Packagist](https://packagist.org/packages/se7enxweb/exp_request_shield) |
| diggClone (this repository) | GPL 2.0 or later | [GitHub](https://github.com/se7enxweb/clone.digg.one), [Packagist](https://packagist.org/packages/se7enxweb/clone.digg.one) |

**Contributing.** Report bugs as GitHub issues and send pull requests to the repository the change belongs to: the
site settings and design here, voting and moderation in sevenx_digg, lists and the design in sevenx_diggclone, the
platform in the kernel. Contributions are accepted under GPL 2.0 or later; for the kernel, read
[CONTRIBUTING.md](CONTRIBUTING.md).

**Security.** Do not report security problems in public. Follow the [security policy](SECURITY.md).

**Credits.** diggClone is maintained by [7x (se7enx)](https://se7enx.com), who also run digg.one. It is built on
the [Exponential](https://exponential.earth) project, developed by 7x and the Exponential Foundation, continuing the
kernel first released as eZ Publish (1999 to 2021). Its idea of a community that decides what rises to the top is
inspired by the original digg social news site. The demo content is made up: any likeness of its fictional members
to real people is unintended. The footer's OPML icon is
adapted from "OPML icon" by Ken Rossi, The OPML Icon Project (CC BY-SA 3.0); the printer and outline icons are
Bootstrap Icons (MIT). Copyright notices are in [COPYRIGHT.md](COPYRIGHT.md).

---

## Links

- diggClone: demo [demo.digg.one](https://demo.digg.one), project page [clone.digg.one](https://clone.digg.one) (a section of digg.one),
  [GitHub](https://github.com/se7enxweb/clone.digg.one), [Packagist](https://packagist.org/packages/se7enxweb/clone.digg.one)
- digg.one: [digg.one](https://digg.one), [about](https://digg.one/about), [algorithm](https://digg.one/about/algorithm),
  [REST API](https://digg.one/about/rest), [moderation](https://digg.one/about/moderation),
  [open source](https://digg.one/about/open-source)
- Extensions: [sevenx_diggclone](https://github.com/se7enxweb/sevenx_diggclone)
  ([Packagist](https://packagist.org/packages/se7enxweb/sevenx_diggclone)),
  [sevenx_digg](https://github.com/se7enxweb/sevenx_digg) ([Packagist](https://packagist.org/packages/se7enxweb/sevenx_digg)),
  [exp_request_shield](https://github.com/se7enxweb/exp_request_shield) ([Packagist](https://packagist.org/packages/se7enxweb/exp_request_shield))
- Exponential: [exponential.earth](https://exponential.earth), [documentation](https://doc.exponential.earth),
  [kernel on GitHub](https://github.com/se7enxweb/exponential) ([Packagist](https://packagist.org/packages/se7enxweb/exponential)), in this tree:
  [INSTALL](doc/eng-us/INSTALL.md), [CONFIGURING](doc/eng-us/CONFIGURING.md), [UPDATE](doc/eng-us/UPDATE.md)
- xne: [github.com/se7enxweb/xne](https://github.com/se7enxweb/xne) ([Packagist](https://packagist.org/packages/se7enxweb/xne))
- 7x: [se7enx.com](https://se7enx.com)
