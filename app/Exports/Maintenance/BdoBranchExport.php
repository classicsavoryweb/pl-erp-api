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
        $data = collect();

        foreach ($this->branches as $branch) {

            if ($branch->branches->isEmpty()) {
                $data->push([
                    $branch->branch_name,
                    $branch->branch_address,
                    $branch->address_name,
                    $branch->position,
                    $branch->contact,
                    ''
                ]);

                continue;
            }

            foreach ($branch->branches as $assignedBranch) {
                $data->push([
                    $branch->branch_name,
                    $branch->branch_address,
                    $branch->address_name,
                    $branch->position,
                    $branch->contact,
                    $assignedBranch->photoline_branch->name ?? ''
                ]);
            }
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            "Branch Name",
            "Branch Address",
            "Address Name",
            "Position",
            "Contact",
            "Assigned Photoline Branch"
        ];
    }
}
