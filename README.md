# Dr. Shilpa Shetty's Dental Clinic

Custom WordPress theme for the clinic's single-page website.

## What's in here

- `public/wp-content/themes/dr-shilpa-shettys-dental-clinic/` is the theme
- `bin/seed-content.php` activates the theme, creates the homepage, imports the photos and fills every field
- `bin/serve.sh` runs the site locally on http://localhost:8080
- `bin/export-for-live.sh yourdomain.com` packs the files, database and a fresh `wp-config.php` into `dist/` for the live server
- `design-source/media/` has the original photos used by the seed script
- `tools/` has the PHPCS, ESLint and Stylelint configs

WordPress core, `wp-config.php`, uploads and plugins are not tracked.

## Local setup

1. Install WordPress in `public/` and download [WP-CLI](https://wp-cli.org) to `bin/wp`.
2. Install and activate Secure Custom Fields, Rank Math SEO, LiteSpeed Cache, UpdraftPlus and Wordfence.
3. Fill the homepage and settings:

   ```
   php bin/wp --path=public eval-file bin/seed-content.php
   ```

4. Start the server with `bin/serve.sh`.

## Code checks

```
cd tools/phpcs && composer install && vendor/bin/phpcs
cd tools/lint && npm install
npx eslint -c .eslintrc.json --resolve-plugins-relative-to . ../../public/wp-content/themes/dr-shilpa-shettys-dental-clinic/assets/js
npx stylelint --config .stylelintrc.json "../../public/wp-content/themes/dr-shilpa-shettys-dental-clinic/assets/css/*.css"
```
