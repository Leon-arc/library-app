<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman Mingguan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #0ea5e9;
            padding-bottom: 15px;
        }

        .header h1 {
            font-size: 24px;
            color: #0ea5e9;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 14px;
            color: #666;
        }

        .period {
            background: #f1f5f9;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            margin-bottom: 20px;
        }

        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .stat-row {
            display: table-row;
        }

        .stat-item {
            display: table-cell;
            width: 20%;
            padding: 15px;
            text-align: center;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .stat-item .label {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .stat-item .value {
            font-size: 20px;
            font-weight: bold;
            color: #0ea5e9;
        }

        .section {
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #1e293b;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 2px solid #e2e8f0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table thead {
            background: #0ea5e9;
            color: white;
        }

        table th {
            padding: 10px 8px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            font-weight: bold;
        }

        table td {
            padding: 8px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 11px;
        }

        table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .status-badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
        }

        .status-returned {
            background: #d1fae5;
            color: #065f46;
        }

        .status-borrowed {
            background: #fef3c7;
            color: #92400e;
        }

        .status-late {
            background: #fee2e2;
            color: #991b1b;
        }

        .category-list {
            list-style: none;
            padding: 0;
        }

        .category-item {
            padding: 8px;
            margin-bottom: 5px;
            background: #f8fafc;
            border-left: 3px solid #0ea5e9;
            display: flex;
            justify-content: space-between;
        }

        .popular-books {
            list-style: none;
            padding: 0;
        }

        .popular-book-item {
            padding: 8px;
            margin-bottom: 5px;
            background: #f8fafc;
            border-left: 3px solid #8b5cf6;
            display: flex;
            justify-content: space-between;
        }

        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #e2e8f0;
            text-align: center;
            font-size: 10px;
            color: #64748b;
        }

        .two-column {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .column {
            display: table-cell;
            width: 48%;
            padding: 10px;
            vertical-align: top;
        }

        .column:first-child {
            padding-right: 15px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>📚 Laporan Peminjaman Mingguan</h1>
        <p>Perpustakaan Digital</p>
    </div>

    <div class="period">
        <strong>Periode:</strong> {{ $startOfWeek->format('d M Y') }} - {{ $endOfWeek->format('d M Y') }}
    </div>

    <!-- Statistics -->
    <div class="stats-grid">
        <div class="stat-row">
            <div class="stat-item">
                <div class="label">Total Peminjaman</div>
                <div class="value">{{ $stats['total_borrowings'] }}</div>
            </div>
            <div class="stat-item">
                <div class="label">Dikembalikan</div>
                <div class="value" style="color: #10b981;">{{ $stats['total_returned'] }}</div>
            </div>
            <div class="stat-item">
                <div class="label">Masih Dipinjam</div>
                <div class="value" style="color: #f59e0b;">{{ $stats['total_active'] }}</div>
            </div>
            <div class="stat-item">
                <div class="label">Terlambat</div>
                <div class="value" style="color: #ef4444;">{{ $stats['total_late'] }}</div>
            </div>
            <div class="stat-item">
                <div class="label">Total Denda</div>
                <div class="value" style="color: #8b5cf6;">Rp {{ number_format($stats['total_fines'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <!-- Two Column Layout for Categories and Popular Books -->
    <div class="two-column">
        <div class="column">
            <div class="section">
                <div class="section-title">Kategori Terpopuler</div>
                @if($categoryStats->isNotEmpty())
                <ul class="category-list">
                    @foreach($categoryStats as $category => $count)
                    <li class="category-item">
                        <span>{{ $category ?? 'Tanpa Kategori' }}</span>
                        <strong>{{ $count }} buku</strong>
                    </li>
                    @endforeach
                </ul>
                @else
                <p style="text-align: center; color: #94a3b8; padding: 10px;">Belum ada data</p>
                @endif
            </div>
        </div>

        <div class="column">
            <div class="section">
                <div class="section-title">Buku Terpopuler</div>
                @if($popularBooks->isNotEmpty())
                <ul class="popular-books">
                    @foreach($popularBooks as $index => $book)
                    <li class="popular-book-item">
                        <span>
                            <strong>#{{ $index + 1 }}</strong> {{ $book['title'] }}
                            <br><small style="color: #64748b;">{{ $book['author'] }}</small>
                        </span>
                        <strong>{{ $book['count'] }}x</strong>
                    </li>
                    @endforeach
                </ul>
                @else
                <p style="text-align: center; color: #94a3b8; padding: 10px;">Belum ada data</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Borrowings Table -->
    <div class="section">
        <div class="section-title">Detail Peminjaman</div>
        @if($borrowings->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th style="width: 10%;">Tgl Pinjam</th>
                    <th style="width: 20%;">Peminjam</th>
                    <th style="width: 25%;">Buku</th>
                    <th style="width: 12%;">Kategori</th>
                    <th style="width: 10%;">Jatuh Tempo</th>
                    <th style="width: 13%;">Status</th>
                    <th style="width: 10%;">Denda</th>
                </tr>
            </thead>
            <tbody>
                @foreach($borrowings as $borrowing)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d/m/Y') }}</td>
                    <td>
                        <strong>{{ $borrowing->user->name }}</strong><br>
                        <small style="color: #64748b;">{{ $borrowing->user->email }}</small>
                    </td>
                    <td>
                        <strong>{{ $borrowing->book->title }}</strong><br>
                        <small style="color: #64748b;">{{ $borrowing->book->author }}</small>
                    </td>
                    <td>{{ $borrowing->book->category->name ?? 'N/A' }}</td>
                    <td>{{ \Carbon\Carbon::parse($borrowing->due_date)->format('d/m/Y') }}</td>
                    <td>
                        @if($borrowing->return_date)
                        <span class="status-badge status-returned">Dikembalikan</span>
                        @elseif(\Carbon\Carbon::parse($borrowing->due_date)->isPast())
                        <span class="status-badge status-late">Terlambat</span>
                        @else
                        <span class="status-badge status-borrowed">Dipinjam</span>
                        @endif
                    </td>
                    <td style="text-align: right;">
                        @if($borrowing->fine > 0)
                        <span style="color: #ef4444; font-weight: bold;">Rp {{ number_format($borrowing->fine, 0, ',', '.') }}</span>
                        @else
                        <span style="color: #94a3b8;">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p style="text-align: center; color: #94a3b8; padding: 20px;">Tidak ada data peminjaman untuk minggu ini.</p>
        @endif
    </div>

    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis dari Sistem Perpustakaan Digital</p>
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d M Y H:i') }} WIB</p>
    </div>
</body>

</html>