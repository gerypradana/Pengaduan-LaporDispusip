<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pengaduan</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12px;
        }

        table {
            border-collapse: collapse;
        }

        .laporan {
            width: 100%;
            margin-top: 15px;
        }

        .laporan th, .laporan td {
            border: 1px solid black;
            padding: 6px;
            text-align: center;
        }

        .laporan th {
            background-color: #f2f2f2;
        }

        .text-left {
            text-align: left;
        }

        .ttd {
            margin-top: 40px;
            width: 100%;
        }

        .ttd-kanan {
            width: 250px;
            float: right;
            text-align: center;
        }
    </style>
</head>
<body>

<table width="100%" style="border-bottom: 3px solid black; padding-bottom: 10px;">
    <tr>
        <td width="100" style="text-align: center; vertical-align: top;">
            @php
                $path = public_path('image/logodispusip.png');
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = file_get_contents($path);
                $logo = 'data:image/' . $type . ';base64,' . base64_encode($data);
            @endphp
            <img src="{{ $logo }}" style="width:110px;">
        </td>

        <td style="text-align: center;">
            <div style="font-size:20px; font-weight:bold; line-height:1.2;">
                PEMERINTAH KOTA BANGKALAN
            </div>
            <div style="font-size:20px; font-weight:bold; line-height:1.2;">
                DINAS PERPUSTAKAAN DAN KEARSIPAN
            </div>
            <div style="font-size:18px; font-weight:bold; margin-top:2px;">
                KABUPATEN BANGKALAN
            </div>
            <div style="font-size:15px; margin-top:4px;">
                Jl. R.A. Kartini No.1, Rw. 03, Telp (081)333407918
            </div>
            <div style="font-size:13px;">
                BANGKALAN 69119
            </div>
        </td>

        <td width="90"></td>
    </tr>
</table>

<div style="text-align:center; margin-top:15px;">
    <div style="font-size:16px; font-weight:bold; text-decoration: underline;">
        DATA PENGADUAN MASYARAKAT
    </div>
    <div style="font-size:12px; margin-top:5px;">
        Periode: {{ $tanggalAwal }} s/d {{ $tanggalAkhir }}
    </div>
</div>

<table class="laporan">
    <thead>
        <tr>
            <th>No</th>
            <th>NIK</th>
            <th>Pelapor</th>
            <th>Judul</th>
            <th>Isi Laporan</th>
            <th>Lokasi</th>
            <th>Status</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($laporan as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>{{ $item->user->nik ?? '-' }}</td>
            <td>{{ $item->user->name ?? '-' }}</td>
            <td>{{ $item->judul }}</td>
            <td class="text-left">{{ $item->isi }}</td>
            <td>{{ $item->lokasi }}</td>
            <td>{{ ucfirst($item->status) }}</td>

            <td>
                {{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="ttd">
    <div class="ttd-kanan">
        <p>Bangkalan, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
        <p><b>DINAS PERPUSTAKAAN DAN KEARSIPAN</b></p>

        <br><br><br>

        <p><b>________________________</b></p>
    </div>
</div>

</body>
</html>
