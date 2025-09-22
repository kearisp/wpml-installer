# kearisp/wpml-installer

## Usage

This Composer plugin allows installing WPML plugins directly from wpml.org using your site key.

1. Setting up plugin

> composer.json
> ```json
> {
>     "require": {
>         "kearisp/wpml-installer": "^0.0.2"
>     },
>     "config": {
>         "allow-plugins": {
>             "kearisp/wpml-installer": true
>         }
>     }
> }
> ```

2. Add your WPML credentials to `.env` file:

```dotenv
SITE_KEY=*******
SITE_URL=https://your-domain
```

3. Installing plugins

```shell
composer require wpml/sitepress-multilingual-cms:4.8.1
```
