---
title: "Installation and configuration"
order: 10
---

# Installation and configuration

```bash
composer require omnipack/gallery
```

```php
// config/bundles.php
Base\Gallery\GalleryBundle::class => ['all' => true],
```

```yaml
# config/routes.yaml
gallery_controller:
    resource: "@GalleryBundle/src/Controller/Client"
    type: attribute
    prefix: /
```

```bash
bin/console make:migration && bin/console doctrine:migrations:migrate   # gallery_album, gallery_photo
bin/console assets:install public --symlink --relative                  # bundles/gallery/css/gallery.css
bin/console cache:pool:clear --all                                      # omnibase keeps the routes in a pool
```

The persistence is the site's choice (3.0): the bundle requires no Doctrine package. With
`omnibridge/doctrine` (the site requires `doctrine/orm` and `doctrine/doctrine-bundle` itself), the tables come from a
migration, as above; with `omnibridge/eloquent`, from the entities' description - `bin/console omnibridge:schema:create`
on an empty database, `bin/console omnibridge:schema:update --force` after an upgrade. The entities are found by
themselves on either.

It needs `omnisense/omnibase` alone; with `omnipack/admin` installed the back
office screens are registered as well.

## Requirements

- PHP 8.2 or later;
- omnisense/omnibase 7.2 or later (7.x), omnibridge/symfony 3.2 or later;
- a persistence: omnibridge/doctrine (with doctrine/orm and doctrine/doctrine-bundle) or omnibridge/eloquent;
- Symfony 6, 7 or 8 (config, dependency-injection, form, http-kernel).

Suggested: omnipack/admin, for the back office screens.

## Configuration

```yaml
# config/packages/gallery.yaml
gallery:
    path: galerie                              # /galerie, /galerie/{slug}; "realisations", "photos", "en/gallery"...
    per_page: 24                               # albums on a page of the list
    taxon_class: Base\Entity\Thread\Taxon      # the taxa that have a page of their own
    sitemap: true                              # albums and taxa pages in /sitemap.xml
```

Every key is optional; the [configuration reference](configuration.md) says
what each one does.
