# agustinusleonarli.github.io

Personal portfolio of Agustinus Leonarli Pratama, built with Laravel and Blade and published as a static site on GitHub Pages.

## Run locally

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

## Build the static site

```sh
php artisan export
```

The page is written to `dist/`. Pushing to `main` runs `.github/workflows/deploy.yml`, which exports the site and publishes `dist/` to GitHub Pages.

## Where things live

- Page sections: `resources/views/sections`, `resources/views/partials`
- Projects: `resources/views/projects`
- Styles, script, images: `public/css`, `public/js`, `public/images`

Project screens on the page are redrawn with sample data.
