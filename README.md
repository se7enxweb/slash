# slash

**slash** is the free and open source social news website behind [slashnews.earth](https://slashnews.earth/):
members submit stories, vote them up, discuss them, ask the community and show what they built, and read it all by
category, by feed, by search or by date. It runs on [Exponential](https://exponential.earth/) 6.0.15 and builds on the
[diggClone](https://clone.digg.one/) engine (se7enxweb/sevenx_digg and se7enxweb/sevenx_diggclone), so voting,
moderation, feeds and the member features are shared with every site of the family.

- Project portal (English and German): [project.slashnews.earth](https://project.slashnews.earth/)
- Live demo, rebuilt from this repository every night: [demo.slashnews.earth](https://demo.slashnews.earth/)
- The engine extension: [se7enxweb/sevenx_slash](https://github.com/se7enxweb/sevenx_slash)
- The slashnews design: [se7enxweb/sevenx_themes_slash](https://github.com/se7enxweb/sevenx_themes_slash)

> Version 0.0.1.0 is in preparation. Until the first release is tagged, install the main branch:
> `composer create-project se7enxweb/slash /var/www/slash dev-main`.

## What is in this repository

| Part | Where |
|---|---|
| Exponential 6.0.15, the kernel | the repository root (`kernel/`, `lib/`, `bin/`, `design/` ...) |
| The site's packages | `composer.json`: sevenx_slash, sevenx_themes_slash, sevenx_digg, sevenx_diggclone and the Exponential extensions |
| Settings | `settings/override/` (extensions, hosts, brand), `settings/siteaccess/slashnews/` (the public site, design `slashnews` on top of `digg`), `settings/siteaccess/edit/` (the administration) |
| Starter database | `dba/slash.postgresql.sql`, `dba/slash.mysql.sql`, `dba/slash.sqlite` (+ `dba/slash.sqlite.sql`): the same content for PostgreSQL, MariaDB/MySQL and SQLite |
| Request shield rules | `settings/request-shield/` |

The starter content is made up: the members are fictional, their addresses use `example.invalid`, the stories link
to `example.org`, `example.com` and `example.net`, and the quotes are public-domain or written for slash. The dumps
were checked against the members of slashnews.earth: no member's data is in them.

## Siteaccesses

| Siteaccess | Host (as shipped) | What |
|---|---|---|
| `slashnews` | `demo.slashnews.earth` | the public site, design `slashnews` (sevenx_themes_slash), then `digg`, `digg_account`, `ezwebin`, `standard`, `base` |
| `edit` | `edit.demo.slashnews.earth` | the administration |

Change both hosts to yours (step 5 below). The slashnews design's own settings are in `slash.ini`
(`[SlashThemeSettings] CopyrightHolder`, `MainFeedURL`) and `project.ini` (`[SlashdotQuoteSettings] QuoteNodeID`, the
quotes folder: node 1138 in the starter database).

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

The commands below install slash on a Linux server with MariaDB and Apache. Replace `example.com` with your own
host name, `/var/www/slash` with your directory and `www-data` with the user your web server runs PHP as.

### 1. Get the code

With Composer (recommended): this downloads the project and installs every package it requires.

```bash
composer create-project se7enxweb/slash /var/www/slash dev-main
cd /var/www/slash
```

Or with Git, to follow the repository and keep your changes on a branch:

```bash
git clone https://github.com/se7enxweb/slash.git /var/www/slash
cd /var/www/slash
git switch -c my-site
composer install
```

Composer installs the extensions into `extension/` and runs the kernel's autoload generator. slash's own packages,
sevenx_slash (`~0.0.1.1`) and sevenx_themes_slash (`~0.0.1.2`), always install from source: `extension/sevenx_slash` and
`extension/sevenx_themes_slash` are Git clones with their full history, checked out at the release
(`preferred-install` in `composer.json`), so a fix can be made, committed and sent back from the site itself. To get
every other se7enxweb extension the same way, ask for sources before installing:

```bash
composer config --global 'preferred-install.se7enxweb/*' source
```

### 2. Create the database

The starter database exists for three engines; each dump was made on and for its engine from the same clean source,
and installs into an empty database.

| Engine | Dump | Notes |
|---|---|---|
| PostgreSQL (recommended) | `dba/slash.postgresql.sql` | plain SQL for `psql`, no owner or grant statements |
| MariaDB / MySQL | `dba/slash.mysql.sql` | `mysqldump` format, utf8mb4 |
| SQLite 3 | `dba/slash.sqlite` (and `dba/slash.sqlite.sql`, its text dump) | a ready database file |

**PostgreSQL:**

```bash
sudo -u postgres psql <<'SQL'
CREATE ROLE slash LOGIN PASSWORD 'choose-a-long-password';
CREATE DATABASE slash OWNER slash ENCODING 'UTF8' TEMPLATE template0;
\c slash
CREATE EXTENSION IF NOT EXISTS pgcrypto;
SQL
```

Exponential uses the `pgcrypto` extension (part of PostgreSQL's contrib package). The dump creates it too; on
PostgreSQL 13 and later a database owner may do that, on older servers create it as above.

**MariaDB / MySQL:**

```bash
mysql -u root -p <<'SQL'
CREATE DATABASE slash CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
CREATE USER 'slash'@'localhost' IDENTIFIED BY 'choose-a-long-password';
GRANT ALL PRIVILEGES ON slash.* TO 'slash'@'localhost';
FLUSH PRIVILEGES;
SQL
```

**SQLite:** nothing to create; the file is copied in the next step.

### 3. Import the starter database

```bash
# PostgreSQL
psql -h localhost -U slash -d slash -v ON_ERROR_STOP=1 -f dba/slash.postgresql.sql

# MariaDB / MySQL
mysql -u slash -p slash < dba/slash.mysql.sql

# SQLite
mkdir -p var/storage/sqlite3 && cp dba/slash.sqlite var/storage/sqlite3/slash.sqlite
```

Every dump already holds the tables of the follow and moderation features of the digg extensions.

The starter database is Exponential 6.0.15's schema with the diggClone starter content and slash's own parts: the category tree, the stories, all, top stories and top users lists, the tools, about and contact pages, the folders of the slashnews design (ask, show, past, comments, lists, legal, credits), the RSS feeds (the site's main feed is `/rss/feed/main`) and the short addresses, made-up demo stories with comments and votes by fictional members, a Footer quotes folder with public-domain and made-up quotes, the classes, roles and sections the site uses, a search index, and these accounts:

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
User=slash
Password=choose-a-long-password
Database=slash
Charset=utf8
Socket=disabled
```

```ini
# MariaDB / MySQL
[DatabaseSettings]
DatabaseImplementation=ezmysqli
Server=localhost
Port=3306
User=slash
Password=choose-a-long-password
Database=slash
Charset=utf8mb4
Socket=disabled
```

```ini
# SQLite (a name without a slash is a file in var/storage/sqlite3/)
[DatabaseSettings]
DatabaseImplementation=sqlite3
Database=slash.sqlite
```

`settings/override/site.ini` is listed in `.gitignore`, so the password never reaches a commit.

### 5. Set your host names

In `settings/override/site.ini.append.php`:

```ini
[SiteAccessSettings]
MatchOrder=host
HostMatchMapItems[]
HostMatchMapItems[]=example.com;slashnews
HostMatchMapItems[]=edit.example.com;edit
```

In `settings/siteaccess/slashnews/site.ini.append.php` set `[SiteSettings] SiteURL=example.com`, your `SiteName`,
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
in `settings/override/site.ini.append.php` and in the `slashnews` and `edit` siteaccesses, `[UserSettings]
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

Apache and Exponential Velocity are both first-class ways to serve slash; pick one. nginx and LiteSpeed follow.

#### Apache

Point both host names at the installation directory. The included `.htaccess` holds the rewrite rules (with
`/all` leading to the upcoming list); the virtual host needs `AllowOverride All`:

```apache
<VirtualHost *:443>
    ServerName example.com
    ServerAlias edit.example.com
    DocumentRoot /var/www/slash
    <Directory /var/www/slash>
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
[nginx.md](doc/eng-us/examples/web-servers/nginx.md). No slash-specific rules are needed.

#### LiteSpeed and OpenLiteSpeed

LiteSpeed reads the included `.htaccess`. OpenLiteSpeed needs the rules in its virtual host:
[litespeed.md](doc/eng-us/examples/web-servers/litespeed.md) and
[openlitespeed-vhost.conf](doc/eng-us/examples/web-servers/openlitespeed-vhost.conf). With the LiteSpeed page
cache, enable the purge settings of the digg extensions ([Caching](https://github.com/se7enxweb/clone.digg.one#caching)) and see
[litespeed-page-cache.conf](doc/eng-us/examples/web-servers/litespeed-page-cache.conf).

#### Short addresses

slash's short addresses are **URL wildcards** in the starter database, so they work on every web server and on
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
35 6 * * *        cd /var/www/slash && php runcronjobs.php -q 2>&1
20 5 * * 1        cd /var/www/slash && php runcronjobs.php -q infrequent 2>&1
0,15,30,45 * * * * cd /var/www/slash && php runcronjobs.php -q frequent 2>&1
```

Or with systemd timers, one service and one timer per part:

```ini
# /etc/systemd/system/slash-cron@.service
[Unit]
Description=slash cronjobs (%i)

[Service]
Type=oneshot
User=www-data
WorkingDirectory=/var/www/slash
ExecStart=/usr/bin/php runcronjobs.php -q %i
```

```ini
# /etc/systemd/system/slash-cron@frequent.timer
[Unit]
Description=slash frequent cronjobs

[Timer]
OnCalendar=*:0/15
Persistent=true

[Install]
WantedBy=timers.target
```

```bash
systemctl daemon-reload
systemctl enable --now slash-cron@frequent.timer
```

Add `slash-cron@infrequent.timer` the same way (`OnCalendar=Mon *-*-* 05:20`). The main set runs without a
part name, so it gets a unit of its own:

```ini
# /etc/systemd/system/slash-cron-main.service
[Unit]
Description=slash main cronjobs

[Service]
Type=oneshot
User=www-data
WorkingDirectory=/var/www/slash
ExecStart=/usr/bin/php runcronjobs.php -q
```

```ini
# /etc/systemd/system/slash-cron-main.timer
[Unit]
Description=slash main cronjobs, daily

[Timer]
OnCalendar=*-*-* 06:35
Persistent=true

[Install]
WantedBy=timers.target
```

```bash
systemctl daemon-reload
systemctl enable --now slash-cron@infrequent.timer slash-cron-main.timer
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
   TransportUser=slash@example.com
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

8. **Rename the site**: see [Rebranding](https://github.com/se7enxweb/clone.digg.one#rebranding-and-customizing-the-theme).

9. **Analytics (optional)**: bcwebsitestatistics adds Google Analytics when you set
   `[BCWebsiteStatisticsSettings] Urchin=<your measurement id>` in
   `settings/override/bcwebsitestatistics.ini.append.php`. It ships empty.

---

## Hinweise auf Deutsch

**slash** ist die freie Social-News-Software hinter [slashnews.earth](https://slashnews.earth/): Mitglieder reichen
Meldungen ein, stimmen ab, diskutieren, stellen Fragen (Ask) und zeigen eigene Projekte (Show). slash läuft auf
Exponential 6.0.15 und nutzt die diggClone-Engine (sevenx_digg, sevenx_diggclone) mit.

- Installation: `composer create-project se7enxweb/slash /var/www/slash dev-main` (bis zur ersten Version 0.0.1.0),
  dann Datenbank anlegen, den passenden Dump aus `dba/` importieren (PostgreSQL empfohlen, MariaDB/MySQL oder SQLite),
  `settings/override/site.ini-dist` nach `settings/override/site.ini` kopieren und ausfüllen, die Hostnamen in
  `settings/override/site.ini.append.php` eintragen. Die Schritte im Einzelnen stehen oben unter "Installation".
- sevenx_slash (`~0.0.1.1`) und sevenx_themes_slash (`~0.0.1.2`) installiert Composer immer als Git-Klon mit voller Historie
  (`preferred-install` in `composer.json`).
- Das Administrator-Passwort der Startdatenbank (`admin` / `publish`) ist öffentlich bekannt: sofort ändern.
- Die Startinhalte sind erfunden (fiktive Mitglieder, Adressen unter `example.invalid`), die Dumps enthalten keine
  personenbezogenen Daten.
- Projektseite auf Deutsch: [project.slashnews.earth/de](https://project.slashnews.earth/de), Demo:
  [demo.slashnews.earth](https://demo.slashnews.earth/).
- Lizenz: GNU GPL Version 2 oder (nach Ihrer Wahl) jede spätere Version.

## License

slash is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License
as published by the Free Software Foundation, either version 2 of the License, or (at your option) any later version.
See [LICENSE](LICENSE).

The slash distribution (its settings, starter content and the packages sevenx_slash and sevenx_themes_slash):
Copyright (C) 2026 7x. Exponential, the kernel in this repository, carries its own notice in
[COPYRIGHT.md](COPYRIGHT.md).
