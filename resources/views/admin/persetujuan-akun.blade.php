<section id="tab-akun" class="tab-panel {{ $isPrintMode ? 'no-print' : 'hidden' }} space-y-5">
    <div class="surface-card rounded-lg border border-gray-200 bg-white p-5">
        <div class="mb-4 flex items-center justify-between border-b border-gray-200 pb-3">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Persetujuan Akun Mahasiswa</h3>
                <p class="text-xs text-gray-500">Setujui atau tolak pendaftaran akun mahasiswa yang ingin masuk ke sistem.</p>
            </div>
            <span class="surface-muted rounded border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-700">
                Menunggu: {{ $pendingUsersCount }}
            </span>
        </div>

        <div class="overflow-x-auto rounded-md border border-gray-200">
            <table class="w-full min-w-[620px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                    <tr class="border-b border-gray-200">
                        <th class="p-3">Nama</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">Tanggal Daftar</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($mahasiswaUsers as $u)
                        <tr class="hover:bg-gray-50">
                            <td class="p-3 font-semibold text-gray-900">{{ $u->name }}</td>
                            <td class="p-3 text-gray-700">{{ $u->email }}</td>
                            <td class="p-3 text-xs text-gray-500">{{ $u->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="p-3">
                                @if($u->status === 'pending')
                                    <span class="rounded bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">Menunggu</span>
                                @elseif($u->status === 'approved')
                                    <span class="rounded bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-800">Disetujui</span>
                                @else
                                    <span class="rounded bg-red-50 px-2 py-0.5 text-xs font-semibold text-red-700">Ditolak</span>
                                @endif
                            </td>
                            <td class="p-3 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    @if($u->status !== 'approved')
                                        <form method="POST" action="{{ route('users.approve', $u) }}">
                                            @csrf
                                            <button type="submit" class="rounded border border-emerald-300 bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 hover:bg-emerald-100">
                                                Setujui
                                            </button>
                                        </form>
                                    @endif

                                    @if($u->status !== 'rejected')
                                        <form method="POST" action="{{ route('users.reject', $u) }}">
                                            @csrf
                                            <button type="submit" class="rounded border border-amber-300 bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-800 hover:bg-amber-100">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Hapus akun {{ $u->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-gray-500">Belum ada akun mahasiswa terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
