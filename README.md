[![phpunit](https://github.com/danilovl/hashids-bundle/actions/workflows/phpunit.yml/badge.svg)](https://github.com/danilovl/hashids-bundle/actions/workflows/phpunit.yml)
[![downloads](https://img.shields.io/packagist/dt/danilovl/hashids-bundle)](https://packagist.org/packages/danilovl/hashids-bundle)
[![latest Stable Version](https://img.shields.io/packagist/v/danilovl/hashids-bundle)](https://packagist.org/packages/danilovl/hashids-bundle)
[![license](https://img.shields.io/packagist/l/danilovl/hashids-bundle)](https://packagist.org/packages/danilovl/hashids-bundle)

# HashidsBundle #

## About ##

Symfony bundle provides integrates hashids.

### Requirements

* PHP 8.5 or higher
* Symfony 8.0 or higher
* Hashids 5.0 or higher

### 1. Installation

Install `danilovl/hashids-bundle` package by Composer:

``` bash
composer require danilovl/hashids-bundle
```

Add the `HashidsBundle` to your application's bundles if does not add automatically:

``` php
<?php
// config/bundles.php

return [
    // ...
    Danilovl\HashidsBundle\HashidsBundle::class => ['all' => true]
];
```

### 2. Usage

Bundle configuration.

```yaml
# config/packages/danilovl_hashids.yaml

danilovl_hashids:
  salt: 'my-secret-salt'
  min_hash_length: 10
  alphabet: 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890'
  enable_param_converter: false
```

The alphabet must contain at least 16 unique characters and no spaces.

> Hashids 5.0.2 is the last release of the library, it is continued as [Sqids](https://sqids.org/php).
> Use `danilovl/sqids-bundle` for new projects: Sqids produces other ids, so switching an existing project breaks published URLs.

#### 2.1 ParamConverter

With `enable_param_converter: true` the bundle decodes request attributes before `EntityValueResolver` loads the entity.

The decoded attributes are:

* the identifier fields of the entity (`id`) and the argument name (`{conversation}` for `Conversation $conversation`)
* the request attributes from `#[MapEntity(mapping: [...])]` and `#[MapEntity(id: ...)]`
* the name of a non-class argument (`int $id`)

A value is replaced only when it is a string that decodes to exactly one number. An unknown hash stays as is, so the entity is not found and the response is 404.

Routes.

```yaml
# config/routes.yaml

conversation_detail:
  path: /detail/{id}
  requirements:
    id: '[a-zA-Z0-9]{10,}'
  defaults:
    _controller: App\Controller\ConversationController::detail
  methods: [GET, POST]
```

In the controller the `id` attribute is decoded and `EntityValueResolver` finds `Conversation` by id.

```php
<?php declare(strict_types=1);

namespace App\Controller;

use App\Entity\Conversation;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;

class ConversationController extends AbstractController
{
    public function detail(Conversation $conversation): Response
    {
        return $this->render('conversation/detail.html.twig', [
            'conversation' => $conversation
        ]);
    }
}
```

Attribute for request attributes with other names. It can be placed on a method or on a class (invokable controllers).

```php
#[HashidsRequestConverterAttribute(requestAttributesKeys: ['id_work', 'id_task'])]
public function edit(
    Request $request,
    #[MapEntity(mapping: ['id_work' => 'id'])] Work $work,
    #[MapEntity(mapping: ['id_task' => 'id'])] Task $task
): Response {
    $this->denyAccessUnlessGranted(VoterSupportConstant::EDIT, $task);

    return $this->taskEditHandle->handle($request, $work, $task);
}
```

#### 2.2 Service

Inject `HashidsServiceInterface`.

```php
<?php declare(strict_types=1);

namespace App\Controller;

use Danilovl\HashidsBundle\Interfaces\HashidsServiceInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{
    Request,
    Response
};

class UserController extends AbstractController
{
    public function __construct(private readonly HashidsServiceInterface $hashidsService) {}

    public function detail(Request $request): Response
    {
        $hash = $request->query->getString('id');
        $numbers = $this->hashidsService->decode($hash);
        if (count($numbers) !== 1) {
            throw $this->createNotFoundException();
        }

        return $this->render('profile/detail.html.twig', [
            'userId' => $numbers[0],
            'hash' => $this->hashidsService->encode($numbers[0])
        ]);
    }
}
```

#### 2.3 Twig extension

Hashids `encode` filter in templates.

```twig
   <a target="_blank"
      href="{{ path('user_detail', { 'id': user.id | hashids_encode }) }}"
      class="btn btn-primary btn-xs">
       <i class="fa fa-desktop"></i>
       {{ 'app.form.action.show_detail' | trans() }}
   </a>
```

Hashids `decode` filter returns a list of numbers.

```twig
   {% set ids = hash | hashids_decode %}
   {% if ids | length == 1 %}
       User id: {{ ids | first }}
   {% endif %}
```

### 3. Development

```bash
composer tests
composer phpstan
composer cs-fixer-check
```

## License

The HashidsBundle is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
