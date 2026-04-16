@extends('layouts.tabler')

@section('content')
<div class="row row-deck row-cards">
  <div class="col-12">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ __('Dashboard') }}</h3>
        </div>
        <div class="card-body">
            {{ __("You're logged in!") }} 
        </div>
    </div>
  </div>
</div>
@endsection
