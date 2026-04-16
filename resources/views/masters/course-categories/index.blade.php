@extends('layouts.tabler')

@section('content')
<div class="row row-deck row-cards">
  <div class="col-12">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ __('Course Categories') }}</h3>
            <div class="card-actions">
                @if (auth()->user()->can('course-categories.create'))
                    <a href="{{ route('course-categories.create') }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5v14m-7-7h14" /></svg>
                        {{ __('Create Category') }}
                    </a>
                @endif
            </div>
        </div>
        <div class="card-body border-bottom py-3">
            <div class="d-flex">
                <div class="text-muted">
                    {{ $categories->count() }} {{ __('Categories found') }}
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table card-table table-vcenter text-nowrap">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Description') }}</th>
                        <th>{{ __('Institute') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th class="w-1"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->description ?? '-' }}</td>
                            <td>{{ $category->institute->name }}</td>
                            <td>
                                @if($category->is_active)
                                    <span class="badge bg-success">{{ __('Active') }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ __('Inactive') }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-list flex-nowrap">
                                    @if (auth()->user()->can('course-categories.edit'))
                                        <a href="{{ route('course-categories.edit', $category) }}" class="btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 20h4l10.5-10.5a2.828 2.828 0 1 0-4-4l-10.5 10.5v4" /><path d="M13.5 6.5l4 4" /></svg>
                                        </a>
                                    @endif
                                    @if (auth()->user()->can('course-categories.delete'))
                                        <a href="#" class="btn text-danger" onclick="confirmDelete('{{ route('course-categories.destroy', $category) }}')">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7h16m-10 0v6a4 4 0 0 0 8 0v-6m-4 0v6" /></svg>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                {{ __('No course categories found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex align-items-center">
            {{ $categories->links() }}
        </div>
    </div>
  </div>
</div>

<script>
function confirmDelete(url) {
    if (confirm('{{ __('Are you sure you want to delete this item?') }}')) {
        window.location.href = url;
    }
}
</script>
@endsection
