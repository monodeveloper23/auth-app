<?php

// Put this model in the App\Models folder
namespace App\Models;

// Pull in the tools we need for creating users and sending notifications
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// These fields can be filled in when creating a new user (prevents mass assignment attacks)
#[Fillable(['name', 'email', 'password'])]

// These fields are hidden when we turn the user into JSON (so password doesn't leak in APIs)
#[Hidden(['password', 'remember_token'])]

// This class represents a user in our app. It extends Authenticatable so Laravel knows it can log in.
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // This tells Laravel how to automatically convert certain fields
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime', // Convert to a Carbon date object
            'password' => 'hashed', // Automatically hash the password when saving
        ];
    }
}
