<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

/** Unico modo per rendere admin un utente: dal sito non si può. */
class SetUserAdmin extends Command
{
    protected $signature = 'user:admin
        {email : Email di un utente già registrato}
        {--revoke : Toglie i permessi di admin}';

    protected $description = 'Rende admin un utente già registrato, o gli toglie i permessi';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error("Nessun utente registrato con l'email {$this->argument('email')}.");

            return self::FAILURE;
        }

        // is_admin non è in $fillable: update() lo ignorerebbe.
        $user->forceFill(['is_admin' => ! $this->option('revoke')])->save();

        $this->info($user->is_admin
            ? "{$user->name} ({$user->email}) ora è admin."
            : "{$user->name} ({$user->email}) non è admin.");

        return self::SUCCESS;
    }
}
