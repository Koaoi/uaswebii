<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - {{ $profile->nama_lengkap ?? Auth::user()->name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #333;
        }
        
        .header h2 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 11px;
            color: #666;
        }
        
        .user-info {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
            border: 1px solid #e9ecef;
        }
        
        .user-info h4 {
            font-size: 14px;
            margin-bottom: 10px;
            color: #333;
        }
        
        .user-info p {
            margin-bottom: 3px;
            font-size: 11px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            border: 1px solid #333;
            padding: 8px 10px;
            text-align: left;
        }
        
        th {
            background-color: #f1f1f1;
            font-weight: bold;
            text-align: center;
            font-size: 11px;
        }
        
        td {
            font-size: 11px;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #666;
            text-align: center;
        }
        
        .status {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .status-dikembalikan {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-belum {
            background-color: #fff3cd;
            color: #856404;
        }
        
        @media print {
            body {
                padding: 10px;
            }
            
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h2> RIWAYAT PEMINJAMAN BUKU</h2>
        <p>Perpustakaan Digital</p>
        <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</p>
    </div>
    
    <div class="user-info">
        <h4> Informasi Peminjam</h4>
        <p><strong>Nama:</strong> {{ $profile->nama_lengkap ?? Auth::user()->name }}</p>
        <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
        <p><strong>Total Peminjaman:</strong> {{ count($pinjamanUser) }} buku</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 25%">Judul Buku</th>
                <th style="width: 10%">Kode Buku</th>
                <th style="width: 15%">Tanggal Pinjam</th>
                <th style="width: 15%">Tenggat Waktu</th>
                <th style="width: 15%">Tanggal Kembali</th>
                <th style="width: 15%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pinjamanUser as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $item->buku->judul }}</td>
                <td class="text-center">{{ $item->buku->kode_buku }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_wajib_kembali)->format('d/m/Y') }}</td>
                <td>
                    @if($item->tanggal_pengembalian)
                        {{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d/m/Y') }}
                    @else
                        -
                    @endif
                </td>
                <td class="text-center">
                    @if($item->tanggal_pengembalian)
                        <span class="status status-dikembalikan">Selesai</span>
                    @else
                        <span class="status status-belum">Dipinjam</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada riwayat peminjaman</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis dari sistem Perpustakaan Digital</p>
        <p>© {{ date('Y') }} Perpustakaan Digital - All Rights Reserved</p>
    </div>
    
    <script>
        // Auto print saat halaman dimuat
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>