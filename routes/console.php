<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('ticket:expire')->everyMinute();
Schedule::command('app:delete-unverified-users')->everyMinute();
