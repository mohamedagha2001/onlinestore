<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $guarded = [''];

    protected $dates = ['valid_from', 'valid_to'];

    public function isValid()
    {
        if (!$this->is_active) return false;
        if ($this->valid_to && now()->gt($this->valid_to)) return false;
        if ($this->valid_from && now()->lt($this->valid_from)) return false;
        if ($this->usage_limit && $this->used_count >= $this->usage_limit) return false;

        return true;
    }
}
