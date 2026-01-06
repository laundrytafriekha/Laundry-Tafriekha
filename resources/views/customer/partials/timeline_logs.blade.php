@foreach($logs as $log)
    <div class="timeline-item active">
        <strong>{{ ucfirst($log->status) }}</strong>
        <p class="text-muted small mb-0">{{ $log->description }}</p>
        <small class="text-muted">{{ $log->created_at->format('d M H:i') }}</small>
    </div>
@endforeach