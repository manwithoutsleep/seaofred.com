# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What This Is

A legacy PHP website for **Sea Of Red**, a defunct rock band. The site is static/read-only content — no active booking, no database in the current deployment. It was originally converted from VBScript ASP.NET; some include files still carry traces of that origin.

## Running Locally

No build system or package manager. Serve with PHP's built-in server:

```bash
php -S localhost:8080
```

Then visit `http://localhost:8080/index.php`.

There are no tests and no linting that applies to this project. The `.eslintrc.json` and VS Code launch configs were copied from an Angular project and are not relevant here.

## Folder Structure

- **Root `*.php`** — Page files (home, songs, photos, flyers, shows, news, bio, links, contact, press, video, booking)
- **`include/`** — Shared PHP includes:
    - `i_const.php` — Constants and global date/time variables; must be included first
    - `i_header.php` / `i_footer.php` — Page chrome templates; expect `$PageTitle` to be set before including header
    - `i_util.php` — General utility functions (975 lines, procedural)
    - `i_util_html.php` — HTML output helpers
    - `i_validation.php` — Client-side JavaScript validation library (output as inline script)
    - `i_simplelist.php` — `SimpleList` class used by `$errorList` in `i_const.php`
    - `i_error.php` — Error display
    - `i_accesslog.php` — Access logging (may require server write permissions)
- **`Assets/`** — Static media (images, photos, flyers, songs/MP3s, video)

## Page Pattern

Most pages follow this structure:

```php
<?php
  $PageTitle = "Sea Of Red - Page Name";
  include("include/i_simplelist.php");
  include("include/i_const.php");
  include("include/i_header.php");
?>
  <!-- page content -->
<?php include("include/i_footer.php"); ?>
```

`index.php` (home) is the exception — it's self-contained HTML with no includes.

## Key Notes

- **Band is defunct.** `contact.php` and `booking.php` redirect users to South County Sound messaging rather than accepting submissions.
- **No database.** All content is hardcoded in PHP/HTML. Any past DB connection code (`DBConn`, `seaofred_sp_login`) is vestigial.
- **`seaofred.com/` subdirectory** mirrors the root; when updating page content, check whether both copies need to change.
- **`error_log`** in the root is a server-generated file; don't commit it.
