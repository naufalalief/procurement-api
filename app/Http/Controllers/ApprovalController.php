<?php

namespace App\Http\Controllers;

use App\Models\Approval;
use App\Models\Request as ProcurementRequest;
use App\Services\StatusHistoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ApprovalController extends Controller
{
    public function index(Request $request)
    {
        try { $user = $request->user(); if ($user->role_id != 3) { return response()->json(array("\155\145\163\x73\x61\x67\145" => "\125\156\x61\165\x74\150\x6f\x72\x69\x7a\145\144", "\145\x72\x72\x6f\x72" => "\x48\141\156\x79\141\40\x50\x75\162\143\150\141\x73\x69\x6e\147\40\115\141\x6e\141\x67\x65\x72\40\x79\x61\156\x67\40\x62\151\x73\x61\x20\x6d\x65\x6c\x69\150\x61\x74\40\x61\160\x70\162\157\x76\x61\154\x20\x72\145\x63\x6f\162\x64\x73"), 403); } $query = Approval::with(array("\x72\x65\x71\165\145\x73\x74", "\165\163\x65\x72"))->orderBy("\x63\x72\145\141\164\145\x64\x5f\x61\x74", "\144\145\163\x63"); if ($request->has("\x64\x65\143\151\163\151\157\156")) { $query->where("\x64\x65\x63\x69\163\x69\x6f\x6e", strtoupper($request->decision)); } $approvals = $query->paginate(15); return response()->json(array("\155\x65\163\x73\141\147\x65" => "\x41\160\160\x72\x6f\166\x61\x6c\163\40\162\x65\164\162\x69\x65\166\x65\x64\40\163\x75\143\x63\x65\163\163\146\165\x6c\154\x79", "\144\x61\164\141" => $approvals->items(), "\x70\x61\x67\151\x6e\x61\x74\151\157\156" => array("\164\x6f\164\141\154" => $approvals->total(), "\160\x65\162\x5f\160\141\147\145" => $approvals->perPage(), "\143\165\162\162\x65\156\x74\137\160\141\x67\145" => $approvals->currentPage())), 200); } catch (\Exception $e) { return response()->json(array("\x6d\145\163\163\x61\x67\x65" => "\x46\141\151\154\x65\144\40\164\x6f\40\162\145\x74\162\x69\x65\x76\x65\x20\x61\x70\x70\162\157\x76\x61\154\163", "\145\162\x72\157\162" => $e->getMessage()), 500); }
    }

    public function getPendingApproval(Request $request)
    {
        try { $user = $request->user(); if ($user->role_id != 3) { return response()->json(array("\x6d\145\x73\163\141\x67\x65" => "\x55\156\x61\165\164\x68\157\x72\x69\x7a\x65\x64", "\x65\x72\x72\157\162" => "\x48\x61\x6e\171\141\40\x50\x75\x72\143\x68\x61\163\151\156\x67\x20\x4d\x61\156\x61\147\x65\x72\x20\171\x61\156\x67\40\x62\151\x73\x61\x20\141\x70\x70\x72\157\x76\145"), 403); } $pendingRequests = ProcurementRequest::with(array("\x75\x73\x65\x72", "\x64\145\160\x61\x72\x74\155\145\x6e\x74", "\151\x74\x65\155\163\56\160\x72\157\x64\165\143\x74"))->where("\x73\x74\x61\164\165\163", "\123\x55\102\115\111\124\124\x45\x44")->paginate(15); return response()->json(array("\155\x65\163\163\x61\x67\x65" => "\120\145\156\144\x69\156\147\x20\162\145\161\165\145\163\164\x73\x20\162\145\x74\x72\151\x65\x76\145\144\x20\x73\x75\x63\x63\x65\x73\x73\x66\165\x6c\154\x79", "\144\x61\164\x61" => $pendingRequests->items(), "\160\x61\147\151\156\141\x74\x69\x6f\x6e" => array("\164\x6f\164\x61\154" => $pendingRequests->total(), "\160\145\162\x5f\x70\x61\147\x65" => $pendingRequests->perPage(), "\x63\165\162\x72\145\x6e\x74\137\160\141\x67\145" => $pendingRequests->currentPage())), 200); } catch (\Exception $e) { return response()->json(array("\x6d\x65\163\x73\x61\147\x65" => "\x46\141\151\x6c\x65\x64\40\164\x6f\40\162\x65\164\x72\x69\145\166\x65\40\x70\145\156\144\151\156\147\x20\162\x65\161\165\145\x73\164\x73", "\145\162\162\x6f\x72" => $e->getMessage()), 500); }
    }

    public function approve(Request $request)
    {
        try {
            $user = $request->user();

            if ($user->role_id != 3) {
                return response()->json([
                    'message' => 'Unauthorized',
                    'error' => 'Hanya Purchasing Manager yang bisa approve'
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'req_id' => ['required', 'integer', 'exists:requests,req_id'],
                'approved_reason' => ['nullable', 'string', 'max:500'],
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $procReq = ProcurementRequest::with('items.product')->find($request->req_id);

            if ($procReq->status != 'SUBMITTED') {
                return response()->json([
                    'message' => 'Cannot approve request',
                    'error' => 'Request harus dalam status SUBMITTED untuk di-approve'
                ], 403);
            }

            if (!$procReq->verified_at) {
                return response()->json([
                    'message' => 'Cannot approve request',
                    'error' => 'Request harus sudah diverifikasi oleh Purchasing Staff sebelum dapat di-approve'
                ], 403);
            }

            $result = DB::transaction(function () use ($procReq, $user, $request) {
                $approval = Approval::create([
                    'user_id' => $user->id,
                    'req_id' => $procReq->req_id,
                    'decision' => 'APPROVED',
                    'reason' => $request->approved_reason,
                    'approved_at' => now(),
                ]);

                $totalShortage = 0;

                foreach ($procReq->items as $item) {
                    $product = $item->product;
                    $shortage = max(0, $item->qty - $product->stock);
                    $totalShortage += $shortage;
                }

                $oldStatus = $procReq->status;
                $procReq->update(['status' => 'APPROVED']);

                StatusHistoryService::logApproval($approval, $oldStatus, 'APPROVED', [
                    'decision' => 'APPROVED',
                    'approved_by' => $user->name,
                    'reason' => $request->approved_reason,
                    'total_shortage' => $totalShortage,
                    'note' => 'Warehouse will perform stock check after approval',
                ]);

                return [
                    'approval' => $approval,
                    'total_shortage' => $totalShortage,
                ];
            });

            return response()->json([
                'message' => 'Request approved successfully',
                'data' => [
                    'req_id' => $procReq->req_id,
                    'status' => $procReq->status,
                    'approval' => $result['approval'],
                    'has_shortage' => $result['total_shortage'] > 0,
                    'total_shortage' => $result['total_shortage'],
                    'next_step' => 'Warehouse check stock via POST /requests/{id}/check-stock',
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to approve request',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function reject(Request $request)
    {
        try {
            $user = $request->user();

            if ($user->role_id != 3) {
                return response()->json([
                    'message' => 'Unauthorized',
                    'error' => 'Hanya Purchasing Manager yang bisa reject'
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'req_id' => ['required', 'integer', 'exists:requests,req_id'],
                'rejection_reason' => ['required', 'string', 'max:500'],
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $procReq = ProcurementRequest::find($request->req_id);

            if ($procReq->status != 'SUBMITTED') {
                return response()->json([
                    'message' => 'Cannot reject request',
                    'error' => 'Request harus dalam status SUBMITTED untuk di-reject'
                ], 403);
            }

            if (!$procReq->verified_at) {
                return response()->json([
                    'message' => 'Cannot reject request',
                    'error' => 'Request harus sudah diverifikasi oleh Purchasing Staff sebelum dapat di-reject'
                ], 403);
            }

            $approval = DB::transaction(function () use ($procReq, $user, $request) {
                $approval = Approval::create([
                    'user_id' => $user->id,
                    'req_id' => $procReq->req_id,
                    'decision' => 'REJECTED',
                    'reason' => $request->rejection_reason,
                    'approved_at' => now(),
                ]);

                $oldStatus = $procReq->status;
                $procReq->update(['status' => 'REJECTED']);

                StatusHistoryService::logApproval($approval, $oldStatus, 'REJECTED', [
                    'decision' => 'REJECTED',
                    'rejected_by' => $user->name,
                    'reason' => $request->rejection_reason,
                ]);

                return $approval;
            });

            return response()->json([
                'message' => 'Request rejected successfully',
                'data' => [
                    'req_id' => $procReq->req_id,
                    'status' => $procReq->status,
                    'approval' => $approval,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to reject request',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}