@if(session('success'))
    <div class="flash" role="status">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="flash flash-error" role="alert">{{ session('error') }}</div>
@endif
@if(session('status'))
    <div class="flash" role="status">{{ session('status') }}</div>
@endif
