.PHONY: all lint-php phpstan cs sec-check phpunit test
.RECIPEPREFIX = |

all:
| @echo "usage: make"
| @echo "  [test]        run all available checks"
| @echo "  [lint-php]    run php lint checks"
| @echo "  [phpstan]     run phpstan checks"
| @echo "  [cs]          run symfony cs fixer checks"
| @echo "  [phpunit]     run phpunit tests"

lint-php:
| find src -type f -name '*.php' -print0 | xargs -0 -n1 -P4 php -l -n | (! grep -v 'No syntax errors detected')

phpstan:
| php -dmemory_limit=512M ./vendor/bin/phpstan analyse --level=7 src

cs:
| php ./vendor/bin/php-cs-fixer fix -v --dry-run --diff

sec-check:
| composer audit

phpunit:
| ./vendor/bin/phpunit --log-junit test-results/phpunit.xml

test: lint-php phpstan cs sec-check phpunit
