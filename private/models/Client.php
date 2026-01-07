<?php

class Client extends Model
{
    // Explicit table name
    protected string $table = 'clients';

    // Whitelisted columns
    protected array $columns = [
        'fullname',
        'phone',
        'email',
        'national_id',
        'status'
    ];
}
