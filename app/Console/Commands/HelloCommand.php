<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class HelloCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hello:name {name?} {--yell}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Saluda a alguien por consola (comando de ejemplo)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = $this->argument('name') ?? 'mundo';

        $message = "Hola, {$name}!";

        if ($this->option('yell')) {
            $message = strtoupper($message);
        }

        $this->info($message);

        return Command::SUCCESS;
    }
}
