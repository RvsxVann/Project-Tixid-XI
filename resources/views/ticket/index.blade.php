@extends('templates.app')

@section('content')
<div class="container card my-5 p-4">
    <div class="card-body">

        {{-- Tabs --}}
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="home-tab" data-bs-toggle="tab"
                    data-bs-target="#home-tab-pane" type="button" role="tab">
                    Tiket Aktif
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" id="profile-tab" data-bs-toggle="tab"
                    data-bs-target="#profile-tab-pane" type="button" role="tab">
                    Tiket Non-Aktif
                </button>
            </li>
        </ul>

        <div class="tab-content" id="myTabContent">

            {{-- TIKET AKTIF --}}
            <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel">
                <h5 class="my-4">Data Tiket Aktif, {{ Auth::user()->name }}</h5>

                <div class="d-flex flex-wrap">
                    @foreach ($ticketActive as $ticket)
                    <div class="p-4 me-4 mb-4" style="width: 320px; border:1px solid #eaeaea; border-radius:6px">

                        <div class="d-flex justify-content-between">
                            <b>{{ $ticket['schedule']['cinema']['name'] }}</b>

                            <div style="text-align:right">
                                <h6 class="m-0 fw-bold">{{ strtoupper($ticket['schedule']['studio'] ?? 'STUDIO') }}</h6>
                            </div>
                        </div>

                        <p class="ticket-title mb-1">{{ $ticket['schedule']['movie']['title'] }}</p>

                        <div class="ticket-detail" style="font-size:14px">
                            <div><small>Tanggal:</small> {{ \Carbon\Carbon::parse($ticket['ticketPayment']['booked_date'])->format('d F, Y') }}</div>
                            <div><small>Waktu:</small> {{ \Carbon\Carbon::parse($ticket['hours'])->format('H:i') }}</div>
                            <div><small>Kursi:</small> {{ implode(',', $ticket['rows_of_seats']) }}</div>

                            @php
                                $price = $ticket['total_price'] + (4000 * $ticket['quantity']);
                            @endphp

                            <div><small>Harga Bayar:</small> Rp. {{ number_format($price, 0, ',', '.') }}</div>
                        </div>

                        <a href="{{ route('tickets.export_pdf', $ticket['id']) }}" 
                           class="btn btn-secondary mt-3 w-100">
                            Unduh (.Pdf)
                        </a>

                    </div>
                    @endforeach
                </div>

            </div>

            {{-- TIKET NON AKTIF --}}
            <div class="tab-pane fade" id="profile-tab-pane" role="tabpanel">
                <h5 class="my-4">Data Tiket Non-Aktif, {{ Auth::user()->name }}</h5>

                <div class="d-flex flex-wrap">
                    @foreach ($ticketNonActive as $ticket)
                    <div class="p-4 me-4 mb-4" style="width: 320px; border:1px solid #eaeaea; border-radius:6px">

                        <div class="d-flex justify-content-between">
                            <b>{{ $ticket['schedule']['cinema']['name'] }}</b>

                            <div style="text-align:right">
                                <h6 class="m-0 fw-bold text-danger">{{ strtoupper($ticket['schedule']['studio'] ?? 'STUDIO') }}</h6>
                            </div>
                        </div>

                        <p class="ticket-title mb-1">{{ $ticket['schedule']['movie']['title'] }}</p>

                        <div class="ticket-detail" style="font-size:14px">
                            <div>
                                <small>Tanggal:</small>
                                <b class="text-danger">
                                    {{ \Carbon\Carbon::parse($ticket['ticketPayment']['booked_date'])->format('d F, Y') }}
                                </b>
                            </div>

                            <div><small>Waktu:</small> {{ \Carbon\Carbon::parse($ticket['hours'])->format('H:i') }}</div>
                            <div><small>Kursi:</small> {{ implode(',', $ticket['rows_of_seats']) }}</div>

                            @php
                                $price = $ticket['total_price'] + (4000 * $ticket['quantity']);
                            @endphp

                            <div><small>Harga Bayar:</small> Rp. {{ number_format($price, 0, ',', '.') }}</div>
                        </div>

                    </div>
                    @endforeach
                </div>

            </div>

        </div>
    </div>
</div>
@endsection
