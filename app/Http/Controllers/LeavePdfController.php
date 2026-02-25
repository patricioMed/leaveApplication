<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;

class LeavePdfController extends Controller
{
    public function download(Leave $leave, Request $request)
    {
        if (!$this->canAccess($leave)) {
            abort(403);
        }
        $path = self::generateAndStore($leave);
        $leave->final_pdf_path = $path;
        $leave->save();
        DB::table('leave_pdf_access_logs')->insert([
            'leave_id' => $leave->id,
            'user_id' => Auth::id(),
            'role' => Auth::user()?->role ?? null,
            'ip' => $request->ip(),
            'accessed_at' => Carbon::now(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
        $abs = Storage::disk('local')->path($leave->final_pdf_path);
        return response()->file($abs, [
            'Content-Disposition' => 'inline; filename="Application-for-Leave-'.$leave->id.'.pdf"',
        ]);
    }

    public function view(Leave $leave, Request $request)
    {
        if (!$this->canAccess($leave)) {
            abort(403);
        }
        $path = self::generateAndStore($leave);
        $leave->final_pdf_path = $path;
        $leave->save();
        DB::table('leave_pdf_access_logs')->insert([
            'leave_id' => $leave->id,
            'user_id' => Auth::id(),
            'role' => Auth::user()?->role ?? null,
            'ip' => $request->ip(),
            'accessed_at' => Carbon::now(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
        $abs = Storage::disk('local')->path($leave->final_pdf_path);
        return response()->file($abs);
    }
    public static function generateAndStore(Leave $leave): ?string
    {
        $html = view('leaves.pdf', ['leave' => $leave])->render();
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $pdf = $dompdf->output();
        $dir = 'leave_pdfs';
        if (!Storage::disk('local')->exists($dir)) {
            Storage::disk('local')->makeDirectory($dir);
        }
        $path = $dir.'/leave-'.$leave->id.'.pdf';
        Storage::disk('local')->put($path, $pdf, 'private');
        return $path;
    }

    private function canAccess(Leave $leave): bool
    {
        $user = Auth::user();
        if (!$user) return false;
        if ((int)$user->id === (int)$leave->user_id) return true;
        if ((int)$user->id === (int)($leave->hr_approved_by ?? 0)) return true;
        if ((int)$user->id === (int)($leave->dc_approved_by ?? 0)) return true;
        if (in_array($user->role, ['admin', 'hr', 'dc', 'rd', 'ard'])) return true;
        return false;
    }
}
