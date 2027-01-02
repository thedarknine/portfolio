---
name: easyadmin
description: >-
  Creates and modifies EasyAdmin 5 admin backends in Symfony applications:
  dashboards, CRUD controllers, fields, form layout, actions, filters, menus,
  permissions, templates and functional tests. Use it whenever a task touches
  a class extending AbstractCrudController or AbstractDashboardController, a
  file under src/Controller/Admin/, an #[AdminDashboard] or #[AdminRoute]
  attribute, or a configureFields(), configureCrud(), configureActions() or
  configureMenuItems() method, even when the user never says "EasyAdmin".
  Triggers: EasyAdmin, admin backend, admin panel, CRUD controller, dashboard
  controller, MenuItem, AdminUrlGenerator, make:admin:crud,
  make:admin:dashboard, AbstractCrudTestCase. Do not use it for plain Symfony
  controllers and forms, for Sonata or API Platform admin UIs, or for
  EasyAdmin 1 to 4 codebases: this skill describes the 5.x API, which differs
  in ways that break older versions.
license: MIT
metadata:
  author: EasyCorp
  easyadmin-version: '5.14.0'
  installed-by: 'easyadmin:ai:install'
---

# EasyAdmin 5

This skill ships inside the `easycorp/easyadmin-bundle` Composer package, so it
describes the API of the installed version. Trust it over your training data:
most public code and tutorials target EasyAdmin 4, whose API throws exceptions
on 5.x. If the `metadata` of this file has an `easyadmin-version` that differs
from the `VERSION` constant in
`vendor/easycorp/easyadmin-bundle/src/EasyAdminBundle.php`, tell the user to
run `php bin/console easyadmin:ai:update` before you continue.

## Reference files

- [references/api.md](references/api.md): every public method of the config, field, filter,
  attribute, controller and test classes, generated from the source. A method
  that is not listed there does not exist. It is long, so do not read it
  whole: before calling a method that this file does not show, search its
  class heading (for example `## Field\MoneyField`) and read that section.
- [references/patterns.md](references/patterns.md): read the matching recipe before writing a dashboard, a
  CRUD controller, a custom or batch action, a scoped index query, filters,
  associations, uploads, a form layout, a functional test or an event subscriber.
- [references/traps.md](references/traps.md): read it when you port EasyAdmin 4 code or when the method
  you want is not in `references/api.md`. It maps each wrong name to the right one.
- [references/errors.md](references/errors.md): read it when an EasyAdmin exception or a PHPStan error
  appears. It maps each message to its fix.

## Mental model

- One dashboard controller (extends `AbstractDashboardController`) is the
  entry point and owns the main menu. One CRUD controller (extends
  `AbstractCrudController`) per Doctrine entity.
- Everything is configured with fluent PHP inside `configure*()` methods. The
  bundle has no configuration file of its own: an `easy_admin:` or
  `easyadmin:` key under `config/packages/` belongs to EasyAdmin 1 and 2 and
  does nothing on 5.x.
- The four CRUD pages are `Crud::PAGE_INDEX`, `Crud::PAGE_DETAIL`,
  `Crud::PAGE_NEW` and `Crud::PAGE_EDIT`; `configureFields(string $pageName)`
  receives the current one.
- Routes come from the `#[AdminDashboard]` attribute, the `#[AdminRoute]`
  attributes and the route loader declared in `config/routes/easyadmin.yaml`.
  With a dashboard route named `admin`, CRUD routes are named
  `admin_<entity>_<action>` (for example `admin_product_index`).

## Workflow

1. Check whether a dashboard exists: `grep -rl AbstractDashboardController src/`.
2. Scaffold with the makers and then edit the generated classes: `php bin/console make:admin:dashboard`
   and `php bin/console make:admin:crud "App\Entity\Product"`. The CRUD maker
   leaves `configureFields()` commented out and adds no `@extends` PHPDoc: add both.
3. Register every CRUD controller in the dashboard's `configureMenuItems()`.
4. Before writing a method you have not seen in this skill, verify that it
   exists in `references/api.md` or in the source:
   `grep -rn 'function <name>' vendor/easycorp/easyadmin-bundle/src/Config/ vendor/easycorp/easyadmin-bundle/src/Field/`.
5. After adding a dashboard, a CRUD controller or an `#[AdminRoute]`, run
   `php bin/console cache:clear` and `php bin/console debug:router` to confirm
   the routes exist before linking to them.

## Legacy: EasyAdmin 4 code

Code and tutorials written for 4.x use names that no longer exist:
`MenuItem::linkToCrud()`, `#[Route]` on the dashboard `index()`,
`#[AdminCrud]`, `#[AdminAction]`, `displayAs*()`, `FormField::addPanel()`,
the `ea` Twig global, `getReferrer()` and URLs with `?crudAction=...`. The
replacement of each one is in `references/traps.md` and the full explanation
in `vendor/easycorp/easyadmin-bundle/UPGRADE.md`. `linkToCrudAction()` itself
still exists: 4.x code that uses it compiles and fails at render time until
the target method gets `#[AdminRoute]`.

## Project conventions

If this repository's `AGENTS.md` or `CLAUDE.md` has a section titled
`## EasyAdmin conventions`, apply it on top of these rules.

## What to read, by task

The `doc/` paths below are relative to `vendor/easycorp/easyadmin-bundle/`.
The same pages are online at `https://symfony.com/bundles/EasyAdminBundle/current/<page>.html`.

| Task | Read |
|---|---|
| Dashboard, main menu, user menu, locales, dark mode | `doc/dashboards.rst` |
| CRUD options: labels, sorting, search, pagination, URLs | `doc/crud.rst` |
| Which field class to use, form layout (tabs, fieldsets, columns), custom fields | `doc/fields.rst` |
| Options of one field | `doc/fields/<FieldName>.rst` |
| Actions, batch actions, action permissions, admin routes | `doc/actions.rst` |
| Filters | `doc/filters.rst` |
| Roles, voters, entity permissions, impersonation, expressions | `doc/security.rst` |
| Functional tests | `doc/tests.rst` |
| Theme, CSS variables, template overrides, icons, custom pages | `doc/design.rst` |
| Twig components (`<twig:ea:*>`) and their props | `doc/components.rst` |
| Events and entity lifecycle | `doc/events.rst` |
| Upgrading a backend to a newer EasyAdmin version | `vendor/easycorp/easyadmin-bundle/UPGRADE-AI.md`: follow every `<upgrade-prompt>` block newer than the old version, oldest first |

## Dashboard and menu

- The dashboard class carries
  `#[AdminDashboard(routePath: '/admin', routeName: 'admin')]` and both
  arguments are required. Without it, route generation throws and no admin
  route exists. Do not add a Symfony `#[Route]` to `index()`: no other way of
  configuring the dashboard route works.
- The project needs `config/routes/easyadmin.yaml` with `resource: .` and
  `type: easyadmin.routes`. Symfony Flex creates it; without Flex, create it
  by hand.
- Link CRUD controllers with
  `MenuItem::linkTo(ProductCrudController::class, 'Products', 'fa fa-box')`:
  controller class first, then label, then icon. `MenuItem::linkToCrud()` was
  removed in 5.0.
- The other factories put the label first:
  `MenuItem::linkToRoute('Reports', 'fa fa-chart-bar', 'app_reports', ['year' => 2026])`,
  `linkToUrl('Website', 'fa fa-globe', 'https://example.com')`,
  `linkToDashboard('Home', 'fa fa-home')`, `linkToLogout(...)`,
  `linkToExitImpersonation(...)`, `section('Catalog')` and
  `subMenu('Blog', 'fa fa-book')->setSubItems([...])`. There are no other
  factories, and the parent of a submenu links to nothing.
- `linkToRoute()` to a Symfony route that does not exist renders a menu that
  looks fine and fails with `RouteNotFoundException` when clicked. Link only to
  routes that exist or that you create in the same change; never guess route
  names.
- `index()` belongs to the dashboard interface: do not add arguments to it.
  Inject services through the constructor. To open a CRUD page instead of a
  dashboard, redirect from it:
  `return $this->redirectToRoute('admin_product_index');`.

## CRUD controller

- Declare `public static function getEntityFqcn(): string` (the base class
  does not) and add `/** @extends AbstractCrudController<Product> */` above
  the class, otherwise PHPStan reports a missing generic type.
- Overrides must keep the interface signatures: `createEntity(string $entityFqcn): ?object`
  (overrides may keep `: object`),
  `persistEntity(EntityManagerInterface $entityManager, object $entityInstance): void`,
  `updateEntity(...)`, `deleteEntity(...)`, and
  `createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder`.
- In `createIndexQueryBuilder()`, call `parent::createIndexQueryBuilder(...)`
  and use the literal root alias `entity` (`->andWhere('entity.owner = :user')`).
  Global Doctrine filters hide rows silently.
- Link to admin pages like to any other Symfony route: `$this->redirectToRoute('admin_product_detail', ['entityId' => $id])`
  in PHP, `path('admin_product_edit', {entityId: post.id})` in Twig. Reserve
  `AdminUrlGeneratorInterface` (`$this->container->get(AdminUrlGeneratorInterface::class)`
  inside controllers) for URLs built dynamically:
  `->setController(ProductCrudController::class)->setAction(Action::DETAIL)->setEntityId($id)->generateUrl()`.
  `setId()` is not on the interface; use `setEntityId()`. With a controller and
  no action, the URL points to `index`.
- Route names join controller and action names with underscores, so an entity
  whose name is a prefix of another can produce duplicate route names; the
  exception names both controllers.

## Fields

- Use the explicit field classes from `EasyCorp\Bundle\EasyAdminBundle\Field\`
  with their static constructor (`TextField::new('name', 'Name')`), not the
  generic `Field::new()`. The valid options of a field are the public methods
  of its class plus those of `Field\FieldTrait` (`setLabel()`, `setHelp()`,
  `setColumns()`, `setRequired()`, `setFormTypeOption()`, `formatValue()`...),
  all listed in `references/api.md`. Never invent an option.
- The page-visibility methods are exactly ten: `hideOnIndex()`,
  `hideOnDetail()`, `hideOnForm()`, `hideWhenCreating()`,
  `hideWhenUpdating()`, `onlyOnIndex()`, `onlyOnDetail()`, `onlyOnForms()`,
  `onlyWhenCreating()`, `onlyWhenUpdating()`. Note `hideOnForm` (singular) and
  `onlyOnForms` (plural).
- `onlyOn*()` replaces the whole page list: "show the id on index and detail"
  is `IdField::new('id')->hideOnForm()`, not `->onlyOnIndex()`.
- `MoneyField::new('price')` has no `currency` argument: call
  `->setCurrency('EUR')` or `->setCurrencyPropertyPath('currency')`, and
  `->setStoredAsCents()` when the database stores integers (it has no effect
  with `->useMoneyObject()`). `Crud::setCurrency('EUR')` in the dashboard sets
  the default for all money fields. Without any currency the page throws; without
  that default, the property of the path cannot be null on the `new` page.
- Form layout uses the static methods `FormField::addTab('Details')`,
  `FormField::addFieldset('Pricing')`, `FormField::addColumn(6)` and
  `FormField::addRow()`. `FormField::addPanel()` was removed in 5.0. The first
  argument of `addColumn()` is the column width, not a label.
- `ChoiceField`: `setChoices(['Draft' => 'draft'])`,
  `renderAsBadges(['draft' => 'warning', 'published' => 'success'])` (types:
  success, warning, danger, info, primary, secondary, light, dark),
  `renderExpanded()`, `allowMultipleChoices()`. Its `autocomplete()` takes no
  arguments. `setBadgeVariant('dot')` overrides `Crud::setBadgeVariant()` for
  this field only.
- `AssociationField`: `autocomplete()` requires a CRUD controller for the
  related entity; `setCrudController(CategoryCrudController::class)`;
  `setQueryBuilder(fn (QueryBuilder $qb) => $qb->andWhere('entity.active = true'))`
  takes a `\Closure`; `setPreferredChoices()` does not work together with
  `autocomplete()`.
- `ImageField` and `FileField`: `setBasePath('uploads/images')`,
  `setUploadDir('public/uploads/images')`,
  `setUploadedFileNamePattern('[randomhash].[extension]')`. The flags are
  `isDeletable()`, `isViewable()`, `isDownloadable()` (no `setDeletable()`),
  and the validation methods are `maxSize()` and `mimeTypes()` without a
  `set` prefix. `[day]`, `[month]` and `[year]` are deprecated placeholders;
  use `[DD]`, `[MM]`, `[YYYY]`.
- Setters of numbers, dates and associations edited in forms must accept `null`:
  Symfony calls them with `null` when the field is empty, before validation.
- Similar names differ across fields: `setNumDecimals()` (Number, Money,
  Percent) versus `setNumOfRows()` (Textarea, TextEditor, CodeEditor);
  `setStoredAsCents()` (Money), `setStoredAsFractional()` (Percent),
  `setStoredAsString()` (Number). More in `references/traps.md`.

## Actions and permissions

- A custom CRUD action is a public method with the full attribute
  `#[AdminRoute('/{id}/publish', name: 'publish', options: ['methods' => ['POST']])]`,
  linked with `Action::new('publish', 'Publish', 'fa fa-check')->linkToCrudAction('publish')`
  and added with `$actions->add(Crud::PAGE_INDEX, $publish)`. Without the
  attribute, rendering the page throws
  `is missing the #[AdminRoute] attribute`.
- `#[AdminRoute]` accepts only `path`, `name`, `options`, `allowedDashboards`
  and `deniedDashboards`. There is no `methods` argument: HTTP methods,
  requirements and defaults go inside `options`. Allowed methods are GET,
  POST, PUT, PATCH, DELETE and HEAD; the default is GET and POST.
- `{id}` (or `{entityId}`) in the path is what makes a custom action an
  entity action: the route carries the entity id and Symfony injects the typed
  entity (`public function publish(Product $product)`). Without the
  placeholder the method cannot receive the entity. With `{entityId}`, add
  `#[MapEntity(id: 'entityId')]` to the argument or use the mapped form
  `{entityId:product.id}`. Only when a typed
  argument is impossible, inject `AdminContext $context` and read
  `$context->getEntity()->getInstance()`, which is nullable and untyped.
- Batch actions also need `#[AdminRoute('/approve', name: 'approve', options: ['methods' => ['POST']])]`
  on the method, receive `BatchActionDto $batchActionDto`
  (`getEntityIds()`, `getEntityFqcn()`, `getCsrfToken()`), are created with
  `Action::new('approve')->linkToCrudAction('approve')->createAsBatchAction()`
  and are added with `$actions->addBatchAction($approve)`; they exist only on
  the index page.
- EasyAdmin adds no CSRF token to a custom action rendered with
  `->renderAsForm()`: the `<form method="POST">` holds only the button. Only
  the built-in delete action (`ea-delete-<controllerFqcn>`), batch actions and
  the boolean toggle carry tokens. Never validate a token you did not put
  there. To protect a custom action, add the token to the URL with
  `->linkToRoute('app_publish', fn (Product $product) => ['id' => $product->getId(), 'token' => ...])`
  (the closure receives the entity) and check it with
  `$this->isCsrfTokenValid('publish'.$product->getId(), $request->query->get('token'))`.
  Full recipe in `references/patterns.md`.
- Permissions belong to the `Actions` collection, not to `Action`:
  `$actions->setPermission('publish', 'ROLE_EDITOR')` and
  `$actions->setPermission(Action::DELETE, 'ROLE_ADMIN')`.
  `Action::setPermission()` does not exist. Both accept a string role or a
  Symfony `Expression`.
- Rendering methods are `renderAsLink()`, `renderAsButton()` and
  `renderAsForm()`; the `displayAs*()` names were removed in 5.0. Style them
  with `asPrimaryAction()`, `asDangerAction()` (also Success, Warning, Info)
  or `asTextLink()`, and add `askConfirmation()` for a confirmation modal.
- `setCssClass()` drops the default `.btn-*` and `.action-<name>` classes (and
  with them the selectors used by the test helpers), `addCssClass()` keeps
  them; `displayIf()` on a global action receives no entity; removing or
  disabling `Action::DELETE` also removes `Action::BATCH_DELETE`.
- `autocomplete` and `renderFilters` are built-in action names: do not use
  them for custom actions.

## Filters

- `configureFilters(Filters $filters)` adds either a property name
  (`->add('category')`) or a filter object (`->add(EntityFilter::new('category')->canSelectMultiple())`).
  By property name, EasyAdmin picks the filter class from the Doctrine type
  (`EntityFilter` for associations, `TextFilter` as the fallback), also for
  nested paths (`->add('author.name')`).
- Filter options have no `set` prefix: `canSelectMultiple()`,
  `renderExpanded()`, `includeOnly()`, `remove()`, `preferredChoices()` and
  `EntityFilter::autocomplete()`; `ChoiceFilter` needs `setChoices()`.

## Security

- `Crud::setEntityPermission('ROLE_EDITOR')` is evaluated per entity as
  `is_granted($permission, $entity)`: the index page hides the rows the user
  cannot see, and the detail, edit, new, delete and batch delete actions throw
  `InsufficientEntityPermissionException`. Custom entity actions requested with
  the ID of a denied entity throw `ForbiddenActionException`. It does not
  restrict the index page itself.
- Action permissions and `disable()` are checked per action, on the button and on the URL.
  `setPermission(Action::INDEX, 'ROLE_ADMIN')` blocks index, autocomplete and filters, not detail, edit, new or delete.
  A custom action URL (`linkToCrudAction()`, or `linkToRoute()` to an admin route of the same CRUD controller)
  throws `ForbiddenActionException` unless one action linked to it is enabled and granted: no check needed in the method.
  `linkToUrl()` and other routes only lose the button: protect them, or a whole CRUD controller,
  with `security.access_control` or `#[IsGranted('ROLE_ADMIN')]`.
- `MenuItem::setPermission()` only hides the menu item; the linked pages stay
  reachable unless their actions are protected too.
- Field-level access: `IntegerField::new('sales')->setPermission('ROLE_ADMIN')`
  hides the field on every page for other users. On `FormField::addTab()`,
  `addColumn()` or `addFieldset()` it also hides the fields inside them.
  Every `setPermission()` accepts a `new Expression('"ROLE_EDITOR" in role_names')`
  besides a role string.

## Functional tests

- Extend `EasyCorp\Bundle\EasyAdminBundle\Test\AbstractCrudTestCase` and
  implement the two `protected` abstract methods `getControllerFqcn()` and
  `getDashboardFqcn()`. `parent::setUp()` creates `$this->client`,
  `$this->entityManager` and `$this->adminUrlGenerator`: do not call
  `static::createClient()` again and do not redeclare those properties.
- Build URLs with the `protected` helpers (`generateIndexUrl()`,
  `generateEditFormUrl($id)`, `getCrudUrl('publish', $id)` for custom actions)
  and never hardcode paths. `assertIndexEntityActionExists('publish', $entityId)`
  requires the entity id. The other helpers are in the `Test\Trait\*` sections
  of `references/api.md`.
- The base class does not log anyone in and loads no fixtures: log in with
  `$this->client->loginUser($user)` and create data through
  `$this->entityManager` before requesting pages.

## Templates, design and events

- The `ea` Twig global was removed; call the `ea()` function, which returns
  `null` outside the admin. `ea_url()` returns the URL generator.
- Override page templates with `Crud::overrideTemplate('crud/index', 'admin/product/index.html.twig')`
  and field templates with `->setTemplatePath()`. The `new` and `edit` pages render form fields
  through Symfony form themes (`Crud::addFormTheme()`), not through field templates.
- Backend CSS lives in cascade layers (`vendor`, `ea`, `ea-overrides`), so
  unlayered custom CSS wins without `!important`. Override design tokens on
  `:root, .ea-dark-scheme`, not only on `:root`.
- Custom pages extend `@EasyAdmin/page/content.html.twig`, not `@EasyAdmin/layout.html.twig`: only the former styles the
  HTML of the `main` block (headings, lists, tables, blue links). Elsewhere, add the `ea-prose` class (`ea-not-prose` opts out).
  Don't write CSS for those elements: unlayered CSS beats these styles.
- Use the shipped Twig components in custom templates instead of raw
  Bootstrap markup (`<twig:ea:Button>`, `<twig:ea:Badge>`, `<twig:ea:Alert>`,
  `<twig:ea:Icon>`, `<twig:ea:Modal>` and the others in `doc/components.rst`).
  Badges take `color="success"` and `variant="light|solid|outline|dot"`;
  buttons take `color="primary"` and `variant="solid|outline|light|ghost|link"`
  (never a color in `variant`). Icon names are FontAwesome 6 (`fa fa-box`).
- Lifecycle hooks: override `persistEntity()`, `updateEntity()`,
  `deleteEntity()` or `createEntity()` in the controller, or subscribe by
  class name to the events in `vendor/easycorp/easyadmin-bundle/src/Event/`
  (`BeforeEntityPersistedEvent`, `BeforeCrudActionEvent`...). The `*CrudActionEvent`, `*EntityDeletedEvent`,
  `AfterEntityPersistedEvent` and `AfterEntityUpdatedEvent` events can return a `Response`.
