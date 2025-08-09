<div class="gh-rightbar-title">Latest changes</div>
<div class="gh-timeline">
    @foreach($activities as $activity)
        <div class="gh-timeline-item">
            <div class="gh-timeline-dot"></div>
            <div class="gh-timeline-time">{{ $activity->time_ago }}</div>
            <div class="gh-timeline-content">{!! $activity->description !!}</div>
        </div>
    @endforeach
</div>