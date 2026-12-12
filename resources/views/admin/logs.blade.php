@extends('admin.layout')

@section('title', 'Logs')
@section('description', 'Review application log entries and investigate recent issues.')

@section('page_actions')
    <span class="admin-status status-live"><i class="bi bi-shield-lock" aria-hidden="true"></i> Superadmin only</span>
@endsection

@section('content')
    <section class="admin-stat-row" aria-label="Log overview">
        <article class="admin-stat-card">
            <span class="admin-stat-icon metric-spice"><i class="bi bi-journal-text" aria-hidden="true"></i></span>
            <span><small>Application log files</small><strong>{{ count($logFiles) }}</strong></span>
        </article>
        <article class="admin-stat-card">
            <span class="admin-stat-icon metric-gold"><i class="bi bi-list-ul" aria-hidden="true"></i></span>
            <span><small>Entries in selected log</small><strong>{{ number_format($entryCount) }}</strong></span>
        </article>
        <article class="admin-stat-card">
            <span class="admin-stat-icon metric-green"><i class="bi bi-eye" aria-hidden="true"></i></span>
            <span><small>Viewing</small><strong class="admin-log-stat-file">{{ $selectedFile['name'] ?? 'No log selected' }}</strong></span>
        </article>
    </section>

    <section class="admin-panel admin-log-panel">
        <div class="admin-panel-heading admin-log-heading">
            <div>
                <h2>Application logs</h2>
                <p>Read-only view of log files stored by this application.</p>
            </div>

            @if ($logFiles !== [])
                <form class="admin-log-picker" method="get" action="{{ route('admin.logs') }}">
                    <label for="log-file">Log file</label>
                    <select id="log-file" name="file">
                        @foreach ($logFiles as $logFile)
                            <option value="{{ $logFile['name'] }}" @selected($selectedFile['name'] === $logFile['name'])>
                                {{ $logFile['name'] }} · {{ number_format($logFile['size'] / 1024, 1) }} KB
                            </option>
                        @endforeach
                    </select>
                    <button class="admin-button admin-button-light" type="submit">View log</button>
                </form>
            @endif
        </div>

        <p class="admin-table-footnote admin-log-note">
            <i class="bi bi-info-circle" aria-hidden="true"></i>
            Showing up to the latest 2 MB of the selected file. Entries are paged 50 at a time; rotated log files are available in the selector.
        </p>

        @if ($selectedFile === null)
            <div class="admin-log-empty">
                <span class="admin-empty-icon"><i class="bi bi-journal-x" aria-hidden="true"></i></span>
                <strong>No application logs found</strong>
                <small>Log files will appear here after the application writes its first log entry.</small>
            </div>
        @elseif ($entries === [])
            <div class="admin-log-empty">
                <span class="admin-empty-icon"><i class="bi bi-journal-check" aria-hidden="true"></i></span>
                <strong>No entries in this log file</strong>
                <small>This file is empty or does not contain readable log entries.</small>
            </div>
        @else
            <div class="admin-log-list" aria-label="Application log entries">
                @foreach ($entries as $entry)
                    <article class="admin-log-entry log-entry-{{ strtolower($entry['level']) }}">
                        <div class="admin-log-entry-heading">
                            <span class="admin-log-level log-level-{{ strtolower($entry['level']) }}">{{ $entry['level'] }}</span>
                            <time>{{ $entry['timestamp'] }}</time>
                            <span class="admin-log-channel">{{ $entry['channel'] }}</span>
                        </div>
                        <pre>{{ $entry['message'] }}</pre>
                    </article>
                @endforeach
            </div>

            @if ($pageCount > 1)
                <nav class="admin-log-pagination" aria-label="Log entry pages">
                    @if ($previousPageUrl)
                        <a class="admin-button admin-button-light" href="{{ $previousPageUrl }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Newer entries</a>
                    @else
                        <span></span>
                    @endif
                    <span>Page {{ $entryPage }} of {{ $pageCount }}</span>
                    @if ($nextPageUrl)
                        <a class="admin-button admin-button-light" href="{{ $nextPageUrl }}">Older entries <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    @endif
                </nav>
            @endif
        @endif
    </section>
@endsection
