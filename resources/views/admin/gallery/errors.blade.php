@if($errors->any())
<div class="admin-notice is-error" role="alert" tabindex="-1" data-gallery-errors><x-admin.icon name="alert" /><div><strong>Please check the following:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul><p>Your text has been kept. Please reselect any new files before submitting again.</p></div></div>
@endif
