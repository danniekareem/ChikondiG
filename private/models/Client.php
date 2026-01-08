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
        'status',
        'deleted_at'
    ];


    public function allActive()
    {
        $query = "SELECT * FROM {$this->table} WHERE deleted_at IS NULL AND status = 'active'";
        return $this->query($query);
    }
}
