<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BdoEndorsementBranch extends Model
{
    use HasFactory;

    protected $table = "bdo_endorsement_branches";
    protected $fillable = [
        "bdo_branch_id",
        "photoline_branch_id",
    ];

    public function bdo_branch() {
        return $this->belongsTo(BdoBranch::class, "bdo_branch_id", "id");
    }

    public function photoline_branch(){
        return $this->belongsTo(Branch::class, "photoline_branch_id","id");
    }
}
