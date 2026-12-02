<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BdoBranch extends Model
{
    use HasFactory;

    protected $table = "bdo_branches";
    protected $fillable = [
        "branch_name",
        "branch_address",
        "address_name",
        "position",
        "contact",
    ];

    public function branches() {
        return $this->hasMany(BdoEndorsementBranch::class, "bdo_branch_id", "id");
    }
}
