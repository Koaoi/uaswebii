<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Peminjaman #{{ $peminjaman->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
            padding: 30px;
            background-color: #f5f5f5;
        }
        
        .container {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #4a90d9;
        }
        
        .header h2 {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        
        .header .subtitle {
            font-size: 12px;
            color: #666;
        }
        
        .info-section {
            margin-bottom: 25px;
        }
        
        .info-section h4 {
            font-size: 14px;
            color: #4a90d9;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 1px solid #eee;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 8px;
        }
        
        .info-label {
            width: 150px;
            font-weight: 600;
            color: #555;
            flex-shrink: 0;
        }
        
        .info-value {
            flex: 1;
            color: #333;
        }
        
        .divider {
            height: 1px;
            background: #eee;
            margin: 20px 0;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-active {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-returned {
            background-color: #d4edda;
            color: #155724;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px dashed #ddd;
            text-align: center;
            font-size: 10px;
            color: #999;
        }
        
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding: 0 20px;
        }
        
        .signature-box {
            text-align: center;
            width: 150px;
        }
        
        .signature-line {
            height: 1px;
            background: #333;
            margin-bottom: 40px;
        }
        
        .signature-label {
            font-size: 11px;
            color: #666;
        }
        
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 80px;
            color: rgba(0,0,0,0.03);
            pointer-events: none;
            white-space: nowrap;
        }
        
        @media print {
            body {
                padding: 0;
                background: white;
            }
            
            .container {
                box-shadow: none;
                padding: 20px;
            }
            
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="watermark">BUKTI PEMINJAMAN</div>
    
    <div class="container">
        <div class="header">
            <h2> BUKTI PEMINJAMAN BUKU</h2>
            <p class="subtitle">Perpustakaan Digital</p>
            <p class="subtitle">No. Transaksi: #{{ str_pad($peminjaman->id, 6, '0', STR_PAD_LEFT) }}</p>
        </div>
        
        <div class="info-section">
            <h4> Informasi Peminjam</h4>
            <div class="info-row">
                <span class="info-label">Nama Lengkap:</span>
                <span class="info-value">{{ $peminjaman->user->name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Email:</span>
                <span class="info-value">{{ $peminjaman->user->email }}</span>
            </div>
        </div>
        
        <div class="divider"></div>
        
        <div class="info-section">
            <h4> Informasi Buku</h4>
            <div class="info-row">
                <span class="info-label">Judul Buku:</span>
                <span class="info-value"><strong>{{ $peminjaman->buku->judul }}</strong></span>
            </div>
            <div class="info-row">
                <span class="info-label">Kode Buku:</span>
                <span class="info-value">{{ $peminjaman->buku->kode_buku }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Pengarang:</span>
                <span class="info-value">{{ $peminjaman->buku->pengarang ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Penerbit:</span>
                <span class="info-value">{{ $peminjaman->buku->penerbit ?? '-' }}</span>
            </div>
        </div>
        
        <div class="divider"></div>
        
        <div class="info-section">
            <h4> Informasi Peminjaman</h4>
            <div class="info-row">
                <span class="info-label">Tanggal Pinjam:</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d F Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal Wajib Kembali:</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_wajib_kembali)->format('d F Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal Pengembalian:</span>
                <span class="info-value">
                    @if($peminjaman->tanggal_pengembalian)
                        {{ \Carbon\Carbon::parse($peminjaman->tanggal_pengembalian)->format('d F Y') }}
                    @else
                        <span class="status-badge status-active">Belum Dikembalikan</span>
                    @endif
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Status:</span>
                <span class="info-value">
                    @if($peminjaman->tanggal_pengembalian)
                        <span class="status-badge status-returned">Selesai</span>
                    @else
                        <span class="status-badge status-active">Dipinjam</span>
                    @endif
                </span>
            </div>
        </div>
        
        <div class="signature-section">
            <div class="signature-box">
                <p class="signature-label">Peminjam</p>
                <div class="signature-line"></div>
                <p class="signature-label">( {{ $peminjaman->user->name }} )</p>
            </div>
            <div class="signature-box">
                <p class="signature-label">Petugas Perpustakaan</p>
                <div class="signature-line"></div>
                <p class="signature-label">( Admin )</p>
            </div>
        </div>
        
        <div class="footer">
            <p>Dibuat pada: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</p>
            <p>© {{ date('Y') }} Perpustakaan Digital - Dokumen ini adalah bukti peminjaman yang sah</p>
        </div>
    </div>
    
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>