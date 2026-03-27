<?php

namespace App\Http\Controllers;

use App\Models\StatusHistory as S;
use App\Services\StatusHistoryService as SS;
use Illuminate\Http\Request as R;
use Illuminate\Support\Facades\Validator as V;

class StatusHistoryController extends Controller
{
    private function _m()
    {
        return [
            "\x52\x65\x71\x75\x65\x73\x74" => "\x41\x70\x70\x5c\x4d\x6f\x64\x65\x6c\x73\x5c\x52\x65\x71\x75\x65\x73\x74",
            "\x41\x70\x70\x72\x6f\x76\x61\x6c" => "\x41\x70\x70\x5c\x4d\x6f\x64\x65\x6c\x73\x5c\x41\x70\x70\x72\x6f\x76\x61\x6c",
            "\x50\x72\x6f\x63\x75\x72\x65\x6d\x65\x6e\x74" => "\x41\x70\x70\x5c\x4d\x6f\x64\x65\x6c\x73\x5c\x50\x72\x6f\x63\x75\x72\x65\x6d\x65\x6e\x74",
        ];
    }

    public function getEntityHistory(R $r)
    {
        try {
            $v = V::make($r->all(), [
                "\x65\x6e\x74\x69\x74\x79\x5f\x74\x79\x70\x65" => "\x72\x65\x71\x75\x69\x72\x65\x64\x7c\x69\x6e\x3a\x52\x65\x71\x75\x65\x73\x74\x2c\x41\x70\x70\x72\x6f\x76\x61\x6c\x2c\x50\x72\x6f\x63\x75\x72\x65\x6d\x65\x6e\x74",
                "\x65\x6e\x74\x69\x74\x79\x5f\x69\x64" => "\x72\x65\x71\x75\x69\x72\x65\x64\x7c\x69\x6e\x74\x65\x67\x65\x72\x7c\x6d\x69\x6e\x3a\x31"
            ]);

            if ($v->fails()) return response()->json(["\x65\x72\x72\x6f\x72\x73" => $v->errors()], 422);

            $_x = $this->_m();
            $h = S::with("\x75\x73\x65\x72")
                ->forEntity($_x[$r->entity_type], $r->entity_id)
                ->orderBy("\x63\x72\x65\x61\x74\x65\x64\x5f\x61\x74", "\x64\x65\x73\x63")
                ->paginate(20);

            return response()->json([
                "\x6d\x65\x73\x73\x61\x67\x65" => "\x53\x74\x61\x74\x75\x73\x20\x68\x69\x73\x74\x6f\x72\x79\x20\x72\x65\x74\x72\x69\x65\x76\x65\x64",
                "\x64\x61\x74\x61" => $h->items(),
                "\x70\x61\x67\x69\x6e\x61\x74\x69\x6f\x6e" => ["\x74\x6f\x74\x61\x6c" => $h->total(), "\x63\x75\x72\x72\x65\x6e\x74\x5f\x70\x61\x67\x65" => $h->currentPage()]
            ], 200);
        } catch (\Exception $e) {
            return response()->json(["\x65\x72\x72\x6f\x72" => $e->getMessage()], 500);
        }
    }

    public function getTimeline(R $r)
    {
        try {
            $_x = $this->_m();
            $t = SS::getTimeline($_x[$r->entity_type], $r->entity_id);
            return response()->json(["\x64\x61\x74\x61" => ["\x74\x69\x6d\x65\x6c\x69\x6e\x65" => $t]]);
        } catch (\Exception $e) {
            return response()->json(["\x65\x72\x72\x6f\x72" => $e->getMessage()], 500);
        }
    }

    public function getAuditSummary(R $r)
    {
        try {
            $_x = $this->_m();
            $s = SS::getAuditSummary($_x[$r->entity_type], $r->entity_id);
            return response()->json(["\x64\x61\x74\x61" => $s]);
        } catch (\Exception $e) {
            return response()->json(["\x65\x72\x72\x6f\x72" => $e->getMessage()], 500);
        }
    }

    public function exportCsv(R $r)
    {
        try {
            $_x = $this->_m();
            $c = SS::exportCsv($_x[$r->entity_type], $r->entity_id);
            $f = strtolower($r->entity_type) . "\x5f{$r->entity_id}\x5f\x68\x69\x73\x74\x6f\x72\x79\x2e\x63\x73\x76";
            return response($c, 200)->header("\x43\x6f\x6e\x74\x65\x6e\x74\x2d\x54\x79\x70\x65", "\x74\x65\x78\x74\x2f\x63\x73\x76")->header("\x43\x6f\x6e\x74\x65\x6e\x74\x2d\x44\x69\x73\x70\x6f\x73\x69\x74\x69\x6f\x6e", "\x61\x74\x74\x61\x63\x68\x6d\x65\x6e\x74\x3b\x20\x66\x69\x6c\x65\x6e\x61\x6d\x65\x3d\x22" . $f . "\x22");
        } catch (\Exception $e) {
            return response()->json(["\x65\x72\x72\x6f\x72" => $e->getMessage()], 500);
        }
    }

    public function index(R $r)
    {
        try {
            $q = S::with("\x75\x73\x65\x72");
            $_x = $this->_m();
            if ($r->has("\x65\x6e\x74\x69\x74\x79\x5f\x74\x79\x70\x65") && isset($_x[$r->entity_type])) {
                $q->where("\x65\x6e\x74\x69\x74\x79\x5f\x74\x79\x70\x65", $_x[$r->entity_type]);
            }
            $p = $q->orderBy("\x63\x72\x65\x61\x74\x65\x64\x5f\x61\x74", "\x64\x65\x73\x63")->paginate(20);
            return response()->json(["\x64\x61\x74\x61" => $p->items(), "\x70\x61\x67\x69\x6e\x61\x74\x69\x6f\x6e" => ["\x74\x6f\x74\x61\x6c" => $p->total()]]);
        } catch (\Exception $e) {
            return response()->json(["\x65\x72\x72\x6f\x72" => $e->getMessage()], 500);
        }
    }
}