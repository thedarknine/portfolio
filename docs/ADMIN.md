# Admin guide

How the back office at `/backstage` is built, and why. This guide grows with the admin: each section records a
decision once it is made.

- [EasyAdmin](#easyadmin)
- [Access and authentication](#access-and-authentication)
- [Two-factor page](#two-factor-page)
- [Theme](#theme)
- [Notifications](#notifications)
- [Custom pages](#custom-pages)
- [Entity conventions](#entity-conventions)
- [Adding a CRUD](#adding-a-crud)

## EasyAdmin

The admin runs on **EasyAdmin 5**, reinstalled from scratch in November 2026 to rebuild the back office step by
step.

- The EasyAdmin skill for AI agents lives in `.claude/skills/easyadmin/`. It is installed by
  `bin/console easyadmin:ai:install` and matches the installed version: run `easyadmin:ai:update` after each
  EasyAdmin update. The pointer to the skill is in `AGENTS.md`.
- In dev, the **UI Kit** at `/backstage/_ea_ui_kit` lists the components, colours and variants of the bundle. It
  only exists in debug mode.

## Access and authentication

Everything under `/backstage` requires `ROLE_ADMIN` (`access_control` in `config/packages/security.yaml`).

The login flow is: `/login` (form login with CSRF, 5 attempts a minute), then the code of the authenticator app on
`/2fa` (SchebTwoFactorBundle, Google Authenticator / TOTP), then the dashboard.

| Rule | Why |
| --- | --- |
| `^/logout` → `PUBLIC_ACCESS` | Lets you log out during the 2FA step |
| `^/2fa` → `IS_AUTHENTICATED_2FA_IN_PROGRESS` | The code form (and `/2fa_check`) only exists during the 2FA step |
| `two_factor.always_use_default_target_path: true` | After the 2FA, always land on the dashboard. Without it, opening `/2fa` while logged out saved `/2fa` as the target page, and the user ended on an access-denied error once logged in. The trade-off: a direct link to an admin page also lands on the dashboard. |

The user needs `ROLE_ADMIN` in the `roles` column: `User::getRoles()` only adds `ROLE_USER`.

## Two-factor page

`ProfileController` serves the « Double authentification » page (`admin_profile`, `/backstage/profile`), linked
from the user menu.

- **Displaying the page never writes to the database.** When there is no secret yet, a « Générer ma clé » form
  (POST, CSRF) creates it.
- **The secret is hidden by default.** It is shown only in the response to a form that checks the current password
  (POST, CSRF), and is not kept anywhere: reloading the page hides it again. The response is sent with
  `Cache-Control: no-store`.
- The issuer shown on the page is **Nine Labs**, the `server_name` of `config/packages/scheb_2fa.yaml`: keep both in
  sync.

## Theme

The look is set with the `Theme` API in `DashboardController::configureDashboard()` (grays, primary colour, radius,
default dark scheme), and completed in `assets/styles/admin.css`.

- `primaryColor()` also takes a hexadecimal colour, with a second value for the dark scheme, so the brand colours
  can be used directly.
- **Fonts are self-hosted.** `Theme::font('Figtree')` would load the font from Bunny Fonts, an outside website.
  Instead, `admin.css` imports `fonts.css` (files in `assets/fonts/`) and overrides `--font-family-sans-serif` and
  `--font-family-monospace`. Those variables are set on `:root, .ea-dark-scheme`: on `:root` alone, the dark scheme
  ignores them.

`admin.css` and `assets/scripts/admin.js` are loaded by `DashboardController::configureAssets()`.

## Notifications

Flash messages are shown as toasts in the top-right corner instead of above the content, so they no longer push the
page down. EasyAdmin renders them in `#flash-messages`: `admin.css` takes that block out of the flow, without
overriding the template.

`admin.js` closes success and info messages after 5 seconds (the countdown pauses on hover). Warnings and errors
stay until they are closed.

## Custom pages

A page of the admin that is not a CRUD page (the dashboard, the 2FA page):

- extends `@EasyAdmin/page/content.html.twig` and fills its blocks: `page_title` (browser tab), `content_title`
  (heading of the page) and `main` (content). Do not override `content`: it replaces the header and loses the
  styles EasyAdmin applies to `main`. In the rendered page, that block is `<section id="main">`, not a `<main>`
  element: target `#main` in tests.
- needs the **admin context**: it must be reached through the dashboard URL (`?routeName=…`), otherwise `ea` is
  `null` and the layout fails (« Impossible to access an attribute ("i18n") on a null variable »). Link it with
  `MenuItem::linkToRoute()` in the menu, `ea_url().setRoute('…')` in Twig (forms included), and
  `AdminUrlGenerator::setDashboard(DashboardController::class)->setRoute('…')` for a redirect in PHP.
- receives its route parameters as **request attributes** when reached through `?routeName=`, not in the query
  string.

The dashboard itself is rendered by `DashboardController::index()`, which returns
`$this->render('admin/dashboard.html.twig')` instead of the default welcome page.

## Entity conventions

Decisions that shape the fields of every CRUD:

- **One visibility concept: `PublishableTrait`.** An entity shown or hidden on the site uses the `published` flag
  (`isPublished()` / `setPublished()`), and the site only queries published rows. `Skill::$display` and
  `SkillType::$deleted` were replaced by it (migration `Version20261116184447`, which renames `display` and inverts
  `deleted`). Booleans that only change the layout (`inHeader`, `inHero`, `fullWidth`) are not visibility flags.
- **No soft delete.** What has to go is really deleted, instead of being flagged as archived.
- **New entities are unpublished by default** (`published` defaults to `false`): a CRUD of a publishable entity must
  show the `published` field, otherwise an entity created in the admin can never appear on the site.
- **A logo is required.** `LogoableTrait::$logo` is a non-nullable column with `#[Assert\NotBlank]`, so a missing
  logo shows a form error instead of a database error. It is a file name under `public/images/<folder>/`.

## Adding a CRUD

The first CRUD controllers (arcade categories, creation types, skill types, skills) set the pattern.

### Settings shared by every CRUD

`DashboardController::configureCrud()` and `configureActions()` build the defaults that every CRUD controller
receives as the `$crud` and `$actions` arguments of its own methods (`AdminContextFactory` and `ActionFactory` in the
bundle). Settings shared by all the CRUD controllers live there, not in a base class:

- `showEntityActionsInlined()`;
- the « Annuler » action on the edit and new pages (`asWarningAction()`: `setCssClass()` would drop the default
  classes of the button).

A CRUD controller always starts from the `$crud` and `$actions` it receives, never from `Crud::new()` or
`Actions::new()`, otherwise it loses these defaults.

Only settings valid for **every** entity go there. `setDefaultSort()` is not validated by EasyAdmin: a sort on
`position` in the dashboard would break the list of every entity without that property. Sorting stays in each CRUD.

### Steps

1. Generate the controller with the maker: `bin/console make:admin:crud "App\Entity\ArcadeType"`.
2. Complete what the maker leaves out:
   - `declare(strict_types=1)` and the file header;
   - the `@extends AbstractCrudController<ArcadeType>` PHPDoc, required by PHPStan;
   - `#[\Override]` on the overridden methods;
   - `configureFields()`, generated as a comment with fields that do not match the entity. Without it, EasyAdmin
     shows every property, `createdAt` and `updatedAt` included.
3. Add a field for every required property of the entity: `slug` is `NotBlank` and unique, so creating an entity
   without it fails.
4. Add the menu entry in `DashboardController::configureMenuItems()` with `MenuItem::linkTo()`.
5. Check the routes with `bin/console debug:router`, then the list, new, edit and delete pages in the browser.
6. Add a test (below), then run `task qa`.

### Testing a CRUD

CRUD tests extend `tests/Integration/Controller/Admin/AdminCrudTestCase`, which extends EasyAdmin's
`AbstractCrudTestCase`, logs an administrator in and returns the dashboard. A test only declares its controller:

```php
/**
 * @extends AdminCrudTestCase<ArcadeTypeCrudController>
 */
final class ArcadeTypeCrudControllerTest extends AdminCrudTestCase
{
    #[\Override]
    protected function getControllerFqcn(): string
    {
        return ArcadeTypeCrudController::class;
    }
}
```

Each CRUD test checks three things:

- the list: `generateIndexUrl()`, then `assertIndexColumnExists()` / `assertIndexColumnNotExists()`;
- the form: `generateNewFormUrl()`, then `assertFormFieldExists()` / `assertFormFieldNotExists()`;
- a real creation: fill `$this->getEntityFormSelector()` with fields named after the entity
  (`ArcadeType[name]`), submit, assert the redirect and find the entity in the database.
- for a required field or a relation, a rejected submission: the form is shown again with a **422** status
  (`CrudResponseListener`) and nothing is saved.

Things to know:

- **The test database contains the test fixtures** (`test:prepare` loads them); DAMA only rolls back what each test
  adds. Create the data a test relies on in the test itself instead of depending on the fixtures.
- **A relation is filled with the id** of the related entity (`'Skill[skillType]' => (string) $type->getId()`).
- **An empty select must be sent explicitly.** Like a browser, the crawler sends the first option of a select left
  unfilled. To send an empty value, call `disableValidation()` on the crawler form, then set it to `''`.

The helpers are listed in `.claude/skills/easyadmin/references/api.md` (`Test\Trait\*` sections).
