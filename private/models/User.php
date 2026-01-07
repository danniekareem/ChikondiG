<?php

/**
 * User Model
 * 
 * Handles all database operations related to users
 */
class User extends Model
{
    // Explicitly define the table name
    protected string $table = 'users';

    // Whitelist allowed columns for insert/update
    // Only these fields can be inserted or updated
    protected array $columns = [
        'firstname',
        'lastname',
        'email',
        'password',
        'role',
        'status',
        'created_at'
    ];
}
