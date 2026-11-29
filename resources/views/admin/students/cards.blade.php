<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Login Siswa</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/sman13-crest.jpeg') }}">
    <style>
        @page { size: A4 portrait; margin: 2.5mm; }
        body { margin: 0; font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #0f172a; }
        .card-grid { display: table; width: 100%; table-layout: fixed; border-spacing: 0; }
        .card-row { display: table-row; }
        .card-cell { display: table-cell; width: 50%; padding: 0 2.5mm 2mm; vertical-align: top; }
        .login-card { box-sizing: border-box; width: 100mm; height: 70mm; overflow: hidden; border: 1px solid #bae6fd; border-radius: 2mm; padding: 2.5mm; break-inside: avoid; page-break-inside: avoid; }
        .school-logo { width: 9mm; height: 9mm; object-fit: contain; vertical-align: middle; }
        .student-photo { width: 20mm; height: 30mm; border: 1px solid #bae6fd; border-radius: 1mm; object-fit: cover; }
        .photo-placeholder { box-sizing: border-box; width: 20mm; height: 30mm; padding: 10mm 1mm 0; border: 1px dashed #7dd3fc; border-radius: 1mm; color: #475569; font-size: 7px; text-align: center; }
    </style>
</head>
<body>
    <div style="text-align: center; margin-bottom: 14px;">
        <img src="{{ public_path('images/sman13-crest.jpeg') }}" alt="Logo SMAN 13 Medan" width="48" height="48" style="width: 48px; height: 48px; object-fit: contain; vertical-align: middle;">
        <span style="font-size: 15px; font-weight: bold; vertical-align: middle;">{{ $schoolName }}</span>
        <div style="font-size: 11px;">Kartu Login Ujian Computer Based Test</div>
    </div>

    <div class="card-grid">
        @foreach ($students->chunk(2) as $pair)
            <div class="card-row">
                @foreach ($pair as $student)
                    <div class="card-cell">
                        <div class="login-card">
                            <table style="width: 100%; border-collapse: collapse; border-bottom: 1px solid #cbd5e1; margin-bottom: 8px;">
                                <tr>
                                    <td style="width: 38px; vertical-align: middle;">
                                        <img src="{{ public_path('images/sman13-crest.jpeg') }}" alt="Logo SMAN 13 Medan" class="school-logo">
                                    </td>
                                    <td style="vertical-align: middle; padding-left: 4px;">
                                        <div style="font-weight: bold; color: #075985;">{{ $schoolName }}</div>
                                        <div style="color: #64748b;">Kartu Login Siswa</div>
                                    </td>
                                    <td style="text-align: right; vertical-align: middle; font-weight: bold; color: #475569;">{{ $student->exam_card_number ?? '—' }}</td>
                                </tr>
                            </table>
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td style="width: 78px; vertical-align: top; padding-right: 8px;">
                                        @if ($student->photo_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($student->photo_path))
                                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->path($student->photo_path) }}" alt="Foto profil {{ $student->name }}" class="student-photo">
                                        @else
                                            <div class="photo-placeholder">Foto belum tersedia</div>
                                        @endif
                                    </td>
                                    <td style="vertical-align: top;">
                                        <table style="width: 100%; border-collapse: collapse;">
                                            <tr>
                                                <td style="width: 90px; color: #64748b; padding: 2px 0;">NISN</td>
                                                <td style="font-weight: bold; padding: 2px 0;">{{ $student->nisn }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #64748b; padding: 2px 0;">Nama</td>
                                                <td style="font-weight: bold; padding: 2px 0;">{{ $student->name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #64748b; padding: 2px 0;">Kelas</td>
                                                <td style="padding: 2px 0;">{{ $student->class_name }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #64748b; padding: 2px 0;">Ruang</td>
                                                <td style="padding: 2px 0;">{{ $student->room_name ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #64748b; padding: 2px 0;">No. Kartu</td>
                                                <td style="font-weight: bold; padding: 2px 0;">{{ $student->exam_card_number ?? '—' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #64748b; padding: 2px 0;">Username</td>
                                                <td style="font-weight: bold; padding: 2px 0;">{{ $student->username }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #64748b; padding: 2px 0;">Password</td>
                                                <td style="font-weight: bold; padding: 2px 0;">{{ $student->card_password ?? $student->cardPassword() ?? '—' }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            <div style="border-top: 1px solid #cbd5e1; margin-top: 8px; padding-top: 6px; color: #64748b;">Login: {{ $loginUrl }}</div>
                        </div>
                    </div>
                @endforeach
                @if ($pair->count() === 1)
                    <div class="card-cell"></div>
                @endif
            </div>
        @endforeach
    </div>
</body>
</html>
