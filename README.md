# Site Content for Paymenter 1.4.6+

A Paymenter `Others` extension for storefront News, Support, homepage background images and announcements. The extension is designed to work with Paymenter's theme layout and does not require editing Sleek theme files.

## Admin features

After enabling the extension, open the Paymenter admin panel and open the **Configuration** group:

- **News** — create, edit, publish and delete news posts with an image, title and description.
- **Announcements** — create a top-of-site announcement with optional button, style, schedule, priority and dismiss setting.
- **Support** — edit the support page heading/description and Discord, YouTube and email buttons.
- **Pages** — enable a homepage background image and adjust the dark overlay from 0 to 0.85.

The storefront routes are `/news`, `/news/{slug}` and `/support`. News and Support are also registered as public navigation links using Paymenter's navigation event.

## Install

1. Back up your Paymenter files and database.
2. Extract the `SiteContent` folder into `extensions/Others/` so the main file is `extensions/Others/SiteContent/SiteContent.php`.
3. Run `composer dump-autoload` from the Paymenter application root if the extension does not appear in the extension list.
4. Open **Admin → Extensions → Others**, enable **Site Content**, and allow its migration to run.
5. Open **Admin → Site Content** and configure News, Announcements, Support and Pages.

## Docker installation example

If your Paymenter application is mounted at `/opt/paymenter146` on the host and `/app` inside the container, copy the extracted folder to `/opt/paymenter146/extensions/Others/SiteContent` on the host. Then run the following inside the Paymenter container from `/app`:

```bash
composer dump-autoload
php artisan optimize:clear
```

Enable the extension from the admin panel after these commands.

The public image uploads use Laravel's `public` storage disk. Ensure the normal Paymenter storage symlink exists (`php artisan storage:link`) and that the web/PHP user can write to `storage/app/public`.

## Notes

- The announcement middleware only injects markup into normal HTML storefront responses. It skips admin, JSON and API responses.
- Only the highest-priority currently active announcement is shown at a time.
- A dismissible announcement remains dismissed for the visitor's current browser session.
- The homepage background is applied to the home route (`/`) only.
- Removing the extension does not automatically delete its tables or uploaded files. Back up data before uninstalling.
