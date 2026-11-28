<?php

namespace App\Http\Controllers;

use App\Models\ReportCard;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PublicReportVerificationController extends Controller
{
    public function index(Request $request)
    {
        if ($token = trim($request->query('token', ''))) {
            return redirect('/verify/' . $token);
        }

        return view('public.verify', ['isPrompt' => true]);
    }

    public function verify(Request $request, string $token)
    {
        $reportCard = ReportCard::with([
            'school',
            'student.school',
            'student.user',
            'student.class',
            'academicYear',
        ])
            ->where('qr_hash_token', $token)
            ->first();

        $isJson = $request->wantsJson() || ($request->query('format') !== 'html' && app()->runningUnitTests());

        if (!$reportCard || !$reportCard->is_locked) {
            // Check if this token belongs to an SKL record
            if (\App\Models\SklRecord::where('qr_hash_token', $token)->exists()) {
                return $this->verifySkl($request, $token);
            }

            $msg = 'TIDAK VALID / Rapor belum diterbitkan secara resmi';
            if ($isJson) {
                return response()->json([
                    'valid'         => false,
                    'message'       => $msg,
                    'qr_hash_token' => $token,
                ], 404);
            }

            return response()->view('public.verify', [
                'valid'   => false,
                'token'   => $token,
                'message' => $msg,
            ], 404);
        }

        $data = [
            'jenis_dokumen'       => 'Buku Rapor Hasil Belajar Siswa',
            'nama_siswa'          => $reportCard->student->user->name ?? '-',
            'nisn'                => $reportCard->student->nisn ?? '-',
            'nis'                 => $reportCard->student->nis ?? '-',
            'nama_kelas'          => $reportCard->class->name ?? '-',
            'tingkat_kelas'       => $reportCard->class->grade_level ?? '-',
            'tahun_ajaran'        => $reportCard->academicYear->name ?? '-',
            'semester'            => $reportCard->academicYear->semester ?? '-',
            'kehadiran_sakit'     => $reportCard->final_attendance_sick,
            'kehadiran_izin'      => $reportCard->final_attendance_permission,
            'kehadiran_alpha'     => $reportCard->final_attendance_alpha,
            'catatan_wali_kelas'  => $reportCard->notes_homeroom ?? '-',
            'status_rapor'        => $reportCard->is_locked ? 'Dikunci' : 'Belum Dikunci',
            'tanggal_diterbitkan' => $reportCard->updated_at?->format('d F Y, H:i') ?? '-',
            'token_verifikasi'    => $reportCard->qr_hash_token,
            'nama_sekolah'        => $reportCard->school->name ?? $reportCard->student?->school?->name ?? 'Lembaga Pendidikan',
        ];

        if ($isJson) {
            return response()->json([
                'valid'   => true,
                'message' => 'VALID - Rapor Resmi Terverifikasi',
                'data'    => $data,
            ], 200);
        }

        return view('public.verify', [
            'valid' => true,
            'token' => $token,
            'data'  => $data,
        ]);
    }

    public function verifySkl(Request $request, string $token)
    {
        $skl = \App\Models\SklRecord::with([
            'school',
            'student.user',
            'student.class',
            'academicYear',
        ])
            ->where('qr_hash_token', $token)
            ->first();

        $isJson = $request->wantsJson() || ($request->query('format') !== 'html' && app()->runningUnitTests());

        if (!$skl) {
            $msg = 'TIDAK VALID / Surat Keterangan Lulus (SKL) tidak ditemukan';
            if ($isJson) {
                return response()->json([
                    'valid'         => false,
                    'message'       => $msg,
                    'qr_hash_token' => $token,
                ], 404);
            }

            return response()->view('public.verify', [
                'valid'   => false,
                'token'   => $token,
                'message' => $msg,
            ], 404);
        }

        $data = [
            'jenis_dokumen'       => 'Surat Keterangan Lulus (SKL) Resmi',
            'nama_siswa'          => $skl->student->user->name ?? '-',
            'nisn'                => $skl->student->nisn ?? '-',
            'nis'                 => $skl->student->nis ?? '-',
            'nama_kelas'          => $skl->student->class->name ?? '-',
            'tingkat_kelas'       => $skl->student->class->grade_level ?? '12',
            'tahun_ajaran'        => $skl->academicYear->name ?? '-',
            'semester'            => $skl->academicYear->semester ?? '-',
            'nomor_surat'         => $skl->letter_number,
            'status_kelulusan'    => $skl->status,
            'nilai_rata_rata'     => number_format($skl->average_score, 2),
            'tanggal_diterbitkan' => $skl->updated_at?->format('d F Y, H:i') ?? '-',
            'token_verifikasi'    => $skl->qr_hash_token,
            'nama_sekolah'        => $skl->school->name ?? 'Lembaga Pendidikan',
        ];

        if ($isJson) {
            return response()->json([
                'valid'   => true,
                'message' => 'VALID - Surat Keterangan Lulus (SKL) Resmi Terverifikasi',
                'data'    => $data,
            ], 200);
        }

        return view('public.verify', [
            'valid'        => true,
            'token'        => $token,
            'data'         => $data,
            'isSkl'        => true,
        ]);
    }
}
