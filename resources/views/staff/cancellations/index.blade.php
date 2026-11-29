@extends('layouts.dashboard')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Manajemen Pembatalan
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Kelola pengajuan pembatalan reservasi dari pelanggan.
        </p>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Terjadi kesalahan:</p>
            <ul class="mt-1 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 px-5 py-4">
            <h2 class="font-semibold text-gray-800">
                Daftar Pengajuan
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Total {{ $cancellations->total() }} pengajuan pembatalan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-3">Pelanggan</th>
                        <th class="px-5 py-3">Reservasi</th>
                        <th class="px-5 py-3">Alasan</th>
                        <th class="px-5 py-3">Estimasi Refund</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Tindakan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($cancellations as $cancellation)
                        <tr class="align-top">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-gray-800">
                                    {{ $cancellation->user?->name ?? '-' }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $cancellation->user?->email ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-gray-800">
                                    {{ $cancellation->booking?->booking_code ?? '-' }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $cancellation->booking?->room?->name ?? 'Kamar tidak tersedia' }}
                                </p>
                                @if ($cancellation->booking)
                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $cancellation->booking->check_in_date->format('d/m/Y') }}
                                        -
                                        {{ $cancellation->booking->check_out_date->format('d/m/Y') }}
                                    </p>
                                @endif
                            </td>

                            <td class="max-w-xs px-5 py-4">
                                <p class="whitespace-pre-line break-words text-gray-600">
                                    {{ $cancellation->reason }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-gray-800">
                                    Rp{{ number_format((float) $cancellation->refund_amount, 0, ',', '.') }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $cancellation->refund_percentage }}% dari biaya kamar
                                </p>
                            </td>

                            {{-- Kolom Status --}}
                            <td class="px-5 py-4">
                                @if ($cancellation->status === 'pending')
                                    <span class="inline-flex whitespace-nowrap rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700">
                                        Menunggu
                                    </span>
                                @elseif ($cancellation->status === 'approved')
                                    <span class="inline-flex whitespace-nowrap rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Disetujui
                                    </span>
                                @elseif ($cancellation->status === 'rejected')
                                    <span class="inline-flex whitespace-nowrap rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex whitespace-nowrap rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                        {{ $cancellation->status }}
                                    </span>
                                @endif

                                @if ($cancellation->reviewed_at)
                                    <p class="mt-2 text-xs text-gray-500">
                                        Diproses:
                                        {{ $cancellation->reviewed_at->format('d/m/Y H:i') }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        Oleh: {{ $cancellation->reviewer?->name ?? '-' }}
                                    </p>
                                @endif
                            </td>

                            {{-- Kolom Tindakan --}}
                            <td class="w-40 px-5 py-4">
                                @if ($cancellation->status === 'pending')
                                    <div class="flex min-w-[120px] flex-col gap-2">
                                        <form
                                            action="{{ route('staff.cancellations.approve', $cancellation) }}"
                                            method="POST"
                                            onsubmit="return confirm('Setujui pembatalan reservasi ini?')"
                                        >
                                            @csrf
                                            <button
                                                type="submit"
                                                class="flex min-h-10 w-full items-center justify-center whitespace-nowrap rounded-lg bg-green-600 px-3 py-2 text-xs font-semibold text-white hover:bg-green-700"
                                            >
                                                Setujui
                                            </button>
                                        </form>

                                        <form
                                            action="{{ route('staff.cancellations.reject', $cancellation) }}"
                                            method="POST"
                                            onsubmit="return confirm('Tolak pengajuan pembatalan ini?')"
                                        >
                                            @csrf
                                            <button
                                                type="submit"
                                                class="flex min-h-10 w-full items-center justify-center whitespace-nowrap rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700"
                                            >
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-gray-400">
                                        Sudah diproses
                                    </span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-gray-500">
                                Belum ada pengajuan pembatalan reservasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-200 px-5 py-4">
            {{ $cancellations->links() }}
        </div>
    </div>
</div>
@endsection
