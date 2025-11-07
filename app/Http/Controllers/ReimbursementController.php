<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApproveReimbursementRequest;
use App\Http\Requests\StoreReimbursementRequest;
use App\Models\Reimbursement;
use App\Models\ReimbursementItem;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class ReimbursementController extends Controller
{
    use AuthorizesRequests;
    
    public function store(StoreReimbursementRequest $req)
    {
        $user = $req->user();
        return DB::transaction(function () use ($req, $user) {
            $reimbursement = Reimbursement::query()->create([
                'user_id' => $user->id,
                'note' => $req->note ?? null,
                'status' => 'pending',
                'total' => 0
            ]);
            $total = 0;
            foreach ($req->items as $it) {
                ReimbursementItem::query()->create([
                    'reimbursement_id' => $reimbursement->id,
                    'expense_type_id' => $it['expense_type_id'],
                    'amount' => $it['amount'],
                    'description' => $it['description'] ?? null
                ]);
                $total += (float)$it['amount'];
            }
            $reimbursement->update(['total' => $total]);
            $reimbursement->load('items.expenseType', 'user');
            return response()->json($reimbursement, 201);
        });
    }

    public function pending()
    {
        $this->authorize('viewAny', Reimbursement::class);
        $q = Reimbursement::with('user')->where('status', 'pending')->orderBy('created_at', 'desc');
        return response()->json($q->paginate(15));
    }

    public function show(Reimbursement $reimbursement)
    {
        $reimbursement->load('items.expenseType', 'user', 'approver');
        return response()->json($reimbursement);
    }

    public function approve(ApproveReimbursementRequest $req, Reimbursement $reimbursement)
    {
        $user = $req->user();
        if ($reimbursement->status !== 'pending') {
            return response()->json(['message' => 'Somente pedidos pendentes podem ser aprovados/reprovados.'], 422);
        }
        if ($req->action === 'approve') {
            $reimbursement->update([
                'status' => 'approved',
                'approved_by' => $user->id,
                'approved_at' => now(),
            ]);
            return response()->json(['message' => 'Aprovado', 'reimbursement' => $reimbursement->fresh()->load('items.expenseType')]);
        } else {
            $reimbursement->update([
                'status' => 'rejected',
                'approved_by' => $user->id,
                'approved_at' => now(),
            ]);
            return response()->json(['message' => 'Reprovado', 'reimbursement' => $reimbursement->fresh()->load('items.expenseType')]);
        }
    }

    public function history()
    {
        $this->authorize('viewAny', Reimbursement::class);
        $reimbursement = Reimbursement::with('user')->where('status', 'approved')->orderBy('approved_at', 'desc');
        return response()->json($reimbursement->paginate(20));
    }

    // histórico pessoal (funcionário vê seus pedidos)
    public function myRequests(Request $req)
    {
        $user = $req->user();
        $reimbursement = Reimbursement::with('items.expenseType')->where('user_id', $user->id)->orderBy('created_at', 'desc');
        return response()->json($reimbursement->paginate(20));
    }
}
