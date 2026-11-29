<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Migrations\Migrator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * One-time setup for a database whose tables were created outside of migrations (for example
 * imported from an SQL dump): records the migrations as already run, without running them.
 *
 * Each pending migration is dry-run with DB::pretend() to see what it would create. It is only
 * recorded when every table, column and foreign key it creates already exists; anything else is
 * left pending (and reported) so that drift is never silently accepted.
 */
class BaselineMigrations extends Command
{
    protected $signature = 'db:baseline-migrations {--pretend : Only report what would be recorded}';

    protected $description = 'Mark migrations as run on a database whose tables already exist (e.g. imported from an SQL dump)';

    public function handle(Migrator $migrator): int
    {
        $repository = $migrator->getRepository();
        $pretend = (bool) $this->option('pretend');

        if (! $repository->repositoryExists()) {
            if ($pretend) {
                $this->warn('The migrations table does not exist yet; it would be created.');
            } else {
                $repository->createRepository();
            }
        }

        $files = $migrator->getMigrationFiles(array_merge([database_path('migrations')], $migrator->paths()));
        $ran = $repository->repositoryExists() ? $repository->getRan() : [];
        $pending = array_diff_key($files, array_flip($ran));

        if (! $pending) {
            $this->info('Nothing to baseline: every migration is already recorded.');

            return self::SUCCESS;
        }

        $batch = $repository->repositoryExists() ? $repository->getNextBatchNumber() : 1;
        $recorded = 0;

        foreach ($pending as $name => $path) {
            // Anonymous-class migrations return their instance; named-class files declare the class instead.
            $migration = $this->laravel['files']->getRequire($path);
            $problems = $this->problemsFor(is_object($migration) ? $migration : $migrator->resolve($name));

            if ($problems === null) {
                $this->line("  <comment>skip</comment>   {$name} (creates nothing to check; run it with `php artisan migrate`)");
            } elseif ($problems) {
                $this->line("  <error>pending</error> {$name}");
                foreach ($problems as $problem) {
                    $this->line("           - {$problem}");
                }
            } else {
                if (! $pretend) {
                    $repository->log($name, $batch);
                }
                $recorded++;
                $this->line("  <info>" . ($pretend ? 'would record' : 'recorded') . "</info> {$name}");
            }
        }

        $left = count($pending) - $recorded;
        $this->newLine();
        $this->info(($pretend ? 'Would record' : 'Recorded') . " {$recorded} migration(s) as batch {$batch}; {$left} left pending.");
        if ($left) {
            $this->warn('Pending migrations either create something missing here (run `php artisan migrate`) or point at schema drift to fix by hand first.');
        }

        return self::SUCCESS;
    }

    /**
     * What the migration would create that this database does not have yet.
     * Returns null when the migration creates no tables or foreign keys at all.
     */
    private function problemsFor(object $migration): ?array
    {
        $queries = array_column(DB::connection()->pretend(fn () => $migration->up()), 'query');
        $problems = [];
        $checked = false;

        foreach ($queries as $sql) {
            if (preg_match('/^create table [`"]([^`"]+)[`"]\s*\((.*)\)/is', $sql, $m)) {
                $checked = true;
                [$table, $body] = [$m[1], $m[2]];

                if (! Schema::hasTable($table)) {
                    $problems[] = "table `{$table}` does not exist";
                    continue;
                }

                preg_match_all('/(?:^|,)\s*[`"]([^`"]+)[`"]\s+[a-z]/i', $body, $columns);
                $existing = Schema::getColumnListing($table);
                foreach (array_diff($columns[1], $existing) as $column) {
                    $problems[] = "column `{$table}`.`{$column}` does not exist";
                }
            }

            if (preg_match('/^alter table [`"]([^`"]+)[`"] add constraint [`"][^`"]+[`"] foreign key \(([^)]+)\) references [`"]([^`"]+)[`"] \(([^)]+)\)/i', $sql, $m)) {
                $checked = true;
                $column = trim($m[2], '`" ');
                $target = $m[3] . '.' . trim($m[4], '`" ');

                $exists = collect(Schema::getForeignKeys($m[1]))->contains(
                    fn ($fk) => $fk['columns'] === [$column] && $fk['foreign_table'] . '.' . $fk['foreign_columns'][0] === $target
                );

                if (! $exists) {
                    $problems[] = "foreign key `{$m[1]}`.`{$column}` -> `{$target}` does not exist";
                }
            }
        }

        return $checked ? $problems : null;
    }
}
