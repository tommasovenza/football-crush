<p>Ciao,</p>
<p>abbiamo ricevuto una richiesta per reimpostare la password del tuo account su Football Crush.</p>
<p><a href="{{ route('reset-password', $token) }}">Reimposta la password</a></p>
<p>Il link vale {{ config('auth.passwords.users.expire') }} minuti.</p>
<p>Se la richiesta non è partita da te, ignora questa email: la tua password resta quella di prima.</p>
