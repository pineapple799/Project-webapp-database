<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            $rows = DB::table('ProjectTeam')
                ->select('idProjectTeam')
                ->get()
                ->all();

            usort($rows, function ($left, $right): int {
                $leftId = (string) $left->idProjectTeam;
                $rightId = (string) $right->idProjectTeam;
                preg_match('/(\d+)$/', $leftId, $leftMatch);
                preg_match('/(\d+)$/', $rightId, $rightMatch);
                $leftNumber = isset($leftMatch[1]) ? (int) $leftMatch[1] : PHP_INT_MAX;
                $rightNumber = isset($rightMatch[1]) ? (int) $rightMatch[1] : PHP_INT_MAX;

                return ($leftNumber <=> $rightNumber) ?: strcmp($leftId, $rightId);
            });

            foreach ($rows as $index => $row) {
                $temporaryId = 'ZZ'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT);

                DB::table('ProjectTeam')
                    ->where('idProjectTeam', $row->idProjectTeam)
                    ->update(['idProjectTeam' => $temporaryId]);
            }

            foreach ($rows as $index => $row) {
                $temporaryId = 'ZZ'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT);
                $normalizedId = 'PT'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT);

                DB::table('ProjectTeam')
                    ->where('idProjectTeam', $temporaryId)
                    ->update(['idProjectTeam' => $normalizedId]);
            }
        });
    }

    public function down(): void
    {
        // The original IDs cannot be reconstructed after normalization.
    }
};
