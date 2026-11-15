# Admin guide

How the back office at `/backstage` is built, and why. This guide grows with the admin: each section records a
decision once it is made.

- [EasyAdmin](#easyadmin)
- [Access and authentication](#access-and-authentication)
- [Two-factor page](#two-factor-page)
- [Theme](#theme)
- [Notifications](#notifications)
- [Custom pages](#custom-pages)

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
