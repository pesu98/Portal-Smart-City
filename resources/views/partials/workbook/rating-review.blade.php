<section class="section-pad" aria-labelledby="level-{{ $level }}-review-title">
  <div class="container">
    <div class="section-heading">
      <span class="eyebrow">Internal assessment review</span>
      <h2 id="level-{{ $level }}-review-title">Review Level {{ $level }} measurements</h2>
      <p>Original workbook checks and validation notes, matched by indicator number and evaluation year. These notes are not public. No rating decision or completion score has been supplied.</p>
    </div>
    <div class="rating-criteria-grid">
      @foreach($workbookAssessment['records'] as $record)
        @php($review = $workbookAssessment['review'][$record->number])
        <article class="rating-card" data-rating-review="{{ $record->number }}">
          <span class="rating-badge is-neutral">IND-{{ str_pad($record->number, 2, '0', STR_PAD_LEFT) }}</span>
          <h3>{{ $record->name_en }}</h3>
          <dl>
            <dt>Calculated / reported measurement</dt>
            <dd>{{ $record->calculated_percent === null ? 'Data pending' : $record->calculated_percent.'%' }} / {{ $record->reported_percent === null ? 'Data pending' : $record->reported_percent.'%' }}</dd>
            <dt>Verification status</dt><dd>{{ str_replace('_', ' ', $record->verification_status) }}</dd>
            <dt>Workbook check (Semakan)</dt><dd lang="ms">{{ $review['source_check'] ?: 'Not supplied' }}</dd>
            <dt>Publication</dt><dd>{{ !$review['can_publish'] ? 'Held for review' : ($review['is_published'] ? 'Published' : 'Unpublished — approval required') }}</dd>
          </dl>
          @if($review['notes'])<p class="rating-note" lang="ms">{{ $review['notes'] }}</p>@endif
          @foreach($review['issues'] as $issue)
            <details>
              <summary>{{ ucfirst($issue->priority) }} · {{ $issue->status }} · {{ $issue->title_ms }}</summary>
              <p lang="ms">{{ $issue->details_ms }}</p>
              <p lang="ms">{{ $issue->suggestion_ms }}</p>
              @if($issue->resolution)<p>{{ $issue->resolution }}</p>@endif
            </details>
          @endforeach
          <a class="outline-button" href="{{ route('admin.workbook.indicator', ['number' => $record->number]) }}">Review indicator →</a>
        </article>
      @endforeach
    </div>
  </div>
</section>
