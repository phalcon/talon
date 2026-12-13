# Contributing to Phalcon Talon

Phalcon Talon is a volunteer-driven open-source project that encourages contributions 
from all. Kindly take a moment to go through this document to facilitate a 
smooth and effective contribution process for everyone.

Adhering to these guidelines demonstrates your consideration for the time and 
efforts of the developers who oversee and advance this open-source project. 
In return, they are expected to reciprocate this respect when addressing your 
issues or evaluating patches and features.

## Contributions

Please submit contributions to Phalcon Talon through GitHub pull requests. Each pull 
request will undergo review by a core contributor, someone with the authority 
to merge patches. Feedback may be given, and changes might be requested, or 
the pull request will be merged. It is essential that all contributions, 
including those from core contributors, adhere to this format.

## Questions & Support

We utilize GitHub issues to track bugs and feature requests, but due to limited 
bandwidth, we can't address all of them. Consequently, we only accept bug 
reports, new feature requests, and pull requests through GitHub. However, our 
vibrant community and contributors are eager to assist you! Kindly utilize 
these community resources for obtaining help.

_Prioritize consulting the [Documentation](https://talon.phalcon.io) before any other resource. 
Additionally, you can employ the search feature in our documents to locate the 
information you seek. If your question remains unanswered, explore the 
additional options provided below._

*   Questions should go to [GitHub Discussions](https://phalcon.io/discussions)
*   Another way is to ask a question on [Stack Overflow](https://stackoverflow.com/) and tag it with [`phalcon`](https://stackoverflow.com/questions/tagged/phalcon)
*   Come join the Phalcon [Discord](https://phalcon.io/discord)
*   Our social network accounts are:
  -   [Telegram](https://phalcon.io/telegram)
  -   [Gab](https://phalcon.io/gab)
  -   [MeWe](https://phalcon.io/mewe)
  -   [Twitter](https://phalcon.io/t)
  -   [Facebook](https://phalcon.io/fb)
*   If you still believe that what you found is a bug, please [open an issue](https://github.com/phalcon/talon/issues/new)

Please report bugs when you've exhausted all of the above options.

## Requesting Features

If you have a change or new feature in mind, please fill a [NFR](https://docs.phalcon.io/en/latest/new-feature-request) on GitHub.

## Setup

Development runs entirely in Docker - you need only **Docker** and **Docker Compose**,
no local PHP, Phalcon, or database setup.

```bash
git clone https://github.com/phalcon/talon.git
cd talon

cp resources/.env.example .env
# Match the container user to your host so bind-mounted writes (tests/_output) work:
sed -i "s/^UID=.*/UID=$(id -u)/;s/^GID=.*/GID=$(id -g)/" .env

# Build the image and install dependencies (vendor is written to your checkout):
docker compose run --rm app composer install
```

The image is built from `resources/docker/Dockerfile`. Two build arguments select the
runtime (both have defaults in `.env`):

- `PHP_VERSION` - `8.1`-`8.5`.
- `PHALCON_VARIANT` - `v5` (the Phalcon C extension) or `v6` (the `phalcon/phalcon` package).

`.env` also holds `PROJECT_PREFIX` (the prefix of the container names), `UID`, and `GID`.
These Docker-only variables are read by `docker-compose.yml`, not by Talon.

When you change `PHP_VERSION` or `PHALCON_VARIANT`, rebuild and re-install - there are no
named volumes to reset, dependencies live in your checkout:

```bash
docker compose up -d --build
docker compose run --rm app composer install
```

## Running things

Two equivalent workflows - use whichever you prefer.

### Inside the container (interactive)

Bring the stack up once - Compose starts MariaDB/MySQL/PostgreSQL/Redis/Memcached, and the
`app` container starts once the databases are healthy (`depends_on: service_healthy`) -
then work inside the long-lived `app` container:

```bash
docker compose up -d
docker compose exec app bash      # a shell in /srv

# then, inside the container:
composer test
composer analyze
```

### One-off commands (from the host)

```bash
docker compose run --rm app composer test
docker compose run --rm app composer analyze
```

Stop the stack with `docker compose down`.

## Commands

| Command | What it does |
|---------|--------------|
| `composer test` | the default suite (`unit`) via `bin/talon`; needs no database server |
| `composer test-coverage` | Clover report → `tests/_output/coverage.xml`; runs the `unit`, `mariadb`, `mysql` and `pgsql` suites and merges the results, so it needs live MariaDB, MySQL and PostgreSQL servers |
| `composer test-coverage-html` | HTML report → `tests/_output/coverage`; the same suites and servers as `test-coverage` |
| `composer test-mutation` | Infection mutation testing → `tests/_output/infection/` |
| `composer analyze` | PHPStan (max level) |
| `composer cs` | PHP_CodeSniffer (PSR-12) |
| `composer cs-fix` | PHPCBF (apply coding-standard fixes) |
| `composer cs-fixer` | PHP-CS-Fixer (dry-run) |
| `composer cs-fixer-fix` | PHP-CS-Fixer (apply) |

The other suites (`mariadb`, `mysql`, `pgsql`, `sqlite`) run through the repo's own runner, for example `docker compose run --rm app php bin/talon run mysql pgsql` (see [The Command-Line Runner](https://talon.phalcon.io/latest/command-line-runner)).

## Before opening a pull request

- `composer test` is green.
- `composer analyze`, `composer cs`, and `composer cs-fixer` are clean.
- New code is covered - the suite holds 100% line/method coverage.
- Code follows PSR-12, and `use` statements, properties, and methods are ordered
  alphabetically within their visibility group.

See <https://talon.phalcon.io> for the full reference.

Thanks! 
Phalcon Team
