# Symfony Empty Edition

A skeleton allowing you to create an empty Symfony application: it is provided without
any libraries or bundles (except for Symfony's FrameworkBundle).

You can then start building on it, and install the dependencies you need.

> **Note**: [Symfony's skeleton](https://github.com/symfony/skeleton) comes with Symfony Flex,
> which configures the packages you install. If you don't feel comfortable with
> configuring them yourself yet, you should probably use it.

## Installation

Use [Composer](https://getcomposer.org/) to create a new application:

```
composer create-project gnugat/symfony-empty-edition my-project
```

## Differences with Symfony's skeleton

* No Symfony Flex, Dotenv or Runtime: add the packages you really need, and configure them yourself
* The front controller is `web/app.php`, change the environment using the `SYMFONY_ENV` environment variable
  (it's `prod` by default)
* The configuration is in `config/services.yaml` and in the `config/services` directory
* The routes are in the `config/routings` directory, which already enables the `#[Route]` attribute
  for the classes in `src/Controller`

## Use cases

There are many real world use cases for this distribution. Here's a small selection:

* tailored made applications: for applications that require "non standard" dependencies (e.g. Propel or Pomm for the database, etc)
* micro applications: for applications that don't need database, templating or mailing systems (Symfony can be a Micro Framework)
* legacy migrations: for applications that need to depend on legacy database, templating, etc while migrating to symfony
* teaching material: [better explained here](http://www.whitewashing.de/2014/04/24/symfony_hello_world.html)

