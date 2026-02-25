@extends('layouts.app')

@section('content')
<div>
    {{-- Header --}}
    <div>
        <h2>Buku Dipinjam</h2>
        <p>Daftar koleksi yang sedang Anda pinjam saat ini.</p>
    </div>

    <hr>

    @if($daftarPinjaman->isEmpty())
        <div style="text-align: center; padding: 50px;">
            <p>Tidak ada peminjaman aktif.</p>
            <a href="{{ route('koleksi.index') }}">Cari Buku</a>
        </div>
    @else
        <div>
            @foreach($daftarPinjaman as $item)
            <div style="border: 1px solid #ccc; margin-bottom: 20px; padding: 15px;">
                
                {{-- Info Buku --}}
                <div style="display: flex; gap: 20px;">
                    <img src="{{ asset('asset/' . $item->cover) }}" alt="Cover" width="100">
                    
                    <div>
                        <h3>{{ $item->judul }}</h3>
                        <p>Penulis: {{ $item->penulis }}</p>
                        <p>Status: <strong>{{ $item->status }}</strong></p>
                        
                        <p>
                            Tanggal Pinjam: {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }} <br>
                            Batas Kembali: {{ \Carbon\Carbon::parse($item->batas_kembali)->format('d/m/Y') }}
                        </p>

                        {{-- Perhitungan Hari & Denda --}}
                        @php
                            $tarikh = $item->getTarikhTersisaAttribute();
                            $denda = $item->calculateCurrentFine();
                            $isOverdue = $item->isOverdue();
                        @endphp

                        <p>
                            @if($isOverdue)
                                <span style="color: red;">Terlambat {{ abs($tarikh) }} Hari</span>
                                @if($denda > 0)
                                    | <strong>Denda: Rp {{ number_format($denda, 0, ',', '.') }}</strong>
                                @endif
                            @else
                                <span>Sisa Waktu: {{ $tarikh }} Hari lagi</span>
                            @endif
                        </p>
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div style="margin-top: 10px;">
                    <a href="{{ route('peminjaman.detail', $item->id) }}">
                        <button>Lihat Detail</button>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection