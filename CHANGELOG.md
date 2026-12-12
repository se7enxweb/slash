# Changelog of slash

## 0.0.1.0 (2026-12-12)

The first release of slash, the free and open source social news website behind
[slashnews.earth](https://slashnews.earth/), as a Composer project: `composer create-project se7enxweb/slash`.
It runs on Exponential 6.0.15 and builds on the diggClone engine.

- Added: The slash distribution: Exponential 6.0.15 with sevenx_slash (`~0.0.1.1`), the engine extension, and
  sevenx_themes_slash (`~0.0.1.2`), the slashnews design, both installed from source as Git clones; sevenx_digg,
  sevenx_diggclone, powercontent (`~2.0.7`) and the Exponential extensions the site uses.
- Added: The public siteaccess `slashnews` (design slashnews on top of digg) and the administration `edit`.
- Added: A starter database for PostgreSQL, MariaDB/MySQL and SQLite with made-up members, stories, comments,
  categories, feeds (main, all, stories, per category and per member) and twelve public-domain footer quotes; no
  member's data of slashnews.earth is in it.
- Added: Request shield rules that let the sign-in form and the digg forms (vote, story report, category and member
  follow, member search) through.
- Added: The slashnews design on every screen: from 1023 px down a header in rows, 44 px touch targets 8 px apart,
  readable story text and full-width content (sevenx_themes_slash 0.0.1.2); light and dark mode.
- Updated: Short addresses (/all/upcoming, /news) are URL wildcards; links never carry index.php.
- Updated: The .htaccess files let browsers keep static files: fonts and the packed bundles a year, other
  stylesheets, scripts and pictures a day.
- Updated: The README describes installation per database engine, the siteaccesses and the settings to change, with
  notes in German.
