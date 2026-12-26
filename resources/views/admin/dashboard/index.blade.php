@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <x-admin.page-header title="Dashboard" subtitle="Ringkasan isi website {{ config('app.name') }}. Data yang sudah dihapus tidak dihitung.">
        <x-slot:actions>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-primary" href="{{ route('admin.news.create') }}"><x-admin.icon name="plus" /> Tulis berita</a>
                <a class="btn btn-outline-primary" href="{{ route('admin.announcements.create') }}">Buat pengumuman</a>
                <a class="btn btn-outline-primary" href="{{ route('admin.agendas.create') }}">Tambah agenda</a>
            </div>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="admin-stats" role="group" aria-label="Ringkasan konten">
        @foreach ($summaries as $summary)
            <x-admin.stat-card
                :label="$summary['label']"
                :url="$summary['url'] ?? null"
                :total="$summary['total']"
                :published="$summary['published']"
                :draft="$summary['draft']"
                :published-label="$summary['publishedLabel'] ?? 'Terbit'"
                :draft-label="$summary['draftLabel'] ?? 'Draf'"
            />
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <x-admin.card title="Berita terbaru"><x-slot:actions><a href="{{ route('admin.news.index') }}">Kelola berita</a></x-slot:actions>
                @if ($latestNews->isEmpty())
                    <x-admin.empty-state title="Belum ada berita" message="Tulis berita pertama agar warga tahu kabar desa.">
                        <x-slot:action><a class="btn btn-primary" href="{{ route('admin.news.create') }}">Tulis berita</a></x-slot:action>
                    </x-admin.empty-state>
                @else
                    <ul class="admin-content-list">
                        @foreach ($latestNews as $news)
                            <li>
                                <div>
                                    <a href="{{ route('admin.news.edit', $news) }}">{{ $news->title }}</a>
                                    <p class="admin-metadata mb-0">Dibuat <x-admin.date-text :date="$news->created_at" /></p>
                                </div>
                                <x-admin.status-badge :status="$news->status" />
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-admin.card>
        </div>

        <div class="col-xl-5">
            <x-admin.card title="Agenda mendatang"><x-slot:actions><a href="{{ route('admin.agendas.index') }}">Kelola agenda</a></x-slot:actions>
                @if ($upcomingAgendas->isEmpty())
                    <x-admin.empty-state title="Belum ada agenda mendatang" message="Agenda terbit yang akan datang tampil di sini." />
                @else
                    <ul class="admin-content-list">
                        @foreach ($upcomingAgendas as $agenda)
                            <li class="admin-agenda-row">
                                <span class="admin-date" aria-hidden="true"><strong>{{ $agenda->start_at->format('j') }}</strong>{{ $agenda->start_at->translatedFormat('M') }}</span>
                                <div>
                                    <a href="{{ route('admin.agendas.edit', $agenda) }}">{{ $agenda->title }}</a>
                                    <p class="admin-metadata mb-0"><x-admin.date-text :date="$agenda->start_at" time /> WIB</p>
                                    @if ($agenda->location)<p class="admin-metadata mb-0">{{ $agenda->location }}</p>@endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-admin.card>
        </div>

        <div class="col-12">
            <x-admin.card title="Pengumuman terbaru"><x-slot:actions><a href="{{ route('admin.announcements.index') }}">Kelola pengumuman</a></x-slot:actions>
                @if ($latestAnnouncements->isEmpty())
                    <x-admin.empty-state title="Belum ada pengumuman" message="Pengumuman terbaru tampil di sini." />
                @else
                    <ul class="admin-content-list">
                        @foreach ($latestAnnouncements as $announcement)
                            <li>
                                <div>
                                    <a href="{{ route('admin.announcements.edit', $announcement) }}">{{ $announcement->title }}</a>
                                    <p class="admin-metadata mb-0">Dibuat <x-admin.date-text :date="$announcement->created_at" /></p>
                                </div>
                                <x-admin.status-badge :status="$announcement->status" />
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-admin.card>
        </div>
    </div>
@endsection
