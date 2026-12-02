<?php

namespace App\Exports\Maintenance;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Database\Eloquent\Collection;

class BdoBranchExport implements FromCollection, WithHeadings
{
    protected Collection $branches;

    public function __construct(Collection $branches)
    {
        $this->branches = $branches;
    }

    public function collection()
    {
        return $this->branches->map(function ($branch) {
            return [
                $branch->branch_name,
                $branch->branch_address,
                $branch->address_name,
                $branch->position,
                $branch->contact
            ];
        });
    }

    public function headings(): array
    {
        return [
            "Branch Name",
            "Branch Address",
            "Address Name",
            "Position",
            "Contact"
        ];
    }
}
