# Symfony Empty Edition

> **Deprecated**: use [Symfony's skeleton](https://github.com/symfony/skeleton) instead,
> `v8.2.3` is the last version of the Empty Edition.
>
> It was created in 2015, when new applications came from the Symfony Standard Edition and its many dependencies.
> Since Symfony 4, they come from Symfony's skeleton: it's almost empty too, and Symfony Flex configures the packages you add.
>
> For fewer dependencies and better performance, replace FrameworkBundle
> by [MicroFrameworkBundle](https://github.com/gnugat/micro-framework-bundle) in it.
>
> Applications created from the Empty Edition don't depend on it, so they keep working.

A skeleton allowing you to create an empty Symfony application: it is provided without
any libraries or bundles (except for Symfony's FrameworkBundle).

You can then start building on it, and install the dependencies you need.

## Installation

Use [Composer](https://getcomposer.org/) to create a new application:

```
composer create-project gnugat/symfony-empty-edition my-project
```

To try it, use PHP's built-in web server:

```
cd my-project
php -S 127.0.0.1:8000 -t public
```

## Differences with Symfony's skeleton

* No Symfony Flex: add the packages you really need, and configure them yourself
* The configuration is in `config/services.yaml` and in the `config/services` directory
* The routes are in `config/routes.yaml`, which already enables the `#[Route]` attribute
  for the controllers in `src`

## Environment variables

The values which depend on the machine or on the environment are in the `.env` files, read by
[Dotenv](https://symfony.com/doc/current/configuration.html#configuring-environment-variables-in-env-files).
For example add `DATABASE_PASSWORD=` to `.env`, set its value in `.env.local` (which isn't committed),
then use it in the configuration with `'%env(DATABASE_PASSWORD)%'`.

`APP_SECRET` is empty: Symfony only needs it for some features, such as signed URLs. To generate one:

```
php -r 'echo bin2hex(random_bytes(16)), "\n";'
```

Set `DEFAULT_URI` to the URL of your website, to generate absolute URLs in commands.

The environment is set by `APP_ENV`, and it's `dev` by default. In production:

* set `APP_ENV=prod`, and the other values, as real environment variables: they have priority over the `.env` files
* run `bin/console dotenv:dump prod` when deploying, to compile the `.env` files into `.env.local.php`:
  they aren't parsed on each request anymore

## Preloading

PHP can load classes when it starts, instead of doing it for each request. To enable it in production,
create the cache with `bin/console cache:clear` when deploying, then set the following in `php.ini`:

```
opcache.preload=/path/to/my-project/config/preload.php
opcache.preload_user=www-data
```

PHP has to be restarted after each deployment.

## FrankenPHP

[FrankenPHP](https://frankenphp.dev) can run the application, as `public/index.php` uses the
[Runtime component](https://symfony.com/doc/current/components/runtime.html).
In worker mode, the application stays in memory between requests:

```
APP_ENV=prod APP_DEBUG=0 frankenphp php-server --root public --worker public/index.php
```

The services that keep data have to implement `Symfony\Contracts\Service\ResetInterface`,
so that it isn't shared between requests.

## Use cases

There are many real world use cases for this distribution. Here's a small selection:

* tailored made applications: for applications that require "non standard" dependencies (e.g. Propel or Pomm for the database, etc)
* micro applications: for applications that don't need database, templating or mailing systems (Symfony can be a Micro Framework)
* legacy migrations: for applications that need to depend on legacy database, templating, etc while migrating to symfony
* teaching material: [better explained here](http://www.whitewashing.de/2014/04/24/symfony_hello_world.html)

