# Upgrading

## Table of contents

- [Unreleased](#unreleased)
- [To 1.9.3](#to-193)
- [To 1.9.2](#to-192)
- [To 1.9.1](#to-191)
- [To 1.9.0](#to-190)
- [To 1.8.0](#to-180)
- [To 1.7.1](#to-171)
- [To 1.7.0](#to-170)
- [To 1.6.1](#to-161)
- [To 1.6.0](#to-160)
- [To 1.5.0](#to-150)
- [To 1.4.3](#to-143)
- [To 1.4.2](#to-142)
- [To 1.4.1](#to-141)
- [To 1.4.0](#to-140)
- [To 1.3.9](#to-139)
- [From 1.3.7 to 1.3.8](#from-137-to-138)
- [From 1.3.6 to 1.3.7](#from-136-to-137)
- [From 1.3.5 to 1.3.6](#from-135-to-136)
- [1.3.5 (Flex recipe files)](#135-flex-recipe-files)
- [1.3.4 (Flex recipe)](#134-flex-recipe)
- [1.3.3 (composer audit CI)](#133-composer-audit-ci)
- [1.3.2 (Symfony 8 demos / Hot Reload 1.4)](#132-symfony-8-demos--hot-reload-14)
- [1.3.1](#131)
- [1.3.0](#130)
- [1.2.4](#124)
- [1.2.3](#123)
- [1.2.2](#122)
- [1.2.1](#121)
- [1.2.0](#120)
  - [Optional — configure merge timeout](#optional--configure-merge-timeout)
- [1.1.0](#110)
  - [Symfony 7.x / 8.x (recommended)](#symfony-7x--8x-recommended)
  - [Symfony 6.4](#symfony-64)
- [1.0.5](#105)
- [1.0.4](#104)
- [1.0.3](#103)
- [1.0.2](#102)
- [1.0.1](#101)
- [1.0.0](#100)
- [0.1.3](#013)
- [0.1.2](#012)
- [0.1.1](#011)
- [0.1.0](#010)
- [From pre-release snapshots](#from-pre-release-snapshots)

## Unreleased

## To 1.9.3

From **1.9.2**:

```bash
composer update nowo-tech/word-template-bundle
```

From **1.9.2**. Nothing to do when `path_allowlist_required` is unset, a literal or a `%parameter%` that holds a literal.

**`path_allowlist_required` as an environment variable** (`%env(bool:NAME)%`), directly or through a parameter: the build now stops
with `"nowo_word_template.path_allowlist_required" must be a literal true or false`. Until now the option had no effect with a
variable: an empty `allowed_roots` was accepted, and templates, images and output could use any directory. Write `true` or `false`,
in `when@<env>` or `config/packages/<env>/` if you need it per environment. With `true`, `allowed_roots` needs at least one
directory. **A file outside those directories is refused at run time:** list the directories that your application uses before you
deploy.

## To 1.9.2

From **1.9.1**:

```bash
composer update nowo-tech/word-template-bundle
```

## To 1.9.1

From **1.9.0**:

```bash
composer update nowo-tech/word-template-bundle
```

No code or configuration change is required. A `TableRows` whose row variable sat inside a false conditional block used to throw `Can not clone row…`; it is now skipped (debug log). Hosts that relied on that exception to detect a hidden table must check the block themselves.

## To 1.9.0

No code or configuration change is required. Only templates processed with `conditional_expressions.enabled: true` are affected:

- A paragraph holding `${#else}` or `${#elseif …}` inside an expression block (closed by a nameless `${#endif}`) is now a branch marker instead of literal text.
- The same paragraph inside a **named** block (`${#endif name}`), a loop body or outside any block is now a layout error: with `on_error: exception` the merge throws `ConditionalExpressionException`; with `hide` / `keep` the marker stays as text and a warning is logged. Run `lintConditionalExpressions()` over stored templates to find them.
- `listVariables()` no longer returns `#else` / `#elseif …` entries.
- If authors must type `${#else}` literally, change `conditional_else_opening` / `conditional_elseif_opening`.

## To 1.8.0

From **1.7.1**:

```bash
composer update nowo-tech/word-template-bundle
```

- **Expression conditionals — opt-in, no action required.** Nothing changes unless you set
  `nowo_word_template.conditional_expressions.enabled: true`. Then `${#if <expression>}` … `${#endif}` (nameless end
  marker) is evaluated in the template; named blocks keep working as before. Read
  [USAGE.md — Expression conditionals](USAGE.md#expression-conditionals) and validate existing templates first with
  `lintConditionalExpressions()` — a stray `${#endif}` or an unclosed non-name `${#if …}` is reported as an error in the
  default `on_error: exception` mode.
- **Loops — opt-in, no action required.** `${#for item in items}` … `${#endfor}` is only expanded with
  `nowo_word_template.loops.enabled: true`; see [USAGE.md — Loops](USAGE.md#loops). `TableRows` keeps working unchanged.
- **Placeholder values are inert (security).** A value that contains `${…}` (or a `$` next to a value starting with `{`)
  is printed as typed; before 1.8 it could be replaced by another context value depending on the key order. Every `$`
  in a value is written as the character reference `&#36;` (Word shows `$`). `HtmlContent` and images are now inserted
  after the scalar placeholders, so a `${key}` typed inside `HtmlContent` stays literal. Characters that are invalid in XML (`\x00`–`\x1F`
  except tab and line breaks) are dropped instead of producing a corrupt document. No action required unless you relied
  on a value expanding into another placeholder.
- **New dependencies** pulled in automatically: `symfony/expression-language`, `symfony/cache`, `symfony/clock`.
- **Context values** — backed enums, pure enums and `DateTimeInterface` are now accepted (value / case name /
  `'Y-m-d'`) instead of throwing `InvalidContextValueException`. If you relied on that exception, convert the values
  yourself before calling `process()`; if you want another date format in a placeholder, pass a formatted string.
- `listVariables()` no longer returns `#endif` for a nameless `${#endif}` marker.
- If you subclass `WordTemplateProcessor`, its constructor gained three optional trailing parameters
  (`$conditionalExpressionsEnabled`, `$conditionalExpressionsOnError`, `$conditionalExpressionEvaluator`) plus the
  loop parameters (`$loopsEnabled`, `$loopMaxIterations`, `$loopMaxTotalIterations`, `$loopForOpening`, `$loopForClosing`,
  `$loopEndforOpening`, `$loopEndforClosing`).

- Named conditionals are unchanged. If your templates rely on
  `ConditionalBlock`, read [USAGE.md — Conditionals by data type](USAGE.md#conditionals-by-data-type): it documents that a
  block without a `ConditionalBlock` in the context is left in the output as literal text and that a marker sharing its
  paragraph with other text is not (fully) supported — check your templates with `listConditionalBlocks()`.

## To 1.7.1

- No code change needed. If you pass user-supplied HTML as `HtmlContent`, upgrade: earlier versions let entity-encoded
  `<img>` tags fetch remote URLs or local files. `phpoffice/phpword` must be 1.4 or later.

## To 1.7.0

- **Logging (no action required).** `WordTemplateProcessor` now logs to the host `logger` service (Monolog channel
  `word_template`): one `info` record per merge plus warnings/errors on rejected paths, dropped HTML images, timeouts and
  failures. To silence or route them, configure a Monolog handler for the `word_template` channel (example in
  [CONFIGURATION.md](CONFIGURATION.md#logging)). Code that builds the processor by hand can pass `logger:` (optional,
  last constructor argument); existing positional/named calls keep working.
- `psr/log` is now a direct requirement (`^1.1 || ^2.0 || ^3.0`); every Symfony 7.4/8 app already ships it.

## To 1.6.1

No action needed: temporary outputs are created `0600`.

## To 1.6.0

From **1.5.0** — symfony/yaml required at runtime, Symfony >=7.4.

```bash
composer update nowo-tech/word-template-bundle
```

- **Symfony 7.4+** is now required (was 7.0+); 8.x unchanged. `symfony/yaml` is now a runtime dependency.

## To 1.5.0

From **1.4.3** — security - HtmlContent images filtered before PHPWord (no SSRF / local file read / temp leak).

```bash
composer update nowo-tech/word-template-bundle
```

- `<img>` tags in `HtmlContent` pointing to remote URLs or stream wrappers are now removed; local paths are only kept when `allowed_roots` is configured. Use `data:` images (up to the new `html_image_max_bytes`, default 5 MiB) or `ImageSource` instead.
- `listVariables()` now honours custom conditional delimiters.

## To 1.4.3

From **1.4.2** — dependency refresh and repository maintenance.

```bash
composer update nowo-tech/word-template-bundle
```

- No breaking changes. No application upgrade steps.

## To 1.4.2

From **1.4.1** — require-dev / demo dependency refresh only. **No breaking changes. No application upgrade steps.**

```bash
composer update nowo-tech/word-template-bundle
```

## To 1.4.1

From **1.4.0** — CI/tests/style only. **No application upgrade steps.**

```bash
composer update nowo-tech/word-template-bundle
```

## To 1.4.0

From **1.3.9** — path allowlist.

```bash
composer update nowo-tech/word-template-bundle
php bin/console cache:clear
```

- Configure `allowed_roots` for template/output paths. With Flex `when@prod`, `path_allowlist_required: true` rejects an empty allowlist.

## To 1.3.9

From **1.3.8** — REQ-CS-008 Igor FrankenPHP worker audit (igor-php require-dev, igor.json, make igor).

```bash
composer update nowo-tech/word-template-bundle
php bin/console cache:clear
```

- No application upgrade steps for require-dev Igor tooling (REQ-CS-008). Consumers do not pull `igor-php/igor-php` transitively.

## From 1.3.7 to 1.3.8

**Fixed:** PHPWord `Html` static state is isolated per `process()` call; temporary template copies are deleted on every path. **No API or config changes.**

A `<style>` element inside an `HtmlContent` value now only applies within the same `process()` call (later `HtmlContent` values of that merge still see it). It no longer leaks into later merges in the same PHP process, and CSS the application parsed with PHPWord's `Html` outside the bundle is not applied inside `process()` (it is restored afterwards). If you relied on a stylesheet from a previous merge, include the `<style>` block in the `HtmlContent` of each merge or use inline `style="..."` attributes.

```bash
composer require nowo-tech/word-template-bundle:^1.3.8
```

See [FRANKENPHP-WORKER-AUDIT.md](FRANKENPHP-WORKER-AUDIT.md).

## From 1.3.6 to 1.3.7

**Fixed:** scalar / `TableRows` merge values are XML-escaped during `process()` (PHPWord output escaping). **No API or config changes.**

If your application already escaped values before passing them to the processor (`htmlspecialchars` / `ENT_XML1`), remove that double-escaping to avoid `&amp;amp;` in the generated Word.

```bash
composer require nowo-tech/word-template-bundle:^1.3.7
```

## From 1.3.5 to 1.3.6

No breaking changes. **No application upgrade steps.**

```bash
composer update nowo-tech/word-template-bundle
```

## 1.3.5 (Flex recipe files)

Review recipe defaults (`timeout: 180`, prod `120`) after update.

```bash
composer update nowo-tech/word-template-bundle
```

## 1.3.4 (Flex recipe)

Review the new Flex recipe defaults (`timeout: 180`, prod `120`). Merge with existing `nowo_word_template` config if you already customize timeouts.

```bash
composer update nowo-tech/word-template-bundle
```

## 1.3.3 (composer audit CI)

No application upgrade steps.

```bash
composer update nowo-tech/word-template-bundle
```

## 1.3.2 (Symfony 8 demos / Hot Reload 1.4)

- **No application upgrade steps.** Demos only: Hot Reload Bundle `^1.4` (FrankenPHP Mercure/`hot_reload`, `dev`/`test`).

## 1.3.1

**Fixed:** Word-split `${#if …}` / `${#endif …}` markers (fragmented `<w:t>` runs) are healed before conditional discover/apply via `BrokenMacroNormalizer`. **No API or config changes.**

```bash
composer require nowo-tech/word-template-bundle:^1.3.1
```

Integrators: no application changes. Prefer pasting each conditional marker in one plain-text run; the heal covers common Word fragmentation. See [USAGE.md](USAGE.md).

## 1.3.0

**New API:** `listConditionalBlocks()`. **No config breaking changes.**

```bash
composer require nowo-tech/word-template-bundle:^1.3
```

```php
$blocks = $processor->listConditionalBlocks('/path/to/template.docx');
// e.g. ['annex', 'vip_section']
```

- `listVariables()` still returns paint placeholders (including those inside conditionals); it does **not** return block names.
- Custom implementations of `WordTemplateProcessorInterface` **must** implement `listConditionalBlocks()`.
- See [USAGE.md](USAGE.md).

## 1.2.4

**Documentation and tests only** (multi-table / multi-conditional USAGE examples). **No breaking API or config changes.**

```bash
composer require nowo-tech/word-template-bundle:^1.2.4
```

Integrators: no application changes. See [USAGE.md](USAGE.md) for Word + YAML + PHP examples of several independent `TableRows` and sibling / nested `ConditionalBlock`s in one `.docx`.

## 1.2.3

**Maintainer tooling, docs, and demo image only.** **No breaking API or config changes.**

```bash
composer require nowo-tech/word-template-bundle:^1.2.3
```

Integrators: no application changes. Demo contributors: Symfony 8 image is `dunglas/frankenphp:1-php8.5-alpine`; recreate the container after pull.

## 1.2.2

**Repository automation only** (Copilot instructions, semantic PR lint, stale bot). **No breaking API or config changes.**

```bash
composer require nowo-tech/word-template-bundle:^1.2.2
```

Integrators: no application changes.

## 1.2.1

**Tooling only** (require-dev PHPStan FrankenPHP rulesets). **No breaking API or config changes.**

```bash
composer require nowo-tech/word-template-bundle:^1.2.1
```

Integrators: no application changes. Bundle contributors: ensure `nowo-tech/phpstan-frankenphp` is installed so `composer phpstan` / `make phpstan` loads `ruleset-classic.neon` and `ruleset-worker.neon`.

## 1.2.0

**New feature:** configurable merge **`timeout`** (**REQ-RUNTIME-001**, FrankenPHP-safe). **No breaking API changes.**

```bash
composer require nowo-tech/word-template-bundle:^1.2
```

### Optional — configure merge timeout

New config key **`timeout`** (default **180** seconds). Existing apps need no code changes; the default applies automatically.

```yaml
nowo_word_template:
    timeout: '%env(int:PROCESS_TIMEOUT)%'   # PROCESS_TIMEOUT=180 in .env
```

On expiry, `process()` throws `Nowo\WordTemplateBundle\Exception\ProcessingTimedOutException`. Keep PHP `max_execution_time` and reverse-proxy write deadlines **above** this value under FrankenPHP — see [DEMO-FRANKENPHP.md](DEMO-FRANKENPHP.md) and [CONFIGURATION.md](CONFIGURATION.md).

## 1.1.0

**New feature:** `ConditionalBlock` for `${#if blockName}` … `${#endif blockName}` regions (nested blocks supported). **Platform change:** Symfony **6.4** is no longer supported — require PHP **8.2+** and Symfony **7.x** or **8.x**.

### Symfony 7.x / 8.x (recommended)

```bash
composer require nowo-tech/word-template-bundle:^1.1
```

**No breaking API changes** for existing integrations. Scalars, `TableRows`, `HtmlContent`, and `ImageSource` behave as in `1.0.x`.

**Optional — conditional blocks**

1. Add markers in Word (one marker per paragraph), e.g. `${#if optional_funding}` … `${#endif optional_funding}`.
2. Pass `ConditionalBlock` in the context:

```php
use Nowo\WordTemplateBundle\Model\ConditionalBlock;

'optional_funding' => new ConditionalBlock('optional_funding', $order->hasPublicFunding()),
```

3. If your templates use non-default delimiters, copy the new `conditional_*` keys from `src/Resources/config/nowo_word_template.yaml` (defaults match `${#if` / `${#endif`).

`listVariables()` now omits `#if` / `#endif` marker names; only data placeholders are returned.

**Inline “word A or B”** in a single paragraph is not a block conditional — compute a scalar in PHP (see demo `${client_tier_label}`).

### Symfony 6.4

Stay on **`1.0.x`** until you upgrade the framework:

```bash
composer require nowo-tech/word-template-bundle:^1.0.5
```

Then move to `^1.1` after Symfony 7 or 8.

## 1.0.5

Repository tooling and documentation only. **No application or configuration changes** when upgrading from `1.0.4`.

```bash
composer require nowo-tech/word-template-bundle:^1.0.5
```

Maintainers: run `make setup-hooks` once per clone (REQ-GIT-001).

## 1.0.4

Repository tooling only. **No application or configuration changes** when upgrading from `1.0.3`.

```bash
composer require nowo-tech/word-template-bundle:^1.0.4
```

## 1.0.3

Documentation and Spec Kit tooling only. **No application or configuration changes** when upgrading from `1.0.2`.

```bash
composer require nowo-tech/word-template-bundle:^1.0.3
```

Maintainers: see [`SPEC-KIT.md`](SPEC-KIT.md) for baseline specs and Cursor Agent workflow.

## 1.0.2

Patch release. **No configuration or interface changes.**

```bash
composer require nowo-tech/word-template-bundle:^1.0.2
```

`WordTemplateProcessor` is no longer `final` and exposes a `protected persistTemplate()` hook. You do not need to change application code unless you intentionally subclass the processor.

## 1.0.1

Bugfix release. **No configuration or API changes.**

If you saw *"WordTemplateProcessorInterface service or alias has been removed or inlined"* when calling `$container->get(WordTemplateProcessorInterface::class)`, upgrade:

```bash
composer require nowo-tech/word-template-bundle:^1.0.1
```

Prefer constructor injection when possible; both autowiring and explicit `$container->get(WordTemplateProcessorInterface::class)` work after this release.

## 1.0.0

First stable `1.x` release. **No breaking changes** compared to `0.1.3`.

```bash
composer require nowo-tech/word-template-bundle:^1.0
```

Public API now follows semver for `1.x`:

- `WordTemplateProcessorInterface` — `process()`, `listVariables()`
- Models — `HtmlContent`, `TableRows`, `ImageSource`
- Configuration — `nowo_word_template.macro_opening`, `nowo_word_template.macro_closing`
- Service — `Nowo\WordTemplateBundle\Processor\WordTemplateProcessorInterface` (public alias of `WordTemplateProcessor`; since **1.0.1** the interface id is also reachable via `$container->get()`)

If you pinned `^0.1`, you can move to `^1.0` without code changes.

## 0.1.3

New optional API: `WordTemplateProcessorInterface::listVariables(string $templatePath): array`. No configuration changes. Fully backward compatible with `0.1.2`.

If you previously called PHPWord `TemplateProcessor::getVariables()` directly to discover placeholders, you can switch to the bundle method so delimiter settings from `nowo_word_template` apply automatically:

```php
$variables = $this->wordTemplateProcessor->listVariables('/path/to/template.docx');
```

## 0.1.2

Demos, documentation, and repository tooling only. **No changes** to `nowo-tech/word-template-bundle` PHP APIs, services, or `nowo_word_template` configuration when upgrading from `0.1.1`.

If you run the FrankenPHP demos from a git clone, pull this tag to get the blank-template download, styled `HtmlContent` samples, and the `make update-deps` fix in `demo/Makefile`.

## 0.1.1

Documentation only. No changes are required to application code or `nowo_word_template` configuration when upgrading from `0.1.0`.

## 0.1.0

First tagged release in this repository. Install with `composer require nowo-tech/word-template-bundle:^0.1` (or an exact `0.1.0` pin). For later versions, follow `docs/CHANGELOG.md` and the matching GitHub Release notes.

## From pre-release snapshots

Follow `docs/CHANGELOG.md` and tagged GitHub releases. Breaking changes will be listed under major version headings.
