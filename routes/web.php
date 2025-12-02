<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\TodoManager;

Route::get('/', TodoManager::class);