<?php

namespace App\Http\Controllers\Maintenance;

use App\Exports\Maintenance\BdoBranchExport;
use App\Http\Controllers\Controller;
use App\Models\BdoBranch;
use Exception;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class BdoBranchController extends Controller
{
    public function getAllBdoBranches(Request $request) {
        try {
            $perPage = $request->per_page ?? 10;

            $branches = BdoBranch::with(["branches.photoline_branch"]);

            if ($request->has(["column_type", "key_word"])) {
                $branches = $branches->where($request->column_type, "LIKE", "%" . $request->key_word . "%");
            }

            if ($request->has(["export"]) && $request->export) {
                $branches = $branches->get();
                return Excel::download(new BdoBranchExport($branches), "branches.xls");
            }
 
            $branches = $branches->paginate($perPage);
            return $this->sendResponse($branches);
        } catch(Exception $e) {
            return $this->sendError(["message" => $e->getMessage()]);
        }
    }

    public function exportBdoBranches(Request $request) {
        $request["export"] = true;

        return $this->getAllBdoBranches($request);
    }

    public function createBdoBranch(Request $request) {
        try {
            $request->validate([
                "branch_name" => "required",
                "branch_address" => "required",
                "address_name" => "required"
            ]);

            $bdoBranch = BdoBranch::create([
                "branch_name" => $request->branch_name,
                "branch_address" => $request->branch_address,
                "address_name" => $request->address_name,
                "position" => $request->position ?? null,
                "contact" => $request->contact ?? null
            ]);

            foreach ($request->branch_id as $branch) {
                $bdoBranch->branches()->create([
                    "photoline_branch_id" => $branch
                ]);
            }

            return $this->sendResponse(["message" => "BDO Branch created successfully"]);
        } catch (Exception $e) {
            return $this->sendError(["message" => $e->getMessage()]);
        }
    }

    public function editBdoBranch(Request $request, $bdoBranchId) {
        try {
            $request->validate([
                "branch_name" => "required",
                "branch_address" => "required",
                "address_name" => "required"
            ]);

            $bdoBranch = BdoBranch::find($bdoBranchId);

            if ($bdoBranch) {
                $bdoBranch->update([
                    "branch_name" => $request->branch_name,
                    "branch_address" => $request->branch_address,
                    "address_name" => $request->address_name,
                    "position" => $request->position ?? null,
                    "contact" => $request->contact ?? null
                ]);

                $bdoBranch->branches()->delete();

                foreach ($request->branch_id as $branch) {
                    $bdoBranch->branches()->create([
                        "photoline_branch_id" => $branch
                    ]);
                }

                return $this->sendResponse(["message" => "BDO Branch updated successfully"]);
            }

            return $this->sendError(["message" => "BDO Branch not found"]);
        } catch (Exception $e) {
            return $this->sendError(["message" => $e->getMessage()]);
        }
    }

    public function deleteBdoBranch($bdoBranchId) {
        try {
            $bdoBranch = BdoBranch::find($bdoBranchId);

            if ($bdoBranch) {
                $bdoBranch->delete();
                $bdoBranch->branches()->delete();
                return $this->sendResponse(["message" => "BDO Branch deleted successfully"]);
            }

            return $this->sendError(["message" => "BDO Branch not found"]);
        } catch (Exception $e) {
            return $this->sendError(["message" => $e->getMessage()]);
        }
    }
}
