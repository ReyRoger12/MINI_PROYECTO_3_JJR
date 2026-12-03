<?php

use App\Models\LoginChallenge;
use Illuminate\Support\Facades\Schedule;

Schedule::command('model:prune', ['--model' => [LoginChallenge::class]])->daily();
