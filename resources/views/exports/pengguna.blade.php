<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,600;0,700;1,400&display=swap');

        @page { margin: 1cm; }
        body { font-family: 'Poppins', sans-serif; font-size: 10px; margin: 0; color: #333; }
        .header { border-bottom: 2px solid #1E2261; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { color: #1E2261; margin: 0; font-size: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1E2261; color: white; padding: 8px 5px; text-align: left; font-size: 9px; }
        td { padding: 8px 5px; border-bottom: 1px solid #eee; vertical-align: middle; }
        
        .status-badge { padding: 2px 5px; border-radius: 3px; font-weight: bold; font-size: 8px; }
        .tersedia { background: #dcfce7; color: #166534; } 
        .kosong { background: #fee2e2; color: #991b1b; }    
        
        .role-text { font-weight: bold; color: #1E2261; font-size: 9px; }
        .user-id { font-weight: bold; color: #1E2261; }
    </style>
</head>
<body>
    <div class="header">
        {{-- Judul Dinamis --}}
        <h1>Laporan Data {{ $role }}</h1>
        <p style="font-size: 11px; color: #444;">
            Status: <strong>{{ $labelStatus }}</strong> | 
            Dicetak pada: <strong>{{ date('d/m/Y H:i') }}</strong>
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%" style="text-align: center;">No</th>
                <th width="15%">ID {{ $role }}</th>
                <th width="25%">Nama Lengkap</th>
                <th width="25%">Email</th>
                <th width="15%">Bergabung</th>
                <th width="15%" style="text-align: center;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $index => $user)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td class="user-id">
                        {{-- Prefix ID Dinamis: PTG untuk Petugas, USR untuk Anggota --}}
                        {{ $user->role == 'Petugas' ? 'PTG' : 'USR' }}-{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}
                    </td>
                    <td style="font-weight: bold;">{{ $user->name }}</td>
                    <td style="color: #666;">{{ $user->email }}</td>
                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                    <td style="text-align: center;">
                        @if($user->status == 1)
                            <span class="status-badge tersedia">Aktif</span>
                        @else
                            <span class="status-badge kosong">Nonaktif</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px;">Data {{ $role }} Kosong</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>